/* Form Validation Bootstrap 5 - Placeholder */
(function() {
    'use strict';

    // Bootstrap 5 form validation placeholder
    window.FormValidation = window.FormValidation || {};
    window.FormValidation.plugins = window.FormValidation.plugins || {};
    window.FormValidation.plugins.Bootstrap5 = function() {
        return {
            onFieldInvalid: function(field) {
                field.classList.add('is-invalid');
                field.classList.remove('is-valid');
            },
            onFieldValid: function(field) {
                field.classList.add('is-valid');
                field.classList.remove('is-invalid');
            }
        };
    };
})();
