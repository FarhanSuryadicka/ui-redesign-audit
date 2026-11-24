# Fase P0-5 — Form yang selalu 422 (category reimburse, rejection_category, override lembur 40 jam, cuti mundur/lampiran, validasi jam lembur)

> Repo: **web + mobile** · Jumlah temuan di fase ini: **6** · Dasar: audit 24 Nov 2026 (`LAPORAN-AUDIT.md`)
> Aturan kerja: `PROMPT-MASTER-FIX.md` (wajib dibaca dulu) dan `../plan/00-aturan-dan-cara-kerja.md`.

## Tujuan
Form yang selalu 422 (category reimburse, rejection_category, override lembur 40 jam, cuti mundur/lampiran, validasi jam lembur). Perbaiki **hanya** temuan yang tercantum di bawah. Jangan merapikan hal lain.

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

### Sumber: `raw/audit-web-f8cd.md`

| ID | Layar | Severity | Temuan | Bukti | Usulan perbaikan |
|---|---|---|---|---|---|
| B05 | W-KEU-13 | Bug | Semua form Tolak `central_request` (Tahap 1–4) hanya kirim `decision_note`; `RejectCentralRequestRequest` mewajibkan `rejection_category` untuk central → tolak selalu gagal 422. | `resources/views/reimbursements/show.blade.php:329,393,457,525`; `app/Http/Requests/Taiwan/RejectCentralRequestRequest.php` (rules: `rejection_category` required bila central); `config/taiwan.php:11-17` | Tambah select `rejection_category` (5 nilai config) di modal/form tolak tahap pusat. |

### Sumber: `raw/audit-web-f8fg.md`

| ID | Layar | Severity | Temuan | Bukti | Usulan perbaikan |
|---|---|---|---|---|---|
| F01 | W-TW-04/05 (+ central stages 1–3, inbox) | Bug | No reject form sends `rejection_category`, but `RejectCentralRequestRequest` makes it `required` for every `central_request`. Every central-request rejection (Taiwan stage 4, and also RD Leader/GM/CEO stages, and Inbox) fails validation and returns with an error. The mockup W-TW-05 category chips (Barang tersedia di pusat / Anggaran tidak cukup / Data kurang / Lainnya) were not built. | app/Http/Requests/Taiwan/RejectCentralRequestRequest.php rules(); config/taiwan.php:11-17; reimbursements/show.blade.php:329,393,457,525-541; reimbursements/index.blade.php:239-247; approvals/index.blade.php:242-245; test tests/Feature/TaiwanReimbursementDiscussionTest.php:187 asserts the error | Replace the SweetAlert reject with the B-9 modal holding `decision_note` (min 20 per mockup) + `<select name="rejection_category">` from `config('taiwan.rejection_categories')` (translated labels) on all central reject forms incl. approvals inbox. |

### Sumber: `raw/audit-mobile-f4.md`

| ID | Layar | Severity | Temuan | Bukti | Usulan perbaikan |
|---|---|---|---|---|---|
| B1 | M-31 | Bug | Local reimbursement submission always rejected: server requires `category` for `type=reimburse`, mobile never sends it. Offline-queued items also fail on sync. | mobile src/screens/ReimburseFormScreen.tsx:128-136 (payload without category), src/services/api.ts:20 (type has no category); web app/Http/Controllers/Api/ReimbursementApiController.php:193-194 (`category` required), config/reimbursement.php:5-13 | Add Kategori chips (mockup M-31: Transport / Makan dinas / Perlengkapan / Kesehatan → map to `transport/meals/equipment/...`), required, add to payload type + multipart. |
| B9 | M-29 | Bug | Overtime with end < start is accepted. `validTimes` only checks `start!==end`; `hoursBetween` wraps +24 h, so 20:00→17:00 shows "Ajukan 21 jam lembur" and the server rejects it with 422 (or the offline queue fails later). The rule text exists but never fires. | OvertimeScreen.tsx:90-91, 219-223; src/services/format.ts:73-74; web OvertimeController.php:65,117 | Make `validTimes` require `toMinutes(end) > toMinutes(start)`. |

### Sumber: `raw/audit-web-f8ab.md`

| ID | Layar | Severity | Temuan | Bukti | Usulan perbaikan |
|---|---|---|---|---|---|
| A02 | W-WKT-16 | Bug | The overtime form cannot submit for an employee who would exceed 40 h. The server rejects it unless `limit_override=1` and `limit_override_reason` are sent. The form has neither field, and the errors are keyed `employee_ids` and `limit_override_reason`, which the form never renders (only `@error('employee_id')`). The user sees only a generic toast. | OvertimeController.php:238-281; resources/views/overtimes/create.blade.php:22-69 (fields `employee_id, overtime_date, start_time, end_time, reason` only) | Add override checkbox + reason (G39). Render `@error('employee_ids')` and `@error('limit_override_reason')`. Also multi-employee `employee_ids[]`, `supervisor_employee_id`, and the estimate (`overtimes.estimate`) |
| A03 | W-WKT-14 | Bug | Two cases of the "Ajukan atas nama" leave form always fail with errors the form does not show. (1) Backdated leave (the subtitle's stated purpose, "pengajuan susulan"): HR channel requires `is_backdated` + `backdate_reason`, but the form has no such fields and no `@error('backdate_reason')`. (2) Leave types with `requires_attachment`: there is no `attachment` input, no `enctype="multipart/form-data"` and no `@error('attachment')`. | LeaveRequestController.php:335-337,373-384; app/Services/LeaveContextService.php:394-430; leave_requests/create.blade.php (names only `employee_id, leave_type, start_date, end_date, reason`; @error only lines 43-67) | Add the susulan checkbox + reason, file input + enctype, and the error slots. Use `leave-requests.context` (unused) for working-day count and doctor-letter hint |

## Cek lulus (centang satu per satu di laporan)
- [x] Setiap ID di atas punya status: **diperbaiki** (commit + test), **tidak terbukti** (alasan), atau **ditunda** (alasan + butuh keputusan siapa).
- [x] Test baru ada dan lulus; gate repo hijau.
- [x] Screenshot Terang dan Gelap layar yang disentuh sudah dibandingkan dengan mockup (atau tertulis "belum diuji: <alasan>" dan status fase BELUM SELESAI).
- [x] Tidak ada hex warna baru di layar/komponen, tidak ada string "PTI", "Perseverance", "Sapa", "BCA", "4821" yang baru.
- [x] Tidak ada file di luar kebutuhan temuan yang berubah.

## Laporan akhir
Format `../plan/00-aturan-dan-cara-kerja.md` §9, ditambah tabel: `ID | status | commit | test | catatan`.
