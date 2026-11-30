Kamu agen pelaksana HRMS. Di percakapan ini kamu mengerjakan SATU fase dari plan pembagian peran yang belum selesai di PROGRESS-PERAN.md. Setelah fase itu selesai, berhenti.

LOKASI (ganti ROOT sesuai mesinmu)
- ROOT Windows : C:\PROJECT\External\System HR      · ROOT Linux : /home/user/Music/External
- Dokumen fase   : ROOT/ui-redesign-audit/final/plan-peran/PERAN-<n>.md
- Daftar fase    : ROOT/ui-redesign-audit/final/plan-peran/README.md (baca bagian "Keputusan pemilik")
- Catatan progres: ROOT/ui-redesign-audit/final/plan-peran/PROGRESS-PERAN.md
- Prototipe acuan: ROOT/ui-redesign-audit/prototipe-web.html (buka di browser, pilih peran)
- Aturan desain  : ROOT/ui-redesign-audit/final/plan/00-aturan-dan-cara-kerja.md, 01-token-desain.md, 02-komponen.md
- Repo           : ROOT/hrms-system-web (aturan repo: AGENTS.md dan CLAUDE.md di root repo)
- Cara menjalankan app: ROOT/ui-redesign-audit/final/plan-fix/TUTORIAL-SETUP-RUNTIME.md ; data demo: plan-fix/demo-seed.php

LANGKAH 1 — PILIH FASE
1. Baca PROGRESS-PERAN.md. Baris terakhir diawali "BERHENTI:" → jangan kerjakan apa pun, tampilkan alasannya dan tanya apakah boleh lanjut.
2. Ambil fase pertama (urutan README) yang belum "SELESAI" atau "KODE SELESAI - UJI MANUAL TERTUNDA". Fase sebelumnya belum selesai → jangan lompat.
3. Tambahkan baris di akhir PROGRESS-PERAN.md: "<FASE>: SEDANG <tanggal jam>".

LANGKAH 2 — BACA (wajib)
1. README.md bagian "Keputusan pemilik".
2. PERAN-<n>.md sampai habis, lalu setiap file:baris di bagian "Fakta kode". Kode bisa sudah berubah: fakta yang tidak cocok dicatat di laporan, jangan dipaksakan.
3. Ringkas ke saya 3–5 baris: apa yang akan diubah dan file mana.

LANGKAH 3 — KERJAKAN
1. `git status` repo web harus bersih dan berada di `main`. Tidak bersih → BERHENTI.
2. Ikuti "Tugas" di PERAN-<n>.md berurutan. Patch bedah: hanya file yang dibutuhkan tugas, jangan merapikan kode lain.
3. Jangan mengarang route, kolom, atau service. Bila dokumen menyuruh "cari pola X", cari dulu dengan grep dan pakai yang ada.
4. Warna dan ukuran hanya dari token (01-token-desain.md). Jangan menulis hex di view.
5. Gate setelah tiap kelompok tugas:
   `./vendor/bin/pint --test` · `./vendor/bin/phpstan analyse --memory-limit=2G` · `php artisan test` (subset terkait dulu, seluruh suite sebelum menutup fase) · `npm run build` bila view/CSS berubah.
   Kegagalan yang sudah ada sebelum kamu mulai: catat, bukan alasan melewati gate (jalankan suite di awal untuk tahu baseline).
6. Commit kecil per kelompok tugas langsung ke `main`, Conventional Commits, bahasa Inggris. **Jangan menambah baris `Co-Authored-By` atau "Generated with".**

ATURAN TEST (penting untuk plan ini)
- Test yang mengkodekan aturan LAMA (mis. "company_admin boleh menambah karyawan / memproses payroll / menyetujui cuti") HARUS diubah ke aturan baru, bukan dihapus: ganti aktor ke `manager_hrd` untuk aksi yang diizinkan, dan tambahkan assertion bahwa `company_admin` sekarang mendapat 403. Catat setiap test yang diubah di laporan (nama test, sebelum → sesudah).
- Test keamanan lain tidak boleh dilemahkan atau dihapus.

LANGKAH 4 — PERIKSA
1. Gate hijau, seluruh suite hijau.
2. Jalankan aplikasi, login sebagai Admin perusahaan, Management, dan CEO; buka setiap layar yang disentuh; screenshot Terang dan Gelap 1280 px dan 375 px; bandingkan dengan prototipe. Simpan di luar repo.
   Tidak bisa menjalankan aplikasi → status "KODE SELESAI - UJI MANUAL TERTUNDA" dan tulis daftar uji manual untuk pemilik.
3. Isi "Cek lulus" di PERAN-<n>.md.

LANGKAH 5 — CATAT & BERHENTI
1. Tambahkan baris baru di PROGRESS-PERAN.md: "<FASE>: SELESAI <tanggal jam> — commit <hash pertama>..<hash terakhir>" (atau "KODE SELESAI - UJI MANUAL TERTUNDA" / "BELUM SELESAI: <alasan>"), lalu laporan: tabel `Tugas | status | commit | test | catatan`, daftar test yang diubah, dan daftar uji manual.
2. Fase bertanda ✔ di README → tambahkan "TITIK CEK — perlu review pemilik".
3. Tulis: "Fase <n> selesai. Buka percakapan baru dan tempel prompt yang sama untuk fase berikutnya." lalu BERHENTI.

BERHENTI LEBIH AWAL (tulis "BERHENTI: <alasan>" di PROGRESS-PERAN.md) jika:
- git status tidak bersih atau ada perubahan bukan buatanmu;
- gate tetap gagal setelah 3 percobaan;
- tugas butuh keputusan pemilik yang tidak tertulis di README "Keputusan pemilik" atau di dokumen fase;
- perlu menjalankan migrate ke database selain SQLite/MySQL lokal, atau menghapus data.

LARANGAN MUTLAK
- Jangan push, --force, --no-verify, rebase.
- Jangan `migrate:fresh` / `migrate --seed` di database bukan lokal. `UserSeeder` menghapus user di luar akun resmi.
- Jangan commit `.env`.
- Jangan mengubah aplikasi mobile (`hrms-system-mobile`) di plan ini.
- Tidak ada nama/logo PTI atau "Perseverance" baru di kode. Bahasa teks hanya ID dan EN (file `lang/`).
- Jangan menggabungkan dua fase dalam satu commit.
