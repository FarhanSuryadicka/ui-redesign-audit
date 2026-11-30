# Fase VIS-1b — Bug rekap, cuti, payroll, notifikasi, pengaturan, sidebar (B4–B12)

> Repo: **web**. Ukuran: M. Prasyarat: VIS-1a selesai.
> Aturan kerja: `PROMPT-MASTER-VISUAL.md`. ✔ Titik cek: pemilik mengecek angka setelah fase ini (mencakup VIS-1a).
> Tabel status lengkap B1–B12 ada di `VIS-1a.md`.

## Tujuan
Memperbaiki sisa bug data dan fungsi. Bug saling lepas: kerjakan satu per satu, commit per bug, test gagal dulu lalu perbaikan.

## Fakta kode & tugas

### B4. Rekap bulanan tidak menghitung hari depan
- `app/Services/AttendanceRecapService.php:41-42` `$end = endOfMonth()`; loop `:184` sampai `$end`; hari kerja tanpa absen dan tanpa cuti → `absent` `:250-251`. Hari setelah hari ini ikut dihitung alpa. Versi API `absentDaysThisMonth()` `:113-125` sudah benar (berhenti kemarin).
Tugas: hari > hari ini diberi kode kosong (`tone 'future'`, tidak dihitung apa pun); hari ini tanpa absen = "belum absen", bukan alpa; hari sebelum `join_date` kosong. Test di test rekap yang ada (`grep -rln "AttendanceRecapService\|attendances.recap" tests/Feature`).

### B5. Pengajuan cuti 0 hari kerja ditolak
- Validasi hanya `after_or_equal:start_date`: `app/Http/Controllers/Api/LeaveRequestController.php:64,94`, `app/Http/Controllers/LeaveRequestController.php:333,478`. Durasi `LeaveRequest::getDurationDaysAttribute()` `app/Models/LeaveRequest.php:82-90` (hari kerja via `AttendancePunctualityService::workDaysBetween`) bisa 0.
Tugas: tolak (422) bila jenis berbasis hari dan `workDaysBetween(...) === 0`, pesan "Tanggal yang dipilih bukan hari kerja." (`__()` + EN). Izin terlambat (`LATE_PERMISSION`) tidak terkena. Cari dulu apakah `LeaveService` sudah punya validasi durasi; pakai tempat itu bila ada. Test API + web.

### B6. Payroll
- Grafik "Biaya payroll 6 bulan": warna batang non-aktif `var(--info)` di `resources/views/payrolls/index.blade.php` (blok `@foreach ($recentPeriods as $rp)` sekitar `:219-232`); token `--info` **tidak ada** di `resources/css/app.css` maupun `clean-ui.css`, jadi batang transparan.
- Urutan: `app/Services/Payroll/PayrollHistoryService.php:149` `orderByDesc('period_month')`, lalu `PayrollController.php:152-155` `->take(-6)` mengira urut naik → bulan terbaru di kiri dan pemotongan 6 bulan salah.
- BPJS/PPh21: `PayrollController.php:74-83` menjumlahkan `PayrollDetail` dengan `name LIKE '%BPJS%'` / `'%PPh21%'`. Tanpa rincian (atau nama komponen "PPh 21") hasilnya Rp 0 walau potongan Rp 482.000.
- Label "Paid" bahasa Inggris di kartu "Periode sebelumnya" (`bukti/gm-pay-light.png`).
Tugas:
1. Ganti `var(--info)` dengan token yang ada (`--chart` untuk bulan lain, `--pr` untuk bulan berjalan). Urutkan `$recentPeriods` naik sebelum `take(-6)`. Tampilkan 6 bulan meski kosong (batang 0 dengan label).
2. BPJS/PPh21 dicocokkan lewat kode/kategori komponen bila tersedia (cek kolom `payroll_details`/`payroll_components`), bukan nama bebas. Bila tidak ada rincian sama sekali, tampilkan "—" dan "Rincian potongan tidak tersedia", bukan Rp 0.
3. Status periode diterjemahkan (pakai label status yang sudah ada di `lang`).
4. Cek ulang klaim audit "Dibayar tapi tombol finalisasi aktif" di `payrolls/period-show.blade.php`; bila masih ada, sembunyikan finalisasi saat status `paid`/terkunci. Tidak terlihat di audit 30 Nov.
5. Test: grafik berisi 6 bulan urut naik; total BPJS/PPh21 benar untuk komponen bernama "PPh 21".

### B7. Notifikasi ke penerima yang benar
- `app/Services/NotificationService.php:40` (cuti), blok lembur setelah `:78`, `:115-121` (reimburse), `:149` (wajah) memasukkan `$isSuperAdmin` → super admin (tanpa tenant) menerima item tenant.
- `:115-121`: penerima reimburse ditentukan izin `approve_reimbursements` dan status `pending` saja → Taiwan menerima reimburse lokal yang belum sampai pusat.
Tugas: hapus super admin dari notifikasi operasional tenant; Taiwan hanya menerima `central_request` berstatus `pending_taiwan`; Lead hanya `pending_lead`, CEO hanya `pending_ceo` (selaras `ApprovalInboxQuery`). Test per peran.

### B10. Kartu pengaturan terkunci
- `resources/views/settings/index.blade.php:43-46`: kartu Komponen gaji, Pengaturan payroll, Kurs, Integrasi punya `show` false untuk Admin; kartu yang `show` false dirender terkunci dengan catatan `$card['lockNote'] ?? __('Hanya Admin Perusahaan')` (`:97`). Admin melihat "Komponen gaji — Hanya Admin Perusahaan" yang salah.
Tugas: kartu yang tidak berhak tidak dirender sama sekali (prototipe Admin tidak punya kelompok Keuangan). Update test Pengaturan terkait.

### B11. Sidebar terpotong
- `resources/css/clean-ui.css:76-77` `.nav{overflow-y:auto}` dengan scrollbar disembunyikan (`width:0`). Saat submenu terbuka, item bawah tertutup blok bawah tanpa tanda bisa digulung.
Tugas: tampilkan scrollbar tipis (token warna) atau bayangan tepi bawah saat bisa digulung; submenu aktif tidak boleh mendorong item lain keluar layar di tinggi 800 px. Pengurangan item di VIS-3 akan membantu.

### B12. Jam masuk tertulis mati
- `resources/views/dashboard.blade.php:112` "Shift Reguler · lewat 08.00" dan `:423` "Shift Reguler 08.00" ditulis langsung, sementara jam masuk dari `AttendancePunctualityService::startTime()` (`app/Services/AttendancePunctualityService.php:102-111`, default `config('attendance.start_time')` 09:00).
Tugas: ambil nama shift dan jam dari service; test teks mengikuti setting.

## Cek lulus
- [x] Test baru untuk B4–B7, B10, B12 gagal sebelum dan lulus sesudah perbaikan.
- [x] Runtime (data VIS-0): GM badge sidebar = tombol Beranda = layar Persetujuan; Lead dan CEO melihat tombol keputusan pada langkahnya; angka hadir Beranda = Kehadiran dan jumlahnya = headcount; rekap November tanpa alpa setelah 26 Nov; grafik payroll 6 batang urut naik.
- [x] B9 dicek ulang dengan data VIS-0; bila masih salah, catat sebagai bug dan perbaiki di fase ini.
- [x] Gate hijau.

## Uji manual pemilik (✔ titik cek)
1. Login GM: bandingkan badge "Persetujuan" di sidebar, tombol di Beranda, dan jumlah di layar Persetujuan.
2. Login R&D Leader lalu CEO: buka pengajuan ke pusat yang menunggu Anda → stepper menandai langkah Anda, tombol Setujui/Tolak tampil.
3. Login GM: Beranda "Hadir" sama dengan halaman Kehadiran; daftar "Belum hadir" berisi jumlah yang sama dengan angkanya.
4. Coba ajukan cuti Sabtu–Minggu dari mobile → ditolak.
