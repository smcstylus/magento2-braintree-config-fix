/**
 * SMCstylus_BraintreeConfigFix – Makes mage/translate wait for Prototype.js (admin only).
 *
 * The mixin changes nothing in mage/translate; its only job is the 'prototype' dependency, so every script
 * that asks for mage/translate (PayPal Braintree's admin script among them) runs after Prototype is loaded.
 *
 * @author    Mihai Calin Simion <simion.mihai.calin@gmail.com> | https://smcstylus.com
 * @copyright Copyright (c) 2026 Mihai Calin Simion
 * @license   MIT, see the LICENSE file
 * @link      https://github.com/smcstylus/magento2-braintree-config-fix
 */
define(['prototype'], function () {
    'use strict';

    return function (translate) {
        return translate;
    };
});
