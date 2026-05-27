<?php
/**
 * Shortcode for lead capture form.
 *
 * @package Lead_Manager
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Class Lead_Manager_Shortcode
 *
 * Registers [lead_form] shortcode.
 */
class Lead_Manager_Shortcode {

    /**
     * Constructor. Registers WordPress hooks.
     */
    public function __construct() {
        add_shortcode( 'lead_form', array( $this, 'render_form' ) );
    }

    /**
     * Render lead capture form.
     *
     * @param array $atts Shortcode attributes.
     * @return string Form HTML.
     */
    public function render_form( array $atts ): string {
        $atts = shortcode_atts(
            array(
                'title'  => __( 'Get In Touch', 'lead-manager' ),
                'button' => __( 'Send', 'lead-manager' ),
            ),
            $atts,
            'lead_form'
        );

        ob_start();
        ?>
        <div class="lead-form-wrapper">
            <h3 class="lead-form__title">
                <?php echo esc_html( $atts['title'] ); ?>
            </h3>

            <form id="lead-manager-form" class="lead-form" novalidate>
                <div class="lead-form__field">
                    <label for="lead-name" class="lead-form__label">
                        <?php esc_html_e( 'Your Name', 'lead-manager' ); ?>
                    </label>
                    <input
                        type="text"
                        id="lead-name"
                        name="name"
                        class="lead-form__input"
                        placeholder="<?php esc_attr_e( 'John Doe', 'lead-manager' ); ?>"
                        required
                    />
                </div>

                <div class="lead-form__field">
                    <label for="lead-email" class="lead-form__label">
                        <?php esc_html_e( 'Your Email', 'lead-manager' ); ?>
                    </label>
                    <input
                        type="email"
                        id="lead-email"
                        name="email"
                        class="lead-form__input"
                        placeholder="<?php esc_attr_e( 'john@example.com', 'lead-manager' ); ?>"
                        required
                    />
                </div>

                <div class="lead-form__field">
                    <button type="submit" class="lead-form__submit">
                        <?php echo esc_html( $atts['button'] ); ?>
                    </button>
                </div>

                <div class="lead-form__message" aria-live="polite"></div>
            </form>
        </div>
        <?php
        return ob_get_clean();
    }
}
