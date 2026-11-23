# Fase P1-4 — KPI dan hitungan salah (kartu CEO, KPI pengumuman, chip Taiwan, paket tenant)

> Repo: **web** · Jumlah temuan di fase ini: **7** · Dasar: audit 24 Nov 2026 (`LAPORAN-AUDIT.md`)
> Aturan kerja: `PROMPT-MASTER-FIX.md` (wajib dibaca dulu) dan `../plan/00-aturan-dan-cara-kerja.md`.

## Tujuan
KPI dan hitungan salah (kartu CEO, KPI pengumuman, chip Taiwan, paket tenant). Perbaiki **hanya** temuan yang tercantum di bawah. Jangan merapikan hal lain.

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
| A05 | W-SDM-02 | Bug | The CEO card "Pengajuan ke pusat tahap CEO" shows `pending_reimbursements`, which counts all reimbursements with `status='pending'` (local, waiting for GM), not the CEO stage. The prepared `role_payload['ceo_pending']` (items with requester, amount, age, url, plus the month/quarter/year period) is ignored. | dashboard/_ceo.blade.php:3,78-86; DashboardController.php:92,529; app/Services/DashboardRolePayloadService.php:24-73,167-172 | Render `$role_payload['ceo_pending']['items']` with a `Tinjau` link to `url`, plus the period selector `?period=` |

### Sumber: `raw/audit-web-f8cd.md`

| ID | Layar | Severity | Temuan | Bukti | Usulan perbaikan |
|---|---|---|---|---|---|
| B13 | W-PRS-01 | Bug | KPI Diterbitkan/Terjadwal/Draf dihitung dari `getCollection()` halaman aktif (maks 15), bukan total. (lesson 8) | `announcements/index.blade.php:22-25,29-32` | Hitung di controller (count per status). |
| B14 | W-KEU-04 | Bug | Tile ":count karyawan terdampak" memakai `$payrolls->count()` (semua payroll periode), bukan karyawan yang kena aturan. | `payrolls/evaluation.blade.php:73` | Pakai union `affected` dari rules non-ok. |

### Sumber: `raw/audit-web-f8fg.md`

| ID | Layar | Severity | Temuan | Bukti | Usulan perbaikan |
|---|---|---|---|---|---|
| F04 | W-TW-03 | Bug | Wrong counts. (a) The summary counts behind the Taiwan chips/stats use an unfiltered `$baseQuery`, so on `?type=central_request` the counts for "Di tahap PTI/Disetujui/Dibayar/Ditolak" include local reimburse rows while the table below does not. (b) "Di tahap PTI" (`status=pending`) includes `pending_taiwan`, so items waiting for Taiwan appear in both "Menunggu Taiwan" and "Di tahap PTI" (the list and the count). | ReimbursementController.php:95,113-123; reimbursements/index.blade.php:116-130 | Scope the summary to the active `type`. For Taiwan, map "Di tahap PTI" to `pending_lead,pending_gm,pending_ceo` only. |
| F05 | W-SA-04 | Bug | Edit form plan `<select>` only offers 5 hard-coded values. Companies created via `SettingController` get `subscription_plan='basic'`, which has no matching option, so the select shows "Starter (SaaS)" and saving silently rewrites the plan. `plan_id` (G67 `Plan` model) is never set from the UI. | companies/edit.blade.php:69-75; app/Http/Controllers/SettingController.php:245; app/Models/Company.php:58 | Render options from `Plan` (G67) or add the current value as a selected option when it is not in the list. |
| F06 | W-SA-03 | Bug (minor) | `@checked(old('create_admin','1') === '1')`: after a validation error with "create admin" unchecked, the old input has no key, so the default `'1'` re-checks the box. The resubmit then requires admin_name/email/password, which the user had opted out of. | companies/create.blade.php:110 | Use `old('create_admin', session()->hasOldInput() ? null : '1')`. |
| F07 | W-TW-01 | Bug (minor) | The risk "pengajuan pusat menunggu > N hari" links to `?status=sent_central`. That value is not in the controller whitelist, so the filter is ignored and the "Buka" button shows every request. | app/Services/TaiwanDashboardService.php:268; ReimbursementController.php:93 | Link to `['type'=>'central_request','status'=>'sent_to_central','sla'=>'breach']`. |

## Cek lulus (centang satu per satu di laporan)
- [ ] Setiap ID di atas punya status: **diperbaiki** (commit + test), **tidak terbukti** (alasan), atau **ditunda** (alasan + butuh keputusan siapa).
- [ ] Test baru ada dan lulus; gate repo hijau.
- [ ] Screenshot Terang dan Gelap layar yang disentuh sudah dibandingkan dengan mockup (atau tertulis "belum diuji: <alasan>" dan status fase BELUM SELESAI).
- [ ] Tidak ada hex warna baru di layar/komponen, tidak ada string "PTI", "Perseverance", "Sapa", "BCA", "4821" yang baru.
- [ ] Tidak ada file di luar kebutuhan temuan yang berubah.

## Laporan akhir
Format `../plan/00-aturan-dan-cara-kerja.md` §9, ditambah tabel: `ID | status | commit | test | catatan`.
