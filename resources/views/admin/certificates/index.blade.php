<x-admin-layout title="Sertifikat" heading="Kelola Sertifikat" subheading="Tambahkan sertifikat kursus, bootcamp, lomba, atau profesional beserta link verifikasi.">
    <x-slot:actions>
        <a href="{{ route('certificates.create') }}"
           class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-emerald-500 hover:bg-emerald-600 text-white text-sm font-semibold transition-colors">
            + Tambah Sertifikat
        </a>
    </x-slot:actions>

    {{-- Filter & Search --}}
    <form method="GET" action="{{ route('certificates.index') }}" class="mb-6 flex flex-col sm:flex-row gap-3">
        <input type="text" name="q" value="{{ $search ?? '' }}" placeholder="Cari nama sertifikat atau penerbit..."
               class="flex-1 px-4 py-2.5 rounded-xl border border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-900 text-sm focus:outline-none focus:border-emerald-500">
        <select name="category"
                class="sm:w-52 px-4 py-2.5 rounded-xl border border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-900 text-sm focus:outline-none focus:border-emerald-500">
            <option value="">Semua Kategori</option>
            @foreach($categories as $cat)
                <option value="{{ $cat }}" @selected(($selectedCategory ?? '') === $cat)>{{ $cat }}</option>
            @endforeach
        </select>
        <button type="submit"
                class="px-5 py-2.5 rounded-xl bg-zinc-900 dark:bg-zinc-100 text-white dark:text-zinc-900 text-sm font-semibold hover:opacity-90 cursor-pointer">
            Filter
        </button>
        @if(($selectedCategory ?? '') !== '' || ($search ?? '') !== '')
            <a href="{{ route('certificates.index') }}"
               class="px-4 py-2.5 rounded-xl border border-zinc-200 dark:border-zinc-800 text-sm font-medium text-center hover:bg-zinc-100 dark:hover:bg-zinc-800">
                Reset
            </a>
        @endif
    </form>

    <div class="rounded-2xl border border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-900 overflow-hidden">
        @if($certificates->isEmpty())
            <div class="p-12 text-center">
                <p class="text-sm text-zinc-500 dark:text-zinc-400 mb-4">Belum ada sertifikat yang ditambahkan.</p>
                <a href="{{ route('certificates.create') }}"
                   class="inline-flex items-center px-4 py-2 rounded-xl bg-emerald-500 hover:bg-emerald-600 text-white text-sm font-semibold">
                    + Tambah Sertifikat
                </a>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-zinc-200 dark:border-zinc-800 bg-zinc-50 dark:bg-zinc-950/60 text-xs uppercase tracking-wider text-zinc-500 dark:text-zinc-400">
                        <tr>
                            <th class="px-5 py-3.5 font-semibold">Sertifikat</th>
                            <th class="px-5 py-3.5 font-semibold">Kategori</th>
                            <th class="px-5 py-3.5 font-semibold">Tanggal</th>
                            <th class="px-5 py-3.5 font-semibold">Link Verifikasi</th>
                            <th class="px-5 py-3.5 font-semibold text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-200 dark:divide-zinc-800">
                        @foreach($certificates as $certificate)
                            <tr class="hover:bg-zinc-50/70 dark:hover:bg-zinc-800/40 transition-colors">
                                <td class="px-5 py-4">
                                    <div class="flex items-center gap-3">
                                        @if($certificate->img)
                                            <img src="{{ $certificate->img }}" alt="{{ $certificate->name }}"
                                                 class="w-12 h-9 rounded-lg object-cover bg-zinc-100 dark:bg-zinc-800 shrink-0">
                                        @endif
                                        <div class="min-w-0">
                                            <div class="font-semibold">{{ $certificate->name }}</div>
                                            <div class="text-xs text-zinc-500 dark:text-zinc-400">{{ $certificate->issuer }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-5 py-4 whitespace-nowrap">
                                    @if($certificate->category)
                                        <span class="text-xs px-2.5 py-1 rounded-md bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 font-medium">
                                            {{ $certificate->category }}
                                        </span>
                                    @else
                                        <span class="text-xs text-zinc-400">—</span>
                                    @endif
                                </td>
                                <td class="px-5 py-4 whitespace-nowrap text-xs text-zinc-500 dark:text-zinc-400">
                                    {{ $certificate->date ?: '—' }}
                                </td>
                                <td class="px-5 py-4 whitespace-nowrap">
                                    @if($certificate->link)
                                        <a href="{{ $certificate->link }}" target="_blank" rel="noopener"
                                           class="inline-flex items-center gap-1 text-xs px-2.5 py-1 rounded-md border border-zinc-200 dark:border-zinc-700 hover:border-emerald-500 text-zinc-600 dark:text-zinc-300">
                                            Verifikasi ↗
                                        </a>
                                    @else
                                        <span class="text-xs text-zinc-400">—</span>
                                    @endif
                                </td>
                                <td class="px-5 py-4 whitespace-nowrap text-right">
                                    <div class="inline-flex items-center gap-3 text-xs font-medium">
                                        <a href="{{ route('certificates.edit', $certificate->id) }}" class="text-emerald-600 dark:text-emerald-400 hover:underline">Edit</a>
                                        <form action="{{ route('certificates.destroy', $certificate->id) }}" method="POST" class="inline" onsubmit="return confirm('Hapus sertifikat ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 dark:text-red-400 hover:underline cursor-pointer">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</x-admin-layout>
