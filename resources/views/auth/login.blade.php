<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login — Architect.Logic</title>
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
<body class="bg-zinc-50 text-zinc-900 dark:bg-zinc-950 dark:text-zinc-100 font-sans antialiased min-h-screen flex flex-col justify-between selection:bg-emerald-500 selection:text-white">
    <header class="w-full max-w-6xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between">
        <a href="/" class="font-bold text-lg tracking-tight">
            Architect<span class="text-emerald-500">.Logic</span>
        </a>
        <button type="button" id="login-theme-toggle" aria-label="Toggle dark mode"
                class="p-2 rounded-lg border border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-900 hover:bg-zinc-100 dark:hover:bg-zinc-800 transition-colors cursor-pointer">
            <svg class="w-4 h-4 hidden dark:block" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="4"/><path stroke-linecap="round" d="M12 2v2m0 16v2M4.9 4.9l1.4 1.4m11.4 11.4 1.4 1.4M2 12h2m16 0h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4"/></svg>
            <svg class="w-4 h-4 dark:hidden" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 12.8A9 9 0 1 1 11.2 3a7 7 0 0 0 9.8 9.8Z"/></svg>
        </button>
    </header>

    <main class="flex-1 flex items-center justify-center px-4 py-10">
        <div class="w-full max-w-md rounded-2xl border border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-900 p-6 sm:p-8 shadow-sm">
            <div class="mb-6">
                <div class="text-xs font-mono text-emerald-600 dark:text-emerald-400 mb-1.5">// admin_access</div>
                <h1 class="text-2xl font-bold tracking-tight">Admin Login</h1>
                <p class="text-sm text-zinc-500 dark:text-zinc-400 mt-1">Masuk untuk mengelola project, sertifikat, dan skill portofolio.</p>
            </div>

            @if($errors->any())
                <div role="alert" class="mb-5 px-4 py-3 rounded-xl border border-red-500/30 bg-red-500/10 text-red-700 dark:text-red-300 text-xs font-medium">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('login') }}" method="POST" id="login-form" class="space-y-4">
                @csrf

                <div>
                    <label for="email" class="block text-sm font-medium mb-1.5">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="email"
                           placeholder="admin@example.com"
                           class="w-full px-3.5 py-2.5 rounded-xl border border-zinc-200 dark:border-zinc-800 bg-zinc-50 dark:bg-zinc-950 text-sm focus:outline-none focus:border-emerald-500 transition-colors">
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium mb-1.5">Password</label>
                    <input type="password" id="password" name="password" required autocomplete="current-password"
                           placeholder="••••••••"
                           class="w-full px-3.5 py-2.5 rounded-xl border border-zinc-200 dark:border-zinc-800 bg-zinc-50 dark:bg-zinc-950 text-sm focus:outline-none focus:border-emerald-500 transition-colors">
                </div>

                <label class="inline-flex items-center gap-2 text-xs text-zinc-600 dark:text-zinc-400 cursor-pointer select-none">
                    <input type="checkbox" name="remember" class="rounded border-zinc-300 dark:border-zinc-700 text-emerald-500 focus:ring-emerald-500">
                    <span>Ingat sesi login saya</span>
                </label>

                <button type="submit" id="login-submit"
                        class="w-full py-2.5 px-4 rounded-xl bg-emerald-500 hover:bg-emerald-600 disabled:opacity-60 text-white text-sm font-semibold transition-colors cursor-pointer">
                    Masuk ke Dashboard
                </button>
            </form>

            <div class="mt-6 pt-5 border-t border-zinc-200 dark:border-zinc-800 text-center">
                <a href="/" class="text-xs font-medium text-zinc-500 dark:text-zinc-400 hover:text-emerald-500 transition-colors">
                    ← Kembali ke Portofolio
                </a>
            </div>
        </div>
    </main>

    <footer class="py-5 text-center text-xs text-zinc-500 dark:text-zinc-400">
        &copy; {{ date('Y') }} Architect.Logic
    </footer>

    <script>
        (function () {
            var btn = document.getElementById('login-theme-toggle');
            if (btn) {
                btn.setAttribute('aria-pressed', String(document.documentElement.classList.contains('dark')));
                btn.addEventListener('click', function () {
                    var dark = document.documentElement.classList.toggle('dark');
                    localStorage.setItem('theme', dark ? 'dark' : 'light');
                    btn.setAttribute('aria-pressed', String(dark));
                });
            }

            var form = document.getElementById('login-form');
            var submitBtn = document.getElementById('login-submit');
            if (form && submitBtn) {
                form.addEventListener('submit', function () {
                    submitBtn.disabled = true;
                    submitBtn.textContent = 'Memverifikasi...';
                });
            }
        })();
    </script>
</body>
</html>
