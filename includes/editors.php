<?php
// GPL-2.0-only. Part of Localize Time Reloaded.
defined( 'ABSPATH' ) || exit;

function ltr_editor_fields(): array {
	return array(
		'start' => array( 'label' => __( 'Start date and time', 'localize-time-reloaded' ), 'default' => '', 'placeholder' => '2027-04-01 12:00' ),
		'end' => array( 'label' => __( 'End date and time (optional)', 'localize-time-reloaded' ), 'default' => '', 'placeholder' => '2027-04-01 14:00' ),
		'tz' => array( 'label' => __( 'Source timezone (blank = site timezone)', 'localize-time-reloaded' ), 'default' => '', 'placeholder' => 'Africa/Johannesburg' ),
		'fmt' => array( 'label' => __( 'Original time format (optional)', 'localize-time-reloaded' ), 'default' => '', 'placeholder' => 'j F Y H:i T' ),
		'local_format' => array( 'label' => __( 'Local display format', 'localize-time-reloaded' ), 'default' => 'medium', 'options' => array( 'legacy' => 'Legacy', 'short' => 'Short', 'medium' => 'Medium', 'long' => 'Long', 'full' => 'Full' ) ),
		'hour_cycle' => array( 'label' => __( 'Local clock format', 'localize-time-reloaded' ), 'default' => 'auto', 'options' => array( 'auto' => 'Browser default', '12' => '12-hour', '24' => '24-hour' ) ),
		'show_same' => array( 'label' => __( 'Show local time when offsets match', 'localize-time-reloaded' ), 'default' => 'no', 'options' => array( 'no' => 'No', 'yes' => 'Yes' ) ),
		'countdown' => array( 'label' => __( 'Show countdown to start', 'localize-time-reloaded' ), 'default' => 'no', 'options' => array( 'no' => 'No', 'yes' => 'Yes' ) ),
	);
}

function ltr_render_editor( array $attributes ): string {
	$atts = array();
	foreach ( ltr_editor_fields() as $key => $field ) {
		if ( 'start' !== $key && isset( $attributes[$key] ) && is_string( $attributes[$key] ) && ( 'fmt' !== $key || '' !== $attributes[$key] ) ) {
			$atts[$key] = $attributes[$key];
		}
	}
	return ltr_shortcode( $atts, $attributes['start'] ?? '' );
}

function ltr_register_block(): void {
	$fields = ltr_editor_fields();
	$attributes = array();
	foreach ( $fields as $key => $field ) {
		$attributes[$key] = array( 'type' => 'string', 'default' => $field['default'] );
	}
	wp_register_script( 'ltr-block', plugins_url( '../assets/block.js', __FILE__ ), array( 'wp-blocks', 'wp-element', 'wp-components', 'wp-block-editor', 'wp-i18n' ), '1.1.1', true );
	wp_add_inline_script( 'ltr-block', 'window.ltrFields = ' . wp_json_encode( $fields, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT ) . ';', 'before' );
	register_block_type( 'localize-time-reloaded/local-time', array(
		'api_version' => 3,
		'attributes' => $attributes,
		'editor_script' => 'ltr-block',
		'render_callback' => 'ltr_render_editor',
	) );
}
add_action( 'init', 'ltr_register_block' );

function ltr_register_elementor_widget( $manager ): void {
	require_once __DIR__ . '/elementor-widget.php';
	$manager->register( new LTR_Elementor_Widget() );
}
add_action( 'elementor/widgets/register', 'ltr_register_elementor_widget' );

function ltr_generator_menu(): void {
	add_management_page( __( 'Localize Time', 'localize-time-reloaded' ), __( 'Localize Time', 'localize-time-reloaded' ), 'edit_posts', 'localize-time-reloaded', 'ltr_generator_page' );
}
add_action( 'admin_menu', 'ltr_generator_menu' );

function ltr_generator_assets( string $hook ): void {
	if ( 'tools_page_localize-time-reloaded' === $hook ) {
		wp_enqueue_script( 'ltr-generator', plugins_url( '../assets/generator.js', __FILE__ ), array(), '1.1.1', true );
	}
}
add_action( 'admin_enqueue_scripts', 'ltr_generator_assets' );

function ltr_generator_page(): void {
	if ( ! current_user_can( 'edit_posts' ) ) { return; }
	?>
	<div class="wrap"><h1><?php esc_html_e( 'Localize Time shortcode generator', 'localize-time-reloaded' ); ?></h1>
	<p><?php esc_html_e( 'Enter an absolute date and time. Copy the generated shortcode into any page or post.', 'localize-time-reloaded' ); ?></p>
	<div id="ltr-generator">
	<?php foreach ( ltr_editor_fields() as $key => $field ) : ?>
		<p><label for="ltr-<?php echo esc_attr( $key ); ?>"><?php echo esc_html( $field['label'] ); ?></label><br>
		<?php if ( isset( $field['options'] ) ) : ?>
		<select id="ltr-<?php echo esc_attr( $key ); ?>" data-ltr-field="<?php echo esc_attr( $key ); ?>">
		<?php foreach ( $field['options'] as $value => $label ) : ?>
		<option value="<?php echo esc_attr( (string) $value ); ?>" <?php selected( $field['default'], (string) $value ); ?>><?php echo esc_html( $label ); ?></option>
		<?php endforeach; ?></select>
		<?php else : ?>
		<input class="regular-text" type="text" id="ltr-<?php echo esc_attr( $key ); ?>" data-ltr-field="<?php echo esc_attr( $key ); ?>" placeholder="<?php echo esc_attr( $field['placeholder'] ); ?>">
		<?php endif; ?></p>
	<?php endforeach; ?>
	<p><label for="ltr-result"><?php esc_html_e( 'Generated shortcode', 'localize-time-reloaded' ); ?></label></p>
	<textarea id="ltr-result" class="large-text code" rows="3" readonly></textarea>
	<p><button type="button" class="button button-primary" id="ltr-copy"><?php esc_html_e( 'Copy shortcode', 'localize-time-reloaded' ); ?></button></p></div></div>
	<?php
}
