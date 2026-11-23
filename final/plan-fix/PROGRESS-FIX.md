<!-- Catatan progres fase perbaikan. Agen menulis satu baris per fase: "<FASE>: SEDANG|SELESAI|BELUM SELESAI <tanggal jam> — ..." lalu laporannya. Belum ada fase dikerjakan. -->
P0-10: BELUM SELESAI 2026-11-24 02:38 — commit f6312b0..945ae5e — belum diuji di HP: agen tidak memiliki perangkat fisik POCO X7/Android native runtime, verifikasi visual di perangkat native memerlukan pengujian langsung oleh pemilik

TITIK CEK — perlu review pemilik sebelum fase berikutnya

### Laporan Fase P0-10 — Mobile: layout, tumpang tindih, dan safe-area (POCO X7)
Repo/branch: mobile @ fix/audit-2026-11, commit: f6312b0..945ae5e
Gate: hijau (tsc 0 error, eslint 0 error, vitest 57 passed / 320 tests, jest 31 passed)

| ID | Status | Commit | Test | Catatan |
|---|---|---|---|---|
| VMB-01 | Diperbaiki | f6312b0 | useSafeArea.test.ts | LeaveScreen & ClarificationScreen menggunakan useTopInset() (paddingTop: topInset + 8) |
| VMB-02 | Diperbaiki | de2ffe4 | npm test, npx jest | BrandSurface mengukur onLayout numerik Svg width/height, fallback background warna gradien |
| VMB-03 | Diperbaiki | 98b9e55 | npm test, npx jest | HeroCard monogram 88px, alur flex 2 kolom, chip alur normal, clock font autoshrink |
| VMB-04 | Diperbaiki | 945ae5e | npm test, npx jest | Compact bar & headerWrapper memiliki background colors.bg solid dan offset terukur |
| VMB-05 | Diperbaiki | de2ffe4, 98b9e55 | npm test, npx jest | Foto cutout dibatasi right: 0 di dalam batas kartu hero & profil; Svg fade numerik |
| VMB-10 | Diperbaiki | f6312b0 | useSafeArea.test.ts | ProfileScreen menggunakan useStackBottomPadding(32) dinamis berbasis inset bawah |
| VMB-19 | Diperbaiki | f6312b0 | useSafeArea.test.ts | Hapus semua paddingTop: 40 statis, seragamkan ke useTopInset() + 8 di seluruh layar |
| VMB-12 | Diperbaiki | 945ae5e | npm test, npx jest | BentoGrid alignItems: flex-start, BentoTile tall minHeight: 124 dan layout kompak |

#### Daftar uji untuk pemilik di HP POCO X7:
1. Ukuran font (Pengaturan > Tampilan > Ukuran font: Normal, Besar, Terbesar): Buka Beranda, Ajukan, Gaji, Profil. Periksa jam hero dan chip tidak terpotong.
2. Ukuran tampilan / density: Buka Login dan Beranda, periksa gradien merah BrandSurface menutup penuh kartu.
3. Navigasi sistem 3-tombol dan gestur: Gulir Profil dan Persetujuan sampai bawah, pastikan kartu/teks terakhir berada di atas bar navigasi.
4. Header: Tab Ajukan (judul & tombol + Ajukan berada di bawah status bar).
5. Beranda scroll: Compact bar melayang dengan latar solid, tidak transparan menumpuk bento tile di bawahnya.

P0-7: BELUM SELESAI 2026-11-24 05:39 — commit 050d37e..804bf4e — belum diuji di HP: alur scan kamera liveness native, GPS geofence, dan interaksi perangkat fisik memerlukan verifikasi langsung di perangkat fisik oleh pemilik

### Laporan Fase P0-7 — Mobile: Absen (peringatan pulang awal, restart() melewati cek, fallback kamera, attemptCount)
Repo/branch: mobile @ fix/audit-2026-11, commit: 050d37e..804bf4e
Gate: hijau (tsc 0 error, eslint 0 error, vitest 57 passed, jest 39 passed)

| ID | Status | Commit | Test | Catatan |
|---|---|---|---|---|
| B1 | Diperbaiki | 050d37e | AttendanceScanScreen.test.tsx | Mengembalikan blok dialog konfirmasi earlyClockOutWindow di initSession sebelum izin & sesi kamera |
| B2 | Diperbaiki | 050d37e | AttendanceScanScreen.test.tsx | Render LoadErrorCard layar penuh ketika !nativeLiveness / livenessBroken sesuai spec step 27 |
| B3 | Diperbaiki | 050d37e | AttendanceScanScreen.test.tsx | Unifikasi restart() memanggil initSession() sehingga pemeriksaan mock GPS dan redirect luar area tidak dilewati |
| B4 | Diperbaiki | 804bf4e | AttendanceFailedScreen.test.tsx | Menambahkan attemptCount pada rute absen-scan & absen-gagal, inkremen saat "Coba Lagi", batas 3x memicu klarifikasi |
| B5 | Diperbaiki | 804bf4e | AttendanceFailedScreen.test.tsx | Menurunkan status lapis verifikasi gagal dari code (tidak dinilai bila dihentikan di lapis sebelumnya), format skor & threshold desimal |

#### Daftar uji untuk pemilik di HP:
1. Absen Pulang lebih awal: Buka Absen Pulang sebelum jam pulang shift selesai. Pastikan dialog "Absen pulang lebih awal?" muncul dengan sisa waktu, dan tombol "Batal" membatalkan proses.
2. Kamera tanpa Liveness native: Buka pemindaian di perangkat tanpa library liveness native/Expo Go, pastikan muncul LoadErrorCard ("Absen wajib memakai verifikasi gerakan wajah...") beserta tombol tutup dan coba lagi.
3. Coba Lagi dari Blocked View: Matikan GPS hingga muncul blocked location view, nyalakan GPS di luar kantor lalu ketuk "Coba lagi", pastikan terarah ke layar absen luar area (bukan bypass langsung ke kamera).
4. Batas Percobaan (Attempt Count): Lakukan simulasi gagal presensi wajah. Pastikan counter bertambah (1/3 -> 2/3 -> 3/3). Pada percobaan ke-3, tombol "Coba Lagi" hilang dan digantikan CTA utama "Ajukan Klarifikasi".
5. Lapis Verifikasi Gagal: Periksa layar absen gagal saat spoof atau mismatch: skor tampil dalam format desimal (mis. 0,31 · ambang 0,45) dan lapis yang belum dinilai berstatus "Tidak dinilai".

P0-8: SEDANG 2026-11-24 05:41
