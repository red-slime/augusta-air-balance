# Augusta Air Balance Company LLC

Developer reference for the custom WordPress block theme. Last updated May 2026.

---

## Stack

| Layer | Technology | Version / Notes |
|---|---|---|
| CMS | WordPress | 6.7+ — Full Site Editing (FSE) block theme |
| Theme | Custom block theme | `augusta-air` — no parent theme |
| Local dev | Local by Flywheel | Site URL: `http://augusta-air-balance-company-llc.local` |
| CSS preprocessor | Dart Sass | `^1.86` — via npm |
| Dev server | BrowserSync | `^3.0` — proxies Local's built-in server |
| Task runner | concurrently | Runs Sass watch + BrowserSync in parallel |
| CSS post-processor | PostCSS + Autoprefixer | `^8.5` / `^10.5` — vendor prefixes injected at build time |
| Audit | Lighthouse CLI | `^13.3` — audits local URL via headless Chrome |
| Node | Node.js | `v24.13.0` |
| npm | npm | `11.6.2` |

---

## Local Development Setup

The site runs inside **Local by Flywheel**. Open Local, start the *Augusta Air Balance Company LLC* site, then work out of:

```
app/public/wp-content/themes/augusta-air/
```

All npm commands must be run from that theme directory.

```bash
cd path/to/app/public/wp-content/themes/augusta-air
npm install
```

---

## npm Scripts

| Command | What it does |
|---|---|
| `npm run dev` | Starts Sass in watch mode + BrowserSync simultaneously. Use this while developing. |
| `npm run build` | Compiles SCSS to minified `style.css`, then runs PostCSS/Autoprefixer over it in-place. Run before committing or deploying. |
| `npm run sass:watch` | Sass watch only (expanded output + source map). Called internally by `dev`. |
| `npm run bs` | BrowserSync only. Called internally by `dev`. |
| `npm run audit` | Runs a Lighthouse audit against the local URL and writes `lighthouse-report.json` and `lighthouse-report.html` to the theme directory. |

> BrowserSync proxies `http://augusta-air-balance-company-llc.local` and watches `style.css`, `theme.json`, all template/part HTML files, and all PHP files. Changes reload the browser automatically.

---

## SCSS Architecture

All source files live in `scss/`. The entry point is `scss/style.scss`, which compiles to `style.css` in the theme root. Never edit `style.css` directly.

### File map

| File | Purpose |
|---|---|
| `scss/style.scss` | Entry point. Controls compiled output order via `@use` sequence. Contains all component/layout styles inside `@layer theme`. |
| `scss/_variables.scss` | Design tokens: colors, font weights, spacing scale, breakpoints. |
| `scss/_layers.scss` | Declares the cascade layer order: `@layer wordpress, base, theme;` — this line must compile before any layer content, which is why it's `@use`d first. |
| `scss/_reset.scss` | Box-sizing, margin/padding reset, `focus-visible` styles — compiled inside `@layer base`. |
| `scss/_base.scss` | Global element defaults (font smoothing, transitions on `a` and buttons) — compiled inside `@layer base`. |
| `scss/_wp-overrides.scss` | Unlayered `!important` rules that override WordPress's own `!important` margin rules on headings inside constrained layouts. |

### CSS Cascade Layers

The theme uses **CSS Cascade Layers** to control style priority without specificity hacks:

```css
@layer wordpress, base, theme;
/*  lowest priority ──────────────── highest priority  */
```

- **`@layer wordpress`** — WordPress block library styles and `theme.json` global styles are forced into this layer via PHP (see `functions.php`). They lose to everything above.
- **`@layer base`** — the CSS reset and element defaults.
- **`@layer theme`** — all component styles in `style.scss`. Wins over WordPress styles by default.
- **Unlayered** (`_wp-overrides.scss`) — sits outside all layers. Its `!important` declarations beat WordPress's own `!important` rules, which is the only reliable way to override WP's constrained-layout heading margins.

### Variables

Import variables with `@use "variables" as *;` at the top of `style.scss`. Key tokens:

```scss
// Colors
$blue: #060A71;       $yellow: #FCFB06;
$dark-grey: #868686;  $grey: #C9C9C9;
$light-grey: #F7F7F7; $border-grey: #D6D6D6;
$white: #FFFFFF;

// Breakpoints
$bp-sm: 640px;  $bp-md: 768px;  $bp-lg: 1024px;
$bp-xl: 1280px; $bp-2xl: 1440px;
```

---

## PostCSS & Autoprefixer

After Sass compiles `style.css`, `npm run build` pipes it through PostCSS with Autoprefixer, which injects vendor prefixes (`-webkit-`, etc.) based on the configured browserslist. The processed file replaces `style.css` in-place with no source map.

### Config files

| File | Purpose |
|---|---|
| `postcss.config.js` | Registers Autoprefixer as the PostCSS plugin. Read automatically by `postcss-cli`. |
| `package.json → browserslist` | Defines the browser targets Autoprefixer prefixes against. Read automatically by all browserslist-aware tools. |

### Browserslist

```json
"browserslist": [
  "> 0.5%",
  "last 2 major versions",
  "Firefox ESR",
  "not dead"
]
```

Covers browsers with more than 0.5% global usage, the last two major releases of each browser, and Firefox Extended Support Release. Truly dead browsers are excluded. To preview exactly which browsers are targeted, run `npx browserslist` from the theme directory.

### Build pipeline order

```
scss/style.scss  →  [Sass]  →  style.css  →  [PostCSS/Autoprefixer]  →  style.css (final)
```

> Autoprefixer does **not** run during `npm run dev`. Development uses modern browsers that don't require prefixes, so skipping it keeps the watch loop fast. Always run `npm run build` before deploying.

---

## Header Scroll Behavior

When the user scrolls past the top of the page, an `is-scrolled` class is toggled onto two elements: `.header-padding` and `.custom-logo`. The SCSS in `style.scss` transitions the logo width and header padding at that class change.

The script is enqueued from `functions.php` and lives at:

```
assets/js/header-scroll.js
```

```js
(function () {
    const selectors = [".header-padding", ".custom-logo"];

    const elements = selectors.flatMap((sel) =>
        Array.from(document.querySelectorAll(sel))
    );

    if (!elements.length) return;

    function update() {
        const scrolled = window.scrollY > 0;
        elements.forEach((el) => el.classList.toggle("is-scrolled", scrolled));
    }

    window.addEventListener("scroll", update, { passive: true });
    update(); // run once on load in case page is already scrolled
})();
```

The corresponding SCSS (inside `@layer theme`) uses `transition` on the logo and `@media (prefers-reduced-motion: reduce)` guards so the animation is skipped for users who have opted out of motion:

```scss
.custom-logo {
    transition: max-width 0.3s ease;
    @media (prefers-reduced-motion: reduce) {
        &.is-scrolled { max-width: 230px !important; }
    }
}
```

---

## Custom PHP (functions.php)

All custom PHP lives in `functions.php`. Below is a summary of every hook and what it does.

### Asset enqueuing

- `augusta_air_enqueue_styles()` — enqueues the compiled `style.css`. Uses `filemtime()` as the version string so browsers bust the cache on every file change.
- `augusta_air_enqueue_fonts()` — enqueues Montserrat from Google Fonts on the frontend.
- `augusta_air_enqueue_scripts()` — enqueues `header-scroll.js` in the footer with no dependencies.
- `augusta_air_setup()` — calls `add_editor_style()` with both the Google Fonts URL and `style.css` so the block editor canvas mirrors the frontend visuals.
- `augusta_air_enqueue_editor_scripts()` — enqueues the two block editor JS extensions (see below) via the `enqueue_block_editor_assets` hook.

### CSS Cascade Layer wiring

- `augusta_air_layer_wp_styles()` — hooks `style_loader_tag`. Converts the `<link>` tags for `wp-block-library` and `wp-block-library-theme` into `<style>@import url('...') layer(wordpress);</style>`, putting all WP block styles into the lowest-priority cascade layer.
- `augusta_air_layer_global_styles()` — hooks `wp_enqueue_scripts` at priority 999 (after WP's priority 10 enqueue). Wraps `theme.json`'s inline global styles in `@layer wordpress { ... }` so they also lose to `@layer base` and `@layer theme`.

### Block editor extensions

Two custom block editor controls are registered via JavaScript (no JSX/build step — uses `wp.element.createElement` and WordPress globals directly).

#### Mix Blend Mode — `assets/js/editor/mix-blend-mode.js`

Adds a **Mix Blend Mode** SelectControl to the Inspector sidebar for every block. The chosen value is stored as a `mixBlendMode` block attribute and applied to the block's wrapper element in both the editor preview and the frontend via the `render_block` PHP filter (`augusta_air_apply_mix_blend_mode()`). The PHP function validates against an explicit allowlist of all 18 CSS blend mode values before injecting any inline style.

#### Text Shadow — `assets/js/editor/text-shadow.js`

Adds a **Text Shadow** panel to the Inspector sidebar, but only for `core/heading` blocks. Controls: a ColorPicker (with alpha), and three RangeControls for X offset, Y offset, and blur radius. Values are stored as `textShadowX`, `textShadowY`, `textShadowBlur`, and `textShadowColor` block attributes. Applied on the frontend via the `render_block_core/heading` PHP filter (`augusta_air_apply_text_shadow()`). The PHP function sanitizes the color value and rejects any string containing `; < > { }` before injecting inline style.

### SVG media support

- `augusta_air_allow_svg()` — adds `image/svg+xml` to WordPress's allowed upload MIME types.
- `augusta_air_fix_svg_filetype()` — fixes WordPress's MIME sniffing for SVG files, which would otherwise block the upload.
- `augusta_air_svg_media_thumbnails()` — injects a small admin CSS rule so SVG thumbnails display correctly in the media library.

---

## Theme File Structure

```
augusta-air/
├── assets/
│   └── js/
│       ├── header-scroll.js          # Scroll-triggered header class toggle
│       └── editor/
│           ├── mix-blend-mode.js     # Block editor: mix-blend-mode control
│           └── text-shadow.js        # Block editor: text-shadow control (headings only)
├── parts/                            # FSE template parts (header, footer, etc.)
├── patterns/                         # Block patterns (.php)
├── templates/                        # FSE page templates (.html)
├── scss/
│   ├── style.scss                    # Entry point — do not skip @use order
│   ├── _variables.scss
│   ├── _layers.scss
│   ├── _reset.scss
│   ├── _base.scss
│   └── _wp-overrides.scss
├── style.css                         # Compiled output — do not edit directly
├── theme.json                        # Design tokens, layout, typography
├── functions.php
├── postcss.config.js                 # Registers Autoprefixer for PostCSS
├── package.json
└── bs-config.js                      # BrowserSync proxy config
```

---

## Deployment Notes

- Run `npm run build` before deploying. The `dev` script produces an expanded, source-mapped CSS file not suitable for production.
- The `lighthouse-report.*` files generated by `npm run audit` are local only — do not deploy them.
- Best Practices and HTTPS warnings in Lighthouse are artifacts of the Local dev environment and will resolve on a live host with SSL.
- Google Fonts are loaded from an external URL. If the production host requires a CSP, add `fonts.googleapis.com` and `fonts.gstatic.com` to the allowed origins.
