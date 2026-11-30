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
