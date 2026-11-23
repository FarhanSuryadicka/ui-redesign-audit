# Fase P0-1 — Data hilang saat simpan (profil perusahaan, jenis cuti, atasan langsung, komponen gaji)

> Repo: **web** · Jumlah temuan di fase ini: **5** · Dasar: audit 24 Nov 2026 (`LAPORAN-AUDIT.md`)
> Aturan kerja: `PROMPT-MASTER-FIX.md` (wajib dibaca dulu) dan `../plan/00-aturan-dan-cara-kerja.md`.

## Tujuan
Data hilang saat simpan (profil perusahaan, jenis cuti, atasan langsung, komponen gaji). Perbaiki **hanya** temuan yang tercantum di bawah. Jangan merapikan hal lain.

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

### Sumber: `raw/audit-web-f7-f8h-f8e.md`

| ID | Layar | Severity | Temuan | Bukti | Usulan perbaikan |
|---|---|---|---|---|---|
| ADM-2 | W-ADM-06 | Bug | **Data loss.** The company form has no `legal_name`/`npwp` inputs, and `updateCompany` writes `$validated['legal_name'] ?? null` and `npwp ?? null`, so each save nulls them. | `settings/company.blade.php:41-213`; `SettingController.php:217-218` | Render the G61 fields (+`default_locale`, logo with `enctype`), or keep the old values in the controller. |
| ADM-3 | W-ADM-01/06 | Bug | The config-health item "Profil Perusahaan" needs legal_name + npwp + logo, none of which can be set from the UI, so it can never pass. | `ConfigHealthService.php:25-26`; `dashboard/_admin.blade.php:73-74` | Same fix as ADM-2. |
| ADM-5 | W-ADM-09 | Bug | **Data loss.** The leave-type editor has no `min_notice_days`, `applies_to` or `attachment_min_days`, and `updateLeaveType` writes `0`, `'all'` and `null` on every save (G64). | `settings/leave-policy.blade.php`; `SettingController.php:489-491,521-523` | Add the 3 fields. |

### Sumber: `raw/audit-web-f8ab.md`

| ID | Layar | Severity | Temuan | Bukti | Usulan perbaikan |
|---|---|---|---|---|---|
| A06 | W-SDM-09 | Bug | The "Atasan langsung" select loads `Employee::orderBy('name')->limit(300)`. On edit, if the stored manager is outside the first 300 names, no option is selected and saving sends empty. `EmployeeWriter::update` then writes `direct_manager_id = null`, silently erasing data. The list also includes resigned employees. | employees/edit.blade.php:294; employees/create.blade.php:313; app/Services/Employees/EmployeeWriter.php:237 (validated() written as-is) | Load active employees with no hard limit, or always include the current `direct_manager_id`. Move the query to the controller |

### Sumber: `raw/audit-web-f8cd.md`

| ID | Layar | Severity | Temuan | Bukti | Usulan perbaikan |
|---|---|---|---|---|---|
| B06 | W-KEU-08 | Bug | Drawer edit komponen tidak punya `applies_to_type`/`applies_to_values`; `updateComponent` menulis `?? 'all'`/`?? null` → tiap simpan menghapus cakupan "Berlaku untuk" yang tersimpan (pola lesson 2). | `app/Http/Controllers/PayrollComponentController.php:146-147`; `resources/views/payrolls/components.blade.php:200-250` (tidak ada field applies_to) | Tambah field "Berlaku untuk" (G44) atau kirim hidden nilai lama. |

## Cek lulus (centang satu per satu di laporan)
- [ ] Setiap ID di atas punya status: **diperbaiki** (commit + test), **tidak terbukti** (alasan), atau **ditunda** (alasan + butuh keputusan siapa).
- [ ] Test baru ada dan lulus; gate repo hijau.
- [ ] Screenshot Terang dan Gelap layar yang disentuh sudah dibandingkan dengan mockup (atau tertulis "belum diuji: <alasan>" dan status fase BELUM SELESAI).
- [ ] Tidak ada hex warna baru di layar/komponen, tidak ada string "PTI", "Perseverance", "Sapa", "BCA", "4821" yang baru.
- [ ] Tidak ada file di luar kebutuhan temuan yang berubah.

## Laporan akhir
Format `../plan/00-aturan-dan-cara-kerja.md` §9, ditambah tabel: `ID | status | commit | test | catatan`.
