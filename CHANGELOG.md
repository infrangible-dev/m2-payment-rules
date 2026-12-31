# Changelog

## 2.1.0

### Added

- Condition "Open Amount Including the Cart": the unpaid orders of the customer and the cart, for example to offer
  invoices only up to a limit.
- Condition "Number of Completed Orders", for example to offer invoices only to customers who already ordered.
- Conditions of other modules can use the operator and the value of the rule (`Model\Rule\Condition\Value`).
- Requires `magento/module-sales`.

## 2.0.0

### Breaking changes

- Requires Magento 2.4.6 or newer and PHP 8.1 or newer. Older versions of Magento and PHP 7.1 to 8.0 are no longer
  supported; use version 1.x for these.
- Requires `infrangible/m2-backend-widget` 4.0, `infrangible/m2-core` 5.0 and `infrangible/m2-foundation` 3.0.
- Customer attributes of logged in customers are read from the account, and no longer from the address if it has a value
  with the same name, for example the first name. Use the address attribute to check the address.
- The helper has the method `isPaymentMethodAllowed()` instead of the methods that start with `check`.
- Conditions of removed modules never apply. Before, they were ignored, so the rule applied more often.

### Fixed

- Rules for the customer group 0 did not apply to guests.
- "Logged In" checked the session of the browser, and was wrong for orders in the admin and through the API.
- PayPal Express ignored the customer, for example rules for customer groups.
- The email address of a guest was used for later carts in the same session, also after logging in.
- Sorting, filtering and changing the page in the list of conditions caused an error 500.
- The list of rules showed another attribute than the checkout used if a condition had a customer and an address
  attribute.
- Scripts in the value of a condition were executed in the list of rules.
- `composer.json` did not require all used packages.

### Changed

- Conditions need exactly one attribute, and an operator unless it is a custom one. Rules need a payment method.
- The tables are declared in `db_schema.xml`, and the rules are kept.
- The file `payment_rules_attribute.xml` has a schema.

### Added

- Translations into 24 languages and regions.
- Unit tests.
