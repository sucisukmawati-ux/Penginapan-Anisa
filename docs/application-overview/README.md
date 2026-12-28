# Peta Arsitektur Seluruh Aplikasi Penginapan Anisa

## Tujuan

Diagram ini merangkum jalur utama dari aktor dan route menuju controller, logic/service, model, tabel basis data, serta integrasi eksternal. Isinya disusun dari route aktual, `docs/uml-analysis.md`, class aplikasi, dan konfigurasi Laravel/Fortify. Diagram ini adalah peta arsitektur aplikasi, bukan Object Diagram atau ERD.

## File

- `penginapan-anisa-application-overview.drawio` — sumber editable.
- `penginapan-anisa-application-overview.svg` — ekspor vektor.
- `penginapan-anisa-application-overview.png` — ekspor gambar.
- `application-feature-map.drawio` — indeks visual editable untuk seluruh 45 diagram alur fitur.
- `application-feature-map.svg` dan `application-feature-map.png` — ekspor indeks fitur.

Diagram memiliki satu halaman landscape dengan alur layer per modul:

1. Informasi publik dan katalog.
2. Google OAuth.
3. Autentikasi dan keamanan akun.
4. Reservasi tamu.
5. Pembayaran dan webhook Midtrans.
6. Operasional staf dan laporan.
7. Administrasi master data.

## Aktor dan batas akses

- Pengunjung dapat mengakses beranda, daftar/detail kamar, testimoni, dan OAuth.
- Guest terautentikasi serta terverifikasi dapat membuat/melihat/membatalkan reservasi dan checkout.
- Role `staff` mengakses dashboard operasional, pengelolaan status reservasi, dan laporan pendapatan.
- `EnsureUserHasRole` mengizinkan admin pada pemeriksaan `role:staff`.
- Role `admin` mengakses CRUD pengguna, kamar, dan fasilitas.
- Webhook Midtrans tidak memakai autentikasi pengguna; signature dan nominal diperiksa sebelum status disimpan.

## Modul aplikasi

| Modul | Route / entry | Controller dan logic | Data/model utama |
|---|---|---|---|
| Informasi publik | `/`, `/kamar`, `/kamar/{room:slug}`, `POST /testimoni` | `LandingController`, `GuestRoomController`, `TestimonialController`, `RoomAvailability` | `Room`, `Facility`, `Testimonial` |
| OAuth | `/auth/google`, `/auth/google/callback` | `GoogleAuthController`, Socialite | `User`, `UserRole`; Google OAuth eksternal |
| Autentikasi/akun | Fortify, `settings/profile`, `settings/security`, passkey endpoints | `FortifyServiceProvider`, `CreateNewUser`, `ResetUserPassword`, `Logout`, `EnsureUserHasRole`, Livewire | `User`, `UserRole`; passkey vendor-managed |
| Reservasi tamu | `/reservasi*` | `ReservationController`, `RoomAvailability`, `WhatsAppService` | `User`, `Room`, `Reservation`, `Payment` |
| Pembayaran | checkout dan `POST /midtrans/notifications` | `PaymentController`, `MidtransService` | `Payment`, `Reservation`, `User`; Midtrans Snap |
| Operasional staf | dashboard, daftar/perubahan reservasi, laporan dan ekspor | `AdminController`, `ReservationManagementController`, `RevenueReportController`, `RoomAvailability`, `RevenueReportService` | `User`, `Room`, `Reservation`, `Payment` |
| Master data admin | resource pengguna, kamar, fasilitas | `Admin\UserController`, `Admin\RoomController`, `Admin\FacilityController` | `User`, `UserRole`, `Room`, `Facility` |

## Temuan implementasi yang memengaruhi peta

- `WhatsAppService` dipanggil saat reservasi, tetapi hanya mengembalikan payload/status `queued`; tidak melakukan pengiriman HTTP. Tabel `whatsapp_logs` tidak ditulis oleh kode aplikasi.
- `MidtransService` melakukan request HTTP Snap dan memeriksa signature webhook.
- Role adalah enum pada kolom `users.role`; bukan tabel atau subclass.
- `passkeys` adalah tabel yang digunakan lewat integrasi Fortify/vendor, tidak ada model Eloquent `Passkey` buatan aplikasi.
- Tabel infrastruktur Laravel seperti cache, jobs, dan sessions tidak dimodelkan sebagai data domain. Daftarnya dicatat sebagai catatan pada diagram.
- Database MySQL aktif tidak diakses; nama tabel/domain merujuk migration dan analisis yang aman pada `docs/uml-analysis.md`.

## File pendamping

Peta fitur merangkum seluruh diagram detail yang tersedia pada `docs/uml/fitur/`; pilih nama fitur untuk membuka diagram Draw.io atau pratinjau PNG-nya. Peta tersebut adalah indeks, bukan pengganti detail alur masing-masing.

Catatan audit: revisi diterapkan pada sumber `.drawio` fitur 01, 02, 04, 09, 17, 23, 24, 29, 30, dan 45. PNG lama untuk fitur-fitur tersebut belum diperbarui karena renderer Draw.io tidak tersedia; buka file `.drawio` untuk melihat revisi.

| No. | Fitur | Diagram | Pratinjau |
|---:|---|---|---|
| 01 | Beranda | [Draw.io](../uml/fitur/01-beranda.drawio) | [PNG](../uml/fitur/01-beranda.drawio.png) |
| 02 | Cari kamar | [Draw.io](../uml/fitur/02-cari-kamar.drawio) | [PNG](../uml/fitur/02-cari-kamar.drawio.png) |
| 03 | Detail kamar | [Draw.io](../uml/fitur/03-detail-kamar.drawio) | [PNG](../uml/fitur/03-detail-kamar.drawio.png) |
| 04 | Reservasi | [Draw.io](../uml/fitur/04-reservasi.drawio) | [PNG](../uml/fitur/04-reservasi.drawio.png) |
| 05 | Pembayaran | [Draw.io](../uml/fitur/05-pembayaran.drawio) | [PNG](../uml/fitur/05-pembayaran.drawio.png) |
| 06 | Notifikasi Midtrans | [Draw.io](../uml/fitur/06-notifikasi-midtrans.drawio) | [PNG](../uml/fitur/06-notifikasi-midtrans.drawio.png) |
| 07 | Riwayat reservasi | [Draw.io](../uml/fitur/07-riwayat-reservasi.drawio) | [PNG](../uml/fitur/07-riwayat-reservasi.drawio.png) |
| 08 | Detail reservasi | [Draw.io](../uml/fitur/08-detail-reservasi.drawio) | [PNG](../uml/fitur/08-detail-reservasi.drawio.png) |
| 09 | Pembatalan reservasi | [Draw.io](../uml/fitur/09-pembatalan-reservasi.drawio) | [PNG](../uml/fitur/09-pembatalan-reservasi.drawio.png) |
| 10 | Kirim testimoni | [Draw.io](../uml/fitur/10-kirim-testimoni.drawio) | [PNG](../uml/fitur/10-kirim-testimoni.drawio.png) |
| 11 | Login | [Draw.io](../uml/fitur/11-login.drawio) | [PNG](../uml/fitur/11-login.drawio.png) |
| 12 | Register | [Draw.io](../uml/fitur/12-register.drawio) | [PNG](../uml/fitur/12-register.drawio.png) |
| 13 | Login Google | [Draw.io](../uml/fitur/13-login-google.drawio) | [PNG](../uml/fitur/13-login-google.drawio.png) |
| 14 | Lupa sandi | [Draw.io](../uml/fitur/14-lupa-sandi.drawio) | [PNG](../uml/fitur/14-lupa-sandi.drawio.png) |
| 15 | Reset sandi | [Draw.io](../uml/fitur/15-reset-sandi.drawio) | [PNG](../uml/fitur/15-reset-sandi.drawio.png) |
| 16 | Verifikasi email | [Draw.io](../uml/fitur/16-verifikasi-email.drawio) | [PNG](../uml/fitur/16-verifikasi-email.drawio.png) |
| 17 | Autentikasi dua faktor | [Draw.io](../uml/fitur/17-autentikasi-dua-faktor.drawio) | [PNG](../uml/fitur/17-autentikasi-dua-faktor.drawio.png) |
| 18 | Konfirmasi sandi | [Draw.io](../uml/fitur/18-konfirmasi-sandi.drawio) | [PNG](../uml/fitur/18-konfirmasi-sandi.drawio.png) |
| 19 | Logout | [Draw.io](../uml/fitur/19-logout.drawio) | [PNG](../uml/fitur/19-logout.drawio.png) |
| 20 | Pengaturan profil | [Draw.io](../uml/fitur/20-pengaturan-profil.drawio) | [PNG](../uml/fitur/20-pengaturan-profil.drawio.png) |
| 21 | Pengaturan keamanan | [Draw.io](../uml/fitur/21-pengaturan-keamanan.drawio) | [PNG](../uml/fitur/21-pengaturan-keamanan.drawio.png) |
| 22 | Pengaturan tampilan | [Draw.io](../uml/fitur/22-pengaturan-tampilan.drawio) | [PNG](../uml/fitur/22-pengaturan-tampilan.drawio.png) |
| 23 | Login staf | [Draw.io](../uml/fitur/23-login-staf.drawio) | [PNG](../uml/fitur/23-login-staf.drawio.png) |
| 24 | Dashboard staf | [Draw.io](../uml/fitur/24-dashboard-staf.drawio) | [PNG](../uml/fitur/24-dashboard-staf.drawio.png) |
| 25 | Daftar reservasi staf | [Draw.io](../uml/fitur/25-daftar-reservasi-staf.drawio) | [PNG](../uml/fitur/25-daftar-reservasi-staf.drawio.png) |
| 26 | Detail reservasi staf | [Draw.io](../uml/fitur/26-detail-reservasi-staf.drawio) | [PNG](../uml/fitur/26-detail-reservasi-staf.drawio.png) |
| 27 | Ubah status reservasi staf | [Draw.io](../uml/fitur/27-ubah-status-reservasi-staf.drawio) | [PNG](../uml/fitur/27-ubah-status-reservasi-staf.drawio.png) |
| 28 | Unduh laporan pendapatan | [Draw.io](../uml/fitur/28-unduh-laporan-pendapatan.drawio) | [PNG](../uml/fitur/28-unduh-laporan-pendapatan.drawio.png) |
| 29 | Login admin | [Draw.io](../uml/fitur/29-login-admin.drawio) | [PNG](../uml/fitur/29-login-admin.drawio.png) |
| 30 | Dashboard admin | [Draw.io](../uml/fitur/30-dashboard-admin.drawio) | [PNG](../uml/fitur/30-dashboard-admin.drawio.png) |
| 31 | Data kamar | [Draw.io](../uml/fitur/31-data-kamar.drawio) | [PNG](../uml/fitur/31-data-kamar.drawio.png) |
| 32 | Tambah kamar | [Draw.io](../uml/fitur/32-tambah-kamar.drawio) | [PNG](../uml/fitur/32-tambah-kamar.drawio.png) |
| 33 | Edit kamar | [Draw.io](../uml/fitur/33-edit-kamar.drawio) | [PNG](../uml/fitur/33-edit-kamar.drawio.png) |
| 34 | Hapus kamar | [Draw.io](../uml/fitur/34-hapus-kamar.drawio) | [PNG](../uml/fitur/34-hapus-kamar.drawio.png) |
| 35 | Data fasilitas | [Draw.io](../uml/fitur/35-data-fasilitas.drawio) | [PNG](../uml/fitur/35-data-fasilitas.drawio.png) |
| 36 | Tambah fasilitas | [Draw.io](../uml/fitur/36-tambah-fasilitas.drawio) | [PNG](../uml/fitur/36-tambah-fasilitas.drawio.png) |
| 37 | Edit fasilitas | [Draw.io](../uml/fitur/37-edit-fasilitas.drawio) | [PNG](../uml/fitur/37-edit-fasilitas.drawio.png) |
| 38 | Hapus fasilitas | [Draw.io](../uml/fitur/38-hapus-fasilitas.drawio) | [PNG](../uml/fitur/38-hapus-fasilitas.drawio.png) |
| 39 | Data reservasi admin | [Draw.io](../uml/fitur/39-data-reservasi-admin.drawio) | [PNG](../uml/fitur/39-data-reservasi-admin.drawio.png) |
| 40 | Ubah status reservasi admin | [Draw.io](../uml/fitur/40-ubah-status-reservasi-admin.drawio) | [PNG](../uml/fitur/40-ubah-status-reservasi-admin.drawio.png) |
| 41 | Data pengguna | [Draw.io](../uml/fitur/41-data-pengguna.drawio) | [PNG](../uml/fitur/41-data-pengguna.drawio.png) |
| 42 | Tambah pengguna | [Draw.io](../uml/fitur/42-tambah-pengguna.drawio) | [PNG](../uml/fitur/42-tambah-pengguna.drawio.png) |
| 43 | Edit pengguna | [Draw.io](../uml/fitur/43-edit-pengguna.drawio) | [PNG](../uml/fitur/43-edit-pengguna.drawio.png) |
| 44 | Hapus pengguna | [Draw.io](../uml/fitur/44-hapus-pengguna.drawio) | [PNG](../uml/fitur/44-hapus-pengguna.drawio.png) |
| 45 | Pengaturan akun admin | [Draw.io](../uml/fitur/45-pengaturan-akun-admin.drawio) | [PNG](../uml/fitur/45-pengaturan-akun-admin.drawio.png) |

Object snapshots per domain tersedia di `docs/object-diagram/modules/`. Snapshot menampilkan nilai ilustratif; diagram arsitektur menunjukkan cakupan alur lintas modul, sedangkan peta fitur dan diagram terperinci menunjukkan alur per fitur.
