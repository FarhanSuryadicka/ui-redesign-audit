# Fase VIS-8 — Penggajian + Laporan

> Repo: **web**. Ukuran: M. Prasyarat: VIS-7 selesai.
> Aturan kerja: `PROMPT-MASTER-VISUAL.md`. Bukti: `bukti/gm-pay-light.png`, `bukti/tw-pay-light.png`, `bukti/gm-rep-light.png`, `bukti/ceo-rep-light.png`, `bukti/tw-rep-light.png`. Halaman CEO "Biaya gaji" tidak dibuat (K4).

## Tujuan
Sesuai `PAGES.pay` (`prototipe-web.html:1023-1044`) dan `PAGES.rep` (:1065-1072). Payroll **tanpa penyetuju**: Management memfinalisasi sendiri (keputusan pemilik).

## Fakta kode (diverifikasi 30 Nov 2026)
- `resources/views/payrolls/index.blade.php` (902 baris). Data `app/Http/Controllers/PayrollController.php` (ringkasan `:74-83,150-183`, `recentPeriods` `:150-165`), `app/Services/Payroll/PayrollHistoryService.php`, `PayrollPeriodLockService::stage()` (tahap `data/evaluation/finalized/locked`, dipetakan `DashboardRolePayloadService.php:82`). Rute periode `payrolls.period.show`, finalisasi `payrolls.period.finalize`, rekap `payrolls.period.recap`, file bank (lihat `payrolls/period-show.blade.php:17-21,57-61`).
- Sekarang (GM): judul "Penggajian" · "Periode aktif Oktober 2026 · 1 slip"; kepala Komponen gaji, Per departemen, **Buat periode** (utama); kartu periode dengan stepper 4 lingkaran hijau + "Dibayar & terkunci" + Lihat periode; 5 kartu pastel (Total bruto, Potongan, Gaji bersih, Karyawan, Selisih); grafik 6 bulan (VIS-1b B6); Periode sebelumnya ("Paid"); filter bulan/tahun/departemen + chip status + **Filter** + Reset; tabel 18 baris dengan 17 "Belum Dikonfigurasi" + tombol merah "Proses" terpotong; kartu Total gaji bersih, Perlu dicek, Potongan wajib (BPJS/PPh21).
- Taiwan: sama tanpa tombol ubah (PERAN-3); NT$ tidak tampil per baris.
- Laporan: `resources/views/reports/index.blade.php` (360 baris). Judul "Pusat Laporan & Rekapitulasi HRMS"; Jadwal laporan + periode + departemen; 4 kartu pastel (Headcount, Turnover, Rata-rata masa kerja "3,7tahun", Absen tanpa keterangan); 8 kartu laporan masing-masing "Buka laporan" + unduh (16 tombol); grafik "Karyawan keluar per bulan" (semua 0); kartu Jadwal pengiriman.

## Target
**Penggajian** (GM; Taiwan baca-saja):
1. Kepala "Penggajian <bulan tahun>" · "Periode <cut-off awal> – <cut-off akhir> · dibayar <tanggal>" (dari pengaturan payroll yang ada). Aksi GM sebelum final: Komponen gaji, Riwayat periode (sekunder) + **Finalisasi & terbitkan slip** (utama, rute finalize yang ada, dengan konfirmasi). Sesudah final: File bank (sekunder) + **Unduh rekap** (utama). Bila periode bulan ini belum dibuat: satu tombol utama "Buat periode <bulan>". Taiwan: pill "Baca saja" + Per departemen.
2. Kartu periode: kiri `x-ui.steps` 4 tahap (Tarik data · cut-off; Hitung & periksa · n/n karyawan; Finalisasi · Management/oleh <nama>; Slip & rekap · tanggal/siap diunduh), kanan "Total gaji bersih" besar + (Taiwan: NT$ · kurs) + "<bulan lalu> Rp … · naik/turun x%".
3. Catatan: GM sebelum final `.note.ok` "Pemeriksaan otomatis lolos…" atau `.note.wn` daftar masalah (dari `reviewRules` yang ada); sesudah final "Payroll <bulan> final. Slip terbit …"; Taiwan `.note` "Baca saja. Rincian dan total gaji bisa dilihat; mengubah, finalisasi, dan unduh file bank hanya oleh Management. Nomor rekening disamarkan."
4. Tabel (tinggi maks ~460 px, gulir dalam): Karyawan, Gaji pokok, Tunjangan, Lembur ("—" bila 0), BPJS + PPh21, Gaji bersih (Taiwan: + NT$ di bawah), aksi "Rincian". Karyawan tanpa komponen gaji: baris abu dengan "Belum ada komponen gaji · Atur" (satu tautan ke komponen), bukan 17 tombol merah.
5. Grafik 6 bulan, Periode sebelumnya, Potongan wajib, dan 5 kartu pastel dipindah ke halaman Riwayat periode (`payrolls.history`) — prototipe tidak menampilkannya di halaman utama.
6. ⏸K4 CEO: tidak ada halaman baru (jawaban pemilik); menu "Biaya gaji" CEO menuju `reports.payrolls`, dan halaman itu diberi kepala "Biaya gaji" + strip 3 sel (bulan ini, bulan lalu, rata-rata per orang) + bar per departemen bila peran CEO.

**Laporan** (GM, CEO, Taiwan):
1. Kepala "Laporan" · "Periode <bulan tahun>"; aksi: seg Bulan ini / Kuartal / Tahun + "Unduh semua" (ekspor gabungan bila route ada; bila tidak, DATA BELUM ADA dan tombol tidak ditampilkan). Jadwal laporan pindah ke menu `…`.
2. Grid kartu ringkasan per modul (6 kartu, masing-masing **satu** klik ke laporan detail yang ada): Kehadiran (rata-rata %), Cuti & izin (hari dipakai · orang), Lembur (jam · biaya · orang), Penggajian (total), Pengajuan ke pusat (total · n pengajuan · n sampai Taiwan), Turnover (% · 12 bulan). Unduh per laporan ada di halaman detail.
3. Kartu "Kehadiran per departemen · <bulan>" (bar %).
4. Hapus 4 kartu pastel dan grafik "Karyawan keluar per bulan" dari halaman utama (tetap di laporan Turnover).

## Tugas
1. Susun ulang `payrolls/index.blade.php` dan `reports/index.blade.php`; pindahkan blok yang dikeluarkan ke `payrolls/history.blade.php` / laporan detail tanpa menghapus datanya.
2. Data: periode bulan berjalan, tahap, total bulan ini dan lalu, NT$ (pakai `PayrollNtdConverter` yang ada), ringkasan per modul laporan (pakai `ReportAnalyticsService` yang ada) di controller.
3. Jalan masuk pengganti submenu Penggajian (Riwayat, Komponen, Per departemen, Evaluasi) dan Laporan (per modul) ada di halaman → hapus submenu terkait.
4. 375 px: kartu periode menumpuk (stepper di atas total), tabel dapat digeser dengan kolom aksi menempel.

## Test
- Perbarui `PayrollPeriodLockTest`, `TaiwanPayrollReadOnlyTest`, `NavigationAndActionPermissionsTest`, test laporan yang memeriksa teks/tombol lama.
- Test baru: sebelum final GM melihat "Finalisasi & terbitkan slip", sesudah final melihat "Unduh rekap" dan tidak melihat finalisasi; Taiwan melihat NT$ per baris dan tidak ada `<form>` mutasi.

## Cek lulus
- [x] `pair.cjs` pay (GM, Taiwan) dan rep (GM, CEO, Taiwan), terang/gelap, 1280/375.
- [x] Alur GM di runtime: periode November → finalisasi → unduh rekap & file bank.
- [x] Gate hijau.
