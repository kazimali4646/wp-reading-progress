# WP Reading Progress

Shows a thin progress bar at the top of single posts and an estimated reading time ("4 min read").

## Features

- Progress bar that tracks the post body, not the whole page
- Reading time that counts images as well as words
- `[reading_time]` shortcode
- Uses `requestAnimationFrame` and `transform`, so scrolling stays smooth
- Accessible `role="progressbar"` with live `aria-valuenow`
- Sits under the admin bar when you're logged in

## Install

1. Copy to `wp-content/plugins/wp-reading-progress`
2. Activate **WP Reading Progress**

Your theme needs to call `wp_body_open()`, which most themes released since 2019 do.

## Customise

```css
:root {
  --wprp-color: #e11d48;
  --wprp-height: 3px;
}
```

```php
// Slower readers
add_filter( 'wprp_words_per_minute', fn() => 180 );

// Turn off the automatic "x min read" line
add_filter( 'wprp_auto_insert_time', '__return_false' );

// Track a different content wrapper
add_filter( 'wprp_content_selector', fn() => '.my-article-body' );
```

## Requirements

- Requires: WordPress 5.6+, PHP 7.4+
- Tested up to: WordPress 6.2

## License

GPL-2.0-or-later
