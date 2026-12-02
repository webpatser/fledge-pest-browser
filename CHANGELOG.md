# Changelog

## 5.2.0.1

First Fledge release, based on upstream 5.2.0.

- Run on `webpatser/fledge-fiber` and `webpatser/fledge-loop` instead of amphp and `revolt/event-loop`.
- Replace `pestphp/pest-plugin-browser` (`5.2.*`); the `Pest\Browser\` namespace is unchanged.
- Require PHP 8.6.
- Fix `visit()` on an anonymous Livewire component under PHP 8.6: the instance is passed to Livewire as is, so its NUL-containing class name no longer reaches `is_dir()` (which throws a `ValueError` on 8.6).
- CI runs on PHP 8.6 only; upstream funding config removed.
