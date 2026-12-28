# Use Case Diagram — Sistem Informasi Reservasi Penginapan Anisa

Dokumentasi ini berisi use case diagram PlantUML yang disusun dari source code aplikasi Laravel pada repository ini. Diagram tidak mengubah source code aplikasi.

## Berkas

| Berkas | Keterangan |
| --- | --- |
| `use-case-lengkap.puml` | Diagram use case lengkap semua aktor. |
| `use-case-lengkap.png` | Hasil render diagram lengkap (1870 x 2078 px). |
| `use-case-per-aktor.puml` | Tiga diagram terpisah untuk Tamu, Staf, dan Admin. |
| `use-case-tamu.png` | Hasil render diagram Tamu (621 x 1440 px). |
| `use-case-staf.png` | Hasil render diagram Staf (529 x 1123 px). |
| `use-case-admin.png` | Hasil render diagram Admin (679 x 1365 px). |

Regenerate PNG dengan PlantUML CLI:

```bash
java -jar plantuml.jar -tpng use-case-lengkap.puml
java -jar plantuml.jar -tpng use-case-per-aktor.puml
```

## Aktor

| Aktor | Jenis | Deskripsi |
| --- | --- | --- |
| Tamu | Utama | Pengunjung/pelanggan yang melihat informasi kamar, melakukan reservasi, membayar, dan mengirim testimoni. |
| Staf / Resepsionis | Utama | Petugas yang mengelola reservasi, memantau pembayaran, melihat data pelanggan, dashboard, dan laporan. |
| Admin / Pemilik | Utama | Pengelola master data kamar, fasilitas, akun pengguna, serta mewarisi seluruh kemampuan Staf. |
| Midtrans | Eksternal | Payment gateway untuk pembayaran dan webhook notifikasi pembayaran. |

## Hak Akses

- Role aplikasi: `admin`, `staff`, `guest` (`app/Enums/UserRole.php`).
- Middleware `role:staff` mengizinkan **staff dan admin** (`app/Http/Middleware/EnsureUserHasRole.php`).
- Middleware `role:admin` hanya mengizinkan **admin**.
- Karena admin dapat mengakses seluruh route `role:staff`, diagram memakai generalisasi `Admin --|> Staff`. Garis asosiasi milik Staf tidak diulang untuk Admin.
- Route `/dashboard` dan `/admin/dashboard` tidak memakai middleware role, tetapi `AdminController@dashboard` mengalihkan pengguna yang bukan admin/staff ke halaman kamar. Secara efektif dashboard hanya untuk Staf dan Admin.

## Use Case per Aktor

### Tamu

- Registrasi Akun
- Verifikasi Email
- Login
- Login dengan Google
- Lupa / Reset Kata Sandi
- Mengelola Profil & Keamanan Akun
- Logout
- Melihat Informasi Penginapan
- Mencari Ketersediaan Kamar
- Melihat Daftar Kamar
- Melihat Detail Kamar
- Melakukan Reservasi
- Notifikasi Reservasi via WhatsApp
- Melihat Riwayat & Status Reservasi
- Membatalkan Reservasi
- Melihat Detail Reservasi Saya
- Melakukan Pembayaran via Midtrans
- Memantau Status Pembayaran
- Mengirim Testimoni

### Staf / Resepsionis

- Login
- Login dengan Google
- Lupa / Reset Kata Sandi
- Mengelola Profil & Keamanan Akun
- Logout
- Melihat Daftar Reservasi
- Melihat Detail Reservasi
- Memperbarui Status Reservasi
- Memantau Status Pembayaran
- Melihat Informasi Pelanggan
- Melihat Dashboard Operasional
- Melihat Laporan Pendapatan
- Mengunduh Laporan Pendapatan (CSV)

### Admin / Pemilik

Admin memiliki seluruh use case Staf, ditambah:

- Mengelola Data Kamar
- Mengelola Data Fasilitas
- Mengelola Akun Pengguna & Hak Akses

## Relasi Include / Extend

| Relasi | Jenis | Makna |
| --- | --- | --- |
| Login dengan Google → Login | `<<extend>>` | Login Google adalah cara alternatif untuk login. |
| Lupa / Reset Kata Sandi → Login | `<<extend>>` | Reset kata sandi adalah alur tambahan saat login. |
| Registrasi Akun → Verifikasi Email | `<<include>>` | Registrasi akun mencakup verifikasi email. |
| Mencari Ketersediaan Kamar → Melihat Daftar Kamar | `<<extend>>` | Pencarian adalah perilaku opsional pada daftar kamar. |
| Melihat Detail Kamar → Melihat Informasi Penginapan | `<<include>>` | Detail kamar memuat informasi penginapan. |
| Melakukan Reservasi → Notifikasi Reservasi via WhatsApp | `<<include>>` | Alur reservasi memanggil layanan notifikasi WhatsApp. |
| Menerima Notifikasi Pembayaran → Memperbarui Status Pembayaran Otomatis | `<<include>>` | Webhook Midtrans memicu pembaruan status pembayaran. |
| Mengunduh Laporan Pendapatan (CSV) → Melihat Laporan Pendapatan | `<<extend>>` | Unduh CSV adalah aksi tambahan dari laporan pendapatan. |

## Pemetaan ke Source Code

| Area | Bukti implementasi |
| --- | --- |
| Registrasi, login, reset password, verifikasi email, 2FA, passkey | `config/fortify.php`, `routes/settings.php`, `resources/views/pages/auth/*`, `resources/views/pages/settings/*` |
| Login Google | `app/Http/Controllers/GoogleAuthController.php`, route `/auth/google` dan `/auth/google/callback` |
| Informasi dan daftar kamar | `LandingController`, `GuestRoomController`, route `/`, `/kamar`, `/kamar/{room:slug}` |
| Reservasi tamu | `ReservationController`, route `/reservasi`, `/reservasi/create/{room}`, `/reservasi/{reservation}`, `/reservasi/{reservation}/cancel` |
| Pembayaran Midtrans | `PaymentController`, `MidtransService`, route `/reservasi/{reservation}/checkout` dan `/midtrans/notifications` |
| Testimoni | `TestimonialController`, route `POST /testimoni` |
| Reservasi staff | `AdminController@reservations`, `ReservationManagementController@updateStatus`, middleware `role:staff` |
| Dashboard dan laporan | `AdminController@dashboard`, `RevenueReportController`, `RevenueReportService`, route `/admin/laporan-pendapatan` |
| Kamar dan fasilitas | `Admin\RoomController`, `Admin\FacilityController`, middleware `role:admin` |
| Pengguna dan hak akses | `Admin\UserController`, middleware `role:admin` |
| Notifikasi WhatsApp | `WhatsAppService`, dipanggil dari `ReservationController@store` |

## Catatan Validasi dan Fitur yang Perlu Dikonfirmasi

- **Tidak ada pengelolaan tarif terpisah.** Tarif kamar didefinisikan langsung di model `Room` (`Room::RATES`), bukan melalui CRUD tarif.
- **Tidak ada pengaturan sistem aplikasi.** Menu `settings/*` hanya mengatur profil, tampilan, dan keamanan akun pribadi, bukan konfigurasi global aplikasi.
- **Tidak ada activity log / audit trail** yang ditemukan pada route, controller, atau model.
- **Tidak ada CRUD pelanggan khusus.** Data pelanggan tampil melalui relasi pengguna pada reservasi; pengelolaan akun pengguna dilakukan admin melalui `Admin\UserController`.
- **Tidak ada halaman admin khusus untuk mengelola pembayaran atau refund.** Status pembayaran diperbarui melalui webhook Midtrans dan ditampilkan pada data reservasi/pembayaran.
- **WhatsAppService masih berupa stub.** Method `send()` hanya mengembalikan status `queued` dan belum melakukan HTTP request ke provider WhatsApp. Use case notifikasi WhatsApp tetap ditampilkan karena alur pemanggilannya sudah ada di `ReservationController@store`, tetapi pengiriman pesan nyata belum terimplementasi.
- **Midtrans terintegrasi nyata.** Ada pemanggilan HTTP Snap dan endpoint webhook notification, sehingga Midtrans layak menjadi aktor eksternal.
- **Google OAuth terintegrasi nyata**, tetapi tidak ditampilkan sebagai aktor eksternal agar diagram tetap fokus pada aktor bisnis. Interaksi Google terjadi di balik use case Login dengan Google.
- **Testimoni bersifat publik** dan tidak memiliki alur moderasi admin.
- **Admin mewarisi kemampuan Staf** berdasarkan middleware `role:staff`; ini bukan asumsi UI semata.

## Status

- Semua use case pada diagram telah dipetakan ke route/controller/model/test yang ada.
- Diagram lengkap dan diagram per aktor berhasil dirender dengan PlantUML.
- Layout diagram lengkap dioptimalkan agar Staf berada di sisi kanan dan Admin di sisi kiri; posisi Tamu mengikuti keterhubungan use case agar garis tetap terbaca.
