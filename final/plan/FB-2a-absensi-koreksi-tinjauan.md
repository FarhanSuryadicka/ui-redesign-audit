# FB-2a · Backend — Absensi: koreksi, tinjauan, kunci rekap, evaluasi, wajah, ekspor, detail

> Gap: **G4, G29, G30, G31, G32, G33, G34, G40** (keputusan: semua BANGUN; sub-item yang TIDAK dibangun: G32 "terima massal" NANTI, G29 "deteksi mirip karyawan lain" NANTI, G34 "tanda tangan SP digital" NANTI — lihat `FB-00-triase-gap.md` §4).
> Wajib baca dulu: `plan/00-aturan-dan-cara-kerja.md` dan `plan/FB-00-triase-gap.md` §3 (konvensi kode, gate, git). Semua konvensi di sana **tidak diulang** di sini.
> Repo kerja: `C:\PROJECT\External\System HR\web\` (branch `redesign/ui-v2`). Dilarang menyentuh `mobile\`, `face-service\`, mockup.

---

## 1. Tujuan

Membangun sisi server untuk layar yang sebelumnya "USULAN / jangan dibangun":

| Gap | Hasil akhir |
|---|---|
| **G31** | Pengajuan **koreksi absen** (model `AttendanceCorrection`, service, route web + API mobile), satu pemutus, sesuaikan jam, batas **3 koreksi/karyawan/bulan**, hasilnya masuk payroll **bulan berikut**. |
| **G4** | Sisi approver: item koreksi + antrean "absen perlu ditinjau" tersedia sebagai data terstruktur (service + API) supaya inbox (FB-3a) dan layar A-xx/W-SDM-03 bisa menampilkannya. **FB-3a menyambungkan ke inbox `/approvals`** — fase ini hanya menyediakan service/endpoint dasar. |
| **G32** | Antrean tinjauan: `?review=1`, KPI (di luar area / wajah rendah / waktu tinjau), aturan otomatis penandaan, label "terlambat ditinjau", alert gagal sinkron face-service. **Tanpa** "terima massal". |
| **G33** | Kunci / buka-kunci rekap bulanan (diaudit) + sumber legenda matriks tunggal. |
| **G34** | Evaluasi keterlambatan: Teguran/SP (catatan + PDF cetak), pola hari/jam, tenggat keputusan, "Ubah keputusan". **Tanpa** tanda tangan digital. |
| **G40** | Detail absen: minta klarifikasi dari web, peta, riwayat 30 hari, foto per tanggal. |
| **G29** | Skor wajah per pose, konsistensi, anti-spoof, saran minta ulang; foto absen per tanggal. **Tanpa** "mirip karyawan lain". Plus **perbaikan isolasi tenant** pendaftaran wajah. |
| **G30** | Ekspor absen per karyawan. |

Keputusan pemilik yang berlaku: pulang lebih awal **boleh** (jangan menandainya sebagai pelanggaran/tinjauan); koreksi diputuskan **satu pemutus** (General Manager / Asisten GM / Management), tanpa tahap Finance, tanpa persetujuan atasan langsung, **tanpa setujui massal**.

## 2. Prasyarat

1. F0, F1 selesai; **FB-1 selesai** (butuh `users.locale`, layanan notifikasi, dan konvensi `config/product.php`).
2. `git status` bersih di `web\`, branch `redesign/ui-v2`.
3. Gate hijau sebelum mulai: `vendor/bin/pint --test`, `vendor/bin/phpstan analyse --memory-limit=2G --no-progress`, `php artisan test --compact` (kegagalan `test_preview_valid_xlsx_file` = bawaan).
4. Setelah fase ini, **FB-3a** harus dijalankan untuk menyambungkan `attendance_correction` ke inbox + riwayat keputusan terpadu (`ApprovalSetting` request_type `attendance_correction`). Fase ini memakai "hook" bernama jelas (§6.G31) sehingga FB-3a tidak perlu mengubah domain koreksi.

## 3. File wajib dibaca (semua sudah diperiksa; baca ulang bagian yang disebut)

| File | Yang dicari |
|---|---|
| `web/app/Http/Controllers/AttendanceController.php` | `index()` (±36–236: `$reviewQueue`, `reviewQueueTotal`), `show()` (±239), `review()` (±253: `Gate::authorize('decide', Attendance::class)`, audit `attendance_review_*`), `export()` (±286, CSV stream), `evaluation()` (±370), `matrix()` (±445–540: kode sel `h t c s a w`), `adjustEvaluation()` / `finalizeEvaluation()` (±600+) |
| `web/app/Services/LeaveService.php` | `adjustLateEvaluation()` (±147), `finalizeAttendancePeriod()` (±201, status `pending_review/approved_deduction/waived/payroll_penalty/recorded_only`, `makeup_*`) |
| `web/app/Services/AttendancePunctualityService.php` | `classify()`, `lateMinutesAfterTolerance()`, `lateMinutesFromStart()`, `excessLateMinutesAfterPermission()`, `shiftForEmployeeDate()`, `workDaysBetween()`, `holidayDates()` |
| `web/app/Services/AttendanceRecapService.php` | `build()` (±39), `buildEmployeeRow()` (±115) — rekap bulanan |
| `web/app/Http/Controllers/AttendanceRecapController.php` | `index/export/exportDetail` |
| `web/app/Http/Controllers/Api/AttendanceApiController.php` | `storeAttendance` (variabel `$reviewStatus`, baris ±343, ±565, ±585 — aturan penandaan "pending" yang ada), `sendClarification` (±704, alur klarifikasi karyawan), `formatAttendanceDto` |
| `web/app/Http/Controllers/FaceEnrollmentController.php` | `index/show/getPhoto/approve/reject/remind/reset` |
| `web/app/Http/Controllers/Api/FaceApiController.php` | `enroll()` (±27–260): sudah menerima `$extracted['quality']`, `$extracted['spoof']['is_real']`, embedding per pose |
| `web/app/Services/FaceRecognitionService.php` | `extractEmbedding`, `calculateCosineSimilarity` (±135), `verifyFace`, `getThreshold` (config `services.face_service.threshold`, default 0.363), `checkHealth` (±189) |
| `web/app/Models/Attendance.php`, `EmployeeFace.php` | fillable/casts; **`EmployeeFace` TIDAK memakai `BelongsToCompany`** |
| `web/app/Models/SyncLog.php` + `SettingController.php` ±684 | tabel `sync_logs` (status success/failed) — sumber alert "gagal sinkron" |
| `web/app/Policies/AttendancePolicy.php`, `EmployeeFacePolicy.php` | `decide` (menolak Taiwan read-only), `viewAny`, `manage` |
| `web/app/Services/ApprovalAuthorizationService.php` | pola `leaveApprovalDenialReason()` + `allowedRolesFor()` (ditiru untuk koreksi) |
| `web/app/Services/UserNotificationService.php` | `record($user,$sourceKey,$type,$title,$message,$options)` |
| `web/routes/web.php` ±243–270 (grup `permission:view_attendance`), ±222–240 (face), `web/routes/api.php` ±53–61 | tempat route baru |
| `web/resources/views/attendances/{index,show,evaluation,matrix,recap}.blade.php`, `face-enrollments/{index,show}.blade.php` | hanya untuk menyesuaikan nama variabel; **restyle dikerjakan F8a/F8b** |
| `web/tests/Feature/AttendanceReviewTest.php`, `AttendanceMatrixTest.php`, `TimeBankLateEvaluationTest.php`, `FaceEnrollmentTest.php`, `TenantIsolationTest.php`, `Api/FaceAttendanceApiTest.php` | pola test yang ditiru |
| `plan/F8b-web-waktu.md` §W-WKT-01…07, `plan/F8a-web-sdm.md` §W-SDM-08/14, `plan/F6-mobile-approver.md` A-06 | kebutuhan layar |

## 4. File boleh diubah / dibuat

**BARU (migrasi, prefix tanggal `2026_11_20_1…`):**
- `web/database/migrations/2026_11_20_100000_create_attendance_corrections_table.php`
- `web/database/migrations/2026_11_20_100100_create_attendance_period_locks_table.php`
- `web/database/migrations/2026_11_20_100200_create_attendance_warnings_table.php`
- `web/database/migrations/2026_11_20_100300_add_scoring_columns_to_employee_faces_table.php`
- `web/database/migrations/2026_11_20_100400_add_review_fields_to_attendances_table.php`

**BARU (kode):**
- `web/app/Models/AttendanceCorrection.php`, `AttendancePeriodLock.php`, `AttendanceWarning.php`
- `web/app/Services/AttendanceCorrectionService.php`
- `web/app/Services/AttendanceReviewService.php` (aturan otomatis + KPI antrean)
- `web/app/Services/AttendancePeriodLockService.php`
- `web/app/Services/LateEvaluationInsightService.php` (pola hari/jam, tenggat)
- `web/app/Services/FaceEnrollmentInsightService.php` (skor, konsistensi, saran ulang)
- `web/app/Support/AttendanceMatrixLegend.php`
- `web/app/Http/Controllers/AttendanceCorrectionController.php`
- `web/app/Http/Controllers/AttendanceWarningController.php`
- `web/app/Http/Controllers/EmployeeAttendanceExportController.php`
- `web/app/Http/Controllers/Api/AttendanceCorrectionApiController.php`
- `web/app/Http/Controllers/Api/AttendanceReviewApiController.php`
- `web/app/Http/Requests/Attendance/StoreAttendanceCorrectionRequest.php`, `DecideAttendanceCorrectionRequest.php`, `LockAttendancePeriodRequest.php`, `StoreAttendanceWarningRequest.php`, `RequestClarificationRequest.php` (folder BARU)
- `web/app/Policies/AttendanceCorrectionPolicy.php`
- `web/resources/views/attendances/warnings/pdf.blade.php` (BARU; hanya markup cetak, tanpa restyle layar)
- Tes BARU di `web/tests/Feature/`: `AttendanceCorrectionTest.php`, `AttendanceCorrectionApiTest.php` (di `tests/Feature/Api/`), `AttendanceReviewQueueTest.php`, `AttendancePeriodLockTest.php`, `AttendanceWarningTest.php`, `AttendanceDetailExtrasTest.php`, `FaceEnrollmentScoringTest.php`, `EmployeeAttendanceExportTest.php`

**Boleh DIUBAH (hanya bagian yang disebut):**
- `web/app/Models/Attendance.php` (fillable + relasi), `web/app/Models/EmployeeFace.php` (fillable/casts), `web/app/Models/Employee.php` (relasi `attendanceCorrections`)
- `web/app/Http/Controllers/AttendanceController.php` (`index`, `show`, `review`, `adjustEvaluation`, `evaluation`, `matrix` — hanya legenda & kunci)
- `web/app/Http/Controllers/AttendanceRecapController.php` (variabel kunci)
- `web/app/Http/Controllers/FaceEnrollmentController.php`, `Api/FaceApiController.php`, `Api/AttendanceApiController.php` (aturan penandaan tinjauan)
- `web/app/Services/ApprovalAuthorizationService.php` (**hanya menambah** `attendanceCorrectionDenialReason()` + `canDecideAttendanceCorrection()`)
- `web/app/Services/LeaveService.php` (`adjustLateEvaluation`, `finalizeAttendancePeriod` — hanya guard kunci periode)
- `web/routes/web.php`, `web/routes/api.php`, `web/config/attendance.php` (kunci baru), `web/lang/en.json`, `web/lang/id/attendances.php`, `web/lang/en/attendances.php`, `web/lang/id/audit_logs.php`, `web/lang/en/audit_logs.php`
- Tes yang ada **hanya** bila ekspektasinya berubah sah; jangan melemahkan assertion izin.

**DILARANG:** `face-service\`, `mobile\`, `resources/views/**` selain `attendances/warnings/pdf.blade.php` (restyle layar = F8a/F8b), file migrasi lama.

## 5. Langkah bernomor

1. **Gate awal** (§2.3). Baca `ApprovalAuthorizationService::leaveApprovalDenialReason` dan `AttendanceController::review`.
2. **Migrasi 100400** (kolom review baru pada `attendances`) → `php artisan migrate`.
3. **Migrasi 100100** (kunci periode) + model + `AttendancePeriodLockService` (G33). Jalankan test.
4. **Migrasi 100000** (koreksi) + model + `AttendanceCorrectionService` + `AttendanceCorrectionPolicy` + `attendanceCorrectionDenialReason()` (G31/G4).
5. Route web + controller + FormRequest koreksi; lalu API koreksi mobile (G31/G4). Tes.
6. `AttendanceReviewService` + ubah `index()`/`review()` + aturan otomatis di `AttendanceApiController::storeAttendance` + `AttendanceReviewApiController` (G32/G4).
7. Klarifikasi dari web, peta, riwayat 30 hari, foto per tanggal di `show()` (G40).
8. **Migrasi 100200** (peringatan) + model + `AttendanceWarningController` + `LateEvaluationInsightService` + guard kunci di `LeaveService` (G34).
9. **Migrasi 100300** + `FaceEnrollmentInsightService` + isi skor di `FaceApiController::enroll` + **perbaikan isolasi tenant** `FaceEnrollmentController` (G29).
10. Ekspor per karyawan (G30).
11. Legenda matriks tunggal `AttendanceMatrixLegend` (G33).
12. Terjemahan (`lang/en.json`, `lang/{id,en}/attendances.php`, `audit_logs.php`), `check-translations.php`.
13. Gate penuh, commit per gap (lihat §9), laporan (00 §9).

## 6. Spesifikasi per gap

> Format tiap gap: **Status kode sekarang → Migrasi → Model → Service → Controller/Route → Validasi → Izin → JSON API → Terjemahan → Tes → UI pemakai.**
> Nama route web diberi di bawah grup yang sudah ada `Route::middleware('permission:view_attendance')` (web.php ±243) kecuali ditulis lain. **PENTING urutan:** semua route statis `/attendances/corrections…`, `/attendances/recap/lock`, `/attendances/evaluation/warnings…` **harus didaftarkan SEBELUM** `Route::get('/attendances/{attendance}')` (±264), kalau tidak "corrections" dibaca sebagai ID absen.

### G31 · Koreksi absen (inti)

**Status kode:** TIDAK ADA (tidak ada model/route/tabel). Yang ada hanya klarifikasi karyawan (`Api\AttendanceApiController::sendClarification`) yang mengisi `attendances.employee_note` — itu **bukan** koreksi jam.

**Migrasi** `2026_11_20_100000_create_attendance_corrections_table.php`:
```php
Schema::create('attendance_corrections', function (Blueprint $table) {
    $table->id();
    $table->foreignId('company_id')->constrained('companies')->cascadeOnDelete();
    $table->foreignId('employee_id')->constrained('employees')->cascadeOnDelete();
    $table->foreignId('attendance_id')->nullable()->constrained('attendances')->nullOnDelete(); // null = hari tanpa absen
    $table->date('attendance_date');
    $table->time('requested_check_in')->nullable();
    $table->time('requested_check_out')->nullable();
    $table->text('reason');                                   // wajib, max 1000
    $table->string('attachment_path')->nullable();            // disk 'public', folder attendance-corrections/
    $table->string('status', 20)->default('pending');         // pending|approved|rejected|cancelled
    $table->foreignId('submitted_by')->nullable()->constrained('users')->nullOnDelete(); // HRD bila mengajukan atas nama
    $table->foreignId('decided_by')->nullable()->constrained('users')->nullOnDelete();
    $table->timestamp('decided_at')->nullable();
    $table->text('decision_note')->nullable();
    $table->time('approved_check_in')->nullable();            // "sesuaikan jam" oleh pemutus
    $table->time('approved_check_out')->nullable();
    $table->char('applied_in_payroll_month', 7)->nullable();  // 'YYYY-MM'
    $table->timestamps();
    $table->index(['company_id', 'status']);
    $table->index(['employee_id', 'attendance_date']);
});
```
`down()`: `Schema::dropIfExists('attendance_corrections')`. Bungkus `if (! Schema::hasTable(...))`.

**Model** `App\Models\AttendanceCorrection`: `use BelongsToCompany, HasFactory;` fillable semua kolom di atas; casts `attendance_date => date`, `decided_at => datetime`; relasi `employee()`, `attendance()`, `submitter()`, `decider()`. Tambah di `Employee`: `attendanceCorrections(): HasMany`. Konstanta `STATUS_PENDING='pending'` dst.

**Service** `App\Services\AttendanceCorrectionService` (konstruktor: `AttendancePunctualityService`, `AttendancePeriodLockService`, `UserNotificationService`, `ApprovalAuthorizationService`):
- `const MAX_PER_MONTH = 3;` dan baca override `config('attendance.corrections.max_per_month', 3)`.
- `submit(Employee $employee, array $data, ?User $submittedBy = null, ?UploadedFile $attachment = null): AttendanceCorrection` — aturan:
  1. `attendance_date` ≤ hari ini dan tidak lebih dari `config('attendance.corrections.max_age_days', 31)` hari ke belakang (VERIFIKASI nilai default dengan pemilik).
  2. Minimal satu dari `requested_check_in` / `requested_check_out`; bila keduanya ada, `check_out > check_in`.
  3. **Batas 3 per karyawan per bulan kalender** dari `attendance_date`: hitung baris dengan `status IN ('pending','approved')` pada bulan itu; bila ≥3 lempar `\App\Exceptions\ApprovalDecisionException` atau `ValidationException` dengan `errors['attendance_date']` + kode `correction_limit_reached` (tolak/dibatalkan **tidak** dihitung).
  4. Tidak boleh ada koreksi `pending` lain untuk `(employee_id, attendance_date)`.
  5. Isi `attendance_id` bila ada absen hari itu (`Attendance::where('employee_id',…)->whereDate('attendance_date',…)`).
  6. Simpan lampiran (jpg/jpeg/png/pdf ≤ 5 MB) ke `Storage::disk('public')->put('attendance-corrections/…')`.
  7. Kirim notifikasi ke para pemutus perusahaan itu (lihat hook) — memakai `UserNotificationService::record(...)` dengan `sourceKey = 'attendance_correction:'.$id`.
  8. Audit `attendance_correction_submitted`.
- `approve(AttendanceCorrection $c, User $actor, ?string $note, ?string $adjIn, ?string $adjOut): AttendanceCorrection` — dalam `DB::transaction` + `lockForUpdate`: cek `status === pending`; cek `attendanceCorrectionDenialReason($actor, $c)`; terapkan jam: `approved_check_in = $adjIn ?? requested_check_in`, sama untuk out; **terapkan ke `attendances`** (buat baris bila belum ada: `type='correction'`, `location_status='corrected'`, `face_status='skipped'`, `check_in/check_out` = tanggal + jam; hitung ulang `late_minutes`, `late_status`, `excess_late_minutes` lewat `AttendancePunctualityService::lateMinutesAfterTolerance($checkIn, $shift)` dengan `shiftForEmployeeDate()`); set `decided_by/decided_at/status=approved`; set `applied_in_payroll_month` (aturan di bawah); audit `attendance_correction_approved` (old/new jam); notifikasi karyawan.
- `reject(AttendanceCorrection $c, User $actor, string $note)` — `note` wajib min 3 karakter; audit `attendance_correction_rejected`.
- `cancel(AttendanceCorrection $c, User $actor)` — hanya pemilik (karyawan itu atau `submitted_by`) selama `pending`.
- **Aturan `applied_in_payroll_month`:** bulan payroll = **bulan setelah bulan keputusan** (`Carbon::parse($decided_at)->addMonthNoOverflow()->format('Y-m')`). Alasan (dari G31): koreksi tidak boleh mengubah payroll yang sudah dihitung. **VERIFIKASI pemilik:** bila bulan absen belum difinalkan/dikunci, apakah koreksi boleh langsung masuk bulan berjalan? Default FB-2a: selalu bulan berikut. Payroll (FB-4a) membaca kolom ini untuk menampilkan "koreksi absen bulan lalu" — **jangan** mengubah `PayrollService` di fase ini.
- **Hook untuk FB-3a** (nama tetap, jangan diganti):
  - `public function pendingForApprover(User $actor): Builder` — query koreksi `pending` milik perusahaan pemutus, hanya bila `denialReason === null`.
  - `public function toApprovalItem(AttendanceCorrection $c): array` — bentuk item inbox (lihat JSON di bawah).
  - Pemutus otorisasi: `ApprovalAuthorizationService::attendanceCorrectionDenialReason(?User $user, ?AttendanceCorrection $c = null): ?string`.

**`ApprovalAuthorizationService` tambahan** (menambah method, jangan ubah yang ada), meniru `leaveApprovalDenialReason`:
```php
public function attendanceCorrectionDenialReason(?User $user, ?\App\Models\AttendanceCorrection $c = null): ?string
{
    if (! $user) { return 'Unauthenticated.'; }
    if ($user->isReadOnlyViewer()) { return __('Taiwan Account bersifat read-only.'); }
    if (! $this->hasPermission($user, 'view_attendance')) {
        return __('Anda tidak memiliki permission untuk memutuskan koreksi absen.');
    }
    // Satu pemutus: GM / Asisten GM / Management (manager_hrd) + super_admin/company_admin.
    $roles = $this->allowedRolesFor($user, 'attendance_correction', self::APPROVER_ROLES);
    if (! $user->isGeneralManager() && ! in_array($user->role?->name, $roles, true)) {
        return __('Anda tidak memiliki akses ke halaman ini.');
    }
    // Tidak boleh memutus koreksi milik sendiri.
    if ($c && $user->resolveEmployee()?->id === $c->employee_id) {
        return __('Anda tidak dapat memutuskan koreksi absen milik sendiri.');
    }
    return null;
}
```
Sebelum FB-3a membuat baris `approval_settings.request_type='attendance_correction'`, `allowedRolesFor()` jatuh ke `APPROVER_ROLES` (**VERIFIKASI**: baca `allowedRolesFor` ±158 untuk memastikan fallback dipakai bila baris tidak ada).

**Policy** `App\Policies\AttendanceCorrectionPolicy`: `viewAny` (permission `view_attendance`), `view` (lewat route-model-binding → tenant otomatis), `decide` (memanggil `attendanceCorrectionDenialReason`), `create` (karyawan untuk dirinya sendiri; HRD `manager_hrd|company_admin|super_admin` untuk siapa pun di tenantnya), `cancel`. Daftarkan di `AppServiceProvider` / `AuthServiceProvider` mengikuti cara policy lain didaftarkan (**VERIFIKASI** lokasi: `grep -rn "AttendancePolicy" web/app web/bootstrap`).

**Route web** (grup `permission:view_attendance`, sebelum `{attendance}`):
| Method | URL | Nama | Controller | Catatan |
|---|---|---|---|---|
| GET | `/attendances/corrections` | `attendances.corrections.index` | `AttendanceCorrectionController@index` | filter `status`, `month`, `search`; Taiwan boleh baca |
| GET | `/attendances/corrections/create` | `attendances.corrections.create` | `@create` | middleware `role:super_admin,company_admin,manager_hrd` (HRD mengajukan atas nama) |
| POST | `/attendances/corrections` | `attendances.corrections.store` | `@store` | idem + `Gate::authorize('decide', Attendance::class)` pola lama |
| GET | `/attendances/corrections/{correction}` | `attendances.corrections.show` | `@show` | route-model-binding `{correction}` → `AttendanceCorrection` (scope tenant → 404 lintas tenant) |
| POST | `/attendances/corrections/{correction}/approve` | `attendances.corrections.approve` | `@approve` | `Gate::authorize('decide', $correction)` |
| POST | `/attendances/corrections/{correction}/reject` | `attendances.corrections.reject` | `@reject` | idem |
| POST | `/attendances/corrections/{correction}/cancel` | `attendances.corrections.cancel` | `@cancel` | |

**FormRequest** `StoreAttendanceCorrectionRequest::rules()`:
```php
return [
  'employee_id' => ['required', 'integer', Rule::exists('employees', 'id')->where('company_id', TenantContext::companyIdForNewRecords())],
  'attendance_date' => ['required', 'date', 'before_or_equal:today'],
  'requested_check_in' => ['nullable', 'date_format:H:i', 'required_without:requested_check_out'],
  'requested_check_out' => ['nullable', 'date_format:H:i', 'required_without:requested_check_in', 'after:requested_check_in'],
  'reason' => ['required', 'string', 'min:5', 'max:1000'],
  'attachment' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],
];
```
`DecideAttendanceCorrectionRequest`: `decision_note` (`required_if` reject, min 3, max 500), `approved_check_in`/`approved_check_out` nullable `date_format:H:i`.

**Route API mobile** (`routes/api.php`, grup `auth:sanctum`, dekat ±53–61):
- `GET /api/v1/attendance/corrections` → `AttendanceCorrectionApiController@index` (milik user sendiri, paginate 20).
- `POST /api/v1/attendance/corrections` → `@store` `->middleware('idempotent')` (employee mengajukan untuk **dirinya**; `employee_id` diambil dari `$request->user()->resolveEmployee()`, bukan input).
- `POST /api/v1/attendance/corrections/{id}/cancel` → `@cancel` `->middleware('idempotent')`.
- Keputusan lewat `/api/v1/approvals/{type}/{id}/approve|reject` dengan `type=attendance_correction` → **dikerjakan FB-3a** (menambah alias di `ApprovalApiController::TYPE_ALIASES` dan memanggil `AttendanceCorrectionService::approve/reject`).

JSON sukses (`ApiResponseTrait::sendSuccess`):
```json
{"success":true,"message":"OK","data":{
 "id":12,"type":"attendance_correction","status":"pending",
 "attendance_date":"2026-11-10","requested_check_in":"08:55","requested_check_out":"17:05",
 "approved_check_in":null,"approved_check_out":null,
 "reason":"Lupa absen, rapat di luar","attachment_url":null,
 "remaining_this_month":2,"applied_in_payroll_month":null,
 "decided_by":null,"decided_at":null,"decision_note":null,"created_at":"2026-11-11T02:10:00Z"}}
```
Error batas: HTTP 422, `code:"correction_limit_reached"`, `message` = `__('Batas 3 koreksi absen bulan ini sudah tercapai.')`.
Item untuk inbox (hook `toApprovalItem`): `{id, type:"attendance_correction", title, employee:{id,name,department}, attendance_date, requested_check_in, requested_check_out, recorded_check_in, recorded_check_out, reason, attachment_url, remaining_this_month, submitted_at}` (kunci snake_case; FB-3a menyalin ke DTO `/approvals`).

**Terjemahan:** tambah di `lang/en.json` (kunci = teks Indonesia): `Batas 3 koreksi absen bulan ini sudah tercapai.`, `Anda tidak dapat memutuskan koreksi absen milik sendiri.`, `Koreksi absen diajukan.`, `Koreksi absen disetujui.`, `Koreksi absen ditolak.`, `Sudah ada koreksi absen yang menunggu untuk tanggal ini.`, `Anda tidak memiliki permission untuk memutuskan koreksi absen.` + label audit `attendance_correction_submitted/approved/rejected/cancelled` di `lang/{id,en}/audit_logs.php` (lihat `tests/Feature/AuditLogLabelTest.php`).

**Tes** (`AttendanceCorrectionTest`, `Api/AttendanceCorrectionApiTest`): (a) karyawan mengajukan via API → 201/200 `pending`; (b) ke-4 pengajuan di bulan sama → 422 `correction_limit_reached`, tetapi koreksi `rejected` tidak dihitung; (c) `manager_hrd` approve → baris `attendances` terisi/terhitung ulang `late_minutes`, `applied_in_payroll_month` = bulan berikut, ada `AuditLog`; (d) reject tanpa catatan → 422; (e) **lintas tenant**: `company_admin` perusahaan B `GET/POST` koreksi milik A → 404 (route binding ter-scope) dan `employee_id` perusahaan lain di `store` → 422; (f) **role dilarang**: `taiwan_account` approve → 403, `employee` mengakses route web → 403/redirect, karyawan memutuskan koreksi sendiri → 403; (g) approve dua kali → 422/409 (idempotent); (h) lampiran >5 MB → 422.

**UI pemakai:** W-WKT-07 (F8b), kartu "Koreksi absen" di inbox/beranda (F8a W-SDM-01/03/04, setelah FB-3a), A-06 (F6, setelah FB-3a), form pengajuan mobile (opsional; tidak ada layar di F3–F5 — **VERIFIKASI** dengan pemilik apakah karyawan mengajukan dari mobile; default: hanya HRD dari web + API disiapkan).

---

### G4 · Approval koreksi absen + antrean "perlu ditinjau" (sisi approver)

**Status kode:** antrean tinjauan **sudah ada di web** (`AttendanceController::index` `$reviewQueue` filter `review_status IN (pending, clarification_requested, clarification_received)`; `review()` approve/reject) tetapi **tidak** ada di API mobile dan **tidak** ada di `/approvals`.

**Yang dibangun di fase ini (sisi domain; FB-3a menyambung ke inbox terpadu):**
1. Item koreksi: lihat hook G31 (`pendingForApprover`, `toApprovalItem`).
2. Antrean tinjauan untuk API: `Api\AttendanceReviewApiController`:
   - `GET /api/v1/attendance/review-queue` (nama route `api.attendance.review-queue`; middleware grup `auth:sanctum`) — hanya bila `attendanceCorrectionDenialReason($user) === null`, selain itu HTTP 403 `code:"forbidden"`. Query: `Attendance::with('employee.department')->whereIn('review_status',['pending','clarification_requested','clarification_received'])->latest('attendance_date')->paginate(20)`. Tenant otomatis (Attendance `BelongsToCompany`).
   - `POST /api/v1/attendance/{attendance}/review` (`->middleware('idempotent')`) body `decision` ∈ `approved|rejected`, `review_note` nullable ≤500 — logika **sama** dengan `AttendanceController::review` → **pindahkan ke** `AttendanceReviewService::decide(Attendance, User, string, ?string)` dan panggil dari web & API (satu sumber; audit `attendance_review_*` tetap).
   JSON item: `{"id":9,"type":"attendance_review","employee":{"id":3,"name":"Ahmad Fauzi","department":"Operations"},"attendance_date":"2026-11-14","check_in":"08:03","review_status":"clarification_received","review_reason":"outside_area","office_distance_meters":1240,"face_score":0.88,"employee_note":"Kunjungan ke klien","attachment_url":null,"age_hours":7}`.
3. **Aturan siapa yang boleh**: sama dengan koreksi (`attendanceCorrectionDenialReason`) **ditambah** web tetap memakai `Gate::authorize('decide', Attendance::class)` (tidak boleh Taiwan). Jangan melonggarkan.

**Tes:** `AttendanceReviewQueueTest` (web+API): GM melihat antrean perusahaannya saja; perusahaan B tidak melihat baris A; `taiwan_account` POST review → 403; `employee` → 403; decide mengubah `review_status` + audit.
**UI pemakai:** F6 A-06 (setelah FB-3a), F8a W-SDM-03/04, F8b W-WKT-03.

---

### G32 · Antrean tinjauan lanjutan

**Status kode:** `review_status` hanya diisi `pending` saat di luar area (`AttendanceApiController` ±343 `$reviewStatus = $isOutside ? 'pending' : null`; ±565/±585 menimpa — **VERIFIKASI** dengan membaca ±330–350 dan ±555–590 sebelum mengubah). Tidak ada `?review=1`, tidak ada KPI, tidak ada alasan terstruktur.

**Migrasi** `2026_11_20_100400_add_review_fields_to_attendances_table.php` (idempotent, `Schema::hasColumn`):
```php
$table->string('review_reason', 30)->nullable()->after('review_note');   // outside_area|low_face|spoof_suspect|manual|late_attendance
$table->foreignId('reviewed_by')->nullable()->after('review_reason')->constrained('users')->nullOnDelete();
$table->timestamp('reviewed_at')->nullable()->after('reviewed_by');
$table->timestamp('review_requested_at')->nullable()->after('reviewed_at');  // kapan masuk antrean
$table->foreignId('review_requested_by')->nullable()->after('review_requested_at')->constrained('users')->nullOnDelete(); // G40
$table->foreignId('attendance_correction_id')->nullable()->after('review_requested_by')->constrained('attendance_corrections')->nullOnDelete();
$table->index(['company_id', 'review_status']);
```
(`attendance_correction_id` harus dibuat **setelah** migrasi 100000 → beri nama file `…100400` agar urut; di `down()` drop FK lalu kolom.) Tambahkan semua ke `$fillable` di `Attendance` dan relasi `reviewer()`, `correction()`.

**Service** `AttendanceReviewService`:
- `reasonFor(Attendance|array $data): ?string` — aturan otomatis (konfigurasi di `config/attendance.php`, kunci baru `review.*`):
  - `outside_area` bila `location_status` bukan `inside_office`/setara dan tidak `outside_office_confirmed` **atau** sudah ditandai lama (pertahankan perilaku sekarang — jangan mengubah hasil test lama).
  - `low_face` bila `face_score` < `getThreshold() + config('attendance.review.low_face_margin', 0.05)` tapi `face_status` lolos.
  - `spoof_suspect` bila `liveness` audit memuat penanda gagal (**VERIFIKASI** struktur `liveness`).
  Panggil dari `AttendanceApiController::storeAttendance` setelah `$reviewStatus` dihitung: bila `$reviewStatus === null` dan `reasonFor()` ≠ null → `review_status='pending'`, `review_reason`, `review_requested_at=now()`. **Jangan** menandai pulang-lebih-awal (keputusan pemilik).
- `kpi(CarbonInterface $from, CarbonInterface $to): array` → `['outside_area'=>n,'low_face'=>n,'pending_total'=>n,'avg_review_hours'=>float|null,'overdue'=>n]` (query agregat; tanpa N+1). `overdue` = `pending` dengan `review_requested_at` < now − `config('attendance.review.overdue_hours', 48)`.
- `decide(...)` — lihat G4; set `reviewed_by`, `reviewed_at`.
- `faceServiceAlert(): ?array` — bila `SyncLog` 1 jam terakhir `status='failed'` ≥ `config('attendance.review.sync_fail_threshold',3)` **atau** `FaceRecognitionService::checkHealth()` gagal (di-cache 60 detik `Cache::remember('face_health', 60, …)`), kembalikan `['failed'=>n,'since'=>Carbon]`. **VERIFIKASI**: kolom `sync_logs` (baca `database/migrations/2026_09_28_064428_create_sync_logs_table.php`; **BERHATI-HATI** apakah `sync_logs` memang mencatat face-service — kalau tidak, pakai `checkHealth()` saja).

**Controller/route:** ubah `AttendanceController::index`: bila `request('review') === '1'` → `$attendances` diganti query antrean (paginate 15, urut `review_requested_at` terlama dulu), kirim `reviewKpi` dan `faceServiceAlert` ke view (variabel baru; view dirombak F8b). Route tetap `attendances.index` (tidak ada route baru). **"Terima massal" TIDAK dibangun** (jangan menambah route `bulk-review`).

**Label "terlambat ditinjau":** accessor `Attendance::getReviewOverdueAttribute(): bool`.

**Tes** (`AttendanceReviewQueueTest`): `?review=1` hanya menampilkan antrean; KPI benar pada data seed; aturan `low_face` menandai; pulang lebih awal **tidak** ditandai; lintas tenant (B tidak melihat antrean A); `employee`/`taiwan` tidak bisa decide.
**UI pemakai:** F8b W-WKT-01/03.

---

### G33 · Kunci rekap bulanan + legenda matriks

**Status kode:** tidak ada kunci. `matrix()` memakai kode `h t c s a w` (lihat `buildMatrixRows`); `AttendanceRecapService` punya `leaveCode()`. F8b menyatakan legenda mockup `H/T/C/S/A/L/O` **berbeda makna** dari kode lama → keputusan **O-F8b-2** milik pemilik.

**Migrasi** `2026_11_20_100100_create_attendance_period_locks_table.php`:
```php
Schema::create('attendance_period_locks', function (Blueprint $table) {
    $table->id();
    $table->foreignId('company_id')->constrained('companies')->cascadeOnDelete();
    $table->char('period', 7);                                  // 'YYYY-MM'
    $table->foreignId('locked_by')->nullable()->constrained('users')->nullOnDelete();
    $table->timestamp('locked_at')->nullable();
    $table->foreignId('unlocked_by')->nullable()->constrained('users')->nullOnDelete();
    $table->timestamp('unlocked_at')->nullable();
    $table->string('unlock_reason', 500)->nullable();
    $table->timestamps();
    $table->unique(['company_id', 'period']);
});
```
Baris dianggap **terkunci** bila `locked_at IS NOT NULL AND unlocked_at IS NULL`.

**Model** `AttendancePeriodLock` (`BelongsToCompany`). **Service** `AttendancePeriodLockService`: `isLocked(string $period, ?int $companyId=null): bool`, `lock(string $period, User $actor)`, `unlock(string $period, User $actor, string $reason)`, `assertUnlocked(CarbonInterface|string $date)` (melempar `ValidationException`/`ApprovalDecisionException` dengan kode `period_locked`). Audit `attendance_period_locked` / `attendance_period_unlocked`.

**Efek kunci** (satu tempat tiap titik):
- `AttendanceController::review`, `adjustEvaluation`, `finalizeEvaluation` → `assertUnlocked($attendance->attendance_date)` (untuk finalize: periode yang difinalkan **otomatis dikunci** setelah sukses — **VERIFIKASI** pemilik; default: finalisasi evaluasi TIDAK mengunci, kunci manual saja).
- `AttendanceCorrectionService::approve` → **tetap boleh** pada bulan terkunci (itulah tujuan "masuk payroll bulan berikut"), `applied_in_payroll_month` tetap bulan berikut keputusan.
- `LeaveService::adjustLateEvaluation` / `finalizeAttendancePeriod` → guard yang sama.

**Route** (grup `permission:view_attendance`, tambah `role:super_admin,company_admin,manager_hrd`, sebelum `{attendance}`):
- `POST /attendances/recap/lock` → `attendances.recap.lock` → `AttendanceRecapController@lock` (`month` = `YYYY-MM`).
- `POST /attendances/recap/unlock` → `attendances.recap.unlock` → `@unlock` (`reason` required, min 5, max 500).
`AttendanceRecapController@index` mengirim `lock` (`isLocked`, `locked_by`, `locked_at`) ke view. **FormRequest** `LockAttendancePeriodRequest`: `month` `required|date_format:Y-m`, `reason` `required_if` unlock.

**Legenda matriks tunggal:** BARU `App\Support\AttendanceMatrixLegend::items(): array` mengembalikan daftar `[code, label_key, tone]` yang **sama** dengan kode yang dihasilkan `buildMatrixRows` (`h t c s a w` — **VERIFIKASI** huruf yang tampil di `attendances/matrix.blade.php` ± baca view sebelum menulis; F8b mencatat view memakai `O/T/L`). `matrix()` mengirim `legend` dari kelas ini; view membaca `$legend` (bukan teks tertulis). **Jangan mengubah huruf/makna** kecuali pemilik memutuskan O-F8b-2 = "ubah ke H/T/C/S/A/L/O"; bila diputuskan ubah, perubahan dilakukan **hanya** di `AttendanceMatrixLegend` + pemetaan `buildMatrixRows` + test `AttendanceMatrixTest`.

**Terjemahan:** `Periode :period dikunci.`, `Periode :period dibuka kembali.`, `Periode ini sudah dikunci, perubahan tidak diizinkan.`, `Alasan buka kunci wajib diisi.`.
**Tes** (`AttendancePeriodLockTest`): kunci → `adjustEvaluation` 422/redirect error; buka-kunci tanpa alasan → 422; `employee`/`taiwan` → 403; lintas tenant: kunci periode A tidak memengaruhi perusahaan B; audit tercatat.
**UI pemakai:** F8b W-WKT-04/05.

---

### G34 · Evaluasi: Teguran/SP, pola, tenggat, ubah keputusan

**Status kode:** `evaluation()` + `adjustEvaluation()` (keputusan: `waived,makeup_day,leave_deduction,approved_deduction,payroll_penalty,recorded_only`) sudah ada. Tidak ada Teguran/SP, pola, tenggat.

**Migrasi** `2026_11_20_100200_create_attendance_warnings_table.php`:
```php
Schema::create('attendance_warnings', function (Blueprint $table) {
    $table->id();
    $table->foreignId('company_id')->constrained('companies')->cascadeOnDelete();
    $table->foreignId('employee_id')->constrained('employees')->cascadeOnDelete();
    $table->char('period', 7);                       // 'YYYY-MM'
    $table->string('level', 10);                     // teguran|sp1|sp2|sp3
    $table->text('reason');
    $table->unsignedSmallInteger('late_count')->default(0);
    $table->foreignId('issued_by')->nullable()->constrained('users')->nullOnDelete();
    $table->timestamp('issued_at')->nullable();
    $table->timestamps();
    $table->index(['company_id', 'employee_id', 'period']);
});
```
Model `AttendanceWarning` (`BelongsToCompany`). **Controller** `AttendanceWarningController`: `store` (`attendances.evaluation.warn`, `POST /attendances/evaluation/warnings`) dan `pdf` (`attendances.warnings.pdf`, `GET /attendances/evaluation/warnings/{warning}/pdf`) memakai `resources/views/attendances/warnings/pdf.blade.php` (BARU, pola `attendances/pdf/monthly_card.blade.php` + `barryvdh/dompdf` **bila** sudah dipakai di `AttendanceMonthlyPdfTest` — VERIFIKASI paket PDF). PDF memuat **garis tanda tangan kosong** (e-sign NANTI). Middleware: `role:super_admin,company_admin,manager_hrd`, `Gate::authorize('decide', Attendance::class)`. FormRequest `StoreAttendanceWarningRequest`: `employee_id` exists di tenant, `period` `date_format:Y-m`, `level` in `teguran,sp1,sp2,sp3`, `reason` `required|min:5|max:1000`. Audit `attendance_warning_issued`. Notifikasi ke karyawan opsional (`UserNotificationService::record`).

**`LateEvaluationInsightService`:**
- `patterns(int $month, int $year): array` — agregat `attendances` (`late_minutes > 0`): per hari-dalam-minggu (`DAYOFWEEK`) dan per jam-masuk (`HOUR(check_in)`) → `{by_weekday:[...7], by_hour:[...]}`; **pakai query agregat**, bukan loop.
- `deadline(int $month, int $year): CarbonInterface` — akhir bulan + `config('attendance.evaluation.deadline_days', 5)` hari; `evaluation()` mengirim `deadline` + `isOverdue` (tanpa kolom baru).
- `repeatOffenders(...)` — karyawan ≥3× terlambat (sudah dihitung tile; pindahkan ke service jika perlu).
**"Ubah keputusan":** izinkan `adjustEvaluation` dipanggil ulang pada baris yang sudah bukan `pending_review` **selama periode belum finalisasi/terkunci**. **VERIFIKASI**: baca `LeaveService::adjustLateEvaluation` ±147–200 apakah menolak keputusan ulang (dan apakah mengembalikan saldo menit bila keputusan sebelumnya `approved_deduction`); bila ya, tambahkan pemulihan saldo + test — **jangan** double-deduct.

**Tes** (`AttendanceWarningTest`): HRD membuat SP → baris + audit + PDF 200; `employee` 403; `taiwan` 403; lintas tenant (employee_id B oleh admin A → 422; akses `{warning}` A oleh B → 404); pola agregat benar; ubah keputusan tidak menggandakan potongan saldo.
**UI pemakai:** F8b W-WKT-06.

---

### G40 · Detail absen: klarifikasi dari web, peta, riwayat 30 hari, foto per tanggal

**Status kode:** `show()` sudah memuat foto masuk/pulang (`photo_path`, `check_out_photo_path`), `officeSetting`, `rules`. Klarifikasi hanya dari mobile (`sendClarification`). `MapTileConfig` (`web/app/Support/MapTileConfig.php`) sudah ada. Tidak ada riwayat 30 hari.

**Route/controller:**
- `POST /attendances/{attendance}/request-clarification` → `attendances.request-clarification` → `AttendanceController@requestClarification` (grup `permission:view_attendance`; `Gate::authorize('decide', Attendance::class)`). FormRequest `RequestClarificationRequest`: `review_note` `required|string|min:3|max:500`. Efek: `review_status='clarification_requested'`, `review_note`, `review_requested_by`, `review_requested_at`, `review_reason` default `manual` bila kosong; push/in-app ke karyawan (`UserNotificationService::record($employeeUser, 'attendance_clarification:'.$attendance->id, 'attendance', __('Mohon klarifikasi absen'), $note, ['url'=>…])`); audit `attendance_clarification_requested`. Tolak bila status sudah `approved`/`rejected`.
- `show()` tambah variabel: `history` = absen karyawan 30 hari terakhir (satu query `whereBetween`, `select` kolom ringkas), `mapPoint` = `['lat'=>…,'lng'=>…,'office'=>[lat,lng,radius],'distance'=>…]` (hanya bila `latitude/longitude` ada; koordinat desimal 7), `tileConfig` dari `MapTileConfig`.
- **Foto per tanggal (juga untuk G29/W-SDM-08):** `GET /attendances/{attendance}/photo/{kind}` (`kind` ∈ `in|out`) → `attendances.photo` → `AttendanceController@photo`: `Gate::authorize('view', …)` pola yang ada; route-model-binding (tenant 404); stream dari disk tempat `photo_path` disimpan (**VERIFIKASI** disk: lihat `AttendanceApiController` simpan foto + route `/storage/{path}` di web.php ±609); header `Cache-Control: private, no-store`. Dipakai klik tanggal di tab kehadiran karyawan.
**Terjemahan:** `Mohon klarifikasi absen`, `Permintaan klarifikasi dikirim.`, `Absen ini sudah diputuskan.`.
**Tes** (`AttendanceDetailExtrasTest`): minta klarifikasi → status + notifikasi + audit; absen perusahaan lain → 404; `taiwan` → 403; foto: karyawan lain tanpa hak → 403; `history` hanya 30 hari terakhir milik karyawan itu.
**UI pemakai:** F8b W-WKT-02, F8a W-SDM-08.

---

### G29 · Registrasi wajah: skor per pose, konsistensi, anti-spoof, saran ulang

**Status kode:** `FaceApiController::enroll` sudah mengekstrak per pose `$extracted['quality']['issues']`, `$extracted['spoof']['is_real']` dan embedding, tetapi **hanya menyimpan** `embeddings` + `photo_paths`; skor **dibuang**. `EmployeeFace` tidak punya kolom skor.

**Migrasi** `2026_11_20_100300_add_scoring_columns_to_employee_faces_table.php`:
```php
$table->json('pose_scores')->nullable()->after('photo_paths');       // {"front":{"quality":0.9,"spoof_real":true,"issues":[]},"left":{...},"right":{...}}
$table->decimal('consistency_score', 5, 4)->nullable()->after('pose_scores');  // rata-rata cosine antar pose
$table->string('retake_suggestion', 10)->nullable()->after('consistency_score');  // front|left|right
```
Tambah ke `$fillable` dan casts (`pose_scores => array`, `consistency_score => float`) di `EmployeeFace`. **VERIFIKASI** nama kunci skor kualitas yang dikembalikan face-service (baca `extractEmbedding` ±84–134 dan `face-service/` hanya untuk dibaca; **jangan edit**). Bila tidak ada skor numerik, simpan hanya `issues` + `spoof_real`.

**Service** `FaceEnrollmentInsightService`:
- `buildPoseScores(array $extractedByPose): array`
- `consistency(array $embeddingsByPose): float` — rata-rata `FaceRecognitionService::calculateCosineSimilarity` pasangan (front–left, front–right, left–right).
- `suggestRetake(array $poseScores, float $consistency): ?string` — pose dengan masalah kualitas / spoof tidak nyata / kemiripan terendah bila `consistency < config('attendance.face.min_consistency', 0.5)` (**VERIFIKASI** nilai bersama pemilik/ahli wajah; default hanya saran, tidak menolak otomatis).
`FaceApiController::enroll` memanggil service setelah semua pose terekstrak, lalu menyimpan tiga kolom di `EmployeeFace::create`. **Jangan** mengubah alur penolakan/status yang ada atau respons API mobile (hanya menambah kolom DB).

**Controller web:** `FaceEnrollmentController::show/index` mengirim `pose_scores`, `consistency_score`, `retake_suggestion` (view dirombak F8a). Tidak ada route baru. **Foto absen per tanggal** = route `attendances.photo` (G40).

**PERBAIKAN KEAMANAN WAJIB (isolasi tenant):** `EmployeeFace` **tidak** punya `BelongsToCompany` dan `FaceEnrollmentController` memakai `EmployeeFace::findOrFail($id)` (getPhoto ±115, approve ±136, dst.). Admin perusahaan B bisa mengakses/menyetujui pendaftaran wajah perusahaan A dengan menebak ID. Perbaikan: di **semua** method yang menerima `$id` (`show`, `getPhoto`, `approve`, `reject`, `reset`) ganti dengan `EmployeeFace::whereHas('employee')->findOrFail($id)` (relasi `employee` ber-scope `CompanyScope`, jadi lintas tenant → 404); `index()` pastikan query dasar juga `whereHas('employee')`; `remind()` periksa query karyawannya (Employee ber-scope otomatis). **VERIFIKASI** dengan test lintas tenant di bawah **sebelum** mengubah (kalau sudah 404, cukup tambahkan test).

**Tes** (`FaceEnrollmentScoringTest` + tambahan di `FaceEnrollmentTest`): enroll (face-service di-fake seperti test yang ada) menyimpan `pose_scores`/`consistency_score`; saran ulang terisi saat satu pose bermasalah; **lintas tenant**: `company_admin`/`manager_hrd` B → `GET /face-enrollments/{id}`, `/photo/front`, `POST approve|reject|reset` untuk wajah A → **404**; `taiwan_account` POST approve → 403; `employee` → 403/redirect.
**Tidak dibangun:** "mirip karyawan lain" (NANTI; butuh face-service).
**UI pemakai:** F8a W-SDM-14, W-SDM-08.

---

### G30 · Ekspor absen per karyawan

**Status kode:** `attendances.export` (`AttendanceController::export`, CSV stream, filter `start_date/end_date/search/department_id/status`) ada; tidak ada route per karyawan.

**Route:** `GET /employees/{employee}/attendance/export` → `employees.attendance.export` → `EmployeeAttendanceExportController@__invoke` (daftarkan **di grup yang sudah memegang** `permission:view_attendance`, tidak di grup `can_manage_employees`; tempatkan sebelum `GET /employees/{employee}` agar tidak bentrok — path lebih panjang, aman). `{employee}` memakai route-model-binding (Employee ber-scope tenant → 404 lintas tenant). Query: `month` (`Y-m`, default bulan ini) atau `start_date`/`end_date` (validasi `date`, `end >= start`, rentang ≤ 366 hari). Keluaran CSV `attendance_<employee_code>_<period>.csv` dengan kolom **sama** seperti `AttendanceController::export` (salin header + format; refaktor ke private helper bersama bila mudah, tanpa mengubah output ekspor lama — test lama harus tetap hijau). Audit `attendance_export_employee`. Izin: pengguna yang boleh `view_attendance`; Taiwan boleh (baca); **`rd_leader`** — **VERIFIKASI**: F8a menyebut skor wajah rd_leader dibuang; jangan sertakan kolom `face_score` untuk `rd_leader`.
**Tes** (`EmployeeAttendanceExportTest`): HRD mengunduh CSV benar; karyawan perusahaan lain → 404; user tanpa `view_attendance` → 403; rentang terlalu panjang → 422.
**UI pemakai:** F8a W-SDM-08 (tombol "Ekspor absen").

## 7. Potongan kode

Hook keputusan (inti service koreksi; salin bentuknya, jangan ubah nama method):
```php
public function approve(AttendanceCorrection $correction, User $actor, ?string $note = null, ?string $adjIn = null, ?string $adjOut = null): AttendanceCorrection
{
    return DB::transaction(function () use ($correction, $actor, $note, $adjIn, $adjOut) {
        $locked = AttendanceCorrection::query()->lockForUpdate()->findOrFail($correction->id);

        if ($locked->status !== AttendanceCorrection::STATUS_PENDING) {
            throw ValidationException::withMessages(['status' => __('Koreksi ini sudah diputuskan.')]);
        }
        if ($reason = $this->authorization->attendanceCorrectionDenialReason($actor, $locked)) {
            throw new AuthorizationException($reason);
        }

        $in = $adjIn ?? $locked->requested_check_in;
        $out = $adjOut ?? $locked->requested_check_out;

        $this->applyToAttendance($locked, $in, $out); // buat/ubah baris attendances + hitung ulang telat

        $locked->forceFill([
            'status' => AttendanceCorrection::STATUS_APPROVED,
            'approved_check_in' => $in, 'approved_check_out' => $out,
            'decided_by' => $actor->id, 'decided_at' => now(), 'decision_note' => $note,
            'applied_in_payroll_month' => now()->addMonthNoOverflow()->format('Y-m'),
        ])->save();

        AuditLog::create([ /* action 'attendance_correction_approved', old/new jam, ip, user_agent, created_at */ ]);

        return $locked;
    });
}
```
Pola tes lintas tenant (tiru `TenantIsolationTest`): `TenantContext::reset(); $this->actingAs($adminB)->get(route('attendances.corrections.show', $correctionA))->assertNotFound();`

## 8. Cek lulus

- [ ] `php artisan migrate` bersih dari nol (`php artisan migrate:fresh --seed` di database uji) dan `migrate:rollback --step=5` jalan.
- [ ] Setiap gap punya ≥1 test sukses, ≥1 lintas tenant (403/404), ≥1 role dilarang (403) — periksa daftar tes §6.
- [ ] Test lama `AttendanceReviewTest`, `AttendanceMatrixTest`, `TimeBankLateEvaluationTest`, `FaceEnrollmentTest`, `AttendancePunctualityTest`, `RouteAuthorizationMatrixTest` hijau (perbarui `RouteAuthorizationMatrixTest` **menambah** baris route baru, jangan menghapus).
- [ ] `grep -n "attendances/corrections" web/routes/web.php` muncul **sebelum** baris `/attendances/{attendance}`.
- [ ] `grep -rn "EmployeeFace::findOrFail" web/app` → **0 hasil** (diganti `whereHas('employee')->findOrFail`).
- [ ] Tidak ada `float` untuk uang (fase ini tidak menyentuh uang).
- [ ] Gate penuh: `vendor/bin/pint --test`, `vendor/bin/phpstan analyse --memory-limit=2G --no-progress`, `php artisan test --compact`, `php scripts/check-translations.php lang/en.json app resources/views`.
- [ ] Tidak ada route bulk-approve/bulk-review baru.

## 9. Commit

Satu commit per gap setelah gate hijau (Conventional Commits, Inggris, **tanpa** Co-Authored-By, **tanpa** push):
```
feat(attendance): add review fields and period locks schema (G32,G33)
feat(attendance): attendance correction domain, api and policy (G31,G4)
feat(attendance): review queue kpi, auto rules and api (G32,G4)
feat(attendance): clarification request, map, 30-day history, photo route (G40)
feat(attendance): late warnings, patterns and deadline (G34)
feat(face): enrollment scoring and tenant isolation fix (G29)
feat(attendance): per-employee attendance export (G30)
```

## 10. Pitfalls

1. **Urutan route:** route statis `corrections`, `recap/lock`, `evaluation/warnings` sebelum `/attendances/{attendance}`; kalau tidak → 404/salah controller.
2. **`EmployeeFace` tanpa scope tenant** — perbaiki (G29) dan jangan menambah `BelongsToCompany` tanpa migrasi `company_id` + backfill (pilihan yang dipakai: `whereHas('employee')`).
3. Jangan menandai **pulang lebih awal** sebagai tinjauan/pelanggaran (keputusan pemilik).
4. Jangan menambah tombol/endpoint **setujui massal** atau **terima massal**.
5. Jangan menyalin legenda matriks mockup (`L` = Libur vs Telat) — makna data bisa tertukar; ikut O-F8b-2.
6. Keputusan koreksi: **satu** pemutus; jangan menambah tahap/atasan langsung/Finance. Pemutus tidak boleh memutus koreksi miliknya sendiri.
7. `Attendance` sudah `BelongsToCompany`; `AttendanceCorrection::create` mengisi `company_id` otomatis dari `TenantContext` — pada proses antrean/queue (tanpa user) isi `company_id` manual dari karyawan.
8. Perhitungan telat ulang harus memakai `shiftForEmployeeDate()` (shift per tanggal), bukan jam kantor global.
9. Jangan mengubah `PayrollService` — payroll membaca `applied_in_payroll_month` di **FB-4a**.
10. Test `test_preview_valid_xlsx_file` gagal tanpa ekstensi `zip` = bawaan.

## VERIFIKASI (ringkas — berhenti dan tanya bila perlu)
1. Aturan `applied_in_payroll_month` (selalu bulan setelah keputusan?).
2. Karyawan mengajukan koreksi dari mobile atau hanya HRD dari web?
3. Batas umur tanggal koreksi (`max_age_days`, default 31).
4. O-F8b-2 legenda matriks; apakah finalisasi evaluasi otomatis mengunci periode.
5. Struktur `liveness` dan kunci skor kualitas/spoof dari face-service; nilai `min_consistency`.
6. Apakah `sync_logs` mencatat face-service (alert G32).
7. Disk penyimpanan foto absen untuk route `attendances.photo`.
8. Paket PDF untuk `warnings/pdf.blade.php`.
9. Lokasi pendaftaran policy (`AppServiceProvider`/auto-discovery).
10. Fallback `allowedRolesFor()` bila `approval_settings` tidak punya baris `attendance_correction` (sampai FB-3a).
