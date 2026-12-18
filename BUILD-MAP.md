# Build map — recreating theankler.com with the Ipsum child theme

Reference notes for future sessions. This file records what `theankler.com` is built from,
the design tokens extracted from its live CSS, how those map onto our Ipsum child theme, and
the step-by-step plan we are working through.

Child theme: `wp-content/themes/learn-wordpress-theme` (parent: `ipsum`).

---

## 1. What theankler.com is built from

- **Theme:** block theme ("Ollie") + `theankler-child` child theme — the same parent/child shape we are building, with Ollie as parent instead of Ipsum.
- **Plugins doing the heavy lifting:**
  - Passport — subscribe / login / paywall blocks
  - Jetpack — top posts, subscriptions, search overlay
  - Carousel Kit — Embla sliders
  - Advanced Ads / GAM — ad slots
  - Marfeel — analytics
  - Custom `ankler-core/*` blocks — dek display, featured media, etc.
- **Block-native layout:** markup uses standard grid / columns layouts (`is-layout-grid`, `columns-3`) and preset utility classes (`has-custom-black-background-color`, `has-primary-font-family`). Most of the look can be rebuilt with core blocks and presets, no custom plugins needed.

---

## 2. Homepage skeleton (top to bottom)

| # | Section | Rebuild approach |
|---|---|---|
| 1 | Top ad slot | Placeholder group now; real ad plugin later |
| 2 | Sticky nav / masthead | Custom header template part + pattern |
| 3 | Lead story grid | Grid layout of post blocks |
| 4 | Promo "touts" strip | Group + buttons |
| 5 | Hero story (image + dek) | Cover/group + query |
| 6 | Secondary stories + right rail | Columns: query + popular/latest list |
| 7 | Subscription banner | Group + buttons ("Subscribe" look, no real paywall yet) |
| 8 | Newsletter carousel | Carousel Kit is a plugin; mock with a Columns/grid row first |
| 9 | In-river ads | Placeholder groups between sections |
| 10 | Featured story | Query loop / custom card |
| 11 | Video + podcast row | Query loop / custom cards |
| 12 | Tip line promo | Group + link/button |
| 13 | Popular + latest stories | Two-column query loops |
| 14 | Subscriber promos | Static groups/patterns |
| 15 | Substack promos | Static groups/patterns |
| 16 | ICYMI (In Case You Missed It) | Static group / query grid |
| 17 | Footer | Footer template part + pattern |
| 18 | Search overlay (Jetpack) | Core Search/overlay; Jetpack-only parts skipped |

---

## 3. Design tokens (confirmed from live CSS)

### Colors

Brand:

| Slug | Value |
|---|---|
| `custom-black` | `#000000` |
| `custom-white` | `#ffffff` |
| `custom-orange` | `#ff490d` |
| `custom-red` | `#da1921` |
| `custom-purple` | `#be19d7` |
| `custom-eggplant` | `#463c55` |
| `custom-lilac` | `#690ffa` |
| `custom-olive` | `#5f7d46` |
| `custom-aqua` | `#0fe6fa` |
| `custom-yellow` | `#fafa0a` |

Neutrals / structure:

| Slug | Value |
|---|---|
| `main` | `#1e1e26` |
| `tertiary` | `#f8f7fc` |
| `main-accent` | `#d4d4ec` / `#ededed` |
| `primary` | `#5344f4` (Ollie) / `#690ffa` |
| `primary-accent` | `#a29ea9` / `#e9e7ff` |
| `primary-alt` | `#dec9ff` / `#ffffff` |
| `secondary` | `#545473` / `#757575` |
| `border-light` | `#e3e3f0` |
| `border-dark` | `#4e4e60` |

> Caveat: the live preset list mixes WordPress core defaults, Ollie's parent presets and the
> child's own — take only the brand set we need.

### Fonts

| Slug | Family |
|---|---|
| `primary` | "owners", sans-serif |
| `display` | "Gamuth Display", serif |
| `newsreader` | Newsreader, serif |
| `wittgenstein` | Wittgenstein, serif |

"owners" and "Gamuth Display" are commercial fonts — need open substitutes or bundled OFL fonts.

### Type scale (fluid clamps)

- `x-small` ~ 0.825–0.95rem
- `small` ~ 0.9–1.05rem
- `base` ~ 1.2–1.3rem
- `medium` ~ 1.2–1.65rem
- `large` ~ 1.5–2.75rem
- `x-large` ~ 1.875–3.5rem
- `xx-large` ~ 2.25–4.3875rem

### Spacing

Clamp scale `small` → `xxxx-large`: 0.5rem → 13rem
(0.5rem, 1.5rem, 2–3rem, 3–5rem, 4–7rem, 5–9rem, 6–13rem at the extremes).

---

## 4. How this maps onto the Ipsum child

Child `theme.json` merges with Ipsum's by slug: **same slug = override, new slug = append**.
Ipsum's styles all reference its own slugs (`base`, `contrast`, `accent-1/3/5/6`,
`small`–`xx-large`, `20`–`80`), so the plan is:

1. **Re-point Ipsum's semantic slugs to theankler values** — inherited Ipsum patterns adopt the new look instantly.
2. **Add theankler's brand accents as extra slugs** (`orange`, `red`, `purple`, `eggplant`, `yellow`, `aqua`, `olive`, `lilac`) for later patterns.
3. **Add theankler's fonts** under their own slugs and override root/heading font in child `styles`.

Note: Ipsum's parent palette uses translucent ink hexes (`#0a0a0abf`, `#0a0a0a33`) so text
tints its background. Overriding with opaque values is fine for a news site look; the tinting
effect is lost.

Conventions to keep following (from parent `DESIGN.md` / `AGENTS.md`):

- Presets over literals (`var:preset|color|...`, `var:preset|spacing|...`); `theme.json` first.
- Do not edit files in `../ipsum/`; override through child `theme.json`, child templates/parts, or child patterns that replace parent patterns.
- Text domain: `learn-wordpress-theme` for new strings; keep `ipsum` for strings inherited from overridden parent patterns.
- Patterns: `hidden-` prefix for template-only patterns, i18n every visible string, build image URLs with `get_parent_theme_file_uri()`, strip editor-only attributes (`queryId`, `theme`/`area`, `patternName`), never reindent Gutenberg block markup.
- Placeholder content over the live site's copyrighted text/images: same layout and feel, block-native, not pixel-perfect.

---

## 5. Build roadmap (one reviewable chunk at a time)

1. **`theme.json` — colors only:** override the six Ipsum slugs + add brand slugs (mapping below). **Done.**
2. **`theme.json` — typography:** bundle three OFL font families in `assets/fonts/`, add `primary` / `display` / `wittgenstein` font presets, root body + heading styles. Type sizes stay Ipsum's (closest to theankler's), no `fontSizes` overrides. **Done.**
3. **`theme.json` — spacing/layout:** set `contentSize` 1100px / `wideSize` 1350px (theankler's container); spacing presets and root padding stay Ipsum's. **Done.**
4. **`readme.txt` cleanup** (Requires PHP 7.4, description, credits) + **`AGENTS.md` build-approach update**.
5. **Header/footer parts + patterns**, then the **front-page template** and its section patterns, then archive/single/search templates.
6. **Extras (Phase 6):** post formats, podcast cards, subscribe/login page looks, paywall-look stub.

---

## 6. Color slug mapping (step 1 — implemented)

| Ipsum slug | Role | Value | Source |
|---|---|---|---|
| `base` | Background | `#ffffff` | custom-white |
| `contrast` | Body text | `#1e1e26` | main |
| `accent-3` | Strongest ink / inverted ground | `#000000` | custom-black |
| `accent-1` | Accent | `#ff490d` | custom-orange |
| `accent-5` | Surface tint | `#f8f7fc` | tertiary |
| `accent-6` | Border | `#e3e3f0` | border-light |
| `orange` | Brand accent | `#ff490d` | custom-orange |
| `red` | Brand accent | `#da1921` | custom-red |
| `purple` | Brand accent | `#be19d7` | custom-purple |
| `eggplant` | Brand dark | `#463c55` | custom-eggplant |
| `yellow` | Sticker color | `#fafa0a` | custom-yellow |
| `aqua` | Sticker color | `#0fe6fa` | custom-aqua |
| `olive` | Sticker color | `#5f7d46` | custom-olive |
| `lilac` | Sticker color | `#690ffa` | custom-lilac |

---

## 7. Decisions and open questions

### Decided

1. **Colors:** re-point Ipsum's six slugs + add eight brand slugs (see section 6).
2. **Fonts:** bundle Google OFL substitutes for the three workhorse families, installed under `assets/fonts/<slug>/<slug>-var-normal.woff2` and `-var-italic.woff2`:

   | Child preset slug | Planned name | Bundled family | theankler.com font | Variable `wght` |
   |---|---|---|---|---|
   | `primary` | "Instrument Sans" | Instrument Sans | owners | 400–700 (normal + italic) |
   | `display` | "Fraunces" | Fraunces | Gamuth Display | 100–900 (normal + italic) |
   | `wittgenstein` | "Wittgenstein" | Wittgenstein | Wittgenstein (exact) | 400–900 (normal + italic) |

   `newsreader` is skipped for now (declared on theankler.com but barely used and not loaded there; it is also on Google Fonts if needed later).

   **Merge gotcha:** WordPress replaces (does not slug-merge) `settings.typography.fontFamilies` when a child declares it. So the child `theme.json` re-appends Ipsum's seven families (`manrope`, `inter`, `archivo`, `besley`, `stix-two-text`, `jetbrains-mono`, `archivo-condensed`) after our three. The same applies to `settings.color.palette` — the child palette lists all six Ipsum slugs itself before the brand extras.
3. **Font sizes:** keep Ipsum's scale (`small`, `medium`, `large`, `x-large`, `xx-large`) — closest match to theankler's values — instead of copying theankler's clamp values. No `fontSizes` overrides.
4. **Type roles (implemented in child `theme.json` styles):**
   - body: Wittgenstein, weight 400, `medium` size, line-height 1.45, letter-spacing -0.25px
   - `heading` (h1–h6): Fraunces (`display`), weight 800, line-height 1.25; per-level sizes/tracking inherited from Ipsum
   - `h6`: Instrument Sans (`primary`), weight 600, letter-spacing 0.5px, `small` size inherited
5. **Meta voice → Instrument Sans:** all 29 Manrope assignments in Ipsum's `theme.json` are overridden in child `styles.blocks` to `var(--wp--preset--font-family--primary)` — 23 direct blocks (`core/accordion-heading`, `core/button`, `core/comment-author-name`, `core/comment-date`, `core/comment-edit-link`, `core/comment-reply-link`, `core/comments-pagination`, `core/comments-title`, `core/navigation`, `core/post-author-name`, `core/post-comments-link`, `core/post-date`, `core/post-navigation-link`, `core/post-terms`, `core/post-time-to-read`, `core/query-no-results`, `core/query-pagination`, `core/query-title`, `core/read-more`, `core/search`, `core/site-tagline`, `core/site-title`, `core/tab-list`), 4 nested labels/cites (`core/post-comments-form` label, `core/quote` cite, `core/pullquote` cite, `jetpack/contact-form` label), and 2 copied CSS strings (`core/details` summary, `core/list` marker).

   **Leftovers to sort out later (not reachable via child `theme.json`):**
   - Parent `style.css` / `style.min.css`: `.wp-block-table thead th { font-family: var(--wp--preset--font-family--manrope); }` → override in child `style.css` later.
   - Parent pattern markup: 28 inline `"fontFamily":"manrope"` attributes (mostly `events-list.php`, plus `footer-subscribe`, sidebar/overlay/single patterns) → handle when we replace/override those patterns with child versions.
6. **Layout widths:** `settings.layout` = `contentSize` `1100px`, `wideSize` `1350px` (theankler's container). Spacing presets (`20`–`80`), root padding (spacing `40` left/right) and font sizes stay as Ipsum's. Inherited Ipsum single/page templates now render body text too wide; our own single/page templates must constrain post content to a ~640px reading column inside the 1100px container.

### Open

1. **Style variations:** suppress Ipsum's built-in style variations (Blue Hour, Evening, etc.) in the Site Editor so nobody accidentally overwrites the theankler palette? (Can be a later decision.)
2. **OFL license files + credits:** add `OFL.txt` to each font folder and credit the fonts in `readme.txt` when we touch that file.

---

## 8. Status log

- `style.css` — header + explanatory comment block only (no CSS rules yet). Done.
- `functions.php` — child style enqueue hooked at priority 20, depends on `ipsum-style`, `wp_style_add_data(..., 'path', ...)`. Done.
- `AGENTS.md` — pointer to parent docs + build approach (now links here). Done.
- `theme.json` — step 1 colors done: six Ipsum slugs re-pointed to theankler values + brand slugs added (`orange`, `red`, `purple`, `eggplant`, `yellow`, `aqua`, `olive`, `lilac`).
- `assets/fonts/` — three families bundled (`instrument-sans`, `fraunces`, `wittgenstein`), each normal + italic variable woff2. Verified valid WOFF2 headers, internal normal/italic names and shipped via `@font-face`.
- `theme.json` — step 2 typography done: font presets `primary` (Instrument Sans), `display` (Fraunces), `wittgenstein` (Wittgenstein); body = Wittgenstein 400, medium, line-height 1.45, letter-spacing -0.25px; heading = Fraunces 800, line-height 1.25; h6 = Instrument Sans 600, letter-spacing 0.5px. Ipsum font sizes kept unchanged. Verified live on `http://the-ankler.local/`.
- `theme.json` — meta voice override done: `styles.blocks` (29 blocks) re-point Manrope → `primary`; Ipsum's seven font families re-appended to `fontFamilies` (WP replaces the list instead of slug-merging). Verified live: only remaining Manrope rules are the parent stylesheet table-header rule and the `.has-manrope-font-family` class used by 28 parent pattern markup spots (both deferred).
- `theme.json` — step 3 layout done: `settings.layout` set to `contentSize` `1100px` / `wideSize` `1350px`. Spacing presets (`20`–`80`), root padding (spacing `40`) and font sizes stay Ipsum's (child declares no `settings.spacing`). Verified live: `--wp--style--global--content-size: 1100px;`, `--wp--style--global--wide-size: 1350px;`, spacing presets and root padding still emitted. Known consequence: inherited single/page templates render body text too wide until our own single/page templates add a ~640px reading column. **Next up: header/footer parts + patterns, then the front-page template.**
- `readme.txt` — still template defaults (`Requires PHP: 5.7`, empty version). Pending.
