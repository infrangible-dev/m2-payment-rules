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
 * Deletes several conditions.
 */
class MassDelete extends \Infrangible\BackendWidget\Controller\Backend\Object\MassDelete
{
    use Condition;

    /**
     * Returns the message after deleting.
     *
     * @return string
     */
    protected function getObjectsDeletedMessage(): string
    {
        return (string)__('%d condition(s) have been deleted.');
    }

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
}
