<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Certificate;
use App\Models\CertificateCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CertificateController extends Controller
{
    public function index(Request $request)
    {
        $selectedCategory = $request->query('category');
        $search = trim((string) $request->query('q', ''));

        $query = Certificate::with('certificateCategory')->latest();

        if ($selectedCategory) {
            $query->whereHas('certificateCategory', fn ($q) => $q->where('name', $selectedCategory));
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('issuer', 'like', "%{$search}%")
                  ->orWhereHas('certificateCategory', fn ($cq) => $cq->where('name', 'like', "%{$search}%"));
            });
        }

        $certificates = $query->get();
        $categories = $this->availableCategories();

        return view('admin.certificates.index', compact('certificates', 'categories', 'selectedCategory', 'search'));
    }

    public function create()
    {
        return view('admin.certificates.form', [
            'certificate' => new Certificate(),
            'categories' => $this->availableCategories(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $this->validateCertificate($request, isUpdate: false);
        $data = $this->prepareData($request, $validated);

        Certificate::create($data);

        return redirect()->route('certificates.index')->with('success', 'Sertifikat berhasil ditambahkan.');
    }

    public function edit(Certificate $certificate)
    {
        return view('admin.certificates.form', [
            'certificate' => $certificate,
            'categories' => $this->availableCategories(),
        ]);
    }

    public function update(Request $request, Certificate $certificate)
    {
        $validated = $this->validateCertificate($request, isUpdate: true, existingImg: $certificate->img);
        $data = $this->prepareData($request, $validated, $certificate->img);

        $certificate->update($data);

        return redirect()->route('certificates.index')->with('success', 'Sertifikat berhasil diperbarui.');
    }

    public function destroy(Certificate $certificate)
    {
        $certificate->delete();

        return redirect()->route('certificates.index')->with('success', 'Sertifikat berhasil dihapus.');
    }

    private function validateCertificate(Request $request, bool $isUpdate, ?string $existingImg = null): array
    {
        $requireImg = !$request->hasFile('img_file') && (!$isUpdate || empty($existingImg));

        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'issuer' => ['required', 'string', 'max:255'],
            'category' => ['nullable', 'string', 'max:100'],
            'date' => ['nullable', 'date'],
            'img' => [$requireImg ? 'required' : 'nullable', 'string', 'max:2048'],
            'img_file' => ['nullable', 'image', 'max:4096'],
            'link' => ['nullable', 'url', 'max:2048'],
        ], [
            'img.required' => 'Masukkan URL gambar atau upload file gambar sertifikat.',
            'link.url' => 'Link verifikasi harus berupa URL yang valid (contoh: https://coursera.org/verify/...).',
        ]);
    }

    private function prepareData(Request $request, array $validated, ?string $fallbackImg = null): array
    {
        $imgPath = $validated['img'] ?? $fallbackImg;

        if ($request->hasFile('img_file')) {
            $stored = $request->file('img_file')->store('certificates', 'public');
            $imgPath = Storage::url($stored);
        }

        return [
            'name' => $validated['name'],
            'issuer' => $validated['issuer'],
            'certificate_category_id' => CertificateCategory::resolveId($validated['category'] ?? null),
            'date' => $validated['date'] ?? null,
            'img' => $imgPath,
            'link' => $validated['link'] ?? null,
        ];
    }

    private function availableCategories(): array
    {
        $existing = CertificateCategory::query()->orderBy('name')->pluck('name')->all();

        return array_values(array_unique(array_merge(Certificate::DEFAULT_CATEGORIES, $existing)));
    }
}
