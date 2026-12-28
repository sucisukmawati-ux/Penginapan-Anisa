# Class Diagram Penginapan Anisa

## 1. Tujuan

Dokumen ini menjelaskan Class Diagram aktual Sistem Informasi Reservasi Penginapan Anisa. Isi diagram berasal secara eksklusif dari `docs/uml-analysis.md`, yang merupakan ringkasan verifikasi terhadap source code, migration, route, middleware, test, seeder, README, dan diagram lama.

## 2. File hasil

| File | Fungsi |
|---|---|
| `class-diagram-penginapan-anisa.drawio` | Sumber utama yang dapat diedit di diagrams.net/Draw.io |
| `class-diagram-penginapan-anisa.svg` | Hasil vektor untuk pemeriksaan dan laporan |
| `class-diagram-penginapan-anisa.png` | Hasil raster untuk laporan |

Diagram terdiri atas satu halaman landscape dengan latar putih, kotak siku, border gelap, dan hubungan ortogonal.

## 3. Daftar class dan tanggung jawab

### Model

| Class | Tanggung jawab |
|---|---|
| `App\Models\User` | Akun pengguna, role, profil, verifikasi email, dan relasi reservasi |
| `App\Models\Room` | Inventaris kamar, tipe, lantai, tarif, fasilitas, status, dan ketersediaan |
| `App\Models\Facility` | Master fasilitas kamar |
| `App\Models\Reservation` | Jadwal, durasi, tamu, nominal, status reservasi/pembayaran, dan order Midtrans |
| `App\Models\Payment` | Data transaksi dan status pembayaran |
| `App\Models\Testimonial` | Ulasan/testimoni publik |
| `App\Enums\UserRole` | Nilai role `admin`, `staff`, dan `guest` |

### Controller

| Class | Tanggung jawab |
|---|---|
| `App\Http\Controllers\LandingController` | Menampilkan beranda |
| `App\Http\Controllers\GuestRoomController` | Daftar dan detail kamar publik |
| `App\Http\Controllers\ReservationController` | Membuat, melihat, dan membatalkan reservasi |
| `App\Http\Controllers\PaymentController` | Checkout dan webhook pembayaran |
| `App\Http\Controllers\TestimonialController` | Menerima testimoni |
| `App\Http\Controllers\GoogleAuthController` | Redirect dan callback OAuth Google |
| `App\Http\Controllers\AdminController` | Dashboard dan daftar reservasi |
| `App\Http\Controllers\RevenueReportController` | Tampilan dan ekspor laporan pendapatan |
| `App\Http\Controllers\Admin\RoomController` | CRUD kamar dan perubahan status |
| `App\Http\Controllers\Admin\FacilityController` | CRUD fasilitas |
| `App\Http\Controllers\Admin\UserController` | CRUD pengguna |
| `App\Http\Controllers\Admin\ReservationManagementController` | Perubahan status reservasi |

### Service dan komponen pendukung

| Class | Tanggung jawab |
|---|---|
| `App\Services\RoomAvailability` | Jendela booking, bentrok jadwal, dan daftar jadwal terpakai |
| `App\Services\MidtransService` | Membuat transaksi Snap dan memverifikasi signature |
| `App\Services\RevenueReportService` | Mengagregasi pembayaran berstatus `paid` |
| `App\Services\WhatsAppService` | Stub pengembalian payload WhatsApp dengan status `queued` |
| `App\Actions\Fortify\CreateNewUser` | Registrasi pengguna baru |
| `App\Actions\Fortify\ResetUserPassword` | Reset password |
| `App\Livewire\Actions\Logout` | Logout |
| `App\Http\Middleware\EnsureUserHasRole` | Otorisasi berbasis role |

Midtrans dan Google OAuth ditampilkan sebagai `<<external service>>` dan bukan model database.

## 4. Atribut dan method penting

Atribut model bertanda `+` merupakan atribut persistent Eloquent yang diakses melalui mekanisme magic property. Nama tipe diperoleh dari migration, cast, fillable, atau anotasi model.

- `User`: id, name, email, status verifikasi, password, role, phone, field 2FA, timestamps; method `reservations()`, `isAdmin()`, `isStaff()`, `initials()`.
- `Room`: data kamar, lantai, status, tipe, tarif, dan konstanta static/readOnly `TYPE_FAN`, `TYPE_AC`, `ROOM_TYPES`, `FLOOR_DOWN`, `FLOOR_UP`, `FLOORS`, `RATES`; method relasi dan helper ditampilkan dari source.
- `Facility`: data fasilitas dan relasi `rooms()`.
- `Reservation`: foreign key, tamu, jadwal, durasi, total, status, order Midtrans, dan relasi user/room/payment/payments.
- `Payment`: reservation/user foreign key, order, transaction, nominal, status, tipe pembayaran, dan respons Midtrans.
- `Testimonial`: nama, konten, rating, dan timestamps.
- `UserRole`: enum `ADMIN`, `STAFF`, `GUEST`, dan `values()`.

`Reservation::payment()` adalah `HasOne` dengan `latestOfMany()` untuk satu pembayaran terbaru. Hubungan data `Reservation`–`Payment` tetap one-to-many melalui `payments()`.

## 5. Jenis relasi dan multiplicity

### Association

| Hubungan | Multiplicity |
|---|---|
| `User` – `Reservation` | `1` – `0..*` |
| `Room` – `Reservation` | `1` – `0..*` |
| `User` – `Payment` | `1` – `0..*` |
| `Reservation` – `Payment` | `1` – `0..*` |
| `Reservation` – pembayaran terbaru dari `payment()` | `1` – `0..1` sebagai relasi helper |
| `Room` – `Facility` | `0..*` – `0..*` |
| `User` – `UserRole` | `1` – `1` |

### Dependency

Controller, middleware, dan service memakai dependency terhadap model, enum, atau layanan yang dipanggil. Garis dependency ditampilkan putus-putus dengan panah terbuka.

Relasi penting:

- `ReservationController` → `Reservation`, `Room`, `RoomAvailability`, `WhatsAppService`, `User`
- `GuestRoomController` → `Room`, `RoomAvailability`
- `PaymentController` → `Reservation`, `Payment`, `MidtransService`, `User`
- `MidtransService` → Midtrans
- `GoogleAuthController` → Google OAuth
- `EnsureUserHasRole` → `User`, `UserRole`
- `RevenueReportController` → `RevenueReportService`

Cascade delete tidak ditampilkan sebagai composition karena tidak terbukti kepemilikan siklus hidup pada domain.

## 6. Pemetaan class ke file dan tabel

| Class | File sumber | Tabel domain |
|---|---|---|
| `User` | `app/Models/User.php` | `users` |
| `Room` | `app/Models/Room.php` | `rooms`, `facility_room` |
| `Facility` | `app/Models/Facility.php` | `facilities`, `facility_room` |
| `Reservation` | `app/Models/Reservation.php` | `reservations` |
| `Payment` | `app/Models/Payment.php` | `payments` |
| `Testimonial` | `app/Models/Testimonial.php` | `testimonials` |
| `UserRole` | `app/Enums/UserRole.php` | Kolom `users.role` |

## 7. Aturan domain yang tercermin

- Tarif fan: tiga jam 100.000, setengah hari 150.000, overnight 250.000.
- Tarif AC: tiga jam 150.000, setengah hari 200.000, overnight 350.000.
- `three_hours` = 3 jam, `half_day` = 12 jam.
- Overnight menetapkan check-in 14.00 dan check-out 12.00 serta mengalikan tarif dengan nights.
- Pembuatan reservasi aktual langsung mengubah status menjadi `confirmed` dengan `payment_status='pending'`.
- Status reservasi sah yang ditemukan: `pending`, `confirmed`, `checked_in`, `checked_out`, `cancelled`.
- Status pembayaran: `pending`, `paid`, `cancelled`, `expired`, `failed`, `refunded`.

## 8. Class yang tidak dimasukkan

Tidak ada class model fiktif `TipeKamar`, `TarifKamar`, `DetailReservasi`, `Notifikasi`, `Laporan`, `Kelola_Kamar`, `Kelola_Pengguna`, `Registrasi`, `Login`, atau `Kelola_Pemesanan`.

Kelas framework/vendor tidak dimasukkan secara menyeluruh. Passkey dan WhatsAppLog tidak memiliki class Eloquent pada aplikasi:

- Passkey dikelola oleh Fortify/vendor dan disimpan pada tabel `passkeys`.
- WhatsAppLog adalah tabel migration tetapi tidak ada model atau kode aplikasi yang membacanya.
- `WhatsAppService` tetap ditampilkan sebagai service stub karena benar-benar dipanggil oleh `ReservationController`.
- Tabel pivot `facility_room` tidak ditampilkan sebagai class.
- Tabel infrastruktur Laravel tidak ditampilkan.

## 9. Perbedaan README lama dan kode

README lama menyebut 17 tabel aktif dan WhatsApp sebagai stub; kedua hal tersebut konsisten dengan migration/source. README lama juga menyebut passkey sebagai bagian domain, tetapi tidak ada model Passkey buatan proyek. Diagram lama tidak dijadikan sumber atribut/method; isi diprioritaskan pada source dan `docs/uml-analysis.md`.
