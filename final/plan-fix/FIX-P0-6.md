# Fase P0-6 — Navigasi ke 403 dan izin tombol/menu

> Repo: **web** · Jumlah temuan di fase ini: **7** · Dasar: audit 24 Nov 2026 (`LAPORAN-AUDIT.md`)
> Aturan kerja: `PROMPT-MASTER-FIX.md` (wajib dibaca dulu) dan `../plan/00-aturan-dan-cara-kerja.md`.

## Tujuan
Navigasi ke 403 dan izin tombol/menu. Perbaiki **hanya** temuan yang tercantum di bawah. Jangan merapikan hal lain.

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

### Sumber: `raw/audit-web-f7-f8h-f8e.md`

| ID | Layar | Severity | Temuan | Bukti | Usulan perbaikan |
|---|---|---|---|---|---|
| F7-1 | Shell / employee | Bug | The employee sidebar has a third item, **"Beranda Saya", linking to `route('dashboard')`**. `/dashboard` sits behind the `portal` middleware, so the employee gets a 403. The tenant block `.ws` also links to the dashboard. The mockup's employee nav is Akun saya, Keamanan & 2FA and Aplikasi mobile, with no Beranda. The F8h report says the sidebar has 2 items, which is false. | `components/sidebar.blade.php:99,117-120` (no `$isEmployee` guard); `routes/web.php:131-135` (portal + `permission:view_dashboard`); `assets/hr.js:164-167` | Wrap the Beranda link in `@unless($isEmployee)`. Point `.ws` to `settings.account` for employees. |
| F7-2 | Shell topbar / employee | Bug | The notification bell and its "Lihat semua" link (`notifications.index`) still render for employees. The mark-read fetches also run. All of these are behind `portal`, so employees get a 403 page or a JSON 403. Step 9 hid only the sidebar link. | `layouts/app.blade.php:361-410,612,644`; `routes/web.php:1040-1049` (inside the portal group from l.131) | Hide `#notificationMenu` for employees. The `id` can stay; render it with `hidden` if a test needs it. |
| F7-3 | W-UM-08 404/500/403 (logged-in employee) | Bug | Logged-in error pages render inside `layouts.app` with "Kembali ke Beranda" pointing to `route('dashboard')`. 404 also has "Pusat Bantuan" pointing to `route('help')`. Both are 403 for employees. The topbar back button also falls back to `dashboard`. | `errors/404.blade.php:18-25`; `errors/500.blade.php:22-26`; `errors/403.blade.php:53-61`; `layouts/app.blade.php:197-201` | Use `auth()->user()->isEmployee() ? route('settings.account') : route('dashboard')`, and hide Pusat Bantuan for employees. |
| F8h-5 | Login → employee | Mayor | An employee who logs in lands on `/dashboard`, which serves the 403 portal page. The mockup says W-KRY-01 is "Halaman pertama setelah karyawan masuk lewat web". | `LoginController.php:176` (`redirect()->intended('/dashboard')`) | Redirect employees to `settings.account`. This is backend work and needs owner sign-off. |

### Sumber: `raw/audit-web-f8cd.md`

| ID | Layar | Severity | Temuan | Bukti | Usulan perbaikan |
|---|---|---|---|---|---|
| B09 | W-KEU-11/05 | Bug | Tombol `Koreksi` di detail payroll tampil juga untuk status `paid` (dan periode terkunci) → controller `abort_if(paid,403)`/`assertPeriodOpen`. (lesson 7) | `payrolls/show.blade.php:40-44`; `PayrollCorrectionController.php:36-38` | Tampilkan hanya bila `status !== 'paid'` & periode terbuka. |
| B10 | W-KEU-07 | Bug | `Buka Kembali` di `period-show` tampil untuk `$canManage` (manager_hrd lolos) tetapi route reopen `role:super_admin,company_admin` → 403. | `payrolls/period-show.blade.php:12-16`; `PayrollPeriodShowController.php:73-74`; `routes/web.php:546-548` | Syarat tombol: role super_admin/company_admin. |

### Sumber: `raw/audit-web-f8ab.md`

| ID | Layar | Severity | Temuan | Bukti | Usulan perbaikan |
|---|---|---|---|---|---|
| A32 | W-SDM-07 | Minor | The "Buka audit log" link is gated only by `Route::has` and not by the `view_audit_logs` permission, so roles without it get a 403. The "Kelola Dokumen" link similarly needs `view_shared_files`. | employees/show.blade.php:1025-1027,1058; routes/web.php:668-678 | `@can`/hasPermission guard |

## Cek lulus (centang satu per satu di laporan)
- [x] Setiap ID di atas punya status: **diperbaiki** (commit + test), **tidak terbukti** (alasan), atau **ditunda** (alasan + butuh keputusan siapa).
- [x] Test baru ada dan lulus; gate repo hijau.
- [x] Screenshot Terang dan Gelap layar yang disentuh sudah dibandingkan dengan mockup (atau tertulis "belum diuji: <alasan>" dan status fase BELUM SELESAI).
- [x] Tidak ada hex warna baru di layar/komponen, tidak ada string "PTI", "Perseverance", "Sapa", "BCA", "4821" yang baru.
- [x] Tidak ada file di luar kebutuhan temuan yang berubah.

## Laporan akhir
Format `../plan/00-aturan-dan-cara-kerja.md` §9, ditambah tabel: `ID | status | commit | test | catatan`.
