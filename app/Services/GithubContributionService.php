<?php

namespace App\Services;

use App\Models\ProfileSetting;
use Illuminate\Support\Facades\Http;

class GithubContributionService
{
    /**
     * Sync contributions for the given profile setting and persist into cache columns.
     *
     * @return array{ok: bool, message: string, data?: array}
     */
    public function sync(ProfileSetting $profile): array
    {
        $username = trim((string) $profile->github_username);
        if ($username === '') {
            return [
                'ok' => false,
                'message' => 'Username GitHub belum diisi.',
            ];
        }

        $result = null;

        // 1. Official GitHub GraphQL API when a Personal Access Token is configured
        if (!empty($profile->github_token)) {
            $result = $this->fetchViaGraphQL($username, (string) $profile->github_token);
        }

        // 2. Public GitHub contributions JSON mirror (no token needed)
        if ($result === null) {
            $result = $this->fetchViaPublicApi($username);
        }

        // 3. Direct GitHub public contributions HTML fragment fallback
        if ($result === null) {
            $result = $this->fetchViaGithubHtml($username);
        }

        if ($result === null) {
            return [
                'ok' => false,
                'message' => "Gagal mengambil data kontribusi GitHub untuk @{$username}. Periksa username atau koneksi internet server.",
            ];
        }

        $stats = ProfileSetting::computeContributionStats($result['days']);

        // Persist daily contributions into normalized github_contributions table
        $profile->githubContributions()->delete();
        $now = now();
        $rows = [];
        foreach ($result['days'] as $day) {
            if (empty($day['date'])) {
                continue;
            }
            $rows[] = [
                'profile_setting_id' => $profile->id,
                'date' => (string) $day['date'],
                'count' => max(0, (int) ($day['count'] ?? 0)),
                'level' => max(0, min(4, (int) ($day['level'] ?? 0))),
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        if (!empty($rows)) {
            foreach (array_chunk($rows, 200) as $chunk) {
                $profile->githubContributions()->insert($chunk);
            }
        }

        $profile->github_synced_at = $now;
        $profile->save();
        $profile->unsetRelation('githubContributions');

        $total = $stats['total'];

        return [
            'ok' => true,
            'message' => "Berhasil sinkronisasi {$total} kontribusi GitHub untuk @{$username}.",
            'data' => $profile->github_contributions_cache,
        ];
    }

    private function fetchViaGraphQL(string $username, string $token): ?array
    {
        try {
            $query = <<<'GRAPHQL'
query($login: String!) {
  user(login: $login) {
    contributionsCollection {
      contributionCalendar {
        totalContributions
        weeks {
          contributionDays {
            date
            contributionCount
            contributionLevel
          }
        }
      }
    }
  }
}
GRAPHQL;

            $response = Http::withToken($token)
                ->timeout(10)
                ->post('https://api.github.com/graphql', [
                    'query' => $query,
                    'variables' => ['login' => $username],
                ]);

            if (!$response->ok()) {
                return null;
            }

            $calendar = $response->json('data.user.contributionsCollection.contributionCalendar');
            if (!is_array($calendar) || empty($calendar['weeks'])) {
                return null;
            }

            $levelMap = [
                'NONE' => 0,
                'FIRST_QUARTILE' => 1,
                'SECOND_QUARTILE' => 2,
                'THIRD_QUARTILE' => 3,
                'FOURTH_QUARTILE' => 4,
            ];

            $days = [];
            foreach ($calendar['weeks'] as $week) {
                foreach ($week['contributionDays'] ?? [] as $day) {
                    $days[] = [
                        'date' => (string) ($day['date'] ?? ''),
                        'count' => (int) ($day['contributionCount'] ?? 0),
                        'level' => $levelMap[$day['contributionLevel'] ?? 'NONE'] ?? 0,
                    ];
                }
            }

            return [
                'total' => (int) ($calendar['totalContributions'] ?? 0),
                'days' => $days,
            ];
        } catch (\Throwable) {
            return null;
        }
    }

    private function fetchViaPublicApi(string $username): ?array
    {
        try {
            $response = Http::timeout(10)
                ->acceptJson()
                ->get("https://github-contributions-api.jogruber.de/v4/{$username}", ['y' => 'last']);

            if (!$response->ok()) {
                return null;
            }

            $contributions = $response->json('contributions');
            if (!is_array($contributions) || empty($contributions)) {
                return null;
            }

            $days = [];
            foreach ($contributions as $item) {
                if (empty($item['date'])) {
                    continue;
                }
                $days[] = [
                    'date' => (string) $item['date'],
                    'count' => (int) ($item['count'] ?? 0),
                    'level' => max(0, min(4, (int) ($item['level'] ?? 0))),
                ];
            }

            if (empty($days)) {
                return null;
            }

            $total = $response->json('total.lastYear');

            return [
                'total' => is_numeric($total) ? (int) $total : null,
                'days' => $days,
            ];
        } catch (\Throwable) {
            return null;
        }
    }

    private function fetchViaGithubHtml(string $username): ?array
    {
        try {
            $response = Http::timeout(10)
                ->withHeaders(['User-Agent' => 'WebPorto-App'])
                ->get("https://github.com/users/{$username}/contributions");

            if (!$response->ok()) {
                return null;
            }

            $html = $response->body();
            preg_match_all(
                '/data-date="(\d{4}-\d{2}-\d{2})"[^>]*data-level="(\d)"/i',
                $html,
                $matches,
                PREG_SET_ORDER
            );

            if (empty($matches)) {
                return null;
            }

            $days = [];
            foreach ($matches as $m) {
                $level = max(0, min(4, (int) $m[2]));
                $days[] = [
                    'date' => $m[1],
                    'count' => $level > 0 ? $level : 0,
                    'level' => $level,
                ];
            }

            usort($days, fn ($a, $b) => strcmp($a['date'], $b['date']));

            return [
                'total' => null,
                'days' => $days,
            ];
        } catch (\Throwable) {
            return null;
        }
    }

    /**
     * @param  array<int, array{date: string, count: int, level: int}>  $days
     * @return array{total: int, current_streak: int, longest_streak: int, best_day: array{date: string, count: int}|null}
     */
    private function computeStats(array $days): array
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

        // Current streak from the end (allow today to be 0 if yesterday was active)
        $current = 0;
        $n = count($days);
        $i = $n - 1;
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
