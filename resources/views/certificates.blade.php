<x-layout title="Certificates - Architect.Logic">
    @php
        $allCategories = $certificates->pluck('category')->filter()->unique()->values();
    @endphp
    <div class="max-w-7xl mx-auto px-4 md:px-8 py-16 md:py-24">
        <header class="mb-10 fade-up max-w-2xl">
            <div class="text-xs font-mono text-emerald-500 mb-2">// credentials</div>
            <h1 class="text-4xl md:text-6xl font-bold tracking-tight mb-4">Certifications &amp; Licenses</h1>
            <p class="text-zinc-600 dark:text-zinc-400 leading-relaxed">
                Daftar sertifikasi profesional, pelatihan, bootcamp, dan pencapaian teknis yang terverifikasi.
            </p>
        </header>

        @if($certificates->isNotEmpty())
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
                @if($allCategories->isNotEmpty())
                    <div id="cert-filters" class="flex flex-wrap gap-2 text-xs font-medium">
                        <button type="button" data-cert-filter="all"
                                class="cert-filter-btn px-4 py-1.5 rounded-full border bg-zinc-900 text-white border-zinc-900 dark:bg-white dark:text-zinc-900 dark:border-white cursor-pointer">
                            All ({{ $certificates->count() }})
                        </button>
                        @foreach($allCategories as $cat)
                            <button type="button" data-cert-filter="{{ \Illuminate\Support\Str::slug($cat) }}"
                                    class="cert-filter-btn px-4 py-1.5 rounded-full border border-zinc-300 dark:border-zinc-700 text-zinc-600 dark:text-zinc-400 hover:border-emerald-500 cursor-pointer">
                                {{ $cat }}
                            </button>
                        @endforeach
                    </div>
                @endif

                <input type="search" id="cert-search" placeholder="Cari sertifikat atau penerbit..."
                       class="sm:w-64 px-4 py-2 rounded-xl border border-zinc-300 dark:border-zinc-700 bg-transparent text-sm focus:outline-none focus:border-emerald-500 transition-colors">
            </div>

            <section id="cert-grid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                @foreach($certificates as $cert)
                    @php
                        $catSlug = \Illuminate\Support\Str::slug($cert->category ?: 'uncategorized');
                        $searchText = strtolower($cert->name . ' ' . $cert->issuer . ' ' . ($cert->category ?? ''));
                    @endphp
                    <article data-category="{{ $catSlug }}" data-search="{{ $searchText }}"
                             class="cert-card group flex flex-col rounded-2xl border border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-900/50 overflow-hidden hover:border-emerald-500 hover:shadow-lg transition-all">
                        @if($cert->img)
                            <div class="aspect-video bg-zinc-100 dark:bg-zinc-900 overflow-hidden border-b border-zinc-200 dark:border-zinc-800">
                                <img src="{{ $cert->img }}" alt="{{ $cert->name }}" loading="lazy"
                                     class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                            </div>
                        @endif

                        <div class="p-5 flex flex-col flex-grow">
                            <div class="flex items-center justify-between gap-2 mb-3">
                                @if($cert->category)
                                    <span class="text-[11px] font-medium px-2.5 py-0.5 rounded-md bg-emerald-500/10 text-emerald-600 dark:text-emerald-400">
                                        {{ $cert->category }}
                                    </span>
                                @else
                                    <span class="text-[11px] font-mono text-zinc-400">Credential</span>
                                @endif
                                <span class="text-xs font-mono text-zinc-400">
                                    {{ $cert->date ? \Carbon\Carbon::parse($cert->date)->format('M Y') : 'Issued' }}
                                </span>
                            </div>

                            <h2 class="text-lg font-bold leading-snug mb-1.5 group-hover:text-emerald-500 transition-colors">
                                {{ $cert->name }}
                            </h2>
                            <p class="text-sm text-zinc-500 dark:text-zinc-400 mb-5">{{ $cert->issuer }}</p>

                            <div class="mt-auto pt-3 border-t border-zinc-100 dark:border-zinc-800 flex items-center justify-between text-xs">
                                @if($cert->link)
                                    <a href="{{ $cert->link }}" target="_blank" rel="noopener"
                                       class="inline-flex items-center gap-1.5 font-semibold text-emerald-600 dark:text-emerald-400 hover:underline">
                                        Verify credential ↗
                                    </a>
                                @else
                                    <span class="text-zinc-400">Verified archive</span>
                                @endif
                            </div>
                        </div>
                    </article>
                @endforeach
            </section>

            <div id="cert-empty-filter" class="hidden rounded-2xl border border-dashed border-zinc-300 dark:border-zinc-700 p-10 text-center text-sm text-zinc-500 dark:text-zinc-400">
                Tidak ada sertifikat yang cocok dengan filter atau pencarian Anda.
            </div>
        @else
            <div class="rounded-2xl border border-dashed border-zinc-300 dark:border-zinc-700 p-12 text-center text-sm text-zinc-500 dark:text-zinc-400">
                Belum ada sertifikat yang dipublikasikan.
            </div>
        @endif
    </div>

    <script>
        (function () {
            var buttons = document.querySelectorAll('.cert-filter-btn');
            var cards = document.querySelectorAll('.cert-card');
            var searchInput = document.getElementById('cert-search');
            var emptyNotice = document.getElementById('cert-empty-filter');
            if (!cards.length) return;

            var activeFilter = 'all';
            var activeClasses = ['bg-zinc-900', 'text-white', 'border-zinc-900', 'dark:bg-white', 'dark:text-zinc-900', 'dark:border-white'];
            var idleClasses = ['border-zinc-300', 'dark:border-zinc-700', 'text-zinc-600', 'dark:text-zinc-400'];

            function applyFilters() {
                var q = (searchInput ? searchInput.value : '').trim().toLowerCase();
                var visibleCount = 0;

                cards.forEach(function (card) {
                    var matchesCat = activeFilter === 'all' || card.dataset.category === activeFilter;
                    var matchesSearch = q === '' || (card.dataset.search || '').indexOf(q) !== -1;
                    var show = matchesCat && matchesSearch;
                    card.classList.toggle('hidden', !show);
                    if (show) visibleCount++;
                });

                if (emptyNotice) {
                    emptyNotice.classList.toggle('hidden', visibleCount > 0);
                }
            }

            buttons.forEach(function (btn) {
                btn.addEventListener('click', function () {
                    activeFilter = btn.dataset.certFilter || 'all';
                    buttons.forEach(function (b) {
                        var on = b === btn;
                        activeClasses.forEach(function (c) { b.classList.toggle(c, on); });
                        idleClasses.forEach(function (c) { b.classList.toggle(c, !on); });
                    });
                    applyFilters();
                });
            });

            if (searchInput) {
                searchInput.addEventListener('input', applyFilters);
            }
        })();
    </script>
</x-layout>
