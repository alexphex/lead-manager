<?php
/**
 * Background task handler using Action Scheduler.
 *
 * @package Lead_Manager
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Class Lead_Manager_Scheduler
 *
 * Handles background CRM sync tasks via Action Scheduler.
 */
class Lead_Manager_Scheduler {

    /**
     * Action hook name.
     *
     * @var string
     */
    private string $action_hook = 'lead_manager_sync_crm';

    /**
     * Constructor. Registers WordPress hooks.
     */
    public function __construct() {
        add_action( $this->action_hook, array( $this, 'sync_to_crm' ) );
    }

    /**
     * Schedule a background CRM sync for a lead.
     *
     * @param int    $post_id Lead post ID.
     * @param string $email   Lead email.
     * @param string $name    Lead name.
     * @return void
     */
    public function schedule_sync( int $post_id, string $email, string $name ): void {
        if ( ! function_exists( 'as_enqueue_async_action' ) ) {
            return;
        }

        as_enqueue_async_action(
            $this->action_hook,
            array(
                'post_id' => $post_id,
                'email'   => $email,
                'name'    => $name,
            )
        );
    }

    /**
     * Sync lead data to CRM via HTTP request.
     *
     * @param int    $post_id Lead post ID.
     * @param string $email   Lead email.
     * @param string $name    Lead name.
     * @return void
     */
    public function sync_to_crm( int $post_id, string $email, string $name ): void {
        $webhook_url = 'https://webhook.site/69ef7b89-2efd-4ab5-abfe-26085c46070c';

        $response = wp_remote_post(
            $webhook_url,
            array(
                'timeout' => 15,
                'headers' => array(
                    'Content-Type' => 'application/json',
                ),
                'body'    => wp_json_encode(
                    array(
                        'post_id' => $post_id,
                        'name'    => $name,
                        'email'   => $email,
                        'source'  => get_site_url(),
                    )
                ),
            )
        );

        if ( is_wp_error( $response ) ) {
            error_log(
                sprintf(
                    '[Lead Manager] CRM sync failed for lead #%d: %s',
                    $post_id,
                    $response->get_error_message()
                )
            );
            return;
        }

        $status_code = wp_remote_retrieve_response_code( $response );

        if ( $status_code !== 200 ) {
            error_log(
                sprintf(
                    '[Lead Manager] CRM sync returned unexpected status %d for lead #%d',
                    $status_code,
                    $post_id
                )
            );
            return;
        }

        update_post_meta( $post_id, '_lead_status', 'synced' );
    }
}
