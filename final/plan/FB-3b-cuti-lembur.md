# FB-3b · Backend cuti & lembur (G9, G10, G11, G14, G15, G37, G38, G39, G64)

> Baca dulu `00-aturan-dan-cara-kerja.md` dan `FB-00-triase-gap.md` (**§3 aturan umum dan §4 sub-item yang tidak dibangun wajib dipatuhi**). Repo: `C:\PROJECT\External\System HR\web\`. Bahasa dokumen: Indonesia. Semua gap di fase ini berkeputusan **BANGUN** (FB-00 §5).

---

## 1. Tujuan

Membangun data & endpoint yang selama ini "tidak ada" sehingga layar berikut bisa dibangun penuh (bukan fallback):

| Gap | Hasil backend | Dipakai UI |
|---|---|---|
| G9 | Item `/approvals` cuti memuat saldo sebelum→sesudah, rekan setim bentrok, info lampiran, riwayat cuti | F6 A-03, F8a W-SDM-04, F8b W-WKT-11 |
| G10 | Item `/approvals` lembur memuat total bulan peminta vs batas, absen pulang | F6 A-04, F8a |
| G11 | Estimasi upah lembur dihitung server (Money/bcmath) | F4 M-28/29/30, F8b W-WKT-16 |
| G14 | Endpoint konteks form cuti: saldo, rekan setim, hari libur, hari kerja, syarat lampiran | F4 M-23/24 |
| G15 | Batalkan lembur + "Ingatkan GM" (dibatasi laju) | F4 M-30 |
| G37 | Cuti web: kalender tim, saldo sebelum/sesudah, bentrok, wajib surat dokter, pengajuan susulan + lampiran, hitung hari kerja rinci | F8b W-WKT-10/11/14 |
| G38 | Kuota: tile hangus/carry over, penyesuaian massal, pemilih periode, ledger lengkap | F8b W-WKT-12/13 |
| G39 | Lembur web: multi-karyawan, estimasi upah, override batas + alasan, atasan pemberi tugas | F8b W-WKT-15/16 |
| G64 | Kebijakan cuti (kolom lampiran, minimal pengajuan, berlaku untuk, pratinjau dampak) + aturan lembur & daftar shift untuk Pengaturan | F8e W-ADM-09/10 |

Dua **layanan kanonik** dibuat di sini dan dipakai ulang oleh fase lain (jangan menduplikasi logikanya):
- `App\Services\LeaveContextService` (BARU)
- `App\Services\OvertimeEstimateService` (BARU)

Persetujuan **tetap satu keputusan** GM / Asisten GM / Management. Fase ini **tidak** menambah tahap, tidak menambah "setujui massal", tidak menambah persetujuan atasan langsung.

## 2. Prasyarat

1. Fase **FB-3a** selesai (tabel keputusan persetujuan `approval_decisions`, toggle `central_request`, ringkasan approval). Fase ini hanya **membaca** riwayat keputusan itu untuk `history` G9 bila tabelnya ada; bila nama tabel/kolom berbeda dari yang tertulis di FB-3a → **VERIFIKASI** dan ikuti FB-3a, jangan mengarang.
2. Branch `redesign/ui-v2` di `web\` bersih (`git status`). Gate hijau sebelum mulai (lihat `00` §5).
3. Fase FB-1 selesai (kolom `users.locale` dipakai notifikasi).
4. Seeder/test memakai role yang ada: `super_admin`, `company_admin`, `manager_hrd`, `employee`, `taiwan_account`, `rd_leader`, `ceo`.

## 3. File wajib dibaca (semuanya sudah diperiksa saat menulis dokumen ini)

Dokumen rencana: `plan/F4-mobile-layanan.md` (langkah 11–18, tabel G11/G12/G14/G15), `plan/F6-mobile-approver.md` (langkah 15–16, G9/G10), `plan/F8b-web-waktu.md` (W-WKT-10…16), `plan/F8e-web-admin.md` (W-ADM-09/10).

Kode (path relatif `web\`):

| File | Yang penting |
|---|---|
| `app/Http/Controllers/Api/LeaveRequestController.php` | `store()` (validasi, `LeaveQuotaService::validateLeaveSubmission`, lampiran disimpan ke disk `public` folder `leave_attachments`), `cancel()`, `teamLeavesToday()` |
| `app/Http/Controllers/LeaveRequestController.php` | web: `create` (baris 235), `store` (279; **tidak** menerima lampiran; `employee_id` divalidasi `exists:employees,id`), `quotas` (126), `quotaDetail` (156), `adjustQuota` (202), `leaveHistory` (391), `cancel` (511) |
| `app/Services/LeaveQuotaService.php` | `calculateBalance()` (return: `initial_quota, adjustment_days, carry_in_days, expires_at, total_entitlement, used_days, remaining_days, pending_days, effective_balance, period_start, period_end, reset_date, is_eligible`), `validateLeaveSubmission()`, `adjustQuota()`, `getEmployeesQuotaSummary()`, `getAggregateMetrics()` |
| `app/Services/LeaveApprovalService.php`, `app/Services/OvertimeApprovalService.php` | `approve/reject` memakai `lockPending()` — status selain `pending` ditolak |
| `app/Services/AttendancePunctualityService.php` | `workDaysBetween($start,$end,$companyId)` — sumber hari kerja (sudah menghitung akhir pekan + libur) |
| `app/Services/ApprovalPushService.php` | `notifyLeaveSubmitted`, `notifyOvertimeSubmitted`, `approversWithToken` (**memasukkan user `company_id` NULL** — jangan dipakai untuk pengingat GM, lihat §6 G15) |
| `app/Services/UserNotificationService.php` | `record($user, $sourceKey, $type, $title, $message, $options)` |
| `app/Http/Controllers/Api/ApprovalApiController.php` | `formatLeave()` (baris 416), `formatOvertime()` (449), `leaveQuotaLabel()` (548), `findRecord()` (362) |
| `app/Http/Controllers/OvertimeController.php` | konstanta `MONTHLY_LIMIT = 40` (dipakai juga `PayrollController` & `Services/Payroll/PayrollEvaluationRules.php`), `store` (166), `hourlyOvertimeRate()` (341: `basic_salary/173×1,5`, pakai float — **diganti Money**) |
| `app/Http/Controllers/Api/OvertimeController.php`, `app/Support/Api/OvertimeDto.php` | API lembur mobile (hanya `index`, `store`) |
| `app/Models/{LeaveRequest,LeaveType,LeaveQuota,LeaveQuotaAdjustment,Overtime,Holiday,Shift}.php` | semua memakai `BelongsToCompany`; `LeaveRequest` & `Overtime` juga `DepartmentScope` |
| `app/Policies/{LeaveRequestPolicy,OvertimePolicy}.php`, `app/Services/ApprovalAuthorizationService.php` | izin |
| `app/Http/Controllers/SettingController.php` | `leavePolicy` (375), `storeLeaveType` (398), `updateLeaveType` (455), `schedule` (938), `updateSchedule` (1030) |
| `app/Support/StandardLeaveSettings.php` | definisi jenis cuti bawaan per perusahaan (`leaveTypeDefinitions()`) |
| `database/migrations/2026_11_10_100001_create_leave_types_table.php`, `2026_10_26_122826_create_leave_quotas_and_adjustments_tables.php`, `2026_09_28_064105_create_overtimes_table.php` | skema saat ini |
| Tes: `tests/Feature/{LeaveManagementTest,LeaveQuotaManagementTest,LeaveWorkingDaysDurationTest,OvertimeManagementTest,LeavePolicySettingsTest,LeaveCreateQuotaPanelTest,LeaveDetailPageTest}.php`, `tests/Feature/Api/{TeamLeaveApiTest?,LeaveOvertimePayrollApiTest,ApprovalApiTest}.php` | pola test. **VERIFIKASI** lokasi `TeamLeaveApiTest` (ada di `tests/Feature/TeamLeaveApiTest.php`, bukan di `Api/`) |

Status kode saat ini (hasil inspeksi): saldo cuti hanya dikirim sebagai teks `details.quota` (`"{remaining} dari {total}"`) untuk cuti tahunan; `details.conflict_warning` dan `details.substitute` selalu `null`; lembur belum punya status `cancelled`, estimasi upah belum ada di API; `leave_types.requires_attachment` ada tetapi **tidak ditegakkan** di `store`; `leave_types.team_capacity` ada tetapi hanya disimpan dari form (`SettingController` baris 413/434), **belum dipakai** menghitung bentrok; web `LeaveRequestController@store` tidak menerima lampiran.

## 4. File boleh diubah / dibuat

**BARU:**
- `app/Services/LeaveContextService.php`
- `app/Services/OvertimeEstimateService.php`
- `app/Models/OvertimeRule.php`
- `app/Http/Requests/Leave/StoreLeaveRequest.php`, `app/Http/Requests/Overtime/StoreOvertimeRequest.php`, `app/Http/Requests/Overtime/BulkAdjustQuotaRequest.php` — **opsional**; boleh tetap `$request->validate()` di controller (konvensi repo). Bila dibuat, `authorize()` mengembalikan `true` (izin lewat Gate/middleware).
- Migrasi (semua di `database/migrations/`):
  - `2026_11_23_100000_add_policy_columns_to_leave_types_table.php`
  - `2026_11_23_100100_add_backdate_and_submitter_to_leave_requests_table.php`
  - `2026_11_23_100200_add_estimate_override_cancel_columns_to_overtimes_table.php`
  - `2026_11_23_100300_create_overtime_rules_table.php`
  - `2026_11_23_100400_add_ledger_columns_to_leave_quota_adjustments_table.php`
- Test BARU: `tests/Feature/LeaveContextServiceTest.php`, `tests/Feature/LeaveRequestContextEndpointTest.php`, `tests/Feature/Api/LeaveContextApiTest.php`, `tests/Feature/Api/ApprovalItemContextTest.php`, `tests/Feature/OvertimeEstimateServiceTest.php`, `tests/Feature/Api/OvertimeCancelRemindApiTest.php`, `tests/Feature/OvertimeMultiEmployeeTest.php`, `tests/Feature/LeaveQuotaBulkAdjustTest.php`, `tests/Feature/LeaveTypePolicyColumnsTest.php`, `tests/Feature/OvertimeRuleSettingsTest.php`.

**DIUBAH (seminimal mungkin):** `app/Models/LeaveType.php`, `app/Models/LeaveRequest.php`, `app/Models/Overtime.php`, `app/Models/LeaveQuotaAdjustment.php`, `app/Services/LeaveQuotaService.php`, `app/Support/StandardLeaveSettings.php`, `app/Support/Api/OvertimeDto.php`, `app/Support/Api/LeaveRequestDto.php` (VERIFIKASI path; ada di `app/Support/Api/`), `app/Http/Controllers/Api/{LeaveRequestController,OvertimeController,ApprovalApiController}.php`, `app/Http/Controllers/{LeaveRequestController,OvertimeController,SettingController,PayrollController}.php`, `app/Services/Payroll/PayrollEvaluationRules.php` (hanya mengganti konstanta batas), `app/Services/ApprovalPushService.php` (tambah satu method), `app/Policies/OvertimePolicy.php`, `routes/web.php`, `routes/api.php`, `lang/en.json`, `lang/{id,en}/leave.php`, `lang/{id,en}/overtimes.php`, `lang/{id,en}/audit_logs.php`.

**Dilarang disentuh:** `face-service\`, `mobile\`, layar Blade (fase UI), `ApprovalAuthorizationService` aturan peran (hanya **menambah** method kecil bila perlu, tanpa mengubah hasil method lama).

## 5. Langkah bernomor

Kerjakan berurutan; satu commit per kelompok (lihat §9). Setelah tiap langkah jalankan test file terkait.

1. **Migrasi G64 + G37 (jenis cuti & permintaan):** buat `…100000` dan `…100100` (kolom di §6). Jalankan `php artisan migrate`. Cek `php artisan tinker --execute="dump(Schema::hasColumns('leave_types',['min_notice_days','applies_to','attachment_min_days']));"` → `true`.
2. **Migrasi lembur:** `…100200` dan `…100300` (kolom & tabel di §6 G15/G39/G64). Cek tabel `overtime_rules`.
3. **Migrasi ledger kuota:** `…100400` (G38).
4. **Model:** tambah `$fillable`/casts/relasi (§6). Tambah status `cancelled` ke `Overtime::getStatusLabelAttribute()` dan `getStatusBadgeClassAttribute()` (`'cancelled' => __('overtimes.status_cancelled')`, badge `badge-rejected`? — **jangan**: pakai `badge-pending`-netral yang sudah ada; VERIFIKASI nama kelas netral di `resources/css`, bila tidak ada pakai `badge-pending`).
5. **`OvertimeRule` + `OvertimeEstimateService`** (G11/G39/G64). Ganti pemakaian konstanta `OvertimeController::MONTHLY_LIMIT` di `PayrollController` (baris ~200) dan `PayrollEvaluationRules` (baris ~29) dengan `app(OvertimeEstimateService::class)->monthlyLimit($companyId)`; **biarkan** konstanta `MONTHLY_LIMIT = 40` sebagai default fallback (jangan dihapus; tes lama merujuknya).
6. **`LeaveContextService`** (G9/G14/G37).
7. **API G14:** `GET /api/v1/leave-requests/context`. **G37 web:** `GET /leave-requests/context`.
8. **Enforcement lampiran & susulan** di `store` API dan web (G37).
9. **G9/G10:** perluas `ApprovalApiController::formatLeave()`/`formatOvertime()` + endpoint lampiran aman.
10. **G11/G15 API:** `GET /api/v1/overtime/estimate`, `POST /api/v1/overtime/{id}/cancel`, `POST /api/v1/overtime/{id}/remind`; perluas `OvertimeDto::make`.
11. **G39 web:** multi-karyawan, override, estimasi (`overtimes.estimate`), batal oleh HRD.
12. **G38:** `leave-requests.quotas.bulk-adjust`, tile hangus/carry over, pemilih periode, ledger.
13. **G64:** kolom kebijakan di `SettingController@storeLeaveType/updateLeaveType`, pratinjau dampak, aturan lembur + daftar shift di `schedule`.
14. **Terjemahan** (`lang/en.json`, file domain) → `php scripts/check-translations.php lang/en.json app resources/views`.
15. **Test seluruhnya** (§8), lalu gate penuh.

## 6. Spesifikasi per gap

### Kontrak umum `LeaveContextService` (BARU, `app/Services/LeaveContextService.php`)

Konstruktor: `__construct(private LeaveQuotaService $quota, private AttendancePunctualityService $punctuality)`.

| Method | Return |
|---|---|
| `forRequest(Employee $employee, string $leaveType, Carbon $start, Carbon $end, ?int $excludeLeaveId = null): array` | struktur "konteks" di bawah |
| `forLeave(LeaveRequest $leave): array` | sama, untuk pengajuan yang sudah ada (dipakai G9 & detail web), `excludeLeaveId = $leave->id` |
| `balanceBeforeAfter(Employee $e, string $leaveType, Carbon $start, int $days, bool $isPending): ?array` | `['before'=>int,'after'=>int,'total'=>int]` atau `null` bila bukan cuti tahunan |
| `teamOverlap(Employee $e, Carbon $start, Carbon $end, ?int $excludeLeaveId): array` | daftar rekan (lihat bawah) |
| `holidaysInRange(int $companyId, Carbon $start, Carbon $end): array` | `[['date'=>'2026-12-25','name'=>'Natal','is_joint_leave'=>false],…]` dari `Holiday` (tenant-scoped; `withoutCompanyScope()->where('company_id',…)` bila dipanggil dari queue) |
| `attachmentInfo(?LeaveType $type, int $days, ?string $path): array` | `['required'=>bool,'provided'=>bool,'min_days'=>?int]` |
| `history(Employee $e, int $limit = 5, ?int $excludeLeaveId = null): array` | `[['id'=>..,'leave_type'=>..,'start_date'=>..,'end_date'=>..,'days'=>..,'status'=>..],…]` |

Bentuk konteks (kunci stabil — dipakai mobile & web):
```json
{
  "leave_type": "annual",
  "start_date": "2026-11-24", "end_date": "2026-11-25",
  "working_days": 2,
  "balance": {"before": 8, "after": 6, "total": 12, "is_annual": true},
  "holidays": [{"date": "2026-12-25", "name": "Hari Natal", "is_joint_leave": false}],
  "team_overlap": {
    "capacity": 2, "count": 1, "is_over_capacity": false,
    "members": [{"employee_id": 14, "name": "Budi", "start_date": "2026-11-24", "end_date": "2026-11-24", "status": "approved"}]
  },
  "attachment": {"required": false, "provided": false, "min_days": null},
  "min_notice": {"days": 0, "satisfied": true},
  "is_backdated": false,
  "history": []
}
```
Aturan:
- `working_days` = `AttendancePunctualityService::workDaysBetween(...)` (satu-satunya sumber; **jangan** menghitung ulang).
- `balance`: hanya untuk jenis tahunan (`LeaveRequest::isAnnualLeaveType($leaveType)`); selain itu `balance: null`. `before` = `calculateBalance($e, $start->year)['effective_balance']` **tanpa** pengajuan ini bila `$excludeLeaveId` terisi (kurangi `pending_days` milik pengajuan itu); `after = before - working_days` (boleh negatif → UI menampilkan peringatan).
- `team_overlap`: karyawan **department yang sama** (`department_id` sama), **perusahaan yang sama** (otomatis lewat `CompanyScope`), status pengajuan `pending` atau `approved`, rentang bersinggungan, bukan diri sendiri. `capacity` dari `leave_types.team_capacity` (nullable). `count` = jumlah **orang unik** yang bentrok pada hari yang paling padat dalam rentang; `is_over_capacity = capacity !== null && count + 1 > capacity`. Yang dikirim ke klien **hanya** nama, tanggal, status — **tanpa alasan, tanpa jenis cuti sakit** (privasi: untuk `sick` tampilkan jenis `"izin"`).
- `min_notice`: `leave_types.min_notice_days` vs selisih hari `today → start` (hari kalender). Bukan blokir keras untuk HRD; blokir untuk karyawan self-service (lihat G37).
- Semua tanggal ISO `Y-m-d`.

### Kontrak umum `OvertimeEstimateService` (BARU)

Konstruktor tanpa dependensi layanan lain. Method:

| Method | Return |
|---|---|
| `monthlyLimit(?int $companyId = null): int` | `OvertimeRule` perusahaan → `monthly_limit_hours`; fallback `OvertimeController::MONTHLY_LIMIT` (40) |
| `rule(?int $companyId): OvertimeRule` | baris `OvertimeRule` (atau instance default tak tersimpan bila belum ada) |
| `hourlyRate(Employee $e, Carbon $date): ?string` | `Money::round(Money::prorate($basic, $rule->multiplier, $rule->rate_divisor))` — `$basic` = `$e->getSalaryForPeriod($month,$year)?->basic_salary`; `null` bila gaji tidak ada |
| `estimate(Employee $e, Carbon $date, string|float $hours): array` | `['hours'=>'3.00','hourly_rate'=>'50000.00'|null,'estimated_pay'=>'150000.00'|null,'multiplier'=>'1.50']` — `estimated_pay = Money::mul(hourly_rate, hours)`; **float dilarang** |
| `monthSummary(Employee $e, int $year, int $month, ?int $excludeOvertimeId = null): array` | `['approved'=>12.0,'pending'=>2.5,'total'=>14.5,'limit'=>40,'remaining'=>25.5,'over_limit'=>false]` — jumlahkan `duration` status `approved` & `pending` (`cancelled`/`rejected` **tidak** dihitung) |
| `afterAdding(Employee $e, Carbon $date, float $hours, ?int $excludeId = null): array` | `monthSummary` + `total_after`, `over_limit_after` |

Konsistensi dengan yang ada: rumus lama `basic/173×1,5` dipertahankan **persis** sebagai default (`rate_divisor=173`, `multiplier=1.50`). Tingkat "jam ke-1 ×1,5, berikutnya ×2" (teks F4) belum ada di kode → **VERIFIKASI** dengan pemilik; **jangan** diterapkan bila belum diputuskan.

---

### G14 · Konteks form cuti (mobile) — FB-3b-G14

- **Migrasi:** tidak ada baru (memakai kolom G64).
- **Service:** `LeaveContextService::forRequest()`.
- **Controller:** `Api\LeaveRequestController@context` (BARU).
- **Route:** `routes/api.php`, di dalam grup `auth:sanctum`, dekat `leave-requests`:
  `Route::get('/leave-requests/context', [LeaveRequestController::class, 'context']);`
  **Letakkan SEBELUM** route berparameter `/leave-requests/{id}/cancel` (tidak bentrok karena beda metode, tetapi tetap urutkan). Tanpa `idempotent` (GET). Izin: user harus punya `resolveEmployee()`; role `company_admin`/`taiwan_account` sudah ditolak login mobile (G8).
- **Validasi** (`$request->validate`): `leave_type` `required|string|in:` daftar sama dengan `store` (`annual,sick,important,permission,izin,cuti_tahunan,cuti_sakit,cuti_penting,izin_khusus`; normalkan ke kode kanonik memakai `match` yang sama seperti `store()` — **ekstrak ke private method** `canonicalLeaveType()` bila perlu supaya satu sumber), `start_date` `required|date_format:Y-m-d`, `end_date` `required|date_format:Y-m-d|after_or_equal:start_date`.
- **Respons** (`sendSuccess`): objek konteks di atas. Contoh:
```json
{"success":true,"message":"OK","data":{"leave_type":"annual","working_days":2,"balance":{"before":8,"after":6,"total":12,"is_annual":true},"holidays":[],"team_overlap":{"capacity":null,"count":0,"is_over_capacity":false,"members":[]},"attachment":{"required":false,"provided":false,"min_days":null},"min_notice":{"days":0,"satisfied":true},"is_backdated":false,"history":[]}}
```
- **Policy:** hanya data milik user sendiri (employee dari token) — tidak ada parameter `employee_id`. Lintas tenant mustahil karena `resolveEmployee()` + `CompanyScope`.
- **Terjemahan:** pesan galat memakai kunci yang sudah ada; tambah `"Hari kerja"`/`"Rekan setim bentrok"` **hanya bila** dipakai di respons teks (kunci data tidak diterjemahkan).
- **Test** (`tests/Feature/Api/LeaveContextApiTest.php`): (a) sukses cuti tahunan → `balance.before/after` benar, `working_days` melewati akhir pekan & libur; (b) rekan departemen sama muncul, rekan **departemen lain** dan rekan **tenant lain** tidak muncul; (c) cuti `sick` rekan tampil sebagai jenis `izin`; (d) validasi `end_date < start_date` → 422; (e) tanpa token → 401; (f) role tanpa profil karyawan → 404.
- **UI:** F4 M-23/24 (`LeaveFormScreen` memanggil saat tanggal berubah; menggantikan hitung lokal).

### G37 · Cuti web: kalender tim, saldo, bentrok, surat dokter, susulan — FB-3b-G37

- **Migrasi `…100100_add_backdate_and_submitter_to_leave_requests_table.php`:** tabel `leave_requests` tambah
  - `submitted_by` `foreignId` nullable → `users`, `nullOnDelete()` (siapa yang mengajukan atas nama);
  - `is_backdated` `boolean` default `false`;
  - `backdate_reason` `text` nullable.
  Index: `index(['company_id','start_date'])` bila belum ada (VERIFIKASI `Schema::hasIndex`).
- **Model `LeaveRequest`:** tambah ke `$fillable`: `submitted_by`, `is_backdated`, `backdate_reason`; cast `is_backdated => boolean`; relasi `submitter(): BelongsTo` → `User::class, 'submitted_by'`.
- **Service:** `LeaveContextService` (+ penegakan di method baru `LeaveContextService::assertSubmittable(Employee, string $type, Carbon $start, Carbon $end, bool $hasAttachment, bool $isBackdated, string $channel): void` yang melempar `Illuminate\Validation\ValidationException` dengan kunci `attachment` / `start_date`). Aturan:
  1. **Wajib surat dokter:** bila `leave_types.requires_attachment = true` **dan** (`attachment_min_days IS NULL` **atau** `working_days > attachment_min_days`) dan tidak ada lampiran → galat `attachment` (`"Lampiran wajib untuk jenis cuti ini."`), kode API `attachment_required`. Migrasi data G64: set `attachment_min_days = 1` untuk jenis `sick` bawaan (sesuai mockup "Sakit > 1 hari"). **VERIFIKASI dengan pemilik** bahwa penegakan ini boleh aktif untuk mobile (sebelumnya tidak ditegakkan).
  2. **Minimal pengajuan:** `channel = 'self'` (karyawan) dan hari ke `start_date` < `min_notice_days` → galat `start_date` (`"Pengajuan minimal :days hari sebelum tanggal mulai."`). `channel = 'hr'` (atas nama) **tidak** diblokir.
  3. **Susulan:** `start_date` < hari ini hanya boleh bila `is_backdated=true` **dan** `channel='hr'` (HRD atas nama) dan `backdate_reason` terisi; karyawan self-service **tidak** boleh tanggal lampau (galat `start_date`). **VERIFIKASI:** saat ini kode tidak melarang tanggal lampau untuk karyawan — penegakan baru ini mengubah perilaku mobile; minta persetujuan pemilik, bila tidak setuju terapkan hanya untuk `channel='hr'` flag.
  4. **Berlaku untuk** (`applies_to`): `all|permanent|contract|probation` dicek terhadap `employees.employment_type` (VERIFIKASI nilai enum employment_type di `Employee`; nilai yang pasti dipakai kode: `permanent`, `internship`). Tidak cocok → galat `leave_type`.
- **Controller web:** `LeaveRequestController@store` (ubah): tambah `attachment` (`nullable|file|mimes:jpg,jpeg,png,pdf|max:5120`), `is_backdated` (`boolean`), `backdate_reason` (`required_if:is_backdated,1|nullable|string|max:500`); simpan lampiran **persis** seperti API (disk `public`, folder `leave_attachments`, nama `leave_{employee}_{time}_{random}.{ext}`); `submitted_by = $user->id` bila `$isHrdOrAdmin` dan `employee_id` ≠ employee milik user; panggil `assertSubmittable`. **Pitfall tenant:** aturan `exists:employees,id` **tidak** memakai global scope → ganti menjadi pengecekan `Employee::query()->whereKey($id)->exists()` (scope aktif) lalu `abort(404)`/galat validasi bila tidak ada; test lintas tenant wajib (§8).
- **Controller web (BARU method):** `LeaveRequestController@context` (JSON) untuk panel kanan form W-WKT-14 dan kartu ringkasan detail.
- **Route (`routes/web.php`)** — di grup `auth,portal`, **sebelum** `/leave-requests/{leaveRequest}` (karena wildcard):
  ```php
  Route::get('/leave-requests/context', [LeaveRequestController::class, 'context'])->name('leave-requests.context');
  ```
  Middleware: `role:super_admin,company_admin,manager_hrd` + `permission:manage_leave` (form atas nama) — untuk karyawan `employee` role tidak memakai web (portal). VERIFIKASI: route `leave-requests.*` lain (`index/create/store/show`) saat ini hanya dilindungi `auth,portal` + Policy; ikuti pola itu dengan `Gate::authorize('viewAny', LeaveRequest::class)` di `context`. Param `employee_id` (wajib untuk HRD) divalidasi lewat `Employee::findOrFail` (tenant-scoped → 404 lintas tenant).
- **Show:** `LeaveRequestController@show` (355) menambah ke view: `$context = $service->forLeave($leave)` (view dikerjakan F8b). `leaveHistory()` yang ada **tetap**.
- **Kalender tim:** `GET /leave-requests/team-calendar?month=YYYY-MM&department_id=` → JSON `[{date, members:[{employee_id,name,leave_type_label,status}]}]` — `LeaveRequestController@teamCalendar`, route name `leave-requests.team-calendar`, izin sama dengan `context`; hanya `pending|approved`; tenant otomatis. (Gunakan agregasi satu query, bukan loop per hari — hindari N+1.)
- **Hitung hari kerja rinci:** respons `context` menyertakan `working_days_detail`: `{"calendar_days":4,"weekend_days":1,"holiday_days":1,"working_days":2}` (turunan dari `Holiday` + akhir pekan; harus konsisten dengan `workDaysBetween`; test membandingkan keduanya).
- **API mobile:** `Api\LeaveRequestController@store` memanggil `assertSubmittable` dengan `channel='self'`; galat → 422 `sendError($msg, 422, ['attachment'=>[…]], 'attachment_required')`.
- **Audit:** `leave_requested` (sudah ada) ditambah `new_values.is_backdated`, `submitted_by`.
- **Terjemahan:** kunci baru di `lang/en.json`: `"Lampiran wajib untuk jenis cuti ini."`, `"Pengajuan minimal :days hari sebelum tanggal mulai."`, `"Pengajuan susulan hanya dapat dibuat oleh HRD atas nama karyawan."`, `"Alasan pengajuan susulan wajib diisi."`, `"Jenis cuti ini tidak berlaku untuk status kepegawaian karyawan."`.
- **Test:** `LeaveRequestContextEndpointTest` (HRD sukses; **admin tenant B → 404 untuk employee tenant A**; role `employee` → 403; `taiwan_account` boleh baca `context` tetapi **tidak** `store` → 403), `LeaveManagementTest` tambahan (lampiran wajib: sick 2 hari tanpa file → galat; dengan file → sukses; susulan HRD sukses, karyawan ditolak), `LeaveTypePolicyColumnsTest` (applies_to).
- **UI:** F8b W-WKT-10/11/14.

### G9 · Item approval cuti terstruktur (mobile + web) — FB-3b-G9

- **Migrasi:** tidak ada.
- **Service:** `LeaveContextService::forLeave()`.
- **Controller:** `Api\ApprovalApiController::formatLeave()` (ubah). **Pertahankan** semua kunci lama (`details.duration`, `details.quota` teks, `details.substitute`, `details.reason`, `details.conflict_warning`). Tambah di `details`:
```json
"details": {
  "duration": "3 hari kerja",
  "quota": "8 dari 12",
  "reason": "Acara keluarga",
  "substitute": null,
  "conflict_warning": "1 rekan departemen sama cuti pada 24 Nov",
  "balance": {"before": 8, "after": 5, "total": 12, "is_annual": true},
  "team_overlap": {"capacity": null, "count": 1, "is_over_capacity": false, "members": [{"employee_id": 14, "name": "Budi", "start_date": "2026-11-24", "end_date": "2026-11-24", "status": "approved"}]},
  "attachment": {"required": true, "provided": true, "url": "/api/v1/approvals/leave/42/attachment", "name": "surat-dokter.pdf"},
  "history": [{"id": 31, "leave_type": "annual", "start_date": "2026-08-10", "end_date": "2026-08-12", "days": 3, "status": "approved"}]
}
```
  `conflict_warning` diisi teks hanya bila `team_overlap.count > 0` (selain itu `null`). `attachment.url` bukan URL publik storage; selalu endpoint di bawah.
- **Endpoint lampiran aman (BARU):** `GET /api/v1/approvals/leave/{id}/attachment` → `Api\ApprovalApiController@leaveAttachment`. Route di `routes/api.php`, grup `auth:sanctum`, **tanpa** `idempotent`. Logika: `findRecord('leave',$id)` (tenant + DepartmentScope → null = 404), cek `ApprovalAuthorizationService::leaveApprovalDenialReason($user) === null` atau pemilik pengajuan; lalu `Storage::disk('public')->response($path)`; `attachment_path` kosong → 404. Tidak pernah membocorkan path.
- **Policy:** tidak berubah; memakai `leaveApprovalDenialReason`.
- **Kinerja:** `index()` memuat hingga 100 item → hindari N+1: `with('employee.department')`, hitung `team_overlap` dengan satu query per perusahaan untuk rentang total (di `LeaveContextService::forLeaves(Collection)` — opsional; bila terlalu rumit, batasi `history`/`team_overlap` hanya pada **detail** (`GET /approvals?id=` bila ada) — **VERIFIKASI** apakah mobile memanggil detail terpisah; kalau tidak, wajib batch).
- **Test** (`tests/Feature/Api/ApprovalItemContextTest.php`): saldo sebelum/sesudah benar; rekan bentrok hanya dept sama & tenant sama; lampiran: approver berhak → 200, role tanpa hak (`employee` lain) → 403, approver tenant lain → 404; kunci lama tetap ada (kompatibilitas).
- **UI:** F6 A-03; F8a W-SDM-04; F8b W-WKT-11.

### G10 · Item approval lembur terstruktur — FB-3b-G10

- **Service:** `OvertimeEstimateService::monthSummary()` + data absen.
- **Controller:** `ApprovalApiController::formatOvertime()` (ubah; kunci lama tetap). Tambah `details`:
```json
"details": {
  "duration": "3 jam", "reason": "Deploy rilis",
  "month": {"approved": 12.0, "pending": 2.5, "total_after": 17.5, "limit": 40, "over_limit": false},
  "attendance_out": {"state": "matched", "check_out": "19:34"},
  "limit_override": {"is_override": false, "reason": null},
  "assigned_by": {"name": "Rina", "role_label": "HRD"}
}
```
  `attendance_out.state`: `matched` (absen pulang ada dan ≥ `end_time` − toleransi 15 menit), `mismatch` (ada tetapi jauh lebih awal), `missing` (belum ada `Attendance.check_out` pada `overtime_date`). Kolom `attendances.check_out` (datetime) sudah ada. `month.total_after` termasuk lembur ini (pakai `afterAdding(..., excludeId: id)` bila item `pending`, jika sudah `approved` jangan menghitung ganda). `assigned_by` dari `overtimes.assigned_by` (G39), `null` bila lembur diajukan sendiri.
- **Test:** total bulan benar (hanya `approved`+`pending`; `cancelled`/`rejected` diabaikan); `over_limit` bila > batas perusahaan (set `overtime_rules.monthly_limit_hours=10`); status `missing/matched`; lintas tenant tidak mungkin (`findRecord`).
- **UI:** F6 A-04, F8a W-SDM-03.

### G11 · Estimasi upah lembur server — FB-3b-G11

- **Migrasi `…100200`:** `overtimes` tambah `hourly_rate` `decimal(15,2)` nullable, `estimated_pay` `decimal(15,2)` nullable (snapshot saat dibuat; **tidak** dipakai payroll — payroll tetap menghitung sendiri; kolom hanya tampilan).
- **Service:** `OvertimeEstimateService::estimate()`.
- **Controller:** `Api\OvertimeController@estimate` (BARU).
- **Route:** `routes/api.php`, `Route::get('/overtime/estimate', [OvertimeController::class, 'estimate']);` (taruh **sebelum** route `{id}` lembur lain).
- **Query:** `date` (`required|date_format:Y-m-d`), `start_time`, `end_time` (`required|date_format:H:i`).
- **Respons:**
```json
{"success":true,"message":"OK","data":{"duration":3.0,"hourly_rate":"50000.00","estimated_pay":"150000.00","is_estimate":true,"month":{"approved":12.0,"pending":2.5,"total_after":17.5,"limit":40,"over_limit_after":false}}}
```
  `hourly_rate`/`estimated_pay` = `null` bila karyawan tak punya gaji aktif → UI menyembunyikan baris estimasi. Jam selesai ≤ mulai di luar tengah malam → 422 (`Jam selesai lembur harus lebih besar dari jam mulai.` — teks lama, **dipakai tes**).
- **Perluasan `OvertimeDto::make`:** tambah `estimated_pay` (string|null), `can_cancel` (bool: `status==='pending'`), `cancelled_at` (ISO|null). `store()` mengisi `hourly_rate`/`estimated_pay` saat membuat. **VERIFIKASI** tes kontrak mobile (`tests/Feature/Api/MobileApiTest.php`, `LeaveOvertimePayrollApiTest.php`) — bila memakai `assertExactJson`, perbarui ekspektasi (sebut di laporan).
- **Privasi:** estimasi hanya untuk pemilik (karyawan sendiri) atau HRD web; **tidak** dikirim ke payload approver (G10).
- **Pitfall:** hapus `hourlyOvertimeRate()` float di `OvertimeController` dan arahkan view `show` ke service (variabel view `estimatedRate` tetap ada nama sama agar view tak berubah — VERIFIKASI nama variabel di `overtimes/show.blade.php`).
- **Test** (`OvertimeEstimateServiceTest`): `basic 8.650.000 → rate = 8650000*1.5/173 = 75000.00`; 3 jam = `225000.00`; tidak ada gaji → `null`; Money presisi (tidak ada `float`); batas 40 jam per perusahaan.
- **UI:** F4 M-28/29/30, F8b W-WKT-16.

### G15 · Batalkan lembur + "Ingatkan GM" — FB-3b-G15

- **Migrasi `…100200`:** `overtimes` tambah `cancelled_at` timestamp nullable, `cancelled_by` `foreignId` nullable → `users` `nullOnDelete()`, `last_reminded_at` timestamp nullable. Status baru **`cancelled`** (kolom `status` bertipe string — tanpa perubahan skema).
- **Model `Overtime`:** `$fillable` tambah `cancelled_at, cancelled_by, last_reminded_at`; cast datetime; scope `scopeCountable($q)` = `whereIn('status',['approved','pending'])` (dipakai `monthSummary`). **Audit seluruh query status lembur**: `grep -rn "'pending'\|'approved'" app/Http/Controllers/OvertimeController.php app/Services app/Exports` — pastikan `cancelled` tidak ikut dihitung di total/payroll (payroll memakai `approved` saja → aman; verifikasi `PayrollService` baris ~498).
- **Controller API (BARU method):**
  - `Api\OvertimeController@cancel(Request $request, int|string $id)` — `POST /api/v1/overtime/{id}/cancel`, `->middleware('idempotent')`. Hanya pemilik (`overtime.employee_id === user->resolveEmployee()->id`) dan `status === 'pending'` (selain itu 422 `sendError(__('Lembur yang sudah diputuskan tidak dapat dibatalkan.'), 422, null, 'already_decided')`). Set `status='cancelled'`, `cancelled_at=now()`, `cancelled_by=user->id`; `AuditLog` aksi `overtime_cancelled`; respons `OvertimeDto::make`. Pakai `DB::transaction` + `lockForUpdate()` (seperti `OvertimeApprovalService::lockPending`) supaya tidak balapan dengan keputusan GM.
  - `Api\OvertimeController@remind` — `POST /api/v1/overtime/{id}/remind`, `->middleware('throttle:6,1')` (tanpa `idempotent`). Syarat: pemilik, `status==='pending'`. **Batas laju:** `last_reminded_at` null atau ≥ 6 jam lalu; bila tidak → 429 `sendError(__('Pengingat sudah dikirim. Coba lagi nanti.'), 429, ['retry_after_minutes'=>N], 'remind_too_soon')`. Sukses → set `last_reminded_at=now()`, kirim notifikasi (di bawah), `AuditLog` `overtime_reminded`, respons `{"reminded_at":"…ISO…"}`.
- **Penerima pengingat:** method baru `ApprovalPushService::notifyOvertimeReminder(Overtime $overtime): int` (BARU). **Hanya** user dengan `company_id === $overtime->company_id` (strict; **jangan** memakai `approversWithToken` karena ia menyertakan `company_id` NULL → akan menembus tenant) dan `status='active'` dan `isGeneralManager()` (role `manager_hrd` atau posisi "General Manager"/"Assiten Manager") dan `ApprovalAuthorizationService::overtimeApprovalDenialReason($u) === null`. Per penerima: `UserNotificationService::record($u, 'overtime-remind-'.$overtime->id, 'approval', $title, $body, ['url'=>…,'data'=>['screen'=>'persetujuan','type'=>'overtime','id'=>$overtime->id]])` + `SendPushNotificationJob::dispatch(...)` bila ada `push_token`, teks per `UserLocale::of($u)`. Tidak membocorkan alasan lembur di push bila penerima menyalakan "sembunyikan isi" (G13, FB-1) — **VERIFIKASI** nama kolom preferensi di `users.notification_preferences` setelah FB-1.
- **Web (HRD):** `OvertimeController@cancel` — `POST /overtimes/{overtime}/cancel`, nama `overtimes.cancel`, middleware grup `role:super_admin,company_admin,manager_hrd` + `permission:manage_overtime`; hanya `pending`; `AuditLog`; redirect back + flash `overtimes.cancelled_success`.
- **Approve/reject lembur `cancelled`:** `lockPending` sudah menolak non-pending; pastikan pesan: tambahkan cabang `cancelled` di `ApprovalApiController::alreadyDecidedMessage()` → `__('Pengajuan lembur ini sudah dibatalkan oleh pemohon.')` (VERIFIKASI isi method di baris 375).
- **Terjemahan:** `overtimes.status_cancelled`, `overtimes.cancelled_success`, kunci JSON di atas, `"Pengingat Lembur"`, `":name mengingatkan: pengajuan lembur menunggu keputusan Anda."`.
- **Test** (`OvertimeCancelRemindApiTest`): pemilik batalkan pending → 200 & `status=cancelled`; batalkan milik orang lain → 404/403; batalkan yang sudah `approved` → 422; **GM tenant lain tidak menerima notifikasi** (cek `user_notifications`); `remind` dua kali berturut → kedua 429; `remind` oleh non-pemilik → 403/404; `employee` role tanpa hak approve tidak menerima notifikasi; lembur `cancelled` tidak dihitung di total bulan; GM mencoba `approve` lembur `cancelled` → 422/409.
- **UI:** F4 M-30.

### G39 · Lembur web multi-karyawan, estimasi, override — FB-3b-G39

- **Migrasi `…100200`:** `overtimes` tambah `limit_override` boolean default false, `limit_override_reason` text nullable, `limit_override_by` `foreignId` nullable → `users` `nullOnDelete()`, `assigned_by` `foreignId` nullable → `users` `nullOnDelete()` (pembuat penugasan), `supervisor_employee_id` `foreignId` nullable → `employees` `nullOnDelete()` (atasan pemberi tugas — informasi saja, **bukan** pemutus).
- **Model `Overtime`:** fillable + relasi `assigner()`, `supervisor()`.
- **Service:** `OvertimeEstimateService::afterAdding()`; method baru `OvertimeEstimateService::createAssignments(User $actor, array $employeeIds, array $data): Collection` (membungkus `DB::transaction`, satu `Overtime` per karyawan, isi `duration/hourly_rate/estimated_pay/assigned_by`, audit `overtime_created` per baris — pertahankan format audit & push yang ada di `OvertimeController@store`).
- **Controller:** `OvertimeController@store` (ubah, kompatibel mundur: terima `employee_id` **atau** `employee_ids[]`). Validasi:
  ```php
  'employee_ids' => ['required_without:employee_id','array','min:1','max:20'],
  'employee_ids.*' => ['integer'],
  'employee_id' => ['required_without:employee_ids','integer'],
  'overtime_date' => ['required','date'],
  'start_time' => ['required','date_format:H:i'],
  'end_time' => ['required','date_format:H:i'],
  'reason' => ['required','string','max:500'],
  'supervisor_employee_id' => ['nullable','integer'],
  'limit_override' => ['sometimes','boolean'],
  'limit_override_reason' => ['required_if:limit_override,1','nullable','string','min:5','max:500'],
  ```
  Setelah validasi: ambil `Employee::query()->whereIn('id',$ids)->get()` (scope tenant aktif) dan **bandingkan jumlah** — bila kurang → `abort(404)` (id tenant lain). **Dilarang** `Rule::exists('employees','id')` (melewati global scope). Internship dikecualikan (sudah ada). Untuk tiap karyawan hitung `afterAdding`; bila `over_limit_after` dan `limit_override` tidak dicentang → galat per field `employee_ids` berisi nama karyawan yang melewati batas dan kode `limit_override_reason` wajib; bila override dicentang simpan `limit_override=true`, alasan, `limit_override_by`. Lembur tetap `pending` dan **tetap diputus GM/Management** (override ≠ persetujuan). Hanya `manage_overtime` (sudah di route) yang bisa override.
- **Controller (BARU):** `OvertimeController@estimate` (web JSON).
- **Route (`routes/web.php`)** dalam grup `role:super_admin,company_admin,manager_hrd` + `permission:manage_overtime` (sekitar baris 318): `Route::get('/overtimes/estimate', [OvertimeController::class,'estimate'])->name('overtimes.estimate');` **sebelum** `/overtimes/{overtime}`. Query: `employee_ids[]`, `date`, `start_time`, `end_time`. Respons: `{"data":[{"employee_id":14,"name":"Budi","duration":3.0,"hourly_rate":"50000.00","estimated_pay":"150000.00","month":{...,"total_after":17.5,"limit":40,"over_limit_after":false}}]}`.
- **Policy:** `OvertimePolicy::create` tidak berubah (Taiwan read-only → 403). Tambahkan `OvertimePolicy::override(User $user)`: sama dengan `create` (VERIFIKASI: perlu? bila tidak, abaikan; jangan menambah izin baru).
- **Index (W-WKT-15):** `OvertimeController@index` sudah menghitung total & `over_limit`; ganti konstanta ke `OvertimeEstimateService::monthlyLimit()`; tambahkan `estimated_pay` hanya dalam kolom untuk peran dengan `view_payroll`? — **VERIFIKASI** dengan pemilik apakah HRD melihat estimasi upah di daftar (data gaji sensitif; default: **hanya di form**, tidak di daftar).
- **Test** (`OvertimeMultiEmployeeTest`): 3 karyawan → 3 baris `pending` + 3 audit; salah satu lewat batas tanpa override → 422 dan **tidak ada** baris tersimpan (atomik); dengan override + alasan → tersimpan `limit_override=true`; id karyawan **tenant lain** → 404 dan tidak ada baris; role `employee`/`taiwan_account` → 403; internship ditolak; `estimate` hanya memuat karyawan tenant sendiri.
- **UI:** F8b W-WKT-15/16.

### G38 · Kuota cuti: hangus/carry over, massal, periode, ledger — FB-3b-G38

- **Migrasi `…100400`:** `leave_quota_adjustments` tambah `type` `string(20)` default `'manual'` (`manual|bulk|carry_over|expired`), `balance_after` `smallInteger` nullable, `year` `unsignedSmallInteger` nullable (denormal untuk filter). Isi balik `year` dari `leave_quotas.year` lewat `DB::statement`/query builder join di migrasi.
- **Model `LeaveQuotaAdjustment`:** fillable `type, balance_after, year`.
- **Service `LeaveQuotaService`** (tambah, jangan ubah yang lama):
  - `expiringSummary(int $year, int $withinDays = 30, ?int $departmentId = null): array` → `{"expiring_soon_count":4,"expiring_soon_days":12,"carry_over_active_count":9,"carry_over_days":31}` — data dari `calculateBalance()` (`expires_at`, `carry_in_days`). Satu query dengan `getEmployeesQuotaSummary` (hindari N+1; **VERIFIKASI** biaya: `calculateBalance` per karyawan — batasi dengan paginasi/`chunk` atau cache 5 menit).
  - `bulkAdjust(array $employeeIds, int $year, int $amount, string $reason, User $actor): array` → membungkus `adjustQuota()` dalam **satu** `DB::transaction`; semua-atau-tidak-sama-sekali; tiap baris `type='bulk'`.
  - `ledger(Employee $e, int $year): Collection` → semua `LeaveQuotaAdjustment` + baris turunan `carry_over` (dari `carry_in_days`) berurut tanggal.
- **Controller (`LeaveRequestController`):**
  - `quotas()` ubah: terima `year` (pemilih periode: validasi `integer|min:2020|max:2035`), tambahkan `$expiring = $service->expiringSummary(...)` ke view.
  - `bulkAdjustQuota(Request)` BARU. Validasi: `employee_ids` `required|array|min:1|max:200`, `employee_ids.*` `integer`, `year` `required|integer|min:2020|max:2035`, `amount` `required|integer|between:-30,30|not_in:0`, `reason` `required|string|min:3|max:255`. Verifikasi jumlah `Employee::whereIn(...)` = jumlah id (scope tenant) → kurang = 404. `Gate::authorize('manageQuota', LeaveRequest::class)`.
  - `quotaDetail()` ubah: sertakan `ledger` lengkap.
- **Route:** `routes/web.php` di grup `role:super_admin,company_admin,manager_hrd` + `permission:manage_leave` (dekat baris 302): `Route::post('/leave-requests/quotas/bulk-adjust', [LeaveRequestController::class,'bulkAdjustQuota'])->name('leave-requests.quotas.bulk-adjust');` — taruh **sebelum** `/leave-requests/quotas/{employee}/adjust`.
- **Audit:** aksi `leave_quota_bulk_adjusted` (`new_values`: `employee_count, year, amount, reason`).
- **Bukan persetujuan massal:** ini penyesuaian data oleh HRD, diizinkan (FB-00 §5 G38).
- **Terjemahan:** `leave.quota_bulk_adjusted_success`, `"Pilih minimal satu karyawan."`.
- **Test** (`LeaveQuotaBulkAdjustTest`): sukses N karyawan → N adjustments `type='bulk'`; saldo akan negatif untuk salah satu → seluruh transaksi dibatalkan (galat server, **tidak ada** yang berubah); id tenant lain → 404; `employee` → 403; `taiwan_account` → 403; `expiringSummary` menghitung hanya karyawan tenant sendiri.
- **UI:** F8b W-WKT-12/13.

### G64 · Kebijakan cuti + aturan lembur + daftar shift — FB-3b-G64

- **Migrasi `…100000`:** `leave_types` tambah
  - `min_notice_days` `unsignedSmallInteger` default 0,
  - `applies_to` `string(20)` default `'all'` (`all|permanent|contract|probation`),
  - `attachment_min_days` `unsignedSmallInteger` nullable (lampiran wajib bila durasi > N hari kerja; `null` = selalu bila `requires_attachment`).
  Data: `sick` bawaan → `attachment_min_days=1` (semua perusahaan; `DB::table('leave_types')->where('code','sick')->update(...)` per `company_id`).
- **Migrasi `…100300` (tabel BARU `overtime_rules`):**
  ```php
  Schema::create('overtime_rules', function (Blueprint $table) {
      $table->id();
      $table->foreignId('company_id')->constrained('companies')->cascadeOnDelete();
      $table->unsignedSmallInteger('monthly_limit_hours')->default(40);
      $table->unsignedSmallInteger('rate_divisor')->default(173);
      $table->decimal('multiplier', 4, 2)->default(1.50);
      $table->boolean('require_reason')->default(true);
      $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
      $table->timestamps();
      $table->unique('company_id');
  });
  ```
  Isi baris default (40/173/1.50) untuk setiap perusahaan yang ada (`DB::table('companies')->pluck('id')`). `down()`: `dropIfExists`.
- **Model `OvertimeRule`** (BARU): `use BelongsToCompany`; `$fillable = ['company_id','monthly_limit_hours','rate_divisor','multiplier','require_reason','updated_by']`; casts `multiplier => 'decimal:2'`; `public static function forCompany(?int $companyId): self` → `firstOrCreate` default (lewat `withoutCompanyScope()`). **Perusahaan baru:** panggil `OvertimeRule::forCompany($company->id)` di tempat `StandardLeaveSettings` dipanggil saat membuat perusahaan (`CompanyController@store` — VERIFIKASI nama method; tambah satu baris, jangan merombak).
- **`LeaveType` model:** fillable `min_notice_days, applies_to, attachment_min_days`; cast integer.
- **`StandardLeaveSettings::leaveTypeDefinitions()`:** tambahkan 3 kunci di tiap definisi (default `0`, `'all'`, `null`; `sick` = `1`). Cek `grep -n "StandardLeaveSettings" -r app database tests` dan pastikan tes yang membandingkan struktur diperbarui.
- **Controller `SettingController`:** `storeLeaveType` (398) & `updateLeaveType` (455) — tambah validasi
  ```php
  'min_notice_days' => ['nullable','integer','min:0','max:60'],
  'applies_to' => ['nullable','in:all,permanent,contract,probation'],
  'attachment_min_days' => ['nullable','integer','min:1','max:30'],
  ```
  dan masukkan ke `LeaveType::create/update` serta daftar kunci audit (`array_keys` di baris ~476). Tetap dijaga `authorizeCompanyPolicy()` (company_admin/super_admin) — jangan melonggarkan.
- **Pratinjau dampak:** `GET /settings/leave-policy/{leaveType}/impact` (BARU) → `SettingController@leaveTypeImpact` → JSON `{"pending_requests":3,"employees_affected":12,"will_block_pending":0}` (jumlah `LeaveRequest` `pending` dengan `leave_type = $leaveType->code` di tenant, dan jumlah karyawan yang `applies_to` baru tidak cocok). Route name `settings.leave-policy.impact`, grup/middleware sama dengan `settings.leave-policy.update` (VERIFIKASI grup di `routes/web.php` baris ~523); **route kebijakan tidak memakai `permission:` terpisah — ikuti `authorizeCompanyPolicy`**. Tenant: route-model binding `LeaveType` ber-scope → tenant lain 404.
- **Aturan lembur (W-ADM-10):** `SettingController@schedule` tambah ke view `$overtimeRule = OvertimeRule::forCompany($companyId)` dan `$shifts = Shift::query()->where('is_active', true)->orderBy('start_time')->get(['id','name','code','start_time','end_time','tolerance_minutes','color_key','is_default'])` (kolom sudah dikonfirmasi di `Shift::$fillable`). `SettingController@updateSchedule` tambah validasi `overtime.monthly_limit_hours` (`integer|min:1|max:200`), `overtime.multiplier` (`numeric|min:1|max:4`), `overtime.rate_divisor` (`integer|min:100|max:250`), `overtime.require_reason` (`boolean`) — hanya bila kunci `overtime` dikirim (supaya tes jadwal lama tetap lulus); simpan ke `OvertimeRule`; audit `overtime_rule_updated`.
- **Tidak ada tahap persetujuan kustom:** kolom/field "pemutus lembur" **tidak** ditambahkan (alur satu keputusan, `ApprovalSetting` yang ada cukup).
- **Test:** `LeaveTypePolicyColumnsTest` (company_admin menyimpan kolom baru; `manager_hrd` → 403 bila route policy menolaknya — ikuti perilaku saat ini di `LeavePolicySettingsTest`; admin tenant B mengubah `leaveType` tenant A → 404); `OvertimeRuleSettingsTest` (ubah batas → `monthlyLimit()` berubah, payroll evaluasi memakai batas baru; tenant lain tidak terpengaruh; `employee` → 403).
- **UI:** F8e W-ADM-09/10 (juga W-WKT-12 tautan "Atur kebijakan").

## 7. Potongan kode

**Ekspektasi Money (G11)** — `app/Services/OvertimeEstimateService.php` (kerangka; isi lengkap oleh agen):
```php
<?php

namespace App\Services;

use App\Models\Employee;
use App\Models\Overtime;
use App\Models\OvertimeRule;
use App\Support\Money;
use Carbon\Carbon;

class OvertimeEstimateService
{
    public function monthlyLimit(?int $companyId = null): int
    {
        return (int) $this->rule($companyId)->monthly_limit_hours;
    }

    public function rule(?int $companyId): OvertimeRule
    {
        return OvertimeRule::forCompany($companyId);
    }

    public function hourlyRate(Employee $employee, Carbon $date): ?string
    {
        $basic = $employee->getSalaryForPeriod((int) $date->month, (int) $date->year)?->basic_salary;
        if ($basic === null) {
            return null;
        }
        $rule = $this->rule($employee->company_id);

        return Money::round(Money::prorate($basic, (string) $rule->multiplier, (string) $rule->rate_divisor));
    }

    /** @return array{hours:string,hourly_rate:?string,estimated_pay:?string,multiplier:string} */
    public function estimate(Employee $employee, Carbon $date, string|float $hours): array
    {
        $rate = $this->hourlyRate($employee, $date);

        return [
            'hours' => number_format((float) $hours, 2, '.', ''),
            'hourly_rate' => $rate,
            'estimated_pay' => $rate === null ? null : Money::round(Money::mul($rate, (string) $hours)),
            'multiplier' => (string) $this->rule($employee->company_id)->multiplier,
        ];
    }
}
```
VERIFIKASI semantik `Money::prorate($amount,$multiplier,$divisor)` = `amount × multiplier ÷ divisor` dengan `sed -n 59,82p app/Support/Money.php` sebelum memakai; bila beda, pakai `Money::mul` lalu pembagian bcmath yang tersedia.

**Cek lintas tenant pada daftar id (G39/G38)**:
```php
$employees = Employee::query()->whereIn('id', $validated['employee_ids'])->get();
abort_if($employees->count() !== count(array_unique($validated['employee_ids'])), 404);
```

**Route (urutan penting):**
```php
// routes/web.php (grup manage_overtime)
Route::get('/overtimes/estimate', [OvertimeController::class, 'estimate'])->name('overtimes.estimate');
Route::post('/overtimes/{overtime}/cancel', [OvertimeController::class, 'cancel'])->name('overtimes.cancel');
// routes/api.php (grup auth:sanctum)
Route::get('/leave-requests/context', [LeaveRequestController::class, 'context']);
Route::get('/overtime/estimate', [OvertimeController::class, 'estimate']);
Route::post('/overtime/{id}/cancel', [OvertimeController::class, 'cancel'])->middleware('idempotent');
Route::post('/overtime/{id}/remind', [OvertimeController::class, 'remind'])->middleware('throttle:6,1');
Route::get('/approvals/leave/{id}/attachment', [ApprovalApiController::class, 'leaveAttachment']);
```
Pastikan `use App\Http\Controllers\Api\OvertimeController;` dan `LeaveRequestController` sudah ada di `routes/api.php` (ada).

## 8. Cek lulus

1. `php artisan migrate:fresh --seed` sukses; `php artisan migrate:rollback --step=5` lalu `migrate` sukses (down() benar).
2. `grep -rn "float" app/Services/OvertimeEstimateService.php` tidak menemukan perhitungan uang `float` (hanya format tampilan).
3. `grep -rn "MONTHLY_LIMIT" app` → hanya konstanta default dan pemakaian lewat service.
4. Setiap gap punya ≥ 1 test sukses, ≥ 1 test **lintas tenant** (404/403) dan ≥ 1 test **role dilarang** (403) — lihat §6; periksa dengan `php artisan test --compact --filter="LeaveContext|OvertimeEstimate|OvertimeCancel|OvertimeMulti|LeaveQuotaBulk|LeaveTypePolicy|OvertimeRule|ApprovalItemContext"`.
5. Test lama tetap hijau: `LeaveManagementTest`, `LeaveQuotaManagementTest`, `LeaveWorkingDaysDurationTest`, `OvertimeManagementTest`, `LeavePolicySettingsTest`, `ApprovalApiTest`, `LeaveOvertimePayrollApiTest`, `TenantIsolationTest`, `RouteAuthorizationMatrixTest` (daftarkan route baru bila matriks itu mewajibkan — VERIFIKASI).
6. Gate penuh (`vendor/bin/pint --test`, `phpstan`, `php artisan test --compact`, `php scripts/check-translations.php lang/en.json app resources/views`) hijau (kecuali `test_preview_valid_xlsx_file` bawaan).
7. Manual (tinker/HTTP): `GET /api/v1/leave-requests/context?...` dengan token karyawan → bentuk JSON §6 G14.

## 9. Commit

Tanpa `Co-Authored-By`; tanpa push/merge. Contoh (Conventional Commits, Inggris):
1. `feat(leave): add policy columns, backdate fields and leave context service` (langkah 1,6,7,8; G14, G37, G64 cuti)
2. `feat(approvals): expose structured leave and overtime context in approval items` (G9, G10)
3. `feat(overtime): server-side pay estimate, overtime rules and monthly limit service` (G11, G64 lembur)
4. `feat(overtime): cancel and remind GM endpoints` (G15)
5. `feat(overtime): multi-employee assignment with limit override` (G39)
6. `feat(leave): bulk quota adjustment, expiring summary and full ledger` (G38)
7. `test: cover tenant isolation and role denials for leave/overtime` (bila test dipisah)

## 10. Pitfalls

1. **Validasi `exists:` melewati tenant scope.** Jangan pakai `exists:employees,id` / `Rule::exists` untuk id karyawan; pakai query model ber-scope (§7). (Kode web `LeaveRequestController@store` saat ini memakai `exists:` — ganti.)
2. **`ApprovalPushService::approversWithToken` menyertakan `company_id` NULL** → untuk pengingat GM tulis query sendiri dengan `company_id` sama persis.
3. **Float untuk uang dilarang.** Semua estimasi lewat `App\Support\Money`; JSON mengirim string desimal `"150000.00"`.
4. **Status `cancelled`** harus dikecualikan dari total jam, payroll, dan evaluasi batas 40 jam. Cek semua `where('status', ...)` lembur.
5. **Jangan mengubah kunci lama** respons `/approvals` dan `/overtime` (mobile lama memakainya); hanya menambah.
6. **Wajib surat dokter & tanggal lampau (G37)** mengubah perilaku mobile yang sudah rilis → minta konfirmasi pemilik (VERIFIKASI) sebelum mengaktifkan; sediakan flag via kolom `attachment_min_days`/`requires_attachment` agar dapat dimatikan per perusahaan.
7. **`team_capacity` null** = tak ada batas; jangan menganggap 0.
8. **N+1** pada `/approvals` (hingga 100 item): hitung bentrok/total bulan secara batch atau batasi ke detail.
9. **Privasi rekan setim:** jangan kirim alasan/jenis sakit rekan; hanya nama + tanggal.
10. **Tidak ada setujui massal, tidak ada tahap baru.** Override batas lembur hanya mencatat alasan; keputusan tetap GM/Management. Endpoint lama `approvals.batch-overtimes` **jangan diperluas** (FB-00 §6 no. 8).
11. **Urutan route:** `/leave-requests/context`, `/leave-requests/team-calendar`, `/leave-requests/quotas/bulk-adjust`, `/overtimes/estimate` harus sebelum route ber-wildcard `/{leaveRequest}`/`/{overtime}`.
12. **Tes lama bergantung teks** (`Alasan pengajuan cuti wajib diisi.`, `Jam selesai lembur harus lebih besar dari jam mulai.`) — jangan ubah teksnya.
13. **VERIFIKASI ringkas (kumpulkan di laporan):** (a) penegakan lampiran sakit & larangan tanggal lampau untuk mobile; (b) tarif lembur bertingkat (×1,5 lalu ×2) belum ada di kode; (c) estimasi upah di daftar lembur HRD; (d) tabel `approval_decisions` dari FB-3a; (e) enum `employment_type` untuk `applies_to`; (f) lokasi `LeaveRequestDto`; (g) kontrak tes mobile (`assertExactJson`); (h) nama method pembuatan perusahaan untuk seed `OvertimeRule`.
