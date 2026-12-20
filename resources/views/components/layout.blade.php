@props(['title' => 'Architect.Logic - Portfolio'])
@php
    $siteProfile = \App\Models\ProfileSetting::current();
    $showAvailability = $siteProfile->exists ? (bool) $siteProfile->is_available : true;
    $availabilityText = $siteProfile->availability_text ?: 'Available for projects';
    $links = [
        ['label' => 'Home', 'href' => '/', 'active' => request()->is('/')],
        ['label' => 'Projects', 'href' => '/experients', 'active' => request()->is('experients*')],
        ['label' => 'Certificates', 'href' => '/certificates', 'active' => request()->is('certificates*')],
        ['label' => 'Skills', 'href' => '/skills', 'active' => request()->is('skills*')],
    ];
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }}</title>
    <script>
        (function () {
            var t = localStorage.getItem('theme');
            if (t === 'dark' || (!t && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
                document.documentElement.classList.add('dark');
            }
        })();
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-white text-zinc-900 dark:bg-zinc-950 dark:text-zinc-100 font-sans antialiased min-h-screen flex flex-col selection:bg-emerald-500 selection:text-white">
    <header class="sticky top-0 z-40 border-b border-zinc-200 dark:border-zinc-800 bg-white/80 dark:bg-zinc-950/80 backdrop-blur">
        <div class="max-w-7xl mx-auto px-4 md:px-8 h-16 flex justify-between items-center">
            <a href="/" class="font-bold text-lg tracking-tight">Architect<span class="text-emerald-500">.Logic</span></a>

            <nav class="hidden md:flex items-center gap-1 text-sm font-medium">
                @foreach($links as $l)
                    <a href="{{ $l['href'] }}"
                       class="px-3 py-1.5 rounded-lg transition-colors {{ $l['active'] ? 'bg-zinc-100 dark:bg-zinc-800 text-zinc-900 dark:text-white' : 'text-zinc-500 hover:text-zinc-900 dark:hover:text-white' }}">
                        {{ $l['label'] }}
                    </a>
                @endforeach
            </nav>

            <div class="flex items-center gap-2">
                @if($showAvailability)
                    <span class="hidden sm:inline-flex items-center gap-2 text-xs font-medium px-3 py-1.5 rounded-full border border-emerald-500/30 bg-emerald-500/10 text-emerald-600 dark:text-emerald-400">
                        <span class="relative flex h-2 w-2">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-500"></span>
                        </span>
                        {{ $availabilityText }}
                    </span>
                @endif

                <button type="button" id="theme-toggle" aria-label="Toggle dark mode"
                        class="p-2 rounded-lg border border-zinc-200 dark:border-zinc-800 hover:bg-zinc-100 dark:hover:bg-zinc-800 transition-colors">
                    <svg class="w-4 h-4 hidden dark:block" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="4"/><path stroke-linecap="round" d="M12 2v2m0 16v2M4.9 4.9l1.4 1.4m11.4 11.4 1.4 1.4M2 12h2m16 0h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4"/></svg>
                    <svg class="w-4 h-4 dark:hidden" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 12.8A9 9 0 1 1 11.2 3a7 7 0 0 0 9.8 9.8Z"/></svg>
                </button>

                <button type="button" id="menu-toggle" aria-label="Toggle menu" aria-expanded="false"
                        class="md:hidden p-2 rounded-lg border border-zinc-200 dark:border-zinc-800">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>
            </div>
        </div>

        <nav id="mobile-menu" class="hidden md:hidden border-t border-zinc-200 dark:border-zinc-800 px-4 py-3 space-y-1 text-sm font-medium">
            @foreach($links as $l)
                <a href="{{ $l['href'] }}" class="block px-3 py-2 rounded-lg {{ $l['active'] ? 'bg-zinc-100 dark:bg-zinc-800' : 'text-zinc-500' }}">{{ $l['label'] }}</a>
            @endforeach
        </nav>
    </header>

    <main class="flex-grow">
        {{ $slot }}
    </main>

    <footer class="border-t border-zinc-200 dark:border-zinc-800">
        @php
            $githubUrl = $siteProfile->github_url ?: ($siteProfile->github_username ? 'https://github.com/' . $siteProfile->github_username : config('portfolio.github_url'));
            $linkedinUrl = $siteProfile->linkedin_url ?: config('portfolio.linkedin_url');
            $contactEmail = $siteProfile->email ?: config('portfolio.email');
        @endphp
        <div class="max-w-7xl mx-auto px-4 md:px-8 py-8 flex flex-col md:flex-row justify-between items-center text-xs text-zinc-500 dark:text-zinc-400 gap-4">
            <div>&copy; {{ date('Y') }} Architect.Logic. All rights reserved.</div>
            <div class="flex flex-wrap items-center gap-6 font-medium">
                @if($githubUrl)
                    <a href="{{ $githubUrl }}" target="_blank" rel="noopener" class="hover:text-emerald-500 transition-colors">GitHub</a>
                @endif
                @if($linkedinUrl)
                    <a href="{{ $linkedinUrl }}" target="_blank" rel="noopener" class="hover:text-emerald-500 transition-colors">LinkedIn</a>
                @endif
                @if($contactEmail)
                    <a href="mailto:{{ $contactEmail }}" class="hover:text-emerald-500 transition-colors">Email</a>
                @endif
                @if(!$githubUrl && !$linkedinUrl && !$contactEmail)
                    <a href="/experients" class="hover:text-emerald-500 transition-colors">Projects</a>
                    <a href="/skills" class="hover:text-emerald-500 transition-colors">Skills</a>
                @endif
            </div>
        </div>
    </footer>

    <script>
        (function () {
            var themeBtn = document.getElementById('theme-toggle');
            if (themeBtn) {
                themeBtn.setAttribute('aria-pressed', String(document.documentElement.classList.contains('dark')));
                themeBtn.addEventListener('click', function () {
                    var dark = document.documentElement.classList.toggle('dark');
                    localStorage.setItem('theme', dark ? 'dark' : 'light');
                    themeBtn.setAttribute('aria-pressed', String(dark));
                });
            }
            var mt = document.getElementById('menu-toggle');
            if (mt) {
                mt.addEventListener('click', function () {
                    var m = document.getElementById('mobile-menu');
                    m.classList.toggle('hidden');
                    mt.setAttribute('aria-expanded', String(!m.classList.contains('hidden')));
                });
            }
        })();
    </script>
</body>
</html>
