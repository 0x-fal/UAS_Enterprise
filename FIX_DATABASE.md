# Fix Database Structure

## Step 1: Periksa Struktur Tabel Users Saat Ini

```bash
mysql -u root -proot sleepy_panda -e "DESCRIBE users;"
```

## Step 2: Drop Tabel Users (jika struktur salah)

```bash
mysql -u root -proot sleepy_panda -e "DROP TABLE IF EXISTS users;"
```

## Step 3: Fresh Migrate

```bash
# Hapus semua migrasi OAuth duplikat dulu
rm database/migrations/*oauth*.php 2>/dev/null
rm database/migrations/*create_sessions*.php 2>/dev/null

# Fresh migrate
php artisan migrate:fresh

# Install Passport
php artisan passport:install --force
```

## Step 4: Verifikasi Struktur Tabel

```bash
mysql -u root -proot sleepy_panda -e "DESCRIBE users;"
```

Output yang benar:
