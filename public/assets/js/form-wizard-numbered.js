/**
 * Form Wizard Numbered - SENID Citizen Registration
 */

'use strict';

(function () {
  // Numbered Wizard
  // --------------------------------------------------------------------
  const wizardNumbered = document.querySelector('#wizard-numbered');
  if (typeof wizardNumbered !== undefined && wizardNumbered !== null) {
    const wizardNumberedBtnNextList = [].slice.call(wizardNumbered.querySelectorAll('.btn-next'));
    const wizardNumberedBtnPrevList = [].slice.call(wizardNumbered.querySelectorAll('.btn-prev'));
    const wizardNumberedBtnSubmit = wizardNumbered.querySelector('.btn-submit');

    // Initialize the stepper
    const numberedStepper = new Stepper(wizardNumbered, {
      linear: false,
      animation: true
    });

    // Next button functionality
    if (wizardNumberedBtnNextList) {
      wizardNumberedBtnNextList.forEach(wizardNumberedBtnNext => {
        wizardNumberedBtnNext.addEventListener('click', event => {
          event.preventDefault();

          // Get current step index
          const currentStep = numberedStepper._currentIndex;
          let isValid = true;

          // Clear previous validation errors
          clearValidationErrors();

          // Validation selon l'étape actuelle
          switch (currentStep) {
            case 0:
              // Étape 1: Informations personnelles
              isValid = validateStep1();
              break;
            case 1:
              // Étape 2: Documents
              isValid = validateStep2();
              break;
            case 2:
              // Étape 3: Adresse
              isValid = validateStep3();
              break;
          }

          if (isValid) {
            // Update summary if going to final step
            if (currentStep === 2) {
              updateSummary();
            }
            numberedStepper.next();
          } else {
            showValidationError('Veuillez remplir tous les champs obligatoires avant de continuer.');
          }
        });
      });
    }

    // Previous button functionality
    if (wizardNumberedBtnPrevList) {
      wizardNumberedBtnPrevList.forEach(wizardNumberedBtnPrev => {
        wizardNumberedBtnPrev.addEventListener('click', event => {
          event.preventDefault();
          numberedStepper.previous();
        });
      });
    }

    // Submit button functionality
    if (wizardNumberedBtnSubmit) {
      wizardNumberedBtnSubmit.addEventListener('click', event => {
        const termsCheckbox = document.getElementById('terms');
        if (!termsCheckbox.checked) {
          event.preventDefault();
          showValidationError('Veuillez accepter les conditions avant de soumettre le formulaire.');
          return false;
        }

        // Show loading state
        wizardNumberedBtnSubmit.innerHTML = '<i class="mdi mdi-loading mdi-spin me-1"></i>Enregistrement en cours...';
        wizardNumberedBtnSubmit.disabled = true;
      });
    }
  }

  // Validation functions for each step
  function validateStep1() {
    const requiredFields = [
      'first_name',
      'last_name',
      'birth_date',
      'birth_place',
      'gender',
      'consulate_id'
    ];
    return validateFields(requiredFields);
  }

  function validateStep2() {
    const requiredFields = [
      'passport_number',
      'passport_expiry'
    ];
    return validateFields(requiredFields);
  }

  function validateStep3() {
    const requiredFields = [
      'address',
      'city',
      'country'
    ];
    return validateFields(requiredFields);
  }

  // Generic field validation function
  function validateFields(fieldIds) {
    let isValid = true;

    fieldIds.forEach(fieldId => {
      const field = document.getElementById(fieldId);
      if (field) {
        const value = field.value.trim();
        if (!value) {
          field.classList.add('is-invalid');
          isValid = false;
        } else {
          field.classList.remove('is-invalid');
        }
      }
    });

    return isValid;
  }

  // Clear validation errors
  function clearValidationErrors() {
    const invalidFields = document.querySelectorAll('.is-invalid');
    invalidFields.forEach(field => {
      field.classList.remove('is-invalid');
    });

    // Remove error alert if exists
    const errorAlert = document.getElementById('validation-error-alert');
    if (errorAlert) {
      errorAlert.remove();
    }
  }

  // Show validation error message
  function showValidationError(message) {
    // Remove existing alert
    const existingAlert = document.getElementById('validation-error-alert');
    if (existingAlert) {
      existingAlert.remove();
    }

    // Create new alert
    const errorAlert = document.createElement('div');
    errorAlert.id = 'validation-error-alert';
    errorAlert.className = 'alert alert-danger alert-dismissible fade show mb-3';
    errorAlert.innerHTML = `
      <i class="mdi mdi-alert-circle-outline me-2"></i>
      <span>${message}</span>
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    `;

    // Insert alert at the top of current step content
    const currentContent = document.querySelector('.bs-stepper-content .content.active') ||
                          document.querySelector('.bs-stepper-content .content');
    if (currentContent) {
      currentContent.insertBefore(errorAlert, currentContent.firstChild);
    }

    // Scroll to alert
    errorAlert.scrollIntoView({ behavior: 'smooth', block: 'center' });

    // Auto-remove after 5 seconds
    setTimeout(() => {
      if (errorAlert && errorAlert.parentNode) {
        errorAlert.remove();
      }
    }, 5000);
  }

  // Update summary in final step
  function updateSummary() {
    // Personal info summary
    const firstName = document.getElementById('first_name').value;
    const lastName = document.getElementById('last_name').value;
    document.getElementById('summary-name').textContent = `${firstName} ${lastName}`;

    document.getElementById('summary-birth-date').textContent =
      document.getElementById('birth_date').value || '-';
    document.getElementById('summary-birth-place').textContent =
      document.getElementById('birth_place').value || '-';

    const gender = document.getElementById('gender').value;
    document.getElementById('summary-gender').textContent =
      gender === 'M' ? 'Masculin' : gender === 'F' ? 'Féminin' : '-';

    document.getElementById('summary-email').textContent =
      document.getElementById('email').value || 'Non renseigné';
    document.getElementById('summary-phone').textContent =
      document.getElementById('phone').value || 'Non renseigné';

    // Documents summary
    document.getElementById('summary-passport').textContent =
      document.getElementById('passport_number').value || '-';
    document.getElementById('summary-passport-expiry').textContent =
      document.getElementById('passport_expiry').value || '-';
    document.getElementById('summary-national-id').textContent =
      document.getElementById('national_id').value || 'Non renseigné';
    document.getElementById('summary-citizen-code').textContent =
      document.getElementById('citizen_code').value || '-';

    // Address summary
    document.getElementById('summary-address').textContent =
      document.getElementById('address').value || '-';
    document.getElementById('summary-city').textContent =
      document.getElementById('city').value || '-';
    document.getElementById('summary-country').textContent =
      document.getElementById('country').value || '-';
    document.getElementById('summary-postal-code').textContent =
      document.getElementById('postal_code').value || 'Non renseigné';
    document.getElementById('summary-emergency-contact').textContent =
      document.getElementById('emergency_contact').value || 'Non renseigné';
  }

  // Remove validation errors on input
  document.addEventListener('input', function(e) {
    if (e.target.classList.contains('is-invalid')) {
      e.target.classList.remove('is-invalid');
    }
  });

  // Remove validation errors on change
  document.addEventListener('change', function(e) {
    if (e.target.classList.contains('is-invalid')) {
      e.target.classList.remove('is-invalid');
    }
  });

})();
