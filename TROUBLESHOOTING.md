# Troubleshooting - JWT Passport Setup

## Error: "name field is required"

### Solusi 1: Reset Database & Migrasi

```bash
# 1. Hapus semua migrasi OAuth duplikat
rm database/migrations/*oauth*.php
rm database/migrations/*sessions*.php

# 2. Fresh migrate dengan seeder
php artisan migrate:fresh

# 3. Install Passport
php artisan passport:install --force

# 4. Clear cache
php artisan config:clear
php artisan cache:clear
php artisan route:clear
```

### Solusi 2: Periksa Struktur Tabel

```bash
# Masuk ke MySQL
mysql -u root -p

# Gunakan database
USE sleepy_panda;

# Periksa struktur tabel users
DESCRIBE users;

# Seharusnya ada kolom: id, name, email, hashed_password, remember_token, created_at, updated_at
```

Jika kolom `hashed_password` tidak ada, jalankan:

```sql
ALTER TABLE users CHANGE COLUMN password hashed_password VARCHAR(255);
```

### Solusi 3: Test Manual di Tinker

```bash
php artisan tinker
```

```php
// Test create user langsung
$user = new App\Models\User();
$user->name = 'Test User';
$user->email = 'test@example.com';
$user->hashed_password = Hash::make('password123');
$user->save();

// Periksa user
App\Models\User::all();
```

### Solusi 4: Test API dengan CURL

```bash
curl -X POST http://localhost:8000/api/register \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{
    "name": "John Doe",
    "email": "john@example.com",
    "password": "password123"
  }'
```

### Solusi 5: Periksa Log Laravel

```bash
tail -f storage/logs/laravel.log
```

Lalu test lagi API registernya, lihat error di log.

## Checklist Konfigurasi

- [ ] Passport sudah terinstall: `composer show laravel/passport`
- [ ] Migrasi sudah dijalankan: `php artisan migrate:status`
- [ ] Passport keys sudah dibuat: `ls -la storage/oauth-*.key`
- [ ] Model User menggunakan HasApiTokens
- [ ] Route API sudah ada di routes/api.php
- [ ] Content-Type di request adalah application/json
- [ ] Accept header di request adalah application/json

## Test Postman/Thunder Client

**URL:** http://localhost:8000/api/register
**Method:** POST
**Headers:**
