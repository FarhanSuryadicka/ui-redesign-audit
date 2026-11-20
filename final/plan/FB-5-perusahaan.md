# FB-5 · Backend perusahaan: pengumuman, dokumen, laporan, audit, notifikasi, penyamaran

> Fase backend. Gap: **G12, G51, G52, G53, G54, G55, G56, G60** (semua **BANGUN**, lihat `FB-00-triase-gap.md` §5). Sub-item **TOLAK**: tombol "Setujui" langsung dari notifikasi (G56). Aturan umum (konvensi kode, gate, git, larangan): **`FB-00-triase-gap.md` §3 — baca dulu**.
> Repo yang disentuh: **hanya `C:\PROJECT\External\System HR\web\`**. Jangan menyentuh `mobile\`, `face-service\`, mockup.

---

## 1. Tujuan

Membangun backend yang dibutuhkan layar W-PRS-01…16 (F8d) dan M-45/46 (F4) supaya layar tidak lagi memakai fallback:

| Gap | Hasil akhir |
|---|---|
| G51 | Pengumuman punya status Draf/Terjadwal/Terbit, jadwal terbit otomatis, target banyak departemen/shift, toggle push, konfirmasi baca, lampiran ≤ 10 MB |
| G52 | Statistik baca per departemen, daftar belum baca, aksi kirim pengingat |
| G12 | Dokumen yang **wajib diakui** + log pengakuan + endpoint mobile `acknowledge` |
| G53 | Folder dokumen, kuota penyimpanan per perusahaan, akses per departemen/role, riwayat versi |
| G54 | "Ekspor terakhir", laporan terjadwal (email), PDF konsisten, laporan gabungan payroll+lembur |
| G55 | Kategori audit "Mencurigakan", baris sistem/penjadwal, ekspor diantrekan bila rentang > 90 hari |
| G56 | Notifikasi: status "sudah diputuskan oleh …" + pengelompokan waktu (**tanpa** Setujui langsung) |
| G60 | Penyamaran data turnover untuk `taiwan_account` di level controller + kelas bersama `App\Support\DataMasker` |

## 2. Prasyarat

1. **FB-1 selesai** (`users.locale`, pesan error netral, konvensi sesi). **FB-3a selesai** (ringkasan keputusan approval dipakai G56). Bila FB-3a belum ada, **berhenti dan lapor**.
2. `git -C "C:/PROJECT/External/System HR/web" status` bersih, branch `redesign/ui-v2`.
3. Gate hijau sebelum mulai (FB-00 §3.2 baris "Gate").
4. Antarmuka FB-3a yang dipakai G56: kolom keputusan approver pada item `leave_requests`/`overtimes`/`reimbursements` (`approved_by`/`rejected_by`/relasi pemutus). **VERIFIKASI** nama kolom nyata dengan `rtk grep -n "approved_by\|decided_by" web/app/Models` sebelum menulis G56.

## 3. File wajib dibaca (semua sudah ada, diperiksa)

| Path (di `web\`) | Untuk |
|---|---|
| `app/Models/Announcement.php`, `app/Models/AnnouncementRead.php` | trait `BelongsToCompany`; kolom: `company_id,created_by,target_department_id,title,content,category,attachment_path,is_pinned,published_at`; scope `published()` dan `forEmployee()` |
| `database/migrations/2026_11_09_072700_create_announcements_table.php`, `2026_11_12_000002_create_announcement_reads_table.php` | skema awal (reads: unique `announcement_id+user_id`) |
| `app/Http/Controllers/AnnouncementController.php` | `index, create, store, edit, update, destroy, togglePin, markRead` |
| `app/Http/Controllers/Api/AnnouncementApiController.php` | `index` (take 20, `published()->forEmployee()`) |
| `app/Policies/AnnouncementPolicy.php` | `manage()` = super_admin/company_admin/`manage_settings`/`manage_employees` |
| `app/Models/SharedFile.php`, `SharedFileRecipient.php`; migrasi `2026_10_12_*`, `2026_10_12_082000_update_shared_files_and_create_shared_file_recipients_table.php` | `shared_files` + `shared_file_recipients` (kolom `status`, `download_count`, `last_downloaded_at`, `shared_at`, `revoked_at`) |
| `app/Http/Controllers/SharedFileController.php`, `Api/SharedFileApiController.php`, `app/Policies/SharedFilePolicy.php` | CRUD web, `index/download` API; `visibleFilesQuery()`, `formatSharedFile()` |
| `app/Http/Controllers/ReportController.php` (method `turnover`, `canExport`), `ReportExportController.php`, `app/Services/Reports/ReportExporter.php`, `ReportQueryBuilder.php`, `ReportFilters.php`, `ReportSummaryBuilder.php`, folder `app/Exports/` | laporan & ekspor; `ReportExporter::download(...)` mencatat audit `report_exported` |
| `app/Http/Controllers/AuditLogController.php`, `app/Models/AuditLog.php` (tanpa `company_id`, scope via `user.company_id`; baris tanpa pelaku hanya terlihat super_admin) | G55 |
| `app/Http/Controllers/NotificationController.php`, `Api/NotificationApiController.php`, `app/Services/UserNotificationService.php` (`record($user,$sourceKey,$type,$title,$message,$options)`), `app/Models/UserNotification.php` | G56. Kolom: `user_id,source_key,type,title,message,url,color,data(json),read_at,archived_at` |
| `routes/web.php` (grup `announcements`, `shared-files`, `reports`, `audit-logs`, `notifications`), `routes/api.php`, `routes/console.php` (scheduler: `Schedule::command(...)`) | route & scheduler |
| `app/Support/Money.php`, `app/Support/TenantContext.php` | uang & tenant |
| Tes yang meniru: `tests/Feature/AnnouncementManagementTest.php`, `AnnouncementReadReceiptTest.php`, `SharedFileManagementTest.php`, `SharedFileTest.php`, `tests/Feature/Api/SharedFileApiTest.php`, `ReportManagementTest.php`, `NotificationFeatureTest.php`, `AuditLogDetailReadableTest.php`, `TenantIsolationTest.php` | pola test |
| `ui-redesign-audit/final/plan/F8d-web-perusahaan.md` (§Spesifikasi W-PRS-01…16 dan tabel G51–G60), `F4-mobile-layanan.md` (baris 95 & 116, M-45/46) | kebutuhan layar |

## 4. File boleh diubah / dibuat

**Diubah:** `app/Models/Announcement.php`, `AnnouncementRead.php`, `SharedFile.php`, `Company.php` (tambah `storage_quota_mb` ke `$fillable`), `UserNotification.php` (hanya bila perlu kolom), `app/Http/Controllers/AnnouncementController.php`, `Api/AnnouncementApiController.php`, `SharedFileController.php`, `Api/SharedFileApiController.php`, `ReportController.php`, `ReportExportController.php`, `AuditLogController.php`, `NotificationController.php`, `Api/NotificationApiController.php`, `app/Policies/AnnouncementPolicy.php`, `SharedFilePolicy.php`, `app/Services/Reports/ReportExporter.php`, `app/Services/UserNotificationService.php`, `routes/web.php`, `routes/api.php`, `routes/console.php`, `lang/en.json`, `lang/id/audit_logs.php`, `lang/en/audit_logs.php`, `lang/id/shared_files.php`, `lang/en/shared_files.php`, `lang/id/notifications.php`, `lang/en/notifications.php`, `lang/id/reports.php`, `lang/en/reports.php`.

**Dibuat (semua BARU):**
- Migrasi (prefix `2026_11_26_1`): `…100000_add_publishing_fields_to_announcements_table.php`, `…100100_create_announcement_targets_tables.php`, `…100200_add_acknowledgement_to_announcement_reads_table.php`, `…100300_create_shared_file_folders_table.php`, `…100400_add_folder_access_and_acknowledgement_to_shared_files_table.php`, `…100500_create_shared_file_versions_table.php`, `…100600_create_shared_file_acknowledgements_table.php`, `…100700_add_storage_quota_to_companies_table.php`, `…100800_create_scheduled_reports_table.php`, `…100900_create_report_exports_table.php`, `…101000_add_decision_fields_to_user_notifications_table.php`.
- Model: `app/Models/AnnouncementTarget.php`, `SharedFileFolder.php`, `SharedFileVersion.php`, `SharedFileAcknowledgement.php`, `ScheduledReport.php`, `ReportExport.php`.
- Service: `app/Services/AnnouncementPublisher.php`, `AnnouncementReadStatsService.php`, `SharedFileStorageService.php`, `SharedFileAcknowledgementService.php`, `ScheduledReportService.php`, `SuspiciousActivityDetector.php`, `app/Support/DataMasker.php`.
- Command: `app/Console/Commands/PublishScheduledAnnouncements.php`, `SendScheduledReports.php`.
- Job: `app/Jobs/GenerateReportExportJob.php`. Mail: `app/Mail/ScheduledReportMail.php`.
- Export: `app/Exports/CombinedPayrollOvertimeExport.php`; view PDF `resources/views/reports/pdf/payroll_overtime.blade.php`.
- FormRequest: `app/Http/Requests/Announcement/StoreAnnouncementRequest.php`, `UpdateAnnouncementRequest.php`, `app/Http/Requests/SharedFile/StoreSharedFileRequest.php`, `app/Http/Requests/Report/StoreScheduledReportRequest.php`.
- Test: lihat §6 tiap gap.

## 5. Langkah bernomor

Kerjakan **berurutan**; satu commit per langkah setelah gate hijau.

1. **DataMasker (G60 fondasi)** — buat `app/Support/DataMasker.php` + `tests/Unit/DataMaskerTest.php` (BARU; bila folder `tests/Unit` belum ada, taruh di `tests/Feature/DataMaskerTest.php`).
2. **G60** — pasang di `ReportController@turnover` dan `ReportExportController@exportTurnover`.
3. **G51** — migrasi 100000–100200, model, `AnnouncementPublisher`, command terjadwal, request, controller, API.
4. **G52** — `AnnouncementReadStatsService` + route stats/remind.
5. **G53** — migrasi 100300–100700, model, `SharedFileStorageService`, policy, controller web.
6. **G12** — `SharedFileAcknowledgementService`, endpoint API `acknowledge`, status di `GET /shared-files`.
7. **G54** — migrasi 100800–100900, `ScheduledReportService`, command, job ekspor, ekspor gabungan, PDF konsisten.
8. **G55** — `SuspiciousActivityDetector`, kategori di `AuditLogController`, baris sistem, ekspor antre.
9. **G56** — migrasi 101000, `UserNotificationService`, `NotificationController`/API.
10. **Terjemahan + gate penuh** (§8).

## 6. Spesifikasi per gap

### 6.0 `App\Support\DataMasker` (BARU; dipakai G60 dan **FB-6c G79**)

API (semua `public static`, mengembalikan string; `null` tetap `null`):

| Method | Aturan | Contoh |
|---|---|---|
| `nik(?string $v): ?string` | tampilkan 4 digit terakhir, sisanya `•` | `3174••••••••0001` → `••••••••••••0001` |
| `account(?string $v): ?string` | rekening/NPWP/BPJS: 4 digit terakhir | `•••••••6789` |
| `address(?string $v): ?string` | hanya kata terakhir (kota/kecamatan) bila ada koma → bagian setelah koma terakhir; jika tidak ada koma → `•••` | `Jl. X No.1, Bekasi` → `Bekasi` |
| `name(?string $v): ?string` | inisial: `Budi Santoso` → `B. S.` | |
| `forRole(?User $user): bool` | `true` bila `$user->role?->name === 'taiwan_account'` (dan `ceo`? **tidak** — hanya taiwan) | |

Test: `DataMaskerTest` (tiap method, `null`, string pendek < 4 karakter → semua `•`).

### 6.1 G60 · Penyamaran turnover untuk Taiwan

- **Controller:** `ReportController@turnover` (route `reports.turnover`) dan `ReportExportController@exportTurnover` (`reports.turnover.export`; lihat `routes/web.php` baris ~408/429; saat ini `canExport()` sudah menolak `taiwan_account` untuk ekspor — **biarkan**).
- **Aturan:** bila `DataMasker::forRole($request->user())`: (a) kolom nama karyawan di `$employees` diganti `DataMasker::name()`; (b) **hapus** alasan/exit interview dari data yang dikirim ke view (set `exit_reason`, `exit_interview_notes` → `null` pada item sebelum `view()`); (c) kirim flag `'masked' => true` ke view `reports.turnover` agar UI menampilkan badge "Data disamarkan". Penyamaran dilakukan **di controller/service**, bukan Blade (supaya JSON/ekspor ikut aman). Agregat (jumlah per departemen, rolling turnover) tetap asli.
- **Tanpa migrasi.** Kolom yang dipakai ada di `employees` (`resigned_at`, `status`); **VERIFIKASI** nama kolom alasan keluar (`rtk grep -n "resign" web/app/Models/Employee.php`). Bila belum ada kolom alasan: lewati (b) dan catat di laporan — kolom dibuat FB-2b G25.
- **Policy:** tidak berubah (`Gate view-reports`).
- **Test** `tests/Feature/TurnoverMaskingTest.php`: (1) taiwan_account melihat nama berupa inisial & tidak ada teks nama asli di respons; (2) manager_hrd melihat nama penuh; (3) taiwan perusahaan lain tidak melihat data tenant lain (cross-tenant: data kosong/0); (4) role `employee` → 403.
- **UI:** F8d (W-PRS-09), F8g (W-TW-14).

### 6.2 G51 · Pengumuman: status, jadwal, target, push, konfirmasi baca, lampiran

**Migrasi `…100000_add_publishing_fields_to_announcements_table`** (`Schema::hasColumn` guard):
- `status` `string(20)` default `published` (`draft|scheduled|published`), index `(company_id,status,published_at)`.
- `scheduled_at` `timestamp` nullable.
- `send_push` `boolean` default `true`.
- `require_read_confirmation` `boolean` default `false`.
- `attachment_size` `unsignedInteger` nullable; `attachment_name` `string(255)` nullable.
- Backfill: `UPDATE announcements SET status='published' WHERE published_at IS NOT NULL`, selain itu `draft`.
- `company_id` sudah ada (nullable) — **jangan diubah**.

**Migrasi `…100100_create_announcement_targets_tables`:** tabel `announcement_departments` (`announcement_id` FK cascade, `department_id` FK cascade, unique pair) dan `announcement_shifts` (`announcement_id`, `shift_id` FK cascade ke `shifts`, unique pair). Tidak perlu `company_id` (turunan dari `announcements`), tetapi **validasi** di request bahwa semua id milik perusahaan pengguna (model `Department`/`Shift` sudah ber-scope). Kolom lama `target_department_id` **dibiarkan** (kompatibilitas); `AnnouncementPublisher` menyalinnya ke pivot saat backfill (`INSERT … SELECT` di migrasi).

**Migrasi `…100200_add_acknowledgement_to_announcement_reads_table`:** `acknowledged_at` `timestamp` nullable.

**Model:** `Announcement` — tambah `$fillable` (`status,scheduled_at,send_push,require_read_confirmation,attachment_size,attachment_name`), casts (`scheduled_at` datetime, dua boolean), relasi `departments(): BelongsToMany` (tabel `announcement_departments`), `shifts(): BelongsToMany` (`announcement_shifts`). Ubah scope `published()` agar `where('status','published')->where('published_at','<=',now())`; ubah scope `forEmployee($employee)`: tampil bila (tanpa target departemen **dan** tanpa target shift) ATAU departemen karyawan ada di pivot ATAU shift karyawan hari ini ada di pivot (**VERIFIKASI** cara membaca shift karyawan: `app/Models/EmployeeSchedule.php`; bila penjadwalan shift mati, abaikan filter shift).

**Service `AnnouncementPublisher::publish(Announcement $a): void`:** set `status=published`, `published_at=now()` bila kosong; bila `send_push` → untuk tiap penerima (karyawan target, `users` aktif dengan `employee_id` terkait) panggil `UserNotificationService::record($user, 'announcement:'.$a->id, 'announcement', $a->title, Str::limit(strip_tags($a->content),120), ['url'=>route('announcements.index'),'data'=>['screen'=>'pengumuman','id'=>$a->id]])` dan `ApprovalPushService`/`PushNotificationService` (**VERIFIKASI** metode kirim push yang benar-benar ada di `app/Services/PushNotificationService.php`; pakai job `SendPushNotificationJob`). Hormati `users.locale` (FB-00 §3.2).

**Command `app:publish-scheduled-announcements`** (`app/Console/Commands/PublishScheduledAnnouncements.php`, signature `announcements:publish-scheduled`): ambil `Announcement::withoutCompanyScope()->where('status','scheduled')->where('scheduled_at','<=',now())`; tiap item panggil `TenantContext` paksa tenant (pakai pola job per-tenant di `TenantContext` — **VERIFIKASI** nama method `forceCompany`) lalu `AnnouncementPublisher::publish`. Daftarkan di `routes/console.php`:
```php
Schedule::command('announcements:publish-scheduled')->everyMinute()->withoutOverlapping();
```

**FormRequest** `StoreAnnouncementRequest` / `UpdateAnnouncementRequest` (BARU, menggantikan validasi inline di `AnnouncementController@store/update`; pertahankan aturan lama `title` required max 255, `content` required, `category` in `general,holiday,event,policy`):
```php
'status' => ['required','in:draft,scheduled,published'],
'scheduled_at' => ['required_if:status,scheduled','nullable','date','after:now'],
'department_ids' => ['nullable','array'], 'department_ids.*' => ['integer','exists:departments,id'],
'shift_ids' => ['nullable','array'], 'shift_ids.*' => ['integer','exists:shifts,id'],
'send_push' => ['boolean'], 'require_read_confirmation' => ['boolean'], 'is_pinned' => ['boolean'],
'attachment' => ['nullable','file','max:10240','mimes:pdf,png,jpg,jpeg,doc,docx,xlsx'],
```
(`max:10240` KB = 10 MB.) `exists` untuk `departments`/`shifts` memakai model ber-scope tenant: gunakan `Rule::exists('departments','id')->where('company_id', TenantContext::companyIdForNewRecords())` bila tabel punya `company_id` (**VERIFIKASI**; kalau tidak, validasi manual di `after()` lewat `Department::whereIn(...)->count()`).

**Controller:** ubah `AnnouncementController@store/update` — simpan status, sync pivot, simpan `attachment_name/size`; `status=published` → panggil publisher; `draft` → jangan kirim. Route baru (di `routes/web.php`, dalam grup yang sama dengan `announcements.*`): tidak ada route baru untuk G51 selain G52.
**Policy:** `AnnouncementPolicy::manage` **tetap** (tidak diubah). `Gate::authorize('manage', Announcement::class)` seperti kode sekarang.
**Konfirmasi baca (mobile):** `POST /api/v1/announcements/{id}/acknowledge` (route `api` di grup `auth:sanctum`, `->middleware('idempotent')`, controller `AnnouncementApiController@acknowledge`): hanya bila `require_read_confirmation`; set `announcement_reads.acknowledged_at=now()` (buat baris read bila belum ada). 404 bila pengumuman tenant lain atau bukan target pengguna. Respons: `{success:true,message:"OK",data:{id:"12",acknowledged_at:"2026-11-26T03:10:00+00:00"}}`.
**JSON `GET /api/v1/announcements`** — tambah field: `requires_confirmation` (bool), `acknowledged_at` (ISO|null), `attachment_name`, `attachment_size`. Field lama tidak berubah.
**Terjemahan:** `lang/en.json` (kunci Indonesia): "Draf", "Terjadwal", "Terbit", "Jadwal terbit harus di masa depan.", "Pengumuman dijadwalkan.", "Kirim notifikasi push", "Wajib konfirmasi baca", "Konfirmasi dibaca".
**Test** `tests/Feature/AnnouncementSchedulingTest.php`: (1) buat `scheduled` → tidak terlihat di API; jalankan `Artisan::call('announcements:publish-scheduled')` setelah `travel` → terbit & notifikasi tercipta; (2) target departemen: karyawan dept lain tidak melihatnya; (3) lampiran 10241 KB ditolak (422); (4) `acknowledge` sukses & idempoten; (5) **cross-tenant**: admin perusahaan B tidak bisa `edit/update` pengumuman A (404 karena scope) dan tidak bisa menarget departemen A (422); (6) role `employee` memanggil `announcements.store` → 403.
**UI:** F8d (W-PRS-01/02), F4/F3 (daftar pengumuman mobile — field baru).

### 6.3 G52 · Statistik baca, belum-baca, pengingat

**Tanpa migrasi** (memakai `announcement_reads`, `acknowledged_at` dari 6.2).
**Service `AnnouncementReadStatsService`** (`app/Services/`): `forAnnouncement(Announcement $a): array` →
```json
{"total_recipients":120,"read":87,"acknowledged":60,"read_percent":72.5,
 "by_department":[{"department_id":3,"name":"Operations","recipients":40,"read":31}],
 "unread":[{"user_id":9,"employee_id":5,"name":"Budi Santoso","department":"Operations"}]}
```
Penerima = karyawan aktif yang lolos `forEmployee` (6.2). Persentase memakai pembagian integer aman (`$total>0`); bukan uang.
**Route (web):** `GET /announcements/{announcement}/stats` name `announcements.stats` → `AnnouncementController@stats` (view `announcements.stats` — **BARU**, dibuat oleh F8d; FB-5 cukup mengembalikan JSON bila `expectsJson()`, selain itu view bila ada; **VERIFIKASI** dengan F8d bahwa tidak ada route `announcements.show` — jangan membuatnya). `POST /announcements/{announcement}/remind` name `announcements.remind` → `AnnouncementController@remind`: kirim notifikasi in-app + push ke yang belum baca (maks 1 kali per 24 jam per pengumuman: simpan `last_reminded_at` `timestamp` nullable di `announcements`, tambahkan di migrasi `…100000`). Middleware: grup yang sama dengan `announcements.edit` (`Gate::authorize('manage', Announcement::class)`).
**Audit:** `AuditLog::create(action:'announcement_reminder_sent', entity_type:Announcement::class, entity_id:$a->id, new_values:['recipients'=>N])`; tambah label di `lang/{id,en}/audit_logs.php`.
**Test** `AnnouncementReadStatsTest`: angka benar; remind ke yang belum baca saja; remind kedua dalam 24 jam → 429/flash error; cross-tenant 404; `employee` 403.
**UI:** F8d (W-PRS-03 — dibuat sebagai panel/drawer di daftar, bukan halaman detail).

### 6.4 G53 · Folder, kuota, akses, versi

**Migrasi `…100300_create_shared_file_folders_table`:** `id`, `company_id` FK `companies` cascade (index), `parent_id` nullable FK self nullOnDelete, `name` string(120), `created_by` FK users nullOnDelete, timestamps; unique `(company_id,parent_id,name)`.
**Migrasi `…100400_add_folder_access_and_acknowledgement_to_shared_files_table`:** `folder_id` nullable FK `shared_file_folders` nullOnDelete; `access_scope` string(20) default `recipients` (`recipients|company|departments|roles`); `access_department_ids` json nullable; `access_roles` json nullable; `requires_acknowledgement` boolean default false; `current_version` unsignedSmallInteger default 1. (Perilaku lama = `recipients`.)
**Migrasi `…100500_create_shared_file_versions_table`:** `id`, `company_id` (index, cascade), `shared_file_id` FK cascade, `version` unsignedSmallInteger, `storage_path`, `size` unsignedBigInteger, `mime_type` string nullable, `uploaded_by` FK users nullOnDelete, `note` string(255) nullable, timestamps; unique `(shared_file_id,version)`. Backfill: satu baris versi 1 per `shared_files` yang ada.
**Migrasi `…100700_add_storage_quota_to_companies_table`:** `companies.storage_quota_mb` `unsignedInteger` default `1024`.
**Model:** `SharedFileFolder` (`BelongsToCompany`, relasi `parent/children/files`), `SharedFileVersion` (`BelongsToCompany`), `SharedFile` tambah relasi `folder()`, `versions()`, fillable & casts (`access_department_ids`/`access_roles` `array`, `requires_acknowledgement` bool).
**Service `SharedFileStorageService`:** `usedBytes(?int $companyId): int` = `SharedFileVersion::withoutCompanyScope()->where('company_id',$id)->sum('size')`; `quotaBytes(Company $c): int` = `$c->storage_quota_mb * 1048576` (integer, bukan float); `assertWithinQuota(Company $c, int $incoming): void` → lempar `ValidationException` pesan `__('Kuota penyimpanan perusahaan terlampaui.')`; `summary()` → `{used_bytes,quota_bytes,percent}`. `addVersion(SharedFile $f, UploadedFile $file, User $by, ?string $note)`: simpan file ke disk yang sama dengan upload lama (lihat `SharedFileController@store`), naikkan `current_version`, buat `SharedFileVersion`, update `storage_path/size/mime_type` pada `shared_files` (agar download lama tetap jalan).
**Akses:** tambahkan method `SharedFilePolicy::viewByAccessScope(User,SharedFile)`; ubah `Api\SharedFileApiController::visibleFilesQuery()` supaya juga memuat file dengan `access_scope='company'` (semua karyawan perusahaan), `departments` (departemen karyawan ∈ `access_department_ids`), `roles` (`role.name` ∈ `access_roles`). `taiwan_account` tetap baca-saja (jangan ubah `denyReadOnly`).
**Controller web (`SharedFileController`):** `store/update` terima `folder_id`, `access_scope`, `access_department_ids[]`, `access_roles[]`, `requires_acknowledgement`; panggil `assertWithinQuota`. Route baru di `routes/web.php` dalam grup `permission:manage_shared_files`:
- `POST /shared-files/folders` name `shared-files.folders.store` → `SharedFileController@storeFolder` (`name` required max 120, `parent_id` nullable exists)
- `POST /shared-files/{sharedFile}/versions` name `shared-files.versions.store` → `@storeVersion` (`file` required max 20480 mimes seperti store, `note` nullable max 255)
- `GET /shared-files/{sharedFile}/versions/{version}/download` name `shared-files.versions.download` → `@downloadVersion` (policy `download`).
**StoreSharedFileRequest** (BARU): aturan lama (`file` required max 20480 `mimes:pdf,xlsx,xls,doc,docx,csv,png,jpg,jpeg`, `name` max 255, `category` max 100) + `'folder_id'=>['nullable','integer','exists:shared_file_folders,id']`, `'access_scope'=>['required','in:recipients,company,departments,roles']`, `'access_department_ids'=>['required_if:access_scope,departments','array']`, `'access_roles'=>['required_if:access_scope,roles','array']`, `'access_roles.*'=>['in:employee,manager_hrd,company_admin,rd_leader,ceo,taiwan_account']` (**VERIFIKASI** daftar peran dari tabel `roles`), `'requires_acknowledgement'=>['boolean']`.
**Pratinjau PDF:** tanpa backend baru — `shared-files.download` dilayani `Content-Disposition: inline` bila query `?inline=1` dan `mime_type=application/pdf` (ubah `SharedFileController@download`). Hanya PDF.
**Test** `SharedFileFolderQuotaTest`: kuota terlampaui → 422; versi baru menaikkan `current_version` & dapat diunduh; akses `departments` hanya untuk karyawan dept itu; **cross-tenant** (folder/file A tidak terlihat/terunduh dari B → 404); `employee` `POST shared-files.folders.store` → 403.
**UI:** F8d (W-PRS-04/05/06).

### 6.5 G12 · Dokumen wajib diakui + log pengakuan (mobile)

**Migrasi `…100600_create_shared_file_acknowledgements_table`:** `id`, `company_id` FK cascade (index), `shared_file_id` FK cascade, `version` unsignedSmallInteger, `user_id` FK users cascade, `employee_id` nullable FK employees nullOnDelete, `acknowledged_at` timestamp, `ip_address` string(45) nullable, timestamps; **unique `(shared_file_id,version,user_id)`**.
**Model** `SharedFileAcknowledgement` (`BelongsToCompany`). `SharedFile::acknowledgements(): HasMany`.
**Service `SharedFileAcknowledgementService`:** `acknowledge(SharedFile $f, User $u, ?string $ip): SharedFileAcknowledgement` — `firstOrCreate` per `(file, current_version, user)`; wajib lolos `SharedFilePolicy::view`; tolak bila `requires_acknowledgement=false` (422 `code: not_required`); catat `AuditLog` action `shared_file_acknowledged`. `statusFor(SharedFile,User): 'not_required'|'pending'|'acknowledged'`. `pendingUsers(SharedFile): Collection` untuk halaman web.
**Route API** (`routes/api.php`, grup `auth:sanctum`): `POST /shared-files/{id}/acknowledge` → `SharedFileApiController@acknowledge`, `->middleware('idempotent')`. Respons sukses:
```json
{"success":true,"message":"Dokumen telah diakui.","data":{"id":7,"version":2,"acknowledged_at":"2026-11-26T03:10:00+00:00"}}
```
Error: 404 (file bukan milik/ tidak terlihat oleh user — pakai `visibleFilesQuery`), 422 `{"success":false,"message":"...","code":"not_required"}`.
**JSON `GET /api/v1/shared-files`** — tambah per item: `requires_acknowledgement` (bool), `acknowledgement_status` (`not_required|pending|acknowledged`), `acknowledged_at` (ISO|null), `version` (int), `folder` (string|null). Field lama tetap.
**Web:** `GET /shared-files/{sharedFile}` (`shared-files.show`, ada) menampilkan daftar pengakuan: kirim `acknowledged`, `pending` ke view; `POST /shared-files/{sharedFile}/remind-acknowledgement` name `shared-files.remind` (`manage_shared_files`) → notifikasi in-app + push ke `pendingUsers`.
**Test** `SharedFileAcknowledgementTest` (`tests/Feature/Api/`): sukses & idempoten (dua kali → 1 baris); versi baru mereset status ke `pending`; user tanpa akses → 404; **cross-tenant** 404; `taiwan_account` boleh `acknowledge`? **TIDAK** (read-only) → 403 — **VERIFIKASI** dengan pemilik bila perlu; web `remind` oleh `employee` → 403.
**UI:** F4 (M-45/46), F8d (W-PRS-06).

### 6.6 G54 · Laporan: ekspor terakhir, terjadwal, PDF konsisten, gabungan

**Migrasi `…100900_create_report_exports_table`:** `id`, `company_id` FK cascade (index), `user_id` FK users cascade, `report_type` string(40), `format` string(10) (`csv|xlsx|pdf`), `filters` json nullable, `status` string(20) default `done` (`queued|done|failed`), `file_path` string nullable, `row_count` unsignedInteger nullable, `completed_at` timestamp nullable, timestamps; index `(company_id,report_type,created_at)`.
**Migrasi `…100800_create_scheduled_reports_table`:** `id`, `company_id` FK cascade (index), `created_by` FK users cascade, `report_type` string(40), `format` string(10), `frequency` string(10) (`weekly|monthly`), `day_of_week` unsignedTinyInteger nullable (1–7), `day_of_month` unsignedTinyInteger nullable (1–28), `send_time` string(5) default `07:00`, `recipients` json (daftar email), `filters` json nullable, `is_active` boolean default true, `last_sent_at` timestamp nullable, timestamps.
**Model:** `ReportExport`, `ScheduledReport` (keduanya `BelongsToCompany`, casts json/array/datetime).
**Ekspor terakhir:** di `app/Services/Reports/ReportExporter.php::download()` (sesudah audit `report_exported`) buat baris `ReportExport` (`status=done`). `ReportController@index` (route `reports.index`) mengirim `lastExports` = `ReportExport::query()->latest()->get()->unique('report_type')` ke view (tanpa N+1).
**Service `ScheduledReportService`:** `dueReports(Carbon $now): Collection`; `run(ScheduledReport $r): void` — bangun query via `ReportQueryBuilder` + `ReportFilters` (**VERIFIKASI** cara membuat `ReportFilters` tanpa `Request`: `ReportFilters::forAttendances(Request)` menerima Request → buat `Request::create('/', 'GET', $r->filters)`), hasilkan file ke `storage/app/reports/{company_id}/…`, kirim `ScheduledReportMail` ke `recipients`, set `last_sent_at`, tulis `AuditLog` `scheduled_report_sent` (`user_id = null` → baris sistem, G55). Hanya laporan `attendances,leaves,overtimes,payrolls,reimbursements,turnover,payroll_overtime`; **tidak** `audit_logs`.
**Command** `reports:send-scheduled` (`SendScheduledReports.php`) tiap 15 menit di `routes/console.php`:
```php
Schedule::command('reports:send-scheduled')->everyFifteenMinutes()->withoutOverlapping();
```
**Route (web)** di grup `role:super_admin,company_admin,manager_hrd` + `permission:export_reports`: `GET /reports/schedules` name `reports.schedules.index`; `POST /reports/schedules` name `reports.schedules.store`; `DELETE /reports/schedules/{scheduledReport}` name `reports.schedules.destroy`; `POST /reports/schedules/{scheduledReport}/toggle` name `reports.schedules.toggle`. Controller baru `app/Http/Controllers/ScheduledReportController.php` (BARU — tambahkan ke §4 bila dibuat; bila tidak ingin controller baru, taruh di `ReportController`).
**StoreScheduledReportRequest:** `report_type` in daftar di atas; `format` in `csv,xlsx,pdf`; `frequency` in `weekly,monthly`; `day_of_week` required_if weekly integer 1–7; `day_of_month` required_if monthly integer 1–28; `send_time` regex `/^([01]\d|2[0-3]):[0-5]\d$/`; `recipients` array 1–10; `recipients.*` `email:rfc` **dan** domain boleh apa saja tetapi **wajib** pengguna terdaftar di perusahaan itu (`Rule::exists('users','email')->where('company_id', ...)`) — mencegah data keluar ke alamat luar (privasi).
**PDF konsisten:** semua laporan PDF memakai `ReportExporter` dan satu layout `resources/views/reports/pdf/_layout.blade.php` (BARU; header nama perusahaan, periode, tanggal cetak, nomor halaman). Pastikan 6 view `reports/pdf/*.blade.php` yang ada `@extends`/`@include` layout itu (**VERIFIKASI** nama file: `rtk ls web/resources/views/reports/pdf`).
**Laporan gabungan payroll+lembur:** route `GET /reports/payroll-overtime` name `reports.payroll-overtime` (`permission:view_reports`) + export `GET /reports/payroll-overtime/export` name `reports.payroll-overtime.export` (`export_reports`). Kueri: per karyawan per bulan `payrolls` JOIN agregat `overtimes` (status disetujui). Semua uang lewat `Money::add/sum`; total jam lembur integer menit. `CombinedPayrollOvertimeExport` (Maatwebsite) menerima `$records`. `taiwan_account` **ditolak** (403) seperti `canExport`.
**Test** `ScheduledReportTest`: jadwal jatuh tempo mengirim `Mail::fake()` assertSent & `last_sent_at` terisi; penerima di luar perusahaan → 422; **cross-tenant** (jadwal A tidak muncul/terhapus oleh admin B → 404); `employee` & `taiwan_account` → 403; `ReportExportRecordTest`: sesudah ekspor ada baris `report_exports`; `CombinedReportTest`: angka gabungan tepat (cek string bcmath `"1500000.00"`).
**UI:** F8d (W-PRS-07/08/10).

### 6.7 G55 · Audit log: "Mencurigakan", baris sistem, ekspor antre

**Tanpa migrasi tabel `audit_logs`** (jangan ubah skema; `AuditLog` sengaja tanpa `company_id`).
**Service `SuspiciousActivityDetector`** (`app/Services/`) — aturan **VERIFIKASI dengan pemilik** (nilai default, simpan di `config/security.php` BARU: `suspicious.failed_logins=5`, `suspicious.window_minutes=15`):
1. `failed_login_burst`: ≥ N aksi `login_failed` dari IP yang sama (atau akun yang sama) dalam `window_minutes`. (**VERIFIKASI**: pastikan `Auth/LoginController` mencatat `AuditLog` `login_failed` — `rtk grep -n "login_failed" web/app`; bila belum, tambahkan catatan audit di `LoginController@login` saat gagal **tanpa** menyimpan kata sandi, dan tanpa membedakan "email tidak ada" vs "sandi salah" pada pesan.)
2. `foreign_ip`: `login_success` dari IP yang belum pernah dipakai pengguna itu dalam 90 hari **dan** bukan rentang privat (`filter_var(..., FILTER_FLAG_NO_PRIV_RANGE|FILTER_FLAG_NO_RES_RANGE)`). Tanpa layanan GeoIP (tidak ada dependensi baru) — "IP asing" = IP baru.
Method: `scopeSuspicious(Builder $q): Builder` dan `isSuspicious(AuditLog $log): bool`. Disimpan sebagai **turunan** (query), bukan kolom.
**Controller `AuditLogController@index`:** query `category` menerima nilai baru `suspicious` (chip "Mencurigakan") dan `system` (baris tanpa `user_id`: penjadwal/command). Untuk `system`: **hanya `super_admin`** (selaras scope `AuditLog`: baris tanpa pelaku terlihat super_admin saja); non-super_admin yang meminta `category=system` mendapat hasil kosong, bukan error. Tambahkan flag `is_suspicious` & `is_system` ke tiap baris untuk Blade.
**Ekspor antre >90 hari:** di `ReportExportController@exportAuditLogs`: bila `date_to - date_from > 90` hari (atau rentang kosong) → buat `ReportExport(status=queued, report_type='audit_logs')`, `dispatch(new GenerateReportExportJob($export->id))`, kembalikan redirect back dengan flash `__('Ekspor sedang diproses. Anda akan diberi tahu saat selesai.')`. Job (BARU) membuat file di `storage/app/reports/{company_id}/audit_logs_{id}.xlsx`, set `status=done`, kirim `UserNotificationService::record(...)` dengan `url` ke route unduhan `GET /reports/exports/{reportExport}/download` name `reports.exports.download` (`BelongsToCompany` → 404 lintas tenant; hanya pembuat atau super_admin; policy inline `abort_unless`). Rentang ≤ 90 hari tetap sinkron seperti sekarang.
**Test** `AuditSuspiciousTest`: 5 `login_failed` → muncul di `category=suspicious`; IP privat tidak ditandai; `category=system` hanya terlihat super_admin; ekspor > 90 hari men-dispatch job (`Queue::fake()`); unduhan milik tenant lain → 404; `employee` `audit-logs.index` → 403.
**UI:** F8d (W-PRS-11/12).

### 6.8 G56 · Notifikasi: "sudah diputuskan oleh …" + pengelompokan waktu (TANPA Setujui langsung)

> **TOLAK (jangan dibangun):** endpoint/aksi yang menyetujui dari notifikasi (mis. `POST /notifications/{id}/approve`). Notifikasi hanya menaut ke detail pengajuan.

**Migrasi `…101000_add_decision_fields_to_user_notifications_table`:** `related_type` string(60) nullable, `related_id` unsignedBigInteger nullable, `decided_at` timestamp nullable, `decided_by_name` string(120) nullable, `decision` string(20) nullable (`approved|rejected`); index `(related_type,related_id)`. (`user_notifications` **tidak** punya `company_id`; tenant diturunkan lewat `user_id` — **jangan** menambah trait `BelongsToCompany`; query selalu `where('user_id', $user->id)`.)
**Service:** `UserNotificationService::record()` — izinkan `$options['related']=['type'=>..., 'id'=>...]` untuk mengisi `related_type/related_id`. Method baru `markDecided(string $relatedType, int $relatedId, User $decider, string $decision): int` — update semua notifikasi dengan `related_*` itu: `decided_at=now()`, `decided_by_name=$decider->name`, `decision`; mengembalikan jumlah baris. **Dipanggil** dari service keputusan FB-3a/FB-3b (`LeaveApprovalService`, `OvertimeApprovalService`, `ReimbursementApprovalService`, atau titik terpusat yang dibuat FB-3a — **VERIFIKASI** nama method keputusan sesudah FB-3a selesai) tepat setelah keputusan berhasil. Notifikasi permintaan persetujuan yang dibuat `ApprovalPushService`/`UserNotificationService` harus mengisi `related`.
**Pengelompokan waktu:** `NotificationController::pageData()` mengelompokkan di server: `group` ∈ `today|yesterday|this_week|older` berdasarkan `created_at` zona waktu pengguna (zona `config('app.timezone')`; zona Taipei untuk taiwan_account — **VERIFIKASI** FB-6c G76). Tambah field `group` ke setiap item JSON di `NotificationController@index` (JSON) dan `Api\NotificationApiController@index`.
**JSON item notifikasi (web & API)** — field baru, lama tidak berubah:
```json
{"id":55,"type":"approval_request","title":"…","message":"…","url":"…","read_at":null,
 "group":"today","related":{"type":"leave","id":12},
 "decision":{"state":"approved","by":"Rina GM","at":"2026-11-26T03:10:00+00:00"}}
```
`decision` = `null` bila belum diputuskan. **Privasi:** `by` = nama pemutus perusahaan yang sama (sudah satu tenant); jangan menyertakan alasan penolakan di notifikasi penerima lain.
**Route:** tidak ada route baru.
**Test** `NotificationDecisionTest`: sesudah GM menyetujui cuti, semua notifikasi terkait (milik Management lain) berisi `decision.state=approved`; pengelompokan `today/yesterday` benar dengan `Carbon::setTestNow`; **tidak ada** route `notifications.approve` (`assertFalse(Route::has('notifications.approve'))`); pengguna A tidak bisa menandai notifikasi pengguna B (`notifications.mark-read` dengan id orang lain → tidak berubah / 404); cross-tenant: keputusan di tenant A tidak mengubah notifikasi user tenant B.
**UI:** F8d (W-PRS-13), F6 (A-xx notifikasi approver).

## 7. Potongan kode (acuan; sesuaikan dengan kode nyata)

`app/Support/DataMasker.php`:
```php
<?php

namespace App\Support;

use App\Models\User;

final class DataMasker
{
    public static function forRole(?User $user): bool
    {
        return $user?->role?->name === 'taiwan_account';
    }

    public static function tail(?string $value, int $visible = 4): ?string
    {
        if ($value === null || $value === '') {
            return $value;
        }
        $len = mb_strlen($value);
        if ($len <= $visible) {
            return str_repeat('•', $len);
        }

        return str_repeat('•', $len - $visible).mb_substr($value, -$visible);
    }

    public static function nik(?string $v): ?string { return self::tail($v); }

    public static function account(?string $v): ?string { return self::tail($v); }

    public static function address(?string $v): ?string
    {
        if ($v === null || $v === '') {
            return $v;
        }
        $parts = array_map('trim', explode(',', $v));

        return count($parts) > 1 ? end($parts) : '•••';
    }

    public static function name(?string $v): ?string
    {
        if ($v === null || trim($v) === '') {
            return $v;
        }
        $initials = array_map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)).'.', preg_split('/\s+/', trim($v)));

        return implode(' ', $initials);
    }
}
```
Pemakaian di `ReportController@turnover` (sebelum `view()`):
```php
if (DataMasker::forRole($request->user())) {
    $employees->getCollection()->transform(function ($e) {
        $e->name = DataMasker::name($e->name);
        $e->exit_reason = null; // VERIFIKASI nama kolom
        return $e;
    });
}
```
Perhatian: jangan `->save()` model yang namanya sudah disamarkan.

Quota check (G53):
```php
$quota = app(SharedFileStorageService::class);
$quota->assertWithinQuota($company, (int) $request->file('file')->getSize());
```

## 8. Cek lulus

Dari `C:\PROJECT\External\System HR\web`:
```bash
php artisan migrate:fresh --seed        # migrasi baru jalan bersih; lalu php artisan migrate:rollback --step=11 harus berhasil (down())
vendor/bin/pint --test
vendor/bin/phpstan analyse --memory-limit=2G --no-progress
php artisan test --compact
php scripts/check-translations.php lang/en.json app resources/views
php artisan schedule:list               # tampil announcements:publish-scheduled dan reports:send-scheduled
php artisan route:list --name=announcements   # ada .stats dan .remind
php artisan route:list --name=notifications   # TIDAK ada route approve
```
Cek manual: setiap test di §6 ada dan hijau; tiap gap punya test sukses + lintas-tenant + peran-dilarang; `rtk grep -rn "float" web/app/Services/SharedFileStorageService.php web/app/Exports/CombinedPayrollOvertimeExport.php` tidak menemukan float untuk uang.

## 9. Commit

Satu commit per langkah (§5), bahasa Inggris, **tanpa** `Co-Authored-By`, **tanpa** push:
```
feat(security): add DataMasker and mask turnover for central accounts
feat(announcements): status, scheduling, targeting, push and read confirmation
feat(announcements): read stats and unread reminders
feat(documents): folders, storage quota, access scopes and versions
feat(documents): mandatory acknowledgement with mobile endpoint
feat(reports): export history, scheduled reports and combined payroll-overtime
feat(audit): suspicious category, system rows and queued exports
feat(notifications): decision state and time grouping
```

## 10. Pitfalls

1. **Tenant:** tabel baru wajib `company_id` + trait `BelongsToCompany`. Command/job berjalan tanpa pengguna login → `TenantContext::currentCompanyId()` = `null` (tidak ter-scope). Selalu paksa tenant per iterasi atau filter `company_id` manual; jangan memproses semua tenant dengan satu scope kosong lalu mengirim ke penerima tenant lain.
2. `user_notifications` dan `audit_logs` **tidak** punya `company_id`; jangan menambahkannya sembarangan (skema dipakai fitur lain). Isolasi lewat `user_id`.
3. `Announcement` tidak punya route `show`; jangan membuat halaman detail (F8d menyatakannya). Statistik = panel di daftar.
4. Scope `published()` berubah (kini memeriksa `status`) → perbarui test lama `AnnouncementManagementTest`/`AnnouncementReadReceiptTest` bila membuat pengumuman tanpa `status` (default migrasi `published` untuk baris lama; untuk `factory`/`create` baru pastikan default kolom `published` sehingga test lama tetap hijau). Sebut di laporan.
5. Backfill migrasi harus idempotent (`Schema::hasColumn`) dan `down()` menghapus tabel pivot lebih dulu.
6. Kuota: hitung dari `shared_file_versions.size` (semua versi), bukan hanya `shared_files.size`. Jangan menghapus file fisik versi lama saat `update`.
7. `taiwan_account` **read-only** di dokumen & laporan; jangan beri akses tulis lewat `access_scope`. `SharedFilePolicy::denyReadOnly` jangan dilonggarkan.
8. Notifikasi **tidak boleh** memuat nominal gaji/slip atau alasan penolakan ke pihak lain. Pesan push mengikuti preferensi "sembunyikan isi" (G13, FB-1).
9. Jangan menambah dependensi composer (GeoIP, dll). "IP asing" = IP baru bagi akun itu (aturan sederhana; **VERIFIKASI** pemilik).
10. Penerima laporan terjadwal dibatasi ke pengguna perusahaan sendiri — jangan longgarkan (kebocoran data).
11. **VERIFIKASI ringkas (jangan menebak):** nama kolom keputusan approver (FB-3a); kolom alasan keluar (FB-2b G25); `TenantContext` method paksa-tenant; metode push yang tersedia; daftar peran valid untuk `access_roles`; nilai ambang audit mencurigakan; apakah `taiwan_account` boleh `acknowledge` dokumen.
