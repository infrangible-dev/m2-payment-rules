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
 * Checks if the cart belongs to a customer account.
 */
class LoggedIn extends Custom
{
    /**
     * Checks the customer.
     *
     * @param DataObject $customer
     *
     * @return bool
     */
    public function validateCustomer(DataObject $customer): bool
    {
        return $customer->getData('is_logged_in') === true;
    }
}
