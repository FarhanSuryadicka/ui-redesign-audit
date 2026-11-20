# FB-6b · Backend Super Admin (G66 – G75)

Ikuti `00-aturan-dan-cara-kerja.md` dan **`FB-00-triase-gap.md` §3 (konvensi) + §4 (sub-item yang TIDAK dibangun)**. Repo `C:\PROJECT\External\System HR\web\`, branch `redesign/ui-v2`. Bahasa dokumen: Indonesia.

Gap dalam fase ini: **G66 G67 G68 G69 G70 G71 G72 G73 G74 G75** (semua BANGUN). Dipakai UI **F8f** (W-SA-01…14) dan shell **F7** (banner).

**TIDAK dibangun di fase ini (jangan dikerjakan, walau ada di mockup):** kartu "pendapatan berulang" (G66), tab "Tagihan" detail tenant (G69), "peran khusus"/custom role (G71), uptime historis dari pemantau eksternal (G68). Tidak ada alur pembayaran di produk.

---

## 1. Tujuan

Membangun data & endpoint untuk area penyedia platform SaaS (role `super_admin`): metrik platform, katalog paket + kuota, status layanan + insiden, siklus hidup tenant (wizard, modul, tangguhkan memblokir login, validasi kuota), pengguna global (email tersamar, paksa keluar, matikan 2FA), matriks peran, audit lintas tenant (+retensi), integrasi (uji koneksi, rotasi kunci), pengaturan platform (kebijakan sandi, TTL token, pemeliharaan, retensi log) dan banner untuk tenant. Semua rute fase ini **hanya `super_admin`**.

## 2. Prasyarat

1. FB-1 selesai: ada `App\Services\DeviceSessionService` (daftar sesi + keluarkan, **BARU di FB-1**) dan `App\Services\StepUpConfirmationService` (konfirmasi ulang sandi, **BARU di FB-1**) beserta middleware alias `step_up`. **Hanya dipakai di sini, jangan ditulis ulang.** Bila belum ada: berhenti dan lapor.
2. FB-6a selesai (metrik tenant `App\Services\TenantMetricsService`, **BARU di FB-6a**, dipakai ulang untuk G66/G69).
3. FB-4a/4b selesai (tidak dipakai langsung; urutan eksekusi di FB-00 §2).
4. `git status` bersih di `web\`; gate baseline dicatat (FB-00 §3.2).
5. Akun uji: `admin@aranus.local` (super_admin). Tenant ke-2: `database/seeders/CompanySeeder.php` (ada).

## 3. File wajib dibaca

Dokumen: `plan/F8f-web-superadmin.md` (§5–6, tabel G di akhir), `plan/F7-web-fondasi-umum.md` (shell, banner offline "Kode 9", baris 110–117 banner Taiwan).

Kode (semua **ADA**, diperiksa):
- `web/routes/web.php` (grup `Route::middleware('role:super_admin')` baris ~503–514 untuk `companies.*`; `users` ~473; `roles` ~491; `audit-logs` ~437; `settings.integrations` ~533), `web/routes/api.php`, `web/routes/console.php` (jadwal `Schedule::command(...)`).
- `web/app/Http/Controllers/CompanyController.php` (index/create/store/edit/update; validasi `subscription_status` ∈ `active,trial,suspended,expired`; `ensureSuperAdmin`), `web/app/Models/Company.php` (kolom: `name, code, email, phone, address, subscription_plan, subscription_status, is_free_tier, max_employees, expires_at`).
- `web/database/migrations/2026_11_02_004000_create_companies_table_and_add_tenant_scoping.php`.
- `web/app/Http/Controllers/UserController.php` (+ `web/app/Policies/UserPolicy.php`, method `manage`), `web/app/Http/Controllers/RoleController.php`, `web/app/Models/{Role,Permission,RolePermission,AuditLog}.php`, `web/app/Http/Controllers/AuditLogController.php`, `web/app/Policies/AuditLogPolicy.php`.
- `web/database/seeders/{RoleSeeder,PermissionSeeder,DatabaseSeeder}.php` (**izin bawaan per peran ada inline di `DatabaseSeeder.php` baris ~37–122** — `->permissions()->sync(...)`).
- `web/app/Http/Controllers/SettingController.php` (`integrations()` ~650; `authorizeSuperAdmin()` ~526), `web/app/Services/FaceRecognitionService.php` (`checkHealth()` sudah mengembalikan `ok/http_status/latency_ms/url/message`), `web/app/Services/PushNotificationService.php` (`isConfigured()`), `web/config/services.php` (`face_service`, `fcm`, `github`), `web/config/sanctum.php` (`expiration` = `SANCTUM_TOKEN_EXPIRATION`, default 43200 menit), `web/config/mail.php`.
- `web/app/Support/TenantContext.php` (`isPlatformAdmin`), `web/app/Http/Middleware/{EnsurePortalAccess,RoleMiddleware,PermissionMiddleware}.php`, `web/app/Http/Controllers/Auth/LoginController.php` (login: `where('status','active')` + hash; **tidak ada cek status tenant**), `web/app/Http/Controllers/Api/AuthController.php` (login API; sama, tidak ada cek tenant), `web/app/Services/Employees/EmployeeWriter.php`, `web/app/Services/EmployeeBatchService.php`, `web/app/Http/Controllers/DashboardController.php`, `web/app/Services/DashboardMetricsService.php`.
- Tes referensi: `tests/Feature/{CompanyManagementTest,IntegrationsSettingsTest,RbacAuthorizationTest,AdminManagementTest,TenantIsolationTest,RouteAuthorizationMatrixTest,DashboardMetricsTest}.php`.

**Temuan inspeksi (jangan diulang-cari):**
- Penangguhan tenant **hari ini tidak memblokir login** (grep `suspended` hanya di `CompanyController`/`SettingController:236`). G69 membangunnya.
- Sesi memakai driver `database` (`.env.example`: `SESSION_DRIVER=database`) → tabel `sessions` punya `user_id`; token mobile = `personal_access_tokens` (Sanctum).
- `AuditLog` tidak punya `company_id`; global scope `'company'` memfilter via `user.company_id` hanya bila `TenantContext::currentCompanyId() !== null`; `super_admin` → `null` → **sudah melihat semua tenant**. Log tanpa pelaku hanya terlihat super_admin.
- Penjadwal saat ini: `attendance:send-reminders`, `model:prune`, `sanctum:prune-expired` di `routes/console.php`.

## 4. File boleh diubah / dibuat

**BARU** (`web\`): 
- Migrasi (urut): `database/migrations/2026_11_28_100001_create_plans_table_and_link_companies.php`, `2026_11_28_100002_create_company_modules_table.php`, `2026_11_28_100003_create_platform_settings_table.php`, `2026_11_28_100004_create_service_health_checks_and_incidents_tables.php`, `2026_11_28_100005_create_integration_keys_table.php`, `2026_11_28_100006_create_maintenance_banners_table.php`, `2026_11_28_100007_add_platform_indexes_to_audit_logs_and_users.php`.
- Model: `app/Models/{Plan,CompanyModule,PlatformSetting,ServiceHealthCheck,ServiceIncident,IntegrationKey,MaintenanceBanner}.php`.
- Service: `app/Services/Platform/{PlatformMetricsService,PlanQuotaService,TenantLifecycleService,TenantModuleService,PlatformUserService,RoleMatrixService,PlatformAuditService,ServiceHealthService,IntegrationKeyService,PlatformSettingsService,MaintenanceBannerService}.php`.
- Controller (web): `app/Http/Controllers/Platform/{PlatformDashboardController,PlanController,TenantController,PlatformUserController,RoleMatrixController,PlatformAuditController,ServiceStatusController,IntegrationController,PlatformSettingsController,MaintenanceBannerController}.php`; API: `app/Http/Controllers/Api/PlatformBannerApiController.php`.
- FormRequest: `app/Http/Requests/Platform/*Request.php` (nama di §6).
- Middleware: `app/Http/Middleware/{EnsureTenantActive,EnsureModuleEnabled,EnsureNotInMaintenance}.php`.
- Command: `app/Console/Commands/{CheckServiceHealth,PruneAuditLogs,ExpireTenants,PurgeRotatedIntegrationKeys}.php`.
- Support: `app/Support/PasswordPolicy.php`, `config/role_defaults.php` (sumber tunggal izin bawaan per peran; dipakai `DatabaseSeeder` DAN fitur "atur ulang ke default").
- Tes: `tests/Feature/Platform/{PlatformMetricsTest,PlanQuotaTest,TenantLifecycleTest,TenantSuspendedLoginTest,TenantModuleTest,PlatformUserTest,RoleMatrixTest,PlatformAuditTest,ServiceStatusTest,IntegrationKeyTest,PlatformSettingsTest,MaintenanceBannerTest}.php`.
- View composer / partial banner: `resources/views/components/platform-banner.blade.php` (**BARU**, hanya data+komponen kosong; penempatan ke `layouts/app.blade.php` dikerjakan **F8f**).

**MODIFY:** `routes/web.php`, `routes/api.php`, `routes/console.php`, `bootstrap/app.php` (alias middleware — **VERIFIKASI** lokasi alias: `grep -n "alias" bootstrap/app.php`), `app/Providers/AppServiceProvider.php` (view composer + `PasswordPolicy`), `app/Models/Company.php` (fillable + relasi), `app/Http/Controllers/Auth/LoginController.php`, `app/Http/Controllers/Api/AuthController.php`, `app/Http/Controllers/CompanyController.php` (delegasi ke `TenantLifecycleService`; **nama field form tidak berubah**), `app/Http/Controllers/SettingController.php` (`integrations()` memakai `ServiceHealthService`), `app/Services/Employees/EmployeeWriter.php` + `EmployeeBatchService.php` (hook kuota), `database/seeders/DatabaseSeeder.php` (baca `config/role_defaults.php`), `config/sanctum.php` (expiration dari `PlatformSettingsService`), `lang/en.json`, `lang/id/audit_logs.php`, `lang/en/audit_logs.php`.

**JANGAN diubah:** `face-service\`, `mobile\`, view F8f (itu F8f), aturan `RoleController@update` yang melindungi izin kritis `super_admin`, `CompanyController::ensureSuperAdmin`.

## 5. Langkah bernomor

Satu langkah = satu commit kecil, gate penuh hijau sebelum commit.

1. **Rute & guard dasar.** Tambah grup di `routes/web.php`: `Route::middleware(['auth','role:super_admin'])->prefix('platform')->name('platform.')->group(...)` (di dalam grup `['auth','portal']` yang ada). Semua langkah di bawah menaruh rute di grup ini. **cek:** tes 403 untuk `company_admin`, `manager_hrd`, `taiwan_account` pada `GET /platform/dashboard`.
2. **G67 paket (tabel dasar).** Migrasi 100001, model `Plan`, seeder paket di migrasi, `PlanQuotaService`. Pemetaan mundur `subscription_plan` → `plan_id`.
3. **G66 metrik platform.** `PlatformMetricsService` + `PlatformDashboardController@index/export`.
4. **G69 siklus tenant.** `TenantLifecycleService`, wizard/draf, detail bertab, `company_modules`, validasi kuota di `EmployeeWriter`, `EnsureTenantActive` + cek login web & API, `ExpireTenants`.
5. **G74 pengaturan platform** (dibutuhkan G68/G75/G70/G71): `PlatformSettingsService`.
6. **G75 banner** + **G68 status layanan** (+`CheckServiceHealth` jadwal 60 detik).
7. **G73 integrasi** (uji koneksi, rotasi kunci).
8. **G70 pengguna global.**
9. **G71 peran & izin** (`config/role_defaults.php` lebih dulu; seeder dibuat memakainya, test seeder lama harus tetap hijau).
10. **G72 audit lintas tenant** + `PruneAuditLogs`.
11. Terjemahan `lang/*`, gate penuh, laporan 00 §9.

## 6. Spesifikasi per gap

Konvensi respons JSON untuk endpoint `Accept: application/json` (dipakai F8f untuk drawer/aksi ringan): `{success, message, data, meta?}` (`ApiResponseTrait` dipakai di controller Platform yang menjawab JSON; **VERIFIKASI** — controller web biasa merespons redirect/Blade, controller `Platform\*` boleh `use ApiResponseTrait` untuk metode JSON saja). Semua angka uang: **tidak ada** di fase ini.

### G67 · Paket & kuota (W-SA-05, W-SA-02)

- **Migrasi `100001_create_plans_table_and_link_companies`:**
  `plans`: `id`, `code` string(40) unique, `name` string(120), `max_employees` unsigned int, `features` json nullable (daftar kunci modul default, mis. `["attendance","leave"]`), `is_active` bool default true, `sort_order` smallint default 0, timestamps. **Tidak ada kolom harga** (tidak ada alur bayar).
  `companies` tambah: `plan_id` foreignId nullable constrained `plans` nullOnDelete + index; `setup_status` string(20) default `complete` (nilai `draft|complete`); `setup_draft` json nullable; `suspended_at` timestamp nullable; `suspended_reason` string(255) nullable. Backfill: untuk tiap nilai distinct `companies.subscription_plan` buat `plans` dengan `code = Str::slug(nilai)`, `max_employees = MAX(companies.max_employees)` dari tenant itu, lalu set `plan_id`. **Kolom `subscription_plan` TETAP** (kompat form/tes lama; diisi `plan.name` saat simpan).
- **Model** `Plan` (fillable semua kolom; cast `features` array, `is_active` bool; `hasMany(Company::class)`). `Company`: tambah fillable `plan_id,setup_status,setup_draft,suspended_at,suspended_reason`, cast `setup_draft` array, `suspended_at` datetime; `plan(): BelongsTo`, `modules(): HasMany(CompanyModule)`.
- **Service** `PlanQuotaService`: `usage(Company $c): array{employees:int,max:int,percent:int}` (hitung `Employee::withoutCompanyScope()->where('company_id',$c->id)->where('status','active')->count()`), `nearLimit(float $threshold = 0.8): Collection<Company>`, `updateDefaultLimit(Plan $p, int $max): void` (tidak mengubah `companies.max_employees` yang sudah dikustom; hanya yang `max_employees == plan lama`; VERIFIKASI perilaku dengan pemilik).
- **Controller** `PlanController`: `index` (katalog + tenant mendekati batas), `store`, `update`, `toggle`.
- **Route** (`role:super_admin`): `GET /platform/plans` `platform.plans.index`; `POST /platform/plans` `platform.plans.store`; `PUT /platform/plans/{plan}` `platform.plans.update`; `POST /platform/plans/{plan}/toggle` `platform.plans.toggle`. Alias halaman `/subscriptions` (nama dari G67): `Route::redirect('/subscriptions','/platform/plans')` dalam grup super_admin.
- **FormRequest** `StorePlanRequest`/`UpdatePlanRequest`: `code` required alpha_dash max:40 unique:plans (ignore saat update), `name` required max:120, `max_employees` required integer min:1 max:100000, `features` nullable array, `features.*` in daftar `TenantModuleService::MODULES`, `is_active` boolean.
- **Policy/guard:** middleware `role:super_admin` + `abort_unless` di service tidak perlu; **tidak** memakai `permission:` (tenant-agnostik).
- **JSON** (`GET /platform/plans` JSON): `{data:{plans:[{id,code,name,max_employees,features,is_active,tenants_count}], near_limit:[{company_id,name,used,max,percent}]}}`.
- **Audit:** `platform_plan_created|updated|toggled`.
- **Lang:** kunci baru di `lang/en.json` ("Paket", "Batas karyawan", "Mendekati batas", dst.) — satu per teks UI yang F8f tampilkan; jalankan checker.
- **Tes** `PlanQuotaTest`: super_admin buat paket (201/redirect); `code` duplikat → 422; `company_admin` & `manager_hrd` 403; `nearLimit` hanya tenant ≥80%; backfill migrasi memetakan `subscription_plan` lama; tidak lintas-data (tidak mengubah tenant lain saat `updateDefaultLimit`).
- **UI:** F8f W-SA-05, W-SA-02 (kolom kuota).

### G66 · Metrik platform dashboard (W-SA-01)

- **Tanpa migrasi** (kecuali indeks di 100007).
- **Service** `PlatformMetricsService`: `summary(string $period = '30d'): array` — `tenants{active,trial,suspended,expired}` (group by `companies.subscription_status`), `growth` (jumlah tenant dibuat per bulan 12 bulan, dari `companies.created_at`), `quota_usage` (total karyawan aktif / total `max_employees`), `top_near_limit` (`PlanQuotaService::nearLimit`), `service_status` (ringkasan dari `ServiceHealthService::latest()`), `totals{users,employees,audit_logs}` (query tanpa scope: `User::withoutGlobalScopes()->count()` — **VERIFIKASI** apakah `User` memakai `BelongsToCompany`; bila ya pakai `withoutCompanyScope()`). `period` ∈ `7d,30d,90d,12m` (whitelist). **Pendapatan berulang: TIDAK dibangun.**
- **Controller** `PlatformDashboardController`: `index` (Blade `dashboard._platform` oleh F8f; di backend kembalikan `view('dashboard', ['platform'=>$summary])`? **JANGAN** — F8f memanggil service; controller hanya menyediakan JSON), `summary` JSON, `export` CSV.
- **Route:** `GET /platform/dashboard/summary?period=30d` `platform.dashboard.summary` (JSON); `GET /platform/dashboard/export` `platform.dashboard.export` (CSV stream `response()->streamDownload`). Dashboard `/dashboard` yang ada memanggil `PlatformMetricsService` untuk super_admin (edit kecil `DashboardController`, **blok `sr-only` jangan disentuh**).
- **JSON:** `{data:{period,tenants:{active,trial,suspended,expired},growth:[{month:"2026-11",count:3}],quota:{used,max,percent},near_limit:[...],services:[{key,label,status,latency_ms,checked_at}],totals:{users,employees,audit_logs}}}`.
- **Request:** `period` in whitelist (inline validate).
- **Tes** `PlatformMetricsTest`: angka cocok dengan 2 tenant seed; `period` tidak valid → 422; role selain super_admin 403 (JSON & CSV).
- **UI:** F8f W-SA-01.

### G69 · Tenant (wizard, detail, modul, kuota, penangguhan) (W-SA-03/04)

- **Migrasi `100002_create_company_modules_table`:** `company_modules`: `id`, `company_id` foreignId constrained `companies` cascadeOnDelete, `module` string(40), `is_enabled` bool default true, `updated_by` foreignId nullable users nullOnDelete, timestamps; `unique(company_id,module)`; index `company_id`. Backfill: semua tenant yang ada mendapat **semua modul aktif** (tidak ada regresi).
- **Daftar modul tetap** (konstanta `TenantModuleService::MODULES`, **VERIFIKASI** dengan pemilik, diturunkan dari menu sidebar/permission): `employees, attendance, schedules, leave, overtime, payroll, reimbursements, reports, shared_files, announcements`. Modul inti selalu aktif dan tidak bisa dimatikan: dashboard, akun, notifikasi, persetujuan. `central_request` **bukan** modul di sini: diatur toggle G2 (`companies.central_request_enabled`, FB-3a).
- **Service** `TenantLifecycleService`: `saveDraft(array $step, ?Company $c): Company` (simpan ke `setup_draft` json + `setup_status='draft'`, step 1–5: profil, paket, modul, admin pertama, tinjau), `finalize(Company $c): Company` (validasi lengkap, `setup_status='complete'`, buat `company_modules`, buat admin pertama memakai logika `CompanyController::store` yang ada — pindahkan ke service **tanpa mengubah perilaku**), `suspend(Company $c, string $reason, User $actor)` (set `subscription_status='suspended'`, `suspended_at=now()`, `suspended_reason`; **cabut semua token & sesi** pengguna tenant via `PlatformUserService::forceLogoutCompany($c)`), `reactivate(Company $c)`, `assertQuotaForNewEmployee(int $companyId, int $adding = 1)` melempar `ValidationException` pesan `__('Kuota karyawan perusahaan ini sudah penuh.')`. Ringkasan dampak untuk modal tangguhkan: `impact(Company): {users,active_sessions}`.
- **Validasi kuota vs jumlah karyawan:** saat simpan/ubah `max_employees` < jumlah karyawan aktif → error `max_employees` (`__('Batas karyawan tidak boleh di bawah jumlah karyawan aktif (:count).')`). **Hook:** `EmployeeWriter` (method buat karyawan) dan `EmployeeBatchService` (proses impor: hitung total baris valid + aktif sebelum menyimpan; gagalkan seluruh impor dengan pesan jelas) memanggil `assertQuotaForNewEmployee`. **Tes lama impor/karyawan harus tetap hijau**: tenant default seed punya `max_employees` besar (cek `CompanySeeder`; **VERIFIKASI**).
- **Blokir login tenant ditangguhkan/kedaluwarsa (keamanan):**
  - Middleware `EnsureTenantActive` (alias `tenant.active`) dipasang pada grup `['auth','portal']` di `routes/web.php` dan grup `auth:sanctum` di `routes/api.php` (kecuali `/auth/logout`). Untuk `super_admin` (tanpa tenant) lewat. Bila `company.subscription_status ∈ {suspended, expired}`: web → `Auth::logout()`, invalidasi sesi, redirect `/login` dengan error generik; API → 403 `code: "tenant_inactive"` pesan `__('Layanan untuk perusahaan Anda sedang tidak tersedia. Hubungi administrator perusahaan Anda.')`.
  - **LoginController::login (web) dan AuthController::login (API):** setelah **kredensial valid** (hash cocok) dan sebelum membuat sesi/token, cek status tenant; jika nonaktif → pesan yang sama. **Sebelum** kredensial valid tidak boleh ada perbedaan respons (tidak membocorkan akun/tenant). **VERIFIKASI** teks dengan pemilik (G17 melarang pesan "akun nonaktif" yang membocorkan; pesan ini hanya setelah sandi benar).
  - `ExpireTenants` (command `tenants:expire`, jadwal `daily`): `companies.expires_at < today` & status `active|trial` → `expired` + audit `platform_tenant_expired`.
- **Detail bertab:** `TenantController@show` menyiapkan data tab **Ringkasan** (profil, paket, kuota, status), **Pengguna** (paginate 15: nama, email tersamar, peran, status, 2FA — masking via `PlatformUserService::maskEmail`), **Modul** (`TenantModuleService::forCompany`), **Log** (audit 50 terakhir pelaku dari tenant itu). **Tab Tagihan: TIDAK ada.**
- **Enforcement modul:** middleware `EnsureModuleEnabled` (alias `module`, argumen kunci modul). Pasang pada grup route yang sesuai di `routes/web.php` & `routes/api.php`: contoh `Route::middleware('module:payroll')` untuk `/payrolls*`; `leave` → `/leave-requests*`; dst. Modul nonaktif → web 403 halaman error biasa; API 403 `code:"module_disabled"`. `super_admin` lewat. **VERIFIKASI**: pemasangan tidak boleh memecah `RouteAuthorizationMatrixTest`; jalankan.
- **Model** `CompanyModule` (`BelongsToCompany`? **TIDAK** — pakai `withoutCompanyScope` eksplisit di service karena dibaca super_admin).
- **Controller** `TenantController`: `index` (memakai query `CompanyController::index` yang ada + kolom kuota; **tidak menghapus** route `companies.*` lama), `wizard` (GET), `saveStep` (POST), `finalize`, `show`, `modules` (PUT), `suspend`, `reactivate`.
- **Route** (`role:super_admin`): `GET /platform/tenants/wizard/{company?}` `platform.tenants.wizard`; `POST /platform/tenants/wizard/{step}` `platform.tenants.wizard.save` (step 1–5); `POST /platform/tenants/{company}/finalize` `platform.tenants.finalize`; `GET /platform/tenants/{company}` `platform.tenants.show`; `PUT /platform/tenants/{company}/modules` `platform.tenants.modules`; `POST /platform/tenants/{company}/suspend` `platform.tenants.suspend`; `POST /platform/tenants/{company}/reactivate` `platform.tenants.reactivate`.
- **FormRequest:** `TenantWizardStepRequest` (aturan per step: 1 `name` required max:255, `code` required alpha_dash max:20 unique:companies, `email` nullable email, `phone`, `address`; 2 `plan_id` required exists:plans, `subscription_status` in `active,trial`, `max_employees` integer min:1, `expires_at` nullable date after:today; 3 `modules` array, `modules.*` in MODULES; 4 `admin_name`, `admin_email` required email unique:users,email, `admin_password` min:8; 5 kosong), `SuspendTenantRequest` (`reason` required string max:255, `confirm` accepted).
- **JSON** `POST suspend` → `{success:true,message,data:{company_id,status:"suspended",users_logged_out:N}}`.
- **Audit:** `platform_tenant_created|suspended|reactivated|modules_changed|expired`.
- **Tes** `TenantLifecycleTest`, `TenantSuspendedLoginTest`, `TenantModuleTest`: wizard 5 langkah + draf bisa dilanjut; kuota penuh → impor/tambah karyawan ditolak; tenant `suspended`: login web & API ditolak setelah sandi benar dan **respons salah-sandi sama persis untuk tenant aktif/nonaktif**; token lama diblok `tenant_inactive` (403) dan sesi dihapus; `reactivate` memulihkan; modul `payroll` nonaktif → `/payrolls` 403 untuk tenant itu, 200 untuk tenant lain (lintas-tenant); `company_admin`/`manager_hrd` 403 pada semua rute `platform.tenants.*`.
- **UI:** F8f W-SA-03/04.

### G74 · Pengaturan platform (W-SA-14)

- **Migrasi `100003_create_platform_settings_table`:** `platform_settings`: `id`, `key` string(80) unique, `value` json nullable, `updated_by` foreignId nullable users nullOnDelete, timestamps. Kunci baku (konstanta di `PlatformSettingsService::DEFAULTS`): `identity` `{name:"HRMS",logo_path:null,support_email:null}`, `password_policy` `{min_length:8,require_upper:false,require_number:false,require_symbol:false}`, `token_ttl_minutes` `43200`, `maintenance` `{enabled:false,message:null,starts_at:null,ends_at:null}`, `log_retention_days` `{audit:365}`.
- **Service** `PlatformSettingsService`: `get(string $key)`, `set(string $key, mixed $value, User $actor)`, `all()`; cache `Cache::remember('platform_settings', 300, …)` dan `Cache::forget` saat `set`. Nama produk tetap **"HRMS"** (keputusan pemilik; identitas hanya override bila diisi).
- **Kebijakan sandi:** `App\Support\PasswordPolicy::rule(): Password` mengembalikan `Illuminate\Validation\Rules\Password::min($n)` + `mixedCase()/numbers()/symbols()` sesuai setelan. **Pakai** di: `SettingController::updatePassword` (ganti `'min:8'` → `PasswordPolicy::rule()`), `PasswordResetController::reset`, `UserController@store/update`, `CompanyController::store` (`admin_password`), `Api/AuthController::changePassword`. Tes lama dengan sandi sederhana tetap hijau karena default = min 8 tanpa aturan tambahan.
- **TTL token:** `config/sanctum.php` `'expiration'` tetap membaca env sebagai default; `AppServiceProvider::boot` menimpa `config(['sanctum.expiration' => PlatformSettingsService::get('token_ttl_minutes')])` bila tabel ada (`Schema::hasTable`). Rentang valid 60–525600.
- **Pemeliharaan:** middleware `EnsureNotInMaintenance` (alias `maintenance`) pada grup `['auth','portal']` dan `auth:sanctum` (juga `POST /auth/login`): bila aktif (atau `now()` dalam `starts_at..ends_at`) → web 503 halaman error dengan `message` + ID insiden (FB-1 G20); API 503 `code:"maintenance"` `{data:{message,ends_at}}`. `super_admin` lewat.
- **Retensi log:** nilai dipakai `PruneAuditLogs` (G72).
- **Controller** `PlatformSettingsController`: `edit` (`GET /platform/settings` `platform.settings.edit`), `update` (`PUT /platform/settings/{section}` `platform.settings.update`, `section` ∈ `identity,password,token,maintenance,retention`). "Terakhir diubah oleh" = `updated_by` + `updated_at` per kunci (`with('updatedBy')`).
- **FormRequest** `UpdatePlatformSettingsRequest` (aturan per section: `identity.name` required max:60, `logo` nullable image max:1024 mimes png,jpg,svg; `min_length` integer 8–64; `token_ttl_minutes` integer 60–525600; `maintenance.enabled` boolean, `starts_at` nullable date, `ends_at` nullable date after:starts_at, `message` nullable max:255; `audit_days` integer min:90 max:3650).
- **Audit:** `platform_setting_updated` dengan `old_values/new_values` (jangan menyimpan logo biner).
- **Tes** `PlatformSettingsTest`: kebijakan sandi menolak sandi lemah di form ganti sandi; mode pemeliharaan → 503 untuk `manager_hrd`, 200 untuk super_admin; TTL tersimpan & dibaca; role lain 403.
- **UI:** F8f W-SA-14.

### G75 · Banner pemeliharaan/gangguan (shell)

- **Migrasi `100006_create_maintenance_banners_table`:** `maintenance_banners`: `id`, `type` string(20) (`maintenance|incident|info`), `title` string(120), `body` text nullable, `starts_at` timestamp nullable, `ends_at` timestamp nullable, `is_active` bool default true, `incident_id` foreignId nullable `service_incidents` nullOnDelete, `created_by` foreignId nullable users nullOnDelete, timestamps; index `(is_active, starts_at, ends_at)`. Platform-wide (tanpa `company_id`).
- **Service** `MaintenanceBannerService`: `activeForUser(?User $u): array` (aktif & dalam jendela waktu), `create/update/deactivate`. Insiden terbuka (G68) otomatis menghasilkan banner `incident` bila `ServiceIncident.show_banner = true`.
- **Controller:** `MaintenanceBannerController` (web, super_admin): `index/store/update/destroy` → rute `/platform/banners` `platform.banners.index|store|update|destroy` (`PUT/DELETE /platform/banners/{banner}`); `Api\PlatformBannerApiController@show` → `GET /api/v1/platform/banner` (grup `auth:sanctum`, **bukan** `role:super_admin`; semua pengguna login membaca, read-only; **tanpa** `tenant.active`/`maintenance` agar tetap terbaca).
- **View composer** di `AppServiceProvider::boot`: `View::composer('layouts.app', fn($v) => $v->with('platformBanners', MaintenanceBannerService::activeForUser(auth()->user())))` + `components/platform-banner.blade.php` (BARU, hanya merender daftar; F8f yang menyisipkan `<x-platform-banner :banners="$platformBanners"/>` di `layouts/app.blade.php`).
- **FormRequest** `BannerRequest`: `type` in 3 nilai, `title` required max:120, `body` nullable max:1000, `starts_at/ends_at` nullable date (`ends_at` after `starts_at`), `is_active` boolean. Teks banner di-escape (Blade `{{ }}`), **dilarang** `{!! !!}`.
- **JSON** `GET /api/v1/platform/banner`: `{success:true,message:"OK",data:{banners:[{id,type,title,body,starts_at,ends_at}]}}` (array kosong bila tidak ada).
- **Tes** `MaintenanceBannerTest`: banner di luar jendela tidak tampil; semua role login membaca API; hanya super_admin mengelola (403 lain); body HTML ter-escape.
- **UI:** F8f (menyambung ke shell F7); mobile boleh memanggil API (F6/F3 opsional, tidak wajib).

### G68 · Status layanan, insiden, antrean job (W-SA-13)

- **Migrasi `100004_create_service_health_checks_and_incidents_tables`:**
  `service_health_checks`: `id`, `service` string(30) (`web,database,queue,face_service,mail,push,storage`), `status` string(10) (`ok|degraded|down`), `latency_ms` unsigned int nullable, `message` string(255) nullable, `checked_at` timestamp; index `(service, checked_at)`. Retensi 30 hari (dipangkas oleh `CheckServiceHealth`).
  `service_incidents`: `id`, `service` string(30) nullable, `title` string(160), `description` text nullable, `status` string(15) (`investigating|identified|monitoring|resolved`), `severity` string(10) (`minor|major|critical`), `show_banner` bool default false, `started_at`, `resolved_at` nullable, `created_by` foreignId nullable users nullOnDelete, timestamps.
- **Service** `ServiceHealthService`: `checkAll(): array` — `database` (`DB::select('select 1')` + waktu), `queue` (`DB::table('jobs')->count()`, `DB::table('failed_jobs')->count()` bila tabel ada; `degraded` bila `failed_24h > 0` atau `pending > 500`; **VERIFIKASI** ambang), `face_service` (`app(FaceRecognitionService::class)->checkHealth()` yang sudah ada), `mail` (hanya konfigurasi: driver bukan `log` dan host terisi; **tidak mengirim email**), `push` (`PushNotificationService::isConfigured()`), `storage` (tulis & hapus file kecil di disk `local`), `web` (selalu `ok` bila kode jalan). `latest(): Collection` (cek terbaru per layanan), `history(string $service, int $days = 30)` (agregat harian % ok dari data **internal** — bukan uptime eksternal), `queueStats()` `{pending,failed_24h,oldest_pending_seconds}`.
- **Command** `app/Console/Commands/CheckServiceHealth.php` (`service:health-check`): panggil `checkAll`, simpan baris, pangkas `checked_at < now()-30 hari`. **Jadwal di `routes/console.php`:** `Schedule::command('service:health-check')->everyMinute()->withoutOverlapping();` (Laravel scheduler minimal 1 menit; "cek otomatis 60 detik" = tiap menit). Jadwal lain baru: `Schedule::command('tenants:expire')->daily();` `Schedule::command('audit:prune')->dailyAt('02:00');` `Schedule::command('integration-keys:purge-rotated')->daily();`.
- **Controller** `ServiceStatusController`: `index` (`GET /platform/status` `platform.status.index`; JSON `GET /platform/status.json` `platform.status.json`), `check` (`POST /platform/status/check` `platform.status.check` → jalankan `checkAll` sekarang), insiden `store/update/resolve`: `POST /platform/incidents` `platform.incidents.store`, `PUT /platform/incidents/{incident}` `platform.incidents.update`, `POST /platform/incidents/{incident}/resolve` `platform.incidents.resolve`.
- **FormRequest** `IncidentRequest`: `title` required max:160, `service` nullable in daftar layanan, `status` in 4 nilai, `severity` in 3, `description` nullable max:2000, `show_banner` boolean.
- **JSON** `platform.status.json`: `{data:{services:[{key,label,status,latency_ms,checked_at,uptime_30d_percent}],queue:{pending,failed_24h,oldest_pending_seconds},incidents:[{id,title,status,severity,started_at,resolved_at}]}}`. `uptime_30d_percent` = persentase cek `ok` internal (**bukan** pemantau eksternal — NANTI).
- **Audit:** `platform_incident_created|updated|resolved`.
- **Tes** `ServiceStatusTest`: `checkAll` mengembalikan 7 kunci; command menulis baris dan memangkas >30 hari; face-service mati (Http::fake 500) → `down`; insiden `show_banner` muncul di `activeForUser`; role lain 403.
- **UI:** F8f W-SA-13 + kartu W-SA-01.

### G73 · Integrasi: uji koneksi & rotasi kunci (W-SA-12)

- **Migrasi `100005_create_integration_keys_table`:** `integration_keys`: `id`, `service` string(30) (`face_service,github,fcm`; **VERIFIKASI** daftar kunci yang benar-benar dikelola dari UI — hari ini semua dari `.env`/`config/services.php`), `label` string(80), `secret_encrypted` text (cast `encrypted` Laravel; **jangan** log/tampilkan), `secret_hint` string(8) (4 karakter terakhir), `status` string(10) (`active|grace|revoked`), `activated_at`, `grace_until` timestamp nullable, `rotated_by` foreignId nullable users nullOnDelete, timestamps; index `(service,status)`.
- **Service** `IntegrationKeyService`: `testConnection(string $service): array{ok,latency_ms,message}` (face → `FaceRecognitionService::checkHealth`; github → `Http::timeout(3)->get('https://api.github.com/rate_limit')` dengan token bila ada, **VERIFIKASI**; fcm → `isConfigured()` + validasi file kredensial terbaca; mail → konfigurasi saja), `testAll()`, `rotate(string $service, string $newSecret, int $graceHours, User $actor)`: kunci lama → `grace` dengan `grace_until=now()+graceHours`, kunci baru `active`; `resolveActive(service)` dipakai `FaceRecognitionService`/`AppVersionApiController` **hanya bila** baris `integration_keys` aktif ada, jika tidak jatuh ke `config(...)` (kompat). Selama masa tenggang kedua kunci valid (untuk face-service header `X-API-Key` dicoba kunci aktif dulu; **VERIFIKASI** apakah face-service mendukung dua kunci — bila tidak, masa tenggang hanya berlaku untuk penerimaan webhook masuk `AppVersionApiController::sync` yang membandingkan secret). Command `integration-keys:purge-rotated` menandai `revoked` lewat `grace_until`.
- **Controller** `IntegrationController`: `index` (menggantikan sumber data `SettingController::integrations`, view tetap), `test` (`POST /platform/integrations/{service}/test` `platform.integrations.test`), `testAll` (`POST /platform/integrations/test-all` `platform.integrations.test-all`), `rotate` (`POST /platform/integrations/{service}/rotate` `platform.integrations.rotate`, **middleware `step_up`**).
- **FormRequest** `RotateIntegrationKeyRequest`: `secret` required string min:16 max:255, `grace_hours` required integer min:0 max:168.
- **JSON** `test`: `{success:true,message,data:{service,ok,latency_ms,message,tested_at}}`; `rotate`: `{data:{service,secret_hint,status:"active",old_key_grace_until}}` (**tidak pernah** mengembalikan secret).
- **Audit:** `platform_integration_tested` (tanpa secret), `platform_integration_key_rotated` (`new_values` hanya `secret_hint`,`grace_until`).
- **Tes** `IntegrationKeyTest`: secret tersimpan terenkripsi (`DB::table` ≠ plaintext), respons tak memuat secret, rotasi tanpa step-up → 403/redirect konfirmasi, kunci lama `grace` lalu `revoked` setelah `grace_until`, role lain 403, `IntegrationsSettingsTest` lama tetap hijau.
- **UI:** F8f W-SA-12.

### G70 · Pengguna global (W-SA-06/07)

- **Tanpa migrasi baru** selain indeks (100007: index `users(company_id,status)`, `audit_logs(created_at)`).
- **Service** `PlatformUserService`: `maskEmail(string): string` (`a***@d***.com`: huruf pertama lokal + `***` + `@` + huruf pertama domain + `***` + TLD), `list(array $filters)` (**filter:** `company_id`, `role`, `status`, `channel` = `web|mobile` (web = peran selain `employee`; mobile = punya `push_token`/`device_id`; **VERIFIKASI** definisi), `two_factor` = `on|off`, `search`), `twoFactorStats(): {enabled,total}`, `reveal(User $target, User $actor): string` (audit), `forceLogout(User $target, User $actor)` (hapus `personal_access_tokens` milik user + `DB::table('sessions')->where('user_id',…)->delete()` lewat `DeviceSessionService` FB-1), `forceLogoutCompany(Company $c)`, `disableTwoFactor(User $target, string $reason, User $actor)` (null-kan `two_factor_secret`, `two_factor_recovery_codes`, `two_factor_enabled=false`, `two_factor_confirmed_at=null`; audit dengan `reason`), `sessions(User $u)` (`DeviceSessionService::listFor`).
- **Controller** `PlatformUserController`: `index` (`GET /platform/users`), `show`, `reveal`, `forceLogout`, `disableTwoFactor`, `sessions`.
- **Route** (`role:super_admin`): `GET /platform/users` `platform.users.index`; `GET /platform/users/{user}` `platform.users.show`; `POST /platform/users/{user}/reveal-email` `platform.users.reveal` (**middleware `step_up`**); `POST /platform/users/{user}/force-logout` `platform.users.force-logout`; `POST /platform/users/{user}/disable-2fa` `platform.users.disable-2fa` (**`step_up`**); `GET /platform/users/{user}/sessions` `platform.users.sessions` (JSON). Route lama `users.*` (UserController) **tidak dihapus**.
- **FormRequest** `DisableTwoFactorRequest`: `reason` required string min:5 max:255.
- **Policy/guard:** super_admin tidak boleh `forceLogout`/`disableTwoFactor` dirinya sendiri lewat endpoint ini (`abort(422)`); `User` yang dituju dipanggil dengan `User::withoutGlobalScopes()` bila `User` ber-scope tenant (**VERIFIKASI** `grep -n BelongsToCompany app/Models/User.php`).
- **JSON** list: `{data:[{id,name,email_masked,role,tenant:{id,name},channel,two_factor,status,last_login_at}],meta:{current_page,last_page,per_page,total,two_factor:{enabled,total}}}`; `reveal` → `{data:{email}}` (sekali, tidak di-cache).
- **Audit:** `platform_user_email_revealed`, `platform_user_force_logout`, `platform_user_2fa_disabled` (+reason).
- **Tes** `PlatformUserTest`: email dimask di list; `reveal` butuh step-up & terekam di audit; force logout menghapus token & sesi user target saja (user tenant lain tidak terpengaruh); disable 2FA wajib alasan; `company_admin` 403 pada seluruh `platform.users.*`; super_admin tidak bisa menghapus 2FA/sesi dirinya sendiri lewat endpoint.
- **UI:** F8f W-SA-06/07 (+ `GET /platform/users/{user}/sessions` untuk F8e G62 boleh memakai `DeviceSessionService` langsung).

### G71 · Peran & izin (W-SA-09/10)

- **Tanpa migrasi.** **Peran khusus: TIDAK dibangun.**
- **Sumber default:** buat `config/role_defaults.php` (BARU) dengan array `['super_admin'=>[perm…],'company_admin'=>[…],'ceo'=>[…],'manager_hrd'=>[…],'rd_leader'=>[…],'taiwan_account'=>[…],'employee'=>[…]]` — **salin persis** daftar izin dari `DatabaseSeeder.php` baris ~37–122 (baca file, jangan menebak; peran yang ada di seeder tetapi tak tercantum di atas disalin juga). Ubah `DatabaseSeeder` agar `->permissions()->sync(Permission::whereIn('name', config('role_defaults.'.$role))->pluck('id'))`. **Cek:** `php artisan test --compact` seluruhnya hijau (perilaku seed sama) dan `RbacAuthorizationTest` hijau.
- **Service** `RoleMatrixService`: `matrix(): array` — baris = modul (kelompokkan izin dengan awalan kata kerja: `view_*|manage_*|approve_*|export_*` → modul = sisa nama, mis. `manage_leave` → `leave`), kolom aksi `view|manage|approve|export`, sel = daftar peran yang memiliki; `compare(Role $a, Role $b): array{only_a,only_b,both}`; `resetToDefault(Role $r, User $actor): void` (sinkron ke `config('role_defaults.'.$r->name)` dalam `DB::transaction`, ditolak untuk peran yang tidak ada di config); `isSensitive(string $permission): bool` (daftar konstanta: `manage_roles`, `manage_users`, `manage_payroll`, `export_reports`, `view_audit_logs`, `manage_employees`).
- **Konfirmasi izin sensitif:** `RoleController@update` yang ada **dipertahankan** (proteksi izin kritis `super_admin` tidak diubah). Tambah: bila perubahan **menambah** izin sensitif ke peran, request wajib memuat `confirm_sensitive=1` + melewati `step_up`; jika tidak → redirect kembali dengan error `__('Konfirmasi diperlukan untuk izin sensitif.')`. Perubahan di `RoleController@update` minimal (blok baru sebelum transaksi).
- **Controller** `RoleMatrixController`: `matrix` (`GET /platform/roles/matrix` `platform.roles.matrix`), `compare` (`GET /platform/roles/compare?a={id}&b={id}` `platform.roles.compare`, JSON), `reset` (`POST /platform/roles/{role}/reset` `platform.roles.reset`, **`step_up`**).
- **FormRequest:** compare: `a`,`b` required exists:roles dan `different:b` (inline validate).
- **JSON** compare: `{data:{a:{id,name},b:{id,name},only_a:[perm],only_b:[perm],both:[perm]}}`; matrix: `{data:{modules:[{module,actions:{view:[role],manage:[role],approve:[role],export:[role]}}],roles:[{id,name}]}}`.
- **Audit:** `platform_role_reset`, `role_permissions_updated` (sudah ada di `RoleController`? **VERIFIKASI**; bila belum, tambahkan dengan `old_values/new_values` daftar izin).
- **Tes** `RoleMatrixTest`: matriks mencerminkan DB; reset mengembalikan izin default dan menghapus yang ditambahkan; reset peran tak dikenal → 404; menambah izin sensitif tanpa konfirmasi ditolak; `super_admin` tetap tidak bisa kehilangan izin kritis (tes lama); `company_admin` 403.
- **UI:** F8f W-SA-09/10.

### G72 · Audit lintas tenant (W-SA-11)

- **Migrasi `100007`:** index `audit_logs(created_at)` dan `audit_logs(user_id, created_at)` (bila belum; cek `Schema::hasIndex`).
- **Service** `PlatformAuditService`: `query(array $f): Builder` pada `AuditLog::query()` (super_admin → tidak ter-scope karena `TenantContext::currentCompanyId()===null`), filter `company_id` (via `whereHas('user', fn($q)=>$q->where('company_id',$id))`; baris tanpa pelaku = "Sistem"), `action`, `user_id`, `date_from/date_to`, `search`; `diff(AuditLog $log): array{rows:[{field,old,new}]}` (gabung `old_values`/`new_values`; **sembunyikan nilai** untuk kunci `password`,`two_factor_secret`,`two_factor_recovery_codes`,`secret_encrypted`,`token` → `"••••"`); `retentionDays(): int` dari `PlatformSettingsService` (default 365).
- **Command** `audit:prune` (`PruneAuditLogs`): hapus `AuditLog::withoutGlobalScopes()->where('created_at','<',now()->subDays($days))` secara chunked (1000); log hasil di konsol; **tidak** menulis audit baris-per-baris.
- **Controller** `PlatformAuditController`: `index` (`GET /platform/audit` `platform.audit.index`, mendukung `?company_id=`), `show` (`GET /platform/audit/{auditLog}` `platform.audit.show`, JSON drawer), `export` (`GET /platform/audit/export` `platform.audit.export`; bila rentang >90 hari → antre ke job `ExportAuditLogJob` — **kebutuhan itu milik G55 (FB-5)**; di sini cukup ekspor sinkron ≤90 hari, lebih → 422 `__('Persempit rentang tanggal.')`).
- **FormRequest** `PlatformAuditFilterRequest`: `company_id` nullable exists:companies, `date_from/date_to` nullable date, `per_page` in 25,50,100.
- **JSON** `show`: `{data:{id,action,action_label,actor:{id,name,tenant},entity_type,entity_id,ip_address,created_at,diff:[{field,old,new}]}}`.
- **Tes** `PlatformAuditTest`: super_admin melihat log dua tenant; filter `company_id` memisahkan; nilai rahasia disamarkan di diff; `audit:prune` menghapus >365 hari dan menyisakan yang baru; `manager_hrd` tetap hanya melihat tenant sendiri lewat `/audit-logs` (regresi `TenantIsolationTest`); `company_admin` 403 pada `platform.audit.*`.
- **UI:** F8f W-SA-11.

## 7. Potongan kode

**Middleware tenant aktif** (`app/Http/Middleware/EnsureTenantActive.php`, BARU):
```php
public function handle(Request $request, Closure $next): Response
{
    $user = $request->user();
    if ($user && ! TenantContext::isPlatformAdmin($user)) {
        $status = Company::query()->withoutGlobalScopes()->whereKey($user->company_id)->value('subscription_status');
        if (in_array($status, ['suspended', 'expired'], true)) {
            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'message' => __('Layanan untuk perusahaan Anda sedang tidak tersedia. Hubungi administrator perusahaan Anda.'), 'code' => 'tenant_inactive'], 403);
            }
            Auth::logout();
            $request->session()->invalidate();
            return redirect('/login')->withErrors(['email' => __('Layanan untuk perusahaan Anda sedang tidak tersedia. Hubungi administrator perusahaan Anda.')]);
        }
    }
    return $next($request);
}
```
(`Company` tidak memakai `BelongsToCompany`, jadi `withoutGlobalScopes()` aman/no-op; **VERIFIKASI**.)

**Cek login setelah kredensial valid** (sisipkan di `LoginController::login` setelah `Hash::check` lolos dan di `Api\AuthController::login` setelah cek sandi, **sebelum** `Auth::login`/`createToken`):
```php
if ($user->company_id && ! TenantContext::isPlatformAdmin($user)
    && in_array(Company::query()->whereKey($user->company_id)->value('subscription_status'), ['suspended', 'expired'], true)) {
    // web: back()->withErrors(['email' => $msg]);  API: sendError($msg, 403, null, 'tenant_inactive')
}
```

**Masking email:**
```php
public function maskEmail(string $email): string
{
    [$local, $domain] = array_pad(explode('@', $email, 2), 2, '');
    $dot = strrpos($domain, '.');
    $tld = $dot === false ? '' : substr($domain, $dot);
    return mb_substr($local, 0, 1).'***@'.mb_substr($domain, 0, 1).'***'.$tld;
}
```

**Hook kuota** (di `EmployeeWriter`, sebelum `Employee::create`):
```php
app(TenantLifecycleService::class)->assertQuotaForNewEmployee($companyId);
```

**Jadwal** (`routes/console.php`):
```php
Schedule::command('service:health-check')->everyMinute()->withoutOverlapping();
Schedule::command('tenants:expire')->daily();
Schedule::command('audit:prune')->dailyAt('02:00');
Schedule::command('integration-keys:purge-rotated')->daily();
```

## 8. Cek lulus

- [ ] Semua rute `platform.*` → 403 untuk `company_admin`, `manager_hrd`, `taiwan_account`, `employee`; 200 untuk super_admin.
- [ ] Tenant `suspended`: login web & API gagal setelah sandi benar; token lama 403 `tenant_inactive`; tenant lain tidak terpengaruh.
- [ ] Respons login salah-sandi identik untuk akun di tenant aktif, tenant nonaktif, dan email tak terdaftar.
- [ ] Impor/tambah karyawan melewati kuota ditolak; di bawah kuota tetap jalan (tes impor lama hijau).
- [ ] Email global tersamar; `reveal` butuh `step_up` dan tercatat di audit.
- [ ] Secret integrasi tidak pernah muncul di respons, log, atau audit.
- [ ] `DatabaseSeeder` memakai `config/role_defaults.php`; semua tes RBAC lama hijau.
- [ ] `php artisan schedule:list` memuat 4 jadwal baru.
- [ ] Gate FB-00 §3.2 hijau (pint, phpstan, test, check-translations).

## 9. Commit

Satu commit per gap, Conventional Commits Inggris, tanpa `Co-Authored-By`, tanpa push:
`feat(platform): plan catalog and quota (G67)` · `feat(platform): platform metrics summary (G66)` · `feat(platform): tenant lifecycle, modules and suspended-login block (G69)` · `feat(platform): platform settings and password policy (G74)` · `feat(platform): maintenance banners (G75)` · `feat(platform): service health, incidents and queue stats (G68)` · `feat(platform): integration test and key rotation (G73)` · `feat(platform): global users with masked email and force logout (G70)` · `feat(platform): role matrix, compare and reset (G71)` · `feat(platform): cross-tenant audit with retention (G72)`.

## 10. Pitfalls

1. Jangan menghapus route `companies.*`/`users.*`/`roles.*`/`settings.integrations` lama; F8f masih memakainya. Nama field form tetap.
2. `User` mungkin ber-scope tenant: query lintas tenant wajib `withoutCompanyScope()` (**VERIFIKASI**); tes `TenantIsolationTest` harus tetap hijau.
3. `AuditLog` scope memakai `whereHas('user')`; filter tenant di G72 hanya valid untuk log yang punya pelaku.
4. Jangan membuat pesan berbeda antara "email tidak ada", "tenant ditangguhkan", dan "sandi salah" **sebelum** sandi terverifikasi (privasi, G17).
5. Pemasangan middleware `module:` bisa memecah `RouteAuthorizationMatrixTest`; jalankan tes itu setelah tiap pemasangan grup.
6. Mode pemeliharaan harus mengecualikan `super_admin` dan `/api/v1/platform/banner`, atau Anda terkunci dari panel.
7. Jangan menyimpan secret/kata sandi di `old_values/new_values` audit.
8. TTL token mengubah `config('sanctum.expiration')` saat boot: guard `Schema::hasTable('platform_settings')` agar `migrate` pada DB kosong tidak error.
9. Tidak ada kolom harga/tagihan; jangan menambah (NANTI).
10. Teks UI baru wajib masuk `lang/en.json` (checker gagal bila lupa). Nama produk tetap "HRMS".
11. Peran khusus (custom role) **dilarang** dibangun: banyak `role:` middleware memakai nama peran tetap.
12. Item VERIFIKASI (tanyakan pemilik, jangan menebak): daftar `MODULES`; wording pesan tenant nonaktif; perilaku `updateDefaultLimit`; daftar kunci integrasi & dukungan dua-kunci face-service; definisi filter `channel` web/mobile; ambang status antrean.
