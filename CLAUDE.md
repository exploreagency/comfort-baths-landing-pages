# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## What this is

A WordPress theme (built on the Underscores `_s` starter) that renders Comfort Baths landing pages. `README.md` is the stock `_s` readme. Most of what it says about Sass and the `compile:*` npm scripts does not apply here. Styling is done with Tailwind, and JS is bundled by `@wordpress/scripts`.

The theme depends on plugins that are not in this repo: **ACF Pro** (flexible content and options pages), **Contact Form 7**, and the CF7-to-Zapier/webhook plugin that provides the `ctz_get_data_from_contact_form` filter. ACF field groups are stored in the WordPress database. There is no `acf-json/` directory, so you can only learn field names by reading the templates.

## Commands

```sh
npm install
npm run build        # default: JS + minified Tailwind CSS into build/
npm run build:css    # Tailwind only -> build/style.min.css
npm run start        # wp-scripts watch for JS
npm run lint:js      # lints js/*.js only (legacy _s files, not src/js)
```

`npm run watch:css` writes to `./style.css`, not to `build/style.min.css`. That would overwrite the theme header stylesheet, and the theme does not enqueue that file anyway. To work on CSS, use `npx tailwindcss -i ./src/css/tailwind.css -o ./build/style.min.css --watch`.

**`build/` is committed and is what the site serves.** After any change to `src/` or to Tailwind classes in a PHP template, run `npm run build` and commit `build/` together with the source. Don't run `npm run build:js` by itself: `wp-scripts build` empties `build/` first, which deletes `build/style.min.css`. Tailwind scans `./**/*.php` for class names, so a new utility class in a template only shows up after a CSS rebuild.

There are no tests. The Composer scripts (`lint:wpcs`, `lint:php`) need `composer install` first, and `vendor/` is not present.

## Architecture

- **`page.php` is the landing page.** It is a single file of about 2,000 lines. It runs one ACF flexible-content loop, `while ( have_rows( 'page_content' ) )`, with an `if/elseif ( get_row_layout() == '...' )` branch for each section layout: `page_hero`, `page_subhero` (which has its own nested `subhero_content` flexible field), `article`, `value_props_short`, `text_block_with_image`, `text_block_with_embed`, `services_grid`, `process_grid_with_image_slider`, `benefits_grid`, `testimonials_carousel`, `awards_ticker`, `featured_services_grid`, `inspiration_grid`, `locations_grid`. Each branch reads its own data with `get_sub_field()` and outputs markup inline. To add a section, add a new `elseif` branch here and create the matching layout in ACF. The announcement bar and the page header also live at the top of `page.php`, not in `header.php`.
- **Global settings** (logos, phone number, estimate link, footer content, socials, legal links) come from the ACF options page through `get_field( '...', 'options' )`, used in `page.php` and `footer.php`.
- **Forms** are CF7 shortcodes stored in an ACF field and printed with `do_shortcode()` in the hero. Server-side form behavior is in the "CUSTOM FILTERS" section at the bottom of `functions.php`: ZIP code validation for the field named `zipcode`, CF7 autop turned off, and acceptance fields `request-appointment` and `financing` converted to `'true'`/`'false'` strings for the webhook payload.
- **JS** entry point is `src/js/main.js`, set in `webpack.config.js`. It imports:
  - `frontend.js`: Alpine.js, which registers the `servicesAccordion` store/data and sets `window.Alpine`
  - `embla-carousel.js`: the testimonials carousel, bound to the `.testimonials`, `.testimonials__viewport`, and `.testimonials__button--prev/next` classes
  - `scroller.js`: the before/after image slider. It sets the `--position` CSS variable on `.wrapper` from `.slider`.
  - `tracking.js`: lead tracking (spec in `docs/tracking.md`, minus the `market`/`service` page fields). It stores ad/CDM URL parameters in 30-day cookies and fills the matching CF7 hidden inputs (`form.wpcf7-form input[name="..."]`) in the browser, so page caching is safe. The field list is in `comfort_baths_lps_tracking_fields()` in `inc/integrations/tracking.php`, which passes it to the script as `window.comfortBathsLpsTracking`. That file also adds the `[hidden ...]` tags to the default template for new CF7 forms.

  All of these find their elements by class name in the `page.php` markup, so changing a class in the template can break its script.
- **CSS** source is `src/css/tailwind.css`. It contains the theme header comment, the Barlow `@font-face` rules (fonts are in `src/fonts/`, referenced as `../src/fonts/` relative to `build/`), and custom component and layer rules. Theme colors (`primary`, `secondary`, `red`, `gray`), the font-size scale, and the `marquee` animation are defined in `tailwind.config.js`. `functions.php` also enqueues jQuery UI datepicker and `src/css/jquery-datepicker.css`.

## Conventions

- Template markup puts Tailwind classes inside multi-line `class="..."` attributes and groups them in square brackets, for example `class="[ relative w-full ] [ lg:flex ]"`. The brackets are only for readability, and Tailwind ignores them. Follow this style in new markup.
- Function prefix is `comfort_baths_lps_`, and the text domain is `comfort-baths-lps`. The custom filters at the end of `functions.php` don't use the prefix.
