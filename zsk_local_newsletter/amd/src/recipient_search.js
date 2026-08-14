/**
 * Debounced live search for recipient management.
 *
 * @module     local_zsk_local_newsletter/recipient_search
 * @copyright  2025 Silvio Kuhn
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
define([], function() {
    'use strict';

    var DEBOUNCE_MS = 400;

    /**
     * @param {string} formSelector
     * @param {string} querySelector
     * @param {string} statusSelector
     */
    function init(formSelector, querySelector, statusSelector) {
        var form = document.querySelector(formSelector);
        var query = document.querySelector(querySelector);
        var status = document.querySelector(statusSelector);
        if (!form || !query) {
            return;
        }

        var timer = null;
        query.addEventListener('input', function() {
            window.clearTimeout(timer);
            timer = window.setTimeout(function() {
                form.submit();
            }, DEBOUNCE_MS);
        });

        if (status) {
            status.addEventListener('change', function() {
                form.submit();
            });
        }
    }

    return {
        init: init
    };
});
