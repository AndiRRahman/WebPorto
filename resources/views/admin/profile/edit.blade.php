@php
    $ghCache = $profile->github_contributions_cache ?? null;
@endphp
<x-admin-layout
    title="Profil & GitHub"
    heading="Profil & Sinkronisasi GitHub"
    subheading="Upload foto profil Anda, atur link sosial/CV, dan sinkronkan grafik kontribusi GitHub secara langsung."
>
    <x-slot:actions>
        @if($profile->github_username)
            <form action="{{ route('admin.profile.sync-github') }}" method="POST">
                @csrf
                <button type="submit"
                        class="inline-flex items-center gap-2 px-4 py-2 rounded-xl border border-emerald-500/40 bg-emerald-500/10 hover:bg-emerald-500/20 text-emerald-600 dark:text-emerald-400 text-sm font-semibold transition-colors cursor-pointer">
                    ↻ Sync GitHub Sekarang
                </button>
            </form>
        @endif
        <a href="/" target="_blank" rel="noopener"
           class="px-4 py-2 rounded-xl border border-zinc-200 dark:border-zinc-800 text-sm font-medium hover:border-emerald-500 transition-colors">
            Lihat Halaman Publik ↗
        </a>
    </x-slot:actions>

    <form action="{{ route('admin.profile.update') }}" method="POST" enctype="multipart/form-data" class="space-y-6 max-w-4xl">
        @csrf
        @method('PUT')

        {{-- 1. Foto Profil --}}
        <section class="p-6 rounded-2xl border border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-900 space-y-5">
            <div>
                <h2 class="text-sm font-semibold uppercase tracking-wider text-zinc-500 dark:text-zinc-400">Foto Profil</h2>
                <p class="text-xs text-zinc-500 dark:text-zinc-400 mt-1">Foto ini akan tampil di bagian Hero halaman utama portofolio Anda.</p>
            </div>

            <div class="flex flex-col sm:flex-row items-start sm:items-center gap-6">
                <div class="relative shrink-0">
                    <div id="photo-placeholder" class="{{ $profile->photo ? 'hidden' : 'flex' }} w-24 h-24 rounded-2xl border-2 border-dashed border-zinc-300 dark:border-zinc-700 bg-zinc-50 dark:bg-zinc-950 items-center justify-center text-xs font-mono text-zinc-400">
                        No Photo
                    </div>
                    <img id="photo-preview"
                         src="{{ $profile->photo ?? '' }}"
                         alt="Preview Foto Profil"
                         class="{{ $profile->photo ? '' : 'hidden' }} w-24 h-24 rounded-2xl object-cover border-2 border-emerald-500/50 bg-zinc-100 dark:bg-zinc-800">
                </div>

                <div class="flex-1 w-full space-y-3">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="photo_file" class="block text-sm font-medium mb-1.5">Upload Foto (JPG/PNG/WEBP, maks 4MB)</label>
                            <input type="file" id="photo_file" name="photo_file" accept="image/*"
                                   class="w-full text-sm file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-emerald-500/10 file:text-emerald-600 dark:file:text-emerald-400 hover:file:bg-emerald-500/20">
                            @error('photo_file') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="photo" class="block text-sm font-medium mb-1.5">Atau URL Foto</label>
                            <input type="text" id="photo" name="photo" value="{{ old('photo', $profile->photo) }}"
                                   placeholder="https://avatars.githubusercontent.com/u/..."
                                   class="w-full px-3.5 py-2.5 rounded-xl border border-zinc-200 dark:border-zinc-800 bg-zinc-50 dark:bg-zinc-950 text-sm focus:outline-none focus:border-emerald-500">
                            @error('photo') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    @if($profile->photo)
                        <label class="inline-flex items-center gap-2 text-xs text-red-600 dark:text-red-400 cursor-pointer">
                            <input type="checkbox" name="remove_photo" value="1" class="rounded border-zinc-300 dark:border-zinc-700">
                            <span>Hapus foto profil saat ini</span>
                        </label>
                    @endif
                </div>
            </div>
        </section>

        {{-- 2. Sinkronisasi GitHub --}}
        <section class="p-6 rounded-2xl border border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-900 space-y-5">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                <div>
                    <h2 class="text-sm font-semibold uppercase tracking-wider text-zinc-500 dark:text-zinc-400">Sinkronisasi Kontribusi GitHub</h2>
                    <p class="text-xs text-zinc-500 dark:text-zinc-400 mt-1">Masukkan username GitHub Anda untuk menampilkan grafik kontribusi interaktif di halaman utama.</p>
                </div>
                @if($profile->github_synced_at)
                    <span class="text-xs font-mono px-2.5 py-1 rounded-lg bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 shrink-0">
                        Synced {{ $profile->github_synced_at->diffForHumans() }}
                    </span>
                @endif
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="github_username" class="block text-sm font-medium mb-1.5">Username GitHub</label>
                    <input type="text" id="github_username" name="github_username" value="{{ old('github_username', $profile->github_username) }}"
                           placeholder="contoh: octocat"
                           class="w-full px-3.5 py-2.5 rounded-xl border border-zinc-200 dark:border-zinc-800 bg-zinc-50 dark:bg-zinc-950 text-sm focus:outline-none focus:border-emerald-500">
                    @error('github_username') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="github_token" class="block text-sm font-medium mb-1.5">
                        GitHub Token <span class="text-xs font-normal text-zinc-400">(opsional — untuk GraphQL / private repo)</span>
                    </label>
                    <input type="password" id="github_token" name="github_token"
                           placeholder="{{ $profile->github_token ? '•••••••• (tersimpan — kosongkan jika tidak diubah)' : 'ghp_... (opsional)' }}"
                           class="w-full px-3.5 py-2.5 rounded-xl border border-zinc-200 dark:border-zinc-800 bg-zinc-50 dark:bg-zinc-950 text-sm focus:outline-none focus:border-emerald-500">
                    @if($profile->github_token)
                        <label class="mt-1.5 inline-flex items-center gap-1.5 text-xs text-zinc-500 cursor-pointer">
                            <input type="checkbox" name="clear_github_token" value="1" class="rounded border-zinc-300 dark:border-zinc-700">
                            <span>Hapus token tersimpan</span>
                        </label>
                    @endif
                </div>
            </div>

            @if($ghCache && !empty($ghCache['days']))
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 pt-1">
                    <div class="p-3 rounded-xl border border-zinc-200 dark:border-zinc-800 bg-zinc-50 dark:bg-zinc-950">
                        <div class="text-[11px] text-zinc-500 dark:text-zinc-400">Total Kontribusi</div>
                        <div class="text-lg font-bold font-mono text-emerald-600 dark:text-emerald-400">{{ $ghCache['total'] ?? 0 }}</div>
                    </div>
                    <div class="p-3 rounded-xl border border-zinc-200 dark:border-zinc-800 bg-zinc-50 dark:bg-zinc-950">
                        <div class="text-[11px] text-zinc-500 dark:text-zinc-400">Current Streak</div>
                        <div class="text-lg font-bold font-mono">{{ $ghCache['current_streak'] ?? 0 }} hari</div>
                    </div>
                    <div class="p-3 rounded-xl border border-zinc-200 dark:border-zinc-800 bg-zinc-50 dark:bg-zinc-950">
                        <div class="text-[11px] text-zinc-500 dark:text-zinc-400">Longest Streak</div>
                        <div class="text-lg font-bold font-mono">{{ $ghCache['longest_streak'] ?? 0 }} hari</div>
                    </div>
                    <div class="p-3 rounded-xl border border-zinc-200 dark:border-zinc-800 bg-zinc-50 dark:bg-zinc-950">
                        <div class="text-[11px] text-zinc-500 dark:text-zinc-400">Hari Terproduktif</div>
                        <div class="text-sm font-bold font-mono mt-0.5">
                            {{ !empty($ghCache['best_day']) ? $ghCache['best_day']['count'] . ' (' . $ghCache['best_day']['date'] . ')' : '—' }}
                        </div>
                    </div>
                </div>
            @endif

            <label class="inline-flex items-center gap-2 text-xs text-zinc-600 dark:text-zinc-400 cursor-pointer">
                <input type="checkbox" name="sync_now" value="1" class="rounded border-zinc-300 dark:border-zinc-700 text-emerald-500">
                <span>Sinkronkan ulang data kontribusi GitHub saat menyimpan</span>
            </label>
        </section>

        {{-- 3. Identitas & Link Profil --}}
        <section class="p-6 rounded-2xl border border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-900 space-y-5">
            <h2 class="text-sm font-semibold uppercase tracking-wider text-zinc-500 dark:text-zinc-400">Identitas &amp; Tautan Publik</h2>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="name" class="block text-sm font-medium mb-1.5">Nama Tampilan</label>
                    <input type="text" id="name" name="name" value="{{ old('name', $profile->name) }}"
                           placeholder="Contoh: Architect.Logic"
                           class="w-full px-3.5 py-2.5 rounded-xl border border-zinc-200 dark:border-zinc-800 bg-zinc-50 dark:bg-zinc-950 text-sm focus:outline-none focus:border-emerald-500">
                </div>

                <div>
                    <label for="headline" class="block text-sm font-medium mb-1.5">Headline / Peran</label>
                    <input type="text" id="headline" name="headline" value="{{ old('headline', $profile->headline) }}"
                           placeholder="CS Student & IoT Architect"
                           class="w-full px-3.5 py-2.5 rounded-xl border border-zinc-200 dark:border-zinc-800 bg-zinc-50 dark:bg-zinc-950 text-sm focus:outline-none focus:border-emerald-500">
                </div>
            </div>

            <div>
                <label for="bio" class="block text-sm font-medium mb-1.5">Bio Singkat</label>
                <textarea id="bio" name="bio" rows="3"
                          placeholder="Deskripsi singkat tentang fokus keahlian dan proyek Anda..."
                          class="w-full px-3.5 py-2.5 rounded-xl border border-zinc-200 dark:border-zinc-800 bg-zinc-50 dark:bg-zinc-950 text-sm focus:outline-none focus:border-emerald-500">{{ old('bio', $profile->bio) }}</textarea>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 items-end">
                <div>
                    <label for="availability_text" class="block text-sm font-medium mb-1.5">Teks Status Ketersediaan</label>
                    <input type="text" id="availability_text" name="availability_text"
                           value="{{ old('availability_text', $profile->availability_text ?: 'Available for projects') }}"
                           placeholder="Available for projects"
                           class="w-full px-3.5 py-2.5 rounded-xl border border-zinc-200 dark:border-zinc-800 bg-zinc-50 dark:bg-zinc-950 text-sm focus:outline-none focus:border-emerald-500">
                </div>

                <label class="inline-flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl border border-zinc-200 dark:border-zinc-800 bg-zinc-50 dark:bg-zinc-950 text-sm cursor-pointer">
                    <input type="checkbox" name="is_available" value="1"
                           @checked(old('is_available', $profile->exists ? $profile->is_available : true))
                           class="rounded border-zinc-300 dark:border-zinc-700 text-emerald-500">
                    <span>Tampilkan badge ketersediaan di header</span>
                </label>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="github_url" class="block text-sm font-medium mb-1.5">GitHub URL</label>
                    <input type="url" id="github_url" name="github_url" value="{{ old('github_url', $profile->github_url) }}"
                           placeholder="https://github.com/username"
                           class="w-full px-3.5 py-2.5 rounded-xl border border-zinc-200 dark:border-zinc-800 bg-zinc-50 dark:bg-zinc-950 text-sm focus:outline-none focus:border-emerald-500">
                </div>

                <div>
                    <label for="linkedin_url" class="block text-sm font-medium mb-1.5">LinkedIn URL</label>
                    <input type="url" id="linkedin_url" name="linkedin_url" value="{{ old('linkedin_url', $profile->linkedin_url) }}"
                           placeholder="https://linkedin.com/in/username"
                           class="w-full px-3.5 py-2.5 rounded-xl border border-zinc-200 dark:border-zinc-800 bg-zinc-50 dark:bg-zinc-950 text-sm focus:outline-none focus:border-emerald-500">
                </div>

                <div>
                    <label for="email" class="block text-sm font-medium mb-1.5">Email Kontak</label>
                    <input type="email" id="email" name="email" value="{{ old('email', $profile->email) }}"
                           placeholder="you@example.com"
                           class="w-full px-3.5 py-2.5 rounded-xl border border-zinc-200 dark:border-zinc-800 bg-zinc-50 dark:bg-zinc-950 text-sm focus:outline-none focus:border-emerald-500">
                </div>

                <div>
                    <label for="cv_url" class="block text-sm font-medium mb-1.5">Link CV (URL)</label>
                    <input type="text" id="cv_url" name="cv_url" value="{{ old('cv_url', $profile->cv_url) }}"
                           placeholder="https://example.com/cv.pdf"
                           class="w-full px-3.5 py-2.5 rounded-xl border border-zinc-200 dark:border-zinc-800 bg-zinc-50 dark:bg-zinc-950 text-sm focus:outline-none focus:border-emerald-500">
                </div>
            </div>

            <div class="pt-2 border-t border-zinc-200 dark:border-zinc-800 space-y-2">
                <label for="cv_file" class="block text-sm font-medium">Atau Upload File CV (PDF, maks 5MB)</label>
                <input type="file" id="cv_file" name="cv_file" accept="application/pdf,.pdf"
                       class="w-full text-sm file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-emerald-500/10 file:text-emerald-600 dark:file:text-emerald-400 hover:file:bg-emerald-500/20">
                @error('cv_file') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror

                @if($profile->cv_url)
                    <div class="flex flex-wrap items-center gap-4 pt-1 text-xs">
                        <a href="{{ $profile->cv_url }}" target="_blank" rel="noopener" class="text-emerald-600 dark:text-emerald-400 font-semibold hover:underline">
                            Lihat CV saat ini ↗
                        </a>
                        <label class="inline-flex items-center gap-1.5 text-red-600 dark:text-red-400 cursor-pointer">
                            <input type="checkbox" name="remove_cv" value="1" class="rounded border-zinc-300 dark:border-zinc-700">
                            <span>Hapus CV</span>
                        </label>
                    </div>
                @endif
            </div>
        </section>

        <div class="flex items-center gap-3">
            <button type="submit"
                    class="px-6 py-2.5 rounded-xl bg-emerald-500 hover:bg-emerald-600 text-white text-sm font-semibold transition-colors cursor-pointer">
                Simpan Profil &amp; Pengaturan
            </button>
            <a href="{{ route('admin.dashboard') }}"
               class="px-5 py-2.5 rounded-xl border border-zinc-200 dark:border-zinc-800 text-sm font-medium hover:bg-zinc-100 dark:hover:bg-zinc-800">
                Kembali ke Dashboard
            </a>
        </div>
    </form>

    <script>
        (function () {
            var fileInput = document.getElementById('photo_file');
            var urlInput = document.getElementById('photo');
            var preview = document.getElementById('photo-preview');
            var placeholder = document.getElementById('photo-placeholder');

            function showPreview(src) {
                if (src) {
                    preview.src = src;
                    preview.classList.remove('hidden');
                    placeholder.classList.add('hidden');
                } else {
                    preview.classList.add('hidden');
                    placeholder.classList.remove('hidden');
                }
            }

            if (fileInput) {
                fileInput.addEventListener('change', function (e) {
                    var file = e.target.files && e.target.files[0];
                    if (!file) return;
                    var reader = new FileReader();
                    reader.onload = function (ev) { showPreview(ev.target.result); };
                    reader.readAsDataURL(file);
                });
            }

            if (urlInput) {
                urlInput.addEventListener('input', function (e) {
                    if (fileInput && fileInput.files && fileInput.files.length > 0) return;
                    showPreview(e.target.value.trim());
                });
            }
        })();
    </script>
</x-admin-layout>
