# Fledge Pest Browser

A Fledge fork of the Pest browser plugin. It runs on `webpatser/fledge-fiber` and `webpatser/fledge-loop` instead of amphp and `revolt/event-loop`. fledge-loop conflicts with Revolt (one event loop per process), so the upstream plugin cannot be installed next to current Fledge.

## Install

```bash
composer require --dev webpatser/fledge-pest-browser
```

The package `replace`s `pestphp/pest-plugin-browser` and keeps the `Pest\Browser\` namespace, so your tests stay unchanged. Remove the upstream plugin from your `require-dev` when you swap.

Requires PHP 8.6.

## Versioning

`5.2.0.1` is Fledge patch 1 on top of upstream 5.2.0. The first three segments match upstream; the fourth is bumped for Fledge-only changes.

## Native MySQL/MariaDB driver caveat

The browser server runs in-process. On fledge-fiber's `fledge-mysql-native` and `fledge-mariadb-native` drivers, request fibers get their own connection and cannot see the test's uncommitted transaction, so `RefreshDatabase` and `DatabaseTransactions` do not work. Use `DatabaseTruncation`, or run browser tests on the stock driver.

See [ORIGINS.md](ORIGINS.md) for where this fork comes from and [CHANGELOG.md](CHANGELOG.md) for releases.

---

# Upstream README

This repository contains the Pest Plugin for Browser. To start testing your application with Pest, visit the main [Pest repository](https://github.com/pestphp/pest) and the [Pest docs](https://pestphp.com).

Pest is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
