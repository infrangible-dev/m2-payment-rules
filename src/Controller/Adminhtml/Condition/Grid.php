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
 * Reloads the grid of the conditions of a rule.
 */
class Grid extends \Infrangible\BackendWidget\Controller\Backend\Object\Grid
{
    use Condition;

    /**
     * Keeps the rule in the address.
     *
     * @return array
     * @phpstan-return array<string, mixed>
     */
    protected function getGridUrlParams(): array
    {
        return ['id' => $this->getRequest()->getParam('id')];
    }

    /**
     * Keeps the rule in the address.
     *
     * @return array
     * @phpstan-return array<string, mixed>
     */
    protected function getEditUrlParams(): array
    {
        return ['rule_id' => $this->getRequest()->getParam('id')];
    }

    /**
     * Keeps the rule in the address.
     *
     * @return array
     * @phpstan-return array<string, mixed>
     */
    protected function getDeleteUrlParams(): array
    {
        return ['rule_id' => $this->getRequest()->getParam('id')];
    }

    /**
     * Keeps the rule in the address.
     *
     * @return array
     * @phpstan-return array<string, mixed>
     */
    protected function getMassDeleteUrlParams(): array
    {
        return ['rule_id' => $this->getRequest()->getParam('id')];
    }
}
