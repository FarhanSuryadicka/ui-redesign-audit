# FB-1 · Backend: auth, akun, tenant, locale, sesi perangkat

> Fase backend (repo `web\` saja). Gap: **G6 G7 G8 G13 G16 G17 G18 G19 G20 G83 G84 G86** (semua BANGUN; sub-item G17 "pesan akun nonaktif" TOLAK).
> Baca dulu: `00-aturan-dan-cara-kerja.md`, `FB-00-triase-gap.md` (**§3 konvensi, §4 sub-item yang tidak dibangun**). Keputusan triase **tidak boleh diubah** di sini.
> Posisi urutan: setelah F1, sebelum F2. Fase ini membuat **layanan bersama** yang dipakai FB lain: `StepUpConfirmationService` + middleware `step_up` (dipakai FB-2b G24/G26, FB-6b G70) dan `DeviceSessionService` (dipakai FB-6a G62, FB-6b G70).

---

## 1. Tujuan

1. G7 — triase bug lama dari `audit-web.html` / `audit-mobile.html`, perbaiki yang milik fase ini, serahkan sisanya ke FB pemilik (tabel §6 G7).
2. G6 — API profil mengirim info tenant (chip nama perusahaan).
3. G8 — login mobile menolak peran web-saja (`company_admin`, `taiwan_account`) dengan kode stabil `web_only_role`; token lama peran itu juga ditolak.
4. G13 — preferensi notifikasi persetujuan (langsung/ringkasan, pengingat 07.00, sembunyikan isi) + perilaku push yang menaatinya.
5. G16 — TOLAK (pemilik 18 Nov: hanya ID & EN, tidak ada 中文); tersisa: bahasa `id`/`en` disimpan per akun.
6. G17 — lupa sandi netral, layar tautan reset kedaluwarsa, sisa percobaan masuk dari server, **login tidak membocorkan akun nonaktif**.
7. G18 — foto profil, sesi perangkat + keluarkan, bahasa per pengguna, preferensi notifikasi di halaman akun web.
8. G19, G20 — konfigurasi platform (URL toko, versi, kontak dukungan) dan ID insiden pada halaman error.
9. G83, G84, G86 — halaman `/app`, ubah data kontak pribadi dari web, sesi aktif + perangkat absen, 403 karyawan di shell minimal.
10. Layanan bersama: `StepUpConfirmationService`, `EnsureRecentConfirmation` (alias `step_up`), `DeviceSessionService`.

## 2. Prasyarat

- F0 dan F1 selesai (branch `redesign/ui-v2` di `web\` sudah ada, gate hijau). Bila `web/config/product.php` belum ada (dibuat F1), **jangan membuatnya** di sini — fase ini memakai `config/platform.php` (BARU) dan `config('app.name')`.
- `git -C "C:/PROJECT/External/System HR/web" status` bersih.
- Migrasi memakai prefiks **`2026_11_19_1xxxxx_`** (urut sesuai langkah). Migrasi terakhir di repo sebelum fase ini: `2026_11_16_181024_map_legacy_management_roles_to_manager_hrd.php`.
- Fakta kode yang sudah diperiksa (jangan diasumsikan ulang):
  - `users.locale` **sudah ada** (migrasi `2026_11_06_110000_add_locale_to_users_table.php`, `string(5)` nullable) dan sudah diisi `ApiLocaleMiddleware` dari header `Accept-Language`.
  - `users.notification_preferences` (json) **sudah ada** (`2026_11_05_103018_…`), dipakai `AttendanceReminderService` (kunci `check_in_before`, `check_in_missing`, `check_out_missing`) dan `User::wantsNotificationChannel('portal'|'push')`.
  - Tabel `sessions` ada (migrasi `2026_09_28_061900_create_users_table.php`) dan `config/session.php` → `'driver' => env('SESSION_DRIVER', 'database')`. **VERIFIKASI** nilai `SESSION_DRIVER` di `.env`/`.env.example`; bila bukan `database`, `DeviceSessionService` hanya menampilkan sesi aplikasi (token) dan `supports_web_sessions=false`.
  - `personal_access_tokens` (Sanctum): kolom `tokenable_*`, `name`, `token`, `abilities`, `last_used_at`, `expires_at`.
  - `config/app.php` → `'fallback_locale' => env('APP_FALLBACK_LOCALE', 'en')` → kunci yang belum diterjemahkan jatuh ke `en` (lalu ke teks Indonesia sebagai kunci).
  - `bootstrap/app.php` mendaftarkan alias middleware di `$middleware->alias([...])`: `role`, `permission`, `idempotent`, `portal`, `can_manage_employees`. Alias `step_up` ditambah di sini.
  - `routes/web.php`: grup `Route::middleware(['auth','portal'])`; di dalamnya `Route::withoutMiddleware('portal')->group(...)` memuat `/settings/account*` (boleh dibuka `employee`). Route baru akun harus masuk **grup `withoutMiddleware('portal')` itu**.

## 3. File wajib dibaca

| Path | Alasan |
|---|---|
| `web/app/Http/Controllers/Api/AuthController.php` | login mobile, status akun, token, device binding (G8, G17, G84) |
| `web/app/Http/Controllers/Auth/LoginController.php` | login web, throttle, 2FA (G17) |
| `web/app/Http/Controllers/Auth/PasswordResetController.php` | lupa/reset sandi web (G17) |
| `web/app/Http/Controllers/SettingController.php` (`account`, `updateProfile`, `updatePassword`, `updateTwoFactor`, `showTwoFactorSetup`, `browserLabel`) | halaman akun (G18) |
| `web/app/Http/Controllers/Api/EmployeeController.php` (`profile`, `formatEmployeeDto`, `update`, penyimpanan foto) | G6, G83 |
| `web/app/Http/Controllers/Api/NotificationApiController.php`, `web/app/Services/AttendanceReminderService.php`, `web/app/Services/ApprovalPushService.php`, `web/app/Services/UserNotificationService.php` | G13 |
| `web/app/Http/Controllers/Api/FaceApiController.php` (`status`) | G7 (404 super_admin) |
| `web/app/Http/Controllers/LocaleController.php`, `web/app/Http/Middleware/SetLocaleMiddleware.php`, `ApiLocaleMiddleware.php`, `web/app/Support/UserLocale.php` | G16 |
| `web/app/Http/Middleware/EnsurePortalAccess.php`, `web/resources/views/errors/*.blade.php`, `web/lang/id/portal.php` | G20, G86 |
| `web/bootstrap/app.php`, `web/routes/web.php`, `web/routes/api.php`, `web/routes/console.php` | alias, route, jadwal |
| `web/app/Models/User.php`, `web/app/Models/Employee.php` (kolom `photo_path`, `photo_version`, `phone`, `address`) | model |
| `web/tests/Feature/PortalAccessTest.php`, `I18nLocalizationTest.php`, `TranslationParityTest.php`, `PasswordResetTest.php`, `LoginThrottleTest.php`, `AccountSettingsTest.php`, `Api/MobileForgotPasswordApiTest.php`, `Api/MobileApiTest.php`, `Api/ApprovalApiTest.php`, `Api/TwoFactorApiLoginTest.php`, `MobileSingleDeviceBindingTest.php`, `TenantIsolationTest.php` | test lama yang terdampak + pola |
| `final/plan/F7-web-fondasi-umum.md` (§6 W-UM-01…08, tabel G16–G20), `F8h-web-karyawan.md`, `F6-mobile-approver.md` (A-11, A-12), `F5-mobile-profil.md` | kebutuhan UI yang akan memakai |
| `final/PLAN-IMPLEMENTASI.md`, `../audit-web.html`, `../audit-mobile.html` | G7 |

## 4. File boleh diubah / dibuat

**Diubah (semua di `web/`):**
`app/Http/Controllers/Api/AuthController.php`, `Api/EmployeeController.php` (hanya `profile`), `Api/FaceApiController.php` (hanya `status`), `Api/NotificationApiController.php` (tambah 2 method), `Auth/LoginController.php`, `Auth/PasswordResetController.php`, `LocaleController.php`, `SettingController.php` (hanya `account` untuk data tambahan), `app/Http/Middleware/SetLocaleMiddleware.php`, `ApiLocaleMiddleware.php` (tidak perlu ubah kode — periksa saja), `EnsurePortalAccess.php`, `app/Services/ApprovalPushService.php`, `app/Models/User.php` (accessor kecil), `bootstrap/app.php`, `routes/web.php`, `routes/api.php`, `routes/console.php`, `resources/views/errors/{403,404,419,500,503,portal-mobile-only}.blade.php`, `resources/views/auth/reset-password.blade.php`, `forgot-password.blade.php`, `login.blade.php` (hanya menampilkan variabel server; layout dikerjakan F7), `lang/en.json`, `lang/id/{auth,passwords,portal,common,audit_logs}.php`, `lang/en/{auth,passwords,portal,common,audit_logs}.php`, tes lama: `tests/Feature/PortalAccessTest.php`, `Api/ApprovalApiTest.php` (bila memakai `company_admin`/`taiwan_account` via token), `Api/MobileApiTest.php`, `LoginThrottleTest.php`, `PasswordResetTest.php`, `I18nLocalizationTest.php`, `TranslationParityTest.php`.

**Dibuat (BARU):**
| Path | Isi |
|---|---|
| `web/config/platform.php` | URL toko, versi web, kontak dukungan (G19/G20) |
| `web/app/Services/StepUpConfirmationService.php` | konfirmasi ulang kata sandi |
| `web/app/Http/Middleware/EnsureRecentConfirmation.php` | alias `step_up` |
| `web/app/Services/DeviceSessionService.php` | daftar/cabut sesi web + token |
| `web/app/Services/ProfilePhotoService.php` | simpan/hapus foto profil web |
| `web/app/Services/ApprovalNotificationPreferenceService.php` | preferensi G13 |
| `web/app/Services/LoginAttemptService.php` | sisa percobaan masuk |
| `web/app/Support/IncidentReference.php` | ID insiden (G20) |
| `web/app/Support/UserAgentLabel.php` | label browser/perangkat (salinan logika `SettingController::browserLabel`; jangan hapus yang lama) |
| `web/app/Http/Middleware/EnsureMobileAccountAllowed.php` | alias `mobile_allowed` (G8) |
| `web/app/Http/Controllers/AccountSecurityController.php` | foto, sesi, bahasa web (G18/G84) |
| `web/app/Http/Controllers/StepUpController.php` | layar + aksi konfirmasi ulang |
| `web/app/Http/Controllers/MobileAppPageController.php` | `/app` + ubah kontak pribadi (G83) |
| `web/app/Console/Commands/SendApprovalDigest.php` | `approvals:send-digest` (G13) |
| `web/app/Http/Requests/Account/UpdateProfilePhotoRequest.php`, `UpdatePersonalContactRequest.php`, `UpdateLocaleRequest.php`, `ConfirmAccessRequest.php`, `RevokeSessionRequest.php` | validasi |
| `web/resources/views/auth/confirm-access.blade.php`, `auth/reset-expired.blade.php`, `app/mobile.blade.php` | view minimal (gaya final oleh F7/F8h) |
| Migrasi: `2026_11_19_100000_add_device_meta_to_personal_access_tokens_table.php`, `2026_11_19_100100_add_avatar_to_users_and_personal_email_to_employees.php` | lihat §6 |
| Tes: `tests/Feature/StepUpConfirmationTest.php`, `DeviceSessionServiceTest.php`, `AccountSecurityTest.php`, `MobileAppPageTest.php`, `Api/WebOnlyRoleLoginTest.php`, `Api/ApprovalNotificationPreferenceTest.php`, `Api/ProfileTenantInfoTest.php`, `LocalePersistenceTest.php`, `ErrorIncidentReferenceTest.php`, `PasswordResetNeutralTest.php` | |

**JANGAN diubah:** `face-service\`, `mobile\`, file `final/*.html`, `web/resources/views/layouts/app.blade.php` (shell dikerjakan F7/F8h; fase ini hanya menyediakan data), `web/config/product.php` (milik F1).

## 5. Langkah bernomor

Satu commit per langkah (gate hijau, lihat §8). Setelah **setiap** langkah jalankan test file yang disebut.

1. **G7 triase** (§6 G7): baca dua file audit, isi tabel serah-terima, kerjakan hanya butir bertanda "FB-1". Perbaikan kecil: `FaceApiController::status` untuk akun tanpa karyawan (langkah 1a).
2. **Config platform** (G19/G20): buat `config/platform.php` (§7.1). Tambah variabel contoh ke `.env.example` (`PLAY_STORE_URL=`, `SUPPORT_EMAIL=`, `SUPPORT_PHONE=`, `SUPPORT_HOURS=`, `APP_WEB_VERSION=`).
3. **Step-up** (layanan bersama): buat `StepUpConfirmationService`, `EnsureRecentConfirmation`, `StepUpController`, view `auth/confirm-access`, route `step-up.*`, alias `step_up` di `bootstrap/app.php`. Tes `StepUpConfirmationTest`.
4. **Device session** (layanan bersama + G84): migrasi `…100000`, ubah `AuthController::login` (simpan meta token), buat `DeviceSessionService`, `UserAgentLabel`. Tes `DeviceSessionServiceTest`.
5. **G8**: `EnsureMobileAccountAllowed` + cek di `AuthController::login`. Tes `WebOnlyRoleLoginTest`. Perbarui tes lama yang memakai peran web-saja di API.
6. **G17**: ubah `AuthController::login` (akun nonaktif → pesan generik), `LoginController::login` (sisa percobaan), `PasswordResetController` (netral + layar kedaluwarsa), `LoginAttemptService`. Tes `PasswordResetNeutralTest`, perbarui `PasswordResetTest`, `LoginThrottleTest`, `MobileApiTest`.
7. **G16** (TOLAK 中文): hanya simpan bahasa `id`/`en` per akun (middleware, controller). Tes `LocalePersistenceTest`.
8. **G18**: `AccountSecurityController`, `ProfilePhotoService`, `UpdateLocaleRequest`, route akun, migrasi `…100100`. Tes `AccountSecurityTest`.
9. **G83**: `MobileAppPageController`, route `/app`, `UpdatePersonalContactRequest`. Tes `MobileAppPageTest`.
10. **G6**: `company` pada `GET /employee`. Tes `ProfileTenantInfoTest`.
11. **G13**: `ApprovalNotificationPreferenceService`, 2 endpoint, `ApprovalPushService` menaati preferensi, command `approvals:send-digest` + jadwal. Tes `ApprovalNotificationPreferenceTest`.
12. **G20**: `IncidentReference`, `bootstrap/app.php` context, view error. Tes `ErrorIncidentReferenceTest`.
13. **G86**: `EnsurePortalAccess` + view `errors/portal-mobile-only` + `errors/403` untuk karyawan; perbarui `PortalAccessTest`.
14. Jalankan gate penuh, tulis laporan 00 §9, **berhenti**.

---

## 6. Spesifikasi per gap

Format tiap gap: **Status kode** · migrasi · model · service · controller · route · validasi · policy · JSON · lang · tes · pemakai UI.

### 6.0 Layanan bersama (dipakai FB lain — nama dan tanda tangan **tetap**)

#### A. `App\Services\StepUpConfirmationService`
- **Status kode:** BARU. Belum ada konfirmasi ulang kata sandi untuk aksi sensitif (hanya `current_password` per form di `SettingController`).
- Kunci sesi: `step_up.confirmed_at` (int epoch). TTL: **300 detik** (konstanta `TTL_SECONDS = 300`).
- Method publik (tanda tangan wajib persis):
  ```php
  public const SESSION_KEY = 'step_up.confirmed_at';
  public const TTL_SECONDS = 300;
  public function confirm(Request $request, User $user, string $password, ?string $twoFactorCode = null): bool;
  public function isFresh(Request $request): bool;
  public function forget(Request $request): void;
  public function secondsRemaining(Request $request): int;
  ```
- `confirm`: batasi 5 percobaan/menit per `user->id` lewat `RateLimiter` (kunci `step-up:{id}`); `Hash::check`; bila `$user->hasTwoFactorEnabled()` kode 2FA **wajib** dan diverifikasi `TwoFactorService::verifyCode((string) $user->two_factor_secret, $code)` (kode pemulihan **tidak** diterima di sini). Sukses → `session()->put(SESSION_KEY, now()->timestamp)`, audit `step_up_confirmed`. Gagal → audit `step_up_failed`, return `false`.
- Middleware `App\Http\Middleware\EnsureRecentConfirmation` (alias **`step_up`**): bila `! isFresh` → web: simpan `session(['step_up.intended' => $request->fullUrl()])` hanya untuk `GET`, `redirect()->route('step-up.show')`; JSON/`expectsJson()`: `423` `{"success":false,"message":"Konfirmasi ulang diperlukan.","code":"step_up_required","data":null}`. Pemakaian: `->middleware('step_up')` pada route aksi sensitif (FB lain).
- **Route (web.php, grup `auth` + `withoutMiddleware('portal')`):**
  - `GET /confirm-access` → `StepUpController@show`, name `step-up.show`.
  - `POST /confirm-access` → `StepUpController@confirm`, name `step-up.confirm`, `->middleware('throttle:6,1')`. Web sukses: `redirect()->to(session()->pull('step_up.intended', route('dashboard')))`. JSON sukses: `{"success":true,"message":"OK","data":{"expires_in":300}}`. Gagal: validasi `422` `errors.password`.
- FormRequest `ConfirmAccessRequest`: `password` `required|string`; `code` `nullable|string|max:16`.
- Policy: tidak ada (semua pengguna login).
- Lang (`lang/en.json`, kunci = teks Indonesia): `Konfirmasi ulang diperlukan.`, `Masukkan kata sandi Anda untuk melanjutkan.`, `Kata sandi tidak cocok.`, `Kode 2FA wajib diisi.`, `Terlalu banyak percobaan. Coba lagi nanti.`. Label audit: `step_up_confirmed` ("Konfirmasi ulang berhasil"), `step_up_failed` ("Konfirmasi ulang gagal") di `lang/{id,en}/audit_logs.php` (lihat format `AuditLogLabelTest`).
- Tes (`StepUpConfirmationTest`): (1) route dengan `step_up` tanpa konfirmasi → redirect `step-up.show` / JSON 423 `step_up_required`; (2) sandi benar → akses terbuka; (3) lewat 301 detik (`Carbon::setTestNow`) → diminta lagi; (4) sandi salah → 422 + audit `step_up_failed`; (5) user 2FA tanpa kode → ditolak; (6) 6 percobaan salah → `429`; (7) sesi user A tidak berlaku untuk user B (login ulang → `forget`). **Lintas-tenant/role:** tidak relevan (layanan per-sesi) — tulis 1 tes bahwa konfirmasi tidak bocor antar sesi.
- Pemakai: FB-2b (G24, G26), FB-6b (G70); UI F8a/F8e/F8f (modal "Konfirmasi kata sandi" memanggil `POST /confirm-access` JSON).

#### B. `App\Services\DeviceSessionService` (dipakai G18, G62, G70, G84)
- **Status kode:** BARU. Ada `SettingController::account` yang hanya menghitung `$user->tokens()->count()`.
- Tanda tangan wajib:
  ```php
  /** @return list<array{ref:string,kind:'web'|'app',label:string,device_name:?string,ip:?string,last_active_at:?\Carbon\CarbonInterface,is_current:bool,is_attendance_device:bool}> */
  public function listFor(User $user, ?string $currentWebSessionId = null, ?int $currentTokenId = null): array;
  public function supportsWebSessions(): bool;                       // config('session.driver') === 'database'
  public function canManage(User $actor, User $owner): bool;         // lihat aturan di bawah
  public function revoke(User $actor, User $owner, string $ref, bool $confirmAttendanceDevice = false): string; // 'revoked'|'attendance_confirm_required'|'not_found'
  public function revokeAllExcept(User $actor, User $owner, ?string $keepWebSessionId, ?int $keepTokenId): int;
  ```
- `ref`: `web:<sessions.id>` atau `app:<personal_access_tokens.id>`.
- `canManage`: `true` bila `$actor->id === $owner->id`; atau `$actor` `super_admin` (semua); atau `$actor` `company_admin` **dan** `$owner->company_id === $actor->company_id` **dan** `$owner` bukan `super_admin`. Selain itu `false` (⇒ controller mengembalikan 403, bukan 404, supaya konsisten dengan `UserPolicy`; **VERIFIKASI** pola respons `UserPolicy`).
- Sesi web: `DB::table(config('session.table','sessions'))->where('user_id',$owner->id)`; `ip_address`, `user_agent`, `last_activity` (epoch). Hapus dengan `->where('id',$sessionId)->delete()`. Hanya bila `supportsWebSessions()`; bila tidak → daftar tanpa `kind=web`.
- Sesi aplikasi: `$owner->tokens()` (Sanctum). Label: `device_name` kolom baru, atau `__('Aplikasi seluler')` bila kosong. `is_attendance_device = $token->device_id !== null && $token->device_id === $owner->device_id`.
- Mencabut token `is_attendance_device` **tidak** melepas ikatan perangkat (`users.device_id`/`employees.device_id` tetap; pelepasan hanya via `EmployeeController@resetDevice` oleh HRD). Tanpa `$confirmAttendanceDevice=true` → return `'attendance_confirm_required'` (controller: `409` code `attendance_device_confirm_required`).
- Setiap `revoke`/`revokeAllExcept` yang sukses → `AuditLog` aksi `session_revoked` / `sessions_revoked_others` (`entity_type=User::class`, `entity_id=$owner->id`, `new_values=['ref'=>…,'by'=>$actor->id]`).
- Migrasi `2026_11_19_100000_add_device_meta_to_personal_access_tokens_table.php`:
  ```php
  Schema::table('personal_access_tokens', function (Blueprint $table) {
      $table->string('device_id', 255)->nullable()->after('name');
      $table->string('device_name', 255)->nullable()->after('device_id');
      $table->string('ip_address', 45)->nullable()->after('device_name');
      $table->string('user_agent', 500)->nullable()->after('ip_address');
  });
  ```
  (bungkus `Schema::hasTable/hasColumn`; `down()` `dropColumn` keempatnya). Tabel ini **tidak punya `company_id`** — tenant ditentukan lewat `tokenable` (user); jangan menambah kolom tenant.
- `AuthController::login`: ganti `$token = $user->createToken('pti-mobile-session')->plainTextToken;` dengan potongan §7.3 (isi meta setelah token dibuat).
- Tes (`DeviceSessionServiceTest`): daftar memuat token + sesi web; `revoke` token sendiri OK; token lain user → `canManage` false; company_admin perusahaan A mencabut sesi user perusahaan B → `false` (**lintas-tenant**); super_admin boleh; token perangkat absen tanpa konfirmasi → `attendance_confirm_required`, dengan konfirmasi → `revoked` dan `users.device_id` tidak berubah; driver non-database → hanya `app`.
- Pemakai: F8h (W-KRY-02), F7 (W-UM-07 tab sesi), F8e (W-ADM-04), F8f (W-SA-07).

### G6 · Info tenant di profil (chip setelah login)
- **Status kode:** belum ada. `GET /api/v1/employee` (`Api\EmployeeController@profile`, `formatEmployeeDto`) tidak memuat perusahaan. Web: `User::company()` ada.
- Migrasi: tidak ada. Model: tambah ke `app/Models/User.php`:
  ```php
  /** @return array{id:int,name:string,code:?string}|null */
  public function tenantSummary(): ?array
  {
      $company = $this->company;
      return $company ? ['id' => $company->id, 'name' => $company->name, 'code' => $company->code] : null;
  }
  ```
- Controller: di `Api\EmployeeController@profile` **saja** (jangan di `formatEmployeeDto` karena dipakai juga untuk daftar tim — **VERIFIKASI** dengan `grep -n formatEmployeeDto -r app`), tambahkan kunci `company` ke array `data` untuk kedua cabang (karyawan dan `super_admin` / `SYS-ADMIN`).
- Route: tidak baru. JSON `data.company`: `{"id":3,"name":"PT Contoh","code":"CTH"}` atau `null`.
- Validasi/policy: tidak ada. Hanya perusahaan milik pengguna yang login; **tidak boleh** menampilkan `max_employees`, `subscription_*`, email/telepon perusahaan.
- Web: view memakai `auth()->user()->tenantSummary()` (F7 sidebar).
- Lang: tidak ada.
- Tes (`Api/ProfileTenantInfoTest`): (a) karyawan perusahaan A → `data.company.name` = A; (b) karyawan perusahaan B → B (bukan A; **lintas-tenant**); (c) super_admin tanpa company → `company` `null` tanpa error; (d) JSON tidak memuat kunci `subscription_plan`/`max_employees`; (e) tanpa token → 401.
- Pemakai: F3 (header setelah login), F5 (P-01 profil), F7 (sidebar web).

### G7 · Triase bug lama (audit)
- **Status:** tugas analisis + perbaikan kecil. Hasil triase (dari `audit-web.html` bagian "Bug yang teramati" dan `audit-mobile.html` bagian "Bug", dibaca 18 Nov; **VERIFIKASI** tiap butir dengan reproduksi sebelum mengubah kode):

| # | Bug (sumber) | Lapisan | Pemilik perbaikan |
|---|---|---|---|
| W1 | Matriks rekap: kolom nama kosong, sel bergeser | backend+UI | FB-2a (G33) + F8b |
| W2 | Lembur menit tampil sebagai jam, estimasi upah membengkak | backend | FB-3b (G10/G11) |
| W3 | Rekap menghitung hari belum terjadi sebagai Alpa | backend | FB-2a (G33) |
| W4 | Setup 2FA "Pemasangan kedaluwarsa" | backend/sesi | **FB-1** (butir 1b) |
| W5, W6, W12 | Kunci terjemahan `users.status`; tombol meluber; sidebar tertimpa | UI | F7/F8e/F8f |
| W7 | Payroll periode "Siap diproses 0" tapi tombol aktif | backend+UI | FB-4a (G41) |
| W8 | `/schedules` 404 (fitur mati, memang disengaja); CEO form cuti vs daftar 403; Taiwan JS error `value`; rd_leader 404 | campur | FB-3a (CEO cuti), F8g (JS), selebihnya perilaku sengaja |
| W9 | Pengumuman "Dibaca" > target | backend | FB-5 (G52) |
| W10 | Versi consent tercetak "vv1" | UI (blade `face-enrollments/index.blade.php:188`) | F8a |
| W11 | Dokumen "Belum dibagikan" + "Tersinkron" | backend/UI | FB-5 (G53) |
| W13 | Durasi cuti 3 hari kalender tertulis 1 hari; ada 0 hari | backend | FB-3b (G37) |
| M1 | Kunci React ganda `ApprovalsScreen` | UI mobile | F6 |
| M2 | Beranda super_admin "Struktur data tidak valid" + `/face/status` 404 | backend | **FB-1** (butir 1a, 1c) |
| M3 | CEO tautan "Tim hari ini" → 403 | backend+UI | FB-3a (G5) + F6 |
| M4 | R&D Leader tanpa kartu persetujuan | backend+UI | FB-3a (G5) + F6 |
| M5–M7 | "annual"/"Total Rp 0"/"240.00 jam" di detail approval | backend | FB-3b (G9/G10) |
| M8 | Field error server menempel di pesan ("device: bound", "email: …") | backend+UI | **FB-1** (butir 1d) + F3 |
| M9 | "on_time" tampil di layar sukses absen | backend DTO | FB-2a (tambah label status) + F3 |
| M10–M15 | Label sakit/izin, layar kunci, harga satuan, navigator RESET | UI | F4/F5/F6 |

  **Butir yang dikerjakan di FB-1:**
  - **1a (M2)** `Api\FaceApiController@status`: bila `$user->resolveEmployee()` null (mis. `super_admin`) → jangan 404; kembalikan `200` `{"success":true,"message":"OK","data":{"applicable":false,"status":"not_applicable"}}`. Tes: super_admin → 200 + `applicable=false`; karyawan biasa tidak berubah (jalankan `FaceAttendanceApiTest`).
  - **1b (W4)** Reproduksi: login `manager_hrd` → `PUT /settings/account/two-factor` (`updateTwoFactor`) → ikuti redirect ke `GET /settings/account/two-factor/setup`. Kunci sesi `two_factor:pending_secret` ditulis `beginTwoFactorSetup`. Bila di tes **tidak** gagal → catat "artefak capture (sesi database + beberapa tab)", jangan ubah kode, lapor. Bila gagal → periksa apakah `SetLocaleMiddleware`/`regenerate` menghapus sesi; perbaiki paling sempit. **VERIFIKASI** — jangan menebak.
  - **1c (M2)** Bentuk `GET /dashboard` untuk `super_admin` (cabang `if ($user->role?->name === 'super_admin')` di `Api\DashboardController`, ±baris 46) harus memuat **semua kunci `employee`** yang dibaca mobile (`mobile/src/services/…`, baca read-only): bandingkan dengan `formatEmployeeDto` dan lengkapi. **VERIFIKASI** daftar kunci wajib dari `mobile/src/types` tanpa mengubah mobile.
  - **1d (M8)** `AuthController::login`: kode stabil + `errors` tidak ditempel. 401 kredensial salah → tambahkan argumen `$errorCode='invalid_credentials'`; 403 device → sudah `device_mismatch`; **hapus** `errors: ['device'=>['bound']]` jadi `null`? **Jangan** — klien lama membaca; kompromi: tetap kirim `errors` tetapi dengan nilai teks yang layak tampil (`['device' => [__('Perangkat tidak sesuai.')]]`). Catat di laporan.
- **Serah-terima:** tulis tabel di atas ke bagian "Catatan G7" laporan agar pemilik FB-2a/3a/3b/4a/5 melihatnya. **Jangan** memperbaiki butir milik FB lain di sini.
- Tes: `Api/FaceStatusNotApplicableTest` (BARU, gabung ke `Api/ProfileTenantInfoTest` boleh).

### G8 · Kode `web_only_role` di login mobile
- **Status kode:** belum ada. `AuthController::login` hanya cek `status`, ikatan karyawan, perangkat, 2FA; `company_admin` dan `taiwan_account` lolos bila punya data karyawan (F6 baris 328 mencatat ini).
- Migrasi: tidak ada. Konstanta di `AuthController`: `private const WEB_ONLY_ROLES = ['company_admin', 'taiwan_account'];`.
- Logika (setelah cek kredensial + status aktif, **sebelum** device binding dan 2FA): lihat §7.2. Respons:
  ```json
  HTTP 403
  {"success":false,"message":"Akun ini hanya dapat dipakai di web.","code":"web_only_role","errors":{"account_role":"company_admin"}}
  ```
  `errors.account_role` ∈ {`company_admin`,`taiwan_account`} supaya A-12 menampilkan teks per peran. Tidak membuat token.
- Middleware `EnsureMobileAccountAllowed` (alias `mobile_allowed` di `bootstrap/app.php`): untuk token yang sudah terbit — bila `$request->user()->role?->name` ∈ WEB_ONLY_ROLES → `403` JSON yang sama (`code: web_only_role`). Pasang pada grup `auth:sanctum` di `routes/api.php` **kecuali** `POST /auth/logout`: ubah menjadi `Route::post('/auth/logout', …)` ditaruh **sebelum** grup tambahan `->middleware('mobile_allowed')` (struktur: grup `auth:sanctum` tetap; di dalamnya `Route::post('/auth/logout')` lalu `Route::middleware('mobile_allowed')->group(function () { …semua route lain… })`). Jangan mengubah path/nama route.
- Policy/permission: tidak ada.
- Lang `lang/en.json`: `Akun ini hanya dapat dipakai di web.`
- Tes (`Api/WebOnlyRoleLoginTest`): login `company_admin` (dengan employee) → 403 `web_only_role` + `errors.account_role`; `taiwan_account` sama; `manager_hrd`, `ceo`, `rd_leader`, `employee`, `super_admin` tetap 200 token; token lama `company_admin` (`Sanctum::actingAs`) ke `GET /api/v1/employee` → 403 `web_only_role`; `POST /auth/logout` tetap 200; password salah untuk akun web-saja → tetap 401 generik (tidak membocorkan peran). **Lintas-tenant:** `company_admin` perusahaan B juga ditolak.
- **Dampak ke tes lama (perbarui ekspektasi, sebut di laporan, jangan hapus tes):** cari `grep -n "company_admin\|taiwan_account" tests/Feature/Api/*.php tests/Feature/MobileSingleDeviceBindingTest.php`. Tes yang memakai peran itu lewat token API harus memakai peran lain **atau** menguji 403. **VERIFIKASI** `Api/ApprovalApiTest.php` & `ApprovalPushDeepLinkTest.php` (F6 mencatat push approver memetakan `company_admin`/`taiwan_account` — keputusan pemilik: keduanya web-saja, jadi tes itu diubah).
- Pemakai: F3 (login), F6 (A-12 `WebOnlyAccessScreen`; klien F6 sudah punya penjaga sisi klien — F6 menggantinya dengan membaca `code`).

### G13 · Preferensi notifikasi persetujuan
- **Status kode:** sebagian. Ada `GET/POST /api/v1/notifications/preferences` (hanya 3 pengingat absen; **menolak** kunci lain, jadi jangan dipakai). `User::wantsNotificationChannel('portal'|'push')` ada. Ringkasan harian/sembunyikan isi **belum ada**.
- Penyimpanan: kolom `users.notification_preferences` (json) yang ada, kunci baru: `approval_delivery` (`instant`|`digest`, bawaan `instant`), `approval_daily_reminder` (bool, bawaan `false`), `approval_hide_content` (bool, bawaan `false`). **Tanpa migrasi.**
- Service `ApprovalNotificationPreferenceService`: `forUser(User): array`, `update(User, array): array`, `isApprover(User): bool` (true bila `ApprovalAuthorizationService::canApproveLeave|canApproveOvertime|canApproveReimbursements` — pakai `canApprove*` yang ada), `shouldPushInstantly(User): bool` (= `delivery==='instant'`), `hideContent(User): bool`.
- Route (`routes/api.php`, dalam grup `auth:sanctum` + `mobile_allowed`):
  - `GET /notifications/approval-preferences` → `NotificationApiController@approvalPreferences`.
  - `POST /notifications/approval-preferences` → `NotificationApiController@updateApprovalPreferences` (`->middleware('idempotent')`).
- Validasi: `approval_delivery` `sometimes|in:instant,digest`; `approval_daily_reminder` `sometimes|boolean`; `approval_hide_content` `sometimes|boolean`; kunci lain → 422 (pola `updatePreferences` yang ada).
- Policy: non-approver → `403` `{"code":"not_approver"}` (mereka tidak melihat layar A-11).
- JSON: `{"success":true,"message":"OK","data":{"delivery":"instant","daily_reminder":false,"daily_reminder_time":"07:00","hide_content":false}}`. `daily_reminder_time` konstan `07:00` zona `config('attendance.time_zone')`.
- Perilaku (di `app/Services/ApprovalPushService.php`; baca `notifyLeaveSubmitted`/`notifyOvertimeSubmitted`/`approversWithToken` dulu — **VERIFIKASI** bentuk kode sebelum menyentuh):
  1. `delivery==='digest'` → **jangan** kirim push instan ke approver itu; tetap catat notifikasi in-app via `UserNotificationService::record`.
  2. `hide_content===true` → judul/isi push generik: `Ada pengajuan baru menunggu keputusan Anda.` (tanpa nama/jenis/nominal); `data.screen` tetap sama (deep link tidak berubah).
  3. Command `approvals:send-digest` (BARU, `app/Console/Commands/SendApprovalDigest.php`): tiap hari `07:00` (`routes/console.php`: `Schedule::command('approvals:send-digest')->dailyAt('07:00')->timezone(config('attendance.time_zone'))->withoutOverlapping();`). Untuk approver dengan `delivery==='digest'` **atau** `daily_reminder===true`: hitung pengajuan `pending` menurut `/approvals` (**VERIFIKASI**: pakai query yang sama dengan `ApprovalApiController@index` agar angka sama; jangan menyalin hitungan sendiri), kirim 1 push + 1 notifikasi in-app `type=approval_digest` bila total > 0, `source_key='approval_digest:'.today`. Bahasa penerima: `UserLocale::of($user)`. Command berjalan tanpa login → **wajib** `TenantContext`: iterasi per perusahaan (`Company::all()` + `TenantContext::forceCompany($id)` — **VERIFIKASI** nama method paksa tenant di `app/Support/TenantContext.php`, `$forcedCompanyId` ada) supaya approver hanya menghitung data perusahaannya.
- Lang: `Ada pengajuan baru menunggu keputusan Anda.`, `:count pengajuan menunggu keputusan Anda`, `Ringkasan persetujuan`.
- Tes (`Api/ApprovalNotificationPreferenceTest`): default; update + persist; kunci tak dikenal 422; employee biasa → 403 `not_approver`; `hide_content` → push generik (fake `SendPushNotificationJob`, lihat `Api/PushNotificationTest`); `digest` → tidak ada push instan tapi ada notifikasi in-app; command digest hanya menghitung perusahaan approver (**lintas-tenant**: pengajuan perusahaan B tidak masuk ringkasan approver A); tanpa token 401.
- Pemakai: F5 (P-07 pengaturan), F6 (A-11).

### G16 · Bahasa 中文 — TOLAK (pemilik 18 Nov: hanya ID & EN)
- **Keputusan:** tidak ada locale `zh`, tidak ada `lang/zh*`, tidak ada terjemahan 中文. `SetLocaleMiddleware::SUPPORTED_LOCALES` tetap `['id','en']`; `LocaleController::switch` tetap abort 400 untuk locale lain; `ApiLocaleMiddleware::fromHeader` tetap memakai daftar yang sama. Akun Taiwan memakai `en`.
- **Yang tetap dikerjakan (ID/EN saja):** simpan bahasa per akun.
- Migrasi: tidak ada (`users.locale` `string(5)` sudah cukup).
- Kode:
  1. `SetLocaleMiddleware`: urutan penentuan bahasa web: (1) `session('locale')`; (2) `auth()->user()?->locale` bila didukung; (3) `DEFAULT_LOCALE`. (Implementasi §7.4.)
  2. `LocaleController@switch`: setelah menaruh sesi, bila `auth()->check()` → `User::whereKey(auth()->id())->update(['locale'=>$locale])` (tanpa menyentuh `updated_at`, ikuti gaya `ApiLocaleMiddleware`).
- Endpoint/JSON: `GET /locale/{id|en}` (nama `locale.switch` sudah ada) → 302 kembali; API: header `Accept-Language` → `users.locale`; pesan push memakai `UserLocale::of()`.
- Policy: tidak ada. Lang: tidak ada kunci baru.
- Tes (`LocalePersistenceTest`): switch `en` → sesi `en` & `users.locale='en'` (user login); locale `zh` dan `fr` tetap 400; login ulang tanpa sesi → `App::getLocale()==='en'` dari `users.locale`; kunci tak diterjemahkan jatuh ke teks Indonesia; perbarui `I18nLocalizationTest` bila menegaskan daftar locale.
- Pemakai: F7 (W-UM-01 pemilih `ID`/`EN`), F8g (portal Taiwan).

### G17 · Lupa sandi netral, tautan kedaluwarsa, sisa percobaan; (akun nonaktif TOLAK)
- **Status kode:** sebagian.
  - API `forgotPassword` **sudah netral** (selalu pesan sama) — jangan diubah.
  - Web `PasswordResetController@sendResetLink` mengembalikan `withErrors(['email'=>__($status)])` bila email tak terdaftar (`passwords.user`) → **membocorkan**. Perbaiki.
  - Web `reset` gagal → `withErrors(['email'=>…])` (token tak valid/kedaluwarsa) — tidak ada layar khusus.
  - Web `LoginController@login` sudah mencari `status='active'` sehingga nonaktif = pesan "Email atau password salah." (**benar, pertahankan**).
  - API `AuthController::login` menjawab **`403 "Akun Anda dinonaktifkan…"`** setelah sandi benar → bagian ini **TOLAK** (FB-00 §4): ubah menjadi respons kredensial-salah yang sama.
- Migrasi: tidak ada (tabel `password_reset_tokens` ada; masa berlaku dari `config/auth.php` `passwords.users.expire` — **VERIFIKASI** nilainya, bawaan 60 menit).
- Perubahan:
  1. **Netral:** `sendResetLink` selalu `back()->with('status', __('Bila email tersebut terdaftar, kami sudah mengirim tautan reset kata sandi. Periksa kotak masuk dan folder spam Anda.'))` untuk semua status (`RESET_LINK_SENT`, `INVALID_USER`, `RESET_THROTTLED`). Kunci sudah ada di `lang/en.json` (dipakai API) — gunakan kunci yang sama persis. Validasi format email tetap 422.
  2. **Layar kedaluwarsa:** route `GET /reset-password/expired` nama `password.reset.expired` (dalam grup `guest` di `web.php`, **didaftarkan sebelum** `/reset-password/{token}` agar `expired` tidak tertangkap sebagai token); view `auth/reset-expired.blade.php` (judul `Tautan tidak berlaku`, tombol ke `password.request`). `PasswordResetController@showResetForm`: bila query `email` kosong atau `Password::tokenExists(User, $token)` false → `redirect()->route('password.reset.expired')`. `reset()`: untuk `INVALID_TOKEN` **dan** `INVALID_USER` → `redirect()->route('password.reset.expired')` (keduanya tak dapat dibedakan). `PASSWORD_RESET` → seperti sekarang. Validasi sandi tidak berubah. **VERIFIKASI** nama route lupa-sandi (`password.request`, `password.reset`, `password.update`) dengan `grep -n "name('password" routes/web.php`.
  3. **Sisa percobaan:** `LoginAttemptService::remaining(Request): ?int` (BARU) → kunci throttle sama dengan `RateLimiter::for('login')` di `bootstrap/app.php` (`Str::lower(email).'|'.ip`, batas 5/menit). Kunci cache Laravel = `md5('login'.$key)` bila `ThrottleRequests::shouldHashKeys` (default true) — **VERIFIKASI** dengan membaca `vendor/laravel/framework/src/Illuminate/Routing/Middleware/ThrottleRequests.php` (`handleRequestUsingNamedLimiters`) lalu hitung `RateLimiter::remaining($key, 5)`. `LoginController@login` pada gagal kredensial: `->with('attempts_remaining', $remaining)` hanya bila `$remaining !== null && $remaining <= 2`; view menampilkan `Sisa :count percobaan sebelum dikunci sementara.` (teks di `lang/en.json`; tata letak F7 W-UM-02). Throttle habis → respons 429 bawaan Laravel; tambahkan pesan generik (bukan keberadaan akun): tidak perlu perubahan.
  4. **API login nonaktif (TOLAK sub-item):** pindahkan pengecekan: bila `! $user || ! Hash::check(...) || $user->status !== 'active'` → satu jawaban `401` `__('Email atau password yang Anda masukkan salah.')` + `errors.email` + `code=invalid_credentials`. Jika sandi benar tapi nonaktif → catat `AuditLog` `login_blocked_inactive` (user_id akun itu) agar admin bisa melihat; **jangan** membedakan respons.
- Policy/route lain: tidak ada. Lang: `Tautan tidak berlaku`, `Tautan atur ulang kata sandi ini sudah kedaluwarsa atau tidak valid. Minta tautan baru.`, `Minta tautan baru`, `Sisa :count percobaan sebelum dikunci sementara.`.
- Tes (`PasswordResetNeutralTest` + update): email terdaftar & tak terdaftar → **respons identik** (status + flash); throttled → sama; `GET /reset-password/{bogus}?email=x` → redirect expired; `POST /reset-password` token salah → redirect expired; token valid → sandi terganti; API login akun `status=inactive` + sandi benar → 401 `invalid_credentials` (bukan 403) dan audit `login_blocked_inactive`; web login nonaktif → pesan generik; sisa percobaan muncul pada percobaan ke-3 s/d ke-5. **Lintas-tenant:** reset email pengguna tenant B oleh tenant A (tak ada konsep) → cukup tes bahwa token milik user B tidak bisa dipakai dengan email user A (`INVALID_TOKEN` → expired). Update: `PasswordResetTest`, `LoginThrottleTest`, `Api/MobileApiTest` (ekspektasi 403→401 untuk nonaktif), `MobileSingleDeviceBindingTest` bila relevan.
- Pemakai: F7 (W-UM-02/03/04), F3/F5 (pesan login/lupa sandi mobile — klien memakai `code`).

### G18 · Foto profil, sesi perangkat, bahasa per pengguna, preferensi notifikasi (akun web)
- **Status kode:** sebagian. `settings.account` ada (`SettingController::account`: profil, sandi, 2FA, aktivitas). Foto: karyawan punya `employees.photo_path`/`photo_version` (diunggah dari mobile `Api\EmployeeController@update`, disk `public`, folder `employees/`). Sesi, bahasa, tab notifikasi di akun belum ada. Web `NotificationController@updatePreferences` (`notifications.preferences`) **sudah ada** — **VERIFIKASI** kunci yang diterimanya (`portal`/`push`) dan pakai ulang; jangan membuat duplikat.
- Migrasi `2026_11_19_100100_add_avatar_to_users_and_personal_email_to_employees.php`:
  ```php
  Schema::table('users', fn (Blueprint $t) => $t->string('avatar_path', 255)->nullable()->after('locale'));       // untuk akun tanpa data karyawan (super_admin)
  Schema::table('employees', fn (Blueprint $t) => $t->string('personal_email', 255)->nullable()->after('email')); // G83
  ```
  (bungkus `hasColumn`; `down()` drop). `users` tidak di-scope tenant (tabel akun); `employees` tetap lewat `BelongsToCompany`. Tambah `'avatar_path'` ke `$fillable` `User`, `'personal_email'` ke `$fillable` `Employee`.
- Service `ProfilePhotoService` (BARU): `store(User $user, UploadedFile $file): string` dan `remove(User $user): void`. Pengguna dengan `employee` → pakai jalur yang sama dengan mobile: disk `public`, nama `emp_<random24>.<ext>` di `employees/`, `photo_path` diganti, `photo_version = (photo_version ?: 1) + 1`, hapus file lama bila ada (lihat `Api\EmployeeController` baris ±170–190 sebagai acuan, **jangan** mengubah file itu). Tanpa `employee` → `avatars/usr_<random24>.<ext>` + `users.avatar_path`. Ekstensi dari `$file->extension()` (MIME), bukan nama klien.
- Controller `AccountSecurityController` (BARU), semua method memakai `$request->user()` — **tidak pernah** menerima id pengguna lain:
  | Method | Route (grup `auth` + `withoutMiddleware('portal')`) | Name | Catatan |
  |---|---|---|---|
  | `updatePhoto` | `POST /settings/account/photo` | `settings.account.photo.update` | `UpdateProfilePhotoRequest` |
  | `destroyPhoto` | `DELETE /settings/account/photo` | `settings.account.photo.destroy` | |
  | `sessions` | `GET /settings/account/sessions` | `settings.account.sessions` | JSON `{success,data:{supports_web_sessions,items:[…]}}` |
  | `revokeSession` | `POST /settings/account/sessions/revoke` | `settings.account.sessions.revoke` | body `ref`, `confirm_attendance_device` boolean; `->middleware('step_up')` |
  | `revokeOthers` | `POST /settings/account/sessions/revoke-others` | `settings.account.sessions.revoke-others` | `->middleware('step_up')` |
  | `updateLocale` | `PUT /settings/account/locale` | `settings.account.locale` | `UpdateLocaleRequest` |
- FormRequest:
  - `UpdateProfilePhotoRequest`: `photo` → `['required','file','image','mimes:jpg,jpeg,png,webp','max:5120']`.
  - `RevokeSessionRequest`: `ref` → `['required','string','regex:/^(web|app):[A-Za-z0-9]{1,64}$/']`; `confirm_attendance_device` → `['sometimes','boolean']`.
  - `UpdateLocaleRequest`: `locale` → `['required', Rule::in(SetLocaleMiddleware::SUPPORTED_LOCALES)]`. Controller: `users.locale` + `session('locale')`.
- JSON sesi item: `{"ref":"app:12","kind":"app","label":"Aplikasi seluler","device_name":"Pixel 7","ip":"10.0.0.5","last_active_at":"2026-11-19T08:15:00+07:00","is_current":false,"is_attendance_device":true}`. `409` code `attendance_device_confirm_required` bila belum dikonfirmasi; `404` `{"code":"session_not_found"}`.
- `SettingController@account`: tambahkan ke data view: `deviceSessions` (hasil `DeviceSessionService::listFor`) dan `avatarUrl` — **jangan** mengubah variabel lama. Kotak "Diubah oleh Admin Perusahaan" (F7 baris 269): sediakan `lastChangedByAdmin` = `AuditLog` terakhir `action='user_updated'`, `entity_type=User::class`, `entity_id=$user->id`, `user_id != $user->id` (aksi ada di `UserController` baris ±322) — **VERIFIKASI** bentuk `new_values`; bila tidak jelas, kirim hanya nama pelaku + tanggal.
- Policy: aksi atas akun sendiri; `step_up` untuk pencabutan.
- Lang: `Foto profil diperbarui.`, `Foto profil dihapus.`, `Sesi dikeluarkan.`, `Sesi lain dikeluarkan.`, `Sesi tidak ditemukan.`, `Perangkat ini dipakai untuk absen. Keluarkan tetap?`, `Bahasa tampilan disimpan.`; audit `profile_photo_updated`, `profile_photo_removed`, `locale_changed`.
- Tes (`AccountSecurityTest`): unggah foto karyawan (`photo_version` naik, file lama terhapus — pakai `Storage::fake('public')`); unggah non-gambar 422; super_admin → `avatar_path`; hapus foto; daftar sesi hanya milik sendiri; `revoke` tanpa `step_up` → redirect/423; dengan konfirmasi → token terhapus; ref token user lain → 404 (**lintas-tenant**: user perusahaan A mengirim `ref` token milik user B → `session_not_found`, token B utuh); `revoke-others` menyisakan sesi aktif; locale `en` tersimpan, `zh`/`fr` 422; role `employee` boleh semua aksi ini (grup `withoutMiddleware('portal')`) — **role-denied:** pengguna belum login → redirect login.
- Pemakai: F7 (W-UM-07 akun), F8h (W-KRY-02), F5 (P-xx keamanan — hanya bahasa/notif di mobile, sudah ada).

### G19 · URL toko aplikasi + versi dari konfigurasi
- **Status kode:** belum ada. `GET /api/v1/app/version` & `/app/download` ada (`AppVersionApiController`, info rilis mobile). Konfigurasi platform web belum ada.
- Buat `web/config/platform.php` (§7.1). Aturan: nilai kosong ⇒ UI menyembunyikan elemen terkait (default `play_store_url` kosong — FB-00 §6 Q5).
- Model/service/controller baru: tidak. Pemakaian di Blade: `config('platform.play_store_url')`; versi web `config('platform.web_version')`. Info rilis mobile untuk `/app` (G83): `MobileAppPageController` memanggil logika yang sama dengan `AppVersionApiController::index` — **VERIFIKASI** metode publik `resolveVersionInfo()` (private/protected?); bila private, **jangan** mengubah visibilitasnya, cukup baca `Cache` kunci yang dipakai di sana (baca file) atau fallback ke config.
- Route/validasi/policy: tidak ada. Lang: `Unduh di Google Play`, `Versi :version`.
- Tes (gabung `MobileAppPageTest`): `config(['platform.play_store_url'=>'https://play.google.com/…'])` → halaman memuat tautan; kosong → tidak memuat.
- Pemakai: F7 (W-UM-01 tombol Google Play), F8h (/app).

### G20 · ID insiden + kontak dukungan di halaman error
- **Status kode:** belum ada. `errors/500.blade.php` menampilkan `Kode: 500 · tanggal`. `bootstrap/app.php` hanya merender `AuthenticationException`.
- `App\Support\IncidentReference` (BARU): `generate(): string` (format `INC-ymd-XXXXX`, `XXXXX` 5 karakter `Str::upper(Str::random(5))`; **sekali per request** — simpan di properti static), `current(): ?string`, `reset(): void`.
- `bootstrap/app.php` → `withExceptions`: tambahkan (tanpa menghapus yang ada)
  ```php
  $exceptions->context(fn (\Throwable $e) => ['incident_id' => \App\Support\IncidentReference::generate()]);
  ```
  sehingga setiap exception yang **dilaporkan** (500; bukan 404/403/419/validasi) masuk log dengan `incident_id`. View error membaca `IncidentReference::current()`.
- Views: `errors/500.blade.php` dan `503.blade.php` tampilkan `{{ __('Kode referensi') }}: {{ $incident }}` bila ada (`@php $incident = \App\Support\IncidentReference::current(); @endphp`) + `<a href="mailto:{{ config('platform.support_email') }}">` bila email terisi + jam layanan bila ada. `403/404/419` hanya kontak (tanpa ID). **Jangan** menampilkan pesan exception/trace.
- Route/policy/migrasi: tidak ada. Lang: `Kode referensi`, `Hubungi dukungan`, `Sebutkan kode referensi ini saat melapor.`.
- Tes (`ErrorIncidentReferenceTest`): daftarkan route tes yang melempar `RuntimeException` (`Route::get('/_boom', fn () => throw new \RuntimeException('x'))` di dalam test via `$this->app['router']`), `config(['app.debug'=>false])`, `withExceptionHandling()` → respons 500 mengandung pola `/INC-\d{6}-[A-Z0-9]{5}/`; log berisi ID yang sama (`Log::spy`/`Log::shouldReceive('error')` — **VERIFIKASI** cara paling stabil, bisa memeriksa `IncidentReference::current()`); 404 **tidak** memuat `INC-`; support email tampil bila di-config.
- Pemakai: F7 (W-UM-08).

### G83 · Halaman `/app` + ubah kontak pribadi dari web
- **Status kode:** belum ada. Mobile sudah bisa ubah `phone`, `address`, `birth_date`, foto (`Api\EmployeeController@update`). Kolom `emergency_contact_*` **belum ada** (dibuat FB-2b G23). `personal_email` dibuat di langkah G18.
- Controller `MobileAppPageController` (BARU), route di grup `auth` + `withoutMiddleware('portal')` (semua peran, termasuk `employee`):
  | Method | Route | Name |
  |---|---|---|
  | `show` | `GET /app` | `app.mobile` |
  | `updatePersonal` | `PUT /settings/account/personal` | `settings.account.personal.update` |
- `show` data: `playStoreUrl` (`config('platform.play_store_url')`), `versionInfo` (G19), `qrDataUri` (QR ke `playStoreUrl` bila terisi; pakai `bacon/bacon-qr-code` yang sudah ada di `composer.json` seperti `TwoFactorService::qrCodeDataUri` — baca method itu sebagai contoh; **jangan menambah paket**), `device` (hanya baca: `$employee->device_name`, `device_paired_at`), `faceStatus` (`$employee->face_status`). `Employee` dipanggil lewat `$request->user()->resolveEmployee()` (scoped tenant otomatis). Pengguna tanpa karyawan: `device=null`, `faceStatus=null` (tidak error).
- `updatePersonal`: hanya bila `resolveEmployee()` ada, selain itu `403` `Akun belum tertaut ke data karyawan.` FormRequest `UpdatePersonalContactRequest`: `phone` `['nullable','string','regex:/^\+?[0-9 ()-]{7,20}$/']` (sama dengan API), `address` `['nullable','string','max:500']`, `personal_email` `['nullable','email','max:255']`. **VERIFIKASI** setelah FB-2b: tambahkan `emergency_contact_name|phone|relation` ke request ini (satu langkah kecil di FB-2b, bukan di sini). Audit `employee_self_contact_updated` (`old_values`/`new_values` hanya kolom yang berubah). Foto → pakai route G18.
- Policy: hanya pada data karyawan milik akun sendiri (tidak ada parameter id). Role-denied: tamu → login.
- JSON (web redirect + flash): sukses `back()->with('success', __('Data kontak diperbarui.'))`.
- Lang: `Data kontak diperbarui.`, `Akun belum tertaut ke data karyawan.`, `Aplikasi mobile`, `Perangkat absen`, `Status wajah`.
- Tes (`MobileAppPageTest`): tiap peran (`employee`, `manager_hrd`, `super_admin`) `GET /app` → 200; `employee` tanpa data karyawan → 200 tanpa error; `PUT` valid → kolom berubah + audit; `phone` tidak valid 422; **lintas-tenant:** body tidak bisa menyisipkan `employee_id`/`company_id` (abaikan dan pastikan karyawan tenant lain tidak berubah); QR hanya jika URL ada.
- Pemakai: F8h (W-KRY-01/03), F7 (akun).

### G84 · Sesi aktif (web + aplikasi) + perangkat absen khusus
- **Status kode:** belum ada (hanya hitung token di `SettingController::account`). Seluruh logika di §6.0-B; endpoint web di G18 (`settings.account.sessions*`).
- Khusus G84: peringatan perangkat absen ⇒ `409 attendance_device_confirm_required` (UI F8h menampilkan modal lalu mengirim ulang dengan `confirm_attendance_device=1`). Mobile: setelah token dicabut, request berikutnya `401` (middleware `auth:sanctum`), klien mengarahkan ke login — tidak ada perubahan mobile di fase ini.
- Tes: ada di `DeviceSessionServiceTest` + `AccountSecurityTest` (lihat atas); tambahkan: cabut token perangkat absen **tidak** melepas `employees.device_id`.
- Pemakai: F8h (W-KRY-02).

### G86 · 403 karyawan dirender di shell minimal
- **Status kode:** `EnsurePortalAccess` mengembalikan `response()->view('errors.portal-mobile-only', [], 403)` (web) / JSON 403. View itu **sengaja** `@extends('errors.guest-layout')` (tanpa sidebar). `errors/403.blade.php` memakai `auth()->check() ? 'layouts.app' : 'errors.guest-layout'`. `tests/Feature/PortalAccessTest::test_the_explanation_page_points_to_the_mobile_app` menegaskan `assertDontSee('id="notificationToggle"', false)`.
- Perubahan (data/logika saja; tata letak shell minimal 3 menu = F8h, sidebar `layouts/app.blade.php` cabang `isEmployee` ±baris 613–643):
  1. `EnsurePortalAccess`: kirim variabel `['employeeShell' => true]` ke view; JSON tidak berubah.
  2. `errors/portal-mobile-only.blade.php`: ganti `@extends('errors.guest-layout')` menjadi `@extends('layouts.app')` (shell employee minimal yang dirapikan F8h) dengan isi pesan yang sama. **VERIFIKASI** bahwa `layouts.app` untuk `employee` hanya merender 3 menu (Akun, Aplikasi mobile, Keluar) **sebelum** mengganti; bila F8h belum selesai, tetap pakai guest-layout dan tandai langkah ini "menunggu F8h" — jangan membuat sidebar penuh terlihat oleh karyawan.
  3. 403 karyawan **tidak boleh** memuat data pribadi (G85 TOLAK): tidak ada nominal slip, nama modul rahasia, dsb. Hanya `__('portal.mobile_only_message')`.
  4. `errors/403.blade.php`: untuk `auth()->user()->isEmployee()` render teks generik yang sama (tanpa nama permission/route).
- Tes: perbarui `PortalAccessTest`: ganti `assertDontSee('id="notificationToggle"', false)` menjadi pengecekan penanda shell karyawan (mis. `assertSee(__('Aplikasi mobile'))`, dan `assertDontSee(route('employees.index'))`/menu admin) **tanpa melemahkan** assertion keamanan (`assertForbidden` tetap). Tambah: 403 karyawan tidak memuat angka/nama slip (buat Payroll untuk user, `assertDontSee($payroll->net_salary)`); JSON tetap `{success:false}`.
- Pemakai: F8h (W-KRY-04), F7 (shell).

---

## 7. Potongan kode (bagian tersulit)

### 7.1 `web/config/platform.php` (BARU)
```php
<?php

return [
    // Kosong = elemen terkait disembunyikan di UI.
    'play_store_url' => env('PLAY_STORE_URL', ''),
    'web_version' => env('APP_WEB_VERSION', ''),
    'support_email' => env('SUPPORT_EMAIL', ''),
    'support_phone' => env('SUPPORT_PHONE', ''),
    'support_hours' => env('SUPPORT_HOURS', ''),
];
```

### 7.2 `AuthController::login` — urutan pemeriksaan (G8 + G17)
```php
private const WEB_ONLY_ROLES = ['company_admin', 'taiwan_account'];

$user = User::where('email', $validated['email'])->first();

// G17: akun nonaktif dan kredensial salah menghasilkan jawaban yang SAMA.
if (! $user || ! Hash::check($validated['password'], $user->password) || $user->status !== 'active') {
    if ($user && $user->status !== 'active' && Hash::check($validated['password'], $user->password)) {
        AuditLog::create([/* action 'login_blocked_inactive', user_id $user->id, ip, ua, created_at now() */]);
    }

    return $this->sendError(__('Email atau password yang Anda masukkan salah.'), 401, [
        'email' => [__('Email atau password salah.')],
    ], 'invalid_credentials');
}

// G8: peran web-saja ditolak sebelum device binding/2FA.
$roleName = $user->role?->name;
if (in_array($roleName, self::WEB_ONLY_ROLES, true)) {
    return $this->sendError(__('Akun ini hanya dapat dipakai di web.'), 403, ['account_role' => $roleName], 'web_only_role');
}
// ...lanjut: resolveEmployee, device binding, 2FA (tidak diubah)...
```
Tambahkan `use App\Models\AuditLog;` bila belum ada.

### 7.3 Token dengan meta perangkat (G84)
```php
$newToken = $user->createToken('pti-mobile-session');
$newToken->accessToken->forceFill([
    'device_id' => $deviceId !== '' ? $deviceId : null,
    'device_name' => $deviceName !== '' ? $deviceName : null,
    'ip_address' => $request->ip(),
    'user_agent' => mb_substr((string) $request->userAgent(), 0, 500),
])->save();
$token = $newToken->plainTextToken;
```
(`$deviceId`/`$deviceName` sudah di-`trim` lebih awal di method yang sama.)

### 7.4 `SetLocaleMiddleware::handle` (G16)
```php
public const SUPPORTED_LOCALES = ['id', 'en'];

$locale = null;
if ($request->hasSession() && in_array($request->session()->get('locale'), self::SUPPORTED_LOCALES, true)) {
    $locale = $request->session()->get('locale');
}
if (! $locale) {
    $userLocale = $request->user()?->locale;   // middleware web berjalan sebelum auth bila append global; VERIFIKASI user tersedia
    if (in_array($userLocale, self::SUPPORTED_LOCALES, true)) {
        $locale = $userLocale;
    }
}
App::setLocale($locale ?: self::DEFAULT_LOCALE);
```
Catatan: `SetLocaleMiddleware` dipasang `append` ke grup `web` → berjalan **setelah** `StartSession` sehingga `session()` tersedia, tetapi `$request->user()` memakai guard sesi yang sudah bisa dibaca; **VERIFIKASI** dengan tes `LocalePersistenceTest` (login lalu request tanpa sesi `locale`).

### 7.5 `StepUpConfirmationService::confirm`
```php
public function confirm(Request $request, User $user, string $password, ?string $twoFactorCode = null): bool
{
    $key = 'step-up:'.$user->id;
    if (RateLimiter::tooManyAttempts($key, 5)) {
        return false;
    }

    $ok = Hash::check($password, $user->password);
    if ($ok && $user->hasTwoFactorEnabled()) {
        $ok = $twoFactorCode !== null
            && app(TwoFactorService::class)->verifyCode((string) $user->two_factor_secret, trim($twoFactorCode));
    }

    if (! $ok) {
        RateLimiter::hit($key, 60);
        AuditLog::create(['user_id' => $user->id, 'action' => 'step_up_failed', 'entity_type' => User::class,
            'entity_id' => $user->id, 'old_values' => null, 'new_values' => null,
            'ip_address' => $request->ip(), 'user_agent' => $request->userAgent(), 'created_at' => now()]);
        return false;
    }

    RateLimiter::clear($key);
    $request->session()->put(self::SESSION_KEY, now()->timestamp);
    // audit 'step_up_confirmed' (pola sama)
    return true;
}

public function isFresh(Request $request): bool
{
    $at = (int) $request->session()->get(self::SESSION_KEY, 0);
    return $at > 0 && (now()->timestamp - $at) < self::TTL_SECONDS;
}
```

### 7.6 Alias dan route (G8/G17/step-up)
`bootstrap/app.php`:
```php
$middleware->alias([
    // ...yang sudah ada...
    'step_up' => \App\Http\Middleware\EnsureRecentConfirmation::class,
    'mobile_allowed' => \App\Http\Middleware\EnsureMobileAccountAllowed::class,
]);
```
Gunakan `use` di atas file seperti alias lain (jangan FQCN bila gaya file memakai `use`).

`routes/api.php` (struktur G8):
```php
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/auth/logout', [AuthController::class, 'logout']);

    Route::middleware('mobile_allowed')->group(function () {
        // ...SEMUA route authenticated lain yang sudah ada, dipindah ke sini tanpa mengubah path/nama/middleware idempotent...
    });
});
```

---

## 8. Cek lulus

Dari `C:\PROJECT\External\System HR\web`:
```bash
vendor/bin/pint --test
vendor/bin/phpstan analyse --memory-limit=2G --no-progress
php artisan test --compact
php scripts/check-translations.php lang/en.json app resources/views
php artisan route:list --name=step-up
php artisan route:list --name=settings.account
php artisan route:list --path=api/v1/notifications
php artisan schedule:list | grep approvals
```
Centang manual:
- [ ] `grep -rn "web_only_role" app routes` → ada di `AuthController` dan `EnsureMobileAccountAllowed`.
- [ ] `grep -n "dinonaktifkan" app/Http/Controllers/Api/AuthController.php` → **kosong** (G17).
- [ ] `grep -n "passwords.user\|__(\$status)" app/Http/Controllers/Auth/PasswordResetController.php` pada `sendResetLink` → tidak ada `withErrors` untuk email tak terdaftar.
- [ ] `php artisan migrate:fresh --seed` sukses; `php artisan migrate:rollback --step=2` sukses.
- [ ] Setiap gap punya ≥1 tes sukses + 1 tes lintas-tenant/role-ditolak (lihat tiap §6).
- [ ] Tes lama yang diubah (daftar) dicantumkan di laporan: `PortalAccessTest`, `Api/ApprovalApiTest`, `Api/MobileApiTest`, `PasswordResetTest`, `LoginThrottleTest`, `I18nLocalizationTest` (jika berubah).

## 9. Commit

Format Conventional Commits, Inggris, **tanpa** `Co-Authored-By`, **tanpa** push. Satu commit per langkah §5:
```
fix(api): face status returns not_applicable for accounts without employee
chore(config): add platform config for store url and support contact
feat(auth): step-up confirmation service and step_up middleware
feat(sessions): device session service with token device metadata
feat(api): reject web-only roles on mobile login with web_only_role
fix(auth): neutral password reset flow and generic inactive-account login error
feat(i18n): persist per-account locale (id/en)
feat(account): profile photo, session list and locale endpoints
feat(account): mobile app page and personal contact update
feat(api): include tenant summary in employee profile
feat(notifications): approval notification preferences and daily digest
feat(errors): incident reference on server error pages
feat(portal): render employee 403 inside minimal shell
```

## 10. Pitfalls

1. **Jangan** menghapus/menimpa route atau alias yang ada saat memindahkan route API ke grup `mobile_allowed` — salin persis (`idempotent`, `EnsureShiftSchedulingEnabled`, path, nama). Jalankan `php artisan route:list --path=api` **sebelum dan sesudah**, bandingkan jumlahnya.
2. `POST /auth/logout` **harus** di luar `mobile_allowed`, kalau tidak akun web-saja tidak bisa membuang token lama.
3. `Sanctum::createToken()` hanya mass-assign kolom `$fillable`; kolom baru **harus** diisi lewat `forceFill(...)->save()` seperti §7.3.
4. `DeviceSessionService` jangan memakai `DB::table('sessions')` tanpa cek `config('session.driver')`; di CI (`SESSION_DRIVER=array`) tabel kosong — tes harus mengatur `config(['session.driver'=>'database'])` dan menyisipkan baris sendiri.
5. Pesan 401 login **tidak boleh** berbeda antara "email tak ada", "sandi salah", "akun nonaktif" (G17). Jangan menambah `code` baru yang hanya muncul untuk nonaktif.
6. Jangan menampilkan `errors.account_role` untuk kredensial yang salah — hanya setelah sandi benar.
7. Tes lama yang menegaskan `403 "Akun Anda dinonaktifkan"` harus diubah ke 401 generik; sebutkan di laporan (bukan melemahkan keamanan).
8. `SetLocaleMiddleware` berjalan untuk semua web request; jangan melakukan query DB baru per request selain membaca `user->locale` yang sudah dimuat guard.
9. Bahasa hanya `id` dan `en` (keputusan pemilik 18 Nov): jangan membuat `lang/zh*` atau locale `zh`.
10. Route `GET /reset-password/expired` **harus** didaftarkan sebelum `/reset-password/{token}`.
11. Throttle sisa-percobaan: jangan menampilkan angka untuk email yang tak ada secara berbeda — hitung dari kunci `email|ip` yang sama untuk semua email (tidak membocorkan keberadaan akun).
12. `approvals:send-digest` berjalan tanpa pengguna login → tanpa `TenantContext` approver akan melihat/menghitung semua tenant. Wajib paksa tenant per iterasi dan beri tes lintas-tenant.
13. Foto profil: `photo_version` harus naik, atau cache foto di klien tidak berubah (lihat `Employee::$photoUrlCache`).
14. `EnsurePortalAccess` 403 untuk karyawan: jangan menampilkan menu admin atau nominal; jangan mengubah `assertForbidden` di `PortalAccessTest`.
15. Jangan membuat `config/product.php` / `ProductMark` di fase ini (milik F1). Jangan mengubah `layouts/app.blade.php` (milik F7/F8h).
16. Setiap hal bertanda **VERIFIKASI** yang tidak bisa dipastikan dari kode: berhenti, catat di laporan, tanya pemilik.
