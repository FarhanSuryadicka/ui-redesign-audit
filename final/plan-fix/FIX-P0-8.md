# Fase P0-8 — Inbox approver: tipe baru, hitungan badge, refetch, undo global, super admin tahap Taiwan

> Repo: **mobile** · Jumlah temuan di fase ini: **7** · Dasar: audit 24 Nov 2026 (`LAPORAN-AUDIT.md`)
> Aturan kerja: `PROMPT-MASTER-FIX.md` (wajib dibaca dulu) dan `../plan/00-aturan-dan-cara-kerja.md`.

## Tujuan
Inbox approver: tipe baru, hitungan badge, refetch, undo global, super admin tahap Taiwan. Perbaiki **hanya** temuan yang tercantum di bawah. Jangan merapikan hal lain.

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
| B-03 | A-02/A-03 | Bug | Inbox now also returns `attendance_correction` and `attendance_review` items (FB-2a/3a) for any approver with `view_attendance` (GM needs it for Tim hari ini). Mobile treats every unknown type as reimburse: card label "Reimburse", quick Setujui/Tolak shown; **approving an `attendance_review` → optimistic "…disetujui" toast, then server 400 `invalid_type`** → restore + "Gagal disetujui". Correction items open in "Detail cuti" with "Saldo dipotong saat disetujui"; RejectSheet falls back to leave chips. | web:`app/Services/ApprovalInboxQuery.php:357-388,614-653`; web:`ApprovalApiController.php:371-373`; `components/approvals/ApprovalCard.tsx:32-38,100-108,111-151`; `screens/ApprovalsScreen.tsx:250-252`; `screens/ApprovalDetailScreen.tsx:142-150,376-411` | Whitelist types. `attendance_review` → read-only card "Tinjau di web" (no buttons) or filter out; `attendance_correction` → own card/detail (G4/G31: Koreksi chip + before/after times). |
| B-04 | A-01/A-02/tab badge | Bug | `countByKind` maps any non-leave/overtime/central type to `reimburse` → Reimb. tile/chip inflated by correction/review items; `meta.total` (header "Menunggu · n", big number, tab badge) also counts them. For lead/CEO (`ownInboxOnly`) non-central items are filtered client-side but still counted; a first page of hidden items renders "Semua beres" while badge > 0. | `services/approvalView.ts:19-28`; `screens/ApprovalsScreen.tsx:216-237,304-318`; `components/home/useHomeFeed.ts:44-55,109-133`; rd_leader has `view_attendance` per `ui-redesign-audit/final/plan/PROGRESS.md:1415` | Use `GET /approvals/summary` (exists, per-type counts) for tiles/badge, or request `?type=` per chip; count unknown types separately. |
| B-05 | A-03→A-02 | Bug | Approve from **detail** schedules the 5 s commit and `goBack()`s, but Inbox neither hides that item nor refetches (only `useEffect` on mount, no focus refetch, no `pendingDecisions.subscribe`). The already-approved card stays visible with live Setujui/Tolak; tapping Tolak sends reject immediately, then approve commits → conflicting decisions / 409 toast. List stays stale until pull-to-refresh. | `screens/ApprovalDetailScreen.tsx:178-204` (no onSuccess, no hide); `screens/ApprovalsScreen.tsx:130-132,216` | Inbox: filter `pendingKeys()` + `subscribe()` to hide pending items; refetch on focus (`useFocusEffect`) and in detail's `onSuccess`. |
| B-06 | A-08 | Bug | Undo/flush robustness: (a) `installAppStateFlush` is installed only while ApprovalsScreen is mounted and **uninstalled on unmount** → decisions scheduled from a push-opened detail (Inbox never mounted) or after leaving Inbox within 5 s are never flushed on background; force-kill loses them although toast said "disetujui". (b) Toast is single-slot: approving item B within 5 s replaces A's toast, A's "Batalkan" disappears. | `services/pendingDecisions.ts:57-70`; `screens/ApprovalsScreen.tsx:135`; `components/ui/Toast.tsx:45-51` | Install flush once at app root (`App.tsx`/AppNavigator) and never remove; make undo toast keyed or show "{n} disetujui · Batalkan semua". |
| B-07 | A-09 | Bug | Chips `Belum absen` and `Cuti` can never match: members are mapped only to `outside`/`late`/`on_time`; the G5 `absent_employees` list returned by the server is ignored. The "Ingatkan" branch (alert "Push notifikasi pengingat absen telah dikirimkan…") is unreachable **and** would be a fake claim (no API call). Header `"{members.length} karyawan"` counts only ≤20 latest check-ins (misleading total). | `screens/TeamTodayScreen.tsx:63-77,108-122,155,239-245`; web:`ApprovalApiController.php:587-589,608-647` | Map `absent_employees` into rows with status `absent`; drop fake reminder (or call a real endpoint); remove the members count or use server total. |
| B-08 | A-01/tab | Bug | Stale counts after quick approve: Home card & tab badge refetch on focus, i.e. before the 5 s commit; nothing refetches after commit (only Inbox list). Badge/number stay +1 until next focus/revision. | `components/home/useHomeFeed.ts:75-82,113-130`; `screens/ApprovalsScreen.tsx:163-166` | Emit an event / bump a counter in `pendingDecisions` onSuccess and include it in badge/home deps. |
| B-11 | A-05 | Minor bug | `super_admin` (mapped to `gm`) receives central items at every stage incl. `pending_taiwan`; card says "Tahap Anda: GM" and detail lets him approve the Taiwan stage on mobile (doc: Taiwan stage decided on web). | web:`ApprovalInboxQuery.php:304-310`; `components/approvals/ApprovalCard.tsx:69`; `screens/ApprovalDetailScreen.tsx:154` | Derive "Tahap Anda" from `status`; hide DecisionBar when `status ∈ {pending_taiwan,sent_to_central}`. |

## Cek lulus (centang satu per satu di laporan)
- [x] Setiap ID di atas punya status: **diperbaiki** (commit + test), **tidak terbukti** (alasan), atau **ditunda** (alasan + butuh keputusan siapa).
- [x] Test baru ada dan lulus; gate repo hijau.
- [ ] Screenshot Terang dan Gelap layar yang disentuh sudah dibandingkan dengan mockup (belum diuji di HP: alur push notification, app background force-kill, dan verifikasi tampilan native memerlukan HP fisik).
- [x] Tidak ada hex warna baru di layar/komponen, tidak ada string "PTI", "Perseverance", "Sapa", "BCA", "4821" yang baru.
- [x] Tidak ada file di luar kebutuhan temuan yang berubah.

## Laporan akhir
Format `../plan/00-aturan-dan-cara-kerja.md` §9, ditambah tabel: `ID | status | commit | test | catatan`.
