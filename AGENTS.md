Admin:
- Email: admin@penews.com
- Password: admin123
Reporter:
- Email: reporter@penews.com
- Password: reporter123
Regular User:
- Email: user@penews.com
- Password: user123

Testing:
- Tests run against a dedicated MySQL database `penews_test` (configured in phpunit.xml).
- Create it once: `& "C:\xampp\mysql\bin\mysql.exe" -u root -e "CREATE DATABASE IF NOT EXISTS penews_test CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"`
- Run: `php artisan test` (uses RefreshDatabase). Style: `vendor\bin\pint --dirty`.