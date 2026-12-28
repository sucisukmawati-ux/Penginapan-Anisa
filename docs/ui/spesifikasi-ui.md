# Spesifikasi UI — Penginapan Anisa

Dokumen ini mendeskripsikan tata letak, warna, tipografi, komponen, dan state dari seluruh tampilan Blade view agar UI dapat dibuat ulang di Figma (melalui MCP Figma atau manual). Ditulis berdasarkan kode di `resources/views`, `resources/css/app.css`, dan `resources/js/app.js`.

> Untuk rincian lengkap **per peran (Tamu, Staf, Admin)** — matriks akses, navigasi, layar, state, alur, dan checklist frame Figma — lihat `docs/ui/tampilan-lengkap-per-role.md`.
>
> Untuk dokumen master yang mendata **seluruh 53 file view** satu per satu (termasuk layout tidak terpakai, komponen, override Flux, copy teks, pesan flash, state), lihat `docs/ui/semua-tampilan-lengkap.md`.

---

## 1. Ringkasan Aplikasi

Sistem booking penginapan dengan tiga kelompok pengguna:

| Peran | Halaman utama | Layout |
|---|---|---|
| Pengunjung (belum login) | Beranda, Cari Kamar, Detail Kamar, Login, Daftar | `landing.blade.php` (mandiri), `layouts.auth.login`, `layouts.auth.simple` |
| Tamu (guest, login) | Cari Kamar, Detail Kamar, Riwayat & Detail Reservasi, Pengaturan | `layouts.app` (sidebar) |
| Staf | Dashboard, Laporan Pendapatan, Kelola Reservasi | `layouts.app` (sidebar) |
| Admin | Semua halaman staf + Kelola Kamar, Kelola Fasilitas, Kelola Pengguna | `layouts.app` (sidebar) |

Stack UI: **Tailwind CSS v4**, **Livewire Flux** (`flux:*`), **Alpine.js**, Vite. Ikon memakai SVG inline (heroicons-style, stroke 1.8–2) dan ikon Flux (`finger-print`, `key`, `trash`, dll.).

Ada **dua bahasa visual** yang perlu direplikasi:

1. **Publik/Tamu (hangat, heritage)** — latar krem `#faf8f2`, hijau tua `#26332e`/`#31584a`, aksen emas `#f0c943`/`#b38a3a`, font serif `Playfair Display` untuk judul, sans `Plus Jakarta Sans`.
2. **Admin/Dashboard/Reservasi (modern netral)** — latar putih, teks `slate-*`, primer hijau `#26332e`, badge status berwarna (amber/sky/emerald/rose/violet), sudut membulat besar (`rounded-xl` s.d. `rounded-3xl`).

### 1.1 Daftar Semua Tampilan (Inventory 53 File View, 25 Layar)

| # | Tampilan (frame Figma) | File Blade | Route | Layout | Gaya |
|---|---|---|---|---|---|
| 1 | Beranda / Landing | `landing.blade.php` | `GET /` | HTML mandiri | Hangat |
| 2 | Cari Kamar | `rooms/index.blade.php` | `GET /kamar` | `layouts.app` | Hangat |
| 3 | Detail Kamar | `rooms/show.blade.php` | `GET /kamar/{slug}` | `layouts.app` | Hangat |
| 4 | Riwayat Reservasi | `reservations/index.blade.php` | `GET /reservasi` | `layouts.app` | Netral |
| 5 | Detail Reservasi | `reservations/show.blade.php` | `GET /reservasi/{id}` | `layouts.app` | Netral |
| 6 | Login | `pages/auth/login.blade.php` | `GET /login` | `layouts.auth.login` | Hangat split |
| 7 | Daftar | `pages/auth/register.blade.php` | `GET /register` | `layouts.auth.login` | Hangat split |
| 8 | Lupa Kata Sandi | `pages/auth/forgot-password.blade.php` | `GET /forgot-password` | `layouts.auth` (simple) | Flux default |
| 9 | Reset Kata Sandi | `pages/auth/reset-password.blade.php` | `GET /reset-password/{token}` | `layouts.auth` (simple) | Flux default |
| 10 | Konfirmasi Kata Sandi | `pages/auth/confirm-password.blade.php` | `GET /confirm-password` | `layouts.auth` (simple) | Flux default |
| 11 | Verifikasi Email | `pages/auth/verify-email.blade.php` | `GET /verify-email` | `layouts.auth` (simple) | Flux default |
| 12 | Tantangan 2FA | `pages/auth/two-factor-challenge.blade.php` | `GET /two-factor-challenge` | `layouts.auth` (simple) | Flux default |
| 13 | Dashboard | `dashboard.blade.php` | `GET /dashboard`, `/admin/dashboard` | `layouts.app` | Netral/gradient hijau |
| 14 | Kelola Reservasi | `admin/reservations.blade.php` | `GET /admin/reservasi` | `layouts.app` | Netral admin |
| 15 | Laporan Pendapatan | `admin/revenue-report.blade.php` | `GET /admin/laporan-pendapatan` | `layouts.app` | Netral admin |
| 16 | Kelola Pengguna (list) | `admin/users.blade.php` | `GET /admin/pengguna` | `layouts.app` | Netral admin |
| 17 | Form Pengguna (tambah/edit) | `admin/users/form.blade.php` | `GET /admin/pengguna/create`, `/…/{id}/edit` | `layouts.app` | Netral admin |
| 18 | Kelola Kamar (list) | `admin/rooms/index.blade.php` | `GET /admin/kamar` | `layouts.app` | Netral admin |
| 19 | Form Kamar (tambah/edit) | `admin/rooms/form.blade.php` | `GET /admin/kamar/create`, `/…/{id}/edit` | `layouts.app` | Netral admin |
| 20 | Kelola Fasilitas (list) | `admin/facilities/index.blade.php` | `GET /admin/fasilitas` | `layouts.app` | Netral admin |
| 21 | Form Fasilitas (tambah/edit) | `admin/facilities/form.blade.php` | `GET /admin/fasilitas/create`, `/…/{id}/edit` | `layouts.app` | Netral admin |
| 22 | Pengaturan Profil | `pages/settings/profile.blade.php` | `GET /settings/profile` | `layouts.app` | Flux default |
| 23 | Pengaturan Keamanan | `pages/settings/security.blade.php` | `GET /settings/security` | `layouts.app` | Flux default |
| 24 | Pengaturan Tampilan | `pages/settings/appearance.blade.php` | `GET /settings/appearance` | `layouts.app` | Flux default |
| 25 | 404 Halaman Tidak Ditemukan | `errors/404.blade.php` | error 404 | `layouts.app` | Hangat |
| 26 | Modal Hapus Akun | `pages/settings/delete-user-modal.blade.php` | (modal) | — | Flux default |
| 27 | Modal Setup 2FA | `pages/settings/two-factor-setup-modal.blade.php` | (modal) | — | Flux default |
| 28 | Kartu Recovery Codes | `pages/settings/two-factor/recovery-codes.blade.php` | (komponen) | — | Flux default |
| 29 | Modal Konfirmasi Hapus Passkey | `pages/settings/security.blade.php` | (modal) | — | Flux default |
| 30 | Tombol Verifikasi Passkey | `components/passkey-verify.blade.php` | (komponen) | — | Flux/outline |
| 31 | Form Registrasi Passkey | `components/passkey-registration.blade.php` | (komponen) | — | Flux |
| 32 | Header Auth | `components/auth-header.blade.php` | (komponen) | — | Hangat |
| 33 | Session Status | `components/auth-session-status.blade.php` | (komponen) | — | — |
| 34 | Menu Pengguna Desktop | `components/desktop-user-menu.blade.php` | (komponen) | — | Flux |
| 35 | Logo App (sidebar/brand) | `components/app-logo.blade.php` | (komponen) | — | — |
| 36 | Layout Auth Card | `layouts/auth/card.blade.php` | (tidak terpakai) | — | Starter kit |
| 37 | Layout Auth Split | `layouts/auth/split.blade.php` | (tidak terpakai) | — | Starter kit |
| 38 | Layout Header App | `layouts/app/header.blade.php` | (tidak terpakai) | — | Starter kit |
| — | `layouts/app.blade.php`, `layouts/app/sidebar.blade.php`, `layouts/auth/login.blade.php`, `layouts/auth/simple.blade.php`, `layouts/auth.blade.php`, `components/app-logo-icon`, `components/placeholder-pattern` | — | — | — | — |

---

## 2. Design Tokens

### 2.1 Warna — Palet Hangat (Landing, Katalog Kamar, Detail Kamar, Auth Login/Register, 404)

| Token | Nilai | Pemakaian |
|---|---|---|
| `bg-base` | `#faf8f2` | Latar halaman landing & auth |
| `bg-alt` | `#f1f4ef` | Latar section berselang-seling, pill lembut |
| `bg-alt-2` | `#eef1eb` | Latar section testimoni |
| `ink` | `#26332e` | Teks utama, latar footer/CTA gelap |
| `green` | `#31584a` | Hijau utama, tombol/heading aksen |
| `green-hover` | `#3d5148` | Hover tombol gelap |
| `ink-2` | `#342d1e` | Teks di atas kuning |
| `gold` | `#f0c943` | Tombol CTA utama, titik aksen |
| `gold-hover` | `#f7d96c` / `#e6bd36` | Hover tombol kuning (landing / katalog) |
| `gold-text` | `#b38a3a` | Eyebrow text di auth |
| `accent-warm` | `#a76f54`, `#c28a55` | Garis aksen, bintang testimoni, eyebrow detail kamar |
| `muted` | `#66736b` | Teks sekunder |
| `muted-2` | `#59665e` / `#788276` / `#7a8075` / `#566158` | Label form, helper text |
| `border` | `#e2e7df`, `#e6e9e2`, `#d8ddd5` | Garis kartu, divider, border input |
| `border-auth` | `#e3ddcd` | Border input login/register |
| `input-bg-auth` | `#fbfaf7` | Latar input login/register |
| `cream` | `#fbf6e7` | Aksen sudut kartu auth |
| `hero-overlay` | `#172b24` (85% → 55% → 15%) | Gradient hero landing |
| `danger` | `#dc2626` / `rose-700` | Error validasi |

### 2.2 Warna — Palet Netral/Admin (Dashboard, Reservasi, Admin, Pengaturan, Auth Default Flux)

- Teks: `slate-900` (judul), `slate-600`/`slate-500` (sekunder), `slate-400` (hint).
- Latar: `white`, `slate-50` (tile/thead/tabel), `slate-100` (badge netral).
- Border: `slate-200`, `slate-100` (divider).
- Primer tombol: `#26332e` (hover `#31584a`).
- Fokus: `#31584a` / `emerald-500` (admin reservations).
- Tone status:

| Tone | Badge | Dot / Bar |
|---|---|---|
| Amber | `bg-amber-50 text-amber-700 ring-amber-200` | `bg-amber-500` |
| Sky | `bg-sky-50 text-sky-700 ring-sky-200` | `bg-sky-500` |
| Emerald | `bg-emerald-50 text-emerald-700 ring-emerald-200` | `bg-emerald-500` |
| Slate | `bg-slate-100 text-slate-700 ring-slate-200` | `bg-slate-400` |
| Rose | `bg-rose-50 text-rose-700 ring-rose-200` | `bg-rose-500` |
| Violet | `bg-violet-50 text-violet-700 ring-violet-200` | — |

### 2.3 Tipografi

| Peran | Font | Ukuran/contoh |
|---|---|---|
| Default app | `Instrument Sans` (via `--font-sans` di `app.css`) | `text-sm`, `text-base` |
| Publik & auth | `Plus Jakarta Sans` (`--font-sans`) | body, label, tombol |
| Judul serif publik & auth | `Playfair Display` (`--font-serif`) | Hero landing `text-4xl lg:text-7xl font-medium`; judul section `text-3xl sm:text-4xl font-medium`; auth `text-[1.45rem] sm:text-[1.65rem] font-medium leading-[1.12]` |
| H1 admin | Default sans | `text-2xl sm:text-3xl font-black tracking-tight text-slate-900` |
| H1 dashboard | Default sans | `text-xl sm:text-2xl font-bold` |
| Eyebrow | Sans uppercase | `text-[10px]–text-xs font-semibold tracking-[0.16em]–[0.2em]` |
| Label form hangat | Sans | `text-xs font-semibold text-[#59665e]` / `text-[#46554d]` |
| Label form auth | Sans | `0.7rem`, `font-weight 600`, `#4d5a50` |
| Angka besar (stat) | Sans | `text-xl`–`text-2xl font-extrabold tracking-tight` |
| Quote/kutipan | Serif | `font-serif text-[5.5rem]` dekoratif |

### 2.4 Radius, Shadow, Spacing

- Radius umum: input `rounded-xl` (publik) / `rounded-lg` (admin) / `0.7rem` (auth); tombol pill `rounded-full`; kartu `rounded-xl`–`rounded-3xl`; kartu list reservasi `rounded-[1.5rem]`/`rounded-[2rem]`; hero image `rounded-2xl`–`rounded-3xl`.
- Shadow: kartu `shadow-sm`; kartu hero/form landing `shadow-2xl shadow-[#172b24]/15` atau `shadow-[#26332e]/10`; tombol kuning `shadow-md shadow-[#c69c20]/25`; auth panel `shadow-2xl shadow-[#26332e]/10`.
- Background dekoratif: blob blur (`blur-2xl`/`blur-3xl`) kuning `#f5df8b/35`, `#f8eab9/45`, emas `#f0c943/20`, coklat `#c28a55/20`, hijau `#31584a/5`; dot grid auth `radial-gradient(#ffffff 1px, transparent 1px) 22px`.
- Container: landing `max-w-7xl px-5 sm:px-8`; app guest `max-w-7xl` / detail kamar `max-w-6xl`; admin `max-w-7xl`; form admin `max-w-4xl` (kamar), `max-w-3xl` (pengguna), `max-w-2xl` (fasilitas); auth login `max-w-4xl`, form kolom `max-w-[330px]`; auth simple `max-w-md`; hero landing `min-h-[500px] sm:min-h-[570px] lg:min-h-[620px]`.
- Breakpoint Tailwind: `sm 640`, `md 768`, `lg 1024`, `xl 1280`.

---

## 3. Layout Global

### 3.1 Landing (`resources/views/landing.blade.php`) — HTML mandiri

Urutan section dari atas ke bawah:

1. **Navbar mengambang** (`absolute inset-x-4 top-4 sm:inset-x-8 sm:top-7`, `rounded-full`, `bg-[#26332e]/65 backdrop-blur-md border-white/15`, tinggi min `5rem`):
   - Kiri: logo bulat `logo_anisa.jpeg` (`h-10 w-10 rounded-full`) + nama "Penginapan Anisa" (`text-lg tracking-[0.02em]`) + sub "Istirahat dengan hangat" (`text-[8px] uppercase tracking-[0.2em] text-white/75`).
   - Tengah (mobile baris kedua, desktop inline): link "Tentang", "Kamar", "Fasilitas", "Testimoni" (`text-[10px] sm:text-[11px] uppercase tracking-[0.12em]`, garis bawah animasi `#a76f54`).
   - Kanan: "Login"/"Logout" (`text-xs`) + tombol "Booking" pill gelap `rounded-full bg-[#26332e] px-5/6 uppercase tracking-[0.14em]`, `min-h-11 sm:min-h-12`.
2. **Hero**: gambar `hiro2.jpg` full-bleed `object-cover`, overlay gradient kiri `#172b24/85 → /55 → /15`, konten kiri tengah vertikal berpadding `pt-32 pb-20`:
   - Badge pill: titik kuning `#f0c943` + "Kamar kipas angin & AC".
   - H1 serif 2 baris: "Istirahat nyaman,\nbooking lebih mudah."
   - Paragraf `max-w-lg text-sm sm:text-base text-white/90`.
   - Tombol kuning "Cari kamar ↓" (`rounded-full bg-[#f0c943] text-[#342d1e] font-bold`).
3. **Form pencarian** (`id="cari-kamar"`, `-mt-20 sm:-mt-24` menumpuk hero, kartu putih `rounded-2xl shadow-2xl p-4 sm:p-5`):
   - Header form: eyebrow "Mulai rencanakan istirahat Anda", h2 "Cari kamar", pill kanan "Penginapan Anisa" (`bg-[#f1f4ef] text-[#31584a]`).
   - Grid field: `md:grid-cols-2 lg:grid-cols-[1.05fr_1.2fr_1fr_0.7fr_0.7fr_0.7fr_auto]` — Tipe kamar (select), Tanggal & waktu mulai (datetime-local, default +1 jam), Durasi sewa (select: 3 jam / Setengah hari (12 jam) / Menginap), Jumlah malam (muncul hanya jika overnight), Jumlah tamu, Jumlah kamar, tombol hijau "⌕ Cari" (`bg-[#31584a] rounded-xl`).
   - Helper text kecil di bawah.
4. **Tentang** (`#tentang`, latar `#faf8f2`, grid `md:grid-cols-[1.05fr_0.95fr]`):
   - Kiri: foto `kamar2.jpeg` `rounded-2xl h-[260px] sm:h-[360px]` + pill overlay "Tempat untuk beristirahat".
   - Kanan: eyebrow, h2 serif hijau "Sederhana dalam gaya, istimewa dalam rasa.", paragraf, link garis bawah "Kenali tempat kami", statistik 2 kolom (jumlah kamar tersedia + jumlah tipe kamar) dengan border atas.
5. **CTA band** (latar `#f1f4ef`): teks kiri ("Waktu untuk diri sendiri" / "Lepaskan lelah. Nikmati momen." + tombol pill gelap "Lihat pilihan kamar"), foto kanan `halaman2.jpg`.
6. **Pilihan kamar** (`#kamar`): header (eyebrow "Pilihan kamar", h2 serif "Temukan ruang Anda.", link "Semua kamar"); grid 2 kolom kartu tipe kamar: foto `h-[260px] sm:h-[360px] rounded-2xl`, pill kiri-atas "N kamar tersedia", judul serif, deskripsi, harga "Mulai Rp X / malam", tombol outline pill "Pilih kamar".
7. **Fitur/keunggulan** (`#fitur`, latar `#f1f4ef`, border-y): 3 kartu `rounded-2xl border bg-white/70 p-5` bernomor "01 / Durasi", "02 / Tipe kamar", "03 / Reservasi", judul serif, deskripsi.
8. **Informasi booking/tarif** (`#booking`): header + grid 2 kartu tarif `border-t-2 border-[#31584a] rounded-2xl bg-white p-5/6`: nama tipe, jumlah kamar tersedia, 3 baris tarif (3 jam / Setengah hari / Menginap) dengan divider; tombol gelap "Cek ketersediaan kamar".
9. **Testimoni** (`#testimoni`, latar `#eef1eb` dengan blob dekoratif): kartu besar `rounded-3xl bg-[#faf8f2] p-5 sm:p-8`:
   - Header kiri (eyebrow dengan garis pendek `#c28a55`, h2 serif "Pengalaman para tamu.") + kartu ringkasan rating kanan (angka rata-rata serif `text-4xl`, bintang ★/#c28a55, jumlah penilaian, pill "N ulasan tamu").
   - `<details>` "Tulis ulasan": summary pill outline dengan ikon pensil + tombol "+"; isi form: Nama (input), Rating (5 bintang interaktif, hover/checked `#c28a55`), Ulasan (textarea, counter `0 / 1000 karakter`), info kiri + tombol hijau "Kirim ulasan →"; banner sukses emerald.
   - Header carousel "Cerita dari tamu" + tombol "Jeda otomatis".
   - Carousel horizontal kartu testimoni (`w-[min(86vw,23rem)] rounded-2xl border bg-white p-5`): avatar inisial lingkaran gradient hijau, nama, tanggal uppercase, baris bintang, kutipan `line-clamp-4`, tanda kutip serif besar dekoratif. Kosong: kartu dashed dengan ikon chat.
10. **Footer** (`bg-[#26332e] text-white`, grid `lg:grid-cols-2 min-h-[420px]`):
    - Kiri: h2 "Ada yang ingin ditanyakan?", paragraf `text-white/50`, 3 kolom link (Jelajahi, Reservasi, Media sosial) `text-[10px] text-white/45`.
    - Kanan: foto `fotodepan.jpg` dalam kartu `rounded-3xl border-white/10` dengan caption "Suasana Penginapan / Penginapan Anisa", baris copyright + "ANISA".
- **Animasi**: scroll-reveal `IntersectionObserver` (fade + naik + scale, delay bertingkat 90 ms; dinonaktifkan untuk `prefers-reduced-motion`); carousel auto-scroll; counter karakter textarea; `[data-duration-select]` menampilkan field `[data-nights-field]`.

### 3.2 Layout Aplikasi (`layouts/app.blade.php` → `layouts/app/sidebar.blade.php`)

- **Jika user login**:
  - `flux:sidebar` (desktop `lg`, lebar `15rem`, padding `0.75rem`, latar `bg-zinc-50`, border kanan `zinc-200`; mode gelap `bg-zinc-900`).
  - Header sidebar: logo `logo_anisa.jpeg` (`size-8 rounded-md`) + nama app.
  - Grup "MENU PENGINAPAN" (label uppercase `0.6875rem`, tracking `0.08em`, warna `#8b938a`; item tinggi `2.125rem`, teks `0.8125rem` medium):
    - Admin/Staf: Dashboard, Laporan Pendapatan; Admin: Kelola Kamar, Kelola Fasilitas, Kelola Pengguna; Admin/Staf: Reservasi.
    - Tamu: Beranda, Cari Kamar, Reservasi Saya.
  - Bawah: menu profil pengguna (`x-desktop-user-menu`): avatar + nama + email, "Settings", "Log out".
  - **Mobile**: `flux:header` dengan tombol hamburger, profil inisial di kanan, dropdown menu (profil, Settings, Log out).
  - Konten dibungkus `flux:main` dari `app.blade.php`.
- **Jika belum login** (mis. halaman 404 / route publik memakai layout app):
  - Header sticky putih `border-b border-[#e2e7df] bg-white/95 backdrop-blur`: logo bulat + "Penginapan Anisa", link "Cari kamar", tombol pill outline "Masuk".
- Catatan: class `dark` selalu ada di `<html>` sidebar tetapi warna dasar halaman putih; layout ini punya mode gelap zinc untuk area sidebar/konten.

### 3.3 Layout Auth

- **`layouts/auth/login.blade.php`** (dipakai `pages/auth/login` & `register`) — split screen premium:
  - Latar `#faf8f2` dengan blob blur kiri-atas kuning & kanan-bawah krem, cincin besar tengah `border-[#e9dfc8]/60`.
  - Kartu utama `max-w-4xl rounded-[1.5rem] border-[#e9e1cf] bg-white shadow-2xl grid lg:grid-cols-[1.04fr_0.96fr]`.
  - **Panel kiri** (gradient gelap `#26332e → #223029 → #1b2822`, `p-4 sm:p-5 lg:p-6`, teks putih): blob dekoratif emas/coklat, pola dot opacity 6%; atas: logo bulat + "Penginapan Anisa" + sub "Istirahat dengan hangat" (emas); tengah: foto `tampak_depan_login.png` dalam bingkai `rounded-2xl border-white/15 bg-white/5 p-1.5` (hover zoom 1.03); bawah foto: garis emas + "PENGINAPAN ANISA", quote serif "Istirahat hangat, suasana seperti rumah.", 2 pill fitur ("Kamar Kipas Angin & AC", "Reservasi Online"); paling bawah: copyright + "ANISA".
  - **Panel kanan** (putih, `px-4 sm:px-7 lg:px-10`): aksen sudut kanan-atas `bg-[#fbf6e7] rounded-bl-[3.5rem]`; konten form `max-w-[330px]`; override `.auth-login-panel`: accent `#31584a`, input `min-h 2.5rem`, `rounded 0.7rem`, border `#e3ddcd`, bg `#fbfaf7`, font `0.75rem`, radius fokus `0 0 0 4px rgba(49,88,74,.12)`, invalid merah; label `0.7rem #4d5a50`; passkey button outline; divider "Atau masuk dengan email" `0.5rem` tracking `0.16em`.
- **`layouts/auth/simple.blade.php`** (dipakai `layouts/auth.blade.php` default): latar putih, blob kuning lembut, kartu `max-w-md rounded-3xl border-[#f0e7ce] bg-white p-5 sm:p-8 shadow-xl`, logo + nama aplikasi di atas, slot gap-5.
- **`layouts/auth/card.blade.php`** & **`layouts/auth/split.blade.php`**: layout bawaan Flux/Laravel starter kit (card centered / split gelap + quote) — belum dipakai halaman kustom mana pun saat ini.

### 3.4 Halaman Pengaturan (`pages/settings/*`) — via sidebar "Settings"

Semua halaman diawali `partials/settings-heading`: heading "Settings" (`text-xl`), subheading "Manage your profile and account settings", separator tipis. Layout (`settings/layout.blade.php`): 2 kolom (`max-md` bertumpuk) — navigasi kiri `w-[220px]` (`flux:navlist`: Profile, Security, Appearance) + separator mobile; kanan heading/subheading halaman + konten `max-w-lg`.

**3.4.1 Profil (`profile.blade.php`)**
- Heading "Profile", subheading "Update your name and email address".
- Form "Nama" (input teks) dan "Email" (input email) dengan label di atas, jarak vertikal `space-y-6`.
- Jika email belum terverifikasi: teks "Your email address is unverified." + link "Click here to re-send the verification email."; pesan sukses hijau setelah kirim ulang.
- Tombol primary "Save" (`w-full` di dalam wrapper).
- Bagian **Delete account** (`delete-user-form`): heading + subheading "Delete your account and all of its resources", tombol danger "Delete account" → membuka modal `confirm-user-deletion`.
- **Modal hapus akun** (`delete-user-modal`, `max-w-lg`): judul "Are you sure you want to delete your account?", subjudul peringatan permanen, input Password (viewable), footer kanan: "Cancel" (filled) + "Delete account" (danger).

**3.4.2 Keamanan (`security.blade.php`)**
- Heading "Update password", subheading "Ensure your account is using a long, random password to stay secure".
- Form: Current password, New password, Confirm password (semua input password dengan ikon mata/viewable), tombol primary "Save".
- Bagian **Two-factor authentication** (jika diaktifkan):
  - Jika 2FA aktif: teks penjelasan, tombol danger "Disable 2FA", kartu **2FA recovery codes** (`recovery-codes.blade.php`): kartu `rounded-xl border shadow-sm`, ikon gembok + heading "2FA recovery codes", deskripsi, tombol primary "View recovery codes" (ikon mata) ↔ "Hide recovery codes" (ikon mata dicoret) + tombol "Regenerate codes" (ikon refresh, hanya saat tampil); daftar kode `font-mono text-sm` dalam kotak `bg-zinc-100 rounded-lg p-4` per baris, catatan tiap kode sekali pakai.
  - Jika 2FA nonaktif: teks penjelasan, tombol primary "Enable 2FA" → membuka **modal setup 2FA** (`two-factor-setup-modal`, `max-w-md`): ikon QR dekoratif bulat di atas, judul + deskripsi, QR code asli dalam kotak `w-64 aspect-square` (skeleton loading), tombol primary "Continue" full-width, divider "or, enter the code manually", input readonly berisi setup key + tombol copy (ikon dokumen → ikon centang hijau); langkah verifikasi menampilkan 6 kotak OTP (`flux:otp`), tombol "Back" outline + "Confirm" primary; langkah selesai menampilkan heading "Two-factor authentication enabled" + tombol "Close".
- Bagian **Passkeys** (jika diaktifkan):
  - Heading "Passkeys", subheading "Manage your passkeys for passwordless sign-in".
  - Kotak daftar `rounded-lg border overflow-hidden`: tiap baris `p-4 flex justify-between` — kiri ikon kunci dalam kotak `size-10 rounded-xl bg-zinc-100`, nama passkey + badge authenticator (`flux:badge`), teks kecil "Added … / Last used …"; kanan tombol ghost ikon trash merah.
  - Empty state `p-8 text-center`: kotak ikon kunci `size-14 rounded-2xl`, teks "No passkeys yet" + deskripsi.
  - Di bawah daftar: komponen **passkey-registration**:
    - Jika browser tidak mendukung: teks "Passkeys are not supported in this browser."
    - Jika mendukung: tombol primary "Add passkey" (ikon plus) → form kartu `rounded-lg border bg-zinc-50 p-4`: input "Passkey name" (nilai default dari user-agent, mis. "Chrome on Windows"), helper nama, tombol "Register passkey"/"Registering..." + "Cancel" (ghost).
  - **Modal hapus passkey** (`flux:modal` `max-w-md`, `wire:model="showDeleteModal"`): heading "Remove passkey", teks konfirmasi berisi nama passkey, footer kanan: "Cancel" (outline) + "Remove passkey" (danger).

**3.4.3 Tampilan (`appearance.blade.php`)**
- Heading "Appearance", subheading "Update the appearance settings for your account".
- Segmented radio group 3 opsi berikon: "Light" (sun), "Dark" (moon), "System" (computer-desktop).
- Semua teks dalam bahasa Inggris bawaan Flux; komponen mengikuti tema Flux (light/dark).

---

## 4. Halaman Publik & Tamu

### 4.1 Beranda
Lihat bagian 3.1. File: `resources/views/landing.blade.php`. Route: `GET /`.

### 4.2 Cari Kamar (`rooms/index.blade.php`) — `GET /kamar`

Layout app (sidebar jika login / header publik jika belum).

1. **Header hero hijau**: kartu `rounded-3xl bg-[#31584a] p-6 sm:p-8 text-white shadow-lg`, layout `lg:flex-row lg:items-end lg:justify-between`:
   - Kiri: back link "← Beranda" (`text-white/75`), eyebrow kuning "Penginapan Anisa" (`#f0d978`, uppercase `0.18em`), H1 "Temukan kamar yang pas" (`text-3xl sm:text-4xl font-bold`), deskripsi `text-white/80`.
   - Kanan: kartu transparan `rounded-2xl border-white/15 bg-white/10 px-5 py-4 backdrop-blur-sm`: "Pilihan sewa fleksibel" / "3 jam · Setengah hari · Menginap".
2. **Form filter**: kartu putih `rounded-2xl border-[#e2e7df] p-4 sm:p-5 shadow-sm`, grid `sm:grid-cols-2 lg:grid-cols-[1fr_1.2fr_1fr_0.7fr_0.7fr_0.7fr_auto]`:
   - Field: Tipe kamar (select), Tanggal & waktu mulai, Durasi sewa (select), Jumlah malam (kondisional overnight), Jumlah tamu, Jumlah kamar.
   - Input `min-h-12 rounded-xl border-[#dfe5dd] px-3.5 text-sm`, fokus `border-[#31584a] ring-2 ring-[#31584a]/15`.
   - Tombol "Cari kamar" kuning `min-h-12 rounded-xl bg-[#f0c943] font-bold text-[#342d1e]`.
3. **Baris hasil**: eyebrow "Pilihan tersedia", H2 "N kamar ditemukan" + link kanan "Hapus filter" (jika filter aktif).
4. **Grid kartu kamar**: `grid-cols-2 gap-3 sm:grid-cols-3 xl:grid-cols-4`:
   - Kartu `rounded-2xl border-[#e2e7df] bg-white shadow-sm hover:shadow-lg`: foto `aspect-[4/3]` dengan badge status pill putih kiri-atas ("Tersedia", teks hijau `#31584a`) dan hover zoom 1.03.
   - Body `p-3`: nama kamar (bold, line-clamp-2), lantai (`text-[10px] text-[#66736b]`), badge tipe pill (`bg-[#f1f4ef] text-[#31584a]`: AC / Kipas), deskripsi `line-clamp-2 text-xs`, divider, harga (label durasi terpilih + nominal `text-base font-extrabold`), tombol "Pilih kamar" (`rounded-lg bg-[#31584a] text-xs font-bold text-white`).
   - Empty state: kartu dashed `col-span-full p-10 text-center`, judul sesuai konteks pencarian, deskripsi, tombol hijau "Lihat semua kamar".

### 4.3 Detail Kamar (`rooms/show.blade.php`) — `GET /kamar/{slug}`

Layout app, container `max-w-6xl`.

- Back link "← Kembali ke daftar kamar".
- Grid `lg:grid-cols-[1.15fr_0.85fr] gap-4 lg:gap-5`:
  - **Kolom kiri**:
    - Foto `rounded-2xl sm:rounded-3xl h-44 sm:h-52 lg:h-60 object-cover object-[center_65%]` + overlay gradient bawah `#18231f/45` + badge pill kiri-bawah `bg-[#26332e]/70 border-white/30 backdrop-blur` ("Kamar ber-AC" / "Kamar kipas angin").
    - Kartu info `rounded-2xl sm:rounded-3xl border-neutral-200 p-4 sm:p-5`:
      - Eyebrow "Penginapan Anisa · Lantai X" (`text-neutral-500 uppercase 0.18em`), H1 serif `text-2xl sm:text-3xl text-neutral-900`, badge status outline kanan ("Tersedia").
      - Deskripsi dalam kotak `rounded-xl border-neutral-200 bg-neutral-50 p-3`.
      - 2 sub-kartu (`md:grid-cols-2`): **Tarif kamar** (3 baris 3 jam / Setengah hari (12 jam) / Menginap (per malam) dengan divider), **Jadwal kamar yang sudah dipesan** (daftar tile `rounded-lg bg-neutral-50` berisi tanggal + jam mulai–selesai; atau teks "Belum ada jadwal pemesanan mendatang...").
  - **Kolom kanan (sticky `lg:sticky lg:top-6`)**: kartu form reservasi `rounded-2xl sm:rounded-3xl border-[#e2e7df] bg-white p-4 sm:p-5 shadow-sm`:
    - Eyebrow "Reservasi" warna `#a76f54`, H2 serif "Pesan kamar ini".
    - Field: Nama tamu, Nomor telepon, Durasi sewa (select), Tanggal dan waktu mulai (datetime-local + helper check-in 14.00), Jumlah malam (muncul jika overnight + helper check-out 12.00), Catatan (textarea opsional).
    - Input `min-h-10 rounded-xl border-[#d8ddd5] focus:border-[#31584a] focus:ring-2`.
    - Tombol full-width pill gelap "Lanjutkan Reservasi" (`bg-[#26332e] hover:bg-[#3d5148]`).
- Halaman 404 kustom (`errors/404.blade.php`): layout app, angka serif raksasa "404" `#d9cdb8`, judul serif "Kamar tidak ditemukan", deskripsi, 2 tombol pill ("Lihat daftar kamar" hijau, "Kembali ke beranda" outline).

### 4.4 Riwayat Reservasi (`reservations/index.blade.php`) — `GET /reservasi`

Layout app, konten full width, gap-6.

- Header: eyebrow amber "Reservasi" (`uppercase tracking-[0.2em]`), H1 "Riwayat Reservasi" (`text-3xl font-black slate-900`), tombol kanan pill outline "Cari kamar".
- Daftar kartu `space-y-4`: kartu `rounded-[1.5rem] border-slate-200 bg-white p-5 shadow-sm`, baris `md:flex-row md:items-center md:justify-between`: kiri nama kamar (bold) + baris jadwal `dd M Y H:i - dd M Y H:i · durasi` (`text-slate-500`); kanan badge status pill `bg-slate-100 text-slate-700 uppercase` + tombol pill gelap "Detail".
- Empty state: kartu dashed `rounded-2xl p-10 text-center` "Belum ada reservasi yang dibuat."

### 4.5 Detail Reservasi (`reservations/show.blade.php`) — `GET /reservasi/{id}`

Kartu utama `rounded-[2rem] border-slate-200 bg-white p-6 shadow-sm`:

- Header: eyebrow amber "Reservasi", H1 nama kamar, badge status pill kanan.
- Alert error rose (jika ada `session('error')`).
- Grid 4 tile `md:grid-cols-2 xl:grid-cols-4`: Check-in, Check-out, Durasi, Total — masing-masing `rounded-2xl bg-slate-50 p-4` dengan label uppercase kecil `slate-500` dan nilai `text-lg font-bold`.
- Grid 2 kartu `lg:grid-cols-2`: **Detail pembayaran** (`rounded-2xl border bg-slate-50 p-5`, dl 3 baris: status pembayaran, Order ID, Metode) dan **Catatan**.
- Aksi: tombol amber pill "Bayar sekarang"/"Coba bayar lagi" + helper "Pembayaran aman diproses melalui Midtrans."; tombol outline rose pill "Batalkan reservasi".

### 4.6 Auth Login (`pages/auth/login.blade.php`) & Register (`register.blade.php`)

Keduanya memakai `layouts/auth/login`.

- **Login**:
  - Eyebrow emas "Selamat datang kembali", H1 serif "Masuk ke akun Anda", deskripsi.
  - Session status hijau.
  - Tombol Google outline: logo Google SVG + "Masuk dengan Google" (`min-h-10 rounded-[0.7rem] border-[#e3ddcd] bg-white`).
  - Tombol passkey Flux (outline, ikon fingerprint) + divider "Atau masuk dengan email".
  - Form: Alamat email, Kata sandi (dengan link "Lupa kata sandi?" di kanan label), checkbox "Ingat saya", tombol kuning gradient penuh "Masuk" (`from-[#f4d257] to-[#ecc038] border-[#e1b82e] text-[#342d1e] font-bold rounded-[0.7rem] min-h-10 shadow-md`).
  - Footer teks "Belum punya akun? Daftar sebagai tamu".
- **Register**:
  - Eyebrow "Mulai menginap", H1 "Daftar akun tamu", deskripsi.
  - Form: Nama lengkap, Alamat email, Nomor WhatsApp (opsional), Kata sandi, Ulangi kata sandi; tombol kuning "Daftar"; footer "Sudah punya akun? Masuk".
### 4.7 Halaman Auth Lain (Layout Simple + Komponen Flux, Bahasa Inggris)

Semua memakai `x-layouts::auth` → `layouts/auth/simple.blade.php`: latar putih, dua blob kuning blur di sudut, kartu `max-w-md rounded-3xl border-[#f0e7ce] bg-white p-5 sm:p-8 shadow-xl`, logo bulat `logo_anisa.jpeg` `size-14 rounded-2xl` dalam kotak krem + nama app `text-[#76601e]`, konten `flex flex-col gap-5`. Header memakai `components/auth-header`: judul heading `xl` `#342d1e` rata tengah + subjudul `#817b6e`; status sesi hijau (`components/auth-session-status`). Komponen input/tombol memakai gaya default Flux (accent netral gelap).

**4.7.1 Lupa Kata Sandi (`forgot-password.blade.php`)**
- Header: "Forgot password" / "Enter your email to receive a password reset link".
- Form `gap-6`: input "Email address" (placeholder `email@example.com`), tombol primary full-width "Email password reset link".
- Link bawah rata tengah `text-sm text-zinc-400`: "Or, return to log in".

**4.7.2 Reset Kata Sandi (`reset-password.blade.php`)**
- Header: "Reset password" / "Please enter your new password below".
- Form `gap-6`: input "Email" (terisi dari query), "Password" (viewable), "Confirm password" (viewable); tombol primary full-width "Reset password".

**4.7.3 Konfirmasi Kata Sandi (`confirm-password.blade.php`)**
- Header: "Confirm password" / "This is a secure area of the application. Please confirm your password before continuing."
- Tombol passkey (komponen `passkey-verify`): outline full-width ikon fingerprint "Confirm with passkey", teks loading "Confirming...", error merah di bawah; divider "Or confirm with password".
- Form: input "Password" (viewable) + tombol primary full-width "Confirm".

**4.7.4 Verifikasi Email (`verify-email.blade.php`)**
- Tanpa header komponen; teks tengah "Please verify your email address by clicking on the link we just emailed to you."
- Pesan hijau jika link baru dikirim.
- Dua tombol bertumpuk di tengah: primary "Resend verification email", ghost "Log out".

**4.7.5 Tantangan 2FA (`two-factor-challenge.blade.php`)**
- Dua state header: (a) "Authentication code" / "Enter the authentication code provided by your authenticator application."; (b) "Recovery code" / "Please confirm access to your account by entering one of your emergency recovery codes."
- Form: 6 kotak OTP (`flux:otp length=6`, auto-focus) atau input teks recovery code; tombol primary full-width "Continue".
- Link bawah rata tengah: "or you can login using a recovery code" ↔ "login using an authentication code" (toggle teks bergaris bawah).

### 4.8 Komponen Pendukung Auth & Navigasi

- `passkey-verify`: wrapper `x-data` mendeteksi dukungan WebAuthn; `x-if supported` menampilkan tombol outline `auth-passkey-button` + divider teks uppercase kecil (separator bisa dikustomisasi, mis. "Atau masuk dengan email"); pesan error merah.
- `auth-header` / `auth-session-status` / `desktop-user-menu` / `app-logo`: lihat tabel komponen (§6) dan layout sidebar (§3.2).
- `layouts/auth/card.blade.php` (kartu putih `max-w-md`, logo Flux) dan `layouts/auth/split.blade.php` (panel kiri gelap + kutipan acak Laravel) adalah sisa starter kit, **tidak dipakai** halaman mana pun saat ini.
- `layouts/app/header.blade.php` (header atas dengan navbar Dashboard/Search/Repository/Documentation + sidebar mobile) juga **tidak dipakai**; sidebar aktif memakai `layouts/app/sidebar.blade.php`.

---

## 5. Dashboard & Area Admin

Semua memakai layout sidebar. Pola header admin yang konsisten:

```
[pill badge amber: ADMIN / OPERASIONAL / KEUANGAN]     [tombol aksi kanan]
H1 (text-2xl sm:text-3xl font-black text-slate-900)
Subjudul (text-sm text-slate-500)
```

### 5.1 Dashboard (`dashboard.blade.php`) — `GET /dashboard`

- **Header gradient**: `rounded-3xl bg-gradient-to-br from-[#1f2b26] via-[#26332e] to-[#31584a] px-5 py-4 sm:px-6 sm:py-5 text-white shadow-xl` + blob emerald/amber blur:
  - Badge "Panel Admin/Staff" (dot emerald) + pill tanggal (`l, d F Y`).
  - H1 "Dashboard", salam "Selamat datang kembali, {nama}...".
  - Kanan: tombol kaca "Laporan pendapatan" (ikon chart) dan tombol putih "Kelola reservasi →"; teks kecil "Tingkat keterisian kamar X%".
- **4 kartu statistik** (`grid sm:grid-cols-2 xl:grid-cols-4 gap-2.5`, `rounded-2xl border p-3.5 sm:p-4 shadow-sm hover:-translate-y-0.5`):
  1. Pendapatan lunas bulan ini — gradient emerald lembut, ikon kartu emerald solid `size-9 rounded-xl`.
  2. Kamar tersedia — putih, ikon sky `bg-sky-50 text-sky-700 ring-sky-100`.
  3. Check-in hari ini — ikon violet.
  4. Reservasi menunggu — ikon amber.
  - Struktur: label `text-xs slate-500`, nilai `text-xl font-extrabold`, hint `text-[11px]`.
- **Konten grid** `xl:grid-cols-[1.55fr_0.85fr] gap-3`:
  - Kiri: kartu tabel **Reservasi terbaru** (`rounded-2xl border bg-white`): header (judul + sub + link pill "Lihat semua →"), tabel 4 kolom (Tamu dengan avatar inisial lingkaran gradient emerald, Kamar dengan dot slate, Jadwal "Masuk/Keluar", Status badge pill ber-dot), empty state ikon kalender.
  - Kanan: 
    - Kartu **Ketersediaan kamar**: 2 baris progress (Kamar Kipas Angin amber, Kamar AC sky) dengan ikon dalam kotak tone, teks "x / y tersedia", progress bar `h-2 rounded-full bg-slate-100` berisi `bg-amber-500`/`bg-sky-500`; daftar **Per lantai** (nama lantai, "x AC · y kipas", "avail/total tersedia").
    - Kartu gradient gelap: "Reservasi dibuat bulan ini", angka besar, ikon kalender dalam kotak kaca.

### 5.2 Kelola Reservasi (`admin/reservations.blade.php`) — `GET /admin/reservasi`

- Header: badge amber "Operasional", H1 "Kelola Reservasi", subjudul, pill kanan "N reservasi".
- Alert sukses emerald.
- Tabel desktop (`hidden xl:block`) dalam kartu `rounded-2xl border-slate-200 shadow-sm`: kolom **Tamu & kamar** (22%), **Jadwal** (24%), **Total** (11%, rata kanan), **Status** (12%), **Pembayaran** (12%), **Ubah status** (19%). Header tabel `bg-slate-50 text-xs uppercase text-slate-500`; baris hover `slate-50/70`.
  - Badge status & pembayaran pill ring-inset sesuai tone (lihat tabel tone).
  - Form ubah status: select `min-h-8 rounded-lg` + tombol "Simpan" `bg-[#26332e] text-[10px]`.
- Tampilan mobile (`xl:hidden`): kartu artikel per reservasi: nama + kamar, total kanan bold, grid 2 kolom (Jadwal full-width, Status, Pembayaran), form select + Simpan.
- Pagination di bawah kartu.

### 5.3 Laporan Pendapatan (`admin/revenue-report.blade.php`) — `GET /admin/laporan-pendapatan`

- Header: badge "Keuangan", H1 "Laporan Pendapatan", subjudul, tombol kanan emerald outline "Unduh CSV" (ikon download).
- Alert error rose (jika validasi gagal).
- Form filter kartu `rounded-xl border p-3`: grid `sm:grid-cols-2 lg:grid-cols-[1fr_1fr_1fr_auto]`: Dari tanggal, Sampai tanggal, Kelompokkan (Per hari/Per bulan), tombol "Tampilkan" gelap + "Reset" outline; helper "CSV dapat dibuka langsung menggunakan Microsoft Excel."
- Ringkasan: kartu lebar emerald (`sm:col-span-2`) "Total pendapatan pada periode ini" + nominal `text-2xl sm:text-3xl font-extrabold` + rentang tanggal; kartu putih "Pembayaran lunas" + jumlah transaksi.
- Tabel **Rincian pendapatan** kartu `rounded-xl`: header (judul + "Dikelompokkan per hari/bulan"), kolom Periode, Pembayaran lunas, Pendapatan (rata kanan, tabular-nums); empty state "Belum ada pembayaran lunas pada periode ini."

### 5.4 Kelola Pengguna (`admin/users.blade.php`, form `admin/users/form.blade.php`) — `GET /admin/pengguna`

- Header: badge "Admin", H1 "Kelola Pengguna", tombol kanan gelap "+ Tambah pengguna".
- Alert sukses emerald; error `user` rose.
- **4 kartu statistik** (`grid-cols-2 lg:grid-cols-4`): Total pengguna (ikon `bg-slate-900 text-white`), Tamu (emerald), Staf (sky), Admin (amber) — semua kartu putih `rounded-xl border p-3.5`, label/hint kecil, angka `text-2xl font-extrabold`.
- **Form filter** kartu: input search (ikon kaca pembesar kiri, placeholder "Cari nama, email, atau nomor WhatsApp..."), select role (auto-submit), tombol "Cari" gelap + "Reset".
- **Tabel pengguna** kartu: kolom Pengguna (avatar inisial gradient emerald + nama + email), WhatsApp, Role (badge pill ber-dot: Admin amber / Staf sky / Tamu emerald), Terdaftar (tanggal + status verifikasi email emerald/amber), Reservasi (angka dalam pill `bg-slate-100`), Aksi (Edit tombol outline sky, Hapus outline rose atau disabled abu jika akun sendiri/punya reservasi). Empty state untuk hasil kosong vs belum ada data.
- **Form Tambah/Edit** (`max-w-3xl`): header badge "Kelola Pengguna" + H1 + tombol "← Kembali" kanan; kartu form `rounded-xl border bg-white shadow-sm`:
  - Section "Informasi akun": grid `sm:grid-cols-2` — Nama lengkap (full), Email, Nomor WhatsApp, Role (select full) + helper.
  - Divider, section "Kata sandi": Password & Konfirmasi password; helper saat edit.
  - Footer bar `bg-slate-50/60 border-t`: "Batal" outline + "Simpan pengguna" gelap.

### 5.5 Kelola Kamar (`admin/rooms/index.blade.php`, `form.blade.php`) — `GET /admin/kamar`

**Index:**
- Header badge "Admin", H1 "Kelola Kamar", tombol "+ Tambah kamar".
- Alert sukses / error `room`.
- **4 kartu statistik yang juga berfungsi sebagai filter** (Total kamar `bg-slate-900 text-white`, Tersedia emerald, Tidak tersedia slate, Perawatan amber); kartu terpilih punya border `#31584a` + ring.
- **Filter bar** kartu: grid `lg:grid-cols-[1.6fr_repeat(4,1fr)_auto]`: search nama/slug (ikon kaca), select Tipe (AC/Kipas angin, auto-submit), Status, Unggulan (Unggulan/Reguler), Urutkan (Terbaru, Nama A-Z, Tarif terendah, Tarif tertinggi, Reservasi terbanyak), tombol "Terapkan" + "Reset".
- **Tabel desktop** (`hidden lg:block`), kartu `rounded-xl`: kolom Kamar (30%: thumbnail `size-11 rounded-lg` atau placeholder ikon, nama + badge "Unggulan", `/slug`, daftar fasilitas ≤3), Tipe (12%: badge AC sky/Kipas slate + lantai), Tarif / malam (15%), Kapasitas (10%), Status (15%: select pill berwarna yang auto-submit, tone emerald/slate/amber), Reservasi (8%: angka pill), Aksi (10%: Edit sky + Hapus rose/disabled).
- **Kartu mobile** (`lg:hidden`): thumbnail `size-16`, nama + slug, harga kanan, badge tipe/lantai/unggulan + kapasitas + jumlah reservasi, select status pill, tombol Edit/Hapus.
- Empty state kontekstual (filter aktif vs belum ada data) + tombol aksi; pagination.

**Form Tambah/Edit** (`max-w-4xl`):
- Header eyebrow amber "Kelola Kamar", H1, tombol "← Kembali" kanan.
- Kartu form `rounded-xl border bg-white shadow-sm`, grid `lg:grid-cols-[1fr_300px]`:
  - **Kolom kiri** (padding `p-4 sm:p-5`, space-y-5):
    - Section **Informasi dasar** (ikon grid gelap `size-7 rounded-lg bg-[#26332e]`): Nama kamar (full), Slug URL, Kapasitas tamu, Lantai (select), Deskripsi (textarea, full) — grid `sm:grid-cols-3`.
    - Divider; Section **Tipe, tarif & status** (ikon `$` amber): Fasilitas kamar (Kipas angin/AC), Status (Tersedia/Tidak tersedia/Perawatan), kotak info **Tarif menginap** (bg-slate-50, 3 baris nominal yang berubah otomatis mengikuti tipe) — grid `sm:grid-cols-3` + helper.
  - **Kolom kanan** (`bg-slate-50/60 border-l p-4 sm:p-5 space-y-4`):
    - **Foto kamar**: dropzone `rounded-xl border-dashed` dengan input file transparan full-area, preview `h-32 object-cover`, placeholder "Klik untuk memilih foto kamar." / "Klik untuk mengganti foto.", helper "JPG, PNG, atau WEBP, maksimal 5 MB."
    - Divider; checkbox kartu "Kamar unggulan" (judul + deskripsi).
    - Tombol full-width "Simpan kamar"/"Simpan perubahan" gelap + "Batal" outline.

### 5.6 Kelola Fasilitas (`admin/facilities/index.blade.php`, `form.blade.php`) — `GET /admin/fasilitas`

**Index:**
- Header badge "Admin", H1 "Kelola Fasilitas", tombol "+ Tambah fasilitas".
- Alert sukses.
- **3 kartu statistik** (`sm:grid-cols-3`): Total fasilitas (ikon `bg-slate-900 text-white`), Dipakai kamar (emerald), Belum dipakai (amber).
- **Tabel fasilitas** kartu: kolom Fasilitas (ikon bintang `size-8 rounded-lg bg-emerald-50 text-emerald-700` di kotak, nama + "Ikon: x"), Deskripsi (`line-clamp-2`), Digunakan kamar (badge pill ber-dot emerald/slate "N kamar"), Aksi (Edit sky, Hapus rose); empty state dengan tombol "Tambah fasilitas"; pagination.

**Form** (`max-w-2xl`):
- Header badge "Kelola Fasilitas", H1 Tambah/Edit Fasilitas, tombol "← Kembali".
- Kartu form: grid `sm:grid-cols-2` — Nama fasilitas, Nama ikon (opsional), Deskripsi (opsional, textarea full); footer bar kanan "Batal" + "Simpan fasilitas".

---

## 6. Pustaka Komponen (untuk Figma Components)

| Komponen | Varian / Catatan |
|---|---|
| **Button** | a) Primary gelap `bg-[#26332e] text-white rounded-lg/rounded-xl min-h-9/10` hover `#31584a`; b) Pill gelap `rounded-full bg-[#26332e]/#31584a`; c) CTA kuning landing `rounded-full bg-[#f0c943] text-[#342d1e] font-bold hover:bg-[#f7d96c]`; d) CTA kuning auth gradient `from-[#f4d257] to-[#ecc038] border-[#e1b82e] rounded-[0.7rem]`; e) Outline netral `border-slate-200 bg-white text-slate-600`; f) Outline hangat `border-[#d8ddd5] bg-white text-[#26332e]/[#46554d]` hover `bg-[#f1f4ef]`; g) Outline emerald (CSV); h) Pill amber (bayar); i) Pill rose soft (batalkan); j) Ghost/link; k) Disabled abu `text-slate-400 cursor-not-allowed`; l) Tombol ikon bulat (hapus testimoni/passkey). |
| **Input / Select / Textarea** | Publik: `min-h-11/12 rounded-xl border-[#dfe5dd] bg-white text-sm`, fokus hijau ring 2. Detail kamar: `min-h-10 rounded-xl border-[#d8ddd5]`. Admin: `min-h-9 rounded-lg border-slate-200 text-xs shadow-sm`, fokus `#31584a`. Auth: `min-h 2.5rem rounded 0.7rem border #e3ddcd bg #fbfaf7 text 0.75rem`, ikon viewable di kanan password. State error: border merah/pesan `text-[11px] text-rose-700`. |
| **Label & helper** | Publik `text-xs font-semibold text-[#59665e]` / `#46554d`; Admin `text-xs font-semibold text-slate-700`; helper `text-[11px] text-slate-500/#788276`. |
| **Badge / Pill status** | Pill `rounded-full px-2–3 py-0.5–1 text-[10px]–xs font-semibold ring-1 ring-inset` + tone (amber/sky/emerald/slate/rose/violet); versi dengan dot `size-1.5`; versi putih di atas foto; select-pill untuk ubah status. |
| **Card** | Kartu dasar putih `rounded-xl` (admin) / `rounded-2xl` (publik) / `rounded-3xl` (hero) border + shadow-sm; kartu stat `rounded-xl border p-3.5`; kartu kamar dengan gambar aspect 4/3; kartu testimoni; kartu gradient gelap. |
| **Header admin** | Badge amber + H1 + subjudul + slot aksi kanan. |
| **Stat card** | Label kecil, nilai besar extrabold, hint, kotak ikon `size-8 rounded-lg` dengan tone. |
| **Tabel** | Wrapper kartu border + overflow-x-auto; thead `bg-slate-50 text-[10px] uppercase tracking-wide text-slate-500`; baris hover `bg-slate-50/70`; versi mobile card untuk admin reservations & rooms. |
| **Avatar inisial** | Lingkaran `size-7/8 rounded-full bg-gradient-to-br from-emerald-100 to-emerald-50 text-emerald-800 ring-1 ring-emerald-100` (admin/dashboard); testimoni: `bg-gradient-to-br from-[#31584a] to-[#26332e] text-white`. |
| **Progress bar** | Track `h-2 rounded-full bg-slate-100`, fill amber/sky, label kiri (ikon + nama) kanan (`x / y tersedia`). |
| **Empty state** | Kartu dashed `border-dashed` + judul + deskripsi + tombol; varian di dalam tabel (`colspan`). |
| **Alert** | Sukses: `rounded-xl border-emerald-100 bg-emerald-50 text-emerald-800` + ikon centang; Error: `border-rose-100 bg-rose-50 text-rose-800`. |
| **Form field wrapper** | Label di atas, input, helper opsional, pesan error di bawah. |
| **Nav item sidebar** | Ikon + label, tinggi `2.125rem`, teks `0.8125rem` medium; active state Flux; grup label uppercase `#8b938a`. |
| **Modal** | Konfirmasi hapus passkey (judul lg, teks, tombol outline Cancel + danger Remove); modal 2FA. |
| **Dropdown menu** | Profil (avatar, nama, email), separators, Settings (ikon cog), Log out (ikon pintu). |
| **Tombol Google** | Outline putih, logo SVG 4 warna, teks semibold. |
| **Passkey button** | Outline + ikon fingerprint; divider "Atau ..." dengan label uppercase sangat kecil. |

---

## 7. State & Interaksi Penting

- **Hover**: tombol gelap → `#31584a` / `#3d5148`; tombol kuning → lebih terang; kartu kamar/testimoni zoom gambar atau naik (`hover:-translate-y-0.5/1`); baris tabel → `slate-50`; link nav landing → warna `#d7b99a` + garis bawah `#a76f54`.
- **Focus**: `focus-visible:outline-2 outline-offset-2/4` warna `#26332e`/`#31584a`; input fokus border + ring lembut.
- **Validasi error**: pesan di bawah field (`text-rose-700`), input auth invalid merah; alert ringkasan error di laporan pendapatan.
- **Loading**: tombol passkey menampilkan "Authenticating..."; passkey register "Registering..."; tidak ada skeleton.
- **Empty states**: semua daftar/kartu memiliki pesan kosong (kamar tidak ditemukan, belum ada reservasi, belum ada testimoni, belum ada pengguna/fasilitas/kamar, tidak ada pembayaran lunas, belum ada passkey).
- **Interaksi khusus**:
  - Durasi sewa "Menginap" menampilkan field Jumlah malam (landing, katalog) atau blok Jumlah malam + penyesuaian waktu check-in 14.00 (detail kamar).
  - Testimoni: `<details>` buka/tutup, rating bintang hover, counter karakter, auto-scroll carousel dengan tombol jeda.
  - Admin kamar: pilih tipe memperbarui tarif; slug otomatis dari nama; preview foto upload; stat card sebagai filter.
  - Auth & settings: toggle tampil/sembunyi password, 2FA setup, passkey WebAuthn.
- **Dark mode**: hanya layout app/sidebar & komponen Flux (tone zinc gelap) yang punya varian dark; landing, katalog publik, detail kamar, auth login/register, halaman admin dirancang light-only (absen `dark:`), sehingga untuk Figma cukup buat versi terang, kecuali bila ingin eksplorasi.
- **Responsive ringkas**:
  - Landing: nav dua baris di mobile (menu di baris bawah), hero 1 kolom, grid kartu 1 kolom → 2 kolom (`md`), footer 1 kolom → 2 kolom (`lg`).
  - Katalog: grid kamar 2 kolom (mobile) → 3 (`sm`) → 4 (`xl`); filter 1 → 2 → 7 kolom (`lg`).
  - Detail kamar: 1 kolom → 2 kolom (`lg`), aside sticky.
  - Admin: tabel desktop ↔ kartu mobile (reservasi < `xl`, kamar < `lg`); header menumpuk di mobile; stat 2 kolom → 4 (`lg`).
  - Auth login: kartu split 2 kolom di `lg`, panel kiri di atas di mobile.
  - Dashboard: kartu stat 1 → 2 (`sm`) → 4 (`xl`); grid konten 1 kolom → 2 (`xl`).

---

## 8. Rekomendasi Struktur Frame di Figma

1. **Design Tokens** — kumpulan warna (2 palet + tone status), tipografi (Playfair, Plus Jakarta Sans, Instrument Sans), radius, shadow.
2. **Components** — Button, Input, Select, Badge, Card, Stat Card, Table Row, Alert, Empty State, Avatar, Progress Bar, Sidebar Item, Form Field.
3. **Publik**: `Landing – Desktop/Mobile` (tiap section sebagai frame terpisah), `Cari Kamar – Desktop/Mobile`, `Detail Kamar – Desktop/Mobile`, `404`.
4. **Auth**: `Login`, `Register`, `Lupa Password` (default Flux).
5. **Tamu**: `Riwayat Reservasi`, `Detail Reservasi`.
6. **Staf/Admin**: `Dashboard`, `Kelola Reservasi` (tabel + kartu mobile), `Laporan Pendapatan`, `Kelola Pengguna` (list + form), `Kelola Kamar` (list desktop/mobile + form), `Kelola Fasilitas` (list + form), `Pengaturan` (profile/security/appearance).

Aset gambar yang dipakai: `images/logo_anisa.jpeg`, `images/hiro2.jpg`, `images/kamar1.jpeg`, `images/kamar2.jpeg`, `images/kamar3.jpeg`, `images/halaman2.jpg`, `images/tampak_depan_login.png`, `images/fotodepan.jpg`.

---

## 9. Catatan & Inkonsistensi yang Perlu Diketahui

- Halaman login/register sudah punya desain kustom hangat; halaman auth lain (forgot/reset/confirm/verify/2FA) dan halaman Pengaturan masih memakai komponen default Flux berbahasa Inggris — jika ingin konsisten, perlu redesign terpisah.
- `layouts/auth/card.blade.php` dan `layouts/auth/split.blade.php` masih bergaya starter kit (class `dark`, logo Flux) dan belum dipakai halaman kustom.
- Layout app memaksa class `dark` di `<html>` namun konten admin dibuat light-only; hanya sidebar/komponen Flux yang menghormati dark mode.
- Halaman reservasi tamu memakai gaya netral slate/amber, berbeda dari palet hangat katalog kamar — pertimbangkan penyelarasan bila ingin satu identitas visual.
