<!-- Catatan progres plan sinkronisasi live vs prototipe. Agen menambah baris "<FASE>: SEDANG|SELESAI|KODE SELESAI - UJI MANUAL TERTUNDA|BELUM SELESAI <tanggal jam> — ..." lalu laporannya. Baris hanya ditambah di akhir file. Belum ada fase dikerjakan. -->

SYNC-1: SEDANG 2026-12-02 13:43
SYNC-1: KODE SELESAI - UJI MANUAL TERTUNDA 2026-12-02 13:53 — commit 33fd848..2be4c8c

| Tugas | status | commit | test | catatan |
|---|---|---|---|---|
| 1. Inspeksi shell, sidebar, layout, dashboard | selesai | — | — | `sidebar.blade.php`, `layouts/app.blade.php`, `clean-ui.css`, `dashboard/_*.blade.php` |
| 2. Menu sidebar `company_admin`, `manager_hrd`, `rd_leader` + gate `leave-requests` & redirect `/users/invitations` | selesai | `33fd848`, `d51dec5` | `SidebarLeaveOvertimeMenuTest` & `RoleSplitAccessTest` (25/25 lulus) | `rd_leader` dapat melihat `Cuti tim`; `Pengaturan` & `Pengaturan platform` dipindah ke footer |
| 3. Truncate 1-baris brand & rapikan footer profil sidebar | selesai | `d51dec5` | `npm run build` lulus | `.ws .grow b` 1-line ellipsis; `.me` full-width dengan tombol `Keluar` di bawahnya |
| 4. Breadcrumb level-1, banner read-only CEO/Taiwan di atas topbar, link kartu `.lk` | selesai | `d51dec5`, `2be4c8c` | `npm run build`, HTTP 200/302 7 role lulus | `.ro` di atas `.topbar`; `.lk` merah di header kartu |
| 5. Active state sidebar, breadcrumb, & tombol netral Employee `/dashboard` + `+ Ajukan ke pusat` R&D Leader | selesai | `d51dec5`, `2be4c8c` | HTTP 200 lulus; visual browser tertunda (`DevToolsActivePort` tidak ada) | `Aplikasi mobile` aktif di `/dashboard`, tombol `Ke Akun saya` `.btn.ghost` |
SYNC-2: SEDANG 2026-12-02 13:55
SYNC-2: KODE SELESAI - UJI MANUAL TERTUNDA 2026-12-02 14:02 — commit 82511ec..e4f0d4c
TITIK CEK — perlu review pemilik (demo `/reports` & `/approvals`)

| Tugas | status | commit | test | catatan |
|---|---|---|---|---|
| 1. Layout `/reports` sesuai `prototipe-laporan.html` | selesai | `82511ec`, `e4f0d4c` | `ReportManagementTest` & `P29CompanyModuleEnhancementsTest` (32/32 lulus), `npm run build` lulus | Bagian Rekap 6 kartu (`Buka`, `Unduh`, badge `XLSX/PDF/CSV`), Dokumen 3 kartu (`Lihat contoh`), tombol `Jadwal kirim`, `Unduhan terakhir`, & `Kirim otomatis` |
| 2. Ikon SVG kartu `Pengaturan payroll` di `/settings` | selesai | `2d8ba38` | `pint --test` lulus | Ganti `'icon' => 'cog'` → `'set'` di `resources/views/settings/index.blade.php` |
| 3. Empty state tunggal di `/approvals` | selesai | `02104ad`, `e4f0d4c` | `EnterpriseOverhaulRegressionTest` lulus | Render 1 `.card` `<x-ui.empty>` saat `$unifiedRequests` kosong; visual browser tertunda (`DevToolsActivePort` tidak ada) |
SYNC-3: SEDANG 2026-12-02 14:02
SYNC-3: KODE SELESAI - UJI MANUAL TERTUNDA 2026-12-02 14:10 — commit 2fbe8dd..44b16af
TITIK CEK — perlu review pemilik (audit ulang 7 role)

| Tugas | status | commit | test | catatan |
|---|---|---|---|---|
| 1. Perbaiki typo `Tim Tim`, `Marketting`, `Assiten Manager`, copywriting & breadcrumb | selesai | `2fbe8dd` | `pint --test`, `phpstan` (0 error di file diubah), `LocalizationTest`, `ReimbursementManagementTest` | Guard `Tim` ganda di `_lead.blade.php`; ubah `Marketting`/`Assiten Manager` di seeder/service/print/lang; hapus `PTI` di `leave.php` & `attendances.php`; sembunyikan `Ekspor` untuk Taiwan & perbaiki breadcrumb `/departments/structure` & `/settings/office` |
| 2. Rapikan `/dashboard` Super Admin | selesai | `632046e` | `P210SuperAdminEnhancementsTest`, `RoleSplitAccessTest` | H1 & breadcrumb `Platform`; brand sidebar `HRMS Platform / Penyedia layanan`; perlebar input search; aksi baris `Hubungi` (trial) & `...` (aktif) |
| 3. Ganti label mentah di `/audit-logs`, `/platform/plans`, `/roles` | selesai | `e768260` | `P210SuperAdminEnhancementsTest`, `EnterpriseOverhaulRegressionTest` | Pakai `entityLabel()` & terjemahan `audit_logs.subjects` di `/audit-logs`; hapus slug mentah & petakan modul ke label ID dalam grid `auto-fit` di `/platform/plans`; hapus slug teknis & bedakan tombol `Detail` (ghost) vs `Atur Izin Role` (primer) di `/roles` |
| 4. Hapus filter ganda `/companies`, seimbangkan grid `/settings/integrations`, hierarki tombol `/platform/settings` | selesai | `44b16af` | `npm run build`, 62/62 test terkait lulus | Hapus `<select name="status">` duplikat di `/companies`; masukkan kartu `Email Keluar` ke `.g.g2` (4 kartu 2×2) di `/settings/integrations`; tombol Seksi 2–4 jadi `.btn.sm.ghost` di `/platform/settings`; verifikasi browser tertunda (`DevToolsActivePort` tidak ada) |

SYNC-1: SELESAI 2026-12-03 05:31 — verifikasi visual browser 7 role lulus (`chrome-devtools-full`)
SYNC-2: SELESAI 2026-12-03 05:31 — verifikasi visual browser `/reports`, `/settings`, `/approvals` lulus (`chrome-devtools-full`)
SYNC-3: SELESAI 2026-12-03 05:31 — verifikasi visual browser 7 role & halaman target lulus (`chrome-devtools-full`)
