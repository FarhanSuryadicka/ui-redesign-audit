# FB-6c · Backend — Portal Taiwan / Kantor Pusat (G76–G82)

Ikuti `00-aturan-dan-cara-kerja.md` dan **`FB-00-triase-gap.md` §3 (konvensi) + §4 (sub-item yang tidak dibangun)**. Repo `C:\PROJECT\External\System HR\web\`, branch `redesign/ui-v2`. Fase ini hanya backend (tanpa mengubah Blade selain yang disebut; tampilan dikerjakan **F8g**).

## 1. Tujuan

Membangun backend yang dibutuhkan layar Taiwan (`taiwan_account`, W-TW-01…19):

| Gap | Hasil |
|---|---|
| G76 | Zona waktu per akun (`Asia/Taipei`), simpan bahasa, jam ganda Taipei/WIB, format angka per locale |
| G77 | Payload beranda pusat (tren headcount, biaya IDR+NTD, turnover, sorotan risiko, ringkasan PDF) |
| G78 | `Minta info` + diskusi bertanda, kategori alasan tolak, jenis Barang/Dana, riwayat, pengingat lampiran gagal (**"Terjemahkan" = NANTI, jangan dibangun**) |
| G79 | Penyamaran NIK/alamat/rekening untuk akun pusat di level controller + ringkasan 4 tile |
| G80 | Konversi NTD di slip & laporan payroll, label Estimasi/Draf, ekspor ID/EN |
| G81 | Email ringkasan mingguan akun pusat, notifikasi via email, data banner gagal email |
| G82 | 403 khas Taiwan (nama objek/halaman, tanpa kebocoran data) + aksi "Minta HRD mengubah" |

**Aturan yang tidak boleh dilanggar:** `taiwan_account` **baca-saja**. Satu-satunya tulis: memutus tahap 4 `central_request` (`reimbursements.disburse-tier-4`, `reimbursements.reject`) dan — baru di fase ini — **menulis komentar diskusi / `Minta info` pada pengajuan pusat yang sedang di tahap 4** dan memicu "Minta HRD mengubah". Tidak ada setujui cuti/lembur/koreksi, tidak ada massal. Uang **hanya** lewat `App\Support\Money` (bcmath). Tidak ada teks "Tier N" di UI ("Tahap N").

## 2. Prasyarat

Cek tiap butir; bila belum ada, **berhenti dan lapor** (jangan membangun ulang):
1. **FB-1** selesai: `users.locale` tersimpan (`id`/`en` saja; bahasa hanya ID & EN), halaman error punya ID insiden (G20). Cek: `grep -n "SUPPORTED_LOCALES" app/Http/Middleware/SetLocaleMiddleware.php` → `['id','en']`.
2. **FB-4a** selesai: periode payroll (`App\Services\Payroll\PayrollPeriodService`, route `payrolls.period.*`), status periode final/draf terbaca dari model. VERIFIKASI nama kolom/metode status periode setelah FB-4a (tulis di laporan).
3. **FB-4b** selesai: tabel `exchange_rates` dan `App\Services\ExchangeRateService` dengan metode `rateFor(string $yearMonth, ?int $companyId = null): ?string` (kurs IDR→NTD sebagai string bcmath, `null` bila belum diatur). **Dipakai, jangan ditulis ulang.** Cek: `ls app/Services/ExchangeRateService.php`.
4. **FB-5** selesai: `App\Support\DataMasker` (BARU di FB-5) dengan metode minimal `nik(?string)`, `address(?string)`, `bankAccount(?string)`, `mask(string $field, ?string $value)` dan `appliesTo(User $user): bool` (true untuk `taiwan_account`). Cek: `ls app/Support/DataMasker.php`. Bila signature berbeda, **ikuti FB-5**, jangan mengubah file itu.
5. **FB-3a** selesai: helper `centralRequestEnabled` (metode di `App\Models\Company` atau `ApprovalAuthorizationService` — nama pasti: `Company::isCentralRequestEnabledFor(?int $companyId)` dan `ApprovalAuthorizationService::centralRequestEnabled(?int $companyId)`). Dipakai untuk menyembunyikan seluruh bagian pusat bila toggle perusahaan mati.
6. Branch `redesign/ui-v2`, `git status` bersih, gate baseline dicatat.

## 3. File wajib dibaca

Dokumen: `plan/F8g-web-taiwan.md` (tabel G76–G82 + §6 W-TW-01…19), `plan/F8c-web-keuangan.md` (W-KEU-14/15 + tabel G48/G49), `plan/F7-web-fondasi-umum.md` (G16), `FB-1-auth-akun-tenant.md`, `FB-4a-payroll.md`, `FB-4b-reimburse-pusat.md`, `FB-5-perusahaan.md`, `FB-3a-persetujuan-inti.md`, mockup `final/web-taiwan.html`.

Kode (semua sudah ada kecuali ditandai BARU):
- `web/app/Models/User.php` (`isTaiwanAccount()` baris ±158 = role `taiwan_account` **dan** `isInternalCompanyUser()`; `isReadOnlyViewer()` ±84; kolom `locale` dari migrasi `2026_11_06_110000_add_locale_to_users_table.php`).
- `web/app/Http/Controllers/LocaleController.php` (hanya `session`, GET `/locale/{locale}`), `web/app/Http/Middleware/SetLocaleMiddleware.php`, `web/app/Http/Middleware/ApiLocaleMiddleware.php`, `web/app/Support/UserLocale.php`.
- `web/app/Http/Controllers/DashboardController.php` (`index(Request, DashboardMetricsService)`), `web/app/Services/DashboardMetricsService.php`.
- `web/app/Models/Reimbursement.php` (kolom `taiwan_requisition_no`, `amount_twd` integer, `taiwan_decision_note`, `current_tier`, `status` **enum DB** — jangan ditambah nilai enum, lihat Pitfalls), `web/app/Models/ReimbursementItem.php`, `web/app/Models/ReimbursementAttachment.php`.
- `web/app/Http/Controllers/ReimbursementController.php` (`index`, `show`, `reject`, `disburseTier4` ±241, `printRequisition`), `web/app/Services/ReimbursementApprovalService.php` (`reject`, `disburseTaiwan`, `notifyNextApprovers`), `web/app/Policies/ReimbursementPolicy.php`.
- `web/app/Services/ApprovalAuthorizationService.php` (`reimbursementApprovalDenialReason` — tahap 4 hanya Taiwan).
- `web/app/Http/Controllers/PayrollController.php` (`slip`, `pdf`), `web/resources/views/payrolls/slip.blade.php`, `web/resources/views/payrolls/pdf.blade.php` (font `DejaVu Sans`).
- `web/app/Http/Controllers/ReportController.php` (`payrolls`, `turnover`; sudah memblokir ekspor untuk `taiwan_account`), `web/app/Http/Controllers/ReportExportController.php`, `web/app/Services/Reports/*`.
- `web/app/Http/Controllers/EmployeeController.php` (`index`, `show`), `web/app/Services/Employees/EmployeeProfileData.php`.
- `web/app/Services/UserNotificationService.php`, `web/app/Services/PushNotificationService.php`, `web/app/Mail/NewEmployeeWelcomeMail.php` (contoh Mailable), `web/config/mail.php`, `web/routes/console.php` (jadwal), `web/bootstrap/app.php` (`withExceptions`), `web/resources/views/errors/403.blade.php`, `web/resources/views/errors/guest-layout.blade.php`.
- `web/composer.json` → PDF = `barryvdh/laravel-dompdf`, Excel = `maatwebsite/excel`.
- Tes pola: `tests/Feature/PortalAccessTest.php`, `RbacAuthorizationTest.php`, `RouteAuthorizationMatrixTest.php`, `ReimbursementFourTierApprovalTest.php`, `TenantIsolationTest.php`, `I18nLocalizationTest.php`.

## 4. File boleh diubah / dibuat

**BARU** (semua di `web/`):
- Migrasi (prefix `2026_11_29_1…`): `database/migrations/2026_11_29_100000_add_timezone_and_taiwan_prefs_to_users_table.php`, `2026_11_29_100100_create_reimbursement_comments_table.php`, `2026_11_29_100200_add_info_request_and_category_to_reimbursements_table.php`, `2026_11_29_100300_create_hr_change_requests_table.php`, `2026_11_29_100400_create_mail_failures_table.php`.
- Model: `app/Models/ReimbursementComment.php`, `app/Models/HrChangeRequest.php`, `app/Models/MailFailure.php`.
- Service/Support: `app/Services/TaiwanDashboardService.php`, `app/Services/TaiwanReimbursementDiscussionService.php`, `app/Services/PayrollNtdConverter.php`, `app/Services/TaiwanWeeklySummaryService.php`, `app/Support/NumberFormatter.php` (nama: `LocaleNumber`), `app/Support/Timezones.php`.
- Controller: `app/Http/Controllers/AccountPreferenceController.php`, `app/Http/Controllers/ReimbursementDiscussionController.php`, `app/Http/Controllers/HrChangeRequestController.php`, `app/Http/Controllers/TaiwanDashboardController.php` (hanya unduh PDF).
- Request: `app/Http/Requests/Taiwan/UpdateAccountPreferenceRequest.php`, `StoreReimbursementCommentRequest.php`, `RejectCentralRequestRequest.php`, `StoreHrChangeRequestRequest.php`.
- Mail/Command/Listener: `app/Mail/TaiwanWeeklySummaryMail.php`, `app/Mail/TaiwanNotificationMail.php`, `app/Mail/HrChangeRequestMail.php`, `app/Console/Commands/SendTaiwanWeeklySummary.php`, `app/Listeners/RecordMailFailure.php`.
- Config: `config/taiwan.php` (kategori penolakan, hari SLA).
- View email/PDF: `resources/views/mail/taiwan-weekly-summary.blade.php`, `resources/views/mail/taiwan-notification.blade.php`, `resources/views/mail/hr-change-request.blade.php`, `resources/views/dashboard/taiwan-summary-pdf.blade.php`.
- Test: `tests/Feature/TaiwanPreferencesTest.php`, `TaiwanDashboardTest.php`, `TaiwanReimbursementDiscussionTest.php`, `TaiwanDataMaskingTest.php`, `PayrollNtdConversionTest.php`, `TaiwanWeeklySummaryTest.php`, `TaiwanForbiddenPageTest.php`.

**MODIFY**: `app/Models/User.php` (fillable `timezone`, `weekly_summary_opt_in`, `email_notifications`; helper `displayTimezone()`), `app/Models/Reimbursement.php` (fillable/casts + relasi `comments()`), `app/Models/ReimbursementItem.php` (`item_kind`), `app/Http/Middleware/SetLocaleMiddleware.php` (baca `users.locale` setelah session — **hanya bila FB-1 belum melakukannya**), `app/Http/Controllers/DashboardController.php` (tambahkan kunci `taiwan` ke data view, hanya untuk Taiwan), `app/Http/Controllers/ReimbursementController.php` (`reject` memakai `RejectCentralRequestRequest`, `show` memuat komentar, `index` kolom NTD/SLA), `app/Http/Controllers/EmployeeController.php`, `app/Http/Controllers/PayrollController.php`, `app/Http/Controllers/ReportController.php`, `app/Http/Controllers/ReportExportController.php` (penyamaran + NTD), `app/Services/ReimbursementApprovalService.php`, `app/Services/UserNotificationService.php` (cabang email Taiwan), `app/Policies/ReimbursementPolicy.php`, `bootstrap/app.php` (render 403 Taiwan), `resources/views/errors/403.blade.php` (**hanya bila F8g belum menyentuhnya**; kalau F8g sudah, kirim data lewat variabel view saja), `routes/web.php`, `routes/console.php`, `lang/en.json`, `lang/id/*.php`/`lang/en/*.php` bila perlu, `AppServiceProvider` (registrasi listener `MessageFailed` bila tidak auto-discover — VERIFIKASI).

**JANGAN**: `face-service\`, `mobile\`, `app/Support/DataMasker.php` (milik FB-5), `ExchangeRateService` (milik FB-4b), file mockup, migrasi lama. Jangan menambah nilai ke kolom `status` enum `reimbursements`.

## 5. Langkah bernomor

Satu langkah = satu commit kecil. Gate penuh sebelum tiap commit.

### Grup A — G76 (locale, zona waktu, format angka)
1. Migrasi `…100000_add_timezone_and_taiwan_prefs_to_users_table.php`: kolom `timezone` string(40) default `'Asia/Jakarta'`, `weekly_summary_opt_in` boolean default false, `email_notifications` boolean default false (setelah `locale`). Backfill: `UPDATE users SET timezone='Asia/Taipei', weekly_summary_opt_in=true, email_notifications=true WHERE role_id = (id role taiwan_account)`. `down()` hapus kolom. **cek:** `php artisan migrate` lalu `migrate:rollback --step=1` sukses.
2. `app/Support/Timezones.php`: konstanta `ALLOWED = ['Asia/Jakarta','Asia/Taipei']` dan `dualClock(CarbonInterface $now): array{primary:string,secondary:string,primary_label:string,secondary_label:string}` (Taipei UTC+8 / WIB UTC+7 → selisih 1 jam; label `Taipei`/`WIB`).
3. `app/Support/LocaleNumber.php`: `format(string|int|float $n, int $dec = 0, ?string $locale = null): string` — `id` → `1.234.567,89`; `en` → `1,234,567.89`; **tidak** untuk perhitungan, hanya tampilan. `ntd(string $amount)`/`idr(string $amount)` menambah prefiks `NT$ `/`Rp `.
4. `AccountPreferenceController@update` + `UpdateAccountPreferenceRequest` + route (langkah 12) menyimpan `locale`, `timezone`, `weekly_summary_opt_in` ke `users` **dan** `session('locale')`. **cek:** test G76.
5. `SetLocaleMiddleware`: bila session kosong dan `auth()->user()->locale` valid → pakai locale user (hanya bila FB-1 belum). **cek:** `I18nLocalizationTest` tetap hijau.

> Commit grup A.

### Grup B — G77 (beranda pusat)
6. `TaiwanDashboardService::payload(User $user, string $period = 'month'): array` (spesifikasi §6). Baca-saja, tenant-scoped otomatis (`Employee`, `Payroll` memakai `BelongsToCompany`).
7. `DashboardController@index`: bila `$user->isTaiwanAccount()` tambahkan `'taiwan' => $taiwanDashboard->payload($user)` ke data view; role lain tidak berubah. `TaiwanDashboardController@summaryPdf` + route `dashboard.taiwan-summary.pdf`.
8. View PDF `dashboard/taiwan-summary-pdf.blade.php` (font `DejaVu Sans`; teks hanya EN/ID).

> Commit grup B.

### Grup C — G78 (pengajuan pusat)
9. Migrasi `…100100_create_reimbursement_comments_table.php` dan `…100200_add_info_request_and_category_to_reimbursements_table.php` (spesifikasi §6).
10. Model `ReimbursementComment`, relasi, `TaiwanReimbursementDiscussionService` (`requestInfo`, `reply`, `note`), `ReimbursementDiscussionController`, FormRequest, route, policy `ReimbursementPolicy::discuss`.
11. `RejectCentralRequestRequest` + perubahan `ReimbursementController@reject` (kategori alasan untuk `central_request`; reimburse lokal tetap `decision_note` saja). `config/taiwan.php` daftar kategori. Kolom `item_kind` + `index` mengembalikan IDR+NTD+SLA.

> Commit grup C.

### Grup D — G79 (penyamaran) dan G80 (NTD)
12. Terapkan `DataMasker` di `EmployeeController@index/show`, `ReportController` (turnover, payroll), `ReportExportController` bila Taiwan — lewat satu helper `maskFor($user, array $row)` (spesifikasi §6). Ringkasan 4 tile di `EmployeeProfileData` (kunci `summary_tiles`).
13. `PayrollNtdConverter` + `PayrollController@slip/@pdf` + `ReportController@payrolls` + `ReportExportController::exportPayrolls` (spesifikasi §6).

> Commit grup D.

### Grup E — G81 (email) dan G82 (403)
14. Migrasi `…100400_create_mail_failures_table.php`, listener `RecordMailFailure`, `TaiwanWeeklySummaryMail`, `TaiwanNotificationMail`, `SendTaiwanWeeklySummary` + jadwal di `routes/console.php`, cabang email di `UserNotificationService`.
15. Migrasi `…100300_create_hr_change_requests_table.php`, `HrChangeRequestController@store`, `HrChangeRequestMail`, render 403 Taiwan di `bootstrap/app.php`.
16. Semua test §6, gate penuh, `lang/en.json` lengkap.

> Commit grup E.

## 6. Spesifikasi per gap

Semua tabel baru: `company_id` `foreignId->constrained('companies')->cascadeOnDelete()` + index, model memakai `BelongsToCompany`. Respons API/JSON memakai bentuk `{success, message, data, meta?}` (`ApiResponseTrait` dipakai di controller API; controller web mengembalikan redirect/View, dan JSON hanya untuk route `expectsJson`).

### G76 · Bahasa, zona waktu, format angka
- **Migrasi:** langkah 1 (kolom di `users`: `timezone`, `weekly_summary_opt_in`, `email_notifications`). Tidak ada tabel baru.
- **Model:** `User` fillable + metode `displayTimezone(): string` (`timezone` valid → itu; selain itu `config('app.timezone')`).
- **Service/Support:** `App\Support\Timezones`, `App\Support\LocaleNumber` (langkah 2–3).
- **Controller:** `AccountPreferenceController@update(UpdateAccountPreferenceRequest $request): RedirectResponse|JsonResponse`. Menyimpan ke `$request->user()`; `session()->put('locale', …)`; audit `account_preferences_updated` (old/new).
- **Route** (`routes/web.php`, di dalam `Route::withoutMiddleware('portal')` bersama `settings.account*` — grup yang sudah ada): `PUT /settings/account/preferences` → nama `settings.account.preferences`, middleware `auth` (tanpa permission khusus: preferensi pribadi). Route lama `GET /locale/{locale}` tetap (kompatibel), ditambah: bila user login, simpan juga ke `users.locale`.
- **FormRequest** `UpdateAccountPreferenceRequest`: `locale` `required|in:id,en`; `timezone` `required|in:Asia/Jakarta,Asia/Taipei`; `weekly_summary_opt_in` `sometimes|boolean` (hanya diterima bila `isTaiwanAccount()`, selain itu diabaikan).
- **Policy/Gate:** tidak perlu; hanya mengubah milik sendiri (`$request->user()`, tidak ada ID di input).
- **JSON** (`Accept: application/json`): `{"success":true,"message":"…","data":{"locale":"en","timezone":"Asia/Taipei","clock":{"primary":"08:52","primary_label":"Taipei","secondary":"07:52","secondary_label":"WIB"}}}`. Jam ganda dihitung server: `Timezones::dualClock(now())`, ditambahkan ke view global lewat View composer `layouts.app` (BARU di `AppServiceProvider`; **VERIFIKASI** letak composer yang sudah ada sebelum menambah).
- **Terjemahan:** `lang/en.json`: `Bahasa`, `Zona waktu`, `Ringkasan mingguan`, `Preferensi disimpan`. Format angka via `LocaleNumber`, **bukan** string di file bahasa.
- **Test** `TaiwanPreferencesTest`: (a) Taiwan menyimpan `en`+`Asia/Taipei` → `users` terisi; (b) `locale=fr` → 422; (c) role `manager_hrd` mengirim `weekly_summary_opt_in=1` → kolom tetap false; (d) tamu → redirect login; (e) `LocaleNumber::format('1234567.8', 1, 'id')` = `1.234.567,8`, `'en'` = `1,234,567.8`; (f) `dualClock` selisih tepat 1 jam. Lintas-tenant: tidak berlaku (data milik sendiri) — tulis test bahwa `user_id` di input **diabaikan**.
- **UI:** F8g W-TW-01/02/17 (pemilih `ID · EN`, jam ganda di topbar).

### G77 · Payload beranda pusat
- **Migrasi:** tidak ada.
- **Service** `TaiwanDashboardService::payload(User $user, string $period = 'month'): array` (`$period` ∈ `month|quarter|year`, selain itu `month`). Isi (semua dari model tenant-scoped; uang dengan `Money`):
  - `headcount`: `{current:int, series:[{month:'2026-06', total:int, joined:int, left:int}] (6 bulan), joined_this_period:int, left_this_period:int}`. Sumber: `Employee` (`join_date`, kolom resign/`status` — VERIFIKASI nama kolom tanggal keluar di `app/Models/Employee.php`).
  - `payroll_cost`: `{period:'2026-11', idr:string, ntd:?string, rate:?string, rate_period:?string, is_estimate:bool, previous:{idr:string, ntd:?string}, delta_pct:?string}`. `ntd = Money::mul(idr, rate)` bila `ExchangeRateService::rateFor($ym)` ada, selain itu `null`. `is_estimate` true bila periode belum final (FB-4a).
  - `turnover`: `{rate_pct:string, left:int, avg_headcount:string, previous_rate_pct:?string}` (bcmath, 2 desimal).
  - `risks`: array maks 5 `{key, severity:'warning'|'info', text, link}` — aturan tetap: kehadiran < 90%; lembur > 40 jam rata-rata; kontrak berakhir ≤ 30 hari; pengajuan pusat menunggu Taiwan > `config('taiwan.sla_days')` (7); payroll belum final tanggal ≥ 25. Teks lewat `__()` dengan placeholder.
  - `central_queue`: `{waiting:int, amount_idr:string, amount_ntd:?string, oldest_days:?int}`; **hanya** bila `centralRequestEnabled` (FB-3a), selain itu `null`.
  - `clock`: `Timezones::dualClock(now())`.
- **Controller:** `DashboardController@index` (langkah 7). `TaiwanDashboardController@summaryPdf(Request): Response` → `Pdf::loadView('dashboard.taiwan-summary-pdf', …)->download('ringkasan-pusat-YYYY-MM.pdf')`.
- **Route:** `GET /dashboard/taiwan-summary.pdf` → nama `dashboard.taiwan-summary.pdf`, dalam grup `['auth','portal']` + `permission:view_dashboard` + `role:taiwan_account,super_admin,manager_hrd,ceo` (VERIFIKASI role yang boleh; default hanya `taiwan_account`).
- **FormRequest:** query `period` `in:month,quarter,year` via `$request->validate`.
- **Policy:** controller memanggil `abort_unless($user->isTaiwanAccount() || $user->isSuperAdmin(), 403)`.
- **JSON:** untuk `Accept: application/json` pada `/dashboard`: `data.taiwan = payload` (bentuk di atas); angka uang selalu **string**, bukan float.
- **Terjemahan:** teks risiko, label tile, `Estimasi`, `Unduh ringkasan` (en).
- **Test** `TaiwanDashboardTest`: (a) Taiwan perusahaan A mendapat `headcount.current` = jumlah karyawan aktif A saja (bukan B); (b) tanpa kurs → `ntd` null, dengan kurs `0.002100` dan idr `10000000.00` → `ntd` = `21000.00`; (c) `employee` role memanggil PDF → 403; (d) `manager_hrd` tanpa izin → 403 pada PDF; (e) `central_queue` null saat toggle perusahaan mati; (f) tidak ada query N+1 berlebih (pakai pola `EmployeeIndexQueryBudgetTest`).
- **UI:** F8g W-TW-01.

### G78 · Pengajuan ke pusat (Minta info, kategori, riwayat)
- **Migrasi `…100100_create_reimbursement_comments_table.php`:** `id`; `company_id` (FK, index); `reimbursement_id` `foreignId->constrained('reimbursements')->cascadeOnDelete()`; `user_id` `foreignId->constrained('users')->cascadeOnDelete()`; `type` string(20) (`request_info|reply|note`); `body` text; `visibility` string(10) default `'shared'` (`shared` = semua peserta alur; `internal` = hanya Taiwan, dipakai `note`); timestamps. Index `(reimbursement_id, created_at)`.
- **Migrasi `…100200_add_info_request_and_category_to_reimbursements_table.php`:** pada `reimbursements`: `info_requested_at` timestamp null, `info_requested_by` `foreignId` null → `users` `nullOnDelete`, `info_resolved_at` timestamp null, `rejection_category` string(40) null. Pada `reimbursement_items`: `item_kind` string(10) default `'dana'` (`barang|dana`). **Jangan** mengubah kolom `status` (enum DB): "menunggu info" = `info_requested_at NOT NULL AND info_resolved_at IS NULL`, status tetap `pending_taiwan`/`sent_to_central`.
- **Model:** `ReimbursementComment` (`BelongsToCompany`; relasi `reimbursement()`, `author()`; accessor `author_label` = nama + role); `Reimbursement::comments()` `hasMany` urut `created_at`; helper `Reimbursement::isAwaitingInfo(): bool`.
- **Config `config/taiwan.php`:** `'rejection_categories' => ['available_at_hq','budget_exceeded','incomplete_documents','policy','other']`, `'sla_days' => 7`, `'sla_warning_days' => 5`.
- **Service** `TaiwanReimbursementDiscussionService`:
  - `requestInfo(Reimbursement $r, User $actor, string $body): ReimbursementComment` — syarat: `central_request`, tahap 4, actor Taiwan (`ApprovalAuthorizationService::reimbursementApprovalDenialReason($actor, $r) === null`). Set `info_requested_at/by`, `info_resolved_at = null`; kirim notifikasi in-app + push ke pemohon dan ke `rd_leader`/`general_manager` perusahaan itu lewat `ReimbursementApprovalService::notifyNextApprovers` (atau `UserNotificationService`); audit `central_request_info_requested`.
  - `reply(Reimbursement $r, User $actor, string $body)` — boleh pemohon (employee pemilik), `manager_hrd`, `general_manager`, `rd_leader`, `ceo` **di perusahaan yang sama**; set `info_resolved_at = now()` bila actor bukan Taiwan.
  - `note(…)` — hanya Taiwan, `visibility = internal`.
  Semua dalam `DB::transaction` + `lockForUpdate` pada pengajuan.
- **Controller** `ReimbursementDiscussionController@store(StoreReimbursementCommentRequest $request, Reimbursement $reimbursement)`; implicit binding sudah tenant-scoped (`CompanyScope`) → perusahaan lain = 404.
- **Route** (`routes/web.php`, dalam grup `['auth','portal']`): `POST /reimbursements/{reimbursement}/comments` → nama `reimbursements.comments.store`. Tanpa `permission:` baru; otorisasi di `ReimbursementPolicy::discuss`.
- **FormRequest** `StoreReimbursementCommentRequest`: `type` `required|in:request_info,reply,note`; `body` `required|string|min:3|max:1000`.
- **FormRequest** `RejectCentralRequestRequest`: `decision_note` `required|string|min:3|max:500` (sama seperti kode sekarang); `rejection_category` `required_if:type central_request`→ pakai `Rule::requiredIf(fn() => $this->route('reimbursement')->type === 'central_request')`, `in:` nilai `config('taiwan.rejection_categories')`. `ReimbursementController@reject` menyimpan `rejection_category`.
- **Policy** `ReimbursementPolicy::discuss(User $user, Reimbursement $r): bool`: `false` bila `$r->company_id !== $user->company_id` (kecuali super_admin); Taiwan → hanya `central_request` tahap 4; pemohon → hanya miliknya dan hanya bila `isAwaitingInfo()`; peran lain di atas → `central_request` saja. **Taiwan tidak boleh** `discuss` pada `type = reimburse`.
- **JSON** (untuk `expectsJson`): `{"success":true,"message":"Pesan terkirim","data":{"id":12,"type":"request_info","body":"…","author":{"name":"…","role":"taiwan_account"},"created_at":"2026-11-29T09:10:00+08:00","awaiting_info":true}}`. Daftar komentar di `reimbursements.show` (view data `comments`) — komentar `internal` **hanya** terlihat Taiwan + super_admin.
- **Index:** `ReimbursementController@index` menambah per baris `amount_ntd_estimate` (`Money::mul(total_amount, rate)` bila kurs ada), `age_days` (hari sejak `ceo_approved_at`), `sla` (`ok|warning|overdue` memakai `config('taiwan.sla_days')`/`sla_warning_days`), `item_kind` ringkas; tab `riwayat` (`?status=history` = status `paid|rejected|cancelled` untuk `central_request`). Kurs dari `ExchangeRateService::rateFor` (FB-4b).
- **Pengingat lampiran gagal:** `ReimbursementAttachment` sudah menyimpan `path`; tambahkan di `show` data `attachments[].missing` = `! Storage::disk(...)->exists($path)` (VERIFIKASI disk yang dipakai di `ReimbursementController::show`). UI menampilkan baris "Coba lagi" (reload) — tidak ada endpoint baru.
- **Tidak dibangun:** "Terjemahkan" (NANTI, FB-00 §4).
- **Terjemahan:** label kategori (`Barang tersedia di pusat`, `Melebihi anggaran`, `Dokumen belum lengkap`, `Tidak sesuai kebijakan`, `Lainnya`), `Minta info`, `Menunggu info`, `Barang`, `Dana`, `Umur`, `Riwayat` — en.
- **Test** `TaiwanReimbursementDiscussionTest`: (a) Taiwan `request_info` pada pengajuan tahap 4 → komentar + `awaiting_info`; (b) pemohon membalas → `info_resolved_at` terisi; (c) Taiwan perusahaan B mengakses pengajuan perusahaan A → 404; (d) `manager_hrd` mencoba `type=request_info` → 403; (e) Taiwan pada pengajuan `reimburse` lokal → 403; (f) Taiwan di tahap < 4 → 403/422; (g) komentar `internal` tidak muncul bagi pemohon; (h) `reject` tanpa `rejection_category` untuk `central_request` → 422; (i) `status` enum tidak berubah setelah `request_info`. Perbarui `ReimbursementFourTierApprovalTest` hanya bila `reject` kini mewajibkan kategori (sebut di laporan).
- **UI:** F8g W-TW-03/04/05, F8c W-KEU-14/15.

### G79 · Penyamaran data untuk akun pusat + 4 tile
- **Migrasi:** tidak ada.
- **Support:** `App\Support\DataMasker` (**milik FB-5; hanya dipanggil**). Di fase ini hanya tambah helper di `app/Http/Controllers/Concerns/MasksForCentral.php` (BARU): `protected function maskFor(?User $user, array $row, array $fields): array` — bila `DataMasker::appliesTo($user)` maka tiap `$fields` diproses `DataMasker::mask($field, $value)`; selain itu kembalikan apa adanya. Field yang disamarkan: `nik`/`national_id`, `address`, `bank_account`/`account_number`, `npwp`, `bpjs_number` (VERIFIKASI nama kolom di `app/Models/Employee.php` dan `EmployeeProfileData`).
- **Controller:** `EmployeeController@index/show` (data array yang dikirim ke view diproses `maskFor`; Blade **tidak** boleh membaca atribut mentah model untuk Taiwan — ubah view bila perlu: gunakan variabel `$profile` hasil masker), `ReportController@turnover/@payrolls`, `ReportExportController` (Taiwan sudah diblokir ekspor; tetap pasang masker sebagai pertahanan berlapis), `PayrollController@slip` (rekening disamarkan). Penyamaran dilakukan **di controller/service**, bukan di Blade/JS.
- **Ringkasan 4 tile** (`EmployeeProfileData::summaryTiles(Employee $e): array`): `{attendance:{present_pct:string, late:int}, leave:{taken:int, remaining:?string}, overtime:{hours:string}, cost:{idr:string, ntd:?string, is_estimate:bool}}` bulan berjalan; `cost` **hanya** ada bila actor boleh melihat gaji (`isTaiwanAccount()` menurut aturan F8g: tab Gaji disembunyikan → `cost` = total biaya perusahaan agregat? **VERIFIKASI** dengan pemilik apakah Taiwan boleh melihat biaya per karyawan; default: `cost` = `null`).
- **Route:** tidak ada baru (memakai `employees.index`, `employees.show`).
- **Policy:** `EmployeePolicy::view` tetap; tidak dilonggarkan.
- **JSON:** field disamarkan format tetap: NIK `3174••••••••0001` (4 awal + `•` + 4 akhir), alamat `Jakarta Selatan, ••••` (kota saja), rekening `••••••7890` (4 akhir). Tambahkan flag `masked:true` pada objek.
- **Terjemahan:** `Data disamarkan untuk akun pusat` — en.
- **Test** `TaiwanDataMaskingTest`: (a) Taiwan melihat `employees.show` → respons **tidak** mengandung NIK/rekening lengkap (`assertDontSee`) tetapi mengandung bentuk samar; (b) `manager_hrd` perusahaan sama melihat data lengkap; (c) Taiwan perusahaan B → 404 pada karyawan A; (d) `employee` role → 403 portal; (e) report turnover Taiwan tanpa kolom nama (selaras G60).
- **UI:** F8g W-TW-06/07.

### G80 · NTD pada slip & laporan payroll
- **Migrasi:** tidak ada (kurs di `exchange_rates`, FB-4b).
- **Service** `PayrollNtdConverter`:
  - `convert(string $idr, string $yearMonth, ?int $companyId = null): array{ntd:?string, rate:?string, label:string}` — `rate = ExchangeRateService::rateFor(...)`; `ntd = Money::round(Money::mul($idr, $rate), 2)` bila rate ada; `label` = `'final'|'estimate'|'draft'` dari status payroll/periode (`draft` bila payroll `draft`, `estimate` bila periode belum final atau kurs belum final, `final` selain itu — status exact **VERIFIKASI** setelah FB-4a/4b).
  - `forPayroll(Payroll $p): array` → `{idr:{gross,deductions,net}, ntd:{…}|null, rate, rate_period, label}`.
- **Controller:** `PayrollController@slip/@pdf` menerima query `?lang=id|en` dan `?currency=idr|ntd|both` (default: Taiwan `both`, lainnya `idr`); `ReportController@payrolls` + `ReportExportController::exportPayrolls` menambah kolom `NTD` dan baris kurs bila `currency` mencakup ntd. Karyawan (slip sendiri) **tidak** melihat NTD (hanya `isTaiwanAccount()`, `manager_hrd`, `super_admin`).
- **Route:** tidak ada baru; query tambahan. FormRequest inline: `lang` `in:id,en`, `currency` `in:idr,ntd,both`.
- **PDF:** hanya `id`/`en` (font `DejaVu Sans` cukup). Excel (`maatwebsite/excel`) tanpa masalah font.
- **Label Estimasi/Draf:** slip `Payroll.status = 'draft'` → watermark/label `Draf`; kurs bukan final → `Estimasi`. Label ikut ke PDF.
- **JSON:** `data.ntd = {"net":"21000.00","rate":"0.002100","rate_period":"2026-11","label":"estimate"}`; `null` seluruhnya bila kurs belum ada (UI menampilkan "Kurs belum diatur").
- **Terjemahan:** `Estimasi`, `Draf`, `Kurs acuan`, `Kurs belum diatur`, `Total NTD` — en.
- **Test** `PayrollNtdConversionTest`: (a) `idr=10000000.00`, rate `0.002100` → `21000.00` (bcmath, tanpa float); (b) tanpa kurs → `ntd` null; (c) karyawan biasa membuka slip sendiri → tidak ada NTD; (d) Taiwan perusahaan B membuka slip perusahaan A → 404; (e) `currency=ntd` oleh `employee` diabaikan; (f) `lang=zh` → 422; (g) Excel payroll mengandung kolom NTD untuk Taiwan.
- **UI:** F8g W-TW-12/15, F8c W-KEU-11.

### G81 · Email ringkasan mingguan, notifikasi email, banner gagal
- **Migrasi `…100400_create_mail_failures_table.php`:** `id`; `company_id` null FK; `user_id` null FK; `mailable` string(120); `recipient` string(190); `error` text; `created_at`. Index `(company_id, created_at)`. (Keputusan: tabel sendiri, bukan `failed_jobs`, supaya tenant-scoped dan bisa dibaca banner.)
- **Model** `MailFailure` (`BelongsToCompany`, `$timestamps=false`).
- **Mail:** `TaiwanWeeklySummaryMail` (isi dari `TaiwanWeeklySummaryService::build(Company, CarbonImmutable $weekStart): array` = headcount ±, kehadiran, lembur, biaya IDR+NTD, pengajuan pusat menunggu; **tanpa PII** — hanya angka agregat), `TaiwanNotificationMail` (judul + tautan; bahasa penerima `UserLocale::of($user)`).
- **Command** `taiwan:weekly-summary` (`SendTaiwanWeeklySummary`): untuk tiap `Company` aktif, `TenantContext` paksa perusahaan (pola job per-tenant; lihat `TenantContext::$forcedCompanyId`/metode `force` — VERIFIKASI nama metode), cari `User` `taiwan_account` perusahaan itu dengan `weekly_summary_opt_in = true` dan email valid → `Mail::to()->queue(...)`. Jadwal di `routes/console.php`: `Schedule::command('taiwan:weekly-summary')->weeklyOn(1, '08:00')->timezone('Asia/Taipei')->withoutOverlapping();`.
- **Notifikasi email:** `UserNotificationService` — bila penerima `isTaiwanAccount()` dan `email_notifications = true`, kirim `TaiwanNotificationMail` **sebagai pengganti** push (Taiwan tidak memakai mobile). In-app tetap dibuat.
- **Listener** `RecordMailFailure` pada event `Illuminate\Mail\Events\MessageFailed`? (Laravel tidak selalu memicu event ini untuk antrean) — implementasi andal: `failed()` method pada Mailable queued (`public function failed(Throwable $e): void`) yang membuat `MailFailure`. **VERIFIKASI** pendekatan di Laravel 13 sebelum memilih; tulis di laporan.
- **Controller/route (banner):** data banner di View composer `layouts.app` untuk Taiwan/HRD: `mailFailuresLast7Days` = `MailFailure::where('created_at','>=',now()->subDays(7))->count()` (scope tenant otomatis). Tidak ada route baru; tombol "Coba kirim ulang" = **VERIFIKASI** (default: tidak dibangun).
- **Policy:** command berjalan di konsol; tidak ada akses web.
- **JSON:** tidak ada (email). Struktur mail ringkasan: subjek `Ringkasan mingguan HR · {perusahaan} · {tanggal}`.
- **Terjemahan:** semua teks email via `__()` dengan locale penerima — en.
- **Test** `TaiwanWeeklySummaryTest` (`Mail::fake()`): (a) hanya Taiwan opt-in perusahaan A menerima ringkasan A; (b) Taiwan B tidak menerima data A (isi mail tidak mengandung angka A); (c) `opt_in=false` → tidak terkirim; (d) isi tidak mengandung NIK/nama karyawan; (e) notifikasi Taiwan `email_notifications=true` → `TaiwanNotificationMail` terkirim dan push **tidak** dikirim; (f) `MailFailure` tercatat saat gagal dan banner count benar, tidak melihat milik tenant lain.
- **UI:** F8g W-TW-17 (toggle ringkasan, banner gagal email).

### G82 · 403 khas Taiwan + "Minta HRD mengubah"
- **Migrasi `…100300_create_hr_change_requests_table.php`:** `id`; `company_id` FK index; `requested_by` FK users; `target_type` string(60) (mis. `employee`, `attendance`, `leave_request`); `target_id` unsignedBigInteger null; `target_label` string(190) (nama objek, **tanpa** data sensitif); `page` string(120); `note` text null; `status` string(20) default `'open'`; timestamps. Index `(company_id, status)`.
- **Model** `HrChangeRequest` (`BelongsToCompany`).
- **Render 403** di `bootstrap/app.php` (`withExceptions`): untuk `AuthorizationException`/`HttpException` 403 dengan user `isReadOnlyViewer()` Taiwan, tampilkan `errors.403` dengan variabel `$forbiddenContext = ['page'=>…, 'object_label'=>…, 'can_request_hr'=>true]`. `object_label` **hanya** dari jenis halaman (`Ubah absen`, `Setujui cuti`, `Ubah karyawan`) dan nama objek yang **memang boleh dilihat** Taiwan (nama karyawan boleh; **tidak** nominal gaji/NIK/rekening — selaras G85 TOLAK). Peta route → label di `config/taiwan.php` kunci `forbidden_labels` (`employees.edit` → `Ubah data karyawan`, dst.). Route tak dikenal → label generik `Halaman ini`.
- **Controller** `HrChangeRequestController@store(StoreHrChangeRequestRequest)`: membuat `HrChangeRequest`, mengirim `HrChangeRequestMail` ke semua `manager_hrd` aktif **perusahaan yang sama** + notifikasi in-app; audit `hr_change_requested`. Rate limit: `throttle:5,1` + maks 1 permintaan terbuka per `(requested_by, target_type, target_id)` per jam (cek di controller → 429/422 pesan ramah).
- **Route:** `POST /hr-change-requests` → nama `hr-change-requests.store`, middleware `['auth','portal','role:taiwan_account','throttle:5,1']`.
- **FormRequest** `StoreHrChangeRequestRequest`: `target_type` `required|in:employee,attendance,leave_request,overtime,payroll,shared_file`; `target_id` `nullable|integer`; `page` `required|string|max:120`; `note` `nullable|string|max:500`. `target_label` **dihitung server** (resolve objek lewat model tenant-scoped; bila tidak ditemukan/lintas-tenant → label generik, **bukan** error yang membocorkan keberadaan).
- **Policy:** `role:taiwan_account` saja (HRD tidak membuat permintaan ke dirinya).
- **JSON:** `{"success":true,"message":"Permintaan dikirim ke HRD","data":{"id":3,"status":"open"}}`; 429 `{"success":false,"message":"Terlalu banyak permintaan. Coba lagi nanti.","code":"too_many_requests"}`.
- **Terjemahan:** `Minta HRD mengubah`, `Permintaan dikirim ke HRD`, `Halaman ini`, label `forbidden_labels` — en.
- **Test** `TaiwanForbiddenPageTest`: (a) Taiwan membuka `GET /employees/{id}/edit` → 403 dengan konteks khas (nama halaman), **tidak** ada NIK/gaji di HTML; (b) POST permintaan → `HrChangeRequest` + `Mail::assertSent` ke `manager_hrd` perusahaan sama saja; (c) HRD perusahaan B tidak menerima; (d) `target_id` milik perusahaan B → permintaan tetap dibuat tanpa nama (label generik) atau ditolak 404 — pilih **label generik**, test memastikan tidak ada nama karyawan B di respons/email; (e) role `manager_hrd` POST → 403; (f) request ke-6 dalam semenit → 429; (g) role non-Taiwan melihat 403 standar tanpa tombol.
- **UI:** F8g W-TW-18 (langkah 13).

## 7. Potongan kode

**Kode 1 — konversi NTD tanpa float (G80):**
```php
// app/Services/PayrollNtdConverter.php
public function convert(string $idr, string $yearMonth, ?int $companyId = null): array
{
    $rate = $this->rates->rateFor($yearMonth, $companyId); // string|null dari FB-4b

    return [
        'ntd'   => $rate === null ? null : Money::round(Money::mul($idr, $rate), 2),
        'rate'  => $rate,
        'label' => $this->labelFor($yearMonth),
    ];
}
```

**Kode 2 — policy diskusi (G78):**
```php
public function discuss(User $user, Reimbursement $r): bool
{
    if (! $user->isSuperAdmin() && $r->company_id !== $user->company_id) {
        return false;
    }
    if ($r->type !== 'central_request') {
        return false;
    }
    if ($user->isTaiwanAccount()) {
        return in_array($r->status, ['pending_taiwan', 'sent_to_central'], true) || (int) $r->current_tier === 4;
    }
    if ($user->employee_id === $r->employee_id) {
        return $r->isAwaitingInfo();
    }

    return $user->isRdLeader() || $user->isGeneralManager() || $user->isCeo() || $user->isManagementHRD();
}
```

**Kode 3 — penyamaran di controller (G79):**
```php
// di EmployeeController@show, setelah menyusun $profile (array)
$profile = $this->maskFor($request->user(), $profile, ['nik', 'address', 'bank_account', 'npwp', 'bpjs_number']);
return view('employees.show', ['profile' => $profile, 'employee' => $employee, /* … */]);
```

**Kode 4 — jadwal mingguan (G81), `routes/console.php`:**
```php
Schedule::command('taiwan:weekly-summary')
    ->weeklyOn(1, '08:00')
    ->timezone('Asia/Taipei')
    ->withoutOverlapping();
```

## 8. Cek lulus

Dari `web\`:
```bash
vendor/bin/pint --test
vendor/bin/phpstan analyse --memory-limit=2G --no-progress
php artisan test --compact
php scripts/check-translations.php lang/en.json app resources/views
php artisan migrate:fresh --seed   # lalu: php artisan migrate:rollback --step=5 sukses
```
Cek manual (akun `taiwan@aranus.local`, sandi `password`):
- [ ] `GET /dashboard` JSON memuat `data.taiwan` dengan uang berupa string.
- [ ] Detail karyawan: NIK/rekening berbentuk samar; akun `hrd@aranus.local` melihat lengkap.
- [ ] `Minta info` pada pengajuan pusat tahap 4 → pemohon mendapat notifikasi; balasan membersihkan "menunggu info".
- [ ] Slip dengan kurs terisi menampilkan NTD + label; tanpa kurs "Kurs belum diatur".
- [ ] `php artisan taiwan:weekly-summary` (dengan `MAIL_MAILER=log`) menulis email tanpa PII.
- [ ] 403 Taiwan memuat nama halaman, tanpa angka gaji/NIK.
- [ ] Tidak ada rute/aksi tulis baru untuk Taiwan selain yang di §1.
- [ ] Setiap tes lintas-tenant & role-dilarang pada §6 ada dan hijau.

## 9. Commit

Satu commit per grup (A–E), bahasa Inggris, Conventional Commits, **tanpa Co-Authored-By**, tanpa push/merge:
- `feat(taiwan): per-user timezone, locale persistence and number formatting`
- `feat(taiwan): central dashboard payload and summary pdf`
- `feat(central-request): request-info discussion, rejection categories, sla`
- `feat(taiwan): mask sensitive employee data and add ntd conversion on payroll`
- `feat(taiwan): weekly summary email, email notifications and hr change request`

## 10. Pitfalls

1. **`reimbursements.status` adalah enum DB** — menambah `info_requested` memerlukan alter enum (rawan di SQLite/MySQL). Karena itu "menunggu info" memakai kolom timestamp, **jangan** diganti.
2. `amount_twd` di `reimbursements` bertipe **integer** (TWD bulat) — itu nominal keputusan Taiwan; jangan disamakan dengan konversi estimasi `decimal` (2 desimal) di G80. Jangan mengubah tipe kolom lama.
3. `isTaiwanAccount()` juga mensyaratkan `isInternalCompanyUser()` — pakai helper itu, bukan membandingkan nama role.
4. Penyamaran wajib di **controller/service**; Blade/JS bukan lapisan keamanan. Jangan menaruh nilai asli di atribut HTML (`data-*`) lalu menyembunyikannya.
6. Job/command lintas tenant berjalan tanpa user login → `TenantContext::currentCompanyId()` = null (tidak di-scope). Selalu paksa tenant per perusahaan di `taiwan:weekly-summary`, atau data perusahaan lain akan bocor ke email.
7. Pesan 403/404 **tidak boleh** mengandung nominal slip, NIK, rekening, atau nama objek lintas-tenant (G85 ditolak).
8. Taiwan tidak boleh menjadi pemutus untuk cuti/lembur/koreksi/reimburse lokal; `discuss` hanya untuk `central_request` tahap 4.
9. Teks UI: "Tahap N", bukan "Tier N"; "HRMS" tetap nama produk; bahasa hanya ID & EN; tidak ada teks 中文 di Blade/JSON.
10. "Terjemahkan" (mesin terjemah) **tidak** dibangun; tombol disembunyikan di UI.
11. Bila `centralRequestEnabled` mati untuk perusahaan, semua endpoint/kartu pusat (G77 `central_queue`, G78) harus 404/`null`, bukan error.
12. Tanggal migrasi memakai prefix `2026_11_29_1…`; jangan mengubah nama migrasi yang sudah dibuat fase FB lain.

## VERIFIKASI (rangkuman)
Nama kolom tanggal keluar & kolom sensitif di `Employee`; status periode setelah FB-4a; signature `DataMasker`/`ExchangeRateService`/`centralRequestEnabled`; role yang boleh unduh PDF ringkasan; Taiwan boleh lihat biaya per karyawan; pendekatan pencatatan kegagalan email di Laravel 13; metode paksa-tenant di `TenantContext`; letak View composer `layouts.app`; disk lampiran reimburse.
