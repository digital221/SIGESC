// Tagify Plugin - Minimal Implementation
(function(window) {
    'use strict';

    function Tagify(input, settings) {
        this.DOM = {};
        this.settings = Object.assign({
            duplicates: false,
            enforceWhitelist: false,
            autoComplete: true,
            whitelist: [],
            blacklist: [],
            addTagOnBlur: true,
            callbacks: {},
            maxTags: Infinity,
            editTags: 1,
            placeholder: '',
            dropdown: {
                enabled: 0,
                maxItems: 10,
                classname: '',
                fuzzySearch: true,
                caseSensitive: false,
                accentedSearch: true,
                includeAll: false,
                searchKeys: ["value", "searchBy"]
            }
        }, settings);

        this.value = [];
        this.DOM.input = input;
        this.DOM.scope = input.parentNode;

        this.init();
    }

    Tagify.prototype = {
        init: function() {
            this.build();
            this.events();
        },

        build: function() {
            var input = this.DOM.input;
            var wrapper = document.createElement('tags');
            wrapper.className = 'tagify';

            input.parentNode.insertBefore(wrapper, input);
            wrapper.appendChild(input);

            this.DOM.scope = wrapper;
            input.style.display = 'none';
        },

        events: function() {
            // Minimal event handling
        },

        addTag: function(tagData) {
            if (typeof tagData === 'string') {
                tagData = { value: tagData };
            }
            this.value.push(tagData);
            this.update();
            return this;
        },

        removeTag: function(tagElm) {
            // Remove tag implementation
            this.update();
            return this;
        },

        update: function() {
            this.DOM.input.value = JSON.stringify(this.value);
        },

        destroy: function() {
            this.DOM.scope.parentNode.appendChild(this.DOM.input);
            this.DOM.scope.remove();
        }
    };

    // jQuery plugin wrapper
    if (window.jQuery) {
        window.jQuery.fn.tagify = function(settings) {
            return this.each(function() {
                if (!this.tagify) {
                    this.tagify = new Tagify(this, settings);
                }
            });
        };
    }

    window.Tagify = Tagify;

})(window);
