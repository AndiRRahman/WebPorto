<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\ExperientResource;
use App\Models\Experient;
use App\Models\ProjectCategory;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;

class ExperientController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $validated = $request->validate([
            'category' => ['nullable', 'string', 'max:100'],
            'tag' => ['nullable', 'string', 'max:100'],
            'q' => ['nullable', 'string', 'max:200'],
            'sort' => ['nullable', 'in:latest,oldest'],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:50'],
        ]);

        $query = Experient::with(['tags', 'projectCategory', 'projectLinks']);

        if (!empty($validated['category'])) {
            $cat = $validated['category'];
            $query->whereHas('projectCategory', fn ($q) => $q->where('name', $cat)->orWhere('slug', $cat));
        }

        if (!empty($validated['tag'])) {
            $tag = $validated['tag'];
            $query->whereHas('tags', fn ($q) => $q->where('name', $tag)->orWhere('slug', $tag));
        }

        if (!empty($validated['q'])) {
            $search = trim($validated['q']);
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if (($validated['sort'] ?? 'latest') === 'oldest') {
            $query->oldest();
        } else {
            $query->latest();
        }

        $perPage = (int) ($validated['per_page'] ?? 12);

        return ExperientResource::collection($query->paginate($perPage));
    }

    public function show(Experient $experient): ExperientResource
    {
        $experient->load(['tags', 'blocks', 'projectCategory', 'projectLinks']);

        return new ExperientResource($experient);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $this->validatePayload($request);

        $experient = Experient::create([
            'title' => $validated['title'],
            'project_category_id' => ProjectCategory::resolveId($validated['category']),
            'description' => $validated['description'],
            'img' => $validated['img'],
        ]);

        $experient->syncLinks($validated['weblink'] ?? null, $validated['links'] ?? []);
        $experient->syncTagNames($validated['tags'] ?? []);
        $experient->load(['tags', 'blocks', 'projectCategory', 'projectLinks']);

        return (new ExperientResource($experient))
            ->response()
            ->setStatusCode(201);
    }

    public function update(Request $request, Experient $experient): ExperientResource
    {
        $validated = $this->validatePayload($request);

        $experient->update([
            'title' => $validated['title'],
            'project_category_id' => ProjectCategory::resolveId($validated['category']),
            'description' => $validated['description'],
            'img' => $validated['img'],
        ]);

        $experient->syncLinks($validated['weblink'] ?? null, $validated['links'] ?? []);
        $experient->syncTagNames($validated['tags'] ?? []);
        $experient->load(['tags', 'blocks', 'projectCategory', 'projectLinks']);

        return new ExperientResource($experient);
    }

    public function destroy(Experient $experient): Response
    {
        $experient->tags()->detach();
        $experient->delete();

        return response()->noContent();
    }

    public function updateBlocks(Request $request, Experient $experient): ExperientResource
    {
        $validated = $request->validate([
            'layout_data' => ['required', 'array'],
            'layout_data.*.columns' => ['required', 'integer', 'min:1', 'max:3'],
            'layout_data.*.items' => ['required', 'array'],
            'layout_data.*.items.*.type' => ['required', 'in:text,image,empty'],
            'layout_data.*.items.*.content' => ['nullable', 'string'],
        ]);

        $experient->syncLayoutBlocks($validated['layout_data']);
        $experient->load(['tags', 'blocks', 'projectCategory', 'projectLinks']);

        return new ExperientResource($experient);
    }

    private function validatePayload(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:100'],
            'description' => ['required', 'string'],
            'img' => ['required', 'string', 'max:2048'],
            'weblink' => ['nullable', 'url', 'max:2048'],
            'links' => ['nullable', 'array'],
            'links.*.label' => ['nullable', 'string', 'max:100'],
            'links.*.url' => ['required_with:links', 'url', 'max:2048'],
            'tags' => ['nullable', 'array'],
            'tags.*' => ['string', 'max:100'],
        ]);
    }
}
