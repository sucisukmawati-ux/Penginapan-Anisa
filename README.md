# Penginapan Anisa — Sistem Informasi Reservasi Penginapan

Dokumentasi teknis proyek **Penginapan Anisa**, aplikasi web reservasi kamar penginapan berbasis Laravel 13 yang mencakup beranda publik, pencarian ketersediaan kamar, reservasi sesuai durasi, pembayaran online melalui Midtrans, dashboard operasional, laporan pendapatan, pengelolaan kamar/fasilitas/pengguna, serta autentikasi modern (Fortify, 2FA, passkey, dan Google OAuth).

README ini ditulis berdasarkan pembacaan langsung kode sumber pada repositori (`app/`, `routes/`, `database/`, `config/`, `resources/`, `tests/`, `docs/`) dan hanya menjelaskan fitur yang benar-benar ada di kode.

## Daftar Isi

- [A. Identitas Proyek](#a-identitas-proyek)
- [B. Teknologi](#b-teknologi)
- [C. Arsitektur Sistem](#c-arsitektur-sistem)
- [D. Aktor dan Hak Akses](#d-aktor-dan-hak-akses)
- [E. Fitur per Modul](#e-fitur-per-modul)
- [F. Alur Bisnis](#f-alur-bisnis)
- [G. Database](#g-database)
- [H. Routes](#h-routes)
- [I. Aturan Bisnis dan Perhitungan](#i-aturan-bisnis-dan-perhitungan)
- [J. Struktur Folder](#j-struktur-folder)
- [K. Instalasi dan Menjalankan Aplikasi](#k-instalasi-dan-menjalankan-aplikasi)
- [L. Konfigurasi Environment](#l-konfigurasi-environment)
- [M. Keamanan](#m-keamanan)
- [N. Pengujian dan Kualitas Kode](#n-pengujian-dan-kualitas-kode)
- [O. Deployment](#o-deployment)
- [P. Troubleshooting](#p-troubleshooting)
- [Q. Status Pengembangan](#q-status-pengembangan)

---

## A. Identitas Proyek

| Item | Keterangan |
| --- | --- |
| Nama aplikasi | Penginapan Anisa (`APP_NAME="Penginapan Anisa"`) |
| Singkatan resmi | Belum ditemukan di kode maupun dokumentasi; **memerlukan verifikasi** dari pemilik proyek |
| Jenis sistem | Sistem informasi reservasi penginapan berbasis web |
| Framework | Laravel 13 dengan Livewire 4, Flux UI, dan Blade |
| Bahasa antarmuka | Indonesia (`APP_LOCALE=id`, `APP_TIMEZONE=Asia/Jakarta`) |
| Basis data | SQLite secara default (`database/database.sqlite`), dapat diganti MySQL/PostgreSQL melalui `.env` |
| Peran pengguna | `admin`, `staff` (resepsionis), `guest` (tamu) |
| Pembayaran | Midtrans Snap (sandbox/production) + webhook notifikasi |
| Dokumentasi diagram | PlantUML, Graphviz DOT, draw.io, dan Mermaid (lihat `docs/`) |
| Lisensi paket | MIT (starter kit Laravel Livewire) |

### Tujuan Sistem

1. Menyediakan informasi kamar dan tarif secara publik.
2. Memungkinkan tamu mencari ketersediaan kamar berdasarkan tipe, tanggal, durasi, kapasitas, dan jumlah tamu.
3. Memungkinkan tamu terautentikasi membuat reservasi, membayar melalui Midtrans, melihat riwayat, dan membatalkan reservasi.
4. Menyediakan dashboard operasional dan laporan pendapatan bagi staf resepsionis dan admin.
5. Menyediakan pengelolaan master data (kamar, fasilitas, pengguna) bagi admin.
6. Menyediakan pengelolaan akun mandiri (profil, keamanan, tampilan) dan testimoni publik.

### Latar Belakang, Permasalahan, Manfaat, dan Ruang Lingkup

Dokumentasi dan kode menggambarkan kebutuhan untuk menyediakan informasi kamar dan menangani reservasi, pembayaran, serta administrasi penginapan dalam satu aplikasi. Sumber proyek tidak memuat narasi penelitian atau latar belakang institusional yang lebih spesifik; bagian tersebut **memerlukan verifikasi** terhadap proposal atau pemilik proyek.

| Aspek | Keterangan berdasarkan implementasi |
| --- | --- |
| Permasalahan fungsional | Ketersediaan kamar, jadwal reservasi, status pembayaran, dan data operasional perlu dikelola dan ditampilkan secara terpusat. Ini adalah cakupan masalah yang ditangani fitur, bukan klaim hasil observasi proses manual. |
| Manfaat | Tamu dapat melihat kamar dan tarif, membuat/mengelola reservasi, dan memeriksa status pembayaran. Staf/admin dapat mengelola reservasi, melihat ringkasan operasional, dan mengunduh laporan pendapatan; admin juga mengelola kamar, fasilitas, dan akun. |
| Ruang lingkup | Situs publik, akun dan autentikasi, pencarian kamar, reservasi berbasis jadwal, pembayaran Midtrans, testimoni, dashboard, laporan, dan administrasi master data. WhatsApp masih berupa stub. |
| Di luar cakupan implementasi | Alur panen/petani, combine harvester, penugasan operator, pembagian hasil panen, dan modul perhotelan lain yang tidak ditemukan pada route/model saat ini. |

### Inventaris Kamar (Seeder)

`DatabaseSeeder` membuat **28 kamar** dengan rincian:

| Tipe | Jumlah | Nama | Lantai |
| --- | --- | --- | --- |
| AC (`ac`) | 6 | Kamar AC 01–06 | Bawah untuk nomor 01–04, atas untuk 05–06 |
| Kipas angin (`fan`) | 22 | Kamar Kipas Angin 01–22 | Bawah untuk nomor 01–04, atas untuk 05–22 |
| **Total** | **28** | — | 8 kamar lantai bawah, 20 kamar lantai atas |

- Slug kamar: `kamar-01` sampai `kamar-28`.
- Kapasitas seluruh kamar: 2 orang, status awal `available`.
- `price_per_night` diisi tarif menginap (`overnight`) sesuai tipe kamar.
- Setiap kamar disinkronkan ke satu fasilitas: `AC` (ikon `wind`) atau `Kipas angin` (ikon `fan`).

### Akun Demo (Seeder)

| Email | Role | Nama |
| --- | --- | --- |
| `admin@penginapananisa` | `admin` | Admin Penginapan |
| `staff@penginapananisa` | `staff` | Staf Resepsionis |
| `tamu@penginapananisa` | `guest` | Tamu Pengguna |

> Seeder membuat akun demo dengan password awal yang ditetapkan di `database/seeders/DatabaseSeeder.php`; nilai password tidak dicantumkan di dokumentasi. Ganti kredensial atau hapus akun demo sebelum produksi.

---

## B. Teknologi

### Backend

| Komponen | Versi di `composer.json` | Fungsi |
| --- | --- | --- |
| PHP | `^8.3` | Runtime aplikasi |
| Laravel Framework | `^13.17` (lock v13.34.0) | Framework inti |
| Laravel Fortify | `^1.37.2` | Autentikasi, 2FA, passkey, reset password, verifikasi email |
| Laravel Socialite | `^5.31` | Login Google OAuth |
| Laravel Tinker | `^3.0` | REPL Artisan |
| Livewire | `^4.1` | Komponen reaktif halaman pengaturan dan form |
| Livewire Flux | `^2.13.1` | Komponen UI |
| Livewire Blaze | `^1.0` | Kompilasi template Blade |
| Laravel Chisel | `^0.1.0` | Utilitas starter kit |

### Frontend

| Komponen | Versi | Fungsi |
| --- | --- | --- |
| Node.js | 22 (CI) | Build tooling |
| Vite | `^8.0.0` | Bundler aset |
| vite-plus (`vp`) | `0.3.0` | CLI build/dev |
| laravel-vite-plugin | `^3.1` | Integrasi Laravel–Vite |
| Tailwind CSS | `^4.0.7` | Styling utilitas |
| `@tailwindcss/vite` | `^4.1.11` | Plugin Tailwind untuk Vite |
| `@laravel/passkeys` | `^0.2.0` | Skrip WebAuthn/passkey |
| concurrently | `^10.0.3` | Menjalankan proses paralel saat pengembangan |

### Pengujian dan Kualitas Kode

| Komponen | Versi | Fungsi |
| --- | --- | --- |
| PHPUnit | `^12.5.23` | Test suite |
| Larastan | `^3.9` | Analisis statis PHPStan untuk Laravel |
| Laravel Pint | `^1.27` | Formatter kode |
| Mockery | `^1.6` | Mocking pada test |
| FakerPHP | `^1.24` | Data palsu |
| Collision | `^8.9.3` | Output error CLI |
| Pail | `^1.2.5` | Log viewer |
| Sail | `^1.53` | Docker development |
| Pao | `^1.0.6` | Tooling pengujian |

### Layanan Eksternal

| Layanan | Integrasi | Status |
| --- | --- | --- |
| Midtrans Snap | `MidtransService` (HTTP Basic Auth server key, Snap API) | Terintegrasi nyata, butuh `MIDTRANS_SERVER_KEY` |
| Google OAuth | `GoogleAuthController` + Socialite | Terintegrasi nyata, butuh `GOOGLE_CLIENT_ID` dan `GOOGLE_CLIENT_SECRET` |
| WhatsApp API | `WhatsAppService` | **Stub** — hanya mengembalikan status `queued`, belum mengirim HTTP request |

### Konfigurasi Bawaan

| Setting | Nilai default `.env.example` |
| --- | --- |
| `DB_CONNECTION` | `sqlite` |
| `SESSION_DRIVER` | `database` |
| `CACHE_STORE` | `database` |
| `QUEUE_CONNECTION` | `database` |
| `MAIL_MAILER` | `log` |
| `FILESYSTEM_DISK` | `local` (disk `public` untuk gambar kamar) |
| `APP_LOCALE` / `APP_FALLBACK_LOCALE` | `id` / `id` |
| `APP_TIMEZONE` | `Asia/Jakarta` |
| `BCRYPT_ROUNDS` | `12` |

---

## C. Arsitektur Sistem

### Gambaran Umum

Aplikasi menggunakan arsitektur monolitik Laravel dengan pola MVC yang diperkaya service layer:

- **Routing** (`routes/web.php`, `routes/settings.php`, route vendor Fortify/Livewire/Passkeys).
- **Middleware** global `web`, `auth`, `verified`, middleware alias `role` (`EnsureUserHasRole`), `password.confirm`, dan rate limiter.
- **Controller** menangani request, validasi, otorisasi kepemilikan, dan pemanggilan service.
- **Service** memisahkan logika ketersediaan kamar, integrasi Midtrans, agregasi laporan pendapatan, dan stub WhatsApp.
- **Eloquent Model** mengakses 17 tabel aktif.
- **Blade + Livewire + Flux** merender antarmuka; aset dibangun Vite + Tailwind CSS 4.

### Diagram Arsitektur

```mermaid
flowchart TB
    subgraph Klien["Peramban Pengguna"]
        UI["Blade + Livewire + Flux UI"]
        JS["app.js / passkeys.js"]
    end

    subgraph Laravel["Aplikasi Laravel 13 (PHP 8.3)"]
        ROUTE["Routing: web.php, settings.php, Fortify"]
        MW["Middleware: auth, verified, role, throttle, password.confirm"]
        CTRL["Controller: Landing, GuestRoom, Reservation, Payment, Testimonial, GoogleAuth, Admin, RevenueReport"]
        SVC["Service: RoomAvailability, MidtransService, RevenueReportService, WhatsAppService"]
        MODEL["Eloquent Model: User, Room, Facility, Reservation, Payment, Testimonial"]
        VIEW["Blade View dan komponen Livewire"]
    end

    DB[("Basis Data (17 tabel)")]
    MIDTRANS["Midtrans Snap API"]
    GOOGLE["Google OAuth"]
    WHATSAPP["WhatsApp API (stub, belum dipanggil)"]

    UI --> ROUTE
    JS --> ROUTE
    ROUTE --> MW
    MW --> CTRL
    CTRL --> SVC
    CTRL --> MODEL
    CTRL --> VIEW
    VIEW --> UI
    SVC --> MODEL
    MODEL --> DB
    SVC -->|"HTTP Basic Auth"| MIDTRANS
    MIDTRANS -->|"Webhook POST /midtrans/notifications"| ROUTE
    CTRL -->|"Socialite"| GOOGLE
    SVC -.->|"hanya mengembalikan array queued"| WHATSAPP
```

### Lapisan dan Tanggung Jawab

| Lapisan | Lokasi | Tanggung Jawab |
| --- | --- | --- |
| Routing | `routes/web.php`, `routes/settings.php` | Definisi endpoint publik, tamu, staf, admin, dan pengaturan |
| Middleware | `app/Http/Middleware/EnsureUserHasRole.php` | Pemeriksaan role `guest`, `staff`, `admin` |
| Controller publik/tamu | `LandingController`, `GuestRoomController`, `ReservationController`, `PaymentController`, `TestimonialController`, `GoogleAuthController` | Halaman publik, reservasi, pembayaran, testimoni, OAuth |
| Controller admin/staf | `AdminController`, `RevenueReportController`, `Admin\RoomController`, `Admin\FacilityController`, `Admin\UserController`, `Admin\ReservationManagementController` | Dashboard, laporan, master data, status reservasi |
| Service | `RoomAvailability`, `MidtransService`, `RevenueReportService`, `WhatsAppService` | Jadwal & bentrok kamar, Snap & verifikasi webhook, rekap pendapatan, notifikasi WhatsApp |
| Model | `User`, `Room`, `Facility`, `Reservation`, `Payment`, `Testimonial` | Relasi, cast, konstanta tarif/tipe/lantai, helper |
| View | `resources/views/**` | Halaman publik, dashboard, admin, reservasi, auth, settings |
| Livewire | `resources/views/pages/**`, `app/Livewire/Actions/Logout.php` | Form pengaturan profil, keamanan, tampilan |
| Konfigurasi | `config/*.php`, `.env` | Database, layanan pihak ketiga, Fortify, filesystem |
| Dokumentasi | `docs/**`, `database/erd-penginapan-anisa.drawio` | Activity, use case, ERD, class diagram |

### Alur Request Umum

```mermaid
sequenceDiagram
    autonumber
    participant B as Browser
    participant W as Laravel Web
    participant M as Middleware
    participant C as Controller
    participant S as Service
    participant D as Database
    participant X as Layanan Eksternal

    B->>W: HTTP Request
    W->>M: Cocokkan route dan middleware
    alt Tidak lolos auth / verified / role
        M-->>B: Redirect atau 403
    else Lolos
        M->>C: Teruskan request
        C->>C: Validasi dan otorisasi
        opt Butuh logika domain
            C->>S: Panggil service
            S->>D: Query / lock / update
            S-->>C: Hasil
        end
        opt Butuh data langsung
            C->>D: Eloquent query
            D-->>C: Data
        end
        opt Integrasi eksternal
            C->>X: Midtrans / Google
            X-->>C: Respons
        end
        C-->>B: View, redirect, JSON, atau file CSV
    end
```

### Pola Penting

- **Transaksi database dengan row lock**: `ReservationController@store` dan `cancel` serta `PaymentController@checkout` dan `notification` menggunakan `DB::transaction` dan `lockForUpdate()` untuk mencegah race condition kuota/jadwal dan pembayaran.
- **Service-oriented domain**: perhitungan jadwal, bentrok, Midtrans, dan laporan dipisahkan dari controller.
- **Konstanta domain di model**: tarif, tipe kamar, dan lantai disimpan pada `Room::RATES`, `Room::ROOM_TYPES`, `Room::FLOORS`.
- **Validasi di controller**: seluruh input divalidasi dengan `$request->validate()` dan aturan `Rule`.
- **View composer tidak digunakan**; data dikirim eksplisit dari controller ke view.
- **Tidak ada REST API** (`routes/api.php` tidak tersedia); satu-satunya endpoint JSON adalah webhook Midtrans dan `.well-known/passkey-endpoints`.

---

## D. Aktor dan Hak Akses

### Peran (Role)

Peran disimpan pada kolom `users.role` dan di-cast ke enum `App\Enums\UserRole`:

| Role | Nilai | Deskripsi |
| --- | --- | --- |
| Admin | `admin` | Pemilik/pengelola penuh: seluruh kemampuan staf ditambah CRUD kamar, fasilitas, dan pengguna |
| Staf | `staff` | Resepsionis: dashboard, daftar dan detail reservasi, ubah status reservasi, laporan pendapatan |
| Tamu | `guest` | Pengguna terdaftar: mencari kamar, reservasi, membayar, membatalkan, testimoni, pengaturan akun |
| Publik (tanpa login) | — | Beranda, daftar/detail kamar, kirim testimoni, halaman autentikasi, webhook Midtrans |
| Eksternal | — | Midtrans dan Google OAuth |

Sistem **tidak memiliki** peran lain seperti Pengawas, Operator, Pembantu Operator, petani, atau pembagian hasil panen. Yang ada hanya `admin`, `staff`, dan `guest`.

### Aktor, Tanggung Jawab, dan Batasan

| Aktor | Hak Akses | Tanggung Jawab | Batasan |
| --- | --- | --- | --- |
| Publik | Beranda, daftar/detail kamar, mengirim testimoni, registrasi/login, dan memulai OAuth Google | Melihat informasi penginapan dan mendaftar sebagai pengguna | Tidak dapat membuat reservasi sebelum login dan verifikasi email; testimoni publik tidak dimoderasi |
| Tamu (`guest`) | Fitur publik, reservasi dan pembayaran milik sendiri, pembatalan, profil, keamanan, dan tampilan | Mengelola akun dan reservasi sendiri | Tidak dapat membuka dashboard operasional atau route admin; data reservasi dibatasi kepemilikan |
| Staf (`staff`) | Dashboard, seluruh daftar/detail reservasi, perubahan status, laporan pendapatan dan ekspor CSV | Menangani reservasi dan memantau pendapatan | Tidak memiliki CRUD kamar, fasilitas, atau pengguna |
| Admin (`admin`) | Seluruh hak staf serta CRUD kamar, fasilitas, dan pengguna | Mengelola operasi dan master data | Tidak dapat menghapus akunnya sendiri atau pengguna/kamar yang masih memiliki reservasi |
| Layanan eksternal (Midtrans/Google) | Midtrans mengirim webhook pembayaran; Google menangani OAuth | Mengonfirmasi transaksi atau identitas melalui integrasi yang dikonfigurasi | Bukan role aplikasi; akses Midtrans diverifikasi dengan signature dan nominal, OAuth memerlukan klaim email terverifikasi |

### Perilaku Middleware `role`

Alias middleware `role` didaftarkan di `AppServiceProvider` dan mengarah ke `EnsureUserHasRole`:

```php
if ($role === 'guest' && $user->role === UserRole::GUEST) {
    return $next($request);
}

if ($role === 'staff' && ($user->isStaff() || $user->isAdmin())) {
    return $next($request);
}

if ($role === 'admin' && $user->isAdmin()) {
    return $next($request);
}

abort(403, 'Akses ditolak untuk role ini.');
```

Konsekuensinya:

- `role:staff` meloloskan **staff dan admin**.
- `role:admin` hanya meloloskan **admin**.
- `role:guest` hanya meloloskan **guest**.
- Pengguna yang belum login dan mengakses route ber-middleware `role` dialihkan ke route `login`.
- Pengguna yang tidak memenuhi role mendapat HTTP **403**.

### Matriks Hak Akses

| Kemampuan | Publik | Tamu (`guest`) | Staf (`staff`) | Admin (`admin`) |
| --- | :---: | :---: | :---: | :---: |
| Melihat beranda, daftar kamar, detail kamar | Ya | Ya | Ya | Ya |
| Mengirim testimoni | Ya | Ya | Ya | Ya |
| Registrasi, login, lupa/reset password, login Google | Ya | — | — | — |
| Melihat/mengubah profil & tampilan | — | Ya | Ya | Ya |
| Mengelola keamanan akun (password, 2FA, passkey) | — | Ya | Ya | Ya |
| Membuat reservasi | — | Ya | Ya | Ya |
| Melihat daftar reservasi sendiri | — | Ya | Ya | Ya |
| Melihat detail reservasi | — | Milik sendiri | Semua | Semua |
| Membatalkan reservasi | — | Milik sendiri | Semua | Semua |
| Checkout pembayaran Midtrans | — | Milik sendiri | Semua | Semua |
| Melihat dashboard | — | Tidak (dialihkan ke `/kamar`) | Ya | Ya |
| Melihat daftar semua reservasi (`/admin/reservasi`) | — | Tidak | Ya | Ya |
| Mengubah status reservasi | — | Tidak | Ya | Ya |
| Melihat & mengunduh laporan pendapatan | — | Tidak | Ya | Ya |
| CRUD kamar & ubah status kamar | — | Tidak | Tidak | Ya |
| CRUD fasilitas | — | Tidak | Tidak | Ya |
| CRUD pengguna | — | Tidak | Tidak | Ya |

Catatan:

- Route `/dashboard` dan `/admin/dashboard` hanya memakai middleware `auth` dan `verified`, tetapi `AdminController@dashboard` mengalihkan pengguna yang bukan admin/staf ke `rooms.index`.
- Staf dan admin dapat melihat detail reservasi serta melakukan checkout atas reservasi milik tamu melalui pemeriksaan `isAdmin() || isStaff() || user_id === auth()->id()`.
- Pengguna dengan role `guest` yang mengakses `/admin/*` mendapat 403; pengguna belum login dialihkan ke `login`.
- Admin tidak dapat menghapus akunnya sendiri dan tidak dapat menghapus pengguna yang masih memiliki reservasi.
- Kamar yang memiliki riwayat reservasi tidak dapat dihapus (gunakan status `unavailable` atau `maintenance`).
- Tidak ada halaman/route khusus tamu (`role:guest`) yang dipaksakan middleware; pembatasan tamu dilakukan melalui kepemilikan data dan middleware `auth`/`verified`.

---

## E. Fitur per Modul

### E.1 Beranda Publik (`LandingController@index`)

- Route `GET /` (`home`), dapat diakses tanpa login.
- Memuat testimoni terbaru (seluruhnya, urut terbaru); jika tabel `testimonials` belum ada, daftar kosong dikembalikan tanpa error.
- Menghitung jumlah kamar berstatus `available` per tipe (`fan`, `ac`) untuk ditampilkan pada pilihan kamar.
- Menyiapkan dua opsi kamar tetap (`Kamar Kipas Angin` dan `Kamar AC`) berisi label, deskripsi, tarif dari `Room::RATES`, jumlah tersedia, dan gambar.
- Gambar kamar menggunakan gambar pertama yang diunggah untuk tipe tersebut; jika belum ada, memakai gambar statis `kamar1.jpeg` (fan) dan `kamar2.jpeg` (AC).
- Form testimoni dan navigasi ke pencarian kamar tersedia di halaman ini.

### E.2 Pencarian dan Detail Kamar

**Daftar kamar** — `GET /kamar` (`rooms.index`, `GuestRoomController@index`)

- Publik.
- Filter yang divalidasi:

| Parameter | Aturan | Perilaku |
| --- | --- | --- |
| `room_type` | nullable, in: `fan`, `ac` | Memfilter tipe kamar |
| `duration_type` | nullable, in: `three_hours`, `half_day`, `overnight` | Durasi yang dipakai saat mencari ketersediaan; default `three_hours` |
| `start_at` | nullable, date, after_or_equal:now | Bila diisi, sistem menghitung jendela waktu dan menyaring kamar yang bentrok |
| `nights` | nullable, integer, 1–30 | Jumlah malam untuk `overnight` |
| `guest_count` | nullable, integer, 1–10 | Filter `capacity >= guest_count` |
| `room_count` | nullable, integer, 1–10 | Divalidasi tetapi **belum digunakan** dalam logika ketersediaan |

- Hanya kamar berstatus `available` yang ditampilkan, diurutkan berdasarkan `price_per_night` menaik.
- Jika `start_at` diisi, `RoomAvailability::availableRooms()` dipanggil untuk menyaring kamar yang tidak memiliki reservasi bentrok (status `cancelled` dan `checked_out` diabaikan).
- View menampilkan pesan kosong bila tidak ada kamar yang cocok.

**Detail kamar** — `GET /kamar/{room:slug}` (`rooms.show`, `GuestRoomController@show`)

- Publik; route model binding menggunakan kolom `slug`.
- Memuat fasilitas kamar dan jadwal kamar yang sudah terpesan (`reservedWindows`) untuk reservasi yang masih berlaku dan berakhir setelah waktu sekarang.
- Jadwal terpakai ditampilkan; form reservasi berada di halaman detail kamar.
- `GET /reservasi/create/{room}` hanya mengalihkan kembali ke halaman detail kamar (`reservations.create`).

### E.3 Reservasi Tamu

**Daftar reservasi saya** — `GET /reservasi` (`reservations.index`)

- Middleware `auth`, `verified`.
- Menampilkan reservasi milik pengguna login (terbaru lebih dulu) beserta kamar.

**Detail reservasi** — `GET /reservasi/{reservation}` (`reservations.show`)

- Middleware `auth`, `verified`.
- Hanya pemilik, staf, atau admin yang boleh melihat; selain itu 403 dengan pesan "Anda tidak memiliki akses ke reservasi ini."
- Memuat kamar + fasilitas, pengguna, dan pembayaran terbaru.

**Membuat reservasi** — `POST /reservasi` (`reservations.store`)

- Middleware `auth`, `verified`.
- Validasi:

| Field | Aturan |
| --- | --- |
| `room_id` | required, exists:rooms,id |
| `guest_name` | nullable, string, maks 100 |
| `guest_phone` | nullable, string, maks 30 |
| `duration_type` | required, in: `three_hours`, `half_day`, `overnight` |
| `start_at` | required, date, after_or_equal:now |
| `nights` | required_if `duration_type=overnight`, nullable, integer, 1–30 |
| `notes` | nullable, string, maks 500 |

- Nama dan telepon tamu memakai input bila diisi, lalu fallback ke profil pengguna; bila kosong memakai `'Tamu'` dan `'628123456789'`.
- `nights` dipaksa 1 untuk durasi selain `overnight`.
- Menghitung jendela waktu dengan `RoomAvailability::bookingWindow()`; jika waktu mulai hasil perhitungan sudah lewat, validasi gagal pada `start_at`.
- Dalam transaksi database:
  1. Mengunci baris kamar (`lockForUpdate`) dan memastikan status kamar `available`.
  2. Memeriksa bentrok jadwal dengan `hasConflict()`.
  3. Menghitung `total_amount = rateFor(duration_type) × (overnight ? nights : 1)`.
  4. Menyimpan reservasi dengan status `confirmed`, `payment_status = pending`, `check_in`/`check_out` dari tanggal jendela, `nights`, `duration_type`, `start_at`, `end_at`, `total_amount`, catatan.
  5. Membuat pembayaran awal berstatus `pending` dengan nominal sama.
- Memanggil `WhatsAppService::send()` (stub) dengan pesan konfirmasi otomatis.
- Mengalihkan ke halaman detail reservasi dengan pesan sukses: "Reservasi otomatis disetujui karena jadwal tersedia. Silakan lanjutkan proses pembayaran."
- Pesan galat penting: kamar tidak tersedia, jadwal bentrok, waktu mulai lewat.

**Membatalkan reservasi** — `POST /reservasi/{reservation}/cancel` (`reservations.cancel`)

- Middleware `auth`, `verified`; hanya pemilik, staf, atau admin.
- Dalam transaksi dengan row lock kamar dan reservasi:
  - `reservations.status = cancelled`
  - `reservations.payment_status = cancelled`
  - `payments.status = cancelled` untuk pembayaran terbaru (relasi `payment()` → `latestOfMany()`)
- Mengalihkan kembali dengan pesan "Reservasi berhasil dibatalkan."

**Catatan:** reservasi dibuat langsung `confirmed` tanpa alur persetujuan manual; status `pending` hanya muncul bila diubah manual oleh staf/admin atau dari data lama.

### E.4 Pembayaran Midtrans

**Checkout** — `POST /reservasi/{reservation}/checkout` (`reservations.checkout`, `PaymentController@checkout`)

- Middleware `auth`, `verified`; hanya pemilik, staf, atau admin.
- Menolak dengan HTTP **409** bila reservasi `cancelled` ("Reservasi yang dibatalkan tidak dapat dibayar.") atau `payment_status = paid` ("Reservasi ini sudah dibayar.").
- Bila `MIDTRANS_SERVER_KEY` kosong, kembali ke detail reservasi dengan pesan error bahwa pembayaran online belum dikonfigurasi.
- Bila pembayaran terbaru berstatus `pending` dan memiliki `midtrans_response.redirect_url`, pengguna langsung diarahkan ulang ke URL tersebut (tidak membuat transaksi baru).
- Jika tidak, membuat order ID `INV-{reservation_id}-{10 karakter acak huruf besar}` dan memanggil `MidtransService::createTransaction()` dengan:
  - `order_id`, `amount` (dibulatkan ke integer),
  - `item_details` satu item `room-{room_id}` berisi harga total dan nama `"Reservasi {nama kamar}"` (maks 50 karakter),
  - `customer_details` nama tamu (maks 50 karakter) dan email pengguna,
  - `callbacks.finish` ke route `reservations.show`.
- Kegagalan koneksi/request dicatat ke log (`Midtrans checkout request failed.`) dan pengguna dikembalikan ke detail reservasi dengan pesan agar mencoba lagi.
- Dalam transaksi database, `reservations.midtrans_order_id` diperbarui dan pembayaran disimpan/diperbarui: `order_id`, `amount`, `status = pending`, `midtrans_response` berisi respons Snap (termasuk `redirect_url` dan token), lalu pengguna diarahkan ke halaman Midtrans.

**Webhook notifikasi** — `POST /midtrans/notifications` (`midtrans.notifications`)

- Dikecualikan dari CSRF di `bootstrap/app.php`.
- Field wajib: `order_id`, `status_code`, `gross_amount`, `signature_key`, `transaction_status`; opsional: `transaction_id`, `payment_type`, `fraud_status`.
- Signature diverifikasi dengan SHA-512 dari `order_id . status_code . gross_amount . server_key` menggunakan `hash_equals`. Tidak valid → 403.
- Pembayaran dicari berdasarkan `order_id` (404 bila tidak ada).
- Nominal notifikasi dibulatkan dan harus sama dengan `payments.amount`; tidak sama → 403.
- Pemetaan status:

| `transaction_status` | Syarat | Status internal |
| --- | --- | --- |
| `settlement` | — | `paid` |
| `capture` | `fraud_status = accept` | `paid` |
| `capture` | selain `accept` | `pending` |
| `pending` | — | `pending` |
| `cancel` | — | `cancelled` |
| `expire` | — | `expired` |
| `deny` | — | `failed` |
| `refund`, `partial_refund` | — | `refunded` |
| lainnya | — | `pending` |

- Dalam transaksi dengan row lock pembayaran dan reservasi:
  - Notifikasi mentah disimpan di `midtrans_response.notification`.
  - `transaction_id` dan `payment_type` diperbarui bila dikirim.
  - Pembayaran yang sudah `paid` atau `refunded` tidak diturunkan statusnya kecuali status baru `refunded`.
  - `reservations.payment_status` diperbarui bila `midtrans_order_id` reservasi sama dengan order pembayaran atau status efektif `paid`/`refunded`; nilai `paid`/`refunded` pada reservasi tidak ditimpa selain oleh `refunded`.
- Selalu membalas JSON `{"message":"Notifikasi pembayaran diterima."}` setelah lolos verifikasi.

### E.5 Testimoni

- `POST /testimoni` (`testimonials.store`, `TestimonialController@store`), publik, throttle **5 request/menit**.
- Bila tabel `testimonials` belum ada, dikembalikan error pada field `content`.
- Validasi: `name` required string maks 100; `content` required string 10–1000; `rating` required integer 1–5.
- Pesan validasi berbahasa Indonesia.
- Menyimpan testimoni lalu mengalihkan ke `/#testimoni` dengan pesan sukses berisi rating bintang.
- Tidak ada moderasi, edit, hapus, atau halaman admin testimoni; beranda menampilkan testimoni terbaru secara langsung.

### E.6 Autentikasi, Akun, dan Pengaturan

Fitur autentikasi disediakan Laravel Fortify dengan view kustom di `resources/views/pages/auth/`:

| Fitur | Endpoint utama | Keterangan |
| --- | --- | --- |
| Registrasi | `GET/POST /register` | `CreateNewUser` membuat pengguna dengan role `guest`; nama, email, telepon opsional, password |
| Login | `GET/POST /login` | Rate limit 5/menit per kombinasi email+IP |
| Logout | `POST /logout` | Invalidasi sesi dan regenerasi token; redirect ke `/` |
| Verifikasi email | `GET /email/verify`, `POST /email/verification-notification`, `GET /email/verify/{id}/{hash}` | `User` mengimplementasikan `MustVerifyEmail` |
| Lupa password | `GET/POST /forgot-password` | Tautan reset melalui mail (default `MAIL_MAILER=log`) |
| Reset password | `GET /reset-password/{token}`, `POST /reset-password` | `ResetUserPassword` |
| Konfirmasi password | `GET/POST /user/confirm-password` | Untuk area yang memakai middleware `password.confirm` |
| 2FA | `GET/POST /two-factor-challenge`, endpoint `/user/two-factor-*` | Konfirmasi 2FA wajib (`confirm => true`, `confirmPassword => true`); rate limit 5/menit |
| Passkey | `/passkeys/login*`, `/passkeys/confirm*`, `/user/passkeys*` | Fitur WebAuthn; rate limit 10/menit untuk operasi passkey |
| Login Google | `GET /auth/google`, `GET /auth/google/callback` | Socialite; pengguna baru dibuat sebagai `guest` |
| Pengaturan profil | `GET /settings/profile` (`profile.edit`) | Livewire; nama, email, hapus akun |
| Pengaturan tampilan | `GET /settings/appearance` (`appearance.edit`) | Livewire; tema terang/gelap/sistem |
| Pengaturan keamanan | `GET /settings/security` (`security.edit`) | Livewire; wajib `password.confirm`; password, 2FA, passkey |
| Passkey well-known | `GET /.well-known/passkey-endpoints` (`well-known.passkeys`) | Mengembalikan JSON `enroll` dan `manage` ke route `security.edit` |

Detail login Google (`GoogleAuthController`):

- `redirect()` memeriksa `GOOGLE_CLIENT_ID` dan `GOOGLE_CLIENT_SECRET`; bila kosong kembali ke login dengan error "Login Google belum dikonfigurasi."
- `callback()` menangani `InvalidStateException` dengan pesan sesi kedaluwarsa.
- Email dinormalisasi lowercase dan harus valid, ID Google terisi, serta klaim `email_verified`/`verified_email` bernilai `true`; jika tidak, kembali ke login dengan error.
- Pengguna dicari dengan `LOWER(email) = ?`; pengguna lama yang belum terverifikasi akan ditandai terverifikasi. Pengguna baru dibuat dengan nama Google (atau bagian lokal email), password acak 64 karakter, role `guest`, dan email terverifikasi.
- Jika 2FA aktif dan sudah dikonfirmasi, sesi `login.id` disimpan dan pengguna diarahkan ke `two-factor.login`; selain itu login langsung dan diarahkan ke `dashboard` (atau URL intended).

Pengaturan akun:

- Seluruh halaman `/settings/*` membutuhkan login; `settings/appearance` membutuhkan email terverifikasi; `settings/security` membutuhkan `password.confirm`.
- Form pengaturan menggunakan komponen Livewire + Flux; password baru mengikuti aturan default aplikasi (di produksi minimal 12 karakter, campuran huruf besar/kecil, angka, simbol, dan tidak bocor).

### E.7 Dashboard

- Route `GET /dashboard` (`dashboard`) dan `GET /admin/dashboard` (`admin.dashboard`), middleware `auth`, `verified`.
- Bila pengguna bukan admin/staf, dialihkan ke `rooms.index`.
- Metrik yang dihitung `AdminController@dashboard`:

| Metrik | Perhitungan |
| --- | --- |
| Total kamar | `COUNT(*)` seluruh `rooms` |
| Kamar tersedia | `COUNT` kamar dengan `status = available` |
| Okupansi | `round((total - tersedia) / total × 100)` di view; 0 bila total 0 |
| Ketersediaan per tipe | Group `room_type`: total dan jumlah `available` |
| Ketersediaan per lantai & tipe | Group `floor`, `room_type`: total dan jumlah `available` |
| Pendapatan bulan ini | `SUM(payments.amount)` dengan `status = paid` dan `updated_at` pada bulan berjalan |
| Reservasi lunas bulan ini | `COUNT(DISTINCT reservation_id)` dari filter pembayaran yang sama |
| Check-in hari ini | Reservasi `status != cancelled` dengan `DATE(start_at) = hari ini` atau (`start_at` null dan `DATE(check_in) = hari ini`) |
| Reservasi menunggu | `COUNT` reservasi berstatus `pending` |
| Reservasi bulan ini | `COUNT` reservasi dengan `created_at` pada bulan berjalan |
| Reservasi terbaru | 5 reservasi terakhir beserta kamar dan pengguna |

### E.8 Manajemen Reservasi (Staf & Admin)

- `GET /admin/reservasi` (`admin.reservations`, `AdminController@reservations`), middleware `auth`, `verified`, `role:staff`.
- Menampilkan seluruh reservasi terbaru, paginasi 10 per halaman, memuat pengguna, kamar, dan pembayaran.
- `PATCH /admin/reservasi/{reservation}/status` (`admin.reservations.update-status`, `Admin\ReservationManagementController@updateStatus`), middleware `role:staff`.
- Status yang diizinkan: `pending`, `confirmed`, `checked_in`, `checked_out`, `cancelled`.
- Dalam transaksi, kamar dan reservasi dikunci. Untuk status selain `cancelled` dan `checked_out`, sistem menghitung jendela reservasi (`start_at`/`end_at`, fallback `check_in` 14:00–`check_out` 12:00) dan memeriksa bentrok dengan reservasi lain (mengecualikan reservasi yang sedang diubah). Bentrok → galat validasi pada `status`: "Status tidak dapat diaktifkan karena jadwal kamar bertabrakan dengan reservasi lain."
- Redirect ke `admin.reservations` dengan pesan "Status reservasi berhasil diperbarui."
- Detail reservasi untuk staf/admin menggunakan halaman yang sama: `/reservasi/{reservation}`.

### E.9 Laporan Pendapatan

- `GET /admin/laporan-pendapatan` (`admin.revenue.index`, `RevenueReportController@index`), middleware `role:staff`.
- Filter: `from_date` dan `to_date` format `Y-m-d`, `group_by` `day` atau `month`; default `from_date` = awal bulan berjalan, `to_date` = hari ini, `group_by` = `day`.
- Bila `from_date > to_date`, validasi gagal pada `to_date` dengan pesan "Tanggal akhir harus sama dengan atau sesudah tanggal awal."
- `GET /admin/laporan-pendapatan/unduh` (`admin.revenue.export`) mengunduh CSV; `from_date`, `to_date`, dan `group_by` wajib, `to_date` harus setelah atau sama dengan `from_date`.
- Sumber data: `payment` berstatus `paid` dengan `updated_at` antara awal hari `from_date` dan akhir hari `to_date`; dikelompokkan per `Y-m-d` (harian) atau `Y-m` (bulanan), diurutkan berdasarkan periode.
- Total halaman: jumlah seluruh `total` dan `payment_count`.
- Format CSV: UTF-8 dengan BOM, pemisah `;`, header `Periode;Jumlah pembayaran lunas;Pendapatan (Rp)`, nominal dengan 2 desimal dan koma desimal (contoh `350000,00`), `Content-Type: text/csv; charset=UTF-8`.
- Nama file: `laporan-pendapatan-harian-{from}-sampai-{to}.csv` atau `laporan-pendapatan-bulanan-{from}-sampai-{to}.csv`.

### E.10 Manajemen Kamar (Admin)

- Resource `/admin/kamar` (`admin.rooms.*`, tanpa `show`), middleware `role:admin`.
- **Daftar** (`index`): filter `q` (nama/slug, maks 100), `type` (`fan`/`ac`), `status` (`available`/`unavailable`/`maintenance`), `featured` (`0`/`1`), `sort` (`latest`, `name`, `price_asc`, `price_desc`, `reservations`); paginasi 12 dengan query string; statistik total, tersedia, tidak tersedia, maintenance, unggulan.
- **Ubah status cepat** (`PATCH admin/kamar/{room}/status`, `admin.rooms.update-status`): `status` in `available`, `unavailable`, `maintenance`.
- **Tambah/edit** (`create`, `store`, `edit`, `update`): validasi:

| Field | Aturan |
| --- | --- |
| `name` | required, string, maks 255 |
| `slug` | required, string, maks 255, `alpha_dash`, unik (mengabaikan kamar saat update) |
| `description` | required, string, maks 5000 |
| `room_type` | required, in `fan`, `ac` |
| `capacity` | required, integer, 1–255 |
| `floor` | nullable, in `bawah`, `atas` |
| `status` | required, in `available`, `unavailable`, `maintenance` |
| `image` | nullable, image, mimes jpg/jpeg/png/webp, maks 5120 KB |
| `is_featured` | sometimes, boolean |
| `facility_ids` | sometimes, array |
| `facility_ids.*` | integer, distinct, exists:facilities,id |

- `price_per_night` **tidak diinput**; selalu diturunkan dari `Room::RATES[room_type]['overnight']` (fan 250.000, AC 350.000).
- Gambar disimpan ke disk `public` pada folder `rooms/`; gambar lama dihapus hanya jika path berawalan `rooms/`. URL eksternal dan path `images/...` tidak dihapus.
- `facility_ids` diteruskan ke `sync()` pada relasi `belongsToMany`; namun form kamar saat ini **tidak menampilkan input `facility_ids[]`** (lihat test `RoomCrudTest` yang memastikan input tersebut tidak dirender).
- **Hapus** (`destroy`): ditolak bila kamar memiliki reservasi, dengan galat pada field `room`: "Kamar memiliki riwayat reservasi sehingga tidak dapat dihapus. Ubah statusnya menjadi tidak tersedia." Jika tidak ada reservasi, kamar dan gambar tersimpannya dihapus.

### E.11 Manajemen Fasilitas (Admin)

- Resource `/admin/fasilitas` (`admin.facilities.*`, tanpa `show`), middleware `role:admin`.
- **Daftar**: paginasi 20, urut nama, dengan jumlah kamar (`withCount('rooms')`), statistik total, terpakai, tidak terpakai.
- **Validasi**: `name` required string maks 255 unik (mengabaikan fasilitas saat update), `icon` nullable string maks 100, `description` nullable string maks 1000.
- **Hapus**: `FacilityController@destroy` langsung menghapus fasilitas; baris pivot `facility_room` ikut terhapus karena foreign key `cascadeOnDelete`. Tidak ada penolakan penghapusan fasilitas yang masih dipakai kamar (test `FacilityCrudTest` justru memverifikasi pivot ikut terhapus).

### E.12 Manajemen Pengguna (Admin)

- Resource `/admin/pengguna` (`admin.users.*`, tanpa `show`), middleware `role:admin`.
- **Daftar**: pencarian `q` pada nama/email/telepon dan filter `role`; paginasi 20 dengan query string; statistik total, guest, staff, admin; jumlah reservasi per pengguna.
- **Tambah** (`store`): `name` required maks 255; `email` required email maks 255 unik; `phone` nullable maks 30; `role` in `admin`/`staff`/`guest`; `password` required confirmed minimal 8 karakter. Password di-hash, `email_verified_at` diisi otomatis.
- **Edit/update**: aturan sama dengan email unik mengabaikan pengguna; password nullable confirmed; bila kosong tidak diubah; `password_confirmation` dibuang sebelum update.
- **Hapus**: ditolak bila menghapus akun sendiri ("Akun yang sedang digunakan tidak dapat dihapus.") atau pengguna yang masih memiliki reservasi ("Pengguna memiliki riwayat reservasi sehingga tidak dapat dihapus.").

### E.13 Notifikasi WhatsApp

- `app/Services/WhatsAppService.php` hanya stub.
- `send(array $payload)` mengembalikan array `recipient`, `message`, `status => queued`, `provider => whatsapp-api`, `sent_at` tanpa melakukan HTTP request.
- Dipanggil dari `ReservationController@store` setelah reservasi tersimpan.
- Tabel `whatsapp_logs` tersedia di database, tetapi tidak ada model maupun kode aplikasi yang menulis/membacanya.

---

## F. Alur Bisnis

Diagram pada bagian ini merangkum alur utama yang benar-benar diimplementasikan di kode. Diagram activity PlantUML lengkap (45 diagram per halaman/proses) tersedia di `docs/activity-diagram/`.

### F.1 Alur Utama End-to-End

```mermaid
flowchart TD
    A["Beranda publik (GET /)"] --> B["Cari kamar (GET /kamar)"]
    B --> C["Detail kamar (GET /kamar/{slug})"]
    C --> D{"Sudah login dan email terverifikasi?"}
    D -- "belum" --> E["Login / registrasi / Google / verifikasi email"]
    E --> D
    D -- "sudah" --> F["Isi form reservasi"]
    F --> G{"Validasi, status kamar, dan cek bentrok lolos?"}
    G -- "tidak" --> H["Tampilkan galat validasi"] --> F
    G -- "ya" --> I["Reservasi confirmed + payment pending + WhatsApp stub queued"]
    I --> J["Checkout Midtrans"]
    J --> K{"MIDTRANS_SERVER_KEY terisi?"}
    K -- "tidak" --> L["Pesan pembayaran belum dikonfigurasi"]
    K -- "ya" --> M["Buat transaksi Snap / pakai redirect_url pending"]
    M --> N["Tamu diarahkan ke halaman Midtrans"]
    N --> O["Midtrans mengirim webhook POST /midtrans/notifications"]
    O --> P{"Signature SHA-512 dan nominal valid?"}
    P -- "tidak" --> Q["HTTP 403"]
    P -- "ya" --> R["Update status pembayaran dan reservasi"]
    R --> S{"Status pembayaran?"}
    S -- "paid" --> T["Lunas"]
    S -- "lain" --> U["pending / cancelled / expired / failed / refunded"]
    T --> V["Dashboard staf/admin, ubah status reservasi, laporan pendapatan"]
```

### F.2 Alur Aktivitas Tamu

```mermaid
flowchart TD
    T1["Buka beranda atau daftar kamar"] --> T2["Isi filter tipe, tanggal, durasi, kapasitas"]
    T2 --> T3{"Kamar tersedia?"}
    T3 -- "tidak" --> T4["Tampilkan hasil kosong"] --> T2
    T3 -- "ya" --> T5["Pilih kamar dan lihat detail"]
    T5 --> T6{"Login dan email terverifikasi?"}
    T6 -- "belum" --> T7["Login, daftar, login Google, atau verifikasi email"] --> T6
    T6 -- "ya" --> T8["Isi form reservasi"]
    T8 --> T9{"Validasi dan cek bentrok lolos?"}
    T9 -- "tidak" --> T10["Tampilkan galat"] --> T8
    T9 -- "ya" --> T11["Reservasi confirmed dan pembayaran pending"]
    T11 --> T12["Klik bayar untuk checkout Midtrans"]
    T12 --> T13["Bayar di halaman Midtrans"]
    T13 --> T14["Webhook memperbarui status pembayaran"]
    T14 --> T15["Lihat riwayat dan detail reservasi"]
    T15 --> T16{"Batalkan reservasi?"}
    T16 -- "ya" --> T17["Reservasi dan pembayaran menjadi cancelled"]
    T16 -- "tidak" --> T18["Selesai"]
```

### F.3 Alur Aktivitas Staf

```mermaid
flowchart TD
    S1["Login"] --> S2{"Role staff atau admin?"}
    S2 -- "tidak" --> S3["Mendapat 403 / dialihkan ke kamar"]
    S2 -- "ya" --> S4["Dashboard operasional"]
    S4 --> S5["Daftar seluruh reservasi"]
    S5 --> S6["Buka detail reservasi"]
    S6 --> S7["Pilih status baru"]
    S7 --> S8{"Status cancelled atau checked_out?"}
    S8 -- "tidak" --> S9{"Cek bentrok jadwal"}
    S8 -- "ya" --> S10["Update status reservasi"]
    S9 -- "bentrok" --> S11["Tolak dengan galat"] --> S7
    S9 -- "aman" --> S10
    S4 --> S12["Laporan pendapatan"]
    S12 --> S13["Filter tanggal dan group_by"]
    S13 --> S14["Lihat agregat laporan"]
    S13 --> S15["Unduh CSV"]
```

### F.4 Alur Aktivitas Admin

```mermaid
flowchart TD
    A1["Login admin"] --> A2["Dashboard"]
    A2 --> A3["Kelola kamar"]
    A2 --> A4["Kelola fasilitas"]
    A2 --> A5["Kelola pengguna"]
    A2 --> A6["Kelola reservasi dan laporan seperti staf"]
    A3 --> A3a["Tambah/edit kamar"]
    A3 --> A3b["Ubah status kamar"]
    A3 --> A3c["Hapus kamar"]
    A3a --> A3a1["Validasi data, simpan gambar, tarif menginap otomatis"]
    A3c --> A3d{"Kamar punya reservasi?"}
    A3d -- "ya" --> A3e["Tolak hapus"]
    A3d -- "tidak" --> A3f["Hapus kamar dan gambar tersimpan"]
    A4 --> A4a["Tambah/edit fasilitas"]
    A4 --> A4b["Hapus fasilitas beserta baris pivot"]
    A5 --> A5a["Tambah/edit pengguna"]
    A5 --> A5b["Hapus pengguna"]
    A5b --> A5c{"Akun sendiri atau punya reservasi?"}
    A5c -- "ya" --> A5d["Tolak hapus"]
    A5c -- "tidak" --> A5e["Hapus pengguna"]
    A2 --> A7["Pengaturan akun pribadi"]
```

### F.5 Sequence Reservasi, Pembayaran, dan Webhook

```mermaid
sequenceDiagram
    autonumber
    actor T as Tamu
    participant W as Aplikasi Laravel
    participant D as Database
    participant M as Midtrans Snap
    participant X as WhatsAppService

    T->>W: POST /reservasi
    W->>W: Validasi input, hitung bookingWindow
    W->>D: BEGIN + lock kamar
    D-->>W: Baris kamar
    W->>D: Query reservasi bentrok
    D-->>W: Hasil cek bentrok
    alt Kamar tidak tersedia atau bentrok
        W-->>T: Redirect dengan galat validasi
    else Tersedia
        W->>D: Insert reservation confirmed, payment pending
        W->>X: send pesan (stub queued)
        W-->>T: Redirect /reservasi/{id} dengan sukses
    end

    T->>W: POST /reservasi/{id}/checkout
    W->>W: Cek kepemilikan, status, dan server key
    alt Belum ada redirect_url pending
        W->>M: POST Snap create transaction
        M-->>W: token + redirect_url
        W->>D: Simpan order_id, amount, pending, midtrans_response
        W-->>T: Redirect ke redirect_url Midtrans
    else Sudah ada redirect_url pending
        W-->>T: Redirect ke redirect_url lama
    end

    T->>M: Menyelesaikan pembayaran di halaman Midtrans
    M->>W: POST /midtrans/notifications
    W->>W: Verifikasi SHA-512 dan kecocokan nominal
    W->>D: Lock payment + reservation, update status
    W-->>M: JSON 200 notifikasi diterima
```

### F.6 State Machine Status Reservasi

Status reservasi valid: `pending`, `confirmed`, `checked_in`, `checked_out`, `cancelled`.

```mermaid
stateDiagram-v2
    [*] --> pending
    pending --> confirmed: konfirmasi
    confirmed --> checked_in: check-in
    checked_in --> checked_out: check-out
    pending --> cancelled: pembatalan
    confirmed --> cancelled: pembatalan
    checked_in --> cancelled: pembatalan
    checked_out --> confirmed: perubahan manual dengan cek bentrok
    cancelled --> confirmed: perubahan manual dengan cek bentrok
```

Catatan: aplikasi tidak memberlakukan matriks transisi yang ketat. Staf/admin dapat mengatur status mana pun dari lima nilai yang diizinkan melalui `PATCH /admin/reservasi/{reservation}/status`; satu-satunya pengaman adalah cek bentrok jadwal untuk status selain `cancelled` dan `checked_out`. Reservasi yang dibuat tamu langsung berstatus `confirmed`.

### F.7 State Machine Status Pembayaran

Status pembayaran valid di aplikasi: `pending`, `paid`, `cancelled`, `expired`, `failed`, `refunded`.

```mermaid
stateDiagram-v2
    [*] --> pending: reservasi dibuat
    pending --> paid: settlement atau capture accept
    pending --> cancelled: cancel atau pembatalan reservasi
    pending --> expired: expire
    pending --> failed: deny
    pending --> pending: capture selain accept / status tak dikenal
    paid --> refunded: refund atau partial_refund
    refunded --> refunded: notifikasi lanjutan
    pending --> refunded: refund atau partial_refund
```

Catatan: notifikasi webhook untuk pembayaran yang sudah `paid` tidak menurunkan statusnya kecuali menjadi `refunded`. `reservations.payment_status` mengikuti status efektif pembayaran; pembatalan oleh pengguna menandai reservasi dan pembayaran `cancelled` tanpa memanggil Midtrans.

---

## G. Database

### Ringkasan

| Item | Jumlah / Keterangan |
| --- | --- |
| Total tabel aktif | **17** |
| Tabel domain aplikasi | 9 |
| Tabel infrastruktur Laravel | 8 |
| Total kolom | 128 |
| Relasi foreign key fisik | 9 |
| Tabel pivot | 1 (`facility_room`, PK komposit) |
| File migration | 20 (termasuk pembuatan lalu penghapusan `billing_customers`) |
| Soft delete | Tidak ada |
| Database default | SQLite (`database/database.sqlite`) |
| Dokumen ERD notasi Chen lengkap | `docs/erd/README.md` dan `docs/erd/erd-lengkap.*` |
| Diagram draw.io | `database/erd-penginapan-anisa.drawio` |

**Tabel domain (9):** `users`, `rooms`, `facilities`, `facility_room`, `reservations`, `payments`, `whatsapp_logs`, `testimonials`, `passkeys`.

**Tabel infrastruktur (8):** `password_reset_tokens`, `sessions`, `cache`, `cache_locks`, `jobs`, `job_batches`, `failed_jobs`, `migrations`.

Tabel `billing_customers` pernah dibuat (`2026_10_29_000001_create_billing_customers_table.php`) lalu dihapus (`2026_12_01_000001_drop_billing_customers_table.php`) dan tidak ada di database aktif.

### ERD Domain Aplikasi (Mermaid)

```mermaid
erDiagram
    USERS {
        int id PK
        string name
        string email UK
        datetime email_verified_at
        string password
        string remember_token
        string role
        string phone
        text two_factor_secret
        text two_factor_recovery_codes
        datetime two_factor_confirmed_at
        datetime created_at
        datetime updated_at
    }

    ROOMS {
        int id PK
        string name
        string slug UK
        text description
        decimal price_per_night
        int capacity
        string floor
        string status
        string image_url
        boolean is_featured
        string room_type
        datetime created_at
        datetime updated_at
    }

    FACILITIES {
        int id PK
        string name UK
        string icon
        text description
        datetime created_at
        datetime updated_at
    }

    FACILITY_ROOM {
        int facility_id PK
        int room_id PK
    }

    RESERVATIONS {
        int id PK
        int user_id FK
        int room_id FK
        string guest_name
        string guest_phone
        date check_in
        date check_out
        int nights
        string duration_type
        datetime start_at
        datetime end_at
        decimal total_amount
        string status
        string payment_status
        string midtrans_order_id UK
        text notes
        datetime created_at
        datetime updated_at
    }

    PAYMENTS {
        int id PK
        int reservation_id FK
        int user_id FK
        string transaction_id
        string order_id UK
        decimal amount
        string status
        string payment_type
        json midtrans_response
        datetime created_at
        datetime updated_at
    }

    WHATSAPP_LOGS {
        int id PK
        int reservation_id FK
        int user_id FK
        string event
        string phone
        text message
        string status
        datetime sent_at
        datetime created_at
        datetime updated_at
    }

    TESTIMONIALS {
        int id PK
        string name
        text content
        int rating
        datetime created_at
        datetime updated_at
    }

    PASSKEYS {
        int id PK
        int user_id FK
        string name
        string credential_id UK
        json credential
        datetime last_used_at
        datetime created_at
        datetime updated_at
    }

    USERS ||--o{ RESERVATIONS : "melakukan"
    USERS ||--o{ PAYMENTS : "membayar"
    USERS ||--o{ PASSKEYS : "memiliki"
    USERS ||--o{ WHATSAPP_LOGS : "menerima notifikasi"
    ROOMS ||--o{ RESERVATIONS : "dipesan"
    ROOMS ||--o{ FACILITY_ROOM : "memiliki fasilitas"
    FACILITIES ||--o{ FACILITY_ROOM : "tercatat pada"
    RESERVATIONS ||--o{ PAYMENTS : "memiliki pembayaran"
    RESERVATIONS ||--o{ WHATSAPP_LOGS : "memicu notifikasi"
```

### Detail Tabel Domain

Rincian berikut merangkum skema akhir setelah semua migration aktif diterapkan. `—` pada kolom **Default** berarti migration tidak mendefinisikan nilai default; kolom yang tidak ditandai nullable bersifat wajib pada database. Ukuran integer, string, dan decimal mengikuti deklarasi migration Laravel.

#### `users`

| Kolom | Tipe Data | Constraint | Default | Keterangan |
| --- | --- | --- | --- | --- |
| `id` | BIGINT UNSIGNED | PK, auto-increment | — | ID pengguna |
| `name` | VARCHAR(255) | NOT NULL | — | Nama |
| `email` | VARCHAR(255) | NOT NULL, UNIQUE | — | Email login |
| `email_verified_at` | TIMESTAMP | NULL | — | Waktu verifikasi email |
| `password` | VARCHAR(255) | NOT NULL | — | Password ter-hash |
| `two_factor_secret` | TEXT | NULL | — | Secret 2FA |
| `two_factor_recovery_codes` | TEXT | NULL | — | Recovery codes 2FA |
| `two_factor_confirmed_at` | TIMESTAMP | NULL | — | Waktu konfirmasi 2FA |
| `remember_token` | VARCHAR(100) | NULL | — | Token remember-me |
| `role` | VARCHAR(255) | NOT NULL | `guest` | Role aplikasi |
| `phone` | VARCHAR(255) | NULL | — | Nomor telepon |
| `created_at`, `updated_at` | TIMESTAMP | NULL | — | Timestamp Laravel |

#### `rooms`

| Kolom | Tipe Data | Constraint | Default | Keterangan |
| --- | --- | --- | --- | --- |
| `id` | BIGINT UNSIGNED | PK, auto-increment | — | ID kamar |
| `name` | VARCHAR(255) | NOT NULL | — | Nama kamar |
| `slug` | VARCHAR(255) | NOT NULL, UNIQUE | — | Identitas URL |
| `description` | TEXT | NOT NULL | — | Deskripsi |
| `price_per_night` | DECIMAL(12,2) | NOT NULL | `0` | Tarif menginap |
| `capacity` | TINYINT UNSIGNED | NOT NULL | `2` | Kapasitas |
| `floor` | VARCHAR(255) | NOT NULL | `atas` | Nilai aplikasi: `bawah` atau `atas` |
| `status` | VARCHAR(255) | NOT NULL | `available` | Status kamar |
| `image_url` | VARCHAR(255) | NULL | — | Path atau URL gambar |
| `is_featured` | BOOLEAN | NOT NULL | `false` | Penanda unggulan |
| `room_type` | VARCHAR(255) | NOT NULL | `fan` | Nilai aplikasi: `fan` atau `ac` |
| `created_at`, `updated_at` | TIMESTAMP | NULL | — | Timestamp Laravel |

#### `facilities`

| Kolom | Tipe Data | Constraint | Default | Keterangan |
| --- | --- | --- | --- | --- |
| `id` | BIGINT UNSIGNED | PK, auto-increment | — | ID fasilitas |
| `name` | VARCHAR(255) | NOT NULL, UNIQUE | — | Nama fasilitas |
| `icon` | VARCHAR(255) | NULL | — | Nama ikon |
| `description` | TEXT | NULL | — | Deskripsi |
| `created_at`, `updated_at` | TIMESTAMP | NULL | — | Timestamp Laravel |

#### `facility_room`

| Kolom | Tipe Data | Constraint | Default | Keterangan |
| --- | --- | --- | --- | --- |
| `facility_id` | BIGINT UNSIGNED | PK komposit, FK → `facilities.id`, ON DELETE CASCADE | — | Fasilitas |
| `room_id` | BIGINT UNSIGNED | PK komposit, FK → `rooms.id`, ON DELETE CASCADE | — | Kamar |

Pivot ini tidak memiliki `id` maupun timestamps; primary key gabungan mencegah pasangan kamar-fasilitas duplikat.

#### `reservations`

| Kolom | Tipe Data | Constraint | Default | Keterangan |
| --- | --- | --- | --- | --- |
| `id` | BIGINT UNSIGNED | PK, auto-increment | — | ID reservasi |
| `user_id` | BIGINT UNSIGNED | NOT NULL, FK → `users.id`, ON DELETE CASCADE | — | Pemilik reservasi |
| `guest_name` | VARCHAR(255) | NULL | — | Nama tamu pada reservasi |
| `guest_phone` | VARCHAR(255) | NULL | — | Telepon tamu |
| `room_id` | BIGINT UNSIGNED | NOT NULL, FK → `rooms.id`, ON DELETE CASCADE | — | Kamar dipesan |
| `check_in`, `check_out` | DATE | NOT NULL | — | Tanggal masa inap |
| `nights` | INTEGER UNSIGNED | NOT NULL | `1` | Jumlah malam |
| `duration_type` | VARCHAR(255) | NOT NULL | `overnight` | Durasi pemesanan |
| `start_at`, `end_at` | DATETIME | NULL | — | Rentang waktu reservasi |
| `total_amount` | DECIMAL(12,2) | NOT NULL | `0` | Total biaya |
| `status` | VARCHAR(255) | NOT NULL | `pending` | Status reservasi |
| `payment_status` | VARCHAR(255) | NOT NULL | `pending` | Status pembayaran |
| `midtrans_order_id` | VARCHAR(255) | NULL, UNIQUE | — | Order ID Midtrans |
| `notes` | TEXT | NULL | — | Catatan |
| `created_at`, `updated_at` | TIMESTAMP | NULL | — | Timestamp Laravel |

#### `payments`

| Kolom | Tipe Data | Constraint | Default | Keterangan |
| --- | --- | --- | --- | --- |
| `id` | BIGINT UNSIGNED | PK, auto-increment | — | ID pembayaran |
| `reservation_id` | BIGINT UNSIGNED | NOT NULL, FK → `reservations.id`, ON DELETE CASCADE | — | Reservasi terkait |
| `user_id` | BIGINT UNSIGNED | NOT NULL, FK → `users.id`, ON DELETE CASCADE | — | Pengguna terkait |
| `transaction_id` | VARCHAR(255) | NULL | — | ID transaksi penyedia |
| `order_id` | VARCHAR(255) | NULL, UNIQUE | — | Order ID pembayaran |
| `amount` | DECIMAL(12,2) | NOT NULL | `0` | Nominal |
| `status` | VARCHAR(255) | NOT NULL | `pending` | Status pembayaran |
| `payment_type` | VARCHAR(255) | NULL | — | Metode pembayaran dari provider |
| `midtrans_response` | JSON | NULL | — | Respons/notification Midtrans |
| `created_at`, `updated_at` | TIMESTAMP | NULL | — | Timestamp Laravel |

#### `whatsapp_logs`

| Kolom | Tipe Data | Constraint | Default | Keterangan |
| --- | --- | --- | --- | --- |
| `id` | BIGINT UNSIGNED | PK, auto-increment | — | ID log |
| `reservation_id` | BIGINT UNSIGNED | NULL, FK → `reservations.id`, ON DELETE SET NULL | — | Reservasi terkait |
| `user_id` | BIGINT UNSIGNED | NULL, FK → `users.id`, ON DELETE SET NULL | — | Pengguna terkait |
| `event` | VARCHAR(255) | NOT NULL | — | Jenis peristiwa |
| `phone` | VARCHAR(255) | NULL | — | Nomor tujuan |
| `message` | TEXT | NULL | — | Isi pesan |
| `status` | VARCHAR(255) | NOT NULL | `queued` | Status log |
| `sent_at` | TIMESTAMP | NULL | — | Waktu pengiriman |
| `created_at`, `updated_at` | TIMESTAMP | NULL | — | Timestamp Laravel |

#### `testimonials`

| Kolom | Tipe Data | Constraint | Default | Keterangan |
| --- | --- | --- | --- | --- |
| `id` | BIGINT UNSIGNED | PK, auto-increment | — | ID testimoni |
| `name` | VARCHAR(100) | NOT NULL | — | Nama pengirim |
| `content` | TEXT | NOT NULL | — | Isi testimoni |
| `rating` | TINYINT UNSIGNED | NULL | — | Rating; validasi aplikasi 1–5 |
| `created_at`, `updated_at` | TIMESTAMP | NULL | — | Timestamp Laravel |

#### `passkeys`

| Kolom | Tipe Data | Constraint | Default | Keterangan |
| --- | --- | --- | --- | --- |
| `id` | BIGINT UNSIGNED | PK, auto-increment | — | ID kredensial passkey |
| `user_id` | BIGINT UNSIGNED | NOT NULL, FK → `users.id`, ON DELETE CASCADE, INDEX | — | Pemilik passkey |
| `name` | VARCHAR(255) | NOT NULL | — | Nama passkey |
| `credential_id` | VARCHAR(255) | NOT NULL, UNIQUE | — | Identitas credential |
| `credential` | JSON | NOT NULL | — | Data credential |
| `last_used_at` | TIMESTAMP | NULL | — | Terakhir digunakan |
| `created_at`, `updated_at` | TIMESTAMP | NULL | — | Timestamp Laravel |

### Detail Tabel Infrastruktur

Tabel berikut berasal dari migration bawaan Laravel. `migrations` dibuat oleh migration repository saat Artisan menjalankan migration.

#### `password_reset_tokens`

| Kolom | Tipe Data | Constraint | Default | Keterangan |
| --- | --- | --- | --- | --- |
| `email` | VARCHAR(255) | PK | — | Kunci token; bukan foreign key ke `users` |
| `token` | VARCHAR(255) | NOT NULL | — | Token reset |
| `created_at` | TIMESTAMP | NULL | — | Waktu dibuat |

#### `sessions`

| Kolom | Tipe Data | Constraint | Default | Keterangan |
| --- | --- | --- | --- | --- |
| `id` | VARCHAR(255) | PK | — | ID sesi |
| `user_id` | BIGINT UNSIGNED | NULL, INDEX | — | ID pengguna; tidak memiliki FK fisik |
| `ip_address` | VARCHAR(45) | NULL | — | Alamat IP |
| `user_agent` | TEXT | NULL | — | User agent |
| `payload` | LONGTEXT | NOT NULL | — | Data sesi |
| `last_activity` | INTEGER | NOT NULL, INDEX | — | Waktu aktivitas dalam epoch |

#### `cache` dan `cache_locks`

| Tabel | Kolom | Tipe Data | Constraint | Default | Keterangan |
| --- | --- | --- | --- | --- | --- |
| `cache` | `key` | VARCHAR(255) | PK | — | Kunci cache |
| `cache` | `value` | MEDIUMTEXT | NOT NULL | — | Nilai cache |
| `cache` | `expiration` | BIGINT | NOT NULL, INDEX | — | Waktu kedaluwarsa |
| `cache_locks` | `key` | VARCHAR(255) | PK | — | Kunci lock |
| `cache_locks` | `owner` | VARCHAR(255) | NOT NULL | — | Pemilik lock |
| `cache_locks` | `expiration` | BIGINT | NOT NULL, INDEX | — | Waktu kedaluwarsa |

#### `jobs`

| Kolom | Tipe Data | Constraint | Default | Keterangan |
| --- | --- | --- | --- | --- |
| `id` | BIGINT UNSIGNED | PK, auto-increment | — | ID job |
| `queue` | VARCHAR(255) | NOT NULL, INDEX | — | Nama antrean |
| `payload` | LONGTEXT | NOT NULL | — | Payload job |
| `attempts` | SMALLINT UNSIGNED | NOT NULL | — | Jumlah percobaan |
| `reserved_at` | INTEGER UNSIGNED | NULL | — | Waktu reservasi job |
| `available_at` | INTEGER UNSIGNED | NOT NULL | — | Waktu job tersedia |
| `created_at` | INTEGER UNSIGNED | NOT NULL | — | Waktu dibuat |

#### `job_batches`

| Kolom | Tipe Data | Constraint | Default | Keterangan |
| --- | --- | --- | --- | --- |
| `id` | VARCHAR(255) | PK | — | ID batch |
| `name` | VARCHAR(255) | NOT NULL | — | Nama batch |
| `total_jobs`, `pending_jobs`, `failed_jobs` | INTEGER | NOT NULL | — | Ringkasan jumlah job |
| `failed_job_ids` | LONGTEXT | NOT NULL | — | Daftar ID job gagal |
| `options` | MEDIUMTEXT | NULL | — | Opsi batch |
| `cancelled_at` | INTEGER | NULL | — | Waktu pembatalan |
| `created_at` | INTEGER | NOT NULL | — | Waktu dibuat |
| `finished_at` | INTEGER | NULL | — | Waktu selesai |

#### `failed_jobs`

| Kolom | Tipe Data | Constraint | Default | Keterangan |
| --- | --- | --- | --- | --- |
| `id` | BIGINT UNSIGNED | PK, auto-increment | — | ID job gagal |
| `uuid` | VARCHAR(255) | NOT NULL, UNIQUE | — | Identitas job |
| `connection` | VARCHAR(255) | NOT NULL | — | Koneksi queue |
| `queue` | VARCHAR(255) | NOT NULL | — | Nama antrean |
| `payload` | LONGTEXT | NOT NULL | — | Payload job |
| `exception` | LONGTEXT | NOT NULL | — | Informasi exception |
| `failed_at` | TIMESTAMP | NOT NULL, INDEX gabungan | CURRENT_TIMESTAMP | Waktu gagal; index gabungan bersama `connection`, `queue` |

#### `migrations`

| Kolom | Tipe Data | Constraint | Default | Keterangan |
| --- | --- | --- | --- | --- |
| `id` | INTEGER UNSIGNED | PK, auto-increment | — | ID migration |
| `migration` | VARCHAR(255) | NOT NULL | — | Nama migration |
| `batch` | INTEGER | NOT NULL | — | Nomor batch |

### Relasi dan Kardinalitas

| No | Entitas A | Relasi | Entitas B | Kardinalitas | Bukti FK |
| --- | --- | --- | --- | --- | --- |
| 1 | `users` | melakukan | `reservations` | 1 : N | `reservations.user_id` cascade |
| 2 | `rooms` | dipesan | `reservations` | 1 : N | `reservations.room_id` cascade |
| 3 | `users` | membayar | `payments` | 1 : N | `payments.user_id` cascade |
| 4 | `reservations` | memiliki pembayaran | `payments` | 1 : N | `payments.reservation_id` cascade |
| 5 | `users` | menerima notifikasi | `whatsapp_logs` | 1 : N opsional | `whatsapp_logs.user_id` set null |
| 6 | `reservations` | memicu notifikasi | `whatsapp_logs` | 1 : N opsional | `whatsapp_logs.reservation_id` set null |
| 7 | `users` | memiliki | `passkeys` | 1 : N | `passkeys.user_id` cascade |
| 8 | `facilities` | tercatat | `facility_room` | 1 : N | `facility_room.facility_id` cascade |
| 9 | `rooms` | memiliki fasilitas | `facility_room` | 1 : N | `facility_room.room_id` cascade |

**Relasi M:N konseptual:** `rooms` ↔ `facilities` melalui tabel pivot `facility_room`.

Catatan:

- Tidak ada relasi 1:1 fisik (tidak ada FK dengan constraint UNIQUE).
- `Reservation::payment()` adalah `hasOne(Payment::class)->latestOfMany()` untuk mengambil pembayaran terakhir; secara schema `payments.reservation_id` tidak unik sehingga relasinya 1:N.
- `sessions.user_id` hanya memiliki index tanpa FK fisik.
- `testimonials` tidak memiliki relasi.
- `payments.order_id` dan `reservations.midtrans_order_id` unik, tetapi bukan FK.

### Nilai Enum / Status (Validasi Aplikasi, Bukan CHECK Database)

| Kolom | Nilai yang Sah | Sumber Validasi |
| --- | --- | --- |
| `users.role` | `admin`, `staff`, `guest` | Enum `UserRole`, validasi `UserController` |
| `rooms.room_type` | `fan`, `ac` | `Room::ROOM_TYPES` |
| `rooms.status` | `available`, `unavailable`, `maintenance` | `RoomController`, `GuestRoomController` |
| `rooms.floor` | `bawah`, `atas` | `Room::FLOORS` |
| `reservations.duration_type` | `three_hours`, `half_day`, `overnight` | `ReservationController`, `GuestRoomController` |
| `reservations.status` | `pending`, `confirmed`, `checked_in`, `checked_out`, `cancelled` | `ReservationManagementController`, kode pembuatan reservasi |
| `reservations.payment_status` | `pending`, `paid`, `cancelled`, `expired`, `failed`, `refunded` | `PaymentController` dan `ReservationController` |
| `payments.status` | `pending`, `paid`, `cancelled`, `expired`, `failed`, `refunded` | `PaymentController` |
| `whatsapp_logs.status` | default `queued` | Migration, belum dipakai aplikasi |
| `testimonials.rating` | 1–5 | Validasi `TestimonialController`; kolom nullable |

### Daftar Migration

| File Migration | Isi |
| --- | --- |
| `0001_01_01_000000_create_users_table.php` | Membuat `users` dan `password_reset_tokens` |
| `0001_01_01_000001_create_cache_table.php` | Membuat `cache` dan `cache_locks` |
| `0001_01_01_000002_create_jobs_table.php` | Membuat `jobs`, `job_batches`, `failed_jobs` |
| `0001_01_01_000003_create_sessions_table.php` | Membuat `sessions` |
| `2024_01_01_000000_create_passkeys_table.php` | Membuat `passkeys` |
| `2025_08_14_170933_add_two_factor_columns_to_users_table.php` | Menambah kolom 2FA pada `users` |
| `2026_10_13_000001_add_hotel_fields_to_users_table.php` | Menambah `role` dan `phone` pada `users` |
| `2026_10_13_000002_create_rooms_table.php` | Membuat `rooms` |
| `2026_10_13_000003_create_facilities_table.php` | Membuat `facilities` dan `facility_room` |
| `2026_10_13_000004_create_reservations_table.php` | Membuat `reservations` |
| `2026_10_13_000005_create_payments_table.php` | Membuat `payments` |
| `2026_10_13_000006_create_whatsapp_logs_table.php` | Membuat `whatsapp_logs` |
| `2026_10_13_000007_add_room_booking_durations.php` | Menambah `rooms.room_type`, `reservations.duration_type`, `start_at`, `end_at` |
| `2026_10_15_000000_create_testimonials_table.php` | Membuat `testimonials` |
| `2026_10_15_000001_add_guest_name_to_reservations_table.php` | Menambah `reservations.guest_name` |
| `2026_10_15_000002_add_guest_phone_to_reservations_table.php` | Menambah `reservations.guest_phone` |
| `2026_10_29_000001_create_billing_customers_table.php` | Membuat `billing_customers` (kemudian dihapus) |
| `2026_10_29_000002_add_rating_to_testimonials_table.php` | Menambah `testimonials.rating` |
| `2026_12_01_000001_drop_billing_customers_table.php` | Menghapus `billing_customers` |
| `2026_12_01_000002_add_floor_to_rooms_table.php` | Menambah `rooms.floor` default `atas` lalu mengubah kamar bernama AC/Kipas 01–04 menjadi `bawah` |

---

## H. Routes

### Route Publik

| Method | URI | Name | Handler | Keterangan |
| --- | --- | --- | --- | --- |
| GET | `/` | `home` | `LandingController@index` | Beranda, testimoni, ringkasan kamar |
| GET | `/kamar` | `rooms.index` | `GuestRoomController@index` | Daftar & filter kamar |
| GET | `/kamar/{room:slug}` | `rooms.show` | `GuestRoomController@show` | Detail kamar berdasarkan slug |
| GET | `/auth/google` | `auth.google` | `GoogleAuthController@redirect` | Mulai OAuth Google |
| GET | `/auth/google/callback` | `auth.google.callback` | `GoogleAuthController@callback` | Callback OAuth Google |
| POST | `/testimoni` | `testimonials.store` | `TestimonialController@store` | Kirim testimoni, throttle 5/menit |
| POST | `/midtrans/notifications` | `midtrans.notifications` | `PaymentController@notification` | Webhook Midtrans, dikecualikan dari CSRF |
| GET | `/.well-known/passkey-endpoints` | `well-known.passkeys` | Closure di `routes/settings.php` | JSON endpoint passkey |
| GET | `/up` | — | Health check Laravel | Pemeriksaan status aplikasi |

### Route Autentikasi (Vendor Fortify/Passkeys)

| Method | URI | Name | Keterangan |
| --- | --- | --- | --- |
| GET/POST | `/register` | `register`, `register.store` | Registrasi tamu baru |
| GET/POST | `/login` | `login`, `login.store` | Login (throttle 5/menit) |
| POST | `/logout` | `logout` | Logout |
| GET/POST | `/forgot-password` | `password.request`, `password.email` | Minta tautan reset password (throttle 6/menit) |
| GET | `/reset-password/{token}` | `password.reset` | Form reset password |
| POST | `/reset-password` | `password.update` | Simpan password baru |
| GET | `/email/verify` | `verification.notice` | Pemberitahuan verifikasi email |
| GET | `/email/verify/{id}/{hash}` | `verification.verify` | Verifikasi email bertanda tangan |
| POST | `/email/verification-notification` | `verification.send` | Kirim ulang email verifikasi (throttle 6/menit) |
| GET/POST | `/user/confirm-password` | `password.confirm`, `password.confirm.store` | Konfirmasi password |
| GET | `/user/confirmed-password-status` | `password.confirmation` | Status konfirmasi password |
| GET/POST | `/two-factor-challenge` | `two-factor.login`, `two-factor.login.store` | Tantangan 2FA (throttle `two-factor`, 5/menit) |
| POST/DELETE | `/user/two-factor-authentication` | `two-factor.enable`, `two-factor.disable` | Aktif/nonaktif 2FA |
| GET | `/user/two-factor-qr-code` | `two-factor.qr-code` | QR 2FA |
| GET | `/user/two-factor-secret-key` | `two-factor.secret-key` | Secret 2FA |
| GET/POST | `/user/two-factor-recovery-codes` | `two-factor.recovery-codes`, `two-factor.regenerate-recovery-codes` | Recovery codes |
| POST | `/user/confirmed-two-factor-authentication` | `two-factor.confirm` | Konfirmasi 2FA |
| GET/POST | `/passkeys/login/options`, `/passkeys/login` | `passkey.login-options`, `passkey.login` | Login passkey (throttle 10/menit) |
| GET/POST | `/passkeys/confirm/options`, `/passkeys/confirm` | `passkey.confirm-options`, `passkey.confirm` | Konfirmasi passkey |
| GET/POST | `/user/passkeys/options`, `/user/passkeys` | `passkey.registration-options`, `passkey.store` | Registrasi passkey (auth + password.confirm) |
| DELETE | `/user/passkeys/{passkey}` | `passkey.destroy` | Hapus passkey |

Route vendor Livewire, Flux, dan storage (`/storage/{path}`) didaftarkan otomatis oleh paket dan tidak termasuk logika bisnis aplikasi.

### Route Tamu Terautentikasi

Semua route di bawah memakai middleware `auth` dan `verified`.

| Method | URI | Name | Handler | Keterangan |
| --- | --- | --- | --- | --- |
| GET | `/dashboard` | `dashboard` | `AdminController@dashboard` | Dashboard; tamu dialihkan ke `rooms.index` |
| GET | `/admin/dashboard` | `admin.dashboard` | `AdminController@dashboard` | Alias dashboard |
| GET | `/reservasi` | `reservations.index` | `ReservationController@index` | Reservasi milik pengguna |
| GET | `/reservasi/create/{room}` | `reservations.create` | `ReservationController@create` | Redirect ke detail kamar |
| POST | `/reservasi` | `reservations.store` | `ReservationController@store` | Buat reservasi |
| GET | `/reservasi/{reservation}` | `reservations.show` | `ReservationController@show` | Detail reservasi (pemilik/staf/admin) |
| POST | `/reservasi/{reservation}/cancel` | `reservations.cancel` | `ReservationController@cancel` | Batalkan reservasi |
| POST | `/reservasi/{reservation}/checkout` | `reservations.checkout` | `PaymentController@checkout` | Checkout Midtrans |

### Route Staf (`role:staff` = staff + admin)

| Method | URI | Name | Handler | Keterangan |
| --- | --- | --- | --- | --- |
| GET | `/admin/reservasi` | `admin.reservations` | `AdminController@reservations` | Daftar seluruh reservasi (10/halaman) |
| PATCH | `/admin/reservasi/{reservation}/status` | `admin.reservations.update-status` | `Admin\ReservationManagementController@updateStatus` | Ubah status reservasi |
| GET | `/admin/laporan-pendapatan` | `admin.revenue.index` | `RevenueReportController@index` | Laporan pendapatan |
| GET | `/admin/laporan-pendapatan/unduh` | `admin.revenue.export` | `RevenueReportController@export` | Unduh CSV laporan |

### Route Admin (`role:admin`)

Prefix `/admin`, nama route `admin.*`.

| Method | URI | Name | Handler |
| --- | --- | --- | --- |
| GET | `/admin/kamar` | `admin.rooms.index` | `Admin\RoomController@index` |
| GET | `/admin/kamar/create` | `admin.rooms.create` | `Admin\RoomController@create` |
| POST | `/admin/kamar` | `admin.rooms.store` | `Admin\RoomController@store` |
| GET | `/admin/kamar/{room}/edit` | `admin.rooms.edit` | `Admin\RoomController@edit` |
| PUT/PATCH | `/admin/kamar/{room}` | `admin.rooms.update` | `Admin\RoomController@update` |
| DELETE | `/admin/kamar/{room}` | `admin.rooms.destroy` | `Admin\RoomController@destroy` |
| PATCH | `/admin/kamar/{room}/status` | `admin.rooms.update-status` | `Admin\RoomController@updateStatus` |
| GET | `/admin/fasilitas` | `admin.facilities.index` | `Admin\FacilityController@index` |
| GET | `/admin/fasilitas/create` | `admin.facilities.create` | `Admin\FacilityController@create` |
| POST | `/admin/fasilitas` | `admin.facilities.store` | `Admin\FacilityController@store` |
| GET | `/admin/fasilitas/{facility}/edit` | `admin.facilities.edit` | `Admin\FacilityController@edit` |
| PUT/PATCH | `/admin/fasilitas/{facility}` | `admin.facilities.update` | `Admin\FacilityController@update` |
| DELETE | `/admin/fasilitas/{facility}` | `admin.facilities.destroy` | `Admin\FacilityController@destroy` |
| GET | `/admin/pengguna` | `admin.users.index` | `Admin\UserController@index` |
| GET | `/admin/pengguna/create` | `admin.users.create` | `Admin\UserController@create` |
| POST | `/admin/pengguna` | `admin.users.store` | `Admin\UserController@store` |
| GET | `/admin/pengguna/{user}/edit` | `admin.users.edit` | `Admin\UserController@edit` |
| PUT/PATCH | `/admin/pengguna/{user}` | `admin.users.update` | `Admin\UserController@update` |
| DELETE | `/admin/pengguna/{user}` | `admin.users.destroy` | `Admin\UserController@destroy` |

### Route Pengaturan

| Method | URI | Name | Middleware | Handler |
| --- | --- | --- | --- | --- |
| ANY | `/settings` | — | `auth` | Redirect ke `/settings/profile` |
| GET | `/settings/profile` | `profile.edit` | `auth` | Livewire `pages::settings.profile` |
| GET | `/settings/appearance` | `appearance.edit` | `auth`, `verified` | Livewire `pages::settings.appearance` |
| GET | `/settings/security` | `security.edit` | `auth`, `verified`, `password.confirm` | Livewire `pages::settings.security` |
| GET | `/.well-known/passkey-endpoints` | `well-known.passkeys` | publik | Closure JSON |

---

## I. Aturan Bisnis dan Perhitungan

### I.1 Tarif Kamar

Tarif didefinisikan sebagai konstanta di `App\Models\Room::RATES` (bukan tabel/CRUD tarif):

| Tipe Kamar | `three_hours` (3 jam) | `half_day` (setengah hari) | `overnight` (menginap) |
| --- | --- | --- | --- |
| Kipas angin (`fan`) | Rp 100.000 | Rp 150.000 | Rp 250.000 |
| AC (`ac`) | Rp 150.000 | Rp 200.000 | Rp 350.000 |

Aturan turunan:

- `Room::rateFor($durationType)` memilih tarif berdasarkan `room_type`; tipe tidak dikenal dianggap `fan`, durasi tidak dikenal dianggap `overnight`.
- `rooms.price_per_night` selalu diisi tarif `overnight` dari `room_type` saat kamar dibuat/diperbarui melalui admin.
- `Room::formattedPrice()` menampilkan format `Rp 250.000`.
- `Room::formattedPrice()` dan perhitungan total tidak memakai pembulatan khusus selain integer rupiah.

### I.2 Total Biaya Reservasi

```text
total_amount = rateFor(duration_type) × (duration_type == 'overnight' ? nights : 1)
```

- Untuk `three_hours` dan `half_day`, `nights` selalu 1.
- `nights` hanya relevan untuk `overnight`, divalidasi 1–30.
- Total disimpan pada `reservations.total_amount` dan `payments.amount`.

### I.3 Jendela Waktu Booking (`RoomAvailability::bookingWindow`)

| Durasi | Waktu mulai (`start_at`) | Waktu selesai (`end_at`) |
| --- | --- | --- |
| `three_hours` | Sesuai input `start_at` | `start_at + 3 jam` |
| `half_day` | Sesuai input `start_at` | `start_at + 12 jam` |
| `overnight` | Tanggal input dengan jam dipaksa **14:00** | `start_at + nights hari`, jam dipaksa **12:00** |

Tanggal `check_in` dan `check_out` reservasi diambil dari tanggal `start_at` dan `end_at` hasil perhitungan tersebut.

Validasi waktu:

- Input `start_at` harus `after_or_equal:now`.
- Setelah jendela dihitung, bila `start_at` hasil perhitungan sudah lewat waktu sekarang, muncul galat pada `start_at`: "Waktu mulai harus berada pada waktu sekarang atau setelahnya."

### I.4 Aturan Bentrok Jadwal

- Reservasi yang dianggap masih aktif: semua status **kecuali** `cancelled` dan `checked_out`.
- Reservasi baru dianggap bentrok bila ada reservasi aktif pada kamar yang sama dengan irisan waktu:
  - Jika `start_at` dan `end_at` tersimpan: `existing.start_at < new.end_at` **dan** `existing.end_at > new.start_at`.
  - Jika `start_at`/`end_at` null (data lama): memakai `check_in` pukul 14:00 dan `check_out` pukul 12:00 dengan aturan irisan yang sama.
- Reservasi yang berakhir tepat saat reservasi baru mulai **tidak** dianggap bentrok (adjacent diperbolehkan).
- Pemeriksaan memakai pra-filter SQL `start_at < end_at` dan `end_at > start_at`, lalu filter PHP untuk akurasi.
- Saat membuat reservasi, kamar juga harus berstatus `available` (bukan `unavailable`/`maintenance`).
- Saat staf/admin mengubah status ke selain `cancelled`/`checked_out`, bentrok dicek ulang dengan mengecualikan reservasi yang sedang diubah.

### I.5 Aturan Status Reservasi dan Pembayaran

- Reservasi baru dari tamu: `status = confirmed`, `payment_status = pending`; pembayaran awal `pending`.
- Pembatalan oleh tamu/staf/admin: `status = cancelled`, `payment_status = cancelled`, pembayaran terakhir `status = cancelled`.
- Tidak ada pembatalan otomatis saat pembayaran gagal/kedaluwarsa.
- Tidak ada alur refund otomatis; status `refunded` hanya berasal dari webhook Midtrans.
- Tidak ada transisi status reservasi yang dipaksakan di database; validasi nilai dilakukan di controller.

### I.6 Aturan Pembayaran Midtrans

- Checkout ditolak (409) jika reservasi `cancelled` atau `payment_status = paid`.
- Checkout membutuhkan `MIDTRANS_SERVER_KEY`; tanpa itu pengguna dikembalikan dengan pesan error.
- Reuse pembayaran: jika pembayaran terbaru `pending` dan memiliki `midtrans_response.redirect_url`, pengguna langsung diarahkan ke URL tersebut tanpa membuat transaksi Snap baru.
- Format order ID: `INV-{reservation_id}-{10 karakter acak A-Z/0-9}`.
- Permintaan Snap: `POST https://app.sandbox.midtrans.com/snap/v1/transactions` atau `https://app.midtrans.com/snap/v1/transactions` bila `MIDTRANS_IS_PRODUCTION=true`, dengan HTTP Basic Auth (`server_key` sebagai username, password kosong), timeout 15 detik.
- Payload Snap: `transaction_details.order_id`, `transaction_details.gross_amount` (integer), opsional `item_details`, `customer_details`, `callbacks`.
- Verifikasi webhook: `signature_key == SHA512(order_id + status_code + gross_amount + server_key)`.
- Nominal webhook dibulatkan ke integer dan harus sama dengan `payments.amount`.
- Pemetaan status: lihat [E.4](#e4-pembayaran-midtrans).
- Status `paid`/`refunded` pada pembayaran tidak diturunkan oleh notifikasi berikutnya kecuali status baru `refunded`.

### I.7 Aturan Laporan Pendapatan

- Basis data: `payments` dengan `status = paid`.
- Periode: `updated_at` antara `from 00:00:00` dan `to 23:59:59` (zona waktu aplikasi `Asia/Jakarta`).
- Pengelompokan: `day` → format `Y-m-d`; `month` → format `Y-m`.
- Metrik per baris: `period`, `payment_count` (jumlah pembayaran), `total` (jumlah nominal).
- Total keseluruhan halaman: jumlah `total` dan `payment_count`.
- Ekspor CSV memakai BOM UTF-8, delimiter `;`, angka `number_format($total, 2, ',', '')`, header `Periode;Jumlah pembayaran lunas;Pendapatan (Rp)`.
- Filter default halaman: awal bulan berjalan sampai hari ini, group `day`.
- Validasi: `from_date <= to_date`; ekspor mewajibkan ketiga filter.

### I.8 Aturan Dashboard

| Metrik | Rumus / Filter |
| --- | --- |
| Total kamar | `COUNT(rooms)` |
| Kamar tersedia | `SUM(rooms.status = 'available')` |
| Okupansi | `round((total − tersedia) / total × 100)`; 0 jika total 0 |
| Pendapatan bulan ini | `SUM(payments.amount)` status `paid`, `updated_at` bulan berjalan |
| Reservasi lunas bulan ini | `COUNT(DISTINCT payments.reservation_id)` dari filter yang sama |
| Check-in hari ini | `COUNT(reservations)` status ≠ `cancelled`, `DATE(start_at) = hari ini` atau `start_at IS NULL AND DATE(check_in) = hari ini` |
| Reservasi pending | `COUNT(reservations.status = 'pending')` |
| Reservasi bulan ini | `COUNT(reservations)` dengan `created_at` bulan berjalan |
| Reservasi terbaru | 5 reservasi terakhir |

### I.9 Aturan Validasi dan Batas

| Area | Batas / Aturan |
| --- | --- |
| `nights` | 1–30, wajib untuk `overnight` |
| `guest_name` | Opsional, maks 100 (fallback nama pengguna atau `Tamu`) |
| `guest_phone` | Opsional, maks 30 (fallback telepon pengguna atau `628123456789`) |
| `notes` | Opsional, maks 500 |
| Nama kamar | Maks 255; slug unik `alpha_dash` |
| Deskripsi kamar | Wajib, maks 5.000 karakter |
| Kapasitas kamar | 1–255 |
| Gambar kamar | JPG/JPEG/PNG/WebP, maks 5.120 KB, disimpan di `storage/app/public/rooms` |
| Filter kamar publik | `guest_count` 1–10, `room_count` 1–10 (tidak dipakai), `nights` 1–30 |
| Testimoni | Nama maks 100, isi 10–1.000, rating 1–5, throttle 5/menit |
| Pengguna admin | Password minimal 8 karakter, konfirmasi wajib saat tambah |
| Password produksi | Default rule: minimal 12, mixed case, huruf, angka, simbol, tidak bocor |
| Paginasi | Kamar admin 12, pengguna admin 20, fasilitas admin 20, reservasi admin 10 |
| Pencarian kamar admin | `q` dipotong maks 100 karakter |

### I.10 Aturan Penghapusan

- Kamar: ditolak jika memiliki reservasi; gambar tersimpan di `rooms/` ikut dihapus.
- Fasilitas: selalu dihapus; baris `facility_room` ikut terhapus karena cascade.
- Pengguna: ditolak jika akun sendiri atau memiliki reservasi.

---

## J. Struktur Folder

```text
penginapan-anisa/
├── app/
│   ├── Actions/Fortify/
│   │   ├── CreateNewUser.php
│   │   └── ResetUserPassword.php
│   ├── Concerns/
│   │   ├── PasswordValidationRules.php
│   │   └── ProfileValidationRules.php
│   ├── Enums/UserRole.php
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── AdminController.php
│   │   │   ├── GoogleAuthController.php
│   │   │   ├── GuestRoomController.php
│   │   │   ├── LandingController.php
│   │   │   ├── PaymentController.php
│   │   │   ├── ReservationController.php
│   │   │   ├── RevenueReportController.php
│   │   │   ├── TestimonialController.php
│   │   │   └── Admin/
│   │   │       ├── FacilityController.php
│   │   │       ├── ReservationManagementController.php
│   │   │       ├── RoomController.php
│   │   │       └── UserController.php
│   │   └── Middleware/EnsureUserHasRole.php
│   ├── Livewire/Actions/Logout.php
│   ├── Models/
│   │   ├── Facility.php
│   │   ├── Payment.php
│   │   ├── Reservation.php
│   │   ├── Room.php
│   │   ├── Testimonial.php
│   │   └── User.php
│   ├── Providers/
│   │   ├── AppServiceProvider.php
│   │   └── FortifyServiceProvider.php
│   └── Services/
│       ├── MidtransService.php
│       ├── RevenueReportService.php
│       ├── RoomAvailability.php
│       └── WhatsAppService.php
├── bootstrap/app.php
├── config/
│   ├── app.php, auth.php, cache.php, database.php, filesystems.php
│   ├── fortify.php, logging.php, mail.php, queue.php, services.php, session.php
├── database/
│   ├── database.sqlite
│   ├── erd-penginapan-anisa.drawio
│   ├── factories/UserFactory.php
│   ├── migrations/ (20 file)
│   └── seeders/DatabaseSeeder.php
├── docs/
│   ├── activity-diagram/ (45 diagram per proses + lengkap.puml + README.md)
│   ├── class-diagram/ (puml, svg, png, drawio, README.md)
│   ├── erd/ (ERD Chen lengkap + 7 modul dalam dot/puml/svg/png + README.md)
│   ├── uml/ (drawio activity, class v1–v3, 45 fitur drawio/png)
│   └── use-case/ (puml, png, README.md)
├── public/
│   ├── build/ (aset hasil Vite)
│   ├── images/ (aset gambar statis penginapan & kamar)
│   └── index.php
├── resources/
│   ├── css/app.css
│   ├── js/
│   │   ├── app.js
│   │   └── passkeys.js
│   └── views/
│       ├── landing.blade.php, dashboard.blade.php
│       ├── admin/ (reservations, revenue-report, users; rooms/, facilities/, users/ form & index)
│       ├── components/, errors/, flux/, layouts/, partials/
│       ├── pages/auth/ (login, register, forgot/reset password, verify, 2FA, confirm password)
│       ├── pages/settings/ (profile, appearance, security, two-factor, delete user)
│       ├── reservations/ (index, show)
│       └── rooms/ (index, show)
├── routes/
│   ├── console.php
│   ├── settings.php
│   └── web.php
├── storage/ (log, framework cache/session/views, app/public/rooms untuk unggahan)
├── tests/
│   ├── Feature/ (Dashboard, GuestNavigation, MidtransPayment, ReservationBooking, Testimonial, Admin/*, Auth/*, Settings/*)
│   └── Unit/ExampleTest.php
├── .env.example
├── .github/workflows/tests.yml
├── composer.json
├── package.json
├── phpunit.xml
├── phpstan.neon
├── pint.json
├── vite.config.js
└── README.md
```

### Referensi Sumber Kode

| Area | Sumber |
| --- | --- |
| Routes web dan pengaturan | [`routes/web.php`](routes/web.php), [`routes/settings.php`](routes/settings.php) |
| Role dan middleware | [`UserRole.php`](app/Enums/UserRole.php), [`EnsureUserHasRole.php`](app/Http/Middleware/EnsureUserHasRole.php) |
| Reservasi dan ketersediaan | [`ReservationController.php`](app/Http/Controllers/ReservationController.php), [`RoomAvailability.php`](app/Services/RoomAvailability.php), [`Reservation.php`](app/Models/Reservation.php) |
| Pembayaran | [`PaymentController.php`](app/Http/Controllers/PaymentController.php), [`MidtransService.php`](app/Services/MidtransService.php), [`Payment.php`](app/Models/Payment.php) |
| Laporan pendapatan | [`RevenueReportController.php`](app/Http/Controllers/RevenueReportController.php), [`RevenueReportService.php`](app/Services/RevenueReportService.php) |
| Administrasi | [`AdminController.php`](app/Http/Controllers/AdminController.php), [`RoomController.php`](app/Http/Controllers/Admin/RoomController.php), [`FacilityController.php`](app/Http/Controllers/Admin/FacilityController.php), [`UserController.php`](app/Http/Controllers/Admin/UserController.php) |
| Model domain | [`User.php`](app/Models/User.php), [`Room.php`](app/Models/Room.php), [`Facility.php`](app/Models/Facility.php) |
| Skema dan data awal | [`database/migrations/`](database/migrations/), [`DatabaseSeeder.php`](database/seeders/DatabaseSeeder.php), [`UserFactory.php`](database/factories/UserFactory.php) |
| Konfigurasi dan dependency | [`.env.example`](.env.example), [`composer.json`](composer.json), [`package.json`](package.json), [`vite.config.js`](vite.config.js) |
| Test dan dokumentasi desain | [`tests/`](tests/), [`docs/erd/README.md`](docs/erd/README.md), [`docs/activity-diagram/README.md`](docs/activity-diagram/README.md), [`docs/use-case/README.md`](docs/use-case/README.md) |

Catatan: direktori `resources/views/admin/billing/` ada di repositori tetapi tidak memiliki file (sisa fitur billing yang sudah dihapus).

---

## K. Instalasi dan Menjalankan Aplikasi

### Prasyarat

- PHP **8.3+** dengan ekstensi umum Laravel (mbstring, openssl, PDO, pdo_sqlite/pdo_mysql, ctype, json, tokenizer, XML, fileinfo, curl).
- Composer 2.x.
- Node.js 22 (sesuai CI) dan npm.
- SQLite (default) atau server MySQL/PostgreSQL bila ingin mengganti database.
- Akun Google Cloud OAuth dan Midtrans (opsional; tanpa itu login Google dan pembayaran tidak berfungsi, tetapi aplikasi tetap dapat dijalankan).

### Instalasi Cepat (Script Composer)

```bash
composer setup
```

Script `setup` di `composer.json` menjalankan berurutan:

1. `composer install`
2. Menyalin `.env.example` ke `.env` bila `.env` belum ada
3. `php artisan key:generate`
4. `php artisan migrate --force`
5. `npm install`
6. `npm run build`

Setelah itu jalankan seeder dan buat symlink storage:

```bash
php artisan db:seed --force
php artisan storage:link
php artisan serve
```

Aplikasi tersedia di `http://localhost:8000` (sesuai `APP_URL`).

### Instalasi Manual

```bash
composer install
cp .env.example .env
php artisan key:generate

# Opsi SQLite (default)
# Pastikan database/database.sqlite ada; buat bila belum:
# Windows PowerShell: New-Item database/database.sqlite -ItemType File -Force
# Linux/macOS: touch database/database.sqlite

php artisan migrate --seed
php artisan storage:link
npm install
npm run build
php artisan serve
```

Atau pisahkan seeding: `php artisan migrate --force` lalu `php artisan db:seed --force`.

### Mode Pengembangan

```bash
composer dev
```

Script tersebut memanggil `php artisan dev` (perintah pengembangan Laravel yang menjalankan server dan tooling pengembangan). Untuk aset frontend saja:

```bash
npm run dev     # vp dev
npm run build   # vp build
```

### Perintah Bermanfaat

| Perintah | Fungsi |
| --- | --- |
| `php artisan migrate --force` | Menjalankan migration |
| `php artisan migrate:fresh --seed` | Reset total schema lalu seeding (destruktif; diblokir di production oleh `DB::prohibitDestructiveCommands`) |
| `php artisan db:seed --force` | Menjalankan `DatabaseSeeder` (idempotent untuk user/fasilitas/kamar) |
| `php artisan storage:link` | Menautkan `storage/app/public` ke `public/storage` untuk gambar kamar unggahan |
| `php artisan route:list` | Daftar seluruh route |
| `php artisan config:clear` | Membersihkan cache konfigurasi |
| `php artisan test` | Menjalankan test suite |
| `composer lint` | Menjalankan Pint (format otomatis) |
| `composer lint:check` | Cek format tanpa mengubah file |
| `composer types:check` | Larastan/PHPStan |
| `composer ci:check` | Menjalankan test suite (CI) |

### Database dan Seeder

- Default `DB_CONNECTION=sqlite`; file database berada di `database/database.sqlite`.
- Seeder bersifat idempotent: pengguna memakai `firstOrCreate`, fasilitas memakai `firstOrCreate`, kamar dicari berdasarkan slug `kamar-01`…`kamar-28` (dengan migrasi slug lama `deluxe-twin`, `family-suite`, `garden-view` untuk kamar 1–3) lalu di-`fill` dan disimpan.
- Data awal: 3 akun demo, 2 fasilitas, 28 kamar.

---

## L. Konfigurasi Environment

Seluruh variabel utama berasal dari `.env.example` (jangan commit `.env` berisi kredensial asli).

### Aplikasi

| Variabel | Default `.env.example` | Keterangan |
| --- | --- | --- |
| `APP_NAME` | `"Penginapan Anisa"` | Nama aplikasi |
| `APP_ENV` | `local` | Environment (`local`, `testing`, `production`) |
| `APP_KEY` | kosong | Harus diisi melalui `php artisan key:generate` |
| `APP_DEBUG` | `true` | Matikan di production |
| `APP_URL` | `http://localhost:8000` | URL dasar; memengaruhi URL aset, callback Google, dan konfigurasi passkey |
| `APP_LOCALE` | `id` | Bahasa aplikasi |
| `APP_FALLBACK_LOCALE` | `id` | Bahasa cadangan |
| `APP_TIMEZONE` | `Asia/Jakarta` | Zona waktu tanggal/jam dan laporan |
| `APP_FAKER_LOCALE` | `en_US` | Locale Faker untuk factory |
| `APP_MAINTENANCE_DRIVER` | `file` | Driver mode maintenance |
| `BCRYPT_ROUNDS` | `12` | Cost hashing bcrypt |
| `LOG_CHANNEL` | `stack` | Channel log |
| `LOG_STACK` | `single` | Stack log |
| `LOG_LEVEL` | `debug` | Level log minimum |
| `VITE_APP_NAME` | `"${APP_NAME}"` | Nama aplikasi untuk aset Vite |

### Database

| Variabel | Default | Keterangan |
| --- | --- | --- |
| `DB_CONNECTION` | `sqlite` | Driver database |
| `DB_HOST` | (komentar) | Host MySQL/PostgreSQL |
| `DB_PORT` | (komentar) | Port database |
| `DB_DATABASE` | (komentar; SQLite memakai `database/database.sqlite`) | Nama database atau path SQLite |
| `DB_USERNAME` | (komentar) | Pengguna database |
| `DB_PASSWORD` | (komentar) | Password database |

### Session, Cache, Queue, Filesystem, Broadcast, Mail

| Variabel | Default | Keterangan |
| --- | --- | --- |
| `SESSION_DRIVER` | `database` | Driver sesi |
| `SESSION_LIFETIME` | `120` | Umur sesi (menit) |
| `SESSION_ENCRYPT` | `false` | Enkripsi payload sesi |
| `SESSION_PATH` | `/` | Path cookie sesi |
| `SESSION_DOMAIN` | `null` | Domain cookie |
| `BROADCAST_CONNECTION` | `log` | Driver broadcast |
| `FILESYSTEM_DISK` | `local` | Disk default; upload kamar memakai disk `public` |
| `QUEUE_CONNECTION` | `database` | Driver antrean (belum ada job aplikasi) |
| `CACHE_STORE` | `database` | Driver cache |
| `MEMCACHED_HOST` | `127.0.0.1` | Host Memcached (bila dipakai) |
| `REDIS_CLIENT` / `REDIS_HOST` / `REDIS_PASSWORD` / `REDIS_PORT` | `phpredis` / `127.0.0.1` / `null` / `6379` | Konfigurasi Redis (bila dipakai) |
| `MAIL_MAILER` | `log` | Pengiriman email default ditulis ke log |
| `MAIL_SCHEME` / `MAIL_HOST` / `MAIL_PORT` | `null` / `127.0.0.1` / `2525` | Konfigurasi SMTP |
| `MAIL_USERNAME` / `MAIL_PASSWORD` | `null` | Kredensial SMTP |
| `MAIL_FROM_ADDRESS` | `"hello@example.com"` | Alamat pengirim |
| `MAIL_FROM_NAME` | `"${APP_NAME}"` | Nama pengirim |
| `AWS_*` | kosong/default | Konfigurasi S3 (tidak dipakai secara default) |

### Google OAuth

| Variabel | Default | Keterangan |
| --- | --- | --- |
| `GOOGLE_CLIENT_ID` | kosong | Client ID Google Cloud OAuth |
| `GOOGLE_CLIENT_SECRET` | kosong | Client Secret Google Cloud OAuth |
| `GOOGLE_REDIRECT_URI` | `"${APP_URL}/auth/google/callback"` | Harus terdaftar sebagai Authorized redirect URI di Google Cloud Console |

Konfigurasi dibaca melalui `config/services.php` (`google.client_id`, `google.client_secret`, `google.redirect`). Bila kredensial kosong, tombol login Google menghasilkan pesan "Login Google belum dikonfigurasi."

### Midtrans

| Variabel | Default | Keterangan |
| --- | --- | --- |
| `MIDTRANS_SERVER_KEY` | kosong | Server Key Midtrans; wajib untuk checkout dan verifikasi webhook |
| `MIDTRANS_CLIENT_KEY` | kosong | Client Key; tersedia di config, tetapi alur checkout server-side saat ini hanya memakai server key dan redirect Snap |
| `MIDTRANS_IS_PRODUCTION` | `false` | `false` = sandbox (`app.sandbox.midtrans.com`), `true` = production (`app.midtrans.com`) |

Konfigurasi dibaca melalui `config/services.php` (`midtrans.server_key`, `midtrans.client_key`, `midtrans.is_production`). Atur URL notifikasi pembayaran Midtrans ke `{APP_URL}/midtrans/notifications`.

### Variabel Lain

| Variabel | Keterangan |
| --- | --- |
| `PASSKEYS_USER_HANDLE_SECRET` | Opsional, dibaca `config/fortify.php`; default memakai `APP_KEY` |
| `APP_KEY` | Wajib; juga dipakai sebagai fallback secret passkey |
| `PUSHER_*`, `VITE_*` lain | Tidak didefinisikan di `.env.example`; hanya `VITE_APP_NAME` yang ada |

Catatan konfigurasi:

- `config/fortify.php` mengatur `relying_party_id` dari host `APP_URL`, `allowed_origins` dari `APP_URL`, dan timeout passkey 60.000 ms. Pastikan `APP_URL` benar (HTTPS di produksi) agar passkey berfungsi.
- Fitur Fortify aktif: registrasi, reset password, verifikasi email, 2FA (`confirm => true`, `confirmPassword => true`), dan passkey (`confirmPassword => true`).
- Setelah mengubah `.env` di server, jalankan `php artisan config:cache` (atau `config:clear` saat pengembangan).

---

## M. Keamanan

### Autentikasi

- Autentikasi berbasis sesi Laravel Fortify dengan guard `web`.
- Password di-hash melalui cast `hashed` pada model `User`; `APP_KEY` wajib diisi.
- `User` mengimplementasikan `MustVerifyEmail`; route reservasi dan beberapa halaman pengaturan membutuhkan middleware `verified`.
- Registrasi publik selalu membuat role `guest` melalui `CreateNewUser`.
- Login Google hanya menerima email valid dengan klaim verifikasi Google bernilai true; state OAuth yang kedaluwarsa ditangani.
- 2FA (TOTP) dikonfirmasi terlebih dahulu sebelum aktif dan dilindungi rate limit serta `password.confirm` untuk pengelolaan.
- Passkey (WebAuthn) tersedia untuk login dan pengelolaan akun; `relying_party_id` dan `allowed_origins` diturunkan dari `APP_URL`.
- Logout menginvalidasi sesi dan meregenerasi token CSRF; login Google meregenerasi sesi setelah `Auth::login`.

### Otorisasi

- Middleware `EnsureUserHasRole` membatasi route berdasarkan role; `role:staff` meloloskan staff dan admin, `role:admin` hanya admin.
- Pemeriksaan kepemilikan data dilakukan eksplisit:
  - `ReservationController@show` dan `cancel`: pemilik, staf, atau admin; selain itu 403.
  - `PaymentController@authorizeReservation`: pemilik, staf, atau admin; selain itu 403.
- Route admin dikelompokkan dengan prefix `/admin` dan middleware `role:admin`; route laporan dan manajemen reservasi memakai `role:staff`.
- Staf tidak dapat mengakses CRUD kamar, fasilitas, atau pengguna (403).
- Tamu yang mengakses dashboard dialihkan ke halaman kamar, bukan diberi data dashboard.

### Proteksi Web

- CSRF middleware aktif untuk seluruh route `web`; pengecualian hanya `POST /midtrans/notifications` karena webhook dipanggil server Midtrans.
- Webhook diamankan dengan verifikasi signature SHA-512 (`hash_equals`) dan pencocokan nominal terhadap data pembayaran.
- Validasi input dilakukan di controller dengan aturan tipe, panjang, rentang, enum, dan keberadaan relasi.
- Mass assignment dibatasi melalui `$fillable` (Room, Reservation, Payment, Facility, Testimonial) atau atribut `#[Fillable]` dan `#[Hidden]` pada `User`.
- Query Eloquent memakai parameter binding; satu-satunya `whereRaw` adalah `LOWER(email) = ?` dengan binding.
- Header keamanan standar Laravel dapat ditambahkan di web server/reverse proxy; aplikasi tidak memiliki konfigurasi CSP kustom.

### Rate Limiting

| Limiter | Batas | Kunci | Cakupan |
| --- | --- | --- | --- |
| `login` | 5/menit | lowercase email + IP | `POST /login` |
| `two-factor` | 5/menit | ID login pada sesi | `POST /two-factor-challenge` |
| `passkeys` | 10/menit | credential ID atau session ID + IP | Operasi passkey |
| Testimoni | 5/menit | Middleware `throttle:5,1` | `POST /testimoni` |
| Reset password/verifikasi (Fortify) | 6/menit | Vendor | `POST /forgot-password`, `POST /email/verification-notification` |

### Integritas Transaksi dan Race Condition

- Pembuatan reservasi mengunci baris kamar (`lockForUpdate`), memeriksa status dan bentrok di dalam transaksi database, lalu membuat reservasi dan pembayaran awal.
- Pembatalan mengunci baris kamar dan reservasi sebelum mengubah status.
- Checkout Midtrans menyimpan `midtrans_order_id` dan pembayaran dalam transaksi dengan row lock.
- Webhook Midtrans mengunci baris pembayaran dan reservasi sebelum memperbarui status, serta mencegah penurunan status dari `paid`/`refunded`.
- Tidak ada job antrean yang memproses pembayaran; seluruh pembaruan status berasal dari request webhook.

### Keamanan File dan Rahasia

- Validasi unggahan gambar kamar: `image`, mimes jpg/jpeg/png/webp, maks 5 MB; disimpan di disk `public` folder `rooms/`.
- Penghapusan gambar hanya dilakukan untuk path yang berawalan `rooms/`; URL eksternal dan aset `images/` tidak disentuh.
- Kredensial (`APP_KEY`, `MIDTRANS_SERVER_KEY`, `GOOGLE_CLIENT_SECRET`, password database) hanya dibaca dari `.env`; `.env` tidak boleh di-commit.
- Akun demo yang dibuat seeder hanya untuk pengembangan; ganti kredensial atau hapus akun tersebut sebelum produksi. Nilai password demo tidak dipublikasikan di dokumentasi ini.
- `APP_DEBUG` harus `false` di produksi; `DB::prohibitDestructiveCommands` aktif saat `APP_ENV=production`.
- Password default di produksi: minimal 12 karakter, campuran huruf besar/kecil, huruf, angka, simbol, dan tidak ada di daftar kebocoran.

### Catatan Keterbatasan Keamanan

- Tidak ada audit log, deteksi ancaman, atau pencatatan aktivitas admin.
- Tidak ada verifikasi ulang password untuk aksi sensitif admin (hanya halaman keamanan akun yang memakai `password.confirm`).
- Testimoni publik tidak dimoderasi.
- Tidak ada enkripsi kolom khusus untuk data pribadi di database.
- `whatsapp_logs` belum dipakai; tidak ada pengiriman pesan nyata.
- Webhook tidak memakai IP allowlist; perlindungan bergantung pada signature dan nominal.

---

## N. Pengujian dan Kualitas Kode

### Test Suite

- Framework: PHPUnit `^12.5.23` dengan `tests/TestCase.php`.
- Jumlah file test: **20 file** (19 di `tests/Feature`, 1 di `tests/Unit`).
- Jumlah method test: **98 method** (`public function test_*`).
- Konfigurasi `phpunit.xml`:
  - `APP_ENV=testing`
  - `DB_CONNECTION=sqlite`, `DB_DATABASE=:memory:`
  - `BCRYPT_ROUNDS=4`, `CACHE_STORE=array`, `SESSION_DRIVER=array`, `QUEUE_CONNECTION=sync`, `MAIL_MAILER=array`
  - Dua test suite: `Unit` (`tests/Unit`) dan `Feature` (`tests/Feature`).

### Cakupan File Test

| File | Fokus |
| --- | --- |
| `tests/Feature/Admin/FacilityCrudTest.php` | Halaman fasilitas, create/update/delete, cascade pivot, akses non-admin |
| `tests/Feature/Admin/ReservationManagementTest.php` | Manajemen status reservasi oleh staf/admin |
| `tests/Feature/Admin/RevenueReportTest.php` | Filter laporan dan ekspor CSV |
| `tests/Feature/Admin/RoomCrudTest.php` | Form kamar, create/update/delete, gambar, fasilitas, akses admin |
| `tests/Feature/Admin/UserCrudTest.php` | CRUD pengguna, proteksi hapus, akses admin |
| `tests/Feature/Auth/AuthenticationTest.php` | Login/logout |
| `tests/Feature/Auth/EmailVerificationTest.php` | Verifikasi email |
| `tests/Feature/Auth/PasswordConfirmationTest.php` | Konfirmasi password |
| `tests/Feature/Auth/PasswordResetTest.php` | Lupa dan reset password |
| `tests/Feature/Auth/RegistrationTest.php` | Registrasi |
| `tests/Feature/Auth/TwoFactorChallengeTest.php` | Tantangan 2FA |
| `tests/Feature/DashboardTest.php` | Akses dan tampilan dashboard |
| `tests/Feature/ExampleTest.php` | Contoh feature test |
| `tests/Feature/GuestNavigationTest.php` | Navigasi halaman publik/tamu |
| `tests/Feature/MidtransPaymentTest.php` | Checkout dan webhook Midtrans (HTTP di-fake) |
| `tests/Feature/ReservationBookingTest.php` | Pemesanan, validasi, bentrok, pembatalan |
| `tests/Feature/TestimonialTest.php` | Pengiriman testimoni |
| `tests/Feature/Settings/ProfileUpdateTest.php` | Update profil dan hapus akun |
| `tests/Feature/Settings/SecurityTest.php` | Keamanan akun (password, 2FA, passkey) |
| `tests/Unit/ExampleTest.php` | Contoh unit test |

### Menjalankan Test dan Pemeriksaan

```bash
# Hanya PHPUnit
php artisan test

# Alur lengkap: config clear, cek format, analisis statis, test
composer test

# Cek format saja
composer lint:check

# Format otomatis
composer lint

# Analisis statis
composer types:check

# Script CI
composer ci:check
```

Definisi script di `composer.json`:

- `test`: `config:clear --ansi` → Pint `--test` → PHPStan → `php artisan test`.
- `ci:check`: menjalankan `@test`.
- `lint`: `pint --parallel`; `lint:check`: `pint --parallel --test` dengan preset `laravel` (`pint.json`).
- `types:check`: `phpstan analyse` dengan Larastan level **7** untuk path `app/`, `bootstrap/app.php`, `config/`, `database/`, `routes/` (`phpstan.neon`).

### CI

`.github/workflows/tests.yml`:

- Trigger: push ke branch `main` dan semua pull request.
- Runner `ubuntu-latest`, PHP 8.3, Composer v2, Node 22.
- Langkah: checkout → setup PHP → setup Node → `composer setup` → `composer ci:check`.
- Izin workflow dibatasi `contents: read` dan checkout tidak menyimpan kredensial.

> Jalankan `php artisan test` secara lokal atau lewat CI untuk memverifikasi status kelulusan terbaru. README ini tidak mengklaim persentase coverage karena tidak ada konfigurasi coverage pada proyek.

---

## O. Deployment

### Checklist Konfigurasi Produksi

1. Salin `.env.example` ke `.env`, lalu isi:
   - `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL=https://domain-anda`.
   - `APP_KEY` hasil `php artisan key:generate` (lakukan sebelum data terenkripsi/sesi produksi dibuat).
   - Kredensial database produksi (MySQL/PostgreSQL disarankan) atau path SQLite yang dapat ditulis.
   - `SESSION_SECURE_COOKIE=true` (bila memakai HTTPS) dan `SESSION_DRIVER=database` atau Redis.
   - `MAIL_MAILER=smtp` beserta kredensial SMTP agar email verifikasi/reset benar-benar terkirim.
   - `MIDTRANS_SERVER_KEY`, `MIDTRANS_CLIENT_KEY`, `MIDTRANS_IS_PRODUCTION=true`.
   - `GOOGLE_CLIENT_ID`, `GOOGLE_CLIENT_SECRET`, `GOOGLE_REDIRECT_URI=https://domain-anda/auth/google/callback`.
2. Pastikan `APP_URL` memakai HTTPS dan domain cocok untuk passkey (`relying_party_id`).
3. Ganti/hapus akun demo dan password default.

### Langkah Build dan Rilis

```bash
composer install --no-dev --optimize-autoloader
npm ci
npm run build
php artisan migrate --force
php artisan storage:link
php artisan optimize
```

Catatan:

- Jangan jalankan `migrate:fresh` di produksi; `AppServiceProvider` memblokir perintah destruktif saat production.
- `db:seed --force` hanya untuk inisialisasi awal atau kebutuhan data contoh; seeder membuat akun demo dan 28 kamar sehingga pertimbangkan sebelum menjalankannya di produksi.
- `php artisan optimize` menjalankan cache konfigurasi, event, route, dan view. Setelah mengubah `.env`, jalankan ulang `php artisan optimize` (atau `config:cache`).
- Konfigurasi `storage/` dan `bootstrap/cache/` harus dapat ditulis oleh user web server.
- Document root web server harus diarahkan ke folder `public/`.

### Web Server

- Gunakan Nginx/Apache dengan PHP-FPM, root ke `public/`, dan rewrite semua request non-file ke `public/index.php`.
- Aktifkan HTTPS; cookie sesi aman dan WebAuthn/passkey membutuhkan origin yang benar.
- Contoh Nginx (ringkas):

```nginx
server {
    listen 443 ssl;
    server_name domain-anda;
    root /var/www/penginapan-anisa/public;

    index index.php;
    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        include fastcgi_params;
        fastcgi_pass unix:/run/php/php8.3-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```

### Midtrans dan Google di Produksi

- Atur Notification URL Midtrans ke `https://domain-anda/midtrans/notifications` untuk status pembayaran.
- Pastikan `MIDTRANS_SERVER_KEY` yang dipakai adalah server key environment yang sesuai (`is_production`).
- Daftarkan redirect URI Google `https://domain-anda/auth/google/callback` di Google Cloud Console.
- Login Google membutuhkan email terverifikasi dari Google; pastikan consent screen dan domain aplikasi sudah benar.

### Antrean, Scheduler, dan Cache

- `QUEUE_CONNECTION=database` secara default; saat ini tidak ada job aplikasi yang di-dispatch, sehingga worker tidak wajib. Bila nanti ada job, jalankan `php artisan queue:work --tries=3` dengan supervisor/systemd.
- Tidak ada tugas terjadwal aplikasi yang terdaftar; `routes/console.php` hanya berisi default Laravel.
- Untuk performa, gunakan cache database/Redis dan `php artisan optimize` setelah deploy.

### Backup dan Pemantauan

- Backup rutin database (file SQLite atau dump MySQL/PostgreSQL) dan folder `storage/app/public`.
- Pantau `storage/logs/laravel.log`; log Midtrans gagal checkout ditulis dengan konteks `order_id`.
- Pantau endpoint health `/up`.
- Pertimbangkan rotasi log dan pemantauan error eksternal.

---

## P. Troubleshooting

| Gejala | Kemungkinan Penyebab | Solusi |
| --- | --- | --- |
| `419 Page Expired` saat submit form | Sesi/CSRF kedaluwarsa atau tabel `sessions` belum ada | Jalankan `php artisan migrate`, cek `SESSION_DRIVER`, refresh halaman, pastikan cookie aktif. Webhook Midtrans tidak terkena CSRF |
| `could not find driver` | Ekstensi PDO untuk database belum aktif | Aktifkan `pdo_sqlite` (default) atau `pdo_mysql` di `php.ini`, restart web server/PHP-FPM |
| `Database file at path ... does not exist` | File `database/database.sqlite` belum dibuat | Buat file kosong di `database/database.sqlite` atau jalankan `composer setup`; pastikan path dapat ditulis |
| `Vite manifest not found at public/build/manifest.json` | Aset belum dibangun | `npm install` lalu `npm run build` (atau `npm run dev` saat pengembangan) |
| Perubahan `.env` tidak terbaca | Konfigurasi ter-cache | `php artisan config:clear` atau `php artisan optimize:clear`; di produksi jalankan ulang `php artisan optimize` |
| `Class "..." not found` atau route lama terbaca | Cache route/config/view | `php artisan optimize:clear` lalu `composer dump-autoload` bila perlu |
| Pesan "Pembayaran online belum dikonfigurasi..." | `MIDTRANS_SERVER_KEY` kosong | Isi `MIDTRANS_SERVER_KEY` (dan `MIDTRANS_CLIENT_KEY`) di `.env`, lalu `php artisan config:clear` |
| Checkout gagal "Pembayaran belum dapat diproses oleh Midtrans..." | Koneksi ke Midtrans gagal, kredensial salah, atau `MIDTRANS_IS_PRODUCTION` tidak sesuai | Cek `storage/logs/laravel.log` pada konteks `order_id`; cocokkan server key sandbox/production dan koneksi internet server |
| Webhook dibalas `403 Signature notifikasi Midtrans tidak valid.` | `MIDTRANS_SERVER_KEY` berbeda dengan yang dipakai Midtrans, atau payload tidak asli | Samakan server key environment, pastikan URL notifikasi benar, kirim ulang notifikasi dari dashboard Midtrans |
| Webhook dibalas `403 Nominal notifikasi Midtrans tidak sesuai.` | `gross_amount` berbeda dari `payments.amount` (pembulatan/order salah) | Periksa transaksi Midtrans dan nominal reservasi; jangan edit nominal manual tanpa menyesuaikan pembayaran |
| `409` saat checkout | Reservasi `cancelled` atau `payment_status = paid` | Gunakan reservasi aktif yang belum lunas; buat reservasi baru bila perlu |
| Tombol login Google error "Login Google belum dikonfigurasi." | `GOOGLE_CLIENT_ID`/`GOOGLE_CLIENT_SECRET` kosong | Isi kredensial OAuth dan `php artisan config:clear` |
| Login Google gagal "Sesi login Google sudah kedaluwarsa..." | State OAuth tidak cocok/kedaluwarsa | Ulangi login dari halaman login; pastikan `APP_URL` dan `GOOGLE_REDIRECT_URI` konsisten serta cookie sesi berfungsi |
| Login Google gagal "email terverifikasi yang valid" | Akun Google tidak mengirim email terverifikasi | Gunakan akun Google dengan email terverifikasi atau daftar manual |
| Passkey tidak bisa didaftarkan/dipakai | Domain/origin tidak cocok dengan `APP_URL`, bukan HTTPS, atau migrasi `passkeys` belum jalan | Pastikan `APP_URL` sesuai domain HTTPS, jalankan `php artisan migrate`, dan browser mendukung WebAuthn |
| Gambar kamar unggahan tidak tampil (404) | Symlink storage belum dibuat atau `APP_URL` salah | Jalankan `php artisan storage:link`; cek file ada di `storage/app/public/rooms/` |
| Email verifikasi/reset tidak terkirim | `MAIL_MAILER=log` (default) | Untuk produksi atur SMTP di `.env`; untuk pengembangan lihat tautan di `storage/logs/laravel.log` |
| Laporan pendapatan kosong | Belum ada pembayaran `paid` pada rentang `updated_at`, atau webhook belum diterima | Pastikan pembayaran berstatus `paid`, sesuaikan rentang tanggal, dan cek notifikasi Midtrans |
| `403 Akses ditolak untuk role ini.` | Role pengguna tidak sesuai middleware route | Periksa `users.role`; staf boleh `/admin/reservasi` dan laporan, tetapi CRUD kamar/fasilitas/pengguna hanya admin |
| Tamu melihat halaman kamar saat membuka `/dashboard` | Perilaku yang disengaja: tamu dialihkan ke `rooms.index` | Gunakan akun staff/admin untuk dashboard |
| `Permission denied` pada `storage/` atau `bootstrap/cache/` | Izin direktori kurang | Berikan kepemilikan/tulis ke user web server (mis. `www-data`) |
| Test gagal karena database | PHPUnit memakai SQLite in-memory; ekstensi atau config ter-cache | Aktifkan `pdo_sqlite`, jalankan `php artisan config:clear`, ulangi `php artisan test` |
| Migrasi gagal karena `billing_customers` | Menjalankan ulang migration di database yang sudah pernah maju | Gunakan `php artisan migrate --force` pada database yang konsisten; untuk reset lokal gunakan `php artisan migrate:fresh --seed` |
| Seeder kamar terlihat dobel | Data lama dengan nama/slug berbeda dari seeder | Seeder mencari slug `kamar-01`…`kamar-28`; bersihkan data lama secara manual atau reset lokal dengan `migrate:fresh --seed` |

---

## Q. Status Pengembangan

### Status per Modul

Kode dan dokumentasi tidak menetapkan label roadmap/status sprint. Tidak ditemukan daftar fitur yang secara eksplisit ditandai "sedang dikembangkan" atau "direncanakan"; status `Stub`/`Belum terpakai` di bawah adalah deskripsi kondisi implementasi, bukan klaim roadmap.

| Modul | Status | Catatan |
| --- | --- | --- |
| Beranda publik dan testimoni | Terimplementasi | Testimoni tampil langsung tanpa moderasi |
| Pencarian dan detail kamar | Terimplementasi | Filter `room_count` divalidasi tetapi belum dipakai |
| Reservasi dan cek bentrok | Terimplementasi | Reservasi langsung `confirmed`; pembayaran awal `pending` |
| Pembayaran Midtrans | Terimplementasi | Butuh kredensial Midtrans; Snap redirect + webhook |
| Pembatalan reservasi | Terimplementasi | Mengubah reservasi dan pembayaran menjadi `cancelled`; tidak memanggil API Midtrans |
| Autentikasi Fortify (login, registrasi, reset password, verifikasi email) | Terimplementasi | View kustom tersedia |
| 2FA dan passkey | Terimplementasi | Konfirmasi password diperlukan untuk pengelolaan |
| Login Google | Terimplementasi | Butuh kredensial Google Cloud OAuth |
| Pengaturan profil, keamanan, tampilan | Terimplementasi | Livewire + Flux |
| Dashboard operasional | Terimplementasi | Metrik dihitung di controller; okupansi dihitung di view |
| Manajemen reservasi staf/admin | Terimplementasi | Ubah status dengan cek bentrok |
| Laporan pendapatan dan ekspor CSV | Terimplementasi | Hanya pembayaran `paid` berdasarkan `updated_at` |
| CRUD kamar admin | Terimplementasi | Tarif menginap otomatis; input fasilitas belum ada di form |
| CRUD fasilitas admin | Terimplementasi | Hapus fasilitas menghapus pivot |
| CRUD pengguna admin | Terimplementasi | Proteksi hapus akun sendiri dan pengguna dengan reservasi |
| Notifikasi WhatsApp | Stub | `WhatsAppService` hanya mengembalikan status `queued` |
| Log WhatsApp (`whatsapp_logs`) | Belum terpakai | Tidak ada model/kode yang menulis atau membaca |
| REST API | Tidak ada | Hanya route web dan webhook JSON |
| Job antrean dan scheduler | Tidak ada job aplikasi | `QUEUE_CONNECTION=database` tersedia tetapi belum dipakai |
| Moderasi testimoni, refund manual, audit log, pengaturan sistem global | Tidak ada | Tidak ditemukan route/controller/view/model |
| CRUD tarif dan CRUD pelanggan khusus | Tidak ada | Tarif berupa konstanta `Room::RATES`; pelanggan dikelola lewat pengguna |
| Halaman admin pembayaran | Tidak ada | Status pembayaran tampil di reservasi; pembaruan dari webhook |

### Ketidaksesuaian dan Catatan Penting

1. **Jumlah kamar seeder:** kode `DatabaseSeeder` membuat **6 kamar AC + 22 kamar kipas angin = 28 kamar**. Referensi eksternal/brief yang menyebut 7 AC + 21 kipas tidak sesuai dengan kode; kode dan seeder adalah sumber kebenaran.
2. **Jumlah file activity diagram:** `docs/activity-diagram/README.md` menyebut 45 file `.puml`; direktori sebenarnya berisi 46 file `.puml` (45 diagram per proses di `tamu/`, `staf/`, `admin/` ditambah `lengkap.puml`).
3. **Dokumentasi activity diagram sebagian tertinggal dari kode:**
   - README activity menyebut penghapusan fasilitas ditolak bila masih dipakai kamar; kode `FacilityController@destroy` mengizinkan penghapusan dan menghapus baris pivot (test `FacilityCrudTest` memverifikasi hal ini).
   - README activity menyebut dashboard memiliki filter tanggal; `AdminController@dashboard` tidak menerima filter tanggal.
   - README activity menyebut daftar kamar admin 15 per halaman; kode memakai paginasi 12.
   - README activity menyebut pemetaan status Midtrans lain selain `settlement`/`capture`/`pending`/`cancel` menjadi `pending`; kode saat ini juga memetakan `expire`, `deny`, dan `refund`/`partial_refund`.
   - README activity menyebut status pembayaran hanya `pending`, `paid`, `cancelled`; kode juga memakai `expired`, `failed`, dan `refunded`.
   - README activity menyebut dashboard staf memuat filter pendapatan; saat ini ringkasan pendapatan hanya bulan berjalan dan laporan terpisah di `/admin/laporan-pendapatan`.
4. **Input fasilitas kamar:** `Admin\RoomController` menerima dan menyinkronkan `facility_ids`, dan test `RoomCrudTest` memverifikasi field `name="facility_ids[]"` tidak dirender pada form. Artinya fasilitas kamar belum dapat dipilih lewat UI meskipun backend mendukung.
5. **`room_count`** pada filter kamar publik sudah divalidasi (1–10) tetapi tidak digunakan untuk membatasi jumlah kamar.
6. **`is_featured`** tersedia di schema, model, filter admin, dan form, tetapi beranda memakai dua opsi tipe kamar tetap dan tidak membaca `is_featured`.
7. **`MIDTRANS_CLIENT_KEY`** ada di `.env.example` dan `config/services.php`, tetapi tidak dipakai dalam alur server-side saat ini.
8. **`billing_customers`** sudah di-drop melalui migration, tetapi file migration pembuatan/penghapusan dan direktori kosong `resources/views/admin/billing/` masih ada.
9. **Peran tamu tidak dipaksakan middleware `role:guest`;** halaman tamu publik dan reservasi mengandalkan `auth`, `verified`, serta pemeriksaan kepemilikan.
10. **Tidak ada transisi status ketat** pada reservasi maupun pembayaran; validasi nilai dan aturan perlindungan dilakukan di controller dan service.
11. **Tidak ada soft delete** pada seluruh model; penghapusan permanen dengan aturan proteksi di controller.
12. **Dokumentasi ERD** mencatat 17 tabel aktif dan 128 kolom, dengan `payments` sebagai relasi 1:N secara fisik serta `sessions.user_id` tanpa FK fisik.

### Dokumentasi Diagram yang Tersedia

| Dokumen | Lokasi | Isi |
| --- | --- | --- |
| Activity diagram | `docs/activity-diagram/` | 45 diagram PlantUML per proses (22 tamu, 6 staf, 17 admin) + `lengkap.puml` + README |
| Use case diagram | `docs/use-case/` | Diagram lengkap dan per aktor (Tamu, Staf, Admin), PlantUML + PNG + README |
| ERD notasi Chen | `docs/erd/` | ERD lengkap 17 entitas + 7 modul dalam DOT, PlantUML, SVG, PNG + README |
| Class diagram | `docs/class-diagram/` | 27 kelas, asosiasi, dependency dalam PlantUML, SVG, PNG, draw.io + README |
| Diagram UML draw.io | `docs/uml/` | Activity diagram, class diagram (beberapa versi), 45 diagram fitur (.drawio + .png) |
| ERD draw.io | `database/erd-penginapan-anisa.drawio` | ERD interaktif draw.io |

### Ringkasan Akhir

Sistem Penginapan Anisa adalah aplikasi reservasi penginapan monolitik Laravel 13 dengan **3 peran** (`admin`, `staff`, `guest`), **28 kamar** (6 AC dan 22 kipas angin) dengan tarif tetap per tipe dan durasi, **17 tabel aktif**, serta modul utama:

- publik: beranda, pencarian/detail kamar, testimoni;
- tamu: autentikasi (Fortify, 2FA, passkey, Google), reservasi, pembayaran Midtrans, pembatalan, pengaturan akun;
- staf: dashboard, manajemen reservasi, laporan pendapatan CSV;
- admin: seluruh kemampuan staf ditambah CRUD kamar, fasilitas, dan pengguna.

Diagram yang ditambahkan/disediakan di repositori mencakup **45 activity diagram** per proses, **use case** lengkap dan per aktor, **ERD Chen** lengkap 17 entitas beserta 7 modul, **class diagram 27 kelas**, dan **45 diagram fitur draw.io**. Ketidaksesuaian utama yang perlu diketahui: seeder membuat 6 AC + 22 kipas (bukan 7 + 21), beberapa catatan di README activity diagram sudah tertinggal dari kode (penghapusan fasilitas, paginasi kamar admin, filter tanggal dashboard, pemetaan status Midtrans), input `facility_ids` belum ada di form kamar meskipun backend mendukung, `room_count` belum dipakai, `is_featured` belum dipakai beranda, `MIDTRANS_CLIENT_KEY` belum dipakai, `WhatsAppService` masih stub, dan tabel `whatsapp_logs` belum terpakai. Fitur yang tidak ada: API, moderasi testimoni, refund manual, audit log, pengaturan sistem global, CRUD tarif/pelanggan, job antrean/scheduler, dan soft delete.
