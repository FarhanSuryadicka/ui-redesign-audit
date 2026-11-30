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