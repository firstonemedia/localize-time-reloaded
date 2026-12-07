=== Localize Time Reloaded ===
Contributors: cybertrash
Tags: timezone, local time, shortcode, events, accessibility
Requires at least: 6.5
Tested up to: 7.1
Requires PHP: 8.1
Stable tag: 1.1.2
License: GPL-2.0-only
License URI: https://www.gnu.org/licenses/old-licenses/gpl-2.0.html

Display event dates in their original timezone and automatically show the visitor's local time.

== Description ==

Localize Time Reloaded is an independent, modern successor to JB Christy's Localize Time (2014). It preserves the original shortcode and CSS classes while using native browser timezone formatting, modern WordPress APIs and semantic HTML. The original time remains visible without JavaScript. No visitor data is sent to external services.

== Installation ==

Deactivate the original Localize Time plugin before activating this successor. Upload the ZIP through Plugins > Add New Plugin > Upload Plugin and activate it. Existing [localize_time] shortcodes do not require editing.

== Usage ==

`[localize_time tz="Africa/Johannesburg"]2027-04-01 12:00[/localize_time]`

Attributes:

* tz: Source timezone; defaults to the WordPress site timezone. Prefer IANA identifiers such as Africa/Johannesburg.
* fmt: Original-time PHP date format, or orig to retain the input text with timezone information. Defaults to site date and time formats plus timezone.
* before_local and after_local: Text around the localized value; defaults to parentheses. Plain text only.
* local_format: legacy (default), short, medium, long or full. Browser language controls localized formatting.
* show_same: yes to show both times even when the offsets match; defaults to no.
* end: Optional full end date and time in the source timezone, for date ranges.
* hour_cycle: auto (default), 12, or 24 for the visitor-local clock. Use fmt to control the original clock.
* countdown: yes to display a live countdown to the start, or no (default).

`[localize_time tz="Africa/Johannesburg" end="2027-04-01 14:00" hour_cycle="24" countdown="yes"]2027-04-01 12:00[/localize_time]`

For a visual editor, add the Localize Time Gutenberg block or the Localize Time Elementor widget. Alternatively, visit Tools > Localize Time to generate a shortcode. Elementor is optional and not required to use the plugin.

Use absolute dates, preferably YYYY-MM-DD HH:MM, rather than relative expressions on cached pages. Ambiguous daylight-saving times should include an explicit UTC offset.

== Frequently Asked Questions ==

= Does the plugin require Elementor? =

No. Use the shortcode, Gutenberg block, or shortcode generator without Elementor.

= Does the plugin use cookies or external services? =

No. The visitor's browser formats the supplied timestamp locally. No visitor data is transmitted by the plugin.

= What happens when JavaScript is disabled? =

The original event date and time remain visible. The local conversion and countdown require JavaScript.

= Where can I report a problem? =

Report issues at https://github.com/firstonemedia/localize-time-reloaded/issues or use the WordPress.org support forum.

== Changelog ==

= 1.1.2 =
* Added WordPress.org contributor and tested-version metadata and FAQ.

= 1.1.1 =
* Updated maintainer attribution to The Tim Doyle.

= 1.1.0 =
* Added a Gutenberg block, Elementor widget and visual shortcode generator.
* Added optional ranges, 12/24-hour local clock preferences and live countdowns.

= 1.0.0 =
* Initial independent release. Modern timezone APIs, safe output, dependency-free JavaScript, semantic markup, formatting options and dynamic content support.

== Credits ==

Maintained by The Tim Doyle. Based on Localize Time by JB Christy, Copyright 2014 JB Christy (https://github.com/JBChristy/localize-time). Modified and rewritten in 2026. Both the original and this successor are licensed under GPL version 2. See LICENSE.txt.
