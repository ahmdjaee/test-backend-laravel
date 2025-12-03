# Petunjuk Instalasi & Menjalankan Development

## Prasyarat
- PHP 8.2
- Composer
- Node.js & npm / yarn
- MySQL (dijalankan lewat Laragon) atau database sesuai proyek

## Clone repository
```bash
git clone https://github.com/ahmdjaee/test-backend-laravel.git
cd test-backend-laravel
```

## Langkah instalasi

1. Install dependensi PHP:
    ```
    composer install
    ```

2. Salin file environment:
    ```
    copy .env.example .env
    ```
    (atau `cp .env.example .env` jika menggunakan Git Bash)

3. Generate application key (Laravel):
    ```
    php artisan key:generate
    ```


## Konfigurasi database
1. Buat database lewat phpMyAdmin atau terminal MySQL (contoh: `simulasi_kredit`).
2. Sesuaikan `.env`:
    ```
    DB_DATABASE=simulasi_kredit
    DB_USERNAME=root
    DB_PASSWORD=
    ```

3. Jalankan migrasi dan seeder:
    ```
    php artisan migrate --seed
    ```

## Menjalankan development
- Menjalankan server Laravel :
  ```
  php artisan serve
  ```
  Akses di http://127.0.0.1:8000



## Troubleshooting singkat
- Composer memory error:
  ```
  php -d memory_limit=-1 composer install
  ```
- .env tidak terbaca: pastikan ada file `.env` dan jalankan `php artisan config:clear`

