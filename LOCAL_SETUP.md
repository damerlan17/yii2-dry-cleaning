# Local setup

1. Run composer install with PHP 8.3 or later.
2. Copy config/db.example.php to config/db.php and set local database credentials.
3. Copy config/web.example.php to config/web.php and replace CHANGE_ME_TO_A_RANDOM_SECRET with a securely generated random value.
4. Restore the yii2 database from a separate SQL backup. Database contents are not stored in this repository.
5. Run Apache with the application web directory as the public entry point.

The local db.php and web.php files are deliberately ignored by Git.