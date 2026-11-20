# Ringkasan riset UI/UX sistem HR (untuk tahap audit & desain)

Laporan lengkap (Bahasa Indonesia, sumber per klaim): `referensi-sistem-hr.html`. Tanggal: 2026-11-17.
Produk: Talenta, Gadjian/Hadirr, LinovHR, Gusto, BambooHR, Rippling, Deel, HiBob, Personio, Factorial, Workday, Zoho People.

## Batasan bukti
- Sumber publik (halaman produk, help center, app store, situs ulasan). Tidak membuka akun uji; tidak memeriksa screenshot pihak ketiga.
- `[unverified]` = pengetahuan umum, belum dikonfirmasi sumber. `[author]` = rekomendasi penulis.
- Tidak ditemukan di produk mana pun: swipe-to-approve, visualisasi rantai approval bertingkat yang baik, tata letak slip gaji rinci.

## Warna brand aktual di kode (17 Nov 2026)
- Web `resources/css/clean-ui.css`: `--pr:#E0182D` (light), `--dg:#9F1239` — merah brand dan merah bahaya sangat mirip.
- Mobile `docs/tokens.json`: `pr #8B0D1A` (marun), `dg #9E1F2E` — juga hampir sama.
- Web dan mobile memakai merah brand BERBEDA → perlu disatukan.

## Arah visual yang direkomendasikan: A — "Calm & data-forward"
- Permukaan netral hangat (~#F6F5F3), kartu putih, teks ink (~#1C1B1A).
- Merah brand: logo, indikator nav aktif, focus, SATU aksi utama per layar, tombol Absen Masuk mobile. Bukan blok besar.
- Bahaya: token terpisah dengan hue digeser ke merah-oranye (~#B3400C), SELALU ikon + teks kata kerja. Tombol destruktif outlined; isi penuh hanya di dialog konfirmasi.
- Status: disetujui hijau (~#1F7A4D), menunggu amber gelap (~#9A6700), info biru (~#1D5FA8), draf/batal abu, ditolak/terlambat/alpa = tint bahaya + ikon + label.
- Setujui = primary; Tolak = netral outlined + ikon (bukan pasangan hijau/merah). Absen Pulang = gaya netral/ink.
- Tipografi: satu sans humanis (Plus Jakarta Sans), angka tabular; body 14px web, 16px mobile.
- Kepadatan sedang; baris tabel 44px + opsi ringkas 36px. Radius 8–10px web, 12px mobile; border 1px; bayangan hanya di layer mengambang.
- Ikon garis 1.5px. Ilustrasi hanya di empty state, monokrom.
- Ambil dari arah B khusus mobile: radius sedikit lebih besar, layar sukses absen yang hangat.
- Cadangan: bila tombol merah terbaca "bahaya" saat uji pengguna → tombol primary ink/hitam, merah hanya identitas.
- Ditolak: B "friendly & warm" (boros ruang tabel, tint merah besar terbaca peringatan); C "enterprise compact" (bertentangan dengan tujuan mudah dipakai).

## Pola yang diadopsi (ID | pola | platform | modul | bukti)
- P1 | Blok "Perlu tindakan" paling atas di beranda, dikelompokkan per jenis + jumlah; hilang bila kosong | web+mobile | dashboard | BambooHR, Personio
- P2 | Beranda per role (HR: antrean kerja + pengecualian absensi + tenggat payroll; manajer: approval + siapa yang tidak masuk; eksekutif: KPI + approval akhir) | web | dashboard | Zoho, BambooHR
- P3 | Satu inbox approval lintas modul dengan tab/chip per jenis + badge | web+mobile | cuti, izin, lembur, reimburse, koreksi absen | Talenta, Factorial
- P4 | Tab Inbox di bottom nav; usulan: Beranda · Pengajuan · Inbox · Slip Gaji · Profil | mobile | navigasi | BambooHR
- P5 | Konteks keputusan di kartu approval yang bisa dibuka (tanggal, saldo pemohon, rekan yang juga cuti, nominal + struk, total lembur bulan ini) | web+mobile | inbox | BambooHR, Factorial
- P6 | Setujui massal setelah filter; tolak massal wajib alasan; nonaktifkan massal untuk reimburse bernilai besar | web+mobile | inbox | Talenta, Workday, Deel
- P7 | Pelacak approval bertingkat (stepper: nama/role approver, status, waktu, komentar, "menunggu N hari"; tier HQ Taiwan diberi label lokasi/zona waktu) | web+mobile | reimburse 4 tier, cuti, lembur | [author]; celah di kompetitor
- P8 | Delegasi approval / alihkan otomatis saat approver cuti | web | pengaturan approval | Talenta, Rippling
- P9 | Kartu absensi sebagai hero beranda mobile (jam, shift, status, satu tombol) | mobile | absen | HiBob, Personio
- P10 | Cek lokasi SEBELUM kamera (di dalam/luar area, jarak, akurasi GPS, refresh, "ajukan luar area") | mobile | absen | [author]; dari keluhan Talenta/Hadirr
- P11 | Bukti absen yang tegas: jam server, lokasi, thumbnail selfie, status sinkron; riwayat menyimpan foto + GPS; status selalu dimuat ulang saat app dibuka | mobile | absen, riwayat | Talenta, Personio
- P12 | Prompt "lupa absen pulang" + koreksi absen sebagai jenis pengajuan utama | web+mobile | absensi, inbox | Personio, LinovHR, Zoho
- P13 | Status "menunggu terkirim" yang terlihat (sesuai kebijakan online-first app ini) | mobile | absen | Talenta, Hadirr
- P14 | Saldo cuti: tersedia · terpakai · menunggu per jenis; "sisa setelah pengajuan ini" langsung; libur nasional di kalender | web+mobile | cuti | Zoho, Personio, Gadjian
- P15 | Form pengajuan satu layar + pratinjau, bukan wizard banyak halaman | mobile | cuti, izin, lembur | Zoho; keluhan Rippling
- P16 | Bottom sheet "Ajukan" (cuti, izin, lembur, reimburse, koreksi), sesuai role | mobile | navigasi | Zoho Quick Add
- P17 | Reimburse dimulai dari struk (kamera → isi otomatis/manual di samping pratinjau → kirim); validasi inline; draf | mobile | reimburse | Factorial, Talenta
- P18 | Daftar pengajuan dengan chip status tetap (Draf, Menunggu, Disetujui, Ditolak, Dibatalkan, Dibayar + perkiraan tanggal bayar); batalkan selama menunggu | web+mobile | cuti, lembur, reimburse | Talenta, Factorial, Deel
- P19 | Slip gaji: gaji bersih dulu + satu CTA, rincian bisa dibuka, PDF, arsip bulanan; widget siklus payroll untuk admin; nominal tersembunyi default [author] | web+mobile | payroll, slip | Gusto, Gadjian, Personio
- P20 | Wizard hanya untuk alur panjang berisiko (jalankan payroll, tambah karyawan, setup tenant) dengan langkah review; form lain satu halaman + validasi inline | web | payroll, karyawan, pengaturan | Gusto [unverified]
- P21 | Tabel: filter atribut, chip filter aktif, saved view, bar aksi massal, toggle kepadatan, kolom pertama menempel | web | karyawan, absensi, laporan, reimburse | Factorial, Personio
- P22 | Pencarian global + sidebar dangkal (≤2 level): Beranda · Inbox · Karyawan · Waktu (Absensi, Cuti & Izin, Lembur) · Keuangan (Payroll, Reimburse) · Perusahaan (Pengumuman, Dokumen, Laporan) · Pengaturan; pemilih tenant di atas | web | navigasi | [author]; dari keluhan Rippling/Workday

Pendukung: widget "siapa yang tidak masuk hari ini"; pengumuman dipisah dari notifikasi transaksi; tema terang/gelap/sistem di mobile; fitur nonaktif disembunyikan, bukan dibuat abu-abu; riwayat "Selesai" di inbox.

## Anti-pola
A1 banyak klik untuk tugas harian · A2 menu dalam / nama menu beda web vs mobile · A3 gagal absen tanpa pesan · A4 lokasi ditolak tanpa penjelasan/jalan keluar · A5 status absen basi setelah app dibuka ulang · A6 fungsi karyawan dipecah ke beberapa app · A7 mobile jauh lebih miskin dari web untuk approver · A8 info penting tenggelam di notifikasi rutin · A9 dashboard grafik dekoratif tanpa aksi · A10 grid 12–16 ikon sebagai navigasi utama mobile · A11 feed sosial penuh · A12 merah brand untuk semuanya termasuk error · A13 status hanya dengan warna · A14 aksi massal tanpa pengaman untuk uang / tolak tanpa alasan · A15 animasi loading yang menunda absen.

## Hal terbuka
- Satukan merah brand web (`#E0182D`) dan mobile (`#8B0D1A`); cek kontras terhadap hue bahaya baru.
- Verifikasi item `[unverified]` lewat trial Talenta / Zoho People / Factorial.
- Uji alur absen & inbox dengan ~5 pengguna sebelum arah dikunci.
