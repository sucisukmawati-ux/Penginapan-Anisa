---
name: diagram-penginapan-anisa
description: "Gunakan saat diminta membuat atau merevisi diagram untuk proposal TA Penginapan Anisa: ERD (notasi Chen), UML Activity Diagram dengan swimlane, use case, sequence, atau class diagram. Berisi konteks sistem, aturan notasi, aturan gaya visual hitam putih, dan checklist verifikasi. Dipakai bersama skill drawio untuk menghasilkan file .drawio."
---

# Diagram Penginapan Anisa

Skill ini melengkapi skill `drawio`. Skill `drawio` mengurus cara menulis file `.drawio`.
Skill ini mengurus APA yang digambar dan BAGAIMANA gayanya untuk laporan TA.

## Prinsip utama

- Diagram TA menggambarkan RANCANGAN sistem sesuai proposal, bukan sekadar isi kode saat ini.
- Kode dan database hanya dibaca untuk audit. Fitur rancangan yang belum ada di kode tetap
  digambar, lalu dicatat di laporan teks (bukan di dalam diagram).
- Kalau proposal dan kode berbeda, ikuti proposal dan laporkan selisihnya.
- Jangan mengubah migration, model, atau database kecuali diminta eksplisit.
  Usulan perubahan ditulis sebagai daftar, tidak dijalankan.
- File lama jangan ditimpa. Simpan versi baru dengan akhiran `-v2`, `-v3`, dst.
- Jangan mengarang tabel, kolom, aktor, atau langkah. Kalau ragu, tanya.

## Konteks sistem
 - Sesuaikan dengan sistem yang sudah ada

## ERD: notasi Chen

- Entitas = persegi panjang. Atribut = oval. Relasi = belah ketupat dengan kata kerja.
- Primary key digarisbawahi (fontStyle=4). Foreign key TIDAK digambar sebagai atribut.
- Garis tanpa panah. Kardinalitas ditulis di garis: 1, N (atau M untuk N:M).
- created_at, updated_at, dan tabel bawaan Laravel (cache, jobs, sessions, migrations,
  password_reset_tokens) tidak digambar.
- Entitas usulan yang belum ada di database diberi warna kuning muda. Yang sudah ada putih.
  Warna kuning dihapus pada versi akhir laporan.
- Halaman ke-1 file: Gambaran Umum (entitas dan relasi saja, tanpa atribut).
  Halaman berikutnya per modul dengan atribut. Tabel pendukung (log, reset password) di halaman sendiri.
- Jarak antar entitas minimal 250px. Tidak ada garis menembus shape lain.
- Label relasi harus sesuai arti kolom: `created_by` = "membuat transaksi",
  `paid_by` = "mengonfirmasi pembayaran".

## UML Activity Diagram: gaya swimlane (hitam putih)

Gaya wajib:
- Hitam putih saja: fillColor=#FFFFFF, garis hitam. DILARANG warna lain.
- DILARANG catatan, kotak keterangan, atau legenda di dalam diagram.
- Satu diagram utuh dari initial sampai final, portrait, kecuali diminta lain.
- Satu final node (bull's eye). Jalur alternatif digabung lewat merge sebelum final.

Lajur:
- Satu lajur per aktor atau sistem, lebar sama 220px, urut dari kiri ke kanan.
- Baris judul HORIZONTAL di atas, tinggi 40px, teks lurus tebal 14pt. JANGAN diputar.
- Bingkai luar dan pemisah lajur hitam strokeWidth=3.
- Lajur tanpa action dihapus atau digabung.

Elemen:
- Action: rounded=1;arcSize=20;shadow=1, 150x60, fontSize=13, fontStyle=1 (tebal),
  di tengah lajur aktornya. Teks maksimal 4 kata, kata kerja Bahasa Indonesia.
- Initial: lingkaran hitam penuh 30x30. Final: bull's eye 30x30.
- Decision dan Merge: belah ketupat putih 30x30. Guard di garis, dalam kurung siku, fontSize=12.
- Object node: persegi siku-siku putih 110x40, teks tebal, untuk data yang berpindah antar aktor.
- Control flow: strokeWidth=1, endArrow=open, endFill=0, endSize=12,
  edgeStyle=orthogonalEdgeStyle, hitam.
- Jarak vertikal antar baris action 100px. Tidak ada garis menembus shape lain.

## Aturan teknis file .drawio

- XML harus valid: `mxfile > diagram > mxGraphModel > root`, dengan sel id 0 dan 1.
- Setiap `id` unik. Tidak ada komentar XML di dalam `<root>`.
- Banyak halaman = banyak elemen `<diagram name="...">` dalam satu file.
- Simpan di `docs/erd/` untuk ERD dan `docs/uml/` untuk diagram UML.

## Checklist sebelum melapor selesai

- Ekspor ke PNG (kalau draw.io desktop tersedia) atau render, lalu LIHAT hasilnya.
- Teks lajur terbaca dan tidak terpotong. Tidak ada lajur kosong.
- Tidak ada warna di luar aturan. Tidak ada catatan di dalam diagram.
- Tidak ada garis yang menembus shape. Semua panah punya sumber dan tujuan.
- Nama aktor, atribut, dan langkah cocok dengan proposal dan skema database.
- Laporkan: daftar langkah/entitas dalam teks, selisih proposal vs kode, dan usulan migration
  (tanpa dijalankan).