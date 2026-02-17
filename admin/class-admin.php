<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class Hareesh_HW_Admin {

    public function __construct() {
        add_action( 'admin_menu', array( $this, 'add_menu_page' ) );
        add_action( 'admin_init', array( $this, 'register_settings' ) );
    }

    public function add_menu_page() {
        add_menu_page(
            __( 'Hareesh Hello', 'hareesh-hello-world' ),
            __( 'Hareesh Hello', 'hareesh-hello-world' ),
            'manage_options',
            'hareesh-hello',
            array( $this, 'render_admin_page' )
        );
    }

    public function register_settings() {
        register_setting(
            'hareesh_hw_settings_group',
            'hareesh_hw_enabled',
            array(
                'sanitize_callback' => array( $this, 'sanitize_option' )
            )
        );
    }

    public function sanitize_option( $value ) {
        return $value === 'yes' ? 'yes' : 'no';
    }

    public function render_admin_page() {

        if ( ! current_user_can( 'manage_options' ) ) {
            return;
        }

        ?>
        <div class="wrap">
            <h1><?php esc_html_e( 'Hareesh Hello Plugin Settings', 'hareesh-hello-world' ); ?></h1>
            <p><?php echo esc_html( 'Version: ' . HAREESH_HW_VERSION ); ?></p>

            <form method="post" action="options.php">
                <?php
                settings_fields( 'hareesh_hw_settings_group' );
                wp_nonce_field( 'hareesh_hw_nonce_action', 'hareesh_hw_nonce' );
                ?>

                <label>
                    <input type="checkbox" 
                        name="hareesh_hw_enabled" 
                        value="yes"
                        <?php checked( get_option( 'hareesh_hw_enabled' ), 'yes' ); ?>
                    />
                    <?php esc_html_e( 'Enable Frontend Hello Message', 'hareesh-hello-world' ); ?>
                </label>

                <?php submit_button(); ?>
            </form>
        </div>
        <?php
    }
}
