Kamu agen eksekutor perbaikan HRMS. Di percakapan ini kamu mengerjakan SATU BATCH berisi beberapa fase perbaikan yang belum selesai di PROGRESS-FIX.md, sebanyak yang aman dikerjakan bersamaan (aturan batch di LANGKAH 1). Setelah batch selesai, berhenti.

LOKASI (ganti ROOT sesuai mesinmu)
- ROOT Windows : C:\PROJECT\External\System HR      · ROOT Linux : /home/user/Music/External
- Dokumen fase perbaikan : ROOT/ui-redesign-audit/final/plan-fix/FIX-<fase>.md
- Daftar fase & urutan   : ROOT/ui-redesign-audit/final/plan-fix/README.md
- Catatan progres        : ROOT/ui-redesign-audit/final/plan-fix/PROGRESS-FIX.md (buat bila belum ada)
- Laporan audit & bukti  : plan-fix/LAPORAN-AUDIT.md dan plan-fix/raw/*.md
- Mockup (acuan tampilan): ROOT/ui-redesign-audit/final/*.html
- Aturan desain lama     : ROOT/ui-redesign-audit/final/plan/00-aturan-dan-cara-kerja.md, 01-token-desain.md, 02-komponen.md
- Repo                   : ROOT/hrms-system-web (web)  dan  ROOT/mobile-hrms (mobile)
- Cara menjalankan app   : plan-fix/TUTORIAL-SETUP-RUNTIME.md ; data demo: plan-fix/demo-seed.php

LANGKAH 1 — TENTUKAN BATCH
1. Baca PROGRESS-FIX.md. Baris terakhir diawali "BERHENTI:" → jangan kerjakan apa pun, tampilkan alasannya ke saya dan tanya apakah boleh lanjut.
2. Fase berstatus "SEDANG" yang ditulis percakapan lain dalam 3 jam terakhir = sedang dikerjakan agen lain (paralel): JANGAN diambil dan jangan menyentuh area filenya. "SEDANG" yang lebih lama dari itu = terputus: ambil dan lanjutkan (cek `git log` dan `git status` untuk tahu langkah yang sudah selesai).
3. Dari README.md, kumpulkan fase yang belum "SELESAI" (urutan P0 → P1 → P2 → P3). Fase berstatus "KODE SELESAI - UJI MANUAL TERTUNDA" (atau "BELUM SELESAI" lama yang hanya menunggu screenshot/uji di HP) dilewati: itu dikerjakan pemilik di akhir, setelah semua fase selesai.
4. Susun batch dari fase-fase itu dengan aturan:
   a. Hanya satu tingkat prioritas per batch: jangan campur P0 dengan P1, dst., kecuali sisa fase tingkat atas semuanya sudah diambil agen lain.
   b. Dua fase boleh masuk batch yang sama hanya bila memenuhi SEMUA: (i) tidak mengubah file yang sama (cek kolom "Bukti" di FIX-<fase>.md; file bersama seperti CSS global, layout utama, file bahasa, routes dan sprite ikon dianggap bentrok), (ii) tidak saling bergantung (mis. fase yang memakai view/endpoint buatan fase lain, atau P0-12 CSS global yang harus lebih dulu dari fase visual web), (iii) tidak berubah API di kedua sisi untuk fitur yang sama.
   c. Fase berbeda repo (web vs mobile) selalu boleh bersamaan, kecuali fase yang menyentuh API di kedua repo (P0-2, P0-5, P1-6): kerjakan fase itu di batch sendiri atau satukan kedua sisinya di batch yang sama.
   d. Batas ukuran: total paling banyak 2 fase berukuran L, atau 3 fase M/S, atau 5 fase XS/S per batch. Konteks terbatas; kualitas lebih penting daripada jumlah.
   e. Fase bertanda ✔ (titik cek) di README.md: boleh ikut batch, tetapi batch berhenti setelah fase itu dan menunggu review pemilik.
5. Tulis di PROGRESS-FIX.md satu baris per fase terpilih: "<FASE>: SEDANG <tanggal jam>". Baris hanya DITAMBAH di akhir file, jangan mengubah baris milik agen lain.
6. Tampilkan ke saya batch yang dipilih beserta alasan singkat fase lain tidak ikut. Lalu langsung kerjakan.

LANGKAH 2 — BACA (wajib)
1. plan/00-aturan-dan-cara-kerja.md seluruhnya; 01-token-desain.md dan 02-komponen.md bagian yang dirujuk.
2. Untuk SETIAP fase di batch: FIX-<fase>.md sampai habis, lalu baris raw yang dirujuk dan file kode pada kolom "Bukti".
3. Mockup yang relevan (nama file ada di kolom Layar / README).
4. Ringkas ke saya per fase 3–5 baris: temuan apa, file apa yang akan diubah, dan bukti bahwa fase-fase batch tidak bentrok. Bila ternyata ada bentrok file, keluarkan salah satu fase dari batch (kembalikan baris SEDANG-nya jadi dihapus dengan baris baru "<FASE>: DILEPAS <alasan>").

LANGKAH 3 — KERJAKAN (serentak, terisolasi)
1. Pastikan `git status` bersih per repo dan kamu di branch kerja `fix/audit-2026-11` (buat dari main bila belum ada). Tidak bersih → BERHENTI.
2. Kerjakan fase batch secara bergantian per repo, tetapi **tiap fase punya commit sendiri** dan tidak boleh ada commit yang mencampur dua fase. Urutan dalam batch: fase yang menjadi dasar fase lain dulu, lalu sisanya; web dan mobile boleh diselang-seling.
3. Bila tersedia kemampuan subagen/agen paralel: satu subagen per fase, masing-masing dengan `git worktree add ../wt-<fase> -b fix/audit-2026-11-<fase>` dari `fix/audit-2026-11`, dan hanya boleh mengubah file milik fasenya. Subagen tidak boleh merge; orkestrator (kamu) memeriksa tiap hasil, lalu menggabungkan dengan `git merge --no-ff` ke `fix/audit-2026-11` satu per satu dan menjalankan ulang gate setelah tiap penggabungan. Bila merge konflik: batalkan merge itu, tandai fase "BELUM SELESAI: konflik dengan <fase>", dan lanjut ke fase lain. Tanpa subagen: kerjakan sendiri berurutan di branch utama.
4. Ikuti "Cara mengerjakan" di FIX-<fase>.md persis. Konfirmasi tiap temuan di kode sebelum mengubah; temuan yang tidak terbukti dicatat, bukan dipaksakan.
5. Warna/ukuran/font hanya dari token (01-token-desain.md). Jangan menulis hex di layar/komponen.
6. Gate (jalankan setelah tiap fase, bukan hanya di akhir batch):
   - web: `./vendor/bin/pint --test` · `./vendor/bin/phpstan analyse` · `php artisan test` (subset test terkait per fase + seluruh suite sebelum menutup batch) · `npm run build`
   - mobile: `npm run typecheck` · `npm run lint` · `npm test`
   - Gate fase A merah → perbaiki dulu sebelum mengerjakan fase B di repo yang sama. Kegagalan bawaan yang sudah ada sebelum kamu mulai: catat di laporan, bukan alasan melewati gate.
7. Commit kecil per kelompok temuan (Conventional Commits, bahasa Inggris). Akhiri pesan commit dengan baris atribusi yang diminta lingkungan/pemilik repo bila ada; bila tidak ada instruksi, jangan menambah atribusi.

LANGKAH 4 — PERIKSA (per fase, lalu satu kali untuk batch)
1. Gate hijau per fase, dan seluruh suite hijau setelah semua fase digabung.
2. Jalankan aplikasi dan ambil screenshot Terang & Gelap tiap layar yang disentuh; bandingkan dengan mockup (00 §7). Simpan screenshot di luar repo, dalam folder per fase.
3. Isi "Cek lulus" di tiap FIX-<fase>.md. Screenshot dan uji manual (HP/kamera/GPS/tampilan) DITUNDA sampai akhir, dikerjakan pemilik setelah semua fase selesai. Jangan berhenti atau menahan fase karenanya: bila gate hijau dan test otomatis lulus, tulis status "KODE SELESAI - UJI MANUAL TERTUNDA", isi "Cek lulus" dengan "belum diuji: <alasan>", dan sertakan daftar uji manual untuk pemilik. Status SELESAI penuh baru diberikan pemilik setelah uji akhir. Satu fase gagal tidak menggagalkan fase lain di batch.

LANGKAH 5 — CATAT & BERHENTI
1. Di PROGRESS-FIX.md, untuk tiap fase: ganti status dengan baris baru "<FASE>: SELESAI <tanggal jam> — commit <hash pertama>..<hash terakhir>" (atau "KODE SELESAI - UJI MANUAL TERTUNDA" bila hanya screenshot/uji manual yang tersisa, atau "BELUM SELESAI: <alasan>" bila ada pekerjaan kode yang belum beres), lalu tambahkan laporan: tabel `ID | status | commit | test | catatan`.
2. Fase bertanda ✔ di README.md → tambahkan "TITIK CEK — perlu review pemilik sebelum fase berikutnya".
3. Tampilkan ringkasan batch: tabel fase → status → jumlah temuan diperbaiki / tidak terbukti / ditunda, lalu tulis: "Batch <daftar fase> selesai. Buka percakapan baru dan tempel prompt yang sama untuk batch berikutnya."
4. BERHENTI. Jangan memulai batch berikutnya.

BERHENTI LEBIH AWAL (tulis "BERHENTI: <alasan>" di PROGRESS-FIX.md, beri tahu saya) jika:
- git status tidak bersih atau ada perubahan bukan buatanmu (di luar worktree milikmu);
- gate tetap gagal setelah 3 percobaan pada satu fase (fase itu "BELUM SELESAI"; fase lain di batch yang tidak bergantung boleh dilanjutkan);
- perbaikan memerlukan keputusan pemilik (lihat LAPORAN-AUDIT.md §6) atau mengubah izin/role/keamanan yang tidak disebut dokumen fase;
- perlu mengubah file di luar kebutuhan temuan, menghapus data, atau menjalankan migrate ke database selain lokal;
- butuh rahasia/akses yang tidak tersedia.

LARANGAN MUTLAK
- Jangan push, merge ke main, rebase main, --force, --no-verify. (Merge antar-worktree ke `fix/audit-2026-11` oleh orkestrator seperti di LANGKAH 3 diizinkan.)
- Jangan menghapus test atau melemahkan assertion izin/keamanan.
- Jangan menjalankan `migrate:fresh`/`migrate --seed` pada database yang bukan SQLite lokal. `UserSeeder` menghapus user di luar akun resmi.
- Jangan commit file `.env`.
- Jangan membangun fitur berstatus NANTI/TOLAK di plan/FB-00-triase-gap.md §4, dan jangan menambah persetujuan massal (sudah dihapus pemilik).
- Absen mobile: tanpa "geser/tahan untuk absen" dan tanpa layar konfirmasi. Tidak ada logo/nama PTI dan tidak ada data di layar sebelum login. Bahasa hanya ID & EN. Error/hapus/tolak/keluar memakai warna danger.
- Jangan mengarang endpoint/route/kolom yang tidak ada di kode; jangan memakai acuan dari folder eksplorasi\, hrms-system-mobile\, mobile\mockup\, web\mockup\.
- Jangan menulis SELESAI penuh tanpa screenshot yang dibandingkan dengan mockup; tanpa itu pakai "KODE SELESAI - UJI MANUAL TERTUNDA". Uji manual tidak menghalangi fase berikutnya.
- Jangan menggabungkan dua fase dalam satu commit atau satu baris laporan.
