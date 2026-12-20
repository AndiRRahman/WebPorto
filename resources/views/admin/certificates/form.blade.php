@php $isEdit = (bool) $certificate->id; @endphp
<x-admin-layout
    :title="$isEdit ? 'Edit Sertifikat' : 'Tambah Sertifikat'"
    :heading="$isEdit ? 'Edit Sertifikat' : 'Tambah Sertifikat Baru'"
    subheading="Masukkan detail sertifikat, upload atau tempel URL gambar, serta tautan verifikasi kredensial."
>
    <x-slot:actions>
        <a href="{{ route('certificates.index') }}"
           class="px-4 py-2 rounded-xl border border-zinc-200 dark:border-zinc-800 text-sm font-medium hover:bg-zinc-100 dark:hover:bg-zinc-800">
            ← Kembali
        </a>
    </x-slot:actions>

    <form action="{{ $isEdit ? route('certificates.update', $certificate->id) : route('certificates.store') }}"
          method="POST"
          enctype="multipart/form-data"
          class="space-y-6 max-w-3xl">
        @csrf
        @if($isEdit)
            @method('PUT')
        @endif

        <div class="p-6 rounded-2xl border border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-900 space-y-5">
            <h2 class="text-sm font-semibold uppercase tracking-wider text-zinc-500 dark:text-zinc-400">Detail Sertifikat</h2>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="name" class="block text-sm font-medium mb-1.5">Nama Sertifikat <span class="text-red-500">*</span></label>
                    <input type="text" id="name" name="name" value="{{ old('name', $certificate->name) }}" required
                           placeholder="Contoh: AWS Certified Cloud Practitioner"
                           class="w-full px-3.5 py-2.5 rounded-xl border border-zinc-200 dark:border-zinc-800 bg-zinc-50 dark:bg-zinc-950 text-sm focus:outline-none focus:border-emerald-500">
                    @error('name') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="issuer" class="block text-sm font-medium mb-1.5">Penerbit / Organisasi <span class="text-red-500">*</span></label>
                    <input type="text" id="issuer" name="issuer" value="{{ old('issuer', $certificate->issuer) }}" required
                           placeholder="Contoh: Dicoding, Coursera, Google"
                           class="w-full px-3.5 py-2.5 rounded-xl border border-zinc-200 dark:border-zinc-800 bg-zinc-50 dark:bg-zinc-950 text-sm focus:outline-none focus:border-emerald-500">
                    @error('issuer') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="category" class="block text-sm font-medium mb-1.5">Kategori Sertifikat</label>
                    <input type="text" id="category" name="category" list="certificate-categories"
                           value="{{ old('category', $certificate->category) }}"
                           placeholder="Pilih atau ketik kategori..."
                           class="w-full px-3.5 py-2.5 rounded-xl border border-zinc-200 dark:border-zinc-800 bg-zinc-50 dark:bg-zinc-950 text-sm focus:outline-none focus:border-emerald-500">
                    <datalist id="certificate-categories">
                        @foreach($categories as $cat)
                            <option value="{{ $cat }}"></option>
                        @endforeach
                    </datalist>
                </div>

                <div>
                    <label for="date" class="block text-sm font-medium mb-1.5">Tanggal Terbit</label>
                    <input type="date" id="date" name="date" value="{{ old('date', $certificate->date) }}"
                           class="w-full px-3.5 py-2.5 rounded-xl border border-zinc-200 dark:border-zinc-800 bg-zinc-50 dark:bg-zinc-950 text-sm focus:outline-none focus:border-emerald-500">
                </div>
            </div>

            <div>
                <label for="link" class="block text-sm font-medium mb-1.5">Link Verifikasi / Kredensial (URL)</label>
                <input type="url" id="link" name="link" value="{{ old('link', $certificate->link) }}"
                       placeholder="https://www.credly.com/badges/..."
                       class="w-full px-3.5 py-2.5 rounded-xl border border-zinc-200 dark:border-zinc-800 bg-zinc-50 dark:bg-zinc-950 text-sm focus:outline-none focus:border-emerald-500">
                @error('link') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="p-6 rounded-2xl border border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-900 space-y-4">
            <h2 class="text-sm font-semibold uppercase tracking-wider text-zinc-500 dark:text-zinc-400">Gambar Sertifikat</h2>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="img" class="block text-sm font-medium mb-1.5">URL Gambar</label>
                    <input type="text" id="img" name="img" value="{{ old('img', $certificate->img) }}"
                           placeholder="https://..."
                           class="w-full px-3.5 py-2.5 rounded-xl border border-zinc-200 dark:border-zinc-800 bg-zinc-50 dark:bg-zinc-950 text-sm focus:outline-none focus:border-emerald-500">
                    @error('img') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="img_file" class="block text-sm font-medium mb-1.5">Atau Upload Gambar (opsional, maks 4MB)</label>
                    <input type="file" id="img_file" name="img_file" accept="image/*"
                           class="w-full text-sm file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-emerald-500/10 file:text-emerald-600 dark:file:text-emerald-400 hover:file:bg-emerald-500/20">
                    @error('img_file') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                </div>
            </div>

            @if($certificate->img)
                <div class="pt-2">
                    <span class="block text-xs text-zinc-500 mb-1.5">Preview saat ini:</span>
                    <img src="{{ $certificate->img }}" alt="{{ $certificate->name }}" class="h-32 rounded-xl object-cover border border-zinc-200 dark:border-zinc-800">
                </div>
            @endif
        </div>

        <div class="flex items-center gap-3">
            <button type="submit"
                    class="px-6 py-2.5 rounded-xl bg-emerald-500 hover:bg-emerald-600 text-white text-sm font-semibold transition-colors cursor-pointer">
                {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Sertifikat' }}
            </button>
            <a href="{{ route('certificates.index') }}"
               class="px-5 py-2.5 rounded-xl border border-zinc-200 dark:border-zinc-800 text-sm font-medium hover:bg-zinc-100 dark:hover:bg-zinc-800">
                Batal
            </a>
        </div>
    </form>
</x-admin-layout>
