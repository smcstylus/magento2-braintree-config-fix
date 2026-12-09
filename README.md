<div align="center">

<picture>
  <source media="(prefers-color-scheme: dark)" srcset="media/readme/logo-light.svg">
  <img src="media/readme/logo.svg" alt="SMCstylus" width="72">
</picture>

# Braintree Config Fix

**Stops PayPal Braintree's "locations.each is not a function" error on the Stores > Configuration pages of the Magento admin, without copying or changing Braintree's files.**

[![Magento](https://img.shields.io/badge/Magento-2.4.6%20–%202.4.6--p15%20tested-EE672F?logo=magento&logoColor=white)](#requirements)
[![PHP](https://img.shields.io/badge/PHP-8.1%20–%208.2-777BB4?logo=php&logoColor=white)](#requirements)
[![License: MIT](https://img.shields.io/badge/License-MIT-2ea44f)](LICENSE)
![Languages](https://img.shields.io/badge/i18n-en%20·%20ro%20·%20fr%20·%20de%20·%20it-0a7bbb)

[Why](#why) · [Affected versions](#affected-versions) · [What it does](#what-it-does) · [Requirements](#requirements) · [Install](#install) · [Uninstall](#uninstall)

<br>

<a href="media/readme/admin-about.png"><img src="media/readme/admin-about.png" alt="The About page of the module in the Magento admin: the fix is active on this store, what the module does and how to set it up" width="900"></a>

<sub>SMCstylus Tools, Braintree Config Fix, About: whether this store needs the fix, what it does and the three setup steps.</sub>

</div>

---

## Why

On every Stores > Configuration page, PayPal Braintree loads its admin script
`PayPal_Braintree::js/system.js`. The script calls `each()` on plain lists:

```js
let locations = ['checkout', 'productpage', 'cart'], buttonTypes = ['paypal', 'paylater', 'credit'];
locations.each(function (loc) { /* … */ });
```

JavaScript has no `each()` on lists: the old Prototype.js library adds it, and Magento loads
Prototype only when a script asks for it. The Braintree script does not ask for it, so whenever no
other script on the page has loaded Prototype yet:

```
Uncaught TypeError: locations.each is not a function
    at system.js
```

The rest of the script stops: on the Braintree settings, the PayPal options that do not apply are no
longer hidden and the Validate Credentials button does nothing. Payments and the checkout are not
affected, since the script runs only in the admin. It happens only some of the time, depending on
which script the browser finishes first.

## Affected versions

Checked in the `system.js` of every PayPal Braintree package. No version fixes it so far, so a
Magento upgrade does not remove the error.

| Magento | PayPal Braintree | `each()` on lists | Affected |
| --- | --- | --- | --- |
| 2.4.4 | 4.3.0 | 0 | No |
| 2.4.5 | 4.4.0 | 9 | Yes |
| 2.4.6 | 4.5.0 | 9 | Yes |
| 2.4.7 | 4.6.1 | 9 | Yes |
| 2.4.8 | 4.7.0 | 9 | Yes |
| 2.4.9 | 4.8.0 | 9 | Yes |

From Magento 2.4.8 PayPal Braintree is installed on its own, not with Magento; its admin script has
the same problem.

## What it does

<table>
<tr>
<td width="33%" valign="top">

### 🐞 No console error
On Stores → Configuration, the Braintree script is loaded after Prototype, so it always finds
`each()` on lists. No other admin page is touched.

</td>
<td width="33%" valign="top">

### 🧩 Nothing copied
The page layout swaps the Braintree `<script>` tag for a small loader. The Braintree file is not
copied or changed: the fix survives updates of PayPal Braintree and of Magento.

</td>
<td width="33%" valign="top">

### 🏪 Admin only
Payments, the checkout and the storefront are not touched.

</td>
</tr>
<tr>
<td valign="top">

### 🔎 Status in the admin
**SMCstylus Tools → Braintree Config Fix → About** reads the Braintree script and says whether this
store still needs the fix.

</td>
<td valign="top">

### 🚪 When PayPal fixes it
Once a Braintree version stops calling `each()` on lists, or asks for Prototype itself, About says
*Not needed*: keeping the module changes nothing.

</td>
<td valign="top">

### ⚙️ Nothing to set
No settings, no database tables.

</td>
</tr>
</table>

## Requirements

- Magento Open Source / Adobe Commerce 2.4.6 or later, with PayPal Braintree 4.4.0 or later
- PHP 8.1 – 8.2
- [SMCstylus_MainCore](https://github.com/smcstylus/magento2-main-core) 1.27.0 or later

## Install

**Prerequisites:** a Magento 2.4.6 or later store with Composer and PayPal Braintree, and
[SMCstylus_MainCore](https://github.com/smcstylus/magento2-main-core) 1.27.0 or later
(Composer installs it as a dependency).

```bash
composer require smcstylus/module-braintree-config-fix
bin/magento module:enable SMCstylus_BraintreeConfigFix
bin/magento setup:upgrade
bin/magento setup:static-content:deploy   # production mode
bin/magento cache:flush
```

<details>
<summary>Without Composer</summary>

Copy the module to `app/code/SMCstylus/BraintreeConfigFix` (and SMCstylus_MainCore to
`app/code/SMCstylus/MainCore` if it is not there yet), then run the four `bin/magento` commands
above.

</details>

**First run:** nothing to configure. Open **SMCstylus Tools → Braintree Config Fix → About**: it
says *Fix active* while the Braintree script needs it.

**Check:** open **Stores → Configuration → Sales → Payment Methods** with the browser console open:
no `each is not a function` error from `system.js`.

**Update:** `composer update smcstylus/module-braintree-config-fix`, then `setup:upgrade`,
`setup:static-content:deploy` (production mode) and `cache:flush`.

## Uninstall

The module has no settings, tables or files of its own, so nothing is left behind.

```bash
bin/magento module:disable SMCstylus_BraintreeConfigFix
composer remove smcstylus/module-braintree-config-fix
bin/magento setup:upgrade
bin/magento setup:static-content:deploy   # production mode
bin/magento cache:flush
```

## Where things are

- Admin: **SMCstylus Tools → Braintree Config Fix → Help / About**
- Loader: `view/adminhtml/layout/adminhtml_system_config_edit.xml` and
  `view/adminhtml/web/js/braintree-system.js` (Stores → Configuration only)

## Links

- Repository: <https://github.com/smcstylus/magento2-braintree-config-fix>
- Changelog: [CHANGELOG.md](CHANGELOG.md)
- Issues: <https://github.com/smcstylus/magento2-braintree-config-fix/issues>
- Packagist: <https://packagist.org/packages/smcstylus/module-braintree-config-fix>

## License

MIT. See [LICENSE](LICENSE).

© Mihai-Călin SIMION · smcstylus@gmail.com · [www.smcstylus.com](https://www.smcstylus.com) · [github.com/smcstylus](https://github.com/smcstylus)
