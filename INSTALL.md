# Installation Guide — Mini Inventory SaaS

## Requirements

- PHP 8.1+
- Composer 2.x
- MySQL 5.7+ / MariaDB 10.3+
- Extensions: `intl`, `mbstring`, `mysqli`, `json`

## Troubleshooting `composer install`

### Missing `ext-intl` (XAMPP on Windows)

CodeIgniter 4 requires the PHP **intl** extension.

1. Open `C:\xampp\php\php.ini` in a text editor (use the same file Composer uses — run `php --ini` to confirm).
2. Find this line and **remove the leading semicolon**:
   ```ini
   ;extension=intl
   ```
   Change it to:
   ```ini
   extension=intl
   ```
3. Save the file and close any open terminal windows.
4. Verify:
   ```bash
   php -m | findstr intl
   ```
   You should see `intl` in the output.
5. Run `composer install` again.

If `intl` still does not appear, ensure the `extension_dir` in `php.ini` points to `C:\xampp\php\ext` and that `php_intl.dll` exists in that folder.

### Missing `ext-zip` (Composer cannot extract packages)

In `C:\xampp\php\php.ini`, enable:

```ini
extension=zip
```

Then run `composer install` again.

### `vendor` folder missing / Boot.php not found

You must run **`composer install`** successfully before `php spark` works. On XAMPP, double-click or run:

```bat
install-deps.bat
```

This downloads Composer (if needed), checks extensions, and installs dependencies into `vendor/`.

### JWT security advisory (blocked package)

This project uses `firebase/php-jwt` **v7+**, which is not affected by the v6 advisory. If you still see advisory errors, run:

```bash
composer update firebase/php-jwt --with-all-dependencies
```

Your `jwt.secret` in `.env` must be **at least 32 characters** (required by php-jwt v7 for HS256).

## Steps

### 1. Install dependencies

```bash
cd mininvetory
composer install
```

### 2. Environment

```bash
cp env .env
```

Edit `.env` and set your database credentials and JWT secret:

```
database.default.database = mininventory
database.default.username = root
database.default.password = your_password
jwt.secret = change-this-to-a-random-string-at-least-32-chars-long
```

### 3. Create database

**Option A — batch script (XAMPP):**

```bat
setup-database.bat
```

**Option B — MySQL command line:**

```bat
C:\xampp\mysql\bin\mysql.exe -u root -e "CREATE DATABASE IF NOT EXISTS mininventory CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
```

**Option C — phpMyAdmin:** run:

```sql
CREATE DATABASE mininventory CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

**Option D — CodeIgniter:**

```bat
php spark db:create mininventory
```

Or import `database/schema.sql` (optional — migrations are preferred).

### 4. Run migrations and seeders

```bash
php spark migrate
php spark db:seed DatabaseSeeder
```

### 5. Start the development server

```bash
php spark serve
```

Open: http://localhost:8080

## Demo accounts (after seeding)

| Email | Password | Company |
|-------|----------|---------|
| alice@acme.com | password123 | Acme Corporation |
| bob@globex.com | password123 | Globex Industries |

## API testing

```bash
curl -X POST http://localhost:8080/api/login \
  -H "Content-Type: application/json" \
  -d "{\"email\":\"alice@acme.com\",\"password\":\"password123\"}"
```

Use the returned `token` in subsequent requests:

```bash
curl http://localhost:8080/api/items \
  -H "Authorization: Bearer YOUR_TOKEN"
```

## Production notes

- Set `CI_ENVIRONMENT = production` in `.env`
- Use HTTPS and a strong `jwt.secret`
- Point your web server document root to `public/`
- Ensure `writable/` is writable by the web server
