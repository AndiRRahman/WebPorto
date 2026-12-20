<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Experient extends Model
{
    public const DEFAULT_CATEGORIES = [
        'Web App',
        'Mobile App',
        'UI/UX Design',
        'API / Backend',
        'Desktop App',
        'Game / 3D',
        'Data / AI',
        'Open Source',
        'Other',
    ];

    protected $fillable = ['title', 'project_category_id', 'description', 'img'];

    protected $with = ['projectCategory', 'projectLinks'];

    public function projectCategory()
    {
        return $this->belongsTo(ProjectCategory::class, 'project_category_id');
    }

    public function projectLinks()
    {
        return $this->hasMany(ProjectLink::class, 'experient_id')->orderBy('sort_order');
    }

    public function blocks()
    {
        return $this->hasMany(ExperientBlock::class, 'experient_id')
            ->orderBy('row_order')
            ->orderBy('col_index');
    }

    public function tags()
    {
        return $this->belongsToMany(Tag::class, 'experient_tag', 'experient_id', 'tag_id');
    }

    /**
     * Backward-compatible category accessor returning category name string.
     */
    public function getCategoryAttribute(): string
    {
        return $this->projectCategory?->name ?? 'Web App';
    }

    /**
     * Backward-compatible primary weblink accessor.
     */
    public function getWeblinkAttribute(): ?string
    {
        return $this->projectLinks->firstWhere('is_primary', true)?->url;
    }

    /**
     * Backward-compatible secondary links array accessor for form views.
     *
     * @return array<int, array{label: string, url: string}>
     */
    public function getLinksAttribute(): array
    {
        return $this->projectLinks
            ->where('is_primary', false)
            ->values()
            ->map(fn (ProjectLink $l) => ['label' => $l->label, 'url' => $l->url])
            ->all();
    }

    /**
     * Normalized list of all links (primary first, then secondary).
     *
     * @return array<int, array{label: string, url: string, is_primary?: bool}>
     */
    public function allLinks(): array
    {
        return $this->projectLinks
            ->sortByDesc('is_primary')
            ->values()
            ->map(fn (ProjectLink $l) => [
                'label' => $l->label,
                'url' => $l->url,
                'is_primary' => (bool) $l->is_primary,
            ])
            ->all();
    }

    /**
     * Reconstruct nested row/column layout_data from normalized experient_blocks.
     *
     * @return array<int, array{type: string, columns: int, items: array}>
     */
    public function layoutData(): array
    {
        $blocks = $this->relationLoaded('blocks') ? $this->blocks : $this->blocks()->get();
        if ($blocks->isEmpty()) {
            return [];
        }

        $rows = [];
        foreach ($blocks->groupBy('row_order') as $rowBlocks) {
            $cols = max(1, min(3, (int) ($rowBlocks->first()->columns ?? 1)));
            $indexed = $rowBlocks->keyBy('col_index');
            $items = [];
            for ($i = 0; $i < $cols; $i++) {
                $b = $indexed->get($i);
                $items[] = [
                    'index' => $i,
                    'type' => $b ? $b->block_type : 'empty',
                    'content' => $b ? (string) $b->content : '',
                ];
            }
            $rows[] = [
                'type' => 'row',
                'columns' => $cols,
                'items' => $items,
            ];
        }

        return $rows;
    }

    /**
     * Sync primary + secondary links into normalized project_links table.
     *
     * @param  array<int, array{label?: string, url?: string}>  $secondaryLinks
     */
    public function syncLinks(?string $primaryUrl, array $secondaryLinks = []): void
    {
        $this->projectLinks()->delete();

        $sort = 0;
        $seen = [];

        $cleanPrimary = trim((string) $primaryUrl);
        if ($cleanPrimary !== '') {
            $this->projectLinks()->create([
                'label' => 'Live Demo',
                'url' => $cleanPrimary,
                'is_primary' => true,
                'sort_order' => $sort++,
            ]);
            $seen[] = $cleanPrimary;
        }

        foreach ($secondaryLinks as $lnk) {
            $url = trim((string) ($lnk['url'] ?? ''));
            if ($url === '' || in_array($url, $seen, true)) {
                continue;
            }
            $label = trim((string) ($lnk['label'] ?? 'Link'));
            $this->projectLinks()->create([
                'label' => $label !== '' ? $label : 'Link',
                'url' => $url,
                'is_primary' => false,
                'sort_order' => $sort++,
            ]);
            $seen[] = $url;
        }
    }

    /**
     * Sync tag names via normalized master tags + experient_tag pivot.
     *
     * @param  array<int, string>  $tagNames
     */
    public function syncTagNames(array $tagNames): void
    {
        $ids = [];
        foreach (array_unique(array_filter(array_map('trim', $tagNames))) as $name) {
            $ids[] = Tag::resolveId($name);
        }
        $this->tags()->sync($ids);
    }

    /**
     * Sync builder rows into normalized experient_blocks table.
     *
     * @param  array<int, array<string, mixed>>  $rows
     */
    public function syncLayoutBlocks(array $rows): void
    {
        $this->blocks()->delete();

        foreach ($rows as $rowOrder => $row) {
            $cols = max(1, min(3, (int) ($row['columns'] ?? 1)));
            foreach (($row['items'] ?? []) as $colIdx => $item) {
                $type = (string) ($item['type'] ?? 'empty');
                if (!in_array($type, ['text', 'image'], true)) {
                    continue;
                }
                $this->blocks()->create([
                    'row_order' => $rowOrder,
                    'columns' => $cols,
                    'col_index' => (int) ($item['index'] ?? $colIdx),
                    'block_type' => $type,
                    'content' => (string) ($item['content'] ?? ''),
                ]);
            }
        }
    }
}
