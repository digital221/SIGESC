/**
 * Birth Records Show (jQuery)
 */

'use strict';

$(function () {
  // Get birth record ID from URL
  const pathArray = window.location.pathname.split('/');
  const birthRecordId = pathArray[pathArray.indexOf('birth-records') + 1];

  // Validate Record
  $(document).on('click', '.validate-record', function () {
    const recordId = $(this).data('id');
    $('#validateModal').modal('show');
    
    $('#validateForm').off('submit').on('submit', function(e) {
      e.preventDefault();
      
      // Show loading
      const submitBtn = $(this).find('button[type="submit"]');
      const originalText = submitBtn.html();
      submitBtn.prop('disabled', true).html('<i class="spinner-border spinner-border-sm me-1"></i>Validation...');
      
      $.ajax({
        url: baseUrl + 'birth-records/' + recordId + '/validate',
        type: 'POST',
        headers: {
          'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        data: {
          validation_notes: $('#validation_notes').val()
        },
        success: function(response) {
          $('#validateModal').modal('hide');
          
          Swal.fire({
            icon: 'success',
            title: 'Acte Validé!',
            text: 'L\'acte de naissance a été validé avec succès.',
            customClass: {
              confirmButton: 'btn btn-success'
            }
          }).then(() => {
            // Reload page to show updated status
            window.location.reload();
          });
        },
        error: function(xhr) {
          let errorMessage = 'Une erreur est survenue lors de la validation.';
          if (xhr.responseJSON && xhr.responseJSON.error) {
            errorMessage = xhr.responseJSON.error;
          }
          
          Swal.fire({
            icon: 'error',
            title: 'Erreur!',
            text: errorMessage,
            customClass: {
              confirmButton: 'btn btn-primary'
            }
          });
        },
        complete: function() {
          submitBtn.prop('disabled', false).html(originalText);
        }
      });
    });
  });

  // Reject Record
  $(document).on('click', '.reject-record', function () {
    const recordId = $(this).data('id');
    $('#rejectModal').modal('show');
    
    $('#rejectForm').off('submit').on('submit', function(e) {
      e.preventDefault();
      
      if (!$('#rejection_reason').val().trim()) {
        $('#rejection_reason').addClass('is-invalid');
        return;
      }
      
      // Show loading
      const submitBtn = $(this).find('button[type="submit"]');
      const originalText = submitBtn.html();
      submitBtn.prop('disabled', true).html('<i class="spinner-border spinner-border-sm me-1"></i>Rejet...');
      
      $.ajax({
        url: baseUrl + 'birth-records/' + recordId + '/reject',
        type: 'POST',
        headers: {
          'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        data: {
          rejection_reason: $('#rejection_reason').val()
        },
        success: function(response) {
          $('#rejectModal').modal('hide');
          
          Swal.fire({
            icon: 'success',
            title: 'Acte Rejeté!',
            text: 'L\'acte de naissance a été rejeté.',
            customClass: {
              confirmButton: 'btn btn-success'
            }
          }).then(() => {
            // Reload page to show updated status
            window.location.reload();
          });
        },
        error: function(xhr) {
          let errorMessage = 'Une erreur est survenue lors du rejet.';
          if (xhr.responseJSON && xhr.responseJSON.error) {
            errorMessage = xhr.responseJSON.error;
          }
          
          Swal.fire({
            icon: 'error',
            title: 'Erreur!',
            text: errorMessage,
            customClass: {
              confirmButton: 'btn btn-primary'
            }
          });
        },
        complete: function() {
          submitBtn.prop('disabled', false).html(originalText);
        }
      });
    });
  });

  // Delete Record
  $(document).on('click', '.delete-record', function () {
    const recordId = $(this).data('id');
    
    Swal.fire({
      title: 'Êtes-vous sûr?',
      text: "Cette action est irréversible!",
      icon: 'warning',
      showCancelButton: true,
      confirmButtonText: 'Oui, supprimer!',
      cancelButtonText: 'Annuler',
      customClass: {
        confirmButton: 'btn btn-danger me-3',
        cancelButton: 'btn btn-label-secondary'
      },
      buttonsStyling: false
    }).then(function (result) {
      if (result.value) {
        // Show loading
        Swal.fire({
          title: 'Suppression en cours...',
          allowOutsideClick: false,
          didOpen: () => {
            Swal.showLoading();
          }
        });

        // Delete the record
        $.ajax({
          url: baseUrl + 'birth-records/' + recordId,
          type: 'DELETE',
          headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
          },
          success: function(response) {
            Swal.fire({
              icon: 'success',
              title: 'Supprimé!',
              text: 'L\'acte a été supprimé avec succès.',
              customClass: {
                confirmButton: 'btn btn-success'
              }
            }).then(() => {
              // Redirect to index
              window.location.href = baseUrl + 'birth-records';
            });
          },
          error: function(xhr) {
            let errorMessage = 'Une erreur est survenue lors de la suppression.';
            if (xhr.responseJSON && xhr.responseJSON.error) {
              errorMessage = xhr.responseJSON.error;
            }
            
            Swal.fire({
              icon: 'error',
              title: 'Erreur!',
              text: errorMessage,
              customClass: {
                confirmButton: 'btn btn-primary'
              }
            });
          }
        });
      }
    });
  });

  // Clear validation errors on modal close
  $('#validateModal, #rejectModal').on('hidden.bs.modal', function () {
    $(this).find('form')[0].reset();
    $(this).find('.is-invalid').removeClass('is-invalid');
  });

  // Real-time validation for rejection reason
  $('#rejection_reason').on('input', function() {
    if ($(this).val().trim()) {
      $(this).removeClass('is-invalid');
    }
  });

  // Print functionality
  $(document).on('click', '.print-record', function() {
    window.print();
  });

  // Export functionality
  $(document).on('click', '.export-excel', function() {
    window.location.href = baseUrl + 'birth-records/' + birthRecordId + '/export?format=excel';
  });

  $(document).on('click', '.export-pdf', function() {
    window.location.href = baseUrl + 'birth-records/' + birthRecordId + '/export?format=pdf';
  });

  // Share functionality
  $(document).on('click', '.share-record', function() {
    if (navigator.share) {
      navigator.share({
        title: 'Acte de Naissance - SIGESC',
        text: 'Consultation d\'un acte de naissance',
        url: window.location.href
      });
    } else {
      // Fallback: copy URL to clipboard
      navigator.clipboard.writeText(window.location.href).then(function() {
        Swal.fire({
          icon: 'success',
          title: 'Lien copié!',
          text: 'Le lien a été copié dans le presse-papiers',
          timer: 2000,
          showConfirmButton: false
        });
      });
    }
  });

  // Keyboard shortcuts
  $(document).on('keydown', function(e) {
    // Ctrl + E to edit
    if (e.ctrlKey && e.key === 'e') {
      e.preventDefault();
      const editBtn = $('a[href*="/edit"]');
      if (editBtn.length) {
        window.location.href = editBtn.attr('href');
      }
    }
    
    // Ctrl + P to print/download PDF
    if (e.ctrlKey && e.key === 'p') {
      e.preventDefault();
      const pdfBtn = $('a[href*="/pdf"]');
      if (pdfBtn.length) {
        window.open(pdfBtn.attr('href'), '_blank');
      }
    }
    
    // Ctrl + V to validate (if available)
    if (e.ctrlKey && e.key === 'v') {
      e.preventDefault();
      const validateBtn = $('.validate-record');
      if (validateBtn.length) {
        validateBtn.click();
      }
    }
    
    // Ctrl + R to reject (if available)
    if (e.ctrlKey && e.key === 'r') {
      e.preventDefault();
      const rejectBtn = $('.reject-record');
      if (rejectBtn.length) {
        rejectBtn.click();
      }
    }
    
    // Escape to go back
    if (e.key === 'Escape') {
      window.history.back();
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
            <p><kbd>Ctrl + E</kbd> : Modifier l'acte</p>
            <p><kbd>Ctrl + P</kbd> : Télécharger PDF</p>
            <p><kbd>Ctrl + V</kbd> : Valider l'acte</p>
            <p><kbd>Ctrl + R</kbd> : Rejeter l'acte</p>
            <p><kbd>Échap</kbd> : Retour</p>
            <p><kbd>F1</kbd> : Afficher cette aide</p>
          </div>
        `,
        customClass: {
          confirmButton: 'btn btn-primary'
        }
      });
    }
  });

  // Auto-refresh status (every 30 seconds for pending records)
  const currentStatus = $('.card-header-elements .badge').text().trim();
  if (currentStatus === 'En Attente') {
    setInterval(function() {
      $.ajax({
        url: baseUrl + 'birth-records/' + birthRecordId + '/status',
        type: 'GET',
        headers: {
          'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        success: function(response) {
          if (response.status !== 'en_attente') {
            // Status changed, reload page
            window.location.reload();
          }
        }
      });
    }, 30000); // 30 seconds
  }

  // Initialize tooltips
  const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
  const tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
    return new bootstrap.Tooltip(tooltipTriggerEl);
  });

  // Smooth scroll to sections
  $('a[href^="#"]').on('click', function(e) {
    e.preventDefault();
    const target = $($(this).attr('href'));
    if (target.length) {
      $('html, body').animate({
        scrollTop: target.offset().top - 100
      }, 500);
    }
  });

  // Lazy load images
  if ('IntersectionObserver' in window) {
    const imageObserver = new IntersectionObserver((entries, observer) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          const img = entry.target;
          img.src = img.dataset.src;
          img.classList.remove('lazy');
          imageObserver.unobserve(img);
        }
      });
    });

    document.querySelectorAll('img[data-src]').forEach(img => {
      imageObserver.observe(img);
    });
  }

  // Track page view for analytics
  if (typeof gtag !== 'undefined') {
    gtag('event', 'page_view', {
      page_title: 'Birth Record Details',
      page_location: window.location.href,
      custom_parameter: 'birth_record_' + birthRecordId
    });
  }

  // Initialize page
  console.log('Birth Record Show page initialized');
});
