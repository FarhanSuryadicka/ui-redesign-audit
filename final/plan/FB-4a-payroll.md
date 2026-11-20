# FB-4a · Backend payroll: periode, evaluasi, koreksi, komponen, riwayat, slip, ekspor bank, dashboard HRD

> Gap: **G21 G41 G42 G43 G44 G45 G46 G50** (semua **BANGUN**, keputusan di `FB-00-triase-gap.md` §5). Aturan umum (konvensi, larangan, gate, git) ada di **FB-00 §3** — wajib dibaca dan tidak diulang di sini. Uang **hanya** lewat `App\Support\Money` (bcmath string); dilarang `float`/`round()` untuk hasil uang.

---

## 1. Tujuan

Membangun sisi server untuk layar keuangan F8c (W-KEU-03…11, W-ADM-12) dan beranda HRD/CEO F8a (W-SDM-01/02) yang sebelumnya berstatus **USULAN**:

| Gap | Hasil |
|---|---|
| G41 | Halaman periode `/payrolls/period/{ym}` dengan 4 tahap, tarik ulang, finalisasi massal (bukan persetujuan), **kunci periode**, buka-ulang oleh Admin dengan alasan |
| G42 | Evaluasi pra-finalisasi berbasis **kasus** + keputusan `Tandai benar` (tabel baru) + riwayat; finalisasi terkunci sampai semua kasus diputuskan |
| G43 | Koreksi payroll: data diff lama→baru + selisih, hitung ulang **PPh 21** otomatis (opsional, dikonfirmasi), jejak audit untuk ditampilkan |
| G44 | Komponen "berlaku untuk", pengaturan tarif BPJS & metode PPh 21 **per perusahaan**, jadwal/cut-off payroll, tanggal efektif tarif baru |
| G45 | Riwayat payroll per karyawan: 12 bulan, penanda kenaikan, selisih vs bulan lalu, ekspor |
| G46 | Slip: kirim ulang, watermark DRAF, terbilang, status "dibuka karyawan" |
| G50 | Ekspor file bank (CSV), rekap Excel periode, buka-ulang periode |
| G21 | Payload dashboard per role: CEO (pengajuan tahap CEO + periode), cincin payroll 4 tahap, `Ingatkan` belum absen, ringkasan PDF, pengumuman terbaru, hitungan koreksi absen |

**Keadaan kode saat ini (sudah diperiksa 18 Nov) — jangan dibangun ulang:**
- Wizard periode ada: `PayrollPeriodController@periodWizard` (`GET /payrolls/period`, nama `payrolls.period`) dan `@storePeriod` (`POST /payrolls/period`, nama `payrolls.period.store`), service `app/Services/Payroll/PayrollPeriodService.php` (`previewRows`, `buildPayload`), view `resources/views/payrolls/period.blade.php`.
- Status payroll hanya 3: `draft` → `generated` (`PayrollService::generatePayroll`, route `payrolls.generate`) → `paid` (`PayrollController@markAsPaid`, route `payrolls.mark-paid`). Koreksi ditolak hanya bila `paid`.
- Evaluasi: `PayrollEvaluationController@evaluation` + `PayrollEvaluationRules::evaluate()` (5 aturan: `overtime_cap`, `zero_components`, `missing_bank_account`, `deductions_present`, `net_salary_spike`; setiap aturan menghasilkan `affected` maksimal 4 baris). **Tidak ada** tabel keputusan.
- Koreksi: `PayrollCorrectionController`, `PayrollService::correctPayroll()` sudah menulis `AuditLog` aksi `payroll_corrected` dengan `old_values`/`new_values` (termasuk `details`). Belum ada pratinjau diff dan tidak ada hitung PPh 21.
- **PPh 21 belum dihitung sistem**: hanya komponen potongan bernama "PPh 21" (`StandardPayrollComponents` kode `deduction_pph_21`) yang diisi manual; `PayrollDetail::scopePph21` mencari nama. Kolom karyawan `ptkp_status` (default `TK/0`) dan `npwp` sudah ada (`2026_11_01_130926_add_personal_and_tax_fields_to_employees_table.php`).
- Tarif BPJS hanya dari `config/payroll.php` (`bpjs_tk_rate` 0.02, `bpjs_kes_rate` 0.01, `cutoff_day` 25) dibaca `PayrollService::calculateBpjsTk/Kes`. Tidak per perusahaan.
- Riwayat: `PayrollController@history` + `Services/Payroll/PayrollHistoryService.php` (`viewData`, `periods`, `buildChart`) — agregat per periode, belum per karyawan.
- Slip: `PayrollController@slip/pdf` (view `payrolls/slip.blade.php`, `pdf.blade.php`), `App\Support\Terbilang` ada. Push slip terbit: `Services/Payroll/PayrollPushNotifier.php`. API mobile `Api/PayrollController@show` ada.
- Ekspor: `app/Exports/PayrollExport.php` (maatwebsite, `FromCollection`) dipakai laporan. Belum ada file bank/rekap periode.
- Dashboard: `DashboardController@index` (608 baris) + `DashboardMetricsService` (`payrollTotal`, `payrollCutoffDate`, `attendanceSummary`). Kunci payload sudah ada: `present_today`, `late_today`, `absent_today`, `estimated_payroll`, `payroll_delta`, `pending_*`, `total_pending_attention`.

## 2. Prasyarat

1. F0 + F1 selesai; **FB-1, FB-2a, FB-2b, FB-3a, FB-3b, FB-5 selesai** (lihat urutan di FB-00 §2).
2. Dari **FB-2a**: tabel/model koreksi absen (dipakai G21 hitungan koreksi & evaluasi). Nama yang diasumsikan di dokumen ini: model `App\Models\AttendanceCorrection`, tabel `attendance_corrections`, kolom `status` (`pending|approved|rejected`), `company_id`. **VERIFIKASI** — buka `plan/FB-2a-absensi-koreksi-tinjauan.md` dan **sesuaikan nama** sebelum menulis kode; bila berbeda, pakai nama di FB-2a.
3. Dari **FB-3a**: `App\Services\ApprovalAuthorizationService::centralRequestEnabled(?int $companyId): bool` (toggle G2). **VERIFIKASI** nama persis di FB-3a. Dipakai G21 (kartu CEO disembunyikan bila alur pusat nonaktif).
4. Dari **FB-5**: model `Announcement` sudah punya `published_at` (ada) — G21 hanya membaca.
5. `git -C web status` bersih, branch `redesign/ui-v2`.

## 3. File wajib dibaca

Semua di `C:\PROJECT\External\System HR\web\`:
- `app/Http/Controllers/PayrollController.php`, `PayrollPeriodController.php`, `PayrollEvaluationController.php`, `PayrollCorrectionController.php`, `PayrollEntryController.php`, `PayrollComponentController.php`
- `app/Services/PayrollService.php` (`calculateBpjsTk/Kes`, `calculateNetSalary`, `processPayroll`, `correctPayroll`, `generatePayroll`, `getEvaluationData`)
- `app/Services/Payroll/PayrollPeriodService.php`, `PayrollEvaluationRules.php`, `PayrollHistoryService.php`, `PayrollComponentResolver.php`, `ManualPayrollPayloadBuilder.php`, `PayrollPushNotifier.php`, `PayrollPeriodResolver.php`
- `app/Models/Payroll.php`, `PayrollDetail.php`, `PayrollComponent.php`, `EmployeeSalary.php`, `Employee.php` (`ptkp_status`, `npwp`, `bank_*`)
- `app/Policies/PayrollPolicy.php` (`viewAny` = baca incl. Taiwan; `manage` = tulis non-Taiwan)
- `app/Http/Requests/Payroll/*` (`StorePayrollPeriodRequest`, `UpdatePayrollCorrectionRequest`, …), `config/payroll.php`
- `app/Support/Money.php`, `Terbilang.php`, `StandardPayrollComponents.php`
- `app/Services/DashboardMetricsService.php`, `app/Http/Controllers/DashboardController.php` (khususnya blok `return view(... compact/array ...)` baris ±500–585), `app/Services/AttendanceReminderService.php`, `UserNotificationService.php`
- `app/Exports/PayrollExport.php` (pola ekspor), `routes/web.php` baris ±336–381 (grup `payrolls.*`)
- Tes acuan: `tests/Feature/PayrollPeriodWizardTest.php`, `PayrollHistoryTest.php`, `PayrollMarkAsPaidTest.php`, `PayrollCalculationTest.php`, `PayrollComponentsTest.php`, `DashboardMetricsTest.php`, `TenantIsolationTest.php`
- Spesifikasi UI: `plan/F8c-web-keuangan.md` (W-KEU-03…11), `plan/F8a-web-sdm.md` (W-SDM-01/02), `plan/F8e-web-admin.md` (W-ADM-12 → F8c W-KEU-08)

## 4. File boleh diubah / dibuat

**BARU** (migration, prefix `2026_11_24_1`):
| Path | Isi |
|---|---|
| `database/migrations/2026_11_24_100000_create_payroll_periods_table.php` | G41/G50 |
| `database/migrations/2026_11_24_100100_create_payroll_evaluation_decisions_table.php` | G42 |
| `database/migrations/2026_11_24_100200_create_payroll_settings_table.php` | G44 |
| `database/migrations/2026_11_24_100300_add_applies_to_to_payroll_components_table.php` | G44 |
| `database/migrations/2026_11_24_100400_add_slip_tracking_to_payrolls_table.php` | G46 (`employee_viewed_at`, `slip_resent_at`, `slip_resent_count`) |
| `app/Models/PayrollPeriod.php`, `PayrollEvaluationDecision.php`, `PayrollSetting.php` | model, trait `BelongsToCompany` |
| `app/Services/Payroll/PayrollPeriodLockService.php` | kunci/buka-ulang/stage (G41) |
| `app/Services/Payroll/PayrollSettingsResolver.php` | tarif per perusahaan (G44) |
| `app/Services/Payroll/Pph21Calculator.php` | hitung PPh 21 (G43/G44) |
| `app/Services/Payroll/PayrollCorrectionDiffService.php` | diff & riwayat koreksi (G43) |
| `app/Services/Payroll/PayrollBankFileBuilder.php` | CSV bank (G50) |
| `app/Services/DashboardRolePayloadService.php` | payload per role (G21) |
| `app/Exports/PayrollPeriodRecapExport.php`, `app/Exports/PayrollEmployeeHistoryExport.php` | Excel |
| `app/Http/Controllers/PayrollPeriodShowController.php`, `PayrollSettingsController.php`, `PayrollEvaluationDecisionController.php` | controller baru |
| `app/Http/Requests/Payroll/ReopenPayrollPeriodRequest.php`, `StoreEvaluationDecisionRequest.php`, `UpdatePayrollSettingsRequest.php`, `PreviewPayrollCorrectionRequest.php` | FormRequest |
| `app/Mail/PayslipAvailableMail.php` **tidak dibuat** (lihat Pitfalls #6) | — |
| `resources/views/payrolls/period-show.blade.php`, `payrolls/settings.blade.php`, `dashboard/summary-pdf.blade.php` | view minimal (restyle di F8c/F8a) |
| `tests/Feature/PayrollPeriodLockTest.php`, `PayrollEvaluationDecisionTest.php`, `PayrollCorrectionDiffTest.php`, `Pph21CalculatorTest.php`, `PayrollSettingsTest.php`, `PayrollEmployeeHistoryTest.php`, `PayrollSlipTrackingTest.php`, `PayrollBankFileTest.php`, `DashboardRolePayloadTest.php` | tes |

**UBAH** (seminimal mungkin): `routes/web.php`, `routes/api.php` (tidak — API tidak berubah rutenya), `app/Http/Controllers/PayrollController.php`, `PayrollCorrectionController.php`, `PayrollEvaluationController.php`, `PayrollComponentController.php`, `DashboardController.php`, `Api/PayrollController.php` (hanya `show`), `app/Services/PayrollService.php` (tarif dari resolver + cek kunci), `Payroll/PayrollEvaluationRules.php`, `Payroll/PayrollHistoryService.php`, `Payroll/PayrollComponentResolver.php`, `Payroll/PayrollPeriodService.php`, `app/Models/Payroll.php` (`$fillable` + casts), `PayrollComponent.php`, `app/Policies/PayrollPolicy.php`, `resources/views/payrolls/slip.blade.php` + `pdf.blade.php` (watermark/terbilang minimal), `lang/en.json`, `lang/id/payrolls.php`, `lang/en/payrolls.php`, `lang/*/audit_logs.php`.

**Dilarang**: `mobile\`, `face-service\`, restyle layar (itu F8c/F8a), mengubah status payroll (`draft/generated/paid` tetap 3), menambah persetujuan massal.

## 5. Langkah bernomor

Satu commit per langkah lulus gate (FB-00 §3.2). Tulis tes **bersamaan** dengan kodenya.

1. **G44-a** migration `payroll_settings` + model + `PayrollSettingsResolver` (fallback ke `config/payroll.php`). Ganti `PayrollService::calculateBpjsTk/Kes` agar membaca resolver. Tes: perusahaan dengan setting memakai tarifnya; tanpa setting memakai config (hasil lama tidak berubah — `PayrollCalculationTest` tetap hijau).
2. **G44-b** migration `applies_to` komponen + filter di `PayrollComponentResolver` + validasi di `PayrollComponentController@storeComponent/updateComponent`.
3. **G44-c** `PayrollSettingsController` + route + view minimal + banner tarif baru (data).
4. **G43-a** `Pph21Calculator` + tes unit (angka acuan §7). Hubungkan ke `PayrollSettingsResolver::pph21Method()`.
5. **G43-b** `PayrollCorrectionDiffService` + route pratinjau + riwayat koreksi.
6. **G41-a** migration `payroll_periods` + model + `PayrollPeriodLockService` (stage, lock, reopen). Sisipkan `assertPeriodOpen()` di `PayrollService::processPayroll/correctPayroll/generatePayroll`.
7. **G41-b** `PayrollPeriodShowController` + route periode + tarik ulang + finalisasi massal.
8. **G42** migration keputusan + `PayrollEvaluationRules` mengembalikan `cases` + `PayrollEvaluationDecisionController` + gate finalisasi.
9. **G50** `PayrollBankFileBuilder`, `PayrollPeriodRecapExport`, route ekspor.
10. **G45** `PayrollHistoryService::employeeHistory()` + route ekspor.
11. **G46** migration tracking + resend + watermark/terbilang + `employee_viewed_at` di API.
12. **G21** `DashboardRolePayloadService` + route `dashboard.remind-absent` + `dashboard.summary-pdf` + sambung ke `DashboardController@index`.
13. Terjemahan, audit label, jalankan gate penuh, laporan 00 §9.

## 6. Spesifikasi per gap

Semua route baru ada di grup `Route::middleware(['auth','portal'])` di `web/routes/web.php`. **Urutan penting:** route `GET /payrolls/period/{ym}` (regex `\d{4}-\d{2}`) letakkan **tepat setelah** `payrolls.period` (baris ±357) dan **sebelum** `Route::get('/payrolls/{payroll}')` (±375); semua route statis `/payrolls/...` yang baru juga harus **sebelum** `/payrolls/{payroll}`.

### G44 · Tarif per perusahaan, komponen "berlaku untuk" (kerjakan dulu)

**Keadaan:** tarif hanya di `config/payroll.php`; `payroll_components` (kolom `company_id, code, name, type, calculation, default_amount, is_taxable, is_active, sort_order`) tanpa cakupan.

**Keputusan desain (VERIFIKASI pemilik, default dipakai):** tabel pengaturan **satu baris per perusahaan** (bukan kolom di `companies`) supaya `BelongsToCompany` berlaku.

- **Migration `create_payroll_settings_table`:**
  ```php
  Schema::create('payroll_settings', function (Blueprint $table) {
      $table->id();
      $table->foreignId('company_id')->constrained('companies')->cascadeOnDelete()->unique();
      $table->decimal('bpjs_tk_rate', 6, 4)->default(0.0200);   // pecahan: 0.0200 = 2%
      $table->decimal('bpjs_kes_rate', 6, 4)->default(0.0100);
      $table->string('pph21_method', 20)->default('manual');    // manual | progressive | ter
      $table->unsignedTinyInteger('cutoff_day')->default(25);   // 1-28
      $table->unsignedTinyInteger('pay_day')->nullable();       // tanggal gajian (jadwal), 1-31
      $table->date('rates_effective_from')->nullable();         // tarif berlaku mulai
      $table->decimal('previous_bpjs_tk_rate', 6, 4)->nullable();
      $table->decimal('previous_bpjs_kes_rate', 6, 4)->nullable();
      $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
      $table->timestamps();
  });
  ```
  Default `pph21_method = manual` supaya perilaku lama tidak berubah sampai Admin memilih.
- **Migration komponen:** tambah `applies_to_type` `string(20) default 'all'` (`all|employment_type|department|position`) dan `applies_to_values` `json nullable` (array id atau kode `employment_type`).
- **Model:** `PayrollSetting` (`use BelongsToCompany`, `$fillable` semua kolom, casts `decimal:4`, `rates_effective_from` `date`). `PayrollComponent`: tambah ke `$fillable`/casts (`applies_to_values` `array`) dan method `appliesTo(Employee $e): bool`.
- **Service `PayrollSettingsResolver`:** `forCompany(?int $companyId): PayrollSetting|null`, `bpjsTkRate(?int): string`, `bpjsKesRate(?int): string`, `pph21Method(?int): string`, `cutoffDay(?int): int`. Fallback: bila tidak ada baris → `config('payroll.*')`. Tarif baru berlaku bila `rates_effective_from` null atau `<= today` untuk periode yang dihitung; bila periode sebelum tanggal efektif pakai `previous_*`. Ganti `config('payroll.bpjs_tk_rate')` di `PayrollService` (baris ±102, ±116) dengan resolver; `Money::mul($basic, $rate)` tetap. `DashboardMetricsService::payrollCutoffDate` juga baca `cutoffDay` (VERIFIKASI: ubah hanya bila tes `DashboardMetricsTest` tetap hijau).
- **`PayrollComponentResolver`:** saat menyusun komponen karyawan, lewati komponen yang `appliesTo()` false. Tes: komponen `employment_type=['permanent']` tidak muncul untuk karyawan `contract`.
- **Controller `PayrollSettingsController`** (BARU): `edit(): View`, `update(UpdatePayrollSettingsRequest): RedirectResponse`.
  - Route: `GET /payrolls/settings` nama `payrolls.settings.edit`; `PUT /payrolls/settings` nama `payrolls.settings.update`. Middleware: `['role:super_admin,company_admin,manager_hrd','permission:manage_payroll']` (blok yang sama dengan `payrolls.components.store`).
  - Policy: `Gate::authorize('manage', Payroll::class)` (Taiwan ditolak).
  - FormRequest `UpdatePayrollSettingsRequest::rules()`:
    ```php
    'bpjs_tk_rate' => ['required','numeric','between:0,0.2'],
    'bpjs_kes_rate' => ['required','numeric','between:0,0.2'],
    'pph21_method' => ['required','in:manual,progressive,ter'],
    'cutoff_day' => ['required','integer','between:1,28'],
    'pay_day' => ['nullable','integer','between:1,31'],
    'rates_effective_from' => ['nullable','date'],
    ```
    `ter` **ditolak** sampai VERIFIKASI tabel TER selesai (§Pitfalls #3): tambah `Rule::notIn(['ter'])` dan pesan "Metode TER belum tersedia".
  - Saat tarif berubah dan `rates_effective_from` diisi: simpan nilai lama ke `previous_*`. Audit `payroll_settings_updated` (old/new).
  - Respons view data: `['setting'=>..., 'banner' => ['rates_changing' => bool, 'effective_from' => ?string]]` — `rates_changing` true bila `rates_effective_from` dalam 30 hari ke depan.
- **Komponen UI:** F8c W-KEU-08 (kolom "Berlaku untuk", banner), F8e W-ADM-12 (tautan).
- **Terjemahan:** kunci baru di `lang/id/payrolls.php` & `lang/en/payrolls.php`: `settings_title`, `settings_saved`, `rates_changing_banner`, `ter_unavailable`, `applies_to_all`, `applies_to_employment_type`, `applies_to_department`, `applies_to_position`. Label audit `payroll_settings_updated` di `lang/*/audit_logs.php`.
- **Tes** (`PayrollSettingsTest.php`): (a) manager_hrd ubah tarif → `PayrollService::calculateBpjsTk` memakai tarif itu; (b) perusahaan B tidak terpengaruh (tarif A≠B, **lintas-tenant**); (c) `taiwan_account` PUT → 403; `employee`/`manager` tanpa `manage_payroll` → 403; (d) `pph21_method=ter` → error validasi; (e) komponen `applies_to` terfilter.

### G43 · Koreksi: diff, PPh 21, jejak audit

**Keadaan:** `payrolls.correction` (GET) + `payrolls.update-correction` (POST) sudah ada; audit `payroll_corrected` tersimpan; diff & PPh 21 belum ada.

- **Service `Pph21Calculator`** (`app/Services/Payroll/`): `monthly(Employee $e, string $grossTaxableMonthly, int $companyId, int $month): string` — mengembalikan string uang PPh 21 bulan itu. Metode `progressive` (default dibangun): lihat §7. Metode `manual` → `null` (tidak menghitung). `ter` → melempar `\DomainException` (belum tersedia).
- **Service `PayrollCorrectionDiffService`:**
  - `preview(Payroll $payroll, array $proposed): array` → bentuk JSON di bawah, tanpa menyimpan.
  - `history(Payroll $payroll): array` → baca `AuditLog` `entity_type = Payroll::class`, `entity_id`, `action = payroll_corrected` (urut terbaru): `[{at, actor, reason, delta_net}]` (`delta_net = Money::sub(new.net_salary, old.net_salary)`).
- **Route** (di blok `manage_payroll`, sebelum `{payroll}`): `POST /payrolls/{payroll}/correction/preview` nama `payrolls.correction.preview` → `PayrollCorrectionController@preview`. Policy `Gate::authorize('manage', Payroll::class)`; tolak 403 bila `paid` atau periode terkunci (G41).
- **FormRequest `PreviewPayrollCorrectionRequest`:** sama dengan `UpdatePayrollCorrectionRequest` **tanpa** `correction_reason`, plus `'recalculate_pph21' => ['boolean']`.
- **Perubahan `updateCorrection`:** bila `recalculate_pph21` true dan metode ≠ `manual`, ganti baris potongan bernama `PPh 21` (cocokkan `name` case-insensitive, hapus spasi) dengan hasil kalkulator; bila tidak ada baris, tambahkan. Lakukan **sebelum** `calculateNetSalary`. Catat `new_values.pph21_recalculated = true`.
- **JSON pratinjau** (`200`, `Content-Type: application/json`):
  ```json
  {
    "success": true,
    "message": "OK",
    "data": {
      "rows": [
        {"kind": "basic", "name": "Gaji pokok", "old": "8000000.00", "new": "8500000.00", "delta": "500000.00"},
        {"kind": "allowance", "name": "Tunjangan Transport", "old": "500000.00", "new": "500000.00", "delta": "0.00"},
        {"kind": "deduction", "name": "PPh 21", "old": "120000.00", "new": "142500.00", "delta": "22500.00", "auto": true}
      ],
      "totals": {"gross_old": "...", "gross_new": "...", "net_old": "...", "net_new": "...", "net_delta": "..."},
      "pph21": {"method": "progressive", "suggested": "142500.00", "applied": false}
    }
  }
  ```
  Semua angka **string 2 desimal** (hasil `Money::*`).
- **Audit:** tampil lewat `history()` (view F8c menampilkan "Riwayat koreksi").
- **Tes** (`PayrollCorrectionDiffTest.php`): preview menghitung selisih benar; `recalculate_pph21` mengubah baris PPh 21; slip `paid` → 403/422; slip perusahaan lain → 404 (route-model binding CompanyScope); `taiwan_account` → 403; tanpa `correction_reason` pada update → 422; audit memuat `pph21_recalculated`.
- **UI:** F8c W-KEU-05.

### G41 · Halaman periode, tahap, kunci, buka-ulang

**Keadaan:** hanya wizard `GET/POST /payrolls/period`. Tidak ada entitas periode.

- **Migration `create_payroll_periods_table`:**
  ```php
  Schema::create('payroll_periods', function (Blueprint $table) {
      $table->id();
      $table->foreignId('company_id')->constrained('companies')->cascadeOnDelete();
      $table->unsignedSmallInteger('period_year');
      $table->unsignedTinyInteger('period_month');
      $table->string('status', 16)->default('open');           // open | locked
      $table->timestamp('data_pulled_at')->nullable();
      $table->timestamp('locked_at')->nullable();
      $table->foreignId('locked_by')->nullable()->constrained('users')->nullOnDelete();
      $table->timestamp('reopened_at')->nullable();
      $table->foreignId('reopened_by')->nullable()->constrained('users')->nullOnDelete();
      $table->string('reopen_reason', 500)->nullable();
      $table->timestamps();
      $table->unique(['company_id', 'period_year', 'period_month']);
  });
  ```
  Baris dibuat **malas** (`firstOrCreate`) saat halaman periode dibuka atau saat payroll pertama periode itu dibuat. Tidak perlu backfill.
- **Model `PayrollPeriod`:** `BelongsToCompany`, fillable semua kolom, casts `datetime`, method `label(): string` (`Payroll::getMonthNames()`), static `isLocked(int $year, int $month, ?int $companyId = null): bool` (dipakai juga FB-2b G36 "kunci bulan payroll").
- **Tahap (4) — dihitung, bukan disimpan** di `PayrollPeriodLockService::stage(int $year, int $month): array`:
  1. `data` — ada payroll `draft` (data ditarik).
  2. `evaluation` — semua kasus evaluasi punya keputusan (G42; `remaining_cases = 0`).
  3. `finalized` — tidak ada `draft` tersisa (semua `generated`/`paid`).
  4. `locked` — `payroll_periods.status = 'locked'`.
  Kembalikan: `{"current":"evaluation","steps":[{"key":"data","state":"done|current|todo"},…],"counts":{"draft":n,"generated":n,"paid":n,"total":n},"remaining_cases":n}`. Cincin dashboard (G21) memakai output ini.
- **Service `PayrollPeriodLockService`:**
  - `lock(int $y, int $m, User $actor): PayrollPeriod` — syarat: tidak ada `draft`, `remaining_cases = 0`; set `locked`; audit `payroll_period_locked`.
  - `reopen(int $y, int $m, User $actor, string $reason): PayrollPeriod` — syarat peran `super_admin` atau `company_admin`; set `open`, isi `reopened_*`, audit `payroll_period_reopened` (`new_values.reason`).
  - `assertPeriodOpen(int $y, int $m): void` — lempar `\Illuminate\Validation\ValidationException` (`payroll` => `__('payrolls.period_locked')`) bila terkunci. Panggil di awal `PayrollService::processPayroll`, `correctPayroll`, `generatePayroll`, dan `PayrollPeriodService`/`storePeriod`. `markAsPaid` **tidak** diblokir (pembayaran tetap boleh di periode terkunci? **VERIFIKASI**: default: `markAsPaid` boleh sampai periode dikunci; setelah kunci payroll sudah semuanya `paid` atau `generated` — kunci mensyaratkan hanya "tidak ada draft").
- **Route & controller `PayrollPeriodShowController`** (BARU):
  | Method & URL | Nama | Aksi | Middleware / policy |
  |---|---|---|---|
  | `GET /payrolls/period/{ym}` | `payrolls.period.show` | `show` | `Gate::authorize('viewAny', Payroll::class)` (Taiwan boleh baca) |
  | `POST /payrolls/period/{ym}/refresh` | `payrolls.period.refresh` | `refresh` — tarik ulang: hitung ulang **hanya payroll `draft`** (`PayrollPeriodService::refreshDrafts`), set `data_pulled_at` | blok `manage_payroll` |
  | `POST /payrolls/period/{ym}/finalize` | `payrolls.period.finalize` | `finalize` — `generatePayroll` untuk semua `draft`; **ditolak 422** bila `remaining_cases > 0` | blok `manage_payroll` |
  | `POST /payrolls/period/{ym}/lock` | `payrolls.period.lock` | `lock` | blok `manage_payroll` |
  | `POST /payrolls/period/{ym}/reopen` | `payrolls.period.reopen` | `reopen` | `role:super_admin,company_admin` + `permission:manage_payroll` |
  Constraint route: `->where('ym', '\d{4}-(0[1-9]|1[0-2])')`.
  `finalize` = aksi data massal, **bukan** persetujuan (tidak melanggar larangan setujui massal); tiap payroll tetap memanggil `generatePayroll` + `PayrollPushNotifier::send` dan satu `AuditLog` ringkas `payroll_period_finalized` (`new_values.count`).
- **FormRequest `ReopenPayrollPeriodRequest`:** `'reason' => ['required','string','min:10','max:500']`; `authorize()` = peran `super_admin|company_admin`.
- **Data view `period-show`:** `{period, stage, rows[] (employee, status, net, anomaly_count), months, ym, can_manage, bank_file_ready}`.
- **Terjemahan:** `payrolls.period_locked`, `period_reopen_reason_required`, `period_finalize_blocked_cases`, `stage_data|stage_evaluation|stage_finalized|stage_locked`; audit label 3 aksi.
- **Tes** (`PayrollPeriodLockTest.php`): lock gagal bila ada draft; lock sukses lalu `correctPayroll`/`generate` ditolak; reopen tanpa alasan → 422; reopen oleh `manager_hrd` → 403; oleh `company_admin` → sukses + audit; `taiwan_account` POST `refresh/finalize/lock` → 403, GET → 200; **lintas-tenant:** payroll perusahaan B tidak muncul di periode A dan lock A tidak mengunci B; `employee` → ditolak `portal`.
- **UI:** F8c W-KEU-03/06/07.

### G42 · Evaluasi berbasis kasus + `Tandai benar`

**Keadaan:** 5 aturan, agregat `affected` (≤4 baris), tanpa keputusan.

- **Migration `payroll_evaluation_decisions`:**
  ```php
  $table->id();
  $table->foreignId('company_id')->constrained('companies')->cascadeOnDelete();
  $table->foreignId('payroll_id')->constrained('payrolls')->cascadeOnDelete();
  $table->unsignedSmallInteger('period_year');
  $table->unsignedTinyInteger('period_month');
  $table->string('rule_key', 40);
  $table->string('decision', 16);               // correct | fixed
  $table->string('note', 500)->nullable();
  $table->foreignId('decided_by')->nullable()->constrained('users')->nullOnDelete();
  $table->timestamp('decided_at');
  $table->timestamps();
  $table->unique(['payroll_id', 'rule_key']);
  $table->index(['company_id', 'period_year', 'period_month']);
  ```
- **Model** `PayrollEvaluationDecision` (`BelongsToCompany`). Relasi `payroll()`, `decider()`.
- **`PayrollEvaluationRules::evaluate()`:** tambahkan ke setiap elemen aturan kunci **`cases`** = daftar **semua** (tanpa `take(4)`) kasus: `[{"payroll_id":12,"employee":"Nama","evidence":{"label":"Lembur","value":"52.0 jam","limit":"40"},"decision":null|"correct"|"fixed","fix_url":"…correction"}]`. Kunci lama (`affected`, `affected_count`, …) **tetap** (tes lama jangan rusak). Bukti per aturan: `overtime_cap` (jam, batas), `zero_components` (basic/net), `missing_bank_account` (bank_name), `deductions_present` (absent_days), `net_salary_spike` (net lama, net baru, persen — hitung dengan `Money::sub/prorate`, bukan `float`). `decision` diisi dari tabel keputusan; kasus `decision` terisi dianggap **selesai**.
  - Status aturan `ok` bila tidak ada kasus tersisa tanpa keputusan.
- **Controller `PayrollEvaluationDecisionController`** (BARU):
  - `POST /payrolls/evaluation/decisions` nama `payrolls.evaluation.decide`, blok `manage_payroll`. FormRequest `StoreEvaluationDecisionRequest`: `payroll_id` (`required|integer|exists:payrolls,id`), `rule_key` (`required|in:overtime_cap,zero_components,missing_bank_account,deductions_present,net_salary_spike`), `decision` (`required|in:correct`), `note` (`nullable|string|max:500`). `fixed` hanya diisi otomatis oleh sistem bila kasus hilang setelah koreksi — bukan dari input.
  - Aturan keras: `missing_bank_account` dan `zero_components` **tidak boleh** ditandai benar (itu error data) → 422 `payrolls.cannot_mark_correct`. **VERIFIKASI** pemilik bila ingin dilonggarkan.
  - Respons: redirect back dengan flash (form biasa) atau JSON `{success, data:{remaining_cases}}` bila `expectsJson()`.
  - Audit `payroll_evaluation_marked_correct` (`new_values`: payroll_id, rule_key, note).
  - Policy `Gate::authorize('manage', Payroll::class)`; `exists:payrolls` otomatis ter-scope? **Tidak** (rule `exists` melewati global scope) — validasi manual: `Payroll::findOrFail($id)` (ter-scope tenant → 404 lintas-tenant).
- **Riwayat evaluasi:** data view `decisions` = 50 keputusan terbaru periode itu (`[{at, actor, employee, rule_title, note}]`); tanpa route baru (dimuat di `payrolls.evaluation`).
- **Finalisasi terkunci:** `PayrollPeriodLockService::remainingCases(year, month)` = jumlah kasus tanpa keputusan dari `PayrollEvaluationRules`; dipakai `finalize` (G41) dan tombol `Finalisasi (n tersisa)` (UI).
- **Tes** (`PayrollEvaluationDecisionTest.php`): tandai benar `net_salary_spike` → `remaining_cases` turun; finalize ditolak 422 saat ada sisa dan sukses saat 0; `missing_bank_account` tidak bisa ditandai (422); payroll perusahaan lain → 404; `taiwan_account` → 403; `employee` → ditolak; audit tercatat.
- **UI:** F8c W-KEU-04.

### G45 · Riwayat per karyawan

**Keadaan:** `payrolls.history` (`search`, `year`, `status`, `department_id`) memakai `PayrollHistoryService::viewData`.

- **Service:** tambah `PayrollHistoryService::employeeHistory(Employee $employee, int $endYear, int $endMonth): array` — ambil 12 payroll terakhir (`generated`/`paid`) berakhir di bulan itu. Untuk tiap bulan: `delta` = `Money::sub(net, previous_net)`, `delta_pct` = `Money::prorate(delta, 100, previous_net)` (jika `previous_net` 0 → `null`), `is_raise` = `delta_pct >= 10` (konstanta `RAISE_MARKER_PCT = 10`). Bentuk:
  ```json
  {"employee":{"id":1,"code":"PTI-0241","name":"…","department":"…","position":"…"},
   "months":[{"year":2026,"month":10,"label":"Okt 2026","net":"8500000.00","delta":"500000.00","delta_pct":"6.25","is_raise":false,"status":"paid","payroll_id":77}],
   "chart":{"labels":["Des","Jan"],"values":[8000000,8500000]}}
  ```
  `chart.values` boleh `int` (`Money::toRupiah`) khusus untuk grafik.
- **Controller:** `PayrollController@history` — bila `request('employee')` (employee_code) ada: resolve `Employee::where('employee_code', …)->firstOrFail()` (ter-scope tenant), `Gate::authorize('viewAny', Payroll::class)`, sertakan `employeeHistory` di view data; bila tidak → perilaku lama.
- **Route ekspor:** `GET /payrolls/history/export` nama `payrolls.history.export` → `PayrollController@historyExport`, memakai `PayrollEmployeeHistoryExport` (maatwebsite, pola `PayrollExport`). Middleware: dalam grup `Route::middleware(['role:super_admin,company_admin,manager_hrd','permission:export_reports'])`? **Gunakan `viewAny`** tetapi Taiwan **ditolak ekspor** (O: "Taiwan boleh ekspor?" belum diputuskan → default 403 untuk `isReadOnlyViewer()`). Audit `payroll_history_exported`.
- **Tes** (`PayrollEmployeeHistoryTest.php`): 12 bulan berurut, `delta`/`is_raise` benar (kasus +12%); karyawan perusahaan lain → 404; `taiwan_account` boleh lihat, ekspor → 403; `employee` ditolak.
- **UI:** F8c W-KEU-10.

### G46 · Slip: kirim ulang, DRAF, terbilang, "dibuka karyawan"

- **Migration `add_slip_tracking_to_payrolls_table`:** `employee_viewed_at` `timestamp nullable`, `slip_resent_at` `timestamp nullable`, `slip_resent_count` `unsignedSmallInteger default 0`. Tambah ke `Payroll::$fillable`, casts `datetime`.
- **employee_viewed_at:** di `Api/PayrollController@show` dan `pdf` — bila `employee_viewed_at` null → `$payroll->forceFill(['employee_viewed_at'=>now()])->save()` (hanya status `generated|paid`; draft tidak boleh terlihat karyawan: **tambahkan filter** `whereIn('status',['generated','paid'])` bila belum ada — **VERIFIKASI** dengan membaca `Api/PayrollController@index` dulu).
- **Kirim ulang:** `POST /payrolls/{payroll}/resend-slip` nama `payrolls.resend-slip` → `PayrollController@resendSlip`. Blok `manage_payroll`. Syarat status `generated|paid` (selain itu 422 `payrolls.resend_only_generated`); throttle `throttle:3,60` (3x/jam). Aksi: `PayrollPushNotifier::send($payroll)` + `UserNotificationService` in-app (cari method pembuat notifikasi di `UserNotificationService.php`, ikuti pola `AttendanceReminderService`), naikkan `slip_resent_count`, isi `slip_resent_at`, audit `payroll_slip_resent`. **Tanpa nominal** di teks notifikasi (privasi).
- **Watermark DRAF:** di `resources/views/payrolls/slip.blade.php` dan `pdf.blade.php` tambah elemen `@if($payroll->status === 'draft')` kelas `.watermark-draft` (CSS inline sederhana di pdf, token di slip) bertuliskan `__('payrolls.draft_watermark')` = "DRAF".
- **Terbilang:** controller `slip/pdf` menambah `'net_in_words' => app(\App\Support\Terbilang::class)…` — **baca `app/Support/Terbilang.php` dulu** untuk nama method statis/instance yang benar (VERIFIKASI); keluarkan `ucfirst(...).' rupiah'`.
- **Status dibuka:** data view `show/slip`: `viewed` = `{at: ?string, state: 'opened'|'not_opened'}`.
- **Tes** (`PayrollSlipTrackingTest.php`): API show sekali → `employee_viewed_at` terisi dan tidak berubah pada panggilan kedua; resend `draft` → 422; resend 4x → 429; resend sukses menaikkan counter + audit; `taiwan_account` → 403; slip perusahaan lain → 404; slip karyawan lain via API → 404 (ada); view slip draft memuat teks DRAF.
- **UI:** F8c W-KEU-11, F4 (slip mobile tidak berubah).

### G50 · File bank, rekap Excel, buka-ulang

- **Route** (dalam blok `manage_payroll`, **statis sebelum `{payroll}`**):
  - `GET /payrolls/period/{ym}/bank-file` nama `payrolls.period.bank-file` → `PayrollPeriodShowController@bankFile` (CSV).
  - `GET /payrolls/period/{ym}/recap` nama `payrolls.period.recap` → `@recap` (xlsx).
  Taiwan **ditolak** (`manage` policy). Syarat: periode tidak punya `draft` (422 bila ada).
- **`PayrollBankFileBuilder::build(int $y, int $m): array{csv: string, skipped: array}`:** header `No,Kode Karyawan,Nama Pemilik Rekening,Bank,Nomor Rekening,Jumlah (IDR),Referensi`; jumlah = `Money::toRupiah($payroll->net_salary)` (bulat, tanpa pemisah ribuan); referensi `GAJI-{YYYYMM}`; hanya `generated|paid`; karyawan tanpa `bank_account_number` masuk `skipped` (ditampilkan di UI, **tidak** masuk file). Encoding UTF-8 dengan BOM, pemisah `,`. **VERIFIKASI** format per bank (BCA/Mandiri/BNI punya format sendiri) — dokumen ini hanya CSV generik.
- **`PayrollPeriodRecapExport`:** pola `PayrollExport` (`FromCollection, WithHeadings, WithMapping, ShouldAutoSize, WithStyles`): kolom kode, nama, departemen, gaji pokok, total tunjangan, total potongan, BPJS, PPh 21, bersih, status; baris total di akhir dengan `Money::sum`.
- **Audit:** `payroll_bank_file_exported` (`new_values`: periode, jumlah baris, jumlah dilewati) dan `payroll_recap_exported`.
- **Buka-ulang:** lihat G41 (`payrolls.period.reopen`).
- **Tes** (`PayrollBankFileTest.php`): CSV berisi baris benar dan jumlah rupiah bulat; baris tanpa rekening dilewati dan dilaporkan; ada draft → 422; `taiwan_account`/`manager` tanpa izin → 403; periode perusahaan lain → tidak memuat payroll B; audit tercatat.
- **UI:** F8c W-KEU-07.

### G21 · Payload dashboard per role

**Keadaan:** `DashboardController@index` menyusun array besar; tidak ada payload CEO/cincin/ingatkan/PDF.

- **Service `DashboardRolePayloadService`** (BARU; `__construct(PayrollPeriodLockService, AttendanceReminderService, ApprovalAuthorizationService)`), semua method otomatis ter-scope tenant lewat model:
  | Method | Output |
  |---|---|
  | `ceoPending(User $ceo, string $period): array` | pengajuan **central_request** tahap CEO: `Reimbursement` dengan `type='central_request'` dan (`status='pending_ceo'` atau `current_tier=3`) sesuai `ApprovalAuthorizationService`; hanya bila `centralRequestEnabled($ceo->company_id)` (FB-3a), jika tidak `[]` dan `enabled:false`. `$period` ∈ `month|quarter|year` memfilter `created_at`. Bentuk item: `{id, requester, title, amount_idr, age_days, url}` (`url` = `route('reimbursements.show', id)`). **Tidak** ada cuti untuk CEO (O-F8a-1). |
  | `payrollRing(): array` | keluaran `PayrollPeriodLockService::stage(periode berjalan)` → `{steps[4], counts, current}` |
  | `absentSummary(): array` | `{count, names[≤5]}` karyawan belum absen hari ini (gunakan kueri yang sama dengan `absent_today` di controller agar angkanya konsisten) |
  | `latestAnnouncements(int $limit = 3)` | `Announcement::whereNotNull('published_at')->where('published_at','<=',now())->latest('published_at')` — `{id,title,category,published_at}`; **bila FB-5 menambah status `scheduled`, hanya `published`** |
  | `correctionCounts(): array` | `{pending: n, approved_this_month: n}` dari `AttendanceCorrection` (FB-2a, VERIFIKASI nama) |
  | `forRole(User $u, Request $r): array` | menggabungkan: `manager_hrd/company_admin/super_admin` → `payroll_ring, absent, announcements, corrections`; `ceo` → `ceo_pending, payroll_ring (read-only), announcements`; role lain → `[]` |
- **`DashboardController@index`:** tambahkan satu kunci `'role_payload' => $payloadService->forRole($user, $request)` ke array view yang ada (jangan mengubah kunci lama); query `?period=month|quarter|year` hanya dibaca untuk CEO.
- **Route baru** (grup `auth, portal`, middleware `permission:view_dashboard`):
  - `POST /dashboard/remind-absent` nama `dashboard.remind-absent` → `DashboardController@remindAbsent`. Hanya `manager_hrd|company_admin|super_admin` (cek `Gate`/role manual; Taiwan & CEO ditolak 403). Memanggil method **baru** `AttendanceReminderService::sendManualMissingCheckIn(Collection $employees, User $actor): int` (pakai `UserNotificationService` + push; dedup lewat `sourceKey` per hari yang sudah ada — **VERIFIKASI** membaca `sourceKey()`/`sendType()` agar tidak mengirim ganda). Throttle `throttle:2,60`. Respons: redirect back + flash `dashboard.reminded_count`. Audit `dashboard_absent_reminder_sent`.
  - `GET /dashboard/summary.pdf` nama `dashboard.summary-pdf` → `DashboardController@summaryPdf` (DomPDF `Barryvdh\DomPDF\Facade\Pdf`, view `dashboard/summary-pdf.blade.php`): hadir/terlambat/belum absen, biaya gaji (singkat), pending approval, tanggal. **Tanpa** data per orang. Middleware role: `manager_hrd,company_admin,super_admin,ceo`.
- **JSON/array `role_payload` contoh:**
  ```php
  ['ceo_pending' => ['enabled'=>true,'period'=>'month','items'=>[...]],
   'payroll_ring' => ['current'=>'evaluation','steps'=>[['key'=>'data','state'=>'done'],...],'counts'=>['draft'=>3,'generated'=>20,'paid'=>0,'total'=>23]],
   'absent' => ['count'=>4,'names'=>['A','B']],
   'announcements' => [['id'=>1,'title'=>'…','category'=>'info','published_at'=>'2026-11-17T08:00:00+07:00']],
   'corrections' => ['pending'=>2,'approved_this_month'=>7]]
  ```
- **Terjemahan:** `dashboard.reminded_count`, `dashboard.summary_title`, `dashboard.ring_*`.
- **Tes** (`DashboardRolePayloadTest.php`): HRD → ada `payroll_ring`; CEO → `ceo_pending` hanya pusat tahap CEO, kosong bila toggle nonaktif; remind-absent oleh `taiwan_account`/`ceo`/`employee` → 403; remind menyentuh hanya karyawan tenant sendiri (tenant B tidak diberi pengingat — **lintas-tenant**); summary PDF `200` `application/pdf` untuk HRD, 403 untuk `rd_leader`; kunci lama dashboard tak berubah (`DashboardMetricsTest` hijau).
- **UI:** F8a W-SDM-01/02.

## 7. Potongan kode

**Pph21Calculator (metode `progressive`; angka UU HPP — VERIFIKASI oleh Finance sebelum rilis):**
```php
<?php

namespace App\Services\Payroll;

use App\Models\Employee;
use App\Support\Money;

class Pph21Calculator
{
    /** PTKP tahunan (IDR). */
    private const PTKP = [
        'TK/0' => '54000000', 'TK/1' => '58500000', 'TK/2' => '63000000', 'TK/3' => '67500000',
        'K/0' => '58500000', 'K/1' => '63000000', 'K/2' => '67500000', 'K/3' => '72000000',
    ];

    /** [batas atas kumulatif PKP, tarif]; null = tak terbatas. */
    private const BRACKETS = [
        ['60000000', '0.05'], ['250000000', '0.15'], ['500000000', '0.25'],
        ['5000000000', '0.30'], [null, '0.35'],
    ];

    public function __construct(private PayrollSettingsResolver $settings) {}

    /** PPh 21 bulanan, atau null bila metode perusahaan `manual`. */
    public function monthly(Employee $employee, string $grossMonthly, ?int $companyId): ?string
    {
        $method = $this->settings->pph21Method($companyId);

        if ($method === 'manual') {
            return null;
        }
        if ($method !== 'progressive') {
            throw new \DomainException('PPh 21 method not available: '.$method);
        }

        $annualGross = Money::mul($grossMonthly, 12);
        $jobCost = Money::mul($annualGross, '0.05');                       // biaya jabatan 5%
        if (Money::compare($jobCost, '6000000') > 0) {
            $jobCost = '6000000';                                          // maksimal 6 jt/tahun
        }
        $ptkp = self::PTKP[$employee->ptkp_status ?? 'TK/0'] ?? self::PTKP['TK/0'];
        $pkp = Money::sub(Money::sub($annualGross, $jobCost), $ptkp);
        if (Money::compare($pkp, 0) <= 0) {
            return '0.00';
        }
        $pkp = bcmul(bcdiv($pkp, '1000', 0), '1000', 0);                   // pembulatan ke bawah ribuan

        $tax = '0';
        $lower = '0';
        foreach (self::BRACKETS as [$upper, $rate]) {
            $slice = $upper === null ? Money::sub($pkp, $lower) : Money::sub(min2($pkp, $upper), $lower);
            if (Money::compare($slice, 0) > 0) {
                $tax = Money::add($tax, Money::mul($slice, $rate));
            }
            if ($upper === null || Money::compare($pkp, $upper) <= 0) {
                break;
            }
            $lower = $upper;
        }

        return Money::round(Money::prorate($tax, 1, 12));                  // per bulan
    }
}
```
Catatan implementasi: `min2()` bukan fungsi PHP — ganti dengan `Money::compare($pkp,$upper) < 0 ? $pkp : $upper`. Tambahkan pengali 120% bila `npwp` kosong **hanya bila pemilik setuju** (VERIFIKASI; default: tidak).

**Angka uji (wajib di `Pph21CalculatorTest`):** gaji bruto Rp 10.000.000/bulan, `TK/0`: tahunan 120.000.000; biaya jabatan 6.000.000; PKP = 120.000.000 − 6.000.000 − 54.000.000 = 60.000.000 → pajak 3.000.000/tahun → **250.000,00/bulan**. Gaji 8.000.000, `K/1`: 96.000.000 − 4.800.000 − 63.000.000 = 28.200.000 → 1.410.000/tahun → **117.500,00/bulan**. Gaji 5.000.000, `TK/0`: 60.000.000 − 3.000.000 − 54.000.000 = 3.000.000 → 150.000/tahun → **12.500,00**.

**Gate finalisasi (potongan):**
```php
public function finalize(string $ym): RedirectResponse
{
    Gate::authorize('manage', Payroll::class);
    [$year, $month] = array_map('intval', explode('-', $ym));
    $remaining = $this->lock->remainingCases($year, $month);
    if ($remaining > 0) {
        return back()->withErrors(['payroll' => __('payrolls.period_finalize_blocked_cases', ['count' => $remaining])]);
    }
    // ... generatePayroll per draft + audit ringkas
}
```

## 8. Cek lulus

- [ ] `vendor/bin/pint --test`, `vendor/bin/phpstan analyse --memory-limit=2G --no-progress`, `php artisan test --compact`, `php scripts/check-translations.php lang/en.json app resources/views` hijau (kecuali `test_preview_valid_xlsx_file`).
- [ ] Test lama tetap hijau tanpa dilemahkan: `PayrollCalculationTest`, `PayrollPeriodWizardTest`, `PayrollHistoryTest`, `PayrollMarkAsPaidTest`, `PayrollComponentsTest`, `DashboardMetricsTest`, `TenantIsolationTest`.
- [ ] `php artisan route:list --path=payrolls` menampilkan 11 route baru; `GET /payrolls/period/2026-11` **tidak** tertangkap `payrolls.show`.
- [ ] Perusahaan tanpa baris `payroll_settings` menghasilkan angka BPJS **identik** dengan sebelum fase ini.
- [ ] Tiap gap punya tes sukses + lintas-tenant + role-dilarang.
- [ ] Tidak ada `float` baru pada perhitungan uang; tidak ada kata "Tier" di teks baru.
- [ ] `php artisan migrate:fresh --seed` dan `migrate:rollback` (satu langkah per migrasi baru) berhasil.

## 9. Commit

Format Conventional Commits, Inggris, **tanpa Co-Authored-By**, tanpa push:
```
feat(payroll): per-company payroll settings and component scope (G44)
feat(payroll): pph21 calculator and correction diff preview (G43)
feat(payroll): period page, stages, lock and reopen (G41)
feat(payroll): case-based evaluation decisions gate finalization (G42)
feat(payroll): bank csv and period recap export (G50)
feat(payroll): employee 12-month history and export (G45)
feat(payroll): slip resend, draft watermark, viewed tracking (G46)
feat(dashboard): role payload, absent reminder, summary pdf (G21)
```

## 10. Pitfalls

1. **Urutan route** — `/payrolls/{payroll}` menelan semua `/payrolls/<satu-segmen>`; route statis baru (`settings`, `history/export`) harus di atasnya. Route `period/{ym}` punya dua segmen, tapi tetap letakkan di blok yang sama.
2. **Global scope tidak berlaku di rule `exists:`** — validasi id dengan `Model::findOrFail()` agar lintas-tenant 404.
3. **TER (PMK 168/2023) belum dibangun**: butuh tabel kategori A/B/C — minta pemilik/Finance; sampai itu `pph21_method=ter` ditolak. Jangan mengarang tabel.
4. **Jangan** mengubah status `draft/generated/paid` atau menambah "disetujui". Finalisasi massal ≠ setujui massal.
5. **Kunci periode** tidak boleh memblokir pembacaan (Taiwan baca-saja tetap lihat) dan tidak boleh memblokir `markAsPaid` secara tidak sengaja; test eksplisit.
6. **Privasi slip**: notifikasi kirim ulang **tanpa nominal**; tidak melampirkan PDF slip ke email (belum ada email slip; jangan membuat `PayslipAvailableMail`). Respons 403/404 tidak boleh menyebut angka.
7. **Float**: `Payroll` cast `decimal:2` mengembalikan string — jangan `(float)` untuk hitung; gunakan `Money`. Perhitungan lama yang masih `float` (`PayrollService`) dibiarkan; kode **baru** wajib `Money`.
8. Tes lama `PayrollEvaluation*` membaca kunci `affected`; **jangan** menghapusnya saat menambah `cases`.
9. Ketergantungan lintas-FB (`AttendanceCorrection`, `centralRequestEnabled`) bisa berbeda nama — cek FB-2a/FB-3a dulu (VERIFIKASI), jangan menebak.
10. `DashboardController` besar (608 baris): tambahkan **satu** kunci `role_payload`, jangan merombak.
11. Nilai default `pph21_method = manual` menjaga data produksi lama; mengganti ke `progressive` hanya oleh Admin dan **tidak** menghitung ulang slip yang sudah `generated`/`paid`.
12. Pertanyaan pemilik yang tersisa: (a) format file bank per bank; (b) rumus PPh 21 final + pengali non-NPWP; (c) apakah `missing_bank_account` boleh "ditandai benar"; (d) Taiwan boleh ekspor riwayat? (default tidak).
