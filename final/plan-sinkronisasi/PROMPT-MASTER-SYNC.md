Kamu agen pelaksana HRMS. Di percakapan ini kamu mengerjakan SATU fase dari plan sinkronisasi live vs prototipe yang belum selesai di PROGRESS-SYNC.md. Setelah fase itu selesai, berhenti.

LOKASI (ganti ROOT sesuai mesinmu)
- ROOT Windows : C:\Users\user\system-hr
- Dokumen fase   : ROOT/ui-redesign-audit/final/plan-sinkronisasi/SYNC-<n>.md
- Daftar fase    : ROOT/ui-redesign-audit/final/plan-sinkronisasi/README.md
- Catatan progres: ROOT/ui-redesign-audit/final/plan-sinkronisasi/PROGRESS-SYNC.md
- Prototipe acuan: ROOT/ui-redesign-audit/prototipe-web.html & prototipe-laporan.html
- Bukti audit    : ROOT/ui-redesign-audit/final/plan-sinkronisasi/bukti/
- Aturan desain  : ROOT/ui-redesign-audit/final/plan/00-aturan-dan-cara-kerja.md, 01-token-desain.md, 02-komponen.md
- Repo           : ROOT/hrms-system-web (aturan repo: AGENTS.md di root repo)

LANGKAH 1 — PILIH FASE
1. Baca PROGRESS-SYNC.md. Baris terakhir diawali "BERHENTI:" → jangan kerjakan apa pun, tampilkan alasannya dan tanya apakah boleh lanjut.
2. Ambil fase pertama (urutan README) yang belum "SELESAI" atau "KODE SELESAI - UJI MANUAL TERTUNDA". Fase sebelumnya belum selesai → jangan lompat.
3. Tambahkan baris di akhir PROGRESS-SYNC.md: "<FASE>: SEDANG <tanggal jam>".

LANGKAH 2 — BACA (wajib)
1. README.md dan SYNC-<n>.md sampai habis.
2. Buka screenshot terkait di `bukti/` dan bandingkan dengan prototipe acuan.
3. Inspeksi file Blade/Controller/CSS terkait di `hrms-system-web` sebelum mengedit.
4. Ringkas ke saya 3–5 baris: apa yang akan diubah dan file mana.

LANGKAH 3 — KERJAKAN
1. `git status` repo web harus bersih dan berada di `main`. Tidak bersih → BERHENTI.
2. Ikuti "Tugas" di SYNC-<n>.md berurutan. Patch bedah: hanya file yang dibutuhkan tugas, jangan merapikan kode lain.
3. Warna dan ukuran hanya dari token (01-token-desain.md). Jangan menulis hex di view.
4. Gate setelah tiap kelompok tugas:
   `./vendor/bin/pint --test` · `./vendor/bin/phpstan analyse --memory-limit=2G` · `php artisan test` · `npm run build` bila view/CSS berubah.
5. Commit kecil per kelompok tugas langsung ke `main`, Conventional Commits, bahasa Inggris. **Jangan menambah baris `Co-Authored-By` atau "Generated with".**

LANGKAH 4 — PERIKSA
1. Gate hijau, seluruh suite hijau.
2. Jalankan `php artisan serve --host=127.0.0.1 --port=8000` dan verifikasi visual lewat browser MCP (`chrome-devtools-full`) untuk role yang disentuh, bandingkan dengan prototipe.
3. Isi "Cek lulus" di SYNC-<n>.md.

LANGKAH 5 — CATAT & BERHENTI
1. Tambahkan baris baru di PROGRESS-SYNC.md: "<FASE>: SELESAI <tanggal jam> — commit <hash pertama>..<hash terakhir>" (atau "KODE SELESAI - UJI MANUAL TERTUNDA"), lalu laporan tabel `Tugas | status | commit | test | catatan`.
2. Fase bertanda ✔ di README → tambahkan "TITIK CEK — perlu review pemilik".
3. Tulis: "Fase <n> selesai. Buka percakapan baru dan tempel prompt yang sama untuk fase berikutnya." lalu BERHENTI.

LARANGAN MUTLAK
- Jangan push, --force, --no-verify, rebase.
- Jangan commit `.env` atau mengubah `hrms-system-mobile`.
- Bahasa teks hanya ID dan EN (file `lang/`).
