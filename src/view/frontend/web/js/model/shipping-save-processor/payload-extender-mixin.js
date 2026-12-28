/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

define([
    'mage/utils/wrapper',
    'Magento_Checkout/js/checkout-data'
], function (wrapper, checkoutData) {
    'use strict';

    /**
     * Sends the email address of a guest with the shipping address, so that rules can check it.
     */
    return function (payloadExtender) {
        return wrapper.wrap(payloadExtender, function (originalAction, payload) {
            const result = originalAction(payload),
                addressInformation = result.addressInformation;

            addressInformation['extension_attributes'] = Object.assign(
                {},
                addressInformation['extension_attributes'],
                {'validated_email': checkoutData.getValidatedEmailValue()}
            );

            return result;
        });
    };
});
