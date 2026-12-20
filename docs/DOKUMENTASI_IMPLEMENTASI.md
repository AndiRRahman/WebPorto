# Dokumentasi Implementasi — WebPorto (`Architect.Logic`)

**Tanggal Pembaruan:** 20 Desember 2026  
**Workspace:** `d:\WebPorto`  
**Stack:** Laravel 12 (`php ^8.2`), Blade, Tailwind CSS v4, Vite 7  

Dokumen ini mencatat seluruh perubahan, instalasi, migrasi, dan pengujian yang **sudah dijalankan** pada proyek **WebPorto** agar mudah ditinjau kembali kapan saja.

---

## 1. Instalasi & Konfigurasi Agent Skills

Lima skill unik dari `d:\WebPorto\Skills` telah diekstrak ke `d:\WebPorto\.agents\skills\` dan dilengkapi **YAML frontmatter (`name` & `description`)** agar otomatis terdeteksi oleh Antigravity:

| Skill | Lokasi | Fungsi Utama |
| :--- | :--- | :--- |
| `stop-making-ui-slop` | `.agents/skills/stop-making-ui-slop/SKILL.md` | Design contract, penghapusan UI generik/placeholder, kelengkapan UI states, finish gate |
| `dark-mode-design` | `.agents/skills/dark-mode-design/SKILL.md` | Hierarki elevasi dark mode, kontras teks, aksen yang nyaman dibaca |
| `api-endpoint-builder` | `.agents/skills/api-endpoint-builder/SKILL.md` | Pembuatan scaffold REST API tervalidasi & terautentikasi |
| `api-contract-testing` | `.agents/skills/api-contract-testing/SKILL.md` | Pengujian kontrak API (status code, skema payload, error envelope) |
| `api-documentation-generator` | `.agents/skills/api-documentation-generator/SKILL.md` | Generasi dokumentasi API / OpenAPI |

> Catatan: Arsip duplikat `api-endpoint-builder (1).zip` dilewati.

---

## 2. Dokumen Perencanaan

- **`PRD.md`** (`d:\WebPorto\PRD.md`): Product Requirements Document v1.0 untuk pengembangan dan upgrade WebPorto (jalur UI/Dark Mode & jalur REST API/Testing/Dokumentasi).
- **Implementation Plan Opsi A** (selesai dieksekusi): Pembenahan link/placeholder mati, halaman Login, dan Admin Layout Builder menggunakan standar `stop-making-ui-slop` & `dark-mode-design`.

---

## 3. Perubahan Database & Storage (Sudah Dijalankan)

### Migrasi Baru
- File: `database/migrations/2026_12_20_000001_add_category_and_links_to_experients_and_certificates.php`
  - Tabel `experients`: menambah kolom `category` (`string`, default `'Web App'`) dan `links` (`json`, nullable).
  - Tabel `certificates`: menambah kolom `category` (`string`, nullable).
- File: `database/migrations/2026_12_20_000002_create_profile_settings_table.php`
  - Tabel `profile_settings`: menyimpan `name`, `headline`, `bio`, `photo`, `github_username`, `github_token`, `github_url`, `linkedin_url`, `email`, `cv_url`, `github_contributions_cache` (JSON), dan `github_synced_at`.
- File: `database/migrations/2026_12_20_000003_add_availability_to_profile_settings_table.php`
  - Menambahkan `is_available` (`boolean`, default `true`) dan `availability_text` (`string`, nullable) pada `profile_settings`.
- File: `database/migrations/2026_12_20_000004_normalize_portfolio_tables_to_3nf.php`
  - Normalisasi seluruh skema database ke **3NF**:
    - Master kategori: `project_categories`, `certificate_categories`, `skill_categories` (dengan FK masing-masing).
    - Pemecahan repeating groups (1NF): `project_links`, `experient_blocks` (menggantikan `experient_details.layout_data`), dan `github_contributions` (menggantikan `profile_settings.github_contributions_cache`).
    - Relasi Many-to-Many 3NF: master `tags` (`id`, `name`, `slug`) + pivot `experient_tag`.
    - Autentikasi API: tabel `api_tokens` (SHA-256 hashed Bearer tokens).

### Perintah yang Sudah Dijalankan
```powershell
php artisan migrate --force
php artisan storage:link
```
- Migrasi `2026_12_20_000001_add_category_and_links_to_experients_and_certificates` selesai (`DONE`).
- Symlink `public/storage` → `storage/app/public` sudah terhubung untuk mendukung upload gambar project dan sertifikat.

---

## 4. Fitur Admin Panel yang Sudah Diimplementasikan

### A. Models
- **`app/Models/Experient.php`**
  - Menambahkan `category` dan `links` ke `$fillable`, cast `'links' => 'array'`.
  - Menambahkan `DEFAULT_CATEGORIES` (`Web App`, `Mobile App`, `UI/UX Design`, `API / Backend`, `Desktop App`, `Game / 3D`, `Data / AI`, `Open Source`, `Other`).
  - Menambahkan helper `allLinks(): array` untuk menggabungkan link utama (`weblink`) dan seluruh link tambahan (`links`) tanpa duplikasi.
- **`app/Models/Certificate.php`**
  - Menambahkan `category` ke `$fillable` dan konstanta `DEFAULT_CATEGORIES` (`Professional`, `Course`, `Bootcamp`, `Competition`, `Workshop`, `Other`).

### B. Controllers & Routes
- **`app/Http/Controllers/Admin/ExperientController.php`**
  - Pencarian (`?q=`) dan filter jenis project (`?category=`) di halaman daftar project.
  - Mendukung jenis project preset maupun custom (bebas diketik).
  - Mendukung **multi-link dinamis** (`weblink` + array `link_labels[]` / `link_urls[]`) dengan validasi URL.
  - Mendukung **URL gambar** maupun **upload file gambar** (disimpan di `storage/app/public/projects`, maks 4MB).
  - Sinkronisasi tag aman (mengabaikan tag kosong dan duplikat).
- **`app/Http/Controllers/Admin/CertificateController.php`**
  - Pencarian (`?q=`) dan filter kategori (`?category=`).
  - Mendukung kategori sertifikat preset maupun custom, link verifikasi tervalidasi URL, serta URL gambar / upload file gambar (`storage/app/public/certificates`, maks 4MB).
- **`routes/web.php`**
  - Memperbarui rute `/admin` (`admin.dashboard`) agar mengirim `totalCertificates`, `recentCertificates`, dan `projectsByCategory` ke dashboard.

### C. Tampilan Admin Terpadu (Tailwind CSS v4 + Dark Mode)
- **`resources/views/components/admin-layout.blade.php`**
  - Layout sidebar terpadu dengan toggle light/dark mode bebas FOUT, navigasi responsif mobile, tombol Logout yang berfungsi (`POST /logout`), flash message sukses, dan ringkasan error validasi.
- **`resources/views/admin/dashboard.blade.php`**
  - Menampilkan 4 kartu statistik (Projects, Sertifikat, Skills, Tags), ringkasan jenis project, daftar project terbaru (tombol Edit & Hapus aktif), dan sertifikat terbaru.
- **`resources/views/admin/experients/index.blade.php` & `form.blade.php`**
  - Form tambah/edit project dengan `<datalist>` jenis project, preview gambar, dan builder **+ Tambah Link** dinamis.
- **`resources/views/admin/certificates/index.blade.php` & `form.blade.php`**
  - Daftar sertifikat dengan filter kategori, tautan verifikasi klik langsung, dan form upload/URL gambar.
- **`resources/views/admin/skills/index.blade.php` & `form.blade.php`**
  - Tampilan daftar skill dengan progress bar penguasaan dan form yang seragam.

---

## 5. Pembaruan Tampilan Publik & Opsi A (UI Consistency + Dark Mode)

- **`config/portfolio.php`** (baru):
  - Konfigurasi terpusat untuk `PORTFOLIO_GITHUB_URL`, `PORTFOLIO_LINKEDIN_URL`, `PORTFOLIO_EMAIL`, dan `PORTFOLIO_CV_URL` melalui `.env`.
- **`resources/views/components/layout.blade.php`**:
  - Menghapus semua tautan mati `href="#"` di footer; link sosial hanya dirender bila dikonfigurasi (fallback aman ke `Projects` & `Skills`).
  - Menambahkan sinkronisasi `aria-pressed` pada `#theme-toggle`.
- **`resources/views/home.blade.php`**:
  - Menghapus `onclick="alert(...)"` pada tombol `CV.pdf` (hanya muncul bila `PORTFOLIO_CV_URL` diisi) dan form kontak (diganti status feedback inline + dukungan `mailto:` otomatis bila `PORTFOLIO_EMAIL` diisi).
  - Menambahkan badge jenis project (`category`) pada kartu *Featured Projects* dan badge kategori pada *Certifications*.
- **`resources/views/auth/login.blade.php`**:
  - Redesign penuh ke Tailwind CSS v4 + toggle dark mode bebas FOUT, label bersih (`Admin Login`, `Email`, `Password`), `old('email')`, pesan error inline, dan state tombol *Memverifikasi...*.
- **`resources/views/admin/experients/builder.blade.php`**:
  - Migrasi penuh ke `<x-admin-layout>` dengan dark mode, *empty canvas state*, penghapusan `window.prompt()` (diganti input URL gambar inline + preview langsung), serta tombol hapus baris/cell yang selalu dapat diakses di desktop maupun mobile.
- **`resources/views/experients.blade.php`**
  - Menampilkan badge jenis project (`category`) pada setiap kartu.
  - Filter publik kini mendukung filter berdasarkan **Jenis Project** maupun **#Tag**.
  - Menampilkan indikator jumlah link jika project memiliki lebih dari satu tautan.
- **`resources/views/experient_detail.blade.php`**
  - Menampilkan badge jenis project di header dan merender seluruh tautan dari `$experient->allLinks()`.

### Fitur Profil Foto, Upload CV, Status Ketersediaan, Grafik GitHub & Halaman Publik `/certificates`
- **`app/Models/ProfileSetting.php`** & **`app/Http/Controllers/Admin/ProfileController.php`** & **`resources/views/admin/profile/edit.blade.php`**:
  - Menu **Profil & GitHub** (`/admin/profile`) untuk upload foto profil (file atau URL dengan live preview), **upload file `CV.pdf` langsung** (maks 5MB ke `storage/app/public/cv` + tombol hapus), mengatur **status & teks ketersediaan** di header (`is_available` & `availability_text`), mengisi bio/headline/link sosial, serta mengatur username & token opsional GitHub.
  - Tombol **↻ Sync GitHub Sekarang** (`POST /admin/profile/sync-github`) dan sinkronisasi otomatis saat username diperbarui.
- **`resources/views/certificates.blade.php`** & **`routes/web.php`** & **`resources/views/components/layout.blade.php`**:
  - Halaman publik khusus `/certificates` dengan filter kategori, pencarian langsung, kartu gambar sertifikat, dan tombol verifikasi kredensial `↗`, serta link navigasi `Certificates` di header dan `All certificates →` di halaman Home.

### REST API `/api/v1`, Bearer Auth & OpenAPI 3.1
- **`routes/api.php`**, **`bootstrap/app.php`**, & **`app/Http/Middleware/AuthenticateApiToken.php`**:
  - Autentikasi Bearer token native (`POST /api/v1/auth/login`, `GET /api/v1/auth/me`, `POST /api/v1/auth/logout`).
  - Endpoint baca publik (`/portfolio/summary`, `/profile`, `/experients`, `/experients/{id}`, `/certificates`, `/skills`) dengan pagination, filter, dan rate limiting.
  - Endpoint admin terproteksi (`/api/v1/admin/*`) untuk CRUD project, layout blocks, sertifikat, skill, profil, dan sinkronisasi GitHub.
- **`app/Http/Resources/*`**: `ExperientResource`, `CertificateResource`, `SkillResource`, `ProfileResource` (`github_token` tidak pernah diekspos).
- **`docs/openapi.yaml`**: Spesifikasi OpenAPI 3.1 lengkap untuk seluruh endpoint `/api/v1/*`.
- **`app/Services/GithubContributionService.php`**:
  - Mengambil data kontribusi GitHub secara otomatis (GraphQL API jika token diisi → Public Contributions API → GitHub HTML fallback), menghitung `total`, `current_streak`, `longest_streak`, dan `best_day`, lalu menyimpan hasilnya ke cache database.
- **Grafik Kontribusi Interaktif di `resources/views/home.blade.php`**:
  - Menampilkan foto profil di bagian Hero.
  - Menampilkan heatmap kontribusi GitHub interaktif dengan filter rentang waktu (**1 Tahun / 90 Hari / 30 Hari**), filter intensitas warna pada legenda (**Less → More**), dan inspektor detail tanggal/jumlah kontribusi saat hover, fokus keyboard, atau klik.

---

## 6. Verifikasi & Pengujian (Sudah Lulus)

### Automated Feature Tests
- **`tests/Feature/AdminPortfolioManagementTest.php`** (baru):
  1. Guest tidak dapat mengakses `/admin`, `/admin/experients`, `/admin/certificates` (redirect ke `/login`).
  2. Admin dapat membuat project dengan jenis custom (`IoT & Hardware`) dan multi-link (`weblink` + `GitHub Repo` + `Figma Design`), lalu terverifikasi tampil di halaman detail publik.
  3. Admin dapat memfilter daftar project berdasarkan kategori.
  4. Admin dapat menambahkan sertifikat dengan kategori dan link verifikasi serta tampil di dashboard.
  5. Halaman `/login` merender dengan benar dan menolak kredensial salah.
  6. Admin dapat membuka `/admin/experients/{id}/builder` dan menyimpan `layout_data` JSON via `PUT`.
  7. Halaman `/` (Home) merender badge kategori project unggulan dan bebas dari `onclick="alert(` maupun `href="#"`.
  8. Admin dapat memperbarui foto profil & menyinkronkan kontribusi GitHub (`Http::fake`), lalu foto dan heatmap interaktif (`gh-heatmap-grid`) tampil di halaman `/`.
  9. Admin dapat mengupload file `CV.pdf` dan mengatur badge ketersediaan di header (`is_available` & `availability_text`).
  10. Halaman publik `/certificates` merender sertifikat, kategori, dan tautan verifikasi dengan benar.
- **`tests/Feature/Api/PortfolioApiContractTest.php`** (baru):
  1. Kontrak auth (`login`, `me`, `logout`, `401` untuk token salah/dicabut).
  2. Kontrak CRUD admin & baca publik untuk `experients`, `project_links`, `tags`, `experient_blocks`, pagination, `422` validasi, dan `404` JSON.
  3. Kontrak `certificates`, `skills`, `profile`, `portfolio/summary`, serta jaminan `github_token` tidak pernah bocor di respons API.
- **`tests/Feature/ExampleTest.php`** (diperbaiki):
  - Menambahkan `use RefreshDatabase;` agar tes halaman `/` berjalan bersih di database SQLite in-memory.

### Hasil Eksekusi Terakhir
- `php artisan test`: **15 passed (146 assertions)** — semua lulus.
- `npm run build`: **berhasil** (Vite v7.3.2, aset Tailwind CSS v4 terkompilasi tanpa error).

---

## 7. Panduan Singkat Penggunaan

1. Jalankan server pengembangan:
   ```powershell
   composer run dev
   ```
   *(atau jalankan `php artisan serve` dan `npm run dev` secara terpisah)*
2. Buka `/login` untuk masuk sebagai admin, lalu kelola konten melalui `/admin`.
3. Untuk menambahkan project baru dengan beberapa link:
   - Buka **Projects → + Tambah Project** (`/admin/experients/create`).
   - Pilih **Jenis Project** dari daftar atau ketik jenis baru.
   - Isi **Link Utama** lalu klik **+ Tambah Link** sebanyak yang dibutuhkan (mis. GitHub, Figma, Dokumentasi, Play Store).
4. Untuk menambahkan sertifikat:
   - Buka **Certificates → + Tambah Sertifikat** (`/admin/certificates/create`), isi kategori, upload atau tempel URL gambar, dan masukkan **Link Verifikasi**.
