<?php
/**
 * SMCstylus_BraintreeConfigFix – Help page block.
 *
 * The manual. Content only: the shared template in SMCstylus_MainCore
 * turns these sections into the page.
 *
 * @author    Mihai Calin Simion <simion.mihai.calin@gmail.com> | https://smcstylus.com
 * @copyright Copyright (c) 2026 Mihai Calin Simion
 * @license   MIT, see the LICENSE file
 * @link      https://github.com/smcstylus/magento2-braintree-config-fix
 */

declare(strict_types=1);

namespace SMCstylus\BraintreeConfigFix\Block\Adminhtml\Help;

use SMCstylus\MainCore\Block\Adminhtml\AbstractHelp;

class Index extends AbstractHelp
{
    /**
     * @inheritdoc
     */
    public function getModuleSystemName(): string
    {
        return 'SMCstylus_BraintreeConfigFix';
    }

    /**
     * @inheritdoc
     */
    public function getIconClass(): string
    {
        return 'ri-bank-card-line';
    }

    /**
     * @inheritdoc
     */
    public function getConfigUrl(): ?string
    {
        return null;
    }

    /**
     * @inheritdoc
     */
    public function getAboutUrl(): ?string
    {
        return $this->getUrl('smcbraintreeconfigfix/about/index');
    }

    /**
     * @inheritdoc
     */
    public function getDocSections(): array
    {
        $yes = (string)__('Yes');
        $no = (string)__('No');

        return [
            [
                'id' => 'problem',
                'title' => (string)__('The problem'),
                'blocks' => [
                    ['type' => 'p', 'text' => (string)__('On every Stores > Configuration page, PayPal Braintree loads its admin script `PayPal_Braintree::js/system.js`. The script calls `each()` on plain lists, such as `[\'checkout\', \'productpage\', \'cart\'].each(...)`. JavaScript has no `each()` on lists: the old Prototype.js library adds it, and Magento loads Prototype only when a script asks for it. The Braintree script does not ask for it.')],
                    ['type' => 'p', 'text' => (string)__('When no other script on the page has loaded Prototype yet, the browser console shows `Uncaught TypeError: locations.each is not a function` (system.js) and the rest of the Braintree script stops.')],
                    ['type' => 'ul', 'items' => [
                        (string)__('Payments and the checkout are not affected: the script runs only in the admin.'),
                        (string)__('On the Braintree settings, the automatic hiding of PayPal options and the Validate Credentials button stop working.'),
                        (string)__('It happens only some of the time: it depends on which script the browser finishes first.'),
                    ]],
                ],
            ],
            [
                'id' => 'versions',
                'title' => (string)__('What it fixes, by version'),
                'blocks' => [
                    ['type' => 'p', 'text' => (string)__('Checked in the `system.js` of every PayPal Braintree package. No version fixes it so far, so a Magento upgrade does not remove the error.')],
                    ['type' => 'table', 'head' => [(string)__('Magento'), (string)__('PayPal Braintree'), (string)__('each() on lists'), (string)__('Affected')], 'rows' => [
                        ['2.4.4', '4.3.0', '0', $no],
                        ['2.4.5', '4.4.0', '9', $yes],
                        ['2.4.6', '4.5.0', '9', $yes],
                        ['2.4.7', '4.6.1', '9', $yes],
                        ['2.4.8', '4.7.0', '9', $yes],
                        ['2.4.9', '4.8.0', '9', $yes],
                    ]],
                    ['type' => 'note', 'text' => (string)__('From Magento 2.4.8 PayPal Braintree is installed on its own, not with Magento; its admin script has the same problem.')],
                ],
            ],
            [
                'id' => 'how-it-works',
                'title' => (string)__('How the fix works'),
                'blocks' => [
                    ['type' => 'p', 'text' => (string)__('Only on Stores > Configuration, the module swaps the `<script>` tag of the Braintree script for a small loader that asks for Prototype first and then loads the same Braintree file. The Braintree script therefore always runs after Prototype is loaded, and no other admin page is touched.')],
                    ['type' => 'note', 'text' => (string)__('The Braintree file is not copied, changed or replaced, so the fix survives updates of PayPal Braintree and of Magento. The storefront is not touched.')],
                ],
            ],
            [
                'id' => 'steps-aside',
                'title' => (string)__('When PayPal fixes it'),
                'blocks' => [
                    ['type' => 'p', 'text' => (string)__('The About page reads the Braintree script and says whether this store still needs the fix. When a PayPal Braintree version stops calling `each()` on lists, or asks for Prototype itself, the module is no longer needed: keeping it changes nothing, and it can be removed.')],
                ],
            ],
            [
                'id' => 'install',
                'title' => (string)__('Install and check'),
                'blocks' => [
                    ['type' => 'code', 'text' => "php bin/magento module:enable SMCstylus_BraintreeConfigFix\nphp bin/magento setup:upgrade\nphp bin/magento setup:static-content:deploy   # production mode\nphp bin/magento cache:flush"],
                    ['type' => 'p', 'text' => (string)__('Then open Stores > Configuration > Sales > Payment Methods with the browser console open: no `each is not a function` error from `system.js`.')],
                ],
            ],
            [
                'id' => 'trouble',
                'title' => (string)__('Troubleshooting'),
                'blocks' => [
                    ['type' => 'table', 'head' => [(string)__('Symptom'), (string)__('Cause and fix')], 'rows' => [
                        [(string)__('The error is still in the console'), (string)__('In production mode the admin RequireJS configuration is a deployed file: run setup:static-content:deploy for the admin area, flush the cache and reload the page without the browser cache.')],
                        [(string)__('About says PayPal Braintree is not installed'), (string)__('There is nothing to fix on this store; the module can be removed.')],
                    ]],
                ],
            ],
        ];
    }
}
