# HR Data CRUD

Technical test project menggunakan Laravel 8 dan PostgreSQL.

## Fitur

* CRUD Department
* CRUD Employee
* Attendance list
* Import attendance dari file Excel
* Preview data sebelum import disimpan

## Stack

* PHP 7.4
* Laravel 8
* PostgreSQL
* Blade
* Tailwind CSS
* maatwebsite/excel

## PHP Extension

List PHP Extension yang wajib diaktifkan:

* mbstring
* openssl
* pdo_pgsql
* pgsql
* fileinfo

atau bisa sesuaikan/gunakan php.ini pada proyek ini

## Cara Menjalankan

```bash
composer install
npm install
npm run dev

copy .env.example .env

php artisan key:generate
php artisan migrate --seed

php artisan serve
```

Atur koneksi PostgreSQL di file `.env`.

Contoh:

```env
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=hr_data
DB_USERNAME=postgres
DB_PASSWORD=your_password
```

## Struktur Tabel

* departments
* employees
* attendances

## File Tambahan

* Database : `database/hr_data.sql` atau `database/hr_data_empty.sql`
* Sample import file: `storage/app/samples/attendance_sample.xlsx`

## Format Import Attendance

```text
employee_id | time_in | time_out
```

Contoh:

```text
09bbf244-e987-4424-98b9-9ef40b4e8a7f | 2026-05-01 08:00:00 | 2026-05-01 17:10:00
fe637116-3aa0-4afd-802e-d80e8fdedeca | 2026-05-01 08:12:00 |
```

## Alur Import

1. Upload file attendance
2. Sistem membaca file dan menampilkan preview
3. Data valid bisa dikonfirmasi untuk disimpan

## Seeder

* DepartmentSeeder
* EmployeeSeeder

## Catatan

Pada soal test relasi ditulis menggunakan tipe data integer, tetapi pada jawaban test ini untuk relasinya saya menggunakan UUID agar sama dengan primary key tabel utamanya.
