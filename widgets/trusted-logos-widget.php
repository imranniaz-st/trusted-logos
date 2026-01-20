<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class Trusted_Logos_Widget extends \Elementor\Widget_Base {

    public function get_name() {
        return 'trusted_logos';
    }

    public function get_title() {
        return 'Trusted Logos';
    }

    public function get_icon() {
        return 'eicon-gallery-grid';
    }

    public function get_categories() {
        return [ 'basic' ];
    }

    protected function _register_controls() {

        $this->start_controls_section(
            'content_section',
            [
                'label' => __( 'Content', 'trusted-logos' ),
                'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_control(
            'logos',
            [
                'label' => __( 'Logos', 'trusted-logos' ),
                'type' => \Elementor\Controls_Manager::GALLERY,
                'default' => [],
            ]
        );

        $this->add_control(
            'animation_speed',
            [
                'label' => __( 'Animation Speed (seconds)', 'trusted-logos' ),
                'type' => \Elementor\Controls_Manager::NUMBER,
                'default' => 35,
            ]
        );

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        if ( empty( $settings['logos'] ) ) return;

        echo '<section class="trusted-section">';
        echo '<h2>Trusted <span>By</span> Leading Businesses</h2>';

        // Row 1
        echo '<div class="marquee" data-direction="right"><div class="marquee-track" style="animation-duration: '.esc_attr($settings['animation_speed']).'s;">';
        foreach ( $settings['logos'] as $logo ) {
            echo '<img src="'.esc_url($logo['url']).'" alt="">';
        }
        echo '</div></div>';

        // Row 2 (reverse)
        echo '<div class="marquee" data-direction="left"><div class="marquee-track" style="animation-duration: '.esc_attr($settings['animation_speed']).'s;">';
        foreach ( $settings['logos'] as $logo ) {
            echo '<img src="'.esc_url($logo['url']).'" alt="">';
        }
        echo '</div></div>';

        echo '</section>';
    }

}
