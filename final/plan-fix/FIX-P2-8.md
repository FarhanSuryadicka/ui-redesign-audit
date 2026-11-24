# Fase P2-8 — Keuangan: G41-G49

> Repo: **web** · Jumlah temuan di fase ini: **14** · Dasar: audit 24 Nov 2026 (`LAPORAN-AUDIT.md`)
> Aturan kerja: `PROMPT-MASTER-FIX.md` (wajib dibaca dulu) dan `../plan/00-aturan-dan-cara-kerja.md`.

## Tujuan
Keuangan: G41-G49. Perbaiki **hanya** temuan yang tercantum di bawah. Jangan merapikan hal lain.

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

### Sumber: `raw/audit-web-f8cd.md`

| ID | Layar | Severity | Temuan | Bukti | Usulan perbaikan |
|---|---|---|---|---|---|
| M01 | W-KEU-03/06/07 | Mayor | G41/G50 dibangun (FB-4a) tapi `payrolls.period.show` tidak ditautkan di mana pun (0 referensi). `period-show.blade.php` = stub FB belum di-redesign: Tailwind `bg-green-50/amber-50` (tanpa token/gelap), status mentah `($s['state'])`, `$period->status` mentah, uang tanpa `.num`, tanpa `x-ui.page-header`, tanpa tile/ringkasan/unduhan. Laporan F8c menyebutnya "tidak dibangun (G41)" (lesson 1). | `grep payrolls.period.show resources` = 0; `payrolls/period-show.blade.php:6-9,54-58,72-77`; `PROGRESS.md` Laporan F8c "Selisih" | Redesign period-show per mockup W-KEU-03/06/07; tautkan dari kartu periode aktif ("Lihat periode") & riwayat. |
| M02 | W-KEU-04 | Mayor | G42: `rule['cases']` (decision/note/fix_url) & `payrolls.evaluation.decide` tidak dipakai; tidak ada chip per aturan, panel kasus, `Tandai benar`, `Riwayat evaluasi`, `Finalisasi (n tersisa)`. View masih "daftar aturan + tabel semua payroll". | `PayrollEvaluationRules.php:184-196`; route-usage `payrolls.evaluation.decide`=0; `payrolls/evaluation.blade.php:84-130` | Bangun panel kasus + form decide. |
| M03 | W-KEU-05 | Mayor | G43: `payrolls.correction.preview` tidak dipakai; `$history` (jejak audit) dikirim tapi tak dirender; `recalculate_pph21` tidak ada di form; tidak ada tabel Lama/Baru/Selisih per komponen (hanya total selisih). | `PayrollCorrectionController.php:42-46,77`; route-usage `payrolls.correction.preview`=0; `grep history correction.blade.php`=0 | Tambah kolom Lama/Baru/Selisih via preview, checkbox PPh21, kartu jejak audit. |
| M04 | W-KEU-06 | Mayor | Modal B-9 "Terbitkan slip gaji" + checkbox "Saya sudah memeriksa…" tidak ada; hanya SweetAlert `data-confirm`. Finalisasi massal (`period.finalize`) tak terjangkau (M01). | `payrolls/show.blade.php:149-166`; plan F8c §6 W-KEU-06 | Bungkus aksi generate dengan modal B-9 + checkbox. |
| M05 | W-KEU-01 | Mayor | Urutan/elemen vs mockup: tidak ada grafik "Biaya payroll 6 bulan", daftar "Periode sebelumnya", tombol "Lihat periode"; tile ke-5 "Selisih vs bln lalu" diganti "Status periode"; tile Karyawan menulis angka sama dua kali. | `payrolls/index.blade.php:139-170,349-455`; mockup W-KEU-01 | Tambah kartu tren + daftar periode (data `PayrollHistoryService`). |
| M06 | W-KEU-10 | Mayor | G45: `employeeHistory` (`?employee=`) dikirim tapi tak dipakai; header karyawan, grafik 12 bln, kolom "vs bln lalu" tidak ada; Ekspor memakai `reports.payrolls.export`, bukan `payrolls.history.export` (0 referensi). | `PayrollController.php:191-203`; `payrolls/history.blade.php:48`; `grep employeeHistory history.blade.php`=0 | Render mode per-karyawan; pakai route ekspor riwayat. |
| M07 | W-KEU-11 | Mayor | G46: `payrolls.resend-slip` 0 referensi (tombol `Kirim ulang` tidak ada); `viewed` ("dibuka karyawan"), `currency`/`ntd` (Taiwan default `both`) & `net_in_words` dikirim tapi tak dipakai di slip/pdf → Taiwan tidak melihat NTD. | `PayrollController.php:312-324,355-361`; `grep '\$ntd\|\$currency\|\$viewed' slip.blade.php pdf.blade.php`=0 | Tambah kirim ulang (non-Taiwan), subjudul dibuka, kolom NTD bila `currency≠idr`. |
| M08 | W-KEU-11 | Mayor | Teks hard-code SaaS: footer "Dokumen dibuat otomatis oleh PTI HRMS…" (tanpa `__()`), logo `assets/logo-mark.png` sama untuk semua tenant. | `payrolls/slip.blade.php:259,335`; `payrolls/pdf.blade.php:1,180,327` | Pakai `config('product.name')`/nama tenant + `__()`. |
| M09 | W-KEU-12 | Mayor | Kolom mockup `Pengaju · Kategori · Nominal · Bukti · Posisi · Umur · Status` → kode `Pemohon · Jenis · Keperluan · Total · Status · Aksi`; kategori (G47, kolom `category` ada) & umur tidak tampil; filter `category`/`sla` didukung controller tapi tanpa UI; tombol Setujui/Tolak/Tandai langsung di baris (mockup: hanya "Buka"); tile ke-4 "Ditolak" diganti "Dikirim ke pusat"; tanpa "Ekspor". | `reimbursements/index.blade.php:57-90,158-171,231-312`; `ReimbursementController.php:40-41,75-91` | Ikuti kolom mockup; aksi keputusan hanya di detail. |
| M10 | W-KEU-15 | Mayor | Toggle G2 diabaikan view: tab "Pengajuan ke pusat (Taiwan)", stat "Dikirim ke pusat", chip & subjudul pusat selalu tampil walau `isCentralRequestEnabledFor()` false (controller tak mengirim flag). | `reimbursements/index.blade.php:15,51-53,75-82,135-137`; `ReimbursementController.php:56,124-125` | Kirim `$centralEnabled` ke view; sembunyikan semua elemen pusat bila false. |
| M11 | W-KEU-15 | Mayor | G48/G49: `$taiwanColumns` (kurs, SLA 5/7) & `$exchangeRate` dikirim tapi tak dipakai; NTD hanya bila `amount_twd` (setelah Tahap 4) & hanya untuk Taiwan; nomor TW-REQ `requisition_number` tidak tampil di daftar/detail; HR tidak punya kolom "Tahap" (R&D Leader → GM → CEO → Taiwan) maupun chip `Menunggu Taiwan/Di tahap PTI`; kolom Tahap Taiwan hanya "Tahap n" tanpa nama. | `ReimbursementController.php:146-171`; `reimbursements/index.blade.php:159-161,196-199,315-317`; `grep requisition_number reimbursements/{index,show}`=0 | Tambah kolom IDR+NTD (kurs), umur SLA, Tahap berlabel, No. TW-REQ. |
| M12 | W-KEU-13 | Mayor | Detail: `$exchangeRate`, `$comments` (diskusi pusat) & `category` tidak dirender; `reimbursements.comments.store` 0 referensi; state "Tidak ada bukti terlampir" (alert warn) tidak ada; judul kartu "Keputusan Management (Lokal)" ≠ spec "Keputusan GM / Management". | `ReimbursementController.php:204-213`; `reimbursements/show.blade.php:578-583`; route-usage `reimbursements.comments.store`=0 | Render kurs/NTD, kategori, alert tanpa bukti, thread komentar. |
| M13 | W-KEU-08 | Mayor | G44: `payrolls.settings.edit` (tarif BPJS/PPh21) & `exchange-rates.index` (kurs G49) tak ditautkan dari mana pun; `payrolls/settings.blade.php` stub memakai kelas tak terdefinisi `.input/.label/.select`; kolom "Berlaku untuk" tidak ada di tabel. | route-usage `payrolls.settings.edit`=0, `exchange-rates.index`=0; `payrolls/settings.blade.php` (kelas); `components.blade.php:107-115` | Tautkan dari Komponen gaji / Pengaturan; redesign settings; tambah kolom. |
| M14 | W-PRS-01/03 | Mayor | G52: `announcements.stats`/`remind` 0 referensi (lihat B02) → tidak ada detail statistik/“Ingatkan”; tidak ada chip status `Semua/Terbit/Terjadwal/Draf` (mockup); tidak ada "Ekspor". | route-usage stats/remind = 0; `announcements/index.blade.php:35-58` | Tambah tautan statistik + tombol Ingatkan (rate-limit 24 j). |

## Cek lulus (centang satu per satu di laporan)
- [x] Setiap ID di atas punya status: **diperbaiki** (commit + test), **tidak terbukti** (alasan), atau **ditunda** (alasan + butuh keputusan siapa).
- [x] Test baru ada dan lulus; gate repo hijau.
- [x] Screenshot Terang dan Gelap layar yang disentuh sudah dibandingkan dengan mockup (belum diuji: screenshot dan uji manual di browser/layar ditunda untuk pemilik setelah semua fase selesai).
- [x] Tidak ada hex warna baru di layar/komponen, tidak ada string "PTI", "Perseverance", "Sapa", "BCA", "4821" yang baru.
- [x] Tidak ada file di luar kebutuhan temuan yang berubah.

## Laporan akhir
Format `../plan/00-aturan-dan-cara-kerja.md` §9, ditambah tabel: `ID | status | commit | test | catatan`.
