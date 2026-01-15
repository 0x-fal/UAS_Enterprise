# Setup Laravel Passport dengan JWT

## Langkah-langkah Setup

### 1. Hapus Migrasi Duplikat
```bash
# Hapus semua migrasi OAuth duplikat
rm database/migrations/*oauth*.php

# Hapus file sessions duplikat jika ada
rm database/migrations/2026_01_14_114551_create_sessions_table.php
```

### 2. Install Passport Package (jika belum)
```bash
composer require laravel/passport
```

### 3. Publish Migrasi Passport (Fresh)
```bash
php artisan vendor:publish --tag=passport-migrations
```

### 4. Fresh Migrate Database
```bash
php artisan migrate:fresh
```

### 5. Install Passport Keys
```bash
php artisan passport:install --force
```

### 6. Setelah Install
Salin keys yang dihasilkan ke file .env:
- PASSPORT_PRIVATE_KEY
- PASSPORT_PUBLIC_KEY

### 7. Test JWT Token
```bash
# Test dengan artisan tinker
php artisan tinker

# Buat user test
$user = App\Models\User::create([
    'name' => 'Test User',
    'email' => 'test@example.com',
    'hashed_password' => 'password123'
]);

# Generate token
$token = $user->createToken('TestToken')->accessToken;
echo $token;
```

## Konfigurasi JWT
- Hash Algorithm: SHA-256
- Access Token Expire: 30 menit
- Password Column: hashed_password

## API Endpoints
- POST /api/register - Registrasi user baru
- POST /api/login - Login dan dapatkan JWT token
- POST /api/logout - Logout (revoke token)
