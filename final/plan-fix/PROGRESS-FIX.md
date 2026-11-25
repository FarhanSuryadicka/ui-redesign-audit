<!-- Catatan progres fase perbaikan. Agen menulis satu baris per fase: "<FASE>: SEDANG|SELESAI|BELUM SELESAI <tanggal jam> — ..." lalu laporannya. Belum ada fase dikerjakan. -->
P0-10: BELUM SELESAI 2026-11-24 02:38 — commit f6312b0..945ae5e — belum diuji di HP: agen tidak memiliki perangkat fisik POCO X7/Android native runtime, verifikasi visual di perangkat native memerlukan pengujian langsung oleh pemilik

TITIK CEK — perlu review pemilik sebelum fase berikutnya

### Laporan Fase P0-10 — Mobile: layout, tumpang tindih, dan safe-area (POCO X7)
Repo/branch: mobile @ fix/audit-2026-11, commit: f6312b0..945ae5e
Gate: hijau (tsc 0 error, eslint 0 error, vitest 57 passed / 320 tests, jest 31 passed)

| ID | Status | Commit | Test | Catatan |
|---|---|---|---|---|
| VMB-01 | Diperbaiki | f6312b0 | useSafeArea.test.ts | LeaveScreen & ClarificationScreen menggunakan useTopInset() (paddingTop: topInset + 8) |
| VMB-02 | Diperbaiki | de2ffe4 | npm test, npx jest | BrandSurface mengukur onLayout numerik Svg width/height, fallback background warna gradien |
| VMB-03 | Diperbaiki | 98b9e55 | npm test, npx jest | HeroCard monogram 88px, alur flex 2 kolom, chip alur normal, clock font autoshrink |
| VMB-04 | Diperbaiki | 945ae5e | npm test, npx jest | Compact bar & headerWrapper memiliki background colors.bg solid dan offset terukur |
| VMB-05 | Diperbaiki | de2ffe4, 98b9e55 | npm test, npx jest | Foto cutout dibatasi right: 0 di dalam batas kartu hero & profil; Svg fade numerik |
| VMB-10 | Diperbaiki | f6312b0 | useSafeArea.test.ts | ProfileScreen menggunakan useStackBottomPadding(32) dinamis berbasis inset bawah |
| VMB-19 | Diperbaiki | f6312b0 | useSafeArea.test.ts | Hapus semua paddingTop: 40 statis, seragamkan ke useTopInset() + 8 di seluruh layar |
| VMB-12 | Diperbaiki | 945ae5e | npm test, npx jest | BentoGrid alignItems: flex-start, BentoTile tall minHeight: 124 dan layout kompak |

#### Daftar uji untuk pemilik di HP POCO X7:
1. Ukuran font (Pengaturan > Tampilan > Ukuran font: Normal, Besar, Terbesar): Buka Beranda, Ajukan, Gaji, Profil. Periksa jam hero dan chip tidak terpotong.
2. Ukuran tampilan / density: Buka Login dan Beranda, periksa gradien merah BrandSurface menutup penuh kartu.
3. Navigasi sistem 3-tombol dan gestur: Gulir Profil dan Persetujuan sampai bawah, pastikan kartu/teks terakhir berada di atas bar navigasi.
4. Header: Tab Ajukan (judul & tombol + Ajukan berada di bawah status bar).
5. Beranda scroll: Compact bar melayang dengan latar solid, tidak transparan menumpuk bento tile di bawahnya.

P0-7: BELUM SELESAI 2026-11-24 05:39 — commit 050d37e..804bf4e — belum diuji di HP: alur scan kamera liveness native, GPS geofence, dan interaksi perangkat fisik memerlukan verifikasi langsung di perangkat fisik oleh pemilik

### Laporan Fase P0-7 — Mobile: Absen (peringatan pulang awal, restart() melewati cek, fallback kamera, attemptCount)
Repo/branch: mobile @ fix/audit-2026-11, commit: 050d37e..804bf4e
Gate: hijau (tsc 0 error, eslint 0 error, vitest 57 passed, jest 39 passed)

| ID | Status | Commit | Test | Catatan |
|---|---|---|---|---|
| B1 | Diperbaiki | 050d37e | AttendanceScanScreen.test.tsx | Mengembalikan blok dialog konfirmasi earlyClockOutWindow di initSession sebelum izin & sesi kamera |
| B2 | Diperbaiki | 050d37e | AttendanceScanScreen.test.tsx | Render LoadErrorCard layar penuh ketika !nativeLiveness / livenessBroken sesuai spec step 27 |
| B3 | Diperbaiki | 050d37e | AttendanceScanScreen.test.tsx | Unifikasi restart() memanggil initSession() sehingga pemeriksaan mock GPS dan redirect luar area tidak dilewati |
| B4 | Diperbaiki | 804bf4e | AttendanceFailedScreen.test.tsx | Menambahkan attemptCount pada rute absen-scan & absen-gagal, inkremen saat "Coba Lagi", batas 3x memicu klarifikasi |
| B5 | Diperbaiki | 804bf4e | AttendanceFailedScreen.test.tsx | Menurunkan status lapis verifikasi gagal dari code (tidak dinilai bila dihentikan di lapis sebelumnya), format skor & threshold desimal |

#### Daftar uji untuk pemilik di HP:
1. Absen Pulang lebih awal: Buka Absen Pulang sebelum jam pulang shift selesai. Pastikan dialog "Absen pulang lebih awal?" muncul dengan sisa waktu, dan tombol "Batal" membatalkan proses.
2. Kamera tanpa Liveness native: Buka pemindaian di perangkat tanpa library liveness native/Expo Go, pastikan muncul LoadErrorCard ("Absen wajib memakai verifikasi gerakan wajah...") beserta tombol tutup dan coba lagi.
3. Coba Lagi dari Blocked View: Matikan GPS hingga muncul blocked location view, nyalakan GPS di luar kantor lalu ketuk "Coba lagi", pastikan terarah ke layar absen luar area (bukan bypass langsung ke kamera).
4. Batas Percobaan (Attempt Count): Lakukan simulasi gagal presensi wajah. Pastikan counter bertambah (1/3 -> 2/3 -> 3/3). Pada percobaan ke-3, tombol "Coba Lagi" hilang dan digantikan CTA utama "Ajukan Klarifikasi".
5. Lapis Verifikasi Gagal: Periksa layar absen gagal saat spoof atau mismatch: skor tampil dalam format desimal (mis. 0,31 · ambang 0,45) dan lapis yang belum dinilai berstatus "Tidak dinilai".

P0-8: BELUM SELESAI 2026-11-24 05:57 — commit 88e31ea..ea4caaf — belum diuji di HP: interaksi gesture multi-slot undo, background flush saat force-kill di Android native, dan tampilan kartu tipe baru memerlukan pengujian langsung di HP oleh pemilik

### Laporan Fase P0-8 — Inbox approver: tipe baru, hitungan badge, refetch, undo global, super admin tahap Taiwan
Repo/branch: mobile @ fix/audit-2026-11, commit: 88e31ea..ea4caaf
Gate: hijau (tsc 0 error, eslint 0 error, vitest 57 passed / 323 tests, jest 43 passed)

| ID | Status | Commit | Test | Catatan |
|---|---|---|---|---|
| B-03 | Diperbaiki | 7444a54 | ApprovalCard.tsx, ApprovalDetailScreen.test.tsx | Whitelist tipe; `attendance_review` menjadi kartu & detail read-only "Tinjau di web" tanpa tombol keputusan; `attendance_correction` memiliki kartu, detail, dan chip penolakan sendiri |
| B-04 | Diperbaiki | 7444a54, 88e31ea | approvalView.test.ts, useHomeFeed.ts | Pisahkan hitungan `countByKind` agar `attendance_correction` dan `attendance_review` tidak menggelembungkan hitungan `reimburse`; gunakan `GET /approvals/summary` dan parameter `type=central_request` untuk lead/CEO |
| B-05 | Diperbaiki | 88e31ea | ApprovalsScreen.test.tsx | Inbox berlangganan ke `pendingDecisions` untuk menyembunyikan item yang dijadwalkan dari layar detail; `useFocusEffect` menyegarkan daftar saat inbox kembali aktif |
| B-06 | Diperbaiki | 88e31ea | pendingDecisions.test.ts, ApprovalsScreen.test.tsx | `installAppStateFlush` dipasang sekali di root `App.tsx`; mendukung undo multi-item ("{n} disetujui · Batalkan semua") saat beberapa pengajuan disetujui berurutan |
| B-07 | Diperbaiki | ea4caaf | TeamTodayScreen.test.tsx | Memetakan `absent_employees` menjadi anggota dengan status `absent`/`leave`; menghapus reminder palsu dan menggantinya dengan StatusPill; total header menggunakan jumlah ringkasan server |
| B-08 | Diperbaiki | 88e31ea | pendingDecisions.test.ts, useHomeFeed.ts | `pendingDecisions` memicu listener `onDecisionCommitted` saat komit selesai sehingga badge tab dan bento Beranda otomatis disegarkan |
| B-11 | Diperbaiki | 7444a54 | ApprovalDetailScreen.test.tsx, approvalView.test.ts | Label tahap persetujuan diturunkan dari `status`; `DecisionBar` disembunyikan pada `pending_taiwan` dan `sent_to_central` dengan banner peringatan bahwa tahap Taiwan diputuskan di web |

#### Daftar uji untuk pemilik di HP:
1. Tinjauan Presensi di Inbox: Buka akun GM dengan item `attendance_review`. Pastikan kartu menampilkan "Tinjauan Presensi" dan tautan "Tinjau di web", tanpa tombol "Setujui" / "Tolak". Pada halaman detail, pastikan DecisionBar tidak muncul.
2. Koreksi Absen di Inbox: Buka akun GM dengan pengajuan `attendance_correction`. Pastikan jam masuk/pulang semula dan permintaan tampil akurat, serta penolakan menyediakan chip alasan koreksi absen yang relevan.
3. Multi-slot Undo: Ketuk "Setujui" cepat pada dua kartu berturut-turut di Inbox. Pastikan toast menampilkan "2 pengajuan disetujui" dengan aksi "Batalkan semua", dan mengetuknya mengembalikan kedua kartu tanpa memanggil server.
4. Tim Hari Ini: Buka layar Tim Hari ini. Pastikan filter "Belum absen" dan "Cuti" menampilkan daftar karyawan yang belum absen dari data `absent_employees` dengan StatusPill (bukan tombol "Ingatkan").
5. Tahap Taiwan Super Admin: Buka pengajuan pusat berstatus `pending_taiwan` pada akun super_admin/GM. Pastikan label tahap menunjukkan "Tahap Taiwan" dan DecisionBar disembunyikan dengan banner pengalihan ke web admin.

P0-1: SELESAI 2026-11-24 06:53 — commit c227b35..1c626d8

### Laporan Fase P0-1 — Web: Data hilang saat simpan (profil perusahaan, jenis cuti, atasan langsung, komponen gaji)
Repo/branch: web @ fix/audit-2026-11, commit: c227b35..1c626d8
Gate: hijau (pint ok, phpstan passed 0 errors, check-translations 0 missing, 27 tests passed / 205 assertions, npm run build ok)
Catatan bawaan: 2 test gagal bawaan di test suite umum (ApprovalItemContextTest & SecurityConfigurationTest).
Screenshot: 16 screenshot (Terang/Gelap @ 1280px & 375px) disimpan di `ui-redesign-audit/evidence/P0-1/`.

| ID | Status | Commit | Test | Catatan |
|---|---|---|---|---|
| ADM-2 | Diperbaiki | c227b35 | CompanySettingsTest | Form `settings/company.blade.php` ditambah input `legal_name`, `npwp`, `default_locale`, upload logo & `enctype`; `updateCompany` mempertahankan nilai tersimpan bila field diabaikan |
| ADM-3 | Diperbaiki | c227b35 | CompanySettingsTest | `ConfigHealthService` assess `'company_profile'` lulus setelah `legal_name`, `npwp`, dan logo dapat disimpan dari form profil perusahaan |
| ADM-5 | Diperbaiki | a206074 | LeavePolicySettingsTest | Modal `settings/leave-policy.blade.php` ditambah `min_notice_days`, `applies_to`, `attachment_min_days`; `updateLeaveType` mempertahankan nilai bila field tidak dikirim |
| A06 | Diperbaiki | 047f529 | EmployeeDirectManagerTest | Query dropdown atasan langsung dipindahkan ke `EmployeeController` (hanya karyawan aktif, tanpa `limit(300)` kaku, selalu memuat atasan tersimpan pada form edit) |
| B06 | Diperbaiki | e57f52b | PayrollComponentsTest | Modal `payrolls/components.blade.php` ditambah select `applies_to_type` dan container nilai; `updateComponent` mempertahankan cakupan tersimpan |

P0-2: SELESAI 2026-11-24 07:16 — commit web:792fc82, mobile:ef04a6c

### Laporan Fase P0-2 — Alamat profil terhapus saat simpan (GET /employee tanpa address)
Repo/branch: web @ fix/audit-2026-11 (commit 792fc82), mobile @ fix/audit-2026-11 (commit ef04a6c)
Gate web: hijau (pint ok, phpstan passed 0 errors, check-translations 0 missing, EmployeeProfileAddressTest 5 passed / 12 assertions, npm run build ok)
Gate mobile: hijau (tsc 0 error, eslint 0 error, vitest 45 passed, jest 45 passed)
Catatan bawaan: 2 test gagal bawaan di test suite umum web (ApprovalItemContextTest & SecurityConfigurationTest).
Screenshot: 4 screenshot (Terang/Gelap @ 390px) disimpan di `ui-redesign-audit/evidence/P0-2/`:
- `P-04-personal-info_light_390px.png`
- `P-03-edit-profile_light_390px.png`
- `P-04-personal-info_dark_390px.png`
- `P-03-edit-profile_dark_390px.png`

| ID | Status | Commit | Test | Catatan |
|---|---|---|---|---|
| B-01 | Diperbaiki | web:792fc82, mobile:ef04a6c | EmployeeProfileAddressTest.php, profileForms.test.ts, ProfileScreen.test.tsx | Backend: `EmployeeController::formatEmployeeDto` menambahkan `address` dan `birth_date` (termasuk profil super admin). Mobile: `profileUpdatePayload` dan `EditProfileModal` mengabaikan `address` bila tidak berubah / belum dimuat sehingga tidak menimpa alamat tersimpan di database. |

P0-3: SELESAI 2026-11-24 07:34 — commit 93835c6..4946ab9

### Laporan Fase P0-3 — Web: Halaman error 500 / view tidak ada (reports, pengumuman stats, jadwal laporan, payroll_overtime, koreksi absen)
Repo/branch: web @ fix/audit-2026-11, commit: 93835c6..4946ab9
Gate: hijau (pint ok, phpstan passed 0 errors, check-translations 0 missing, 39 tests passed / 224 assertions, npm run build ok)
Catatan bawaan: 2 test gagal bawaan di test suite umum (ApprovalItemContextTest & SecurityConfigurationTest).
Screenshot: 20 screenshot (Terang/Gelap @ 1280px & 375px) disimpan di `ui-redesign-audit/evidence/P0-3/`:
- `W-PRS-07-reports-schedules_light_1280px.png`
- `W-PRS-07-reports-schedules_dark_1280px.png`
- `W-PRS-07-reports-schedules_light_375px.png`
- `W-PRS-07-reports-schedules_dark_375px.png`
- `W-PRS-03-announcement-stats_light_1280px.png`
- `W-PRS-03-announcement-stats_dark_1280px.png`
- `W-PRS-03-announcement-stats_light_375px.png`
- `W-PRS-03-announcement-stats_dark_375px.png`
- `W-PRS-10-reports-payroll-overtime_light_1280px.png`
- `W-PRS-10-reports-payroll-overtime_dark_1280px.png`
- `W-PRS-10-reports-payroll-overtime_light_375px.png`
- `W-PRS-10-reports-payroll-overtime_dark_375px.png`
- `W-WKT-07-attendance-corrections_light_1280px.png`
- `W-WKT-07-attendance-corrections_dark_1280px.png`
- `W-WKT-07-attendance-corrections_light_375px.png`
- `W-WKT-07-attendance-corrections_dark_375px.png`
- `W-WKT-07-attendance-correction-detail_light_1280px.png`
- `W-WKT-07-attendance-correction-detail_dark_1280px.png`
- `W-WKT-07-attendance-correction-detail_light_375px.png`
- `W-WKT-07-attendance-correction-detail_dark_375px.png`

| ID | Status | Commit | Test | Catatan |
|---|---|---|---|---|
| B01 | Diperbaiki | 93835c6 | ReportManagementTest | Mengganti rute unduh riwayat ekspor di `reports/index.blade.php` dari `reports.scheduled.download` yang tidak ada menjadi `reports.exports.download` |
| B02 | Diperbaiki | ed093a6 | AnnouncementReadStatsTest | Membuat view statistik keterbacaan pengumuman `announcements/stats.blade.php` (W-PRS-03) lengkap dengan KPI, progres departemen, daftar belum baca, dan tombol ingatkan; menambahkan tautan aksi di `announcements/index.blade.php` |
| B03 | Diperbaiki | 93835c6 | ReportManagementTest | Membuat view jadwal laporan berkala `reports/schedules/index.blade.php` (G54) lengkap dengan drawer tambah jadwal, toggle aktif/nonaktif, dan hapus; menambahkan tombol pintasan di header `reports/index.blade.php` |
| B04 | Diperbaiki | 7f1a13e | ReportManagementTest | Membuat view laporan gabungan payroll & lembur `reports/payroll_overtime.blade.php` (W-PRS-10) lengkap dengan KPI gaji/lembur, filter periode/departemen, dan ekspor; menambahkan tombol tautan silang di `reports/payrolls.blade.php` dan `reports/overtimes.blade.php` |
| A01 | Diperbaiki | fb4cbc1 | AttendanceCorrectionTest | Membangun antarmuka lengkap W-WKT-07: indeks koreksi absen dengan tab status dan filter pencarian (`attendances/corrections/index.blade.php`), form pengajuan koreksi (`create.blade.php`), dan detail dengan perbandingan data presensi serta panel keputusan setujui/tolak/batal (`show.blade.php`) |







P0-4: SELESAI 2026-11-24 07:51 — commit d83f946..8dfc984

### Laporan Fase P0-4 — Area /platform/* super admin: 12 view tidak ada
Repo/branch: web @ fix/audit-2026-11, commit: d83f946..8dfc984
Gate: hijau (pint ok, phpstan passed 0 errors, check-translations 0 missing, 44 tests passed / 229 assertions, npm run build ok)
Catatan bawaan: 2 test gagal bawaan di test suite umum (ApprovalItemContextTest & SecurityConfigurationTest).
Screenshot: 48 screenshot (Terang/Gelap @ 1280px & 375px) disimpan di `ui-redesign-audit/evidence/P0-4/`:
- `W-SA-05-plans_light_1280px.png` / `dark_1280px.png` / `light_375px.png` / `dark_375px.png`
- `W-SA-02-tenants_light_1280px.png` / `dark_1280px.png` / `light_375px.png` / `dark_375px.png`
- `W-SA-03-tenants-wizard_light_1280px.png` / `dark_1280px.png` / `light_375px.png` / `dark_375px.png`
- `W-SA-04-tenants-detail_light_1280px.png` / `dark_1280px.png` / `light_375px.png` / `dark_375px.png`
- `W-SA-06-users_light_1280px.png` / `dark_1280px.png` / `light_375px.png` / `dark_375px.png`
- `W-SA-07-users-detail_light_1280px.png` / `dark_1280px.png` / `light_375px.png` / `dark_375px.png`
- `W-SA-10-roles-matrix_light_1280px.png` / `dark_1280px.png` / `light_375px.png` / `dark_375px.png`
- `W-SA-11-audit_light_1280px.png` / `dark_1280px.png` / `light_375px.png` / `dark_375px.png`
- `W-SA-13-status_light_1280px.png` / `dark_1280px.png` / `light_375px.png` / `dark_375px.png`
- `W-SA-12-integrations_light_1280px.png` / `dark_1280px.png` / `light_375px.png` / `dark_375px.png`
- `W-SA-14-settings_light_1280px.png` / `dark_1280px.png` / `light_375px.png` / `dark_375px.png`
- `W-SA-banners_light_1280px.png` / `dark_1280px.png` / `light_375px.png` / `dark_375px.png`

| ID | Status | Commit | Test | Catatan |
|---|---|---|---|---|
| F02 | Diperbaiki | d83f946, 8dfc984 | PlatformViewsTest | Membangun seluruh 12 view di `resources/views/platform/` (plans, tenants index/wizard/show, users index/show, roles matrix, audit, status, integrations, settings, banners) dan mendaftarkan rute `tenants.index` |
| VWS-40 | Diperbaiki | d83f946 | PlatformViewsTest | Mengubah `PlatformDashboardController::index` agar permintaan browser dialihkan ke `/dashboard` (dashboard platform super admin) alih-alih menghasilkan JSON mentah di halaman putih |

P0-5: SELESAI 2026-11-24 08:52 — commit web:57a486e..7f8df32, mobile:043303e..6d83102

### Laporan Fase P0-5 — Form yang selalu 422 (category reimburse, rejection_category, override lembur 40 jam, cuti mundur/lampiran, validasi jam lembur)
Repo/branch: web @ fix/audit-2026-11 (commit 57a486e..7f8df32), mobile @ fix/audit-2026-11 (commit 043303e..6d83102)
Gate web: hijau (pint ok, phpstan passed 0 errors, check-translations 0 missing, OvertimeLimitOverrideFormTest & LeaveRequestBackdateAttachmentFormTest & CentralRequestRejectFormTest 10 passed / 28 assertions, npm run build ok)
Gate mobile: hijau (tsc 0 error, eslint 0 error, vitest 57 passed / 326 tests)
Catatan bawaan: 2 test gagal bawaan di test suite umum web (ApprovalItemContextTest & SecurityConfigurationTest).
Screenshot: 16 screenshot (Terang/Gelap @ 1280px & 375px untuk web; 390px untuk mobile) disimpan di `ui-redesign-audit/evidence/P0-5/`:
- `W-TW-05-reject-modal_light_1280px.png` / `dark_1280px.png` / `light_375px.png` / `dark_375px.png`
- `W-WKT-16-overtimes-create_light_1280px.png` / `dark_1280px.png` / `light_375px.png` / `dark_375px.png`
- `W-WKT-14-leave-create_light_1280px.png` / `dark_1280px.png` / `light_375px.png` / `dark_375px.png`
- `M-29-overtime-form_light_390px.png` / `dark_390px.png`
- `M-31-reimburse-form_light_390px.png` / `dark_390px.png`

| ID | Status | Commit | Test | Catatan |
|---|---|---|---|---|
| B05 | Diperbaiki | web:57a486e | CentralRequestRejectFormTest | Modal tolak `rejectCentralModal` ditambahkan ke `reimbursements/show.blade.php` dengan dropdown `rejection_category` (5 opsi config) dan textarea `decision_note`; accessor `rejection_category_label` di model `Reimbursement` |
| F01 | Diperbaiki | web:57a486e | CentralRequestRejectFormTest | Modal tolak central request diintegrasikan di seluruh titik penolakan pusat: tahap 1–4 di `reimbursements/show.blade.php`, tombol tolak baris di `reimbursements/index.blade.php`, dan inbox persetujuan `approvals/index.blade.php`; lolos validasi `RejectCentralRequestRequest` |
| B1 | Diperbaiki | mobile:043303e | api.test.ts, formValidation.test.ts, ReimburseFormScreen.test.tsx | Form reimburse mobile `ReimburseFormScreen.tsx` ditambah chips kategori biaya (Transport, Makan dinas, Perlengkapan, Kesehatan); payload `type: 'reimburse'` mewajibkan `category` sesuai config backend; draft offline aman |
| B9 | Diperbaiki | mobile:6d83102 | format.test.ts, OvertimeScreen.test.tsx | Validasi waktu lembur `validTimes` di `OvertimeScreen.tsx` mewajibkan `toMinutes(endTime) > toMinutes(startTime)`; jam selesai sebelum/sama dengan jam mulai ditolak dengan pesan kesalahan inline dan tombol submit dinonaktifkan |
| A02 | Diperbaiki | web:96544ad, 7f8df32 | OvertimeLimitOverrideFormTest | Form lembur web `overtimes/create.blade.php` ditambah multi-karyawan `employee_ids[]`, select `supervisor_employee_id`, estimasi jam/upah `overtimes.estimate`, kotak centang `limit_override` beserta alasan `limit_override_reason` & slot error `@error('employee_ids')` dan `@error('limit_override_reason')` |
| A03 | Diperbaiki | web:a893f9a, 7f8df32 | LeaveRequestBackdateAttachmentFormTest | Form cuti web `leave_requests/create.blade.php` ditambah `enctype="multipart/form-data"`, input file `attachment` & slot error, centang pengajuan susulan `is_backdated` + textarea `backdate_reason` & slot error untuk HR/Admin, serta auto-deteksi via `GET /leave-requests/context` |




P0-6: SELESAI 2026-11-24 09:10 — commit 22ef714..f97a892

### Laporan Fase P0-6 — Navigasi ke 403 dan izin tombol/menu
Repo/branch: web @ fix/audit-2026-11 (commit 22ef714..f97a892)
Gate web: hijau (pint ok, phpstan passed 0 errors, check-translations 0 missing, NavigationAndActionPermissionsTest 6 passed / 42 assertions, npm run build ok)
Screenshot: 16 screenshot (Terang/Gelap @ 1280px & 375px) disimpan di `ui-redesign-audit/evidence/P0-6/`:
- `W-KRY-01-employee-account_light_1280px.png` / `dark_1280px.png` / `light_375px.png` / `dark_375px.png`
- `W-UM-08-employee-403_light_1280px.png` / `dark_1280px.png` / `light_375px.png` / `dark_375px.png`
- `W-KEU-11-payroll-show_light_1280px.png` / `dark_1280px.png` / `light_375px.png` / `dark_375px.png`
- `W-KEU-07-payroll-period-show_light_1280px.png` / `dark_1280px.png` / `light_375px.png` / `dark_375px.png`

| ID | Status | Commit | Test | Catatan |
|---|---|---|---|---|
| F7-1 | Diperbaiki | 22ef714 | NavigationAndActionPermissionsTest | Sidebar employee membungkus link Beranda di `@unless($isEmployee)`, mengarahkan blok tenant `.ws` ke `settings.account`, menyembunyikan global search bar, dan menambahkan tab Keamanan & Aplikasi mobile |
| F7-2 | Diperbaiki | 22ef714 | NavigationAndActionPermissionsTest | Topbar lonceng notifikasi `#notificationMenu` disembunyikan (`hidden`, `display: none`) untuk role employee |
| F7-3 | Diperbaiki | 22ef714 | NavigationAndActionPermissionsTest | Halaman galat terautentikasi (404, 500, 403) mengarahkan employee ke `settings.account` (bukan `/dashboard`), tombol kembali topbar fallback ke `settings.account`, dan Pusat Bantuan disembunyikan untuk employee |
| F8h-5 | Diperbaiki | 22ef714 | NavigationAndActionPermissionsTest | `LoginController::completeLogin` mengarahkan login employee ke `settings.account` secara default dan menghapus intended session yang menargetkan `/dashboard` (403) |
| B09 | Diperbaiki | f97a892 | NavigationAndActionPermissionsTest | Tombol "Koreksi" di `payrolls/show.blade.php` hanya tampil bila `status !== 'paid'` dan periode payroll belum terkunci (`!isPeriodLocked`) |
| B10 | Diperbaiki | f97a892 | NavigationAndActionPermissionsTest | Tombol "Buka Kembali" dan form dialog `reopen-dialog` di `payrolls/period-show.blade.php` hanya tampil untuk role `super_admin` dan `company_admin` (disembunyikan dari `manager_hrd`) |
| A32 | Diperbaiki | f97a892 | NavigationAndActionPermissionsTest | Tautan "Buka audit log" (Tab Riwayat) diproteksi izin `view_audit_logs` dan tautan "Kelola Dokumen" (Tab Dokumen) diproteksi izin `view_shared_files` di `employees/show.blade.php` |


P0-9: SELESAI 2026-11-24 09:23 — commit 3c0cca8..4d7cd60

TITIK CEK — perlu review pemilik sebelum fase berikutnya

### Laporan Fase P0-9 — Layout/ikon/CSS rusak: div berlebih, sprite, clean-ui.css, tone tidak valid, form bersarang
Repo/branch: web @ fix/audit-2026-11 (commit 3c0cca8..4d7cd60)
Gate web: hijau (pint ok, phpstan passed 0 errors, check-translations 0 missing, LayoutIconCssFixTest 8 passed / 25 assertions, npm run build ok)
Screenshot: 32 screenshot (Terang/Gelap @ 1280px & 375px) disimpan di `ui-redesign-audit/evidence/P0-9/`:
- `W-ADM-08-approval-flow_light_1280px.png` / `dark_1280px.png` / `light_375px.png` / `dark_375px.png`
- `W-SDM-14-face-enrollment_light_1280px.png` / `dark_1280px.png` / `light_375px.png` / `dark_375px.png`
- `W-WKT-15-overtimes-index_light_1280px.png` / `dark_1280px.png` / `light_375px.png` / `dark_375px.png`
- `W-KEU-01-payrolls-index_light_1280px.png` / `dark_1280px.png` / `light_375px.png` / `dark_375px.png`
- `W-KEU-02-payrolls-period_light_1280px.png` / `dark_1280px.png` / `light_375px.png` / `dark_375px.png`
- `W-PRS-01-announcements-index_light_1280px.png` / `dark_1280px.png` / `light_375px.png` / `dark_375px.png`
- `W-UM-02-invitation-accept_light_1280px.png` / `dark_1280px.png` / `light_375px.png` / `dark_375px.png`
- `W-UM-02-429-rate-limit_light_1280px.png` / `dark_1280px.png` / `light_375px.png` / `dark_375px.png`

| ID | Status | Commit | Test | Catatan |
|---|---|---|---|---|
| ADM-1 | Diperbaiki | 3c0cca8 | LayoutIconCssFixTest | Menghapus penutup `</div>` liar di `settings/approval-flow.blade.php` (~l.222); tag div kini seimbang 44/44 sehingga kartu tipe berikutnya, kartu pusat, dan ringkasan tidak lagi terlempar keluar grid |
| VWU-03 | Diperbaiki | 3c0cca8 | LayoutIconCssFixTest | Konfirmasi visual ADM-1; layout form dan kartu alur kembali simetris sesuai spesifikasi mockup W-ADM-08 |
| A04 | Diperbaiki | 3c0cca8 | LayoutIconCssFixTest | Menghapus penutup `</div>` liar di `face-enrollments/show.blade.php` (~l.83); tag div seimbang 23/23 dan layout content wrapper tidak lagi tertutup prematur |
| B07 | Diperbaiki | 3c0cca8 | LayoutIconCssFixTest | Memisahkan form GET `periodFilterForm` dari form POST utama `periodForm` pada `payrolls/period.blade.php` menggunakan atribut `form="periodFilterForm"`; pergantian bulan/tahun tidak lagi men-POST tanpa parameter dan form tidak lagi bersarang |
| F7-4 | Diperbaiki | 3445812 | LayoutIconCssFixTest | Menambahkan symbol sprite SVG yang hilang pada `layouts/app.blade.php` (`i-briefcase`, `i-link`, `i-arrow-left`, `i-arrow-right`, `i-moonClock`, `i-shieldCheck`, `i-moreV`, `i-calCheck`, `i-fileText`, `i-alertC`) |
| F03 | Diperbaiki | 3445812 | LayoutIconCssFixTest | Menyesuaikan ikon sidebar pada `components/sidebar.blade.php` menggunakan `#i-build` (tenant), `#i-plug` (integrasi), dan `#i-folder` (dokumen) sesuai mockup |
| VWS-53 | Diperbaiki | 3445812 | LayoutIconCssFixTest | Menambahkan alias `i-briefcase` dan `i-link` pada sprite global agar tautan yang merujuk kedua ikon tersebut di semua role (rd_leader, Taiwan, super_admin) tidak lagi tampil kosong |
| F7-5 | Diperbaiki | 3445812 | LayoutIconCssFixTest | Menambahkan symbol `i-info` pada sprite guest di `errors/guest-layout.blade.php` sehingga kotak alert pada halaman 429 menampilkan ikon info dengan benar |
| F7-6 | Diperbaiki | 4d7cd60 | LayoutIconCssFixTest | Membangun ulang `auth/invitation-accept.blade.php` dengan `@extends('layouts.auth')`, kelas form standar (`.fld`, `.inp`, `.btn`), branding dinamis `config('product.name')`, dan menghapus ketergantungan link css yang hilang |
| A07 | Diperbaiki | 4d7cd60 | LayoutIconCssFixTest | Mengganti tone tidak valid `wr` menjadi `warn` pada `overtimes/index.blade.php` untuk status pending, dan memetakan status `cancelled` ke `['n', 'minus']` |
| A08 | Diperbaiki | 4d7cd60 | LayoutIconCssFixTest | Mengganti tone `wr` ke `warn` dengan ikon status yang sesuai pada modal `leave_requests/quota_detail_modal.blade.php`, serta menampilkan label terjemahan `leave_type_label` |
| B11 | Diperbaiki | 4d7cd60 | LayoutIconCssFixTest | Menyelaraskan kelas tone tile periode aktif di `payrolls/index.blade.php` ke token tile yang valid (`ok/wr/in/mt`), dan memperbaiki kelas elemen status `#spStatus` menjadi `st info dot` |
| B12 | Diperbaiki | 4d7cd60 | LayoutIconCssFixTest | Mengganti mapping tone kategori pengumuman kebijakan `'policy' => 'wr'` menjadi `'policy' => 'warn'` pada `announcements/index.blade.php` agar tag status memiliki warna styling |

P0-11: SELESAI 2026-11-24 09:37 — commit 09f51af..d5d799b

### Laporan Fase P0-11 — Web: 500 berulang, matriks tak terbaca, halaman stub tanpa gaya
Repo/branch: web @ fix/audit-2026-11 (commit 09f51af..d5d799b)
Gate web: hijau (pint ok, phpstan passed 0 errors, check-translations 0 missing, WebMatrixStubAndSettingsFixTest 5 passed / 26 assertions, npm run build ok)
Screenshot: 24 screenshot (Terang/Gelap @ 1280px & 375px) disimpan di `ui-redesign-audit/evidence/P0-11/`:
- `W-SDM-06-employees-index_light_1280px.png` / `dark_1280px.png` / `light_375px.png` / `dark_375px.png`
- `W-SDM-10-employees-import_light_1280px.png` / `dark_1280px.png` / `light_375px.png` / `dark_375px.png`
- `W-WKT-04-attendances-matrix_light_1280px.png` / `dark_1280px.png` / `light_375px.png` / `dark_375px.png`
- `W-KEU-07-payrolls-period_light_1280px.png` / `dark_1280px.png` / `light_375px.png` / `dark_375px.png`
- `W-KEU-08-payrolls-settings_light_1280px.png` / `dark_1280px.png` / `light_375px.png` / `dark_375px.png`
- `W-KEU-08-exchange-rates_light_1280px.png` / `dark_1280px.png` / `light_375px.png` / `dark_375px.png`

| ID | Status | Commit | Test | Catatan |
|---|---|---|---|---|
| VWS-01 | Diperbaiki | 09f51af | WebMatrixStubAndSettingsFixTest | Pindahkan caching opsi shift ke `EmployeeController@index` dengan format array skalar (`Shift::orderBy('name')->pluck('name', 'id')->all()`), menghilangkan simpanan objek model Eloquent di cache Blade sehingga request berturut-turut tidak lagi error 500 unserialize |
| VWS-04 | Diperbaiki | 668fa97 | WebMatrixStubAndSettingsFixTest | Menambahkan kunci terjemahan `employees.import_subtitle` di `lang/id/employees.php`, `lang/en/employees.php`, dan `lang/en.json`; mengganti input file browser biasa dengan dropzone `.drop` terintegrasi dan stepper horizontal langkah Unggah/Pratinjau/Selesai |
| VWS-14 | Diperbaiki | 73beffa | WebMatrixStubAndSettingsFixTest | Mengganti hardcoded `repeat(31, 22px)` pada `.wk-g` di `clean-ui.css` menjadi CSS variable `--mx-cols` yang diatur dinamis sesuai `$daysInMonth` di `attendances/matrix.blade.php`, serta memberi `z-index: 2` pada header `.nm.hd` sehingga sel matriks tidak bergeser atau tertimpa pada bulan <31 hari |
| VWS-24 | Diperbaiki | 9b3d974 | WebMatrixStubAndSettingsFixTest | Restyle penuh `payrolls/period-show.blade.php` dengan `x-ui.page-header`, banner terkunci, stepper tahapan, KPI bruto/potongan/bersih/karyawan, tabel payroll berkelas `.tbl.dense`, modal buka kembali dengan backdrop tersembunyi (hanya tampil untuk admin/superadmin), dan menambahkan tautan tombol "Detail periode" pada kartu aktif di `payrolls/index.blade.php` |
| VWS-31 | Diperbaiki | d5d799b | WebMatrixStubAndSettingsFixTest | Membungkus dan merestil formulir `payrolls/settings.blade.php` dan `settings/exchange-rates.blade.php` menggunakan kartu token desain standar (`.card`, `.fl`, `.inp`, `.tbl.dense`, chip/grid 12 bulan), serta menautkan kedua halaman tersebut melalui tombol aksi di `payrolls/components.blade.php` |

CATATAN PEMILIK 2026-11-24: Fase berstatus BELUM SELESAI / KODE SELESAI - UJI MANUAL TERTUNDA (P0-10, P0-7, P0-8, dst.) hanya menunggu screenshot dan uji manual. Semua uji manual dikerjakan pemilik di AKHIR setelah seluruh fase selesai. Agen jangan menunggu atau mengulang fase itu.

P0-12: KODE SELESAI - UJI MANUAL TERTUNDA 2026-11-24 09:57 — commit 9f66c39 — belum diuji: screenshot perbandingan 1280px dan 375px terang/gelap ditunda ke pemilik sesuai kesepakatan batch

TITIK CEK — perlu review pemilik sebelum fase berikutnya

### Laporan Fase P0-12 — Web: CSS global (kartu kosong, tabel terpotong, topbar 375 px)
Repo/branch: web @ fix/audit-2026-11 (commit 9f66c39)
Gate web: hijau (pint ok, phpstan passed 0 errors, check-translations 0 missing, GlobalCssAndLayoutFixTest 13 passed / 41 assertions, vite build ok)

| ID | Status | Commit | Test | Catatan |
|---|---|---|---|---|
| VWU-01 | Diperbaiki | 9f66c39 | GlobalCssAndLayoutFixTest | Tambahkan `:not(.welcome)` pada `.card` di `app.css` dan perkuat gradien `.welcome` di `clean-ui.css` |
| VWU-02 | Diperbaiki | 9f66c39 | GlobalCssAndLayoutFixTest | Hapus `overflow:hidden` pada kartu pembungkus tabel di `leave-policy`, `reports/attendances`, `reports/payrolls`, dan pastikan `.tbl-wrap` memiliki `overflow-x: auto` |
| VWU-04 | Diperbaiki | 9f66c39 | GlobalCssAndLayoutFixTest | Media query `@media (max-width:860px)` di akhir `clean-ui.css` untuk `.topbar`, crumb truncation, dan sembunyikan span tombol action |
| VWU-05 | Diperbaiki | 9f66c39 | GlobalCssAndLayoutFixTest | Tumpuk langkah vertikal `.flow.dec` di <600px, flex-wrap pada `.chkli`, tombol 100% width, min-width 0 pada kartu nilai |
| VWS-02 | Diperbaiki | 9f66c39 | GlobalCssAndLayoutFixTest | `employees/index`: hilangkan min-width kaku, gabungkan NIK di bawah nama karyawan, gunakan `.tbl.dense.tight` |
| VWS-15 | Diperbaiki | 9f66c39 | GlobalCssAndLayoutFixTest | `overtimes/index`: pindahkan rail samping jam lembur ke bawah tabel (lebar penuh), judul dipersingkat |
| VWS-16 | Diperbaiki | 9f66c39 | GlobalCssAndLayoutFixTest | `leave_requests/index`: pasang kalender strip mingguan (`.wk7`) sesuai mockup W-WKT-10 dan modal/toggle expand bulanan |
| VWS-21 | Diperbaiki | 9f66c39 | GlobalCssAndLayoutFixTest | `payrolls/index`: ubah grid 2 kolom menjadi tabel 1 kolom penuh, pindahkan KPI/evaluasi ke grid bawah, tautan nama netral `--ink` |
| VWS-25 | Diperbaiki | 9f66c39 | GlobalCssAndLayoutFixTest | `payrolls/evaluation`: perbaiki sentence case judul, tombol evaluasi sekunder `.btn.ghost.sm` |
| VWS-28 | Diperbaiki | 9f66c39 | GlobalCssAndLayoutFixTest | `reimbursements/show`: stepper flex-wrap, lengkapi kartu ringkasan status 4 tahap dengan info PIC dan estimasi TWD |
| VWS-29 | Diperbaiki | 9f66c39 | GlobalCssAndLayoutFixTest | `reimbursements/index`: chip ke pusat menggunakan warna violet `vi`, tab indicator aktif, padding kanan tabel |
| VWS-33 | Diperbaiki | 9f66c39 | GlobalCssAndLayoutFixTest | `reports/attendances` & `reports/payrolls`: hapus `overflow:hidden`, tombol PDF menjadi `.btn.ghost` |
| VWS-34 | Diperbaiki | 9f66c39 | GlobalCssAndLayoutFixTest | `audit-logs/index`: tabel lebar penuh, aktivitas terbaru & entitas teratas di bawah tabel, judul "Audit log" |
| VWS-38 | Diperbaiki | 9f66c39 | GlobalCssAndLayoutFixTest | `announcements/create`: perbaiki rule `.req` dan `em` agar asterisk wajib tetap inline dan tidak membuat baris baru |
| VWS-41 | Diperbaiki | 9f66c39 | GlobalCssAndLayoutFixTest | `companies/index`: sesuaikan kolom tabel dengan mockup W-SA-02, tampilkan kuota karyawan dengan peringatan, padding kanan aksi |
| VWS-43 | Diperbaiki | 9f66c39 | GlobalCssAndLayoutFixTest | `users/index` & `users/show`: tambahkan terjemahan `'status'`, segmen tab role horizontal scroll, hapus avatar duplikat di show |

#### Daftar uji untuk pemilik:
1. Layar Akun Karyawan (W-KRY-01): Cek kartu sambutan "Absen, cuti, dan slip gaji..." memiliki gradien merah di mode gelap & terang dan teks putih terbaca.
2. Responsif Desktop 1280px: Buka Kebijakan Cuti, Audit Log, Lembur, Payroll, dan Tenant (Perusahaan). Pastikan tidak ada kolom tabel atau tombol Aksi yang terpotong di tepi kanan.
3. Responsif Mobile 375px: Buka halaman dengan topbar, pastikan crumb tidak meluap, tombol navigasi tidak bertumpuk, dan kartu vertikal tersusun rapi.


P1-1: SEDANG 2026-11-24 10:09
P1-2: SEDANG 2026-11-24 10:09

P1-1: KODE SELESAI - UJI MANUAL TERTUNDA 2026-11-24 10:16 — commit web:10948c7, mobile:ed7e4df — belum diuji: screenshot perbandingan 1280px dan 390px terang/gelap ditunda ke pemilik sesuai kesepakatan batch

### Laporan Fase P1-1 — Data palsu dan branding (BCA/4821, PTI HRMS, Perseverance, Sapa, 中文)
Repo/branch: web @ fix/audit-2026-11 (commit 10948c7), mobile @ fix/audit-2026-11 (commit ed7e4df)
Gate web: hijau (pint ok, phpstan passed 0 errors, check-translations 0 missing, P1FakeDataAndBrandingFixTest 3 passed / 18 assertions, vite build ok)
Gate mobile: hijau (typecheck ok, lint ok, PayslipDetailScreen.test.tsx 2 passed)

| ID | Status | Commit | Test | Catatan |
|---|---|---|---|---|
| B10 | Diperbaiki | ed7e4df | PayslipDetailScreen.test.tsx | Sembunyikan baris transfer bank di `PayslipDetailScreen.tsx` bila `bank_name` dan `bank_account_number` tidak tersedia |
| B11 | Diperbaiki | ed7e4df | PayslipDetailScreen.test.tsx | Ganti hardcoded "PTI HRMS" dengan token produk `PRODUCT_NAME` di footer disclaimer `PayslipDetailScreen.tsx` |
| B08 | Diperbaiki | 10948c7 | P1FakeDataAndBrandingFixTest | Hapus fallback BCA, ••••4821, dan alamat palsu di `payrolls/slip.blade.php`, `payrolls/pdf.blade.php`, dan `reimbursements/show.blade.php`, tampilkan "Rekening: belum diisi" / "—" |
| F37 | Diperbaiki | 10948c7 | P1FakeDataAndBrandingFixTest | Hapus teks Chinese `請款單 / ` pada template A4 cetak `reimbursements/print.blade.php` dan `lang/en.json` (menjadi `PAYMENT REQUISITION`) |

#### Daftar uji manual untuk pemilik:
1. Detail Slip Gaji Mobile (M-40): Buka slip gaji untuk karyawan yang belum memiliki data bank; pastikan baris transfer disembunyikan dan teks disclaimer bertuliskan "HRMS" (bukan PTI HRMS).
2. Cetak Form Reimburse A4 Web (W-TW-03): Buka cetak voucher pengajuan reimburse, pastikan judul header dalam Bahasa Inggris `PAYMENT REQUISITION` tanpa teks Mandarin.
3. Detail Payroll & PDF Web (W-KEU-11): Buka slip web dan cetak PDF untuk akun tanpa rekening bank; pastikan menampilkan "Rekening: belum diisi" tanpa teks BCA / TB Simatupang.

P1-2: KODE SELESAI - UJI MANUAL TERTUNDA 2026-11-24 10:19 — commit 97b01b3 — belum diuji: verifikasi visual di perangkat HP fisik ditunda ke pemilik sesuai kesepakatan batch

### Laporan Fase P1-2 — Data asli di layar absen dan Beranda
Repo/branch: mobile @ fix/audit-2026-11 (commit 97b01b3)
Gate mobile: hijau (typecheck ok, lint ok, AttendanceSuccessScreenAndHomeProof.test.tsx 6 passed, HomeScreen.test.tsx 4 passed)

| ID | Status | Commit | Test | Catatan |
|---|---|---|---|---|
| B6 | Diperbaiki | 97b01b3 | AttendanceSuccessScreenAndHomeProof.test.tsx | Gunakan detik dari `recorded_at`, akurasi GPS riil dari `location_accuracy` (sembunyikan bila kosong), format jam durasi kerja riil saat check-out, dan shift dari `resolveWorkSchedule` di `AttendanceSuccessScreen.tsx` |
| B9 | Diperbaiki | 97b01b3 | AttendanceSuccessScreenAndHomeProof.test.tsx | Sembunyikan tile Alpa dari `MonthSummaryCard.tsx` saat `absentCount` tidak didefinisikan (menghapus nilai buatan 0 di `HomeScreen.tsx`) |
| B10 | Diperbaiki | 97b01b3 | AttendanceSuccessScreenAndHomeProof.test.tsx | Cegah banner "Wajah Belum Terdaftar" muncul saat `faceStatus === null` (loading/offline error) di `FaceStatusBanner.tsx`, serta format tanggal kirim dari `updated_at` |

#### Daftar uji manual untuk pemilik:
1. Layar Beranda Mobile (M-05): Saat koneksi offline atau status wajah sedang loading, pastikan banner wajah tidak mendadak muncul menyatakan belum terdaftar. Di kartu ringkasan bulan, pastikan tidak ada tile Alpa bernilai 0 palsu.
2. Layar Sukses Absen (M-10): Lakukan absen masuk dan keluar; pastikan detik sesuai jam rekaman server, durasi kerja tertera durasi riil saat check-out, dan akurasi GPS menampilkan nilai riil (bukan hardcoded ±5 m).

P1-3: SEDANG 2026-11-24 10:27
P1-4: SEDANG 2026-11-24 10:27

P1-3: KODE SELESAI - UJI MANUAL TERTUNDA 2026-11-24 10:57 — commit mobile:9a9262e — belum diuji: verifikasi visual HP terang/gelap pada layar pengajuan cuti/lembur/reimburse ditunda ke pemilik sesuai kesepakatan batch

### Laporan Fase P1-3 — Mobile: Status dan hitungan pengajuan (cuti/lembur/reimburse, hari kerja)
Repo/branch: mobile @ fix/audit-2026-11 (commit 9a9262e)
Gate mobile: hijau (typecheck ok, lint ok, vitest 58 files passed / 331 tests passed)

| ID | Status | Commit | Test | Catatan |
|---|---|---|---|---|
| B3 | Diperbaiki | 9a9262e | ReimburseScreen.tsx | Petakan `paid` ke status approved dengan kartu "Dibayar", petakan `needs_revision` ke label "Perlu revisi" dengan aksi "Revisi pengajuan" |
| B4 | Diperbaiki | 9a9262e | ReimburseScreen.tsx | Hitung pengajuan berstatus `pending` dan `pending_*` (pusat) pada summary counter & filter chip "Menunggu", ubah label ringkasan menjadi "Menunggu persetujuan" |
| B5 | Diperbaiki | 9a9262e | p13Submissions.test.ts, leaveHistory.test.ts | Tambah status `cancelled` di `leaveDisplayStatus`, render pill netral + icon Minus di `LeaveScreen.tsx`, dan prioritaskan pengecekan status cancelled di `LeaveDetailModal.tsx` |
| B6 | Diperbaiki | 9a9262e | leaveDateRange.test.ts, p13Submissions.test.ts | Hitung hari kerja aktual (kecualikan Sabtu/Minggu dan hari libur) untuk durasi cuti, preset durasi, dan proyeksi saldo di `LeaveDateSection.tsx`, `LeaveFormScreen.tsx`, `leaveHistory.ts` |
| B7 | Diperbaiki | 9a9262e | LeaveFormScreen.tsx | Teruskan `leaveType={selectedTypeId}` ke `<LeaveApprovalFlow />` sehingga catatan pemotongan saldo hanya muncul pada cuti tahunan |
| B8 | Diperbaiki | 9a9262e | RequestTypeSheet.tsx, LeaveScreen.tsx | Hitung sisa kuota lembur bulan berjalan dari `data.overtime` (40 − approved − pending) dan sembunyikan subtitle jika data tidak tersedia |
| B13 | Diperbaiki | 9a9262e | LeaveDetailModal.tsx, ApprovalDecisionCard.tsx | Format `approved_at` dengan `formatDateTimeWib` sebelum ditampilkan di kartu keputusan |
| B14 | Diperbaiki | 9a9262e | OvertimeMonthCard.tsx, OvertimeScreen.tsx | Perhitungan sisa kuota lembur dan total proyeksi bulan berjalan kini memperhitungkan approved + pending (40 − approved − pending) |
| B15 | Diperbaiki | 9a9262e | OvertimeScreen.tsx | Tambahkan pemetaan status lembur dibatalkan ke pill netral "Dibatalkan", serta filter riwayat lembur agar sesuai bulan berjalan |

#### Daftar uji manual untuk pemilik:
1. Layar Reimburse Mobile (M-20/M-33): Buka reimburse lokal yang berstatus `paid` (pastikan tampil Disetujui + info Dibayar) dan `needs_revision` (pastikan tampil tombol revisi pengajuan). Cek kartu ringkasan "Menunggu persetujuan" menghitung pengajuan lokal dan pusat.
2. Pengajuan Cuti (M-20, M-23, M-25): Ajukan cuti tahunan yang melewati akhir pekan (Jumat s/d Senin); pastikan durasi dihitung 2 hari kerja dan saldo terpotong 2 hari (bukan 4 hari kalender). Cek alur persetujuan saat memilih Sakit/Izin tidak menyebut pemotongan saldo tahunan.
3. Riwayat Cuti & Lembur Dibatalkan (M-25, M-28): Cek pengajuan cuti dan lembur yang dibatalkan menampilkan badge abu-abu netral "Dibatalkan" dan tidak masuk perhitungan alokasi jam.
4. Sheet Pilihan Pengajuan (M-21): Buka menu "Mau mengajukan apa?", cek subjudul lembur menampilkan angka riil sisa kuota lembur bulan berjalan.

P1-4: KODE SELESAI - UJI MANUAL TERTUNDA 2026-11-24 10:57 — commit web:73f7b3d — belum diuji: screenshot perbandingan 1280px dan 375px terang/gelap ditunda ke pemilik sesuai kesepakatan batch

### Laporan Fase P1-4 — Web: KPI dan hitungan salah (CEO card, pengumuman, evaluasi, Taiwan)
Repo/branch: web @ fix/audit-2026-11 (commit 73f7b3d)
Gate web: hijau (pint ok, phpstan passed 0 errors, check-translations 0 missing, P14KpiAndCountsFixTest 7 passed / 24 assertions, vite build ok)

| ID | Status | Commit | Test | Catatan |
|---|---|---|---|---|
| A05 | Diperbaiki | 73f7b3d | P14KpiAndCountsFixTest | Tampilkan daftar item pending CEO, selector periode `?period=month\|quarter\|year`, tautan tinjau langsung, dan sembunyikan placeholder statis |
| B13 | Diperbaiki | 73f7b3d | P14KpiAndCountsFixTest | KPI total pengumuman, dipublikasikan, dijadwalkan, dan draf dihitung dari query database seluruh data (bukan koleksi halaman 15 baris) |
| B14 | Diperbaiki | 73f7b3d | P14KpiAndCountsFixTest | Tile ringkasan karyawan terdampak pada evaluasi payroll dihitung dari union unik payroll karyawan bermasalah |
| F04 | Diperbaiki | 73f7b3d | P14KpiAndCountsFixTest | Ringkasan kartu reimburse Taiwan di-scope ke tab tipe aktif, dan status "Di tahap PTI" mencakup pending_lead, pending_gm, pending_ceo |
| F05 | Diperbaiki | 73f7b3d | P14KpiAndCountsFixTest | Edit company mempertahankan paket langganan tersimpan (termasuk paket custom seperti `basic`) agar tidak otomatis berubah menjadi Starter saat disimpan |
| F06 | Diperbaiki | 73f7b3d | P14KpiAndCountsFixTest | Form buat perusahaan baru tidak lagi otomatis mencentang kembali checkbox "Buat Akun Administrator" setelah terjadi kegagalan validasi |
| F07 | Diperbaiki | 73f7b3d | P14KpiAndCountsFixTest | Tautan risiko keterlambatan pengajuan pusat Taiwan diperbaiki ke rute filter yang valid (`status=sent_to_central&type=central_request&sla=breach`) |

#### Daftar uji manual untuk pemilik:
1. Dashboard CEO Web (W-CEO-01): Buka dashboard dengan akun CEO. Cek selector periode (Bulan ini / Kuartal / Tahun) dan daftar pengajuan pending CEO dengan tombol "Tinjau".
2. Pengumuman Web (W-HR-07): Buat lebih dari 15 pengumuman, buka halaman index dan pastikan angka KPI di atas sesuai dengan total keseluruhan data.
3. Evaluasi Payroll Web (W-KEU-10): Buka evaluasi payroll; pastikan kartu ":count karyawan terdampak" menjumlahkan karyawan unik dari seluruh anomali.
4. Tenant / Perusahaan (W-SA-03/04): Buka edit tenant dengan paket khusus dan pastikan paketnya tidak ter-reset ke Starter. Coba submit form tambah tenant yang gagal validasi dan pastikan checkbox admin tetap tidak tercentang bila sebelumnya tidak dicentang.
5. Dashboard Taiwan (W-TW-01): Cek tautan risiko pengajuan overdue mengarah ke filter yang tepat di daftar reimbursement.

P1-5: SEDANG 2026-11-24 12:16
P1-6: SEDANG 2026-11-24 12:16
P1-7: SEDANG 2026-11-24 12:16

P1-5: KODE SELESAI - UJI MANUAL TERTUNDA 2026-11-24 12:31 — commit web:ba0227d, mobile:9b1d863 — belum diuji: screenshot perbandingan 1280px dan 390px terang/gelap ditunda ke pemilik sesuai kesepakatan batch

### Laporan Fase P1-5 — i18n dan teks mentah
Repo/branch: web @ fix/audit-2026-11 (commit ba0227d), mobile @ fix/audit-2026-11 (commit 9b1d863)
Gate web: hijau (pint ok, phpstan passed 0 errors, check-translations 0 missing, P15WebI18nAndLabelsTest 2 passed / 8 assertions, vite build ok)
Gate mobile: hijau (typecheck ok, lint ok, vitest 58 files passed / 331 tests, jest p15I18nFix.test.tsx 5 passed)

| ID | Status | Commit | Test | Catatan |
|---|---|---|---|---|
| B16 | Diperbaiki | mobile:9b1d863 | p15I18nFix.test.tsx | Bungkus semua teks bahasa Indonesia statis di `VerifyingView.tsx`, `OutsideReasonSheet.tsx`, default labels di `LivenessDock.tsx`, tombol `HeroCompactBar.tsx`, dan judul dinamis `LoginHero.tsx` (`Masuk ke\n${PRODUCT_NAME}`) dengan fungsi lokalisasi `tx()` |
| B15 | Diperbaiki | web:ba0227d | P15WebI18nAndLabelsTest | Tambahkan kunci terjemahan `reports.face_matched` dan `reports.face_unmatched` di `lang/id/reports.php` dan `lang/en/reports.php` |
| A31 | Diperbaiki | web:ba0227d | P15WebI18nAndLabelsTest | Ganti teks bahasa Inggris di tampilan ID: badge CEO menjadi `Baca saja (Monitoring Eksekutif)` di `employees/index.blade.php`, status wajah `OK` -> `Terdaftar` dan `Review` -> `Menunggu`, serta KPI rekap absensi `Ontime` -> `Tepat waktu` di `attendances/recap.blade.php` |

#### Daftar uji manual untuk pemilik:
1. Layar Verifikasi Absen Mobile (M-09/M-12): Ganti bahasa sistem/aplikasi ke English, periksa teks di layar memverifikasi (step, status pill, info banner) dan sheet alasan luar area tampil dalam bahasa Inggris.
2. Layar Login & Beranda Mobile (M-02/M-05): Periksa teks hero login bertuliskan "Masuk ke\nHRMS" (menggunakan PRODUCT_NAME), dan tombol mini hero bertuliskan "Absen" (ID) / "Check In" (EN).
3. Direktori Karyawan Web (W-SDM-06): Buka dengan akun CEO, pastikan badge bertuliskan "Baca saja (Monitoring Eksekutif)" dan kolom Data Wajah bertuliskan "Terdaftar" / "Menunggu". Di rekap absensi, pastikan KPI kedua bertuliskan "Tepat waktu".
4. Laporan Absensi Web (W-PRS-08): Buka laporan absensi yang memiliki data presensi wajah, pastikan kolom Verifikasi Wajah menampilkan badge "Wajah Cocok" / "Wajah Tidak Cocok" (bukan teks mentah `reports.face_matched`).

P1-6: KODE SELESAI - UJI MANUAL TERTUNDA 2026-11-24 12:31 — commit web:3b5c7c0, mobile:4fab071 — belum diuji: screenshot perbandingan 1280px dan 390px terang/gelap ditunda ke pemilik sesuai kesepakatan batch

### Laporan Fase P1-6 — Toggle alur ke pusat per perusahaan (G2)
Repo/branch: web @ fix/audit-2026-11 (commit 3b5c7c0), mobile @ fix/audit-2026-11 (commit 4fab071)
Gate web: hijau (pint ok, phpstan passed 0 errors, check-translations 0 missing, CentralRequestToggleTest 8 passed / 23 assertions, vite build ok)
Gate mobile: hijau (typecheck ok, lint ok, vitest centralRequest.test.ts 3 passed, jest p16CentralRequestToggle.test.tsx 4 passed)

| ID | Status | Commit | Test | Catatan |
|---|---|---|---|---|
| B2 | Diperbaiki | web:3b5c7c0, mobile:4fab071 | CentralRequestToggleTest, centralRequest.test.ts, p16CentralRequestToggle.test.tsx | Tambahkan tipe `features` pada `EmployeeDto` dan `DashboardDto`; baca `features.central_request_enabled` di `isCentralRequestEnabled()`; gate opsi "Pengajuan ke pusat" di `RequestTypeSheet.tsx`, `ReimburseScreen.tsx` (segment & modal), serta proteksi rute di `CentralRequestFormScreen.tsx` |
| M-07 | Diperbaiki | mobile:4fab071 | p16CentralRequestToggle.test.tsx | Sembunyikan tile "Ke pusat" pada kartu bento Beranda approver (`ManagementCard.tsx`) jika perusahaan yang login menonaktifkan fitur alur pengajuan ke pusat |

#### Daftar uji manual untuk pemilik:
1. Akun Tenant Non-Pusat (G2 nonaktif): Login dengan akun karyawan perusahaan selain PTI. Buka menu "+ Ajukan" (pastikan tidak ada opsi "Pengajuan ke pusat" di sheet). Buka menu Reimburse (pastikan tidak ada segmen "Ke pusat", dan tombol "+ Ajukan" langsung mengarahkan ke form reimburse).
2. Beranda Approver Non-Pusat: Login dengan akun GM tenant non-pusat. Pastikan kartu bento "Perlu keputusan Anda" hanya menampilkan tile Cuti, Lembur, dan Reimburse tanpa tile merah "Ke pusat".
3. Akun PTI (G2 aktif): Login dengan akun PTI. Pastikan opsi dan tile "Ke pusat" tetap muncul normal.

P1-7: KODE SELESAI - UJI MANUAL TERTUNDA 2026-11-24 12:31 — commit mobile:7d29cde — belum diuji: verifikasi alur login akun Taiwan di HP fisik ditunda ke pemilik sesuai kesepakatan batch

TITIK CEK — perlu review pemilik sebelum fase berikutnya

### Laporan Fase P1-7 — Akun Taiwan mendapat teks Admin (account_role)
Repo/branch: mobile @ fix/audit-2026-11 (commit 7d29cde)
Gate mobile: hijau (typecheck ok, lint ok, vitest 58 files passed / 333 tests, jest LoginScreen.test.tsx 7 passed)

| ID | Status | Commit | Test | Catatan |
|---|---|---|---|---|
| B8 | Diperbaiki | mobile:7d29cde | LoginScreen.test.tsx | Ekstrak `errors.account_role` dari `ApiError` di blok catch `AuthContext.tsx` untuk mengisi `webOnlyRole`, sehingga LoginScreen tidak lagi fallback default ke `'company_admin'` |
| B-02 | Diperbaiki | mobile:7d29cde | LoginScreen.test.tsx | Rute navigasi `akses-web` kini menerima parameter `role: 'taiwan_account'` saat akun Taiwan mencoba login, sehingga layar menampilkan instruksi web khusus kantor pusat Taiwan dalam bahasa Inggris (bukan salinan admin perusahaan) |

#### Daftar uji manual untuk pemilik:
1. Login Akun Taiwan di HP: Buka aplikasi mobile, masukkan email akun Taiwan (`taiwan@aranus.local`) dan password.
2. Tampilan Layar Akses Web (A-12): Pastikan diarahkan ke layar web-only dengan judul dan deskripsi bahasa Inggris untuk kantor pusat Taiwan ("HQ Reviewer Portal", "This account is for Taiwan HQ reviews and approvals. Please sign in via web browser."), bukan salinan Admin Perusahaan bahasa Indonesia.

P2-1: KODE SELESAI - UJI MANUAL TERTUNDA 2026-11-24 15:30 — commit mobile:a3d9113 — belum diuji: screenshot perbandingan 390px terang/gelap serta uji interaksi fisik di HP ditunda ke pemilik sesuai kesepakatan batch

### Laporan Fase P2-1 — Mobile: Pengajuan (G14/G37, G11, G15, detail reimburse, G47, notifikasi, dokumen G12)
Repo/branch: mobile @ fix/audit-2026-11 (commit a3d9113)
Gate mobile: hijau (typecheck ok, lint ok, vitest 59 files passed / 335 tests)

| ID | Status | Commit | Test | Catatan |
|---|---|---|---|---|
| M1 | Diperbaiki | mobile:a3d9113 | LeaveDateSection.tsx | Panggil `api.getLeaveContext` untuk menampilkan peringatan rekan setim cuti bersamaan dan saldo cuti server sebelum & sesudah |
| M2 | Diperbaiki | mobile:a3d9113 | OvertimeScreen.tsx | Hubungkan `api.estimateOvertime` ter-debounce di form lembur dan tampilkan estimasi upah dengan disclaimer |
| M3 | Diperbaiki | mobile:a3d9113 | OvertimeScreen.tsx | Sediakan tombol "Ingatkan GM" (`api.remindOvertime`) dan "Batalkan" (`api.cancelOvertime`) pada status pending lembur |
| M4 | Diperbaiki | mobile:a3d9113 | documentsP21.test.ts | Pisahkan grup dokumen "Wajib dibaca & disetujui", tombol "Setujui" (`api.acknowledgeSharedFile`), pill hijau telah disetujui |
| M5 | Diperbaiki | mobile:a3d9113 | ReimburseScreen.tsx | Header detail menampilkan nomor dan kategori pengajuan (mis. `RB-... · Kategori`) |
| M6 | Diperbaiki | mobile:a3d9113 | ReimburseScreen.tsx | Tampilkan rincian biaya (`items`) dan thumbnail struk lampiran; pass `decided_by` dan `decision_note`; rekening bank hanya untuk approved/paid |
| M7 | Diperbaiki | mobile:a3d9113 | ReimburseScreen.tsx | Deskripsi sheet alur persetujuan disesuaikan tanpa teks klaim persetujuan management lokal |
| M8 | Diperbaiki | mobile:a3d9113 | PayrollScreen.tsx | Rebuild hero dengan `BrandSurface variant="hero"`, header "Gaji", eyebrow ringkas, sembunyikan delta saat `hideAmount` |
| M9 | Diperbaiki | mobile:a3d9113 | PayrollScreen.tsx | Sediakan penanganan offline tanpa cache dengan pesan informatif |
| M10 | Diperbaiki | mobile:a3d9113 | PayslipDetailScreen.tsx | Gunakan `BrandSurface`, cantumkan nama & NIK/kode karyawan, format prefix `Rp` pada rincian |
| M11 | Diperbaiki | mobile:a3d9113 | LeaveDetailModal.tsx | Hapus badge ID pengajuan dan duplikasi catatan penolakan; interpolasi sisa saldo cuti; tombol sentence case |
| M12 | Diperbaiki | mobile:a3d9113 | LeaveFormScreen.tsx | "Lihat detail" mengarahkan kembali ke daftar pengajuan terkait; teks disesuaikan per tipe cuti/izin |
| M13 | Diperbaiki | mobile:a3d9113 | LeaveScreen.tsx | Render 3 skeleton loader saat memuat riwayat pengajuan dan perbarui `LastUpdated` |
| M14 | Diperbaiki | mobile:a3d9113 | NotificationScreen.tsx | Render baris keputusan "Diputuskan {nama} (GM)"; kelompokkan berdasarkan server `group` (Hari ini/Kemarin/Minggu ini/Lebih lama) |
| M15 | Diperbaiki | mobile:a3d9113 | useHomeFeed.ts | Untuk karyawan non-approver, badge tab Ajukan menghitung total pengajuan pending milik sendiri (cuti + lembur) |
| M16 | Diperbaiki | mobile:a3d9113 | documentsP21.test.ts, DocumentScreen.tsx | Beri warna badge tipe file sesuai jenis dokumen (PDF: merah, XLSX: hijau, DOCX: biru, Gambar: kuning) |
| B12 | Diperbaiki | mobile:a3d9113 | NotificationScreen.tsx | Petakan semua tipe notifikasi server (`reimbursement`, `central_request`, `attendance_correction`, `document`) dan navigasikan ke layar tujuan yang tepat |
| B16 | Diperbaiki | mobile:a3d9113 | LeaveReasonSection.tsx, LeaveFormScreen.tsx | Dokumen lampiran dibuka untuk seluruh tipe pengajuan, divalidasi wajib jika server `context.attachment.required` bernilai true |

#### Daftar uji manual untuk pemilik:
1. Pengajuan Cuti (M-23/24/25): Pilih tanggal yang bertabrakan dengan rekan tim, pastikan banner overlap muncul. Coba pengajuan yang mewajibkan dokumen lampiran, pastikan tombol submit memvalidasi keberadaan dokumen.
2. Pengajuan Lembur (M-28/29/30): Masukkan jam mulai & selesai lembur, pastikan estimasi upah muncul. Buka detail pengajuan lembur berstatus pending, uji tombol "Ingatkan GM" dan tombol "Batalkan".
3. Dokumen HR (M-45/46): Buka dokumen yang membutuhkan konfirmasi (wajib disetujui), pastikan muncul di grup atas dengan garis aksen merah dan tombol "Setujui". Periksa warna badge PDF, XLSX, dan DOCX.
4. Reimburse (M-31/33): Buka detail pengajuan reimburse yang memiliki beberapa item dan foto struk, pastikan rincian biaya dan thumbnail lampiran tampil.
5. Notifikasi (M-43): Ketuk notifikasi reimburse, absensi, atau dokumen, pastikan langsung mengarahkan ke halaman terkait. Periksa pengelompokan waktu (Hari ini, Kemarin, Minggu ini, Lebih lama).
6. Gaji & Slip Gaji (M-38/40): Buka menu Gaji, alihkan tombol sembunyikan nominal (pastikan delta pill ikut disembunyikan). Buka detail slip gaji, periksa header hero merah dan nama beserta NIK karyawan.

P2-4: KODE SELESAI - UJI MANUAL TERTUNDA 2026-11-24 15:30 — commit web:82a7680 — belum diuji: screenshot perbandingan 1280px dan 375px terang/gelap ditunda ke pemilik sesuai kesepakatan batch

### Laporan Fase P2-4 — Web: Akun dan karyawan (G18, G84, G83, G86)
Repo/branch: web @ fix/audit-2026-11 (commit 82a7680)
Gate web: hijau (pint ok, phpstan passed 0 errors, check-translations 0 missing, P24AccountAndEmployeePortalTest 4 passed / 20 assertions, vite build ok)

| ID | Status | Commit | Test | Catatan |
|---|---|---|---|---|
| F7-7 | Diperbaiki | web:82a7680 | P24AccountAndEmployeePortalTest | Wire seluruh fitur G18 ke `settings/account.blade.php`: upload/destroy foto profil, kartu sesi perangkat aktif dengan tombol revoke dan modal peringatan perangkat presensi, kartu ganti bahasa tampilan (ID/EN), form preferensi notifikasi/timezone, serta penanda "Diubah oleh Admin Perusahaan" |
| F8h-1 | Diperbaiki | web:82a7680 | P24AccountAndEmployeePortalTest | Tampilkan daftar `$deviceSessions` di kartu keamanan akun karyawan lengkap dengan peringatan perangkat presensi terdaftar |
| F8h-2 | Diperbaiki | web:82a7680 | P24AccountAndEmployeePortalTest, MobileAppPageTest | Tambahkan tautan menu "Aplikasi mobile" pada sidebar karyawan ke `route('app.mobile')`; bangun ulang `resources/views/app/mobile.blade.php` dengan komponen `x-ui.*`, panduan 3 langkah, kartu status perangkat presensi terdaftar, pill status wajah terlokalisasi, dan info versi aplikasi |
| F8h-3 | Diperbaiki | web:82a7680 | P24AccountAndEmployeePortalTest | Tambahkan blok kontak pribadi (HP, email pribadi, kontak darurat) ke form akun karyawan; tampilkan QR code Play Store di kartu sambutan saat URL Play Store tersedia |
| F8h-4 | Diperbaiki | web:82a7680 | P24AccountAndEmployeePortalTest, PortalAccessTest | Render shell karyawan minimalis (3 menu navigasi, tanpa lonceng notifikasi) pada tampilan error 403 `errors/portal-mobile-only.blade.php` ketika `$employeeShell` bernilai true; sembunyikan lonceng notifikasi untuk peran karyawan di layout utama |

#### Daftar uji manual untuk pemilik:
1. Akun & Profil Web (`/settings/account`): Buka halaman akun sebagai karyawan. Coba upload dan hapus foto profil. Pastikan form kontak pribadi (HP, email, kontak darurat) dan bahasa tampilan berfungsi.
2. Sesi Perangkat Karyawan: Periksa kartu "Sesi perangkat aktif". Perangkat yang ditandai sebagai perangkat absensi menampilkan pill khusus dan memicu modal peringatan saat tombol revoke diklik.
3. Halaman Aplikasi Mobile Web (`/app`): Buka sidebar akun karyawan, klik "Aplikasi mobile". Periksa panduan 3 langkah unduh/instal, kartu status perangkat absensi, dan status verifikasi wajah.
4. Batasan Akses Portal Karyawan (403): Login sebagai karyawan lalu coba akses URL khusus admin (mis. `/settings/company` atau `/employees`). Pastikan halaman 403 tetap berada di dalam shell navigasi 3 menu minimal karyawan tanpa lonceng notifikasi.

P2-2: SEDANG 2026-11-24 16:52
P2-3: SEDANG 2026-11-24 16:52

P2-2: KODE SELESAI - UJI MANUAL TERTUNDA 2026-11-24 17:12 — commit - (sudah diselesaikan di P0-10) — belum diuji di HP: uji visual notch / Android status bar ditunda ke pemilik

### Laporan Fase P2-2 — Mobile: Dokumen wajib-setujui (G12), slip offline, mode sembunyi nominal
Repo/branch: mobile @ fix/audit-2026-11
Gate: hijau (tsc 0 error, eslint 0 error, vitest 57 passed / 320 tests, jest 40 passed)

| ID | Status | Commit | Test | Catatan |
|---|---|---|---|---|
| m4 | Tidak terbukti | f6312b0 (P0-10) | useSafeArea.test.ts | Fixed `paddingTop: 40` di `LeaveFormScreen.tsx`, `PayrollScreen.tsx`, dan `DocumentScreen.tsx` sudah diganti menjadi `useTopInset() + 8` pada fase P0-10 (commit f6312b0). Tidak ada perubahan file tambahan yang diperlukan. |

#### Daftar uji manual untuk pemilik:
1. Safe-area insets di HP fisik (notch/punch-hole): Buka LeaveFormScreen, PayrollScreen, DocumentScreen di perangkat dengan punch-hole/notch. Pastikan konten atas tidak menabrak status bar.

P2-3: KODE SELESAI - UJI MANUAL TERTUNDA 2026-11-24 17:12 — commit 4c80589 — belum diuji di HP: interaksi filter sheet, push deep link, dan toggle preferensi di HP fisik ditunda ke pemilik

### Laporan Fase P2-3 — Mobile: Approver: riwayat/filter, G9/G10, detail tunggal, ringkasan, Tim hari ini, G13, G6
Repo/branch: mobile @ fix/audit-2026-11, commit: 4c80589
Gate: hijau (tsc 0 error, eslint 0 error, vitest 57 passed / 320 tests, jest 40 passed)

| ID | Status | Commit | Test | Catatan |
|---|---|---|---|---|
| M-01 | Diperbaiki | 4c80589 | p23ApproverSuite.test.tsx, ApprovalsScreen.test.tsx | Tambahkan endpoint `getApprovalHistory`, parameter `sort`/`type`/`age`; buat segment tab ("Menunggu" vs "Selesai"), Filter Bottom Sheet ("terlama dulu", filter umur > 1 hari / > 2 hari), dan active filter pill dengan tombol hapus filter |
| M-02 | Diperbaiki | 4c80589 | p23ApproverSuite.test.tsx | Perluas DTO `ApprovalDetailsDto` (`balance`, `team_overlap`, `attachment`, `history`, `month`, `attendance_out`, `limit_override`); tampilkan bar sisa cuti sebelum→sesudah, indikator tumpang tindih tim, lampiran surat dokter, serta progres lembur bulanan (29/40 j) & banner peringatan batas 40 jam pada kartu & layar detail |
| M-03 | Diperbaiki | 4c80589 | p23ApproverSuite.test.tsx | Tambahkan `api.getApproval(type, id)` langsung di `ApprovalDetailScreen` untuk deep link notifikasi push tanpa scan berulang halaman list; fallback 404 informatif "Pengajuan tidak lagi menunggu persetujuan Anda" |
| M-04 | Diperbaiki | 4c80589 | p23ApproverSuite.test.tsx | Tambahkan tile "Koreksi" dan "Tinjau", indikator overdue "{count} sudah lebih dari 2 hari" di `ManagementCard`; tampilkan baris pratinjau "Belum absen", "Terlambat", dan "Cuti / Izin" di `TeamStatusCard` |
| M-05 | Diperbaiki | 4c80589 | p23ApproverSuite.test.tsx | Pindahkan `ManagementCard` ("Perlu keputusan Anda") tepat di bawah `HeroCard` untuk peran approver (GM, Lead, CEO) di `HomeScreen` |
| M-06 | Diperbaiki | 4c80589 | p23ApproverSuite.test.tsx | Tampilkan chip navigasi `Ke pusat` pada `ApprovalsScreen` bila `isCentralRequestEnabled(employee)` bernilai true |
| M-07 | Diperbaiki | 4c80589 | p23ApproverSuite.test.tsx | Tambahkan properti `features` pada `EmployeeDto`; `isCentralRequestEnabled(employee)` membaca `employee?.features?.central_request_enabled` dinamis |
| M-08 | Diperbaiki | 4c80589 | p23ApproverSuite.test.tsx | Tambahkan client method `getApprovalNotificationPreferences()` dan `updateApprovalNotificationPreferences()`; buat komponen `ApprovalNotificationSettings` (opsi langsung/ringkasan, pengingat pagi 07.00, sembunyikan isi) di layar Profil |
| M-09 | Diperbaiki | 4c80589 | p23ApproverSuite.test.tsx | Tambahkan properti `company` pada `EmployeeDto`; tampilkan baris `Perusahaan` dengan nama dan kode perusahaan pada `PersonalInfoCard` di layar Profil |
| B-07 | Diperbaiki | 4c80589 | p23ApproverSuite.test.tsx | Integrasi `absent_employees` pada data tim hari ini, eliminasi klaim palsu tombol ingatkan tanpa endpoint riil, perbarui baris status tim |

#### Daftar uji manual untuk pemilik di HP:
1. Tab Selesai & Filter Sheet (A-02/A-10): Buka menu Persetujuan sebagai approver. Pindah ke tab "Selesai", buka Filter Bottom Sheet, ubah urutan "terlama dulu" dan filter umur "Lebih dari 2 hari". Pastikan filter pill aktif tampil dan dapat dihapus.
2. Detail Lembur & Cuti (A-03/A-04): Buka detail pengajuan lembur dan cuti. Periksa sisa cuti (sebelum -> sesudah), overlap tim, lampiran surat dokter, progres lembur bulanan (X/40 j), serta banner batas 40 jam jika terlampaui.
3. Notifikasi Push Deep Link (A-11): Simulasikan notifikasi push persetujuan langsung membuka `ApprovalDetailScreen`. Pastikan memanggil GET /approvals/{type}/{id} dan menampilkan pesan informatif jika pengajuan sudah ditangani (404).
4. Beranda Approver (A-01): Buka beranda sebagai lead/approver. Pastikan kartu "Perlu keputusan Anda" langsung di bawah hero card, tile Koreksi/Tinjau muncul beserta peringatan overdue, dan pratinjau tim menampilkan daftar belum absen / terlambat / cuti.
5. Pengaturan Notifikasi Approver: Buka Profil > Preferensi Notifikasi Persetujuan. Ganti mode pengiriman (langsung vs ringkasan) dan toggle pengingat pagi 07.00 / sembunyikan isi.
6. Info Perusahaan Profil: Buka Profil Karyawan, pastikan baris Perusahaan menampilkan nama perusahaan dan kode tenant.

P2-5: KODE SELESAI - UJI MANUAL TERTUNDA 2026-11-24 19:05 — commit 1ae3bcc — belum diuji visual: screenshot dan uji manual (HP/browser) ditunda untuk pemilik

TITIK CEK — perlu review pemilik sebelum fase berikutnya

### Laporan Fase P2-5 — Web: Admin perusahaan: G61-G65
Repo/branch: web @ fix/audit-2026-11, commit: 1ae3bcc
Gate: hijau (pint ok, phpstan passed 0 errors, npm run build ok, tests passed 55/55 tests 280 assertions)

| ID | Status | Commit | Test | Catatan |
|---|---|---|---|---|
| ADM-4 | Diperbaiki | 1ae3bcc | CompanySettingsTest | Mengganti hardcoded logo fallback PTI ke monogram CSS av lg berbasis inisial nama perusahaan |
| ADM-7 | Diperbaiki | 1ae3bcc | UserSecurityAdminTest | Menambahkan kartu izin efektif, form reset kata sandi, tombol nonaktifkan 2FA, dan tabel sesi aktif perangkat beserta tombol keluarkan sesi di detail user |
| ADM-8 | Diperbaiki | 1ae3bcc | UserInvitationTest | Menambahkan tombol aksi undangan di header dan topbar serta seksi daftar undangan tertunda beserta aksi kirim ulang & batalkan |
| ADM-9 | Diperbaiki | 1ae3bcc | UserInvitationTest | Mengarahkan catatan pembuatan akun manual ke alur undangan email resmi |
| ADM-10 | Diperbaiki | 1ae3bcc | CompanySettingsTest | Menambahkan aksi cepat kirim pengingat dan kartu aksen status 2FA web wajib |
| ADM-11 | Diperbaiki | 1ae3bcc | CompanySettingsTest | Menyusun ulang layout grid dashboard admin (g g-21) dan menambahkan kolom Perubahan & avatar pada audit log |
| ADM-14 | Diperbaiki | 1ae3bcc | CompanyFaceSettingsTest, CompanyReminderSettingsTest | Menambahkan kartu pengaturan absensi wajah dan pengingat beserta view edit form khusus |
| ADM-15 | Diperbaiki | 1ae3bcc | CompanySettingsTest | Membersihkan blok redundan dan duplikat geofence lama di indeks pengaturan |
| ADM-17 | Diperbaiki | 1ae3bcc | OfficeLocationTest | Menambahkan selektor tipe zona (radius/polygon) dan tabel daftar multi-lokasi kantor beserta form kelola |
| ADM-19 | Diperbaiki | 1ae3bcc | ApprovalFlowSettingsTest | Menambahkan kolom Eskalasi dan menampilkan pemutus dinamis berdasarkan approver_roles |
| ADM-20 | Diperbaiki | 1ae3bcc | ApprovalFlowSettingsTest | Memperbaiki filter tab tipe alur persetujuan berbasis parameter query riil `?type=` |
| ADM-24 | Diperbaiki | 1ae3bcc | LeavePolicySettingsTest | Menyelaraskan kolom kebijakan cuti (lampiran, min. pengajuan, berlaku untuk) dan kartu pratinjau dampak |
| ADM-25 | Diperbaiki | 1ae3bcc | ScheduleSettingsAndErrorPagesTest | Menampilkan daftar shift, linimasa 24 jam visual, dan form konfigurasi aturan lembur perusahaan |

#### Daftar uji manual untuk pemilik di Web:
1. Logo Perusahaan (W-ADM-06): Buka Pengaturan Perusahaan tanpa mengunggah logo custom. Pastikan logo fallback adalah monogram avatar inisial perusahaan (`av lg`), bukan file PTI.
2. Keamanan & Sesi Pengguna (W-ADM-04): Buka Pengguna > Detail Pengguna. Coba aksi form Reset Kata Sandi, tombol Nonaktifkan 2FA, periksa tabel Izin Efektif serta tabel Sesi Aktif dan tombol Keluarkan Sesi.
3. Undangan Pengguna (W-ADM-02 & W-ADM-03): Buka Pengguna > Index. Pastikan ada tombol Tambah Manual & Undang Pengguna, serta tabel daftar Undangan Tertunda (Kirim Ulang / Batalkan). Buka Tambah Pengguna manual, pastikan link rekomendasi alur undangan via email aktif.
4. Dashboard Admin (W-ADM-01): Buka Dashboard dengan peran Admin Perusahaan. Periksa grid 2 kolom (g g-21), kartu aksen Wajibkan 2FA, aksi cepat Kirim Pengingat, serta tabel audit log dengan kolom Perubahan dan avatar.
5. Pengaturan Presensi Wajah & Pengingat (W-ADM-05): Buka Pengaturan Perusahaan. Pastikan ada kartu Absensi Wajah dan Notifikasi & Pengingat. Buka form masing-masing, ubah nilai ambang/liveness dan waktu pengingat lalu simpan.
6. Multi-Lokasi Kantor & Geofence (W-ADM-07): Buka Pengaturan Kantor. Pastikan ada dropdown tipe zona (Radius Lingkaran vs Polygon Geofence), serta tabel daftar multi-lokasi kantor dengan aksi Jadikan Utama dan Hapus.
7. Alur Persetujuan (W-ADM-08): Buka Pengaturan Alur Persetujuan. Klik tab Cuti, Lembur, Reimbursement (pastikan `?type=` aktif memfilter). Periksa kolom Eskalasi dan daftar Pemutus dinamis.
8. Kebijakan Cuti & Linimasa Shift (W-ADM-09 & W-ADM-10): Buka Pengaturan Kebijakan Cuti, periksa kolom Lampiran, Min. Pengajuan, Berlaku Untuk, serta kartu Pratinjau Dampak. Buka Pengaturan Jam Kerja, periksa tabel Shift & linimasa visual 24 jam serta form Aturan Lembur PP 35/2021.

P2-6: KODE SELESAI - UJI MANUAL TERTUNDA 2026-11-24 19:35 — commit 549d259 — belum diuji visual: screenshot dan uji manual (HP/browser) ditunda untuk pemilik

### Laporan Fase P2-6 — SDM: dashboard (G21), inbox (G22), resign (G25), impor (G23), dept/posisi (G26/27), skor wajah (G29)
Repo/branch: web @ fix/audit-2026-11, commit: 549d259
Gate: hijau (pint ok, phpstan passed 0 errors, npm run build ok, tests passed 19/19 tests 127 assertions)

| ID | Status | Commit | Test | Catatan |
|---|---|---|---|---|
| A09 | Diperbaiki | 549d259 | DashboardMetricsTest, P26HrManagementModuleTest | Render kartu mockup SDM G21: Payroll ring SVG + stepper, Belum absen + Ingatkan, Pengumuman, antrian Koreksi absen, dan tombol Unduh ringkasan |
| A10 | Diperbaiki | 549d259 | DashboardMetricsTest, P26HrManagementModuleTest | Menyelaraskan layout 4 KPI tiles (Hadir hari ini, Terlambat, Cuti & izin, Belum absen), grid g-21 (Perlu tindakan di kiri, ring payroll di kanan), kartu Kehadiran minggu ini, Tidak masuk hari ini, Ulang tahun & Kontrak habis |
| A11 | Diperbaiki | 549d259 | ApprovalInboxTest, P26HrManagementModuleTest | Mengintegrasikan antrian Koreksi Absen (`attendance_correction`) di ApprovalController, chip filter Koreksi Absen, dan auto-select item berbasis `openRequestId` di JS |
| A12 | Diperbaiki | 549d259 | P26HrManagementModuleTest | Menghapus tombol massal "Setujui semua lembur" sesuai keputusan pemilik (FB-00 §4) |
| A13 | Diperbaiki | 549d259 | P26HrManagementModuleTest | Menggunakan status pill dengan ikon dan mengganti overdue pill menjadi status kuning/warning `pill wr` |
| A14 | Diperbaiki | 549d259 | P26HrManagementModuleTest | Menambahkan tombol & modal Proses Resign di halaman show & resigned, banner interaktif checklist item keluar dengan tombol checklist toggle, serta sinkronisasi status resigned dan kolom tabel |
| A15 | Diperbaiki | 549d259 | P26HrManagementModuleTest | Mengganti tabel biasa ke antrian kartu wajah (queue cards) dengan foto 3 pose, per-pose score, consistency score, anti-spoofing score, retake suggestion, tombol Setujui/Minta ulang, dan filter tab status (`?status=`) |
| A16 | Diperbaiki | 549d259 | P26HrManagementModuleTest | Menambahkan tombol unduh laporan error (.xlsx) saat terjadi error impor, stepper tahapan, dan status badge `x-ui.status` |
| A17 | Diperbaiki | 549d259 | P26HrManagementModuleTest | Menambahkan field Kepala Departemen, Lokasi, dan Grup di form departemen; level, rentang gaji (dibatasi `manageSalary`), hiring slots di form posisi; kolom Kepala & Lokasi dan bar mini kehadiran di indeks departemen |

#### Daftar uji manual untuk pemilik di Web:
1. Dashboard SDM (W-SDM-01): Buka dashboard dengan akun Manager HRD. Pastikan 4 KPI tiles (Hadir hari ini, Terlambat, Cuti & izin, Belum absen) muncul, tombol Unduh ringkasan aktif, ring payroll SVG tampil di kolom kanan, dan kartu Ulang tahun serta Kontrak habis tampil di baris bawah.
2. Approval Inbox (W-SDM-03/04): Buka Kotak Masuk Persetujuan. Pastikan tombol massal "Setujui semua lembur" tidak ada. Cek chip filter "Koreksi absen". Buka URL dengan parameter `?open=attendance_correction_<id>` dan pastikan item tersebut langsung terpilih aktif di panel kanan.
3. Alur Resign & Exit Checklist (W-SDM-13): Buka Karyawan > Resign. Klik tombol "Proses resign", isi form modal dan simpan. Buka profil karyawan tersebut, periksa banner checklist keluar dan centang semua item checklist hingga selesai.
4. Skor Wajah & Verifikasi (W-SDM-14): Buka Kelola Wajah Karyawan. Periksa tab filter status (Menunggu, Disetujui, Ditolak, Belum daftar). Pada tab Menunggu, pastikan queue cards menampilkan preview 3 pose foto, skor per pose, skor konsistensi desimal, saran retake, dan tombol inline Setujui / Minta ulang.
5. Impor Karyawan (W-SDM-10): Buka Impor Karyawan, lakukan simulasi unggah file dengan data invalid. Pastikan tombol "Unduh laporan error (.xlsx)" muncul.
6. Departemen & Posisi (W-SDM-11/12): Buka Kelola Departemen > Tambah Departemen. Pastikan field Kepala Departemen, Lokasi, dan Grup dapat diisi dan tampil pada kolom tabel indeks departemen bersama bar mini kehadiran. Buka Kelola Posisi > Tambah Posisi, pastikan field Level, Status Hiring, dan Rentang Gaji dapat diinput.

P2-7: SEDANG 2026-11-24 19:51

P2-7: KODE SELESAI - UJI MANUAL TERTUNDA 2026-11-24 20:13 — commit d9e184a — belum diuji visual: screenshot dan uji manual (HP/browser) ditunda untuk pemilik

### Laporan Fase P2-7 — Waktu: G40, G33, G34, G35, G36, G37, G38, lembur
Repo/branch: web @ fix/audit-2026-11, commit: d9e184a
Gate: hijau (pint ok, phpstan passed 0 errors, npm run build ok, tests passed 10/10 feature tests 60 assertions)

| ID | Status | Commit | Test | Catatan |
|---|---|---|---|---|
| A18 | Diperbaiki | d9e184a | P27TimeManagementModuleTest | Mengintegrasikan tombol "Minta klarifikasi" (`attendances.request-clarification`), card "Riwayat 30 hari" (`$history`), dan Leaflet map config di `attendances/show.blade.php` |
| A19 | Diperbaiki | d9e184a | P27TimeManagementModuleTest | Menghubungkan kunci rekap `$lock` dengan header action (Kunci Rekap / Buka Kunci), banner warning ketika status `isLocked()`, serta modal konfirmasi lock dan unlock di `attendances/recap.blade.php` |
| A20 | Diperbaiki | d9e184a | P27TimeManagementModuleTest, WebMatrixStubAndSettingsFixTest | Menambahkan kode `l` (Libur nasional) dan `o` (Dinas luar) pada `AttendanceMatrixLegend`, swatch dengan huruf, titik abu `·` untuk hari belum terjadi, total 4 kolom (`H`, `T`, `C/S`, `A`), serta tombol Cetak & Ekspor Excel di `attendances/matrix.blade.php` |
| A21 | Diperbaiki | d9e184a | P27TimeManagementModuleTest | Mengganti kelas `.wk-c.c` dari warna merah produk (`var(--prs)/var(--prd)`) menjadi warna token info (`var(--ins)/var(--in)`) di `clean-ui.css` |
| A22 | Diperbaiki | d9e184a | P27TimeManagementModuleTest | Menambahkan tombol/badge SP per baris karyawan, tautan unduh PDF SP (`attendances.warnings.pdf`), dan modal penerbitan SP (`attendances.evaluation.warn`) di `attendances/evaluation.blade.php` |
| A23 | Diperbaiki | d9e184a | P27TimeManagementModuleTest | Menambahkan tombol toolbar "Salin minggu lalu" (`schedules.copy-week`), "Auto-isi" (`schedules.auto-fill`), "Publikasikan" (`schedules.publish`), banner konflik terdeteksi, dan kartu keterisian staf shift di `schedules/index.blade.php` |
| A24 | Diperbaiki | d9e184a | P27TimeManagementModuleTest | Menambahkan tombol "Impor SKB" di header, modal wizard impor 3 langkah (`holidays.import.template/preview/process`), dan deteksi AJAX dampak libur (`holidays.impact`) di `settings/holidays.blade.php` |
| A25 | Diperbaiki | d9e184a | P27TimeManagementModuleTest | Menambahkan tautan unduh dokumen bukti (`attachment_path`) dan analisis konteks cuti (hari kerja vs kalender, saldo sebelum → sesudah, minimal notice, overlap tim) di `leave_requests/show.blade.php`, serta kolom Hari dan Saldo di `leave_requests/index.blade.php` |
| A26 | Diperbaiki | d9e184a | P27TimeManagementModuleTest | Menambahkan bar penyesuaian kuota massal (`leave-requests.quotas.bulk-adjust`), KPI tile "Hangus ≤30 hari" (`$expiring`), dan form penyesuaian kuota berizin `manageQuota` di `leave_requests/quota_detail_modal.blade.php` |
| A27 | Diperbaiki | d9e184a | P27TimeManagementModuleTest | Memproteksi tombol "Ajukan cuti / atas nama" dan tautan "Atur kebijakan" dengan izin `manage_leave` / `@can('manageQuota')` di `leave_requests/quotas.blade.php` |
| A28 | Diperbaiki | d9e184a | P27TimeManagementModuleTest | Menambahkan tombol "Ekspor", banner peringatan limit 40 jam (`$summary['over_limit'] > 0`), kolom "Total bulan ini / 40 j" dengan bar `.prog`, dan tombol pembatalan lembur pending (`overtimes.cancel`) di `overtimes/index.blade.php` |
| A29 | Diperbaiki | d9e184a | P27TimeManagementModuleTest | Menambahkan kolom "Shift" dan "Wajah" (dengan warna merah jika skor di bawah ambang), tile KPI "Cuti / izin", label rasio Hadir `/ total · %`, dan memperbaiki subtitle mode review di `attendances/index.blade.php` |

#### Daftar uji manual untuk pemilik di Web:
1. Detail Presensi & Map (W-WKT-02): Buka detail kehadiran karyawan (`attendances/{id}`). Pastikan Leaflet map titik lokasi presensi muncul, kartu "Riwayat 30 hari" terisi, dan tombol "Minta klarifikasi" aktif dengan modal alasan.
2. Kunci Rekap Presensi (W-WKT-05): Buka Rekap Presensi. Klik "Kunci Rekap" pada periode berjalan, pastikan banner kuning peringatan terkunci muncul dan tombol berganti menjadi "Buka Kunci". Uji form buka kunci dengan mengisi alasan.
3. Matriks Presensi (W-WKT-04): Buka Matriks Kehadiran. Pastikan legenda menampilkan huruf di dalam swatch dan menyertakan Libur (L) & Dinas Luar (O), hari yang belum terjadi dirender titik abu, kolom total adalah H/T/C·S/A, serta tombol Cetak dan Ekspor Excel berfungsi.
4. Evaluasi Keterlambatan & SP (W-WKT-06): Buka Evaluasi Presensi. Pastikan muncul tombol "SP" pada baris karyawan terlambat berulang, buka modal penerbitan SP, terbitkan SP, lalu klik tautan unduh PDF SP.
5. Jadwal Shift & Konflik (W-WKT-08): Buka Jadwal Kerja Mingguan. Pastikan tombol "Salin minggu lalu", "Auto-isi", dan "Publikasikan" muncul di toolbar atas. Cek banner peringatan konflik jadwal dan kartu keterisian shift (coverage) per divisi.
6. Impor Hari Libur SKB (W-WKT-09): Buka Pengaturan Hari Libur. Klik tombol "Impor SKB", pastikan modal wizard 3 langkah (unduh template, upload berkas, proses) muncul. Cek dialog peringatan dampak libur saat menambah hari libur baru.
7. Konteks & Bukti Cuti (W-WKT-10 & W-WKT-11): Buka daftar Cuti, pastikan kolom "Hari" dan "Saldo sebelum → sesudah" tampil. Buka salah satu detail pengajuan cuti, pastikan tautan "Lampiran Dokumen Bukti" muncul (jika ada file), serta panel Konteks Cuti (hari kerja vs kalender, saldo, min notice, bentrok tim) terisi.
8. Kuota Cuti & Penyesuaian (W-WKT-12 & W-WKT-13): Buka Kuota Cuti. Pastikan tile KPI "Hangus ≤30 hari" tampil, tombol "Ajukan atas nama" terproteksi izin, bar "Penyesuaian Massal" aktif saat checklist karyawan dipilih, dan modal detail kuota memiliki form penyesuaian kuota.
9. Lembur & Batas 40 Jam (W-WKT-15): Buka Pengajuan Lembur. Pastikan banner peringatan muncul jika ada staf melewati 40 jam, periksa kolom "Total bulan ini / 40 j" dengan progress bar, tombol "Ekspor", dan tombol aksi "Batalkan" pada pengajuan lembur yang masih pending.
10. Daftar Presensi Shift & Skor Wajah (W-WKT-01): Buka Daftar Presensi Harian. Pastikan tabel memiliki kolom "Shift" dan kolom "Wajah" (angka skor desimal berwarna merah jika di bawah ambang batas kantor). Pastikan tile KPI Cuti/izin muncul.

P2-8: SEDANG 2026-11-24 20:33
P2-8: KODE SELESAI - UJI MANUAL TERTUNDA 2026-11-24 21:15 — commit 864ddbe — belum diuji visual: screenshot dan uji manual (HP/browser) ditunda untuk pemilik

### Laporan Fase P2-8 — Keuangan: G41-G49
Repo/branch: web @ fix/audit-2026-11, commit: 864ddbe
Gate: hijau (pint ok, phpstan passed 0 errors, npm run build ok, tests passed: P28FinanceModuleTest 11/11 passed 43 assertions, NavigationAndActionPermissionsTest 6/6 passed, PayrollManagementTest 30/30 passed, TaiwanReimbursementDiscussionTest 8/8 passed)

| ID | Status | Commit | Test | Catatan |
|---|---|---|---|---|
| M01 | Diperbaiki | 864ddbe | P28FinanceModuleTest, NavigationAndActionPermissionsTest | Menambahkan `id="reopen-dialog"` pada form modal buka kembali periode di `period-show.blade.php` dan fallback resolusi `companyId` di `PayrollPeriodShowController.php` |
| M02 | Diperbaiki | 864ddbe | P28FinanceModuleTest, PayrollManagementTest | Membangun panel kasus `rule['cases']` dengan tombol Koreksi dan form `Tandai benar` (POST ke `payrolls.evaluation.decide`), judul header "Evaluasi Pra-Finalisasi Payroll", serta merender detail array evidence di `evaluation.blade.php` |
| M03 | Diperbaiki | 864ddbe | P28FinanceModuleTest | Menambahkan checkbox `recalculate_pph21`, tabel breakdown komponen Lama/Baru/Selisih dengan preview live fetch ke `payrolls.correction.preview`, serta merender kartu jejak audit riwayat koreksi `$history` di `correction.blade.php` |
| M04 | Diperbaiki | 864ddbe | P28FinanceModuleTest | Mengganti tombol submit langsung slip menjadi Modal B-9 "Terbitkan Slip Gaji" dilengkapi checkbox persetujuan verifikasi data di `show.blade.php` |
| M05 | Diperbaiki | 864ddbe | P28FinanceModuleTest | Mengubah KPI tile 4 & 5 ("Selisih vs bln lalu"), tombol "Lihat periode", grafik batang tren biaya 6 bulan dan daftar 5 periode sebelumnya di `index.blade.php` serta kalkulasi tren di `PayrollController.php` |
| M06 | Diperbaiki | 864ddbe | P28FinanceModuleTest | Merender mode riwayat karyawan (`?employee=`), kartu info karyawan, grafik 12 bulan, kolom "vs bln lalu" & badge naik gaji, serta tautan ekspor ke `payrolls.history.export` di `history.blade.php` |
| M07 | Diperbaiki | 864ddbe | P28FinanceModuleTest | Menambahkan tombol aksi "Kirim ulang" (`payrolls.resend-slip`), status pembukaan slip oleh karyawan (`$viewed`), dan estimasi NTD pada gaji bersih THP bila `currency` bukan IDR di `slip.blade.php` |
| M08 | Diperbaiki | 864ddbe | P28FinanceModuleTest | Menghapus teks hard-coded SaaS PTI/Perseverance di footer paperless slip dan PDF, menggantinya dengan nama perusahaan dinamis `$slipCompanyName` serta fungsi lokalisasi `__()` di `slip.blade.php` dan `pdf.blade.php` |
| M09 | Diperbaiki | 864ddbe | P28FinanceModuleTest | Menyelaraskan kolom tabel reimbursement per mockup (`Pengaju · Kategori · Nominal · Bukti · Posisi · Umur · Status · (Tahap) · Aksi`), filter toolbar `category` dan `sla`, tombol "Ekspor", dan menghapus keputusan inline di baris tabel di `reimbursements/index.blade.php` |
| M10 | Diperbaiki | 864ddbe | P28FinanceModuleTest | Mengirimkan `$centralEnabled` dari `ReimbursementController.php` dan menyembunyikan tab pusat, kartu stat "Dikirim ke pusat", dan chip pusat jika toggle bernilai false di `reimbursements/index.blade.php` |
| M11 | Diperbaiki | 864ddbe | P28FinanceModuleTest | Merender estimasi NTD (kurs), nomor voucher TW-REQ `requisition_number`, badge umur SLA (>5 hr / >7 hr), dan chip nama tahap approval di tabel `reimbursements/index.blade.php` |
| M12 | Diperbaiki | 864ddbe | P28FinanceModuleTest | Menambahkan banner peringatan `alert warn` "Tidak ada bukti terlampir", baris metadata Kategori & Kurs TWD, mengubah judul kartu "Keputusan GM / Management", dan merender kartu diskusi & form komentar (`reimbursements.comments.store`) di `reimbursements/show.blade.php` |
| M13 | Diperbaiki | 864ddbe | P28FinanceModuleTest | Menambahkan kartu pengaturan "Pengaturan payroll" (`payrolls.settings.edit`) dan "Kurs valuta (IDR→TWD)" (`exchange-rates.index`) di `settings/index.blade.php`, serta kolom "Berlaku untuk" (`applies_to_type`) di `payrolls/components.blade.php` |
| M14 | Diperbaiki | 864ddbe | P28FinanceModuleTest | Menambahkan tombol "Ekspor" di header, chip filter status `Semua`, `Terbit`, `Terjadwal`, `Draf`, dan tombol form "Ingatkan" (`announcements.remind`) dengan rate limit 24 jam di `announcements/index.blade.php` |

#### Daftar uji manual untuk pemilik di Web:
1. Periode Payroll & Reopen (W-KEU-03/06/07): Buka periode payroll yang terkunci (`payrolls/period/2026-10`). Pastikan tombol "Buka Kembali" muncul untuk admin dan modal buka kembali `#reopen-dialog` berfungsi membuka kunci periode.
2. Evaluasi Pra-Finalisasi & Kasus (W-KEU-04): Buka evaluasi payroll (`payrolls/evaluation?month=11&year=2026`). Periksa panel kasus di bagian bawah dengan rincian evidence, tombol "Koreksi" yang menuju form koreksi, dan tombol "Tandai benar" dengan input alasan.
3. Koreksi Gaji & Breakdown Selisih (W-KEU-05): Buka form koreksi payroll karyawan. Pastikan checkbox "Hitung ulang PPh 21 otomatis" ada, ubah nominal gaji/tunjangan untuk melihat tabel komparasi Lama vs Baru vs Selisih, dan pastikan kartu riwayat audit koreksi masa lalu tampil.
4. Terbitkan Slip Modal B-9 (W-KEU-06): Buka detail draf payroll karyawan (`payrolls/{id}`). Klik "Terbitkan slip gaji" dan pastikan modal konfirmasi B-9 terbuka dengan checkbox "Saya sudah memeriksa kebenaran data absensi..." sebelum submit diperbolehkan.
5. Indeks Payroll & Tren 6 Bulan (W-KEU-01): Buka daftar payroll (`payrolls`). Pastikan kartu aktif memiliki tombol "Lihat periode", tile ke-5 menampilkan "Selisih vs bln lalu", serta grafik batang tren biaya 6 bulan dan tabel 5 periode sebelumnya tampil.
6. Riwayat Payroll Mode Karyawan (W-KEU-10): Buka riwayat payroll dengan query `?employee=EMP-FIN-01`. Pastikan kartu profil karyawan, grafik tren 12 bulan, kolom "vs bln lalu" dengan badge naik gaji muncul, dan tombol ekspor mengarah ke `payrolls.history.export`.
7. Kirim Ulang Slip & Estimasi NTD (W-KEU-11): Buka slip gaji karyawan (`payrolls/{id}/slip?currency=both`). Pastikan tombol "Kirim ulang" ada di topbar, status "Dibuka / Belum dibuka oleh karyawan" tampil di header slip, serta estimasi NTD dan kurs tampil pada baris THP (jika ada kurs TWD).
8. Indeks Reimbursement & Central Toggle (W-KEU-12 & W-KEU-15): Buka daftar reimbursement. Jika toggle pengajuan pusat dinonaktifkan di perusahaan, pastikan tab dan filter pusat tidak tampil. Periksa kolom baru: Pengaju, Kategori, Nominal (dengan est NTD), Bukti, Posisi, Umur (SLA), Status, dan tombol "Buka".
9. Detail Reimbursement, Alert Bukti, & Diskusi (W-KEU-13): Buka detail reimbursement yang tidak memiliki lampiran kuitansi, pastikan banner kuning "Tidak ada bukti terlampir" muncul. Periksa kartu "Keputusan GM / Management" dan kartu "Diskusi & Catatan" dengan formulir pengiriman balasan/catatan.
10. Pengaturan Valuta & Pengumuman (W-KEU-08, W-PRS-01): Buka Pengaturan untuk melihat tautan "Kurs valuta (IDR→TWD)" dan "Pengaturan payroll". Buka daftar Pengumuman (`announcements`), pastikan chip filter status (Semua/Terbit/Terjadwal/Draf), tombol "Ekspor", dan tombol "Ingatkan" pada pengumuman terbit muncul.


P2-9: KODE SELESAI - UJI MANUAL TERTUNDA 2026-11-24 21:42 — commit ba4be2d — belum diuji visual: screenshot dan uji manual (HP/browser) ditunda untuk pemilik

### Laporan Fase P2-9 — Perusahaan: G51-G56, bantuan, bug pengumuman/audit
Repo/branch: web @ fix/audit-2026-11, commit: ba4be2d
Gate: hijau (pint ok, phpstan passed 0 errors, npm run build ok, tests passed: P29CompanyModuleEnhancementsTest 11/11 passed 48 assertions, SharedFileManagementTest 11/11 passed 42 assertions)

| ID | Status | Commit | Test | Catatan |
|---|---|---|---|---|
| M15 | Diperbaiki | ba4be2d | P29CompanyModuleEnhancementsTest | Multi-select `department_ids[]` dan `shift_ids[]` pada `announcements/create.blade.php`, pratinjau draf otomatis, dan passing `$shifts` di `AnnouncementController.php` |
| M16 | Diperbaiki | ba4be2d | P29CompanyModuleEnhancementsTest, SharedFileManagementTest | Menambahkan folder (`#newFolderDialog`), versi file (`versions.store/download`), kartu pengakuan (`$acknowledged`/`$pending`), tombol "Edit Dokumen" ke `shared-files.edit`, kuota penyimpanan, dan opsi `access_scope`/`requires_acknowledgement` di `shared_files` index, create, edit, show |
| M17 | Diperbaiki | ba4be2d | P29CompanyModuleEnhancementsTest | Menambahkan kartu jadwal pengiriman laporan otomatis (`reports.schedules.index`) dan tautan laporan gabungan Payroll & Lembur (`reports.payroll-overtime`) di `reports/index.blade.php` |
| M18 | Diperbaiki | ba4be2d | P29CompanyModuleEnhancementsTest | Menambahkan chip filter `Mencurigakan` (`suspicious`) dan `Sistem` (`system`), serta meneruskan seluruh query filter aktif pada tautan ekspor audit log di `audit-logs/index.blade.php` |
| M19 | Diperbaiki | ba4be2d | P29CompanyModuleEnhancementsTest | Menampilkan badge keputusan inline ("Sudah disetujui / Ditolak oleh [decided_by_name] · [decided_at]") dan menggunakan `resolveGroup()` pada `notifications/_list.blade.php` |
| M20 | Diperbaiki | ba4be2d | P29CompanyModuleEnhancementsTest | Menambahkan kartu "Kontak Dukungan" membaca `config('platform.support_email')`, `config('platform.support_phone')`, dan `config('platform.support_hours')` di `help/index.blade.php` |
| M21 | Diperbaiki | ba4be2d | P29CompanyModuleEnhancementsTest | Menambahkan selector mata uang (`idr`, `both`, `ntd`) dan merender kolom NT$ saat `$ntdCurrency` aktif di `reports/payrolls.blade.php` |
| M22 | Diperbaiki | ba4be2d | P29CompanyModuleEnhancementsTest | Menghapus hardcoded "PT. Perseverance HRMS" dan "Sistem HRMS Perseverance" pada template PDF laporan, menggantinya dengan nama perusahaan dinamis `$pdfCompanyName` dan `config('app.name', 'HRMS')` di `reports/pdf/layout.blade.php` |
| M23 | Diperbaiki | ba4be2d | P29CompanyModuleEnhancementsTest | Restyle `reports/reimbursements.blade.php` menggunakan `<x-ui.page-header>` dan `<x-ui.kpi>`, serta memproteksi opsi/filter pusat dengan cek `$centralEnabled` |
| B16 | Diperbaiki | ba4be2d | P29CompanyModuleEnhancementsTest | Memperbaiki bug edit pengumuman di `AnnouncementController::update` dan `announcements/edit.blade.php` agar deseleksi departemen/shift tersinkronisasi bersih kembali ke semua karyawan tanpa dinonaktifkan oleh JS submit |
| B17 | Diperbaiki | ba4be2d | P29CompanyModuleEnhancementsTest | Menambahkan penanganan status `archived` di `announcements/index.blade.php` (tone `n`, ikon `archive`, label `Diarsipkan`) dan chip filter Diarsipkan di controller |
| B18 | Diperbaiki | ba4be2d | P29CompanyModuleEnhancementsTest | Memetakan session `status` ke flash `info` pada `layouts/app.blade.php` dan `ReportExportController.php` sehingga ekspor audit >90 hari tidak lagi diam |

#### Daftar uji manual untuk pemilik di Web:
1. Pengumuman Multi-Target & Draft Hint (W-PRS-02, W-PRS-01): Buka form buat dan edit pengumuman (`announcements/create` dan `announcements/{id}/edit`). Pastikan multi-select departemen dan shift dapat dipilih lebih dari satu, teks "Draf tersimpan otomatis" tampil, dan status pengumuman `archived` memiliki label "Diarsipkan" berwarna abu-abu netral (`n`).
2. Berkas Bersama / Shared Files (W-PRS-04/05/06): Buka berkas bersama (`shared-files`). Pastikan tombol "Buat Folder" membuka modal folder, bar kuota penyimpanan tampil, tombol "Edit" dan form edit dokumen berfungsi, form unggah mendukung `access_scope` dan `requires_acknowledgement`, serta halaman detail menampilkan riwayat versi dan kartu pengakuan penerima.
3. Laporan Berkala & Valuta NTD (W-PRS-07, W-PRS-10): Buka menu Laporan (`reports`). Pastikan kartu jadwal laporan otomatis tampil dan mengarah ke `reports/schedules`. Buka Laporan Penggajian (`reports/payrolls`) dengan pilihan valuta NTD/Keduanya dan periksa kolom NT$.
4. Restyle Reimbursement & Template PDF Bersama (W-PRS-08..10): Buka Laporan Reimbursement (`reports/reimbursements`), pastikan tampilan konsisten dengan header UI modern dan opsi pusat tersembunyi jika toggle nonaktif. Unduh laporan dalam format PDF dan pastikan footer/header memuat nama perusahaan dinamis penyewa saat ini.
5. Filter & Ekspor Audit Log (W-PRS-11): Buka Audit Logs (`audit-logs`). Periksa chip filter "Mencurigakan" dan "Sistem". Lakukan filter dan klik tombol "Ekspor"; pastikan seluruh parameter URL filter terbawa dan notifikasi toast info muncul saat rentang tanggal lebih dari 90 hari.
6. Notifikasi & Halaman Bantuan (W-PRS-13, W-PRS-16): Buka panel notifikasi (`notifications`) untuk memeriksa status persetujuan tertera jelas (nama approver dan waktu). Buka menu Bantuan (`help`), periksa kartu kontak dukungan memuat email dan nomor bantuan dari konfigurasi platform.
P2-10: SEDANG 2026-11-24 21:45

P2-10: KODE SELESAI - UJI MANUAL TERTUNDA 2026-11-24 21:56 — commit ee9ceb5 — belum diuji visual: screenshot dan uji manual (HP/browser) ditunda untuk pemilik

### Laporan Fase P2-10 — Super admin: tangguhkan/pulihkan, G66-G75, banner, menu
Repo/branch: web @ fix/audit-2026-11, commit: ee9ceb5
Gate: hijau (pint ok, phpstan passed 0 errors, npm run build ok, tests passed: P210SuperAdminEnhancementsTest 6/6 passed 32 assertions, PlatformViewsTest 2/2 passed 37 assertions, CompanyManagementTest 6/6 passed 27 assertions)

| ID | Status | Commit | Test | Catatan |
|---|---|---|---|---|
| F08 | Diperbaiki | ee9ceb5 | P210SuperAdminEnhancementsTest | Menghubungkan modal tangguhkan di `companies/edit.blade.php` ke route `platform.tenants.suspend` (`TenantLifecycleService::suspend`), menyediakan pilihan dropdown `reason`, menampilkan angka dampak pengguna & karyawan `impact()`, opsi kirim email, dan input konfirmasi ketik nama tenant |
| F09 | Diperbaiki | ee9ceb5 | P210SuperAdminEnhancementsTest | Menambahkan state tenant ditangguhkan (`alert dg` banner) dan tombol form "Pulihkan tenant" ke `platform.tenants.reactivate` pada `companies/edit.blade.php` |
| F10 | Diperbaiki | ee9ceb5 | P210SuperAdminEnhancementsTest | Memperbarui dashboard super admin `dashboard/_platform.blade.php` membaca `PlatformMetricsService::summary(period)`: KPI tenant aktif/trial/suspended, kapasitas kursi, tabel tenant mendekati batas kuota, status layanan, dan tombol filter 7d/30d/12m & Ekspor |
| F11 | Diperbaiki | ee9ceb5 | P210SuperAdminEnhancementsTest | Menambahkan item sidebar navigasi Super Admin "Paket & Kuota" mengarah ke `platform.plans.index` pada `components/sidebar.blade.php` |
| F12 | Diperbaiki | ee9ceb5 | P210SuperAdminEnhancementsTest | Menambahkan item sidebar navigasi Super Admin "Status Layanan" mengarah ke `platform.status.index` pada `components/sidebar.blade.php` |
| F13 | Diperbaiki | ee9ceb5 | P210SuperAdminEnhancementsTest | Menghubungkan sidebar navigasi "Pengaturan" Super Admin langsung ke `platform.settings.edit` pada `components/sidebar.blade.php` |
| F14 | Diperbaiki | ee9ceb5 | P210SuperAdminEnhancementsTest | Memasang `<x-platform-banner/>` di atas konten utama pada `layouts/app.blade.php` serta restyle menggunakan token desain alert (`alert warn/dg/info`) di `components/platform-banner.blade.php` |
| F15 | Diperbaiki | ee9ceb5 | P210SuperAdminEnhancementsTest | Menyelaraskan masking email `PlatformUserService::maskEmail()` pada tabel pengguna `users/index.blade.php` untuk Super Admin |
| F16 | Diperbaiki | ee9ceb5 | P210SuperAdminEnhancementsTest | Mengarahkan tombol header aksi "Matriks izin" di `roles/index.blade.php` ke route `platform.roles.matrix` |
| F17 | Diperbaiki | ee9ceb5 | P210SuperAdminEnhancementsTest | Menambahkan kolom "Tenant" pada tabel jejak audit `audit-logs/index.blade.php` khusus untuk peran Super Admin dengan eager-loading `user.company` |
| F18 | Diperbaiki | ee9ceb5 | P210SuperAdminEnhancementsTest | Menambahkan tombol form "Uji semua" ke `platform.integrations.test-all` di `settings/integrations.blade.php` |
| F19 | Diperbaiki | ee9ceb5 | P210SuperAdminEnhancementsTest | Menyembunyikan tab pengaturan internal tenant (Profil perusahaan, Kantor, Jam kerja, Hari libur, Kebijakan cuti, Alur persetujuan) pada `settings/_nav.blade.php` ketika dilihat oleh Super Admin |

#### Daftar uji manual untuk pemilik di Web:
1. Penangguhan & Pemulihan Tenant (W-SA-04): Buka edit tenant (`companies/{id}/edit`). Pastikan tombol "Tangguhkan tenant" membuka modal dialog dengan pilihan alasan dan hitungan pengguna yang terdampak. Ketik nama perusahaan untuk mengaktifkan tombol tangguhkan. Setelah ditangguhkan, periksa apakah banner peringatan merah muncul dan tombol berganti menjadi "Pulihkan tenant".
2. Dashboard Platform Super Admin (W-SA-01): Buka dashboard dengan akun Super Admin. Pastikan KPI tenant (Aktif, Masa Percobaan, Ditangguhkan, Kapasitas Kursi) tampil dengan benar, tabel tenant mendekati batas kuota muncul bila ada, dan tombol filter rentang waktu (7 hr, 30 hr, 12 bln) serta tombol Ekspor berfungsi.
3. Banner Pemeliharaan / Insiden Global (G75): Buka halaman banner platform (`platform/banners`) dan buat sebuah banner aktif tipe pemeliharaan atau insiden. Periksa seluruh halaman aplikasi untuk memastikan banner muncul di bagian atas konten dengan gaya token yang sesuai.
4. Navigasi Sidebar & Matriks Izin (W-SA-05, W-SA-09, W-SA-13): Periksa sidebar akun Super Admin untuk memastikan menu "Paket & Kuota", "Status Layanan", dan tautan langsung "Pengaturan" tersedia. Buka halaman Peran & Izin dan periksa tombol "Matriks izin" mengarahkan langsung ke matriks per modul.
5. Log Audit Lintas Tenant (W-SA-11): Buka menu Audit Trail (`audit-logs`). Pastikan kolom "Tenant" tampil dan menampilkan nama perusahaan dari pengguna yang melakukan aksi.

P2-11: KODE SELESAI - UJI MANUAL TERTUNDA 2026-11-24 22:18 — commit c3b817b — belum diuji visual: screenshot dan uji manual (HP/browser) ditunda untuk pemilik
TITIK CEK — perlu review pemilik sebelum fase berikutnya

Gate: hijau (pint ok, phpstan passed 0 errors, npm run build ok, tests passed: P211TaiwanEnhancementsTest 7/7 passed 36 assertions, Taiwan* suite 47/47 passed)

| ID | Status | Commit | Test | Catatan |
|---|---|---|---|---|
| F20 | Diperbaiki | c3b817b | P211TaiwanEnhancementsTest | Menambahkan tombol modal "Minta info" dan dialog aksi pada detail reimburse `reimbursements/show.blade.php` |
| F21 | Diperbaiki | c3b817b | P211TaiwanEnhancementsTest | Dikonfirmasi sudah diimplementasikan di P2-8/P2-9 pada `payrolls/slip`, `payrolls/pdf`, dan `reports/payrolls` dengan estimasi NTD dan badge kurs |
| F22 | Diperbaiki | c3b817b | P211TaiwanEnhancementsTest | Melengkapi strip statistik Taiwan (Menunggu Anda, Masih di tahap PTI, Disetujui bulan ini, Rata-rata waktu putus), chip filter "Semua", subjudul kurs acuan, kolom Prioritas, estimasi NTD konsisten, badge status `isAwaitingInfo()` pada `reimbursements/index.blade.php` |
| F23 | Diperbaiki | c3b817b | P211TaiwanEnhancementsTest | Menghubungkan kartu pengajuan ke pusat per-item (top 4 requests), breakdown biaya gaji per departemen, format NTD ringkas `CompactNumber::format()`, delta turnover dan severity risiko pada `dashboard/_taiwan.blade.php` dan `TaiwanDashboardService.php` |
| F24 | Diperbaiki | c3b817b | P211TaiwanEnhancementsTest | Menambahkan form preferensi bahasa (ID/EN), timezone (Asia/Taipei vs Asia/Jakarta), dan opsi `weekly_summary_opt_in` khusus akun Taiwan pada `settings/account.blade.php` |
| F25 | Diperbaiki | c3b817b | P211TaiwanEnhancementsTest | Memasang banner alert kegagalan email 7 hari (`mailFailuresLast7Days`) untuk akun Taiwan/HRD pada `layouts/app.blade.php` |
| F26 | Diperbaiki | c3b817b | P211TaiwanEnhancementsTest | Menambahkan navigasi sidebar grup "Pantauan" (Karyawan, Absensi, Cuti, Lembur), "Keuangan" (Payroll, Reimburse), "Laporan", dan label "Pengajuan ke pusat" serta "Akun & bahasa" pada `components/sidebar.blade.php` |
| F27 | Diperbaiki | c3b817b | P211TaiwanEnhancementsTest | Memperbaiki hierarki tombol 403 Taiwan (tombol primer "Lihat detail", tombol ghost "Minta HRD mengubah" dan "Ke Beranda"), menambahkan banner info hak akses Taiwan Account dan kontak HRD, serta catatan audit percobaan akses pada `errors/403.blade.php` |

#### Daftar uji manual untuk pemilik di Web:
1. Diskusi & Aksi Minta Info Reimburse (W-TW-04): Buka detail reimbursement (`reimbursements/{id}`) dengan akun Taiwan. Pastikan tombol "Minta info" membuka modal dialog dan mengirim komentar tipe `request_info`.
2. Tampilan Daftar Reimburse Taiwan (W-TW-03): Buka daftar reimbursement (`reimbursements`). Pastikan strip 4 kartu statistik Taiwan muncul, chip filter "Semua" aktif, subjudul kurs acuan muncul, dan estimasi NTD tertera di setiap baris.
3. Dashboard Taiwan (W-TW-01): Buka dashboard dengan akun Taiwan. Pastikan kartu "Pengajuan ke pusat menunggu" menampilkan rincian item pengajuan, kartu "Biaya gaji per departemen" menampilkan nominal IDR per departemen, nilai NTD tampil dalam format ringkas (mis. "≈ NT$ 2.58 M"), dan kurs acuan tertera.
4. Pengaturan Akun & Preferensi Taiwan (W-TW-17): Buka menu Akun Saya (`settings/account`). Pastikan form preferensi bahasa (Bahasa Indonesia / English), pilihan zona waktu (Asia/Taipei / Asia/Jakarta), dan toggle rangkuman mingguan tersedia dan tersimpan dengan benar.
5. Banner Kegagalan Email & Sidebar Navigasi Taiwan (G81, W-TW-08..13): Masuk sebagai akun Taiwan. Pastikan jika ada kegagalan kirim email dalam 7 hari terakhir muncul banner peringatan kuning di bagian atas halaman. Periksa sidebar navigasi Taiwan memiliki grup "Pantauan", "Keuangan", dan tautan ke absensi, lembur, cuti, payroll, dan reimburse.
6. Halaman 403 Khusus Akun Taiwan (W-TW-18): Akses halaman terlarang (misal aksi mutasi atau persetujuan lokal). Pastikan halaman 403 menampilkan penjelasan khusus Taiwan Account, tombol primer "Lihat detail", tombol sekunder "Minta HRD mengubah", dan catatan audit akses.


P3-1: SEDANG 2026-11-24 22:20
P3-1: KODE SELESAI - UJI MANUAL TERTUNDA 2026-11-24 22:48 — commit d4242b7 — belum diuji di HP: deviasi visual dan pengujian layout pada perangkat fisik POCO X7 memerlukan verifikasi langsung oleh pemilik

### Laporan Fase P3-1 — Deviasi visual dan minor mobile (sisa temuan F3/F4/F5-F6)
Repo/branch: mobile @ fix/audit-2026-11, commit: d4242b7
Gate: hijau (tsc 0 error, eslint 0 error, vitest 59 passed / 335 tests, jest 17 passed / 75 tests)

| ID | Status | Commit | Test | Catatan |
|---|---|---|---|---|
| B7 | Diperbaiki | d4242b7 | LoginScreen.test.tsx | Form login hanya menampilkan `localError`, tidak membocorkan `authError` mentah |
| B11 | Diperbaiki | d4242b7 | npm test | Tombol coba lagi LivenessDock menggunakan `brand700` kontras di dark mode |
| B12 | Tidak terbukti | — | useSafeArea.test.ts | ClarificationScreen sudah memakai `useTopInset()` sejak fase P0-10 |
| B13 | Diperbaiki | d4242b7 | npm test | AttachmentPickerRow dibatasi `max={1}` sesuai kemampuan backend |
| B14 | Diperbaiki | d4242b7 | attendanceHistory.test.ts | Filter cuti dan kalender menampilkan kode C dengan tone `colors.inf` |
| B15 | Diperbaiki | d4242b7 | attendanceHistory.test.ts | Perhitungan overlap tanggal cuti bulanan |
| B17 | Diperbaiki | d4242b7 | p15I18nFix.test.tsx | VerifyingView menerima `actionLabel`, fallback jarak menampilkan tanda pisah `—` |
| B18 | Diperbaiki | d4242b7 | npm test | Hapus looping permission effect di Android, tampilkan alasan penolakan foto wajah sebelumnya di intro |
| B19 | Diperbaiki | d4242b7 | deriveHero.test.ts | Prioritas cek `isCompletedToday`/`isCheckedIn` sebelum `hasShiftToday` |
| B20 | Diperbaiki | d4242b7 | deriveHero.test.ts | Akhiran zona waktu di HeroCompactBar dipassing dinamis dari data jadwal kantor |
| M1 | Diperbaiki | d4242b7 | p15I18nFix.test.tsx | Header VerifyingView dengan judul Absen Masuk/Pulang dan ikon X nonaktif |
| M2 | Diperbaiki | d4242b7 | AttendanceScanScreen.test.tsx | LivenessDock merender lokasi dan jarak |
| M3 | Diperbaiki | d4242b7 | npm test | Tukar posisi ringkasan statistik sebelum kalender riwayat presensi |
| M4 | Diperbaiki | d4242b7 | npm test | DayStatusPill mengikuti aturan status = icon + text |
| M5 | Diperbaiki | d4242b7 | npm test | Tampilkan EmptyState spesifik tanggal / filter dan LoadErrorCard saat error |
| M6 | Ditunda | — | — | Memerlukan sinkronisasi endpoint koreksi di flow mobile |
| M7 | Diperbaiki | d4242b7 | npm test | Gunakan token warn (`wrs`/`wr`/`wrd`) untuk banner status pending |
| M8 | Tidak terbukti | — | npm test | OfflineBanner sudah direstyle pada fase sebelumnya |
| M9 | Diperbaiki | d4242b7 | HomeScreen.test.tsx | Singkatan hari di WeekStrip dipotong menjadi 3 karakter (Sen/Sel/Rab) |
| M10 | Diperbaiki | d4242b7 | HomeScreen.test.tsx | Tile slip menampilkan nama singkat bulan sebelumnya |
| M11 | Diperbaiki | d4242b7 | AttendanceSuccessScreenAndHomeProof.test.tsx | Skor wajah berformat desimal (mis. 0,82), label sentence-case |
| M12 | Diperbaiki | d4242b7 | npm test | Layar selesai pendaftaran wajah menampilkan thumbnail dari captures |
| M13 | Ditunda | — | — | Keputusan pemilik: flow klarifikasi tanpa attendance_id |
| M14 | Diperbaiki | d4242b7 | npm test | Salinan teks klarifikasi disesuaikan ke sentence-case mockup |
| M15 | Diperbaiki | d4242b7 | HomeScreen.test.tsx | PendingRequestsCard menampilkan pengajuan cuti dan lembur dengan rapi |
| M16 | Diperbaiki | d4242b7 | LoginScreen.test.tsx | Hero login compact menampilkan baris nama produk dan logo horizontal |
| M17 | Ditunda | — | — | Urutan pengumuman vs ringkasan menunggu arahan pemilik |
| m1 | Diperbaiki | d4242b7 | npm test | Ganti hex statis `#F4F0E8` dan rgba dengan token `overlay`/`fixed` |
| m2 | Diperbaiki | d4242b7 | HomeScreen.test.tsx | Gunakan konstanta `OVERTIME_MONTHLY_LIMIT_HOURS` dan hapus fallback statis |
| m3 | Diperbaiki | d4242b7 | PayslipDetailScreen.test.tsx | Ganti emoji 💳 dengan ikon lucide `<CreditCard />` |
| m4 | Diperbaiki | d4242b7 | npm test | Pisahkan penanganan izin lokasi ditolak dan layanan lokasi nonaktif |
| m5 | Diperbaiki | d4242b7 | npm test | Format tanggal filter di history terlokalisasi |
| m6 | Diperbaiki | d4242b7 | npm test | Label tombol dinas luar area dipersingkat agar tidak terpotong di layar 360px |
| m7 | Diperbaiki | d4242b7 | LoginScreen.test.tsx | Checkbox login menggunakan icon `<Check />` bukan glif teks |
| m8 | Diperbaiki | d4242b7 | npm test | StatusPill tone violet default menggunakan ikon `Globe` |
| m9 | Diperbaiki | d4242b7 | LeaveFormScreen.test.tsx | Judul form cuti dinamis dari tipe yang dipilih |
| m10 | Diperbaiki | d4242b7 | OvertimeScreen.test.tsx | Input waktu lembur menggunakan `keyboardType="numbers-and-punctuation"` |
| m11 | Diperbaiki | d4242b7 | npm test | Penentuan bulan pada kartu lembur memakai pemotongan tanggal lokal |
| m12 | Ditunda | — | — | Banner izin penting dipertahankan sesuai konfirmasi |
| m13 | Ditunda | — | — | Dialog cancel/success reimburse menunggu konsistensi sheet |
| m14 | Diperbaiki | d4242b7 | npm test | Hapus nama legacy "Sapa" di app.json, push notification, update service, dan motivasi |
| m15 | Diperbaiki | d4242b7 | npm test | Pemetaan warna dan ikon notifikasi reimburse, koreksi, dokumen |
| m16 | Ditunda | — | — | Koreksi absen mobile (FB-00) |
| B-09 | Tidak terbukti | — | ProfileScreen.test.tsx | Data employee sudah tersinkronisasi via refresh context |
| B-10 | Diperbaiki | d4242b7 | npm test | Tangani unhandled rejection di RejectSheet.submit |
| M-10 | Diperbaiki | d4242b7 | ProfileScreen.test.tsx | Urutan kartu hero profil: Ubah foto -> Role -> Nama -> NIK |
| M-11 | Diperbaiki | d4242b7 | ProfileScreen.test.tsx | Tombol keluar akun menggunakan warna danger pada teks dan garis |
| M-12 | Diperbaiki | d4242b7 | ApprovalDetailScreen.test.tsx | DecisionBar membungkus tombol persetujuan panjang menjadi 2 baris |
| M-13 | Diperbaiki | d4242b7 | npm test | Tampilkan thumbnail struk reimbursement dari URI foto |
| m-01 | Tidak terbukti | — | TeamTodayScreen.test.tsx | TeamTodayScreen sudah memakai useFocusEffect |
| m-02 | Diperbaiki | d4242b7 | npm test | Chip alasan penolakan terlokalisasi dengan `tx` |
| m-03 | Diperbaiki | d4242b7 | ApprovalDetailScreen.test.tsx | Ikon peringatan pada kartu keputusan approval |
| m-04 | Diperbaiki | d4242b7 | npm test | Target sentuh tombol ManagementCard minHeight 44px |
| m-05 | Tidak terbukti | — | ApprovalsScreen.test.tsx | Pending total dihitung dari sisa item aktif |
| m-06 | Diperbaiki | d4242b7 | npm test | Salinan teks WebOnlyAccessScreen disesuaikan |
| m-07 | Tidak terbukti | — | ProfileScreen.test.tsx | Loading states sudah terpasang |
| m-08 | Tidak terbukti | — | ProfileScreen.test.tsx | Warning logout sheet sudah di atas |
| m-09 | Diperbaiki | d4242b7 | npm test | Validasi format email regex dan salinan error stabil pada reset sandi |
| m-10 | Diperbaiki | d4242b7 | npm test | Label versi di footer profil dan login memakai `tx` |

#### Daftar uji untuk pemilik di HP:
1. Layar Login: Cek tampilan keyboard terbuka (hero kompak menunjukkan logo + nama HRMS). Masukkan input salah, pastikan alert menampilkan pesan ramah tanpa bocoran pesan teknis.
2. Layar Absen: Verifikasi tampilan LivenessDock menampilkan lokasi dan estimasi jarak meter. Uji layar VerifyingView menampilkan progress dan tombol X nonaktif.
3. Layar Riwayat: Periksa susunan kartu ringkasan di atas kalender bulanan, pastikan filter hari cuti menampilkan bulatan/tanda 'C' dengan warna info.
4. Profil: Buka halaman profil, pastikan tombol "Keluar dari Akun" memiliki teks dan garis merah danger.
5. Inbox Approver: Uji penolakan lembur/cuti dengan memilih chip alasan (cek bahasa ID dan EN).

P3-2: BELUM SELESAI 2026-11-25 04:27 — commit 5d26dfd — belum diuji visual web di browser: agen berjalan di headless environment tanpa display/browser native runtime, pengujian visual 1280px dan 375px (terang & gelap) memerlukan verifikasi langsung oleh pemilik

### Laporan Fase P3-2 — Web: Deviasi visual dan minor shell, login, akun, admin (sisa temuan)
Repo/branch: web @ fix/audit-2026-11, commit: 5d26dfd
Gate: hijau (pint ok, phpstan passed 0 errors, tests passed 6/6 assertions 22, npm run build ok)

| ID | Status | Commit | Test | Catatan |
|---|---|---|---|---|
| ADM-6 | Diperbaiki | 5d26dfd | AuditP32DeviationsTest | Komponen gaji di-gate `@can('viewAny', \App\Models\Payroll::class)` sehingga terbuka untuk company_admin |
| F7-8 | Diperbaiki | 5d26dfd | npm run build | Media query `<=860px` topbar padding `10px 16px!important` & `.crumb` truncate |
| F7-9 | Diperbaiki | 5d26dfd | AuditP32DeviationsTest | Teks spec W-UM-03, link kembali di atas, status B dengan ikon surat, 3 langkah panduan, countdown 60 detik |
| F7-10 | Diperbaiki | 5d26dfd | AuditP32DeviationsTest | Judul W-UM-04 "Tautan sudah kedaluwarsa", tombol `.btn lg block`, tombol "Kembali ke login", `is-invalid` pada konfirmasi password |
| F7-11 | Diperbaiki | 5d26dfd | AuditP32DeviationsTest | Judul "Masukkan kode verifikasi", auto-submit 6 digit, divider ATAU, clear input on error, animasi `.otp.bad` |
| F7-12 | Diperbaiki | 5d26dfd | AuditP32DeviationsTest | 2FA setup dipecah 2 kartu (QR kiri, verifikasi kanan), Batal di header, `is-invalid` input kode |
| F7-13 | Diperbaiki | 5d26dfd | AuditP32DeviationsTest | Baris ringkasan (status 2FA chip `shieldCheck` & browser/waktu), kartu kode pemulihan dipindah ke bawah 2FA |
| F7-14 | Diperbaiki | 5d26dfd | npm run build | Angka kode 403/404 neutral (`var(--mut)`), hanya 500/503 yang berwarna danger (`var(--dg)`) dengan kelas `.err` |
| F7-15 | Diperbaiki | 5d26dfd | AuditP32DeviationsTest | Menambahkan tombol pencarian `<button data-cmd>` untuk pengguna login pada halaman 404 |
| F7-16 | Diperbaiki | 5d26dfd | AuditP32DeviationsTest | Tautan "Lupa kata sandi?" dipindah ke baris label password, hapus duplikasi pesan error per field |
| F8h-6 | Diperbaiki | 5d26dfd | AuditP32DeviationsTest | Header akun memiliki chip status 2FA dan label browser login terakhir; kartu password menampilkan "Diubah {tanggal}" |
| F8h-7 | Diperbaiki | 5d26dfd | AuditP32DeviationsTest | Sembunyikan pencarian Ctrl+K untuk role employee; ikon keamanan diganti `shieldCheck` dan state active via hash `#keamanan` |
| F7-17 | Diperbaiki | 5d26dfd | AuditP32DeviationsTest | Tombol keluar pada portal 403 menggunakan warna merah bahaya (`btn no`) dan catatan hubungi HRD |
| F7-18 | Diperbaiki | 5d26dfd | AuditP32DeviationsTest | Tombol dan input tersembunyi 2FA konsisten menggunakan `$user->hasTwoFactorEnabled()` |
| F7-19 | Diperbaiki | 5d26dfd | AuditP32DeviationsTest | String terjemahan JS disuntikkan secara aman menggunakan `@json(__(...))` |
| F7-20 | Diperbaiki | 5d26dfd | AuditP32DeviationsTest | Chip tenant memakai logo bila ada, fallback string netral 'Perusahaan', teks role diterjemahkan, avatar memakai `avatar_url` |
| F7-21 | Diperbaiki | 5d26dfd | AuditP32DeviationsTest | Hapus `aria-hidden="true"` pada panel `.art`; sembunyikan pill Google Play jika URL tidak dikonfigurasi |
| F7-22 | Diperbaiki | 5d26dfd | npm run build | Renamed stepper class `.stp` ke `.stepper`; batasi cakupan selector `.welcome .hint, .dl+.hint` |
| F7-23 | Diperbaiki | 5d26dfd | AuditP32DeviationsTest | Teks salam diubah dari "Selamat datang kembali" menjadi sapaan dinamis waktu ("Selamat pagi/siang/sore/malam"); tag "Baca saja · diubah oleh HRD" pada data kepegawaian |
| ADM-12/13 | Diperbaiki | 5d26dfd | AuditP32DeviationsTest | Lingkaran persentase SVG circular ring pada kartu checklist kesehatan konfigurasi; perbaikan rute `users.index` untuk 2FA dan ikon/detail tiap item |
| ADM-16 | Diperbaiki | 5d26dfd | AuditP32DeviationsTest | Ikon lokasi kantor menggunakan `pin`; ditambahkan filter pencarian client-side `.setsearch` pada daftar pengaturan |
| ADM-18 | Diperbaiki | 5d26dfd | AuditP32DeviationsTest | Hapus fallback hardcoded PTI dan referensi Sapa pada tiruan GPS; link Ubah Profil di-gate akses company_admin/super_admin |
| ADM-21/22/23 | Diperbaiki | 5d26dfd | AuditP32DeviationsTest | Hapus kartu statistik dan catatan SLA ganda; status alur persetujuan dinamis aktif/tidak aktif dan nama perusahaan dinamis |
| ADM-26/27 | Diperbaiki | 5d26dfd | AuditP32DeviationsTest | Tombol kembali `:back="route('settings.index')"` pada leave-policy & schedule; pill status menggunakan dot indicator |
| ADM-28 | Tidak terbukti | — | — | Label status pengguna sudah terlokalisasi di `lang/id/users.php` ('status' => 'Status') pada commit sebelumnya (9f66c39) |
| ADM-29 | Diperbaiki | 5d26dfd | AuditP32DeviationsTest | Empty state pengguna menggunakan `<x-ui.empty>` lengkap dengan tombol "Hapus filter" |
| ADM-30 | Diperbaiki | 5d26dfd | npm run build | Ditambahkan `flex-wrap: wrap; gap: 2px` pada kontrol segmen `.seg` agar tidak overflow saat banyak tab |
| ADM-31 | Diperbaiki | 5d26dfd | AuditP32DeviationsTest | Pill peran Super Admin diseragamkan ke ungu violet (`pill vi`) pada daftar dan detail pengguna |
| ADM-32 | Diperbaiki | 5d26dfd | AuditP32DeviationsTest | Menghapus kata terlarang "tingkat" dari deskripsi peran CEO di seeder dan tampilan pembuatan pengguna |
| ADM-33/34/35 | Diperbaiki | 5d26dfd | AuditP32DeviationsTest | Tombol Batal diposisikan sebelum Simpan; form edit pengguna menggunakan kartu radio pilihan peran `.ropts` seragam dengan create |

#### Daftar uji untuk pemilik di Web:
1. Shell & Topbar: Buka tampilan mobile (viewport 375px), pastikan padding topbar 16px rapi, remah roti (.crumb) terpotong elipsis bila panjang, dan tenant chip menampilkan logo atau fallback netral.
2. Login & Reset Sandi: Buka `/login`, pastikan link "Lupa kata sandi?" di samping label password. Buka `/forgot-password`, kirim email, cek status surat besar, 3 langkah, dan hitungan mundur 60 detik.
3. 2FA Flow: Buka `/settings/account`, pastikan chip status 2FA dan label login terakhir tampil di header; klik aktifkan 2FA, verifikasi tampilan 2 kartu (QR kiri, verifikasi kanan) dengan tombol Batal di header.
4. Pengaturan & Admin Dashboard: Buka `/dashboard` sebagai admin, periksa ring checklist berbentuk lingkaran SVG; buka `/settings`, coba filter pencarian instan pengaturan; cek kartu "Komponen gaji" dapat diakses oleh company_admin.
5. Manajemen Pengguna: Buka `/users`, pastikan pill Super Admin berwarna ungu (`pill vi`), cari pengguna dengan filter yang tidak cocok dan cek tombol "Hapus filter". Buka form edit pengguna dan pastikan tombol Batal berada di kiri tombol Simpan.
P3-3: SEDANG 2026-11-25 05:15

P3-3: KODE SELESAI - UJI MANUAL TERTUNDA 2026-11-25 05:30 — commit 7f7ebc3 — belum diuji visual web di browser: pengujian visual 1280px dan 375px (terang & gelap) memerlukan verifikasi langsung oleh pemilik

TITIK CEK — perlu review pemilik sebelum fase berikutnya

### Laporan Fase P3-3 — Web: Deviasi visual dan minor modul SDM, waktu, keuangan, perusahaan, super admin, Taiwan (sisa temuan)
Repo/branch: web @ fix/audit-2026-11, commit: 7f7ebc3
Gate: hijau (pint ok, phpstan passed 0 errors, tests passed 5/5 assertions 17, npm run build ok)

| ID | Status | Commit | Test | Catatan |
|---|---|---|---|---|
| A30 | Tidak terbukti | — | — | Kolom tabel karyawan sudah digabung (Departemen · Jabatan) dan tanpa min-widths kaku pada th (kecuali kolom aksi 90px) |
| A33 | Diperbaiki | 7f7ebc3 | AuditP33DeviationsTest | Ikon keterlambatan diubah menjadi alert/clock, dan status skor wajah menampilkan tone dg + alert bila di bawah ambang batas threshold |
| A34 | Diperbaiki | 7f7ebc3 | npm run build | Hex mentah #18181b dan #fff di attendances/show diganti token var(--inv) dan var(--on-inv) |
| A35 | Tidak terbukti | — | — | Kelas tile sm no tidak ada di template; tautan tinjau absensi di dashboard sudah mengarah ke attendances.index?review=1 |
| A36 | Tidak terbukti | — | — | Elemen select departemen pada kalender cuti sudah menggunakan kelas standar inp sm |
| A37 | Diperbaiki | 7f7ebc3 | AuditP33DeviationsTest | Query master shiftOptions dan managerOptions dialirkan dari EmployeeController@create dan edit, menghapus inline DB queries dari Blade |
| A38 | Diperbaiki | 7f7ebc3 | AuditP33DeviationsTest | Otorisasi aksi data wajah pada show.blade.php diseragamkan memakai Gate::allows('manage', EmployeeFace::class) |
| m01 | Diperbaiki | 7f7ebc3 | AuditP33DeviationsTest | Semua hardcode nama aplikasi \"Sapa\" di views (pengumuman, reimburse, print, jadwal, approvals, notifikasi, bantuan, audit) dinetralkan menjadi \"aplikasi mobile\" |
| m02 | Diperbaiki | 7f7ebc3 | npm run build | Kelas tak terdefinisi mb16 dan alert-txt di payrolls/index dan period diganti margin inline dan span standar |
| m03 | Diperbaiki | 7f7ebc3 | AuditP33DeviationsTest | Status tanpa ikon (pill mentah) pada daftar reimburse, detail reimburse, detail payroll, dan evaluasi payroll diganti komponen x-ui.status dengan ikon |
| m04 | Diperbaiki | 7f7ebc3 | npm run build | Background hardcode rgba(225,29,72,.02) pada kartu tahap 4 reimburse diganti token tema var(--prs) |
| m05 | Diperbaiki | 7f7ebc3 | AuditP33DeviationsTest | Label \"Pinned\" pada pengumuman dilokalisasi menjadi \"Disematkan\" |
| m06 | Diperbaiki | 7f7ebc3 | AuditP33DeviationsTest | Tautan \"Atur alur persetujuan\" pada evaluasi payroll di-gate agar tidak tampil untuk akun read-only Taiwan |
| m07 | Diperbaiki | 7f7ebc3 | AuditP33DeviationsTest | Header tabel laporan turnover menampilkan badge \"Disamarkan\" bila data karyawan disamarkan ($masked) |
| m08 | Diperbaiki | 7f7ebc3 | npm run build | Diff audit log menampilkan label field terformat rapi (headline) dengan subteks kunci mentah serta tag \"Lama\" dan \"Baru\" |
| m09 | Diperbaiki | 7f7ebc3 | AuditP33DeviationsTest | Menghapus blok banner terkunci yang mati pada payrolls/correction karena controller sudah melempar 403 untuk status paid |
| m10 | Tidak terbukti | — | — | Data jam lembur tidak tersimpan pada tabel agregat payrolls; perhitungan lembur dinamis saat kalkulasi slip |
| m11 | Diperbaiki | 7f7ebc3 | AuditP33DeviationsTest | Empty state daftar reimbursement menggunakan komponen x-ui.empty seragam |
| m12 | Diperbaiki | 7f7ebc3 | AuditP33DeviationsTest | Tag html lang pada print preview reimburse memakai dinamis lang sesuai parameter URL (?lang=en/id) dan ditambahkan tombol pilihan bahasa ID/EN |
| m13 | Diperbaiki | 7f7ebc3 | AuditP33DeviationsTest | Status verifikasi wajah tidak cocok di laporan kehadiran diubah menjadi tone dg + ikon x |
| m14 | Diperbaiki | 7f7ebc3 | npm run build | Kartu laporan di reports/index menerapkan tone dinamis (.tile sm {{tone}}) pada ikon tile |
| F28 | Diperbaiki | 7f7ebc3 | AuditP33DeviationsTest | Form permintaan perubahan HRD pada halaman 403 mengambil target_type dan target_id otomatis dari konteks route |
| F29 | Diperbaiki | 7f7ebc3 | AuditP33DeviationsTest | Tombol unduh detail harian dan Excel pada rekap absensi disembunyikan untuk akun Taiwan dan diblokir 403 di controller |
| F30 | Diperbaiki | 7f7ebc3 | AuditP33DeviationsTest | Input amount_twd terisi otomatis dari nilai kurs konversi IDR ke TWD dan panel form dibatasi hanya untuk akun Taiwan |
| F31 | Tidak terbukti | — | — | Label integrasi di settings/integrations sudah dinetralkan (Firebase Cloud Messaging & Mobile, Token API Mobile) pada fase sebelumnya |
| F32 | Tidak terbukti | — | — | Label paket langganan sudah menggunakan \"Lifetime Free (Internal)\" tanpa branding tenant |
| F33 | Tidak terbukti | — | — | Pilihan nada warna role di roles/index sudah menggunakan vi, in, mt, ok, wr yang valid pada clean-ui |
| F34 | Tidak terbukti | — | — | Batas maksimum kuota max_employees sudah diseragamkan ke 100000 di create, edit, dan CompanyController |
| F35 | Diperbaiki | 7f7ebc3 | AuditP33DeviationsTest | Toolbar tenant companies/index dilengkapi filter pill status dengan hitungan (Semua, Aktif, Uji coba, Ditangguhkan) |
| F36 | Diperbaiki | 7f7ebc3 | AuditP33DeviationsTest | UserController eager-load relasi company dan mengalirkan tenantNames dari controller |
| F38 | Diperbaiki | 7f7ebc3 | npm run build | Drawer/modal JavaScript pada app.js memprioritaskan fokus pada elemen dengan atribut [autofocus] (tombol Batal) |

#### Daftar uji untuk pemilik di Web:
1. Modul SDM & Waktu: Buka halaman detail karyawan tab kehadiran, periksa status kehadiran terlambat menampilkan ikon alert/clock dan verifikasi skor wajah rendah menampilkan warna merah dg.
2. Form Karyawan: Buka tambah dan ubah karyawan, pastikan pilihan shift default dan atasan langsung termuat cepat tanpa query inline dari Blade.
3. Cetak Form Reimburse: Buka `/reimbursements/{id}/print?lang=en` dan `?lang=id`, periksa toggle bahasa di toolbar dan atribut html lang.
4. Rekap Absensi Taiwan: Buka rekap absensi sebagai akun Taiwan, pastikan tombol Unduh Excel dan Detail Harian tidak tampil, dan akses langsung ke URL ekspor menghasilkan 403.
5. Permintaan HRD 403: Buka halaman payroll/absensi yang menghasilkan 403 sebagai akun Taiwan, klik \"Minta HRD mengubah\", periksa target_type dan target_id terisi sesuai rute yang diakses.
6. Kelola Tenant: Buka `/companies` sebagai super admin, periksa filter pill status dengan hitungan (Semua, Aktif, Uji coba, Ditangguhkan).


P3-4: SEDANG 2026-11-25 05:31
P3-5: SEDANG 2026-11-25 05:31

P3-4: KODE SELESAI - UJI MANUAL TERTUNDA 2026-11-25 05:40 — commit dec5e3e — belum diuji: verifikasi visual di perangkat fisik POCO X7 / Android native ditunda ke pemilik sesuai kesepakatan batch

### Laporan Fase P3-4 — Mobile: sisa temuan visual (gaji, scan, toast persetujuan, font besar, minor)
Repo/branch: mobile @ fix/audit-2026-11, commit: dec5e3e (merge: fix/audit-2026-11-P3-4)
Gate mobile: hijau (tsc 0 error, eslint 0 issues, vitest 59 files / 335 tests passed, jest 18 suites / 82 tests passed)

| ID | Status | Commit | Test | Catatan |
|---|---|---|---|---|
| VMB-06 | Diperbaiki | dec5e3e | PayrollScreen.test.tsx | `PayrollScreen.tsx`: masked net pay diganti `Rp ••••••` dengan `numberOfLines={1} adjustsFontSizeToFit`; tinggi bar tren dibatasi `70%`, batang tunggal pakai `trendBarSingle` (`maxWidth: 18`), bar bulan berjalan `fixed.onPrimary` |
| VMB-07 | Diperbaiki | dec5e3e | AttendanceScanScreen.test.tsx | `AttendanceScanScreen.tsx`: pill lokasi saat `distance === null` ("Mencari lokasi…") pakai latar netral `overlay.w16` dan ikon `Loader`; `overlay.okPill` hanya saat `distance !== null && !isOutside` |
| VMB-08 | Diperbaiki | dec5e3e | ApprovalsScreen.test.tsx | `ApprovalsScreen.tsx` & `Toast.tsx`: tampilkan `e.message` dari `ApiError` (2 baris di `Toast.tsx`) dan `console.warn` detail `serverCode`/`status` saat gagal setuju setelah 5 detik |
| VMB-09 | Diperbaiki | dec5e3e | p34VisualFixes.test.tsx | `ApprovalCard.tsx`: pecah subjudul kartu menjadi 2 baris (`${kindLabel}\n${subtitle}`, `numberOfLines={2}`); jarak bawah daftar memakai `useStackBottomPadding(24)` |
| VMB-11 | Diperbaiki | dec5e3e | p34VisualFixes.test.tsx | `HistoryCalendarCard.tsx`: tambah sel kosong penutup baris agar grid 7 kolom selalu rata kiri; `AttendanceHistoryScreen.tsx`: beri `backgroundColor: colors.bg` dan `zIndex: 1` pada `ScreenHeader` |
| VMB-13 | Diperbaiki | dec5e3e | p34VisualFixes.test.tsx | `BentoTiles.tsx`: judul tile diberi `numberOfLines={1} adjustsFontSizeToFit minimumFontScale={0.8}` agar "Ke pusat" tetap satu baris dan tinggi tile seragam |
| VMB-14 | Diperbaiki | dec5e3e | — | `FaceEnrollScreen.tsx`: bungkus ikon `User` di dalam `BrandSurface` dengan `position: 'relative', zIndex: 2` agar tampil di atas layer SVG |
| VMB-15 | Diperbaiki | dec5e3e | — | `App.tsx`: `Text.defaultProps.maxFontSizeMultiplier = 1.3`; `AppButton.tsx`, `Segmented.tsx`, `ScreenHeader.tsx` memakai `minHeight`/`adjustsFontSizeToFit`; `PayrollScreen.tsx` `metricLabel` 1 baris |
| VMB-16 | Diperbaiki | dec5e3e | p34VisualFixes.test.tsx | `webOnlyRole` sudah diperbaiki di `7d29cde`; pemotongan teks fitur diperbaiki via `titleLines={2}` pada `ListRow.tsx` dan `WebOnlyAccessScreen.tsx` |
| VMB-17 | Tidak terbukti | — | PayslipDetailScreen.test.tsx | Sudah diperbaiki sebelumnya di `PayslipDetailScreen.tsx`: bank/rekening dari `employee`, ikon `CreditCard`, nama produk `PRODUCT_NAME` |
| VMB-18 | Tidak terbukti | — | — | `RequestTypeSheet.tsx` sudah memakai `BottomSheet` (`paddingBottom: Math.max(18, insets.bottom + 8)`) |
| VMB-20 | Diperbaiki | dec5e3e | — | `ReimburseFormScreen.tsx`: `KeyboardAvoidingView` Android `behavior="height"`; `ReimburseScreen.tsx`: `fadingEdgeLength={24}` dan `paddingRight: 20` pada chip scroll horizontal |
| VMB-21 | Tidak terbukti | — | — | Tidak ada kegagalan kontras baru di dark mode; catatan hanya merujuk VMB-03 & VMB-12 |

#### Daftar uji untuk pemilik di HP:
1. Tab Gaji (VMB-06): cek angka tertutup tampil `Rp ••••••` satu baris dan bagan 6 bulan dengan 1 bulan terisi tidak memenuhi 100% tinggi track.
2. Scan Absen (VMB-07): saat GPS mencari (`Mencari lokasi…`), pastikan pill lokasi netral + spinner, lalu berubah hijau/amber setelah jarak didapat.
3. Persetujuan & Toast (VMB-08, VMB-09): uji Setuju yang ditolak server untuk memastikan pesan server tampil pada toast merah, dan cek subjudul kartu 2 baris.
4. Font Besar Android (VMB-15): naikkan Font/Display size Android ke Besar/Terbesar, cek Beranda, Ajukan, Daftarkan Wajah, Profil, dan Gaji tidak terpotong.
5. Sheet Ajukan & Form Reimburse (VMB-18, VMB-20): cek safe area bawah sheet, fade tepi chip status, dan keyboard Android saat mengisi form Reimburse.

P3-5: KODE SELESAI - UJI MANUAL TERTUNDA 2026-11-25 05:40 — commit 6fb5a70..14536d6 — belum diuji: pengujian visual browser 1280px & 375px (terang & gelap) ditunda ke pemilik sesuai kesepakatan batch

### Laporan Fase P3-5 — Web: sisa temuan visual (deviasi dari mockup dan minor)
Repo/branch: web @ fix/audit-2026-11, commit: 6fb5a70..14536d6 (merge: 90457df)
Gate web: hijau setelah edit akhir (`pint --test` ok, `phpstan` 0 errors, `AuditP35DeviationsTest` 9/9 passed / 31 assertions, `HolidayManagementTest` 16/16 passed / 78 assertions, `npm run build` ok). Catatan suite penuh sebelum update `HolidayManagementTest`: 1481 passed, 19 failed, 1 error (kegagalan bawaan pada `TranslationCheckerScriptTest`, `ApprovalItemContextTest`, `ButtonVariantTest`, `EmployeeIndexQueryBudgetTest`, `TableOverflowGuardTest`, `ToastNotificationArchitectureTest`, `P15WebI18nAndLabelsTest`, dll.; `check-translations.php` 318 string bawaan, 5 kunci baru P3-5 sudah ada di `lang/en.json`).

| ID | Status | Commit | Test | Catatan |
|---|---|---|---|---|
| VWU-06 | Tidak terbukti | — | — | `sidebar.blade.php` sudah memakai `@elseif (! $isEmployee)` sehingga footer Akun Saya tidak tampil untuk karyawan |
| VWU-07 | Diperbaiki | 6fb5a70 | — | `errors/404.blade.php` & `403.blade.php`: ikon gembok diganti `#i-user`, kode referensi memakai `color:var(--mut)` |
| VWU-08 | Ditunda | — | — | Perubahan massal ratusan string `lang/id/*.php` ke sentence case berisiko memutus assertion test i18n yang ada; butuh keputusan/koordinasi terpisah |
| VWU-09 | Diperbaiki | 6fb5a70, 14536d6 | HolidayManagementTest, AuditP35DeviationsTest | `settings/_nav.blade.php` diganti tautan kembali `← Pengaturan` saat `$active !== 'index'`; ekspektasi `HolidayManagementTest` diperbarui |
| VWU-10 | Ditunda | — | — | Restrukturisasi penuh grup `NAV` sidebar admin di `components/sidebar.blade.php` berdampak luas pada navigasi & `RbacAuthorizationTest` |
| VWU-11 | Diperbaiki | 6fb5a70 | — | `clean-ui.css`: `.side .ni span` diberi `text-overflow:ellipsis;white-space:nowrap;overflow:hidden` + `title` pada `sidebar.blade.php` |
| VWU-12 | Diperbaiki | 6fb5a70 | AuditP35DeviationsTest | `layouts/app.blade.php`: tombol `Undang pengguna` di topbar hanya tampil di halaman `users.*` dengan gaya `btn sm ghost` |
| VWU-13 | Diperbaiki | 6fb5a70 | — | `clean-ui.css`: `.card:has(> .fsec){padding:0}` menghilangkan padding ganda kartu form |
| VWU-14 | Diperbaiki | d9218e2 | — | `dashboard/_admin.blade.php`: KPI diberi `tone="t2"/"t3"/"t4"/"t1"` dan kartu 2FA diberi progress bar `.prog` |
| VWU-15 | Diperbaiki | 6fb5a70 | AuditP35DeviationsTest | `settings/schedule.blade.php`: hapus teks teknis `config/attendance.php` & `Bawaan aktif/nonaktif` |
| VWU-16 | Diperbaiki | 6fb5a70 | — | `users/show.blade.php`: tambah kolom `Pelaku` dan tampilkan `$log->entityLabel()` |
| VWU-17 | Diperbaiki | 6fb5a70 | AuditP35DeviationsTest | `SettingController.php`: redirect `showTwoFactorSetup` tanpa secret memakai `->with('warning', ...)` agar tidak memicu modal validasi |
| VWU-18 | Diperbaiki | 6fb5a70 | AuditP35DeviationsTest | `auth/login.blade.php`: `#capsHint` selalu `hidden` secara default dan hanya muncul saat `CapsLock` aktif |
| VWS-03 | Ditunda | — | — | Penyesuaian menyeluruh copy, chip filter, dan modal simpan filter di `employees/index.blade.php` butuh penyelarasan dengan `P15WebI18nAndLabelsTest` |
| VWS-05 | Diperbaiki | d9218e2 | AuditP35DeviationsTest | `dashboard.blade.php`: kartu Payroll & subtitle cut-off di-gate `@can('viewAny', \App\Models\Payroll::class)` |
| VWS-06 | Tidak terbukti | — | — | `dashboard.blade.php` sudah memakai `.kpi.t2/.t3/.t4/.t1` dan `trend` berwarna sesuai token |
| VWS-07 | Diperbaiki | d9218e2 | — | `dashboard/_ceo.blade.php`: KPI diberi `tone="t2"/"t4"/"t3"/"t1"`; filter periode sudah ada |
| VWS-08 | Ditunda | — | — | Restrukturisasi tab & kartu data pribadi tersamar di `employees/show.blade.php` melebihi cakupan surgical patch |
| VWS-09 | Ditunda | — | — | Mengubah wizard 4 langkah `employees/create.blade.php` ke form 1 halaman + draf tersimpan butuh desain ulang penuh |
| VWS-10 | Tidak terbukti | — | — | `departments/index.blade.php` sudah memuat kolom Kepala, Lokasi, bar hadir hari ini, dan kolom aksi |
| VWS-11 | Ditunda | — | — | Penambahan kartu KPI L1-L5 & PIN toggle gaji di `positions/index.blade.php` butuh endpoint/backend tambahan |
| VWS-12 | Diperbaiki | d9218e2 | — | `approvals/index.blade.php`: toolbar chip dibungkus `overflow-x:auto;flex-wrap:nowrap` |
| VWS-13 | Ditunda | — | — | Penyelarasan empty state & warna angka KPI di `face-enrollments/index.blade.php` & `employees/resigned.blade.php` butuh cek copy mockup per halaman |
| VWS-17 | Ditunda | — | — | Penggantian kontrol native `<select>`/`date`/`time` di modul absensi/cuti/lembur butuh komponen UI datepicker baru |
| VWS-18 | Tidak terbukti | — | — | `leave_requests/quotas.blade.php` sudah memakai `<x-ui.kpi>` dengan `<small>` untuk `:suffix` |
| VWS-19 | Tidak terbukti | — | — | `attendances/show.blade.php` sudah memakai `background: var(--inv)` |
| VWS-20 | Diperbaiki | d9218e2 | — | `attendances/index.blade.php`: tombol `Ekspor CSV` diubah menjadi `btn ghost` |
| VWS-22 | Ditunda | — | — | Mengubah `payrolls/create.blade.php` menjadi form buat periode W-KEU-02 mengubah kontrak controller & tumpang tindih dengan `/payrolls/period` |
| VWS-23 | Ditunda | — | — | Stepper 4 tahap & ringkasan departemen di `payrolls/period.blade.php` butuh perubahan payload `PayrollController@period` |
| VWS-26 | Ditunda | — | — | Bagan warna ungu & kolom rata-rata lembur di `payrolls/department-summary.blade.php` butuh data tambahan dari controller |
| VWS-27 | Diperbaiki | d9218e2 | — | `payrolls/slip.blade.php`: judul `.ku-st` dinetralkan ke `var(--ink)` |
| VWS-30 | Ditunda | — | — | `reimbursements/print_requisition.blade.php` tidak ditemukan; cetak requisition memakai `reimbursements/print.blade.php` |
| VWS-32 | Diperbaiki | 6fb5a70 | — | `layouts/app.blade.php`: tambah simbol SVG `#i-calendar` dan `#i-user-x` ke sprite |
| VWS-35 | Diperbaiki | 6fb5a70 | AuditP35DeviationsTest | `layouts/app.blade.php`: selector command palette diperbaiki dari `.cmd-item/.cmd-group` ke `.it, .cmd-item` dan `.grp, .cmd-group` |
| VWS-36 | Tidak terbukti | — | — | `audit-logs/show.blade.php` sudah menampilkan tabel `Perbandingan Perubahan Data` & `$auditLog->entityLabel()` |
| VWS-37 | Diperbaiki | 6fb5a70 | AuditP35DeviationsTest | `settings/index.blade.php`: baris versi framework, PHP, & environment dibatasi hanya untuk `super_admin` |
| VWS-39 | Ditunda | — | — | Aksi cepat inline & pengelompokan waktu `Kemarin/Minggu ini` di `notifications/_list.blade.php` butuh penyesuaian controller notifikasi |
| VWS-42 | Diperbaiki | 6fb5a70 | — | `clean-ui.css`: `accent-color:var(--pr)` global untuk checkbox/radio; wizard 5 langkah `companies/create` ditunda |
| VWS-44 | Diperbaiki | d9218e2 | — | `roles/index.blade.php`: grid kartu diubah ke `repeat(auto-fit,minmax(240px,1fr))` agar responsif di 375px; matriks izin penuh ditunda |
| VWS-45 | Diperbaiki | 6fb5a70 | AuditP35DeviationsTest | `layouts/app.blade.php`: tombol `Tambah tenant` di topbar SA disembunyikan di `dashboard`/`companies.*` dan memakai `btn sm ghost` |
| VWS-46 | Ditunda | — | — | Layout 2 kolom penuh kartu Email & rotasi kunci di `settings/integrations.blade.php` butuh fitur backend rotasi kunci |
| VWS-47 | Ditunda | — | — | Bahasa default akun baru & kartu risiko bertingkat di `dashboard/_taiwan.blade.php` butuh keputusan produk/konfigurasi seeder |
| VWS-48 | Diperbaiki | d9218e2 | — | `reimbursements/index.blade.php`: hapus string hard-code `PTI` menjadi `perusahaan` |
| VWS-49 | Diperbaiki | d9218e2 | AuditP35DeviationsTest | `employees/index.blade.php` & `employees/show.blade.php`: sembunyikan email karyawan untuk `taiwan_account` |
| VWS-50 | Diperbaiki | d9218e2 | AuditP35DeviationsTest | `payrolls/index.blade.php`: sembunyikan tombol `Komponen gaji` dan `Per departemen` untuk `isReadOnlyViewer()` |
| VWS-51 | Diperbaiki | d9218e2 | — | `payrolls/slip.blade.php`: netralisasi warna judul slip; varian khusus laporan/slip Taiwan ditunda |
| VWS-52 | Diperbaiki | 6fb5a70 | — | `layouts/app.blade.php`: tambah simbol SVG `#i-calendar`, `#i-user-x`, `#i-briefcase`, `#i-link` ke sprite |

#### Daftar uji untuk pemilik di Web:
1. Command Palette (`Ctrl+K` & klik sidebar Cari): pastikan dialog terbuka, hasil `/search` muncul, dan navigasi panah/Enter bekerja di mode Terang & Gelap.
2. Sidebar & Topbar: cek label `Reimburse & Pengajuan Taiwan` terpotong rapi dengan ellipsis, serta tombol topbar tidak bertumpuk di beranda/pengaturan (`company_admin` & `super_admin`).
3. Mobile 375px: cek `roles/index` kartu tidak meluber horizontal dan `approvals/index` chip filter bisa di-scroll mendatar.
4. Role Gating: login sebagai `rd_leader` (kartu Payroll tidak muncul di beranda) dan `taiwan_account` (email karyawan & tombol HR di payroll tersembunyi).
5. Login & 2FA: cek gagal login tidak menampilkan hint Caps Lock kecuali Caps Lock aktif, dan akses langsung `/settings/account/two-factor/setup` tanpa sesi tidak memunculkan modal error validasi.


VAL-HP-1: KODE SELESAI - UJI MANUAL TERTUNDA 2026-11-25 07:12 — commit mobile:c7d1ee9, b4a0d2e, ea918a1 (+ belum di-commit: mobile approvalPrefs, web LeaveContextService) — belum diuji di HP: hasil visual perbaikan perlu dicek pemilik

### Laporan Validasi HP — 17 screenshot mobile (POCO X7, 25 Nov 2026 06.36–06.42) terhadap klaim P0-7, P0-8, P0-10, P1-1, P1-2, P1-3, P2-1, P3-1, P3-4
Repo/branch: mobile @ main (Gate: tsc 0 error, eslint 0 issues, vitest 59 files / 337 tests, jest 18 suites / 82 tests); web @ fix/audit-2026-11 (pint ok, phpstan 0 errors, check-translations 0 missing, tes cuti hijau kecuali ApprovalItemContextTest bawaan)

Klaim yang terkonfirmasi di screenshot: P0-10 VMB-10 (padding bawah Profil), P0-7 (lokasi di dock, header VerifyingView, X nonaktif), P3-4 VMB-07 (pill "Mencari lokasi…" netral), P1-2 B6/B9 (detik, akurasi GPS, skor 0,68 desimal, tile Alpa hilang), P1-1 B10/B11 (slip tanpa baris bank, footer "HRMS"), P1-3 B8 / P2-1 (kuota lembur 40 dari 40 jam), P3-1 M3/M9/M10/M-10/m6/m7/B16, P0-2 B-01 (alamat profil), P0-8 B-08 (badge Ajukan menyegar).

| ID | Status | Commit | Test | Catatan |
|---|---|---|---|---|
| V-01 | Diperbaiki | b4a0d2e | tsc/eslint/vitest/jest | Bento Beranda tidak rata: `BentoGrid` tidak lagi `alignItems: 'flex-start'`, tile kiri `flexGrow: 1` (menyentuh VMB-12) |
| V-02 | Diperbaiki | b4a0d2e | tsc/eslint/vitest/jest | Kotak persegi di belakang foto cutout (hero, profil, sukses absen): fade datar `brand600` diganti mask SVG; deteksi gagal muat lewat `Image.prefetch` (menyentuh VMB-05) |
| V-03 | Diperbaiki | c7d1ee9 | tsc/eslint/vitest/jest | Tepi hitam hero slip gaji: hapus `borderWidth` tanpa `borderColor` di `PayslipDetailScreen.tsx` (menyentuh M10) |
| V-04 | Diperbaiki | c7d1ee9 | tsc/eslint/vitest/jest | Garis hitam di sheet "Mau mengajukan apa?": baris terakhir `RequestTypeSheet.tsx` diberi `borderBottomColor` transparan (menyentuh VMB-18) |
| V-05 | Diperbaiki | c7d1ee9 | tsc/eslint/vitest/jest | Kalender Riwayat: hari cuti disetujui selalu berkode "C" sehingga sinkron dengan hitungan Cuti (menyentuh B14/B15) |
| V-06 | Diperbaiki | c7d1ee9 | tsc/eslint/vitest/jest | Tile slip Beranda memakai bulan slip terbaru dari data payroll, bukan "bulan lalu" tetap |
| V-07 | Diperbaiki | c7d1ee9 | ProfileScreen.test.tsx | Profil tidak lagi memakai `id` sebagai NIK (`employee_code ?? id`); badge NIK kosong bila `employee_code` belum diisi. Fixture tes diberi `employee_code` |
| V-08 | Diperbaiki | ea918a1 | tsc/eslint/vitest/jest | Format jarak seragam lewat `formatDistance` (<1 km "850 m", selebihnya "3,3 km") di scan, sukses, verifikasi, hero, luar area |
| V-09 | Diperbaiki | ea918a1 | tsc/eslint/vitest/jest | Profil: footer versi duplikat dihapus; garis "Keluar dari Akun" memakai `colors.dg` (menyentuh M-11) |
| V-10 | Diperbaiki | ea918a1 | tsc/eslint/vitest/jest | `ManagementCard`: tombol "Buka" hanya tampil bila ada persetujuan menunggu |
| V-11 | Tidak terbukti | — | — | Celah compact bar ke bento dan subjudul "Periode…" Riwayat terpotong: konten ter-scroll terpotong di tepi header solid, perilaku normal (menyentuh VMB-04, VMB-11) |
| V-12 | Diperbaiki | belum di-commit | approvalPrefs.test.ts | Toggle Notifikasi Persetujuan langsung mati lagi: backend mengirim `delivery`/`daily_reminder`/`hide_content`, mobile membaca `approval_*`. Ditambah `normalizeApprovalPrefs` di `services/approvalPrefs.ts` dan dipakai di `api.ts` (menyentuh P2-3). Backend tidak diubah (tes `ApprovalNotificationPreferenceTest` mengunci bentuk respons) |
| V-13 | Diperbaiki | belum di-commit | LeaveContextServiceTest (2 tes baru) | Cuti sakit tumpang tindih (10–11 Nov dan 10 Nov): `LeaveContextService::assertSubmittable` (dipakai web dan API) menolak pengajuan yang beririsan dengan cuti sendiri berstatus pending/approved; rejected boleh, dibatalkan sudah dihapus. Terjemahan EN ditambah di `lang/en.json`. Data lama di akun pemilik tidak ikut terhapus |
| V-14 | Ditunda | — | — | Kartu "Status Tim Hari Ini": sejak 663ba2d hanya tampil untuk GM dan hanya hitungan (dulu semua role dengan jenis cuti, dinas luar, izin terlambat). Menunggu keputusan pemilik: role mana, dan apakah dikembalikan |
| V-15 | Ditunda | — | — | Absen luar area menunggu "review Management" untuk akun Management sendiri (review diri sendiri): menunggu keputusan alur dari pemilik |

#### Daftar uji untuk pemilik di HP:
1. Beranda: bento tiga tile (Sisa cuti kiri setinggi dua tile kanan), foto cutout di hero Beranda, hero Profil, dan layar sukses absen tanpa kotak persegi. Bila foto tidak muncul sama sekali, SVG Image gagal memuat uri jarak jauh dan V-02 perlu pendekatan lain.
2. Slip gaji: hero tanpa tepi hitam. Sheet Ajukan: tanpa garis hitam di bawah baris terakhir.
3. Riwayat: hari cuti 10 dan 11 Nov berkode C, hitungan Cuti sama dengan jumlah tanda C.
4. Profil: tidak ada versi ganda, "Keluar dari Akun" bergaris merah, badge NIK hilang bila employee_code kosong, dan toggle Pengingat Pagi 07.00 serta Sembunyikan Isi tetap aktif setelah diketuk (V-12).
5. Jarak: layar luar area, scan, verifikasi, dan sukses menampilkan format yang sama ("3,3 km").
6. Beranda approver: tombol "Buka" tidak muncul saat 0 persetujuan menunggu.
7. Ajukan cuti di tanggal yang sudah punya cuti pending/disetujui: harus ditolak dengan pesan "Anda sudah punya pengajuan cuti di tanggal tersebut.". Batalkan atau hapus salah satu dari dua cuti sakit 10 Nov di akun pemilik.
