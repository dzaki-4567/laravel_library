<!-- # Setup Authentication - Laravel Library

## Fitur yang Ditambahkan

### 1. Form Registrasi (`/register`)
- Validasi untuk nama (minimal 3 karakter)
- Validasi email (format email valid dan unik)
- Validasi password (minimal 8 karakter dengan konfirmasi)
- Pilihan role: User atau Admin
- Pesan error dalam Bahasa Indonesia

### 2. Form Login (`/login`)
- Validasi email dan password
- Opsi "Remember Me"
- Redirect otomatis berdasarkan role
- Pesan error dalam Bahasa Indonesia

### 3. Logout
- Logout melalui dropdown menu di navbar
- Session otomatis di-clear

### 4. Navbar
- Menampilkan menu Login/Register untuk guest
- Menampilkan nama user dan menu logout untuk user yang login
- Menu admin (Categories, Books, Borrowing) hanya tampil untuk admin

## Cara Setup

### 1. Migrasi Database
Jalankan migrasi untuk membuat tabel yang diperlukan:
```bash
php artisan migrate:fresh
```

### 2. Seed Data
Jalankan seeder untuk membuat role dan user default:
```bash
php artisan db:seed --class=RoleSeeder
```

Ini akan membuat:
- **Admin**: 
  - Email: `admin@gmail.com`
  - Password: `admin1234`
  
- **User**: 
  - Email: `user@gmail.com`
  - Password: `user1234`

### 3. Jalankan Server
```bash
php artisan serve
```

## Cara Menggunakan

### Testing Login
1. Buka browser ke `http://localhost:8000/login`
2. Login dengan kredensial admin atau user yang sudah dibuat
3. Admin akan diarahkan ke `/admin/category`
4. User biasa akan diarahkan ke homepage `/`

### Testing Registrasi
1. Buka browser ke `http://localhost:8000/register`
2. Isi form dengan data:
   - Nama: minimal 3 karakter
   - Email: format email valid dan belum terdaftar
   - Password: minimal 8 karakter
   - Konfirmasi Password: harus sama dengan password
   - Role: pilih User atau Admin
3. Klik "Daftar"
4. Setelah registrasi berhasil, otomatis login dan diarahkan sesuai role

### Testing Logout
1. Klik nama user di navbar (pojok kanan atas)
2. Klik "Logout"
3. Akan diarahkan ke halaman login

## Validasi yang Diterapkan

### Registrasi
- **Nama**: Required, string, minimal 3 karakter, maksimal 255 karakter
- **Email**: Required, format email, maksimal 255 karakter, unique di database
- **Password**: Required, string, minimal 8 karakter, harus dikonfirmasi
- **Role**: Required, hanya boleh "user" atau "admin"

### Login
- **Email**: Required, format email valid
- **Password**: Required, string, minimal 8 karakter

## Routes yang Ditambahkan

```php
// Authentication
GET  /register  -> Form registrasi
POST /register  -> Proses registrasi
GET  /login     -> Form login
POST /login     -> Proses login
POST /logout    -> Proses logout
```

## File yang Dibuat/Dimodifikasi

### Controller
- `app/Http/Controllers/AuthController.php` - Handle authentication logic

### Views
- `resources/views/auth/register.blade.php` - Form registrasi
- `resources/views/auth/login.blade.php` - Form login

### Models
- `app/Models/role.php` - Updated naming convention to `Role`

### Migrations
- `database/migrations/2025_11_11_235927_create_roles_table.php` - Fixed schema

### Seeders
- `database/seeders/RoleSeeder.php` - Create default users and roles

### Templates
- `resources/views/template/header.blade.php` - Added navbar with auth menu
- `resources/views/template/footer.blade.php` - Added Bootstrap JS

### Routes
- `routes/web.php` - Added authentication routes

## Troubleshooting

### Error: Session storage not configured
Jalankan:
```bash
php artisan migrate
```

### Error: Role not found
Pastikan sudah menjalankan seeder:
```bash
php artisan db:seed --class=RoleSeeder
```

### Dropdown tidak berfungsi
Pastikan Bootstrap JS sudah dimuat (sudah ditambahkan di footer.blade.php)

## Keamanan
- Password di-hash menggunakan bcrypt
- Session regeneration setelah login
- CSRF protection pada semua form
- Validasi input di server-side -->
