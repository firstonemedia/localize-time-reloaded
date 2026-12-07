=== Localize Time Reloaded ===
Tags: timezone, local time, shortcode, events, accessibility
Requires at least: 6.5
Requires PHP: 8.1
Stable tag: 1.0.0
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

Use absolute dates, preferably YYYY-MM-DD HH:MM, rather than relative expressions on cached pages. Ambiguous daylight-saving times should include an explicit UTC offset.

== Changelog ==

= 1.0.0 =
* Initial independent release. Modern timezone APIs, safe output, dependency-free JavaScript, semantic markup, formatting options and dynamic content support.

== Credits ==

Based on Localize Time by JB Christy, Copyright 2014 JB Christy (https://github.com/JBChristy/localize-time). Modified and rewritten in 2026. Both the original and this successor are licensed under GPL version 2. See LICENSE.txt.
