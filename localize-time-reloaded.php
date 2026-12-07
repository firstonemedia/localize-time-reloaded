<?php
/**
 * Plugin Name: Localize Time Reloaded
 * Description: Display an event time in its original timezone and the visitor's local time.
 * Version: 1.0.0
 * Requires at least: 6.5
 * Requires PHP: 8.1
 * License: GPL-2.0-only
 * License URI: https://www.gnu.org/licenses/old-licenses/gpl-2.0.html
 * Text Domain: localize-time-reloaded
 *
 * Based on Localize Time by JB Christy, Copyright 2014 JB Christy.
 * Rewritten 2026 to use modern WordPress and browser APIs.
 * Distributed under GNU GPL version 2; see LICENSE.txt.
 */

defined( 'ABSPATH' ) || exit;

/** Load a small dependency-free script, including on dynamically rendered pages. */
function ltr_enqueue_script(): void {
	wp_enqueue_script( 'localize-time-reloaded', plugins_url( 'assets/localize-time.js', __FILE__ ), array(), '1.0.0', array( 'in_footer' => true, 'strategy' => 'defer' ) );
}
add_action( 'wp_enqueue_scripts', 'ltr_enqueue_script' );

/** Render a timezone-aware event time with a readable no-JavaScript fallback. */
function ltr_shortcode( $atts, $content = null ): string {
	$atts = shortcode_atts( array(
		'tz'           => '',
		'fmt'          => get_option( 'date_format' ) . ' ' . get_option( 'time_format' ) . ' T',
		'before_local' => ' (',
		'after_local'  => ')',
		'local_format' => 'legacy',
		'show_same'    => 'no',
	), $atts, 'localize_time' );
	$input = trim( html_entity_decode( wp_strip_all_tags( (string) $content ), ENT_QUOTES | ENT_HTML5, 'UTF-8' ) );
	if ( '' === $input ) {
		return '';
	}
	try {
		$zone = '' === trim( $atts['tz'] ) ? wp_timezone() : new DateTimeZone( trim( $atts['tz'] ) );
		$time = new DateTimeImmutable( $input, $zone );
		$errors = DateTimeImmutable::getLastErrors();
		if ( false !== $errors && ( $errors['warning_count'] || $errors['error_count'] ) ) {
			return esc_html( $input );
		}
	} catch ( Exception $e ) {
		return esc_html( $input );
	}
	if ( 'orig' === $atts['fmt'] ) {
		$label = $input;
		$zone_name = $time->getTimezone()->getName();
		if ( ! str_contains( $label, $zone_name ) ) {
			$label .= ' ' . $zone_name;
		}
	} else {
		$label = wp_date( $atts['fmt'], $time->getTimestamp(), $time->getTimezone() );
	}
	$format = in_array( $atts['local_format'], array( 'legacy', 'short', 'medium', 'long', 'full' ), true ) ? $atts['local_format'] : 'legacy';
	$iso = $time->format( DATE_ATOM );
	return sprintf(
		'<time class="localize_time_orig" datetime="%1$s">%2$s</time><time class="localize_time_local" datetime="%1$s" data-timestamp="%3$s" data-offset="%4$s" data-before="%5$s" data-after="%6$s" data-format="%7$s" data-show-same="%8$s" hidden></time>',
		esc_attr( $iso ), esc_html( $label ), esc_attr( (string) $time->getTimestamp() ),
		esc_attr( (string) ( -$time->getOffset() / 60 ) ), esc_attr( $atts['before_local'] ), esc_attr( $atts['after_local'] ),
		esc_attr( $format ), esc_attr( 'yes' === strtolower( $atts['show_same'] ) ? 'yes' : 'no' )
	);
}

function ltr_register_shortcode(): void {
	add_shortcode( 'localize_time', 'ltr_shortcode' );
}
add_action( 'init', 'ltr_register_shortcode' );
