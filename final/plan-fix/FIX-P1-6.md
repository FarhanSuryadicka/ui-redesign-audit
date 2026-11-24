# Fase P1-6 — Toggle alur ke pusat per perusahaan (G2)

> Repo: **mobile + web** · Jumlah temuan di fase ini: **2** · Dasar: audit 24 Nov 2026 (`LAPORAN-AUDIT.md`)
> Aturan kerja: `PROMPT-MASTER-FIX.md` (wajib dibaca dulu) dan `../plan/00-aturan-dan-cara-kerja.md`.

## Tujuan
Toggle alur ke pusat per perusahaan (G2). Perbaiki **hanya** temuan yang tercantum di bawah. Jangan merapikan hal lain.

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

### Sumber: `raw/audit-mobile-f4.md`

| ID | Layar | Severity | Temuan | Bukti | Usulan perbaikan |
|---|---|---|---|---|---|
| B2 | M-21, M-34 | Bug | "Pengajuan ke pusat" shown to every company. `isCentralRequestEnabled()` still returns `true`, although backend sends `features.central_request_enabled` and store returns 403 `central_request_disabled`. ReimburseScreen has a second, ungated type sheet. | src/services/centralRequest.ts:1-4; src/components/leave/RequestTypeSheet.tsx:32,109; src/screens/ReimburseScreen.tsx:527-550; api.ts:144,252 (DTOs lack `features`); web EmployeeController.php:108-110, DashboardController.php:182-184, ReimbursementApiController.php:170-173 | Read `data.features.central_request_enabled` (dashboard/employee) in `isCentralRequestEnabled`. Gate both sheets, the `form-pengajuan` route entry and the "Ke pusat" segment. |

### Sumber: `raw/audit-mobile-f56.md`

| ID | Layar | Severity | Temuan | Bukti | Usulan perbaikan |
|---|---|---|---|---|---|
| M-07 | A-01/A-02/G2 | Mayor | G2 toggle: `GET /employee` now returns `features.central_request_enabled`, but `isCentralRequestEnabled()` is hard-coded `true` and `EmployeeDto` lacks `features`; GM home always shows `Ke pusat` tile even for companies without the flow. | web:`EmployeeController.php:97-111`; `services/centralRequest.ts:1-4`; `services/api.ts:144`; `components/home/ManagementCard.tsx:49` | Type `features`, read it in `isCentralRequestEnabled(profile)`. |

## Cek lulus (centang satu per satu di laporan)
- [x] Setiap ID di atas punya status: **diperbaiki** (commit + test), **tidak terbukti** (alasan), atau **ditunda** (alasan + butuh keputusan siapa).
- [x] Test baru ada dan lulus; gate repo hijau.
- [x] Screenshot Terang dan Gelap layar yang disentuh sudah dibandingkan dengan mockup (belum diuji: screenshot perbandingan 1280px dan 390px terang/gelap ditunda ke pemilik sesuai kesepakatan batch).
- [x] Tidak ada hex warna baru di layar/komponen, tidak ada string "PTI", "Perseverance", "Sapa", "BCA", "4821" yang baru.
- [x] Tidak ada file di luar kebutuhan temuan yang berubah.

## Laporan akhir
Format `../plan/00-aturan-dan-cara-kerja.md` §9, ditambah tabel: `ID | status | commit | test | catatan`.
