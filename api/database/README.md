# Database

Back to [API README](../README.md). Model-level view and ER diagram: [app/Models/README.md](../app/Models/README.md).

Target database is **MySQL** (`DB_CONNECTION=mysql` in `.env.example`; several queries use MySQL-only functions). `config/database.php` still defaults to sqlite if `DB_CONNECTION` is unset.

```bash
php artisan migrate            # schema + default admin, menus, permissions, tax rates, Passport client
php artisan db:seed            # reference + demo data (see Seeders)
php artisan migrate:fresh --seed
```

## Migrations (chronological)

| Migration | Summary |
| --- | --- |
| `0001_01_01_000000_create_users_table` | Stock: `users`, `password_reset_tokens`, `sessions`. |
| `0001_01_01_000001_create_cache_table`, `…000002_create_jobs_table` | Stock cache, jobs, job batches, failed jobs. |
| `2025_02_05_15374x_create_oauth_*` (5 files) | Passport tables: auth codes, access tokens, refresh tokens, clients, personal access clients. |
| `2025_02_05_191130_create_products_table` | Core schema in one migration (wrapped in `try`): `countries`, `states`, `cities`, `contacts`, `addresses`, `units`, `products`, `product_details`, `suppliers`, `suppliers_has_product`, `product_has_unit` (unique product+unit, sale/purchase price), `inventories` (`qty`, `rem_qty`, `unit_price`), `sales` (originally keyed by `contact_id`), `sale_details`, `purchases` (with `party_id` and payment columns), `purchase_details`, `payments`. Most tables have `status`, timestamps and soft deletes. |
| `2025_02_22_054547_create_menus_table` | `menus`: `name`, `root`, `icon`, `page` (frontend route), `parent_id`, `order_by`, `status`. |
| `2025_04_25_103511_create_permission_tables` | spatie/laravel-permission tables (teams disabled). |
| `2025_04_30_045356_add_menu_id_to_permission_table` | `permissions.description`, `permissions.menu_id` → `menus` (cascade). |
| `2025_04_30_054416_add_status_column_to_user_table` | `users.status` tinyint (1 active, 0 inactive). |
| `2025_05_01_045533_add_status_column_to_role_table` | `roles.status` enum active/inactive. |
| `2025_05_05_061630_add_default_app_setup` | **Data migration**: creates the Super Admin user and `Super Admin` role (guard `api`), the initial menu tree and their permissions, and grants all of them to the role. |
| `2025_06_23_073505_create_unit_conversions_table` | `unit_conversions` (product, from/to unit, `conversion_factor`, unique triple) + "Unit Conversions" menu under Settings with permissions granted to Super Admin. |
| `2025_07_07_165521_create_client` | Inserts a Passport personal-access client (id 1) via raw SQL. |
| `2025_07_16_115222_add_payment_method_to_sales_table` | `sales.payment_method`, `cash_amount`, `online_amount`, `return_amount`, `transaction_id`. |
| `2025_07_23_065153_add_due_column_to_sales_table` | `sales.due_amount`. |
| `2025_07_23_071306_create_expense_record_table` | `expense_record` (`expense_type` expense/gain, `amount`, `note`). |
| `2025_07_23_071738_create_expense_menu_and_permission` | Shifts menu order and adds the "Expense" menu + `expense.*` permissions (not granted to any role). |
| `2025_07_29_230911_update_product_table` | `products.hsn`, `products.item_code`. |
| `2025_07_31_054525_create_party_table` | `parties` (contact, GSTIN, opening balance, GST type, credit limit, billing/shipping address, state, email). Replaces `sales.contact_id` with `party_id`, adds FK `purchases.party_id`, adds "Parties" menu + permissions (not granted). |
| `2025_07_31_054526_create_voucher_table` | `voucher` ledger table (party, `voucher_type`, `txn_type` Credit/Debit, polymorphic `reference_model`/`reference_id`, `amount`). |
| `2025_08_04_075514_create_tax_rate_table` | `tax_rates` (`rate`, `type` 1–7, `is_active`, unique rate+type), inserts 15 default rates, adds "Tax Rates" menu under Settings + permissions (not granted). |
| `2025_08_04_075515_update_product_unit_table` | `product_has_unit`: `sale_price_tax_type`, `sale_price_discount_amount`, `sale_price_discount_type`, `purchase_price_tax_type`, `tax_rate_id` → `tax_rates`. |

### Default data created by migrations

- **Admin user & role** – `Super Admin` user and role, defined in `2025_05_05_061630_add_default_app_setup.php`. The login e-mail and password are hard-coded there (not reproduced here); change them for any real deployment.
- **Menus** (top level, by `order_by`): Dashboard, Products, Sale, Purchase, Inventory, User Management (Users, Role, Permission), Settings (City, State, Country, Menu, Contact, Units, Address); later migrations add Unit Conversions and Tax Rates (under Settings), Expense and Parties.
- **Permissions** – for every menu: `view any`, `show`, `create`, `update`, `delete`, named `Str::slug("{menu} {action}", '.')` (e.g. `sale.view.any`), plus `role.sync.permission`.
- **Tax rates** – 15 rows across the 7 tax types.
- **Passport client** – personal access client id 1 (secret is in the migration file).

## Seeders

`DatabaseSeeder` calls, in order:

| Seeder | Data |
| --- | --- |
| `CountrySeeder` | ~195 countries. |
| `StateSeeder` | Indian states (looked up by country name `India`). |
| `CitySeeder` | Cities of Uttar Pradesh. |
| `UnitSeeder` | 23 units with fixed ids (Piece, Kilogram, Gram, Litre, …, Trolly 100); skipped if `units` is not empty. |
| `ContactSeeder` | 5,000 addresses + 5,000 contacts via factories. |
| `ProductSeeder` | 500 products, each with one `product_has_unit` row (random unit 1–23, prices, tax type, discount, `tax_rate_id` 1–5). |
| `PartySeeder` | 10 parties. |

No users, roles or permissions are created by seeders (that happens in migrations). No inventory, sales or purchases are seeded.

## Factories

| Factory | Notes |
| --- | --- |
| `UserFactory` | Stock Laravel factory (verified e-mail, default test password). |
| `AddressFactory` | Faker address; hard-codes `city_id = 33` and `created_by = 1` (requires the seeded cities and the admin user). |
| `ContactFactory` | Faker name; `mob1` `+91…`, `mob2` `+1…`; `created_by = 1`. |
| `ProductFactory` | Faker name/slug, `status = 1`, `type = 1`. |
| `PartyFactory` | Company name, `+91…` mobile, fake GSTIN, random opening balance / GST type / credit limit, unique e-mail; no contact or address. |
