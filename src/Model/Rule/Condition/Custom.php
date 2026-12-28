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
 * Base class of custom conditions, which modules add in their file payment_rules_attribute.xml.
 */
abstract class Custom
{
    /**
     * Checks the customer.
     *
     * @param DataObject $customer data of the address and the customer, and "is_logged_in"
     *
     * @return bool
     */
    abstract public function validateCustomer(DataObject $customer): bool;
}
