// Reports JavaScript Functions
document.addEventListener('DOMContentLoaded', function() {
    console.log('Reports module loaded');
});

// Export functions
function exportReport(format) {
    console.log('Exporting report in format:', format);

    // Show loading indicator
    const loadingToast = showToast('Préparation de l\'export...', 'info');

    try {
        // Simulate export process
        setTimeout(() => {
            hideToast(loadingToast);

            switch(format) {
                case 'pdf':
                    showToast('Export PDF en cours...', 'success');
                    // Simulate PDF download
                    downloadFile('/reports/export/pdf', 'rapport_senid.pdf');
                    break;
                case 'excel':
                    showToast('Export Excel en cours...', 'success');
                    // Simulate Excel download
                    downloadFile('/reports/export/excel', 'rapport_senid.xlsx');
                    break;
                case 'csv':
                    showToast('Export CSV en cours...', 'success');
                    // Simulate CSV download
                    downloadFile('/reports/export/csv', 'rapport_senid.csv');
                    break;
                default:
                    showToast('Format d\'export non supporté', 'error');
            }
        }, 1000);

    } catch (error) {
        hideToast(loadingToast);
        showToast('Erreur lors de l\'export: ' + error.message, 'error');
        console.error('Export error:', error);
    }
}

function exportConsulateReport(consulateId) {
    console.log('Exporting consulate report for ID:', consulateId);

    const url = `/reports/consulate/${consulateId}/export`;
    window.open(url, '_blank');
}

function viewConsulateReport(consulateId) {
    console.log('Viewing consulate report for ID:', consulateId);
    window.location.href = `/reports/consulate/${consulateId}`;
}

// Filter functions
function clearFilters() {
    console.log('Clearing filters');

    // Clear date range
    const dateRange = document.getElementById('dateRange');
    if (dateRange) {
        dateRange.value = '';
        if (dateRange._flatpickr) {
            dateRange._flatpickr.clear();
        }
    }

    // Clear status filter
    const filterStatus = document.getElementById('filterStatus');
    if (filterStatus) {
        filterStatus.value = '';
    }

    // Reset report type
    const reportType = document.getElementById('reportType');
    if (reportType) {
        reportType.value = 'summary';
    }

    showToast('Filtres effacés', 'info');
}

function applyFilters() {
    console.log('Applying filters');

    // Get filter values
    const dateRange = document.getElementById('dateRange')?.value || '';
    const status = document.getElementById('filterStatus')?.value || '';
    const reportType = document.getElementById('reportType')?.value || 'summary';

    // Build filter object
    const filters = {
        dateRange: dateRange,
        status: status,
        reportType: reportType
    };

    console.log('Applied filters:', filters);

    // Close modal
    const filterModal = document.getElementById('filterModal');
    if (filterModal) {
        const modal = bootstrap.Modal.getInstance(filterModal);
        if (modal) {
            modal.hide();
        }
    }

    // Show loading and reload
    showToast('Application des filtres...', 'info');

    setTimeout(() => {
        // In a real implementation, you would update the charts and tables
        // For now, we'll just reload the page
        location.reload();
    }, 1000);
}

// Period filter handler
function handlePeriodChange() {
    document.querySelectorAll('input[name="period"]').forEach(radio => {
        radio.addEventListener('change', function() {
            console.log('Period changed to:', this.value);

            // Update table data based on selected period
            updateReportsTable(this.value);
        });
    });
}

function updateReportsTable(period) {
    console.log('Updating reports table for period:', period);

    // Show loading indicator
    const table = document.getElementById('reportsTable');
    if (table) {
        // Add loading class or spinner
        table.style.opacity = '0.5';

        // Simulate data loading
        setTimeout(() => {
            table.style.opacity = '1';
            showToast(`Données mises à jour pour la période: ${period}`, 'success');
        }, 500);
    }
}

// Utility functions
function showToast(message, type = 'info') {
    console.log(`Toast [${type}]:`, message);

    // Create toast element if it doesn't exist
    let toastContainer = document.getElementById('toast-container');
    if (!toastContainer) {
        toastContainer = document.createElement('div');
        toastContainer.id = 'toast-container';
        toastContainer.style.cssText = `
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 9999;
        `;
        document.body.appendChild(toastContainer);
    }

    // Create toast
    const toast = document.createElement('div');
    toast.className = `alert alert-${type === 'error' ? 'danger' : type} alert-dismissible fade show`;
    toast.style.cssText = `
        margin-bottom: 10px;
        min-width: 300px;
    `;
    toast.innerHTML = `
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;

    toastContainer.appendChild(toast);

    // Auto remove after 5 seconds
    setTimeout(() => {
        if (toast.parentNode) {
            toast.remove();
        }
    }, 5000);

    return toast;
}

function hideToast(toast) {
    if (toast && toast.parentNode) {
        toast.remove();
    }
}

function downloadFile(url, filename) {
    console.log('Downloading file:', filename, 'from:', url);

    // Create temporary link
    const link = document.createElement('a');
    link.href = url;
    link.download = filename;
    link.style.display = 'none';

    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);

    showToast(`Téléchargement de ${filename} démarré`, 'success');
}

// Initialize when DOM is ready
document.addEventListener('DOMContentLoaded', function() {
    handlePeriodChange();
    console.log('Reports JavaScript module initialized');
});

// Export functions to global scope
window.exportReport = exportReport;
window.exportConsulateReport = exportConsulateReport;
window.viewConsulateReport = viewConsulateReport;
window.clearFilters = clearFilters;
window.applyFilters = applyFilters;
