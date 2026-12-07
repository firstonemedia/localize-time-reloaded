<?php
// GPL-2.0-only. Part of Localize Time Reloaded.
defined( 'ABSPATH' ) || exit;

class LTR_Elementor_Widget extends \Elementor\Widget_Base {
	public function get_name(): string { return 'ltr-local-time'; }
	public function get_title(): string { return __( 'Localize Time', 'localize-time-reloaded' ); }
	public function get_icon(): string { return 'eicon-clock'; }
	public function get_categories(): array { return array( 'general' ); }
	public function get_keywords(): array { return array( 'timezone', 'date', 'time', 'countdown', 'event' ); }
	protected function register_controls(): void {
		$this->start_controls_section( 'ltr_content', array( 'label' => __( 'Event time', 'localize-time-reloaded' ), 'tab' => \Elementor\Controls_Manager::TAB_CONTENT ) );
		foreach ( ltr_editor_fields() as $key => $field ) {
			$control = array( 'label' => $field['label'], 'default' => $field['default'] );
			if ( isset( $field['options'] ) ) {
				$control['type'] = \Elementor\Controls_Manager::SELECT;
				$control['options'] = $field['options'];
			} else {
				$control['type'] = \Elementor\Controls_Manager::TEXT;
				$control['placeholder'] = $field['placeholder'];
			}
			$this->add_control( $key, $control );
		}
		$this->end_controls_section();
	}
	protected function render(): void {
		// ltr_render_editor escapes the generated markup at the point of output.
		echo ltr_render_editor( $this->get_settings_for_display() ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
}
