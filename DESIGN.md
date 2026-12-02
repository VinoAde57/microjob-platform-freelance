# Microjob — Design System & UI Guidelines

«Dokumen standar desain antarmuka Microjob. Seluruh developer wajib membaca dan mengikuti pedoman ini sebelum mengimplementasikan UI.»

Project: Microjob
Design Version: 1.0
Status: Initial Design Guideline
Theme: Modern Professional Marketplace
Primary Theme: Light Mode
CSS Framework: Tailwind CSS
Spacing System: 4px Grid
Typography: Inter

---

## 1. Design Philosophy

Microjob adalah platform yang mempertemukan individu, mahasiswa, dan UMKM untuk menawarkan maupun menyelesaikan pekerjaan digital berskala kecil.

Desain antarmuka harus mencerminkan:

1. Professional — terlihat kredibel dan dapat dipercaya.
2. Simple — mudah dipahami oleh pengguna baru.
3. Modern — mengikuti pola desain aplikasi web modern.
4. Accessible — nyaman dibaca dan digunakan.
5. Consistent — seluruh halaman memiliki bahasa visual yang sama.
6. Responsive — dapat digunakan melalui desktop, tablet, maupun smartphone.

### Design Principles

- Prioritaskan kejelasan informasi daripada dekorasi.
- Gunakan whitespace untuk menciptakan tampilan yang lega.
- Hindari penggunaan terlalu banyak warna.
- Hindari gradient berlebihan, shadow tebal, dan efek dekoratif yang tidak diperlukan.
- Setiap halaman harus memiliki hierarki visual yang jelas.
- Komponen yang memiliki fungsi sama harus menggunakan desain yang sama.

---

## 2. Color System

Gunakan palet warna berikut sebagai identitas visual Microjob.

| Token | Hex | Penggunaan |
|---|---|---|
| Primary / Deep Navy | #142C4E | Identitas utama, heading, navbar, elemen penting |
| Primary Accent / Bright Blue | #3478F6 | Tombol utama, link, active state |
| Background / Cloud White | #F5F7FA | Background halaman |
| Surface / Pure White | #FFFFFF | Card, modal, form, navbar |
| Success / Emerald | #16A078 | Status berhasil, pekerjaan selesai, pembayaran berhasil |

### Neutral Colors

| Token | Hex | Penggunaan |
|---|---|---|
| Text Primary | #172B4D | Judul dan teks utama |
| Text Secondary | #64748B | Deskripsi dan informasi tambahan |
| Border | #E2E8F0 | Garis pemisah dan border |
| Disabled | #94A3B8 | Elemen nonaktif |
| Muted Background | #F1F5F9 | Area sekunder |

### Semantic Colors

| Status | Warna |
|---|---|
| Success | Emerald |
| Warning | Amber |
| Error | Red |
| Information | Blue |
| Neutral | Slate |

Gunakan semantic colors secara konsisten untuk badge, notifikasi, dan status transaksi.

Aturan penggunaan warna:

- Bright Blue menjadi warna utama untuk tindakan.
- Deep Navy digunakan untuk identitas dan elemen dengan penekanan tinggi.
- Emerald hanya digunakan untuk keberhasilan dan kepercayaan.
- Jangan menggunakan warna semantic sebagai warna dekoratif.
- Pastikan kontras teks dan background tetap terbaca.

---

## 3. Typography

Gunakan font Inter sebagai tipografi utama.

Fallback: Inter, ui-sans-serif, system-ui, sans-serif

### Typography Scale

| Element | Size | Weight |
|---|---|---|
| Display / Hero | 48px | 700 |
| H1 | 36px | 700 |
| H2 | 30px | 700 |
| H3 | 24px | 600 |
| H4 | 20px | 600 |
| Body Large | 18px | 400 |
| Body | 16px | 400 |
| Body Small | 14px | 400 |
| Caption | 12px | 400 |

### Typography Rules

- Gunakan heading untuk menunjukkan hierarki informasi.
- Jangan menggunakan terlalu banyak ukuran font dalam satu halaman.
- Hindari paragraf yang terlalu panjang.
- Gunakan line-height yang nyaman dibaca.
- Gunakan font weight secara konsisten.
- Hindari penggunaan seluruh teks dalam huruf kapital.

---

## 4. Spacing System

Semua spacing wajib mengikuti kelipatan 4px.

| Token | Value | Penggunaan |
|---|---|---|
| 1 | 4px | Jarak sangat kecil |
| 2 | 8px | Jarak antar elemen kecil |
| 3 | 12px | Jarak komponen terkait |
| 4 | 16px | Padding standar |
| 5 | 20px | Jarak antar elemen |
| 6 | 24px | Padding card |
| 8 | 32px | Jarak antar kelompok |
| 10 | 40px | Section spacing kecil |
| 12 | 48px | Section spacing |
| 16 | 64px | Section spacing besar |
| 20 | 80px | Jarak antar section utama |

### Layout Rules

- Gunakan container dengan lebar maksimum yang konsisten.
- Berikan ruang yang cukup antara section.
- Hindari elemen yang terlalu berdekatan.
- Jangan menentukan spacing secara acak.
- Gunakan Tailwind spacing utilities yang sesuai dengan sistem 4px.

Contoh: p-4, p-6, gap-4, gap-6, mt-8, py-16

---

## 5. Layout & Responsive Design

Microjob menggunakan pendekatan responsive design.

### Breakpoints

Ikuti breakpoint standar Tailwind CSS:

| Device | Breakpoint |
|---|---|
| Mobile | Default |
| Small | sm: 640px |
| Medium | md: 768px |
| Large | lg: 1024px |
| Extra Large | xl: 1280px |
| 2XL | 2xl: 1536px |

### Layout Guidelines

**Desktop**

- Gunakan container terpusat.
- Maksimalkan ruang horizontal tanpa membuat konten terlalu melebar.
- Gunakan grid untuk daftar pekerjaan dan dashboard.
- Sidebar dapat digunakan pada halaman dashboard jika diperlukan.

**Tablet**

- Kurangi jumlah kolom.
- Sesuaikan padding dan jarak.
- Pastikan navigasi tetap mudah digunakan.

**Mobile**

- Gunakan layout satu kolom.
- Hindari horizontal overflow.
- Tombol dan input harus nyaman disentuh.
- Navigasi harus sederhana.
- Card harus menyesuaikan lebar layar.
- Informasi penting harus tetap terlihat tanpa interaksi berlebihan.

---

## 6. Component Design

Seluruh developer wajib menggunakan komponen dengan pola visual yang konsisten.

### 6.1 Buttons

**Primary Button**

- Background: Bright Blue
- Text: White
- Digunakan untuk tindakan utama.
- Contoh: Buat Pekerjaan, Lamar Pekerjaan, Simpan.

**Secondary Button**

- Background: White
- Border: Border color
- Text: Deep Navy.
- Digunakan untuk tindakan alternatif.

**Danger Button**

- Digunakan untuk tindakan destruktif.
- Contoh: Hapus, Batalkan.

**Button Rules**

- Gunakan tinggi dan padding yang konsisten.
- Berikan hover dan focus state.
- Tampilkan disabled state jika tindakan tidak tersedia.
- Gunakan label yang menjelaskan tindakan.

### 6.2 Cards

Card digunakan untuk: Job Listing, Application, Skill Profile, Contract, Payment Summary.

Standar:

- Background putih.
- Border tipis.
- Rounded corners konsisten.
- Shadow sangat ringan jika diperlukan.
- Padding standar 20–24px.
- Informasi disusun berdasarkan tingkat kepentingan.

### 6.3 Forms

Semua form wajib memiliki:

- Label yang jelas.
- Input dengan tinggi konsisten.
- Placeholder yang relevan.
- Validasi error.
- Focus state.
- Indikator field wajib jika diperlukan.

Jangan hanya mengandalkan placeholder sebagai label.

### 6.4 Badges

Gunakan badge untuk menunjukkan status.

Contoh: Pending, Accepted, Rejected, In Progress, Completed, Paid, Revision Requested.

Badge harus:

- Memiliki warna semantic yang konsisten.
- Menggunakan ukuran teks kecil.
- Tidak terlalu mencolok.
- Memiliki label yang mudah dimengerti.

### 6.5 Modal & Dialog

Gunakan modal untuk tindakan yang membutuhkan konfirmasi atau interaksi singkat.

Contoh: konfirmasi penghapusan, konfirmasi penerimaan pelamar, konfirmasi persetujuan hasil pekerjaan.

Hindari modal untuk informasi yang seharusnya ditampilkan sebagai halaman biasa.

### 6.6 Empty State

Setiap halaman yang menampilkan data harus memiliki empty state.

Contoh: Belum ada pekerjaan, Belum ada lamaran, Belum memiliki skill, Belum ada riwayat transaksi.

Empty state harus memberikan penjelasan singkat dan tindakan selanjutnya jika tersedia.

### 6.7 Loading & Error State

Gunakan:

- Loading indicator atau skeleton.
- Error message yang jelas.
- Retry action jika memungkinkan.
- Feedback setelah operasi berhasil atau gagal.

Jangan membiarkan halaman terlihat kosong ketika data sedang dimuat.

---

## 7. Navigation Design

### Public Navigation

Navbar untuk pengguna yang belum login mencakup:

- Logo Microjob.
- Beranda.
- Cari Pekerjaan.
- Cara Kerja.
- Masuk.
- Daftar.

### Authenticated Navigation

Navigasi pengguna yang sudah login menyesuaikan fitur yang tersedia, misalnya:

- Beranda.
- Cari Pekerjaan.
- Lamaran.
- Pekerjaan Saya.
- Chat.
- Profil.
- Notifikasi.

Struktur final navigasi harus disesuaikan dengan arsitektur dan hak akses yang telah disepakati tim.

---

## 8. Page Design Guidelines

### 8.1 Home Page

Tujuan: memperkenalkan Microjob dan mengarahkan pengguna ke aktivitas utama.

Urutan section:

1. Navbar.
2. Hero section.
3. Search bar.
4. Value proposition.
5. Kategori pekerjaan.
6. Featured jobs.
7. Cara kerja Microjob.
8. Call to action.
9. Footer.

Hero headline: "Temukan Pekerjaan Digital atau Pekerja Terbaik."

Subheadline: "Hubungkan kebutuhan pekerjaanmu dengan talenta yang tepat. Mulai dari tugas sederhana hingga proyek digital."

CTA: Cari Pekerjaan, Pasang Pekerjaan.

Gunakan layout yang sederhana, jelas, dan memiliki fokus visual pada search bar serta CTA.

### 8.2 Job Listing

Tujuan: membantu pengguna menemukan pekerjaan.

Informasi utama: judul pekerjaan, deskripsi singkat, budget, kategori, deadline jika tersedia, informasi pemilik pekerjaan.

Gunakan card yang mudah dipindai dan filter yang tidak membebani pengguna.

### 8.3 Job Detail

Tujuan: memberikan informasi lengkap sebelum pengguna melamar.

Informasi: judul, deskripsi lengkap, budget, kategori, persyaratan, deadline, informasi pemilik, tombol Lamar.

### 8.4 Application Management

Tujuan: mengelola proses lamaran pekerjaan.

Halaman dapat mencakup:

- Daftar lamaran milik worker.
- Status setiap lamaran.
- Detail lamaran.
- Daftar pelamar untuk owner.
- Detail profil pelamar.
- Tindakan menerima atau menolak lamaran.

Status harus mudah dibedakan secara visual.

### 8.5 Skill Assessment

Tujuan: menampilkan kemampuan dan bukti kompetensi worker.

Informasi: nama skill, tingkat kemampuan jika tersedia, deskripsi, bukti atau portofolio, status verifikasi jika fitur tersebut diterapkan.

Jangan membuat tampilan seperti sistem ujian kompleks jika fitur MVP hanya berupa profil keterampilan.

### 8.6 Contract & Payment

Tujuan: menampilkan proses pengerjaan dan pembayaran.

Informasi: detail kontrak, status pekerjaan, hasil pekerjaan, revisi, ringkasan pembayaran, status pembayaran.

Alur status: Active, Submitted, Revision Requested, Approved, Awaiting Payment, Paid.

Status final mengikuti aturan bisnis yang disepakati tim.

---

## 9. Interaction & Feedback

Setiap interaksi harus memberikan feedback kepada pengguna.

| Interaction | Expected Feedback |
|---|---|
| Button click | Visual feedback |
| Form submission | Loading state |
| Successful action | Success notification |
| Failed action | Error notification |
| Delete action | Confirmation dialog |
| Empty data | Empty state |
| Data loading | Loading indicator |

### Interaction Principles

- Hindari interaksi yang tidak memiliki fungsi.
- Gunakan hover hanya sebagai feedback tambahan.
- Jangan mengandalkan hover untuk informasi penting karena perangkat mobile tidak memiliki hover.
- Gunakan focus state untuk aksesibilitas keyboard.
- Hindari animasi berlebihan.
- Transisi sederhana dapat digunakan jika meningkatkan pengalaman pengguna.

---

## 10. Accessibility

Semua halaman harus memperhatikan:

- Kontras warna yang cukup.
- Label form yang jelas.
- Semantic HTML.
- Navigasi keyboard.
- Focus indicator.
- Alt text untuk gambar informatif.
- Pesan error yang mudah dipahami.
- Ukuran tombol yang nyaman digunakan pada layar sentuh.

Jangan menggunakan warna sebagai satu-satunya penanda status. Sertakan teks status.

---

## 11. Shared Component Architecture

Untuk menjaga konsistensi, komponen yang digunakan bersama sebaiknya ditempatkan pada struktur shared components.

Contoh struktur konseptual:

    resources/
    └── views/
        ├── layouts/
        │   └── app.blade.php
        ├── components/
        │   ├── buttons/
        │   ├── forms/
        │   ├── cards/
        │   ├── badges/
        │   ├── navigation/
        │   ├── modals/
        │   └── feedback/
        └── pages/
            ├── home/
            ├── jobs/
            ├── applications/
            ├── skills/
            └── contracts/

Struktur di atas merupakan referensi konseptual. Penempatan final menyesuaikan pendekatan frontend Laravel yang dipilih tim.

### Shared Component Rules

1. Jangan membuat komponen baru jika komponen serupa sudah tersedia.
2. Jangan mengubah komponen bersama tanpa koordinasi.
3. Komponen harus reusable.
4. Styling harus mengikuti design token.
5. Hindari hardcoded style yang menghasilkan inkonsistensi.
6. Perubahan komponen bersama harus diuji pada halaman yang menggunakannya.

---

## 12. Tailwind CSS Guidelines

Gunakan Tailwind CSS sebagai standar styling.

Contoh:

    <div class="rounded-xl border border-slate-200 bg-white p-6">
        <h2 class="text-xl font-semibold text-[#142C4E]">
            Judul Pekerjaan
        </h2>

        <p class="mt-2 text-sm text-slate-500">
            Deskripsi pekerjaan.
        </p>

        <button class="mt-4 rounded-lg bg-[#3478F6] px-5 py-3 text-white hover:bg-blue-700">
            Lihat Detail
        </button>
    </div>

### Rules

- Gunakan utility classes secara konsisten.
- Hindari inline CSS jika tidak diperlukan.
- Hindari penggunaan warna yang tidak termasuk design system.
- Hindari arbitrary values jika token Tailwind yang sesuai sudah tersedia.
- Jika menggunakan custom colors, definisikan melalui konfigurasi atau mekanisme theme yang sesuai dengan versi Tailwind proyek.
- Jangan mencampur framework CSS lain tanpa persetujuan tim.

---

## 13. Developer Responsibilities

Semua developer wajib:

1. Membaca DESIGN.md sebelum mulai membuat UI.
2. Mengikuti warna, typography, spacing, dan component guidelines.
3. Menggunakan shared components jika tersedia.
4. Menjaga tampilan responsive.
5. Tidak membuat design system pribadi untuk modul masing-masing.
6. Tidak mengubah identitas visual tanpa diskusi tim.
7. Menguji tampilan setelah implementasi.
8. Memastikan halaman tidak mengalami horizontal overflow pada mobile.
9. Memastikan seluruh state halaman memiliki tampilan yang sesuai.

### UI Review Checklist

Sebelum membuat Pull Request, pastikan:

- [ ] Warna sesuai design system.
- [ ] Typography konsisten.
- [ ] Spacing mengikuti 4px grid.
- [ ] Komponen menggunakan pola yang konsisten.
- [ ] Layout responsive.
- [ ] Form memiliki label dan validasi.
- [ ] Loading, error, dan empty state tersedia jika relevan.
- [ ] Tombol memiliki hover, focus, dan disabled state.
- [ ] Tidak ada horizontal overflow.
- [ ] Tidak ada elemen dekoratif yang mengganggu usability.

---

## 14. Design Decisions & Pending Items

Bagian ini memisahkan keputusan desain yang sudah ditetapkan dari keputusan arsitektur yang masih harus disepakati.

### Confirmed Design Decisions

- Light theme sebagai tema utama.
- Deep Navy dan Bright Blue sebagai identitas visual.
- Emerald sebagai aksen keberhasilan.
- Font Inter.
- Spacing menggunakan kelipatan 4px.
- Tailwind CSS.
- Responsive design.
- Modern Professional Marketplace.
- Komponen konsisten untuk semua developer.

### Pending Decisions

Hal berikut belum ditetapkan secara final dan tidak boleh diasumsikan oleh developer:

- Apakah Home setelah login menggunakan landing page yang sama atau dashboard.
- Pendekatan frontend: Blade, Livewire, atau Inertia.
- Struktur final navigasi berdasarkan role dan fitur.
- Struktur folder dan mekanisme shared components sesuai frontend yang dipilih.
- Detail visual halaman chat dan notifikasi.

---

## 15. Final Design Rule

**Consistency over creativity.**

Developer boleh memberikan masukan dan meningkatkan usability, tetapi perubahan visual yang memengaruhi identitas, komponen bersama, atau design system harus didiskusikan terlebih dahulu.

Microjob harus terasa seperti satu produk yang dibangun oleh satu tim, bukan empat modul yang dibuat dengan empat gaya desain berbeda.

Setiap halaman harus memiliki identitas visual yang sama, meskipun dikembangkan oleh anggota tim yang berbeda.

---

End of Design Guidelines — Microjob v1.0
