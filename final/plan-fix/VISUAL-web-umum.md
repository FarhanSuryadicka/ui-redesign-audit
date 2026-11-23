# Audit visual: web umum (F7), karyawan (F8h), admin perusahaan (F8e)

Metode: tangkapan layar aplikasi nyata (1280 px / 375 px, terang / gelap) dibandingkan dengan frame mockup. Semua bukti ada di `evidence/web-umum/` (relatif terhadap folder ini). Satu tangkapan tambahan diambil: `real-employee-d-light-app.png` (GET `/app` sebagai karyawan, hanya baca). Pada /app pertama kali tangkapan tidak ada di set awal.

Catatan batas: frame mockup hanya tersedia untuk W-UM-06..10, W-KRY-01..04, W-ADM-01, 04, 05, 08..13. Untuk W-UM-01..05 dan W-ADM-02, 03, 06, 07 tidak ada frame, jadi dibandingkan dengan spec dan temuan statis saja. Mockup W-ADM-13 adalah catatan matriks izin, bukan layar.

## (a) Ringkasan

- Baris temuan statis dievaluasi: 59 (ID ADM-12/13, 21/22/23 dst. digabung per baris). TERKONFIRMASI: 45 (beberapa hanya sebagian). TIDAK TEREPRODUKSI: 0. BUKAN VISUAL: 5. TIDAK DICEK (tidak ada tangkapan): 9.
- Temuan visual baru: 18 (VWU-01..18). Bug: 3, Mayor: 4, Minor: 11.
- Tiga masalah terbesar yang tidak tertangkap audit statis: (1) kartu sambutan karyawan kosong putih karena CSS bertabrakan, (2) isi halaman terpotong di tepi kanan pada Kebijakan cuti, Daftar pengguna, tabel audit dasbor (tanpa scroll horizontal, kolom Aksi tidak terjangkau), (3) topbar 375 px memotong tombol tema dan lonceng.
- Tidak ada temuan statis yang ternyata salah. Satu koreksi: ADM-28 (`users.status`) hanya tampil di tampilan kartu mobile 375 px (label `data-label`), bukan di desktop.

## (b) Tabel A. Konfirmasi temuan audit statis

| ID | Status | Bukti | Catatan |
|---|---|---|---|
| F7-1 | TERKONFIRMASI | real-employee-d-light-account.png; mock-W-KRY-01-light.png | Sidebar karyawan punya "Beranda Saya" (mockup: Akun saya, Keamanan & 2FA, Aplikasi mobile). Tidak ada "Aplikasi mobile". |
| F7-2 | TERKONFIRMASI | real-employee-d-light-account.png | Lonceng tampil di topbar karyawan, mockup tidak ada. Tujuannya `/notifications` = 403 (log employee 034). |
| F7-3 | TERKONFIRMASI | real-employee-d-light-audit-logs.show-404.png | 404 di shell karyawan: "Kembali ke Beranda" dan "Pusat Bantuan" (keduanya 403 untuk karyawan). |
| F7-4 | TERKONFIRMASI (sebagian) | real-super_admin-d-light-dashboard.png | Sub-item "Perusahaan & Klien" dan "Integrasi Gateway & API" tanpa ikon. `i-arrow-left` (2FA setup) tidak ditangkap. |
| F7-5 | TIDAK DICEK | - | Halaman 429 tidak ada di set tangkapan. |
| F7-6 | TIDAK DICEK | - | Halaman invitation-accept tidak ada di set tangkapan. |
| F7-7 | TERKONFIRMASI | real-company_admin-d-light-account.png; mock-W-UM-07-light.png | Tidak ada foto, sesi perangkat, bahasa tampilan, tab Notifikasi, tag "Diubah oleh Admin". Header tanpa chip 2FA. |
| F7-8 | TERKONFIRMASI | real-company_admin-m-light-dashboard.png; real-employee-m-light-account.png | Pada 375 px crumb membungkus 2 baris, ID/EN terpotong, tema dan lonceng tidak terlihat. Lihat VWU-04. |
| F7-9 | TERKONFIRMASI | real-guest-d-light-forgot-password.png | Teks "Kirim tautan atur ulang", hint "Tautan berlaku terbatas", link kembali di bawah, tanpa catatan karyawan. State terkirim tidak ditangkap. |
| F7-10 | TERKONFIRMASI | real-guest-d-light-reset-expired.png | Judul "Tautan tidak berlaku", tombol "Minta tautan baru", tidak ada "Kembali ke login". |
| F7-11 | TIDAK DICEK | - | Halaman tantangan 2FA tidak ditangkap (butuh akun dengan 2FA aktif). |
| F7-12 | TIDAK DICEK | real-company_admin-d-light-2fa-setup-redirect.png | Rute setup dialihkan ke Akun saya (butuh alur POST). Lihat VWU-17. |
| F7-13 | TERKONFIRMASI (sebagian) | real-company_admin-d-light-account.png; mock-W-UM-07-light.png | Tidak ada baris ringkasan (Login terakhir + status 2FA). Chip 2FA "Nonaktif" memakai titik, tanpa ikon. Urutan kartu kode pemulihan tidak bisa dicek (2FA mati). |
| F7-14 | TERKONFIRMASI | real-guest-d-light-404.png; real-company_admin-d-light-audit-logs.show-404.png; mock-W-UM-08-light.png | Digit tengah "0" merah produk pada 404/403. Mockup netral. |
| F7-15 | TERKONFIRMASI | real-company_admin-d-light-audit-logs.show-404.png | Tidak ada kotak "Cari karyawan, pengajuan, menu... Ctrl K" di 404. |
| F7-16 | TERKONFIRMASI | real-guest-d-light-login-error.png; real-guest-d-light-login.png | "Lupa kata sandi?" di baris "Ingat saya". Pesan "Email atau password salah." tampil dua kali (alert + bawah field). |
| F7-17 | TERKONFIRMASI | real-employee-d-light-dashboard.png; mock-W-KRY-04-light.png | "Keluar" merah produk terisi. Teks "Hubungi HRD" tidak ada. |
| F7-18 | BUKAN VISUAL | - | Logika kode. |
| F7-19 | BUKAN VISUAL | - | Escape JS. |
| F7-20 | TERKONFIRMASI | real-employee-d-light-account.png | Chip tenant monogram "PE", nama perusahaan bawaan. Logo `logo_path` tidak dipakai. |
| F7-21 | TERKONFIRMASI (sebagian) | real-guest-d-light-login.png | Pil "Unduh di Google Play" abu-abu nonaktif tampil. `aria-hidden` tidak terlihat visual. |
| F7-22 | BUKAN VISUAL | - | Tabrakan nama kelas CSS. Dampak visual terkait ada di VWU-01. |
| F7-23 | TERKONFIRMASI | real-employee-d-light-account.png; mock-W-KRY-01-light.png | Tidak ada tag "Baca saja, diubah oleh HRD" dan sapaan "Selamat pagi". |
| F8h-1 | TERKONFIRMASI | real-employee-d-light-account.png | Tidak ada daftar "Perangkat yang sedang masuk". |
| F8h-2 | TERKONFIRMASI | real-employee-d-light-app.png; mock-W-KRY-03-light.png | /app dirender polos: "Status wajah: None", "Web Browser", waktu mentah `2026-11-24 01:35:36`, tanpa 3 langkah, QR, daftar fitur. Tidak ada item aktif di sidebar. |
| F8h-3 | TERKONFIRMASI | real-employee-d-light-account.png; mock-W-KRY-01-light.png | Tidak ada QR/Google Play, kartu Foto profil, kartu Kontak. |
| F8h-4 | TERKONFIRMASI | real-employee-d-light-dashboard.png; mock-W-KRY-04-light.png | 403 karyawan memakai layout kosong tanpa shell: tanpa sidebar 3 menu, QR, 3 langkah, kartu slip, peta menu. Judul dan teks sudah ramah. |
| F8h-5 | BUKAN VISUAL | real-employee-d-light-dashboard.png | Perilaku redirect login (backend). Efeknya terlihat: karyawan mendarat di halaman 403. |
| F8h-6 | TERKONFIRMASI | real-employee-d-light-account.png | Header "Keamanan & 2FA" hanya "Login Terakhir ...", tanpa chip 2FA/browser. |
| F8h-7 | TERKONFIRMASI | real-employee-d-light-account.png | Kotak Cari/Ctrl K tampil untuk karyawan. "Keamanan & 2FA" tidak pernah aktif (hanya Akun Saya yang aktif). |
| ADM-1 | TERKONFIRMASI | real-company_admin-d-light-approval-flow.png; mock-W-ADM-08-light.png | Layout rusak: kartu terakhir mengecil, tombol "Simpan aturan" menjadi pil merah vertikal raksasa, kartu pusat dan ringkasan keluar dari grid. Lihat VWU-03. |
| ADM-2 | TERKONFIRMASI | real-company_admin-d-light-company.png | Form tanpa Nama legal / NPWP. Kehilangan data saat simpan adalah sisi backend. |
| ADM-3 | TERKONFIRMASI | real-company_admin-d-light-dashboard.png | "Profil Perusahaan: Perlu diatur" tidak bisa dihilangkan dari UI. |
| ADM-4 | TERKONFIRMASI | real-company_admin-d-light-company.png | Logo bawaan PTI (jantung-tak-hingga) untuk semua tenant. |
| ADM-5 | TIDAK DICEK | - | Editor jenis cuti (modal) tidak ditangkap. Kolom tabel yang kurang terlihat di ADM-24. |
| ADM-6 | TERKONFIRMASI | real-company_admin-d-light-settings.index.png | Kartu "Komponen gaji" terkunci "Hanya Admin Perusahaan" saat login sebagai Admin Perusahaan. |
| ADM-7 | TERKONFIRMASI | real-company_admin-d-light-users.show.png; mock-W-ADM-04-light.png | Tidak ada Izin efektif, Sesi & perangkat, Aktivitas terakhir, Reset sandi, peringatan. Tombol header hanya Kembali, Ubah peran, Nonaktifkan. |
| ADM-8 | TERKONFIRMASI | real-company_admin-d-light-users.index.png | Tombol "Tambah Pengguna"; topbar "Undang pengguna" ke form buat akun. |
| ADM-9 | TERKONFIRMASI | real-company_admin-d-light-users.create.png | Teks "Undangan lewat email belum tersedia." tampil di bawah form. |
| ADM-10 | TERKONFIRMASI | real-company_admin-d-light-dashboard.png; mock-W-ADM-01-light.png | Tidak ada kartu "Keamanan akun", "Buat N akun", "Kirim pengingat". Hanya tombol Audit trail dan Pengaturan. |
| ADM-11 | TERKONFIRMASI | real-company_admin-d-light-dashboard.png; mock-W-ADM-01-light.png | Susunan beda. Tabel audit terpotong, tanpa kolom Perubahan, tanpa avatar pelaku. Lihat VWU-02, VWU-14. |
| ADM-12/13 | TERKONFIRMASI | real-company_admin-d-light-dashboard.png | Daftar kesehatan tanpa cincin %, ikon generik per status. |
| ADM-14 | TERKONFIRMASI | real-company_admin-d-light-settings.index.png; mock-W-ADM-05-light.png | Tidak ada kartu Absensi wajah dan Notifikasi & pengingat. |
| ADM-15 | TERKONFIRMASI | real-company_admin-d-light-settings.index.png | Di bawah kartu: chip _nav, form profil/sandi, bahasa, "engine spasial MySQL 8.0", info aplikasi. |
| ADM-16 | TERKONFIRMASI (sebagian) | real-company_admin-d-light-settings.index.png | Tanpa kotak cari dan tanpa chip meta. Ikon kartu kantor tidak dicek. Judul "Pengaturan Akun & Informasi Sistem" (mockup: "Pengaturan"). |
| ADM-17 | TIDAK DICEK | - | /settings/office tidak dilihat. |
| ADM-18 | BUKAN VISUAL | - | JS dan izin. |
| ADM-19 | TIDAK DICEK | - | Tabel ringkasan berada di ujung halaman yang rusak, tidak terbaca di tangkapan. |
| ADM-20 | TERKONFIRMASI (tampilan) | real-company_admin-d-light-approval-flow.png | Chip "Cuti 7, Lembur 5, ..." tampak seperti tab, tetapi semua kartu jenis tampil sekaligus. Perilaku link adalah kode. |
| ADM-21/22/23 | TERKONFIRMASI | real-company_admin-d-light-approval-flow.png | Kartu statistik dan catatan info tambahan. Judul huruf kapital tiap kata. Tag "Target waktu belum diatur" ganda. |
| ADM-24 | TERKONFIRMASI | real-company_admin-d-light-leave-policy.png; mock-W-ADM-09-light.png | Kolom beda, tidak ada Lampiran / Min. pengajuan / Berlaku untuk, tanpa Pratinjau dampak. Kolom Status dan aksi terpotong (VWU-02). |
| ADM-25 | TERKONFIRMASI | real-company_admin-d-light-schedule.png; mock-W-ADM-10-light.png | Tidak ada tabel shift, timeline 24 jam, aturan lembur. Ada banner "tanpa jam kerja shift". |
| ADM-26/27 | TERKONFIRMASI | real-company_admin-d-light-leave-policy.png; real-company_admin-d-light-schedule.png; real-company_admin-d-light-holidays.png | Tanpa tautan "Pengaturan" kembali. |
| ADM-28 | TERKONFIRMASI (hanya 375 px) | real-company_admin-m-light-users.index.png | Label "users.status" mentah pada kartu mobile. Di desktop tidak terlihat. |
| ADM-29 | TIDAK DICEK | - | Keadaan kosong daftar pengguna tidak ditangkap. |
| ADM-30 | TERKONFIRMASI | real-company_admin-m-light-users.index.png | Chip filter peran terpotong di tepi kanan pada 375 px. |
| ADM-31 | TIDAK DICEK | - | Tidak ada akun super_admin di daftar tenant ini. |
| ADM-32 | TERKONFIRMASI | real-company_admin-d-light-users.create.png | Deskripsi peran CEO memuat "tingkat tertinggi". |
| ADM-33/34/35 | TERKONFIRMASI | real-company_admin-d-light-users.create.png; real-company_admin-d-light-leave-policy.png | "Simpan Pengguna" sebelum "Batal & Kembali". Baris chip `_nav` lama ada di semua halaman pengaturan. |

## (c) Tabel B. Temuan visual baru

| ID | Layar (code) | Severity | Temuan | Bukti | Usulan perbaikan |
|---|---|---|---|---|---|
| VWU-01 | Akun saya karyawan (W-KRY-01) | Bug | Kartu sambutan "Absen, cuti, dan slip gaji..." tampil kosong putih (terang) dan abu-abu tanpa gradien merah (gelap). Teks putih tak terlihat. Penyebab: `resources/css/app.css` ~l.311 `.card{background:var(--sf,...)}` dimuat setelah `.welcome` di `clean-ui.css:1266` dan menimpa gradiennya (urutan di build: `.welcome` @159033, `.card` @165410). | real-employee-d-light-account.png; real-employee-d-dark-account.png; real-employee-m-light-account.png; mock-W-KRY-01-light.png | Hapus `background`/`box-shadow` dari aturan `.card` di app.css atau naikkan spesifisitas menjadi `.card.welcome`. |
| VWU-02 | Kebijakan cuti (W-ADM-09), Pengguna (W-ADM-02), Beranda admin (W-ADM-01) | Bug | Isi melebar melewati viewport 1280 px dan terpotong di tepi kanan tanpa scroll (`hscroll=0`). Tabel jenis cuti kehilangan kolom Status/aksi, tombol "Buka Kuota Cuti per..." terpotong. Daftar pengguna kehilangan kolom Aksi dan kotak cari. Tabel audit dasbor kehilangan kolom Objek. | real-company_admin-d-light-leave-policy.png; real-company_admin-d-light-users.index.png; real-company_admin-d-light-dashboard.png; real-company_admin-d-dark-users.index.png; real-company_admin-d-dark-leave-policy.png | Beri `min-width:0` pada anak grid/flex di `.main`, bungkus tabel dengan `overflow-x:auto`, periksa `nowrap` pada kolom. |
| VWU-03 | Alur persetujuan (W-ADM-08) | Bug | Konfirmasi ADM-1 secara visual: setelah kartu Lembur, kartu Koreksi absen dan seterusnya bergeser keluar kolom. Tombol "Simpan aturan" menjadi pil vertikal merah raksasa. Kartu Alur ke pusat dan Ringkasan melebar penuh. Mockup memakai tab jenis, kartu alur reimburse, kartu Alur ke pusat dan Eskalasi berdampingan. | real-company_admin-d-light-approval-flow.png; mock-W-ADM-08-light.png | Hapus `</div>` ekstra di `settings/approval-flow.blade.php` (~l.222), lalu cocokkan ke tab per jenis. |
| VWU-04 | Topbar semua halaman, 375 px | Mayor | Crumb membungkus 2 baris ("Akun / Saya"), ID/EN terpotong, tombol tema dan lonceng keluar layar (tidak bisa dipakai). Pada admin, tombol "Undang pengguna" memakan ruang. | real-company_admin-m-light-dashboard.png; real-employee-m-light-account.png; real-company_admin-m-light-users.index.png | Setelah `clean-ui.css:958` tambah `@media(max-width:860px)`: padding 16 px, `.crumb` `min-width:0` + ellipsis, tombol buat jadi ikon saja. |
| VWU-05 | Tabel/kartu 375 px: Pengguna (W-ADM-02), Beranda admin, Alur persetujuan | Mayor | Kartu pengguna: nilai di kolom kanan terpotong ("Budi Sa..."). Dasbor "Perlu perhatian": teks satu kata per baris. Alur persetujuan: kartu Mulai/Keputusan/Selesai 3 kolom sempit, teks terpotong ("mengajuka"). | real-company_admin-m-light-users.index.png; real-company_admin-m-light-dashboard.png; real-company_admin-m-light-approval-flow.png | Tumpuk kartu langkah vertikal di bawah 600 px, `flex-wrap` pada baris item, `min-width:0` pada nilai kartu. |
| VWU-06 | Sidebar karyawan (shell) | Minor | "Akun Saya" muncul dua kali (item nav aktif dan item footer di atas kartu pengguna), keduanya ke halaman yang sama. | real-employee-d-light-account.png; real-employee-d-light-dashboard.png | Sembunyikan butir footer "Akun Saya" untuk karyawan, atau jadikan footer hanya kartu pengguna. |
| VWU-07 | 404/403 di shell | Minor | Kode referensi "Kode: 404 · tanggal" di bawah tombol sangat kecil dan abu muda (kontras rendah). Tombol 404 "Masuk ke Sistem" untuk tamu memakai ikon gembok walau tidak ada hubungannya dengan 'tidak ditemukan'. | real-employee-d-light-audit-logs.show-404.png; mock-W-UM-08-light.png | Ikuti spesifikasi `--mut`. Naikkan kontras kode referensi. |
| VWU-08 | Judul dan label (semua) | Minor | Title Case di seluruh label: "Akun Saya", "Profil Pengguna", "Ubah Kata Sandi", "Alur Persetujuan", "Kesehatan Konfigurasi". Mockup memakai sentence case: "Akun saya", "Ganti kata sandi". | real-employee-d-light-account.png; real-company_admin-d-light-approval-flow.png; mock-W-KRY-01-light.png; mock-W-UM-07-light.png | Ubah string `lang/id` ke sentence case. |
| VWU-09 | Semua halaman pengaturan (W-ADM-05..12) | Minor | Baris chip `_nav` lama tampil di atas konten sementara sidebar sudah punya submenu Pengaturan yang sama: dua navigasi untuk tujuan yang sama. Mockup hanya "← Pengaturan". | real-company_admin-d-light-leave-policy.png; real-company_admin-d-light-schedule.png; mock-W-ADM-09-light.png | Ganti `settings/_nav` dengan tautan kembali. |
| VWU-10 | Sidebar admin (shell) | Minor | Pengelompokan beda dari mockup (mockup: SDM, Waktu, Keuangan, Perusahaan, Sistem). Real: "Manajemen SDM", "Kehadiran & Waktu", "Keuangan & Penggajian", "Laporan & File". "Pendaftaran Wajah" (mockup "Registrasi wajah"). "Pengguna & akses", "Jadwal kerja", "Dokumen", "Audit log" tidak tampil sebagai item sendiri. "Notifikasi" dan "Bantuan" di bawah (mockup: lonceng di topbar). | real-company_admin-d-light-dashboard.png; mock-W-ADM-01-light.png | Sesuaikan `NAV` di `components/sidebar.blade.php` dengan `assets/hr.js`. |
| VWU-11 | Sidebar manajemen/CEO | Minor | Label "Reimburse & Pengajuan Taiwan" meluber tepi sidebar tanpa ellipsis. | real-manager_hrd-d-light-dashboard.png; real-ceo-d-light-dashboard.png | `text-overflow:ellipsis` + `title`, atau singkat label. |
| VWU-12 | Topbar admin | Minor | Tombol merah "Undang pengguna" ada di topbar setiap halaman (juga 404, dasbor, pengaturan). Bersaing dengan CTA halaman (mis. "Tambah Jenis Cuti", dua tombol merah). Mockup topbar hanya bantuan dan lonceng. | real-company_admin-d-light-leave-policy.png; real-company_admin-d-light-dashboard.png | Pindah ke halaman Pengguna, atau gunakan gaya sekunder. |
| VWU-13 | Kartu form (W-KRY-01, W-UM-07, W-ADM-05) | Minor | Jarak atas kartu form "Profil Pengguna", "Ubah Kata Sandi" sekitar 30 px sebelum judul, kartu "Data kepegawaian" hanya 18 px. Padding ganda `.card` + pembungkus. | real-employee-d-light-account.png; real-company_admin-d-light-settings.index.png | Samakan padding kartu form dengan `.card` (18 px). |
| VWU-14 | Beranda admin (W-ADM-01) | Minor | Kartu KPI tanpa warna nada (mockup: hijau/oranye/biru/merah muda), satuan di tengah bawah angka, kartu 2FA tanpa bar progres. Kolom Aksi di tabel audit berupa teks tebal, bukan chip Ubah/Buat. Tabel audit tanpa avatar pelaku. | real-company_admin-d-light-dashboard.png; mock-W-ADM-01-light.png | Tambah `tone` pada `x-ui.kpi`, chip pada kolom aksi, avatar pelaku. |
| VWU-15 | Jam kerja (W-ADM-10) | Minor | Copy teknis ke pengguna: "Diatur dari config/attendance.php, hubungi admin sistem untuk mengubahnya." dan "Bawaan aktif". | real-company_admin-d-light-schedule.png | Ganti dengan teks non-teknis atau sembunyikan. |
| VWU-16 | Detail pengguna (W-ADM-04) | Minor | Riwayat audit: kolom Entitas "User #3" mentah, semua baris pil "Pengguna masuk", tanpa nama pelaku. Tombol "Nonaktifkan" ada di header (mockup juga), tetapi "Kembali ke Daftar Pengguna" memakai ikon panah kiri terpisah dari breadcrumb. | real-company_admin-d-light-users.show.png; mock-W-ADM-04-light.png | Tampilkan nama entitas dan pelaku, rapikan header. |
| VWU-17 | 2FA setup (W-UM-06) | Minor | Membuka `/settings/account/two-factor/setup` langsung menghasilkan modal gaya SweetAlert ("Gagal / Periksa kembali isian formulir", ikon X merah besar, tombol OK oranye) di atas Akun saya, plus pesan inline "Pemasangan kedaluwarsa". Modal bukan komponen B-9 dan teks generik tidak sesuai penyebab. Halaman setup sendiri tidak bisa ditangkap. | real-company_admin-d-light-2fa-setup-redirect.png; mock-W-UM-06-light.png | Redirect tanpa modal, hanya alert inline dengan teks "Sesi pemasangan habis, mulai lagi". |
| VWU-18 | Login (W-UM-01) | Minor | Pada state galat, hint "Periksa huruf besar/kecil dan Caps Lock." tampil di bawah kolom sandi meski Caps Lock tidak aktif. Pada tema gelap kotak "Ingat saya" memakai kotak putih bawaan peramban, tidak mengikuti token. | real-guest-d-light-login-error.png; real-guest-d-dark-login.png | Tampilkan hint hanya saat Caps Lock aktif; beri `accent-color` / gaya checkbox. |

## (d) Layar yang cocok dengan mockup

- Login (W-UM-01), terang dan gelap: panel seni kiri, ID/EN, urutan field, tautan Play sesuai spec. Hanya posisi "Lupa kata sandi?" (F7-16) dan galat ganda berbeda. Bukti: real-guest-d-light-login.png, real-guest-d-dark-login.png, real-guest-m-light-login.png (375 px tanpa overflow).
- Reset kedaluwarsa dan Lupa sandi: tata letak dasar kartu tunggal sesuai pola (selain teks, lihat F7-9, F7-10).
- 403 Taiwan (shell dengan banner mode baca saja): konsisten. Bukti: real-taiwan_account-d-light-audit-logs.403.png.
- Mode gelap: tidak ditemukan permukaan terang kode-keras di dasbor, pengaturan, pengguna, kebijakan cuti, alur persetujuan. Kontras teks cukup. Bukti: real-company_admin-d-dark-*.png.
- Direktori karyawan admin, Komponen gaji (kosong karena data), dan kalender libur: komponen standar, tanpa pelanggaran token. Tidak ada hscroll pada 375 px di semua tangkapan admin (log hscroll kosong), tetapi lihat VWU-02/04/05 untuk pemotongan tanpa scroll.
- Kartu tenant dan avatar pada shell: monogram dan peran tampil benar untuk 7 peran (super_admin, manager_hrd, ceo, taiwan).

## (e) Yang tidak bisa dicek dan alasannya

- Mockup W-UM-01..05 dan W-ADM-02, 03, 06, 07 tidak punya frame hasil tangkapan (hanya HTML sumber), jadi dibandingkan hanya dengan spec dan audit statis.
- Frame mockup mode gelap tidak dilihat. Mode gelap hanya dinilai dari tangkapan nyata.
- Halaman yang tidak ada di tangkapan: 429, 500, 503, 419, tantangan 2FA (W-UM-05), setup 2FA (W-UM-06), state terkirim lupa sandi, invitation-accept, W-UM-09 skeleton, W-UM-10 pola umum (toast/konfirmasi), editor jenis cuti, /settings/office, kosong daftar pengguna.
- Palet perintah (Ctrl K), dropdown lonceng, pengalih tenant, sidebar off-canvas 375 px: tangkapan "state" hanya memuat dasbor, tidak ada overlay terbuka. Tidak bisa dinilai.
- Tangkapan sidebar pada tinggi viewport saja (sidebar tampak berhenti di ~900 px pada tangkapan halaman penuh). Dianggap artefak tangkapan, bukan temuan.
- 2FA setup tidak ditangkap ulang karena memulai alur setup mengubah data akun.
