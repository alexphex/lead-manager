/**
 * Lead capture form handler.
 *
 * @package Lead_Manager
 */

document.addEventListener( 'DOMContentLoaded', function () {
    const form = document.getElementById( 'lead-manager-form' );

    if ( ! form ) {
        return;
    }

    form.addEventListener( 'submit', async function ( event ) {
        event.preventDefault();

        const submitBtn  = form.querySelector( 'button[type="submit"]' );
        const messageEl  = form.querySelector( '.lead-form__message' );
        const nameInput  = form.querySelector( '#lead-name' );
        const emailInput = form.querySelector( '#lead-email' );

        // Set loading state
        submitBtn.disabled    = true;
        submitBtn.textContent = 'Sending...';
        messageEl.textContent = '';
        messageEl.className   = 'lead-form__message';

        try {
            const response = await fetch( leadManagerData.apiUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-WP-Nonce':   leadManagerData.nonce,
                },
                body: JSON.stringify( {
                    name:  nameInput.value.trim(),
                    email: emailInput.value.trim(),
                } ),
            } );

            const data = await response.json();

            if ( response.ok ) {
                messageEl.textContent = data.message;
                messageEl.classList.add( 'lead-form__message--success' );
                form.reset();
            } else {
                const errorMsg = data.message || data.data?.message || 'Something went wrong.';
                messageEl.textContent = errorMsg;
                messageEl.classList.add( 'lead-form__message--error' );
            }

        } catch ( error ) {
            messageEl.textContent = 'Network error. Please try again.';
            messageEl.classList.add( 'lead-form__message--error' );
        } finally {
            submitBtn.disabled    = false;
            submitBtn.textContent = 'Send';
        }
    } );
} );
