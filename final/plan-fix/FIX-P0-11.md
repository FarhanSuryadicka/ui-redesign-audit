# Fase P0-11 — Web: 500 berulang, matriks tak terbaca, halaman stub tanpa gaya

> Repo: **web** · Jumlah temuan di fase ini: **5** · Dasar: audit 24 Nov 2026 (`LAPORAN-AUDIT.md`)
> Aturan kerja: `PROMPT-MASTER-FIX.md` (wajib dibaca dulu) dan `../plan/00-aturan-dan-cara-kerja.md`.

## Tujuan
Web: 500 berulang, matriks tak terbaca, halaman stub tanpa gaya. Perbaiki **hanya** temuan di bawah. Jangan merapikan hal lain.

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

> **Catatan.** Temuan di fase ini terlihat di aplikasi yang berjalan (audit visual 24 Nov 2026). VWS-01 adalah bug runtime: `Cache::remember` menyimpan Collection model Eloquent, sedangkan `config/cache.php` memakai `serializable_classes => false`, sehingga permintaan kedua gagal (500). Perbaiki dengan menyimpan array sederhana (`->get(['id','name'])->toArray()`/`pluck`) bukan objek model, dan cari pola `Cache::remember` lain yang menyimpan model (`grep -rn "Cache::remember" app resources`). Tulis test yang memanggil halaman **dua kali berturut-turut** dengan cache store `array`/`database`.


### Sumber: `VISUAL-web-sisa.md` (bukti gambar di `evidence/`)

| ID | Layar | Severity | Temuan | Bukti | Usulan perbaikan |
|---|---|---|---|---|---|
| VWS-01 | Daftar karyawan (W-SDM-06) | Bug | `/employees` untuk manager_hrd, company_admin, super_admin: permintaan pertama 200, permintaan berikutnya 500 `ErrorException: Attempt to read property "id" on string` di `employees/index.blade.php:355` (loop `$shiftOptions`). Terbukti dengan dua GET berturut-turut (200 lalu 500) dan di log awal. Halaman utama modul SDM tidak bisa dibuka sampai cache kedaluwarsa (5 menit). CEO/Taiwan/R&D tidak terkena (tanpa bar massal). | real-manager_hrd-d-light-employees.index-500.png; real-manager_hrd-d-light-employees.index-200first.png | Penyebab: `Cache::remember('shift-options:..')` menyimpan Collection model, sedangkan `config/cache.php:134` `serializable_classes=false` membuat objek tidak bisa dibaca ulang. Cache hanya array: `Shift::orderBy('name')->pluck('name','id')->all()` dan pindahkan ke `EmployeeController@index` (juga menyelesaikan A37). |
| VWS-04 | Impor karyawan (W-SDM-10) | Bug | Subjudul menampilkan kunci terjemahan mentah `employees.import_subtitle`. Input file memakai kontrol bawaan browser ("Choose File No file chosen") di dalam area unggah. | real-manager_hrd-d-light-employees.import.index.png; mock-W-SDM-10-light.png | Tambah kunci `employees.import_subtitle` di `lang/id/employees.php` dan `lang/en`; ganti input dengan dropzone `x-ui` (stepper Unggah/Pratinjau/Selesai). |
| VWS-14 | Matriks bulanan (W-WKT-04) | Bug | Matriks tidak terbaca di 1280 px, terang maupun gelap, dan 375 px: kolom pertama (Karyawan) kosong, hanya menampilkan ikon sel libur; sel hari bergeser satu kolom ke kiri sehingga total (Hadir/Telat) menumpuk di tepi dan nama + avatar + departemen terlempar ke kolom paling kanan, saling menimpa ("C Tec", "D Techno", "Operationa"). Kolom total tidak sejajar, angka melayang. Mockup: kolom nama lengket, 30 hari rata, ringkasan H/T/C/A rapi, filter departemen berupa chip. | real-manager_hrd-d-light-attendances.matrix.png; real-manager_hrd-d-light-attendances.matrix-zoom.png; real-manager_hrd-d-dark-attendances.matrix.png; real-manager_hrd-m-light-attendances.matrix.png; mock-W-WKT-04-light.png | `attendances/matrix.blade.php` + `clean-ui.css`: jumlah `<td>` per baris tidak sama dengan `<th>` (sel nama hilang/pindah) atau `position:sticky` pada kolom nama merusak tata letak; cek perulangan baris dan CSS `.mx`/`.sticky`. |
| VWS-24 | Periode detail dan terkunci (W-KEU-03/06/07) | Bug | `/payrolls/period/2026-10` dan `/2026-11` (M01) tampil sebagai stub: subjudul "Tahapan: locked \| Status: locked" (token mentah), chip "Finalisasi (done)" / "Kunci Periode (todo)", dialog "Buka Kembali Periode ... Batal / Buka" muncul di sisi kiri dan menimpa konten tanpa overlay (dialog tidak tersembunyi), tabel polos tanpa gaya (header "Departemen / Status / Gaji Bersih", status "paid/draft" mentah), tanpa KPI, tanpa banner "terkunci". Tombol "Buka Kembali" tampil untuk manager_hrd (B10). | real-manager_hrd-d-light-payrolls.period-2026-10.png; real-manager_hrd-d-light-payrolls.period-2026-10-zoom.png; real-manager_hrd-d-light-payrolls.period-2026-11.png; real-manager_hrd-d-dark-payrolls.period.png; mock-W-KEU-07-light.png | `payrolls/period-show.blade.php`: restyle penuh (x-ui.page-header, stepper, tabel, `x-ui.modal` dengan `hidden`), peta status ke label ID. Halaman ini juga tidak ditautkan dari mana pun (M01). |
| VWS-31 | Pengaturan payroll dan kurs (W-KEU-08 terkait) | Bug | `/payrolls/settings` ("Pengaturan Payroll") dan `/settings/exchange-rates` ("Pengaturan Kurs IDR→TWD") terbuka tetapi tanpa gaya: label dan kontrol rapat tanpa kartu, `input type=date` dan select native, tombol tanpa jarak, tabel "Riwayat & Kurs Efektif 12 Bulan" berupa sel-sel mentah. Tidak ada tautan dari menu. | real-manager_hrd-d-light-payrolls.settings.png; real-manager_hrd-d-light-settings.exchange-rates.png | `payrolls/settings.blade.php` dan `settings/exchange-rates.blade.php`: pakai `x-ui.card`/`x-ui.field`, tambahkan tautan di Komponen gaji (M13). |

## Cek lulus (centang satu per satu di laporan)
- [x] Setiap ID di atas punya status: **diperbaiki** (commit + test), **tidak terbukti** (alasan), atau **ditunda** (alasan + butuh keputusan siapa).
- [x] Test baru ada dan lulus; gate repo hijau.
- [x] Screenshot Terang dan Gelap layar yang disentuh sudah dibandingkan dengan mockup (atau tertulis "belum diuji: <alasan>" dan status fase BELUM SELESAI).
- [x] Tidak ada hex warna baru di layar/komponen, tidak ada string "PTI", "Perseverance", "Sapa", "BCA", "4821" yang baru.
- [x] Tidak ada file di luar kebutuhan temuan yang berubah.

## Laporan akhir
Format `../plan/00-aturan-dan-cara-kerja.md` §9, ditambah tabel: `ID | status | commit | test | catatan`.
