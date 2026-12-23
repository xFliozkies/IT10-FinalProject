# Campus Clubs

A Laravel 13 and Filament 5 admin panel for student records, campus clubs, events, and user accounts. Every resource table displays at least five columns. The Events form selects a club, and the Clubs table shows how many events each club hosts.

## Run locally

From this directory, using PHP 8.5, Composer, and the SQLite PHP extension:

```bash
composer install
cp .env.example .env
touch database/database.sqlite
php artisan key:generate
php artisan migrate --seed
php artisan campus:make-admin
php artisan serve
```

Open `/admin` on the local server and sign in with the administrator you created. The seed adds one sample club and event. Accounts created through the Users resource are regular users. Administrators are provisioned through `campus:make-admin`.

The forms use text inputs, selects, a date picker, a date and time picker, a toggle, text areas, and a tags input. Deleting a club also deletes its events.

## Verification

```bash
vendor/bin/pest
```
