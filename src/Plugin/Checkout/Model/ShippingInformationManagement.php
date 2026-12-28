<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\PaymentRules\Plugin\Checkout\Model;

use Magento\Checkout\Api\Data\ShippingInformationInterface;
use Magento\Checkout\Model\ShippingInformationManagement as Subject;

/**
 * Saves the email address that a guest entered in the checkout with the addresses, so that rules can check it.
 */
class ShippingInformationManagement
{
    /**
     * Adds the email address, which the checkout sends with the shipping address, to addresses without one.
     *
     * @param Subject $subject
     * @param int|string $cartId
     * @param ShippingInformationInterface $addressInformation
     *
     * @return void
     * @noinspection PhpUnusedParameterInspection
     */
    public function beforeSaveAddressInformation(
        Subject $subject,
        $cartId,
        ShippingInformationInterface $addressInformation
    ): void {
        $email = (string)$addressInformation->getExtensionAttributes()?->getValidatedEmail();

        if ($email === '') {
            return;
        }

        foreach ([$addressInformation->getShippingAddress(), $addressInformation->getBillingAddress()] as $address) {
            if ($address !== null && ! $address->getEmail()) {
                $address->setEmail($email);
            }
        }
    }
}
