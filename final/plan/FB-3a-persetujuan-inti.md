# FB-3a · Persetujuan inti (toggle pusat, riwayat keputusan, ringkasan approver, inbox, eskalasi)

> Fase backend. Gap: **G2, G3, G5, G22, G65** (semua BANGUN; lihat `FB-00-triase-gap.md` §5). Repo: `web\` saja. Baca `FB-00` §3 (aturan umum) dan §4 (sub-item yang TIDAK dibangun) lebih dulu.

## 1. Tujuan

Membangun fondasi backend persetujuan yang dipakai mobile approver (F6), inbox web Management (F8a), dan pengaturan alur admin (F8e):

1. **G2** — saklar per perusahaan "alur pengajuan ke pusat (4 tahap)". Alur `central_request` (Karyawan → R&D Software Engineering Leader → General Manager → CEO → Kantor Pusat Taiwan) hanya berlaku bila saklar **aktif**. Sekarang alur dibatasi *hard-code* ke perusahaan PTI lewat `Company::isInternalCompany()` dan `User::isInternalCompanyUser()`.
2. **G3** — riwayat keputusan approver (tabel `approval_decisions`, endpoint mobile + web).
3. **G5** — ringkasan beranda approver (jumlah menunggu, belum absen, filter departemen, cari).
4. **G22** — inbox lanjutan: jenis item `attendance_correction` & tinjauan absen, filter umur/urut, deep link `?open=`, detail satu item, payload umur/overdue.
5. **G65** — eskalasi otomatis (kolom di `approval_settings` + perintah terjadwal) dan jenis `attendance_correction` di alur persetujuan.

**Aturan yang TIDAK berubah (keputusan pemilik):** semua jenis selain `central_request` = **satu keputusan** oleh General Manager / Asisten GM / Management (`manager_hrd`). Tidak ada Tier 1/2/3, tahap Finance, persetujuan atasan langsung, atau aturan "> Rp 5 jt". **Tidak ada setujui massal** — `G22` sub-item "setujui massal campuran" = **TOLAK**. **Tidak ada geser-untuk-konfirmasi.**

## 2. Prasyarat

- F0, F1 selesai (branch `redesign/ui-v2` ada di `web\`, gate hijau).
- **FB-1** selesai (G6 mengisi `company` di profil; G13 preferensi notifikasi persetujuan dipakai saat eskalasi/ringkasan).
- **FB-2a** selesai: harus sudah ada tabel `attendance_corrections`, model `App\Models\AttendanceCorrection`, service `App\Services\AttendanceCorrectionService` (**BARU di FB-2a**), dan permission/nama izin keputusan koreksi. Fase ini hanya **memakai** — jangan membuatnya di sini. Bila belum ada → **berhenti dan lapor**.
- `git status` bersih di `web\`.
- Antarmuka yang **dikonsumsi dari FB-3b** (hanya kontrak, dibangun di FB-3b): `App\Services\LeaveContextService::forLeave(LeaveRequest $leave): array` dan `App\Services\LeaveContextService::forOvertime(Overtime $overtime): array`. Di fase ini, bila kelas belum ada, payload item memakai kunci `context => null` (jangan mengarang isinya).

## 3. File wajib dibaca

(Semua sudah ada; baris acuan per 18 Nov 2026.)

| File | Kenapa |
|---|---|
| `web/app/Services/ApprovalAuthorizationService.php` | Seluruh aturan izin. `allowedRolesFor()` (privat, baris ±158), `reimbursementApprovalDenialReason()` (baris ±78; cabang `central_request` baris ±90–127). |
| `web/app/Models/User.php` baris ±100–165 | `isInternalCompanyUser()`, `isCeo()`, `isRdLeader()`, `isTaiwanAccount()`, `isGeneralManager()` — ketiga peran pusat dikunci ke PTI di sini. |
| `web/app/Models/Company.php` | `isInternalCompany()` baris ±66; `$fillable`; `casts()`. |
| `web/app/Http/Controllers/ApprovalController.php` | Inbox web: `index()` (baris 28), `batchApproveOvertimes()` (baris 252), `isOverdue()`, id item `leave_{id}`. |
| `web/app/Http/Controllers/Api/ApprovalApiController.php` | `TYPE_ALIASES`, `index()` (71), `approve()` (199), `reject()` (243), `teamAttendanceToday()` (302), `findRecord()`, `decisionPayload()`, `formatLeave/Overtime/Reimbursement`. |
| `web/app/Services/LeaveApprovalService.php`, `OvertimeApprovalService.php`, `ReimbursementApprovalService.php` | Titik hook pencatatan keputusan (§6.G3). |
| `web/app/Services/ApprovalPushService.php` | `detailPayload()` (deep link push: `{screen,type,id}`). |
| `web/app/Models/ApprovalSetting.php` + migrasi `2026_11_10_100002_create_approval_settings_table.php`, `2026_11_13_000001_add_company_id_to_leave_types_and_approval_settings.php` | Unik `(company_id, request_type)`; `ruleFor()`. |
| `web/app/Http/Controllers/SettingController.php` baris ±557–640 | `approvalFlow()`, `updateApprovalFlow()`, `authorizeCompanyPolicy()`, `policyCompanyId()`. |
| `web/app/Http/Controllers/Api/ReimbursementApiController.php` `store()` baris ±75–85 | Gate PTI lama untuk `central_request`. |
| `web/app/Http/Controllers/ReimbursementController.php` baris ±57, ±100, ±292 | Filter/hitungan `central_request` di web. |
| `web/app/Providers/AppServiceProvider.php` baris ±39 | Gate `access-approval-inbox`. |
| `web/resources/views/components/sidebar.blade.php` baris ±111 (Persetujuan), ±674 (Alur persetujuan) | Menu. |
| `web/routes/web.php` baris ±100–130; `web/routes/api.php` baris ±88–91; `web/routes/console.php` | Route & scheduler. |
| Tests: `tests/Feature/Api/ApprovalApiTest.php`, `ApprovalInboxTest.php`, `ApprovalFlowSettingsTest.php`, `ReimbursementFourTierApprovalTest.php`, `ApprovalPushDeepLinkTest.php`, `TenantIsolationTest.php` | Pola test; **jangan melemahkan** assertion izin. |
| Dokumen: `PLAN-IMPLEMENTASI.md` (tabel G1–G7), `plan/F6-mobile-approver.md` (A-01…A-12), `plan/F8a-web-sdm.md` (W-SDM-03/04/05), `plan/F8e-web-admin.md` (W-ADM-08), `plan/F4-mobile-layanan.md` langkah 3 (`isCentralRequestEnabled()`). | Konsumen UI. |

## 4. File boleh diubah / dibuat

Ubah (sudah ada): `web/app/Models/Company.php`, `web/app/Models/User.php` (hanya 3 method peran pusat), `web/app/Models/ApprovalSetting.php` (fillable/cast), `web/app/Services/ApprovalAuthorizationService.php`, `web/app/Services/LeaveApprovalService.php`, `web/app/Services/OvertimeApprovalService.php`, `web/app/Services/ReimbursementApprovalService.php`, `web/app/Http/Controllers/ApprovalController.php`, `web/app/Http/Controllers/Api/ApprovalApiController.php`, `web/app/Http/Controllers/Api/ReimbursementApiController.php`, `web/app/Http/Controllers/ReimbursementController.php`, `web/app/Http/Controllers/SettingController.php`, `web/app/Http/Controllers/Api/EmployeeController.php` dan `Api/DashboardController.php` (hanya menambah kunci `features`), `web/routes/web.php`, `web/routes/api.php`, `web/routes/console.php`, `web/resources/views/components/sidebar.blade.php` (hanya kondisi tampil menu "ke pusat"), `web/lang/en.json`, `web/lang/id/*.php`/`en/*.php` bila perlu.

Buat (**BARU**):
- `web/database/migrations/2026_11_22_100000_add_central_request_enabled_to_companies_table.php`
- `web/database/migrations/2026_11_22_100100_create_approval_decisions_table.php`
- `web/database/migrations/2026_11_22_100200_add_escalation_to_approval_settings_table.php`
- `web/database/migrations/2026_11_22_100300_create_approval_escalations_table.php`
- `web/app/Models/ApprovalDecision.php`
- `web/app/Models/ApprovalEscalation.php`
- `web/app/Services/ApprovalDecisionRecorder.php`
- `web/app/Services/ApprovalInboxQuery.php` (opsional tapi disarankan: filter umur/urut dipakai bersama web & API)
- `web/app/Console/Commands/EscalateStaleApprovals.php`
- Test: `web/tests/Feature/CentralRequestToggleTest.php`, `ApprovalDecisionHistoryTest.php`, `Api/ApprovalSummaryApiTest.php`, `Api/ApprovalInboxFiltersApiTest.php`, `ApprovalEscalationTest.php`

**Dilarang:** menyentuh `mobile\`, `face-service\`, view Blade selain sidebar, atau mengubah aturan izin selain yang tertulis di bawah.

## 5. Langkah bernomor

1. **Cabang + gate awal.** `git -C web status` bersih; jalankan gate (00 §5) — catat baseline.
2. **Migrasi G2** `…100000` (kolom `companies.central_request_enabled`). Jalankan `php artisan migrate`.
3. **Model & helper G2.** `Company` fillable/cast + `Company::isCentralRequestEnabledFor(?int $companyId): bool`. `ApprovalAuthorizationService::centralRequestEnabled(?int $companyId): bool` (membungkus helper itu).
4. **Longgarkan penguncian PTI.** Di `User`: `isCeo()`, `isRdLeader()`, `isTaiwanAccount()` mengganti `isInternalCompanyUser()` dengan `Company::isCentralRequestEnabledFor($this->company_id)` (lihat §7 potongan 2). `isInternalCompanyUser()` **tetap ada** (dipakai `UserController`, dst.).
5. **Enforcement G2:** `Api\ReimbursementApiController::store` (ganti blok `isInternalCompany()`), `ReimbursementController` (filter `central_request` dan hitungan), `ApprovalController::index` + `Api\ApprovalApiController::index` (query `central_request` hanya bila saklar aktif), `ReimbursementApprovalService::approve/reject` (tolak `central_request` bila saklar mati → `ApprovalDecisionException`).
6. **Saklar UI endpoint** `PUT /settings/approval-flow/central` (§6.G2) + audit.
7. **Flag API mobile:** `features.central_request_enabled` di `GET /api/v1/dashboard` dan `GET /api/v1/employee`.
8. **Sidebar:** menu/tautan "ke pusat" hanya bila `Company::isCentralRequestEnabledFor(auth()->user()->company_id)`.
9. **Migrasi G3** `…100100`, model `ApprovalDecision`, service `ApprovalDecisionRecorder`; pasang pemanggilan di titik hook (§6.G3 tabel).
10. **Endpoint riwayat G3:** API `GET /api/v1/approvals/history` + web `GET /approvals/history`.
11. **G5:** perluas `teamAttendanceToday` (parameter + `absent_employees`) dan buat `GET /api/v1/approvals/summary`.
12. **G22:** tambah jenis `attendance_correction` ke `TYPE_ALIASES`, `index()`, `approve()`, `reject()`; tambah `GET /api/v1/approvals/{type}/{id}`; filter `age`, `sort`, `type`; payload `age_hours`, `is_overdue`, `escalated`; web `?open=`.
13. **G65:** migrasi `…100200` + `…100300`; seed `approval_settings.request_type = 'attendance_correction'` per perusahaan; field di `updateApprovalFlow`; perintah `approvals:escalate`; daftarkan di `routes/console.php`.
14. **Terjemahan** (`lang/en.json` dsb.) lalu `php scripts/check-translations.php lang/en.json app resources/views`.
15. **Test** (§8), perbarui test lama yang mengasumsikan PTI-only (lihat Pitfalls 1), gate penuh, commit per gap (§9).

## 6. Spesifikasi per gap

### G2 — Saklar "alur pengajuan ke pusat" per perusahaan (BANGUN)

**Status kode sekarang:** gate PTI hard-code (`Company::isInternalCompany()` = `code === 'PTI'` atau perusahaan default; `User::isInternalCompanyUser()`). Tidak ada saklar.

- **Migrasi** `2026_11_22_100000_add_central_request_enabled_to_companies_table.php`: `companies.central_request_enabled` `boolean` default `false`, `after('max_employees')`; data: `UPDATE companies SET central_request_enabled = 1 WHERE code = 'PTI'` (jawaban default untuk FB-00 §6 pertanyaan 7 — **VERIFIKASI** dengan pemilik sebelum rilis). `down()` drop kolom. Bungkus `Schema::hasColumn`.
- **Model:** `Company::$fillable[] = 'central_request_enabled'`; `casts()`: `'central_request_enabled' => 'boolean'`. Tambah `public static function isCentralRequestEnabledFor(?int $companyId): bool` → `$company = static::query()->find($companyId ?? static::getDefault()?->id); return (bool) $company?->central_request_enabled;`. (Tabel `companies` **tidak** ber-scope tenant; `Company` tidak memakai `BelongsToCompany`.)
- **Service:** `ApprovalAuthorizationService::centralRequestEnabled(?int $companyId): bool`. Di `reimbursementApprovalDenialReason()`, awal cabang `central_request`: bila saklar mati kembalikan `__('Alur pengajuan ke pusat tidak aktif untuk perusahaan ini.')`.
- **Peran pusat:** `User::isCeo/isRdLeader/isTaiwanAccount` memakai saklar perusahaan user (bukan lagi PTI). **VERIFIKASI:** akun `taiwan_account` milik perusahaan mana? Bila akun Taiwan terdaftar di perusahaan PTI sedangkan tenant klien mengaktifkan saklar, akun itu tidak akan melihat pengajuan tenant klien (scope tenant). Default: hanya PTI aktif → perilaku tidak berubah; jangan mengaktifkan di tenant lain sebelum pemilik menjawab.
- **Enforcement:**
  - `Api\ReimbursementApiController::store`: `type=central_request` dan saklar mati → `sendError(__('Alur pengajuan ke pusat tidak aktif untuk perusahaan Anda.'), 403, null, 'central_request_disabled')`. Hapus pemeriksaan `isInternalCompany()` lama (teksnya menyebut "PTI" — hapus kata itu).
  - `ReimbursementController` web (`index`, hitungan `central_count`, `show` untuk `central_request`, `markSent`, `disburseTier4`, dll.): bila saklar mati, `central_request` tidak ditampilkan dan aksinya `abort(403)`; data lama **tidak dihapus** (tetap tersimpan, hanya disembunyikan).
  - Inbox web/API: sisipkan kondisi `where('type','reimburse')` bila saklar mati.
- **Endpoint saklar** (web): route `settings.approval-flow.central` — `PUT /settings/approval-flow/central`, di `routes/web.php` dalam grup `['auth','portal']` dekat `settings.approval-flow`; method `SettingController@updateCentralFlow`. Otorisasi: `$this->authorizeCompanyPolicy($request->user())` (sama dengan `updateApprovalFlow`) **dan** `role:super_admin,company_admin`. Validasi: `['central_request_enabled' => ['required','boolean']]`. Menulis ke `companies` milik `policyCompanyId($user)`. Audit `AuditLog::create(['action'=>'central_request_toggle', 'entity_type'=>Company::class, 'entity_id'=>…, 'old_values'=>['central_request_enabled'=>…], 'new_values'=>[…]])`. Alasan: konsisten dengan layar W-ADM-08 (F8e) yang menampilkan saklar di halaman admin perusahaan. **VERIFIKASI** pemilik: boleh `company_admin` mengaktifkan, atau hanya `super_admin` (karena melibatkan peran pusat)? Default yang dibangun: keduanya.
- **JSON mobile:** tambahkan `features: { central_request_enabled: bool }` ke `data` pada `GET /api/v1/dashboard` (`Api\DashboardController@index`) dan `GET /api/v1/employee` (`Api\EmployeeController@profile`). Contoh: `{"success":true,"message":"OK","data":{…,"features":{"central_request_enabled":true}}}`. Mobile (F4 `isCentralRequestEnabled()`) membaca ini.
- **Terjemahan:** `Alur pengajuan ke pusat tidak aktif untuk perusahaan ini.`, `Alur pengajuan ke pusat tidak aktif untuk perusahaan Anda.`, `Alur pengajuan ke pusat berhasil diaktifkan.`, `…dinonaktifkan.`.
- **Test** `CentralRequestToggleTest`: (a) saklar mati → `POST /api/v1/reimbursements type=central_request` = 403 `central_request_disabled`; (b) saklar hidup → 201; (c) PTI aktif setelah migrasi, tenant lain mati; (d) `company_admin` tenant B tidak bisa mengubah saklar tenant A (kirim `company_id` palsu diabaikan → hanya milik sendiri); (e) role `employee`/`rd_leader` → 403 pada `PUT`; (f) `features.central_request_enabled` tampil di `/dashboard`; (g) approver tenant mati tidak melihat item `central_request` di inbox.
- **UI konsumen:** F4 (`isCentralRequestEnabled()`), F6 (chip "Ke pusat"), F8c (W-KEU-13/15), F8e (W-ADM-08), F8g.

### G3 — Riwayat keputusan approver (BANGUN)

**Status:** tidak ada tabel riwayat; `/approvals` hanya pending.

- **Migrasi** `2026_11_22_100100_create_approval_decisions_table.php`: `id`; `company_id` `foreignId->constrained('companies')->cascadeOnDelete()`; `subject_type` `string(40)` (`leave|overtime|reimbursement|central_request|attendance_correction`); `subject_id` `unsignedBigInteger`; `step` `unsignedTinyInteger` nullable (1–4 hanya untuk `central_request`); `decision` `string(20)` (`approved|rejected|returned`); `decided_by` `foreignId->constrained('users')->cascadeOnDelete()`; `note` `text` nullable; `decided_at` `timestamp`; `timestamps()`. Index: `(company_id, decided_by, decided_at)` nama `approval_decisions_company_decider_time_idx`; `(subject_type, subject_id)`.
- **Model** `App\Models\ApprovalDecision` memakai `BelongsToCompany`; `casts`: `decided_at` datetime; relasi `decider(): BelongsTo` ke `User`; konstanta `SUBJECT_TYPES`, `DECISIONS`.
- **Service** `App\Services\ApprovalDecisionRecorder::record(string $subjectType, int $subjectId, string $decision, User $actor, ?int $step = null, ?string $note = null, ?int $companyId = null): ApprovalDecision` — isi `company_id` dari `$companyId` (milik pengajuan, **bukan** milik actor, supaya `super_admin` benar), `decided_at = now()`.
- **Titik hook** (panggil di **dalam** `DB::transaction` yang sudah ada, setelah status record berubah, supaya atomik):

| Service / method | Subject | Decision | Step |
|---|---|---|---|
| `LeaveApprovalService::approve` | `leave` | approved | null |
| `LeaveApprovalService::reject` | `leave` | rejected | null (note = `$rejectionReason`) |
| `OvertimeApprovalService::approve` / `reject` | `overtime` | approved / rejected | null |
| `ReimbursementApprovalService::approveRegularReimbursement` | `reimbursement` | approved | null |
| `ReimbursementApprovalService::approveCentralRequest` | `central_request` | approved | tahap yang baru diputus (1 Leader, 2 GM, 3 CEO, 4 Taiwan) |
| `ReimbursementApprovalService::reject` | `reimbursement` atau `central_request` (menurut `$locked->type`) | rejected | tahap saat ditolak (`current_tier`) untuk pusat |
| `ReimbursementApprovalService::disburseTaiwan` | `central_request` | approved | 4 (note "disbursed") — **VERIFIKASI**: jangan ganda dengan `approveCentralRequest` tahap 4; catat sekali |
| `AttendanceCorrectionService::approve` / `reject` (**FB-2a**) | `attendance_correction` | approved / rejected | null |

  `decision = 'returned'` disiapkan untuk "Minta revisi" (FB-4b G47) — fase ini hanya menyediakan nilainya, jangan dipakai.
- **Endpoint API:** `GET /api/v1/approvals/history` → `ApprovalApiController@history`, di grup `auth:sanctum` (tanpa `idempotent`, GET). Query: `type` (salah satu `SUBJECT_TYPES` atau `all`), `decision` (`approved|rejected|all`), `from`/`to` (`Y-m-d`), `page`, `per_page` (default 20, maks 100; pakai `positiveIntQuery` yang sudah ada), `scope` (`mine` default; `company` hanya untuk `super_admin`/`company_admin`/`manager_hrd`; selain itu 403 `forbidden`). Izin dasar: pengguna harus lolos salah satu `canApprove*` (sama seperti `index()`); selain itu 403 `forbidden`.
  Respons:
  ```json
  {"success":true,"message":"OK","data":[
    {"id":"15","subject_type":"leave","subject_id":"42","step":null,"decision":"approved",
     "decided_at":"2026-11-18T09:12:00+07:00","note":null,
     "decided_by":{"id":"3","name":"Budi"},
     "subject":{"title":"Cuti tahunan","employee_name":"Sari","department":"Operasional","summary":"20–22 Nov"}}
  ],"meta":{"current_page":1,"last_page":3,"per_page":20,"total":53}}
  ```
  `subject` diisi dengan eager-load; bila record sumber terhapus, `subject = null` (jangan error).
- **Endpoint web:** `GET /approvals/history` nama `approvals.history`, `ApprovalController@history`, `Gate::authorize('access-approval-inbox')`; view **BARU** tidak dibuat di fase ini — kembalikan data lewat `approvals.index` parameter `?status=completed` yang sudah ada **atau** (bila F8a memerlukan) kembalikan `JsonResponse` bila `expectsJson()`. **VERIFIKASI** dengan F8a: tab "Selesai" di W-SDM-03 cukup memakai `?status=completed` yang sudah ada; endpoint `approvals.history` hanya dipakai bila F8a meminta drawer riwayat.
- **Backfill:** tidak diperlukan (riwayat dimulai dari rilis). Opsional **VERIFIKASI**: command sekali jalan mengisi dari `approved_by/rejected_at` yang ada — **tidak dibangun** kecuali pemilik minta.
- **Test** `ApprovalDecisionHistoryTest` + tambahan di `Api/ApprovalApiTest`: tiap hook menulis 1 baris; central 4 tahap menulis `step` 1..4; `scope=mine` hanya baris sendiri; **lintas tenant**: manager tenant B tidak melihat baris tenant A (`scope=company` pun); `employee` → 403; rollback transaksi → tidak ada baris yatim.
- **UI konsumen:** F6 A-05/A-10 (segmen "Selesai"), F8a W-SDM-03 (tab "Selesai").

### G5 — Ringkasan beranda approver (BANGUN)

**Status:** `GET /api/v1/team/attendance/today` mengembalikan `summary{present,late,on_leave,absent}` dan 20 absen terbaru; tidak ada daftar belum absen, filter, pencarian.

- **Keputusan:** *perluas* endpoint lama (kompatibel mundur) **dan** tambah endpoint ringkas baru.
- **`GET /api/v1/team/attendance/today`** (`ApprovalApiController@teamAttendanceToday`): tambah query opsional `department_id` (integer; harus milik tenant — gunakan `Department::query()->findOrFail` supaya scope tenant berlaku) dan `search` (string, maks 60, cari pada nama/kode karyawan). Tambah `data.absent_employees` (maks 50): `[{"id","name","employee_code","department","photo_url","on_leave":bool}]` = karyawan `status=active` tanpa `check_in` hari ini dan **tidak** sedang cuti disetujui; urut nama. Kunci lama **tidak berubah**.
- **`GET /api/v1/approvals/summary`** → `ApprovalApiController@summary`, `auth:sanctum`. Izin: sama `index()` (403 `forbidden`). Respons:
  ```json
  {"success":true,"message":"OK","data":{
    "pending":{"total":5,"leave":2,"overtime":1,"reimbursement":1,"central_request":0,"attendance_correction":1},
    "overdue":1,"escalated":0,"oldest_pending_hours":53,
    "attendance_review_pending":3,
    "features":{"central_request_enabled":false}}}
  ```
  Hitungan **harus** memakai aturan visibilitas yang sama dengan `index()` (gunakan `ApprovalInboxQuery`, §4) supaya angka beranda = isi inbox. `attendance_review_pending` = jumlah `attendances.review_status` dalam `['pending','clarification_requested','clarification_received']` (pola sama dengan `AttendanceController::index` ±baris 210) — hanya bila pengguna punya `view_attendance`, selain itu `0`.
- **Test** `Api/ApprovalSummaryApiTest`: angka cocok dengan `GET /approvals`; filter departemen tenant lain → 404/422 (tidak bocor); `search`; role tanpa hak → 403; `absent_employees` tidak memuat karyawan cuti; query-count tidak membengkak (≤ 12 query untuk 50 karyawan).
- **UI konsumen:** F6 A-01 (kartu "Perlu keputusan", tile Koreksi/Tinjau), A-09 (Tim hari ini: pencarian, filter, daftar belum absen).

### G22 — Inbox lanjutan (BANGUN; sub-item "setujui massal campuran" = TOLAK)

**Status:** API `/approvals` pending-only, 3 jenis; web `approvals.index` unified. Tidak ada filter umur/urut, deep link, detail tunggal, koreksi absen.

1. **Jenis baru.** Di `TYPE_ALIASES` tambah `'attendance_correction' => TYPE_ATTENDANCE_CORRECTION`, `'attendance-corrections' => …`. Konstanta `TYPE_ATTENDANCE_CORRECTION = 'attendance_correction'`.
   - `ApprovalAuthorizationService::attendanceCorrectionDenialReason(?User $user): ?string` (**BARU**): tolak `taiwan_account` (read-only); tolak bila tak punya izin koreksi yang didefinisikan FB-2a (**VERIFIKASI** nama izin; placeholder `approve_attendance_corrections`); peran harus ada di `allowedRolesFor($user, 'attendance_correction', self::APPROVER_ROLES)`. Tambah `canApproveAttendanceCorrection()`.
   - `index()`: sumber ke-4 `AttendanceCorrection::query()->with('employee.department')->where('status','pending')`; `formatAttendanceCorrection()` mengembalikan field umum + `type: 'attendance_correction'`, `original_check_in/out`, `requested_check_in/out`, `reason`. `approve()/reject()` memanggil `AttendanceCorrectionService` (FB-2a) — **bukan** logika baru di controller. `findRecord()` & `alreadyDecidedMessage()` ditambah cabang.
   - **Tinjauan absen** (`attendances.review_status`) **bukan** item keputusan inbox: muncul sebagai item `type: 'attendance_review'` **read-only** `{id, employee_name, review_status, deep_link: 'attendances.show'}` hanya untuk pengguna ber-`view_attendance`; keputusan tetap lewat route web `attendances.review` (FB-2a). `approve/reject` untuk jenis ini → 400 `invalid_type`.
2. **Filter & urutan** pada `GET /api/v1/approvals` dan web `approvals.index`: `type` (`all|leave|overtime|reimbursement|central_request|attendance_correction`), `age` (`lt_1d|1_2d|gt_2d`), `sort` (`newest` default | `oldest`), `assigned` (`mine` default — item yang **dapat diputus pengguna ini** | `all` — semua pending di tenant, hanya `super_admin`/`company_admin`; **VERIFIKASI** arti "pemutus" di mockup F8a W-SDM-03; bila ternyata bermakna lain, berhenti dan tanya). Implementasi di `ApprovalInboxQuery` (BARU) agar web & API sama. Paginasi `meta` tetap `{current_page,last_page,per_page,total}`.
3. **Field tambahan di tiap item:** `age_hours` (int, dari `created_at`), `is_overdue` (bool; memakai `ApprovalSetting::ruleFor($companyId,$requestType)->sla_hours`, logika sama dengan `ApprovalController::isOverdue`), `escalated` (bool; ada baris `approval_escalations`), `context` (hasil `LeaveContextService` FB-3b, `null` bila belum ada), `central_step` (1–4 hanya untuk `central_request`).
4. **Detail tunggal:** `GET /api/v1/approvals/{type}/{id}` → `ApprovalApiController@show`; izin sama `denyIfNotPermitted`; 404 bila tenant lain/tidak ada. Dipakai deep link push (`ApprovalPushService::detailPayload`) dan `?open=`. **Taruh route `show` SESUDAH route `history` dan `summary`** di `routes/api.php` agar `history`/`summary` tidak tertangkap `{type}`.
5. **Deep link web:** `approvals.index` membaca `?open=leave_12` (format id yang sudah dipakai: `{type}_{id}`); bila id valid dan terlihat oleh pengguna → kirim variabel `openRequestId` ke view (F8a membuka drawer). Id tak valid / tenant lain → diabaikan (tanpa pesan yang membocorkan).
6. **Urung ("Batalkan" 5 detik).** **Keputusan: client-delay, tanpa endpoint server.** Alasan: sudah diputuskan di F6/F8a ("Batalkan setelah setujui = penundaan 5 detik"); endpoint urung membuka celah mengubah keputusan final (bertentangan `lock_first_decision`). Server tetap idempoten (keputusan kedua → `ApprovalDecisionException::alreadyDecided`). **VERIFIKASI** bila pemilik ingin urung sungguhan setelah notifikasi terkirim.
7. **Setujui massal = TOLAK.** Jangan membuat endpoint/aksi bulk. `ApprovalController::batchApproveOvertimes` (route `approvals.batch-overtimes`) **dibiarkan, jangan diperluas, jangan dipakai UI** (FB-00 §6 pertanyaan 8).
8. **Test** `Api/ApprovalInboxFiltersApiTest` (+ ubah `ApprovalInboxTest`): tiap filter; `sort=oldest`; `attendance_correction` muncul & bisa approve/reject oleh `manager_hrd` tenant sama; **lintas tenant** (pending tenant lain tak muncul, `show` → 404); `rd_leader`/`ceo` tidak melihat cuti/lembur (perilaku lama dipertahankan); `taiwan_account` → 403 approve; `?open=` id tenant lain diabaikan; `attendance_review` approve → 400.
- **UI konsumen:** F6 A-02…A-07, F8a W-SDM-03/04/05.

### G65 — Eskalasi otomatis + jenis "Koreksi absen" di alur persetujuan (BANGUN)

**Status:** `approval_settings` hanya `sla_hours`, tanpa eskalasi; request_type yang ada: `leave`, `overtime`, `reimbursement`.

- **Migrasi** `…100200_add_escalation_to_approval_settings_table.php`: `escalate_after_hours` `unsignedSmallInteger` nullable (≥ `sla_hours`), `escalation_role` `string(40)` nullable (nilai ∈ `manager_hrd|company_admin|super_admin`). Lalu **seed** baris `request_type='attendance_correction'`, `label='Koreksi Absen'`, `primary_role='manager_hrd'`, `approver_roles=["manager_hrd","company_admin","super_admin"]`, `lock_first_decision=true`, `notify_on_submission=true`, `notify_requester_on_decision=true`, `sort_order=4`, untuk **setiap** perusahaan yang belum punya (loop `DB::table('companies')`; idempotent `exists` check). `ApprovalSetting::$fillable/casts` ditambah. Perbarui `database/seeders/LeaveSettingsSeeder.php`? — **tidak** diubah di fase ini kecuali test seeder gagal (VERIFIKASI); perusahaan baru dari `CompanyController@store` perlu baris default yang sama: tambahkan pemanggilan pembuat baris default (lihat bagaimana tiga jenis lama dibuat untuk perusahaan baru — **VERIFIKASI** lokasinya dengan `grep -rn "ApprovalSetting" app database/seeders`).
- **Migrasi** `…100300_create_approval_escalations_table.php`: `id`, `company_id` (FK cascade), `subject_type string(40)`, `subject_id unsignedBigInteger`, `escalated_to_role string(40)`, `escalated_at timestamp`, unique `(subject_type, subject_id)`, index `company_id`. Model `ApprovalEscalation` (`BelongsToCompany`).
- **Form pengaturan:** `SettingController@updateApprovalFlow` — validasi tambahan `escalate_after_hours` `nullable|integer|min:1|max:720|gte:sla_hours` (bila `sla_hours` ada) dan `escalation_role` `nullable|required_with:escalate_after_hours|in:manager_hrd,company_admin,super_admin`; `oldValues`/audit ikut kolom baru; `approvalFlow()` mengirim `attendance_correction` ikut daftar (`volumeStats['attendance_correction']`). `central_request` **tidak** muncul sebagai baris `approval_settings` (ia diatur saklar G2).
- **Perintah** `app/Console/Commands/EscalateStaleApprovals.php`, signature `approvals:escalate`: untuk tiap `ApprovalSetting::withoutCompanyScope()->where('is_active',1)->whereNotNull('escalate_after_hours')`, cari pengajuan `pending` milik `company_id` itu yang `created_at <= now()->subHours(escalate_after_hours)` dan belum ada baris `approval_escalations`; buat baris, kirim notifikasi in-app (+ push bila preferensi FB-1 G13 mengizinkan) ke pengguna ber-peran `escalation_role` di perusahaan itu lewat `UserNotificationService` (lihat pola `ReimbursementApprovalService::notifyNextApprovers`). Gunakan `TenantContext::withCompany`/`forcedCompanyId` bila tersedia (**VERIFIKASI** nama API di `TenantContext`; jangan mengaktifkan global scope palsu). Pencatatan audit `approval_escalated`.
  **Eskalasi hanya MEMBERI TAHU; tidak memberi hak memutus tambahan** (aturan satu-keputusan GM/Management tetap). **VERIFIKASI** pemilik bila "pemutus eskalasi" harus berhak memutus — default: tidak.
- **Jadwal:** di `routes/console.php`: `Schedule::command('approvals:escalate')->hourly()->withoutOverlapping();`
- **Test** `ApprovalEscalationTest`: pengajuan lewat ambang → 1 baris + 1 notifikasi, jalankan ulang → tidak ganda; tenant A dan B terpisah (eskalasi A tidak notifikasi pengguna B); `escalate_after_hours < sla_hours` ditolak validasi; `employee` tidak bisa `PUT` pengaturan (403); seed `attendance_correction` ada untuk semua perusahaan.
- **UI konsumen:** F8e W-ADM-08; F6/F8a (penanda `escalated`).

## 7. Potongan kode

**1. Migrasi G2**
```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('companies', 'central_request_enabled')) {
            Schema::table('companies', function (Blueprint $table) {
                $table->boolean('central_request_enabled')->default(false)->after('max_employees');
            });
        }

        DB::table('companies')->where('code', 'PTI')->update(['central_request_enabled' => true]);
    }

    public function down(): void
    {
        if (Schema::hasColumn('companies', 'central_request_enabled')) {
            Schema::table('companies', fn (Blueprint $table) => $table->dropColumn('central_request_enabled'));
        }
    }
};
```

**2. `User` (3 method; tubuh lain tetap)**
```php
public function isCeo(): bool
{
    return $this->role?->name === 'ceo' && Company::isCentralRequestEnabledFor($this->company_id);
}
// isRdLeader(): ganti `if (! $this->isInternalCompanyUser())` dengan
//               `if (! Company::isCentralRequestEnabledFor($this->company_id))`
// isTaiwanAccount(): sama seperti isCeo()
```

**3. Recorder**
```php
public function record(string $subjectType, int $subjectId, string $decision, User $actor,
    ?int $step = null, ?string $note = null, ?int $companyId = null): ApprovalDecision
{
    return ApprovalDecision::query()->create([
        'company_id' => $companyId ?? $actor->company_id,
        'subject_type' => $subjectType,
        'subject_id' => $subjectId,
        'step' => $step,
        'decision' => $decision,
        'decided_by' => $actor->id,
        'note' => $note,
        'decided_at' => now(),
    ]);
}
```
Pemakaian di `LeaveApprovalService::approve` (dalam `DB::transaction`, setelah `update`):
`app(ApprovalDecisionRecorder::class)->record('leave', $leaveRequest->id, 'approved', $actor, null, null, $leaveRequest->company_id);`
(Lebih baik injeksi lewat constructor.)

**4. Route (urutan penting)**
```php
// routes/api.php, di grup auth:sanctum, SETELAH route /approvals yang ada
Route::get('/approvals/history', [ApprovalApiController::class, 'history']);
Route::get('/approvals/summary', [ApprovalApiController::class, 'summary']);
Route::get('/approvals/{type}/{id}', [ApprovalApiController::class, 'show']);
// POST approve/reject yang ada tidak berubah.

// routes/web.php, dalam grup ['auth','portal'], dekat settings.approval-flow
Route::put('/settings/approval-flow/central', [SettingController::class, 'updateCentralFlow'])
    ->name('settings.approval-flow.central');
Route::get('/approvals/history', [ApprovalController::class, 'history'])->name('approvals.history');
```

**5. Kerangka test lintas-tenant**
```php
public function test_manager_of_other_tenant_cannot_see_decision_history(): void
{
    // arrange: companyA (PTI) leave diputuskan oleh managerA; companyB punya managerB
    Sanctum::actingAs($managerB);
    $this->getJson('/api/v1/approvals/history?scope=company')
        ->assertOk()
        ->assertJsonCount(0, 'data');
}
```

## 8. Cek lulus

- [ ] `php artisan migrate:fresh --seed` sukses; `companies.central_request_enabled` = 1 hanya untuk `PTI`.
- [ ] Gate (00 §5) hijau; `test_preview_valid_xlsx_file` gagal = bawaan.
- [ ] `php scripts/check-translations.php lang/en.json app resources/views` bersih.
- [ ] `grep -rn "isInternalCompany()" app/Http/Controllers/Api/ReimbursementApiController.php` → kosong.
- [ ] Setiap gap punya test sukses + lintas-tenant + peran-dilarang.
- [ ] Test lama `ReimbursementFourTierApprovalTest`, `ApprovalApiTest`, `ApprovalInboxTest`, `ApprovalPushDeepLinkTest` hijau (perbarui hanya bila mengasumsikan PTI-only; sebut di laporan, jangan lemahkan assertion izin).
- [ ] `GET /api/v1/approvals` tanpa parameter baru mengembalikan struktur lama (kompatibel).
- [ ] Tidak ada endpoint bulk-approve baru.

## 9. Commit

Satu commit per gap, Conventional Commits, tanpa `Co-Authored-By`, tanpa push:
- `feat(approvals): per-company central request toggle`
- `feat(approvals): decision history table and endpoint`
- `feat(approvals): approver summary and attendance absent list`
- `feat(approvals): inbox filters, attendance correction items, item detail`
- `feat(approvals): escalation settings and scheduled command`

## 10. Pitfalls

1. **Test lama mengasumsikan PTI-only.** Setelah `isCeo/isRdLeader/isTaiwanAccount` memakai saklar, factory perusahaan tes yang bukan `PTI` kini butuh `central_request_enabled = true` agar test tahap pusat lolos. Perbarui `setUp` test itu; jangan mematikan assertion.
2. **Route `{type}/{id}` menelan `history`/`summary`** bila didaftarkan lebih dulu — urutan di `routes/api.php` wajib `history`, `summary`, baru `{type}/{id}`.
3. **`company_id` untuk `ApprovalDecision`** harus milik pengajuan, bukan milik actor (`super_admin` bisa memutus lintas tenant).
4. **`ApprovalSetting` memakai `CompanyScope`:** untuk perintah terjadwal (tanpa pengguna login) query tidak ter-scope — selalu filter `company_id` sendiri dan pakai `withoutCompanyScope()` eksplisit.
5. **Jangan menyebut "Tier"** di teks pengguna baru; pakai "Tahap". Kolom `current_tier` tetap di database.
6. **Jangan menghapus data `central_request` lama** saat saklar dimatikan; hanya disembunyikan.
7. **Jangan membocorkan keberadaan data tenant lain:** id tidak ditemukan dan id tenant lain keduanya → 404 yang sama.
8. **`AttendanceCorrection` belum ada bila FB-2a belum selesai** — hentikan, jangan membuat tabelnya di sini.
9. **Idempotensi:** `approve/reject` mobile sudah idempoten via status; jangan menulis `approval_decisions` dua kali (hook hanya setelah transisi status berhasil).
10. **Nama izin koreksi absen, siapa boleh menyalakan saklar, arti filter "pemutus", akun Taiwan lintas tenant** = **VERIFIKASI** (lihat §6); jangan menebak.
