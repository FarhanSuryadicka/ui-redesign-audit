# 02 · Spesifikasi komponen (mobile + web)

Untuk agen eksekutor. Prasyarat: baca `00-aturan-dan-cara-kerja.md` dan `01-token-desain.md`. **Semua warna/ukuran di dokumen ini merujuk token di `01`.** Dilarang hex mentah di layar (aturan emas 01 §0).

Cara membaca setiap komponen:
- **Mockup**: file + kode bagian + kelas CSS. Buka file itu di browser (Terang dan Gelap) dan bandingkan hasil kerjamu.
- **Anatomi**: urutan elemen dari atas ke bawah.
- **Ukuran**: angka pasti (dp untuk mobile, px untuk web).
- **State**: default / pressed / disabled / loading / error / empty / dark.
- **Props**: TypeScript (mobile) atau atribut Blade (web).
- **File**: path yang diubah (MODIFY) atau dibuat (BARU).
- **Skeleton**: kerangka kode. Nama impor/helper yang tidak ada di dokumen ini sudah ada di repo (sudah dicek).

Konvensi kode mobile (berlaku untuk semua skeleton):
```tsx
import { useTheme } from '../../context/ThemeContext';      // dari src/components/ui/*
import { useLanguage } from '../../context/LanguageContext'; // tx('Indonesia','English')
import { colors as _c, radius, space, tp, num, overlay, fixed, shadows, gradients } from '../../theme';
const { colors } = useTheme();                                // WARNA SELALU dari sini, bukan dari `_c`
```
Ikon: `lucide-react-native` (sudah terpasang), `strokeWidth={2}`, ukuran 14/18/22/28 (01 §4.4).
Setiap tombol/area ketuk minimal 44×44 dp (pakai `hitSlop` bila visualnya lebih kecil).
Teks yang bisa membesar: tambahkan `maxFontSizeMultiplier={1.6}` pada label pendek (pill, chip, tab).

---

# BAGIAN A · MOBILE

Urutan kerja yang disarankan: A-0 (BrandSurface) → A-1 (tab bar) → A-6…A-9 (atom) → A-2…A-5 (Beranda) → A-10…A-19.

## A-0 · BrandSurface (gradasi + tekstur + cincin) — BARU

- **Mockup**: `mobile-karyawan.html M-05 .heroP`, `.dm-mini`, `.dm-lg`, `.dm-fin`; `mobile-approver.html A-03 .dm-stat`; resep di `mobile-d.css` `.vD .heroP`.
- **Fungsi**: kotak dengan gradasi radial merek, tekstur garis diagonal, dan (opsional) dua cincin dekoratif. Dipakai oleh HeroCard, HeroCompactBar, LoginHero, kartu ringkasan approver, layar verifikasi/sukses/gagal.
- **File**: BARU `C:\PROJECT\External\System HR\mobile\src\components\ui\BrandSurface.tsx`.
- **Ukuran**: radius default `radius.cardLarge` (28). Gradasi `variant` dari `gradients` (01 §3.1). Tekstur: garis 2dp tiap 18dp, miring 25°, `overlay.w045`. Cincin (`rings="hero"`): lingkaran 260×260, `right:-70, top:-40`, border 1 `overlay.w16`; lingkaran 180×180, `right:-30, top:0`, isi radial putih 12% → transparan di 70%.
- **State**: tidak interaktif. Terang/gelap **sama** (hanya bayangan: `lifted` memakai `shadows.hero` di terang; di gelap tanpa bayangan; komponen cek `useTheme().dark`). Ini **satu-satunya** tempat yang boleh memeriksa `dark` untuk bayangan.
- **Props**:
```ts
export interface BrandSurfaceProps {
  variant?: GradientName;                       // default 'hero'
  radius?: number;                              // default radius.cardLarge
  texture?: boolean;                            // default true
  rings?: 'hero' | 'login' | 'none';            // default 'none'
  lifted?: boolean;                             // bayangan hero (terang saja)
  style?: StyleProp<ViewStyle>;                 // wadah luar (margin, ukuran)
  contentStyle?: StyleProp<ViewStyle>;          // wadah dalam yang di-clip (padding, border radius per sudut)
  children?: React.ReactNode;
}
```
- **Skeleton (lengkap)**:
```tsx
import React, { useId } from 'react';
import { StyleSheet, View, StyleProp, ViewStyle } from 'react-native';
import Svg, { Defs, Pattern, RadialGradient, Rect, Stop } from 'react-native-svg';
import { useTheme } from '../../context/ThemeContext';
import { fixed, gradients, GradientName, overlay, radius as R, shadows } from '../../theme';

export function BrandSurface({ variant = 'hero', radius = R.cardLarge, texture = true, rings = 'none', lifted = false, style, contentStyle, children }: BrandSurfaceProps) {
  const { dark } = useTheme();
  const uid = useId().replace(/[^a-zA-Z0-9]/g, '');
  const g = gradients[variant];
  return (
    <View style={[lifted && !dark ? shadows.hero : null, { borderRadius: radius }, style]}>
      <View style={[{ borderRadius: radius, overflow: 'hidden' }, contentStyle]}>
        <Svg style={StyleSheet.absoluteFill} width="100%" height="100%" pointerEvents="none">
          <Defs>
            <RadialGradient id={`g${uid}`} cx={g.cx} cy={g.cy} rx={g.rx} ry={g.ry} fx={g.cx} fy={g.cy} gradientUnits="objectBoundingBox">
              {g.stops.map((o, i) => <Stop key={i} offset={o} stopColor={g.colors[i]} />)}
            </RadialGradient>
            <Pattern id={`p${uid}`} patternUnits="userSpaceOnUse" width={18} height={18} patternTransform="rotate(25)">
              <Rect x={0} y={0} width={2} height={18} fill={overlay.w045} />
            </Pattern>
          </Defs>
          <Rect x="0" y="0" width="100%" height="100%" fill={`url(#g${uid})`} />
          {texture ? <Rect x="0" y="0" width="100%" height="100%" fill={`url(#p${uid})`} /> : null}
        </Svg>
        {rings !== 'none' ? <Rings kind={rings} uid={uid} /> : null}
        {children}
      </View>
    </View>
  );
}

function Rings({ kind, uid }: { kind: 'hero' | 'login'; uid: string }) {
  // hero: cincin 260 di kanan atas + cahaya 180. login: hanya satu cincin 260 (right:-80, top:-60).
  const ring = kind === 'hero'
    ? { right: -70, top: -40 } : { right: -80, top: -60 };
  return (
    <View style={StyleSheet.absoluteFill} pointerEvents="none">
      <View style={{ position: 'absolute', width: 260, height: 260, borderRadius: 130, borderWidth: 1, borderColor: overlay.w16, ...ring }} />
      {kind === 'hero' ? (
        <Svg width={180} height={180} style={{ position: 'absolute', right: -30, top: 0 }}>
          <Defs>
            <RadialGradient id={`c${uid}`} cx="0.5" cy="0.5" r="0.5">
              <Stop offset="0" stopColor={fixed.onPrimary} stopOpacity={0.12} />
              <Stop offset="0.7" stopColor={fixed.onPrimary} stopOpacity={0} />
            </RadialGradient>
          </Defs>
          <Rect width="180" height="180" fill={`url(#c${uid})`} />
        </Svg>
      ) : null}
    </View>
  );
}
```
- VERIFIKASI: bila `rx/ry` objectBoundingBox tidak tampil sama di salah satu platform, lihat 01 §3.2 (ganti ke `userSpaceOnUse` dan hitung px dari `onLayout`). Jika `shadows.hero` terpotong di iOS, pindahkan `lifted` ke wadah luar yang tidak `overflow:'hidden'` (sudah demikian di skeleton: bayangan di wadah luar).

---

## A-1 · Tab bar melayang + tombol scan tengah + badge

- **Mockup**: `mobile-karyawan.html M-05` (semua HP) kelas `.nav4`, `.nav4 .scan`, `.nav4 .bdg`; CSS `assets/mobile-d.css` baris `.nav4` … `.vD .nav4 .scan`. (`hr.js` `.tabF` adalah versi lama yang ditinggalkan; jangan ditiru.)
- **File**: MODIFY `C:\PROJECT\External\System HR\mobile\src\navigation\CustomTabBar.tsx` (logika `openAbsenScan`, `useAttendanceOnlineCheck`, alert wajah **tidak diubah**; hanya konstanta, `tabs`, JSX bar, `styles`). `AppNavigator.tsx` tidak diubah.
- **Anatomi** (kiri→kanan): Beranda · Riwayat · [tombol scan] · Ajukan (+badge) · Gaji.
  Label baru: `tx('Beranda','Home')`, `tx('Riwayat','History')` (rute `kehadiran`), `tx('Ajukan','Requests')` (rute `pengajuan-cuti`), `tx('Gaji','Payroll')` (rute `penggajian`). Ikon: `Home, Calendar, ScanFace, FileText, Wallet`.
- **Ukuran**:
  - Wadah: `position:absolute; left:14; right:14; bottom: Math.max(14, insets.bottom + 8)`.
  - Bar: tinggi **64**, radius **24**, bg `colors.navBg`, `...shadows.nav`, `flexDirection:'row'`, `justifyContent:'space-around'`, `alignItems:'center'`, `overflow:'visible'`.
  - Item: `flex:1`, kolom, ikon **22**, gap 3, label `tp.micro` (10.5/700). Aktif: ikon+label `colors.navOn`, `strokeWidth 2.2`. Tidak aktif: `colors.navOff`, `strokeWidth 2`. Tidak ada titik indikator.
  - Tombol scan: **54×54**, radius **19**, bg `colors.pr`, ikon `ScanFace` 28 `colors.onAccent`, `marginTop:-30`, cincin `borderWidth:5; borderColor: colors.bg`, `...shadows.fab`.
  - Badge (di item Ajukan): `position:absolute; top:-3; right:10`, bg `colors.badge`, teks `colors.onAccent` `tp.badge`, `paddingHorizontal:5`, `minWidth:16`, tinggi 16, radius 999, tengah. Sembunyi bila angka 0. Maks tampil "9+".
  - `NAV_HEIGHT = 64`; `useTabBarClearance()` = `tabBarBottom(insets.bottom) + 64 + 24`.
- **State**: pressed item `opacity .7`; pressed scan `transform:[{scale:.95}]`; scan nonaktif (belum selesai memuat) `opacity .45` tetapi **tetap** menjalankan alert penjelasan bila disentuh (logika lama). Gelap: semua lewat token (`navBg #1C1C20`, `navOn #F87171`, `navOff #A1A1AA`). Aksesibilitas: `accessibilityRole="tab"`, `accessibilityState={{selected}}`, badge: `accessibilityLabel` "Ajukan, 2 menunggu".
- **Props badge**: tab bar mengambil angka dari satu sumber: `pendingOwnRequests: number`. VERIFIKASI: cari di `DataContext`/`useHomeFeed` jumlah pengajuan milik sendiri yang masih menunggu (cuti+lembur+reimburse). Jika belum ada field-nya, **sembunyikan badge**; jangan mengarang endpoint.
- **Skeleton (bagian yang diganti)**:
```tsx
const NAV_HEIGHT = 64;
function tabBarBottom(insetBottom: number): number { return Math.max(14, insetBottom + 8); }
// ...
const tabs = [
  { routeName: 'beranda', label: tx('Beranda', 'Home'), Icon: Home },
  { routeName: 'kehadiran', label: tx('Riwayat', 'History'), Icon: Calendar },
  { isFab: true },
  { routeName: 'pengajuan-cuti', label: tx('Ajukan', 'Requests'), Icon: FileText, badge: pendingOwnRequests },
  { routeName: 'penggajian', label: tx('Gaji', 'Payroll'), Icon: Wallet },
];
// JSX bar
<View style={[styles.nav, { backgroundColor: colors.navBg }]}>
  {tabs.map((tab) => tab.isFab ? (
    <Pressable key="fab" onPress={openAbsenScan} accessibilityRole="button" accessibilityLabel={tx('Absen Sekarang', 'Check In Now')}
      style={({ pressed }) => [styles.fab, { backgroundColor: colors.pr, borderColor: colors.bg }, shadows.fab, pressed && { transform: [{ scale: 0.95 }] }]}>
      <ScanFace size={28} color={colors.onAccent} strokeWidth={2} />
    </Pressable>
  ) : ( /* item biasa: ikon 22 + label; warna isFocused ? colors.navOn : colors.navOff */ ))}
</View>
const styles = StyleSheet.create({
  navContainer: { position: 'absolute', left: 14, right: 14, alignItems: 'center', zIndex: 10 },
  nav: { width: '100%', height: NAV_HEIGHT, borderRadius: 24, flexDirection: 'row', alignItems: 'center', justifyContent: 'space-around', paddingHorizontal: 8, overflow: 'visible', ...shadows.nav },
  tabItem: { flex: 1, height: '100%', alignItems: 'center', justifyContent: 'center', gap: 3 },
  fab: { width: 54, height: 54, borderRadius: 19, borderWidth: 5, alignItems: 'center', justifyContent: 'center', marginTop: -30 },
  badge: { position: 'absolute', top: -3, right: 10, minWidth: 16, height: 16, paddingHorizontal: 5, borderRadius: 999, alignItems: 'center', justifyContent: 'center' },
});
```
Hapus `activeDot` dan import `fixed.navInactive`/`fixed.accentPink` dari file ini.

---

## A-2 · HeroCard (Beranda) — semua varian

- **Mockup**: `mobile-karyawan.html M-05` (belum absen, sudah masuk dengan progres), `M-06` (selesai, libur, di luar area), `M-07` (tanpa foto → monogram). Kelas `.heroP`, `.rings`, `.photo`, `.monoP`, `.addph`, `.txt .dt .clk .sh .lc`, `.tm`, `.go2`, `.D-prog` (`mobile-d.css` + `hr.css`).
- **File**: MODIFY `C:\PROJECT\External\System HR\mobile\src\components\home\HeroCard.tsx` (tulis ulang isi komponen; nama ekspor `HeroCard` tetap). Pemakai: `HomeScreen.tsx`.
- **Anatomi** (atas→bawah, di dalam wadah `marginTop:44` agar foto bisa keluar):
  1. Foto cutout (di luar clip, menembus tepi atas kartu) **atau** monogram bulat.
  2. Kartu `BrandSurface variant="hero" rings="hero" lifted`, padding `18 18 14` (atas 18, samping 18, bawah 14), radius 28:
     a. Kolom teks `maxWidth:160`: tanggal/keterangan (`heroSoft`, 12.5/600) → jam besar (`tp.clock` + `num`, `heroText`; sufiks "WIB" 13/700 `heroFaint`, `marginLeft:3`) → baris shift (11.5, `heroSoft`, satu baris) → chip lokasi.
     b. Chip lokasi: tinggi ±26, `paddingHorizontal:10`, `paddingVertical:5`, radius 999, bg `overlay.w14`, `marginTop:10`, teks 11.5/700 `heroText`, titik 7×7 + halo 13×13 (halo = warna titik, `opacity .25`). Titik: ok = `fixed.liveGreen`, warn = `colors.warnAccent`, off/libur = `colors.heroNegative`. Titik "ok" memakai `Pulse` (Motion.tsx) saat live.
     c. Dua kotak Masuk/Pulang (kecuali state `working`): grid 2 kolom, gap 8, `marginTop:16`, tiap kotak bg `overlay.k20`, radius 16, padding `10 12`, label 11/600 `heroMuted`, nilai 17/700 `num` `heroText`.
     d. **Atau** (state `working`) bilah progres: `marginTop:14`; track tinggi 8, radius 9, bg `overlay.k25`; isi lebar `ratio×100%` gradasi horizontal `fixed.amberSoft` → `fixed.onPrimary` (selesai/penuh: `fixed.mintSoft` → `fixed.onPrimary`); di bawahnya baris label dua sisi (jam masuk kiri, "Pulang 17.00" kanan) 11/700 `heroSoft`, `marginTop:6`.
     e. Tombol absen (`go2`): `marginTop:10`, tinggi 52, radius 999 (pil), bg `fixed.onPrimary`, teks+ikon `colors.brand700`, `tp.button`, ikon 18, gap 8.
- **Foto cutout**: kotak 138×208, `position:absolute; right:-6; top:-56; zIndex:3; pointerEvents:'none'`; foto `resizeMode cover` rata atas; bagian bawah memudar (72% → 100% transparan). Bayangan foto tidak wajib.
- **Monogram** (tidak ada foto): lingkaran 104×104, `right:12; top:-24`, bg gradasi 160° `fixed.onPrimary` → `colors.brand100`, teks inisial `colors.brand700` 38/800 `letterSpacing:-1.14`, cincin luar 6dp `overlay.w14` (lingkaran 116). Opsional pil "Tambah foto" (`right:16; top:90`, 11/700, bg `overlay.w16`, border putus-putus 1 `overlay.w50`, padding `4 9`, radius 999) hanya bila `onAddPhoto` ada.
- **State (8 kondisi)**:

| `state` | `dateLabel` | `clockLabel` | `subLabel` | chip | boxes / progres | tombol |
|---|---|---|---|---|---|---|
| `idle` | "Selasa, 17 Nov 2026" | "07.52" + "WIB" | "Shift Reguler · 08.00–17.00" | ok "Di area kantor · 42 m" | Masuk `--.--` / Pulang `--.--` | enabled, ikon `ScanFace`, "Absen Masuk Sekarang" |
| `working` | "Masuk 07.53 · tepat waktu" | "1j 48m" (tanpa WIB) | "sudah bekerja hari ini" | ok "Sedang bekerja" (warn "Menjelang pulang" bila ≥95%) | progres 07.53 ↔ "Pulang 17.00" | disabled, ikon `LogOut`, "Absen pulang mulai 17.00" |
| `done` | "Selasa, 17 Nov 2026" | "18.35" + "WIB" | "Shift Reguler · 08.00–17.00" | ok "Selesai hari ini" | Masuk 07.53 / Pulang 18.32 | disabled, ikon `Check`, "Absen hari ini selesai" |
| `off` | "Sabtu, 21 Nov 2026" | "09.12" + "WIB" | "Tidak ada shift hari ini" | off "Akhir pekan" | "Shift berikutnya Sen 08.00" / "Sisa cuti 2026 10 hari" | disabled, ikon `Coffee`, "Tidak ada jadwal absen" |
| `outside` | tanggal | jam + WIB | shift | warn "Di luar area · 180 m" | Masuk `--.--` / Pulang `--.--` | **warning**, ikon `AlertTriangle`, "Absen Masuk (di luar area)" |
| `loading` | skeleton: 4 balok `overlay.w14` menggantikan teks; tombol `ActivityIndicator` | | | | | disabled |
| `error` | jangan tampilkan hero palsu; tampilkan `LoadErrorCard` (A-14) di tempatnya | | | | | |
| `dark` | tampilan sama (hero tidak berganti); hanya `lifted` bayangan hilang | | | | | |

Tombol `disabled`: bg `overlay.w20`, teks `colors.heroSoft`, tanpa `onPress`. Tombol `warning`: bg `fixed.amberSoft`, teks/ikon `fixed.amberInk`. Tombol pressed: `opacity .85`. Dengan state `outside` tampilkan kartu catatan (A-5 varian warn) di bawah kartu hero (teks "180 m dari Kantor Pusat PTI. Radius absen 100 m. Anda tetap bisa absen, tetapi tercatat di luar kantor dan ditinjau Management.").
- **Props**:
```ts
export type HeroState = 'idle' | 'working' | 'done' | 'off' | 'outside';
export interface HeroCardProps {
  state: HeroState;
  dateLabel: string;
  clockLabel: string;
  clockSuffix?: string;                                   // 'WIB' (tidak ada di state working)
  subLabel: string;
  chip: { text: string; tone: 'ok' | 'warn' | 'off'; live?: boolean };
  boxes?: [{ label: string; value: string }, { label: string; value: string }];
  progress?: { ratio: number; startLabel: string; endLabel: string; full?: boolean };
  button: { label: string; icon: 'scan' | 'logout' | 'check' | 'coffee' | 'alert'; mode: 'enabled' | 'disabled' | 'warning'; onPress: () => void };
  cutoutUrl: string | null;
  monogram: string;                                       // 1–2 huruf kapital
  onPhotoError: () => void;
  onAddPhoto?: () => void;
  onLayout?: (e: LayoutChangeEvent) => void;              // untuk HeroCompactBar
}
```
Pemetaan dari props lama: `dateString→dateLabel`, `timeString→clockLabel`, `status{text,dot}→chip`, `checkInTime/checkOutTime→boxes`, `flags{isCompletedToday,needsOfficeVerification,isCheckedIn}` + jam shift → `state`, `button`, `progress`. Hitung `state`/`button` di `HomeScreen.tsx` (fungsi baru `deriveHeroProps(...)` di `components/home/homeStyles.ts`? **tidak**; buat file BARU `components/home/deriveHero.ts` dan tes vitest BARU `src/components/home/deriveHero.test.ts` (vitest hanya menjalankan `src/**/*.test.ts`)). Logika bisnis (kapan boleh absen pulang) **tidak diubah**; pakai flag yang ada.
- **Skeleton** (inti):
```tsx
export function HeroCard(p: HeroCardProps) {
  const { colors } = useTheme();
  const hasPhoto = Boolean(p.cutoutUrl);
  return (
    <View style={{ marginTop: 44 }} onLayout={p.onLayout}>
      {hasPhoto ? (
        <View style={{ position: 'absolute', right: -6, top: -56, zIndex: 3 }} pointerEvents="none">
          <CutoutPhoto uri={p.cutoutUrl!} onError={p.onPhotoError} />
        </View>
      ) : <Monogram text={p.monogram} onAddPhoto={p.onAddPhoto} />}
      <BrandSurface variant="hero" rings="hero" lifted contentStyle={{ paddingTop: 18, paddingHorizontal: 18, paddingBottom: 14 }}>
        <View style={{ maxWidth: 160, zIndex: 2 }}>
          <Text style={[{ color: colors.heroSoft }, tp.caption, { fontSize: 12.5 }]}>{p.dateLabel}</Text>
          <Text style={[tp.clock, num, { color: colors.heroText, marginTop: 6 }]}>
            {p.clockLabel}{p.clockSuffix ? <Text style={{ fontSize: 13, fontWeight: '700', color: colors.heroFaint, letterSpacing: 0 }}> {p.clockSuffix}</Text> : null}
          </Text>
          <Text numberOfLines={1} style={[tp.caption, { color: colors.heroSoft }]}>{p.subLabel}</Text>
          <LocationChip {...p.chip} />
        </View>
        {p.boxes ? <TimeBoxes boxes={p.boxes} /> : null}
        {p.progress ? <HeroProgress {...p.progress} /> : null}
        <HeroButton {...p.button} />
      </BrandSurface>
    </View>
  );
}
```
`CutoutPhoto` (SVG mask, tanpa dependensi baru; HeroCard menempatkannya `position:absolute; right:-6; top:-56; zIndex:3` seperti di skeleton di atas):
```tsx
import Svg, { Defs, LinearGradient, Mask, Rect, Image as SvgImage, Stop } from 'react-native-svg';
// File BARU components/home/CutoutPhoto.tsx. Penempatan absolut dilakukan oleh pemanggil (HeroCard).
export function CutoutPhoto({ uri, width = 138, height = 208, onError }: { uri: string; width?: number; height?: number; onError: () => void }) {
  const id = useId().replace(/[^a-zA-Z0-9]/g, '');
  return (
    <View style={{ width, height }} pointerEvents="none">
      <Svg width={width} height={height}>
        <Defs>
          <LinearGradient id={`f${id}`} x1="0" y1="0" x2="0" y2="1">
            <Stop offset="0" stopColor={fixed.onPrimary} stopOpacity={1} />
            <Stop offset="0.72" stopColor={fixed.onPrimary} stopOpacity={1} />
            <Stop offset="1" stopColor={fixed.onPrimary} stopOpacity={0} />
          </LinearGradient>
          <Mask id={`m${id}`}><Rect x="0" y="0" width={width} height={height} fill={`url(#f${id})`} /></Mask>
        </Defs>
        <SvgImage href={{ uri }} width={width} height={height} preserveAspectRatio="xMidYMin slice" mask={`url(#m${id})`} onError={onError} />
      </Svg>
    </View>
  );
}
```
VERIFIKASI: `Image` + `Mask` dari `react-native-svg` dengan URI jarak jauh/data-URI di iOS dan Android, dan apakah `onError` didukung `SvgImage`. **Fallback** bila gagal: pakai `Image` RN biasa (seperti kode lama) dan overlay `Svg` `LinearGradient` tinggi 60 di dasar foto dari transparan ke `colors.brand600` (ganti `colors.pr` di kode lama menjadi `colors.brand600`), serta `onError` dari `Image`.
- Aksesibilitas: foto `accessible={false}`; tombol `accessibilityRole="button"`, `accessibilityState={{disabled}}`; jam `accessibilityLabel` "Pukul 07.52 WIB".

### A-2b · HomeHeader (sapaan) — MODIFY `components/home/HomeHeader.tsx`
- **Mockup**: `.D-hd` (`mobile-d.css`).
- Anatomi: kiri (kolom): sapaan 12 `colors.mut3` ("Selamat pagi,") di atas nama `tp.greetName` `colors.ink`; kanan: tombol lonceng 38×38 lingkaran (bg `colors.sf`, border 1 `colors.ln`), ikon `Bell` 18 `colors.mut`; titik belum dibaca 8×8 `colors.pr`, border 2 `colors.sf`, `top:8; right:9`. Padding `2 18 0`. Tinggi ketuk lonceng 44 (`hitSlop 3`).
- Sapaan berdasarkan jam: <11 "Selamat pagi", <15 "Selamat siang", <18 "Selamat sore", lainnya "Selamat malam"; saat `working` pakai "Selamat bekerja" (mockup M-05 kolom 3). Fungsi sapaan sudah ada? Jika belum, buat di `deriveHero.ts`.

### A-2c · HeroCompactBar (saat hero tergulir keluar) — BARU
- **Mockup**: `mobile-karyawan.html M-05` HP ke-2, kelas `.dm-mini` (+ `.t`, `.l`, `.go`).
- **File**: BARU `C:\PROJECT\External\System HR\mobile\src\components\home\HeroCompactBar.tsx`. Dipakai di `HomeScreen.tsx`.
- **Anatomi**: `BrandSurface variant="heroMini" texture radius={26}` padding `14 14 14 18`, baris, gap 12. Kiri: jam `tp.clockSm` `num` + "WIB" 11 `heroFaint` (`marginLeft:3`); di bawah: ikon `MapPin` 12 + teks lokasi 11.5 `heroSoft` satu baris. Kanan (`marginLeft:'auto'`): tombol pil tinggi 44, `paddingHorizontal:16`, bg `fixed.onPrimary`, teks+ikon `colors.brand700` 13/800, ikon `ScanFace` 16, teks "Absen".
- **Perilaku**: tampil sebagai elemen lengket tepat di bawah `HomeHeader` ketika `scrollY > heroBottom - 24` (`heroBottom` = `layout.y + layout.height` dari `onLayout` hero). Muncul dengan fade 150 ms (`Animated.timing`, lewati bila `useReducedMotion()`); sembunyi saat kembali ke atas. `onPress` = `onPress` tombol hero (sama persis; bila tombol hero `disabled`, bar ini **tidak ditampilkan**).
- **State**: pressed `opacity .85`; dark sama. Props: `{ clock: string; locationText: string; onPress: () => void; visible: boolean }`.
- Skeleton:
```tsx
export function HeroCompactBar({ clock, locationText, onPress, visible }: Props) {
  const { colors } = useTheme();
  if (!visible) return null;
  return (
    <BrandSurface variant="heroMini" radius={26} contentStyle={styles.row} style={{ marginTop: 6 }}>
      <View style={{ flex: 1 }}>
        <Text style={[tp.clockSm, num, { color: colors.heroText }]}>{clock}<Text style={styles.wib}> WIB</Text></Text>
        <View style={styles.loc}><MapPin size={12} color={colors.heroSoft} /><Text numberOfLines={1} style={[tp.caption, { color: colors.heroSoft }]}>{locationText}</Text></View>
      </View>
      <Pressable onPress={onPress} accessibilityRole="button" style={({ pressed }) => [styles.btn, { backgroundColor: fixed.onPrimary, opacity: pressed ? 0.85 : 1 }]}>
        <ScanFace size={16} color={colors.brand700} /><Text style={[tp.button, { fontSize: 13, color: colors.brand700 }]}>Absen</Text>
      </Pressable>
    </BrandSurface>
  );
}
// styles.row: { flexDirection:'row', alignItems:'center', gap:12, paddingTop:14, paddingBottom:14, paddingRight:14, paddingLeft:18 }
// styles.btn: { height:44, paddingHorizontal:16, borderRadius:999, flexDirection:'row', alignItems:'center', gap:6 }
```

---

## A-3 · Strip 7 hari — BARU

- **Mockup**: `mobile-karyawan.html M-05/M-06`, kelas `.D-wk` (`mobile-d.css`).
- **File**: BARU `C:\PROJECT\External\System HR\mobile\src\components\home\WeekStrip.tsx`.
- **Anatomi**: kartu baris 7 sel (hari terakhir = hari ini, paling kanan).
- **Ukuran**: kartu bg `colors.sf`, border 1 `colors.ln`, radius **20**, padding `10 8`, `flexDirection:'row'`, `justifyContent:'space-between'`. Sel: lebar **38**, `alignItems:'center'`, `paddingVertical:5`, radius **12**. Singkatan hari: `tp.micro` `colors.mut3` ("Rab"). Angka tanggal: 14/700 `colors.ink`, `marginTop:1`, `num`. Titik status: 5×5 lingkaran, `marginTop:4`.
- **Warna titik** (selalu dengan label aksesibilitas, bukan warna saja): `ok` hadir/tepat waktu = `colors.ok`; `late` terlambat = `colors.wr`; `leave` cuti/izin = `colors.inf`; `absent` alpa = `colors.dg`; `none` (libur/belum ada data) = transparan.
- **Hari ini**: sel bg `colors.pr`; singkatan `rgba` putih 80% → pakai `colors.heroSoft`; angka `colors.onAccent`.
- **State**: pressed `opacity .7` (jika `onPressDay`); loading: 7 sel skeleton (`colors.s3`); kosong: sel tanpa titik; dark otomatis lewat token.
- **Props**:
```ts
export type WeekDayStatus = 'ok' | 'late' | 'leave' | 'absent' | 'none';
export interface WeekStripProps {
  days: { key: string; dayLabel: string; dateNum: number; status: WeekDayStatus; isToday: boolean; a11y: string }[]; // tepat 7
  onPressDay?: (key: string) => void;
}
```
- **Skeleton**:
```tsx
const dot = (s: WeekDayStatus, c: ThemeColors) => ({ ok: c.ok, late: c.wr, leave: c.inf, absent: c.dg, none: 'transparent' }[s]);
export function WeekStrip({ days, onPressDay }: WeekStripProps) {
  const { colors } = useTheme();
  return (
    <View style={[styles.card, { backgroundColor: colors.sf, borderColor: colors.ln }]}>
      {days.map((d) => (
        <Pressable key={d.key} disabled={!onPressDay} onPress={() => onPressDay?.(d.key)} accessibilityLabel={d.a11y}
          style={[styles.cell, d.isToday && { backgroundColor: colors.pr }]}>
          <Text style={[tp.micro, { color: d.isToday ? colors.heroSoft : colors.mut3 }]}>{d.dayLabel}</Text>
          <Text style={[{ fontSize: 14, fontWeight: '700', marginTop: 1, color: d.isToday ? colors.onAccent : colors.ink }, num]}>{d.dateNum}</Text>
          <View style={{ width: 5, height: 5, borderRadius: 3, marginTop: 4, backgroundColor: dot(d.status, colors) }} />
        </Pressable>
      ))}
    </View>
  );
}
// styles.card: { flexDirection:'row', justifyContent:'space-between', borderWidth:1, borderRadius:20, paddingVertical:10, paddingHorizontal:8 }
// styles.cell: { width:38, alignItems:'center', paddingVertical:5, borderRadius:12 }
```
`a11y` contoh: "Rabu 11 November, cuti". Sumber data: riwayat kehadiran 7 hari terakhir (`attendanceHistory.ts`, `attendanceSummary.ts` sudah ada); jangan menambah endpoint.

---

## A-4 · Bento tile + ringkasan 4 kolom — BARU

- **Mockup**: `mobile-karyawan.html M-05` kelas `.D-tiles`, `.D-t` (`.r2`, `.big`, `.tk-r/.tk-i/.tk-g/.tk-a`); ringkasan `.dm-sum4`.
- **File**: BARU `C:\PROJECT\External\System HR\mobile\src\components\home\BentoTiles.tsx` (ekspor `BentoGrid`, `BentoTile`, `SummaryRow`).
- **Anatomi `BentoGrid`**: dua kolom, gap 10. Kolom kiri (flex 1.25) = satu tile **tinggi** (`tall`); kolom kanan (flex 1) = dua tile ditumpuk (gap 10).
- **Anatomi `BentoTile`** (atas→bawah, `justifyContent:'space-between'` bila `tall`): kotak ikon 34×34 radius 12 bg `colors.tileIconBg` (ikon 18, warna ikon = `tileXInk`) → angka besar `tp.bigNum` `num` (satuan kecil 12/600 opacity .75) → judul 13.5/700 → sub 11.5/600 opacity .75.
- **Ukuran**: radius **22**, padding **13**, gap 6, `minWidth:0`. Warna: latar `tileX`, semua teks `tileXInk`. Mapping nada: `red`→`tileRed/tileRedInk` (Sisa cuti), `indigo`→`tileIndigo` (Lembur), `green`→`tileGreen` (Slip), `amber`→`tileAmber`.
- **`SummaryRow`** (`.dm-sum4`): 4 kolom gap 8; tiap sel radius **18**, padding `10 6`, teks tengah: ikon 16, angka `tp.kpi` `num`, label 11/700. Warna sama dengan tile (hadir=green, terlambat=amber, cuti=indigo, alpa=red).
- **State**: pressed `opacity .85`; loading: tile `colors.s3` tanpa teks; kosong angka "–"; dark: bg `#1F1F23` (token) dengan teks berwarna terang (token `tileXInk` gelap).
- **Props**:
```ts
export type Tone = 'red' | 'indigo' | 'green' | 'amber';
export interface BentoTileProps { tone: Tone; icon?: LucideIcon; title: string; value?: string; unit?: string; sub?: string; tall?: boolean; onPress?: () => void }
export interface BentoGridProps { left: BentoTileProps; rightTop: BentoTileProps; rightBottom: BentoTileProps }
export interface SummaryRowProps { items: { tone: Tone; icon: LucideIcon; value: string; label: string }[] }  // 4 item
```
- **Skeleton**:
```tsx
const toneColors = (t: Tone, c: ThemeColors) => ({
  red: { bg: c.tileRed, ink: c.tileRedInk }, indigo: { bg: c.tileIndigo, ink: c.tileIndigoInk },
  green: { bg: c.tileGreen, ink: c.tileGreenInk }, amber: { bg: c.tileAmber, ink: c.tileAmberInk },
}[t]);
export function BentoTile({ tone, icon: Icon, title, value, unit, sub, tall, onPress }: BentoTileProps) {
  const { colors } = useTheme(); const t = toneColors(tone, colors);
  return (
    <Pressable onPress={onPress} disabled={!onPress} style={({ pressed }) => [styles.tile, { backgroundColor: t.bg, opacity: pressed ? 0.85 : 1 }, tall && { flex: 1, justifyContent: 'space-between' }]}>
      {Icon ? <View style={[styles.ic, { backgroundColor: colors.tileIconBg }]}><Icon size={18} color={t.ink} strokeWidth={2} /></View> : null}
      <View>
        {value ? <Text style={[tp.bigNum, num, { color: t.ink }]}>{value}{unit ? <Text style={{ fontSize: 12, fontWeight: '600', opacity: 0.75 }}> {unit}</Text> : null}</Text> : null}
        <Text style={[tp.rowTitle, { color: t.ink }]}>{title}</Text>
        {sub ? <Text style={[tp.caption, { color: t.ink, opacity: 0.75 }]}>{sub}</Text> : null}
      </View>
    </Pressable>
  );
}
// styles.tile: { borderRadius:22, padding:13, gap:6, minWidth:0 }   styles.ic: { width:34, height:34, borderRadius:12, alignItems:'center', justifyContent:'center' }
```
`BentoGrid`: `<View style={{ flexDirection:'row', gap:10 }}><View style={{ flex:1.25 }}><BentoTile {...left} tall/></View><View style={{ flex:1, gap:10 }}><BentoTile {...rightTop}/><BentoTile {...rightBottom}/></View></View>`.
Isi 3 tile Beranda: kiri "Sisa cuti" (angka + "hari" + sub "1 menunggu"), kanan atas "Lembur" (`14,5` + "/40 j"), kanan bawah "Slip Okt" (sub "Siap dilihat"). Data dari `useHomeFeed`/`DataContext` yang sudah ada.

---

## A-5 · Kartu pengumuman / kartu daftar / baris daftar

### A-5a · AnnounceCard — BARU
- **Mockup**: `.D-ann` (`mobile-d.css`) di `mobile-karyawan.html M-05/M-06`.
- **File**: BARU `C:\PROJECT\External\System HR\mobile\src\components\home\AnnounceCard.tsx`. `AnnouncementSection.tsx` (MODIFY) memakai ini untuk tiap item; `PendingRequestsCard.tsx` juga (item pengajuan + `StatusPill` di kanan).
- **Anatomi**: baris `[thumb 44×44] [judul + sub] [elemen kanan]`.
- **Ukuran**: kartu bg `colors.sf`, border 1 `colors.ln`, radius **20**, padding **12**, gap 12, `alignItems:'center'`. Thumb 44×44 radius **14**, gradasi linear 140° (SVG `LinearGradient`) dengan ikon putih 18. Gradasi per jenis: `brand` = `brand800`→`brand500` (default/pengumuman), `amber` = `fixed.warnMid`→`fixed.warnFrom` (pengajuan menunggu/cuti), `indigo` = `fixed.thumbIndigoFrom`→`fixed.thumbIndigoTo` (lembur), `green` = `fixed.thumbGreenFrom`→`fixed.thumbGreenTo` (reimburse/kesehatan/sukses). Judul `tp.rowTitle` (13/700, maks 2 baris), sub 11.5 `colors.mut3` (1 baris). Elemen kanan: `StatusPill` atau lingkaran chevron 28×28 bg `colors.s2` ikon `ChevronRight` 14 `colors.mut`.
- **State**: pressed `opacity .85`; tidak bisa diketuk → `View`; loading: skeleton `colors.s3` (thumb + 2 baris); kosong: tampilkan `EmptyState` (A-13), bukan kartu kosong; dark via token.
- **Props**:
```ts
export interface AnnounceCardProps {
  tone?: 'brand' | 'amber' | 'indigo' | 'green'; icon: LucideIcon; title: string; subtitle?: string;
  right?: React.ReactNode; onPress?: () => void;
}
```
- Skeleton: `Pressable` → `View style=[card]` → `<Thumb tone icon />` + `<View style={{flex:1,minWidth:0}}>…</View>` + `right`.

### A-5b · Kartu daftar + ListRow + IconTile — MODIFY
- **Mockup**: `.mcard`, `.mrow`, `.dm-card`, `.dm-row` (`hr.css`, `mobile-karyawan.html` style).
- **File**: MODIFY `components/ui/Card.tsx`, `components/ui/ListRow.tsx`, `components/ui/IconTile.tsx`.
- **Card**: bg `colors.sf` (varian `dark` = `colors.dk`; `muted` = `colors.s3`), border 1 `colors.ln` (varian dark tanpa border), radius `radius.card` (20) atau prop `size="md"` → `radius.cardMd` (22). Tidak ada bayangan. Hapus `overflow:'hidden'` jika ada konten yang perlu bayangan; pertahankan bila tidak.
- **Daftar di dalam kartu** (pola `.mcard`): `Card` dengan `paddingHorizontal:14; paddingVertical:2`; baris `ListRow` dipisah `borderTopWidth:1` `colors.ln`.
- **ListRow**: `paddingVertical:11; paddingHorizontal:0` (bukan 14/16), `gap:12`; judul `tp.rowTitle` `colors.ink`; sub `tp.meta` `colors.mut3`; kanan: pill/chevron. Pressed `opacity .7`.
- **IconTile**: default `size=38`, radius `radius.tile` (13). Varian → warna: `primary`→`tileRed/tileRedInk`, `success`→`tileGreen/tileGreenInk`, `warning`→`tileAmber/tileAmberInk`, `info`→`tileIndigo/tileIndigoInk`, `neutral`→`colors.s3` + `colors.mut`, `danger`→`colors.dgs` + `colors.dg`, `glass`→`overlay.w12`. Tambahkan varian `info` ke tipe `variant`. Ekspor helper `iconTileInk(variant, colors)` agar pemanggil mewarnai ikon.

---

## A-6 · StatusPill (ikon + teks) — MODIFY (tulis ulang)

- **Mockup**: `hr.css .st` (`.st.ok/.warn/.info/.dg/.n/.br/.vi`), dipakai di semua layar `mobile-*.html`, mis. `mobile-karyawan.html M-05` ("Menunggu", "Disetujui", "Diproses").
- **File**: MODIFY `C:\PROJECT\External\System HR\mobile\src\components\ui\StatusPill.tsx`.
- **Ukuran**: tinggi 24, `paddingHorizontal:9`, radius 999, `flexDirection:'row'`, `alignItems:'center'`, gap 5, `alignSelf:'flex-start'`. Ikon 12 (`strokeWidth 2.4`), teks `tp.caption` (11.5/700). Warna: `ok`→`oks/ok`, `warn`→`wrs/wr`, `info`→`infs/inf`, `danger`→`dgs/dg`, `neutral`→`nts/nt`, `brand`→`prs/prd`, `violet`→`accs/acc`.
- **Aturan**: **ikon wajib** (status tidak boleh hanya warna). Ikon default per nada: ok `Check`, warn `Clock`, info `RefreshCw`, danger `X`, neutral `Minus`, brand `Send`, violet `Sparkles`. Pemanggil boleh mengganti.
- **Kompatibilitas**: tipe lama `status: 'ok'|'wait'|'no'|'info'` tetap diterima dan dipetakan: `ok→ok`, `wait→warn`, `no→danger`, `info→info`; `customText`/`label` tetap valid; `showDot` diabaikan.
- **State**: tidak interaktif; loading → jangan render; dark lewat token.
- **Kode lengkap**:
```tsx
import React from 'react';
import { StyleSheet, Text, View, ViewProps } from 'react-native';
import { Check, Clock, Minus, RefreshCw, Send, Sparkles, X, type LucideIcon } from 'lucide-react-native';
import { useTheme } from '../../context/ThemeContext';
import { radius } from '../../theme';

export type PillTone = 'ok' | 'warn' | 'info' | 'danger' | 'neutral' | 'brand' | 'violet';
export interface StatusPillProps extends ViewProps {
  tone?: PillTone;
  /** Tipe lama, tetap didukung. */
  status?: 'ok' | 'wait' | 'no' | 'info';
  label?: string;
  customText?: string;
  icon?: LucideIcon;
  /** @deprecated diabaikan; ikon selalu tampil. */
  showDot?: boolean;
}
const LEGACY: Record<NonNullable<StatusPillProps['status']>, PillTone> = { ok: 'ok', wait: 'warn', no: 'danger', info: 'info' };
const ICON: Record<PillTone, LucideIcon> = { ok: Check, warn: Clock, info: RefreshCw, danger: X, neutral: Minus, brand: Send, violet: Sparkles };

export function StatusPill({ tone, status, label, customText, icon, showDot: _ignored, style, ...props }: StatusPillProps) {
  const { colors } = useTheme();
  const t: PillTone = tone ?? (status ? LEGACY[status] : 'info');
  const scheme = {
    ok: { bg: colors.oks, fg: colors.ok }, warn: { bg: colors.wrs, fg: colors.wr }, info: { bg: colors.infs, fg: colors.inf },
    danger: { bg: colors.dgs, fg: colors.dg }, neutral: { bg: colors.nts, fg: colors.nt }, brand: { bg: colors.prs, fg: colors.prd }, violet: { bg: colors.accs, fg: colors.acc },
  }[t];
  const Icon = icon ?? ICON[t];
  const text = customText || label || '';
  return (
    <View accessible accessibilityLabel={text} style={[styles.pill, { backgroundColor: scheme.bg }, style]} {...props}>
      <Icon size={12} color={scheme.fg} strokeWidth={2.4} />
      <Text style={[styles.text, { color: scheme.fg }]} maxFontSizeMultiplier={1.6}>{text}</Text>
    </View>
  );
}
const styles = StyleSheet.create({
  pill: { height: 24, paddingHorizontal: 9, borderRadius: radius.pill, flexDirection: 'row', alignItems: 'center', alignSelf: 'flex-start', gap: 5 },
  text: { fontSize: 11.5, fontWeight: '700' },
});
```
Pemakai lama yang memakai `status="info"` untuk "merek" (mis. `prs/pr`) sekarang tampil biru. Cari: `grep -rn "StatusPill" src` dan periksa tiap pemakai agar nadanya benar (pengajuan menunggu = `warn`, diproses = `info`, disetujui = `ok`, ditolak = `danger`, dibatalkan = `neutral`).

---

## A-7 · Tombol (primary / ghost / danger + varian)

- **Mockup**: `mobile-karyawan.html` `.dm-btn`, `.dm-btn.gh`, `.dk`, `.w`, `.wg`, `.dis`, `.sm`; `mobile-approver.html` `.dm-btn.dg`; hero `.go2`.
- **File**: MODIFY `C:\PROJECT\External\System HR\mobile\src\components\ui\AppButton.tsx`.
- **Ukuran**: tinggi 52 (`size="compact"` = 48), radius `radius.button` (20), `paddingHorizontal:16`, teks `tp.button` (14.5/800), ikon 18, gap 8, lebar penuh (`width:'100%'`) kecuali `inline` (ukuran konten, `paddingHorizontal:22`).
- **Varian**:

| `variant` | Latar | Teks | Border | Bayangan |
|---|---|---|---|---|
| `primary` | `colors.pr` | `colors.onAccent` | — | `shadows.cta` |
| `ghost` | `colors.sf` | `colors.ink` | 1 `colors.ln` | — |
| `danger` | `fixed.dangerFill` | `colors.onAccent` | — | `shadows.cta` dengan warna `fixed.dangerFill` |
| `dark` | `colors.inv` | `colors.onInv` | — | — |
| `light` | `colors.prs` | `colors.prd` | — | — |
| `white` (di atas hero/sukses) | `fixed.onPrimary` | `colors.brand700` | — | — |
| `glass` (di atas hero/sukses) | `overlay.w16` | `colors.heroText` | — | — |

- **State**: pressed `activeOpacity .85`; **disabled** = `opacity .45`, tanpa bayangan, warna varian dipertahankan (bukan abu-abu lagi); **loading** = `ActivityIndicator` menggantikan label, **lebar/tinggi tetap**, `accessibilityState.busy`; tombol tidak bisa ditekan saat loading.
- **Aturan penggunaan**: Setujui/Kirim/Absen = `primary`. Tolak/Hapus/Keluar = `danger` (isi oranye-bata) atau `ghost` bertulisan `colors.dg` untuk aksi destruktif sekunder. **Jangan** memakai `primary` untuk Tolak. Maksimal satu `primary` per layar/sheet. Di sheet dua tombol: `ghost` (flex .6) + `primary`/`danger` (flex 1), tinggi 48 (`compact`).
- **Props** (tambahan; yang lama tetap):
```ts
variant?: 'primary' | 'ghost' | 'light' | 'dark' | 'danger' | 'white' | 'glass';
size?: 'default' | 'compact';
inline?: boolean;
```
- **Skeleton (inti)**:
```tsx
const fill = (v: Variant, c: ThemeColors) => ({
  primary: { bg: c.pr, fg: c.onAccent, shadow: shadows.cta }, ghost: { bg: c.sf, fg: c.ink, border: c.ln },
  danger: { bg: fixed.dangerFill, fg: c.onAccent, shadow: { ...shadows.cta, shadowColor: fixed.dangerFill } },
  dark: { bg: c.inv, fg: c.onInv }, light: { bg: c.prs, fg: c.prd }, white: { bg: fixed.onPrimary, fg: c.brand700 }, glass: { bg: overlay.w16, fg: c.heroText },
}[v]);
// style: [{ height: size==='compact'?48:52, borderRadius: radius.button, backgroundColor: f.bg, borderWidth: f.border?1:0, borderColor: f.border, opacity: disabled?0.45:1 }, !disabled && f.shadow]
```

---

## A-8 · Kolom isian (TextField + FieldError)

- **Mockup**: `.mfld` + `.inp` (`hr.css`, `mobile-karyawan.html` M-02), `.ferr`, `.inp.err` (`mobile-approver.html`), fokus netral di `umum.html .auth .inp.focus`.
- **File**: MODIFY `components/ui/TextField.tsx`, `components/ui/FieldError.tsx`.
- **Anatomi**: label (opsional, tanda wajib `*` warna `colors.pr`) → kotak input (ikon kiri 18 `colors.mut3` · teks · aksi kanan mis. mata) → pesan bantu/galat.
- **Ukuran**: label `tp.label`, `gap 6`. Kotak: tinggi **48**, radius **16**, border 1 `colors.ln2`, bg `colors.sf`, `paddingHorizontal:14`, gap 10. Teks input 13.5 `colors.ink`; placeholder `colors.mut3`. Hint 11 `colors.mut3`. Galat: ikon `CircleAlert` 12 + teks 11.5/600 `colors.dg`, `gap 4` (komponen `FieldError`).
- **State**:
  - default: border `ln2`.
  - **fokus (netral, bukan merah)**: border `colors.ink`, plus cincin 3dp `colors.ring` (bungkus kotak dengan `View` `padding:3`, radius 19, bg `colors.ring` hanya saat fokus; saat tidak fokus `padding:3` transparan agar tata letak tidak bergeser).
  - **galat**: border `colors.dg`, bg `colors.dgs`; pesan di bawah via `FieldError`. Galat menimpa fokus.
  - disabled/baca-saja: bg `colors.s2`, teks `colors.mut`, tidak ada cincin.
  - loading (mis. cek NIK): spinner kecil di aksi kanan.
  - dark: token.
- **Props** (tambahan): `hint?: string; required?: boolean; disabled?: boolean`. `error` tetap. Tinggi area teks (`multiline`) min 76, radius 18.
- **Skeleton**:
```tsx
const [focused, setFocused] = useState(false);
const border = error ? colors.dg : focused ? colors.ink : colors.ln2;
<View style={{ gap: 6 }}>
  {label ? <Text style={[tp.label, { color: colors.ink }]}>{label}{required ? <Text style={{ color: colors.pr }}> *</Text> : null}</Text> : null}
  <View style={{ padding: 3, borderRadius: 19, backgroundColor: focused && !error ? colors.ring : 'transparent', margin: -3 }}>
    <View style={[styles.box, { borderColor: border, backgroundColor: error ? colors.dgs : disabled ? colors.s2 : colors.sf }]}>
      {leftIcon}<TextInput onFocus={() => setFocused(true)} onBlur={() => setFocused(false)} editable={!disabled} placeholderTextColor={colors.mut3} style={[{ flex: 1, fontSize: 13.5, color: colors.ink, paddingVertical: 0 }, style]} {...props} />{rightAction}
    </View>
  </View>
  {error ? <FieldError message={error} /> : hint ? <Text style={[tp.meta, { fontSize: 11, color: colors.mut3 }]}>{hint}</Text> : null}
</View>
// styles.box: { minHeight: 48, borderWidth: 1, borderRadius: 16, flexDirection: 'row', alignItems: 'center', paddingHorizontal: 14, gap: 10 }
```
`FieldError`: tambahkan ikon `CircleAlert` 12 di kiri teks; `flexDirection:'row'`, `gap:4`, `marginTop:4`; tetap `accessibilityLiveRegion="polite"` dan `accessibilityRole="alert"`.

---

## A-9 · Segmented + Chip

- **Mockup**: `.mseg` (segmented), `.mchips span` (chip) di `hr.css`; contoh tab "Cuti / Lembur / Reimburse" `mobile-pengajuan.html M-20`.
- **File**: MODIFY `components/ui/Segmented.tsx`, `components/ui/Chip.tsx`.
- **Segmented**: wadah bg `colors.s3`, radius **14**, padding **4**, baris. Segmen `flex:1`, tinggi 36, radius **10**, tengah, teks `tp.chip`→ ukuran 13 bobot 700. Tidak terpilih: teks `colors.mut` (VERIFIKASI: mockup `mut3`; dipilih `mut` demi kontras karena ini label navigasi). Terpilih: bg `colors.sf`, teks `colors.ink`, bayangan `0 1px 3px rgba(0,0,0,.08)` (RN: `shadowColor:'#000'`, offset `{0,1}`, opacity .08, radius 3, elevation 1 — nilai ini boleh literal karena bukan warna tema). Pressed `activeOpacity .8`. `accessibilityRole="tab"`, `accessibilityState.selected`.
- **Chip**: pil (radius 999), tinggi 36, `paddingHorizontal:13`, border 1, teks `tp.chip` (12.5/600). Tidak aktif: bg `colors.sf`, border `colors.ln`, teks `colors.mut`. **Aktif**: bg `colors.inv`, border `colors.inv`, teks `colors.onInv`. Ikon opsional 14. Pressed `opacity .75`. Disabled `opacity .45`.
- Props tidak berubah.

---

## A-10 · Bottom sheet — BARU

- **Mockup**: `mobile-approver.html A-07 .dm-sh` + `.scrim` (`Sheet Tolak`), `.reas` (pilihan cepat), `.wbtn` (tombol); `mobile-karyawan.html .sysd` (dialog sistem).
- **File**: BARU `C:\PROJECT\External\System HR\mobile\src\components\ui\BottomSheet.tsx`. (`components/profile/ProfileSheetModal.tsx` boleh dialihkan ke komponen ini di fase profil; tidak wajib sekarang.)
- **Anatomi**: scrim → lembar: pegangan (handle) → judul → deskripsi (opsional) → isi → footer tombol.
- **Ukuran**: scrim `overlay.scrim` (`rgba(0,0,0,.45)`), menutup lembar bila disentuh (kecuali `dismissible={false}`). Lembar: bg `colors.sf`, radius atas **32**, `paddingTop:10; paddingHorizontal:18; paddingBottom: Math.max(18, insets.bottom + 8)`, gap 12, `...shadows.sheet`. Handle 40×5, radius 9, bg `colors.ln2`, tengah, `marginBottom:2`. Judul `tp.titleSm` (17/800) `colors.ink`. Deskripsi 12.5 `colors.mut`. Footer: baris gap 8, tombol `compact` (tinggi 48): `ghost` flex .6 + `primary`/`danger` flex 1. Pilihan cepat (`reas`): chip pil 12/600, bg `colors.s2`, border `colors.ln`, teks `colors.mut`; terpilih bg `colors.prs`, border `colors.pr`, teks `colors.pr`.
- **Perilaku**: `Modal transparent animationType="none"`; masuk: geser naik dari `translateY: tinggi` ke 0, 220 ms `Easing.out(Easing.cubic)`, scrim fade 180 ms; keluar 180 ms. `useReducedMotion()` → tanpa animasi. Tombol back Android menutup. Isi yang punya `TextInput` dibungkus `KeyboardAvoidingView` (`behavior` iOS `padding`). Fokus aksesibilitas ke judul saat dibuka.
- **State**: dismissible/ non-dismissible; footer tombol `loading` (kirim); galat validasi tampil di bawah kolom (A-8) dan tombol utama `disabled` — **bukan** dialog "OK".
- **Props**:
```ts
export interface BottomSheetProps {
  visible: boolean; onClose: () => void; title: string; description?: string;
  children?: React.ReactNode; footer?: React.ReactNode; dismissible?: boolean; testID?: string;
}
```
- **Skeleton** (impor dari `react-native`: `Animated, Easing, KeyboardAvoidingView, Modal, Platform, Pressable, StyleSheet, Text, View`; dari `react-native-safe-area-context`: `useSafeAreaInsets`; `useReducedMotion` dari `../../services/useReducedMotion`):
```tsx
export function BottomSheet({ visible, onClose, title, description, children, footer, dismissible = true }: BottomSheetProps) {
  const { colors } = useTheme(); const insets = useSafeAreaInsets(); const reduce = useReducedMotion();
  const y = useRef(new Animated.Value(600)).current; const fade = useRef(new Animated.Value(0)).current;
  const [mounted, setMounted] = useState(visible);
  useEffect(() => {
    if (visible) { setMounted(true); Animated.parallel([
      Animated.timing(y, { toValue: 0, duration: reduce ? 0 : 220, easing: Easing.out(Easing.cubic), useNativeDriver: true }),
      Animated.timing(fade, { toValue: 1, duration: reduce ? 0 : 180, useNativeDriver: true })]).start(); }
    else Animated.parallel([
      Animated.timing(y, { toValue: 600, duration: reduce ? 0 : 180, useNativeDriver: true }),
      Animated.timing(fade, { toValue: 0, duration: reduce ? 0 : 180, useNativeDriver: true })]).start(() => setMounted(false));
  }, [visible]);
  if (!mounted) return null;
  return (
    <Modal transparent animationType="none" onRequestClose={dismissible ? onClose : undefined} statusBarTranslucent>
      <Animated.View style={[StyleSheet.absoluteFill, { backgroundColor: overlay.scrim, opacity: fade }]}>
        <Pressable style={StyleSheet.absoluteFill} onPress={dismissible ? onClose : undefined} accessibilityLabel="Tutup" />
      </Animated.View>
      <KeyboardAvoidingView behavior={Platform.OS === 'ios' ? 'padding' : undefined} style={styles.end} pointerEvents="box-none">
        <Animated.View style={[styles.sheet, shadows.sheet, { backgroundColor: colors.sf, paddingBottom: Math.max(18, insets.bottom + 8), transform: [{ translateY: y }] }]}>
          <View style={[styles.handle, { backgroundColor: colors.ln2 }]} />
          <Text accessibilityRole="header" style={[tp.titleSm, { color: colors.ink }]}>{title}</Text>
          {description ? <Text style={[tp.body, { fontSize: 12.5, color: colors.mut }]}>{description}</Text> : null}
          {children}
          {footer ? <View style={styles.footer}>{footer}</View> : null}
        </Animated.View>
      </KeyboardAvoidingView>
    </Modal>
  );
}
// styles.end: { flex: 1, justifyContent: 'flex-end' }  styles.sheet: { borderTopLeftRadius: 32, borderTopRightRadius: 32, paddingTop: 10, paddingHorizontal: 18, gap: 12 }
// styles.handle: { width: 40, height: 5, borderRadius: 9, alignSelf: 'center', marginBottom: 2 }  styles.footer: { flexDirection: 'row', gap: 8 }
```
VERIFIKASI: geser-turun-untuk-menutup (PanResponder pada handle) tidak termasuk; jangan menambah tanpa izin.

---

## A-11 · Toast / snackbar dengan "Batalkan" — BARU

- **Mockup**: `mobile-pengajuan.html` / `mobile-approver.html` kelas `.snack`, `.snack a` (aksi), `.snack.er` (galat); `A-08 Hasil keputusan`.
- **File**: BARU `C:\PROJECT\External\System HR\mobile\src\components\ui\Toast.tsx` (berisi `ToastProvider` + hook `useToast`). Pasang `ToastProvider` di `C:\PROJECT\External\System HR\mobile\App.tsx` membungkus `<AppNavigator />` (di dalam `ThemeProvider`, bersebelahan dengan `<DialogHost />`; `DialogHost` tetap untuk dialog modal).
- **Anatomi**: kapsul baris: [ikon 18 opsional] [pesan, 1–2 baris] [aksi teks di kanan, mis. "Batalkan"].
- **Ukuran**: bg `colors.inv`, teks `colors.onInv` 12.5/700, radius **18**, padding `12 14`, gap 10. Aksi: `colors.snackAction`, 800, `hitSlop` 12, tinggi ketuk 44. Varian galat: bg `colors.dg`, teks `colors.onDg`, aksi `colors.onDg` bergaris bawah. Posisi: `position:absolute; left:16; right:16`; `bottom` = `useTabBarClearance() - 24 + 12` bila tab bar tampil, selain itu `insets.bottom + 16`. `zIndex 20`.
- **Perilaku**: satu toast tampil sekali; yang baru menggantikan. Durasi 4 000 ms (6 000 ms bila ada aksi). Muncul: naik 12dp + fade 180 ms; hilang fade 150 ms; tanpa animasi bila `useReducedMotion()`. `accessibilityLiveRegion="polite"` (galat: `assertive`, `accessibilityRole="alert"`). Menyentuh aksi memanggil `onAction` lalu menutup toast.
- **Aturan "Batalkan"**: UI hanya memanggil `onAction`. Aksi urungkan harus tersedia di backend/antrean (mis. batalkan pengajuan yang masih menunggu, tarik keputusan yang belum final). Jika fase tidak menyediakan aksi urungkan, tampilkan toast **tanpa** `actionLabel`. Jangan mengarang endpoint.
- **State**: default / error / dengan aksi / dark (otomatis lewat token `inv`/`onInv`/`snackAction`).
- **Props / API**:
```ts
export interface ToastOptions { message: string; tone?: 'default' | 'error'; actionLabel?: string; onAction?: () => void; duration?: number; icon?: LucideIcon }
export function useToast(): { show: (o: ToastOptions) => void; hide: () => void };
export function ToastProvider({ children }: { children: React.ReactNode }): JSX.Element;
```
- **Skeleton** (impor: `createContext, useCallback, useContext, useRef, useState` dari `react`; `Animated, Pressable, StyleSheet, Text, View` dari `react-native`; `useSafeAreaInsets`; `useReducedMotion`):
```tsx
const Ctx = createContext<{ show: (o: ToastOptions) => void; hide: () => void } | null>(null);
export const useToast = () => { const v = useContext(Ctx); if (!v) throw new Error('ToastProvider belum dipasang'); return v; };
export function ToastProvider({ children }: { children: React.ReactNode }) {
  const { colors } = useTheme(); const reduce = useReducedMotion(); const insets = useSafeAreaInsets();
  const [t, setT] = useState<ToastOptions | null>(null); const timer = useRef<ReturnType<typeof setTimeout> | undefined>(undefined);
  const a = useRef(new Animated.Value(0)).current;
  const hide = useCallback(() => { Animated.timing(a, { toValue: 0, duration: reduce ? 0 : 150, useNativeDriver: true }).start(() => setT(null)); }, [a, reduce]);
  const show = useCallback((o: ToastOptions) => {
    clearTimeout(timer.current); setT(o); a.setValue(0);
    Animated.timing(a, { toValue: 1, duration: reduce ? 0 : 180, useNativeDriver: true }).start();
    timer.current = setTimeout(hide, o.duration ?? (o.actionLabel ? 6000 : 4000));
  }, [a, hide, reduce]);
  const err = t?.tone === 'error';
  return (
    <Ctx.Provider value={{ show, hide }}>
      {children}
      {t ? (
        <Animated.View pointerEvents="box-none" style={[styles.wrap, { bottom: insets.bottom + 16, opacity: a, transform: [{ translateY: a.interpolate({ inputRange: [0, 1], outputRange: [12, 0] }) }] }]}>
          <View accessibilityLiveRegion={err ? 'assertive' : 'polite'} accessibilityRole={err ? 'alert' : undefined}
            style={[styles.snack, { backgroundColor: err ? colors.dg : colors.inv }]}>
            <Text style={[styles.msg, { color: err ? colors.onDg : colors.onInv }]}>{t.message}</Text>
            {t.actionLabel ? (
              <Pressable hitSlop={12} onPress={() => { t.onAction?.(); hide(); }} accessibilityRole="button" accessibilityLabel={t.actionLabel}>
                <Text style={[styles.act, { color: err ? colors.onDg : colors.snackAction, textDecorationLine: err ? 'underline' : 'none' }]}>{t.actionLabel}</Text>
              </Pressable>) : null}
          </View>
        </Animated.View>) : null}
    </Ctx.Provider>
  );
}
// styles.wrap: { position:'absolute', left:16, right:16, zIndex:20 }  styles.snack: { flexDirection:'row', alignItems:'center', gap:10, borderRadius:18, paddingVertical:12, paddingHorizontal:14 }
// styles.msg: { flex:1, fontSize:12.5, fontWeight:'700' }   styles.act: { fontSize:12.5, fontWeight:'800' }
```
Pada layar bertab, tambahkan offset tab bar: `bottom: tabBarVisible ? clearance - 12 : insets.bottom + 16` (ambil `useTabBarClearance` dari `navigation/CustomTabBar.tsx`).

---

## A-12 · ScreenHeader

- **Mockup**: `.dm-top` (`mobile-karyawan.html`), `.mh2` + `.mback` (`hr.css`).
- **File**: MODIFY `C:\PROJECT\External\System HR\mobile\src\components\ui\ScreenHeader.tsx`.
- **Ukuran**: tinggi **48**, `paddingHorizontal:16`, gap 10. Tombol kembali: **40×40 lingkaran** (radius 20), bg `colors.sf`, border 1 `colors.ln`, ikon `ChevronLeft` 22 `colors.ink` strokeWidth 2.2, `hitSlop 2` (ketuk 44). Judul `tp.titleSm` (17/800) `colors.ink`, `flex:1`, satu baris; varian `large` (layar akar tab tanpa tombol kembali) `tp.title` (19/800). Kanan: slot aksi (gap 8) berisi tombol ikon 40×40 lingkaran gaya sama. Jika tidak ada aksi dan ada tombol kembali, sisakan penyeimbang 40 px.
- **State**: pressed `opacity .7`; dark token.
- **Props** (tambahan): `large?: boolean`. Yang lama tetap (`title, showBack, onBack, rightAction, rightElement`).
- Perubahan kode: di `styles` ganti `iconButton` → `{ width:40, height:40, borderRadius:20, borderWidth:1, alignItems:'center', justifyContent:'center' }`, `header.height 48`, `paddingHorizontal 16`, `gap 10`, judul pakai `tp.titleSm`/`tp.title`.

---

## A-13 · Empty state — BARU

- **Mockup**: `hr.css .empty` (web), catatan State `mobile-pengajuan.html M-20` ("ilustrasi + 'Belum ada pengajuan' + tombol Ajukan"), `mobile-approver.html A-08` (inbox kosong).
- **File**: BARU `C:\PROJECT\External\System HR\mobile\src\components\ui\EmptyState.tsx`.
- **Anatomi** (tengah, kolom): kotak ikon → judul → pesan → tombol (opsional).
- **Ukuran**: padding `40 20`; kotak ikon 56×56 radius 18 bg `colors.s2`, ikon 24 `colors.mut`; judul 15/700 `colors.ink`, `marginTop:12`; pesan `tp.body` 13 `colors.mut`, `maxWidth:280`, tengah, `marginTop:4`; tombol `AppButton size="compact" inline`, `marginTop:14`.
- **State**: `kind` mengatur ikon default: `empty` (`Inbox`), `noResult` (`SearchX`), `offline` (`WifiOff`). Dark via token. **Berbeda dari error**: kosong = tidak ada data; gagal memuat = `LoadErrorCard`.
- **Props**: `{ kind?: 'empty'|'noResult'|'offline'; icon?: LucideIcon; title: string; message?: string; actionLabel?: string; onAction?: () => void }`.
- Skeleton:
```tsx
export function EmptyState({ kind = 'empty', icon, title, message, actionLabel, onAction }: EmptyStateProps) {
  const { colors } = useTheme(); const Icon = icon ?? { empty: Inbox, noResult: SearchX, offline: WifiOff }[kind];
  return (
    <View accessible style={{ alignItems: 'center', paddingVertical: 40, paddingHorizontal: 20 }}>
      <View style={{ width: 56, height: 56, borderRadius: 18, backgroundColor: colors.s2, alignItems: 'center', justifyContent: 'center' }}><Icon size={24} color={colors.mut} /></View>
      <Text style={[tp.section, { fontSize: 15, color: colors.ink, marginTop: 12, textAlign: 'center' }]}>{title}</Text>
      {message ? <Text style={[tp.body, { fontSize: 13, color: colors.mut, marginTop: 4, textAlign: 'center', maxWidth: 280 }]}>{message}</Text> : null}
      {actionLabel && onAction ? <View style={{ marginTop: 14 }}><AppButton title={actionLabel} onPress={onAction} size="compact" inline /></View> : null}
    </View>
  );
}
```

---

## A-14 · Kartu galat (LoadErrorCard + SyncErrorNotice)

- **Mockup**: `.dm-al` (`mobile-karyawan.html` M-02 "Gagal masuk"); aturan: galat = `danger` + ikon + teks.
- **File**: MODIFY `components/ui/LoadErrorCard.tsx`, `components/ui/SyncErrorNotice.tsx`.
- **LoadErrorCard**: bg `colors.dgs`, **tanpa border**, radius **16**, padding `10 12`... untuk kartu "gagal memuat halaman" pakai padding 14 dan gap 12 (nilai kode lama dipertahankan). Ikon `CircleAlert` 18 `colors.dg`. Judul 13.5/700 `colors.dg`, pesan 12.5 `colors.ink`. Tombol "Coba lagi": tinggi 44, radius 12, border 1 `colors.dg`, ikon `RotateCw` 15 + teks `colors.dg`. Hapus `borderColor: colors.dg` dari wadah kartu (`borderWidth: 0`).
- **SyncErrorNotice** (data lama masih tampil): bg `colors.wrs`, border 1 `colors.wr` → **hapus border**, tetap bg `wrs`, ikon `AlertTriangle` `colors.wr`, teks `colors.ink`, aksi "Coba lagi" `colors.wr` 12.5/700 (tinggi ketuk 44). Ini peringatan (kuning), bukan galat.
- **State**: error / retry-loading (ganti ikon `RotateCw` dengan `ActivityIndicator` 15 dan `disabled`) / dark token.
- Pesan galat generik; **jangan** menampilkan detail teknis ke karyawan.

---

## A-15 · TierStepper (HANYA untuk pengajuan ke pusat, 4 tahap)

- **Mockup**: `mobile-pengajuan.html M-34` (+ `M-35` detail), kelas `.step`, `.sd` (`hr.css` `.steps`); tag "Alur khusus · aktif untuk perusahaan tertentu (PTI)" (`.tag`).
- **Aturan keras**: gunakan komponen ini **hanya** bila `type === 'central_request'` **dan** fitur "Alur pengajuan ke pusat (4 tahap)" aktif untuk perusahaan itu. Semua pengajuan lain (cuti, izin, lembur, reimburse lokal, koreksi absen) = **satu keputusan** → tampilkan `StatusPill` + teks "Menunggu keputusan GM/Management", **tanpa** stepper, **tanpa** "Tier 1/2/3".
- **Empat tahap tetap**: 1 R&D Software Engineering Leader → 2 General Manager → 3 CEO → 4 Kantor Pusat Taiwan. (Sumber data: `services/tierSteps.ts`; jangan mengubah logika.)
- **File**: MODIFY `C:\PROJECT\External\System HR\mobile\src\components\ui\TierStepper.tsx`.
- **Anatomi**: kolom vertikal; tiap baris `[titik 24] [judul + deskripsi]`; garis penghubung antar-titik.
- **Ukuran**: titik 24×24 lingkaran; garis penghubung lebar 2, `left:11; top:24; bottom:0`, warna `colors.ln`, **hijau `colors.ok` bila tahap di atasnya selesai**; `paddingBottom:14` per baris (kecuali terakhir). Judul 13/700 (aktif/selesai `colors.ink`, menunggu `colors.mut`), deskripsi 12 `colors.mut3`.
- **Status titik**: `done` = bg `colors.ok`, ikon `Check` 12 `colors.onAccent`; `active` = border 2 `colors.pr`, bg `colors.sf`, angka `colors.pr`, cincin luar 4dp `colors.prs`; `pending` = border 2 `colors.ln`, bg `colors.sf`, angka `colors.mut3`; `rejected` = bg `colors.dg`, ikon `X` 12 `colors.onAccent` dan garis sesudahnya `colors.dg`. Teks status juga ditulis di deskripsi (mis. "Disetujui 17 Nov", "Menunggu", "Ditolak: …") agar tidak hanya warna.
- **State**: dark token; tidak interaktif; aksesibilitas per baris: `accessibilityLabel` "Tahap 2 dari 4, General Manager, menunggu".
- **Kode lengkap**:
```tsx
import React from 'react';
import { StyleSheet, Text, View } from 'react-native';
import { Check, X } from 'lucide-react-native';
import { useTheme } from '../../context/ThemeContext';
import type { TierStep } from '../../services/tierSteps';

export function TierStepper({ steps }: { steps: readonly TierStep[] }) {
  const { colors } = useTheme();
  return (
    <View>
      {steps.map((step, idx) => {
        const done = step.state === 'done', active = step.state === 'active', rej = step.state === 'rejected';
        const last = idx === steps.length - 1;
        return (
          <View key={step.title} style={[styles.row, !last && { paddingBottom: 14 }]} accessible
            accessibilityLabel={`Tahap ${idx + 1} dari ${steps.length}, ${step.title}. ${step.desc}`} accessibilityState={{ selected: active }}>
            {!last ? <View style={[styles.line, { backgroundColor: done ? colors.ok : rej ? colors.dg : colors.ln }]} /> : null}
            <View style={[styles.dotRing, active && { backgroundColor: colors.prs }]}>
              <View style={[styles.dot, {
                backgroundColor: done ? colors.ok : rej ? colors.dg : colors.sf,
                borderColor: done ? colors.ok : rej ? colors.dg : active ? colors.pr : colors.ln }]}>
                {done ? <Check size={12} color={colors.onAccent} strokeWidth={3} /> : rej ? <X size={12} color={colors.onAccent} strokeWidth={3} />
                  : <Text style={[styles.num, { color: active ? colors.pr : colors.mut3 }]}>{idx + 1}</Text>}
              </View>
            </View>
            <View style={styles.body}>
              <Text style={[styles.title, { color: active || done || rej ? colors.ink : colors.mut }]}>{step.title}</Text>
              <Text style={[styles.desc, { color: colors.mut3 }]}>{step.desc}</Text>
            </View>
          </View>
        );
      })}
    </View>
  );
}
const styles = StyleSheet.create({
  row: { flexDirection: 'row', gap: 12, alignItems: 'flex-start' },
  line: { position: 'absolute', left: 11, top: 24, bottom: 0, width: 2 },
  dotRing: { width: 24, height: 24, borderRadius: 12, alignItems: 'center', justifyContent: 'center' },
  dot: { width: 24, height: 24, borderRadius: 12, borderWidth: 2, alignItems: 'center', justifyContent: 'center' },
  num: { fontSize: 11, fontWeight: '700' },
  body: { flex: 1, paddingTop: 2 },
  title: { fontSize: 13, fontWeight: '700' },
  desc: { fontSize: 12 },
});
```
(Cincin aktif 4dp: ganti `dotRing` menjadi `width/height 32, margin:-4` bila ingin cincin sebenarnya; dengan `backgroundColor: colors.prs` dan `borderRadius:16`.)
Tag "Alur khusus": komponen kecil `Tag` (`fontSize 11.5, fontWeight 600, paddingHorizontal 8, paddingVertical 2, borderRadius 6, bg colors.s2, border 1 colors.ln, color colors.mut`) ditampilkan di atas stepper.

---

## A-16 · Overlay kamera liveness (oval + cincin progres)

- **Mockup**: `mobile-karyawan.html M-08` (`.cam.fs`, `.frame.ok/.bad`, `svg.carc`, `.ctop`, `.cbtn`, `.cpill`, `.cdock`, `.crow`, `.cp`), `M-03/M-04` (pendaftaran wajah, `.pose`, `.seg3`, `.lmk`).
- **File**: MODIFY `C:\PROJECT\External\System HR\mobile\src\components\FaceGuideOverlay.tsx` (oval + cincin; props lama `width,height,progress,ringColor,progressColor,silhouette,label,children` **dipertahankan**), `C:\PROJECT\External\System HR\mobile\src\components\FaceCameraCard.tsx` (latar `fixed.camera`), `C:\PROJECT\External\System HR\mobile\src\screens\AttendanceScanScreen.tsx` (susunan layar), BARU `C:\PROJECT\External\System HR\mobile\src\components\attendance\LivenessDock.tsx` (panel bawah).
- **Anatomi layar** (penuh, latar `fixed.camera`): kamera penuh → di luar oval digelapkan → oval + cincin progres → bar atas → pill lokasi → dock bawah.
- **Ukuran**:
  - Oval: **180×230**, pusat di **44%** tinggi layar, garis 3 `colors.onAccent`; lolos = `fixed.liveGreen`; gagal = `colors.dg`. Area di luar oval: `fixed.cameraDim` (`rgba(10,10,12,.55)`), dibuat dengan `Svg` `Path` evenodd (persegi layar dikurangi elips).
  - Cincin progres: elips `rx 99, ry 124` (SVG 206×256), garis 5, dasar `overlay.w20`, progres `fixed.liveGreen`, `strokeLinecap="round"`, mulai dari atas searah jarum jam; panjang = `ellipsePerimeter(rx, ry) × progress` via `strokeDasharray` (util `services/faceGuide.ts` sudah ada). Warna "lambat/menunggu" boleh `fixed.amberSoft`.
  - Bar atas (`ctop`): `top: insets.top`, baris `paddingHorizontal:16`, gap 10; tombol kamera 42×42 radius 15 bg `overlay.w14` ikon putih 20 (`X`, `RefreshCw`); judul tengah 16/800 `colors.heroText`.
  - Pill lokasi: tengah, `top: insets.top + 56`, 12/700 `colors.heroText`, padding `6 12`, radius 999, bg `overlay.okPill` (di area) / `overlay.warnPill` (di luar), ikon `MapPin` 12 + teks "Kantor Pusat PTI · 38 m".
  - Dock (`LivenessDock`): `left:12; right:12; bottom:12 (+insets.bottom)`, radius **28**, padding 14, bg `overlay.dock`, border 1 `overlay.w08`, gap 10. Header: eyebrow (`tp.eyebrow`, `colors.heroNegative`, mis. "TANTANGAN 1 DARI 2") → judul 21/800 `colors.heroText` → sisa waktu 12.5 `colors.heroMuted`. Baris tantangan (`crow`): padding `8 10`, radius 16, bg `overlay.w07`; ikon-kotak 34×34 radius 12 bg `overlay.w12`; judul 13/700, sub 11.5 opacity .7; pill status kanan (11/800, padding `3 9`, radius 999, bg `overlay.w14`): lolos = bg `overlay.mintBg` teks `fixed.mintSoft` (ikon `Check`); perhatian = `overlay.amberBg`/`fixed.amberText`; gagal = `overlay.orangeBg`/`fixed.orangeText`. Baris aktif: bg `overlay.w16`, border 1.5 `overlay.w50`. Baris selesai: ikon-kotak bg `overlay.mintBg` ikon `fixed.mintSoft`. Peta mini (opsional): kotak 62×40 radius 12 + teks lokasi & jarak.
- **State**: menunggu / tantangan 1 / tantangan 2 (progres 25% / 75%) / wajah tidak terdeteksi (oval `colors.dg`, dock "TANTANGAN DIJEDA", pill `x`) / waktu habis / berhasil memicu layar A-17. Kamera tidak tersedia → `LoadErrorCard` penuh layar. Dark: layar ini selalu gelap (sama).
- **Aksesibilitas**: teks instruksi tantangan juga `accessibilityLiveRegion="polite"`; getar/suara ikut logika lama (jangan dihapus).
- **Skeleton (oval gelap + cincin)**:
```tsx
const W = 206, H = 256, RX = 99, RY = 124;
<Svg width={W} height={H} viewBox={`0 0 ${W} ${H}`} style={{ position: 'absolute', left: '50%', top: '44%', marginLeft: -W / 2, marginTop: -H / 2 }}>
  <Ellipse cx={W / 2} cy={H / 2} rx={RX} ry={RY} fill="none" stroke={overlay.w20} strokeWidth={5} />
  <Ellipse cx={W / 2} cy={H / 2} rx={RX} ry={RY} fill="none" stroke={progressColor ?? fixed.liveGreen} strokeWidth={5} strokeLinecap="round"
    strokeDasharray={[ellipsePerimeter(RX, RY) * progress, ellipsePerimeter(RX, RY)]} transform={`rotate(-90 ${W / 2} ${H / 2})`} />
</Svg>
```
VERIFIKASI: arah putar dan titik awal cincin (mockup mulai dari atas searah jarum jam; `rotate(-90)` pada elips ber-rx≠ry memutar elips, bukan titik awal). Jika berbeda, pakai `Path` elips yang digambar dari titik atas seperti di mockup: `M103 4 A99 124 0 1 1 103 252 A99 124 0 1 1 103 4` dengan `pathLength={100}` dan `strokeDasharray={[progress*100, 100]}`.

### A-16b · Layar "Memverifikasi"
- **Mockup**: `mobile-karyawan.html M-09`, kelas `.dm-vf` (`.cen`, `.ringo`, `.in`, `.steps`, `.stp`, `.inf`).
- **File**: bagian dari `AttendanceScanScreen.tsx` (state `verifying`) — tidak membuat layar baru.
- **Anatomi**: latar `BrandSurface variant="verify"` penuh → di tengah (`top:112`) lingkaran foto 176 dengan cincin progres putih → judul 22/800 `heroText` → keterangan 13 `heroSoft` maks 270 → kartu langkah bawah.
- **Ukuran**: lingkaran luar 176 (cincin progres: `Svg` `Circle` r 85 stroke 6, dasar `overlay.w18`, progres `colors.onAccent`; mode "lambat" `fixed.amberSoft`); lingkaran dalam 162 bg `colors.brand800`, foto 140×186 rata atas. Kartu langkah: `left/right:14, bottom:14`, bg `colors.sf`, radius 28, padding `8 16 14`; tiap langkah padding vertikal 10, gap 12, pemisah `colors.ln`; nomor 28 lingkaran bg `colors.s3`; selesai = bg `colors.ok` + `Check`; berjalan = spinner (border 3 `colors.s3`, sisi atas `colors.pr` berputar; mode lambat `colors.wr`); judul 13.5/700, sub 12 `colors.mut3`, `StatusPill` kanan. Baris info `inf`: bg `colors.s2`, radius 14, padding `9 11`, ikon `Info` 14 `colors.inf`, teks 11.5 `colors.mut`.
- **Tidak ada** tombol konfirmasi di layar ini (hanya "Batal" teks kecil bila perlu).

---

## A-17 · Layar sukses penuh dengan foto (dan varian hasil lain)

- **Mockup**: `mobile-karyawan.html M-10` (`.S-A.dm`: `.pimg`, `.ok`, `.tx`, `.pl`, `.ev`, `.ac`; varian `.w` menunggu review, `.i`), `M-11` gagal (`.dm-bad`, `.phc`, `.bdg`, `.lay`, `.att3`), `M-12` di luar area.
- **File**: MODIFY `C:\PROJECT\External\System HR\mobile\src\screens\AttendanceSuccessScreen.tsx` (sukses/review) dan `AttendanceFailedScreen.tsx` (gagal). Pakai `BrandSurface`/`gradients` dan `PopIn` dari `components/ui/Motion.tsx`.
- **Anatomi sukses** (atas→bawah): latar gradasi penuh (`success` hijau / `review` amber) + tekstur → foto cutout besar tengah, memudar di bawah → lencana ✓ bulat → judul → jam besar → pil keterangan → grid bukti 2×2 → tombol bawah.
- **Ukuran**: foto **212×280**, tengah, `top:30` (di bawah status bar), fade bawah (mask 70→97%, sama resep A-2); lencana: **54×54** lingkaran bg `fixed.onPrimary`, ikon `Check` 28 `fixed.successMid` (varian review: `Clock`, `fixed.warnMid`), cincin luar 10dp `overlay.w18`, tengah, menimpa dasar foto; judul "Absen masuk berhasil" 21/800 `heroText` tengah; jam `tp.successTime` `num` (detik 18, opacity .6); pil: `marginTop:8`, padding `6 12`, radius 999, bg `overlay.w18`, 12.5/700, ikon+teks ("Tepat waktu · 7 menit lebih awal"). Grid bukti: `left/right:16`, 2 kolom gap 8, tiap sel bg `overlay.w14`, radius **18**, padding `9 12`: label 10.5/600 opacity .8, nilai 13/700, keterangan 11 opacity .8 (Lokasi, Verifikasi wajah, Shift, Akurasi GPS). Tombol bawah: `left/right:14, bottom:14 (+insets.bottom)`, baris gap 8: `AppButton variant="white"` "Kembali ke Beranda" (flex 1) + `variant="glass" inline` "Klarifikasi".
- **Varian**: masuk berhasil (hijau); pulang (hijau; grid: Durasi kerja, Lembur terdeteksi, Lokasi, Verifikasi; tombol "Ajukan lembur 1 j 32 m"); di luar kantor / menunggu review (amber, ikon `Clock`, pil "Di luar kantor · menunggu review Management").
- **Gagal (`M-11`)**: **bukan** layar hijau/merah penuh. Latar `colors.bg`; kartu `BrandSurface variant="failed"` radius 30, `marginTop:62`, padding `64 18 16`, tengah; lingkaran foto 120 (`top:-56`, cincin 6dp `colors.bg`, bg `colors.s3`) dengan foto **hitam-putih** (RN tanpa filter: letakkan `View` `overlay.k28` + `opacity` di atas foto; VERIFIKASI tampilan); lencana ✕ 36×36 `fixed.dangerFill`, border 4 `colors.bg`; judul 20/800; keterangan 12.5; di bawah kartu daftar lapis verifikasi (`lay`): baris `[ikon 34 radius 12 · judul · skor/bar · StatusPill]` dengan ikon `ok` (`oks/ok`), gagal (`dgs/dg`), tidak berlaku (`s3/mut3`); bar skor tinggi 6 `colors.s3`, isi `colors.ok` atau `colors.dg`, penanda ambang garis 2 `colors.ink`. Tombol: "Coba lagi" `primary`, "Klarifikasi" `ghost`.
- **State**: sukses / review / gagal / dark (layar sukses & review sama; layar gagal memakai token). Animasi: lencana `PopIn` 0,9 dtk (lewati bila reduce motion). Aksesibilitas: judul `accessibilityRole="header"` dan hasil diumumkan (`accessibilityLiveRegion="polite"`).
- **Skeleton** (sukses):
```tsx
<View style={{ flex: 1 }}>
  <BrandSurface variant={review ? 'review' : 'success'} radius={0} style={StyleSheet.absoluteFill} contentStyle={{ flex: 1 }} />
  <View style={{ alignItems: 'center', paddingTop: insets.top + 30 }}>
    <CutoutPhoto uri={photoUrl} width={212} height={280} onError={onPhotoError} />
    <PopIn style={styles.badge}>{review ? <Clock size={28} color={fixed.warnMid} /> : <Check size={28} color={fixed.successMid} strokeWidth={3} />}</PopIn>
    <Text accessibilityRole="header" style={[tp.titleSm, { fontSize: 21, color: colors.heroText, marginTop: 14 }]}>{title}</Text>
    <Text style={[tp.successTime, num, { color: colors.heroText }]}>{hhmm}<Text style={{ fontSize: 18, opacity: 0.6 }}>:{ss}</Text></Text>
    <View style={styles.pill}><Check size={14} color={colors.heroText} /><Text style={[tp.chip, { color: colors.heroText }]}>{statusText}</Text></View>
  </View>
  {/* grid bukti + tombol bawah */}
</View>
```
`CutoutPhoto` dipakai bersama HeroCard: pindahkan ke BARU `components/home/CutoutPhoto.tsx` dengan props `{ uri, width, height, onError }` dan impor di kedua tempat.

---

## A-18 · Header login (`.dm-lg`)

- **Mockup**: `mobile-karyawan.html M-02` (semua HP), kelas `.dm-lg`, `.dm-lg .rg`, `.dm-lgo`, `.dm-lgb`, `.dm-lgs`, `.dm-al`, `.foot`, `.rowx`, `.mfld`; `mobile-profil.html P-10` (lupa kata sandi memakai pola yang sama).
- **File**: MODIFY `C:\PROJECT\External\System HR\mobile\src\screens\LoginScreen.tsx` (+ `ForgotPasswordScreen.tsx` memakai komponen yang sama). BARU `C:\PROJECT\External\System HR\mobile\src\components\ui\LoginHero.tsx` dan BARU `C:\PROJECT\External\System HR\mobile\src\components\ui\ProductMark.tsx` (glyph dua lingkaran + nama produk; **satu-satunya** sumber nama/logo produk; saat ini teks "HRMS").
- **Anatomi**: header gradasi (atas, melengkung bawah) → kartu form mengambang menimpa header → catatan versi.
  - Header: `BrandSurface variant="hero" rings="login"`, tinggi **330**, sudut bawah radius **38** (`contentStyle` `borderBottomLeftRadius/RightRadius:38`, atas 0), padding `top: insets.top + 18; horizontal:22`. Isi: kotak logo 38×38 radius 13 bg `fixed.onPrimary` berisi glyph `colors.brand700`; judul `Masuk ke\nHRMS` 25/800 `letterSpacing -0.75` `lineHeight 29` `colors.heroText`, `marginTop:16`; keterangan 12.5 opacity .82 `maxWidth:190`, `marginTop:6` ("Absen dan pengajuan karyawan").
  - Kartu form: `position:absolute; left:16; right:16; top:244`, bg `colors.sf`, border 1 `colors.ln`, radius **26**, padding 16, gap 11, bayangan `0 24px 40px -22px` (RN: `shadowColor '#000'`, offset `{0,24}`, opacity .35, radius 20, elevation 12). Isi: (opsional) alert galat → `TextField` Kode perusahaan (hanya untuk login NIK) → `TextField` Email/NIK → `TextField` Kata sandi (aksi mata) → baris "Ingat saya" (kotak 18 radius 6 bg `colors.pr`, ikon `Check` putih) + link "Lupa kata sandi?" (`colors.pr`, kanan) → `AppButton` "Masuk" (primary, 52).
  - Catatan bawah: tengah, 11.5 `colors.mut3`, `paddingTop:6`: "Versi 2.5.0 (412) · Bahasa Indonesia" dan "Butuh akun? Hubungi HRD perusahaan." (versi dari `expo-constants`/`package`, **bukan** teks beku).
  - Varian ringkas saat keyboard terbuka (`.dm-lgs`): header tinggi **100**, sudut bawah 24, `padding top insets.top + 6, horizontal 18`, baris logo 30×30 radius 10 + judul 16/800 satu baris "Masuk ke HRMS"; kartu form `top:104`. Ganti dengan animasi 180 ms (lewati bila reduce motion).
  - Alert galat (`.dm-al`): bg `colors.dgs`, teks `colors.dg`, radius 16, padding `10 12`, 12.5, ikon `CircleAlert` 18; judul "Gagal masuk" 13/700; pesan **generik** ("Email/NIK atau kata sandi tidak sesuai."); formulir tetap terisi.
- **State**: default / galat 401 / loading (tombol `loading`, field `disabled`) / terkunci (alert `warn`) / varian pengguna kembali (lihat bawah) / gelap (header sama persis; kartu & field lewat token).
- **Varian "pengguna kembali"** (`M-02` HP ke-3): sidik jari + "Pakai kata sandi". VERIFIKASI: ini menampilkan nama dan perusahaan yang diingat **di perangkat**. Aturan produk: layar pra-login netral dan **tanpa data**. Tampilkan varian ini **hanya** bila ada akun tersimpan di perangkat itu **dan** biometrik diaktifkan; selain itu pakai layar netral. Tanyakan pemilik bila ragu.
- **Dilarang di login**: foto karyawan, jam, nama/perusahaan (kecuali varian di atas), angka, status, daftar fitur, logo PTI, domain pti.co.id.
- **Skeleton**:
```tsx
export function LoginHero({ compact }: { compact?: boolean }) {
  const insets = useSafeAreaInsets(); const { colors } = useTheme();
  return (
    <BrandSurface variant="hero" rings="login" radius={0}
      style={{ position: 'absolute', left: 0, right: 0, top: 0, height: compact ? 100 : 330 }}
      contentStyle={{ flex: 1, borderBottomLeftRadius: compact ? 24 : 38, borderBottomRightRadius: compact ? 24 : 38, paddingTop: insets.top + (compact ? 6 : 18), paddingHorizontal: compact ? 18 : 22 }}>
      <ProductMark size={compact ? 30 : 38} />
      {compact ? null : (<>
        <Text style={[tp.title, { fontSize: 25, lineHeight: 29, letterSpacing: -0.75, color: colors.heroText, marginTop: 16 }]}>{'Masuk ke\nHRMS'}</Text>
        <Text style={[tp.meta, { fontSize: 12.5, color: colors.heroSoft, marginTop: 6, maxWidth: 190 }]}>{tx('Absen dan pengajuan karyawan', 'Attendance and requests')}</Text></>)}
    </BrandSurface>
  );
}
```
(`BrandSurface` menerima `radius={0}` lalu `contentStyle` menimpa sudut; wadah luar `borderRadius:0`.)

---

## A-19 · Ringkasan file mobile

| Aksi | Path (di `C:\PROJECT\External\System HR\mobile\`) |
|---|---|
| MODIFY (tulis ulang isi) | `src/theme.ts` (01 §6), `src/navigation/CustomTabBar.tsx`, `src/components/home/HeroCard.tsx`, `src/components/home/HomeHeader.tsx`, `src/components/ui/StatusPill.tsx`, `AppButton.tsx`, `TextField.tsx`, `FieldError.tsx`, `Segmented.tsx`, `Chip.tsx`, `ScreenHeader.tsx`, `TierStepper.tsx`, `LoadErrorCard.tsx`, `SyncErrorNotice.tsx`, `Card.tsx`, `ListRow.tsx`, `IconTile.tsx`, `src/components/FaceGuideOverlay.tsx`, `FaceCameraCard.tsx`, `src/screens/AttendanceScanScreen.tsx`, `AttendanceSuccessScreen.tsx`, `AttendanceFailedScreen.tsx`, `LoginScreen.tsx`, `HomeScreen.tsx`, `App.tsx` |
| BARU | `src/components/ui/BrandSurface.tsx`, `BottomSheet.tsx`, `Toast.tsx`, `EmptyState.tsx`, `LoginHero.tsx`, `ProductMark.tsx`; `src/components/home/WeekStrip.tsx`, `BentoTiles.tsx`, `AnnounceCard.tsx`, `HeroCompactBar.tsx`, `CutoutPhoto.tsx`, `deriveHero.ts`, `deriveHero.test.ts`; `src/components/attendance/LivenessDock.tsx` |
| JANGAN diubah | `src/context/ThemeContext.tsx`, `src/fontSetup.ts`, `src/services/brandFont.ts`, logika `useAbsenAction.ts`, `services/*` (kecuali yang disebut), semua endpoint/API |

Gate mobile sebelum commit: `npm run typecheck; npm run lint; npx vitest run; npx jest --ci`. Tes snapshot yang gagal karena warna/ukuran berubah: perbarui snapshot hanya setelah mencocokkan visual dengan mockup (Terang + Gelap).

---

# BAGIAN B · WEB (Laravel Blade + Tailwind 4)

Konteks: web memakai **kelas CSS global** (`clean-ui.css`, `app.css`) dan hanya 3 komponen Blade (`components/sidebar.blade.php`, `command-palette.blade.php`, `sparkline.blade.php`). Strategi: (1) **restyle kelas yang sudah ada** supaya ratusan halaman ikut berubah tanpa mengedit markup; (2) tambah **komponen Blade anonim BARU** di `web/resources/views/components/ui/` (dipanggil `<x-ui.nama>`) untuk halaman baru/yang disentuh.

Semua CSS di bawah **ditambahkan di AKHIR** `C:\PROJECT\External\System HR\web\resources\css\clean-ui.css` di bawah komentar `/* ===== Redesign v2 ===== */`, sehingga menimpa aturan lama dengan selektor yang sama. Aturan lama jangan dihapus dulu (dibersihkan di fase akhir). Nilai hanya lewat token 01 §8.

Ikon: sprite SVG di `layouts/app.blade.php` (`<symbol id="i-…">`). Pemetaan nama ikon mockup (`hr.js`) → id sprite web:

| Mockup (`hr.js`) | Sprite web | | Mockup | Sprite web |
|---|---|---|---|---|
| home | `i-home` | | chevR | `i-cr` |
| inbox | `i-inbox` | | chevL | `i-cl` |
| users | `i-users` | | chevD | `i-cd` |
| user | `i-user` | | chevUD | `i-ud` |
| clock | `i-clock` | | gear | `i-set` |
| cal | `i-cal` | | building | `i-build` |
| wallet | `i-wallet` | | help | `i-help` |
| receipt | `i-receipt` | | bell | `i-bell` |
| mega | `i-mega` | | search | `i-search` |
| face | `i-face` | | plus | `i-plus` |
| pie | `i-pie` | | check / x | `i-check` / `i-x` |
| lock | `i-lock` | | moon / sun | `i-moon` / `i-sun` |
| mail / phone | `i-mail` / `i-phone` | | eye / eyeOff | `i-eye` / `i-eye-off` |
| send | `i-send` | | grid | `i-grid` |
| shield | `i-shield` | | file | `i-file` |
| edit | `i-edit` | | download | `i-download` |
| alert / info | `i-alert` / `i-info` | | userPlus | `i-uplus` |

**Belum ada di sprite → TAMBAHKAN** ke `layouts/app.blade.php` (di dalam `<svg … style="display:none">` yang memuat `<symbol>`): `folder, chart, key, plane, moonClock, layers, plug, activity, package, shieldCheck, translate, moreV, history, calCheck, fileText, tree, trend, alertC, refresh, minus`. Cara: buka `C:\PROJECT\External\System HR\ui-redesign-audit\final\assets\hr.js`, ambil isi objek `I` untuk tiap nama, bungkus `<symbol id="i-NAMA" viewBox="0 0 24 24">ISI</symbol>`. Contoh: `<symbol id="i-folder" viewBox="0 0 24 24"><path d="M4 20h16a2 2 0 0 0 2-2V8a2 2 0 0 0-2-2h-7.93a2 2 0 0 1-1.66-.9l-.82-1.2A2 2 0 0 0 7.93 3H4a2 2 0 0 0-2 2v13c0 1.1.9 2 2 2z"/></symbol>`. VERIFIKASI: sprite web `i-log` (dipakai audit) dan `i-brief` mungkin setara `history`/`briefcase`; jangan dihapus, hanya tambahkan.

## B-1 · App shell (sidebar + topbar)

- **Mockup**: `web-management.html` semua frame (`.web`), dibangun `assets/hr.js` `buildSide()`/`buildBar()`; CSS `hr.css` `.web`, `.side`, `.side .prod`, `.side .org`, `.side .find`, `.side .grp`, `.side a.nv`, `.side .sub`, `.side .me`, `.bar`, `.crumb`, `.ibtn`, `.content`.
- **File**:
  - MODIFY `C:\PROJECT\External\System HR\web\resources\views\layouts\app.blade.php` (tidak mengubah logika; hanya markup topbar & kelas).
  - MODIFY `C:\PROJECT\External\System HR\web\resources\views\components\sidebar.blade.php` (hanya bagian HTML di bawah `<aside class="sidebar" …>`; **bagian `@php` (izin/badge) dan kondisi `@if` per role TIDAK diubah**).
  - MODIFY `C:\PROJECT\External\System HR\web\resources\css\clean-ui.css` (CSS di bawah).
  - BARU `C:\PROJECT\External\System HR\web\resources\views\components\product-mark.blade.php` (glyph + nama produk; satu sumber).
- **Anatomi sidebar** (atas→bawah): baris produk "HRMS" → blok perusahaan (tenant) → kotak cari (`Ctrl K`, memicu `command-palette`) → grup menu (`ngroup` + `ni`) dengan submenu → blok akun di dasar.
- **Ukuran**:
  - Grid `.app`: `grid-template-columns:264px 1fr`; latar halaman `var(--bg)`.
  - Sidebar mengambang: `margin:12px 0 12px 12px`, tinggi `calc(100vh - 24px)`, `position:sticky; top:12px`, radius `var(--r-xl)` (24), bg `var(--side)`, border `1px solid var(--ln)`, bayangan `var(--shadow)`, padding `16px 12px`, gap 2.
  - Baris produk `.prod`: padding `2px 6px 10px`, gap 8, 14/800; logo 26×26 radius 8 bg `var(--brand-500)` putih, glyph dua lingkaran 16.
  - Blok tenant `.ws`: padding `4px 6px 12px`, gap 10; logo 36×36 radius 11 (gambar logo tenant bila ada, selain itu inisial putih di atas **`var(--pr)`** — tidak ada warna per tenant) 12.5/800; nama 13.5/700 `var(--ink)`, sub 11.5 `var(--fnt)`; ikon `i-ud` hanya bila akun punya >1 perusahaan (saat ini **sembunyikan**).
  - Kotak cari `.sbtn`: tinggi 34, bg `var(--sf2)`, radius 10, border 0, padding `8px 10px`, 12.5 `var(--fnt)`, `kbd` kanan.
  - Grup `.ngroup`: 10.5/700 kapital, `letter-spacing:.08em`, `var(--fnt)`, padding `12px 10px 4px`.
  - Item `.ni`: tinggi 34, padding `7px 10px`, radius 10, 13.5/500, warna `var(--side-text)`, ikon 18. Hover bg `var(--sf2)`. **Aktif**: bg `var(--side-active-bg)`, teks+ikon `var(--side-active)`, bobot 700 (menggantikan gaya "kartu putih bergaris"). Badge `.cnt`: bg `var(--pr)`, teks putih 10.5/700, padding `1px 7px`, radius 999; badge netral: bg `var(--mt)`, teks `var(--mut)`.
  - Submenu `.nsub`: `margin:0 0 4px 28px`, border-kiri 1px `var(--ln)`, padding-kiri 8; tautan 12.5 `var(--mut)`, padding `5px 8px`, radius 8; aktif: `var(--pr)`, 700, bg `var(--prs)`.
  - Blok akun `.sidebot`/`.me`: `margin-top:auto`, padding 10, radius 14, bg `var(--sf2)`, avatar 32, nama 13/700, peran 11.5 `var(--fnt)`; role Taiwan: tag `Baca saja` (10/700, padding `2px 6px`, radius 5, bg `var(--ins)`, teks `var(--in)`).
  - Topbar `.topbar`: tinggi auto, `padding:16px 28px 10px`, bg `color-mix(in srgb, var(--bg) 85%, transparent)` + `backdrop-filter: blur(12px)`, **tanpa** garis bawah; sticky. Isi: remah roti `.crumb` (13 `var(--fnt)`, chevron `i-cr` 14, halaman aktif `b` 700 `var(--ink)`) → `.sp` (flex:1) → [Taiwan: tombol bahasa `ID · EN`] [Super Admin: filter "Semua tenant"] → tombol bantuan → lonceng (dengan titik) → tombol buat (`btn` + ikon plus). **Cari**: di sidebar (`.sbtn`); di topbar tambahkan tombol ikon `i-search` (`.ibtn`) yang **hanya tampil** saat sidebar diciutkan / lebar <860px, membuka `command-palette` yang sama.
  - `.ibtn`: 38×38 lingkaran, bg `var(--sf)`, border `1px solid var(--ln)`, warna `var(--mut)`; titik notifikasi 8×8 `var(--pr)`, border 2 `var(--sf)`, `top:8; right:9`.
  - Konten `.page`: padding `6px 28px 28px` (atas 6), `max-width:1360px`.
- **Menu per role** (struktur & label dari `hr.js` `NAV`; **izin/kondisi di `sidebar.blade.php` tetap yang berlaku**; hanya urutan/grup/ikon dirapikan):

| Role mockup → role nyata | Grup → item (ikon) |
|---|---|
| `super_admin` → `super_admin` | (tanpa judul) Dashboard Platform (`grid`) · **Tenant**: Perusahaan & Klien (`building`), Paket & Kuota (`layers`) · **Akses & keamanan**: Pengguna (`users`), Peran & Izin (`key`), Audit Trail (`history`) · **Sistem**: Integrasi & API (`plug`), Status Layanan (`activity`), Pengaturan (`gear`), Bantuan (`help`) |
| `company_admin` → `company_admin` | Beranda (`home`), Inbox (`inbox`, badge) · **SDM**: Karyawan (`users`; sub: Daftar karyawan, Departemen, Posisi & jabatan, Karyawan keluar), Pengguna & akses (`key`), Registrasi wajah (`face`, badge) · **Waktu**: Absensi (`clock`; sub: Kehadiran harian, Matriks bulanan, Rekap bulanan, Evaluasi keterlambatan), Jadwal kerja (`cal`), Cuti & izin (`plane`, badge), Lembur (`moonClock`, badge) · **Keuangan**: Payroll (`wallet`), Reimburse (`receipt`, badge) · **Perusahaan**: Pengumuman (`mega`), Dokumen (`folder`), Laporan (`chart`), Audit log (`history`) · **Sistem**: Pengaturan (`gear`) |
| `management` → pengguna yang `isManagement` di `sidebar.blade.php` (`ceo`, dan GM = `manager_hrd`/pengguna dengan `isGeneralManager()`) | sama dengan `company_admin` **tanpa** "Pengguna & akses" |
| `taiwan` → `taiwan_account` | Beranda (`home`), Pengajuan ke pusat (`package`, badge) · **Pantauan**: Karyawan, Absensi, Cuti & izin, Lembur · **Keuangan**: Payroll, Reimburse · **Laporan**: Laporan, Dokumen · **Akun**: Akun & bahasa (`gear`). Banner "Mode baca saja" di atas konten. |
| `employee` → `employee` | Akun saya (`user`), Keamanan & 2FA (`shieldCheck`), Aplikasi mobile (`phone`) (tanpa cari, tanpa bantuan) |

- **State**: item hover/aktif/fokus (`:focus-visible` outline 2px `var(--pr)`, offset 2); sidebar ciut (`.mini`, 68px): sembunyikan teks, tampilkan ikon + `cntdot`; mobile <860px: sidebar menjadi off-canvas (logika sudah ada: `mobileMenuBtn`, `sidebar-backdrop`); gelap lewat token.
- **Skeleton HTML** (bagian atas sidebar, ganti blok `<a class="ws">…`):
```blade
<aside class="sidebar" id="appSidebar" aria-label="{{ __('Navigasi Utama') }}">
    <x-product-mark class="prod" />
    <a class="ws" href="{{ route('dashboard') }}">
        <span class="logo">
            @if ($tenantLogoUrl ?? null)<img src="{{ $tenantLogoUrl }}" alt="">@else<b>{{ $tenantInitials }}</b>@endif
        </span>
        <div class="grow">
            <b class="trunc">{{ $isSuperAdmin ? __('Platform SaaS') : __('common.company_name') }}</b>
            <small class="trunc">{{ $isSuperAdmin ? __('Penyedia platform') : $roleLabel }}</small>
        </div>
    </a>
    <button class="sbtn" data-cmd id="globalSearchBtn" type="button">… (tetap)</button>
    <nav class="nav"> … (tetap) </nav>
</aside>
```
`product-mark.blade.php`:
```blade
<div {{ $attributes->merge(['class' => 'product-mark']) }}>
    <i><svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.4"><circle cx="9" cy="12" r="5"/><circle cx="15" cy="12" r="5"/></svg></i>HRMS
</div>
```
`$tenantInitials` = 2 huruf pertama nama perusahaan huruf besar (hitung di `@php` atas sidebar: `str($companyName)->substr(0,2)->upper()`). Nama produk "HRMS" jangan ditulis di tempat lain; kelak ganti di sini saja.
- **CSS (tambahkan)**:
```css
/* ===== Redesign v2 ===== */
.app{grid-template-columns:264px 1fr}
.sidebar{background:var(--side);border:1px solid var(--ln);border-radius:var(--r-xl);box-shadow:var(--shadow);margin:12px 0 12px 12px;height:calc(100vh - 24px);top:12px;padding:16px 12px;width:auto}
.product-mark,.sidebar .prod{display:flex;align-items:center;gap:8px;padding:2px 6px 10px;font-weight:800;font-size:14px;letter-spacing:-.01em;color:var(--ink)}
.product-mark i{width:26px;height:26px;border-radius:8px;background:var(--brand-500);color:#fff;display:grid;place-items:center;font-style:normal}
.ws{padding:4px 6px 12px;gap:10px;margin-bottom:0}
.ws .logo{width:36px;height:36px;border-radius:11px;background:var(--pr);color:#fff;border:0;font-weight:800;font-size:12.5px;letter-spacing:-.02em}
.ws .logo img{width:100%;height:100%;object-fit:cover;border-radius:11px}
.ws b{font-size:13.5px;font-weight:700;color:var(--ink)}.ws small{font-size:11.5px;color:var(--fnt)}
.sbtn{height:34px;background:var(--sf2);border:0;border-radius:10px;box-shadow:none;color:var(--fnt);font-size:12.5px;margin:0 0 6px}
.ngroup{font-size:10.5px;font-weight:700;text-transform:uppercase;letter-spacing:.08em;color:var(--fnt);padding:12px 10px 4px}
.ni{height:34px;border-radius:10px;font-size:13.5px;font-weight:500;color:var(--side-text)}
.ni .ic{color:inherit}
.ni:hover{background:var(--sf2);color:var(--side-text)}
.ni.on{background:var(--side-active-bg);color:var(--side-active);font-weight:700;box-shadow:none}
.ni.on .ic{color:var(--side-active)}
.ni .cnt{background:var(--pr);color:#fff;font-size:10.5px;font-weight:700;line-height:18px;padding:0 7px;border-radius:999px}
.nsub{margin:0 0 4px 28px;padding-left:8px;border-left:1px solid var(--ln)}
.nsub a{height:auto;padding:5px 8px;border-radius:8px;font-size:12.5px;color:var(--mut)}
.nsub a.on{color:var(--pr);font-weight:700;background:var(--prs)}
.me{background:var(--sf2);border-radius:14px;padding:10px;margin-top:auto}
.topbar{height:auto;min-height:0;padding:16px 28px 10px;border-bottom:0;background:color-mix(in srgb,var(--bg) 85%,transparent)}
.crumb{font-size:13px;color:var(--fnt)}.crumb b{color:var(--ink);font-weight:700}
.ib{width:38px;height:38px;border-radius:50%;background:var(--sf);border:1px solid var(--ln);color:var(--mut)}
.ib .badge{top:8px;right:9px;width:8px;height:8px;background:var(--pr);border:2px solid var(--sf)}
.page{padding:6px 28px 28px}
```
WAJIB (lalu cek visual): di `layouts/app.blade.php` bagian `<style>` hapus aturan lama karena sidebar kini mengambang; hapus baris `.topbar::before { right: calc(100% - 1px); width: 251px; }` dan `.topbar { … min-height: 68px; background: var(--surface); }` (ganti sesuai CSS di atas). Cek perilaku `.mini` (ciut) dan off-canvas mobile setelah ubah `margin/height`.

## B-2 · Header halaman

- **Mockup**: `hr.css .ph`, `.ph h3`, `.ph p`, `.acts`, `.back` (semua halaman web).
- **File**: BARU `web/resources/views/components/ui/page-header.blade.php`; MODIFY CSS `.mh` (kelas lama) agar tampil sama.
- **Anatomi**: (opsional tautan kembali) → baris: [judul h1 + subjudul] … [aksi di kanan].
- **Ukuran**: baris `display:flex; align-items:flex-end; justify-content:space-between; gap:16px; margin-bottom:16px; flex-wrap:wrap`. Judul **24px/800**, `letter-spacing:-.025em`, `line-height:1.15`. Subjudul 13.5 `var(--mut)` `margin-top:4px`. Aksi gap 8, tombol (B-6). Kembali: 12.5/600 `var(--fnt)`, `margin-bottom:6px`, ikon `i-cl` 14.
- **State**: tanpa aksi; aksi banyak membungkus (`flex-wrap`); <700px: judul 20px, aksi di bawah.
- **Atribut Blade**: `title` (wajib), `subtitle`, `back` (URL), slot `actions`.
- **Skeleton**:
```blade
@props(['title', 'subtitle' => null, 'back' => null])
<div {{ $attributes->merge(['class' => 'mh']) }}>
    <div>
        @if ($back)<a class="back" href="{{ $back }}"><svg class="ic sm"><use href="#i-cl"/></svg>{{ __('Kembali') }}</a>@endif
        <h1>{{ $title }}</h1>
        @if ($subtitle)<p>{{ $subtitle }}</p>@endif
    </div>
    @isset($actions)<div class="act">{{ $actions }}</div>@endisset
</div>
```
CSS: `.mh{align-items:flex-end;gap:16px;margin-bottom:16px}.mh h1{font-size:24px;font-weight:800;letter-spacing:-.025em;line-height:1.15}.mh p{color:var(--mut);margin-top:4px;font-size:13.5px}.back{display:inline-flex;align-items:center;gap:6px;font-size:12.5px;font-weight:600;color:var(--fnt);margin-bottom:6px}`.

## B-3 · Kartu

- **Mockup**: `hr.css .card`, `.card.p0`, `.card.flat`, `.card .ch`, `.card-h`, `.card-f`, `.accent`; KPI `.kpi`.
- **File**: MODIFY CSS `.card`; BARU `components/ui/card.blade.php`.
- **Ukuran**: bg `var(--sf)`, border `1px solid var(--ln)`, radius `var(--r-lg)` (18), `box-shadow:var(--shadow)`, padding 18, `min-width:0`. `.p0` padding 0 (isi dibatasi header/footer sendiri). `.flat` tanpa bayangan. Header `.ch`: baris gap 8, `margin-bottom:12px`, judul 14.5/700 `letter-spacing:-.01em`, sisi kanan 12/600 `var(--fnt)`. Header `card-h`: padding `14px 18px`, border-bawah. Footer `card-f`: padding `12px 18px`, border-atas, 12.5 `var(--fnt)`. Kartu aksen gelap `.accent`: radius 18, padding 18, teks putih, `background:linear-gradient(140deg,var(--brand-800),var(--brand-700))`.
- **State**: hover tidak berubah (kartu statis); kartu yang bisa diklik: `a.card:hover{border-color:var(--ln2)}`; loading: isi skeleton (B-12); kosong: `empty` (B-11); gelap: bayangan hilang, border tetap.
- **Props**: `title`, `flush` (p0), `flat`; slot `actions`, `footer`.
- **Skeleton**:
```blade
@props(['title' => null, 'flush' => false, 'flat' => false])
<section {{ $attributes->class(['card', 'p0' => $flush, 'flat' => $flat]) }}>
    @if ($title || isset($actions))
        <div class="{{ $flush ? 'card-h' : 'ch' }}"><h4>{{ $title }}</h4>@isset($actions)<div class="r">{{ $actions }}</div>@endisset</div>
    @endif
    {{ $slot }}
    @isset($footer)<div class="card-f">{{ $footer }}</div>@endisset
</section>
```
CSS:
```css
.card{background:var(--sf);border:1px solid var(--ln);border-radius:var(--r-lg);box-shadow:var(--shadow);padding:18px;min-width:0}
.card.p0{padding:0}.card.flat{box-shadow:none}
.card .ch{display:flex;align-items:center;gap:8px;margin-bottom:12px;flex-wrap:wrap;padding:0}
.card .ch h4{font-size:14.5px;font-weight:700;letter-spacing:-.01em}
.card .ch .r{margin-left:auto;font-size:12px;color:var(--fnt);font-weight:600;display:flex;gap:8px;align-items:center}
.card-h{display:flex;align-items:center;gap:8px;padding:14px 18px;border-bottom:1px solid var(--ln);margin:0;font-size:14.5px;font-weight:700}
.card-f{display:flex;align-items:center;gap:8px;padding:12px 18px;border-top:1px solid var(--ln);font-size:12.5px;color:var(--fnt)}
.accent{border-radius:var(--r-lg);padding:18px;color:#fff;background:linear-gradient(140deg,var(--brand-800),var(--brand-700));position:relative;overflow:hidden}
```
**Tile KPI / bento** (BARU kelas `.kpi`): 
```css
.kpis{display:grid;grid-template-columns:repeat(4,1fr);gap:14px;margin-bottom:14px}
.kpi{background:var(--sf);border:1px solid var(--ln);border-radius:var(--r-lg);padding:16px 18px;box-shadow:var(--shadow);display:flex;flex-direction:column;gap:10px;min-width:0}
.kpi.t1{background:var(--tile1);border-color:transparent}.kpi.t2{background:var(--tile2);border-color:transparent}.kpi.t3{background:var(--tile3);border-color:transparent}.kpi.t4{background:var(--tile4);border-color:transparent}
.kpi .h{display:flex;align-items:center;justify-content:space-between;color:var(--mut);font-size:12.5px;font-weight:600;gap:8px}
.kpi .ic-b{width:30px;height:30px;border-radius:10px;display:grid;place-items:center;background:rgba(255,255,255,.7);color:var(--mut);flex:none}
:root[data-theme=dark] .kpi .ic-b{background:var(--sf2)}
.kpi .v{font-size:28px;font-weight:800;letter-spacing:-.03em;line-height:1;font-variant-numeric:tabular-nums}
.kpi .f{display:flex;align-items:center;gap:8px;font-size:12px;color:var(--mut);flex-wrap:wrap}
.trend{font-weight:700;font-size:11.5px;padding:2px 7px;border-radius:999px}
.trend.up{background:var(--oks);color:var(--ok)}.trend.dn{background:var(--wrs);color:var(--wr)}.trend.bad{background:var(--dgs);color:var(--dg)}
.prog{height:6px;border-radius:99px;background:var(--mt);overflow:hidden;flex:1;min-width:40px}.prog i{display:block;height:100%;border-radius:99px;background:var(--ok)}
```
Catatan: kelas ikon di KPI memakai `.ic-b` (bukan `.ic`) agar tidak bentrok dengan kelas `.ic` ikon SVG (`clean-ui.css`). Blade `<x-ui.kpi tone="t1" label="Hadir" :value="182" suffix="/196" icon="check">` memakai markup ini.

## B-4 · Tabel data (sticky header, filter, angka tabular)

- **Mockup**: `web-management.html W-SDM-06 Daftar karyawan` dan `W-SDM-03 Inbox`; CSS `hr.css .tbl`, `.toolbar`, `.search`, `.fbtn`, `.pills`, `.bulk`, `.pager`, `.cbx`, `.matrix`.
- **File**: MODIFY CSS `.tbl`, `.toolbar`, `.tsearch`, `.chip`, `.pg`, `.bulk`, `.cbx`; BARU `components/ui/data-table.blade.php`.
- **Anatomi**: kartu `p0` → toolbar (cari pil + filter + segmented + aksi kanan) → (opsional bilah massal) → wadah tabel dapat digulir → footer (info jumlah + pager).
- **Ukuran**:
  - Toolbar: padding `12px 14px`, border-bawah, gap 8, wrap. Cari `.tsearch`: pil (radius 999), tinggi 34, `min-width:240px`, bg `var(--sf)`, border `1px solid var(--ln)`, 13px, ikon `i-search` 14. Filter `.chip`/`.fbtn`: pil, padding `7px 11px`, 12.5/600, bg `var(--sf)`, border `var(--ln)`, `var(--mut)`; aktif: bg `var(--inv)`, teks `var(--on-inv)`, border `var(--inv)`; "tambah filter": border putus-putus. Segmented `.seg/.pills`: bg `var(--sf2)`, radius 999, padding 3; aktif bg `var(--sf)` bayangan `0 1px 3px rgba(0,0,0,.08)`.
  - Tabel `.tbl`: `border-collapse:separate; border-spacing:0`, 13px. `th`: **sticky** `top:0`, bg `var(--sf2)`, `var(--fnt)`, **11px/700 kapital**, `letter-spacing:.05em`, padding `10px 14px`, border-bawah, `white-space:nowrap`, `z-index:2`. `td`: padding `11px 14px`, border-bawah `var(--ln)`, `vertical-align:middle`. Baris terakhir tanpa border. Hover: `td` bg `var(--sf2)`. Terpilih: `td` bg `var(--prs)`. Kolom angka: kelas `.r` (rata kanan) **+** `.num`. Sel dua baris: `td small{display:block;font-size:11.5px;color:var(--fnt)}`. Padat: `.tbl.dense td{padding:8px 12px}`.
  - Wadah gulir `.tbl-wrap{overflow:auto;max-height:calc(100vh - 320px)}` supaya header lengket bekerja (header lengket butuh wadah dengan tinggi terbatas).
  - Checkbox `.cbx`: 16×16, radius 5, border `1.5px solid var(--ln2)`; aktif bg `var(--pr)`, tanda centang putih.
  - Bilah massal `.bulk`: bg `var(--inv)`, teks `var(--on-inv)`, radius 14, padding `8px 10px 8px 16px`, 13/600; muncul bila ada baris terpilih (posisi `fixed` bawah-tengah seperti kode lama).
  - Pager `.pg`: min 30×30, radius 8, 12.5/600; aktif bg `var(--inv)` teks `var(--on-inv)`.
- **State**: loading = baris skeleton (B-12); kosong = `empty` di dalam kartu (B-11); error = `note.dg`/`alert` di atas tabel + tombol "Coba lagi"; baris dapat diklik: kursor pointer + fokus `:focus-visible`; baris status dalam sel memakai `x-ui.status` (B-5); sel bermasalah: kelas `.cellbad{background:var(--dgs)}` (merah-bata) / `.cellwarn{background:var(--wrs)}` dengan teks + ikon, bukan warna saja.
- **Atribut Blade `x-ui.data-table`**: slot `toolbar`, `head` (isi `<tr>`), default (isi `<tbody>`), `footer`; atribut `dense` (bool), `maxHeight` (default `calc(100vh - 320px)`).
- **Skeleton**:
```blade
@props(['dense' => false, 'maxHeight' => 'calc(100vh - 320px)'])
<x-ui.card flush>
    @isset($toolbar)<div class="toolbar">{{ $toolbar }}</div>@endisset
    <div class="tbl-wrap" style="max-height: {{ $maxHeight }}">
        <table @class(['tbl', 'dense' => $dense])>
            <thead>{{ $head }}</thead>
            <tbody>{{ $slot }}</tbody>
        </table>
    </div>
    @isset($footer)<div class="card-f">{{ $footer }}</div>@endisset
</x-ui.card>
```
CSS:
```css
.tbl-wrap{overflow:auto}
table.tbl{border-collapse:separate;border-spacing:0;font-size:13px}
.tbl th{position:sticky;top:0;z-index:2;background:var(--sf2);color:var(--fnt);font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.05em;padding:10px 14px;border-bottom:1px solid var(--ln)}
.tbl td{padding:11px 14px;border-bottom:1px solid var(--ln);vertical-align:middle}
.tbl tbody tr:hover td{background:var(--sf2)}
.tbl tr.sel td{background:var(--prs)}
.tbl .r,.tbl th.r{text-align:right;font-variant-numeric:tabular-nums}
.tbl.dense td,.tbl.dense th{padding:8px 12px}
.cbx{width:16px;height:16px;border-radius:5px;border:1.5px solid var(--ln2);background:var(--sf)}
.cbx.on{background:var(--pr);border-color:var(--pr);color:#fff}
.toolbar{padding:12px 14px;border-bottom:1px solid var(--ln);gap:8px}
.tsearch{border-radius:999px;height:34px;border:1px solid var(--ln);background:var(--sf)}
.chip{border-radius:999px;height:auto;padding:7px 11px;font-weight:600;color:var(--mut);background:var(--sf);border:1px solid var(--ln)}
.chip.on{background:var(--inv)!important;border-color:var(--inv)!important;color:var(--on-inv)!important}
.pg{min-width:30px;height:30px;border-radius:8px;font-weight:600}.pg.on{background:var(--inv);color:var(--on-inv)}
.bulk{background:var(--inv);color:var(--on-inv);border-radius:14px;padding:8px 10px 8px 16px;font-weight:600}
```
Catatan: pada `.tbl` lama, `td` memakai `white-space:nowrap` dan `tbody tr{cursor:pointer}`; pertahankan hanya bila baris memang dapat diklik. Header lengket tidak bekerja jika leluhur `.card` memiliki `overflow:hidden`; gunakan `.tbl-wrap` sebagai wadah gulir.

## B-5 · Status pill (ikon + teks)

- **Mockup**: `hr.css .st` (`.ok .warn .info .dg .n .br .vi`, `.dot`).
- **File**: MODIFY CSS `.pill` (alias) + tambah `.st`; BARU `components/ui/status.blade.php`.
- **Ukuran**: `inline-flex; align-items:center; gap:5px; font-size:11.5px; font-weight:700; padding:3px 9px; border-radius:999px; line-height:1.3; white-space:nowrap`. Ikon 12×12, `stroke-width:2.4`. Warna: `ok`→`--oks/--ok`; `warn`→`--wrs/--wr`; `info`→`--ins/--in`; `dg`→`--dgs/--dg`; `n`→`--nts/--nt`; `br`→`--prs/--prd`; `vi`→`--vis/--vi`. Varian `.dot` (titik 6×6 menggantikan ikon) **hanya** bila teks sudah jelas (mis. "Online").
- **Aturan**: ikon wajib (kecuali `.dot` + teks). Pemetaan status: Menunggu = `warn`+`i-clock`; Disetujui/Hadir = `ok`+`i-check`; Diproses = `info`+`i-refresh`(tambahkan sprite `refresh` dari `hr.js`) ; Ditolak/Gagal/Alpa = `dg`+`i-x`; Draf/Dibatalkan = `n`+`i-minus`(tambahkan `minus`).
- **State**: statis; kelas lama `.pill.ok/.wr/.dg/.in/.mt/.pr/.vi` dialiaskan ke gaya baru supaya markup lama otomatis ikut berubah (titik `<i>` lama tetap tampil sebagai `.dot`).
- **Atribut Blade**: `tone` (`ok|warn|info|dg|n|br|vi`), `icon` (nama sprite tanpa `i-`), `dot` (bool). Slot = teks.
- **Skeleton**:
```blade
@props(['tone' => 'n', 'icon' => null, 'dot' => false])
<span {{ $attributes->class(['st', $tone, 'dot' => $dot]) }}>
    @if ($icon && ! $dot)<svg><use href="#i-{{ $icon }}"/></svg>@endif{{ $slot }}
</span>
```
CSS:
```css
.st,.pill{display:inline-flex;align-items:center;gap:5px;height:auto;font-size:11.5px;font-weight:700;padding:3px 9px;border-radius:999px;white-space:nowrap;line-height:1.3}
.st svg{width:12px;height:12px;stroke:currentColor;fill:none;stroke-width:2.4;stroke-linecap:round;stroke-linejoin:round}
.st.ok,.pill.ok{background:var(--oks);color:var(--ok)}.st.warn,.pill.wr{background:var(--wrs);color:var(--wr)}
.st.info,.pill.in{background:var(--ins);color:var(--in)}.st.dg,.pill.dg{background:var(--dgs);color:var(--dg)}
.st.n,.pill.mt{background:var(--nts);color:var(--nt)}.st.br,.pill.pr{background:var(--prs);color:var(--prd)}.st.vi,.pill.vi{background:var(--vis);color:var(--vi)}
.st.dot::before{content:"";width:6px;height:6px;border-radius:50%;background:currentColor}
```

## B-6 · Tombol

- **Mockup**: `hr.css .btn` (`.ghost .soft .dark .ok .link .danger .sm .lg .block .dis`), `.icon-btn`, `.ibtn`.
- **File**: MODIFY CSS `.btn` (clean-ui.css baris ±133–144 + blok baru); BARU `components/ui/button.blade.php`.
- **Ukuran**: pil (radius 999), `padding:9px 16px`, 13/700, `line-height:1.2`, gap 6, border `1px solid transparent`, ikon 14–18. `.sm` `padding:6px 12px; font-size:12px`. `.lg` `padding:12px 20px; font-size:14px`. `.block` lebar penuh. Tinggi minimal sentuh 32 (`.sm`), 38 (default).
- **Varian**:

| Kelas | Latar | Teks | Border | Pakai |
|---|---|---|---|---|
| (default) | `var(--pr)`, hover `var(--prh)` | `#fff` | — | Aksi utama (maks. satu per area) |
| `.ghost` | `var(--sf)` | `var(--ink)` | `var(--ln)` | Aksi sekunder |
| `.soft` | `var(--prs)` | `var(--pr)` | — | Aksi ringan |
| `.dark` | `var(--inv)` | `var(--on-inv)` | — | Aksi netral kuat |
| `.ok` | `var(--ok)` | `#fff` | — | Hanya konfirmasi positif ("Setujui" di tabel/drawer web) |
| `.link` | transparan | `var(--pr)` | — | Tautan aksi, `padding:0` |
| `.danger` | `var(--sf)` | `var(--dg)` | `var(--ln)`; hover bg `var(--dgs)` | Tolak/Hapus/Keluar |

- **State**: hover (di atas); `:focus-visible` outline 2px `var(--pr)` offset 2; **disabled** `opacity:.45; pointer-events:none` + atribut `disabled`/`aria-disabled`; **loading** kelas `.loading` → spinner 14px menggantikan ikon, `aria-busy="true"`, `pointer-events:none`, lebar tetap; gelap lewat token (`.dark` otomatis terbalik).
- **Atribut Blade**: `variant` (`primary|ghost|soft|dark|ok|link|danger`), `size` (`sm|md|lg`), `icon`, `href` (bila ada → `<a>`), `type`, `block`, `loading`.
- **Skeleton**:
```blade
@props(['variant' => 'primary', 'size' => 'md', 'icon' => null, 'href' => null, 'type' => 'button', 'block' => false, 'loading' => false])
@php $cls = array_filter(['btn', ($variant !== 'primary' ? $variant : null), ($size !== 'md' ? $size : null), ($block ? 'block' : null), ($loading ? 'loading' : null)]); @endphp
<{{ $href ? 'a' : 'button' }} {{ $attributes->class($cls)->merge($href ? ['href' => $href] : ['type' => $type]) }} @if ($loading) aria-busy="true" @endif>
    @if ($icon)<svg class="ic sm"><use href="#i-{{ $icon }}"/></svg>@endif{{ $slot }}
</{{ $href ? 'a' : 'button' }}>
```
CSS:
```css
.btn{display:inline-flex;align-items:center;justify-content:center;gap:6px;height:auto;padding:9px 16px;border:1px solid transparent;border-radius:999px;font-size:13px;font-weight:700;line-height:1.2;background:var(--pr);color:#fff;box-shadow:none;white-space:nowrap}
.btn:hover{background:var(--prh);filter:none}
.btn.ghost{background:var(--sf);color:var(--ink);border-color:var(--ln)}.btn.ghost:hover{background:var(--sf2)}
.btn.soft{background:var(--prs);color:var(--pr)}.btn.soft:hover{background:var(--prs);filter:brightness(.97)}
.btn.dark{background:var(--inv);color:var(--on-inv)}
.btn.ok{background:var(--ok);color:#fff}
.btn.link{background:none;color:var(--pr);padding:0;border:0}
.btn.no,.btn.danger,.btn.danger-outline{background:var(--sf);color:var(--dg);border-color:var(--ln)}.btn.danger:hover,.btn.no:hover{background:var(--dgs)}
.btn.sm{padding:6px 12px;font-size:12px;height:auto;border-radius:999px}
.btn.lg{padding:12px 20px;font-size:14px;height:auto;border-radius:999px}
.btn.block,.btn.wide{width:100%}
.btn[disabled],.btn.dis{opacity:.45;pointer-events:none}
.btn.loading{pointer-events:none}.btn.loading::before{content:"";width:14px;height:14px;border-radius:50%;border:2px solid currentColor;border-right-color:transparent;animation:spin .7s linear infinite}
.btn:focus-visible{outline:2px solid var(--pr);outline-offset:2px}
@keyframes spin{to{transform:rotate(360deg)}}
```
Catatan: `.btn.ok` memakai `#fff` karena teks di atas isi `--ok`; ini pengecualian "putih di atas isi" yang diizinkan (01 §0 aturan 3 mencakup putih di atas isi berwarna). `.chip.on !important` lama di baris 166–171 sudah ditangani di 01 §8.3.

## B-7 · Kontrol formulir

- **Mockup**: `hr.css .fld`, `.inp` (`.ph .focus .bad .area .sel`), `.drop`, `.tog`, `.radio`, `.opt`, `.cbx`, `.form`, `.form-sec`, `.sticky-act`; `umum.html W-UM-01` (fokus netral), `W-UM-04` (kata sandi baru + meter).
- **File**: MODIFY CSS `.inp`, `.f/.fl`, `.fh`, `.optc`, `.radio`; BARU `components/ui/field.blade.php`.
- **Anatomi**: label (tanda wajib `*` `var(--pr)`) → kotak input (ikon kiri · isian · akhiran/aksi) → hint (11.5 `var(--fnt)`) **atau** pesan galat.
- **Ukuran**: label 12.5/700 `var(--ink)`, gap 6. `.inp`: `min-height:40px; border:1px solid var(--ln2); border-radius:10px; padding:8px 12px; background:var(--sf); font-size:13.5px; color:var(--ink); box-shadow:none`. Placeholder `var(--fnt)`. Ikon 16 `var(--fnt)`. Textarea min-height 84. Select: panah kanan 8×8 `var(--fnt)`. Toggle `.tog`: 38×22, radius 999, bg `var(--mt)`, border `var(--ln)`, knob 16 putih; aktif bg `var(--pr)`. Radio/checkbox 16 (radio bulat; checkbox radius 5). Kartu opsi `.opt/.optc`: padding 12, border `var(--ln)`, radius 12; terpilih: border `var(--pr)`, bg `var(--prs)`. Dropzone `.drop`: border `1.5px dashed var(--ln2)`, radius 14, padding 22, bg `var(--sf2)`, teks tengah 12.5 `var(--fnt)`. Grid form `.form`: 2 kolom, gap `14px 16px`; `.full` span penuh. Bagian form `.form-sec`: grid `240px 1fr`, gap 24, padding `20px 0`, border-bawah. Bilah aksi lengket `.sticky-act`: flex end, gap 8, padding `14px 18px`, border-atas, bg `var(--sf)`.
- **State**:
  - **fokus (di dalam aplikasi)**: `border-color:var(--pr); box-shadow:var(--focus)`.
  - **fokus di halaman auth (login/2FA/lupa/reset)**: `border-color:var(--ink); box-shadow:var(--focus-neutral)` (netral). Terapkan lewat `.auth-form .inp:focus-within`.
  - **galat** `.is-invalid`/`.bad`: `border-color:var(--dg); box-shadow:0 0 0 3px var(--dgs)`; pesan `.err` (11.5/600 `var(--dg)`, ikon `i-alert` 12 + teks, gap 4). Pesan galat muncul di bawah kolom dan juga di ringkasan atas (alert) bila banyak.
  - disabled/baca-saja `.ro`: bg `var(--sf2)`, teks `var(--mut)`.
  - loading (cek ketersediaan): spinner 14 di akhiran.
- **Atribut Blade `x-ui.field`**: `label`, `name`, `type` (default text), `required`, `hint`, `error` (default dari `$errors->first($name)`), `icon`, `value`; slot opsional menggantikan `<input>` (select/textarea).
- **Skeleton**:
```blade
@props(['label' => null, 'name', 'type' => 'text', 'required' => false, 'hint' => null, 'icon' => null, 'value' => null])
@php $err = $errors->first($name); @endphp
<div class="fld">
    @if ($label)<label for="{{ $name }}">{{ $label }}@if ($required)<span class="req"> *</span>@endif</label>@endif
    <div @class(['inp', 'is-invalid' => $err])>
        @if ($icon)<svg class="ic sm"><use href="#i-{{ $icon }}"/></svg>@endif
        {{ $slot->isEmpty() ? '' : $slot }}
        @if ($slot->isEmpty())<input id="{{ $name }}" name="{{ $name }}" type="{{ $type }}" value="{{ old($name, $value) }}" @required($required) aria-invalid="{{ $err ? 'true' : 'false' }}" {{ $attributes }}>@endif
    </div>
    @if ($err)<span class="err" role="alert"><svg class="ic xs"><use href="#i-alert"/></svg>{{ $err }}</span>@elseif ($hint)<span class="hint">{{ $hint }}</span>@endif
</div>
```
CSS:
```css
.fld,.f,.fl{display:flex;flex-direction:column;gap:6px}
.fld label,.f label,.fl label{font-size:12.5px;font-weight:700;color:var(--ink)}
.fld .req{color:var(--pr)}.fld .hint,.fh{font-size:11.5px;color:var(--fnt)}
.fld .err,.hint.err{font-size:11.5px;color:var(--dg);font-weight:600;display:flex;gap:4px;align-items:center}
.inp{min-height:40px;height:auto;border:1px solid var(--ln2);border-radius:10px;padding:8px 12px;background:var(--sf);font-size:13.5px;color:var(--ink);box-shadow:none}
.inp:focus,.inp:focus-within,.inp.focus{outline:none;border-color:var(--pr);box-shadow:var(--focus)}
.inp.is-invalid,.inp.bad{border-color:var(--dg);box-shadow:0 0 0 3px var(--dgs)}
.inp input,.inp select,.inp textarea{border:0;outline:0;background:transparent;width:100%;font:inherit;color:inherit}
.inp.ro{background:var(--sf2);color:var(--mut)}
.auth-form .inp:focus-within,.auth-form .inp.focus{border-color:var(--ink);box-shadow:var(--focus-neutral)}
.auth-form .inp.is-invalid:focus-within{border-color:var(--dg);box-shadow:0 0 0 3px var(--dgs)}
.optc,.opt{padding:12px;border:1px solid var(--ln);border-radius:12px}.optc.on,.opt.on{border-color:var(--pr);background:var(--prs);box-shadow:none}
```
Semua `<form>` halaman auth diberi kelas `auth-form` (di `layouts/auth.blade.php`, B-13).

## B-8 · Drawer / panel samping

- **Mockup**: `web-management.html W-SDM-04 Inbox + detail cuti (drawer)`; CSS `hr.css .overlay.right`, `.drawer`, `.dh`, `.db`, `.df`.
- **File**: BARU `components/ui/drawer.blade.php`; BARU skrip di `C:\PROJECT\External\System HR\web\resources\js\app.js` (tambahkan di akhir); CSS di clean-ui.css.
- **Anatomi**: scrim → panel dari kanan: header (judul + tombol tutup) → isi (gulir) → footer tombol.
- **Ukuran**: scrim `rgba(9,9,11,.45)` `position:fixed; inset:0; z-index:60`, flex end. Panel: lebar **480px** (maks `100vw`), tinggi `100%`, bg `var(--sf)`, `box-shadow:var(--shadow-lg)`, radius `20px 0 0 20px`, flex kolom. Header `.dh`: padding `18px 20px`, gap 10, border-bawah, judul 15/700. Isi `.db`: padding `18px 20px`, `flex:1`, `overflow:auto`, gap 14. Footer `.df`: padding `14px 20px`, border-atas, gap 8, tombol `flex:1`.
- **Perilaku**: dibuka oleh `[data-drawer-open="ID"]`; animasi masuk 220 ms (`translateX(24px)→0` + fade), keluar 160 ms; ditutup oleh `Esc`, klik scrim, tombol tutup; **fokus** pindah ke panel saat dibuka, **perangkap fokus** di dalam, fokus kembali ke pemicu saat ditutup; `body` tidak bisa digulir; `role="dialog" aria-modal="true" aria-labelledby`. Penghormatan `prefers-reduced-motion` (tanpa animasi).
- **State**: tertutup/terbuka/loading (isi skeleton)/galat (alert di isi)/gelap token. <720px: lebar penuh, tanpa radius.
- **Atribut Blade**: `id`, `title`, slot default (isi), slot `footer`.
- **Skeleton**:
```blade
@props(['id', 'title'])
<div class="drawer-scrim" id="{{ $id }}" hidden data-drawer>
    <aside class="drawer" role="dialog" aria-modal="true" aria-labelledby="{{ $id }}-t" tabindex="-1">
        <header class="dh"><h4 id="{{ $id }}-t">{{ $title }}</h4>
            <button class="ib" type="button" data-drawer-close aria-label="{{ __('Tutup') }}" style="margin-left:auto"><svg class="ic"><use href="#i-x"/></svg></button></header>
        <div class="db">{{ $slot }}</div>
        @isset($footer)<footer class="df">{{ $footer }}</footer>@endisset
    </aside>
</div>
```
JS (`resources/js/app.js`, akhir file):
```js
(function () {
  let last = null;
  const focusable = 'a[href],button:not([disabled]),input,select,textarea,[tabindex]:not([tabindex="-1"])';
  function open(id, trigger) {
    const el = document.getElementById(id); if (!el) return;
    last = trigger || document.activeElement; el.hidden = false; document.body.style.overflow = 'hidden';
    requestAnimationFrame(() => el.classList.add('is-open')); const panel = el.querySelector('.drawer, .modal'); if (panel) panel.focus();
  }
  function close(el) {
    el.classList.remove('is-open'); document.body.style.overflow = '';
    setTimeout(() => { el.hidden = true; if (last) last.focus(); }, matchMedia('(prefers-reduced-motion: reduce)').matches ? 0 : 160);
  }
  document.addEventListener('click', (e) => {
    const o = e.target.closest('[data-drawer-open]'); if (o) return open(o.dataset.drawerOpen, o);
    const c = e.target.closest('[data-drawer-close]'); if (c) return close(c.closest('[data-drawer]'));
    if (e.target.matches('[data-drawer]')) close(e.target);
  });
  document.addEventListener('keydown', (e) => {
    const el = document.querySelector('[data-drawer].is-open'); if (!el) return;
    if (e.key === 'Escape') return close(el);
    if (e.key === 'Tab') { const f = [...el.querySelectorAll(focusable)]; if (!f.length) return;
      const a = f[0], z = f[f.length - 1];
      if (e.shiftKey && document.activeElement === a) { e.preventDefault(); z.focus(); } else if (!e.shiftKey && document.activeElement === z) { e.preventDefault(); a.focus(); } }
  });
})();
```
CSS:
```css
.drawer-scrim{position:fixed;inset:0;z-index:60;background:rgba(9,9,11,.45);display:flex;justify-content:flex-end;align-items:stretch;opacity:0;transition:opacity .18s}
.drawer-scrim.is-open{opacity:1}
.drawer-scrim[hidden]{display:none}
.drawer{width:480px;max-width:100vw;background:var(--sf);color:var(--ink);height:100%;box-shadow:var(--shadow-lg);display:flex;flex-direction:column;border-radius:20px 0 0 20px;transform:translateX(24px);transition:transform .22s cubic-bezier(.16,1,.3,1);outline:0}
.drawer-scrim.is-open .drawer{transform:none}
.drawer .dh{display:flex;align-items:center;gap:10px;padding:18px 20px;border-bottom:1px solid var(--ln)}.drawer .dh h4{font-size:15px;font-weight:700}
.drawer .db{padding:18px 20px;flex:1;overflow:auto;display:flex;flex-direction:column;gap:14px}
.drawer .df{display:flex;gap:8px;padding:14px 20px;border-top:1px solid var(--ln)}.drawer .df .btn{flex:1}
@media (max-width:720px){.drawer{width:100vw;border-radius:0}}
@media (prefers-reduced-motion:reduce){.drawer-scrim,.drawer{transition:none}}
```

## B-9 · Modal

- **Mockup**: `hr.css .overlay`, `.modal` (`.mh .mb .mf`, `.wide`); `umum.html W-UM-10`.
- **File**: MODIFY CSS `.modal-overlay`, `.modal-card`, `.modal-head` di `C:\PROJECT\External\System HR\web\resources\css\app.css` (baris ±1394–1450) dan gaya SweetAlert `.pti-swal-popup` (±2161–2200); BARU `components/ui/modal.blade.php`.
- **Anatomi**: scrim → kartu: header (judul + sub + tutup) → isi → footer tombol (latar `var(--sf2)`).
- **Ukuran**: scrim `rgba(9,9,11,.45)`, `z-index:70`, tengah. Kartu `.modal`: lebar **520** (`.wide` 760), maks `calc(100vw - 32px)`, bg `var(--sf)`, radius **20**, `box-shadow:var(--shadow-lg)`, `overflow:hidden`. Header `.mh`: padding `20px 22px 8px`, gap 12; judul 17/800 `letter-spacing:-.01em`; sub 13 `var(--mut)` `margin-top:2px`. Isi `.mb`: padding `10px 22px 18px`. Footer `.mf`: flex end, gap 8, padding `14px 22px`, bg `var(--sf2)`, border-atas `var(--ln)`.
- **Perilaku & aksesibilitas**: sama dengan drawer (Esc, scrim, perangkap fokus, kembalikan fokus, `role="dialog"`, `aria-modal`). Modal konfirmasi destruktif: tombol utama `btn danger` (bukan merah produk) dan **fokus awal di tombol Batal**. Dialog konfirmasi yang sudah memakai SweetAlert2 (`window.confirmAction`, `data-confirm`) **tetap** dipakai; hanya restyle: `.pti-swal-popup{background:var(--sf);border:1px solid var(--ln);border-radius:20px;box-shadow:var(--shadow-lg)}`, tombol konfirmasi pil (`border-radius:999px`), tombol konfirmasi bahaya memakai `background:var(--dg)` (lihat `swalButtonColors(isDanger)` di `resources/js/app.js` — ambil warna lewat `swalToken('--dg', …)`; fallback hex diganti menurut 01 §10).
- **State**: terbuka/tutup, loading (tombol utama `loading`), galat (alert di isi), gelap token. <640px: lebar penuh minus 32, tinggi maks 90vh dengan isi bergulir.
- **Atribut Blade**: `id`, `title`, `subtitle`, `wide` (bool), slot default, slot `footer`. Pemicu/tutup memakai skrip B-8 dengan atribut `data-drawer-open` yang sama (`data-drawer` pada pembungkus modal; gunakan kelas `modal-scrim` dengan aturan JS yang sama: tambahkan selektor `[data-drawer]` pada pembungkus).
- **Skeleton**:
```blade
@props(['id', 'title', 'subtitle' => null, 'wide' => false])
<div class="modal-scrim" id="{{ $id }}" hidden data-drawer>
    <div @class(['modal', 'wide' => $wide]) role="dialog" aria-modal="true" aria-labelledby="{{ $id }}-t" tabindex="-1">
        <div class="mh"><div><h4 id="{{ $id }}-t">{{ $title }}</h4>@if ($subtitle)<p>{{ $subtitle }}</p>@endif</div>
            <button class="ib" type="button" data-drawer-close aria-label="{{ __('Tutup') }}" style="margin-left:auto"><svg class="ic"><use href="#i-x"/></svg></button></div>
        <div class="mb">{{ $slot }}</div>
        @isset($footer)<div class="mf">{{ $footer }}</div>@endisset
    </div>
</div>
```
CSS:
```css
.modal-scrim{position:fixed;inset:0;z-index:70;background:rgba(9,9,11,.45);display:flex;align-items:center;justify-content:center;padding:16px;opacity:0;transition:opacity .18s}
.modal-scrim.is-open{opacity:1}.modal-scrim[hidden]{display:none}
.modal{width:520px;max-width:100%;max-height:90vh;display:flex;flex-direction:column;background:var(--sf);color:var(--ink);border-radius:20px;box-shadow:var(--shadow-lg);overflow:hidden;outline:0}
.modal.wide{width:760px}
.modal .mh{display:flex;align-items:flex-start;gap:12px;padding:20px 22px 8px}.modal .mh h4{font-size:17px;font-weight:800;letter-spacing:-.01em}.modal .mh p{font-size:13px;color:var(--mut);margin-top:2px}
.modal .mb{padding:10px 22px 18px;overflow:auto}
.modal .mf{display:flex;justify-content:flex-end;gap:8px;padding:14px 22px;background:var(--sf2);border-top:1px solid var(--ln)}
```
Kartu modal lama `.modal-overlay/.modal-card/.modal-head` (app.css) tetap ada untuk halaman yang belum dimigrasi; restyle ringan: `.modal-card{border-radius:20px;box-shadow:var(--shadow-lg);border:1px solid var(--ln);padding:24px}`.

## B-10 · Tab

- **Mockup**: `hr.css .tabs` (garis bawah) dan `.pills` (segmented); `web-management.html W-SDM-07` (tab profil).
- **File**: MODIFY CSS `.mtabs`; BARU `components/ui/tabs.blade.php`.
- **Ukuran**: `.mtabs/.tabs` flex gap 2, border-bawah `1px solid var(--ln)`, margin-bawah 14, `overflow-x:auto`. Tab: 13/600 `var(--fnt)`, padding `10px 12px`, `margin-bottom:-1px`, border-bawah 2px transparan, ikon opsional 14, hitungan `.cnt` kecil (10.5, bg `var(--mt)`, teks `var(--mut)`, padding `0 6px`, radius 6). **Aktif**: teks `var(--ink)`, border-bawah **2px `var(--pr)`**, hitungan bg `var(--prs)` teks `var(--prd)`. Hover: teks `var(--ink)`.
- **State**: aktif/hover/fokus (`:focus-visible` outline 2px `var(--pr)`); overflow → gulir horizontal dengan gradien tepi opsional; gelap token. A11y: `role="tablist"`, tiap tab `role="tab"` `aria-selected`; bila tab berupa tautan halaman (bukan panel), pakai `<nav aria-label>` + `aria-current="page"`.
- **Atribut Blade**: `items` (array `['label','href','count','active','icon']`).
- **Skeleton**:
```blade
@props(['items' => []])
<nav class="mtabs" aria-label="{{ $attributes->get('aria-label', __('Tab')) }}">
    @foreach ($items as $t)
        <a href="{{ $t['href'] }}" @class(['on' => $t['active'] ?? false]) @if ($t['active'] ?? false) aria-current="page" @endif>
            @if (! empty($t['icon']))<svg class="ic sm"><use href="#i-{{ $t['icon'] }}"/></svg>@endif{{ $t['label'] }}@isset($t['count'])<b>{{ $t['count'] }}</b>@endisset
        </a>
    @endforeach
</nav>
```
CSS: `.mtabs a{font-size:13px;font-weight:600;color:var(--fnt);padding:10px 12px}.mtabs a:hover{color:var(--ink);background:transparent}.mtabs a.on{color:var(--ink);border-color:var(--pr)}`.

## B-11 · Empty state (dan kartu galat web)

- **Mockup**: `hr.css .empty` (`.em`), `.alert`, `.note`; `web-management.html W-SDM-05 Inbox kosong`; `umum.html W-UM-08 Halaman galat` (`.errp`).
- **File**: MODIFY CSS `.empty-state` (app.css ±1468); BARU `components/ui/empty.blade.php`.
- **Anatomi**: kotak ikon → judul → pesan → tombol (opsional).
- **Ukuran**: tengah, padding `40px 20px`. Kotak ikon 56×56 radius **18** bg `var(--sf2)` ikon 24 `var(--mut)`, `margin-bottom:12px`. Judul 15/700 `var(--ink)`. Pesan 13 `var(--fnt)`, `max-width:340px`, `margin:4px 0 14px`. Tombol `btn` (B-6).
- **Beda dengan galat**: kosong = netral; galat = `alert.dg` (ikon `i-alert` + judul + teks + tombol "Coba lagi"). Halaman galat penuh (403/404/419/500/503 di `resources/views/errors/*.blade.php`) memakai pola `.errp`: judul 24/800, teks 13.5 `var(--mut)` `max-width:420px`, tombol kembali; **tanpa** data tenant; kode galat kecil mono di pojok.
- **Atribut Blade**: `icon`, `title`, `message`, slot `action`.
- **Skeleton**:
```blade
@props(['icon' => 'inbox', 'title', 'message' => null])
<div class="empty-state" role="status">
    <div class="em"><svg class="ic lg"><use href="#i-{{ $icon }}"/></svg></div>
    <b>{{ $title }}</b>@if ($message)<p>{{ $message }}</p>@endif
    @isset($action){{ $action }}@endisset
</div>
```
CSS: `.empty-state{display:flex;flex-direction:column;align-items:center;text-align:center;padding:40px 20px;color:var(--fnt)}.empty-state .em{width:56px;height:56px;border-radius:18px;display:grid;place-items:center;background:var(--sf2);color:var(--mut);margin-bottom:12px}.empty-state b{color:var(--ink);font-size:15px}.empty-state p{font-size:13px;max-width:340px;margin:4px 0 14px}`.
Alert (galat/peringatan/info/sukses) di web: `.alert{display:flex;gap:10px;align-items:flex-start;border-radius:12px;padding:11px 14px;font-size:13px}` dengan `.alert.dg{background:var(--dgs);color:var(--dg)}`, `.warn`→`--wrs/--wr`, `.info`→`--ins/--in`, `.ok`→`--oks/--ok`; ikon + teks; `role="alert"` untuk galat.

## B-12 · Skeleton / memuat

- **Mockup**: `umum.html W-UM-09`, kelas `.sk`, `.skrow`.
- **Ukuran**: `.sk{display:block;border-radius:8px;background:linear-gradient(90deg,var(--mt) 0%,var(--ln2) 50%,var(--mt) 100%);animation:skp 1.6s ease-in-out infinite}`; tinggi `.t` 10, `.m` 14, `.l` 22, `.xl` 30; `.c` lingkaran; `.r` radius 12; `@keyframes skp{0%,100%{opacity:1}50%{opacity:.7}}`; baris `.skrow{display:flex;align-items:center;gap:14px;padding:13px 18px;border-top:1px solid var(--ln)}`. Matikan animasi pada `prefers-reduced-motion`. `aria-busy="true"` pada wadah dan teks tersembunyi "Memuat…".

## B-13 · Toast

- **Mockup**: `hr.css .toast` (+ `.ok`), `umum.html` `.toasts`, `.toast.lt`, `.undo`, `.x2`; `web-management.html W-SDM-05`.
- **File**: MODIFY CSS toast SweetAlert di `C:\PROJECT\External\System HR\web\resources\css\app.css` (blok `.swal2-popup.swal2-toast` ±2214–2335 dan `.pti-toast-*` ±2351–2430). Logika `resources/js/app.js` (`renderPtiToastIcon`, `Swal.fire({toast:true…})`) **tidak diubah**.
- **Anatomi**: kapsul: [ikon status 18] [judul 13/600 + (opsional) sub 12 opacity .7] [aksi "Batalkan" 800] [tutup ×].
- **Ukuran**: `display:inline-flex; align-items:center; gap:10px; background:var(--inv); color:var(--on-inv); border-radius:14px; padding:11px 14px; font-size:13px; font-weight:600; box-shadow:var(--shadow-lg)`. Posisi: kanan-bawah (`position:fixed; right:24px; bottom:24px`), tumpukan kolom gap 8. Karena latar toast selalu `--inv` (gelap di mode terang, terang di mode gelap), warna ikon/aksi di dalam toast **tidak** memakai `--ok/--dg` biasa. Definisikan 3 variabel lokal di blok `.toast` (satu-satunya tempat hex diizinkan di sini): `--toast-ok:#4ADE80` (ikon sukses), `--toast-bad:#FDBA74` (ikon galat dan aksi `.undo`, bobot 800), `--toast-info:#93B4FF` (ikon info). Di mode gelap (latar toast terang) timpa: `:root[data-theme=dark] .toast{--toast-ok:#15803D;--toast-bad:#B3400C;--toast-info:#1D4ED8}`. Varian terang `.toast.lt`: bg `var(--sf)`, teks `var(--ink)`, border `1px solid var(--ln)`, ikon memakai `var(--ok)`/`var(--dg)`/`var(--in)` biasa.
- **Perilaku**: otomatis hilang 4 000 ms (6 000 ms bila ada aksi); `role="status"` (sukses/info) atau `role="alert"` (galat); jeda saat hover; dapat ditutup dengan ×; tanpa animasi bila `prefers-reduced-motion`.
- **State**: sukses / galat / info / dengan aksi / gelap (`--inv` otomatis menjadi terang).
- Aturan: toast hanya untuk umpan balik ringan. Galat yang butuh tindakan = `alert` di halaman atau modal.

## B-14 · Layout autentikasi dua kolom

- **Mockup**: `umum.html W-UM-01 Login` (`.auth`, `.art`, `.rg`, `.brand`, `.tagl`, `.caps`, `.meta`, `.form-side`, `.fs-lang`, `.appcard`, `.store`, `.fs-foot`), `W-UM-02…W-UM-06` (turunan, `.auth.lite`).
- **File**: MODIFY `C:\PROJECT\External\System HR\web\resources\views\layouts\auth.blade.php` (blok `<style>` dan struktur; `@yield('title')`, `@yield('content')` dipertahankan); `auth/login.blade.php`, `forgot-password.blade.php`, `reset-password.blade.php`, `two-factor-challenge.blade.php` hanya perlu: judul pakai `<h2>` + `.lead`, form diberi `class="auth-form"`, kelas `.fld/.inp`. Logika form **tidak diubah**.
- **Anatomi**: grid 2 kolom. **Kiri `.art`** (panel merek): baris merek (kotak logo 44×44 radius 14 putih + "HRMS" + sub kecil) → blok tengah (judul besar, paragraf, 3 baris kemampuan) → baris meta bawah. **Kanan `.form-side`**: pilihan bahasa (kanan atas) → judul "Masuk ke akun" + lead → field → tombol → pemisah → kartu aplikasi → footer.
- **Ukuran kiri**: lebar 50% (varian `lite`: kolom tetap 430px); bg `radial-gradient(120% 90% at 85% 10%, var(--brand-400) 0%, var(--brand-600) 45%, var(--brand-800) 100%)`; padding `40px 48px 32px` (`lite`: `36px 40px 28px`); teks putih; `position:relative; overflow:hidden`. Tekstur `::before`: `repeating-linear-gradient(115deg, rgba(255,255,255,.045) 0 2px, transparent 2px 18px)`. Cincin: `::after` lingkaran 520×520 `right:-150px; top:-130px; border:1px solid rgba(255,255,255,.16)`; elemen `.rg` lingkaran 340×340 `right:-50px; top:-30px` border sama (`lite`: 420 dan 270). Judul `tagl h3` **44px/800**, `letter-spacing:-.035em`, `line-height:1.08` (`lite`: 32px); paragraf 15.5 opacity .85 `max-width:400px` `margin-top:14px` (`lite`: 14px). Kemampuan `caps`: kolom gap 10, `max-width:420px`, tiap baris flex gap 14, 14/600, kotak ikon 38×38 radius 12 bg `rgba(255,255,255,.14)` border `1px solid rgba(255,255,255,.18)`. Baris `meta`: flex wrap gap `8px 18px`, 12 opacity .8, `padding-top:18px; margin-top:28px; border-top:1px solid rgba(255,255,255,.16)`.
- **Teks panel kiri (tanpa data apa pun; i18n lewat `__()`)**: "Urusan HR, lebih rapi." / "Absen, cuti, dan gaji untuk seluruh tim, dalam satu tempat yang tenang dan mudah dipakai." / kemampuan: "Absen wajah & lokasi" (ikon `scan` → pakai `face`), "Pengajuan & persetujuan dalam satu alur" (`file`), "Slip gaji aman, hanya pemiliknya" (`lock`) / meta: "Web", "Android", "Tersedia dalam Bahasa Indonesia dan English", "© 2026 HRMS" (tahun dari `date('Y')`).
- **Ukuran kanan**: `display:flex; flex-direction:column; justify-content:center; padding:0 110px` (`lite`: `78px 110px 48px`), gap 16. Judul `h2` 28/800 `letter-spacing:-.03em`; lead 13.5 `var(--mut)`. Tombol utama `btn lg block` "Masuk →". Pemisah `.or`: garis + teks 12 `var(--fnt)` "Karyawan? Absen lewat aplikasi". `.appcard`: flex gap 12, border `var(--ln)`, bg `var(--sf2)`, radius 14, padding `12px 14px`; tombol toko `.store` bg `var(--ink)` teks `var(--sf)` radius 10 padding `7px 12px` 11px. Footer `.fs-foot`: flex space-between, 12 `var(--fnt)`. Bahasa `.fs-lang`: `position:absolute; top:24px; right:28px`, pil bg `var(--sf2)` border `var(--ln)` padding 3; aktif bg `var(--ink)` teks `var(--sf)`.
- **State**: galat login = `alert.dg` di atas form (pesan generik); loading = tombol `loading` + form terkunci; mode gelap: **panel kiri sama persis** (warna merek tetap), hanya sisi form berganti; fokus input **netral** (B-7). <900px: sembunyikan panel kiri, tampilkan pita merek tipis (tinggi 88px, gradasi sama, logo + "HRMS") di atas form, `padding` form `24px 20px`.
- **Aturan**: tanpa logo/nama PTI, tanpa domain, tanpa data tenant/pengguna, tanpa pratinjau aplikasi, tanpa jam/angka/status. Nama produk dari `<x-product-mark>`.
- **Skeleton**:
```blade
{{-- layouts/auth.blade.php (bagian body) --}}
<body>
<div class="auth">
    <aside class="art" aria-hidden="false">
        <i class="rg"></i>
        <div class="brand"><div class="lgw"><svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2.4"><circle cx="9" cy="12" r="5"/><circle cx="15" cy="12" r="5"/></svg></div><div><b>HRMS</b></div></div>
        <div class="mid">
            <div class="tagl"><h3>{{ __('Urusan HR, lebih rapi.') }}</h3><p>{{ __('Absen, cuti, dan gaji untuk seluruh tim, dalam satu tempat yang tenang dan mudah dipakai.') }}</p></div>
            <div class="caps">
                <div><span class="ct"><svg class="ic"><use href="#i-face"/></svg></span>{{ __('Absen wajah & lokasi') }}</div>
                <div><span class="ct"><svg class="ic"><use href="#i-file"/></svg></span>{{ __('Pengajuan & persetujuan dalam satu alur') }}</div>
                <div><span class="ct"><svg class="ic"><use href="#i-lock"/></svg></span>{{ __('Slip gaji aman, hanya pemiliknya') }}</div>
            </div>
        </div>
        <div class="meta"><span>Web</span><span>Android</span><span>{{ __('Tersedia dalam Bahasa Indonesia dan English') }}</span><span class="cp">© {{ date('Y') }} HRMS</span></div>
    </aside>
    <main class="form-side auth-form">@yield('content')</main>
</div>
</body>
```
CSS:
```css
.auth{min-height:100vh;display:grid;grid-template-columns:1fr 1fr;background:var(--sf);color:var(--ink)}
.auth.lite{grid-template-columns:430px 1fr}
.auth .art{position:relative;overflow:hidden;color:#fff;display:flex;flex-direction:column;justify-content:space-between;gap:28px;padding:40px 48px 32px;background:radial-gradient(120% 90% at 85% 10%,var(--brand-400) 0%,var(--brand-600) 45%,var(--brand-800) 100%)}
.auth .art::before{content:"";position:absolute;inset:0;background:repeating-linear-gradient(115deg,rgba(255,255,255,.045) 0 2px,transparent 2px 18px);pointer-events:none}
.auth .art::after{content:"";position:absolute;right:-150px;top:-130px;width:520px;height:520px;border-radius:50%;border:1px solid rgba(255,255,255,.16)}
.auth .art .rg{position:absolute;right:-50px;top:-30px;width:340px;height:340px;border-radius:50%;border:1px solid rgba(255,255,255,.16)}
.auth .art>*{position:relative;z-index:1}.auth .art>.rg{position:absolute}
.auth .brand{display:flex;align-items:center;gap:12px}.auth .lgw{width:44px;height:44px;border-radius:14px;background:#fff;color:var(--brand-700);display:grid;place-items:center}
.auth .mid{display:flex;flex-direction:column;gap:30px;margin-top:auto}
.auth .tagl h3{font-size:44px;font-weight:800;letter-spacing:-.035em;line-height:1.08}.auth .tagl p{opacity:.85;font-size:15.5px;margin-top:14px;max-width:400px;line-height:1.5}
.auth .caps{display:flex;flex-direction:column;gap:10px;max-width:420px}.auth .caps div{display:flex;align-items:center;gap:14px;font-size:14px;font-weight:600}
.auth .caps .ct{width:38px;height:38px;border-radius:12px;background:rgba(255,255,255,.14);border:1px solid rgba(255,255,255,.18);display:grid;place-items:center;flex:none}
.auth .meta{display:flex;flex-wrap:wrap;align-items:center;gap:8px 18px;font-size:12px;opacity:.8;padding-top:18px;border-top:1px solid rgba(255,255,255,.16);margin-top:28px}.auth .meta .cp{margin-left:auto}
.auth .form-side{position:relative;display:flex;flex-direction:column;justify-content:center;gap:16px;padding:0 110px}
.auth .form-side h2{font-size:28px;font-weight:800;letter-spacing:-.03em}.auth .lead{color:var(--mut);font-size:13.5px}
.auth.lite .form-side{padding:78px 110px 48px}.auth.lite .art{padding:36px 40px 28px}.auth.lite .tagl h3{font-size:32px;max-width:340px}
@media (max-width:900px){.auth,.auth.lite{grid-template-columns:1fr}.auth .art{display:none}.auth .form-side,.auth.lite .form-side{padding:24px 20px}}
```
Putih (`#fff`/`rgba(255,255,255,x)`) di atas panel merek diizinkan (01 §0 aturan 3).

## B-15 · Ringkasan file web

| Aksi | Path (di `C:\PROJECT\External\System HR\web\`) |
|---|---|
| MODIFY | `resources/css/clean-ui.css` (01 §8 + blok "Redesign v2" di atas), `resources/css/app.css` (01 §8.2; modal ±1394–1450; swal & toast ±2161–2430), `resources/views/layouts/app.blade.php` (font, sprite ikon, topbar), `resources/views/layouts/auth.blade.php`, `resources/views/components/sidebar.blade.php` (hanya HTML), `resources/js/app.js` (fallback `#E0182D`→`#BE1E2D` baris 169; skrip drawer/modal) |
| BARU | `resources/views/components/product-mark.blade.php`; `resources/views/components/ui/{page-header,card,data-table,status,button,field,drawer,modal,tabs,empty}.blade.php` (+ `kpi.blade.php`) |
| JANGAN diubah | `routes/*`, controller, policy, `@php` izin di `sidebar.blade.php`, logika `resources/js/app.js` selain yang disebut, `resources/views/payrolls/*`, `emails/*` (hanya hex per 01 §10) |

Gate web sebelum commit: `vendor/bin/pint --test; vendor/bin/phpstan analyse --memory-limit=2G --no-progress; php artisan test --compact; php scripts/check-translations.php lang/en.json app resources/views` (string baru di Blade harus lewat `__()` dan ada di `lang/en.json`).

---

# BAGIAN C · JANGAN (daftar larangan)

1. **JANGAN** menambah "geser untuk absen", "tahan untuk absen", atau layar konfirmasi tambahan. Alur: tombol → kamera liveness → "Memverifikasi" → hasil (M-08…M-10).
2. **JANGAN** memakai merah produk (`pr`/`--pr`/`brand-*`) untuk error, penolakan, hapus, keluar, gagal, atau bar lewat batas. Gunakan `danger` (`dg` / `--dg` `#B3400C`) dengan ikon + teks.
3. **JANGAN** menampilkan logo/nama PTI, domain `pti.co.id`, atau nama perusahaan penyewa di layar sebelum login (login, lupa sandi, reset, 2FA, error, splash). Pakai "HRMS" lewat `ProductMark`/`<x-product-mark>`.
4. **JANGAN** membuat warna per perusahaan/tenant. Satu warna produk `#BE1E2D`.
5. **JANGAN** menampilkan data apa pun di layar login (foto, nama, jam, angka, status, pratinjau aplikasi, daftar fitur dengan angka). Satu-satunya pengecualian: varian "pengguna kembali" mobile dengan akun yang tersimpan di perangkat (A-18), dan bahkan itu tanyakan pemilik.
6. **JANGAN** menulis hex mentah di layar/komponen. Hanya token (01 §0).
7. **JANGAN** menandai status hanya dengan warna. Selalu ikon/titik + teks.
8. **JANGAN** memakai `TierStepper`/tahap 1-2-3/Finance/">Rp 5 jt" untuk cuti, izin, lembur, reimburse lokal, koreksi absen. Itu satu keputusan GM/Asisten GM/Management. Stepper 4 tahap **hanya** `central_request` yang fiturnya aktif untuk perusahaan itu.
9. **JANGAN** menambah onboarding di mobile.
10. **JANGAN** memakai foto karyawan di login. Foto cutout besar hanya di Beranda (M-05) dan layar absen berhasil (M-10); profil memakai kartu hero yang sama (foto atau monogram).
11. **JANGAN** menambah dependensi baru untuk gradasi/blur (mis. `expo-linear-gradient`, `@react-native-masked-view`) tanpa izin pemilik. Pakai `react-native-svg` yang sudah ada.
12. **JANGAN** mengubah logika bisnis, endpoint, izin, atau route. Hanya tampilan.
13. **JANGAN** mengarang fitur yang bertanda `USULAN` di mockup.
14. **JANGAN** memakai teks `mut3`/`--fnt` (kontras rendah) untuk info penting, tombol, galat, atau angka.
15. **JANGAN** menaruh teks putih di atas `brand-300` atau lebih terang, atau di atas `ok` gelap (`#4ADE80`).
16. **JANGAN** memakai `console`-berisik, animasi tanpa `useReducedMotion`/`prefers-reduced-motion`, atau area ketuk <44 dp (mobile) / <32 px (web).

---

# BAGIAN D · VERIFIKASI (kumpulan)

1. SVG `RadialGradient` `objectBoundingBox` dengan `rx/ry` dan `Pattern` rotasi di iOS & Android (A-0).
2. `SvgImage` + `Mask` untuk foto cutout, dan `onError` (A-2). Fallback tersedia.
3. Sumber data badge tab "Ajukan" (A-1).
4. Segmented tidak aktif memakai `mut` bukan `mut3` (A-9).
5. Foto abu-abu (tanpa filter) di layar gagal (A-17).
6. Arah/ titik awal cincin progres elips (A-16).
7. Varian login "pengguna kembali" vs aturan pra-login netral (A-18).
8. Sprite web: `i-log`/`i-brief` dan penambahan ikon baru (B pembuka).
9. Tombol cari di topbar web hanya saat sidebar ciut/mobile (B-1) — mockup menaruh cari di sidebar.
10. Perubahan `--shadow-lg`, `--radius-lg/-xl`, `.ic.sm` memengaruhi halaman lama (01 §8): cek visual.
11. Sidebar web mengambang + `.mini` + off-canvas setelah ubah `margin/height` (B-1).
12. Tampilan toast Swal setelah restyle (B-13) dan literal `#4ADE80/#FDBA74/#93B4FF` di blok toast.
