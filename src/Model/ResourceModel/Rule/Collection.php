<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\PaymentRules\Model\ResourceModel\Rule;

use Infrangible\PaymentRules\Model\Rule;
use Magento\Framework\Model\ResourceModel\Db\Collection\AbstractCollection;

/**
 * Collection of rules.
 *
 * @method Rule[] getItems()
 */
class Collection extends AbstractCollection
{
    /**
     * Sets the model and the resource model.
     *
     * @return void
     */
    protected function _construct(): void
    {
        $this->_init(Rule::class, \Infrangible\PaymentRules\Model\ResourceModel\Rule::class);
    }

    /**
     * Only loads the rules of a website.
     *
     * @param int $websiteId
     *
     * @return void
     */
    public function addWebsiteFilter(int $websiteId): void
    {
        $this->addFieldToFilter('website_id', (string)$websiteId);
    }

    /**
     * Only loads the rules of a payment method.
     *
     * @param string $paymentMethodCode
     *
     * @return void
     */
    public function addPaymentMethodCode(string $paymentMethodCode): void
    {
        $this->addFieldToFilter('payment_method_code', $paymentMethodCode);
    }

    /**
     * Only loads active rules.
     *
     * @return void
     */
    public function addActiveFilter(): void
    {
        $this->addFieldToFilter('active', '1');
    }
}
