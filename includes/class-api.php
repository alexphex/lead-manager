<?php
/**
 * REST API endpoint for lead submission.
 *
 * @package Lead_Manager
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Class Lead_Manager_API
 *
 * Registers and handles the REST API endpoint for lead form submissions.
 */
class Lead_Manager_API {

    /**
     * API namespace.
     *
     * @var string
     */
    private string $namespace = 'agency-lead/v1';

    /**
     * Constructor. Registers WordPress hooks.
     */
    public function __construct() {
        add_action( 'rest_api_init', array( $this, 'register_routes' ) );
        add_action( 'wp_enqueue_scripts', array( $this, 'enqueue_scripts' ) );
    }

    /**
     * Register REST API routes.
     *
     * @return void
     */
    public function register_routes(): void {
        register_rest_route(
            $this->namespace,
            '/submit',
            array(
                'methods'             => 'POST',
                'callback'            => array( $this, 'handle_submission' ),
                'permission_callback' => array( $this, 'check_permission' ),
                'args'                => array(
                    'name'  => array(
                        'required'          => true,
                        'sanitize_callback' => 'sanitize_text_field',
                    ),
                    'email' => array(
                        'required'          => true,
                        'sanitize_callback' => 'sanitize_email',
                        'validate_callback' => 'is_email',
                    ),
                ),
            )
        );
    }

    /**
     * Check request permission via nonce.
     *
     * @param WP_REST_Request $request Request object.
     * @return bool|WP_Error
     */
    public function check_permission( WP_REST_Request $request ): bool|WP_Error {
        $nonce = $request->get_header( 'X-WP-Nonce' );

        if ( ! $nonce || ! wp_verify_nonce( $nonce, 'wp_rest' ) ) {
            return new WP_Error(
                'rest_forbidden',
                esc_html__( 'Invalid nonce.', 'lead-manager' ),
                array( 'status' => 403 )
            );
        }

        return true;
    }

    /**
     * Handle lead form submission.
     *
     * @param WP_REST_Request $request Request object.
     * @return WP_REST_Response|WP_Error
     */
    public function handle_submission( WP_REST_Request $request ): WP_REST_Response|WP_Error {
        $name  = $request->get_param( 'name' );
        $email = $request->get_param( 'email' );

        $post_id = wp_insert_post(
            array(
                'post_title'  => $name,
                'post_type'   => 'agency_lead',
                'post_status' => 'publish',
            )
        );

        if ( is_wp_error( $post_id ) ) {
            return new WP_Error(
                'lead_save_failed',
                esc_html__( 'Failed to save lead.', 'lead-manager' ),
                array( 'status' => 500 )
            );
        }

        update_post_meta( $post_id, '_lead_email', $email );
        update_post_meta( $post_id, '_lead_status', 'new' );

        return new WP_REST_Response(
            array(
                'success' => true,
                'message' => esc_html__( 'Thank you! We will contact you soon.', 'lead-manager' ),
            ),
            201
        );
    }

    /**
     * Enqueue frontend scripts.
     *
     * @return void
     */
    public function enqueue_scripts(): void {

        wp_enqueue_style(
            'lead-manager-form',
            LEAD_MANAGER_URL . 'assets/css/form.css',
            array(),
            LEAD_MANAGER_VERSION
        );

        wp_enqueue_script(
            'lead-manager-form',
            LEAD_MANAGER_URL . 'assets/js/form.js',
            array(),
            LEAD_MANAGER_VERSION,
            true
        );

        wp_localize_script(
            'lead-manager-form',
            'leadManagerData',
            array(
                'apiUrl' => rest_url( $this->namespace . '/submit' ),
                'nonce'  => wp_create_nonce( 'wp_rest' ),
            )
        );
    }
}
