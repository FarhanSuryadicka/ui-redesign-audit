# F8d · Web — Perusahaan (W-PRS-01 … W-PRS-16)

Ikuti `00-aturan-dan-cara-kerja.md`. Token `01`. Komponen `02` Bagian B (ID `B-n`, dibuat di F7 — **dipakai, jangan ditulis ulang**). Mockup: `final/web-management-perusahaan.html`. Repo `C:\PROJECT\External\System HR\web\`, branch `redesign/ui-v2`.

## Pembaruan 18 Nov — gap yang kini dibangun

Keputusan pemilik 18 Nov: gap yang dibutuhkan **dibangun** di fase backend (FB) sebelum fase ini. Daftar lengkap: `FB-00-triase-gap.md`.

**Prasyarat backend:** FB-5 (G12, G51–G56, G60) selesai.

| G | Layar / fallback lama | Kini dibangun penuh | FB |
|---|---|---|---|
| G51, G52 | Pengumuman dasar | Draf/terjadwal, multi-dept/shift, statistik baca, pengingat (W-PRS-01/02/03) | FB-5 |
| G53, G12 | Dokumen datar | Folder, kuota, akses, versi, wajib diakui + log (W-PRS-04/05/06) | FB-5 |
| G54 | Laporan dasar | Ekspor terakhir, jadwal otomatis, PDF, gabungan (W-PRS-07/08/10) | FB-5 |
| G55 | Audit dasar | "Mencurigakan", baris sistem, ekspor diantrekan (W-PRS-11) | FB-5 |
| G56 | Notifikasi dasar | Status "sudah diputuskan oleh…", pengelompokan waktu (W-PRS-13) | FB-5 |
| G60 | Turnover utuh | Penyamaran untuk Taiwan (W-PRS-09) | FB-5 |

**Tetap fallback:** G57 (bantuan: halaman statis + kontak dari config), G58 (palette memakai `/search`), G59 (kartu pengaturan biasa) = NANTI; G56 tombol "Setujui" langsung = TOLAK.

Teks lama di bawah yang berbunyi "jangan dibangun / pakai fallback" untuk G yang BANGUN dianggap digantikan oleh bagian ini; bila ragu, ikuti bagian ini dan `FB-00-triase-gap.md`.

## 1. Tujuan

Menggambar ulang modul **Perusahaan** untuk Management (Manager HRD/GM) dan Admin Perusahaan (layar sama), serta tampilan baca-saja Taiwan untuk laporan dan dokumen: pengumuman, dokumen bersama, laporan (indeks + 6 laporan), audit log, notifikasi, pencarian global (command palette), bantuan.

Aturan: tidak ada fitur baru; layar yang butuh data/endpoint yang belum ada **tidak dibangun** (daftar G51–G60 di akhir). Pra-login tidak tersentuh (F7). Tidak ada teks "Tier 1/2/3" di laporan non-pusat; laporan reimburse menyebut status sesuai F8c.

## 2. Prasyarat

- F7 selesai (11 file `components/ui/*`, `product-mark`). Cek: `ls resources/views/components/ui` (dari `web\`).
- F8c disarankan lebih dulu (label status reimburse konsisten di `reports/reimbursements`), tidak wajib.
- Branch `redesign/ui-v2`, `git status` bersih, gate baseline dicatat.
- Data uji: `php artisan migrate --seed`; akun `hrd@aranus.local`, `taiwan@aranus.local`; role lain di `database/seeders/UserSeeder.php`.
- Keputusan terbuka: O-F8d-1, O-F8d-2 (akhir file).

## 3. File wajib dibaca

Mockup `web-management-perusahaan.html` W-PRS-01 … 16 (terang+gelap + catatan). `02` B-1…B-13, terutama B-4 (tabel), B-8 (drawer), B-9 (modal).

Kode:
- `routes/web.php` baris 355–470 (reports, audit-logs, shared-files), 540–624 (announcements, notifications).
- `app/Http/Controllers/{AnnouncementController (index 15, create 82, store 93, edit 141, update 153, destroy 209, togglePin 239, markRead 75), SharedFileController (index 99, create 131, store 139, show 278, edit 293, update, share, revoke, destroy, download 476), ReportController (index 36–50, attendances 81, leaves 118, overtimes 158, payrolls 199, reimbursements 232, turnover 259, auditLogs 308), ReportExportController, AuditLogController (index ±40–121, show 147), NotificationController (index 35, archive 43, markRead, markAllRead, updatePreferences, toggleArchive), SearchController (index, `menusForUser`)}.php`.
- `app/Policies/{AnnouncementPolicy,SharedFilePolicy,AuditLogPolicy}.php`, `app/Providers/AppServiceProvider.php` (Gate `view-reports`, `export-reports`, baris 52–66), `app/Models/{Announcement,AnnouncementRead,SharedFile,SharedFileRecipient}.php`.
- Views: `announcements/{index,create,edit}.blade.php`, `shared_files/{index,create,edit,show}.blade.php`, `reports/{index,attendances,leaves,overtimes,payrolls,reimbursements,turnover,audit_logs,_department_breakdown}.blade.php`, `audit-logs/{index,show}.blade.php`, `notifications/{index,archive,_head,_list}.blade.php`, `help/index.blade.php`, `components/command-palette.blade.php`.
- Tes: `tests/Feature/{AnnouncementReadReceiptTest,AuditLogDetailReadableTest,NotificationFeatureTest,HelpPageTest,ReimbursementReportTest,I18nLocalizationTest,LocalizationTest,RouteAuthorizationMatrixTest}.php` (+ `ls tests/Feature | grep -iE "report|announce|shared|audit|search"`).

## 4. File boleh diubah / dibuat

**MODIFY** (`web\`): `resources/views/announcements/{index,create,edit}.blade.php`, `resources/views/shared_files/{index,create,edit,show}.blade.php`, `resources/views/reports/{index,attendances,leaves,overtimes,payrolls,reimbursements,turnover,audit_logs}.blade.php`, `resources/views/audit-logs/{index,show}.blade.php`, `resources/views/notifications/{index,archive,_head,_list}.blade.php`, `resources/views/help/index.blade.php`, `resources/views/components/command-palette.blade.php` (**hanya** markup/kelas hasil; `@php` dan `data-search-url`, `data-label-*`, id `cmd`, `cmdInput`, `cmdResults`, `cmdEmpty` tetap), `resources/css/clean-ui.css`, `lang/en.json`, tes yang ekspektasi teksnya berubah.

**BARU**: tidak ada.

**JANGAN diubah**: `routes/*`, semua controller/policy/service/model/migrasi, `reports/pdf/*` (dipakai ekspor PDF), `SearchController`, JS pencarian di `resources/js/app.js`, nama field form, `settings/index.blade.php` (dikerjakan di F8e; lihat W-PRS-14). Aturan `AnnouncementPolicy`, `SharedFilePolicy` (Taiwan hanya penerima).

## 5. Langkah bernomor

Satu langkah = satu perubahan; setiap langkah ada **cek:**. Gate penuh sebelum tiap commit.

### Grup A — pengumuman (W-PRS-01, 02, 03)

1. `announcements/index.blade.php` (W-PRS-01): kolom sekarang `Judul Pengumuman | Kategori | Target | Penulis | Dibaca | Dipublikasikan | Aksi`; query `category`, `search`; paginate 15. Restyle ke B-4; `Dibaca` = `reads_count / audiens` dengan batang kecil (kuning `--wr` bila <80%); pin (`announcements.toggle-pin` POST) ikon `pin` + teks `Disematkan`; tombol `Buat pengumuman` → `announcements.create`. **cek:** `php artisan test --compact --filter=AnnouncementReadReceiptTest`.
2. `announcements/create.blade.php` + `edit.blade.php` (W-PRS-02): form B-7. Field & validasi diverifikasi (`AnnouncementController@store/update`): `title` required max 255; `content` required; `category` ∈ `general,holiday,event,policy`; `target_department_id` nullable exists; `is_pinned` boolean; `attachment` file `jpg,jpeg,png,pdf,docx` max **5120 KB (5 MB)**; `remove_attachment` (edit). Pratinjau HP di kanan = JS klien murni (judul+isi → kartu) — opsional; **jadwal terbit, draf otomatis, multi-departemen/shift, toggle push, lampiran 10 MB = G51**, jangan ditampilkan.
3. Detail pengumuman (W-PRS-03): **tidak ada route `announcements.show`** (hanya index/create/edit/update/destroy/toggle-pin/read). Jangan membuat halaman detail. Tampilkan ringkasan dibaca di baris daftar. Statistik per departemen + daftar belum baca + `Ingatkan` = G52.

> Commit grup A.

### Grup B — dokumen bersama (W-PRS-04, 05, 06)

4. `shared_files/index.blade.php` (W-PRS-04): kolom sekarang `Nama berkas | Kategori | Ukuran | Pemilik/Pengunggah | [Penerima] | [Status sinkron] | Diunggah | Aksi` (kolom dalam `[]` hanya untuk non-Taiwan); query `category`, `search`, `sync_status`. Restyle B-4; ikon tipe berkas berwarna token (PDF `--dg`? **tidak** — PDF merah = pakai `--tile`/netral; ikon + teks tipe, bukan warna saja). Tombol `Unggah dokumen` → `shared-files.create` hanya bila `Gate::allows('create', \App\Models\SharedFile::class)` (Taiwan tidak). Folder, kuota 5 GB, kolom `Akses` per departemen/role = G53.
5. `shared_files/create.blade.php` + `edit.blade.php` (W-PRS-05): form B-7. Validasi store: `file` required, max **20480 KB (20 MB)**, `mimes:pdf,xlsx,xls,doc,docx,csv,png,jpg,jpeg`; `name` max 255; `category` max 100; `description` max 1000; `employee_id` exists; `recipient_ids[]`; `taiwan_user_ids[]`; `share_now`, `share_all_taiwan`. Update: `name` required, `file` nullable. Bagian `Versi`, `Wajib diakui`, `Catatan perubahan` = G53 → jangan ditampilkan.
6. `shared_files/show.blade.php` (W-PRS-06): tata B-3; unduh `shared-files.download` (GET); `share`/`revoke` (POST). Pratinjau PDF inline, kartu pengakuan 3 status, riwayat versi = G53.

> Commit grup B.

### Grup C — laporan (W-PRS-07 … 10)

7. `reports/index.blade.php` (W-PRS-07): kartu per laporan dengan tautan ke rute yang ada: Kehadiran (`reports.attendances`), Cuti & Izin (`reports.leaves`), Lembur (`reports.overtimes`), Payroll (`reports.payrolls`), Reimbursement (`reports.reimbursements`), Turnover (`reports.turnover`), Audit (`reports.audit-logs`, hanya bila `Gate::allows('viewAny', \App\Models\AuditLog::class)`). Angka/sparkline hanya dari variabel yang sudah dikirim `ReportController@index`; filter periode/departemen sesuai parameter yang ada (`months`, `department_id`). `Ekspor terakhir` = G54.
8. `reports/attendances.blade.php`, `leaves.blade.php`, `overtimes.blade.php`, `payrolls.blade.php`, `reimbursements.blade.php`, `turnover.blade.php`, `audit_logs.blade.php` (W-PRS-08/09/10): header (`← Laporan`, judul, subjudul periode) + aksi ekspor (rute `reports.*.export` hanya bila `Gate::allows('export-reports')`; Taiwan **tidak**) → toolbar filter → grafik (SVG/CSS dengan token) → tabel B-4 persis isi ekspor. **Satu laporan = satu halaman** (mockup "Payroll & lembur" menggabungkan dua laporan: gunakan dua halaman yang ada dengan tautan silang di header). Taiwan: angka agregat tanpa nama karyawan di turnover — **ikuti data yang sudah dikirim controller; jangan menyembunyikan lewat Blade bila controller mengirim nama** (catat selisih).
9. Perhatikan `reports/pdf/*` tidak disentuh. **cek:** `php artisan test --compact --filter="ReimbursementReportTest|I18nLocalizationTest"`.

> Commit grup C.

### Grup D — audit log, notifikasi, bantuan, pencarian (W-PRS-11, 12, 13, 15, 16)

10. `audit-logs/index.blade.php` (W-PRS-11): kolom sekarang `Waktu | Pengguna | Aksi | Entitas | Alamat IP | Detail`; query `search`, `user_id`, `entity_type`, `action`, `category`, `date_from`, `date_to`. Chip kategori memakai `category` yang ada (nilai dari `AuditLogController` `$categoryPatterns`; baca array baris ±46–52 dan **pakai kunci yang ada**, jangan menulis kategori baru). Warna ikon per jenis aksi lewat token + teks. `Ekspor CSV` hanya bila route ada (`reports.audit-logs.export`, syarat `export-reports`). Chip `Mencurigakan` = G55.
11. `audit-logs/show.blade.php` (W-PRS-12): halaman penuh (bukan drawer). Tabel diff `old_values → new_values` dengan label ramah (yang sudah ada; `AuditLogDetailReadableTest` mengunci keterbacaan — jalankan sebelum/sesudah). Nilai sensitif disamarkan `••••` **hanya** bila kode sudah menyamarkan.
12. `notifications/index.blade.php`, `archive.blade.php`, `_head.blade.php`, `_list.blade.php` (W-PRS-13): halaman penuh `notifications.index` (query `type`), arsip `notifications.archive`; aksi POST `mark-all-read`, `mark-read`, `{notification}/archive`, `preferences`. Tab `Belum dibaca / Semua / Arsip`; kelompok `Hari ini / Kemarin / Minggu ini` hanya bila data tanggal ada. Dropdown lonceng di shell sudah dikerjakan F7 (id `notificationDropdown`). Tombol aksi langsung `Setujui` pada notifikasi = G56.
13. `help/index.blade.php` (W-PRS-16): halaman statis (`Route::view('/help', 'help.index')`). Restyle kartu kategori/artikel yang **sudah ada** di view; jumlah artikel/"75 artikel", artikel populer per role, status layanan, kontak dukungan = G57. `HelpPageTest` mengunci "tanpa angka artikel palsu" — jangan menambah angka.
14. `components/command-palette.blade.php` (W-PRS-15): hanya kelas/tampilan hasil (`.scrim`, `.cmd`, `.grp`, `.it`, `.kbd`); grup yang ada `Modul & Menu`, `Aksi Cepat`, `Karyawan` (dari `SearchController`). Riwayat 5 pencarian terakhir, hasil pengajuan, status = G58. **cek:** tekan `Ctrl K` di halaman mana pun → palet terbuka; ketik → hasil tersaring (JS tidak berubah).

> Commit grup D.

### Grup E — bahasa & tes

15. Teks baru → `__()` + `lang/en.json`; `php scripts/check-translations.php lang/en.json app resources/views`.
16. Perbarui tes yang ekspektasi teksnya berubah (hanya teks). Gate penuh.

## 6. Spesifikasi per layar

Matriks izin (diverifikasi: `routes/web.php`, policy, Gate, seeder):

| Fitur | super_admin | manager_hrd | company_admin | ceo | rd_leader | taiwan_account |
|---|---|---|---|---|---|---|
| `/announcements*` (`AnnouncementPolicy::manage`: role super_admin/company_admin **atau** permission `manage_employees`) | ya | ya | ya | **403** | **403** | **403** |
| `/shared-files` lihat (`permission:view_shared_files`; Taiwan hanya berkas yang penerimanya dia) | ya | ya | ya | ya | ya | ya (terbatas) |
| unggah/ubah/bagikan/hapus berkas (`permission:manage_shared_files`; policy menolak Taiwan) | ya | ya | ya | ya | — | 403 |
| `/reports*` (`permission:view_reports` + Gate `view-reports`) | ya | ya | ya | ya | **403** | ya |
| ekspor laporan (`export-reports`; menolak Taiwan) | ya | ya | ya | ya | — | **403** |
| laporan audit & `/audit-logs*` (`view_audit_logs`; `AuditLogPolicy` menolak Taiwan) | ya | ya | ya | ya | — | **403** |
| `/notifications*`, `/help` | ya | ya | ya | ya | ya | ya |
| `/search` (command palette) | semua yang login | | | | | |

> Sidebar `ceo`/`rd_leader` menampilkan tautan Pengumuman yang berujung 403 (temuan lama) — jangan diubah di F8d; catat di laporan. `taiwan_account` **tidak** melihat menu audit (F7 menghapus tautannya).
> Taiwan: banner `Mode baca saja` (shell); tidak ada tombol tulis di Dokumen/Laporan selain unduh/ekspor yang diizinkan policy (ekspor ditolak → sembunyikan tombol).

---

### W-PRS-01 · Pengumuman · daftar

- **Route:** `announcements.index` · `GET /announcements` · `AnnouncementController@index` (`category`, `search`). Aksi: `announcements.toggle-pin` (POST), `announcements.destroy` (DELETE), `announcements.mark-read` (POST). **View:** `announcements/index.blade.php`. **Role:** matriks.
- **Layout:** `x-ui.page-header` (`Pengumuman`; subjudul `Kabar resmi ke karyawan lewat aplikasi mobile dan notifikasi push.`; aksi `Buat pengumuman`) → tile ringkas dari data (jumlah; **jangan** menulis angka contoh) → toolbar (`.tsearch`, chip kategori `Semua/Umum/Libur/Acara/Kebijakan` = `general/holiday/event/policy`) → tabel (langkah 1).
- **State:** kosong → `x-ui.empty` (ikon `mega`) `Belum ada pengumuman` + `Buat pengumuman pertama`; pencarian kosong → `Tidak ada pengumuman cocok` + `Hapus filter`; hapus → `data-confirm`.
- **Gelap:** token.
- **USULAN:** status Draf/Terjadwal, kolom `Dibaca` per pengumuman dengan "kirim pengingat", ekspor (G51/G52).

### W-PRS-02 · Buat pengumuman

- **Route:** `announcements.create` `GET /announcements/create`; `announcements.store` `POST /announcements`; edit `announcements.edit` `GET /announcements/{announcement}/edit`; `announcements.update` `PUT`. **View:** `announcements/create.blade.php`, `edit.blade.php`.
- **Layout (B-7):** `← Kembali ke pengumuman` → header (`Buat pengumuman`) → kartu `Konten` (`Judul *`, `Isi *`, `Kategori *`, `Lampiran`) → kartu `Target` (`Departemen` tunggal; `Semua karyawan` = kosong) → opsi (`Sematkan`) → `.sticky-act` (`Batal`, `Terbitkan`).
- **Validasi:** langkah 2 (galat `is-invalid` + `err`; lampiran >5 MB ditolak server).
- **State:** loading tombol; galat server → `alert dg`.
- **USULAN:** pratinjau HP langsung, jadwal, kanal push, konfirmasi baca (G51).

### W-PRS-03 · Detail pengumuman — **USULAN (G52)**

Route `announcements.show` tidak ada. Jangan dibangun.

### W-PRS-04 · Dokumen bersama · daftar

- **Route:** `shared-files.index` · `GET /shared-files` · `SharedFileController@index` (`category`, `search`, `sync_status`). **View:** `shared_files/index.blade.php`. **Role:** matriks.
- **Layout:** header (`Dokumen bersama`; subjudul `Kebijakan, SOP, template, dan kontrak.`; aksi `Unggah dokumen` [bila boleh]) → toolbar (cari, kategori) → tabel (langkah 4).
- **Aksi baris:** `Unduh` (`shared-files.download`), `Lihat` (`shared-files.show`), `Ubah`/`Hapus` [bila boleh].
- **State:** kosong → `x-ui.empty` `Belum ada dokumen` (Taiwan: `HRD belum membagikan dokumen ke Anda`); tanpa izin 403 (employee/portal).
- **USULAN:** folder, kuota, kolom `Akses` (G53).

### W-PRS-05 · Unggah / sunting dokumen

- **Route:** `shared-files.create` `GET`, `shared-files.store` `POST`, `shared-files.edit` `GET /shared-files/{sharedFile}/edit`, `shared-files.update` `PUT`. **View:** `shared_files/create.blade.php`, `edit.blade.php`. **Role:** `manage_shared_files` non-Taiwan.
- **Layout (B-7):** dropzone `.drop` (tipe/ukuran: teks dari validasi: `PDF, XLSX, XLS, DOC, DOCX, CSV, PNG, JPG, maks. 20 MB`) → `Informasi` (nama, kategori, deskripsi, karyawan terkait) → `Berbagi` (penerima, ke Taiwan) → `.sticky-act`.
- **State:** unggah gagal → pesan di bawah dropzone (server); tipe tidak didukung → pesan server.

### W-PRS-06 · Detail dokumen

- **Route:** `shared-files.show` · `GET /shared-files/{sharedFile}`; `download`; `share`/`revoke` (POST). **View:** `shared_files/show.blade.php`.
- **Layout:** `← Dokumen` → header (nama, tipe·ukuran, pengunggah, tanggal) → kartu info + tombol `Unduh` → kartu penerima (daftar + `Cabut akses` untuk yang berhak).
- **USULAN:** pratinjau PDF inline, status pengakuan, riwayat versi (G53).

### W-PRS-07 · Laporan · indeks

- **Route:** `reports.index` · `GET /reports` (`months`, `department_id`) · `ReportController@index`. **View:** `reports/index.blade.php`.
- **Layout:** header (`Laporan`; subjudul `Ringkasan per modul.`) → toolbar (`Periode`, `Departemen` bila ada) → grid kartu laporan (judul, angka utama, sparkline dari `components/sparkline.blade.php`, tombol `Buka`) sesuai langkah 7.
- **State:** data kosong → kartu `Belum ada data` + garis datar; Taiwan: tanpa kartu Audit; rd_leader: 403 F7.

### W-PRS-08 · Laporan kehadiran

- **Route:** `reports.attendances` · `GET /reports/attendances` · `@attendances`; ekspor `reports.attendances.export`. **View:** `reports/attendances.blade.php`.
- **Layout:** `← Laporan` → header + `Ekspor Excel`/`Ekspor PDF` (bila ekspor diizinkan; rute hanya ada Excel/CSV — jangan menampilkan tombol PDF bila tidak ada route PDF; VERIFIKASI `grep -n "attendances" routes/web.php`) → filter (periode, departemen) → grafik harian + perbandingan departemen (`reports/_department_breakdown.blade.php`) → tabel.
- **State:** periode tanpa hari kerja → `x-ui.empty` `Tidak ada hari kerja di periode ini`.

### W-PRS-09 · Laporan turnover

- **Route:** `reports.turnover` · `GET /reports/turnover`; ekspor `reports.turnover.export`. **View:** `reports/turnover.blade.php`.
- **Layout:** header + filter → tile `Turnover 12 bulan` → grafik masuk vs keluar + alasan keluar (bila data) → tabel departemen.
- **State:** alasan kosong → grup `Tidak dicatat` (netral).
- **Taiwan:** tampilkan hanya yang dikirim controller (lihat langkah 8 catatan).

### W-PRS-10 · Laporan payroll & lembur

- **Route:** `reports.payrolls` · `GET /reports/payrolls`; `reports.overtimes` · `GET /reports/overtimes`; ekspor `reports.payrolls.export`, `reports.overtimes.export`. **View:** `reports/payrolls.blade.php`, `reports/overtimes.blade.php` (dua halaman, tautan silang).
- **Layout:** header + filter → tile (gaji bersih periode terakhir/jam lembur) → grafik tren → tabel ringkas. Nominal per karyawan tidak ada di laporan (ikuti data controller).
- **State:** periode berjalan → label `angka sementara` hanya bila controller menandai; kosong → `x-ui.empty` + tautan ke `payrolls.index`.

### W-PRS-11 · Audit log · daftar

- **Route:** `audit-logs.index` · `GET /audit-logs` · `AuditLogController@index` (middleware `permission:view_audit_logs`). **View:** `audit-logs/index.blade.php`. **Role:** matriks (Taiwan/rd_leader 403).
- **Layout:** header (`Audit log`; subjudul `Semua perubahan data dan akses. Tidak bisa diubah atau dihapus.` — hanya klaim yang benar: tidak ada UI hapus; jangan menulis "disimpan 2 tahun") → chip kategori (`category`) → toolbar (cari, pengguna, tanggal) → tabel (langkah 10).
- **State:** kosong → `x-ui.empty` `Tidak ada aktivitas sesuai filter` + `Hapus filter`.

### W-PRS-12 · Audit log · detail

- **Route:** `audit-logs.show` · `GET /audit-logs/{auditLog}` · `@show`. **View:** `audit-logs/show.blade.php`.
- **Layout:** `← Audit log` → header (aksi, pelaku, waktu, id) → tabel `Field | Lama | Baru` (lama dicoret `--dg`, baru `--ok`, **dengan teks +/–**, bukan warna saja) → blok metadata sesi (IP, user agent) → data mentah (`<details>`).
- **State:** aksi tanpa perubahan field → ringkasan aksi saja.

### W-PRS-13 · Notifikasi

- **Route:** `notifications.index` `GET /notifications` (`type`), `notifications.archive` `GET /notifications/archive`, `notifications.mark-read` `POST`, `notifications.mark-all-read` `POST`, `notifications.preferences` `POST`, `notifications.toggle-archive` `POST /notifications/{notification}/archive`. **View:** `notifications/*`.
- **Layout:** header (`Notifikasi`; subjudul `{n} belum dibaca`; aksi `Tandai semua dibaca`, `Preferensi`) → tab → daftar baris (ikon jenis, judul, waktu, tindakan `Arsipkan`).
- **State:** kosong → `x-ui.empty` `Semua beres, tidak ada notifikasi baru`; arsip → aksi `Kembalikan`.
- **USULAN:** tombol `Setujui` langsung dari notifikasi, "sudah disetujui oleh …" (G56).

### W-PRS-14 · Pengaturan · indeks — **dikerjakan di F8e**

- File `settings/index.blade.php` dipakai dua varian role (Management W-PRS-14, Admin W-ADM-05). Untuk menghindari konflik, **F8e** mengerjakannya. F8d tidak menyentuh file ini. Catatan: tes `SidebarSubmenuTest` mengunci **tidak ada kata `Pengaturan` di sidebar Management** — menu Pengaturan untuk Management **tidak ditambahkan** (O-F8d-2).

### W-PRS-15 · Pencarian global (command palette)

- **Route:** `search` · `GET /search` (`SearchController@index`, `withoutMiddleware('portal')`). **View:** `components/command-palette.blade.php`.
- **Layout:** kotak `Ketik untuk mencari karyawan, modul, atau aksi…` + `Esc` → grup `Modul & Menu`, `Aksi Cepat`, hasil `Karyawan` → footer petunjuk `↑↓ Navigasi · Enter Buka · Esc Tutup`.
- **State:** tidak ada hasil → teks `Tidak ada hasil yang cocok dengan pencarian Anda.` (kode); hasil mengikuti izin (`menusForUser`).
- **USULAN:** riwayat pencarian, hasil pengajuan dengan status, skeleton (G58).

### W-PRS-16 · Bantuan

- **Route:** `help` · `GET /help` (`Route::view`). **View:** `help/index.blade.php`. **Role:** semua portal.
- **Layout:** header `Pusat bantuan` (teks kode `Pusat bantuan :app`) → kotak cari (klien, opsional) → kartu kategori dari isi view sekarang → kontak.
- **USULAN:** jumlah artikel, populer per role, status layanan, tiket (G57).

## 7. Potongan kode

**Kode 1 — kolom Dibaca (batang token):**
```blade
@php $aud = max(1, (int) $audience); $pct = min(100, (int) round($announcement->reads_count / $aud * 100)); @endphp
<div class="prog"><i style="width: {{ $pct }}%; background: {{ $pct < 80 ? 'var(--wr)' : 'var(--ok)' }}"></i></div>
<small class="num">{{ $announcement->reads_count }}/{{ $audience }} · {{ $pct }}%</small>
```
(VERIFIKASI: nama variabel audiens di `announcements/index.blade.php` — gunakan yang sudah dihitung `$audienceByCompany`/`$audienceByDepartment` di controller; jangan hitung ulang query di Blade.)

**Kode 2 — tombol ekspor hanya bila diizinkan (Taiwan tidak):**
```blade
@can('export-reports')
    <x-ui.button variant="ghost" icon="download" href="{{ route('reports.attendances.export', request()->query()) }}">{{ __('Ekspor Excel') }}</x-ui.button>
@endcan
```
(`Gate::define('export-reports')` mengembalikan `Response`; `@can` memakai `allows()` — VERIFIKASI dengan login Taiwan: tombol tidak tampil.)

**Kode 3 — diff audit (ikon + teks, bukan warna saja):**
```blade
@foreach ($changes as $field => $pair)
<tr>
    <td>{{ $field }}</td>
    <td class="diff-old"><svg class="ic xs"><use href="#i-minus"/></svg> {{ $pair['old'] ?? '—' }}</td>
    <td class="diff-new"><svg class="ic xs"><use href="#i-plus"/></svg> {{ $pair['new'] ?? '—' }}</td>
</tr>
@endforeach
```
(`$changes` = variabel yang sudah disiapkan `audit-logs/show.blade.php`; pakai namanya, jangan menyusun ulang dari JSON di Blade.)

**Kode 4 — kartu laporan dengan sparkline yang ada:**
```blade
<x-ui.card :title="__('Kehadiran')">
    <div class="v num">{{ $attendanceAvg }}%</div>
    @include('components.sparkline', ['points' => $attendanceSpark])
    <x-slot:footer><a class="btn link" href="{{ route('reports.attendances') }}">{{ __('Buka laporan') }}</a></x-slot:footer>
</x-ui.card>
```
(VERIFIKASI nama variabel/props di `reports/index.blade.php` dan `components/sparkline.blade.php` (10 baris) sebelum memakai.)

## 8. Cek lulus

Gate (dari `web\`): [ ] `vendor/bin/pint --test` [ ] `vendor/bin/phpstan analyse --memory-limit=2G --no-progress` [ ] `php artisan test --compact` [ ] `php scripts/check-translations.php lang/en.json app resources/views`.

Grep:
- [ ] `grep -rniE "tier [123]|tier 1|finance|persetujuan atasan|> ?Rp 5" resources/views/announcements resources/views/shared_files resources/views/reports resources/views/audit-logs resources/views/notifications resources/views/help` → kosong.
- [ ] `grep -rnE "#[0-9A-Fa-f]{6}\b|E0182D|8B0D1A" resources/views/announcements resources/views/shared_files resources/views/reports resources/views/audit-logs resources/views/notifications resources/views/help resources/views/components/command-palette.blade.php` → kosong (kecuali `reports/pdf/*`, dikecualikan).
- [ ] `grep -rniE "perseverance|pti\.co\.id" resources/views/announcements resources/views/shared_files resources/views/reports resources/views/audit-logs resources/views/notifications resources/views/help` → kosong (cek: `help/index.blade.php` memakai `common.app_name` = "Perseverance HRMS"; ganti ke `config('product.name')` **hanya** di view ini bila `HelpPageTest` tidak mengunci teks; bila terkunci, biarkan dan catat).
- [ ] `grep -rn "announcements.show\|reports.attendances.export-pdf" resources routes app` → kosong.
- [ ] `git diff --stat -- routes app` → kosong.

Screenshot terang + gelap (1280 px):
- [ ] W-PRS-01 (hrd; kosong) · [ ] W-PRS-02 (galat validasi) · [ ] W-PRS-04 (hrd; taiwan terbatas) · [ ] W-PRS-05 · [ ] W-PRS-06 · [ ] W-PRS-07 · [ ] W-PRS-08 · [ ] W-PRS-09 · [ ] W-PRS-10 · [ ] W-PRS-11 · [ ] W-PRS-12 · [ ] W-PRS-13 (belum dibaca & kosong) · [ ] W-PRS-15 (palet terbuka) · [ ] W-PRS-16.
- [ ] Taiwan membuka `/announcements` → 403 F7; membuka `/reports` → tanpa tombol ekspor; `/audit-logs` → 403. [ ] Status ikon + teks; galat `--dg`.

## 9. Commit

Di `web\` branch `redesign/ui-v2`, tanpa `Co-Authored-By`, tanpa push:
1. `feat(announcements): restyle announcement list and form with read progress` (grup A)
2. `feat(files): restyle shared files list, upload form and detail` (grup B)
3. `feat(reports): restyle report index and individual reports` (grup C)
4. `feat(audit): restyle audit log, notifications, help and command palette` (grup D)
5. `test(ui): update expectations for restyled company screens` (grup E)

## 10. Pitfalls (konkret dari kode)

1. **`AnnouncementPolicy::manage`** dipakai untuk **semua** aksi termasuk `index` (baris 19 controller): CEO/rd_leader/taiwan/employee = 403 walau sidebar menampilkan tautan. Jangan menambah Gate; hanya sembunyikan tombol yang berujung 403 bila tampilan sudah memeriksa.
2. **Tanda terima baca sudah ada** (`AnnouncementRead`, `loadCount('reads')`, `announcements.mark-read`) — mockup menyebut "perlu tabel announcement_reads"; itu sudah ada. Yang belum: statistik per departemen/daftar belum-baca.
3. **Lampiran pengumuman maks 5 MB, dokumen bersama maks 20 MB** (validasi server) — mockup menulis 10 MB; tulis angka dari kode di teks bantuan dropzone.
4. **`SharedFilePolicy`**: Taiwan hanya berkas yang penerimanya dirinya (`recipients()->where('users.id', …)`); create/update/delete ditolak. Jangan mengubah query; di UI sembunyikan tombol tulis untuk Taiwan.
5. **Ekspor**: Gate `export-reports` menolak Taiwan → sembunyikan tombol; rute `reports.*.export` ada hanya Excel/CSV (tidak ada PDF); jangan menampilkan `Ekspor PDF` bila tidak ada route.
6. **`reports.audit-logs`** dilindungi tambahan `permission:view_audit_logs` + `AuditLogPolicy::viewAny` (Taiwan ditolak) — kartu Audit di indeks tampil **hanya** bila lolos Gate.
7. **`HelpPageTest`**: halaman bantuan tanpa angka artikel palsu dan memuat tautan sidebar ke `/help`; jangan menambah "75 artikel" dll.
8. **`AuditLogDetailReadableTest`** memeriksa label field yang mudah dibaca & penyamaran — jalankan setelah mengubah `audit-logs/show`.
9. **Command palette**: id `cmd`, `cmdInput`, `cmdResults`, `cmdEmpty`, atribut `data-search-url`/`data-label-*` dibaca `resources/js/app.js`; mengubahnya mematikan Ctrl K tanpa galat.
10. **Notifikasi dropdown** (shell F7) dan halaman `notifications.index` berbagi `UserNotification`; `NotificationFeatureTest` mengunci tombol tandai-baca; jangan mengganti metode form (POST) menjadi tautan GET.
11. **`reports/pdf/*`** dipakai ekspor PDF/DomPDF; tidak memuat Vite/token — jangan diubah.
12. **Checker terjemahan**: kunci grup `reports.*`, `audit_logs.*`, `shared_files.*`, `notifications.*` dilewati; kalimat bebas harus ada di `lang/en.json`.
13. **Sidebar Management mengunci `assertDontSee('Pengaturan')`** — jangan menambah tautan Pengaturan untuk Management (W-PRS-14 di F8e).
14. **Tabel lebar** (audit, laporan): header lengket butuh `.tbl-wrap` tanpa leluhur `overflow:hidden` (02 B-4).
15. **Warna** grafik laporan: gunakan `fill="var(--…)"` di SVG; kategori audit: hijau `--ok` (buat/setujui), oranye `--wr` (ubah), `--dg` (hapus/tolak/gagal), biru `--in` (akses/ekspor) **dengan ikon + teks**.

## Daftar G baru (F8d) — G51–G60

| ID | Kebutuhan | Dipakai di |
|---|---|---|
| G51 | Pengumuman: status Draf/Terjadwal, jadwal terbit, draf otomatis, multi-departemen/shift, toggle push, konfirmasi baca, lampiran 10 MB, pratinjau HP | W-PRS-01/02 |
| G52 | Detail pengumuman + statistik baca per departemen + daftar belum baca + kirim pengingat | W-PRS-03 |
| G53 | Dokumen: folder, kuota penyimpanan, akses per departemen/role, versi, wajib diakui + log pengakuan, pratinjau PDF | W-PRS-04/05/06 |
| G54 | Laporan: "ekspor terakhir", jadwal laporan otomatis, ekspor PDF konsisten, laporan gabungan payroll+lembur | W-PRS-07/08/10 |
| G55 | Audit log: kategori "Mencurigakan" (login gagal berulang, IP asing), baris sistem/penjadwal, ekspor diantrekan >90 hari | W-PRS-11 |
| G56 | Notifikasi: aksi langsung Setujui dari notifikasi, status "sudah diputuskan oleh …", pengelompokan waktu | W-PRS-13 |
| G57 | Bantuan: konten artikel terkelola (jumlah, populer per role, cari), status layanan, tiket dukungan, jam layanan | W-PRS-16 |
| G58 | Command palette: riwayat pencarian, hasil pengajuan + status, skeleton | W-PRS-15 |
| G59 | Pengaturan Management: kartu "terkunci" dengan alasan + ringkasan nilai + tag "Perlu diatur" | W-PRS-14 (di F8e) |
| G60 | Penyamaran data Taiwan pada laporan turnover (tanpa nama, tanpa exit interview) di level controller | W-PRS-09, W-TW-14 |

**Keputusan pemilik:** **O-F8d-1** tombol/unduhan "Ekspor PDF" laporan (default: hanya yang rutenya ada). **O-F8d-2** menu Pengaturan untuk Management (mockup menampilkan; tes sidebar melarang; default: tidak ditambah; jika disetujui, ubah `SidebarSubmenuTest` baris `assertDontSee('Pengaturan')` secara sadar).
