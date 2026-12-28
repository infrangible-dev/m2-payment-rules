<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\PaymentRules\Model\ResourceModel\Condition;

use Infrangible\PaymentRules\Model\Condition;
use Magento\Framework\Model\ResourceModel\Db\Collection\AbstractCollection;

/**
 * Collection of conditions.
 *
 * @method Condition[] getItems()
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
        $this->_init(Condition::class, \Infrangible\PaymentRules\Model\ResourceModel\Condition::class);
    }

    /**
     * Only loads the conditions of a rule.
     *
     * @param int $ruleId
     *
     * @return void
     */
    public function filterByRule(int $ruleId): void
    {
        $this->addFieldToFilter('rule_id', (string)$ruleId);
    }
}
