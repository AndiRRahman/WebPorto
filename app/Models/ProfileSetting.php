<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

class ProfileSetting extends Model
{
    protected $fillable = [
        'name',
        'headline',
        'bio',
        'is_available',
        'availability_text',
        'photo',
        'github_username',
        'github_token',
        'github_url',
        'linkedin_url',
        'email',
        'cv_url',
        'github_synced_at',
    ];

    protected $hidden = ['github_token'];

    protected $casts = [
        'is_available' => 'boolean',
        'github_synced_at' => 'datetime',
    ];

    public function githubContributions()
    {
        return $this->hasMany(GithubContribution::class, 'profile_setting_id')->orderBy('date');
    }

    /**
     * Safely retrieve the singleton profile setting record (or empty instance if table not migrated yet).
     */
    public static function current(): self
    {
        if (!Schema::hasTable('profile_settings')) {
            return new self();
        }

        return static::query()->first() ?? new self();
    }

    /**
     * Compute structured GitHub contribution summary + daily array from normalized github_contributions table.
     */
    public function getGithubContributionsCacheAttribute(): ?array
    {
        if (!$this->exists || !Schema::hasTable('github_contributions')) {
            return null;
        }

        $rows = $this->relationLoaded('githubContributions')
            ? $this->githubContributions
            : $this->githubContributions()->get();

        if ($rows->isEmpty()) {
            return null;
        }

        $days = $rows->map(fn (GithubContribution $r) => [
            'date' => (string) $r->date,
            'count' => (int) $r->count,
            'level' => (int) $r->level,
        ])->values()->all();

        $stats = self::computeContributionStats($days);

        return [
            'username' => $this->github_username,
            'total' => $stats['total'],
            'current_streak' => $stats['current_streak'],
            'longest_streak' => $stats['longest_streak'],
            'best_day' => $stats['best_day'],
            'days' => $days,
        ];
    }

    /**
     * @param  array<int, array{date: string, count: int, level: int}>  $days
     * @return array{total: int, current_streak: int, longest_streak: int, best_day: array{date: string, count: int}|null}
     */
    public static function computeContributionStats(array $days): array
    {
        $total = 0;
        $longest = 0;
        $running = 0;
        $best = null;

        foreach ($days as $day) {
            $count = (int) ($day['count'] ?? 0);
            $total += $count;

            if ($count > 0) {
                $running++;
                if ($running > $longest) {
                    $longest = $running;
                }
                if ($best === null || $count > $best['count']) {
                    $best = ['date' => $day['date'], 'count' => $count];
                }
            } else {
                $running = 0;
            }
        }

        $current = 0;
        $i = count($days) - 1;
        if ($i >= 0 && ($days[$i]['count'] ?? 0) === 0) {
            $i--;
        }
        while ($i >= 0 && ($days[$i]['count'] ?? 0) > 0) {
            $current++;
            $i--;
        }

        return [
            'total' => $total,
            'current_streak' => $current,
            'longest_streak' => $longest,
            'best_day' => $best,
        ];
    }
}
