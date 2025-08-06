'use strict';

$(function () {
    // Initialize Select2
    if ($.fn.select2) {
        $('.select2').select2({
            theme: 'bootstrap-5'
        });
    }

    // Initialize Flatpickr
    if ($.fn.flatpickr) {
        $('.flatpickr').flatpickr({
            locale: 'fr'
        });
    }

    // Form validation
    const form = $('form');
    if (form.length) {
        form.validate({
            rules: {
                channel: {
                    required: true
                },
                type: {
                    required: true
                },
                name: {
                    required: true,
                    minlength: 3
                },
                content: {
                    required: true,
                    minlength: 10
                }
            },
            messages: {
                channel: {
                    required: 'Veuillez sélectionner un canal'
                },
                type: {
                    required: 'Veuillez sélectionner un type'
                },
                name: {
                    required: 'Veuillez saisir un nom',
                    minlength: 'Le nom doit contenir au moins 3 caractères'
                },
                content: {
                    required: 'Veuillez saisir un contenu',
                    minlength: 'Le contenu doit contenir au moins 10 caractères'
                }
            },
            errorElement: 'span',
            errorPlacement: function (error, element) {
                error.addClass('invalid-feedback');
                element.closest('.form-group').append(error);
            },
            highlight: function (element, errorClass, validClass) {
                $(element).addClass('is-invalid');
            },
            unhighlight: function (element, errorClass, validClass) {
                $(element).removeClass('is-invalid');
            }
        });
    }

    // Preview template
    $('#previewBtn').on('click', function (e) {
        e.preventDefault();

        if (!form.valid()) {
            return;
        }

        const content = $('#content').val();
        const subject = $('#subject').val();
        const channel = $('#channel').val();

        // Replace variables with sample data
        const previewContent = content
            .replace(/{{ nom }}/g, 'John Doe')
            .replace(/{{ email }}/g, 'john.doe@example.com')
            .replace(/{{ first_name }}/g, 'John')
            .replace(/{{ last_name }}/g, 'Doe')
            .replace(/{{ citizen_code }}/g, 'CIT123456')
            .replace(/{{ consulate }}/g, 'Consulat de Paris')
            .replace(/{{ card_number }}/g, 'CARD789012')
            .replace(/{{ expiry_date }}/g, '31/12/2024')
            .replace(/{{ days_until_expiry }}/g, '30');

        // Show preview in modal
        $('#previewModal .modal-title').text(subject || 'Aperçu du template');
        $('#previewModal .modal-body').html(previewContent.replace(/\n/g, '<br>'));
        $('#previewModal').modal('show');
    });
});
