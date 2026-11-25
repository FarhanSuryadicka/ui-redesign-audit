# PLAN: Beranda mobile per peran

Untuk agen pelaksana. Semua path kode (`src/...`, `docs/...`, `HANDOVER.md`, `TASKS.md`, `AGENTS.md`) relatif ke `../hrms-system-mobile/`; backend di `../hrms-system-web/`. Kerjakan berurutan, satu tahap per langkah, lalu jalankan verifikasi tahap itu sebelum lanjut.
Bahasa teks aplikasi dan komunikasi: Bahasa Indonesia (pakai `tx('id', 'en')`).
Aturan umum: `AGENTS.md` dan `CLAUDE.md` di root repo ini. Patch bedah saja: jangan ubah file yang tidak disebut, jangan rapikan kode lain.
Jangan commit atau push kecuali diminta. Jangan menambah baris `Co-Authored-By` atau "Generated with" di commit/PR.

## 1. Tujuan

Beranda (`src/screens/HomeScreen.tsx`) sekarang hampir sama untuk semua peran. Ubah menjadi susunan blok per peran:
Karyawan, R&D Leader (`lead`), Management/GM (`gm`), dan CEO (`ceo`). Desain visual **tidak diubah**: kartu hero marun dengan foto cutout, tile bento, menu bawah melayang tetap dipakai.

Acuan visual (sudah disetujui pemilik): `final/mockup-beranda-peran.html`. Buka di browser dari foldernya (CSS ada di `final/assets/`). Geser ke kanan untuk melihat layar CEO.
Desain asli per komponen ada di `final/mobile-karyawan.html` dan `mobile-approver.html`.

## 2. Fakta kode saat ini (sudah diverifikasi)

- `HomeScreen.tsx:76-78`: `roleKind` dari `approverKind(profile.account_role)` ([approverRole.ts](../hrms-system-mobile/src/services/approverRole.ts)): `gm | lead | ceo | web_only | none`. `isApprover` dan `isGm` diturunkan dari situ.
- Urutan render sekarang (`HomeScreen.tsx` ±322-372): ManagementCard (jika approver), FaceStatusBanner, WeekStrip, BentoGrid, pengumuman, TeamStatusCard (hanya `isGm`), MonthSummaryCard, PendingRequestsCard.
- `ManagementCard` sudah menerima `centralOnly` untuk `lead` dan `ceo` (`HomeScreen.tsx:327`): keduanya **hanya** menerima pengajuan "Ke pusat". Jangan menambah cuti/lembur/reimburse untuk lead.
- `QuickMenu` ([QuickMenu.tsx](../hrms-system-mobile/src/components/home/QuickMenu.tsx)) sudah ada tetapi **tidak dirender di mana pun**. Isinya Cuti, Lembur, Slip Gaji, Dokumen, Reimburse.
- Kartu "Rekan Cuti Hari Ini" pernah ada (lihat `HANDOVER.md:221`, `TASKS.md:62`) lalu hilang dari `HomeScreen`. Yang tersisa: `api.getTeamLeavesToday({ date?, department_only? })` ([api.ts:884](../hrms-system-mobile/src/services/api.ts)), tipe `TeamLeaveTodayItemDto`, helper `src/services/teamStatus.ts` (`statusKindOf`, `statusTone`, `summarizeTeamStatus`, `initialsOf`, resolusi foto). `DashboardDto` juga punya `team_leaves_today?` (api.ts:381).
- `useHomeFeed` ([useHomeFeed.ts](../hrms-system-mobile/src/components/home/useHomeFeed.ts)) mengambil approvals (jika `isApprover`) dan kehadiran tim (jika `isGm`).
- Menu bawah: `src/navigation/CustomTabBar.tsx:130-136` (Beranda, Riwayat, FAB absen, Ajukan, Gaji). Rute stack `persetujuan` dan `tim-hari-ini` sudah ada.
- Perintah verifikasi (`package.json`): `npm run typecheck`, `npm run lint`, `npm test` (vitest, logika murni), `npm run test:components` (jest, komponen/layar).

## 3. Susunan blok per peran (target)

| Blok | Karyawan | R&D Leader | Management/GM | CEO |
|---|---|---|---|---|
| Hero | absen | absen | absen | **kartu otorisasi** (tanpa absen) |
| Kartu "Perlu keputusan Anda" | tidak ada | hanya "Ke pusat" (Tier 1) | semua jenis | hanya "Ke pusat" (Tier 3) |
| Kartu tim | tidak ada | **tidak ada** | "Seluruh PTI hari ini" (sudah ada) | ringkasan angka saja, tanpa nama |
| Strip 7 hari | ya | ya | ya | tidak |
| Akses cepat | ya (4 menu) | ya | ya | versi CEO (lihat 4.3) |
| Bento (cuti, lembur, slip) | ya | ya | ya | tidak |
| Rekan cuti hari ini | daftar nama | daftar nama | baris "Cuti" di kartu PTI | tidak (cukup angka "Cuti/izin") |
| Pengumuman | ya | ya | ya | ya |
| Ringkasan bulan, pengajuan saya | ya | ya | ya | tidak |

Catatan penting:
- R&D Leader **tidak** punya kartu "Tim Technology". Kartu tim hanya tampil untuk `isGm` di kode, dan docs menyebut `/team/attendance/today` hanya untuk Management. Jangan menambahnya tanpa perubahan backend (di luar lingkup).
- CEO tidak absen: tanpa tombol absen, tanpa FAB scan, tanpa strip 7 hari.

## 4. Tahap kerja

### 4.1 Konfigurasi blok per peran (logika murni)
- Buat `src/components/home/homeLayout.ts`: fungsi murni `homeLayoutFor(roleKind | null, isApprover)` yang mengembalikan flag blok (mis. `hero: 'attendance' | 'ceo'`, `weekStrip`, `quickMenu: 'default' | 'ceo'`, `bento`, `approvalCard`, `teamCard: 'full' | 'count' | null`, `teamLeaves: 'list' | 'inTeamCard' | null`, `monthSummary`, `ownRequests`).
- Fallback `roleKind === null` (server lama): ikuti perilaku `isApprover` yang sekarang.
- Tes vitest `homeLayout.test.ts`: satu kasus per peran + fallback.
- Verifikasi: `npm test`, `npm run typecheck`.

### 4.2 Pasang Akses Cepat
- Render `QuickMenu` di `HomeScreen`, di bawah `WeekStrip` dan di atas `BentoGrid` (urutan seperti mockup).
- Ubah isi default menjadi 4 menu: Cuti, Lembur, Reimburse, Dokumen (Slip Gaji sudah ada di tab Gaji dan tile bento). Tambah prop `variant?: 'default' | 'ceo'`; CEO: Slip Gaji, Dokumen, Riwayat (rute yang ada saja; pakai rute yang benar-benar terdaftar di `AppNavigator.tsx`, jangan membuat rute baru). Jika "Pengumuman" tidak punya rute, jangan tampilkan.
- Perbarui `p34VisualFixes`/`HomeScreen` test bila ada asersi jumlah menu.

### 4.3 Kartu "Rekan cuti hari ini"
- Komponen baru `src/components/home/TeamLeavesCard.tsx`, gaya mengikuti kartu lain (`homeStyles.ts`, token dari `useTheme()`): header "Rekan cuti hari ini" + tautan "Lihat semua", baris per orang: foto/inisial, nama, keterangan (jenis cuti + "sampai {tanggal}"), pill status memakai `statusKindOf` dan `statusTone`. Maksimal 3 baris; keadaan kosong: pesan ramah "Semua rekan hadir hari ini".
- Sumber data: pakai `data.team_leaves_today` dari dashboard bila ada; bila tidak, `api.getTeamLeavesToday({ department_only: true })` untuk karyawan dan lead. **Konfirmasi dulu** ke backend (`../hrms-system-web`, cari `team/leaves/today` di `routes/api.php` dan controllernya) bahwa endpoint aktif dan arti `department_only`. Jika endpoint tidak ada atau berbeda, hentikan tahap ini dan laporkan; jangan mengarang kontrak.
- Tambahkan pengambilan di `useHomeFeed.ts` (state, loading, error, refresh saat fokus), jangan di dalam `HomeScreen`.
- Untuk `gm`: tidak ada kartu terpisah. Tambah baris "Cuti · N orang" (foto bertumpuk) di dalam `TeamStatusCard`, dengan data yang sama (tanpa departemen filter).
- Untuk `ceo`: tidak ada tampilan; angka "Cuti/izin" cukup dari ringkasan di 4.5.
- Tes jest `TeamLeavesCard.test.tsx` (daftar, kosong, error) dan perluas `HomeScreen.test.tsx` (mock `api.getTeamLeavesToday`).

### 4.4 Susunan HomeScreen memakai konfigurasi
- Di `HomeScreen.tsx`, ganti kondisi `isApprover`/`isGm` yang tersebar dengan hasil `homeLayoutFor`. Pertahankan semua perilaku yang ada (scroll hero ke bar ringkas, offline label, FaceStatusBanner, dll.).
- Urutan target untuk peran dengan absen: hero, ManagementCard (jika approver), FaceStatusBanner, WeekStrip, QuickMenu, kartu tim (gm), BentoGrid, TeamLeavesCard (karyawan dan lead), pengumuman, ringkasan bulan, pengajuan saya. Samakan dengan `mockup-beranda-peran.html`.
- Verifikasi: `npm run test:components -- HomeScreen`.

### 4.5 Beranda CEO
- Komponen baru `src/components/home/ExecutiveHero.tsx`: kartu marun yang sama (`BrandSurface variant="hero" rings="hero"` + `CutoutPhoto` dengan fallback `Monogram` seperti `HeroCard.tsx`), isi: label "Tier 3 · otorisasi final", angka pengajuan menunggu (besar), keterangan "ke pusat Taiwan", chip "N lewat 2 hari" bila `overdueCount > 0`, dua kotak (Total nilai, Tertua), tombol putih "Tinjau dan putuskan" menuju `persetujuan`. Data dari `useHomeFeed` (`pendingApprovalCount`, `overdueCount`, `pendingByKind`). Bila nilai total atau usia tertua tidak tersedia di data approvals, sembunyikan kotak itu, jangan mengarang.
- Di bawah hero untuk CEO: kartu "Kehadiran hari ini" (angka hadir, terlambat, cuti/izin, belum, tanpa daftar nama) dan kartu "Alur pengajuan ke pusat" (jumlah per Tier 1 sampai 4) **hanya jika** datanya tersedia dari endpoint yang ada. Periksa `GET /team/attendance/today` dan `GET /approvals` untuk role `ceo` di backend; jika tidak diizinkan, tampilkan hanya hero + akses cepat + pengumuman dan catat sebagai temuan.
- CEO tanpa absen: jangan render hero absen, `WeekStrip`, bento, `FaceStatusBanner`, atau `useAbsenAction`.
- Tes jest: `ExecutiveHero.test.tsx` dan kasus CEO di `HomeScreen.test.tsx` (tidak ada tombol absen, ada tombol "Tinjau dan putuskan").

### 4.6 Menu bawah untuk CEO
- `CustomTabBar.tsx`: untuk `ceo`, sembunyikan FAB scan dan tab Riwayat; tab: Beranda, Inbox (menuju `persetujuan`, badge dari `useApprovalBadge`), Gaji.
- Jika perubahan navigasi terlalu invasif, minimal sembunyikan FAB absen untuk CEO dan laporkan sisanya sebagai tindak lanjut.
- Tes: perluas tes tab bar yang ada, atau tambah kasus baru.

### 4.7 Dokumentasi
- `docs/screens.md` bagian "24 · persetujuan" menyebut R&D Leader memutuskan cuti/lembur divisi Technology. Itu bertentangan dengan kode (`centralOnly`) dan `mobile-approver.html`. Samakan dengan kode: lead dan CEO hanya pengajuan ke pusat.
- Perbarui bagian Beranda di `docs/screens.md` dan satu baris di `HANDOVER.md` (kartu Rekan Cuti kembali; Akses Cepat dipasang; Beranda per peran).
- Sesuai `AGENTS.md`: tambah satu entri tugas di `TASKS.md` (status dan catatan), dan catat perbedaan backend yang ditemukan di bagian "Gap backend" `docs/api-mapping.md`. Semua warna lewat token tema, target sentuh minimal 44×44, ikon tanpa label wajib punya label aksesibilitas.

## 5. Di luar lingkup

- Mengubah backend atau menambah endpoint (termasuk tim Technology untuk lead).
- Mengubah desain visual, token warna, font, atau komponen hero karyawan.
- Mode gelap baru: pakai token tema yang ada, jangan hardcode hex.
- Menghapus `QuickMenu`, `TeamStatusCard`, atau `ManagementCard`.

## 6. Kriteria selesai

- `npm run typecheck`, `npm run lint`, `npm test`, `npm run test:components` hijau.
- Untuk tiap peran (karyawan, lead, gm, ceo) susunan blok sama dengan tabel bagian 3.
- CEO tidak punya jalur absen dari Beranda dan tab bar.
- Lead tidak melihat cuti, lembur, reimburse, atau kartu tim di kartu keputusan.
- Laporan akhir: daftar file yang diubah, hasil tiap perintah di atas, dan temuan backend (endpoint yang tidak ada atau tidak diizinkan).
