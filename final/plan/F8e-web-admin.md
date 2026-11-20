# F8e · Web — Admin Perusahaan (W-ADM-01 … W-ADM-13)

Ikuti `00-aturan-dan-cara-kerja.md`. Token `01`. Komponen `02` Bagian B (ID `B-n`, dibuat di F7 — **dipakai, jangan ditulis ulang**). Mockup: `final/web-admin.html`. Repo `C:\PROJECT\External\System HR\web\`, branch `redesign/ui-v2`.

> **Catatan mockup:** `web-admin.html` memuat bagian W-ADM-01, 04, 05, 08, 09, 10, 11, 12, 13 saja. Bagian bernomor 02 (Pengguna), 03 (Buat pengguna), 06 (Profil perusahaan), 07 (Kantor & geofence) tercantum di daftar isi tetapi **tidak ada isinya**. Untuk layar itu pakai pola W-SA-06/07/08 (`web-superadmin.html`) dan komponen B-4/B-7; lihat §6. Laporkan ke pemilik: mockup W-ADM-02/03/06/07 belum dibuat.

## Pembaruan 18 Nov — gap yang kini dibangun

Keputusan pemilik 18 Nov: gap yang dibutuhkan **dibangun** di fase backend (FB) sebelum fase ini. Daftar lengkap: `FB-00-triase-gap.md`.

**Prasyarat backend:** FB-2b (G87, G24), FB-3a (G2, G65), FB-3b (G64), FB-4a (G44), FB-6a (G61–G63) selesai.

| G | Layar / fallback lama | Kini dibangun penuh | FB |
|---|---|---|---|
| G61 | Dashboard admin dasar | Metrik, checklist kesehatan, aksi cepat, profil perusahaan (W-ADM-01/06) | FB-6a |
| G62 | Pengguna dasar | Reset sandi, izin efektif, sesi, nonaktifkan 2FA, undangan (W-ADM-04) | FB-6a |
| G63 | Pengaturan dasar | Kartu absensi wajah, notifikasi, daftar lokasi kantor (W-ADM-05/07) | FB-6a |
| G64 | Kebijakan cuti/jadwal dasar | Lampiran, minimal pengajuan, aturan lembur (W-ADM-09/10) | FB-3b |
| G65, G2 | Alur persetujuan statis | Eskalasi, jenis Koreksi absen, toggle alur pusat (W-ADM-08) | FB-3a |
| G87 | Tombol karyawan nonaktif | Tombol normal untuk company_admin | FB-2b |
| G24, G44 | — | Tampilkan data sensitif; pengaturan BPJS/PPh | FB-2b / 4a |

**Tetap fallback:** G59 kartu "terkunci" (NANTI).

Teks lama di bawah yang berbunyi "jangan dibangun / pakai fallback" untuk G yang BANGUN dianggap digantikan oleh bagian ini; bila ragu, ikuti bagian ini dan `FB-00-triase-gap.md`.

## 1. Tujuan

Menggambar ulang area konfigurasi tenant untuk role **company_admin** (dan Management untuk yang berizin sama): beranda admin, pengguna & akses, pengaturan (indeks, profil perusahaan, kantor & geofence, alur persetujuan, kebijakan cuti, jadwal & shift, libur, komponen gaji), serta perilaku UI untuk modul bersama (W-ADM-13).

Aturan (00 §3 butir 9) yang wajib tampil benar di **Alur persetujuan** (W-ADM-08):
- Semua pengajuan umum (cuti, izin/sakit, lembur, reimburse lokal, koreksi absen, klarifikasi) = **satu keputusan** oleh General Manager / Asisten GM / Management; keputusan pertama mengunci. **Tanpa** Tier 1/2/3, tahap Finance, persetujuan atasan langsung, ">Rp 5 jt".
- **Alur pengajuan ke pusat** (`central_request`, 4 tahap: Karyawan → R&D Software Engineering Leader → General Manager → CEO → Kantor Pusat Taiwan) = fitur khusus perusahaan tertentu (PTI) dengan tag `Alur khusus · aktif untuk perusahaan tertentu (PTI)`. **Saklar per perusahaan (G2) belum ada di backend → TIDAK dibuat di fase ini**; tampilkan sebagai kartu informasi tanpa kontrol.

Fase ini hanya tampilan; tidak mengubah route, controller, policy, validasi.

## 2. Prasyarat

- F7 selesai (11 file `components/ui/*`, `product-mark`). Cek (dari `web\`): `ls resources/views/components/ui`.
- F8a (dashboard bercabang per role) **disarankan lebih dulu**; bila belum, ikuti langkah 1.
- Branch `redesign/ui-v2`, `git status` bersih, gate baseline dicatat.
- Akun uji: company_admin di `database/seeders/UserSeeder.php` (cari `company_admin`); `hrd@aranus.local`; `admin@aranus.local` (super_admin).
- Keputusan terbuka: **G2** (saklar alur pusat) belum ada; O-F8e-1, O-F8e-2 (akhir file).

## 3. File wajib dibaca

Mockup `web-admin.html` W-ADM-01, 04, 05, 08–13 (terang+gelap + catatan "Kenapa begini/Catatan kode") dan, sebagai pola, `web-superadmin.html` W-SA-06, 07, 08. `02` B-1…B-13.

Kode:
- `routes/web.php` baris 475–540 (users, roles, companies, settings).
- `app/Http/Controllers/{UserController (index 27–90, create 100, store 114, show 207, edit 233, update 240, toggleStatus), SettingController (index 37, company 144, updateCompany 179, leavePolicy 375, storeLeaveType 398, updateLeaveType 455, approvalFlow 557, updateApprovalFlow 595, schedule 938, updateSchedule 1030), OfficeSettingController (edit 27, update 36), HolidayController, PayrollComponentController, DashboardController}.php`.
- `app/Policies/{UserPolicy,OfficeSettingPolicy}.php`, `app/Models/{ApprovalSetting,LeaveType,Role}.php` (`Role::PTI_EXCLUSIVE_ROLES`).
- Views: `dashboard.blade.php`, `users/{index,create,show,edit}.blade.php`, `settings/{index,_nav,company,office,approval-flow,leave-policy,schedule,holidays}.blade.php`, `payrolls/components.blade.php`.
- Tes: `tests/Feature/{ApprovalFlowSettingsTest,CompanyPolicySettingsTest,CompanySettingsTest,LeavePolicySettingsTest,GeofenceSpatialTest,HolidayManagementTest,PayrollComponentsTest,ScheduleSettingsAndErrorPagesTest,RbacAuthorizationTest,RouteAuthorizationMatrixTest,I18nLocalizationTest}.php`, `tests/Feature/*User*` (`ls tests/Feature | grep -i user`).

## 4. File boleh diubah / dibuat

**MODIFY** (`web\`): `resources/views/dashboard.blade.php` (hanya titik include), `resources/views/users/{index,create,show,edit}.blade.php`, `resources/views/settings/{index,_nav,company,office,approval-flow,leave-policy,schedule}.blade.php`, `resources/css/clean-ui.css`, `lang/en.json`, tes yang ekspektasi teksnya berubah.

**BARU**: `resources/views/dashboard/_admin.blade.php` (W-ADM-01).

**Pembagian file dengan fase lain (agar tidak bentrok):**
- `users/*.blade.php`: F8e mengerjakan restyle dasar untuk semua role; **F8f** menambah elemen khusus Super Admin di file yang sama **di dalam `@if ($isSuperAdmin)`** (kolom Tenant, email tersamar, tombol 2FA).
- `settings/index.blade.php`: F8e mengerjakan dua varian (Management W-PRS-14 dan Admin W-ADM-05); **F8f** menambah varian Super Admin (W-SA-14) lewat partial `settings/_platform.blade.php`.
- `settings/holidays.blade.php` dan `payrolls/components.blade.php`: sudah dikerjakan F8b / F8c; F8e hanya menambah tautan "Buka modul" di kartu pengaturan (tidak menyentuh file itu).

**JANGAN diubah**: `routes/*`, semua controller, policy, service, `app/Http/Requests/*`, model, migrasi, `app/Http/Middleware/*`; seeder role/izin (tidak mengubah `manage_employees` company_admin — O-F8e-1); nama field form; nama route `settings.approval-flow.update`; `ApprovalSetting` kolom (`approver_roles`, `sla_hours`, `lock_first_decision`, `notify_on_submission`, `notify_requester_on_decision`, `notes`).

## 5. Langkah bernomor

Satu langkah = satu perubahan; setiap langkah ada **cek:**. Gate penuh sebelum tiap commit.

### Grup A — beranda admin (W-ADM-01)

1. `dashboard.blade.php`: bila belum ada percabangan per role dari F8a, tambahkan di awal `@section('content')`:
   ```blade
   @php $u = auth()->user(); @endphp
   @if ($u->isCompanyAdmin())
       @include('dashboard._admin')
   @else
       {{-- tampilan Management / CEO (F8a) --}}
   @endif
   ```
   dan bungkus sisa halaman di cabang `@else`. **Blok `sr-only` super_admin (baris 38–50) tetap di luar percabangan.** **cek:** `php artisan test --compact --filter=DashboardMetricsTest`.
2. Buat `resources/views/dashboard/_admin.blade.php` sesuai §6 W-ADM-01 memakai **hanya** kunci `$dashboard` yang ada (`present_today`, `late_today`, `on_leave_today`, `absent_today`, `total_employees`, `unregistered_faces_count`, `total_pending_attention`, `payroll_summary`, `recent_activities`/`recent_feed`). Kartu tanpa data (pengguna aktif, undangan tertunda, 2FA %, login gagal, kesehatan konfigurasi) **tidak ditampilkan** (G61). **cek:** login company_admin → halaman render tanpa error.

> Commit grup A.

### Grup B — pengguna & akses (W-ADM-02/03/04)

3. `users/index.blade.php`: kolom sekarang `Pengguna | Peran | Karyawan tertaut | Status akun | 2FA | Login terakhir | Aksi`; query `search`, `role`, `status`. Restyle B-4 + chip peran dengan hitungan (`$roleCounts`). Company_admin **hanya** melihat pengguna tenantnya dan tanpa peran `super_admin`/peran eksklusif PTI (logika controller — jangan diubah). Tombol `Undang pengguna`/`Buat pengguna` → `users.create`. **cek:** `php artisan test --compact --filter=User`.
4. `users/create.blade.php` + `edit.blade.php`: form B-7. Validasi (diverifikasi): `name` required max 255; `email` required email max 255 unique; `role_id` required exists; `employee_id` nullable exists unique; `password` required (create) / nullable (edit) min 8 confirmed; `status` ∈ `active,inactive`. Pilihan peran sebagai kartu berpenjelasan = tampilan dari daftar `$roles` yang dikirim controller (jangan menulis daftar peran sendiri).
5. `users/show.blade.php` (W-ADM-04): header (avatar, nama, email, kode karyawan, peran) + aksi `Ubah peran` (`users.edit`), `Nonaktifkan`/`Aktifkan` (`users.toggle-status` POST, konfirmasi `data-confirm`). `Reset kata sandi`, `Izin efektif`, daftar sesi, `keluarkan perangkat` = G62 → hanya tampilkan bila datanya sudah ada di view sekarang.

> Commit grup B.

### Grup C — pengaturan (W-ADM-05, 06, 07, 08, 09, 10, 11, 12)

6. `settings/index.blade.php` (W-ADM-05 dan W-PRS-14): kartu kategori **hanya** untuk tujuan yang rutenya ada: Profil perusahaan (`settings.company`), Kantor & aturan absen (`settings.office`), Jam kerja (`settings.schedule`), Hari libur (`holidays.index`), Kebijakan cuti & izin (`settings.leave-policy`), Alur persetujuan (`settings.approval-flow`), Komponen gaji (`payrolls.components`), Pengguna (`users.index`), Akun saya (`settings.account`); `Integrasi` (`settings.integrations`) = kartu **terkunci** (hanya Super Admin: tulis `Hanya Super Admin`). Kartu mengikuti `settings/_nav.blade.php` (kondisi `$canCompany`, `$canOffice`, `$canPolicy`, `$canHolidays`, `$canUsers`, `$canSuperAdmin` — pakai variabel/kondisi yang sama, jangan ditulis ulang). Kartu terkunci untuk role lain (Management tidak melihat Profil perusahaan/Pengguna): tampil abu dengan alasan `Hanya Admin Perusahaan`. "Absensi wajah" dan "Notifikasi & pengingat" **tidak ada rutenya** → tidak ditampilkan (G63). `diubah {tanggal}` hanya bila data `updated_at` tersedia di view; jika tidak, hilangkan.
7. `settings/company.blade.php` (W-ADM-06, **tanpa mockup**): form B-7 dengan field yang sekarang: `name` required max 255; `code` required max 32 unique (huruf besar otomatis); `email`; `phone`; `address`; `time_zone` required `timezone:all`. Aturan akses `authorizeCompanySettings` (super_admin & company_admin; Management 403). Nama legal/NPWP/logo/bahasa = G61/G64 → tidak ditampilkan. **cek:** `php artisan test --compact --filter=CompanySettingsTest`.
8. `settings/office.blade.php` (W-ADM-07, **tanpa mockup**): form kantor & geofence: `company_name`, `address`, `zone_type` ∈ `radius,polygon`, `latitude` −90..90, `longitude` −180..180, `radius_meters` 10–50000, `time_zone`, `block_mock_gps`, `polygon_coordinates`. Peta (`resources/js/geofence-map.js`) tidak diubah; hanya bungkus kartu B-3. Daftar 2 lokasi, validasi wajah+GPS = G63. **cek:** `php artisan test --compact --filter=GeofenceSpatialTest`.
9. `settings/approval-flow.blade.php` (W-ADM-08): **inti fase ini.** Per `request_type` (`leave`, `overtime`, `reimbursement`; dari `$approvalSettings`): kartu alur **satu keputusan** (diagram 3 simpul `Mulai: Karyawan mengajukan` → `Keputusan: General Manager / Asisten GM / Management` → `Selesai`) + form `approver_roles[]` (checkbox peran; nilai hanya `manager_hrd`, `company_admin`, `super_admin` — **label yang ada: `Management`, `Company Admin`, `Super Admin`** dari `$availableApproverRoles`), `sla_hours` (1–720 jam), `lock_first_decision`, `notify_on_submission`, `notify_requester_on_decision`, `notes` (≤500). Hapus semua kata "Tier"/"tingkat"/"Finance". Kartu info `Alur pengajuan ke pusat` (tag `Alur khusus · aktif untuk perusahaan tertentu (PTI)`, diagram 4 simpul, teks `Aktifkan per perusahaan. Bila mati, pengajuan ke pusat tidak tersedia di aplikasi.`) **tanpa saklar** + catatan `Pengaturan ini akan tersedia setelah fitur per perusahaan dibuat.` (G2). Eskalasi otomatis (`bila belum diputuskan dalam N hari kerja … ke pemutus lain`) = G65 → tidak ditampilkan. Tabel `Ringkasan semua alur`: `Jenis | Pemutus | Catatan | Menunggu` (`$volumeStats[...]['pending']`). **cek:** `php artisan test --compact --filter=ApprovalFlowSettingsTest`.
10. `settings/leave-policy.blade.php` (W-ADM-09): tabel jenis cuti + editor; field sekarang: `code` (regex `^[a-z0-9_]+$`, unik per perusahaan), `name` required max 120, `default_quota` integer 0–365, carry over (`max_carry_over`), `team_capacity`. Akses `authorizeCompanyPolicy` (super_admin, company_admin, manager_hrd). Kolom `Lampiran`, `Min. pengajuan`, `Berlaku untuk`, pratinjau dampak = G64 → tidak ditampilkan. `LeavePolicySettingsTest`/`CompanyPolicySettingsTest` mengunci teks — jalankan.
11. `settings/schedule.blade.php` (W-ADM-10): form jam kerja sekarang: `start_time`/`end_time` (`H:i`), `tolerance_minutes` 0–120, `work_days[]` min 1. Daftar 4 shift + garis waktu 24 jam = G64 (model `Shift` dikelola di `schedules` bila fitur aktif) → tidak ditampilkan. Tes `ScheduleSettingsAndErrorPagesTest` mengunci `Jam kerja`, `1 notifikasi`, `st-day` — pertahankan.
12. W-ADM-11 (libur) dan W-ADM-12 (komponen gaji): **tidak dikerjakan di sini** (lihat F8b langkah 12 dan F8c langkah 9). Di kartu pengaturan (langkah 6) cukup tautan.

> Commit grup C.

### Grup D — modul bersama (W-ADM-13)

13. W-ADM-13 bukan halaman: aturan tampilan company_admin pada layar F8a–F8d. **KEPUTUSAN PEMILIK (18 Nov): Admin Perusahaan (company_admin) BOLEH menambah, mengubah, mengimpor, dan menghapus karyawan di perusahaannya sendiri.** Kerjakan G87 dulu (backend), baru tampilkan tombol normal (bukan nonaktif). Tombol `Tambah karyawan`, `Impor`, `Ubah`, `Hapus` tampil normal untuk company_admin setelah G87 selesai di F8a.

### Grup E — bahasa & tes

14. Teks baru → `__()` + `lang/en.json`; `php scripts/check-translations.php lang/en.json app resources/views`.
15. Perbarui tes yang ekspektasi teksnya berubah (hanya teks). Gate penuh.

## 6. Spesifikasi per layar

Matriks izin (diverifikasi: `routes/web.php`, `UserPolicy`, `OfficeSettingPolicy`, `SettingController`, seeder):

| Fitur | super_admin | company_admin | manager_hrd | ceo/rd_leader/taiwan |
|---|---|---|---|---|
| `/dashboard` (`view_dashboard`) | ya | ya | ya | ya |
| `/users*` (`role:super_admin,company_admin` + `manage_users`; `UserPolicy::manage` per target) | semua tenant | hanya tenant sendiri, **bukan** super_admin | **403** | 403 |
| `/roles*` (`role:super_admin`) | ya | 403 | 403 | 403 |
| `/settings` (indeks), `/settings/account` | ya | ya | ya | ya (akun: semua) |
| `/settings/company` (`authorizeCompanySettings`) | ya | ya | **403** | 403 |
| `/settings/office` (`OfficeSettingPolicy::manage`: super_admin atau `manage_employees`/`view_attendance`; Taiwan ditolak) | ya | ya | ya | rd_leader ya (`view_attendance`)*, taiwan 403 |
| `/settings/leave-policy`, `/settings/schedule`, `/settings/approval-flow` (`authorizeCompanyPolicy`: super_admin, company_admin, manager_hrd) | ya | ya | ya | 403 |
| `/settings/integrations` (`authorizeSuperAdmin`) | ya | **403** | 403 | 403 |

\*VERIFIKASI `OfficeSettingPolicy::manage` untuk rd_leader sebelum menulis teks.

> Taiwan: banner `Mode baca saja` (F7). Layar pengaturan tenant tidak untuk Taiwan.

---

### W-ADM-01 · Beranda admin

- **Route:** `dashboard` · `GET /dashboard` · `DashboardController@index` (`permission:view_dashboard`). **View BARU:** `resources/views/dashboard/_admin.blade.php` (di-`@include` dari `dashboard.blade.php` untuk `isCompanyAdmin()`).
- **Layout:** `x-ui.page-header` (`Selamat pagi, {nama}`; subjudul `{tanggal} · {office_label} · {total_employees} karyawan aktif`; aksi `Audit trail` → `route('audit-logs.index')`, `Pengaturan` → `route('settings.index')`) → baris KPI `x-ui.kpi`: `Hadir hari ini`, `Terlambat`, `Cuti / izin`, `Belum absen` (data ada) → kartu **Perlu perhatian**: `Wajah belum terdaftar` (`unregistered_faces_count`, tombol `Buka registrasi wajah` → `face-enrollments.index`), `Persetujuan menunggu` (`total_pending_attention`; teks `Ditangani GM / Management` — **bukan** "ditangani atasan") → kartu **Payroll** (`payroll_summary`) → kartu **Aktivitas audit terbaru** (`recent_feed`/`recent_activities` bila tersedia; tautan `Lihat semua`).
- **State:** kosong — kartu bernilai 0 → `Semua beres`; memuat — server-render.
- **USULAN (jangan dibangun):** `Pengguna aktif`, `Undangan tertunda`, `2FA aktif (akun web) %`, `Login gagal 24 jam`, `Kesehatan konfigurasi % siap` beserta checklist, `Buat 8 akun`, `Kirim pengingat`, `Wajibkan 2FA` (G61).

### W-ADM-02 · Pengguna (daftar) — tanpa mockup

- **Route:** `users.index` · `GET /users` · `UserController@index` (`search`, `role`, `status`; middleware `role:super_admin,company_admin` + `manage_users`). **View:** `users/index.blade.php`.
- **Layout:** `x-ui.page-header` (`Pengguna & akses`; aksi `Undang pengguna` → `users.create`) → chip peran dengan hitungan → toolbar (`Cari nama atau email`, status) → `x-ui.data-table` (kolom langkah 3; status B-5 dengan ikon+teks: `Aktif` ok+check, `Nonaktif` n+minus; `2FA` `Aktif`/`Belum`).
- **State:** kosong → `x-ui.empty` `Tidak ada pengguna` + `Hapus filter`.

### W-ADM-03 · Buat pengguna — tanpa mockup

- **Route:** `users.create` `GET /users/create`; `users.store` `POST /users`. **View:** `users/create.blade.php`.
- **Layout (B-7):** `← Pengguna` → header (`Buat pengguna`) → bagian `Identitas` (`name`, `email`) → `Peran` (kartu pilihan dari `$roles`) → `Karyawan tertaut` (`employee_id`, opsional) → `Kata sandi` (`password` + konfirmasi) → `Status` → `.sticky-act` (`Batal`, `Buat pengguna`).
- **Validasi:** langkah 4. Email dipakai → `err` di field (pesan server).

### W-ADM-04 · Detail pengguna

- **Route:** `users.show` `GET /users/{user}`; `users.edit` `GET …/edit`; `users.update` `PUT`; `users.toggle-status` `POST`. **View:** `users/show.blade.php` (+ `edit.blade.php`).
- **Layout:** header (monogram/foto, nama, `email · kode karyawan`, chip peran) + aksi (`Ubah peran`, `Nonaktifkan`) → kartu `Informasi akun` (peran, tenant, status, login terakhir, 2FA) → kartu `Riwayat` bila ada (`Audit Log History` sudah di view; pertahankan).
- **State:** tanpa izin → 403 F7 (`UserPolicy::manage` per target: tidak boleh mengelola super_admin / tenant lain); nonaktifkan → `data-confirm`.
- **USULAN:** `Reset kata sandi`, `Izin efektif` (daftar), sesi aktif + keluarkan perangkat, `Nonaktifkan 2FA` (G62).

### W-ADM-05 · Pengaturan · indeks

- **Route:** `settings.index` · `GET /settings` · `SettingController@index`. **View:** `settings/index.blade.php` (+ `_nav.blade.php`).
- **Layout:** `x-ui.page-header` (`Pengaturan`; subjudul `Konfigurasi {nama perusahaan}. Perubahan tercatat di audit trail.` — nama dari `$user->company?->name`/`$appInfo['company']`) → kotak cari klien `Cari pengaturan` (filter kartu via JS ringan, opsional) → grup kartu `Perusahaan`, `Kehadiran & waktu`, `Keuangan & sistem` (langkah 6); tiap kartu: ikon, judul, deskripsi satu baris, tautan.
- **State:** kartu terkunci (tanpa tautan, kursor biasa, label alasan); gelap token.
- **Varian Management (W-PRS-14):** file sama; kartu Profil perusahaan & Pengguna terkunci `Hanya Admin Perusahaan`. **Menu Pengaturan di sidebar Management tidak ditambahkan** (tes) — halaman dicapai lewat URL/palet.

### W-ADM-06 · Profil perusahaan — tanpa mockup

- **Route:** `settings.company` `GET /settings/company`; `settings.company.update` `PUT` · `SettingController@company/updateCompany`. **View:** `settings/company.blade.php`.
- **Layout:** `← Pengaturan` → header `Profil perusahaan` → form langkah 7 → `.sticky-act` (`Batal`, `Simpan`). Sandi/ubah kode unik: kode otomatis huruf besar.
- **State:** galat validasi `is-invalid`+`err`; sukses → flash toast.

### W-ADM-07 · Kantor & geofence — tanpa mockup

- **Route:** `settings.office` `GET /settings/office`; `settings.office.update` `PUT` · `OfficeSettingController@edit/update`. **View:** `settings/office.blade.php`.
- **Layout:** header `Kantor & aturan absen` → kartu peta (JS lama) + form (langkah 8) → `.sticky-act`.
- **State:** `zone_type=polygon` → field `polygon_coordinates`; galat koordinat → `err`.

### W-ADM-08 · Alur persetujuan

- **Route:** `settings.approval-flow` `GET /settings/approval-flow`; `settings.approval-flow.update` `PUT /settings/approval-flow/{approvalSetting}` · `SettingController@approvalFlow/updateApprovalFlow`. **View:** `settings/approval-flow.blade.php`. **Role:** super_admin, company_admin, manager_hrd.
- **Layout (atas→bawah):** `← Pengaturan` → header (`Alur persetujuan`; subjudul `{N} pengajuan sedang berjalan memakai alur ini. Perubahan hanya berlaku untuk pengajuan baru.`; aksi `Buka inbox` → `approvals.index`) → chip hitungan (`Cuti n`, `Lembur n`, `Reimburse n` dari `$volumeStats`) → per jenis pengajuan: kartu `{label} · 1 keputusan` (diagram: `Mulai · Karyawan mengajukan` → `Keputusan · General Manager / Asisten GM / Management` + `Siapa pun dari tiga peran ini yang pertama memutuskan; keputusan pertama mengunci.` → `Selesai · Disetujui`) + chip `SLA {n} jam` + form (peran pemutus, SLA, kunci keputusan pertama, notifikasi pemutus, kirim hasil ke pengaju, catatan) + `Simpan` → kartu `Alur pengajuan ke pusat` (informasi, tanpa saklar) → tabel `Ringkasan semua alur`.
- **Teks wajib:** `Satu keputusan untuk semua jenis pengajuan umum. Tidak ada tingkat bertahap dan tidak ada syarat nominal.`
- **Validasi (diverifikasi):** `approver_roles` required array min 1 (`Pilih minimal satu peran pemutus persetujuan.`); setiap nilai ∈ `manager_hrd,company_admin,super_admin`; `sla_hours` nullable integer 1–720 (`Target waktu respons minimal satu jam.`); `notes` ≤500. `primary_role` diturunkan server — jangan dikirim.
- **State:** simpan → flash sukses + audit (`approval_setting_updated`); gagal → `err` per field; tanpa izin → 403 F7.
- **Gelap:** token. **Tag `Alur khusus`:** ikon `flag`/`info` + teks, gaya B-5 `br`.
- **USULAN:** saklar alur pusat (G2), eskalasi otomatis + pemutus eskalasi, jenis `Koreksi absen` (G65).

### W-ADM-09 · Kebijakan cuti

- **Route:** `settings.leave-policy` `GET /settings/leave-policy`; `settings.leave-policy.store` `POST`; `settings.leave-policy.update` `PUT /settings/leave-policy/{leaveType}`. **View:** `settings/leave-policy.blade.php`.
- **Layout:** `← Pengaturan` → header (`Kebijakan cuti`; subjudul `{n} jenis aktif`; aksi `Saldo per karyawan` → `leave-requests.quotas`, `Tambah jenis cuti`) → tabel jenis (kolom: Jenis (nama+kode), Jatah, Carry over, Status) → editor (modal B-9/kartu) memakai form sekarang.
- **Validasi:** langkah 10. Jenis dipakai tidak dihapus (tidak ada tombol hapus di kode; jangan menambah).
- **State:** jatah 0 → peringatan `Jenis ini tidak bisa diajukan` hanya bila view sudah menyiratkan; kosong → `x-ui.empty`.

### W-ADM-10 · Jadwal & shift default

- **Route:** `settings.schedule` `GET /settings/schedule`; `settings.schedule.update` `PUT` · `SettingController@schedule/updateSchedule`. **View:** `settings/schedule.blade.php`.
- **Layout:** `← Pengaturan` → header (`Jam kerja`) → kartu form (`Jam masuk`, `Jam pulang`, `Toleransi telat (menit)`, hari kerja) + ringkasan (tag `st-day` yang dikunci tes) → `.sticky-act`.
- **USULAN:** daftar 4 shift + garis waktu 24 jam + aturan lembur (G64).

### W-ADM-11 · Libur & kalender kerja → F8b (W-WKT-09). W-ADM-12 · Komponen gaji & BPJS/pajak → F8c (W-KEU-08)

Tidak dibangun ulang di F8e. Kartu pengaturan menautkan ke `holidays.index` dan `payrolls.components`. Tarif BPJS/PPh21/jadwal payroll = G44 (F8c).

### W-ADM-13 · Modul bersama

- Bukan halaman. Aturan tampilan (langkah 13): tombol karyawan nonaktif + tooltip untuk company_admin; **Hapus karyawan** tidak tampil (hanya super_admin); `Pengguna & akses` hanya company_admin/super_admin; `Profil perusahaan` 403 untuk Management; `Peran & izin` super_admin saja.
- **Temuan data tidak konsisten** (untuk laporan akhir, bukan untuk diperbaiki): seeder memberi company_admin `manage_employees` dan deskripsi "mengelola operasional data karyawan", tetapi `EnsureUserCanManageEmployees`/`EmployeePolicy::manage` hanya mengizinkan super_admin & `manager_hrd`. Pilihan pemilik: (a) cabut `manage_employees` dari company_admin lalu UI menyembunyikan tombol, atau (b) tambah `isCompanyAdmin()` di middleware/policy. **Sampai diputuskan: tombol nonaktif + tooltip** (O-F8e-1).

## 7. Potongan kode

**Kode 1 — baris peran pemutus tanpa "Tier" (approval-flow):**
```blade
@foreach ($approvalSettings as $setting)
<x-ui.card :title="$setting->label.' · '.__('1 keputusan')">
    <div class="flow">
        <div class="nd s"><small>{{ __('Mulai') }}</small><b>{{ __('Karyawan mengajukan') }}</b><p>{{ __('Aplikasi mobile atau web') }}</p></div>
        <span class="ar"><svg class="ic sm"><use href="#i-cr"/></svg></span>
        <div class="nd"><small>{{ __('Keputusan') }}</small><b>{{ __('General Manager / Asisten GM / Management') }}</b>
            <p>{{ __('Siapa pun dari tiga peran ini yang pertama memutuskan; keputusan pertama mengunci.') }}</p></div>
        <span class="ar"><svg class="ic sm"><use href="#i-cr"/></svg></span>
        <div class="nd s"><small>{{ __('Selesai') }}</small><b>{{ __('Disetujui') }}</b></div>
    </div>
    {{-- form approver_roles[] sla_hours notes: pertahankan markup & name dari view sekarang --}}
</x-ui.card>
@endforeach
```
(`.flow`/`.nd`/`.ar` = kelas khusus halaman; definisikan di `clean-ui.css` memakai token: `.flow{display:flex;gap:0}.flow .nd{flex:1;border:1px solid var(--ln);border-radius:14px;padding:12px;background:var(--sf)}.flow .nd.s{background:var(--sf2);border-style:dashed}.flow .ar{width:26px;display:grid;place-items:center;color:var(--fnt)}`.)

**Kode 2 — kartu alur pusat (informasi, tanpa saklar):**
```blade
<x-ui.card :title="__('Alur pengajuan ke pusat')">
    <x-ui.status tone="br" icon="flag">{{ __('Alur khusus · aktif untuk perusahaan tertentu (PTI)') }}</x-ui.status>
    <p class="muted">{{ __('Aktifkan per perusahaan. Bila mati, pengajuan ke pusat tidak tersedia di aplikasi.') }}</p>
    <ol class="hsteps">
        <li>{{ __('Karyawan') }}</li><li>{{ __('R&D Software Engineering Leader') }}</li><li>{{ __('General Manager') }}</li><li>{{ __('CEO') }}</li><li>{{ __('Kantor Pusat Taiwan') }}</li>
    </ol>
    <div class="alert info" role="note"><svg class="ic sm"><use href="#i-info"/></svg><span>{{ __('Pengaturan ini akan tersedia setelah fitur per perusahaan dibuat.') }}</span></div>
</x-ui.card>
```

**Kode 3 — kartu pengaturan (terkunci vs terbuka):**
```blade
@php $cards = [
    ['key' => 'company', 'show' => $canCompany, 'route' => 'settings.company', 'icon' => 'build', 'title' => __('Profil perusahaan'), 'desc' => __('Nama, kode, alamat, kontak, zona waktu')],
    ['key' => 'approval', 'show' => $canPolicy, 'route' => 'settings.approval-flow', 'icon' => 'flow', 'title' => __('Alur persetujuan'), 'desc' => __('Pemutus per jenis pengajuan dan SLA')],
]; @endphp
@foreach ($cards as $c)
    @if ($c['show'])
        <a class="setc" href="{{ route($c['route']) }}"><svg class="ic"><use href="#i-{{ $c['icon'] }}"/></svg><div><b>{{ $c['title'] }}</b><p>{{ $c['desc'] }}</p></div></a>
    @else
        <div class="setc locked" aria-disabled="true"><svg class="ic"><use href="#i-lock"/></svg><div><b>{{ $c['title'] }}</b><p>{{ __('Hanya Admin Perusahaan') }}</p></div></div>
    @endif
@endforeach
```
(`$canCompany`/`$canPolicy` ada di `settings/_nav.blade.php` baris 4–12; **VERIFIKASI** cakupan variabel — bila hanya lokal di `_nav`, hitung ulang dengan kondisi yang sama, jangan mengubah `_nav`.)

**Kode 4 — tombol tambah karyawan nonaktif (company_admin):** lihat F8a kode 3 (sama persis).

## 8. Cek lulus

Gate (dari `web\`): [ ] `vendor/bin/pint --test` [ ] `vendor/bin/phpstan analyse --memory-limit=2G --no-progress` [ ] `php artisan test --compact` [ ] `php scripts/check-translations.php lang/en.json app resources/views`.

Grep:
- [ ] `grep -rniE "tier [123]|tier 1|tingkat|finance|persetujuan atasan|> ?Rp 5|5\.000\.000" resources/views/settings resources/views/users resources/views/dashboard` → kosong.
- [ ] `grep -rnE "#[0-9A-Fa-f]{6}\b|E0182D|8B0D1A" resources/views/settings resources/views/users resources/views/dashboard` → kosong (dua file `settings/*` mungkin memuat hex lama: ganti dengan token; peta `geofence-map.js` dikecualikan).
- [ ] `grep -rniE "perseverance|pti\.co\.id" resources/views/settings resources/views/users resources/views/dashboard` → kosong (nama tenant dinamis).
- [ ] `grep -rn "central_request" resources/views/settings/approval-flow.blade.php` → hanya di komentar atau kartu informasi (tanpa `<input>` saklar).
- [ ] `grep -n "name=\"approver_roles\|name=\"sla_hours\|name=\"notes\|lock_first_decision" resources/views/settings/approval-flow.blade.php` → semua masih ada.
- [ ] `git diff --stat -- routes app database` → kosong.

Screenshot terang + gelap (1280 px), akun company_admin kecuali dicatat:
- [ ] W-ADM-01 · [ ] W-ADM-02 (daftar; kosong hasil cari) · [ ] W-ADM-03 (galat validasi) · [ ] W-ADM-04 · [ ] W-ADM-05 (company_admin dan manager_hrd: kartu terkunci) · [ ] W-ADM-06 · [ ] W-ADM-07 (radius & polygon) · [ ] W-ADM-08 (3 jenis, galat "pilih minimal satu peran") · [ ] W-ADM-09 · [ ] W-ADM-10 · [ ] `/employees` (tombol Tambah nonaktif + tooltip).
- [ ] `hrd@aranus.local` membuka `/users` → 403 F7; membuka `/settings/company` → 403 F7. [ ] company_admin membuka `/roles` dan `/settings/integrations` → 403 F7.
- [ ] Status ikon + teks; galat `--dg`.

## 9. Commit

Di `web\` branch `redesign/ui-v2`, tanpa `Co-Authored-By`, tanpa push:
1. `feat(dashboard): company admin dashboard on new components` (grup A)
2. `feat(users): restyle user list, form and detail for company admin` (grup B)
3. `feat(settings): settings index, company, office, approval flow, leave policy and schedule` (grup C)
4. `fix(approval-flow): single-decision copy and central flow info card` (bagian langkah 9 bila dipisah)
5. `test(ui): update expectations for restyled admin screens` (grup E)

## 10. Pitfalls (konkret dari kode)

1. **`approval-flow` hanya menerima `manager_hrd`, `company_admin`, `super_admin`** sebagai pemutus (`Rule::in`). Peran `ceo`/`rd_leader`/`taiwan_account` **tidak** boleh muncul sebagai pilihan. Jangan menampilkan "GM/Asisten GM" sebagai nilai terpisah — label teknis `Management`.
2. **Tes yang mengunci approval-flow** (`ApprovalFlowSettingsTest`): jalankan sebelum dan sesudah; nama field & pesan validasi `Pilih minimal satu peran pemutus persetujuan.`, `Target waktu respons minimal satu jam.` tidak boleh berubah.
3. **`Role::PTI_EXCLUSIVE_ROLES`** (ceo, rd_leader, taiwan_account) disaring oleh `UserController` untuk tenant non-PTI; daftar `$roles` yang dikirim controller sudah benar — **jangan** menulis daftar peran statis di Blade.
4. **`UserPolicy::manage`** menolak mengelola super_admin dan pengguna tenant lain — tombol `Ubah`/`Nonaktifkan` untuk target terlarang harus tidak tampil (gunakan `@can('manage', $user)` bila `$user` ada; VERIFIKASI karena `manage` menerima `User $targetUser`).
5. **Integrasi** (`settings.integrations`) = super_admin saja; company_admin yang membuka = 403. Kartu Integrasi **terkunci**, bukan tautan.
6. **Management tidak boleh melihat "Pengaturan" di sidebar** (`SidebarSubmenuTest` `assertDontSee('Pengaturan')`); jangan menambah teks itu di partial sidebar/topbar untuk Management.
7. **Profil perusahaan** membatasi `code` unik per perusahaan dan huruf besar otomatis; jangan memformat ulang di klien.
8. **`geofence-map.js`** membaca id elemen form lokasi; jangan mengganti id `latitude`, `longitude`, `radius_meters`, `zone_type`, `polygon_coordinates` (cek `GeofenceSpatialTest`).
9. **Tes teks**: `CompanyPolicySettingsTest`, `LeavePolicySettingsTest`, `ScheduleSettingsAndErrorPagesTest` (`Jam kerja`, `1 notifikasi`, `st-day`), `IntegrationsSettingsTest` (`Email Keluar (Mail / SMTP)`) memeriksa teks halaman — ubah ekspektasi hanya bila teks memang berubah sesuai mockup.
10. **Checker terjemahan**: kunci grup (`users.*`, `roles.*`, `settings.*`) dilewati; kalimat bebas wajib ada di `lang/en.json`.
11. **SweetAlert** (`data-confirm`) dipakai tombol nonaktifkan pengguna & simpan konfigurasi; pertahankan atribut.
12. **Tabel 2 kolom `settings/_nav`** adalah navigasi tab lama; mockup menggantinya dengan indeks kartu. `_nav.blade.php` masih di-`@include` oleh halaman pengaturan lain — **jangan menghapusnya**; hanya restyle.
13. **Hex di `settings/*.blade.php`**: beberapa halaman lama memakai `color-mix(in srgb, var(--pr) …)` (boleh, berbasis token) dan hex literal (ganti token).
14. **Jangan membuat route/halaman** `/subscriptions`, `/system/health`, atau `/app` — itu milik F8f/F8h dan berstatus G.

## Daftar G baru (F8e) — G61–G65

| ID | Kebutuhan | Dipakai di |
|---|---|---|
| G61 | Metrik dashboard admin: pengguna aktif, undangan tertunda, 2FA akun web %, login gagal 24 jam, kesehatan konfigurasi % + checklist, aksi cepat (buat akun massal, kirim pengingat wajah, wajibkan 2FA); profil perusahaan: nama legal, NPWP, logo, bahasa | W-ADM-01, W-ADM-06 |
| G62 | Pengguna: reset kata sandi, izin efektif, daftar sesi + keluarkan perangkat, nonaktifkan 2FA (+alasan), undangan via email | W-ADM-04, W-SA-07 |
| G63 | Pengaturan: kartu `Absensi wajah` (ambang kecocokan/anti-spoof), `Notifikasi & pengingat`; kantor: daftar lokasi + validasi wajah/GPS | W-ADM-05, W-ADM-07 |
| G64 | Kebijakan cuti: kolom lampiran, minimal pengajuan, berlaku untuk, pratinjau dampak; jadwal: daftar shift + garis waktu 24 jam + aturan lembur | W-ADM-09, W-ADM-10 |
| G65 | Alur persetujuan: eskalasi otomatis (+pemutus eskalasi), jenis `Koreksi absen` | W-ADM-08 |
| (G2) | Saklar "Alur pengajuan ke pusat" per perusahaan — sudah ada di `PLAN-IMPLEMENTASI.md` §3 | W-ADM-08 |

**Keputusan pemilik:** **O-F8e-1** SELESAI: company_admin boleh tambah/ubah/impor/hapus karyawan (G87 di F8a). **O-F8e-2** mockup W-ADM-02/03/06/07 belum dibuat — pakai pola W-SA-06/08 + B-4/B-7 (default) atau tunggu mockup.
