<?php
/**
 * SMCstylus_BraintreeConfigFix – Whether this store needs the fix.
 *
 * Reads PayPal Braintree's admin script: the fix is needed while it calls each() on a plain array (a method
 * only Prototype.js adds) and does not ask for Prototype itself.
 *
 * @author    Mihai Calin Simion <simion.mihai.calin@gmail.com> | https://smcstylus.com
 * @copyright Copyright (c) 2026 Mihai Calin Simion
 * @license   MIT, see the LICENSE file
 * @link      https://github.com/smcstylus/magento2-braintree-config-fix
 */

declare(strict_types=1);

namespace SMCstylus\BraintreeConfigFix\Model;

use Magento\Framework\Component\ComponentRegistrar;
use Magento\Framework\Component\ComponentRegistrarInterface;

class Status
{
    /** PayPal Braintree is not installed. */
    public const ABSENT = 'absent';

    /** Its admin script still relies on Prototype without asking for it. */
    public const NEEDED = 'needed';

    /** Its admin script no longer needs the fix. */
    public const NOT_NEEDED = 'not_needed';

    /** The admin script loaded on every Stores > Configuration page. */
    private const SCRIPT = '/view/adminhtml/web/js/system.js';

    /** @var ComponentRegistrarInterface */
    private ComponentRegistrarInterface $registrar;

    /**
     * @param ComponentRegistrarInterface $registrar
     */
    public function __construct(ComponentRegistrarInterface $registrar)
    {
        $this->registrar = $registrar;
    }

    /**
     * Status on this store: ABSENT, NEEDED or NOT_NEEDED.
     *
     * @return string
     */
    public function get(): string
    {
        $dir = (string)$this->registrar->getPath(ComponentRegistrar::MODULE, 'PayPal_Braintree');
        $source = $dir !== '' ? (string)@file_get_contents($dir . self::SCRIPT) : '';
        if ($source === '') {
            return self::ABSENT;
        }

        return self::needs($source) ? self::NEEDED : self::NOT_NEEDED;
    }

    /**
     * True when the script calls each() on a variable it set to an array and Prototype is not a dependency.
     *
     * @param string $source
     * @return bool
     */
    public static function needs(string $source): bool
    {
        if (preg_match('/require\(\s*\[[^\]]*[\'"]prototype[\'"]/', $source)) {
            return false;
        }
        preg_match_all('/\b(\w+)\s*=\s*\[/', $source, $m);
        foreach (array_unique($m[1]) as $name) {
            if (preg_match('/\b' . preg_quote($name, '/') . '\.each\(/', $source)) {
                return true;
            }
        }

        return false;
    }
}
