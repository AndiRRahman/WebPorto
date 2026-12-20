<x-admin-layout title="Projects" heading="Kelola Projects" subheading="Tambahkan berbagai jenis project beserta link (Live Demo, GitHub, Figma, dll.) dan detail studi kasus.">
    <x-slot:actions>
        <a href="{{ route('experients.create') }}"
           class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-emerald-500 hover:bg-emerald-600 text-white text-sm font-semibold transition-colors">
            + Tambah Project
        </a>
    </x-slot:actions>

    {{-- Filter & Search --}}
    <form method="GET" action="{{ route('experients.index') }}" class="mb-6 flex flex-col sm:flex-row gap-3">
        <input type="text" name="q" value="{{ $search ?? '' }}" placeholder="Cari judul, deskripsi, atau jenis project..."
               class="flex-1 px-4 py-2.5 rounded-xl border border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-900 text-sm focus:outline-none focus:border-emerald-500">
        <select name="category"
                class="sm:w-52 px-4 py-2.5 rounded-xl border border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-900 text-sm focus:outline-none focus:border-emerald-500">
            <option value="">Semua Jenis Project</option>
            @foreach($categories as $cat)
                <option value="{{ $cat }}" @selected(($selectedCategory ?? '') === $cat)>{{ $cat }}</option>
            @endforeach
        </select>
        <button type="submit"
                class="px-5 py-2.5 rounded-xl bg-zinc-900 dark:bg-zinc-100 text-white dark:text-zinc-900 text-sm font-semibold hover:opacity-90 cursor-pointer">
            Filter
        </button>
        @if(($selectedCategory ?? '') !== '' || ($search ?? '') !== '')
            <a href="{{ route('experients.index') }}"
               class="px-4 py-2.5 rounded-xl border border-zinc-200 dark:border-zinc-800 text-sm font-medium text-center hover:bg-zinc-100 dark:hover:bg-zinc-800">
                Reset
            </a>
        @endif
    </form>

    {{-- Table --}}
    <div class="rounded-2xl border border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-900 overflow-hidden">
        @if($experients->isEmpty())
            <div class="p-12 text-center">
                <p class="text-sm text-zinc-500 dark:text-zinc-400 mb-4">Belum ada project yang cocok.</p>
                <a href="{{ route('experients.create') }}"
                   class="inline-flex items-center px-4 py-2 rounded-xl bg-emerald-500 hover:bg-emerald-600 text-white text-sm font-semibold">
                    + Tambah Project
                </a>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-zinc-200 dark:border-zinc-800 bg-zinc-50 dark:bg-zinc-950/60 text-xs uppercase tracking-wider text-zinc-500 dark:text-zinc-400">
                        <tr>
                            <th class="px-5 py-3.5 font-semibold">Project</th>
                            <th class="px-5 py-3.5 font-semibold">Jenis</th>
                            <th class="px-5 py-3.5 font-semibold">Links</th>
                            <th class="px-5 py-3.5 font-semibold">Tags</th>
                            <th class="px-5 py-3.5 font-semibold text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-200 dark:divide-zinc-800">
                        @foreach($experients as $experient)
                            @php $allLinks = $experient->allLinks(); @endphp
                            <tr class="hover:bg-zinc-50/70 dark:hover:bg-zinc-800/40 transition-colors">
                                <td class="px-5 py-4">
                                    <div class="flex items-center gap-3">
                                        @if($experient->img)
                                            <img src="{{ $experient->img }}" alt="{{ $experient->title }}"
                                                 class="w-12 h-9 rounded-lg object-cover bg-zinc-100 dark:bg-zinc-800 shrink-0">
                                        @endif
                                        <div class="min-w-0">
                                            <div class="font-semibold text-zinc-900 dark:text-zinc-100">{{ $experient->title }}</div>
                                            <div class="text-xs text-zinc-500 dark:text-zinc-400 line-clamp-1 max-w-xs">{{ $experient->description }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-5 py-4 whitespace-nowrap">
                                    <span class="text-xs px-2.5 py-1 rounded-md bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 font-medium">
                                        {{ $experient->category ?: 'Web App' }}
                                    </span>
                                </td>
                                <td class="px-5 py-4">
                                    @if(count($allLinks) > 0)
                                        <div class="flex flex-wrap gap-1.5">
                                            @foreach($allLinks as $lnk)
                                                <a href="{{ $lnk['url'] }}" target="_blank" rel="noopener"
                                                   class="inline-flex items-center gap-1 text-xs px-2 py-0.5 rounded-md border border-zinc-200 dark:border-zinc-700 hover:border-emerald-500 text-zinc-600 dark:text-zinc-300">
                                                    {{ $lnk['label'] }} ↗
                                                </a>
                                            @endforeach
                                        </div>
                                    @else
                                        <span class="text-xs text-zinc-400">—</span>
                                    @endif
                                </td>
                                <td class="px-5 py-4">
                                    <div class="flex flex-wrap gap-1">
                                        @forelse($experient->tags as $tag)
                                            <span class="text-[11px] px-2 py-0.5 rounded bg-zinc-100 dark:bg-zinc-800 text-zinc-600 dark:text-zinc-300">{{ $tag->name_tag }}</span>
                                        @empty
                                            <span class="text-xs text-zinc-400">—</span>
                                        @endforelse
                                    </div>
                                </td>
                                <td class="px-5 py-4 whitespace-nowrap text-right">
                                    <div class="inline-flex items-center gap-3 text-xs font-medium">
                                        <a href="{{ route('experients.builder', $experient->id) }}" class="text-zinc-600 dark:text-zinc-300 hover:text-emerald-500">Builder</a>
                                        <a href="{{ route('experients.edit', $experient->id) }}" class="text-emerald-600 dark:text-emerald-400 hover:underline">Edit</a>
                                        <form action="{{ route('experients.destroy', $experient->id) }}" method="POST" class="inline" onsubmit="return confirm('Hapus project ini?')">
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
