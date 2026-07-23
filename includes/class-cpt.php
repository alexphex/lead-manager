<?php
/**
 * Custom Post Type for Leads.
 *
 * @package Lead_Manager
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Class Lead_Manager_CPT
 *
 * Registers the agency_lead custom post type.
 */
class Lead_Manager_CPT {

    /**
     * Constructor. Registers WordPress hooks.
     */
    public function __construct() {
        add_action( 'init', array( $this, 'register_post_type' ) );
        add_filter( 'manage_agency_lead_posts_columns', array( $this, 'set_columns' ) );
        add_action( 'manage_agency_lead_posts_custom_column', array( $this, 'render_column' ), 10, 2 );
    }

    /**
     * Register agency_lead CPT.
     *
     * @return void
     */
    public function register_post_type(): void {
        $labels = array(
            'name'               => esc_html__( 'Leads', 'lead-manager' ),
            'singular_name'      => esc_html__( 'Lead', 'lead-manager' ),
            'add_new'            => esc_html__( 'Add New', 'lead-manager' ),
            'add_new_item'       => esc_html__( 'Add New Lead', 'lead-manager' ),
            'edit_item'          => esc_html__( 'Edit Lead', 'lead-manager' ),
            'view_item'          => esc_html__( 'View Lead', 'lead-manager' ),
            'all_items'          => esc_html__( 'All Leads', 'lead-manager' ),
            'search_items'       => esc_html__( 'Search Leads', 'lead-manager' ),
            'not_found'          => esc_html__( 'No leads found.', 'lead-manager' ),
            'not_found_in_trash' => esc_html__( 'No leads found in Trash.', 'lead-manager' ),
        );

        $args = array(
            'labels'              => $labels,
            'public'              => false,
            'publicly_queryable'  => false,
            'show_ui'             => true,
            'show_in_menu'        => true,
            'show_in_rest'        => false,
            'query_var'           => false,
            'capability_type'     => 'post',
            'has_archive'         => false,
            'hierarchical'        => false,
            'menu_position'       => 25,
            'menu_icon'           => 'dashicons-email-alt',
            'supports'            => array( 'title' ),
        );

        register_post_type( 'agency_lead', $args );
    }

    /**
     * Set custom columns for leads list table.
     *
     * @param array $columns Default columns.
     * @return array Modified columns.
     */
    public function set_columns( array $columns ): array {
        return array(
            'cb'           => $columns['cb'], //check box
            'title'        => esc_html__( 'Name', 'lead-manager' ),
            'lead_email'   => esc_html__( 'Email', 'lead-manager' ),
            'lead_status'  => esc_html__( 'Status', 'lead-manager' ),
            'date'         => esc_html__( 'Date', 'lead-manager' ),
        );
    }

    /**
     * Render custom column content.
     *
     * @param string $column  Column name.
     * @param int    $post_id Post ID.
     * @return void
     */
    public function render_column( string $column, int $post_id ): void {
        switch ( $column ) {
            case 'lead_email':
                $email = get_post_meta( $post_id, '_lead_email', true );
                echo esc_html( $email ? $email : '—' );
                break;

            case 'lead_status':
                $status = get_post_meta( $post_id, '_lead_status', true );
                $status = $status ? $status : 'new';
                echo '<span class="lead-status lead-status--' . esc_attr( $status ) . '">'
                    . esc_html( ucfirst( $status ) )
                    . '</span>';
                break;
        }
    }
}
