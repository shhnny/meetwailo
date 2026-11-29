# WAILO backend: Day 1 setup (Laravel + Sanctum + MySQL)

## 1. Create the project
```bash
composer create-project laravel/laravel wailo-api
cd wailo-api
php artisan install:api
```
`install:api` installs Laravel Sanctum, creates `routes/api.php`, and adds the `personal_access_tokens` migration.

## 2. Create the database
```sql
CREATE DATABASE wailo CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

## 3. Configure `.env`
```
APP_TIMEZONE=Asia/Manila

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=wailo
DB_USERNAME=root
DB_PASSWORD=
```
Set `APP_TIMEZONE` to your own timezone. "Overdue" and "due today" are computed from today's date, so a wrong timezone shifts them by a day.

## 4. Copy in the files from this package
```
app/Enums/ItemStatus.php
app/Models/User.php            (replaces the default)
app/Models/Category.php
app/Models/WaitingItem.php
app/Models/StatusHistory.php
app/Models/UserSetting.php
app/Policies/WaitingItemPolicy.php
database/migrations/2026_11_29_00000*_create_*_table.php   (4 files)
database/seeders/CategorySeeder.php
database/seeders/DatabaseSeeder.php   (replaces the default)
```
Keep Laravel's default `users` migration. It already creates `id`, `name`, `email` (unique), `password` and the timestamps.

## 5. Migrate and seed
```bash
php artisan migrate:fresh --seed
```

## 6. Check it worked
```bash
php artisan tinker
```
```php
App\Models\Category::pluck('name');                       // six categories
$u = App\Models\User::first(); $u->settings;              // reminder_days_before = 3
$i = $u->waitingItems()->first();
$i->date_state; $i->days_left;                            // 'upcoming', 6
$i->histories()->orderBy('changed_at')->get(['old_status','new_status','notes']);
App\Models\Category::first()->delete();                   // allowed only if unused
App\Models\Category::where('name','Work and Career')->first()->delete();  // should FAIL (restrict)
```

## Decisions in this package
- **Token auth.** Sanctum personal access tokens, so Vue sends `Authorization: Bearer <token>` with Axios. This avoids the cookie, CSRF and CORS setup of SPA mode, which saves time in a one-week build.
- **Two writes go through model methods.** `WaitingItem::createWithHistory()` and `$item->changeStatus()` each save the item and its history row in one transaction. Controllers should always use them, never `create()` or `update()` directly for status.
- **Settings row on registration.** `User::booted()` creates the `user_settings` row automatically.
- **Ownership.** `WaitingItemPolicy` is auto-discovered. Use `$this->authorize('view', $item)` in controllers, and query lists through `->forUser($request->user())`.
- **Dashboard queries.** `WaitingItem::forUser($u)->open()`, `->overdue()`, `->closed()` and `->arrivingSoon($u->settings->reminder_days_before)`.
