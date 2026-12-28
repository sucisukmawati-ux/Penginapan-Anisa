# Analisis UML Aktual Penginapan Anisa

Dokumen ini menjadi satu-satunya sumber isi untuk Fase 2 dan Fase 3. Analisis berdasarkan urutan kebenaran: kode sumber, migration, route/middleware, test/factory/seeder, README, lalu diagram lama. Database produksi tidak diakses. File `.env`, password, API key, dan kredensial tidak dibaca atau dicantumkan.

## 1. Lingkup dan versi yang terverifikasi

- Laravel Framework `^13.17`, PHP `^8.3`, Fortify `^1.37.2`, Socialite `^5.31`, Livewire `^4.1`, Flux `^2.13.1`: `composer.json`.
- Laravel bootstrap menggunakan web route dan pengecualian CSRF khusus Midtrans: `bootstrap/app.php:3-21`.
- Route aplikasi terdaftar pada `routes/web.php` dan `routes/settings.php`.
- Sistem menggunakan MySQL/SQLite sesuai konfigurasi lingkungan; karena koneksi aktif tidak dapat dipastikan sebagai lokal, schema diperoleh dari migration dan hasil pemeriksaan SQLite sebelumnya. Tidak ada perintah perubahan database dijalankan dalam fase ini.

## 2. Model dan class terverifikasi

| Nama class | Namespace | File sumber | Dipakai oleh route/class | Termasuk diagram |
|---|---|---|---|---|
| `User` | `App\Models` | `app/Models/User.php` | Reservasi, pembayaran, middleware role, controller admin/tamu | Ya |
| `Room` | `App\Models` | `app/Models/Room.php` | Kamar publik/admin, reservasi, availability, dashboard | Ya |
| `Facility` | `App\Models` | `app/Models/Facility.php` | Relasi kamar dan CRUD fasilitas admin | Ya |
| `Reservation` | `App\Models` | `app/Models/Reservation.php` | ReservationController, admin reservasi, pembayaran | Ya |
| `Payment` | `App\Models` | `app/Models/Payment.php` | PaymentController, dashboard, revenue report | Ya |
| `Testimonial` | `App\Models` | `app/Models/Testimonial.php` | TestimonialController dan LandingController | Ya |
| `UserRole` | `App\Enums` | `app/Enums/UserRole.php` | Cast role pada User, middleware, controller, CreateNewUser | Ya |
| `LandingController` | `App\Http\Controllers` | `app/Http/Controllers/LandingController.php` | `GET /` | Ya |
| `GuestRoomController` | `App\Http\Controllers` | `app/Http/Controllers/GuestRoomController.php` | `GET /kamar`, `GET /kamar/{slug}` | Ya |
| `ReservationController` | `App\Http\Controllers` | `app/Http/Controllers/ReservationController.php` | Route reservasi tamu | Ya |
| `PaymentController` | `App\Http\Controllers` | `app/Http/Controllers/PaymentController.php` | Checkout dan webhook Midtrans | Ya |
| `TestimonialController` | `App\Http\Controllers` | `app/Http/Controllers/TestimonialController.php` | `POST /testimoni` | Ya |
| `GoogleAuthController` | `App\Http\Controllers` | `app/Http/Controllers/GoogleAuthController.php` | OAuth Google | Ya |
| `AdminController` | `App\Http\Controllers` | `app/Http/Controllers/AdminController.php` | Dashboard dan daftar reservasi | Ya |
| `RevenueReportController` | `App\Http\Controllers` | `app/Http/Controllers/RevenueReportController.php` | Laporan pendapatan staf/admin | Ya |
| `Admin\RoomController` | `App\Http\Controllers\Admin` | `app/Http/Controllers/Admin/RoomController.php` | CRUD dan status kamar admin | Ya |
| `Admin\FacilityController` | `App\Http\Controllers\Admin` | `app/Http/Controllers/Admin/FacilityController.php` | CRUD fasilitas admin | Ya |
| `Admin\UserController` | `App\Http\Controllers\Admin` | `app/Http/Controllers/Admin/UserController.php` | CRUD pengguna admin | Ya |
| `Admin\ReservationManagementController` | `App\Http\Controllers\Admin` | `app/Http/Controllers/Admin/ReservationManagementController.php` | Ubah status reservasi staf/admin | Ya |
| `RoomAvailability` | `App\Services` | `app/Services/RoomAvailability.php` | GuestRoomController dan ReservationController | Ya |
| `MidtransService` | `App\Services` | `app/Services/MidtransService.php` | PaymentController | Ya |
| `RevenueReportService` | `App\Services` | `app/Services/RevenueReportService.php` | RevenueReportController | Ya |
| `WhatsAppService` | `App\Services` | `app/Services/WhatsAppService.php` | ReservationController; stub | Ya |
| `CreateNewUser` | `App\Actions\Fortify` | `app/Actions/Fortify/CreateNewUser.php` | Fortify registration | Ya |
| `ResetUserPassword` | `App\Actions\Fortify` | `app/Actions/Fortify/ResetUserPassword.php` | Fortify reset password | Ya |
| `EnsureUserHasRole` | `App\Http\Middleware` | `app/Http/Middleware/EnsureUserHasRole.php` | Alias middleware `role` | Ya |
| `Logout` | `App\Livewire\Actions` | `app/Livewire/Actions/Logout.php` | Aksi logout Livewire yang dibutuh UI | Ya |

## 3. Atribut dan method model

Konvensi `+` pada atribut model menandai atribut persistent Eloquent yang diakses melalui magic accessor, bukan field PHP yang dideklarasikan secara eksplisit.

### 3.1 `App\Models\User`

**Atribut persistent:**

- `+ id: int`
- `+ name: string`
- `+ email: string`
- `+ email_verified_at: datetime|null`
- `+ password: string`
- `+ remember_token: string|null`
- `+ role: UserRole = guest`
- `+ phone: string|null`
- `+ two_factor_secret: string|null`
- `+ two_factor_recovery_codes: string|null`
- `+ two_factor_confirmed_at: datetime|null`
- `+ created_at: datetime|null`
- `+ updated_at: datetime|null`

**Konfigurasi/trait:** `User` extends `Illuminate\Foundation\Auth\User`, implements `MustVerifyEmail` dan `PasskeyUser`, menggunakan `HasFactory`, `Notifiable`, `PasskeyAuthenticatable`, `TwoFactorAuthenticatable`: `app/Models/User.php:1-38`.

`Fillable`: name, email, email_verified_at, password, role, phone. `Hidden`: password, two_factor_secret, two_factor_recovery_codes, remember_token: `app/Models/User.php:31-32,45-50`. Tidak ada method `payments()` atau `isGuest()` yang dideklarasikan langsung pada model.

**Method langsung:**

- `+ reservations(): HasMany`, `app/Models/User.php:54-57`
- `+ isAdmin(): bool`, `app/Models/User.php:59-62`
- `+ isStaff(): bool`, `app/Models/User.php:64-67`
- `+ initials(): string`, `app/Models/User.php:72-80`

Tidak ada atribut `isGuest` sebagai method.

### 3.2 `App\Models\Room`

**Atribut persistent:**

- `+ id: int`
- `+ name: string`
- `+ slug: string`
- `+ description: text`
- `+ price_per_night: decimal`
- `+ capacity: int = 2`
- `+ floor: string = atas`
- `+ status: string = available`
- `+ image_url: string|null`
- `+ is_featured: bool = false`
- `+ room_type: string = fan`
- `+ created_at: datetime|null`
- `+ updated_at: datetime|null`

**Konstanta static/readOnly:**

- `{static readOnly} TYPE_FAN: string = 'fan'`
- `{static readOnly} TYPE_AC: string = 'ac'`
- `{static readOnly} ROOM_TYPES: array = ['fan','ac']`
- `{static readOnly} FLOOR_DOWN: string = 'bawah'`
- `{static readOnly} FLOOR_UP: string = 'atas'`
- `{static readOnly} FLOORS: array`
- `{static readOnly} RATES: array`, fan 100.000/150.000/250.000 dan AC 150.000/200.000/350.000 untuk tiga jam/setengah hari/menginap

Bukti konstanta: `app/Models/Room.php:15-40`.

`Fillable`: name, slug, description, room_type, price_per_night, capacity, floor, status, image_url, is_featured: `app/Models/Room.php:43-54`. Cast: decimal:2 dan boolean: `app/Models/Room.php:56-59`.

**Method langsung:**

- `+ facilities(): BelongsToMany`, `app/Models/Room.php:61-64`
- `+ reservations(): HasMany`, `app/Models/Room.php:66-69`
- `+ scopeAvailable($query)`, `app/Models/Room.php:71-74`
- `+ formattedPrice(): string`, `app/Models/Room.php:76-79`
- `+ imageUrl(): string|null`, `app/Models/Room.php:81-96`
- `+ floorLabel(): string`, `app/Models/Room.php:98-101`
- `+ rateFor(durationType: string): int`, `app/Models/Room.php:103-109`

### 3.3 `App\Models\Facility`

**Atribut persistent:** id, name, icon:string|null, description:text|null, created_at, updated_at. `Fillable`: name, icon, description: `app/Models/Facility.php:11-17`.

**Method langsung:** `+ rooms(): BelongsToMany`, `app/Models/Facility.php:19-22`.

### 3.4 `App\Models\Reservation`

**Atribut persistent:**

- id, user_id, room_id, guest_name:string|null, guest_phone:string|null
- check_in:date, check_out:date, nights:int=1, duration_type:string=overnight
- start_at:datetime|null, end_at:datetime|null, total_amount:decimal=0
- status:string=pending, payment_status:string=pending, midtrans_order_id:string|null, notes:text|null
- created_at, updated_at

Konfigurasi fillable dan cast: `app/Models/Reservation.php:13-40`.

**Method langsung:**

- `+ user(): BelongsTo`, `app/Models/Reservation.php:42-45`
- `+ getGuestDisplayNameAttribute(): string`, `app/Models/Reservation.php:47-50`
- `+ room(): BelongsTo`, `app/Models/Reservation.php:52-55`
- `+ payment(): HasOne`, `app/Models/Reservation.php:57-60`
- `+ payments(): HasMany`, `app/Models/Reservation.php:62-65`
- `+ nights(): int`, `app/Models/Reservation.php:67-80`

`payment()` menggunakan `latestOfMany()` dan tidak boleh dimodelkan sebagai one-to-one terhadap seluruh pembayaran.

### 3.5 `App\Models\Payment`

**Atribut persistent:** id, reservation_id, user_id, transaction_id:string|null, order_id:string|null, amount:decimal=0, status:string=pending, payment_type:string|null, midtrans_response:array|null, created_at, updated_at.

`Fillable`: reservation_id, user_id, transaction_id, order_id, amount, status, payment_type, midtrans_response. Cast: amount decimal:2 dan midtrans_response array: `app/Models/Payment.php:13-27`.

**Method langsung:**

- `+ reservation(): BelongsTo`, `app/Models/Payment.php:29-32`
- `+ user(): BelongsTo`, `app/Models/Payment.php:34-37`

### 3.6 `App\Models\Testimonial`

**Atribut persistent:** id, name, content, rating:int|null, created_at, updated_at. `Fillable`: name, content, rating: `app/Models/Testimonial.php:9-13`. Cast rating integer: `app/Models/Testimonial.php:15-20`.

## 4. Enum dan class pendukung

### `App\Enums\UserRole`

`enum UserRole: string` dengan `ADMIN='admin'`, `STAFF='staff'`, `GUEST='guest'`, method static `values(): array`: `app/Enums/UserRole.php:3-18`.

Tidak ada subclass role.

### Middleware

`EnsureUserHasRole::handle(Request, Closure, string ...roles): Response`. Guest menerima guest, staff menerima staff atau admin, admin menerima admin: `app/Http/Middleware/EnsureUserHasRole.php:15-38`. Alias middleware `role` diregistrasi pada `app/Providers/AppServiceProvider.php:25-29`.

### Aksi autentikasi

- `CreateNewUser::create(array): User`, membuat role `GUEST`: `app/Actions/Fortify/CreateNewUser.php:21-36`.
- `ResetUserPassword::reset(User, array): void`: `app/Actions/Fortify/ResetUserPassword.php:19-29`.
- `Logout::__invoke(): Redirector|RedirectResponse`: `app/Livewire/Actions/Logout.php:15-24`.

Fortify menghubungkan kedua action tersebut pada provider: `app/Providers/FortifyServiceProvider.php:37-42`.

## 5. Controller dan method route

| Class | Method langsung | Route/bukti |
|---|---|---|
| `LandingController` | `+ index(): View` | `GET /`, `routes/web.php:17` |
| `GuestRoomController` | `index(Request, RoomAvailability): View`, `show(Room, RoomAvailability): View` | `routes/web.php:23-24` |
| `ReservationController` | `create`, `index`, `show`, `store`, `cancel` | `routes/web.php:38-41` |
| `PaymentController` | `checkout`, `notification`, private `paymentStatus`, private `authorizeReservation` | `routes/web.php:16,42`; `app/Http/Controllers/PaymentController.php:19-87,144-166` |
| `TestimonialController` | `store(Request): RedirectResponse` | `routes/web.php:17-20` |
| `GoogleAuthController` | `redirect(): RedirectResponse`, `callback(): RedirectResponse` | `routes/web.php:18-19` |
| `AdminController` | `dashboard(): View|RedirectResponse`, `reservations(): View` | `routes/web.php:26-27,35` |
| `RevenueReportController` | `index(Request, RevenueReportService): View`, `export(Request, RevenueReportService): StreamedResponse` | `routes/web.php:28-31` |
| `Admin\RoomController` | public CRUD dan updateStatus; private helper validatedData/storeRoomImage/filters/deleteStoredRoomImage | `routes/web.php:36-37` |
| `Admin\FacilityController` | public CRUD; private validatedData | `routes/web.php:38` |
| `Admin\UserController` | public CRUD | `routes/web.php:32-34` |
| `Admin\ReservationManagementController` | `updateStatus(Request, Reservation, RoomAvailability): RedirectResponse` | `routes/web.php:35-37` |

Method controller lengkap bersumber pada hasil pencarian direct declaration pada `app/Http/Controllers/**/*.php`.

## 6. Service

- `RoomAvailability`:
  - `bookingWindow(string, string, int=1): array`, tiga jam = 3 jam, setengah hari = 12 jam, overnight = check-in 14.00 dan check-out 12.00 + nights: `app/Services/RoomAvailability.php:15-29`
  - `availableRooms(...)`, `hasConflict(...)`, `reservedWindows(...)`: `app/Services/RoomAvailability.php:34-113`
- `MidtransService::createTransaction(array): array`, `verifyNotification(array): bool`, private `snapUrl(): string`: `app/Services/MidtransService.php:14-92`.
- `RevenueReportService::summarize(CarbonImmutable, CarbonImmutable, string): Collection`, hanya Payment berstatus paid: `app/Services/RevenueReportService.php:14-32`.
- `WhatsAppService::send(array): array`, hanya membuat payload status `queued`; tidak ada HTTP call: `app/Services/WhatsAppService.php:11-23`. Ini fitur stub.

## 7. Schema database aktif menurut migration

### Tabel domain

| Tabel | PK | Foreign key | Unique | Aturan penting |
|---|---|---|---|---|
| `users` | id | — | email | role default guest; phone nullable; field 2FA nullable |
| `rooms` | id | — | slug | floor migration default atas; room_type default fan; capacity 2; status available; decimal 12,2 |
| `facilities` | id | — | name | icon/description nullable |
| `facility_room` | composite facility_id, room_id | facility_id, room_id | — | cascade delete; tabel pivot tanpa model custom |
| `reservations` | id | user_id → users; room_id → rooms | midtrans_order_id | kedua FK cascade delete |
| `payments` | id | reservation_id → reservations; user_id → users | order_id | kedua FK cascade delete |
| `whatsapp_logs` | id | reservation_id, user_id nullable | — | FK nullOnDelete; status default queued |
| `testimonials` | id | — | — | rating nullable unsigned tiny integer |
| `passkeys` | id | user_id → users | credential_id | cascade delete |

### Tabel infrastruktur

`password_reset_tokens`, `sessions`, `cache`, `cache_locks`, `jobs`, `job_batches`, `failed_jobs`, `migrations`. Tidak memiliki tanggung jawab model domain dan tidak dimasukkan ke Class Diagram utama.

Primary keys, nullable, default, dan FK utama berasal dari migration:

- users: `database/migrations/0001_01_01_000000_create_users_table.php:14-21`, role/phone: `database/migrations/2026_10_13_000001_add_hotel_fields_to_users_table.php:14-17`, 2FA: `database/migrations/2025_08_14_170933_add_two_factor_columns_to_users_table.php:14-18`
- rooms: `database/migrations/2026_10_13_000002_create_rooms_table.php:11-21`, room_type/durasi: `database/migrations/2026_10_13_000007_add_room_booking_durations.php:11-18`, floor: `database/migrations/2026_12_01_000002_add_floor_to_rooms_table.php:12-23`
- facilities/pivot: `database/migrations/2026_10_13_000003_create_facilities_table.php:11-23`
- reservations: `database/migrations/2026_10_13_000004_create_reservations_table.php:11-24`, guest_name: `database/migrations/2026_10_15_000001_add_guest_name_to_reservations_table.php:11-14`, guest_phone: `database/migrations/2026_10_15_000002_add_guest_phone_to_reservations_table.php:11-14`
- payments: `database/migrations/2026_10_13_000005_create_payments_table.php:11-22`
- testimonial/rating: `database/migrations/2026_10_15_000000_create_testimonials_table.php:11-16`, `database/migrations/2026_10_29_000002_add_rating_to_testimonials_table.php:11-14`
- whatsapp_logs: `database/migrations/2026_10_13_000006_create_whatsapp_logs_table.php:11-21`
- passkeys: `database/migrations/2024_01_01_000000_create_passkeys_table.php:14-24`

Tidak ada class Eloquent Passkey atau WhatsAppLog dalam `app/Models/`. Passkey didukung oleh trait/vendor Fortify pada `User`, sedangkan WhatsAppLog hanya tabel migration dan tidak dipakai oleh `WhatsAppService`.

## 8. Relasi antarmodel

| Class A | Class B | Jenis UML | Multiplicity A | Multiplicity B | Bukti |
|---|---|---|---|---|---|
| `User` | `Reservation` | Association | 1 | 0..* | `User::reservations()` dan FK reservations.user_id; `app/Models/User.php:54-57`, migration baris 13 |
| `Room` | `Reservation` | Association | 1 | 0..* | `Room::reservations()`, FK reservations.room_id; `app/Models/Room.php:66-69`, migration baris 14 |
| `User` | `Payment` | Association | 1 | 0..* | Tidak ada method `payments()` pada User, tetapi FK payments.user_id dan migrasi cascade membuktikan relasi data | `app/Models/Payment.php:34-37`, `database/migrations/2026_10_13_000005_create_payments_table.php:14` |
| `Reservation` | `Payment` | Association | 1 | 0..* | `Reservation::payments()` HasMany; FK payments.reservation_id; `app/Models/Reservation.php:62-65`, migration baris 13 |
| `Reservation` | `Payment` | Association helper | 0..1 | 1 | `payment()` HasOne latestOfMany hanya mengambil pembayaran terbaru; bukan relasi one-to-one seluruh schema | `app/Models/Reservation.php:57-60` |
| `Room` | `Facility` | Association many-to-many | 0..* | 0..* | `belongsToMany` dua arah; pivot composite: `app/Models/Room.php:61-64`, `app/Models/Facility.php:19-22`, migration baris 19-22 |
| `User` | `UserRole` | Association/dependency data | 1 | 1 | Cast role ke enum; `app/Models/User.php:45-51`; enum `app/Enums/UserRole.php:3-18` |
| `User` | Passkey data | Association | 1 | 0..* | Passkey tabel user_id cascade, tetapi tidak ada class model | migration `2024_01_01_...:16-21` |

Tidak ada generalization domain. `User` extends Authenticatable vendor, tetapi vendor tidak ditampilkan agar tetap pada scope class aplikasi.

## 9. Relasi controller/service/middleware

Semua relasi berikut adalah Dependency, bukan Association persistensi:

- `ReservationController ..> Reservation`, `Room`, `RoomAvailability`, `WhatsAppService`, `User`: route dan method store.
- `GuestRoomController ..> Room`, `RoomAvailability`.
- `PaymentController ..> Reservation`, `Payment`, `MidtransService`, `User`.
- `AdminController ..> Room`, `Reservation`, `Payment`, `User`.
- `Admin\RoomController ..> Room`.
- `Admin\FacilityController ..> Facility`.
- `Admin\UserController ..> User`, `UserRole`.
- `Admin\ReservationManagementController ..> Reservation`, `RoomAvailability`.
- `RevenueReportController ..> RevenueReportService`.
- `LandingController ..> Room`, `Testimonial`.
- `TestimonialController ..> Testimonial`.
- `GoogleAuthController ..> User`, `UserRole`, Socialite/Google OAuth.
- `EnsureUserHasRole ..> User`, `UserRole`.
- `MidtransService ..> Midtrans external service`.
- `GoogleAuthController ..> Google OAuth external service`.

## 10. Status reservasi dan pembayaran

### Reservasi

Nilai sah yang ditemukan pada controller validation dan update admin:

- Reservasi: `pending`, `confirmed`, `checked_in`, `checked_out`, `cancelled`: `app/Http/Controllers/Admin/ReservationManagementController.php:21-24`.
- Pembatalan: reservation `cancelled`, payment_status `cancelled`, payment `cancelled`: `app/Http/Controllers/ReservationController.php:146-152`.
- Pembuatan reservasi: status langsung `confirmed`, payment_status `pending`: `app/Http/Controllers/ReservationController.php:110-118`.
- Pembayaran: status `pending`, `paid`, `cancelled`, `expired`, `failed`, `refunded`: `app/Http/Controllers/PaymentController.php:144-154`.

Default migration reservasi/pembayaran adalah `pending`: `database/migrations/2026_10_13_000004_create_reservations_table.php:19-20`, `database/migrations/2026_10_13_000005_create_payments_table.php:18-19`.

## 11. Aturan tarif, durasi, dan waktu

- Durasi sah: `three_hours`, `half_day`, `overnight`: `app/Http/Controllers/ReservationController.php:53`.
- `start_at` wajib, bertipe tanggal, `after_or_equal:now`: baris yang sama.
- Overnight wajib nights 1–30: `app/Http/Controllers/ReservationController.php:55`.
- `three_hours` = 3 jam; `half_day` = 12 jam: `app/Services/RoomAvailability.php:19-25`.
- Overnight diset 14.00 dan checkout 12.00 setelah nights hari: `app/Services/RoomAvailability.php:19-22`.
- Tarif kamar fan: 100.000 3 jam, 150.000 setengah hari, 250.000 overnight. Tarif AC: 150.000, 200.000, 350.000: `app/Models/Room.php:30-40`.
- Total = tarif durasi * nights untuk overnight: `app/Http/Controllers/ReservationController.php:95-96`.
- Feature test membuktikan fan 3 jam Rp100.000, dari 10.00 sampai 13.00: `tests/Feature/ReservationBookingTest.php:37-56`.

## 12. Fitur stub atau belum terverifikasi

- **WhatsApp stub:** method mengembalikan status queued dan tidak melakukan HTTP request. Tidak ada model/kelas WhatsAppLog. Tidak ditulis sebagai notifikasi database aktif.
- **Passkey:** fitur tersedia melalui vendor/Fortify dan tabel passkeys, tetapi tidak ada model app-level `Passkey`. Class diagram hanya boleh mencantumkannya sebagai mekanisme/relasi data bila ada bukti source; tidak ada class Passkey buatan proyek.
- **Midtrans:** integrasi HTTP nyata memerlukan konfigurasi server key; payment notification memverifikasi signature dan nominal.
- **Google OAuth:** integrasi nyata, mengharuskan klaim email terverifikasi pada alur callback.
- **Database aktif:** koneksi produksi tidak diperiksa. Migration menjadi sumber tertinggi kedua setelah source untuk schema. Tidak ada perubahan database dijalankan.

## 13. Perbedaan README lama dan diagram lama

- README menyatakan sistem memiliki 17 tabel aktif dan memodelkan WhatsApp sebagai stub: konsisten dengan migration/source. `README.md:831,140`.
- README menyebut model hanya six domain dan tabel passkeys sebagai tabel domain; tidak ada model Passkey. Konsisten untuk tidak membuat class.
- README menyatakan tabel 17 aktif; migration saat ini memiliki 17 tabel domain/infrastruktur setelah mengabaikan tabel billing yang sudah di-drop. Butir ini belum terverifikasi terhadap database MySQL aktif karena tidak ada koneksi lokal terverifikasi.
- Kelas model yang tampaknya muncul pada diagram lama perlu diverifikasi; daftar class Fase 2 dibatasi pada class yang benar-benar ada di source.
- Diagram lama bukan sumber kebenaran atribut/method. Nama class internal/fitur yang hanya berupa label tidak boleh dimasukkan.

## 14. File/area yang tidak tersedia

- `AGENTS.md`: tidak ditemukan pada root.
- Tidak ada folder `resources/views/` pada hasil pencarian awal? Folder tersebut tidak dicantumkan dalam hasil glob fase ini. Hasil eksplorasi proyek sebelumnya menunjukkan aplikasi Livewire/Blade, tetapi analisis class tetap berpusat pada source PHP.
- Tidak ada `docs/uml-analysis.md` sebelumnya; file ini dibuat baru.
- Tidak ditemukan model `Passkey`, `WhatsAppLog`, atau custom pivot `FacilityRoom`.

## 15. Ringkasan untuk Fase 2

Class kandidat yang akan dimasukkan:

1. 6 model domain: `User`, `Room`, `Facility`, `Reservation`, `Payment`, `Testimonial`.
2. 1 enum: `UserRole`.
3. 9 controller inti/admin: 6 publik/admin umum dan 4 namespace admin.
4. 4 service.
5. 4 class pendukung autentikasi/middleware.
6. 2 layanan eksternal untuk representasi UML: Midtrans dan Google OAuth.

## 16. Hasil validasi Fase 4

- XML kedua file Draw.io dapat diparse.
- Masing-masing diagram memiliki tepat satu `<diagram>`.
- Semua ID `mxCell` unik.
- Semua edge memiliki `source`, `target`, dan `<mxGeometry relative="1" as="geometry"/>`.
- Tidak ada source atau target edge yang mengarah ke ID yang tidak ada.
- SVG kedua diagram dapat diparse sebagai XML.
- PNG Class Diagram berukuran 2850×1900.
- Object Diagram menampilkan 8 instance dari seluruh 6 model Eloquent aktual; ada 6 association link.
- PNG Object Diagram berukuran 1900×1200.
- Pemeriksaan visual menunjukkan seluruh instance dan atribut terlihat tanpa pemotongan.
- Snapshot Object Diagram konsisten: `r1.user_id=u1.id`, `r1.room_id=km1.id`, `p1.reservation_id=r1.id`, `p1.user_id=u1.id`, `p1.amount=r1.total_amount=100000`, dan `p1.order_id=r1.midtrans_order_id`.
