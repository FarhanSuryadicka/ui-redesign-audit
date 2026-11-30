# Fase VIS-5 — Persetujuan + Reimburse & ke pusat

> Repo: **web**. Ukuran: L. Prasyarat: VIS-4b selesai.
> Aturan kerja: `PROMPT-MASTER-VISUAL.md`. Bukti: `bukti/gm-inbox-light.png`, `bukti/{lead,ceo,tw}-inbox-light.png`, `bukti/gm-rb-light.png`, `bukti/{lead,ceo,tw}-rb-light.png`.

## Tujuan
Layar Persetujuan dan Reimburse & ke pusat sesuai `PAGES.inbox` (`prototipe-web.html:832-`, `detail()` setelahnya) dan `PAGES.rb` (:1045-1064). Logika status ke pusat sudah benar setelah VIS-1a B1; fase ini menyusun tampilannya.

## Fakta kode (diverifikasi 30 Nov 2026)
- Persetujuan: `resources/views/approvals/index.blade.php` (848 baris; daftar `:~90-145`, detail `:148-245`, kaki tombol `:245-270`, JS pilih item `:330-760`, modal tolak ke pusat `:817`). Data `app/Services/ApprovalInboxQuery.php` (`paginate` `:48`, `summaryForUser` `:128`, `findDetail` `:200`, pemetaan baris `:~500-640`). Route `approvals.index`, `approvals.history`, `approvals.batch_overtimes` (`routes/web.php:159-164`); URL setujui/tolak per item `approve_url`/`reject_url`.
- Sekarang (GM): judul "Inbox persetujuan", seg Menunggu/Selesai + tombol "Setujui semua lembur (2)" + "Aturan persetujuan" di kepala; tab jenis Semua/Cuti/Lembur/Reimburse/Ke pusat terpotong ("K…"); item 4 baris dengan "Pemutus: GM / Management" diulang; detail: stepper 3 langkah (VIS-1a B1), 3–4 sel info, Alasan, "Kalender tim" (sering kosong), kaki: catatan opsional + Tolak + **Setujui hijau**.
- Reimburse: `resources/views/reimbursements/index.blade.php` (436 baris). Sekarang: judul "Reimburse & Pengajuan Pusat", 3 tombol kepala (Pratinjau Form Pusat A4, Ekspor, Inbox Persetujuan), tab Semua/Reimburse/Pengajuan ke pusat (Taiwan), ringkasan 4 angka, 3 dropdown + tombol "Semua", chip status bernilai 0, tabel: Pengaju, Kategori, Nominal (+NT$), Bukti selalu "0 file", Posisi (jabatan), Prioritas selalu "Normal"; **tidak ada kolom status/langkah dan aksi yang terlihat** di 1280 px.

## Target
**Persetujuan** (semua pemutus):
1. Kepala "Persetujuan" · "<n> menunggu Anda · <ruang lingkup per peran>" (GM: cuti, izin, lembur, reimburse, dan langkah 2 pengajuan ke pusat; Lead: langkah 1 dari 4 …; CEO: langkah 3 dari 4; Taiwan: langkah 4 dari 4). Aksi: seg Menunggu (n) / Riwayat (n) saja. "Setujui semua lembur" pindah ke daftar saat filter Lembur aktif (satu tombol di atas daftar). "Aturan persetujuan" pindah ke Pengaturan (sudah ada `settings.approval-flow`).
2. Kiri: seg jenis untuk GM: Semua / Cuti & izin / Lembur / Uang (reimburse + ke pusat). Item 2–3 baris: baris 1 nama (atau judul untuk ke pusat) + umur; baris 2 "jenis · tanggal · durasi" atau "kategori · nominal"; baris 3 pill hanya bila ada: "Lewat 2 hari", peringatan (mis. "Hampir batas 40 jam"), "Lolos Lead, GM" untuk ke pusat. Hapus baris "Pemutus: …".
3. Kanan, lokal: kepala (avatar, judul, pengaju · jabatan · dept · diajukan …, pill "Menunggu Anda") → 6 sel info (cuti: Tanggal, Durasi, Saldo cuti tahunan, Rekan tidak masuk di tanggal sama, Izin & sakit tahun ini, Lampiran; lembur/reimburse: padanan dari data yang ada) → Alasan → Alur persetujuan (timeline: Diajukan → Pemutus sekarang "· Anda · satu langkah, langsung final") → kaki: petunjuk keyboard "Tekan A setujui · R tolak · J/K pindah" + "Tolak…" + **"Setujui" merah (utama)**.
4. Kanan, ke pusat: pill "Menunggu Anda · langkah n dari 4"; sel Total (Rp + NT$ · kurs), Kategori, Dibutuhkan; Tujuan; timeline 4 langkah (selesai: nama + catatan + waktu; sekarang: "Anda"; berikut: nama); lampiran; kaki "Setelah Anda setujui, diteruskan ke <langkah>" / "Langkah terakhir…" + Tolak… + "Setujui & teruskan"/"Setujui".
5. Setujui: toast "<judul> disetujui" dengan **Batalkan 5 detik** (keputusan baru dikirim setelah 5 detik atau saat pindah item) bila mekanisme undo sudah ada di JS layar ini; bila belum ada, tambahkan di sisi klien saja (tunda submit), jangan menambah endpoint batal. Tolak: alasan wajib (modal sama untuk lokal dan ke pusat).
6. Riwayat: tabel Pengajuan, Pengaju, Nilai/durasi, Keputusan Anda (pill), Waktu dari `approvals.history`.
7. "Kalender tim" hanya tampil bila ada rekan yang tidak masuk di tanggal yang sama (jadikan sel "Rekan tidak masuk").

**Reimburse & ke pusat** (GM) / **Pengajuan ke pusat** (Lead, CEO, Taiwan):
1. Kepala: nama baku + sub "Ke pusat: n berjalan · Rp total · alur R&D Leader → GM → CEO → Taiwan"; aksi: Ekspor (sekunder) saja. "Pratinjau Form Pusat A4" pindah ke detail pengajuan; "Inbox Persetujuan" dihapus (sudah di menu).
2. Kartu "Posisi pengajuan ke pusat": `x-ui.steps` 4 tahap (jumlah + total per tahap, tahap peran sendiri disorot).
3. GM: seg Reimburse (n) / Ke pusat (n) + cari. Lead/CEO/Taiwan: hanya ke pusat.
4. Tabel reimburse: Reimburse (judul + tanggal), Karyawan, Nominal, Bukti (nama berkas pertama, atau "—"), Status (pill "Menunggu · GM"/"Disetujui"/…), aksi "Putuskan" (bila `can_decide`) atau "Lihat".
5. Tabel ke pusat: Pengajuan (judul + nomor · kategori), Pengaju, Total (Rp + NT$), Langkah (4 strip: hijau selesai, merah sekarang, abu berikut), Status ("Menunggu · Lead/GM/CEO/Anda"), aksi "Putuskan"/"Lihat".
6. Hapus kolom Posisi (jabatan) dan Prioritas (selalu sama); chip status 0 tidak tampil (VIS-2); dropdown Departemen/Kategori/SLA digabung ke satu baris filter dengan cari.

## Tugas
1. Susun ulang `approvals/index.blade.php` sesuai target; data tambahan (6 sel info, timeline ke pusat, peringatan) disiapkan di `ApprovalInboxQuery::findDetail()` / pemetaan baris. Jangan hitung di Blade/JS.
2. Susun ulang `reimbursements/index.blade.php`; status/langkah dari data yang sudah ada (`status`, `current_tier`, keputusan per langkah).
3. 375 px: Persetujuan daftar → detail layar penuh dengan tombol kembali (sudah ada `#mobileBackBtn`), kaki tombol menempel bawah.

## Test
- Perbarui test layar Persetujuan dan Reimburse yang memeriksa teks lama ("Inbox persetujuan", "Pemutus", "Pratinjau Form Pusat").
- Test baru: Taiwan melihat kolom Langkah dan tombol "Putuskan" hanya pada `pending_taiwan`; GM melihat "Setujui semua lembur" hanya pada filter Lembur.

## Cek lulus
- [x] Pasangan inbox & rb untuk GM, Lead, CEO, Taiwan (terang/gelap, 1280 + 375) di `bukti-vis5/` (skrip terarah setara `pair.cjs`; kanan 375 px). Semua 40 layar `overflow375=0`, tanpa error JS. Detail 375 px: `bukti-vis5/*-inbox-detail-375-*.png`.
- [x] Alur ke pusat ujung ke ujung (runtime, `bukti-vis5/flow.json`): "Oscilloscope 2 kanal" Lead → GM → CEO → Taiwan; pill detail "Menunggu Anda · langkah n dari 4", tag "Lolos Lead / Lead, GM / Lead, GM, CEO", strip langkah `n,-,-,-` → `d,n` → `d,d,n` → `d,d,d,n` → `d,d,d,d` (Disetujui). Batalkan 5 detik: toast tampil, tidak terkirim, item tetap ada setelah reload.
- [x] Tolak (lokal) via tombol R: modal sama, kategori tersembunyi untuk lokal, alasan wajib; tercatat di Riwayat "Ditolak" + alasan.
- [x] Gate hijau: 1606 test (1605 lulus, 1 skip lama), pint ok, phpstan 1 error lama (`ApprovalApiController.php:177`), terjemahan 0 hilang, build ok.

Selisih yang sengaja dibiarkan:
- "Jenis hari · tarif 2×" (lembur) dan "Dibayar bersama" (reimburse): DATA BELUM ADA → sel tidak ditampilkan.
- "Dibutuhkan" (ke pusat): kolom tidak ada → diganti sel "Nomor".
- Nama pemutus langkah berikutnya di timeline ke pusat: tidak ada sumber tunggal per langkah → hanya label langkah.
- NT$ di tabel Taiwan: kurs belum ada di data demo → tampil hanya bila `amount_twd`/kurs tersedia.
- Lead: tombol "Ajukan ke pusat" tidak ada route (lihat VIS-4a) → hanya Ekspor.
- Reimburse lokal GM kosong: seed tidak punya reimburse lokal menunggu.
