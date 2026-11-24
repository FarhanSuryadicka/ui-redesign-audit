# Fase P3-3 — Deviasi visual dan minor web: modul SDM, waktu, keuangan, perusahaan, super admin, Taiwan (sisa temuan)

> Repo: **web** · Jumlah temuan di fase ini: **31** · Dasar: audit 24 Nov 2026 (`LAPORAN-AUDIT.md`)
> Aturan kerja: `PROMPT-MASTER-FIX.md` (wajib dibaca dulu) dan `../plan/00-aturan-dan-cara-kerja.md`.

## Tujuan
Deviasi visual dan minor web: modul SDM, waktu, keuangan, perusahaan, super admin, Taiwan (sisa temuan). Perbaiki **hanya** temuan yang tercantum di bawah. Jangan merapikan hal lain.

## Cara mengerjakan (urut, jangan dilewati)
1. **Konfirmasi tiap temuan di kode dulu.** Buka file:line di kolom "Bukti". Bila temuan tidak terbukti (kode sudah benar / sudah berbeda), tulis "tidak terbukti" di laporan dan lewati. Jangan menebak.
2. Untuk temuan yang terbukti: perbaiki di lapisan paling sempit yang bertanggung jawab (surgical patch). Ikuti kolom "Usulan perbaikan" bila masuk akal; bila ada cara lebih sederhana yang setara, pakai itu dan catat alasannya.
3. **Tulis test** untuk setiap bug perilaku (web: feature test PHPUnit; mobile: test Jest di `src/**/__tests__`).
   - Bug "data hilang": test "simpan tanpa field X → nilai lama tetap".
   - Bug 500/403/422: test status HTTP yang benar per peran.
   - Test izin/keamanan yang sudah ada **tidak boleh dilemahkan atau dihapus**.
4. Jalankan gate repo (lihat PROMPT-MASTER-FIX §Gate). Gagal → perbaiki, maksimal 3 percobaan per masalah, lalu BERHENTI dan tulis alasannya.
5. **Cek visual (wajib):** jalankan aplikasi (lihat `TUTORIAL-SETUP-RUNTIME.md`), buka tiap layar yang disentuh, ambil screenshot Terang dan Gelap (web: 1280 px dan 375 px; mobile: 390 px), bandingkan dengan mockup memakai daftar cek `../plan/00-aturan-dan-cara-kerja.md` §7. Simpan screenshot di luar repo.
   Tidak bisa menjalankan aplikasi → status fase **BELUM SELESAI**, bukan SELESAI.
6. Commit kecil per kelompok temuan, Conventional Commits, bahasa Inggris. Atribusi commit mengikuti aturan di PROMPT-MASTER-FIX.

## Temuan yang harus ditangani

### Sumber: `raw/audit-web-f8ab.md`

| ID | Layar | Severity | Temuan | Bukti | Usulan perbaikan |
|---|---|---|---|---|---|
| A30 | W-SDM-06 | Minor | 9 columns with min-widths summing to ~1116 px exceed the content width at 1280 px with the sidebar, so the table scrolls horizontally. The mockup claims it fits without scrolling. | employees/index.blade.php:140-152 | Drop min-widths / merge columns as in the mockup |
| A33 | W-SDM-08 | Minor | Attendance history status shows the `check` icon for late (tone warn). Face score is always `ok`/check, even below the threshold. | employees/show.blade.php:782-793 | Use clock/alert for late. Use `dg`+alert when the score is below threshold |
| A34 | W-WKT-02 | Minor | Raw hex in the view (`#18181b`, `#fff`) breaks the token rule and dark-mode parity. | attendances/show.blade.php:102,123 | `var(--inv)` / `var(--on-inv)` |
| A35 | W-SDM-01 | Minor | `tile sm no` is an undefined class (only dg/in/mt/ok/vi/wr exist). The "Tinjau" link for late attendance points to the approvals inbox, which has no attendance items. | dashboard.blade.php:239,439 | Use `dg`. Link to `attendances.index?review=1` |
| A36 | W-WKT-10 | Minor | The calendar department `<select class="input sm">` uses an undefined `.input` class, so it renders unstyled. | leave_requests/index.blade.php:65 | `class="inp sm"` |
| A37 | W-SDM-06/09 | Minor | DB queries inside Blade (shift and manager lists) bypass the controller and the query budget. | employees/create.blade.php:300,313; edit.blade.php:281,294 | Pass from `EmployeeController@create/edit` |
| A38 | W-SDM-14 | Minor | Action gating uses `role->permissions->contains('manage_employees')` while the routes also require `role:super_admin,company_admin,manager_hrd`. This could show buttons that 403 for another role holding the permission. | face-enrollments/index.blade.php:10,113; show.blade.php:31-32; routes/web.php:344 | Use `Gate::allows('manage', EmployeeFace::class)` |

### Sumber: `raw/audit-web-f8cd.md`

| ID | Layar | Severity | Temuan | Bukti | Usulan perbaikan |
|---|---|---|---|---|---|
| m01 | banyak | Minor | Nama aplikasi "Sapa" hard-code (laporan F8c bilang sudah dinetralkan). | `announcements/index:72,170`; `create:28,126`; `edit:162`; `reimbursements/index:326,342`; `print:395`; `audit-logs/show:50`; `notifications/index:66`; `help/index:76,107` | Pakai `config('product.mobile_name')`/"aplikasi mobile". |
| m02 | W-KEU-01/02 | Minor | Kelas tak terdefinisi `mb16`, `alert-txt` → kartu periode menempel tile. | `payrolls/index.blade.php:67`; `period.blade.php:146,148` | Pakai util yang ada / margin token. |
| m03 | W-KEU-04/11/12/13 | Minor | Status tanpa ikon (hanya titik/pill): reimburse daftar/detail `pill wr <i>`; payroll detail `pill pr` (merah produk sebagai status); evaluasi `paid=in, generated=ok` (terbalik vs index `paid=ok, generated=info`). Spec lokal: `Menunggu` warn+clock, `Disetujui` ok. | `reimbursements/index.blade.php:204-215`; `show.blade.php:12-23`; `payrolls/show.blade.php:11-15`; `evaluation.blade.php:151-156` | Pakai `x-ui.status` dengan ikon, tone konsisten. |
| m04 | W-KEU-13 | Minor | Kartu Tahap 4 `background: rgba(225,29,72,.02)` hard-code + border `var(--pr)`. | `reimbursements/show.blade.php:498` | Token (`--prs`) / kartu biasa. |
| m05 | W-PRS-01 | Minor | Label "Pinned" (Inggris) di samping judul; spec "Disematkan". | `announcements/index.blade.php:145` | `__('Disematkan')`. |
| m06 | W-KEU-04 | Minor | Tautan "Atur alur persetujuan" tampil untuk Taiwan (read-only) → 403 (`authorizeCompanyPolicy`). Tombol aksi aturan juga tidak disembunyikan untuk Taiwan. | `payrolls/evaluation.blade.php:88,123-127`; `SettingController.php:575-579` | Bungkus `@can('manage', Payroll::class)`. |
| m07 | W-PRS-09 | Minor | `$masked` (G60) dikirim tapi tak dirender (tanpa label "Disamarkan" untuk Taiwan). | `ReportController.php:315,330`; grep turnover = 0 | Badge info bila masked. |
| m08 | W-PRS-12 | Minor | Diff audit: kunci field mentah (`$key`), nilai baru tanpa teks "+" (hanya warna), JSON mentah tanpa penyamaran. | `audit-logs/show.blade.php:87-97,117-123`; `clean-ui.css:842-843` | Label ramah + ikon `minus/plus`. |
| m09 | W-KEU-05 | Minor | Banner "Periode terkunci" tak pernah tampil (controller 403 untuk `paid`). | `payrolls/correction.blade.php:56-64`; `PayrollCorrectionController.php:36` | Hapus atau ubah controller ke mode baca. |
| m10 | W-KEU-09 | Minor | Tabel tanpa kolom Lembur/org & Lembur Rp, tanpa label kuning >16 jam (mockup). | `payrolls/department_summary.blade.php:87-92` | Tambah bila data ada. |
| m11 | W-KEU-12 | Minor | Kosong = baris tabel teks biasa, bukan `x-ui.empty`; teks "Tidak ada reimburse menunggu" tidak dipakai. | `reimbursements/index.blade.php:322-328` | `x-ui.empty`. |
| m12 | W-KEU-14 | Minor | `<html lang="id">` hard-code walau `?lang=en`; tidak ada tautan versi EN (G48). | `reimbursements/print.blade.php:2`; `ReimbursementController.php:493-496` | `lang="{{ $lang }}"` + tombol ID/EN. |
| m13 | W-PRS-08 | Minor | Wajah tidak cocok ditampilkan `warn`+`clock` (bukan gagal `dg`+`x`). | `reports/attendances.blade.php:210-211` | Tone `dg`. |
| m14 | W-PRS-07 | Minor | Kunci `'tone'` di `$reportItems` tak dipakai (semua ikon netral). | `reports/index.blade.php:99-162,185` | Hapus atau pakai `tile {{tone}}`. |

### Sumber: `raw/audit-web-f8fg.md`

| ID | Layar | Severity | Temuan | Bukti | Usulan perbaikan |
|---|---|---|---|---|---|
| F28 | W-TW-18 | Minor | The HR change request always posts `target_type=employee` and no `target_id`, even for a 403 from payroll/attendance/leave pages. HRD cannot tell which record was meant. | errors/403.blade.php:37-38; AppServiceProvider.php:131-135; StoreHrChangeRequestRequest.php:24-27 | Derive target_type/id from the route in the composer. |
| F29 | W-TW-08 | Minor | The recap "Unduh Detail Harian"/"Unduh Excel" buttons are shown unconditionally to Taiwan (route only needs `view_attendance`). This contradicts the O-F8g-1 default (export hidden) and the F8g report claim "tanpa tautan ekspor". | attendances/recap.blade.php:27-34; routes/web.php:369-372 | Wrap in `@unless(auth()->user()->isReadOnlyViewer())` or obtain an explicit owner decision allowing export. |
| F30 | W-TW-04 | Minor | `amount_twd` is not prefilled from the rate (mockup "Otomatis dari kurs Rp 505; boleh diubah"). The panel uses a hard-coded brand rgba background, which ignores dark mode tokens. The panel is also shown to super_admin. | reimbursements/show.blade.php:497-498,512 | Prefill from `ExchangeRate` (IDR→NTD), use `var(--prs)` and limit the panel to Taiwan. |
| F31 | W-SA-12 | Minor | Legacy app name "Sapa" is hard-coded in integration labels ("Firebase Cloud Messaging & Sapa", "Token API Sapa"). | settings/integrations.blade.php:75,80,101,131 | Use `config('product.name')`. |
| F32 | W-SA-04 | Minor | Plan option label "Lifetime Free (Internal PTI)" uses tenant branding in platform UI. | companies/edit.blade.php:73 | Label "Lifetime Free (Internal)". |
| F33 | W-SA-09 | Minor | Invalid tile tones: `pr` and `n`. `.tile` defines only ok/wr/dg/in/mt/vi, so CEO (`n`) and company_admin (`pr`) fall back to the brand-red default tile. | roles/index.blade.php:8-10; resources/css/clean-ui.css:192-193 | Use `mt`/`vi`/`in` etc. |
| F34 | W-SA-03/04 | Minor | `max_employees` input `max="50000"` vs validator `max:100000`. | companies/create.blade.php:84; edit.blade.php:92; CompanyController.php:74,173 | Align to 100000. |
| F35 | W-SA-02 | Minor | The tile "Bebas biaya" counts `is_free_tier`; spec/mockup expect "Uji coba" (trial) and status pills with counts (Semua/Aktif/Uji coba/Ditangguhkan). A `<select>` + "Filter" submit is used instead. | companies/index.blade.php:17-22,37-44; web-superadmin.html:83 | Add a trial count and pill filters with counts. |
| F36 | W-SA-06 | Minor | The view runs `Company::pluck('name','id')` inline instead of eager-loading `company`. | users/index.blade.php:7-8 | Move to the controller (`with('company')`). |
| F38 | W-SA-04 | Minor | The modal's MutationObserver focuses "Batal", but `app.js` then calls `panel.focus()` in the same rAF, so the initial focus ends on the dialog, not on Batal (spec: fokus awal Batal). | companies/edit.blade.php:155-161; resources/js/app.js:519 | Focus `[autofocus]` inside the panel in app.js, or set `autofocus` on Batal. |

## Cek lulus (centang satu per satu di laporan)
- [x] Setiap ID di atas punya status: **diperbaiki** (commit + test), **tidak terbukti** (alasan), atau **ditunda** (alasan + butuh keputusan siapa).
- [x] Test baru ada dan lulus; gate repo hijau (`AuditP33DeviationsTest`, pint ok, phpstan passed 0 errors, npm run build ok).
- [ ] Screenshot Terang dan Gelap layar yang disentuh sudah dibandingkan dengan mockup (belum diuji: lingkungan headless CLI tanpa display native browser, pengujian visual 1280px & 375px ditunda untuk pemilik).
- [x] Tidak ada hex warna baru di layar/komponen, tidak ada string "PTI", "Perseverance", "Sapa", "BCA", "4821" yang baru.
- [x] Tidak ada file di luar kebutuhan temuan yang berubah.

## Laporan akhir
Format `../plan/00-aturan-dan-cara-kerja.md` §9, ditambah tabel: `ID | status | commit | test | catatan`.
