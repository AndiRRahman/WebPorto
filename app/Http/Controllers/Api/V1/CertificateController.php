<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\CertificateResource;
use App\Models\Certificate;
use App\Models\CertificateCategory;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;

class CertificateController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $validated = $request->validate([
            'category' => ['nullable', 'string', 'max:100'],
            'q' => ['nullable', 'string', 'max:200'],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:50'],
        ]);

        $query = Certificate::with('certificateCategory')->orderByDesc('date')->latest();

        if (!empty($validated['category'])) {
            $cat = $validated['category'];
            $query->whereHas('certificateCategory', fn ($q) => $q->where('name', $cat)->orWhere('slug', $cat));
        }

        if (!empty($validated['q'])) {
            $search = trim($validated['q']);
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('issuer', 'like', "%{$search}%");
            });
        }

        return CertificateResource::collection($query->paginate((int) ($validated['per_page'] ?? 12)));
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $this->validatePayload($request);

        $certificate = Certificate::create([
            'name' => $validated['name'],
            'issuer' => $validated['issuer'],
            'certificate_category_id' => CertificateCategory::resolveId($validated['category'] ?? null),
            'date' => $validated['date'] ?? null,
            'img' => $validated['img'] ?? null,
            'link' => $validated['link'] ?? null,
        ]);

        return (new CertificateResource($certificate->load('certificateCategory')))
            ->response()
            ->setStatusCode(201);
    }

    public function update(Request $request, Certificate $certificate): CertificateResource
    {
        $validated = $this->validatePayload($request);

        $certificate->update([
            'name' => $validated['name'],
            'issuer' => $validated['issuer'],
            'certificate_category_id' => CertificateCategory::resolveId($validated['category'] ?? null),
            'date' => $validated['date'] ?? null,
            'img' => $validated['img'] ?? $certificate->img,
            'link' => $validated['link'] ?? null,
        ]);

        return new CertificateResource($certificate->fresh('certificateCategory'));
    }

    public function destroy(Certificate $certificate): Response
    {
        $certificate->delete();

        return response()->noContent();
    }

    private function validatePayload(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'issuer' => ['required', 'string', 'max:255'],
            'category' => ['nullable', 'string', 'max:100'],
            'date' => ['nullable', 'date'],
            'img' => ['nullable', 'string', 'max:2048'],
            'link' => ['nullable', 'url', 'max:2048'],
        ]);
    }
}
