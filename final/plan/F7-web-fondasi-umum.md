# F7 · Web — Fondasi & layar umum (W-UM-01 … W-UM-10 + app shell)

Ikuti `00-aturan-dan-cara-kerja.md` (aturan, gate, git, format laporan — tidak boleh dilanggar). Token: `01-token-desain.md`. Komponen: `02-komponen.md` Bagian B (ID `B-1 … B-15`). **Skeleton kode komponen ada di 02 — di file ini hanya DIRUJUK (`B-n`), jangan dikarang ulang, salin dari 02.** Mockup: `final/umum.html`, shell di `final/assets/hr.js` (`buildSide`, `buildBar`, objek `NAV`) dan `final/_PANDUAN.md` (kunci menu per role).

Repo: `C:\PROJECT\External\System HR\web\`, branch `redesign/ui-v2`. Semua path di bawah relatif ke folder itu kecuali ditulis lengkap.

---

## Pembaruan 18 Nov — gap yang kini dibangun

Keputusan pemilik 18 Nov: gap yang dibutuhkan **dibangun** di fase backend (FB) sebelum fase ini. Daftar lengkap: `FB-00-triase-gap.md`.

**Prasyarat backend:** FB-1 (G6, G16, G17, G18, G19, G20) selesai. Banner G75 baru tersambung di F8f/FB-6b; slot banner di shell dibiarkan tersembunyi.

| G | Layar / fallback lama | Kini dibangun penuh | FB |
|---|---|---|---|
| G16 | Hanya id/en | ~~Pemilih bahasa 中文~~ **TOLAK** (pemilik 18 Nov: hanya ID & EN); bahasa tersimpan per akun lewat G18 | FB-1 |
| G17 | Pesan lupa sandi/reset lama; tanpa sisa percobaan | Pesan netral, layar tautan kedaluwarsa, sisa percobaan dari server (W-UM-02/03/04) | FB-1 |
| G18 | Akun tanpa foto/sesi | Foto profil, sesi perangkat + keluarkan, bahasa, preferensi notifikasi (W-UM-07) | FB-1 |
| G19 | Tombol Google Play disembunyikan | Tampil dari konfigurasi bila URL diisi (W-UM-01) | FB-1 |
| G20 | Error tanpa kode | ID insiden + kontak dukungan (W-UM-08) | FB-1 |
| G6 | Chip perusahaan manual | Dari info tenant | FB-1 |

**Tetap fallback:** G17 sub-item pesan "akun nonaktif" (TOLAK).

Teks lama di bawah yang berbunyi "jangan dibangun / pakai fallback" untuk G yang BANGUN dianggap digantikan oleh bagian ini; bila ragu, ikuti bagian ini dan `FB-00-triase-gap.md`.

## 1. Tujuan

Meletakkan fondasi web yang dipakai SEMUA fase F8a–F8h:

1. Komponen UI web B-2 … B-13 (Blade anonim `<x-ui.*>` + CSS "Redesign v2" + JS drawer/modal) — dibuat SEKALI di fase ini.
2. App shell (B-1): baris produk "HRMS" + blok perusahaan (tenant) + menu per role + topbar. Menu **label dan izin per role TIDAK diubah** (tes mengunci); hanya tampilan.
3. Layout autentikasi dua kolom (B-14) dan layar W-UM-01 … W-UM-06: login, login gagal/terkunci, lupa sandi, reset sandi, tantangan 2FA, aktivasi 2FA.
4. W-UM-07 pengaturan akun, W-UM-08 halaman galat (403/404/419/500/503 + 429 baru), W-UM-09 skeleton, W-UM-10 pola umum (toast/konfirmasi/offline/hasil kosong).

Aturan keputusan final yang berlaku di fase ini (00 §3): layar **sebelum login netral** — merek "HRMS" + glyph dua lingkaran, **tanpa** logo/nama PTI, tanpa domain `pti.co.id`, tanpa data apa pun (bahkan contoh), tanpa angka/jam/status. Satu warna produk merah (`--pr`/`--brand-*`). Error memakai `--dg` (bukan merah produk), selalu ikon + teks. Font Plus Jakarta Sans sudah ditangani 02/01 (F1) — jangan mengubah `font-family` lagi.

## 2. Prasyarat

- F1 selesai (token merah baru, `--dg`, font). Cek (dari `web\`):
  ```bash
  grep -c "BE1E2D" resources/css/app.css            # harus >= 1
  grep -c "E0182D" resources/css/app.css            # harus 0 (sisa hanya di resources/js/app.js baris ±169, diperbaiki di langkah 12)
  grep -n "Plus Jakarta Sans" resources/css/app.css # harus ada
  ```
  Bila salah satu gagal → **berhenti**, lapor "F1 belum selesai".
- `git -C "C:/PROJECT/External/System HR/web" status` bersih; branch `redesign/ui-v2` (lihat 00 §4 untuk perintah membuat branch).
- Gate baseline dicatat (00 §5). Kegagalan bawaan: `test_preview_valid_xlsx_file` (tanpa ext-zip).
- Keputusan terbuka yang menyentuh fase ini: **K2** (nama produk final): tetap "HRMS". **G16** TOLAK (pemilik 18 Nov: bahasa hanya ID & EN) → pemilih bahasa hanya `ID`/`EN`; mockup masih menampilkan pilihan ketiga — abaikan (§6 W-UM-01). Tidak ada keputusan lain yang memblokir.

## 3. File wajib dibaca

Mockup `umum.html` W-UM-01 … W-UM-10 (terang + gelap; baca juga paragraf "Kenapa begini / State / Beda role / Dari kode"). `02-komponen.md` B-1 … B-15 + Bagian C (JANGAN). `01-token-desain.md` §8 (CSS web) dan §10 (grep hex lama).

Kode (baca baris yang disebut saja):
- `resources/views/layouts/app.blade.php` (884 baris): `<style>` baris 22–90; sprite ikon baris 96–155; topbar baris 165–383; `<main>` baris 385–402; skrip inline setelah 406.
- `resources/views/components/sidebar.blade.php` (722 baris): `@php` baris 1–83 (izin/badge — **jangan ubah**), `<aside>` baris 85–… , blok akun di dasar baris ±700–722.
- `resources/views/components/command-palette.blade.php` (56 baris; hanya pakai, jangan ubah logika).
- `resources/views/layouts/auth.blade.php` (256 baris), `auth/login.blade.php`, `auth/forgot-password.blade.php`, `auth/reset-password.blade.php`, `auth/two-factor-challenge.blade.php`.
- `resources/views/errors/{403,404,419,500,503,guest-layout,portal-mobile-only}.blade.php`.
- `resources/views/settings/account.blade.php` (405 baris), `settings/two-factor-setup.blade.php` (60 baris).
- Controller (hanya BACA): `app/Http/Controllers/Auth/LoginController.php`, `Auth/PasswordResetController.php`, `SettingController.php` (method `account` baris 716, `updateTwoFactor` 771, `showTwoFactorSetup` 804, `confirmTwoFactor` 822, `regenerateRecoveryCodes` 861, `updateProfile` 59, `updatePassword` 102), `LocaleController.php`, `app/Http/Middleware/{EnsurePortalAccess,SetLocaleMiddleware}.php`, `bootstrap/app.php` (rate limiter `login`).
- Tes yang menyentuh area ini: `tests/Feature/{LoginViewTest,AppShellLayoutTest,SidebarSubmenuTest,SidebarLeaveOvertimeMenuTest,ScheduleSettingsAndErrorPagesTest,PortalAccessTest,TwoFactorAuthenticationTest,AccountSettingsTest,PasswordResetTest,LocalizationTest,I18nLocalizationTest}.php`.
- `scripts/check-translations.php` (cara kerja: setiap `__('kalimat')` harus ada kuncinya di `lang/en.json`; kunci grup `file.key` dilewati; **kunci dengan variabel `$` di dalam literal gagal**).

## 4. File boleh diubah / dibuat

Path dasar `C:\PROJECT\External\System HR\web\`.

**MODIFY**
- `resources/css/clean-ui.css` — tambah blok `/* ===== Redesign v2 ===== */` di AKHIR (isi dari 02 B-1…B-14; aturan lama jangan dihapus).
- `resources/css/app.css` — hanya blok modal ±1394–1450 dan toast/swal ±2161–2430 sesuai 02 B-9/B-13.
- `resources/js/app.js` — tambah skrip drawer/modal di AKHIR file (02 B-8); ganti fallback `#E0182D` → `#BE1E2D` baris ±169. Logika lain **tidak diubah**.
- `resources/views/layouts/app.blade.php`, `components/sidebar.blade.php` (hanya HTML di bawah `@php`; lihat §5), `layouts/auth.blade.php`, `auth/{login,forgot-password,reset-password,two-factor-challenge}.blade.php`.
- `resources/views/errors/{403,404,419,500,503,guest-layout,portal-mobile-only}.blade.php`.
- `resources/views/settings/{account,two-factor-setup}.blade.php`.
- `lang/en.json` — kunci baru (urut alfabet seperti isi sekarang).
- `lang/id/common.php` dan `lang/en/common.php` — TIDAK diubah (lihat pitfall 3).
- Tes: `tests/Feature/LoginViewTest.php` (ekspektasi teks), `tests/Feature/ScheduleSettingsAndErrorPagesTest.php` (hanya bila teks galat berubah).

**BARU**
- `config/product.php` (satu sumber nama produk, lihat §7 kode 1).
- `resources/views/components/product-mark.blade.php` (02 B-1).
- `resources/views/components/ui/{page-header,card,data-table,status,button,field,drawer,modal,tabs,empty,kpi}.blade.php` (02 B-2…B-12; `kpi` di 02 B-3).
- `resources/views/errors/429.blade.php` (halaman "Masuk dikunci sementara").
- `tests/Feature/AuthShellNeutralityTest.php` (tes baru: layar pra-login netral, §8).

**JANGAN diubah**
- `routes/*`, semua controller, `app/Policies/*`, `app/Services/*`, `app/Http/Middleware/*`, `bootstrap/app.php`.
- Bagian `@php` di `sidebar.blade.php` (baris 1–83) dan SEMUA kondisi `@if/@elseif` per role di sidebar.
- Id/kelas yang dicari skrip & tes: `appSidebar`, `sidebarToggle`, `sidebarBackdrop`, `mobileMenuBtn`, `notificationToggle`, `notificationDropdown`, `<header class="topbar">` (string persis), `<div class="main-panel">`, `class="lang-switcher"`, `class="profile-menu"`, `data-nx="…"`, `nx op`, `data-nav="…"`, kelas `ln-404`.
- Label menu & judul grup di sidebar (tes mengunci: lihat pitfall 1).
- `public/images/*`, `public/videos/*` (jangan dihapus; hanya tidak dipakai di layar pra-login).
- Fitur lain: face-service, mobile, `app/Models/*`, migrasi.

## 5. Langkah bernomor

Satu langkah = satu perubahan kecil. Setiap langkah punya **cek:**. Gate penuh sebelum tiap commit.

### Grup A — fondasi CSS, ikon, komponen (B-2 … B-13)

1. Tambah ikon sprite yang belum ada ke `layouts/app.blade.php` (di dalam `<svg … style="display:none">` baris ±96–155), mengikuti 02 pembuka Bagian B: `folder, chart, key, plane, moonClock, layers, plug, activity, package, shieldCheck, translate, moreV, history, calCheck, fileText, tree, trend, alertC, refresh, minus`. Sebelum menambah satu id, cek belum ada: `grep -c 'id="i-refresh"' resources/views/layouts/app.blade.php` (0 = tambahkan; ≥1 = lewati). Ambil path dari `ui-redesign-audit/final/assets/hr.js` objek `I`. **cek:** `grep -o 'id="i-[a-zA-Z-]*"' resources/views/layouts/app.blade.php | sort | uniq -d` → kosong (tidak ada id ganda).
2. Salin CSS "Redesign v2" dari 02 B-1 (blok `/* ===== Redesign v2 ===== */`), B-2, B-3 (+ `.kpi`), B-4, B-5, B-6, B-7, B-8 (drawer), B-9 (modal), B-10, B-11, B-12 ke AKHIR `resources/css/clean-ui.css`. **Jangan menulis hex** (kecuali 3 variabel toast di B-13). **cek:** `npm run build` selesai tanpa galat; `grep -c "Redesign v2" resources/css/clean-ui.css` = 1.
3. Buat 11 file komponen `resources/views/components/ui/*.blade.php` (daftar §4) — **salin skeleton Blade persis dari 02 B-2 … B-12**. `kpi.blade.php`: props `tone, label, value, suffix, icon, delta, deltaTone` dengan markup `.kpi` dari 02 B-3 (`<div class="kpi {{ $tone }}"><div class="h"><span>{{ $label }}</span><span class="ic-b"><svg class="ic sm"><use href="#i-{{ $icon }}"/></svg></span></div><div class="v">{{ $value }}@isset($suffix)<small>{{ $suffix }}</small>@endisset</div>{{ $slot }}</div>`). **cek:** `php artisan view:cache` tanpa galat; lalu `php artisan view:clear`.
4. Tambah skrip drawer/modal dari 02 B-8 di AKHIR `resources/js/app.js` (bungkus IIFE persis seperti 02). Ganti `swalToken('--pr', '#E0182D')` → `'#BE1E2D'` (baris ±169). **cek:** `grep -n "E0182D" resources/js/app.js` → kosong; `npm run build` hijau.
5. Restyle modal lama dan toast Swal sesuai 02 B-9 (kartu `.modal-card`) dan B-13 (toast): edit blok CSS di `resources/css/app.css` (cari dengan `grep -n "modal-card\|swal2-toast\|pti-toast" resources/css/app.css`). Logika JS toast **tidak diubah**. **cek:** buka halaman mana pun yang memanggil `Toast.fire` (mis. simpan profil di `/settings/account`) → toast bergaya baru, terang & gelap.

> Commit grup A (pesan di §9). Gate penuh.

### Grup B — app shell (B-1)

6. Buat `config/product.php` (kode 1) dan `components/product-mark.blade.php` (kode 2). **cek:** `php artisan tinker --execute="echo config('product.name');"` → `HRMS`.
7. `layouts/app.blade.php`:
   a. `<title>`: ganti `{{ __('common.app_name') }}` menjadi `{{ config('product.name') }}`.
   b. Hapus dua aturan lama di `<style>` shell: `.topbar::before { … }` dan ganti `.topbar { … min-height: 68px; background: var(--surface); }` dengan `.topbar { position: sticky; top: 0; z-index: 35; }` (CSS lain dari B-1 sudah menata). Pertahankan semua aturan `.sidebar`/`.app.mini`/`.sidebar-backdrop`.
   c. Topbar: **string `<header class="topbar">` dan semua `id` tetap**. Tombol "+ Buat" (`#newBtn`, `#newMenu`) dibungkus kondisi per role sesuai §6 shell (tabel "Tombol buat"). Remah roti, tombol bahasa, tombol tema, lonceng: hanya kelas (B-1 `.ib`).
   d. Hapus `<p class="topbar-welcome">` yang memuat `common.company_name` dari `div.page-heading` (elemen tersembunyi; teksnya memuat nama PTI). Ganti isinya `{{ config('product.name') }}`.
   **cek:** `grep -n "common.company_name\|common.app_name" resources/views/layouts/app.blade.php` → kosong; `php artisan test --compact --filter=AppShellLayoutTest` hijau.
8. `components/sidebar.blade.php` — hanya HTML di bawah `@php` (baris ≥85):
   a. Ganti blok `<a class="ws">…</a>` (baris ±85–93) dengan `<x-product-mark class="prod" />` + blok perusahaan baru (skeleton 02 B-1). Hitung di `@php` ATAS **tanpa menyentuh variabel yang sudah ada**: tambahkan DI BARIS PALING BAWAH blok `@php` (sebelum `@endphp`) dua variabel baru: `$tenantName = $isSuperAdmin ? __('Platform SaaS') : ($user?->company?->name ?? __('common.company_name'));` dan `$tenantInitials = str($tenantName)->substr(0, 2)->upper();` (ini penambahan, bukan perubahan logika izin).
   b. Logo tenant: Model `Company` **tidak punya kolom logo** (cek `app/Models/Company.php` `$fillable`), jadi **selalu pakai monogram** `$tenantInitials` di atas `var(--pr)`. Jangan memakai `asset('images/logo-mark.png')` (itu logo PTI). Ikon `i-ud` (ganti perusahaan) **dihapus** (satu perusahaan per akun saat ini).
   c. Sub baris blok perusahaan: `$isSuperAdmin ? __('Penyedia platform') : $roleLabel`.
   d. Tag `Baca saja` untuk Taiwan di blok akun bawah (`.me`): di dalam `<div class="t">` setelah `<small>`, tambahkan `@if ($isTaiwan)<span class="tag ro">{{ __('Baca saja') }}</span>@endif` + CSS `.tag.ro{font-size:10px;font-weight:700;padding:2px 6px;border-radius:5px;background:var(--ins);color:var(--in)}`.
   e. Cabang employee: lihat langkah 9. Cabang lain: **tidak diubah** (hanya kelas ikon bila perlu).
   **cek:** `php artisan test --compact --filter="SidebarSubmenuTest|SidebarLeaveOvertimeMenuTest|AppShellLayoutTest"` hijau; `grep -n "logo-mark.png\|Logo Perseverance" resources/views/components/sidebar.blade.php` → kosong.
9. Sidebar employee (kode: `@elseif ($isEmployee)` ±baris 613–643): employee hanya bisa membuka `/settings/account` (middleware `portal` memblokir sisanya; `routes/web.php` baris `withoutMiddleware('portal')`). Ganti isi cabang employee menjadi **satu** tautan `Akun Saya` (`route('settings.account')`, ikon `#i-user`) — hapus tautan Presensi/Cuti/Lembur/Reimburse/Pengumuman/Dokumen (semuanya 403). Di bagian bawah sidebar (baris ±550–562, tautan `Notifikasi` dan `Bantuan`): bungkus dengan `@unless ($isEmployee) … @endunless` (rutenya juga di balik `portal`). Menu mockup "Keamanan & 2FA" dan "Aplikasi mobile" menunggu F8h (anchor `#keamanan` dan rute `/app` = G83). **cek:** login sebagai employee (lihat 00 §6, buat lewat tinker bila perlu) → sidebar hanya `Akun Saya`; `php artisan test --compact --filter=PortalAccessTest` hijau.
10. Menu per role: **jangan mengganti label**. Yang boleh: urutan kelas ikon sama dengan mockup (B-1 tabel menu per role). Tabel pemetaan "mockup ↔ kode" ada di §6 (bagian SHELL). Item mockup yang **tidak punya rute** (Paket & Kuota `/subscriptions`, Status Layanan `/system/health`, Aplikasi mobile `/app`, Koreksi absen `/attendances/corrections`) **tidak ditambahkan** (G67, G68, G83, G31). **cek:** `grep -c "subscriptions\|system/health" resources/views/components/sidebar.blade.php` → 0.
11. Taiwan — banner "Mode baca saja": di `layouts/app.blade.php` tepat sebelum `@yield('content')` (di dalam `<main>`) tambahkan:
   ```blade
   @if (auth()->user()?->isReadOnlyViewer())
       <div class="alert info" role="status"><svg class="ic sm"><use href="#i-eye"/></svg>
           <div><b>{{ __('Mode baca saja') }}</b> · {{ __('Data ini dipantau kantor pusat; perubahan dilakukan oleh HRD perusahaan.') }}</div></div>
   @endif
   ```
   **cek:** login `taiwan@aranus.local` → banner tampil di setiap halaman; login `hrd@aranus.local` → tidak tampil.
12. Command palette (`components/command-palette.blade.php`) hanya kelas (`.scrim`/`.cmd` sudah ada); tampilan mengikuti W-PRS-15 di F8d. **Tidak ada perubahan di F7.**

> Commit grup B.

### Grup C — layout autentikasi dan W-UM-01 … W-UM-05 (B-14)

13. Tulis ulang `layouts/auth.blade.php` mengikuti 02 B-14 (skeleton body + CSS): pertahankan `@yield('title')`, `@yield('content')`, `@stack('styles')`, `@stack('scripts')`, skrip toggle sandi (`data-toggle-password`) dan elemen `id="togglePassword"` di `auth/login.blade.php`. **Hapus**: elemen `<video class="video-background">`, `<div class="video-overlay">`, `<span style="display:none">PERSEVARANCE HRMS …</span>`, `<img src="images/logo-mark.png">`, teks "HR Portal", `config('app.name')` (nilai `.env` = "Perseverance Technology Indonesia" → bocor ke pra-login). `<title>`: `@yield('title') · {{ config('product.name') }}`. Footer: `© {{ date('Y') }} {{ config('product.name') }}`. Tambahkan ke sprite lokal layout auth ikon yang dipakai: `alert, clock, send, mail, lock, eye, eye-off, check, face, file, globe, phone, shield, key, arrow-left, info, minus` (salin `<symbol>` dari `layouts/app.blade.php`; id harus persis `i-alert` dst.). Font link sudah Plus Jakarta Sans di layout auth — pertahankan. **cek:** `grep -rniE "perseverance|persevarance|pti\.co\.id|HR Portal|logo-mark|login-background" resources/views/layouts/auth.blade.php resources/views/auth` → kosong.
14. `auth/login.blade.php` (W-UM-01/02): ikuti §6 W-UM-01. Field `name="email"`, `name="password"`, `name="remember"`, `id="loginForm"`, `id="togglePassword"` **dipertahankan**. Hint di bawah email: `Perusahaan dikenali otomatis dari email kantor Anda.` (teks statis, tidak ada lookup). Galat: `alert dg` berisi `$errors->all()` (ikon `#i-alert`). **cek:** `curl -s http://127.0.0.1:8000/login | grep -ci "perseverance"` → 0.
15. `auth/forgot-password.blade.php` (W-UM-03): dua keadaan dalam satu view: `@if (session('status'))` → tampilan "Periksa email Anda"; selain itu form. Lihat §6 W-UM-03.
16. `auth/reset-password.blade.php` (W-UM-04): field `token` (hidden), `email`, `password`, `password_confirmation` dipertahankan. Tambah checklist syarat + meter kekuatan (kode 5, murni klien).
17. `auth/two-factor-challenge.blade.php` (W-UM-05): field `name="code"` dipertahankan (dipakai kode TOTP **dan** kode pemulihan). Kode 4 (6 kotak) + mode pemulihan.
18. `errors/429.blade.php` (BARU) — W-UM-02 bingkai "terkunci" (kode 3). Pastikan hanya memakai `errors.guest-layout` yang sudah netral (langkah 20).

> Commit grup C.

### Grup D — halaman galat (W-UM-08)

19. `errors/guest-layout.blade.php`: `<title>` → `config('product.name')`; font Inter → Plus Jakarta Sans (link sama seperti `layouts/auth.blade.php`); tambahkan `<x-product-mark>` di atas `<main>` (pita merek kecil); sprite ikon tambah `alert, clock, refresh, home, search, mail`. **cek:** `grep -n "common.app_name\|Inter" resources/views/errors/guest-layout.blade.php` → kosong.
20. `errors/{404,419,500,503}.blade.php`: pertahankan `@extends(auth()->check() ? 'layouts.app' : 'errors.guest-layout')`, kelas `ln-404`, dan **teks yang dikunci tes** (`Halaman tidak ditemukan`, `Masuk ke Sistem`, `Kembali ke Beranda`, `Sesi telah kedaluwarsa`, `Muat Ulang Halaman`, `Terjadi kesalahan pada server`, `Sistem sedang dalam pemeliharaan`). Tambahan sesuai §6 W-UM-08 (kotak ikon, kode kecil `Kode: 404 · tanggal`, tombol). 
21. `errors/403.blade.php`: tetap di dalam shell bila login. Tambah baris peran: `Peran Anda saat ini: :role` memakai `auth()->user()?->role?->label` (data milik pengguna sendiri; aman). Pesan utama tetap `$exception->getMessage()`.
22. `errors/portal-mobile-only.blade.php`: tetap `guest-layout` (tes `PortalAccessTest` mengunci "tanpa sidebar"); ganti ikon kotak ke token baru, tambah satu kalimat "Buka aplikasi HRMS di ponsel Anda." **Tidak** menampilkan nama tenant/PTI.

> Commit grup D.

### Grup E — akun & 2FA (W-UM-06, W-UM-07)

23. `settings/two-factor-setup.blade.php`: tambah stepper 3 langkah di atas (`Pindai QR` ✓ aktif, `Verifikasi kode` aktif, `Simpan kode pemulihan` abu "Tampil setelah verifikasi"), QR di kotak putih (kelas `.qr` — **`background:#fff` adalah satu-satunya hex yang diizinkan**, QR harus putih agar terbaca; beri komentar Blade). Form, `name="code"`, rute, `@error('code')` **tidak diubah**. 
24. `settings/account.blade.php`: restyle kartu memakai kelas B-3/B-6/B-7; urutan kartu: ringkasan atas (login terakhir + status 2FA) → Profil → Ganti kata sandi → 2FA (+ kartu kode pemulihan bila ada) → Aktivitas keamanan. **Semua `route()`, `name=`, `@csrf`, `@method`, teks `__()` yang dikunci tes tetap.** Jangan membangun: foto, sesi perangkat, bahasa per pengguna (G18).
25. Perbarui `lang/en.json` untuk semua string baru (`php scripts/check-translations.php lang/en.json app resources/views` → "tanpa terjemahan: 0").

> Commit grup E.

### Grup F — tes

26. Perbarui `tests/Feature/LoginViewTest.php::test_login_page_renders_with_background_video_and_modern_ui` (ekspektasi teks berubah sengaja — 00 §5): hapus `assertSee` untuk `login-background.mp4`, `video-background`, `video-overlay`, `PERSEVARANCE HRMS`, `Human Resource Management System`, `PT Persevarance`; ganti dengan `assertSee('HRMS')`, `assertSee('name="email"', false)`, `assertSee('name="password"', false)`, `assertSee('togglePassword')`, `assertSee(__('auth.login'))`. Jangan menghapus test lain di file itu.
27. Buat `tests/Feature/AuthShellNeutralityTest.php` (kode 6): memastikan `/login`, `/forgot-password`, halaman 404 tamu, dan `/login/two-factor` (redirect) tidak memuat `Perseverance`, `Persevarance`, `pti.co.id`, `logo-mark`.
28. Jalankan gate penuh.

## 6. Spesifikasi per layar

Komponen dirujuk dengan ID 02 (B-n). Teks Indonesia = persis mockup `umum.html`. **Setiap teks baru** wajib `__('…')` + kunci di `lang/en.json`.

### SHELL — app shell (semua role setelah login)

| Item | Isi |
|---|---|
| File | `layouts/app.blade.php`, `components/sidebar.blade.php`, CSS B-1 |
| Layout atas→bawah (sidebar) | `<x-product-mark class="prod">` → blok perusahaan (`.ws`: monogram `$tenantInitials`, nama `$tenantName`, sub peran) → kotak cari `Ctrl K` (`#globalSearchBtn`, `data-cmd`) → grup menu → blok akun `.me` (avatar, nama, peran, tombol keluar) |
| Layout topbar | tombol menu mobile (`#mobileMenuBtn`) → tombol ciutkan (`#collapse`) → tombol kembali (bukan dashboard) → remah roti `.crumb` → `.sp` → [tombol buat per role] → bahasa `ID · EN` → tema → lonceng (`#notificationToggle`) |
| State | hover/aktif/fokus-visible (B-1); sidebar ciut `.mini` 68 px; <860 px off-canvas (logika lama); gelap lewat token |

Tombol buat (topbar) per role — kondisi di `layouts/app.blade.php`, **tidak mengubah izin** (hanya menyembunyikan tombol yang berujung 403):

| Role (kode) | Tampilan |
|---|---|
| `super_admin` | tombol `btn sm` teks `Tambah tenant` → `route('companies.create')` (tanpa dropdown) |
| `company_admin` | tombol `btn sm` teks `Undang pengguna` → `route('users.create')` |
| `manager_hrd` (Management/GM) | dropdown `Buat` yang ada sekarang (karyawan, cuti, lembur, payroll, dokumen) |
| `ceo`, `rd_leader`, `taiwan_account`, `employee` | **tidak ada** tombol buat |

Menu per role (mockup → kode; label kode TIDAK diubah):

| Role | Sumber di `sidebar.blade.php` | Selisih dengan mockup (disengaja) |
|---|---|---|
| `super_admin` | cabang `@if ($isSuperAdmin)` | `Paket & Kuota`, `Status Layanan` tidak ada rute → tidak ditampilkan (G67/G68). Label kode "Manajemen Pengguna" dsb. tetap. |
| `company_admin` | cabang `@elseif ($isCompanyAdmin)` | "Pengguna & akses" tetap di bawah submenu Karyawan (kode), bukan item sendiri (tes `SidebarSubmenuTest` mengunci). |
| Management (`isManagement` = ceo atau GM/`manager_hrd`) | cabang `@elseif ($isManagement)` | Tidak ada "Pengguna & akses" (sesuai mockup, sudah demikian). CEO tidak memiliki modul operasional hanya bila izin tidak ada — **jangan** menyembunyikan lewat role; ikuti `@if` yang ada. |
| `rd_leader` | cabang `@elseif ($isRdLeader)` | **Tidak ada di mockup** (mockup hanya menyebut R&D Leader pada beranda). Biarkan menu apa adanya, hanya restyle. Keputusan pemilik: O-F7-1. |
| `taiwan_account` | cabang `@elseif ($isTaiwan)` | Tautan "Audit trail" (`navigation.audit_trail`) dihapus dari submenu Laporan Pusat bila `Gate::denies('viewAny', \App\Models\AuditLog::class)` — `AuditLogPolicy` menolak Taiwan sehingga tautannya 403. Mockup W-PRS-11: Taiwan tanpa menu audit. |
| `employee` | cabang `@elseif ($isEmployee)` | hanya `Akun Saya` (langkah 9). |

Teks bantuan sidebar (`navigation.help`) dan `Notifikasi` tampil untuk semua role **kecuali employee** (langkah 9).

---

### W-UM-01 · Login

- **Route:** `login` → `GET /login` → `Auth\LoginController@showLogin`. Kirim: `login.process` → `POST /login` (throttle `login`: 5/menit per email+IP dan 20/menit per IP — `bootstrap/app.php`) → `@login`.
- **View:** `resources/views/auth/login.blade.php` (extends `layouts.auth`).
- **Role:** tamu (middleware tidak ada; pengguna yang sudah login tetap bisa membuka — jangan ubah).
- **Layout (B-14):** kiri `.art` (merek: kotak logo 44 px putih + `HRMS` dari `<x-product-mark>`; judul `Urusan HR, lebih rapi.`; paragraf `Absen, cuti, dan gaji untuk seluruh tim, dalam satu tempat yang tenang dan mudah dipakai.`; 3 baris kemampuan `Absen wajah & lokasi` (ikon `face`), `Pengajuan & persetujuan dalam satu alur` (`file`), `Slip gaji aman, hanya pemiliknya` (`lock`); baris meta `Web`, `Android`, `Tersedia dalam Bahasa Indonesia dan English`, `© {tahun} HRMS`). Kanan `.form-side.auth-form`: pilihan bahasa pojok kanan atas → `h2` `Masuk ke akun` → lead `Masukkan email kantor dan kata sandi Anda.` → [alert galat] → field `Email kantor` (ikon `mail`, placeholder `nama@perusahaan.co.id` — **bukan domain PTI**) + hint `Perusahaan dikenali otomatis dari email kantor Anda.` → field `Kata sandi` (ikon `lock`, tautan `Lupa kata sandi?` ke `password.request`, tombol mata) → checkbox `Ingat saya di perangkat ini` → tombol `btn lg block` `Masuk →` → pemisah `Karyawan? Absen lewat aplikasi` → kartu aplikasi → footer.
- **Kartu aplikasi (kanan bawah):** teks `Absen & slip gaji ada di aplikasi` / `Unduh aplikasi HRMS untuk Android`. **Tombol `Unduh di Google Play`**: tidak ada URL toko di kode → render sebagai teks non-tautan (`<span class="store dis">`) atau **hilangkan**; jangan mengarang URL. Tanya pemilik: O-F7-2.
- **Footer kanan:** `Butuh bantuan? Hubungi HRD perusahaan Anda` (tanpa nomor/email) dan `Web v` + `config('app.version', '2.6.0')` → **gunakan hanya bila `config('app.version')` ada**; bila tidak, hilangkan versi (VERIFIKASI: `grep -n "version" config/app.php`). Jangan menulis angka versi mentah.
- **Pilihan bahasa:** `ID` → `route('locale.switch','id')`, `EN` → `route('locale.switch','en')`; hanya dua pilihan (`SUPPORTED_LOCALES = ['id','en']`); tidak ada pilihan ketiga.
- **State:**
  - memuat: tombol submit `loading` + `disabled` setelah submit (kode 7); Enter di kolom sandi = kirim.
  - error 422 (validasi) / kredensial salah: `alert dg` di atas form dengan `$errors->all()`; kolom email `is-invalid`. Pesan dari server apa adanya (`Email atau password salah.` — **teks ini dikunci tes** `LoginViewTest`). Jangan membocorkan field mana yang salah.
  - petunjuk huruf besar: di bawah field sandi `Periksa huruf besar/kecil dan Caps Lock.` (ikon `alert`) tampil bila `$errors->any()` **atau** bila Caps Lock aktif (`event.getModifierState('CapsLock')`, kode 7).
  - tanpa izin 403: tidak berlaku. read-only Taiwan: tidak berlaku (pra-login).
- **Fokus input netral:** form dibungkus `.auth-form` → `border-color:var(--ink)` (B-7). Galat: `--dg`.
- **Gelap:** panel kiri sama persis (warna merek tetap); sisi form berganti token.
- **Responsif (<900 px):** panel kiri hilang; tampil pita merek tinggi 88 px (gradasi sama + `HRMS`), form `padding:24px 20px` (CSS B-14).
- **USULAN / jangan dibangun:** "Sisa 2 percobaan sebelum dikunci" (server tidak mengirim angka — G17), pesan "Akun tidak aktif" (lihat W-UM-02), foto/ilustrasi/data apa pun.

### W-UM-02 · Login gagal & terkunci

- **Route:** `login.process` (POST) → 422/redirect-back atau **429** (throttle).
- **View:** galat umum → `auth/login.blade.php` (keadaan galat di atas). Terkunci → `errors/429.blade.php` (**BARU**), `@extends('errors.guest-layout')`.
- **429 layout:** kotak ikon `clock`, angka hitung mundur besar `00.58` (format `mm.ss`, dari header `Retry-After`), judul `Masuk dikunci sementara`, pesan `Terlalu banyak upaya masuk. Silakan coba lagi dalam :detik detik.`, tombol `Coba lagi dalam 00.58` (nonaktif sampai 0, lalu menjadi tautan ke `route('login')`), kotak info `Lupa kata sandi? Reset lewat email tetap bisa dipakai saat terkunci.` + tautan `Reset kata sandi` → `route('password.request')`. Tanpa email pengguna, tanpa nama.
- **Sumber detik:** `$exception->getHeaders()['Retry-After'] ?? 60` (VERIFIKASI: `ThrottleRequestsException` membawa header `Retry-After`; uji `curl -i` setelah 6 POST salah).
- **State:** hitung mundur memakai JS (kode 3); `prefers-reduced-motion` tidak relevan. Gelap: token.
- **Bingkai mockup "Akun tidak aktif":** **JANGAN dibangun.** `LoginController@login` mencari `User` dengan `status='active'` sehingga akun nonaktif dan sandi salah menghasilkan pesan sama; menampilkan "Akun tidak bisa dipakai" butuh perubahan backend yang membocorkan keberadaan akun (G17). Catat sebagai USULAN.
- **Copy server:** `Email atau password salah.` (`__('Email atau password salah.')`), 429 teks mockup di atas.

### W-UM-03 · Lupa kata sandi

- **Route:** `password.request` → `GET /forgot-password` → `Auth\PasswordResetController@showForgotForm`; `password.email` → `POST /forgot-password` (throttle `6,1`) → `@sendResetLink`. Middleware `guest`.
- **View:** `auth/forgot-password.blade.php`.
- **Keadaan A (form):** tautan `← Kembali ke login` (`route('login')`) → `h2` `Lupa kata sandi?` → lead `Masukkan email kantor. Kami kirim tautan untuk membuat kata sandi baru, berlaku 60 menit.` → field `Email kantor *` (hint `Gunakan email yang terdaftar di HRD, bukan email pribadi.`) → tombol `Kirim tautan reset` (ikon `send`) → catatan `Karyawan pengguna aplikasi? Reset sandi dari layar masuk aplikasi HRMS.`
- **Keadaan B (`session('status')` ada):** ikon `mail` besar, judul `Periksa email Anda`, pesan `Jika email tersebut terdaftar, tautan reset sudah dikirim. Tautan berlaku selama 60 menit.`, langkah 2 `Buka email dan klik "Atur ulang kata sandi"` (+ `Cek folder Spam bila tidak ada dalam 2 menit`) dan 3 `Buat kata sandi baru` (+ `Minimal 8 karakter`), tombol `← Kembali ke login`, tautan `Kirim ulang` dengan hitung mundur 60 detik (kode 8) lalu menuju `route('password.request')`.
- **Validasi (FormRequest/inline, diverifikasi):** `email` required + email (pesan server `Email kantor wajib diisi.` / `Format email kantor tidak valid.`) → `is-invalid` + `err`.
- **State galat server:** `$errors->first('email')` (mis. throttle `passwords.throttled`) tampil sebagai `err`. Sekarang email tak terdaftar mengembalikan galat `passwords.user` (membocorkan keberadaan akun) — mockup menginginkan pesan netral: **G17 (backend)**, bukan bagian F7. Jangan mengubah controller.
- **Selisih disengaja:** mockup menulis email di pesan konfirmasi dan jam kedaluwarsa; controller tidak mengirim email/jam di `status` → tidak ditampilkan.
- **Gelap:** form berganti token; panel kiri `lite` (430 px) sama.

### W-UM-04 · Reset kata sandi

- **Route:** `password.reset` → `GET /reset-password/{token}` → `@showResetForm` (query `email` opsional); `password.update` → `POST /reset-password` (throttle `6,1`) → `@reset`.
- **View:** `auth/reset-password.blade.php`.
- **Layout:** `h2` `Buat kata sandi baru` → `Untuk akun :email` (hanya bila `$email !== ''`) → field `Kata sandi baru *` (mata) → meter 4 tingkat `Lemah / Cukup / Kuat / Sangat kuat` (selalu dengan teks) → checklist syarat klien: `Minimal 8 karakter`, `Huruf besar & kecil`, `Mengandung angka`, `Simbol (#, @, !)`, `Tidak memuat nama Anda` (hanya bila nama diketahui — di sini **tidak diketahui → hilangkan baris ini**), `Beda dari sandi lama` (**hilangkan**; server tidak memeriksa) → field `Ulangi kata sandi *` (ikon centang saat cocok) → tombol `Simpan kata sandi` → catatan `Setelah disimpan, semua sesi lain akan keluar otomatis.` **(hanya bila terbukti)** — controller memutar `remember_token` tetapi tidak menghapus sesi database; **jangan menulis kalimat ini** (VERIFIKASI: `grep -n "logoutOtherDevices\|sessions" app/Http/Controllers/Auth/PasswordResetController.php` → kosong → hilangkan).
- **Validasi (diverifikasi):** `token` required; `email` required+email; `password` required, `confirmed`, `min:8`. Pesan: `Kata sandi baru wajib diisi.`, `Ulangi kata sandi baru dengan tepat.`, `Kata sandi minimal 8 karakter.`. Syarat selain `min:8` hanya saran klien (tidak memblokir submit).
- **State:** sandi tidak sama → kolom kedua `is-invalid` + `Konfirmasi kata sandi tidak cocok.` (teks dari server `Ulangi kata sandi baru dengan tepat.`); token tidak valid → server `back()` dengan `errors.email` → tampil `alert dg` di atas form. Layar "Tautan sudah kedaluwarsa" khusus & layar "berhasil" khusus: **tidak dibangun** (berhasil = redirect ke `/login` + flash `success`, sudah ada; kedaluwarsa = G17). Di `auth/login.blade.php` tampilkan `session('success')` sebagai `alert ok` (ikon `check`).
- **Gelap:** token.

### W-UM-05 · Tantangan 2FA

- **Route:** `login.two-factor` → `GET /login/two-factor` → `@showTwoFactorChallenge` (redirect ke `login` bila sesi `two_factor:pending_user_id` tidak ada); `login.two-factor.verify` → `POST` (throttle `login`) → `@verifyTwoFactor`.
- **View:** `auth/two-factor-challenge.blade.php`.
- **Layout mode kode autentikator (default):** `h2` `Masukkan kode verifikasi` → lead `Buka aplikasi autentikator Anda, lalu masukkan kode enam digit yang sedang ditampilkan.` → 6 kotak digit (kode 4; input tersembunyi `name="code"` berisi 6 digit; paste 6 digit mengisi semua dan langsung submit) → tombol `Verifikasi` → pemisah `ATAU` → tombol ghost `Pakai kode pemulihan` (ikon `key`) → catatan `Kode berganti tiap 30 detik.` + tautan `Kembali ke login`.
- **Mode kode pemulihan (toggle klien, tanpa halaman baru):** judul `Pakai kode pemulihan`, lead `Kehilangan perangkat? Masukkan salah satu kode pemulihan Anda. Tiap kode hanya bisa dipakai sekali.`, satu `<input name="code">` teks (placeholder `XXXX-XXXX`), tombol `Verifikasi`, tautan `← Pakai kode autentikator`, kotak bantuan `Tidak punya kode? Minta Admin Perusahaan menonaktifkan 2FA akun Anda setelah verifikasi identitas.`
- **Validasi (diverifikasi):** `code` required, string, max 64. Salah → `back()->withErrors(['code' => __('two_factor.invalid_code')])` → pesan `Kode yang Anda masukkan tidak valid.` tampil di `alert dg`; kotak digit merah + goyang (CSS `@keyframes shake`, dimatikan bila `prefers-reduced-motion`) dan dikosongkan.
- **USULAN / jangan dibangun:** baris identitas pengguna (`RW rina…` / "Bukan Anda?") — controller tidak mengirim data pengguna ke view dan layar pra-login tidak boleh memuat data; "Percayai perangkat ini selama 30 hari" (belum ada di kode).
- **Gelap:** kotak digit memakai `--sf`, `--ln2`; fokus netral.

### W-UM-06 · Aktivasi 2FA

- **Route:** `settings.account.two-factor.setup` → `GET /settings/account/two-factor/setup` → `SettingController@showTwoFactorSetup`; `settings.account.two-factor.confirm` → `POST` → `@confirmTwoFactor`. Mulai: `settings.account.two-factor` (`PUT`, `@updateTwoFactor`, butuh `current_password`, `enabled`). Semua di luar middleware `portal` → **semua role termasuk employee**.
- **View:** `settings/two-factor-setup.blade.php` (extends `layouts.app`).
- **Layout:** tautan `← Akun saya` → judul `Aktifkan autentikasi dua faktor` → lead `Pindai kode QR dengan Google Authenticator, Authy, atau aplikasi sejenis, lalu masukkan kode yang muncul.` → tombol `Batal` (→ `settings.account`) → stepper 3 langkah (`Pindai QR` / `Verifikasi kode 6 digit` / `Simpan kode pemulihan — Hanya tampil sekali`) → kartu kiri QR (kotak putih) + `Tidak bisa memindai? Masukkan kunci manual:` + kunci `JBSW Y3DP …` (`$secret` dikelompokkan 4 huruf) + tombol salin → kartu kanan form kode 6 digit (`name="code"`, `max:16`) + info `Aplikasi yang didukung: Google Authenticator, Microsoft Authenticator, Authy`.
- **Langkah 3 (selisih disengaja):** kode pemulihan **tidak** tampil di halaman ini; `confirmTwoFactor` mengalihkan ke `settings.account` dengan flash `two_factor_recovery_codes` — kartu kode ada di `settings/account.blade.php` (baris ±193–225: `Salin semua`, `Unduh .txt`). Jangan mengubah controller. Catat sebagai selisih.
- **Validasi:** `code` required string max 16; salah → `Kode yang Anda masukkan tidak valid.` (`two_factor.invalid_code`) di bawah field; sesi setup habis → redirect `settings.account` dengan error `two_factor_password` (`two_factor.setup_expired`).
- **Konfirmasi Buat Ulang Kode Cadangan:** sudah ada via SweetAlert (`Buat Ulang Kode Cadangan?`) di `account.blade.php` — pertahankan.
- **Role:** semua. **Read-only Taiwan:** tetap bisa (akun pribadi).

### W-UM-07 · Pengaturan akun

- **Route:** `settings.account` → `GET /settings/account` → `SettingController@account` (di luar middleware `portal`: semua role). Simpan profil: `settings.profile` (`PUT /settings/profile` → `@updateProfile`, field `name` required max 255; `email` required email max 255 unique selain diri sendiri). Ganti sandi: `settings.password` (`PUT /settings/password` → `@updatePassword`: `current_password` required; `password` required min 8 confirmed).
- **View:** `settings/account.blade.php`.
- **Layout (kartu `B-3`, form `B-7`):** `x-ui.page-header` `Akun saya` + subjudul `Kelola profil pribadi, kata sandi, status 2FA, dan riwayat login akun Anda.` (teks kode) + tombol ghost `Ringkasan Pengaturan` (hanya untuk non-employee: employee tidak boleh ke `/settings` karena `portal`) → baris dua kartu ringkas (`Login Terakhir`, `Autentikasi Dua Faktor` dengan `x-ui.status`) → kartu **Profil** (avatar monogram/foto karyawan, `Nama lengkap`, `Email`, `Peran` baca-saja dengan ikon gembok, `Data karyawan tertaut` baca-saja, tombol `Simpan profil`) → kartu **Ganti kata sandi** (3 field + `Perbarui kata sandi`) → kartu **2FA** (status, `Konfirmasi kata sandi saat ini`, tombol `Aktifkan 2FA` / `Nonaktifkan 2FA`, `Buat ulang kode`) → (bila ada flash) kartu kode pemulihan → kartu **Aktivitas Keamanan Terbaru** (tabel B-4: `Aktivitas`, `Alamat IP`, `Perangkat / Browser`, `Waktu`; kosong → `x-ui.empty` `Belum ada aktivitas keamanan tercatat`).
- **Teks yang dikunci tes `AccountSettingsTest`** (jangan ubah): `Masuk ke sistem`, `Belum tercatat`, `ln-empty`, `Belum ada aktivitas keamanan tercatat`, `My Account`, `Last Login`, `Enable 2FA` (EN), nama pengguna, `Management`, IP.
- **State:** simpan berhasil → toast `Profil disimpan` (pesan flash server dipakai apa adanya); sandi saat ini salah → galat di kolom pertama (pesan server); memuat tidak ada (halaman server-render). Role Taiwan: sama (akun pribadi) — W-TW-17 tambahan di F8g.
- **USULAN / jangan dibangun (G18):** unggah/hapus foto, daftar "Sesi perangkat aktif" + `Keluar dari perangkat lain`, pilihan bahasa per pengguna (`Bahasa tampilan`), tab `Notifikasi`, kotak `Diubah oleh Admin Perusahaan`. Tidak ada endpoint/kolom pendukung.
- **Selisih tampilan:** karyawan melihat halaman yang sama; kartu sambutan aplikasi khusus employee dikerjakan di F8h (W-KRY-01).

### W-UM-08 · Halaman galat

| Kode | File | Shell | Judul (teks kode, dikunci tes bila ditandai *) | Aksi |
|---|---|---|---|---|
| 403 | `errors/403.blade.php` | `layouts.app` bila login, `guest-layout` bila tidak | `Akses ditolak` + pesan `$exception->getMessage()` atau `Anda tidak memiliki akses ke halaman ini.` + baris `Peran Anda saat ini: …` (hanya login) | `Kembali`, `Kembali ke Beranda` (login) / `Masuk ke Sistem` (tamu)* |
| 404 | `errors/404.blade.php` | sama | `Halaman tidak ditemukan`* + `Tautan yang Anda buka mungkin telah dipindahkan, kedaluwarsa, atau alamatnya keliru.` | `Kembali ke Beranda`*, `Pusat Bantuan` (login); `Masuk ke Sistem`* (tamu). Kotak cari `Cari karyawan, pengajuan, menu… Ctrl K` hanya untuk login (memicu `data-cmd`) |
| 419 | `errors/419.blade.php` | sama | `Sesi telah kedaluwarsa`* + pesan kode | `Muat Ulang Halaman`*, `Masuk ke Sistem` |
| 500 | `errors/500.blade.php` | sama | `Terjadi kesalahan pada server`* | `Muat Ulang Halaman` (+ `Kembali ke Beranda` bila login) |
| 503 | `errors/503.blade.php` | sama | `Sistem sedang dalam pemeliharaan`* | `Muat Ulang Halaman` |
| 429 | `errors/429.blade.php` BARU | `guest-layout` | lihat W-UM-02 | hitung mundur |
| 403 employee | `errors/portal-mobile-only.blade.php` | `guest-layout` (tes mengunci "tanpa sidebar") | `portal.mobile_only_title` | `portal.mobile_only_sign_out` |

- **Pola `.ln-404` + `.errp` (02 B-11):** kotak ikon 56 px atau angka kode besar; judul 24/800; pesan 13.5 `--mut` `max-width:420px`; tombol utama satu (B-6); baris kecil `Kode: 404 · 17 Nov 2026, 07.52` (tanggal dari `now()->translatedFormat`, sudah ada).
- **Selisih disengaja:** "Kode referensi 7F2A-91C4", tombol `Minta akses ke Dimas Aditya` (nama orang = data), `ID insiden: req_…` dan email `support@aranus.id` / `status.aranus.id` (tidak ada di kode; jangan mengarang), blok "Draf terakhir tersimpan" (419), layanan tetap berjalan (503) → **USULAN, jangan dibangun**.
- **Tanpa data tenant pada halaman galat tamu:** jangan menaruh nama perusahaan; produk saja (`<x-product-mark>` lewat `guest-layout`).
- **Gelap:** token; angka kode `--dg` hanya untuk 500/503 (galat), 403/404 netral `--mut`.

### W-UM-09 · Memuat (skeleton)

- **Tidak ada route/view khusus** — pola global CSS (`.sk`, `.skrow`, B-12) dipakai fase F8 per halaman. Di F7: hanya CSS + contoh pemakaian di `components/ui/data-table` (slot `skeleton` opsional: 8 baris `.skrow`). Aturan: shell + judul langsung tampil, data saja yang di-skeleton; wadah `aria-busy="true"` + teks `Memuat…` tersembunyi; animasi mati pada `prefers-reduced-motion`; skeleton tampil bila respons >300 ms; >8 detik teks `Masih memuat… koneksi lambat` + tombol `Batal` (JS klien opsional, **VERIFIKASI** bila dibangun).
- Halaman Blade server-render tidak punya keadaan "memuat" kecuali halaman yang memuat data lewat `fetch` (inbox approval, dashboard) — fase F8 yang menentukan.

### W-UM-10 · Pola umum

- **Toast:** B-13, `window.Toast` (SweetAlert2 toast, sudah ada di `resources/js/app.js` baris ±135). 4 detik; berisi aksi `Urungkan` hanya bila backend memang mendukung urung (saat ini **tidak ada** endpoint urung → jangan tampilkan tombol `Urungkan`/`Batalkan`).
- **Konfirmasi:** SweetAlert yang ada (`window.confirmAction`, atribut `data-confirm` pada form/tombol — `resources/js/app.js` baris ±139–220). **Tetap dipakai**; hanya restyle (B-9). Konfirmasi hapus karyawan "ketik PTI-0207" dan "Tandai keluar (resign)" sebagai alternatif = USULAN F8a.
- **Banner jaringan:** `Anda sedang offline. Perubahan akan dikirim saat koneksi kembali.` — halaman web server-render tidak mengantre perubahan → **jangan menjanjikan pengiriman ulang**; bila dibangun, teks: `Anda sedang offline. Halaman akan dimuat ulang saat koneksi kembali.` (JS `navigator.onLine`, kode 9). Banner kuning `Koneksi lambat` = USULAN.
- **Hasil kosong:** `x-ui.empty` (B-11) selalu menyebut kata kunci dan filter aktif; tombol `Hapus filter`.
- **Hapus permanen:** modal B-9 destruktif: tombol utama `btn danger`, fokus awal di `Batal`.

## 7. Potongan kode

**Kode 1 — `config/product.php`** (satu sumber nama produk; ganti sekali bila nama final):
```php
<?php

return [
    'name' => env('PRODUCT_NAME', 'HRMS'),
];
```

**Kode 2 — `resources/views/components/product-mark.blade.php`** (02 B-1, memakai config):
```blade
<div {{ $attributes->merge(['class' => 'product-mark']) }}>
    <i><svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.4" aria-hidden="true"><circle cx="9" cy="12" r="5"/><circle cx="15" cy="12" r="5"/></svg></i>{{ config('product.name') }}
</div>
```

**Kode 3 — hitung mundur 429** (`errors/429.blade.php`, di dalam `@section('content')`):
```blade
@php $retry = (int) ($exception->getHeaders()['Retry-After'] ?? 60); @endphp
<div class="ln-404" data-retry="{{ $retry }}">
    <div class="em"><svg class="ic lg"><use href="#i-clock"/></svg></div>
    <div class="cd num" id="cd">{{ sprintf('%02d.%02d', intdiv($retry, 60), $retry % 60) }}</div>
    <h1>{{ __('Masuk dikunci sementara') }}</h1>
    <p>{{ __('Terlalu banyak upaya masuk. Silakan coba lagi dalam :detik detik.', ['detik' => $retry]) }}</p>
    <a id="retryBtn" class="btn dis" href="{{ route('login') }}" aria-disabled="true">{{ __('Coba lagi dalam') }} <span id="cd2" class="num"></span></a>
</div>
<script>
(function () {
  var left = parseInt(document.querySelector('[data-retry]').dataset.retry, 10) || 60;
  var cd = document.getElementById('cd'), cd2 = document.getElementById('cd2'), b = document.getElementById('retryBtn');
  function f(n) { return String(Math.floor(n / 60)).padStart(2, '0') + '.' + String(n % 60).padStart(2, '0'); }
  function tick() { cd.textContent = f(left); cd2.textContent = f(left);
    if (left <= 0) { b.classList.remove('dis'); b.removeAttribute('aria-disabled'); b.textContent = @json(__('Masuk lagi')); return; }
    left--; setTimeout(tick, 1000); }
  tick();
})();
</script>
```

**Kode 4 — 6 kotak kode 2FA** (`auth/two-factor-challenge.blade.php`; `name="code"` tetap satu input tersembunyi):
```blade
<form method="POST" action="{{ route('login.two-factor.verify') }}" id="otpForm" class="auth-form">
    @csrf
    <input type="hidden" name="code" id="otpCode">
    <div class="otp" role="group" aria-label="{{ __('two_factor.challenge_title') }}">
        @for ($i = 0; $i < 6; $i++)
            <input class="otp-i" inputmode="numeric" maxlength="1" autocomplete="{{ $i === 0 ? 'one-time-code' : 'off' }}" aria-label="{{ __('Digit :n', ['n' => $i + 1]) }}">
        @endfor
    </div>
    @error('code')<div class="alert dg" role="alert"><svg class="ic sm"><use href="#i-alert"/></svg><span>{{ $message }}</span></div>@enderror
    <button class="btn lg block" type="submit">{{ __('two_factor.verify') }}</button>
</form>
<script>
(function () {
  var boxes = Array.from(document.querySelectorAll('.otp-i')), out = document.getElementById('otpCode'), form = document.getElementById('otpForm');
  function sync() { out.value = boxes.map(function (b) { return b.value; }).join(''); if (out.value.length === 6) form.submit(); }
  boxes.forEach(function (b, i) {
    b.addEventListener('input', function () { b.value = b.value.replace(/\D/g, '').slice(0, 1); if (b.value && boxes[i + 1]) boxes[i + 1].focus(); sync(); });
    b.addEventListener('keydown', function (e) { if (e.key === 'Backspace' && !b.value && boxes[i - 1]) boxes[i - 1].focus(); });
    b.addEventListener('paste', function (e) { var t = (e.clipboardData.getData('text') || '').replace(/\D/g, '').slice(0, 6);
      if (!t) return; e.preventDefault(); t.split('').forEach(function (c, k) { if (boxes[k]) boxes[k].value = c; }); sync(); });
  });
})();
</script>
```
CSS tambahan (di akhir blok Redesign v2): `.otp{display:flex;gap:8px}.otp-i{width:48px;height:56px;text-align:center;font:800 22px/1 var(--mono, inherit);border:1px solid var(--ln2);border-radius:12px;background:var(--sf);color:var(--ink)}.otp-i:focus{outline:0;border-color:var(--ink);box-shadow:var(--focus-neutral)}`. **VERIFIKASI:** variabel `--focus-neutral` didefinisikan di 01 §8 (`grep -n "focus-neutral" resources/css/*.css`); bila tidak ada, jangan membuat hex — hentikan dan lapor.

**Kode 5 — meter kekuatan sandi** (klien; skor 0–4 dari 4 aturan; hanya saran):
```js
function strength(p) {
  var s = 0; if (p.length >= 8) s++; if (/[a-z]/.test(p) && /[A-Z]/.test(p)) s++; if (/\d/.test(p)) s++; if (/[^A-Za-z0-9]/.test(p)) s++;
  return s; // 0..4 -> Lemah, Cukup, Kuat, Sangat kuat
}
```
Label dari kamus `__('Lemah')`, `__('Cukup')`, `__('Kuat')`, `__('Sangat kuat')` yang di-`@json` ke JS (bukan teks di JS).

**Kode 6 — `tests/Feature/AuthShellNeutralityTest.php`:**
```php
<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthShellNeutralityTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    /** @return array<string, array{string}> */
    public static function preLoginPages(): array
    {
        return ['login' => ['/login'], 'forgot' => ['/forgot-password'], 'not found (guest)' => ['/halaman-tidak-ada-sama-sekali']];
    }

    #[\PHPUnit\Framework\Attributes\DataProvider('preLoginPages')]
    public function test_pre_login_pages_are_tenant_neutral(string $url): void
    {
        $html = $this->get($url)->getContent();

        foreach (['Perseverance', 'Persevarance', 'pti.co.id', 'logo-mark', 'PERSEVARANCE'] as $forbidden) {
            $this->assertStringNotContainsStringIgnoringCase($forbidden, $html, "{$url} memuat teks tenant: {$forbidden}");
        }
        $this->assertStringContainsString('HRMS', $html);
    }
}
```

**Kode 7 — loading + Caps Lock** (di `@push('scripts')` `auth/login.blade.php`):
```blade
@push('scripts')
<script>
document.getElementById('loginForm').addEventListener('submit', function (e) {
  var b = this.querySelector('button[type=submit]'); if (b.classList.contains('loading')) { e.preventDefault(); return; }
  b.classList.add('loading'); b.setAttribute('aria-busy', 'true');
});
var pw = document.getElementById('password'), hint = document.getElementById('capsHint');
if (pw && hint) { ['keyup', 'keydown'].forEach(function (ev) { pw.addEventListener(ev, function (e) { hint.hidden = !(e.getModifierState && e.getModifierState('CapsLock')); }); }); }
</script>
@endpush
```
Elemen: `<span class="err" id="capsHint" hidden><svg class="ic xs"><use href="#i-alert"/></svg>{{ __('Periksa huruf besar/kecil dan Caps Lock.') }}</span>` (tanpa `hidden` bila `$errors->any()`).

**Kode 8 — "Kirim ulang" 60 detik** (`auth/forgot-password.blade.php`, keadaan B):
```blade
<a id="resend" class="btn link dis" href="{{ route('password.request') }}" aria-disabled="true">{{ __('Kirim ulang') }} (<span id="rs">60</span>)</a>
<script>
(function(){ var n = 60, el = document.getElementById('rs'), a = document.getElementById('resend');
  var t = setInterval(function(){ n--; el.textContent = n; if (n <= 0) { clearInterval(t); a.classList.remove('dis'); a.removeAttribute('aria-disabled'); a.textContent = @json(__('Kirim ulang')); } }, 1000); })();
</script>
```

**Kode 9 — banner offline** (di `layouts/app.blade.php`, sebelum `<main>`):
```blade
<div id="offlineBar" class="alert warn" role="status" hidden><svg class="ic sm"><use href="#i-alert"/></svg><span>{{ __('Anda sedang offline. Halaman akan dimuat ulang saat koneksi kembali.') }}</span></div>
<script>
(function(){ var bar = document.getElementById('offlineBar');
  window.addEventListener('offline', function(){ bar.hidden = false; });
  window.addEventListener('online', function(){ bar.hidden = true; location.reload(); }); })();
</script>
```
(`online → reload` hanya bila tidak ada formulir terisi: **VERIFIKASI** dengan pemilik; default F7 = tampilkan banner saja tanpa `location.reload()`.)

## 8. Cek lulus

Gate (dari `web\`): [ ] `vendor/bin/pint --test` [ ] `vendor/bin/phpstan analyse --memory-limit=2G --no-progress` [ ] `php artisan test --compact` [ ] `php scripts/check-translations.php lang/en.json app resources/views` → `tanpa terjemahan: 0`.

Grep (dari `web\`):
- [ ] `grep -rniE "perseverance|persevarance|pti\.co\.id|HR Portal|logo-mark|login-background|video-background" resources/views/layouts/auth.blade.php resources/views/auth resources/views/errors` → **kosong** (kecuali `portal-mobile-only`: tidak ada nama PTI juga).
- [ ] `grep -rn "config('app.name'" resources/views/layouts/auth.blade.php resources/views/auth` → kosong.
- [ ] `grep -rnE "#[0-9A-Fa-f]{6}\b" resources/views/layouts/auth.blade.php resources/views/auth resources/views/errors resources/views/components/ui resources/views/components/product-mark.blade.php` → kosong (QR `#fff` di `settings/two-factor-setup.blade.php` dikecualikan; toast di CSS dikecualikan).
- [ ] `grep -rniE "tier [123]|Tier 1|Tier 2|Tier 3" resources/views/layouts resources/views/components resources/views/auth resources/views/errors` → kosong.
- [ ] `grep -rn "E0182D\|8B0D1A" resources/css resources/js resources/views` → kosong (F1/F7 selesai).
- [ ] `grep -c "i-ud" resources/views/components/sidebar.blade.php` → 0 (ikon ganti perusahaan hilang).
- [ ] `ls resources/views/components/ui` → 11 file + `ls resources/views/components/product-mark.blade.php`.

Screenshot (simpan di luar repo; terang + gelap, lebar 1280 px, sebut jalur di laporan):
- [ ] W-UM-01 (kosong, galat, tombol memuat) · [ ] W-UM-02 (429 hitung mundur) · [ ] W-UM-03 (form, terkirim) · [ ] W-UM-04 (kuat, galat tidak cocok) · [ ] W-UM-05 (kotak digit, mode pemulihan, salah) · [ ] W-UM-06 (QR + stepper) · [ ] W-UM-07 (akun, 2FA aktif & nonaktif, aktivitas kosong) · [ ] W-UM-08 (403 login, 404 tamu, 419, 500, 503) · [ ] Shell per role: `super_admin` (`admin@aranus.local`), `manager_hrd` (`hrd@aranus.local`), `taiwan_account` (`taiwan@aranus.local`, banner baca-saja), `company_admin`, `ceo`, `rd_leader`, `employee` (cabang lain: lihat `database/seeders/UserSeeder.php`).
- [ ] Lebar 375 px: login (pita merek), shell (off-canvas) tidak meluber.
- [ ] Panel merah login identik di terang dan gelap.
- [ ] Fokus input login = cincin gelap netral, bukan merah.

## 9. Commit

Di `web\` branch `redesign/ui-v2`, **tanpa `Co-Authored-By`**, tanpa push, tanpa `--no-verify`:
1. `feat(ui): web component foundation (cards, tables, status, buttons, drawer, modal)` (grup A)
2. `feat(shell): product row, tenant block and role-aware topbar` (grup B)
3. `feat(auth): neutral two-column auth layout and recovery flows` (grup C)
4. `feat(errors): product-neutral error pages and 429 lockout screen` (grup D)
5. `feat(account): restyled account page and 2FA setup stepper` (grup E)
6. `test(auth): update login assertions and add pre-login neutrality test` (grup F)

## 10. Pitfalls (konkret dari kode)

1. **Tes mengunci label sidebar.** `SidebarSubmenuTest` mencari `Manajemen SDM`, `Kehadiran & Waktu`, `Keuangan`, `Laporan & File`, `Komunikasi`, `Monitoring & Kedisiplinan`, `Manajemen Tenant & SaaS`, `Dashboard Platform`, `Akses & Keamanan Global`, `Manajemen Pengguna`, `Peran & Izin`, `Audit Trail Sistem`, `Integrasi Gateway & API`, `Pendaftaran Wajah`, atribut `data-nx="karyawan"`, `nx op"`, `data-nx="pengaturan"`, `#i-mega`. Dan **`assertDontSee('Pengaturan')`** untuk Management (jangan menaruh kata "Pengaturan" di sidebar Management, mis. di tooltip). Jangan mengganti label supaya sama mockup.
2. **`LoginViewTest` mengunci teks PTI & video** (`login-background.mp4`, `PERSEVARANCE HRMS`, `PT Persevarance`). Ini sengaja berubah karena keputusan produk (00 §3 butir 1); ubah ekspektasi (langkah 26), **jangan** menghapus test lain di file itu dan jangan menyisakan teks tersembunyi PTI "demi tes".
3. **`common.app_name` = "Perseverance HRMS" dan `common.company_name` = nama PTI** (lang/id & en `common.php`). Dipakai juga di `help/index.blade.php` dan `DashboardController` baris 579 — **jangan mengubah file lang itu** di F7 (di luar lingkup; F8d memutuskan untuk bantuan). Di shell/auth ganti ke `config('product.name')`.
4. **`config('app.name')` = `.env` APP_NAME = "Perseverance Technology Indonesia"** → bocor di `<title>`/footer auth lama. Jangan pakai `config('app.name')` di layar pra-login.
5. **Jangan hapus id/kelas shell** yang dicari `AppShellLayoutTest` (daftar di §4 JANGAN) — tes menghitung `id="…"` tepat satu kali.
6. **`layouts/app.blade.php` dipakai `errors.403/404/…` bila login** → perubahan shell ikut ke halaman galat. `PortalAccessTest` memastikan halaman 403 employee **tanpa** `id="notificationToggle"` → `portal-mobile-only` harus tetap `guest-layout`.
7. **Employee** hanya bisa `/settings/account*`, `/search`, `/logout`, `/locale/{locale}` (`routes/web.php` `withoutMiddleware('portal')`). Tautan sidebar lain = 403. Jangan menambahkan tautan baru untuk employee tanpa rute di luar `portal`.
8. **Taiwan read-only dijaga di policy/controller**, bukan di tampilan. Menyembunyikan tombol tidak boleh diandalkan sebagai pengaman; jangan mengubah policy. Banner baca-saja memakai `isReadOnlyViewer()` (= `role->name === 'taiwan_account'`).
9. **`SetLocaleMiddleware::SUPPORTED_LOCALES = ['id','en']`** dan `LocaleController@switch` mengembalikan 400 untuk locale lain → jangan membuat tautan `locale.switch` ke locale selain `id`/`en` (akan 400).
10. **Checker terjemahan** gagal pada `__('Teks :n', …)` tanpa kunci di `lang/en.json`, dan pada kunci dengan `$` (mis. `__('x'.$y)`). Teks dinamis: `__('… :nama', ['nama' => $x])`. Kunci JSON: kalimat Indonesia persis → terjemahan Inggris.
11. **SweetAlert**: konfirmasi form memakai atribut `data-confirm*` (ditangani `resources/js/app.js` ±185–260) — jangan mengganti dengan modal buatan sendiri di form yang sudah memakainya.
12. **`resources/js/app.js` hanya ditambah di akhir** (drawer/modal) + fallback hex; jangan format ulang file (Pint tidak menyentuh JS, tapi diff harus kecil).
13. Header sticky tabel butuh leluhur tanpa `overflow:hidden` (02 B-4 catatan) — berlaku untuk semua halaman F8, uji sekali di komponen `data-table`.
14. **Ikon**: auth layout punya sprite sendiri (bukan sprite `app.blade.php`); setiap `#i-…` yang dipakai di view auth/error **harus** ada di sprite layout yang dipakai view itu (sprite `errors/guest-layout` terpisah lagi). Ikon hilang = kotak kosong tanpa galat.
15. **Rate limiter `login`** dipakai juga oleh `login.two-factor.verify`; `Retry-After` hanya ada pada respons 429. Jangan mengubah `bootstrap/app.php`.
16. **`auth/reset-password`**: `email` datang dari query `?email=`; jangan menampilkan email bila kosong; jangan menulis kalimat "sesi lain keluar" (tidak ada di kode).

## Daftar G baru yang disebut di file ini (mulai G16)

| ID | Kebutuhan | Dipakai di |
|---|---|---|
| G16 | **TOLAK** (hanya ID & EN); yang tersisa: `LocaleController` menyimpan preferensi per akun (kolom `locale` di `users`) | W-UM-01, W-TW-02, W-TW-17, W-UM-07 |
| G17 | Pesan netral lupa-sandi (jangan bocorkan email terdaftar), layar tautan reset kedaluwarsa, sisa percobaan masuk dari server, pesan akun nonaktif (butuh keputusan keamanan) | W-UM-02, W-UM-03, W-UM-04 |
| G18 | Foto profil, daftar sesi perangkat + keluarkan perangkat lain, bahasa tampilan per pengguna, tab preferensi notifikasi di akun | W-UM-07, W-KRY-02 |
| G19 | URL toko aplikasi (Google Play) dan versi aplikasi web dari konfigurasi | W-UM-01 |
| G20 | `errors/` dengan ID insiden/kode referensi dan kontak dukungan dari konfigurasi platform | W-UM-08 |

Keputusan pemilik: **O-F7-1** menu `rd_leader` (tidak ada di mockup; default: biarkan); **O-F7-2** tombol/URL toko aplikasi di login (default: hilangkan tombol).
