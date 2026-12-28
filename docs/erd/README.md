# ERD Notasi Chen — Penginapan Anisa

Dokumen ini berisi hasil analisis database project **Penginapan Anisa** dan rekonstruksi ERD menggunakan **notasi Chen klasik** (kotak = entitas, oval = atribut, oval bergaris bawah = primary key, belah ketupat = relasi).

Sumber pemeriksaan (read-only, tidak ada perubahan database/source code):

- `database/migrations/*` (seluruh migration).
- `app/Models/*` (User, Room, Facility, Reservation, Payment, Testimonial).
- `database/seeders/DatabaseSeeder.php`.
- `config/database.php` dan `.env` (`DB_CONNECTION=sqlite`).
- Struktur **database aktual**: `database/database.sqlite`, diperiksa dengan `php artisan db:show --counts` dan `php artisan db:table <tabel>` (PRAGMA SQLite).

> Catatan rendering: PlantUML tidak memiliki notasi Chen asli (tidak ada bentuk belah ketupat relasi + oval atribut dalam sintaks ERD-nya). Karena itu sumber utama dibuat dengan **Graphviz DOT** yang mampu menggambar bentuk Chen secara presisi. File `.puml` disediakan sebagai pembungkus `@startdot` (butuh Graphviz) apabila ingin dirender lewat PlantUML. Ini bukan Crow's Foot dan bukan tabel skema.

---

## 1. Ringkasan

| Item | Jumlah |
|---|---|
| Entitas (tabel) ditemukan | **17** |
| Entitas domain aplikasi | 9 |
| Entitas infrastruktur framework | 8 |
| Total atribut/kolom | **128** |
| Relasi antar-entitas (FK fisik valid) | **9** |
| Tabel pivot / asosiatif | 1 (`facility_room`) |
| Relasi 1 : N | 9 |
| Relasi 1 : 1 | 0 (tidak ada FK unik yang membentuk 1:1) |
| Relasi M : N | 1 konseptual (`rooms` ↔ `facilities` via `facility_room`) |

Tabel `billing_customers` **tidak** dimasukkan karena sudah di-drop oleh migration `2026_12_01_000001_drop_billing_customers_table.php` dan tidak ada di database aktual.

---

## 2. Daftar Entitas

**Domain aplikasi (9):**
`users`, `rooms`, `facilities`, `facility_room`, `reservations`, `payments`, `whatsapp_logs`, `testimonials`, `passkeys`.

**Infrastruktur Laravel (8):**
`password_reset_tokens`, `sessions`, `cache`, `cache_locks`, `jobs`, `job_batches`, `failed_jobs`, `migrations`.

---

## 3. Atribut, Primary Key, Foreign Key, dan Unique Key

Keterangan: **PK** = Primary Key, **FK** = Foreign Key, **U** = Unique, **N** = Nullable.

### 3.1 `users`
| Atribut | Tipe (SQLite) | Key |
|---|---|---|
| id | integer | **PK** |
| name | varchar | |
| email | varchar | **U** |
| email_verified_at | datetime | N |
| password | varchar | |
| remember_token | varchar | N |
| role | varchar (default `guest`) | |
| phone | varchar | N |
| two_factor_secret | text | N |
| two_factor_recovery_codes | text | N |
| two_factor_confirmed_at | datetime | N |
| created_at | datetime | N |
| updated_at | datetime | N |

### 3.2 `rooms`
| Atribut | Tipe (SQLite) | Key |
|---|---|---|
| id | integer | **PK** |
| name | varchar | |
| slug | varchar | **U** |
| description | text | |
| price_per_night | numeric(12,2) | |
| capacity | integer (tinyint unsigned) | |
| status | varchar (default `available`) | |
| image_url | varchar | N |
| is_featured | tinyint(1) (default 0) | |
| room_type | varchar (default `fan`) | |
| created_at | datetime | N |
| updated_at | datetime | N |

### 3.3 `facilities`
| Atribut | Tipe (SQLite) | Key |
|---|---|---|
| id | integer | **PK** |
| name | varchar | **U** |
| icon | varchar | N |
| description | text | N |
| created_at | datetime | N |
| updated_at | datetime | N |

### 3.4 `facility_room` (tabel pivot / asosiatif)
| Atribut | Tipe (SQLite) | Key |
|---|---|---|
| facility_id | integer | **PK, FK** → `facilities.id` (CASCADE) |
| room_id | integer | **PK, FK** → `rooms.id` (CASCADE) |

Primary key berupa **komposit** `(facility_id, room_id)`.

### 3.5 `reservations`
| Atribut | Tipe (SQLite) | Key |
|---|---|---|
| id | integer | **PK** |
| user_id | integer | **FK** → `users.id` (CASCADE) |
| room_id | integer | **FK** → `rooms.id` (CASCADE) |
| guest_name | varchar | N |
| guest_phone | varchar | N |
| check_in | date | |
| check_out | date | |
| nights | integer (default 1) | |
| duration_type | varchar (default `overnight`) | |
| start_at | datetime | N |
| end_at | datetime | N |
| total_amount | numeric(12,2) | |
| status | varchar (default `pending`) | |
| payment_status | varchar (default `pending`) | |
| midtrans_order_id | varchar | **U**, N |
| notes | text | N |
| created_at | datetime | N |
| updated_at | datetime | N |

### 3.6 `payments`
| Atribut | Tipe (SQLite) | Key |
|---|---|---|
| id | integer | **PK** |
| reservation_id | integer | **FK** → `reservations.id` (CASCADE) |
| user_id | integer | **FK** → `users.id` (CASCADE) |
| transaction_id | varchar | N |
| order_id | varchar | **U**, N |
| amount | numeric(12,2) | |
| status | varchar (default `pending`) | |
| payment_type | varchar | N |
| midtrans_response | text (JSON) | N |
| created_at | datetime | N |
| updated_at | datetime | N |

### 3.7 `whatsapp_logs`
| Atribut | Tipe (SQLite) | Key |
|---|---|---|
| id | integer | **PK** |
| reservation_id | integer | **FK** → `reservations.id` (SET NULL), N |
| user_id | integer | **FK** → `users.id` (SET NULL), N |
| event | varchar | |
| phone | varchar | N |
| message | text | N |
| status | varchar (default `queued`) | |
| sent_at | datetime | N |
| created_at | datetime | N |
| updated_at | datetime | N |

### 3.8 `testimonials`
| Atribut | Tipe (SQLite) | Key |
|---|---|---|
| id | integer | **PK** |
| name | varchar(100) | |
| content | text | |
| rating | integer (tinyint unsigned) | N |
| created_at | datetime | N |
| updated_at | datetime | N |

### 3.9 `passkeys`
| Atribut | Tipe (SQLite) | Key |
|---|---|---|
| id | integer | **PK** |
| user_id | integer | **FK** → `users.id` (CASCADE) |
| name | varchar | |
| credential_id | varchar | **U** |
| credential | text (JSON) | |
| last_used_at | datetime | N |
| created_at | datetime | N |
| updated_at | datetime | N |

### 3.10 `password_reset_tokens`
| Atribut | Tipe (SQLite) | Key |
|---|---|---|
| email | varchar | **PK** |
| token | varchar | |
| created_at | datetime | N |

### 3.11 `sessions`
| Atribut | Tipe (SQLite) | Key |
|---|---|---|
| id | varchar | **PK** |
| user_id | integer | N (index, **tanpa FK fisik**) |
| ip_address | varchar(45) | N |
| user_agent | text | N |
| payload | text | |
| last_activity | integer | |

### 3.12 `cache`
| Atribut | Tipe (SQLite) | Key |
|---|---|---|
| key | varchar | **PK** |
| value | text | |
| expiration | integer | |

### 3.13 `cache_locks`
| Atribut | Tipe (SQLite) | Key |
|---|---|---|
| key | varchar | **PK** |
| owner | varchar | |
| expiration | integer | |

### 3.14 `jobs`
| Atribut | Tipe (SQLite) | Key |
|---|---|---|
| id | integer | **PK** |
| queue | varchar | |
| payload | text | |
| attempts | integer | |
| reserved_at | integer | N |
| available_at | integer | |
| created_at | integer | |

### 3.15 `job_batches`
| Atribut | Tipe (SQLite) | Key |
|---|---|---|
| id | varchar | **PK** |
| name | varchar | |
| total_jobs | integer | |
| pending_jobs | integer | |
| failed_jobs | integer | |
| failed_job_ids | text | |
| options | text | N |
| cancelled_at | integer | N |
| created_at | integer | |
| finished_at | integer | N |

### 3.16 `failed_jobs`
| Atribut | Tipe (SQLite) | Key |
|---|---|---|
| id | integer | **PK** |
| uuid | varchar | **U** |
| connection | varchar | |
| queue | varchar | |
| payload | text | |
| exception | text | |
| failed_at | datetime | |

### 3.17 `migrations`
| Atribut | Tipe (SQLite) | Key |
|---|---|---|
| id | integer | **PK** |
| migration | varchar | |
| batch | integer | |

---

## 4. Relasi dan Kardinalitas

Semua relasi di bawah dibuktikan dari **foreign key fisik** pada schema SQLite aktual, bukan hanya dari nama tabel.

| No | Entitas A | Relasi | Entitas B | Kardinalitas | Bukti FK |
|---|---|---|---|---|---|
| 1 | `users` | melakukan | `reservations` | 1 : N | `reservations.user_id → users.id` (CASCADE) |
| 2 | `rooms` | dipesan | `reservations` | 1 : N | `reservations.room_id → rooms.id` (CASCADE) |
| 3 | `users` | membayar | `payments` | 1 : N | `payments.user_id → users.id` (CASCADE) |
| 4 | `reservations` | memiliki pembayaran | `payments` | 1 : N | `payments.reservation_id → reservations.id` (CASCADE) |
| 5 | `users` | menerima notifikasi | `whatsapp_logs` | 1 : N (opsional) | `whatsapp_logs.user_id → users.id` (SET NULL) |
| 6 | `reservations` | memicu notifikasi | `whatsapp_logs` | 1 : N (opsional) | `whatsapp_logs.reservation_id → reservations.id` (SET NULL) |
| 7 | `users` | memiliki | `passkeys` | 1 : N | `passkeys.user_id → users.id` (CASCADE) |
| 8 | `facilities` | tercatat | `facility_room` | 1 : N | `facility_room.facility_id → facilities.id` (CASCADE) |
| 9 | `rooms` | memiliki fasilitas | `facility_room` | 1 : N | `facility_room.room_id → rooms.id` (CASCADE) |

**Relasi M : N konseptual:** `rooms` ↔ `facilities`. Di database diwujudkan oleh tabel pivot `facility_room` (PK komposit), sehingga pada ERD ditampilkan sebagai **entitas asosiatif** dengan dua relasi 1:N. Ini pilihan yang paling setia pada schema fisik.

**Tidak ada relasi 1 : 1** yang dapat dibuktikan: tidak ada kolom FK dengan constraint UNIQUE. `payments.order_id` dan `reservations.midtrans_order_id` unik, tetapi bukan foreign key ke tabel lain.

**Relasi yang sengaja TIDAK digambar:**
- `sessions.user_id` hanya memiliki index, **tanpa foreign key fisik**, sehingga tidak digambar sebagai relasi.
- `password_reset_tokens.email` bukan FK ke `users.email` (hanya string PK), sehingga entitas berdiri sendiri.
- `testimonials` tidak memiliki kolom FK.
- Tabel infrastruktur `cache`, `cache_locks`, `jobs`, `job_batches`, `failed_jobs`, `migrations` tidak memiliki relasi FK.

---

## 5. File Diagram yang Dibuat

Semua file berada di `docs/erd/`. Setiap diagram tersedia dalam `.dot` (sumber Graphviz), `.puml` (wrapper PlantUML `@startdot`), `.svg` (vektor), dan `.png` (raster).

### ERD lengkap (seluruh 17 entitas)
- `erd-lengkap.dot` / `.puml` / `.svg` / `.png`

### ERD per modul
| Modul | Entitas | File |
|---|---|---|
| 1. Pengguna & Autentikasi | `users`, `passkeys`, `sessions`, `password_reset_tokens` | `01-modul-pengguna-autentikasi.*` |
| 2. Kamar & Fasilitas | `rooms`, `facilities`, `facility_room` | `02-modul-kamar-fasilitas.*` |
| 3. Reservasi | `rooms`, `reservations`, `users` | `03-modul-reservasi.*` |
| 4. Pembayaran | `reservations`, `payments`, `users` | `04-modul-pembayaran.*` |
| 5. Notifikasi WhatsApp | `reservations`, `whatsapp_logs`, `users` | `05-modul-notifikasi.*` |
| 6. Konten — Testimoni | `testimonials` | `06-modul-konten-testimoni.*` |
| 7. Infrastruktur Framework | `cache`, `cache_locks`, `jobs`, `job_batches`, `failed_jobs`, `migrations` | `07-modul-infrastruktur.*` |

`users` dan `rooms` muncul lagi di modul reservasi/pembayaran/notifikasi sebagai entitas rujukan agar relasi tetap terbaca utuh; tidak ada entitas yang hilang dari ERD lengkap. Modul 1 dan 7 tidak memiliki relasi FK di dalamnya (entitas berdiri sendiri), sehingga digambar sebagai kelompok entitas terpisah tanpa belah ketupat.

**Cara render ulang (Graphviz):**
```
dot -Tsvg docs/erd/erd-lengkap.dot -o docs/erd/erd-lengkap.svg
dot -Tpng -Gdpi=140 docs/erd/erd-lengkap.dot -o docs/erd/erd-lengkap.png
```
**Alternatif PlantUML + Graphviz:**
```
plantuml docs/erd/erd-lengkap.puml
```

---

## 6. Hasil Validasi

- [x] Seluruh 17 tabel pada database aktual terwakili di ERD lengkap (tidak ada yang dihilangkan).
- [x] Setiap entitas memakai nama tabel sebenarnya.
- [x] Seluruh 128 kolom diperiksa terhadap `PRAGMA table_info`; tidak ada atribut fiktif.
- [x] Primary key ditandai garis bawah pada oval.
- [x] Foreign key ditampilkan sebagai atribut pada entitas yang memilikinya dan sebagai relasi belah ketupat.
- [x] Tabel pivot `facility_room` ditampilkan dengan PK komposit `(facility_id, room_id)`.
- [x] Kardinalitas diambil dari FK fisik (1:N) dan M:N konseptual via pivot.
- [x] Tidak ada relasi yang dibuat tanpa bukti FK.
- [x] Bentuk visual: kotak, oval, oval bergaris bawah, belah ketupat, garis penghubung, latar putih, garis hitam/abu-abu.
- [x] Semua diagram berhasil dirender (SVG + PNG) tanpa error Graphviz.
- [x] Diagram per modul dibuat agar tidak bertumpuk dan mudah dibaca; ERD lengkap tetap memuat semua entitas.

---

## 7. Bagian yang Belum Dapat Dipastikan

1. **`payments` 1:N vs 1:1.** Model `Reservation::payment()` memakai `hasOne(...)->latestOfMany()` (konsep "pembayaran terakhir"), tetapi schema fisik tidak memiliki constraint UNIQUE pada `payments.reservation_id`. ERD mengikuti schema fisik: **1:N**.
2. **`whatsapp_logs`.** Memiliki FK fisik ke `users` dan `reservations` (nullable, SET NULL), tetapi tidak ada Model Eloquent khusus. Makna bisnis relasi disimpulkan dari nama kolom/FK; kardinalitas digambar 1:N opsional.
3. **`facility_room` M:N.** Secara konseptual `rooms` ↔ `facilities` adalah M:N. Karena tabel pivot nyata memiliki PK komposit dan atribut sendiri, ERD menampilkannya sebagai entitas asosiatif (dua relasi 1:N). Jika dosen/penguji menghendaki satu belah ketupat M:N murni tanpa entitas pivot, diagram modul 2 dapat disederhanakan sesuai preferensi akademik.
4. **`sessions.user_id`.** Ada index tetapi **tidak ada FK fisik**, jadi tidak digambar sebagai relasi. Bisa jadi relasi logis, tetapi tidak dapat dibuktikan dari schema.
5. **Nilai enum `role`, `status`, `room_type`, `duration_type`.** Tidak ada CHECK constraint di database; validasi hanya di level aplikasi (`App\Enums\UserRole`, konstanta model). ERD menampilkan kolomnya sebagai atribut biasa.
6. **`midtrans_response`.** Bertipe JSON di aplikasi, tetapi tersimpan sebagai `text` pada SQLite.
7. **Tabel `billing_customers`.** Pernah dibuat lalu di-drop; tidak dimasukkan karena bukan bagian schema aktif.
