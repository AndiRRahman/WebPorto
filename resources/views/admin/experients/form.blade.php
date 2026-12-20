@php
    $isEdit = (bool) $experient->id;
    $existingLinks = old('link_urls')
        ? collect(old('link_urls'))->map(fn ($url, $i) => [
            'label' => old('link_labels')[$i] ?? '',
            'url' => $url,
        ])->values()->all()
        : ($experient->links ?? []);
@endphp
<x-admin-layout
    :title="$isEdit ? 'Edit Project' : 'Tambah Project'"
    :heading="$isEdit ? 'Edit Project' : 'Tambah Project Baru'"
    subheading="Pilih jenis project atau tulis kategori custom, lalu tambahkan sebanyak mungkin link (Demo, GitHub, Figma, Docs, dll.)."
>
    <x-slot:actions>
        <a href="{{ route('experients.index') }}"
           class="px-4 py-2 rounded-xl border border-zinc-200 dark:border-zinc-800 text-sm font-medium hover:bg-zinc-100 dark:hover:bg-zinc-800">
            ← Kembali
        </a>
    </x-slot:actions>

    <form action="{{ $isEdit ? route('experients.update', $experient->id) : route('experients.store') }}"
          method="POST"
          enctype="multipart/form-data"
          class="space-y-6 max-w-3xl">
        @csrf
        @if($isEdit)
            @method('PUT')
        @endif

        <div class="p-6 rounded-2xl border border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-900 space-y-5">
            <h2 class="text-sm font-semibold uppercase tracking-wider text-zinc-500 dark:text-zinc-400">Informasi Utama</h2>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="title" class="block text-sm font-medium mb-1.5">Judul Project <span class="text-red-500">*</span></label>
                    <input type="text" id="title" name="title" value="{{ old('title', $experient->title) }}" required
                           placeholder="Contoh: Sistem Manajemen Inventaris"
                           class="w-full px-3.5 py-2.5 rounded-xl border border-zinc-200 dark:border-zinc-800 bg-zinc-50 dark:bg-zinc-950 text-sm focus:outline-none focus:border-emerald-500">
                    @error('title') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="category" class="block text-sm font-medium mb-1.5">Jenis Project <span class="text-red-500">*</span></label>
                    <input type="text" id="category" name="category" list="project-categories"
                           value="{{ old('category', $experient->category ?: 'Web App') }}" required
                           placeholder="Pilih atau ketik jenis project..."
                           class="w-full px-3.5 py-2.5 rounded-xl border border-zinc-200 dark:border-zinc-800 bg-zinc-50 dark:bg-zinc-950 text-sm focus:outline-none focus:border-emerald-500">
                    <datalist id="project-categories">
                        @foreach($categories as $cat)
                            <option value="{{ $cat }}"></option>
                        @endforeach
                    </datalist>
                    <p class="mt-1 text-xs text-zinc-500 dark:text-zinc-400">Bisa pilih dari daftar atau ketik jenis baru (mis. IoT, CLI Tool, SaaS).</p>
                    @error('category') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                </div>
            </div>

            <div>
                <label for="description" class="block text-sm font-medium mb-1.5">Deskripsi Project <span class="text-red-500">*</span></label>
                <textarea id="description" name="description" rows="4" required
                          placeholder="Jelaskan masalah yang diselesaikan, fitur utama, dan teknologi yang dipakai..."
                          class="w-full px-3.5 py-2.5 rounded-xl border border-zinc-200 dark:border-zinc-800 bg-zinc-50 dark:bg-zinc-950 text-sm focus:outline-none focus:border-emerald-500">{{ old('description', $experient->description) }}</textarea>
                @error('description') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="tags" class="block text-sm font-medium mb-1.5">Tech Stack / Tags</label>
                <input type="text" id="tags" name="tags"
                       value="{{ old('tags', $isEdit ? $experient->tags->pluck('name_tag')->implode(', ') : '') }}"
                       placeholder="Laravel, Tailwind, PostgreSQL, Docker (pisahkan dengan koma)"
                       class="w-full px-3.5 py-2.5 rounded-xl border border-zinc-200 dark:border-zinc-800 bg-zinc-50 dark:bg-zinc-950 text-sm focus:outline-none focus:border-emerald-500">
            </div>
        </div>

        {{-- Media / Thumbnail --}}
        <div class="p-6 rounded-2xl border border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-900 space-y-4">
            <h2 class="text-sm font-semibold uppercase tracking-wider text-zinc-500 dark:text-zinc-400">Thumbnail / Gambar Project</h2>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="img" class="block text-sm font-medium mb-1.5">URL Gambar</label>
                    <input type="text" id="img" name="img" value="{{ old('img', $experient->img) }}"
                           placeholder="https://images.unsplash.com/..."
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

            @if($experient->img)
                <div class="pt-2">
                    <span class="block text-xs text-zinc-500 mb-1.5">Preview saat ini:</span>
                    <img src="{{ $experient->img }}" alt="{{ $experient->title }}" class="h-32 rounded-xl object-cover border border-zinc-200 dark:border-zinc-800">
                </div>
            @endif
        </div>

        {{-- Links --}}
        <div class="p-6 rounded-2xl border border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-900 space-y-4">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-sm font-semibold uppercase tracking-wider text-zinc-500 dark:text-zinc-400">Tautan Project (Links)</h2>
                    <p class="text-xs text-zinc-500 dark:text-zinc-400 mt-0.5">Tambahkan link utama dan link tambahan seperti GitHub, Figma, Play Store, atau dokumentasi.</p>
                </div>
                <button type="button" id="add-link-row"
                        class="px-3 py-1.5 rounded-lg border border-emerald-500/40 bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 text-xs font-semibold hover:bg-emerald-500/20 cursor-pointer">
                    + Tambah Link
                </button>
            </div>

            <div>
                <label for="weblink" class="block text-sm font-medium mb-1.5">Link Utama (Live Demo / Website)</label>
                <input type="url" id="weblink" name="weblink" value="{{ old('weblink', $experient->weblink) }}"
                       placeholder="https://demo.example.com"
                       class="w-full px-3.5 py-2.5 rounded-xl border border-zinc-200 dark:border-zinc-800 bg-zinc-50 dark:bg-zinc-950 text-sm focus:outline-none focus:border-emerald-500">
                @error('weblink') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
            </div>

            <div id="links-container" class="space-y-2.5">
                @foreach($existingLinks as $lnk)
                    <div class="link-row grid grid-cols-1 sm:grid-cols-12 gap-2 items-center">
                        <input type="text" name="link_labels[]" value="{{ $lnk['label'] ?? '' }}" placeholder="Label (mis. GitHub, Figma)"
                               class="sm:col-span-4 px-3 py-2 rounded-xl border border-zinc-200 dark:border-zinc-800 bg-zinc-50 dark:bg-zinc-950 text-sm focus:outline-none focus:border-emerald-500">
                        <input type="url" name="link_urls[]" value="{{ $lnk['url'] ?? '' }}" placeholder="https://..."
                               class="sm:col-span-7 px-3 py-2 rounded-xl border border-zinc-200 dark:border-zinc-800 bg-zinc-50 dark:bg-zinc-950 text-sm focus:outline-none focus:border-emerald-500">
                        <button type="button" class="remove-link-row sm:col-span-1 py-2 text-xs font-medium text-red-500 hover:underline cursor-pointer">Hapus</button>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="flex items-center gap-3">
            <button type="submit"
                    class="px-6 py-2.5 rounded-xl bg-emerald-500 hover:bg-emerald-600 text-white text-sm font-semibold transition-colors cursor-pointer">
                {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Project' }}
            </button>
            <a href="{{ route('experients.index') }}"
               class="px-5 py-2.5 rounded-xl border border-zinc-200 dark:border-zinc-800 text-sm font-medium hover:bg-zinc-100 dark:hover:bg-zinc-800">
                Batal
            </a>
        </div>
    </form>

    <template id="link-row-template">
        <div class="link-row grid grid-cols-1 sm:grid-cols-12 gap-2 items-center">
            <input type="text" name="link_labels[]" placeholder="Label (mis. GitHub, Figma, Docs)"
                   class="sm:col-span-4 px-3 py-2 rounded-xl border border-zinc-200 dark:border-zinc-800 bg-zinc-50 dark:bg-zinc-950 text-sm focus:outline-none focus:border-emerald-500">
            <input type="url" name="link_urls[]" placeholder="https://..."
                   class="sm:col-span-7 px-3 py-2 rounded-xl border border-zinc-200 dark:border-zinc-800 bg-zinc-50 dark:bg-zinc-950 text-sm focus:outline-none focus:border-emerald-500">
            <button type="button" class="remove-link-row sm:col-span-1 py-2 text-xs font-medium text-red-500 hover:underline cursor-pointer">Hapus</button>
        </div>
    </template>

    <script>
        (function () {
            var container = document.getElementById('links-container');
            var tpl = document.getElementById('link-row-template');
            var addBtn = document.getElementById('add-link-row');

            if (addBtn && container && tpl) {
                addBtn.addEventListener('click', function () {
                    container.appendChild(tpl.content.cloneNode(true));
                });

                container.addEventListener('click', function (e) {
                    if (e.target.classList.contains('remove-link-row')) {
                        var row = e.target.closest('.link-row');
                        if (row) row.remove();
                    }
                });
            }
        })();
    </script>
</x-admin-layout>
