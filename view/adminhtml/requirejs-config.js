/**
 * SMCstylus_BraintreeConfigFix – Admin RequireJS configuration.
 *
 * PayPal Braintree's admin script (PayPal_Braintree::js/system.js) calls each() on plain arrays, which only
 * Prototype.js adds, and does not ask for Prototype. mage/translate is one of the libraries it asks for, so
 * making mage/translate wait for Prototype makes the Braintree script run after Prototype is loaded.
 *
 * @author    Mihai Calin Simion <simion.mihai.calin@gmail.com> | https://smcstylus.com
 * @copyright Copyright (c) 2026 Mihai Calin Simion
 * @license   MIT, see the LICENSE file
 * @link      https://github.com/smcstylus/magento2-braintree-config-fix
 */
var config = {
    config: {
        mixins: {
            'mage/translate': {
                'SMCstylus_BraintreeConfigFix/js/translate-after-prototype': true
            }
        }
    }
};
