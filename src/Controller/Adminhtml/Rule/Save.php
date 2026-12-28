<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\PaymentRules\Controller\Adminhtml\Rule;

use Infrangible\PaymentRules\Traits\Rule;

/**
 * Saves a rule.
 */
class Save extends \Infrangible\BackendWidget\Controller\Backend\Object\Save
{
    use Rule;

    /**
     * Returns the message after adding.
     *
     * @return string
     */
    protected function getObjectCreatedMessage(): string
    {
        return (string)__('The rule has been created.');
    }

    /**
     * Returns the message after editing.
     *
     * @return string
     */
    protected function getObjectUpdatedMessage(): string
    {
        return (string)__('The rule has been updated.');
    }
}
