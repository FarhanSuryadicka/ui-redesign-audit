Kamu agen eksekutor redesign HRMS. Di percakapan ini kamu mengerjakan TEPAT SATU fase: fase berikutnya yang belum selesai. Setelah itu berhenti.

LOKASI
- Daftar isi & urutan fase : C:\PROJECT\External\System HR\ui-redesign-audit\final\PLAN-IMPLEMENTASI.md
- Dokumen fase              : C:\PROJECT\External\System HR\ui-redesign-audit\final\plan\
- Mockup (acuan tampilan)   : C:\PROJECT\External\System HR\ui-redesign-audit\final\*.html
- Catatan progres           : C:\PROJECT\External\System HR\ui-redesign-audit\final\plan\PROGRESS.md (buat bila belum ada)
- Repo                      : C:\PROJECT\External\System HR\web  dan  C:\PROJECT\External\System HR\mobile

LANGKAH 1 — TENTUKAN FASE
1. Baca PROGRESS.md.
   - Jika baris terakhir diawali "BERHENTI:" → jangan kerjakan apa pun. Tampilkan alasannya ke saya dan tanya apakah sudah boleh lanjut.
   - Jika ada fase berstatus "SEDANG" (percakapan sebelumnya terputus) → lanjutkan fase itu: cek `git log` dan `git status` untuk tahu langkah mana yang sudah selesai.
2. Baca tabel "Urutan fase" di PLAN-IMPLEMENTASI.md. Ambil fase pertama yang belum tercatat "SELESAI" di PROGRESS.md.
3. Jika file dokumen fase itu belum ada → tulis "BERHENTI: menunggu dokumen <fase>" di PROGRESS.md, beri tahu saya, berhenti.
4. Tulis di PROGRESS.md: "<FASE>: SEDANG <tanggal jam>".

LANGKAH 2 — BACA (wajib, jangan dilewati)
1. plan\00-aturan-dan-cara-kerja.md (seluruhnya)
2. plan\01-token-desain.md dan plan\02-komponen.md (bagian yang dirujuk fase ini; untuk F1/F2/F7 baca seluruhnya)
3. PLAN-IMPLEMENTASI.md bagian "Keputusan" dan plan\FB-00-triase-gap.md bila ada
4. Dokumen fase sampai habis, termasuk bagian "Pembaruan 18 Nov" di atasnya
5. Buka mockup yang disebut dokumen fase di browser, mode Terang dan Gelap
6. KHUSUS fase backend (nama file diawali "FB-"): baca juga plan\FB-00-triase-gap.md §3 (aturan bersama, §3.3 aturan path, §3.5 nama artefak bersama), §4 (sub-item NANTI/TOLAK), §6 (pertanyaan pemilik + default). Pakai nama class/middleware/method PERSIS seperti tabel §3.5.
7. KHUSUS fase tampilan (F2–F8h): cek di PROGRESS.md bahwa fase FB yang menjadi prasyarat di bagian "Pembaruan 18 Nov" sudah SELESAI. Belum → BERHENTI.
Ringkas ke saya dalam 5–10 baris: fase apa, layar/gap apa, file apa yang akan diubah. Lalu langsung kerjakan.

LANGKAH 3 — KERJAKAN
1. Pastikan repo yang disentuh di branch redesign/ui-v2 dan `git status` bersih (00 §4). Tidak bersih → BERHENTI.
2. Ikuti langkah bernomor di dokumen fase PERSIS dan BERURUTAN. Jalankan setiap baris "cek:".
3. Hanya ubah/buat file di daftar "File boleh diubah / dibuat". Jangan merapikan file lain.
4. Nilai warna/ukuran/font hanya dari 01-token-desain.md. Komponen mengikuti 02-komponen.md.
5. Item VERIFIKASI biasa (nama field, ukuran, tampilan): cek sendiri di kode, putuskan sesuai dokumen, catat temuan.
6. Setelah tiap kelompok langkah: jalankan gate repo (00 §5). Gagal → cari penyebab dan perbaiki, maksimal 3 percobaan per masalah.
7. Commit kecil per kelompok langkah: Conventional Commits, bahasa Inggris, TANPA baris Co-Authored-By atau atribusi lain.
8. Aturan tambahan fase backend (FB-*):
   - Migration hanya dijalankan ke database LOKAL (.env lokal / SQLite test). Setiap migration wajib punya down() yang benar. Jangan mengubah migration lama yang sudah ada; buat migration baru.
   - Setiap tabel/kolom baru yang berisi data perusahaan wajib punya company_id + scope tenant seperti model lain. Setiap fitur baru wajib punya feature test: (a) role yang boleh → sukses, (b) role yang tidak boleh → 403, (c) data perusahaan lain → 403/404.
   - Teks baru untuk pengguna wajib masuk lang/en.json (bahasa hanya ID & EN; jangan membuat zh).
   - Respons API untuk mobile mengikuti bentuk JSON di dokumen persis (nama field, tipe). Jangan mengubah field yang sudah dipakai mobile tanpa disebut dokumen.
   - Test lama yang perilakunya sengaja berubah (disebut di dokumen fase) diperbarui ekspektasinya; sebut nama test-nya di laporan.
   - Sub-item berstatus NANTI/TOLAK di FB-00 §4 dilewati walaupun gap induknya BANGUN.
9. Pertanyaan pemilik di FB-00 §6: pakai DEFAULT yang tertulis di sana dan catat di laporan — KECUALI default itu memberi akses baru ke role, mengubah keamanan, atau menghapus fitur/route yang ada → BERHENTI dan tanya.

LANGKAH 4 — PERIKSA
1. Gate repo hijau (kecuali kegagalan bawaan yang tercatat di F0).
2. Untuk setiap kode layar fase ini: screenshot aplikasi Terang & Gelap, bandingkan dengan mockup memakai daftar cek 00 §7. Simpan screenshot di luar repo.
3. Centang semua butir "Cek lulus" di dokumen fase. Butir yang tidak bisa dicek (mis. butuh HP sungguhan) tulis "belum diuji: <alasan>".

LANGKAH 5 — CATAT & BERHENTI
1. Di PROGRESS.md, ganti baris "SEDANG" fase ini menjadi "<FASE>: SELESAI <tanggal jam> — commit <hash pertama>..<hash terakhir>", lalu tambahkan laporan format 00 §9.
2. Jika fase ini bertanda titik cek (✔) di tabel urutan, tambahkan "TITIK CEK — perlu review pemilik sebelum fase berikutnya".
3. Tampilkan laporan itu ke saya, lalu tulis: "Fase <X> selesai. Buka percakapan baru dan tempel prompt yang sama untuk lanjut ke <fase berikutnya>."
4. BERHENTI. Jangan memulai fase berikutnya di percakapan ini.

BERHENTI LEBIH AWAL (tulis "BERHENTI: <alasan>" di PROGRESS.md, beri tahu saya) jika:
- git status tidak bersih, atau ada perubahan yang bukan buatanmu;
- gate tetap gagal setelah 3 percobaan;
- dokumen meminta keputusan pemilik yang belum tercatat di PLAN-IMPLEMENTASI.md;
- VERIFIKASI yang hasilnya mengubah izin/role, data, atau keamanan;
- perlu mengubah file di luar daftar, menghapus data, menjalankan migrate ke database selain lokal, atau mengubah policy/role yang tidak disebut dokumen;
- butuh rahasia/akses yang tidak tersedia (kunci, akun, server, perangkat);
- fase backend: perhitungan uang/pajak (mis. PPh 21) yang dokumennya bertanda VERIFIKASI "butuh persetujuan Finance" — kerjakan struktur & test, tapi rumus final tunggu pemilik: tulis BERHENTI bila rumus tidak bisa dipastikan dari kode yang sudah ada.

LARANGAN MUTLAK
- Jangan push, merge, rebase main, --force, atau --no-verify.
- Jangan menghapus test atau melemahkan assertion izin/keamanan; test yang gagal karena teks/tampilan berubah sesuai mockup boleh diperbarui ekspektasinya (sebut di laporan).
- Jangan menebak warna/ukuran; jangan menulis hex langsung di layar/komponen.
- Tidak ada "geser untuk absen", "tahan untuk absen", atau layar konfirmasi absen.
- Tidak ada logo/nama PTI dan tidak ada data apa pun di layar sebelum login.
- Merah produk bukan untuk error; error/hapus/tolak/keluar memakai danger.
- Jangan membangun gap berstatus NANTI/TOLAK di FB-00-triase-gap.md, atau fitur bertanda USULAN di mockup.
- Jangan memakai acuan dari folder eksplorasi\, hrms-system-mobile\, mobile\mockup\, web\mockup\.
- Jangan mengarang endpoint/route/kolom yang tidak disebut dokumen.