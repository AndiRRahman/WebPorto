<x-layout title="Skills - Architect.Logic">
    @php
        $groups = $skills->groupBy(fn ($s) => $s->category ?: 'Other')->sortKeys();
        $level = fn ($p) => $p >= 80 ? 'Advanced' : ($p >= 50 ? 'Proficient' : 'Learning');
    @endphp
    <div class="max-w-7xl mx-auto px-4 md:px-8 py-16 md:py-24">
        <header class="mb-12 fade-up max-w-2xl">
            <div class="text-xs font-mono text-emerald-500 mb-2">// stack</div>
            <h1 class="text-4xl md:text-6xl font-bold tracking-tight mb-4">Technical stack</h1>
            <p class="text-zinc-600 dark:text-zinc-400 leading-relaxed">
                Pengembangan solusi melalui penguasaan teknologi. Setiap alat dan framework dipilih untuk membangun sistem yang skalabel dan efisien.
            </p>
        </header>

        @if($skills->isEmpty())
            <p class="text-zinc-500">No skills yet.</p>
        @endif

        <div class="space-y-12">
            @foreach($groups as $category => $items)
                <section>
                    <h2 class="text-sm font-mono text-zinc-500 mb-4 flex items-center gap-3">
                        <span>{{ $category }}</span>
                        <span class="flex-grow h-px bg-zinc-200 dark:bg-zinc-800"></span>
                    </h2>
                    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-3">
                        @foreach($items as $skill)
                            <div class="group rounded-2xl border border-zinc-200 dark:border-zinc-800 p-4 hover:border-emerald-500 transition-colors flex flex-col gap-4">
                                <div class="h-10 flex items-center">
                                    @if($skill->icon)
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" class="w-8 h-8 text-zinc-700 dark:text-zinc-300 group-hover:text-emerald-500 transition-colors">{!! $skill->icon !!}</svg>
                                    @endif
                                </div>
                                <div>
                                    <div class="font-semibold text-sm mb-2">{{ $skill->name }}</div>
                                    <div class="flex items-center justify-between text-xs mb-1.5">
                                        <span class="px-2 py-0.5 rounded-full bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 font-medium">{{ $level($skill->percentage) }}</span>
                                        <span class="font-mono text-zinc-500">{{ $skill->percentage }}%</span>
                                    </div>
                                    <div class="h-1 rounded-full bg-zinc-200 dark:bg-zinc-800 overflow-hidden">
                                        <div class="h-full bg-emerald-500 rounded-full" style="width: {{ (int) $skill->percentage }}%"></div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </section>
            @endforeach
        </div>
    </div>
</x-layout>
