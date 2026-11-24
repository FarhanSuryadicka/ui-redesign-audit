# Fase P2-7 — Waktu: G40, G33, G34, G35, G36, G37, G38, lembur

> Repo: **web** · Jumlah temuan di fase ini: **12** · Dasar: audit 24 Nov 2026 (`LAPORAN-AUDIT.md`)
> Aturan kerja: `PROMPT-MASTER-FIX.md` (wajib dibaca dulu) dan `../plan/00-aturan-dan-cara-kerja.md`.

## Tujuan
Waktu: G40, G33, G34, G35, G36, G37, G38, lembur. Perbaiki **hanya** temuan yang tercantum di bawah. Jangan merapikan hal lain.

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
| A18 | W-WKT-02 | Mayor | G40 is not rendered: `history` (30 days), `mapPoint` and `tileConfig` (Leaflet map) are passed but unused. `attendances.request-clarification` ("Minta klarifikasi") is unused. The page is still full-page (O-F8b-1 default; acceptable). | AttendanceController.php:300-302; routes/web.php:409-410 | Add the map, the 30-day history, and a Minta klarifikasi button (decide-gated) |
| A19 | W-WKT-05 | Mayor | G33 lock is not built: `$lock` is passed but unused. `attendances.recap.lock/unlock` are unused, so there is no Kunci rekap button, lock banner or modal. | AttendanceRecapController.php:28-32; routes/web.php:363-368; attendances/recap.blade.php (no "lock") | Add the lock/unlock action + banner + padlock in the header |
| A20 | W-WKT-04 | Mayor | Matrix legend and letters still differ from the mockup. The legend is h/t/c/s/a/w with no `L` (Libur) and no `O` (Dinas luar); holidays render as "–". Legend swatches are empty `<i>` (colour only, no letter). Future days are blank instead of a grey dot. Total columns are `Hadir/Telat/Mnt telat/Alpa/Lembur` vs mockup `H/T/C·S/A`. The mockup's "Cetak" and "Ekspor Excel" are missing; "Laporan lengkap" (needs `view_reports`, while the page needs `view_attendance`) is shown instead. | app/Support/AttendanceMatrixLegend.php:14-21; attendances/matrix.blade.php:18-21,58-61,87-91,107; mockup web-management-waktu.html:275-290 | Add L/O to the legend service (G33), letters inside the legend chips, a dot for future days, and Cetak/Ekspor. Gate the report link with `@can`/permission |
| A21 | W-WKT-04/10 | Mayor | "Cuti" is coloured with product red (`--prs/--prd`); the mockup uses info (`.mx.c{background:var(--info-soft);color:var(--info)}`). Product red is reserved for the primary action and the active menu. | resources/css/clean-ui.css:649; leave_requests/index.blade.php:106,117; final/assets/hr.css `.mx.c` | Use `--ins/--in` (info tokens) |
| A22 | W-WKT-06 | Mayor | G34 is not wired: the `attendances.evaluation.warn` (Teguran/SP) and `attendances.warnings.pdf` routes are unused, and there is no pattern or deadline UI. | routes/web.php:375-380; attendances/evaluation.blade.php (only adjust/finalize) | Add the SP action + PDF link per employee |
| A23 | W-WKT-08 | Mayor | G35 is not wired: `schedules.publish`, `copy-week`, `auto-fill`, `conflicts` and `coverage` are unused, so there are no "Salin minggu lalu", "Publikasikan", conflict or coverage UI. | routes/web.php:439-448 | Add the toolbar actions + conflict/coverage rows |
| A24 | W-WKT-09 | Mayor | G36 is not wired: `holidays.impact`, `holidays.import.template/preview/process` are unused, so there is no "Impor SKB" or impact dialog. (The year calendar is rendered.) | routes/web.php:1001-1008 | Add the import wizard + the impact dialog before save/delete |
| A25 | W-WKT-10/11 | Mayor | G37/G9 context is unused. On the leave show page, `$context` (balance before→after, clash, requires doctor letter) is unused and **the attachment (`attachment_path`) is not shown at all**. `leave-requests.team-calendar` and `leave-requests.context` are unused. The list lacks the mockup "Hari" column and "saldo sebelum → sesudah". | LeaveRequestController.php:454-461; app/Models/LeaveRequest.php:31; leave_requests/show.blade.php (no "attachment"); leave_requests/index.blade.php:184-191 | Render `$context`, an attachment link, and Hari + saldo columns |
| A26 | W-WKT-12/13 | Mayor | G38 is not wired: `leave-requests.quotas.bulk-adjust` is unused. `$expiring` (quotas) and `$ledger` (detail) are passed but unused. W-WKT-13 has no "Sesuaikan kuota" form; adjust exists only in the quotas rail. | routes/web.php:472-473; LeaveRequestController.php:159,195,205-207; quota_detail_modal.blade.php (no adjust-quota) | Add the bulk-adjust bar, the "Hangus ≤30 hari" tile, a ledger table and a `manageQuota`-gated adjust form on the detail page |
| A27 | W-WKT-12 | Mayor | The "Ajukan cuti" header button is shown to every viewer, including Taiwan (read-only) and anyone with view access but no `manage_leave`. The plan forbids it for Taiwan. The "Atur kebijakan" link to `settings.leave-policy` is also ungated. | leave_requests/quotas.blade.php:11-14,237; compare leave_requests/index.blade.php:18 (gated correctly) | Wrap both in the same gate as index:18 / `@can('manageQuota')` |
| A28 | W-WKT-15 | Mayor | The mockup's per-row "Total bulan ini / 40 j" bar column is missing (capacity is shown only in a side panel). There is no over-limit banner, no "Ekspor", and no "Estimasi upah" tile tied to `overtimes.estimate`. `overtimes.cancel` (G39) is unused. | overtimes/index.blade.php:83-90,192-201; routes/web.php:490,496; mockup web-management-waktu.html:570-605 | Add the column with `.prog`, the banner when `summary.over_limit>0`, and a cancel action for pending rows |
| A29 | W-WKT-01 | Mayor | The table lacks the mockup columns `Shift` and `Wajah` (face score with threshold colour). The KPI row shows `WFH` instead of `Cuti / izin`, and "Hadir" has no `/total · %`. The review subtitle says "kasus hari ini" but counts the whole month range. | attendances/index.blade.php:9,70-90,249-256; mockup web-management-waktu.html:103-147 | Add Shift + Wajah (score < threshold = `--dg` + text), a Cuti/izin tile, and fix the copy |

## Cek lulus (centang satu per satu di laporan)
- [x] Setiap ID di atas punya status: **diperbaiki** (commit + test), **tidak terbukti** (alasan), atau **ditunda** (alasan + butuh keputusan siapa).
- [x] Test baru ada dan lulus; gate repo hijau.
- [ ] Screenshot Terang dan Gelap layar yang disentuh sudah dibandingkan dengan mockup (belum diuji: screenshot dan uji manual browser/HP ditunda untuk pemilik di akhir proyek).
- [x] Tidak ada hex warna baru di layar/komponen, tidak ada string "PTI", "Perseverance", "Sapa", "BCA", "4821" yang baru.
- [x] Tidak ada file di luar kebutuhan temuan yang berubah.

## Laporan akhir
Format `../plan/00-aturan-dan-cara-kerja.md` §9, ditambah tabel: `ID | status | commit | test | catatan`.
