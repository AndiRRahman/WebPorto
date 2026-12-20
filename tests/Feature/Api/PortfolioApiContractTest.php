<?php

namespace Tests\Feature\Api;

use App\Models\ProfileSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class PortfolioApiContractTest extends TestCase
{
    use RefreshDatabase;

    public function test_auth_login_me_and_logout_contract(): void
    {
        $user = User::factory()->create([
            'email' => 'admin@webporto.test',
            'password' => bcrypt('secret123'),
        ]);

        // Invalid credentials -> 401 JSON
        $this->postJson('/api/v1/auth/login', [
            'email' => 'admin@webporto.test',
            'password' => 'wrong-pass',
        ])->assertStatus(401)->assertJsonStructure(['message']);

        // Valid login -> 200 + Bearer token
        $login = $this->postJson('/api/v1/auth/login', [
            'email' => 'admin@webporto.test',
            'password' => 'secret123',
            'device_name' => 'phpunit',
        ]);

        $login->assertOk()->assertJsonStructure([
            'data' => [
                'token_type',
                'token',
                'user' => ['id', 'name', 'email'],
            ],
        ]);

        $token = $login->json('data.token');

        // /me without token -> 401
        $this->getJson('/api/v1/auth/me')->assertStatus(401);

        // /me with token -> 200
        $this->withToken($token)
            ->getJson('/api/v1/auth/me')
            ->assertOk()
            ->assertJsonPath('data.email', $user->email);

        // /logout -> 204 & token revoked
        $this->withToken($token)->postJson('/api/v1/auth/logout')->assertNoContent();
        $this->withToken($token)->getJson('/api/v1/auth/me')->assertStatus(401);
    }

    public function test_admin_crud_and_public_read_contracts_for_experients(): void
    {
        $token = $this->issueToken();

        // Unauthenticated write -> 401
        $this->postJson('/api/v1/admin/experients', [])->assertStatus(401);

        // Validation error -> 422 envelope
        $this->withToken($token)
            ->postJson('/api/v1/admin/experients', ['title' => ''])
            ->assertStatus(422)
            ->assertJsonStructure(['message', 'errors' => ['title', 'category', 'description', 'img']]);

        // Create normalized project with links & tags -> 201
        $created = $this->withToken($token)->postJson('/api/v1/admin/experients', [
            'title' => 'Telemetry Gateway',
            'category' => 'IoT & Hardware',
            'description' => 'Distributed MQTT edge broker.',
            'img' => 'https://example.com/gw.png',
            'weblink' => 'https://gw.example.com',
            'links' => [
                ['label' => 'GitHub', 'url' => 'https://github.com/org/gw'],
            ],
            'tags' => ['Laravel', 'MQTT'],
        ]);

        $created->assertStatus(201)
            ->assertJsonPath('data.category', 'IoT & Hardware')
            ->assertJsonPath('data.tags', ['Laravel', 'MQTT'])
            ->assertJsonCount(2, 'data.all_links');

        $id = $created->json('data.id');

        // Update normalized layout blocks -> 200
        $this->withToken($token)
            ->putJson("/api/v1/admin/experients/{$id}/detail", [
                'layout_data' => [
                    [
                        'columns' => 2,
                        'items' => [
                            ['index' => 0, 'type' => 'text', 'content' => 'System design overview'],
                            ['index' => 1, 'type' => 'image', 'content' => 'https://example.com/arch.png'],
                        ],
                    ],
                ],
            ])
            ->assertOk()
            ->assertJsonPath('data.layout_data.0.items.0.content', 'System design overview');

        // Public index with category & tag filters + pagination contract
        $this->getJson('/api/v1/experients?category=IoT+%26+Hardware&tag=MQTT&per_page=10')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonStructure([
                'data' => [['id', 'title', 'category', 'all_links', 'tags']],
                'meta' => ['current_page', 'per_page', 'total', 'last_page'],
                'links' => ['first', 'last', 'prev', 'next'],
            ]);

        // Public show -> 200 & 404 JSON
        $this->getJson("/api/v1/experients/{$id}")
            ->assertOk()
            ->assertJsonPath('data.layout_data.0.columns', 2);

        $this->getJson('/api/v1/experients/999999')
            ->assertStatus(404)
            ->assertJsonStructure(['message']);

        // Delete -> 204
        $this->withToken($token)->deleteJson("/api/v1/admin/experients/{$id}")->assertNoContent();
    }

    public function test_certificates_skills_and_profile_api_contracts_never_leak_github_token(): void
    {
        $token = $this->issueToken();

        // Create certificate & skill
        $this->withToken($token)->postJson('/api/v1/admin/certificates', [
            'name' => 'CKA Kubernetes',
            'issuer' => 'CNCF',
            'category' => 'Professional',
            'date' => '2026-09-01',
            'img' => 'https://example.com/cka.png',
            'link' => 'https://cncf.io/verify/cka',
        ])->assertStatus(201)->assertJsonPath('data.category', 'Professional');

        $this->withToken($token)->postJson('/api/v1/admin/skills', [
            'name' => 'Laravel',
            'category' => 'Frameworks',
            'percentage' => 92,
        ])->assertStatus(201)->assertJsonPath('data.percentage', 92);

        // Save profile with secret github_token in DB and sync via mocked HTTP
        ProfileSetting::create([
            'name' => 'Architect',
            'github_username' => 'octocat',
            'github_token' => 'ghp_super_secret_token_value',
        ]);

        Http::fake([
            'https://api.github.com/graphql' => Http::response([
                'data' => [
                    'user' => [
                        'contributionsCollection' => [
                            'contributionCalendar' => [
                                'totalContributions' => 9,
                                'weeks' => [
                                    [
                                        'contributionDays' => [
                                            ['date' => '2026-12-19', 'contributionCount' => 4, 'contributionLevel' => 'SECOND_QUARTILE'],
                                            ['date' => '2026-12-20', 'contributionCount' => 5, 'contributionLevel' => 'THIRD_QUARTILE'],
                                        ],
                                    ],
                                ],
                            ],
                        ],
                    ],
                ],
            ], 200),
        ]);

        $this->withToken($token)
            ->postJson('/api/v1/admin/profile/sync-github')
            ->assertOk()
            ->assertJsonPath('data.total', 9);

        // Public endpoints must NEVER expose github_token
        $profileRes = $this->getJson('/api/v1/profile')->assertOk();
        $profileRes->assertJsonMissingPath('data.github_token');
        $this->assertStringNotContainsString('ghp_super_secret_token_value', $profileRes->getContent());

        $summaryRes = $this->getJson('/api/v1/portfolio/summary')->assertOk();
        $summaryRes->assertJsonStructure([
            'data' => [
                'stats' => ['project_count', 'skill_count', 'certificate_count'],
                'profile',
                'featured_projects',
            ],
        ]);
        $this->assertStringNotContainsString('ghp_super_secret_token_value', $summaryRes->getContent());

        // Grouped skills contract
        $this->getJson('/api/v1/skills?grouped=1')
            ->assertOk()
            ->assertJsonPath('data.Frameworks.0.name', 'Laravel');

        // Public certificates contract
        $this->getJson('/api/v1/certificates?category=Professional')
            ->assertOk()
            ->assertJsonCount(1, 'data');
    }

    private function issueToken(): string
    {
        $user = User::factory()->create(['password' => bcrypt('password123')]);

        return $this->postJson('/api/v1/auth/login', [
            'email' => $user->email,
            'password' => 'password123',
        ])->json('data.token');
    }
}
