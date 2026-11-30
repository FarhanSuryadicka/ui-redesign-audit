# Plan Visual Web: menyamakan web dengan prototipe-web.html (30 Nov 2026)

Plan ini menerapkan tampilan `../../prototipe-web.html` ke `hrms-system-web` dan memperbaiki bug data yang ditemukan audit. Plan sebelumnya (`../plan-peran/`) hanya memindahkan izin dan isi menu; CSS dan tata letak halaman tidak disentuh, jadi tampilan masih versi lama.

Satu agen satu fase. Prompt: `PROMPT-MASTER-VISUAL.md`. Catatan progres: `PROGRESS-VISUAL.md`.

## Bukti audit (30 Nov 2026)
Web dijalankan lokal (SQLite, data demo, jam palsu Kamis 26 Nov 2026 08:20). Setiap menu setiap peran di-screenshot terang dan gelap, lalu dipasangkan dengan prototipe.
- `bukti/<peran>-<menu>-light.png`: kiri prototipe, kanan web. Peran: `super`, `admin`, `gm` (Management), `lead` (R&D Leader), `ceo`, `tw` (Taiwan), `emp` (karyawan).
- `bukti/gm-home-375-web.png`: beranda GM di lebar 375 px.
- `bukti/report-web.json`: 105 halaman web, semua HTTP 200, tidak ada geser horizontal di 375 px.
- `alat/`: skrip untuk mengulang audit (lihat `alat/README.md`).

Ringkasan selisih (detail per halaman ada di setiap VIS-n):
1. **Bug data**: stepper ke pusat hijau semua untuk Lead/CEO/GM dan tombol keputusan hilang; badge persetujuan berbeda di 3 tempat; angka hadir berbeda antara Beranda dan Kehadiran; rekap bulanan menghitung hari depan sebagai alpa; cuti 0 hari bisa diajukan; grafik payroll 6 bulan transparan; notifikasi salah penerima. Lihat VIS-1a dan VIS-1b.
2. **Pola tampilan**: kartu angka pastel terpisah (prototipe: satu strip kartu), angka menempel satuan ("34jam"), terlalu banyak tombol setara, kolom kanan tabel terpotong, chip filter bernilai 0, empty state besar dengan tombol dobel, nama halaman beda antara menu, judul, dan breadcrumb.
3. **Struktur halaman**: hampir setiap halaman punya susunan berbeda dari prototipe (beranda tanpa kartu hero keputusan, kehadiran hanya menampilkan yang sudah absen, wajah tanpa daftar lengkap, struktur organisasi berupa tabel kosong kolom, pengaturan bercampur formulir akun).

## Keputusan pemilik (wajib diikuti)
Semua keputusan di `../plan-peran/README.md` tetap berlaku (Admin = kontrol sistem; Management = karyawan + payroll + persetujuan; payroll tanpa penyetuju; CEO hanya biaya gaji; Taiwan baca-saja kecuali langkah 4 ke pusat; karyawan hanya mobile).

Tambahan untuk plan ini:
1. Acuan tampilan = `prototipe-web.html`. Bila prototipe dan keputusan pemilik bertentangan, keputusan pemilik menang.
2. Token warna sudah sama (`resources/css/clean-ui.css` `:root`). Tidak ada token atau hex baru di view.
3. Teks hanya ID dan EN (`lang/`). Tidak ada nama/logo PTI baru di kode.
4. Data demo tidak boleh dijadikan alasan menyembunyikan bug: setelah seed diperbaiki (VIS-0), angka dicek ulang.

## Keputusan pemilik atas selisih prototipe (30 Nov 2026)
Pemilik memilih rekomendasi untuk kelima butir. Butir bertanda ⏸ di dokumen fase dikerjakan sesuai kolom "Jawaban pemilik".

| # | Pertanyaan | Jawaban pemilik | Fase |
|---|---|---|---|
| K1 | Tombol merah "+ Buat" di topbar (tidak ada di prototipe) | **Hapus**; aksi utama ada di kepala halaman | VIS-3 |
| K2 | Prototipe menampilkan "Peran & izin" untuk Admin perusahaan, padahal `roles.*` khusus super admin | **Tetap khusus super admin**; menu Admin tanpa "Peran & izin" | VIS-3 |
| K3 | Menu Taiwan di prototipe tanpa Cuti & izin, Lembur, dan Reimburse lokal | **Hapus ketiganya dari menu Taiwan** (izin route tidak diubah) | VIS-3 |
| K4 | Prototipe CEO punya halaman "Biaya gaji"; web tidak punya | **Tidak membuat halaman baru**; menu CEO "Biaya gaji" menuju `reports.payrolls` (sudah 200 untuk CEO) | VIS-3, VIS-8 |
| K5 | Prototipe Lead punya menu "Cuti tim"; web Lead tidak punya akses `leave-requests` | **Tidak menambah izin**; kalender "Cuti tim minggu ini" cukup di Beranda Lead, tanpa tautan "Cuti tim" | VIS-3, VIS-4a |

## Urutan fase
Kerjakan berurutan. Jangan push sebelum VIS-10 selesai dan pemilik setuju.

Satu percakapan agen = **satu sesi** (lihat PROMPT-MASTER-VISUAL.md). Disusun untuk model eksekutor kelas menengah (Gemini 4 Hydrogen medium): dua fase digabung hanya bila keduanya kecil/sedang; fase besar (L) dikerjakan sendirian. Semua sesi **berurutan, tidak paralel**: hampir setiap fase mengubah sidebar, `lang/en.json`, dan test navigasi yang sama, dan prompt mewajibkan `git status` bersih di `main`.

| Sesi | Fase | Isi singkat | Berakhir di titik cek |
|---|---|---|---|
| 1 | VIS-0 + VIS-1a | Data demo + bug persetujuan & angka | — |
| 2 | VIS-1b | Bug sisa (rekap, cuti, payroll, notifikasi, pengaturan, sidebar, jam) | ✔ pemilik cek angka |
| 3 | VIS-2 + VIS-3 | Pola bersama + sidebar/topbar | ✔ demo sidebar |
| 4 | VIS-4a + VIS-4b | Beranda 7 peran | ✔ demo beranda |
| 5 | VIS-5 | Persetujuan + Reimburse & ke pusat (L) | — |
| 6 | VIS-6 | Kehadiran, Cuti, Lembur (L) | — |
| 7 | VIS-7 + VIS-8 | Karyawan/Wajah/Struktur + Penggajian/Laporan | — |
| 8 | VIS-9 + VIS-10 | Halaman admin/super + QA total | ✔ serah terima |

| Fase | File | Isi | Ukuran | Titik cek |
|---|---|---|---|---|
| VIS-0 | `VIS-0.md` | Data demo yang jujur (seed) + alat screenshot siap dipakai | S | — |
| VIS-1a | `VIS-1a.md` | Bug B1–B3: status ke pusat, angka hadir, jumlah persetujuan + test | M | — |
| VIS-1b | `VIS-1b.md` | Bug B4–B12: rekap, cuti 0 hari, payroll, notifikasi, kartu pengaturan, sidebar, jam masuk + test | M | ✔ pemilik cek angka |
| VIS-2 | `VIS-2.md` | Pola bersama: strip KPI, angka+satuan, tabel, tombol, empty state, chip 0, istilah, nama halaman | M | — |
| VIS-3 | `VIS-3.md` | Bingkai aplikasi: sidebar per peran, topbar, blok bawah sidebar | M | ✔ demo sidebar semua peran |
| VIS-4a | `VIS-4a.md` | Beranda Management (GM) dan R&D Leader | M | — |
| VIS-4b | `VIS-4b.md` | Beranda CEO, Taiwan, Admin, Super admin, karyawan | M | ✔ demo beranda 7 peran |
| VIS-5 | `VIS-5.md` | Persetujuan (inbox) + Reimburse & ke pusat | L | — |
| VIS-6 | `VIS-6.md` | Kehadiran, Cuti & izin, Lembur (+ rekap Taiwan) | L | — |
| VIS-7 | `VIS-7.md` | Karyawan, Pendaftaran wajah, Struktur organisasi | M | — |
| VIS-8 | `VIS-8.md` | Penggajian + Laporan | M | — |
| VIS-9 | `VIS-9.md` | Admin & super admin: Pengaturan, Pengguna, Audit trail, Pengumuman, Dokumen, Akun saya, halaman platform | M | — |
| VIS-10 | `VIS-10.md` | QA visual total: ulang audit, bandingkan, daftar sisa | S | ✔ serah terima |

## Nama halaman baku (dipakai menu, judul `h1`, breadcrumb, `<title>`)
| Route | Nama | Catatan |
|---|---|---|
| `dashboard` | Beranda | super admin juga "Beranda" (bukan "Dashboard Platform") |
| `approvals.index` | Persetujuan | bukan "Inbox" / "Inbox persetujuan" |
| `attendances.index` | Kehadiran | bukan "Absensi" / "Monitoring Presensi" / "Kehadiran harian"; Lead: "Kehadiran tim" |
| `attendances.recap` | Rekap bulanan | |
| `leave-requests.index` | Cuti & izin | |
| `overtimes.index` | Lembur | bukan "Pengajuan & Monitoring Lembur" |
| `employees.index` | Karyawan | bukan "Direktori Karyawan"; Lead: "Anggota tim" |
| `face-enrollments.index` | Pendaftaran wajah | huruf kecil "wajah" |
| `departments.index` | Struktur organisasi | bukan "Manajemen Departemen" |
| `reimbursements.index` | Reimburse & ke pusat (GM) / Pengajuan ke pusat (Lead, CEO, Taiwan) | bukan "Reimbursement" |
| `payrolls.index` | Penggajian | bukan "Payroll" (Taiwan) |
| `reports.index` | Laporan | bukan "Laporan Eksekutif" / "Pusat Laporan & Rekapitulasi HRMS" |
| `announcements.index` | Pengumuman | bukan "Pengumuman Perusahaan" |
| `shared-files.index` | Dokumen | bukan "Dokumen & Berkas" / "Dokumen Bersama" |
| `settings.index` | Pengaturan | bukan "Pengaturan Akun & Informasi Sistem" |
| `users.index` | Pengguna | bukan "Manajemen Pengguna" / "Pengguna & akses" |
| `roles.index` | Peran & izin | |
| `audit-logs.index` | Audit trail | |
| `companies.index` | Perusahaan | |
| `platform.plans.index` | Paket & kuota | |
| `platform.status.index` | Status layanan | |
| `settings.integrations` | Integrasi | |
| `platform.settings.edit` | Pengaturan platform | |
| `settings.account` | Akun saya | Taiwan juga "Akun saya" |
| `notifications.index` | Notifikasi | |

Sub-judul (`p` di bawah `h1`) mengikuti prototipe: ringkasan angka nyata (mis. "18 aktif · 1 belum daftar wajah"), bukan deskripsi fitur.

## Di luar lingkup
- Aplikasi mobile.
- Perubahan izin/peran (sudah di plan-peran), kecuali jawaban K1–K5.
- Fitur baru yang tidak punya data di server: bila prototipe menampilkan angka yang belum ada sumbernya, agen menulis "DATA BELUM ADA" di laporan dan tidak mengarangnya.
- Halaman yang tidak ada di prototipe (mis. `employees.create`, `payrolls.period.show`, `reports/*` detail, `settings/*` formulir): hanya terkena pola bersama VIS-2, susunan tidak diubah.
