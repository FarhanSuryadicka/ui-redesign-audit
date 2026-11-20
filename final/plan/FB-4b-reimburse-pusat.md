# FB-4b · Backend — Reimburse & pengajuan ke pusat (G47, G48, G49)

> Baca dulu `00-aturan-dan-cara-kerja.md` dan `FB-00-triase-gap.md` (**§3 aturan umum, §4 sub-item yang tidak dibangun**). Dokumen ini hanya menyentuh `web\`.
> Gap: **G47** reimburse lanjutan · **G48** requisition TW-REQ · **G49** daftar pusat IDR+NTD + SLA. Semuanya **BANGUN**. Sub-item **TOLAK** G47: "aksi massal setuju" — **jangan dibuat**.
> Hasil dipakai: F4 (mobile pengajuan), F8c (W-KEU-12…15), F8g (W-TW-03/04/05), dan FB-6c (G77/G78/G80 memakai kurs dari fase ini).

---

## 1. Tujuan

1. **G47** — reimburse punya kategori, umur (hari sejak diajukan), bukti terstruktur (jenis + nama asli + keterangan, terkait baris item), aksi **Minta revisi** (status `needs_revision` + catatan + pemohon mengajukan ulang), dan `Tandai dibayar` tetap lewat aturan yang ada.
2. **G48** — nomor formulir `TW-REQ-YYYY-NNNN` otomatis per perusahaan per tahun (aman dari balapan), penanda "ditolak di tahap X" untuk baris tanda tangan merah, dan cetak requisition dalam **EN / ID** (parameter `lang`).
3. **G49** — tabel kurs `exchange_rates` + `ExchangeRateService`; daftar & detail pengajuan pusat menampilkan **IDR + NTD** (NTD = TWD), kurs acuan, umur SLA 5/7 hari, dan pengingat terjadwal.

Keputusan pemilik yang tetap berlaku (FB-00 §3.1): pengajuan pusat 4 tahap **hanya bila toggle perusahaan aktif** (G2, FB-3a); reimburse lokal **satu keputusan** GM/Asisten GM/Management; **tanpa setujui massal**; teks pengguna "Tahap N", bukan "Tier N".

## 2. Prasyarat

- FB-1 selesai (tabel `users.locale` sudah ada; bahasa hanya ID & EN).
- FB-3a selesai: kolom/metode toggle perusahaan alur pusat. **VERIFIKASI nama persisnya** — baca `FB-3a-persetujuan-inti.md`. Fase ini memakai nama `Company::isCentralRequestEnabledFor(?int $companyId): bool` (BARU di FB-3a). Bila namanya berbeda, pakai nama di FB-3a dan perbaiki dokumen ini.
- FB-4a selesai (konvensi periode `YYYY-MM`; `PayrollPeriodResolver` boleh dipakai ulang).
- `git -C web status` bersih, branch `redesign/ui-v2`. Gate hijau sebelum mulai.

## 3. File wajib dibaca

| File | Untuk apa |
|---|---|
| `web/app/Models/Reimbursement.php` | fillable, casts (`amount_twd` integer), status label/pill, nomor `REQ-/RMB-` otomatis |
| `web/app/Http/Controllers/ReimbursementController.php` | `index/show/approve/reject/approveTier1..3/disburseTier4/printRequisition/markSent/markPaid/pdf` |
| `web/app/Http/Controllers/Api/ReimbursementApiController.php` | `index/store/show/cancel`, `formatReimbursementDto()` (statik) |
| `web/app/Services/ReimbursementApprovalService.php` | `approve/reject/disburseTaiwan`, `logAudit`, `notifyEmployee`, `notifyNextApprovers`, `notifyNewSubmission` |
| `web/app/Services/ApprovalAuthorizationService.php` | `reimbursementApprovalDenialReason()` (baris 78–150) |
| `web/app/Policies/ReimbursementPolicy.php` | `viewAny`, `approve`, `approveTier` |
| `web/database/migrations/2026_10_31_180000_create_reimbursements_tables.php`, `2026_11_14_180219_add_multi_tier_approval_to_reimbursements_table.php`, `2026_11_15_000001_add_taiwan_disbursement_fields_to_reimbursements_table.php` | skema sekarang |
| `web/resources/views/reimbursements/{index,show,print}.blade.php` | tampilan (print = halaman HTML cetak browser, **bukan** dompdf) |
| `web/app/Exports/ReimbursementExport.php`, `web/tests/Feature/ReimbursementManagementTest.php`, `ReimbursementFourTierApprovalTest.php`, `ReimbursementReportTest.php` | ekspor & pola tes |
| `web/app/Support/Money.php` | bcmath (`mul`, `round`, `compare`) |
| `web/app/Services/UserNotificationService.php` | `record($user,$sourceKey,$type,$title,$message,$options)` |
| `web/routes/console.php` | pola `Schedule::command(...)` |
| `plan/F8c-web-keuangan.md` (W-KEU-12…15), `plan/F8g-web-taiwan.md` (W-TW-03/04/05), `plan/F4-mobile-layanan.md` | kebutuhan layar |

Fakta kode yang sudah dicek (jangan diasumsikan lain):
- `reimbursements.status` dibuat sebagai `enum` (pending/approved/rejected/sent_to_central/paid/cancelled), tetapi kode menulis `pending_lead/pending_gm/pending_ceo/pending_taiwan`. Tidak ada migrasi yang melonggarkan enum itu → **VERIFIKASI** di DB produksi (MySQL menolak nilai di luar enum). Langkah 1 membuat kolom `string(30)` supaya aman.
- Tabel sudah punya `company_id` (migrasi `2026_11_11_090000`), model memakai `BelongsToCompany` + `DepartmentScope`.
- Cetak requisition = `ReimbursementController::pdf()` → `view('reimbursements.print')` (HTML). dompdf (`barryvdh/laravel-dompdf`) ada di `composer.json` tetapi **tidak** dipakai di sini. Cetak lewat browser. **Jangan** pindah ke dompdf — **VERIFIKASI** bila pemilik ingin file PDF server-side.
- Pengajuan pusat hanya boleh dari perusahaan internal (`Company::isInternalCompany()`, kode `PTI`) di `ReimbursementApiController::store`. Fase ini **mengganti** cek itu dengan `Company::isCentralRequestEnabledFor($companyId)` — tetapi **hanya bila FB-3a belum melakukannya**; jangan dobel.
- "Finance" **tidak ada** sebagai peran. `markPaid` memakai `Gate::authorize('approve', Reimbursement::class)` = GM, CEO, R&D Leader, Taiwan, super_admin, atau permission `approve_reimbursements`. **VERIFIKASI** pemilik: siapa "Finance" di mockup W-KEU-13 (default: pemegang `approve_reimbursements` = manager_hrd/company_admin; jangan membuat peran baru).

## 4. File boleh diubah / dibuat

| Path | Status |
|---|---|
| `web/database/migrations/2026_11_25_100001_create_exchange_rates_table.php` | BARU |
| `web/database/migrations/2026_11_25_100002_extend_reimbursements_for_fb4b.php` | BARU |
| `web/database/migrations/2026_11_25_100003_create_requisition_sequences_table.php` | BARU |
| `web/app/Models/ExchangeRate.php` | BARU |
| `web/app/Models/RequisitionSequence.php` | BARU |
| `web/app/Services/ExchangeRateService.php` | BARU |
| `web/app/Services/RequisitionNumberService.php` | BARU |
| `web/app/Services/ReimbursementRevisionService.php` | BARU |
| `web/config/reimbursement.php` | BARU (kategori, SLA 5/7) |
| `web/app/Http/Controllers/ExchangeRateController.php` | BARU |
| `web/app/Http/Requests/Reimbursement/RequestRevisionRequest.php`, `ResubmitReimbursementRequest.php`, `StoreExchangeRateRequest.php` | BARU (folder `Reimbursement` BARU) |
| `web/app/Console/Commands/SendReimbursementSlaReminders.php` | BARU |
| `web/app/Models/Reimbursement.php`, `ReimbursementItem.php`, `ReimbursementAttachment.php` | ubah (fillable/casts/relasi/accessor) |
| `web/app/Http/Controllers/ReimbursementController.php` | ubah (index filter, show data, `requestRevision`, `printRequisition` lang) |
| `web/app/Http/Controllers/Api/ReimbursementApiController.php` | ubah (`store` kategori+bukti, `resubmit`, DTO) |
| `web/app/Services/ReimbursementApprovalService.php` | ubah (set `rejected_at_tier`, nomor TW-REQ saat masuk tahap 4, bekukan kurs saat `disburseTaiwan`) |
| `web/app/Policies/ReimbursementPolicy.php` | ubah (`requestRevision`) |
| `web/app/Exports/ReimbursementExport.php` | ubah (kolom kategori, umur, NTD, kurs) |
| `web/routes/web.php`, `web/routes/api.php`, `web/routes/console.php` | ubah |
| `web/resources/views/reimbursements/print.blade.php` | ubah **hanya** untuk nomor TW-REQ, baris merah, `lang` (UI F8c langkah 13 mengurus gaya) |
| `web/lang/en.json` | tambah kunci |
| `web/tests/Feature/ReimbursementRevisionTest.php`, `ExchangeRateTest.php`, `RequisitionNumberTest.php`, `ReimbursementSlaReminderTest.php`, `Api/ReimbursementResubmitApiTest.php` | BARU |

Jangan menyentuh: `mobile\`, `face-service\`, view lain, `ApprovalAuthorizationService` aturan tahap.

## 5. Langkah bernomor

1. **Migrasi skema** (spesifikasi §6.0, §6.2). Jalankan `php artisan migrate` di DB uji; jalankan `php artisan test --compact --filter=Reimbursement` — harus tetap hijau.
2. **Kurs** (G49 bagian 1): migrasi `exchange_rates`, model, `ExchangeRateService`, controller + route + view sederhana `settings/exchange-rates` (**halaman Blade BARU**, hanya tabel+form; gaya dikerjakan F8c). Test `ExchangeRateTest`.
3. **Nomor TW-REQ** (G48): migrasi counter, `RequisitionNumberService`, panggil dari `ReimbursementApprovalService` saat status masuk `pending_taiwan`. Test `RequisitionNumberTest`.
4. **Kategori + bukti terstruktur + umur** (G47): kolom, `config/reimbursement.php`, ubah `store` API + DTO + filter `index`. Test.
5. **Minta revisi + ajukan ulang** (G47): `ReimbursementRevisionService`, route web `reimbursements.request-revision`, route API `resubmit`, notifikasi. Test.
6. **Penanda ditolak & cetak ID/EN** (G48): `rejected_at_tier` di `reject()`, `lang` di cetak.
7. **IDR+NTD + SLA + pengingat** (G49): accessor `amount_twd_display`, kolom daftar, command + jadwal. Test.
8. **Ekspor**: tambah kolom `ReimbursementExport`; `ReimbursementReportTest` tetap hijau.
9. Terjemahan, Pint, PHPStan, seluruh gate (§8). Commit per langkah (§9).

## 6. Spesifikasi per gap

### 6.0 Skema bersama (dipakai G47/G48/G49)

**Tabel `exchange_rates`** (migrasi `2026_11_25_100001_create_exchange_rates_table.php`)

| Kolom | Tipe | Catatan |
|---|---|---|
| `id` | bigint | |
| `company_id` | foreignId nullable → `companies` `cascadeOnDelete` | **NULL = kurs platform (default semua tenant)**; terisi = kurs override milik tenant itu |
| `from_currency` | char(3) default `IDR` | |
| `to_currency` | char(3) default `TWD` | NTD = TWD |
| `period` | char(7) | `YYYY-MM`, contoh `2026-11` |
| `rate` | decimal(18,6) | **1 IDR = rate TWD** (contoh `0.002000`). Disimpan sebagai string bcmath; **dilarang float** |
| `source` | string(40) default `manual` | `manual` / `bank` / `taiwan_hq` |
| `set_by` | foreignId nullable → `users` `nullOnDelete` | |
| timestamps | | |
| Index | `unique(company_id, from_currency, to_currency, period)` + index `period` | Catatan: baris `company_id NULL` tidak dijaga unik oleh DB (NULL ≠ NULL di MySQL/SQLite) → unik dijaga di service dengan `updateOrCreate` di dalam `DB::transaction` |

**Keputusan desain (alasan):** kurs **per tenant dengan fallback platform**. Alasan: hanya tenant yang memakai alur pusat (PTI) perlu kurs; HRD tenant tahu kurs yang dipakai kantor pusatnya; super_admin menyediakan default supaya tenant baru tidak kosong. Model `ExchangeRate` **TIDAK** memakai `BelongsToCompany` (agar fallback `company_id NULL` terbaca); isolasi dilakukan di service/controller (lihat bawah). **VERIFIKASI** pemilik: boleh kurs per tenant, atau cukup platform saja (lebih sederhana)?

**Kolom tambahan `reimbursements`** (migrasi `2026_11_25_100002_extend_reimbursements_for_fb4b.php`; bungkus `Schema::hasColumn`)

| Kolom | Tipe | Untuk |
|---|---|---|
| `status` | **ubah** menjadi `string(30)` default `pending` (`->change()`; bila `doctrine/dbal` tidak ada, Laravel 13 mendukung native) | semua; **VERIFIKASI** lihat §3 |
| `category` | string(30) nullable, index | G47 |
| `revision_note` | text nullable | G47 |
| `revision_requested_by` | foreignId nullable → users `nullOnDelete` | G47 |
| `revision_requested_at` | timestamp nullable | G47 |
| `revision_count` | unsignedTinyInteger default 0 | G47 |
| `resubmitted_at` | timestamp nullable | G47 |
| `requisition_number` | string(30) nullable | G48 `TW-REQ-2026-0001` |
| `rejected_at_tier` | unsignedTinyInteger nullable | G48 (1–4, diisi saat ditolak) |
| `exchange_rate` | decimal(18,6) nullable | G49 kurs **beku** saat dicairkan |
| `exchange_rate_period` | char(7) nullable | G49 |
| `sla_reminded_at` | timestamp nullable | G49 |
| Index | `unique(company_id, requisition_number)` (nullable boleh ganda), index `(type, status, created_at)` | |

`reimbursement_attachments` tambah: `kind` string(20) default `receipt` (`receipt|invoice|quotation|other`), `original_name` string nullable, `note` string(255) nullable, `item_id` foreignId nullable → `reimbursement_items` `nullOnDelete`.

**Tabel `requisition_sequences`** (migrasi `2026_11_25_100003_…`): `id`, `company_id` foreignId `cascadeOnDelete`, `year` unsignedSmallInteger, `last_number` unsignedInteger default 0, timestamps, `unique(company_id, year)`.

**Konfigurasi `web/config/reimbursement.php`** (BARU):
```php
<?php
return [
    // kunci => label (label lewat __() di view). Urutan = urutan dropdown.
    'categories' => ['transport', 'meals', 'lodging', 'equipment', 'office_supplies', 'training', 'communication', 'other'],
    // Umur pengajuan (hari) untuk badge SLA pengajuan pusat: >= warn kuning, >= breach merah.
    'sla_warn_days' => 5,
    'sla_breach_days' => 7,
    // Status yang masih "menunggu" (dihitung umurnya).
    'open_statuses' => ['pending', 'pending_lead', 'pending_gm', 'pending_ceo', 'pending_taiwan'],
];
```

### 6.1 G47 — Reimburse lanjutan

**Model** (`Reimbursement.php`): tambah ke `$fillable`/`casts` semua kolom baru (datetime untuk `*_at`, `revision_count` integer; `exchange_rate` **string**, bukan `float`/`decimal:6` cast ke float — pakai cast `'string'`). Tambah:
- accessor `age_days` (int): `$this->created_at->diffInDays(now())` bila `status` ∈ `config('reimbursement.open_statuses')`, selain itu umur sampai `decided_at ?? paid_at ?? updated_at`.
- accessor `category_label` → `__('reimbursement.category.'.$this->category)` memakai kunci `lang/en.json`: "Transportasi", "Makan & jamuan", "Akomodasi", "Peralatan", "Alat tulis kantor", "Pelatihan", "Komunikasi", "Lainnya".
- status `needs_revision`: tambahkan ke `getStatusLabelAttribute` (`__('Perlu revisi')`) dan `getStatusPillAttribute` (`'wr'`).
- `ReimbursementAttachment`: relasi `item()`; fillable `kind, original_name, note, item_id`.

**Aturan bisnis:**
1. `store` API (`POST /api/v1/reimbursements`): tambah aturan `category` (`required_if:type,reimburse`, `in:` kunci config), `attachments.*` tetap `file|mimes:jpeg,png,jpg,pdf,webp|max:5120`, `attachment_meta` (opsional array sejajar `attachments`): `attachment_meta.*.kind` `in:receipt,invoice,quotation,other`, `attachment_meta.*.note` `nullable|string|max:255`, `attachment_meta.*.item_index` `nullable|integer|min:0` (indeks baris item). Simpan `original_name = $file->getClientOriginalName()`. Untuk `central_request` `category` opsional.
2. **Minta revisi** — `ReimbursementRevisionService::request(Reimbursement $r, User $actor, string $note, ?string $ip, ?string $ua): Reimbursement`:
   - Di dalam `DB::transaction` dengan `lockForUpdate()` pada baris.
   - Boleh hanya bila status ∈ `pending, pending_lead, pending_gm, pending_ceo` **dan** `ApprovalAuthorizationService::reimbursementApprovalDenialReason($actor, $r) === null` (orang yang berwenang pada tahap itu saja). Selain itu lempar `App\Exceptions\ApprovalDecisionException` (kelas sudah ada).
   - `pending_taiwan` **tidak** boleh minta revisi lewat fase ini (itu "Minta info" = G78, FB-6c).
   - Set `status='needs_revision'`, `revision_note`, `revision_requested_by/at`, `revision_count++`; **`current_tier` tidak diubah**, simpan tahap asal di `audit_logs.new_values.from_status`.
   - `AuditLog::create` aksi `reimbursement_revision_requested`; notifikasi ke pemohon: `UserNotificationService::record($employee->user, 'reimbursement:'.$r->id, 'reimbursement', __('Reimburse perlu direvisi'), __('Pengajuan :number: :note', [...]), ['screen'=>'Reimburse','id'=>(string)$r->id])` + push (pakai `notifyEmployee` yang ada). **VERIFIKASI** isi `$options` yang diterima `record()` sebelum memanggil (baca `UserNotificationService.php` baris 16–40).
3. **Ajukan ulang** — `ReimbursementRevisionService::resubmit(Reimbursement $r, Employee $e, array $data)`: hanya pemilik (`employee_id` sama) dan status `needs_revision`. Boleh mengganti `purpose`, `items`, menambah `attachments`. Hitung ulang `total_amount` **di server** dengan `Money` (jumlah `quantity * unit_price`, `Money::toRupiah`). Status kembali: lokal → `pending`; pusat → `pending_lead` dan `current_tier=1` (alur ulang dari awal). `resubmitted_at=now()`. Audit `reimbursement_resubmitted`; `notifyNewSubmission`.
4. **Batal** boleh pula dari `needs_revision` (ubah daftar status di `ReimbursementApiController::cancel`: `['pending','pending_lead','needs_revision']`).
5. **Tandai dibayar** (`reimbursements.mark-paid`, sudah ada): **tidak diubah** aturannya; hanya pastikan `show.blade.php` menampilkan tombol bila `Gate::allows('approve', Reimbursement::class)` dan status `approved` (lokal). Lihat VERIFIKASI "Finance" di §3.
6. **Aksi massal setuju — TOLAK**: jangan membuat route/metode massal. Filter & ekspor boleh.

**Migrasi:** §6.0. **Service:** di atas. **Controller web** (`ReimbursementController`):
```php
public function requestRevision(RequestRevisionRequest $request, Reimbursement $reimbursement): RedirectResponse
{
    Gate::authorize('requestRevision', $reimbursement);
    try {
        $this->revisionService->request($reimbursement, $request->user(), $request->validated('revision_note'), $request->ip(), $request->userAgent());
    } catch (ApprovalDecisionException $e) {
        return back()->with('error', $e->getMessage());
    }
    return back()->with('success', __('Permintaan revisi dikirim ke pemohon.'));
}
```
(Inject `ReimbursementRevisionService $revisionService` ke konstruktor yang ada, baris 19.)

**Route web** (`web/routes/web.php`, di grup `auth,portal`, dekat baris 120):
`Route::post('/reimbursements/{reimbursement}/request-revision', [ReimbursementController::class,'requestRevision'])->name('reimbursements.request-revision');` — izin: Gate saja (tanpa middleware role, seperti rute approve lain).

**Route API** (`web/routes/api.php`, grup `auth:sanctum`, setelah `cancel`):
`Route::post('/reimbursements/{id}/resubmit', [ReimbursementApiController::class,'resubmit'])->middleware('idempotent');`

**FormRequest** `RequestRevisionRequest`: `authorize()` true (Gate di controller); `rules`: `revision_note` => `['required','string','min:5','max:500']`; pesan Indonesia lewat `__()`. `ResubmitReimbursementRequest`: `purpose` `sometimes|string|max:1000`, `items` `sometimes|array|min:1|max:10`, `items.*.description` `required_with:items|string|max:255`, `items.*.quantity` `nullable|numeric|min:1`, `items.*.unit_price` `required_with:items|numeric|min:1`, `attachments.*` seperti `store`, `revision_reply` `nullable|string|max:500`.

**Policy** (`ReimbursementPolicy`): tambah
```php
public function requestRevision(User $user, Reimbursement $reimbursement): Response
{
    return $this->approve($user, $reimbursement);   // yang berwenang memutus = yang boleh minta revisi
}
```
Tambahan: `Taiwan` ditolak (read-only di luar tahap 4) sudah ditangani `approve`.

**Respons JSON** — `formatReimbursementDto` ditambah (bentuk akhir `data`):
```json
{
  "id": 12, "number": "RMB-2026-012", "type": "reimburse", "status": "needs_revision",
  "status_label": "Perlu revisi", "category": "transport", "category_label": "Transportasi",
  "purpose": "…", "total_amount": 450000, "age_days": 3,
  "revision": {"note": "Lampirkan struk asli", "requested_at": "2026-11-26T09:10:00+07:00", "requested_by_name": "Rina", "count": 1},
  "attachments": [{"id": 5, "kind": "receipt", "original_name": "struk.jpg", "note": null, "item_index": 0, "url": "…", "mime": "image/jpeg", "size": 120394}],
  "items": [ … field lama … ]
}
```
Field lama tidak dihapus (kompatibel mobile). `revision` = `null` bila `revision_count=0`.

**Terjemahan:** tambah ke `lang/en.json` (kunci Indonesia): "Perlu revisi", "Permintaan revisi dikirim ke pemohon.", "Reimburse perlu direvisi", "Pengajuan :number: :note", kategori (8 teks di atas), "Catatan revisi wajib diisi.", "Pengajuan tidak dalam status perlu revisi.", "Hanya pemohon yang dapat mengajukan ulang.".

**Test** (`ReimbursementRevisionTest`, `Api/ReimbursementResubmitApiTest`):
- sukses: GM `request-revision` lokal pending → status `needs_revision`, `revision_count=1`, audit ada, notifikasi pemohon ada.
- peran dilarang: karyawan biasa & `taiwan_account` pada pengajuan lokal → 403; R&D Leader pada reimburse lokal → 403.
- lintas tenant: GM tenant B pada pengajuan tenant A → 404 (route-model binding tertapis `CompanyScope`).
- `pending_taiwan` → pesan error, status tidak berubah.
- resubmit: pemilik sukses → `pending`; karyawan lain → 404; `total_amount` dihitung ulang server (kirim `total_amount` palsu, harus diabaikan).
- filter `index?category=transport` dan `age_days` benar.
- Pastikan **tidak ada** route `reimbursements/bulk-approve` (`Route::has` false).

**UI pemakai:** F4 (mobile: kartu "Perlu revisi", form ajukan ulang, daftar bukti), F8c (W-KEU-12 kolom kategori+umur, W-KEU-13 tombol `Minta revisi` & `Tandai dibayar`).

### 6.2 G48 — Requisition TW-REQ

**Migrasi:** §6.0 (`requisition_number`, `rejected_at_tier`, tabel `requisition_sequences`).

**Model** `RequisitionSequence`: `$fillable=['company_id','year','last_number']`, **tanpa** `BelongsToCompany` (diakses dari service dengan `company_id` eksplisit).

**Service** `RequisitionNumberService::next(int $companyId, ?int $year = null): string`:
```php
public function next(int $companyId, ?int $year = null): string
{
    $year ??= (int) now()->format('Y');

    return DB::transaction(function () use ($companyId, $year) {
        $row = RequisitionSequence::query()
            ->where('company_id', $companyId)->where('year', $year)
            ->lockForUpdate()->first();

        if (! $row) {
            // firstOrCreate di dalam transaksi; unique(company_id,year) mencegah ganda saat balapan.
            try {
                $row = RequisitionSequence::create(['company_id' => $companyId, 'year' => $year, 'last_number' => 0]);
            } catch (\Illuminate\Database\QueryException) {
                $row = RequisitionSequence::where('company_id', $companyId)->where('year', $year)->lockForUpdate()->firstOrFail();
            }
        }

        $row->last_number++;
        $row->save();

        return sprintf('TW-REQ-%d-%04d', $year, $row->last_number);
    });
}
```
**Kapan dipanggil:** di `ReimbursementApprovalService::approveCentralRequest` tepat saat status berpindah ke `pending_taiwan` (tahap CEO setuju). Isi `requisition_number` hanya bila masih kosong (idempoten). Baca baris 47–185 dulu untuk titik persisnya. `taiwan_requisition_no` (voucher input Taiwan, wajib di `disburse-tier-4`) **tetap ada dan terpisah**. **VERIFIKASI** pemilik: apakah TW-REQ menggantikan input manual voucher itu? (default: tidak; keduanya tampil).

**`rejected_at_tier`:** di `ReimbursementApprovalService::reject()` untuk `central_request`, set `rejected_at_tier` = `current_tier` sebelum menolak (1–4). Cetak: tahap yang `< rejected_at_tier` tampil biasa, tahap = `rejected_at_tier` tampil baris tanda tangan **merah** (token `--danger`, bukan merah produk; pakai class yang sudah ada di `print.blade.php`; jangan menambah hex baru), tahap sesudahnya kosong.

**Cetak ID/EN:** `ReimbursementController::pdf()` baca `$request->query('lang')` ∈ `id,en` (default `app()->getLocale()`); `app()->setLocale($lang)` hanya selama request itu; teruskan `'lang' => $lang` ke view. Isi label dua bahasa lewat `__('…')` + file terjemahan `lang/en.json` (kunci: "Payment Requisition", "Pemohon", "Rincian Barang/Jasa", "Total", "Disetujui oleh", dst. — daftar lengkap = semua `__()` baru di `print.blade.php`). Bahasa hanya `id` dan `en`; nilai `lang` lain → 422. Tidak ada rute baru: `reimbursements.print-requisition` & `reimbursements.pdf` yang ada menerima `?lang=`. Izin: `Gate::authorize('viewAny', Reimbursement::class)` (sudah). Akun Taiwan boleh membuka semua bahasa (portal Taiwan memakai tautan `?lang=en`).

**FormRequest:** tidak ada (hanya query). Validasi manual: `abort_unless(in_array($lang, ['id','en'], true), 422)`.

**JSON API:** DTO menambah `requisition_number`, `rejected_at_tier`.

**Terjemahan:** kunci cetak di atas ke `en.json`; "Ditolak pada tahap :n".

**Test** (`RequisitionNumberTest`): 
- dua pengajuan pusat berturut-turut perusahaan sama → `…-0001`, `…-0002`;
- perusahaan B memulai lagi dari `0001` (counter terpisah) dan tahun baru mereset;
- CEO setuju → nomor terisi, setuju ulang tidak mengganti nomor;
- `lang=en` mengembalikan teks "Payment Requisition"; `lang=xx` → 422;
- penolakan di tahap 3 → `rejected_at_tier=3` dan view memuat penanda merah (cari class/atribut `data-rejected="true"` yang ditambahkan di view);
- cetak pengajuan tenant lain → 404; karyawan biasa → 403.

**UI pemakai:** F8c W-KEU-14, F8g (tombol `Cetak A4` EN).

### 6.3 G49 — IDR + NTD, kurs, SLA, pengingat

**Model** `ExchangeRate`: `$fillable=['company_id','from_currency','to_currency','period','rate','source','set_by']`; cast `'rate' => 'string'` (jangan float). Relasi `setBy()`.

**Service** `App\Services\ExchangeRateService`:
```php
public function rateFor(string $period, string $from = 'IDR', string $to = 'TWD', ?int $companyId = null): ?string
{
    // $companyId null => TenantContext::currentCompanyId() ?? TenantContext::companyIdForNewRecords()
    // Urutan: baris tenant -> baris platform (company_id NULL) -> bulan terdekat sebelumnya (maks 3 bulan mundur)
    // Kembalikan string "0.002000" (bcmath) atau null bila tidak ada.
}

/** Konversi aman: Money::round(Money::mul($amountIdr, $rate), 0) → string integer TWD, atau null bila $rate null. */
public function convert(string|int $amountIdr, ?string $rate): ?string

/** Simpan/ubah kurs satu bulan (updateOrCreate dalam transaksi + AuditLog 'exchange_rate_set'). */
public function setRate(User $actor, string $period, string $rate, ?int $companyId, string $source = 'manual', string $from = 'IDR', string $to = 'TWD'): ExchangeRate
```
Aturan: `rate` harus `> 0` (`Money::compare($rate,'0') === 1`), maksimal 6 desimal. Pencarian tenant selalu `withoutGlobalScopes` + `where company_id`. Hasil dipakai FB-4a (slip NTD bila perlu) dan **FB-6c (G77/G80)** — jangan duplikasi logika kurs di tempat lain.

**Kurs beku:** di `ReimbursementApprovalService::disburseTaiwan()` simpan `exchange_rate` & `exchange_rate_period` = kurs yang berlaku saat ini bila tersedia (informasi acuan; `amount_twd` tetap **angka yang dimasukkan Taiwan** — sumber kebenaran). Pengajuan yang belum dicairkan menampilkan **estimasi** `amount_twd_estimate = convert(total_amount, rateFor(created_at 'Y-m'))` dengan label "Estimasi".

**Accessor** `Reimbursement`:
- `amount_twd_display`: bila `amount_twd` ada → `'NT$ '.number_format(...)`; selain itu estimasi (struct di DTO: `{value, is_estimate, rate, rate_period}`); null bila kurs tidak ada.
- `sla_state`: `ok|warn|breach|none` dari `age_days` vs `config('reimbursement.sla_warn_days'|'sla_breach_days')`, hanya untuk `type=central_request` dan status terbuka.

**Controller web**: `ReimbursementController::index` — tambahkan ke data view `exchangeRate` (string|null) dan hitung kolom via accessor (tanpa query tambahan per baris; ambil kurs **sekali** per periode — `rateFor` memakai cache request via array statis). `show` memuat `rate`, `age_days`, `sla_state`. Parameter query baru `sla=warn|breach` (filter `whereIn` umur → hitung dari `created_at <= now()->subDays(N)`).

`ExchangeRateController` (BARU): `index()` (daftar 12 bulan terakhir + form), `store(StoreExchangeRateRequest)`.
```php
public function store(StoreExchangeRateRequest $request, ExchangeRateService $rates): RedirectResponse
{
    $user = $request->user();
    $companyId = $request->boolean('platform_default') && $user->isSuperAdmin()
        ? null
        : $user->company_id;
    $rates->setRate($user, $request->validated('period'), $request->validated('rate'), $companyId, $request->validated('source') ?? 'manual');
    return back()->with('success', __('Kurs berhasil disimpan.'));
}
```
**Route web** (`web/routes/web.php`, grup `auth,portal`):
```php
Route::middleware(['role:super_admin,company_admin,manager_hrd', 'permission:manage_reimbursements'])->group(function () {
    Route::get('/settings/exchange-rates', [ExchangeRateController::class, 'index'])->name('exchange-rates.index');
    Route::post('/settings/exchange-rates', [ExchangeRateController::class, 'store'])->name('exchange-rates.store');
});
```
**Siapa yang boleh mengatur kurs — VERIFIKASI pemilik.** Default di atas: manager_hrd/company_admin (kurs tenant sendiri), super_admin (juga kurs platform). Taiwan **tidak** boleh (baca-saja). Kurs platform (`company_id NULL`) hanya super_admin. Menyunting kurs tenant lain → tidak mungkin: `company_id` selalu diambil dari `$user->company_id`, **bukan** dari input.

**FormRequest** `StoreExchangeRateRequest::rules()`: `period` => `['required','regex:/^\d{4}-(0[1-9]|1[0-2])$/']`; `rate` => `['required','numeric','gt:0','regex:/^\d{1,11}(\.\d{1,6})?$/']`; `source` => `['nullable','in:manual,bank,taiwan_hq']`; `platform_default` => `['sometimes','boolean']`. Pastikan `rate` dibaca sebagai **string** (`$request->validated('rate')` dikembalikan string dari form; **jangan** `(float)`).

**Pengingat SLA** — `App\Console\Commands\SendReimbursementSlaReminders` (signature `reimbursements:send-sla-reminders`): untuk tiap `Reimbursement` `type=central_request`, status terbuka, `age_days >= sla_warn_days`, dan `sla_reminded_at IS NULL OR sla_reminded_at < now()->subDay()`: cari penerima = peran tahap aktif (`pending_lead`→`rd_leader`, `pending_gm`→`general_manager`/GM via `User::isGeneralManager()` (**VERIFIKASI** nama peran di `roles` seeder), `pending_ceo`→`ceo`, `pending_taiwan`→`taiwan_account`) **dalam `company_id` yang sama** (gunakan `TenantContext::forceCompany(...)` bila ada; **VERIFIKASI** nama metode di `TenantContext.php` baris 70+, atau `withoutGlobalScopes()->where('company_id', …)` seperti `notifyNextApprovers`). Kirim `UserNotificationService::record(...)` + push (`ApprovalPushService::detailPayload('central_request', $id)`), set `sla_reminded_at=now()`. Jadwal di `web/routes/console.php`:
```php
Schedule::command('reimbursements:send-sla-reminders')->dailyAt('08:00')->withoutOverlapping();
```
Pesan pakai bahasa penerima (`UserLocale::of($user)`).

**Ekspor** `ReimbursementExport`: tambah kolom `Kategori`, `Umur (hari)`, `Nominal NTD`, `Kurs`, `Nomor TW-REQ` (pakai nilai accessor, bukan perhitungan ulang).

**JSON** (DTO API `GET /api/v1/reimbursements` & `/{id}` untuk `type=central_request`):
```json
"amount_idr": 12500000,
"amount_ntd": {"value": 25000, "is_estimate": true, "rate": "0.002000", "rate_period": "2026-11"},
"sla": {"age_days": 6, "state": "warn", "warn_days": 5, "breach_days": 7}
```
`amount_ntd` = `null` bila kurs belum diset. Format angka **string untuk rate**, integer untuk nominal.

**Terjemahan:** "Estimasi", "Kurs acuan", "Umur :n hari", "Melewati SLA", "Kurs berhasil disimpan.", "Kurs belum diatur untuk periode ini.", "Pengingat: pengajuan :number sudah :n hari menunggu keputusan Anda.", "Kurs IDR→TWD".

**Test** (`ExchangeRateTest`, `ReimbursementSlaReminderTest`):
- `rateFor` urutan: tenant > platform > mundur 1 bulan; `null` bila kosong; `convert('12500000','0.002000') === '25000'`; tidak ada float (assert tipe string).
- `manager_hrd` set kurs → tersimpan dengan `company_id` miliknya; **`company_id` dari input diabaikan** (kirim `company_id` tenant lain → tetap milik sendiri); `taiwan_account`/`employee` → 403; `company_admin` tidak bisa menyimpan `platform_default`.
- lintas tenant: kurs tenant A tidak terpakai tenant B (B jatuh ke platform).
- daftar pusat menampilkan `amount_ntd.is_estimate=true` sebelum dicairkan dan `false` + `amount_twd` Taiwan sesudah `disburse-tier-4`.
- SLA: pengajuan umur 6 hari → `warn`, 8 hari → `breach`; command mengirim 1 notifikasi/hari (jalankan dua kali → satu notifikasi), hanya ke peran tahap aktif **di tenant yang sama**.
- `GET /settings/exchange-rates` `employee` → 403.

**UI pemakai:** F8c W-KEU-15 (kolom NTD, umur SLA, kurs acuan), F8g W-TW-03/04 (NTD & kurs), F8c W-KEU-13, FB-6c (G77/G78/G80).

## 7. Potongan kode

Kerangka migrasi `2026_11_25_100001_create_exchange_rates_table.php`:
```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('exchange_rates')) {
            return;
        }

        Schema::create('exchange_rates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->nullable()->constrained('companies')->cascadeOnDelete();
            $table->char('from_currency', 3)->default('IDR');
            $table->char('to_currency', 3)->default('TWD');
            $table->char('period', 7);
            $table->decimal('rate', 18, 6);
            $table->string('source', 40)->default('manual');
            $table->foreignId('set_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->unique(['company_id', 'from_currency', 'to_currency', 'period'], 'exchange_rates_unique_period');
            $table->index('period');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('exchange_rates');
    }
};
```
Pencarian kurs (inti `rateFor`):
```php
$candidates = array_filter([$companyId, null], fn ($v, $k) => $k === 1 || $v !== null, ARRAY_FILTER_USE_BOTH);
foreach ([0, 1, 2, 3] as $back) {
    $p = \Illuminate\Support\Carbon::createFromFormat('Y-m', $period)->subMonthsNoOverflow($back)->format('Y-m');
    foreach ([$companyId, null] as $cid) {
        $row = ExchangeRate::query()
            ->where('from_currency', $from)->where('to_currency', $to)->where('period', $p)
            ->when($cid === null, fn ($q) => $q->whereNull('company_id'), fn ($q) => $q->where('company_id', $cid))
            ->first();
        if ($row) { return (string) $row->getRawOriginal('rate'); }
    }
}
return null;
```
(Hapus baris `$candidates` — contoh tidak dipakai. `getRawOriginal` menjaga string desimal dari DB.)

Konversi: `Money::round(Money::mul($amountIdr, $rate), 0)` — **VERIFIKASI** `Money::round(string,int $scale)` mengembalikan string tanpa desimal pada scale 0 (baca `app/Support/Money.php` baris 103–117 dan tulis test).

## 8. Cek lulus

```bash
cd "C:/PROJECT/External/System HR/web"
php artisan migrate:fresh --seed          # DB uji lokal; semua migrasi baru jalan
php artisan test --compact --filter=Reimbursement
php artisan test --compact --filter=ExchangeRate
php artisan test --compact --filter=RequisitionNumber
vendor/bin/pint --test
vendor/bin/phpstan analyse --memory-limit=2G --no-progress
php artisan test --compact
php scripts/check-translations.php lang/en.json app resources/views
php artisan route:list --name=reimbursements    # harus ada request-revision; TIDAK ada rute bulk/batch approve baru
php artisan reimbursements:send-sla-reminders   # jalan tanpa error di DB seed
```
Centang manual: [ ] daftar `?type=central_request` menampilkan NTD+kurs+umur · [ ] `GET /reimbursements/{id}/print-requisition?lang=en` memuat TW-REQ · [ ] `needs_revision` muncul di API mobile · [ ] semua teks baru ada di `en.json`.

## 9. Commit

Branch `redesign/ui-v2` di `web\`. **Tanpa** `Co-Authored-By`, tanpa push/merge.
1. `feat(reimbursement): relax status column and add FB-4b columns`
2. `feat(fx): exchange rates table, service and settings page`
3. `feat(reimbursement): TW-REQ requisition numbering and rejected tier`
4. `feat(reimbursement): category, structured evidence and age`
5. `feat(reimbursement): request revision and resubmit flow`
6. `feat(reimbursement): IDR+NTD columns, SLA state and reminder command`
7. `test(reimbursement): FB-4b coverage and translations`

## 10. Pitfalls

1. **Enum `status`** (lihat §3): jangan menambah `needs_revision` tanpa langkah 1; di SQLite uji enum jadi CHECK — nilai baru gagal.
2. **Float dilarang** untuk uang & kurs. `rate` cast `'string'`; jangan `->decimal:6` cast (mengembalikan string tapi mudah tergoda `(float)`); jangan memakai `number_format` untuk menghitung.
3. `amount_twd` tetap **integer yang diinput Taiwan** — kurs beku hanya informasi; jangan menimpa `amount_twd` dari kurs.
4. `ExchangeRate` sengaja **tanpa** `BelongsToCompany`: setiap query wajib memfilter `company_id` manual. Jangan pernah mengambil `company_id` dari input form.
5. Race nomor TW-REQ: wajib dalam `DB::transaction` + `lockForUpdate`; jangan `max(id)+1`.
6. `Minta revisi` ≠ `Minta info` (G78/FB-6c, tahap Taiwan). Jangan menambah revisi di `pending_taiwan`.
7. **Tidak ada setujui massal** — jangan menyalin pola `approvals.batch-overtimes`.
8. `Gate::authorize('approve', Reimbursement::class)` (tanpa instance) dipakai `markPaid`; jangan menggantinya dengan instance tanpa membaca `reimbursementApprovalDenialReason` (perilakunya beda: mode "umum").
9. Cetak requisition itu HTML + CSS cetak browser; jangan menambah hex warna baru (pakai token danger untuk baris merah) dan jangan mengganti font cetak.
10. Command SLA berjalan **tanpa pengguna login** → `TenantContext` tidak men-scope; filter `company_id` sendiri (seperti `notifyNextApprovers`).
11. Teks pengguna "Tahap N", bukan "Tier N" (rute/metode `approveTier*` boleh tetap — itu kode, bukan teks).
12. Jangan memberi akun Taiwan akses ke `exchange-rates.*` (baca-saja); mereka hanya **melihat** kurs di daftar.
