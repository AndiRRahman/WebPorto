<x-layout :title="$experient->title . ' - Architect.Logic'">
    @php $allLinks = $experient->allLinks(); @endphp
    <div class="max-w-5xl mx-auto px-4 md:px-8 py-16 md:py-24">
        <a href="/experients" class="inline-flex items-center gap-2 text-sm text-zinc-500 hover:text-emerald-500 transition-colors mb-8">← Back to projects</a>

        <header class="mb-10 fade-up">
            <div class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 mb-4">
                {{ $experient->category ?: 'Web App' }}
            </div>
            <h1 class="text-4xl md:text-6xl font-bold tracking-tight mb-6">{{ $experient->title }}</h1>

            <div class="flex flex-wrap items-center gap-x-8 gap-y-4 py-4 border-y border-zinc-200 dark:border-zinc-800 text-sm">
                @if($experient->tags->isNotEmpty())
                    <div>
                        <div class="text-xs font-mono text-zinc-400 mb-1.5">Stack</div>
                        <div class="flex flex-wrap gap-1.5">
                            @foreach($experient->tags as $tag)
                                <span class="text-xs px-2 py-0.5 rounded-md bg-zinc-100 dark:bg-zinc-800">{{ $tag->name_tag }}</span>
                            @endforeach
                        </div>
                    </div>
                @endif
                @if($experient->created_at)
                    <div>
                        <div class="text-xs font-mono text-zinc-400 mb-1.5">Added</div>
                        <div>{{ $experient->created_at->format('M Y') }}</div>
                    </div>
                @endif
                @if(count($allLinks) > 0)
                    <div class="sm:ml-auto flex flex-wrap items-center gap-2">
                        @foreach($allLinks as $idx => $lnk)
                            <a href="{{ $lnk['url'] }}" target="_blank" rel="noopener"
                               class="{{ $idx === 0 ? 'bg-emerald-500 hover:bg-emerald-600 text-white' : 'border border-zinc-300 dark:border-zinc-700 hover:border-emerald-500 text-zinc-800 dark:text-zinc-200' }} font-semibold px-4 py-2 rounded-xl text-sm transition-colors">
                                {{ $lnk['label'] }} ↗
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>
        </header>

        <img src="{{ $experient->img }}" alt="{{ $experient->title }}" class="w-full max-h-[560px] object-cover rounded-2xl mb-12">

        <main class="space-y-10">
            @php $layoutRows = $experient->layoutData(); @endphp
            @if(!empty($layoutRows))
                @foreach($layoutRows as $row)
                    @php $cols = max(1, min(3, (int) ($row['columns'] ?? 1))); @endphp
                    <div class="grid grid-cols-1 gap-8 {{ [1 => 'md:grid-cols-1', 2 => 'md:grid-cols-2', 3 => 'md:grid-cols-3'][$cols] }}">
                        @foreach($row['items'] ?? [] as $item)
                            <div>
                                @if(($item['type'] ?? '') === 'text')
                                    <div class="leading-8 text-zinc-700 dark:text-zinc-300 whitespace-pre-wrap">{{ $item['content'] ?? '' }}</div>
                                @elseif(($item['type'] ?? '') === 'image')
                                    <img src="{{ $item['content'] ?? '' }}" loading="lazy" class="w-full h-auto rounded-xl" alt="Project related image">
                                @endif
                            </div>
                        @endforeach
                    </div>
                @endforeach
            @else
                <div class="leading-8 text-zinc-700 dark:text-zinc-300 whitespace-pre-wrap">{{ $experient->description }}</div>
            @endif
        </main>

        <footer class="mt-16 pt-8 border-t border-zinc-200 dark:border-zinc-800 grid grid-cols-2 gap-4 text-sm">
            <div>
                @if($prev)
                    <a href="{{ route('experients.show', $prev->id) }}" class="block group">
                        <div class="text-xs font-mono text-zinc-400 mb-1">← Previous</div>
                        <div class="font-semibold group-hover:text-emerald-500 transition-colors">{{ $prev->title }}</div>
                    </a>
                @endif
            </div>
            <div class="text-right">
                @if($next)
                    <a href="{{ route('experients.show', $next->id) }}" class="block group">
                        <div class="text-xs font-mono text-zinc-400 mb-1">Next →</div>
                        <div class="font-semibold group-hover:text-emerald-500 transition-colors">{{ $next->title }}</div>
                    </a>
                @endif
            </div>
        </footer>
    </div>
</x-layout>
