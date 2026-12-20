<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Experient;
use App\Models\ProjectCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ExperientController extends Controller
{
    public function index(Request $request)
    {
        $selectedCategory = $request->query('category');
        $search = trim((string) $request->query('q', ''));

        $query = Experient::with(['tags', 'projectCategory', 'projectLinks'])->latest();

        if ($selectedCategory) {
            $query->whereHas('projectCategory', fn ($q) => $q->where('name', $selectedCategory));
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhereHas('projectCategory', fn ($cq) => $cq->where('name', 'like', "%{$search}%"));
            });
        }

        $experients = $query->get();
        $categories = $this->availableCategories();

        return view('admin.experients.index', compact('experients', 'categories', 'selectedCategory', 'search'));
    }

    public function create()
    {
        return view('admin.experients.form', [
            'experient' => new Experient(),
            'categories' => $this->availableCategories(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $this->validateExperient($request, isUpdate: false);
        [$data, $secondaryLinks] = $this->prepareData($request, $validated);

        $experient = Experient::create($data);
        $experient->syncLinks($validated['weblink'] ?? null, $secondaryLinks);
        $experient->syncTagNames($this->parseTags($validated['tags'] ?? null));

        return redirect()->route('experients.index')->with('success', 'Project berhasil ditambahkan.');
    }

    public function edit(Experient $experient)
    {
        $experient->load(['tags', 'projectCategory', 'projectLinks']);

        return view('admin.experients.form', [
            'experient' => $experient,
            'categories' => $this->availableCategories(),
        ]);
    }

    public function update(Request $request, Experient $experient)
    {
        $validated = $this->validateExperient($request, isUpdate: true, existingImg: $experient->img);
        [$data, $secondaryLinks] = $this->prepareData($request, $validated, $experient->img);

        $experient->update($data);
        $experient->syncLinks($validated['weblink'] ?? null, $secondaryLinks);
        $experient->syncTagNames($this->parseTags($validated['tags'] ?? null));

        return redirect()->route('experients.index')->with('success', 'Project berhasil diperbarui.');
    }

    public function destroy(Experient $experient)
    {
        $experient->tags()->detach();
        $experient->delete();

        return redirect()->route('experients.index')->with('success', 'Project berhasil dihapus.');
    }

    private function validateExperient(Request $request, bool $isUpdate, ?string $existingImg = null): array
    {
        $requireImg = !$request->hasFile('img_file') && (!$isUpdate || empty($existingImg));

        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:100'],
            'description' => ['required', 'string'],
            'img' => [$requireImg ? 'required' : 'nullable', 'string', 'max:2048'],
            'img_file' => ['nullable', 'image', 'max:4096'],
            'weblink' => ['nullable', 'url', 'max:2048'],
            'link_labels' => ['nullable', 'array'],
            'link_labels.*' => ['nullable', 'string', 'max:100'],
            'link_urls' => ['nullable', 'array'],
            'link_urls.*' => ['nullable', 'url', 'max:2048'],
            'tags' => ['nullable', 'string'],
        ], [
            'img.required' => 'Masukkan URL gambar atau upload file gambar project.',
            'weblink.url' => 'Link utama harus berupa URL yang valid (contoh: https://example.com).',
            'link_urls.*.url' => 'Setiap link tambahan harus berupa URL yang valid (contoh: https://github.com/...).',
        ]);
    }

    /**
     * @return array{0: array<string, mixed>, 1: array<int, array{label: string, url: string}>}
     */
    private function prepareData(Request $request, array $validated, ?string $fallbackImg = null): array
    {
        $imgPath = $validated['img'] ?? $fallbackImg;

        if ($request->hasFile('img_file')) {
            $stored = $request->file('img_file')->store('projects', 'public');
            $imgPath = Storage::url($stored);
        }

        $links = [];
        $labels = $validated['link_labels'] ?? [];
        $urls = $validated['link_urls'] ?? [];

        foreach ($urls as $index => $url) {
            $cleanUrl = trim((string) $url);
            if ($cleanUrl === '') {
                continue;
            }
            $cleanLabel = trim((string) ($labels[$index] ?? ''));
            $links[] = [
                'label' => $cleanLabel !== '' ? $cleanLabel : 'Link',
                'url' => $cleanUrl,
            ];
        }

        return [
            [
                'title' => $validated['title'],
                'project_category_id' => ProjectCategory::resolveId($validated['category']),
                'description' => $validated['description'],
                'img' => $imgPath,
            ],
            $links,
        ];
    }

    /**
     * @return array<int, string>
     */
    private function parseTags(?string $tagsString): array
    {
        if (!$tagsString) {
            return [];
        }

        return array_values(array_unique(array_filter(array_map('trim', explode(',', $tagsString)))));
    }

    private function availableCategories(): array
    {
        $existing = ProjectCategory::query()->orderBy('name')->pluck('name')->all();

        return array_values(array_unique(array_merge(Experient::DEFAULT_CATEGORIES, $existing)));
    }
}
