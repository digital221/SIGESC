/*
 *   Copyright (c) 2025
 *   All rights reserved.
 */
'use strict';

$(function () {
    let dt_table = $('.datatables-notification-templates');

    // DataTable initialization
    if (dt_table.length) {
        const dt_notification_templates = dt_table.DataTable({
            dom: '<"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6 d-flex justify-content-center justify-content-md-end"f>>t<"row"<"col-sm-12 col-md-6"i><"col-sm-12 col-md-6"p>>',
            language: {
                url: '/assets/vendor/datatables/i18n/fr-FR.json',
            },
            buttons: [
                {
                    extend: 'collection',
                    className: 'btn btn-label-secondary dropdown-toggle me-2',
                    text: '<i class="ti ti-download me-1"></i> <span class="d-none d-sm-inline-block">Exporter</span>',
                    buttons: [
                        {
                            extend: 'print',
                            text: '<i class="ti ti-printer me-1" ></i> <span class="d-none d-sm-inline-block">Imprimer</span>',
                            className: 'dropdown-item',
                            exportOptions: { columns: [0, 1, 2, 3] }
                        },
                        {
                            extend: 'csv',
                            text: '<i class="ti ti-file-spreadsheet me-1"></i> <span class="d-none d-sm-inline-block">CSV</span>',
                            className: 'dropdown-item',
                            exportOptions: { columns: [0, 1, 2, 3] }
                        },
                        {
                            extend: 'excel',
                            text: '<i class="ti ti-file-spreadsheet me-1"></i> <span class="d-none d-sm-inline-block">Excel</span>',
                            className: 'dropdown-item',
                            exportOptions: { columns: [0, 1, 2, 3] }
                        },
                        {
                            extend: 'pdf',
                            text: '<i class="ti ti-file-text me-1"></i> <span class="d-none d-sm-inline-block">PDF</span>',
                            className: 'dropdown-item',
                            exportOptions: { columns: [0, 1, 2, 3] }
                        }
                    ]
                }
            ],
            responsive: true,
            order: [[0, 'asc']],
            columnDefs: [
                {
                    targets: -1,
                    orderable: false
                }
            ]
        });

        // Filter by channel
        $('#channelFilter').on('change', function () {
            dt_notification_templates.column(1).search(this.value).draw();
        });

        // Search functionality
        $('#searchInput').on('keyup', function () {
            dt_notification_templates.search(this.value).draw();
        });
    }

    // Toggle template status
    $('.form-check-input').on('change', function () {
        const templateId = $(this).data('id');
        const enabled = $(this).prop('checked');

        $.ajax({
            url: `/notification-templates/${templateId}/toggle`,
            method: 'POST',
            data: {
                _token: $('meta[name="csrf-token"]').attr('content'),
                enabled: enabled
            },
            success: function (response) {
                toastr.success('Statut mis à jour avec succès');
            },
            error: function () {
                toastr.error('Erreur lors de la mise à jour du statut');
                // Revert the checkbox
                $(this).prop('checked', !enabled);
            }
        });
    });

    // Delete template
    $('.delete-record').on('click', function () {
        const templateId = $(this).data('id');

        Swal.fire({
            title: 'Êtes-vous sûr ?',
            text: "Cette action est irréversible !",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Oui, supprimer',
            cancelButtonText: 'Annuler',
            customClass: {
                confirmButton: 'btn btn-danger me-3',
                cancelButton: 'btn btn-label-secondary'
            },
            buttonsStyling: false
        }).then(function (result) {
            if (result.value) {
                $.ajax({
                    url: `/notification-templates/${templateId}`,
                    method: 'DELETE',
                    data: {
                        _token: $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function () {
                        dt_notification_templates.row($(this).closest('tr')).remove().draw();
                        toastr.success('Template supprimé avec succès');
                    },
                    error: function () {
                        toastr.error('Erreur lors de la suppression du template');
                    }
                });
            }
        });
    });

    // Ouvre la modale d'édition de template
    $(document).on('click', '.btn-edit-template', function () {
        const url = $(this).data('url');
        $('#editTemplateModalBody').html('<div class="text-center my-5"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">Chargement...</span></div></div>');
        $('#editTemplateModal').modal('show');
        $.get(url, function (data) {
            // Extraire uniquement le formulaire du HTML reçu (si besoin)
            let formHtml = $(data).find('form').length ? $(data).find('form').parent().html() : data;
            $('#editTemplateModalBody').html(formHtml);
        });
    });

    // Soumission AJAX du formulaire d'édition dans la modale
    $(document).on('submit', '#editTemplateModalBody form', function (e) {
        e.preventDefault();
        var form = $(this);
        var url = form.attr('action');
        var method = form.find('input[name="_method"]').val() || form.attr('method');
        var data = form.serialize();
        var submitBtn = form.find('button[type="submit"]');
        submitBtn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm"></span> Enregistrement...');
        $.ajax({
            url: url,
            type: method,
            data: data,
            success: function (response) {
                $('#editTemplateModal').modal('hide');
                toastr.success('Template modifié avec succès');
                // Optionnel : rafraîchir le tableau
                setTimeout(function() { window.location.reload(); }, 800);
            },
            error: function (xhr) {
                submitBtn.prop('disabled', false).html('Mettre à jour');
                if (xhr.status === 422 && xhr.responseJSON && xhr.responseJSON.errors) {
                    // Affiche les erreurs de validation
                    form.find('.invalid-feedback').remove();
                    form.find('.is-invalid').removeClass('is-invalid');
                    $.each(xhr.responseJSON.errors, function (key, messages) {
                        var input = form.find('[name="' + key + '"]');
                        input.addClass('is-invalid');
                        input.after('<div class="invalid-feedback">' + messages[0] + '</div>');
                    });
                } else {
                    toastr.error('Erreur lors de la modification du template');
                }
            }
        });
    });
});
