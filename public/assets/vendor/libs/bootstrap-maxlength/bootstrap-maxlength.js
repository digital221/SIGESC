// Bootstrap MaxLength Plugin - Minimal Implementation
(function($) {
    'use strict';

    $.fn.maxlength = function(options) {
        return this.each(function() {
            var $this = $(this);
            var settings = $.extend({
                alwaysShow: false,
                threshold: 10,
                warningClass: "label label-success",
                limitReachedClass: "label label-important",
                separator: ' / ',
                preText: '',
                postText: '',
                showMaxLength: true,
                showCharsTyped: true,
                placement: 'bottom',
                message: null
            }, options);

            var maxLength = $this.attr('maxlength') || settings.maxlength;
            if (!maxLength) return;

            var $indicator = $('<span class="' + settings.warningClass + '"></span>');
            $this.after($indicator);

            function updateIndicator() {
                var currentLength = $this.val().length;
                var remaining = maxLength - currentLength;
                var text = settings.preText + currentLength;

                if (settings.showMaxLength) {
                    text += settings.separator + maxLength;
                }

                text += settings.postText;
                $indicator.text(text);

                if (remaining <= settings.threshold) {
                    $indicator.removeClass(settings.warningClass).addClass(settings.limitReachedClass);
                } else {
                    $indicator.removeClass(settings.limitReachedClass).addClass(settings.warningClass);
                }
            }

            $this.on('input keyup', updateIndicator);
            updateIndicator();
        });
    };
})(jQuery);
