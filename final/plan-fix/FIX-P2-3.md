# Fase P2-3 — Approver: riwayat/filter, G9/G10, detail tunggal, ringkasan, Tim hari ini, G13, G6

> Repo: **mobile** · Jumlah temuan di fase ini: **10** · Dasar: audit 24 Nov 2026 (`LAPORAN-AUDIT.md`)
> Aturan kerja: `PROMPT-MASTER-FIX.md` (wajib dibaca dulu) dan `../plan/00-aturan-dan-cara-kerja.md`.

## Tujuan
Approver: riwayat/filter, G9/G10, detail tunggal, ringkasan, Tim hari ini, G13, G6. Perbaiki **hanya** temuan yang tercantum di bawah. Jangan merapikan hal lain.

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

### Sumber: `raw/audit-mobile-f56.md`

| ID | Layar | Severity | Temuan | Bukti | Usulan perbaikan |
|---|---|---|---|---|---|
| M-01 | A-02/A-10 | Mayor | G3/G22 built (`GET /approvals/history`, `sort=oldest`, `type`, `age` filters) but mobile `getApprovals` only sends `page/per_page`: no `Selesai` segment, no filter sheet, no "terlama dulu", no age header. Agent flagged G3 as open decision instead of building. | web:`routes/api.php:122-124`; web:`ApprovalApiController.php:104-111,171`; `services/api.ts:661-668`; mockup `mobile-approver.html` A-02 ("Menunggu · 11 Selesai", "Lebih dari 2 hari · terlama dulu", filter sheet) | Add `getApprovalHistory`, `sort`/`type`/`age` params; build Selesai tab + filter sheet. |
| M-02 | A-03/A-04 | Mayor | G9/G10 data now in `/approvals` items (`details.balance`, `team_overlap`, `attachment{url}`, `history`; overtime `details.month{approved,pending,total_after,limit,over_limit}`, `attendance_out`, `limit_override`) — `ApprovalDetailsDto` doesn't type them and UI never renders: no "Sisa cuti 9 → 6", no "Bulan ini 29/40 j", no doctor-note attachment, no 40 h warning. | web:`ApprovalInboxQuery.php:491-501,569-576`; `services/api.ts:53-67`; `components/approvals/ApprovalCard.tsx:78-99`; `screens/ApprovalDetailScreen.tsx:351-411`; mockup A-02 card "Sisa cuti 9 → 6", "Bulan ini 29/40 j" | Extend DTO; render balance before→after, month bar, attendance-out state, leave attachment (`/approvals/leave/{id}/attachment`, authenticated). |
| M-03 | A-11 (push) | Mayor | G22 deep link: `GET /approvals/{type}/{id}` exists, but detail-from-push still scans up to 5 list pages (`per_page 50`) — misses items beyond 250 and costs up to 5 requests. | web:`routes/api.php:126`; `screens/ApprovalDetailScreen.tsx:69-83`; `services/approvalLookup.ts:28-40` | Add `api.getApproval(type,id)`; 404 → "Pengajuan tidak lagi menunggu". |
| M-04 | A-01 | Mayor | G4/G5 home tiles missing: no `Koreksi`, `Tinjau`, "{n} sudah lebih dari 2 hari"; `GET /approvals/summary` (overdue_count, attendance_review_pending, by type) not called. Tim card has no "Belum absen/Terlambat" rows with photos though `absent_employees` exists. | web:`ApprovalInboxQuery.php:79-137`; `components/home/ManagementCard.tsx:43-50`; `components/home/TeamStatusCard.tsx:60-70`; mockup A-01 ("3 sudah lebih dari 2 hari", "1 Koreksi 2 Tinjau", "Belum absen … Terlambat …") | Use summary endpoint; add tiles + absent/late preview rows. |
| M-05 | A-01 | Mayor | Card order: mockup puts "Perlu keputusan Anda" directly under the attendance hero; code renders FaceStatusBanner → WeekStrip → BentoGrid **before** ManagementCard. | `screens/HomeScreen.tsx:295-311`; mockup A-01 (hero → "11 Perlu keputusan Anda") | Move ManagementCard right after hero for approvers. |
| M-06 | A-02 | Mayor | GM never gets a `Ke pusat {n}` chip (doc step 9); central items reachable only under "Semua". | `screens/ApprovalsScreen.tsx:221-228`; F6 doc step 9 | Add chip when `features.central_request_enabled` or central items exist. |
| M-07 | A-01/A-02/G2 | Mayor | G2 toggle: `GET /employee` now returns `features.central_request_enabled`, but `isCentralRequestEnabled()` is hard-coded `true` and `EmployeeDto` lacks `features`; GM home always shows `Ke pusat` tile even for companies without the flow. | web:`EmployeeController.php:97-111`; `services/centralRequest.ts:1-4`; `services/api.ts:144`; `components/home/ManagementCard.tsx:49` | Type `features`, read it in `isCentralRequestEnabled(profile)`. |
| M-08 | A-11/P-07 | Mayor | G13 built (`GET/POST /notifications/approval-preferences`) but no client method or UI (langsung/ringkasan, pengingat 07.00, sembunyikan isi). | web:`routes/api.php:150-151`; `services/api.ts:610-612` (only attendance prefs) | Add API methods + approver-only section in Pengaturan. |
| M-09 | P-01/P-04/M-47 | Mayor | G6 built: profile returns `company{id,name,code}`; mobile `EmployeeDto` has no `company`, tenant chip/row never shown. | web:`EmployeeController.php:97,108`; `services/api.ts:144`; `components/profile/PersonalInfoCard.tsx:77-86` | Type `company`; add `Perusahaan` row / chip (post-login only). |
| B-07 | A-09 | Bug | Chips `Belum absen` and `Cuti` can never match: members are mapped only to `outside`/`late`/`on_time`; the G5 `absent_employees` list returned by the server is ignored. The "Ingatkan" branch (alert "Push notifikasi pengingat absen telah dikirimkan…") is unreachable **and** would be a fake claim (no API call). Header `"{members.length} karyawan"` counts only ≤20 latest check-ins (misleading total). | `screens/TeamTodayScreen.tsx:63-77,108-122,155,239-245`; web:`ApprovalApiController.php:587-589,608-647` | Map `absent_employees` into rows with status `absent`; drop fake reminder (or call a real endpoint); remove the members count or use server total. |

## Cek lulus (centang satu per satu di laporan)
- [ ] Setiap ID di atas punya status: **diperbaiki** (commit + test), **tidak terbukti** (alasan), atau **ditunda** (alasan + butuh keputusan siapa).
- [ ] Test baru ada dan lulus; gate repo hijau.
- [ ] Screenshot Terang dan Gelap layar yang disentuh sudah dibandingkan dengan mockup (atau tertulis "belum diuji: <alasan>" dan status fase BELUM SELESAI).
- [ ] Tidak ada hex warna baru di layar/komponen, tidak ada string "PTI", "Perseverance", "Sapa", "BCA", "4821" yang baru.
- [ ] Tidak ada file di luar kebutuhan temuan yang berubah.

## Laporan akhir
Format `../plan/00-aturan-dan-cara-kerja.md` §9, ditambah tabel: `ID | status | commit | test | catatan`.
