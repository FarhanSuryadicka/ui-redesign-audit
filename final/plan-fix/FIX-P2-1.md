# Fase P2-1 — Pengajuan: G14/G37, G11, G15, detail reimburse, G47, notifikasi

> Repo: **mobile** · Jumlah temuan di fase ini: **18** · Dasar: audit 24 Nov 2026 (`LAPORAN-AUDIT.md`)
> Aturan kerja: `PROMPT-MASTER-FIX.md` (wajib dibaca dulu) dan `../plan/00-aturan-dan-cara-kerja.md`.

## Tujuan
Pengajuan: G14/G37, G11, G15, detail reimburse, G47, notifikasi. Perbaiki **hanya** temuan yang tercantum di bawah. Jangan merapikan hal lain.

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
| M1 | M-23/24 | Mayor | G14/G37 not built: no team-overlap notice ("1 rekan setim cuti…"), no holidays struck through / working-day breakdown, no server balance before/after. | F4-mobile-layanan.md:16-18; web routes/api.php:88 (unused); mockup s2 HP1-2 | See B6. |
| M2 | M-28/29/30 | Mayor | G11 not built: no "Estimasi upah ± Rp …" on the card, form or detail; `/overtime/estimate` unused. | F4 doc:14; web routes/api.php:97, OvertimeController.php:47-80; mobile OvertimeMonthCard.tsx, OvertimeScreen.tsx:225-249 | Call `GET /overtime/estimate` (debounced) and show `estimated_pay` as "± Rp" with a disclaimer. |
| M3 | M-30 | Mayor | G15 not built: the overtime detail has no **Batalkan** / **Ingatkan GM** buttons, although both endpoints exist (`already_decided`, 429 throttle handled server-side). | OvertimeScreen.tsx:344-392; web routes/api.php:100-101, OvertimeController.php:150-254 | Add both buttons for `pending` only; danger variant for cancel; toast on remind; surface 429 message. |
| M4 | M-45/46 | Mayor | G12 not built: no "Wajib dibaca" group, no Setujui, no preview, no "Persetujuan tercatat". DocumentScreen was not touched in F4 (not in the report's changed-file list) but the report marks M-45/46 done. | src/screens/DocumentScreen.tsx (whole); api.ts:236-248 (no `requires_acknowledgement`, `acknowledgement_status`, `acknowledged_at`); web SharedFileApiController.php:93-116, 205-209; routes/api.php:118 | Extend the DTO; add a top group with a red rule plus a Setujui flow → `POST /shared-files/{id}/acknowledge`; show a green check when acknowledged. |
| M5 | M-31/33 | Mayor | G47 fields unused: category / `category_label`, `age_days`, `number`, revision. The detail shows no category; the list has no "Dibayar" filter (mockup has Semua/Reimburse/Ke pusat/Dibayar). | api.ts:26-50; web ReimbursementApiController.php:65-101 | Add fields to the DTO; show the category in the detail header (mockup "RB-… · Perlengkapan"). |
| M6 | M-33/35 | Mayor | Reimburse detail lacks the cost breakdown (`items`) and receipt photos (`attachment_urls`), which are required by plan step 20 and mockup M-33. `decided_by`/`decision_note` exist but are not passed to ApprovalDecisionCard, so a rejection reason is never shown. "Dibayar ke …" uses the **profile** bank, not the claim's `bank_name/account_number`, and shows for any status. | ReimburseScreen.tsx:346-480 (no `items.map`/`attachment_urls`), 409-429; api.ts:43-44,48-49 | Render the items list plus thumbnails via `apiAssetUrl`; pass `decidedBy/note`; use the claim's bank fields only for approved/paid. |
| M7 | M-21/34 | Mayor | ReimburseScreen keeps its own legacy "Mau mengajukan apa?" sheet. Its footer says "Keduanya disetujui Management (GM / Asisten GM)." which contradicts the 4-stage central flow (00 §3). | ReimburseScreen.tsx:488-557 | Replace with `RequestTypeSheet` (gated) or drop the footer text. |
| M8 | M-38 | Mayor | The Gaji hero deviates from the mockup. Header is "Penggajian" (mockup "Gaji" + "Slip & penghasilan"). Eyebrow is "GAJI BERSIH DITERIMA" + period on a separate line (mockup "Gaji bersih · Oktober 2026"). No "Dibayar 28 Okt". Extra metrics row Gaji pokok/Tunjangan/Potongan. List title "Daftar Slip Gaji" (mockup "Slip gaji 2026"). Row sub "Diterbitkan …" (mockup "Dibayar"). The "+x% vs" pill stays visible while hidden (mockup hidden state has none). Hero is a plain `colors.dk` View, not `BrandSurface hero`. | src/screens/PayrollScreen.tsx:126, 155-256 (158-159, 204-235, 246-249), 261, 303 | Rebuild the hero per mockup s8 HP1/2 with `BrandSurface`; remove the metrics row; hide the delta when `hideAmount`. |
| M9 | M-38 | Mayor | The "offline without cache" screen (third phone of M-38) is not built. Only a LoadErrorCard is shown, while the hero still renders "Belum ada slip" + ••• and empty bars. Title, explanation, "Coba lagi" and the "Kenapa tidak ada salinan?" note are all missing. | PayrollScreen.tsx:144-152, 155-256, 270 | When `payrollError && rawPayroll.length===0`, render the dedicated state instead of the hero/list. |
| M10 | M-40 | Mayor | The slip ignores the hidden mode: it always shows the net and every row in clear text (mockup M-40 HP1/HP4 hidden variant; F4 §8 "slip terlihat + tersembunyi"). The net card is a plain surface card, not the maroon hero. `employee_code` is missing. Title is "Slip Gaji" (mockup "Slip Oktober 2026"). Rows lack the "Rp" prefix. | PayslipDetailScreen.tsx:161-163, 170, 190-198 | Carry `hideAmount` via route param (or a default-hidden toggle); use BrandSurface; show `{name} · {employee_code}`. |
| M11 | M-25 | Mayor | Leave detail vs mockup HP2-4: no "Saldo 8 → 6 hari" row. Extra "ID Pengajuan #id" chip (the plan says show no number). The rejection reason appears twice (box + card). There is an extra generic status banner. The cancel sheet says "Saldo tetap tidak berubah" instead of "Saldo tetap {n} hari". Buttons use Title Case ("Ajukan Ulang", "Batalkan Pengajuan") instead of sentence case. | LeaveDetailModal.tsx:68-72, 88-146, 253, 274, 287, 308 | Remove the ID chip and duplicate reason; add a balance row; interpolate the remaining balance; use sentence case. |
| M12 | M-25 | Mayor | Success screen: "Lihat detail" only calls `goBack()` and does not open the request detail (plan step 13). For Sakit the copy says "Pengajuan **izin** Anda…". | LeaveFormScreen.tsx:153-155, 190-194 | Navigate to `tabs/pengajuan-cuti` with a param that opens the detail; use type-specific copy. |
| M13 | M-20 | Mayor | Hub states are incomplete. No loading skeleton (plan step 9: 3 skeletons), only RefreshControl. No offline "Terakhir diperbarui {jam}" line (ReimburseScreen has `LastUpdated`, the hub does not). | LeaveScreen.tsx:158-352 | Add skeletons while `loading && !data`; add `<LastUpdated at={lastSynced}/>`. |
| M14 | M-43 | Mayor | No "Diputuskan {nama} (GM)" line, although the server sends `decision.decided_by_name`. Grouping ignores the server's `group`: anything older than yesterday becomes "Minggu lalu", even months ago. | NotificationScreen.tsx:55-63, 250-271; web UserNotification.php:76-111 | Use `group` (today/yesterday/this_week/older) and show the decision line. |
| M15 | M-20 | Mayor | The Ajukan tab badge ("Ajukan 3" = own pending requests) is never shown to employees. The badge only counts approver inbox items and returns 0 for non-approvers (plan step 10: leaves + overtime pending). | src/navigation/CustomTabBar.tsx:110-117; src/components/home/useHomeFeed.ts:109-128 | For non-approvers, count own `pending` in `data.leaves` + `data.overtime`. |
| M16 | M-45 | Mayor | The file-type badge is always brand-pink; the mockup and plan step 27 use colour per type (PDF/XLSX/DOCX). | DocumentScreen.tsx:80-82 | Map `fileKind` → tone tokens. |
| B12 | M-43 | Bug | Notification type mapping does not match the server. The server records `reimbursement`, `central_request`, `document`, `announcement`, `attendance_correction`, `approval_*`; mobile checks `reimburse`. These land in "Info" and **tapping does nothing** (dead end). `pushDestination` (required by plan step 26) is not used. The DTO drops `data/group/decision/related_id`. | NotificationScreen.tsx:34-39, 118-141; api.ts:230; web app/Models/UserNotification.php:118-132; UserNotificationService::record callers (Services/*, Http/Controllers/*) | Extend `NotificationDto`; route taps via `pushDestination(n.data ?? {type,related_id})`; map the real type strings to categories. |
| B16 | M-23/24 | Bug | Attachment is only possible for Sakit (`selectedTypeId==='sick'`). The server enforces per-type attachment policy (`attachment_required`), so annual/izin with a required attachment cannot comply. Sick > N days gets only a hint, then a 422 after submit or queue. | LeaveFormScreen.tsx:109,235; LeaveReasonSection.tsx:56-77; web LeaveRequestController.php:120-133, LeaveContextService.php:395-399 | Show "Lampiran (opsional/wajib)" for all types; use `context.attachment.required` to mark it required and disable Kirim (mockup M-24 HP4). |

## Cek lulus (centang satu per satu di laporan)
- [ ] Setiap ID di atas punya status: **diperbaiki** (commit + test), **tidak terbukti** (alasan), atau **ditunda** (alasan + butuh keputusan siapa).
- [ ] Test baru ada dan lulus; gate repo hijau.
- [ ] Screenshot Terang dan Gelap layar yang disentuh sudah dibandingkan dengan mockup (atau tertulis "belum diuji: <alasan>" dan status fase BELUM SELESAI).
- [ ] Tidak ada hex warna baru di layar/komponen, tidak ada string "PTI", "Perseverance", "Sapa", "BCA", "4821" yang baru.
- [ ] Tidak ada file di luar kebutuhan temuan yang berubah.

## Laporan akhir
Format `../plan/00-aturan-dan-cara-kerja.md` §9, ditambah tabel: `ID | status | commit | test | catatan`.
