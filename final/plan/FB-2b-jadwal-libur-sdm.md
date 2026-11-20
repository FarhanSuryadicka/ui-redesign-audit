# FB-2b · Backend: jadwal, libur, dan data SDM

> Gap yang dibangun: **G87, G23, G24, G25, G26, G27, G28, G35, G36** (semua keputusan **BANGUN** menurut `FB-00-triase-gap.md` §5).
> Aturan umum (konvensi kode, gate, git, larangan) ada di `FB-00-triase-gap.md` **§3 — wajib dibaca**; tidak diulang di sini.
> Posisi di urutan: `… F7 → FB-2b → FB-4a → FB-4b → F8a → F8b …` (selesai **sebelum** F8a dan F8b).

---

## 1. Tujuan

Membangun di backend semua yang dibutuhkan layar W-SDM-06…13 (F8a) dan W-WKT-08/09 (F8b) yang dulu ditandai `USULAN`:

| Gap | Hasil |
|---|---|
| **G87** | `company_admin` boleh tambah / ubah / impor / hapus karyawan **di perusahaannya sendiri** (keputusan pemilik 18 Nov) |
| G23 | Form karyawan: kontak darurat, shift default, atasan langsung, draf otomatis, pesan NIK ganda menyebut pemilik; impor: laporan error `.xlsx`, saran per sel, progres |
| G24 | "Tampilkan" data sensitif (NIK, rekening, BPJS, NPWP) dengan konfirmasi ulang + audit log |
| G25 | Proses resign: alasan terstruktur, exit checklist, jadwal nonaktif akun |
| G26 | Posisi: level L1–L5, rentang gaji, penanda lowongan, tampilkan gaji via konfirmasi ulang |
| G27 | Departemen: kepala, lokasi, kelompok, bagan struktur + ekspor PDF |
| G28 | Daftar karyawan: kolom shift, filter tersimpan, aksi massal atur shift / ubah departemen / kirim pengingat wajah |
| G35 | Jadwal: publikasi, salin minggu, deteksi konflik, seret-lepas, keterisian, notifikasi, isi otomatis |
| G36 | Libur: kalender tahun, impor SKB (cuti bersama), dialog dampak, kunci bulan payroll |

**Bukan** tujuan: restyle layar (itu F8a/F8b), setujui massal (ditolak, FB-00 §3.1 butir 5), perubahan `face-service`.

## 2. Prasyarat

1. F0, F1, F7 selesai; **FB-1 selesai** (menyediakan `App\Services\StepUpConfirmationService` dan middleware alias `step_up` — dipakai G24, G26). **Jangan membuat ulang**; bila belum ada, **berhenti** dan lapor (kondisi saat dokumen ini ditulis: file `web/app/Services/StepUpConfirmationService.php` dan `web/app/Http/Middleware/EnsureRecentConfirmation.php` **belum ada** → dibuat FB-1).
2. `git -C web status` bersih, branch `redesign/ui-v2`.
3. Gate hijau sebelum mulai (`FB-00` §3.2 baris Gate).
4. `SHIFT_SCHEDULING_ENABLED=true` di `.env` lokal (hanya untuk menguji G35; **jangan commit `.env`**). Flag dibaca `config/attendance.php`; route `/schedules` mati bila `false`.
5. Urutan kerja dalam fase ini: **G87 → G23 → G28 → G24 → G26 → G27 → G25 → G36 → G35** (G28 memakai kolom `default_shift_id` dari G23; G35 memakai `default_shift_id` dan jadwal libur G36).

## 3. File wajib dibaca

Semua sudah ada (diperiksa):
- `web/app/Policies/EmployeePolicy.php`, `DepartmentPolicy.php`, `PositionPolicy.php`, `EmployeeSchedulePolicy.php`, `EmployeeFacePolicy.php`
- `web/app/Http/Middleware/EnsureUserCanManageEmployees.php`, `EnsureShiftSchedulingEnabled.php`
- `web/app/Http/Controllers/EmployeeController.php` (`create`, `store`, `edit`, `update`, `destroy`, `bulk`), `EmployeeBatchController.php`, `DepartmentController.php`, `PositionController.php`, `ScheduleController.php` (`index`, `storeShift`, `assign`, `swap`), `HolidayController.php`, `FaceEnrollmentController.php` (`remind`)
- `web/app/Services/Employees/EmployeeWriter.php` (`create`/`update`/`delete`, sudah menulis `AuditLog`), `EmployeeAccountProvisioner.php`, `EmployeeBulkActionService.php` (`updateStatus`, `export`), `EmployeeProfileData.php`; `web/app/Services/EmployeeBatchService.php`, `EmployeeLifecycleService.php`
- `web/app/Http/Requests/Employee/StoreEmployeeRequest.php`, `UpdateEmployeeRequest.php`, `BulkEmployeeActionRequest.php` (aturan `action` sekarang: `activate,deactivate,export`)
- Model: `Employee` (pakai `BelongsToCompany`), `Department`, `Position`, `Shift`, `EmployeeSchedule` (**tanpa** `company_id`; tenant lewat `employee`), `Holiday`, `LeaveRequest`, `EmployeeFace`
- `web/routes/web.php` baris 135–220 (departemen/posisi/karyawan), 275–282 (jadwal), 565–571 (libur); `web/routes/console.php`
- Tes: `EmployeeManagementTest`, `EmployeeDeletionTest`, `EmployeeBulkActionTest`, `EmployeeBatchImportTest`, `ScheduleManagementTest`, `HolidayManagementTest`, `PositionManagementTest`, `DepartmentAndAutomaticEmployeeIdTest`, `RouteAuthorizationMatrixTest`, `RbacAuthorizationTest`, `MultiRoleAccessAndScopingTest`, `TenantIsolationTest`, `AuthorizationPolicyTest`
- `F8a-web-sdm.md` (W-SDM-06…13 dan blok G87) dan `F8b-web-waktu.md` (W-WKT-08/09)

## 4. File boleh diubah / dibuat

Hanya di `web\`. **BARU** = belum ada.

**Diubah (MODIFY):** `app/Policies/EmployeePolicy.php`, `app/Http/Middleware/EnsureUserCanManageEmployees.php`, `app/Http/Controllers/EmployeeController.php`, `EmployeeBatchController.php`, `DepartmentController.php`, `PositionController.php`, `ScheduleController.php`, `HolidayController.php`, `app/Services/Employees/EmployeeWriter.php`, `EmployeeBulkActionService.php`, `app/Services/EmployeeBatchService.php`, `app/Http/Requests/Employee/*.php`, `app/Models/Employee.php`, `Department.php`, `Position.php`, `Shift.php`, `EmployeeSchedule.php`, `Holiday.php`, `routes/web.php`, `routes/console.php`, `lang/en.json`, `lang/id/employees.php`, `lang/en/employees.php`, `lang/id/departments.php`, `lang/en/departments.php`, `lang/id/positions.php`, `lang/en/positions.php`, `lang/id/attendances.php`, `lang/en/attendances.php`, `lang/id/audit_logs.php`, `lang/en/audit_logs.php`, `tests/Feature/RouteAuthorizationMatrixTest.php`, `tests/Feature/MultiRoleAccessAndScopingTest.php`; blade **hanya** gating tombol: `resources/views/employees/index.blade.php` (baris 22 dan form hapus ±232), `employees/show.blade.php` (form hapus ±98) — ganti kondisi peran dengan `@can(...)` (restyle penuh = F8a).

**Dibuat (BARU):**
- Migrasi (semua `web/database/migrations/`): `2026_11_21_100001_add_hr_fields_to_employees_table.php`, `2026_11_21_100002_create_employee_exit_tables.php`, `2026_11_21_100003_add_hiring_and_salary_range_to_positions_table.php`, `2026_11_21_100004_add_structure_fields_to_departments_table.php`, `2026_11_21_100005_create_saved_filters_table.php`, `2026_11_21_100006_create_form_drafts_table.php`, `2026_11_21_100007_add_publication_and_staffing_to_schedules.php`, `2026_11_21_100008_scope_holiday_date_unique_per_company.php`
- Model: `app/Models/EmployeeExitProcess.php`, `EmployeeExitChecklistItem.php`, `SavedFilter.php`, `FormDraft.php`
- Service: `app/Services/Employees/EmployeeExitService.php`, `EmployeeNikLookup.php`, `EmployeeImportReport.php`, `EmployeeSensitiveDataService.php`; `app/Services/Schedules/ScheduleService.php`, `ScheduleConflictDetector.php`; `app/Services/Holidays/HolidayImpactService.php`, `HolidayImportService.php`, `PayrollMonthLock.php`
- Controller: `app/Http/Controllers/EmployeeExitController.php`, `EmployeeSensitiveController.php`, `SavedFilterController.php`, `FormDraftController.php`, `DepartmentStructureController.php`, `PositionSalaryController.php`
- FormRequest: `app/Http/Requests/Employee/StartEmployeeExitRequest.php`, `BulkEmployeeActionRequest.php` (MODIFY, lihat G28)
- Command: `app/Console/Commands/ApplyScheduledEmployeeDeactivation.php`
- Konfigurasi: `config/hr.php` (daftar item exit checklist + kode alasan resign)
- Tes (BARU, `web/tests/Feature/`): `CompanyAdminEmployeeManagementTest.php`, `EmployeeFormExtrasTest.php`, `EmployeeSensitiveRevealTest.php`, `EmployeeExitProcessTest.php`, `PositionSalaryRangeTest.php`, `DepartmentStructureTest.php`, `EmployeeBulkActionExtendedTest.php`, `SavedFilterTest.php`, `ScheduleWorkflowTest.php`, `HolidayImpactAndImportTest.php`

## 5. Langkah bernomor

1. **G87** (§6.1). Commit: `feat(employees): allow company_admin to manage employees`.
2. **G23** migrasi 100001 + 100006, `EmployeeNikLookup`, request rules, draf, laporan impor (§6.2).
3. **G28** migrasi 100005, `SavedFilterController`, perluasan `bulk` (§6.7).
4. **G24** `EmployeeSensitiveController` (§6.3).
5. **G26** migrasi 100003, `PositionSalaryController` (§6.4).
6. **G27** migrasi 100004, `DepartmentStructureController` (§6.5).
7. **G25** migrasi 100002, `EmployeeExitService`, command + schedule (§6.6).
8. **G36** migrasi 100008, impor/dampak/kunci (§6.9).
9. **G35** migrasi 100007, `ScheduleService`, endpoint publish/copy/autofill/conflicts (§6.8).
10. Jalankan gate penuh; tulis laporan 00 §9; **berhenti**.

---

## 6. Spesifikasi per gap

### 6.1 G87 — company_admin kelola karyawan

**Status kode saat ini (diperiksa):**
- `EmployeePolicy::manageResponse()` menolak selain `super_admin`/`manager_hrd`; `create`/`update` hanya super_admin/manager_hrd; `delete` hanya `isSuperAdmin()`.
- `EnsureUserCanManageEmployees` (alias `can_manage_employees`) menolak selain super_admin/manager_hrd → melindungi `employees.create/store/bulk/edit/update/import.*`, probation/extend/convert/reset-device.
- Route `employees.destroy` ada di grup `role:super_admin` + `permission:manage_employees` (`web/routes/web.php` ±215).
- `EmployeeController@destroy` mengecek `role->name !== 'super_admin'` dan permission manual.
- Permission `manage_employees` **sudah** diberikan ke `company_admin` oleh `database/seeders/DatabaseSeeder.php` (bagian `$operationalPermissions`) → tidak perlu seeder baru.
- `Employee` memakai `BelongsToCompany` → semua query/route-model-binding sudah di-scope tenant; karyawan perusahaan lain → **404** (bukan 403). `EmployeeWriter::create` mengisi `company_id` dari `$request->user()->company_id`. **Jangan dilonggarkan.**

**Perubahan persis:**

1. `web/app/Policies/EmployeePolicy.php`
```php
private function manageResponse(User $user, string $roleDenialMessage): Response
{
    if (! $user->isSuperAdmin() && ! $user->isManagementHRD() && ! $user->isCompanyAdmin()) {
        return Response::deny($roleDenialMessage);
    }

    if (! $user->isSuperAdmin() && ! $user->hasPermission('manage_employees')) {
        return Response::deny(__('Anda tidak memiliki hak akses untuk mengelola data karyawan.'));
    }

    return Response::allow();
}

public function create(User $user): bool
{
    return $this->manage($user)->allowed();
}

public function update(User $user, Employee $employee): bool
{
    return $this->manage($user)->allowed();
}

/** Super Admin dan Admin Perusahaan (hanya karyawan tenant sendiri — dijamin CompanyScope). manager_hrd TIDAK. */
public function delete(User $user, Employee $employee): bool
{
    if ($user->isSuperAdmin()) {
        return true;
    }

    return $user->isCompanyAdmin()
        && $user->hasPermission('manage_employees')
        && $user->company_id !== null
        && (int) $employee->company_id === (int) $user->company_id;
}
```
Ubah pesan penolakan (`__()`): "Hanya Management / HRD, Admin Perusahaan, atau Super Admin yang berwenang menambah atau mengelola data karyawan." (dan versi "…atau mengimpor …"). Tambahkan terjemahan baru di `lang/en.json`; pesan lama yang tidak dipakai lagi **dibiarkan** (checker hanya menolak kunci yang dipakai tapi hilang — VERIFIKASI: jalankan `php scripts/check-translations.php …` bila gagal karena kunci yatim, hapus yang yatim).

2. `web/app/Http/Middleware/EnsureUserCanManageEmployees.php`: kondisi menjadi `if (! $user->isSuperAdmin() && ! $user->isManagementHRD() && ! $user->isCompanyAdmin())`; perbarui komentar kelas (tulis keputusan pemilik 18 Nov) dan teks pesan sama dengan di atas.

3. `web/routes/web.php`: grup `Route::middleware(['role:super_admin', 'permission:manage_employees'])` yang membungkus `employees.destroy` → `['role:super_admin,company_admin', 'permission:manage_employees']`. (manager_hrd tetap 403: tes lama `test_manager_hrd_cannot_delete_employee_via_direct_endpoint` **tetap benar**.)

4. `EmployeeController@destroy`: ganti blok `if ($user->role?->name !== 'super_admin') abort(403…)` + cek permission manual dengan `Gate::authorize('delete', $employee);` (policy sudah menolak non-berwenang dengan 403). Pertahankan perlindungan integritas ("tidak boleh hapus bila punya absen/payroll/cuti/lembur/dokumen") dan `EmployeeWriter::delete`. Tambahkan pencegahan **hapus diri sendiri**: bila `$employee->id === $user->employee_id` → `abort(403, __('Anda tidak dapat menghapus data karyawan Anda sendiri.'))`.

5. Blade (gating saja): `employees/index.blade.php` baris 22 `isManagementHRD() || isSuperAdmin()` → `@can('manage', \App\Models\Employee::class)`; tombol Hapus (±232) dan `show.blade.php` (±98) → `@can('delete', $employee)`.

6. `EmployeeAccountProvisioner` (opsi `account_role`: `employee`, `company_admin`, `management`): **VERIFIKASI** — apakah `company_admin` boleh memberi akun peran `company_admin`? Default fase ini: **boleh** (sudah boleh via `/users`), tetapi **tidak pernah** `super_admin`. Tulis test yang membuktikan `account_role=super_admin` ditolak validasi.

**Tes (file BARU `tests/Feature/CompanyAdminEmployeeManagementTest.php`)** — pola setup meniru `TenantIsolationTest` (`TenantContext::reset()`, dua perusahaan, `Role::where('name','company_admin')`):
- `company_admin` perusahaan A: `GET employees.create` 200; `POST employees.store` (data valid) → karyawan dibuat dengan `company_id` = A; `GET employees.edit` 200; `PUT employees.update` 302 dan nama berubah; `GET employees.import.index` 200; `POST employees.import.preview` tidak 403; `DELETE employees.destroy` untuk karyawan tanpa riwayat → karyawan hilang + `audit_logs.action = employee_deleted`.
- `DELETE` karyawan yang punya absensi → redirect + flash `error` (tidak terhapus).
- **Lintas tenant:** admin B → `GET /employees/{idA}/edit`, `PUT`, `DELETE` → **404**, data A utuh (`assertNotFound`, sama pola `TenantIsolationTest::test_employee_of_other_company_cannot_be_updated_or_deleted`).
- Role dilarang: `ceo`, `rd_leader`, `taiwan_account`, `employee` → `create/store/import/destroy` **403**; `manager_hrd` → `destroy` **403** (tetap), `create/store` 200.
- `company_admin` tanpa permission `manage_employees` (cabut permission di tes) → 403.
- Hapus diri sendiri → 403.
- `account_role=super_admin` pada store → 302 dengan error validasi/tidak membuat role super_admin.

**Tes lama yang HARUS diperbarui ekspektasinya (sebut di laporan):**
1. `tests/Feature/MultiRoleAccessAndScopingTest.php::test_only_management_can_access_employee_create_and_import` — baris `actingAs($admin)->get('/employees/create')->assertForbidden()` dan `…/import` → `assertOk()`; ganti nama tes menjadi `test_management_and_company_admin_can_access_employee_create_and_import`.
2. `tests/Feature/RouteAuthorizationMatrixTest.php::test_access_widens_consistently_from_employee_up_to_super_admin` — `$exclusiveHrdRoutes` kini **kosong**: `$this->assertSame([], $managementDiff, 'company_admin kini setara management pada rute karyawan.');` dan perbarui komentar. Periksa juga `assertGreaterThan(count($companyAdmin), count($superAdmin))` masih benar (VERIFIKASI saat dijalankan).
3. Cari sisa: `grep -rn "Hanya Management / HRD (GM & Asisten)" tests` (bila ada assert teks lama, perbarui).
Tes `TenantIsolationTest::test_employee_of_other_company_cannot_be_updated_or_deleted` (adminB = company_admin → 404) **tetap hijau** — jangan diubah.

**Dikonsumsi:** F8a (W-SDM-06/09/10), F8e (W-ADM-*). Tombol tampil normal untuk company_admin.

---

### 6.2 G23 — form karyawan, draf, NIK ganda, laporan impor

**Status saat ini:** `StoreEmployeeRequest`/`UpdateEmployeeRequest` punya `nik` nullable string max 30 **tanpa uniqueness**; tidak ada kolom kontak darurat/shift default/atasan langsung; `EmployeeBatchService` mengembalikan ringkasan valid/warning/error; batas ukuran file 5 MB (`EmployeeBatchService` ±485); jumlah baris maksimum = **VERIFIKASI** (`grep -n "max\|1000" app/Services/EmployeeBatchService.php`).

**Migrasi `2026_11_21_100001_add_hr_fields_to_employees_table.php`** (idempotent `Schema::hasColumn`):
| Kolom `employees` | Tipe | Catatan |
|---|---|---|
| `emergency_contact_name` | `string(120)` nullable | |
| `emergency_contact_relation` | `string(40)` nullable | |
| `emergency_contact_phone` | `string(30)` nullable | digit saja (aturan sama `phone`) |
| `default_shift_id` | `foreignId` nullable → `shifts` `nullOnDelete` | index otomatis FK |
| `direct_manager_id` | `foreignId` nullable → `employees` `nullOnDelete` | tidak boleh dirinya sendiri |
Tambahkan semuanya ke `Employee::$fillable`; relasi `defaultShift(): BelongsTo`, `directManager(): BelongsTo`, `directReports(): HasMany`.

**Migrasi `…100006_create_form_drafts_table.php`:** `id`, `company_id` (FK companies cascade, index), `user_id` (FK users cascade), `form_key string(40)` (nilai: `employee_create`), `payload json`, `timestamps`; unique `(user_id, form_key)`. Model `App\Models\FormDraft` pakai `BelongsToCompany`.

**Aturan validasi (tambah ke Store & Update request):**
```php
'emergency_contact_name'     => ['nullable', 'string', 'max:120'],
'emergency_contact_relation' => ['nullable', 'string', 'max:40'],
'emergency_contact_phone'    => ['nullable', 'string', 'max:30', 'regex:/^[0-9+]+$/'],
'default_shift_id'   => ['nullable', 'integer', Rule::exists('shifts', 'id')->where('company_id', TenantContext::companyIdForNewRecords())],
'direct_manager_id'  => ['nullable', 'integer', Rule::exists('employees', 'id')->where('company_id', TenantContext::companyIdForNewRecords()), 'different:id'], // pada Update: Rule::notIn([$employee->id])
```
> **Pitfall:** aturan `exists:` di Laravel **tidak** memakai global scope → wajib `->where('company_id', …)` agar tidak bisa merujuk shift/karyawan tenant lain.

**NIK ganda (pesan berisi pemilik):** `App\Services\Employees\EmployeeNikLookup::findOwner(string $nik, ?int $ignoreEmployeeId): ?Employee` (query `Employee::query()` ter-scope tenant; super_admin → filter `company_id` = `TenantContext::companyIdForNewRecords()`). Di `StoreEmployeeRequest`/`UpdateEmployeeRequest` tambahkan di `withValidator()` (atau rule closure): bila owner ada → error pada `nik`: `__('NIK sudah dipakai :code :name.', ['code'=>…, 'name'=>…])`. **VERIFIKASI** sebelum mengaktifkan: jalankan `SELECT nik, COUNT(*) FROM employees WHERE nik IS NOT NULL GROUP BY company_id, nik HAVING COUNT(*)>1` pada data seed/demo; bila ada duplikat lama, laporkan ke pemilik (jangan menambah unique index DB — hanya validasi).

**Draf otomatis:** `FormDraftController`
- `GET  /employees/draft` → `employees.draft.show` → `{success:true, data:{payload:{...}|null, updated_at}}`
- `PUT  /employees/draft` → `employees.draft.save` (body `{payload: object}` ≤ 20 KB, **abaikan** `account_password`, `account_password_confirmation`, file) → 200
- `DELETE /employees/draft` → `employees.draft.discard`; `EmployeeWriter::create` memanggil hapus draf setelah sukses.
Middleware: grup `can_manage_employees` + `permission:manage_employees` (di dalam grup yang sama dengan `employees.create`, **sebelum** `/employees/{employee}` agar tidak tertangkap wildcard). Draf selalu milik `auth()->id()` (tak ada parameter id → tak bisa lintas pengguna).

**Impor — laporan error, saran per sel, progres (`EmployeeBatchService` + `EmployeeBatchController`):**
- Tiap error baris menjadi struktur `{row:int, column:string, value:string|null, message:string, suggestion:string|null}`. Saran dihitung di `EmployeeImportReport::suggest(column, value)`: tanggal salah format → `YYYY-MM-DD`; departemen/posisi tidak ditemukan → nama terdekat (`similar_text`/`levenshtein` ≤ 3) **dari tenant yang sama**; email sudah dipakai → "baris lain/karyawan {kode}"; NIK ganda → pemilik (pakai `EmployeeNikLookup`).
- Route baru (grup `can_manage_employees`+`permission:manage_employees`): `GET /employees/import/errors/{token}` → `employees.import.errors` (unduh `.xlsx` memakai `maatwebsite/excel`, kelas Export BARU `app/Exports/EmployeeImportErrorsExport.php`; data disimpan di cache `employee-import-errors:{userId}:{token}` TTL 30 menit; token acak 32 char; cek `userId` cocok → selain itu 404).
- `POST /employees/import/process` mengembalikan JSON (bila `expectsJson`) `{success, message, data:{imported:int, skipped:int, errors_token:string|null}}`.
- Progres: `Cache::put("employee-import-progress:{userId}:{token}", ['done'=>n,'total'=>m], 600)` tiap 50 baris; `GET /employees/import/progress/{token}` → `employees.import.progress` `{data:{done,total}}`. **VERIFIKASI:** di `php artisan serve` (satu proses) polling saat proses berjalan tidak terlayani; UI jatuh ke spinner. Jangan menambah queue worker tanpa izin.
- Format respons error preview: tambahkan `suggestion` ke setiap item error yang sudah ada (jangan mengubah kunci lama).

**Tes `EmployeeFormExtrasTest`:** simpan kontak darurat + shift default + atasan langsung (sukses); `default_shift_id` shift tenant lain → 422/302 error validasi (lintas tenant); `direct_manager_id` = dirinya → error; NIK ganda → pesan memuat kode dan nama pemilik; NIK sama di tenant lain **tidak** dianggap ganda; draf: simpan/baca/hapus, pengguna lain tidak melihat draf (lintas pengguna), `password` tidak tersimpan; role dilarang (`ceo`) draf 403; impor: file dengan tanggal salah → error memuat `suggestion`; unduh error `.xlsx` milik pengguna lain → 404.

**Dikonsumsi:** F8a W-SDM-09, W-SDM-10.

---

### 6.3 G24 — tampilkan data sensitif (NIK/rekening/BPJS/NPWP)

**Prasyarat:** `StepUpConfirmationService` + middleware `step_up` dari FB-1 (kontrak yang dipakai di sini: `StepUpConfirmationService::isFresh(User $user, int $minutes = 5): bool`, `confirm(User $user, string $password): bool` dan route konfirmasi `account.step-up.confirm` **VERIFIKASI nama persis di `FB-1`** sebelum memakai).

**Status saat ini:** `EmployeeProfileData` sudah menyamarkan sebagian data pada tampilan (jangan menyembunyikan lebih dari sekarang tanpa persetujuan — F8a O-F8a-2).

**Service BARU** `App\Services\Employees\EmployeeSensitiveDataService`:
```php
public const FIELDS = ['nik', 'bank_account_number', 'bpjs_tk_number', 'bpjs_kes_number', 'npwp'];

/** @return array{field:string,value:?string} */
public function reveal(User $actor, Employee $employee, string $field): array
{
    abort_unless(in_array($field, self::FIELDS, true), 422);
    Gate::authorize('revealSensitive', $employee);          // policy baru
    $value = $employee->{$field};

    AuditLog::create([
        'user_id' => $actor->id, 'action' => 'employee_sensitive_revealed',
        'entity_type' => Employee::class, 'entity_id' => $employee->id,
        'old_values' => null, 'new_values' => ['field' => $field],   // JANGAN simpan nilainya
        'ip_address' => request()->ip(), 'user_agent' => request()->userAgent(), 'created_at' => now(),
    ]);

    return ['field' => $field, 'value' => $value];
}
```
**Policy** `EmployeePolicy::revealSensitive(User $user, Employee $employee): bool` → `super_admin`, `manager_hrd`, `company_admin` yang `hasPermission('manage_employees')`. **Taiwan, CEO, rd_leader, employee → false** (Taiwan memakai penyamaran G79 di FB-6c). Lintas tenant dijamin model binding (404).

**Route** (`web/routes/web.php`, dalam grup `auth`+`portal`, **sebelum** `GET /employees/{employee}`):
`POST /employees/{employee}/reveal/{field}` → `EmployeeSensitiveController@reveal` → nama `employees.reveal`; middleware `['permission:manage_employees', 'step_up']`; `throttle:20,1`.
**Respons sukses (JSON, selalu `Accept: application/json`):** `{"success":true,"message":"OK","data":{"field":"nik","value":"3174…","expires_in":60}}`. Bila `step_up` belum segar → 423 `{"success":false,"message":"Konfirmasi kata sandi diperlukan.","code":"step_up_required"}` (kode dari FB-1). `Cache-Control: no-store` wajib di respons.

**Audit label:** tambah `employee_sensitive_revealed` di `lang/{en,id}/audit_logs.php` (lihat pola `AuditLogLabelTest`).
**Tes `EmployeeSensitiveRevealTest`:** sukses setelah step-up (nilai benar + baris audit tanpa nilai); tanpa step-up → 423 dan **tidak ada** audit; `field` tidak valid → 422; Taiwan/CEO/employee → 403; karyawan tenant lain → 404; throttle.
**Dikonsumsi:** F8a W-SDM-07; F8e/F8f (pola sama).

---

### 6.4 G26 — posisi: level, rentang gaji, lowongan

**Status:** tabel `positions` (`company_id`, `department_id`, `name`, `description`, `status`); `Position` pakai `BelongsToCompany`; kelola via `PositionController` + `PositionPolicy`/route `role:super_admin,company_admin,manager_hrd` + `manage_employees`.

**Migrasi `…100003`** (kolom `positions`): `level string(2) nullable` (nilai `L1`…`L5`), `salary_min decimal(15,2) nullable`, `salary_max decimal(15,2) nullable`, `is_hiring boolean default false`, `hiring_slots unsignedSmallInteger default 0`. Tambah ke `$fillable`; cast `salary_min`/`salary_max` → `decimal:2`, `is_hiring` → `boolean`. Tambahkan `$hidden`? **Tidak** — kontrol lewat controller/Resource (kolom gaji **tidak boleh** ikut di `compact()` ke view tanpa step-up; di `index/show` view kirim hanya `has_salary_range` boolean).

**Validasi (di `PositionController@store/update`):**
```php
'level' => ['nullable', Rule::in(['L1','L2','L3','L4','L5'])],
'salary_min' => ['nullable', 'numeric', 'min:0'],   // lewat CleansCurrencyInputs jika form memakai format rupiah
'salary_max' => ['nullable', 'numeric', 'gte:salary_min'],
'is_hiring' => ['nullable', 'boolean'],
'hiring_slots' => ['nullable', 'integer', 'between:0,999', 'required_if:is_hiring,1'],
```
Ubah gaji **hanya** `super_admin`/`manager_hrd` yang punya `manage_payroll` (gaji = data sensitif) — `Gate::allows('manage-salary-ranges')`? **Jangan** membuat Gate baru: tambahkan method `PositionPolicy::manageSalary(User)` → `hasPermission('manage_payroll')`; bila user tidak berhak, abaikan (jangan simpan) kolom gaji dan beri flash `warning`. Bandingkan nilai memakai `Money::compare`.

**Reveal gaji:** `GET /positions/{position}/salary-range` → `PositionSalaryController@show`, nama `positions.salary-range`, middleware `['permission:manage_employees','step_up']`, policy `manageSalary` atau `viewSalary` (`manage_payroll` atau `manager_hrd`); respons `{"success":true,"data":{"level":"L3","salary_min":"8000000.00","salary_max":"12000000.00","currency":"IDR"}}` (string bcmath); audit `position_salary_revealed`. **Taiwan: 403** (tidak boleh).
**Lowongan:** `GET /positions` tambah filter `?hiring=1` (bukan route baru).
**Tes `PositionSalaryRangeTest`:** simpan level+rentang; `salary_max < salary_min` → error; manager_hrd tanpa `manage_payroll` → kolom gaji diabaikan; reveal tanpa step-up 423; Taiwan 403; posisi tenant lain 404; filter `hiring`.
**Dikonsumsi:** F8a W-SDM-12.

---

### 6.5 G27 — departemen: kepala, lokasi, kelompok, bagan

**Migrasi `…100004`** (`departments`): `head_employee_id foreignId nullable → employees nullOnDelete`, `location string(120) nullable`, `group_name string(60) nullable`. Tambah ke `$fillable`; relasi `head(): BelongsTo(Employee::class,'head_employee_id')`. Validasi di `DepartmentController@store/update`: `head_employee_id` → `Rule::exists('employees','id')->where('company_id', TenantContext::companyIdForNewRecords())->where('status','active')`; `location` max 120; `group_name` max 60.
**Bagan:** `GET /departments/structure` → `DepartmentStructureController@index` → `departments.structure` (**definisikan sebelum** `GET /departments/{department}`, yang ada di `web/routes/web.php` ±148, supaya "structure" tidak dianggap id). Middleware: `auth`, `portal` (sama dengan `departments.index`). Respons: view (Blade BARU `resources/views/departments/structure.blade.php` — **dibuat F8a**, controller mengembalikan `view('departments.structure', ['tree'=>…])` — **VERIFIKASI**: bila view belum ada saat FB-2b diuji, tes memakai `Accept: application/json`) atau JSON:
```json
{"success":true,"data":{"groups":[{"name":"Operasional","departments":[{"id":3,"name":"Technology","location":"Jakarta","head":{"id":12,"name":"Dewi L.","position":"Head of Eng"},"employee_count":24,"positions":[{"name":"Engineer","count":10}]}]}],"ungrouped":[…]}}
```
rd_leader: hanya departemen `Technology` (aturan yang sama dengan `EmployeeController@index`). Taiwan: boleh baca.
**Ekspor PDF:** `GET /departments/structure/pdf` → `departments.structure.pdf` memakai `barryvdh/laravel-dompdf` (sudah di `composer.json`); view `resources/views/pdf/department-structure.blade.php` **BARU**; nama file `struktur-organisasi-YYYYMMDD.pdf`.
**Tes `DepartmentStructureTest`:** struktur memuat kepala+jumlah; kelompok; tenant lain tak muncul (lintas tenant); `head_employee_id` karyawan tenant lain ditolak; rd_leader hanya Technology; employee → 403; PDF `200` + `application/pdf`.
**Dikonsumsi:** F8a W-SDM-11.

---

### 6.6 G25 — proses resign

**Status:** resign hari ini = ubah `employees.status='resigned'` + `resigned_at` lewat form edit (`EmployeeWriter::update`), akun user ikut disesuaikan oleh `EmployeeAccountProvisioner`. Tidak ada alasan terstruktur/checklist.

**`config/hr.php` (BARU):**
```php
return [
    'exit_reasons' => ['resign_personal','better_offer','contract_end','terminated','retirement','other'],
    'exit_checklist' => ['return_assets','handover_work','final_payroll','exit_interview','deactivate_accounts'],
];
```
Label tampil via `lang/{id,en}/employees.php` kunci `exit_reason.<kode>` dan `exit_item.<kode>`.

**Migrasi `…100002_create_employee_exit_tables.php`:**
- `employee_exit_processes`: `id`, `company_id` (FK cascade, index), `employee_id` (FK employees cascade, **unique**), `reason_code string(30)`, `reason_note text nullable`, `last_working_date date`, `account_deactivate_at date nullable`, `status string(20) default 'in_progress'` (`in_progress|completed|cancelled`), `started_by` (FK users nullOnDelete), `completed_at timestamp nullable`, `timestamps`.
- `employee_exit_checklist_items`: `id`, `exit_process_id` (FK cascade, index), `code string(40)`, `is_done boolean default false`, `done_at timestamp nullable`, `done_by` (FK users nullOnDelete), unique `(exit_process_id, code)`.
Model `EmployeeExitProcess` (`BelongsToCompany`; `employee()`, `items()`), `EmployeeExitChecklistItem`. `Employee::exitProcess(): HasOne`.

**Service `EmployeeExitService`:**
- `start(User $actor, Employee $employee, array $data): EmployeeExitProcess` — dalam `DB::transaction`: buat proses + 5 item dari config; set `employee.status='resigned'`? **Tidak** — status "Keluar, checklist n/5" = karyawan `active` sampai `last_working_date`; saat `last_working_date` lewat atau checklist selesai → `complete()`. Keputusan: `start()` set `resigned_at = last_working_date` dan `status='inactive'`? **VERIFIKASI pemilik** (default: tidak mengubah `status` sampai `complete()`; tetapi `resigned_at` diisi agar daftar "Karyawan keluar" menampilkannya dengan badge "Proses keluar"). Audit `employee_exit_started`.
- `toggleItem(User $actor, EmployeeExitProcess $p, string $code, bool $done)` → audit `employee_exit_item_toggled`.
- `complete(User $actor, EmployeeExitProcess $p)`: syarat semua item selesai (atau `force=true` oleh super_admin dengan alasan); set `employee.status='resigned'`, `resigned_at`; nonaktifkan akun (`users.status='inactive'` + `$user->tokens()->delete()` untuk cabut token Sanctum); audit `employee_exit_completed`.
- `cancel(...)`.
**Command BARU** `employees:apply-scheduled-deactivation` (`ApplyScheduledEmployeeDeactivation`): untuk proses `in_progress` dengan `account_deactivate_at <= today()`: nonaktifkan akun + cabut token; **harus** memakai `TenantContext::withoutScope`-setara (job lintas tenant: iterasi `EmployeeExitProcess::withoutCompanyScope()->…` lalu `TenantContext::forCompany($p->company_id, fn)` seperti di `TenantIsolationTest`). Daftarkan di `routes/console.php`: `Schedule::command('employees:apply-scheduled-deactivation')->dailyAt('00:10')->withoutOverlapping();`.

**Route** (grup `can_manage_employees` + `permission:manage_employees`, di `web/routes/web.php`):
| Method + path | Nama | Aksi |
|---|---|---|
| `POST /employees/{employee}/exit` | `employees.exit.start` | mulai (FormRequest `StartEmployeeExitRequest`) |
| `POST /employees/{employee}/exit/items/{code}` | `employees.exit.item` | toggle (`done` boolean) |
| `POST /employees/{employee}/exit/complete` | `employees.exit.complete` | selesaikan |
| `POST /employees/{employee}/exit/cancel` | `employees.exit.cancel` | batalkan |
`StartEmployeeExitRequest::rules()`: `reason_code` `required|in:{config('hr.exit_reasons')}`, `reason_note` `nullable|string|max:1000`, `last_working_date` `required|date|after_or_equal:today`, `account_deactivate_at` `nullable|date|after_or_equal:last_working_date`. `authorize()` → `Gate::allows('manage', Employee::class)`.
**Respons JSON** (bila `expectsJson`) `{success, message, data:{id, status, reason_code, last_working_date, progress:{done:3,total:5}, items:[{code,label,is_done,done_at}]}}`; web: redirect ke `employees.show` + flash.
**Daftar `employees.resigned`:** tambah `with('exitProcess.items')` dan `progress` untuk badge "Keluar, checklist 3/5".
**Tes `EmployeeExitProcessTest`:** mulai (5 item dibuat, audit); toggle; selesai gagal bila item belum selesai; selesai sukses → akun nonaktif + token terhapus; command menonaktifkan akun pada tanggalnya; mulai dua kali → error; lintas tenant 404; `ceo`/`taiwan_account`/`employee` 403; `company_admin` sukses (G87).
**Dikonsumsi:** F8a W-SDM-13 (dan W-SDM-07 banner).

---

### 6.7 G28 — daftar karyawan: kolom shift, filter tersimpan, aksi massal

**Status:** `employees.bulk` (`EmployeeController@bulk`, `BulkEmployeeActionRequest`, `EmployeeBulkActionService`) mendukung `activate|deactivate|export`; `faceenrollments.remind` ada (`FaceEnrollmentController@remind`, hanya semua/satu karyawan).
**Kolom shift:** `EmployeeController@index` → `with('defaultShift')` (kolom dari G23); tambah `Shift` kode di view (F8a).

**Aksi massal baru** (bukan persetujuan → diizinkan; **tetap** `can_manage_employees`+`permission:manage_employees`):
`BulkEmployeeActionRequest`: `action` → `in:activate,deactivate,export,set_shift,change_department,remind_face`; `shift_id` `required_if:action,set_shift` + `Rule::exists('shifts','id')->where('company_id', …)`; `department_id` `required_if:action,change_department` + `Rule::exists('departments','id')->where('company_id', …)`; `employee_ids` `array|min:1|max:200`, `employee_ids.*` `Rule::exists('employees','id')->where('company_id', …)`.
`EmployeeBulkActionService` metode baru (tiap dalam `DB::transaction`, audit satu baris per aksi `employee_bulk_<action>` dengan `new_values = ['count'=>n,'ids'=>[…]]`, kembalikan `['updated'=>n,'skipped'=>m]`):
- `setDefaultShift(Collection $employees, int $shiftId)`
- `changeDepartment(Collection $employees, int $departmentId)` — **lewati** karyawan yang `position.department_id` ≠ departemen baru? Keputusan: set `department_id` dan, bila posisinya bukan milik departemen baru, **kosongkan tidak** (kolom wajib) → **VERIFIKASI**: default = lewati (`skipped`) karyawan yang posisinya tidak ada di departemen baru, kembalikan alasan.
- `remindFace(Collection $employees)` — pakai logika `FaceEnrollmentController@remind` dipindah ke service `App\Services\Employees\EmployeeBulkActionService::remindFace` (hanya karyawan `active` tanpa wajah `approved`; `UserNotificationService::record(...)` jenis `face_enrollment_reminder`). Controller `remind` memanggil service yang sama (refactor kecil, jaga perilaku — `FaceEnrollmentTest` harus tetap hijau).
Respons: web redirect + flash; `expectsJson` → `{success, message, data:{updated, skipped}}`.

**Filter tersimpan (BARU):** migrasi `…100005_create_saved_filters_table.php`: `id`, `company_id` (FK cascade, index), `user_id` (FK cascade), `scope string(30)` (`employees`), `name string(60)`, `query json`, `timestamps`; unique `(user_id, scope, name)`. Model `SavedFilter` (`BelongsToCompany`).
Route (grup `auth`+`portal`, izin = yang bisa `employees.index`: `Gate::authorize('viewAny', Employee::class)`):
`GET /saved-filters?scope=employees` → `saved-filters.index`; `POST /saved-filters` → `saved-filters.store` (`scope` `in:employees`, `name` `required|max:60`, `query` `array` hanya kunci whitelist `search,department_id,employment_type,status`); `DELETE /saved-filters/{savedFilter}` → `saved-filters.destroy` (**hanya milik sendiri**: `abort_unless($filter->user_id === auth()->id(), 404)`).
Respons `{success, data:[{id,name,query:{…}}]}`.
**Tes `EmployeeBulkActionExtendedTest`/`SavedFilterTest`:** set_shift sukses + audit; shift tenant lain → error validasi; employee_ids tenant lain → ditolak; change_department; remind_face hanya ke yang belum wajah; role dilarang (`ceo`,`rd_leader`,`taiwan_account`) 403; `company_admin` sukses; filter tersimpan: milik pengguna lain tidak terlihat/terhapus (404); kunci query di luar whitelist dibuang.
**Dikonsumsi:** F8a W-SDM-06.

---

### 6.8 G35 — jadwal kerja

**Status saat ini:** `ScheduleController` (`index`, `storeShift`, `assign`, `swap`) di grup `EnsureShiftSchedulingEnabled`; policy `EmployeeSchedulePolicy` (`viewAny`, `manage`); `EmployeeSchedule` **tanpa `company_id`** (fillable: `employee_id,date,shift_id,swap_with_id,status,notes,updated_by`; status `assigned|off|swapped`; unique `(employee_id,date)`); cuti & libur dirender dinamis di `index`; API mobile `GET /api/v1/schedules` (`ScheduleApiController`). **Celah:** `assign`/`swap` memakai `exists:employees,id` / `exists:shifts,id` **tanpa filter tenant** → ganti ke `Rule::exists(...)->where('company_id', TenantContext::companyIdForNewRecords())` (perbaiki bersamaan; tes lintas-tenant wajib).

**Migrasi `…100007_add_publication_and_staffing_to_schedules.php`:**
- `employee_schedules`: `published_at timestamp nullable`, `published_by foreignId nullable → users nullOnDelete`; **backfill** `UPDATE employee_schedules SET published_at = created_at WHERE published_at IS NULL` (jadwal lama dianggap terbit supaya aplikasi mobile tidak kosong). Index `(date, published_at)`.
- `shifts`: `min_staff unsignedSmallInteger nullable` (kebutuhan minimum per hari per shift; tambah ke `$fillable`).
**VERIFIKASI (mobile):** `ScheduleApiController@index` harus hanya mengembalikan baris `published_at IS NOT NULL`. Ubah di fase ini **dan** tambah tes API; setelah backfill perilaku lama tidak berubah. Konfirmasi ke pemilik bahwa draf tidak boleh terlihat di HP.

**Service `App\Services\Schedules\ScheduleService`:**
- `publishWeek(User $actor, CarbonImmutable $weekStart, ?int $departmentId): array{published:int, notified:int}` — set `published_at` pada baris minggu itu (Senin–Minggu) untuk karyawan tenant (+departemen bila ada); blokir bila ada konflik **error** (lihat detektor) kecuali `force=true`; kirim notifikasi in-app per karyawan terdampak lewat `UserNotificationService::record($user, 'schedule_published_'.$employeeId.'_'.$weekStart->toDateString(), 'schedule_published', title, message, ['url'=>route('dashboard')])` (+ push bila `ApprovalPushService`/`PushNotificationService` mendukung jenis umum — **VERIFIKASI**); audit `schedule_week_published`.
- `copyWeek(User $actor, from, to, ?departmentId, bool $overwrite=false): array{created,skipped}` — salin baris `assigned|off` (bukan `swapped`) dengan tanggal digeser +7n hari; lewati sel yang sudah terisi kecuali `overwrite`; hasil `published_at=null` (draf); lewati tanggal yang cuti disetujui / libur nasional; audit `schedule_week_copied`.
- `autoFill(User $actor, week, ?departmentId): array{created,skipped}` — untuk karyawan `active` dengan `default_shift_id` (G23): isi sel kosong pada hari kerja shift (`shift.work_days`, `work_days` default `config('attendance.work_days')`), **lewati** cuti disetujui (`LeaveRequest status=approved` yang menutupi tanggal) dan hari libur (`Holiday`). Baris dibuat `status='assigned'`, `published_at=null`.
- `coverage(week, ?departmentId): array` — per tanggal per shift: `{date, shift_id, assigned, min_staff, status:'ok'|'under'}`.
**`ScheduleConflictDetector::detect(week, ?departmentId): Collection`** — tiap item `{type, severity:'error'|'warning', employee_id, date, message}`; jenis: `leave_overlap` (error; shift pada tanggal cuti disetujui), `holiday` (warning; shift pada libur nasional), `rest_gap` (warning; jarak < `config('attendance.min_rest_hours', 11)` jam antar shift berurutan — tambahkan nilai default ke `config/attendance.php`), `understaffed` (warning; dari `coverage`), `inactive_employee` (error).

**Route** (semua di grup `Route::middleware(EnsureShiftSchedulingEnabled::class)` pada `web/routes/web.php` ±275; policy `Gate::authorize('manage', EmployeeSchedule::class)` kecuali dicatat):
| Method + path | Nama | Catatan |
|---|---|---|
| `POST /schedules/publish` | `schedules.publish` | body `week` (`Y-m-d` Senin), `department_id?`, `force?` |
| `POST /schedules/copy-week` | `schedules.copy-week` | `from_week`, `to_week`, `department_id?`, `overwrite?` |
| `POST /schedules/auto-fill` | `schedules.auto-fill` | `week`, `department_id?` |
| `GET /schedules/conflicts` | `schedules.conflicts` | policy `viewAny`; query `week`,`department_id` |
| `GET /schedules/coverage` | `schedules.coverage` | policy `viewAny` |
| `POST /schedules/assign` (ada) | `schedules.assign` | **tambah** dukungan JSON (`expectsJson` → `{success,message,data:{employee_id,date,shift_id,status}}`) untuk seret-lepas |
Validasi (contoh `publish`): `week` `required|date_format:Y-m-d` (dinormalkan ke Senin di service), `department_id` `nullable|Rule::exists('departments','id')->where('company_id',…)`, `force` `boolean`.
Respons JSON: `conflicts` → `{"success":true,"data":[{"type":"leave_overlap","severity":"error","employee_id":5,"date":"2026-11-24","message":"…"}]}`.
Seret-lepas = klien memanggil `schedules.assign`/`schedules.swap` yang ada (tidak ada endpoint khusus).
**Teks:** kunci baru di `lang/en.json`, `lang/{id,en}/attendances.php` bila relevan (`schedule_published`, `schedule_conflict_*`).
**Tes `ScheduleWorkflowTest`:** publish menetapkan `published_at` + notifikasi `user_notifications`; publish ditolak bila ada konflik error; copy-week (sukses, lewati terisi, lewati cuti); auto-fill pakai `default_shift_id` dan lewati cuti/libur; konflik memuat tiap jenis; coverage; `assign` JSON; **lintas tenant:** `employee_id`/`shift_id` tenant lain → 422; copy/publish tidak menyentuh karyawan tenant lain; role: `ceo`, `rd_leader`, `employee` 403, `taiwan_account` hanya baca (`conflicts`/`coverage` 200, `publish` 403); fitur nonaktif (`SHIFT_SCHEDULING_ENABLED=false`) → 404; API mobile hanya mengembalikan baris terbit.
**Dikonsumsi:** F8b W-WKT-08 (UI aksi `Publikasikan`, `Salin minggu lalu`, `Isi otomatis`, badge konflik, seret-lepas).

---

### 6.9 G36 — libur: kalender tahun, impor SKB, dampak, kunci payroll

**Status saat ini:** `HolidayController` (`index` HTML+JSON, `store`, `update`, `destroy`); `Holiday` pakai `BelongsToCompany`; validasi `date` `unique:holidays,date` — **unique global di DB (`holidays.date` unique) dan di aturan validasi, padahal tabel sudah punya `company_id` → tenant B tidak bisa menambah libur yang sama dengan tenant A (bug multi-tenant)**. Perbaiki di sini.

**Migrasi `…100008_scope_holiday_date_unique_per_company.php`:** idempotent; bila `Schema::hasIndex('holidays','holidays_date_unique')` → `dropUnique`; tambah unique `holidays_company_date_unique` `(company_id, date)` bila belum ada (pola sama `2026_11_13_000002_scope_shift_code_unique_per_company.php`). Ubah aturan validasi `store`/`update`: `Rule::unique('holidays','date')->where('company_id', TenantContext::companyIdForNewRecords())->ignore($holiday->id ?? null)`.

**Kalender tahun:** `HolidayController@index` sudah menerima `year`; tambahkan respons JSON `GET /settings/holidays?year=2027` (`Accept: application/json`) dengan `data:{year, months:[{month:1, days:[{date,name,is_joint_leave}]}], total, joint_leave_total}` (kunci lama `data` array dipertahankan untuk API mobile `GET /api/v1/holidays` — **jangan mengubah bentuk** respons yang sudah dipakai mobile; tambahkan `?view=calendar` untuk bentuk baru).

**Dampak ke cuti/jadwal:** `HolidayImpactService::forDate(Carbon $date): array` → `{date, leave_requests:{approved:n, pending:m}, schedule_rows:n, payroll_month_locked:bool}` (hitung `LeaveRequest` yang rentangnya mencakup tanggal; `EmployeeSchedule` pada tanggal itu — keduanya ter-scope tenant via `Employee`). Route `GET /settings/holidays/impact?date=YYYY-MM-DD` → `holidays.impact` (policy sama dengan halaman libur). Respons `{success:true,data:{…}}`. Keputusan perilaku: libur **tidak otomatis** mengubah cuti yang sudah disetujui (kuota tak dihitung ulang di fase ini) — **VERIFIKASI pemilik** apakah hari cuti yang jatuh pada libur baru harus dikembalikan ke kuota (default: tidak; dialog hanya memberi tahu).

**Kunci bulan payroll:** `App\Services\Holidays\PayrollMonthLock::isLocked(int $year, int $month): bool` — terkunci bila ada `Payroll` (`period_year`,`period_month`, tenant sendiri via `employee`) berstatus final/dibayar. **VERIFIKASI** nilai status yang dianggap final (`grep -n "status" app/Services/PayrollService.php app/Models/Payroll.php`) — setelah **FB-4a** selesai, ganti implementasi agar membaca tabel periode payroll `payroll_periods` (bila `Schema::hasTable`) tanpa mengubah tanda tangan method. `store/update/destroy` libur pada bulan terkunci → 423/redirect error `__('Bulan payroll :period sudah dikunci; hari libur tidak dapat diubah.')`. super_admin tidak dikecualikan (alasan audit).

**Impor SKB (cuti bersama):** file `.xlsx/.csv` kolom `name,date,is_joint_leave(0/1),description` (template unduh). Service `HolidayImportService::preview(UploadedFile): array` (`valid`, `duplicate`, `errors` dengan `row,column,message`) dan `process(array $rows)` (buat; lewati duplikat tenant ini; kunci bulan dihormati; satu audit `holiday_imported` berisi jumlah). Route (policy sama dengan `holidays.store`): `GET /settings/holidays/import/template` → `holidays.import.template`; `POST /settings/holidays/import/preview` → `holidays.import.preview` (file ≤ 2 MB, `mimes:xlsx,csv`); `POST /settings/holidays/import/process` → `holidays.import.process` (kirim `token` hasil preview yang disimpan di cache per pengguna, TTL 30 menit — bukan mengirim ulang baris dari klien). **Dilarang mengambil data dari internet** (tak ada panggilan HTTP keluar).
**Tes `HolidayImpactAndImportTest`:** dua tenant menambah tanggal sama (sukses, regresi bug); dampak menghitung cuti & jadwal hanya tenant sendiri; bulan terkunci menolak store/update/destroy; impor preview/process (duplikat dilewati, baris salah dilaporkan); token preview pengguna lain → 404; role dilarang (`employee`,`rd_leader`) 403; `HolidayManagementTest` lama tetap hijau; API mobile `/api/v1/holidays` bentuk lama tidak berubah.
**Dikonsumsi:** F8b W-WKT-09 (+ kalender tim & jadwal sebagai konsumen data libur).

---

## 7. Potongan kode

Potongan kunci sudah dituliskan inline di §6.1 (policy), §6.3 (service), §6.4/§6.7 (rule). Tambahan — **gating blade** (G87):
```blade
@can('manage', \App\Models\Employee::class)
    <a href="{{ route('employees.create') }}" class="btn btn-primary">{{ __('Tambah karyawan') }}</a>
@endcan
@can('delete', $employee)
    {{-- form DELETE route('employees.destroy', $employee), data-confirm --}}
@endcan
```
**Pola migrasi idempotent** (tiru `2026_11_12_000001_add_company_id_to_payroll_components_table.php`):
```php
if (! Schema::hasColumn('employees', 'emergency_contact_name')) {
    Schema::table('employees', function (Blueprint $table) {
        $table->string('emergency_contact_name', 120)->nullable()->after('address');
    });
}
```

## 8. Cek lulus

- [ ] Gate penuh hijau (`pint --test`, `phpstan`, `php artisan test --compact`, `check-translations`); satu-satunya kegagalan boleh `test_preview_valid_xlsx_file` (zip).
- [ ] `php artisan migrate:fresh --seed` sukses; `php artisan migrate:rollback --step=8` lalu `migrate` sukses (semua `down()` ada).
- [ ] `php artisan route:list | grep -E "employees\.(exit|reveal|draft|import)|saved-filters|schedules\.(publish|copy|auto|conflicts|coverage)|holidays\.(impact|import)|departments\.structure|positions\.salary"` menampilkan semua nama di §6.
- [ ] Tes G87 lulus; tes lama yang diperbarui terdaftar di laporan (2 file).
- [ ] Setiap gap punya test sukses + lintas-tenant + role-dilarang.
- [ ] `grep -rn "exists:employees,id\|exists:shifts,id" app/Http` tidak menyisakan aturan tanpa filter tenant pada kode yang disentuh fase ini.
- [ ] Tidak ada nilai sensitif di tabel `audit_logs` (`new_values` hanya nama field).
- [ ] API mobile `/api/v1/schedules` & `/api/v1/holidays` tetap kompatibel (tes ada).

## 9. Commit

Commit kecil (Conventional Commits, Inggris, **tanpa** `Co-Authored-By`, **tanpa** push):
`feat(employees): allow company_admin to manage employees` · `feat(employees): emergency contact, default shift, manager and nik owner message` · `feat(employees): bulk set shift, change department, remind face` · `feat(employees): sensitive field reveal with step-up and audit` · `feat(positions): level, salary range and hiring flag` · `feat(departments): head, location, group and structure chart` · `feat(employees): exit process with checklist and scheduled deactivation` · `fix(holidays): scope date uniqueness per company, add impact and import` · `feat(schedules): publish, copy week, auto fill, conflicts and coverage`.

## 10. Pitfalls

1. **`exists:` / `unique:` mengabaikan global scope tenant.** Selalu tambah `->where('company_id', …)`. Kasus nyata di repo: `ScheduleController@assign/swap`, `HolidayController` (`unique:holidays,date`), `FaceEnrollmentController@remind`.
2. Model tenant yang dibuat di console/queue tidak terisi `company_id` otomatis (`TenantContext::companyIdForNewRecords()` butuh pengguna login) → command G25 wajib memakai `TenantContext::forCompany(...)`.
3. Route statis (`/employees/draft`, `/employees/import/...`, `/departments/structure`) harus didaftarkan **sebelum** `/employees/{employee}` dan `/departments/{department}`, kalau tidak tertangkap wildcard.
4. `manager_hrd` **tetap tidak boleh menghapus** karyawan (keputusan "role lain tidak berubah"). Jangan ikut melebarkan `delete()`.
5. Penolakan lintas tenant = **404** (model binding), bukan 403; tulis tes sesuai.
6. Jangan menyimpan nilai sensitif (NIK, rekening) di `audit_logs` atau log aplikasi; respons reveal wajib `Cache-Control: no-store`.
7. Uang selalu `Money` (bcmath string), jangan `float` (rentang gaji posisi).
8. Mengubah kolom `published_at` tanpa backfill akan **mengosongkan jadwal di aplikasi mobile**; backfill wajib ada di migrasi.
9. Jangan membuat `exit` mengubah `status` karyawan ke `resigned` saat `start()` (VERIFIKASI pemilik) — bisa memutus akses lebih cepat dari rencana.
10. Teks baru wajib masuk `lang/en.json` (+ file domain) — checker translasi gagal bila lupa.
11. Setujui massal **tidak** dibangun; "aksi massal" di G28/G35 hanya data (shift, departemen, pengingat, salin minggu), bukan persetujuan.

## VERIFIKASI (ringkas, tanyakan pemilik/cek sebelum jalan)
- Nama kontrak `StepUpConfirmationService`/middleware `step_up`/route konfirmasi (dari FB-1).
- `company_admin` boleh memberi `account_role=company_admin`? (default boleh; `super_admin` tidak pernah).
- Uniqueness NIK per tenant: ada duplikat data lama? (default hanya validasi).
- `exit.start` tidak mengubah `status` sampai `complete()`.
- `change_department` massal: lewati karyawan yang posisinya tidak cocok.
- Draf jadwal tidak terlihat di HP (filter `published_at` di API mobile).
- Libur baru pada hari cuti disetujui: kuota tidak dihitung ulang (default).
- Nilai status payroll yang dianggap "final" untuk kunci bulan (sebelum FB-4a).
- Progres impor tidak real-time tanpa queue/proses paralel.
- Notifikasi publikasi jadwal via push (selain in-app).
