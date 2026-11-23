# Fase P0-4 — Area /platform/* super admin: 12 view tidak ada

> Repo: **web** · Jumlah temuan di fase ini: **2** · Dasar: audit 24 Nov 2026 (`LAPORAN-AUDIT.md`)
> Aturan kerja: `PROMPT-MASTER-FIX.md` (wajib dibaca dulu) dan `../plan/00-aturan-dan-cara-kerja.md`.

## Tujuan
Area /platform/* super admin: 12 view tidak ada. Perbaiki **hanya** temuan yang tercantum di bawah. Jangan merapikan hal lain.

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
| F02 | W-SA-02…14 (platform/*) | Bug | All 12 views rendered by `App\Http\Controllers\Platform\*` are missing (`resources/views/platform/` does not exist). Opening `/platform/plans`, `/platform/tenants/wizard`, `/platform/tenants/{id}`, `/platform/users`, `/platform/users/{id}`, `/platform/roles/matrix`, `/platform/audit`, `/platform/status`, `/platform/integrations`, `/platform/settings`, `/platform/banners`, and the redirect `/platform/subscriptions`, returns a 500 (view not found). F8f's report noted this but nothing fixed it, and F9 says "tidak ada 500". | PlanController.php:50, TenantController.php:48,65,159, PlatformUserController.php:43,62, RoleMatrixController.php:33, PlatformAuditController.php:42, ServiceStatusController.php:55, IntegrationController.php:35, PlatformSettingsController.php:38, MaintenanceBannerController.php:34; routes/web.php:770-878; PROGRESS.md "Laporan F8f" "Temuan prasyarat FB-6b" | Build the platform views (W-SA-03 wizard, 04 detail tabs, 05 plans, 06/07 users, 10 matrix, 11 audit, 12 keys, 13 status, 14 settings, banners), or remove/guard the routes until they exist. |


### Tambahan dari audit visual — `VISUAL-web-sisa.md` (perilaku nyata /platform/*)

| ID | Layar | Severity | Temuan | Bukti | Usulan perbaikan |
|---|---|---|---|---|---|
| VWS-40 | Platform (semua rute `/platform/*`) | Bug | Perilaku nyata untuk super_admin: `/platform/dashboard` = JSON mentah di halaman putih; semua rute `/platform/*` lain = HTTP 500 (`View [platform.xxx] not found`). Tidak ada tautan sidebar menuju rute ini, jadi pengguna hanya menemuinya lewat URL/API, tetapi seluruh modul W-SA-03/04/05/06/07/09/10/11/12/13/14 versi mockup tidak ada satu pun yang berjalan. | real-super_admin-d-light-platform.plans-500.png; real-super_admin-d-light-platform.dashboard-json.png | Buat `resources/views/platform/*` (lihat F02) atau arahkan rute ke view `companies/users/roles` yang ada; minimal ganti 500 dengan 404/redirect. |

## Cek lulus (centang satu per satu di laporan)
- [ ] Setiap ID di atas punya status: **diperbaiki** (commit + test), **tidak terbukti** (alasan), atau **ditunda** (alasan + butuh keputusan siapa).
- [ ] Test baru ada dan lulus; gate repo hijau.
- [ ] Screenshot Terang dan Gelap layar yang disentuh sudah dibandingkan dengan mockup (atau tertulis "belum diuji: <alasan>" dan status fase BELUM SELESAI).
- [ ] Tidak ada hex warna baru di layar/komponen, tidak ada string "PTI", "Perseverance", "Sapa", "BCA", "4821" yang baru.
- [ ] Tidak ada file di luar kebutuhan temuan yang berubah.

## Laporan akhir
Format `../plan/00-aturan-dan-cara-kerja.md` §9, ditambah tabel: `ID | status | commit | test | catatan`.
