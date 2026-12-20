# Desain Database & REST API — WebPorto (`Architect.Logic`)

**Versi Desain:** 1.0  
**Tanggal:** 20 Desember 2026  
**Standar Skill:** `api-endpoint-builder`, `api-contract-testing`, `api-documentation-generator`  
**Base URL API:** `/api/v1`  

---

## 1. Desain Database (ERD & Skema)

### 1.1. Entity Relationship Diagram (ERD)

```mermaid
erDiagram
    users ||--o{ api_tokens : "has many"
    experients ||--o{ tags : "has many"
    experients ||--o| experient_details : "has one"

    users {
        bigint id PK
        string name
        string email UK
        string password
        timestamp created_at
        timestamp updated_at
    }

    api_tokens {
        bigint id PK
        bigint user_id FK
        string name
        string token UK "SHA-256 hash (64 chars)"
        json abilities "nullable"
        timestamp last_used_at "nullable"
        timestamp expires_at "nullable"
        timestamp created_at
        timestamp updated_at
    }

    experients {
        bigint id PK
        string title
        string category "default Web App, indexed"
        text description
        string img
        string weblink "nullable"
        json links "nullable [{label, url}]"
        timestamp created_at
        timestamp updated_at
    }

    experient_details {
        bigint id PK
        bigint experient_id FK
        json layout_data "nullable"
        timestamp created_at
        timestamp updated_at
    }

    tags {
        bigint id_tag PK
        bigint id FK "references experients.id"
        string name_tag
        timestamp created_at
        timestamp updated_at
    }

    certificates {
        bigint id PK
        string name
        string issuer
        string category "nullable, indexed"
        date date "nullable"
        string img "nullable"
        string link "nullable"
        timestamp created_at
        timestamp updated_at
    }

    skills {
        bigint id PK
        string name
        string category "nullable, indexed"
        integer percentage "0..100"
        string icon "nullable"
        timestamp created_at
        timestamp updated_at
    }

    profile_settings {
        bigint id PK
        string name "nullable"
        string headline "nullable"
        text bio "nullable"
        boolean is_available "default true"
        string availability_text "nullable"
        string photo "nullable"
        string github_username "nullable"
        text github_token "nullable, NEVER exposed in API"
        string github_url "nullable"
        string linkedin_url "nullable"
        string email "nullable"
        string cv_url "nullable"
        json github_contributions_cache "nullable"
        timestamp github_synced_at "nullable"
        timestamp created_at
        timestamp updated_at
    }
```

### 1.2. Perubahan Database yang Diusulkan (Non-Breaking)
1. **Tabel Baru `api_tokens`:**
   - Autentikasi Bearer Token native Laravel (token plain-text hanya dikembalikan sekali saat login, disimpan sebagai hash `SHA-256` di kolom `token`, dengan pelacakan `last_used_at` dan `expires_at` opsional).
   - Dipilih agar 100% mandiri tanpa ketergantungan paket eksternal tambahan dan kompatibel dengan lingkungan offline.
2. **Indexing untuk Performa Query API:**
   - Index pada `experients(category)`, `certificates(category)`, `certificates(date)`, dan `skills(category)`.
3. **Catatan Relasi `tags`:**
   - Tabel `tags` existing (`id_tag` PK, `id` FK ke `experients.id`) dipertahankan agar tidak merusak data yang sudah ada; pada lapisan API Resource, tag diekspos bersih sebagai array string `["Laravel", "MQTT"]`.

---

## 2. Desain REST API (`/api/v1`)

### 2.1. Konvensi Umum
- **Header Wajib:** `Accept: application/json` (dan `Content-Type: application/json` untuk `POST`/`PUT`).
- **Format Envelope Sukses (Single Resource):**
  ```json
  {
    "data": { "id": 1, "..." : "..." }
  }
  ```
- **Format Envelope Sukses (Paginated Collection):**
  ```json
  {
    "data": [ ... ],
    "meta": {
      "current_page": 1,
      "per_page": 12,
      "total": 24,
      "last_page": 2
    },
    "links": {
      "first": "...",
      "last": "...",
      "prev": null,
      "next": "..."
    }
  }
  ```
- **Format Envelope Error:**
  ```json
  {
    "message": "The given data was invalid.",
    "errors": {
      "title": ["The title field is required."]
    }
  }
  ```
- **HTTP Status Codes:** `200 OK`, `201 Created`, `204 No Content`, `401 Unauthorized`, `404 Not Found`, `422 Unprocessable Entity`, `429 Too Many Requests`, `500 Internal Server Error`.

---

### 2.2. Daftar Endpoint

#### A. Authentication (`/api/v1/auth`)
| Method | Endpoint | Auth | Deskripsi | Status |
| :--- | :--- | :--- | :--- | :--- |
| `POST` | `/api/v1/auth/login` | Public | Login admin (`email`, `password`, `device_name?`) → mengembalikan Bearer `token` + info `user` | `200`, `401`, `422` |
| `GET` | `/api/v1/auth/me` | Bearer | Mengembalikan profil user yang sedang terautentikasi | `200`, `401` |
| `POST` | `/api/v1/auth/logout` | Bearer | Mencabut token aktif saat ini | `204`, `401` |

#### B. Public Read-Only Endpoints (`/api/v1`)
| Method | Endpoint | Query Params | Deskripsi | Status |
| :--- | :--- | :--- | :--- | :--- |
| `GET` | `/api/v1/portfolio/summary` | — | Ringkasan statistik, profil publik, 3 project unggulan, dan ringkasan kontribusi GitHub | `200` |
| `GET` | `/api/v1/profile` | — | Profil publik (nama, headline, bio, foto, availability, link sosial, CV, kontribusi GitHub; **tanpa `github_token`**) | `200` |
| `GET` | `/api/v1/experients` | `category`, `tag`, `q`, `sort=latest\|oldest`, `per_page` (1–50) | Daftar project terpaginasi | `200`, `422` |
| `GET` | `/api/v1/experients/{experient}` | — | Detail satu project + `tags`, `all_links`, dan `detail.layout_data` | `200`, `404` |
| `GET` | `/api/v1/certificates` | `category`, `q`, `per_page` (1–50) | Daftar sertifikat terpaginasi | `200`, `422` |
| `GET` | `/api/v1/skills` | `category`, `grouped=1` | Daftar skill (flat atau dikelompokkan per kategori) | `200` |

#### C. Protected Admin Endpoints (`/api/v1/admin/*` — Wajib `Authorization: Bearer <token>`)
| Method | Endpoint | Deskripsi | Status |
| :--- | :--- | :--- | :--- |
| `POST` | `/api/v1/admin/experients` | Tambah project baru (`title`, `category`, `description`, `img`, `weblink?`, `links?`, `tags?`) | `201`, `401`, `422` |
| `PUT` | `/api/v1/admin/experients/{experient}` | Perbarui project & sinkronisasi tag | `200`, `401`, `404`, `422` |
| `DELETE` | `/api/v1/admin/experients/{experient}` | Hapus project beserta tag terkait | `204`, `401`, `404` |
| `PUT` | `/api/v1/admin/experients/{experient}/detail` | Simpan `layout_data` JSON untuk studi kasus | `200`, `401`, `404`, `422` |
| `POST` | `/api/v1/admin/certificates` | Tambah sertifikat (`name`, `issuer`, `category?`, `date?`, `img`, `link?`) | `201`, `401`, `422` |
| `PUT` | `/api/v1/admin/certificates/{certificate}` | Perbarui sertifikat | `200`, `401`, `404`, `422` |
| `DELETE` | `/api/v1/admin/certificates/{certificate}` | Hapus sertifikat | `204`, `401`, `404` |
| `POST` | `/api/v1/admin/skills` | Tambah skill (`name`, `category?`, `percentage`, `icon?`) | `201`, `401`, `422` |
| `PUT` | `/api/v1/admin/skills/{skill}` | Perbarui skill | `200`, `401`, `404`, `422` |
| `DELETE` | `/api/v1/admin/skills/{skill}` | Hapus skill | `204`, `401`, `404` |
| `PUT` | `/api/v1/admin/profile` | Perbarui pengaturan profil & link | `200`, `401`, `422` |
| `POST` | `/api/v1/admin/profile/sync-github` | Trigger sinkronisasi kontribusi GitHub | `200`, `401`, `422` |

---

### 2.3. Contoh Payload JSON

#### `GET /api/v1/experients/1` (`200 OK`)
```json
{
  "data": {
    "id": 1,
    "title": "Smart Home IoT Dashboard",
    "category": "IoT & Hardware",
    "description": "Monitoring suhu dan kontrol perangkat berbasis MQTT.",
    "img": "https://example.com/iot.png",
    "weblink": "https://iot-demo.example.com",
    "links": [
      { "label": "GitHub Repo", "url": "https://github.com/user/iot-dashboard" }
    ],
    "all_links": [
      { "label": "Live Demo", "url": "https://iot-demo.example.com" },
      { "label": "GitHub Repo", "url": "https://github.com/user/iot-dashboard" }
    ],
    "tags": ["Laravel", "MQTT", "ESP32"],
    "layout_data": [
      {
        "type": "row",
        "columns": 2,
        "items": [
          { "index": 0, "type": "text", "content": "Arsitektur broker MQTT..." }
        ]
      }
    ],
    "created_at": "2026-12-20T05:00:00+00:00",
    "updated_at": "2026-12-20T05:00:00+00:00"
  }
}
```

#### `POST /api/v1/admin/experients` (Request Body)
```json
{
  "title": "Smart Home IoT Dashboard",
  "category": "IoT & Hardware",
  "description": "Monitoring suhu dan kontrol perangkat berbasis MQTT.",
  "img": "https://example.com/iot.png",
  "weblink": "https://iot-demo.example.com",
  "links": [
    { "label": "GitHub Repo", "url": "https://github.com/user/iot-dashboard" }
  ],
  "tags": ["Laravel", "MQTT", "ESP32"]
}
```

---

## 3. Strategi Contract Testing & Dokumentasi OpenAPI

### 3.1. Matriks Contract Testing (`api-contract-testing`)
Setiap endpoint diuji dengan PHPUnit (`tests/Feature/Api/`) menggunakan fixture sintetis deterministik untuk:
1. **Valid Success:** struktur JSON, tipe data eksak (integer/string/array/boolean), header `Content-Type: application/json`, dan metadata pagination.
2. **Validation Errors (`422`):** field wajib kosong, URL tidak valid, persentase di luar `0..100`, atau `links.*.url` rusak.
3. **Auth & Security Boundaries (`401`):** akses `/api/v1/admin/*` tanpa token atau token tidak valid ditolak `401`; `github_token` **tidak pernah muncul** di respons `/api/v1/profile` maupun `/api/v1/portfolio/summary`.
4. **Not Found (`404`):** ID tidak ada mengembalikan JSON `404` (bukan halaman HTML).

### 3.2. Dokumentasi OpenAPI (`api-documentation-generator`)
- Setelah implementasi, spesifikasi lengkap **OpenAPI 3.1** akan dihasilkan di `docs/openapi.yaml` dengan skema komponen terreferensi penuh (`Experient`, `Certificate`, `Skill`, `Profile`, `ErrorResponse`, `BearerAuth`).
