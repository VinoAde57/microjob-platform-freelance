# Microjob — Platform Pekerjaan Mikro & Kolaborasi Tugas Digital

![Laravel](https://img.shields.io/badge/Laravel-11%2F12-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-8.2%2B-777BB4?style=for-the-badge&logo=php&logoColor=white)
![TailwindCSS](https://img.shields.io/badge/Tailwind_CSS-38B2AC?style=for-the-badge&logo=tailwind-css&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-4479A1?style=for-the-badge&logo=mysql&logoColor=white)
![SDG 8](https://img.shields.io/badge/SDG_8-Decent_Work_%26_Economic_Growth-A21942?style=for-the-badge)

> **Proyek Akhir Semester — Mata Kuliah Pemrograman Web Full Stack**  
> Solusi digital berbasis *micro-tasking* untuk menghubungkan kebutuhan tugas harian mahasiswa dan pelaku usaha dengan talenta pekerja digital secara transparan, aman, dan terukur.

---

## Daftar Isi
- [Latar Belakang & Keselarasan SDG 8](#-latar-belakang--keselarasan-sdg-8)
- [Business Value](#-business-value)
- [Fitur Utama (MVP)](#-fitur-utama-mvp)
- [Tech Stack](#-tech-stack)
- [Entity Relationship Diagram (ERD)](#-entity-relationship-diagram-erd)
- [Struktur Tim & Matriks Pembagian Tugas](#-struktur-tim--matriks-pembagian-tugas)
- [Panduan Instalasi Lokal](#-panduan-instalasi-lokal)
- [Menjalankan Pengujian (Testing)](#-menjalankan-pengujian-testing)
- [Standar Git Workflow & Kolaborasi](#-standar-git-workflow--kolaborasi)

---

## Latar Belakang & Keselarasan SDG 8

**Microjob** dikembangkan dengan mengacu pada **Sustainable Development Goals (SDG) 8: Decent Work and Economic Growth** (*Pekerjaan Layak dan Pertumbuhan Ekonomi*).

Di lingkungan kampus maupun sektor informal, banyak mahasiswa dan pekerja lepas memiliki keterampilan praktis—seperti desain presentasi (PPT), pemformatan makalah/dokumen, pengolahan data Excel, desain grafis, hingga jasa cetak dan jilid—namun kesulitan memperoleh akses pekerjaan mikro yang terstruktur dengan jaminan pembayaran yang jelas. Di sisi lain, pemberi kerja (mahasiswa lain maupun UMKM lokal) sering kesulitan menemukan pekerja terverifikasi untuk tugas-tugas berskala kecil dengan biaya terjangkau.

**Microjob** menjembatani kesenjangan tersebut melalui:
- **Akses Pekerjaan Inklusif:** Membuka peluang penghasilan tambahan berbasis *micro-tasking* bagi mahasiswa dan pekerja lepas tanpa hambatan birokrasi rekrutmen yang rumit.
- **Transparansi Kompetensi:** Menyediakan direktori keahlian (*worker skills*), tautan portofolio, dan asesmen keterampilan (*skill assessments*) agar kualitas kerja terukur.
- **Perlindungan Transaksi:** Menerapkan alur kontrak kerja, pengiriman hasil (*deliverables*), mekanisme revisi, dan pembayaran digital berbasis **QRIS (Midtrans)** yang hanya diselesaikan setelah hasil kerja disetujui.

---

## Business Value

| Pemangku Kepentingan | Nilai Bisnis (*Business Value*) yang Dihasilkan |
| :--- | :--- |
| **Pemberi Kerja (*Owner* / Mahasiswa & UMKM)** | Menekan biaya dan waktu pencarian tenaga kerja untuk tugas-tugas mikro (PPT, makalah, desain, data, print & jilid) dengan transparansi *budget*, pilihan pelamar yang terseleksi, serta jaminan revisi sesuai kesepakatan. |
| **Pekerja (*Worker* / Mahasiswa & Freelancer)** | Memperoleh sumber pendapatan fleksibel yang sesuai dengan keahlian, membangun rekam jejak portofolio terverifikasi, dan mendapatkan kepastian pembayaran berbasis penyelesaian tugas (*task-based payment*). |
| **Ekosistem Ekonomi Mikro** | Mempercepat perputaran ekonomi mikro digital di lingkungan kampus dan komunitas lokal melalui sistem pencatatan kontrak serta pembayaran non-tunai yang efisien. |

---

## Fitur Utama (MVP)

1. **Autentikasi & Manajemen Profil Pengguna**
   - Registrasi dan login menggunakan Email/Password serta **Google OAuth**.
   - Reset kata sandi menggunakan kode verifikasi via email.
   - Halaman **Profil Saya** terpadu untuk mengelola data diri, bio, unggah/hapus foto profil (PP), keahlian, serta ringkasan aktivitas kontrak.
2. **Manajemen Lowongan Mikro (`job_listings`)**
   - Publikasi kebutuhan pekerjaan baru, penyuntingan, perubahan status lowongan, serta pengarsipan.
   - Pencarian dan penelusuran daftar pekerjaan berdasarkan kategori dan tenggat waktu.
3. **Sistem Lamaran Pekerjaan (`applications`)**
   - Pekerja dapat melamar pekerjaan yang tersedia (dengan validasi agar pemilik lowongan tidak dapat melamar pekerjaannya sendiri) serta menarik kembali lamaran (*withdraw*).
   - Pemberi kerja dapat meninjau daftar pelamar, melihat profil keahlian pelamar, lalu menerima atau menolak lamaran.
4. **Direktori Keahlian & Uji Kompetensi (`worker_skills` & `skill_assessments`)**
   - Pengelolaan daftar keahlian dan tautan portofolio langsung dari profil pengguna.
   - Direktori publik untuk menelusuri daftar worker berdasarkan keahlian serta pencatatan hasil asesmen keterampilan.
5. **Kontrak Kerja, Deliverable & Revisi (`contracts`)**
   - Pembuatan kontrak otomatis saat lamaran diterima.
   - Pengiriman hasil pekerjaan (*deliverable* berupa berkas/tautan dan catatan), peninjauan oleh pemberi kerja, permintaan revisi (*revision requested*), hingga pengiriman ulang hasil (*resubmit*).
6. **Pembayaran Digital QRIS (`payments`)**
   - Integrasi pembayaran **Midtrans QRIS** untuk pelunasan kontrak setelah hasil pekerjaan disetujui, lengkap dengan pengecekan status dan penanganan *webhook*.

---

## Tech Stack

- **Backend:** PHP 8.2+, Laravel Framework
- **Frontend:** Blade Templates, Tailwind CSS
- **Database:** MySQL / PostgreSQL
- **Integrasi Pihak Ketiga:** Google OAuth (Socialite), Midtrans QRIS Payment Gateway
- **Testing:** PHPUnit / Laravel Feature Tests
- **Version Control:** Git & GitHub

---

## Entity Relationship Diagram (ERD)

Diagram berikut menggambarkan relasi antar-tabel utama pada skema database **Microjob**:

```mermaid
erDiagram
    USERS ||--o{ JOB_LISTINGS : "membuat"
    USERS ||--o{ APPLICATIONS : "mengajukan"
    USERS ||--o{ WORKER_SKILLS : "memiliki"
    USERS ||--o{ SKILL_ASSESSMENTS : "menilai (assessor)"
    USERS ||--o{ CONTRACTS : "sebagai owner"
    USERS ||--o{ CONTRACTS : "sebagai worker"

    JOB_LISTINGS ||--o{ APPLICATIONS : "menerima"
    JOB_LISTINGS ||--o{ CONTRACTS : "menghasilkan"

    APPLICATIONS ||--o| CONTRACTS : "dikonversi menjadi"

    WORKER_SKILLS ||--o{ SKILL_ASSESSMENTS : "dinilai dalam"

    CONTRACTS ||--o{ PAYMENTS : "dibayar melalui"

    USERS {
        bigint id PK
        string name
        string email UK
        string phone
        string avatar_path
        text bio
        string google_id
        string password
    }

    JOB_LISTINGS {
        bigint id PK
        bigint user_id FK
        string title
        string category
        text description
        decimal budget
        date deadline
        string status
    }

    APPLICATIONS {
        bigint id PK
        bigint job_listing_id FK
        bigint worker_id FK
        text cover_letter
        string status
    }

    WORKER_SKILLS {
        bigint id PK
        bigint user_id FK
        string name
        string skill_key
        string portfolio_url
    }

    SKILL_ASSESSMENTS {
        bigint id PK
        bigint worker_skill_id FK
        bigint assessor_id FK
        integer score
        text notes
    }

    CONTRACTS {
        bigint id PK
        bigint application_id FK
        bigint job_listing_id FK
        bigint owner_id FK
        bigint worker_id FK
        decimal amount
        date deadline
        string status
        string deliverable_file_path
        string deliverable_url
        text revision_notes
        timestamp paid_at
    }

    PAYMENTS {
        bigint id PK
        bigint contract_id FK
        string order_id UK
        decimal amount
        string status
        string qr_url
        timestamp paid_at
    }
```

---

## Struktur Tim & Matriks Pembagian Tugas

Proyek ini dikerjakan oleh **4 anggota tim** (1 Ketua Tim dan 3 Developer), dengan pembagian tanggung jawab penuh minimal 1 tabel utama per anggota (mencakup *migration*, *model & relasi*, *seeder/factory*, *controller*, validasi, hingga antarmuka CRUD):

| No | Nama Anggota | NIM | Peran | Tanggung Jawab Tabel Utama | Akun GitHub |
| :-: | :--- | :--- | :--- | :--- | :--- | :--- |
| 1 | **[Vino Ade C ]** | `[2513020057]` | **Ketua Tim & Full Stack Developer** | `job_listings` & `payment`| `[@VinoAde57]` |
| 2 | **[Leonardo Yanuarianto]** | `[2513020074]` | **Full Stack Developer** | `applications` | `[@the1975]` |
| 3 | **[Aziz Adi Purnomo]** | `[2513020025]` | **Full Stack Developer** | `worker_skills` & `skill_assessments` | `[@azizap306]` |
| 4 | **[Moch. Zaka Shohibul Wafa]** | `[2513020090]` | **Full Stack Developer** | `contracts`| `[@ixelwafa-boop]` |

> **Catatan:** Silakan ganti teks di dalam tanda kurung siku `[...]` dengan Nama Lengkap, NIM, dan username GitHub masing-masing anggota tim.

---

## Panduan Instalasi Lokal

### Prasyarat
- PHP `>= 8.2` beserta ekstensi standar Laravel (`pdo_mysql`, `mbstring`, `openssl`, `fileinfo`, `gd`)
- Composer `>= 2.x`
- MySQL atau PostgreSQL
- Node.js & NPM *(opsional jika melakukan build aset lokal)*

### Langkah Instalasi

1. **Clone repositori**
   ```bash
   git clone https://github.com/<username-atau-org>/<nama-repo>.git
   cd <nama-repo>
   ```

2. **Install dependensi PHP**
   ```bash
   composer install
   ```

3. **Salin dan konfigurasi file environment**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Atur koneksi database pada file `.env`**
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=microjob
   DB_USERNAME=root
   DB_PASSWORD=
   ```
   *(Opsional)* Isi juga kredensial `GOOGLE_CLIENT_ID`, `GOOGLE_CLIENT_SECRET`, dan `MIDTRANS_SERVER_KEY` pada `.env` apabila ingin menguji login Google OAuth dan pembayaran QRIS secara langsung.

5. **Jalankan migrasi database dan seeder**
   ```bash
   php artisan migrate --seed
   ```

6. **Buat symbolic link storage (wajib agar foto profil & file deliverable tampil)**
   ```bash
   php artisan storage:link
   ```

7. **Jalankan server pengembangan**
   ```bash
   php artisan serve
   ```
   Buka aplikasi di browser melalui `http://127.0.0.1:8000`.

---

## Menjalankan Pengujian (Testing)

Repositori ini dilengkapi dengan *Feature Tests* untuk memastikan fitur autentikasi, navigasi, lamaran, kontrak, deliverable, revisi, dan proteksi halaman berjalan dengan baik:

```bash
php artisan test
```

---

## Standar Git Workflow & Kolaborasi

Pengembangan proyek ini mengikuti prosedur kolaborasi Git sesuai panduan mata kuliah:

- **Struktur Cabang (*Branching Strategy*):**
  - `main`: Kode stabil siap rilis / demonstrasi MVP.
  - `develop`: Cabang integrasi utama seluruh fitur yang telah diuji.
  - `feature/<nama-fitur-atau-tabel>`: Cabang kerja masing-masing anggota tim.
- **Pull Request & Code Review:** Setiap penggabungan dari `feature/*` ke `develop` wajib melalui *Pull Request* dan disetujui (*approved*) oleh minimal 1 anggota tim lain.
- **Konvensi Pesan Commit:**
  - `feat:` penambahan fitur baru
  - `fix:` perbaikan bug atau validasi
  - `docs:` pembaruan dokumentasi atau `README.md`
  - `refactor:` perapian struktur kode tanpa mengubah fungsionalitas

---

<p align="center">
  Dibuat untuk Proyek Akhir Semester — Pemrograman Web Full Stack
</p>