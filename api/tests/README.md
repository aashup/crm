# Tests

Back to [API README](../README.md). Test runner: **Pest 3** (`pestphp/pest`, `pest-plugin-laravel`) on top of PHPUnit.

## What exists

Only the Laravel scaffold tests – there is no coverage of the API yet.

| File | Content |
| --- | --- |
| `Pest.php` | Binds `Tests\TestCase` to the `Feature` directory. `RefreshDatabase` is commented out. Defines a sample `toBeOne` expectation. |
| `TestCase.php` | Empty base class extending Laravel's `TestCase`. |
| `Feature/ExampleTest.php` | `GET /` returns 200. |
| `Unit/ExampleTest.php` | `expect(true)->toBeTrue()`. |

## Running

```bash
php artisan test
# or
./vendor/bin/pest
./vendor/bin/pest --filter=ExampleTest
```

`phpunit.xml` sets `APP_ENV=testing`, array cache/session/mail, `QUEUE_CONNECTION=sync`, `BCRYPT_ROUNDS=4`. The in-memory sqlite `DB_CONNECTION` / `DB_DATABASE` lines are **commented out**, so tests use the database from `.env`. Before adding tests that touch the database, either enable those lines or point tests at a dedicated MySQL database – note that dashboard/expense/filter queries use MySQL-only SQL and will not run on sqlite.
