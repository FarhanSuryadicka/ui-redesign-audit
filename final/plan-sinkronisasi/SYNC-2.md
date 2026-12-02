# Fase SYNC-2 — Halaman Laporan (`prototipe-laporan.html`) & Bug UI Halaman

> Repo: **web** (`hrms-system-web`) · Ukuran: L · Acuan: `../../prototipe-laporan.html` & `../../prototipe-web.html`
> Aturan kerja: `PROMPT-MASTER-SYNC.md` (wajib dibaca dulu).

## Tujuan
Menyelaraskan halaman `/reports` dengan `prototipe-laporan.html` serta memperbaiki bug visual yang langsung terlihat pada `/settings` dan `/approvals`.

## Temuan Audit & Bukti
1. **Halaman `/reports` (`./bukti/management-reports-live.png`) vs `prototipe-laporan.html`**:
   - Live masih menampilkan 6 stat card ringkas polos (`0%`, `0 hari`, `0 jam`, `Rp 0`, `Rp 0`, `0%`) + bar `Kehadiran per departemen`.
   - Prototipe laporan memiliki:
     - Tombol **`Jadwal kirim`** di header halaman.
     - Bagian **Rekap**: 6 kartu (`Kehadiran`, `Cuti & izin`, `Lembur`, `Penggajian`, `Reimburse & ke pusat`, `Turnover`) lengkap dengan deskripsi, angka ringkas, tombol **`Buka`** (pratinjau di layar), tombol **`Unduh`**, serta badge format **`XLSX` / `PDF` / `CSV`**.
     - Bagian **Dokumen**: 3 kartu (`Slip gaji`, `Kartu absensi bulanan`, `Surat peringatan`) dengan tombol **`Lihat contoh`**.
2. **Ikon Kosong di `/settings` (`./bukti/admin-perusahaan-settings-live.png`)**:
   - Kartu `Pengaturan payroll` di bagian `KEUANGAN & SISTEM` memiliki kotak ikon merah muda tanpa ikon SVG.
3. **Empty State Ganda di `/approvals` (`./bukti/management-approvals-live.png`)**:
   - Saat tidak ada pengajuan menunggu, panel kiri (daftar) dan panel kanan (detail) keduanya menampilkan blok `Semua sudah diputuskan / Pengajuan baru akan muncul di sini.` secara ganda.
4. **Halaman `/reports/payrolls` (`./bukti/management-reports-payrolls-live.png`)**:
   - Kepala halaman memiliki 5 tombol setara (`Lihat Laporan Lembur`, `Laporan Gabungan`, `CSV`, `Excel`, `PDF`) plus tautan duplikat `< Kembali` di atas H1 (sudah ada `<` di topbar).
5. **Halaman `/settings/approval-flow` (`./bukti/admin-settings-approval-flow-live.png`)**:
   - Menampilkan 5 tombol merah primer `Ubah` bertumpuk, raw key `Company_admin`, dan tombol header `Buka inbox` untuk Admin Perusahaan (padahal `/approvals` 403).
6. **Sub-tab Kehadiran (`/attendances/recap` & `/attendances/corrections`)**:
   - **`/attendances/corrections`** (`./bukti/management-attendances-corrections-live.png`): tab status `Menunggu Disetujui Ditolak Dibatalkan Semua` ter-render sebagai teks polos tanpa styling pill/tab; placeholder input `Cari nama atau NIK kary` terpotong; menu sidebar `Kehadiran` tidak aktif merah.
   - **`/attendances/recap`** (`./bukti/management-attendances-recap-live.png`): kepala halaman punya 5 tombol (`Kunci Rekap`, switcher, `Evaluasi Keterlambatan Presensi`, `Unduh Detail Harian`, `Unduh Excel`); tombol `Kunci Rekap` putih terang di dark mode; ada 2 tombol merah primer (`Unduh Excel` + `Terapkan Filter`); menu sidebar `Kehadiran` tidak aktif merah. Prototipe (`prototipe-web.html` tab `Rekap bulanan`) jauh lebih ringkas (hanya switcher + `Ekspor` + banner info + tabel ringkas).

## Tugas
1. Periksa controller dan view `/reports` (`ReportController` / `resources/views/reports/*.blade.php`) dan implementasikan layout `prototipe-laporan.html` (bagian Rekap 6 kartu dengan `Buka`, `Unduh`, format badge `XLSX/PDF/CSV`, bagian Dokumen 3 kartu dengan `Lihat contoh`, dan `Jadwal kirim`).
2. Tambahkan ikon SVG yang sesuai pada kartu `Pengaturan payroll` di `resources/views/settings/index.blade.php`.
3. Perbaiki `resources/views/approvals/index.blade.php` agar saat antrean kosong tidak merender 2 empty state identik berdampingan.

## Cek Lulus
- [x] `./vendor/bin/pint --test` lulus
- [ ] `./vendor/bin/phpstan analyse --memory-limit=2G` (0 error pada file SYNC-2; 1 pre-existing error di `app/Http/Controllers/Api/ApprovalApiController.php:177`)
- [ ] `php artisan test` (32/32 test laporan & 22/24 test regresi/i18n/matrix lulus; 2 kegagalan pre-existing di luar SYNC-2: `dashboard/_gm.blade.php:75` pada `TranslationCheckerScriptTest` dan `AttendanceCorrectionApiTest:114`)
- [x] `npm run build` lulus
- [x] Verifikasi visual `/reports`, `/settings`, dan `/approvals` di browser cocok dengan prototipe (diverifikasi via `chrome-devtools-full` pada `http://127.0.0.1:8000`: 6 kartu Rekap + 3 kartu Dokumen + `Jadwal kirim` di `/reports`, ikon `#i-set` di `/settings`, dan single empty state di `/approvals`)
