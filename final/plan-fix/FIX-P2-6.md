# Fase P2-6 — SDM: dashboard (G21), inbox (G22), resign (G25), impor (G23), dept/posisi (G26/27), skor wajah (G29)

> Repo: **web** · Jumlah temuan di fase ini: **9** · Dasar: audit 24 Nov 2026 (`LAPORAN-AUDIT.md`)
> Aturan kerja: `PROMPT-MASTER-FIX.md` (wajib dibaca dulu) dan `../plan/00-aturan-dan-cara-kerja.md`.

## Tujuan
SDM: dashboard (G21), inbox (G22), resign (G25), impor (G23), dept/posisi (G26/27), skor wajah (G29). Perbaiki **hanya** temuan yang tercantum di bawah. Jangan merapikan hal lain.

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
| A09 | W-SDM-01 | Mayor | The G21 payload is computed but never rendered: `role_payload.payroll_ring` (4-stage ring), `absent` (+ the `dashboard.remind-absent` "Ingatkan" route), `announcements`, `corrections` count. `dashboard.summary-pdf` ("Unduh ringkasan") is also unused. | DashboardController.php:588,610; DashboardRolePayloadService.php:76-176; routes/web.php:136-141; `grep role_payload resources/views` → 0 | Build the mockup cards: Payroll ring, Belum absen + Ingatkan, Pengumuman list, Koreksi absen row, Unduh ringkasan button |
| A10 | W-SDM-01 | Mayor | Layout differs from the mockup. KPI row is `Karyawan aktif / Kehadiran rata-rata / Jam lembur / Estimasi payroll` instead of mockup `Hadir hari ini / Terlambat / Cuti & izin / Belum absen`. "Perlu tindakan" is in the right rail, not the left. "Kehadiran minggu ini", "Ulang tahun", "Kontrak habis" cards are replaced by "Agenda 30 hari" and a contract-warning banner. There is an extra "Buka laporan" button. | dashboard.blade.php:41-130,210-497 vs web-management.html:63-158 | Reorder to the mockup (W-SDM-01 §6 of the plan, Kode 1) |
| A11 | W-SDM-03/04 | Mayor | G22 deep link: the controller validates `?open=type_id` and passes `$openRequestId`, but the view and JS never use it, so the first row is always selected. Inbox has no `attendance_correction` items (controller builds only leave, overtime, reimbursement). | ApprovalController.php:243-284 (compact incl. `openRequestId`), :128,167,203; approvals/index.blade.php (no `openRequestId`) | In JS, select `[data-id="{{ $openRequestId }}"]` on load. Add correction items and a "Koreksi absen" chip |
| A12 | W-SDM-03 | Mayor | The "Setujui semua lembur (:count)" bulk button is still present. The later rule in FB-00 §4 (Sub-G22: "Setujui massal dihapus (keputusan pemilik) → Tidak ada tombol massal") supersedes F8a step 9. | approvals/index.blade.php:20-27; FB-00-triase-gap.md:112 | Remove the button (and the route if the owner confirms) |
| A13 | W-SDM-03 | Minor | Two status pills break the status rules. (1) The list status pill is text-only with no icon (rule 00 §3.5). (2) The overdue badge "Lewat target" uses `dg`, but the plan says age is yellow when overdue. | approvals/index.blade.php:94,115,158 | `x-ui.status` with icon (Kode 2 F8a). Use `wr` for overdue |
| A14 | W-SDM-13 | Mayor | G25 exit process is not wired: there is no "Proses resign" button, modal or checklist toggle, and no Alasan or Exit-checklist column. `employees.exit.start/item/complete/cancel` are unused. Only a read-only banner shows when the process is `in_progress`. | routes/web.php:306-313; employees/resigned.blade.php:59-69; employees/show.blade.php:146-162; mockup web-management.html:700-741 | Build the modal + checklist (EmployeeExitController) and the columns Efektif/Alasan/Exit checklist/Status |
| A15 | W-SDM-14 | Mayor | G29 scores are never shown: `pose_scores`, `consistency_score`, `retake_suggestion` exist on the model but no view reads them. The list is a plain table. The mockup has queue cards with 3 pose photos, per-pose score and inline Minta ulang/Setujui. There are no status tabs (Menunggu/Disetujui/Ditolak/Belum daftar); a `<select>` is used instead. | app/Models/EmployeeFace.php:22-24,37-38; face-enrollments/index.blade.php:53-225; mockup web-management.html:742-790 | Card queue for `pending` with the photo route + scores. Make the chip tabs links with `?status=` |
| A16 | W-SDM-10 | Mayor | G23 import is not surfaced: `errors_token` is put in the session, but no "Unduh laporan error (.xlsx)" link exists. `employees.import.errors` and `employees.import.progress` are unused. There is no Unggah→Pratinjau→Selesai stepper. Valid/invalid is shown with unicode ✓/✗ instead of icon+text. | EmployeeBatchController.php:90-107,185-200; routes/web.php:276-279; employees/import.blade.php:155,259 | Add the error-report link `route('employees.import.errors',$token)`, the stepper, and `x-ui.status` |
| A17 | W-SDM-11/12 | Mayor | G26/G27 data cannot be entered. Department create/edit forms lack `head_employee_id`, `location`, `group_name`. Position create/edit lack `level`, `salary_min/max`, `is_hiring`, `hiring_slots`. The controllers validate these and positions/index displays level and salary. Department index has no Kepala/Lokasi column, and "Hadir hari ini" is text only (plan: bar + x/y). | DepartmentController.php:166-173; PositionController.php:189-193; departments/{create,edit}.blade.php, positions/{create,edit}.blade.php (no such names); departments/index.blade.php:58-84 | Add the fields to the forms (salary behind `manageSalary`). Add the columns and the bar |

## Cek lulus (centang satu per satu di laporan)
- [x] Setiap ID di atas punya status: **diperbaiki** (commit + test), **tidak terbukti** (alasan), atau **ditunda** (alasan + butuh keputusan siapa).
- [x] Test baru ada dan lulus; gate repo hijau.
- [ ] Screenshot Terang dan Gelap layar yang disentuh sudah dibandingkan dengan mockup (tertulis "belum diuji: screenshot dan uji manual (HP/browser) ditunda untuk pemilik" dan status fase KODE SELESAI - UJI MANUAL TERTUNDA).
- [x] Tidak ada hex warna baru di layar/komponen, tidak ada string "PTI", "Perseverance", "Sapa", "BCA", "4821" yang baru.
- [x] Tidak ada file di luar kebutuhan temuan yang berubah.

## Laporan akhir
Format `../plan/00-aturan-dan-cara-kerja.md` §9, ditambah tabel: `ID | status | commit | test | catatan`.
