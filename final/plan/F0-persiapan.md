# F0 · Persiapan

## 1. Tujuan
Menyiapkan branch kerja di dua repo, memastikan gate hijau di kondisi awal, dan mencatat kegagalan bawaan, supaya fase berikutnya bisa membedakan regresi dari masalah lama.

## 2. Prasyarat
- Sudah membaca `plan/00-aturan-dan-cara-kerja.md` sampai habis.
- Git, PHP 8.4+, Composer, Node ≥ 22.13 terpasang.

## 3. File wajib dibaca
- `plan/00-aturan-dan-cara-kerja.md`
- `final/PLAN-IMPLEMENTASI.md` (daftar isi + keputusan terbuka)
- `web/README.md`, `mobile/README.md`, `web/HANDOVER.md`, `mobile/HANDOVER.md`

## 4. File boleh diubah / dibuat
- Tidak ada file kode. Hanya membuat branch.
- **JANGAN diubah:** semua file di `web\` dan `mobile\`.

## 5. Langkah bernomor
1. `git -C "C:/PROJECT/External/System HR/web" status --short` → harus kosong. Kalau tidak kosong: **berhenti, lapor**. cek: output kosong.
2. Sama untuk `mobile`. cek: output kosong.
3. `git -C ".../web" fetch origin` lalu `git -C ".../web" switch -c redesign/ui-v2 origin/main` (kalau branch sudah ada: `git switch redesign/ui-v2`). cek: `git branch --show-current` = `redesign/ui-v2`.
4. Sama untuk `mobile`. cek: idem.
5. Web: `composer install` (bila `vendor/` belum ada), `npm install`. cek: tanpa error.
6. Jalankan semua gate web (lihat 00 §5). Catat hasil apa adanya di laporan (termasuk `test_preview_valid_xlsx_file` bila gagal karena ext-zip). cek: daftar test gagal tercatat.
7. Mobile: `npm install`. Jalankan semua gate mobile (00 §5). Catat hasil. cek: daftar gagal tercatat.
8. Buka `final/index.html` di browser, klik setiap halaman sekali, ganti Terang/Gelap. cek: semua halaman terbuka tanpa error.
9. Lihat beberapa screenshot lama di `ui-redesign-audit/screens/mobile/employee/` dan `screens/web/manager_hrd/` untuk mengenal tampilan sebelum redesign.

## 6. Spesifikasi per layar
Tidak ada layar di fase ini.

## 7. Potongan kode
Tidak ada.

## 8. Cek lulus
- [ ] Kedua repo di branch `redesign/ui-v2`, working tree bersih.
- [ ] Hasil gate awal web & mobile tercatat (lulus/gagal per perintah).
- [ ] Tidak ada file yang berubah (`git status` kosong).

## 9. Commit
Tidak ada commit di fase ini.

## 10. Pitfalls
- Jangan menjalankan `php artisan migrate` ke database produksi. Pakai `.env` lokal (SQLite) — jangan commit `.env`.
- `npm install` di mobile menjalankan `postinstall` (`scripts/fix-expo-autolinking.cjs`, `scripts/build-map-assets.cjs`) — normal.
- Jika gate awal sudah gagal di luar test xlsx: **lapor ke pemilik sebelum F1**; jangan memperbaikinya diam-diam.
