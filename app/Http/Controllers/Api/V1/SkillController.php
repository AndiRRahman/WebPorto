<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\SkillResource;
use App\Models\Skill;
use App\Models\SkillCategory;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class SkillController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'category' => ['nullable', 'string', 'max:100'],
            'grouped' => ['nullable', 'boolean'],
        ]);

        $query = Skill::with('skillCategory')->orderByDesc('percentage');

        if (!empty($validated['category'])) {
            $cat = $validated['category'];
            $query->whereHas('skillCategory', fn ($q) => $q->where('name', $cat)->orWhere('slug', $cat));
        }

        $skills = $query->get();

        if ($request->boolean('grouped')) {
            $grouped = $skills->groupBy(fn (Skill $s) => $s->category ?: 'Other')
                ->map(fn ($items) => SkillResource::collection($items)->resolve());

            return response()->json(['data' => $grouped]);
        }

        return response()->json([
            'data' => SkillResource::collection($skills)->resolve(),
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $this->validatePayload($request);

        $skill = Skill::create([
            'name' => $validated['name'],
            'skill_category_id' => SkillCategory::resolveId($validated['category'] ?? null),
            'percentage' => $validated['percentage'],
            'icon' => $validated['icon'] ?? null,
        ]);

        return (new SkillResource($skill->load('skillCategory')))
            ->response()
            ->setStatusCode(201);
    }

    public function update(Request $request, Skill $skill): SkillResource
    {
        $validated = $this->validatePayload($request);

        $skill->update([
            'name' => $validated['name'],
            'skill_category_id' => SkillCategory::resolveId($validated['category'] ?? null),
            'percentage' => $validated['percentage'],
            'icon' => $validated['icon'] ?? null,
        ]);

        return new SkillResource($skill->fresh('skillCategory'));
    }

    public function destroy(Skill $skill): Response
    {
        $skill->delete();

        return response()->noContent();
    }

    private function validatePayload(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'category' => ['nullable', 'string', 'max:100'],
            'percentage' => ['required', 'integer', 'min:0', 'max:100'],
            'icon' => ['nullable', 'string', 'max:2000'],
        ]);
    }
}
