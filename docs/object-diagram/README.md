# Object Diagram Penginapan Anisa

## 1. Tujuan dan cakupan

Object Diagram ini adalah snapshot ilustratif data domain Penginapan Anisa pada satu waktu. Diagram meliputi instance dari **seluruh enam model Eloquent aktual**: `User`, `Room`, `Facility`, `Reservation`, `Payment`, dan `Testimonial`. Ini bukan diagram alur, bukan daftar seluruh class controller/service, dan bukan representasi tabel infrastruktur.

Semua nilai adalah sintetis, bukan rekaman transaksi nyata. Tidak ada data pribadi atau credential yang disalin dari screenshot yang dikirim.

## 2. File hasil

- `object-diagram-penginapan-anisa.drawio` — file utama yang dapat diedit.
- `object-diagram-penginapan-anisa.svg` — ekspor vektor.
- `object-diagram-penginapan-anisa.png` — ekspor gambar.
- `object-diagram-penginapan-anisa-v2.puml` — versi PlantUML dengan kotak pengelolaan fitur.
- `object-diagram-penginapan-anisa-v2.drawio` — versi Draw.io yang dapat diedit dengan objek, fitur, dan relasi yang sama seperti versi PlantUML v2.
- `object-diagram-penginapan-anisa-v2.svg` dan `object-diagram-penginapan-anisa-v2.png` — ekspor versi PlantUML.

Diagram Draw.io awal berfokus pada objek data. Versi PlantUML v2 menambahkan tiga instance `User` dari seeder (`admin01`, `staff01`, `tamu01`) serta 13 kotak fitur berstereotype `«fitur»` yang merujuk controller/aksi aktual. Nilai objek data tetap ilustratif dan mengikuti seeder, migration, serta aturan tarif aplikasi. Panah dari kotak fitur ke objek data bersifat representatif (satu objek utama per fitur) agar diagram tetap terbaca, bukan pemetaan lengkap seluruh akses fitur.

Diagram terdiri dari satu halaman landscape.

Keterangan dan relasi ditulis dalam Bahasa Indonesia. Nama class, atribut, dan nilai enum/status yang mengikuti kode sumber tetap dicantumkan agar dapat dicocokkan, dengan padanan Indonesianya—misalnya `Kamar (Room)`, `nama (name)`, dan `available (tersedia)`.

Snapshot pendamping per modul:

| Modul | Draw.io | Isi |
|---|---|---|
| Akun dan role | `modules/01-user-roles.drawio` | Instance User role guest, staff, admin; role tetap nilai enum, bukan subclass |
| Katalog kamar | `modules/02-katalog-kamar.drawio` | Dua tipe kamar dan pasangan fasilitas melalui many-to-many |
| Reservasi dan pembayaran | `modules/03-reservasi-pembayaran.drawio` | Snapshot booking tiga jam dan pembayaran lunas |
| Testimoni | `modules/04-testimoni.drawio` | Instance testimonial; tidak dihubungkan ke User karena relasi tidak ada |

Setiap snapshot pendamping memiliki ekspor `.svg` dan `.png`. Semua data pada snapshot tersebut sintetis.

## 3. Skenario snapshot

Seorang tamu memiliki satu reservasi kamar kipas angin tiga jam yang telah dibayar. Snapshot juga menampilkan kamar AC lain beserta fasilitasnya dan satu testimoni untuk memperlihatkan instance dari seluruh model domain. Testimoni berdiri sendiri karena tabel/model `Testimonial` tidak mempunyai foreign key atau relasi Eloquent ke `User`.

Tanggal booking contoh adalah 27 Desember 2026 pukul 08.00–11.00, setelah waktu acuan validasi 26 Desember 2026. Data ini ilustrasi struktur snapshot, bukan transaksi yang benar-benar terjadi.

## 4. Daftar objek dan class asal

| Objek | Class asal | Peran pada snapshot |
|---|---|---|
| `u1 : User` | `App\Models\User` | Akun tamu dengan role `guest` |
| `km1 : Room` | `App\Models\Room` | Kamar kipas yang dipakai reservasi |
| `f1 : Facility` | `App\Models\Facility` | Fasilitas kipas untuk `km1` |
| `km2 : Room` | `App\Models\Room` | Contoh kamar AC lain di inventaris |
| `f2 : Facility` | `App\Models\Facility` | Fasilitas AC untuk `km2` |
| `r1 : Reservation` | `App\Models\Reservation` | Reservasi tiga jam milik `u1` untuk `km1` |
| `p1 : Payment` | `App\Models\Payment` | Pembayaran lunas untuk `r1` oleh `u1` |
| `t1 : Testimonial` | `App\Models\Testimonial` | Satu testimoni ilustratif yang tidak memiliki relasi User pada schema |

`UserRole` adalah enum yang disimpan pada atribut `u1.role`, bukan instance entity tersendiri. `Passkey` dan `WhatsAppLog` tidak dibuat sebagai objek karena tidak ada model Eloquent aplikasi untuk kedua tabel tersebut.

## 5. Nilai atribut penting

- `u1`: id `1`, role `guest`; nama/email/telepon sintetis.
- `km1`: id `7`, `room_type=fan`, lantai `bawah`, status `available`, tarif menginap `250000`.
- `f1`: id `1`, fasilitas kipas angin.
- `km2`: id `1`, `room_type=ac`, lantai `bawah`, status `available`, tarif menginap `350000`.
- `f2`: id `2`, fasilitas AC.
- `r1`: id `101`, `user_id=1`, `room_id=7`, `duration_type=three_hours`, waktu mulai dan selesai sesuai tiga jam, nominal `100000`, status `confirmed`, `payment_status=paid`.
- `p1`: id `501`, `reservation_id=101`, `user_id=1`, nominal `100000`, status `paid`. Order ID sama dengan `r1.midtrans_order_id`.
- `t1`: id `1`, nama sintetis, teks testimoni ilustratif, rating `5`.

Atribut lain yang ditampilkan pada diagram juga berasal dari atribut model terkait dan nilainya dibuat sintetis. Tidak ada method atau tipe data pada instance diagram.

## 6. Hubungan antarobjek

1. `u1` — `r1`: User memiliki reservasi.
2. `u1` — `p1`: pembayaran terhubung ke pemilik pembayaran.
3. `km1` — `r1`: reservasi memesan kamar.
4. `km1` — `f1`: kamar kipas memiliki fasilitas kipas.
5. `km2` — `f2`: kamar AC memiliki fasilitas AC.
6. `r1` — `p1`: pembayaran dibuat untuk reservasi.

Link tersebut hanya memvisualisasikan association yang tersedia pada Class Diagram. Tidak ada link untuk `t1` karena model/schema tidak menyediakan relasi testimonial dengan user.

## 7. Konsistensi tarif, durasi, foreign key, dan status

- Tarif fan untuk `three_hours` adalah Rp100.000 menurut `Room::RATES`.
- `start_at=2026-12-27 08:00:00` dan `end_at=2026-12-27 11:00:00`, sesuai `RoomAvailability::bookingWindow()`.
- `r1.user_id = u1.id = 1`.
- `r1.room_id = km1.id = 7`.
- `p1.reservation_id = r1.id = 101`.
- `p1.user_id = u1.id = 1`.
- `p1.amount = r1.total_amount = 100000`.
- `p1.order_id = r1.midtrans_order_id = INV-101-SYNTHETIC`.
- `r1.status=confirmed` sesuai alur pembuatan reservasi; `payment_status=paid` dan `p1.status=paid` menggambarkan snapshot setelah pembayaran berhasil.
- `km2` dan `f2` adalah objek inventaris contoh; tidak berkaitan dengan `r1`.

## 8. Mengapa bukan semua class aplikasi?

Object Diagram memperlihatkan instance pada keadaan runtime, bukan setiap class dalam Class Diagram. Controller, service, middleware, Fortify action, dan layanan eksternal bukan data domain yang perlu diinstansiasikan untuk snapshot reservasi ini. `Login`, `Registrasi`, `Kelola_*`, `TipeKamar`, `TarifKamar`, `DetailReservasi`, dan `Notifikasi` juga tidak dibuat sebagai objek data karena tidak ada class model aktual yang sesuai dalam source. Pada versi PlantUML v2, fitur-fitur tersebut tetap ditampilkan sebagai kotak `«fitur»` terpisah yang merujuk controller/aksi project (misalnya `Admin\RoomController` dan `PaymentController`), bukan sebagai instance model domain.

## 9. Hubungan dengan Class Diagram

Semua delapan instance memakai lima jenis class aktual yang ada pada Class Diagram. Dengan dua instance `Room` dan dua instance `Facility`, snapshot juga menunjukkan dua pasangan kamar/fasilitas yang berbeda. Objek `Testimonial` melengkapi cakupan keenam model aplikasi, sedangkan hubungan tetap mengikuti schema dan relasi Eloquent yang sudah diverifikasi pada `docs/uml-analysis.md`.
