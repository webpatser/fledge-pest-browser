# Origins

| Package | Origin | Based on | Forked | License |
|---|---|---|---|---|
| `webpatser/fledge-pest-browser` | derived from pestphp/pest-plugin-browser | v5.2.0 | 2026-12-02 | MIT |

## What changed

- the amphp HTTP server, cookie and websocket client usage runs on `webpatser/fledge-fiber` (`Fledge\Async\`)
- no `amphp/*` and no `revolt/event-loop` requirement
- support for PHP below 8.6 is dropped
- the `Pest\Browser\` namespace is unchanged, so app tests keep working as they are

Fledge Pest Browser is maintained independently and does not follow upstream releases automatically.
