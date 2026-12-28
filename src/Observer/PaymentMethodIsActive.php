<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\PaymentRules\Observer;

use Infrangible\PaymentRules\Helper\Data;
use Magento\Framework\DataObject;
use Magento\Framework\Event\Observer;
use Magento\Framework\Event\ObserverInterface;
use Magento\Payment\Model\MethodInterface;
use Magento\Quote\Model\Quote;

/**
 * Hides payment methods that the rules do not allow.
 */
class PaymentMethodIsActive implements ObserverInterface
{
    /**
     * @param Data $paymentRulesHelper
     */
    public function __construct(protected Data $paymentRulesHelper)
    {
    }

    /**
     * Checks a payment method that is available for a cart.
     *
     * @param Observer $observer
     *
     * @return void
     */
    public function execute(Observer $observer): void
    {
        $result = $observer->getData('result');
        $quote = $observer->getData('quote');
        $method = $observer->getData('method_instance');

        if (! $result instanceof DataObject || ! $quote instanceof Quote || ! $method instanceof MethodInterface) {
            return;
        }

        if ($result->getData('is_available') &&
            ! $this->paymentRulesHelper->isPaymentMethodAllowed($quote, $method->getCode())) {
            $result->setData('is_available', false);
        }
    }
}
