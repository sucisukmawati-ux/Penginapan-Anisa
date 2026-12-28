# Sequence Diagram Penginapan Anisa

## 1. Tujuan dan cakupan

Dokumentasi ini memuat **48 Sequence Diagram** yang diturunkan dari route, controller, middleware, model, service, komponen Livewire, action Fortify, dan action Laravel Passkeys yang aktual pada aplikasi Penginapan Anisa.

Setiap diagram memodelkan satu fitur atau satu proses bisnis. Diagram mencakup alur utama, validasi, otorisasi, cabang error yang relevan, perubahan status, serta interaksi dengan layanan eksternal yang benar-benar dipanggil aplikasi. Diagram tidak mengarang fitur atau entitas yang tidak ada di source.

Aktor manusia yang digunakan hanya:

- `Tamu` untuk pengunjung, pengguna terautentikasi, atau pemilik akun.
- `Staf` untuk pengguna dengan role `staff`.
- `Admin` untuk pengguna dengan role `admin`.

Controller, model, database, session, browser, layanan email, Google OAuth, Midtrans, dan komponen teknis lain ditampilkan sebagai participant teknis, bukan aktor manusia. Pada fitur yang dapat diakses Staf maupun Admin, aktor `Staf` dipakai sebagai aktor utama dan catatan pada diagram menjelaskan bahwa Admin juga berwenang.

## 2. File hasil

```text
docs/sequence-diagram/
├── README.md
├── source/                 48 file .puml
├── images/                 48 file .svg + 48 file .png
└── overview/               8 halaman .svg + 8 halaman .png
```

- `source/{nomor}-{slug}.puml` adalah sumber PlantUML.
- `images/{nomor}-{slug}.svg` adalah ekspor vektor.
- `images/{nomor}-{slug}.png` adalah ekspor raster dengan gaya dan penomoran pesan yang sama.
- `overview/{nomor}-{modul}.svg` dan `.png` adalah halaman ringkasan per modul dengan grid 4 kolom. Overview tidak menggantikan diagram individual; gunakan file di `images/` untuk membaca detail teks dan nomor pesan.

## 3. Konvensi diagram

- Nomor fitur memakai dua digit, `01` sampai `48`, dan konsisten antara nama file, judul overview, serta nomor file.
- Pesan bisnis ditulis dalam Bahasa Indonesia; nama route, controller, model, field, enum status, dan layanan tetap memakai nama aktual dari kode.
- `alt` dan `opt` digunakan untuk validasi, otorisasi, percabangan status, percobaan ulang, atau kondisi opsional.
- `autonumber` memberi nomor urut pada setiap pesan. Nomor ini adalah nomor langkah pada diagram, bukan ID database.
- Participant database ditampilkan sebagai `Basis Data`; query SQL ditulis ringkas untuk menjelaskan operasi data, bukan salinan lengkap query builder.
- Diagram memakai latar putih, sudut membulat, aktor oranye/amber, participant hijau, panah abu-abu, dan catatan kuning muda.
- Tidak ada kredensial, token asli, alamat email pribadi, atau data transaksi nyata yang ditampilkan.

## 4. Halaman overview per modul

| Halaman | Modul | Diagram | Isi | File |
|---|---|---|---|---|
| 01 | Publik & Tamu | 01–04 | Beranda, pencarian kamar, detail kamar, testimoni | [SVG](overview/01-publik.svg) · [PNG](overview/01-publik.png) |
| 02 | Autentikasi | 05–15 | Registrasi, login, verifikasi email, reset password, 2FA, konfirmasi password, logout | [SVG](overview/02-autentikasi.svg) · [PNG](overview/02-autentikasi.png) |
| 03 | Reservasi & Pembayaran | 16–21 | Booking, daftar/detail, pembatalan, checkout Midtrans, notifikasi | [SVG](overview/03-reservasi-pembayaran.svg) · [PNG](overview/03-reservasi-pembayaran.png) |
| 04 | Pengaturan Akun | 22–30 | Profil, hapus akun, password, 2FA, recovery codes, passkey, tema | [SVG](overview/04-pengaturan-akun.svg) · [PNG](overview/04-pengaturan-akun.png) |
| 05 | Operasional | 31–35 | Dashboard, daftar reservasi staf, ubah status, laporan pendapatan, unduh CSV | [SVG](overview/05-operasional.svg) · [PNG](overview/05-operasional.png) |
| 06 | Admin · Pengguna | 36–39 | Daftar, tambah, edit, dan hapus pengguna | [SVG](overview/06-admin-pengguna.svg) · [PNG](overview/06-admin-pengguna.png) |
| 07 | Admin · Kamar | 40–44 | Daftar, tambah, edit, hapus kamar, dan ubah status kamar | [SVG](overview/07-admin-kamar.svg) · [PNG](overview/07-admin-kamar.png) |
| 08 | Admin · Fasilitas | 45–48 | Daftar, tambah, edit, dan hapus fasilitas | [SVG](overview/08-admin-fasilitas.svg) · [PNG](overview/08-admin-fasilitas.png) |

## 5. Inventaris lengkap 48 diagram

| No | Fitur | Aktor | Route / pemicu | Controller / pemicu | Model / layanan | File |
|---|---|---|---|---|---|---|
| 01 | Melihat Beranda Penginapan | Tamu | `GET /` | `LandingController@index` | `Room`, `Testimonial` | [01-beranda.puml](source/01-beranda.puml) |
| 02 | Mencari dan Memfilter Kamar | Tamu | `GET /kamar` | `GuestRoomController@index` | `Room`, `RoomAvailability`, `Reservation` | [02-cari-kamar.puml](source/02-cari-kamar.puml) |
| 03 | Melihat Detail Kamar dan Jadwal | Tamu | `GET /kamar/{room:slug}` | `GuestRoomController@show` | `Room`, `RoomAvailability`, `Reservation` | [03-detail-kamar.puml](source/03-detail-kamar.puml) |
| 04 | Mengirim Testimoni | Tamu | `POST /testimoni` (`throttle:5,1`) | `TestimonialController@store` | `Testimonial` | [04-kirim-testimoni.puml](source/04-kirim-testimoni.puml) |
| 05 | Registrasi Akun Tamu | Tamu | `GET/POST /register` | Fortify `RegisteredUserController`, `CreateNewUser` | `User`, notifikasi email | [05-registrasi-akun.puml](source/05-registrasi-akun.puml) |
| 06 | Login dengan Email dan Kata Sandi | Tamu | `GET/POST /login` (`throttle:login`) | Fortify `AuthenticatedSessionController` | `User`, session | [06-login-email.puml](source/06-login-email.puml) |
| 07 | Login dengan Google | Tamu | `GET /auth/google`, `GET /auth/google/callback` | `GoogleAuthController` | `User`, Google OAuth | [07-login-google.puml](source/07-login-google.puml) |
| 08 | Login dengan Passkey | Tamu | `GET /passkeys/login/options`, `POST /passkeys/login` | Passkeys `PasskeyLoginController`, `VerifyPasskey` | `Passkey`, `User` | [08-login-passkey.puml](source/08-login-passkey.puml) |
| 09 | Verifikasi Email | Tamu | `GET /email/verify`, `GET /email/verify/{id}/{hash}` | Fortify verification controller | `User` | [09-verifikasi-email.puml](source/09-verifikasi-email.puml) |
| 10 | Mengirim Ulang Email Verifikasi | Tamu | `POST /email/verification-notification` | Fortify `EmailVerificationNotificationController` | `User`, layanan email | [10-kirim-ulang-verifikasi-email.puml](source/10-kirim-ulang-verifikasi-email.puml) |
| 11 | Meminta Tautan Reset Kata Sandi | Tamu | `GET/POST /forgot-password` | Fortify `PasswordResetLinkController` | `User`, password broker, email | [11-lupa-kata-sandi.puml](source/11-lupa-kata-sandi.puml) |
| 12 | Mengatur Ulang Kata Sandi | Tamu | `GET /reset-password/{token}`, `POST /reset-password` | Fortify `NewPasswordController` | `User`, password broker | [12-reset-kata-sandi.puml](source/12-reset-kata-sandi.puml) |
| 13 | Autentikasi Dua Faktor Saat Login | Tamu | `GET/POST /two-factor-challenge` | Fortify two-factor session controller | `User`, session | [13-autentikasi-dua-faktor.puml](source/13-autentikasi-dua-faktor.puml) |
| 14 | Konfirmasi Kata Sandi untuk Area Aman | Tamu | `GET/POST /user/confirm-password`; `GET /passkeys/confirm/options`, `POST /passkeys/confirm` | Fortify `ConfirmablePasswordController`; Passkeys `PasskeyConfirmationController` | Session, `Passkey`, `User` | [14-konfirmasi-kata-sandi.puml](source/14-konfirmasi-kata-sandi.puml) |
| 15 | Logout Pengguna | Tamu | `POST /logout` | Fortify `AuthenticatedSessionController@destroy` | Auth guard, session | [15-logout.puml](source/15-logout.puml) |
| 16 | Membuat Reservasi Kamar | Tamu | `POST /reservasi`; form di `GET /reservasi/create/{room}` diarahkan ke detail kamar | `ReservationController@store` | `Reservation`, `Payment`, `Room`, `RoomAvailability`, `WhatsAppService` | [16-buat-reservasi.puml](source/16-buat-reservasi.puml) |
| 17 | Melihat Daftar Reservasi Saya | Tamu | `GET /reservasi` | `ReservationController@index` | `Reservation`, `Room` | [17-daftar-reservasi-saya.puml](source/17-daftar-reservasi-saya.puml) |
| 18 | Melihat Detail Reservasi | Tamu | `GET /reservasi/{reservation}` | `ReservationController@show` | `Reservation`, `Room`, `Payment`, `User` | [18-detail-reservasi.puml](source/18-detail-reservasi.puml) |
| 19 | Membatalkan Reservasi | Tamu | `POST /reservasi/{reservation}/cancel` | `ReservationController@cancel` | `Reservation`, `Payment`, `Room` | [19-batalkan-reservasi.puml](source/19-batalkan-reservasi.puml) |
| 20 | Membayar Reservasi melalui Midtrans | Tamu | `POST /reservasi/{reservation}/checkout` | `PaymentController@checkout` | `Reservation`, `Payment`, `MidtransService`, Midtrans Snap | [20-checkout-midtrans.puml](source/20-checkout-midtrans.puml) |
| 21 | Menerima Notifikasi Pembayaran Midtrans | Midtrans (sistem) | `POST /midtrans/notifications` | `PaymentController@notification` | `Payment`, `Reservation`, `MidtransService` | [21-notifikasi-midtrans.puml](source/21-notifikasi-midtrans.puml) |
| 22 | Memperbarui Profil Pengguna | Tamu | `GET /settings/profile`; aksi Livewire `updateProfileInformation` | Volt `pages::settings.profile` | `User` | [22-perbarui-profil.puml](source/22-perbarui-profil.puml) |
| 23 | Menghapus Akun Sendiri | Tamu | Modal pada `/settings/profile`; aksi Livewire `deleteUser` | Volt `pages::settings.delete-user-form` / modal | `User`, `Logout`, Auth, session | [23-hapus-akun.puml](source/23-hapus-akun.puml) |
| 24 | Mengubah Kata Sandi | Tamu | `/settings/security`; aksi Livewire `updatePassword` | Volt `pages::settings.security` | `User` | [24-ubah-kata-sandi.puml](source/24-ubah-kata-sandi.puml) |
| 25 | Mengaktifkan Autentikasi Dua Faktor | Tamu | `/settings/security`; aksi Livewire setup 2FA | Volt `pages::settings.security`, `two-factor-setup-modal`; Fortify `EnableTwoFactorAuthentication`, `ConfirmTwoFactorAuthentication` | `User` | [25-aktifkan-2fa.puml](source/25-aktifkan-2fa.puml) |
| 26 | Menonaktifkan Autentikasi Dua Faktor | Tamu | `/settings/security`; aksi Livewire `disable` | Volt `pages::settings.security`; Fortify `DisableTwoFactorAuthentication` | `User` | [26-nonaktifkan-2fa.puml](source/26-nonaktifkan-2fa.puml) |
| 27 | Melihat dan Membuat Ulang Kode Pemulihan 2FA | Tamu | `/settings/security`; komponen recovery codes, aksi `regenerateRecoveryCodes` | Volt `pages::settings.security`, `pages::settings.two-factor.recovery-codes`; Fortify `GenerateNewRecoveryCodes`, `DisableTwoFactorAuthentication` | `User` | [27-kelola-kode-pemulihan-2fa.puml](source/27-kelola-kode-pemulihan-2fa.puml) |
| 28 | Menambahkan Passkey | Tamu | `/settings/security`; `GET /user/passkeys/options`, `POST /user/passkeys` | Passkeys `PasskeyRegistrationController`, `StorePasskey`; Livewire `loadPasskeys` | `Passkey`, `User` | [28-tambah-passkey.puml](source/28-tambah-passkey.puml) |
| 29 | Menghapus Passkey | Tamu | `/settings/security`; aksi Livewire `confirmDelete` / `deletePasskey` (endpoint `DELETE /user/passkeys/{passkey}`) | Volt `pages::settings.security`; Passkeys `DeletePasskey` | `Passkey`, `User` | [29-hapus-passkey.puml](source/29-hapus-passkey.puml) |
| 30 | Memilih Tampilan Tema | Tamu | `GET /settings/appearance` | Volt `pages::settings.appearance` | Preferensi browser (`$flux.appearance`) | [30-pilih-tampilan-tema.puml](source/30-pilih-tampilan-tema.puml) |
| 31 | Melihat Dashboard Operasional | Staf (Admin juga) | `GET /dashboard`, `GET /admin/dashboard` | `AdminController@dashboard` | `Room`, `Payment`, `Reservation` | [31-dashboard.puml](source/31-dashboard.puml) |
| 32 | Melihat Daftar Reservasi Staf | Staf (Admin juga) | `GET /admin/reservasi` | `AdminController@reservations` | `Reservation`, `User`, `Room`, `Payment` | [32-daftar-reservasi-staf.puml](source/32-daftar-reservasi-staf.puml) |
| 33 | Mengubah Status Reservasi | Staf (Admin juga) | `PATCH /admin/reservasi/{reservation}/status` | `ReservationManagementController@updateStatus` | `Reservation`, `Room`, `RoomAvailability` | [33-ubah-status-reservasi.puml](source/33-ubah-status-reservasi.puml) |
| 34 | Melihat Laporan Pendapatan | Staf (Admin juga) | `GET /admin/laporan-pendapatan` | `RevenueReportController@index` | `Payment`, `RevenueReportService` | [34-laporan-pendapatan.puml](source/34-laporan-pendapatan.puml) |
| 35 | Mengunduh Laporan Pendapatan (CSV) | Staf (Admin juga) | `GET /admin/laporan-pendapatan/unduh` | `RevenueReportController@export` | `Payment`, `RevenueReportService` | [35-unduh-laporan-pendapatan.puml](source/35-unduh-laporan-pendapatan.puml) |
| 36 | Melihat Daftar Pengguna | Admin | `GET /admin/pengguna` | `Admin\UserController@index` | `User` | [36-daftar-pengguna.puml](source/36-daftar-pengguna.puml) |
| 37 | Menambah Pengguna Baru | Admin | `GET /admin/pengguna/create`, `POST /admin/pengguna` | `Admin\UserController@create`, `store` | `User` | [37-tambah-pengguna.puml](source/37-tambah-pengguna.puml) |
| 38 | Mengubah Data Pengguna | Admin | `GET /admin/pengguna/{user}/edit`, `PUT/PATCH /admin/pengguna/{user}` | `Admin\UserController@edit`, `update` | `User` | [38-edit-pengguna.puml](source/38-edit-pengguna.puml) |
| 39 | Menghapus Pengguna | Admin | `DELETE /admin/pengguna/{user}` | `Admin\UserController@destroy` | `User`, `Reservation` | [39-hapus-pengguna.puml](source/39-hapus-pengguna.puml) |
| 40 | Melihat Daftar Kamar Admin | Admin | `GET /admin/kamar` | `Admin\RoomController@index` | `Room`, `Facility`, `Reservation` | [40-daftar-kamar.puml](source/40-daftar-kamar.puml) |
| 41 | Menambah Kamar Baru | Admin | `GET /admin/kamar/create`, `POST /admin/kamar` | `Admin\RoomController@create`, `store` | `Room`, `Facility`, storage publik | [41-tambah-kamar.puml](source/41-tambah-kamar.puml) |
| 42 | Mengubah Data Kamar | Admin | `GET /admin/kamar/{room}/edit`, `PUT/PATCH /admin/kamar/{room}` | `Admin\RoomController@edit`, `update` | `Room`, `Facility`, storage publik | [42-edit-kamar.puml](source/42-edit-kamar.puml) |
| 43 | Menghapus Kamar | Admin | `DELETE /admin/kamar/{room}` | `Admin\RoomController@destroy` | `Room`, `Reservation`, storage publik | [43-hapus-kamar.puml](source/43-hapus-kamar.puml) |
| 44 | Mengubah Status Kamar | Admin | `PATCH /admin/kamar/{room}/status` | `Admin\RoomController@updateStatus` | `Room` | [44-ubah-status-kamar.puml](source/44-ubah-status-kamar.puml) |
| 45 | Melihat Daftar Fasilitas Admin | Admin | `GET /admin/fasilitas` | `Admin\FacilityController@index` | `Facility`, `Room` | [45-daftar-fasilitas.puml](source/45-daftar-fasilitas.puml) |
| 46 | Menambah Fasilitas Baru | Admin | `GET /admin/fasilitas/create`, `POST /admin/fasilitas` | `Admin\FacilityController@create`, `store` | `Facility` | [46-tambah-fasilitas.puml](source/46-tambah-fasilitas.puml) |
| 47 | Mengubah Data Fasilitas | Admin | `GET /admin/fasilitas/{facility}/edit`, `PUT/PATCH /admin/fasilitas/{facility}` | `Admin\FacilityController@edit`, `update` | `Facility` | [47-edit-fasilitas.puml](source/47-edit-fasilitas.puml) |
| 48 | Menghapus Fasilitas | Admin | `DELETE /admin/fasilitas/{facility}` | `Admin\FacilityController@destroy` | `Facility`, pivot `facility_room` | [48-hapus-fasilitas.puml](source/48-hapus-fasilitas.puml) |

## 6. Otorisasi dan middleware

- Route publik: beranda, daftar/detail kamar, `POST /testimoni` dengan throttle `5,1`, callback Google, dan `POST /midtrans/notifications`.
- Group `auth` + `verified` meliputi dashboard, reservasi, laporan, dan pengelolaan admin.
- Middleware `role:staff` mengizinkan Staf **dan** Admin. Ini berlaku untuk laporan pendapatan, daftar reservasi staf, dan perubahan status reservasi.
- Middleware `role:admin` hanya mengizinkan Admin untuk CRUD pengguna, kamar, status kamar, dan fasilitas. Pengguna non-admin mendapat HTTP 403.
- `AdminController@dashboard()` mengarahkan pengguna yang bukan Admin/Staf (termasuk Tamu terautentikasi) ke `/kamar`.
- `/settings/profile` membutuhkan `auth`. `/settings/appearance` membutuhkan `auth` + `verified`. `/settings/security` membutuhkan `auth` + `verified` + `password.confirm`.
- `/settings` sendiri hanya redirect ke `/settings/profile`; redirect ini tidak dibuat diagram terpisah.
- Endpoint passkey untuk registrasi dan penghapusan juga dilindungi middleware `RequirePassword` (konfirmasi password).

## 7. Aturan bisnis penting yang dikodekan di diagram

### Reservasi dan pembayaran

- `RoomAvailability::bookingWindow()`: menginap selalu mulai 14.00 dan berakhir 12.00 setelah `nights` malam; setengah hari = 12 jam; `three_hours` = 3 jam.
- Reservasi aktif yang dianggap bentrok adalah reservasi dengan status selain `cancelled` dan `checked_out`.
- Tarif berasal dari `Room::RATES`: fan Rp100.000/3 jam, Rp150.000/setengah hari, Rp250.000/menginap; AC Rp150.000/3 jam, Rp200.000/setengah hari, Rp350.000/menginap.
- Pembuatan reservasi menyimpan status reservasi `confirmed` dan pembayaran `pending` terlebih dahulu; pembayaran online dilakukan terpisah melalui checkout Midtrans.
- `WhatsAppService` pada source hanya mengembalikan hasil status `queued` dan belum melakukan panggilan API eksternal nyata.
- Checkout membuat `order_id` berformat `INV-{reservation_id}-{10 karakter acak}`. Jika `MIDTRANS_SERVER_KEY` tidak ada, checkout mengembalikan pesan error tanpa menghapus reservasi. Jika pembayaran pending sudah memiliki `midtrans_response.redirect_url`, URL lama digunakan kembali.
- Notifikasi Midtrans memverifikasi signature SHA-512 `order_id + status_code + gross_amount + server_key`, mencocokkan nominal, memetakan status transaksi, lalu memperbarui payment dan reservation dalam transaksi database dengan lock.
- Status reservasi yang valid untuk perubahan staf: `pending`, `confirmed`, `checked_in`, `checked_out`, `cancelled`. Mengaktifkan status selain `cancelled`/`checked_out` memeriksa bentrok jadwal. Perubahan status reservasi tidak mengubah `payment_status`.

### Laporan pendapatan

- Laporan hanya menghitung `Payment` berstatus `paid` berdasarkan `updated_at` pada rentang tanggal.
- `group_by=day` memakai format `Y-m-d`; `group_by=month` memakai `Y-m`. Default halaman laporan: awal bulan sampai hari ini, `day`.
- Ekspor CSV memakai UTF-8 BOM, delimiter titik koma, header `Periode`, `Jumlah pembayaran lunas`, `Pendapatan (Rp)`, serta nominal dua desimal dengan pemisah desimal koma.
- Dashboard tidak menyematkan laporan pendapatan; laporan berada di halaman tersendiri.

### Pengguna, kamar, dan fasilitas

- Registrasi selalu membuat role `guest`; input role dari pendaftar diabaikan. Akun hasil registrasi belum terverifikasi email sampai verifikasi dilakukan.
- Pengguna yang dibuat Admin langsung mendapat `email_verified_at`. Saat update, password opsional; jika kosong password lama dipertahankan. Admin tidak dapat menghapus akun sendiri atau pengguna yang memiliki riwayat reservasi.
- Kamar tidak dapat dihapus jika memiliki riwayat reservasi. Admin diarahkan untuk mengubah status kamar.
- `price_per_night` saat tambah/edit kamar ditetapkan dari tarif menginap `Room::RATES[room_type]['overnight']`, bukan dari input nominal bebas.
- Gambar kamar disimpan di disk `public` folder `rooms/`; gambar lama dihapus saat diganti atau kamar dihapus. Update yang tidak mengirim `facility_ids` mempertahankan fasilitas lama; array kosong melepas semua fasilitas.
- Menghapus fasilitas ikut menghapus baris pivot `facility_room` melalui foreign key cascade.

### Autentikasi dan pengaturan akun

- Login email dan login Google memeriksa 2FA; Google hanya menerima email terverifikasi dan mempertahankan role pengguna lama.
- Passkey login memverifikasi assertion, memperbarui credential/signature counter/`last_used_at`, lalu login langsung tanpa cabang tantangan 2FA.
- Pengguna yang mengubah email di profil akan mereset `email_verified_at` dan dapat meminta tautan verifikasi baru. Penghapusan akun sendiri memerlukan password, logout, invalidasi session, lalu menghapus user.
- Aktivasi 2FA membuat secret dan recovery codes terenkripsi; jika konfirmasi 2FA diwajibkan, pengguna harus memasukkan kode 6 digit. Kode pemulihan dapat dilihat setelah tombol View recovery codes dan dapat dibuat ulang.
- Registrasi passkey dan penghapusan passkey memerlukan user terautentikasi dan konfirmasi password. Pembatalan prompt authenticator oleh pengguna diabaikan oleh komponen Passkeys.js tanpa memanggil endpoint.
- Pilihan tema `Light`/`Dark`/`System` hanya disimpan sebagai preferensi browser (`$flux.appearance`) dan tidak mengubah data pengguna di database.

## 8. Batas cakupan

- `GET /.well-known/passkey-endpoints` hanya mengembalikan metadata JSON endpoint enroll/manage passkey; bukan proses bisnis tersendiri sehingga tidak dibuat diagram terpisah.
- Endpoint JSON bawaan Fortify/Passkeys yang bersifat pendukung (QR code, secret key, recovery codes, status konfirmasi password, dan opsi WebAuthn) tidak semuanya dibuat diagram terpisah; alurnya tercakup pada diagram konfirmasi, 2FA, dan passkey terkait.
- Method `GET /reservasi/create/{room}` hanya redirect ke halaman detail kamar; form reservasi sebenarnya berada di detail kamar dan dikirim ke `POST /reservasi`.
- Diagram tidak memuat detail CSS/JavaScript tampilan atau isi file migrasi kecuali aturan yang memengaruhi alur bisnis.

## 9. Render ulang

Semua file `.puml` menggunakan PlantUML standar dan dapat dirender ulang dengan PlantUML CLI jika tersedia:

```powershell
Set-Location docs\sequence-diagram\source
plantuml -tsvg -o ..\images *.puml
plantuml -tpng -o ..\images *.puml
```

Jika PlantUML CLI/Java tidak tersedia, sumber dapat dirender melalui PlantUML server. Gaya diagram menggunakan font `Segoe UI`; pastikan font tersebut tersedia di lingkungan render agar tampilan mendekati ekspor yang disertakan. Halaman `overview/` merupakan komposisi 4 kolom dari hasil ekspor individual menggunakan Pillow dan tidak mengubah sumber `.puml`.
