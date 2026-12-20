@php $isEdit = (bool) $skill->id; @endphp
<x-admin-layout
    :title="$isEdit ? 'Edit Skill' : 'Tambah Skill'"
    :heading="$isEdit ? 'Edit Skill' : 'Tambah Skill Baru'"
    subheading="Atur nama skill, kategori, persentase penguasaan, dan ikon opsional."
>
    <x-slot:actions>
        <a href="{{ route('skills.index') }}"
           class="px-4 py-2 rounded-xl border border-zinc-200 dark:border-zinc-800 text-sm font-medium hover:bg-zinc-100 dark:hover:bg-zinc-800">
            ← Kembali
        </a>
    </x-slot:actions>

    <form action="{{ $isEdit ? route('skills.update', $skill->id) : route('skills.store') }}"
          method="POST"
          class="space-y-6 max-w-2xl">
        @csrf
        @if($isEdit)
            @method('PUT')
        @endif

        <div class="p-6 rounded-2xl border border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-900 space-y-5">
            <div>
                <label for="name" class="block text-sm font-medium mb-1.5">Nama Skill <span class="text-red-500">*</span></label>
                <input type="text" id="name" name="name" value="{{ old('name', $skill->name) }}" required
                       placeholder="Contoh: Laravel, TypeScript, Figma"
                       class="w-full px-3.5 py-2.5 rounded-xl border border-zinc-200 dark:border-zinc-800 bg-zinc-50 dark:bg-zinc-950 text-sm focus:outline-none focus:border-emerald-500">
                @error('name') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="category" class="block text-sm font-medium mb-1.5">Kategori</label>
                    <input type="text" id="category" name="category" value="{{ old('category', $skill->category) }}"
                           placeholder="Languages, Frameworks, Tools..."
                           class="w-full px-3.5 py-2.5 rounded-xl border border-zinc-200 dark:border-zinc-800 bg-zinc-50 dark:bg-zinc-950 text-sm focus:outline-none focus:border-emerald-500">
                </div>

                <div>
                    <label for="percentage" class="block text-sm font-medium mb-1.5">Penguasaan (0–100) <span class="text-red-500">*</span></label>
                    <input type="number" id="percentage" name="percentage" value="{{ old('percentage', $skill->percentage ?? 80) }}" min="0" max="100" required
                           class="w-full px-3.5 py-2.5 rounded-xl border border-zinc-200 dark:border-zinc-800 bg-zinc-50 dark:bg-zinc-950 text-sm focus:outline-none focus:border-emerald-500">
                </div>
            </div>

            <div>
                <label for="icon" class="block text-sm font-medium mb-1.5">Referensi Ikon (opsional)</label>
                <input type="text" id="icon" name="icon" value="{{ old('icon', $skill->icon) }}"
                       placeholder="SVG path atau class ikon"
                       class="w-full px-3.5 py-2.5 rounded-xl border border-zinc-200 dark:border-zinc-800 bg-zinc-50 dark:bg-zinc-950 text-sm focus:outline-none focus:border-emerald-500">
            </div>
        </div>

        <div class="flex items-center gap-3">
            <button type="submit"
                    class="px-6 py-2.5 rounded-xl bg-emerald-500 hover:bg-emerald-600 text-white text-sm font-semibold transition-colors cursor-pointer">
                {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Skill' }}
            </button>
            <a href="{{ route('skills.index') }}"
               class="px-5 py-2.5 rounded-xl border border-zinc-200 dark:border-zinc-800 text-sm font-medium hover:bg-zinc-100 dark:hover:bg-zinc-800">
                Batal
            </a>
        </div>
    </form>
</x-admin-layout>
