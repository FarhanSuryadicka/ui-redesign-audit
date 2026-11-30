<!-- Catatan progres plan pembagian peran. Agen menambah baris "<FASE>: SEDANG|SELESAI|KODE SELESAI - UJI MANUAL TERTUNDA|BELUM SELESAI <tanggal jam> — ..." lalu laporannya. Baris hanya ditambah di akhir file. Belum ada fase dikerjakan. -->
PERAN-1: SEDANG 2026-11-30 10:27

PERAN-1: KODE SELESAI - UJI MANUAL TERTUNDA 2026-11-30 11:00 — commit 4a8615c..9986261

### Ringkasan Gate & Lingkungan
- `git log`: `4a8615c..9986261` (6 commit di `main`, belum di-push sesuai aturan).
- `./vendor/bin/pint --test`: lulus (`passed`).
- `./vendor/bin/phpstan analyse --memory-limit=2G --no-progress`: 1 error pra-ada di `app/Http/Controllers/Api/ApprovalApiController.php:177` (`Access to an undefined property App\Models\Reimbursement::$total.`), 0 error baru.
- `php scripts/check-translations.php lang/en.json app resources/views`: `Kalimat diterjemahkan: 6895, tanpa terjemahan: 0`.
- `npm run build`: lulus (`built in 2.77s`).
- `php artisan test --compact`: `tests: 1581, passed: 1580, skipped: 1` (1 skip bawaan ekstensi `zip` di Windows).
- Alasan status `UJI MANUAL TERTUNDA`: `.env` dan SQLite lokal belum dikonfigurasi di mesin ini (`NO_ENV`), sehingga pemeriksaan visual browser langsung belum dijalankan.

### Tabel Tugas
| Tugas | status | commit | test | catatan |
|---|---|---|---|---|
| 1. Izin baru (`manage_face_enrollments`, `manage_organization`), default peran, `RoleSeeder`, migrasi data `2026_11_30_110000` + `down()` | Selesai | `4a8615c`, `f21f183` | `RoleMatrixTest`, `RbacAuthorizationTest`, `RoleSplitAccessTest` | Migrasi juga membersihkan `'company_admin'` dari `approval_settings.approver_roles` (`leave`, `overtime`, `attendance_correction`) |
| 2. Policy, middleware, request, service, dan route pembagian peran | Selesai | `58c35c1`, `f21f183` | `RoleSplitAccessTest`, `AuthorizationPolicyTest`, `RouteAuthorizationMatrixTest`, `PayrollPeriodLockTest` | `teams.*` tetap khusus `rd_leader`; `ApprovalAuthorizationService` juga menolak `company_admin` pada koreksi absen; `lang/en.json` dilengkapi |
| 3. Blokir eskalasi peran (`account_role`) dari form & backend karyawan | Selesai | `ac341c6` | `RoleSplitAccessTest`, `CompanyAdminEmployeeManagementTest` | Hanya aktor berizin `manage_users` yang dapat memilih peran non-`employee`; form dan server menjaga peran lama untuk aktor tanpa `manage_users` |
| 4. Sapu pengecekan `'company_admin'` / `isCompanyAdmin()` & guard blok sensitif/gaji | Selesai | `e5338bf` | `RoleSplitAccessTest`, `AuditP32DeviationsTest`, `P27TimeManagementModuleTest`, `P28FinanceModuleTest` | Seluruh temuan diklasifikasikan di tabel sapu di bawah; `sidebar.blade.php` & `dashboard` disisakan untuk `PERAN-2` |
| 5. Test baru `RoleSplitAccessTest` dan pembaruan test lama sesuai aturan baru | Selesai | `9986261` | 1580 passed, 1 skipped | 22 test baru di `RoleSplitAccessTest` + pembaruan test lama terdampak (daftar di bawah) |

### Catatan Fakta Kode yang Berbeda / Temuan
- `database/migrations/2026_11_22_100200` dan `StandardLeaveSettings.php` menyimpan `'company_admin'` pada tabel `approval_settings.approver_roles`; jika hanya `APPROVER_ROLES` diubah, baris DB lama tetap mengizinkan `company_admin` memutus koreksi absen (yang izinnya `view_attendance`). Diperbaiki di `ApprovalAuthorizationService.php:202`, `StandardLeaveSettings.php`, `SettingController.php`, dan migrasi `2026_11_30_110000`.
- `EmployeeDeletionTest` sebelumnya lulus palsu untuk `manager_hrd` karena `setUp()` tidak mengisi `company_id` pada `$managerHrd` (`null`); diperbaiki agar `company_id` konsisten dengan tenant default dan menguji aturan baru (`manager_hrd` boleh hapus, `company_admin` 403).

### Tabel Sapu Tugas 4 (`'company_admin'` / `isCompanyAdmin()`)
| `file:baris` | kategori | tindakan |
|---|---|---|
| `app/Http/Controllers/Api/ApprovalApiController.php:247` | Persetujuan | Hapus `'company_admin'` dari `$canScopeCompany` (ganti `['super_admin', 'manager_hrd']`) |
| `app/Http/Controllers/Api/AuthController.php:23` | Kontrol sistem (web-only role) | Biarkan (`WEB_ONLY_ROLES`) |
| `app/Http/Controllers/CompanyController.php:112` | Kontrol sistem (tenant setup) | Biarkan (membuat akun Admin Perusahaan perdana) |
| `app/Http/Controllers/DashboardController.php:591` | Kontrol sistem / Beranda PERAN-2 | Biarkan sementara (metrik beranda Admin dirapikan di PERAN-2) |
| `app/Http/Controllers/DashboardController.php:619` | Data HR / statistik operasional | Hapus `'company_admin'` (hanya `manager_hrd`, `super_admin`) |
| `app/Http/Controllers/DashboardController.php:666` | Data gaji / ringkasan biaya | Hapus `'company_admin'` (hanya `manager_hrd`, `super_admin`, `ceo`) |
| `app/Http/Controllers/HolidayController.php:366` | Kontrol sistem (hari libur perusahaan) | Biarkan |
| `app/Http/Controllers/PayrollController.php:202` | Data gaji | Hapus `'company_admin'` (hanya `super_admin`, `manager_hrd`) |
| `app/Http/Controllers/SearchController.php:137,146` | Karyawan / laporan cepat | Ganti dengan cek izin (`manage_employees`, `view_reports`/`manage_payroll`) |
| `app/Http/Controllers/SearchController.php:155` | Pendaftaran wajah | Ganti ke izin `manage_face_enrollments` |
| `app/Http/Controllers/SearchController.php:254,290,317,380` | Kontrol sistem (pengumuman, pengguna, audit, libur) | Biarkan (`announcements`, `users`, `audit-logs`, `holidays`) |
| `app/Http/Controllers/SearchController.php:473` | Direktori karyawan (`canViewEmployees`) | Hapus `'company_admin'` dari pencabangan akses karyawan penuh |
| `app/Http/Controllers/SettingController.php:297,309,581,744` | Kontrol sistem (profil/jadwal/cuti/kantor) | Biarkan |
| `app/Http/Controllers/SettingController.php:661,674,686` | Persetujuan (`approver_roles`) | Hapus `'company_admin'` dari opsi pemutus cuti/lembur/koreksi |
| `app/Http/Middleware/EnsureMobileAccountAllowed.php:11` | Kontrol sistem (web-only role) | Biarkan |
| `app/Http/Requests/Admin/*.php` (`BulkInvitation`, `DisableTwoFactor`, `StoreInvitation`, `StoreOfficeLocation`, `UpdateCompanyProfile`, `UpdateFaceSettings`, `UpdateOfficeLocation`, `UpdateReminderSettings`) | Kontrol sistem (pengguna, 2FA, profil, kantor) | Biarkan |
| `app/Http/Requests/Employee/StoreEmployeeRequest.php:103`, `UpdateEmployeeRequest.php:151` | Hak akses akun (`manage_users`) | Dibatasi ke `['employee']` bila aktor tidak punya `manage_users` |
| `app/Models/ApprovalSetting.php:99`, `Role.php:48`, `User.php:145-147` | Metadata / helper model | Biarkan |
| `app/Policies/AnnouncementPolicy.php:15` | Kontrol sistem (pengumuman) | Biarkan |
| `app/Policies/AttendanceCorrectionPolicy.php:47` | Koreksi absen | Hapus `'company_admin'` (hanya `employee` pribadi, `super_admin`, `manager_hrd`) |
| `app/Policies/DepartmentPolicy.php:15` | Struktur organisasi (`manage_organization`) | Ganti syarat izin ke `manage_organization`; peran tetap izinkan `company_admin` |
| `app/Policies/EmployeePolicy.php:52,65` | Lihat direktori/profil non-sensitif (wajah/kehadiran) | Biarkan read-only non-sensitif; edit/hapus/reveal sensitif ditolak |
| `app/Policies/EmployeeSchedulePolicy.php:15,30` | Jadwal kerja karyawan | Hapus `'company_admin'` (diganti `super_admin`, `manager_hrd`, `taiwan_account` read-only) |
| `app/Policies/UserPolicy.php:56` | Kontrol sistem (pengguna) | Biarkan |
| `app/Services/ApprovalAuthorizationService.php:202` | Koreksi absen | Tambah tolak eksplisit `$user->isCompanyAdmin()` |
| `app/Services/DashboardRolePayloadService.php:164` | Beranda (PERAN-2) | Biarkan untuk dirapikan di PERAN-2 |
| `app/Services/DeviceSessionService.php:80` | Kontrol sistem (sesi perangkat) | Biarkan |
| `app/Services/Employees/EmployeeAccountProvisioner.php:28,51,73,75,149` | Kontrol sistem (`manage_users`) | Guarded agar non-`manage_users` tetap `employee` / tidak mengubah peran |
| `app/Services/Platform/TenantLifecycleService.php:109` | Kontrol sistem (tenant baru) | Biarkan |
| `app/Services/UserAdminService.php:67` | Kontrol sistem (web-only role) | Biarkan |
| `app/Support/StandardLeaveSettings.php:77,90,118` | Persetujuan (`approver_roles`) | Hapus `'company_admin'` dari default `leave`, `overtime`, `attendance_correction` |
| `routes/web.php` (`departments`, `positions`, `employees.destroy`, `face-enrollments`, `attendances.recap.lock/unlock`, `attendances.evaluation.*`, `attendances.warnings.*`, `attendances.corrections.create/store`, `payrolls.*`, `exchange-rates.*`, `overtimes.*`, `leave-requests.*`, `reports.*`, `schedules.*`, `approvals.*`, `reimbursements.*`) | Pemisahan HR / Payroll / Approval vs Organisasi & Wajah | Hapus `company_admin` dari rute HR/gaji/laporan/koreksi/peringatan/reopen; pakai `manage_organization` (organisasi), `manage_face_enrollments` (wajah), `manage_payroll` (gaji/kurs) |
| `resources/views/approvals/index.blade.php:29` | Inbox persetujuan | Hapus `'company_admin'` dari kondisi akses/filter |
| `resources/views/attendances/corrections/index.blade.php:15` | Koreksi absen | Hapus `'company_admin'` dari tombol pengajuan |
| `resources/views/attendances/evaluation.blade.php:221` | Evaluasi & SP keterlambatan | Hapus `'company_admin'` |
| `resources/views/attendances/recap.blade.php:25,31,63,248` | Kunci/buka rekap kehadiran | Hapus `'company_admin'` |
| `resources/views/audit-logs/index.blade.php:8` | Audit log (ekspor) | Hapus `'manager_hrd'`/`company_admin` HR leak; pakai izin `view_audit_logs` |
| `resources/views/components/sidebar.blade.php:6,74`, `dashboard.blade.php:9` | Navigasi & beranda (PERAN-2) | Biarkan sesuai lingkup PERAN-1 (diubah di PERAN-2) |
| `resources/views/emails/new_employee_welcome.blade.php:190` | Template email sambutan | Biarkan (metadata peran) |
| `resources/views/employees/create.blade.php:375,890`, `edit.blade.php:369,415` | Form karyawan (`account_role`) | Disembunyikan bila actor tanpa `manage_users` |
| `resources/views/employees/show.blade.php:140,403,683,997` | Blok sensitif, gaji, aksi karyawan | Guard berbasis izin `manage_payroll` / `manage_employees` & `manage` |
| `resources/views/layouts/app.blade.php:322`, `roles/index.blade.php:9`, `settings/*.blade.php`, `shared_files/index.blade.php:7` | Kontrol sistem (pengguna, peran, pengaturan, dokumen/pengumuman) | Biarkan |

### Daftar Test yang Diubah (`Sebelum → Sesudah`)
1. `RoleSplitAccessTest` (**baru**): 22 test verifikasi 403/200/422 & migrasi `up()`/`down()`.
2. `AdminManagementTest::test_company_admin_can_manage_users_in_own_company_but_cannot_access_roles`: `company_admin` dulu 200 di `/employees/create`, `/leave-requests`, `/overtimes`, `/payrolls`, `/reports` → sekarang ditegaskan 403; tetap 200 di `/dashboard`, `/employees`, `/attendances`.
3. `ApprovalFlowSettingsTest::test_updating_approval_flow_persists_rules_audits_and_updates_authorization`: dulu mengasumsikan `company_admin` awalnya boleh approve cuti dan mencabutnya → sekarang menegaskan `company_admin` selalu ditolak, sementara `manager_hrd` boleh sampai dicabut aturan.
4. `AttendanceCorrectionTest::test_cross_tenant_isolation_on_corrections` & `test_taiwan_account_and_regular_employee_forbidden_actions`: aktor tenant B dipindah ke `manager_hrd`; `company_admin` ditegaskan 403 saat ajukan/approve koreksi.
5. `AttendanceWarningTest::test_cross_tenant_isolation_on_warnings` & `test_taiwan_account_forbidden`: aktor tenant B dipindah ke `manager_hrd`; `company_admin` ditegaskan 403 di PDF SP & terbitkan SP.
6. `AuditP32DeviationsTest::test_company_admin_sees_komponen_gaji_unlocked_on_settings_index` → `test_management_sees_komponen_gaji_unlocked_while_company_admin_is_blocked`: `manager_hrd` melihat tautan kartu `payrolls.components`, `company_admin` terkunci dan 403 pada rute.
7. `CompanyAdminEmployeeManagementTest` (`manage_employees`, `cannot_delete_employee_with_activity`, `cross_tenant`, `forbidden_roles`, `cannot_delete_themselves`, `account_role_super_admin_is_rejected_on_store`): operasi HR & hapus dipindah ke `manager_hrd`; `company_admin` ditambahkan ke daftar 403 dan ditolak eskalasi perannya.
8. `CompanyPolicySettingsTest::test_company_admin_updates_own_approval_flow_and_only_own_tenant_is_affected`: tetap uji `company_admin` mengelola aturan approval, tetapi mengecek `canApproveLeave` pada `manager_hrd` (dan `company_admin` tetap false).
9. `EmployeeBulkActionExtendedTest` (`setUp` & `test_forbidden_roles_cannot_perform_bulk_actions`): aktor bulk action dipindah ke `manager_hrd`; `company_admin` ditegaskan 403.
10. `EmployeeDeletionTest` (`test_manager_hrd_sees_delete_button_while_company_admin_and_taiwan_account_do_not`, `test_manager_hrd_can_delete_employee_while_company_admin_gets_403`, `test_taiwan_account_cannot_delete_employee_via_direct_endpoint`): `setUp` diberi `company_id` konsisten; `manager_hrd` sekarang boleh lihat tombol & hapus karyawan di tenant-nya, `company_admin` 403.
11. `EmployeeExitProcessTest`: 6 skenario exit process dipindah dari `adminA` ke `hrdA`; `adminA` ditambahkan ke `test_unauthorized_roles_receive_403`.
12. `EmployeeFormExtrasTest`: aktor form/draft/import dipindah ke `manager_hrd`; `company_admin` ditegaskan 403 pada draft.
13. `EmployeeSensitiveRevealTest`: reveal NIK & cross-tenant dipindah ke `$this->hrdA`; `$this->adminA` ditambahkan ke `test_unauthorized_roles_receive_403`.
14. `ExchangeRateTest::test_company_admin_cannot_set_platform_default` → `test_management_cannot_set_platform_default_and_company_admin_gets_403`: uji `manager_hrd` terisolasi ke tenant sendiri dan `company_admin` 403 di kurs.
15. `LayoutIconCssFixTest::test_overtime_index_renders_valid_status_tone`: aktor lembur dipindah ke `manager_hrd`.
16. `LeaveRequestContextEndpointTest`: aktor lintas tenant dipindah ke `manager_hrd` tenant B; `company_admin` ditegaskan 403 di `/leave-requests/context`.
17. `MultiRoleAccessAndScopingTest`: `test_management_can_access_employee_create_and_import_while_company_admin_gets_403` (`/employees/create` & `/employees/import` 200 untuk `manager_hrd`, 403 untuk `company_admin`).
18. `NavigationAndActionPermissionsTest`: `test_payroll_correction_button_hidden_when_paid_or_period_locked` & `test_payroll_period_show_reopen_button_permission` dipindah ke `manager_hrd`, `company_admin` ditegaskan 403.
19. `P1FakeDataAndBrandingFixTest`: 3 test payslip & reimbursement dipindah ke `manager_hrd`.
20. `P27TimeManagementModuleTest` (`a19`, `a22`, `a23`, `a25`, `a26_and_a27`, `a28`): dipindah ke `$hrdUser` + assertion 403 untuk `$adminUser` (`company_admin`).
21. `P28FinanceModuleTest` (`m01`, `m02`, `m13`): dipindah ke `$hrManager` + assertion 403 untuk `$companyAdmin`.
22. `PayrollComponentsTest`: tenant isolation & duplicate code test dipindah ke `manager_hrd`.
23. `PayrollNtdConversionTest::test_non_central_role_cannot_request_ntd_currency`: menegaskan `company_admin` 403 di `payrolls.slip`, sementara role non-central berizin `manage_payroll` tetap dipaksa `'idr'`.
24. `PayrollPeriodLockTest::test_reopen_authorization_and_audit` & `test_cross_tenant_isolation_on_period`: reopen & periode payroll dipindah ke `manager_hrd`, `company_admin` 403.
25. `RbacAuthorizationTest::test_final_role_permission_matrix_and_labels_are_correct`: menambah 2 izin baru ke `super_admin` & `manager_hrd`, plus asserting matrix lengkap `company_admin`.
26. `RouteAuthorizationMatrixTest::test_access_widens_consistently_from_employee_up_to_super_admin`: diperbarui dari kesetaraan `company_admin == manager_hrd` ke pemisahan rute (HR/payroll/laporan khusus `manager_hrd`, pengguna khusus `company_admin`, keduanya subset `super_admin`).
27. `ScheduleWorkflowTest`: 6 aksi tulis jadwal dipindah ke `manager_hrd`; `company_admin` ditegaskan 403 di `schedules.publish`.
28. `ScheduledReportTest`: jadwal laporan & ekspor dipindah ke `manager_hrd` + assertion 403 untuk `company_admin`.
29. `WebMatrixStubAndSettingsFixTest` (`vws_24`, `vws_31`): `payrolls.period.show`, `payrolls.settings.edit`, `exchange-rates.index`, `payrolls.components` dipindah ke `manager_hrd`, `company_admin` ditegaskan 403.

### Daftar Uji Manual untuk Pemilik (setelah setup runtime & sebelum push, lanjutkan ke PERAN-2)
1. Login sebagai **Admin Perusahaan** (`admin@aranustech.co.id` / `companyadmin@demo.local`):
   - Pastikan `/users`, `/settings`, `/departments`, `/positions`, `/face-enrollments`, `/audit-logs`, `/attendances` terbuka (200); menu edit/hapus gaji di `/positions` dan edit/hapus karyawan di `/employees` tersembunyi.
   - Buka URL langsung `/employees/create`, `/payrolls`, `/reports`, `/approvals` → harus menampilkan **403**. (Tautan sidebar baru dibersihkan di PERAN-2.)
2. Login sebagai **Management / GM** (`hrd@demo.local`):
   - Buka `/employees/create` & `/employees/{id}/edit`: pastikan kolom **"Peran Akun & Hak Akses"** tidak muncul (akun baru otomatis `employee`).
   - Pastikan tambah/ubah/hapus karyawan, buka kembali periode payroll (`/payrolls/period/{ym}`), approve cuti/lembur/reimburse/koreksi absen, serta `/face-enrollments` berfungsi normal.
3. Login sebagai **Taiwan Account** (`taiwan@demo.local`) dan **R&D Leader** (`rdleader@demo.local`):
   - Pastikan `/face-enrollments` menghasilkan **403**.
4. Cek tema Terang & Gelap pada `1280px` dan `375px` untuk halaman `/employees/create`, `/employees/{id}`, `/payrolls/period/{ym}` setelah PERAN-2 selesai.


PERAN-2: SEDANG 2026-11-30 11:10

PERAN-2: KODE SELESAI - UJI MANUAL TERTUNDA 2026-11-30 11:22 — commit 85a99de..6aafc94
TITIK CEK — perlu review pemilik

### Ringkasan Gate & Lingkungan
- `git log`: `85a99de..6aafc94` (5 commit di `main`, belum di-push sesuai aturan).
- `./vendor/bin/pint --test`: lulus (`passed`).
- `./vendor/bin/phpstan analyse --memory-limit=2G --no-progress`: 1 error pra-ada di `app/Http/Controllers/Api/ApprovalApiController.php:177` (`Access to an undefined property App\Models\Reimbursement::$total.`), 0 error baru.
- `php scripts/check-translations.php lang/en.json app resources/views`: `Kalimat diterjemahkan: 6838, tanpa terjemahan: 0`.
- `npm run build`: lulus (`built in 1.01s`).
- `php artisan test --compact`: `tests: 1581, passed: 1580, skipped: 1` (1 skip bawaan ekstensi `zip` di Windows).
- Alasan status `UJI MANUAL TERTUNDA`: `.env` dan SQLite lokal belum dikonfigurasi di mesin ini (`NO_ENV`), sehingga pemeriksaan visual browser langsung (Terang/Gelap 1280 px & 375 px) belum dijalankan.

### Tabel Tugas
| Tugas | status | commit | test | catatan |
|---|---|---|---|---|
| 1. Sidebar per peran & izin (`sidebar.blade.php`) | Selesai | `85a99de` | `SidebarSubmenuTest`, `RoleSplitNavigationTest` | Admin hanya Akses/Sistem/Lainnya + Pengaturan; Management (`manager_hrd`) dapat Karyawan lengkap, Struktur organisasi, Dokumen, Pendaftaran wajah (`manage_face_enrollments`), Penggajian + badge `1` bila belum final; CEO/Super Admin/R&D Leader/Taiwan tidak berubah |
| 2. Beranda Admin & Management (`_admin.blade.php`, `dashboard.blade.php`, `DashboardRolePayloadService`) | Selesai | `e276d12` | `AdminDashboardMetricsTest`, `DashboardRolePayloadTest`, `RoleSplitNavigationTest` | Kartu Payroll & tautan `approvals.index` dihapus dari `_admin`, diganti tombol `Undang pengguna`; beranda Management mendapat tombol `Tambah karyawan` & stepper 4 tahap Payroll (`Perlu finalisasi`/`Final`) + tombol `Buka periode` & `Unduh rekap` |
| 3. Pengaturan, Pengguna, & Pendaftaran wajah | Selesai | `fd0014c` | `AuditP32DeviationsTest`, `WebMatrixStubAndSettingsFixTest` | Kartu `Komponen gaji`, `Pengaturan payroll`, dan `Kurs valuta` disembunyikan untuk Admin; catatan peran ditambahkan di `users/index.blade.php` & `face-enrollments/index.blade.php` (`reviewer` sudah tampil di tabel) |
| 4. Hapus Bantuan & rapikan `portal-mobile-only` | Selesai | `c695420` | `NavigationAndActionPermissionsTest`, `P29CompanyModuleEnhancementsTest`, `RoleSplitNavigationTest` | Rute `/help`, `help/index.blade.php`, `HelpPageTest.php`, tautan sidebar/404/`SearchController`, teks bantuan di `auth/*.blade.php` & `portal-mobile-only.blade.php`, serta label teknis `403 · /...` dihapus |
| 5. Test baru & pembaruan test lama + `lang/en.json` | Selesai | `6aafc94` | `RoleSplitNavigationTest` (4 test baru), 1580 passed | Seluruh tautan sidebar untuk `company_admin`, `manager_hrd`, dan `ceo` diverifikasi mengembalikan 200 |

### Catatan Fakta Kode yang Berbeda / Temuan
- `AdminDashboardService::metrics()` dan `ConfigHealthService::assess()` sudah tidak memuat nominal gaji maupun item komponen gaji, sehingga tidak perlu perubahan pada kedua service tersebut.
- `DashboardRolePayloadService::payrollRing()` memanggil `PayrollPeriodLockService::stage()` yang sebelumnya mengembalikan `'current'` (`data`/`evaluation`/`finalized`/`locked`) tanpa kunci `'current_stage'`; ditambahkan pemetaan `'current_stage'`, `'is_final'`, dan `'period_ym'` di `DashboardRolePayloadService::payrollRing()`.

### Daftar Test yang Diubah / Ditambah (`Sebelum → Sesudah`)
1. `tests/Feature/RoleSplitNavigationTest.php` (**baru**, 4 test): verifikasi semua tautan sidebar untuk `company_admin`, `manager_hrd`, `ceo` mengembalikan 200; beranda Admin tanpa `Payroll` & ada `Undang pengguna`; beranda Management menampilkan `Tambah karyawan` + stepper Payroll (`Perlu finalisasi` → `Final` + `Unduh rekap`); `/help` 404 & sidebar tanpa `Bantuan`.
2. `tests/Feature/HelpPageTest.php`: **dihapus** (fitur Bantuan dihapus atas keputusan pemilik).
3. `tests/Feature/P29CompanyModuleEnhancementsTest.php::test_help_index_renders_support_contact_card` → `test_help_route_is_removed_and_returns_not_found`: memeriksa `GET /help` mengembalikan 404.
4. `tests/Feature/NavigationAndActionPermissionsTest.php::test_logged_in_employee_error_pages_link_to_account_instead_of_dashboard`: mengganti `route('help')` yang sudah dihapus dengan `url('/help')` dan `assertDontSee('Pusat Bantuan')`.
5. `tests/Feature/SidebarSubmenuTest.php::test_company_admin_sees_clean_ui_grouped_sidebar_with_submenus_and_real_counts` & `test_company_admin_retains_single_users_link_and_single_expanded_submenu`: diperbarui ke struktur sidebar baru Admin (`Akses`, `Sistem`, `Lainnya`, `data-nx="organisasi"`).
6. `tests/Feature/AuditP35DeviationsTest.php::test_topbar_ctas_are_context_aware_for_company_admin_and_super_admin`: diperbarui agar memeriksa `company_admin` melihat CTA `Undang pengguna` (`users.invitations.index`) dan tidak melihat `employees.create`.
7. `tests/Feature/LocalizationTest.php::test_navigation_renders_in_english_when_locale_is_en` & `test_navigation_renders_in_indonesian_when_locale_is_id`: diperbarui dari `Employees`/`Karyawan` & `Documents & Files`/`Dokumen & Berkas` ke menu Admin baru (`User`/`Pengguna`, `Organization structure`/`Struktur organisasi`).
8. `tests/Feature/RbacAuthorizationTest.php::test_each_role_can_log_in_and_only_sees_its_navigation`: diperbarui untuk `manager_hrd` (`Karyawan` dan `Penggajian`, bukan `Direktori Karyawan`).

### Daftar Uji Manual untuk Pemilik (TITIK CEK — Demo 3 Peran)
1. Login sebagai **Admin Perusahaan** (`admin@aranustech.co.id` / `companyadmin@demo.local`):
   - Menu sidebar hanya **Beranda**, **Akses** (Pengguna, Audit trail), **Sistem** (Pendaftaran wajah, Struktur organisasi, Kehadiran), **Lainnya** (Pengumuman, Dokumen), dan **Pengaturan** di bawah; tidak ada menu Bantuan.
   - Buka setiap menu → tidak ada 403; tidak ada angka gaji di Beranda maupun Pengaturan.
2. Login sebagai **Management / GM** (`hrd@demo.local`):
   - Beranda menampilkan tombol **Tambah karyawan** dan kartu **Payroll `<bulan>`** dengan stepper 4 tahap.
   - Tambah karyawan baru → akun login terbentuk sebagai `employee`; daftarkan/setujui wajah; siapkan payroll → Finalisasi → unduh Rekap dan File bank.
3. Login sebagai **CEO**:
   - Menu dan beranda sama seperti sebelum fase; KPI Biaya gaji mengikuti payroll yang baru difinalisasi.
4. Login kembali sebagai **Admin Perusahaan**:
   - Buka **Pendaftaran wajah**, pastikan aksi Management tadi tercatat dengan nama pelaku.
5. Periksa tampilan Terang & Gelap pada `1280px` dan `375px` untuk Beranda + Sidebar ketiga peran, bandingkan dengan `ui-redesign-audit/prototipe-web.html`.


PERAN-3: SEDANG 2026-11-30 11:23

PERAN-3: KODE SELESAI - UJI MANUAL TERTUNDA 2026-11-30 11:37 — commit eb45092..5a3d4a7

### Ringkasan Gate & Lingkungan
- `git log`: `eb45092..5a3d4a7` (4 commit di `main`, belum di-push sesuai aturan).
- `./vendor/bin/pint --test`: lulus (`passed`).
- `./vendor/bin/phpstan analyse --memory-limit=2G --no-progress`: 1 error pra-ada di `app/Http/Controllers/Api/ApprovalApiController.php:177` (`Access to an undefined property App\Models\Reimbursement::$total.`), 0 error baru.
- `php scripts/check-translations.php lang/en.json app resources/views`: `Kalimat diterjemahkan: 6863, tanpa terjemahan: 0`.
- `npm run build`: lulus (`built in 1.18s`).
- `php artisan test --compact`: `tests: 1587, passed: 1586, skipped: 1` (1 skip bawaan ekstensi `zip` di Windows).
- Alasan status `UJI MANUAL TERTUNDA`: `.env` dan SQLite lokal belum dikonfigurasi di mesin ini (`NO_ENV`), sehingga pemeriksaan visual browser langsung (Terang/Gelap 1280 px & 375 px) belum dijalankan.

### Tabel Tugas
| Tugas | status | commit | test | catatan |
|---|---|---|---|---|
| 1. Totals & ringkasan payroll (IDR + NTD) dan tombol "Per departemen" | Selesai | `eb45092` | `TaiwanPayrollReadOnlyTest` | `PayrollNtdConverter::forTotals()` dipakai di `PayrollController` (`index`, `departmentSummary`) dan `PayrollPeriodShowController::show`; tombol `Per departemen` dibuka untuk Taiwan |
| 2. Rincian per karyawan & slip dengan rekening tersamar | Selesai | `eb45092` | `TaiwanPayrollReadOnlyTest` | `payrolls.show` & `payrolls.slip` menampilkan nominal per karyawan + NTD dan rekening tersamar `••••` |
| 3. Sapu tombol/form aksi payroll dengan izin `manage` | Selesai | `eb45092` | `TaiwanPayrollReadOnlyTest` | `payrolls/evaluation.blade.php` (`finalize`, `Koreksi`, `evaluation.decide`) & `payrolls/history.blade.php` (`history.export`) dibungkus izin; `components.blade.php`, `index.blade.php`, `period-show.blade.php`, `show.blade.php`, `slip.blade.php` sudah terjaga |
| 4. Kehadiran Taiwan hanya rekap bulanan terkunci (`attendances.recap`) + Beranda | Selesai | `2691c98` | `TaiwanAttendanceFinalRecapTest`, `AttendanceManagementTest`, `CodeReviewFixesTest` | Middleware `ForbidReadOnlyViewer` memblokir semua rute kehadiran selain `attendances.recap` (403); `recap` dibatasi ke bulan terkunci tanpa jam/lokasi/foto/catatan/ekspor; sidebar Taiwan ke `attendances.recap`; `TaiwanDashboardService` & `_taiwan.blade.php` pakai bulan terkunci terbaru |
| 5. Test `TaiwanPayrollReadOnlyTest`, `TaiwanAttendanceFinalRecapTest`, `lang/en.json`, dan pembaruan test lama | Selesai | `7bb4fd9`, `5a3d4a7` | 1586 passed, 1 skipped | 6 test baru + pembaruan 2 test lama sesuai aturan baru |

### Daftar Tombol / Form yang Dibungkus Izin (`file:baris`)
- `resources/views/payrolls/index.blade.php:55-64`: `payrolls.components` tetap di dalam `@unless (auth()->user()->isReadOnlyViewer())`; `payrolls.department-summary` dikeluarkan agar tampil untuk Taiwan.
- `resources/views/payrolls/evaluation.blade.php:11-26`: form `payrolls.period.finalize` dan tombol `Finalisasi (... tersisa)` dibungkus `@can('manage', \App\Models\Payroll::class)`.
- `resources/views/payrolls/evaluation.blade.php:210-239`: tombol `Koreksi` dan form `payrolls.evaluation.decide` (`Tandai benar`) dibungkus `@can('manage', \App\Models\Payroll::class)`.
- `resources/views/payrolls/history.blade.php:47-51`: tombol `payrolls.history.export` (`Ekspor riwayat karyawan`) ditambahkan syarat `$canExport && $employeeHistory`.
- `resources/views/attendances/recap.blade.php:37-50`: tautan `Daftar Absensi` (`attendances.index`), `Unduh Detail Harian`, dan `Unduh Excel` disembunyikan untuk `isReadOnlyViewer()`; tombol `Kunci Rekap` & `Buka Kunci` tetap khusus `super_admin` / `manager_hrd`.

### Daftar Test yang Diubah / Ditambah (`Sebelum → Sesudah`)
1. `tests/Feature/TaiwanPayrollReadOnlyTest.php` (**baru**, 3 test): verifikasi Taiwan 200 di `index`, `history`, `department-summary`, `period.show`, `show`, `slip` dengan IDR+NTD dan rekening tersamar `••••`; tanpa `<form>`/tombol mutasi; 403 di semua rute mutasi/ekspor/bank-file/recap.
2. `tests/Feature/TaiwanAttendanceFinalRecapTest.php` (**baru**, 3 test): verifikasi Taiwan 403 di `attendances.index`, `export`, `evaluation`, `matrix`, `recap.export`, `recap.detail-export`, `corrections.index`, `show`, dan POST mutasi; 200 di `attendances.recap` (keadaan kosong bila belum ada bulan terkunci, dan hanya bulan terkunci tanpa jam/lokasi/catatan/ekspor saat ada bulan terkunci).
3. `tests/Feature/AttendanceManagementTest.php::test_taiwan_account_can_view_attendance_read_only_and_cannot_mutate` → `test_taiwan_account_can_only_view_final_recap_and_cannot_access_daily_or_mutate`: dulu memeriksa Taiwan 200 di `attendances.index` dan `attendances.show` → sekarang menegaskan 403 di keduanya dan 200 di `attendances.recap`.
4. `tests/Feature/CodeReviewFixesTest.php::test_read_only_taiwan_account_cannot_decide_attendance`: dulu memeriksa Taiwan 200 di `attendances.show` → sekarang menegaskan 403 di `attendances.show`.

### Daftar Uji Manual untuk Pemilik (setelah setup runtime)
1. Login sebagai **Taiwan Account** (`taiwan@demo.local`):
   - Menu **Payroll**: buka `/payrolls`, klik **Per departemen** (`/payrolls/department-summary`), buka periode (`/payrolls/period/{ym}`), buka detail karyawan (`/payrolls/{id}`), dan buka slip (`/payrolls/{id}/slip`). Pastikan nominal IDR + NTD tampil, nomor rekening tersamar (`••••`), dan tidak ada tombol aksi/ekspor/Finalisasi/Kunci/Tandai dibayar.
   - Menu **Absensi** di sidebar mengarah ke `/attendances/recap`: bila belum ada bulan terkunci, tampil `"Belum ada bulan yang dikunci"`. Setelah Management mengunci 1 bulan, pilihan bulan hanya menampilkan bulan terkunci tersebut dengan catatan `"Hanya bulan yang sudah dikunci Management. <Nama · tanggal>"`, tanpa jam masuk/keluar, lokasi, foto, atau tombol ekspor.
   - Buka URL langsung `/attendances`, `/attendances/evaluation`, `/attendances/matrix`, `/attendances/recap/export` → harus **403**.
   - Beranda Taiwan: KPI **Kehadiran rata-rata** menampilkan persentase dan label bulan terkunci terbaru (bukan `Bulan berjalan`).
2. Periksa tampilan Terang & Gelap pada `1280px` dan `375px` untuk halaman Payroll dan Rekap Kehadiran Taiwan, bandingkan dengan `ui-redesign-audit/prototipe-web.html`.
