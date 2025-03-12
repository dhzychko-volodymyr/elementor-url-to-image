<?php
namespace Elementor_Test_Addon\Widgets;

use Elementor\Widget_Image;

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

class Custom_Image_Widget extends \Elementor\Widget_Base {

    public function get_name() {
        return 'custom_image';
    }

    public function get_title() {
        return __( 'Custom Image', 'elementor-test-addon' );
    }

    public function get_categories() {
        return ['basic'];
    }

    protected function register_controls() {
        $this->start_controls_section(
            'custom_section',
            [
                'label' => __('Custom Control', 'elementor-test-addon'),
                'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );
    
        $this->add_control(
            'post_url',
            [
                'label' => __('Post URL', 'elementor-test-addon'),
                'type' => \Elementor\Controls_Manager::TEXT,
                'placeholder' => __('Enter post URL', 'textdomain'),
            ]
        );
    
        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        $post_url = esc_url($settings['post_url']);
    
        // Extract post ID from URL
        $post_id = url_to_postid($post_url);
        
        if ($post_id) {
            $thumbnail_url = get_the_post_thumbnail_url($post_id, 'full');
            if ($thumbnail_url) {
                echo '<img src="' . esc_url($thumbnail_url) . '" alt="" />';
            } else {
                echo __('No featured image found.', 'elementor-test-addon');
            }
        } else {
            echo __('Invalid post URL.', 'elementor-test-addon');
        }
    }

}