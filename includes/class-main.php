<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class Hareesh_HW_Main {

    public function __construct() {
        add_filter( 'the_content', array( $this, 'append_hello_message' ) );
        add_shortcode( 'hareesh_hello', array( $this, 'hello_shortcode' ) );
    }

    public function append_hello_message( $content ) {

        if ( get_option( 'hareesh_hw_enabled' ) !== 'yes' ) {
            return $content;
        }

        if ( is_single() ) {
            $message = '<p>' . esc_html__( 
                'Hello World from Hareesh Plugin', 
                'hareesh-hello-world' 
            ) . '</p>';

            return $content . $message;
        }

        return $content;
    }

    public function hello_shortcode() {
        return esc_html__( 
            'Hello World (Shortcode Version)', 
            'hareesh-hello-world' 
        );
    }
}
