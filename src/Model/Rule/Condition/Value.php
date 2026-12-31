<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\PaymentRules\Model\Rule\Condition;

use Magento\Framework\DataObject;

/**
 * Base class of custom conditions with a value, which is compared with the operator and the value of the condition.
 */
abstract class Value
{
    /**
     * Returns the value of the customer or the cart.
     *
     * @param DataObject $customer data of the address and the customer, "is_logged_in", "customer_id",
     *                             "base_grand_total" and "base_currency_code"
     *
     * @return float|int|string|null
     */
    abstract public function getValue(DataObject $customer): float|int|string|null;
}
