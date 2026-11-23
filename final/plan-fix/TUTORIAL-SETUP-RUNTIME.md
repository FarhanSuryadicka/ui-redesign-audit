# Tutorial: Menyiapkan Mesin untuk Audit Visual HRMS

Mesin: Ubuntu 26.04 LTS (x86_64). Folder kerja: `~/Music/External`.
Kebutuhan repo: PHP `^8.3` (Laravel 13), Node `>=22.13` (Expo 57), database lokal SQLite.
Waktu total sekitar 20–40 menit, sebagian besar menunggu unduhan.

> Semua langkah hanya untuk **database lokal**.
> - `migrate --seed` menjalankan `UserSeeder`, yang **menghapus user lain**. Jangan arahkan `.env` ke database server atau produksi.
> - Jangan commit file `.env`.

---

## 1. PHP 8.3+ dan Composer

```bash
sudo apt update
sudo apt install -y php-cli php-mbstring php-xml php-intl php-gd php-zip \
  php-curl php-bcmath php-gmp php-sqlite3 unzip composer
php -v          # harus 8.3 atau lebih baru
composer -V
```

Kalau `php -v` di bawah 8.3:
```bash
sudo add-apt-repository ppa:ondrej/php && sudo apt update
```
Lalu ulangi perintah `apt install` di atas, dengan `php8.3-*` menggantikan `php-*`.

## 2. Node.js 22 lewat nvm

```bash
curl -o- https://raw.githubusercontent.com/nvm-sh/nvm/v0.40.3/install.sh | bash
source ~/.bashrc
nvm install 22
nvm alias default 22
node -v         # harus v22.13 atau lebih baru
npm -v
```

## 3. Menjalankan web (Laravel)

```bash
cd ~/Music/External/hrms-system-web
cp .env.example .env
composer install
php artisan key:generate
touch database/database.sqlite
php artisan migrate --seed
npm install
npm run build
php artisan serve --host=127.0.0.1 --port=8000
```

Buka http://127.0.0.1:8000. Biarkan terminal ini tetap terbuka.

Seed bawaan repo hanya membuat 2 akun (super_admin dan company_admin) dan 0 karyawan.
Akun `*.aranus.local` hanya dibuat saat `APP_ENV=testing`.

Untuk data demo (25 karyawan, absensi, cuti, lembur, reimburse, payroll, pengumuman), jalankan sekali:
```bash
cd ~/Music/External/hrms-system-web
php artisan tinker --execute="require '/home/user/Music/External/docs/audit-ui-redesign-2026-11-24/demo-seed.php';"
```
Skrip ini hanya menulis ke SQLite lokal dan aman dijalankan ulang (dilewati bila data sudah ada).

Akun (password `password`):

| Peran | Email | Web | API mobile |
|---|---|---|---|
| super_admin | `aranustechnology@gmail.com` | ya | ya |
| company_admin | `admin@aranustech.co.id`, `companyadmin@demo.local` | ya | 403 web_only_role |
| manager_hrd (GM/Management) | `hrd@demo.local` | ya | ya |
| ceo | `ceo@demo.local` | ya | ya |
| rd_leader | `rdleader@demo.local` | ya | ya |
| taiwan_account | `taiwan@demo.local` | ya | 403 web_only_role |
| karyawan | `employee@aranus.co` | ya | ya |

Kalau gagal:
- **`could not find driver`**: paket `php-sqlite3` belum terpasang.
- **`Class "IntlDateFormatter"`**: paket `php-intl` belum terpasang.
- **Halaman tanpa CSS**: `npm run build` belum dijalankan, atau gagal.
- **Error lain**: salin pesan error lengkapnya, lalu kirim ke Claude.

Layanan wajah (`face-service`) **tidak perlu** dijalankan untuk audit visual.

## 4. Menjalankan mobile (Expo web)

Buka terminal baru:

```bash
cd ~/Music/External/mobile-hrms
cp .env.example .env
sed -i 's#^EXPO_PUBLIC_API_BASE_URL_DEV=.*#EXPO_PUBLIC_API_BASE_URL_DEV=http://127.0.0.1:8000#' .env
npm install
npx expo start --web --port 8081
```

Buka http://localhost:8081, lalu masuk dengan `employee@aranus.co` / `password`. Biarkan terminal ini tetap terbuka.

Kamera liveness, GPS, dan biometrik **tidak berfungsi di Expo web**. Layar-layar itu nanti dicek di HP lewat Expo Go atau dev build.

## 5. Playwright (alat screenshot otomatis)

Buka terminal ketiga:

```bash
sudo apt install -y python3-venv
python3 -m venv ~/.venvs/hrms-audit
~/.venvs/hrms-audit/bin/pip install playwright
~/.venvs/hrms-audit/bin/playwright install --with-deps chromium
```

## 6. Cek akhir

Jalankan perintah ini. Keempat baris harus menunjukkan versi atau `200`:

```bash
php -v | head -1
node -v
curl -s -o /dev/null -w "web %{http_code}\n" http://127.0.0.1:8000/login
curl -s -o /dev/null -w "mobile %{http_code}\n" http://localhost:8081
```

Setelah keempatnya lolos, beri tahu Claude dengan pesan seperti:

> "Runtime siap. Web di 127.0.0.1:8000, mobile di localhost:8081. Akun tambahan: …"

Claude lalu mengambil screenshot semua layar dalam mode terang dan gelap, di lebar 1280/375 untuk web dan 390 untuk mobile. Hasilnya dibandingkan berdampingan dengan mockup dan ditambahkan ke laporan audit.

## Mematikan setelah selesai
Tekan `Ctrl+C` di terminal web dan terminal mobile.

Untuk menghapus database lokal:
```bash
rm ~/Music/External/hrms-system-web/database/database.sqlite
```
