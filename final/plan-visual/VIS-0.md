# Fase VIS-0 — Data demo yang jujur + alat audit siap pakai

> Repo: **tidak ada perubahan kode web**. Hasil kerja di `ui-redesign-audit/final/plan-visual/alat/`. Ukuran: S.
> Aturan kerja: `PROMPT-MASTER-VISUAL.md`. Langkah 4 (screenshot banding) cukup sekali di akhir.

## Tujuan
Setiap fase berikutnya membandingkan angka di layar. Data demo saat ini membuat beberapa angka salah karena seed-nya, bukan karena kode, sehingga bug asli dan artefak data tercampur. Fase ini memperbaiki seed audit dan menyiapkan alat agar setiap agen menjalankan audit dengan cara yang sama.

## Fakta (audit 30 Nov 2026)
- Seed audit: `alat/seed.php` (salinan dari audit 29 Nov). Jam palsu `alat/now.php` = Kamis 26 Nov 2026 08:20 WIB.
- Akun Taiwan `taiwan@demo.local` **tidak** dibuat seed; saat audit dibuat manual lewat tinker (role `taiwan_account`, company PTI).
- `admin@aranustech.co.id` dari `UserSeeder` punya `company_id = null` (cek: `User::withoutGlobalScopes()->whereNull('company_id')` = 2 akun: super admin dan admin). Akibat: tab peran di `/users` menghitung 0 untuk semua peran kecuali Admin, badge "Pengguna" di sidebar Admin = 1, dan "Kesehatan konfigurasi" Beranda Admin kosong. Ini artefak data, tetapi harus diperbaiki agar fase VIS-4b dan VIS-9 bisa dinilai.
- Riwayat absen hanya untuk Haryanto (`alat/seed.php` sekitar baris 72–90: loop `while ($d->lt($today))` hanya untuk satu karyawan), sehingga "Kehadiran rata-rata 8,5%" dan grafik "Kehadiran minggu ini" yang datar adalah artefak data.
- Payroll hanya Haryanto, `Payroll::create` tanpa baris `PayrollDetail` (BPJS/PPh21), periode Agu–Okt status `paid`. Periode November belum dibuat, jadi semua beranda menampilkan "Rp 0".
- `shared_files` kosong → halaman Dokumen hanya empty state.
- Tidak ada rekap absen bulan yang dikunci → rekap Taiwan selalu kosong.

## Tugas
1. Perbaiki `alat/seed.php` (tetap hanya menulis ke SQLite lokal, aman dijalankan ulang):
   - Set `company_id` akun `admin@aranustech.co.id` ke company PTI.
   - Buat `taiwan@demo.local` (nama "Chen Wei", role `taiwan_account`, company PTI, sandi `password`).
   - Riwayat absen hari kerja 2–25 Nov untuk **semua** karyawan aktif (variasi jam masuk 08:40–09:20, beberapa terlambat, sesuai cuti yang disetujui).
   - Payroll November untuk semua karyawan aktif lewat service yang sudah ada (`PayrollService` / alur generate), supaya `PayrollDetail` BPJS/PPh21 terisi. Bila generate butuh komponen gaji, isi komponen standar lewat model yang ada. Jangan menulis tabel `payroll_details` dengan SQL mentah bila ada service.
   - Kunci rekap absen Oktober (`attendance_period_locks`) agar layar Taiwan punya data.
   - 3 berkas di `shared_files` (metadata saja; file dummy kecil di storage lokal).
   - Kepala departemen (`departments.head_employee_id`): Technology = Farhan, Management = Ahmad; Operational dan Marketing dibiarkan kosong (menguji tampilan "Belum ditunjuk").
2. Uji `alat/README.md` dari nol di folder kerja baru: migrate, seed, server, `shot.cjs web`, `shot.cjs proto`, `pair.cjs`. Perbaiki langkah yang tidak jalan.
3. Simpan `report-web.json` dan gambar beranda 7 peran (`<peran>-home-light.png` dari `pair.cjs`) di `plan-visual/bukti-vis0/` untuk acuan fase berikutnya.

## Cek lulus
- [x] `alat/README.md` bisa diikuti dari nol tanpa langkah tambahan.
- [x] Login 7 akun berhasil; tab peran `/users` (Admin) menunjukkan jumlah per peran yang benar.
- [x] Beranda GM: "Kehadiran minggu ini" berisi batang yang bervariasi; Penggajian November > Rp 0 dengan BPJS/PPh21 > Rp 0.
- [x] Repo web tetap bersih (`git status`), tidak ada `.env`.
