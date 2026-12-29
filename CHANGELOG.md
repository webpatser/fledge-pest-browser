# Changelog

## 5.3.0.3 - 2026-12-29

- Require Playwright 1.66.1 in the repository's `package.json` (was `^1.63.0`).
- No PHP changes; the plugin's runtime minimum stays 1.63.0.

## 5.3.0.2 - 2026-12-19

- Fix the Playwright server exiting right after start with Playwright 1.66: its stdin now stays open until the server is stopped. Port of upstream pull request 350.

## 5.3.0.1 - 2026-12-08

Sync with upstream 5.3.0.

- Replace `pestphp/pest-plugin-browser` `5.3.*` (was `5.2.*`); require `symfony/process` `^8.1.10`.
- Add `withCookie()`, `withCookies()`, `assertFocused()`, `assertNotFocused()` and an `$options` argument on `click()` and `press()`. `assertUrlIs()` also accepts a path.
- Keep console logs and JavaScript errors across navigations.
- No longer retry `withKeyDown()`, `withinFrame()` and `submit()`, so their actions do not run twice. Each retry attempt gets the remaining configured timeout instead of one second.
- Fix `waitForFunction()` not waiting, `withinFrame()` on late iframes, `assertSeeIn()` with several matching elements, uploads with bracketed field names, streamed response bodies, and `visit()` wrapped in another function call.
- Parallel runs: forward `--browser`, `--trace`, `--dark` and `--light` to workers, and let the OS assign the HTTP server port.
- Stop the Playwright server process itself, reconnect after a lost connection, and retry a failed HTTP server start or a `net::ERR_NO_BUFFER_SPACE` navigation.
- A failed browser check counts as an assertion, its trace leaves out plugin frames, and a server exception no longer carries over to the next page.
- Faster: no response compression or Nagle delay in the local HTTP server.

## 5.2.0.1 - 2026-12-02

First Fledge release, based on upstream 5.2.0.

- Run on `webpatser/fledge-fiber` and `webpatser/fledge-loop` instead of amphp and `revolt/event-loop`.
- Replace `pestphp/pest-plugin-browser` (`5.2.*`); the `Pest\Browser\` namespace is unchanged.
- Require PHP 8.6.
- Fix `visit()` on an anonymous Livewire component under PHP 8.6: the instance is passed to Livewire as is, so its NUL-containing class name no longer reaches `is_dir()` (which throws a `ValueError` on 8.6).
- CI runs on PHP 8.6 only; upstream funding config removed.
