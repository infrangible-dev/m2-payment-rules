# Infrangible Payment Rules

Shows or hides payment methods in the checkout with rules, for example invoices only for certain customer groups or
countries.

## Features

- Rules per website and payment method with any number of conditions, which all have to apply.
- Conditions for the attributes of customers and addresses, and the condition "Logged In".
- Restrictions hide a payment method, permissions show it.
- The rules are checked in the checkout, through the API and for orders in the admin.
- PayPal Express is checked with the address that PayPal returns.
- Other modules can add own conditions.

## Configuration

Open Infrangible > Payment Rules > Manage Rules in the admin. Add a rule, and then its conditions with the action
"Conditions".

| Rules of a payment method | Result |
|---|---|
| none | The payment method is shown. |
| only restrictions | It is hidden if one of them applies. |
| only permissions | It is hidden unless one of them applies. |
| both | It is hidden if a restriction applies, unless a permission applies, too. |

Rules without conditions never apply. Rules can be switched off with "Active".

Customer attributes are read from the account of logged in customers. Guests have the names and the email address that
they entered in the checkout, and the customer group 0. Address attributes are read from the billing address, for PayPal
Express from the shipping address.

## For developers

Own conditions extend `Infrangible\PaymentRules\Model\Rule\Condition\Custom` and are listed in the file
`etc/payment_rules_attribute.xml` of a module:

```xml
<config xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance"
        xsi:noNamespaceSchemaLocation="urn:magento:module:Infrangible_PaymentRules:etc/payment_rules_attribute.xsd">
    <custom_field name="my_condition">
        <label>My Condition</label>
        <model>Vendor\Module\Model\MyCondition</model>
    </custom_field>
</config>
```

`validateCustomer()` gets the data of the address and the customer, and `is_logged_in`.

`Infrangible\PaymentRules\Helper\Data::isPaymentMethodAllowed()` checks a payment method for a cart.

## Requirements

- Magento Open Source or Adobe Commerce 2.4.6 or newer
- PHP 8.1 or newer

## Installation

```bash
composer require infrangible/m2-payment-rules
bin/magento module:enable Infrangible_PaymentRules
bin/magento setup:upgrade
```

In production mode, also run `bin/magento setup:di:compile` and `bin/magento setup:static-content:deploy`.

## License

Infrangible Payment Rules is licensed under the MIT License - see the LICENSE file for details.
