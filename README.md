# BWE Elementor Widgets

Custom Elementor widgets. PHP defines each widget and its settings; React adds front-end behaviour where a widget needs it.

## First-time setup

```bash
npm install        # JavaScript tools
npm run build      # build all widgets
composer install   # optional: WordPress coding standards for PHP
```

Needs Node 22.22+ (Node 24 or 26 also work).

## Daily work

| Command | What it does |
|---|---|
| `npm run new-widget -- "Pricing Table"` | New PHP widget |
| `npm run new-widget -- "Price Slider" --react` | New widget with React |
| `npm start` | Rebuild on every save (reload the browser to see it) |
| `npm run playground` | Disposable WordPress + Elementor at http://127.0.0.1:9400 |
| `npm test` | Unit tests |
| `npm run test:e2e` | Browser check (while the playground runs; uses Edge) |
| `npm run lint` | Check JavaScript, CSS and PHP |
| `npm run format` | Auto-format JavaScript |
| `npm run plugin-zip` | Installable zip |

**After adding a widget, restart `npm start`** so it picks up the new folder.

## Two places to test

- **Playground** (`npm run playground`): needs internet, takes a minute or two to start, and is wiped when stopped. Log in with `admin` / `password`. The demo page at `/?pagename=bweew-demo` shows every widget that existed at start-up.
- **Your Local site**: install and activate Elementor, then activate this plugin.

## Layout

```
elementor-widget.php     plugin header
includes/                loader and shared widget base class
widgets/<slug>/          one folder per widget
  widget.php             Elementor settings and HTML
  index.js               build entry
  style.scss             styles
  Component.jsx          React widgets only
src/shared/              JavaScript shared between widgets
tools/                   generator, test site, PHP check
build/                   generated, never edit
```

A folder in `widgets/` is registered automatically. The folder `price-slider` must define the class `BWE\ElementorWidget\Widgets\Price_Slider`.

## How React widgets work

1. `render()` calls `$this->render_react_root( $props, $fallback )`.
2. The fallback is plain HTML that visitors and search engines receive first. Put the important text there.
3. `mountWidget( '<slug>', Component )` replaces it with your component, on the live page and in the editor preview.

Rules:

- Props are visible in the page source. Never pass secrets.
- Sanitize in PHP anything you inject as HTML.
- React comes from WordPress (`@wordpress/element`), so it is not bundled into your files.
- The Elementor settings panel is defined in PHP; React runs only in the widget output.
- Return `true` from `uses_script()`, or the script is not loaded.

## BWE Home widgets

`widgets/home-*` are the home page sections (12 widgets). They need the Best Web Expert Gutenberg Widget plugin, which draws them and supplies the styles, so they have no `index.js` or `style.scss` and need no build.

- `template.html`: the section's starting content as block markup. `{{home}}` becomes the site address.
- `widget.php`: `content()` (text, links, switches), `repeaters()` (cards and rows) and `style_parts()` (one Style panel per visible part).
- `includes/class-home-section.php`: shared code. Only settings that differ from the template are applied.
- `includes/class-home-content.php`: gives an Elementor page that uses these widgets the home page's styles, scripts and full-width layout.

They are a copy: editing the Gutenberg home page does not change them.

An ordinary Elementor container holds them with no setup: `assets/css/home-container.css` removes its default padding, gap and wrapping (settings you make on a container still win).

### Style and animation controls

- `includes/trait-style-controls.php`: panel types (`section`, `text`, `box`, `button`, `grid`, `image`, `highlight`, `underline`, `icon`). To add a panel, add `array( id, label, type, selector )` to `style_parts()`. The rules carry id-level weight and `!important` because the site CSS does too.
- `includes/trait-animation-controls.php` and `assets/js/home-widgets.js`: the "Animation (GSAP)" panel. "Website default" adds nothing to the page. The hero has its own panel that feeds the site's hero script.
- Section anchor ids (`#pricing`, `#work` …) are not editable: the site CSS styles sections by them.

### Section widgets for other pages

`widgets/section-*` are the designs the rest of the site uses: section heading, text and table, article guide, text and picture, large picture, screenshot tour, price list, contact form, portfolio grid, checklist guide, about a person. They work like the home widgets. `band()` returns the wrapper classes the design's original page printed around it. Any folder with a `template.html` is treated as a section widget.

### Editor notes

Elementor's preview replaces the page content, so `Home_Content::wrap_preview()` puts the site's wrappers back. Sliders, video thumbnails and the screenshot tour need their own handling in the preview, because the site starts them only when a live page loads.

### SEO, translation and shop products

- `includes/trait-seo.php`: adds picture width, height, smaller sizes and lazy loading (not on the first section), link "nofollow", and a heading level panel where a widget has none.
- `includes/class-faq-schema.php`: one FAQPage per page from the FAQ widgets ("Search engines" panel), without repeated questions.
- `includes/class-translation.php`: panel words come from `languages/` (`python tools/make-pot.py` rebuilds the .pot). On save, unchanged widget text is stored too, so translation plugins can see it, and WPML is told which settings are text. Pages saved this way no longer follow later changes to the widget's sample text.
- `includes/trait-product-source.php`: Product Cards and Product Card can be filled from WooCommerce.
- `includes/class-widget-help.php`: the note at the top of each panel.
- In heading fields, `*words*` highlights words.
- Do not copy a source page's schema marker (such as `bwe-ml-schema`) into a widget's `band()`: the site would output that page's structured data.

### BWE Hero (the only hero)

`widgets/hero-designs` (shown as "BWE Hero") has five designs that share their text and buttons. "Glow" is the home page hero: `home.html` holds its block, `build_blocks()` writes the settings into it, and `Home_Content` treats the widget as a section only in that design. The other four are printed by the widget with `style.scss` (needs `npm run build`) in Inter and Noto Sans Bengali. Header behaviour is in `Home_Content` (`hero_takes_header`). It replaced the old Hero, Home Hero and Page Hero widgets.

### Widgets with several designs

- `includes/class-design-section.php`: one widget, several designs of the same kind of content. Each design is a markup file in the widget folder; shared heading fields and one card or step list carry over. Used by `home-services` ("BWE Cards": service, link, feature) and `home-process` ("BWE Steps": row, checklist). These replaced home-who, home-why-us and section-hire-guide.
- "BWE Text Section" (`section-text`) also replaces the old Section Heading: empty text and note print the heading alone.
- "BWE Testimonials" (`home-testimonials`): `video` is the site's section (the original). `list` (large name list with preview), `gallery` (frameless videos, black and white until hover) and `focus` (one centered customer) are minimal designs printed by the widget with `assets/css/testimonials.css`; `assets/js/testimonials.js` plays videos in place and switches customers. Quotes, stars and sources start empty, and no Review schema is added.
