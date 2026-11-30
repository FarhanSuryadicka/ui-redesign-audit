# Fase VIS-1 — Bug data & fungsi dari audit

> Repo: **web**. Ukuran: L. Prasyarat: VIS-0 selesai (data demo jujur).
> Aturan kerja: `PROMPT-MASTER-VISUAL.md`. ✔ Titik cek: pemilik mengecek angka setelah fase ini.

## Tujuan
Memperbaiki bug yang membuat angka atau tombol salah, apa pun desainnya. Tampilan tidak diubah di fase ini kecuali yang perlu untuk memperbaiki bug. Setiap bug: test gagal dulu, lalu perbaikan.

## Status verifikasi 30 Nov 2026 (kode `main` @ 5a3d4a7 + runtime)
| # | Bug audit 29 Nov | Status | Bukti |
|---|---|---|---|
| B1 | Stepper ke pusat hijau semua, tombol hilang, teks GM untuk semua | **MASIH ADA** | `bukti/gm-inbox-light.png`, kode di bawah |
| B2 | Angka hadir beda antar halaman; "Tidak masuk" ≠ isi daftar | **MASIH ADA** | `bukti/gm-home-light.png` (13/18) vs `bukti/gm-att-light.png` (Hadir 11; 11+2+3+5=21 dari 18); `bukti/lead-home-light.png` "Tidak masuk 4", daftar 3 |
| B3 | Badge persetujuan tidak sama | **MASIH ADA** | GM: sidebar 8, "Buka Inbox · 9", "Perlu tindakan 9"; Lead: sidebar 2, "Buka Inbox · 4" |
| B4 | Rekap bulanan menghitung hari depan sebagai alpa | **MASIH ADA** | kode di bawah |
| B5 | Cuti 0 hari di akhir pekan, saldo 12 → 12 | **MASIH ADA** | `bukti/gm-leave-light.png` Putri 28–29 Nov "0 hari 12→12" |
| B6 | Payroll: BPJS/PPh21 Rp 0, grafik 6 bulan 1 batang | **MASIH ADA** (sebagian data demo) | `bukti/gm-pay-light.png` |
| B7 | Notifikasi salah penerima (super admin, Taiwan) | **MASIH ADA** | kode di bawah |
| B8 | Taiwan baca-saja masih melihat tombol ubah | **SUDAH DIPERBAIKI** PERAN-3 (`eb45092`); Pratinjau/Slip per orang diizinkan pemilik | `bukti/tw-pay-light.png` |
| B9 | Grafik kehadiran datar, tren CEO kosong, rata-rata 8,5% | **ARTEFAK DATA** (riwayat absen hanya 1 orang) → cek ulang setelah VIS-0 | `bukti/ceo-home-light.png` |
| B10 | (baru) Kartu pengaturan terkunci bertuliskan "Hanya Admin Perusahaan" tampil untuk Admin | **BARU** | `bukti/admin-settings-light.png` |
| B11 | (baru) Menu sidebar terpotong tanpa tanda bisa digulung saat submenu terbuka | **BARU** | `bukti/gm-emp-light.png`, `bukti/gm-org-light.png` |
| B12 | (baru) Beranda menulis "lewat 08.00" padahal jam masuk 09:00 | **BARU** | `bukti/gm-home-light.png` vs `bukti/gm-att-light.png` ("Shift Reguler 09:00–17:00") |

## Fakta kode & tugas

### B1. Status ke pusat di layar Persetujuan
- `resources/views/approvals/index.blade.php:126,151,334,361,751` menganggap pengajuan masih bisa diputuskan hanya bila `status === 'pending'`. Status ke pusat adalah `pending_lead`, `pending_gm`, `pending_ceo`, `pending_taiwan` (lihat `app/Services/ApprovalInboxQuery.php:262,268,348-377,452-458`), jadi untuk ke pusat semua dianggap "sudah diputuskan": stepper hijau, `#detailFoot` (tombol) disembunyikan.
- Stepper `approvals/index.blade.php:175-189` selalu 3 langkah "Diajukan → GM / Management (Anda) → Selesai"; teks `:191` "GM atau Asisten GM boleh memutuskan…" untuk semua jenis dan peran.
- `ApprovalInboxQuery.php:519` mengirim `'status' => $record->status` mentah.
Tugas:
1. Di `ApprovalInboxQuery` (pemetaan baris, sekitar `:519`) tambahkan `can_decide` (bool, pakai `ApprovalAuthorizationService` yang sudah ada untuk aktor + record) dan `is_open` (status termasuk `pending*`). View dan JS memakai dua kunci ini, bukan `=== 'pending'`.
2. Untuk `central_request`: stepper 4 langkah Lead → GM → CEO → Kantor pusat Taiwan dari riwayat keputusan yang sudah ada (`ApprovalDecision` / `tier_history` yang dipakai API mobile, commit `4f0d3d9`); langkah selesai hijau + nama + waktu, langkah sekarang ditandai "(Anda)" hanya bila `can_decide`.
3. Teks kebijakan per jenis: lokal → "GM atau Asisten GM boleh memutuskan…"; ke pusat → "Langkah <n> dari 4. Setelah Anda, diteruskan ke <langkah berikut>." (`__()` + EN).
4. Test (perluas test persetujuan ke pusat yang ada, cari `grep -rln "central_request" tests/Feature`): Lead melihat tombol pada `pending_lead`, CEO pada `pending_ceo`, GM pada `pending_gm`; GM tidak melihat tombol pada `pending_ceo`; stepper menandai langkah yang benar.

### B2. Angka kehadiran satu definisi
- Beranda: `app/Http/Controllers/DashboardController.php:51-71` — hadir = semua `check_in` hari ini; terlambat = `late_status = 'late' OR late_minutes > 0`; tidak masuk = total − hadir − cuti.
- Halaman Kehadiran: `app/Http/Controllers/AttendanceController.php:829-880` — hadir/toleransi/telat dari jam `check_in` dibanding `AttendancePunctualityService::startTime()/toleranceEndTime()/lateFromTime()`, plus pengecualian WFH lewat `notes LIKE '%wfh%'`.
- Kartu "Tidak masuk hari ini": angka `resources/views/dashboard.blade.php:389` = `$attLeave + $absentCount` (cuti + belum absen), daftar di bawahnya hanya `away_today` (`DashboardController.php:542`, cuti/izin saja).
Tugas:
1. Satu sumber hitungan harian di service (mis. tambah method di `AttendancePunctualityService` atau `DashboardMetricsService`: `todayBreakdown(Carbon $date, ?Collection $employeeIds)` → `ontime, tolerance, late, leave(cuti/sakit/izin), not_checked_in, total`) memakai `AttendancePunctualityService::classify()` yang sudah dipakai rekap (`AttendanceRecapService.php:196`). Pakai di Beranda (semua peran), kartu Kehadiran, dan Beranda Lead (filter tim). Jumlah komponen harus = total karyawan aktif.
2. Kartu "Tidak masuk hari ini": daftar berisi cuti/izin **dan** belum absen (dengan label), atau angka hanya menghitung yang ada di daftar. Pilih yang pertama (prototipe "Belum hadir hari ini" berisi keduanya).
3. Test: dengan data campuran (tepat waktu, toleransi, telat, cuti, belum absen) angka Beranda = angka kartu Kehadiran = jumlah baris; jumlah = headcount.

### B3. Satu sumber jumlah persetujuan
- Tiga hitungan berbeda: sidebar `resources/views/components/sidebar.blade.php:21-64` (query inline per peran), Beranda `DashboardController.php:137` (`$pendingLeaves + $pendingOvertimes + $pendingReimbursements`), layar Persetujuan `ApprovalInboxQuery::summaryForUser()` `:128`. Juga `ApprovalNotificationPreferenceService::pendingApprovalsCount()` `:76`.
- Query GM di sidebar `:51-56` memakai `where(...)->orWhere(...)` tanpa pembungkus, sehingga hasilnya tidak sama dengan inbox.
Tugas:
1. Jadikan `ApprovalInboxQuery::summaryForUser()` satu-satunya sumber (total + per jenis). Sidebar, tombol Beranda, kartu "Perlu tindakan", badge item menu Cuti/Lembur/Reimburse memakai hasilnya (siapkan lewat view composer atau controller; jangan query di Blade).
2. `pendingApprovalsCount()` memanggil sumber yang sama.
3. Test: untuk GM, Lead, CEO, Taiwan dengan data campuran, badge sidebar = angka tombol Beranda = total di layar Persetujuan.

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
- [ ] Test baru untuk B1–B7, B10, B12 gagal sebelum dan lulus sesudah perbaikan.
- [ ] Runtime (data VIS-0): GM badge sidebar = tombol Beranda = layar Persetujuan; Lead dan CEO melihat tombol keputusan pada langkahnya; angka hadir Beranda = Kehadiran dan jumlahnya = headcount; rekap November tanpa alpa setelah 26 Nov; grafik payroll 6 batang urut naik.
- [ ] B9 dicek ulang dengan data VIS-0; bila masih salah, catat sebagai bug dan perbaiki di fase ini.
- [ ] Gate hijau.

## Uji manual pemilik (✔ titik cek)
1. Login GM: bandingkan badge "Persetujuan" di sidebar, tombol di Beranda, dan jumlah di layar Persetujuan.
2. Login R&D Leader lalu CEO: buka pengajuan ke pusat yang menunggu Anda → stepper menandai langkah Anda, tombol Setujui/Tolak tampil.
3. Login GM: Beranda "Hadir" sama dengan halaman Kehadiran; daftar "Belum hadir" berisi jumlah yang sama dengan angkanya.
4. Coba ajukan cuti Sabtu–Minggu dari mobile → ditolak.
