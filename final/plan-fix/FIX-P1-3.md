# Fase P1-3 — Status dan hitungan pengajuan (cuti/lembur/reimburse, hari kerja)

> Repo: **mobile** · Jumlah temuan di fase ini: **9** · Dasar: audit 24 Nov 2026 (`LAPORAN-AUDIT.md`)
> Aturan kerja: `PROMPT-MASTER-FIX.md` (wajib dibaca dulu) dan `../plan/00-aturan-dan-cara-kerja.md`.

## Tujuan
Status dan hitungan pengajuan (cuti/lembur/reimburse, hari kerja). Perbaiki **hanya** temuan yang tercantum di bawah. Jangan merapikan hal lain.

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

### Sumber: `raw/audit-mobile-f4.md`

| ID | Layar | Severity | Temuan | Bukti | Usulan perbaikan |
|---|---|---|---|---|---|
| B3 | M-33 | Bug | Wrong decision state for a local reimbursement. `paid` (and `needs_revision`) map to `pending`, so a paid claim shows "Menunggu keputusan GM/Management". `needs_revision` has no label (falls to "Menunggu GM"). The resubmit endpoint is unused. | ReimburseScreen.tsx:409-419, 43-55; web app/Models/Reimbursement.php:201,315; routes/api.php:113 | Map `approved`/`paid` → approved (+ "Dibayar" row), `needs_revision` → "Perlu revisi" + resubmit action. |
| B4 | M-20 (Reimburse) | Bug | Summary "Menunggu" counts only `status==='pending'`, so central `pending_lead/gm/ceo/taiwan` are excluded. Status chip "Menunggu" filters the same way. Label "Menunggu Management" ≠ plan "Menunggu persetujuan". | ReimburseScreen.tsx:155-158, 188, 218 | Use `status.startsWith('pending')`; rename the label. |
| B5 | M-25/26 | Bug | A cancelled leave is shown as **Ditolak**. `leaveDisplayStatus` maps cancelled→rejected. The detail card checks `rejected` before `cancelled`. The hub pill tone is danger instead of neutral. | src/services/leaveHistory.ts:13-17; src/components/leave/LeaveDetailModal.tsx:243-251; LeaveScreen.tsx:327-334 | Add a `cancelled` display status; check `raw.status==='cancelled'` first; neutral pill + Minus icon. |
| B6 | M-20, M-23, M-25 | Bug | Duration is counted in **calendar days** but labelled "hari kerja". The quota check, "Saldo X → Y", "Saldo bila disetujui" and hub "· N hari" are all wrong whenever a weekend or holiday falls in the range: Kirim is falsely disabled, or the projected balance is wrong. The server returns `working_days` via `/leave-requests/context`, which is unused. | src/services/leaveDateRange.ts:27-30; LeaveDateSection.tsx:64-68; LeaveFormScreen.tsx:76-80,168; leaveHistory.ts:6-10; web LeaveContextService.php:89-105, routes/api.php:88 | Call `GET /leave-requests/context` on range/type change; use `working_days`, `balance.before/after`, `holidays`, `team_overlap`, `attachment.required` (also closes M1). |
| B7 | M-23 | Bug | The approval-flow card always says "saldo dipotong saat disetujui", even for Sakit/Izin. `LeaveApprovalFlow` defaults `leaveType='annual'` and the form passes nothing. | LeaveFormScreen.tsx:243; LeaveApprovalFlow.tsx:29,34 | `<LeaveApprovalFlow leaveType={selectedTypeId} />`. |
| B8 | M-21 | Bug | Fake data: the sheet subtitle is always "Sisa kuota 25,5 dari 40 jam" (mockup sample value hard-coded as the default prop; the hub never passes the real value). | RequestTypeSheet.tsx:21; LeaveScreen.tsx:355-358 | Compute from `data.overtime` (same as OvertimeMonthCard) and pass it; hide when unknown. |
| B13 | M-25 | Bug | `approved_at` ISO string is rendered raw in the decision card ("2026-11-17T07:40:00.000000Z"). | LeaveDetailModal.tsx:252; ApprovalDecisionCard.tsx:57-61, 82-86 | Format with `formatDateTimeWib` before passing. |
| B14 | M-28/29 | Bug | Overtime quota maths ≠ mockup. Sisa = 40 − approved (mockup 14,5/40 → Sisa 25,5 = 40 − approved − pending). "Total setelah ini" excludes pending. | src/components/leave/OvertimeMonthCard.tsx:33; OvertimeScreen.tsx:79-87,155 | Use approved+pending in both places. |
| B15 | M-28 | Bug | Cancelled overtime shows the pill "Menunggu". The list is titled "Lembur saya {bulan}" but lists all months. | OvertimeScreen.tsx:300-311, 285, 290-299 | Add cancelled→neutral "Dibatalkan"; filter the list to the current month (or retitle it). |

## Cek lulus (centang satu per satu di laporan)
- [ ] Setiap ID di atas punya status: **diperbaiki** (commit + test), **tidak terbukti** (alasan), atau **ditunda** (alasan + butuh keputusan siapa).
- [ ] Test baru ada dan lulus; gate repo hijau.
- [ ] Screenshot Terang dan Gelap layar yang disentuh sudah dibandingkan dengan mockup (atau tertulis "belum diuji: <alasan>" dan status fase BELUM SELESAI).
- [ ] Tidak ada hex warna baru di layar/komponen, tidak ada string "PTI", "Perseverance", "Sapa", "BCA", "4821" yang baru.
- [ ] Tidak ada file di luar kebutuhan temuan yang berubah.

## Laporan akhir
Format `../plan/00-aturan-dan-cara-kerja.md` §9, ditambah tabel: `ID | status | commit | test | catatan`.
