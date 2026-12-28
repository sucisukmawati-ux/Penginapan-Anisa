# Tampilan Lengkap per Peran — Tamu, Staf, Admin

Dokumen ini melengkapi `docs/ui/spesifikasi-ui.md`. Untuk inventaris lengkap seluruh 53 file view (termasuk layout/komponen/override Flux dan semua salinan teks), lihat `docs/ui/semua-tampilan-lengkap.md`. Fokusnya: **semua layar yang dilihat/diakses masing-masing peran** (Tamu, Staf, Admin) beserta navigasi, isi tiap layar, state, dan daftar frame Figma yang harus dibuat. Token warna/tipografi/komponen mengacu ke dokumen utama.

---

## 1. Matriks Akses & Navigasi

| Layar / Route | Tamu | Staf | Admin | File view |
|---|---|---|---|---|
| Beranda `/` | ✅ | ✅ | ✅ | `landing.blade.php` |
| Cari Kamar `/kamar` | ✅ | ✅ | ✅ | `rooms/index.blade.php` |
| Detail Kamar `/kamar/{slug}` | ✅ | ✅ | ✅ | `rooms/show.blade.php` |
| Login `/login`, Register `/register` | — (pra-login) | — | — | `pages/auth/login.blade.php`, `register.blade.php` |
| Lupa/Reset/Konfirmasi sandi, Verifikasi email, 2FA | — (pra-login) | — | — | `pages/auth/*` |
| Dashboard `/dashboard` | ⛔ diarahkan ke `/kamar` | ✅ | ✅ | `dashboard.blade.php` |
| Laporan Pendapatan `/admin/laporan-pendapatan` | ⛔ 403 | ✅ | ✅ | `admin/revenue-report.blade.php` |
| Kelola Reservasi `/admin/reservasi` | ⛔ 403 | ✅ | ✅ | `admin/reservations.blade.php` |
| Kelola Kamar `/admin/kamar*` | ⛔ 403 | ⛔ 403 | ✅ | `admin/rooms/index.blade.php`, `form.blade.php` |
| Kelola Fasilitas `/admin/fasilitas*` | ⛔ 403 | ⛔ 403 | ✅ | `admin/facilities/index.blade.php`, `form.blade.php` |
| Kelola Pengguna `/admin/pengguna*` | ⛔ 403 | ⛔ 403 | ✅ | `admin/users.blade.php`, `form.blade.php` |
| Riwayat Reservasi `/reservasi` | ✅ | ✅ | ✅ | `reservations/index.blade.php` |
| Detail Reservasi `/reservasi/{id}` | ✅ | ✅ | ✅ | `reservations/show.blade.php` |
| Pengaturan Profil `/settings/profile` | ✅ | ✅ | ✅ | `pages/settings/profile.blade.php` |
| Pengaturan Keamanan `/settings/security` | ✅ | ✅ | ✅ | `pages/settings/security.blade.php` |
| Pengaturan Tampilan `/settings/appearance` | ✅ | ✅ | ✅ | `pages/settings/appearance.blade.php` |
| 404 | ✅ | ✅ | ✅ | `errors/404.blade.php` |

**Menu sidebar per peran** (grup "MENU PENGINAPAN"):

- **Tamu**: Beranda · Cari Kamar · Reservasi Saya.
- **Staf**: Dashboard · Laporan Pendapatan · Reservasi.
- **Admin**: Dashboard · Laporan Pendapatan · Kelola Kamar · Kelola Fasilitas · Kelola Pengguna · Reservasi.
- Semua peran: footer sidebar = menu profil (avatar, nama, email, Settings, Log out).
- Jika belum login dan membuka halaman berlayout app (mis. 404): header publik sticky dengan logo, "Cari kamar", tombol outline "Masuk".

---

# BAGIAN A — PRA-LOGIN (Beranda, Katalog, Auth)

## A.1 Beranda / Landing — `/`
File: `landing.blade.php` (mandiri). Gaya hangat.

**Navbar mengambang** (`rounded-full bg-[#26332e]/65 backdrop-blur`, min-h 80px):
- Logo bulat 40px + "Penginapan Anisa" + "Istirahat dengan hangat".
- Menu tengah: Tentang · Kamar · Fasilitas · Testimoni (mobile: baris kedua, garis pemisah atas).
- Kanan: status login:
  - Tamu belum login: "Login".
  - Sudah login (semua peran): "Logout".
  - Tombol pill gelap "Booking" selalu ada → `/kamar`.

**Hero**: foto `hiro2.jpg` full-bleed, overlay gradient hijau gelap ke kiri, badge "Kamar kipas angin & AC", H1 serif 2 baris "Istirahat nyaman, booking lebih mudah.", paragraf, tombol kuning pill "Cari kamar ↓".

**Form cari kamar** (`#cari-kamar` menumpuk hero, kartu putih rounded-2xl shadow-2xl):
- Header: eyebrow "Mulai rencanakan istirahat Anda", judul "Cari kamar", pill "Penginapan Anisa".
- Field: Tipe kamar · Tanggal & waktu mulai · Durasi sewa · Jumlah malam (muncul jika "Menginap") · Jumlah tamu · Jumlah kamar · tombol hijau "⌕ Cari".
- Helper di bawah.

**Section Tentang** (`#tentang`): foto `kamar2.jpeg` + pill "Tempat untuk beristirahat"; kanan: eyebrow "Tentang Penginapan Anisa", H2 serif "Sederhana dalam gaya, istimewa dalam rasa.", paragraf, link "Kenali tempat kami", statistik 2 kolom (jumlah kamar tersedia, jumlah tipe kamar).

**Section CTA** (latar `#f1f4ef`): kiri eyebrow "Waktu untuk diri sendiri", H2 "Lepaskan lelah. Nikmati momen.", teks, tombol "Lihat pilihan kamar"; kanan foto `halaman2.jpg`.

**Section Kamar** (`#kamar`): header "Pilihan kamar" / H2 "Temukan ruang Anda." / link "Semua kamar"; grid 2 kartu tipe kamar (foto, pill "N kamar tersedia", judul serif, deskripsi, "Mulai Rp X / malam", tombol pill outline "Pilih kamar").

**Section Fitur** (`#fitur`, latar `#f1f4ef`): heading "Pilihan untuk setiap kebutuhan" / "Atur waktu istirahat sesuai rencana."; 3 kartu bernomor 01/02/03 (Durasi, Tipe kamar, Reservasi).

**Section Tarif** (`#booking`): header "Informasi booking" / "Tarif menginap."; 2 kartu tipe kamar ber-border atas hijau, daftar 3 jam / Setengah hari / Menginap; tombol "Cek ketersediaan kamar".

**Section Testimoni** (`#testimoni`, latar `#eef1eb`): kartu besar krem berisi header "Ulasan pengunjung" / "Pengalaman para tamu." + kartu rata-rata rating (angka serif besar, bintang, jumlah penilaian, pill "N ulasan tamu"); `<details>` "Tulis ulasan" (form: Nama, Rating bintang 1–5, Ulasan + counter 0/1000, tombol "Kirim ulasan →"; banner sukses hijau); header carousel "Cerita dari tamu" + tombol "Jeda otomatis"; kartu testimoni horizontal (avatar inisial, nama, tanggal, bintang, kutipan max 4 baris); empty state kartu dashed.

**Footer** (hijau gelap, 2 kolom desktop): kiri heading "Ada yang ingin ditanyakan?", paragraf, 3 kolom link (Jelajahi, Reservasi, Media sosial: Instagram, TikTok, WhatsApp); kanan kartu foto `fotodepan.jpg` + caption "Suasana Penginapan / Penginapan Anisa" + baris copyright & "ANISA".

**State**: hover link nav emas, reveal animasi scroll, carousel auto-scroll (bisa dijeda), form rating hover, `prefers-reduced-motion` mematikan animasi.

## A.2 Cari Kamar — `/kamar`
File: `rooms/index.blade.php`. Layout app (sidebar jika login; header publik jika belum).

- Hero hijau rounded-3xl: "← Beranda", eyebrow kuning "Penginapan Anisa", H1 "Temukan kamar yang pas", deskripsi; kanan kotak kaca "Pilihan sewa fleksibel / 3 jam · Setengah hari · Menginap".
- Kartu filter putih: Tipe kamar, Tanggal & waktu mulai, Durasi sewa, Jumlah malam (kondisional), Jumlah tamu, Jumlah kamar, tombol kuning "Cari kamar".
- Hasil: eyebrow "Pilihan tersedia", H2 "N kamar ditemukan", link "Hapus filter" bila filter aktif.
- Grid kartu kamar (2 → 3 → 4 kolom): foto 4:3 + badge status putih, nama, lantai, badge tipe (AC/Kipas), deskripsi line-clamp-2, harga durasi terpilih, tombol "Pilih kamar".
- **State**: hasil terisi; kosong karena filter/pencarian (pesan berbeda); kosong tanpa filter; filter aktif; loading tidak ada (server-rendered).

## A.3 Detail Kamar — `/kamar/{slug}`
File: `rooms/show.blade.php`. Container `max-w-6xl`.

- Link "← Kembali ke daftar kamar".
- Kiri: foto `h-44 sm:h-52 lg:h-60` + overlay + badge tipe ("Kamar ber-AC"/"Kamar kipas angin"); kartu info: eyebrow "Penginapan Anisa · Lantai X", H1 serif nama kamar, badge status "Tersedia"; kotak deskripsi; sub-kartu **Tarif kamar** (3 baris) dan **Jadwal kamar yang sudah dipesan** (daftar slot tanggal+jam, atau teks kosong).
- Kanan (sticky): kartu "Reservasi" (eyebrow coklat, H2 serif "Pesan kamar ini"): Nama tamu, Nomor telepon, Durasi sewa, Tanggal dan waktu mulai (helper check-in 14.00), Jumlah malam (jika overnight, helper check-out 12.00), Catatan opsional, tombol pill gelap "Lanjutkan Reservasi".
- **State**: error validasi per field (teks rose); field malam muncul/tersembunyi; nilai awal nama/telepon dari akun; jadwal terisi/kosong; kamar berstatus tidak tersedia (badge).

## A.4 Login — `/login`
File: `pages/auth/login.blade.php`, layout `layouts/auth/login`.

Split screen: kiri panel hijau gelap berisi logo, foto depan penginapan, quote serif, 2 pill fitur, copyright; kanan panel putih berisi:
- Eyebrow emas "Selamat datang kembali", H1 serif "Masuk ke akun Anda", deskripsi.
- Status sesi hijau (jika ada).
- Tombol outline Google "Masuk dengan Google".
- Tombol passkey (jika browser mendukung) + divider "Atau masuk dengan email".
- Form: Alamat email, Kata sandi (+ link "Lupa kata sandi?"), checkbox "Ingat saya", tombol kuning gradient "Masuk".
- Footer "Belum punya akun? Daftar sebagai tamu".
- **State**: error email/password (border merah + pesan), email terisi old input, loading tidak ada.

## A.5 Register — `/register`
File: `pages/auth/register.blade.php`, layout sama.

- Eyebrow "Mulai menginap", H1 "Daftar akun tamu", deskripsi.
- Form: Nama lengkap, Alamat email, Nomor WhatsApp (opsional), Kata sandi (min 8, placeholder "Minimal 8 karakter", viewable), Ulangi kata sandi, tombol kuning "Daftar".
- Footer "Sudah punya akun? Masuk".
- Akun baru otomatis role **Tamu**.

## A.6 Halaman Auth Lain (layout simple Flux, bahasa Inggris)
Latar putih + blob kuning, kartu rounded-3xl max-w-md, logo + nama app.

| Halaman | Isi |
|---|---|
| Lupa Kata Sandi `/forgot-password` | Judul "Forgot password", deskripsi, input Email address, tombol primary "Email password reset link", link "Or, return to log in". |
| Reset Kata Sandi `/reset-password/{token}` | Judul "Reset password", input Email, Password (viewable), Confirm password (viewable), tombol "Reset password". |
| Konfirmasi Kata Sandi `/confirm-password` | Judul "Confirm password", tombol passkey "Confirm with passkey" + divider "Or confirm with password", input Password (viewable), tombol "Confirm". |
| Verifikasi Email `/verify-email` | Teks "Please verify your email address...", pesan sukses hijau (opsional), tombol primary "Resend verification email", tombol ghost "Log out". |
| Tantangan 2FA `/two-factor-challenge` | Dua mode: OTP 6 kotak ("Authentication code") ↔ input Recovery code; tombol "Continue"; toggle link "login using a recovery code" / "login using an authentication code". |

---

# BAGIAN B — TAMU

## B.0 Ringkasan Peran Tamu
- Role: `guest`. Akses: semua halaman publik + `/reservasi*` + `/settings/*` (profil, keamanan, tampilan). Membuka `/dashboard` → diarahkan ke `/kamar`; route admin → 403.
- Sidebar: **Beranda**, **Cari Kamar**, **Reservasi Saya**; bawah: menu pengguna (Settings, Log out).
- Mobile: header dengan hamburger + dropdown profil/inisial.
- Header publik (jika belum login) → setelah login berubah jadi sidebar.

## B.1 Beranda (sudah login)
Sama seperti A.1, dengan perbedaan: navbar kanan menampilkan **Logout** (bukan Login); tombol "Booking" tetap mengarah ke `/kamar`. Setelah login, halaman lain memakai sidebar; landing tetap tanpa sidebar.

## B.2 Cari Kamar — tampilan dengan sidebar
Sama seperti A.2, tetapi dibungkus layout app (sidebar kiri 15rem). Item "Cari Kamar" aktif. Form & grid sama. Mobile: header hamburger.

## B.3 Detail Kamar — tampilan dengan sidebar
Sama seperti A.3 + sidebar item "Cari Kamar" aktif. Form reservasi mengirim ke `POST /reservasi` dan menyimpan reservasi milik tamu.

## B.4 Riwayat Reservasi — `/reservasi`
File: `reservations/index.blade.php`.

- Header: eyebrow amber "Reservasi", H1 "Riwayat Reservasi", tombol kanan pill outline "Cari kamar".
- Daftar kartu (`rounded-[1.5rem]`): tiap kartu berisi nama kamar (bold), baris jadwal `mulai - selesai · durasi` (3 jam / Setengah hari / N malam), badge status pill abu (`bg-slate-100 text-slate-700 uppercase tracking-wide`) berisi teks status apa adanya, tombol pill gelap "Detail".
- **State**: daftar terisi (semua status: pending/confirmed/checked_in/checked_out/cancelled — badge tetap abu); kosong = kartu dashed "Belum ada reservasi yang dibuat."

## B.5 Detail Reservasi — `/reservasi/{id}`
File: `reservations/show.blade.php`.

- Kartu utama `rounded-[2rem] p-6`: eyebrow amber "Reservasi", H1 nama kamar, badge status abu di kanan.
- Alert error rose (jika `session('error')`, mis. gagal bayar).
- 4 tile `bg-slate-50 rounded-2xl p-4`: **Check-in**, **Check-out**, **Durasi**, **Total** (Rp).
- Grid 2 kartu `bg-slate-50 border rounded-2xl p-5`: **Detail pembayaran** (Status pembayaran, Order ID, Metode bila ada) dan **Catatan** (atau "Tidak ada catatan tambahan dari tamu.").
- Aksi:
  - Jika `payment_status !== paid` dan status bukan `cancelled`: tombol amber pill "Bayar sekarang" (jika pending) atau "Coba bayar lagi" (jika gagal/expired) + helper "Pembayaran aman diproses melalui Midtrans." → `POST /reservasi/{id}/checkout`.
  - Jika status bukan `cancelled`: tombol pill soft rose "Batalkan reservasi" → `POST /reservasi/{id}/cancel`.
- **State**: menunggu pembayaran (tombol amber tampil), lunas (tombol bayar hilang, batal masih tampil), dibatalkan (kedua tombol hilang), error pembayaran (alert rose), catatan kosong/terisi.

## B.6 Pengaturan (khusus Tamu via menu profil)
- **Profil** `/settings/profile`: heading "Settings" + subheading; nav kiri Profile/Security/Appearance; form Nama & Email + tombol "Save"; peringatan email belum terverifikasi + link kirim ulang; bagian "Delete account" + modal konfirmasi (input Password, Cancel, Delete account). Toast sukses setelah simpan.
- **Keamanan** `/settings/security`: ubah password (Current/New/Confirm, semua viewable, tombol Save); Two-factor authentication (Enable 2FA → modal QR + kode manual → verifikasi OTP 6 digit → sukses; jika aktif: Disable 2FA + kartu recovery codes dengan View/Hide/Regenerate); Passkeys (daftar passkey + badge authenticator + waktu; tombol hapus → modal konfirmasi; empty state; tombol "Add passkey" → input nama → Register).
- **Tampilan** `/settings/appearance`: segmented Light / Dark / System.
- Semua teks bawaan Flux berbahasa Inggris.

## B.7 Halaman lain yang bisa dilihat Tamu
- Landing, Cari Kamar, Detail Kamar, 404 kustom ("404 / Kamar tidak ditemukan" + tombol "Lihat daftar kamar" & "Kembali ke beranda").

## B.8 Alur (Flow) Tamu
1. Beranda → form cari kamar → `/kamar` (hasil terfilter).
2. Pilih kamar → Detail Kamar → isi form reservasi → `POST /reservasi` → Detail Reservasi.
3. Di Detail Reservasi: klik "Bayar sekarang"/"Coba bayar lagi" → halaman pembayaran Midtrans → kembali; status berubah; atau "Batalkan reservasi".
4. Lihat "Reservasi Saya" untuk riwayat.
5. Tulis ulasan di section testimoni beranda (publik, tidak harus login).
6. Kelola akun di Pengaturan (opsional).
7. Register (email + Google) → verifikasi email → login; lupa sandi → reset; 2FA bila diaktifkan.

## B.9 Frame Figma — Tamu
`Tamu/01 Beranda (login) · Desktop/Mobile`; `Tamu/02 Cari Kamar · Desktop/Mobile` (hasil, kosong, filter aktif); `Tamu/03 Detail Kamar · Desktop/Mobile` (normal, error validasi, jadwal kosong, overnight); `Tamu/04 Riwayat Reservasi` (terisi, kosong); `Tamu/05 Detail Reservasi` (pending, lunas, dibatalkan, error); `Tamu/06 Pengaturan Profil`; `Tamu/07 Pengaturan Keamanan` (2FA off/on, passkeys kosong/terisi, modal hapus); `Tamu/08 Pengaturan Tampilan`; `Tamu/09 404`.

---

# BAGIAN C — STAF

## C.0 Ringkasan Peran Staf
- Role: `staff`. Akses: Dashboard, Laporan Pendapatan, Kelola Reservasi, halaman tamu & settings. Tidak bisa Kelola Kamar/Fasilitas/Pengguna (menu tidak muncul; akses langsung 403).
- Sidebar: **Dashboard**, **Laporan Pendapatan**, **Reservasi**; bawah menu profil (Settings, Log out).
- Badge di Dashboard: "Panel Staff".

## C.1 Dashboard — `/dashboard`
File: `dashboard.blade.php`. Layout sidebar, konten `max-w-7xl`.

- **Header gradient hijau gelap** rounded-3xl:
  - Badge "Panel Staff" (dot emerald) + pill tanggal hari ini (ikon kalender).
  - H1 "Dashboard", sapaan "Selamat datang kembali, {nama}. Berikut ringkasan operasional penginapan hari ini."
  - Kanan: tombol kaca "Laporan pendapatan" (ikon chart) → laporan; tombol putih "Kelola reservasi →"; teks kecil "Tingkat keterisian kamar X%".
- **4 kartu statistik**: Pembayaran lunas bulan ini (nominal + "N reservasi telah dibayar", gradient emerald, ikon kartu), Kamar tersedia (x dari y terdaftar, ikon sky), Check-in hari ini (ikon violet), Reservasi menunggu (ikon amber).
- **Grid kiri (1.55fr)** — kartu tabel **Reservasi terbaru** ("Lima reservasi yang terakhir dibuat" + tombol pill "Lihat semua →"): kolom Tamu (avatar inisial + nama), Kamar (dot + nama), Jadwal (Masuk/Keluar), Status (badge pill ber-dot: Menunggu amber, Dikonfirmasi sky, Check-in emerald, Selesai slate, Dibatalkan rose). Empty state ikon kalender "Belum ada reservasi".
- **Grid kanan (0.85fr)**:
  - Kartu **Ketersediaan kamar** ("Berdasarkan jenis kamar & lantai"): baris Kamar Kipas Angin (amber) & Kamar AC (sky) dengan ikon dalam kotak tone, "x / y tersedia", progress bar; sub-bagian **Per lantai** (nama lantai, "x AC · y kipas", "avail/total tersedia").
  - Kartu gradient gelap: "Reservasi dibuat bulan ini", angka besar, ikon kalender.
- **State**: data kosong (tabel empty, progress 0%), hover kartu stat naik, nilai nol.

## C.2 Laporan Pendapatan — `/admin/laporan-pendapatan`
File: `admin/revenue-report.blade.php`.

- Header: badge amber "Keuangan", H1 "Laporan Pendapatan", subjudul "Rekap pembayaran lunas berdasarkan periode dan pengelompokan."; tombol kanan emerald outline "Unduh CSV" (ikon download).
- Alert error rose (jika validasi filter gagal).
- Form filter kartu: Dari tanggal, Sampai tanggal, Kelompokkan (Per hari / Per bulan), tombol "Tampilkan" gelap + "Reset" outline, helper "CSV dapat dibuka langsung menggunakan Microsoft Excel."
- Ringkasan: kartu emerald lebar "Total pendapatan pada periode ini" + nominal besar + rentang tanggal; kartu putih "Pembayaran lunas" + jumlah transaksi.
- Tabel **Rincian pendapatan**: sub "Dikelompokkan per hari/bulan"; kolom Periode (kode + label tanggal/bulan), Pembayaran lunas (jumlah), Pendapatan (rata kanan, tabular-nums).
- **State**: data terisi; kosong "Belum ada pembayaran lunas pada periode ini."; error filter; rentang tanggal default.

## C.3 Kelola Reservasi — `/admin/reservasi`
File: `admin/reservations.blade.php`.

- Header: badge amber "Operasional", H1 "Kelola Reservasi", subjudul, pill kanan "N reservasi".
- Alert sukses emerald (setelah ubah status).
- **Desktop (`xl` ke atas)**: kartu tabel dengan kolom Tamu & kamar, Jadwal (Masuk/Keluar), Total (rata kanan), Status (badge tone), Pembayaran (badge tone), Ubah status (select 5 opsi + tombol "Simpan" gelap kecil).
  - Status: Menunggu amber, Dikonfirmasi sky, Check-in emerald, Selesai slate, Dibatalkan rose.
  - Pembayaran: Menunggu amber, Lunas emerald, Dibatalkan slate, Dikembalikan violet, Gagal rose, Kedaluwarsa slate.
- **Mobile/tablet (`< xl`)**: kartu per reservasi: nama tamu + kamar, total di kanan, blok Jadwal, Status, Pembayaran, form select + "Simpan".
- Empty state "Belum ada reservasi."; pagination.

## C.4 Halaman Publik/Tamu untuk Staf
Staf juga bisa membuka Beranda, Cari Kamar, Detail Kamar, Riwayat/Detail Reservasi (sebagai user login), Pengaturan, 404 — tampilan sama seperti Bagian A/B, dengan sidebar menu Staf.

## C.5 Alur (Flow) Staf
1. Login → diarahkan ke Dashboard (karena staf).
2. Pantau ringkasan → klik "Kelola reservasi" atau menu "Reservasi".
3. Di tabel reservasi: ubah status (pending → confirmed → checked_in → checked_out, atau cancelled) lalu Simpan.
4. Menu "Laporan Pendapatan": pilih rentang tanggal + pengelompokan → Tampilkan → unduh CSV.
5. Menu profil → Settings (profil/keamanan/tampilan), Log out.

## C.6 Frame Figma — Staf
`Staf/01 Dashboard (Panel Staff) · Desktop/Mobile`; `Staf/02 Laporan Pendapatan` (terisi, kosong, error); `Staf/03 Kelola Reservasi` (tabel desktop, kartu mobile, empty); `Staf/04 Pengaturan Profil/Keamanan/Tampilan` (sama dengan Tamu); `Staf/05 Beranda & Katalog (sidebar Staf)`.

---

# BAGIAN D — ADMIN

## D.0 Ringkasan Peran Admin
- Role: `admin`. Akses: semua yang dimiliki Staf + **Kelola Kamar**, **Kelola Fasilitas**, **Kelola Pengguna**. Admin juga lolos middleware staf.
- Sidebar: **Dashboard**, **Laporan Pendapatan**, **Kelola Kamar**, **Kelola Fasilitas**, **Kelola Pengguna**, **Reservasi**; bawah menu profil (Settings, Log out).
- Badge Dashboard: "Panel Admin".

## D.1 Dashboard — `/dashboard`
Sama seperti C.1, dengan badge/sapaan "Panel Admin". (Sapaan dinamis: `Panel {{ isAdmin ? 'Admin' : 'Staff' }}`.)

## D.2 Laporan Pendapatan — `/admin/laporan-pendapatan`
Sama seperti C.2.

## D.3 Kelola Reservasi — `/admin/reservasi`
Sama seperti C.3.

## D.4 Kelola Kamar — `/admin/kamar`
File: `admin/rooms/index.blade.php`.

- Header: badge amber "Admin", H1 "Kelola Kamar", subjudul, tombol kanan gelap "+ Tambah kamar".
- Alert sukses emerald; error `room` rose.
- **4 kartu statistik sekaligus filter** (`grid-cols-2 lg:grid-cols-4`): Total kamar (ikon gelap), Tersedia (emerald), Tidak tersedia (slate), Perawatan (amber); kartu aktif punya border `#31584a` + ring; klik kartu = filter status.
- **Filter bar** kartu: search nama/slug (ikon kaca), select Tipe (AC/Kipas angin, auto-submit), Status, Unggulan (Unggulan/Reguler), Urutkan (Terbaru, Nama A-Z, Tarif terendah, Tarif tertinggi, Reservasi terbanyak), tombol "Terapkan" gelap + "Reset" (jika filter aktif).
- **Tabel desktop (`lg+`)**, kartu `rounded-xl`:
  - Kolom: **Kamar** (30%) — thumbnail 44px atau placeholder ikon, nama + badge "Unggulan" (amber), `/slug`, daftar fasilitas max 3 + "+n"; **Tipe** (12%) — badge AC (sky) / Kipas angin (slate) + nama lantai; **Tarif / malam** (15%) — harga bold + "Tarif menginap"; **Kapasitas** — "N tamu"; **Status** (15%) — select pill berwarna yang auto-submit (Tersedia emerald, Tidak tersedia slate, Perawatan amber); **Reservasi** (8%) — angka dalam pill `bg-slate-100`; **Aksi** — Edit (outline sky), Hapus (outline rose; disabled abu + tooltip jika sudah punya reservasi).
  - Baris hover `slate-50/70`.
  - Empty state: filter aktif → "Tidak ada kamar yang cocok." + "Reset filter"; tanpa data → "Belum ada kamar." + tombol "Tambah kamar".
- **Kartu mobile (`< lg`)**: thumbnail 64px, nama + slug, harga kanan, badge tipe/lantai/unggulan + "N tamu · N reservasi", select status pill + Edit/Hapus.
- Pagination di bawah.

## D.5 Form Kamar — `/admin/kamar/create` & `/kamar/{id}/edit`
File: `admin/rooms/form.blade.php`. Container `max-w-4xl`.

- Header: eyebrow amber "Kelola Kamar", H1 "Tambah Kamar"/"Edit Kamar", subjudul, tombol kanan "← Kembali".
- Kartu form grid `lg:grid-cols-[1fr_300px]`:
  - **Kiri**:
    - Section **Informasi dasar** (ikon grid gelap): Nama kamar (full), Slug URL (auto dari nama, bisa diedit), Kapasitas tamu, Lantai (select), Deskripsi (textarea full).
    - Section **Tipe, tarif & status** (ikon $ amber): Fasilitas kamar (Kipas angin/AC), Status (Tersedia/Tidak tersedia/Perawatan), kotak **Tarif menginap** (3 baris nominal 3 jam / Setengah hari / Menginap; berubah otomatis saat tipe diganti), helper.
  - **Kanan (bg-slate-50)**:
    - **Foto kamar**: dropzone dashed, klik memilih file; preview foto `h-32`; placeholder "Klik untuk memilih foto kamar." / link "Klik untuk mengganti foto."; helper "JPG, PNG, atau WEBP, maksimal 5 MB."
    - Checkbox kartu "Kamar unggulan" + deskripsi.
    - Tombol full-width "Simpan kamar"/"Simpan perubahan" gelap + "Batal" outline.
- **State**: error validasi per field; foto kosong vs terisi; preview upload langsung; mode tambah vs edit; tarif berubah saat tipe berubah.

## D.6 Kelola Fasilitas — `/admin/fasilitas`
File: `admin/facilities/index.blade.php`.

- Header: badge amber "Admin", H1 "Kelola Fasilitas", subjudul, tombol "+ Tambah fasilitas".
- Alert sukses emerald.
- **3 kartu statistik** (`sm:grid-cols-3`): Total fasilitas (ikon gelap), Dipakai kamar (emerald), Belum dipakai (amber).
- **Tabel fasilitas** kartu: kolom Fasilitas (ikon bintang dalam kotak emerald + nama + "Ikon: x"), Deskripsi (`line-clamp-2` atau "-"), Digunakan kamar (badge ber-dot "N kamar": emerald jika >0, slate jika 0), Aksi (Edit sky, Hapus rose).
- **State**: empty state di dalam tabel "Belum ada fasilitas." + tombol "Tambah fasilitas"; pagination.

## D.7 Form Fasilitas — `/admin/fasilitas/create` & `/fasilitas/{id}/edit`
File: `admin/facilities/form.blade.php`. Container `max-w-2xl`.

- Header: badge "Kelola Fasilitas", H1 "Tambah/Edit Fasilitas", subjudul, tombol "← Kembali".
- Kartu form: Nama fasilitas, Nama ikon (opsional, placeholder "Contoh: wind, fan, wifi"), Deskripsi (opsional, textarea); footer bar kanan "Batal" + "Simpan fasilitas".
- **State**: error per field; mode tambah/edit.

## D.8 Kelola Pengguna — `/admin/pengguna`
File: `admin/users.blade.php`.

- Header: badge amber "Admin", H1 "Kelola Pengguna", subjudul, tombol kanan "+ Tambah pengguna".
- Alert sukses emerald; error `user` rose.
- **4 kartu statistik**: Total pengguna (ikon gelap), Tamu (emerald), Staf (sky), Admin (amber) — label + angka + hint.
- **Filter bar** kartu: search (ikon kaca, placeholder "Cari nama, email, atau nomor WhatsApp..."), select Role (Semua role/Tamu/Staf/Admin, auto-submit), tombol "Cari" + "Reset" (jika filter aktif).
- **Tabel pengguna** kartu: kolom Pengguna (avatar inisial gradient emerald + nama + email), WhatsApp (nomor atau "Belum diisi" abu), Role (badge ber-dot: Admin amber, Staf sky, Tamu emerald), Terdaftar (tanggal + "Email terverifikasi" emerald atau "Belum terverifikasi" amber), Reservasi (angka pill), Aksi (Edit sky; Hapus rose atau disabled abu dengan tooltip: akun sendiri / punya riwayat reservasi).
- **State**: kosong dengan filter ("Tidak ada pengguna yang cocok.") vs tanpa data ("Belum ada pengguna."); pagination.

## D.9 Form Pengguna — `/admin/pengguna/create` & `/pengguna/{id}/edit`
File: `admin/users/form.blade.php`. Container `max-w-3xl`.

- Header: badge "Kelola Pengguna", H1 "Tambah/Edit Pengguna", subjudul, tombol "← Kembali".
- Kartu form:
  - Section **Informasi akun**: Nama lengkap (full), Alamat email, Nomor WhatsApp (opsional), Role (select Admin/Staf/Tamu, full) + helper "Tamu hasil registrasi otomatis memiliki role Tamu."
  - Divider.
  - Section **Kata sandi**: Password (label "Password baru (opsional)" saat edit) & Konfirmasi password; helper saat edit "Biarkan kosong jika tidak ingin mengganti password."
  - Footer bar: "Batal" outline + "Simpan pengguna" gelap.
- **State**: error per field; mode tambah vs edit.

## D.10 Halaman Publik/Tamu untuk Admin
Admin juga bisa membuka Beranda, Cari Kamar, Detail Kamar, Riwayat/Detail Reservasi, Pengaturan, 404 — tampilan sama, dengan sidebar menu Admin.

## D.11 Alur (Flow) Admin
1. Login → Dashboard (Panel Admin) → pantau ringkasan.
2. Kelola Reservasi: ubah status reservasi.
3. Kelola Kamar: tambah/edit kamar, upload foto, ubah status via select pill, atur unggulan, hapus (jika tanpa reservasi).
4. Kelola Fasilitas: tambah/edit/hapus fasilitas.
5. Kelola Pengguna: cari/filter, tambah/edit pengguna & role, reset password, hapus akun yang memenuhi syarat.
6. Laporan Pendapatan: filter & unduh CSV.
7. Pengaturan akun & logout.

## D.12 Frame Figma — Admin
`Admin/01 Dashboard (Panel Admin)`; `Admin/02 Laporan Pendapatan`; `Admin/03 Kelola Reservasi` (desktop+mobile); `Admin/04 Kelola Kamar` (desktop+mobile, empty filter, empty data, stat aktif); `Admin/05 Form Kamar` (tambah, edit, error, preview foto); `Admin/06 Kelola Fasilitas` (terisi, kosong); `Admin/07 Form Fasilitas`; `Admin/08 Kelola Pengguna` (terisi, kosong, filter); `Admin/09 Form Pengguna` (tambah, edit, error); `Admin/10 Pengaturan` (profil, keamanan, tampilan); `Admin/11 Halaman Publik (sidebar Admin)`.

---

## 2. Perbedaan Visual Antarperan (Ringkas)

| Elemen | Tamu | Staf | Admin |
|---|---|---|---|
| Item sidebar | Beranda, Cari Kamar, Reservasi Saya | Dashboard, Laporan Pendapatan, Reservasi | Dashboard, Laporan Pendapatan, Kelola Kamar, Kelola Fasilitas, Kelola Pengguna, Reservasi |
| Badge dashboard | — | "Panel Staff" | "Panel Admin" |
| Landing navbar kanan | Logout + Booking | Logout + Booking | Logout + Booking |
| Halaman admin | 403 | Laporan & Reservasi | Semua |
| Tombol "Tambah …" | — | — | Kamar, Fasilitas, Pengguna |
| Menu profil | Settings, Log out | Settings, Log out | Settings, Log out |

## 3. Checklist Lengkap Frame per Peran

**Shared/Pra-login (11 layar):** Beranda (belum login), Cari Kamar (publik), Detail Kamar (publik), Login, Register, Lupa Sandi, Reset Sandi, Konfirmasi Sandi, Verifikasi Email, Tantangan 2FA, 404.

**Tamu (9 layar):** Beranda (login), Cari Kamar, Detail Kamar, Riwayat Reservasi, Detail Reservasi (4 state), Pengaturan Profil, Pengaturan Keamanan (2FA, recovery codes, passkeys + 2 modal), Pengaturan Tampilan, 404.

**Staf (5 layar):** Dashboard (Panel Staff), Laporan Pendapatan, Kelola Reservasi (tabel + kartu), Pengaturan (3 tab), Halaman publik/tamu dengan sidebar Staf.

**Admin (11 layar):** Dashboard (Panel Admin), Laporan Pendapatan, Kelola Reservasi, Kelola Kamar (list), Form Kamar, Kelola Fasilitas (list), Form Fasilitas, Kelola Pengguna (list), Form Pengguna, Pengaturan (3 tab) + modal, Halaman publik/tamu dengan sidebar Admin.

**Komponen bersama:** Sidebar (3 varian menu), Header mobile + dropdown profil, Stat card (4 tone), Badge status (6 status reservasi + 6 status pembayaran + 3 status kamar + 3 role + tipe kamar/fasilitas), Tabel admin (desktop) + kartu mobile, Empty state, Alert sukses/error, Form field + error, Modal (hapus akun, setup 2FA, hapus passkey), Toast, Progress bar.
