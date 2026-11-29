# WP Shortcodes Kit

A small, dependency-free set of shortcodes you'll actually use — buttons, callout notes, columns, accordions, countdowns, highlights and date helpers. No settings page, no bloat, no JavaScript framework.

## Shortcodes

| Shortcode | What it does |
|---|---|
| `[year]` | Current year — `© [year] [site_name]` in a footer never goes stale. |
| `[current_date format="F j, Y"]` | Today's date in any PHP date format (defaults to your Settings → General format). |
| `[site_name]` | The site title from Settings → General. |
| `[button url="https://example.com" text="Get started" style="primary"]` | A styled button. Styles: `primary`, `secondary`, `outline`. Add `target="_blank"` for a new tab. |
| `[note type="info" title="Heads up"]...[/note]` | A callout box. Types: `info`, `warning`, `success`. |
| `[highlight]...[/highlight]` | Yellow marker highlight on inline text. |
| `[columns][column]...[/column][column]...[/column][/columns]` | Equal-width responsive columns (they stack on narrow screens). |
| `[accordion title="Read more"]...[/accordion]` | A collapsible block built on `<details>` — no JavaScript needed. Add `open="1"` to start expanded. |
| `[countdown date="2027-01-01 00:00" label="Sale ends in"]` | A live days/hours/minutes/seconds countdown. One tiny inline script, shared by every countdown on the page. |

## Examples

```
© [year] [site_name]. All rights reserved.

[button url="/pricing/" text="See pricing" style="outline"]

[note type="warning" title="Important"]Back up your site before updating plugins.[/note]

[columns]
[column]Left column text.[/column]
[column]Right column text.[/column]
[/columns]

[accordion title="How do I reset my password?"]Use the "Lost your password?" link on the login page.[/accordion]
```

## Notes

- Shortcodes can be nested — `[note]` and `[column]` content runs through `do_shortcode()`, and enclosed content is passed through `wp_kses_post()` so stray HTML is stripped.
- The kit's CSS is scoped to `.wsk-*` classes and printed only on pages where a styled shortcode actually renders, so it adds nothing to pages that don't use it.
- `[countdown]` uses the server's timezone via `strtotime()` on the date you give it; give a full date + time for an exact target.

## Requirements

- WordPress 5.8+
- PHP 7.4+

## License

GPL-2.0-or-later — see [LICENSE](LICENSE).
