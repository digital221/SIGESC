/**
 * Birth Records List (jQuery)
 */

'use strict';

$(function () {
  let borderColor, bodyBg, headingColor;

  if (isDarkStyle) {
    borderColor = config.colors_dark.borderColor;
    bodyBg = config.colors_dark.bodyBg;
    headingColor = config.colors_dark.headingColor;
  } else {
    borderColor = config.colors.borderColor;
    bodyBg = config.colors.bodyBg;
    headingColor = config.colors.headingColor;
  }

  // Variable declaration for table
  var dt_birth_records_table = $('.datatables-birth-records'),
    select2 = $('.select2'),
    birthRecordView = baseUrl + 'birth-records/',
    statusObj = {
      brouillon: { title: 'Brouillon', class: 'bg-label-secondary' },
      en_attente: { title: 'En Attente', class: 'bg-label-warning' },
      valide: { title: 'Validé', class: 'bg-label-success' },
      rejete: { title: 'Rejeté', class: 'bg-label-danger' }
    };

  if (select2.length) {
    var $this = select2;
    $this.wrap('<div class="position-relative"></div>').select2({
      placeholder: 'Sélectionner',
      dropdownParent: $this.parent()
    });
  }

  // Birth Records datatable
  if (dt_birth_records_table.length) {
    var dt_birth_records = dt_birth_records_table.DataTable({
      ajax: {
        url: baseUrl + 'birth-records',
        type: 'GET'
      },
      columns: [
        // columns according to JSON
        { data: '' },
        { data: 'registre_reference' },
        { data: 'enfant' },
        { data: 'date_naissance' },
        { data: 'parents' },
        { data: 'centre' },
        { data: 'statut' },
        { data: 'ajoute_par' },
        { data: 'action' }
      ],
      columnDefs: [
        {
          // For Responsive
          className: 'control',
          searchable: false,
          orderable: false,
          responsivePriority: 2,
          targets: 0,
          render: function (data, type, full, meta) {
            return '';
          }
        },
        {
          // Birth record reference
          targets: 1,
          responsivePriority: 4,
          render: function (data, type, full, meta) {
            var $reference = full['registre_reference'];
            return '<span class="fw-medium">' + $reference + '</span>';
          }
        },
        {
          // Child info
          targets: 2,
          responsivePriority: 1,
          render: function (data, type, full, meta) {
            var $name = full['prenom_enfant'] + ' ' + full['nom_enfant'],
              $sexe = full['sexe'],
              $avatar = full['avatar'],
              $initials = ($name.match(/\b\w/g) || []).shift();
            if ($avatar) {
              var $output =
                '<img src="' + assetsPath + 'img/avatars/' + $avatar + '" alt="Avatar" class="rounded-circle">';
            } else {
              var stateNum = Math.floor(Math.random() * 6);
              var states = ['success', 'danger', 'warning', 'info', 'primary', 'secondary'];
              var $state = states[stateNum],
                $output =
                  '<span class="avatar-initial rounded-circle bg-label-' + $state + '">' + $initials + '</span>';
            }
            var $row_output =
              '<div class="d-flex justify-content-start align-items-center birth-record-name">' +
              '<div class="avatar-wrapper">' +
              '<div class="avatar me-3">' +
              $output +
              '</div>' +
              '</div>' +
              '<div class="d-flex flex-column">' +
              '<a href="' +
              birthRecordView +
              full['id'] +
              '" class="text-body text-truncate"><span class="fw-medium">' +
              $name +
              '</span></a>' +
              '<small class="text-muted">' + ($sexe === 'masculin' ? 'Masculin' : 'Féminin') + '</small>' +
              '</div>' +
              '</div>';
            return $row_output;
          }
        },
        {
          // Birth date
          targets: 3,
          render: function (data, type, full, meta) {
            var $date = new Date(full['date_naissance']);
            return '<span class="text-nowrap">' + $date.toLocaleDateString('fr-FR') + '</span>';
          }
        },
        {
          // Parents
          targets: 4,
          render: function (data, type, full, meta) {
            var $pere = full['prenom_pere'] ? full['prenom_pere'] + ' ' + full['nom_pere'] : 'Non renseigné';
            var $mere = full['prenom_mere'] + ' ' + full['nom_mere'];
            return (
              '<div class="d-flex flex-column">' +
              '<span class="text-body text-wrap fw-medium">Père: ' + $pere + '</span>' +
              '<small class="text-muted text-wrap">Mère: ' + $mere + '</small>' +
              '</div>'
            );
          }
        },
        {
          // Center
          targets: 5,
          render: function (data, type, full, meta) {
            var $centre = full['centre'] || 'Non renseigné';
            return '<span class="text-truncate d-flex align-items-center">' + $centre + '</span>';
          }
        },
        {
          // Status
          targets: 6,
          render: function (data, type, full, meta) {
            var $status = full['statut'];
            return (
              '<span class="badge ' +
              statusObj[$status].class +
              '" text-capitalized>' +
              statusObj[$status].title +
              '</span>'
            );
          }
        },
        {
          // Added by
          targets: 7,
          render: function (data, type, full, meta) {
            var $addedBy = full['ajoute_par_nom'] || 'Système';
            return '<span class="text-body">' + $addedBy + '</span>';
          }
        },
        {
          // Actions
          targets: -1,
          title: 'Actions',
          searchable: false,
          orderable: false,
          render: function (data, type, full, meta) {
            return (
              '<div class="d-flex align-items-center">' +
              '<a href="' + birthRecordView + full['id'] + '" class="text-body" data-bs-toggle="tooltip" data-bs-placement="top" title="Voir"><i class="mdi mdi-eye-outline mdi-20px mx-1"></i></a>' +
              '<a href="' + birthRecordView + full['id'] + '/edit" class="text-body" data-bs-toggle="tooltip" data-bs-placement="top" title="Modifier"><i class="mdi mdi-pencil-outline mdi-20px mx-1"></i></a>' +
              '<a href="javascript:;" class="text-body dropdown-toggle hide-arrow" data-bs-toggle="dropdown"><i class="mdi mdi-dots-vertical mdi-20px mx-1"></i></a>' +
              '<div class="dropdown-menu">' +
              '<a href="javascript:;" class="dropdown-item validate-record" data-id="' + full['id'] + '">Valider</a>' +
              '<a href="javascript:;" class="dropdown-item reject-record" data-id="' + full['id'] + '">Rejeter</a>' +
              '<div class="dropdown-divider"></div>' +
              '<a href="' + birthRecordView + full['id'] + '/pdf" class="dropdown-item">Télécharger PDF</a>' +
              '<a href="javascript:;" class="dropdown-item delete-record text-danger" data-id="' + full['id'] + '">Supprimer</a>' +
              '</div>' +
              '</div>'
            );
          }
        }
      ],
      order: [[1, 'desc']],
      dom:
        '<"row mx-2"' +
        '<"col-md-2"<"me-3"l>>' +
        '<"col-md-10"<"dt-action-buttons text-xl-end text-lg-start text-md-end text-start d-flex align-items-center justify-content-end flex-md-row flex-column mb-3 mb-md-0"fB>>' +
        '>t' +
        '<"row mx-2"' +
        '<"col-sm-12 col-md-6"i>' +
        '<"col-sm-12 col-md-6"p>' +
        '>',
      language: {
        sLengthMenu: '_MENU_',
        search: '',
        searchPlaceholder: 'Rechercher..',
        paginate: {
          sFirst: 'Premier',
          sLast: 'Dernier',
          sNext: 'Suivant',
          sPrevious: 'Précédent'
        },
        info: 'Affichage de _START_ à _END_ sur _TOTAL_ entrées',
        infoEmpty: 'Affichage de 0 à 0 sur 0 entrées',
        infoFiltered: '(filtré à partir de _MAX_ entrées au total)',
        emptyTable: 'Aucune donnée disponible dans le tableau',
        zeroRecords: 'Aucun enregistrement correspondant trouvé'
      },
      // Buttons with Dropdown
      buttons: [
        {
          extend: 'collection',
          className: 'btn btn-label-secondary dropdown-toggle mx-3',
          text: '<i class="mdi mdi-export-variant me-1"></i>Exporter',
          buttons: [
            {
              extend: 'print',
              text: '<i class="mdi mdi-printer-outline me-1" ></i>Imprimer',
              className: 'dropdown-item',
              exportOptions: {
                columns: [1, 2, 3, 4, 5, 6, 7],
                format: {
                  body: function (inner, coldex, rowdex) {
                    if (inner.length <= 0) return inner;
                    var el = $.parseHTML(inner);
                    var result = '';
                    $.each(el, function (index, item) {
                      if (item.classList !== undefined && item.classList.contains('birth-record-name')) {
                        result = result + item.lastChild.firstChild.textContent;
                      } else if (item.innerText === undefined) {
                        result = result + item.textContent;
                      } else result = result + item.innerText;
                    });
                    return result;
                  }
                }
              },
              customize: function (win) {
                $(win.document.body)
                  .css('color', headingColor)
                  .css('border-color', borderColor)
                  .css('background-color', bodyBg);
                $(win.document.body)
                  .find('table')
                  .addClass('compact')
                  .css('color', 'inherit')
                  .css('border-color', 'inherit')
                  .css('background-color', 'inherit');
              }
            },
            {
              extend: 'csv',
              text: '<i class="mdi mdi-file-document-outline me-1" ></i>Csv',
              className: 'dropdown-item',
              exportOptions: {
                columns: [1, 2, 3, 4, 5, 6, 7],
                format: {
                  body: function (inner, coldex, rowdex) {
                    if (inner.length <= 0) return inner;
                    var el = $.parseHTML(inner);
                    var result = '';
                    $.each(el, function (index, item) {
                      if (item.classList !== undefined && item.classList.contains('birth-record-name')) {
                        result = result + item.lastChild.firstChild.textContent;
                      } else if (item.innerText === undefined) {
                        result = result + item.textContent;
                      } else result = result + item.innerText;
                    });
                    return result;
                  }
                }
              }
            },
            {
              extend: 'excel',
              text: '<i class="mdi mdi-file-excel-outline me-1"></i>Excel',
              className: 'dropdown-item',
              exportOptions: {
                columns: [1, 2, 3, 4, 5, 6, 7],
                format: {
                  body: function (inner, coldex, rowdex) {
                    if (inner.length <= 0) return inner;
                    var el = $.parseHTML(inner);
                    var result = '';
                    $.each(el, function (index, item) {
                      if (item.classList !== undefined && item.classList.contains('birth-record-name')) {
                        result = result + item.lastChild.firstChild.textContent;
                      } else if (item.innerText === undefined) {
                        result = result + item.textContent;
                      } else result = result + item.innerText;
                    });
                    return result;
                  }
                }
              }
            },
            {
              extend: 'pdf',
              text: '<i class="mdi mdi-file-pdf-box me-1"></i>Pdf',
              className: 'dropdown-item',
              exportOptions: {
                columns: [1, 2, 3, 4, 5, 6, 7],
                format: {
                  body: function (inner, coldex, rowdex) {
                    if (inner.length <= 0) return inner;
                    var el = $.parseHTML(inner);
                    var result = '';
                    $.each(el, function (index, item) {
                      if (item.classList !== undefined && item.classList.contains('birth-record-name')) {
                        result = result + item.lastChild.firstChild.textContent;
                      } else if (item.innerText === undefined) {
                        result = result + item.textContent;
                      } else result = result + item.innerText;
                    });
                    return result;
                  }
                }
              }
            },
            {
              extend: 'copy',
              text: '<i class="mdi mdi-content-copy me-1"></i>Copier',
              className: 'dropdown-item',
              exportOptions: {
                columns: [1, 2, 3, 4, 5, 6, 7],
                format: {
                  body: function (inner, coldex, rowdex) {
                    if (inner.length <= 0) return inner;
                    var el = $.parseHTML(inner);
                    var result = '';
                    $.each(el, function (index, item) {
                      if (item.classList !== undefined && item.classList.contains('birth-record-name')) {
                        result = result + item.lastChild.firstChild.textContent;
                      } else if (item.innerText === undefined) {
                        result = result + item.textContent;
                      } else result = result + item.innerText;
                    });
                    return result;
                  }
                }
              }
            }
          ]
        },
        {
          text: '<i class="mdi mdi-plus me-0 me-sm-1"></i><span class="d-none d-sm-inline-block">Ajouter Acte</span>',
          className: 'add-new btn btn-primary',
          attr: {
            'data-bs-toggle': 'modal',
            'data-bs-target': '#addBirthRecordModal'
          }
        }
      ],
      // For responsive popup
      responsive: {
        details: {
          display: $.fn.dataTable.Responsive.display.modal({
            header: function (row) {
              var data = row.data();
              return 'Détails de ' + data['prenom_enfant'] + ' ' + data['nom_enfant'];
            }
          }),
          type: 'column',
          renderer: function (api, rowIdx, columns) {
            var data = $.map(columns, function (col, i) {
              return col.columnIndex !== 6
                ? '<tr data-dt-row="' +
                    col.rowIdx +
                    '" data-dt-column="' +
                    col.columnIndex +
                    '">' +
                    '<td>' +
                    col.title +
                    ':' +
                    '</td> ' +
                    '<td>' +
                    col.data +
                    '</td>' +
                    '</tr>'
                : '';
            }).join('');

            return data ? $('<table class="table"/><tbody />').append(data) : false;
          }
        }
      },
      initComplete: function () {
        // Adding status filter once table initialized
        this.api()
          .columns(6)
          .every(function () {
            var column = this;
            var select = $('#BirthRecordStatus');
            select.on('change', function () {
              var val = $.fn.dataTable.util.escapeRegex($(this).val());
              column.search(val ? '^' + val + '$' : '', true, false).draw();
            });
          });
        
        // Adding year filter
        this.api()
          .columns(3)
          .every(function () {
            var column = this;
            var select = $('#BirthRecordYear');
            select.on('change', function () {
              var val = $.fn.dataTable.util.escapeRegex($(this).val());
              column.search(val ? val : '', true, false).draw();
            });
          });
          
        // Adding center filter
        this.api()
          .columns(5)
          .every(function () {
            var column = this;
            var select = $('#BirthRecordCenter');
            select.on('change', function () {
              var val = $.fn.dataTable.util.escapeRegex($(this).val());
              column.search(val ? val : '', true, false).draw();
            });
          });
      }
    });
  }

  // Delete Record
  $(document).on('click', '.delete-record', function () {
    var birthRecordId = $(this).data('id');
    
    Swal.fire({
      title: 'Êtes-vous sûr?',
      text: "Vous ne pourrez pas revenir en arrière!",
      icon: 'warning',
      showCancelButton: true,
      confirmButtonText: 'Oui, supprimer!',
      cancelButtonText: 'Annuler',
      customClass: {
        confirmButton: 'btn btn-primary me-3',
        cancelButton: 'btn btn-label-secondary'
      },
      buttonsStyling: false
    }).then(function (result) {
      if (result.value) {
        // Delete the record
        $.ajax({
          url: baseUrl + 'birth-records/' + birthRecordId,
          type: 'DELETE',
          headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
          },
          success: function(response) {
            dt_birth_records.ajax.reload();
            Swal.fire({
              icon: 'success',
              title: 'Supprimé!',
              text: 'L\'acte a été supprimé.',
              customClass: {
                confirmButton: 'btn btn-success'
              }
            });
          },
          error: function(xhr) {
            Swal.fire({
              icon: 'error',
              title: 'Erreur!',
              text: 'Une erreur est survenue lors de la suppression.',
              customClass: {
                confirmButton: 'btn btn-success'
              }
            });
          }
        });
      }
    });
  });

  // Validate Record
  $(document).on('click', '.validate-record', function () {
    var birthRecordId = $(this).data('id');
    $('#validateModal').modal('show');
    
    $('#validateForm').off('submit').on('submit', function(e) {
      e.preventDefault();
      
      $.ajax({
        url: baseUrl + 'birth-records/' + birthRecordId + '/validate',
        type: 'POST',
        headers: {
          'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        data: {
          validation_notes: $('#validation_notes').val()
        },
        success: function(response) {
          $('#validateModal').modal('hide');
          dt_birth_records.ajax.reload();
          
          Swal.fire({
            icon: 'success',
            title: 'Validé!',
            text: 'L\'acte a été validé avec succès.',
            customClass: {
              confirmButton: 'btn btn-success'
            }
          });
        },
        error: function(xhr) {
          Swal.fire({
            icon: 'error',
            title: 'Erreur!',
            text: 'Une erreur est survenue lors de la validation.',
            customClass: {
              confirmButton: 'btn btn-success'
            }
          });
        }
      });
    });
  });

  // Reject Record
  $(document).on('click', '.reject-record', function () {
    var birthRecordId = $(this).data('id');
    $('#rejectModal').modal('show');
    
    $('#rejectForm').off('submit').on('submit', function(e) {
      e.preventDefault();
      
      if (!$('#rejection_reason').val()) {
        return;
      }
      
      $.ajax({
        url: baseUrl + 'birth-records/' + birthRecordId + '/reject',
        type: 'POST',
        headers: {
          'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        data: {
          rejection_reason: $('#rejection_reason').val()
        },
        success: function(response) {
          $('#rejectModal').modal('hide');
          dt_birth_records.ajax.reload();
          
          Swal.fire({
            icon: 'success',
            title: 'Rejeté!',
            text: 'L\'acte a été rejeté.',
            customClass: {
              confirmButton: 'btn btn-success'
            }
          });
        },
        error: function(xhr) {
          Swal.fire({
            icon: 'error',
            title: 'Erreur!',
            text: 'Une erreur est survenue lors du rejet.',
            customClass: {
              confirmButton: 'btn btn-success'
            }
          });
        }
      });
    });
  });

  // Add new birth record form validation
  const addBirthRecordForm = document.getElementById('addBirthRecordForm');

  // Birth Record form validation
  const fv = FormValidation.formValidation(addBirthRecordForm, {
    fields: {
      annee_registre: {
        validators: {
          notEmpty: {
            message: 'L\'année du registre est requise'
          },
          between: {
            min: 1960,
            max: new Date().getFullYear(),
            message: 'L\'année doit être entre 1960 et ' + new Date().getFullYear()
          }
        }
      },
      numero_registre: {
        validators: {
          notEmpty: {
            message: 'Le numéro du registre est requis'
          },
          integer: {
            message: 'Le numéro doit être un entier'
          }
        }
      },
      prenom_enfant: {
        validators: {
          notEmpty: {
            message: 'Le prénom de l\'enfant est requis'
          }
        }
      },
      nom_enfant: {
        validators: {
          notEmpty: {
            message: 'Le nom de l\'enfant est requis'
          }
        }
      },
      date_naissance: {
        validators: {
          notEmpty: {
            message: 'La date de naissance est requise'
          },
          date: {
            format: 'YYYY-MM-DD',
            message: 'La date n\'est pas valide'
          }
        }
      },
      sexe: {
        validators: {
          notEmpty: {
            message: 'Le sexe est requis'
          }
        }
      },
      lieu_naissance: {
        validators: {
          notEmpty: {
            message: 'Le lieu de naissance est requis'
          }
        }
      },
      prenom_mere: {
        validators: {
          notEmpty: {
            message: 'Le prénom de la mère est requis'
          }
        }
      },
      nom_mere: {
        validators: {
          notEmpty: {
            message: 'Le nom de la mère est requis'
          }
        }
      }
    },
    plugins: {
      trigger: new FormValidation.plugins.Trigger(),
      bootstrap5: new FormValidation.plugins.Bootstrap5({
        eleValidClass: '',
        rowSelector: '.col-12, .col-md-6'
      }),
      submitButton: new FormValidation.plugins.SubmitButton(),
      autoFocus: new FormValidation.plugins.AutoFocus()
    }
  }).on('core.form.valid', function () {
    // Send ajax request
    $.ajax({
      url: baseUrl + 'birth-records',
      type: 'POST',
      headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      },
      data: $(addBirthRecordForm).serialize(),
      success: function(response) {
        dt_birth_records.ajax.reload();
        $('#addBirthRecordModal').modal('hide');
        
        // Reset form
        fv.resetForm(true);
        
        Swal.fire({
          icon: 'success',
          title: 'Ajouté!',
          text: 'L\'acte de naissance a été ajouté avec succès.',
          customClass: {
            confirmButton: 'btn btn-success'
          }
        });
      },
      error: function(xhr) {
        var errors = xhr.responseJSON.errors;
        if (errors) {
          Object.keys(errors).forEach(function(key) {
            fv.updateFieldStatus(key, 'Invalid', 'notEmpty');
          });
        }
        
        Swal.fire({
          icon: 'error',
          title: 'Erreur!',
          text: 'Une erreur est survenue lors de l\'ajout.',
          customClass: {
            confirmButton: 'btn btn-success'
          }
        });
      }
    });
  });

  // Clear form on modal close
  $('#addBirthRecordModal').on('hidden.bs.modal', function () {
    fv.resetForm(true);
  });
});
