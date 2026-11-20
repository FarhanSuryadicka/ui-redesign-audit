# F8a · Web — SDM (W-SDM-01 … W-SDM-14)

Ikuti `00-aturan-dan-cara-kerja.md`. Token `01`. Komponen `02` Bagian B (ID `B-n`; **dibuat di F7, dipakai di sini — jangan ditulis ulang**). Mockup: `final/web-management.html`. Repo `C:\PROJECT\External\System HR\web\`, branch `redesign/ui-v2`.

## Pembaruan 18 Nov — gap yang kini dibangun

Keputusan pemilik 18 Nov: gap yang dibutuhkan **dibangun** di fase backend (FB) sebelum fase ini. Daftar lengkap: `FB-00-triase-gap.md`.

**Prasyarat backend:** FB-2a (G4, G29, G30, G31), FB-2b (G23–G28, G87), FB-3a (G3, G22), FB-3b (G9, G10), FB-4a (G21), FB-5 (pengumuman terbaru untuk G21) selesai.

| G | Layar / fallback lama | Kini dibangun penuh | FB |
|---|---|---|---|
| G21 | Dashboard seadanya | Payload per role: CEO, cincin payroll, ingatkan belum absen, koreksi (W-SDM-01/02) | FB-4a |
| G22, G3, G4, G9, G10 | Inbox dasar | Item koreksi/ditinjau, filter, riwayat, deep link, urung, data terstruktur (W-SDM-03/04/05) | FB-3a / 2a / 3b |
| G23 | Form karyawan dasar | Kontak darurat, shift default, atasan, draf, laporan error impor (W-SDM-09/10) | FB-2b |
| G24 | Data sensitif disamarkan permanen | "Tampilkan" dengan konfirmasi ulang + audit (W-SDM-07) | FB-2b |
| G25 | Resign tanpa checklist | Alasan, exit checklist, jadwal nonaktif (W-SDM-13) | FB-2b |
| G26, G27 | Posisi/departemen dasar | Level, rentang gaji, kepala, bagan + ekspor PDF (W-SDM-11/12) | FB-2b |
| G28 | Daftar karyawan dasar | Kolom shift, filter tersimpan, aksi massal data (W-SDM-06) | FB-2b |
| G29, G30, G31 | Wajah/absen dasar | Skor per pose, foto per tanggal, ekspor per karyawan (W-SDM-08/14) | FB-2a |
| G87 | Tombol nonaktif untuk company_admin | Tombol normal; company_admin boleh CRUD karyawan | FB-2b |

**Tetap fallback:** G22 setujui massal (TOLAK); G29 deteksi mirip karyawan lain (NANTI).

Teks lama di bawah yang berbunyi "jangan dibangun / pakai fallback" untuk G yang BANGUN dianggap digantikan oleh bagian ini; bila ragu, ikuti bagian ini dan `FB-00-triase-gap.md`.

## 1. Tujuan

Menggambar ulang area **SDM** untuk role Management (Manager HRD/GM), dengan varian CEO dan Admin Perusahaan: beranda, inbox persetujuan, daftar & detail karyawan, tambah/impor, departemen, posisi, karyawan keluar, registrasi wajah.

Aturan yang berlaku (00 §3 butir 9): inbox = **satu keputusan** oleh General Manager / Asisten GM / Management. Kolom inbox bernama **`Status`** dan **`Pemutus`** — **dilarang** kata "Tier 1/2/3", tahap Finance, "persetujuan atasan langsung", ">Rp 5 jt tambah tahap". Tahap R&D Leader → GM → CEO → Taiwan hanya untuk `central_request` dan hanya bila fitur aktif (G2; belum ada toggle → perilaku kode sekarang tetap).

Fase ini **hanya tampilan**: tidak mengubah route, controller, policy, middleware, validasi.

## 2. Prasyarat

- F7 selesai. Cek (dari `web\`):
  ```bash
  ls resources/views/components/ui/page-header.blade.php resources/views/components/ui/data-table.blade.php resources/views/components/ui/drawer.blade.php resources/views/components/ui/status.blade.php resources/views/components/product-mark.blade.php
  grep -c "Redesign v2" resources/css/clean-ui.css     # harus 1
  ```
  Bila ada file hilang → berhenti, lapor "F7 belum selesai".
- Branch `redesign/ui-v2`, `git status` bersih, gate baseline dicatat.
- Akun uji (seed, sandi `password`): `hrd@aranus.local` (manager_hrd), `admin@aranus.local` (super_admin); role lain: `database/seeders/UserSeeder.php` (cari `company_admin`, `ceo`, `rd_leader`).
- Keputusan terbuka: **K1–K5 tidak menyentuh fase ini.** O-F8a-1 dan O-F8a-2 (akhir file) harus dijawab sebelum membangun item terkait; bila belum dijawab ikuti "default".

## 3. File wajib dibaca

Mockup `web-management.html` W-SDM-01 … 14 (terang+gelap, termasuk "Kenapa begini / State / Beda role / Catatan kode"). `02` B-1…B-13. `00` §3.

Kode (baca baris/bagian yang disebut):
- `routes/web.php` baris 80–260 (approvals, reimbursements, departments, positions, employees, face-enrollments).
- `app/Http/Controllers/{DashboardController (index baris 22; kunci `$dashboard` baris 436–583), ApprovalController (index baris 25–245), EmployeeController (index 27, resigned 109, create 153, store 168, show 179, edit 198, update 218, destroy 229, bulk 348), EmployeeBatchController, DepartmentController, PositionController, FaceEnrollmentController}.php`.
- `app/Policies/{EmployeePolicy,EmployeeFacePolicy,DepartmentPolicy,PositionPolicy}.php`, `app/Http/Middleware/EnsureUserCanManageEmployees.php`, `app/Providers/AppServiceProvider.php` (Gate `access-approval-inbox`, baris 39–50).
- `app/Http/Requests/Employee/{StoreEmployeeRequest,UpdateEmployeeRequest,BulkEmployeeActionRequest}.php`.
- `app/Services/Employees/EmployeeProfileData.php` (tab profil).
- Views: `dashboard.blade.php` (514), `approvals/index.blade.php` (762), `employees/{index (368),show (1011),create (906),edit,import (317),resigned (154)}.blade.php` + `employees/partials/*`, `departments/index.blade.php`, `positions/index.blade.php`, `face-enrollments/{index,show}.blade.php`.
- Tes: `tests/Feature/{ApprovalInboxTest,DashboardMetricsTest,EmployeeManagementTest,EmployeeBulkActionTest,EmployeeProfileTabsTest,EmployeeShowSummaryTest,EmployeeProfileRealDataTest,EmployeeBatchImportTest,EmployeeDeletionTest,EmployeeLifecycleAndProbationTest,FaceEnrollmentUnenrolledTest,DepartmentAndAutomaticEmployeeIdTest,EmployeeFormPartialsTest,RbacAuthorizationTest,RouteAuthorizationMatrixTest,I18nLocalizationTest}.php`.

## 4. File boleh diubah / dibuat

**MODIFY** (hanya Blade + CSS bila perlu; path relatif `web\`):
`resources/views/dashboard.blade.php`, `resources/views/approvals/index.blade.php`, `resources/views/employees/{index,show,create,edit,import,resigned}.blade.php`, `resources/views/employees/partials/*.blade.php`, `resources/views/departments/{index,show,create,edit}.blade.php`, `resources/views/positions/{index,show,create,edit}.blade.php`, `resources/views/face-enrollments/{index,show}.blade.php`, `resources/css/clean-ui.css` (tambah di bawah blok "Redesign v2": kelas khusus halaman SDM), `lang/en.json`, tes yang ekspektasi teksnya berubah.

**BARU**: `resources/views/dashboard/_ceo.blade.php` (varian CEO W-SDM-02), `resources/views/dashboard/_hrd.blade.php` (ekstrak bagian Management bila diperlukan — opsional; lihat langkah 2).

**JANGAN diubah**: `routes/*`, semua `app/Http/Controllers/*`, `app/Http/Requests/*`, `app/Policies/*`, `app/Services/*`, `app/Http/Middleware/*`, `app/Models/*`, migrasi. Id elemen dan atribut `data-*` yang dipakai JS di `approvals/index.blade.php` (lihat langkah 6). Nama field form karyawan (`name`, `email`, `nik`, `employment_type`, … — dipakai `StoreEmployeeRequest`). Aturan "Hapus permanen hanya Super Admin" (route `employees.destroy` di balik `role:super_admin`).

## 5. Langkah bernomor

Satu langkah = satu perubahan; tiap langkah ada **cek:**. Gate penuh sebelum tiap commit.

### Grup A — beranda (W-SDM-01, W-SDM-02)

1. `dashboard.blade.php` — pertahankan seluruh variabel Blade `$dashboard[...]` dan blok tersembunyi `sr-only` untuk super_admin (baris 38–50, dipakai tes). Ganti markup ke komponen: header `x-ui.page-header` (judul `Selamat pagi, {nama}` dari `$dashboard['greeting']`), baris KPI `.kpis` dengan `x-ui.kpi` (4 tile), kartu `x-ui.card`. **cek:** `php artisan test --compact --filter=DashboardMetricsTest` hijau.
2. Pisahkan per role di Blade (bukan di controller): di awal `@section('content')` hitung `@php $isCeoView = auth()->user()->isCeo(); @endphp`. Bila `$isCeoView` → `@include('dashboard._ceo')` dan `@return`-kan (bungkus sisa halaman dalam `@else … @endif`). Role lain memakai tampilan Management di file ini. **cek:** login `hrd@aranus.local` → tampilan Management; login CEO → `_ceo`.
3. W-SDM-01 (Management/Admin/Super Admin): ikuti §6. Data hanya dari kunci `$dashboard` yang ada (daftar kunci di §6). Elemen yang tidak punya data → lihat kolom "USULAN" di §6; jangan mengarang angka.
4. W-SDM-02 `dashboard/_ceo.blade.php`: ikuti §6; hanya memakai kunci `$dashboard` yang ada (`avg_attendance_pct`, `total_employees`, `this_month_overtime_hours`, `estimated_payroll`, `dept_breakdown`, `sparklines`, `payroll_summary`). Kartu "Menunggu persetujuan Anda" = **hanya pengajuan ke pusat tahap CEO** bila datanya tersedia di `$dashboard` (`pending_reimbursements`); bila tidak → tautan `Buka inbox` saja (G21).

> Commit grup A.

### Grup B — inbox persetujuan (W-SDM-03, 04, 05)

5. `approvals/index.blade.php`: **kontrak yang tidak boleh rusak** (dipakai JS inline baris ±290–760 dan `ApprovalInboxTest`): id `inboxView`, `reqList`, `detailBody`, `detAvatar`, `detStatusBadge`, `detRequesterLine`, `detDeptLine`, `actionNote`, `mobileBackBtn`, `emptyListNotice`, `decisionNoteText`; kelas `req req-item`; atribut `data-id data-type data-status data-status-label data-status-pill data-decision-note data-raw-id data-employee data-dept data-position data-avatar data-initials data-title data-date-str data-submitted-str data-duration-str data-quota-str data-substitute-str data-reason data-approve-url data-reject-url data-items data-team-calendar data-team-dept data-team-size data-clash-count`; fungsi JS `selectItem(el, openMobileDetail)` (baris ±331), `applyFilterChip(chip)` (±666), pintasan keyboard (±701). Teks yang dikunci tes: `bentrok 2 orang`. **cek:** `grep -n "id=\"detStatusBadge\"\|function selectItem" resources/views/approvals/index.blade.php` ada setelah edit.
6. Strategi aman (default): **restyle tanpa mengubah struktur master-detail.** Kolom kiri `.lst` dan panel `.body#detailBody` dipertahankan; ganti hanya kelas/markup tampilan (kartu B-3, status B-5, tombol B-6, chip B-4). Tabel penuh + drawer mockup W-SDM-03/04 = **opsi O-F8a-1**: bila disetujui, ubah `div.req.req-item` menjadi `<tr class="req req-item" …(semua data-* sama)>` di dalam `x-ui.data-table`, pindahkan `#detailBody` ke `x-ui.drawer id="approvalDrawer"`, dan di JS `item.addEventListener('click', …)` (baris ±527) tambahkan pemanggilan buka drawer (`document.getElementById('approvalDrawer').hidden=false` + kelas `is-open`) — **JANGAN** mengganti nama fungsi/ID.
7. Kolom/teks wajib (kedua opsi): label status `Menunggu GM`/`Menunggu GM / Management` (bukan "Tier"), kolom/baris `Pemutus: GM / Management`, tombol `Setujui`/`Tolak`. Teks `Management · Anda` (baris ±158) boleh diganti `GM / Management (Anda)`. **cek:** `grep -niE "tier|finance|atasan langsung" resources/views/approvals/index.blade.php` → kosong.
8. Filter jenis: chip `Semua · Cuti · Lembur · Reimburse` ada; chip `Absen` ada bila `$canReviewAttendance` (tautan ke `attendances.evaluation`). Chip `Koreksi absen` dan `Absen ditinjau` **tidak ada datanya di inbox** (G22) → jangan ditambah.
9. Setujui massal: **hanya lembur** (`approvals.batch_overtimes`, tombol `Setujui semua lembur (:count)` sudah ada, baris 30). Mockup "Setujui 3" campuran = USULAN G22 → jangan dibangun. Pilih-banyak (checkbox + bilah `.bulk`) **tidak** ditambah.
10. Keadaan kosong W-SDM-05: ganti blok `#emptyListNotice` dan layar kosong (baris ±250–256) dengan `x-ui.empty` (ikon `check`, judul `Semua sudah diputuskan`, pesan `Pengajuan baru akan muncul di sini dan dikirim sebagai notifikasi.`); tombol `Lihat riwayat` → `route('approvals.index', ['status' => 'completed'])` (parameter yang ada) dan `Buka kehadiran harian` → `route('attendances.index')` hanya bila `$canReviewAttendance`. Teks kode yang ada (`Kotak Masuk Bersih`, `Tidak ada pengajuan yang menunggu persetujuan saat ini.`) dipertahankan jika dipakai tes (`grep -rn "Kotak Masuk Bersih" tests` sebelum menghapus).

> Commit grup B.

### Grup C — karyawan (W-SDM-06 … 10)

11. `employees/index.blade.php` (W-SDM-06): kolom sekarang: `Karyawan | Kode | Posisi | Kontrak | Masa kerja | Data Wajah | Perangkat | Status | Aksi`. Ubah ke komponen B-4 dengan kolom mockup yang **punya data**: `Karyawan` (avatar+nama+email), `NIK` (= `employee_code`), `Departemen · posisi` (dua baris), `Kontrak` (tipe + tanggal akhir bila ada), `Wajah` (status B-5), `Status`, aksi `…`. Kolom `Shift` **tidak ada** (belum ada relasi shift default — G28) → jangan ditampilkan. Chip kuick-filter yang ada (`Semua/Tetap/Kontrak/Percobaan/Magang/Kontrak habis ≤30 hari/Belum daftar wajah` dari `$chipCounts`) dipertahankan dengan kelas `.chip`/`.chip.on`; **filter tersimpan (bintang)** = USULAN (G28). Query yang ada: `search`, `department_id`, `employment_type`, `status`, `filter` (`expiring`, `face_none`) — jangan ganti nama parameter. Pager 15 baris (controller `paginate(15)`; mockup 25 — tidak diubah). **cek:** `php artisan test --compact --filter=EmployeeManagementTest`.
12. Aksi massal: yang ada hanya `activate`, `deactivate`, `export` (`BulkEmployeeActionRequest`). Bilah `.bulk` B-4 memakai tombol ini saja. `Atur shift`, `Ubah departemen`, `Kirim pengingat wajah` = G28 → jangan ditampilkan. Tombol `Tambah karyawan`/`Impor` hanya bila `Gate::allows('manage', \App\Models\Employee::class)` (lihat §6 matriks izin; company_admin = 403).
13. `employees/show.blade.php` (W-SDM-07, 08): pertahankan `$activeTab` dan parameter `?tab=` bernilai **`summary`, `job`, `attendance`, `leaves`, `salary`, `history`** (bukan `kehadiran`/`profil`). Pemetaan label mockup → tab kode: `Profil` → `summary`+`job`, `Kehadiran` → `attendance`, `Cuti` → `leaves` (`Cuti & Lembur`), `Payroll` → `salary` (`Gaji`, hanya bila `manage_payroll`, bukan Taiwan), `Riwayat` → `history`; tab `Dokumen` **tidak ada** (jangan ditambah). Tab ditata dengan `x-ui.tabs` atau kelas `.mtabs` (B-10) — hasilkan `href` yang sama persis. **cek:** `php artisan test --compact --filter="EmployeeProfileTabsTest|EmployeeShowSummaryTest|EmployeeProfileRealDataTest"`.
14. Data sensitif tersamar (NIK, rekening, BPJS, NPWP): lihat §6 W-SDM-07. Penyamaran memakai fungsi Blade/PHP yang ada bila sudah ada; **jangan menambah endpoint "Tampilkan"** (G24). Bila kode sekarang menampilkan nilai penuh, **tampilkan apa adanya** dengan ikon gembok — tidak boleh menyembunyikan data yang sekarang tampil tanpa persetujuan pemilik (O-F8a-2).
15. `employees/create.blade.php` / `edit.blade.php` (W-SDM-09): restyle form ke B-7 (`.form`, `.form-sec`, `.sticky-act`). **Nama field dan `@include('employees.partials…')` tidak diubah.** Bagian bernomor `1 · Data pribadi`, `2 · Pekerjaan`, `3 · Gaji & rekening`, `4 · Akun aplikasi` mengelompokkan field yang sudah ada (§6). Field mockup yang tidak ada (kontak darurat, shift default, atasan langsung, draf otomatis) **tidak ditambah** (G23).
16. `employees/import.blade.php` (W-SDM-10): stepper `Unggah → Pratinjau → Selesai` ditata ulang; mode tempel (`source_type=file|paste`, `pasted_text`) dan tombol `Unduh template` dipertahankan. Hitungan `Valid/Peringatan/Error` memakai data yang sekarang dikirim `EmployeeBatchController@preview` (JSON/redirect) — baca view sekarang; jangan mengubah controller.
17. `employees/resigned.blade.php` (W-SDM-13): daftar karyawan keluar dengan kolom yang ada (`resigned_at`, departemen, masa kerja). **Exit checklist, alasan terstruktur, "Proses resign" modal = G25** → tidak dibangun. Tombol `Proses resign` **tidak ditampilkan**.

> Commit grup C.

### Grup D — struktur & wajah (W-SDM-11, 12, 14)

18. `departments/index.blade.php` (W-SDM-11): kolom sekarang `No | Nama | Deskripsi | Jumlah karyawan | Hadir hari ini | Status | Aksi`. Ubah ke B-4 dengan kolom yang ada. `Kepala departemen`, `Lokasi`, tab `Struktur` (bagan pohon), pengelompokan Operasional/Bisnis/Pendukung = G27 → tidak dibangun. Tombol `Tambah departemen` hanya bila `Gate::allows('manage', \App\Models\Department::class)`.
19. `positions/index.blade.php` (W-SDM-12): kolom sekarang `No | Nama | Departemen | Deskripsi | Jumlah karyawan | Status | Aksi`. Level (L1–L5), KPI per level, rentang gaji tersamar = G26 → tidak dibangun.
20. `face-enrollments/index.blade.php` & `show.blade.php` (W-SDM-14): pertahankan filter `status` (select `name="status"`) dan pencarian `search`; kartu antrean `pending` dengan tiga foto pose (`face-enrollments.photo`), tombol `Setujui` (POST `approve`) dan `Minta ulang` (= `reject`, wajib alasan `rejection_reason` min 5 karakter; di UI tulis `Minta ulang`, di modal field alasan wajib). Skor per pose, konsistensi, anti-spoof, "mirip karyawan lain" — **hanya** tampilkan skor yang sudah ada di model/tampilan sekarang (baca `face-enrollments/show.blade.php`); skor baru = G29. Tombol `Ingatkan N karyawan` = `face-enrollments.remind` (POST) bila sudah ada di view.

> Commit grup D.

### Grup E — kebersihan & bahasa

21. Semua teks baru → `__()` + `lang/en.json`. Jalankan `php scripts/check-translations.php lang/en.json app resources/views`.
22. Perbarui tes yang ekspektasi teks berubah (hanya teks; assertion izin/keamanan tidak dilemahkan). Gate penuh.

## 6. Spesifikasi per layar

Notasi: **Role** = siapa yang melihat (dari middleware/policy, diverifikasi). Komponen = ID 02. Teks Indonesia = mockup; teks baru wajib `__()` + `lang/en.json`.

Matriks izin ringkas (dasar semua layar SDM):

| Aksi | super_admin | manager_hrd (Management/GM) | company_admin | ceo | rd_leader | taiwan_account |
|---|---|---|---|---|---|---|
| `/dashboard` | ya | ya | ya | ya | ya | ya |
| `/approvals` (Gate `access-approval-inbox`) | ya | ya | ya (punya `approve_*`) | ya | ya | ya |
| `/employees`, `/employees/{id}`, `/employees/resigned` (tanpa Gate di controller; VERIFIKASI) | ya | ya | ya | ya | ya (daftar departemen dibatasi ke "Technology") | ya |
| `/employees/create`, `/edit`, `/import`, simpan, impor | ya | ya | **403** (`EnsureUserCanManageEmployees` + `EmployeePolicy::manage` = super_admin atau manager_hrd) | 403 | 403 | 403 |
| `DELETE /employees/{id}` | ya | **403** | 403 | 403 | 403 | 403 (`role:super_admin`) |
| `/departments`, `/positions` (lihat) | ya | ya | ya | ya | ya | ya |
| tambah/ubah/hapus departemen & posisi | ya | ya (`role:super_admin,company_admin,manager_hrd` + `manage_employees`) | ya | 403 | 403 | 403 |
| `/face-enrollments` (lihat) | ya | ya | ya (`manage_employees`/`view_attendance`) | 403 (tidak punya izin) | 403 | ya (`EmployeeFacePolicy::viewAny`) tanpa aksi |
| setuju/tolak/reset wajah | ya | ya | ya | — | — | 403 (read-only) |

> **KEPUTUSAN PEMILIK (18 Nov): Admin Perusahaan (company_admin) BOLEH menambah, mengubah, mengimpor, dan menghapus karyawan di perusahaannya sendiri.** Kerjakan G87 dulu (backend), baru tampilkan tombol normal (bukan nonaktif).

> **G87 (dikerjakan di F8a, sebelum restyle layar karyawan):** izinkan `company_admin` mengelola karyawan. Ubah `web/app/Policies/EmployeePolicy.php` (`manageResponse`: izinkan juga company_admin, tetap wajib permission `manage_employees`) dan `web/app/Http/Middleware/EnsureUserCanManageEmployees.php` dengan aturan yang sama. Data tetap dibatasi ke `company_id` milik admin itu (cek scope tenant yang sudah ada; jangan dilonggarkan). Tambah feature test: company_admin bisa `employees.create/store/edit/update/import/destroy` untuk karyawan perusahaannya, dan **403** untuk karyawan perusahaan lain. Test lama yang mengharapkan 403 untuk company_admin pada aksi ini diperbarui ekspektasinya (sebut di laporan). Role lain tidak berubah.


---

### W-SDM-01 · Beranda Management (HRD)

- **Route:** `dashboard` · `GET /dashboard` · `DashboardController@index` · middleware `permission:view_dashboard`.
- **View:** `resources/views/dashboard.blade.php` (MODIFY).
- **Role:** manager_hrd (utama), company_admin & super_admin (tampilan sama), rd_leader & taiwan_account (tampilan sama sampai F8g/G21).
- **Layout atas→bawah:** `x-ui.page-header` (judul `Selamat pagi, {nama}`; subjudul `{hari, tanggal} · {jam} WIB · {office_label}`; aksi `Unduh ringkasan` (ghost; **tidak ada endpoint** → jangan tampilkan, G21), `Buka inbox · N` (primary, `route('approvals.index')`, N = `$dashboard['total_pending_attention']`)) → `.kpis` 4 tile `x-ui.kpi`: `Hadir hari ini` (`present_today` / `total_employees`, persen `attendance_rate`), `Terlambat` (`late_today`), `Cuti & izin` (`on_leave_today`), `Belum absen` (`absent_today`; tombol `Ingatkan` = USULAN G21 → tidak ditampilkan) → baris 2 kolom (kiri lebar): kartu **Perlu tindakan** (total + daftar per jenis dengan ikon: `Absen perlu ditinjau` = `attendances_to_review_count` (link `attendances.index`), `Reimburse` = `pending_reimbursements_count`, `Cuti & izin` = `pending_leave_count`, `Lembur` = `pending_overtime_count`, `Registrasi wajah` = `unregistered_faces_count`; baris `Koreksi absen` **tidak ada datanya** → tidak ditampilkan); kartu **Payroll {bulan}** (cincin 2/4 tahap = USULAN G21; tampilkan `payroll_summary` + `payroll_cutoff_date` + `Gaji bersih` dari `total_payroll`/`estimated_payroll`) → kartu **Kehadiran minggu ini** (tren, rentang `?range=7|14|30` yang sudah ada) → **Tidak masuk hari ini** (`away_today`) → **Ulang tahun bulan ini** (data `upcoming_leaves`? — tidak; ulang tahun ada di `agenda`; VERIFIKASI `grep -n birth_date app/Http/Controllers/DashboardController.php`) → **Kontrak habis bulan ini** (`contract_alerts`, `probation_alerts`) → **Pengumuman** (tautan `announcements.index`; daftar pengumuman terbaru **belum** ada di `$dashboard` → tampilkan hanya tautan `Buat`/`Lihat`).
- **State:** kosong — kartu "Perlu tindakan" bernilai 0 → tampilan hijau `Semua beres` (ikon `check`); pagi sebelum 07.00 (belum ada absen) → KPI abu + teks `Belum ada absen hari ini`; memuat — halaman server-render, tanpa skeleton; error — tidak berlaku.
- **Tanpa izin 403:** karyawan (`employee`) tidak sampai sini (middleware `portal`).
- **Read-only Taiwan:** banner global dari shell (F7); tombol `Buka inbox` tetap ada (Taiwan punya antrean pusat).
- **Gelap:** token; kartu tidak punya bayangan.
- **USULAN (jangan dibangun):** `Unduh ringkasan` PDF, `Ingatkan` belum absen, cincin payroll 4 tahap, `Koreksi absen` count (G21).

### W-SDM-02 · Beranda CEO (varian)

- **Route/Controller:** sama dengan W-SDM-01 (`dashboard`). **View BARU:** `resources/views/dashboard/_ceo.blade.php` di-`@include` dari `dashboard.blade.php` bila `auth()->user()->isCeo()`.
- **Role:** `ceo`.
- **Layout:** header `Selamat pagi, {nama}` + `Ringkasan {office_label} · {tanggal}`; pemilih periode `Bulan ini / Kuartal / Tahun` = USULAN (G21; satu bulan berjalan saja) dan tombol `Cetak` (`window.print()`, ada) → 4 tile: `Kehadiran rata-rata` (`avg_attendance_pct`, `attendance_rate_delta`), `Karyawan aktif` (`total_employees`, `new_employees_this_month`), `Biaya gaji` (`estimated_payroll`/`total_payroll`, `payroll_delta`; singkatan `Rp 1,28 M`), `Lembur bulan ini` (`this_month_overtime_hours`) → kartu **Menunggu persetujuan Anda** (hanya pengajuan ke pusat tahap CEO; tombol `Tinjau` → `route('reimbursements.show', $id)`; bila daftar tidak tersedia → `Buka inbox`) → kartu **Payroll {bulan}** hanya-baca → grafik **Tren kehadiran 6 bulan** (`sparklines`, bila ada) → **Karyawan per departemen** (`dept_breakdown`).
- **Catatan:** mockup menampilkan persetujuan cuti/dinas luar untuk CEO. Kode: CEO tidak boleh memutus cuti (route `leave-requests.approve` = `role:super_admin,company_admin,manager_hrd`). **Jangan menampilkan tombol Setujui/Tolak cuti untuk CEO.** O-F8a-1.
- **State:** tidak ada pengajuan → kartu kiri `Tidak ada pengajuan yang menunggu Anda` + tautan riwayat. Payroll hanya dipantau (tanpa tombol finalisasi).
- **Sidebar CEO:** ikuti `@if` yang ada (`isManagement`); jangan menyembunyikan menu lewat role.

### W-SDM-03 · Inbox persetujuan

- **Route:** `approvals.index` · `GET /approvals` · `ApprovalController@index` (query `tab=all|leaves|overtimes|reimbursements`, `status=pending|completed`). Gate `access-approval-inbox`.
- **View:** `resources/views/approvals/index.blade.php` (MODIFY; lihat langkah 5–10).
- **Role:** super_admin, manager_hrd (GM), company_admin, ceo, rd_leader, taiwan_account (dengan isi tersaring per role di controller — jangan diubah).
- **Layout:** `x-ui.page-header` (`Inbox persetujuan`; subjudul `{N} menunggu keputusan Anda`; aksi `Riwayat keputusan` → `?status=completed`, `Aturan persetujuan` → `route('settings.approval-flow')` **hanya** bila user boleh (`company_admin`/`manager_hrd`/`super_admin`)) → toolbar chip (`Semua N`, `Cuti`, `Lembur`, `Reimburse`, `Absen` [bila `$canReviewAttendance`]) → daftar/tabel.
- **Kolom (bila tabel, O-F8a-1) atau baris (default):** `Pengaju` (avatar+nama+dept) · `Jenis` (ikon+teks: Cuti/Lembur/Reimburse) · `Detail` (judul+subjudul dari `title`/`subtitle`) · `Durasi / nominal` (`duration_str`; reimburse = nominal) · `Umur` (`time_ago`, kuning bila `overdue`) · **`Status`** (`status_label` + B-5: `Menunggu GM`/`Menunggu GM / Management` = `warn`+`clock`) · **`Pemutus`** (`GM / Management`; untuk `central_request`: nama tahap — `R&D Leader`/`GM`/`CEO`/`Taiwan`) · aksi `Buka`.
- **Aksi:** `Setujui` (POST `approve_url`) dan `Tolak` (POST `reject_url`, **alasan wajib**; SweetAlert `Tuliskan alasan penolakan...`) lewat JS yang ada (baris ±582–660). Pintasan keyboard yang ada dipertahankan. `Setujui semua lembur (:count)` (`approvals.batch_overtimes`).
- **State:** kosong → W-SDM-05; memuat — server-render; error — flash server; tanpa izin 403 — `Gate` mengembalikan halaman galat F7; read-only Taiwan — tombol keputusan hanya untuk `central_request` tahap Taiwan (logika controller/policy, jangan diubah).
- **Gelap:** token.
- **USULAN:** pilih-banyak campuran + bilah `.bulk` ("Setujui 3"), filter `Umur`, `Pemutus`, `Urut`, riwayat keputusan lengkap (G22).

### W-SDM-04 · Inbox + detail cuti (drawer)

- **Route:** sama (`approvals.index`). `?open=LV-2611-0042` = USULAN (G22) — tidak dibangun; baris pertama otomatis terpilih (perilaku kode sekarang).
- **View:** panel detail `#detailBody` (di drawer bila O-F8a-1 disetujui; selain itu panel kanan).
- **Isi detail cuti (data yang ada):** header (`detAvatar`, nama, dept·posisi), judul `Cuti tahunan` + status (`detStatusBadge`), grid `Tanggal` (`date_str`), `Durasi` (`duration_str`), `Sisa kuota setelahnya` (`quota_str`), `Pengganti / Ref` (`substitute_str`), `Alasan` (`reason`), kalender tim + `clash_count` (`bentrok N orang`), stepper 3 langkah `Diajukan → GM / Management (Anda) → Selesai` (teks kode `Management · Anda`; boleh `GM / Management (Anda)`), kolom `Catatan untuk pengaju` (`#actionNote`, placeholder `Tulis catatan (opsional)…`), tombol `Tolak` (B-6 `danger`) & `Setujui` (primary).
- **Validasi:** menolak wajib alasan — `rejection_reason` required min 3 max 500 (`LeaveRequestController@reject`, `OvertimeController@reject`), `decision_note` required min 3 max 500 (`ReimbursementController@reject`). JS sudah menolak alasan kosong (`Alasan penolakan wajib diisi.`).
- **Role keputusan:** leave/overtime: `role:super_admin,company_admin,manager_hrd` + `approve_leave`/`approve_overtime`; reimburse lokal: GM atau `approve_reimbursements` (bukan rd_leader/ceo/taiwan). Jangan mengubah.
- **USULAN:** saldo `9 → 6` sebelum→sesudah terstruktur, lampiran + tombol `Lihat`, jejak persetujuan bertanggal, "baris berikutnya terbuka otomatis setelah diputus" (G22; kode sekarang: setelah aksi halaman dimuat ulang).

### W-SDM-05 · Inbox kosong + toast

- **Route:** `approvals.index`. **View:** keadaan kosong di `approvals/index.blade.php` (langkah 10).
- Layout: `x-ui.empty` ikon `check` hijau, judul `Semua sudah diputuskan`, pesan `Pengajuan baru akan muncul di sini dan dikirim sebagai notifikasi.`, tombol `Lihat riwayat` (ghost), `Buka kehadiran harian` (ghost, bila diizinkan).
- Toast sukses: pesan flash server lewat `window.Toast` (F7). **Tombol `Batalkan` pada toast tidak dibangun** (tidak ada endpoint urung — G22). Panel "Ringkasan hari ini" (Disetujui 19/Ditolak 2) = USULAN G22.

### W-SDM-06 · Daftar karyawan

- **Route:** `employees.index` · `GET /employees` · `EmployeeController@index`. **View:** `employees/index.blade.php` (MODIFY). **Role:** lihat matriks.
- **Layout:** `x-ui.page-header` (`Karyawan`; subjudul `{aktif} aktif · {percobaan} masa percobaan · {belum wajah} belum daftar wajah` dari `$chipCounts`; aksi `Ekspor`, `Impor`, `Tambah karyawan` [hanya `Gate::allows('manage', Employee::class)`]) → chip kuick-filter → toolbar (`.tsearch` `Cari nama, NIK, atau email`; select `Departemen`, `Tipe kontrak`) → `x-ui.data-table` (kolom langkah 11) → footer pager.
- **Aksi baris:** menu `…`: `Lihat` (`employees.show`), `Ubah` (`employees.edit`, hanya yang boleh), `Reset perangkat` (`employees.reset-device`, POST, konfirmasi), `Hapus` (hanya super_admin; SweetAlert `data-confirm`). Aksi massal: `activate`/`deactivate`/`export`.
- **State:** kosong pencarian → `x-ui.empty` `Tidak ada karyawan bernama '{kata}' di {departemen}` + tombol `Hapus filter`; memuat — server-render; error — flash; Taiwan — tanpa kotak centang, tanpa menu aksi, tanpa tombol tambah (W-TW-06 di F8g); rd_leader — hanya departemen "Technology", tanpa tombol Tambah/Impor.
- **USULAN:** kolom `Shift`, filter tersimpan, `Simpan filter`, aksi massal `Atur shift/Ubah departemen/Kirim pengingat` (G28).

### W-SDM-07 · Detail karyawan · Profil

- **Route:** `employees.show` · `GET /employees/{employee}` (`?tab=summary|job|attendance|leaves|salary|history`, `?month=YYYY-MM`) · `EmployeeController@show` (+ `EmployeeProfileData`). **View:** `employees/show.blade.php`.
- **Layout:** header (avatar/monogram, nama, chip jabatan·departemen·kode·tanggal bergabung·masa kerja, jam kerja) + tombol (`Reset perangkat` POST `employees.reset-device`; `Edit` → `employees.edit` [hanya boleh]; menu `…`) → tab (langkah 13) → kolom kiri kartu data (Data pribadi, Pekerjaan, Rekening & BPJS [hanya bila izin payroll], Kontak darurat [**tidak ada datanya** → jangan ditampilkan]) + kolom kanan ringkasan (`Kehadiran {bulan}`, `Saldo cuti`, `Akun & perangkat`: wajah terdaftar + perangkat — data `approvedFace`/perangkat yang ada).
- **Banner:** percobaan → `warn` `Percobaan berakhir {tanggal} · Evaluasi` (aksi `employees.probation-evaluation`, POST, sudah ada); resign → `n` `Nonaktif sejak {resigned_at}`; tombol edit disembunyikan.
- **Penyamaran:** ikon gembok + `Tersamar` hanya bila tampilan kode sudah menyamarkan; **jangan menyembunyikan lebih dari sekarang tanpa persetujuan** (O-F8a-2). Tombol `Tampilkan` + konfirmasi + audit = USULAN (G24).
- **Role:** matriks; tab `salary` disembunyikan untuk Taiwan (kode sudah ada).
- **State:** gelap token; read-only Taiwan — tanpa tombol ubah; rd_leader — profil terbatas (tanpa tab Gaji karena tanpa `manage_payroll`).

### W-SDM-08 · Detail karyawan · Kehadiran

- **Route:** `employees.show` `?tab=attendance&month=YYYY-MM`. **View:** `employees/show.blade.php` (bagian tab `attendance`).
- **Layout:** header sama → tab `Kehadiran` aktif → tombol `Ekspor absen` (**tidak ada route per karyawan** → tampilkan tautan ke `attendances.export` dengan filter bila sudah ada; selain itu jangan tampilkan) → 5 tile (`Hadir x / y`, `Terlambat`, `Izin / cuti`, `Rata-rata masuk`, `Skor wajah rata-rata` = hanya bila ada data) dari `attendanceStats` → kalender bulan (kode huruf + warna; legenda `Hadir Terlambat Izin Alpa`) → tabel `Riwayat absen` (kolom: Tanggal, Masuk, Pulang, Lokasi/jarak, Wajah, Status) dari `$attendances` (paginate 31, `att_page`).
- **State:** bulan tanpa data → `x-ui.empty` `Belum ada data kehadiran`; hari dengan tinjauan → ikon `alert` + baris `warn` `Menunggu tinjauan HRD`.
- **USULAN:** klik tanggal membuka foto absen (G29-lain), kolom skor untuk rd_leader dibuang.

### W-SDM-09 · Tambah karyawan

- **Route:** `employees.create` · `GET /employees/create` · `@create`; simpan `employees.store` `POST /employees` · `@store` (`StoreEmployeeRequest`). **View:** `employees/create.blade.php` (+ `edit.blade.php`, partials).
- **Role:** super_admin & manager_hrd. company_admin → 403 (lihat catatan).
- **Layout (B-7):** `x-ui.page-header` (`Tambah karyawan`; subjudul `Kolom bertanda * wajib.`; aksi `Impor banyak dari Excel` → `employees.import.index`) → ringkasan galat atas (`alert dg`: `{n} kolom perlu diperbaiki`) → 4 bagian `.form-sec`: **1 · Data pribadi** (`name*`, `nik`, `birth_date`, `gender`, `education_level`, `phone`, `email*`, `address`), **2 · Pekerjaan** (`employee_code` otomatis, `join_date*`, `department_id*`, `position_id*`, `employment_type*` (kartu pilihan: `permanent` Tetap, `contract` Kontrak, `internship` Magang), `contract_end_date`, `probation_end_date`/`skip_probation`, `status*`), **3 · Gaji & rekening** (`basic_salary`, `fixed_allowance`, `variable_allowance`, `fixed_deduction`, `salary_effective_date`, `has_bpjs_*`+`*_number`, `npwp`, `ptkp_status`, `bank_name`, `bank_account_number`, `bank_account_holder`), **4 · Akun aplikasi** (`create_account`, `send_welcome_email`, `account_password`+`_confirmation`, `account_role`) → `.sticky-act` (`Batal`, `Simpan karyawan`).
- **Validasi (dari `StoreEmployeeRequest`, diverifikasi):** `name` required max 255; `email` required email unique `employees`; `phone` hanya digit max 30; `birth_date` date; `gender` in `male,female`; `department_id`/`position_id` wajib; `join_date` wajib; `employment_type` in `internship,contract,permanent`; `contract_end_date` ≥ `join_date`; `education_level` in `high_school,undergraduate,bachelor_s1`; `status` in `active,inactive,resigned`; `resigned_at` wajib bila `resigned`; `photo` image ≤2 MB; `salary_effective_date` wajib bila `basic_salary` diisi; `account_password` min 8 confirmed. Galat tampil di bawah field (`is-invalid` + `err`) dan ringkasan atas.
- **State:** NIK/email sudah dipakai → pesan server; gagal undang akun → flash `warning` (toast kuning).
- **USULAN (jangan dibangun):** kontak darurat, shift default, atasan langsung, draf tersimpan otomatis, "NIK dipakai PTI-0132 Dewi Lestari" (G23).

### W-SDM-10 · Impor karyawan dari Excel

- **Route:** `employees.import.index` `GET /employees/import` (`EmployeeBatchController@index`), `employees.import.template` (GET), `employees.import.preview` (POST), `employees.import.process` (POST); middleware `can_manage_employees` + `permission:manage_employees`. **View:** `employees/import.blade.php`.
- **Layout:** `x-ui.page-header` (`Impor karyawan`; subjudul `Format .xlsx atau .csv`; jumlah maksimum baris = **VERIFIKASI** `grep -n "max\|1000" app/Services/EmployeeBatchService.php` sebelum menulis angka) → stepper `Unggah / Pratinjau / Selesai` → `1 · Unggah file` (dropzone `.drop` B-7; mode tempel `pasted_text`; tombol `Unduh template`) → `2 · Pratinjau` (ringkasan `Valid / Peringatan / Error` + tabel baris bermasalah) → aksi `Ganti file`, `Impor {n} baris valid` (`process`).
- **State:** template salah → `alert dg` (pesan server); proses → tombol `loading`; hasil → toast + tautan ke `employees.index`.
- **USULAN:** "Unduh laporan error (.xlsx)", saran perbaikan per sel, progres per 50 baris (G23).

### W-SDM-11 · Departemen & struktur

- **Route:** `departments.index` `GET /departments` (`DepartmentController@index`, query `search`, `status`); `departments.show` `GET /departments/{department}`; manajemen `create/store/edit/update/destroy` (middleware `role:super_admin,company_admin,manager_hrd` + `permission:manage_employees`). **View:** `departments/index.blade.php`, `show/create/edit`.
- **Layout:** `x-ui.page-header` (`Departemen`; subjudul `{n} departemen · {n} karyawan`; aksi `Tambah departemen` [bila `Gate::allows('manage', Department::class)`]) → `x-ui.data-table` (`No`, `Nama`, `Deskripsi`, `Karyawan`, `Hadir hari ini` (batang + `x/y`), `Status`, aksi `…`).
- **State:** hapus departemen berisi karyawan → pesan server (cek `DepartmentController@destroy` baris 172+; jangan mengarang teks); kosong → `x-ui.empty` `Belum ada departemen` + `Tambah departemen`.
- **USULAN:** kolom `Kepala`/`Lokasi`, tab `Struktur` pohon organisasi, kelompok (G27).

### W-SDM-12 · Posisi & jabatan

- **Route:** `positions.index` `GET /positions` (query `search`, `department_id`, `status`) · `PositionController@index`; `positions.show/create/edit/...` (middleware sama dengan departemen). **View:** `positions/index.blade.php`.
- **Layout:** `x-ui.page-header` (`Posisi & jabatan`; aksi `Tambah posisi`) → toolbar (`.tsearch`, filter `Departemen`) → `x-ui.data-table` (`No`, `Nama`, `Departemen`, `Deskripsi`, `Pemegang`, `Status`, aksi).
- **USULAN:** level L1–L5, KPI per level, rentang gaji tersamar + `Tampilkan gaji` PIN, penanda `lowongan` (G26).

### W-SDM-13 · Karyawan keluar

- **Route:** `employees.resigned` `GET /employees/resigned` · `EmployeeController@resigned` (query `search`, `department_id`). **View:** `employees/resigned.blade.php`.
- **Layout:** `x-ui.page-header` (`Karyawan keluar`; subjudul jumlah) → toolbar (`Cari nama`, `Departemen`) → tabel dengan kolom yang ada (nama+kode, departemen, `resigned_at`, masa kerja) → `Ekspor` bila route ekspor ada (VERIFIKASI; jika tidak, jangan tampilkan).
- **USULAN:** modal `Proses resign`, exit checklist `2/5`, alasan terstruktur, jadwal nonaktif akun (G25).

### W-SDM-14 · Registrasi wajah

- **Route:** `face-enrollments.index` `GET /face-enrollments` (query `status`, `search`), `face-enrollments.show` `GET /face-enrollments/{id}`, foto `face-enrollments.photo` `GET /face-enrollments/{id}/photo/{pose}` (pose valid: depan/kiri/kanan — lihat controller), aksi `approve`/`reject`/`reset` (POST `/face-enrollments/{id}/…`) dan `remind` (POST `/face-enrollments/remind`). `FaceEnrollmentController`. **View:** `face-enrollments/index.blade.php`, `show.blade.php`.
- **Role:** lihat matriks; aksi tulis butuh `EmployeeFacePolicy::manage` (super_admin, manager_hrd, atau `manage_employees`); Taiwan read-only.
- **Layout:** `x-ui.page-header` (`Registrasi wajah`; subjudul `{n} menunggu persetujuan`; aksi `Ingatkan {n} karyawan` → POST `face-enrollments.remind`) → tab/chip status (`Menunggu`, `Disetujui`, `Ditolak`; `Belum daftar` bila ada) → kartu antrean per pengajuan: avatar+nama+dept·kode, `Dikirim {tanggal}`, tiga foto pose, tombol `Minta ulang` (= `reject`, modal alasan wajib min 5) dan `Setujui` (POST `approve`).
- **Validasi:** `rejection_reason` required, string, min 5, max 500 (pesan `face_enrollment.rejection_reason_required/min`).
- **State:** antrean kosong → `x-ui.empty` `Tidak ada registrasi menunggu`; reset wajah di tab Disetujui (POST `reset`).
- **USULAN:** skor per pose/konsistensi/anti-spoof/mirip karyawan lain, saran "minta ulang pose kanan" (G29).

## 7. Potongan kode

**Kode 1 — baris KPI dengan komponen (beranda):**
```blade
<div class="kpis">
    <x-ui.kpi tone="t1" :label="__('Hadir hari ini')" icon="check" :value="$dashboard['present_today']" :suffix="'/'.$dashboard['total_employees']">
        <div class="f"><span class="trend up">{{ $dashboard['attendance_rate'] }}%</span></div>
    </x-ui.kpi>
    <x-ui.kpi tone="t2" :label="__('Terlambat')" icon="clock" :value="$dashboard['late_today']" />
    <x-ui.kpi tone="t3" :label="__('Cuti & izin')" icon="plane" :value="$dashboard['on_leave_today']" />
    <x-ui.kpi tone="t4" :label="__('Belum absen')" icon="alertC" :value="$dashboard['absent_today']" />
</div>
```
(VERIFIKASI: `attendance_rate` bertipe angka persen di `DashboardController`; bila berupa string berformat, tampilkan apa adanya.)

**Kode 2 — status inbox tanpa "Tier":**
```blade
@php $pill = ['pending' => ['warn', 'clock'], 'approved' => ['ok', 'check'], 'rejected' => ['dg', 'x']][$req['status']] ?? ['n', 'minus']; @endphp
<x-ui.status :tone="$pill[0]" :icon="$pill[1]">{{ $req['status_label'] }}</x-ui.status>
```

**Kode 3 — tombol tambah karyawan yang dinonaktifkan untuk yang tidak berwenang (tooltip, bukan sembunyi):**
```blade
@can('manage', \App\Models\Employee::class)
    <x-ui.button href="{{ route('employees.create') }}" icon="uplus">{{ __('Tambah karyawan') }}</x-ui.button>
@else
    <x-ui.button variant="ghost" icon="lock" class="dis" aria-disabled="true"
        title="{{ __('Hanya Management / HRD yang dapat menambah atau mengubah data karyawan') }}">{{ __('Tambah karyawan') }}</x-ui.button>
@endcan
```
(VERIFIKASI: `@can('manage', Employee::class)` memanggil `EmployeePolicy::manage` yang mengembalikan `Response`; `Response::deny` → `@can` salah. Uji dengan login company_admin.)

**Kode 4 — drawer detail inbox (hanya bila O-F8a-1 disetujui):**
```blade
<x-ui.drawer id="approvalDrawer" :title="__('Detail pengajuan')">
    {{-- pindahkan isi <div class="body" id="detailBody"> ke sini, id & atribut tetap --}}
    <x-slot:footer>
        <button type="button" class="btn danger" id="btnReject">{{ __('Tolak') }}</button>
        <button type="button" class="btn ok" id="btnApprove">{{ __('Setujui') }}</button>
    </x-slot:footer>
</x-ui.drawer>
```
(VERIFIKASI: id tombol Setujui/Tolak yang dipakai JS — `grep -n "getElementById('btn" resources/views/approvals/index.blade.php`; pakai id yang sudah ada, bukan `btnApprove` bila berbeda.)

## 8. Cek lulus

Gate (dari `web\`): [ ] `vendor/bin/pint --test` [ ] `vendor/bin/phpstan analyse --memory-limit=2G --no-progress` [ ] `php artisan test --compact` [ ] `php scripts/check-translations.php lang/en.json app resources/views`.

Grep:
- [ ] `grep -rniE "tier [123]|tier 1|tier 2|tier 3" resources/views/dashboard.blade.php resources/views/dashboard resources/views/approvals resources/views/employees resources/views/departments resources/views/positions resources/views/face-enrollments` → kosong.
- [ ] `grep -rniE "finance|persetujuan atasan|> ?Rp 5|5\.000\.000" resources/views/approvals resources/views/dashboard.blade.php` → kosong.
- [ ] `grep -rniE "E0182D|8B0D1A|#[0-9A-Fa-f]{6}\b" resources/views/dashboard.blade.php resources/views/dashboard resources/views/approvals resources/views/employees resources/views/departments resources/views/positions resources/views/face-enrollments` → kosong (kecuali pengecualian putih di atas isi berwarna: `#fff`; jika ada, ganti `var(--on-inv)`/komentar).
- [ ] `grep -rniE "perseverance|pti\.co\.id" resources/views/dashboard.blade.php resources/views/approvals` → kosong (nama tenant dinamis dari `$dashboard['office_label']`).
- [ ] `grep -n "route('approvals.batch" resources/views/approvals/index.blade.php` masih ada.
- [ ] `git diff --stat -- routes app` → **kosong** (tidak ada perubahan backend).

Screenshot terang + gelap, lebar 1280 px, per role terkait:
- [ ] W-SDM-01 (hrd) · [ ] W-SDM-02 (ceo) · [ ] W-SDM-03/04 (hrd; inbox berisi + detail cuti) · [ ] W-SDM-05 (inbox kosong; hapus data uji sementara atau pakai akun tanpa pengajuan) · [ ] W-SDM-06 (daftar; kosong hasil cari) · [ ] W-SDM-07/08 (detail; tab kehadiran) · [ ] W-SDM-09 (galat validasi) · [ ] W-SDM-10 · [ ] W-SDM-11 · [ ] W-SDM-12 · [ ] W-SDM-13 · [ ] W-SDM-14 (antrean & kosong) · [ ] company_admin membuka `/employees` (tombol Tambah nonaktif + tooltip) · [ ] taiwan membuka `/employees` (tanpa aksi).
- [ ] Status selalu ikon + teks. Error/tolak memakai `--dg` bukan merah produk.

## 9. Commit

Di `web\` branch `redesign/ui-v2`, tanpa `Co-Authored-By`, tanpa push:
1. `feat(dashboard): management and ceo dashboard on new components` (grup A)
2. `feat(approvals): single-decision inbox copy and restyle` (grup B)
3. `feat(employees): restyle directory, profile, form, import and resigned list` (grup C)
4. `feat(hr-structure): restyle departments, positions and face enrollment queue` (grup D)
5. `test(ui): update expectations for restyled hr screens` (grup E)

## 10. Pitfalls (konkret dari kode)

1. **`approvals/index.blade.php` digerakkan JS inline** lewat atribut `data-*` pada `.req-item` dan id detail. Menghapus satu atribut/id mematikan panel detail tanpa galat PHP. Uji manual: klik baris → panel terisi; tekan Setujui/Tolak.
2. **`ApprovalInboxTest`** mencari `bentrok 2 orang` dan `assertDontSee('Bayu Wicaksono')`, `assertDontSee('6 dari 12')` (data karyawan lain tidak boleh bocor ke inbox peran lain). Jangan mengubah filter data di view.
3. **Jangan memakai kata "Tier"** di UI non-pusat. Perhatikan: `reimbursements/show.blade.php` masih berisi "Tier 1–4" untuk `central_request` — itu di F8c/F8g; di F8a tidak disentuh.
4. **Controller `EmployeeController@index/show/resigned` tidak memanggil Gate** (hanya `create/edit/store/update/…` memakai `Gate::authorize('manage', …)`). Jangan menambah/mengurangi Gate di fase ini; catat sebagai temuan keamanan ke pemilik di laporan.
5. **company_admin boleh kelola karyawan (keputusan pemilik 18 Nov)** — lewat G87; jangan melonggarkan scope `company_id`.
6. **Param `?tab=`** pada profil karyawan berbahasa Inggris (`attendance`, `leaves`, `salary`); tes `EmployeeProfileTabsTest` memakainya. Jangan mengganti ke `kehadiran`.
7. **`BulkEmployeeActionRequest`** hanya `activate|deactivate|export`; jangan menambah opsi di UI.
8. **Pager** controller `paginate(15)` (employees); `withQueryString()` dipertahankan agar filter tidak hilang saat pindah halaman.
9. **Taiwan membuka `/employees`**: policy `view` mengizinkan; `edit` → 403 (F8g menangani layar 403 khas). Jangan menampilkan tombol ubah untuk Taiwan.
10. **R&D Leader**: `isRdLeader()` juga true untuk pengguna dengan posisi tertentu (lihat `User::isRdLeader`) dan hanya melihat departemen "Technology" di filter. Jangan mengganti string "Technology".
11. **`dashboard.blade.php` memuat blok `sr-only` untuk super_admin** (`Total User`, `Aktivitas Sistem`) yang diuji `I18nLocalizationTest` — pertahankan.
12. **Checker terjemahan**: teks dinamis pakai `__('… :n …', ['n' => $x])`; jangan `__('Tab '.$x)`. Kunci `employees.*`, `departments.*`, `positions.*`, `face_enrollment.*` adalah kunci grup (dilewati checker).
13. **Hapus/ubah karyawan memakai SweetAlert `data-confirm`** (`resources/js/app.js` ±185–260); jangan ganti dengan `onclick="confirm()"`.
14. **Foto wajah** disajikan lewat route yang mengecek policy (`face-enrollments.photo`); jangan memakai `asset('storage/…')` untuk foto pose.
15. **Warna**: `Terlambat`/`Peringatan` = `--wr`; `Tolak`/`Alpa`/galat = `--dg`; merah produk hanya aksi utama/menu aktif/badge. Bar kehadiran <90% = kuning (`--wr`), bukan merah.

## Daftar G baru (F8a) — G21–G30

| ID | Kebutuhan | Dipakai di |
|---|---|---|
| G21 | Payload dashboard per role: CEO (daftar pengajuan tahap CEO, periode bulan/kuartal/tahun), cincin payroll 4 tahap, `Ingatkan` belum absen, ringkasan PDF, pengumuman terbaru, hitungan koreksi absen | W-SDM-01/02 |
| G22 | Inbox: item `Absen ditinjau` & `Koreksi absen`, filter umur/pemutus/urut, riwayat keputusan, deep link `?open=`, setujui massal campuran, urung (toast `Batalkan`), data terstruktur saldo sebelum→sesudah, lampiran, jejak persetujuan | W-SDM-03/04/05 |
| G23 | Form karyawan: kontak darurat, shift default, atasan langsung, draf otomatis, pesan NIK ganda berisi pemilik; impor: laporan error .xlsx & saran per sel & progres | W-SDM-09/10 |
| G24 | "Tampilkan" data sensitif (NIK/rekening/BPJS/NPWP) dengan konfirmasi ulang + audit log | W-SDM-07 |
| G25 | Proses resign: alasan terstruktur, exit checklist, jadwal nonaktif akun, status "Keluar, checklist 3/5" | W-SDM-13 |
| G26 | Posisi: level L1–L5, rentang gaji, penanda lowongan, tampilkan gaji via PIN/2FA 5 menit | W-SDM-12 |
| G27 | Departemen: kepala, lokasi, kelompok, bagan struktur + ekspor PDF | W-SDM-11 |
| G28 | Daftar karyawan: kolom shift, filter tersimpan, aksi massal atur shift/ubah departemen/kirim pengingat wajah | W-SDM-06 |
| G29 | Registrasi wajah: skor per pose, konsistensi, anti-spoof, deteksi mirip karyawan lain, saran minta ulang; foto absen per tanggal | W-SDM-14, W-SDM-08 |
| G30 | Ekspor absen per karyawan | W-SDM-08 |

**Keputusan pemilik:** **O-F8a-1** inbox tabel penuh + drawer (mockup) atau restyle master-detail yang ada (default: restyle master-detail; tabel/drawer jika disetujui). **O-F8a-2** apakah data sensitif yang sekarang tampil penuh boleh disamarkan di web (default: tidak diubah). **O-F8a-3** company_admin dibolehkan menambah/mengubah karyawan atau tidak (default: 403 + tombol nonaktif; opsi (a) cabut `manage_employees`, (b) tambah `isCompanyAdmin()` di middleware/policy — W-ADM-13).
