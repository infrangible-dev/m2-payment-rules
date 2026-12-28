<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\PaymentRules\Controller\Adminhtml\Condition;

use Infrangible\PaymentRules\Traits\Condition;

/**
 * Shows the form of a condition.
 */
class Edit extends \Infrangible\BackendWidget\Controller\Backend\Object\Edit
{
    use Condition;

    /**
     * Keeps the rule in the address.
     *
     * @return array
     * @phpstan-return array<string, mixed>
     */
    protected function getIndexUrlParams(): array
    {
        return ['id' => $this->getRequest()->getParam('rule_id')];
    }

    /**
     * Keeps the rule in the address.
     *
     * @return array
     * @phpstan-return array<string, mixed>
     */
    protected function getDeleteUrlParams(): array
    {
        return ['rule_id' => $this->getRequest()->getParam('rule_id')];
    }

    /**
     * Keeps the rule in the address.
     *
     * @return array
     * @phpstan-return array<string, mixed>
     */
    protected function getSaveUrlParams(): array
    {
        return ['rule_id' => $this->getRequest()->getParam('rule_id')];
    }
}
