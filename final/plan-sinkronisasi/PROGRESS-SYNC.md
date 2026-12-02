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
