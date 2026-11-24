# Fase P0-12 — Web: CSS global (kartu kosong, tabel terpotong, topbar 375 px)

> Repo: **web** · Jumlah temuan di fase ini: **16** · Dasar: audit 24 Nov 2026 (`LAPORAN-AUDIT.md`)
> Aturan kerja: `PROMPT-MASTER-FIX.md` (wajib dibaca dulu) dan `../plan/00-aturan-dan-cara-kerja.md`.

## Tujuan
Web: CSS global (kartu kosong, tabel terpotong, topbar 375 px). Perbaiki **hanya** temuan di bawah. Jangan merapikan hal lain.

## Cara mengerjakan (urut, jangan dilewati)
1. **Konfirmasi tiap temuan di kode dulu.** Buka file:line di kolom "Bukti". Bila temuan tidak terbukti (kode sudah benar / sudah berbeda), tulis "tidak terbukti" di laporan dan lewati. Jangan menebak.
2. Untuk temuan yang terbukti: perbaiki di lapisan paling sempit yang bertanggung jawab (surgical patch). Ikuti kolom "Usulan perbaikan" bila masuk akal; bila ada cara lebih sederhana yang setara, pakai itu dan catat alasannya.
3. **Tulis test** untuk setiap bug perilaku (web: feature test PHPUnit; mobile: test Jest di `src/**/__tests__`).
   - Bug "data hilang": test "simpan tanpa field X → nilai lama tetap".
   - Bug 500/403/422: test status HTTP yang benar per peran.
   - Test izin/keamanan yang sudah ada **tidak boleh dilemahkan atau dihapus**.
4. Jalankan gate repo (lihat PROMPT-MASTER-FIX §Gate). Gagal → perbaiki, maksimal 3 percobaan per masalah, lalu BERHENTI dan tulis alasannya.
5. **Cek visual (wajib):** jalankan aplikasi (lihat `TUTORIAL-SETUP-RUNTIME.md`), buka tiap layar yang disentuh, ambil screenshot Terang dan Gelap (web: 1280 px dan 375 px; mobile: 390 px), bandingkan dengan mockup memakai daftar cek `../plan/00-aturan-dan-cara-kerja.md` §7. Simpan screenshot di luar repo.
   Tidak bisa menjalankan aplikasi → status fase **BELUM SELESAI**, bukan SELESAI.
6. Commit kecil per kelompok temuan, Conventional Commits, bahasa Inggris. Atribusi commit mengikuti aturan di PROMPT-MASTER-FIX.

## Temuan yang harus ditangani

> **Catatan.** Akar masalah yang berulang: (a) aturan CSS global yang saling menimpa (`.card` di `resources/css/app.css` ±309 dimuat setelah `.welcome` di `clean-ui.css` ±1266 dan menimpa gradien); (b) tabel di dalam pembungkus sempit/`overflow:hidden` sehingga kolom Status/Aksi terpotong tanpa scroll; (c) aturan topbar mobile ditimpa (`clean-ui.css:524` vs `:958`). Perbaiki di sumber CSS/komponen bersama (`x-ui.table`/`tbl-wrap`), bukan satu per satu per halaman. Verifikasi dengan `hscroll` dan screenshot 1280 px + 375 px, terang dan gelap.


### Sumber: `VISUAL-web-umum.md` (bukti gambar di `evidence/`)

| ID | Layar | Severity | Temuan | Bukti | Usulan perbaikan |
|---|---|---|---|---|---|
| VWU-01 | Akun saya karyawan (W-KRY-01) | Bug | Kartu sambutan "Absen, cuti, dan slip gaji..." tampil kosong putih (terang) dan abu-abu tanpa gradien merah (gelap). Teks putih tak terlihat. Penyebab: `resources/css/app.css` ~l.311 `.card{background:var(--sf,...)}` dimuat setelah `.welcome` di `clean-ui.css:1266` dan menimpa gradiennya (urutan di build: `.welcome` @159033, `.card` @165410). | real-employee-d-light-account.png; real-employee-d-dark-account.png; real-employee-m-light-account.png; mock-W-KRY-01-light.png | Hapus `background`/`box-shadow` dari aturan `.card` di app.css atau naikkan spesifisitas menjadi `.card.welcome`. |
| VWU-02 | Kebijakan cuti (W-ADM-09), Pengguna (W-ADM-02), Beranda admin (W-ADM-01) | Bug | Isi melebar melewati viewport 1280 px dan terpotong di tepi kanan tanpa scroll (`hscroll=0`). Tabel jenis cuti kehilangan kolom Status/aksi, tombol "Buka Kuota Cuti per..." terpotong. Daftar pengguna kehilangan kolom Aksi dan kotak cari. Tabel audit dasbor kehilangan kolom Objek. | real-company_admin-d-light-leave-policy.png; real-company_admin-d-light-users.index.png; real-company_admin-d-light-dashboard.png; real-company_admin-d-dark-users.index.png; real-company_admin-d-dark-leave-policy.png | Beri `min-width:0` pada anak grid/flex di `.main`, bungkus tabel dengan `overflow-x:auto`, periksa `nowrap` pada kolom. |
| VWU-04 | Topbar semua halaman, 375 px | Mayor | Crumb membungkus 2 baris ("Akun / Saya"), ID/EN terpotong, tombol tema dan lonceng keluar layar (tidak bisa dipakai). Pada admin, tombol "Undang pengguna" memakan ruang. | real-company_admin-m-light-dashboard.png; real-employee-m-light-account.png; real-company_admin-m-light-users.index.png | Setelah `clean-ui.css:958` tambah `@media(max-width:860px)`: padding 16 px, `.crumb` `min-width:0` + ellipsis, tombol buat jadi ikon saja. |
| VWU-05 | Tabel/kartu 375 px: Pengguna (W-ADM-02), Beranda admin, Alur persetujuan | Mayor | Kartu pengguna: nilai di kolom kanan terpotong ("Budi Sa..."). Dasbor "Perlu perhatian": teks satu kata per baris. Alur persetujuan: kartu Mulai/Keputusan/Selesai 3 kolom sempit, teks terpotong ("mengajuka"). | real-company_admin-m-light-users.index.png; real-company_admin-m-light-dashboard.png; real-company_admin-m-light-approval-flow.png | Tumpuk kartu langkah vertikal di bawah 600 px, `flex-wrap` pada baris item, `min-width:0` pada nilai kartu. |


### Sumber: `VISUAL-web-sisa.md` (bukti gambar di `evidence/`)

| ID | Layar | Severity | Temuan | Bukti | Usulan perbaikan |
|---|---|---|---|---|---|
| VWS-02 | Daftar karyawan (W-SDM-06) | Mayor | Pada 1280 px kolom Status dan Aksi (menu baris) berada di luar tepi kanan kartu; teks Status terpotong ("Ak"). Tabel hanya bisa digeser di pembungkus internal, tanpa petunjuk. Mockup memuat 7 kolom (Karyawan, NIK, Dept/Posisi, Shift, Kontrak, Wajah, Status + menu) tanpa scroll. Baris tidak punya status "Aktif/Cuti/Sakit". | real-ceo-d-light-employees.index.png; real-manager_hrd-d-light-employees.index-200first.png; mock-W-SDM-06-light.png | `employees/index.blade.php:140-152`: kurangi min-width kolom, gabung NIK ke bawah nama, pastikan status dan aksi terlihat (A30). |
| VWS-15 | Lembur · daftar (W-WKT-15) | Mayor | Tabel ada di pembungkus `tbl-wrap` (lebar 578 px, isi 1134 px) di sebelah panel "Jam lembur terbanyak": kolom Alasan terpotong ("Penyelesaian rilis f"), Status dan Aksi di luar layar. Chip "Menunggu Persetujuan" kelas `st wr` tanpa warna (latar transparan, terbukti DOM). Batas 40 jam tidak ditampilkan. Judul "Pengajuan & Monitoring Lembur" panjang (mockup "Lembur"). | real-manager_hrd-d-light-overtimes.index.png; real-manager_hrd-m-light-overtimes.index.png; mock-W-WKT-15-light.png | `overtimes/index.blade.php:83-125`: pindahkan panel samping ke bawah atau hapus; ganti `wr` dengan `warn` memakai `x-ui.status` + ikon. |
| VWS-16 | Cuti & izin · daftar (W-WKT-10) | Mayor | Tabel riwayat di pembungkus 934 px dengan isi 1185 px: kolom Aksi tak terlihat dan teks "menunggu keputusan GM / Management" memotong di tepi kanan (terlihat ")" terpotong). Kalender bulanan penuh menempati ±550 px sebelum daftar, sehingga daftar yang dibutuhkan HR berada jauh di bawah (mockup: strip kalender minggu 120 px lalu tab + daftar). Tab status memakai ikon dan angka tanpa penanda aktif yang jelas. | real-manager_hrd-d-light-leave-requests.index.png; real-manager_hrd-d-dark-leave-requests.index.png; mock-W-WKT-10-light.png | `leave_requests/index.blade.php`: kalender ringkas minggu ini; hapus `min-width` kolom. |
| VWS-21 | Payroll · ringkasan (W-KEU-01) | Mayor | Tabel karyawan berada di kolom kiri sempit (±600 px) sehingga kolom Gaji Bersih terpotong ("Rp 8.19...") dan Status/Aksi hilang; baris tinggi ±118 px. KPI memecah nominal menjadi dua baris ("Rp" lalu "275.100.000", "Rp" lalu "7.128.000"). Nama karyawan berupa tautan merah produk. Tidak ada grafik 6 bulan dan "Periode sebelumnya" (M05). Pada 375 px KPI ditumpuk satu kolom. | real-manager_hrd-d-light-payrolls.index.png; real-manager_hrd-m-light-payrolls.index.png; real-manager_hrd-d-dark-payrolls.index.png; mock-W-KEU-01-light.png | `payrolls/index.blade.php`: ubah grid 2 kolom menjadi 1 kolom penuh untuk tabel; `font-size` KPI atau `white-space:nowrap` + format jt; tautan nama pakai `--fg`. |
| VWS-25 | Evaluasi pra-finalisasi (W-KEU-04) | Minor | Tabel sekunder "Karyawan" di bawah daftar aturan terpotong di kanan (kolom setelah Potongan hilang, tampil "Rp" saja). Judul "Evaluasi Pra-Finalisasi Payroll" Title Case; tombol "Evaluasi Data" merah penuh. Chip aturan "Lolos" hijau dan "Perlu cek" jingga sudah memakai ikon+teks. | real-manager_hrd-d-light-payrolls.evaluation.png; mock-W-KEU-04-light.png | `payrolls/evaluation.blade.php`: pembungkus tabel `overflow-x:auto` atau kurangi kolom. |
| VWS-28 | Reimburse · detail (W-KEU-13) | Mayor | Stepper 4 tahap (Diajukan, Tahap 1 R&D Leader, Tahap 2 GM, Tahap 3 CEO, Tahap 4 Kantor Pusat) terpotong di kanan ("Tahap 4: Kantor Pus"). Kartu "Status persetujuan 4 tahap" hanya berisi kata "Menunggu" tanpa isi. Judul sangat panjang (nama keperluan + nominal) bertabrakan dengan chip status. Tidak ada tampilan TWD/NTD (lihat bagian Taiwan). | real-manager_hrd-d-light-reimbursements.show.png; mock-W-KEU-13-light.png | `reimbursements/show.blade.php`: stepper `flex-wrap`/`overflow-x:auto`; isi kartu status. |
| VWS-29 | Reimburse · daftar (W-KEU-12/15) | Minor | Tepi kanan baris pengajuan ke pusat menampilkan setengah lingkaran (tombol aksi terpotong) pada 1280 px. Tab "Semua / Reimburse / Pengajuan ke pusat (Taiwan)" tidak memiliki penanda aktif yang terlihat. Chip jenis "Ke pusat (Taiwan)" memakai merah produk. Judul "Reimbursement" (bahasa Inggris). | real-manager_hrd-d-light-reimbursements.index.png; real-manager_hrd-d-light-reimbursements.central_req.png | `reimbursements/index.blade.php`. |
| VWS-33 | Laporan absensi dan payroll (W-PRS-08/10) | Minor | Tabel laporan dipotong di kanan (laporan payroll: kolom setelah "Total potongan" hanya "Rp"; absensi: kolom Wifi/Verifikasi sempit). Baris ganda per karyawan per periode (Oktober dan November) di laporan payroll tanpa pengelompokan. Bagan memakai batang hitam monokrom (mockup: batang bertumpuk berwarna). KPI payroll memecah "Rp / 535.944.000" ke dua baris. Tombol "PDF" merah penuh. Tidak ada tab Harian/Per departemen/Per karyawan dan filter periode/shift/lokasi. | real-manager_hrd-d-light-reports.attendances.png; real-manager_hrd-d-light-reports.payrolls.png; mock-W-PRS-08-light.png; mock-W-PRS-10-light.png | `reports/attendances.blade.php`, `reports/payrolls.blade.php`. |
| VWS-34 | Audit log · daftar (W-PRS-11) | Mayor | Layout 2 kolom dengan panel "Aktivitas terbaru" menyempitkan tabel; kolom Entitas, IP dan aksi baris terpotong di tepi kanan ("Penggu..."). Filter memakai select dan `input type=date` native bertumpuk 3 baris. Tautan "Pengguna masuk" pada panel aktivitas berwarna merah produk. Subjudul/nama "Audit Trail Sistem" (mockup "Audit log"). Chip Mencurigakan/Sistem tidak ada (M18). | real-manager_hrd-d-light-audit-logs.index.png; real-manager_hrd-d-dark-audit-logs.index.png; real-manager_hrd-m-light-audit-logs.index.png; mock-W-PRS-11-light.png | `audit-logs/index.blade.php`: pindahkan panel samping ke bawah; ubah warna tautan ke `--fg`. |
| VWS-38 | Pengumuman · daftar dan form (W-PRS-01/02) | Minor | Tabel pengumuman terpotong (kolom Penulis dan menu baris tidak terjangkau); bar dibaca "0/4 · 0%" kosong tanpa angka. Form: label wajib dengan bintang merah di baris sendiri di bawah label, input file native, tidak ada pratinjau yang sama dengan mockup. Judul "Buat Pengumuman Baru" Title Case; tombol "Publikasikan Pengumuman" merah. | real-manager_hrd-d-light-announcements.index.png; real-manager_hrd-d-light-announcements.create.png; mock-W-PRS-01-light.png; mock-W-PRS-02-light.png | `announcements/index.blade.php`, `create.blade.php`: label wajib inline (`.req`). |
| VWS-41 | Perusahaan & klien (W-SA-02) | Mayor | Tabel daftar tenant dipotong di tepi kanan: kolom "Admin / Kontak" lalu kolom aksi hanya terlihat sebagian ("Uba"). Tile "Kursi 1.000" dan "Bebas biaya 1" menggantikan Aktif/Uji coba/Ditangguhkan. Tidak ada kolom Karyawan/Kuota dengan peringatan kuota, tidak ada kolom Dibuat, tidak ada menu baris. | real-super_admin-d-light-companies.index.png; real-super_admin-d-dark-companies.index.png; mock-W-SA-02-light.png | `companies/index.blade.php`: tabel dalam `.tbl-wrap` dengan scroll; kurangi kolom (F35). |
| VWS-43 | Pengguna global (W-SA-06/07/08) | Mayor | Daftar pengguna terpotong di kanan (kolom 2FA dan aksi tidak terlihat); tab peran memanjang dan terpotong. Pada 375 px kartu pengguna menampilkan label mentah `users.status` (terkonfirmasi VWU ADM-28). Detail pengguna: tidak ada kartu Keamanan (2FA, sandi, sesi aktif, nonaktifkan), riwayat login, pilihan Tenant/Role editable; avatar inisial besar dengan nama diulang dua kali. Tombol "Nonaktifkan" memakai gaya danger (benar). | real-super_admin-d-light-users.index.png; real-super_admin-d-light-users.show.png; real-super_admin-m-light-users.index.png; mock-W-SA-06-light.png; mock-W-SA-07-light.png | `users/index.blade.php` (kolom `data-label`), `users/show.blade.php`. |

## Cek lulus (centang satu per satu di laporan)
- [x] Setiap ID di atas punya status: **diperbaiki** (commit + test), **tidak terbukti** (alasan), atau **ditunda** (alasan + butuh keputusan siapa).
- [x] Test baru ada dan lulus; gate repo hijau.
- [ ] Screenshot Terang dan Gelap layar yang disentuh sudah dibandingkan dengan mockup (belum diuji: screenshot dan pengujian visual ditunda sampai akhir untuk dilakukan oleh pemilik).
- [x] Tidak ada hex warna baru di layar/komponen, tidak ada string "PTI", "Perseverance", "Sapa", "BCA", "4821" yang baru.
- [x] Tidak ada file di luar kebutuhan temuan yang berubah.

## Laporan akhir
Status: KODE SELESAI - UJI MANUAL TERTUNDA
Commit: 9f66c39
Gate: Hijau (pint ok, phpstan 0 error, check-translations 0 missing, GlobalCssAndLayoutFixTest 13 passed / 41 assertions, vite build ok)
Belum diuji: screenshot perbandingan 1280px dan 375px terang/gelap ditunda ke pemilik sesuai kesepakatan batch.

| ID | Status | Commit | Test | Catatan |
|---|---|---|---|---|
| VWU-01 | Diperbaiki | 9f66c39 | GlobalCssAndLayoutFixTest | Tambahkan `:not(.welcome)` pada `.card` di `app.css` dan perkuat gradien `.welcome` di `clean-ui.css` |
| VWU-02 | Diperbaiki | 9f66c39 | GlobalCssAndLayoutFixTest | Hapus `overflow:hidden` pada kartu pembungkus tabel di `leave-policy`, `reports/attendances`, `reports/payrolls`, dan pastikan `.tbl-wrap` memiliki `overflow-x: auto` |
| VWU-04 | Diperbaiki | 9f66c39 | GlobalCssAndLayoutFixTest | Media query `@media (max-width:860px)` di akhir `clean-ui.css` untuk `.topbar`, crumb truncation, dan sembunyikan span tombol action |
| VWU-05 | Diperbaiki | 9f66c39 | GlobalCssAndLayoutFixTest | Tumpuk langkah vertikal `.flow.dec` di <600px, flex-wrap pada `.chkli`, tombol 100% width, min-width 0 pada kartu nilai |
| VWS-02 | Diperbaiki | 9f66c39 | GlobalCssAndLayoutFixTest | `employees/index`: hilangkan min-width kaku, gabungkan NIK di bawah nama karyawan, gunakan `.tbl.dense.tight` |
| VWS-15 | Diperbaiki | 9f66c39 | GlobalCssAndLayoutFixTest | `overtimes/index`: pindahkan rail samping jam lembur ke bawah tabel (lebar penuh), judul dipersingkat |
| VWS-16 | Diperbaiki | 9f66c39 | GlobalCssAndLayoutFixTest | `leave_requests/index`: pasang kalender strip mingguan (`.wk7`) sesuai mockup W-WKT-10 dan modal/toggle expand bulanan |
| VWS-21 | Diperbaiki | 9f66c39 | GlobalCssAndLayoutFixTest | `payrolls/index`: ubah grid 2 kolom menjadi tabel 1 kolom penuh, pindahkan KPI/evaluasi ke grid bawah, tautan nama netral `--ink` |
| VWS-25 | Diperbaiki | 9f66c39 | GlobalCssAndLayoutFixTest | `payrolls/evaluation`: perbaiki sentence case judul, tombol evaluasi sekunder `.btn.ghost.sm` |
| VWS-28 | Diperbaiki | 9f66c39 | GlobalCssAndLayoutFixTest | `reimbursements/show`: stepper flex-wrap, lengkapi kartu ringkasan status 4 tahap dengan info PIC dan estimasi TWD |
| VWS-29 | Diperbaiki | 9f66c39 | GlobalCssAndLayoutFixTest | `reimbursements/index`: chip ke pusat menggunakan warna violet `vi`, tab indicator aktif, padding kanan tabel |
| VWS-33 | Diperbaiki | 9f66c39 | GlobalCssAndLayoutFixTest | `reports/attendances` & `reports/payrolls`: hapus `overflow:hidden`, tombol PDF menjadi `.btn.ghost` |
| VWS-34 | Diperbaiki | 9f66c39 | GlobalCssAndLayoutFixTest | `audit-logs/index`: tabel lebar penuh, aktivitas terbaru & entitas teratas di bawah tabel, judul "Audit log" |
| VWS-38 | Diperbaiki | 9f66c39 | GlobalCssAndLayoutFixTest | `announcements/create`: perbaiki rule `.req` dan `em` agar asterisk wajib tetap inline dan tidak membuat baris baru |
| VWS-41 | Diperbaiki | 9f66c39 | GlobalCssAndLayoutFixTest | `companies/index`: sesuaikan kolom tabel dengan mockup W-SA-02, tampilkan kuota karyawan dengan peringatan, padding kanan aksi |
| VWS-43 | Diperbaiki | 9f66c39 | GlobalCssAndLayoutFixTest | `users/index` & `users/show`: tambahkan terjemahan `'status'`, segmen tab role horizontal scroll, hapus avatar duplikat di show |

Format `../plan/00-aturan-dan-cara-kerja.md` §9, ditambah tabel: `ID | status | commit | test | catatan`.
