<x-layout title="Projects - Architect.Logic">
    @php
        $allCategories = $experients->pluck('category')->filter()->unique()->values();
        $allTags = $experients->flatMap(fn ($e) => $e->tags->pluck('name_tag'))->unique()->values();
    @endphp
    <div class="max-w-7xl mx-auto px-4 md:px-8 py-16 md:py-24">
        <header class="mb-10 fade-up">
            <div class="text-xs font-mono text-emerald-500 mb-2">// projects</div>
            <h1 class="text-4xl md:text-6xl font-bold tracking-tight">Selected work</h1>
        </header>

        @if($allCategories->isNotEmpty() || $allTags->isNotEmpty())
            <div id="filters" class="flex flex-wrap gap-2 mb-8 text-xs font-medium">
                <button data-filter="all" class="filter-btn px-4 py-1.5 rounded-full border bg-zinc-900 text-white border-zinc-900 dark:bg-white dark:text-zinc-900 dark:border-white cursor-pointer">All</button>
                @foreach($allCategories as $cat)
                    <button data-filter="cat:{{ \Illuminate\Support\Str::slug($cat) }}" class="filter-btn px-4 py-1.5 rounded-full border border-zinc-300 dark:border-zinc-700 text-zinc-600 dark:text-zinc-400 hover:border-emerald-500 cursor-pointer">{{ $cat }}</button>
                @endforeach
                @foreach($allTags as $tag)
                    <button data-filter="tag:{{ \Illuminate\Support\Str::slug($tag) }}" class="filter-btn px-4 py-1.5 rounded-full border border-zinc-300 dark:border-zinc-700 text-zinc-600 dark:text-zinc-400 hover:border-emerald-500 cursor-pointer">#{{ $tag }}</button>
                @endforeach
            </div>
        @endif

        @if($experients->isEmpty())
            <p class="text-zinc-500">No projects yet.</p>
        @endif

        <section class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4" id="project-grid">
            @foreach($experients as $experient)
                @php
                    $catSlug = 'cat:' . \Illuminate\Support\Str::slug($experient->category ?: 'Web App');
                    $tagSlugs = $experient->tags->pluck('name_tag')->map(fn ($t) => 'tag:' . \Illuminate\Support\Str::slug($t))->implode(' ');
                    $filterTokens = trim($catSlug . ' ' . $tagSlugs);
                    $allLinks = $experient->allLinks();
                @endphp
                <article data-filters="{{ $filterTokens }}"
                         class="project-card group flex flex-col rounded-2xl border border-zinc-200 dark:border-zinc-800 overflow-hidden hover:border-emerald-500 hover:shadow-lg transition-all {{ $loop->first ? 'lg:col-span-2' : '' }}">
                    <div class="aspect-video bg-zinc-100 dark:bg-zinc-900 overflow-hidden">
                        <img src="{{ $experient->img }}" alt="{{ $experient->title }}" loading="lazy"
                             class="w-full h-full object-cover grayscale group-hover:grayscale-0 group-hover:scale-105 transition-all duration-500">
                    </div>
                    <div class="p-6 flex flex-col flex-grow">
                        <div class="flex items-center justify-between gap-2 mb-3">
                            <div class="flex items-center gap-2">
                                <span class="text-xs font-mono text-zinc-400">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                                <span class="text-[11px] font-medium px-2 py-0.5 rounded-md bg-emerald-500/10 text-emerald-600 dark:text-emerald-400">
                                    {{ $experient->category ?: 'Web App' }}
                                </span>
                            </div>
                            @if(count($allLinks) > 0)
                                <a href="{{ $allLinks[0]['url'] }}" target="_blank" rel="noopener" aria-label="Open {{ $allLinks[0]['label'] }}"
                                   class="p-1.5 rounded-lg border border-zinc-200 dark:border-zinc-800 hover:bg-emerald-500 hover:text-white hover:border-emerald-500 transition-colors">
                                    <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                                </a>
                            @endif
                        </div>
                        <h2 class="text-xl font-bold mb-2 group-hover:text-emerald-500 transition-colors">{{ $experient->title }}</h2>
                        <p class="text-sm text-zinc-500 leading-relaxed line-clamp-3 mb-4">{{ $experient->description }}</p>
                        <div class="flex flex-wrap gap-1.5 mb-5">
                            @foreach($experient->tags as $tag)
                                <span class="text-[11px] px-2 py-0.5 rounded-md bg-zinc-100 dark:bg-zinc-800 text-zinc-600 dark:text-zinc-300">{{ $tag->name_tag }}</span>
                            @endforeach
                        </div>
                        <div class="mt-auto flex items-center justify-between gap-3">
                            <a href="{{ route('experients.show', $experient->id) }}" class="text-sm font-semibold text-emerald-600 dark:text-emerald-400 group-hover:translate-x-0.5 transition-transform">
                                View case study →
                            </a>
                            @if(count($allLinks) > 1)
                                <span class="text-xs text-zinc-400">{{ count($allLinks) }} links</span>
                            @endif
                        </div>
                    </div>
                </article>
            @endforeach
        </section>
    </div>

    <script>
        (function () {
            var buttons = document.querySelectorAll('.filter-btn');
            var cards = document.querySelectorAll('.project-card');
            var active = ['bg-zinc-900','text-white','border-zinc-900','dark:bg-white','dark:text-zinc-900','dark:border-white'];
            var idle = ['border-zinc-300','dark:border-zinc-700','text-zinc-600','dark:text-zinc-400'];
            buttons.forEach(function (b) {
                b.addEventListener('click', function () {
                    var f = b.dataset.filter;
                    buttons.forEach(function (x) {
                        var on = x === b;
                        active.forEach(function (c) { x.classList.toggle(c, on); });
                        idle.forEach(function (c) { x.classList.toggle(c, !on); });
                    });
                    cards.forEach(function (c) {
                        var tokens = (c.dataset.filters || '').split(' ');
                        var show = f === 'all' || tokens.indexOf(f) !== -1;
                        c.classList.toggle('hidden', !show);
                    });
                });
            });
        })();
    </script>
</x-layout>
