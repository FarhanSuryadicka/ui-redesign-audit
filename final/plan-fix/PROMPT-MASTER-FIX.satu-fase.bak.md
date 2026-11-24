Kamu agen eksekutor perbaikan HRMS. Di percakapan ini kamu mengerjakan TEPAT SATU fase perbaikan: fase berikutnya yang belum selesai di PROGRESS-FIX.md. Setelah itu berhenti.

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

LANGKAH 1 — TENTUKAN FASE
1. Baca PROGRESS-FIX.md. Baris terakhir diawali "BERHENTI:" → jangan kerjakan apa pun, tampilkan alasannya ke saya dan tanya apakah boleh lanjut.
2. Ada fase "SEDANG" (percakapan sebelumnya terputus) → lanjutkan fase itu: cek `git log` dan `git status` untuk tahu langkah mana yang sudah selesai.
3. Selain itu ambil fase pertama di README.md (urutan P0 → P1 → P2 → P3) yang belum tercatat "SELESAI".
4. Tulis di PROGRESS-FIX.md: "<FASE>: SEDANG <tanggal jam>".

LANGKAH 2 — BACA (wajib)
1. plan/00-aturan-dan-cara-kerja.md seluruhnya; 01-token-desain.md dan 02-komponen.md bagian yang dirujuk.
2. FIX-<fase>.md sampai habis, lalu baris raw yang dirujuk dan file kode pada kolom "Bukti".
3. Mockup yang relevan (nama file ada di kolom Layar / README).
4. Ringkas ke saya 5–10 baris: fase apa, temuan apa, file apa yang akan diubah. Lalu langsung kerjakan.

LANGKAH 3 — KERJAKAN
1. Pastikan `git status` bersih dan kamu di branch kerja `fix/audit-2026-11` (buat dari main bila belum ada). Tidak bersih → BERHENTI.
2. Ikuti "Cara mengerjakan" di FIX-<fase>.md persis. Konfirmasi tiap temuan di kode sebelum mengubah; temuan yang tidak terbukti dicatat, bukan dipaksakan.
3. Warna/ukuran/font hanya dari token (01-token-desain.md). Jangan menulis hex di layar/komponen.
4. Gate (jalankan setelah tiap kelompok perubahan):
   - web: `./vendor/bin/pint --test` · `./vendor/bin/phpstan analyse` · `php artisan test` (atau subset test terkait + seluruh suite sebelum menutup fase) · `npm run build`
   - mobile: `npm run typecheck` · `npm run lint` · `npm test`
   - Kegagalan bawaan yang sudah ada sebelum kamu mulai: catat di laporan, bukan alasan melewati gate.
5. Commit kecil per kelompok temuan (Conventional Commits, bahasa Inggris). Akhiri pesan commit dengan baris atribusi yang diminta lingkungan/pemilik repo bila ada; bila tidak ada instruksi, jangan menambah atribusi.

LANGKAH 4 — PERIKSA
1. Gate hijau.
2. Jalankan aplikasi dan ambil screenshot Terang & Gelap tiap layar yang disentuh; bandingkan dengan mockup (00 §7). Simpan screenshot di luar repo.
3. Isi "Cek lulus" di FIX-<fase>.md. Yang tidak bisa diuji (butuh HP/kamera/GPS): tulis "belum diuji: <alasan>" dan fase berstatus BELUM SELESAI.

LANGKAH 5 — CATAT & BERHENTI
1. Di PROGRESS-FIX.md ganti "SEDANG" menjadi "<FASE>: SELESAI <tanggal jam> — commit <hash pertama>..<hash terakhir>" (atau "BELUM SELESAI: <alasan>"), lalu tambahkan laporan: tabel `ID | status | commit | test | catatan`.
2. Fase bertanda ✔ di README.md → tambahkan "TITIK CEK — perlu review pemilik sebelum fase berikutnya".
3. Tampilkan laporan, lalu tulis: "Fase <X> selesai. Buka percakapan baru dan tempel prompt yang sama untuk lanjut ke <fase berikutnya>."
4. BERHENTI. Jangan memulai fase berikutnya.

BERHENTI LEBIH AWAL (tulis "BERHENTI: <alasan>" di PROGRESS-FIX.md, beri tahu saya) jika:
- git status tidak bersih atau ada perubahan bukan buatanmu;
- gate tetap gagal setelah 3 percobaan;
- perbaikan memerlukan keputusan pemilik (lihat LAPORAN-AUDIT.md §6) atau mengubah izin/role/keamanan yang tidak disebut dokumen fase;
- perlu mengubah file di luar kebutuhan temuan, menghapus data, atau menjalankan migrate ke database selain lokal;
- butuh rahasia/akses yang tidak tersedia.

LARANGAN MUTLAK
- Jangan push, merge, rebase main, --force, --no-verify.
- Jangan menghapus test atau melemahkan assertion izin/keamanan.
- Jangan menjalankan `migrate:fresh`/`migrate --seed` pada database yang bukan SQLite lokal. `UserSeeder` menghapus user di luar akun resmi.
- Jangan commit file `.env`.
- Jangan membangun fitur berstatus NANTI/TOLAK di plan/FB-00-triase-gap.md §4, dan jangan menambah persetujuan massal (sudah dihapus pemilik).
- Absen mobile: tanpa "geser/tahan untuk absen" dan tanpa layar konfirmasi. Tidak ada logo/nama PTI dan tidak ada data di layar sebelum login. Bahasa hanya ID & EN. Error/hapus/tolak/keluar memakai warna danger.
- Jangan mengarang endpoint/route/kolom yang tidak ada di kode; jangan memakai acuan dari folder eksplorasi\, hrms-system-mobile\, mobile\mockup\, web\mockup\.
- Jangan menandai SELESAI tanpa screenshot yang dibandingkan dengan mockup.
