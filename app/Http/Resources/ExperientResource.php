<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ExperientResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'category' => $this->category,
            'category_slug' => $this->projectCategory?->slug,
            'description' => $this->description,
            'img' => $this->img,
            'weblink' => $this->weblink,
            'links' => $this->links,
            'all_links' => $this->allLinks(),
            'tags' => $this->whenLoaded('tags', fn () => $this->tags->pluck('name')->values()->all(), []),
            'layout_data' => $this->whenLoaded('blocks', fn () => $this->layoutData()),
            'created_at' => $this->created_at?->toIso8601String(),
            'updated_at' => $this->updated_at?->toIso8601String(),
        ];
    }
}
