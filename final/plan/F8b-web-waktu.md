# F8b · Web — Waktu (W-WKT-01 … W-WKT-16)

Ikuti `00-aturan-dan-cara-kerja.md`. Token `01`. Komponen `02` Bagian B (ID `B-n`, dibuat di F7 — **dipakai, jangan ditulis ulang**). Mockup: `final/web-management-waktu.html`. Repo `C:\PROJECT\External\System HR\web\`, branch `redesign/ui-v2`.

## Pembaruan 18 Nov — gap yang kini dibangun

Keputusan pemilik 18 Nov: gap yang dibutuhkan **dibangun** di fase backend (FB) sebelum fase ini. Daftar lengkap: `FB-00-triase-gap.md`.

**Prasyarat backend:** FB-2a (G4, G31–G34, G40), FB-2b (G35, G36), FB-3b (G9, G11, G37–G39) selesai.

| G | Layar / fallback lama | Kini dibangun penuh | FB |
|---|---|---|---|
| G31, G4 | Koreksi absen web tidak ada | Form + keputusan koreksi (W-WKT-07) | FB-2a |
| G32 | Antrean tinjauan dasar | `?review=1`, KPI, aturan otomatis, label terlambat (W-WKT-01/03) | FB-2a |
| G33 | Rekap tanpa kunci | Kunci/buka rekap + legenda H/T/C/S/A/L/O (W-WKT-04/05) | FB-2a |
| G34 | Evaluasi dasar | Teguran/SP, pola, tenggat, ubah keputusan (W-WKT-06) | FB-2a |
| G35 | Jadwal dasar | Publikasi, salin minggu, konflik, seret-lepas, isi dari cuti (W-WKT-08) | FB-2b |
| G36 | Libur dasar | Kalender tahun, impor SKB, dialog dampak (W-WKT-09) | FB-2b |
| G37, G9 | Cuti tanpa konteks | Kalender tim, saldo, bentrok, surat dokter, susulan (W-WKT-10/11/14) | FB-3b |
| G38 | Kuota dasar | Hangus/carry over, aksi massal, ledger (W-WKT-12/13) | FB-3b |
| G39, G11 | Lembur satu karyawan | Multi-karyawan, estimasi upah, override + alasan (W-WKT-15/16) | FB-3b |
| G40 | Detail absen dasar | Minta klarifikasi, peta, riwayat 30 hari (W-WKT-02) | FB-2a |

**Tetap fallback:** G32 terima massal (NANTI); G34 tanda tangan SP digital (NANTI; cetak PDF dengan garis tanda tangan kosong).

Teks lama di bawah yang berbunyi "jangan dibangun / pakai fallback" untuk G yang BANGUN dianggap digantikan oleh bagian ini; bila ragu, ikuti bagian ini dan `FB-00-triase-gap.md`.

## 1. Tujuan

Menggambar ulang modul **Waktu** untuk Management (Manager HRD/GM), Admin Perusahaan, dan tampilan baca-saja Taiwan: absensi harian + tinjauan absen, matriks & rekap bulanan, evaluasi keterlambatan, koreksi absen (usulan), jadwal kerja, libur nasional, cuti & izin + kuota, lembur.

Aturan (00 §3 butir 9): cuti, izin/sakit, lembur, koreksi absen = **satu keputusan** oleh GM / Asisten GM / Management. Teks status: `Menunggu GM / Management`. **Dilarang**: "Tier 1/2/3", tahap Finance, "persetujuan atasan langsung", "> Rp 5 jt". Batas lembur 40 jam/bulan per orang = peringatan (bukan penolakan otomatis).

Fase ini hanya tampilan; tidak mengubah route, controller, policy, validasi.

## 2. Prasyarat

- F7 selesai. Cek (dari `web\`): `ls resources/views/components/ui/{page-header,card,data-table,status,button,field,drawer,modal,tabs,empty,kpi}.blade.php` (11 file ada).
- F8a **tidak wajib** (file berbeda), tetapi bila dikerjakan lebih dulu tidak bertabrakan.
- Branch `redesign/ui-v2`, `git status` bersih, gate baseline dicatat.
- Jadwal kerja: route `/schedules` mati bila `SHIFT_SCHEDULING_ENABLED=false` (default, `config/attendance.php` baris 43) → untuk uji W-WKT-08 set `SHIFT_SCHEDULING_ENABLED=true` di `.env` lokal (**jangan commit `.env`**).
- Keputusan terbuka yang dibawa: O-F8b-1, O-F8b-2 (akhir file). Tanpa jawaban → ikuti "default".

## 3. File wajib dibaca

Mockup `web-management-waktu.html` W-WKT-01 … 16 (terang+gelap + catatan "Kenapa begini/State/Beda role/Temuan kode"). `02` B-1…B-13.

Kode:
- `routes/web.php` baris 245–345 (attendances, schedules, leave-requests, overtimes), baris 590–610 (holidays).
- `app/Http/Controllers/{AttendanceController (index 220, show 243, review 253, export, evaluation ±360–418, matrix ±430–517, adjustEvaluation ±600, finalizeEvaluation), AttendanceRecapController, ScheduleController, LeaveRequestController (index 28, quotas 128, quotaDetail 158, adjustQuota 204, create ±232, store ±283, show 357, approve 452, reject 474, cancel), OvertimeController (index 30, create 150, store 166, show 233, approve 278, reject 300), HolidayController}.php`.
- `app/Policies/{AttendancePolicy,LeaveRequestPolicy,OvertimePolicy,EmployeeSchedulePolicy}.php`, `app/Services/ApprovalAuthorizationService.php`, `app/Http/Middleware/EnsureShiftSchedulingEnabled.php`.
- Views: `attendances/{index (±300),show,evaluation,matrix,recap}.blade.php`, `schedules/index.blade.php`, `leave_requests/{index,show,create,quotas,quota_detail_modal}.blade.php`, `overtimes/{index,create,show}.blade.php`, `settings/holidays.blade.php`, `settings/_nav.blade.php`.
- Tes: `tests/Feature/{AttendanceManagementTest,AttendanceMatrixTest,AttendanceRecapTest,AttendanceReviewTest,AttendanceDateRangeFilterTest,AttendanceDualPhotoTest,LeaveManagementTest,LeaveDetailPageTest,LeaveCreateQuotaPanelTest,LeaveQuotaManagementTest,OvertimeManagementTest,HolidayManagementTest,ScheduleSettingsAndErrorPagesTest,SidebarLeaveOvertimeMenuTest,I18nLocalizationTest}.php` (+ `tests/Feature/*Schedule*`: `ls tests/Feature | grep -i schedul`).

## 4. File boleh diubah / dibuat

**MODIFY** (`web\`): `resources/views/attendances/{index,show,evaluation,matrix,recap}.blade.php`, `resources/views/schedules/index.blade.php`, `resources/views/leave_requests/{index,show,create,quotas,quota_detail_modal}.blade.php`, `resources/views/overtimes/{index,create,show}.blade.php`, `resources/views/settings/holidays.blade.php`, `resources/css/clean-ui.css` (kelas khusus halaman di bawah blok "Redesign v2"), `lang/en.json`, tes yang ekspektasi teksnya berubah.

**BARU**: tidak ada (tidak ada route/halaman baru; layar usulan tidak dibangun).

**JANGAN diubah**: `routes/*`, semua controller, policy, service, `app/Http/Requests/*`, `app/Models/*`, migrasi, `app/Http/Middleware/*`. Nama field form (`leave_type`, `start_date`, `end_date`, `reason`, `employee_id`, `overtime_date`, `start_time`, `end_time`, `decision`, `review_note`, `rejection_reason`, `year`, `amount`, `reason`). Kode huruf matriks absen yang dihasilkan controller (lihat langkah 7). Id/atribut yang dipakai JS di tiap view (cek dengan `grep -n "getElementById\|querySelector" <view>` sebelum mengubah markup).

## 5. Langkah bernomor

Satu langkah = satu perubahan; setiap langkah ada **cek:**. Gate penuh sebelum tiap commit.

### Grup A — absensi harian & tinjauan (W-WKT-01, 02, 03)

1. `attendances/index.blade.php`: header `x-ui.page-header` (`Kehadiran harian`; subjudul `Data masuk dari aplikasi (wajah + GPS).`), baris KPI `x-ui.kpi` dari variabel yang sudah ada di view (hadir/terlambat/cuti/belum absen), kartu "Perlu ditinjau" (`$reviewQueue`, `$reviewQueueTotal`, baris ±64–110) dengan `x-ui.card`, tabel utama memakai `x-ui.data-table` (kolom sekarang: `Karyawan | Tanggal | Masuk | Pulang | Telat | Status | Lokasi | Aksi`). **cek:** `php artisan test --compact --filter="AttendanceManagementTest|AttendanceDateRangeFilterTest"`.
2. Filter yang ada (`start_date`, `end_date`, `date` lama, `department_id`, `status`, `search`) dipertahankan; navigasi tanggal `‹ Selasa, 17 Nov 2026 ›` memakai parameter itu. **KPI-sebagai-filter** (klik tile = filter) hanya bila memakai parameter `status` yang sudah ada; selain itu tile bukan tautan.
3. `attendances/show.blade.php` (W-WKT-02): **tetap halaman penuh** (`attendances.show`, bukan drawer) — kode tidak punya endpoint fragmen. Tata ulang dengan B-3: kartu selfie masuk/pulang, skor wajah, peta/jarak, perangkat, catatan, lalu kartu keputusan. Form keputusan: `POST attendances.review` dengan `decision` ∈ `approved|rejected` dan `review_note` (opsional di server; **di UI wajib bila `rejected`** lewat atribut `required` bersyarat JS). Drawer mockup = **opsi O-F8b-1** (default: halaman).
4. Antrean "Absen perlu ditinjau" (W-WKT-03): halaman terpisah `?review=1` **tidak ada**; antrean ada sebagai kartu di `attendances.index` (`$reviewQueue`, status `pending`, `clarification_requested`, `clarification_received`). Tampilkan kartu itu dengan gaya B-3/B-4; **KPI "Di luar area / Wajah di bawah ambang / Rata-rata waktu tinjau", "Aturan otomatis", terima massal, label "Terlambat ditinjau" = G32** → tidak dibangun.
5. Role: tombol `Terima`/`Tolak` **hanya** bila `Gate::allows('decide', \App\Models\Attendance::class)` (Taiwan ditolak). Taiwan: footer teks `Baca saja`. **cek:** login `taiwan@aranus.local` → tidak ada tombol keputusan.

> Commit grup A.

### Grup B — matriks, rekap, evaluasi (W-WKT-04, 05, 06)

6. `attendances/recap.blade.php` (W-WKT-05): query yang ada `month`, `department_id`, `employment_type`, `search`; ekspor `attendances.recap.export` & `attendances.recap.detail-export`. Restyle: header + tile KPI + tabel B-4. **Tombol `Kunci rekap` dan banner gembok = G33** (tidak ada route kunci) → jangan ditampilkan.
7. `attendances/matrix.blade.php` (W-WKT-04): **kode huruf dan makna diambil dari kode** (legenda di view sekarang). Mockup memakai legenda baru `H T C S A L O`; kode lama `O=tepat waktu, T=toleransi, L=telat`. **JANGAN mengubah huruf/makna di controller; JANGAN menyalin legenda mockup** — render legenda dari data yang sekarang ada di view (O-F8b-2). Yang boleh: warna token + huruf (status tidak hanya warna), kolom tanggal 22 px, total di kanan, tooltip nama libur bila data tersedia. **cek:** `php artisan test --compact --filter=AttendanceMatrixTest`.
8. `attendances/evaluation.blade.php` (W-WKT-06): keputusan per kejadian lewat `POST attendances.evaluation.adjust` (`decision` ∈ `waived,makeup_day,leave_deduction,approved_deduction,payroll_penalty,recorded_only`; `reason` ≤500; `makeup_date` opsional) dan `POST attendances.evaluation.finalize`. Label tindakan di UI: `Dimaafkan` (waived), `Ganti hari kerja` (makeup_day), `Potong saldo cuti` (leave_deduction / approved_deduction), `Potong gaji / payroll` (payroll_penalty), `Dicatat saja` (recorded_only) — **ikuti teks yang sekarang di view/lang** (`attendances.*`); jangan menulis label baru yang berbeda makna. `Teguran/SP`, peringkat pola hari/jam, tanda tangan SP = G34.
9. Tombol `Finalisasi evaluasi` tetap memakai `data-confirm` (baris 21 view). Setelah finalisasi, kontrol keputusan terkunci sesuai perilaku controller; jangan menambah `Ubah keputusan`.

> Commit grup B.

### Grup C — koreksi, jadwal, libur (W-WKT-07, 08, 09)

10. **W-WKT-07 Koreksi absen: JANGAN dibangun** (tidak ada route/controller; `/attendances/corrections` = 404 dan akan menabrak route `attendances.show` bila ditambah). Jangan menambah menu. Catat G31.
11. `schedules/index.blade.php` (W-WKT-08) — **hanya bila fitur aktif**; sidebar sudah menyembunyikan (`$canViewSchedules`). Restyle: `x-ui.page-header`, grid hari × orang (tabel B-4 dengan sel berwarna + nama shift + jam), form `Shift baru` (`schedules.shifts.store`), `schedules.assign`, `schedules.swap` dipertahankan. `Salin minggu lalu`, `Publikasikan`, konflik, seret-lepas, keterisian = G35 → tidak dibangun. Query: `week`, `department_id`, `search`, `code`.
12. `settings/holidays.blade.php` (W-WKT-09): route `holidays.index` (GET `/settings/holidays`), `holidays.store`, `holidays.update`, `holidays.destroy`. Validasi (diverifikasi): `name` required max 255; `date` required date **unique `holidays,date`**; `is_joint_leave` boolean; `description` ≤1000. Restyle: header, kartu daftar/tabel, modal tambah (B-9). Kalender tahun, `Impor SKB 2027`, dampak ke jadwal/cuti = G36 → tidak dibangun.

> Commit grup C.

### Grup D — cuti & izin (W-WKT-10 … 14)

13. `leave_requests/index.blade.php` (W-WKT-10): kolom sekarang `Karyawan | Jenis cuti | Periode | Sisa Kuota | Status | Aksi`; query `status`, `leave_type`, `department_id`, `search`, `date`, `month`, `year`. Restyle B-4; header tombol `Kuota cuti` (`leave-requests.quotas`) dan `Ajukan atas nama` (`leave-requests.create`, hanya bila `$isHrdOrAdmin`-setara: punya `manage_leave`). Status: `Menunggu` (warn+clock) dengan sub teks **`menunggu keputusan GM / Management`**, `Disetujui` (ok+check), `Ditolak` (dg+x), `Dibatalkan` (n+minus). Kalender tim minggu ini, `sebelum → sesudah`, ikon bentrok = G37 (hanya tampilkan bila data sudah ada di view sekarang).
14. `leave_requests/show.blade.php` (W-WKT-11): tata B-3: ringkasan, timeline `Diajukan → GM / Management → Selesai` (3 langkah, **bukan** tier), lampiran, kolom `Catatan pemutus` (`rejection_reason` required min 3 max 500 saat tolak), tombol `Tolak`/`Setujui` hanya bila `Gate::allows('approve', \App\Models\LeaveRequest::class)`. `POST leave-requests.approve|reject|cancel`. Teks dikunci tes `I18nLocalizationTest`: `Detail Pengajuan Cuti`, `Riwayat`, `Decision` (EN) — jangan mengubah kuncinya.
15. `leave_requests/quotas.blade.php` (W-WKT-12): query `year`; tombol `Atur kuota massal`, bar `Hangus ≤30 hari`, `Carry over aktif` = G38 → tidak dibangun; tampilkan tabel saldo yang ada + `Ekspor` bila route ada (VERIFIKASI; kalau tidak ada, jangan tampilkan).
16. `leave_requests/quota_detail_modal.blade.php` (W-WKT-13; sebenarnya halaman penuh `leave-requests.quota-detail`): ledger mutasi = tabel `adjustments` yang sudah dikirim controller; form penyesuaian `POST leave-requests.adjust-quota` (`year` required integer 2020–2035; `amount` required integer between -30..30; `reason` required min 3 max 255) — hanya bila `Gate::allows('manageQuota', \App\Models\LeaveRequest::class)`. Pesan saldo negatif datang dari server.
17. `leave_requests/create.blade.php` (W-WKT-14): field `employee_id` (wajib bila `manage_leave`/super_admin), `leave_type` required, `start_date`/`end_date` (`date_format:Y-m-d`, `end ≥ start`), `reason` required max 1000 (pesan server `Alasan pengajuan cuti wajib diisi.`, `Tanggal selesai cuti harus sama atau setelah tanggal mulai.`). Panel saldo (`$balance`) dan `$teamLeaves` yang ada → kartu B-3. Teks mockup `Tetap diputuskan satu kali oleh GM / Asisten GM / Management.` ditaruh sebagai subjudul. Hitung hari kerja rinci (rentang − akhir pekan − libur), centang `pengajuan susulan`, lampiran = G37.

> Commit grup D.

### Grup E — lembur (W-WKT-15, 16)

18. `overtimes/index.blade.php` (W-WKT-15): tile KPI (ada `summary['over_limit']`), tabel `Karyawan | Tanggal | Durasi | Alasan | Status | …`, panel kapasitas 40 jam per orang (`$cap['percent']`, `over_limit` — **sudah ada**, baris ±205): tampilkan bar progres B-3/`.prog` — merah (`--dg`) bila lewat batas, kuning (`--wr`) bila >30 jam. Status `Menunggu` → `menunggu keputusan GM / Management`. Query `status`, `date`, `department_id`, `search`.
19. `overtimes/create.blade.php` (W-WKT-16): form **satu karyawan** (field `employee_id`, `overtime_date`, `start_time`, `end_time`, `reason`; validasi diverifikasi: semua required; waktu `H:i`; `reason` ≤500). Multi-karyawan, estimasi upah, override batas dengan alasan = G39 → tidak dibangun. Gate: `Gate::authorize('create', Overtime::class)` (Taiwan ditolak; butuh `manage_overtime`).
20. `overtimes/show.blade.php`: `POST overtimes.approve|reject` (`rejection_reason` required min 3 max 500) hanya bila `Gate::allows('approve', Overtime::class)`.

> Commit grup E.

### Grup F — bahasa & tes

21. Teks baru → `__()` + `lang/en.json`; `php scripts/check-translations.php lang/en.json app resources/views`.
22. Perbarui tes yang ekspektasi teksnya berubah (hanya teks). Gate penuh.

## 6. Spesifikasi per layar

Matriks izin (dasar semua layar; diverifikasi dari `routes/web.php`, policy, seeder):

| Fitur | super_admin | manager_hrd (GM) | company_admin | ceo | rd_leader | taiwan_account |
|---|---|---|---|---|---|---|
| `/attendances*` (permission `view_attendance`) | ya | ya | ya | **403** (tidak punya `view_attendance`) | ya | ya (baca) |
| keputusan absen (`attendances.review`, `evaluation.adjust/finalize`) — `AttendancePolicy::decide` hanya menolak Taiwan | ya | ya | ya | — | ya* | **403** |
| `/schedules` (flag aktif + `EmployeeSchedulePolicy`) | ya | ya | ya | — | ya (lihat) | lihat saja |
| `/leave-requests*` lihat (`canViewLeaveRequests`: `manage_leave`/super_admin/taiwan) | ya | ya | ya | **403** | **403** | ya (baca) |
| setuju/tolak cuti (`role:super_admin,company_admin,manager_hrd` + `approve_leave`) | ya | ya | ya | 403 | 403 | 403 |
| ajukan cuti atas nama | ya | ya | ya | — | — | **tombol tidak ada** |
| atur kuota (`manageQuota`: `manage_leave`, bukan Taiwan) | ya | ya | ya | — | — | 403 |
| `/overtimes` lihat (`canViewOvertimes`) | ya | ya | ya | 403 | 403 | ya (baca) |
| buat lembur (`create`: `manage_overtime`, bukan Taiwan) | ya | ya | ya | — | — | 403 |
| setuju/tolak lembur | ya | ya | ya | 403 | 403 | 403 |
| `/settings/holidays` (lihat) | ya | ya | ya | — | — | baca (VERIFIKASI `HolidayController` Gate) |

\*`rd_leader` memiliki `view_attendance` dan `AttendancePolicy::decide` tidak menolaknya; sidebar-nya menampilkan tautan cuti/lembur yang berujung 403 (temuan lama; **jangan diubah di F8b**, catat di laporan).

> `Taiwan` membuka layar ini: banner `Mode baca saja` (shell F7) dan **tidak ada** tombol tulis. `company_admin`: layar sama dengan Management (tidak ada pembatasan tambahan pada modul Waktu).

---

### W-WKT-01 · Absensi · Kehadiran harian

- **Route:** `attendances.index` · `GET /attendances` · `AttendanceController@index` (query `start_date`, `end_date`, `date`, `department_id`, `status`, `search`). Ekspor: `attendances.export`.
- **View:** `attendances/index.blade.php`. **Role:** matriks (tanpa CEO).
- **Layout atas→bawah:** `x-ui.page-header` (`Kehadiran harian`; subjudul `Data masuk dari aplikasi (wajah + GPS).`; aksi `Ekspor`) → navigasi tanggal (`‹ tanggal ›`) → 4 tile KPI (`Hadir`, `Terlambat`, `Cuti / izin`, `Perlu ditinjau`) → kartu "Perlu ditinjau" (`$reviewQueue`) → toolbar (`Cari karyawan`, `Departemen`, `Status`) → `x-ui.data-table` (kolom: Karyawan, Tanggal, Masuk, Pulang, Telat (rata kanan `num`), Status (B-5), Lokasi (jarak; merah `--dg` + ikon `pin` bila di luar radius), Aksi `Buka`).
- **State:** kosong → `x-ui.empty` `Belum ada absen hari ini` (hari libur: `alert info` `Libur nasional` bila data tersedia di view); memuat — server-render; error — flash; tanpa izin 403 — halaman galat F7 (CEO); read-only Taiwan — tanpa tombol keputusan.
- **Gelap:** token. Skor wajah < ambang = `--dg` + teks, bukan warna saja.
- **USULAN:** KPI sebagai filter klik; alert kuning "Gagal sinkron face-service" (G32).

### W-WKT-02 · Detail absen

- **Route:** `attendances.show` · `GET /attendances/{attendance}` · `@show`; keputusan: `attendances.review` · `POST /attendances/{attendance}/review`.
- **View:** `attendances/show.blade.php` (halaman penuh; drawer = O-F8b-1).
- **Layout:** `x-ui.page-header` (`Detail absen`, tautan kembali) → grid 2 kolom: kiri foto selfie masuk/pulang (`AttendanceDualPhotoTest` — dua foto; pertahankan), kanan data (jam, lokasi + jarak, skor wajah vs ambang, perangkat bila ada) → kartu keputusan: field `Catatan` (`review_note`, ≤500), tombol `Tolak` (`danger`, `decision=rejected`, catatan **wajib di UI**) dan `Terima` (`ok`, `decision=approved`).
- **Validasi:** `decision` required in `approved,rejected`; `review_note` nullable string max 500.
- **State:** foto tidak tersedia → kotak abu `Foto tidak tersedia` + tombol `Terima` dinonaktifkan; sudah diputuskan → status + catatan (tanpa tombol).
- **USULAN:** `Minta klarifikasi` dari web, peta mini, riwayat 30 hari (G40).

### W-WKT-03 · Absen perlu ditinjau

- **Route:** `attendances.index` (kartu `$reviewQueue`); `?review=1` **tidak ada** (G32). **View:** `attendances/index.blade.php` baris ±64–110.
- **Layout:** kartu B-3 `Perlu ditinjau` + hitungan; daftar baris: avatar, nama, alasan/status (`pending` / `clarification_requested` = `Menunggu jawaban karyawan` / `clarification_received` = `Jawaban diterima`), tombol `Buka`.
- **State:** kosong → `x-ui.empty` `Semua absen sudah ditinjau`.
- **USULAN:** semua KPI atas, aturan otomatis, terima massal (G32).

### W-WKT-04 · Matriks bulanan

- **Route:** `attendances.matrix` · `GET /attendances/matrix` · `AttendanceController@matrix`. **View:** `attendances/matrix.blade.php`. **Role:** matriks (tanpa CEO).
- **Layout:** `x-ui.page-header` (`Matriks bulanan`; subjudul periode) → toolbar (navigasi bulan, `Cari karyawan`, chip departemen, `Cetak`, `Ekspor` bila route ada) → legenda (dari kode) → grid tabel (nama sticky kiri, kolom hari 22 px, total kanan; sel = **huruf + warna**; hari belum terjadi = titik abu).
- **State:** kosong bulan → `x-ui.empty` `Belum ada data absensi bulan ini`.
- **Catatan:** legenda kode lama dipertahankan (O-F8b-2). Bulan terkunci/klik sel koreksi = G31/G33.

### W-WKT-05 · Rekap bulanan

- **Route:** `attendances.recap` · `GET /attendances/recap` · `AttendanceRecapController@index` (`month`, `department_id`, `employment_type`, `search`); ekspor `attendances.recap.export`, `attendances.recap.detail-export`. **View:** `attendances/recap.blade.php`.
- **Layout:** header (`Rekap bulanan`; aksi `Ekspor`) → 3 tile (rata-rata kehadiran, kejadian terlambat, cuti·sakit·alpa) → grafik batang harian + garis target bila data ada → tabel per karyawan diurutkan masalah dulu (bila controller sudah mengurutkan; jangan mengubah query).
- **USULAN:** `Kunci rekap` + modal + `Buka kunci` + kolom Toleransi (G33).

### W-WKT-06 · Evaluasi keterlambatan

- **Route:** `attendances.evaluation` · `GET /attendances/evaluation` (`month`, `year`, `department_id`, `status`, `search`); keputusan `attendances.evaluation.adjust` (`POST /attendances/evaluation/{attendance}/adjust`); `attendances.evaluation.finalize` (`POST`). **View:** `attendances/evaluation.blade.php`.
- **Layout:** header (`Evaluasi keterlambatan`; subjudul `attendances.evaluation_subtitle`) + `Finalisasi evaluasi` (`data-confirm`) → tile (≥3× terlambat, menunggu keputusan, potong gaji draf) → daftar/tabel per kejadian dengan pilihan tindakan.
- **Validasi adjust:** `decision` required in `waived,makeup_day,leave_deduction,approved_deduction,payroll_penalty,recorded_only`; `reason` nullable max 500; `makeup_date` nullable date.
- **State:** kosong → `x-ui.empty` `Tidak ada keterlambatan bulan ini`; setelah finalisasi → kontrol terkunci (perilaku controller).

### W-WKT-07 · Koreksi absen — **USULAN, jangan dibangun** (G31)

Tidak ada route/controller/view. Mockup menyatakan sendiri "Temuan kode: belum ada fitur koreksi absen di web". Jangan membuat `/attendances/corrections`. Kartu "Koreksi absen" di inbox/beranda juga tidak ditampilkan.

### W-WKT-08 · Jadwal kerja mingguan

- **Route:** `schedules.index` `GET /schedules` (`week`, `department_id`, `search`, `code`), `schedules.shifts.store`, `schedules.assign`, `schedules.swap` (semua di balik `EnsureShiftSchedulingEnabled` → **404 bila flag mati**). **View:** `schedules/index.blade.php`. **Role:** `EmployeeSchedulePolicy` (lihat: super_admin, company_admin, manager_hrd, taiwan, `view_attendance`/`manage_employees`; ubah: bukan Taiwan).
- **Layout:** `x-ui.page-header` (`Jadwal kerja`; subjudul minggu) + `Shift baru` → grid tabel hari × karyawan; sel = `kode shift + jam` berwarna token (bukan warna saja).
- **State:** flag mati → 404 standar F7; kosong → `x-ui.empty` `Belum ada jadwal minggu ini`.
- **USULAN:** `Salin minggu lalu`, `Publikasikan`, deteksi konflik, seret-lepas, baris keterisian, notifikasi (G35).

### W-WKT-09 · Libur nasional & cuti bersama

- **Route:** `holidays.index` · `GET /settings/holidays`; `holidays.store` (`POST`), `holidays.update` (`PUT /settings/holidays/{holiday}`), `holidays.destroy` (`DELETE`). `HolidayController`. **View:** `settings/holidays.blade.php`.
- **Layout:** header (`Libur nasional & cuti bersama`; aksi `Tambah libur`) → tabel libur (tanggal, nama, `Cuti bersama` badge bila `is_joint_leave`, aksi ubah/hapus) → modal tambah/ubah (B-9) dengan field `Nama`, `Tanggal`, `Cuti bersama` (toggle), `Catatan`.
- **Validasi:** lihat langkah 12. Tanggal ganda → error server pada field `date`.
- **Teks kode:** libur & cuti bersama tidak memotong kuota (per `is_joint_leave`; teks penjelasan hanya bila sudah ada di view).
- **USULAN:** kalender tahun, `Impor SKB`, dialog dampak (G36).

### W-WKT-10 · Cuti & izin · daftar

- **Route:** `leave-requests.index` · `GET /leave-requests` · `LeaveRequestController@index`. **View:** `leave_requests/index.blade.php`. **Role:** matriks (CEO/rd_leader 403).
- **Layout:** header (`Cuti & izin`; subjudul `{N} menunggu keputusan GM / Management`; aksi `Kuota cuti`, `Ajukan atas nama`) → tab/chip status (`Menunggu`, `Disetujui`, `Ditolak`, `Semua`) → toolbar (cari, jenis cuti, departemen, bulan) → tabel (langkah 13).
- **State:** kosong → `x-ui.empty` `Tidak ada pengajuan menunggu`; Taiwan baca-saja: tanpa tombol `Ajukan atas nama`.

### W-WKT-11 · Cuti · detail

- **Route:** `leave-requests.show` · `GET /leave-requests/{leaveRequest}` · `@show`; aksi `approve`/`reject`/`cancel` (`POST`). **View:** `leave_requests/show.blade.php`.
- **Layout:** header (jenis + nomor/ID bila ada), kartu ringkasan (karyawan, tanggal, durasi, sisa kuota), alasan, lampiran, timeline 3 langkah, kartu keputusan (hanya yang berhak).
- **Validasi tolak:** `rejection_reason` required string min 3 max 500.
- **State:** disetujui → timeline hijau + tombol `Batalkan cuti` **hanya bila sudah ada di view sekarang**; ditolak → langkah merah (`--dg`) + alasan.
- **USULAN:** `Surat dokter wajib` blokir Setujui, kalender tim hari tanpa pengganti (G37).

### W-WKT-12 · Kuota cuti

- **Route:** `leave-requests.quotas` · `GET /leave-requests/quotas` (`year`, `search`, `department_id`?). **View:** `leave_requests/quotas.blade.php`. **Role:** lihat; `manageQuota` untuk ubah.
- **Layout:** header (`Kuota cuti`; subjudul kebijakan dari `settings.leave-policy` bila ada; aksi `Atur kebijakan` → `route('settings.leave-policy')` [bila boleh]) → tile ringkas yang datanya ada → tabel saldo (bar sisa, tanggal hangus) → baris → `leave-requests.quota-detail`.
- **USULAN:** tile `Hangus ≤30 hari`/`Carry over aktif`, aksi massal tambah/kurang/perpanjang (G38).

### W-WKT-13 · Kuota · detail karyawan

- **Route:** `leave-requests.quota-detail` · `GET /leave-requests/quotas/{employee}` (`year`); `leave-requests.adjust-quota` · `POST …/adjust`. **View:** `leave_requests/quota_detail_modal.blade.php` (halaman penuh).
- **Layout:** tautan `← Kuota cuti` → header karyawan → tile (Jatah, Terpakai, Sisa) → ledger (tabel `adjustments`: tanggal, jumlah (+/−), alasan, pelaku) → form `Sesuaikan kuota` (modal B-9; `year`, `amount` −30..30, `reason` min 3).
- **State:** kosong → `Belum ada penyesuaian kuota`; saldo negatif → galat server.

### W-WKT-14 · Form ajukan cuti atas nama karyawan

- **Route:** `leave-requests.create` · `GET /leave-requests/create` (`employee_id`, `year`); `leave-requests.store` · `POST /leave-requests`. **View:** `leave_requests/create.blade.php`.
- **Layout:** `x-ui.page-header` (`Ajukan cuti atas nama karyawan`; subjudul `Untuk karyawan tanpa akses aplikasi atau pengajuan susulan. Tetap diputuskan satu kali oleh GM / Asisten GM / Management.`) → bagian `Karyawan` (pilih karyawan + chip saldo) → `Jenis cuti` (kartu pilihan) → `Tanggal` → `Alasan` → panel kanan saldo & rekan cuti (`$balance`, `$teamLeaves`) → `.sticky-act` (`Batal`, `Ajukan`).
- **Validasi:** langkah 17. Galat → `is-invalid` + `err`.

### W-WKT-15 · Lembur · daftar

- **Route:** `overtimes.index` · `GET /overtimes` · `OvertimeController@index` (`status`, `date`, `department_id`, `search`). **View:** `overtimes/index.blade.php`.
- **Layout:** header (`Lembur`; subjudul `Batas 40 jam / orang / bulan`; aksi `Ekspor` bila route ada, `Ajukan lembur` [bila `create` diizinkan]) → tile KPI (total jam, menunggu, lewat batas) + banner bila ada yang lewat → tabel + panel kapasitas 40 jam.
- **State:** kosong → `Belum ada lembur bulan ini`; Taiwan baca-saja tanpa aksi.

### W-WKT-16 · Form ajukan lembur

- **Route:** `overtimes.create` · `GET /overtimes/create`; `overtimes.store` · `POST /overtimes` (`role:super_admin,company_admin,manager_hrd` + `manage_overtime`). **View:** `overtimes/create.blade.php`.
- **Layout:** header → `Karyawan` (satu pilihan) → `Waktu` (tanggal, mulai, selesai) → `Alasan` → `.sticky-act`.
- **Validasi:** langkah 19. Jam selesai sebelum mulai → galat server/klien di field.
- **USULAN:** multi-karyawan, estimasi upah, peringatan batas per chip, override dengan alasan (G39).

## 7. Potongan kode

**Kode 1 — status cuti/lembur tanpa "Tier" (Blade):**
```blade
@php
    $map = ['pending' => ['warn', 'clock', __('Menunggu GM / Management')], 'approved' => ['ok', 'check', __('Disetujui')], 'rejected' => ['dg', 'x', __('Ditolak')], 'cancelled' => ['n', 'minus', __('Dibatalkan')]];
    [$tone, $icon, $label] = $map[$leave->status] ?? ['n', 'minus', $leave->status];
@endphp
<x-ui.status :tone="$tone" :icon="$icon">{{ $label }}</x-ui.status>
```
(VERIFIKASI nilai `status` model `LeaveRequest`/`Overtime`: `grep -rn "'pending'" app/Models/LeaveRequest.php`.)

**Kode 2 — tombol keputusan hanya untuk yang berhak (mengikuti policy, tidak mengubahnya):**
```blade
@can('approve', \App\Models\LeaveRequest::class)
    <form method="POST" action="{{ route('leave-requests.reject', $leave) }}" data-confirm="{{ __('Tolak pengajuan ini?') }}">
        @csrf
        <x-ui.field name="rejection_reason" :label="__('Catatan pemutus')" :hint="__('Wajib diisi bila menolak.')" />
        <x-ui.button variant="danger" type="submit" icon="x">{{ __('Tolak') }}</x-ui.button>
    </form>
    <form method="POST" action="{{ route('leave-requests.approve', $leave) }}">@csrf
        <x-ui.button variant="ok" type="submit" icon="check">{{ __('Setujui cuti') }}</x-ui.button>
    </form>
@endcan
```
(VERIFIKASI `@can('approve', LeaveRequest::class)` memakai `LeaveRequestPolicy::approve` → `Response`; uji dengan login Taiwan: harus tidak tampil.)

**Kode 3 — bar kapasitas lembur (token, bukan hex):**
```blade
<div class="prog"><i style="width: {{ $cap['percent'] }}%; background: {{ $cap['over_limit'] ? 'var(--dg)' : ($cap['hours'] > 30 ? 'var(--wr)' : 'var(--ok)') }}"></i></div>
<span class="num">{{ \App\Support\CompactNumber::decimal($cap['hours'], 1) }} / 40 {{ __('jam') }}</span>
@if ($cap['over_limit'])<x-ui.status tone="dg" icon="alert">{{ __('Lewat batas') }}</x-ui.status>@endif
```
(VERIFIKASI nama method `CompactNumber::decimal` dan kunci `$cap['hours']` di `overtimes/index.blade.php` baris ±205–207 — pakai yang sudah dipakai di sana.)

**Kode 4 — baris sel jadwal (nama + jam, bukan warna saja):**
```blade
<td><span class="shift s-{{ $shift->code }}"><b>{{ $shift->name }}</b><small>{{ substr($shift->start_time, 0, 5) }}–{{ substr($shift->end_time, 0, 5) }}</small></span></td>
```
CSS warna shift lewat token (`--tile1..4`), bukan hex.

## 8. Cek lulus

Gate (dari `web\`): [ ] `vendor/bin/pint --test` [ ] `vendor/bin/phpstan analyse --memory-limit=2G --no-progress` [ ] `php artisan test --compact` [ ] `php scripts/check-translations.php lang/en.json app resources/views`.

Grep:
- [ ] `grep -rniE "tier [123]|tier 1|finance|persetujuan atasan|atasan langsung|> ?Rp 5" resources/views/attendances resources/views/leave_requests resources/views/overtimes resources/views/schedules resources/views/settings/holidays.blade.php` → kosong.
- [ ] `grep -rniE "#[0-9A-Fa-f]{6}\b|E0182D|8B0D1A" resources/views/attendances resources/views/leave_requests resources/views/overtimes resources/views/schedules resources/views/settings/holidays.blade.php` → kosong.
- [ ] `grep -rniE "perseverance|pti\.co\.id" resources/views/attendances resources/views/leave_requests resources/views/overtimes resources/views/schedules` → kosong.
- [ ] `grep -rn "attendances/corrections\|attendances.corrections" resources routes app` → kosong.
- [ ] `git diff --stat -- routes app` → kosong.

Screenshot terang + gelap (1280 px), per role:
- [ ] W-WKT-01 (hrd; kosong; taiwan baca-saja) · [ ] W-WKT-02 (dengan dan tanpa foto) · [ ] W-WKT-03 (kartu antrean) · [ ] W-WKT-04 · [ ] W-WKT-05 · [ ] W-WKT-06 (sebelum & sesudah finalisasi) · [ ] W-WKT-08 (flag aktif) · [ ] W-WKT-09 (modal tambah, galat tanggal ganda) · [ ] W-WKT-10 (tiap status; kosong) · [ ] W-WKT-11 (menunggu, disetujui, ditolak) · [ ] W-WKT-12 · [ ] W-WKT-13 (kosong & berisi) · [ ] W-WKT-14 (galat validasi) · [ ] W-WKT-15 (ada yang lewat 40 jam) · [ ] W-WKT-16.
- [ ] CEO membuka `/attendances` → halaman 403 F7. [ ] Status selalu ikon + teks. [ ] Tolak/Alpa/lewat batas memakai `--dg`.

## 9. Commit

Di `web\` branch `redesign/ui-v2`, tanpa `Co-Authored-By`, tanpa push:
1. `feat(attendance): restyle daily attendance, detail review and review queue` (grup A)
2. `feat(attendance): restyle matrix, monthly recap and lateness evaluation` (grup B)
3. `feat(schedule): restyle shift schedule and holiday calendar` (grup C)
4. `feat(leave): single-decision copy and restyle for leave list, detail, quota and form` (grup D)
5. `feat(overtime): restyle overtime list with 40-hour capacity and form` (grup E)
6. `test(ui): update expectations for restyled time screens` (grup F)

## 10. Pitfalls (konkret dari kode)

1. **`SHIFT_SCHEDULING_ENABLED=false` default** → `/schedules` 404 dan menu tersembunyi. Jangan "memperbaiki" dengan menghapus middleware; `ScheduleSettingsAndErrorPagesTest` bergantung padanya.
2. **Matriks absen**: legenda & huruf berasal dari kode (`O/T/L`…). Menyalin legenda mockup (`H/T/C/S/A/L/O`) mengubah makna (L=Libur vs L=Telat) → data salah terbaca. Hanya ubah tampilan.
3. **`attendances.show` halaman penuh**, `AttendanceController@review` mengalihkan ke `attendances.show` dengan flash `attendances.review_saved`. Jangan mengubah menjadi fetch/drawer tanpa persetujuan (O-F8b-1) — tes `AttendanceReviewTest` memeriksa redirect.
4. **`review_note` opsional di server**, mockup menuntut wajib saat tolak → wajibkan **hanya di klien** (atribut `required` dinamis); jangan menambah validasi server.
5. **CEO dan rd_leader tidak punya `manage_leave`/`manage_overtime`** → `leave-requests`/`overtimes` = 403 untuk mereka, padahal sidebar `rd_leader` menampilkan tautannya. Jangan menyembunyikan lewat `@if` baru di F8b; catat saja. `SidebarLeaveOvertimeMenuTest` mengunci perilaku menu per izin.
6. **Taiwan read-only dijaga policy** (`AttendancePolicy::decide`, `LeaveRequestPolicy::manageQuota`, `OvertimePolicy::create/approve`); menyembunyikan tombol tidak cukup dan tidak boleh melemahkan policy.
7. **`rejection_reason` min 3** (cuti, lembur) dan **`decision_note` min 3** (reimburse); mockup Taiwan menyebut min 20 karakter — itu hanya untuk modal tolak pusat (F8g), jangan diterapkan di sini.
8. **Holidays**: `date` unique global (`unique:holidays,date`) — tanggal sama untuk dua tenant akan bentrok; jangan mengubah aturan. Pesan galat dari server dipakai apa adanya.
9. **Overtime panel kapasitas** sudah ada (`$cap`), jangan menghitung ulang di Blade; pakai variabel yang tersedia. Batas 40 adalah **peringatan**, bukan blokir.
10. **`leave_requests/create`** mengubah `employee_id` jadi wajib bila `manage_leave`; untuk Taiwan tombol `Ajukan atas nama` tidak ditampilkan (tidak ada izin) — jangan menampilkan lalu menonaktifkan.
11. **Teks lama yang dikunci tes**: `I18nLocalizationTest` (`Pengajuan & Persetujuan Cuti` / `Leave Request & Approvals`, `Pengajuan & Monitoring Lembur` / `Overtime Requests & Monitoring`, `Evaluasi Keterlambatan Presensi`, `Menit Keterlambatan`, `Detail Pengajuan Cuti`, `Riwayat`, `Decision`). Bila mengganti judul halaman, perbarui ekspektasi **dan** kunci `lang/en.json` secara konsisten; jangan menghapus test.
12. **SweetAlert**: konfirmasi finalisasi evaluasi memakai `data-confirm` di `<form>` (jangan pindahkan atribut ke elemen lain).
13. **Checker terjemahan**: kunci grup `attendances.*`, `leave.*`, `overtimes.*` dilewati; kalimat bebas wajib ada di `lang/en.json`.
14. **Header tabel lengket** butuh leluhur tanpa `overflow:hidden` (02 B-4). Matriks lebar: pakai `.tbl-wrap` + kolom nama sticky; jangan mengecilkan font <12 px.
15. **Foto absen** disajikan lewat route aman; jangan mengganti URL dengan `asset('storage/…')` (lihat `AttendanceDualPhotoTest`).

## Daftar G baru (F8b) — G31–G40

| ID | Kebutuhan | Dipakai di |
|---|---|---|
| G31 | Koreksi absen web: model/endpoint pengajuan, keputusan satu pemutus, sesuaikan jam, batas 3 koreksi/bulan, masuk payroll bulan berikut | W-WKT-07 (+ inbox, beranda) |
| G32 | Antrean tinjauan: `?review=1`, KPI di-luar-area/wajah-rendah/waktu tinjau, aturan otomatis, terima massal, label "terlambat ditinjau", alert gagal sinkron face-service | W-WKT-01/03 |
| G33 | Kunci/buka-kunci rekap bulanan (+ audit); legenda matriks terpadu H/T/C/S/A/L/O (butuh ubah service matriks) | W-WKT-04/05 |
| G34 | Evaluasi: tindakan Teguran/SP, tanda tangan SP, pola hari/jam, tenggat keputusan, "Ubah keputusan" | W-WKT-06 |
| G35 | Jadwal: publikasi, salin minggu, deteksi konflik, seret-lepas, keterisian, notifikasi, isi otomatis dari cuti | W-WKT-08 |
| G36 | Libur: kalender tahun, impor SKB, dialog dampak ke cuti/jadwal, kunci bulan payroll | W-WKT-09 |
| G37 | Cuti: kalender tim, saldo sebelum→sesudah, bentrok rekan terstruktur, wajib surat dokter, pengajuan susulan + lampiran, hitung hari kerja rinci | W-WKT-10/11/14 |
| G38 | Kuota: tile hangus/carry over, aksi massal, pemilih periode, ledger lengkap | W-WKT-12/13 |
| G39 | Lembur: multi-karyawan, estimasi upah, override batas + alasan, atasan pemberi tugas | W-WKT-15/16 |
| G40 | Detail absen: minta klarifikasi dari web, peta, riwayat 30 hari, foto per tanggal | W-WKT-02 |

**Keputusan pemilik:** **O-F8b-1** detail absen sebagai drawer (butuh endpoint fragmen) atau tetap halaman (default: halaman). **O-F8b-2** legenda matriks: pertahankan kode lama (default) atau ubah service ke H/T/C/S/A/L/O (G33).
