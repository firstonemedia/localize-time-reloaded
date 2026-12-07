<?php
/**
 * Plugin Name: Localize Time Reloaded
 * Description: Display an event time in its original timezone and the visitor's local time.
 * Version: 1.1.0
 * Author: First One Media
 * Plugin URI: https://github.com/firstonemedia/localize-time-reloaded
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
	wp_enqueue_script( 'localize-time-reloaded', plugins_url( 'assets/localize-time.js', __FILE__ ), array(), '1.1.0', array( 'in_footer' => true, 'strategy' => 'defer' ) );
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
		'end'          => '',
		'hour_cycle'   => 'auto',
		'countdown'    => 'no',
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
	$hour_cycle = in_array( $atts['hour_cycle'], array( '12', '24' ), true ) ? $atts['hour_cycle'] : 'auto';
	$iso = $time->format( DATE_ATOM );
	$original = sprintf( '<time class="localize_time_orig" datetime="%s">%s</time>', esc_attr( $iso ), esc_html( $label ) );
	$end_data = '';
	if ( '' !== trim( $atts['end'] ) ) {
		try {
			$end = new DateTimeImmutable( $atts['end'], $zone );
			$errors = DateTimeImmutable::getLastErrors();
			if ( $end < $time || ( false !== $errors && ( $errors['warning_count'] || $errors['error_count'] ) ) ) {
				throw new InvalidArgumentException();
			}
			$end_label = 'orig' === $atts['fmt'] ? $atts['end'] . ' ' . $end->getTimezone()->getName() : wp_date( $atts['fmt'], $end->getTimestamp(), $end->getTimezone() );
			$original .= ' – ' . sprintf( '<time class="localize_time_orig" datetime="%s">%s</time>', esc_attr( $end->format( DATE_ATOM ) ), esc_html( $end_label ) );
			$end_data = sprintf( ' data-end="%s" data-end-offset="%s"', esc_attr( (string) $end->getTimestamp() ), esc_attr( (string) ( -$end->getOffset() / 60 ) ) );
		} catch ( Exception $e ) {
			// Preserve the original input if the range is invalid; never invent an end time.
			return esc_html( $input . ' – ' . $atts['end'] );
		}
	}
	$localized = sprintf(
		'<%1$s class="localize_time_local" %2$s data-timestamp="%3$s" data-offset="%4$s" data-before="%5$s" data-after="%6$s" data-format="%7$s" data-show-same="%8$s" data-hour-cycle="%9$s"%10$s hidden></%1$s>',
		$end_data ? 'span' : 'time', $end_data ? '' : 'datetime="' . esc_attr( $iso ) . '"', esc_attr( (string) $time->getTimestamp() ),
		esc_attr( (string) ( -$time->getOffset() / 60 ) ), esc_attr( $atts['before_local'] ), esc_attr( $atts['after_local'] ),
		esc_attr( $format ), esc_attr( 'yes' === strtolower( $atts['show_same'] ) ? 'yes' : 'no' ), esc_attr( $hour_cycle ), $end_data
	);
	$countdown = 'yes' === strtolower( $atts['countdown'] ) ? sprintf( '<span class="ltr-countdown" data-countdown="%s" data-ended="%s" hidden></span>', esc_attr( (string) $time->getTimestamp() ), esc_attr__( 'Event time reached', 'localize-time-reloaded' ) ) : '';
	return $original . $localized . $countdown;
}

function ltr_register_shortcode(): void {
	add_shortcode( 'localize_time', 'ltr_shortcode' );
}
add_action( 'init', 'ltr_register_shortcode' );

require_once __DIR__ . '/includes/editors.php';
