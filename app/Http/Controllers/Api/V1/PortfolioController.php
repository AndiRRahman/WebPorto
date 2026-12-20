<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\ExperientResource;
use App\Http\Resources\ProfileResource;
use App\Models\Certificate;
use App\Models\Experient;
use App\Models\ProfileSetting;
use App\Models\Skill;
use App\Services\GithubContributionService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PortfolioController extends Controller
{
    public function summary(): JsonResponse
    {
        $profile = ProfileSetting::current();
        $featured = Experient::with(['tags', 'projectCategory', 'projectLinks'])
            ->latest()
            ->take(3)
            ->get();

        return response()->json([
            'data' => [
                'stats' => [
                    'project_count' => Experient::count(),
                    'skill_count' => Skill::count(),
                    'certificate_count' => Certificate::count(),
                ],
                'profile' => new ProfileResource($profile),
                'featured_projects' => ExperientResource::collection($featured),
            ],
        ]);
    }

    public function profile(): ProfileResource
    {
        return new ProfileResource(ProfileSetting::current());
    }

    public function updateProfile(Request $request): ProfileResource
    {
        $validated = $request->validate([
            'name' => ['nullable', 'string', 'max:120'],
            'headline' => ['nullable', 'string', 'max:180'],
            'bio' => ['nullable', 'string', 'max:1000'],
            'is_available' => ['nullable', 'boolean'],
            'availability_text' => ['nullable', 'string', 'max:120'],
            'photo' => ['nullable', 'string', 'max:2048'],
            'github_username' => ['nullable', 'string', 'max:100', 'regex:/^[A-Za-z0-9-]+$/'],
            'github_url' => ['nullable', 'url', 'max:2048'],
            'linkedin_url' => ['nullable', 'url', 'max:2048'],
            'email' => ['nullable', 'email', 'max:255'],
            'cv_url' => ['nullable', 'string', 'max:2048'],
        ]);

        $profile = ProfileSetting::query()->first() ?? new ProfileSetting();
        $profile->fill($validated);
        $profile->save();

        return new ProfileResource($profile->fresh());
    }

    public function syncGithub(GithubContributionService $github): JsonResponse
    {
        $profile = ProfileSetting::query()->first();

        if (!$profile || empty($profile->github_username)) {
            return response()->json([
                'message' => 'GitHub username is not configured.',
            ], 422);
        }

        $result = $github->sync($profile);

        if (!$result['ok']) {
            return response()->json([
                'message' => $result['message'],
            ], 502);
        }

        return response()->json([
            'message' => $result['message'],
            'data' => $result['data'],
        ]);
    }
}
