# Fase P2-4 — Akun dan karyawan: G18, G84, G83, G86

> Repo: **web** · Jumlah temuan di fase ini: **5** · Dasar: audit 24 Nov 2026 (`LAPORAN-AUDIT.md`)
> Aturan kerja: `PROMPT-MASTER-FIX.md` (wajib dibaca dulu) dan `../plan/00-aturan-dan-cara-kerja.md`.

## Tujuan
Akun dan karyawan: G18, G84, G83, G86. Perbaiki **hanya** temuan yang tercantum di bawah. Jangan merapikan hal lain.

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
| F7-7 | W-UM-07 / G18 | Bug (false "done") | **The G18 backend is built, but none of it is wired into the UI.** `SettingController@account` passes `deviceSessions`, `avatarUrl` and `lastChangedByAdmin`, and the view never uses them. Nothing calls `settings.account.photo.update/destroy`, `settings.account.sessions.revoke(-others)`, `settings.account.locale` or `settings.account.preferences`. Missing from the page: the photo upload, "Sesi perangkat aktif" with Keluarkan / "Keluar dari perangkat lain", "Bahasa tampilan", the Notifikasi tab, and "Diubah oleh Admin Perusahaan". The F7 report calls these "USULAN, tidak dibangun", which contradicts Pembaruan 18 Nov (G18 = BANGUN, FB-1). | `SettingController.php:909-916`; grep for `deviceSessions\|avatarUrl\|lastChangedByAdmin\|account.photo\|account.sessions\|account.locale\|account.preferences` in `resources/views` returns nothing; `routes/web.php:948-963`; mockup `umum.html` W-UM-07 | Add the Profil photo block, a Sessions card (forms POST to the revoke routes, which return `back()`), a Bahasa tampilan card (`PUT settings.account.locale`, ID/EN only), a Notifikasi tab (`PUT settings.account.preferences`), and the "Diubah oleh" tag. |
| F8h-1 | W-KRY-02 / G84 | Bug (false "done") | The employee security section has no session list. `$deviceSessions` (web + Sanctum, built in FB-1) is unused. The mockup's "Perangkat yang sedang masuk" card is missing: the attendance-device tag, Keluarkan, the warning modal, and the "HP hilang atau ganti HP?" note. The F8h report says G84 was skipped as USULAN, which is wrong. | `settings/account.blade.php:141-357` (no sessions); `AccountSecurityController.php:81-141` | Render the `$deviceSessions` list with revoke forms. Use the B-9 modal for the attendance device. |
| F8h-2 | W-KRY-03 / G83 | Bug (false "done") | The `/app` route and view exist (FB-1), but **no link reaches them**: the sidebar has no "Aplikasi mobile" item and nothing else links to `app.mobile`. The view is not redesigned. It uses inline styles, legacy `btn btn-primary`, `background: white`, and no `x-ui.page-header`. It shows raw `ucfirst($faceStatus)` (DB value, untranslated). `versionInfo` and `employee` are passed but unused. The 3-step guide, the "Yang ada di aplikasi" list and the contact edit form are missing. The F8h report says W-KRY-03 was not built. | `app/mobile.blade.php:1-41`; `MobileAppPageController.php:60`; `routes/web.php:966-969`; grep `app.mobile` in views is empty; mockup W-KRY-03 | Add a sidebar item for employees. Rebuild the view with `x-ui.*` (steps, device card, face status via `x-ui.status`, version from `versionInfo`). |
| F8h-3 | W-KRY-01 / G83 | Mayor | Missing from the account page: the QR and Google Play block in the welcome card, plus the Foto profil and **Kontak** cards (Nomor HP, Email pribadi, Kontak darurat → `settings.account.personal.update`, route exists). | `settings/account.blade.php:35-53`; `routes/web.php:968`; mockup W-KRY-01 | Add the Kontak form (PUT personal) and the photo card. Show QR and Play only when `config('platform.play_store_url')` is set. |
| F8h-4 | W-KRY-04 / G86 | Mayor | The middleware passes `['employeeShell' => true]` for the minimal 3-menu employee shell (FB-1), and the view ignores it. The page still uses the bare `guest-layout`. Pembaruan 18 Nov lists G86 as BANGUN ("403 di shell karyawan minimal + PortalAccessTest disesuaikan"). The F8h report calls it USULAN. | `EnsurePortalAccess.php:45`; `errors/portal-mobile-only.blade.php:6`; F8h doc l.15 | Render a minimal employee shell when `$employeeShell` is set (3 menus, no bell) and update `PortalAccessTest`. |

## Cek lulus (centang satu per satu di laporan)
- [x] Setiap ID di atas punya status: **diperbaiki** (commit + test), **tidak terbukti** (alasan), atau **ditunda** (alasan + butuh keputusan siapa).
- [x] Test baru ada dan lulus; gate repo hijau.
- [ ] Screenshot Terang dan Gelap layar yang disentuh sudah dibandingkan dengan mockup (belum diuji: screenshot perbandingan 1280px dan 375px terang/gelap ditunda ke pemilik sesuai kesepakatan batch; status KODE SELESAI - UJI MANUAL TERTUNDA).
- [x] Tidak ada hex warna baru di layar/komponen, tidak ada string "PTI", "Perseverance", "Sapa", "BCA", "4821" yang baru.
- [x] Tidak ada file di luar kebutuhan temuan yang berubah.

## Laporan akhir
Format `../plan/00-aturan-dan-cara-kerja.md` §9, ditambah tabel: `ID | status | commit | test | catatan`.
