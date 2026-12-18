# learn-wordpress-theme — next session handoff

Date: 2026-12-18. Child theme of Ipsum at
`C:\Users\user\Local Sites\the-ankler\app\public\wp-content\themes\learn-wordpress-theme`
Local site: `http://the-ankler.local/` (started in Local by Flywheel; 200 OK at handoff).

Project reference lives in the theme folder: `BUILD-MAP.md` (architecture of theankler.com,
homepage skeleton, tokens, decisions, status log). Read that first.
This file is just the "where we stopped / what's next" note.

---

## Done and verified live

1. **`style.css`** — theme header (`Learn WordPress Theme`, v1.0.0, Requires PHP 7.4,
   `Template: ipsum`, text domain `learn-wordpress-theme`) + comment block, no CSS rules yet.
2. **`functions.php`** — enqueues child `style.css` as `learn-wordpress-theme-style` at priority 20,
   depends on `ipsum-style`, version from theme header, inlined via `wp_style_add_data(..., 'path', ...)`.
3. **`AGENTS.md`** — pointer to parent docs + links to `BUILD-MAP.md`.
4. **`BUILD-MAP.md`** — full build reference + status log (kept up to date as of this handoff).
5. **`assets/fonts/`** — three Google OFL families, variable woff2, normal + italic, Ipsum naming:
   - `instrument-sans/instrument-sans-var-{normal,italic}.woff2` (wght 400–700)
   - `fraunces/fraunces-var-{normal,italic}.woff2` (wght 100–900, opsz 9–144, default instance Black 900)
   - `wittgenstein/wittgenstein-var-{normal,italic}.woff2` (wght 400–900)
   Internal names verified against filenames (earlier swap fixed).
6. **`theme.json`** (child):
   - `settings.color.palette`: 6 Ipsum slugs re-pointed to theankler values
     (`base #ffffff`, `contrast #1e1e26`, `accent-1 #ff490d`, `accent-3 #000000`,
     `accent-5 #f8f7fc`, `accent-6 #e3e3f0`) + 8 brand slugs
     (`orange`, `red`, `purple`, `eggplant`, `yellow`, `aqua`, `olive`, `lilac`).
   - `settings.typography.fontFamilies`: our 3 presets (`primary` = Instrument Sans,
     `display` = Fraunces, `wittgenstein` = Wittgenstein) **plus Ipsum's 7 original families
     re-appended** (`manrope`, `inter`, `archivo`, `besley`, `stix-two-text`, `jetbrains-mono`,
     `archivo-condensed`). Needed because WP *replaces* the list instead of slug-merging.
   - `styles.typography`: root body = Wittgenstein 400, `medium` size (inherited), line-height 1.45,
     letter-spacing -0.25px.
   - `styles.elements.heading`: Fraunces (`display`), weight 800, line-height 1.25
     (Ipsum per-level sizes/tracking inherited).
   - `styles.elements.h6`: Instrument Sans (`primary`), weight 600, letter-spacing 0.5px, `small` size inherited.
   - `styles.blocks` (29 blocks): every Manrope assignment in Ipsum's `theme.json` re-pointed to
     `var(--wp--preset--font-family--primary)` — 23 direct blocks + 4 nested labels/cites
     (`post-comments-form`, `quote`, `pullquote`, `jetpack/contact-form`) + 2 copied CSS strings
     (`core/details` summary, `core/list` marker). See `BUILD-MAP.md` for the full list.
   - Font sizes: **no overrides** — Ipsum's `small`/`medium`/`large`/`x-large`/`xx-large` kept
     (decision: use our theme's values closest to the sample, not theankler's clamps).
   - `settings.layout`: `contentSize` `1100px`, `wideSize` `1350px` (Step 3, done — see below).
     Spacing presets (`20`–`80`) and root padding stay Ipsum's (no `settings.spacing` in child).

---

## Leftover items (deferred, known)

- **Manrope leftovers not reachable via theme.json:**
  1. Parent `style.css` / `style.min.css` rule `.wp-block-table thead th { font-family: var(--wp--preset--font-family--manrope); }`
     → override later in child `style.css`.
  2. 28 inline `"fontFamily":"manrope"` attrs in Ipsum's own patterns (`events-list.php` mostly,
     plus `footer-subscribe`, sidebar/overlay/single patterns) → handle when replacing/overriding
     those patterns with child versions.
- **`readme.txt`** still template defaults (`Requires PHP: 5.7`, no description/credits).
- **`OFL.txt`** not yet added to the font folders; font credits not yet in `readme.txt`
  (Wittgenstein © Wittgenstein Project Authors; Instrument Sans © Instrument Sans Project Authors;
  Fraunces © Undercase Type / Phaedra Charles & Flavia Zimbardi — grab exact OFL text from Google Fonts).
- **Ipsum style variations** (Blue Hour, Evening, etc.) still visible in Site Editor → Styles;
  open decision whether to suppress/replace them so the palette isn't accidentally overwritten.
- Single posts / pages still use Ipsum templates: with `contentSize` now `1100px` their body text
  renders too wide until we build our own templates with a narrow reading column (~640px inside
  the 1100px container, as theankler.com does).

---

## Done — Step 3: layout widths in `theme.json`

`settings.layout` is set in child `theme.json`:

| Setting | theankler.com | Ipsum (inherited) | Child (set) |
|---|---|---|---|
| `contentSize` | `1100px` | `640px` | **`1100px`** |
| `wideSize` | `1350px` | `1280px` | **`1350px`** |

- Root padding (top/bottom `0`, left/right spacing `40`), spacing presets (`20`–`80`) and font
  sizes are **not overridden** — Ipsum's values stay.
- Verified live: `--wp--style--global--content-size: 1100px;`,
  `--wp--style--global--wide-size: 1350px;`; spacing presets `20`–`80` and root padding
  (`--wp--preset--spacing--40`) still emitted.
- Known consequence (accepted): inherited Ipsum single/page templates render body text up to
  1100px wide until we build our own single/page templates — they must constrain post content to a
  ~640px reading column inside the 1100px container.

---

## Next stage — header, footer, front page

1. **Header:** `parts/header.html` delegate + `patterns/header-*.php`
   - Masthead (site title/logo, tagline, search, Subscribe / Sign in placeholders)
   - Sticky nav bar (Navigation block with page-list fallback, Instrument Sans small)
   - Optional thin "Advertisement" placeholder group on top
   - Pattern conventions: `Block Types: core/template-part/header`, text domain
     `learn-wordpress-theme`, i18n all visible strings, never reindent block markup.
2. **Footer:** `parts/footer.html` + pattern — link columns, newsletter/subscribe promo, legal line, social.
3. **Front page:** `templates/front-page.html` + hidden section patterns (`hidden-` prefix) matching
   theankler skeleton in `BUILD-MAP.md`: lead grid, touts, hero story, secondary + rail,
   subscription banner, newsletter row, featured story, video/podcast row, tip line,
   popular/latest, ICYMI. Placeholder content + core Query loops (no plugins).
4. **Housekeeping anytime:** fix `readme.txt` header, add `OFL.txt` + credits, update
   `BUILD-MAP.md` status log after each step.

**Open question for user:** start with header or go straight to front-page skeleton?

---

## Useful facts for next session

- WordPress 7.2 core checked: `WP_Font_Face_Resolver::to_theme_file_uri()` uses
  `get_theme_file_uri()` so `file:./assets/fonts/...` in child `theme.json` resolves child first,
  then parent — parent fonts with `file:./assets/fonts/...` also resolve fine from child theme.json.
- **WP theme.json merge rules in practice:** associative keys deep-merge; **preset lists are replaced,
  not slug-merged** when the child declares the same list key. That is why child `palette` (all six
  Ipsum slugs + extras) and `fontFamilies` (3 new + 7 Ipsum families) are complete lists.
- Verification recipe (site must be running in Local):
  - `Invoke-WebRequest http://the-ankler.local/` and regex the HTML for
    `--wp--preset--color--*`, `--wp--preset--font-family--*`, `@font-face`, `body{...}`, `h1, h2...{...}`,
    and specific `.wp-block-*` rules.
  - Font WOFF2 internals can be inspected with `node -e` using `zlib.brotliDecompressSync`
    (Node v26 available; no Python in PATH).
- Current page still renders Ipsum's default home/blog layout; site title is "The Ankler".
- Only work on `learn-wordpress-theme`; never edit `../ipsum/`.
