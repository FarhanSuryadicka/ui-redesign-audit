# Fase P1-7 — Akun Taiwan mendapat teks Admin (account_role)

> Repo: **mobile** · Jumlah temuan di fase ini: **2** · Dasar: audit 24 Nov 2026 (`LAPORAN-AUDIT.md`)
> Aturan kerja: `PROMPT-MASTER-FIX.md` (wajib dibaca dulu) dan `../plan/00-aturan-dan-cara-kerja.md`.

## Tujuan
Akun Taiwan mendapat teks Admin (account_role). Perbaiki **hanya** temuan yang tercantum di bawah. Jangan merapikan hal lain.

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

### Sumber: `raw/audit-mobile-f3.md`

| ID | Layar | Severity | Temuan | Bukti | Usulan perbaikan |
|---|---|---|---|---|---|
| B8 | M-02 | Bug | A server 403 `web_only_role` never fills `webOnlyRole`, so Taiwan accounts get the company-admin copy on the web-only screen. | web: AuthController.php:74 sends `errors.account_role`. AuthContext.tsx:150-158 catch ignores `e.errors`. LoginScreen.tsx:136 defaults to `'company_admin'`. | In the catch, map `(e as ApiError).errors?.account_role` to `webOnlyRole`. |

### Sumber: `raw/audit-mobile-f56.md`

| ID | Layar | Severity | Temuan | Bukti | Usulan perbaikan |
|---|---|---|---|---|---|
| B-02 | A-12 | Bug | Server now sends G8 `403 web_only_role` **before** issuing a token (role in `errors.account_role`). Mobile catch branch returns `serverCode` but never `webOnlyRole`, so LoginScreen falls back to `'company_admin'` → **Taiwan accounts always see the Admin Perusahaan copy**. The client-side guard after `GET /employee` is now dead code. | web:`app/Http/Controllers/Api/AuthController.php:71-75`; `context/AuthContext.tsx:149-158` (catch: no errors.account_role), `:143-146`; `screens/LoginScreen.tsx:134-138`; `services/api.ts:279,491` (errors kept on ApiError) | In catch: `webOnlyRole: e instanceof ApiError ? String(e.errors?.account_role ?? '') || undefined : undefined`. Add LoginScreen test for `taiwan_account`. |

## Cek lulus (centang satu per satu di laporan)
- [x] Setiap ID di atas punya status: **diperbaiki** (commit + test), **tidak terbukti** (alasan), atau **ditunda** (alasan + butuh keputusan siapa).
- [x] Test baru ada dan lulus; gate repo hijau.
- [x] Screenshot Terang dan Gelap layar yang disentuh sudah dibandingkan dengan mockup (belum diuji: verifikasi login akun Taiwan di HP fisik ditunda ke pemilik sesuai kesepakatan batch).
- [x] Tidak ada hex warna baru di layar/komponen, tidak ada string "PTI", "Perseverance", "Sapa", "BCA", "4821" yang baru.
- [x] Tidak ada file di luar kebutuhan temuan yang berubah.

## Laporan akhir
Format `../plan/00-aturan-dan-cara-kerja.md` §9, ditambah tabel: `ID | status | commit | test | catatan`.
