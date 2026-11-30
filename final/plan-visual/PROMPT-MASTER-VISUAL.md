Kamu agen pelaksana HRMS. Di percakapan ini kamu mengerjakan SATU SESI = DUA fase berurutan plan visual web (tabel "Sesi" di README) yang belum selesai di PROGRESS-VISUAL.md. Kerjakan fase pertama sampai LANGKAH 5 selesai, lalu fase kedua dengan LANGKAH 1–5 yang sama. Setelah fase kedua, berhenti.

LOKASI (ganti ROOT sesuai mesinmu)
- ROOT Windows : C:\PROJECT\External\System HR      · ROOT Linux : /home/user/Music/External
- Dokumen fase   : ROOT/ui-redesign-audit/final/plan-visual/VIS-<n>.md
- Daftar fase    : ROOT/ui-redesign-audit/final/plan-visual/README.md (baca "Keputusan pemilik", "Keputusan pemilik atas selisih prototipe", tabel "Sesi", "Nama halaman baku")
- Catatan progres: ROOT/ui-redesign-audit/final/plan-visual/PROGRESS-VISUAL.md
- Prototipe acuan: ROOT/ui-redesign-audit/prototipe-web.html (buka di browser, pilih peran, klik menu)
- Bukti audit    : ROOT/ui-redesign-audit/final/plan-visual/bukti/<peran>-<menu>-light.png (kiri prototipe, kanan web 30 Nov)
- Alat screenshot: ROOT/ui-redesign-audit/final/plan-visual/alat/README.md
- Aturan desain  : ROOT/ui-redesign-audit/final/plan/00-aturan-dan-cara-kerja.md, 01-token-desain.md, 02-komponen.md
- Repo           : ROOT/hrms-system-web (aturan repo: AGENTS.md dan CLAUDE.md di root repo)

LANGKAH 1 — PILIH FASE
1. Baca PROGRESS-VISUAL.md. Baris terakhir diawali "BERHENTI:" → jangan kerjakan apa pun, tampilkan alasannya dan tanya apakah boleh lanjut.
2. Ambil fase pertama (urutan README) yang belum "SELESAI" atau "KODE SELESAI - UJI MANUAL TERTUNDA". Fase sebelumnya belum selesai → jangan lompat. Fase kedua sesi = fase berikutnya di tabel "Sesi" README.
3. Butir bertanda ⏸ di dokumen fase dikerjakan sesuai jawaban K1–K5 di README "Keputusan pemilik atas selisih prototipe". Jangan menafsirkan lebih luas dari jawaban itu.
4. Tambahkan baris di akhir PROGRESS-VISUAL.md: "<FASE>: SEDANG <tanggal jam>".

ATURAN DUA FASE
- Fase kedua dimulai hanya jika fase pertama berstatus "SELESAI" atau "KODE SELESAI - UJI MANUAL TERTUNDA", gate hijau, dan `git status` bersih.
- Fase pertama berakhir di titik cek ✔ (README) → JANGAN lanjut ke fase kedua; berhenti dan minta review pemilik. (Dengan tabel Sesi, ini hanya terjadi bila urutan bergeser.)
- Konteks percakapan sudah panjang (mis. sudah membaca banyak file besar) atau fase pertama berstatus "BELUM SELESAI" → berhenti setelah fase pertama dan tulis alasannya. Lebih baik dua fase rapi daripada fase kedua setengah jadi.
- Setiap fase punya commit, baris PROGRESS, dan laporan sendiri. Jangan menggabungkan dua fase dalam satu commit.
- Sebelum fase kedua, baca ulang dokumen fase kedua sampai habis (LANGKAH 2); jangan mengandalkan ingatan dari fase pertama.

LANGKAH 2 — BACA (wajib)
1. README.md bagian "Keputusan pemilik", "Keputusan pemilik atas selisih prototipe", dan "Nama halaman baku".
2. VIS-<n>.md sampai habis, lalu setiap file:baris di bagian "Fakta kode". Kode bisa sudah berubah: fakta yang tidak cocok dicatat di laporan, jangan dipaksakan.
3. Buka gambar bukti yang disebut di dokumen fase dan layar prototipe yang sama.
4. Ringkas ke saya 3–5 baris: apa yang akan diubah dan file mana.

LANGKAH 3 — KERJAKAN
1. `git status` repo web harus bersih dan berada di `main`. Tidak bersih → BERHENTI.
2. Ikuti "Tugas" berurutan. Patch bedah: hanya file yang dibutuhkan tugas, jangan merapikan kode lain.
3. Jangan mengarang route, kolom, service, atau angka. Bila prototipe menampilkan data yang belum ada sumbernya di server, tulis "DATA BELUM ADA" di laporan dan tampilkan versi tanpa angka itu.
4. Warna dan ukuran hanya dari token (01-token-desain.md, `resources/css/clean-ui.css :root`). Jangan menulis hex atau `style="color:..."` baru di view. Pakai komponen `resources/views/components/ui/*` dan pola dari VIS-2.
5. Hitungan dan agregat disiapkan di controller/service, bukan di view.
6. Gate setelah tiap kelompok tugas:
   `./vendor/bin/pint --test` · `./vendor/bin/phpstan analyse --memory-limit=2G` · `php scripts/check-translations.php lang/en.json app resources/views` · `php artisan test` (subset terkait dulu, seluruh suite sebelum menutup fase) · `npm run build`.
   Kegagalan yang sudah ada sebelum kamu mulai: catat, bukan alasan melewati gate (jalankan suite di awal untuk tahu baseline).
7. Commit kecil per kelompok tugas langsung ke `main`, Conventional Commits, bahasa Inggris. **Jangan menambah baris `Co-Authored-By` atau "Generated with".**

ATURAN TEST
- Test yang memeriksa teks lama (judul, label menu, nama tombol) diubah ke teks baru dari README "Nama halaman baku"; jangan dihapus. Catat setiap test yang diubah (nama test, sebelum → sesudah).
- Setiap bug di VIS-1 wajib punya test yang gagal sebelum perbaikan dan lulus sesudahnya.
- Test keamanan/izin tidak boleh dilemahkan atau dihapus.

LANGKAH 4 — PERIKSA (wajib untuk semua fase kecuali VIS-0)
1. Gate hijau, seluruh suite hijau.
2. Jalankan aplikasi dengan alat di `alat/README.md` (tanpa `.env` di repo). Screenshot setiap layar yang disentuh untuk peran terkait, Terang dan Gelap, 1280 px dan 375 px; buat gambar berdampingan dengan prototipe (`pair.cjs`). Simpan di luar repo.
3. Bandingkan dan isi "Cek lulus" di VIS-<n>.md. Selisih yang sengaja dibiarkan (keputusan pemilik / DATA BELUM ADA) ditulis dengan alasannya.
   Tidak bisa menjalankan aplikasi → status "KODE SELESAI - UJI MANUAL TERTUNDA" dan tulis daftar uji manual.

LANGKAH 5 — CATAT & BERHENTI
1. Tambahkan baris di PROGRESS-VISUAL.md: "<FASE>: SELESAI <tanggal jam> — commit <hash pertama>..<hash terakhir>" (atau "KODE SELESAI - UJI MANUAL TERTUNDA" / "BELUM SELESAI: <alasan>"), lalu laporan: tabel `Tugas | status | commit | test | catatan`, daftar test yang diubah, butir ⏸ yang dilewati, DATA BELUM ADA, dan daftar uji manual.
2. Fase bertanda ✔ di README → tambahkan "TITIK CEK — perlu review pemilik".
3. Bersihkan: matikan server, hapus folder kerja, `git status` bersih.
4. Setelah fase pertama sesi: lanjut ke fase kedua (ATURAN DUA FASE). Setelah fase kedua (atau bila berhenti lebih awal): tulis "Sesi <n> selesai: <fase-fase>. Buka percakapan baru dan tempel prompt yang sama untuk sesi berikutnya." lalu BERHENTI.

BERHENTI LEBIH AWAL (tulis "BERHENTI: <alasan>" di PROGRESS-VISUAL.md) jika:
- git status tidak bersih atau ada perubahan bukan buatanmu;
- gate tetap gagal setelah 3 percobaan;
- tugas butuh keputusan pemilik yang tidak tertulis di README atau dokumen fase;
- perlu migrate ke database selain SQLite lokal, atau menghapus data.

LARANGAN MUTLAK
- Jangan push, --force, --no-verify, rebase.
- Jangan membuat atau commit `.env` di repo; pakai variabel lingkungan (alat/README.md).
- Jangan `migrate:fresh` / `migrate --seed` di database bukan lokal. `UserSeeder` menghapus user di luar akun resmi.
- Jangan mengubah aplikasi mobile (`hrms-system-mobile`).
- Jangan mengubah izin/peran di luar jawaban K1–K5.
- Tidak ada nama/logo PTI atau "Perseverance" baru di kode. Bahasa teks hanya ID dan EN (file `lang/`).
- Jangan menggabungkan dua fase dalam satu commit.
