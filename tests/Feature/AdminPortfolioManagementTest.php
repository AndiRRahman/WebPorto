<?php

namespace Tests\Feature;

use App\Models\Certificate;
use App\Models\CertificateCategory;
use App\Models\Experient;
use App\Models\ProfileSetting;
use App\Models\ProjectCategory;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminPortfolioManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_access_admin_pages(): void
    {
        $this->get('/admin')->assertRedirect('/login');
        $this->get('/admin/experients')->assertRedirect('/login');
        $this->get('/admin/certificates')->assertRedirect('/login');
    }

    public function test_admin_can_create_project_with_custom_type_and_multiple_links(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post(route('experients.store'), [
            'title' => 'Smart Home IoT Dashboard',
            'category' => 'IoT & Hardware',
            'description' => 'Monitoring suhu dan kontrol perangkat berbasis MQTT.',
            'img' => 'https://example.com/iot.png',
            'weblink' => 'https://iot-demo.example.com',
            'link_labels' => ['GitHub Repo', 'Figma Design'],
            'link_urls' => ['https://github.com/user/iot-dashboard', 'https://figma.com/file/abc'],
            'tags' => 'Laravel, MQTT, ESP32',
        ]);

        $response->assertRedirect(route('experients.index'));

        $project = Experient::first();
        $this->assertNotNull($project);
        $this->assertSame('IoT & Hardware', $project->category);
        $this->assertSame('https://iot-demo.example.com', $project->weblink);
        $this->assertCount(2, $project->links);
        $this->assertCount(3, $project->allLinks());

        $this->get(route('experients.show', $project->id))
            ->assertOk()
            ->assertSee('IoT & Hardware')
            ->assertSee('GitHub Repo')
            ->assertSee('Figma Design');
    }

    public function test_admin_can_filter_projects_by_category(): void
    {
        $user = User::factory()->create();

        Experient::create([
            'title' => 'Web Store',
            'project_category_id' => ProjectCategory::resolveId('Web App'),
            'description' => 'Storefront',
            'img' => 'https://example.com/web.png',
        ]);

        Experient::create([
            'title' => 'Flutter Wallet',
            'project_category_id' => ProjectCategory::resolveId('Mobile App'),
            'description' => 'Mobile app',
            'img' => 'https://example.com/mobile.png',
        ]);

        $this->actingAs($user)
            ->get(route('experients.index', ['category' => 'Mobile App']))
            ->assertOk()
            ->assertSee('Flutter Wallet')
            ->assertDontSee('Web Store');
    }

    public function test_admin_can_create_and_update_certificate_with_category_and_link(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post(route('certificates.store'), [
            'name' => 'AWS Certified Cloud Practitioner',
            'issuer' => 'Amazon Web Services',
            'category' => 'Professional',
            'date' => '2026-08-15',
            'img' => 'https://example.com/aws-cert.png',
            'link' => 'https://credly.com/badges/12345',
        ])->assertRedirect(route('certificates.index'));

        $cert = Certificate::first();
        $this->assertNotNull($cert);
        $this->assertSame('Professional', $cert->category);
        $this->assertSame('https://credly.com/badges/12345', $cert->link);

        $this->actingAs($user)
            ->get('/admin')
            ->assertOk()
            ->assertSee('AWS Certified Cloud Practitioner');
    }

    public function test_login_page_renders_and_rejects_invalid_credentials(): void
    {
        $this->get('/login')
            ->assertOk()
            ->assertSee('Admin Login');

        $this->post('/login', [
            'email' => 'wrong@example.com',
            'password' => 'invalid-pass',
        ])->assertSessionHasErrors('email');
    }

    public function test_admin_can_open_and_save_layout_builder(): void
    {
        $user = User::factory()->create();
        $project = Experient::create([
            'title' => 'Case Study Project',
            'project_category_id' => ProjectCategory::resolveId('API / Backend'),
            'description' => 'Backend architecture',
            'img' => 'https://example.com/backend.png',
        ]);

        $this->actingAs($user)
            ->get(route('experients.builder', $project->id))
            ->assertOk()
            ->assertSee('Layout Builder: Case Study Project');

        $payload = json_encode([
            [
                'type' => 'row',
                'columns' => 2,
                'items' => [
                    ['index' => 0, 'type' => 'text', 'content' => 'Arsitektur API'],
                    ['index' => 1, 'type' => 'image', 'content' => 'https://example.com/diagram.png'],
                ],
            ],
        ]);

        $this->actingAs($user)
            ->put(route('experients.builder.update', $project->id), [
                'layout_data' => $payload,
            ])
            ->assertRedirect(route('experients.index'));

        $this->assertNotEmpty($project->fresh()->layoutData());
        $this->assertSame('Arsitektur API', $project->fresh()->layoutData()[0]['items'][0]['content']);
    }

    public function test_home_page_has_no_placeholder_alerts_or_dead_footer_links(): void
    {
        Experient::create([
            'title' => 'Featured CLI Tool',
            'project_category_id' => ProjectCategory::resolveId('Open Source'),
            'description' => 'Fast developer CLI',
            'img' => 'https://example.com/cli.png',
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('Open Source')
            ->assertDontSee('onclick="alert(', false)
            ->assertDontSee('href="#"', false);
    }

    public function test_admin_can_update_profile_photo_and_sync_github_contributions(): void
    {
        $user = User::factory()->create();

        Http::fake([
            'https://github-contributions-api.jogruber.de/v4/octocat*' => Http::response([
                'total' => ['lastYear' => 15],
                'contributions' => [
                    ['date' => '2026-12-18', 'count' => 3, 'level' => 2],
                    ['date' => '2026-12-19', 'count' => 7, 'level' => 4],
                    ['date' => '2026-12-20', 'count' => 5, 'level' => 3],
                ],
            ], 200),
        ]);

        $this->actingAs($user)
            ->put(route('admin.profile.update'), [
                'name' => 'Budi Santoso',
                'headline' => 'Fullstack & IoT Engineer',
                'bio' => 'Membangun sistem web dan perangkat terhubung.',
                'photo' => 'https://example.com/me.jpg',
                'github_username' => 'octocat',
                'linkedin_url' => 'https://linkedin.com/in/budi',
                'email' => 'budi@example.com',
                'sync_now' => '1',
            ])
            ->assertRedirect(route('admin.profile.edit'));

        $profile = ProfileSetting::first();
        $this->assertNotNull($profile);
        $this->assertSame('https://example.com/me.jpg', $profile->photo);
        $this->assertSame('octocat', $profile->github_username);
        $this->assertSame(15, $profile->github_contributions_cache['total']);
        $this->assertSame(3, $profile->github_contributions_cache['current_streak']);
        $this->assertSame(3, $profile->github_contributions_cache['longest_streak']);

        $this->get('/')
            ->assertOk()
            ->assertSee('Budi Santoso')
            ->assertSee('https://example.com/me.jpg')
            ->assertSee('gh-heatmap-grid')
            ->assertSee('@octocat');
    }

    public function test_admin_can_upload_cv_pdf_and_toggle_availability(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();

        $this->actingAs($user)
            ->put(route('admin.profile.update'), [
                'is_available' => '1',
                'availability_text' => 'Open for Internship',
                'cv_file' => UploadedFile::fake()->create('my-cv.pdf', 200, 'application/pdf'),
            ])
            ->assertRedirect(route('admin.profile.edit'));

        $profile = ProfileSetting::first();
        $this->assertNotNull($profile);
        $this->assertTrue($profile->is_available);
        $this->assertSame('Open for Internship', $profile->availability_text);
        $this->assertStringStartsWith('/storage/cv/', $profile->cv_url);

        $this->get('/')
            ->assertOk()
            ->assertSee('Open for Internship')
            ->assertSee('CV.pdf');
    }

    public function test_public_certificates_page_renders_certificates_and_categories(): void
    {
        Certificate::create([
            'name' => 'Laravel Certified Developer',
            'issuer' => 'Laravel',
            'certificate_category_id' => CertificateCategory::resolveId('Professional'),
            'date' => '2026-10-01',
            'img' => 'https://example.com/laravel-cert.png',
            'link' => 'https://laravel.com/verify/abc',
        ]);

        $this->get('/certificates')
            ->assertOk()
            ->assertSee('Laravel Certified Developer')
            ->assertSee('Professional')
            ->assertSee('Verify credential');
    }
}
