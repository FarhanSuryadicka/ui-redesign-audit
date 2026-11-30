# Fase PERAN-3 — Taiwan Account: payroll baca-saja lengkap dan kehadiran rekap final

> Repo: **web** (`hrms-system-web`) · Ukuran: M · Prasyarat: PERAN-1 dan PERAN-2 selesai.
> Aturan kerja: `PROMPT-MASTER-PERAN.md` (wajib dibaca dulu).

## Tujuan (keputusan pemilik 30 Nov 2026)
Taiwan Account (kantor pusat, khusus tenant PTI):
- **Boleh melihat** rincian gaji setiap karyawan **dan** totalnya (gaji kotor, potongan, gaji bersih per periode, ringkasan per departemen), dalam IDR dan NTD.
- **Tidak boleh** mengubah, membuat, finalisasi, mengunci, membuka ulang, menandai dibayar, mengirim ulang slip, mengunduh file bank, atau mengekspor. Murni baca.
- **Kehadiran: hanya rekap bulanan yang sudah final** (periode yang sudah dikunci Management di `attendance_period_locks`). Tidak melihat absen harian, jam masuk/pulang per hari, lokasi/jarak, foto bukti, catatan karyawan, koreksi, evaluasi, atau matriks harian. Bulan berjalan muncul setelah dikunci. Tanpa ekspor.
- Akses pendaftaran wajah sudah dicabut di PERAN-1; fase ini tidak menyentuhnya lagi.
Acuan tampilan: `../../prototipe-web.html` → peran Taiwan Account → menu Kehadiran dan Penggajian.
Peran lain tidak berubah.

## Fakta kode saat ini (diverifikasi 30 Nov 2026)
- Peran Taiwan hanya bisa diberikan di tenant internal: `Role::PTI_EXCLUSIVE_ROLES` (`app/Models/Role.php:18-22`), ditegakkan di `UserController.php:74,89,114,172,236,297` dan `UserInvitationService.php:41`. Web saja: `EnsureMobileAccountAllowed.php:11` (`WEB_ONLY_ROLES`).
- `User::isReadOnlyViewer()` = `taiwan_account` (`app/Models/User.php:122-125`).
- `PayrollPolicy::viewAny` mengizinkan read-only viewer; `manage` menolak dengan `payrolls.taiwan_readonly` (`app/Policies/PayrollPolicy.php:21,33-34`).
- `payrolls/index.blade.php`: label "Baca saja" (`:52-54`); tombol Komponen gaji **dan "Per departemen"** disembunyikan untuk Taiwan (`:55-64`, `@unless isReadOnlyViewer`), padahal route `payrolls.department-summary` hanya butuh `viewAny`. Total ditampilkan (`:157-167`: kotor, potongan BPJS/PPh21, bersih) dan grafik periode (`:202-247`).
- Mata uang: `PayrollController.php:353-362` memberi Taiwan tampilan `both` (IDR + NTD).
- `historyExport` menolak Taiwan (`PayrollController.php:226`). `period-show.blade.php` memakai `$canManage` untuk tombol aksi (`:16,32`).
- Sidebar Taiwan: `components/sidebar.blade.php:609-` menautkan `payrolls.index` (sudah ada).
- Data sensitif disamarkan untuk Taiwan lewat `app/Support/DataMasker.php:9-12` (NIK, rekening, dll.).

## Fakta kode kehadiran (diverifikasi 30 Nov 2026)
- Semua route kehadiran ada di grup `routes/web.php:369` `permission:view_attendance`, dan Taiwan punya izin itu (`config/role_defaults.php`). Akibatnya Taiwan bisa membuka `attendances.index` (harian, dengan lokasi, bukti, catatan), `attendances.export`, `attendances.evaluation`, `attendances.matrix`, `attendances.recap` dan ekspornya. Hanya ekspor rekap yang ditolak (`AttendanceRecapController.php:57,70`). POST `attendances.evaluation.adjust` dan `.finalize` tidak punya middleware peran; cek apakah controller memanggil `AttendancePolicy::decide` (`app/Policies/AttendancePolicy.php:20-30`).
- Kunci periode sudah ada: tabel `attendance_period_locks` (`company_id`, `period` 'YYYY-MM', `locked_by/at`, `unlocked_by/at`, `unlock_reason`), layanan `app/Services/AttendancePeriodLockService.php` (`isLocked` :15, `lock` :27, `unlock` :62), status dikirim ke view rekap lewat `lockService->statusFor()` (`AttendanceRecapController.php:28-32`).
- Sidebar Taiwan menautkan `attendances.index` (`components/sidebar.blade.php:609-`).

## Tugas
1. **Totals dan ringkasan.** Di `payrolls/index.blade.php`, tampilkan tombol "Per departemen" untuk Taiwan (keluarkan dari blok `@unless`; Komponen gaji tetap tersembunyi). Pastikan `payrolls.department-summary` dan `payrolls.period.show` terbuka untuk Taiwan dan menampilkan total periode (kotor, potongan, bersih) dalam IDR dan NTD sesuai pola `currency=both`. Jangan membuat perhitungan NTD baru; pakai konverter yang ada (`PayrollNtdConverter`).
2. **Rincian per karyawan.** Taiwan bisa membuka rincian (`payrolls.show`) dan slip (`payrolls.slip`) setiap karyawan. Nomor rekening/NIK tetap disamarkan oleh `DataMasker` (jangan dibuka).
3. **Tidak ada aksi.** Sapu view payroll (`payrolls/*.blade.php`): setiap tombol/form aksi (finalize, lock, reopen, refresh, generate, mark-paid, resend-slip, correction, create, components store/update, settings, evaluation decide, bank-file, recap, export) harus dibungkus `@can('manage', Payroll::class)` atau `$canManage`. Server sudah menolak lewat `manage`; pastikan juga route GET `bank-file`/`recap` di grup `manage_payroll` menolak Taiwan.
4. **Kehadiran rekap final.**
   - Taiwan hanya boleh membuka `attendances.recap`. Semua route kehadiran lain (harian, ekspor, evaluasi, matriks, peringatan, adjust, finalize, lock/unlock) → 403 untuk Taiwan. Pasang di satu tempat (mis. middleware kecil atau cek `isReadOnlyViewer()` di controller yang bersangkutan), jangan mencabut `view_attendance` karena beranda Taiwan memakainya; cek dulu dampaknya dengan grep `view_attendance`.
   - `attendances.recap` untuk Taiwan: pilihan bulan hanya periode yang **terkunci** untuk perusahaannya (terbaru dulu). Bulan tidak terkunci di query string → tampilkan bulan terkunci terbaru, atau keadaan kosong "Belum ada bulan yang dikunci" bila tidak ada. Sembunyikan tombol kunci/buka/ekspor dan tautan ke detail harian. Kolom: hadir, terlambat (kali), cuti, sakit/izin, alpa, % kehadiran per karyawan, plus ringkasan per departemen bila datanya sudah ada di payload; tanpa jam, lokasi, foto, catatan.
   - Tampilkan catatan: "Hanya bulan yang sudah dikunci Management. <Dikunci oleh nama · tanggal>."
   - Sidebar Taiwan: menu Kehadiran menautkan `attendances.recap`.
   - Beranda Taiwan (`dashboard/_taiwan.blade.php` + `TaiwanDashboardService`): angka kehadiran memakai bulan terkunci terbaru dan diberi label bulannya, bukan data hari ini. Cek apakah beranda menampilkan daftar absen hari ini/nama yang belum hadir; bila ada, hapus untuk Taiwan.
   - Catatan: setelah PERAN-1, kunci/buka periode absensi adalah pekerjaan Management (lihat PERAN-1 tabel tugas 2).
5. **Test** `tests/Feature/TaiwanPayrollReadOnlyTest.php` dan `tests/Feature/TaiwanAttendanceFinalRecapTest.php`:
   - Taiwan → 200: `payrolls.index`, `payrolls.history`, `payrolls.department-summary`, `payrolls.period.show`, `payrolls.show`, `payrolls.slip`; HTML memuat total gaji bersih dan nominal per karyawan.
   - Taiwan → 403: semua POST/PUT payroll, `payrolls.period.bank-file`, `payrolls.period.recap`, `payrolls.history.export`, `payrolls.settings.edit`, `payrolls.components` (bila route ini butuh izin kelola; cek dulu).
   - HTML halaman payroll untuk Taiwan tidak memuat `action=` ke route aksi payroll dan tidak memuat tombol "Finalisasi", "Kunci", "Buka kembali", "Tandai dibayar".
   - Nomor rekening di slip tetap tersamar.
   - Kehadiran: Taiwan → 403 `attendances.index`, `attendances.export`, `attendances.evaluation`, `attendances.matrix`, POST adjust/finalize/lock/unlock; → 200 `attendances.recap` untuk bulan terkunci; bulan tidak terkunci tidak muncul di pilihan dan datanya tidak dikirim; HTML rekap tidak memuat jam masuk, lokasi, atau catatan karyawan.

## Cek lulus
- [x] Taiwan melihat rincian per orang dan total (IDR + NTD) di daftar, periode, ringkasan departemen.
- [x] Tidak ada tombol aksi yang tampil untuk Taiwan; semua aksi 403 di server.
- [x] Kehadiran Taiwan hanya rekap bulan terkunci; absen harian dan detailnya 403.
- [x] Test baru lulus; gate hijau.
- [ ] Screenshot halaman payroll dan kehadiran sebagai Taiwan Terang/Gelap 1280 dan 375 px, atau "KODE SELESAI - UJI MANUAL TERTUNDA" dengan daftar uji. (`KODE SELESAI - UJI MANUAL TERTUNDA`)

## Laporan akhir
Format PROMPT-MASTER-PERAN LANGKAH 5, ditambah daftar tombol yang dibungkus izin (file:baris).
