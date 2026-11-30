# Fase PERAN-1 — Izin dan akses: Admin perusahaan jadi kontrol sistem, Management pegang HR

> Repo: **web** (`hrms-system-web`) · Ukuran: L · Dasar: keputusan pemilik 30 Nov 2026 (`README.md`)
> Aturan kerja: `PROMPT-MASTER-PERAN.md` (wajib dibaca dulu).

## Tujuan
Setelah fase ini:
- `company_admin` **tidak** bisa: tambah/ubah/hapus/impor karyawan, lihat data sensitif dan nominal gaji, memproses payroll, memutuskan cuti/lembur/reimburse/koreksi absen, membuka laporan.
- `company_admin` **tetap** bisa: akun dan undangan pengguna, pengaturan perusahaan, audit trail, lihat kehadiran, dokumen, pengumuman, **struktur organisasi** (departemen, tim, jabatan tanpa rentang gaji), **pendaftaran wajah**.
- `manager_hrd` bisa semua pekerjaan HR di atas, termasuk **hapus karyawan** dan **buka kembali periode payroll** (dulu khusus Admin).
- Menu/sidebar **belum** diubah di fase ini (PERAN-2). Jangan push sebelum PERAN-2 selesai.

## Fakta kode saat ini (diverifikasi 30 Nov 2026)
- Izin per peran disimpan di DB (`role_permissions`). Default ada di `config/role_defaults.php`, diterapkan oleh `database/seeders/DatabaseSeeder.php:36-42` (sync penuh saat seeding). Daftar izin di `database/seeders/PermissionSeeder.php` (17 izin). Super admin bisa mengubah izin peran lewat `RoleController.php:94` dan `Services/Platform/RoleMatrixService.php:113`, jadi DB produksi bisa sudah berbeda dari config.
- `config/role_defaults.php`: `company_admin` saat ini memiliki `manage_employees`, `manage_payroll`, `manage_leave`, `approve_leave`, `manage_overtime`, `approve_overtime`, `view_reports`, `export_reports`, `manage_reimbursements`, `approve_reimbursements` (dan izin sistem). `manager_hrd` sudah memiliki `manage_employees` dan `manage_payroll`.
- **Management sudah bisa tambah/ubah karyawan**: `EmployeePolicy::manageResponse` (`app/Policies/EmployeePolicy.php:33-46`) mengizinkan super_admin / `manager_hrd` / `company_admin` yang punya `manage_employees`.
- Hapus karyawan hanya Admin: `EmployeePolicy::delete` (`:99-109`, komentar "manager_hrd TIDAK") dan route `routes/web.php:330` (`role:super_admin,company_admin` + `permission:manage_employees`).
- Data sensitif: `EmployeePolicy::revealSensitive` (`:114-`) mengizinkan `manager_hrd` dan `company_admin` dengan `manage_employees`.
- Pendaftaran wajah: `app/Policies/EmployeeFacePolicy.php:15-17` (lihat) dan `:33-34` (kelola) bergantung pada `manage_employees`; route aksi di `routes/web.php:358` memakai `permission:manage_employees`. **Bila `manage_employees` dicabut dari Admin tanpa izin baru, Admin kehilangan akses wajah.**
- Struktur organisasi: `app/Policies/DepartmentPolicy.php:15-16` dan `PositionPolicy.php:20` bergantung pada `manage_employees`; route departemen `routes/web.php:214`, jabatan `routes/web.php:247` (`permission:manage_employees`). Cek juga route tim (`teams.*`).
- Rentang gaji jabatan: `PositionPolicy.php:34` (`manage_payroll`) dan `:50` (`manage_payroll` **atau** `isManagementHRD()` **atau** `isCompanyAdmin()`).
- Buka kembali periode payroll khusus Admin di 4 tempat: `routes/web.php` route `payrolls.period.reopen` (`->middleware('role:super_admin,company_admin')`), `app/Http/Requests/Payroll/ReopenPayrollPeriodRequest.php:13`, `app/Services/Payroll/PayrollPeriodLockService.php:172`, `PayrollPeriodShowController.php:87` (`$canReopen`).
- Persetujuan: `app/Services/ApprovalAuthorizationService.php:26` `APPROVER_ROLES = ['super_admin', 'company_admin', 'manager_hrd']` (komentar `:206`). `ApprovalInboxQuery.php:297` memberi Admin filter "semua".
- Middleware `app/Http/Middleware/EnsureUserCanManageEmployees.php:34` mengizinkan Admin berdasarkan peran.
- Form karyawan punya pilihan "Peran Akun & Hak Akses" (`resources/views/employees/create.blade.php:366-376`, juga `edit.blade.php`), divalidasi `StoreEmployeeRequest.php:102` / `UpdateEmployeeRequest.php:150` (`in:employee,company_admin,management`), diproses `Services/Employees/EmployeeAccountProvisioner.php`. Setelah fase ini Management yang mengisi form, sehingga Management bisa memberi peran Admin perusahaan = **eskalasi hak**.
- Pengecekan `'company_admin'` / `isCompanyAdmin()` yang ditulis langsung ada di ±56 file (`grep -rln -E "'company_admin'|isCompanyAdmin\(\)" app routes resources/views`).

## Tugas

### 1. Izin baru dan default per peran
1. `PermissionSeeder.php`: tambah 2 izin (nama dan deskripsi persis):
   - `manage_face_enrollments` — "Mendaftarkan, menyetujui, menolak, dan mereset wajah karyawan."
   - `manage_organization` — "Mengelola departemen, tim, dan jabatan (tanpa rentang gaji)."
2. `config/role_defaults.php`:
   - `super_admin`: tambah kedua izin baru.
   - `company_admin`: **hapus** `manage_employees`, `manage_leave`, `approve_leave`, `manage_overtime`, `approve_overtime`, `manage_payroll`, `view_reports`, `export_reports`, `manage_reimbursements`, `approve_reimbursements`; **tambah** `manage_face_enrollments`, `manage_organization`. Sisa: `view_dashboard`, `view_attendance`, `view_shared_files`, `manage_shared_files`, `view_audit_logs`, `manage_users`, plus 2 izin baru.
   - `manager_hrd`: tambah `manage_face_enrollments`, `manage_organization`.
3. `RoleSeeder.php` deskripsi:
   - `company_admin`: "Mengontrol sistem perusahaan: akun, pengaturan, audit, struktur organisasi, dan pendaftaran wajah. Tidak mengelola data karyawan dan gaji."
   - `manager_hrd`: "Management / General Manager: mengelola data karyawan, memproses payroll, dan memutuskan pengajuan."
   Catatan: `firstOrCreate` tidak mengubah deskripsi baris yang sudah ada; ubah juga lewat migrasi tugas 1.4.
4. Migrasi data baru `database/migrations/2026_11_30_xxxxxx_split_company_admin_and_management_permissions.php`:
   - `up()`: `firstOrCreate` kedua izin; lalu **tambah/hapus izin per nama** (bukan sync penuh, supaya izin tambahan buatan super admin tetap ada) sesuai daftar di 1.2 untuk `company_admin`, `manager_hrd`, `super_admin`; perbarui deskripsi 2 peran.
   - `down()`: kembalikan persis kondisi sebelumnya (tambahkan lagi izin yang dicabut dari `company_admin`, cabut izin baru dari semua peran, hapus 2 baris izin baru, kembalikan deskripsi lama).
   - Idempoten (aman dijalankan dua kali), lewati peran yang tidak ada. Contoh pola migrasi data: `2026_11_16_181024_map_legacy_management_roles_to_manager_hrd.php`.
   - Panggil `Cache`/reset cache izin bila `User::hasPermission` memakai cache (cek implementasinya).

### 2. Policy dan route
| Lokasi | Ubah menjadi |
|---|---|
| `EmployeePolicy::manageResponse` | Logika tetap berbasis izin `manage_employees`. Pesan penolakan peran: "Data karyawan dikelola Management." (lewat `__()` + `lang/en`). |
| `EmployeePolicy::delete` + `routes/web.php:330` | Super admin, atau `manager_hrd` dengan `manage_employees` dan `company_id` sama. Route: `role:super_admin,manager_hrd`. Perbarui komentar. |
| `EmployeePolicy::revealSensitive` | Hapus cabang `isCompanyAdmin()` (Admin tidak lagi melihat NIK, rekening, BPJS, NPWP). |
| `EmployeeFacePolicy::viewAny` | Super admin **atau** `manage_face_enrollments` saja. Hapus `taiwan_account` dari daftar peran dan hapus jalur `view_attendance`/`manage_employees` (Taiwan dan R&D Leader punya `view_attendance`). **Keputusan pemilik: Taiwan Account tidak punya akses pendaftaran wajah** (daftar, detail, foto pose `face-enrollments.photo`). Pill status wajah di daftar/profil karyawan (`employees/index.blade.php:228`, `show.blade.php:373-383`) boleh tetap, tetapi tautan ke halaman wajah disembunyikan bila tidak `can('viewAny', ...)`. |
| `EmployeeFacePolicy::manage` + `routes/web.php:358` | `manage_face_enrollments` (taiwan tetap ditolak). Route: `role:super_admin,company_admin,manager_hrd` + `permission:manage_face_enrollments`. |
| `DepartmentPolicy`, `PositionPolicy::manage` (`:20`), route departemen/jabatan/tim | `manage_organization` menggantikan `manage_employees`. |
| `PositionPolicy` rentang gaji (`:34`, `:50`) | Hanya `manage_payroll` (+ super admin). Hapus `isCompanyAdmin()`. |
| Buka kembali periode payroll (4 tempat di Fakta) | `super_admin` atau `manager_hrd` (dengan `manage_payroll`). Bukan lagi `company_admin`. |
| `ApprovalAuthorizationService::APPROVER_ROLES` + komentar `:206` | `['super_admin', 'manager_hrd']`. |
| `ApprovalInboxQuery.php:297` | Hapus `isCompanyAdmin()`; Admin tidak lagi membuka inbox persetujuan (cek route `approvals.*` dan izinnya). |
| `EnsureUserCanManageEmployees.php:34` | Hapus `isCompanyAdmin()` dari daftar peran. |
| Kehadiran: `attendances.recap.lock`/`unlock`, `attendances.evaluation.warn`, `attendances.warnings.pdf` (`routes/web.php:376-391`, `role:super_admin,company_admin,manager_hrd`) | `role:super_admin,manager_hrd`. Kunci/buka periode absensi dan surat peringatan adalah pekerjaan HR (Management). Admin tetap bisa **melihat** kehadiran harian. |

### 3. Cegah eskalasi peran dari form karyawan
- Pilihan "Peran Akun & Hak Akses" hanya untuk pengguna dengan `manage_users` (Admin perusahaan, super admin). Management **hanya** bisa membuat akun `employee`; field disembunyikan untuk Management dan nilai default `employee`.
- Validasi di server (`StoreEmployeeRequest`/`UpdateEmployeeRequest`): bila pengguna tidak punya `manage_users`, tolak `account_role` selain `employee` (422) **dan** saat update jangan mengubah peran akun yang sudah ada (pertahankan nilai lama).
- Mengangkat karyawan menjadi Management/Admin dilakukan Admin di halaman Pengguna (`users.*`, sudah ada).

### 4. Sapu pengecekan `company_admin` yang tersisa
Jalankan `grep -rn -E "'company_admin'|isCompanyAdmin\(\)" app routes resources/views`. Untuk **setiap** temuan, klasifikasikan dan catat di laporan (tabel `file:baris | kategori | tindakan`):
- **Kontrol sistem** (pengaturan, pengguna, undangan, 2FA, lokasi kantor, wajah, audit, pengumuman, dokumen, tenant): biarkan.
- **Data karyawan, gaji, laporan, persetujuan, koreksi absen, jadwal karyawan**: hapus `company_admin` dari daftar atau ganti dengan cek izin. Contoh yang pasti masuk: `PayrollController.php:202`, `SearchController.php:254,380`, `AttendanceCorrectionPolicy.php:47`, `EmployeeSchedulePolicy.php:15,30`, `DashboardController.php:619,666`, view `approvals/index`, `attendances/corrections/index`, `employees/show`.
- **Ragu** → jangan ubah; tulis di laporan sebagai "butuh keputusan pemilik".
Khusus `employees/show.blade.php`: pastikan blok gaji/komponen gaji/rekening hanya tampil untuk pengguna dengan `manage_payroll` atau `manage_employees`, bukan berdasar peran.

### 5. Test
- Test baru `tests/Feature/RoleSplitAccessTest.php` (data provider per aksi), minimal:
  - `company_admin` → 403: `employees.create`, `employees.store`, `employees.destroy`, reveal sensitif, `payrolls.index`, `payrolls.period.reopen`, approve cuti, approve lembur, approve reimburse, `reports.index`.
  - `company_admin` → 200/302 berhasil: `users.index`, `settings.index`, `face-enrollments.index`, approve/reject wajah, `departments.create`, `positions.create`, `audit-logs.index`.
  - `manager_hrd` → berhasil: tambah, ubah, **hapus** karyawan; reopen periode payroll; approve/reject wajah; departemen/jabatan.
  - `manager_hrd` membuat karyawan dengan `account_role=company_admin` → 422, akun tetap `employee`.
  - `taiwan_account` dan `rd_leader` → 403: `face-enrollments.index`, `face-enrollments.show`, `face-enrollments.photo`.
  - Migrasi: setelah `up()`, `company_admin` tidak punya `manage_payroll`; izin tambahan buatan super admin di luar daftar tetap ada; `down()` mengembalikan.
- Test lama yang mengkodekan aturan lama → ubah sesuai ATURAN TEST di PROMPT-MASTER. Kandidat: `CompanyAdminEmployeeManagementTest`, `EmployeeDeletionTest`, `PayrollPeriodLockTest`, `FaceEnrollmentTest`, `DepartmentStructureTest`, `AuthorizationPolicyTest`, `MultiRoleAccessAndScopingTest`, `NavigationAndActionPermissionsTest`, `ApprovalInboxTest`, `EmployeeSensitiveRevealTest`, `PositionPolicy`-related tests. Jalankan seluruh suite untuk menemukan sisanya.

## Cek lulus
- [x] 2 izin baru ada di seeder, config, dan migrasi; `down()` teruji. (`PermissionSeeder`, `config/role_defaults.php`, `RoleSeeder`, `2026_11_30_110000_split_company_admin_and_management_permissions.php`; teruji di `RoleSplitAccessTest` dan `RoleMatrixTest`)
- [x] Semua baris tabel tugas 2 diterapkan atau dicatat "tidak cocok: <alasan>". (Semua baris diterapkan; catatan tambahan di `PROGRESS-PERAN.md` mengenai `teams.*` yang khusus `rd_leader` dan pembersihan `approval_settings` di migrasi/guard)
- [x] Management tidak bisa memberi peran Admin/Management lewat form karyawan (UI dan server). (`StoreEmployeeRequest`, `UpdateEmployeeRequest`, `EmployeeAccountProvisioner`, `EmployeeWriter`, `employees/create`, `employees/edit`)
- [x] Tabel sapu tugas 4 lengkap di laporan. (Dicatat lengkap di `PROGRESS-PERAN.md`)
- [x] Test baru lulus; daftar test lama yang diubah tercatat (sebelum → sesudah); gate hijau. (`pint` lulus, `check-translations` 6895/0, `vite build` lulus, `phpstan` hanya 1 error pra-ada `ApprovalApiController.php:177`, PHPUnit 1581 tests / 1580 passed / 1 skipped [Windows zip])
- [x] Tidak ada perubahan di sidebar/beranda (itu PERAN-2) dan tidak ada perubahan mobile. (Terkonfirmasi; `UJI MANUAL TERTUNDA` karena runtime `.env` lokal belum dikonfigurasi pada mesin ini)

## Laporan akhir
Format PROMPT-MASTER-PERAN LANGKAH 5, ditambah tabel sapu tugas 4.
