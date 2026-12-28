<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\PaymentRules\Traits;

/**
 * Settings of the grid and the form of conditions for their controllers.
 */
trait Condition
{
    /**
     * Returns the key of the module.
     *
     * @return string
     */
    protected function getModuleKey(): string
    {
        return 'Infrangible_PaymentRules';
    }

    /**
     * Returns the key of the ACL resource.
     *
     * @return string
     */
    protected function getResourceKey(): string
    {
        return 'infrangible_paymentrules';
    }

    /**
     * Returns the key of the menu entry.
     *
     * @return string
     */
    protected function getMenuKey(): string
    {
        return 'infrangible_paymentrules_manage';
    }

    /**
     * Returns the name of the model.
     *
     * @return string
     */
    protected function getObjectName(): string
    {
        return 'Condition';
    }

    /**
     * Returns the title of the pages.
     *
     * @return string
     */
    protected function getTitle(): string
    {
        return (string)__('Payment > Rule > Conditions');
    }

    /**
     * Conditions can be added.
     *
     * @return bool
     */
    protected function allowAdd(): bool
    {
        return true;
    }

    /**
     * Conditions can be edited.
     *
     * @return bool
     */
    protected function allowEdit(): bool
    {
        return true;
    }

    /**
     * There is no page that only shows a condition.
     *
     * @return bool
     */
    protected function allowView(): bool
    {
        return false;
    }

    /**
     * Conditions can be deleted.
     *
     * @return bool
     */
    protected function allowDelete(): bool
    {
        return true;
    }

    /**
     * Returns the message for unknown IDs.
     *
     * @return string
     */
    protected function getObjectNotFoundMessage(): string
    {
        return (string)__('Unable to find the condition with id: %s!');
    }
}
