<x-admin-layout title="Skills" heading="Kelola Skills" subheading="Atur daftar keahlian teknis, kategori, dan tingkat penguasaan.">
    <x-slot:actions>
        <a href="{{ route('skills.create') }}"
           class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-emerald-500 hover:bg-emerald-600 text-white text-sm font-semibold transition-colors">
            + Tambah Skill
        </a>
    </x-slot:actions>

    <div class="rounded-2xl border border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-900 overflow-hidden">
        @if($skills->isEmpty())
            <div class="p-12 text-center">
                <p class="text-sm text-zinc-500 dark:text-zinc-400 mb-4">Belum ada skill yang ditambahkan.</p>
                <a href="{{ route('skills.create') }}"
                   class="inline-flex items-center px-4 py-2 rounded-xl bg-emerald-500 hover:bg-emerald-600 text-white text-sm font-semibold">
                    + Tambah Skill
                </a>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-zinc-200 dark:border-zinc-800 bg-zinc-50 dark:bg-zinc-950/60 text-xs uppercase tracking-wider text-zinc-500 dark:text-zinc-400">
                        <tr>
                            <th class="px-5 py-3.5 font-semibold">Nama Skill</th>
                            <th class="px-5 py-3.5 font-semibold">Kategori</th>
                            <th class="px-5 py-3.5 font-semibold">Penguasaan</th>
                            <th class="px-5 py-3.5 font-semibold text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-200 dark:divide-zinc-800">
                        @foreach($skills as $skill)
                            <tr class="hover:bg-zinc-50/70 dark:hover:bg-zinc-800/40 transition-colors">
                                <td class="px-5 py-4 font-semibold">{{ $skill->name }}</td>
                                <td class="px-5 py-4">
                                    @if($skill->category)
                                        <span class="text-xs px-2.5 py-1 rounded-md bg-zinc-100 dark:bg-zinc-800 text-zinc-700 dark:text-zinc-300">{{ $skill->category }}</span>
                                    @else
                                        <span class="text-xs text-zinc-400">—</span>
                                    @endif
                                </td>
                                <td class="px-5 py-4">
                                    <div class="flex items-center gap-3 max-w-[180px]">
                                        <div class="flex-1 h-2 rounded-full bg-zinc-200 dark:bg-zinc-800 overflow-hidden">
                                            <div class="h-full bg-emerald-500 rounded-full" style="width: {{ min(100, max(0, (int) $skill->percentage)) }}%"></div>
                                        </div>
                                        <span class="text-xs font-mono text-zinc-500 dark:text-zinc-400">{{ $skill->percentage }}%</span>
                                    </div>
                                </td>
                                <td class="px-5 py-4 whitespace-nowrap text-right">
                                    <div class="inline-flex items-center gap-3 text-xs font-medium">
                                        <a href="{{ route('skills.edit', $skill->id) }}" class="text-emerald-600 dark:text-emerald-400 hover:underline">Edit</a>
                                        <form action="{{ route('skills.destroy', $skill->id) }}" method="POST" class="inline" onsubmit="return confirm('Hapus skill ini?')">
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
