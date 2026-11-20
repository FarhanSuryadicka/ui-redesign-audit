# 01 · Token desain (warna, tipografi, radius, spasi, bayangan)

Untuk agen eksekutor. Baca `00-aturan-dan-cara-kerja.md` dulu. Dokumen ini adalah **satu-satunya daftar nilai resmi**. Kalau nilai di sini berbeda dari tebakanmu, ikuti dokumen ini. Kalau nilai di sini berbeda dari mockup, mockup menang dan kamu wajib melapor (kecuali ditandai "sengaja beda").

Sumber nilai: `ui-redesign-audit/final/assets/hr.css` (blok `:root`, `.app,:root`, `.app.dark`), `final/assets/mobile-d.css`, dan `<style>` di `final/mobile-karyawan.html`, `final/mobile-pengajuan.html`, `final/mobile-approver.html`, `final/umum.html`.

Penanda: **`VERIFIKASI:`** = nilai belum dicek di perangkat/kode nyata atau ada keputusan kecil. Jangan menebak; kerjakan seperti tertulis lalu lapor di akhir tugas.

---

## 0. Aturan emas

1. **Dilarang hex mentah di layar.** Di file layar/komponen (mobile: `src/screens/**`, `src/components/**`, `src/navigation/**`; web: `resources/views/**`) warna hanya boleh dari token:
   - Mobile: `colors.<key>` (dari `useTheme()`), `overlay.<key>`, `fixed.<key>`, `brandScale.<key>` (semuanya didefinisikan di `mobile/src/theme.ts`, bagian 6).
   - Web: `var(--nama)` (didefinisikan di `web/resources/css/clean-ui.css` dan `app.css`, bagian 8).
2. **Satu-satunya tempat hex boleh ditulis** = file definisi token: `mobile/src/theme.ts`, `web/resources/css/clean-ui.css` (blok `:root` dan `:root[data-theme=dark]`), `web/resources/css/app.css` (blok `@theme`).
3. Pengecualian yang diizinkan (bukan hex mentah): `rgba(255,255,255,x)` dan `rgba(0,0,0,x)` di atas kartu hero/foto/kamera. Di mobile tetap dipakai lewat `overlay.*` (bagian 2.10 dan 6). Di web boleh ditulis langsung di CSS.
4. **Warna merek (merah) hemat.** Merah produk = tombol utama, logo, kartu hero, tombol scan, tab/menu aktif, badge hitungan, link. **Bukan** untuk error, tolak, hapus, keluar, gagal, lewat batas.
5. **Error/destruktif = `danger` (`#B3400C`, oranye-bata), selalu ikon + teks.**
6. **Status selalu ikon/titik + teks**, tidak pernah warna saja.
7. **Satu warna produk untuk semua perusahaan.** Tidak ada tema per tenant.
8. Gelap/terang: setiap token punya nilai terang dan gelap. Komponen **tidak boleh** memilih warna berdasar `dark` boolean; ia hanya memakai token (token yang berganti nilai).

---

## 1. Tipografi

### 1.1 Font
- Keluarga: **Plus Jakarta Sans**, bobot 400, 500, 600, 700, 800. Mono (kode/NIK/ID): **JetBrains Mono** 500.
- Mobile: sudah terpasang (`mobile/src/fontSetup.ts` + `mobile/src/services/brandFont.ts`, nama keluarga `PlusJakartaSans_400Regular` … `PlusJakartaSans_800ExtraBold`). **Tidak perlu diubah.** `fontSetup.ts` otomatis memasang `fontFamily` ke semua `StyleSheet.create` yang punya `fontWeight`. Gaya inline (objek langsung di prop `style`) tidak tercakup: untuk itu pakai `font.bold` dst. dari `theme.ts`.
- Web: **saat ini Inter. Ganti ke Plus Jakarta Sans** di tiga tempat:
  1. `web/resources/views/layouts/app.blade.php` baris `<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">` → ganti seluruh isi `href` menjadi `https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500;600&display=swap`. (`layouts/auth.blade.php` **sudah** memakai Plus Jakarta Sans; jangan diubah.)
  2. `web/resources/css/app.css` baris 1 `@import url('https://fonts.googleapis.com/css2?family=Inter:...` → ganti menjadi `@import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;500;600&display=swap');`
  3. `web/resources/css/clean-ui.css` baris 20 (`body{font-family:'Inter',...`) → ganti `'Inter'` menjadi `'Plus Jakarta Sans'` (sisanya tetap). Kode lengkapnya ada di bagian 8.3.

### 1.2 Angka tabular (`num`)
Semua angka yang berubah/dibandingkan (jam, durasi, uang, jumlah, tabel, KPI, nomor) wajib tabular.
- Web: kelas `.num` (sudah ada: `font-variant-numeric:tabular-nums`). Pakai di `<td>`, `.v` KPI, jam.
- Mobile: `...num` dari `theme.ts` = `{ fontVariant: ['tabular-nums'] }`. Contoh: `style={[styles.clock, num]}`.
- VERIFIKASI: pastikan Plus Jakarta Sans mendukung fitur `tnum` di perangkat (cek jam digital tidak "bergoyang" saat detik berganti). Jika tidak, lapor; jangan ganti font.

### 1.3 Skala tipografi MOBILE (nilai RN)
`letterSpacing` RN dalam px (= em × ukuran). Bobot `'400'…'800'`.

| Nama (`tp.*`) | fontSize | fontWeight | letterSpacing | lineHeight | Pakai untuk |
|---|---|---|---|---|---|
| `clock` | 50 | 800 | -2.25 | 50 | Jam besar di HeroCard (`.heroP .clk`) |
| `clockSm` | 30 | 800 | -1.2 | 32 | Jam di bar ringkas (`.dm-mini .t`) |
| `successTime` | 42 | 800 | -2.1 | 44 | Jam di layar absen berhasil |
| `bigNum` | 24 | 800 | -0.72 | 26 | Angka besar di bento tile (`.D-t .big`) |
| `kpi` | 20 | 800 | -0.6 | 22 | Angka ringkasan 4 kolom (`.dm-sum4 b`) |
| `title` | 19 | 800 | -0.38 | 24 | Judul layar (`.mh2 h5`) |
| `titleSm` | 17 | 800 | -0.34 | 22 | Judul di header kecil (`.dm-top h5`), judul sheet |
| `greetName` | 16 | 700 | -0.16 | 20 | Nama di sapaan Beranda (`.D-hd b`) |
| `section` | 14.5 | 700 | 0 | 20 | Judul bagian ("Pengajuan saya") |
| `rowTitle` | 13.5 | 700 | 0 | 18 | Judul baris daftar/kartu |
| `body` | 13.5 | 400 | 0 | 20 | Paragraf |
| `label` | 12.5 | 700 | 0 | 16 | Label field, tombol kecil |
| `meta` | 12 | 400 | 0 | 16 | Sub-judul baris, hint (warna `mut3`) |
| `caption` | 11.5 | 600 | 0 | 15 | Pill, catatan kecil |
| `micro` | 10.5 | 700 | 0 | 13 | Label tab bar, nama hari strip |
| `badge` | 9.5 | 800 | 0 | 12 | Angka badge tab |
| `button` | 14.5 | 800 | 0 | 18 | Teks tombol (tombol kecil 13) |
| `chip` | 12.5 | 600 | 0 | 16 | Chip/segmen |
| `eyebrow` | 11 | 800 | 1.32 | 14 | Teks kapital kecil ("TANTANGAN 1 DARI 2", `textTransform:'uppercase'`) |

### 1.4 Skala tipografi WEB (CSS)
Dasar `body`: 14px, line-height 1.45 (mockup `hr.css` `body{font-size:14px;line-height:1.45}`).

| Elemen | Ukuran | Bobot | letter-spacing | Kelas mockup |
|---|---|---|---|---|
| H1 judul halaman | 24px | 800 | -.025em | `.ph h3` |
| Sub-judul halaman | 13.5px | 400 | 0 (warna `--text-2`) | `.ph p` |
| Judul modal | 17px | 800 | -.01em | `.modal .mh h4` |
| Judul kartu | 14.5px | 700 | -.01em | `.card .ch h4` |
| Angka KPI | 28px | 800 | -.03em | `.kpi .v` |
| Angka besar sekunder | 30px | 800 | -.03em | `.big-n` |
| Tabel isi | 13px | 400/500 | 0 | `.tbl` |
| Tabel header | 11px, kapital | 700 | .05em | `.tbl th` |
| Label field | 12.5px | 700 | 0 | `.fld label` |
| Hint/bantuan | 11.5px | 400 | 0 | `.fld .hint` |
| Tombol | 13px (`.sm` 12, `.lg` 14) | 700 | 0 | `.btn` |
| Status pill | 11.5px | 700 | 0 | `.st` |
| Menu sidebar | 13.5px (aktif 700) | 500 | 0 | `.side a.nv` |
| Grup sidebar | 10.5px kapital | 700 | .08em | `.side .grp` |
| Kecil | 12px / 11px | — | — | `.small` / `.xs` |

---

## 2. Tabel token lengkap

Kolom: **Token** (nama CSS mockup) · **Mobile key** (`theme.ts`) · **Web var** (`clean-ui.css`) · **Terang** · **Gelap** · **Pakai / JANGAN pakai**.
Nilai gelap berasal dari `.app.dark` di `hr.css` kecuali ada catatan.

### 2.1 Skala merek (sama di terang & gelap; dipakai untuk gradasi dan turunan)

| Token | Mobile key | Web var | Nilai | Pakai |
|---|---|---|---|---|
| `--brand-50` | `brand50` | `--brand-50` | `#FDEBEC` | Latar sangat muda (tile merah, baris belum dibaca) |
| `--brand-100` | `brand100` | `--brand-100` | `#F6DADD` | Ujung gradasi monogram, garis halus merah |
| `--brand-200` | `brand200` | `--brand-200` | `#F0A3AA` | Dekorasi |
| `--brand-300` | `brand300` | `--brand-300` | `#E5656F` | Dekorasi. **JANGAN** teks putih di atasnya (3,27:1) |
| `--brand-400` | `brand400` | `--brand-400` | `#D6343F` | **Titik terang gradasi hero** (`radial-gradient` stop 0%) |
| `--brand-450` | `brand450` | `--brand-450` | `#C4283A` | Dasar lingkaran foto (sukses/verifikasi), avatar approver |
| `--brand-500` | `brand500` = `pr` terang | `--brand-500` | `#BE1E2D` | **Warna produk utama**: tombol utama, tab aktif, scan, badge |
| `--brand-600` | `brand600` | `--brand-600` | `#A3192A` | Hover/pressed tombol; titik tengah gradasi hero; ikon di tile merah |
| `--brand-700` | `brand700` | `--brand-700` | `#8E1622` | Teks merah tua; teks tombol putih di atas hero; link kuat |
| `--brand-750` | `brand750` | `--brand-750` | `#6E111B` | Ujung gelap lingkaran foto |
| `--brand-800` | `brand800` | `--brand-800` | `#5B0F17` | **Titik gelap gradasi hero** (stop 100%) |
| `--brand-900` | `brand900` | `--brand-900` | `#3A0A10` | Ujung gelap layar verifikasi |

### 2.2 Merek semantik

| Token | Mobile key | Web var | Terang | Gelap | Pakai / JANGAN |
|---|---|---|---|---|---|
| `--brand` | `pr` | `--pr` | `#BE1E2D` | `#E5484D` | Isi tombol utama, tab aktif, scan, badge, ikon menu aktif, link. **JANGAN** untuk error/tolak. |
| `--brand-hover` | `prh` | `--prh` | `#A3192A` | `#F06A6E` | Hover (web), pressed (mobile) tombol utama |
| `--brand-strong` | `prd` | `--prd` | `#8E1622` | `#FF8589` | Teks merah di atas latar muda (`prs`), teks tombol "light" |
| `--brand-soft` | `prs` | `--prs` | `#FCEBEC` | `rgba(229,72,77,.14)` | Latar item aktif, tombol "soft", chip terpilih. **JANGAN** untuk latar pesan error. |
| — | `unr` | `--unr` | `#FCEBEC` | `rgba(229,72,77,.14)` | Latar baris belum dibaca |
| — | `prb` | `--prb` | `rgba(190,30,45,.24)` | `rgba(229,72,77,.34)` | Garis tepi tipis merah (web) |
| `--brand-deep` | `brand800`/`brand900` | `--brand-800` | `#5B0F17` | `#3A0A10` | Hanya untuk gradasi |

### 2.3 Danger (error/destruktif) — BUKAN merah produk

| Token | Mobile key | Web var | Terang | Gelap | Pakai / JANGAN |
|---|---|---|---|---|---|
| `--danger` | `dg` (alias `colors.danger`) | `--dg` | `#B3400C` | `#FB923C` | Pesan gagal, tombol Tolak/Hapus/Keluar, teks error field, absen gagal, bar lewat batas, status "Ditolak/Gagal/Alpa". Selalu dengan ikon + teks. |
| `--danger-soft` | `dgs` | `--dgs` | `#FDECE4` | `rgba(251,146,60,.12)` | Latar pesan error/chip "Ditolak" |

Aturan pasangan: `danger` (oranye-bata) harus **terlihat berbeda** dari `pr` (merah). Jika dua elemen berdampingan (mis. tombol utama dan tombol Tolak), tombol Tolak = isi `dg`, tombol utama = isi `pr`.

### 2.4 Status (ok / warn / info / violet / neutral) dan versi soft

| Token | Mobile key | Web var | Terang | Gelap | Arti & pakai |
|---|---|---|---|---|---|
| `--ok` | `ok` | `--ok` | `#15803D` | `#4ADE80` | Berhasil, hadir, disetujui, tepat waktu |
| `--ok-soft` | `oks` | `--oks` | `#E7F6EC` | `rgba(74,222,128,.12)` | Latar pill/ikon ok |
| `--warn` | `wr` | `--wr` | `#B45309` | `#FBBF24` | Menunggu, terlambat, perhatian, di luar area |
| `--warn-soft` | `wrs` | `--wrs` | `#FEF3E2` | `rgba(251,191,36,.12)` | Latar pill/ikon warn |
| `--info` | `inf` | `--in` | `#1D4ED8` | `#93B4FF` | Informasi, diproses, cuti (jenis) |
| `--info-soft` | `infs` | `--ins` | `#E8EEFD` | `rgba(147,180,255,.12)` | Latar pill/ikon info |
| `--violet` | `acc` | `--vi` | `#6D28D9` | `#C4B5FD` | Aksen jenis status khusus (izin terlambat, sakit) |
| `--violet-soft` | `accs` | `--vis` | `#F1EBFD` | `rgba(196,181,253,.12)` | Latar violet |
| `--neutral` | `nt` | `--nt` | `#52525B` | `#A1A1AA` | Status netral (Draf, Dibatalkan, Selesai) |
| `--neutral-soft` | `nts` | `--nts` | `#F1F1F3` | `#26262B` | Latar netral |

JANGAN: memakai `ok` untuk tombol "Setujui" besar di mobile (tombol Setujui = `pr`); `ok` hanya untuk status/ikon/progres.

### 2.5 Tile pastel (bento, ikon akses cepat)

| Token | Mobile key (bg / ink) | Web var (bg) | Terang bg | Terang ink | Gelap bg | Gelap ink |
|---|---|---|---|---|---|---|
| `--tile1` merah | `tileRed` / `tileRedInk` | `--tile1` | `#FDEBEC` | `#A3192A` | `#1F1F23` | `#FDA4AF` |
| `--tile2` hijau | `tileGreen` / `tileGreenInk` | `--tile2` | `#E9F5EE` | `#166534` | `#1F1F23` | `#86EFAC` |
| `--tile3` amber | `tileAmber` / `tileAmberInk` | `--tile3` | `#FEF3E2` | `#92400E` | `#1F1F23` | `#FCD34D` |
| `--tile4` indigo | `tileIndigo` / `tileIndigoInk` | `--tile4` | `#ECEEFC` | `#3730A3` | `#1F1F23` | `#A5B4FC` |

VERIFIKASI: mockup gelap memakai `#26262B` untuk ikon-kotak di dalam kartu (`.ic.rs`) dan `#1F1F23` untuk tile bento (`.tk-*`). Di dokumen ini disederhanakan menjadi satu nilai `#1F1F23`. Bandingkan di mode gelap; jika ikon-kotak di dalam kartu terlalu menyatu, pakai `colors.s3` (`#26262B`) khusus untuk `IconTile`.

### 2.6 Permukaan, teks, garis

| Token | Mobile key | Web var | Terang | Gelap | Pakai / JANGAN |
|---|---|---|---|---|---|
| latar mobile | `bg` | — | `#F6F3F1` | `#0E0E10` | Latar semua layar mobile (`.vD .scr`). Hangat sedikit. |
| `--bg` (web) | — | `--bg` | `#F3F4F6` | `#0E0E10` | Latar halaman web (di belakang kartu & sidebar mengambang) |
| `--surface` | `sf` | `--sf` | `#FFFFFF` | `#18181B` | Kartu, input, sheet, modal |
| `--surface-2` | `s2` | `--sf2` | `#F7F7F8` | `#1F1F23` | Header tabel, baris hover, kotak meta di dalam kartu, area dropzone |
| `--surface-3` | `s3` (= `mt`) | `--mt` | `#EFEFF1` | `#26262B` | Latar segmented, track progres, skeleton, tombol nonaktif |
| `--text` | `ink` | `--ink` | `#18181B` | `#F4F4F5` | Teks utama, judul |
| `--text-2` | `mut` | `--mut` | `#52525B` | `#B4B4BC` | Teks sekunder (paragraf, label bantu) |
| `--text-3` | `mut3` (= `fnt`) | `--fnt` | `#8A8A93` | `#7A7A84` | Teks tersier: keterangan kecil, waktu, placeholder. Kontras rendah (3,4:1 terang): **hanya** untuk info tambahan ≥12px, **jangan** untuk info penting/angka/error. |
| `--border` | `ln` | `--ln` | `#EAEAEC` | `#2A2A30` | Garis kartu, pemisah baris |
| `--border-strong` | `ln2` | `--ln2` | `#D9D9DE` | `#3A3A42` | Garis input, checkbox, handle sheet |
| web ink2 | — | `--ink2` | `#3F3F46` | `#D4D4D8` | Teks menu sidebar, teks tabel sekunder |
| inversi | `inv` / `onInv` | `--inv` / `--on-inv` | `#18181B` / `#FFFFFF` | `#F4F4F5` / `#18181B` | Chip aktif, tombol "dark", hari terpilih di strip, snackbar, bar bulk. Teks di atasnya = `onInv`. |
| permukaan gelap tetap | `dk` | — | `#18181B` | `#26262B` | Kartu "dark" (`Card variant="dark"`); teksnya `onAccent` |
| teks di atas isi | `onAccent` | `#fff` langsung | `#FFFFFF` | `#FFFFFF` | Teks/ikon di atas `pr`, `ok`, `dk` |
| teks di atas `dg` | `onDg` | `#fff` langsung | `#FFFFFF` | `#450A0A` | Teks di atas isi `dg` (snackbar error). Tombol Tolak/Hapus memakai `fixed.dangerFill` + `onAccent`, bukan `dg`. |
| cincin fokus netral | `ring` | `--focus-neutral` | `rgba(24,24,27,.14)` | `rgba(244,244,245,.14)` | Cincin 3px di sekeliling input yang fokus (netral, bukan merah) |
| kotak ikon di tile | `tileIconBg` | — | `rgba(255,255,255,.75)` | `rgba(255,255,255,.08)` | Latar kotak ikon 34px di dalam tile bento |
| aksi snackbar | `snackAction` | — | `#FCA5A5` | `#BE1E2D` | Teks aksi "Batalkan" di snackbar (latar snackbar = `inv`) |

### 2.7 Tab bar mobile & badge

| Mobile key | Terang | Gelap | Pakai |
|---|---|---|---|
| `navBg` | `#FFFFFF` | `#1C1C20` | Latar tab bar melayang |
| `navOff` | `#71717A` | `#A1A1AA` | Ikon+label tab tidak aktif |
| `navOn` | `#BE1E2D` | `#F87171` | Ikon+label tab aktif |
| `badge` | `#E5484D` | `#E5484D` | Latar badge angka (teks `onAccent`) |

VERIFIKASI (sengaja beda dari mockup): mockup memakai `#A1A1AA` (terang) dan `#71717A` (gelap) untuk tab tidak aktif; kontrasnya 2,56:1 dan 3,51:1 (gagal untuk label kecil). Dokumen ini membaliknya menjadi `#71717A` (4,83:1) dan `#A1A1AA` (6,63:1). Jika pemilik ingin tampilan persis mockup, ubah dua nilai itu saja.

### 2.8 Permukaan kartu hero (selalu gelap-merah, sama di terang & gelap)

| Mobile key | Nilai | Pakai |
|---|---|---|
| `heroText` | `#FFFFFF` | Teks utama di atas hero |
| `heroSoft` | `rgba(255,255,255,0.85)` | Tanggal, shift |
| `heroMuted` | `rgba(255,255,255,0.75)` | Label kecil di kotak Masuk/Pulang |
| `heroFaint` | `rgba(255,255,255,0.65)` | Teks "WIB" |
| `heroNegative` | `#FCA5A5` | Titik "di luar area / libur" |
| `heroLine` | `rgba(255,255,255,0.16)` | Garis cincin dekoratif |
| `warnAccent` | `#FBBF24` | Titik status peringatan di hero |
| `fixed.liveGreen` | `#4ADE80` | Titik status hijau (live) di hero |

### 2.9 Dekorasi tetap (tidak berganti terang/gelap) — `fixed`

| Key | Nilai | Pakai |
|---|---|---|
| `fixed.camera` | `#121317` | Latar layar kamera, satu nilai untuk terang dan gelap. VERIFIKASI: mockup gelap memakai `#0A0A0C` |
| `fixed.cameraDim` | `rgba(10,10,12,0.55)` | Gelapkan area di luar oval |
| `fixed.liveGreen` | `#4ADE80` | Oval lolos, titik live |
| `fixed.accentPink` | `#F87171` | (nama lama dipertahankan) aksen merah muda di atas gelap |
| `fixed.successFrom/Mid/To` | `#16A34A` / `#15803D` / `#052E16` | Gradasi layar absen berhasil (hijau) |
| `fixed.warnFrom/Mid/To` | `#F59E0B` / `#B45309` / `#3B1D05` | Gradasi layar "tercatat, menunggu review" |
| `fixed.infoFrom/Mid/To` | `#2563EB` / `#1E3A8A` / `#0B1437` | Gradasi layar info (jarang) |
| `fixed.dangerFrom/Mid/To` | `#7D2D08` / `#481A05` / `#1B0A0D` | Gradasi layar absen gagal (turunan `danger` dicampur hitam, dari mockup `.dm-bad`) |
| `fixed.dangerFill` | `#B3400C` | Isi tombol danger (Tolak/Hapus) di terang & gelap; teks `onAccent` (5,74:1) |
| `fixed.amberSoft` / `fixed.amberInk` | `#FDE68A` / `#7C2D12` | Pill/tombol peringatan di atas hero ("Absen di luar area"), ujung progres |
| `fixed.mintSoft` | `#86EFAC` | Ujung progres selesai, ikon lolos di dock kamera |
| `fixed.amberText` / `fixed.orangeText` | `#FCD34D` / `#FDBA74` | Teks pill "perhatian"/"gagal" di dock kamera |
| `fixed.thumbIndigoFrom/To` | `#3730A3` / `#6366F1` | Thumbnail kartu pengumuman jenis lembur/info |
| `fixed.thumbGreenFrom/To` | `#166534` / `#22C55E` | Thumbnail kartu jenis sukses/kesehatan |
| `fixed.onPrimary` | `#FFFFFF` | Nama lama untuk putih |
| `fixed.navInactive` | `#71717A` | **Tidak dipakai lagi** (diganti `colors.navOff`); dipertahankan agar import lama tidak error |
| `fixed.successHero` / `fixed.dangerHero` | `#15803D` / `#B3400C` | Nama lama, pakai untuk ikon di atas layar hasil |

### 2.10 Overlay transparan — `overlay` (mobile)

| Key | Nilai | Pakai |
|---|---|---|
| `overlay.w045` | `rgba(255,255,255,0.045)` | Garis tekstur diagonal hero |
| `overlay.w12` | `rgba(255,255,255,0.12)` | Lingkaran cahaya hero, ikon "glass" |
| `overlay.w14` | `rgba(255,255,255,0.14)` | Pill lokasi di hero, tombol kamera |
| `overlay.w16` | `rgba(255,255,255,0.16)` | Cincin dekoratif, tombol "glass" |
| `overlay.w20` | `rgba(255,255,255,0.2)` | Tombol hero nonaktif |
| `overlay.w07` / `overlay.w08` | `rgba(255,255,255,0.07)` / `0.08` | Baris di dock kamera / garis tipis dock |
| `overlay.w18` | `rgba(255,255,255,0.18)` | Cincin di sekeliling lencana sukses, pill hasil |
| `overlay.w50` | `rgba(255,255,255,0.5)` | Garis tepi baris aktif di dock, garis putus-putus "Tambah foto" |
| `overlay.k20` | `rgba(0,0,0,0.2)` | Kotak Masuk/Pulang di hero |
| `overlay.k25` | `rgba(0,0,0,0.25)` | Track bilah progres di hero |
| `overlay.dock` | `rgba(20,20,24,0.88)` | Panel bawah layar kamera |
| `overlay.okPill` / `overlay.warnPill` | `rgba(21,128,61,0.92)` / `rgba(180,83,9,0.94)` | Pill lokasi di atas kamera |
| `overlay.mintBg` / `amberBg` / `orangeBg` | `rgba(74,222,128,0.2)` / `rgba(251,191,36,0.2)` / `rgba(251,146,60,0.2)` | Latar pill lolos / perhatian / gagal di dock kamera |
| `overlay.k28` | `rgba(0,0,0,0.28)` | Latar elemen di atas hero |
| `overlay.scrim` | `rgba(0,0,0,0.45)` | Latar gelap di belakang bottom sheet/modal |

### 2.11 Web tambahan

| Web var | Terang | Gelap | Pakai |
|---|---|---|---|
| `--side` | `#FFFFFF` | `#121214` | Latar sidebar (mengambang) |
| `--side-text` | `#3F3F46` | `#A1A1AA` | Teks menu sidebar |
| `--side-active-bg` | `#FCEBEC` | `#232328` | Latar menu aktif |
| `--side-active` | `#BE1E2D` | `#FFFFFF` | Teks/ikon menu aktif |
| `--shadow` | `0 1px 2px rgba(16,24,40,.04),0 4px 16px rgba(16,24,40,.05)` | `none` | Kartu, sidebar, KPI |
| `--shadow-lg` | `0 24px 48px -16px rgba(16,24,40,.22)` | `0 24px 48px -16px rgba(0,0,0,.6)` | Modal, drawer, toast, dropdown |
| `--focus` | `0 0 0 3px color-mix(in srgb,#BE1E2D 25%,transparent)` | sama dengan `#E5484D` 25% | Cincin fokus form di dalam aplikasi |
| `--focus-neutral` | `0 0 0 3px color-mix(in srgb,#18181B 14%,transparent)` | `#F4F4F5` 14% | Cincin fokus form login/2FA (netral) |
| `--r-xl` / `--r-lg` / `--r-md` / `--r-sm` / `--r-pill` | `24px` / `18px` / `12px` / `8px` / `999px` | sama | Radius (bagian 4) |
| `--page-*` | hanya pembungkus dokumen mockup | | **Jangan** dipakai di aplikasi |

---

## 3. Resep gradasi hero, tekstur, cincin

Dipakai oleh: HeroCard Beranda, bar ringkas, header login mobile, panel kiri login web, kartu ringkasan approver, layar verifikasi, layar sukses/gagal (varian warna).

### 3.1 CSS persis (web & acuan mobile)
```css
/* gradasi hero (terang DAN gelap sama; hanya bayangan berbeda) */
background: radial-gradient(120% 90% at 85% 10%, #D6343F 0%, #A3192A 45%, #5B0F17 100%);
/* = radial-gradient(120% 90% at 85% 10%, var(--brand-400) 0%, var(--brand-600) 45%, var(--brand-800) 100%) */

/* tekstur garis diagonal: pseudo-elemen ::before menutupi seluruh kartu */
.hero::before{
  content:""; position:absolute; inset:0; border-radius:inherit; pointer-events:none;
  background:repeating-linear-gradient(115deg, rgba(255,255,255,.045) 0 2px, transparent 2px 18px);
}

/* dua cincin dekoratif di pojok kanan atas (elemen .rings > i + i) */
.rings i:nth-child(1){position:absolute; right:-70px; top:-40px; width:260px; height:260px; border-radius:50%; border:1px solid rgba(255,255,255,.16)}
.rings i:nth-child(2){position:absolute; right:-30px; top:0;     width:180px; height:180px; border-radius:50%; background:radial-gradient(circle, rgba(255,255,255,.12), transparent 70%)}
/* wadah .rings: position:absolute; inset:0; border-radius:28px; overflow:hidden; pointer-events:none */

/* bayangan */
box-shadow: 0 18px 36px -18px rgba(142,22,34,.7);   /* mode terang */
box-shadow: none;                                    /* mode gelap */
```
Catatan: `hr.css` juga punya gradasi `linear-gradient(155deg,var(--brand-750),var(--brand-600) 55%,var(--brand-450))` untuk `.heroP`. **Itu ditimpa** oleh `mobile-d.css` (`.vD .heroP`), jadi yang berlaku adalah `radial-gradient` di atas. Jangan pakai versi `linear-gradient 155deg`.

Variasi radial (sama rumus, titik pusat/ukuran beda):

| Pemakaian | CSS | Mobile (cx, cy, rx, ry) | Stop |
|---|---|---|---|
| Hero Beranda, login, panel login web | `radial-gradient(120% 90% at 85% 10%, …)` | `0.85, 0.10, 1.20, 0.90` | `0` brand400, `0.45` brand600, `1` brand800 |
| Bar ringkas, ilustrasi, kartu detail approver | `radial-gradient(120% 120% at 85% 0%, …)` | `0.85, 0.00, 1.20, 1.20` | sama |
| Layar verifikasi wajah | `radial-gradient(120% 70% at 50% 28%, brand-400 0%, brand-600 38%, brand-900 100%)` | `0.50, 0.28, 1.20, 0.70` | `0` brand400, `0.38` brand600, `1` brand900 |
| Sukses (hijau) | `radial-gradient(120% 70% at 50% 25%, #16A34A 0%, #15803D 40%, #052E16 100%)` | `0.50, 0.25, 1.20, 0.70` | `0` successFrom, `0.40` successMid, `1` successTo |
| Menunggu review (amber) | sama, warnFrom/Mid/To | sama | sama |
| Gagal | `radial-gradient(120% 100% at 85% 0%, #7D2D08 0%, #481A05 50%, #1B0A0D 100%)` | `0.85, 0.00, 1.20, 1.00` | `0` dangerFrom, `0.50` dangerMid, `1` dangerTo |

### 3.2 Resep React Native (tanpa dependensi baru)
`expo-linear-gradient` **tidak** terpasang. `react-native-svg` sudah terpasang dan sudah dipakai (`HeroCard.tsx`). Gradasi dan tekstur dibuat dengan SVG: komponen `BrandSurface` (dispesifikasikan di `02-komponen.md`, bagian M-A). Rumus SVG:
```tsx
<RadialGradient id="g" cx="0.85" cy="0.1" rx="1.2" ry="0.9" fx="0.85" fy="0.1" gradientUnits="objectBoundingBox">
  <Stop offset="0" stopColor={colors.brand400} />
  <Stop offset="0.45" stopColor={colors.brand600} />
  <Stop offset="1" stopColor={colors.brand800} />
</RadialGradient>
<Pattern id="stripes" patternUnits="userSpaceOnUse" width="18" height="18" patternTransform="rotate(25)">
  <Rect x="0" y="0" width="2" height="18" fill={overlay.w045} />
</Pattern>
```
`rotate(25)` = setara `repeating-linear-gradient(115deg …)` (garis tegak lurus arah 115°). VERIFIKASI: tampilan `rx/ry` pada `RadialGradient` dengan `objectBoundingBox` di iOS dan Android; bila elips tidak sesuai mockup, ganti ke `gradientUnits="userSpaceOnUse"` dengan `rx = 1.2 × lebar`, `ry = 0.9 × tinggi` (px). Lihat juga `02-komponen.md`.

---

## 4. Radius, spasi, bayangan, ikon

### 4.1 Radius
| Elemen | Mobile (px) | Web | Key / var |
|---|---|---|---|
| Hero, kartu hero, ilustrasi | 28 (login header bawah 38, mini 26) | — | `radius.cardLarge` = 28 |
| Sheet bawah | 32 (sudut atas) | — | `radius.sheet` = 32 |
| Kartu bento / dm-card / tile | 22 | — | `radius.cardMd` = 22 |
| Kartu daftar / strip minggu / kartu pengumuman | 20 | — | `radius.card` = 20 |
| Tombol utama mobile | 20 | — | `radius.button` = 20 |
| Tombol di dalam hero (putih) | 999 (pill) | — | `radius.pill` |
| Input mobile | 16 | — | `radius.input` = 16 |
| Segmented luar / dalam | 14 / 10 | — | literal di komponen Segmented |
| Ikon-kotak (IconTile 38px) | 13 | — | `radius.tile` = 13 |
| Chip, status pill, badge | 999 | 999 | `radius.chip` = `radius.pill` = 999 |
| Tab bar melayang | 24 | — | literal 24 di CustomTabBar |
| Tombol scan tengah | 19 (54×54) | — | literal 19 |
| Kartu web | — | 18 | `--r-lg` |
| Sidebar web / panel kiri login | — | 24 | `--r-xl` |
| Modal web | — | 20 | literal 20 |
| Drawer web | — | 20 di sisi kiri (`20px 0 0 20px`) | literal |
| Input web | — | 10 | literal 10 |
| Tombol web | — | 999 | `--r-pill` |
| Tile ikon web (`.ai`) | — | 12 | literal 12 |
| Tag kecil | — | 6 | literal 6 |
| Command palette | — | 18 | literal 18 |

### 4.2 Skala spasi
Kelipatan 4 diutamakan; mockup juga memakai 6, 10, 14, 18 untuk celah kecil.

| Nama | Nilai | Pakai |
|---|---|---|
| `space.xs` | 4 | Celah ikon-teks sangat rapat |
| `space.sm` | 8 | Celah chip, celah tombol berdampingan |
| `space.md` | 12 | **Celah antar-kartu/blok layar mobile** (`sectionGap` = 12), padding kartu kecil |
| `space.lg` | 16 | **Gutter layar mobile** (`screenGutter` = 16), padding kartu sedang |
| `space.xl` | 20 | Padding sheet samping 18 (pakai 18), padding header |
| `space.xxl` | 24 | Jarak besar |
| baris daftar | vertikal 11, celah 12 | `.mrow`, `.dm-row` |
| padding kartu | 14 (daftar), 16 (form/bento), 18 (hero) | |
| Web: padding konten | 28 samping, 6 atas, 28 bawah | `.content` |
| Web: celah grid | 14 | `.g` |
| Web: padding kartu | 18 | `.card` |
| Web: tinggi minimal input | 40 | `.inp` |

### 4.3 Bayangan
| Nama | Nilai CSS | RN (`shadows.*`) |
|---|---|---|
| Kartu web | `0 1px 2px rgba(16,24,40,.04),0 4px 16px rgba(16,24,40,.05)` | tidak dipakai (kartu mobile tanpa bayangan, hanya garis `ln`) |
| Modal/drawer/toast web | `0 24px 48px -16px rgba(16,24,40,.22)` | — |
| Tab bar | `0 12px 30px -10px rgba(0,0,0,.25)` | `shadows.nav`: color `#000`, offset `{0,12}`, opacity .25, radius 15, elevation 10 |
| Tombol utama mobile | `0 10px 20px -8px color-mix(in srgb,brand-500 55%,transparent)` | `shadows.cta`: color `brand500`, offset `{0,10}`, opacity .55, radius 10, elevation 6 |
| Tombol scan | `0 0 0 5px <bg halaman>, 0 10px 20px -6px brand-500 60%` | cincin = `borderWidth:5, borderColor: colors.bg`; `shadows.fab`: color `brand500`, offset `{0,10}`, opacity .6, radius 10, elevation 10 |
| Hero (terang) | `0 18px 36px -18px rgba(142,22,34,.7)` | `shadows.hero`: color `brand700`, offset `{0,18}`, opacity .7, radius 18, elevation 8. **Gelap: tidak ada.** |
| Sheet bawah | `0 -10px 40px rgba(0,0,0,.2)` | `shadows.sheet`: color `#000`, offset `{0,-10}`, opacity .2, radius 20, elevation 16 |

### 4.4 Ikon
- Set ikon: mobile `lucide-react-native` (sudah ada); web sprite SVG `<svg class="ic"><use href="#i-nama"/></svg>` (gaya Lucide, viewBox 24, `stroke-width: 2`, bulat).
- Ukuran: **sm 14, md 18 (default), lg 22, xl 28**. Ikon tab = 22; ikon scan = 28; ikon di dalam pill status = 12–14; ikon di dalam ikon-kotak 38px = 18.
- Mobile `strokeWidth` = 2 (aktif tab boleh 2.2). Web `.ic` = `stroke-width:2` (saat ini 1.75; ubah, bagian 8.3).
- Daftar nama ikon mockup ada di `ui-redesign-audit/final/assets/hr.js` (objek `I`). Pemetaan ke sprite web ada di `02-komponen.md` bagian W-A.

---

## 5. Pemetaan LAMA → BARU: mobile `theme.ts`

Semua key lama **dipertahankan** (kode layar yang ada tidak boleh pecah). Key baru ditambahkan. Kolom "Aksi" menjelaskan perubahan perilaku.

| Key lama | Nilai lama (terang / gelap) | Nilai baru (terang / gelap) | Aksi |
|---|---|---|---|
| `bg` | `#F5F2ED` / `#0F0B0A` | `#F6F3F1` / `#0E0E10` | Ganti nilai |
| `sf` | `#FFFDFA` / `#1B1513` | `#FFFFFF` / `#18181B` | Ganti nilai |
| `ink` | `#1A1412` / `#F3ECE8` | `#18181B` / `#F4F4F5` | Ganti nilai |
| `mut` | `#6B635E` / `#A99D97` | `#52525B` / `#B4B4BC` | Ganti nilai |
| `ln` | `#E8E0D7` / `#2E2523` | `#EAEAEC` / `#2A2A30` | Ganti nilai |
| `mt` | `#ECE6DF` / `#2A211F` | `#EFEFF1` / `#26262B` | Ganti nilai (sama dengan `s3`) |
| `unr` | `#FFF6F6` / `#241918` | `#FCEBEC` / `rgba(229,72,77,.14)` | Ganti nilai |
| `pr` | `#8B0D1A` / `#C01A30` | `#BE1E2D` / `#E5484D` | Ganti nilai (**maroon tua → merah produk**) |
| `prd` | `#6A0A14` / `#FFB3BC` | `#8E1622` / `#FF8589` | Ganti nilai |
| `prs` | `#F3E3E4` / `#3A171B` | `#FCEBEC` / `rgba(229,72,77,.14)` | Ganti nilai |
| `ok` | `#1F5B41` / `#7BE0A8` | `#15803D` / `#4ADE80` | Ganti nilai |
| `oks` | `#E2EFE6` / `#15302A` | `#E7F6EC` / `rgba(74,222,128,.12)` | Ganti nilai |
| `wr` | `#7A4F0E` / `#F2C46B` | `#B45309` / `#FBBF24` | Ganti nilai |
| `wrs` | `#F6ECD6` / `#382B12` | `#FEF3E2` / `rgba(251,191,36,.12)` | Ganti nilai |
| `dg` | `#9E1F2E` / `#FF8A96` | `#B3400C` / `#FB923C` | Ganti nilai (**merah → oranye-bata**) |
| `dgs` | `#F7E3E5` / `#3A171B` | `#FDECE4` / `rgba(251,146,60,.12)` | Ganti nilai |
| `dk` | `#1C1513` / `#2B211E` | `#18181B` / `#26262B` | Ganti nilai |
| `inf` | `#1D4ED8` / `#93B4FD` | `#1D4ED8` / `#93B4FF` | Gelap: ganti `#93B4FD` → `#93B4FF` |
| `infs` | `#E6EDFD` / `#17254A` | `#E8EEFD` / `rgba(147,180,255,.12)` | Ganti nilai |
| `acc` | `#7C2D92` / `#E2A8F5` | `#6D28D9` / `#C4B5FD` | Ganti nilai |
| `accs` | `#F5E6FA` / `#341240` | `#F1EBFD` / `rgba(196,181,253,.12)` | Ganti nilai |
| `onAccent` | `#FFFFFF` | `#FFFFFF` | Tetap |
| `heroText` | `#F5F2ED` | `#FFFFFF` | Ganti nilai |
| `heroSoft` | `#E2D9D0` | `rgba(255,255,255,0.85)` | Ganti nilai |
| `heroMuted` | `#D8CFC9` | `rgba(255,255,255,0.75)` | Ganti nilai |
| `heroFaint` | `#B5ABA4` | `rgba(255,255,255,0.65)` | Ganti nilai |
| `heroNegative` | `#F5A3A8` | `#FCA5A5` | Ganti nilai |
| `heroLine` | `#781A25` | `rgba(255,255,255,0.16)` | Ganti nilai |
| `warnAccent` | `#F6C453` | `#FBBF24` | Ganti nilai |
| `badge` | `#D11F35` / `#FF4D5E` | `#E5484D` / `#E5484D` | Ganti nilai |
| (baru) | — | `prh, prb, s2, s3, mut3, ln2, nt, nts, inv, onInv, onDg, ring, tileIconBg, snackAction, navBg, navOff, navOn, tile*, brand50…brand900` | Tambah |
| `fixed.camera` | `#0E0A09` | `#121317` | Ganti |
| `fixed.successHero` | `#1F5B41` | `#15803D` | Ganti |
| `fixed.dangerHero` | `#9E1F2E` | `#B3400C` | Ganti |
| `fixed.accentPink` | `#F08A95` | `#F87171` | Ganti |
| `fixed.liveGreen` | `#7BE0A8` | `#4ADE80` | Ganti |
| `fixed.navInactive` | `#A69C95` | `#71717A` | Ganti (ditinggalkan) |
| `colors.accent` | `lightTokens.pr` | `lightTokens.pr` | Tetap |
| `darkThemeColors.accent` | `fixed.accentPink` | `darkTokens.pr` | Ganti (aksen gelap = merah produk gelap) |
| `colors.sf2` / `darkThemeColors.sf2` | `lightTokens.bg` / `darkTokens.bg` | `lightTokens.s2` / `darkTokens.s2` | Ganti rujukan |
| `colors.fnt` / `darkThemeColors.fnt` | `…mut` | `…mut3` | Ganti rujukan (VERIFIKASI: cek layar yang memakai `colors.fnt` untuk teks penting) |
| `radius.chip` | 12 | 999 | Ganti |
| `radius.input` | 14 | 16 | Ganti |
| `radius.tile` | 13 | 13 | Tetap |
| `radius.button` | 16 | 20 | Ganti |
| `radius.card` | 22 | 20 | Ganti |
| `radius.cardLarge` | 28 | 28 | Tetap |
| `radius.sheet` | 34 | 32 | Ganti |
| `space.screenGutter` | 20 | 16 | Ganti |
| `space.sectionGap` | 18 | 12 | Ganti |
| `shadow.shadowColor` | `#1A1412` | `#18181B` | Ganti |

---

## 6. Kode pengganti: `mobile/src/theme.ts` (LENGKAP)

Ganti **seluruh isi** `C:\PROJECT\External\System HR\mobile\src\theme.ts` dengan kode ini. Semua ekspor lama tetap ada (`lightTokens, darkTokens, fixed, colors, darkThemeColors, space, spacing, radius, font, shadow`); ekspor baru: `brandScale, overlay, tp, num, shadows, gradients`.

```ts
import { Platform } from 'react-native';

import { brandFontFamilies } from './services/brandFont';

/**
 * Skala merek produk (satu untuk semua tenant). Nilai sama di terang & gelap.
 * Sumber: ui-redesign-audit/final/assets/hr.css (--brand-50 … --brand-900).
 */
export const brandScale = {
  brand50: '#FDEBEC',
  brand100: '#F6DADD',
  brand200: '#F0A3AA',
  brand300: '#E5656F',
  brand400: '#D6343F',
  brand450: '#C4283A',
  brand500: '#BE1E2D',
  brand600: '#A3192A',
  brand700: '#8E1622',
  brand750: '#6E111B',
  brand800: '#5B0F17',
  brand900: '#3A0A10',
} as const;

export const lightTokens = {
  // ---- permukaan ----
  /** Latar layar. */
  bg: '#F6F3F1',
  /** Kartu, input, sheet. */
  sf: '#FFFFFF',
  /** Header/kotak meta di dalam kartu. */
  s2: '#F7F7F8',
  /** Track progres, segmented, skeleton, tombol nonaktif. */
  s3: '#EFEFF1',
  /** Nama lama untuk s3. */
  mt: '#EFEFF1',
  // ---- teks ----
  ink: '#18181B',
  /** Teks sekunder. */
  mut: '#52525B',
  /** Teks tersier (keterangan kecil >= 12px saja, kontras rendah). */
  mut3: '#8A8A93',
  // ---- garis ----
  ln: '#EAEAEC',
  ln2: '#D9D9DE',
  /** Latar baris belum dibaca. */
  unr: '#FCEBEC',
  // ---- merek ----
  pr: '#BE1E2D',
  /** Pressed/hover tombol utama. */
  prh: '#A3192A',
  /** Teks merah tua di atas latar muda. */
  prd: '#8E1622',
  /** Latar merah muda (item aktif, tombol soft). */
  prs: '#FCEBEC',
  prb: 'rgba(190,30,45,0.24)',
  // ---- status ----
  ok: '#15803D',
  oks: '#E7F6EC',
  wr: '#B45309',
  wrs: '#FEF3E2',
  /** Danger = error/destruktif (BUKAN merah produk). */
  dg: '#B3400C',
  dgs: '#FDECE4',
  inf: '#1D4ED8',
  infs: '#E8EEFD',
  /** Violet: jenis status khusus (izin terlambat, sakit). */
  acc: '#6D28D9',
  accs: '#F1EBFD',
  nt: '#52525B',
  nts: '#F1F1F3',
  // ---- inversi & permukaan gelap tetap ----
  /** Permukaan gelap tetap (Card variant dark). Teks di atasnya: onAccent. */
  dk: '#18181B',
  /** Isi chip aktif, tombol dark, hari terpilih, snackbar. Teks di atasnya: onInv. */
  inv: '#18181B',
  onInv: '#FFFFFF',
  /** Teks/ikon di atas permukaan terisi (pr, ok, dg, dk). */
  onAccent: '#FFFFFF',
  /** Teks di atas isi danger (tombol/snackbar error). */
  onDg: '#FFFFFF',
  /** Cincin fokus netral input (3px di luar border). */
  ring: 'rgba(24,24,27,0.14)',
  /** Latar kotak ikon di atas tile pastel. */
  tileIconBg: 'rgba(255,255,255,0.75)',
  /** Warna aksi (Batalkan) di snackbar. */
  snackAction: '#FCA5A5',
  // ---- tab bar ----
  navBg: '#FFFFFF',
  navOff: '#71717A',
  navOn: '#BE1E2D',
  // ---- tile pastel ----
  tileRed: '#FDEBEC',
  tileRedInk: '#A3192A',
  tileGreen: '#E9F5EE',
  tileGreenInk: '#166534',
  tileAmber: '#FEF3E2',
  tileAmberInk: '#92400E',
  tileIndigo: '#ECEEFC',
  tileIndigoInk: '#3730A3',
  // ---- hero (selalu di atas gradasi merah, sama terang & gelap) ----
  heroText: '#FFFFFF',
  heroSoft: 'rgba(255,255,255,0.85)',
  heroMuted: 'rgba(255,255,255,0.75)',
  heroFaint: 'rgba(255,255,255,0.65)',
  heroNegative: '#FCA5A5',
  heroLine: 'rgba(255,255,255,0.16)',
  /** Titik status peringatan di hero. */
  warnAccent: '#FBBF24',
  /** Latar badge angka (tab bar, ikon lonceng). */
  badge: '#E5484D',
  // ---- skala merek (statis) ----
  ...brandScale,
} as const;

export const darkTokens: Record<keyof typeof lightTokens, string> = {
  bg: '#0E0E10',
  sf: '#18181B',
  s2: '#1F1F23',
  s3: '#26262B',
  mt: '#26262B',
  ink: '#F4F4F5',
  mut: '#B4B4BC',
  mut3: '#7A7A84',
  ln: '#2A2A30',
  ln2: '#3A3A42',
  unr: 'rgba(229,72,77,0.14)',
  pr: '#E5484D',
  prh: '#F06A6E',
  prd: '#FF8589',
  prs: 'rgba(229,72,77,0.14)',
  prb: 'rgba(229,72,77,0.34)',
  ok: '#4ADE80',
  oks: 'rgba(74,222,128,0.12)',
  wr: '#FBBF24',
  wrs: 'rgba(251,191,36,0.12)',
  dg: '#FB923C',
  dgs: 'rgba(251,146,60,0.12)',
  inf: '#93B4FF',
  infs: 'rgba(147,180,255,0.12)',
  acc: '#C4B5FD',
  accs: 'rgba(196,181,253,0.12)',
  nt: '#A1A1AA',
  nts: '#26262B',
  dk: '#26262B',
  inv: '#F4F4F5',
  onInv: '#18181B',
  onAccent: '#FFFFFF',
  onDg: '#450A0A',
  ring: 'rgba(244,244,245,0.14)',
  tileIconBg: 'rgba(255,255,255,0.08)',
  snackAction: '#BE1E2D',
  navBg: '#1C1C20',
  navOff: '#A1A1AA',
  navOn: '#F87171',
  tileRed: '#1F1F23',
  tileRedInk: '#FDA4AF',
  tileGreen: '#1F1F23',
  tileGreenInk: '#86EFAC',
  tileAmber: '#1F1F23',
  tileAmberInk: '#FCD34D',
  tileIndigo: '#1F1F23',
  tileIndigoInk: '#A5B4FC',
  heroText: '#FFFFFF',
  heroSoft: 'rgba(255,255,255,0.85)',
  heroMuted: 'rgba(255,255,255,0.75)',
  heroFaint: 'rgba(255,255,255,0.65)',
  heroNegative: '#FCA5A5',
  heroLine: 'rgba(255,255,255,0.16)',
  warnAccent: '#FBBF24',
  badge: '#E5484D',
  ...brandScale,
};

/** Dekorasi tetap (tidak berganti terang/gelap). */
export const fixed = {
  camera: '#121317',
  cameraDim: 'rgba(10,10,12,0.55)',
  liveGreen: '#4ADE80',
  accentPink: '#F87171',
  onPrimary: '#FFFFFF',
  /** Tidak dipakai lagi; ganti dengan colors.navOff. Dipertahankan agar import lama tidak error. */
  navInactive: '#71717A',
  successHero: '#15803D',
  dangerHero: '#B3400C',
  successFrom: '#16A34A',
  successMid: '#15803D',
  successTo: '#052E16',
  warnFrom: '#F59E0B',
  warnMid: '#B45309',
  warnTo: '#3B1D05',
  infoFrom: '#2563EB',
  infoMid: '#1E3A8A',
  infoTo: '#0B1437',
  /** Isi tombol danger (sama di terang & gelap; teks putih). */
  dangerFill: '#B3400C',
  amberSoft: '#FDE68A',
  amberInk: '#7C2D12',
  mintSoft: '#86EFAC',
  amberText: '#FCD34D',
  orangeText: '#FDBA74',
  thumbIndigoFrom: '#3730A3',
  thumbIndigoTo: '#6366F1',
  thumbGreenFrom: '#166534',
  thumbGreenTo: '#22C55E',
  dangerFrom: '#7D2D08',
  dangerMid: '#481A05',
  dangerTo: '#1B0A0D',
};

/** Putih/hitam transparan di atas hero, foto, kamera. */
export const overlay = {
  w045: 'rgba(255,255,255,0.045)',
  w07: 'rgba(255,255,255,0.07)',
  w08: 'rgba(255,255,255,0.08)',
  w12: 'rgba(255,255,255,0.12)',
  w14: 'rgba(255,255,255,0.14)',
  w16: 'rgba(255,255,255,0.16)',
  w18: 'rgba(255,255,255,0.18)',
  w20: 'rgba(255,255,255,0.2)',
  w50: 'rgba(255,255,255,0.5)',
  k20: 'rgba(0,0,0,0.2)',
  k25: 'rgba(0,0,0,0.25)',
  k28: 'rgba(0,0,0,0.28)',
  dock: 'rgba(20,20,24,0.88)',
  okPill: 'rgba(21,128,61,0.92)',
  warnPill: 'rgba(180,83,9,0.94)',
  mintBg: 'rgba(74,222,128,0.2)',
  amberBg: 'rgba(251,191,36,0.2)',
  orangeBg: 'rgba(251,146,60,0.2)',
  scrim: 'rgba(0,0,0,0.45)',
} as const;

export const colors = {
  ...lightTokens,
  background: lightTokens.bg,
  surface: lightTokens.sf,
  ink: lightTokens.ink,
  muted: lightTokens.mut,
  border: lightTokens.ln,
  primary: lightTokens.pr,
  accent: lightTokens.pr,
  primarySoft: lightTokens.prs,
  success: lightTokens.ok,
  successSoft: lightTokens.oks,
  danger: lightTokens.dg,
  dangerSoft: lightTokens.dgs,
  warning: lightTokens.wr,
  warningSoft: lightTokens.wrs,
  onPrimary: fixed.onPrimary,
  // Alias lama (dipakai layar reimburse/persetujuan).
  sf2: lightTokens.s2,
  ins: lightTokens.mt,
  in: lightTokens.ink,
  fnt: lightTokens.mut3,
  wrd: lightTokens.wr,
};

export const darkThemeColors = {
  ...darkTokens,
  background: darkTokens.bg,
  surface: darkTokens.sf,
  ink: darkTokens.ink,
  muted: darkTokens.mut,
  border: darkTokens.ln,
  primary: darkTokens.pr,
  accent: darkTokens.pr,
  primarySoft: darkTokens.prs,
  success: darkTokens.ok,
  successSoft: darkTokens.oks,
  danger: darkTokens.dg,
  dangerSoft: darkTokens.dgs,
  warning: darkTokens.wr,
  warningSoft: darkTokens.wrs,
  onPrimary: fixed.onPrimary,
  sf2: darkTokens.s2,
  ins: darkTokens.mt,
  in: darkTokens.ink,
  fnt: darkTokens.mut3,
  wrd: darkTokens.wr,
};

export const space = {
  xs: 4,
  sm: 8,
  md: 12,
  lg: 16,
  xl: 20,
  xxl: 24,
  /** Gutter kiri-kanan layar. */
  screenGutter: 16,
  /** Celah vertikal antar-blok layar. */
  sectionGap: 12,
};

export const spacing = {
  xs: 6,
  sm: 10,
  md: 16,
  lg: 24,
  xl: 32,
};

export const radius = {
  /** Chip, pill status, badge = pil penuh. */
  chip: 999,
  input: 16,
  tile: 13,
  button: 20,
  /** Kartu daftar, strip minggu, kartu pengumuman. */
  card: 20,
  /** Kartu bento, kartu form besar. */
  cardMd: 22,
  /** Hero, kartu ilustrasi. */
  cardLarge: 28,
  sheet: 32,
  pill: 999,
  device: 48,
};

/** Plus Jakarta Sans per bobot (dimuat di App.tsx, diterapkan terpusat via src/fontSetup.ts). */
export const font = {
  family: brandFontFamilies.regular,
  ...brandFontFamilies,
};

/** Angka tabular (jam, uang, jumlah). Pakai: style={[styles.x, num]}. */
export const num = { fontVariant: ['tabular-nums' as const] };

/**
 * Skala tipografi. Pakai: style={[tp.title, { color: colors.ink }]}.
 * fontWeight dikonversi ke fontFamily oleh fontSetup.ts hanya untuk StyleSheet.create;
 * untuk gaya inline gabungkan dengan { fontFamily: font.extrabold } dst.
 */
export const tp = {
  clock: { fontSize: 50, fontWeight: '800', letterSpacing: -2.25, lineHeight: 50 },
  clockSm: { fontSize: 30, fontWeight: '800', letterSpacing: -1.2, lineHeight: 32 },
  successTime: { fontSize: 42, fontWeight: '800', letterSpacing: -2.1, lineHeight: 44 },
  bigNum: { fontSize: 24, fontWeight: '800', letterSpacing: -0.72, lineHeight: 26 },
  kpi: { fontSize: 20, fontWeight: '800', letterSpacing: -0.6, lineHeight: 22 },
  title: { fontSize: 19, fontWeight: '800', letterSpacing: -0.38, lineHeight: 24 },
  titleSm: { fontSize: 17, fontWeight: '800', letterSpacing: -0.34, lineHeight: 22 },
  greetName: { fontSize: 16, fontWeight: '700', letterSpacing: -0.16, lineHeight: 20 },
  section: { fontSize: 14.5, fontWeight: '700', lineHeight: 20 },
  rowTitle: { fontSize: 13.5, fontWeight: '700', lineHeight: 18 },
  body: { fontSize: 13.5, fontWeight: '400', lineHeight: 20 },
  label: { fontSize: 12.5, fontWeight: '700', lineHeight: 16 },
  meta: { fontSize: 12, fontWeight: '400', lineHeight: 16 },
  caption: { fontSize: 11.5, fontWeight: '600', lineHeight: 15 },
  micro: { fontSize: 10.5, fontWeight: '700', lineHeight: 13 },
  badge: { fontSize: 9.5, fontWeight: '800', lineHeight: 12 },
  button: { fontSize: 14.5, fontWeight: '800', lineHeight: 18 },
  chip: { fontSize: 12.5, fontWeight: '600', lineHeight: 16 },
  eyebrow: { fontSize: 11, fontWeight: '800', letterSpacing: 1.32, lineHeight: 14 },
} as const;

/** Resep gradasi radial (lihat 01-token-desain.md bagian 3). cx/cy/rx/ry = fraksi kotak. */
export const gradients = {
  hero: { cx: 0.85, cy: 0.1, rx: 1.2, ry: 0.9, stops: [0, 0.45, 1], colors: [brandScale.brand400, brandScale.brand600, brandScale.brand800] },
  heroMini: { cx: 0.85, cy: 0, rx: 1.2, ry: 1.2, stops: [0, 0.45, 1], colors: [brandScale.brand400, brandScale.brand600, brandScale.brand800] },
  verify: { cx: 0.5, cy: 0.28, rx: 1.2, ry: 0.7, stops: [0, 0.38, 1], colors: [brandScale.brand400, brandScale.brand600, brandScale.brand900] },
  success: { cx: 0.5, cy: 0.25, rx: 1.2, ry: 0.7, stops: [0, 0.4, 1], colors: [fixed.successFrom, fixed.successMid, fixed.successTo] },
  review: { cx: 0.5, cy: 0.25, rx: 1.2, ry: 0.7, stops: [0, 0.4, 1], colors: [fixed.warnFrom, fixed.warnMid, fixed.warnTo] },
  failed: { cx: 0.85, cy: 0, rx: 1.2, ry: 1, stops: [0, 0.5, 1], colors: [fixed.dangerFrom, fixed.dangerMid, fixed.dangerTo] },
} as const;
export type GradientName = keyof typeof gradients;

/** Bayangan netral (nilai fisik; warna tinta tergantung tema, ambil dari colors). */
export const shadow = Platform.select({
  ios: {
    shadowColor: '#18181B',
    shadowOffset: { width: 0, height: 6 },
    shadowOpacity: 0.08,
    shadowRadius: 16,
  },
  android: { elevation: 3 },
  default: {},
});

/** Bayangan khusus (spread tidak ada di RN; nilai sudah dipadankan). */
export const shadows = {
  nav: { shadowColor: '#000000', shadowOffset: { width: 0, height: 12 }, shadowOpacity: 0.25, shadowRadius: 15, elevation: 10 },
  cta: { shadowColor: brandScale.brand500, shadowOffset: { width: 0, height: 10 }, shadowOpacity: 0.55, shadowRadius: 10, elevation: 6 },
  fab: { shadowColor: brandScale.brand500, shadowOffset: { width: 0, height: 10 }, shadowOpacity: 0.6, shadowRadius: 10, elevation: 10 },
  hero: { shadowColor: brandScale.brand700, shadowOffset: { width: 0, height: 18 }, shadowOpacity: 0.7, shadowRadius: 18, elevation: 8 },
  sheet: { shadowColor: '#000000', shadowOffset: { width: 0, height: -10 }, shadowOpacity: 0.2, shadowRadius: 20, elevation: 16 },
} as const;
```

Catatan implementasi `theme.ts`:
- `ThemeColors` (di `context/ThemeContext.tsx`) diturunkan dari `keyof typeof lightColors`, jadi semua key baru otomatis tersedia di `useTheme().colors`. **Jangan** ubah `ThemeContext.tsx`.
- Setelah mengganti file, jalankan `npm run typecheck`. Kemungkinan error: layar yang membuat objek bertipe `ThemeColors` secara manual (mis. di test). Tambahkan key yang kurang; jangan menghapus key baru.
- `fixed.camera`: satu nilai `#121317` untuk terang & gelap. VERIFIKASI: mockup gelap memakai `#0A0A0C` untuk layar kamera (`.vD.dark .scr.dk`). Jika ingin persis, ubah `FaceCameraCard`/`AttendanceScanScreen` memakai `dark ? '#0A0A0C' : fixed.camera` lewat token baru `fixed.cameraDark` (tambahkan sendiri bila perlu).

---

## 7. Pemetaan LAMA → BARU: web `app.css` `@theme` dan variabel `--pr` dkk.

Web punya **dua lapis**: (a) `clean-ui.css` mendefinisikan variabel pendek (`--pr`, `--bg`, `--sf`, …), (b) `app.css` memetakan nama panjang (`--brand`, `--surface`, …) ke yang pendek dan mendefinisikan `@theme` Tailwind. Nama-nama lama **dipertahankan**; hanya nilainya berubah, dan nama baru ditambahkan.

### 7.1 `clean-ui.css` `:root` (terang)
| Var lama | Lama | Baru |
|---|---|---|
| `--bg` | `#FFFFFF` | `#F3F4F6` |
| `--side` | `#F7F7F5` | `#FFFFFF` |
| `--sf` | `#FFFFFF` | `#FFFFFF` (tetap) |
| `--sf2` | `#FAFAF9` | `#F7F7F8` |
| `--ink` | `#18181B` | `#18181B` (tetap) |
| `--ink2` | `#3F3F46` | `#3F3F46` (tetap) |
| `--mut` | `#6B6B76` | `#52525B` |
| `--fnt` | `#71717A` | `#8A8A93` |
| `--ln` | `#ECECEA` | `#EAEAEC` |
| `--ln2` | `#E2E2DF` | `#D9D9DE` |
| `--mt` | `#F4F4F2` | `#EFEFF1` |
| `--pr` | `#E0182D` | `#BE1E2D` |
| `--prh` | `#C81126` | `#A3192A` |
| `--prd` | `#B4121F` | `#8E1622` |
| `--prs` | `#FDEDEF` | `#FCEBEC` |
| `--prb` | `rgba(224,24,45,0.24)` | `rgba(190,30,45,0.24)` |
| `--prg` | `linear-gradient(180deg,#EA2A3E,#D3132A)` | `#BE1E2D` (isi datar, tanpa gradasi) |
| `--ok` / `--oks` | `#15803D` / `#EAF7EE` | `#15803D` / `#E7F6EC` |
| `--wr` / `--wrs` | `#B45309` / `#FEF3E2` | sama (tetap) |
| `--dg` / `--dgs` | `#9F1239` / `#FFEEF1` | `#B3400C` / `#FDECE4` |
| `--in` / `--ins` | `#1D4ED8` / `#EEF3FF` | `#1D4ED8` / `#E8EEFD` |
| `--vi` / `--vis` | `#6D28D9` / `#F3EEFF` | `#6D28D9` / `#F1EBFD` |
| `--sh1` | `0 1px 2px rgba(24,24,27,.05)` | tetap |
| `--sh2` | `0 10px 30px -12px rgba(24,24,27,.18)` | tetap |
| `--sh3` | `0 30px 80px -20px rgba(24,24,27,.35)` | tetap |

### 7.2 `app.css` `@theme`
| Var lama | Lama | Baru |
|---|---|---|
| `--font-sans` | `'Inter', …` | `'Plus Jakarta Sans', system-ui, …` |
| `--color-brand` | `#E0182D` | `#BE1E2D` |
| `--color-brand-dark` | `#B4121F` | `#8E1622` |
| `--color-brand-hover` | `#C81126` | `#A3192A` |
| `--color-brand-soft` | `#FDEDEF` | `#FCEBEC` |
| `--color-brand-border` | `rgba(224,24,45,.24)` | `rgba(190,30,45,.24)` |
| `--color-canvas` | `#FFFFFF` | `#F3F4F6` |
| `--color-surface` | `#FFFFFF` | `#FFFFFF` |
| `--color-ink` | `#18181B` | `#18181B` |
| `--color-muted` | `#6B6B76` | `#52525B` |
| `--color-line` | `#ECECEA` | `#EAEAEC` |
| (baru) | — | `--font-mono`, `--color-brand-50 … --color-brand-900`, `--color-danger`, `--color-danger-soft` |

---

## 8. Kode pengganti WEB

### 8.1 `web/resources/css/clean-ui.css` — ganti baris 2–17 (dua blok `:root`)
Ganti blok dari `:root{` (baris 2) sampai `}` penutup blok `:root[data-theme=dark]` (baris 17). Baris 1 (komentar) dan baris 18 ke bawah **tidak diubah**, kecuali perubahan kecil di bagian 8.3.

```css
:root{
  /* permukaan & teks */
  --bg:#F3F4F6; --side:#FFFFFF; --sf:#FFFFFF; --sf2:#F7F7F8; --mt:#EFEFF1;
  --ink:#18181B; --ink2:#3F3F46; --mut:#52525B; --fnt:#8A8A93;
  --ln:#EAEAEC; --ln2:#D9D9DE;
  --inv:#18181B; --on-inv:#FFFFFF;
  /* skala merek */
  --brand-50:#FDEBEC; --brand-100:#F6DADD; --brand-200:#F0A3AA; --brand-300:#E5656F; --brand-400:#D6343F; --brand-450:#C4283A;
  --brand-500:#BE1E2D; --brand-600:#A3192A; --brand-700:#8E1622; --brand-750:#6E111B; --brand-800:#5B0F17; --brand-900:#3A0A10;
  /* merek semantik */
  --pr:#BE1E2D; --prh:#A3192A; --prd:#8E1622; --prs:#FCEBEC; --prb:rgba(190,30,45,0.24); --prg:#BE1E2D;
  /* status */
  --ok:#15803D; --oks:#E7F6EC; --wr:#B45309; --wrs:#FEF3E2;
  --dg:#B3400C; --dgs:#FDECE4; --in:#1D4ED8; --ins:#E8EEFD; --vi:#6D28D9; --vis:#F1EBFD;
  --nt:#52525B; --nts:#F1F1F3;
  --st-ontime:#22C55E; --st-late:#F59E0B; --st-leave:#3B82F6; --st-absent:var(--ln2); --st-sent:#8B5CF6;
  /* tile pastel */
  --tile1:#FDEBEC; --tile2:#E9F5EE; --tile3:#FEF3E2; --tile4:#ECEEFC;
  /* sidebar */
  --side-text:#3F3F46; --side-active-bg:#FCEBEC; --side-active:#BE1E2D;
  /* grafik */
  --chart:#3F3F46; --chart2:#E4E4E7;
  /* radius */
  --r-xl:24px; --r-lg:18px; --r-md:12px; --r-sm:8px; --r-pill:999px;
  /* bayangan & fokus */
  --sh1:0 1px 2px rgba(24,24,27,.05); --sh2:0 10px 30px -12px rgba(24,24,27,.18); --sh3:0 30px 80px -20px rgba(24,24,27,.35);
  --shadow:0 1px 2px rgba(16,24,40,.04),0 4px 16px rgba(16,24,40,.05);
  --shadow-lg:0 24px 48px -16px rgba(16,24,40,.22);
  --focus:0 0 0 3px color-mix(in srgb,#BE1E2D 25%,transparent);
  --focus-neutral:0 0 0 3px color-mix(in srgb,#18181B 14%,transparent);
}
:root[data-theme=dark]{
  --bg:#0E0E10; --side:#121214; --sf:#18181B; --sf2:#1F1F23; --mt:#26262B;
  --ink:#F4F4F5; --ink2:#D4D4D8; --mut:#B4B4BC; --fnt:#7A7A84;
  --ln:#2A2A30; --ln2:#3A3A42;
  --inv:#F4F4F5; --on-inv:#18181B;
  --pr:#E5484D; --prh:#F06A6E; --prd:#FF8589; --prs:rgba(229,72,77,0.14); --prb:rgba(229,72,77,0.34); --prg:#E5484D;
  --ok:#4ADE80; --oks:rgba(74,222,128,0.12); --wr:#FBBF24; --wrs:rgba(251,191,36,0.12);
  --dg:#FB923C; --dgs:rgba(251,146,60,0.12); --in:#93B4FF; --ins:rgba(147,180,255,0.12); --vi:#C4B5FD; --vis:rgba(196,181,253,0.12);
  --nt:#A1A1AA; --nts:#26262B;
  --st-ontime:#22C55E; --st-late:#FBBF24; --st-leave:#60A5FA; --st-absent:var(--ln2); --st-sent:#A78BFA;
  --tile1:#1F1F23; --tile2:#1F1F23; --tile3:#1F1F23; --tile4:#1F1F23;
  --side-text:#A1A1AA; --side-active-bg:#232328; --side-active:#FFFFFF;
  --chart:#D4D4D8; --chart2:#2A2A30;
  --sh1:none; --sh2:0 10px 30px -12px rgba(0,0,0,.7); --sh3:0 30px 80px -20px rgba(0,0,0,.8);
  --shadow:none; --shadow-lg:0 24px 48px -16px rgba(0,0,0,.6);
  --focus:0 0 0 3px color-mix(in srgb,#E5484D 25%,transparent);
  --focus-neutral:0 0 0 3px color-mix(in srgb,#F4F4F5 14%,transparent);
}
```

### 8.2 `web/resources/css/app.css` — ganti baris 1 dan blok `@theme` + `:root` + dark
1. Baris 1: ganti seluruh baris `@import url('https://fonts.googleapis.com/css2?family=Inter:…');` dengan:
```css
@import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;500;600&display=swap');
```
2. Ganti seluruh isi dari baris `@theme {` sampai baris **sebelum** komentar `/* ── Typography & Base Styles` (yaitu: blok `@theme`, komentar "Global Unified Design Tokens", blok `:root {…}`, dan blok `:root[data-theme="dark"], html[data-theme="dark"] {…}`) dengan kode ini:

```css
@theme {
    --font-sans: 'Plus Jakarta Sans', system-ui, -apple-system, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
    --font-mono: 'JetBrains Mono', ui-monospace, SFMono-Regular, Menlo, monospace;
    --color-brand-50: #FDEBEC;
    --color-brand-100: #F6DADD;
    --color-brand-200: #F0A3AA;
    --color-brand-300: #E5656F;
    --color-brand-400: #D6343F;
    --color-brand-450: #C4283A;
    --color-brand-500: #BE1E2D;
    --color-brand-600: #A3192A;
    --color-brand-700: #8E1622;
    --color-brand-750: #6E111B;
    --color-brand-800: #5B0F17;
    --color-brand-900: #3A0A10;
    --color-brand: #BE1E2D;
    --color-brand-dark: #8E1622;
    --color-brand-hover: #A3192A;
    --color-brand-soft: #FCEBEC;
    --color-brand-border: rgba(190, 30, 45, 0.24);
    --color-danger: #B3400C;
    --color-danger-soft: #FDECE4;
    --color-canvas: #F3F4F6;
    --color-surface: #FFFFFF;
    --color-ink: #18181B;
    --color-muted: #52525B;
    --color-line: #EAEAEC;
}

/* ── Token terpadu (nilai sumber ada di clean-ui.css; di sini hanya pemetaan nama panjang) ── */
:root {
    --brand: var(--pr);
    --brand-dark: var(--prd);
    --brand-hover: var(--prh);
    --brand-soft: var(--prs);
    --brand-border: var(--prb);
    --brand-focus: rgba(190, 30, 45, 0.14);

    --canvas: var(--bg);
    --surface: var(--sf);
    --surface-glass: var(--sf);
    --surface-subtle: var(--sf2);
    --surface-hover: var(--mt);
    --sidebar-bg: var(--side);

    --ink-secondary: var(--ink2);
    --muted: var(--mut);
    --muted-light: var(--fnt);

    --line: var(--ln);
    --line-subtle: var(--sf2);
    --line-strong: var(--ln2);
    --line-glass: var(--ln);

    --status-success-bg: var(--oks);
    --status-success-fg: var(--ok);
    --status-success-border: rgba(21, 128, 61, 0.28);

    --status-warning-bg: var(--wrs);
    --status-warning-fg: var(--wr);
    --status-warning-border: rgba(180, 83, 9, 0.32);

    --status-danger-bg: var(--dgs);
    --status-danger-fg: var(--dg);
    --status-danger-border: rgba(179, 64, 12, 0.32);

    --status-info-bg: var(--ins);
    --status-info-fg: var(--in);
    --status-info-border: rgba(29, 78, 216, 0.28);

    /* Radius (nama lama dipertahankan, nilai disesuaikan dengan mockup) */
    --radius-xs: 6px;
    --radius-sm: 8px;
    --radius-md: 12px;
    --radius-lg: 18px;
    --radius-xl: 24px;
    --radius-full: 9999px;

    /* Bayangan lembut */
    --shadow-xs: 0 1px 2px rgba(24, 24, 27, 0.05);
    --shadow-sm: 0 1px 3px rgba(24, 24, 27, 0.06);
    --shadow-md: 0 4px 6px -1px rgba(24, 24, 27, 0.07);
    --shadow-lg: 0 24px 48px -16px rgba(16, 24, 40, 0.22);
    --shadow-dropdown: 0 10px 25px -3px rgba(24, 24, 27, 0.12);

    --trans-fast: 150ms cubic-bezier(0.16, 1, 0.3, 1);
    --trans-normal: 200ms cubic-bezier(0.16, 1, 0.3, 1);
}

:root[data-theme="dark"], html[data-theme="dark"] {
    --brand-focus: rgba(229, 72, 77, 0.2);
    --status-success-border: rgba(74, 222, 128, 0.32);
    --status-warning-border: rgba(251, 191, 36, 0.35);
    --status-danger-border: rgba(251, 146, 60, 0.35);
    --status-info-border: rgba(147, 180, 255, 0.35);
    --shadow-lg: 0 24px 48px -16px rgba(0, 0, 0, 0.6);
}
```
Penjelasan: di blok lama, `--ink`, `--muted`, `--line` dst. diberi nilai literal dan di blok gelap ditimpa. Sekarang semuanya **diturunkan** dari variabel pendek di `clean-ui.css` (yang sudah punya nilai terang & gelap), jadi blok gelap hampir kosong. Karena `--ink` sudah didefinisikan di `clean-ui.css` (`:root` dan dark), baris `--ink` tidak diulang di sini.

VERIFIKASI: `--shadow-lg` sekarang `0 24px 48px -16px …` (sebelumnya `0 10px 30px -12px`). Cek dropdown/modal tidak terlalu berat. Jika berat, kembalikan `--shadow-lg` lama untuk `.dd` saja.
VERIFIKASI: `--radius-lg` naik 12 → 18 dan `--radius-xl` 14 → 24. Cari semua `var(--radius-lg)`/`var(--radius-xl)` (`grep -n "radius-lg\|radius-xl" web/resources/css/app.css`) dan lihat tidak ada tombol/input kecil yang membulat berlebihan; untuk tombol/input pakai nilai literal (tombol 999px, input 10px).

### 8.3 Perubahan kecil lain di `clean-ui.css`
- Baris 20 (`body{font-family:'Inter',…`) → `font-family:'Plus Jakarta Sans',-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,sans-serif`.
- Baris 24 `.ic{…stroke-width:1.75…}` → `stroke-width:2`. Baris 25 `.ic.sm{width:16px;height:16px}` → `.ic.sm{width:14px;height:14px}`; `.ic.xs{width:14px;height:14px}` → `.ic.xs{width:12px;height:12px}`; `.ic.lg` tetap 22px. Tambahkan `.ic.xl{width:28px;height:28px}`. VERIFIKASI: ikon `sm` mengecil 16→14; periksa toolbar/tabel tidak terlihat terlalu kecil.
- Baris 133 `.btn{…background:var(--prg);…box-shadow:0 1px 2px rgba(180,18,31,.3),inset 0 1px 0 rgba(255,255,255,.18)…}` → hapus `box-shadow` merah lama dan inset (tombol mockup datar). Detail tombol ada di `02-komponen.md` W-5.
- Baris 166 `.chip.on{background:#18181B !important…}` dan sejenisnya (hex `#18181B`, `#F4F4F5`, `#FFFFFF` di baris 166–171): ganti dengan `background:var(--inv) !important;border-color:var(--inv) !important;color:var(--on-inv) !important` dan hapus dua aturan `[data-theme=dark] .chip.on`.

---

## 9. Kontras (WCAG) — angka yang sudah dihitung

Rasio kontras ≥ 4,5:1 untuk teks normal, ≥ 3:1 untuk teks ≥ 18,66px tebal / elemen UI.

| Pasangan | Rasio | Status |
|---|---|---|
| Putih di atas `brand-500` `#BE1E2D` (tombol utama terang) | 6,15 | Lolos |
| Putih di atas `brand-600` `#A3192A` | 7,69 | Lolos |
| Putih di atas `brand-700` `#8E1622` | 9,18 | Lolos |
| Putih di atas `brand-800` `#5B0F17` | 13,77 | Lolos |
| Putih di atas `brand-400` `#D6343F` (titik terang hero) | 4,75 | Lolos |
| Putih di atas `brand-300` `#E5656F` | 3,27 | **Gagal teks kecil**: jangan taruh teks putih di sini |
| `brand-700` di atas putih (teks tombol putih di hero) | 9,18 | Lolos |
| `brand-500` di atas `#F6F3F1` (link merah di latar layar) | 5,57 | Lolos |
| `brand-600` di atas `brand-50` | 6,69 | Lolos |
| Putih di atas `danger` `#B3400C` (tombol Tolak) | 5,74 | Lolos |
| `danger` di atas `danger-soft` `#FDECE4` | 5,00 | Lolos |
| `danger` di atas putih | 5,74 | Lolos |
| `ok` `#15803D` di atas `ok-soft` / putih | 4,49 / 5,02 | Lolos (tipis di soft) |
| `warn` `#B45309` di atas `warn-soft` | 4,58 | Lolos |
| `info` `#1D4ED8` di atas `info-soft` | 5,77 | Lolos |
| `text` `#18181B` di atas `#F6F3F1` | 16,04 | Lolos |
| `text-2` `#52525B` di atas putih / `#F6F3F1` | 7,73 / 7,00 | Lolos |
| `text-3` `#8A8A93` di atas putih / `#F6F3F1` | 3,42 / 3,10 | **Gagal teks kecil**: hanya info tambahan, jangan info penting |
| Gelap: `pr` `#E5484D` di atas `#18181B` / `#0E0E10` | 4,53 / 4,93 | Lolos (sebagai teks/ikon) |
| Gelap: putih di atas `#E5484D` (isi tombol utama gelap) | 3,91 | **Di bawah 4,5.** Teks tombol 14,5px/800. VERIFIKASI: terima, atau ganti isi tombol gelap ke `brand-400` `#D6343F` (4,75). Laporkan keputusan. |
| Gelap: `text-3` `#7A7A84` di atas `#18181B` / `#0E0E10` | 4,17 / 4,54 | Tipis |
| Gelap: `dg` `#FB923C` di atas `#18181B` | 7,83 | Lolos |
| Tab off terang `#71717A` di atas putih | 4,83 | Lolos |
| Tab off gelap `#A1A1AA` di atas `#1C1C20` | 6,63 | Lolos |
| Tab on gelap `#F87171` di atas `#1C1C20` | 6,14 | Lolos |

Aturan praktis untuk agen: (1) di atas isi `pr`/`dg`/`ok`/`dk`/`inv` pakai teks `onAccent`/`onInv`; (2) di atas hero pakai `heroText`; (3) teks `mut3` tidak pernah dipakai untuk tombol, error, angka, atau status.

---

## 10. Daftar cek grep: sisa hex lama

Jalankan dari akar repo masing-masing. Hasil harus **kosong** (kecuali yang ditandai diizinkan) sebelum fase selesai.

Mobile (`C:\PROJECT\External\System HR\mobile`):
```bash
grep -rnEi "#(8B0D1A|6A0A14|C01A30|D11F35|9E1F2E|781A25|F3E3E4|F5F2ED|FFFDFA|1F5B41|7A4F0E|1A1412|E8E0D7|ECE6DF|0F0B0A|1B1513)\b" src app.json
grep -rnE "#[0-9A-Fa-f]{6}\b" src --include=*.ts --include=*.tsx --exclude=theme.ts --exclude-dir=__tests__
grep -rnE "fixed\.navInactive|fixed\.accentPink" src
```
Titik yang diketahui saat dokumen ini ditulis (**harus diganti**):
- `src/services/geofence.ts` baris 125, 135, 196, 197, 222: `#8B0D1A` (peta Leaflet, HTML dalam string) → `#BE1E2D` (nilai literal boleh karena di dalam string HTML peta; ambil dari `brandScale.brand500` bila fungsi bisa mengimpor `theme`).
- `src/screens/LockScreenPreview.tsx` baris 259: `backgroundColor: '#8B0D1A'` → `colors.pr`.
- `src/screens/ApprovalsScreen.tsx` baris 129: `['#1F5B41', '#4A3B8C', '#7A4F0E', '#9E1F2E', '#2F6B5A', '#0D5F76']` (warna avatar pemohon) → ganti dengan `[colors.ok, colors.acc, colors.wr, colors.inf, colors.pr, colors.nt]` (6 warna token). Jangan memakai `colors.dg` untuk avatar. VERIFIKASI: di mode gelap token ini terang (mis. `ok` = `#4ADE80`); inisial putih di atasnya kontras rendah. Jika buruk, gunakan `colors.s3` sebagai latar dan `colors.ink` sebagai inisial untuk semua avatar.
- `app.json`: `"primaryColor": "#8B0D1A"` (baris ±6), `splash.backgroundColor: "#8B0D1A"` (±12), `android.adaptiveIcon`/`notification` `"#8B0D1A"` (±69–71) → `#BE1E2D`. VERIFIKASI: ikon aplikasi (`assets/*.png`) tetap memakai warna lama sampai desain ikon diganti pemilik; jangan ubah gambar.
- Setiap `colors.dg` yang dipakai sebagai warna **merek** (mis. di tombol utama) harus diperiksa: `dg` kini oranye-bata. `grep -rnE "colors\.dg\b" src` (±254 pemakaian `colors.pr|dg`): pastikan `dg` hanya untuk error/tolak.

Web (`C:\PROJECT\External\System HR\web`):
```bash
grep -rnEi "#(E0182D|B4121F|C81126|FDEDEF|F43F5E|EA2A3E|D3132A|9F1239|FB7185|FFEEF1)\b" resources
grep -rnE "Inter" resources/css resources/views/layouts
grep -rnE "\-\-prg" resources
```
Titik yang diketahui: `resources/js/app.js` baris 169 `swalToken('--pr', '#E0182D')` → `'#BE1E2D'`; `resources/views/payrolls/slip.blade.php`, `payrolls/pdf.blade.php`, `attendances/pdf/monthly_card.blade.php`, `emails/*.blade.php` memakai hex lama **di dalam PDF/email** (tidak memakai variabel CSS aplikasi): ganti `#E0182D`→`#BE1E2D`, `#B4121F`→`#8E1622`, `#FDEDEF`→`#FCEBEC`, `#9f1239`→`#B3400C` (khusus warna error). Ini diizinkan sebagai hex literal karena dokumen cetak/email berdiri sendiri. VERIFIKASI: tampilan PDF slip setelah ganti.

---

## 11. Ringkasan VERIFIKASI (kumpulan)

1. Plus Jakarta Sans mendukung `tabular-nums` di RN (bagian 1.2).
2. Tampilan `RadialGradient` `objectBoundingBox` dengan `rx/ry` di iOS & Android (bagian 3.2).
3. Tile gelap: `#1F1F23` tunggal vs mockup `#26262B`/`#1F1F23` (bagian 2.5).
4. Warna tab tidak aktif sengaja dibalik dari mockup demi kontras (bagian 2.7).
5. `fixed.camera` satu nilai vs mockup gelap `#0A0A0C` (bagian 6).
6. `colors.fnt` dialihkan ke `mut3` (kontras rendah): cek layar pemakai (bagian 5).
7. Tombol utama gelap putih/`#E5484D` = 3,91:1 (bagian 9).
8. `--shadow-lg`, `--radius-lg/-xl`, ukuran ikon `.ic.sm` berubah: cek visual web (bagian 8).
9. Tampilan PDF/email setelah ganti hex (bagian 10).
10. Ikon aplikasi & splash di `app.json`: warna splash berubah, gambar ikon tidak (bagian 10).
