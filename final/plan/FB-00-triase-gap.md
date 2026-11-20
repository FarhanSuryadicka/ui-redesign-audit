# FB-00 · Triase gap backend G1–G87 dan aturan umum fase backend (FB)

> Dibuat 18 Nov 2026. **Keputusan pemilik (18 Nov): "sekiranya memang fitur itu dibutuhkan, kerjakan saja semuanya."** Karena itu gap yang benar-benar dibutuhkan **DIBANGUN** di fase backend (FB-x) **sebelum** fase UI yang memakainya. Gap yang ditunda (**NANTI**) atau ditolak (**TOLAK**) tetap memakai fallback yang ditulis di file fase UI.
> Baca dulu `00-aturan-dan-cara-kerja.md` (aturan, git, gate). Dokumen ini menggantikan sikap lama "gap jangan dibangun" di `00` §8 dan `PLAN-IMPLEMENTASI.md`.

---

## 1. Hitungan ringkas

| Keputusan | Jumlah | ID |
|---|---|---|
| **BANGUN** | 81 | semua kecuali daftar di bawah |
| **NANTI** | 3 | G57, G58, G59 |
| **TOLAK** | 3 | G1, G16, G85 |
| Total | 87 | G1–G87 |

Beberapa gap BANGUN punya **sub-item yang tidak dibangun** (NANTI/TOLAK) — lihat §4. Sub-item itu **tidak boleh** ikut dikerjakan walau tertulis di mockup; layar UI memakai fallback.

## 2. Peta fase backend

| Fase | File | Domain | Gap |
|---|---|---|---|
| FB-1 | `FB-1-auth-akun-tenant.md` | Login/akun/tenant, locale, sesi perangkat, step-up konfirmasi, halaman error | G6 G7 G8 G13 G17 G18 G19 G20 G83 G84 G86 |
| FB-2a | `FB-2a-absensi-koreksi-tinjauan.md` | Absensi: koreksi, antrean tinjauan, kunci rekap, evaluasi, wajah, ekspor, detail | G4 G29 G30 G31 G32 G33 G34 G40 |
| FB-2b | `FB-2b-jadwal-libur-sdm.md` | Jadwal, libur, data SDM (karyawan, resign, posisi, departemen, aksi massal, data sensitif) | G23 G24 G25 G26 G27 G28 G35 G36 G87 |
| FB-3a | `FB-3a-persetujuan-inti.md` | Aturan persetujuan: toggle pusat, riwayat keputusan, dashboard approver, inbox, eskalasi | G2 G3 G5 G22 G65 |
| FB-3b | `FB-3b-cuti-lembur.md` | Cuti & lembur: data terstruktur approval, estimasi upah, kuota, kebijakan | G9 G10 G11 G14 G15 G37 G38 G39 G64 |
| FB-4a | `FB-4a-payroll.md` | Payroll: periode, evaluasi, koreksi, komponen, riwayat, slip, ekspor bank, dashboard HRD | G21 G41 G42 G43 G44 G45 G46 G50 |
| FB-4b | `FB-4b-reimburse-pusat.md` | Reimburse & pengajuan ke pusat: kurs IDR/NTD, requisition, SLA | G47 G48 G49 |
| FB-5 | `FB-5-perusahaan.md` | Pengumuman, dokumen, laporan, audit, notifikasi, penyamaran turnover | G12 G51 G52 G53 G54 G55 G56 G60 |
| FB-6a | `FB-6a-admin.md` | Admin Perusahaan: metrik, pengguna, pengaturan wajah/notifikasi/kantor | G61 G62 G63 |
| FB-6b | `FB-6b-superadmin.md` | Super Admin: metrik platform, paket, status layanan, tenant, peran, audit lintas tenant, integrasi, pengaturan, banner | G66 G67 G68 G69 G70 G71 G72 G73 G74 G75 |
| FB-6c | `FB-6c-taiwan.md` | Portal Taiwan: locale/zona waktu, beranda pusat, minta info, penyamaran, NTD, email ringkasan, 403 khas | G76 G77 G78 G79 G80 G81 G82 |

Jumlah gap BANGUN di FB: 11 + 8 + 9 + 5 + 9 + 8 + 3 + 8 + 3 + 10 + 7 = **81**. Tiap gap BANGUN muncul di **tepat satu** FB. (Gap yang sub-itemnya NANTI/TOLAK tetap dihitung BANGUN.)

### Urutan eksekusi (FB disisipkan sebelum UI yang membutuhkannya)

```
F0 → F1 → FB-1 → F2 → FB-2a → FB-3a → FB-3b → F3 → FB-5 → F4 → F5 → F6 → F7
   → FB-2b → FB-4a → FB-4b → F8a → F8b → F8c → F8d
   → FB-6a → FB-6b → FB-6c → F8e → F8f → F8g → F8h → F9
```
Dependensi antar-FB: FB-3b memakai FB-3a (toggle, ringkasan approval); FB-4b memakai FB-4a (periode, kurs); FB-6c memakai FB-1 (bahasa per akun ID/EN) dan FB-4b (kurs); FB-6a/6b memakai layanan sesi dari FB-1; FB-6b memakai FB-6a untuk metrik tenant.

---

## 3. Aturan umum semua fase FB (WAJIB — tidak diulang di tiap file)

### 3.1 Larangan dan keputusan pemilik yang tetap berlaku
1. **Jangan mengubah** `face-service\`, `mobile\` (kecuali fase UI), mockup, atau folder `eksplorasi\`. Fase FB hanya menyentuh `C:\PROJECT\External\System HR\web\` (+ dokumen).
2. Login **email saja** (G1 ditolak). Nama produk tetap "HRMS" (`config/product.php`, dibuat F1 — bila belum ada saat FB-1 jalan, **baca nilainya dari `config('app.name')`** dan beri tanda TODO-F1).
3. Pulang lebih awal **boleh** dan tercatat; jangan menambah aturan yang memblokirnya.
4. `company_admin` **boleh** CRUD karyawan di perusahaannya (G87, FB-2b).
5. **Aturan persetujuan** (jangan diubah selain yang tertulis di FB-3a): `central_request` 4 tahap (Karyawan → R&D Leader → GM → CEO → Taiwan) **hanya bila toggle per perusahaan aktif** (G2). Semua lain **satu keputusan** oleh General Manager / Asisten GM / Management. **Tidak ada** "Tier 1/2/3" di teks pengguna (istilah kode `current_tier` boleh tetap di database; teks UI memakai "Tahap"), tidak ada persetujuan atasan langsung, tidak ada tahap Finance, tidak ada aturan "> Rp 5 jt". **Tidak ada setujui massal** (fitur dihapus; jangan menambah endpoint bulk-approve baru; endpoint lama `approvals.batch-overtimes` dibiarkan sampai pemilik memutuskan — jangan diperluas).
6. **Tidak ada geser/tahan-untuk-konfirmasi** pada absen.
7. Privasi: pesan error **tidak boleh** membocorkan keberadaan akun, nominal slip, atau data pribadi saat respons 403/404.

### 3.2 Konvensi kode (sudah diperiksa di repo; ikuti persis)
| Hal | Konvensi nyata |
|---|---|
| Framework | Laravel 13, Blade, PHPUnit via `php artisan test --compact` |
| Tenant | Model tenant memakai trait `App\Models\Concerns\BelongsToCompany` (global scope `App\Models\Scopes\CompanyScope`, isi `company_id` otomatis lewat `App\Support\TenantContext::companyIdForNewRecords()`). `super_admin` tidak di-scope (`TenantContext::isPlatformAdmin`). Lintas tenant eksplisit: `Model::withoutCompanyScope()`. Tabel **baru** milik tenant **wajib** punya `company_id` `foreignId(...)->constrained('companies')->cascadeOnDelete()` + index. `AuditLog` tidak punya `company_id` (tenant diturunkan dari `user.company_id`). |
| Migrasi | `web/database/migrations/YYYY_MM_DD_HHMMSS_<nama>.php`, `return new class extends Migration`, bungkus dengan `Schema::hasTable/hasColumn` (idempotent seperti `2026_11_12_000001_add_company_id_to_payroll_components_table.php`), isi `down()`. Penamaan tanggal: gunakan **`2026_11_19_…` dan seterusnya**, urut sesuai urutan FB. |
| Uang | Selalu `App\Support\Money` (bcmath string: `Money::add/sub/mul/prorate/compare/round/toRupiah`). **Dilarang** `float` untuk uang. Kolom uang `decimal(15,2)`; kurs `decimal(18,6)`. |
| Service | Kelas di `web/app/Services/` (contoh `ApprovalAuthorizationService`, `LeaveApprovalService`, `Payroll\PayrollPeriodService`). Logika di service, bukan controller. |
| Izin approval | `App\Services\ApprovalAuthorizationService` (`*DenialReason()` mengembalikan `null` bila boleh). Policy di `web/app/Policies`. Middleware route: `permission:<nama>`, `role:a,b,c`, `can_manage_employees`, `portal`, `idempotent`. |
| Controller | Web: `web/app/Http/Controllers/*Controller.php`; API mobile: `web/app/Http/Controllers/Api/*ApiController.php` memakai trait `App\Traits\ApiResponseTrait` (`sendSuccess($data,$msg,$code,$meta)` / `sendError($msg,$code,$errors,$errorCode)`). Bentuk JSON: `{success, message, data, meta?}`; error `{success:false, message, code?, errors?}`. |
| Route | `web/routes/web.php` (grup `Route::middleware(['auth','portal'])`; nama `modul.aksi`, contoh `employees.create`) dan `web/routes/api.php` (prefix `v1`, grup `auth:sanctum`; POST mobile ikut `->middleware('idempotent')`). |
| Form validasi | `web/app/Http/Requests/<Domain>/*Request.php` untuk aksi besar (ada folder `Employee`, `Payroll`); aksi kecil boleh `$request->validate([...])` di controller seperti kode yang ada. |
| Audit | `App\Models\AuditLog::create(['user_id'=>…,'action'=>'snake_case_action','entity_type'=>…,'entity_id'=>…,'old_values'=>…,'new_values'=>…,'ip_address'=>$request->ip(),'user_agent'=>…,'created_at'=>now()])`. Aksi sensitif **wajib** diaudit. Label tampil lewat `lang/{en,id}/audit_logs.php` (lihat `tests/Feature/AuditLogLabelTest.php`). |
| Notifikasi | `App\Services\UserNotificationService` (in-app, tabel `user_notifications`) + `App\Services\ApprovalPushService`/`PushNotificationService` (push). Bahasa penerima dari `users.locale`. |
| Terjemahan | Teks baru: `web/lang/en.json` (kunci = teks Indonesia) **dan** `web/lang/id/*.php` + `web/lang/en/*.php` bila teks lewat file domain. Gate: `php scripts/check-translations.php lang/en.json app resources/views` + test `TranslationParityTest`. Bahasa hanya ID & EN (G16 TOLAK). |
| Test | `web/tests/Feature/<Nama>Test.php`, `use RefreshDatabase;`, `TenantContext::reset()` di `setUp`, contoh pola lintas-tenant di `tests/Feature/TenantIsolationTest.php`; API: `tests/Feature/Api/*Test.php` (`Sanctum::actingAs`). Setiap gap **wajib** ≥ 1 test sukses + 1 test **lintas-tenant (403/404)** + 1 test **role dilarang (403)**. |
| Gate | Dari `web\`: `vendor/bin/pint --test`, `vendor/bin/phpstan analyse --memory-limit=2G --no-progress`, `php artisan test --compact`, `php scripts/check-translations.php lang/en.json app resources/views`. Test `test_preview_valid_xlsx_file` gagal tanpa ekstensi zip = bawaan. |
| Git | Branch `redesign/ui-v2` di `web\`. Commit kecil per gap lulus gate. **Tanpa** `Co-Authored-By`. **Tanpa** push/merge/force/no-verify. |

### 3.3 Bentuk wajib tiap dokumen FB
Sepuluh judul seperti file F: **1. Tujuan · 2. Prasyarat · 3. File wajib dibaca · 4. File boleh diubah/dibuat · 5. Langkah bernomor · 6. Spesifikasi per gap · 7. Potongan kode · 8. Cek lulus · 9. Commit · 10. Pitfalls**. Path yang belum ada ditandai **BARU**. Hal yang belum pasti ditandai **VERIFIKASI** — berhenti dan tanya pemilik, jangan menebak.

**Aturan path:** path di dokumen FB yang belum ada di repo `web` saat dokumen ditulis (18 Nov) = file **BARU** yang dibuat oleh fase itu (atau artefak fase FB sebelumnya, §3.5), walau tidak selalu diberi label BARU di baris yang sama. Path tanpa label yang ternyata tidak ada dan bukan artefak §3.5 = kesalahan dokumen: berhenti dan lapor.

### 3.4 Prompt untuk agen
```
Kerjakan fase backend <FB-x> sesuai C:\PROJECT\External\System HR\ui-redesign-audit\final\plan\<file FB>.
Baca dulu plan\00-aturan-dan-cara-kerja.md dan plan\FB-00-triase-gap.md (terutama §3 dan §4).
Ikuti langkah bernomor persis. Jangan mengerjakan di luar daftar "File boleh diubah".
Bila ada VERIFIKASI / keputusan pemilik: berhenti dan tanya. Akhiri dengan laporan 00 §9. Jangan push, jangan merge.
```

### 3.5 Artefak bersama (nama baku antar-FB; jangan diganti)
| Artefak | Dibuat di | Dipakai di |
|---|---|---|
| `App\Services\StepUpConfirmationService` + middleware `App\Http\Middleware\EnsureRecentConfirmation` (alias `step_up`) | FB-1 | FB-2b (G24, G26), FB-6a (G62), FB-6b (G70) |
| `App\Services\DeviceSessionService` (`listFor`, `revoke`, `revokeAllExcept`) | FB-1 | FB-6a (G62), FB-6b (G70) |
| `attendance_corrections`, `App\Models\AttendanceCorrection`, `AttendanceCorrectionService` | FB-2a | FB-3a (inbox), FB-4a (payroll bulan berikut) |
| `companies.central_request_enabled`, `Company::isCentralRequestEnabledFor()`, `ApprovalAuthorizationService::centralRequestEnabled()` | FB-3a | FB-4a, FB-4b, FB-6c, UI F4/F6/F8c/F8e/F8g |
| `approval_decisions`, `App\Models\ApprovalDecision`, `ApprovalDecisionRecorder` | FB-3a | FB-3b, FB-5 |
| `App\Services\LeaveContextService`, `OvertimeEstimateService` | FB-3b | FB-3a (payload inbox), UI F6/F8a/F8b |
| `exchange_rates`, `App\Services\ExchangeRateService::rateFor()` | FB-4b | FB-6c, FB-4a |
| `App\Support\DataMasker` | FB-5 | FB-6c (G79) |

Bila artefak yang dibutuhkan belum ada saat sebuah FB dijalankan: **berhenti dan lapor** (urutan fase di §2 salah), jangan membuat ulang dengan nama lain.

---

## 4. Sub-item yang TIDAK dibangun di dalam gap BANGUN

| Gap | Sub-item | Status | Alasan | Fallback UI |
|---|---|---|---|---|
| Sub-G17 | Pesan "akun tidak aktif/dinonaktifkan" yang terlihat sebelum/tanpa kredensial valid | **TOLAK** | Membocorkan keberadaan akun | Pesan generik "Email atau kata sandi salah" |
| Sub-G22 | "Setujui massal campuran" | **TOLAK** | Setujui massal dihapus (keputusan pemilik) | Tidak ada tombol massal |
| Sub-G47 | "Aksi massal setuju" reimburse | **TOLAK** | Sama | Hanya keputusan per item |
| Sub-G56 | Tombol "Setujui" langsung dari daftar notifikasi | **TOLAK** (tanyakan pemilik, lihat §6) | Keputusan tanpa membuka detail | Notifikasi hanya tautan ke detail |
| Sub-G32 | "Terima massal" tinjauan absen | **NANTI** | Setara setujui massal; tunggu keputusan pemilik | Tinjau satu per satu |
| Sub-G66 | Kartu "pendapatan berulang" | **NANTI** | Tidak ada alur pembayaran/penagihan | Kartu disembunyikan |
| Sub-G69 | Tab "Tagihan" detail tenant | **NANTI** | Sama | Tab disembunyikan |
| Sub-G71 | "Peran khusus" (custom role) | **NANTI** | Banyak kode memakai nama peran tetap (`role:` middleware) — berisiko | Hanya 10 peran bawaan |
| Sub-G29 | "Deteksi mirip karyawan lain" | **NANTI** | Butuh perubahan face-service (di luar lingkup) | Tidak tampil |
| Sub-G34 | Tanda tangan SP digital | **NANTI** | Produk e-sign tersendiri | Cetak PDF dengan garis tanda tangan kosong |
| Sub-G68 | Uptime historis dari pemantau eksternal | **NANTI** | Butuh layanan pemantau luar | Hanya cek internal + insiden manual |
| Sub-G78 | Tombol "Terjemahkan" (mesin terjemah) | **NANTI** | Butuh penyedia terjemahan eksternal | Disembunyikan |

---

## 5. Tabel triase lengkap G1–G87

Kolom **UI** = fase UI yang memakai hasilnya. **FB** = fase backend yang membangun. Sumber detail kebutuhan = file fase pada kolom **Sumber** (tabel G di akhir file itu; G1–G7 di `PLAN-IMPLEMENTASI.md`).

| ID | Ringkasan | Sumber | Keputusan | Alasan | FB | UI |
|---|---|---|---|---|---|---|
| G1 | Login NIK + kode perusahaan | PLAN-IMPLEMENTASI | **TOLAK** | Pemilik memutuskan login email saja (K1) | — | F3 (M-02 tanpa isian kode/NIK) |
| G2 | Toggle per perusahaan alur "ke pusat" 4 tahap | PLAN-IMPLEMENTASI | **BANGUN** | Aturan persetujuan + multi-tenant (fitur khusus PTI) | FB-3a | F4, F6, F8c, F8e, F8g |
| G3 | Riwayat keputusan approver | PLAN-IMPLEMENTASI | **BANGUN** | Alur inti approver (A-xx) | FB-3a | F6, F8a |
| G4 | Approval koreksi absen + antrean "perlu ditinjau" | PLAN-IMPLEMENTASI | **BANGUN** | Alur inti di mockup; integritas data absen | FB-2a | F6, F8a, F8b |
| G5 | Ringkasan dashboard approver (belum absen, filter dept, cari) | PLAN-IMPLEMENTASI | **BANGUN** | Beranda approver (A-01) | FB-3a | F6 |
| G6 | Info tenant di profil untuk chip setelah login | PLAN-IMPLEMENTASI | **BANGUN** | Multi-tenant: nama perusahaan sebagai chip | FB-1 | F3, F5, F7 |
| G7 | Bug lama dari `audit-web.html` / `audit-mobile.html` | PLAN-IMPLEMENTASI | **BANGUN** | Kebenaran data; triase di FB-1 langkah 1 (VERIFIKASI) | FB-1 | semua |
| G8 | Kode `web_only_role` (403) di login mobile | F6 | **BANGUN** | Layar A-12 butuh kode stabil, bukan teks | FB-1 | F3, F6 |
| G9 | Data terstruktur approval cuti (saldo, bentrok, lampiran, riwayat) | F6 | **BANGUN** | Keputusan approver butuh konteks | FB-3b | F6, F8a, F8b |
| G10 | Approval lembur: total bulan vs 40 j, absen pulang | F6 | **BANGUN** | Aturan batas lembur & konteks keputusan | FB-3b | F6, F8a |
| G11 | Estimasi upah lembur dari server | F4 | **BANGUN** | Kebenaran angka uang (Money), bukan hitung di klien | FB-3b | F4, F8b |
| G12 | Dokumen HR wajib-setujui + log persetujuan | F4 | **BANGUN** | Bukti pengakuan dokumen (compliance) | FB-5 | F4, F8d |
| G13 | Preferensi notifikasi persetujuan (langsung/ringkasan, pengingat 07.00, sembunyikan isi) | F6 | **BANGUN** | Privasi isi push + alur approver | FB-1 | F5, F6 |
| G14 | Rekan setim cuti pada rentang + hari libur terstruktur di form cuti | F4 | **BANGUN** | Alur cuti inti di mockup | FB-3b | F4 |
| G15 | Batalkan lembur + "Ingatkan GM" | F4 | **BANGUN** | Alur lembur inti | FB-3b | F4 |
| G16 | Bahasa 中文 (`zh`) | F7 | **TOLAK** | Pemilik: hanya ID & EN (keputusan 18 Nov). Akun Taiwan memakai EN | — | F7, F8g |
| G17 | Pesan netral lupa sandi, tautan reset kedaluwarsa, sisa percobaan; (pesan akun nonaktif ditolak) | F7 | **BANGUN** | Keamanan/privasi; sub-item akun nonaktif **TOLAK** (§4) | FB-1 | F7, F5 |
| G18 | Foto profil, sesi perangkat + keluarkan, bahasa per pengguna, tab preferensi notifikasi | F7 | **BANGUN** | Keamanan akun + alur akun di mockup | FB-1 | F7, F8h, F5 |
| G19 | URL toko aplikasi + versi aplikasi dari konfigurasi | F7 | **BANGUN** | Kecil; konfigurasi per platform (SaaS) | FB-1 | F7 |
| G20 | ID insiden/kode referensi di halaman error + kontak dukungan | F7 | **BANGUN** | Dukungan & audit insiden | FB-1 | F7 |
| G21 | Payload dashboard per role (CEO, cincin payroll, ingatkan, ringkasan, pengumuman, koreksi) | F8a | **BANGUN** | Beranda inti Management/CEO | FB-4a | F8a |
| G22 | Inbox lanjutan (item koreksi/ditinjau, filter, riwayat, deep link, urung, data terstruktur, jejak); setujui massal ditolak | F8a | **BANGUN** | Alur inbox inti; sub-item massal **TOLAK** (§4) | FB-3a | F6, F8a |
| G23 | Form karyawan: kontak darurat, shift default, atasan langsung, draf, NIK ganda; impor: laporan error & progres | F8a | **BANGUN** | Kebenaran data karyawan | FB-2b | F8a |
| G24 | "Tampilkan" data sensitif + konfirmasi ulang + audit | F8a | **BANGUN** | Keamanan/privasi | FB-2b | F8a, F8e, F8f |
| G25 | Proses resign: alasan, exit checklist, jadwal nonaktif akun | F8a | **BANGUN** | Siklus karyawan + keamanan akun | FB-2b | F8a |
| G26 | Posisi: level L1–L5, rentang gaji, lowongan, tampil gaji via konfirmasi | F8a | **BANGUN** | Data master; gaji = data sensitif | FB-2b | F8a |
| G27 | Departemen: kepala, lokasi, kelompok, bagan + ekspor PDF | F8a | **BANGUN** | Data master struktur organisasi | FB-2b | F8a |
| G28 | Daftar karyawan: kolom shift, filter tersimpan, aksi massal shift/departemen/pengingat wajah | F8a | **BANGUN** | Produktivitas HR inti (aksi massal data, bukan approval) | FB-2b | F8a |
| G29 | Registrasi wajah: skor per pose, konsistensi, anti-spoof, saran ulang, foto absen per tanggal; (deteksi mirip ditunda) | F8a | **BANGUN** | Keamanan absensi; sub-item mirip **NANTI** (§4) | FB-2a | F8a |
| G30 | Ekspor absen per karyawan | F8a | **BANGUN** | Data inti HR | FB-2a | F8a |
| G31 | Koreksi absen web: pengajuan, keputusan, sesuaikan jam, batas 3/bulan, masuk payroll bulan depan | F8b | **BANGUN** | Kebenaran data + aturan persetujuan | FB-2a | F6, F8a, F8b |
| G32 | Antrean tinjauan: `?review=1`, KPI, aturan otomatis, label terlambat, alert gagal sinkron; (terima massal ditunda) | F8b | **BANGUN** | Kebenaran data absensi; sub-item massal **NANTI** (§4) | FB-2a | F8b |
| G33 | Kunci/buka rekap bulanan + legenda matriks H/T/C/S/A/L/O | F8b | **BANGUN** | Kebenaran data sebelum payroll | FB-2a | F8b |
| G34 | Evaluasi: Teguran/SP, pola, tenggat keputusan, ubah keputusan; (tanda tangan SP digital ditunda) | F8b | **BANGUN** | Alur evaluasi inti; sub-item e-sign **NANTI** (§4) | FB-2a | F8b |
| G35 | Jadwal: publikasi, salin minggu, konflik, seret-lepas, keterisian, notifikasi, isi dari cuti | F8b | **BANGUN** | Alur jadwal inti di mockup | FB-2b | F8b |
| G36 | Libur: kalender tahun, impor SKB, dialog dampak, kunci bulan payroll | F8b | **BANGUN** | Kebenaran hari kerja/cuti/payroll | FB-2b | F8b |
| G37 | Cuti web: kalender tim, saldo sebelum/sesudah, bentrok, wajib surat dokter, susulan, hari kerja rinci | F8b | **BANGUN** | Alur cuti inti + aturan | FB-3b | F8b, F4 |
| G38 | Kuota: hangus/carry over, aksi massal, periode, ledger | F8b | **BANGUN** | Kebenaran saldo cuti | FB-3b | F8b |
| G39 | Lembur: multi-karyawan, estimasi upah, override batas + alasan, atasan pemberi tugas | F8b | **BANGUN** | Alur lembur + kebenaran uang | FB-3b | F8b |
| G40 | Detail absen: minta klarifikasi dari web, peta, riwayat 30 hari, foto per tanggal | F8b | **BANGUN** | Alur klarifikasi absensi inti | FB-2a | F8b |
| G41 | Route periode payroll `/payrolls/period/{ym}` (tahap, tarik ulang, finalisasi massal, kunci, file bank) | F8c | **BANGUN** | Alur payroll inti | FB-4a | F8c |
| G42 | Evaluasi pra-finalisasi per kasus + tandai benar + riwayat | F8c | **BANGUN** | Kebenaran data payroll | FB-4a | F8c |
| G43 | Koreksi payroll: diff lama→baru, hitung ulang PPh 21, jejak audit | F8c | **BANGUN** | Kebenaran data + audit | FB-4a | F8c |
| G44 | Komponen gaji "berlaku untuk", tarif BPJS & metode PPh 21, jadwal payroll | F8c | **BANGUN** | Kebenaran perhitungan per tenant | FB-4a | F8c, F8e |
| G45 | Riwayat payroll per karyawan + grafik 12 bulan + ekspor | F8c | **BANGUN** | Data inti payroll | FB-4a | F8c |
| G46 | Slip: kirim ulang, watermark DRAF, terbilang, status dibuka | F8c | **BANGUN** | Alur slip inti | FB-4a | F8c, F4 |
| G47 | Reimburse: kategori, umur, bukti, minta revisi, tandai dibayar; (setuju massal ditolak) | F8c | **BANGUN** | Alur reimburse inti; sub-item massal **TOLAK** (§4) | FB-4b | F8c, F4 |
| G48 | Requisition: nomor TW-REQ, tanda tangan merah saat ditolak, versi ID/EN | F8c | **BANGUN** | Dokumen resmi ke pusat | FB-4b | F8c, F8g |
| G49 | Daftar pusat: IDR+NTD, kurs acuan, umur SLA, pengingat | F8c | **BANGUN** | Kebutuhan Taiwan; uang | FB-4b | F8c, F8g |
| G50 | Ekspor file bank, rekap Excel periode, buka-ulang periode (Admin + alasan) | F8c | **BANGUN** | Alur payroll inti | FB-4a | F8c |
| G51 | Pengumuman: draf/terjadwal, multi-departemen/shift, push, konfirmasi baca, lampiran, pratinjau | F8d | **BANGUN** | Alur pengumuman inti di mockup | FB-5 | F8d |
| G52 | Detail pengumuman: statistik baca per departemen + belum baca + pengingat | F8d | **BANGUN** | Bukti baca (compliance) | FB-5 | F8d |
| G53 | Dokumen: folder, kuota, akses per dept/role, versi, wajib diakui, pratinjau | F8d | **BANGUN** | Alur dokumen inti + kuota SaaS | FB-5 | F8d |
| G54 | Laporan: ekspor terakhir, jadwal otomatis, PDF konsisten, gabungan payroll+lembur | F8d | **BANGUN** | Laporan inti di mockup | FB-5 | F8d |
| G55 | Audit log: "Mencurigakan", baris sistem, ekspor diantrekan >90 hari | F8d | **BANGUN** | Keamanan | FB-5 | F8d |
| G56 | Notifikasi: status "sudah diputuskan oleh…", pengelompokan waktu; (Setujui langsung ditolak) | F8d | **BANGUN** | Alur notifikasi; sub-item **TOLAK** (§4) | FB-5 | F8d |
| G57 | Bantuan: konten artikel terkelola, tiket dukungan, jam layanan | F8d | **NANTI** | Produk helpdesk/CMS tersendiri; belum ada alur | — | F8d (halaman statis + kontak dari config G20) |
| G58 | Command palette: riwayat pencarian, hasil pengajuan + status, skeleton | F8d | **NANTI** | Kosmetik/kenyamanan | — | F8d (palette pakai `/search` yang ada) |
| G59 | Pengaturan Management: kartu "terkunci" + ringkasan nilai + tag "Perlu diatur" | F8d | **NANTI** | Kosmetik (turunan izin yang ada) | — | F8d, F8e (kartu non-aktif biasa) |
| G60 | Penyamaran turnover untuk Taiwan di controller | F8d | **BANGUN** | Privasi | FB-5 | F8d, F8g |
| G61 | Metrik dashboard admin + profil perusahaan (legal, NPWP, logo, bahasa) | F8e | **BANGUN** | Multi-tenant admin | FB-6a | F8e |
| G62 | Pengguna: reset sandi, izin efektif, sesi + keluarkan, nonaktifkan 2FA, undangan email | F8e | **BANGUN** | Keamanan akun | FB-6a | F8e, F8f |
| G63 | Pengaturan: kartu absensi wajah, notifikasi & pengingat; kantor: daftar lokasi + validasi | F8e | **BANGUN** | Konfigurasi tenant | FB-6a | F8e |
| G64 | Kebijakan cuti (lampiran, minimal pengajuan, berlaku untuk); jadwal: daftar shift + aturan lembur | F8e | **BANGUN** | Aturan cuti/lembur per tenant | FB-3b | F8e |
| G65 | Alur persetujuan: eskalasi otomatis + jenis "Koreksi absen" | F8e | **BANGUN** | Aturan persetujuan | FB-3a | F8e |
| G66 | Metrik platform dashboard super admin; (pendapatan berulang ditunda) | F8f | **BANGUN** | SaaS multi-tenant; sub-item revenue **NANTI** (§4) | FB-6b | F8f |
| G67 | Paket & kuota: model paket, katalog, `/subscriptions`, mendekati batas | F8f | **BANGUN** | SaaS multi-tenant (tanpa pembayaran) | FB-6b | F8f |
| G68 | Status layanan: health endpoint, insiden, antrean job, banner | F8f | **BANGUN** | Operasional SaaS (cek internal) | FB-6b | F8f |
| G69 | Tenant: wizard 5 langkah, detail bertab, modul per tenant, validasi kuota, blokir login tenant ditangguhkan; (tab Tagihan ditunda) | F8f | **BANGUN** | Multi-tenant inti + keamanan | FB-6b | F8f |
| G70 | Pengguna global: email tersamar + buka beraudit, filter, kolom tenant, paksa logout, matikan 2FA | F8f | **BANGUN** | Keamanan/privasi | FB-6b | F8f |
| G71 | Peran & izin: matriks, bandingkan, reset default, konfirmasi izin sensitif; (peran khusus ditunda) | F8f | **BANGUN** | Keamanan RBAC; sub-item custom role **NANTI** (§4) | FB-6b | F8f |
| G72 | Audit lintas tenant: filter tenant, diff, retensi 365 hari | F8f | **BANGUN** | Keamanan/audit | FB-6b | F8f |
| G73 | Integrasi: uji koneksi, rotasi kunci + masa tenggang, cek otomatis | F8f | **BANGUN** | Keamanan integrasi | FB-6b | F8f |
| G74 | Pengaturan platform: identitas, kebijakan sandi, masa token, pemeliharaan, retensi log | F8f | **BANGUN** | Keamanan + SaaS | FB-6b | F8f |
| G75 | Banner pemeliharaan/gangguan untuk tenant | F8f | **BANGUN** | Komunikasi operasional multi-tenant | FB-6b | F8f (menyambungkan ke shell F7) |
| G76 | Simpan zona waktu Asia/Taipei per akun, jam ganda, format angka | F8g | **BANGUN** | Kebutuhan Taiwan | FB-6c | F8g |
| G77 | Payload beranda pusat: tren headcount, biaya IDR+NTD, turnover, risiko, ringkasan PDF | F8g | **BANGUN** | Beranda inti Taiwan | FB-6c | F8g |
| G78 | Pengajuan ke pusat: Minta info + diskusi, kategori penolakan, IDR+NTD, riwayat, Barang/Dana; (Terjemahkan ditunda) | F8g | **BANGUN** | Alur pusat inti; sub-item **NANTI** (§4) | FB-6c | F8g |
| G79 | Penyamaran NIK/alamat/rekening untuk akun pusat + ringkasan 4 tile | F8g | **BANGUN** | Privasi | FB-6c | F8g |
| G80 | Konversi NTD di slip & laporan payroll, label Estimasi/Draf, ekspor ID/EN | F8g | **BANGUN** | Kebutuhan Taiwan; uang | FB-6c | F8g |
| G81 | Email ringkasan mingguan akun pusat; notifikasi via email; banner gagal email | F8g | **BANGUN** | Taiwan tidak memakai push mobile | FB-6c | F8g |
| G82 | 403 khas Taiwan (nama objek/halaman) + "Minta HRD mengubah" | F8g | **BANGUN** | Alur akses; tanpa kebocoran data | FB-6c | F8g |
| G83 | Halaman `/app` panduan, QR unduh, Google Play, ubah HP/email pribadi/kontak darurat/foto dari web | F8h | **BANGUN** | Alur akun karyawan di mockup | FB-1 | F8h |
| G84 | Sesi aktif (web + aplikasi) + keluarkan per perangkat | F8h | **BANGUN** | Keamanan akun | FB-1 | F8h |
| G85 | Teks 403 per modul dengan ringkasan data pribadi (nominal slip) | F8h | **TOLAK** | Membocorkan nominal slip pada respons 403 | — | F8h (403 generik tanpa nominal) |
| G86 | Render 403 karyawan di shell karyawan minimal (3 menu) + penyesuaian `PortalAccessTest` | F8h | **BANGUN** | Alur akses; tidak membocorkan menu | FB-1 | F8h |
| G87 | company_admin boleh CRUD karyawan di perusahaannya | F8a (detail) | **BANGUN** | Keputusan pemilik 18 Nov | FB-2b | F8a, F8e |

---

## 6. Pertanyaan untuk pemilik (VERIFIKASI)

1. **G56** Tombol "Setujui" langsung dari notifikasi: ditolak sementara (keputusan tanpa konteks). Setuju?
2. **G32** "Terima massal" tinjauan absen: ditunda karena mirip setujui massal. Boleh dibangun (bukan persetujuan, hanya menandai tinjauan)?
3. **G71** Peran khusus: ditunda. Perlu per tenant?
4. **G19** URL Google Play final (default: kosong → tombol disembunyikan).
5. **G68** Layanan pemantau uptime luar (ditunda) — pakai cek internal dulu?
6. **G2** Perusahaan mana yang mengaktifkan alur pusat saat rilis (default migrasi: hanya perusahaan kode `PTI` = aktif, lainnya nonaktif).
7. Endpoint lama `approvals.batch-overtimes` (setujui massal lembur) masih ada di `web/routes/web.php`; "setujui massal dihapus" → hapus endpoint-nya di FB-3a atau biarkan? (default FB-3a: biarkan, jangan diperluas).
