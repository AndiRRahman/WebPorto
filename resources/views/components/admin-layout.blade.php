@props(['title' => 'Admin Panel', 'heading' => 'Dashboard', 'subheading' => null])
@php
    $nav = [
        ['label' => 'Dashboard', 'href' => route('admin.dashboard'), 'active' => request()->is('admin')],
        ['label' => 'Projects', 'href' => route('experients.index'), 'active' => request()->is('admin/experients*')],
        ['label' => 'Certificates', 'href' => route('certificates.index'), 'active' => request()->is('admin/certificates*')],
        ['label' => 'Skills', 'href' => route('skills.index'), 'active' => request()->is('admin/skills*')],
        ['label' => 'Profil & GitHub', 'href' => route('admin.profile.edit'), 'active' => request()->is('admin/profile*')],
    ];
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }} — Architect.Logic Admin</title>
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
<body class="bg-zinc-50 text-zinc-900 dark:bg-zinc-950 dark:text-zinc-100 font-sans antialiased min-h-screen selection:bg-emerald-500 selection:text-white">
    <div class="min-h-screen flex flex-col md:flex-row">
        {{-- Mobile Header --}}
        <header class="md:hidden sticky top-0 z-40 flex items-center justify-between px-4 h-14 border-b border-zinc-200 dark:border-zinc-800 bg-white/90 dark:bg-zinc-900/90 backdrop-blur">
            <a href="{{ route('admin.dashboard') }}" class="font-bold text-base tracking-tight">
                Architect<span class="text-emerald-500">.Admin</span>
            </a>
            <div class="flex items-center gap-2">
                <button type="button" data-theme-toggle aria-label="Toggle dark mode"
                        class="p-2 rounded-lg border border-zinc-200 dark:border-zinc-800 hover:bg-zinc-100 dark:hover:bg-zinc-800">
                    <svg class="w-4 h-4 hidden dark:block" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="4"/><path stroke-linecap="round" d="M12 2v2m0 16v2M4.9 4.9l1.4 1.4m11.4 11.4 1.4 1.4M2 12h2m16 0h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4"/></svg>
                    <svg class="w-4 h-4 dark:hidden" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 12.8A9 9 0 1 1 11.2 3a7 7 0 0 0 9.8 9.8Z"/></svg>
                </button>
                <button type="button" id="admin-menu-toggle" aria-label="Toggle menu" aria-expanded="false"
                        class="p-2 rounded-lg border border-zinc-200 dark:border-zinc-800">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>
            </div>
        </header>

        {{-- Sidebar --}}
        <aside id="admin-sidebar" class="hidden md:flex md:w-64 md:flex-col md:fixed md:inset-y-0 border-b md:border-b-0 md:border-r border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-900 z-30">
            <div class="hidden md:flex items-center justify-between px-6 h-16 border-b border-zinc-200 dark:border-zinc-800">
                <a href="{{ route('admin.dashboard') }}" class="font-bold text-lg tracking-tight">
                    Architect<span class="text-emerald-500">.Admin</span>
                </a>
                <button type="button" data-theme-toggle aria-label="Toggle dark mode"
                        class="p-1.5 rounded-lg border border-zinc-200 dark:border-zinc-800 hover:bg-zinc-100 dark:hover:bg-zinc-800 transition-colors">
                    <svg class="w-4 h-4 hidden dark:block" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="4"/><path stroke-linecap="round" d="M12 2v2m0 16v2M4.9 4.9l1.4 1.4m11.4 11.4 1.4 1.4M2 12h2m16 0h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4"/></svg>
                    <svg class="w-4 h-4 dark:hidden" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 12.8A9 9 0 1 1 11.2 3a7 7 0 0 0 9.8 9.8Z"/></svg>
                </button>
            </div>

            <nav class="flex-1 px-4 py-5 space-y-1 text-sm font-medium">
                @foreach($nav as $item)
                    <a href="{{ $item['href'] }}"
                       class="flex items-center justify-between px-3 py-2.5 rounded-xl transition-colors {{ $item['active'] ? 'bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 border border-emerald-500/20' : 'text-zinc-600 dark:text-zinc-400 hover:bg-zinc-100 dark:hover:bg-zinc-800 hover:text-zinc-900 dark:hover:text-zinc-100' }}">
                        <span>{{ $item['label'] }}</span>
                        @if($item['active'])
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                        @endif
                    </a>
                @endforeach

                <div class="pt-4 mt-4 border-t border-zinc-200 dark:border-zinc-800 space-y-1">
                    <a href="/" target="_blank" rel="noopener"
                       class="flex items-center justify-between px-3 py-2 rounded-xl text-zinc-500 dark:text-zinc-400 hover:bg-zinc-100 dark:hover:bg-zinc-800 hover:text-zinc-900 dark:hover:text-zinc-100 transition-colors">
                        <span>Lihat Portofolio</span>
                        <span class="text-xs">↗</span>
                    </a>
                </div>
            </nav>

            <div class="p-4 border-t border-zinc-200 dark:border-zinc-800">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit"
                            class="w-full px-3 py-2 text-sm font-medium text-left rounded-xl text-red-600 dark:text-red-400 hover:bg-red-500/10 transition-colors cursor-pointer">
                        Keluar (Logout)
                    </button>
                </form>
            </div>
        </aside>

        {{-- Main Content --}}
        <div class="flex-1 md:pl-64 flex flex-col min-w-0">
            <main class="flex-1 max-w-6xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8">
                <header class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
                    <div>
                        <h1 class="text-2xl sm:text-3xl font-bold tracking-tight">{{ $heading }}</h1>
                        @if($subheading)
                            <p class="mt-1 text-sm text-zinc-500 dark:text-zinc-400">{{ $subheading }}</p>
                        @endif
                    </div>
                    @isset($actions)
                        <div class="flex flex-wrap items-center gap-2">
                            {{ $actions }}
                        </div>
                    @endisset
                </header>

                @if(session('success'))
                    <div role="status" class="mb-6 flex items-center justify-between gap-3 px-4 py-3 rounded-xl border border-emerald-500/30 bg-emerald-500/10 text-emerald-700 dark:text-emerald-300 text-sm font-medium">
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                @if(session('error'))
                    <div role="alert" class="mb-6 flex items-center justify-between gap-3 px-4 py-3 rounded-xl border border-amber-500/30 bg-amber-500/10 text-amber-800 dark:text-amber-300 text-sm font-medium">
                        <span>{{ session('error') }}</span>
                    </div>
                @endif

                @if($errors->any())
                    <div role="alert" class="mb-6 px-4 py-3 rounded-xl border border-red-500/30 bg-red-500/10 text-red-700 dark:text-red-300 text-sm">
                        <div class="font-semibold mb-1">Periksa kembali input berikut:</div>
                        <ul class="list-disc list-inside space-y-0.5 text-xs">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{ $slot }}
            </main>
        </div>
    </div>

    <script>
        (function () {
            document.querySelectorAll('[data-theme-toggle]').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    var isDark = document.documentElement.classList.toggle('dark');
                    localStorage.setItem('theme', isDark ? 'dark' : 'light');
                });
            });

            var menuBtn = document.getElementById('admin-menu-toggle');
            var sidebar = document.getElementById('admin-sidebar');
            if (menuBtn && sidebar) {
                menuBtn.addEventListener('click', function () {
                    var hidden = sidebar.classList.toggle('hidden');
                    menuBtn.setAttribute('aria-expanded', String(!hidden));
                });
            }
        })();
    </script>
</body>
</html>
