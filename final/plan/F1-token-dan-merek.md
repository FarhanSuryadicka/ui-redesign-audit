# F1 · Token desain & merek produk (web + mobile)

## 1. Tujuan
Mengganti warna, font, dan token dasar di kedua repo sesuai `01-token-desain.md`, dan membuat satu sumber nama/logo produk (`ProductMark`). Setelah fase ini, seluruh aplikasi sudah memakai merah produk `#BE1E2D`, danger `#B3400C`, dan font Plus Jakarta Sans — **tanpa** mengubah susunan layar.

## 2. Prasyarat
- F0 selesai. Branch `redesign/ui-v2` aktif di `web` dan `mobile`.

## 3. File wajib dibaca
- `plan/01-token-desain.md` — **seluruhnya**. Bagian penting: §5–§6 (mobile `theme.ts`), §7–§8 (web `app.css` + `clean-ui.css`), §9 (kontras), §10 (grep sisa hex), §11 (VERIFIKASI).
- `plan/02-komponen.md` bagian A-0 (BrandSurface) dan B-15 (auth layout) — hanya untuk `ProductMark`.
- Mobile: `mobile/src/theme.ts`, `mobile/src/fontSetup.ts`.
- Web: `web/resources/css/app.css`, `web/resources/css/clean-ui.css`, `web/resources/views/layouts/app.blade.php`, `web/resources/views/layouts/auth.blade.php`.

## 4. File boleh diubah / dibuat
Mobile:
- `mobile/src/theme.ts` (ganti isi token sesuai 01 §6)
- `mobile/src/fontSetup.ts` dan file font terkait bila 01 §1 meminta
- `mobile/src/components/ui/ProductMark.tsx` (BARU)
- File layar/komponen **hanya** untuk mengganti hex merah lama yang ditemukan grep 01 §10 menjadi token.

Web:
- `web/resources/css/app.css`, `web/resources/css/clean-ui.css` (sesuai 01 §8)
- `web/config/product.php` (BARU): `name` = `'HRMS'`, `tagline`, path logo
- `web/resources/views/components/product-mark.blade.php` (BARU)
- Tempat font dimuat (`layouts/app.blade.php`, `layouts/auth.blade.php`, atau `app.css`) sesuai 01 §1

**JANGAN diubah:** susunan layar, route, controller, policy, test logika. Itu fase F2+.

## 5. Langkah bernomor
1. Mobile: ganti `lightTokens`/`darkTokens` di `theme.ts` dengan blok dari 01 §6 (key lama tetap ada). cek: `npm run typecheck` hijau.
2. Mobile: pastikan `dg` dipakai **hanya** untuk error/destruktif. Cari `colors.dg` (`grep -rn "colors.dg\|\.dg\b" mobile/src`), periksa tiap pemakaian: bila itu aksen merek, ganti ke `colors.pr`. cek: daftar file yang diubah dicatat.
3. Mobile: jalankan grep 01 §10 untuk hex lama (`8B0D1A`, `6A0A14`, `9E1F2E`, …). Ganti tiap temuan dengan token. cek: grep kosong (kecuali yang dikecualikan di 01 §10).
4. Mobile: buat `ProductMark.tsx` (glyph dua lingkaran + teks dari konstanta `PRODUCT_NAME = 'HRMS'`) sesuai 02 A-0. Belum dipasang di layar. cek: typecheck + lint hijau.
5. Mobile: font Plus Jakarta Sans sesuai 01 §1 (cek `fontSetup.ts` / `services/brandFont*` — bisa jadi sudah ada). cek: aplikasi jalan di `npx expo start --web`, teks tampil dengan font baru.
6. Mobile: jalankan semua gate. Perbarui snapshot/ekspektasi test yang hanya gagal karena warna. cek: gate hijau. **Commit:** `refactor(theme): brand scale and danger tokens`.
7. Web: ganti blok `@theme`, `:root`, dan dark di `app.css` dan `clean-ui.css` dengan isi 01 §8. cek: `npm run build` sukses.
8. Web: grep hex lama `E0182D`, `B4121F`, `C81126` di `resources/` (01 §10). Ganti dengan `var(--…)`. Untuk PDF/email (inline style wajib hex) pakai nilai baru dari 01 sesuai catatan di sana. cek: grep hanya tersisa di tempat yang diizinkan 01 §10.
9. Web: muat Plus Jakarta Sans menggantikan Inter (3 titik — lihat 01 §1/§7). cek: halaman login & dashboard tampil dengan font baru.
10. Web: buat `config/product.php` dan komponen `<x-product-mark />`. Belum dipasang di layar (F7). cek: `php artisan config:clear` lalu `php artisan tinker --execute="echo config('product.name');"` → `HRMS`.
11. Web: jalankan semua gate. cek: hijau. **Commit:** `refactor(ui): brand tokens, danger color and product font`.
12. Ambil screenshot dashboard web (manager_hrd) dan Beranda mobile, terang & gelap. Bandingkan warnanya saja dengan mockup (`web-management.html` W-SDM-01, `mobile-karyawan.html` M-05). Susunan belum sama — itu normal.

## 6. Spesifikasi per layar
Tidak ada perubahan susunan layar. Yang berubah hanya warna/font global.

## 7. Potongan kode
Gunakan blok kode lengkap di `01-token-desain.md` §6 (mobile) dan §8 (web). Jangan menulis ulang dari ingatan.

`ProductMark` (mobile) — kerangka:
```tsx
// mobile/src/components/ui/ProductMark.tsx
import Svg, { Circle } from 'react-native-svg';
export const PRODUCT_NAME = 'HRMS'; // satu-satunya tempat nama produk di aplikasi
export function ProductGlyph({ size = 22, color }: { size?: number; color: string }) {
  return (
    <Svg width={size} height={size} viewBox="0 0 24 24" fill="none" stroke={color} strokeWidth={2.4}>
      <Circle cx={9} cy={12} r={5} />
      <Circle cx={15} cy={12} r={5} />
    </Svg>
  );
}
```
`config/product.php` (web):
```php
<?php
return [
    'name' => env('PRODUCT_NAME', 'HRMS'),
    'tagline' => 'Urusan HR, lebih rapi.',
];
```

## 8. Cek lulus
- [ ] Gate web & mobile hijau.
- [ ] Grep hex lama (01 §10) bersih.
- [ ] `colors.dg`/`--danger` hanya untuk error/destruktif.
- [ ] Font Plus Jakarta Sans tampil di web & mobile.
- [ ] Belum ada perubahan susunan layar (diff hanya warna/font/token + 2 file BARU per repo).

## 9. Commit
- mobile: `refactor(theme): brand scale and danger tokens`, `feat(ui): product mark component`
- web: `refactor(ui): brand tokens, danger color and product font`, `feat(ui): product config and mark component`

## 10. Pitfalls
- ±254 pemakaian `colors.pr|dg` di mobile (01 VERIFIKASI 20). Jangan ganti massal dengan regex tanpa melihat konteks.
- `app.json` (ikon/splash) memakai hex — ganti hanya bila 01 §10 menyebutnya; ikon aplikasi baru menunggu nama produk (K2).
- Test yang membandingkan string warna/HTML lama bisa gagal — perbarui ekspektasi, jangan hapus test.
- Kontras: tombol utama di mode gelap (01 VERIFIKASI 7). Ikuti nilai di 01, jangan memilih sendiri.
