# Portfolio Project Catalog

Aplikasi web portfolio berbasis **Laravel 12** untuk UAS Praktikum Pemrograman Web Lanjut (SVPL214305).
Pengunjung dapat menelusuri daftar project dengan pencarian, filter kategori, filter teknologi (tag), sorting,
dan pagination. Admin mengelola project, thumbnail, galeri, kategori, dan membaca pesan kontak lewat panel `/post`.

## Domain

**Mini Katalog: Portfolio Project.** Entitas utama (`items`) pada aplikasi ini adalah `projects`.

- **Field khusus domain:** `project_url`, `repository_url`, dan `project_date`
  (tautan demo, tautan repository, dan tanggal pengerjaan project).
- **Relasi:** Project belongs to Category, Project many-to-many Technology (tag),
  Project has many ProjectImage (galeri).

## Fitur

- Halaman publik: beranda, daftar project, detail project beserta galeri, form kontak.
- Search (judul, ringkasan, deskripsi), filter kategori, filter teknologi, sorting, pagination dengan query string terjaga.
- Panel admin (`/post/*`, wajib login dan role admin): dashboard, CRUD project, upload thumbnail, galeri gambar,
  trash/restore/force delete, ubah nama kategori, inbox pesan kontak.
- REST API publik dengan rate limit.
- Cache untuk data publik dengan invalidasi saat data berubah.
- Queue (driver `database`) untuk notifikasi pesan kontak, lengkap dengan failed job.
- Feature test dan deployment dengan Docker Compose.

## Instalasi (lokal)

Prasyarat: PHP 8.2+, Composer, Node.js 22+.

```bash
git clone https://github.com/adelardotsabat/tugaspertemuan4ppw.git
cd tugaspertemuan4ppw
git checkout UAS-PPW

composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite        # Windows PowerShell: New-Item database/database.sqlite
php artisan migrate:fresh --seed
php artisan storage:link

npm install
npm run build
```

Jalankan di tiga terminal terpisah:

```bash
php artisan serve
php artisan queue:work
npm run dev     # opsional, selama pengembangan
```

Pastikan `QUEUE_CONNECTION=database` di `.env`. Buka `http://127.0.0.1:8000`.

## Akun admin contoh

| Email | Password | Role |
| ----- | -------- | ---- |
| `admin@example.com` | `password123` | admin |

## Daftar endpoint

### Web (publik)

| Method | URL | Keterangan |
| ------ | --- | ---------- |
| GET | `/` | Beranda |
| GET | `/portfolio` | Daftar project. Query: `search`, `category`, `technology`, `sort` (`terbaru`, `terlama`, `judul`, `tanggal`), `page` |
| GET | `/portfolio/{slug}` | Detail project dan galeri |
| GET | `/contact` | Form kontak |
| POST | `/contact` | Kirim pesan (throttle 3 per menit) |

### Web (admin, prefix `/post`, middleware `auth` dan `admin`)

| Method | URL | Keterangan |
| ------ | --- | ---------- |
| GET | `/post/dashboard` | Dashboard dan card ringkasan |
| RESOURCE | `/post/projects` | CRUD project |
| GET | `/post/projects-trash` | Daftar project di sampah |
| POST | `/post/projects/{id}/restore` | Pulihkan project |
| DELETE | `/post/projects/{id}/force-delete` | Hapus permanen |
| POST/PUT/DELETE | `/post/projects/{project}/images` | Tambah, ubah caption, hapus gambar galeri |
| GET/PUT | `/post/categories` | Daftar dan ubah nama kategori |
| GET | `/post/contacts` | Inbox pesan masuk |

### API (publik, throttle 60 per menit per IP)

| Method | URL | Keterangan |
| ------ | --- | ---------- |
| GET | `/api/projects` | Daftar project published (paginate 9). Query: `search`, `category` |
| GET | `/api/projects/{slug}` | Detail satu project |
| GET | `/api/categories` | Daftar kategori beserta jumlah project |
| GET | `/api/tags` | Daftar teknologi (tag) beserta jumlah project |

## Testing

```bash
npm run build          # diperlukan agar manifest Vite tersedia
php artisan test
```

Tersedia 15 Feature Test (halaman publik, search dan filter, pagination, akses admin, upload thumbnail,
validasi file PDF, penghapusan thumbnail lama, kontak dan job, throttle, API, invalidasi cache).

## Deployment (Docker Compose)

Tiga service: `app` (Apache + PHP 8.3), `queue` (`php artisan queue:work`), dan `db` (MySQL 8).

```bash
cp .env.docker.example .env.docker
docker compose build
docker compose run --rm --no-deps --entrypoint php app artisan key:generate --show
# salin hasilnya (base64:...) ke APP_KEY di .env.docker

docker compose up -d
docker compose ps
docker compose exec app php artisan migrate:fresh --seed --force   # isi data contoh, cukup sekali
```

Aplikasi berjalan di `http://IP-SERVER:8080` (port diatur lewat `APP_PORT` di `.env.docker`).
Ubah `APP_URL` di `.env.docker` sesuai alamat server. Migration dan `storage:link` dijalankan otomatis oleh entrypoint.
File `.env.docker` berisi rahasia dan tidak ikut ke repository.

Catatan production: `APP_ENV=production`, `APP_DEBUG=false`, config, route, dan view di-cache saat container start,
cache dan queue memakai driver `database`.

## ERD

```mermaid
erDiagram
    USERS {
        bigint id PK
        string name
        string email
        string password
        string role "admin atau user"
    }
    CATEGORIES {
        bigint id PK
        string name
        string slug
    }
    TECHNOLOGIES {
        bigint id PK
        string name
        string slug
    }
    PROJECTS {
        bigint id PK
        string title
        string slug "unique"
        string short_description
        text description
        enum status "draft atau published"
        string thumbnail
        date project_date "field domain"
        boolean is_featured
        string project_url "field domain"
        string repository_url "field domain"
        bigint category_id FK
        timestamp deleted_at "soft delete"
    }
    PROJECT_TECHNOLOGY {
        bigint project_id PK, FK
        bigint technology_id PK, FK
    }
    PROJECT_IMAGES {
        bigint id PK
        bigint project_id FK
        string image
        string caption
        int sort_order
    }
    CONTACTS {
        bigint id PK
        string name
        string email
        string subject
        text message
        boolean is_read
    }
    SKILLS {
        bigint id PK
        string name
    }

    CATEGORIES ||--o{ PROJECTS : "memiliki"
    PROJECTS ||--o{ PROJECT_IMAGES : "memiliki galeri"
    PROJECTS ||--o{ PROJECT_TECHNOLOGY : "memiliki"
    TECHNOLOGIES ||--o{ PROJECT_TECHNOLOGY : "dipakai di"
```

Tabel pendukung framework: `jobs`, `failed_jobs`, `cache`, `sessions`, `personal_access_tokens`.

## Video UAS

- Video demo dan bedah kode: https://drive.google.com/file/d/12vT__g-WkgKFWXd7wLurYtSy0_AXhABf/view?usp=sharing

## Identitas

- Nama: Adelardo Tsabat Chalada Abidin
- NIM: 24/535296/SV/24191