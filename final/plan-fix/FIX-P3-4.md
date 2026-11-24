# Fase P3-4 — Mobile: sisa temuan visual (gaji, scan, toast persetujuan, font besar, minor)

> Repo: **mobile** · Jumlah temuan di fase ini: **13** · Dasar: audit 24 Nov 2026 (`LAPORAN-AUDIT.md`)
> Aturan kerja: `PROMPT-MASTER-FIX.md` (wajib dibaca dulu) dan `../plan/00-aturan-dan-cara-kerja.md`.

## Tujuan
Mobile: sisa temuan visual (gaji, scan, toast persetujuan, font besar, minor). Perbaiki **hanya** temuan di bawah. Jangan merapikan hal lain.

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

### Sumber: `VISUAL-mobile.md` (audit visual 24 Nov 2026; bukti gambar di `evidence/mobile/` dan `evidence/mobile-device/`)

| ID | Layar | Severity | Temuan | Bukti | Usulan perbaikan |
|---|---|---|---|---|---|
| VMB-06 | Gaji (M-38) | Mayor | Bagan 6 bulan: hanya bulan berjalan yang berisi, jadi satu batang merah muda memenuhi 100% tinggi (pil raksasa) dan lima lainnya kosong. Mockup memperlihatkan bulan lampau dengan tinggi bertahap dan bulan berjalan putih. Baris titik "••••" membungkus dua baris pada font besar. HP + HEAD (`PayrollScreen.tsx:189-193,421-428`). | poco-11; real-employee-412-light-tab-gaji.png; real-employee-360big-light-tab-gaji.png; mock-M-38-light.png | Batasi tinggi maksimum batang (mis. `Math.min(…, 70%)`) dan tampilkan batang tipis untuk satu titik data; ganti bullet 12 titik dengan `Rp ••••••` bernilai tetap `numberOfLines={1}`. |
| VMB-07 | Scan absen (M-08) | Mayor | Chip lokasi hijau berisi "Mencari lokasi…" (hijau = sukses) padahal belum ada jarak. HP + HEAD: `AttendanceScanScreen.tsx:677` memakai `okPill` untuk semua kondisi non-outside. | poco-06 | Bila `distance === null` pakai warna netral (`overlay.w16`) dan ikon `Loader`; hijau hanya bila `distance !== null && !isOutside`. |
| VMB-08 | Persetujuan, toast (A-08) | Bug | Setelah Setuju, 5 detik kemudian toast "Gagal disetujui · Management / Coba lagi". Kode membuang pesan server: `ApprovalsScreen.tsx:172-182` hanya menampilkan teks umum untuk semua `ApiError` non-409. Server mengirim alasan spesifik (mis. `ReimbursementApprovalService.php:41` "Alur pengajuan ke pusat tidak aktif", `:98` "Hanya GM…", `:220` "Hanya Management / GM…"). Penyebab pasti di HP tidak bisa saya tentukan tanpa respons server; kemungkinan besar aturan peran/tahap atau fitur pusat mati pada tenant staging. Item dikembalikan ke daftar (`restoreItem`) sehingga tampak "tidak terjadi apa-apa". HP + HEAD. | poco-10 | `ApprovalsScreen.tsx`: tampilkan `e.message` dari `ApiError` (dipotong 2 baris) pada toast error; log `serverCode`. Cek log server untuk `POST /approvals/reimbursement/{id}/approve` pada akun GM staging. |
| VMB-09 | Persetujuan (A-02) | Minor | Subjudul kartu terpotong: "Reimburse · General Manager · Manageme…" (nama karyawan berisi "Management" sehingga baris panjang) dan "Cuti tahunan · Software Engineer · Technol…". Kartu terakhir tanpa jarak bawah terhadap bar navigasi (RC3: `ApprovalsScreen.tsx:363`). HP + EW. | poco-09; real-hrd-412-light-persetujuan.png; real-hrd-360-light-persetujuan.png | Pecah subjudul jadi dua baris (jenis; departemen), `numberOfLines={2}`. Tambah `paddingBottom: insets.bottom + 24` pada scrollContent. |
| VMB-11 | Riwayat (M-14) | Minor | Baris terakhir kalender (27-30) tersebar melebar (EW) atau "30" berada di kolom tengah (HP), tidak sejajar kolom hari. Header "Kehadiran" tanpa latar sehingga teks legenda terpotong di bawahnya saat gulir. HP + EW. | poco-04, poco-05; real-employee-412-light-tab-riwayat.png | Pakai grid 7 kolom dengan sel kosong untuk sisa baris (`width: 14.28%`), beri latar `colors.bg` pada header. |
| VMB-13 | Beranda approver (A-01) | Minor | Tile "Ke pusat" membungkus menjadi "Ke / pusat" tiga baris, tinggi tidak sama dengan tile lain. EW 412 dan 360. | real-hrd-412-light-beranda-bottom.png; mock-A-01-light.png | Label "Pusat" atau `numberOfLines={1}` + `adjustsFontSizeToFit`. |
| VMB-14 | Daftar wajah, Riwayat pengajuan (M-03, M-20) | Minor | Ikon tidak tampil di dalam lencana gradien (persegi merah kosong) pada Daftar wajah dan di tile ikon Riwayat pengajuan di EW. Di HP tile hijau "Cuti Sakit" menampilkan ikon (poco-08); lencana gradien belum terbukti di HP. Mungkin masalah EW + RC1; perlu cek di HP. | real-employee-412-light-daftar-wajah.png; real-employee-412-light-tab-ajukan.png | Cek `FaceEnrollScreen.tsx:368-370` (ikon `User` anak `BrandSurface`) di HP. Jika hilang, beri `zIndex` dan `position:'relative'` pada anak setelah perbaikan RC1. |
| VMB-15 | Zoom/font besar (Beranda, Ajukan, Profil) | Mayor | Pada skala 1,3x: nama pada header Beranda terpotong ("Muhammad Ar…"), jam hero tertimpa monogram, segmen Cuti/Izin/Lembur/Reimburse sesak (teks nyaris menyentuh tepi), tombol "Daftarkan Wajah Sekarang" tiga baris dengan teks melebihi tinggi tombol, judul "Profil & Penga…" terpotong, nama di hero Profil tertimpa monogram, "Gaji Pokok/Tunjangan/Potongan" membungkus. Zoom CSS melebih-lebihkan (ikut membesarkan dp), tetapi pola kegagalannya sama dengan Android "Ukuran font besar". | real-employee-360big-light-beranda.png; real-employee-360big-light-tab-ajukan.png; real-employee-360big-light-tab-gaji.png; real-employee-360big-light-profil.png | `maxFontSizeMultiplier={1.3}` di `Text` global (default via `Text.defaultProps` pada `App.tsx`), `minHeight` bukan `height` pada tombol, `numberOfLines={2}` plus `flexShrink:1` pada judul; layout hero RC4. |
| VMB-16 | Akses web (A-12) | Minor | Akun Taiwan: "Masuk sebagai Admin Perusahaan" (B8), baris "Kelola karyawan, jadwal, payroll, laporan da…" terpotong titik-titik, URL `127.0.0.1:8000` di kartu (lingkungan demo; HP akan menampilkan URL staging). Dark mode tampak benar. | real-taiwan-412-light-akses-web.png; real-taiwan-412-dark-akses-web.png; mock-A-12-light.png | Isi `webOnlyRole` dari `errors.account_role`; `numberOfLines={2}` pada baris fitur. |
| VMB-17 | Slip detail (M-40) | Bug | Data palsu dan emoji terlihat di HP: "BCA ••••4821", "PTI HRMS", emoji kartu kredit; nominal tampil walau daftar gaji tersembunyi. Sama dengan F4-B10, B11, m3, M10. | poco-12; real-employee-412-light-slip-gaji.png; mock-M-40-light.png | Lihat audit F4; hapus fallback bank dan nama tenant; ikon `CreditCard`. |
| VMB-18 | Tab Ajukan, sheet (M-21) | Minor | Sheet "Mau mengajukan apa?" menyisakan teks "Ketuk area gelap untuk menutup" tepat di atas tepi bawah; tidak ada area aman bawah terlihat di EW (inset 0), perlu cek di HP. | real-employee-412-light-form-cuti.png | Pastikan `RequestTypeSheet` memakai `BottomSheet` (sudah ada `insets.bottom`); cek di HP. |
| VMB-20 | Reimburse hub dan form (M-31) | Minor | Chip status baris kedua ("Dikirim ke p…") terpotong di tepi kanan (scroll horizontal tanpa fade); tombol "Kirim · Rp 0" tersemat di bawah sementara keyboard Android tidak dikelola (RC6). | real-employee-412-light-tab-ajukan-reimburse.png; real-employee-412-light-form-reimburse.png | `behavior` Android `'height'` atau `KeyboardAvoidingView` tanpa kondisi; fade tepi pada chip. |
| VMB-21 | Dark mode (Beranda, Ajukan, Gaji, Profil, Persetujuan) | Minor | Tidak ada kegagalan kontras berat. Catatan: monogram putih di hero tetap menimpa jam (VMB-03); tile "Sisa cuti" kosong (VMB-12). | real-employee-412-dark-beranda.png; real-hrd-412-dark-beranda.png; real-hrd-412-dark-tolak-sheet.png | - |

## Cek lulus (centang satu per satu di laporan)
- [x] Setiap ID di atas punya status: **diperbaiki** (commit + test), **tidak terbukti** (alasan), atau **ditunda** (alasan + butuh keputusan siapa).
- [x] Test baru ada dan lulus; gate repo hijau.
- [x] Screenshot Terang dan Gelap layar yang disentuh sudah dibandingkan dengan mockup (belum diuji: verifikasi visual di perangkat fisik POCO X7 / Android native ditunda ke pemilik sesuai kesepakatan batch).
- [x] Tidak ada hex warna baru di layar/komponen, tidak ada string "PTI", "Perseverance", "Sapa", "BCA", "4821" yang baru.
- [x] Tidak ada file di luar kebutuhan temuan yang berubah.

## Laporan akhir
Format `../plan/00-aturan-dan-cara-kerja.md` §9, ditambah tabel: `ID | status | commit | test | catatan`.
