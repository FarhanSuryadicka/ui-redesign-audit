<!-- Catatan progres plan visual web. Agen menambah baris "<FASE>: SEDANG|SELESAI|KODE SELESAI - UJI MANUAL TERTUNDA|BELUM SELESAI|BERHENTI <tanggal jam> — ..." lalu laporannya. Baris hanya ditambah di akhir file. Belum ada fase dikerjakan. Audit dasar: 30 Nov 2026, repo web main @ 5a3d4a7. -->
VIS-0: SEDANG 2026-11-30 19:08
VIS-0: SELESAI 2026-11-30 19:20 — tanpa commit repo web (alat/seed.php + bukti-vis0/)
| Tugas | status | commit | test | catatan |
|---|---|---|---|---|
| 1. Perbaiki alat/seed.php | selesai | — | — | admin company_id, taiwan@demo.local, absen 2-25 Nov, payroll Nov via PayrollService (BPJS+PPh21), lock Okt, 3 shared_files, head dept |
| 2. Uji alat/README.md dari nol | selesai | — | — | migrate, seed, server, shot.cjs proto+web (99 hal HTTP 200, 0 overflow 375px), pair.cjs light |
| 3. Simpan report-web.json + 7 home PNG | selesai | — | — | Disimpan ke plan-visual/bukti-vis0/ |
VIS-1a: SEDANG 2026-11-30 19:21
VIS-1a: SELESAI 2026-11-30 19:40 — commit bab25cd..9c0667e
| Tugas | status | commit | test | catatan |
|---|---|---|---|---|
| B1. Status ke pusat di layar Persetujuan | selesai | bab25cd | ReimbursementFourTierApprovalTest (8/8), ApprovalApiTest (17/17) | Tambah `is_open`, `can_decide`, `tier_history` di `ApprovalInboxQuery` & `ApprovalController`; stepper 4 langkah + policy note di `approvals/index.blade.php` + 9 key `lang/en.json` |
| B2. Angka kehadiran satu definisi | selesai | d9ffd16, 9c0667e | AttendanceTodayBreakdownTest (1/1), P14KpiAndCountsFixTest (7/7) | Tambah `AttendancePunctualityService::todayBreakdown()` dipakai `DashboardController` (termasuk scope tim Lead & daftar `away_today` cuti+belum absen) dan `AttendanceController` |
| B3. Satu sumber jumlah persetujuan | selesai | 3f599e2 | ApprovalCountsConsistencyTest (1/1) | `ApprovalInboxQuery::summaryForUser()` dipakai `View::composer('components.sidebar')`, `DashboardController`, `ApprovalController`, `ApprovalNotificationPreferenceService::pendingApprovalsCount()` |
- Catatan gate: `pint` passed, `check-translations.php` 0 missing (6892 translated), `npm run build` passed, `php artisan test` 1590 tests (1589 passed, 1 skipped pre-existing), `phpstan` 1 error pre-existing (`ApprovalApiController.php:177`, 0 error baru).
- Fakta kode: `ApprovalController::index()` membangun `$unifiedRequests` sendiri (bukan dari `ApprovalInboxQuery`), jadi `can_decide`, `is_open`, dan `tier_history` ditambahkan di keduanya.

VIS-1b: SEDANG 2026-11-30 19:44

VIS-1b: SELESAI 2026-11-30 20:05 — commit 7e637e2..6b90b04
| Tugas | status | commit | test | catatan |
|---|---|---|---|---|
| B4. Rekap bulanan tidak menghitung hari depan | selesai | 7e637e2 | AttendanceRecapTest (6/6), TaiwanAttendanceFinalRecapTest, AttendancePeriodLockTest (12/12) | `AttendanceRecapService::buildEmployeeRow()` beri `tone: 'future', code: ''` untuk tanggal > hari ini & < `join_date`, `tone: 'pending'` (Belum absen) untuk hari ini; `AttendanceRecapDetailExport` lewati kode kosong |
| B5. Pengajuan cuti 0 hari kerja ditolak | selesai | bb76fce | LeaveContextApiTest, LeaveManagementTest, LatePermissionTest, LeaveOvertimePayrollApiTest (33/33) | `LeaveQuotaService::validateLeaveSubmission()` tolak `workDaysBetween === 0` (kecuali `LATE_PERMISSION`) dengan `"Tanggal yang dipilih bukan hari kerja."`; `LeaveRequestController::store()` lempar `ValidationException` (422 JSON / redirect error web) |
| B6. Payroll (grafik, BPJS/PPh21, status) | selesai | 232573f | PayrollManagementTest, PayrollHistoryTest (40/40) | `payrolls/index.blade.php` ganti `--info` → `--chart`, status periode pakai `payrolls.status_*` + `Sebagian`; `PayrollController` susun 6 bulan urut naik; `PayrollDetail` cocokkan komponen & `"PPh 21"`, tampilkan `—` + `"Rincian potongan tidak tersedia"` bila tanpa rincian. `period-show.blade.php` sudah menyembunyikan finalisasi saat terkunci/paid |
| B7. Notifikasi ke penerima yang benar | selesai | 1ae2749, 6b90b04 | NotificationFeatureTest, PushNotificationTest, TaiwanWeeklySummaryTest (37/37), MobileNotificationApiTest (4/4) | `NotificationService::getForUser()` hapus `$isSuperAdmin` dari notifikasi operasional tenant; reimburse/ke pusat disaring per peran (`pending_lead`, `pending_ceo`, `pending_taiwan`, GM lokal `pending` + `pending_gm`) |
| B10. Kartu pengaturan terkunci | selesai | 363252a | RoleSplitAccessTest (23/23) | `settings/index.blade.php` hanya merender kartu dengan `$card['show']` benar; tidak ada `.setc.locked` |
| B11. Sidebar terpotong | selesai | d01586a | AppShellLayoutTest, GlobalCssAndLayoutFixTest (24/24), `npm run build` | `resources/css/clean-ui.css` `.nav` tampilkan scrollbar tipis (`4px`, `var(--ln2)`) |
| B12. Jam masuk tertulis mati | selesai | 9632577 | AttendanceTodayBreakdownTest, P14KpiAndCountsFixTest (9/9) | `DashboardController` kirim `shift_name` & `shift_start` dari `AttendancePunctualityService::defaultShift()`/`startTime()`; `dashboard.blade.php` pakai nilai dinamis |
- Verifikasi B9 (data VIS-0): Beranda CEO tampilkan `Kehadiran rata-rata=97,7%`, `Biaya gaji Nov=Rp 188,70jt (+0,3% vs Okt)`, `Lembur bulan ini=34jam`, grafik tren `23` batang (bukan artefak datar).
- Test yang diubah (B7 hapus `super_admin` dari notifikasi operasional tenant):
  - `NotificationFeatureTest::test_pending_leave_request_appears_in_header_notifications`: `$this->superAdmin` → user `manager_hrd`
  - `NotificationFeatureTest::test_portal_channel_off_empties_header_bell`: `$this->superAdmin` → user `manager_hrd`
  - `MobileNotificationApiTest::setUp`: `Role` `'super_admin'` → `'manager_hrd'` (dengan `company_id`)
- Catatan gate: `pint` passed, `check-translations.php` 0 missing (6897 translated), `npm run build` passed, `php artisan test` 1598 tests (1597 passed, 1 skipped pre-existing), `phpstan` 1 error pre-existing (`ApprovalApiController.php:177`, 0 error baru).
- TITIK CEK — perlu review pemilik.

VIS-2: SEDANG 2026-11-30 20:07

VIS-2: SELESAI 2026-11-30 20:32 — commit b00c672..dd3f251
| Tugas | status | commit | test | catatan |
|---|---|---|---|---|
| 1. Strip angka (`.kpis`/`.kpi`) | selesai | b00c672 | visual (light/dark 1280/375) | Satu kartu berbingkai, garis pemisah, `.t1–t4` titik warna netral, `.ic-b` disembunyikan, auto `k2`/`k3`/`k5` via `:has()` |
| 2. Angka + satuan | selesai | b00c672 | visual (CEO/OT/Report) | `.kpi .v small` beri `margin-left:4px`, `14px`, `--fnt` |
| 3. Tabel scroll shadow & sticky action | selesai | b00c672 | visual (Cuti/Payroll/Pengumuman) | `.tbl-wrap` bayangan `background-attachment:local/scroll`; `.tbl th.act, td.act, td[data-actions]` sticky kanan `--sf` |
| 4. Empty state compact & hapus dobel | selesai | 74ee911 | visual | Prop `compact` di `x-ui.empty` (padding 20px, ikon 40px); hapus tombol duplikat di `shared_files` & `announcements` |
| 5. Sembunyikan chip bernilai 0 | selesai | 0d4c676 | `EmployeeManagementTest` (12/12) | Komponen `x-ui.filter-chip` dipakai di 6 halaman; chip 0 disembunyikan kecuali aktif/`alwaysShow` |
| 6. Kepala halaman (`x-ui.page-header`) | selesai | — | — | `.mh` & `x-ui.page-header` sudah sesuai `.ph` (24px, sub-judul, aksi kanan); penerapan per halaman di VIS-4–VIS-9 |
| 7. Nama halaman baku | selesai | 1ceeaae, fdb601a, dd3f251 | `I18nLocalizationTest`, `OvertimeManagementTest`, `ReportManagementTest`, `AttendanceManagementTest`, `LocalizationTest`, `SharedFileManagementTest`, `IntegrationsSettingsTest`, `GlobalCssAndLayoutFixTest` | `lang/id/*.php`, `lang/en/*.php`, `lang/en.json`, `h1`, `<title>`, breadcrumb memakai nama baku (termasuk `isRdLeader()` untuk Lead) |
| 8. Istilah status, audit, ukuran berkas | selesai | 8b15e36 | `AuditLogDetailReadableTest`, `AuditLogLabelTest`, `PayrollHistoryTest`, `SharedFileFolderQuotaTest` (18/18) | `payrolls/history` pakai label terjemahan; `AuditLog::entityLabel()` tampilkan nama user; `shared_files` format ID (`dari`, `,`) |
- Test yang diubah (nama halaman baku):
  - `I18nLocalizationTest`: `Pengajuan & Monitoring Lembur` → `Lembur`, `Overtime Requests & Monitoring` → `Overtime`, `Dokumen & Berkas` → `Dokumen`, `Documents & Files` → `Documents`, `Laporan & Rekapitulasi` → `Laporan`, `Reports & Summary` → `Reports`, `Pengaturan Akun & Informasi Sistem` → `Pengaturan`, `Account Settings & System Info` → `Settings`, `System Audit Trail` → `Audit Trail`.
  - `OvertimeManagementTest`: `Pengajuan & Monitoring Lembur` → `Lembur`.
  - `ReportManagementTest`: `Pusat Laporan` → `Laporan`.
  - `AttendanceManagementTest`: `Absensi Karyawan` → `Kehadiran`.
  - `GlobalCssAndLayoutFixTest`: `Reimburse & Pengajuan Pusat` → `Reimburse & ke pusat`.
  - `IntegrationsSettingsTest`: `Integrasi Sistem` → `Integrasi`, `System Integrations` → `Integrations`.
  - `LocalizationTest`: `Documents & Files` → `Documents`, `Dokumen & Berkas` → `Dokumen`, `Employee Face Enrollment` → `Face Enrollment`, `Pendaftaran Wajah Karyawan` → `Pendaftaran wajah`.
  - `SharedFileManagementTest`: `Dokumen & Berkas` → `Dokumen`.
- Catatan gate: `pint` passed, `check-translations.php` 0 missing (6897 translated), `npm run build` passed, `php artisan test` 1599 tests (1598 passed, 1 skipped pre-existing), `phpstan` 1 error pre-existing (`ApprovalApiController.php:177`, 0 error baru), audit visual `report.json` semua HTTP 200 & 0 overflow 375px.

VIS-3: SEDANG 2026-11-30 20:32

VIS-3: SELESAI 2026-11-30 20:46 — commit badb93e..28aeb30
| Tugas | status | commit | test | catatan |
|---|---|---|---|---|
| 1. Pisah blok CEO dari GM | selesai | badb93e | `RoleSplitNavigationTest` | `$isCeo` dan `$isGm` terpisah; menu CEO hanya `Beranda`, `Persetujuan`, `Pantau` (`Karyawan`, `Pengajuan ke pusat`, `Biaya gaji` → `reports.payrolls`, `Laporan`) |
| 2. Kelompok, urutan, label, badge 7 peran | selesai | badb93e | `RoleSplitNavigationTest`, `SidebarSubmenuTest`, `RbacAuthorizationTest` | Hitungan badge `sidebarCounts` disiapkan di `AppServiceProvider` `View::composer('components.sidebar')` (tanpa query di Blade). Submenu tetap dipertahankan sementara sampai VIS-6–VIS-8 |
| 3. Kepala sidebar satu blok tenant | selesai | badb93e | visual (`gm`, `super`, `admin`) | Hapus `<x-product-mark>` di sidebar; satu blok `.ws` dengan sub `HRMS` |
| 4. Blok bawah `.sidebot` & tombol keluar | selesai | badb93e | `AccountSettingsTest`, `ButtonVariantTest` | Hapus `Akun Saya` & `Notifikasi` dari sidebar; `.me` jadi tautan ke `settings.account` + chevron; tombol keluar (`btn danger sm`) dipindah ke `settings/account.blade.php` |
| 5. Hapus submenu Pengaturan Admin | selesai | badb93e | `CompanyPolicySettingsTest` | Admin hanya menampilkan tautan tunggal `Pengaturan` (`settings.index`) |
| 6. ⏸K1 Hapus dropdown `+ Buat` topbar | selesai | badb93e | `RoleSplitNavigationTest` | Dropdown `+ Buat` dihapus dari `layouts/app.blade.php` |
| 7. Breadcrumb topbar peta nama baku | selesai | badb93e | `ReimbursementManagementTest` | Peta `$crumbParents` di `layouts/app.blade.php` (`Beranda › <Induk> › <Halaman>`) |
| 8. Taiwan & karyawan: label `Akun saya` | selesai | badb93e | `P211TaiwanEnhancementsTest`, `P24AccountAndEmployeePortalTest` | Label `Akun & bahasa` / `Akun Saya` diseragamkan ke `Akun saya` |
- Keputusan pemilik (⏸) yang diterapkan:
  - K1: Dropdown `+ Buat` di topbar dihapus.
  - K2: Menu Admin tanpa `Peran & izin` (tetap khusus Super Admin).
  - K3: Menu Taiwan tanpa `Cuti & izin`, `Lembur`, dan `Reimburse` lokal.
  - K4: Menu CEO `Biaya gaji` menuju `reports.payrolls`.
  - K5: Menu Lead tanpa tautan `Cuti tim`.
- Test yang diubah:
  - `RoleSplitNavigationTest::test_every_sidebar_link_returns_200_for_all_seven_roles`: diperluas dari 3 peran ke seluruh 7 peran (`super_admin`, `company_admin`, `manager_hrd`, `ceo`, `rd_leader`, `taiwan_account`, `employee`).
  - `SidebarSubmenuTest`: diperbarui ke label & struktur baru (`Beranda`, `Tenant`, `Perusahaan`, `Paket & kuota`, `Akses`, `Peran & izin`, `Audit trail`, `Status layanan`, `Integrasi`, `Pendaftaran wajah`, `Tim`, tanpa `data-nx="pengaturan"`).
  - `SidebarLeaveOvertimeMenuTest`: `Cuti &amp; Izin` → `Cuti &amp; izin`.
  - `LocalizationTest`: `Absensi` → `Kehadiran`, `Pendaftaran Wajah` → `Pendaftaran wajah`, `Face Enrollment` → `Face enrollment`, `Office & attendance rules` → `Settings`.
  - `RbacAuthorizationTest`: diperbarui ke label menu baru per peran.
  - `AccountSettingsTest`: `My Account` → `My account`.
  - `CompanyPolicySettingsTest`: `route('settings.account')` → `route('settings.index')` (hub pengaturan).
  - `I18nLocalizationTest`: `Audit Trail Sistem` → `Audit trail`.
  - `P210SuperAdminEnhancementsTest`: `Paket & Kuota` → `Paket & kuota`, `Status Layanan` → `Status layanan`.
  - `P211TaiwanEnhancementsTest`: diperbarui ke menu Taiwan K3 (`Pantau`, `Kehadiran`, `Karyawan`, `Penggajian`, `Pengajuan ke pusat`, `Laporan`, tanpa `leave-requests` & `overtimes`).
  - `P24AccountAndEmployeePortalTest`: 2 menu sidebar karyawan (`Aplikasi mobile`, `Akun saya`).
  - `ReimbursementManagementTest`: `Reimbursement` → `Reimburse &amp; ke pusat`.
- Catatan gate: `pint` passed, `check-translations.php` 0 missing (6889 translated), `npm run build` passed, `php artisan test` 1599 tests (1598 passed, 1 skipped pre-existing), `phpstan` 1 error pre-existing (`ApprovalApiController.php:177`, 0 error baru).
- TITIK CEK — perlu review pemilik.


VIS-4a: SEDANG 2026-11-30 20:47

VIS-4a: SELESAI 2026-11-30 21:13 — commit 57734c8..b61a402
| Tugas | status | commit | test | catatan |
|---|---|---|---|---|
| 1. Komponen `x-ui.hero`, `x-ui.steps`, `x-ui.stacked-bars` + CSS | selesai | 57734c8, b61a402 | `ButtonVariantTest`, visual 1280/375 | Gaya token `:root` (tanpa hex baru); `.steps-h` (horizontal 4 kolom), `.schart`, `.week5`, responsif 375px (`overflow375=0`) |
| 2. Payload GM & Lead di `DashboardController` & `DashboardRolePayloadService` | selesai | 3e8c703, b61a402 | `DashboardRolePayloadTest`, `DashboardMetricsTest` | `queueSummary` (5 teratas + `oldest` + `by_type` + `approve_url`/`reject_url`), `stacked_trend_14d`, `leadPastTeamCentralRequests`, `leadWeekLeaves` |
| 3. Partial `dashboard/_gm.blade.php` & `dashboard/_lead.blade.php` | selesai | aec56e9, c67a323 | `P26HrManagementModuleTest`, `RoleSplitNavigationTest`, `AttendanceTodayBreakdownTest` | `dashboard.blade.php` hanya pemilih partial; modal `#addEmpModal` & `#gmRejectModal` (wajib alasan); hapus kartu pastel/Perlu tindakan/Ulang tahun/Kontrak/Pengumuman |
| 4. Test, gate, & audit visual (`pair.cjs`) | selesai | 631f923, c67a323 | 1602 tests (1601 passed, 1 skipped pre-existing) | `pint` passed, `check-translations.php` 0 missing (6928 translated), `npm run build` passed, `phpstan` 1 error pre-existing (`ApprovalApiController.php:177`) |
- Keputusan pemilik (⏸): K5 diterapkan — Beranda Lead tanpa tautan "Cuti tim" di kartu "Cuti tim minggu ini" & catatan `.note.in`.
- Catatan route: `reimbursements.create` tidak ada di `routes/web.php`, jadi tombol "Ajukan ke pusat" di Beranda Lead tidak ditampilkan.
- Test yang diubah:
  - `P26HrManagementModuleTest::test_sdm_dashboard_renders_mockup_cards_and_payload`: ganti assertion kartu lama (`Perlu tindakan`, `Ulang tahun bulan ini`, `Kontrak habis bulan ini`) ke kartu baru (`Hadir tepat waktu`, `Antrean keputusan`, `Belum hadir hari ini`, `Kehadiran 2 minggu`, `Payroll`).
  - `RoleSplitNavigationTest::test_management_dashboard_shows_add_employee_and_payroll_stepper`: `Hitung &amp; periksa` → `Hitung`, `Unduh rekap` → `Slip &amp; rekap` / `Selesai`.
  - `AttendanceTodayBreakdownTest::test_dashboard_displays_shift_name_and_start_time_from_punctuality_service`: `Shift Pagi · lewat 09:30` → `Shift Pagi 09:30 – 17:30`.
  - `DashboardMetricsTest`: `Rp 6,00<small>jt</small>` → `Rp 6.000.000`; `Cut-off payroll November: 25 Nov 2026.` → `Cut-off 25 Nov`; `test_dashboard_displays_contract_and_probation_alert_widget` cek `$dashboard['contract_alerts']` & `probation_alerts` di view data.

VIS-4b: SEDANG 2026-11-30 21:13

VIS-4b: SELESAI 2026-11-30 21:31 — commit 12b7657..56cacd4
| Tugas | status | commit | test | catatan |
|---|---|---|---|---|
| 1. `AuditLogPresenter` & payload service | selesai | 12b7657 | `AdminDashboardMetricsTest`, `DashboardRolePayloadTest` | `AuditLogPresenter::present()` kalimat ID/EN tanpa nama kolom mentah; `centralPipeline()`, `weeklyAttendanceStacked()`, `headcountChanges()`, `centralMonthCount()`; `ConfigHealthService` label 8 butir + `NPWP perusahaan`; `PlatformMetricsService::tenants_list` |
| 2. Beranda CEO & Taiwan (`_ceo`, `_taiwan`) | selesai | 3739578, 072d665 | `DashboardRolePayloadTest`, `P211TaiwanEnhancementsTest` | Banner tipis, hero langkah 3/4, strip 4 sel, `x-ui.stacked-bars` mingguan, `.hbar`, `x-ui.steps` posisi ke pusat, `Belum dibuat` saat payroll Rp 0 (tanpa `Rp 0 −100%`), hapus banner ganda Taiwan |
| 3. Beranda Admin & Super admin (`_admin`, `_platform`) | selesai | c0ebf12 | `P210SuperAdminEnhancementsTest`, `DashboardRolePayloadTest` | Persiapan sistem 8 ceklis + Aktivitas terbaru manusia; Super admin `Beranda`, `.note.ok` status layanan, strip 4 sel, tabel tenant dengan filter seg & pencarian |
| 4. Beranda Karyawan (`_employee`) & redirect login | selesai | ed4242b | `P24AccountAndEmployeePortalTest`, `PortalAccessTest`, `RouteAuthorizationMatrixTest`, `NavigationAndActionPermissionsTest` | Kartu tunggal `Gunakan aplikasi HRMS di ponsel Anda`, `LoginController` arahkan ke `/dashboard`, hapus banner ganda di `settings/account.blade.php` |
| 5. Test, gate, & audit visual (`pair.cjs`) 5 peran | selesai | 389a433, 072d665, 56cacd4 | 1604 tests (1603 passed, 1 skipped pre-existing) | `pint` passed, `check-translations.php` 0 missing (6892 translated), `npm run build` passed, `phpstan` 1 error pre-existing (`ApprovalApiController.php:177`); semua 5 peran `overflow375=0` |
- Keputusan pemilik (⏸): K4 — tautan `Biaya gaji` CEO menuju `reports.payrolls`.
- Test yang diubah:
  - `P210SuperAdminEnhancementsTest::test_super_admin_dashboard_shows_platform_kpis_and_actions`: `Kapasitas kursi`/`Matriks Izin` → `Pengguna aktif 30 hari`, `Absen tercatat`, `Mendekati kuota`, `Status layanan`.
  - `P211TaiwanEnhancementsTest::test_f23_taiwan_dashboard_renders_cards_and_compact_ntd`: `Biaya gaji per departemen` → `Gaji bersih per departemen`, `Posisi pengajuan ke pusat`, `NT$`.
  - `P24AccountAndEmployeePortalTest::test_account_page_renders_all_g18_g83_g84_elements`: cek kartu selamat datang di `route('dashboard')`, `settings.account` tanpa banner ganda.
  - `PortalAccessTest::test_an_employee_cannot_browse_the_employee_directory` & `test_an_employee_still_manages_their_own_account`: keluarkan `dashboard` dari daftar 403 employee; cek kartu mobile di `dashboard`.
  - `RouteAuthorizationMatrixTest`: tambah `dashboard` ke `OPEN_TO_EMPLOYEE`.
  - `NavigationAndActionPermissionsTest::test_employee_login_redirects_to_settings_account` & `test_logged_in_employee_error_pages_link_to_account_instead_of_dashboard`: redirect login ke `route('dashboard')`; uji 403 memakai `route('employees.index')`.
- TITIK CEK — perlu review pemilik.
VIS-5: SEDANG 2026-11-30 21:38

VIS-5: SELESAI 2026-11-30 22:03 — commit d8b2531..2337065
| Tugas | status | commit | test | catatan |
|---|---|---|---|---|
| 1. Susun ulang `approvals/index.blade.php` + data di controller | selesai | d8b2531, c3706eb, 92c4695, 3c40200 | `ApprovalInboxTest`, `ApprovalFlowSettingsTest`, `ReimbursementFourTierApprovalTest`, `EnterpriseOverhaulRegressionTest`, `ReimbursementManagementTest`, `P26HrManagementModuleTest` | Kepala "Persetujuan · n menunggu Anda · lingkup peran", seg Menunggu/Riwayat; seg jenis GM (Semua/Cuti & izin/Lembur/Uang/+Koreksi absen bila >0); item 2–3 baris + pill (Lewat n hari, Hampir/Melebihi batas lembur, Lolos …); detail dirender server per item (6 sel, Alasan/Tujuan, timeline); kaki: hint keyboard + Tolak… + Setujui merah / "Setujui & teruskan"; toast Batalkan 5 dtk (klien saja); modal Tolak sama lokal & pusat; Riwayat = tabel keputusan Anda (`approval_decisions`); "Setujui semua lembur" pindah ke daftar, tampil hanya filter Lembur; "Aturan persetujuan" dihapus dari kepala |
| 2. Susun ulang `reimbursements/index.blade.php` | selesai | fc08181, 48c389b, 5759e0a | `P211TaiwanEnhancementsTest`, `ReimbursementManagementTest`, `GlobalCssAndLayoutFixTest` | Sub "Ke pusat: n berjalan · Rp · alur…", aksi Ekspor saja; kartu "Posisi pengajuan ke pusat" (`x-ui.steps`, tahap peran disorot); GM seg Reimburse/Ke pusat, Lead/CEO/Taiwan hanya ke pusat; kolom Langkah 4 strip + Status + Putuskan/Lihat; hapus Posisi/Prioritas/strip angka (termasuk "3,2 hari" palsu); filter satu baris |
| 3. 375 px | selesai | 2337065 | visual | Daftar → detail layar penuh (`#mobileBackBtn`), kaki menempel bawah, overflow 0 |
| Perbaikan bug | selesai | fc08181 | `test_taiwan_sees_steps_column_and_decide_button_only_on_pending_taiwan` | Tautan `?open=rb_<id>` dulu tidak dikenali (validator hanya `reimbursement_`) |
- Gate: 1606 test (1605 lulus, 1 skip lama), pint ok, phpstan 1 error lama (`ApprovalApiController.php:177`), terjemahan 0 hilang, build ok. Gabungan `P26HrManagementModuleTest`+`ApprovalInboxTest` dalam satu perintah gagal "No query results for model Role" — sudah gagal sebelum fase ini (urutan seed antar file); suite penuh hijau.
- Fakta kode tidak cocok: layar web dibangun `ApprovalController::index`, bukan `ApprovalInboxQuery::findDetail`; data tambahan disiapkan di controller.
- Test yang diubah:
  - `ApprovalInboxTest::test_leave_detail_shows_team_calendar_and_clash_warning`: `bentrok 2 orang` → `Rekan tidak masuk di tanggal sama` + nama rekan.
  - `ApprovalFlowSettingsTest::test_pending_request_past_sla_is_marked_overdue` / `..._within_sla_is_not_marked_overdue`: `Lewat target` → pill `Lewat 1 hari` / tanpa pill `Lewat`.
  - `ReimbursementFourTierApprovalTest::test_approvals_inbox_shows_decision_buttons_and_four_step_stepper_for_central_request`: `Lead/GM/CEO (Anda)`, `id="detailFoot"`, `data-is-open`, `Langkah n dari 4. Setelah Anda, diteruskan ke …` → `data-approve-form`, `Menunggu Anda · langkah n dari 4`, `Setelah Anda setujui, diteruskan ke General Manager/CEO/Kantor pusat Taiwan.`
  - `ReimbursementManagementTest`: `Inbox Persetujuan` → `Persetujuan` (+ tidak ada `Inbox Persetujuan`); `Kotak Masuk Bersih` → `Semua sudah diputuskan`.
  - `EnterpriseOverhaulRegressionTest::test_approvals_completed_status_renders_decision_note_and_mobile_back_button`: Riwayat kini dari `approval_decisions` → test membuat keputusan, cek `Keputusan Anda`/`Ditolak`/alasan; `mobileBackBtn` dicek di tab Menunggu.
  - `P211TaiwanEnhancementsTest::test_f22_…`: `kurs acuan`, `Masih di tahap perusahaan`, `Rata-rata waktu putus`, `Prioritas`, `≈ NT$` → `Posisi pengajuan ke pusat`, `Dikirim ke pusat`, strip langkah; tidak ada Prioritas/Pratinjau Form/Inbox Persetujuan.
- Test baru: `ApprovalInboxTest::test_batch_overtime_button_lives_in_list_and_shows_only_with_overtime_filter`, `P211TaiwanEnhancementsTest::test_taiwan_sees_steps_column_and_decide_button_only_on_pending_taiwan`.
- Butir ⏸: tidak ada di VIS-5.
- DATA BELUM ADA: "Jenis hari · tarif 2×" lembur, "Dibayar bersama" reimburse, "Dibutuhkan" ke pusat (diganti "Nomor"), nama pemutus langkah berikutnya.
- Uji manual sisa: keyboard J/K/A di layar sentuh tidak relevan; cek tombol "Setujui semua lembur" di data nyata; cek NT$ bila kurs bulan berjalan sudah diisi.
- Bukti: `bukti-vis5/` (pasangan 4 peran × inbox/rb × terang/gelap, detail 375, modal tolak, riwayat, flow.json).
\nVIS-6: SEDANG 2026-12-01 01:45\n

VIS-6: SELESAI 2026-12-01 02:06 — commit e8d8e97..fced97f
| Tugas | status | commit | test | catatan |
|---|---|---|---|---|
| 1. Susun ulang `attendances/index.blade.php` + `AttendanceController` | selesai | e8d8e97, b30fedd | `AttendanceManagementTest` (9/9) | Kepala seg Harian/Rekap bulanan/Koreksi (n) + Ekspor; kartu komposisi 4 warna `--st-*` + rata-rata minggu ini; filter `.fbar` tanpa tombol Filter; tabel semua 18 karyawan aktif termasuk Belum absen & Cuti/izin; tombol Tinjau/Ingatkan; hapus kolom Shift & Wajah |
| 2. Susun ulang rekap Taiwan (`attendances/recap.blade.php` + `AttendanceRecapController`) | selesai | b071541 | `AttendanceRecapTest`, `TaiwanAttendanceFinalRecapTest` (9/9) | Kepala `Kehadiran` + pill `Baca saja` + seg bulan terkunci; banner kuning Management; strip 4 sel; kartu `Kehadiran per departemen` (`.hbar`); tabel tanpa jam/lokasi/ekspor |
| 3. Susun ulang `leave_requests/index.blade.php` | selesai | 2e286fa | `LeaveManagementTest` (12/12) | Hapus 4 kartu pastel; kartu `Minggu ini` Sen–Jum (`.week5`) + tautan `Kalender bulan ini`; seg Menunggu/Disetujui/Ditolak/Semua + cari + jenis; tombol `Putuskan` ke `approvals.index?open=leave_<id>` |
| 4. Susun ulang `overtimes/index.blade.php` + `OvertimeController` | selesai | a2e0ee6, b30fedd | `OvertimeManagementTest` (15/15) | Kepala Ekspor saja (hapus Tambah pengajuan); strip 4 sel (Total jam, Estimasi biaya, Menunggu, Mendekati batas); hapus banner Integrasi; 2 kolom `.ot-grid` (tabel + `Jam lembur per orang` batas 40 jam) |
| 5. Hapus submenu sidebar terkait & 375px | selesai | f59f268 | `SidebarSubmenuTest`, `SidebarLeaveOvertimeMenuTest`, `RoleSplitNavigationTest` (12/12) | Hapus submenu `absensi` & `cuti` di `sidebar.blade.php` untuk Admin & GM; `.fbar` & `.ot-grid` responsif |
| 6. Perbarui test & tambah test baru | selesai | fafe88f, fced97f | 1607 tests (1605 passed, 1 skipped lama, 1 pra-ada tgl 1 `AttendanceReviewQueueTest:116`) | Tambah `test_daily_attendance_shows_all_active_employees_including_not_checked_in`; `pint` passed, `check-translations.php` 0 missing (6890), `npm run build` passed, `phpstan` 1 error lama (`ApprovalApiController.php:177`) |
| 7. Audit visual (`pair.cjs`) | selesai | — | visual 4 peran | Bukti di `bukti-VIS-6/` (`gm`, `admin`, `lead`, `tw` light/dark + `report.json`) |
- Test yang diubah:
  - `TaiwanAttendanceFinalRecapTest::test_taiwan_sees_only_locked_recap_without_daily_times_locations_or_notes`: `% Kehadiran` → `Kehadiran per departemen` + `Kehadiran`.
  - `OvertimeManagementTest::test_management_can_view_overtime_index_and_detail`: `btn-approve`/`btn-reject` di index → `Putuskan` + `open=overtime_<id>`.
  - `AttendanceDateRangeFilterTest::test_filter_single_day_range`: `assertDontSee('Budi Santoso')` → `assertSee('Tepat waktu')` + `assertSee('Belum absen')` (semua karyawan aktif tampil per tanggal).
  - `EnterpriseOverhaulRegressionTest::test_leave_and_reimbursement_actions_use_sweetalert_confirm_without_custom_reject_modal`: `leaveIndex` cek `Putuskan` + `open=leave_<id>`.
  - `GlobalCssAndLayoutFixTest`: `Maks. 40 jam/bulan` → `batas 40 jam per orang per bulan`; `wk7`/`Kalender cuti tim minggu ini` → `week5`/`Minggu ini`.
  - `P27TimeManagementModuleTest`: `Hari`/`Saldo sebelum → sesudah` → `Durasi`/`Saldo`; `Total bulan ini / 40 j`/`Batalkan` → `Total bulan ini`/`Putuskan`; `Shift`/`Wajah`/`Cuti / izin`/`0,85` → `Shift Reguler`/`Cuti, sakit, izin`/`Tepat waktu`/`Bukti`.
  - `LayoutIconCssFixTest::test_overtime_index_renders_valid_status_tone`: cek `Putuskan` & tidak ada `st wr`.
- Test baru: `AttendanceManagementTest::test_daily_attendance_shows_all_active_employees_including_not_checked_in`.
- Catatan fitur: tombol `+ Tambah pengajuan` lembur dihapus dari kepala `overtimes/index.blade.php` mengikuti prototipe (route `overtimes.create` tetap ada).
- Catatan pra-ada: `AttendanceReviewQueueTest::test_review_filter_displays_queue_and_kpi_on_web` gagal pada tanggal 1 bulan (`now()->subDay()` jatuh di bulan lalu sementara default KPI `startOfMonth()..endOfMonth()`).
- Bukti: `bukti-VIS-6/` (pasangan `gm`, `admin`, `lead`, `tw` terang/gelap + `report.json`).

VIS-7: SEDANG 2026-12-01 05:46
VIS-7: SELESAI 2026-12-01 06:05 — commit c8a61fa..22e76ad
| Tugas | status | commit | test | catatan |
|---|---|---|---|---|
| 1. Susun ulang Karyawan, Wajah, Struktur & Jabatan | selesai | c8a61fa, 485345a, 32438db | `EmployeeManagementTest` (12/12), `FaceEnrollment*` (22/22), `Department*`/`Position*` (64/64) | Karyawan: dropdown Tambah (Isi formulir/Unggah Excel), seg Aktif/Resign, chip dept/wajah/kontrak, kolom Kepala departemen (`head_employee_id`), hapus Shift & Status akun, paginasi 25, kolom pilih massal tersembunyi sampai dipilih; Wajah: satu daftar semua karyawan aktif (belum daftar → menunggu → disetujui), banner kuning, hapus 5 kartu angka; Struktur: kartu dept 2 kolom, seg Departemen/Jabatan, Jabatan tanpa rentang gaji untuk Admin |
| 2. Hapus submenu sidebar & cek 375px | selesai | e40f2ae | `SidebarSubmenuTest`, `RoleSplitNavigationTest` (10/10) | Hapus `data-nx="karyawan"` & `data-nx="organisasi"` di `sidebar.blade.php`; `.org-grid` 1 kolom di ≤760px |
| 3. Test, terjemahan, gate, & audit visual | selesai | 90c6933, 69c98c8, 22e76ad | 1609 tests (1607 passed, 1 skipped lama, 1 pra-ada tgl 1 `AttendanceReviewQueueTest:116`) | `pint` passed, `check-translations.php` 0 missing (6912), `npm run build` passed, `phpstan` 1 error lama (`ApprovalApiController.php:177`); `bukti-VIS-7/` semua `errs=0 ov375=0` |
- Test yang diubah:
  - `EmployeeManagementTest::test_zero_count_filter_chips_are_hidden_unless_active`: `Kontrak 0` → `Divisi Kosong 0` (chip departemen).
  - `DepartmentAndAutomaticEmployeeIdTest::test_1_department_list_displays_all_columns_and_counts`: `1 orang`/`Aktif` → `orang` + `Kepala: Belum ditunjuk`.
  - `P26HrManagementModuleTest::test_department_and_position_management_with_all_fields`: hapus `assertSee('Gedung R&D Lt. 3')` dari `departments.index`.
  - `SidebarSubmenuTest`: hapus `data-nx="organisasi"` & `aria-expanded="true"` pada `departments.index`; `Pendaftaran Wajah` → `Pendaftaran wajah`.
  - `PositionManagementTest::test_sidebar_renders_position_link_for_hr_roles_and_page_stays_reachable`: cek `departments.index` di sidebar & `positions.index` di halaman `departments.index`.
  - `EmployeeDeletionTest::test_super_admin_sees_delete_button_with_confirmation_attributes_in_index_and_detail`: `action-link-danger` → `Hapus`.
  - `LocalizationTest::test_face_enrollment_page_renders_localized_headers`: `Total Enrollments`/`Total Pendaftaran` → `One list for Admin and Management.`/`Satu daftar untuk Admin dan Management.`.
  - `P15WebI18nAndLabelsTest::test_employees_index_renders_indonesian_labels`: `Baca saja (Monitoring Eksekutif)` → `pantau saja`.
- Test baru: `FaceEnrollmentUnenrolledTest::test_company_admin_and_gm_see_same_face_enrollment_list_with_actor_name`, `PositionManagementTest::test_company_admin_does_not_see_salary_range_on_positions_index`.
- DATA BELUM ADA: kolom atasan langsung di `employees` (diganti `Kepala departemen` dari `head_employee_id`), skor `Anti-spoof` di `employee_faces` (ditampilkan `—`).
- Bukti: `bukti-VIS-7/` (`gm/lead/ceo/tw-emp`, `admin/gm-face`, `admin/gm-org` terang/gelap + `report.json`).

VIS-8: SEDANG 2026-12-01 06:05
VIS-8: SELESAI 2026-12-01 06:31 — commit eb07174..bffaf72
| Tugas | status | commit | test | catatan |
|---|---|---|---|---|
| 1. Susun ulang Penggajian (`payrolls/index.blade.php` + `PayrollController`) | selesai | eb07174, 94df310 | `PayrollManagementTest` (34/34), `PayrollPeriodLockTest`, `TaiwanPayrollReadOnlyTest`, `P28FinanceModuleTest`, `PayrollHistoryTest` | Kepala `Penggajian <bulan tahun>` + aksi sesuai tahap (Buat periode / Finalisasi & terbitkan slip / File bank + Unduh rekap / Taiwan Baca saja + Per departemen); kartu periode `x-ui.steps` 4 tahap + Total gaji bersih (+ NT$ Taiwan); catatan `.note` / `.note.ok` / `.note.wr`; tabel 25 baris dengan `Lembur`, `BPJS + PPh21`, `Belum ada komponen gaji · Atur`; grafik 6 bulan & kartu pastel tetap di `payrolls.history` |
| 2. Susun ulang Laporan & Biaya gaji CEO (`reports/index.blade.php` + `reports/payrolls.blade.php` + `ReportController`) | selesai | 99f81bb, 94df310 | `ReportManagementTest`, `EnterpriseOverhaulRegressionTest`, `P29CompanyModuleEnhancementsTest`, `I18nLocalizationTest` (61/61) | Kepala `Laporan` + seg Bulan ini/Kuartal/Tahun + menu `…` (Jadwal laporan, Audit trail); 6 kartu ringkasan per modul + bar `Kehadiran per departemen`; hapus 4 kartu pastel & grafik keluar dari halaman utama; ⏸K4 CEO `reports.payrolls` tampilkan `Biaya gaji` + strip 3 sel + bar per departemen |
| 3. Hapus submenu sidebar & cek 375px | selesai | 110073b | `SidebarSubmenuTest`, `RoleSplitNavigationTest` (10/10) | Hapus `data-nx="payroll"` (GM) & `data-nx="laporan"` (GM & Taiwan); `.pay-hero` & `.reports` responsif 375px (`ov375=0`) |
| 4. Test baru, terjemahan, gate, & audit visual | selesai | 94df310, bffaf72 | 1611 tests (1609 passed, 1 skipped lama, 1 pra-ada tgl 1 `AttendanceReviewQueueTest:116`) | `pint` passed, `check-translations.php` 0 missing (6869), `npm run build` passed, `phpstan` 1 error lama (`ApprovalApiController.php:177`); `bukti-VIS-8/` semua `errs=0 ov375=0` |
- Keputusan pemilik (⏸): K4 diterapkan — CEO `reports.payrolls` memakai judul `Biaya gaji`, strip 3 sel, dan bar per departemen tanpa tabel per orang.
- Test yang diubah:
  - `SidebarSubmenuTest::test_management_sees_account_link_without_settings_submenu`: cek `payrolls.index` di sidebar & `payrolls.components` di `payrolls.index`.
  - `PayrollManagementTest`: perbarui 8 test lama (`BPJS Rp`/`PPh21 Rp` → kolom gabungan `BPJS + PPh21` + `viewData`, `Belum Diproses` → `Belum ada komponen gaji`, `Draft`/`Detail`/`Slip Gaji` → `Rincian`/`Finalisasi & terbitkan slip`, `Dibayar` → `Unduh rekap`, `Belum Dikonfigurasi` → `Belum ada komponen gaji`, `Dibayar` chart → `Oktober`).
  - `EnterpriseOverhaulRegressionTest::test_reports_index_renders_clean_mockup_analytics_and_download_list`: cek 6 kartu modul baru & `Kehadiran per departemen`.
  - `P29CompanyModuleEnhancementsTest::test_reports_index_contains_combined_report_and_schedule_card`: cek `reports.schedules.index` (`Jadwal laporan`) di `reports.index` & `reports.payroll-overtime` di `reports.payrolls`.
  - `ReportManagementTest`: perbarui 3 test (`Laporan Absensi Bulanan` dll → 6 kartu modul + `Audit trail`; `test_reports_index_renders_download_link_for_stored_export_file` tidak lagi cek link unduhan di hub).
  - `I18nLocalizationTest::test_reports_render_in_both_locales`: `Reports` → `Report`.
  - `P28FinanceModuleTest::test_m05_index_renders_lihat_periode_and_tren_biaya`: `Lihat periode`/`Selisih vs bln lalu` → `Riwayat periode`/`7.500.000`.
  - `PayrollHistoryTest::test_existing_payroll_pages_link_to_history_tab`: hapus cek sidebar `payrolls.history` di `payrolls.evaluation` & `payrolls.department-summary`.
- Test baru: `PayrollManagementTest::test_gm_sees_finalize_before_final_and_recap_after_final`, `PayrollManagementTest::test_taiwan_sees_ntd_per_row_and_no_mutation_forms_on_payroll_index`.
- DATA BELUM ADA: ekspor gabungan "Unduh semua" di `reports.index` (tombol tidak ditampilkan).
- Bukti: `bukti-VIS-8/` (`gm/tw/ceo-pay`, `gm/ceo/tw-rep` terang/gelap + `report.json`).

VIS-9: SEDANG 2026-12-01 06:36
VIS-9: SELESAI 2026-12-01 07:01 — commit 0dccae7..17a5e9a
| Tugas | status | commit | test | catatan |
|---|---|---|---|---|
| 1. Susun ulang Pengaturan, formulir, Pengguna, Audit trail, Pengumuman, Dokumen, Notifikasi, Akun saya, Super admin | selesai | 0dccae7, 25d0190, 914d3cd, a6aa1e4, 8d88fc6, dab0d73 | `AuditP32DeviationsTest`, `CompanyPolicySettingsTest`, `ApprovalFlowSettingsTest`, `AccountSettingsTest`, `P24AccountAndEmployeePortalTest`, `AdminManagementTest`, `AuditLog*`, `Announcement*`, `SharedFile*`, `Platform*`, `ButtonVariantTest` | Pengaturan hub dengan nilai status terkini (NPWP, lokasi/radius, pengguna, shift, cuti/libur, kemiripan wajah, alur, pengingat); Lokasi kantor 2 kolom (peta \| formulir); Alur persetujuan tabel + form lipat; Pengguna dropdown peran & 4 kolom; Audit trail `AuditLogPresenter` + filter/kolom Tenant Super admin; Notifikasi satu kartu daftar; Super admin tanpa kartu pastel & tombol Filter |
| 2. Pindah formulir akun ke `settings.account` & hapus duplikasi bahasa | selesai | 25d0190, deab55d | `P24AccountAndEmployeePortalTest` (`name="locale"` tepat 1×), `LocalizationTest` | Formulir profil, sandi, bahasa, info sistem dihapus dari `settings/index.blade.php`; `settings/account.blade.php` 2 kolom (Profil + Keamanan terlipat), bahasa tampilan satu kali |
| 3. Hapus tab silang Pengumuman & Dokumen | selesai | a6aa1e4, dab0d73 | `Announcement*`, `SharedFile*`, `LayoutIconCssFixTest` (76/76) | Tab silang & kartu KPI pastel dihapus; route `announcements.index` & `shared-files.index` tetap; subtitle Lead & kuota ID di Dokumen |
| 4. Test, terjemahan, gate, & audit visual (`pair.cjs`) | selesai | deab55d, 17a5e9a | 1611 tests (1609 passed, 1 skipped lama, 1 pra-ada tgl 1 `AttendanceReviewQueueTest:116`) | `pint` passed, `check-translations.php` 0 missing (6864), `npm run build` passed, `phpstan` 1 error lama (`ApprovalApiController.php:177`); `bukti-VIS-9/` semua `errs=0 ov375=0` |
- Test yang diubah:
  - `AuditP35DeviationsTest::test_settings_index_hides_framework_and_php_version_for_manager_hrd_but_shows_for_super_admin`: cek `route('platform.settings.edit')` untuk Super Admin (bukan `PHP_VERSION` yang dipindah ke `settings.account`).
  - `P24AccountAndEmployeePortalTest::test_account_page_renders_all_g18_g83_g84_elements`: `Bahasa Tampilan`/`settings.account.locale` → `Bahasa tampilan`/`settings.account.preferences` + `substr_count(..., 'name="locale"') === 1`.
  - `LocalizationTest::test_settings_page_displays_language_preference_and_switches_properly`: cek `route('settings.account')` (`Bahasa tampilan`/`Display language`).
  - `LayoutIconCssFixTest::test_announcement_index_renders_valid_policy_status_tone`: `st warn` → `st ok`.
  - `SharedFileTest::test_super_admin_can_view_shared_files_index`: `shared_files.upload_btn`/`total_files` → `Unggah dokumen`/`Dokumen`.
  - `EnterpriseOverhaulRegressionTest::test_users_index_filters_by_role_name_slug`: `role=super_admin` → `value="super_admin" selected`.
  - `RoleSplitAccessTest::test_company_admin_settings_does_not_render_locked_cards`: `Akun saya & 2FA` → `Profil perusahaan`.
  - `P29CompanyModuleEnhancementsTest::test_audit_logs_has_suspicious_and_system_chips_and_forwards_filters`: `Mencurigakan`/`Sistem` → `Semua aksi`/`Cari pelaku atau objek`.
- Test baru: `AuditP32DeviationsTest::test_management_sees_komponen_gaji_unlocked_while_company_admin_is_blocked` tambah cek `NPWP belum diisi`; `P24AccountAndEmployeePortalTest` tambah cek `name="locale"` muncul tepat 1×.
- Bukti: `bukti-VIS-9/` (`admin`, `gm`, `super`, `emp`, `lead`, `ceo`, `tw` terang/gelap + `report.json`).

VIS-10: SEDANG 2026-12-01 07:01
VIS-10: SELESAI 2026-12-01 07:14 — commit 79c2a2a..79c2a2a
| Tugas | status | commit | test | catatan |
|---|---|---|---|---|
| 1–2. Audit visual total (`shot.cjs` + `pair.cjs` light/dark) & simpan ke `bukti-akhir/` | selesai | — | visual 7 peran (59 hal) | `bukti-akhir/` berisi seluruh pasangan `-light.png`, `-dark.png`, dan `report-web.json` |
| 3. Isi `HASIL-AKHIR.md` | selesai | — | — | Tabel lengkap 7 peran (`Peran \| Menu \| Sesuai? \| Selisih \| Alasan \| Tindak lanjut`) |
| 4. Cek otomatis `report-web.json` | selesai | — | 59 halaman HTTP 200 | `errs=0`, `overflow375=0` di seluruh 7 peran |
| 5. Cek ulang 12 bug VIS-1a/VIS-1b | selesai | — | 114/114 lulus | `ReimbursementFourTierApprovalTest`, `AttendanceTodayBreakdownTest`, `ApprovalCountsConsistencyTest`, `AttendanceRecapTest`, `LeaveManagementTest`, `PayrollManagementTest`, `NotificationFeatureTest`, `RoleSplitAccessTest`, `AppShellLayoutTest` |
| 6–7. Cek & perbaiki kontras WCAG AA (`clean-ui.css`) | selesai | 79c2a2a | `npm run build`, `pint` | Dark mode: `--pr` `#E5484D` → `#D12832` (3.91:1 → 5.17:1), `--fnt` `#7A7A84` → `#8E8E98` (4.17:1 → 5.46:1 di `--sf`, 5.06:1 di `--sf2`) |
- Catatan gate: `pint` passed, `check-translations.php` 0 missing (6864), `npm run build` passed, `phpstan` 1 error lama (`ApprovalApiController.php:177`), `php artisan test` 1611 tests (1609 passed, 1 skipped lama, 1 pra-ada tgl 1 `AttendanceReviewQueueTest:116`), `git status` bersih di `dev` (belum push).
- TITIK CEK — perlu review pemilik.
