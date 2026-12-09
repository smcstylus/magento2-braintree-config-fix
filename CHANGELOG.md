# Changelog

All notable changes to this module are documented in this file.

The format follows [Keep a Changelog](https://keepachangelog.com/en/1.1.0/).

## [Unreleased]

## [1.0.2] - 2026-12-09

### Changed

- Author identity and contact details (name Mihai-Călin SIMION, smcstylus@gmail.com, www.smcstylus.com); single author.

## [1.0.1] - 2026-11-16

### Fixed

- Product saves hung on "Please wait" with "Page Builder was rendering for 5 seconds without
  releasing locks." in the console. The 1.0.0 mixin on `mage/translate` turned a dependency cycle
  in Page Builder's render frame (`mage/translate` → translation dictionary → Page Builder's `text`
  plugin → render frame → … → `mage/translate`) into a `mixins!` plugin resource, which RequireJS
  cannot break: the frame never became ready, so its rendering lock was never released and the save
  request never left the browser. Affected every admin form with a Page Builder field.

### Changed

- The fix now lives only on Stores > Configuration: the page layout swaps the `<script>` tag of
  `PayPal_Braintree::js/system.js` for `js/braintree-system.js`, which loads Prototype first and
  then the same, unchanged Braintree file. No global RequireJS mixin any more.

## [1.0.0] - 2026-11-13

### Added

- An admin RequireJS mixin that makes `mage/translate` wait for Prototype.js, so PayPal Braintree's
  admin script (`PayPal_Braintree::js/system.js`, loaded on every Stores > Configuration page) runs
  after Prototype. The script calls `each()` on plain lists, which only Prototype adds, and does not
  ask for Prototype: "Uncaught TypeError: locations.each is not a function" stopped it whenever
  Prototype was not loaded yet. Affects PayPal Braintree 4.4.0 – 4.8.0 (Magento 2.4.5 – 2.4.9).
- About page with the status on the current store (fix active, not needed, or Braintree not
  installed) and a Help page with the table of affected versions, in English, Romanian, French,
  German and Italian.
