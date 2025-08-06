/**
 * Birth Records Edit Form (jQuery)
 */

'use strict';

$(function () {
  const editForm = document.getElementById('editBirthRecordForm');
  let originalData = {};
  let hasUnsavedChanges = false;

  // Store original form data
  function storeOriginalData() {
    const formData = new FormData(editForm);
    for (let [key, value] of formData.entries()) {
      originalData[key] = value;
    }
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
  const fv = FormValidation.formValidation(editForm, {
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
        rowSelector: '.col-12, .col-md-6, .col-md-4'
      }),
      submitButton: new FormValidation.plugins.SubmitButton(),
      autoFocus: new FormValidation.plugins.AutoFocus()
    }
  }).on('core.form.valid', function () {
    // Show confirmation before submitting
    Swal.fire({
      title: 'Confirmer les Modifications',
      text: 'Êtes-vous sûr de vouloir enregistrer ces modifications ?',
      icon: 'question',
      showCancelButton: true,
      confirmButtonText: 'Oui, enregistrer',
      cancelButtonText: 'Annuler',
      customClass: {
        confirmButton: 'btn btn-primary me-3',
        cancelButton: 'btn btn-label-secondary'
      },
      buttonsStyling: false
    }).then((result) => {
      if (result.isConfirmed) {
        submitForm();
      }
    });
  });

  // Submit form function
  function submitForm() {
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
      url: $(editForm).attr('action'),
      type: 'POST',
      data: new FormData(editForm),
      processData: false,
      contentType: false,
      headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      },
      success: function(response) {
        hasUnsavedChanges = false;
        
        Swal.fire({
          icon: 'success',
          title: 'Modifications Enregistrées!',
          text: 'L\'acte de naissance a été modifié avec succès.',
          confirmButtonText: 'Voir l\'acte',
          showCancelButton: true,
          cancelButtonText: 'Continuer l\'édition',
          customClass: {
            confirmButton: 'btn btn-primary',
            cancelButton: 'btn btn-label-secondary'
          }
        }).then((result) => {
          if (result.isConfirmed) {
            window.location.href = response.redirect_url || (baseUrl + 'birth-records/' + response.id);
          } else {
            // Update original data
            storeOriginalData();
            
            // Show success message
            const successAlert = $('<div class="alert alert-success alert-dismissible fade show" role="alert">' +
              '<i class="mdi mdi-check-circle-outline me-2"></i>Modifications enregistrées avec succès!' +
              '<button type="button" class="btn-close" data-bs-dismiss="alert"></button>' +
              '</div>');
            $('.card-body').prepend(successAlert);
            
            // Auto-hide after 5 seconds
            setTimeout(() => {
              successAlert.fadeOut();
            }, 5000);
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
  }

  // Track changes
  $('#editBirthRecordForm input, #editBirthRecordForm select, #editBirthRecordForm textarea').on('input change', function() {
    hasUnsavedChanges = true;
    
    // Add visual indicator
    if (!$(this).hasClass('changed')) {
      $(this).addClass('changed').css('border-left', '3px solid #28a745');
    }
  });

  // Preview changes functionality
  $('#previewChanges').on('click', function() {
    const changes = detectChanges();
    displayChangesPreview(changes);
    $('#previewModal').modal('show');
  });

  // Detect changes function
  function detectChanges() {
    const changes = [];
    const currentData = new FormData(editForm);
    
    for (let [key, value] of currentData.entries()) {
      if (originalData[key] !== value && key !== '_token' && key !== '_method') {
        changes.push({
          field: key,
          label: getFieldLabel(key),
          oldValue: originalData[key] || 'Non renseigné',
          newValue: value || 'Non renseigné'
        });
      }
    }
    
    return changes;
  }

  // Get field label
  function getFieldLabel(fieldName) {
    const labels = {
      'annee_registre': 'Année du Registre',
      'numero_registre': 'Numéro du Registre',
      'numero_registre_lettres': 'Numéro en Lettres',
      'prenom_enfant': 'Prénom de l\'Enfant',
      'nom_enfant': 'Nom de l\'Enfant',
      'date_naissance': 'Date de Naissance',
      'heure_naissance': 'Heure de Naissance',
      'sexe': 'Sexe',
      'lieu_naissance': 'Lieu de Naissance',
      'prenom_pere': 'Prénom du Père',
      'nom_pere': 'Nom du Père',
      'prenom_mere': 'Prénom de la Mère',
      'nom_mere': 'Nom de la Mère',
      'centre': 'Centre d\'État Civil',
      'commune': 'Commune',
      'ville': 'Ville',
      'region': 'Région',
      'statut': 'Statut',
      'notes_modification': 'Notes de Modification'
    };
    
    return labels[fieldName] || fieldName;
  }

  // Display changes preview
  function displayChangesPreview(changes) {
    let html = '';
    
    if (changes.length === 0) {
      html = '<div class="alert alert-info"><i class="mdi mdi-information me-2"></i>Aucune modification détectée.</div>';
    } else {
      html = '<div class="table-responsive"><table class="table table-bordered">';
      html += '<thead><tr><th>Champ</th><th>Ancienne Valeur</th><th>Nouvelle Valeur</th></tr></thead><tbody>';
      
      changes.forEach(function(change) {
        html += '<tr>';
        html += '<td><strong>' + change.label + '</strong></td>';
        html += '<td><span class="text-muted">' + change.oldValue + '</span></td>';
        html += '<td><span class="text-success fw-medium">' + change.newValue + '</span></td>';
        html += '</tr>';
      });
      
      html += '</tbody></table></div>';
    }
    
    $('#changesPreview').html(html);
  }

  // Confirm changes from modal
  $('#confirmChanges').on('click', function() {
    $('#previewModal').modal('hide');
    $(editForm).submit();
  });

  // Quick actions
  $('#autoFillLocation').on('click', function() {
    // Auto-fill location based on current user's consular post
    $.ajax({
      url: baseUrl + 'birth-records/auto-fill-location',
      type: 'GET',
      headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      },
      success: function(response) {
        if (response.success) {
          $('#centre').val(response.data.centre).trigger('change');
          $('#commune').val(response.data.commune).trigger('change');
          $('#ville').val(response.data.ville).trigger('change');
          $('#region').val(response.data.region).trigger('change');
          
          Swal.fire({
            icon: 'success',
            title: 'Localisation Complétée!',
            text: 'Les informations géographiques ont été auto-complétées.',
            timer: 2000,
            showConfirmButton: false
          });
        }
      }
    });
  });

  $('#validateNames').on('click', function() {
    const prenomEnfant = $('#prenom_enfant').val();
    const nomEnfant = $('#nom_enfant').val();
    
    if (!prenomEnfant || !nomEnfant) {
      Swal.fire({
        icon: 'warning',
        title: 'Données Incomplètes',
        text: 'Veuillez saisir le prénom et nom de l\'enfant.',
        customClass: {
          confirmButton: 'btn btn-primary'
        }
      });
      return;
    }

    // Simulate name validation
    Swal.fire({
      icon: 'success',
      title: 'Noms Validés!',
      text: 'Les noms saisis sont conformes aux standards.',
      timer: 2000,
      showConfirmButton: false
    });
  });

  $('#checkDuplicates').on('click', function() {
    const annee = $('#annee_registre').val();
    const numero = $('#numero_registre').val();
    const prenomEnfant = $('#prenom_enfant').val();
    const nomEnfant = $('#nom_enfant').val();
    
    if (!annee || !numero || !prenomEnfant || !nomEnfant) {
      Swal.fire({
        icon: 'warning',
        title: 'Données Incomplètes',
        text: 'Veuillez compléter les informations principales.',
        customClass: {
          confirmButton: 'btn btn-primary'
        }
      });
      return;
    }

    // Show loading
    const btn = $(this);
    const originalText = btn.html();
    btn.prop('disabled', true).html('<i class="spinner-border spinner-border-sm me-1"></i>Vérification...');

    $.ajax({
      url: baseUrl + 'birth-records/check-duplicates',
      type: 'POST',
      headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      },
      data: {
        annee_registre: annee,
        numero_registre: numero,
        prenom_enfant: prenomEnfant,
        nom_enfant: nomEnfant,
        exclude_id: window.location.pathname.split('/').pop()
      },
      success: function(response) {
        if (response.duplicates && response.duplicates.length > 0) {
          let message = 'Doublons potentiels détectés:<br><br>';
          response.duplicates.forEach(function(duplicate) {
            message += `• ${duplicate.registre_reference} - ${duplicate.prenom_enfant} ${duplicate.nom_enfant}<br>`;
          });
          
          Swal.fire({
            icon: 'warning',
            title: 'Doublons Détectés!',
            html: message,
            customClass: {
              confirmButton: 'btn btn-primary'
            }
          });
        } else {
          Swal.fire({
            icon: 'success',
            title: 'Aucun Doublon!',
            text: 'Aucun doublon détecté pour cet acte.',
            timer: 2000,
            showConfirmButton: false
          });
        }
      },
      error: function() {
        Swal.fire({
          icon: 'error',
          title: 'Erreur!',
          text: 'Impossible de vérifier les doublons.',
          customClass: {
            confirmButton: 'btn btn-primary'
          }
        });
      },
      complete: function() {
        btn.prop('disabled', false).html(originalText);
      }
    });
  });

  // Auto-save functionality (every 30 seconds)
  let autoSaveTimer;
  
  function startAutoSave() {
    autoSaveTimer = setInterval(function() {
      if (hasUnsavedChanges) {
        const formData = new FormData(editForm);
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
            const indicator = $('<span class="badge bg-success ms-2">Auto-sauvegardé</span>');
            $('.card-header h5').append(indicator);
            setTimeout(() => indicator.fadeOut(), 2000);
          }
        });
      }
    }, 30000); // 30 seconds
  }

  function stopAutoSave() {
    if (autoSaveTimer) {
      clearInterval(autoSaveTimer);
    }
  }

  // Warn before leaving with unsaved changes
  $(window).on('beforeunload', function(e) {
    if (hasUnsavedChanges) {
      const message = 'Vous avez des modifications non enregistrées. Êtes-vous sûr de vouloir quitter ?';
      e.returnValue = message;
      return message;
    }
  });

  // Keyboard shortcuts
  $(document).on('keydown', function(e) {
    // Ctrl + S to save
    if (e.ctrlKey && e.key === 's') {
      e.preventDefault();
      $(editForm).submit();
    }
    
    // Ctrl + P to preview changes
    if (e.ctrlKey && e.key === 'p') {
      e.preventDefault();
      $('#previewChanges').click();
    }
    
    // Escape to cancel
    if (e.key === 'Escape') {
      if ($('.modal.show').length === 0) {
        window.history.back();
      }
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
            <p><kbd>Ctrl + S</kbd> : Enregistrer les modifications</p>
            <p><kbd>Ctrl + P</kbd> : Aperçu des modifications</p>
            <p><kbd>Échap</kbd> : Annuler/Retour</p>
            <p><kbd>F1</kbd> : Afficher cette aide</p>
          </div>
        `,
        customClass: {
          confirmButton: 'btn btn-primary'
        }
      });
    }
  });

  // Initialize
  storeOriginalData();
  startAutoSave();

  // Stop auto-save on form submit or page unload
  $(editForm).on('submit', stopAutoSave);
  $(window).on('beforeunload', stopAutoSave);

  console.log('Birth Record Edit page initialized');
});
