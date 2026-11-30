Kamu agen pelaksana HRMS. Di percakapan ini kamu mengerjakan SATU SESI dari tabel "Sesi" di README plan visual web: sesi berisi 1 atau 2 fase. Kerjakan fase pertama sampai LANGKAH 5 selesai; bila sesi punya fase kedua, kerjakan fase itu dengan LANGKAH 1–5 yang sama. Setelah sesi selesai, berhenti.

LOKASI (ganti ROOT sesuai mesinmu)
- ROOT Windows : C:\PROJECT\External\System HR      · ROOT Linux : /home/user/Music/External
- Dokumen fase   : ROOT/ui-redesign-audit/final/plan-visual/VIS-<n>.md (mis. VIS-1a.md, VIS-4b.md)
- Daftar fase    : ROOT/ui-redesign-audit/final/plan-visual/README.md (baca "Keputusan pemilik", "Keputusan pemilik atas selisih prototipe", tabel "Sesi", "Nama halaman baku")
- Catatan progres: ROOT/ui-redesign-audit/final/plan-visual/PROGRESS-VISUAL.md
- Prototipe acuan: ROOT/ui-redesign-audit/prototipe-web.html (buka di browser, pilih peran, klik menu)
- Bukti audit    : ROOT/ui-redesign-audit/final/plan-visual/bukti/<peran>-<menu>-light.png (kiri prototipe, kanan web 30 Nov)
- Alat screenshot: ROOT/ui-redesign-audit/final/plan-visual/alat/README.md
- Aturan desain  : ROOT/ui-redesign-audit/final/plan/00-aturan-dan-cara-kerja.md, 01-token-desain.md, 02-komponen.md
- Repo           : ROOT/hrms-system-web (aturan repo: AGENTS.md dan CLAUDE.md di root repo)

LANGKAH 1 — PILIH FASE
1. Baca PROGRESS-VISUAL.md. Baris terakhir diawali "BERHENTI:" → jangan kerjakan apa pun, tampilkan alasannya dan tanya apakah boleh lanjut.
2. Ambil fase pertama (urutan README) yang belum "SELESAI" atau "KODE SELESAI - UJI MANUAL TERTUNDA". Fase sebelumnya belum selesai → jangan lompat. Cari sesi di tabel "Sesi" README yang memuat fase itu; fase lain di sesi yang sama (bila ada) adalah fase kedua. Fase itu ternyata fase kedua sebuah sesi (fase pertamanya sudah selesai di percakapan lain) → kerjakan fase itu saja.
3. Butir bertanda ⏸ di dokumen fase dikerjakan sesuai jawaban K1–K5 di README "Keputusan pemilik atas selisih prototipe". Jangan menafsirkan lebih luas dari jawaban itu.
4. Tambahkan baris di akhir PROGRESS-VISUAL.md: "<FASE>: SEDANG <tanggal jam>".

ATURAN SESI DUA FASE
- Fase kedua dimulai hanya jika fase pertama berstatus "SELESAI" atau "KODE SELESAI - UJI MANUAL TERTUNDA", gate hijau, dan `git status` bersih.
- Fase pertama berakhir di titik cek ✔ (README) → JANGAN lanjut ke fase kedua; berhenti dan minta review pemilik. (Dengan tabel Sesi, ini hanya terjadi bila urutan bergeser.)
- Percakapan sudah panjang atau fase pertama berstatus "BELUM SELESAI" → berhenti setelah fase pertama dan tulis alasannya. Fase kedua dikerjakan di percakapan baru dengan prompt yang sama. Lebih baik satu fase rapi daripada fase kedua setengah jadi.
- Setiap fase punya commit, baris PROGRESS, dan laporan sendiri. Jangan menggabungkan dua fase dalam satu commit.
- Sebelum fase kedua, baca ulang dokumen fase kedua sampai habis (LANGKAH 2); jangan mengandalkan ingatan dari fase pertama.

CARA KERJA BERTAHAP (wajib, menjaga ketelitian)
- Buat daftar tugas fase (nomor tugas dari dokumen fase) dan centang satu per satu. Jangan mengerjakan dua tugas sekaligus.
- Sebelum mulai setiap tugas, baca ulang bagian tugas itu di dokumen fase. Setelah selesai: jalankan test terkait, commit, baru lanjut.
- Baca file besar per bagian (cari dengan grep/pencarian lalu buka rentang baris), jangan membaca seluruh file 500+ baris sekaligus.
- Jangan pernah menulis ulang satu file view utuh; ubah per bagian.
- Ragu tentang maksud tugas → pilih tafsiran paling sempit yang memenuhi "Cek lulus", catat di laporan. Tafsiran itu mengubah izin, data, atau menghapus fitur → BERHENTI dan tanya.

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
- Setiap bug di VIS-1a dan VIS-1b wajib punya test yang gagal sebelum perbaikan dan lulus sesudahnya.
- Test keamanan/izin tidak boleh dilemahkan atau dihapus.

LANGKAH 4 — PERIKSA (wajib untuk semua fase kecuali VIS-0)
1. Gate hijau, seluruh suite hijau.
2. Jalankan aplikasi dengan alat di `alat/README.md` (tanpa `.env` di repo). Screenshot setiap layar yang disentuh untuk peran terkait, Terang dan Gelap, 1280 px dan 375 px; buat gambar berdampingan dengan prototipe (`pair.cjs`). Simpan di luar repo, lalu **salin gambar berdampingan + `report.json` ke `plan-visual/bukti-<FASE>/`** (mis. `bukti-VIS-6/`) sebelum folder kerja dihapus. Fase tanpa folder bukti dianggap belum diuji visual.
3. Bandingkan dan isi "Cek lulus" di VIS-<n>.md. Selisih yang sengaja dibiarkan (keputusan pemilik / DATA BELUM ADA) ditulis dengan alasannya.
   Tidak bisa menjalankan aplikasi → status "KODE SELESAI - UJI MANUAL TERTUNDA" dan tulis daftar uji manual.

LANGKAH 5 — CATAT & BERHENTI
1. Tambahkan baris di PROGRESS-VISUAL.md: "<FASE>: SELESAI <tanggal jam> — commit <hash pertama>..<hash terakhir>" (atau "KODE SELESAI - UJI MANUAL TERTUNDA" / "BELUM SELESAI: <alasan>"), lalu laporan: tabel `Tugas | status | commit | test | catatan`, daftar test yang diubah, butir ⏸ yang dilewati, DATA BELUM ADA, dan daftar uji manual.
2. Fase bertanda ✔ di README → tambahkan "TITIK CEK — perlu review pemilik".
3. Bersihkan: pastikan `plan-visual/bukti-<FASE>/` sudah berisi gambar, lalu matikan server, hapus folder kerja, `git status` bersih.
4. Sesi punya fase kedua dan syarat ATURAN SESI DUA FASE terpenuhi → lanjut ke fase kedua (mulai LANGKAH 1 butir 4). Sesi selesai (atau berhenti lebih awal) → tulis "Sesi <n> selesai: <fase-fase>. Buka percakapan baru dan tempel prompt yang sama untuk sesi berikutnya." lalu BERHENTI.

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
