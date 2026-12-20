# Implementation Plan — Normalisasi Database (3NF) & REST API `/api/v1`

Rencana ini menggabungkan dua target utama secara terstruktur dan aman terhadap data yang ada:
1. **Normalisasi seluruh tabel database ke 3NF** (menghilangkan repeating groups JSON, duplikasi string kategori/tag, dan ketergantungan transitif).
2. **Implementasi REST API `/api/v1`**, autentikasi Bearer Token (`api_tokens`), **API Contract Testing** (`api-contract-testing`), dan **OpenAPI 3.1** (`api-documentation-generator`).

---

## 1. Audit & Rencana Normalisasi Setiap Tabel (1NF → 2NF → 3NF)

| Tabel Saat Ini | Masalah Normalisasi | Bentuk Normalisasi 3NF |
| :--- | :--- | :--- |
| **`experients`** (`category`, `weblink`, `links` JSON) | `links` JSON melanggar **1NF** (multi-nilai dalam 1 kolom); `category` string berulang melanggar **3NF** | - Tabel master **`project_categories`** (`id`, `name` UK, `slug` UK)<br>- `experients.project_category_id` FK → `project_categories.id`<br>- Tabel anak **`project_links`** (`id`, `experient_id` FK, `label`, `url`, `is_primary`, `sort_order`) |
| **`tags`** (`id_tag` PK, `id` FK, `name_tag`) | String `name_tag` diduplikasi per project (melanggar **3NF**), penamaan FK `id` ambigu | - Tabel master **`tags`** (`id` PK, `name` UK, `slug` UK)<br>- Tabel pivot **`experient_tag`** (`experient_id` FK, `tag_id` FK, composite PK) |
| **`experient_details`** (`layout_data` JSON) | Array baris/kolom/blok disimpan dalam 1 kolom JSON (melanggar **1NF**) | - Tabel **`experient_blocks`** (`id`, `experient_id` FK, `row_order`, `columns`, `col_index`, `block_type` `text\|image`, `content`) |
| **`certificates`** (`category` string) | String kategori berulang per baris (melanggar **3NF**) | - Tabel master **`certificate_categories`** (`id`, `name` UK, `slug` UK)<br>- `certificates.certificate_category_id` FK → `certificate_categories.id` |
| **`skills`** (`category` string) | String kategori berulang per baris (melanggar **3NF**) | - Tabel master **`skill_categories`** (`id`, `name` UK, `slug` UK)<br>- `skills.skill_category_id` FK → `skill_categories.id` |
| **`profile_settings`** (`github_contributions_cache` JSON) | 365 hari kontribusi disimpan dalam 1 kolom JSON (melanggar **1NF**) | - Tabel **`github_contributions`** (`id`, `profile_setting_id` FK, `date`, `count`, `level`, unique `(profile_setting_id, date)`) |
| **`users`** & **`api_tokens`** (baru) | `users` sudah 3NF; perlu tabel token API terpisah | - Tabel **`api_tokens`** (`id`, `user_id` FK, `name`, `token` UK SHA-256, `abilities`, `last_used_at`, `expires_at`) |

---

## 2. Tahapan Implementasi

- **Fase 1:** Migrasi normalisasi 3NF (`2026_12_20_000004_normalize_portfolio_tables_to_3nf.php`) beserta migrasi data existing secara otomatis.
- **Fase 2:** Pembuatan Models 3NF (`ProjectCategory`, `ProjectLink`, `ExperientBlock`, `CertificateCategory`, `SkillCategory`, `GithubContribution`, `ApiToken`), pembaruan Models/Services/Controllers Web dengan eager loading.
- **Fase 3:** Implementasi REST API `/api/v1` (`routes/api.php`, `AuthenticateApiToken`, API Resources, Form Requests, Controllers Auth/Public/Admin).
- **Fase 4:** Implementasi **API Contract Tests** (`tests/Feature/Api/*`), spesifikasi **OpenAPI 3.1** (`docs/openapi.yaml`), serta verifikasi `php artisan test` dan `npm run build`.
