# F2 · Mobile — Komponen dasar

Ikuti `00-aturan-dan-cara-kerja.md` (git, gate, laporan). Nilai warna/ukuran: `01-token-desain.md`. Spesifikasi tiap komponen: `02-komponen.md` bagian A (dirujuk dengan ID `A-0` … `A-19`). **Dokumen ini tidak menyalin spesifikasi itu**; ia hanya menentukan urutan, file, dan cek. Kalau angka di sini bertabrakan dengan 02, 02 menang kecuali tertulis "selisih disengaja".

---

## Pembaruan 18 Nov — gap yang kini dibangun

Keputusan pemilik 18 Nov: gap yang dibutuhkan **dibangun** di fase backend (FB) sebelum fase ini. Daftar lengkap: `FB-00-triase-gap.md`.

**Prasyarat backend:** tidak ada gap yang dipakai langsung oleh fase ini. Bila komponen perlu `locale` (G16) atau data tenant (G6), pastikan FB-1 selesai lebih dulu; jika tidak, F2 berjalan tanpa FB.

**Tetap fallback:** tidak ada.

Teks lama di bawah yang berbunyi "jangan dibangun / pakai fallback" untuk G yang BANGUN dianggap digantikan oleh bagian ini; bila ragu, ikuti bagian ini dan `FB-00-triase-gap.md`.

## 1. Tujuan

Membangun semua komponen UI mobile yang dipakai fase F3–F6, dengan token baru dari F1, **tanpa mengubah layar** (kecuali satu pemanggilan `HeroCard` di `HomeScreen.tsx`, agar aplikasi tetap bisa dikompilasi). Setelah F2:

- Tab bar melayang baru (A-1).
- Atom: `StatusPill` (A-6), `AppButton` (A-7), `TextField`+`FieldError` (A-8), `Segmented`+`Chip` (A-9), `Card`/`ListRow`/`IconTile` (A-5b), `ScreenHeader` (A-12), `LoadErrorCard`+`SyncErrorNotice` (A-14), `TierStepper` (A-15).
- Komponen baru: `BrandSurface` (A-0), `CutoutPhoto`, `HeroCard`+`HeroCompactBar`+`deriveHero` (A-2, A-2c), `WeekStrip` (A-3), `BentoTiles` (A-4), `AnnounceCard` (A-5a), `BottomSheet` (A-10), `Toast` (A-11), `EmptyState` (A-13), `LoginHero` (A-18).
- Aturan: `TierStepper` hanya untuk `central_request`; hapus pemakaiannya di cuti/lembur/reimburse lokal (hanya hapus pemakaian; layar F4/F6 menyusul).

## 2. Prasyarat

- **F0 selesai** (branch `redesign/ui-v2` ada di `mobile\`).
- **F1 selesai**: `src/theme.ts` sudah berisi token baru (01 §6). Cek wajib (jalankan; semua harus ada hasilnya, kalau salah satu kosong → **berhenti, lapor "F1 belum selesai"**):
  ```bash
  cd "C:/PROJECT/External/System HR/mobile"
  grep -n "export const overlay" src/theme.ts
  grep -n "export const gradients" src/theme.ts
  grep -n "export const tp" src/theme.ts
  grep -n "export const shadows" src/theme.ts
  grep -n "export const brandScale" src/theme.ts
  ```
- `src/components/ui/ProductMark.tsx` dibuat F1. Cek: `ls src/components/ui/ProductMark.tsx`. Kalau tidak ada, **buat** sesuai A-18 (glyph dua lingkaran + teks "HRMS"; nama produk dari **satu konstanta** `PRODUCT_NAME = 'HRMS'` yang diekspor dari file itu) dan catat di laporan.
- Repo: `C:\PROJECT\External\System HR\mobile`, branch `redesign/ui-v2`, `git status` bersih.
- Baseline gate dicatat dulu (sebelum mengubah apa pun): `npm run typecheck; npm run lint; npx vitest run; npx jest --ci`. Catat kegagalan bawaan.

## 3. File wajib dibaca (sebelum mengedit)

1. `plan/00`, `plan/01` (bagian 0, 1.3, 2, 4), `plan/02` bagian A-0 … A-19.
2. Kode yang akan diubah (baca seluruh isinya, file-file ini kecil): `src/components/ui/{AppButton,Card,Chip,FieldError,IconTile,ListRow,LoadErrorCard,Motion,ScreenHeader,Segmented,StatusPill,SyncErrorNotice,TextField,TierStepper}.tsx`, `src/navigation/CustomTabBar.tsx`, `src/components/home/{HeroCard,HomeHeader,homeStyles}.ts(x)`, `src/screens/HomeScreen.tsx`, `App.tsx`, `src/context/ThemeContext.tsx` (hanya baca; `useTheme()` memberi `{ colors, dark }`).
3. Tes yang menyentuh area ini: `src/screens/__tests__/HomeScreen.test.tsx`, `ApprovalDetailScreen.test.tsx`, `LeaveFormScreen.test.tsx`, `LoginScreen.test.tsx`, `ProfileScreen.test.tsx`, `test/jest/render.tsx`.
4. Mockup untuk dibandingkan: `final/mobile-karyawan.html` M-05, M-06, M-07, M-02; `final/mobile-pengajuan.html` M-34 (stepper); `final/mobile-approver.html` A-07 (sheet), A-08 (toast).

## 4. File yang boleh diubah / dibuat

Path dasar: `C:\PROJECT\External\System HR\mobile\`.

**MODIFY**
- `src/navigation/CustomTabBar.tsx`
- `src/components/ui/StatusPill.tsx`, `AppButton.tsx`, `TextField.tsx`, `FieldError.tsx`, `Segmented.tsx`, `Chip.tsx`, `ScreenHeader.tsx`, `TierStepper.tsx`, `LoadErrorCard.tsx`, `SyncErrorNotice.tsx`, `Card.tsx`, `ListRow.tsx`, `IconTile.tsx`
- `src/components/home/HeroCard.tsx`, `src/components/home/HomeHeader.tsx`
- `src/screens/HomeScreen.tsx` (**hanya** blok `<HeroCard .../>` + baris yang menghitung propsnya)
- `App.tsx` (**hanya** menambah `ToastProvider`)
- Pemakai `TierStepper` di cuti/lembur/reimburse lokal: hanya hapus pemakaian di `src/screens/ReimburseScreen.tsx` untuk item bertipe `reimburse` (lihat langkah 26)
- Tes yang harus disesuaikan karena teks/ikon berubah: `src/screens/__tests__/*.test.tsx` (hanya ekspektasi teks; jangan hapus tes)
- `src/services/tierSteps.ts` (hanya teks judul/desk tahap; lihat langkah 25)

**BARU**
- `src/components/ui/BrandSurface.tsx`, `BottomSheet.tsx`, `Toast.tsx`, `EmptyState.tsx`, `LoginHero.tsx`, (`ProductMark.tsx` bila F1 belum membuatnya)
- `src/components/home/WeekStrip.tsx`, `BentoTiles.tsx`, `AnnounceCard.tsx`, `HeroCompactBar.tsx`, `CutoutPhoto.tsx`, `deriveHero.ts`, `deriveHero.test.ts`

**JANGAN diubah**
- `src/theme.ts` (milik F1; kalau token kurang, **berhenti dan lapor**, jangan menambah sendiri)
- `src/context/ThemeContext.tsx`, `src/fontSetup.ts`, `src/services/brandFont.ts`
- `src/components/home/useAbsenAction.ts` (logika absen), `src/services/*` (kecuali `tierSteps.ts` teks), `services/api.ts`, semua endpoint
- Layar lain di `src/screens/` (F3–F6 yang mengerjakan), `AppNavigator.tsx`
- Jangan menambah dependensi npm. `react-native-svg`, `lucide-react-native`, `react-native-safe-area-context` sudah ada.

## 5. Langkah bernomor

Aturan umum: **satu langkah = satu perubahan**. Setelah setiap langkah jalankan `npm run typecheck` (cek: 0 error). Setelah setiap *grup* (garis pemisah) jalankan gate penuh sebelum commit (lihat bagian 9). Urutan sengaja dibuat agar aplikasi **selalu kompilasi**: komponen baru dibuat dulu (belum ada pemakai), baru atom lama diubah dengan props lama tetap diterima.

### Grup A — fondasi tanpa pemakai (aman, tidak mengubah tampilan)

1. Buat `src/components/ui/BrandSurface.tsx`: salin kode lengkap A-0 (skeleton + `Rings`) dan tambah `export interface BrandSurfaceProps` dari A-0. cek: `npm run typecheck` hijau; tidak ada yang mengimpor file ini → tampilan aplikasi sama.
2. Buat `src/components/home/CutoutPhoto.tsx`: kode A-2 (`CutoutPhoto`), dengan impor `useId` dari `react`, `View` dari `react-native`, `fixed` dari `../../theme`. cek: typecheck hijau.
3. Buat `src/components/ui/EmptyState.tsx`: kode A-13. Impor `AppButton` dari `./AppButton`. cek: typecheck hijau.
4. Buat `src/components/ui/BottomSheet.tsx`: kode A-10 + `StyleSheet.create` dari komentar di bawah skeleton. cek: typecheck; `grep -n "useReducedMotion" src/components/ui/BottomSheet.tsx` → impor dari `../../services/useReducedMotion`.
5. Buat `src/components/ui/Toast.tsx`: kode A-11 + dua `StyleSheet` blok. Tambahkan satu opsi: `aboveTabBar?: boolean` pada `ToastOptions` (selisih disengaja #1, lihat bagian 8). Rumus `bottom`: `aboveTabBar ? useTabBarClearance() - 12 : insets.bottom + 16`. Karena `useTabBarClearance` ada di `navigation/CustomTabBar.tsx`, impor dari `../../navigation/CustomTabBar`. cek: typecheck hijau; `ToastProvider` belum dipakai.
6. Pasang di `App.tsx`: tambah `import { ToastProvider } from './src/components/ui/Toast';`, lalu ubah `<OfflineProvider><ThemedApp /></OfflineProvider>` menjadi `<OfflineProvider><ToastProvider><ThemedApp /></ToastProvider></OfflineProvider>`. `ThemedApp` tidak diubah. cek: `npx jest --ci` tidak ada tes baru yang pecah (tes layar tidak memakai `App.tsx`).
7. Buat `src/components/home/WeekStrip.tsx` (A-3), `BentoTiles.tsx` (A-4; ekspor `BentoGrid`, `BentoTile`, `SummaryRow`), `AnnounceCard.tsx` (A-5a; `Thumb` = `Svg` `LinearGradient` 140° dengan `Rect` penuh + ikon di tengah), `HeroCompactBar.tsx` (A-2c). Satu file per commit-kecil, typecheck setiap file. cek: typecheck hijau.
8. Buat `src/components/ui/LoginHero.tsx` (A-18). Bila `ProductMark` belum ada, buat dulu (lihat Prasyarat). cek: typecheck hijau. (Dipakai oleh F3 di `LoginScreen`.)

> Commit grup A (lihat bagian 9, "feat(ui): add brand surface, sheet, toast and home building blocks").

### Grup B — `deriveHero` + `HeroCard` baru (satu-satunya perubahan layar)

9. Buat `src/components/home/deriveHero.ts` (bagian 7, potongan kode 1). cek: typecheck.
10. Buat `src/components/home/deriveHero.test.ts` — **vitest** (`vitest.config.mts` hanya menjalankan `src/**/*.test.ts`, jadi file harus berakhiran `.test.ts`, bukan `.tsx`). Kasus wajib (satu `it` per baris):
    - `idle`: belum absen, `distanceMeters=null` → `state 'idle'`, `button.label 'Absen Masuk Sekarang'`, `mode 'enabled'`, `chip.text 'Belum absen hari ini'`.
    - `idle` dengan jarak 42 m, radius 100 → `chip.text 'Di area kantor · 42 m'`, `chip.tone 'ok'`.
    - `working` (masuk 07.53, sekarang 09.41, shift 08.00–17.00, `allowEarlyCheckOut=false`) → `state 'working'`, `progress.ratio` antara 0.19 dan 0.21, `button.mode 'disabled'`, label `'Absen pulang mulai 17.00'`.
    - `working` sama tetapi `allowEarlyCheckOut=true` → `button.mode 'enabled'`, label `'Absen Pulang'`.
    - `working` ratio >= 0.95: `chip.tone 'warn'`, `chip.text 'Menjelang pulang'`, tombol `enabled`, label `'Absen Pulang Sekarang'`.
    - `done`: masuk + pulang → `state 'done'`, tombol disabled `'Absen hari ini selesai'`.
    - `off`: `hasShiftToday=false` → `state 'off'`, label `'Tidak ada jadwal absen'`.
    - `outside`: `distanceMeters=180, radiusMeters=100` → `state 'outside'`, `button.mode 'warning'`, label `'Absen Masuk (di luar area)'`.
    cek: `npx vitest run src/components/home/deriveHero.test.ts` hijau.
11. Tulis ulang `src/components/home/HeroCard.tsx` mengikuti A-2 (props `HeroCardProps`, 8 kondisi, `Monogram`, `LocationChip`, `TimeBoxes`, `HeroProgress`, `HeroButton`). Nama ekspor tetap `HeroCard`. Sub-komponen ditaruh **di file yang sama**. Ukuran persis ada di A-2 (anatomi a–e). cek: typecheck akan **gagal** di `HomeScreen.tsx` (props lama) — normal, diperbaiki di langkah 12.
12. Ubah `src/screens/HomeScreen.tsx`: **hanya** bagian pemanggilan `<HeroCard>` dan kalkulasinya. Ganti dengan:
    ```tsx
    const hero = deriveHero({ now, locale, tx, flags, summary, workSchedule, hasShiftToday: true, allowEarlyCheckOut: true, distanceMeters: null, radiusMeters: data?.office?.radius_meters ?? null, employeeName, onPressAbsen });
    ...
    <HeroCard {...hero} cutoutUrl={visiblePhotoUrl} onPhotoError={onPhotoError} monogram={initials} />
    ```
    Hapus variabel `heroStatus`, `checkInTime`, `checkOutTime`, `timeString`, `dateString` **hanya bila** tidak dipakai lagi (typecheck + lint memberi tahu; `lint --max-warnings 0` gagal jika ada variabel tak terpakai). **Jangan** menambah `WeekStrip`, bento, dll. ke Beranda (itu F3). `hasShiftToday: true` selalu (jadwal hari libur belum tersedia di Beranda) dan `allowEarlyCheckOut: true` (kode lama mengizinkan pulang lebih awal; lihat Pitfalls). cek: typecheck + lint hijau.
13. Perbarui `src/screens/__tests__/HomeScreen.test.tsx`: ekspektasi `'Belum absen hari ini'` (teks lama chip) diganti dengan teks chip baru dari `deriveHero` untuk state `idle` tanpa jarak (lihat potongan kode 1: `'Belum absen hari ini'` **dipertahankan** sebagai teks chip bila jarak tidak diketahui → tes ini seharusnya tetap lulus; jalankan dulu, ubah hanya yang gagal). Tombol `'Absen Masuk Sekarang'` harus tetap ada. cek: `npx jest --ci src/screens/__tests__/HomeScreen.test.tsx` hijau.
14. Ubah `src/components/home/HomeHeader.tsx` sesuai A-2b (lonceng bulat 38, titik belum dibaca). Props yang sudah ada **dipertahankan**. cek: typecheck + jest HomeScreen hijau.

> Commit grup B.

### Grup C — tab bar

15. Ubah `src/navigation/CustomTabBar.tsx` sesuai A-1. **Jangan** menyentuh fungsi `openAbsenScan`, alert wajah, `useAttendanceOnlineCheck`. Yang diubah: `NAV_HEIGHT` 70→64; `tabBarBottom` jadi `Math.max(14, insetBottom + 8)`; array `tabs`; JSX; `styles`. Label tab baru: `Beranda`, `Riwayat`, `Ajukan`, `Gaji` (via `tx`). Hapus `activeDot` dan `fixed.navInactive`/`fixed.accentPink`. Badge Ajukan: terima dari `useData()` bila ada field hitungan; kalau tidak ada **sembunyikan badge** (A-1 VERIFIKASI). cek: `npm run typecheck` hijau; `grep -n "navInactive\|accentPink" src/navigation/CustomTabBar.tsx` → kosong.
16. `useTabBarClearance()` ikut berubah (nilai baru). Layar yang memakainya tidak perlu diubah. cek: jalankan semua jest (`npx jest --ci`); tes yang me-mock `useTabBarClearance: () => 100` tetap lulus.

> Commit grup C.

### Grup D — atom (props lama tetap diterima)

17. `StatusPill.tsx`: ganti seluruh isi dengan kode lengkap A-6. **Jangan hapus** tipe lama `status`/`customText`/`label`/`showDot` (kompatibilitas). cek: typecheck hijau (semua pemakai lama tetap kompilasi); `grep -rn "StatusPill" src | wc -l` dicatat; tinjau tiap pemakai agar nada benar (menunggu=`warn`, diproses=`info`, disetujui=`ok`, ditolak=`danger`, dibatalkan=`neutral`) — **hanya** pemakai yang jelas salah nada yang disesuaikan; sisanya F4–F6.
18. `AppButton.tsx`: tambah varian `white`, `glass`, prop `inline`, ubah ukuran/warna sesuai A-7. Props lama (`title, variant, size, loading, icon, disabled, style`) tetap. Perubahan perilaku: `disabled` = `opacity .45`, bukan abu-abu (A-7 State). cek: typecheck; `npx jest --ci` (tes yang `getByText('Kirim · ...')` tetap lulus).
19. `TextField.tsx` + `FieldError.tsx` sesuai A-8. Props lama (`label, leftIcon, rightAction, containerStyle, error, inputRef`) tetap; tambah `hint?`, `required?`, `disabled?`. Fokus netral (border `colors.ink` + cincin `colors.ring`). `FieldError` tambah ikon `CircleAlert` (VERIFIKASI nama ikon: `grep -n "CircleAlert" node_modules/lucide-react-native/dist/lucide-react-native.d.ts`; bila tidak ada pakai `AlertCircle`). cek: `npx jest --ci src/screens/__tests__/LoginScreen.test.tsx` hijau (tes teks galat inline tidak berubah).
20. `Segmented.tsx` + `Chip.tsx` sesuai A-9 (props tidak berubah). cek: typecheck.
21. `ScreenHeader.tsx` sesuai A-12 (tambah `large?: boolean`; props lama tetap). cek: typecheck; buka satu layar yang memakainya di Expo web (`npx expo start`, tekan `w`) → tombol kembali bulat 40.
22. `Card.tsx`, `ListRow.tsx`, `IconTile.tsx` sesuai A-5b (tambah varian `info` di `IconTile`, ekspor helper `iconTileInk`). Perhatian: `ListRow` mengubah `padding` → layar yang memakainya sedikit bergeser; itu diharapkan. cek: typecheck.
23. `LoadErrorCard.tsx` + `SyncErrorNotice.tsx` sesuai A-14 (tanpa border). cek: `npx jest --ci src/screens/__tests__/PayrollScreen.test.tsx` hijau (teks tidak berubah).

> Commit grup D (satu commit per 2–3 komponen; boleh dipecah).

### Grup E — TierStepper hanya untuk "ke pusat"

24. `TierStepper.tsx`: ganti dengan kode lengkap A-15 (impor `TierStep` dari `../../services/tierSteps`). cek: typecheck.
25. `src/services/tierSteps.ts`: ubah **hanya teks** `title`/`desc` 4 tahap (ID dan EN; EN boleh sama dengan ID bila tidak ada terjemahan). Hapus awalan "Tier N:". Teks baru:
    1. `R&D Software Engineering Leader` — desc `Tinjau kebutuhan teknis`
    2. `General Manager` — desc `Verifikasi anggaran`
    3. `CEO` — desc `Otorisasi akhir`
    4. `Kantor Pusat Taiwan` — desc `Persetujuan dan pembayaran`
    Logika (`getTaiwanTierSteps`, `nextTierStep`, pemetaan status) **tidak diubah**. Lalu jalankan `npx jest --ci src/screens/__tests__/ApprovalDetailScreen.test.tsx`: tes "shows the tier stepper..." akan gagal karena teks lama (`'Tier 2: Management / HRD'`, `'... diteruskan ke Tier 3: CEO (Direksi).'`). Perbarui ekspektasinya sesuai output nyata (label aksesibilitas A-15 `Tahap 2 dari 4, General Manager. ...`, dan teks `Setelah disetujui, diteruskan ke CEO.` yang dibuat dari `nextStep.title`). Judul `'Alur Pengajuan Taiwan 4-Tier'` diubah F6, **bukan di sini** (biarkan assert itu). cek: tes itu hijau.
26. Hapus pemakaian `TierStepper` untuk reimburse lokal di `src/screens/ReimburseScreen.tsx` (sekitar baris 395–402): bungkus blok stepper dengan `selectedItem.type === 'central_request' &&` (jika belum), dan ganti judul `'Alur Otorisasi Taiwan 4-Tier'` menjadi `'Alur pengajuan ke pusat'`. Untuk `reimburse` lokal tampilkan **satu baris** teks `Menunggu keputusan GM/Management` (+`StatusPill tone="warn"`) sebagai pengganti stepper. cek: `grep -rn "TierStepper" src --include=*.tsx` → hanya `TierStepper.tsx`, `ApprovalDetailScreen.tsx`, `ReimburseScreen.tsx`, dan setiap pemakaian berada di dalam kondisi `central_request`.
27. Di `ApprovalDetailScreen.tsx` pemakaian sudah di dalam `isCentral` (baris 119–121, 291–307) → **tidak diubah** di F2 (F6 yang merapikan layarnya).

> Commit grup E.

### Penutup

28. Jalankan gate penuh (00 §5). Perbaiki semua kegagalan baru. cek: semuanya hijau kecuali kegagalan bawaan yang dicatat di Prasyarat.
29. Buat halaman uji visual sementara **tanpa commit**: di Expo web, buka layar yang memakai komponen (Beranda untuk HeroCard/tab bar). Ambil screenshot terang + gelap dan bandingkan dengan `mobile-karyawan.html` M-05 (bagian 8 cek). Simpan screenshot di luar repo.
30. Tulis laporan format 00 §9.

## 6. Spesifikasi per layar

F2 **tidak mengubah layar** selain pemanggilan `HeroCard` di Beranda. Tidak ada kode layar yang diselesaikan di fase ini. Tabel di bawah memetakan komponen → layar pemakai berikutnya (untuk F3–F6 dan untuk pengecekan visual).

| Komponen (02) | File | Dipakai di fase | Mockup pembanding |
|---|---|---|---|
| A-0 `BrandSurface` | `components/ui/BrandSurface.tsx` | F3 (M-02, M-05, M-09, M-10, M-11), F4 (M-20, M-38, M-40), F5 (P-01), F6 (A-01) | M-05 `.heroP` |
| A-1 Tab bar | `navigation/CustomTabBar.tsx` | semua layar tab | M-05 `.nav4` |
| A-2 `HeroCard`, A-2c `HeroCompactBar`, `deriveHero` | `components/home/*` | F3 (M-05/06/07) | M-05, M-06, M-07 |
| A-3 `WeekStrip`, A-4 `BentoTiles`, A-5a `AnnounceCard` | `components/home/*` | F3 (M-05) | M-05 |
| A-6 `StatusPill` | `components/ui/StatusPill.tsx` | semua | semua layar mockup |
| A-7 `AppButton` | `components/ui/AppButton.tsx` | semua | `.dm-btn` |
| A-8 `TextField`/`FieldError` | `components/ui/*` | F3 (M-02), F4 (form), F5 (P-03, P-06, P-10) | M-02 `.mfld` |
| A-9 `Segmented`/`Chip` | `components/ui/*` | F4 (M-20), F6 (A-02) | M-20 `.mseg` |
| A-10 `BottomSheet` | `components/ui/BottomSheet.tsx` | F4 (batalkan), F5 (P-11), F6 (A-07) | A-07 `.dm-sh` |
| A-11 `Toast` | `components/ui/Toast.tsx` | F4, F6 (A-08) | A-08 `.snack` |
| A-12 `ScreenHeader` | `components/ui/ScreenHeader.tsx` | semua layar stack | M-23 `.dm-top` |
| A-13 `EmptyState` | `components/ui/EmptyState.tsx` | F4, F6 | M-20 State |
| A-14 `LoadErrorCard` | `components/ui/*` | semua | M-38 offline |
| A-15 `TierStepper` | `components/ui/TierStepper.tsx` | F4 (M-34/35), F6 (A-05 central) | M-34 |
| A-18 `LoginHero` | `components/ui/LoginHero.tsx` | F3 (M-02), F5 (P-10) | M-02 |

Satu-satunya layar yang berubah di F2 — **Beranda `beranda` (M-05)**, hanya `HeroCard`:
- File: `src/screens/HomeScreen.tsx` (ada). Route: tab `beranda`. Endpoint: `GET /dashboard` lewat `useData()` (tidak diubah).
- Layout hero (atas→bawah): foto cutout/monogram → kartu `BrandSurface` → tanggal → jam besar + "WIB" → baris shift → chip → kotak Masuk/Pulang **atau** progres → tombol (A-2).
- State: tabel 8 kondisi di A-2. **Teks Indonesia persis** (dari mockup M-05/06): `Absen Masuk Sekarang`, `Absen pulang mulai 17.00`, `Absen hari ini selesai`, `Tidak ada jadwal absen`, `Absen Masuk (di luar area)`, `Sedang bekerja`, `Menjelang pulang`, `Selesai hari ini`, `Akhir pekan`, `sudah bekerja hari ini`, `Masuk --.--`/`Pulang --.--` (gunakan `--.--` dengan titik, bukan `--:--`).
- Dark: tidak berubah (hero sama); hanya bayangan hilang (A-0).
- Perilaku: ketuk tombol → `onPressAbsen` (hook lama `useAbsenAction`, tidak diubah). Tidak ada langkah konfirmasi, tidak ada geser/tahan.
- `cutoutUrl` null → monogram (M-07) dengan `marginTop` kartu yang sama (tata letak tidak bergeser).
- Item USULAN: tidak ada di F2.

## 7. Potongan kode

**Kode 1 — `src/components/home/deriveHero.ts`** (VERIFIKASI: nama field `summary.checkIn?.recorded_at` mengikuti `attendanceSummary()` di `src/services/attendanceSummary.ts`; jalankan `grep -n "checkIn" src/services/attendanceSummary.ts` dan sesuaikan bila beda).

```ts
import type { HeroCardProps, HeroState } from './HeroCard';
import type { TodayAttendanceFlags } from '../../services/homeDashboard';

type Tx = (id: string, en: string) => string;
type Summary = { checkIn?: { recorded_at: string } | null; checkOut?: { recorded_at: string } | null };
type Schedule = { startLabel: string; endLabel: string };

export interface DeriveHeroInput {
  now: Date; locale: string; tx: Tx;
  flags: TodayAttendanceFlags; summary: Summary; workSchedule: Schedule;
  hasShiftToday: boolean;
  allowEarlyCheckOut: boolean;               // true = kode lama mengizinkan pulang lebih awal (dengan peringatan di layar scan)
  distanceMeters: number | null; radiusMeters: number | null;   // null = lokasi tidak diketahui (Beranda tidak membaca GPS)
  employeeName: string; onPressAbsen: () => void;
}
const HHMM: Intl.DateTimeFormatOptions = { hour: '2-digit', minute: '2-digit', hour12: false };
const minutes = (label: string) => { const [h, m] = label.replace('.', ':').split(':').map(Number); return h * 60 + (m || 0); };

export function deriveHero(i: DeriveHeroInput): Omit<HeroCardProps, 'cutoutUrl' | 'onPhotoError' | 'monogram'> {
  const { now, locale, tx, flags, summary, workSchedule } = i;
  const dateLabel = now.toLocaleDateString(locale, { weekday: 'long', day: 'numeric', month: 'short', year: 'numeric' });
  const clock = now.toLocaleTimeString(locale, HHMM);
  const inLabel = summary.checkIn ? new Date(summary.checkIn.recorded_at).toLocaleTimeString(locale, HHMM) : '--.--';
  const outLabel = summary.checkOut ? new Date(summary.checkOut.recorded_at).toLocaleTimeString(locale, HHMM) : '--.--';
  const sub = `${tx('Shift Reguler', 'Regular shift')} · ${workSchedule.startLabel}–${workSchedule.endLabel}`;
  const outside = i.distanceMeters != null && i.radiusMeters != null && i.distanceMeters > i.radiusMeters;

  let state: HeroState = 'idle';
  if (!i.hasShiftToday) state = 'off';
  else if (flags.isCompletedToday) state = 'done';
  else if (flags.isCheckedIn) state = 'working';
  else if (outside) state = 'outside';

  const base = { state, dateLabel, clockLabel: clock, clockSuffix: 'WIB', subLabel: sub,
    boxes: [{ label: tx('Masuk', 'In'), value: inLabel }, { label: tx('Pulang', 'Out'), value: outLabel }] as [{ label: string; value: string }, { label: string; value: string }] };
  const chipText = (fallback: string) => i.distanceMeters != null ? `${outside ? tx('Di luar area', 'Outside area') : tx('Di area kantor', 'In office area')} · ${Math.round(i.distanceMeters)} m` : fallback;

  switch (state) {
    case 'off': return { ...base, subLabel: tx('Tidak ada shift hari ini', 'No shift today'), chip: { text: tx('Akhir pekan', 'Weekend'), tone: 'off' },
      button: { label: tx('Tidak ada jadwal absen', 'No attendance schedule'), icon: 'coffee', mode: 'disabled', onPress: i.onPressAbsen } };
    case 'done': return { ...base, chip: { text: tx('Selesai hari ini', 'Done today'), tone: 'ok' },
      button: { label: tx('Absen hari ini selesai', 'Attendance complete today'), icon: 'check', mode: 'disabled', onPress: i.onPressAbsen } };
    case 'working': {
      const start = new Date(summary.checkIn!.recorded_at);
      const elapsed = Math.max(0, Math.floor((now.getTime() - start.getTime()) / 60000));
      const total = Math.max(1, minutes(workSchedule.endLabel) - (start.getHours() * 60 + start.getMinutes()));
      const ratio = Math.min(1, elapsed / total);
      const nearEnd = ratio >= 0.95;
      const nowMin = now.getHours() * 60 + now.getMinutes();
      const afterEnd = nowMin >= minutes(workSchedule.endLabel) || nearEnd;
      const canOut = afterEnd || i.allowEarlyCheckOut;
      return { ...base, boxes: undefined, dateLabel: `${tx('Masuk', 'In')} ${inLabel}`, clockLabel: `${Math.floor(elapsed / 60)}j ${String(elapsed % 60).padStart(2, '0')}m`, clockSuffix: undefined,
        subLabel: tx('sudah bekerja hari ini', 'worked today'),
        chip: { text: nearEnd ? tx('Menjelang pulang', 'Almost time to leave') : tx('Sedang bekerja', 'Working'), tone: nearEnd ? 'warn' : 'ok', live: !nearEnd },
        progress: { ratio, startLabel: inLabel, endLabel: `${tx('Pulang', 'Out')} ${workSchedule.endLabel}`, full: ratio >= 1 },
        button: canOut ? { label: afterEnd ? tx('Absen Pulang Sekarang', 'Check Out Now') : tx('Absen Pulang', 'Check Out'), icon: 'logout', mode: 'enabled', onPress: i.onPressAbsen }
                       : { label: `${tx('Absen pulang mulai', 'Check-out opens')} ${workSchedule.endLabel}`, icon: 'logout', mode: 'disabled', onPress: i.onPressAbsen } };
    }
    case 'outside': return { ...base, chip: { text: chipText(tx('Di luar area', 'Outside area')), tone: 'warn' },
      button: { label: tx('Absen Masuk (di luar area)', 'Check in (outside area)'), icon: 'alert', mode: 'warning', onPress: i.onPressAbsen } };
    default: return { ...base, chip: { text: chipText(tx('Belum absen hari ini', 'Not checked in today')), tone: 'ok', live: i.distanceMeters != null },
      button: { label: tx('Absen Masuk Sekarang', 'Check In Now'), icon: 'scan', mode: 'enabled', onPress: i.onPressAbsen } };
  }
}
```
Catatan: `src/services/earlyClockOut.ts` + `AttendanceScanScreen.tsx` (sekitar baris 179) **mengizinkan** absen pulang lebih awal dengan peringatan ("Absen pulang lebih awal tetap tercatat ..."). Mockup M-05 menonaktifkan tombol sampai 17.00. Karena logika bisnis tidak boleh diubah di fase UI, HomeScreen mengirim `allowEarlyCheckOut: true` (tombol aktif, label `Absen Pulang`). Ini **selisih disengaja**; lapor ke pemilik (keputusan K-baru: "nonaktifkan pulang lebih awal?"). Dialog peringatan pulang lebih awal di layar scan **dipertahankan** (itu aturan bisnis, bukan langkah konfirmasi absen).

**Kode 2 — pemakaian `useToast` di tes layar** (dipakai F4/F6): layar yang memanggil `useToast()` akan melempar error di tes bila `ToastProvider` tidak dipasang. Di tes jest, mock saja:
```ts
jest.mock('../../components/ui/Toast', () => ({ useToast: () => ({ show: jest.fn(), hide: jest.fn() }), ToastProvider: ({ children }: any) => children }));
```

## 8. Cek lulus

Gate (dari `mobile\`):
- [ ] `npm run typecheck` · [ ] `npm run lint` · [ ] `npx vitest run` · [ ] `npx jest --ci` (hanya kegagalan bawaan yang dicatat di Prasyarat).

Grep:
- [ ] `grep -rn "slide\|geser untuk\|tahan untuk" src --include=*.tsx -i` → tidak ada hasil baru (di luar komentar/kode lama yang tidak terkait).
- [ ] `grep -rln "TierStepper" src` → hanya `components/ui/TierStepper.tsx`, `screens/ApprovalDetailScreen.tsx`, `screens/ReimburseScreen.tsx` (dan tiap pemakaian dibatasi `central_request`).
- [ ] `grep -rn "#[0-9A-Fa-f]\{6\}" src/components/ui src/components/home src/navigation` → hanya di baris yang dikecualikan (01 §0 butir 3: `rgba(...)`; bayangan RN `shadowColor:'#000'`). Tidak ada hex merah lama (`8B0D1A`, `E0182D`).
- [ ] `grep -n "navInactive\|accentPink" src/navigation/CustomTabBar.tsx` → kosong.
- [ ] `grep -n "ToastProvider" App.tsx` → satu hasil (di dalam `OfflineProvider`).

Visual (terang **dan** gelap; lebar 360 px; simpan screenshot di luar repo):
- [ ] Beranda vs **M-05** (HP 1 belum absen): urutan elemen sama, hero merah bertekstur, tombol absen putih pil, tab bar putih melayang dengan tombol scan merah di tengah.
- [ ] Beranda state `working` vs **M-05** HP ke-3 (progres + tombol nonaktif/aktif).
- [ ] Beranda tanpa foto vs **M-07** (monogram; tata letak kartu tidak bergeser).
- [ ] Tab bar vs M-05 `.nav4`: 5 slot (Beranda, Riwayat, scan, Ajukan, Gaji); item aktif berwarna `navOn`.
- [ ] `StatusPill` di satu layar lama: selalu ada ikon + teks.
- [ ] Tidak ada teks meluber di 360 px.

## 9. Commit

Di `mobile\` pada `redesign/ui-v2`. **Tanpa** `Co-Authored-By`. Jangan `git push`.
1. `feat(ui): add BrandSurface, BottomSheet, Toast, EmptyState and home building blocks` (grup A)
2. `feat(home): derive hero state and rebuild HeroCard with brand surface` (grup B)
3. `feat(ui): floating tab bar with center scan button` (grup C)
4. `refactor(ui): restyle StatusPill, AppButton, fields, segmented, header, cards` (grup D; boleh dipecah per komponen)
5. `refactor(approvals): limit TierStepper to central requests` (grup E)
6. `test(ui): update expectations for new copy` (bila ada perubahan tes terpisah)

## 10. Pitfalls

- **Tes lama menyatakan teks lama.** `HomeScreen.test.tsx` mengetuk `'Absen Masuk Sekarang'` (dipertahankan) dan memeriksa `'Belum absen hari ini'` (dipertahankan sebagai fallback chip). `ApprovalDetailScreen.test.tsx` menyatakan `'Alur Pengajuan Taiwan 4-Tier'`, `^Tier 2: Management / HRD.` dan `'... Tier 3: CEO (Direksi).'` → ubah ekspektasi (langkah 25). **Jangan menghapus tes.**
- `StatusPill` lama dipanggil dengan `status="wait"` dll. dan `showDot={false}`; versi baru tetap menerimanya. Jangan memutus kompatibilitas ini di F2.
- Beranda **tidak tahu jarak ke kantor** (tidak ada GPS di Beranda; jarak dihitung di `AttendanceScanScreen`). Karena itu chip "Di area kantor · 42 m" dan state `outside` pada Beranda **belum bisa tampil**: `distanceMeters: null` → chip memakai teks lama (`'Belum absen hari ini'` dst.). Jangan menambah pembacaan GPS di Beranda di F2 (lapor sebagai selisih disengaja; keputusan pemilik).
- `hasShiftToday` selalu `true` di F2 karena jadwal hari libur belum dihitung di Beranda. State `off` hanya dijangkau dari tes `deriveHero`. F3 menyambungkannya ke jadwal (`resolveWorkSchedule`/`work_days`).
- Foto cutout `cutoutUrl === null` → **monogram** (jangan pernah memakai foto orang lain, jangan memakai foto dari `mobile/mockup/assets/photos`). Bila `SvgImage` tidak menampilkan URI jarak jauh (A-2 VERIFIKASI), pakai fallback `Image` RN dan lapor.
- Tombol "Absen" di `HeroCompactBar` harus **sama persis** dengan tombol hero; bila tombol hero `disabled`, bar tidak ditampilkan (A-2c).
- Kode lama menulis nama produk **"Sapa"** (`LoginScreen.tsx`, `SecurityCard.tsx`, `LockScreenPreview.tsx`). Itu bukan tugas F2 (F3/F5), tetapi `LoginHero` **wajib** memakai `ProductMark` (satu sumber nama produk), bukan teks tertulis.
- `fontSetup.ts` hanya menambal `StyleSheet.create`. Gaya inline yang memakai `fontWeight` butuh `font.bold` dst. dari `theme.ts` (01 §1.1); gunakan `tp.*` agar aman.
- `lint` memakai `--max-warnings 0`: variabel/impor tak terpakai (mis. `fixed`, `Scan` lama di `HeroCard`) membuat gate gagal. Hapus yang tak terpakai.
- Jangan memeriksa `dark` boolean di komponen mana pun kecuali `BrandSurface` (01 §0 butir 8).
- Deep link: tidak ada `scheme` di `app.json`/`app.config.js` dan tidak ada `ptihrms` di repo; navigasi push memakai payload `screen` (`services/pushRoute.ts`). **Jangan menambah skema deep link** (K3).
