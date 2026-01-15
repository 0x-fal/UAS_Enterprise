# Langkah Debug JWT Passport

## Step 1: Test Route Debug

Test dulu apakah data JSON diterima dengan benar:

```bash
curl -X POST http://localhost:8000/api/test \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{"name":"John Doe","email":"john@example.com","password":"password123"}'
```

Response harusnya:
```json
{
    "received_data": {
        "name": "John Doe",
        "email": "john@example.com",
        "password": "password123"
    },
    "has_name": true,
    "name_value": "John Doe",
    "content_type": "application/json",
    "method": "POST"
}
```

## Step 2: Periksa Log

```bash
tail -f storage/logs/laravel.log
```

## Step 3: Test Register

```bash
curl -X POST http://localhost:8000/api/register \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{"name":"John Doe","email":"john@example.com","password":"password123"}'
```

## Step 4: Jika Masih Error

### A. Periksa tabel users
```sql
mysql -u root -proot sleepy_panda -e "DESCRIBE users;"
```

### B. Hapus semua user dan test lagi
```sql
mysql -u root -proot sleepy_panda -e "TRUNCATE TABLE users;"
```

### C. Test manual create user
```bash
php artisan tinker
```

```php
DB::table('users')->insert([
    'name' => 'Test User',
    'email' => 'test@test.com',
    'hashed_password' => Hash::make('password123'),
    'created_at' => now(),
    'updated_at' => now()
]);

// Check
DB::table('users')->get();
```

## Step 5: Postman/Thunder Client Setup

**SANGAT PENTING:**

1. Method: **POST**
2. URL: `http://localhost:8000/api/test` (test dulu)
3. Headers:
   - Key: `Content-Type`, Value: `application/json`
   - Key: `Accept`, Value: `application/json`
4. Body:
   - Pilih **raw**
   - Pilih **JSON** dari dropdown (bukan Text!)
   - Paste:
   ```json
   {
       "name": "John Doe",
       "email": "john@example.com",
       "password": "password123"
   }
   ```

## Step 6: Clear Everything

```bash
php artisan config:clear
php artisan cache:clear
php artisan route:clear
php artisan optimize:clear
composer dump-autoload
php artisan serve
```

Kemudian test lagi dari Step 1.
