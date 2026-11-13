# Changelog

All notable changes to this module are documented in this file.

The format follows [Keep a Changelog](https://keepachangelog.com/en/1.1.0/).

## [Unreleased]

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
