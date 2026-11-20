# F4 · Mobile — Layanan (M-20 … M-49)

Ikuti `00-aturan-dan-cara-kerja.md`. Token `01`. Komponen `02` (ID `A-n`; dibuat di F2, **dipakai, bukan ditulis ulang**). Mockup: `final/mobile-pengajuan.html`.

## Pembaruan 18 Nov — gap yang kini dibangun

Keputusan pemilik 18 Nov: gap yang dibutuhkan **dibangun** di fase backend (FB) sebelum fase ini. Daftar lengkap: `FB-00-triase-gap.md`.

**Prasyarat backend:** FB-3a (G2), FB-3b (G11, G14, G15, G37), FB-5 (G12), FB-4a (G46), FB-4b (G47) selesai.

| G | Layar / fallback lama | Kini dibangun penuh | FB |
|---|---|---|---|
| G2 | Menu "Ke pusat" selalu tampil / disembunyikan manual | Tampil hanya bila toggle perusahaan aktif | FB-3a |
| G11 | Estimasi upah lembur dihitung di klien / disembunyikan | Estimasi dari server (M-28/29/30) | FB-3b |
| G12 | Dokumen tanpa wajib-setujui | Wajib setujui + log persetujuan (M-45/46) | FB-5 |
| G14 | Rekan setim cuti / libur tidak ada | Rekan setim cuti + libur terstruktur di form cuti (M-23/24) | FB-3b |
| G15 | Tanpa batalkan lembur / "Ingatkan GM" | Tombol Batalkan lembur + Ingatkan GM (M-30) | FB-3b |
| G37, G46, G47 | Data cuti / slip / reimburse dasar | Pakai field baru (saldo sebelum/sesudah, slip dibuka, kategori/umur reimburse) | FB-3b / 4a / 4b |

**Tetap fallback:** G47 sub-item setuju massal (TOLAK).

Teks lama di bawah yang berbunyi "jangan dibangun / pakai fallback" untuk G yang BANGUN dianggap digantikan oleh bagian ini; bila ragu, ikuti bagian ini dan `FB-00-triase-gap.md`.

## 1. Tujuan

Menggambar ulang hub Pengajuan, form & detail cuti/izin, lembur, reimburse lokal, pengajuan ke pusat, gaji, slip, notifikasi, dokumen HR, dan layar kunci — dengan aturan persetujuan final (00 §3 butir 9):

- **Cuti, izin, lembur, reimburse lokal, koreksi absen = SATU keputusan** oleh General Manager / Asisten GM / Management. Teks status: **`Menunggu keputusan GM/Management`**. **Dilarang**: Tier 1/2/3, tahap Finance, "persetujuan atasan langsung", "alur Anda → Atasan → HRD", aturan "> Rp 5 jt tambah tahap".
- **Pengajuan ke pusat (`central_request`)** = 4 tahap (R&D Software Engineering Leader → General Manager → CEO → Kantor Pusat Taiwan), fitur khusus perusahaan tertentu (PTI). `TierStepper` hanya di sini.

## 2. Prasyarat

- F1, F2 selesai (cek: `ls src/components/ui/{BottomSheet,Toast,EmptyState,BrandSurface}.tsx src/components/home/{AnnounceCard,BentoTiles}.tsx`).
- F3 **tidak wajib**, tapi bila dikerjakan lebih dulu, tidak bertabrakan (file berbeda).
- Repo `C:\PROJECT\External\System HR\mobile`, branch `redesign/ui-v2`, `git status` bersih, gate baseline dicatat.
- Keputusan terbuka: **G2** (toggle "alur ke pusat") **belum ada** → default F4: opsi `Pengajuan ke pusat` **tetap tampil seperti kode sekarang** lewat satu fungsi `isCentralRequestEnabled()` (langkah 3) yang mengembalikan `true`; G2 nanti mengubah fungsi itu. **G4** (koreksi absen) belum ada endpoint → tidak dibangun.

## 3. File wajib dibaca

Mockup `mobile-pengajuan.html` M-20 … M-49 (terang + gelap) termasuk catatan "Kenapa begini/State/Izin". `02` A-5a, A-6, A-7, A-8, A-9, A-10, A-11, A-13, A-14, A-15. Kode: `src/screens/{LeaveScreen,LeaveFormScreen,OvertimeScreen,ReimburseScreen,ReimburseFormScreen,CentralRequestFormScreen,PayrollScreen,PayslipDetailScreen,NotificationScreen,DocumentScreen,LockScreenPreview}.tsx`, `src/components/leave/*`, `src/components/QueuedSubmissions.tsx`, `src/components/AttachmentPickerRow.tsx`, `src/services/{leaveTabs,leaveHistory,leaveQuota,leaveValidation,leaveDateRange,overtime,payslip,documents,tierSteps,queueSummary,offlineQueue}.ts`, `src/context/OfflineContext.tsx`, `src/navigation/types.ts`. Tes: `src/screens/__tests__/{LeaveFormScreen,ReimburseFormScreen,PayrollScreen}.test.tsx`.

## 4. File yang boleh diubah / dibuat

Path dasar `C:\PROJECT\External\System HR\mobile\`.

**MODIFY**: `src/screens/LeaveScreen.tsx`, `LeaveFormScreen.tsx`, `OvertimeScreen.tsx`, `ReimburseScreen.tsx`, `ReimburseFormScreen.tsx`, `CentralRequestFormScreen.tsx`, `PayrollScreen.tsx`, `PayslipDetailScreen.tsx`, `NotificationScreen.tsx`, `DocumentScreen.tsx`, `LockScreenPreview.tsx`; `src/components/leave/{LeaveApprovalFlow,LeaveDetailModal,LeaveTypePicker,LeaveDateSection,LeaveReasonSection}.tsx`; `src/components/QueuedSubmissions.tsx` (gaya); tes `src/screens/__tests__/{LeaveFormScreen,ReimburseFormScreen,PayrollScreen}.test.tsx` (hanya ekspektasi teks).

**BARU**: `src/services/centralRequest.ts` (satu fungsi `isCentralRequestEnabled`), `src/components/leave/ApprovalDecisionCard.tsx` (kartu "Keputusan GM / Management"), `src/components/leave/RequestTypeSheet.tsx` (lembar "Mau mengajukan apa?"), `src/components/leave/OvertimeMonthCard.tsx` (kartu jam vs batas).

**JANGAN diubah**: `services/api.ts`, `offlineQueue.ts`, `offlineCache.ts`, `OfflineContext.tsx` (logika), `leaveValidation.ts`, `overtime.ts` (selain konstanta batas bila F3 belum menambahkannya), `tierSteps.ts` logika, `AppNavigator.tsx`, route names, `useQueueDraft`/`submit` (antrean offline). **Jangan** menambah dependensi (khususnya `expo-local-authentication`; tidak terpasang).

## 5. Langkah bernomor

Satu langkah = satu perubahan; setelah tiap langkah `npm run typecheck` hijau (cek). Gate penuh sebelum tiap commit.

### Grup A — fondasi aturan "satu keputusan"

1. Buat `src/services/centralRequest.ts`:
   ```ts
   /** G2 (belum ada backend): fitur "alur pengajuan ke pusat" aktif per perusahaan. Sementara selalu true seperti perilaku sekarang. */
   export function isCentralRequestEnabled(): boolean { return true; }
   ```
   cek: typecheck. (Tes vitest kecil `centralRequest.test.ts` memastikan `true` — opsional.)
2. Buat `src/components/leave/ApprovalDecisionCard.tsx`: props `{ status: 'pending'|'approved'|'rejected'|'cancelled'; decidedBy?: string|null; decidedAt?: string|null; note?: string|null }`. Isi: judul `Keputusan GM / Management`; baris: pending → ikon `Clock` + `Menunggu keputusan GM/Management` + sub `Satu keputusan, tidak ada tahap lanjutan`; approved → `Check` + `Disetujui` (+ ` oleh {decidedBy}` **hanya bila server mengirim nama**); rejected → `X` + `Ditolak` + kutipan `note` (warna `colors.dg`); cancelled → `Minus` + `Dibatalkan`. **Tidak** ada stepper/Tier. Gunakan `Card`, `StatusPill`. cek: typecheck.
3. `src/components/leave/LeaveApprovalFlow.tsx` (saat ini menggambar `Anda → Atasan → HRD`): **ganti isinya** menjadi `ApprovalDecisionCard status="pending"` ditambah baris `Anda mengajukan` (nama dari `useAuth().employee.name`) → `1 Keputusan GM / Management · saldo dipotong saat disetujui` (untuk cuti tahunan) atau `· saldo tidak dipotong` (sakit/izin). Nama file/ekspor dipertahankan agar pemanggil tidak berubah. cek: `grep -n "Atasan\|HRD" src/components/leave/LeaveApprovalFlow.tsx` → kosong.
4. `src/components/leave/LeaveDetailModal.tsx`: ganti `Menunggu keputusan atasan/HRD` (baris ~261) menjadi `Menunggu keputusan GM/Management` (EN `Awaiting GM/Management decision`). Jadikan modal ini `BottomSheet` (A-10) bila mudah (opsional); minimal: isi detail memakai `ApprovalDecisionCard`. cek: `grep -rn "atasan/HRD" src --include=*.tsx` → kosong (kecuali di komentar).

> Commit grup A.

### Grup B — Hub Pengajuan (M-20) dan lembar "Ajukan"

5. Buat `src/components/leave/RequestTypeSheet.tsx` (`BottomSheet`): judul `Mau mengajukan apa?`; 5 baris (ikon kotak + judul + sub) — **teks persis mockup**: `Cuti & izin` / `Tahunan, sakit, izin, dinas luar` → `navigation.navigate('form-cuti')`; `Lembur` / `Sisa kuota {x} dari 40 jam` → `navigation.navigate('lembur')`; `Reimburse` / `Uang pribadi terpakai, wajib struk` → `navigation.navigate('form-reimburse')`; `Pengajuan ke pusat` / `Minta barang/dana ke Taiwan` → `navigation.navigate('form-pengajuan')` (**hanya bila `isCentralRequestEnabled()`**; berikan tag kecil `Alur khusus` bergaya `Tag` A-15); `Koreksi absen` / `Lupa absen atau jam salah` → **TIDAK dibangun** (TIDAK ADA endpoint — lihat G4): jangan tampilkan baris ini. Penutup: `Ketuk area gelap untuk menutup` (sub teks kecil). cek: sheet terbuka dari tombol `Ajukan`.
6. `LeaveScreen.tsx` (hub; **route tab `pengajuan-cuti`**): ganti `ScreenHeader` ke versi `large`: judul `Pengajuan`, tombol kanan `Ajukan` (`AppButton inline compact primary` ikon `Plus`) → buka `RequestTypeSheet` (gantikan tombol `+` lama; **`accessibilityLabel` lama `Ajukan cuti baru` dipertahankan** pada tombol agar tes aman). Di bawahnya `Segmented`: `Cuti` · `Izin` · `Lembur` · `Reimburse`. **Nilai id segmen cuti/lembur/izin tidak diubah** (`LeaveTab` di `services/leaveTabs.ts`; push payload `tab` memakainya). Segmen `Reimburse` (`id: 'reimburse'`, hanya UI): ketuk → `navigation.navigate('reimburse')` (layar daftar reimburse yang ada) dan **jangan** mengubah segmen terpilih (tetap di segmen sebelumnya) — selisih disengaja dari mockup (mockup menyatukan daftar; menyatukan butuh F4 lanjutan); lapor. Segmen `Koreksi` **tidak ada** (G4).
7. Kartu saldo cuti (segmen `Cuti`): `BrandSurface variant="hero"` radius 24 padding 16: eyebrow `SALDO CUTI TAHUNAN {tahun}`; angka besar `{sisa}` + `dari {jatah} hari`; bilah 12 blok (A-? bentuk: 12 kotak kecil 8 px; **terpakai** = `overlay.w28`, **menunggu** = `fixed.amberSoft`, **sisa** = putih) — jumlah blok = `total_entitlement` (bulatkan; bila > 24 tampilkan bilah biasa); 4 statistik: `Terpakai {n}`, `Menunggu {n}`, `Sisa bersih {n}`, `Hangus 31 Des`. Sumber: `leaveQuota.ts` (`dashboard.leave_quota`: `remaining_days`, `used_days`, `pending_days`, `effective_balance`) — gunakan fungsi yang sudah dipakai kode lama untuk `usedAnnualDays`, `totalQuota`. cek: angka sama dengan layar lama.
8. Daftar `Riwayat pengajuan` (segmen Cuti/Izin): baris `AnnounceCard`-gaya: judul `Cuti tahunan · 2 hari`, sub `24–25 Nov · menunggu GM`, kanan `StatusPill` (`Menunggu` warn, `Disetujui` ok, `Ditolak` danger, `Dibatalkan` neutral). **Sub-teks menunggu = `menunggu keputusan GM/Management`** (bukan "menunggu atasan"). Tombol `Filter` (opsional; jangan dibangun bila tidak ada logikanya). Data: `useData().data.leaves` (sudah) + `leaveHistory.ts` (`leaveItems`). cek: jumlah baris = layar lama.
9. State hub: memuat (3 skeleton `colors.s3`); kosong → `EmptyState` `Belum ada pengajuan` + tombol `Ajukan` (membuka sheet); error → `LoadErrorCard`; offline → baris `Terakhir diperbarui {jam}` + banner global; antrean lokal → `QueuedSubmissions kinds={['leave']}` (dipertahankan, gaya baru). Batalkan: tombol `Batalkan pengajuan` hanya untuk status `pending` (lihat langkah 14). cek: tes `LeaveFormScreen.test.tsx` tidak terpengaruh.
10. Badge menu `Ajukan` (A-1): isi dengan jumlah `leaves` + `overtime` + `reimbursements` berstatus `pending` milik sendiri **hanya bila sudah tersedia dari `useData()`**; `reimbursements` tidak ada di `useData` → cukup `leaves` + `overtime`; jangan menambah panggilan jaringan baru. Lapor sebagai selisih.

> Commit grup B.

### Grup C — Form cuti & detail (M-23 … M-27)

11. `LeaveFormScreen.tsx` (route `form-cuti`, params `{ type?, draftId? }`): **pertahankan seluruh logika** (`useLeaveDateRange`, durasi preset, `LeaveDateRangeModal`, validasi `leaveValidation.ts`, `submit()` antrean offline, `useQueueDraft`). Restyle: `ScreenHeader` judul `Ajukan cuti` (jenis izin: `Ajukan izin`), `LeaveTypePicker` jadi `Segmented`/`Chip` `Tahunan / Sakit / Izin` (3 jenis yang ada di `leaveTypes.ts`; mockup menulis "Lainnya" — **tidak ada di kode, jangan dibangun**), ringkasan `Sel 24 – Rab 25 Nov · 2 hari kerja` + `Saldo cuti 8 → 6 hari` (teks lama `1 hari · sisa setelah ini 7 dari 12 hari` **diganti** sesuai mockup; ubah ekspektasi tes), alasan (`TextField multiline`, penghitung `{n}/1000`), lampiran (`AttachmentPickerRow`, `JPG, PNG, PDF · maks 5 MB`), kartu `LeaveApprovalFlow` (langkah 3), tombol `Kirim pengajuan` (primary). **Form 2 langkah ("Lanjut · isi alasan") TIDAK dibangun** (satu layar gulir; selisih disengaja, lapor). Info `rekan setim cuti` dan `hari libur nasional dicoret` **TIDAK dibangun**: tidak ada endpoint terstruktur — **TIDAK ADA — lihat G14** (catatan: `GET /holidays` ada → `api.getHolidays(year)`, **boleh** dipakai bila `leaveDateRange.ts` sudah memakainya; jangan menambah logika baru).
12. Validasi (urutan, pesan **di bawah kolom**, bukan dialog): tanggal selesai ≥ mulai → alasan wajib (`Alasan pengajuan cuti wajib diisi.` — **teks ini dipakai tes**; pertahankan) → saldo cukup untuk `Tahunan` (`melebihi sisa saldo ({n} hari)`: peringatan warna `colors.dg`, tombol `Kirim` nonaktif untuk cuti tahunan) → lampiran ≤ 5 MB. Sakit > 1 hari wajib surat dokter: **tidak ada aturan ini di kode/validasi** → tampilkan hanya sebagai hint `Sakit lebih dari 1 hari sebaiknya melampirkan surat dokter.`; **jangan** menonaktifkan tombol (VERIFIKASI aturan dengan pemilik).
13. Sukses (M-25 HP1): ganti dialog `Berhasil` dengan layar/lembar `Pengajuan terkirim` — judul `Pengajuan terkirim`, `Cuti tahunan Anda diteruskan ke GM / Management untuk diputuskan.`, ringkasan `Tanggal 24–25 Nov 2026`, `Lama 2 hari kerja`, `Saldo bila disetujui 6 hari`, kartu `ApprovalDecisionCard status="pending"` (`Menunggu` + `Keputusan GM / Management`), `Anda akan dapat notifikasi setiap kali status berubah.`, tombol `Lihat detail` (→ tab `pengajuan-cuti` buka detail) + `Selesai`. **Nomor pengajuan `CT-2611-0187` TIDAK ditampilkan** (API tidak mengirim nomor untuk cuti; `LeaveRequestDto` tidak punya `number`). Bila antrean offline (`submit` mengembalikan antrean) → pesan lama `showQueuedNotice` dipertahankan.
14. Detail & batalkan (M-25 HP2–4, `LeaveDetailModal`): isi = jenis + rentang + `Saldo 8 → 6 hari` + alasan + `Timeline persetujuan` **dua baris saja**: `Diajukan · {nama} · {tanggal}` dan `Keputusan GM / Management · Menunggu` (`ApprovalDecisionCard`); disetujui → semua hijau, tombol batalkan **hilang**; ditolak → baris merah `Ditolak` + `rejection_reason` (field `LeaveRequestDto.rejection_reason`, ada) + tombol `Ajukan ulang` (membuka `form-cuti` dengan `type` yang sama; **tidak** menyalin isian — `draftId` hanya untuk antrean). Tombol `Batalkan pengajuan` hanya `status === 'pending'` → `BottomSheet` `Batalkan pengajuan cuti?` / `Cuti {rentang} akan ditarik. GM mendapat pemberitahuan. Saldo tetap {n} hari.` / tombol `Tidak jadi` (ghost) + `Ya, batalkan` (**variant danger**). **Kolom "Alasan pembatalan (opsional)" TIDAK dibangun** (endpoint tidak menerima alasan). Aksi: `api.cancelLeaveRequest(id)` (`POST /leave-requests/{id}/cancel`, ada) → sukses `useToast().show({ message: 'Pengajuan cuti dibatalkan', aboveTabBar: true })` (tanpa `actionLabel` — tidak ada urungkan). Setelah disetujui: teks `Pembatalan setelah GM menyetujui tidak bisa dari HP. Hubungi GM / Management.` Nama pemutus (`Dimas Wirawan`) **tidak ada** di API → jangan menampilkan nama.

> Commit grup C.

### Grup D — Lembur (M-28 … M-30)

15. Tambah konstanta (bila F3 belum): di `src/services/overtime.ts`: `export const OVERTIME_MONTHLY_LIMIT_HOURS = 40;` (sama dengan `OvertimeController::MONTHLY_LIMIT` web). cek: `grep -n OVERTIME_MONTHLY_LIMIT_HOURS src -r`.
16. `OvertimeMonthCard.tsx`: judul `Lembur November 2026`, angka `14,5 / 40 jam`, bilah (putih = disetujui, kuning = menunggu, pucat = sisa kuota), tiga stat `Disetujui 12 j`, `Menunggu 2,5 j`, `Sisa 25,5 j`. Hitungan dari `data.overtime` bulan berjalan (status `approved` / `pending`; durasi dari `start_time`/`end_time` — pakai fungsi yang sudah ada `approvedOvertimeHoursInMonth` dan `calculateOvertimeEstimate`/`overtime.ts`; jangan menulis rumus baru bila ada). **`Estimasi upah ± Rp …` TIDAK dibangun**: upah per jam tidak boleh dihitung di HP dan tidak ada endpoint → **TIDAK ADA — lihat G11**.
17. `OvertimeScreen.tsx` (route `lembur` form + `OvertimeContent` di tab Lembur): restyle sesuai M-29: `Tanggal`, `Jam mulai`, `Jam selesai`, `Durasi 3 jam` (otomatis), `Total Nov setelah ini 17,5 / 40 jam` (peringatan kuning `colors.wr` + ikon `AlertTriangle` bila > 40; **tombol kirim tetap aktif**), `Uraian pekerjaan *` (maks 1000), tombol `Ajukan {n} jam lembur`. Validasi urutan: jam selesai > jam mulai (`Jam selesai lembur harus lebih besar dari jam mulai.` — teks ini dipakai kode/tes; pertahankan) → uraian wajib → kirim (`api.postOvertime`, `submit` antrean). Teks aturan lembur (`Jam ke-1 × 1,5, jam berikutnya × 2 ...`) hanya bila sudah ada di kode; bila tidak, **jangan menulis aturan upah baru**.
18. Daftar `Lembur saya Nov 2026`: baris `Sab 14 Nov · 4 jam` / `09.00–13.00 · {uraian}` + `StatusPill`; menunggu → `Menunggu` + sub `menunggu keputusan GM/Management`. Detail lembur (M-30): jam, uraian, `Keputusan GM / Management` (`ApprovalDecisionCard`), **`Absen pulang 19.34 · cocok` dan `Batalkan`/`Ingatkan GM` TIDAK dibangun**: tidak ada endpoint batalkan lembur / ingatkan (`routes/api.php` hanya `GET/POST /overtime`) → **TIDAK ADA — lihat G15**; info `Masuk payroll Nov bila disetujui sebelum 25 Nov` **jangan** (tanggal tutup tidak tersedia).

> Commit grup D.

### Grup E — Reimburse lokal & ke pusat (M-31 … M-35)

19. `ReimburseScreen.tsx` (route `reimburse`): ganti segmen `Semua / Reimburse / Ke pusat` → `Segmented` A-9 (id lama dipertahankan). Kartu ringkas atas: `Menunggu persetujuan {n}` + total `Rp …`, `Belum dibayar {n}` + total (hitung dari `ReimbursementDto.total_amount` per `status`: `pending`/`pending_*` = menunggu; `approved`/`sent_to_central` = belum dibayar). Baris daftar: ikon struk (reimburse) vs ikon `Globe` (ke pusat) + judul `purpose` + sub `Reimburse · Rp 485.000`; kanan `StatusPill` via `reimburseStatus()` — **ubah label** untuk reimburse lokal: `pending` → `Menunggu GM` (+ sub `menunggu keputusan GM/Management`); ke pusat: `pending_lead` → `Menunggu R&D Leader`, `pending_gm` → `Menunggu GM`, `pending_ceo` → `Menunggu CEO`, `pending_taiwan`/`sent_to_central` → `Menunggu Taiwan` (ikon `Globe`, nada `violet`), `approved` → `Disetujui`, `paid` → `Dibayar`, `rejected` → `Ditolak`, `cancelled` → `Dibatalkan`. Hapus label lama `Review R&D Leader`, `Verifikasi GM / HRD`, `Otorisasi CEO`, `Proses HQ Taiwan`, `Dibayar (PAID)`.
20. Detail reimburse (lembar `selectedItem`, baris ~340–420): jenis `reimburse` → rincian biaya (`items`), foto struk (`attachment_urls`), `ApprovalDecisionCard` (**bukan** `TierStepper`; lihat F2 langkah 26), `Dibayar ke {bank} •••• {4 akhir}` hanya bila data bank ada, batalkan hanya `status === 'pending'` (`api.cancelReimbursement`, `POST /reimbursements/{id}/cancel`, ada). Jenis `central_request` → `TierStepper steps={getTaiwanTierSteps(status, tx)}` + `Tag` `Alur khusus · aktif untuk perusahaan tertentu` + teks `Tidak bisa dibatalkan dari HP setelah dikirim ke pusat. Hubungi GM / Management.` bila `status` ∈ `pending_taiwan`/`sent_to_central`/`approved`/`paid` (tombol batalkan disembunyikan) — untuk `pending_lead`/`pending_gm`/`pending_ceo` tombol batalkan **tetap** seperti kode lama. Judul stepper: `Alur pengajuan ke pusat`. **Nama pemutus per tahap (`Budi Santoso`, `Dimas Wirawan`) TIDAK ada di API** → tampilkan hanya nama tahap + status.
21. `ReimburseFormScreen.tsx` (route `form-reimburse`): pertahankan logika (struk wajib ≥ 1, validasi inline, tes `ReimburseFormScreen.test.tsx` mengacu teks `Lampirkan minimal 1 foto struk pembayaran.`, `Isi keterangan keperluan reimburse.`, `Deskripsi pengeluaran wajib diisi.`, `Nominal biaya wajib lebih dari 0.`, `0/5 foto · maks. 5 foto, masing-masing 5 MB`, tombol `Kirim · Rp …` — **semua teks ini dipertahankan**). Restyle: `Foto struk *` thumbnail + `Tambah`, `Kategori` chip (`Transport / Makan dinas / Perlengkapan / Kesehatan`) **hanya bila kode sudah punya kategori**; bila tidak, **jangan** menambah kolom kategori (payload API tidak punya field itu). `Tanggal pengeluaran` (`DateField`), `Nominal`, `Catatan / keperluan *`, kartu rekening `BCA •••• 4821 a.n. … · dari profil` (data `employee.bank_*`; tombol `Ubah` → `navigation.navigate('profil')`), kartu `ApprovalDecisionCard`-versi-form: `Keputusan GM` → `Dibayar` (dua langkah ikon; **tanpa nominal ambang**: tampilkan `Nominal besar tidak menambah tahap; GM tetap memutuskan satu kali, lalu dibayar.` bila total > 0 — teks ini dari mockup). **Kamera struk dengan deteksi tepi (M-31 HP3) TIDAK dibangun** (butuh pustaka native; tidak terpasang). Tombol `Kirim · Rp {total}`.
22. `CentralRequestFormScreen.tsx` (route `form-pengajuan`): pertahankan logika. Restyle M-34: tag `Alur khusus · aktif untuk perusahaan tertentu (PTI)` — **tulis `perusahaan tertentu` tanpa nama tenant di kode** (teks `(PTI)` di mockup adalah contoh; ganti `Alur khusus · aktif untuk perusahaan tertentu`); `Keperluan *`; kartu item (nama, spesifikasi, jumlah, harga, `Subtotal Rp …`), `Tambah item (maks 10)`, `Total perkiraan · {n} item Rp …`; `Metode pembayaran` (`Tunai` — `Diambil di kasir Kantor Pusat`; `Transfer bank` — `Ke rekening karyawan`) — **ganti** `Kantor Pusat PTI` menjadi `kasir kantor` jika nama kantor tidak ada di data; rekening dari profil bila `Transfer`; lampiran; kartu `Alur persetujuan`: `R&D Leader → GM → CEO → kantor pusat Taiwan. Setelah dikirim ke pusat tidak bisa dibatalkan dari HP.`; tombol `Kirim · Rp {total}`. Teks lama `Pengajuan ke pusat berhasil dikirim ke Management.` → `Pengajuan ke pusat terkirim. Menunggu R&D Leader.` Entri hanya dari `RequestTypeSheet` bila `isCentralRequestEnabled()`.

> Commit grup E.

### Grup F — Gaji, slip, notifikasi, dokumen, layar kunci (M-38 … M-49)

23. `PayrollScreen.tsx` (tab `penggajian`; endpoint `GET /payroll` → `api.getPayroll()`): kartu `BrandSurface hero` `Gaji bersih · Oktober 2026` + `Rp ••••••••` + `Dibayar 28 Okt` + grafik 6 batang (**batang tetap tampil tanpa angka saat tersembunyi**; label `Mei Jun Jul Agu Sep Okt` dari `period`) + `+1,2% vs Sep` (hitung di HP, sudah ada di kode: `deltaPercent`). Ikon mata (`Eye`/`EyeOff`) menampilkan nominal sementara. **Nominal tersembunyi bawaan setiap kali layar dibuka** (state `hideAmount` awal `true`, sudah ada) dan **disembunyikan lagi saat aplikasi ke latar belakang**: tambah `AppState.addEventListener('change', s => { if (s !== 'active') setHideAmount(true); })`. Pilihan **tidak disimpan** (selisih disengaja dari "disimpan lokal per perangkat"; lebih aman). Daftar `Slip gaji 2026`: `Oktober 2026` + `Rp •••••••` + `Dibayar`. Baris `November 2026 sedang diproses · Slip terbit 25 Nov · dibayar 28 Nov` **hanya bila** datanya ada (`cutoff_date`); jangan mengarang tanggal.
24. State gaji: memuat; kosong sah `Belum ada data slip gaji` (teks lama dipakai tes: `EMPTY_TITLE`) ; **offline tanpa cache** = layar ketiga M-38: judul `Slip gaji butuh koneksi internet`, `Slip tidak disimpan di perangkat demi keamanan. Periksa koneksi lalu coba lagi.`, tombol `Coba lagi`, catatan `Kenapa tidak ada salinan? Data gaji hanya dimuat saat dibuka dan tidak pernah disimpan di HP.` — **ini sudah perilaku kode** (cache tidak menyimpan payroll). Pertahankan `OFFLINE_MESSAGE`/`ERROR_TITLE` yang dipakai `PayrollScreen.test.tsx`; ubah tes hanya bila teks sengaja diubah. **Jangan menambah cache gaji.**
25. `PayslipDetailScreen.tsx` (route `slip-gaji`, params `{ id?, period?, slip? }`; endpoint `GET /payroll/{id}` → `api.getPayrollDetail`, PDF `GET /payroll/{id}/pdf` → `api.getPayrollPdf`): kartu hijau→merek `Gaji bersih diterima Rp …` + `{nama} · {employee_code}`; kelompok `Pendapatan` (hijau) & `Potongan` (danger-oranye `colors.dg`) dari `details[]` per `type` (`allowance`/`deduction`); tombol `Tanya HR` dan `Unduh PDF`. **Biometrik/PIN sebelum membuka slip (M-40/M-41) TIDAK dibangun**: paket `expo-local-authentication` **tidak terpasang** (`package.json`) dan PIN aplikasi tidak ada di kode → USULAN, butuh keputusan pemilik (K-baru). **Sheet `File dilindungi sandi` (M-42) TIDAK dibangun**: `PayrollController::pdf` tidak memakai sandi (VERIFIKASI) → jangan menulis "Sandi = tanggal lahir". `Unduh PDF` tetap memakai alur kode lama. `Tanya HR`: dialog lama (teks `Untuk pertanyaan rincian slip gaji ... hubungi tim Management / HRD ...` — **hapus nama perusahaan tertulis `PT Perseverance Technology Indonesia`**, ganti `perusahaan Anda`). Rincian gagal dimuat → `LoadErrorCard` `Rincian belum dapat dimuat` + `Coba lagi` (sudah ada).
26. `NotificationScreen.tsx` (route `notifikasi`; endpoints `GET /notifications` via `useData`, `POST /notifications/read` → `api.readNotification(id)`, `api.readAllNotifications()`): header `Notifikasi` + `Tandai semua dibaca` (teks lama `Tandai dibaca` → `Tandai semua dibaca`); chip `Semua · {n}`, `Pengajuan`, `Absen`, `Gaji`, `Info` (filter dari `type` notifikasi — baca nilai `type` di data nyata; bila kategori tidak bisa dipetakan, tampilkan hanya `Semua`); grup `Hari ini` / `Kemarin` / `Minggu lalu` (kode lama: `HARI INI/KEMARIN/SEBELUMNYA` → pakai tiga label mockup); baris belum dibaca = latar `colors.unr` + titik `colors.pr` + judul tebal (tanda **bukan hanya warna**). Ketuk → buka layar terkait lewat `pushDestination(payload, role)` bila payload ada. Kosong: `EmptyState` `Belum ada notifikasi` / `Kabar persetujuan, slip gaji, dan pengumuman akan muncul di sini.` + catatan `Notifikasi lebih dari 30 hari tidak disimpan` hanya bila benar (VERIFIKASI; bila tidak yakin, **jangan** tampilkan). Detail pengumuman (M-44) = `AnnouncementModal` (F3 menyentuh gaya; di sini hanya pastikan lampiran PDF tetap).
27. `DocumentScreen.tsx` (route `dokumen`; `GET /shared-files` → `api.getSharedFiles()`, unduh `download_url`): restyle: pencarian (`TextField` ikon `Search`), chip kategori (sudah), grup `BARU DIBAGIKAN`/`SEMUA DOKUMEN` (ada) → pakai gaya `Card`/`ListRow`; badge tipe berwarna (PDF/XLSX/DOCX dari `mime_type`). **Grup `Wajib dibaca`, tombol `Setujui`, pratinjau dengan "Hal 3 dari 8", centang persetujuan, log audit (M-45/M-46) TIDAK dibangun** — butuh kolom/endpoint baru → **TIDAK ADA — lihat G12**. Sebagai gantinya tombol unduh tetap; gagal buka → dialog `Gagal mengunduh` (ada). Kosong `Belum ada dokumen` (ada).
28. `LockScreenPreview.tsx` (route `layar-kunci`): hanya ganti nama produk `Sapa`/nama perusahaan tertulis dengan `ProductMark`/`PRODUCT_NAME`, dan token warna. **Widget beranda & aksi cepat notifikasi (M-49) TIDAK dibangun** (butuh modul native). Teks push yang dikirim server **tidak diubah** di mobile.
29. Gate penuh; screenshot terang + gelap semua kode (bagian 8). Perbarui tes yang gagal karena teks sengaja berubah (`LeaveFormScreen.test.tsx` ringkasan saldo; `PayrollScreen.test.tsx` bila label berubah). Jangan melemahkan assertion keamanan.
30. Laporan format 00 §9.

## 6. Spesifikasi per layar

Role: semua layar ini untuk karyawan (juga approver, karena approver juga karyawan). Approver sama, hanya Beranda/Tab Ajukan punya jalan masuk ke Persetujuan (F6).

| Kode | Nama | File (ada/BARU) | Route | Endpoint → fungsi `api.ts` |
|---|---|---|---|---|
| M-20/21/22 | Hub Pengajuan + lembar Ajukan | `screens/LeaveScreen.tsx` + `components/leave/RequestTypeSheet.tsx` (BARU) | tab `pengajuan-cuti` (param `tab`) | `GET /leave-requests` → `getLeaveRequests`; `GET /dashboard` → `getDashboard` (via `useData`); `GET /overtime` → `getOvertime`; `GET /reimbursements` → `getReimbursements` |
| M-23/24 | Form cuti (satu layar) | `screens/LeaveFormScreen.tsx` | `form-cuti` | `POST /leave-requests` → `postLeaveRequest(payload, idemKey, attachment)`; izin memakai endpoint yang sama (`leave_type: 'important'`); `GET /holidays` → `getHolidays` |
| M-25/26/27 | Terkirim, detail, batalkan, ditolak | `components/leave/LeaveDetailModal.tsx`, `ApprovalDecisionCard.tsx` (BARU) | (modal di `pengajuan-cuti`) | `POST /leave-requests/{id}/cancel` → `cancelLeaveRequest` |
| M-28/29/30 | Lembur: ringkasan, form, detail | `screens/OvertimeScreen.tsx`, `components/leave/OvertimeMonthCard.tsx` (BARU) | `lembur` + tab `pengajuan-cuti` `tab:'lembur'` | `GET /overtime` → `getOvertime`; `POST /overtime` → `postOvertime`; batalkan/ingatkan/estimasi: **TIDAK ADA — lihat G15 / G11** |
| M-31/32/33 | Reimburse lokal: form, kamera struk, detail | `screens/ReimburseFormScreen.tsx`, `ReimburseScreen.tsx` | `form-reimburse`, `reimburse` | `POST /reimbursements` → `postReimbursement`; `GET /reimbursements` → `getReimbursements`; `POST /reimbursements/{id}/cancel` → `cancelReimbursement`; `GET /reimbursements/{id}` **ada di route tetapi tidak ada fungsi `api.ts`** (daftar sudah memuat `items`; tidak perlu) |
| M-34/35 | Ke pusat (4 tahap) | `screens/CentralRequestFormScreen.tsx`, `ReimburseScreen.tsx` (detail) | `form-pengajuan`, `reimburse` | `POST /reimbursements` (`type: 'central_request'`) → `postReimbursement`; toggle fitur: **TIDAK ADA — lihat G2** |
| M-36/37 | Koreksi absen | — (tidak dibangun) | — | `POST /attendance-corrections` **tidak ada di `routes/api.php`** → **TIDAK ADA — lihat G4** |
| M-38/39 | Tab Gaji | `screens/PayrollScreen.tsx` | tab `penggajian` | `GET /payroll` → `getPayroll` |
| M-40/41/42 | Slip gaji (+kunci, PIN, unduh) | `screens/PayslipDetailScreen.tsx` | `slip-gaji` | `GET /payroll/{id}` → `getPayrollDetail`; `GET /payroll/{id}/pdf` → `getPayrollPdf`; "Tanya HR": **TIDAK ADA** (dialog informasi saja) |
| M-43/44 | Notifikasi + detail pengumuman | `screens/NotificationScreen.tsx`, `components/home/AnnouncementModal.tsx` | `notifikasi` | `GET /notifications` (via `getDashboard`/`useData`); `POST /notifications/read` → `readNotification`, `readAllNotifications`; `GET /announcements` → `getAnnouncements` |
| M-45/46 | Dokumen HR | `screens/DocumentScreen.tsx` | `dokumen` | `GET /shared-files` → `getSharedFiles`; `GET /shared-files/{id}/download` (via `saveBinaryFile`); wajib-setujui/log: **TIDAK ADA — lihat G12** |
| M-47/48 | Profil | → **F5** | `profil` | — |
| M-49/50 | Layar kunci, push, widget | `screens/LockScreenPreview.tsx` (hanya gaya) | `layar-kunci` | — (push: `POST /notifications/push-token` sudah ada) |

### Copy dan perilaku inti per layar

**M-20 Hub** — Judul `Pengajuan`; tombol `Ajukan`; segmen `Cuti | Izin | Lembur | Reimburse`; kartu saldo `SALDO CUTI TAHUNAN {tahun}` / `{n} dari {m} hari` / `{p}% sisa` / `Terpakai`, `Menunggu`, `Sisa bersih`, `Hangus 31 Des`; judul daftar `Riwayat pengajuan`; sub pending `menunggu keputusan GM/Management`. State: memuat skeleton; kosong `Belum ada pengajuan` + `Ajukan`; error `LoadErrorCard`; offline `Terakhir diperbarui {jam}` (+ banner global); izin: karyawan melihat pengajuan sendiri saja. Dark: kartu saldo sama; daftar token.

**M-21/22 Lembar Ajukan** — langkah 5. Tidak ada geser/tahan. Tutup: ketuk area gelap.

**M-23/24 Form cuti** — langkah 11–12. Urutan validasi: rentang → alasan → saldo → lampiran. Kirim → `useOffline().submit` (offline: antre + `showQueuedNotice`, kode lama).

**M-25/26/27 Detail** — langkah 13–14. Status teks: `Menunggu`/`Disetujui`/`Ditolak`/`Dibatalkan` + ikon (A-6). Disetujui: tanpa tombol batalkan.

**M-28/29/30 Lembur** — langkah 15–18. `Menunggu` = `menunggu keputusan GM/Management`.

**M-31/32/33 Reimburse** — langkah 19–21. **Satu keputusan GM berapa pun nominalnya**; tidak ada tahap Finance; tidak ada ambang.

**M-34/35 Ke pusat** — langkah 22 + 20. 4 tahap tetap; hanya di sini `TierStepper`.

**M-38/39 Gaji** — langkah 23–24. Nominal tersembunyi bawaan; offline tanpa cache = layar penjelasan.

**M-40/41/42 Slip** — langkah 25.

**M-43/44 Notifikasi** — langkah 26. **M-45/46 Dokumen** — langkah 27. **M-49 Kunci** — langkah 28.

**Items USULAN / tidak dibangun di F4** (jangan dibangun): form 2 langkah; info rekan setim cuti; hari libur dicoret; nomor pengajuan `CT-/LB-/RB-/KO-`; nama pemutus; estimasi upah lembur; batalkan/ingatkan GM lembur; kamera struk deteksi tepi; kategori reimburse (bila belum ada di kode); koreksi absen (M-36/37); biometrik/PIN slip; sandi PDF; dokumen wajib-setujui + pratinjau; widget & aksi notifikasi.

## 7. Potongan kode

**Kode 1 — auto-sembunyikan nominal gaji saat aplikasi ke latar belakang** (`PayrollScreen.tsx`):
```tsx
import { AppState } from 'react-native';
React.useEffect(() => {
  const sub = AppState.addEventListener('change', (s) => { if (s !== 'active') setHideAmount(true); });
  return () => sub.remove();
}, []);
```

**Kode 2 — label status reimburse satu keputusan** (ganti `reimburseStatus` di `ReimburseScreen.tsx`; tipe `pill` baru memakai `PillTone` dari `StatusPill`):
```tsx
function reimburseStatus(status: string, type: 'reimburse' | 'central_request', tx: Tx): { tone: PillTone; label: string } {
  switch (status) {
    case 'paid': return { tone: 'ok', label: tx('Dibayar', 'Paid') };
    case 'approved': return { tone: 'ok', label: tx('Disetujui', 'Approved') };
    case 'pending_lead': return { tone: 'warn', label: tx('Menunggu R&D Leader', 'Waiting for R&D Leader') };
    case 'pending_gm': return { tone: 'warn', label: tx('Menunggu GM', 'Waiting for GM') };
    case 'pending_ceo': return { tone: 'warn', label: tx('Menunggu CEO', 'Waiting for CEO') };
    case 'pending_taiwan':
    case 'sent_to_central': return { tone: 'violet', label: tx('Menunggu Taiwan', 'Waiting for Taiwan') };
    case 'rejected': return { tone: 'danger', label: tx('Ditolak', 'Rejected') };
    case 'cancelled': return { tone: 'neutral', label: tx('Dibatalkan', 'Cancelled') };
    default: return { tone: 'warn', label: type === 'reimburse' ? tx('Menunggu GM', 'Waiting for GM') : tx('Menunggu', 'Pending') };
  }
}
```
Semua pemanggil lama (`pill: 'wait'|'ok'|'no'|'info'`) harus diubah ke `tone` (typecheck menuntunnya).

**Kode 3 — toast tanpa urungkan** (`useToast().show({ message: tx('Pengajuan cuti dibatalkan','Leave request cancelled'), aboveTabBar: true })`). Tes jest yang memakai layar ini harus me-mock `useToast` (F2 §7 kode 2).

## 8. Cek lulus

Gate: [ ] `npm run typecheck` [ ] `npm run lint` [ ] `npx vitest run` [ ] `npx jest --ci`.

Grep (dari `mobile\`):
- [ ] `grep -rniE "Tier [123]|Tier 1|Finance|persetujuan atasan|Atasan →|> ?Rp 5|5\.000\.000" src --include=*.tsx --include=*.ts` → tidak ada di layar cuti/lembur/reimburse lokal (boleh di `tierSteps.ts` tidak lagi; kode "Tier N:" sudah dihapus F2).
- [ ] `grep -rn "TierStepper" src --include=*.tsx` → hanya `ui/TierStepper.tsx`, `ApprovalDetailScreen.tsx`, `ReimburseScreen.tsx`; di `ReimburseScreen.tsx` hanya dalam cabang `central_request`.
- [ ] `grep -rn "atasan/HRD\|Menunggu atasan" src --include=*.tsx` → kosong.
- [ ] `grep -rniE "Perseverance|pti\.co\.id" src/screens/Payslip* src/screens/Payroll* src/components/leave` → kosong.
- [ ] `grep -rn "expo-local-authentication" package.json src` → kosong (tidak ditambahkan).
- [ ] `grep -rniE "geser untuk|tahan untuk" src/screens src/components` → kosong.
- [ ] `grep -rn "payroll\|payslip" src/services/offlineCache.ts` → hanya logika **menghapus**/mengosongkan (tidak ada penyimpanan baru).

Screenshot terang + gelap (360 px) vs mockup, centang per kode:
- [ ] M-20 (segmen Cuti, Lembur, Reimburse; kosong) · [ ] M-21 (lembar Ajukan) · [ ] M-23 (form; sakit; saldo tidak cukup) · [ ] M-25 (terkirim, detail menunggu, batalkan, ditolak) · [ ] M-28 (ringkasan lembur, form, detail) · [ ] M-31 (form, nominal besar, detail) · [ ] M-34/35 (form ke pusat, detail menunggu Taiwan) · [ ] M-38 (tersembunyi, terlihat, offline tanpa cache) · [ ] M-40 (slip terlihat + tersembunyi; **tanpa** layar biometrik/PIN — catat selisih) · [ ] M-43 (daftar, kosong) · [ ] M-45 (daftar) · [ ] M-49 (hanya `LockScreenPreview` gaya baru).
- [ ] Status selalu ikon + teks · [ ] error/hapus/batalkan memakai `colors.dg` · [ ] teks `Menunggu keputusan GM/Management` ada di cuti, lembur, reimburse lokal.

## 9. Commit

Di `mobile\` branch `redesign/ui-v2`, tanpa `Co-Authored-By`, tanpa push:
1. `feat(requests): single-decision card and copy for leave, overtime and local reimbursement` (grup A)
2. `feat(requests): requests hub with type sheet and leave balance card` (grup B)
3. `feat(leave): restyle leave form, sent state, detail and cancel sheet` (grup C)
4. `feat(overtime): monthly hours vs limit card and restyled form` (grup D)
5. `feat(reimburse): status labels per decision model, central request 4-step only` (grup E)
6. `feat(payroll): hide amounts on background and restyle payslip` (grup F payroll)
7. `feat(inbox): restyle notifications and documents` (grup F lain)
8. `test(ui): update expectations for new request copy`

## 10. Pitfalls

- **Tes lama**: `LeaveFormScreen.test.tsx` menyatakan `'Ajukan Cuti'`, `'1 hari · sisa setelah ini 7 dari 12 hari'`, `'Kirim Pengajuan Cuti'`, `'Alasan pengajuan cuti wajib diisi.'`, `'3 hari'`, `'5 hari · melebihi sisa saldo (2 hari)'`, `'Pilih Rentang Tanggal Cuti'`, `'Terapkan Tanggal (5 Hari)'` → teks ringkasan & tombol sengaja berubah; ubah ekspektasi **sesuai teks baru**, jangan hapus tes. `ReimburseFormScreen.test.tsx` mengandalkan teks error & `Kirim · ` → **jangan ubah teks itu**. `PayrollScreen.test.tsx` mengandalkan `OFFLINE_MESSAGE`, `ERROR_TITLE`, `EMPTY_TITLE`, pesan server `Server sedang bermasalah...`.
- **Tipe approval vs reimburse berbeda**: `ReimbursementDto.type` = `'reimburse' | 'central_request'`, sedangkan `GET /approvals` mengirim `type: 'reimbursement'` untuk reimburse lokal (`ApprovalApiController::formatReimbursement`). Jangan menyamakan keduanya di layar karyawan.
- `LeaveTab` (`cuti|lembur|izin`) dipakai push payload (`pushRoute.ts` → `parseLeaveTab`). Jangan menghapus/menamai ulang id tab; segmen `Reimburse` hanyalah tombol navigasi.
- **Cache offline TIDAK boleh menyimpan gaji**: `offlineCache.write` membuang `payroll`; `purgeSensitive` menghapus entri slip. Jangan menambah `offlineCache.write(..., 'payroll', ...)`. Kolom bank/akun juga disaring (`SENSITIVE_KEY`).
- **Idempotency**: pengiriman cuti/lembur/reimburse memakai kunci idempoten (`useOffline().submit` / `createRequestId`). Jangan membuat kunci baru di tiap render.
- **`pilih-jenis-reimburse`** ada di `types.ts` tetapi **tidak terdaftar** di `AppNavigator` (lembar pilihan ada di dalam `ReimburseScreen`, baris ~467). Jangan menavigasi ke route itu; `RequestTypeSheet` baru menggantikan fungsinya dari hub.
- **Nama pemutus & nomor pengajuan** di mockup (`Dimas Wirawan`, `CT-2611-0187`) adalah contoh; API tidak mengirimnya → jangan ditampilkan atau dikarang.
- **Deep link**: tidak ada `scheme` di `app.json`/`app.config.js`, tidak ada `ptihrms` di repo; push memakai payload `screen`. Jangan menambah skema (K3).
- Mockup M-34 menulis `Kantor Pusat PTI` dan `(PTI)`: itu data contoh/tenant — di kode jangan menulis nama tenant.
- Slip: teks `Tanya HR` lama menyebut perusahaan secara tertulis (`PayslipDetailScreen.tsx` baris ~147) → hapus nama tenant.
- Foto struk: `attachment_urls` bisa relatif; pakai `apiAssetUrl(path)`/`api.baseUrl` seperti kode lama.
- `lint --max-warnings 0`: bersihkan impor/variabel tak terpakai (mis. `LeaveApprovalFlow` lama).

## Daftar G tambahan yang disebut di file ini (belum ada di PLAN-IMPLEMENTASI.md)

| ID | Kebutuhan | Dipakai di |
|---|---|---|
| G11 | Estimasi upah lembur dari server | M-28/29/30 |
| G12 | Dokumen HR wajib-setujui + log persetujuan | M-45/46 |
| G14 | Rekan setim cuti pada rentang tanggal + hari libur terstruktur dalam form cuti | M-23/24 |
| G15 | Batalkan lembur dan "Ingatkan GM" | M-30 |
