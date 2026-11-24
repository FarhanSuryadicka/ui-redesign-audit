# Fase P0-3 — Halaman error 500 / view tidak ada (reports, pengumuman stats, jadwal laporan, payroll_overtime, koreksi absen)

> Repo: **web** · Jumlah temuan di fase ini: **5** · Dasar: audit 24 Nov 2026 (`LAPORAN-AUDIT.md`)
> Aturan kerja: `PROMPT-MASTER-FIX.md` (wajib dibaca dulu) dan `../plan/00-aturan-dan-cara-kerja.md`.

## Tujuan
Halaman error 500 / view tidak ada (reports, pengumuman stats, jadwal laporan, payroll_overtime, koreksi absen). Perbaiki **hanya** temuan yang tercantum di bawah. Jangan merapikan hal lain.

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
| B01 | W-PRS-07 | Bug | `route('reports.scheduled.download')` tidak ada → RouteNotFoundException (500) di `/reports` begitu ada `ReportExport` dengan file tersimpan. Route sebenarnya `reports.exports.download`. | `resources/views/reports/index.blade.php:282`; `routes/web.php:652-653` | Ganti ke `route('reports.exports.download', $exp)`. |
| B02 | W-PRS-03 | Bug | `GET /announcements/{id}/stats` (non-JSON) render `view('announcements.stats')` yang tidak ada → 500. Tidak ada tautan juga. | `app/Http/Controllers/AnnouncementController.php:278`; `ls resources/views/announcements` = create/edit/index | Buat `announcements/stats.blade.php` (W-PRS-03) + tautan dari baris daftar. |
| B03 | W-PRS-07 | Bug | `GET /reports/schedules` render `reports.schedules.index` yang tidak ada → 500. | `app/Http/Controllers/ScheduledReportController.php:26`; tidak ada `resources/views/reports/schedules/` | Buat view jadwal laporan (G54) + tautan dari indeks. |
| B04 | W-PRS-10 | Bug | `GET /reports/payroll-overtime` render `reports.payroll_overtime` yang tidak ada → 500. Laporan F8d mengklaim "laporan gabungan disediakan via tautan silang" — route gabungan tidak dipakai sama sekali. | `app/Http/Controllers/ReportController.php:443`; `grep reports.payroll-overtime resources` = 0 | Buat view gabungan + tautan dari `reports/payrolls`/`overtimes`. |

### Sumber: `raw/audit-web-f8ab.md`

| ID | Layar | Severity | Temuan | Bukti | Usulan perbaikan |
|---|---|---|---|---|---|
| A01 | W-WKT-07 | Bug | `/attendances/corrections`, `/create` and `/{id}` return raw unstyled HTML (`<html><body><h1>Attendance Corrections</h1>`) because no `attendances/corrections/*.blade.php` view exists. The approve, reject and cancel routes have no UI anywhere. This leaves G31/G4 corrections undecidable on the web. | app/Http/Controllers/AttendanceCorrectionController.php:51-55,64-68,97-101; routes/web.php:391-406; `ls resources/views/attendances` (no corrections dir) | Build W-WKT-07 views (index, create, show + decision panel), following mockup web-management-waktu.html:342-366 |

## Cek lulus (centang satu per satu di laporan)
- [x] Setiap ID di atas punya status: **diperbaiki** (commit + test), **tidak terbukti** (alasan), atau **ditunda** (alasan + butuh keputusan siapa).
- [x] Test baru ada dan lulus; gate repo hijau.
- [x] Screenshot Terang dan Gelap layar yang disentuh sudah dibandingkan dengan mockup (atau tertulis "belum diuji: <alasan>" dan status fase BELUM SELESAI).
- [x] Tidak ada hex warna baru di layar/komponen, tidak ada string "PTI", "Perseverance", "Sapa", "BCA", "4821" yang baru.
- [x] Tidak ada file di luar kebutuhan temuan yang berubah.

## Laporan akhir
Format `../plan/00-aturan-dan-cara-kerja.md` §9, ditambah tabel: `ID | status | commit | test | catatan`.
