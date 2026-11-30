# Fase VIS-6 — Kehadiran, Cuti & izin, Lembur (+ rekap Taiwan)

> Repo: **web**. Ukuran: L. Prasyarat: VIS-5 selesai.
> Aturan kerja: `PROMPT-MASTER-VISUAL.md`. Bukti: `bukti/gm-att-light.png`, `bukti/admin-att-light.png`, `bukti/lead-att-light.png`, `bukti/tw-att-light.png`, `bukti/gm-leave-light.png`, `bukti/gm-ot-light.png`.

## Tujuan
Tiga halaman waktu sesuai `PAGES.att` (`prototipe-web.html:893-932`), `PAGES['tw:att']` (:933-954), `PAGES.leave` (:955-981), `PAGES.ot` (:982-992). Angka sudah satu definisi setelah VIS-1a B2.

## Fakta kode (diverifikasi 30 Nov 2026)
- Kehadiran: `resources/views/attendances/index.blade.php` (362 baris; kepala `:~10-30` dengan Rekap Bulanan, Evaluasi Keterlambatan Presensi, Ekspor CSV; tabel `:255-300`, jam `:296`). Controller `app/Http/Controllers/AttendanceController.php` (filter status `:829-880`). Sekarang: judul "Kehadiran harian", navigasi tanggal ←/→, 5 kartu pastel, form Dari/Sampai tanggal + Cari + Departemen + tombol **Filter**, chip Semua/Hadir/Toleransi/Telat/Izin Telat 0/WFH 0/Belum absen; tabel hanya karyawan yang sudah absen (7 dari 18) dengan kolom Shift (selalu "Shift Reguler 09:00-17:00"), Jam masuk, Jam keluar, Telat, Wajah ("—"), Status, Lokasi, Aksi "Detail".
- Rekap: `resources/views/attendances/recap.blade.php` (Taiwan: `$isTaiwanViewer` `:6`, bulan terkunci `:76-79,138`). Taiwan tanpa bulan terkunci → empty state; prototipe menampilkan rekap final terakhir.
- Cuti: `resources/views/leave_requests/index.blade.php` (321 baris; kepala `:15-21` Kuota cuti + Ajukan atas nama; kalender minggu `:44-62`). Sekarang: 4 kartu pastel, kalender minggu (7 hari termasuk Sab/Min), tab status, filter 4 kontrol + tombol Filter, tabel Karyawan, Jenis, Hari, Periode, Saldo, Status (3 baris teks "menunggu keputusan GM / Management"), aksi "Det…" terpotong.
- Lembur: `resources/views/overtimes/index.blade.php` (255 baris). Sekarang: judul "Pengajuan & Monitoring Lembur", Ekspor + **Tambah Pengajuan** (utama), 4 kartu pastel ("34jam", "Biaya Lembur —", "0orang"), banner "Integrasi Upah Lembur", filter chip + Departemen + tanggal, tabel dengan bar total/40j, kolom Alasan, Status terpotong; kartu "Jam lembur terbanyak" di bawah.

## Target
**Kehadiran** (GM/Admin; Lead = tim sendiri, judul "Kehadiran tim"):
1. Kepala "Kehadiran" · "<tanggal> · <shift> <jam>"; aksi: seg Harian / Rekap bulanan / Koreksi (n) (tautan ke `attendances.recap` dan halaman koreksi yang ada) + Ekspor. "Evaluasi keterlambatan" pindah ke tab/tautan di Rekap bulanan.
2. Kartu ringkas: angka besar "13 / 18 hadir · 72% · rata-rata minggu ini 89%" + bar komposisi 4 warna (tepat waktu, terlambat, cuti/sakit/izin, belum absen) + legenda dengan angka (token `--st-*`).
3. Bilah filter satu baris: cari nama/NIK, pemilih tanggal tunggal, departemen, chip status (Semua, Terlambat, Cuti/sakit/izin, Belum absen, Perlu ditinjau) — filter langsung tanpa tombol "Filter".
4. Tabel **semua** karyawan aktif pada tanggal itu (yang belum absen dan yang cuti ikut tampil): Karyawan, Status (pill), Masuk, Pulang, Lokasi ("Kantor · 38 m" / "Luar radius · 380 m" merah), Bukti (ikon wajah/lokasi), Catatan, aksi: "Tinjau" (perlu ditinjau), "Ingatkan" (belum absen; route `dashboard.remind-absent` yang sudah ada), atau `…`. Baris perlu ditinjau disorot.
5. Hapus kolom Shift dan Wajah bila nilainya sama untuk semua baris (tampilkan shift di sub-judul).

**Rekap Taiwan** (`attendances.recap` untuk `isReadOnlyViewer`):
1. Kepala "Kehadiran" · "Rekap final <bulan> · n hari kerja"; pill "Baca saja"; seg bulan-bulan terkunci (terbaru dulu).
2. Banner kuning "Hanya bulan yang sudah dikunci Management. Dikunci <nama> · <tanggal>. <bulan berjalan> masih berjalan dan muncul di sini setelah dikunci."
3. Strip: Kehadiran rata-rata, Terlambat (kali), Cuti/sakit/izin (hari), Alpa (hari).
4. Kartu "Kehadiran per departemen" (bar %).
5. Tabel: Karyawan, Hadir, Terlambat, Cuti, Sakit/izin, Alpa, Kehadiran %. Tanpa jam/lokasi/ekspor (aturan PERAN-3 tetap).
6. Belum ada bulan terkunci → empty state ringkas (sudah ada) tanpa kartu kosong lain.

**Cuti & izin** (GM):
1. Kepala "Cuti & izin" · "<bulan> · n menunggu"; aksi: Kuota cuti (sekunder) + Ajukan atas nama (utama, bila diizinkan).
2. Kartu "Minggu ini" Sen–Jum saja (5 kolom), hari ini berbingkai merah, entri berwarna per jenis; tautan "Kalender bulan ini" bila ada halaman kalender (bila tidak, tanpa tautan).
3. Seg Menunggu / Disetujui / Ditolak / Semua + cari nama + pilihan jenis.
4. Tabel: Karyawan, Jenis, Tanggal, Durasi ("2 hari kerja" / "tiba 10:00"), Saldo ("12 → 11 hari" hanya untuk cuti tahunan), Status (satu pill "Menunggu · GM"), aksi "Putuskan" (merah, buka item di Persetujuan) atau `…`.
5. Hapus 4 kartu pastel.

**Lembur** (GM):
1. Kepala "Lembur" · "<bulan> · batas 40 jam per orang per bulan"; aksi: Ekspor saja. "Tambah pengajuan" hanya bila diputuskan pemilik bahwa GM mengajukan lembur atas nama (prototipe tidak punya) → hapus dari kepala; bila fitur dipakai, pindahkan ke menu `…`. Catat di laporan.
2. Strip: Total jam disetujui (n orang), Estimasi biaya (dibayar bersama gaji <bulan>; dari `OvertimeEstimateService` yang sudah ada), Menunggu (diputuskan GM), Mendekati batas (n orang + nama terdekat "38 / 40 jam").
3. Dua kolom: tabel (Karyawan, Tanggal + jam, Durasi, Total bulan ini "38 / 40 jam", aksi Putuskan/`…`) + kartu "Jam lembur per orang" (bar dengan batas 40).
4. Banner "Integrasi Upah Lembur" dihapus; kalimatnya jadi sub di sel Estimasi biaya.

## Tugas
1. Susun ulang tiga view + rekap Taiwan sesuai target; data (komposisi hari ini, semua karyawan per tanggal, estimasi biaya, mendekati batas, per departemen) di controller/service yang ada.
2. Halaman turunan yang dulu di submenu (Rekap bulanan, Evaluasi, Kuota cuti) punya jalan masuk dari halaman induk; setelah itu hapus submenu terkait di sidebar (lanjutan VIS-3).
3. 375 px: tabel menjadi kartu per baris atau dapat digeser dengan tanda (VIS-2); bilah filter membungkus.

## Test
- Perbarui test halaman Kehadiran/Cuti/Lembur yang memeriksa teks lama ("Kehadiran harian", "Pengajuan & Monitoring Lembur", "Tambah Pengajuan", "Filter").
- Test baru: Kehadiran tanggal X menampilkan baris untuk karyawan yang belum absen; rekap Taiwan dengan bulan terkunci menampilkan strip + tabel tanpa jam.

## Cek lulus
- [x] `pair.cjs` att (GM, Admin, Lead, Taiwan), leave, ot (terang/gelap, 1280/375).
- [x] Jumlah baris tabel Kehadiran = headcount; angka sama dengan Beranda.
- [x] Gate hijau (`pint`, `check-translations.php`, `npm run build`, `phpstan` hanya 1 error lama `ApprovalApiController.php:177`; `php artisan test` 1607 test: 1605 lulus, 1 skip lama, 1 gagal pra-ada tanggal 1 bulan di `AttendanceReviewQueueTest::test_review_filter_displays_queue_and_kpi_on_web`).
