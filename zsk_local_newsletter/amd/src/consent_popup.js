/**
 * Consent popup AMD module for newsletter opt-in.
 *
 * @module     local_zsk_local_newsletter/consent_popup
 * @copyright  2025 Silvio Kuhn
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
define([], function() {
    'use strict';

    /**
     * Post consent action to the server.
     *
     * @param {string} actionUrl
     * @param {string} sesskey
     * @param {string} action
     * @return {Promise}
     */
    function postAction(actionUrl, sesskey, action) {
        var body = new URLSearchParams();
        body.set('action', action);
        body.set('sesskey', sesskey);
        body.set('ajax', '1');

        return fetch(actionUrl, {
            method: 'POST',
            credentials: 'same-origin',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8'
            },
            body: body.toString()
        }).then(function(response) {
            if (!response.ok) {
                throw new Error('Consent action failed');
            }
            return response.json();
        });
    }

    /**
     * Hide modal and backdrop.
     */
    function hideModal() {
        var modal = document.getElementById('local-zsk-local-newsletter-consent-modal');
        var backdrop = document.querySelector('.local-zsk-local-newsletter-consent-backdrop');
        if (modal) {
            modal.style.display = 'none';
            modal.classList.remove('show');
        }
        if (backdrop) {
            backdrop.style.display = 'none';
            backdrop.classList.remove('show');
        }
        document.body.classList.remove('modal-open');
    }

    /**
     * Show modal and backdrop.
     */
    function showModal() {
        var modal = document.getElementById('local-zsk-local-newsletter-consent-modal');
        var backdrop = document.querySelector('.local-zsk-local-newsletter-consent-backdrop');
        if (!modal) {
            return;
        }
        modal.style.display = 'block';
        modal.classList.add('show');
        if (backdrop) {
            backdrop.style.display = 'block';
            backdrop.classList.add('show');
        }
        document.body.classList.add('modal-open');
    }

    /**
     * Initialise consent popup.
     *
     * @param {string} actionUrl
     * @param {string} sesskey
     */
    function init(actionUrl, sesskey) {
        var modal = document.getElementById('local-zsk-local-newsletter-consent-modal');
        if (!modal) {
            return;
        }

        showModal();

        modal.querySelectorAll('[data-consent-action]').forEach(function(button) {
            button.addEventListener('click', function(event) {
                event.preventDefault();
                var action = button.getAttribute('data-consent-action');
                if (!action) {
                    return;
                }

                button.disabled = true;
                postAction(actionUrl, sesskey, action).then(function() {
                    hideModal();
                }).catch(function() {
                    button.disabled = false;
                    if (action === 'dismiss') {
                        hideModal();
                    }
                });
            });
        });
    }

    return {
        init: init
    };
});
