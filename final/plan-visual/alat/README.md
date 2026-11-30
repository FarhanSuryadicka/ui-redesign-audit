# Alat audit visual (Windows, Git Bash)

Dipakai pada audit 30 Nov 2026 dan oleh fase VIS-10. Semua berjalan di luar repo dan **tanpa file `.env` di repo**: Laravel membaca variabel lingkungan proses bila `.env` tidak ada.

## 1. Siapkan folder kerja di luar repo
```bash
W=<folder kerja di luar repo>      # mis. scratchpad agen
mkdir -p $W && cp alat/* $W/ && cd $W
npm init -y >/dev/null && npm i playwright@1.49.1
date +%s > t0                       # titik nol jam palsu
touch hrms.sqlite
cat > env.sh <<EOF
export APP_NAME="HRMS Audit" APP_ENV=local APP_DEBUG=true APP_URL=http://127.0.0.1:8010 APP_LOCALE=id APP_FALLBACK_LOCALE=id
export APP_KEY="base64:$(php -r 'echo base64_encode(random_bytes(32));')"
export DB_CONNECTION=sqlite DB_DATABASE="$W/hrms.sqlite"
export SESSION_DRIVER=file SESSION_LIFETIME=100000 SESSION_SECURE_COOKIE=false CACHE_STORE=file QUEUE_CONNECTION=sync MAIL_MAILER=log BROADCAST_CONNECTION=log LOG_CHANNEL=single
EOF
```
Ganti path `vendor/autoload.php` di `now.php` bila ROOT berbeda.

## 2. Database + data demo
```bash
. ./env.sh
(cd "$ROOT/hrms-system-web" && php artisan migrate --seed --force)
php seed.php "$ROOT/hrms-system-web"           # 18 karyawan, jam palsu Kamis 26 Nov 2026 08:20
```
Catatan seed (lihat VIS-0): akun Taiwan belum dibuat seed, `admin@aranustech.co.id` ber-`company_id` null, riwayat absen hanya Haryanto, payroll hanya Haryanto tanpa rincian BPJS/PPh21.

## 3. Jalankan
```bash
. ./env.sh
(cd "$ROOT/hrms-system-web/public" && php -d auto_prepend_file="$W/now.php" -S 127.0.0.1:8010 ../vendor/laravel/framework/src/Illuminate/Foundation/resources/server.php) &
(cd "$ROOT/hrms-system-mobile/mockup/assets/photos" && php -S 127.0.0.1:8090) &   # foto avatar demo
export CHROME=$(ls -d ~/AppData/Local/ms-playwright/chromium-*/*/ | head -1)chrome.exe   # Chromium bawaan Playwright
node shot.cjs proto      # shots/proto/<peran>/<menu>-<light|dark>.png
node shot.cjs web        # shots/web/<peran>/<path>-<light|dark>.png + report.json (status, judul, overflow 375 px)
node pair.cjs light      # shots/pair/<peran>-<menu>-light.png  (kiri prototipe, kanan web)
node pair.cjs dark
```
Akun (sandi `password`): super `aranustechnology@gmail.com`, admin `admin@aranustech.co.id`, GM `sari@demo.local`, R&D Leader `farhan@demo.local`, CEO `ahmad@demo.local`, Taiwan `taiwan@demo.local`, karyawan `haryanto@demo.local`.

## 4. Bersihkan
Matikan kedua server, hapus folder kerja. Pastikan `git -C "$ROOT/hrms-system-web" status` bersih (tidak ada `.env`).
