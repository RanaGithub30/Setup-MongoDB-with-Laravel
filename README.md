# Laravel + MongoDB (Quick Setup)

A short guide to connect a Laravel app to MongoDB using the mongodb/laravel-mongodb package.

## Prerequisites
- PHP (compatible version for your Laravel install)
- Composer
- A MongoDB instance (local or Atlas)

## 1. Install the MongoDB Laravel package
Recommended:
```bash
composer require mongodb/laravel-mongodb
```
If you must bypass the PHP extension check (not recommended for production):
```bash
composer require mongodb/laravel-mongodb --ignore-platform-req=ext-mongodb
```

## 2. Configure .env
Set the database connection and MongoDB URI:
```env
DB_CONNECTION=mongodb
MONGODB_URI="mongodb+srv://<username>:<password>@cluster0.mongodb.net"
MONGODB_DATABASE=laravel_mongo_demo
```
Replace <username>, <password>, and the cluster/database names as needed.

## 3. Update config/database.php
Add or update the mongodb connection:
```php
'mongodb' => [
    'driver'   => 'mongodb',
    'dsn'      => env('MONGODB_URI'),
    'database' => env('MONGODB_DATABASE'),
],
```

## 4. Create a model and use it
Create a model (example: Post):
```bash
php artisan make:model Post
```
Example usage (Eloquent-like with the package):
```php
// Create
App\Models\Post::create([
    'title'  => 'First Post',
    'body'   => 'Testing MongoDB with Laravel.',
    'author' => 'Admin',
    'status' => 'published',
]);

// Fetch all
App\Models\Post::all();
```

## 5. Quick test with Tinker
Open tinker:
```bash
php artisan tinker
```
Run the example create/fetch commands above inside tinker.

## Optional — PHP mongodb extension (recommended)
If you get errors or want full extension support:
1. Install the mongodb PHP extension (via PECL or your package manager).
2. On Windows (WAMP/XAMPP) you may:
   - Download the correct mongodb DLL from https://pecl.php.net/package/mongodb
   - Place the `.dll` in your PHP `ext` folder (e.g., C:\wamp64\bin\php\<php-version>\ext)
   - Add `extension=mongodb` to your `php.ini`
   - Restart your server and verify:
     ```bash
     php -m | find "mongodb"
     ```

## Troubleshooting
- If `php artisan tinker` errors persist, ensure the mongodb extension is enabled or use the composer ignore option temporarily.
- If connection fails, verify your MONGODB_URI, network access (Atlas IP whitelist), and credentials.
- Check Laravel logs in storage/logs/laravel.log for driver errors.

## References
- Package: https://github.com/jenssegers/laravel-mongodb
- PHP MongoDB extension: https://pecl.php.net/package/mongodb
