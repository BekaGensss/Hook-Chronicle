<div align="center">
  <img src="public/favicon.png" alt="HookChronicle Logo" width="90" height="90" />
  <h1>HookChronicle</h1>
  <p><strong>Local-First Webhook &amp; API Time-Machine Debugger</strong></p>

  <p>
    <img src="https://img.shields.io/badge/DEVELOPER-BARA%20KUSUMA-09090B?style=for-the-badge&logo=github&logoColor=F59E0B&labelColor=18181B&color=D97706" alt="Developer: BARA KUSUMA" />
    <img src="https://img.shields.io/badge/Laravel-13-FF2D20?style=for-the-badge&logo=laravel&logoColor=white" alt="Laravel 13" />
    <img src="https://img.shields.io/badge/Python-3.13%20FastAPI-009688?style=for-the-badge&logo=fastapi&logoColor=white" alt="Python 3.13 FastAPI" />
    <img src="https://img.shields.io/badge/Timezone-Asia%2FJakarta%20(WIB)-10B981?style=for-the-badge" alt="Asia/Jakarta WIB" />
  </p>

  <table>
    <tr>
      <td align="center">
        <h3>✦ DEVELOPER : BARA KUSUMA ✦</h3>
      </td>
    </tr>
  </table>
</div>

---

**HookChronicle** adalah *Developer Tool* berbasis arsitektur **Polyglot (Laravel 13 + Python 3.13 FastAPI)** yang dirancang untuk menangkap, memeriksa, memutar ulang (*time-machine replay*), membandingkan (*deep JSON diff*), menganalisis error dengan AI, dan menguji ketahanan (*idempotency stress test*) webhook maupun API di lingkungan lokal.

---

## Daftar Isi

- [Arsitektur Sistem](#arsitektur-sistem)
- [Tech Stack](#tech-stack)
- [Fitur Utama](#fitur-utama)
- [Screenshot Tampilan Aplikasi](#screenshot-tampilan-aplikasi)
- [Use Case Diagram & Skenario](#use-case-diagram--skenario)
- [Entity Relationship Diagram (ERD)](#entity-relationship-diagram-erd)
- [Tutorial Instalasi & Cara Mengaktifkan](#tutorial-instalasi--cara-mengaktifkan)
- [Daftar Route & Endpoint](#daftar-route--endpoint)
- [Keamanan Sistem (Security)](#keamanan-sistem-security)
- [Automated Tests](#automated-tests)

---

## Arsitektur Sistem

```text
[Webhook Sender / Live Shooter / Postman / cURL]
                      │
                      ▼
┌──────────────────────────────────────────────────────────┐
│  Python 3.13 Engine (FastAPI + httpx + asyncio) :8001    │
│  • ANY /ingest/{slug}           -> Capture & Proxy       │
│  • GET /stream/{slug}           -> Real-Time SSE Stream  │
│  • POST /internal/replay        -> Async Replay          │
│  • POST /internal/stress-replay -> Concurrent Stress Test│
└──────────────────────────────────────────────────────────┘
                      │  Internal REST API (X-Internal-Secret)
                      ▼
┌──────────────────────────────────────────────────────────┐
│  Laravel 13 Dashboard (PHP 8.3 + MySQL) :8000            │
│  • 3-Pane DevTools UI + Light/Dark Theme Toggle          │
│  • Observability Metrics (Success Rate, Latency, Drift)  │
│  • Deep JSON Diff & Schema Drift Inference               │
│  • AI Error Diagnostics (Local / Custom Provider)        │
│  • Role-Based Access Control (Admin ON/OFF Toggles)      │
│  • Real-Time WIB Clock (Asia/Jakarta)                    │
│  • Export cURL, Laravel PHPUnit, & Python Pytest         │
└──────────────────────────────────────────────────────────┘
```

---

## Tech Stack

| Komponen | Teknologi |
| :--- | :--- |
| **Web Framework & Auth** | Laravel 13 (PHP 8.3+) |
| **Async Webhook Engine** | Python 3.13+, FastAPI, Uvicorn, HTTPX, PyMySQL |
| **Database** | MySQL (Laragon / Local MySQL) |
| **Frontend & Styling** | Blade Templates, Tailwind CSS v4, Vanilla JavaScript, Server-Sent Events (SSE) |
| **Build Tool** | Vite 8 (`laravel-vite-plugin`, `@tailwindcss/vite`) |
| **Testing** | PHPUnit 12 |

---

## Fitur Utama

* **Live Webhook Ingestion & Proxy Forward:** Tangkap setiap request yang masuk ke `/ingest/{slug}` secara nyata melalui Python FastAPI Engine dan teruskan ke `target_url` lokal dengan pengukuran latensi presisi (ms).
* **Real-Time SSE Stream:** Event baru langsung muncul di dashboard tanpa reload halaman.
* **Time-Machine Replay & Bulk Retry:** Putar ulang 1 request (*Quick Replay*), ubah method/target/JSON body (*Edit & Replay*), atau jalankan **`Replay Failed (5xx)`** untuk mengulang semua event yang gagal.
* **Deep JSON Diff Viewer:** Bandingkan respons sebelum dan sesudah perbaikan kode secara berdampingan (`ADDED`, `REMOVED`, `MODIFIED`, `TYPE_CHANGED`).
* **Concurrent Stress Test (Idempotency):** Uji ketahanan endpoint target terhadap *race condition* atau duplikasi transaksi menggunakan eksekusi konkuren `asyncio.gather()`.
* **Schema-Drift & Failure Diagnostics:** Deteksi otomatis perubahan tipe data atau field yang hilang dibandingkan *Baseline Schema* project.
* **AI Error Diagnostics:** Analisis penyebab error 4xx/5xx langsung dari panel inspektor menggunakan pengaturan provider AI per pengguna (`user_ai_settings`).
* **Developer Utilities:** *Sensitive Header Masking* (`Reveal Secrets`), **Copy cURL**, **Export PHPUnit**, **Export Pytest**, **Live Shooter**, serta **Mock Webhook Receiver** bawaan (`/api/mock-webhook-receiver`).
* **Admin Control Center:** Kelola user (tambah, setujui/tolak pendaftar baru, ubah role, hapus user) dan atur hak akses role `user` secara real-time menggunakan saklar **ON/OFF** (`can_create_project`, `can_replay`, `can_stress_test`, `can_delete_events`, `can_use_live_shooter`).
* **Zona Waktu Indonesia Real-Time:** Aplikasi dikonfigurasi ke `Asia/Jakarta` (WIB) lengkap dengan jam real-time di halaman utama.

---

## Screenshot Tampilan Aplikasi

> Semua screenshot di bawah tersimpan di direktori [`docs/screenshots/`](docs/screenshots/).

### 1. Halaman Utama (Welcome / Landing Page — Light Mode)
![Welcome Page](docs/screenshots/welcome.png)

### 2. Halaman Utama (Welcome / Landing Page — Dark Mode)
![Welcome Page Dark Mode](docs/screenshots/welcome-dark.png)

### 3. Halaman Login User
![Login Page](docs/screenshots/login.png)

### 4. Halaman Register (Request Akun)
![Register Page](docs/screenshots/register.png)

### 5. Dashboard User (3-Pane Webhook Inspector)
![User Dashboard](docs/screenshots/user-dashboard.png)

### 6. Dashboard User — Deep JSON Diff Viewer
![Dashboard Diff Viewer](docs/screenshots/dashboard-diff.png)

### 7. Dashboard User — Test Simulator & Live Webhook Shooter
![Dashboard Live Shooter](docs/screenshots/dashboard-live-shooter.png)

### 8. Dashboard User — API Key AI Manager
![Dashboard AI Settings](docs/screenshots/dashboard-ai-settings.png)

### 9. Halaman Login Admin Portal
![Admin Login Page](docs/screenshots/admin-login.png)

### 10. Dashboard Admin Control Center
![Admin Dashboard](docs/screenshots/admin-dashboard.png)

---

## Use Case Diagram & Skenario

```mermaid
flowchart LR
    Guest["👤 Guest"]
    User["👨‍💻 User (Developer)"]
    Admin["🛡️ Admin"]
    Sender["🌐 Webhook Sender / Engine"]

    subgraph Auth["Autentikasi & Akses"]
        UC1(["Lihat Landing Page & Jam WIB"])
        UC2(["Register / Request Akun"])
        UC3(["Login User"])
        UC4(["Login Admin Portal"])
    end

    subgraph DevTools["Workspace Developer (User)"]
        UC5(["Kelola Project & Target URL"])
        UC6(["Tangkap Webhook Masuk (/ingest/{slug})"])
        UC7(["Inspeksi Header, Payload & Schema Drift"])
        UC8(["Time-Machine Replay & Bulk Replay 5xx"])
        UC9(["Deep JSON Diff Sebelum vs Sesudah"])
        UC10(["Concurrent Stress Test (Idempotency)"])
        UC11(["Analisis Error dengan AI & Live Shooter"])
        UC12(["Export cURL / PHPUnit / Pytest"])
    end

    subgraph AdminPanel["Admin Control Center"]
        UC13(["Approve / Reject Akun User Baru"])
        UC14(["Kelola User & Ubah Role"])
        UC15(["Atur Saklar Hak Akses Role User (ON/OFF)"])
    end

    Guest --> UC1
    Guest --> UC2
    Guest --> UC3
    Admin --> UC4

    User --> UC5
    User --> UC7
    User --> UC8
    User --> UC9
    User --> UC10
    User --> UC11
    User --> UC12

    Sender --> UC6
    UC6 -.-> UC7

    Admin --> UC13
    Admin --> UC14
    Admin --> UC15
```

### Ringkasan Aktor & Hak Akses
| Aktor | Peran Utama |
| :--- | :--- |
| **Guest** | Mengakses halaman welcome, melihat waktu real-time WIB, melakukan registrasi akun (`pending`/`active`), dan login. |
| **User (Developer)** | Membuat project webhook, memantau event masuk secara real-time, melakukan replay, stress test, diff respons, analisis AI, dan ekspor kode uji sesuai izin dari `role_permissions`. |
| **Admin** | Masuk melalui `/admin/login`, menyetujui/menolak pendaftar baru, mengelola daftar user & role, serta mengaktifkan/menonaktifkan fitur untuk role `user`. |
| **Python Engine** | Menerima request webhook eksternal/lokal di port `8001`, meneruskan ke `target_url`, mengirim data ke Laravel internal API, dan menyiarkan update via SSE. |

---

## Entity Relationship Diagram (ERD)

```mermaid
erDiagram
    USERS ||--o{ PROJECTS : "memiliki"
    USERS ||--o| USER_AI_SETTINGS : "konfigurasi AI"
    PROJECTS ||--o{ WEBHOOK_EVENTS : "menerima"
    WEBHOOK_EVENTS ||--o{ REPLAY_RUNS : "dieksekusi ulang"

    USERS {
        bigint id PK
        string name
        string email UK
        string role "user | admin"
        string status "active | pending | ..."
        timestamp email_verified_at
        string password
        string remember_token
        timestamp created_at
        timestamp updated_at
    }

    PROJECTS {
        bigint id PK
        bigint user_id FK
        string name
        string slug UK
        string target_url
        enum mode "capture_only | proxy_forward"
        boolean is_active
        longtext baseline_schema_json
        timestamp created_at
        timestamp updated_at
    }

    WEBHOOK_EVENTS {
        bigint id PK
        bigint project_id FK
        uuid request_uuid UK
        string method
        string path
        json query_params_json
        json headers_json
        longtext body_raw
        json body_json
        string content_type
        string source_ip
        boolean has_schema_drift
        json schema_drift_details_json
        timestamp received_at
    }

    REPLAY_RUNS {
        bigint id PK
        bigint webhook_event_id FK
        boolean is_original
        string target_url
        string request_method
        json request_headers_json
        longtext request_body_raw
        integer response_status
        json response_headers_json
        longtext response_body_raw
        float latency_ms
        text error_message
        text diagnostic_hint
        timestamp executed_at
    }

    ROLE_PERMISSIONS {
        bigint id PK
        string role UK
        boolean can_create_project
        boolean can_replay
        boolean can_stress_test
        boolean can_delete_events
        boolean can_use_live_shooter
        timestamp created_at
        timestamp updated_at
    }

    USER_AI_SETTINGS {
        bigint id PK
        bigint user_id FK
        string active_provider
        text keys_json
        string custom_base_url
        string custom_model
        timestamp created_at
        timestamp updated_at
    }
```

---

## Tutorial Instalasi & Cara Mengaktifkan

### 1. Prasyarat
Pastikan perangkat sudah terpasang:
* **PHP 8.3+** dan **Composer**
* **Python 3.13+**
* **MySQL** (misalnya melalui Laragon)
* **Node.js & npm** (opsional, jika ingin memodifikasi/build aset Vite)

### 2. Clone Repository & Masuk ke Direktori Proyek
```powershell
git clone https://github.com/BekaGensss/Hook-Chronicle.git
cd Hook-Chronicle
```

### 3. Install Dependensi PHP (Laravel)
```powershell
composer install
```

### 4. Konfigurasi File `.env`
Salin `.env.example` menjadi `.env` (jika belum ada), lalu generate application key:
```powershell
copy .env.example .env
php artisan key:generate
```
Buka `.env` dan pastikan konfigurasi database serta zona waktu Indonesia (`Asia/Jakarta`) sudah sesuai:
```env
APP_NAME=HookChronicle
APP_ENV=local
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000
APP_TIMEZONE=Asia/Jakarta

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=hookchronicle_db
DB_USERNAME=root
DB_PASSWORD=
```
> Buat database kosong bernama `hookchronicle_db` di MySQL/Laragon sebelum menjalankan migrasi.

### 5. Jalankan Migrasi & Seeder
```powershell
php artisan migrate --force
php artisan db:seed --class=AdminSeeder --force
php artisan db:seed --class=DemoSeeder --force
```
> `AdminSeeder` membuat akun admin default, sedangkan `DemoSeeder` (opsional) mengisi project & contoh event webhook untuk uji coba langsung.

### 6. Setup Python FastAPI Engine
Buat virtual environment dan install dependensi Python di folder `engine/`:
```powershell
python -m venv engine\.venv
engine\.venv\Scripts\pip install -r engine\requirements.txt
```

### 7. Cara Mengaktifkan / Menjalankan Website
Anda dapat menjalankan kedua service sekaligus menggunakan skrip PowerShell bawaan:
```powershell
.\start.ps1
```
Atau jalankan secara manual di dua terminal terpisah:
* **Terminal 1 (Laravel Web Server):**
  ```powershell
  php artisan serve --host=127.0.0.1 --port=8000
  ```
* **Terminal 2 (Python FastAPI Engine):**
  ```powershell
  cd engine
  .\.venv\Scripts\uvicorn.exe main:app --host 127.0.0.1 --port 8001 --reload
  ```

### 8. Akses Aplikasi & Akun Default
* **Landing Page:** `http://127.0.0.1:8000/`
* **Login User:** `http://127.0.0.1:8000/login`
* **Register User:** `http://127.0.0.1:8000/register`
* **Dashboard User:** `http://127.0.0.1:8000/dashboard`
* **Admin Portal:** `http://127.0.0.1:8000/admin/login`
  * **Email:** `admin@gmail.com`
  * **Password:** `admin123`
* **Python Engine Health Check:** `http://127.0.0.1:8001/health`

---

## Daftar Route & Endpoint

| Area | Method & Path | Keterangan |
| :--- | :--- | :--- |
| **Publik** | `GET /` | Halaman Welcome & jam real-time WIB |
| **Auth User** | `GET/POST /login`, `GET/POST /register`, `POST /logout` | Autentikasi pengguna |
| **Dashboard** | `GET /dashboard` | Workspace 3-pane Webhook Inspector |
| **Project API** | `POST/PATCH/DELETE /dashboard/api/projects` | CRUD project webhook |
| **Event & Replay API** | `GET /dashboard/api/projects/{project}/events`, `POST /dashboard/api/events/{event}/replay`, `POST /dashboard/api/events/{event}/stress-replay`, `POST /dashboard/api/projects/{project}/replay-failed` | Inspeksi, replay, bulk retry, dan stress test |
| **Diff & AI API** | `POST /dashboard/api/diff`, `POST /dashboard/api/events/{event}/analyze-ai`, `POST /dashboard/api/ai-settings` | Deep JSON Diff & AI Error Diagnostics |
| **Mock Receiver** | `POST /api/mock-webhook-receiver` | Endpoint receiver lokal bawaan untuk demo |
| **Internal Engine** | `GET /api/internal/projects/{slug}`, `POST /api/internal/ingest/{slug}` | Komunikasi internal Python FastAPI -> Laravel |
| **Admin Portal** | `GET/POST /admin/login`, `GET /admin/dashboard`, `PATCH /admin/permissions`, `PATCH /admin/users/{user}/approve`, `DELETE /admin/users/{user}/reject` | Manajemen user & saklar hak akses role |

---

## Keamanan Sistem (Security)

HookChronicle menerapkan lapisan keamanan berlapis di sisi **Laravel** maupun **Python FastAPI Engine**:

1. **HTTP Security Headers ([`SecurityHeaders.php`](app/Http/Middleware/SecurityHeaders.php))**
   - `X-Content-Type-Options: nosniff` (mencegah *MIME-sniffing*)
   - `X-Frame-Options: SAMEORIGIN` (mencegah *clickjacking*)
   - `Referrer-Policy: strict-origin-when-cross-origin`
   - `Permissions-Policy: camera=(), microphone=(), geolocation=()`
   - `Content-Security-Policy: frame-ancestors 'self'; base-uri 'self'; form-action 'self'; object-src 'none';`

2. **Autentikasi, RBAC & Isolasi Data ([`EnsureUserIsAdmin.php`](app/Http/Middleware/EnsureUserIsAdmin.php))**
   - Proteksi portal admin menggunakan middleware `auth` + `admin`.
   - Persetujuan akun pendaftar baru (`status`: `active` / `pending`) oleh Admin.
   - Kontrol fitur role `user` secara real-time melalui tabel `role_permissions` (`can_create_project`, `can_replay`, `can_stress_test`, `can_delete_events`, `can_use_live_shooter`).
   - Isolasi kepemilikan project per pengguna (`projects.user_id`) serta proteksi **CSRF** bawaan Laravel pada seluruh form & API dashboard.

3. **Rate Limiting ([`routes/web.php`](routes/web.php))**
   - Endpoint autentikasi (`/login`, `/register`, `/admin/login`): `throttle:10,1` (maks. 10 percobaan/menit untuk mitigasi *brute-force*).
   - Dashboard API umum: `throttle:120,1`.
   - Replay event: `throttle:30,1`.
   - Bulk Replay Failed (`5xx`), Stress Replay, & AI Error Analysis: `throttle:15,1`.

4. **Enkripsi API Key & Sensitive Header Masking**
   - API Key AI milik pengguna dienkripsi otomatis di database menggunakan Laravel encrypted cast (`'keys_json' => 'encrypted:array'` pada [`UserAiSetting.php`](app/Models/UserAiSetting.php)).
   - Header sensitif (`Authorization`, `X-Api-Key`, `Cookie`, `X-Signature`, dll.) disamarkan secara default di UI (*Masked*) dengan opsi `Reveal Secrets`.

5. **Keamanan Engine & Mitigasi SSRF ([`engine/main.py`](engine/main.py))**
   - Komunikasi internal Laravel ↔ Python FastAPI Engine wajib menyertakan `X-Internal-Secret` yang diverifikasi menggunakan *constant-time comparison* (`hmac.compare_digest`) untuk mencegah *timing attack*.
   - Validasi ketat `slug` dengan regex `^[a-zA-Z0-9_-]{1,100}$`.
   - Validasi `target_url`: hanya mengizinkan skema `http://` atau `https://` serta memblokir host metadata/berbahaya (`0.0.0.0`, `169.254.*`, `metadata.google.internal`) untuk mencegah **SSRF**.
   - Pembatasan **CORS** pada FastAPI Engine hanya untuk origin lokal Laravel (`http://127.0.0.1:8000` dan `http://localhost:8000`).

---

## Automated Tests

```powershell
php artisan test tests/Feature/HookChronicleTest.php
```
