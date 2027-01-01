# Infrangible Payment Rules

Shows or hides payment methods in the checkout with rules, for example invoices only for certain customer groups or
countries.

## Features

- Rules per website and payment method with any number of conditions, which all have to apply.
- Conditions for the attributes of customers and addresses, and the conditions "Logged In", "Open Amount Including the
  Cart" and "Number of Completed Orders".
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

**Open Amount Including the Cart** is what the customer would owe with this order: the unpaid part of all orders that are
not canceled or closed, and the total of the cart, in the base currency. Guests only have their cart. For example, a
restriction with the operator "greater than" and the value 500 hides the invoice as soon as more than 500 would be open.

**Number of Completed Orders** counts the orders of the account with the state "Complete". Guests have none.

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

`validateCustomer()` gets the data of the address and the customer, `is_logged_in`, `customer_id`, `base_grand_total`
and `base_currency_code`.

Conditions that are compared with the operator and the value of the rule extend
`Infrangible\PaymentRules\Model\Rule\Condition\Value` instead and return their value with `getValue()`.

`Infrangible\PaymentRules\Helper\Data::isPaymentMethodAllowed()` checks a payment method for a cart.

## Hyvä

Works in shops with a Hyvä theme that use the checkout of Magento, which Hyvä provides as
[Luma checkout](https://github.com/hyva-themes/magento2-luma-checkout). Hyvä Checkout is not supported.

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
