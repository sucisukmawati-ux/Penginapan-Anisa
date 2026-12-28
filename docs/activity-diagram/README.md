# Dokumentasi Activity Diagram

**Sistem Informasi Reservasi Penginapan Anisa**

Dokumentasi ini berisi kumpulan *activity diagram* PlantUML yang disusun langsung dari pembacaan kode sumber aplikasi (routes, controller, service, model, middleware, migration, seeder, dan Blade view). Tidak ada kode aplikasi yang diubah.

- Jumlah diagram: **45 file `.puml`**
- File gabungan: **`lengkap.puml`** (45 diagram dalam satu file)
- Kelompok: `tamu/` (22), `staf/` (6), `admin/` (17)
- Notasi: swimlane vertikal **Aktor** dan **Sistem**; diagram tertentu menambahkan lane eksternal **Midtrans** atau **Google**
- Format: PlantUML (`@startuml` ... `@enduml`), siap dirender ke PNG/SVG

---

## 1. Ringkasan

Aplikasi memiliki tiga peran pengguna: `admin`, `staff` (resepsionis), dan `guest` (tamu). Middleware `role:staff` meloloskan staf dan admin, sedangkan `role:admin` hanya meloloskan admin. Halaman tamu bersifat publik, sedangkan dashboard, reservasi, dan pengaturan memerlukan autentikasi (sebagian juga verifikasi email).

Activity diagram dibuat per halaman/proses yang benar-benar ada pada kode. Setiap diagram memakai gaya yang konsisten: lane aktor `#EAF3FB`, lane sistem `#F3F4F6`, lane eksternal `#FFF4E5`, aktivitas putih dengan sudut membulat, serta node start/stop hitam.

---

## 2. Daftar Halaman dan Proses yang Dikenali

### 2.1 Tamu (publik dan pengguna login)

| Halaman / Proses | Route | Keterangan |
|---|---|---|
| Beranda | `GET /` | Landing page, testimoni, ringkasan kamar tersedia |
| Daftar dan pencarian kamar | `GET /kamar` | Filter tipe, durasi, tanggal; ketersediaan |
| Detail kamar | `GET /kamar/{room:slug}` | Fasilitas, tarif, jadwal terisi, form reservasi |
| Proses reservasi | `POST /reservasi` | Validasi, cek konflik, simpan reservasi + pembayaran |
| Pembayaran Midtrans | `POST /reservasi/{reservation}/checkout` | Membuat/melanjutkan transaksi Snap |
| Callback Midtrans | `POST /midtrans/notifications` | Verifikasi signature dan pembaruan status |
| Riwayat reservasi | `GET /reservasi` | Daftar reservasi milik pengguna |
| Detail reservasi | `GET /reservasi/{reservation}` | Detail + status pembayaran, aksi bayar/batal |
| Pembatalan reservasi | `POST /reservasi/{reservation}/cancel` | Ubah status menjadi `cancelled` |
| Kirim testimoni | `POST /testimoni` | Validasi dan simpan testimoni (throttle 5/menit) |
| Login / Registrasi | Fortify | Login, register, verifikasi email, 2FA |
| Lupa / reset sandi | Fortify | Permintaan tautan dan reset kata sandi |
| Login Google | `/auth/google`, `/auth/google/callback` | OAuth Google |
| Pengaturan profil | `GET/PATCH /settings/profile` | Nama, email, hapus akun |
| Pengaturan keamanan | `/settings/security` | Password, 2FA, passkey |
| Pengaturan tampilan | `/settings/appearance` | Tema terang/gelap/sistem |

### 2.2 Staf / Resepsionis

| Halaman / Proses | Route | Keterangan |
|---|---|---|
| Login staf | `GET/POST /login` | Login bersama, redirect sesuai peran |
| Dashboard staf | `GET /dashboard` | Ringkasan operasional dan pendapatan |
| Daftar reservasi | `GET /admin/reservasi` | Seluruh reservasi, 10 per halaman |
| Detail reservasi | `GET /reservasi/{reservation}` | Staf/admin/pemilik boleh melihat |
| Ubah status reservasi | `PATCH /admin/reservasi/{reservation}/status` | `pending`, `confirmed`, `checked_in`, `checked_out`, `cancelled` |
| Unduh laporan pendapatan | `GET /admin/laporan-pendapatan` | CSV pembayaran lunas |

### 2.3 Admin / Pemilik

| Halaman / Proses | Route | Keterangan |
|---|---|---|
| Login admin | `GET/POST /login` | Login bersama, redirect sesuai peran |
| Dashboard admin | `GET /admin/dashboard` | Metrik, pendapatan, ketersediaan, reservasi terbaru |
| Data kamar | `GET /admin/kamar` | Daftar kamar + jumlah reservasi |
| Tambah / edit kamar | `GET/POST/PUT /admin/kamar` | CRUD kamar dan sinkron fasilitas |
| Hapus kamar | `DELETE /admin/kamar/{room}` | Ditolak bila masih punya reservasi |
| Data fasilitas | `GET /admin/fasilitas` | Daftar fasilitas |
| Tambah / edit / hapus fasilitas | `/admin/fasilitas` | CRUD fasilitas |
| Data reservasi | `GET /admin/reservasi` | Seluruh reservasi |
| Ubah status reservasi | `PATCH /admin/reservasi/{reservation}/status` | Sama seperti staf |
| Data pengguna | `GET /admin/pengguna` | Daftar pengguna + jumlah reservasi |
| Tambah / edit / hapus pengguna | `/admin/pengguna` | CRUD pengguna, dengan pengaman |
| Pengaturan akun | `/settings/*` | Profil, keamanan, tampilan |

---

## 3. Daftar Diagram dan Aktor

### 3.1 Tamu — `docs/activity-diagram/tamu/`

| File | Judul | Aktor / Lane |
|---|---|---|
| `01-beranda.puml` | Beranda Penginapan Anisa | Tamu, Sistem |
| `02-cari-kamar.puml` | Daftar dan Pencarian Kamar | Tamu, Sistem |
| `03-detail-kamar.puml` | Detail Kamar | Tamu, Sistem |
| `04-reservasi.puml` | Proses Reservasi Kamar | Tamu, Sistem |
| `05-pembayaran.puml` | Pembayaran Reservasi melalui Midtrans | Tamu, Sistem, Midtrans |
| `06-notifikasi-midtrans.puml` | Callback Notifikasi Pembayaran Midtrans | Midtrans, Sistem |
| `07-riwayat-reservasi.puml` | Riwayat Reservasi Tamu | Tamu, Sistem |
| `08-detail-reservasi.puml` | Detail Reservasi dan Status Pembayaran | Tamu, Sistem |
| `09-pembatalan-reservasi.puml` | Pembatalan Reservasi | Tamu, Sistem |
| `10-kirim-testimoni.puml` | Pengiriman Testimoni Tamu | Tamu, Sistem |
| `11-login.puml` | Login Tamu | Tamu, Sistem |
| `12-register.puml` | Registrasi Akun Tamu | Tamu, Sistem |
| `13-login-google.puml` | Login dengan Google | Tamu, Sistem, Google |
| `14-lupa-sandi.puml` | Permintaan Lupa Kata Sandi | Tamu, Sistem |
| `15-reset-sandi.puml` | Reset Kata Sandi | Tamu, Sistem |
| `16-verifikasi-email.puml` | Verifikasi Email | Tamu, Sistem |
| `17-autentikasi-dua-faktor.puml` | Autentikasi Dua Faktor | Tamu, Sistem |
| `18-konfirmasi-sandi.puml` | Konfirmasi Kata Sandi | Tamu, Sistem |
| `19-logout.puml` | Logout Pengguna | Tamu, Sistem |
| `20-pengaturan-profil.puml` | Pengaturan Profil Pengguna | Pengguna, Sistem |
| `21-pengaturan-keamanan.puml` | Pengaturan Keamanan Akun | Pengguna, Sistem |
| `22-pengaturan-tampilan.puml` | Pengaturan Tampilan | Pengguna, Sistem |

### 3.2 Staf — `docs/activity-diagram/staf/`

| File | Judul | Aktor / Lane |
|---|---|---|
| `01-login.puml` | Login Staf / Resepsionis | Staf, Sistem |
| `02-dashboard.puml` | Dashboard Staf / Resepsionis | Staf, Sistem |
| `03-daftar-reservasi.puml` | Daftar Reservasi Staf | Staf, Sistem |
| `04-detail-reservasi.puml` | Detail Reservasi Staf | Staf, Sistem |
| `05-ubah-status-reservasi.puml` | Ubah Status Reservasi oleh Staf | Staf, Sistem |
| `06-unduh-laporan-pendapatan.puml` | Unduh Laporan Pendapatan | Staf, Sistem |

### 3.3 Admin — `docs/activity-diagram/admin/`

| File | Judul | Aktor / Lane |
|---|---|---|
| `01-login.puml` | Login Admin / Pemilik | Admin, Sistem |
| `02-dashboard.puml` | Dashboard Admin / Pemilik | Admin, Sistem |
| `03-data-kamar.puml` | Data Kamar | Admin, Sistem |
| `04-tambah-kamar.puml` | Tambah Kamar | Admin, Sistem |
| `05-edit-kamar.puml` | Edit Kamar | Admin, Sistem |
| `06-hapus-kamar.puml` | Hapus Kamar | Admin, Sistem |
| `07-data-fasilitas.puml` | Data Fasilitas | Admin, Sistem |
| `08-tambah-fasilitas.puml` | Tambah Fasilitas | Admin, Sistem |
| `09-edit-fasilitas.puml` | Edit Fasilitas | Admin, Sistem |
| `10-hapus-fasilitas.puml` | Hapus Fasilitas | Admin, Sistem |
| `11-data-reservasi.puml` | Data Reservasi Admin | Admin, Sistem |
| `12-ubah-status-reservasi.puml` | Ubah Status Reservasi oleh Admin | Admin, Sistem |
| `13-data-pengguna.puml` | Data Pengguna | Admin, Sistem |
| `14-tambah-pengguna.puml` | Tambah Pengguna | Admin, Sistem |
| `15-edit-pengguna.puml` | Edit Pengguna | Admin, Sistem |
| `16-hapus-pengguna.puml` | Hapus Pengguna | Admin, Sistem |
| `17-pengaturan-akun.puml` | Pengaturan Akun Admin | Admin, Sistem |

---

## 4. Ringkasan Alur per Halaman

### 4.1 Tamu

- **Beranda** — Sistem memuat testimoni, menghitung kamar tersedia per tipe, dan menyiapkan tarif (3 jam, setengah hari, menginap). Tamu memilih mencari kamar atau mengisi form testimoni.
- **Daftar dan Pencarian Kamar** — Filter tipe kamar, durasi, dan tanggal diproses; sistem menghitung ketersediaan tiap kamar, mengurutkan, dan menampilkan hasil atau pesan kosong.
- **Detail Kamar** — Kamar dicari berdasarkan slug; sistem memuat fasilitas, tarif, dan jadwal terisi. Tamu mengisi form reservasi atau kembali ke daftar.
- **Proses Reservasi** — Sistem memeriksa login + verifikasi email, memvalidasi data, menghitung rentang waktu, mengunci kamar, dan mengecek bentrok jadwal. Bila lolos, reservasi disimpan `confirmed`, pembayaran awal `pending`, notifikasi WhatsApp disiapkan `queued`, lalu diarahkan ke detail reservasi.
- **Pembayaran Midtrans** — Sistem mengecek akses dan konfigurasi Midtrans. Bila ada pembayaran `pending` dengan redirect URL, tamu langsung diarahkan; jika tidak, dibuat order ID baru dan transaksi Snap. Pembayaran disimpan `pending`, lalu tamu diarahkan ke halaman Midtrans.
- **Callback Notifikasi Midtrans** — Field dan signature SHA-512 divalidasi, pembayaran dicari berdasarkan order ID, nominal dicocokkan, `transaction_status` dipetakan ke status internal, lalu pembayaran dan reservasi diperbarui.
- **Riwayat Reservasi** — Menampilkan seluruh reservasi milik pengguna beserta status reservasi dan pembayaran.
- **Detail Reservasi** — Menampilkan kamar, jadwal, durasi, total, status, order ID, dan catatan; tersedia aksi bayar atau batal.
- **Pembatalan Reservasi** — Hak akses diperiksa, kamar dan reservasi dikunci, status diubah menjadi `cancelled` beserta pembayarannya.
- **Kirim Testimoni** — Nama, rating, dan ulasan divalidasi lalu disimpan (dibatasi 5 permintaan per menit).
- **Login / Registrasi / Lupa & Reset Sandi / Verifikasi Email / 2FA / Konfirmasi Sandi / Logout** — Mengikuti alur Fortify: rate limit, verifikasi kredensial, redirect 2FA, token reset, tautan verifikasi bertanda tangan, dan invalidasi sesi.
- **Login Google** — Konfigurasi OAuth dicek, tamu diarahkan ke persetujuan Google, state dan email divalidasi, pengguna dicari atau dibuat, lalu diarahkan ke 2FA atau dashboard.
- **Pengaturan Profil** — Nama/email diperbarui (email baru memicu verifikasi ulang) dan akun dapat dihapus.
- **Pengaturan Keamanan** — Wajib konfirmasi password; tersedia ubah password, kelola 2FA, dan passkey.
- **Pengaturan Tampilan** — Memilih tema terang, gelap, atau mengikuti sistem.

### 4.2 Staf

- **Login Staf** — Login bersama; sistem memeriksa peran dan mengarahkan ke dashboard yang sesuai.
- **Dashboard Staf** — Filter tanggal divalidasi, pendapatan dari pembayaran lunas dihitung, ketersediaan kamar dan reservasi bulan ini dimuat, lima reservasi terbaru ditampilkan; tersedia ubah filter, unduh CSV, atau buka daftar reservasi.
- **Daftar Reservasi** — Seluruh reservasi (pengguna, kamar, pembayaran) diambil, diurutkan terbaru, 10 per halaman, dengan status reservasi dan pembayaran; tersedia aksi ubah status.
- **Detail Reservasi** — Staf/admin/pemilik boleh melihat; sistem memuat kamar, fasilitas, pengguna, dan pembayaran, lalu menampilkan jadwal, durasi, total, status, order ID, dan catatan.
- **Ubah Status Reservasi** — Status divalidasi (`pending`, `confirmed`, `checked_in`, `checked_out`, `cancelled`), peran diperiksa, data dikunci, dan bentrok jadwal dicek bila status baru memerlukannya.
- **Unduh Laporan Pendapatan** — Periode difilter, pembayaran lunas diagregasi, lalu CSV diunduh.

### 4.3 Admin

- **Login Admin** — Login bersama dengan pemeriksaan peran admin.
- **Dashboard Admin** — Filter tanggal divalidasi, pendapatan, ketersediaan kamar, check-in hari ini, reservasi menunggu, dan reservasi bulan ini dihitung; lima reservasi terbaru dimuat. Menu master data tersedia.
- **Data Kamar** — Daftar kamar + jumlah reservasi ditampilkan (15 per halaman); aksi tambah, edit, atau hapus. Hapus ditolak bila kamar masih memiliki reservasi.
- **Tambah / Edit Kamar** — Data kamar divalidasi, disimpan/diperbarui, dan fasilitas disinkronkan.
- **Data Fasilitas** — Daftar fasilitas dengan aksi tambah, edit, dan hapus.
- **Tambah / Edit Fasilitas** — Nama, ikon, dan deskripsi divalidasi lalu disimpan.
- **Hapus Fasilitas** — Ditolak bila fasilitas masih dipakai kamar.
- **Data Reservasi Admin** — Seluruh reservasi ditampilkan dengan filter dan paginasi.
- **Ubah Status Reservasi** — Sama seperti alur staf, dengan hak akses admin.
- **Data Pengguna** — Daftar pengguna beserta jumlah reservasi (20 per halaman); aksi tambah, edit, hapus.
- **Tambah Pengguna** — Nama, email, peran, dan password divalidasi lalu akun dibuat.
- **Edit Pengguna** — Data diperbarui; password hanya diubah bila diisi.
- **Hapus Pengguna** — Ditolak untuk akun sendiri atau pengguna yang masih memiliki reservasi.
- **Pengaturan Akun Admin** — Mengarah ke pengaturan profil; admin memilih profil, keamanan (dengan konfirmasi password), atau tampilan.

---

## 5. Daftar File

```text
docs/activity-diagram/
├── README.md
├── lengkap.puml
├── tamu/
│   ├── 01-beranda.puml
│   ├── 02-cari-kamar.puml
│   ├── 03-detail-kamar.puml
│   ├── 04-reservasi.puml
│   ├── 05-pembayaran.puml
│   ├── 06-notifikasi-midtrans.puml
│   ├── 07-riwayat-reservasi.puml
│   ├── 08-detail-reservasi.puml
│   ├── 09-pembatalan-reservasi.puml
│   ├── 10-kirim-testimoni.puml
│   ├── 11-login.puml
│   ├── 12-register.puml
│   ├── 13-login-google.puml
│   ├── 14-lupa-sandi.puml
│   ├── 15-reset-sandi.puml
│   ├── 16-verifikasi-email.puml
│   ├── 17-autentikasi-dua-faktor.puml
│   ├── 18-konfirmasi-sandi.puml
│   ├── 19-logout.puml
│   ├── 20-pengaturan-profil.puml
│   ├── 21-pengaturan-keamanan.puml
│   └── 22-pengaturan-tampilan.puml
├── staf/
│   ├── 01-login.puml
│   ├── 02-dashboard.puml
│   ├── 03-daftar-reservasi.puml
│   ├── 04-detail-reservasi.puml
│   ├── 05-ubah-status-reservasi.puml
│   └── 06-unduh-laporan-pendapatan.puml
└── admin/
    ├── 01-login.puml
    ├── 02-dashboard.puml
    ├── 03-data-kamar.puml
    ├── 04-tambah-kamar.puml
    ├── 05-edit-kamar.puml
    ├── 06-hapus-kamar.puml
    ├── 07-data-fasilitas.puml
    ├── 08-tambah-fasilitas.puml
    ├── 09-edit-fasilitas.puml
    ├── 10-hapus-fasilitas.puml
    ├── 11-data-reservasi.puml
    ├── 12-ubah-status-reservasi.puml
    ├── 13-data-pengguna.puml
    ├── 14-tambah-pengguna.puml
    ├── 15-edit-pengguna.puml
    ├── 16-hapus-pengguna.puml
    └── 17-pengaturan-akun.puml
```

---

## 6. Hasil Validasi

Seluruh file telah diperiksa sintaksnya dengan PlantUML:

```powershell
$java = "C:\Users\Advan\AppData\Local\Temp\opencode\temurin21\jdk-21.0.13.1+2-jre\bin\java.exe"
$jar  = "C:\Users\Advan\AppData\Local\Temp\opencode\plantuml.jar"
$files = Get-ChildItem -Recurse "docs\activity-diagram" -Filter *.puml | ForEach-Object { $_.FullName }
& $java -jar $jar -checkonly @files
```

Hasil:

- **45 file diperiksa**
- **Exit code 0** (tidak ada error sintaks)
- Semua file berhasil dirender ke PNG pada pengujian visual
- File gabungan `lengkap.puml` juga lolos `-checkonly` dan berhasil dirender menjadi **45 halaman PNG**

Catatan tampilan: beberapa diagram dengan keputusan bercabang bersarang (mis. `tamu/04-reservasi`, `tamu/05-pembayaran`, `admin/13-data-pengguna`) menghasilkan gambar yang cukup lebar. Diagram tetap terbaca, namun sebaiknya dibuka dengan zoom atau dirender ke SVG agar tajam saat diperbesar.

---

## 7. Halaman yang Tidak Tersedia dan Catatan Implementasi

### 7.1 Halaman/proses yang tidak ada di kode

Diagram **tidak** dibuat untuk halaman berikut karena tidak ditemukan route, controller, atau view-nya:

- **Halaman pembayaran khusus admin** — status pembayaran hanya muncul di daftar/detail reservasi.
- **Halaman detail reservasi khusus admin** — admin memakai halaman detail reservasi yang sama (`/reservasi/{reservation}`) dan daftar `/admin/reservasi`.
- **Halaman pengaturan sistem global** — yang ada hanya pengaturan akun pribadi (profil, keamanan, tampilan).
- **Halaman form reservasi terpisah** — `GET /reservasi/create/{room}` hanya mengarahkan kembali ke detail kamar; form berada di halaman detail kamar.
- **Halaman informasi terpisah** — informasi penginapan menyatu di beranda.

### 7.2 Catatan Midtrans

- Tombol **Bayar** tidak langsung menandai reservasi lunas. Status lunas hanya ditetapkan dari callback Midtrans setelah signature dan nominal tervalidasi.
- Pemetaan status: `settlement` → `paid`, `capture` (fraud `accept`) → `paid`, `pending` → `pending`, `cancel` → `cancelled`; status lain diperlakukan `pending`.
- Endpoint callback dikecualikan dari CSRF (`bootstrap/app.php`).

### 7.3 Catatan WhatsApp

- `WhatsAppService::send()` hanya stub yang mengembalikan `status => queued`.
- Layanan **tidak** melakukan HTTP request ke API WhatsApp; tabel `whatsapp_logs` ada tetapi belum digunakan.
- Karena itu diagram menampilkan “Menyiapkan notifikasi WhatsApp berstatus queued”, bukan pengiriman pesan yang benar-benar selesai.

### 7.4 Ketidaksesuaian jumlah kamar

- Sesuai kode `DatabaseSeeder`, seeder membuat **28 kamar: 6 kamar AC + 22 kamar kipas angin**(nomor 1–6 AC, 7–28 kipas).
- Brief menyebut 7 kamar AC dan 21 kamar kipas; angka pada kode adalah sumber kebenaran.
- Tarif di `Room::RATES` sesuai brief:
  - Kipas: 3 jam Rp100.000, setengah hari Rp150.000, menginap Rp250.000
  - AC: 3 jam Rp150.000, setengah hari Rp200.000, menginap Rp350.000

### 7.5 Catatan status

- Status reservasi: `pending`, `confirmed`, `checked_in`, `checked_out`, `cancelled`.
- Status pembayaran: `pending`, `paid`, `cancelled`.
- Reservasi yang dibuat tamu langsung berstatus `confirmed` bila jadwal tersedia, dengan pembayaran awal `pending`.
