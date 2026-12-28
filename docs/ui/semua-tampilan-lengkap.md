# Semua Tampilan Lengkap — Penginapan Anisa (53 File View)

Dokumen master paling lengkap. Mencakup **seluruh 53 file Blade** di `resources/views` (tidak ada yang dilewati), semua layar Tamu/Staf/Admin, salinan teks (copy), state, komponen, modal, pesan flash, data default, dan checklist frame Figma.

Dokumen pendukung:
- `docs/ui/spesifikasi-ui.md` — design tokens & ringkasan halaman.
- `docs/ui/tampilan-lengkap-per-role.md` — pembagian per peran.

---

## 1. Inventaris Lengkap 53 File View

| # | File | Jenis | Isi / fungsi | Dipakai? |
|---|---|---|---|---|
| 1 | `landing.blade.php` | Halaman | Beranda publik: navbar, hero, form cari, tentang, CTA, pilihan kamar, fitur, tarif, testimoni + form ulasan, carousel, footer, scroll-reveal JS | ✅ `/` |
| 2 | `rooms/index.blade.php` | Halaman | Katalog kamar: hero hijau, filter, hasil grid, empty state | ✅ `/kamar` |
| 3 | `rooms/show.blade.php` | Halaman | Detail kamar: foto, info, tarif, jadwal terpesan, form reservasi + JS durasi | ✅ `/kamar/{slug}` |
| 4 | `reservations/index.blade.php` | Halaman | Riwayat reservasi tamu | ✅ `/reservasi` |
| 5 | `reservations/show.blade.php` | Halaman | Detail reservasi tamu + pembayaran & batal | ✅ `/reservasi/{id}` |
| 6 | `dashboard.blade.php` | Halaman | Dashboard staf/admin: header gradient, 4 stat, tabel terbaru, ketersediaan, per lantai, kartu bulanan | ✅ `/dashboard`, `/admin/dashboard` |
| 7 | `admin/reservations.blade.php` | Halaman | Kelola reservasi (tabel desktop + kartu mobile + ubah status) | ✅ `/admin/reservasi` |
| 8 | `admin/revenue-report.blade.php` | Halaman | Laporan pendapatan: filter, ringkasan, tabel, CSV | ✅ `/admin/laporan-pendapatan` |
| 9 | `admin/users.blade.php` | Halaman | Daftar pengguna: stat, filter, tabel, aksi | ✅ `/admin/pengguna` |
| 10 | `admin/users/form.blade.php` | Halaman | Form tambah/edit pengguna | ✅ `/admin/pengguna/create`, `/…/{id}/edit` |
| 11 | `admin/rooms/index.blade.php` | Halaman | Daftar kamar: stat filter, filter bar, tabel desktop, kartu mobile | ✅ `/admin/kamar` |
| 12 | `admin/rooms/form.blade.php` | Halaman | Form tambah/edit kamar + upload preview, slug otomatis, tarif dinamis | ✅ `/admin/kamar/create`, `/…/{id}/edit` |
| 13 | `admin/facilities/index.blade.php` | Halaman | Daftar fasilitas: stat, tabel, aksi | ✅ `/admin/fasilitas` |
| 14 | `admin/facilities/form.blade.php` | Halaman | Form tambah/edit fasilitas | ✅ `/admin/fasilitas/create`, `/…/{id}/edit` |
| 15 | `pages/auth/login.blade.php` | Halaman | Login kustom | ✅ `/login` |
| 16 | `pages/auth/register.blade.php` | Halaman | Register kustom | ✅ `/register` |
| 17 | `pages/auth/forgot-password.blade.php` | Halaman | Lupa kata sandi (Flux EN) | ✅ `/forgot-password` |
| 18 | `pages/auth/reset-password.blade.php` | Halaman | Reset kata sandi (Flux EN) | ✅ `/reset-password/{token}` |
| 19 | `pages/auth/confirm-password.blade.php` | Halaman | Konfirmasi sandi + passkey (Flux EN) | ✅ `/confirm-password` |
| 20 | `pages/auth/verify-email.blade.php` | Halaman | Verifikasi email (Flux EN) | ✅ `/verify-email` |
| 21 | `pages/auth/two-factor-challenge.blade.php` | Halaman | Tantangan 2FA OTP/recovery (Flux EN) | ✅ `/two-factor-challenge` |
| 22 | `pages/settings/profile.blade.php` | Halaman Livewire | Pengaturan profil + delete account | ✅ `/settings/profile` |
| 23 | `pages/settings/security.blade.php` | Halaman Livewire | Ubah sandi, 2FA, passkeys, modal hapus passkey | ✅ `/settings/security` |
| 24 | `pages/settings/appearance.blade.php` | Halaman Livewire | Pilihan tema Light/Dark/System | ✅ `/settings/appearance` |
| 25 | `errors/404.blade.php` | Halaman | 404 "Kamar tidak ditemukan" | ✅ error 404 |
| 26 | `layouts/app.blade.php` | Layout | Bungkus `app.sidebar` + `flux:main` | ✅ |
| 27 | `layouts/app/sidebar.blade.php` | Layout | Layout utama app: sidebar desktop, header mobile, header publik untuk guest, toast | ✅ |
| 28 | `layouts/app/header.blade.php` | Layout | Layout header atas starter kit (tidak dipakai halaman) | ❌ |
| 29 | `layouts/auth.blade.php` | Layout | Alias `auth.simple` | ✅ |
| 30 | `layouts/auth/login.blade.php` | Layout | Layout login/register split hangat | ✅ |
| 31 | `layouts/auth/simple.blade.php` | Layout | Layout auth sederhana kartu krem | ✅ (auth lain) |
| 32 | `layouts/auth/card.blade.php` | Layout | Layout kartu starter kit (gelap/light) | ❌ |
| 33 | `layouts/auth/split.blade.php` | Layout | Layout split starter kit + quote Laravel | ❌ |
| 34 | `components/app-logo.blade.php` | Komponen | Logo + nama app untuk brand/sidebar | ✅ sidebar |
| 35 | `components/app-logo-icon.blade.php` | Komponen | Ikon rumah/gedung SVG 24px stroke 1.5 (pengganti logo Flux) | ✅ (layout tidak terpakai) |
| 36 | `components/auth-header.blade.php` | Komponen | Judul + subjudul terpusat untuk auth | ✅ auth Flux |
| 37 | `components/auth-session-status.blade.php` | Komponen | Teks status hijau | ✅ login/register/auth |
| 38 | `components/desktop-user-menu.blade.php` | Komponen | Dropdown profil sidebar (Settings, Log out) | ✅ sidebar |
| 39 | `components/passkey-verify.blade.php` | Komponen | Tombol verifikasi passkey WebAuthn | ✅ login/confirm-password |
| 40 | `components/passkey-registration.blade.php` | Komponen | Form registrasi passkey | ✅ security |
| 41 | `components/placeholder-pattern.blade.php` | Komponen | SVG pola garis diagonal 8x8 (dekoratif, tidak dipakai) | ❌ |
| 42 | `flux/icon/book-open-text.blade.php` | Override Flux | Ikon Lucide book-open-text | ✅ navbar starter (tidak tampil) |
| 43 | `flux/icon/chevrons-up-down.blade.php` | Override Flux | Ikon Lucide chevrons-up-down | ✅ (komponen Flux) |
| 44 | `flux/icon/folder-git-2.blade.php` | Override Flux | Ikon Lucide folder-git-2 | ✅ navbar starter |
| 45 | `flux/icon/layout-grid.blade.php` | Override Flux | Ikon Lucide layout-grid | ✅ navbar starter |
| 46 | `flux/navlist/group.blade.php` | Override Flux | Grup navlist Flux (heading biasa / expandable) | ✅ settings nav |
| 47 | `partials/head.blade.php` | Partial | Meta, title, favicon, fonts, Vite CSS/JS, Flux appearance | ✅ |
| 48 | `partials/settings-heading.blade.php` | Partial | Heading "Settings" + subheading + separator | ✅ settings |
| 49 | `pages/settings/layout.blade.php` | Partial/Layout | Layout 2 kolom nav Settings | ✅ |
| 50 | `pages/settings/delete-user-form.blade.php` | Komponen Livewire | Tombol danger + pemicu modal hapus akun | ✅ profile |
| 51 | `pages/settings/delete-user-modal.blade.php` | Modal | Modal konfirmasi hapus akun | ✅ profile |
| 52 | `pages/settings/two-factor-setup-modal.blade.php` | Modal | Modal setup 2FA (QR, key manual, OTP) | ✅ security |
| 53 | `pages/settings/two-factor/recovery-codes.blade.php` | Komponen Livewire | Kartu kode pemulihan 2FA | ✅ security |

---

## 2. Route, Akses Peran, dan Pesan Flash

| Route | Method | Middleware | Peran | Catatan |
|---|---|---|---|---|
| `/` | GET | — | publik | `home` |
| `/auth/google`, `/auth/google/callback` | GET | — | publik | OAuth Google |
| `/testimoni` | POST | throttle 5/menit | publik | kirim ulasan |
| `/midtrans/notifications` | POST | — | webhook | callback Midtrans |
| `/kamar` | GET | — | publik | katalog |
| `/kamar/{room:slug}` | GET | — | publik | detail |
| `/login`, `/register`, `/forgot-password`, dst. | — | guest | publik | Fortify/Passkeys |
| `/dashboard`, `/admin/dashboard` | GET | auth, verified | staf/admin | tamu → redirect `/kamar` |
| `/admin/laporan-pendapatan` (+ `/unduh`) | GET | auth, verified, role:staff | staf/admin | CSV export |
| `/admin/reservasi` | GET | auth, verified, role:staff | staf/admin | daftar |
| `/admin/reservasi/{reservation}/status` | PATCH | role:staff | staf/admin | ubah status |
| `/reservasi` | GET | auth, verified | semua login | riwayat |
| `/reservasi/create/{room}` | GET | auth, verified | semua login | (form utama ada di rooms/show) |
| `/reservasi/{reservation}` | GET | auth, verified | semua login | detail |
| `/reservasi` | POST | auth, verified | semua login | buat reservasi |
| `/reservasi/{reservation}/cancel` | POST | auth, verified | semua login | batalkan |
| `/reservasi/{reservation}/checkout` | POST | auth, verified | semua login | bayar Midtrans |
| `/admin/kamar` (+ create/store/edit/update/destroy/status) | — | auth, verified, role:admin | admin | CRUD kamar |
| `/admin/fasilitas` (+ create/store/edit/update/destroy) | — | auth, verified, role:admin | admin | CRUD fasilitas |
| `/admin/pengguna` (+ create/store/edit/update/destroy) | — | auth, verified, role:admin | admin | CRUD pengguna |
| `/settings/profile` | GET | auth | semua login | Livewire |
| `/settings/security` | GET | auth, verified, password.confirm | semua login | Livewire |
| `/settings/appearance` | GET | auth, verified | semua login | Livewire |
| `/settings` | GET | auth | semua login | redirect ke profil |
| `.well-known/passkey-endpoints` | GET | — | — | JSON endpoint passkey |

**Aturan role middleware** (`EnsureUserHasRole`): `staff` mengizinkan staff **dan** admin; `admin` hanya admin; tanpa user → redirect login; tidak berwenang → **403 "Akses ditolak untuk role ini."**

**Pesan flash yang muncul di UI:**

| Lokasi | Tipe | Teks |
|---|---|---|
| Reservasi (store) | success | "Reservasi otomatis disetujui karena jadwal tersedia. Silakan lanjutkan proses pembayaran." |
| Reservasi (cancel) | success | "Reservasi berhasil dibatalkan." |
| Checkout | error | "Pembayaran online belum dikonfigurasi. Pengelola perlu mengisi MIDTRANS_SERVER_KEY di file .env." / "Pembayaran belum dapat diproses oleh Midtrans. Silakan coba beberapa saat lagi." |
| Reservasi show | error | ditampilkan sebagai alert rose `session('error')` |
| Admin reservasi | success | "Status reservasi berhasil diperbarui." |
| Admin kamar | success | "Status kamar \"{nama}\" berhasil diperbarui." / "Kamar berhasil ditambahkan." / "Data kamar berhasil diperbarui." / "Kamar berhasil dihapus." |
| Admin kamar | error `room` | "Kamar memiliki riwayat reservasi sehingga tidak dapat dihapus. Ubah statusnya menjadi tidak tersedia." |
| Admin fasilitas | success | "Fasilitas berhasil ditambahkan." / "Fasilitas berhasil diperbarui." / "Fasilitas berhasil dihapus." |
| Admin pengguna | success | "Pengguna berhasil ditambahkan." / "Data pengguna berhasil diperbarui." / "Pengguna berhasil dihapus." |
| Admin pengguna | error `user` | "Akun yang sedang digunakan tidak dapat dihapus." / "Pengguna memiliki riwayat reservasi sehingga tidak dapat dihapus." |
| Google OAuth | error `google` | "Login Google belum dikonfigurasi." / "Google tidak memberikan alamat email terverifikasi yang valid." |
| Settings Livewire | toast | "Profile updated.", "Password updated." |
| Testimoni | success | pesan sukses dari controller (banner hijau di `<details>`) |
| Testimoni | error | error validasi per field (name/rating/content) |

**Data domain default (untuk mockup):**

- Tipe kamar: `fan` = "Kipas angin"/"Kamar Kipas Angin", `ac` = "AC"/"Kamar AC".
- Lantai: `bawah` = "Lantai bawah", `atas` = "Lantai atas" (default form: atas).
- Tarif: **Kipas** — 3 jam Rp 100.000, Setengah hari Rp 150.000, Menginap Rp 250.000; **AC** — 3 jam Rp 150.000, Setengah hari Rp 200.000, Menginap Rp 350.000.
- Durasi: `three_hours` = 3 jam, `half_day` = Setengah hari, `overnight` = Menginap/malam.
- Status kamar: `available` Tersedia, `unavailable` Tidak tersedia, `maintenance` Perawatan.
- Status reservasi: `pending` Menunggu, `confirmed` Dikonfirmasi, `checked_in` Check-in, `checked_out` Selesai, `cancelled` Dibatalkan.
- Status pembayaran: `pending` Menunggu, `paid` Lunas, `cancelled` Dibatalkan, `refunded` Dikembalikan, `failed` Gagal, `expired` Kedaluwarsa.
- Role: Admin (`admin`), Staf (`staff`), Tamu (`guest`).
- Default filter katalog: durasi `three_hours`, tamu 2, kamar 1, malam 1; form landing start_at = sekarang + 1 jam.
- Default form kamar: tipe fan, status available, lantai atas, kapasitas 2.
- Pagination: reservasi admin 10/halaman, kamar admin 12/halaman.
- Default pemesanan: durasi `three_hours`; check-in overnight 14.00, check-out 12.00.

---

## 3. Layout & Komponen Lengkap (File 26–53)

### 3.1 `partials/head.blade.php`
`<meta charset>`, viewport, title format `"{title} - {app.name}"` atau nama app, favicon (`/favicon.ico`, `/favicon.svg`, `/apple-touch-icon.png`), `@fonts`, `@vite(['resources/css/app.css','resources/js/app.js'])`, `@fluxAppearance`.

### 3.2 `layouts/auth/login.blade.php` — Split Hangat
- `<html lang>` tanpa class dark.
- Head: `partials.head` + Google Fonts `Playfair Display 400–700` & `Plus Jakarta Sans 400–800` + CSS `.auth-login-panel` (lihat §2 dokumen utama: accent `#31584a`, input min-h 2.5rem, radius 0.7rem, border `#e3ddcd`, bg `#fbfaf7`, font .75rem, fokus ring hijau, invalid merah; label .7rem `#4d5a50`; placeholder `#a3a69b`; tombol passkey; divider).
- Body `#faf8f2` + blob kuning/krem blur + cincin tengah `border-[#e9dfc8]/60`, padding p-3 sm:p-4 lg:p-5.
- Kartu `max-w-4xl grid lg:grid-cols-[1.04fr_0.96fr] rounded-[1.5rem] border-[#e9e1cf] bg-white shadow-2xl shadow-[#26332e]/10`.
- Panel kiri gelap (gradient `#26332e → #223029 → #1b2822`):
  - Blob emas `#f0c943/20` kanan-atas, coklat `#c28a55/20` kiri-bawah, pola dot putih 6% 22px.
  - Logo bulat `size-9 border-[#e7c766]/40` + "Penginapan Anisa" (semibold) + "Istirahat dengan hangat" (8px uppercase emas).
  - Foto `tampak_depan_login.png` dalam bingkai `rounded-2xl border-white/15 bg-white/5 p-1.5`, hover zoom 1.03.
  - Keterangan (sembunyi < sm): garis emas + "Penginapan Anisa", quote serif "Istirahat hangat, suasana seperti rumah.", 2 chip: "● Kamar Kipas Angin & AC" (titik kuning), "● Reservasi Online" (titik emas).
  - Footer (≥ lg): "© {tahun} Penginapan Anisa" + "ANISA".
- Panel kanan putih: hiasan sudut kanan-atas `size-24 rounded-bl-[3.5rem] bg-[#fbf6e7]`; konten `max-w-[330px]` gap-3 memakai class `auth-login-panel`.
- Toast + `@fluxScripts`.

### 3.3 `layouts/auth/simple.blade.php`
- Body putih, blob kuning `#f5df8b/35` & `#f8eab9/45` blur, min-h-svh center p-5 sm:p-8.
- Kartu `max-w-md rounded-3xl border-[#f0e7ce] bg-white p-5 sm:p-8 shadow-xl shadow-[#8b6a1e]/10`.
- Header kartu: kotak logo `size-14 rounded-2xl border-[#f0dfaa] bg-[#fff9e8] p-1` berisi `logo_anisa.jpeg` rounded-xl + nama app `text-sm font-semibold tracking-wide text-[#76601e]`.
- Slot `flex flex-col gap-5`; toast + fluxScripts.

### 3.4 `layouts/auth.blade.php`
Wrapper yang merender `<x-layouts::auth.simple>` dengan title dan slot.

### 3.5 `layouts/auth/card.blade.php` (tidak dipakai)
- `<html class="dark">`, body `bg-neutral-100 dark:gradient`.
- Kartu `max-w-md rounded-xl border bg-white dark:bg-stone-950 px-10 py-8`, logo `x-app-logo-icon`, toast.

### 3.6 `layouts/auth/split.blade.php` (tidak dipakai)
- Split 2 kolom `h-dvh`: panel kiri gelap `bg-neutral-900` (≤ lg disembunyikan) berisi logo + nama app (atas) dan kutipan acak `Inspiring::quotes()` (bawah); kanan form `sm:w-[350px]`.

### 3.7 `layouts/app.blade.php`
`<x-layouts::app.sidebar>` → `<flux:main>{{ $slot }}</flux:main>`.

### 3.8 `layouts/app/sidebar.blade.php`
- `<html class="dark">`, body `bg-white dark:bg-zinc-800`.
- CSS inline: lebar sidebar desktop 15rem padding 0.75rem; label grup `0.6875rem` semibold uppercase tracking .08em warna `#8b938a`; item tinggi `2.125rem`; teks item `0.8125rem` medium.
- **User login**:
  - `flux:sidebar` sticky collapsible mobile `border-e border-zinc-200 bg-zinc-50` (dark `zinc-700/900`).
  - Header: `x-app-logo` (logo `logo_anisa.jpeg` `size-8 rounded-md` + nama app) href dashboard untuk staf/admin, `/kamar` untuk tamu; tombol collapse mobile.
  - Nav grup "MENU PENGINAPAN": lihat §5 (Bagian Staf) dan §6 (Dashboard Admin).
  - `flux:spacer`; bawah `x-desktop-user-menu` (desktop ≥ lg).
  - Header mobile `flux:header lg:hidden`: toggle hamburger, spacer, dropdown profil inisial + menu (info profil, separator, Settings, separator, Log out).
- **Belum login**: header sticky putih `border-b border-[#e2e7df] bg-white/95 backdrop-blur shadow-sm`; nav `max-w-7xl min-h-16`: logo bulat `size-10` + "Penginapan Anisa" bold; kanan "Cari kamar" (≥ sm) + tombol pill outline "Masuk" (`min-h-10 rounded-full border-[#d8ddd5] text-[#31584a]`). Konten di dalam `<main>`.
- Toast group + fluxScripts.

### 3.9 `layouts/app/header.blade.php` (tidak dipakai)
Header atas `flux:header` dengan `x-app-logo`, navbar "Dashboard", ikon Search/Repository/Documentation, `x-desktop-user-menu`, sidebar mobile terpisah berisi grup "Platform" dan link repo/docs.

### 3.10 `components/app-logo.blade.php`
If `sidebar`: `flux:sidebar.brand` + logo gambar bulat kotak `size-8`; else `flux:brand` dengan logo sama. Nama default `config('app.name')`.

### 3.11 `components/app-logo-icon.blade.php`
SVG 24x24 stroke 1.5 ikon rumah/gedung (komentar SVG lama tetap ada). Dipakai layout card/split (tidak terpakai).

### 3.12 `components/auth-header.blade.php`
Props title, description. Heading Flux `size=xl` warna `#342d1e` + subheading `#817b6e`, teks tengah.

### 3.13 `components/auth-session-status.blade.php`
Props status; jika ada: teks `text-sm font-medium text-green-600`.

### 3.14 `components/desktop-user-menu.blade.php`
Dropdown profil (`position=bottom align=start`): trigger sidebar profile (nama, inisial, ikon chevrons-up-down); menu: blok avatar+nama+email, separator, Settings (ikon cog), Log out (ikon pintu, form POST).

### 3.15 `components/passkey-verify.blade.php`
Props: optionsRoute, submitRoute, label default "Sign in with a passkey", loadingLabel "Authenticating...", separator "Or continue with email". Alpine: deteksi dukungan passkey, tombol outline ikon fingerprint (class `auth-passkey-button w-full`), label loading, error merah; divider garis + label uppercase xs. Dipakai di login (separator "Atau masuk dengan email") dan confirm-password ("Confirm with passkey"/"Confirming..."/"Or confirm with password").

### 3.16 `components/passkey-registration.blade.php`
- Browser tidak mendukung → teks "Passkeys are not supported in this browser."
- Mendukung & form tertutup → tombol primary "Add passkey" (ikon plus).
- Form terbuka → kotak `rounded-lg border bg-zinc-50 p-4 space-y-4`: input "Passkey name" (default dari browser+OS, placeholder "e.g., MacBook Pro, iPhone"), helper "Give this passkey a name to help you identify it later.", error merah, tombol "Register passkey"/"Registering..." + "Cancel" ghost.

### 3.17 `components/placeholder-pattern.blade.php`
SVG pattern garis diagonal 8x8 (dekoratif, tidak dirender di halaman).

### 3.18 `partials/settings-heading.blade.php`
Heading "Settings" (xl), subheading "Manage your profile and account settings" (lg), separator subtle, margin bawah 6.

### 3.19 `pages/settings/layout.blade.php`
Grid kiri navlist (Profile, Security, Appearance) lebar 220px + separator mobile; kanan heading, subheading, konten `max-w-lg mt-5`.

### 3.20 Override ikon & navlist Flux
- `flux/icon/book-open-text`, `folder-git-2`, `layout-grid`, `chevrons-up-down`: ikon Lucide outline 24x24 stroke 2, varian ukuran.
- `flux/navlist/group`: grup heading biasa (teks xs zinc-400) atau expandable dengan chevron + garis vertikal.

---

## 4. Halaman Publik & Auth (Detail Lengkap)

### 4.1 Beranda — `landing.blade.php`
(Anatomi lengkap lihat `spesifikasi-ui.md` §3.1; berikut salinan teks & state.)
- `<title>` "Penginapan Anisa", meta description "Penginapan Anisa — tempat menginap yang nyaman, tenang, dan siap menemani liburan Anda."
- Nav: menu Tentang/Kamar/Fasilitas/Testimoni; kanan Login (guest) / Logout (login); tombol "Booking".
- Hero: badge "Kamar kipas angin & AC"; H1 "Istirahat nyaman, booking lebih mudah."; teks "Pilih kamar yang sesuai, tentukan waktu istirahat, lalu lanjutkan reservasi secara online."; tombol "Cari kamar ↓".
- Form: judul kecil "Mulai rencanakan istirahat Anda", H2 "Cari kamar", pill "Penginapan Anisa"; field: Tipe kamar (Semua tipe kamar / Kamar kipas angin / Kamar AC), Tanggal & waktu mulai, Durasi sewa (3 jam / Setengah hari (12 jam) / Menginap / malam), Jumlah malam (1–30, hanya overnight), Jumlah tamu (1–10, default 2), Jumlah kamar (1–10, default 1), tombol "⌕ Cari"; helper "Pilih tipe dan jadwal lebih dulu. Durasi serta tanggal dapat disesuaikan kembali saat reservasi."
- Tentang: eyebrow "Tentang Penginapan Anisa", H2 "Sederhana dalam gaya, istimewa dalam rasa.", paragraf "Kami percaya istirahat yang baik dimulai dari tempat yang nyaman. Nikmati suasana tenang, kamar yang terawat, dan keramahan yang membuat Anda ingin kembali.", link "Kenali tempat kami"; statistik "Kamar tersedia" & "Tipe kamar".
- CTA: eyebrow "Waktu untuk diri sendiri", H2 "Lepaskan lelah. Nikmati momen.", teks "Tersedia kamar kipas angin dan AC, dengan pilihan tarif untuk 3 jam, setengah hari, atau menginap.", tombol "Lihat pilihan kamar".
- Kamar (`#kamar`): eyebrow "Pilihan kamar", H2 "Temukan ruang Anda.", link "Semua kamar". Kartu tipe: gambar (uploaded room image atau `kamar1.jpeg`/`kamar2.jpeg`), pill "{N} kamar tersedia", judul "Kamar Kipas Angin"/"Kamar AC", deskripsi "Pilihan kamar dengan kipas angin untuk waktu istirahat Anda."/"Pilihan kamar dengan pendingin udara untuk waktu istirahat Anda.", "Mulai Rp {overnight} / malam", tombol outline "Pilih kamar".
- Fitur (`#fitur`): eyebrow "Pilihan untuk setiap kebutuhan", H2 "Atur waktu istirahat sesuai rencana."; kartu: "01 / Durasi" — "Sewa fleksibel" — "Pilih tarif 3 jam, setengah hari, atau menginap sesuai kebutuhan."; "02 / Tipe kamar" — "Kipas angin atau AC" — "Bandingkan pilihan kamar dan tarif sebelum membuat reservasi."; "03 / Reservasi" — "Pesan secara online" — "Lihat kamar yang tersedia, pilih kamar, lalu lanjutkan proses booking.".
- Booking (`#booking`): eyebrow "Informasi booking", H2 "Tarif menginap.", teks "Tarif berdasarkan tipe kamar dan durasi sewa. Ketersediaan kamar dapat berubah."; kartu tipe (judul "Kipas angin"/"Air Conditioner (AC)", "{N} kamar tersedia", 3 baris tarif: 3 jam, Setengah hari, Menginap / malam); tombol "Cek ketersediaan kamar".
- Testimoni (`#testimoni`): eyebrow dengan garis "Ulasan pengunjung", H2 "Pengalaman para tamu.", teks "Pengalaman singkat dari tamu yang pernah menginap di Penginapan Anisa."; kartu rating: angka serif, 5 bintang (`★`/`☆`), "Rata-rata dari {N} penilaian", pill "{N} ulasan tamu" (jika kosong: "Belum ada rating").
  - `<details>` "Tulis ulasan"/"Tutup formulir" + ikon pensil & tombol `+` berputar saat buka; otomatis terbuka jika ada error/sukses.
  - Form: Nama (placeholder "Nama Anda"), Rating "· pilih bintang" (5 bintang `★` dalam kotak `#f8f9f6`), Ulasan Anda (textarea, max 1000, counter "x / 1000 karakter"), teks "Ulasan Anda membantu tamu lain memilih kamar.", tombol "Kirim ulasan →". Banner sukses hijau; error merah per field.
  - Header carousel "Cerita dari tamu" + "Geser untuk membaca ulasan lainnya." + tombol "Jeda otomatis"/"Lanjutkan otomatis" (muncul jika >1).
  - Kartu ulasan: `”` dekoratif serif besar, avatar inisial lingkaran gradient hijau, nama, tanggal `d M Y`, bintang, kutipan dalam tanda kutip, max 4 baris.
  - Kosong: ikon chat, "Belum ada testimoni tamu.", "Jadilah yang pertama berbagi pengalaman menginap Anda."
- Footer: H2 "Ada yang ingin ditanyakan?", teks "Hubungi kami atau lihat informasi penginapan sebelum membuat reservasi."; kolom Jelajahi (Tentang kami, Kamar & Tarif, Fasilitas, Testimoni), Reservasi (Informasi tarif, Pilih kamar, Hubungi via WhatsApp → wa.me/6285849388597), Media sosial (Instagram, Tiktok, WhatsApp); foto `fotodepan.jpg` caption "Suasana Penginapan / Penginapan Anisa"; "© {tahun} Penginapan Anisa" + "ANISA".
- JS: scroll-reveal, counter karakter, carousel auto-scroll + jeda.

### 4.2 Cari Kamar — `rooms/index.blade.php`
- Title "Cari Kamar". Container `max-w-7xl gap-7 px-4 py-6 sm:px-7 sm:py-9`.
- Hero: "← Beranda"; "Penginapan Anisa" (kuning); "Temukan kamar yang pas"; "Bandingkan tipe kamar dan tarifnya, lalu pilih waktu istirahat yang sesuai."; kotak kaca "Pilihan sewa fleksibel" / "3 jam · Setengah hari · Menginap".
- Filter: Tipe kamar, Tanggal & waktu mulai (min sekarang), Durasi sewa, Jumlah malam (jika overnight), Jumlah tamu, Jumlah kamar, tombol "Cari kamar". Nilai terpilih dipertahankan.
- Hasil: "Pilihan tersedia", "{N} kamar ditemukan", link "Hapus filter" jika room_type/start_at terisi.
- Kartu: foto aspect 4/3 (fallback `kamar1/2/3.jpeg` sesuai urutan), badge "Tersedia" (atau ucfirst status), nama, "Lantai bawah/atas", badge "AC"/"Kipas", deskripsi, label durasi (`3 jam`/`Setengah hari`/`Per malam`) + "Rp {tarif}", tombol "Pilih kamar" (membawa query durasi/start_at/nights/guest_count/room_count).
- Empty (dengan pencarian jadwal): "Kamar tidak tersedia pada jadwal tersebut" / "Coba waktu, durasi, atau tipe kamar lain untuk melihat pilihan yang tersedia." / tombol "Lihat semua kamar".
- Empty (tanpa pencarian): "Belum ada kamar untuk pilihan ini" / "Coba tipe kamar yang lain atau hapus filter untuk melihat semua kamar." / tombol "Lihat semua kamar".
- Catatan: hanya kamar status `available` yang ditampilkan; urut harga termurah; filter tamu menyaring `capacity >= guest_count`.

### 4.3 Detail Kamar — `rooms/show.blade.php`
(Salinan teks & state; lihat juga `spesifikasi-ui.md` §4.3.)
- Title = nama kamar; link "← Kembali ke daftar kamar".
- Foto fallback `kamar2.jpeg` (AC) / `kamar1.jpeg` (kipas); badge "Kamar ber-AC"/"Kamar kipas angin".
- Info: "Penginapan Anisa · {Lantai}", H1 nama, badge "Tersedia"/status; deskripsi; **Tarif kamar** 3 baris (`3 jam`, `Setengah hari (12 jam)`, `Menginap (per malam)`); **Jadwal kamar yang sudah dipesan** (daftar slot: tanggal `d/m/Y` bold + rentang `H:i – d/m/Y H:i`; atau "Belum ada jadwal pemesanan mendatang untuk kamar ini."); helper "Silakan pilih waktu di luar jadwal tersebut. Ketersediaan akan diperiksa kembali saat Anda memesan.".
- Form: eyebrow "Reservasi", H2 "Pesan kamar ini"; field Nama tamu (prefill nama user), Nomor telepon (prefill phone), Durasi sewa, Tanggal dan waktu mulai (min sekarang; helper "Untuk menginap, waktu otomatis disesuaikan ke pukul 14.00."), Jumlah malam (muncul overnight; helper "Check-in pukul 14.00 dan check-out pukul 12.00."), Catatan (opsional, placeholder "Permintaan tambahan..."), tombol "Lanjutkan Reservasi".
- JS: overnight → field malam muncul & required; start_at min jadi check-in 14.00 hari berikutnya bila perlu; start_at disesuaikan ke 14.00.
- Error: tiap field menampilkan pesan rose di bawah input.
- 404 kustom (`errors/404.blade.php`): layout app; "404" serif `#d9cdb8`; "Kamar tidak ditemukan"; "Tautan yang dibuka mungkin sudah berubah atau kamar sudah dihapus dari daftar."; tombol hijau "Lihat daftar kamar" + outline "Kembali ke beranda".

### 4.4 Login — `pages/auth/login.blade.php`
Title "Log in". Urutan di panel kanan: eyebrow "Selamat datang kembali"; H1 "Masuk ke akun Anda"; teks "Masukkan email dan kata sandi untuk melanjutkan."; status sesi; tombol Google "Masuk dengan Google"; passkey "Sign in with a passkey" (EN default) + divider "Atau masuk dengan email"; form: "Alamat email" (placeholder nama@email.com), "Kata sandi" (placeholder "Masukkan kata sandi", link "Lupa kata sandi?"), checkbox "Ingat saya", tombol gradient "Masuk"; footer "Belum punya akun? Daftar sebagai tamu".

### 4.5 Register — `pages/auth/register.blade.php`
Title "Register". Eyebrow "Mulai menginap"; H1 "Daftar akun tamu"; teks "Buat akun untuk memesan kamar dan melihat reservasi Anda."; form: "Nama lengkap", "Alamat email" (nama@email.com), "Nomor WhatsApp (opsional)" (08xxxxxxxxxx), "Kata sandi" ("Minimal 8 karakter", viewable), "Ulangi kata sandi" ("Ulangi kata sandi", viewable), tombol "Daftar"; footer "Sudah punya akun? Masuk".

### 4.6 Lima Halaman Auth Flux (layout simple, bahasa Inggris)
(Terlampir rinci di `tampilan-lengkap-per-role.md` A.6.) Ringkas: Forgot password (Email address → "Email password reset link" + "Or, return to log in"); Reset password (Email, Password, Confirm password → "Reset password"); Confirm password (passkey confirm + Password → "Confirm"); Verify email (teks instruksi, "Resend verification email", "Log out"); Two-factor challenge (OTP 6 digit ↔ recovery code → "Continue" + toggle link). Semua punya header `x-auth-header`, status sesi hijau.

### 4.7 Pengaturan — `pages/settings/*` (lengkap)
(Diuraikan penuh di `spesifikasi-ui.md` §3.4.) Semua bahasa Inggris bawaan Flux, layout app sidebar. Mencakup: Profil (name/email, verifikasi email, Save, Delete account + modal), Keamanan (ubah sandi, 2FA enable/disable + modal QR/key/OTP + recovery codes view/hide/regenerate, passkeys list/empty + tombol Add passkey + modal hapus), Tampilan (segmented Light/Dark/System).

### 4.8 Riwayat & Detail Reservasi
- **Riwayat** (`reservations/index.blade.php`): eyebrow "Reservasi", H1 "Riwayat Reservasi", tombol "Cari kamar"; kartu per reservasi: nama kamar, "{mulai} - {selesai} · {durasi}", badge status abu uppercase, tombol "Detail"; kosong: "Belum ada reservasi yang dibuat."
- **Detail** (`reservations/show.blade.php`): H1 nama kamar + badge status; alert error; tile Check-in, Check-out, Durasi (3 jam/Setengah hari/{nights} malam), Total; kartu Detail pembayaran (Status pembayaran, Order ID, Metode) & Catatan; tombol bayar amber "Bayar sekarang"/"Coba bayar lagi" + helper Midtrans; tombol "Batalkan reservasi" rose (jika belum cancelled).

---

## 5. Bagian Staf — Semua Tampilan Staf (Lengkap)

Bagian ini merangkum **seluruh layar yang dilihat dan diakses oleh pengguna ber-role `staff`** beserta navigasi, detail isi, state, dan alurnya, agar tidak ada bagian staf yang terlewat.

### 5.1 Ringkasan Peran & Akses Staf
- Role: `staff` (enum `UserRole::STAFF`). Staf login lewat `/login` (form kustom hangat) atau Google OAuth; setelah login diarahkan ke `/dashboard`.
- **Boleh diakses staf:** `/dashboard` (alias `/admin/dashboard`), `/admin/laporan-pendapatan` dan `/admin/laporan-pendapatan/unduh` (CSV), `/admin/reservasi` dan `PATCH /admin/reservasi/{reservation}/status`, `/reservasi*` (sebagai user login biasa), `/kamar`, `/kamar/{slug}`, `/` (beranda), `/settings/profile`, `/settings/security` (perlu konfirmasi sandi), `/settings/appearance`, `/settings` (redirect profil), `/logout`, `/confirm-password`, `/verify-email`, `/forgot-password`, `/reset-password`, serta halaman error.
- **Tidak boleh diakses staf (langsung → 403 "Akses ditolak untuk role ini."):** `/admin/kamar*` (Kelola Kamar), `/admin/fasilitas*` (Kelola Fasilitas), `/admin/pengguna*` (Kelola Pengguna). Menu-menu ini juga tidak dirender di sidebar staf.
- Middleware `EnsureUserHasRole`: role `staff` meloloskan **staff dan admin**; role `admin` hanya admin; role `guest` hanya guest.

### 5.2 Navigasi Staf (Sidebar & Header)
- Sidebar desktop (`flux:sidebar` sticky, `border-e border-zinc-200 bg-zinc-50`, lebar 15rem) varian staf:
  - Header brand: logo `images/logo_anisa.jpeg` kotak `size-8 rounded-md` + nama app, link ke `/dashboard`.
  - Grup **"MENU PENGINAPAN"** (label `0.6875rem` semibold uppercase tracking `.08em` warna `#8b938a`), item tinggi `2.125rem`, teks `0.8125rem` medium:
    1. Ikon `home` — **Dashboard** → `/dashboard` (aktif saat `request()->routeIs('dashboard')`).
    2. Ikon `chart-bar` — **Laporan Pendapatan** → `/admin/laporan-pendapatan` (aktif saat `admin.revenue.*`).
    3. Ikon `calendar-days` — **Reservasi** → `/admin/reservasi` (aktif saat `admin.reservations`).
  - Bawah (`flux:spacer`): `desktop-user-menu` — trigger profil (nama, email, inisial, ikon `chevrons-up-down`) → menu berisi blok avatar/nama/email, separator, **Settings** (ikon cog → `/settings/profile`), **Log out** (ikon pintu, form POST `/logout`).
- Mobile: `flux:header lg:hidden` dengan tombol hamburger untuk membuka sidebar, spacer, dropdown profil (inisial, Settings, Log out).
- Halaman Pengaturan memakai `pages/settings/layout.blade.php` dengan navlist kiri **Profile / Security / Appearance** (label Flux, bahasa Inggris) di dalam sidebar staf.

### 5.3 Daftar Lengkap Layar Staf
| # | Layar | Route | File view | Rincian |
|---|---|---|---|---|
| S1 | Dashboard (Panel Staff) | `/dashboard`, `/admin/dashboard` | `dashboard.blade.php` | §6.1 |
| S2 | Laporan Pendapatan | `/admin/laporan-pendapatan` (+ `/unduh`) | `admin/revenue-report.blade.php` | §5.4 & §6.4 |
| S3 | Kelola Reservasi | `/admin/reservasi` (+ PATCH status) | `admin/reservations.blade.php` | §5.5 & §6.3 |
| S4 | Pengaturan Profil | `/settings/profile` | `pages/settings/profile.blade.php` + `delete-user-form`, `delete-user-modal` | §4.7 |
| S5 | Pengaturan Keamanan | `/settings/security` | `pages/settings/security.blade.php` + modal 2FA/passkey, `passkey-registration`, `recovery-codes` | §4.7 |
| S6 | Pengaturan Tampilan | `/settings/appearance` | `pages/settings/appearance.blade.php` | §4.7 |
| S7 | Beranda | `/` | `landing.blade.php` | §4.1 (halaman mandiri tanpa sidebar; navbar landing berisi Logout + Booking) |
| S8 | Cari Kamar | `/kamar` | `rooms/index.blade.php` | §4.2 (dengan sidebar staf) |
| S9 | Detail Kamar | `/kamar/{slug}` | `rooms/show.blade.php` | §4.3 (dengan sidebar staf) |
| S10 | Riwayat Reservasi (milik sendiri) | `/reservasi` | `reservations/index.blade.php` | §4.8 |
| S11 | Detail Reservasi (milik sendiri) | `/reservasi/{id}` | `reservations/show.blade.php` | §4.8 |
| S12 | Not Found | error 404 | `errors/404.blade.php` | §4.3 |
| S13 | Forbidden (403) | akses admin-only | respons middleware | Teks "Akses ditolak untuk role ini." (tanpa halaman kustom di `resources/views`) |

### 5.4 Laporan Pendapatan — Khusus Staf (`/admin/laporan-pendapatan`)
- **Akses:** middleware `auth`, `verified`, `role:staff` → staf & admin. Staf hanya dapat melihat dan mengunduh CSV; tidak ada aksi ubah/hapus pada halaman ini.
- **Header:** judul halaman "Laporan Pendapatan"; badge amber pill **"Keuangan"** (uppercase 11px tracking .16em); H1 **"Laporan Pendapatan"**; subjudul **"Rekap pembayaran lunas berdasarkan periode dan pengelompokan."**; tombol kanan emerald **"Unduh CSV"** (ikon download, membawa query `from_date`, `to_date`, `group_by`).
- **Alert error:** banner rose `$errors->first()` bila validasi filter gagal.
- **Kartu filter** (putih, rounded-2xl, border slate): field **Dari tanggal** (input date), **Sampai tanggal** (input date), **Kelompokkan** (select Per hari / Per bulan), tombol gelap **"Tampilkan"** + tombol outline **"Reset"**; helper **"CSV dapat dibuka langsung menggunakan Microsoft Excel."**
- **Kartu ringkasan:**
  - Kartu lebar emerald/gelap: label **"Total pendapatan pada periode ini"**, nominal **"Rp {total}"** besar, sub rentang **"{from} — {to}"**.
  - Kartu putih: label **"Pembayaran lunas"**, angka jumlah pembayaran lunas, sub **"Transaksi pada periode ini"**.
- **Tabel "Rincian pendapatan":** subjudul **"Dikelompokkan per hari"** / **"Dikelompokkan per bulan"**; kolom **Periode** (kode/kunci + label tanggal `d M Y` untuk harian atau `F Y` untuk bulanan), **Pembayaran lunas** (jumlah), **Pendapatan** (rata kanan, `tabular-nums`).
- **State:** terisi (harian), terisi (bulanan), kosong **"Belum ada pembayaran lunas pada periode ini."**, error validasi filter, rentang tanggal default, nominal Rp 0.
- Staf juga melihat sidebar staf dengan item "Laporan Pendapatan" aktif.

### 5.5 Kelola Reservasi — Khusus Staf (`/admin/reservasi`)
- **Akses:** middleware `auth`, `verified`, `role:staff` → staf & admin. Staf boleh **mengubah status semua reservasi** via `PATCH /admin/reservasi/{reservation}/status`; tidak ada tombol tambah/hapus reservasi.
- **Header:** badge amber **"Operasional"**; H1 **"Kelola Reservasi"**; subjudul **"Tinjau detail dan perbarui status reservasi tamu."**; pill kanan **"{N} reservasi"**.
- **Alert sukses emerald** setelah ubah status: **"Status reservasi berhasil diperbarui."**
- **Tabel desktop (≥ xl):** kartu putih rounded-2xl; kolom **Tamu & kamar** (nama tamu, nomor WhatsApp, nama kamar), **Jadwal** (label Masuk/Keluar + tanggal & jam), **Total** (rata kanan), **Status** (badge ber-dot: Menunggu amber, Dikonfirmasi sky, Check-in emerald, Selesai slate, Dibatalkan rose), **Pembayaran** (badge: Menunggu amber, Lunas emerald, Dibatalkan slate, Dikembalikan violet, Gagal rose, Kedaluwarsa slate), **Ubah status** (select 5 opsi: Menunggu/Dikonfirmasi/Check-in/Selesai/Dibatalkan + tombol **"Simpan"** gelap kecil).
- **Kartu mobile/tablet (< xl):** satu kartu per reservasi berisi nama tamu + kamar, total di kanan, blok Jadwal, badge Status, badge Pembayaran, form select status + "Simpan".
- **State:** terisi semua kombinasi status/pembayaran, kosong **"Belum ada reservasi."**, sukses simpan (alert hijau), validasi error, pagination 10/halaman.
- Staf melihat sidebar staf dengan item "Reservasi" aktif; tidak ada menu Kelola Kamar/Fasilitas/Pengguna.

### 5.6 State & Perilaku Khas Staf
- Sidebar & header dirender dari `layouts/app/sidebar.blade.php` dengan `$isStaff = true`, `$isAdmin = false`; brand link ke `dashboard`, menu admin-only tidak dirender.
- Badge header Dashboard: **"Panel Staff"**; sapaan memakai nama user login.
- Halaman publik/tamu yang dibuka staf (Cari Kamar, Detail Kamar, Riwayat/Detail Reservasi) memakai layout app dengan **sidebar staf**, sedangkan Beranda (`/`) tetap halaman mandiri tanpa sidebar (navbar landing menampilkan tombol Logout).
- 403 dari middleware ditampilkan sebagai respons error (tidak ada view kustom 403 di repo).
- Semua aksi tulis yang bukan wewenang staf tidak tersedia (tidak ada tombol di UI dan ditolak middleware role:admin).

### 5.7 Alur (Flow) Staf
1. **Login** → `/dashboard` (Panel Staff) menampilkan ringkasan hari ini.
2. **Pantau reservasi:** klik tombol "Kelola reservasi" di header dashboard atau menu "Reservasi" → halaman `/admin/reservasi`.
3. **Ubah status:** pilih status baru di select baris/kartu → "Simpan" → alert hijau "Status reservasi berhasil diperbarui."
4. **Laporan:** menu "Laporan Pendapatan" → isi Dari/Sampai tanggal + Kelompokkan → "Tampilkan" → "Unduh CSV" bila perlu.
5. **Akun:** menu profil → Settings (Profil Keamanan/Tampilan) atau Log out.
6. **Akses lain:** "Cari kamar" (jika membuka halaman publik) / Riwayat reservasi pribadi; mencoba `/admin/kamar`, `/admin/fasilitas`, `/admin/pengguna` → 403.

### 5.8 Frame Figma — Staf (Lengkap)
- `Staf/01 Dashboard (Panel Staff)` — desktop normal, mobile, data kosong, tabel kosong, kamar penuh 100%, 0 kamar.
- `Staf/02 Laporan Pendapatan` — terisi harian, terisi bulanan, kosong, error validasi.
- `Staf/03 Kelola Reservasi` — tabel desktop (semua status & pembayaran), kartu mobile, kosong, sukses ubah status.
- `Staf/04 Pengaturan` — Profil (+modal hapus akun), Keamanan (2FA off/on, modal setup, recovery codes, passkeys kosong/terisi, modal hapus passkey), Tampilan.
- `Staf/05 Halaman Publik/Tamu dengan Sidebar Staf` — Cari Kamar, Detail Kamar, Riwayat Reservasi, Detail Reservasi; Beranda (navbar Logout).
- `Staf/06 Respons 403` — teks "Akses ditolak untuk role ini.".

---

## 6. Dashboard & Admin (Detail Lengkap)

### 6.1 Dashboard Staf — `dashboard.blade.php` (role `staff`)
- **Route & akses:** `/dashboard` (juga `/admin/dashboard`, route name `dashboard`), middleware `auth`, `verified`, `role:staff` → staf dan admin boleh; tamu diarahkan ke `/kamar`; belum login diarahkan ke login. Staf **tidak** bisa membuka `/admin/kamar`, `/admin/fasilitas`, `/admin/pengguna` (403 "Akses ditolak untuk role ini.").
- **Layout:** `<x-layouts::app :title="__('Dashboard')">` → sidebar varian **Staf**: logo + "Penginapan Anisa", grup "MENU PENGINAPAN" berisi Dashboard (aktif), Laporan Pendapatan, Reservasi; bawah: profil (nama, email, inisial, chevron) → Settings, Log out. Mobile: header `flux:header` dengan tombol hamburger, dropdown profil. Konten berada di `flux:main`.
- **Kontainer:** `mx-auto flex w-full max-w-7xl flex-1 flex-col gap-4 pb-6`.
- **Header gradient:** `rounded-3xl bg-gradient-to-br from-[#1f2b26] via-[#26332e] to-[#31584a] px-5 py-4 sm:px-6 sm:py-5 text-white shadow-xl shadow-emerald-950/10`, dekorasi blob `-right-16 -top-24 size-72 bg-emerald-400/15 blur-3xl` dan `-bottom-28 left-1/3 size-64 bg-amber-300/10 blur-3xl`. Isi `flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between`:
  - Kiri (`max-w-2xl`):
    - Baris badge: pill kaca `border-white/15 bg-white/10 px-3 py-1 text-[10px] font-semibold uppercase tracking-[0.16em]` berisi dot emerald `size-1.5` + **"Panel Staff"** (untuk staf; admin melihat "Panel Admin").
    - Pill tanggal `border-white/10 px-3 py-1 text-[11px] text-white/70` + ikon kalender 14px, format `l, d F Y` (contoh "Senin, 28 Desember 2026").
    - H1 `mt-2 text-xl sm:text-2xl font-bold` **"Dashboard"**.
    - Paragraf `text-xs sm:text-[13px] text-white/70`: **"Selamat datang kembali, {nama user}. Berikut ringkasan operasional penginapan hari ini."**
  - Kanan (`self-start lg:items-end lg:self-center`):
    - Tombol kaca `min-h-9 rounded-xl border-white/20 bg-white/10 px-3.5 py-1.5 text-xs font-semibold` + ikon chart: **"Laporan pendapatan"** → `/admin/laporan-pendapatan` (boleh untuk staf).
    - Tombol putih `min-h-9 rounded-xl bg-white px-3.5 py-1.5 text-xs font-semibold text-[#26332e]` + panah kanan: **"Kelola reservasi"** → `/admin/reservasi` (boleh untuk staf).
    - Teks kecil `text-[11px] text-white/60`: **"Tingkat keterisian kamar {X}%"** (persen putih semibold; rumus `round((total - available) / total * 100)`, 0% bila tidak ada kamar).
- **Kartu statistik** (`section aria-label="Ringkasan utama"`): grid `grid-cols-1 gap-2.5 sm:grid-cols-2 xl:grid-cols-4`; tiap kartu `rounded-2xl border p-3.5 sm:p-4 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md`, ikon kotak `size-9 rounded-xl` di kanan atas:
  1. **"Pembayaran lunas bulan ini"** — nominal `Rp {revenueThisMonth}` (format ribuan titik, font extrabold), sub **"{N} reservasi telah dibayar"**. Kartu `border-emerald-100 bg-gradient-to-br from-emerald-50 via-white to-white`; ikon kartu kredit/uang `bg-emerald-600 text-white`; hover shadow-md.
  2. **"Kamar tersedia"** — angka `{availableRoomCount}`, sub **"Dari {totalRoomCount} kamar terdaftar"**. Kartu putih `border-slate-200/80`; ikon gedung `bg-sky-50 text-sky-700 ring-sky-100`; hover border sky.
  3. **"Check-in hari ini"** — angka `{checkInsToday}`, sub **"Jadwal kedatangan hari ini"**. Kartu putih; ikon kalender-centang `bg-violet-50 text-violet-700 ring-violet-100`; hover border violet.
  4. **"Reservasi menunggu"** — angka `{pendingReservationCount}`, sub **"Perlu ditindaklanjuti"**. Kartu putih; ikon jam `bg-amber-50 text-amber-700 ring-amber-100`; hover border amber.
- **Area bawah:** grid `gap-3 xl:grid-cols-[minmax(0,1.55fr)_minmax(0,0.85fr)]` (di bawah xl bertumpuk vertikal).
  - **Kiri — Tabel "Reservasi terbaru"** (`rounded-2xl border-slate-200/80 bg-white shadow-sm`):
    - Header kartu `border-b border-slate-100 px-4 py-3`: H2 **"Reservasi terbaru"**, sub **"Lima reservasi yang terakhir dibuat"**; kanan tombol pill `border-slate-200 bg-white px-3 py-1.5 text-[11px] font-semibold text-emerald-800` + panah: **"Lihat semua"** → `/admin/reservasi`.
    - Tabel (`min-w-full text-left text-xs`, header `bg-slate-50/80 text-[10px] uppercase tracking-wider text-slate-500`): kolom **Tamu**, **Kamar**, **Jadwal**, **Status**.
    - Baris (hover `bg-slate-50/70`): Tamu = avatar lingkaran `size-7 bg-gradient-to-br from-emerald-100 to-emerald-50 text-[10px] font-bold text-emerald-800 ring-emerald-100` berisi 2 inisial huruf (atau `?`) + nama `guest_display_name` semibold; Kamar = dot `size-1.5 bg-slate-300` + nama kamar; Jadwal = 2 baris `Masuk {d M Y H:i}` dan `Keluar {d M Y H:i}` (label `text-[9px] uppercase tracking-wide text-slate-400`, fallback tanggal check-in/out bila `start_at`/`end_at` null); Status = badge pill ber-dot dengan label Indonesia (lihat §7.2), fallback `ucfirst` status.
    - **Empty state** (colspan 4, `py-10 text-center`): ikon kalender dalam kotak `size-11 rounded-2xl bg-slate-50 text-slate-400`, teks **"Belum ada reservasi"** (`text-slate-600`), sub **"Reservasi baru akan tampil di sini."** (`text-[11px] text-slate-400`).
  - **Kanan — 2 kartu bertumpuk (`flex flex-col gap-4`):**
    - **Kartu "Ketersediaan kamar"** (`rounded-2xl border-slate-200/80 bg-white shadow-sm`): header **"Ketersediaan kamar"** / sub **"Berdasarkan jenis kamar & lantai"**. Dua baris tipe:
      - **Kamar Kipas Angin** — ikon kipas, kotak `bg-amber-50 text-amber-700 ring-amber-100`, label kanan **"{available} / {total} tersedia"**, progress bar `h-2 bg-slate-100` isi `bg-amber-500` (transisi 500ms), tersembunyi aria progressbar "Ketersediaan Kamar Kipas Angin".
      - **Kamar AC** — ikon salju, kotak `bg-sky-50 text-sky-700 ring-sky-100`, progress bar `bg-sky-500`, aria "Ketersediaan Kamar AC".
      - Blok **"Per lantai"** (`border-t border-slate-100 px-4 py-3.5`, judul `text-[10px] uppercase tracking-wider text-slate-400`): baris **"Lantai bawah"** dan **"Lantai atas"** — kiri nama lantai + sub **"{acTotal} AC · {fanTotal} kipas"** (`text-[10px] text-slate-400`); kanan **"{floorAvailable}/{floorTotal} tersedia"** semibold.
    - **Kartu gradient gelap** (`rounded-2xl bg-gradient-to-br from-[#26332e] to-[#31584a] p-4 text-white`): blob emerald kanan-atas; kiri **"Reservasi dibuat bulan ini"** (`text-[11px] text-white/65`), angka `{reservationCountThisMonth}` besar (`text-2xl font-extrabold`), sub **"Total reservasi baru periode ini"** (`text-[11px] text-white/55`); kanan ikon kalender dalam kotak `size-10 rounded-2xl bg-white/10 ring-white/15`.
- **State/varian yang perlu dibuat:** data normal; data kosong (0 reservasi, 0 pendapatan, 0 check-in, 0 menunggu, semua progress 0/0 atau 0%), tabel kosong, 0 kamar terdaftar (keterisian 0%), kamar penuh (keterisian 100%), semua status reservasi (Menunggu/Dikonfirmasi/Check-in/Selesai/Dibatalkan), hover kartu, responsif mobile (1 kolom, header bertumpuk, tombol wrap) dan tablet/desktop.
- **Catatan khusus staf:** menu sidebar hanya Dashboard, Laporan Pendapatan, Reservasi (+ Settings/Log out). Tombol di dashboard tetap "Laporan pendapatan" dan "Kelola reservasi" karena keduanya diizinkan untuk staf. Staf tidak melihat kartu/tautan Kelola Kamar/Fasilitas/Pengguna.

### 6.2 Dashboard Admin — `dashboard.blade.php` (role `admin`)
- File, route, layout kontainer, header, 4 kartu stat, tabel, kartu ketersediaan per lantai, dan kartu gradient **identik** dengan Dashboard Staf (§6.1).
- **Perbedaan hanya:**
  - Badge pada header tertulis **"Panel Admin"** (bukan "Panel Staff").
  - Sidebar varian **Admin** menampilkan grup "MENU PENGINAPAN": Dashboard (aktif), Laporan Pendapatan, **Kelola Kamar**, **Kelola Fasilitas**, **Kelola Pengguna**, Reservasi; footer profil Settings/Log out.
- Semua data dan state sama (termasuk state kosong/penuh).

### 6.3 Kelola Reservasi — `admin/reservations.blade.php`
- Title "Kelola Reservasi"; badge "Operasional"; H1; subjudul "Tinjau detail dan perbarui status reservasi tamu."; pill "{N} reservasi"; alert sukses.
- Tabel desktop (`xl+`) dan kartu mobile; kolom & label tercantum di §7.2; select 5 status + tombol "Simpan"; pagination.
- Kosong: "Belum ada reservasi."

### 6.4 Laporan Pendapatan — `admin/revenue-report.blade.php`
- Title "Laporan Pendapatan"; badge "Keuangan"; H1; subjudul "Rekap pembayaran lunas berdasarkan periode dan pengelompokan."; tombol "Unduh CSV" (emerald, ikon download, membawa from_date/to_date/group_by).
- Alert error: `$errors->first()`.
- Filter: Dari tanggal, Sampai tanggal, Kelompokkan (Per hari/Per bulan), tombol "Tampilkan"/"Reset"; helper CSV Excel.
- Kartu: "Total pendapatan pada periode ini" + nominal + "{from} — {to}"; "Pembayaran lunas" + jumlah + "Transaksi pada periode ini".
- Tabel "Rincian pendapatan" / "Dikelompokkan per hari/bulan": Periode + label tanggal (`d M Y`) atau bulan (`F Y`), Pembayaran lunas, Pendapatan. Kosong: "Belum ada pembayaran lunas pada periode ini."

### 6.5 Kelola Kamar (list & form)
Rinci di dokumen peran D.4–D.5. Tambahan: kartu stat dapat diklik sebagai filter status (query mempertahankan q/type/featured/sort); tombol Reset mempertahankan sort; pagination 12/halaman; form tidak menampilkan pilihan fasilitas kamar (hanya informasi dasar, tipe/tarif/status, foto, unggulan) meskipun controller menerima `facility_ids`; tarif box memperbarui angka via JS; slug otomatis hingga diedit manual; preview gambar via `URL.createObjectURL`; mode edit menampilkan foto lama.

### 6.6 Kelola Fasilitas (list & form)
Rinci di dokumen peran D.6–D.7. Status "Digunakan kamar" emerald bila >0, slate bila 0. Hapus meminta konfirmasi browser "Hapus fasilitas ini dari semua kamar?". Form: Nama fasilitas, Nama ikon (opsional), Deskripsi (opsional).

### 6.7 Kelola Pengguna (list & form)
Rinci di dokumen peran D.8–D.9. Konfirmasi hapus: "Hapus pengguna ini?". Tooltip tombol hapus nonaktif: "Akun yang sedang digunakan tidak dapat dihapus." atau "Pengguna memiliki riwayat reservasi dan tidak dapat dihapus.". Form: mode tambah password wajib; mode edit opsional. Edit/role/hapus tidak menampilkan detail passkey.

---

## 7. Semua Status, Badge, dan Warna

### 7.1 Badge Role
| Role | Label | Badge |
|---|---|---|
| admin | Admin | `bg-amber-50 text-amber-700 ring-amber-200`, dot `bg-amber-500` |
| staff | Staf | `bg-sky-50 text-sky-700 ring-sky-200`, dot `bg-sky-500` |
| guest | Tamu | `bg-emerald-50 text-emerald-700 ring-emerald-200`, dot `bg-emerald-500` |

### 7.2 Status Reservasi
| Nilai | Label | Badge | Dot |
|---|---|---|---|
| pending | Menunggu | `bg-amber-50 text-amber-700 ring-amber-200` | `bg-amber-500` |
| confirmed | Dikonfirmasi | `bg-sky-50 text-sky-700 ring-sky-200` | `bg-sky-500` |
| checked_in | Check-in | `bg-emerald-50 text-emerald-700 ring-emerald-200` | `bg-emerald-500` |
| checked_out | Selesai | `bg-slate-100 text-slate-700 ring-slate-200` | `bg-slate-400` |
| cancelled | Dibatalkan | `bg-rose-50 text-rose-700 ring-rose-200` | `bg-rose-500` |

Catatan: di halaman tamu (`reservations/index` & `show`), badge status memakai pill abu `bg-slate-100 text-slate-700` dan teks status mentah (mis. `pending`), bukan label/tone admin.

### 7.3 Status Pembayaran (admin reservasi)
| Nilai | Label | Badge |
|---|---|---|
| pending | Menunggu | amber |
| paid | Lunas | emerald |
| cancelled | Dibatalkan | slate (`text-slate-600`) |
| refunded | Dikembalikan | violet (`bg-violet-50 text-violet-700 ring-violet-200`) |
| failed | Gagal | rose |
| expired | Kedaluwarsa | slate (`text-slate-600`) |

### 7.4 Status Kamar
| Nilai | Label | Badge | Dot |
|---|---|---|---|
| available | Tersedia | emerald | emerald |
| unavailable | Tidak tersedia | slate (`text-slate-600`) | slate |
| maintenance | Perawatan | amber | amber |

### 7.5 Tipe Kamar (badge)
| Tipe | Label admin | Badge admin | Label katalog | Badge katalog |
|---|---|---|---|---|
| ac | AC | `bg-sky-50 text-sky-700 ring-sky-200` | AC | `bg-[#f1f4ef] text-[#31584a]` |
| fan | Kipas angin | `bg-slate-100 text-slate-600 ring-slate-200` | Kipas | `bg-[#f1f4ef] text-[#31584a]` |

### 7.6 Tone lain
- Pelunasan bulan ini: header emerald; kartu stat lain: sky/violet/amber; tombol CSV emerald; badge "Unggulan" amber (`bg-amber-50 text-amber-700 ring-amber-200`).
- Badge eyebrow admin: `bg-amber-50 text-amber-700` pill uppercase 11px tracking .16em.
- Status sesi/auth: hijau (`text-green-600`).
- Peringatan verifikasi email: `text-amber-700`; terverifikasi: `text-emerald-700` dengan dot emerald.

---

## 8. Komponen & Varian Lengkap (Checklist Figma)

- **Sidebar**: 3 varian (Tamu/Staf/Admin) × 2 state (desktop/mobile tertutup) + footer profil + menu terbuka.
- **Header mobile**: hamburger, inisial, dropdown profil.
- **Header publik**: belum login (logo, Cari kamar, Masuk) / landing navbar (Login/Logout, Booking).
- **Tombol**: primary gelap (min-h 9/10, rounded-lg/xl), pill gelap, pill outline, pill kuning, gradient kuning auth, outline netral, outline hangat, emerald CSV, amber bayar, rose batal, ghost link, icon-only, disabled, full-width, small.
- **Input**: teks, email, tel, number, datetime-local, password + viewable + link lupa, select, textarea, search dengan ikon, file dropzone + preview, checkbox, radio segmented, OTP 6 kotak, rating bintang.
- **Badge**: semua tone × label di §7 + versi dot + pill putih di atas foto + versi select-pill.
- **Kartu**: stat, kartu tipe kamar landing, kartu kamar katalog, kartu info detail, kartu form reservasi, kartu daftar reservasi, kartu reservasi mobile, kartu laporan, kartu testimoni, kartu footer foto, kartu gradient.
- **Tabel**: reservasi admin, laporan pendapatan, pengguna, kamar, fasilitas, dashboard terbaru (5 varian header/kolom/empty).
- **Modal**: hapus akun, setup 2FA (QR → OTP → sukses), hapus passkey.
- **Alert**: sukses emerald (dengan/tanpa ikon), error rose, error `$errors->first()`, status hijau, sesi hijau, info peringatan email.
- **Empty state**: 8 varian (kamar tidak ditemukan pencarian/filter, reservasi kosong, testimoni kosong, tabel kosong admin, pengguna tidak cocok, pendapatan kosong, passkey kosong, dashboard reservasi kosong, fasilitas/kamar belum ada).
- **Lain**: toast, progress bar, avatar inisial (emerald gradient & hijau gradient), passkey button, Google button, divider teks, dropdown menu, chip (pill), form field label+helper+error, pagination.

---

## 9. Aset Gambar

`images/logo_anisa.jpeg`, `images/hiro2.jpg`, `images/kamar1.jpeg`, `images/kamar2.jpeg`, `images/kamar3.jpeg`, `images/halaman2.jpg`, `images/tampak_depan_login.png`, `images/fotodepan.jpg`. (Ikon memakai SVG inline/Flux; favicon `/favicon.ico`, `/favicon.svg`, `/apple-touch-icon.png`.)

---

## 10. Checklist Frame Figma — Tanpa Ada yang Terlewat

**1. Design System:** Colors (2 palet + status), Typography (3 font + skala), Radius, Shadow, Spacing, Blur/blob dekoratif, Ikonografi.

**2. Komponen:** semua item §8 (state default/hover/focus/error/disabled/empty).

**3. Pra-login (11):**
1. Landing desktop · 2. Landing mobile · 3. Cari Kamar publik · 4. Detail Kamar publik · 5. Login (normal, error, dengan passkey) · 6. Register (normal, error) · 7. Lupa Kata Sandi · 8. Reset Kata Sandi · 9. Konfirmasi Kata Sandi (+passkey) · 10. Verifikasi Email (status terkirim) · 11. Tantangan 2FA (OTP & recovery) · 12. 404.

**4. Tamu (login):**
13. Beranda dengan navbar Logout · 14. Cari Kamar + sidebar (hasil, filter aktif, kosong-jadwal, kosong-filter) · 15. Detail Kamar + sidebar (normal, jadwal kosong, jadwal terisi, overnight, error validasi) · 16. Riwayat Reservasi (terisi semua status, kosong) · 17. Detail Reservasi (pending, lunas, gagal/retry, dibatalkan, error alert) · 18. Pengaturan Profil (normal, email belum verifikasi, modal hapus akun) · 19. Pengaturan Keamanan (2FA off, 2FA on + recovery codes tampil/sembunyi, modal setup QR/OTP/sukses, passkeys kosong/terisi, form tambah passkey, modal hapus passkey) · 20. Pengaturan Tampilan.

**5. Staf:**
21. **Dashboard Staf (`Panel Staff`)** — desktop & mobile: data normal, data kosong (0 reservasi/pendapatan/check-in/menunggu), tabel kosong, kamar penuh 100%, 0 kamar; mencakup sidebar Staf (Dashboard, Laporan Pendapatan, Reservasi) dan 2 tombol header (Laporan pendapatan, Kelola reservasi) · 22. Laporan Pendapatan (terisi, kosong, error) · 23. Kelola Reservasi (tabel desktop, kartu mobile, empty, sukses ubah status) · 24. Pengaturan (3 halaman).

**6. Admin:**
25. **Dashboard Admin (`Panel Admin`)** — sama seperti Dashboard Staf §6.1 namun badge "Panel Admin" dan sidebar Admin (tambah Kelola Kamar, Kelola Fasilitas, Kelola Pengguna) · 26. Laporan Pendapatan · 27. Kelola Reservasi (sama seperti staf) · 28. Kelola Kamar (tabel desktop, kartu mobile, filter aktif, empty filter, empty data, stat aktif, select status) · 29. Form Kamar (tambah, edit dengan foto, preview foto baru, error, tarif berubah) · 30. Kelola Fasilitas (terisi, kosong) · 31. Form Fasilitas (tambah, edit, error) · 32. Kelola Pengguna (terisi semua role, terverifikasi/belum, tombol hapus aktif/disabled, filter, kosong cocok, kosong data) · 33. Form Pengguna (tambah, edit, error).

**7. Modal/State global:** modal hapus akun, modal setup 2FA, modal hapus passkey, menu profil sidebar/mobile, toast, pagination.

---

## 11. Catatan Akurasi (hal yang ada di kode dan harus tercermin di Figma)

- Landing memakai HTML mandiri (tanpa layout app), bahasa Indonesia, `lang="id"`.
- Login & register memakai layout split hangat; halaman auth lain memakai kartu simple Flux dan **berbahasa Inggris**.
- Halaman Pengaturan (profil/keamanan/tampilan) memakai Flux default, berbahasa Inggris, dan punya ikon/tombol yang belum diselaraskan dengan palet hangat.
- Landing memoderasi ulasan? Form testimoni tampil publik tanpa login; error/sukses ditangani controller.
- Katalog hanya menampilkan kamar `available`; filter `guest_count` membatasi kapasitas; pencarian waktu memakai `RoomAvailability`.
- Halaman tamu menampilkan status reservasi mentah (bahasa Inggris) dalam pill abu; dashboard/admin memakai label Indonesia berwarna.
- Badge "Panel Admin/Staff" dinamis; menu sidebar dirender berdasarkan role.
- Pengguna yang belum login tetapi mengakses halaman 404 melihat header publik (bukan sidebar).
- Layout `auth/card`, `auth/split`, `app/header`, `app-logo-icon`, `placeholder-pattern`, dan override ikon Flux tidak tampil di alur aplikasi saat ini, tetapi tetap didokumentasikan agar tidak ada file yang terlewat.
