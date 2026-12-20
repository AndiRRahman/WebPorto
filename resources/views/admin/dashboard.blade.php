<x-admin-layout title="Dashboard" heading="Dashboard Admin" subheading="Kelola semua project, sertifikat, link, dan skill portofolio Anda dari satu tempat.">
    <x-slot:actions>
        <a href="{{ route('experients.create') }}"
           class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-emerald-500 hover:bg-emerald-600 text-white text-sm font-semibold transition-colors">
            + Tambah Project
        </a>
        <a href="{{ route('certificates.create') }}"
           class="inline-flex items-center gap-2 px-4 py-2 rounded-xl border border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-900 hover:border-emerald-500 text-sm font-semibold transition-colors">
            + Tambah Sertifikat
        </a>
    </x-slot:actions>

    {{-- Summary Stats --}}
    <section class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
        <a href="{{ route('experients.index') }}" class="p-5 rounded-2xl border border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-900 hover:border-emerald-500/60 transition-colors">
            <div class="text-xs font-medium text-zinc-500 dark:text-zinc-400">Total Projects</div>
            <div class="mt-2 text-3xl font-bold">{{ $totalExperients ?? 0 }}</div>
        </a>
        <a href="{{ route('certificates.index') }}" class="p-5 rounded-2xl border border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-900 hover:border-emerald-500/60 transition-colors">
            <div class="text-xs font-medium text-zinc-500 dark:text-zinc-400">Total Sertifikat</div>
            <div class="mt-2 text-3xl font-bold">{{ $totalCertificates ?? 0 }}</div>
        </a>
        <a href="{{ route('skills.index') }}" class="p-5 rounded-2xl border border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-900 hover:border-emerald-500/60 transition-colors">
            <div class="text-xs font-medium text-zinc-500 dark:text-zinc-400">Total Skills</div>
            <div class="mt-2 text-3xl font-bold">{{ $totalSkills ?? 0 }}</div>
        </a>
        <div class="p-5 rounded-2xl border border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-900">
            <div class="text-xs font-medium text-zinc-500 dark:text-zinc-400">Active Tags</div>
            <div class="mt-2 text-3xl font-bold">{{ $totalTags ?? 0 }}</div>
        </div>
    </section>

    {{-- Project Categories Breakdown --}}
    @if(isset($projectsByCategory) && $projectsByCategory->isNotEmpty())
        <section class="mb-8 p-5 rounded-2xl border border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-900">
            <div class="flex items-center justify-between mb-3">
                <h2 class="text-sm font-semibold">Jenis Project</h2>
                <a href="{{ route('experients.index') }}" class="text-xs text-emerald-600 dark:text-emerald-400 hover:underline">Lihat semua →</a>
            </div>
            <div class="flex flex-wrap gap-2">
                @foreach($projectsByCategory as $item)
                    <a href="{{ route('experients.index', ['category' => $item->category]) }}"
                       class="inline-flex items-center gap-2 px-3 py-1.5 rounded-lg border border-zinc-200 dark:border-zinc-800 bg-zinc-50 dark:bg-zinc-950 hover:border-emerald-500 text-xs font-medium transition-colors">
                        <span>{{ $item->category }}</span>
                        <span class="px-1.5 py-0.5 rounded bg-zinc-200 dark:bg-zinc-800 text-[11px] font-mono">{{ $item->total }}</span>
                    </a>
                @endforeach
            </div>
        </section>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Recent Projects --}}
        <section class="lg:col-span-2 rounded-2xl border border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-900 overflow-hidden">
            <div class="px-5 py-4 border-b border-zinc-200 dark:border-zinc-800 flex items-center justify-between">
                <h2 class="text-sm font-semibold">Project Terbaru</h2>
                <a href="{{ route('experients.index') }}" class="text-xs font-medium text-emerald-600 dark:text-emerald-400 hover:underline">Kelola semua</a>
            </div>

            @if($recentExperients->isEmpty())
                <div class="p-8 text-center">
                    <p class="text-sm text-zinc-500 dark:text-zinc-400 mb-4">Belum ada project yang ditambahkan.</p>
                    <a href="{{ route('experients.create') }}"
                       class="inline-flex items-center px-4 py-2 rounded-xl bg-emerald-500 hover:bg-emerald-600 text-white text-xs font-semibold">
                        + Tambah Project Pertama
                    </a>
                </div>
            @else
                <div class="divide-y divide-zinc-200 dark:divide-zinc-800">
                    @foreach($recentExperients as $experient)
                        <div class="px-5 py-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                            <div class="min-w-0">
                                <div class="flex items-center gap-2 flex-wrap">
                                    <span class="font-semibold text-sm truncate">{{ $experient->title }}</span>
                                    <span class="text-[11px] px-2 py-0.5 rounded-md bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 font-medium">
                                        {{ $experient->category ?: 'Web App' }}
                                    </span>
                                </div>
                                <p class="text-xs text-zinc-500 dark:text-zinc-400 mt-1 line-clamp-1">
                                    {{ \Illuminate\Support\Str::limit($experient->description, 80) }}
                                </p>
                            </div>
                            <div class="flex items-center gap-3 shrink-0 text-xs font-medium">
                                <a href="{{ route('experients.edit', $experient->id) }}" class="text-zinc-600 dark:text-zinc-300 hover:text-emerald-500">Edit</a>
                                <form action="{{ route('experients.destroy', $experient->id) }}" method="POST" onsubmit="return confirm('Hapus project ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 dark:text-red-400 hover:underline cursor-pointer">Hapus</button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </section>

        {{-- Recent Certificates --}}
        <section class="rounded-2xl border border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-900 overflow-hidden">
            <div class="px-5 py-4 border-b border-zinc-200 dark:border-zinc-800 flex items-center justify-between">
                <h2 class="text-sm font-semibold">Sertifikat Terbaru</h2>
                <a href="{{ route('certificates.index') }}" class="text-xs font-medium text-emerald-600 dark:text-emerald-400 hover:underline">Kelola</a>
            </div>

            @if(!isset($recentCertificates) || $recentCertificates->isEmpty())
                <div class="p-8 text-center">
                    <p class="text-sm text-zinc-500 dark:text-zinc-400 mb-4">Belum ada sertifikat.</p>
                    <a href="{{ route('certificates.create') }}"
                       class="inline-flex items-center px-3.5 py-2 rounded-xl border border-zinc-200 dark:border-zinc-700 hover:border-emerald-500 text-xs font-semibold">
                        + Tambah Sertifikat
                    </a>
                </div>
            @else
                <div class="divide-y divide-zinc-200 dark:divide-zinc-800">
                    @foreach($recentCertificates as $cert)
                        <div class="px-5 py-3.5 flex items-center justify-between gap-3">
                            <div class="min-w-0">
                                <div class="text-sm font-medium truncate">{{ $cert->name }}</div>
                                <div class="text-xs text-zinc-500 dark:text-zinc-400 truncate">{{ $cert->issuer }}</div>
                            </div>
                            <a href="{{ route('certificates.edit', $cert->id) }}" class="text-xs font-medium text-emerald-600 dark:text-emerald-400 hover:underline shrink-0">Edit</a>
                        </div>
                    @endforeach
                </div>
            @endif
        </section>
    </div>
</x-admin-layout>
