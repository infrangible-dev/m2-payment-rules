<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\PaymentRules\Block\Adminhtml\Rule;

use Infrangible\PaymentRules\Block\Adminhtml\Widget\Grid\Column\Renderer\Conditions;
use Infrangible\PaymentRules\Model\Config\Source\Type;
use Magento\Framework\Data\Collection\AbstractDb;
use Magento\Framework\DataObject;

/**
 * Grid of the rules.
 */
class Grid extends \Infrangible\BackendWidget\Block\Grid
{
    /**
     * All rules are shown.
     *
     * @param AbstractDb $collection
     * @phpstan-param AbstractDb<DataObject> $collection
     *
     * @return void
     */
    // phpcs:ignore Magento2.CodeAnalysis.EmptyBlock -- required by the base class
    protected function prepareCollection(AbstractDb $collection): void
    {
    }

    /**
     * Adds the columns.
     *
     * @return void
     * @throws \Exception
     */
    protected function prepareFields(): void
    {
        $this->addWebsiteNameColumn('website_id');
        $this->addPaymentActiveMethods('payment_method_code', null, true);
        $this->addOptionsClassColumn('type', (string)__('Type'), Type::class);
        $this->addTextColumnWithRenderer('conditions', (string)__('Conditions'), Conditions::class);
        $this->addYesNoColumn('active', (string)__('Active'));

        $this->addAction('conditions', (string)__('Conditions'), '*/condition/index');
    }

    /**
     * No columns are hidden.
     *
     * @return string[]
     */
    protected function getHiddenFieldNames(): array
    {
        return [];
    }
}
