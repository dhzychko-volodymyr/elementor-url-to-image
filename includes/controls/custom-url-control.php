<?php
namespace Elementor_Test_Addon\Controls;

use Elementor\Base_Data_Control;

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

class Custom_URL_Control extends Base_Data_Control {

    public function get_type() {
        return 'custom_url';
    }

    protected function get_default_settings() {
        return [
            'label_block' => true,
        ];
    }

    public function content_template() {
        ?>
        <div class="elementor-control-field">
            <label class="elementor-control-title">{{{ data.label }}}</label>
            <input type="url" class="elementor-control-input" data-setting="{{ data.name }}" placeholder="Enter post URL">
            <button class="elementor-button elementor-button-success" id="fetch-featured-image">Fetch Featured Image</button>
        </div>
        <?php
    }
}