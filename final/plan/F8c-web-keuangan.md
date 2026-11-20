# F8c · Web — Keuangan (W-KEU-01 … W-KEU-15)

Ikuti `00-aturan-dan-cara-kerja.md`. Token `01`. Komponen `02` Bagian B (ID `B-n`, dibuat di F7 — **dipakai, jangan ditulis ulang**). Mockup: `final/web-management-keuangan.html` (+ `web-admin.html` W-ADM-12 untuk komponen gaji). Repo `C:\PROJECT\External\System HR\web\`, branch `redesign/ui-v2`.

## Pembaruan 18 Nov — gap yang kini dibangun

Keputusan pemilik 18 Nov: gap yang dibutuhkan **dibangun** di fase backend (FB) sebelum fase ini. Daftar lengkap: `FB-00-triase-gap.md`.

**Prasyarat backend:** FB-3a (G2), FB-4a (G41–G46, G50), FB-4b (G47–G49) selesai.

| G | Layar / fallback lama | Kini dibangun penuh | FB |
|---|---|---|---|
| G41, G50 | Periode via wizard lama | `/payrolls/period/{ym}`, tahap, kunci, file bank, rekap, buka-ulang (W-KEU-03/06/07) | FB-4a |
| G42 | Evaluasi sederhana | Evaluasi per kasus + tandai benar (W-KEU-04) | FB-4a |
| G43 | Koreksi tanpa diff | Diff lama→baru + PPh 21 otomatis (W-KEU-05) | FB-4a |
| G44 | Komponen dasar | "Berlaku untuk", tarif BPJS, metode PPh 21 (W-KEU-08) | FB-4a |
| G45, G46 | Riwayat/slip dasar | Grafik 12 bulan, kirim ulang, DRAF, status dibuka (W-KEU-10/11) | FB-4a |
| G47 | Reimburse dasar | Kategori, umur, bukti, minta revisi, tandai dibayar (W-KEU-12/13) | FB-4b |
| G48, G49 | Requisition/daftar pusat dasar | Nomor TW-REQ, IDR+NTD, kurs, SLA (W-KEU-14/15) | FB-4b |
| G2 | Menu pusat selalu tampil | Hanya bila toggle aktif | FB-3a |

**Tetap fallback:** G47 setuju massal (TOLAK).

Teks lama di bawah yang berbunyi "jangan dibangun / pakai fallback" untuk G yang BANGUN dianggap digantikan oleh bagian ini; bila ragu, ikuti bagian ini dan `FB-00-triase-gap.md`.

## 1. Tujuan

Menggambar ulang modul **Keuangan**: payroll (ringkasan, buat periode, evaluasi pra-finalisasi, koreksi, komponen gaji, ringkasan departemen, riwayat karyawan, slip) dan **reimburse** (lokal: satu keputusan; ke pusat Taiwan: 4 tahap, hanya bila fitur aktif).

Aturan (00 §3 butir 9):
- **Reimburse lokal** (`type = reimburse`) = **satu keputusan** oleh General Manager / Asisten GM / Management. Teks: `Menunggu GM / Management`. **Tanpa** Tier 1/2/3, tahap Finance, aturan ">Rp 5 jt".
- **Pengajuan ke pusat** (`type = central_request`) = Karyawan → R&D Software Engineering Leader → General Manager → CEO → Kantor Pusat Taiwan; **alur khusus** (tag `Alur khusus · aktif untuk perusahaan tertentu (PTI)`), tampil hanya bila fitur aktif. Toggle per perusahaan (G2) **belum ada** → perilaku kode sekarang tetap (selalu tersedia); jangan membuat toggle di fase ini.
- Slip & nominal: angka tabular (`num`), uang `Rp 5.200.000`.

Fase ini hanya tampilan; tidak mengubah route, controller, policy, validasi, perhitungan payroll.

## 2. Prasyarat

- F7 selesai (11 file `components/ui/*` ada; `ls resources/views/components/ui`). F8a/F8b tidak wajib.
- Branch `redesign/ui-v2`, `git status` bersih, gate baseline dicatat.
- Data uji: seed `RealisticDataSeeder` / `ReimbursementSeeder` (`php artisan migrate --seed`); akun `hrd@aranus.local`, `taiwan@aranus.local`; role lain di `database/seeders/UserSeeder.php`.
- Keputusan terbuka: O-F8c-1, O-F8c-2 (akhir file); tanpa jawaban → ikuti "default".

## 3. File wajib dibaca

Mockup `web-management-keuangan.html` W-KEU-01 … 15 dan `web-admin.html` W-ADM-12 (terang+gelap + catatan). `02` B-1…B-13.

Kode:
- `routes/web.php` baris 70–110 (reimbursements), 285–335 (payrolls).
- `app/Http/Controllers/{PayrollController (index 30, history 172, show 196, slip 252, generate 285, markAsPaid 315, departmentSummary 278+), PayrollEntryController (create 91, store, calculateData), PayrollPeriodController (periodWizard 37, storePeriod), PayrollEvaluationController (evaluation 38), PayrollCorrectionController (correction 29, updateCorrection), PayrollComponentController (components 75, storeComponent, updateComponent, seedDefaultComponents), ReimbursementController (index 25, show 128, approve, approveTier1/2/3, disburseTier4 ±247, reject ±183, markSent, markPaid, pdf, printRequisition 405)}.php`.
- `app/Policies/{PayrollPolicy,ReimbursementPolicy}.php`, `app/Services/{ApprovalAuthorizationService,ReimbursementApprovalService,PayrollService}.php` (baca saja).
- `app/Http/Requests/Payroll/*` (aturan validasi di §6).
- Views: `payrolls/{index,create,period,evaluation,correction,components,department_summary,history,show,slip,pdf}.blade.php`, `reimbursements/{index,show,print}.blade.php`, `reports/reimbursements.blade.php` (hanya baca; milik F8d).
- Tes: `tests/Feature/{PayrollManagementTest,PayrollComponentsTest,PayrollCalculationTest,PayrollDetailPageTest,PayrollHistoryTest,ReimbursementManagementTest,ReimbursementFourTierApprovalTest,ReimbursementReportTest,RbacAuthorizationTest,AuthorizationPolicyTest,I18nLocalizationTest}.php` (+ `ls tests/Feature | grep -i payroll`).

## 4. File boleh diubah / dibuat

**MODIFY** (`web\`): `resources/views/payrolls/{index,create,period,evaluation,correction,components,department_summary,history,show,slip}.blade.php`, `resources/views/reimbursements/{index,show}.blade.php`, `resources/css/clean-ui.css` (kelas halaman di bawah blok "Redesign v2"), `lang/en.json`, tes yang ekspektasi teksnya berubah.

**MODIFY terbatas**: `resources/views/reimbursements/print.blade.php` dan `resources/views/payrolls/pdf.blade.php` — **hanya** bila mengganti teks nama tenant/PTI yang hard-code; halaman cetak berdiri sendiri (hex di `<style>` lokal untuk kertas diperbolehkan per 02 B-15 "payrolls/*, emails/* hanya hex per 01 §10").

**BARU**: tidak ada.

**JANGAN diubah**: `routes/*`, semua controller/service/policy/request/model/migrasi; rumus perhitungan; nama route `reimbursements.tier-1`, `tier-2`, `tier-3`, `disburse-tier-4` (dipakai API & tes — hanya teks tampilan yang boleh berubah); nama field form; `resources/views/payrolls/pdf.blade.php` struktur PDF (dipakai ekspor).

## 5. Langkah bernomor

Satu langkah = satu perubahan; tiap langkah ada **cek:**. Gate penuh sebelum tiap commit.

### Grup A — payroll (W-KEU-01 … 07, 09, 10)

1. `payrolls/index.blade.php` (W-KEU-01): sekarang daftar per karyawan (`Karyawan | Gaji pokok | Tunjangan | Potongan | Gaji bersih | Status | Aksi`; query `search`, `department_id`, `status`, `year`). Restyle: `x-ui.page-header` (`Payroll`; aksi `Komponen gaji` → `payrolls.components`, `Per departemen` → `payrolls.department-summary`, `Buat periode` → `payrolls.period` **hanya bila** `Gate::allows('manage', \App\Models\Payroll::class)`), kartu **Periode aktif** dengan tahap horizontal (`Tarik data → Evaluasi pra-finalisasi → Finalisasi & slip → Pembayaran`) hanya dari data yang ada di view (`$statusCounts` draft/generated/paid), tile angka, tabel B-4. **cek:** `php artisan test --compact --filter="PayrollManagementTest|PayrollDetailPageTest"`.
2. `payrolls/period.blade.php` + `payrolls/create.blade.php` (W-KEU-02): wizard `payrolls.period` (GET) / `payrolls.period.store` (POST; `StorePayrollPeriodRequest`: `period_month` 1–12, `period_year` 2000–2100, `employee_ids` array min 1, `status` ∈ `draft,generated`) dan form per karyawan `payrolls.create`/`payrolls.store`. Restyle ke B-7 (3 blok: Periode, Karyawan, Opsi; ringkasan kanan). Pesan "Periode November sudah ada" hanya bila server mengirimnya.
3. **W-KEU-03 / 06 / 07 (halaman `/payrolls/period/{ym}`)**: **route ini TIDAK ADA** (G41). Jangan membuatnya. Fungsi yang ada: daftar per periode di `payrolls.index?year=…`, detail per karyawan `payrolls.show`, tombol `payrolls.generate` (terbitkan, hanya status `draft`) dan `payrolls.mark-paid` (hanya status `generated`). Tampilkan aksi-aksi itu di `payrolls/index.blade.php` & `show.blade.php` dengan gaya baru; modal finalisasi (B-9) hanya membungkus aksi per-payroll yang sudah ada.
4. `payrolls/evaluation.blade.php` (W-KEU-04): `GET /payrolls/evaluation` (`department_id`) — daftar aturan/kasus yang sekarang dihasilkan controller. Restyle ke B-3/B-4 dengan **kasus yang ada saja**; `Tandai benar`/`Riwayat evaluasi`/`Finalisasi (2 tersisa)` = G42 → jangan ditampilkan.
5. `payrolls/correction.blade.php` (W-KEU-05): `GET/POST /payrolls/{payroll}/correction` (`payrolls.correction`, `payrolls.update-correction`); validasi: `correction_reason` required min 3 max 500; `basic_salary` required numeric ≥0; `allowances[]`/`deductions[]` (`name` ≤100, `amount` ≥0, `description` ≤255). Restyle ke B-7; kolom `Lama → Baru` + selisih = tampilan klien dari nilai yang ada (JS ringan) **hanya bila** nilai lama tersedia di view; PPh 21 otomatis = G43 → jangan menulis kalimat itu.
6. `payrolls/department_summary.blade.php` (W-KEU-09): batang horizontal per departemen (SVG/CSS dengan `var(--…)`), tabel; pilih bulan lewat query yang ada.
7. `payrolls/history.blade.php` (W-KEU-10): kolom sekarang `Periode | Slip | Total bersih | Terakhir diperbarui | Status`; query `search`, `year`, `status` (∈ `paid,generated,draft,partial`), `department_id`. Grafik garis 12 bulan + penanda kenaikan = G45 → tidak dibangun; gunakan `x-partial` sparkline yang ada (`components/sparkline.blade.php`) hanya bila data tersedia.
8. `payrolls/show.blade.php` + `slip.blade.php` (W-KEU-11): tata slip pratinjau (kertas A4 di atas latar abu); aksi yang ada: `Unduh PDF` (`payrolls.pdf`), `Cetak` (`window.print()` + CSS `@media print` menyembunyikan shell). `Kirim ulang`, watermark `DRAF`, terbilang = G46 → tidak dibangun. **Nama perusahaan di slip**: ambil dari data (company/office setting yang sudah dipakai view), jangan menulis string PTI baru.
9. `payrolls/components.blade.php` (W-KEU-08): kolom sekarang `Komponen | Jenis | Metode Hitung | Nominal Bawaan | Kena Pajak | Pemakaian Slip | Status | Aksi`. Restyle B-4 + modal/drawer edit (B-8/B-9) memakai form yang sudah ada (`payrolls.components.store` POST, `payrolls.components.update` PUT, `payrolls.components.seed` POST). Validasi: `name` required max 120; `type` ∈ `allowance,deduction`; `calculation` ∈ `fixed,percentage,formula`; `default_amount` ≥0; `code` unik huruf kecil/angka/garis bawah (pesan server). Kolom `Berlaku untuk` dan tarif BPJS/PPh = G44.

> Commit grup A.

### Grup B — reimburse (W-KEU-12 … 15)

10. `reimbursements/index.blade.php` (W-KEU-12, 15): query `type` (`reimburse|central_request`), `status`, `search`, `department_id`; kolom sekarang `Pemohon | Jenis | Keperluan | Total | Status | Aksi`. Tab/chip jenis: `Reimburse` dan (bila ada `central_request`) `Pengajuan ke pusat`. Reimburse lokal: status `Menunggu GM / Management` (warn+clock), `Disetujui`, `Dibayar` (ok), `Ditolak` (dg). **Tidak ada** kolom "Posisi tahap" untuk lokal. Pengajuan ke pusat: kolom `Tahap` = `R&D Leader → GM → CEO → Taiwan` dengan tahap aktif (ikon+teks); banner `Alur khusus · aktif untuk perusahaan tertentu (PTI)`. Nilai **TWD** & kurs, umur SLA 5/7 hari = G49 → hanya tampilkan `amount_twd` bila sudah ada di view. **cek:** `php artisan test --compact --filter=ReimbursementManagementTest`.
11. `reimbursements/show.blade.php` (W-KEU-13): detail halaman penuh (bukan drawer). **Dua kartu keputusan saja:**
    a. `type = reimburse`: **satu** kartu `Keputusan GM / Management` (POST `reimbursements.approve`; tolak POST `reimbursements.reject` dengan `decision_note` required min 3 max 500; catatan setuju opsional). Jangan menampilkan kartu Tier 1–4.
    b. `type = central_request`: stepper **4 tahap** + kartu tahap aktif. Ganti teks tampilan "Tier N" → `Tahap N` (daftar di langkah 12). Rute `tier-1/2/3`, `disburse-tier-4` **tidak berubah**.
    **cek:** `grep -n "Tier" resources/views/reimbursements/show.blade.php` → hanya di komentar Blade (`{{-- --}}`) dan nama route.
12. Ganti teks tampilan di `reimbursements/show.blade.php` (kunci `__()` dan isi `lang/en.json` ikut): `Tier 1: R&D Leader` → `Tahap 1: R&D Leader`; `Tier 2: Management/HRD` → `Tahap 2: General Manager`; `Tier 3: CEO` → `Tahap 3: CEO`; `Tier 4: Taiwan (PAID)` → `Tahap 4: Kantor Pusat Taiwan`; judul kartu `Tier 1: Rekomendasi Teknis (R&D Leader)` → `Tahap 1: Rekomendasi Teknis (R&D Leader)`; `Tier 2: Verifikasi Manajemen (GM & Asisten)` → `Tahap 2: Persetujuan General Manager / Asisten GM`; `Tier 3: Otorisasi Final Eksekutif (CEO)` → `Tahap 3: Persetujuan CEO`; `Tier 4: Pencairan Dana HQ Taiwan (Disbursement)` → `Tahap 4: Persetujuan Kantor Pusat Taiwan`; tombol `Setujui Tier 1/2` → `Setujui tahap 1/2`; `Setujui & Teruskan ke GM (Tier 2)` → `Setujui & teruskan ke General Manager`; `…ke CEO (Tier 3)` → `Setujui & teruskan ke CEO`; `Otorisasi & Teruskan ke Taiwan HQ (Tier 4)` → `Setujui & teruskan ke Kantor Pusat Taiwan`; `Status Otorisasi 4-Tier` → `Status persetujuan 4 tahap`; riwayat `Tier 4: Disetujui Kantor Pusat Taiwan` dst → `Tahap 4: …`. Perbarui **satu** tes: `tests/Feature/ReimbursementFourTierApprovalTest.php` baris ±330 (`Tier 1: Direkomendasikan R&amp;D Leader` → `Tahap 1: Direkomendasikan R&amp;D Leader`). Jangan melemahkan assertion izin di file itu. (O-F8c-1: bila pemilik menolak rename, lewati langkah ini dan 11.b tetap kata "Tier" hanya pada cabang `central_request`.)
13. `reimbursements/print.blade.php` (W-KEU-14, formulir Payment Requisition): halaman cetak mandiri. Yang diubah **hanya**: nama perusahaan/alamat hard-code → data dinamis yang sudah tersedia di view; urutan tanda tangan mengikuti kode (Leader → GM → CEO → Taiwan). Stempel `PAID` memakai `public/images/stamp-paid.png` (sudah ada). Jangan mengubah font/hex cetak.

> Commit grup B.

### Grup C — bahasa & tes

14. Teks baru → `__()` + `lang/en.json`; `php scripts/check-translations.php lang/en.json app resources/views`.
15. Perbarui tes yang ekspektasi teksnya berubah (hanya teks). Gate penuh.

## 6. Spesifikasi per layar

Matriks izin (diverifikasi: `routes/web.php`, `PayrollPolicy`, `ReimbursementPolicy`, seeder):

| Fitur | super_admin | manager_hrd | company_admin | ceo | rd_leader | taiwan_account |
|---|---|---|---|---|---|---|
| `/payrolls`, `/payrolls/history`, `/payrolls/components`, `/payrolls/department-summary`, `/payrolls/evaluation`, `/payrolls/{id}`, `/slip`, `/pdf` (lihat: `PayrollPolicy::viewAny` = baca-saja Taiwan, super_admin, atau `manage_payroll`) | ya | ya | ya | **403** | **403** | ya (baca) |
| buat/ubah periode, komponen, koreksi, generate, mark-paid (`role:super_admin,company_admin,manager_hrd` + `manage_payroll`; `manage` menolak Taiwan) | ya | ya | ya | 403 | 403 | 403 |
| `/reimbursements` lihat (`ReimbursementPolicy::viewAny`) | ya | ya | ya* | ya | ya | ya |
| setuju/tolak **reimburse lokal** (GM atau `approve_reimbursements`, bukan rd_leader/ceo/taiwan) | ya | ya | ya* | 403 | 403 | 403 |
| tahap 1 (R&D Leader) / 2 (GM) / 3 (CEO) / 4 (Taiwan) `central_request` (`approveTier`) | ya (semua) | tahap 2 | 403 | tahap 3 | tahap 1 | tahap 4 |

\*`company_admin` memiliki `manage_reimbursements` dan `approve_reimbursements` (seeder) dan lolos `hasPermission`; verifikasi dengan login sebelum menulis teks `403` di UI.

> Taiwan: banner `Mode baca saja` (shell F7); semua tombol tulis payroll disembunyikan/dinonaktifkan dengan ikon gembok + alasan (`Hanya HRD/Finance`), kecuali keputusan tahap 4 `central_request` (aksi tulis satu-satunya, F8g).

---

### W-KEU-01 · Payroll · ringkasan

- **Route:** `payrolls.index` · `GET /payrolls` · `PayrollController@index` (`search`, `department_id`, `status`, `year`). **View:** `payrolls/index.blade.php`. **Role:** matriks (tanpa CEO/rd_leader).
- **Layout:** `x-ui.page-header` (`Payroll`; subjudul `Periode aktif {bulan tahun}` bila diketahui) → kartu periode aktif (tahap horizontal dari `$statusCounts`; tombol aksi utama sesuai tahap: `Buat periode`/`Cek evaluasi`/`Terbitkan`) → tile KPI (total, draf, diterbitkan, dibayar) → tabel B-4.
- **State:** kosong → `x-ui.empty` `Belum ada periode payroll` + `Buat periode` (bila berhak); error → flash; Taiwan → tanpa tombol; tanpa izin → 403 F7 (CEO).
- **Gelap:** token. Nominal `.num` rata kanan.

### W-KEU-02 · Buat periode payroll

- **Route:** `payrolls.period` `GET /payrolls/period` + `payrolls.period.store` `POST /payrolls/period` (`PayrollPeriodController@periodWizard/storePeriod`); alternatif `payrolls.create` `GET /payrolls/create` + `payrolls.store` (`PayrollEntryController`). **View:** `payrolls/period.blade.php`, `payrolls/create.blade.php`. **Role:** `manage_payroll` non-Taiwan.
- **Layout:** header (`Buat periode payroll`; subjudul `Data absensi & lembur yang sudah disetujui akan ditarik otomatis.`) → bagian `Periode` (bulan, tahun; hint `Satu bulan hanya boleh punya satu periode.`) → `Karyawan` (pilih; `employee_ids` min 1) → `Opsi` (`status` draft/generated) → ringkasan kanan (jumlah karyawan; **estimasi biaya hanya bila server mengirim**) → `.sticky-act`.
- **Validasi:** lihat langkah 2. Galat → `is-invalid` + `err`.
- **State:** loading tombol saat submit.

### W-KEU-03 · Periode detail — **USULAN (G41)**

Route `/payrolls/period/{ym}` tidak ada. Jangan dibangun. Substitusi: daftar di `payrolls.index` (langkah 3).

### W-KEU-04 · Evaluasi pra-finalisasi

- **Route:** `payrolls.evaluation` · `GET /payrolls/evaluation` (`department_id`) · `PayrollEvaluationController@evaluation`. **View:** `payrolls/evaluation.blade.php`.
- **Layout:** header (`Evaluasi pra-finalisasi`) → tile ringkas dari data controller → daftar kasus (kartu B-3; ikon + teks jenis; tautan ke `payrolls.correction` untuk perbaikan).
- **State:** kosong → `x-ui.empty` `Tidak ada yang perlu dicek`; Taiwan → daftar tanpa tombol.
- **USULAN:** `Tandai benar`, riwayat evaluasi, panel bukti, tombol `Finalisasi (n tersisa)` yang terkunci (G42).

### W-KEU-05 · Koreksi payroll

- **Route:** `payrolls.correction` `GET /payrolls/{payroll}/correction`; `payrolls.update-correction` `POST` (`PayrollCorrectionController`). **View:** `payrolls/correction.blade.php`. **Role:** `manage_payroll` non-Taiwan.
- **Layout:** `← Evaluasi` → header (inisial + nama + `kode · posisi · departemen · periode`) → tabel komponen (kolom `Komponen`, `Lama`, `Baru` input) → `Alasan koreksi` (`correction_reason`, wajib) → `.sticky-act` (`Batal`, `Simpan koreksi`).
- **Validasi:** langkah 5. Tombol simpan dinonaktifkan bila alasan kosong (klien) + `err` `Alasan wajib diisi.` (server: min 3).
- **State:** periode final (status `paid`) → server menolak; tampilkan banner `Periode terkunci` bila `$payroll->status === 'paid'` (data ada).

### W-KEU-06 · Finalisasi & terbitkan slip — dukungan parsial

- **Route:** aksi per payroll `payrolls.generate` (`POST /payrolls/{payroll}/generate`, syarat status `draft`), `payrolls.mark-paid` (`POST …/mark-paid`, syarat `generated`). Halaman periode (`/payrolls/period/2026-11`) **tidak ada** (G41).
- **View:** modal B-9 di `payrolls/show.blade.php` / `index.blade.php`: judul `Terbitkan slip gaji`, ringkasan angka bersih payroll itu, checkbox `Saya sudah memeriksa angka ini` (klien) → tombol `Terbitkan` (primary). Teks konsekuensi: `Slip akan terbit dan tidak dapat diubah.`
- **State:** gagal → flash error; sukses → toast flash.

### W-KEU-07 · Periode terkunci — **USULAN (G41/G50)**

Tidak ada route. Jangan dibangun. Tampilan status `Dibayar` (ikon gembok) pada baris payroll `paid` di daftar.

### W-KEU-08 · Komponen gaji

- **Route:** `payrolls.components` · `GET /payrolls/components`; `payrolls.components.store` (`POST`), `payrolls.components.update` (`PUT /payrolls/components/{payrollComponent}`), `payrolls.components.seed` (`POST …/seed-defaults`). `PayrollComponentController`. **View:** `payrolls/components.blade.php`. **Role:** lihat: matriks (Taiwan baca); ubah: `manage_payroll`.
- **Layout:** header (`Komponen gaji`; subjudul jumlah) + `Tambah komponen` → chip jenis (`Semua`, `Pendapatan` = `allowance`, `Potongan` = `deduction`) → tabel (langkah 9) → drawer edit (B-8) dengan field `Nama`, `Kode`, `Jenis`, `Metode Hitung`, `Nominal Bawaan`, `Kena Pajak`.
- **State:** kosong → `x-ui.empty` `Belum ada komponen` + tombol `Komponen standar Indonesia` (POST `seed`); nonaktif → baris redup + teks `Nonaktif`.
- **USULAN:** `Berlaku untuk`, tarif BPJS/PPh21, banner tarif baru (G44).

### W-KEU-09 · Ringkasan per departemen

- **Route:** `payrolls.department-summary` · `GET /payrolls/department-summary` · `PayrollController@departmentSummary`. **View:** `payrolls/department_summary.blade.php`.
- **Layout:** header (`Ringkasan per departemen`; subjudul periode; pilih bulan) → kartu batang horizontal biaya bruto → tabel (departemen, karyawan, bruto, lembur, bersih). Label kuning (`--wr`) bila lembur per orang > 16 jam **hanya bila** data tersedia.
- **State:** kosong → `x-ui.empty` `Belum ada data periode ini`.

### W-KEU-10 · Riwayat payroll karyawan

- **Route:** `payrolls.history` · `GET /payrolls/history` (`search`, `year`, `status`, `department_id`) · `PayrollController@history`. **View:** `payrolls/history.blade.php`.
- **Layout:** header (`Riwayat payroll`; filter) → tabel (`Periode`, `Slip`, `Total bersih`, `Terakhir diperbarui`, `Status`, tautan).
- **USULAN:** header per-karyawan `?employee=PTI-0241`, grafik 12 bulan, kolom `vs bln lalu` (G45).

### W-KEU-11 · Slip gaji

- **Route:** `payrolls.slip` `GET /payrolls/{payroll}/slip`, `payrolls.pdf` `GET /payrolls/{payroll}/pdf`, `payrolls.show` `GET /payrolls/{payroll}`. **View:** `payrolls/slip.blade.php`, `show.blade.php`.
- **Layout:** header (`Slip gaji · {nama}`; subjudul periode) + aksi (`Unduh PDF`, `Cetak`) → kertas A4 (`.paper`, dua kolom Pendapatan/Potongan, bersih besar) → bar kecil rekening bila ada.
- **State:** `Rekening: belum diisi` (teks `--dg`) bila kosong; cetak: shell tersembunyi (`@media print`).
- **USULAN:** `Kirim ulang`, watermark `DRAF`, terbilang, "dibuka karyawan" (G46).

### W-KEU-12 · Reimburse · daftar

- **Route:** `reimbursements.index` · `GET /reimbursements?type=reimburse` · `ReimbursementController@index`. **View:** `reimbursements/index.blade.php`. **Role:** matriks.
- **Layout:** header (`Reimburse`; subjudul `Satu keputusan oleh General Manager / Asisten GM / Management`; aksi `Ekspor` bila ada) → tile (Menunggu = `summary['pending_count']`, Disetujui, Dibayar bulan ini, Ditolak) → tab status → tabel (kolom langkah 10; nominal tebal rata kanan; umur ≥3 hari kuning bila data ada).
- **Aksi baris:** `Buka` → `reimbursements.show`. Aksi massal "Setujui" = USULAN (G47).
- **State:** kosong tab → `x-ui.empty` `Tidak ada reimburse menunggu`.

### W-KEU-13 · Reimburse · detail

- **Route:** `reimbursements.show` · `GET /reimbursements/{reimbursement}`; aksi: `approve` (`POST …/approve`), `reject` (`POST …/reject`; `decision_note` required min 3 max 500), `mark-paid`, `mark-sent`, `pdf`, `print-requisition`. **View:** `reimbursements/show.blade.php` (halaman penuh).
- **Layout:** header (nomor `reimbursement_number`, jenis, pemohon, status) → kiri: rincian item + bukti (`attachments`, foto/PDF) → kanan: kartu keputusan (lokal: satu kartu; pusat: stepper+kartu tahap) → catatan.
- **State:** tanpa bukti → `alert warn` `Tidak ada bukti terlampir` (tombol setuju tetap sesuai perilaku controller; jangan menambah blokir); sudah diputuskan → status + nama pemutus (`decidedBy`).
- **USULAN:** `Minta revisi`, kategori, `Tandai dibayar` oleh Finance dari drawer (G47; `mark-paid` route ada — tampilkan hanya bila sudah ada di view).

### W-KEU-14 · Cetak permintaan dana (requisition)

- **Route:** `reimbursements.print-requisition` · `GET /reimbursements/{reimbursement}/print-requisition` · `ReimbursementController@printRequisition` (view `reimbursements.print`). **Role:** yang boleh melihat reimbursement.
- **Layout:** toolbar (`Kembali ke detail`, `Cetak A4 / Simpan PDF`) → kertas dwibahasa (kode: ikuti `print.blade.php`); kolom tanda tangan Leader → GM → CEO → Taiwan dari data persetujuan; stempel `PAID` bila `paid`.
- **USULAN:** nomor `TW-REQ`, baris tanda tangan merah saat ditolak (G48).

### W-KEU-15 · Pengajuan ke pusat (Taiwan)

- **Route:** `reimbursements.index` `?type=central_request`. **View:** `reimbursements/index.blade.php` (tab pusat).
- **Layout:** header (`Pengajuan ke pusat`; subjudul `PTI → kantor pusat Taiwan · Leader → GM → CEO → Taiwan Account`; tag `Alur khusus · aktif untuk perusahaan tertentu (PTI)`) → kartu info `Tahap pusat dipegang Taiwan Account. HR hanya memantau.` (tanpa nama orang) → tab (`Menunggu Taiwan` = status `pending_taiwan`/`sent_to_central`, `Di tahap PTI`, `Disetujui`, `Ditolak`) → tabel (`Pemohon`, `Jenis`, `Keperluan`, `Total`, `Tahap`, `Status`).
- **State:** kosong → `x-ui.empty` `Belum ada pengajuan` + `Pengajuan baru` hanya bila ada route buat (tidak ada di web; **jangan tampilkan**).
- **USULAN:** kolom IDR+NTD, kurs, umur SLA, tombol pengingat (G49).

## 7. Potongan kode

**Kode 1 — status reimburse lokal (satu keputusan):**
```blade
@php
    $isCentral = $reimbursement->type === 'central_request';
    $localPill = ['pending' => ['warn', 'clock', __('Menunggu GM / Management')], 'approved' => ['ok', 'check', __('Disetujui')], 'paid' => ['ok', 'check', __('Dibayar')], 'rejected' => ['dg', 'x', __('Ditolak')]];
@endphp
@unless ($isCentral)
    @php [$tone, $icon, $label] = $localPill[$reimbursement->status] ?? ['n', 'minus', $reimbursement->status]; @endphp
    <x-ui.status :tone="$tone" :icon="$icon">{{ $label }}</x-ui.status>
@endunless
```
(VERIFIKASI nilai `status` reimburse lokal: `grep -n "'pending'\|'approved'\|'paid'" app/Services/ReimbursementApprovalService.php`.)

**Kode 2 — stepper 4 tahap hanya untuk `central_request`:**
```blade
@if ($reimbursement->type === 'central_request')
    <ol class="steps" aria-label="{{ __('Tahap persetujuan') }}">
        @foreach ([
            ['key' => 'lead', 'label' => __('R&D Leader'), 'at' => $reimbursement->lead_approved_at],
            ['key' => 'gm', 'label' => __('General Manager'), 'at' => $reimbursement->gm_approved_at],
            ['key' => 'ceo', 'label' => __('CEO'), 'at' => $reimbursement->ceo_approved_at],
            ['key' => 'taiwan', 'label' => __('Kantor Pusat Taiwan'), 'at' => $reimbursement->taiwan_approved_at],
        ] as $i => $step)
            <li class="step {{ $step['at'] ? 'done' : '' }}">
                <span class="n">{{ $i + 1 }}</span> {{ __('Tahap :n', ['n' => $i + 1]) }}: {{ $step['label'] }}
                @if ($step['at'])<small>{{ $step['at']->translatedFormat('d M Y, H:i') }}</small>@endif
            </li>
        @endforeach
    </ol>
@endif
```

**Kode 3 — kartu keputusan reimburse lokal (satu kartu, tanpa tier):**
```blade
@if ($canApprove && $reimbursement->type === 'reimburse' && $reimbursement->status === 'pending')
<x-ui.card :title="__('Keputusan GM / Management')">
    <form method="POST" action="{{ route('reimbursements.reject', $reimbursement) }}" data-confirm="{{ __('Tolak pengajuan ini?') }}">
        @csrf
        <x-ui.field name="decision_note" :label="__('Catatan untuk pengaju')" :hint="__('Wajib diisi bila menolak.')" />
        <x-ui.button variant="danger" type="submit" icon="x">{{ __('Tolak') }}</x-ui.button>
    </form>
    <form method="POST" action="{{ route('reimbursements.approve', $reimbursement) }}">@csrf
        <x-ui.button variant="ok" type="submit" icon="check">{{ __('Setujui') }}</x-ui.button>
    </form>
</x-ui.card>
@endif
```
(VERIFIKASI: nama field/aturan `approve` di `ReimbursementController` baris ±150–180: `grep -n "function approve" -A25`.)

**Kode 4 — slip (kertas A4 di atas latar abu):**
```css
.paper{max-width:794px;margin:0 auto;background:var(--sf);color:var(--ink);border-radius:6px;box-shadow:var(--shadow-lg);padding:40px 44px}
.paper .cols{display:grid;grid-template-columns:1fr 1fr;gap:28px}
@media print{.sidebar,.topbar,.sidebar-backdrop,.alert{display:none!important}.paper{box-shadow:none;border-radius:0}}
```

## 8. Cek lulus

Gate (dari `web\`): [ ] `vendor/bin/pint --test` [ ] `vendor/bin/phpstan analyse --memory-limit=2G --no-progress` [ ] `php artisan test --compact` [ ] `php scripts/check-translations.php lang/en.json app resources/views`.

Grep:
- [ ] `grep -rniE "tier [123]|tier 1|tier 2|tier 3|tier 4" resources/views/payrolls resources/views/reimbursements/index.blade.php resources/views/reimbursements/show.blade.php` → kosong (hanya komentar Blade `{{-- --}}` diperbolehkan; cek manual).
- [ ] `grep -rniE "finance|persetujuan atasan|> ?Rp 5|5\.000\.000" resources/views/reimbursements resources/views/payrolls` → kosong (kata "Finance" boleh hanya di label peran data).
- [ ] `grep -rnE "#[0-9A-Fa-f]{6}\b|E0182D|8B0D1A" resources/views/payrolls/index.blade.php resources/views/payrolls/period.blade.php resources/views/payrolls/create.blade.php resources/views/payrolls/evaluation.blade.php resources/views/payrolls/correction.blade.php resources/views/payrolls/components.blade.php resources/views/payrolls/department_summary.blade.php resources/views/payrolls/history.blade.php resources/views/payrolls/show.blade.php resources/views/reimbursements/index.blade.php resources/views/reimbursements/show.blade.php` → kosong (halaman cetak `slip`/`print`/`pdf` dikecualikan bila hex hanya di `<style>` cetak).
- [ ] `grep -rniE "perseverance|pti\.co\.id" resources/views/payrolls/index.blade.php resources/views/reimbursements/index.blade.php resources/views/reimbursements/show.blade.php` → kosong.
- [ ] `grep -rn "payrolls/period/" resources routes` → kosong (route periode tidak dibuat).
- [ ] `git diff --stat -- routes app` → kosong.

Screenshot terang + gelap (1280 px):
- [ ] W-KEU-01 (hrd; taiwan baca-saja) · [ ] W-KEU-02 (galat validasi) · [ ] W-KEU-04 · [ ] W-KEU-05 (alasan kosong → tombol nonaktif) · [ ] W-KEU-06 (modal terbitkan) · [ ] W-KEU-08 (+ drawer edit) · [ ] W-KEU-09 · [ ] W-KEU-10 · [ ] W-KEU-11 (layar + preview cetak) · [ ] W-KEU-12 (tiap status) · [ ] W-KEU-13 (lokal: satu kartu; pusat: stepper 4 tahap) · [ ] W-KEU-14 (preview cetak) · [ ] W-KEU-15.
- [ ] CEO membuka `/payrolls` → 403 F7. [ ] Reimburse lokal **tidak** menampilkan stepper. [ ] Status selalu ikon + teks; Tolak/gagal = `--dg`.

## 9. Commit

Di `web\` branch `redesign/ui-v2`, tanpa `Co-Authored-By`, tanpa push:
1. `feat(payroll): restyle payroll summary, period wizard, evaluation, correction and components` (langkah 1–9)
2. `feat(reimbursement): single-decision local flow and four-stage central request copy` (langkah 10–13)
3. `test(ui): update expectations for restyled finance screens` (langkah 14–15)

## 10. Pitfalls (konkret dari kode)

1. **`reimbursements/show.blade.php` berisi teks "Tier 1–4"** (kartu keputusan, stepper, riwayat) dan **`ReimbursementFourTierApprovalTest` baris ±330 mengunci `Tier 1: Direkomendasikan R&amp;D Leader`**. Mengganti ke "Tahap" mengharuskan memperbarui tes itu (hanya teks). Jangan mengubah nama route `tier-1/2/3`, `disburse-tier-4` dan `approveTier` di policy — tes API/policy (`AuthorizationPolicyTest`, `ReimbursementFourTierApprovalTest`) memakainya.
2. **Reimburse lokal tidak punya stepper**: `ReimbursementPolicy::approve` memutus lokal oleh GM atau `approve_reimbursements` (kecuali rd_leader/ceo/taiwan). Jangan menampilkan tombol untuk role tersebut.
3. **Taiwan + payroll**: `PayrollPolicy::viewAny` mengizinkan `isReadOnlyViewer()`; `manage` menolak. Banyak halaman payroll bisa dibuka Taiwan; tombol tulis harus tidak tampil (policy tetap penjaga).
4. **Tidak ada `/payrolls/period/{ym}`**: route `payrolls.period` (tanpa parameter) adalah wizard buat periode. Menambah `{ym}` menabrak `payrolls.show` (`/payrolls/{payroll}`) — jangan.
5. **Status payroll** hanya `draft → generated → paid` (+ `partial` di filter riwayat). Jangan menampilkan tahap "Evaluasi/Finalisasi" sebagai status data; itu hanya penjelasan di UI dan harus memetakan ke aksi yang ada.
6. **`correction`**: `correction_reason` wajib min 3; bila periode `paid`, server menolak — banner terkunci hanya tampilan.
7. **Nominal**: pakai helper format yang sudah dipakai view (mis. `number_format(... ,0,',','.')` atau `CompactNumber`); jangan memformat ulang tanda desimal secara berbeda antar halaman. Angka `.num` tabular, rata kanan `.r`.
8. **Halaman cetak (`print`, `slip` cetak, `pdf`)**: font Geist/hex lokal di `<style>` adalah untuk kertas; jangan memaksa token CSS aplikasi ke `pdf.blade.php` (dipakai generator PDF tanpa Vite).
9. **Data nama perusahaan** pada slip/requisition jangan di-hard-code "PT Perseverance Technology Indonesia" (mockup menulis itu sebagai contoh).
10. **`manage_payroll`** dimiliki manager_hrd dan company_admin (seeder) — keduanya menyatu di layar ini; tidak ada perbedaan tampilan.
11. **SweetAlert**: tombol generate/mark-paid/approve memakai `data-confirm`; pertahankan atribut agar konfirmasi tetap jalan.
12. **Checker terjemahan**: kunci grup `payrolls.*` dilewati; kalimat bebas wajib di `lang/en.json`. Teks dengan `:n` pakai placeholder.
13. **`reports/reimbursements.blade.php`** menampilkan status reimburse juga; `ReimbursementReportTest` memeriksa teks — perubahan label status di F8c harus konsisten dengan laporan (cek `grep -rn "Menunggu" resources/views/reports/reimbursements.blade.php`) atau jangan mengubah label di sana (F8d).
14. **Hex**: tile pastel & status memakai token `--tile1..4`, `--oks/--ok`, `--wrs/--wr`, `--dgs/--dg`; jangan hex.

## Daftar G baru (F8c) — G41–G50

| ID | Kebutuhan | Dipakai di |
|---|---|---|
| G41 | Halaman/route periode payroll `/payrolls/period/{ym}` (tahap, tarik data/tarik ulang, finalisasi massal, periode terkunci + file bank/PDF/rekap, "dibuka karyawan") | W-KEU-03/06/07 |
| G42 | Evaluasi pra-finalisasi berbasis kasus: aturan, bukti per kasus, `Tandai benar`, riwayat evaluasi, finalisasi terkunci sampai semua diputuskan | W-KEU-04 |
| G43 | Koreksi payroll: diff lama→baru dengan selisih, hitung ulang PPh 21 otomatis, jejak audit tampil | W-KEU-05 |
| G44 | Komponen gaji: kolom "Berlaku untuk", pengaturan tarif BPJS & metode PPh 21, jadwal payroll, banner tarif baru | W-KEU-08, W-ADM-12 |
| G45 | Riwayat payroll per karyawan: header karyawan, grafik 12 bulan, penanda kenaikan, kolom vs bulan lalu, ekspor | W-KEU-10 |
| G46 | Slip: kirim ulang, watermark DRAF, terbilang, status dibuka karyawan | W-KEU-11 |
| G47 | Reimburse: kategori, umur, bukti terstruktur, `Minta revisi`, aksi massal setuju, tombol `Tandai dibayar` Finance di detail | W-KEU-12/13 |
| G48 | Requisition: nomor TW-REQ, baris tanda tangan merah saat ditolak, versi ID/EN dari portal Taiwan | W-KEU-14 |
| G49 | Daftar pusat: kolom IDR+NTD, kurs acuan, umur SLA 5/7 hari, pengingat | W-KEU-15, W-TW-03 |
| G50 | Ekspor file bank, rekap Excel periode, buka-ulang periode (Admin, dengan alasan) | W-KEU-07 |

**Keputusan pemilik:** **O-F8c-1** ganti teks "Tier N" → "Tahap N" pada alur `central_request` (default: ganti; butuh update 1 tes). **O-F8c-2** `company_admin` memutus reimburse lokal atau tidak (seeder memberi `approve_reimbursements`; mockup W-KEU-12 hanya menyebut GM/Asisten GM/Management; default: ikuti policy apa adanya, jangan ubah).
