# Laporan Revisi

## File yang diubah
| File | Perubahan |
|---|---|
| AuthenticatedSessionController.php | Login Admin dan User terpisah, cek role |
| ReportController.php | Admin diarahkan ke /admin/dashboard |
| routes/auth.php | Route /admin/login |
| routes/web.php | Route /admin/dashboard, halaman awal jadi login |
| bootstrap/app.php | Tamu diarahkan ke halaman login yang sesuai |
| auth/login.blade.php | Satu tampilan untuk dua halaman login |
| layouts/navigation.blade.php | Menu Dashboard aktif untuk kedua role |
| layouts/app.blade.php, guest.blade.php | Judul dan favicon |
| application-logo.blade.php | Memakai logo buku |
| LoanService.php | Menambah destructor |
| README.md | Menyesuaikan fitur baru |

File baru: `public/logo.svg`, `tests/Feature/LoginRoleTest.php`, dan laporan ini.

## Alur login
- **Admin:** /admin/login, cek email dan password, cek role admin, lalu /admin/dashboard.
- **User:** /login, cek email dan password, cek role user, lalu /dashboard.
- Salah halaman: langsung logout dan muncul pesan kesalahan.

## Hak akses
Middleware `AdminOnly` menolak User di URL admin (403). Tamu diarahkan ke login. Registrasi selalu menghasilkan role user.

## Pengujian
`php artisan test`: 37 tes lolos, termasuk 6 tes login dan role. Ditambahkan juga hapus riwayat peminjaman yang sudah selesai. Struktur database tidak diubah.
