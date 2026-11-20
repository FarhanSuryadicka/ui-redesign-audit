# Panduan membuat halaman mockup final (wajib dibaca agen)

Folder: `C:\PROJECT\External\System HR\ui-redesign-audit\final\`
Tujuan: mockup statis HTML/CSS **lengkap dan detail** untuk redesign HRMS PTI (web Laravel + mobile Expo). Pemilik proyek minta "detail keseluruhan, jangan separuh-separuh": setiap layar harus terisi data realistis, bukan placeholder kosong.

## Aturan keras
1. **Jangan mengedit** `assets/hr.css`, `assets/hr.js`, atau file halaman milik agen lain. Tulis hanya file yang ditugaskan.
2. CSS khusus halaman boleh di `<style>` di `<head>`, singkat, dan **hanya memakai token** (`var(--brand)`, `var(--surface)`, dst.). Jangan menulis hex langsung kecuali gradasi merek yang sudah ada.
3. Bahasa Indonesia ringkas. Tanpa emoji. Angka uang `Rp 5.200.000`, tanggal `17 Nov 2026`, jam `07.53`.
4. Tidak boleh memuat aset luar selain yang sudah di-import `hr.css` (Google Fonts). Foto karyawan hanya dari `../../mobile/mockup/assets/photos/01.webp` … `08.webp` (foto internal; nama: 01 Haryanto, 02 Farhan Suryadicka, 03 Ahmad Habibi, 04 Sari Oktavia, 05 Sella Rahmadaniah, 06 Azilzah Nur Zanafa, 07 Valleryan Virgil, 08 Mareta Aliana). Selain itu pakai avatar inisial `.av.a1`–`.a6`.
5. Setiap frame web lebar tetap 1280 px. Isi **tidak boleh meluber** keluar frame atau saling tumpang tindih. Tabel lebar: kurangi kolom, bukan memperkecil font di bawah 12 px.
6. Setelah selesai, **render dan lihat hasilnya sendiri** (lihat bagian Verifikasi), perbaiki yang rusak, baru lapor.

## Kerangka file
```html
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Judul 2–4 kata</title><link rel="stylesheet" href="assets/hr.css"><script src="assets/hr.js"></script>
<style>/* opsional, token saja */</style></head><body>
<main class="doc">
  <div class="doc-hero"><h1>Judul halaman</h1><p>Ringkasan: role, isi, perbedaan izin.</p>
    <div class="doc-toc"><a href="#s1">1 · Beranda</a> …</div></div>

  <section class="scr-sec" id="s1">
    <h2><span class="no">W-01</span>Beranda <span class="rt">/dashboard</span></h2>
    <p class="d">Satu-dua kalimat: tujuan layar dan keputusan yang dibantu.</p>
    <div class="stage">
      <div class="web" data-role="management" data-active="beranda" data-crumb="Beranda" data-create="Buat">
        … isi konten (judul .ph, kartu, tabel) …
        <!-- overlay opsional, menutup seluruh frame: -->
        <div class="overlay right"><div class="drawer">…</div></div>
      </div>
    </div>
    <div class="notes"><div><b>Kenapa begini</b>…</div><div><b>State</b>kosong / error / …</div><div><b>Beda role</b>…</div></div>
  </section>
</main>
<footer class="doc"><div class="doc-foot">Mockup statis · data contoh · 17 Nov 2026</div></footer>
</body></html>
```
`hr.js` otomatis membuat: navigasi atas dokumen, tombol Terang/Gelap, sidebar + topbar web, status bar + tab bar mobile.

### Atribut web `.web`
- `data-role`: `super_admin` | `company_admin` | `management` | `taiwan` | `employee`
- `data-active`: kunci menu yang menyala (lihat daftar di bawah). Untuk submenu pakai kunci submenu (`matriks`, `rekap`, `evaluasi`, `departemen`, `posisi`, `resign`).
- `data-crumb`: `"Absensi / Matriks bulanan"`. `data-create`: teks tombol merah di topbar (opsional).
- Role `taiwan` otomatis memasang banner "Mode baca saja"; tambahkan atribut `data-nobanner` bila tidak perlu.

Kunci menu:
- super_admin: `dash, perusahaan, langganan, pengguna, peran, audit, integrasi, kesehatan, pengaturan, bantuan`
- company_admin: `beranda, inbox, karyawan(departemen,posisi,resign), pengguna, wajah, absensi(matriks,rekap,evaluasi), jadwal, cuti, lembur, payroll, reimburse, pengumuman, dokumen, laporan, audit, pengaturan`
- management: sama seperti company_admin tanpa `pengguna`
- taiwan: `beranda, pusat, karyawan, absensi, cuti, lembur, payroll, reimburse, laporan, dokumen, pengaturan`
- employee: `akun, keamanan, aplikasi`

### Atribut mobile `.phone`
```html
<div class="ph-wrap"><div class="phone" data-time="07.52" data-tab="beranda" data-badge="6"><div class="scr">
  <div class="mbody"> … </div>
  <!-- tombol bawah opsional: <div class="mfoot"><span class="mbtn ghost">Tolak</span><span class="mbtn">Setujui</span></div> -->
</div></div><div class="ph-cap"><b>04 · Beranda</b><code>beranda</code> · catatan singkat</div></div>
```
- `data-tab`: `beranda|kehadiran|pengajuan|gaji` → tab bar gelap + tombol scan di tengah. Hilangkan untuk layar penuh (scan, form, detail).
- `data-lt`: status bar teks putih (untuk layar latar gelap). `data-nosb`: tanpa status bar.
- Bungkus beberapa HP dalam `<div class="phones">` di dalam `.stage`.

## Ikon
`<i data-i="nama" class="sm"></i>` → diganti SVG. Ukuran: (kosong)=18px, `sm`=14, `lg`=22, `xl`=28. Daftar nama ada di objek `I` di `assets/hr.js` (home, inbox, users, user, userPlus, userX, clock, cal, calCheck, card, wallet, receipt, mega, file, fileText, folder, chart, pie, trend, gear, building, shield, shieldCheck, key, lock, history, plug, face, scan, pin, bell, search, plus, minus, check, x, chevR, chevL, chevD, chevUD, arrowR, arrowL, arrowUp, arrowDown, ext, filter, sliders, download, upload, edit, trash, more, moreV, eye, eyeOff, info, alert, alertC, help, logout, globe, phone, mail, plane, zap, moonClock, sparkle, layers, grid, list, tree, briefcase, print, copy, refresh, send, paperclip, image, camera, fingerprint, money, calc, package, flag, smile, wifi, battery, signal, star, cake, target, server, activity, toggle, hash, translate, dollar, hand, coffee, box). Jangan pakai nama lain.

## Komponen (lihat `assets/hr.css`)
Judul `.ph` (h3 + p + `.acts`), tombol `.btn` (`.ghost .soft .dark .ok .danger .link .sm .lg`), kartu `.card` (`.ch` header, `.p0` + `.card-h`/`.card-f`), aksen gelap `.accent`, grid `.g .g2 .g3 .g4 .g-21 .g-12 .g-31 .span2`, KPI `.kpis > .kpi(.t1-.t4)` dengan `.h .ic .v .f .trend .prog`, status `.st.ok|warn|info|dg|n|br|vi (.dot)`, `.tag`, avatar `.av`, `.who`, toolbar `.toolbar .search .fbtn(.on) .pills .tabs .bulk`, tabel `.tbl (.dense) .cbx(.on) .r .c`, matriks `.matrix .mx.h|t|c|s|a|l|o`, daftar `.list .li .ai.*  .go`, deskripsi `.dl .kv`, form `.form .fld .inp(.ph .focus .bad .area .sel) .drop .tog(.on) .radio(.on) .opt(.on) .form-sec .sticky-act`, langkah `.steps .step(.done .now .no)` dan `.hsteps .hstep`, `.empty`, `.alert.info|warn|dg|ok|n`, `.toast`, overlay `.overlay(.right) .modal(.wide) .drawer .cmdk`, grafik `.legend .ring .bars .hbar .cal` atau SVG inline (pakai `var(--ok)` dll. di atribut `fill`/`stroke`), kode `.code .diff-old .diff-new`, auth `.auth .art .form-side`.
Mobile: `.mbody .mh2 .mback .mcard(.p) .mrow .msec .mbtn(.ghost .white .dis) .mfoot .mchips .mseg .mfld .sheet .scrim .nameTag .heroP(.rings .photo .monoP .addph .txt .dt .clk .sh .lc .tm .go2) .week .qa(.q1-.q5) .sum .cam(.frame.ok|bad .tags .cue) .map(.geo .me .lbl .tall) .slide .req(.t .meta .acts .wl) .okP(.phc .badge .big) .g2m .slipHero(.amt .eye) .lr(.tot) .lock .notif .widget .onb .art2 .dots`.

## Data contoh (jaga konsisten antar halaman)
- Hari ini: **Selasa, 17 November 2026**, jam 07.52 WIB. Periode payroll berjalan: **November 2026** (tutup 25 Nov, bayar 28 Nov). Bulan lalu Oktober 2026.
- Perusahaan tenant: **PT Perseverance Technology Indonesia (PTI)**, kantor **Kantor Pusat PTI, Cikarang** (radius absen 100 m) dan **Gudang Karawang** (radius 150 m). 196 karyawan aktif. Induk di Taiwan.
- Tenant lain (untuk Super Admin): PT Sinar Logam Presisi (84 karyawan), CV Mitra Pangan Nusantara (41), PT Delta Kemas (132, masa uji coba), Aranus Tech (internal, 12).
- Departemen: Produksi (72), Quality Control (18), Gudang & Logistik (24), Engineering (16), R&D (9), HRD & GA (8), Finance (7), Sales (14), IT (6), Management (4), Maintenance (18).
- Orang: Rina Wulandari (Manager HRD), Dimas Aditya (Admin Perusahaan), Lin Wei-Ting (Taiwan Account), Farhan Suryadicka (Super Admin), Budi Santoso (CEO), Hendra Gunawan (R&D Leader), Andi Saputra (Software Engineer, Engineering, NIK PTI-0241, bergabung 3 Mar 2023), Dewi Lestari (Operator Produksi), Ahmad Fauzi (Teknisi Maintenance), Rudi Setiawan (Supervisor Produksi), Siti Nurhaliza (QC Inspector), Yoga Kurniawan (Staf Gudang), Maya Fitri (Admin Gudang), Bagus Hartono (Operator CNC), Nur Aini (Finance Staff), Eko Saputra (Operational), Andi Pratama (Operator Produksi), Haryanto (Supervisor Engineering, punya foto 01), Sari Oktavia (HR Staff, foto 04).
- Shift: Reguler 08.00–17.00; Pagi 07.00–15.00; Siang 15.00–23.00; Malam 23.00–07.00. Istirahat 60 menit.
- Absensi hari ini: hadir 182 dari 196 (93%), terlambat 7 (rata-rata 14 menit), cuti/izin 5 (3 cuti, 2 sakit), belum absen 2.
- Persetujuan menunggu: 22 total = cuti 4, lembur 3, reimburse 5, koreksi absen 2, absen perlu ditinjau 8.
- Alur persetujuan (final, sesuai `ApprovalAuthorizationService`): semua pengajuan umum (cuti, izin/sakit, lembur, reimburse lokal, koreksi absen, klarifikasi) diputuskan SATU kali oleh General Manager / Asisten GM / Management; tanpa Tier 1/2/3, tanpa tier Finance, tanpa batas Rp 5 jt. Pengecualian: pengajuan/reimburse ke pusat (`central_request`) = Karyawan → R&D Software Engineering Leader → General Manager → CEO → Kantor Pusat Taiwan; ini fitur KHUSUS tenant (aktif untuk PTI) dan harus diberi tag "Alur khusus · aktif untuk perusahaan tertentu (PTI)". Lembur maksimal 40 jam/bulan per orang (peringatan bila lewat). Layar pra-login tidak boleh menampilkan data tenant. App di lock-screen/push = "HRMS" (produk), deep link `hrms://` (skema final menyusul nama produk). Catatan riwayat: halaman mobile dulu bernama "mobile-d-*" (Arah D), kini mobile-karyawan/pengajuan/approver.
- Cuti tahunan: jatah 12 hari/tahun; Andi Saputra terpakai 4, sisa 8. Jenis: Cuti tahunan, Sakit (perlu surat dokter > 1 hari), Izin, Cuti melahirkan, Cuti besar, Dinas luar.
- Payroll Nov: tahap 1 Tarik data absensi & lembur (selesai 15 Nov) → 2 Evaluasi pra-finalisasi (sekarang, 3 karyawan perlu dicek) → 3 Finalisasi & slip (25 Nov) → 4 Pembayaran (28 Nov, terkunci setelah dibayar). Total gaji bersih Okt Rp 1.284.650.000. Contoh slip Andi Okt: pendapatan Rp 9.212.500, potongan Rp 612.500, bersih Rp 8.600.000 (gaji pokok 7.500.000, tunjangan transport 600.000, makan 550.000, lembur 562.500; potongan BPJS Kesehatan 75.000, BPJS TK 150.000, PPh 21 387.500).
- Wajah: kecocokan berhasil 0,82 / anti-spoof 0,99; gagal 0,31 / 0,21; ambang 0,45 / 0,60. Registrasi wajah 3 pose (depan, kiri, kanan) perlu disetujui HRD.
- Taiwan Account: membaca semua data PTI (tidak bisa mengubah), menyetujui **Pengajuan ke pusat** (minta barang/dana ke kantor pusat Taiwan), bahasa ID/EN/中文.
- Karyawan biasa: memakai **aplikasi mobile**; di web hanya akun & keamanan.
- Super Admin: penyedia platform (Aranus Tech), mengelola tenant, paket, pengguna global, peran & izin, audit, integrasi (face-service, Firebase FCM, email SMTP, peta OSM), status layanan.

## Sumber fakta di repo (baca sebelum menggambar)
- Screenshot UI lama per role & rute: `C:\PROJECT\External\System HR\ui-redesign-audit\screens\web\<role>\desktop\NN-<route>.png` (role: super_admin, company_admin, manager_hrd, ceo, rd_leader, taiwan_account, employee, guest) dan `...\screens\mobile\<role>\light\*.png`. Lihat untuk tahu field/kolom yang sudah ada. **Desain baru tidak meniru tampilan lama**, hanya memakai isi/fieldnya.
- Kode web Laravel: `C:\PROJECT\External\System HR\web\` (routes/web.php, resources/views/**, app/Http/Controllers/**). Pakai grep terarah, jangan baca vendor.
- Mobile: spesifikasi layar `C:\PROJECT\External\System HR\mobile\docs\screens.md`, alur `...\mobile\docs\flows.md`, mockup lama `...\mobile\mockup\index.html` + `...\mobile\mockup\screenshots\light\*.png`.
- Audit UX: `C:\PROJECT\External\System HR\ui-redesign-audit\audit-web.html`, `audit-mobile.html`, arah desain `arah-desain.html`.

## Arah visual yang sudah disetujui
- Web: **Soft Bento**: latar abu terang, sidebar putih mengambang, kartu putih radius 18–24 px, tile KPI pastel, grafik nyata (batang, donat, garis), ikon berwarna per jenis, merah merek `#BE1E2D` hanya untuk aksi utama/menu aktif/badge. Halaman tabel tetap padat dan rapi.
- Mobile: **hero marun dengan foto cutout karyawan** di Beranda (foto keluar dari atas kartu), strip 7 hari, akses cepat ikon kotak berwarna, tab bar gelap mengambang dengan tombol scan di tengah, alur absen kamera + peta geofence + geser untuk absen, layar sukses dengan foto.
- Status selalu ikon/titik + teks + warna (bukan warna saja).

## Verifikasi (wajib)
Script render ada di `C:\Users\farha\AppData\Local\Temp\claude\05b7763dd8973107\25d14b3d-8f61-4be7-9a79-caeaae69235d\scratchpad\shots\page.mjs`.
```
cd "C:/Users/farha/AppData/Local/Temp/claude/05b7763dd8973107/25d14b3d-8f61-4be7-9a79-caeaae69235d/scratchpad/shots"
node page.mjs <nama-file.html> <prefix-unik>          # terang
node page.mjs <nama-file.html> <prefix-unik>-d dark   # gelap
```
Menghasilkan `<prefix>-01.jpg`, `-02.jpg`… satu per section di folder itu. Buka beberapa dengan Read untuk dicek (teks terpotong, kartu meluber, elemen tumpang tindih, kontras gelap). Script juga mencetak `ERR`/`FAIL` bila ada error JS atau file gagal dimuat; harus bersih. Pakai prefix unik (misal nama file) agar tidak menimpa milik agen lain.

## Laporan akhir (singkat)
Daftar section yang dibuat (nomor + judul), hal yang sengaja dilewati beserta alasannya, dan temuan data/izin dari kode yang perlu diketahui pemilik.
