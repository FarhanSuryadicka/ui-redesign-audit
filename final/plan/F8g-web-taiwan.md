# F8g · Web — Taiwan Account / Kantor Pusat (W-TW-01 … W-TW-19)

Ikuti `00-aturan-dan-cara-kerja.md`. Token `01`. Komponen `02` Bagian B (ID `B-n`, dibuat di F7 — **dipakai, jangan ditulis ulang**). Mockup: `final/web-taiwan.html`. Repo `C:\PROJECT\External\System HR\web\`, branch `redesign/ui-v2`.

## Pembaruan 18 Nov — gap yang kini dibangun

Keputusan pemilik 18 Nov: gap yang dibutuhkan **dibangun** di fase backend (FB) sebelum fase ini. Daftar lengkap: `FB-00-triase-gap.md`.

**Prasyarat backend:** FB-1 (G16), FB-3a (G2), FB-4b (G48, G49), FB-5 (G60), FB-6c (G76–G82) selesai.

| G | Layar / fallback lama | Kini dibangun penuh | FB |
|---|---|---|---|
| G76 | Bahasa/zona waktu tetap | zona Asia/Taipei, jam ganda, format angka (W-TW-01/02/17) | FB-6c |
| G77 | Beranda dasar | Tren headcount, biaya IDR+NTD, turnover, risiko, PDF (W-TW-01) | FB-6c |
| G78 | Daftar pusat dasar | Minta info + diskusi, kategori tolak, IDR+NTD, riwayat (W-TW-03/04/05) | FB-6c |
| G79 | Data tidak disamarkan | Penyamaran NIK/alamat/rekening + ringkasan 4 tile (W-TW-06/07) | FB-6c |
| G80 | Rupiah saja | Konversi NTD slip/laporan, label Estimasi (W-TW-12/15) | FB-6c |
| G81 | Tanpa email | Email ringkasan mingguan + banner gagal (W-TW-17) | FB-6c |
| G82 | 403 generik | 403 khas + "Minta HRD mengubah" (W-TW-18) | FB-6c |
| G16, G48, G49, G60, G2 | — | Prasyarat dari FB-1 / 4b / 5 / 3a | — |

**Tetap fallback:** G78 tombol "Terjemahkan" (NANTI).

Teks lama di bawah yang berbunyi "jangan dibangun / pakai fallback" untuk G yang BANGUN dianggap digantikan oleh bagian ini; bila ragu, ikuti bagian ini dan `FB-00-triase-gap.md`.

## 1. Tujuan

Menggambar ulang tampilan role `taiwan_account` (kantor pusat Taiwan): **membaca** hampir semua data PTI (beranda, karyawan, absensi, cuti, lembur, payroll, reimburse, laporan, dokumen yang dibagikan) dan **satu-satunya aksi tulis**: memutus **Pengajuan ke pusat** tahap 4 (terbitkan Payment Requisition + nominal TWD, atau tolak) serta mengekspor laporan. Hanya web.

Aturan (00 §3 butir 9):
- Alur `central_request`: Karyawan → R&D Software Engineering Leader → General Manager → CEO → **Kantor Pusat Taiwan** (tahap 4). **Alur khusus perusahaan tertentu (PTI)**, tampil hanya bila fitur aktif (G2 belum ada; perilaku kode sekarang tetap).
- Persetujuan umum (cuti, lembur, reimburse lokal, koreksi absen) **bukan** milik Taiwan — Taiwan hanya melihat; **tidak** ada tombol setujui/tolak di sana.
- **Banner `Mode baca saja`** tampil di semua halaman Taiwan (sudah dibangun F7 langkah 11). **Tidak ada tombol Buat** di topbar (F7). Read-only **dijaga policy/controller** — tampilan hanya menyembunyikan.
- Admin Perusahaan dan Taiwan Account tidak bisa login di mobile (F6/G8; layar W-TW-19 = di mobile, bukan web).

Fase ini hanya tampilan; tidak mengubah route, controller, policy, validasi.

## 2. Prasyarat

- F7 selesai (11 file `components/ui/*`, banner baca-saja di `layouts/app.blade.php`, shell Taiwan: tag `Baca saja`, tautan audit dihapus). Cek (dari `web\`): `grep -c "Mode baca saja" resources/views/layouts/app.blade.php` ≥ 1.
- **F8a, F8b, F8c, F8d selesai** (halaman yang sama dipakai Taiwan: employees, attendances, leave, overtimes, payrolls, reimbursements, reports, shared files). F8g menambahkan **perilaku baca-saja** dan dua layar khusus (beranda Taiwan, 403 Taiwan) di atas file-file itu. Bila belum, berhenti dan lapor.
- Branch `redesign/ui-v2`, `git status` bersih, gate baseline dicatat.
- Akun uji: `taiwan@aranus.local` (sandi `password`); pembanding `hrd@aranus.local`, akun rd_leader/ceo di `database/seeders/UserSeeder.php`.
- Keputusan terbuka: **G16** TOLAK (bahasa hanya ID & EN; akun Taiwan memakai EN); O-F8g-1, O-F8g-2 (akhir file).

## 3. File wajib dibaca

Mockup `web-taiwan.html` W-TW-01 … 19 (terang+gelap + catatan "Beda role"). `02` B-1…B-13 (B-9 modal tolak, B-5 status).

Kode:
- `routes/web.php` (reimbursements baris 70–110; employees 160–230; attendances 245–285; leave/overtime 290–345; payrolls 346–400; reports 400–452; shared-files 453–478).
- `app/Http/Controllers/{DashboardController, ReimbursementController (index 25, show 128, reject ±183, disburseTier4 ±241, printRequisition 405, pdf), EmployeeController (show 179), PayrollController, ReportController, SharedFileController, SettingController (account 716)}.php`.
- `app/Policies/{ReimbursementPolicy (viewAny, approve, approveTier), PayrollPolicy, AttendancePolicy::decide, LeaveRequestPolicy, OvertimePolicy, SharedFilePolicy, AuditLogPolicy, EmployeePolicy::view}.php`, `app/Services/ApprovalAuthorizationService.php`, `app/Models/User.php` (`isTaiwanAccount`, `isReadOnlyViewer`, `isInternalCompanyUser`).
- Views: `dashboard.blade.php`, `reimbursements/{index,show,print}.blade.php`, `employees/{index,show}.blade.php`, `attendances/{recap,matrix}.blade.php`, `leave_requests/index.blade.php`, `overtimes/index.blade.php`, `payrolls/{index,evaluation,slip}.blade.php`, `reports/*.blade.php`, `shared_files/index.blade.php`, `settings/account.blade.php`, `errors/403.blade.php`.
- Tes: `tests/Feature/{ReimbursementFourTierApprovalTest,RbacAuthorizationTest,AuthorizationPolicyTest,PortalAccessTest,SidebarSubmenuTest,RouteAuthorizationMatrixTest}.php`, `ls tests/Feature | grep -i taiwan`.

## 4. File boleh diubah / dibuat

**MODIFY** (`web\`): `resources/views/dashboard.blade.php` (titik include Taiwan), `resources/views/reimbursements/{index,show}.blade.php` (blok khusus Taiwan di dalam `@if (auth()->user()->isTaiwanAccount())`), `resources/views/errors/403.blade.php` (cabang Taiwan), `resources/views/{employees,attendances,leave_requests,overtimes,payrolls,reports,shared_files}/*.blade.php` **hanya** untuk menyembunyikan tombol tulis bila `auth()->user()->isReadOnlyViewer()` dan memberi label `Baca saja` (sudah banyak dari F8a–F8d; lengkapi yang terlewat), `resources/views/settings/account.blade.php` (varian Taiwan, bila perlu), `resources/css/clean-ui.css`, `lang/en.json`, tes yang ekspektasi teksnya berubah.

**BARU**: `resources/views/dashboard/_taiwan.blade.php` (W-TW-01/02).

**JANGAN diubah**: `routes/*`, semua controller/policy/service/model/migrasi/seeder; nama route `reimbursements.disburse-tier-4`, `reimbursements.reject`, `reimbursements.print-requisition`; nama field `taiwan_requisition_no`, `amount_twd`, `decision_note`; `SetLocaleMiddleware`/`LocaleController` (G16); `app/Http/Middleware/*`; logika "Taiwan hanya penerima" di `SharedFilePolicy`.

## 5. Langkah bernomor

Satu langkah = satu perubahan; setiap langkah ada **cek:**. Gate penuh sebelum tiap commit.

### Grup A — beranda pusat (W-TW-01, 02)

1. `dashboard.blade.php`: tambahkan cabang `@elseif (auth()->user()->isTaiwanAccount()) @include('dashboard._taiwan')` pada percabangan role (F8a/F8e/F8f). **cek:** login `taiwan@aranus.local` → `_taiwan` tampil; role lain tidak berubah; `DashboardMetricsTest` hijau.
2. Buat `dashboard/_taiwan.blade.php` sesuai §6 W-TW-01 hanya dengan kunci `$dashboard` yang ada (`total_employees`, `new_employees_this_month`, `avg_attendance_pct`/`attendance_rate`, `estimated_payroll`/`total_payroll`, `payroll_is_estimate`, `this_month_overtime_hours`, `dept_breakdown`, `sparklines`, `pending_reimbursements`). Antrean pengajuan menunggu Taiwan: hitungan dari `$dashboard['pending_reimbursements']` **hanya bila** nilainya sudah terfilter untuk Taiwan (VERIFIKASI `DashboardController` baris ±100–200: jika menghitung semua tipe, jangan tampilkan angka itu; pakai tautan `Buka daftar` saja). Nilai NTD, tren 6 bulan headcount, sorotan risiko = G77.
3. Bahasa `ID · EN` (W-TW-02): shell hanya menampilkan `ID`/`EN`; mockup masih menampilkan pilihan ketiga — abaikan. Akun Taiwan memakai EN. Teks beranda lewat `__()`; terjemahan EN di `lang/en.json`.

> Commit grup A.

### Grup B — Pengajuan ke pusat (W-TW-03, 04, 05)

4. `reimbursements/index.blade.php` untuk Taiwan: default tab = `?type=central_request` (jika kode belum mengarahkan, tautan sidebar `Pengajuan Taiwan` sudah ke `reimbursements.index`; tambahkan `['type' => 'central_request']` **hanya di tautan sidebar Taiwan** di `components/sidebar.blade.php` cabang `@elseif ($isTaiwan)` — ini perubahan `href`, bukan izin; VERIFIKASI tes `SidebarSubmenuTest` tidak mengunci href itu). Tab: `Menunggu Taiwan` (`pending_taiwan`, `sent_to_central`), `Di tahap PTI` (`pending_lead`, `pending_gm`, `pending_ceo`, baca-saja tanpa aksi), `Disetujui`/`Dibayar`, `Ditolak`. Kolom sekarang `Pemohon | Jenis | Keperluan | Total | Status | Aksi`; tambahkan `Tahap` (ikon+teks). Kolom NTD/kurs/umur SLA = G78/G49 → hanya `amount_twd` bila sudah ada. Tombol `Ekspor Excel` hanya bila `Gate::allows('export-reports')` — Taiwan **ditolak** → **jangan tampilkan** (selisih dengan mockup: lihat pitfall 6).
5. `reimbursements/show.blade.php` untuk Taiwan (W-TW-04): halaman penuh. Layout: judul item + `REQ…` + pemohon + tombol `Cetak A4` (`reimbursements.print-requisition`) → kiri rincian item/lampiran/alasan/jejak tahap PTI (stepper 4 tahap, label **`Tahap N`** dari F8c) → kanan **panel keputusan pusat** hanya bila `$canApprove` dan status `pending_taiwan`/`sent_to_central` (tahap 4): form `Setujui` = `POST reimbursements.disburse-tier-4` dengan `taiwan_requisition_no` (wajib, ≤100) + `amount_twd` (wajib, integer ≥1) + `decision_note` (opsional ≤500); tombol `Tolak` membuka modal (langkah 6). `Minta info` dan diskusi tertanda = G78 → **tidak ditampilkan**. Setelah disetujui: kartu `Disetujui · voucher {taiwan_requisition_no}` + status `Dibayar` (data yang ada). Bila bukan lagi tahap 4: info baca-saja `Pengajuan ini tidak lagi menunggu keputusan pusat`.
6. Modal tolak (W-TW-05, B-9): judul `Tolak pengajuan`, ringkasan (judul, REQ, nominal), field `Alasan penolakan` (`decision_note`, **wajib**; server: required min 3 max 500) — tombol konfirmasi `btn danger` nonaktif sampai alasan terisi (klien: boleh menuntut ≥20 karakter sesuai mockup, tetapi **server hanya min 3**; jika memakai 20 tulis hint `Minimal 20 karakter` sebagai aturan klien). Kategori alasan = G78. Submit `POST reimbursements.reject`. **cek:** `php artisan test --compact --filter=ReimbursementFourTierApprovalTest`.

> Commit grup B.

### Grup C — layar baca-saja (W-TW-06 … 17)

7. Untuk setiap layar di §6 (W-TW-06 … 16): **hapus/nonaktifkan** semua kontrol tulis bila `auth()->user()->isReadOnlyViewer()`: tombol `Tambah/Impor/Ubah/Hapus`, kotak centang & bilah aksi massal, `Setujui/Tolak`, `Tinjau`, `Koreksi`, `Kunci`, `Unggah/Bagikan`. Gunakan pola:
   ```blade
   @unless (auth()->user()->isReadOnlyViewer())
       … kontrol tulis …
   @endunless
   ```
   Tabel Taiwan **tanpa kolom aksi** dan tanpa `.cbx`. Tag kecil `Baca saja` (`x-ui.status tone="info" icon="eye"`) di header halaman. **cek:** login Taiwan → setiap layar tidak memiliki `<form method="POST">` selain keluar/bahasa/akun/keputusan tahap 4 (`grep -c 'method="POST"'` pada HTML hasil `curl` dengan sesi, atau inspeksi manual).
8. Kolom/penyamaran data Taiwan: **jangan menyembunyikan di Blade data yang controller kirim lengkap** tanpa keputusan pemilik (NIK, alamat, rekening). Tampilkan apa adanya dan catat G79/O-F8g-2.
9. `payrolls/*` untuk Taiwan: `payrolls.index`, `history`, `components`, `department-summary`, `evaluation`, `show`, `slip`, `pdf` dapat dibuka (baca). Tombol `Tarik ulang/Tandai/Finalisasi/Tandai dibayar/Buat periode` **tidak ditampilkan** (policy `manage` menolak). Slip: `Cetak`/`Unduh PDF` tetap; `Kirim ulang` tidak ada. Nilai NTD pada slip/laporan = G80.
10. `reports/*` untuk Taiwan: indeks tanpa kartu Audit; **tombol ekspor tidak ditampilkan** (Gate `export-reports` menolak Taiwan). Selisih dengan mockup (Taiwan "ekspor boleh") → O-F8g-1.
11. `shared_files/index.blade.php` untuk Taiwan: hanya berkas penerima dirinya (policy); satu aksi per baris `Unduh`; kosong → `HRD belum membagikan dokumen ke Anda`.

> Commit grup C.

### Grup D — akun & halaman galat (W-TW-17, 18, 19)

12. `settings/account.blade.php` (W-TW-17): sama dengan F7 W-UM-07 (profil, kata sandi, 2FA, aktivitas). Pilihan bahasa `ID / EN`, zona waktu Asia/Taipei, email ringkasan mingguan = G76/G81 → **tidak ditampilkan**. Peringatan saat mematikan 2FA untuk akun pusat: tambahkan teks bantu di kartu 2FA `Akun pusat membaca data gaji; menonaktifkan 2FA mengurangi keamanan.` hanya untuk `isReadOnlyViewer()`.
13. `errors/403.blade.php` cabang Taiwan (W-TW-18): bila `auth()->user()?->isReadOnlyViewer()` tampilkan versi ramah: ikon `eye`, judul `Halaman ini untuk mengubah data, akun pusat hanya membaca`, pesan `Perubahan data dilakukan oleh HRD perusahaan agar tercatat di satu tempat. Anda tetap bisa melihat semua informasinya.`, tombol `← Kembali` (`url()->previous()`), `Ke Beranda`. **Tanpa nama karyawan/objek** (tidak tersedia di view galat) dan **tanpa** tombol `Minta HRD mengubah` (butuh email HRD — G82). Teks Inggris di bawah (`Read-only account`) lewat `__()`. **Teks kunci tes tetap**: `Akses ditolak`, `Kembali ke Beranda` dipertahankan di cabang non-Taiwan.
14. W-TW-19 (login mobile ditolak): **di aplikasi mobile**, bukan web. Dikerjakan di F6 (A-12/G8). Tidak ada perubahan web.

### Grup E — bahasa & tes

15. Teks baru → `__()` + `lang/en.json`; `php scripts/check-translations.php lang/en.json app resources/views`.
16. Perbarui tes yang ekspektasi teksnya berubah (hanya teks; jangan melemahkan assertion read-only). Gate penuh.

## 6. Spesifikasi per layar

Matriks izin Taiwan (diverifikasi: `routes/web.php`, policy, seeder; Taiwan punya izin `view_dashboard`, `view_attendance`, `view_reports`, `view_shared_files`, `manage_reimbursements`, `approve_reimbursements`):

| Area | Akses Taiwan | Catatan |
|---|---|---|
| `/dashboard` | ya | tampilan khusus `_taiwan` |
| `/reimbursements` | ya (`ReimbursementPolicy::viewAny` → `isTaiwanAccount`) | keputusan hanya tahap 4 (`approveTier(…, 4)`) |
| `/employees`, `/employees/{id}` | ya (baca; `EmployeePolicy::view` true) | `create/edit/import/destroy` → **403** |
| `/attendances*` (`view_attendance`) | ya | `attendances.review` & `evaluation.adjust/finalize` → 403 (`AttendancePolicy::decide`); mockup: Taiwan tidak melihat menu Evaluasi — tautan evaluasi disembunyikan di sidebar (F7 tidak menyentuh; **sembunyikan bila ada di submenu Taiwan**: submenu Taiwan hanya Reimburse/Laporan/Karyawan/Dokumen) |
| `/leave-requests*`, `/overtimes*` | ya (`canViewLeaveRequests`/`canViewOvertimes`) | `approve/reject/create/quota` → 403 |
| `/payrolls*` | ya (`PayrollPolicy::viewAny` baca-saja) | `manage` → 403 |
| `/reports*` | ya (`view-reports`) | ekspor → 403 (`export-reports`); audit → 403 |
| `/audit-logs*` | **403** | menu dihapus (F7) |
| `/shared-files*` | ya, hanya yang penerimanya dia | create/update/delete → 403 |
| `/announcements*`, `/users*`, `/roles*`, `/companies*`, `/settings/company|office|…` | **403** | |
| `/settings/account*`, `/notifications`, `/help` | ya | |

> Semua halaman Taiwan memakai banner `Mode baca saja` (shell). Bahasa: `ID`/`EN`. Zona waktu tampil: zona perusahaan (Asia/Taipei = G76).

---

### W-TW-01 · Beranda pusat

- **Route:** `dashboard` · `GET /dashboard` · `DashboardController@index` (`view_dashboard`). **View BARU:** `dashboard/_taiwan.blade.php` (di-`@include` dari `dashboard.blade.php` untuk `isTaiwanAccount()`).
- **Layout:** `x-ui.page-header` (`Selamat pagi, {nama}`; subjudul `{tanggal} · data {perusahaan} per {tanggal data}` — nama perusahaan dari `$dashboard['office_label']`, bukan hard-code; aksi `Buka pengajuan` → `reimbursements.index?type=central_request`) → `.kpis` 4 tile (`Karyawan aktif`, `Kehadiran rata-rata`, `Biaya gaji` (label `estimasi` bila `payroll_is_estimate`), `Lembur bulan ini`) → kartu `Karyawan per departemen` (`dept_breakdown`) → kartu `Tren` (`sparklines` bila ada) → kartu `Pengajuan ke pusat` (tautan) → tidak ada kartu cuti/lembur/inbox.
- **State:** payroll belum final → label `estimasi`; data gagal → flash; tanpa izin — tidak berlaku.
- **USULAN (jangan dibangun):** `Unduh ringkasan PDF`, tren headcount 6 bulan + masuk/keluar, nilai NTD, sorotan risiko, "08.52 Taipei (07.52 WIB)" (G77/G76).

### W-TW-02 · Beranda pusat · English

- **Route:** sama; `locale.switch` `GET /locale/en` (sudah ada). **View:** sama + `lang/en.json`.
- Semua teks via `__()` agar EN muncul; format angka mengikuti `app()->getLocale()` bila helper format sudah ada (jangan menulis format baru).

### W-TW-03 · Pengajuan ke pusat · daftar

- **Route:** `reimbursements.index` · `GET /reimbursements?type=central_request` · `ReimbursementController@index` (`type`, `status`, `search`, `department_id`). **View:** `reimbursements/index.blade.php`.
- **Layout:** header (`Pengajuan ke pusat`; subjudul `Permintaan barang/dana dari PTI`; tag `Alur khusus · aktif untuk perusahaan tertentu (PTI)`) → tile (`summary`: menunggu Taiwan = `sent_central_count`, nominal) → tab (langkah 4) → tabel (kolom langkah 4; baris klik → `reimbursements.show`).
- **State:** kosong tab → `x-ui.empty` `Tidak ada pengajuan menunggu`; "Di tahap PTI" baris tanpa aksi; Taiwan tanpa tombol Buat.
- **USULAN:** kolom IDR+NTD dan kurs acuan, umur sejak CEO setuju + warna >7 hari, `Ekspor Excel` untuk Taiwan, jenis Barang/Dana (G49/G78).

### W-TW-04 · Pengajuan ke pusat · detail

- **Route:** `reimbursements.show` · `GET /reimbursements/{reimbursement}`; keputusan `reimbursements.disburse-tier-4` (`POST …/disburse-tier-4`); cetak `reimbursements.print-requisition`. **View:** `reimbursements/show.blade.php`.
- **Validasi (diverifikasi):** `taiwan_requisition_no` required string max 100 (`Nomor formulir voucher Payment Requisition Taiwan wajib diisi.`); `amount_twd` required integer min 1 (`Nominal konversi TWD wajib diisi.`, `Nominal TWD minimal 1 TWD.`); `decision_note` nullable ≤500. Hanya `isTaiwanAccount()` pada tahap 4 (`approveTier`).
- **Layout:** lihat langkah 5.
- **State:** setelah disetujui → `Dibayar`; gagal → flash `error` (pesan `ApprovalDecisionException`); bukan tahap 4 → panel info baca-saja; lampiran gagal → baris `Coba lagi` = G78.
- **USULAN:** `Minta info` + diskusi, "Terjemahkan" catatan, `Catatan tahap PTI` terpisah (G78).

### W-TW-05 · Tolak pengajuan · modal

- **Route:** `reimbursements.reject` · `POST /reimbursements/{reimbursement}/reject` (`decision_note` required min 3 max 500). **View:** modal B-9 di `reimbursements/show.blade.php`.
- **Layout:** judul `Tolak pengajuan`, ringkasan, field alasan, tombol `Batal` (fokus awal) dan `Tolak pengajuan` (`danger`, nonaktif sampai alasan terisi).
- **State:** gagal kirim → modal tetap terbuka, isi tidak hilang (form POST biasa: `old('decision_note')`); sukses → flash.
- **USULAN:** kategori alasan, "Barang tersedia di pusat" (G78).

### W-TW-06 · Karyawan · baca saja

- **Route:** `employees.index` · `GET /employees` · `EmployeeController@index`. **View:** `employees/index.blade.php`.
- **Layout:** header (`Karyawan`; subjudul `{n} aktif`; tag `Baca saja`) → chip kuick-filter + toolbar → tabel **tanpa kotak centang, tanpa menu baris, tanpa tombol tambah/impor**; `Ekspor` hanya bila diizinkan (`bulk export` adalah POST `employees.bulk` yang di-`Gate::authorize('manage')` → Taiwan 403 → **jangan tampilkan**).
- **State:** kosong → `Tidak ada karyawan cocok` + `Hapus filter`.

### W-TW-07 · Detail karyawan · ringkas

- **Route:** `employees.show` · `GET /employees/{employee}`. **View:** `employees/show.blade.php`.
- **Layout:** header (nama, kode·posisi·departemen, tag `Baca saja`) → tab yang diizinkan: `Ringkasan`, `Pekerjaan`, `Kehadiran`, `Cuti & Lembur`, `Riwayat` (tab `Gaji` sudah disembunyikan untuk Taiwan oleh kode) → **tanpa** tombol `Edit/Reset perangkat/…`.
- **State:** karyawan resign → banner abu `Nonaktif sejak {tanggal}`.
- **USULAN:** NIK/alamat/rekening tersamar untuk akun pusat (G79); tautan "Lihat slip".

### W-TW-08 · Absensi · rekap & matriks

- **Route:** `attendances.recap` `GET /attendances/recap`, `attendances.matrix` `GET /attendances/matrix` (`view_attendance`). **View:** `attendances/recap.blade.php`, `matrix.blade.php`.
- **Layout:** sama F8b W-WKT-04/05 **tanpa** tombol koreksi/kunci/tinjau; sel matriks tidak bisa diklik untuk koreksi. Menu `Evaluasi keterlambatan` tidak tampil di navigasi Taiwan.
- **State:** bulan tanpa data → `Belum ada absensi untuk {bulan}`.

### W-TW-09 · Cuti & izin · baca saja

- **Route:** `leave-requests.index` · `GET /leave-requests`; detail `leave-requests.show`. **View:** `leave_requests/index.blade.php`, `show.blade.php`.
- **Layout:** F8b W-WKT-10/11 **tanpa** kotak centang, aksi Setujui/Tolak, tombol `Ajukan atas nama`, `Kuota` tulis. Kolom `Diputuskan oleh` hanya bila data ada. Satu keputusan GM/Management: teks status `Disetujui`/`Menunggu GM / Management`.
- **USULAN:** drawer baca-saja (halaman penuh dipakai).

### W-TW-10 · Lembur · baca saja

- **Route:** `overtimes.index` · `GET /overtimes`; `overtimes.show`. **View:** `overtimes/index.blade.php`, `show.blade.php`.
- **Layout:** F8b W-WKT-15 tanpa aksi; panel kapasitas 40 jam tetap; biaya per baris bila data ada.
- **State:** kosong → `Belum ada lembur bulan ini`.

### W-TW-11 · Payroll · periode, departemen, evaluasi

- **Route:** `payrolls.index`, `payrolls.department-summary`, `payrolls.evaluation`. **View:** `payrolls/index.blade.php`, `department_summary.blade.php`, `evaluation.blade.php`.
- **Layout:** F8c tanpa tombol tulis; tombol `Tandai` (jika ada di view) **tidak ditampilkan** (mockup menampilkannya nonaktif dengan ikon kunci — **O-F8g-2**: default tidak ditampilkan).
- **State:** periode tanpa data → `Periode {bulan} belum dibuka`.

### W-TW-12 · Slip gaji contoh · baca saja

- **Route:** `payrolls.slip` `GET /payrolls/{payroll}/slip`; `payrolls.pdf`. **View:** `payrolls/slip.blade.php`.
- **Layout:** F8c W-KEU-11; aksi `Cetak`/`Unduh PDF` saja. Konversi NTD, watermark `Draf · belum final` = G80/G46.

### W-TW-13 · Reimburse · baca saja

- **Route:** `reimbursements.index` · `GET /reimbursements?type=reimburse`. **View:** `reimbursements/index.blade.php`.
- **Layout:** F8c W-KEU-12 tanpa kotak centang/aksi; tab jenis `Reimburse`; badge sidebar menghitung hanya `central_request` (kode). Klik baris → `reimbursements.show` (baca-saja; tanpa kartu keputusan karena Taiwan tidak berwenang atas reimburse lokal).

### W-TW-14 · Laporan · indeks & turnover

- **Route:** `reports.index` `GET /reports`, `reports.turnover` `GET /reports/turnover`. **View:** `reports/index.blade.php`, `turnover.blade.php`.
- **Layout:** F8d W-PRS-07/09; kartu Audit tidak ada; ekspor tidak ditampilkan (Gate). Data per yang dikirim controller (G60).

### W-TW-15 · Laporan payroll

- **Route:** `reports.payrolls` `GET /reports/payrolls`. **View:** `reports/payrolls.blade.php`.
- **Layout:** F8d W-PRS-10 tanpa ekspor. Kolom NTD, kurs bulanan, label `Estimasi` = G80.

### W-TW-16 · Dokumen · baca saja

- **Route:** `shared-files.index` · `GET /shared-files`; `shared-files.show`; `shared-files.download`. **View:** `shared_files/index.blade.php`, `show.blade.php`.
- **Layout:** header (`Dokumen dibagikan ke Anda`; subjudul `{n} berkas`) → pencarian → tabel (Nama, Kategori, Ukuran, Diunggah) + aksi `Unduh`. Tidak ada `Unggah/Bagikan/Hapus`.
- **State:** kosong → `HRD belum membagikan dokumen ke Anda`.

### W-TW-17 · Akun & bahasa

- **Route:** `settings.account` `GET /settings/account`; `settings.profile`, `settings.password`, `settings.account.two-factor*`. **View:** `settings/account.blade.php`.
- **Layout:** F7 W-UM-07 (+ teks bantu 2FA langkah 12). Bahasa/zona waktu/ringkasan mingguan = G76/G81 (tidak ditampilkan).

### W-TW-18 · Akses ditolak · 403 khas Taiwan

- **Route:** semua rute tulis (mis. `GET /employees/{id}/edit` → `EnsureUserCanManageEmployees` → `abort(403, …)`). **View:** `errors/403.blade.php` (cabang Taiwan, langkah 13).
- **Layout:** lihat langkah 13. **State:** hanya untuk `isReadOnlyViewer()`; role lain = 403 standar F7.
- **USULAN:** judul menyesuaikan objek (`Ubah absen`, `Setujui cuti`), tombol `Minta HRD mengubah` (email), nama karyawan (G82).

### W-TW-19 · Tidak tersedia di mobile

- Layar **aplikasi mobile**; bukan web. Lihat F6 (A-12) dan G8. Web: tidak ada tindakan.

## 7. Potongan kode

**Kode 1 — kontrol tulis hanya untuk yang berhak (pola umum):**
```blade
@unless (auth()->user()->isReadOnlyViewer())
    <x-ui.button href="{{ route('employees.create') }}" icon="uplus">{{ __('Tambah karyawan') }}</x-ui.button>
@endunless
@if (auth()->user()->isReadOnlyViewer())
    <x-ui.status tone="info" icon="eye">{{ __('Baca saja') }}</x-ui.status>
@endif
```

**Kode 2 — panel keputusan tahap 4 (Taiwan):**
```blade
@if (auth()->user()->isTaiwanAccount() && $canApprove && in_array($reimbursement->status, ['pending_taiwan', 'sent_to_central'], true))
<x-ui.card :title="__('Keputusan Kantor Pusat Taiwan')" class="decision">
    <form method="POST" action="{{ route('reimbursements.disburse-tier-4', $reimbursement) }}" data-confirm="{{ __('Terbitkan Payment Requisition dan tandai dibayar?') }}">
        @csrf
        <x-ui.field name="taiwan_requisition_no" :label="__('Nomor voucher Payment Requisition')" :required="true" />
        <x-ui.field name="amount_twd" type="number" :label="__('Nominal disetujui (TWD)')" :required="true" />
        <x-ui.field name="decision_note" :label="__('Catatan untuk pengaju')" :hint="__('Opsional, terlihat oleh pengaju.')" />
        <x-ui.button type="submit" variant="ok" icon="check">{{ __('Setujui') }}</x-ui.button>
    </form>
    <x-ui.button variant="danger" icon="x" data-drawer-open="rejectModal">{{ __('Tolak') }}</x-ui.button>
</x-ui.card>
@endif
```
(VERIFIKASI: `$canApprove` dikirim controller (`show`, baris ±145) — pakai; teks konfirmasi `data-confirm` mengikuti pola SweetAlert yang ada.)

**Kode 3 — modal tolak (B-9):**
```blade
<x-ui.modal id="rejectModal" :title="__('Tolak pengajuan')">
    <form method="POST" action="{{ route('reimbursements.reject', $reimbursement) }}" id="rejectForm">
        @csrf
        <x-ui.field name="decision_note" :label="__('Alasan penolakan')" :required="true" :hint="__('Alasan dikirim ke pengaju dan semua tahap PTI.')" />
    </form>
    <x-slot:footer>
        <button type="button" class="btn ghost" data-drawer-close autofocus>{{ __('Batal') }}</button>
        <button type="submit" form="rejectForm" class="btn danger">{{ __('Tolak pengajuan') }}</button>
    </x-slot:footer>
</x-ui.modal>
```

**Kode 4 — cabang 403 Taiwan (`errors/403.blade.php`, di dalam `.ln-404`):**
```blade
@if (auth()->check() && auth()->user()->isReadOnlyViewer())
    <div class="em"><svg class="ic lg"><use href="#i-eye"/></svg></div>
    <h1>{{ __('Halaman ini untuk mengubah data, akun pusat hanya membaca') }}</h1>
    <p>{{ __('Perubahan data dilakukan oleh HRD perusahaan agar tercatat di satu tempat. Anda tetap bisa melihat semua informasinya.') }}</p>
    <div class="actions">
        <a class="btn ghost" href="{{ url()->previous() !== url()->current() ? url()->previous() : route('dashboard') }}"><svg class="ic sm"><use href="#i-left"/></svg>{{ __('Kembali') }}</a>
        <a class="btn" href="{{ route('dashboard') }}">{{ __('Kembali ke Beranda') }}</a>
    </div>
@else
    {{-- isi 403 standar (F7) --}}
@endif
```

## 8. Cek lulus

Gate (dari `web\`): [ ] `vendor/bin/pint --test` [ ] `vendor/bin/phpstan analyse --memory-limit=2G --no-progress` [ ] `php artisan test --compact` [ ] `php scripts/check-translations.php lang/en.json app resources/views`.

Grep:
- [ ] `grep -rniE "tier [123]|tier 1|tier 2|tier 3|tier 4" resources/views/reimbursements resources/views/dashboard resources/views/errors` → kosong (hanya komentar Blade).
- [ ] `grep -rniE "finance|persetujuan atasan|> ?Rp 5" resources/views/reimbursements resources/views/dashboard/_taiwan.blade.php` → kosong.
- [ ] `grep -rnE "#[0-9A-Fa-f]{6}\b|E0182D|8B0D1A" resources/views/dashboard/_taiwan.blade.php resources/views/errors/403.blade.php resources/views/reimbursements/index.blade.php resources/views/reimbursements/show.blade.php` → kosong.
- [ ] `grep -rniE "perseverance|pti\.co\.id" resources/views/dashboard/_taiwan.blade.php resources/views/errors/403.blade.php` → kosong.
- [ ] `grep -rn "isReadOnlyViewer" resources/views` → ada di layar tulis yang disebut §6.
- [ ] `grep -rnE "[一-鿿]" resources/views lang/en.json` → kosong (tidak ada teks non-Latin di fase ini).
- [ ] `git diff --stat -- routes app database` → kosong.

Verifikasi perilaku (login `taiwan@aranus.local`):
- [ ] Banner `Mode baca saja` di setiap halaman; tidak ada tombol `Buat`.
- [ ] `/employees/create` → 403 versi ramah (W-TW-18); `/announcements`, `/audit-logs`, `/users` → 403.
- [ ] Pengajuan ke pusat tahap 4: `Setujui` mengisi voucher + TWD; `Tolak` wajib alasan; tahap lain → panel baca-saja.
- [ ] `/payrolls`: tidak ada tombol tulis; `/reports`: tidak ada ekspor.

Screenshot terang + gelap (1280 px, akun Taiwan):
- [ ] W-TW-01 · [ ] W-TW-02 (EN) · [ ] W-TW-03 · [ ] W-TW-04 (tahap 4; tahap lain baca-saja; setelah disetujui) · [ ] W-TW-05 (modal) · [ ] W-TW-06 · [ ] W-TW-07 · [ ] W-TW-08 · [ ] W-TW-09 · [ ] W-TW-10 · [ ] W-TW-11 · [ ] W-TW-12 · [ ] W-TW-13 · [ ] W-TW-14 · [ ] W-TW-15 · [ ] W-TW-16 · [ ] W-TW-17 · [ ] W-TW-18.
- [ ] Status ikon + teks; galat/tolak `--dg`.

## 9. Commit

Di `web\` branch `redesign/ui-v2`, tanpa `Co-Authored-By`, tanpa push:
1. `feat(taiwan): headquarters dashboard on new components` (grup A)
2. `feat(taiwan): central request detail with stage-4 decision panel and reject modal` (grup B)
3. `feat(taiwan): read-only treatment across shared screens` (grup C)
4. `feat(taiwan): friendly read-only forbidden page and account notes` (grup D)
5. `test(ui): update expectations for taiwan read-only screens` (grup E)

## 10. Pitfalls (konkret dari kode)

1. **Read-only dijaga policy**: `AttendancePolicy::decide`, `LeaveRequestPolicy::manageQuota`, `OvertimePolicy::create`, `PayrollPolicy::manage`, `SharedFilePolicy::create/update/delete`, `EmployeeFacePolicy::manage`, `AuditLogPolicy::viewAny`, `export-reports`. Menyembunyikan tombol tidak mengganti policy; jangan melonggarkan satu pun. Tes `RbacAuthorizationTest`/`AuthorizationPolicyTest` memeriksa 403 Taiwan.
2. **Taiwan memutus tahap 4 via `disburse-tier-4`** (nama route memuat "tier" — jangan diubah; hanya teks tampilan "Tahap 4"). `Setujui` = terbitkan Payment Requisition + nominal TWD + status dibayar (PAID), **bukan** sekadar "setuju".
3. **Dua Gate berbeda**: `approve` (umum; `reimbursementApprovalDenialReason`) dan `approveTier($r, 4)`. `$canApprove` yang dikirim `show` memakai `can('approve', $reimbursement)` — untuk Taiwan benar hanya pada tahap 4 (`pending_taiwan`/`sent_to_central`) dan `tier === 4`.
4. **`isTaiwanAccount()` = role `taiwan_account` DAN `isInternalCompanyUser()`** (tenant PTI). Taiwan di tenant lain tidak memenuhi `isTaiwanAccount()` tetapi tetap `isReadOnlyViewer()`. Gunakan `isReadOnlyViewer()` untuk menyembunyikan kontrol tulis, `isTaiwanAccount()` untuk panel keputusan pusat.
5. **Badge sidebar Taiwan** menghitung hanya `central_request` dengan status `pending_taiwan`/`sent_to_central`; jangan mengubah query di `@php` sidebar.
6. **Ekspor untuk Taiwan**: mockup (W-TW-14/15) menyebut ekspor Excel/PDF diizinkan, tetapi `Gate::define('export-reports')` **menolak Taiwan** ("Taiwan Account bersifat read-only dan tidak diizinkan mengekspor laporan") dan seluruh grup rute ekspor memakai `role:super_admin,company_admin,manager_hrd`. Jangan menampilkan tombol ekspor; ini keputusan pemilik (O-F8g-1) — mengubahnya butuh perubahan backend di luar redesign.
7. **Audit trail**: `AuditLogPolicy` menolak Taiwan; mockup W-TW-14 menyebut "audit hanya baca tanpa IP" tetapi W-PRS-11 menyatakan Taiwan tanpa menu audit. Ikuti kode (403, menu dihapus).
8. **Foto absen**: mockup "hanya untuk HRD" — kode tidak membatasi di Blade; jangan menyembunyikan di view tanpa keputusan pemilik; catat.
9. **Zona waktu/bahasa**: `SetLocaleMiddleware` hanya `id|en`, tidak ada zona waktu per akun. Jangan menulis jam "Taipei" statis; hanya tampilkan jam yang dikirim controller.
10. **Teks non-Latin di mockup** tidak boleh masuk Blade/`lang/en.json` (bahasa hanya ID & EN, G16 TOLAK). `print.blade.php` sudah memuat judul bilingual — jangan diubah.
11. **403 ramah** memakai `url()->previous()`; untuk pengguna tamu/akses langsung gunakan fallback `route('dashboard')` (sudah di kode 4).
12. **`ReimbursementFourTierApprovalTest`** memeriksa urutan tahap dan siapa boleh memutus; label "Tahap N" sudah ditangani F8c (tes diperbarui di sana). Bila F8c belum dikerjakan, **berhenti**.
13. **Checker terjemahan**: semua teks baru lewat `__()` + `lang/en.json`; teks dengan `:n` placeholder.
14. **Dashboard shared**: `DashboardController` menghitung metrik perusahaan untuk semua role; `pending_*` untuk Taiwan mungkin mencakup antrean umum (cuti/lembur) yang bukan miliknya — jangan menampilkannya di `_taiwan`.
15. **Data seed Taiwan** tidak berbeda tenant; uji dengan data `ReimbursementSeeder` agar tahap 4 muncul (status `pending_taiwan`).

## Daftar G baru (F8g) — G76–G82

| ID | Kebutuhan | Dipakai di |
|---|---|---|
| G76 | Simpan zona waktu (Asia/Taipei) per akun, jam ganda Taipei/WIB, format angka per locale (ID/EN) | W-TW-01/02/17 |
| G77 | Payload beranda pusat: tren headcount + masuk/keluar, biaya payroll IDR+NTD dengan pembanding, turnover, sorotan risiko, unduh ringkasan PDF | W-TW-01 |
| G78 | Pengajuan ke pusat: `Minta info` + diskusi tertanda, kategori alasan penolakan, kolom IDR+NTD + kurs acuan + umur SLA, tab riwayat, jenis Barang/Dana, "Terjemahkan", pengingat lampiran gagal | W-TW-03/04/05 |
| G79 | Penyamaran NIK/alamat/rekening untuk akun pusat di level controller; ringkasan 4 tile (kehadiran, cuti, lembur, biaya) | W-TW-06/07 |
| G80 | Konversi NTD pada slip & laporan payroll (kurs bulanan), label Estimasi/Draf, ekspor ID/EN | W-TW-12/15 |
| G81 | Email ringkasan mingguan untuk akun pusat; notifikasi via email (bukan push); banner gagal email | W-TW-17 |
| G82 | 403 khas Taiwan dengan nama objek/halaman + tombol "Minta HRD mengubah" (email HRD) | W-TW-18 |
| (G8) | Login mobile ditolak untuk Taiwan (`web_only_role`) — sudah di F6 | W-TW-19 |

**Keputusan pemilik:** **O-F8g-1** apakah Taiwan boleh mengekspor laporan (mockup ya; kode tidak; default: tidak, tombol disembunyikan). **O-F8g-2** tombol tulis tampil nonaktif dengan ikon kunci (mockup) atau disembunyikan (default: disembunyikan).
