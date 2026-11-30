# Fase VIS-4a — Beranda Management (GM) dan R&D Leader

> Repo: **web**. Ukuran: M. Prasyarat: VIS-3 selesai.
> Aturan kerja: `PROMPT-MASTER-VISUAL.md`. Bukti: `bukti/gm-home-light.png`, `bukti/lead-home-light.png`, `bukti/gm-home-375-web.png`.

## Tujuan
Beranda GM dan Lead menjawab "apa yang harus saya putuskan sekarang" di atas, lalu kondisi tim hari ini, sesuai `prototipe-web.html` `PAGES['gm:home']` (:718-735) dan `PAGES['lead:home']` (:737-752).

## Fakta kode (diverifikasi 30 Nov 2026)
- GM dan Lead memakai isi bawaan `resources/views/dashboard.blade.php` (528 baris; pemilihan partial `:32-40`, GM/Lead jatuh ke `@else`). Data dari `app/Http/Controllers/DashboardController.php::index` (`:29`, array `$dashboard` `:510-560`) dan `app/Services/DashboardRolePayloadService.php` (`payroll_ring` dengan pemetaan tahap `:82`).
- Susunan sekarang (GM): kepala (3 tombol: Tambah karyawan, Unduh ringkasan, Buka Inbox · n) → 4 kartu pastel → "Perlu tindakan" grid 6 jenis (`:125-`) → "Payroll <bulan>" cincin 1/4 + stepper vertikal (`:213-270`) → "Kehadiran minggu ini" (`:359-`) → "Tidak masuk hari ini" (`:385-`) → Ulang tahun / Kontrak habis / Pengumuman.
- Lead: susunan sama, tanpa payroll; "Perlu tindakan" berisi jenis yang tidak bisa Lead putuskan (Absen perlu ditinjau, Lembur, Koreksi absen, Registrasi wajah).
- 375 px: grid "Perlu tindakan" bertumpuk tidak sejajar (`bukti/gm-home-375-web.png`).
- Data yang sudah ada: daftar pengajuan menunggu dengan `approve_url`/`reject_url` (`app/Services/ApprovalInboxQuery.php`, dipakai `approvals/index.blade.php:249,260`); tren 14 hari `attendance_trend_14d` (`DashboardController.php:557`); daftar cuti hari ini `away_today` (`:542`); tahap payroll (`DashboardRolePayloadService` `:82`); ke pusat per langkah (dipakai `_ceo`/`_taiwan`, `DashboardRolePayloadService.php:60-72`).

## Target susunan
**GM** (prototipe :730-734):
1. Kepala: "Selamat pagi, <nama depan>" · sub "<hari, tanggal> · <nama shift> <jam masuk – pulang>" (dari service, VIS-1b B12). Aksi: Unduh ringkasan (sekunder) + Tambah karyawan (utama, bila `can('manage', Employee)`; buka pilihan "Isi formulir" / "Unggah Excel" seperti `addEmp()` :813 memakai route `employees.create` / `employees.import`).
2. Hero merah "Menunggu keputusan Anda": jumlah total (sumber tunggal VIS-1a B3), "· n lewat 2 hari" bila ada, chip per jenis (cuti & izin, lembur, reimburse, ke pusat) yang membuka Persetujuan dengan filter, tombol "Mulai putuskan" ke pengajuan terlama, teks "Terlama: <nama> · <jenis> · <umur>". Antrean kosong → hero tenang (`.hero.calm` :124) "Antrean kosong · Semua pengajuan sudah diputuskan" + "Lihat riwayat".
3. Strip angka (VIS-2) 4 sel: Hadir tepat waktu n/total + shift; Terlambat + rata-rata menit; Cuti, sakit, izin + rincian; Belum absen + "Lewat <jam> · Kirim pengingat" (route `dashboard.remind-absent` sudah ada, `routes/web.php:138-140`, dipakai `dashboard.blade.php:114`).
4. Dua kolom: **Antrean keputusan** (5 teratas: ikon jenis, nama · jenis, tanggal, umur, tombol Tolak + Setujui memakai `reject_url`/`approve_url` yang sudah ada; Tolak wajib alasan dengan modal yang sama seperti layar Persetujuan) + **Belum hadir hari ini** (belum absen + cuti/sakit/izin, pill status; angka = jumlah baris, VIS-1a B2).
5. Dua kolom: **Kehadiran 2 minggu** (batang bertumpuk tepat waktu/terlambat/tidak masuk per hari kerja dari `attendance_trend_14d`, hari ini ditebalkan, tautan Rekap bulanan) + **Payroll <bulan>** ringkas: stepper horizontal 4 kolom (Tarik data / Hitung / Finalisasi / Slip & rekap) seperti `.steps` prototipe, pill "Perlu finalisasi"/"Final", "Total gaji bersih <bulan>", "Dibanding <bulan lalu>", tautan Buka.
6. Hapus dari beranda GM: kartu pastel, "Perlu tindakan" grid, "Ulang tahun bulan ini", "Kontrak habis bulan ini", "Pengumuman" (tidak ada di prototipe). Data kontrak habis tetap tersedia di halaman Karyawan (chip "Kontrak ≤30 hari" bila > 0).

**Lead** (prototipe :747-751):
1. Kepala: sub "<tanggal> · Tim <departemen> · n orang". Aksi utama "Ajukan ke pusat" hanya bila web punya formulir ke pusat untuk Lead (cek `reimbursements.create` + izin); bila pengajuan hanya dari mobile, **jangan** tampilkan tombol dan catat di laporan.
2. Hero "Pengajuan ke pusat menunggu Anda · langkah 1 dari 4": jumlah + total rupiah, chip per pengajuan, "Tinjau", "Setelah Anda, diteruskan ke GM". Kosong → hero tenang.
3. Strip angka tim (filter departemen Lead).
4. Dua kolom: **Belum hadir hari ini** (tim) + **Pengajuan tim yang sudah lewat Anda** (judul, nama · nominal, pill "Di GM/Di CEO/Di Taiwan/Selesai/Ditolak").
5. **Cuti tim minggu ini**: strip 5 hari Sen–Jum dengan nama yang cuti/izin per hari (pakai kalender minggu yang sudah ada di `leave_requests/index.blade.php` sebagai partial bersama bila bisa).
6. Catatan `.note.in`: "Cuti, izin, dan lembur anggota tim diputuskan GM." ⏸K5: tanpa tautan "Cuti tim" (jawaban pemilik).
7. Hapus: grid "Perlu tindakan" berisi jenis yang tidak bisa Lead putuskan, kartu Ulang tahun/Kontrak/Pengumuman.

## Tugas
1. Pindahkan isi GM dan Lead ke partial `dashboard/_gm.blade.php` dan `dashboard/_lead.blade.php` (pemilihan di `dashboard.blade.php:32-40`), agar `dashboard.blade.php` tidak lagi bercabang per peran di dalam.
2. Siapkan data baru di controller/`DashboardRolePayloadService` (bukan di view): antrean 5 teratas + jenis per hitungan, pengajuan terlama, belum hadir (VIS-1a B2), tren 14 hari bertumpuk, ringkasan payroll (total bersih bulan ini dan bulan lalu dari data yang ada), pengajuan tim lewat Lead, cuti tim minggu ini.
3. Komponen bersama baru (dipakai lagi di VIS-4b/VIS-5): `x-ui.hero` (merah + tenang), `x-ui.steps` (stepper horizontal), `x-ui.stacked-bars`. Gaya dari `prototipe-web.html:122-130` dan `.steps`, warna hanya token.
4. 375 px: hero satu kolom (tombol di bawah), strip angka 2×2, dua kolom jadi satu.

## Test
- Perbarui `DashboardRolePayloadTest`, `RoleSplitNavigationTest` (stepper payroll "Perlu finalisasi"/"Final" tetap ada), test beranda yang memeriksa "Perlu tindakan"/"Ulang tahun" (ATURAN TEST).
- Test baru: GM dengan 0 pengajuan → hero tenang; dengan n pengajuan → angka hero = badge sidebar; Lead hanya melihat pengajuan `pending_lead` di hero.

## Cek lulus
- [x] `pair.cjs` GM dan Lead (terang/gelap, 1280/375) sesuai susunan target; selisih karena ⏸ atau DATA BELUM ADA ditulis: Lead tanpa tombol "Ajukan ke pusat" (`reimbursements.create` tidak ada di web) & tanpa tautan "Cuti tim" (⏸K5).
- [x] Setujui dari Beranda bekerja dan angka hero turun; Tolak meminta alasan (`#gmRejectModal` dengan `rejection_reason` `required`, form POST ke `approve_url`/`reject_url`).
- [x] Gate hijau (`pint` passed, `phpstan` 1 error pre-existing di `ApprovalApiController.php:177`, `check-translations.php` 0 missing, `npm run build` passed, `php artisan test` 1602 tests: 1601 passed, 1 skipped pre-existing).
