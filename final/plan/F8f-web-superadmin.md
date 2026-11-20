# F8f · Web — Super Admin (W-SA-01 … W-SA-14)

Ikuti `00-aturan-dan-cara-kerja.md`. Token `01`. Komponen `02` Bagian B (ID `B-n`, dibuat di F7 — **dipakai, jangan ditulis ulang**). Mockup: `final/web-superadmin.html`. Repo `C:\PROJECT\External\System HR\web\`, branch `redesign/ui-v2`.

## Pembaruan 18 Nov — gap yang kini dibangun

Keputusan pemilik 18 Nov: gap yang dibutuhkan **dibangun** di fase backend (FB) sebelum fase ini. Daftar lengkap: `FB-00-triase-gap.md`.

**Prasyarat backend:** FB-1 (sesi), FB-2b (G24), FB-6a (G62), FB-6b (G66–G75) selesai.

| G | Layar / fallback lama | Kini dibangun penuh | FB |
|---|---|---|---|
| G66 | Dashboard tanpa metrik | Metrik platform, tren, kuota, filter, ekspor (W-SA-01) | FB-6b |
| G67 | Halaman Paket kosong | Katalog paket, `/subscriptions`, tenant mendekati batas (W-SA-02/05) | FB-6b |
| G68 | Status layanan statis | Health, insiden, antrean job (W-SA-13) | FB-6b |
| G69 | Tenant form tunggal | Wizard 5 langkah, detail bertab, modul, validasi kuota, blokir login ditangguhkan (W-SA-03/04) | FB-6b |
| G70 | Pengguna global dasar | Email tersamar + buka beraudit, paksa logout, matikan 2FA (W-SA-06/07) | FB-6b |
| G71 | Peran statis | Matriks, bandingkan, reset default, konfirmasi izin sensitif (W-SA-09/10) | FB-6b |
| G72–G74 | Audit/integrasi/pengaturan dasar | Filter tenant + diff, uji koneksi + rotasi, pengaturan platform (W-SA-11/12/14) | FB-6b |
| G75 | Slot banner kosong di shell F7 | Sambungkan banner pemeliharaan/gangguan ke shell | FB-6b |

**Tetap fallback:** G66 kartu pendapatan, G69 tab Tagihan, G71 peran khusus, G68 uptime eksternal (semua NANTI).

Teks lama di bawah yang berbunyi "jangan dibangun / pakai fallback" untuk G yang BANGUN dianggap digantikan oleh bagian ini; bila ragu, ikuti bagian ini dan `FB-00-triase-gap.md`.

## 1. Tujuan

Menggambar ulang area **penyedia platform SaaS** (role `super_admin`): dashboard platform, tenant (daftar, tambah, ubah), pengguna global, peran & izin, audit trail lintas tenant, integrasi, dan pengaturan platform. Super Admin mengelola **platform, bukan HR harian**: data karyawan/absensi/payroll tenant tidak ditampilkan; hanya agregat dan metadata.

Prinsip: banyak layar mockup W-SA butuh backend yang belum ada (paket/kuota, status layanan, wizard tenant, rotasi kunci, pengaturan platform). **Hanya yang punya route+data sekarang dibangun**; sisanya = USULAN + nomor G (G66–G75). Merek produk "HRMS" via `<x-product-mark>`; satu warna merah; error `--dg`; status ikon + teks.

## 2. Prasyarat

- F7 selesai (11 file `components/ui/*`, `product-mark`). Cek: `ls resources/views/components/ui` (dari `web\`).
- **F8e selesai** (pembagian file `users/*` dan `settings/index`; lihat §4). Bila belum, kerjakan F8e langkah 3–6 dulu atau berhenti dan lapor.
- Branch `redesign/ui-v2`, `git status` bersih, gate baseline dicatat.
- Akun uji: `admin@aranus.local` (super_admin, sandi `password`). Data tenant lebih dari satu: `php artisan db:seed --class=CompanySeeder` (bila belum) — cek `ls database/seeders/CompanySeeder.php`.
- Keputusan terbuka: O-F8f-1, O-F8f-2 (akhir file).

## 3. File wajib dibaca

Mockup `web-superadmin.html` W-SA-01 … 14 (terang+gelap + catatan). `02` B-1…B-13 (+ B-8 drawer, B-9 modal konfirmasi destruktif).

Kode:
- `routes/web.php` baris 475–540 (users, roles, companies, settings), baris 440–452 (audit-logs).
- `app/Http/Controllers/{CompanyController (index 18, create 52, store 58, edit 150, update 158; `ensureSuperAdmin`), UserController, RoleController (index 17, show 26, edit 35, update 42), AuditLogController, SettingController (integrations 650–715, `authorizeSuperAdmin` 526), DashboardController}.php`.
- `app/Models/{Company,Role,Permission,AuditLog}.php`, `app/Policies/{UserPolicy,AuditLogPolicy}.php`.
- Views: `dashboard.blade.php`, `companies/{index,create,edit}.blade.php`, `users/{index,create,show,edit}.blade.php`, `roles/{index,show,edit}.blade.php`, `audit-logs/{index,show}.blade.php`, `settings/{index,integrations}.blade.php`.
- Tes: `tests/Feature/{CompanyManagementTest,IntegrationsSettingsTest,SidebarSubmenuTest,RbacAuthorizationTest,RouteAuthorizationMatrixTest,AuditLogDetailReadableTest,DashboardMetricsTest,I18nLocalizationTest}.php` (+ `ls tests/Feature | grep -iE "role|user|compan"`).

## 4. File boleh diubah / dibuat

**MODIFY** (`web\`): `resources/views/dashboard.blade.php` (hanya titik include), `resources/views/companies/{index,create,edit}.blade.php`, `resources/views/users/{index,create,show,edit}.blade.php` (hanya blok khusus Super Admin di dalam `@if ($isSuperAdmin)`; dasar sudah F8e), `resources/views/roles/{index,show,edit}.blade.php`, `resources/views/audit-logs/{index,show}.blade.php` (hanya elemen khusus Super Admin), `resources/views/settings/{index,integrations}.blade.php`, `resources/css/clean-ui.css`, `lang/en.json`, tes yang ekspektasi teksnya berubah.

**BARU**: `resources/views/dashboard/_platform.blade.php` (W-SA-01), `resources/views/settings/_platform.blade.php` (varian Super Admin `/settings`, W-SA-14 — **hanya kerangka bagian yang punya data**).

**JANGAN diubah**: `routes/*`, semua controller/policy/service/model/migrasi/seeder; aturan `CompanyController::ensureSuperAdmin`; proteksi `RoleController@update` untuk `super_admin` (tidak boleh kehilangan izin kritis); nama field form (`subscription_plan`, `subscription_status`, `is_free_tier`, `max_employees`, `expires_at`, `create_admin`, `admin_*`, `permissions[]`, `description`); blok `sr-only` super_admin di `dashboard.blade.php` baris 38–50 (dipakai tes); teks sidebar yang dikunci tes (`Dashboard Platform`, `Manajemen Tenant & SaaS`, `Perusahaan & Klien`, `Akses & Keamanan Global`, `Manajemen Pengguna`, `Peran & Izin`, `Audit Trail Sistem`, `Integrasi Gateway & API`).

## 5. Langkah bernomor

Satu langkah = satu perubahan; setiap langkah ada **cek:**. Gate penuh sebelum tiap commit.

### Grup A — dashboard platform (W-SA-01)

1. `dashboard.blade.php`: tambahkan percabangan (bila belum dari F8a/F8e) — untuk `super_admin` panggil `@include('dashboard._platform')`; **blok `sr-only` (baris 38–50) tetap di luar percabangan dan tetap dirender**. Role lain tidak berubah. **cek:** `php artisan test --compact --filter="DashboardMetricsTest|I18nLocalizationTest"` hijau.
2. Buat `dashboard/_platform.blade.php` sesuai §6 W-SA-01 hanya dengan data yang ada (`$dashboard['total_users']`, `['total_audit_logs']`, `['total_employees']`) dan tautan ke `companies.index`, `users.index`, `audit-logs.index`, `settings.integrations`. Metrik tenant/uptime/kuota **tidak ditampilkan** (G66). **cek:** login `admin@aranus.local` → render tanpa error; sidebar menu tetap.

> Commit grup A.

### Grup B — tenant (W-SA-02, 03, 04)

3. `companies/index.blade.php` (W-SA-02): kolom sekarang `Perusahaan & Kode | Paket Langganan | Status | Penggunaan Kuota | Admin / Kontak | Aksi`; query `search`, `status`; paginate 15; `$stats` (`total_companies`, `active_companies`, `free_tier_count`, `total_seats`). Restyle B-4 + tile KPI; kolom kuota = batang `.prog` (`employees_count / max_employees`; **kuning `--wr` ≥80%, `--dg` + teks `Penuh` ≥100%**); status = B-5 (`active` ok+check `Aktif`, `trial` info+clock `Uji coba`, `suspended` dg+x `Ditangguhkan`, `expired` n+minus `Berakhir`). Tombol `Tambah tenant` → `companies.create`; baris → `companies.edit` (tidak ada halaman detail). **cek:** `php artisan test --compact --filter=CompanyManagementTest`.
4. `companies/create.blade.php` (W-SA-03): **satu form** (bukan wizard 5 langkah). Susun ke 3 bagian B-7: `Profil perusahaan` (`name*`, `code*`, `email`, `phone`, `address`), `Paket & kuota` (`subscription_plan*`, `subscription_status*`, `is_free_tier`, `max_employees*`, `expires_at`), `Admin pertama` (`create_admin` + `admin_name`, `admin_email`, `admin_password` min 8 — wajib bila `create_admin`). Validasi diverifikasi (§6). Ringkasan biaya, draf otomatis, wizard = G69.
5. `companies/edit.blade.php` (W-SA-04, **sebagian**): form yang sama + (bila view sudah memuat) ringkasan pemakaian. **Tangguhkan** = ubah `subscription_status` ke `suspended` lewat form yang ada; tambahkan modal konfirmasi destruktif B-9 sebelum submit: judul `Tangguhkan tenant?`, pesan `Menangguhkan tenant akan memblokir login seluruh pengguna perusahaan ini.`, **angka dampak hanya bila data ada** (`users_count`), field ketik nama perusahaan (klien: tombol `Tangguhkan` aktif bila input = nama), tombol utama `btn danger`, fokus awal `Batal`. Pulihkan = ubah status ke `active`. Halaman detail tab (Ringkasan/Pengguna/Modul/Tagihan/Log) = G69.

> Commit grup B.

### Grup C — pengguna global (W-SA-06, 07, 08)

6. `users/index.blade.php` (W-SA-06): di dalam `@if ($isSuperAdmin)` tambahkan kolom `Perusahaan` (tenant) bila relasi `company` tersedia di `$users` (**VERIFIKASI** `grep -n "company" app/Http/Controllers/UserController.php resources/views/users/index.blade.php`); kolom `2FA` sudah ada. **Penyamaran email, filter "akun web vs mobile", hitungan "2FA aktif 39 dari 46" = G70 → tidak dibangun.**
7. `users/show.blade.php` + `edit.blade.php` (W-SA-07): dasar F8e. Super Admin tambahan (hanya bila datanya ada): label tenant, daftar peran lengkap (termasuk `super_admin` bila aturan controller mengizinkan). `Paksa logout`, `Nonaktifkan 2FA` dengan alasan, daftar sesi = G70/G62.
8. `users/create.blade.php` (W-SA-08): dasar F8e; pilihan tenant (`company_id`) **hanya bila field itu sudah ada di form sekarang**; jika tidak, jangan menambah. Kartu peran berpenjelasan memakai `$roles` dari controller.

> Commit grup C.

### Grup D — peran & izin (W-SA-09, 10)

9. `roles/index.blade.php` (W-SA-09): kolom sekarang `Label | Slug | Deskripsi | Pengguna | Izin | Aksi` (`$roles` dengan `permissions_count`, `users_count`). Restyle: kartu per peran (nama, slug, deskripsi, hitungan pengguna, progres izin = `permissions_count` ÷ total izin dari `Permission::count()` **hanya bila total tersedia di view**; jika tidak, tampilkan angka saja). `Bandingkan peran` dan "reset ke default" = G71.
10. `roles/edit.blade.php` + `show.blade.php` (W-SA-10): form `description` (≤500) + daftar izin berkelompok (`$groupedPermissions`) sebagai checkbox `permissions[]` (nilai id; validasi `exists:permissions,id`; pesan `Permission yang dipilih tidak valid dalam sistem.`). Matriks modul × aksi dan peringatan "2 izin sensitif" (payroll, data pribadi) = tampilan klien dari **kelompok yang sudah ada**: tampilkan `alert warn` bila peran punya izin `manage_payroll`/`manage_employees` (nama izin dari seeder; jangan menulis daftar lain). Peran `super_admin`: semua dicentang dan **tidak dapat diubah** (controller sudah melindungi; tampilkan `disabled`). **cek:** `php artisan test --compact --filter=RbacAuthorizationTest`.

> Commit grup D.

### Grup E — audit & integrasi & pengaturan (W-SA-11, 12, 14; W-SA-05 & 13 tidak dibangun)

11. `audit-logs/index.blade.php` (W-SA-11): dasar F8d; untuk Super Admin lintas tenant tambahkan kolom `Perusahaan` **hanya bila** `AuditLog` memuat relasi/kolom tenant (VERIFIKASI `grep -n "company" app/Models/AuditLog.php app/Http/Controllers/AuditLogController.php`; bila tidak ada → tidak ditampilkan, G72). Drawer diff (halaman `audit-logs.show` tetap halaman penuh).
12. `settings/integrations.blade.php` (W-SA-12): **data nyata ada** (face service, push/FCM, mobile & token, sinkronisasi, email/SMTP, GitHub update — dari `SettingController@integrations`). Restyle ke kartu per integrasi dengan status ikon + teks (`Terhubung`/`Perlu perhatian`/`Kosong`), kunci **selalu tersamar** (sudah: hanya `has_api_key`/`has_token` boolean — jangan menampilkan nilai). `Uji koneksi`, `Rotasi kunci`, `Uji semua` = G73 → tidak ditampilkan. **cek:** `php artisan test --compact --filter=IntegrationsSettingsTest` (mengunci `Email Keluar (Mail / SMTP)`, `smtp.pti-test.internal`, `Driver LOG`).
13. `settings/index.blade.php` untuk Super Admin (W-SA-14): kerangka **saja**: `@if ($isSuperAdmin) @include('settings._platform') @endif` di atas kartu pengaturan umum. `_platform.blade.php`: kartu `Identitas platform` (nama produk dari `config('product.name')` — **baca-saja**), kartu `Integrasi` (tautan), kartu `Peran & izin`, `Audit trail`. Kebijakan kata sandi, masa token, mode pemeliharaan, retensi log, "Berlaku untuk N tenant" = G74 → **tidak ditampilkan**.
14. **W-SA-05 Paket & kuota** (`/subscriptions`) dan **W-SA-13 Status layanan** (`/system/health`): route tidak ada → **jangan dibangun** dan jangan ditambah ke sidebar (G67, G68). Kartu "Paket" sementara = kolom `Paket Langganan`/`Penggunaan Kuota` di W-SA-02.

> Commit grup E.

### Grup F — bahasa & tes

15. Teks baru → `__()` + `lang/en.json`; `php scripts/check-translations.php lang/en.json app resources/views`.
16. Perbarui tes yang ekspektasi teksnya berubah (hanya teks). Gate penuh.

## 6. Spesifikasi per layar

Role: **hanya `super_admin`** untuk semua layar W-SA, kecuali yang tertulis lain. Akses: `Route::middleware('role:super_admin')` (companies), `role:super_admin` + `permission:manage_roles` (roles), `role:super_admin,company_admin` + `manage_users` (users), `authorizeSuperAdmin` (integrations), `permission:view_audit_logs` (audit). Role lain membuka = 403 halaman F7.

### W-SA-01 · Dashboard platform

- **Route:** `dashboard` · `GET /dashboard` · `DashboardController@index`. **View BARU:** `dashboard/_platform.blade.php` (di-`@include` dari `dashboard.blade.php` bila `super_admin`).
- **Layout:** `x-ui.page-header` (`Selamat pagi, {nama}`; subjudul `{tanggal}`; aksi `Tambah tenant` → `companies.create`) → `.kpis`: `Total pengguna` (`total_users`), `Karyawan terdaftar` (`total_employees`), `Aktivitas sistem` (`total_audit_logs`) → kartu tautan cepat (Perusahaan & Klien, Pengguna, Peran & Izin, Audit Trail, Integrasi).
- **State:** kosong — angka 0 tampil 0; error — tidak berlaku (server-render).
- **USULAN:** tenant aktif/uji coba/ditangguhkan, tren pertumbuhan, pemakaian kuota, status layanan di baris pertama, filter 7 hari/30 hari/12 bulan, pendapatan berulang, tombol `Ekspor` (G66).

### W-SA-02 · Perusahaan & klien

- **Route:** `companies.index` · `GET /companies` · `CompanyController@index` (`search`, `status`). **View:** `companies/index.blade.php`.
- **Layout:** header (`Perusahaan & klien`; subjudul `{total_companies} tenant · {total_seats} kursi`; aksi `Tambah tenant`) → 4 tile (`Total`, `Aktif`, `Uji coba`/free tier, `Kursi`) → toolbar (`Cari nama, kode, atau email`, filter `Status`) → tabel (langkah 3).
- **State:** kosong pencarian → `x-ui.empty` `Tidak ada tenant cocok` + `Hapus filter`; tenant `suspended` tetap tampil.
- **Aksi:** `Ubah` (`companies.edit`).
- **USULAN:** `Ekspor CSV`, pendapatan berulang/bulan (G66/G67).

### W-SA-03 · Tambah tenant

- **Route:** `companies.create` `GET /companies/create`; `companies.store` `POST /companies` · `CompanyController@create/store`. **View:** `companies/create.blade.php`.
- **Layout (B-7):** `← Perusahaan & klien` → header (`Tambah tenant baru`) → bagian 1 `Profil perusahaan`, 2 `Paket & kuota`, 3 `Admin pertama` → `.sticky-act` (`Batal`, `Buat tenant`).
- **Validasi (diverifikasi):** `name` required max 255; `code` required max 50 `alpha_dash` unique `companies,code`; `email` nullable email; `phone` ≤50; `address` ≤1000; `subscription_plan` required max 100; `subscription_status` ∈ `active,trial,suspended,expired`; `is_free_tier` boolean; `max_employees` required integer 1–100000; `expires_at` nullable date; `create_admin` boolean; `admin_name`, `admin_email` (unique `users,email`), `admin_password` (min 8) **wajib bila `create_admin=1`**.
- **State:** galat → `is-invalid`+`err`; email admin sudah dipakai → `err` di bagian 3.
- **USULAN:** wizard 5 langkah, ringkasan biaya, draf otomatis, "kuota lebih kecil dari jumlah karyawan" (G69).

### W-SA-04 · Detail tenant + tangguhkan (sebagian)

- **Route:** `companies.edit` `GET /companies/{company}/edit`; `companies.update` `PUT /companies/{company}`. **Tidak ada** `companies.show`. **View:** `companies/edit.blade.php`.
- **Layout:** `← Perusahaan & klien` → header (monogram, nama, `paket · sejak …`) + aksi `Tangguhkan` (`danger`, membuka modal) → form (langkah 5).
- **State:** tenant ditangguhkan → banner `alert dg` `Tenant ditangguhkan` (ikon + teks) + tombol `Pulihkan` (set `active`).
- **USULAN:** tab Ringkasan/Pengguna/Modul/Tagihan/Log, modul aktif per tenant, peringatan mematikan modul (G69).

### W-SA-05 · Paket & kuota — **USULAN (G67)**

Route `/subscriptions` tidak ada. Jangan dibangun, jangan masuk sidebar.

### W-SA-06 · Pengguna global

- **Route:** `users.index` · `GET /users` (`search`, `role`, `status`) · `UserController@index`. **View:** `users/index.blade.php` (dasar F8e + elemen SA).
- **Layout:** header (`Pengguna`; subjudul jumlah; aksi `Buat pengguna`) → chip peran + hitungan → toolbar → tabel (+ kolom `Perusahaan` untuk SA).
- **State:** kosong → `Tidak ada pengguna` + `Hapus filter`.
- **USULAN:** email tersamar + buka dengan audit, default filter "akun web", "2FA aktif x dari y" (G70).

### W-SA-07 · Detail & edit pengguna

- **Route:** `users.show`, `users.edit`, `users.update`, `users.toggle-status`. **View:** `users/show.blade.php`, `edit.blade.php`.
- **Layout:** header (nama, tenant, dibuat) + `Batal`/`Simpan perubahan` (edit) → kartu `Informasi akun` (field edit) → kartu `Tindakan keamanan` (hanya yang ada: `Nonaktifkan`/`Aktifkan` dengan `data-confirm`).
- **State:** konfirmasi nonaktif → SweetAlert; galat → `err`.
- **USULAN:** paksa logout, matikan 2FA + alasan, sesi aktif (G70/G62).

### W-SA-08 · Buat pengguna

- **Route:** `users.create`, `users.store`. **View:** `users/create.blade.php`. Validasi: lihat F8e langkah 4.
- **Layout:** sesuai F8e W-ADM-03 + (SA) pilihan peran lengkap dari `$roles`.

### W-SA-09 · Peran & izin

- **Route:** `roles.index` `GET /roles`, `roles.show` `GET /roles/{role}` · `RoleController`. **View:** `roles/index.blade.php`, `show.blade.php`. **Role:** `super_admin` + `manage_roles`.
- **Layout:** header (`Peran & izin`; subjudul `{n} peran`) → kartu/baris per peran (langkah 9) → tautan `Lihat`, `Ubah izin`.
- **State:** kosong tidak berlaku (peran bawaan).
- **USULAN:** `Bandingkan peran`, "peran khusus" yang bisa dihapus, reset ke default (G71).

### W-SA-10 · Edit peran

- **Route:** `roles.edit` `GET /roles/{role}/edit`; `roles.update` `PUT /roles/{role}` · `RoleController@edit/update`. **View:** `roles/edit.blade.php`.
- **Layout:** `← Peran & izin` → header (`{label}`; subjudul `{n} pengguna`) + `Simpan` → form `Deskripsi` + izin berkelompok → `alert warn` izin sensitif (langkah 10) → ringkasan perubahan (klien: jumlah dicentang berubah; opsional).
- **Validasi:** `description` nullable ≤500; `permissions` nullable array; `permissions.*` exists. Peran `super_admin`: perlindungan izin kritis di server.
- **State:** konfirmasi saat mengaktifkan izin sensitif = `data-confirm` pada tombol simpan (klien; opsional).

### W-SA-11 · Audit trail sistem

- **Route:** `audit-logs.index` `GET /audit-logs` (`search`, `user_id`, `entity_type`, `action`, `category`, `date_from`, `date_to`), `audit-logs.show` `GET /audit-logs/{auditLog}`. **View:** `audit-logs/index.blade.php`, `show.blade.php` (dasar F8d).
- **Layout:** sama F8d W-PRS-11/12; SA: kolom `Perusahaan` bila ada datanya.
- **State:** kosong → `Tidak ada aktivitas sesuai filter`.
- **USULAN:** drawer diff, lintas tenant dengan filter tenant, retensi (G72).

### W-SA-12 · Integrasi & API

- **Route:** `settings.integrations` · `GET /settings/integrations` · `SettingController@integrations` (`authorizeSuperAdmin`). **View:** `settings/integrations.blade.php`.
- **Layout:** header (`Integrasi & API`; subjudul `{n} integrasi`) → kartu per integrasi: **Face service** (`total/approved/pending` registrasi, `threshold`, `timeout`, `has_api_key`), **Notifikasi push/FCM** (`configured`, `channel`, `users_with_token`, `employees_with_token`), **Aplikasi mobile & token** (`tokens_total`, `tokens_used`), **Sinkronisasi** (`total/success/failed`), **Email keluar** (`driver`, `host`, `port`, `encryption`, `from_address`, `is_live_smtp`), **Pembaruan aplikasi (GitHub)** (`github_repo`, `github_has_token`). Status per kartu = B-5 ikon + teks.
- **State:** layanan belum dikonfigurasi → `Kosong`/`Belum dikonfigurasi` (teks kode); kunci tersamar.
- **USULAN:** `Uji koneksi`, rotasi kunci dengan masa tenggang, `Uji semua`, uptime/latensi (G73).

### W-SA-13 · Status layanan — **USULAN (G68)**

Route `/system/health` tidak ada. Jangan dibangun.

### W-SA-14 · Pengaturan platform

- **Route:** `settings.index` · `GET /settings` · `SettingController@index`. **View:** `settings/index.blade.php` + `settings/_platform.blade.php` (BARU, kerangka).
- **Layout:** header (`Pengaturan platform`; subjudul `Berlaku untuk semua tenant.`) → kartu `Identitas platform` (nama produk baca-saja dari `config('product.name')`; **tidak ada** form unggah logo), kartu pintasan (Integrasi, Peran & Izin, Audit Trail, Perusahaan & Klien) → di bawahnya kartu pengaturan umum yang sudah ada.
- **USULAN:** kebijakan kata sandi, masa token, mode pemeliharaan (+ terjadwal), retensi log, "terakhir diubah oleh …" (G74).

## 7. Potongan kode

**Kode 1 — kolom kuota tenant:**
```blade
@php $used = (int) $comp->employees_count; $max = max(1, (int) $comp->max_employees); $pct = min(100, (int) round($used / $max * 100)); @endphp
<div class="prog"><i style="width: {{ $pct }}%; background: {{ $pct >= 100 ? 'var(--dg)' : ($pct >= 80 ? 'var(--wr)' : 'var(--ok)') }}"></i></div>
<small class="num">{{ $used }}/{{ $comp->max_employees }}</small>
@if ($pct >= 100)<x-ui.status tone="dg" icon="alert">{{ __('Penuh') }}</x-ui.status>@endif
```

**Kode 2 — status langganan (ikon + teks):**
```blade
@php $st = ['active' => ['ok', 'check', __('Aktif')], 'trial' => ['info', 'clock', __('Uji coba')], 'suspended' => ['dg', 'x', __('Ditangguhkan')], 'expired' => ['n', 'minus', __('Berakhir')]][$comp->subscription_status] ?? ['n', 'minus', $comp->subscription_status]; @endphp
<x-ui.status :tone="$st[0]" :icon="$st[1]">{{ $st[2] }}</x-ui.status>
```

**Kode 3 — modal tangguhkan (ketik nama):**
```blade
<x-ui.modal id="suspendModal" :title="__('Tangguhkan tenant?')" :subtitle="__('Menangguhkan tenant akan memblokir login seluruh pengguna perusahaan ini.')">
    <label class="fld"><span>{{ __('Ketik nama perusahaan untuk konfirmasi') }}</span>
        <div class="inp"><input id="suspendConfirm" type="text" autocomplete="off" placeholder="{{ $company->name }}"></div></label>
    <x-slot:footer>
        <button type="button" class="btn ghost" data-drawer-close autofocus>{{ __('Batal') }}</button>
        <button type="button" class="btn danger" id="suspendGo" disabled>{{ __('Tangguhkan') }}</button>
    </x-slot:footer>
</x-ui.modal>
<script>
(function(){ var i = document.getElementById('suspendConfirm'), b = document.getElementById('suspendGo'), name = @json($company->name);
  i.addEventListener('input', function(){ b.disabled = i.value.trim() !== name; });
  b.addEventListener('click', function(){ document.querySelector('[name=subscription_status]').value = 'suspended'; document.getElementById('companyForm').submit(); }); })();
</script>
```
(VERIFIKASI: id form pada `companies/edit.blade.php` — ganti `companyForm` dengan id yang ada; bila form tak ber-id, beri id tanpa mengubah `name` field. Pemicu modal: `<button data-drawer-open="suspendModal">`.)

**Kode 4 — peringatan izin sensitif (peran Management):**
```blade
@php $sensitive = collect($assignedPermissionIds)->isNotEmpty() && $groupedPermissions->flatten()->whereIn('name', ['manage_payroll', 'manage_employees'])->whereIn('id', $assignedPermissionIds)->isNotEmpty(); @endphp
@if ($sensitive)
<div class="alert warn" role="note"><svg class="ic sm"><use href="#i-alert"/></svg><span>{{ __('Izin sensitif aktif: Payroll dan Data pribadi karyawan berisi gaji, NIK, dan rekening. Berikan hanya bila peran memang memprosesnya.') }}</span></div>
@endif
```
(VERIFIKASI struktur `$groupedPermissions` di `RoleController::groupPermissions` — bisa berupa array kelompok→koleksi; sesuaikan `flatten` agar benar; jangan mengubah controller.)

## 8. Cek lulus

Gate (dari `web\`): [ ] `vendor/bin/pint --test` [ ] `vendor/bin/phpstan analyse --memory-limit=2G --no-progress` [ ] `php artisan test --compact` [ ] `php scripts/check-translations.php lang/en.json app resources/views`.

Grep:
- [ ] `grep -rniE "tier [123]|tier 1|finance|persetujuan atasan" resources/views/companies resources/views/roles resources/views/dashboard resources/views/settings/integrations.blade.php` → kosong. (**Catatan:** kata "Free Tier"/`Free Tier (Uji Coba)` di `companies/*` adalah **nama paket langganan**, bukan tier persetujuan; jangan dihapus.)
- [ ] `grep -rnE "#[0-9A-Fa-f]{6}\b|E0182D|8B0D1A" resources/views/companies resources/views/roles resources/views/dashboard resources/views/settings/integrations.blade.php` → kosong.
- [ ] `grep -rniE "pti\.co\.id" resources/views/companies resources/views/roles resources/views/dashboard resources/views/settings/integrations.blade.php` → kosong (contoh `smtp.pti-test.internal` hanya di tes).
- [ ] `grep -rn "subscriptions\|system/health" resources routes app` → kosong.
- [ ] `grep -rn "Dashboard Platform\|Manajemen Tenant & SaaS\|Perusahaan & Klien\|Akses & Keamanan Global\|Peran & Izin\|Audit Trail Sistem\|Integrasi Gateway & API" resources/views/components/sidebar.blade.php` → tetap ada.
- [ ] `git diff --stat -- routes app database` → kosong.

Screenshot terang + gelap (1280 px), akun `admin@aranus.local`:
- [ ] W-SA-01 · [ ] W-SA-02 (berisi; kosong cari; tenant kuota ≥80% dan ≥100%) · [ ] W-SA-03 (galat validasi, `create_admin` aktif) · [ ] W-SA-04 (modal tangguhkan; tenant ditangguhkan) · [ ] W-SA-06 · [ ] W-SA-07 · [ ] W-SA-08 · [ ] W-SA-09 · [ ] W-SA-10 (peran Management + peringatan sensitif; peran super_admin terkunci) · [ ] W-SA-11 · [ ] W-SA-12 · [ ] W-SA-14.
- [ ] `hrd@aranus.local` membuka `/companies`, `/roles`, `/settings/integrations` → 403 F7. [ ] company_admin membuka `/companies` → 403 F7.
- [ ] Status ikon + teks; Tangguhkan/Hapus memakai `--dg`; merah produk hanya aksi utama/menu aktif.

## 9. Commit

Di `web\` branch `redesign/ui-v2`, tanpa `Co-Authored-By`, tanpa push:
1. `feat(platform): super admin dashboard on new components` (grup A)
2. `feat(tenants): restyle tenant list, create and edit with suspend confirmation` (grup B)
3. `feat(users): super admin additions on user list and detail` (grup C)
4. `feat(roles): restyle role list and permission editor` (grup D)
5. `feat(platform): restyle audit trail, integrations and platform settings shell` (grup E)
6. `test(ui): update expectations for restyled platform screens` (grup F)

## 10. Pitfalls (konkret dari kode)

1. **Tidak ada `companies.show`.** `CompanyController` hanya `index/create/store/edit/update`. Detail tenant mockup (W-SA-04) = halaman edit. Jangan membuat route.
2. **`SidebarSubmenuTest`** mengunci sidebar Super Admin (label di §4 JANGAN) dan `assertDontSee('Pendaftaran Wajah')`, `assertDontSee('data-nx="pengaturan"')`. Jangan menambah item sidebar (Paket & Kuota, Status Layanan).
3. **Blok `sr-only` super_admin di `dashboard.blade.php`** (`Total User`, `Total Users`, `Aktivitas Sistem`, `System Activities`, tautan `Kelola Pengguna`, `Audit Log`) diuji `I18nLocalizationTest`/`DashboardMetricsTest` — harus tetap dirender walau tampilan visual berbeda.
4. **`CompanyManagementTest`** mengunci teks/perilaku form (`Free Tier (Uji Coba)`, checkbox `is_free_tier`, validasi admin awal). Jangan mengganti nilai `<option>` `subscription_plan`.
5. **Role `super_admin` terlindungi** (`RoleController@update` menolak pencabutan izin kritis). Di UI tampilkan terkunci; jangan hanya mengandalkan `disabled` (server tetap penjaga).
6. **Peran eksklusif PTI** (`Role::PTI_EXCLUSIVE_ROLES`: ceo, rd_leader, taiwan_account) disaring per tenant di `UserController`; daftar peran di form pengguna datang dari controller — jangan hard-code.
7. **Integrasi**: nilai rahasia **tidak pernah** dikirim ke view (hanya boolean `has_api_key`, `github_has_token`); jangan menambahkan tampilan nilai kunci. `IntegrationsSettingsTest` mengunci `smtp.pti-test.internal` & `Driver LOG` (data tes) — jangan mengganti teks label `Email Keluar (Mail / SMTP)`.
8. **Audit lintas tenant**: `AuditLogPolicy::viewAny` mengizinkan super_admin atau `view_audit_logs`; jangan menambah kolom tenant bila model tidak punya data (menghasilkan N+1/kolom kosong).
9. **Penyamaran email** (W-SA-06) membutuhkan jejak audit "buka email" — jangan menyamarkan email di UI tanpa fitur pembukaan (pengguna tidak bisa membaca email sama sekali) → ditunda (G70).
10. **Tombol `Tangguhkan`** hanya mengubah `subscription_status`; apakah login pengguna benar-benar diblokir adalah perilaku backend — **VERIFIKASI** `grep -rn "suspended" app` sebelum menulis klaim "login diblokir" di modal; bila tidak ada, ubah pesan menjadi `Status tenant diubah menjadi Ditangguhkan.`
11. **SweetAlert/`data-confirm`** dipakai nonaktifkan pengguna; modal tangguhkan memakai komponen B-9 (bukan SweetAlert) — keduanya boleh, jangan mencampur pada tombol yang sama.
12. **Checker terjemahan**: kunci grup `users.*`, `roles.*`, `companies.*` (bila ada) dilewati; kalimat bebas wajib di `lang/en.json`; `__('Free Tier (Uji Coba)')` sudah ada di JSON.
13. **Hex**: `companies/*.blade.php` dan `roles/*.blade.php` lama dapat memuat warna literal; ganti token. Warna ikon tile pastel `--tile1..4`.
14. **Peta/JS lain**: tidak ada di F8f; jangan menyentuh `resources/js/*` selain bila perlu `data-drawer-*` (sudah F7).

## Daftar G baru (F8f) — G66–G75

| ID | Kebutuhan | Dipakai di |
|---|---|---|
| G66 | Metrik platform di dashboard: tenant aktif/uji coba/ditangguhkan, tren pertumbuhan, pemakaian kuota, pendapatan berulang, status layanan, filter periode, ekspor | W-SA-01 |
| G67 | Paket & kuota: model paket, katalog, halaman `/subscriptions`, tenant mendekati batas, ubah batas default | W-SA-05, W-SA-02 |
| G68 | Status layanan: endpoint health, uptime 30 hari per layanan, insiden, antrean job, banner gangguan | W-SA-13, W-SA-01 |
| G69 | Tenant: wizard 5 langkah + draf, halaman detail bertab (Ringkasan/Pengguna/Modul/Tagihan/Log), modul aktif per tenant, ringkasan biaya, validasi kuota vs jumlah karyawan, blokir login tenant ditangguhkan (verifikasi) | W-SA-03/04 |
| G70 | Pengguna global: email tersamar + buka dengan audit, filter akun web/mobile, statistik 2FA, kolom tenant, paksa logout, matikan 2FA + alasan, sesi aktif | W-SA-06/07 |
| G71 | Peran & izin: matriks modul × aksi, bandingkan peran, atur ulang ke default, peran khusus, konfirmasi izin sensitif | W-SA-09/10 |
| G72 | Audit trail lintas tenant: kolom/filter tenant, drawer diff, retensi 365 hari | W-SA-11 |
| G73 | Integrasi: uji koneksi per layanan, uji semua, rotasi kunci dengan masa tenggang, cek otomatis 60 detik, latensi | W-SA-12 |
| G74 | Pengaturan platform: identitas platform (nama/logo/email), kebijakan kata sandi, masa token, mode pemeliharaan (+terjadwal), retensi log, "terakhir diubah oleh" | W-SA-14 |
| G75 | Banner pemeliharaan/gangguan untuk tenant (dari G68/G74) | shell (F7) |

**Keputusan pemilik:** **O-F8f-1** nama tombol "Tangguhkan" cukup mengubah status (default) atau perlu pemblokiran login yang terverifikasi (G69). **O-F8f-2** apakah halaman Paket & Kuota / Status Layanan diprioritaskan (butuh backend; default: tidak dibangun, tidak ada di sidebar).
