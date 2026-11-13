/**
 * SMCstylus_BraintreeConfigFix – Loads PayPal Braintree's admin script after Prototype.js.
 *
 * PayPal_Braintree::js/system.js calls each() on plain arrays, which only Prototype adds, and does not ask for
 * Prototype. The layout of Stores > Configuration swaps that <script> for this file, which loads the same,
 * unchanged Braintree file once Prototype is there. Nothing else in the admin is touched: a global mixin on
 * mage/translate (1.0.0) deadlocked the Page Builder render frame, so product saves never left the browser.
 *
 * @author    Mihai Calin Simion <simion.mihai.calin@gmail.com> | https://smcstylus.com
 * @copyright Copyright (c) 2026 Mihai Calin Simion
 * @license   MIT, see the LICENSE file
 * @link      https://github.com/smcstylus/magento2-braintree-config-fix
 */
require(['prototype'], function () {
    'use strict';

    // the errback keeps the page quiet when PayPal Braintree is not installed
    require(['PayPal_Braintree/js/system'], function () {}, function () {});
});
