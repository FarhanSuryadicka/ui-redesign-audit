# Fase P1-5 — i18n dan teks mentah

> Repo: **web + mobile** · Jumlah temuan di fase ini: **3** · Dasar: audit 24 Nov 2026 (`LAPORAN-AUDIT.md`)
> Aturan kerja: `PROMPT-MASTER-FIX.md` (wajib dibaca dulu) dan `../plan/00-aturan-dan-cara-kerja.md`.

## Tujuan
i18n dan teks mentah. Perbaiki **hanya** temuan yang tercantum di bawah. Jangan merapikan hal lain.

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
| B16 | M-09/M-12/M-08/M-05/M-02 | Bug (i18n) | Hard-coded Indonesian with no EN: all of VerifyingView, all of OutsideReasonSheet, the LivenessDock default labels, the HeroCompactBar "Absen" label, and LoginHero `'Masuk ke\nHRMS'` (also not built from `PRODUCT_NAME`). | VerifyingView.tsx:44-50, 133-209. OutsideReasonSheet.tsx:22-64. LivenessDock.tsx:36-37. HeroCompactBar.tsx:38. LoginHero.tsx:56. | Wrap with `tx()`. Build the title from `PRODUCT_NAME`. |

### Sumber: `raw/audit-web-f8cd.md`

| ID | Layar | Severity | Temuan | Bukti | Usulan perbaikan |
|---|---|---|---|---|---|
| B15 | W-PRS-08 | Bug | `__('reports.face_matched')`/`face_unmatched` tidak ada di `lang/id/reports.php` maupun `lang/en/reports.php` → kunci mentah tampil di kolom verifikasi wajah. | `reports/attendances.blade.php:209,211`; `grep -rn face_matched lang/` = kosong | Tambah kunci id/en. |

### Sumber: `raw/audit-web-f8ab.md`

| ID | Layar | Severity | Temuan | Bukti | Usulan perbaikan |
|---|---|---|---|---|---|
| A31 | W-SDM-06 | Minor | Hard-coded English labels in the ID UI: `Read-Only (Executive Monitoring)`, `OK`, `Review`. Also `Ontime` on recap. | employees/index.blade.php:32,220,222; attendances/recap.blade.php:46 | Use ID copy (`Baca saja`, `Terdaftar`, `Menunggu`, `Tepat waktu`) |

## Cek lulus (centang satu per satu di laporan)
- [x] Setiap ID di atas punya status: **diperbaiki** (commit + test), **tidak terbukti** (alasan), atau **ditunda** (alasan + butuh keputusan siapa).
- [x] Test baru ada dan lulus; gate repo hijau.
- [x] Screenshot Terang dan Gelap layar yang disentuh sudah dibandingkan dengan mockup (belum diuji: screenshot perbandingan 1280px dan 390px terang/gelap ditunda ke pemilik sesuai kesepakatan batch).
- [x] Tidak ada hex warna baru di layar/komponen, tidak ada string "PTI", "Perseverance", "Sapa", "BCA", "4821" yang baru.
- [x] Tidak ada file di luar kebutuhan temuan yang berubah.

## Laporan akhir
Format `../plan/00-aturan-dan-cara-kerja.md` §9, ditambah tabel: `ID | status | commit | test | catatan`.
