# Fase P1-1 — Data palsu dan branding (BCA/4821, PTI HRMS, Perseverance, Sapa, 中文)

> Repo: **web + mobile** · Jumlah temuan di fase ini: **4** · Dasar: audit 24 Nov 2026 (`LAPORAN-AUDIT.md`)
> Aturan kerja: `PROMPT-MASTER-FIX.md` (wajib dibaca dulu) dan `../plan/00-aturan-dan-cara-kerja.md`.

## Tujuan
Data palsu dan branding (BCA/4821, PTI HRMS, Perseverance, Sapa, 中文). Perbaiki **hanya** temuan yang tercantum di bawah. Jangan merapikan hal lain.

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
| B10 | M-40 | Bug | Fabricated bank data: when the profile has no bank, the slip shows "Ditransfer ke BCA ••••4821" (mockup sample). | src/screens/PayslipDetailScreen.tsx:135-141, 235-237 | Hide the row when `bank_name`/`bank_account_number` are missing. |
| B11 | M-40 | Bug | Tenant name hard-coded: "Dokumen dibuat otomatis oleh **PTI** HRMS…" (F4 pitfall: no tenant names). The §8 grep only checked `Perseverance|pti.co.id`, so it missed this. | PayslipDetailScreen.tsx:240-241 | Use `PRODUCT_NAME` / company name from `employee.company`. |

### Sumber: `raw/audit-web-f8cd.md`

| ID | Layar | Severity | Temuan | Bukti | Usulan perbaikan |
|---|---|---|---|---|---|
| B08 | W-KEU-11 | Bug | Slip & PDF memalsukan data: bank default `'BCA'`, rekening `'••••4821'` bila kosong, alamat `'Jl. TB Simatupang Kav. 18'`, tanggal bayar `now()` bila belum terbit. Spec: "Rekening: belum diisi" (`--dg`). Detail reimburse juga fallback `'BCA'`. | `payrolls/slip.blade.php:237-247`; `payrolls/pdf.blade.php:177-193`; `reimbursements/show.blade.php:743` | Tampilkan "belum diisi"/"—"; hapus konstanta contoh. |

### Sumber: `raw/audit-web-f8fg.md`

| ID | Layar | Severity | Temuan | Bukti | Usulan perbaikan |
|---|---|---|---|---|---|
| F37 | W-TW (print) | Minor | Chinese text is still visible to Taiwan: `請款單 / PAYMENT REQUISITION` in the A4 print and in lang/en.json. Rule: no 中文/zh. Pre-existing. | reimbursements/print.blade.php:271; lang/en.json:3492 | Owner decision; otherwise EN only. |

## Cek lulus (centang satu per satu di laporan)
- [x] Setiap ID di atas punya status: **diperbaiki** (commit + test), **tidak terbukti** (alasan), atau **ditunda** (alasan + butuh keputusan siapa).
- [x] Test baru ada dan lulus; gate repo hijau.
- [ ] Screenshot Terang dan Gelap layar yang disentuh sudah dibandingkan dengan mockup (belum diuji: screenshot perbandingan 1280px dan 390px terang/gelap ditunda ke pemilik sesuai kesepakatan batch).
- [x] Tidak ada hex warna baru di layar/komponen, tidak ada string "PTI", "Perseverance", "Sapa", "BCA", "4821" yang baru.
- [x] Tidak ada file di luar kebutuhan temuan yang berubah.

## Laporan akhir
Format `../plan/00-aturan-dan-cara-kerja.md` §9, ditambah tabel: `ID | status | commit | test | catatan`.
