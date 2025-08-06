<!-- Reject Modal -->
<div class="modal fade" id="rejectModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">
          <i class="bx bx-x-circle text-danger me-2"></i>
          Rejeter la Demande
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form id="rejectForm">
        <div class="modal-body">
          <div class="mb-3">
            <label for="rejection_reason" class="form-label">Motif du rejet <span class="text-danger">*</span></label>
            <textarea class="form-control" id="rejection_reason" name="rejection_reason" rows="4" 
                      placeholder="Veuillez préciser le motif du rejet..." required></textarea>
          </div>
          <div class="alert alert-warning">
            <i class="bx bx-info-circle me-2"></i>
            Cette action est irréversible. La demande sera marquée comme rejetée.
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Annuler</button>
          <button type="submit" class="btn btn-danger">
            <i class="bx bx-x me-1"></i>
            Rejeter
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Legalize Modal -->
<div class="modal fade" id="legalizeModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">
          <i class="bx bx-certification text-success me-2"></i>
          Légaliser le Document
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form id="legalizeForm">
        <div class="modal-body">
          <div class="mb-3">
            <label for="legalization_reference" class="form-label">Référence de légalisation</label>
            <input type="text" class="form-control" id="legalization_reference" name="legalization_reference" 
                   placeholder="Ex: REF-LEG-2025-001">
            <div class="form-text">Référence optionnelle pour identifier la légalisation</div>
          </div>
          <div class="alert alert-success">
            <i class="bx bx-check-circle me-2"></i>
            Le document sera marqué comme légalisé et prêt pour la suite du processus.
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Annuler</button>
          <button type="submit" class="btn btn-success">
            <i class="bx bx-certification me-1"></i>
            Légaliser
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Review Modal -->
<div class="modal fade" id="reviewModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">
          <i class="bx bx-search text-warning me-2"></i>
          Commencer l'Examen
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form id="reviewForm">
        <div class="modal-body">
          <div class="mb-3">
            <label for="review_notes" class="form-label">Notes d'examen</label>
            <textarea class="form-control" id="review_notes" name="review_notes" rows="4" 
                      placeholder="Notes optionnelles sur l'examen du document..."></textarea>
          </div>
          <div class="alert alert-info">
            <i class="bx bx-info-circle me-2"></i>
            Vous serez assigné comme examinateur de cette demande.
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Annuler</button>
          <button type="submit" class="btn btn-warning">
            <i class="bx bx-search me-1"></i>
            Commencer l'Examen
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Handle reject form submission
    document.getElementById('rejectForm').addEventListener('submit', function(e) {
        e.preventDefault();
        
        const url = this.dataset.url;
        const formData = new FormData(this);
        const data = Object.fromEntries(formData);
        
        if (!data.rejection_reason.trim()) {
            showAlert('error', 'Le motif du rejet est obligatoire');
            return;
        }
        
        performWorkflowAction(url, data);
        bootstrap.Modal.getInstance(document.getElementById('rejectModal')).hide();
    });
    
    // Handle legalize form submission
    document.getElementById('legalizeForm').addEventListener('submit', function(e) {
        e.preventDefault();
        
        const url = this.dataset.url;
        const formData = new FormData(this);
        const data = Object.fromEntries(formData);
        
        performWorkflowAction(url, data);
        bootstrap.Modal.getInstance(document.getElementById('legalizeModal')).hide();
    });
    
    // Handle review form submission
    document.getElementById('reviewForm').addEventListener('submit', function(e) {
        e.preventDefault();
        
        const url = this.dataset.url;
        const formData = new FormData(this);
        const data = Object.fromEntries(formData);
        
        performWorkflowAction(url, data);
        bootstrap.Modal.getInstance(document.getElementById('reviewModal')).hide();
    });
    
    function performWorkflowAction(url, data = {}) {
        // Show loading state
        const loadingAlert = showAlert('info', 'Traitement en cours...');
        
        fetch(url, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify(data)
        })
        .then(response => response.json())
        .then(data => {
            // Remove loading alert
            if (loadingAlert) loadingAlert.remove();
            
            if (data.success) {
                showAlert('success', data.message);
                // Reload page to update status
                setTimeout(() => {
                    window.location.reload();
                }, 1500);
            } else {
                showAlert('error', data.message);
            }
        })
        .catch(error => {
            // Remove loading alert
            if (loadingAlert) loadingAlert.remove();
            
            console.error('Error:', error);
            showAlert('error', 'Une erreur est survenue lors du traitement');
        });
    }
    
    function showAlert(type, message) {
        // Remove existing alerts
        document.querySelectorAll('.alert.position-fixed').forEach(alert => alert.remove());
        
        const alertClass = {
            'success': 'alert-success',
            'error': 'alert-danger', 
            'info': 'alert-info',
            'warning': 'alert-warning'
        }[type] || 'alert-info';
        
        const iconClass = {
            'success': 'bx-check-circle',
            'error': 'bx-x-circle',
            'info': 'bx-info-circle',
            'warning': 'bx-error-circle'
        }[type] || 'bx-info-circle';
        
        const alertHtml = `
            <div class="alert ${alertClass} alert-dismissible fade show position-fixed" 
                 style="top: 20px; right: 20px; z-index: 9999; min-width: 300px;" role="alert">
                <i class="bx ${iconClass} me-2"></i>
                ${message}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        `;
        
        document.body.insertAdjacentHTML('beforeend', alertHtml);
        
        const alertElement = document.querySelector('.alert.position-fixed:last-child');
        
        // Auto-hide after 5 seconds (except for loading)
        if (type !== 'info') {
            setTimeout(() => {
                if (alertElement && alertElement.parentNode) {
                    alertElement.remove();
                }
            }, 5000);
        }
        
        return alertElement;
    }
    
    // Make functions globally available
    window.performWorkflowAction = performWorkflowAction;
    window.showAlert = showAlert;
});
</script>
