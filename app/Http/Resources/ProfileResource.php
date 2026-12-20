<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProfileResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'name' => $this->name ?: 'Architect.Logic',
            'headline' => $this->headline ?: 'CS Student & IoT Architect',
            'bio' => $this->bio,
            'is_available' => $this->exists ? (bool) $this->is_available : true,
            'availability_text' => $this->availability_text ?: 'Available for projects',
            'photo' => $this->photo,
            'github_username' => $this->github_username,
            'github_url' => $this->github_url ?: config('portfolio.github_url'),
            'linkedin_url' => $this->linkedin_url ?: config('portfolio.linkedin_url'),
            'email' => $this->email ?: config('portfolio.email'),
            'cv_url' => $this->cv_url ?: config('portfolio.cv_url'),
            'github_synced_at' => $this->github_synced_at?->toIso8601String(),
            'github_contributions' => $this->github_contributions_cache,
        ];
    }
}
