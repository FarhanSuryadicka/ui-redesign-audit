# F6 · Mobile — Approver (A-01 … A-12) · **TITIK CEK**

Ikuti `00-aturan-dan-cara-kerja.md`. Token `01`. Komponen `02` (ID `A-n` di 02 **berbeda** dari kode layar `A-nn` mockup approver; di sini komponen 02 ditulis "02 A-10" dan layar mockup ditulis "A-07"). Mockup: `final/mobile-approver.html`.

## Pembaruan 18 Nov — gap yang kini dibangun

Keputusan pemilik 18 Nov: gap yang dibutuhkan **dibangun** di fase backend (FB) sebelum fase ini. Daftar lengkap: `FB-00-triase-gap.md`.

**Prasyarat backend:** FB-1 (G8, G13), FB-2a (G4, G31), FB-3a (G2, G3, G5, G22), FB-3b (G9, G10) selesai.

| G | Layar / fallback lama | Kini dibangun penuh | FB |
|---|---|---|---|
| G2 | Tahap pusat selalu tampil | Tampil hanya bila toggle perusahaan aktif | FB-3a |
| G3 | Riwayat keputusan tidak ada | Layar riwayat keputusan approver | FB-3a |
| G4, G31 | Koreksi absen tidak ada di inbox | Item koreksi absen + antrean "perlu ditinjau" | FB-2a |
| G5 | Beranda approver tanpa ringkasan | Belum absen, filter departemen, cari (A-01) | FB-3a |
| G8 | 403 dikenali dari teks | A-12 memakai kode `web_only_role` | FB-1 |
| G9 | Detail cuti tanpa data terstruktur | Saldo sebelum→sesudah, rekan bentrok, lampiran, riwayat (A-03) | FB-3b |
| G10 | Detail lembur minimal | Total bulan vs 40 j, absen pulang (A-04) | FB-3b |
| G13 | Pengaturan notifikasi disembunyikan | Preferensi notifikasi persetujuan (A-11) | FB-1 |
| G22 | Inbox dasar | Filter, riwayat, deep link, urung, jejak | FB-3a |

**Tetap fallback:** G22 sub-item setujui massal (TOLAK).

Teks lama di bawah yang berbunyi "jangan dibangun / pakai fallback" untuk G yang BANGUN dianggap digantikan oleh bagian ini; bila ragu, ikuti bagian ini dan `FB-00-triase-gap.md`.

## 1. Tujuan

Menggambar ulang pengalaman persetujuan di HP untuk **General Manager (`manager_hrd`), R&D Leader (`rd_leader`), CEO (`ceo`)** (dan `super_admin`), dengan aturan final (00 §3 butir 9):

- **Cuti, izin, lembur, reimburse lokal = SATU keputusan** (Setujui atau Tolak) oleh GM / Asisten GM / Management. Tidak ada Tier 1/2/3, tidak ada tahap Finance, tidak ada aturan ">Rp 5 jt tambah tahap".
- **Pengajuan ke pusat (`central_request`)** = rantai 4 tahap (R&D Leader → GM → CEO → Kantor Pusat Taiwan); `TierStepper` hanya di sini. Tahap Taiwan diputuskan di web.
- **Tolak** = lembar (`BottomSheet`) dengan **alasan wajib**. **Toast dengan "Batalkan"** setelah Setujui cepat. **TIDAK ADA setujui massal / pilih banyak / tolak massal** (dihapus dari rencana).
- Admin Perusahaan dan Taiwan Account **tidak bisa memakai mobile** → layar 403 ramah (A-12).

Fase ini mengakhiri mobile. **Titik cek**: setelah selesai, kirim build Expo/APK preview ke pemilik (bagian 5 langkah 35).

## 2. Prasyarat

- F1, F2 selesai; F3, F4, F5 **disarankan selesai** (Beranda/tab bar/profil memakai komponen yang sama) tetapi tidak wajib. Cek: `ls src/components/ui/{BottomSheet,Toast,EmptyState,BrandSurface,TierStepper}.tsx`.
- Repo `C:\PROJECT\External\System HR\mobile`, branch `redesign/ui-v2`, `git status` bersih, gate baseline dicatat.
- Backend **tidak diubah** di F6. Gap yang membuat sebagian layar mockup tidak dibangun: G3 (riwayat keputusan), G4 (koreksi absen & tinjau absen), G5 (ringkasan/“belum absen”), G8 (kode `web_only_role` pada login), G9, G10, G13 (lihat bagian akhir). **Jangan membuat endpoint.**

## 3. File wajib dibaca

Mockup `mobile-approver.html` A-01 … A-12 (terang + gelap; baca "Kenapa begini / State / Beda peran"). `02` A-6 (StatusPill), A-7 (tombol), A-9 (Segmented/Chip), A-10 (BottomSheet), A-11 (Toast), A-13 (EmptyState), A-14 (LoadErrorCard), A-15 (TierStepper), A-0 (BrandSurface). Kode: `src/screens/{ApprovalsScreen,ApprovalDetailScreen,TeamTodayScreen,HomeScreen}.tsx`, `src/components/home/{ManagementCard,TeamStatusCard,useHomeFeed}.ts(x)`, `src/services/{api,approvalLookup,tierSteps,pushRoute,homeDashboard,serverErrorCode,teamStatus}.ts`, `src/context/AuthContext.tsx`, `src/navigation/{AppNavigator,types,CustomTabBar}.ts(x)`, tes `src/screens/__tests__/{ApprovalsScreen,ApprovalDetailScreen,HomeScreen,LoginScreen}.test.tsx`. Backend (baca saja): `web/routes/api.php` baris 99–103, `web/app/Http/Controllers/Api/ApprovalApiController.php`, `web/app/Services/ApprovalAuthorizationService.php`, `web/app/Http/Controllers/Api/AuthController.php`.

## 4. File yang boleh diubah / dibuat

Path dasar `C:\PROJECT\External\System HR\mobile\`.

**MODIFY**: `src/screens/ApprovalsScreen.tsx`, `src/screens/ApprovalDetailScreen.tsx`, `src/screens/TeamTodayScreen.tsx`, `src/screens/HomeScreen.tsx` (hanya bagian approver), `src/components/home/ManagementCard.tsx`, `src/components/home/TeamStatusCard.tsx`, `src/components/home/useHomeFeed.ts` (hanya menambah hitungan per jenis), `src/navigation/CustomTabBar.tsx` (hanya badge approver), `src/navigation/AppNavigator.tsx` (hanya menambah satu route `akses-web`), `src/navigation/types.ts` (hanya menambah tipe route itu), `src/context/AuthContext.tsx` (hanya penjaga peran web-only), `src/screens/LoginScreen.tsx` (hanya cabang `web_only_role`), `src/services/tierSteps.ts` (sudah diubah F2; hanya jika perlu teks `Tahap`), tes: `src/screens/__tests__/{ApprovalsScreen,ApprovalDetailScreen,HomeScreen,LoginScreen}.test.tsx`.

**BARU**:
- `src/services/approverRole.ts` (+ `approverRole.test.ts`) — pemetaan peran.
- `src/services/pendingDecisions.ts` (+ `pendingDecisions.test.ts`) — keputusan tertunda 5 detik untuk "Batalkan".
- `src/services/approvalView.ts` (+ `approvalView.test.ts`) — fungsi murni: label jenis cuti dari `title`, label status tahap, jumlah per jenis, cek total item.
- `src/components/approvals/ApprovalCard.tsx`, `RejectSheet.tsx`, `ApprovalDetailParts.tsx` (potongan tampilan: `DecisionBar`, `ReceiptStrip`, `ItemsList`).
- `src/screens/WebOnlyAccessScreen.tsx` (A-12).

**JANGAN diubah**: `services/api.ts`, `services/approvalLookup.ts` (logika), `services/pushRoute.ts` (route push; kecuali bila langkah 29 menyebut), `offlineQueue.ts`, backend (`web\`), route names yang ada (`persetujuan`, `detail-persetujuan`, `tim-hari-ini`). **Jangan** menambah dependensi. **Jangan** membuat endpoint `/approvals/bulk` atau riwayat.

## 5. Langkah bernomor

Satu langkah = satu perubahan; setelah tiap langkah `npm run typecheck` hijau (cek). Gate penuh sebelum tiap commit.

### Grup A — fondasi logika (tanpa UI)

1. Buat `src/services/approverRole.ts` (bagian 7, kode 1). Peran dari `employee.account_role`. cek: `npx vitest run src/services/approverRole.test.ts` hijau (tes: `manager_hrd`→`gm`, `super_admin`→`gm`, `rd_leader`→`lead`, `ceo`→`ceo`, `company_admin`→`web_only`, `taiwan_account`→`web_only`, `undefined`/`employee`→`none`).
2. Buat `src/services/approvalView.ts` (kode 2): `leaveKindFromTitle(title)` (ambil teks sebelum `' · '`; `annual`→`Cuti tahunan`, `sick`→`Sakit`, `important`→`Izin alasan penting`, lain → teks apa adanya dengan huruf awal kapital), `isCentral(item)`, `isLocalReimburse(item)` (`type === 'reimbursement'`), `countByKind(items)`, `itemsTotalMismatch(item)`, `centralStageLabel(status)` (`pending_lead`/`pending`→`Tahap R&D Leader`, `pending_gm`→`Tahap GM`, `pending_ceo`→`Tahap CEO`, `pending_taiwan`/`sent_to_central`→`Tahap Taiwan`). **Jangan memakai `tier_label`/`details.tier_label` dari server** (berisi "Tier 1: …" — lihat Pitfalls). cek: `npx vitest run src/services/approvalView.test.ts` hijau (tes setiap fungsi).
3. Buat `src/services/pendingDecisions.ts` (kode 3): antrean keputusan tertunda. API (posisional): `schedule(key, delayMs, commit, { onSuccess, onError })` → mengembalikan fungsi `cancel`; `cancel(key)`; `flushAll()` (commit sekarang semua); `subscribe(listener)`; `pendingKeys()`; `installAppStateFlush()` (memasang `AppState` `background`/`inactive` → `flushAll()`; dipanggil sekali dari `ApprovalsScreen` saat mount, **bukan** saat impor, agar vitest tidak mengimpor `react-native`). cek: `npx vitest run src/services/pendingDecisions.test.ts` — tes dengan `vi.useFakeTimers()`: (a) `schedule` lalu majukan 5000 ms → `commit` dipanggil 1x; (b) `cancel` sebelum 5000 → `commit` tidak dipanggil; (c) `flushAll` memanggil `commit` segera 1x; (d) `schedule` dua kali dengan key sama → hanya satu aktif.

> Commit grup A.

### Grup B — komponen

4. Buat `src/components/approvals/RejectSheet.tsx` (A-07 Sheet Tolak; `BottomSheet` 02 A-10): props `{ visible: boolean; kind: 'leave'|'overtime'|'reimbursement'|'central_request'; subjectName: string; subtitle: string; onClose(): void; onSubmit(note: string): Promise<void> | void }`. Judul `Tolak {jenis} {nama depan}?` (cuti → `Tolak cuti Azilzah?`, reimburse → `Tolak reimburse Bayu?`, lembur → `Tolak lembur Ahmad?`, central → `Tolak pengajuan Andi?`); deskripsi `Alasan wajib, dikirim ke {nama depan} lewat notifikasi.`; pilihan cepat (chip pil 02 A-10): cuti → `Bentrok dengan rekan setim`, `Target proyek`, `Dokumen kurang`, `Ajukan tanggal lain`, `Lainnya`; reimburse (lokal & pusat) → `Struk tidak terbaca`, `Di luar kebijakan`, `Nominal tidak sesuai`, `Duplikat`, `Lainnya`; lembur → **tanpa chip** (hanya kolom). Memilih chip mengisi **awal kalimat** kolom (`Bentrok dengan rekan setim. `) dan boleh diedit; `Lainnya` mengosongkan kolom + fokus. Kolom `Alasan *` (`TextField multiline`, penghitung `{n}/500`, **maks 500** = aturan server). Validasi: wajib, **minimal 3 karakter setelah trim** (aturan server `ApprovalApiController::reject`, `min:3`; **mockup menulis 10 → selisih disengaja, lapor**); pesan **di bawah kolom** `Alasan wajib diisi, minimal 3 karakter.`; tombol `Tolak pengajuan` (**`variant="danger"`**) `disabled` selama tidak valid, `loading` saat kirim; tombol `Batal` (ghost). **Bukan dialog `OK`**. cek: render di Expo; tombol nonaktif saat kolom kosong.
5. Buat `src/components/approvals/ApprovalCard.tsx` (kartu inbox A-02): props `{ item: ApprovalDto; role: ApproverKind; onOpen(): void; onApprove(): void; onReject(): void; busy?: boolean }`. Layout (atas→bawah): baris avatar (`EmployeeAvatar` yang ada) + `employee_name` (13.5/700) + `{kind} · {employee_position/department}` (11.5 `colors.mut3`) + **umur antrean** di kanan atas (`item.group` apa adanya: `Hari ini`/`Kemarin`/`Minggu ini`/`Sebelumnya` + `time_str`); baris isi per jenis: cuti → `Tanggal {date_str}`, `Durasi {details.duration}`, `Sisa cuti {details.quota}` (**hanya bila `details.quota` tidak null**), peringatan `Bentrok: {details.conflict_warning}` (**hanya bila tidak null**; ikon `AlertTriangle`, `colors.wr`); lembur → `Tanggal {date_str}`, `Jam {summary}`, `Durasi {details.duration}`; reimburse lokal → `Nominal {formatted_amount}`, `Keperluan {details.purpose}`, `Struk {attachment_urls.length} foto` (hanya bila > 0); ke pusat → pill `{centralStageLabel(status)}` (ikon `Globe`, nada `violet`) + `Nominal {formatted_amount}` + `Tahap Anda: {GM/Lead/CEO}` + `Lampiran {n} file` + teks `4 tahap — buka detail untuk memutuskan`. **Aksi**: jenis cuti/lembur/reimburse lokal → dua tombol `Tolak` (ghost bertulisan `colors.dg`, ikon `X`) dan `Setujui` (primary, ikon `Check`), tinggi 48, **tombol biasa — tanpa geser/tahan**; ke pusat → hanya tautan `Lihat detail` (tidak ada Setujui/Tolak cepat). `busy` → tombol nonaktif + spinner. Status selalu ikon + teks. cek: typecheck.
6. Buat `src/components/approvals/ApprovalDetailParts.tsx`: `DecisionBar` (bar bawah lengket: `Tolak` + `Setujui`; label tombol utama `Setujui` atau, untuk ke pusat, `Setujui & teruskan ke {tahap berikutnya}`; saat item sudah diputuskan pihak lain: bar diganti baris status `Pengajuan ini sudah diproses.` + tombol `Kembali ke Inbox`), `ReceiptStrip` (kartu mini struk dari `attachment_urls`; ketuk → `Linking.openURL(url)` seperti kode lama baris ~277; gagal muat → kotak abu `Tidak bisa memuat foto · coba lagi`), `ItemsList` (baris `{name} ×{qty}` + `{formatted_subtotal}`). cek: typecheck.

> Commit grup B.

### Grup C — Inbox (A-02, A-08, perbaikan G7)

7. `ApprovalsScreen.tsx` — **perbaikan bug dulu (G7)**, satu perubahan per bug, tes tetap hijau:
   a. **Duplicate keys**: ganti `key={it.id}` (baris ~230) menjadi `key={`${it.type}:${it.id}`}` (id cuti dan lembur bisa sama).
   b. **Filter reimburse salah**: baris 114 `item.type === 'reimburse'` tidak pernah cocok (server mengirim `reimbursement` untuk reimburse lokal). Ganti ke `item.type === 'reimbursement'`; label chip `Reimburse`; hapus chip `clarification` (tidak ada di server; G4).
   c. `isReimburse` (baris 226) juga `=== 'reimbursement'`.
   cek: `npx jest --ci src/screens/__tests__/ApprovalsScreen.test.tsx` hijau; `grep -n "'reimburse'" src/screens/ApprovalsScreen.tsx` → kosong.
8. Ganti header: `ScreenHeader` judul per peran: `gm` → `Persetujuan GM`, `lead` → `Persetujuan R&D Leader`, `ceo` → `Persetujuan CEO` (dari `approverKind(employee.account_role)`; `useAuth()`); **hapus** pil `Khusus Management`. **Segmen `Menunggu · {n} | Selesai`: tab `Selesai` TIDAK dibangun** (tidak ada endpoint riwayat — **TIDAK ADA — lihat G3**; `GET /approvals` hanya status pending). Tampilkan hanya judul bagian `Menunggu · {n}` (n = `meta.total` bila ada). Tombol `Saya` kanan atas (mockup) **tidak dibangun** (daftar pribadi ada di tab Ajukan).
9. Chip filter jenis (`Chip` 02 A-9, hitungan dalam chip dari `countByKind`): `Semua {n}`, `Cuti {n}`, `Lembur {n}`, `Reimburse {n}`, `Ke pusat {n}` (chip `Ke pusat` hanya bila `isCentralRequestEnabled()` dari F4 **atau** ada item `central_request`; peran `lead`/`ceo` → **hanya** chip `Ke pusat`, tanpa chip jenis lain). **Chip `Koreksi`/`Tinjau` tidak ada (G4).** Hitungan hanya dari item yang sudah dimuat (halaman pertama 20); bila `meta.total > items.length` tampilkan `Semua {meta.total}` dan tanpa angka pada chip jenis (hindari angka salah) — VERIFIKASI. cek: chip memfilter benar.
10. Daftar: kelompokkan per `group` seperti sekarang (`Hari ini`, `Kemarin`, `Minggu ini`, `Sebelumnya`), tiap grup judul kecil + `ApprovalCard`. **Urutan "terlama dulu" TIDAK dibangun**: API tidak mengirim `created_at`; urutan server = jenis lalu terbaru. Lapor sebagai selisih. Header peringatan `Lebih dari 2 hari · terlama dulu` **tidak ada**.
11. Pasang `ApprovalCard` dengan aksi:
    - `onOpen` → `navigation.navigate('detail-persetujuan', { id: item.id, type: item.type, request: item })`.
    - `onReject` → buka `RejectSheet` untuk item itu; `onSubmit(note)` → `api.rejectRequest(item.type, item.id, note)` (`POST /approvals/{type}/{id}/reject`, ada); sukses → hapus item dari daftar + `useToast().show({ message: 'Pengajuan ditolak', aboveTabBar: false })` (tanpa Batalkan; keputusan menolak langsung terkirim).
    - `onApprove` (cuti/lembur/reimburse lokal saja) → **keputusan tertunda 5 dtk** (kode 4): hapus item dari daftar secara optimistis, `schedule(key, 5000, () => api.approveRequest(item.type, item.id), { onSuccess, onError })` (dari `pendingDecisions`), tampilkan `useToast().show({ message: '{Jenis} {nama} disetujui', actionLabel: 'Batalkan', duration: 5000, onAction: () => { cancel(); restore(item) } })`. Teks pesan persis mockup: `Cuti Azilzah disetujui`. **Kirim ke server baru setelah 5 dtk atau saat aplikasi masuk latar belakang** (`flushAll`). Gagal → `restore(item)` + toast galat `Gagal disetujui · {Jenis} {nama}` dengan `actionLabel: 'Coba lagi'` (`tone: 'error'`). Status 409 / `serverCode === 'already_decided'` → item hilang + toast `Pengajuan ini sudah diproses.` (tanpa pulihkan). Offline (`ApiError.code === 'network'|'timeout'`) → `restore(item)` + toast galat `Tidak tersambung. Keputusan belum terkirim.` (**keputusan TIDAK masuk antrean offline**: `QUEUE_KINDS` di `offlineQueue.ts` tidak memuat persetujuan; mockup menyebut antrean → selisih disengaja, lapor).
    - **Tidak ada dialog konfirmasi saat Setujui** (ganti perilaku detail lama; tes lama diperbarui di langkah 21).
    cek: setujui → kartu hilang, toast `Batalkan` 5 dtk; ketuk `Batalkan` → kartu kembali dan **tidak ada** request jaringan.
12. State inbox: **memuat** → 3 kartu kerangka (`colors.s3`) menggantikan `ActivityIndicator`; **kosong** → `EmptyState` (02 A-13) `Semua beres` / `Tidak ada pengajuan menunggu. Anda akan diberi notifikasi saat ada pengajuan baru.` (**tanpa** `Hari ini Anda memutuskan 11 pengajuan`, `Disetujui 9 Ditolak 2`, `Lihat riwayat` — itu G3); **error** → `LoadErrorCard` (ada) di atas daftar lama; **offline** → baris `Terakhir diperbarui {jam}` + banner global; **403** (`ApiError.status === 403`, mis. akun tanpa izin) → `EmptyState` `Anda tidak memiliki akses ke daftar persetujuan.`; muat-halaman-berikutnya error → `LoadErrorCard` kecil (sudah ada). cek: matikan jaringan → `LoadErrorCard`, data lama tetap.
13. Perbarui `ApprovalsScreen.test.tsx` bila perlu (tes paginasi memakai `findByText('Andi Saputra')`; pastikan `ApprovalCard` masih merender `employee_name`). Mock `useToast` (F2 §7 kode 2). cek: jest hijau.

> Commit grup C.

### Grup D — Detail (A-03, A-04, A-05)

14. `ApprovalDetailScreen.tsx`: **pertahankan** pencarian lewat push (`findApprovalAcrossPages`, kasus `Pengajuan tidak lagi menunggu`) dan 409. Ganti tata letak sesuai jenis (langkah 15–18). Judul `ScreenHeader`: cuti `Detail cuti` / sakit `Detail izin sakit` (dari `leaveKindFromTitle`), lembur `Detail lembur`, reimburse lokal `Detail reimburse`, ke pusat `Detail ke pusat`. Hapus `StatusPill status="wait"` kanan; ganti chip `Keputusan Anda` (nada `brand`, ikon `Send`) di bawah header. Hapus kolom `Catatan` opsional lama **kecuali** untuk lembur (lihat 16).
15. **Cuti & izin (A-03)** — urutan: identitas peminta (avatar, nama, `{posisi} · {departemen}`) → kartu `Cuti tahunan · 3 hari kerja` + `date_str` → `Alasan {details.reason}` → `Saldo cuti` (`Sisa {details.quota}` hanya bila ada; tanpa bar sebelum/sesudah — data terstruktur tidak ada: **G9**) → peringatan `Bentrok` hanya bila `details.conflict_warning` ada → kartu `Alur persetujuan`: `Diajukan {nama}` + `1 Keputusan Anda (General Manager)` + `Menunggu sejak {group}` + `Setelah diputuskan: Saldo dipotong saat disetujui · karyawan diberi tahu` (untuk sakit/izin: `saldo tidak dipotong`). **Tidak ada** `Tier`, tidak ada langkah lain. **Tidak dibangun**: kalender bentrok 5 hari, `Riwayat cuti 2026`, `Surat dokter ... Syarat terpenuhi` (data tidak ada; `attachment_urls` cuti tidak dikirim ke `/approvals` → G9). Bar bawah `DecisionBar`.
16. **Lembur (A-04)** — identitas → `Lembur hari kerja · {details.duration}` + `date_str` + jam (`summary`) → `Alasan {details.reason}` → kolom `Catatan untuk {nama depan} (opsional)` (`TextField multiline`; dikirim sebagai `note` pada **Setujui** (`api.approveRequest(type, id, note)`); pada Tolak catatan diambil dari `RejectSheet`) → `DecisionBar`. **Tidak dibangun**: bar `29 dari 40 jam`, bar per minggu, `Absen pulang tercatat/cocok`, peringatan `Melewati batas 40 jam` + catatan wajib, **perkiraan upah** (butuh data bulan berjalan & absen pulang dari `/approvals` → **G10**; upah tidak pernah di mobile).
17. **Reimburse lokal (A-05 HP1–2)** — identitas → nominal besar (`formatted_amount`) + `Kategori` **tidak ada** (jangan tampilkan) + `{purpose}` + `{jumlah item} item` → `ItemsList` (`details.items`) → `ReceiptStrip` (`attachment_urls`, `{n} foto struk · ketuk untuk memperbesar`) → peringatan oranye bila `itemsTotalMismatch(item)` (`Total item tidak sama dengan nominal.`, ikon `AlertTriangle`, `colors.wr`/`wrs`) → kartu `Keputusan tunggal`: `Reimburse lokal diputuskan satu kali oleh Anda (General Manager). Berapa pun nominalnya, tidak ada tahap lanjutan. Setelah disetujui statusnya langsung Disetujui.` → `DecisionBar` (`Tolak` / `Setujui`). **Tidak ada** peringatan ambang nominal. Struk layar penuh bergerak (cubit/geser) **tidak dibangun** (ketuk → buka tautan seperti kode lama).
18. **Ke pusat (A-05 HP3, inbox Lead/CEO)** — identitas → `Tahap {GM/R&D Leader/CEO} · Anda` (chip) + nominal + `{purpose}` → `Tag` `Alur khusus · aktif untuk perusahaan tertentu` → `TierStepper steps={getTaiwanTierSteps(status, tx)}` (judul bagian `Rantai persetujuan pusat`; **satu-satunya tempat TierStepper di approver**) → `ItemsList` + `ReceiptStrip` + `Metode bayar` (`details.payment_method`/`bank_name`/`account_number` seperti kode lama) → penjelasan `{Peran sebelumnya} sudah menyetujui. Anda di tahap {X}, lalu {Y}.` dibuat dari `getTaiwanTierSteps` + `nextTierStep` (bukan teks beku). Tombol utama: bila `nextStep` ada → `Setujui & teruskan ke {nextStep.title}` ; bila tidak (tahap terakhir yang bisa diputuskan di mobile) → `Setujui`. **Tidak bisa disetujui cepat dari inbox** dan **tidak ada massal** (teks `Tidak bisa disetujui massal` **dihapus**, karena massal tidak ada). Judul stepper lama `Alur Pengajuan Taiwan 4-Tier` → `Alur pengajuan ke pusat`.
19. **Aksi di detail**: `Setujui` → **tanpa dialog konfirmasi** (hapus `handleApprove` dialog baris ~148–159). Perilaku: cuti/lembur/reimburse lokal → `pendingDecisions.schedule(...)` lalu `navigation.goBack()` ke Inbox; toast (`Batalkan`, 5 dtk) muncul di Inbox (provider global, aman setelah layar ditutup); untuk `central_request` → **kirim langsung** (`await api.approveRequest(type, id, note?)`, tanpa tunda — meneruskan ke tahap berikutnya; sukses → `goBack()` + toast `Pengajuan diteruskan ke {tahap}` tanpa Batalkan). `Tolak` → `RejectSheet` → `await api.rejectRequest(...)` → sukses `goBack()` + toast `Pengajuan ditolak`. Galat: 409 → `showDecisionError` lama diubah menjadi bar status `Pengajuan ini sudah diproses.` (jangan dialog); galat lain → toast galat + tombol tetap aktif; `loading` mencegah ketuk ganda (`busy` ref).
20. **Dibuka dari push** (A-11): bila item tidak ditemukan (sudah diputuskan/tanpa izin) → tampilkan bar `Pengajuan ini sudah diproses.` + tombol `Kembali ke Inbox` (teks lama `Pengajuan tidak lagi menunggu` **dipertahankan sebagai judul**, tes memakainya). Tombol kembali selalu ke `persetujuan` (`navigation.navigate('persetujuan')` bila `canGoBack()` salah). Skema deep link **tidak diubah** (K3; lihat Pitfalls).
21. Perbarui `ApprovalDetailScreen.test.tsx`: 
    - `'asks for confirmation before approving, and only approves after confirming'` → ganti: ketuk `Setujui` **tidak** memunculkan dialog; `pendingDecisions` menjadwalkan; pakai `jest.useFakeTimers()` + majukan 5000 ms → `api.approveRequest` dipanggil 1×.
    - `'requires a note before rejecting'` → diganti: ketuk `Tolak` membuka sheet; tombol `Tolak pengajuan` nonaktif sampai catatan ≥ 3 karakter (`getByLabelText('Alasan penolakan')`), lalu terkirim `api.rejectRequest('leave','1','Kuota tim penuh')`.
    - `'shows the tier stepper ...'` → diperbarui di F2 (label `Tahap 2 dari 4, General Manager.`); judul `Alur pengajuan ke pusat`.
    - `'explains when the pushed request is no longer pending'` → tetap (`Pengajuan tidak lagi menunggu`).
    Mock `useToast` (F2 §7 kode 2). **Jangan menghapus tes; jangan melemahkan assertion izin.** cek: jest hijau.

> Commit grup D.

### Grup E — Beranda approver, tab, tim hari ini (A-01, A-09)

22. `ManagementCard.tsx` (A-01 "Perlu keputusan"): kartu bento di bawah hero absen milik sendiri (hero **tetap paling atas**). Isi: angka besar `{n}` + `Perlu keputusan Anda` + tombol `Buka` (→ `navigation.navigate('persetujuan')`); di bawahnya tile-tile jenis (`BentoTile`): `Cuti {n}`, `Lembur {n}`, `Reimb. {n}` (+ `Ke pusat {n}` bila ada). **`Koreksi`, `Tinjau`, `sudah lebih dari 2 hari` tidak ada** (G4/G5). Sumber: `useHomeFeed` sekarang hanya mengembalikan total (`pendingApprovalCount`); tambah di `useHomeFeed.ts` hitungan per jenis (`countByKind(items)`) tanpa mengubah panggilan jaringan (`api.getApprovals()` yang sama). Bila `n === 0` → **satu baris** `Semua beres` / `Tidak ada pengajuan menunggu keputusan Anda.` (bento tidak hilang; ikon `Check`). Gagal memuat → baris `Tidak bisa memuat, coba lagi` (ketuk = muat ulang); offline → `Terakhir diperbarui {jam}`. Teks lama `3 menunggu Anda` / `Persetujuan · khusus Management` **diganti** (`{n} menunggu`/`Perlu keputusan Anda`); perbarui `HomeScreen.test.tsx` (`'3 menunggu Anda'`).
23. Gerbang peran di Beranda: ganti `isManagementProfile(profile)` (pencocokan nama jabatan: `includes('manager')`, `includes('gm')` — rapuh) dengan `approverKind(profile.account_role) in {'gm','lead','ceo'}`; bila `account_role` **undefined** (server lama) → pakai `isManagementProfile` sebagai cadangan. `gm` melihat kartu penuh; `lead`/`ceo` melihat kartu dengan satu tile `Ke pusat {n}` saja dan **tanpa** `TeamStatusCard`/Tim hari ini (mockup A-09: R&D Leader dan CEO hanya inbox pusat). cek: `HomeScreen.test.tsx` (peran contoh `manager_hrd`) hijau.
24. `TeamStatusCard.tsx` (A-01 bagian "Seluruh ... hari ini"): judul `Seluruh karyawan hari ini` (**bukan** `Seluruh PTI`) + tautan `Lihat semua` (-> `tim-hari-ini`) + `Langsung · {jam}`; empat sel `SummaryRow` dengan **angka persis dari server** (`GET /team/attendance/today` -> `summary`): `{present} Hadir`, `{late} Terlambat`, `{on_leave} Cuti/izin`, `{absent} Belum`. Jangan menjumlah/menurunkan angka sendiri (tidak ada "196 karyawan" kecuali server mengirim total; **jangan** menampilkan baris total). Daftar `Belum absen`/`Terlambat` berfoto = **tidak dibangun** (endpoint hanya mengirim 20 absen terakhir + hitungan; daftar "belum absen" = **G5**). Hanya tampil untuk `gm`.
25. `TeamTodayScreen.tsx` (A-09; route `tim-hari-ini`; endpoint `GET /team/attendance/today` → `api.getTeamAttendanceToday()`): restyle: `ScreenHeader` `Tim hari ini` + jam `Langsung · {jam}`; 4 tile ringkasan (`Hadir`, `Terlambat`, `Cuti/izin`, `Belum` — label lama dipertahankan); chip filter `Semua`, `Terlambat`, `Belum absen`, `Cuti`, `Luar area` (**sudah ada di kode**; pertahankan logikanya; hanya `Chip` baru); baris anggota: avatar + nama + `{departemen}` + jam masuk (`num`) + `StatusPill` (`Tepat` ok / `Terlambat` warn / `Luar area` ikon `MapPin`); tombol `Ingatkan` (pengingat lokal yang sudah ada — dialog `Pengingat Terkirim` dipertahankan). **Tidak dibangun**: pencarian nama/NIK, filter departemen, profil singkat sheet (butuh data NIK/cuti tim; G5). Auto-refresh tiap 60 dtk (tambahkan `setInterval` 60000 dengan `useFocusEffect` bila belum ada; bersihkan saat blur). Kosong: `Tidak ada anggota tim pada filter ini.` (teks lama); error: `LoadErrorCard` (403 → `Anda tidak memiliki akses ke halaman ini.` — mis. CEO, bug G7; **jangan** menampilkan teks mentah server).
26. Badge tab `Ajukan` untuk approver: di `CustomTabBar.tsx` (A-1) bila `approverKind(account_role) ∈ {gm,lead,ceo}` → angka = total persetujuan menunggu (`pendingApprovalTotal`), tampil `9+` bila > 9; sumber: hook baru `useApprovalBadge()` di `src/components/home/useHomeFeed.ts` (memakai `api.getApprovals({ page: 1, per_page: 1 })` dan `meta.total`; dijalankan saat fokus + tiap `data.revision` berubah; **bukan polling**). Untuk karyawan biasa tetap badge pengajuan sendiri (F2/F4). `accessibilityLabel` `Ajukan, {n} menunggu keputusan`. Jalan masuk inbox dari tab Ajukan: di `LeaveScreen.tsx` (tab `pengajuan-cuti`) tambahkan di atas segmen satu baris tautan **hanya untuk approver**: ikon `ClipboardCheck` + `Persetujuan · {n} menunggu` + chevron → `navigation.navigate('persetujuan')`. (Mockup menjadikan Inbox layar pertama tab Ajukan; di sini Inbox tetap layar stack `persetujuan` supaya push, Beranda, dan route lama tidak rusak — **selisih disengaja #1**, lapor.)

> Commit grup E.

### Grup F — Akun web-only (A-12)

27. Tambah `WEB_ONLY` penjaga di `AuthContext.signIn` (kode 5): setelah `api.getEmployee()` berhasil, bila `approverKind(profile.account_role) === 'web_only'` → `await removeAccessToken(token)` (jangan `setEmployee`), kembalikan `{ success: false, serverCode: 'web_only_role', status: 403, webOnlyRole: profile.account_role }` (tipe balik `signIn` ditambah `webOnlyRole?: string`). **Server belum mengirim kode `web_only_role` untuk akun tanpa data karyawan** (`AuthController` baris 54–56 mengirim 403 generik) → **TIDAK ADA — lihat G8**; karena itu penjaga sisi klien di atas menutup kasus akun yang punya data karyawan. Selain itu, bila `res.serverCode === 'web_only_role'` (nanti dari server) layar yang sama dipakai dengan `role` dari `res.webOnlyRole ?? 'company_admin'`. cek: tes `LoginScreen.test.tsx` baru: `signIn` mengembalikan `serverCode:'web_only_role'` → `navigation.navigate('akses-web', { role })` terpanggil.
28. Buat `src/screens/WebOnlyAccessScreen.tsx` + route `akses-web` (tambah di `types.ts`: `'akses-web': { role: 'company_admin' | 'taiwan_account' } | undefined;` dan di `AppNavigator.tsx` pada grup **tanpa login** (di samping `masuk`, `lupa-sandi`): `<Stack.Screen name="akses-web" component={WebOnlyAccessScreen} />`). Layar (A-12; **tanpa tab bar, sesi tidak dibuat**): `LoginHero compact`-gaya netral; ikon `Monitor` besar; judul per peran — `company_admin`: `Akun Anda dipakai di web`, isi `Aplikasi mobile khusus karyawan: absen, pengajuan, dan slip gaji. Admin Perusahaan mengelola data perusahaan lewat browser.`; `taiwan_account`: judul `Akses kantor pusat ada di web`, isi `Akun Taiwan membaca data perusahaan dan menyetujui Pengajuan ke pusat. Fitur ini tersedia di versi web.` Kartu: **alamat web** (host dari `API_BASE_URL` — ekspor di `services/api.ts`; hitung `new URL(API_BASE_URL).host`; **jangan menulis `hrms.pti.co.id` atau domain tertulis apa pun**) + `Buka di laptop atau browser HP`; baris fitur: untuk admin `Kelola karyawan, jadwal, payroll, laporan dan pengaturan` + `Persetujuan lengkap termasuk koreksi absen`; untuk Taiwan `Baca semua data karyawan, absensi, payroll, laporan` + `Pengajuan ke pusat` (**tanpa angka "3 menunggu"** — tidak ada datanya). Tombol utama `Buka versi web` (`Linking.openURL(origin web)`; origin = `API_BASE_URL` tanpa `/api/v1` — VERIFIKASI bentuk URL web; bila ragu → tombol hanya menyalin alamat). **`Kirim tautan ke email saya` TIDAK dibangun** (tidak ada endpoint). Tautan teks `Bukan akun Anda? Keluar` → `navigation.replace('masuk')`. **Pemilih bahasa**: pakai pemilih ID/EN yang ada (`LanguageContext`); mockup mungkin masih menampilkan pilihan ketiga — abaikan (produk hanya ID & EN). Gelap: token. cek: login dengan akun `company_admin` (seed) → layar ini muncul, **tidak** masuk ke tab.
29. Push untuk peran approver (A-11): `pushRoute.ts` **tidak diubah** (sudah memetakan `approvaldetail` ke `detail-persetujuan` untuk `rd_leader/ceo/taiwan_account/company_admin/manager_hrd/super_admin`). Karena `company_admin`/`taiwan_account` kini web-only dan tidak login di mobile, entri itu tidak terjangkau — biarkan (tidak merusak). Ringkasan notifikasi pengelompokan, pengingat harian 07.00, dan "sembunyikan isi" = **tidak dibangun** (G13; server mengirim push).

### Penutup

30. Gate penuh; semua tes baru hijau; tidak ada tes dihapus.
31. Uji manual di Expo dengan akun seed per peran (lihat `web/database/seeders`): GM (`manager_hrd`), R&D Leader, CEO, `company_admin`, karyawan biasa. Catat per peran: Beranda, tab Ajukan (badge), Inbox, detail tiap jenis, setujui + Batalkan, tolak + alasan wajib, 409 (putuskan lebih dulu di web lalu ketuk), offline.
32. Bandingkan screenshot terang + gelap (bagian 8) untuk A-01 … A-12.
33. `grep` penutup bagian 8 (tidak ada Tier, tidak ada massal, tidak ada USULAN).
34. Tulis laporan format 00 §9 + daftar selisih disengaja (bagian 8 bawah).
35. **Titik cek (WAJIB)**: bangun **build preview** dan kirim ke pemilik: `npx expo start` lalu beri pemilik QR Expo Go (jalur paling aman). Repo **tidak** punya `eas.json` (dicek), jadi build APK/EAS **tidak** disiapkan oleh fase ini; bila pemilik meminta APK, tanyakan jalur build yang dipakai (jangan membuat `eas.json`/akun EAS sendiri). **Jangan** `git push`, jangan merge. Setelah mengirim: **berhenti dan tunggu persetujuan pemilik**; F7 tidak dimulai sebelum pemilik mengatakan lanjut.

## 6. Spesifikasi per layar

Peran (dari `employee.account_role`; backend memfilter data di `GET /approvals` sesuai `ApprovalAuthorizationService`):
| Peran | Mobile | Isi inbox |
|---|---|---|
| `manager_hrd` (General Manager / Management), `super_admin` | ya | cuti, lembur, reimburse lokal, + `central_request` tahap `pending_gm`/`pending` (super admin: semua tahap) ; Tim hari ini |
| `rd_leader` | ya | **hanya** `central_request` `pending_lead`/`pending` |
| `ceo` | ya | **hanya** `central_request` `pending_ceo` |
| `company_admin`, `taiwan_account` | **tidak** (A-12) | — |
| karyawan biasa | ya, tanpa inbox | `GET /approvals` → 403 `forbidden`; menu/kartu persetujuan disembunyikan |

### A-01 · Beranda approver
- **File**: `src/screens/HomeScreen.tsx`, `components/home/ManagementCard.tsx`, `TeamStatusCard.tsx`, `useHomeFeed.ts`. **Route**: tab `beranda`.
- **Endpoint**: `GET /dashboard` → `api.getDashboard()` (hero & data, via `useData`); `GET /approvals` → `api.getApprovals()`; `GET /team/attendance/today` → `api.getTeamAttendanceToday()` (hanya `gm`).
- **Layout**: `HomeHeader` → hero absen (F2/F3; **tidak digeser**) → kartu `Perlu keputusan Anda` (langkah 22) → `Seluruh karyawan hari ini` (langkah 24) → `Pengajuan saya` (F3). 
- **Copy**: `Perlu keputusan Anda`, `Buka`, `Cuti`, `Lembur`, `Reimb.`, `Ke pusat`, `Semua beres`, `Tidak ada pengajuan menunggu keputusan Anda.`, `Seluruh karyawan hari ini`, `Lihat semua`, `Hadir`, `Terlambat`, `Cuti/izin`, `Belum`.
- **State**: memuat (skeleton), kosong (`Semua beres`), error (`Tidak bisa memuat, coba lagi`), offline (`Terakhir diperbarui {jam}`), beda peran (lihat tabel; lead/ceo hanya tile `Ke pusat`).
- **Dark**: hero sama; kartu token. **Tidak dibangun**: tile `Koreksi`, `Tinjau`, `lebih dari 2 hari` (G4/G5), daftar belum absen dengan foto.

### A-02 · Inbox persetujuan
- **File**: `src/screens/ApprovalsScreen.tsx` + `components/approvals/ApprovalCard.tsx`, `RejectSheet.tsx`. **Route**: `persetujuan` (Stack). Masuk dari Beranda (`ManagementCard`), tab Ajukan (tautan approver), push.
- **Endpoint**: `GET /approvals?page=&per_page=20` → `api.getApprovals({ page, per_page })`; `POST /approvals/{type}/{id}/approve` → `api.approveRequest(type, id, note?)`; `POST /approvals/{type}/{id}/reject` → `api.rejectRequest(type, id, note)`.
- **Layout**: header (judul per peran) → chip jenis → daftar per `group` → `ApprovalCard`.
- **State**: lihat langkah 12. **Beda peran**: lead/ceo hanya `Ke pusat`; gm semua.
- **Tidak dibangun**: segmen `Selesai` (**G3**), tombol `Saya`, urutan terlama, mode pilih banyak, setujui massal, filter urutan/umur, offline antre.

### A-03 · Detail cuti & izin — **File**: `ApprovalDetailScreen.tsx` (+ `ApprovalDetailParts.tsx`). **Route**: `detail-persetujuan` (params `{ id, request }` atau `{ id, type }` dari push). **Endpoint**: approve/reject sama. Layout/Copy: langkah 15. State: 409 → bar status; offline → toast galat; saldo tidak cukup → tampilkan pesan server bila `approve` gagal (tidak ada data saldo setelahnya di klien; **tombol Setujui tetap aktif**, server yang menolak).

### A-04 · Detail lembur — langkah 16.

### A-05 · Detail reimburse (lokal) + ke pusat — langkah 17–18; inbox Lead/CEO = A-02 dengan satu chip.

### A-06 · Koreksi absen & tinjau absen — **TIDAK dibangun**. Tidak ada endpoint: `/approvals` hanya melayani `leave|overtime|reimbursement` (`TYPE_ALIASES`) → **TIDAK ADA — lihat G4**. Tidak ada kartu/route.

### A-07 · Sheet Tolak (+ setujui massal) — `RejectSheet.tsx`; langkah 4, 11, 19. **Setujui massal / pilih banyak / konfirmasi massal / `POST /approvals/bulk` TIDAK dibangun** (dihapus dari rencana).

### A-08 · Hasil keputusan & inbox kosong — toast `Batalkan` (langkah 11), toast galat merah (`Gagal disetujui · … Coba lagi`), `EmptyState` `Semua beres` (langkah 12). **Layar hasil massal TIDAK dibangun.** Hitung badge ikut turun (query ulang saat fokus).

### A-09 · Tim hari ini — langkah 25. Route `tim-hari-ini`. Endpoint `GET /team/attendance/today`. **Tidak dibangun**: pencarian, filter departemen, daftar belum absen, profil singkat (**G5**).

### A-10 · Riwayat keputusan saya — **TIDAK dibangun** (**G3**; `GET /approvals` hanya pending). Tidak ada tab `Selesai`.

### A-11 · Push notifikasi persetujuan — tidak ada perubahan kode di F6 selain perilaku detail dari push (langkah 20). Pengelompokan/pengingat harian 07.00/"sembunyikan isi" = **G13**, tidak dibangun. Tidak ada tombol Setujui di layar kunci (server/OS).

### A-12 · Akun yang tidak bisa masuk mobile — `WebOnlyAccessScreen.tsx`, route `akses-web` (BARU, tanpa login). Endpoint: tidak ada (login `POST /auth/login` → `api.login`; kode `web_only_role` **TIDAK ADA — lihat G8**; sementara penjaga sisi klien setelah `GET /employee`). Copy/State: langkah 28. State: `company_admin`, `taiwan_account`, super admin (lolos login; **tidak ada fitur mobile** → bila `super_admin` login, ia **tetap** diperlakukan `gm` (inbox semua) — jangan arahkan ke A-12; mockup menyebut "sebaiknya" saja).

### Role differences (ringkas untuk uji)
GM: Beranda penuh, inbox semua jenis, Tim hari ini. R&D Leader: inbox hanya `Ke pusat` (tahap Lead), detail dengan stepper, tombol utama `Setujui & teruskan ke General Manager`; tanpa Tim hari ini. CEO: inbox hanya `Ke pusat` tahap CEO, tombol `Setujui & teruskan ke Kantor Pusat Taiwan`. Admin/Taiwan: A-12. Karyawan: tidak ada inbox.

## 7. Potongan kode

**Kode 1 — `src/services/approverRole.ts`**
```ts
export type ApproverKind = 'gm' | 'lead' | 'ceo' | 'web_only' | 'none';
/** Peran akun (`EmployeeDto.account_role`) → perilaku approver di mobile (00 §3 butir 9). */
export function approverKind(role?: string | null): ApproverKind {
  switch (role) {
    case 'manager_hrd': case 'super_admin': return 'gm';
    case 'rd_leader': return 'lead';
    case 'ceo': return 'ceo';
    case 'company_admin': case 'taiwan_account': return 'web_only';
    default: return 'none';
  }
}
export const isMobileApprover = (k: ApproverKind) => k === 'gm' || k === 'lead' || k === 'ceo';
```

**Kode 2 — `src/services/approvalView.ts`** (fungsi murni; VERIFIKASI field `details.items[].subtotal` dan `amount` pada `ApprovalDto`)
```ts
import type { ApprovalDto } from './api';
export const isCentral = (i: ApprovalDto) => i.type === 'central_request';
export const isLocalReimburse = (i: ApprovalDto) => i.type === 'reimbursement';
export function leaveKindFromTitle(title: string, tx: (id: string, en: string) => string): string {
  const code = (title.split(' · ')[0] || '').trim().toLowerCase();
  if (code === 'annual') return tx('Cuti tahunan', 'Annual leave');
  if (code === 'sick') return tx('Sakit', 'Sick leave');
  if (code === 'important') return tx('Izin alasan penting', 'Important-reason leave');
  return code ? code.charAt(0).toUpperCase() + code.slice(1) : tx('Cuti', 'Leave');
}
export function countByKind(items: ApprovalDto[]) {
  return items.reduce((a, i) => { const k = i.type === 'leave' ? 'leave' : i.type === 'overtime' ? 'overtime' : i.type === 'central_request' ? 'central' : 'reimburse'; a[k] += 1; return a; }, { leave: 0, overtime: 0, reimburse: 0, central: 0 });
}
export function itemsTotalMismatch(i: ApprovalDto): boolean {
  const items = i.details?.items ?? [];
  if (!items.length || typeof i.amount !== 'number') return false;
  return items.reduce((s, x) => s + x.subtotal, 0) !== i.amount;
}
export function centralStageLabel(status: string | undefined, tx: (id: string, en: string) => string): string {
  if (status === 'pending_gm') return tx('Tahap GM', 'GM stage');
  if (status === 'pending_ceo') return tx('Tahap CEO', 'CEO stage');
  if (status === 'pending_taiwan' || status === 'sent_to_central') return tx('Tahap Taiwan', 'Taiwan stage');
  return tx('Tahap R&D Leader', 'R&D Leader stage');
}
```

**Kode 3 — `src/services/pendingDecisions.ts`** (keputusan tertunda; modul tunggal di luar React supaya tahan layar ditutup)
```ts
import { AppState } from 'react-native';

type Entry = { timer: ReturnType<typeof setTimeout>; run: () => void };
const entries = new Map<string, Entry>();
const listeners = new Set<() => void>();
const notify = () => listeners.forEach((l) => l());

export function schedule(key: string, delayMs: number, commit: () => Promise<unknown>, done: { onSuccess?: () => void; onError?: (e: unknown) => void }) {
  entries.get(key) && cancel(key);
  const run = () => {
    const e = entries.get(key); if (!e) return;
    clearTimeout(e.timer); entries.delete(key); notify();
    commit().then(() => done.onSuccess?.(), (err) => done.onError?.(err));
  };
  entries.set(key, { timer: setTimeout(run, delayMs), run });
  notify();
  return () => cancel(key);
}
export function cancel(key: string) { const e = entries.get(key); if (!e) return false; clearTimeout(e.timer); entries.delete(key); notify(); return true; }
export function flushAll() { [...entries.values()].forEach((e) => e.run()); }
export const pendingKeys = () => [...entries.keys()];
export function subscribe(l: () => void) { listeners.add(l); return () => { listeners.delete(l); }; }
AppState.addEventListener('change', (s) => { if (s !== 'active') flushAll(); });
```
VERIFIKASI: di tes vitest, `react-native` tidak bisa diimpor; pisahkan pendaftaran `AppState` ke fungsi `installAppStateFlush()` yang dipanggil dari `App.tsx`/`ApprovalsScreen` (bukan saat impor), dan tes hanya menguji `schedule/cancel/flushAll`. Pakai `key = `${type}:${id}``.

**Kode 4 — alur Setujui cepat di inbox** (`ApprovalsScreen.tsx`)
```tsx
const approveQuick = (item: ApprovalItem) => {
  const key = approvalKey(item);
  hideItem(item);                                   // optimistis: keluarkan dari daftar (state `hidden` set)
  const kind = leaveKindFromTitle(item.title, tx);  // cuti → "Cuti tahunan"; lembur/reimburse pakai type_label
  const cancelPending = schedule(key, 5000, () => api.approveRequest(item.type, item.id), {
    onSuccess: () => void fetchApprovals(),
    onError: (e) => {
      if (e instanceof ApiError && (e.status === 409 || e.serverCode === 'already_decided')) { toast.show({ message: tx('Pengajuan ini sudah diproses.', 'This request was already processed.') }); void fetchApprovals(); return; }
      restoreItem(item);
      toast.show({ tone: 'error', message: e instanceof ApiError && (e.code === 'network' || e.code === 'timeout') ? tx('Tidak tersambung. Keputusan belum terkirim.', 'Not connected. The decision was not sent.') : tx(`Gagal disetujui · ${item.employee_name}`, `Approval failed · ${item.employee_name}`), actionLabel: tx('Coba lagi', 'Retry'), onAction: () => approveQuick(item) });
    },
  });
  toast.show({ message: tx(`${kind} ${firstName(item.employee_name)} disetujui`, `${kind} ${firstName(item.employee_name)} approved`), actionLabel: tx('Batalkan', 'Undo'), duration: 5000, onAction: () => { cancelPending(); restoreItem(item); } });
};
```
`firstName(name)` = `name.split(' ')[0]`. Mockup: `Cuti Azilzah disetujui` (nama depan saja). `ApiError` dari `../services/api`.

**Kode 5 — penjaga peran web-only di `AuthContext.signIn`** (sisipkan setelah `const profile = await api.getEmployee();` dan cek `generation`):
```ts
if (approverKind(profile.account_role) === 'web_only') {
  await removeAccessToken(token);
  return { success: false, status: 403, serverCode: 'web_only_role', webOnlyRole: profile.account_role };
}
```
(impor `approverKind` dari `../services/approverRole`). `LoginScreen.tsx`: sebelum menampilkan galat generik, `if (res.serverCode === 'web_only_role') { navigation.navigate('akses-web', { role: (res.webOnlyRole as 'company_admin'|'taiwan_account') ?? 'company_admin' }); return; }`. Tipe balik `signIn` ditambah `webOnlyRole?: string` (dan `status` dari F3 bila sudah ada; bila F3 belum dikerjakan, tambahkan `status?: number | null` juga).

## 8. Cek lulus

Gate: [ ] `npm run typecheck` [ ] `npm run lint` [ ] `npx vitest run` [ ] `npx jest --ci`.

Grep (dari `mobile\`):
- [ ] `grep -rniE "Tier [0-9]|tier_label" src/screens src/components --include=*.tsx` → kosong (jangan merender `tier_label` dari server; "Tier" hanya boleh ada di `services/*` komentar). 
- [ ] `grep -rniE "bulk|setujui massal|pilih banyak|Setujui [0-9]+ pengajuan|massal" src --include=*.tsx --include=*.ts` → kosong.
- [ ] `grep -rn "TierStepper" src --include=*.tsx` → hanya `ui/TierStepper.tsx`, `ApprovalDetailScreen.tsx` (dalam cabang `isCentral`), `ReimburseScreen.tsx` (cabang `central_request`).
- [ ] `grep -rniE "Finance|persetujuan atasan|> ?Rp ?5|5\.000\.000" src/screens src/components` → kosong.
- [ ] `grep -n "key={it.id}\|=== 'reimburse'" src/screens/ApprovalsScreen.tsx` → kosong (bug G7 diperbaiki).
- [ ] `grep -rn "showAlert" src/screens/ApprovalDetailScreen.tsx` → tidak ada dialog konfirmasi Setujui (`Setujui pengajuan?` hilang).
- [ ] `grep -rniE "Perseverance|PTI|pti\.co\.id" src/screens/WebOnlyAccessScreen.tsx src/screens/Approval*.tsx src/components/approvals` → kosong.
- [ ] `grep -rniE "geser untuk|tahan untuk|swipe to|hold to" src/screens src/components` → kosong.
- [ ] `grep -n "web_only" src/context/AuthContext.tsx src/screens/LoginScreen.tsx src/services/approverRole.ts` → ada.
- [ ] `grep -rn "#[0-9A-Fa-f]\{6\}" src/components/approvals src/screens/WebOnlyAccessScreen.tsx` → kosong.

Uji perilaku (manual, centang):
- [ ] Setujui cepat → kartu hilang, toast `{Jenis} {nama} disetujui` + `Batalkan`; `Batalkan` dalam 5 dtk → kartu kembali, **tidak ada request** (cek log jaringan); tanpa tindakan → request `POST /approvals/{type}/{id}/approve` terkirim 1×; aplikasi ke latar belakang < 5 dtk → request terkirim segera.
- [ ] Tolak → sheet; tombol `Tolak pengajuan` nonaktif sampai alasan ≥ 3 karakter; pesan di bawah kolom, bukan dialog `OK`; terkirim dengan `note`.
- [ ] Ke pusat: tidak ada tombol Setujui cepat di kartu; detail menampilkan `TierStepper` 4 tahap; tombol `Setujui & teruskan ke …`.
- [ ] 409 (diputuskan orang lain): kartu hilang + toast `Pengajuan ini sudah diproses.`; dari push: bar status + `Kembali ke Inbox`.
- [ ] Peran: `rd_leader` hanya chip `Ke pusat`; `ceo` sama; `company_admin`/`taiwan_account` → layar A-12 dan **tidak** ada sesi (token terhapus); karyawan biasa tidak melihat kartu/tautan persetujuan.
- [ ] Offline: setujui → kartu kembali + toast `Tidak tersambung. Keputusan belum terkirim.`

Screenshot terang + gelap (360 px) vs mockup, per kode: [ ] A-01 (belum absen, tanpa antrean) · [ ] A-02 (semua, filter Reimburse, `Lihat detail` ke pusat; **tanpa** mode pilih banyak/filter lembar urutan) · [ ] A-03 (cuti; sakit) · [ ] A-04 (lembur; **tanpa** bar 40 jam) · [ ] A-05 (reimburse lokal, nominal besar, ke pusat tahap GM, inbox Lead, inbox CEO) · [ ] A-07 (sheet Tolak terisi, validasi kosong) · [ ] A-08 (toast Batalkan, toast galat, inbox kosong `Semua beres`) · [ ] A-09 (tim hari ini) · [ ] A-11 (hanya detail dari push) · [ ] A-12 (admin, taiwan). **A-06 dan A-10 tidak dibangun** — tulis di laporan.

**Selisih disengaja (wajib dilaporkan ke pemilik)**: (1) Inbox tetap route `persetujuan` + tautan di tab Ajukan, bukan layar pertama tab Ajukan; (2) tidak ada tab `Selesai`/riwayat (G3); (3) tidak ada koreksi/tinjau absen (G4); (4) tidak ada setujui massal (keputusan pemilik); (5) minimal alasan tolak 3 karakter (aturan server) bukan 10; (6) keputusan offline tidak diantre; (7) tidak ada urutan "terlama dulu" dan umur antrean memakai `group`; (8) tidak ada bar 40 jam/perkiraan upah/bentrok terstruktur/saldo sebelum→sesudah (G9, G10); (9) A-09 tanpa pencarian, filter departemen, daftar belum absen (G5); (10) A-12 memakai penjaga sisi klien sampai G8; (11) bahasa hanya ID & EN (keputusan pemilik 18 Nov); tidak ada `Kirim tautan ke email saya`.

## 9. Commit

Di `mobile\` branch `redesign/ui-v2`, tanpa `Co-Authored-By`, tanpa push:
1. `feat(approvals): approver role, view helpers and pending-decision queue with tests` (grup A)
2. `feat(approvals): reject sheet, approval card and detail parts` (grup B)
3. `fix(approvals): unique list keys and reimbursement filter` (langkah 7, terpisah)
4. `feat(approvals): inbox with quick approve (undo toast), reject sheet and empty states` (grup C)
5. `feat(approvals): single-decision detail for leave, overtime and local reimbursement; four-step stepper for central requests` (grup D)
6. `feat(approvals): approver home card, tab badge and team-today restyle` (grup E)
7. `feat(auth): friendly web-only access screen for company admin and taiwan account` (grup F)
8. `test(approvals): update expectations for single-decision flow` (bila terpisah)

## 10. Pitfalls

- **Tes lama yang harus diperbarui (jangan dihapus)**: `ApprovalDetailScreen.test.tsx` — `'asks for confirmation before approving...'` (dialog dihapus), `'requires a note before rejecting'` (kini sheet), `'shows the tier stepper ...'` (teks tahap berubah di F2; judul `Alur Pengajuan Taiwan 4-Tier` → `Alur pengajuan ke pusat`); `HomeScreen.test.tsx` `'3 menunggu Anda'`; `LoginScreen.test.tsx` (cabang `web_only_role`); `ApprovalsScreen.test.tsx` (paginasi; `findByText('Andi Saputra')` harus tetap tampil). Pertahankan assertion izin/peran.
- **Bug G7 di `ApprovalsScreen`**: `key={it.id}` duplikat antar jenis (id cuti = id lembur); filter `reimburse` tidak pernah cocok karena server mengirim `reimbursement` untuk reimburse lokal (`formatReimbursement`). Perbaiki dulu (langkah 7) sebelum restyle.
- **Jangan menampilkan `tier_label`/`details.tier_label`/`status` mentah dari server**: server (`ApprovalApiController::formatReimbursement`) masih mengirim teks "Tier 1: Review Teknis…", "Tier 2: Verifikasi HRD & GM" — bertentangan dengan keputusan 00 §3 butir 9. Bangun label di klien dari `status` (`centralStageLabel`, `getTaiwanTierSteps`). (Perapian teks server = F8, web.)
- **`title` cuti dari server memuat kode jenis mentah** (`annual · 3 hari`): jangan tampilkan apa adanya; pakai `leaveKindFromTitle`.
- **`is_unread` selalu `true`** dari server (semua item): jangan memakainya untuk titik "belum dibaca".
- **Tipe `type` berbeda**: `GET /approvals` → `leave | overtime | reimbursement | central_request`; URL aksi menerima alias (`leave`, `overtime`, `reimbursement`, `central_request`). Gunakan `item.type` apa adanya pada `api.approveRequest/rejectRequest`.
- **Aksi approve TIDAK idempoten di server** (route tidak memakai middleware `idempotent`): satu keputusan = satu panggilan. Karena itu tunda 5 dtk dan hindari ketuk ganda (`busy`, `pendingKeys()`); jangan mencoba ulang otomatis POST.
- **Risiko keputusan tertunda**: bila aplikasi dimatikan paksa dalam 5 dtk, keputusan **tidak terkirim** padahal toast sudah muncul. `AppState` `background` memicu `flushAll()` untuk menekan risiko; tetap lapor ke pemilik. Layar yang menampilkan hitungan (badge) harus ikut turun hanya setelah commit sukses (query ulang), bukan saat optimistis.
- **Toast & tes**: `useToast()` melempar bila `ToastProvider` tidak ada → mock di semua tes layar (F2 §7 kode 2).
- **Role string**: `employee.account_role` bernilai `manager_hrd`, `rd_leader`, `ceo`, `taiwan_account`, `company_admin`, `super_admin`. `isManagementProfile` (pencocokan nama jabatan, mis. `includes('manager')`) rapuh — hanya cadangan untuk server lama tanpa `account_role`.
- **Admin/Taiwan**: backend `AuthController` memang masih mengizinkan login bila ada data karyawan; penjaga klien (langkah 27) menutup celah sampai G8. Jangan mengubah backend di F6.
- **CEO/GM `GET /team/attendance/today` → 403** untuk peran tanpa izin `view_attendance` (G7 "CEO team-today 403"): tampilkan pesan ramah, jangan teks server mentah.
- **Deep link**: tidak ada `scheme` di `app.json`/`app.config.js` dan tidak ada `ptihrms` di repo; push memakai payload `screen` (`pushRoute.ts`, `listenForPush` di `AppNavigator`). Mockup menulis `hrms://approvals/...` — **jangan menambah skema** sebelum nama produk final (K3).
- **Data contoh di mockup** (Dimas Wirawan, 196 karyawan, `Seluruh PTI`, `hrms.pti.co.id`) bukan untuk kode: nama pemutus, nama tenant, domain tidak boleh tertulis; selalu dari data/`API_BASE_URL`.
- Cache offline: jangan menyimpan data persetujuan/nominal ke `offlineCache` (hanya data lama di memori layar). Tidak menambah penyimpanan baru.
- `lint --max-warnings 0`: hapus impor tak terpakai (`showAlert`, `StatusPill` lama, `getAvatarColor` hex di `ApprovalsScreen.tsx` baris 129 — **hex mentah daftar avatar harus diganti** dengan `EmployeeAvatar` atau token; jangan mempertahankan array hex).

## Daftar G tambahan yang disebut di file ini (belum ada di PLAN-IMPLEMENTASI.md)

| ID | Kebutuhan | Dipakai di |
|---|---|---|
| G8 | `AuthController@login` mengirim kode `web_only_role` (403) per peran (Admin Perusahaan, Taiwan Account) | A-12 |
| G9 | Data terstruktur pada item `/approvals` cuti: saldo sebelum→sesudah, rekan setim bentrok, lampiran surat dokter, riwayat cuti | A-03 |
| G10 | Item `/approvals` lembur memuat total bulan peminta (vs 40 j), absen pulang tercatat | A-04 |
| G13 | Preferensi notifikasi persetujuan (langsung/ringkasan, pengingat 07.00, sembunyikan isi) | A-11 |
