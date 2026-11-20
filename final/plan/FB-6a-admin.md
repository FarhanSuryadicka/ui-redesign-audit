# FB-6a · Backend — Admin Perusahaan (G61, G62, G63)

Ikuti `00-aturan-dan-cara-kerja.md` dan **`FB-00-triase-gap.md` §3 (konvensi) + §4 (sub-item yang tidak dibangun)**. Repo `C:\PROJECT\External\System HR\web\`, branch `redesign/ui-v2`. Fase ini **hanya backend** (`web\`); tampilan dikerjakan F8e.

---

## 1. Tujuan

Membangun data & aksi backend yang dibutuhkan layar Admin Perusahaan (`company_admin`) di mockup `web-admin.html`:

| Gap | Isi | Layar pemakai (fase UI) |
|---|---|---|
| **G61** | Metrik dashboard admin (pengguna aktif, undangan tertunda, 2FA akun web %, login gagal 24 jam, kesehatan konfigurasi % + checklist), aksi cepat (buat akun massal via undangan, kirim pengingat wajah, wajibkan 2FA), profil perusahaan (nama legal, NPWP, logo, bahasa) | W-ADM-01, W-ADM-06 (F8e) |
| **G62** | Pengguna: reset kata sandi, izin efektif, daftar sesi + keluarkan perangkat, nonaktifkan 2FA (+alasan wajib), undangan via email | W-ADM-02/03/04 (F8e), W-SA-07 (F8f memakai ulang) |
| **G63** | Pengaturan absensi wajah (ambang kecocokan, anti-spoof), notifikasi & pengingat, kantor multi-lokasi dengan validasi | W-ADM-05, W-ADM-07 (F8e) |

Aturan: semua data **terkunci ke `company_id` admin itu** (lintas tenant = 403/404); `company_admin` **tidak pernah** boleh menyentuh akun `super_admin`; tidak ada plaintext password di mana pun.

## 2. Prasyarat

1. **FB-1 selesai** (kontrak yang **dikutip, bukan dibuat ulang** di sini — buka `FB-1-auth-akun-tenant.md` dan pakai nama **persis** yang tertulis di sana):
   - `App\Services\DeviceSessionService` — daftar sesi per pengguna & pencabutan (token Sanctum + sesi web). Fase ini memanggil tiga operasi: daftar sesi pengguna, cabut satu sesi, cabut semua sesi. **VERIFIKASI:** nama method final (di bawah ditulis `listFor(User)`, `revoke(User, string)`, `revokeAll(User)` sebagai asumsi — sesuaikan dengan FB-1).
   - Konfirmasi ulang (`step_up`): middleware alias `step_up` dan/atau `App\Services\StepUpConfirmationService`. **VERIFIKASI:** nama alias/kelas final dari FB-1.
   - `users.locale` (locale `id`/`en`) — dipakai pada `companies.default_locale`.
2. **FB-3a selesai** (alur persetujuan; fase ini tidak mengubahnya, hanya memakai `ApprovalSetting` untuk checklist kesehatan).
3. Gate baseline hijau (`00` §5). `git status` bersih.
4. Akun uji: `company_admin` di `database/seeders/UserSeeder.php`; `admin@aranus.local` (super_admin); buat tenant kedua di test (pola `tests/Feature/TenantIsolationTest.php`).

## 3. File wajib dibaca (semua sudah ada kecuali ditandai)

Dokumen: `F8e-web-admin.md` (G61–G63 di tabel akhir, §6 W-ADM-01/04/05/06/07), `FB-00-triase-gap.md` §3.

Kode (baca baris yang relevan saja, jangan seluruh file besar):
- `web/routes/web.php` — grup users (≈ baris 473–488), settings (≈ 517–563), face-enrollments (≈ 224–240).
- `web/app/Http/Controllers/DashboardController.php` (`index`, mulai baris ≈ 22; cabang per role dibuat F8a), `web/app/Services/DashboardMetricsService.php`.
- `web/app/Http/Controllers/UserController.php` (`store` ≈ 117–190: **aturan whitelist role yang harus ditiru untuk undangan**; `show` ≈ 192; `toggleStatus` ≈ 336), `web/app/Policies/UserPolicy.php` (`manage`).
- `web/app/Http/Controllers/SettingController.php` (`company` ≈ 144, `updateCompany` ≈ 179, `resolveCompanyContext`, `authorizeCompanySettings`), `web/app/Http/Controllers/OfficeSettingController.php`, `web/app/Policies/OfficeSettingPolicy.php`, `web/app/Models/OfficeSetting.php` (**`getActive()` dan `isWithinGeofence()`**).
- `web/app/Models/{User,Company,Role,Permission}.php`; `web/app/Services/TwoFactorService.php`; `web/app/Http/Controllers/Auth/{LoginController,PasswordResetController}.php`; `web/bootstrap/app.php` (limiter `login` baris ≈ 31, alias middleware).
- `web/app/Http/Controllers/Api/AttendanceApiController.php` (`getGeofenceConfig` ≈ baris 35; pemanggilan geofence ≈ 329; anti-spoof ≈ 431; ambang wajah ≈ 461), `web/app/Services/FaceRecognitionService.php` (`getThreshold()`), `web/app/Services/AttendanceReminderService.php`, `web/config/attendance.php` (blok `reminders`), `web/config/services.php` (`face_service.threshold`).
- `web/app/Mail/NewEmployeeWelcomeMail.php` + `web/resources/views/emails/new_employee_welcome.blade.php` (pola Mailable + `UserLocale`).
- `web/routes/console.php` (jadwal; `model:prune`).
- Tes pola: `tests/Feature/{AdminManagementTest,CompanySettingsTest,CompanyManagementTest,IntegrationsSettingsTest,LoginThrottleTest,TwoFactorAuthenticationTest,RouteAuthorizationMatrixTest,TenantIsolationTest,GeofenceSpatialTest,FaceEnrollmentTest}.php`.

### Temuan penting hasil inspeksi kode (jangan diabaikan)
1. **Login gagal tidak dicatat.** `LoginController` hanya menulis `AuditLog` untuk `user_login`, `user_login_recovery_code`, `user_logout`. Tidak ada sumber data "login gagal 24 jam" → perlu tabel baru `login_attempts` (G61).
2. **`OfficeSetting::getActive()` memakai `static::query()->first()` tanpa filter perusahaan** (model tidak memakai `BelongsToCompany`, walau kolom `company_id` ada). Artinya di multi-tenant yang terbaca adalah baris pertama global. Fase ini memperbaikinya lewat `office_locations` + `GeofenceService` (G63). **VERIFIKASI:** konfirmasi ke pemilik bahwa perilaku lama memang bug (bukan disengaja karena baru satu tenant memakai absen).
3. Ambang kecocokan wajah dibandingkan **di sisi web** (`FaceRecognitionService::getThreshold()` ← `config('services.face_service.threshold')` = 0.363), jadi bisa dibuat per perusahaan tanpa mengubah `face-service`. Keputusan anti-spoof (`spoof.is_real`) diambil **di dalam face-service**; web hanya memilih apakah hasilnya ditegakkan.
4. Pengingat absen memakai `config('attendance.reminders.*.send_at')` global (scheduler `attendance:send-reminders` tiap 5 menit di `routes/console.php`).
5. `UserPolicy::manage` sudah menolak target `super_admin` dan lintas perusahaan; **pakai ulang**, jangan menulis ulang.

## 4. File boleh diubah / dibuat

**BARU** (`web\`):
- Migrasi: `database/migrations/2026_11_27_100001_add_profile_and_security_to_companies_table.php`, `…_100002_create_login_attempts_table.php`, `…_100003_create_user_invitations_table.php`, `…_100004_create_office_locations_table.php`, `…_100005_create_company_attendance_settings_table.php`.
- Model: `app/Models/{LoginAttempt,UserInvitation,OfficeLocation,CompanyAttendanceSetting}.php`.
- Service: `app/Services/{AdminDashboardService,ConfigHealthService,UserInvitationService,UserAdminService,GeofenceService,CompanyAttendanceSettingService}.php`.
- Listener: `app/Listeners/RecordLoginAttempt.php`.
- Controller: `app/Http/Controllers/{UserInvitationController,UserSecurityController,CompanySecurityController,OfficeLocationController,CompanyAttendanceSettingController}.php`; `app/Http/Controllers/Auth/InvitationAcceptController.php`.
- Request: `app/Http/Requests/Admin/{StoreInvitationRequest,BulkInvitationRequest,AcceptInvitationRequest,DisableTwoFactorRequest,UpdateCompanyProfileRequest,StoreOfficeLocationRequest,UpdateOfficeLocationRequest,UpdateFaceSettingsRequest,UpdateReminderSettingsRequest}.php` (folder `Admin` **BARU**).
- Middleware: `app/Http/Middleware/EnforceCompanyTwoFactor.php`.
- Mail: `app/Mail/UserInvitationMail.php`; view `resources/views/emails/user_invitation.blade.php`.
- Test: `tests/Feature/{AdminDashboardMetricsTest,CompanyProfileTest,UserInvitationTest,UserSecurityAdminTest,CompanyTwoFactorEnforcementTest,OfficeLocationTest,CompanyFaceSettingsTest,CompanyReminderSettingsTest}.php`.

**MODIFY**: `routes/web.php`; `bootstrap/app.php` (alias `enforce_2fa`); `app/Providers/AppServiceProvider.php` (daftarkan listener `Illuminate\Auth\Events\Failed` & `Login`); `app/Http/Controllers/DashboardController.php` (kirim `$adminMetrics` hanya untuk company_admin; titik sisip kecil — F8a mungkin sudah memberi cabang role); `app/Http/Controllers/SettingController.php` (`company`, `updateCompany`: field baru); `app/Http/Controllers/OfficeSettingController.php` (sinkron ke lokasi utama); `app/Models/{Company,OfficeSetting}.php`; `app/Policies/UserPolicy.php`; `app/Services/FaceRecognitionService.php`; `app/Services/AttendanceReminderService.php`; `app/Http/Controllers/Api/AttendanceApiController.php` (geofence + anti-spoof + threshold); `app/Http/Controllers/Api/AuthController.php` & `Auth/LoginController.php` (hanya bila listener tidak cukup — lihat langkah 3); `routes/console.php` (prune `LoginAttempt`); `lang/en.json`, `lang/id/{users,settings}.php`, `lang/en/{users,settings}.php`; `database/factories` seperlunya.

**JANGAN diubah**: `face-service\`, `mobile\`, view `*.blade.php` selain `emails/user_invitation.blade.php` (UI = F8e), `ApprovalAuthorizationService`, seeder role/izin (kecuali tertulis), kolom/aturan yang tidak disebut.

## 5. Langkah bernomor

Satu langkah = satu perubahan + **cek**. Gate penuh sebelum tiap commit.

### Grup A — fondasi tenant (G61, G63)
1. Migrasi `…_100001`: tambah ke `companies` kolom `legal_name`, `npwp`, `logo_path`, `default_locale`, `require_two_factor`, `two_factor_enforced_at` (§6.1). Update `Company::$fillable` + `casts`. **cek:** `php artisan migrate` lalu `php artisan migrate:rollback --step=1` bersih.
2. Migrasi `…_100002` `login_attempts` + model `LoginAttempt` + listener `RecordLoginAttempt` (§6.1). Daftarkan di `AppServiceProvider::boot()` memakai `Event::listen(Failed::class, …)` dan `Event::listen(Login::class, …)`. **cek:** test login gagal membuat 1 baris.
3. API mobile (`Api/AuthController::login`) **tidak** memicu event `Failed` karena memakai `Hash::check` manual. Tambahkan panggilan `LoginAttempt::record($request, $user|null, 'api', false)` pada cabang kredensial salah (baca method `login` baris ≈ 22–60 dulu) dan `true` saat sukses. Jangan mengubah pesan error (G17 milik FB-1). **cek:** `tests/Feature/Api/MobileApiTest.php` tetap hijau.
4. `AdminDashboardService` + `ConfigHealthService` (§6.1) dan sambungkan di `DashboardController` (variabel `$adminMetrics`, hanya `isCompanyAdmin()`). **cek:** `AdminDashboardMetricsTest`.

### Grup B — profil & aksi cepat (G61)
5. `UpdateCompanyProfileRequest` + perluas `SettingController::updateCompany` (field baru + upload logo). **cek:** `CompanySettingsTest` lama hijau + `CompanyProfileTest`.
6. `CompanySecurityController@requireTwoFactor` + middleware `EnforceCompanyTwoFactor` (alias `enforce_2fa`), pasang di grup `['auth','portal']` pada `routes/web.php`. **cek:** `CompanyTwoFactorEnforcementTest`.

### Grup C — pengguna (G62)
7. Migrasi `…_100003` `user_invitations` + model + `UserInvitationService` + Mail + view email + `UserInvitationController` + `InvitationAcceptController` + route. **cek:** `UserInvitationTest`.
8. `UserAdminService` (reset sandi, izin efektif, nonaktifkan 2FA) + `UserSecurityController` + method baru `UserPolicy` + route. **cek:** `UserSecurityAdminTest`.

### Grup D — pengaturan absensi (G63)
9. Migrasi `…_100004` `office_locations` (+ backfill dari `office_settings`) + model + `GeofenceService` + `OfficeLocationController`. **cek:** `OfficeLocationTest` + `GeofenceSpatialTest` lama hijau.
10. Ubah `AttendanceApiController` memakai `GeofenceService` (§6.3). **cek:** `tests/Feature/Api/FaceAttendanceApiTest.php`, `AttendanceLivenessTest.php` hijau.
11. Migrasi `…_100005` `company_attendance_settings` + service + controller; hubungkan ke `FaceRecognitionService` & `AttendanceReminderService`. **cek:** `CompanyFaceSettingsTest`, `CompanyReminderSettingsTest`, `AttendanceReminderTest` hijau.

### Grup E — penutup
12. Terjemahan (§6.5), `RouteAuthorizationMatrixTest` diperbarui (tambah route baru), gate penuh, laporan `00` §9.

## 6. Spesifikasi per gap

### 6.1 G61 — metrik dashboard admin + profil perusahaan + aksi cepat

**Migrasi `2026_11_27_100001_add_profile_and_security_to_companies_table.php`** (bungkus `Schema::hasColumn`, isi `down()`):

| Kolom `companies` | Tipe | Catatan |
|---|---|---|
| `legal_name` | `string(255)` null | Nama badan hukum |
| `npwp` | `string(25)` null | Format bebas (`99.999.999.9-999.999`); validasi regex di Request |
| `logo_path` | `string(255)` null | Path relatif di disk `public`: `company-logos/{company_id}/{uuid}.{ext}` |
| `default_locale` | `string(5)` default `'id'` | ∈ `SetLocaleMiddleware::SUPPORTED_LOCALES` (`['id','en']`) |
| `require_two_factor` | `boolean` default `false` | Aksi "Wajibkan 2FA" |
| `two_factor_enforced_at` | `timestamp` null | Waktu admin menyalakan |

**Migrasi `…_100002_create_login_attempts_table.php`:**

| Kolom | Tipe | Catatan |
|---|---|---|
| `id` | bigIncrements | |
| `company_id` | `foreignId` null → `companies` `nullOnDelete` | diisi dari pengguna yang cocok; `null` bila email tidak dikenal (**tidak** dihitung di metrik tenant) |
| `user_id` | `foreignId` null → `users` `nullOnDelete` | |
| `email_hash` | `char(64)` | `hash('sha256', mb_strtolower(trim($email)))` — **jangan simpan email mentah** (privasi) |
| `ip_address` | `string(45)` null | |
| `user_agent` | `string(255)` null | `Str::limit` |
| `channel` | `string(8)` | `web` / `api` |
| `successful` | `boolean` | |
| `created_at` | `timestamp` | tanpa `updated_at` |

Index: `(company_id, successful, created_at)`, `(email_hash, created_at)`. Model `LoginAttempt` (`$timestamps = false`, `use MassPrunable` dengan `prunable()` = `created_at < now()->subDays(30)`), method statis `LoginAttempt::record(Request $r, ?User $user, string $channel, bool $ok): void`. Listener `RecordLoginAttempt` menangani `Failed` (`$event->user` bisa null; email dari `$event->credentials['email']`) dan `Login` (successful true). Tambah ke `routes/console.php`: `Schedule::command('model:prune', ['--model' => [\App\Models\LoginAttempt::class]])->daily();` (ikuti baris `model:prune` yang ada). Model **tidak** memakai `BelongsToCompany` (baris `company_id` null harus bisa ditulis oleh proses tanpa login); setiap query metrik **wajib** `->where('company_id', $companyId)` manual.

**`AdminDashboardService::metrics(Company $company): array`** — bentuk (juga dipakai view F8e `dashboard/_admin.blade.php`):
```php
[
  'active_users'        => int,   // users.status='active' & company_id
  'pending_invitations' => int,   // user_invitations accepted_at null, revoked_at null, expires_at > now
  'two_factor_web_pct'  => int,   // 0..100, hanya pengguna ber-peran web (role.name != 'employee') & aktif; pembilang two_factor_enabled=true
  'two_factor_web_total'=> int,
  'failed_logins_24h'   => int,   // login_attempts successful=false, company_id, created_at >= now()-24h
  'config_health'       => ['percent'=>int, 'items'=>[['key'=>string,'label'=>string,'ok'=>bool,'hint_route'=>string|null], ...]],
  'unregistered_faces'  => int,   // sudah ada di $dashboard['unregistered_faces_count']; pakai sumber yang sama
  'require_two_factor'  => bool,
]
```
**`ConfigHealthService::items(Company $c)`** — checklist **tepat** 8 butir, `percent = round(ok/8*100)`:
1. `company_profile` — `legal_name`, `npwp`, `logo_path` terisi (hint `settings.company`).
2. `office_location` — ≥1 `office_locations` aktif dengan koordinat valid (hint `settings.office`).
3. `schedule` — config jam kerja diatur (baca `SettingController::schedule` untuk sumber nilainya; **VERIFIKASI** bila tidak ada penanda "sudah diatur").
4. `approval_flow` — ada `ApprovalSetting` aktif untuk `leave` & `overtime` (`ApprovalSetting::ruleFor($company->id, 'leave')`).
5. `leave_types` — `LeaveType` perusahaan ≥ 1.
6. `holidays` — `Holiday` tahun berjalan ≥ 1.
7. `two_factor` — `two_factor_web_pct >= 80` atau `companies.require_two_factor`.
8. `faces` — `unregistered_faces == 0`.
Semua query lewat model ber-scope tenant atau `where('company_id', …)` eksplisit.

**Aksi cepat** (route web, grup `['auth','portal','role:super_admin,company_admin','permission:manage_users']`):

| Aksi | Route | Nama | Catatan |
|---|---|---|---|
| Wajibkan 2FA | `POST /settings/security/require-two-factor` | `settings.security.require-two-factor` | body `enabled` boolean; middleware `step_up` (FB-1); audit `company_two_factor_required`/`company_two_factor_optional` (old/new `require_two_factor`); hanya perusahaan milik pengguna (super_admin: `company_id` dari query `?company=` dan **VERIFIKASI** apakah perlu) |
| Buat akun massal | `POST /users/invitations/bulk` | `users.invitations.bulk` | lihat 6.2 (undangan, **bukan** membuat password) |
| Kirim pengingat wajah | **sudah ada** `POST /face-enrollments/remind` (`face-enrollments.remind`) | — | tidak dibuat ulang; F8e hanya memanggilnya |

**`EnforceCompanyTwoFactor`** (alias `enforce_2fa` di `bootstrap/app.php`): jika `auth()->user()` punya peran web (bukan `employee`), `company->require_two_factor` true, dan `! $user->hasTwoFactorEnabled()` → redirect ke `route('settings.account')` dengan flash `error` (`__('Perusahaan Anda mewajibkan autentikasi dua langkah. Aktifkan 2FA untuk melanjutkan.')`). **Kecualikan**: route `settings.account*`, `settings.profile`, `settings.password`, `logout`, semua request JSON/API. Pasang di grup `['auth','portal']` **setelah** `portal`. Super_admin dikecualikan.

**Profil perusahaan** — perluas `SettingController::updateCompany` (validasi di `UpdateCompanyProfileRequest`, tetap pakai `authorizeCompanySettings`):
```php
'legal_name'     => ['nullable','string','max:255'],
'npwp'           => ['nullable','string','max:25','regex:/^[0-9.\-]{15,25}$/'],
'default_locale' => ['required','in:'.implode(',', SetLocaleMiddleware::SUPPORTED_LOCALES)],
'logo'           => ['nullable','image','mimes:png,jpg,jpeg,webp','max:1024'], // 1 MB
'remove_logo'    => ['nullable','boolean'],
```
Simpan logo `Storage::disk('public')->putFile("company-logos/{$company->id}", $file)`; hapus file lama. URL tampil memakai route `/storage/{path}` yang ada (`routes/web.php` ≈ baris 609) — **VERIFIKASI** bahwa route itu menyajikan folder `company-logos` (baca closure-nya). Audit `company_profile_updated` (old/new nilai non-rahasia). Aturan lama (name/code/email/phone/address/time_zone) **tidak berubah**.

**Tes G61** (`AdminDashboardMetricsTest`, `CompanyProfileTest`, `CompanyTwoFactorEnforcementTest`): (a) company_admin A melihat metrik dengan angka sesuai data A saja, data tenant B (user, undangan, login gagal) **tidak** terhitung; (b) 3 login gagal 25 jam lalu tidak dihitung, 2 login gagal baru dihitung; (c) email mentah tidak ada di `login_attempts`; (d) `manager_hrd`/`employee` memanggil `settings.security.require-two-factor` → 403; (e) company_admin A mencoba menyalakan untuk perusahaan B → 403/404; (f) saat flag aktif, user web tanpa 2FA dialihkan ke `settings.account`, user dengan 2FA lolos; (g) upload logo >1 MB / bukan gambar → 422; logo lama terhapus; (h) NPWP salah format → 422.

### 6.2 G62 — pengguna: reset sandi, izin efektif, sesi, 2FA, undangan

**Policy** (`app/Policies/UserPolicy.php`, tambahkan; semuanya `return $this->manage($user, $target)` lalu syarat tambahan): `resetPassword`, `viewEffectivePermissions`, `manageSessions`, `disableTwoFactor` (**tambahan: tolak bila `$user->id === $target->id`** — pakai halaman akun sendiri), `invite(User $user)` (hanya `super_admin`/`company_admin` + `hasPermission('manage_users')`). Daftarkan di `AuthServiceProvider`/auto-discovery sesuai pola yang ada (cek bagaimana `manage` didaftarkan; **jangan** menebak).

**Route** (semua di grup `['auth','portal','role:super_admin,company_admin','permission:manage_users']` dalam `routes/web.php`, setelah route `users.*` yang ada):

| Method + URL | Nama | Controller@method | Middleware tambahan |
|---|---|---|---|
| `POST /users/{user}/password-reset` | `users.password-reset` | `UserSecurityController@sendPasswordReset` | `throttle:6,1`, `step_up` |
| `GET /users/{user}/effective-permissions` | `users.effective-permissions` | `UserSecurityController@effectivePermissions` | — |
| `GET /users/{user}/sessions` | `users.sessions` | `UserSecurityController@sessions` | — |
| `DELETE /users/{user}/sessions/{session}` | `users.sessions.destroy` | `UserSecurityController@revokeSession` | — |
| `DELETE /users/{user}/sessions` | `users.sessions.destroy-all` | `UserSecurityController@revokeAllSessions` | `step_up` |
| `POST /users/{user}/two-factor/disable` | `users.two-factor.disable` | `UserSecurityController@disableTwoFactor` | `step_up` |
| `GET /users/invitations` | `users.invitations.index` | `UserInvitationController@index` | — |
| `POST /users/invitations` | `users.invitations.store` | `UserInvitationController@store` | — |
| `POST /users/invitations/bulk` | `users.invitations.bulk` | `UserInvitationController@bulk` | — |
| `POST /users/invitations/{invitation}/resend` | `users.invitations.resend` | `UserInvitationController@resend` | `throttle:6,1` |
| `DELETE /users/invitations/{invitation}` | `users.invitations.destroy` | `UserInvitationController@destroy` | — |
Penting: daftarkan `users/invitations*` **sebelum** `Route::get('/users/{user}')` agar kata `invitations` tidak dianggap `{user}`.
Publik (guest, di grup `Route::middleware('guest')` yang ada): `GET /invitation/{token}` → `invitation.show`, `POST /invitation/{token}` → `invitation.accept` (`throttle:6,1`), controller `Auth\InvitationAcceptController`.

**Migrasi `…_100003_create_user_invitations_table.php`:**

| Kolom | Tipe | Catatan |
|---|---|---|
| `id` | bigIncrements | |
| `company_id` | `foreignId` → `companies` `cascadeOnDelete` | index |
| `email` | `string(255)` | huruf kecil; unik per `company_id` untuk undangan aktif (dicek di service, bukan unique DB) |
| `role_id` | `foreignId` → `roles` | |
| `employee_id` | `foreignId` null → `employees` `nullOnDelete` | opsional: menautkan ke karyawan |
| `token_hash` | `char(64)` unique | `hash('sha256', $plain)`; **plain token hanya ada di email** |
| `invited_by` | `foreignId` → `users` | |
| `expires_at` | `timestamp` | default `now()+7 hari` (`config('auth.invitation_expire_days', 7)` — tambahkan di `config/auth.php`) |
| `accepted_at` / `revoked_at` | `timestamp` null | |
| `created_at`/`updated_at` | timestamps | |
Index `(company_id, accepted_at, expires_at)`. Model `UserInvitation` memakai `BelongsToCompany`; relasi `role()`, `inviter()`, `employee()`; scope `pending()` = `accepted_at null`, `revoked_at null`, `expires_at > now()`.

**`UserInvitationService`** (BARU):
- `invite(User $by, string $email, int $roleId, ?int $employeeId): UserInvitation` — tolak (ValidationException) bila: email sudah dipakai `users.email` (**pesan generik** `__('Email tidak dapat diundang.')` supaya tidak membocorkan akun; **VERIFIKASI** dengan pemilik karena admin biasanya perlu tahu), role `super_admin`, atau role yang tidak diperbolehkan `UserController::store` untuk pengaktor (salin aturan whitelist dari sana, mis. `Role::PTI_EXCLUSIVE_ROLES` hanya untuk perusahaan PTI — baca `Role.php`). Batalkan (`revoked_at`) undangan pending lama dengan email sama. Kirim `UserInvitationMail` dengan tautan `route('invitation.show', $plainToken)`. Audit `user_invitation_sent` (new_values: email, role). Notifikasi: tidak ada.
- `accept(UserInvitation $i, string $name, string $password): User` — di dalam `DB::transaction`: buat `User` (`company_id`, `role_id`, `employee_id`, `status=active`, `password` di-hash oleh cast), set `accepted_at`, audit `user_invitation_accepted`. **Token sekali pakai**; token kedaluwarsa/dicabut/terpakai → halaman netral "Tautan tidak valid atau sudah kedaluwarsa" (HTTP 410), **tanpa** menyebut penyebabnya.
- `bulk(User $by, array $rows): array{sent:int, skipped:list<array{email:string,reason:string}>}` — maks **50 baris** per permintaan.
- `resend`/`revoke`.
**Request:** `StoreInvitationRequest`: `email` `required|email:rfc|max:255`, `role_id` `required|integer|exists:roles,id`, `employee_id` `nullable|integer|exists:employees,id` (setelah itu service memastikan karyawan milik `company_id` pengaktor — `exists` pada model ber-scope **tidak** menjamin tenant, cek manual). `BulkInvitationRequest`: `rows` `required|array|min:1|max:50`, `rows.*.email`, `rows.*.role_id` sama. `AcceptInvitationRequest`: `name` `required|string|max:255`, `password` `required|confirmed|` aturan sandi yang berlaku sekarang (**VERIFIKASI** `Password::defaults()`/aturan di `UserController::store`; FB-6b G74 kelak menambah kebijakan sandi platform — gunakan satu helper yang sama).

**Reset sandi** `UserAdminService::sendPasswordReset(User $target)`: memakai broker yang sama dengan `PasswordResetController::sendResetLink` (`Password::broker()->sendResetLink(['email'=>$target->email])`); **tidak** mengembalikan/menampilkan sandi sementara. Audit `user_password_reset_sent` (entity target). Respons flash generik `__('Tautan reset kata sandi dikirim ke email pengguna.')`. Pengguna nonaktif → tetap boleh (admin bisa mengaktifkan lalu reset), tidak ada perbedaan pesan.

**Izin efektif** `UserAdminService::effectivePermissions(User $target): array` → JSON/partial:
```json
{ "user_id": 12, "role": {"name":"manager_hrd","label":"Management / HRD"},
  "permissions": [ {"name":"manage_employees","label":"Kelola karyawan","module":"employees"}, ... ],
  "special": {"approver_for": ["leave","overtime"], "is_general_manager": true, "web_access": true, "mobile_access": true} }
```
`permissions` dari `role->permissions` (relasi pada `Role`). `approver_for` dari `ApprovalSetting::ruleFor($target->company_id, $type)->approver_roles`. `web_access`/`mobile_access`: dari aturan yang sama dengan G8 (FB-1) bila sudah ada; jika belum, `web_access = role != employee`, `mobile_access = role ∉ [company_admin, taiwan_account]`. Respons `sendSuccess`-style hanya bila route dipanggil lewat XHR (`$request->expectsJson()`), selain itu render partial F8e (`users/_effective-permissions.blade.php` dibuat F8e).

**Sesi** — `UserSecurityController@sessions` memanggil `DeviceSessionService::listFor($target)` (FB-1) → daftar:
```json
{ "data": [ {"id":"…","kind":"web|app","device_name":"Chrome · Windows","ip_address":"103.x.x.x","last_active_at":"2026-11-18T09:10:00+07:00","is_current":false} ] }
```
`revokeSession`: pastikan `{session}` milik `$target` (service memverifikasi); audit `user_session_revoked`. `revokeAllSessions`: audit `user_sessions_revoked_all`. Admin **boleh** mencabut sesinya sendiri hanya lewat halaman akun (policy: `manageSessions` menolak self-target di route admin? — **tidak**: izinkan, tapi jangan cabut sesi saat ini; service melewatinya).

**Nonaktifkan 2FA** `UserAdminService::disableTwoFactor(User $actor, User $target, string $reason)`: `DisableTwoFactorRequest` → `reason` `required|string|min:10|max:500`. Set `two_factor_enabled=false`, `two_factor_confirmed_at=null`, `two_factor_secret=null`, `two_factor_recovery_codes=null`; cabut semua sesi target (`DeviceSessionService::revokeAll`); audit `user_two_factor_disabled` (`new_values`: `reason`, `actor_id`); kirim notifikasi in-app ke target (`UserNotificationService`, teks `__('Autentikasi dua langkah akun Anda dinonaktifkan oleh administrator.')`). Bila `company.require_two_factor` true, target diminta mendaftar ulang saat login berikutnya (middleware G61).

**Tes G62** (`UserInvitationTest`, `UserSecurityAdminTest`): untuk **setiap** route di tabel: (a) company_admin A pada user A → sukses; (b) company_admin A pada user B (tenant lain) → 403/404 dan tidak ada perubahan data; (c) company_admin pada user `super_admin` → 403; (d) `manager_hrd`, `employee`, `taiwan_account` → 403; (e) disable 2FA tanpa alasan / alasan <10 karakter → 422; (f) disable 2FA diri sendiri → 403; (g) undangan: token valid membuat user dengan `company_id` pengundang; token dipakai ulang/kedaluwarsa/dicabut → 410 tanpa membuat user; role `super_admin` ditolak; email sudah terdaftar tidak membocorkan (pesan sama); bulk 51 baris → 422; hash token di DB ≠ token di email; (h) reset sandi: `Mail::fake()`/`Notification::fake()` mengirim tepat 1 tautan dan respons identik untuk user aktif & nonaktif; (i) audit log tercatat untuk tiap aksi sensitif.

### 6.3 G63 — pengaturan absensi wajah, notifikasi/pengingat, kantor multi-lokasi

**Migrasi `…_100004_create_office_locations_table.php`:**

| Kolom | Tipe | Catatan |
|---|---|---|
| `id` | bigIncrements | |
| `company_id` | `foreignId` → `companies` `cascadeOnDelete` | index |
| `name` | `string(120)` | contoh "Kantor Pusat", "Gudang" |
| `address` | `text` null | |
| `zone_type` | `string(10)` default `'radius'` | `radius`/`polygon` (string + validasi, bukan enum DB, agar SQLite test aman) |
| `latitude` | `decimal(10,8)` | |
| `longitude` | `decimal(11,8)` | |
| `radius_meters` | `unsignedInteger` default 100 | |
| `polygon_coordinates` | `json` null | `[[lat,lng],...]` ≥3 titik bila polygon |
| `time_zone` | `string(50)` default `'Asia/Jakarta'` | |
| `block_mock_gps` | `boolean` default false | |
| `require_face` | `boolean` default true | validasi wajah di lokasi ini |
| `is_primary` | `boolean` default false | tepat 1 per perusahaan |
| `is_active` | `boolean` default true | |
| `sort_order` | `unsignedSmallInteger` default 0 | |
| `timestamps` | | |
Index `(company_id, is_active)`. **Tanpa** kolom spasial MySQL (`center_point`/`polygon_area`): geofence lokasi dihitung di PHP (`OfficeSetting::isPointInPolygon`, `calculateHaversineDistance` — method statis sudah ada & teruji). **Backfill di `up()`:** untuk setiap baris `office_settings` yang punya `company_id` → insert 1 lokasi `is_primary=true`, `name = company_name`; baris `office_settings` tanpa `company_id` → ditautkan ke perusahaan default (`companies.code='PTI'` atau pertama; pola ada di migrasi `2026_11_12_000001`). Jangan menghapus tabel `office_settings`.
Model `OfficeLocation` memakai `BelongsToCompany`; scope `active()`; `casts`: float lat/lng, `polygon_coordinates` array, boolean flag.

**`GeofenceService`** (BARU) — pengganti `OfficeSetting::isWithinGeofence/getActive` untuk absensi:
```php
public function check(?int $companyId, float $lat, float $lng): array
// return bentuk LAMA + 2 kunci baru:
// ['is_valid'=>bool,'distance_meters'=>int,'zone_type'=>string,'radius_meters'=>int,
//  'office_latitude'=>float,'office_longitude'=>float,'location_id'=>?int,'location_name'=>?string,'require_face'=>bool]
```
Algoritma: ambil `OfficeLocation::withoutCompanyScope()->where('company_id',$companyId)->active()`; hitung tiap lokasi dengan logika radius/polygon yang **sama** dengan `OfficeSetting::isWithinGeofence` (PHP saja); jika ada yang `is_valid` → kembalikan yang terdekat (jarak ke titik pusat terkecil); jika tidak ada → kembalikan yang terdekat dengan `is_valid=false` (agar pesan jarak tetap masuk akal). Bila perusahaan **tidak punya lokasi aktif** → fallback ke `OfficeSetting::isWithinGeofence` lama (kompatibel). `block_mock_gps` dan `require_face` diambil dari lokasi terpilih.
**Perubahan di `Api/AttendanceApiController` (VERIFIKASI nomor baris saat mengedit):**
1. `getGeofenceConfig` (≈ baris 35): kunci respons lama **dipertahankan** (diisi dari lokasi `is_primary`), tambah `locations: [{id,name,zone_type,latitude,longitude,radius_meters,polygon_coordinates,block_mock_gps,is_primary}]` (hanya `is_active`). Tidak ada kunci yang dihapus — aplikasi mobile lama tetap jalan.
2. Pemanggilan `OfficeSetting::isWithinGeofence($sampleLat, $sampleLng)` (≈ baris 329) → `app(GeofenceService::class)->check($employee->company_id, …)`.
3. `require_face=false` pada lokasi terpilih → **tidak dipakai di fase ini** (`VERIFIKASI` pemilik: izinkah absen tanpa verifikasi wajah di lokasi tertentu? Menurunkan keamanan). Kolom disimpan, default `true`, UI F8e menampilkan terkunci; **jangan menegakkan**.
4. Flag `require_gps` **tidak dibuat** (semantik tidak jelas — tak mungkin tahu karyawan berada di lokasi mana tanpa GPS). **VERIFIKASI** pemilik.

**Route & controller** (`OfficeLocationController`, `Gate::authorize('manage', OfficeSetting::class)` seperti `OfficeSettingController`; grup yang sama dengan route `settings.office`):

| Method + URL | Nama | Method |
|---|---|---|
| `GET /settings/office/locations` | `settings.office.locations.index` | `index` (JSON daftar + halaman) |
| `POST /settings/office/locations` | `settings.office.locations.store` | `store` |
| `PUT /settings/office/locations/{location}` | `settings.office.locations.update` | `update` |
| `POST /settings/office/locations/{location}/make-primary` | `settings.office.locations.make-primary` | `makePrimary` |
| `DELETE /settings/office/locations/{location}` | `settings.office.locations.destroy` | `destroy` |
Route model binding `{location}` → model ber-scope tenant, sehingga lintas tenant = 404; tetap cek eksplisit `abort_unless($location->company_id === $request->user()->company_id || $user->isSuperAdmin(), 403)`.
**Aturan:** maks 20 lokasi per perusahaan (`config('attendance.max_office_locations', 20)` — tambahkan); tidak boleh menghapus lokasi utama selagi ada lokasi lain (pesan `__('Pilih lokasi utama lain sebelum menghapus lokasi ini.')`); tidak boleh menghapus lokasi aktif terakhir; setiap perubahan `AuditLog` (`office_location_created/updated/deleted/primary_changed`). Saat lokasi utama diubah/ditetapkan, `OfficeLocationService::syncPrimaryToOfficeSetting()` menyalin nilai ke baris `office_settings` perusahaan itu (supaya kode lama yang membaca `OfficeSetting` tetap benar). `OfficeSettingController@update` (form lama) menulis ke lokasi utama juga (panggil service yang sama).
**FormRequest** `StoreOfficeLocationRequest`/`UpdateOfficeLocationRequest` (aturan = aturan `OfficeSettingController::update` + tambahan):
```php
'name' => ['required','string','max:120'],
'address' => ['nullable','string','max:1000'],
'zone_type' => ['required','in:radius,polygon'],
'latitude' => ['required','numeric','between:-90,90'],
'longitude' => ['required','numeric','between:-180,180'],
'radius_meters' => ['required','integer','min:10','max:50000'],
'polygon_coordinates' => ['required_if:zone_type,polygon','nullable','array','min:3'],
'polygon_coordinates.*' => ['array','size:2'],
'time_zone' => ['required','timezone:all','max:50'],
'block_mock_gps' => ['boolean'],
'is_active' => ['boolean'],
```
JSON `index`: `{ "data":[{ "id":1,"name":"…","is_primary":true,"is_active":true,"zone_type":"radius","latitude":-3.81,"longitude":102.28,"radius_meters":100,"block_mock_gps":false,"require_face":true }], "meta":{"max":20,"count":2} }`.

**Migrasi `…_100005_create_company_attendance_settings_table.php`:**

| Kolom | Tipe | Catatan |
|---|---|---|
| `id` | bigIncrements | |
| `company_id` | `foreignId` unique → `companies` `cascadeOnDelete` | satu baris per perusahaan |
| `face_match_threshold` | `decimal(4,3)` null | null = pakai `config('services.face_service.threshold')` (0.363). Rentang yang boleh: **0.300–0.600** (**VERIFIKASI** pemilik/tim face-service; rendah = longgar) |
| `enforce_anti_spoof` | `boolean` default true | menegakkan `spoof.is_real===false` ⇒ tolak |
| `reminder_check_in_before_at` | `string(5)` null | `HH:MM`; null = config |
| `reminder_check_in_missing_at` | `string(5)` null | |
| `reminder_check_out_missing_at` | `string(5)` null | |
| `reminder_check_in_before_enabled` / `reminder_check_in_missing_enabled` / `reminder_check_out_missing_enabled` | `boolean` default true | |
| `reminder_push_enabled` | `boolean` null | null = config |
| `updated_by` | `foreignId` null → `users` `nullOnDelete` | |
| `timestamps` | | |
Model `CompanyAttendanceSetting` (`BelongsToCompany`), `CompanyAttendanceSettingService::forCompany(?int): self` (`firstOrNew` + nilai bawaan dari config; **tidak** menyimpan sampai ada perubahan).
- **Wajah:** `FaceRecognitionService::getThreshold(?int $companyId = null): float` → `face_match_threshold ?? config`. Ubah pemanggil di `AttendanceApiController` (≈ baris 461) dan `FaceApiController` (periksa bila memanggil `getThreshold`) agar meneruskan `company_id` karyawan. Anti-spoof (≈ baris 431): tegakkan hanya bila `enforce_anti_spoof` true. **Menonaktifkan anti-spoof hanya boleh `super_admin`** (validasi: `enforce_anti_spoof` false + peran bukan super_admin → 403) dan wajib `step_up` + audit `company_face_settings_updated`.
- **Pengingat:** `AttendanceReminderService` membaca waktu/aktif/push dari `CompanyAttendanceSettingService` per perusahaan sebelum `config('attendance.reminders.*')`. **VERIFIKASI:** baca isi `AttendanceReminderService.php` dan `SendAttendanceReminders.php` sebelum mengedit (file ini tidak sempat dibaca saat menyusun rencana; jangan mengubah struktur loop, hanya sumber nilai).
- Route (`CompanyAttendanceSettingController`, `Gate::authorize('manage', OfficeSetting::class)` + role `super_admin,company_admin`):

| Method + URL | Nama | Method |
|---|---|---|
| `GET /settings/face` | `settings.face.edit` | `editFace` |
| `PUT /settings/face` | `settings.face.update` | `updateFace` (`UpdateFaceSettingsRequest`; middleware `step_up` hanya bila mengubah `enforce_anti_spoof`) |
| `GET /settings/reminders` | `settings.reminders.edit` | `editReminders` |
| `PUT /settings/reminders` | `settings.reminders.update` | `updateReminders` (`UpdateReminderSettingsRequest`) |
Rules: `UpdateFaceSettingsRequest`: `face_match_threshold` `nullable|numeric|between:0.3,0.6`, `enforce_anti_spoof` `boolean`. `UpdateReminderSettingsRequest`: tiap `*_at` `nullable|date_format:H:i`, tiap `*_enabled` `boolean`, `reminder_push_enabled` `nullable|boolean`; urutan logis: `check_in_before_at` < `check_in_missing_at` (validasi `after`) — **VERIFIKASI** bila `after` tidak cocok untuk shift malam.
Setiap `PUT` mengisi `updated_by` dan `AuditLog` (`company_face_settings_updated`, `company_reminder_settings_updated`, old/new).

**Tes G63** (`OfficeLocationTest`, `CompanyFaceSettingsTest`, `CompanyReminderSettingsTest`): (a) backfill: setelah migrasi tiap perusahaan punya tepat 1 lokasi utama; (b) CRUD lokasi oleh company_admin A; tenant B **tidak** melihat/mengubah lokasi A (404/403); `manager_hrd`/`employee` → 403; (c) maks 20 lokasi → 422; hapus lokasi utama saat ada lokasi lain → 422; hapus lokasi aktif terakhir → 422; (d) `GeofenceService`: titik di dalam lokasi ke-2 perusahaan A → `is_valid=true`; titik di lokasi milik tenant B → `false` untuk karyawan A (**tes kunci isolasi**); perusahaan tanpa lokasi → fallback lama; polygon & radius; (e) `/api/v1/company/geofence` tetap memuat kunci lama + `locations`; (f) ambang 0.45 untuk perusahaan A tidak memengaruhi perusahaan B (mock `FaceRecognitionService` / uji `getThreshold`); nilai <0.3 atau >0.6 → 422; (g) company_admin mematikan `enforce_anti_spoof` → 403, super_admin → sukses + audit; (h) pengingat per perusahaan: `AttendanceReminderTest` lama tetap hijau; waktu kustom A tidak memicu pengingat B; (i) format `H:i` salah → 422.

### 6.4 Tabel rute baru (ringkasan untuk `RouteAuthorizationMatrixTest`)
Tambahkan semua nama route §6.1–6.3 ke matriks `tests/Feature/RouteAuthorizationMatrixTest.php` (ikuti struktur datanya): role yang diizinkan = `super_admin`, `company_admin` (+ permission); semua role lain = 403; guest = redirect login (kecuali `invitation.*` = publik).

### 6.5 Terjemahan (`lang/en.json` + file domain)
Kunci baru minimal (teks Indonesia sebagai kunci, tambahkan padanan `en`): `Perusahaan Anda mewajibkan autentikasi dua langkah. Aktifkan 2FA untuk melanjutkan.`, `Email tidak dapat diundang.`, `Tautan tidak valid atau sudah kedaluwarsa`, `Tautan reset kata sandi dikirim ke email pengguna.`, `Autentikasi dua langkah akun Anda dinonaktifkan oleh administrator.`, `Pilih lokasi utama lain sebelum menghapus lokasi ini.`, subjek email undangan (`Undangan akun :company`), isi email, label audit (`user_invitation_sent`, `user_invitation_accepted`, `user_password_reset_sent`, `user_session_revoked`, `user_sessions_revoked_all`, `user_two_factor_disabled`, `company_two_factor_required`, `company_profile_updated`, `office_location_*`, `company_face_settings_updated`, `company_reminder_settings_updated`) di `lang/{id,en}/audit_logs.php` (lihat `AuditLogLabelTest`), label 8 butir checklist kesehatan. Gate `php scripts/check-translations.php lang/en.json app resources/views` harus hijau.

## 7. Potongan kode

Hanya bagian yang rawan salah. Sisanya ikuti konvensi `FB-00` §3.2.

**Listener login gagal** (`app/Listeners/RecordLoginAttempt.php`):
```php
public function handleFailed(\Illuminate\Auth\Events\Failed $e): void
{
    $email = (string) ($e->credentials['email'] ?? '');
    LoginAttempt::create([
        'company_id' => $e->user?->company_id,
        'user_id' => $e->user?->id,
        'email_hash' => hash('sha256', mb_strtolower(trim($email))),
        'ip_address' => request()->ip(),
        'user_agent' => \Illuminate\Support\Str::limit((string) request()->userAgent(), 250, ''),
        'channel' => request()->is('api/*') ? 'api' : 'web',
        'successful' => false,
        'created_at' => now(),
    ]);
}
```

**Token undangan** (jangan simpan plain):
```php
$plain = \Illuminate\Support\Str::random(48);
$invitation = UserInvitation::create([
    'email' => mb_strtolower($email), 'role_id' => $roleId, 'employee_id' => $employeeId,
    'invited_by' => $by->id, 'token_hash' => hash('sha256', $plain),
    'expires_at' => now()->addDays((int) config('auth.invitation_expire_days', 7)),
]); // company_id terisi otomatis oleh BelongsToCompany
Mail::to($invitation->email)->send(new UserInvitationMail($invitation, $plain));
// cari: UserInvitation::pending()->where('token_hash', hash('sha256', $token))->first()
```

**Guard tenant pada `{user}`** (di tiap method `UserSecurityController`): `Gate::authorize('resetPassword', $user)` (dll.) — policy memanggil `manage()` yang sudah menolak super_admin & lintas perusahaan.

**Fallback geofence:** bila `$locations->isEmpty()` → `return OfficeSetting::isWithinGeofence($lat, $lng) + ['location_id'=>null,'location_name'=>null,'require_face'=>true];`

## 8. Cek lulus

Dari `web\`:
```bash
vendor/bin/pint --test
vendor/bin/phpstan analyse --memory-limit=2G --no-progress
php artisan test --compact
php scripts/check-translations.php lang/en.json app resources/views
php artisan migrate:fresh --seed && php artisan migrate:rollback --step=5   # lima migrasi baru bersih
```
Checklist:
- [ ] Setiap route baru: sukses + lintas-tenant + role dilarang (bagian tes §6).
- [ ] Tidak ada kolom password/token plaintext; `login_attempts` tanpa email mentah.
- [ ] `/api/v1/company/geofence` kompatibel mundur; `Api/*` test lama hijau.
- [ ] `RouteAuthorizationMatrixTest` mencakup route baru.
- [ ] `git diff --stat` hanya menyentuh daftar §4.

## 9. Commit

Satu commit per langkah hijau, bahasa Inggris, **tanpa** `Co-Authored-By`, **tanpa** push:
`feat(admin): company profile and security flags`, `feat(admin): login attempts and dashboard metrics`, `feat(users): invitations by email`, `feat(users): admin password reset, sessions and 2FA disable`, `feat(attendance): multi-location geofence`, `feat(attendance): per-company face and reminder settings`, `test(admin): route authorization matrix for FB-6a`.

## 10. Pitfalls

1. **Isolasi tenant adalah risiko utama.** `LoginAttempt` dan beberapa query tanpa trait **harus** difilter `company_id` manual; `exists:` rule tidak menjamin tenant — cek manual untuk `employee_id`/`role_id` (role global boleh).
2. `OfficeSetting::getActive()` mengambil baris global pertama — **jangan dipakai** di kode baru; semua pembacaan kantor lewat `OfficeLocation`/`GeofenceService`.
3. Urutan route: `users/invitations*` sebelum `users/{user}`.
4. Jangan menampilkan atau mencatat sandi/token mentah di log, audit, flash, atau respons.
5. Pesan netral: jangan membedakan "email sudah terdaftar" vs "tidak" pada undangan/reset (pemilik menolak kebocoran keberadaan akun — FB-00 §4 G17).
6. Jangan menegakkan `require_face=false` dan jangan membuat `require_gps` (VERIFIKASI).
7. Jangan mengubah `face-service\`; anti-spoof hanya soal penegakan hasil di web.
8. `EnforceCompanyTwoFactor` salah pasang bisa mengunci semua admin: **wajib** mengecualikan `settings.account*`, `logout`, JSON/API, dan `super_admin`; tes (f) harus lulus sebelum commit.
9. SQLite test: jangan memakai tipe/ fungsi spasial MySQL pada tabel baru; `enum` DB dihindari.
10. Jangan mengubah `DeviceSessionService`/`step_up` (milik FB-1) — jika namanya berbeda dari asumsi di §2, **ikuti FB-1**, jangan menciptakan duplikat.
11. Bila `DashboardController` sudah dipecah per role oleh F8a, sisipkan `$adminMetrics` di cabang company_admin yang ada, jangan membuat cabang kedua.

### Daftar VERIFIKASI (berhenti dan tanya bila perlu)
1. Nama method/alias final `DeviceSessionService` & `step_up` (FB-1).
2. `OfficeSetting::getActive()` global-first = bug (konfirmasi pemilik).
3. Sumber penanda "jadwal sudah diatur" untuk checklist.
4. Route `/storage/{path}` menyajikan `company-logos/`.
5. Pesan undangan untuk email yang sudah terdaftar (generik vs informatif).
6. Rentang ambang wajah 0.300–0.600; izin mematikan anti-spoof (default: hanya super_admin).
7. `require_face=false` / `require_gps` semantik.
8. Isi `AttendanceReminderService` sebelum diedit; validasi urutan waktu pengingat.
9. Kebijakan sandi tunggal untuk undangan (menunggu G74 FB-6b).
10. Super_admin menyalakan "Wajibkan 2FA" untuk tenant lain: perlu atau tidak.
