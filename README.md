# Localize Time Reloaded

A GPLv2 successor to JB Christy's Localize Time, maintained by The Tim Doyle. See `readme.txt` for shortcode usage and distribution documentation.

## Development

The PHP entry point registers the shortcode and renders the original time with an absolute timestamp. `assets/localize-time.js` converts the timestamp in the browser, so cached HTML can serve visitors in every timezone. The Gutenberg block, optional Elementor widget and shortcode generator share the same settings and PHP rendering engine. No dependencies or build process are required.

## Testing

Run `php -l localize-time-reloaded.php` and `node --test tests/browser.test.cjs` before packaging. Test on a staging WordPress site, including an Elementor shortcode widget, with JavaScript disabled and with different browser timezones. Do not activate both the original and replacement together.

## Publishing

Create a public GitHub repository, commit the source, create a release tag and attach an installable ZIP. Submit the plugin separately to WordPress.org only after testing and completing the contributor metadata. Keep the public source, license and WordPress.org SVN release synchronized.
