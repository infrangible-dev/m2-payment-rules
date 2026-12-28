<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\PaymentRules\Observer;

use Infrangible\PaymentRules\Helper\Data;
use Magento\Checkout\Model\Session;
use Magento\Framework\App\Action\Context;
use Magento\Framework\Event\Observer;
use Magento\Framework\Event\ObserverInterface;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Exception\NoSuchEntityException;

/**
 * Leads shoppers back to the cart if the rules do not allow PayPal Express.
 */
class ControllerActionPostdispatchPaypalExpress implements ObserverInterface
{
    /**
     * @param Data $paymentRulesHelper
     * @param Session $checkoutSession
     * @param Context $context
     */
    public function __construct(
        protected Data $paymentRulesHelper,
        protected Session $checkoutSession,
        protected Context $context
    ) {
    }

    /**
     * Checks the address that PayPal returned, which is the shipping address if something is shipped.
     *
     * @param Observer $observer
     *
     * @return void
     * @throws LocalizedException
     * @throws NoSuchEntityException
     */
    public function execute(Observer $observer): void
    {
        $quote = $this->checkoutSession->getQuote();

        $address = $quote->isVirtual() ? $quote->getBillingAddress() : $quote->getShippingAddress();

        if ($this->paymentRulesHelper->isPaymentMethodAllowed($quote, 'paypal_express', $address)) {
            return;
        }

        $this->context->getMessageManager()->addErrorMessage(__('This payment method is not allowed.')->render());

        $this->context->getRedirect()->redirect($this->context->getResponse(), 'checkout/cart');
    }
}
