<?php
/**
 * Plugin Name: BuddyPress Self Rating Field
 * Description: Adds a star rating and slider input to BuddyPress user profiles.
 * Version: 1.0
 * Author: Cryptoball cryptoball7@gmail.com
 */

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Register a custom xProfile field type (Slider / Rating).
 */
function bp_self_rating_register_field_type() {
    if ( class_exists( 'BP_XProfile_Field_Type' ) ) {
        class BP_XProfile_Field_Type_Self_Rating extends BP_XProfile_Field_Type {

            public function __construct() {
                parent::__construct();

                $this->name     = __( 'Self Rating (Slider/Stars)', 'bp-self-rating' );
                $this->supports_options = false;
                $this->set_format( '/^\d+$/', 'replace' );
            }

            /** Render field on profile edit */
            public function edit_field_html( array $raw_properties = array() ) {
                $field_id   = esc_attr( $this->field->id );
                $user_id    = bp_displayed_user_id();
                $value      = xprofile_get_field_data( $field_id, $user_id, 'comma' );

                ?>
                <label for="field_<?php echo $field_id; ?>">
                    <?php echo esc_html( $this->name ); ?>
                </label>
                <input type="range" min="1" max="5" step="1"
                       name="field_<?php echo $field_id; ?>"
                       id="field_<?php echo $field_id; ?>"
                       value="<?php echo esc_attr( $value ); ?>"
                       oninput="document.getElementById('rating-output-<?php echo $field_id; ?>').innerText=this.value" />
                <span id="rating-output-<?php echo $field_id; ?>"><?php echo esc_html( $value ); ?></span>/5
                <?php
            }

            /** Display value on profile view */
            public function display_filter( $field_value, $field_id = '' ) {
                $rating = intval( $field_value );
                $stars  = str_repeat( '⭐', $rating );
                return $stars . " ({$rating}/5)";
            }
        }

        bp_xprofile_register_field_type( 'BP_XProfile_Field_Type_Self_Rating' );
    }
}
add_action( 'bp_xprofile_register_field_types', 'bp_self_rating_register_field_type' );

/**
 * Enqueue simple styling (optional).
 */
function bp_self_rating_enqueue_scripts() {
    if ( bp_is_user_profile_edit() ) {
        wp_enqueue_style( 'bp-self-rating', plugin_dir_url( __FILE__ ) . 'style.css' );
    }
}
add_action( 'bp_enqueue_scripts', 'bp_self_rating_enqueue_scripts' );
