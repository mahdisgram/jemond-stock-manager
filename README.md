# Stock Manager for WordPress (Reference Plugin)

A minimal, public-safe WordPress inventory example with an admin-only item type and stock quantity field.

## Install
1. Copy `stock-manager-demo.php` to `wp-content/plugins/stock-manager-demo/stock-manager-demo.php`.
2. Activate **Stock Manager Demo**.
3. In the WordPress admin, open **Stock Items**, add an item, and set its stock quantity.

## Security
- Capability checks, nonce validation, integer sanitation, and no public REST endpoints.
- No customer, financial, product, or production database records.

This is an educational reference implementation, **not** the original production application. Test in a staging environment first.
