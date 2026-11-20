# F8h · Web — Karyawan (W-KRY-01 … W-KRY-04)

Ikuti `00-aturan-dan-cara-kerja.md`. Token `01`. Komponen `02` Bagian B (ID `B-n`, dibuat di F7 — **dipakai, jangan ditulis ulang**). Mockup: `final/web-karyawan.html`. Repo `C:\PROJECT\External\System HR\web\`, branch `redesign/ui-v2`.

## Pembaruan 18 Nov — gap yang kini dibangun

Keputusan pemilik 18 Nov: gap yang dibutuhkan **dibangun** di fase backend (FB) sebelum fase ini. Daftar lengkap: `FB-00-triase-gap.md`.

**Prasyarat backend:** FB-1 (G18, G83, G84, G86) selesai.

| G | Layar / fallback lama | Kini dibangun penuh | FB |
|---|---|---|---|
| G83 | `/app` statis | Halaman `/app`, QR, Google Play, ubah HP/email/kontak darurat/foto (W-KRY-01/03) | FB-1 |
| G84, G18 | Sesi tidak terlihat | Daftar sesi aktif + keluarkan per perangkat (W-KRY-02) | FB-1 |
| G86 | 403 di shell penuh | 403 di shell karyawan minimal (3 menu) + `PortalAccessTest` disesuaikan (W-KRY-04) | FB-1 |

**Tetap fallback:** G85 **TOLAK** (403 generik tanpa nominal slip/data pribadi).

Teks lama di bawah yang berbunyi "jangan dibangun / pakai fallback" untuk G yang BANGUN dianggap digantikan oleh bagian ini; bila ragu, ikuti bagian ini dan `FB-00-triase-gap.md`.

## 1. Tujuan

Role `employee` bekerja lewat **aplikasi mobile**. Di web hanya tersedia **akun, keamanan & 2FA** (`/settings/account*`), pencarian (`/search`), ganti bahasa, dan keluar. Semua rute HR lain mengembalikan **403** lewat middleware `portal` (`EnsurePortalAccess`). Fase ini membuat dua hal tampil ramah:

1. Halaman **Akun saya** + **Keamanan & 2FA** (W-KRY-01, W-KRY-02) di shell employee (sidebar hanya `Akun Saya` — F7 langkah 9).
2. Halaman **403 ramah** (W-KRY-04) yang mengarahkan karyawan ke aplikasi dengan teks sesuai modul yang dicoba.

**W-KRY-03 (Aplikasi mobile `/app`) = USULAN, tidak dibangun** (rute tidak ada; G83).

Aturan: tanpa data tenant pada 403 (halaman dirender di `errors.guest-layout`, tanpa sidebar — tes mengunci); nama aplikasi dari `config('product.name')`; tanpa angka slip/nominal; error `--dg`; status ikon + teks. Fase ini hanya tampilan; tidak mengubah route, middleware, controller, policy.

## 2. Prasyarat

- F7 selesai (shell employee: sidebar hanya `Akun Saya`; `errors/guest-layout` netral; `config/product.php`; `x-ui.*`). Cek (dari `web\`): `grep -c "Akun Saya" resources/views/components/sidebar.blade.php` ≥ 1; `ls config/product.php resources/views/errors/guest-layout.blade.php`.
- Branch `redesign/ui-v2`, `git status` bersih, gate baseline dicatat.
- Akun uji employee: buat lewat tinker bila tidak ada di seeder — `php artisan tinker --execute="App\Models\User::factory()->create(['role_id' => App\Models\Role::where('name','employee')->first()->id, 'status' => 'active', 'email' => 'karyawan@aranus.local', 'password' => bcrypt('password')]);"` (jangan di-commit; data lokal). Cari juga di `database/seeders/MobileEmployeeSeeder.php`.
- Keputusan terbuka: nama aplikasi di teks (O-F8h-1); G83 (halaman `/app`, QR, tautan toko).

## 3. File wajib dibaca

Mockup `web-karyawan.html` W-KRY-01 … 04 (terang+gelap + catatan "Dari kode"). `02` B-1 (shell employee), B-11 (`.errp`).

Kode:
- `routes/web.php` baris ±530–545 (`Route::withoutMiddleware('portal')`: `settings.account`, `settings.account.two-factor*`, `settings.profile`, `settings.password`), `/search` (baris ±120), `/locale/{locale}`, `/logout`.
- `app/Http/Middleware/EnsurePortalAccess.php` (employee → `response()->view('errors.portal-mobile-only', [], 403)`, JSON 403 dengan pesan `Akun karyawan tidak diizinkan mengakses modul administratif ini.`).
- `app/Http/Controllers/SettingController.php` (`account` 716, `updateProfile` 59, `updatePassword` 102, `updateTwoFactor` 771, `showTwoFactorSetup` 804, `confirmTwoFactor` 822, `regenerateRecoveryCodes` 861).
- Views: `settings/account.blade.php`, `settings/two-factor-setup.blade.php`, `settings/_nav.blade.php`, `errors/portal-mobile-only.blade.php`, `errors/guest-layout.blade.php`.
- Lang: `lang/id/portal.php`, `lang/en/portal.php`.
- Tes: `tests/Feature/{PortalAccessTest,AccountSettingsTest,TwoFactorAuthenticationTest,AuthShellNeutralityTest (dari F7)}.php`.

## 4. File boleh diubah / dibuat

**MODIFY** (`web\`): `resources/views/settings/account.blade.php` (varian employee), `resources/views/errors/portal-mobile-only.blade.php`, `lang/id/portal.php`, `lang/en/portal.php`, `resources/css/clean-ui.css`, `lang/en.json`, tes yang ekspektasi teksnya berubah.

**BARU**: tidak ada.

**JANGAN diubah**: `routes/*`, `app/Http/Middleware/EnsurePortalAccess.php`, semua controller/policy/model/migrasi; `errors/portal-mobile-only` **tetap `@extends('errors.guest-layout')`** (tes `PortalAccessTest` memeriksa tidak ada `id="notificationToggle"`); kunci `portal.mobile_only_title`, `portal.mobile_only_message`, `portal.mobile_only_sign_out` (dipakai tes lewat `__('portal.mobile_only_title')`); nama field form akun (`name`, `email`, `current_password`, `password`, `password_confirmation`, `enabled`, `code`).

## 5. Langkah bernomor

Satu langkah = satu perubahan; setiap langkah ada **cek:**. Gate penuh sebelum tiap commit.

### Grup A — akun & keamanan (W-KRY-01, 02)

1. `settings/account.blade.php`: untuk employee (`auth()->user()->isEmployee()`) sembunyikan tombol `Ringkasan Pengaturan` (baris ±12; `settings.index` di balik `portal` → 403). **cek:** login employee → tidak ada tautan ke `/settings`.
2. Tambah **kartu sambutan** di paling atas (hanya employee): ikon `phone`, judul `Absen, cuti, dan slip gaji ada di aplikasi :app` (placeholder `:app` = `config('product.name')`), isi `Portal web hanya untuk akun dan keamanan. Buka aplikasi di ponsel Anda untuk absen wajah, cuti & izin, lembur, reimburse, dan slip gaji.`, baris ikon fitur (`Absen wajah`, `Cuti & izin`, `Lembur`, `Reimburse`, `Slip gaji` — ikon `face`, `plane`, `moonClock`, `receipt`, `wallet`). **Tanpa** QR, **tanpa** tombol Google Play, **tanpa** nomor versi/ukuran (tidak ada datanya — G83). **cek:** `grep -c "play.google" resources/views/settings/account.blade.php` → 0.
3. Kartu **Data kepegawaian** (hanya employee, baca-saja): dari `$user->employee` bila ada — `Nama`, `Kode karyawan`, `Departemen`, `Posisi`, `Bergabung` (`join_date`). Bila `$user->employee` kosong → kartu `Akun belum tertaut ke data karyawan, hubungi HRD.` (`x-ui.empty`). **Jangan** menampilkan NIK/rekening/gaji (O-F8h-2). Nomor HP, email pribadi, kontak darurat, foto = G83 (tidak ada endpoint).
4. Susun halaman dengan dua bagian ber-anchor: `<section id="profil">` (Profil + Data kepegawaian) dan `<section id="keamanan">` (Ganti kata sandi, 2FA, kode pemulihan, Aktivitas keamanan). Form, `route()`, `name=`, `@csrf`, `@method` **tidak diubah**. Daftar sesi aktif + `Keluarkan perangkat` = G84 (tidak ditampilkan). **cek:** `php artisan test --compact --filter="AccountSettingsTest|TwoFactorAuthenticationTest|PortalAccessTest"` hijau.
5. Sidebar employee (`Akun Saya`) — tautan `Keamanan & 2FA` (`route('settings.account').'#keamanan'`) boleh ditambahkan **hanya** di `components/sidebar.blade.php` cabang employee (HTML; F7 langkah 9 membiarkannya satu tautan). Tambah satu `<a class="ni" href="{{ route('settings.account') }}#keamanan">` ikon `shieldCheck` (`#i-shieldCheck` ditambahkan F7 langkah 1). **cek:** employee melihat 2 item: `Akun Saya`, `Keamanan & 2FA`.

> Commit grup A.

### Grup B — 403 ramah (W-KRY-04)

6. `lang/id/portal.php` dan `lang/en/portal.php`: ganti nama "Sapa" dengan placeholder `:app` agar netral:
   - `mobile_only_title` → `'Gunakan aplikasi :app di ponsel Anda'` / EN `'Use the :app app on your phone'`.
   - `mobile_only_message` → `'Akun Anda terdaftar sebagai karyawan; absensi, pengajuan cuti, lembur, reimbursement, serta slip gaji tersedia di aplikasi :app. Portal web ini hanya dipakai tim admin dan Management.'` (EN: padanannya).
   - `mobile_only_sign_out` tidak berubah.
   Lalu di **semua tempat yang memakai kunci ini** teruskan `['app' => config('product.name')]`: `errors/portal-mobile-only.blade.php` **dan** tes `PortalAccessTest` memanggil `__('portal.mobile_only_title')` **tanpa** parameter → string tes akan memuat `:app` literal sedangkan halaman memuat `HRMS` → **assertion gagal**. Karena itu: perbarui tes (`tests/Feature/PortalAccessTest.php` baris ±53) menjadi `__('portal.mobile_only_title', ['app' => config('product.name')])`. (Perubahan teks sengaja — 00 §5; jangan melemahkan assertion lain.) **cek:** `php artisan test --compact --filter=PortalAccessTest` hijau.
7. `errors/portal-mobile-only.blade.php`: tetap `guest-layout`. Tata ulang dengan pola `.errp` (B-11): kotak ikon `phone`, judul per modul (kode 1), pesan, **dua langkah** `1 Buka aplikasi :app di ponsel Anda` dan `2 Ketuk tab {nama tab}` (nama tab dari peta modul), tombol `Keluar` (form POST `logout`, **dipertahankan**), tautan `Ke Akun Saya` (`route('settings.account')`). **Tanpa** QR, tanpa nominal slip, tanpa nama PTI/tenant. **cek:** `grep -rniE "perseverance|pti\.co\.id|play\.google" resources/views/errors/portal-mobile-only.blade.php` → kosong.
8. Peta modul → judul & tab (di `@php` bagian atas view; berdasarkan `request()->segment(1)`; **tidak mengubah middleware**): `payrolls` → `Slip gaji Anda ada di aplikasi` / tab `Gaji`; `leave-requests` → `Pengajuan cuti Anda ada di aplikasi` / tab `Ajukan`; `overtimes` → `Pengajuan lembur Anda ada di aplikasi` / tab `Ajukan`; `reimbursements` → `Reimburse Anda ada di aplikasi` / tab `Ajukan`; `attendances` → `Absensi Anda ada di aplikasi` / tab `Riwayat`; selain itu → judul `portal.mobile_only_title`, tanpa langkah 2. (Nama tab mengikuti menu bawah mobile: Beranda · Riwayat · Ajukan · Gaji — `00`/F2.)
9. Permintaan JSON tetap 403 `Akun karyawan tidak diizinkan mengakses modul administratif ini.` (middleware; tidak diubah). **cek:** `php artisan test --compact --filter=PortalAccessTest` (`test_a_json_request_gets_a_status_instead_of_a_page`).

> Commit grup B.

### Grup C — bahasa & tes

10. Teks baru → `__()` + `lang/en.json`; `php scripts/check-translations.php lang/en.json app resources/views`.
11. Gate penuh.

## 6. Spesifikasi per layar

Matriks izin (diverifikasi `EnsurePortalAccess`, `routes/web.php`): employee dapat: `GET /settings/account`, `PUT /settings/profile`, `PUT /settings/password`, `PUT /settings/account/two-factor`, `GET /settings/account/two-factor/setup`, `POST …/confirm`, `POST …/recovery-codes`, `GET /search`, `GET /locale/{locale}`, `POST /logout`. Semua rute lain → 403 (`errors.portal-mobile-only`, status 403). Seed izin employee: hanya `view_shared_files` (tidak berguna di web karena `portal`).

---

### W-KRY-01 · Akun saya

- **Route:** `settings.account` · `GET /settings/account` · `SettingController@account` (di luar middleware `portal`). Simpan profil `settings.profile` (`PUT`, `name` required max 255; `email` required email max 255 unique). **View:** `settings/account.blade.php`.
- **Role:** employee (juga semua role lain; bagian employee-only di bawah `isEmployee()`).
- **Layout atas→bawah:** `x-ui.page-header` (`Akun Saya`; subjudul `Kelola profil pribadi, kata sandi, status 2FA, dan riwayat login akun Anda.`) → **kartu sambutan** (langkah 2) → kartu **Profil** (`Nama lengkap`, `Email`, `Peran` baca-saja, `Data karyawan tertaut` baca-saja; `Simpan profil`) → kartu **Data kepegawaian** baca-saja (langkah 3) → (bagian keamanan: W-KRY-02).
- **State:** simpan berhasil → toast flash (`Profil disimpan`); nama/email tidak valid → `is-invalid` + `err` (pesan server); akun tanpa data karyawan → kartu `Akun belum tertaut ke data karyawan, hubungi HRD.`; memuat — server-render; error 403 — tidak berlaku.
- **Gelap:** token.
- **USULAN (jangan dibangun, G83):** QR unduh, tombol Google Play + ukuran/versi, ubah nomor HP/email pribadi/kontak darurat, unggah foto, ringkasan status aplikasi.

### W-KRY-02 · Keamanan & 2FA

- **Route:** `settings.account` (anchor `#keamanan`); `settings.password` (`PUT /settings/password`: `current_password` required; `password` required min 8 confirmed); `settings.account.two-factor` (`PUT`: `current_password` required, `enabled` required boolean); `settings.account.two-factor.setup` (`GET`), `…confirm` (`POST`, `code` required max 16), `…recovery-codes` (`POST`, `current_password`). **View:** `settings/account.blade.php` + `settings/two-factor-setup.blade.php` (F7).
- **Layout:** judul bagian `Keamanan & 2FA` + baris `Login terakhir {tanggal} · {IP}` (dari `last_login_at` dan aktivitas terbaru yang ada) → kartu **Kata sandi** (`Diubah …` hanya bila datanya ada; 3 field; `Perbarui kata sandi`) → kartu **Autentikasi dua faktor** (status `Aktif`/`Nonaktif` B-5; `Konfirmasi kata sandi saat ini`; `Aktifkan 2FA` / `Nonaktifkan 2FA`; `Buat ulang kode`) → kartu kode pemulihan (flash `two_factor_recovery_codes`, `Salin semua`, `Unduh .txt`) → kartu **Aktivitas keamanan** (tabel B-4).
- **State:** kata sandi saat ini salah → `err` di kolom pertama (pesan server `two_factor.password_mismatch`/validasi); 2FA aktif → kartu hijau (ikon `shieldCheck` + teks `Aktif`); aktivitas kosong → `Belum ada aktivitas keamanan tercatat`.
- **Selesai aktivasi:** alur W-UM-06 (F7).
- **USULAN:** daftar sesi web+aplikasi dengan `Keluarkan`, perangkat absen khusus + modal peringatan (G84).

### W-KRY-03 · Aplikasi mobile — **USULAN (G83)**

Rute `/app` tidak ada. **Jangan dibangun** dan jangan tambahkan item sidebar `Aplikasi mobile`. Data pendukung (status wajah, perangkat) ada di model tetapi tanpa halaman.

### W-KRY-04 · 403 ramah untuk karyawan

- **Route:** semua rute di balik `portal` (mis. `GET /payrolls`) → `EnsurePortalAccess` → `errors.portal-mobile-only` (403). **View:** `errors/portal-mobile-only.blade.php` (extends `errors.guest-layout`).
- **Layout:** pita merek `<x-product-mark>` (dari `guest-layout`) → kotak ikon `phone` → judul per modul (langkah 8) → pesan `portal.mobile_only_message` (dengan `:app`) → kartu 2 langkah (`1 Buka aplikasi :app di ponsel Anda`, `2 Ketuk tab {…}`) → tombol `Ke Akun Saya` (ghost) dan `Keluar` (primary, POST `logout`).
- **State:** JSON → 403 JSON (middleware); employee yang sudah keluar → redirect login (auth).
- **Gelap:** token.
- **USULAN / jangan dibangun:** shell employee (sidebar 3 menu) pada halaman 403 — **melanggar** tes `PortalAccessTest` (`assertDontSee('id="notificationToggle"')`); ringkasan nominal "Slip Oktober Rp 8.600.000"; QR (G83/O-F8h-3).

## 7. Potongan kode

**Kode 1 — peta modul 403 (`errors/portal-mobile-only.blade.php`, di atas `@section('content')`):**
```blade
@php
    $app = config('product.name');
    $modules = [
        'payrolls' => [__('Slip gaji Anda ada di aplikasi :app', ['app' => $app]), __('Gaji')],
        'leave-requests' => [__('Pengajuan cuti Anda ada di aplikasi :app', ['app' => $app]), __('Ajukan')],
        'overtimes' => [__('Pengajuan lembur Anda ada di aplikasi :app', ['app' => $app]), __('Ajukan')],
        'reimbursements' => [__('Reimburse Anda ada di aplikasi :app', ['app' => $app]), __('Ajukan')],
        'attendances' => [__('Absensi Anda ada di aplikasi :app', ['app' => $app]), __('Riwayat')],
    ];
    [$title, $tab] = $modules[request()->segment(1)] ?? [__('portal.mobile_only_title', ['app' => $app]), null];
@endphp
```

**Kode 2 — isi halaman:**
```blade
<div class="ln-404 errp">
    <div class="em"><svg class="ic lg"><use href="#i-phone"/></svg></div>
    <h1>{{ $title }}</h1>
    <p>{{ __('portal.mobile_only_message', ['app' => $app]) }}</p>
    @if ($tab)
        <ol class="steps">
            <li class="step"><span class="n">1</span> {{ __('Buka aplikasi :app di ponsel Anda', ['app' => $app]) }}</li>
            <li class="step"><span class="n">2</span> {{ __('Ketuk tab :tab', ['tab' => $tab]) }}</li>
        </ol>
    @endif
    <div class="actions">
        <a class="btn ghost" href="{{ route('settings.account') }}">{{ __('Ke Akun Saya') }}</a>
        <form method="POST" action="{{ route('logout') }}">@csrf
            <button type="submit" class="btn"><svg class="ic sm"><use href="#i-logout"/></svg><span>{{ __('portal.mobile_only_sign_out') }}</span></button>
        </form>
    </div>
</div>
```
(`$title` sudah memakai `__('portal.mobile_only_title', …)`; tidak menulis `__('…'.$var)`.)

**Kode 3 — kartu sambutan employee (`settings/account.blade.php`, di atas form profil):**
```blade
@if (auth()->user()->isEmployee())
<x-ui.card class="welcome">
    <div class="row">
        <span class="ic-b"><svg class="ic"><use href="#i-phone"/></svg></span>
        <div>
            <h3>{{ __('Absen, cuti, dan slip gaji ada di aplikasi :app', ['app' => config('product.name')]) }}</h3>
            <p class="muted">{{ __('Portal web hanya untuk akun dan keamanan. Buka aplikasi di ponsel Anda untuk absen wajah, cuti & izin, lembur, reimburse, dan slip gaji.') }}</p>
        </div>
    </div>
    <div class="chips">
        <x-ui.status tone="n" icon="face">{{ __('Absen wajah') }}</x-ui.status>
        <x-ui.status tone="n" icon="plane">{{ __('Cuti & izin') }}</x-ui.status>
        <x-ui.status tone="n" icon="moonClock">{{ __('Lembur') }}</x-ui.status>
        <x-ui.status tone="n" icon="receipt">{{ __('Reimburse') }}</x-ui.status>
        <x-ui.status tone="n" icon="wallet">{{ __('Slip gaji') }}</x-ui.status>
    </div>
</x-ui.card>
@endif
```

**Kode 4 — kartu data kepegawaian (baca-saja):**
```blade
@if (auth()->user()->isEmployee())
    @if ($user->employee)
        <x-ui.card :title="__('Data kepegawaian')">
            <dl class="dl">
                <div><dt>{{ __('Nama') }}</dt><dd>{{ $user->employee->name }}</dd></div>
                <div><dt>{{ __('Kode karyawan') }}</dt><dd class="num">{{ $user->employee->employee_code }}</dd></div>
                <div><dt>{{ __('Departemen') }}</dt><dd>{{ $user->employee->department?->name ?? '—' }}</dd></div>
                <div><dt>{{ __('Posisi') }}</dt><dd>{{ $user->employee->position?->name ?? '—' }}</dd></div>
                <div><dt>{{ __('Bergabung') }}</dt><dd>{{ $user->employee->join_date?->translatedFormat('d M Y') ?? '—' }}</dd></div>
            </dl>
            <p class="hint">{{ __('Koreksi data kepegawaian dilakukan lewat HRD.') }}</p>
        </x-ui.card>
    @else
        <x-ui.empty icon="user" :title="__('Akun belum tertaut ke data karyawan, hubungi HRD.')" />
    @endif
@endif
```
(VERIFIKASI: `$user->employee` dimuat (`load(['role','employee'])` di `account()`); relasi `department`/`position` bisa memicu query tambahan — tidak apa; `join_date` bertipe tanggal (cast) — bila string, gunakan `\Carbon\Carbon::parse`.)

## 8. Cek lulus

Gate (dari `web\`): [ ] `vendor/bin/pint --test` [ ] `vendor/bin/phpstan analyse --memory-limit=2G --no-progress` [ ] `php artisan test --compact` [ ] `php scripts/check-translations.php lang/en.json app resources/views`.

Grep:
- [ ] `grep -rniE "perseverance|pti\.co\.id|persevarance" resources/views/errors/portal-mobile-only.blade.php resources/views/settings/account.blade.php lang/id/portal.php lang/en/portal.php` → kosong.
- [ ] `grep -rn "Sapa" resources/views/settings/account.blade.php resources/views/errors/portal-mobile-only.blade.php lang/id/portal.php lang/en/portal.php` → kosong (diganti `:app`). (Teks `Sapa` di `layouts/app.blade.php`/`approvals` bukan lingkup F8h.)
- [ ] `grep -rniE "tier [123]|finance" resources/views/settings/account.blade.php resources/views/errors/portal-mobile-only.blade.php` → kosong.
- [ ] `grep -rnE "#[0-9A-Fa-f]{6}\b|E0182D|8B0D1A" resources/views/settings/account.blade.php resources/views/errors/portal-mobile-only.blade.php` → kosong (QR putih di `two-factor-setup.blade.php` dikecualikan).
- [ ] `grep -rn "play.google\|qrcode\|Rp 8" resources/views/settings/account.blade.php resources/views/errors/portal-mobile-only.blade.php` → kosong.
- [ ] `grep -n "@extends" resources/views/errors/portal-mobile-only.blade.php` → `errors.guest-layout`.
- [ ] `git diff --stat -- routes app database` → kosong.

Verifikasi (login employee):
- [ ] `/settings/account` render; sidebar 2 item; kartu sambutan + data kepegawaian; 2FA aktivasi jalan (QR/kode).
- [ ] `/payrolls`, `/leave-requests`, `/overtimes`, `/reimbursements`, `/attendances`, `/employees`, `/dashboard` → 403 ramah dengan judul modul yang benar; tanpa sidebar (`curl` HTML tidak memuat `id="notificationToggle"`).
- [ ] `curl -H "Accept: application/json" …/payrolls` (dengan sesi) → 403 JSON pesan `Akun karyawan tidak diizinkan mengakses modul administratif ini.`

Screenshot terang + gelap (1280 px dan 375 px):
- [ ] W-KRY-01 · [ ] W-KRY-02 (2FA aktif & nonaktif) · [ ] W-KRY-04 (payrolls, leave-requests, default).
- [ ] Status ikon + teks; galat `--dg`.

## 9. Commit

Di `web\` branch `redesign/ui-v2`, tanpa `Co-Authored-By`, tanpa push:
1. `feat(account): employee welcome card, read-only employment data and security anchor` (grup A)
2. `feat(portal): friendly mobile-only 403 with per-module guidance` (grup B)
3. `test(portal): update mobile-only title expectation for product placeholder` (bila terpisah)

## 10. Pitfalls (konkret dari kode)

1. **`PortalAccessTest` mengunci 403 employee tanpa shell**: `assertDontSee('id="notificationToggle"')`. `errors/portal-mobile-only` harus tetap `@extends('errors.guest-layout')`. Jangan "memperbaiki" dengan `layouts.app` (usulan mockup) tanpa keputusan pemilik dan pembaruan tes.
2. **Tes memanggil `__('portal.mobile_only_title')` tanpa parameter.** Bila kunci diberi `:app`, hasil terjemahan tes berisi `:app` mentah sedangkan halaman berisi `HRMS` → gagal. Perbarui tes (langkah 6) — perubahan sengaja, hanya satu baris.
3. **Employee hanya punya izin `view_shared_files`** dan semua rute modul di balik `portal`; menambah tautan di sidebar ke rute lain = 403. Sidebar hanya `Akun Saya` (+ `Keamanan & 2FA` anchor).
4. **`settings.index` (`/settings`) = 403 untuk employee**; tautan `Ringkasan Pengaturan` dan kartu `settings/_nav` untuk employee harus tidak tampil (bagian `_nav` sudah memakai `$can*`; periksa render employee).
5. **Edit profil employee** mengubah `User.name`/`email` (bukan `Employee`). Jangan berpura-pura mengubah data kepegawaian; kartu Data kepegawaian baca-saja.
6. **Nama aplikasi**: kode lama menulis "Sapa" (lang `portal.*`, `account.blade.php` aktivitas `Sesi web atau Sapa mobile`, `approvals`), mockup W-KRY menulis "Sapa PTI", 00 §3 menetapkan produk "HRMS". Gunakan `config('product.name')` di teks yang disentuh F8h; jangan mengganti "Sapa" di file lain (bukan lingkup; catat ke pemilik: O-F8h-1).
7. **Teks aktivitas** `Sesi web atau Sapa mobile` ada di `settings/account.blade.php` baris ±36 dan dikunci tes bila `AccountSettingsTest` memeriksanya — periksa `grep -n "Sapa" tests/Feature/AccountSettingsTest.php` sebelum mengganti; jika terkunci, biarkan teks itu dan catat.
8. **Checker terjemahan**: kunci grup `portal.*` dilewati; kalimat baru (`Ke Akun Saya`, `Ketuk tab :tab`, …) wajib di `lang/en.json`. Teks dengan `:app`/`:tab` memakai placeholder, bukan penggabungan string.
9. **JSON 403** dibuat middleware; jangan menambah kondisi di view untuk JSON.
10. **Anchor `#keamanan`** hanya efektif bila `id="keamanan"` ada di halaman; uji dari sidebar.
11. **Data uji employee**: `RefreshDatabase` tes membuat employee sendiri; jangan mengandalkan seeder untuk tes baru.
12. **Foto/kontak**: tidak ada endpoint (G83); jangan menambah input yang tidak punya route.

## Daftar G baru (F8h) — G83–G86

| ID | Kebutuhan | Dipakai di |
|---|---|---|
| G83 | Halaman `/app` (panduan 3 langkah + status perangkat & wajah baca-saja), QR unduh, tautan Google Play + ukuran/versi aplikasi, ubah nomor HP/email pribadi/kontak darurat/foto dari web | W-KRY-01, W-KRY-03 |
| G84 | Daftar sesi aktif (web + aplikasi) dengan keluarkan per perangkat (token Sanctum), perangkat absen khusus + modal peringatan | W-KRY-02 |
| G85 | Teks 403 per modul dengan ringkasan data pribadi (slip terakhir) — butuh keputusan pemilik soal menampilkan nominal | W-KRY-04 |
| G86 | Render 403 employee di shell employee minimal (3 menu) dengan penyesuaian tes `PortalAccessTest` | W-KRY-04 |

**Keputusan pemilik:** **O-F8h-1** nama aplikasi di teks web: "HRMS" via `config('product.name')` (default) atau tetap "Sapa". **O-F8h-2** data kepegawaian apa yang boleh dilihat employee di web (default: nama, kode, departemen, posisi, tanggal bergabung; tanpa NIK/rekening/gaji). **O-F8h-3** menampilkan ringkasan nominal slip pada 403 (default: tidak).
