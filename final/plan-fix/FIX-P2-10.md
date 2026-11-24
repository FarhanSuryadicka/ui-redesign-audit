# Fase P2-10 — Super admin: tangguhkan/pulihkan, G66-G75, banner, menu

> Repo: **web** · Jumlah temuan di fase ini: **12** · Dasar: audit 24 Nov 2026 (`LAPORAN-AUDIT.md`)
> Aturan kerja: `PROMPT-MASTER-FIX.md` (wajib dibaca dulu) dan `../plan/00-aturan-dan-cara-kerja.md`.

## Tujuan
Super admin: tangguhkan/pulihkan, G66-G75, banner, menu. Perbaiki **hanya** temuan yang tercantum di bawah. Jangan merapikan hal lain.

## Cara mengerjakan (urut, jangan dilewati)
1. **Konfirmasi tiap temuan di kode dulu.** Buka file:line di kolom "Bukti". Bila temuan tidak terbukti (kode sudah benar / sudah berbeda), tulis "tidak terbukti" di laporan dan lewati. Jangan menebak.
2. Untuk temuan yang terbukti: perbaiki di lapisan paling sempit yang bertanggung jawab (surgical patch). Ikuti kolom "Usulan perbaikan" bila masuk akal; bila ada cara lebih sederhana yang setara, pakai itu dan catat alasannya.
3. **Tulis test** untuk setiap bug perilaku (web: feature test PHPUnit; mobile: test Jest di `src/**/__tests__`).
   - Bug "data hilang": test "simpan tanpa field X → nilai lama tetap".
   - Bug 500/403/422: test status HTTP yang benar per peran.
   - Test izin/keamanan yang sudah ada **tidak boleh dilemahkan atau dihapus**.
4. Jalankan gate repo (lihat PROMPT-MASTER-FIX §Gate). Gagal → perbaiki, maksimal 3 percobaan per masalah, lalu BERHENTI dan tulis alasannya.
5. **Cek visual (wajib):** jalankan aplikasi (lihat `TUTORIAL-SETUP-RUNTIME.md`), buka tiap layar yang disentuh, ambil screenshot Terang dan Gelap (web: 1280 px dan 375 px; mobile: 390 px), bandingkan dengan mockup memakai daftar cek `../plan/00-aturan-dan-cara-kerja.md` §7. Simpan screenshot di luar repo.
   Tidak bisa menjalankan aplikasi → status fase **BELUM SELESAI**, bukan SELESAI.
6. Commit kecil per kelompok temuan, Conventional Commits, bahasa Inggris. Atribusi commit mengikuti aturan di PROMPT-MASTER-FIX.

## Temuan yang harus ditangani

### Sumber: `raw/audit-web-f8fg.md`

| ID | Layar | Severity | Temuan | Bukti | Usulan perbaikan |
|---|---|---|---|---|---|
| F08 | W-SA-04 | Mayor | "Tangguhkan" posts `companies.update` with status=suspended instead of the FB-6b `platform.tenants.suspend` (`TenantLifecycleService::suspend`). Effects: no forced logout/token revoke, `suspended_at`/`suspended_reason` never set, no reason field (mockup requires "Alasan *"), no impact numbers (`impact()` → users/sessions unused), no "kirim email" option. Restoring through the form leaves `suspended_at`/`reason` stale. | companies/edit.blade.php:120-162; TenantLifecycleService.php:135-171,192-207; routes/web.php:800-803 (unused) | Have the modal submit to `platform.tenants.suspend` with a reason select. Show `impact()` counts and wire "Pulihkan" to `platform.tenants.reactivate`. |
| F09 | W-SA-04 | Mayor | State "tenant ditangguhkan" is missing. When status=suspended the page shows no `alert dg` banner and no "Pulihkan" button: the suspend button just disappears (spec §6 W-SA-04 State; mockup note "header merah, tombol berubah Pulihkan"). The header also lacks the monogram, status pill, plan tag and "Tenant sejak … · berakhir …". | companies/edit.blade.php:6-19; F8f §6 W-SA-04; web-superadmin.html:170-171 | Add the suspended banner + `Pulihkan` (reactivate) and the header meta. |
| F10 | W-SA-01 | Mayor | G66 (built in FB-6b) is not shown. There are no tenant active/trial/suspended KPIs, growth chart, quota card, service-status card, recent audit, 7d/30d/12m filter or `Ekspor`. `PlatformMetricsService` and `platform.dashboard.summary/export` are never referenced. The page shows 3 generic KPIs + link cards instead of the mockup's 4 KPIs + chart grid. | dashboard/_platform.blade.php:17-78; app/Http/Controllers/Platform/PlatformDashboardController.php; routes/web.php:772-777; web-superadmin.html:63-122 | Feed `PlatformMetricsService::summary($period)` into `_platform` and render the mockup layout. Use the export route for the `Ekspor` button. Keep the revenue card hidden (NANTI). |
| F11 | W-SA-05 / shell | Mayor | G67 "Paket & Kuota" is not reachable. There is no sidebar item (mockup nav: Tenant → Paket & Kuota), no view (F02), and plan labels "Maks 50/200 Karyawan" are hard-coded in create/edit instead of coming from `Plan`. | components/sidebar.blade.php:137-163; assets/hr.js:127; companies/create.blade.php:64-67 | Add the nav item after the view exists and source plans from `Plan`. |
| F12 | W-SA-13 / shell | Mayor | G68 "Status layanan" has no view and no sidebar item (mockup Sistem → Status Layanan). | ServiceStatusController.php:55; assets/hr.js:129 | Build `platform/status/index` + nav item. |
| F13 | W-SA-14 / shell | Mayor | G74 is unused. `/settings` for SA shows only a read-only skeleton (`_platform`), with no password policy, token lifetime, maintenance mode or retention form. `platform.settings.edit/update` are never linked. The SA sidebar also has no "Pengaturan" link at all: the bottom section shows `settings.account` for every non-company_admin, so W-SA-14 can only be reached through a dashboard card. | settings/_platform.blade.php:1-53; components/sidebar.blade.php:641-681; routes/web.php:864-867; web-superadmin.html:651-668 | Link the SA sidebar "Pengaturan" to the platform settings and render the G74 sections. |
| F14 | Shell (G75) | Mayor | Maintenance/incident banner not wired. The `x-platform-banner` component (+ `App\View\Components\PlatformBanner`) is never placed in `layouts/app`, so tenants never see banners. The component also uses Tailwind palette classes (`bg-amber-50`, `bg-red-50`…) instead of tokens, so it would not follow dark mode. | components/platform-banner.blade.php:4-6; app/View/Components/PlatformBanner.php:23; layouts/app.blade.php (no reference) | Render `<x-platform-banner/>` above content in layouts/app and restyle it with `alert warn/dg/info` tokens. |
| F15 | W-SA-06/07 | Mayor | G70 is unused. Email is shown in full (mockup: masked + audited reveal), and there is no tenant filter, no "2FA aktif x dari y", no "Paksa logout", "Nonaktifkan 2FA + alasan" or sessions list. `platform.users.reveal/force-logout/disable-2fa/sessions` are never referenced. | users/index.blade.php:88; users/show.blade.php; routes/web.php:806-819 | Add a masked email + reveal button (step_up) and a security card with force-logout/disable-2FA/sessions. |
| F16 | W-SA-09/10 | Mayor | G71 is unused. The header button "Matriks izin" links to `roles.index`, the page itself (a dead self-link). There is no "Bandingkan peran", no "Atur ulang ke default", no module × action matrix and no "Perubahan belum disimpan/Dampak" panels. `platform.roles.matrix/compare/reset` are not referenced. | roles/index.blade.php:20-23; roles/edit.blade.php:80-121; routes/web.php:822-828 | Point the button to `platform.roles.matrix`, add compare + reset (step_up) and the change summary. |
| F17 | W-SA-11 | Mayor | G72 is unused. The audit list has no Tenant column/filter and no diff drawer, and `platform.audit.index/export/show` are never linked (the controller eager-loads `user.company`). | audit-logs/index.blade.php; PlatformAuditController.php:42-47; web-superadmin.html:516-525 | Show the tenant column/filter for SA via the platform audit route + drawer. |
| F18 | W-SA-12 | Mayor | G73 is unused. There is no "Uji koneksi"/"Uji semua", no API key table and no rotation modal, and `platform.integrations.*` are not referenced. The header button "Periksa ulang status" just reloads. Subtitle count is hard-coded `6`. | settings/integrations.blade.php:6-15; routes/web.php:853-861 | Wire test/test-all/rotate (step_up) and compute the count. |
| F19 | W-SA-09/12/14 | Mayor | `settings._nav`, included on SA pages (roles, integrations, settings), shows tenant-HR tabs to super_admin: Profil perusahaan, Kantor & aturan absen, Jam kerja, Hari libur, Kebijakan cuti, Alur persetujuan, Komponen gaji. The mockup says the SA settings are "hanya global; pengaturan tenant tetap di role Admin Perusahaan". | settings/_nav.blade.php:4-12,16-65; web-superadmin.html:669 note | Hide the tenant tabs when `$canSuperAdmin`. |

## Cek lulus (centang satu per satu di laporan)
- [x] Setiap ID di atas punya status: **diperbaiki** (commit + test), **tidak terbukti** (alasan), atau **ditunda** (alasan + butuh keputusan siapa).
- [x] Test baru ada dan lulus; gate repo hijau.
- [ ] Screenshot Terang dan Gelap layar yang disentuh sudah dibandingkan dengan mockup (atau tertulis "belum diuji: <alasan>" dan status fase BELUM SELESAI). (belum diuji: screenshot dan pengujian visual ditunda ke pemilik sesuai kesepakatan batch)
- [x] Tidak ada hex warna baru di layar/komponen, tidak ada string "PTI", "Perseverance", "Sapa", "BCA", "4821" yang baru.
- [x] Tidak ada file di luar kebutuhan temuan yang berubah.

## Laporan akhir
Format `../plan/00-aturan-dan-cara-kerja.md` §9, ditambah tabel: `ID | status | commit | test | catatan`.
