# Product Requirements Document (PRD): Pengembangan & Upgrade WebPorto (`Architect.Logic`)

**Versi:** 1.0  
**Tanggal:** 20 Desember 2026  
**Proyek:** WebPorto (`d:\WebPorto`)  
**Stack Saat Ini:** Laravel 12 (`php ^8.2`), Blade, Tailwind CSS v4, Vite 7  

---

## 1. Ringkasan Eksekutif

**WebPorto (`Architect.Logic`)** adalah aplikasi web portofolio pribadi berbasis Laravel 12 yang saat ini sudah memiliki halaman publik (`Home`, `Projects/Experients`, `Project Detail`, `Skills`) serta panel admin berbasis session untuk mengelola `Experient`, `ExperientDetail` (layout builder), `Skill`, dan `Certificate`.

Dokumen PRD ini mendefinisikan rencana upgrade aplikasi ke tahap produksi melalui **dua jalur utama** yang selaras dengan skills yang telah terpasang di `.agents/skills/`:

1. **UI/UX & Dark Mode Refinement** (`stop-making-ui-slop`, `dark-mode-design`): Menghilangkan pola antarmuka generik (*AI UI slop*), melengkapi seluruh UI state (loading, empty, error, success), memperbaiki tautan placeholder, serta menstandarisasi sistem warna dan elevasi *dark mode* yang nyaman dan aksesibel.
2. **REST API, Contract Testing & Dokumentasi** (`api-endpoint-builder`, `api-contract-testing`, `api-documentation-generator`): Menyediakan layer REST API terversi (`/api/v1/...`) untuk konsumsi publik maupun manajemen admin, lengkap dengan validasi ketat, pengujian kontrak otomatis, dan dokumentasi OpenAPI.

---

## 2. Kondisi Saat Ini (Baseline Codebase)

Berdasarkan inspeksi struktur proyek `d:\WebPorto`:

- **Models:**
  - `Experient` (`title`, `description`, `img`, `weblink`) — memiliki relasi `detail()` (`hasOne` ke `ExperientDetail`) dan `tags()` (`Tag`).
  - `ExperientDetail` (`experient_id`, `layout_data` dengan cast `array`).
  - `Skill` (`name`, `category`, `percentage`, `icon`).
  - `Certificate` (`name`, `issuer`, `date`, `img`, `link`).
  - `Tag` (`id_tag`, `id`, `name_tag`).
  - `User` (autentikasi admin).
- **Routes Web (`routes/web.php`):**
  - Publik: `/`, `/experients`, `/experients/{experient}`, `/skills`.
  - Auth: `/login`, `/logout`.
  - Admin (`auth` middleware): `/admin`, `/admin/skills`, `/admin/experients`, `/admin/experients/{experient}/builder`, `/admin/certificates`.
- **Tema & Layout (`resources/views/components/layout.blade.php`):**
  - Sudah memiliki toggle `dark` class berbasis `localStorage` dan `prefers-color-scheme`, namun belum diaudit menyeluruh untuk konsistensi kontras, state kosong/error, dan kualitas visual anti-slop.
- **Kesenjangan yang Teridentifikasi:**
  - Belum ada layer API (`routes/api.php` belum tersedia).
  - Relasi `Experient::tags()` saat ini menggunakan `hasMany(Tag::class, 'id', 'id')` yang perlu ditinjau agar mendukung banyak tag per proyek secara akurat.
  - Tautan sosial di footer (`GitHub`, `LinkedIn`, `Email`) masih menggunakan `href="#"`.

---

## 3. Target Pengguna & Persona

| Persona | Kebutuhan Utama |
| :--- | :--- |
| **Pengunjung / Recruiter / Klien** | Melihat profil, proyek unggulan, studi kasus (`experient_detail`), keahlian, dan sertifikat dengan tampilan yang bersih, cepat, nyaman di mode terang maupun gelap, serta mudah menghubungi pemilik portofolio. |
| **Pemilik Portofolio (Admin)** | Mengelola konten proyek, layout builder, skill, dan sertifikat secara efisien melalui dashboard admin atau integrasi API dengan feedback validasi dan status yang jelas. |
| **Konsumen API / Integrasi Eksternal** | Mengakses data portofolio terstruktur dalam format JSON yang konsisten, terdokumentasi OpenAPI, dan memiliki kontrak respons yang stabil. |

---

## 4. Kebutuhan Fungsional (Functional Requirements)

### 4.1. REST API Layer (`api-endpoint-builder`)

#### A. Public Read-Only Endpoints (`/api/v1`)
1. `GET /api/v1/portfolio/summary` — Mengembalikan ringkasan statistik (`projectCount`, `skillCount`, `certificateCount`), proyek unggulan terbaru, dan daftar kategori skill.
2. `GET /api/v1/experients` — Daftar proyek dengan pagination, pencarian (`q`), dan filter tag/urutkan.
3. `GET /api/v1/experients/{experient}` — Detail lengkap satu proyek beserta `tags` dan `detail.layout_data`.
4. `GET /api/v1/skills` — Daftar skill dengan opsi filter `category`.
5. `GET /api/v1/certificates` — Daftar sertifikat dengan pagination dan pengurutan tanggal.

#### B. Protected Admin Endpoints (`/api/v1/admin`)
- Dilindungi autentikasi token (mis. Laravel Sanctum) serta rate limiting.
- Mendukung operasi CRUD untuk `experients`, `experients/{experient}/detail`, `skills`, dan `certificates`.
- Menggunakan Laravel `FormRequest` untuk validasi input sebelum logika bisnis dijalankan.

#### C. Standar Payload & Error Handling
- Envelope respons yang konsisten (`data`, `meta`, `links` untuk koleksi; `message`, `errors` untuk error).
- Kode status HTTP standar: `200`, `201`, `204`, `401`, `403`, `404`, `422`, `429`, `500`.
- Tidak membocorkan stack trace atau informasi sensitif pada respons error produksi.

#### D. Perbaikan Data Model
- Meninjau dan memperbaiki relasi `Experient` ↔ `Tag` (mis. menggunakan foreign key `experient_id` atau tabel pivot `experient_tag`) beserta migrasi yang aman tanpa merusak data yang ada.

---

### 4.2. UI/UX Anti-Slop & Dark Mode Design System (`stop-making-ui-slop` & `dark-mode-design`)

#### A. Audit & Penghapusan UI Slop
- Meninjau seluruh halaman publik (`home`, `experients`, `experient_detail`, `skills`) dan admin (`dashboard`, `index`, `form`, `builder`, `login`).
- Menghilangkan komponen generik yang tidak memiliki fungsi nyata, hierarki tipografi yang datar, serta mengganti tautan placeholder (`#`) di footer dengan konfigurasi tautan profil nyata atau menyembunyikannya bila belum diisi.
- Memastikan setiap halaman memiliki *visual hierarchy* dan *information density* yang proporsional (terutama pada halaman detail studi kasus dan admin builder).

#### B. Kelengkapan Seluruh UI States
Setiap halaman dan alur interaktif wajib menangani:
- **Empty State:** Pesan informatif + tombol aksi yang relevan ketika belum ada proyek, skill, atau sertifikat.
- **Error & Validation State:** Pesan error yang jelas di dekat field form atau banner status yang ramah pengguna.
- **Loading / Pending State:** Indikator loading/disabled pada tombol submit agar mencegah *double-submit*.
- **Success State:** Notifikasi/toast konfirmasi setelah operasi tambah, ubah, atau hapus di panel admin.

#### C. Standarisasi Dark Mode
- Mendefinisikan hierarki permukaan yang konsisten antara light mode dan dark mode (`base`, `surface`, `elevated surface`, `border`, `muted text`, `accent`).
- Memastikan rasio kontras teks dan elemen interaktif memenuhi standar WCAG AA di kedua tema.
- Menjaga skrip inisialisasi tema di `<head>` bebas dari *flash of unstyled theme* (FOUT) dan menyinkronkan status `aria-pressed` pada tombol `#theme-toggle`.

---

### 4.3. API Contract Testing (`api-contract-testing`)

- Menyediakan rangkaian tes otomatis menggunakan PHPUnit (`tests/Feature/Api/...`) untuk setiap endpoint `/api/v1/*`.
- Memverifikasi:
  - Status HTTP untuk skenario sukses, unauthenticated (`401`), not found (`404`), dan validation error (`422`).
  - Struktur JSON, tipe data field, serta format pagination dan error envelope.
  - Konsistensi antara respons aktual API dengan spesifikasi OpenAPI.

---

### 4.4. Dokumentasi API (`api-documentation-generator`)

- Menghasilkan spesifikasi **OpenAPI 3.x** (`docs/openapi.yaml` atau `public/docs/openapi.yaml`) yang mencakup seluruh endpoint `/api/v1/*`.
- Menyertakan skema komponen (`Experient`, `ExperientDetail`, `Skill`, `Certificate`, `Tag`, `ErrorResponse`), contoh payload request/response, serta panduan autentikasi token.

---

## 5. Kebutuhan Non-Fungsional (NFR)

1. **Performa:** Mengatasi potensi *N+1 query* dengan `with(...)` (eager loading) pada seluruh query koleksi web maupun API; ukuran bundle Vite tetap ramping.
2. **Keamanan:** Proteksi CSRF pada rute web, token auth & rate limiting pada API, validasi upload file gambar (MIME type & ukuran maksimal), serta sanitasi output di Blade.
3. **Aksesibilitas:** Navigasi keyboard penuh (`focus-visible`), atribut `aria-label` / `aria-expanded` yang akurat pada menu mobile dan toggle tema, serta kontras warna WCAG AA.
4. **Maintainability:** Pemisahan logika query/transformasi menggunakan Laravel API Resources (`App\Http\Resources\*`) dan `FormRequest` (`App\Http\Requests\*`).

---

## 6. Kriteria Penerimaan & Metrik Keberhasilan (Definition of Done)

- [ ] Seluruh endpoint publik dan admin `/api/v1/*` berjalan dengan validasi `FormRequest`, `API Resource`, dan status HTTP yang sesuai.
- [ ] `php artisan test` lulus 100% termasuk seluruh *API contract tests* untuk skenario sukses dan error.
- [ ] Spesifikasi OpenAPI 3.x tersedia dan sinkron dengan seluruh endpoint yang terimplementasi.
- [ ] Tidak ada tautan mati (`href="#"`) pada navigasi/footer, dan seluruh halaman publik & admin telah melalui audit `stop-making-ui-slop` serta `dark-mode-design` di viewport desktop dan mobile pada mode terang dan gelap.
- [ ] Seluruh halaman menangani empty state, validation error state, dan feedback aksi admin dengan konsisten.

---

## 7. Roadmap Implementasi

| Fase | Fokus Utama | Deliverable |
| :--- | :--- | :--- |
| **Fase 1: Fondasi & Audit** | Perbaikan relasi `Experient`–`Tag`, audit UI/UX & dark mode pada halaman yang ada | Migrasi/model update, daftar temuan audit UI & kontrak API |
| **Fase 2: REST API & Testing** | Implementasi `routes/api.php`, Controllers, `FormRequest`, `API Resources`, dan contract tests | Endpoint `/api/v1/*` + PHPUnit API contract test suite |
| **Fase 3: UI/UX & Dark Mode Polish** | Pembenahan Blade views, komponen state (empty/error/loading), dan konsistensi dark mode | Pembaruan `resources/views/*` dan `resources/css/app.css` |
| **Fase 4: Dokumentasi & Finish Gate** | Generasi OpenAPI spec, verifikasi end-to-end, dan pemeriksaan kualitas akhir | `docs/openapi.yaml`, `php artisan test` hijau, `npm run build` sukses |
