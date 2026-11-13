<?php
/**
 * SMCstylus_BraintreeConfigFix – About page block.
 *
 * What the fix does, whether this store needs it, and how to set it up.
 * Everything else comes from SMCstylus_MainCore.
 *
 * @author    Mihai Calin Simion <simion.mihai.calin@gmail.com> | https://smcstylus.com
 * @copyright Copyright (c) 2026 Mihai Calin Simion
 * @license   MIT, see the LICENSE file
 * @link      https://github.com/smcstylus/magento2-braintree-config-fix
 */

declare(strict_types=1);

namespace SMCstylus\BraintreeConfigFix\Block\Adminhtml\About;

use Magento\Backend\Block\Template\Context;
use SMCstylus\BraintreeConfigFix\Model\Status;
use SMCstylus\MainCore\Block\Adminhtml\AbstractAbout;
use SMCstylus\MainCore\Helper\ModuleMeta;
use SMCstylus\MainCore\Model\PluginFeed;

class Index extends AbstractAbout
{
    /** @var Status */
    private Status $status;

    /**
     * @param Context $context
     * @param ModuleMeta $moduleMeta
     * @param PluginFeed $pluginFeed
     * @param Status $status
     * @param array $data
     */
    public function __construct(
        Context $context,
        ModuleMeta $moduleMeta,
        PluginFeed $pluginFeed,
        Status $status,
        array $data = []
    ) {
        $this->status = $status;
        parent::__construct($context, $moduleMeta, $pluginFeed, $data);
    }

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
    public function getHelpUrl(): ?string
    {
        return $this->getUrl('smcbraintreeconfigfix/help/index');
    }

    /**
     * @inheritdoc
     */
    public function getCapabilityGroups(): array
    {
        $status = [
            Status::NEEDED => ['icon' => 'ri-shield-check-line', 'title' => (string)__('Fix active'), 'text' => (string)__('The PayPal Braintree admin script on this store calls each() on lists without asking for Prototype, so the module loads Prototype before it.')],
            Status::NOT_NEEDED => ['icon' => 'ri-checkbox-circle-line', 'title' => (string)__('Not needed'), 'text' => (string)__('The PayPal Braintree admin script on this store no longer needs Prototype loaded before it: keeping the module changes nothing, and it can be removed.')],
            Status::ABSENT => ['icon' => 'ri-information-line', 'title' => (string)__('PayPal Braintree not installed'), 'text' => (string)__('There is nothing to fix on this store; the module can be removed.')],
        ][$this->status->get()];

        return [
            [
                'label' => (string)__('On this store'),
                'items' => [$status],
            ],
            [
                'label' => (string)__('What it does'),
                'items' => [
                    ['icon' => 'ri-bug-line', 'title' => (string)__('No console error'), 'text' => (string)__('Stores > Configuration no longer shows "locations.each is not a function", and the Braintree settings keep hiding the PayPal options that do not apply and validating the credentials.')],
                    ['icon' => 'ri-file-shield-2-line', 'title' => (string)__('Nothing copied'), 'text' => (string)__('The Braintree file is not copied or changed: the fix survives updates of PayPal Braintree and of Magento.')],
                    ['icon' => 'ri-store-2-line', 'title' => (string)__('Admin only'), 'text' => (string)__('Payments and the storefront are not touched.')],
                ],
            ],
        ];
    }

    /**
     * @inheritdoc
     */
    public function getSetupSteps(): array
    {
        return [
            [
                'title' => (string)__('Install'),
                'text' => (string)__('Run setup:upgrade, then setup:static-content:deploy in production mode. Nothing to configure.'),
            ],
            [
                'title' => (string)__('Check'),
                'text' => (string)__('Open Stores > Configuration > Sales > Payment Methods with the browser console open: no each() error from system.js.'),
            ],
            [
                'title' => (string)__('When PayPal fixes it'),
                'text' => (string)__('This page then says "Not needed"; you can keep the module or remove it.'),
            ],
        ];
    }
}
