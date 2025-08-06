/**
 * Birth Records Dashboard (jQuery)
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

  // Chart configurations
  const chartColors = {
    primary: config.colors.primary,
    success: config.colors.success,
    warning: config.colors.warning,
    danger: config.colors.danger,
    info: config.colors.info,
    secondary: config.colors.secondary
  };

  // Monthly Evolution Chart
  let monthlyEvolutionChart;
  function initMonthlyEvolutionChart(data) {
    const monthlyEvolutionChartEl = document.querySelector('#monthlyEvolutionChart');
    
    if (monthlyEvolutionChartEl) {
      const monthlyEvolutionChartConfig = {
        chart: {
          height: 350,
          type: 'area',
          parentHeightOffset: 0,
          toolbar: {
            show: false
          }
        },
        dataLabels: {
          enabled: false
        },
        stroke: {
          show: false,
          curve: 'straight'
        },
        legend: {
          show: true,
          position: 'top',
          horizontalAlign: 'start'
        },
        grid: {
          borderColor: borderColor,
          xaxis: {
            lines: {
              show: true
            }
          }
        },
        colors: [chartColors.primary, chartColors.success, chartColors.warning, chartColors.danger],
        series: [
          {
            name: 'Total',
            data: data.total || []
          },
          {
            name: 'Validés',
            data: data.validated || []
          },
          {
            name: 'En Attente',
            data: data.pending || []
          },
          {
            name: 'Rejetés',
            data: data.rejected || []
          }
        ],
        xaxis: {
          categories: data.months || [],
          axisBorder: {
            show: false
          },
          axisTicks: {
            show: false
          },
          labels: {
            style: {
              colors: headingColor,
              fontSize: '13px'
            }
          }
        },
        yaxis: {
          labels: {
            style: {
              colors: headingColor,
              fontSize: '13px'
            }
          }
        },
        fill: {
          opacity: 0.1,
          type: 'solid'
        },
        tooltip: {
          shared: false
        }
      };

      if (monthlyEvolutionChart) {
        monthlyEvolutionChart.destroy();
      }
      monthlyEvolutionChart = new ApexCharts(monthlyEvolutionChartEl, monthlyEvolutionChartConfig);
      monthlyEvolutionChart.render();
    }
  }

  // Status Distribution Chart
  let statusDistributionChart;
  function initStatusDistributionChart(data) {
    const statusDistributionChartEl = document.querySelector('#statusDistributionChart');
    
    if (statusDistributionChartEl) {
      const statusDistributionChartConfig = {
        chart: {
          height: 200,
          type: 'donut'
        },
        labels: ['Validés', 'En Attente', 'Brouillons', 'Rejetés'],
        series: [
          data.validated || 0,
          data.pending || 0,
          data.draft || 0,
          data.rejected || 0
        ],
        colors: [chartColors.success, chartColors.warning, chartColors.secondary, chartColors.danger],
        stroke: {
          show: false
        },
        dataLabels: {
          enabled: false
        },
        legend: {
          show: false
        },
        plotOptions: {
          pie: {
            donut: {
              size: '70%',
              labels: {
                show: true,
                value: {
                  fontSize: '18px',
                  fontWeight: 500,
                  color: headingColor,
                  formatter: function (val) {
                    return parseInt(val);
                  }
                },
                name: {
                  offsetY: 20,
                  color: headingColor
                },
                total: {
                  show: true,
                  fontSize: '15px',
                  label: 'Total',
                  color: headingColor,
                  formatter: function (w) {
                    return w.globals.seriesTotals.reduce((a, b) => a + b, 0);
                  }
                }
              }
            }
          }
        }
      };

      if (statusDistributionChart) {
        statusDistributionChart.destroy();
      }
      statusDistributionChart = new ApexCharts(statusDistributionChartEl, statusDistributionChartConfig);
      statusDistributionChart.render();
    }
  }

  // Gender Distribution Chart
  let genderDistributionChart;
  function initGenderDistributionChart(data) {
    const genderDistributionChartEl = document.querySelector('#genderDistributionChart');
    
    if (genderDistributionChartEl) {
      const genderDistributionChartConfig = {
        chart: {
          height: 300,
          type: 'bar',
          toolbar: {
            show: false
          }
        },
        plotOptions: {
          bar: {
            horizontal: false,
            columnWidth: '40%',
            borderRadius: 4
          }
        },
        dataLabels: {
          enabled: false
        },
        legend: {
          show: true,
          position: 'top'
        },
        colors: [chartColors.primary, '#ff69b4'],
        series: [
          {
            name: 'Masculin',
            data: data.masculin || []
          },
          {
            name: 'Féminin',
            data: data.feminin || []
          }
        ],
        xaxis: {
          categories: data.months || [],
          axisBorder: {
            show: false
          },
          axisTicks: {
            show: false
          },
          labels: {
            style: {
              colors: headingColor,
              fontSize: '13px'
            }
          }
        },
        yaxis: {
          labels: {
            style: {
              colors: headingColor,
              fontSize: '13px'
            }
          }
        },
        grid: {
          borderColor: borderColor
        }
      };

      if (genderDistributionChart) {
        genderDistributionChart.destroy();
      }
      genderDistributionChart = new ApexCharts(genderDistributionChartEl, genderDistributionChartConfig);
      genderDistributionChart.render();
    }
  }

  // Centers Performance Chart
  let centersPerformanceChart;
  function initCentersPerformanceChart(data) {
    const centersPerformanceChartEl = document.querySelector('#centersPerformanceChart');
    
    if (centersPerformanceChartEl) {
      const centersPerformanceChartConfig = {
        chart: {
          height: 300,
          type: 'bar',
          toolbar: {
            show: false
          }
        },
        plotOptions: {
          bar: {
            horizontal: true,
            borderRadius: 4
          }
        },
        dataLabels: {
          enabled: false
        },
        colors: [chartColors.info],
        series: [
          {
            name: 'Nombre d\'actes',
            data: data.counts || []
          }
        ],
        xaxis: {
          categories: data.centers || [],
          labels: {
            style: {
              colors: headingColor,
              fontSize: '13px'
            }
          }
        },
        yaxis: {
          labels: {
            style: {
              colors: headingColor,
              fontSize: '13px'
            }
          }
        },
        grid: {
          borderColor: borderColor
        }
      };

      if (centersPerformanceChart) {
        centersPerformanceChart.destroy();
      }
      centersPerformanceChart = new ApexCharts(centersPerformanceChartEl, centersPerformanceChartConfig);
      centersPerformanceChart.render();
    }
  }

  // Load dashboard data
  function loadDashboardData(year = '') {
    $.ajax({
      url: baseUrl + 'birth-records/statistics/api',
      type: 'GET',
      data: { year: year },
      headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      },
      success: function(response) {
        updateStatistics(response.general);
        initMonthlyEvolutionChart(response.monthly);
        initStatusDistributionChart(response.general);
        initGenderDistributionChart(response.gender);
        initCentersPerformanceChart(response.centers);
      },
      error: function(xhr) {
        console.error('Error loading dashboard data:', xhr);
      }
    });
  }

  // Update statistics cards
  function updateStatistics(stats) {
    $('#total-records').text(stats.total || 0);
    $('#pending-records').text(stats.pending || 0);
    $('#validated-records').text(stats.validated || 0);
    $('#monthly-records').text(stats.this_month || 0);
    
    $('#total-growth').text('(+' + (stats.growth || 0) + '%)');
    $('#pending-percent').text('(' + (stats.pending_percent || 0) + '%)');
    $('#validated-percent').text('(' + (stats.validated_percent || 0) + '%)');
    $('#monthly-change').text('(' + (stats.monthly_change || 0) + '%)');
    
    // Update status counts
    $('#validated-count').text(stats.validated || 0);
    $('#pending-count').text(stats.pending || 0);
    $('#draft-count').text(stats.draft || 0);
    $('#rejected-count').text(stats.rejected || 0);
    
    // Update performance metrics
    $('#validation-rate').text((stats.validation_rate || 0).toFixed(1) + '%');
    $('#avg-processing-time').text((stats.avg_processing_days || 0) + 'j');
    $('#active-agents').text(stats.active_agents || 0);
    $('#ocr-quality').text((stats.avg_ocr_confidence || 0).toFixed(1) + '%');
  }

  // Year filter change
  $('#yearFilter').on('change', function() {
    const selectedYear = $(this).val();
    loadDashboardData(selectedYear);
  });

  // Chart period change
  $(document).on('click', '[data-period]', function(e) {
    e.preventDefault();
    const period = $(this).data('period');
    $('#chart-period').text(period + ' derniers mois');
    
    // Reload chart data with new period
    const selectedYear = $('#yearFilter').val();
    loadDashboardData(selectedYear);
  });

  // Quick Actions
  $('#importOcrBtn').on('click', function() {
    $('#importOcrModal').modal('show');
  });

  $('#exportDataBtn').on('click', function() {
    $('#exportDataModal').modal('show');
  });

  $('#validatePendingBtn').on('click', function() {
    Swal.fire({
      title: 'Validation en Masse',
      text: 'Voulez-vous valider tous les actes en attente ?',
      icon: 'question',
      showCancelButton: true,
      confirmButtonText: 'Oui, valider',
      cancelButtonText: 'Annuler',
      customClass: {
        confirmButton: 'btn btn-primary me-3',
        cancelButton: 'btn btn-label-secondary'
      },
      buttonsStyling: false
    }).then((result) => {
      if (result.isConfirmed) {
        // Implement bulk validation
        $.ajax({
          url: baseUrl + 'birth-records/bulk-validate',
          type: 'POST',
          headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
          },
          success: function(response) {
            Swal.fire({
              icon: 'success',
              title: 'Validation Terminée!',
              text: response.validated + ' actes ont été validés.',
              customClass: {
                confirmButton: 'btn btn-success'
              }
            });
            
            // Reload dashboard
            loadDashboardData($('#yearFilter').val());
          },
          error: function(xhr) {
            Swal.fire({
              icon: 'error',
              title: 'Erreur!',
              text: 'Une erreur est survenue lors de la validation.',
              customClass: {
                confirmButton: 'btn btn-primary'
              }
            });
          }
        });
      }
    });
  });

  // OCR Import functionality
  $('#confidenceThreshold').on('input', function() {
    $('#confidenceValue').text($(this).val() + '%');
  });

  $('#startOcrProcessing').on('click', function() {
    const files = document.getElementById('ocrFiles').files;
    const threshold = $('#confidenceThreshold').val();
    
    if (files.length === 0) {
      Swal.fire({
        icon: 'warning',
        title: 'Aucun fichier',
        text: 'Veuillez sélectionner au moins un fichier PDF.',
        customClass: {
          confirmButton: 'btn btn-primary'
        }
      });
      return;
    }

    // Show progress
    Swal.fire({
      title: 'Traitement OCR en cours...',
      html: 'Traitement de <b>0</b> sur <b>' + files.length + '</b> fichiers',
      allowOutsideClick: false,
      didOpen: () => {
        Swal.showLoading();
      }
    });

    // Process files one by one
    processOcrFiles(files, threshold, 0);
  });

  function processOcrFiles(files, threshold, index) {
    if (index >= files.length) {
      Swal.fire({
        icon: 'success',
        title: 'Traitement Terminé!',
        text: 'Tous les fichiers ont été traités.',
        customClass: {
          confirmButton: 'btn btn-success'
        }
      });
      $('#importOcrModal').modal('hide');
      loadDashboardData($('#yearFilter').val());
      return;
    }

    const formData = new FormData();
    formData.append('pdf_file', files[index]);
    formData.append('confidence_threshold', threshold);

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
        // Update progress
        Swal.update({
          html: 'Traitement de <b>' + (index + 1) + '</b> sur <b>' + files.length + '</b> fichiers'
        });
        
        // Process next file
        setTimeout(() => {
          processOcrFiles(files, threshold, index + 1);
        }, 1000);
      },
      error: function(xhr) {
        console.error('Error processing file:', files[index].name);
        // Continue with next file
        setTimeout(() => {
          processOcrFiles(files, threshold, index + 1);
        }, 1000);
      }
    });
  }

  // Export functionality
  $('#startExport').on('click', function() {
    const format = $('input[name="exportFormat"]:checked').val();
    const status = $('#exportStatus').val();
    const year = $('#exportYear').val();
    
    const params = new URLSearchParams({
      format: format,
      status: status,
      year: year
    });

    // Show loading
    const btn = $(this);
    const originalText = btn.html();
    btn.prop('disabled', true).html('<i class="spinner-border spinner-border-sm me-1"></i>Export...');

    // Start download
    window.location.href = baseUrl + 'birth-records/export/csv?' + params.toString();
    
    // Reset button after delay
    setTimeout(() => {
      btn.prop('disabled', false).html(originalText);
      $('#exportDataModal').modal('hide');
    }, 2000);
  });

  // Real-time updates (every 30 seconds)
  setInterval(function() {
    const selectedYear = $('#yearFilter').val();
    loadDashboardData(selectedYear);
  }, 30000);

  // Initialize dashboard
  loadDashboardData($('#yearFilter').val());

  // Initialize tooltips
  const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
  const tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
    return new bootstrap.Tooltip(tooltipTriggerEl);
  });

  console.log('Birth Records Dashboard initialized');
});
