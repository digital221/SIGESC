/**
 * Birth Records Create Form (jQuery)
 */

'use strict';

$(function () {
  const birthRecordForm = document.getElementById('birthRecordForm');
  const numberedStepper = document.querySelector('.wizard-numbered');
  let currentStep = 0;
  let ocrData = null;

  // Initialize stepper
  if (typeof numberedStepper !== undefined && numberedStepper !== null) {
    const wizardNumbered = new Stepper(numberedStepper, {
      linear: false
    });

    // Handle next button click
    $(numberedStepper).on('click', '.btn-next', function () {
      if (validateCurrentStep()) {
        wizardNumbered.next();
        updatePreview();
      }
    });

    // Handle previous button click
    $(numberedStepper).on('click', '.btn-prev', function () {
      wizardNumbered.previous();
    });
  }

  // Initialize flatpickr for date
  if (document.querySelector('.flatpickr-date')) {
    flatpickr('.flatpickr-date', {
      dateFormat: 'd/m/Y',
      locale: 'fr'
    });
  }

  // Initialize select2
  if ($('.form-select').length) {
    $('.form-select').select2({
      placeholder: 'Sélectionner une option'
    });
  }

  // Form validation
  const fv = FormValidation.formValidation(birthRecordForm, {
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
            message: 'Le numéro doit être un entier positif'
          },
          greaterThan: {
            min: 1,
            message: 'Le numéro doit être supérieur à 0'
          }
        }
      },
      prenom_enfant: {
        validators: {
          notEmpty: {
            message: 'Le prénom de l\'enfant est requis'
          },
          stringLength: {
            min: 2,
            max: 50,
            message: 'Le prénom doit contenir entre 2 et 50 caractères'
          }
        }
      },
      nom_enfant: {
        validators: {
          notEmpty: {
            message: 'Le nom de l\'enfant est requis'
          },
          stringLength: {
            min: 2,
            max: 50,
            message: 'Le nom doit contenir entre 2 et 50 caractères'
          }
        }
      },
      date_naissance: {
        validators: {
          notEmpty: {
            message: 'La date de naissance est requise'
          },
          date: {
            format: 'DD/MM/YYYY',
            message: 'La date n\'est pas valide (format: jj/mm/aaaa)'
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
        rowSelector: '.col-12, .col-sm-6'
      }),
      submitButton: new FormValidation.plugins.SubmitButton(),
      autoFocus: new FormValidation.plugins.AutoFocus()
    }
  }).on('core.form.valid', function () {
    // Show loading
    Swal.fire({
      title: 'Enregistrement en cours...',
      allowOutsideClick: false,
      didOpen: () => {
        Swal.showLoading();
      }
    });

    // Submit form via AJAX
    $.ajax({
      url: $(birthRecordForm).attr('action'),
      type: 'POST',
      data: new FormData(birthRecordForm),
      processData: false,
      contentType: false,
      headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      },
      success: function(response) {
        Swal.fire({
          icon: 'success',
          title: 'Acte Enregistré!',
          text: 'L\'acte de naissance a été enregistré avec succès.',
          confirmButtonText: 'Voir l\'acte',
          showCancelButton: true,
          cancelButtonText: 'Créer un autre',
          customClass: {
            confirmButton: 'btn btn-primary',
            cancelButton: 'btn btn-label-secondary'
          }
        }).then((result) => {
          if (result.isConfirmed) {
            window.location.href = baseUrl + 'birth-records/' + response.id;
          } else {
            // Reset form for new entry
            birthRecordForm.reset();
            fv.resetForm(true);
            wizardNumbered.to(1);
            updatePreview();
          }
        });
      },
      error: function(xhr) {
        let errorMessage = 'Une erreur est survenue lors de l\'enregistrement.';
        
        if (xhr.responseJSON && xhr.responseJSON.errors) {
          const errors = xhr.responseJSON.errors;
          errorMessage = Object.values(errors).flat().join('<br>');
          
          // Update form validation
          Object.keys(errors).forEach(function(field) {
            fv.updateFieldStatus(field, 'Invalid', 'notEmpty');
          });
        }

        Swal.fire({
          icon: 'error',
          title: 'Erreur!',
          html: errorMessage,
          customClass: {
            confirmButton: 'btn btn-primary'
          }
        });
      }
    });
  });

  // Validate current step
  function validateCurrentStep() {
    const activeStep = $('.bs-stepper-content .content.active, .bs-stepper-content .content.dstepper-block');
    const stepId = activeStep.attr('id');
    let isValid = true;

    switch (stepId) {
      case 'registre-info':
        isValid = validateFields(['annee_registre', 'numero_registre']);
        break;
      case 'enfant-info':
        isValid = validateFields(['prenom_enfant', 'nom_enfant', 'date_naissance', 'sexe', 'lieu_naissance']);
        break;
      case 'parents-info':
        isValid = validateFields(['prenom_mere', 'nom_mere']);
        break;
      case 'localisation-info':
        isValid = true; // All fields are optional in this step
        break;
    }

    return isValid;
  }

  // Validate specific fields
  function validateFields(fields) {
    let isValid = true;
    fields.forEach(function(field) {
      const result = fv.validateField(field);
      if (result === 'Invalid') {
        isValid = false;
      }
    });
    return isValid;
  }

  // Update preview in real-time
  function updatePreview() {
    const annee = $('#annee_registre').val();
    const numero = $('#numero_registre').val();
    const prenomEnfant = $('#prenom_enfant').val();
    const nomEnfant = $('#nom_enfant').val();
    const dateNaissance = $('#date_naissance').val();
    const sexe = $('#sexe').val();
    const lieuNaissance = $('#lieu_naissance').val();
    const prenomMere = $('#prenom_mere').val();
    const nomMere = $('#nom_mere').val();
    const prenomPere = $('#prenom_pere').val();
    const nomPere = $('#nom_pere').val();

    // Update reference
    if (annee && numero) {
      $('#preview-reference').text(annee + '-' + String(numero).padStart(4, '0'));
    } else {
      $('#preview-reference').text('-');
    }

    // Update child name
    if (prenomEnfant && nomEnfant) {
      $('#preview-child').text(prenomEnfant + ' ' + nomEnfant);
    } else {
      $('#preview-child').text('-');
    }

    // Update date
    $('#preview-date').text(dateNaissance || '-');

    // Update gender
    if (sexe) {
      $('#preview-gender').text(sexe === 'masculin' ? 'Masculin' : 'Féminin');
    } else {
      $('#preview-gender').text('-');
    }

    // Update place
    $('#preview-place').text(lieuNaissance || '-');

    // Update mother
    if (prenomMere && nomMere) {
      $('#preview-mother').text(prenomMere + ' ' + nomMere);
    } else {
      $('#preview-mother').text('-');
    }

    // Update father
    if (prenomPere && nomPere) {
      $('#preview-father').text(prenomPere + ' ' + nomPere);
    } else {
      $('#preview-father').text('Non renseigné');
    }

    // Enable PDF preview if enough data
    const hasBasicData = prenomEnfant && nomEnfant && dateNaissance && sexe && prenomMere && nomMere;
    $('#previewPdf').prop('disabled', !hasBasicData);
  }

  // Real-time preview updates
  $('#birthRecordForm input, #birthRecordForm select').on('input change', function() {
    updatePreview();
  });

  // OCR functionality
  $('#ocr_document').on('change', function() {
    const file = this.files[0];
    if (file) {
      $('#processOcr').prop('disabled', false);
    } else {
      $('#processOcr').prop('disabled', true);
      $('#ocrResults').hide();
    }
  });

  $('#processOcr').on('click', function() {
    const fileInput = document.getElementById('ocr_document');
    const file = fileInput.files[0];
    
    if (!file) {
      Swal.fire({
        icon: 'warning',
        title: 'Aucun fichier',
        text: 'Veuillez sélectionner un fichier PDF.',
        customClass: {
          confirmButton: 'btn btn-primary'
        }
      });
      return;
    }

    // Show loading
    $(this).prop('disabled', true).html('<i class="spinner-border spinner-border-sm me-1"></i>Extraction...');

    // Create FormData
    const formData = new FormData();
    formData.append('pdf_file', file);

    // Send OCR request
    $.ajax({
      url: baseUrl + 'birth-records/import/ocr',
      type: 'POST',
      data: formData,
      processData: false,
      contentType: false,
      headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      },
      success: function(response) {
        if (response.success) {
          ocrData = response.data;
          $('#ocrConfidence').text(Math.round(response.confidence));
          $('#ocrResults').show();
          
          Swal.fire({
            icon: 'success',
            title: 'Extraction Réussie!',
            text: `Données extraites avec ${Math.round(response.confidence)}% de confiance.`,
            customClass: {
              confirmButton: 'btn btn-primary'
            }
          });
        }
      },
      error: function(xhr) {
        Swal.fire({
          icon: 'error',
          title: 'Erreur OCR',
          text: 'Impossible d\'extraire les données du document.',
          customClass: {
            confirmButton: 'btn btn-primary'
          }
        });
      },
      complete: function() {
        $('#processOcr').prop('disabled', false).html('<i class="mdi mdi-eye-outline me-1"></i>Extraire les Données');
      }
    });
  });

  // Apply OCR data to form
  $('#applyOcrData').on('click', function() {
    if (!ocrData) return;

    // Fill form fields with OCR data
    Object.keys(ocrData).forEach(function(key) {
      const field = $('#' + key);
      if (field.length && ocrData[key]) {
        field.val(ocrData[key]).trigger('change');
      }
    });

    // Update preview
    updatePreview();

    // Show success message
    Swal.fire({
      icon: 'success',
      title: 'Données Appliquées!',
      text: 'Les données OCR ont été appliquées au formulaire.',
      timer: 2000,
      showConfirmButton: false
    });

    // Hide OCR results
    $('#ocrResults').hide();
  });

  // PDF preview functionality
  $('#previewPdf').on('click', function() {
    // Collect current form data
    const formData = {
      annee_registre: $('#annee_registre').val(),
      numero_registre: $('#numero_registre').val(),
      prenom_enfant: $('#prenom_enfant').val(),
      nom_enfant: $('#nom_enfant').val(),
      date_naissance: $('#date_naissance').val(),
      heure_naissance: $('#heure_naissance').val(),
      sexe: $('#sexe').val(),
      lieu_naissance: $('#lieu_naissance').val(),
      prenom_pere: $('#prenom_pere').val(),
      nom_pere: $('#nom_pere').val(),
      prenom_mere: $('#prenom_mere').val(),
      nom_mere: $('#nom_mere').val(),
      centre: $('#centre').val(),
      commune: $('#commune').val(),
      ville: $('#ville').val(),
      region: $('#region').val()
    };

    // Generate preview PDF
    $.ajax({
      url: baseUrl + 'birth-records/preview-pdf',
      type: 'POST',
      data: formData,
      headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      },
      xhrFields: {
        responseType: 'blob'
      },
      success: function(data) {
        const blob = new Blob([data], { type: 'application/pdf' });
        const url = window.URL.createObjectURL(blob);
        window.open(url, '_blank');
      },
      error: function() {
        Swal.fire({
          icon: 'error',
          title: 'Erreur',
          text: 'Impossible de générer l\'aperçu PDF.',
          customClass: {
            confirmButton: 'btn btn-primary'
          }
        });
      }
    });
  });

  // Auto-save functionality (every 30 seconds)
  let autoSaveTimer;
  
  function startAutoSave() {
    autoSaveTimer = setInterval(function() {
      const formData = new FormData(birthRecordForm);
      formData.append('auto_save', '1');
      
      $.ajax({
        url: baseUrl + 'birth-records/auto-save',
        type: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        headers: {
          'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        success: function(response) {
          // Show subtle success indicator
          const indicator = $('<span class="badge bg-success ms-2">Sauvegardé</span>');
          $('.card-header h5').append(indicator);
          setTimeout(() => indicator.fadeOut(), 2000);
        }
      });
    }, 30000); // 30 seconds
  }

  function stopAutoSave() {
    if (autoSaveTimer) {
      clearInterval(autoSaveTimer);
    }
  }

  // Start auto-save when user starts typing
  $('#birthRecordForm input, #birthRecordForm select, #birthRecordForm textarea').one('input change', function() {
    startAutoSave();
  });

  // Stop auto-save on form submit or page unload
  $(birthRecordForm).on('submit', stopAutoSave);
  $(window).on('beforeunload', stopAutoSave);

  // Initialize preview
  updatePreview();

  // Keyboard shortcuts
  $(document).on('keydown', function(e) {
    // Ctrl + S to save
    if (e.ctrlKey && e.key === 's') {
      e.preventDefault();
      $(birthRecordForm).submit();
    }
    
    // Ctrl + Right Arrow to next step
    if (e.ctrlKey && e.key === 'ArrowRight') {
      e.preventDefault();
      $('.btn-next:visible').click();
    }
    
    // Ctrl + Left Arrow to previous step
    if (e.ctrlKey && e.key === 'ArrowLeft') {
      e.preventDefault();
      $('.btn-prev:visible').click();
    }
  });

  // Show keyboard shortcuts help
  $(document).on('keydown', function(e) {
    if (e.key === 'F1') {
      e.preventDefault();
      Swal.fire({
        title: 'Raccourcis Clavier',
        html: `
          <div class="text-start">
            <p><kbd>Ctrl + S</kbd> : Enregistrer l'acte</p>
            <p><kbd>Ctrl + →</kbd> : Étape suivante</p>
            <p><kbd>Ctrl + ←</kbd> : Étape précédente</p>
            <p><kbd>F1</kbd> : Afficher cette aide</p>
          </div>
        `,
        customClass: {
          confirmButton: 'btn btn-primary'
        }
      });
    }
  });
});
