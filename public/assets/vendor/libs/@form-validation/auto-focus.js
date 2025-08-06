/* Form Validation Auto Focus - Placeholder */
(function() {
    'use strict';

    // Auto focus plugin placeholder
    window.FormValidation = window.FormValidation || {};
    window.FormValidation.plugins = window.FormValidation.plugins || {};
    window.FormValidation.plugins.AutoFocus = function() {
        return {
            onFieldInvalid: function(field) {
                // Auto focus on first invalid field
                if (!document.querySelector('.is-invalid:focus')) {
                    field.focus();
                }
            }
        };
    };
})();
