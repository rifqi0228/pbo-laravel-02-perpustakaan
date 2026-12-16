# Sistem Perpustakaan Digital

Aplikasi web berbasis Laravel untuk mengelola koleksi buku dan jurnal, anggota, peminjaman, pengembalian, denda, dan antrean reservasi.

## Identitas Mahasiswa
- Nama: Muhammad Rifqi
- NPM: 2025606601002
- Kelas: A
- Semester: 3
- Dosen Pengampu: BASKORO, M.T.I

## Teknologi
- PHP 8.5.12
- Laravel 12.77.0
- MariaDB 10.4.32 (XAMPP)
- Laravel Breeze (autentikasi) dan Tailwind CSS
- Asisten AI (Claude) sebagai bantuan penulisan kode

## Fitur
- Login terpisah: Admin di `/admin/login`, User di `/login`; logout dan pembatasan hak akses
- Logo sendiri di `public/logo.svg`
- Dashboard statistik
- CRUD kategori, koleksi, anggota, dan peminjaman (hapus hanya untuk yang sudah selesai)
- Pencarian dan filter koleksi, anggota, dan status peminjaman
- Pengembalian dan denda otomatis (buku Rp1.000/hari, jurnal Rp2.000/hari)
- Batas 3 pinjaman aktif per anggota
- Laporan peminjaman per rentang tanggal
- **Fitur unik:** antrean reservasi otomatis saat stok habis

## Pemetaan 14 Materi PBO
| No | Konsep | Class | Lokasi |
|---|---|---|---|
| 1-2 | Class dan Object | Book, Journal, BookFineCalculator, JournalFineCalculator, ReportService | app/Domain, app/Services |
| 3 | Property dan Method | LibraryItem | app/Domain/LibraryItem.php |
| 4 | Constructor dan Destructor | LibraryItem, LoanService | app/Domain, app/Services |
| 5 | Encapsulation | LibraryItem (private/protected, getter/setter) | app/Domain/LibraryItem.php |
| 6 | Inheritance | Book, Journal extends LibraryItem | app/Domain |
| 7 | Polymorphism | getLoanDays(), getType(), calculate() | app/Domain |
| 8 | Abstraction | abstract LibraryItem | app/Domain/LibraryItem.php |
| 9 | Interface | FineCalculatorInterface | app/Interfaces |
| 10 | Trait dan Final | LogsActivity, final LoanService | app/Traits, app/Services |
| 11 | Exception Handling | LoanException dan turunannya; try-catch di controller | app/Exceptions, app/Http/Controllers |
| 12 | Relasi Objek dan Database | Category, Item, Member, Loan, Fine, Reservation | app/Models |
| 13 | MVC dan Service Layer | LoanService, ReservationService, ReportService | app/Services, app/Http/Controllers, resources/views |
| 14 | Testing dan Publikasi | PerpustakaanTest | tests/Feature |

## Instalasi
1. Nyalakan Apache dan MySQL di XAMPP, lalu buat database `perpustakaan`.
2. Jalankan:

```bash
git clone https://github.com/rifqi0228/pbo-laravel-02-perpustakaan.git
cd pbo-laravel-02-perpustakaan
composer install
npm install
copy .env.example .env
php artisan key:generate
```

3. Di `.env`, atur `DB_CONNECTION=mysql`, `DB_HOST=127.0.0.1`, `DB_PORT=3306`, `DB_DATABASE=perpustakaan`, `DB_USERNAME=root`, `DB_PASSWORD=` (hilangkan tanda `#`).
4. Jalankan:

```bash
php artisan migrate
npm run build
php artisan serve
```

5. Register akun, lalu jadikan admin lewat phpMyAdmin:

```sql
UPDATE users SET role = 'admin' WHERE email = 'email-kamu';
```

Testing: `php artisan test`

## Screenshot
![Dashboard](screenshots/dashboard.jpg)
![Koleksi](screenshots/koleksi.jpg)
![Peminjaman](screenshots/peminjaman.jpg)
![Reservasi](screenshots/reservasi.jpg)
![Laporan](screenshots/laporan.jpg)
![Testing](screenshots/testing.jpg)

## Video Demonstrasi
Link YouTube: https://youtu.be/mqSfNQnNqrk?is=4aEgoqWcK-jtv-7c
Link Git Hub: https://github.com/rifqi0228/pbo-laravel-02-perpustakaan
