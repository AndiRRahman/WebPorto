<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Master category tables (3NF)
        Schema::create('project_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100)->unique();
            $table->string('slug', 120)->unique();
            $table->timestamps();
        });

        Schema::create('certificate_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100)->unique();
            $table->string('slug', 120)->unique();
            $table->timestamps();
        });

        Schema::create('skill_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100)->unique();
            $table->string('slug', 120)->unique();
            $table->timestamps();
        });

        // 2. Child tables for 1NF compliance (links, blocks, github contributions)
        Schema::create('project_links', function (Blueprint $table) {
            $table->id();
            $table->foreignId('experient_id')->constrained('experients')->cascadeOnDelete();
            $table->string('label', 100)->default('Link');
            $table->string('url', 2048);
            $table->boolean('is_primary')->default(false);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();

            $table->index(['experient_id', 'sort_order']);
        });

        Schema::create('experient_blocks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('experient_id')->constrained('experients')->cascadeOnDelete();
            $table->unsignedInteger('row_order')->default(0);
            $table->unsignedTinyInteger('columns')->default(1);
            $table->unsignedTinyInteger('col_index')->default(0);
            $table->string('block_type', 20)->default('text'); // text | image
            $table->text('content')->nullable();
            $table->timestamps();

            $table->index(['experient_id', 'row_order', 'col_index']);
        });

        Schema::create('github_contributions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('profile_setting_id')->constrained('profile_settings')->cascadeOnDelete();
            $table->date('date');
            $table->unsignedInteger('count')->default(0);
            $table->unsignedTinyInteger('level')->default(0);
            $table->timestamps();

            $table->unique(['profile_setting_id', 'date']);
        });

        // 3. API Bearer Tokens table (3NF)
        Schema::create('api_tokens', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('name', 120)->default('api-client');
            $table->string('token', 64)->unique(); // SHA-256 hash
            $table->json('abilities')->nullable();
            $table->timestamp('last_used_at')->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->timestamps();
        });

        // 4. Add normalized foreign keys to existing tables
        Schema::table('experients', function (Blueprint $table) {
            $table->foreignId('project_category_id')->nullable()->after('title')
                ->constrained('project_categories')->nullOnDelete();
        });

        Schema::table('certificates', function (Blueprint $table) {
            $table->foreignId('certificate_category_id')->nullable()->after('issuer')
                ->constrained('certificate_categories')->nullOnDelete();
            $table->index('date');
        });

        Schema::table('skills', function (Blueprint $table) {
            $table->foreignId('skill_category_id')->nullable()->after('name')
                ->constrained('skill_categories')->nullOnDelete();
        });

        // 5. Migrate existing data into normalized tables before dropping old columns
        $now = now();

        // 5a. experients -> project_categories & project_links
        $experients = DB::table('experients')->get();
        foreach ($experients as $exp) {
            $catName = trim((string) ($exp->category ?? ''));
            if ($catName === '') {
                $catName = 'Web App';
            }
            $catId = $this->firstOrCreateCategory('project_categories', $catName, $now);
            DB::table('experients')->where('id', $exp->id)->update(['project_category_id' => $catId]);

            $sort = 0;
            $seenUrls = [];
            if (!empty($exp->weblink)) {
                $url = trim((string) $exp->weblink);
                if ($url !== '') {
                    DB::table('project_links')->insert([
                        'experient_id' => $exp->id,
                        'label' => 'Live Demo',
                        'url' => $url,
                        'is_primary' => true,
                        'sort_order' => $sort++,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]);
                    $seenUrls[] = $url;
                }
            }

            $linksJson = !empty($exp->links) ? json_decode((string) $exp->links, true) : [];
            if (is_array($linksJson)) {
                foreach ($linksJson as $lnk) {
                    $url = trim((string) ($lnk['url'] ?? ''));
                    if ($url === '' || in_array($url, $seenUrls, true)) {
                        continue;
                    }
                    $label = trim((string) ($lnk['label'] ?? 'Link'));
                    DB::table('project_links')->insert([
                        'experient_id' => $exp->id,
                        'label' => $label !== '' ? $label : 'Link',
                        'url' => $url,
                        'is_primary' => false,
                        'sort_order' => $sort++,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]);
                    $seenUrls[] = $url;
                }
            }
        }

        // 5b. experient_details -> experient_blocks
        if (Schema::hasTable('experient_details')) {
            $details = DB::table('experient_details')->get();
            foreach ($details as $detail) {
                $rows = !empty($detail->layout_data) ? json_decode((string) $detail->layout_data, true) : [];
                if (!is_array($rows)) {
                    continue;
                }
                foreach ($rows as $rowIndex => $row) {
                    $cols = max(1, min(3, (int) ($row['columns'] ?? 1)));
                    foreach (($row['items'] ?? []) as $colIdx => $item) {
                        $type = (string) ($item['type'] ?? 'empty');
                        if (!in_array($type, ['text', 'image'], true)) {
                            continue;
                        }
                        DB::table('experient_blocks')->insert([
                            'experient_id' => $detail->experient_id,
                            'row_order' => $rowIndex,
                            'columns' => $cols,
                            'col_index' => (int) ($item['index'] ?? $colIdx),
                            'block_type' => $type,
                            'content' => (string) ($item['content'] ?? ''),
                            'created_at' => $now,
                            'updated_at' => $now,
                        ]);
                    }
                }
            }
        }

        // 5c. certificates.category -> certificate_categories
        $certs = DB::table('certificates')->get();
        foreach ($certs as $cert) {
            $catName = trim((string) ($cert->category ?? ''));
            if ($catName !== '') {
                $catId = $this->firstOrCreateCategory('certificate_categories', $catName, $now);
                DB::table('certificates')->where('id', $cert->id)->update(['certificate_category_id' => $catId]);
            }
        }

        // 5d. skills.category -> skill_categories
        $skills = DB::table('skills')->get();
        foreach ($skills as $skill) {
            $catName = trim((string) ($skill->category ?? ''));
            if ($catName !== '') {
                $catId = $this->firstOrCreateCategory('skill_categories', $catName, $now);
                DB::table('skills')->where('id', $skill->id)->update(['skill_category_id' => $catId]);
            }
        }

        // 5e. profile_settings.github_contributions_cache -> github_contributions
        $profiles = DB::table('profile_settings')->get();
        foreach ($profiles as $profile) {
            $cache = !empty($profile->github_contributions_cache)
                ? json_decode((string) $profile->github_contributions_cache, true)
                : null;
            if (!is_array($cache) || empty($cache['days'])) {
                continue;
            }
            foreach ($cache['days'] as $day) {
                if (empty($day['date'])) {
                    continue;
                }
                DB::table('github_contributions')->updateOrInsert(
                    [
                        'profile_setting_id' => $profile->id,
                        'date' => (string) $day['date'],
                    ],
                    [
                        'count' => max(0, (int) ($day['count'] ?? 0)),
                        'level' => max(0, min(4, (int) ($day['level'] ?? 0))),
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]
                );
            }
        }

        // 5f. Normalize tags -> master tags + pivot experient_tag (Many-to-Many 3NF)
        Schema::create('tags_normalized', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100)->unique();
            $table->string('slug', 120)->unique();
            $table->timestamps();
        });

        $oldTags = Schema::hasTable('tags') ? DB::table('tags')->get() : collect();
        $pivotRows = [];
        foreach ($oldTags as $oldTag) {
            $name = trim((string) ($oldTag->name_tag ?? ''));
            if ($name === '') {
                continue;
            }
            $tagId = $this->firstOrCreateCategory('tags_normalized', $name, $now);
            $key = $oldTag->id . '-' . $tagId;
            $pivotRows[$key] = [
                'experient_id' => $oldTag->id,
                'tag_id' => $tagId,
            ];
        }

        Schema::dropIfExists('tags');
        Schema::rename('tags_normalized', 'tags');

        Schema::create('experient_tag', function (Blueprint $table) {
            $table->foreignId('experient_id')->constrained('experients')->cascadeOnDelete();
            $table->foreignId('tag_id')->constrained('tags')->cascadeOnDelete();
            $table->primary(['experient_id', 'tag_id']);
        });

        if (!empty($pivotRows)) {
            DB::table('experient_tag')->insert(array_values($pivotRows));
        }

        // 6. Drop denormalized legacy columns & experient_details table
        Schema::dropIfExists('experient_details');

        Schema::table('experients', function (Blueprint $table) {
            $cols = array_filter(['category', 'weblink', 'links'], fn ($c) => Schema::hasColumn('experients', $c));
            if ($cols) {
                $table->dropColumn($cols);
            }
        });

        Schema::table('certificates', function (Blueprint $table) {
            if (Schema::hasColumn('certificates', 'category')) {
                $table->dropColumn('category');
            }
        });

        Schema::table('skills', function (Blueprint $table) {
            if (Schema::hasColumn('skills', 'category')) {
                $table->dropColumn('category');
            }
        });

        Schema::table('profile_settings', function (Blueprint $table) {
            if (Schema::hasColumn('profile_settings', 'github_contributions_cache')) {
                $table->dropColumn('github_contributions_cache');
            }
        });
    }

    public function down(): void
    {
        // Restore legacy columns
        Schema::table('experients', function (Blueprint $table) {
            $table->string('category')->default('Web App')->after('title');
            $table->string('weblink')->nullable()->after('img');
            $table->json('links')->nullable()->after('weblink');
            $table->dropConstrainedForeignId('project_category_id');
        });

        Schema::table('certificates', function (Blueprint $table) {
            $table->string('category')->nullable()->after('issuer');
            $table->dropConstrainedForeignId('certificate_category_id');
        });

        Schema::table('skills', function (Blueprint $table) {
            $table->string('category')->nullable()->after('name');
            $table->dropConstrainedForeignId('skill_category_id');
        });

        Schema::table('profile_settings', function (Blueprint $table) {
            $table->json('github_contributions_cache')->nullable()->after('cv_url');
        });

        Schema::create('experient_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('experient_id')->constrained('experients')->cascadeOnDelete();
            $table->json('layout_data')->nullable();
            $table->timestamps();
        });

        Schema::dropIfExists('experient_tag');
        Schema::dropIfExists('tags');
        Schema::create('tags', function (Blueprint $table) {
            $table->id('id_tag');
            $table->unsignedBigInteger('id');
            $table->string('name_tag');
            $table->timestamps();
            $table->foreign('id')->references('id')->on('experients')->onDelete('cascade');
        });

        Schema::dropIfExists('api_tokens');
        Schema::dropIfExists('github_contributions');
        Schema::dropIfExists('experient_blocks');
        Schema::dropIfExists('project_links');
        Schema::dropIfExists('skill_categories');
        Schema::dropIfExists('certificate_categories');
        Schema::dropIfExists('project_categories');
    }

    private function firstOrCreateCategory(string $table, string $name, $now): int
    {
        $slug = Str::slug($name);
        if ($slug === '') {
            $slug = 'item-' . substr(md5($name), 0, 8);
        }

        $existing = DB::table($table)->where('slug', $slug)->orWhere('name', $name)->first();
        if ($existing) {
            return (int) $existing->id;
        }

        return (int) DB::table($table)->insertGetId([
            'name' => $name,
            'slug' => $slug,
            'created_at' => $now,
            'updated_at' => $now,
        ]);
    }
};
