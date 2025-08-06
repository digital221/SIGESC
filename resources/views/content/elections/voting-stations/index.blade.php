@extends('layouts/contentLayoutMaster')

@section('title', 'Bureaux de Vote - Élections SIGESC')

@section('vendor-style')
<link rel="stylesheet" href="{{asset('assets/vendor/libs/datatables-bs5/datatables.bootstrap5.css')}}">
<link rel="stylesheet" href="{{asset('assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.css')}}">
<link rel="stylesheet" href="{{asset('assets/vendor/libs/datatables-buttons-bs5/buttons.bootstrap5.css')}}">
<link rel="stylesheet" href="{{asset('assets/vendor/libs/select2/select2.css')}}" />
<link rel="stylesheet" href="{{asset('assets/vendor/libs/formvalidation/dist/css/formValidation.min.css')}}" />
<link rel="stylesheet" href="{{asset('assets/vendor/libs/animate-css/animate.css')}}" />
<link rel="stylesheet" href="{{asset('assets/vendor/libs/sweetalert2/sweetalert2.css')}}" />
@endsection

@section('page-style')
<link rel="stylesheet" href="{{asset('assets/css/pages/page-icons.css')}}" />
@endsection

@section('content')
<div class="row g-4 mb-4">
  <div class="col-sm-6 col-xl-3">
    <div class="card">
      <div class="card-body">
        <div class="d-flex align-items-start justify-content-between">
          <div class="content-left">
            <span>Total Bureaux</span>
            <div class="d-flex align-items-end mt-2">
              <h4 class="mb-0 me-2" id="total-stations">{{ $stats['total'] ?? 0 }}</h4>
              <small class="text-success">(+12%)</small>
            </div>
          </div>
          <span class="badge bg-label-primary rounded p-2">
            <i class="mdi mdi-vote-outline mdi-24px"></i>
          </span>
        </div>
      </div>
    </div>
  </div>
  <div class="col-sm-6 col-xl-3">
    <div class="card">
      <div class="card-body">
        <div class="d-flex align-items-start justify-content-between">
          <div class="content-left">
            <span>Bureaux Actifs</span>
            <div class="d-flex align-items-end mt-2">
              <h4 class="mb-0 me-2" id="active-stations">{{ $stats['active'] ?? 0 }}</h4>
              <small class="text-success">(+8%)</small>
            </div>
          </div>
          <span class="badge bg-label-success rounded p-2">
            <i class="mdi mdi-check-circle-outline mdi-24px"></i>
          </span>
        </div>
      </div>
    </div>
  </div>
  <div class="col-sm-6 col-xl-3">
    <div class="card">
      <div class="card-body">
        <div class="d-flex align-items-start justify-content-between">
          <div class="content-left">
            <span>Capacité Totale</span>
            <div class="d-flex align-items-end mt-2">
              <h4 class="mb-0 me-2" id="total-capacity">{{ number_format($stats['capacity'] ?? 0) }}</h4>
              <small class="text-info">électeurs</small>
            </div>
          </div>
          <span class="badge bg-label-info rounded p-2">
            <i class="mdi mdi-account-group-outline mdi-24px"></i>
          </span>
        </div>
      </div>
    </div>
  </div>
  <div class="col-sm-6 col-xl-3">
    <div class="card">
      <div class="card-body">
        <div class="d-flex align-items-start justify-content-between">
          <div class="content-left">
            <span>Taux d'Occupation</span>
            <div class="d-flex align-items-end mt-2">
              <h4 class="mb-0 me-2" id="occupation-rate">{{ $stats['occupation_rate'] ?? 0 }}%</h4>
              <small class="text-warning">moyenne</small>
            </div>
          </div>
          <span class="badge bg-label-warning rounded p-2">
            <i class="mdi mdi-chart-donut mdi-24px"></i>
          </span>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Header avec actions -->
<div class="card">
  <div class="card-header border-bottom">
    <h5 class="card-title mb-3">
      <i class="mdi mdi-vote-outline me-2"></i>Gestion des Bureaux de Vote
    </h5>
    <div class="d-flex justify-content-between align-items-center row pb-2 gap-3 gap-md-0">
      <div class="col-md-4 station_status">
        <select id="StationStatus" class="form-select text-capitalize">
          <option value="">Tous les statuts</option>
          <option value="active">Actif</option>
          <option value="inactive">Inactif</option>
          <option value="maintenance">Maintenance</option>
        </select>
      </div>
      <div class="col-md-4 station_country">
        <select id="StationCountry" class="form-select text-capitalize">
          <option value="">Tous les pays</option>
          @foreach($countries ?? [] as $country)
            <option value="{{ $country }}">{{ $country }}</option>
          @endforeach
        </select>
      </div>
      <div class="col-md-4">
        <div class="btn-group" role="group">
          <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addStationModal">
            <i class="mdi mdi-plus me-1"></i>Nouveau Bureau
          </button>
          <button type="button" class="btn btn-label-secondary dropdown-toggle" data-bs-toggle="dropdown">
            <i class="mdi mdi-export me-1"></i>Exporter
          </button>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="{{ route('voting-stations.export', ['format' => 'excel']) }}">
              <i class="mdi mdi-file-excel me-2"></i>Excel</a></li>
            <li><a class="dropdown-item" href="{{ route('voting-stations.export', ['format' => 'pdf']) }}">
              <i class="mdi mdi-file-pdf me-2"></i>PDF</a></li>
            <li><hr class="dropdown-divider"></li>
            <li><a class="dropdown-item" href="{{ route('voting-stations.map.all') }}">
              <i class="mdi mdi-map me-2"></i>Carte Interactive</a></li>
          </ul>
        </div>
      </div>
    </div>
  </div>

  <div class="card-datatable table-responsive">
    <table class="datatables-stations table border-top">
      <thead>
        <tr>
          <th></th>
          <th>Code</th>
          <th>Nom du Bureau</th>
          <th>Localisation</th>
          <th>Capacité</th>
          <th>Électeurs Inscrits</th>
          <th>Statut</th>
          <th>Actions</th>
        </tr>
      </thead>
    </table>
  </div>
</div>

<!-- Modal Nouveau Bureau -->
<div class="modal fade" id="addStationModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">
          <i class="mdi mdi-vote-outline me-2"></i>Nouveau Bureau de Vote
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <form id="addStationForm" class="row g-3">
        <div class="modal-body">
          <div class="row">
            <div class="col-md-6 mb-3">
              <label class="form-label" for="station_code">Code Bureau <span class="text-danger">*</span></label>
              <input type="text" id="station_code" name="code" class="form-control" placeholder="BV-001" required>
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label" for="station_name">Nom du Bureau <span class="text-danger">*</span></label>
              <input type="text" id="station_name" name="name" class="form-control" placeholder="Bureau Central" required>
            </div>
            <div class="col-md-12 mb-3">
              <label class="form-label" for="station_address">Adresse Complète <span class="text-danger">*</span></label>
              <textarea id="station_address" name="address" class="form-control" rows="2" placeholder="Adresse complète du bureau" required></textarea>
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label" for="station_city">Ville <span class="text-danger">*</span></label>
              <input type="text" id="station_city" name="city" class="form-control" placeholder="Dakar" required>
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label" for="station_country">Pays <span class="text-danger">*</span></label>
              <select id="station_country" name="country" class="form-select" required>
                <option value="">Sélectionner un pays</option>
                <option value="Sénégal">Sénégal</option>
                <option value="France">France</option>
                <option value="Espagne">Espagne</option>
                <option value="Italie">Italie</option>
                <option value="USA">États-Unis</option>
              </select>
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label" for="station_capacity">Capacité Maximale <span class="text-danger">*</span></label>
              <input type="number" id="station_capacity" name="capacity" class="form-control" placeholder="500" min="1" required>
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label" for="station_type">Type de Bureau</label>
              <select id="station_type" name="type" class="form-select">
                <option value="standard">Standard</option>
                <option value="mobile">Mobile</option>
                <option value="special">Spécial</option>
              </select>
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label" for="station_latitude">Latitude</label>
              <input type="number" id="station_latitude" name="latitude" class="form-control" step="any" placeholder="14.6928">
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label" for="station_longitude">Longitude</label>
              <input type="number" id="station_longitude" name="longitude" class="form-control" step="any" placeholder="-17.4467">
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">Annuler</button>
          <button type="submit" class="btn btn-primary">
            <i class="mdi mdi-content-save me-1"></i>Enregistrer
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

@endsection

@section('vendor-script')
<script src="{{asset('assets/vendor/libs/datatables-bs5/datatables-bootstrap5.js')}}"></script>
<script src="{{asset('assets/vendor/libs/select2/select2.js')}}"></script>
<script src="{{asset('assets/vendor/libs/formvalidation/dist/js/FormValidation.min.js')}}"></script>
<script src="{{asset('assets/vendor/libs/formvalidation/dist/js/plugins/Bootstrap5.min.js')}}"></script>
<script src="{{asset('assets/vendor/libs/formvalidation/dist/js/plugins/AutoFocus.min.js')}}"></script>
<script src="{{asset('assets/vendor/libs/cleavejs/cleave.js')}}"></script>
<script src="{{asset('assets/vendor/libs/cleavejs/cleave-phone.js')}}"></script>
<script src="{{asset('assets/vendor/libs/sweetalert2/sweetalert2.js')}}"></script>
@endsection

@section('page-script')
<script>
$(function () {
  'use strict';

  var dt_stations_table = $('.datatables-stations'),
    select2 = $('.select2'),
    stationForm = $('#addStationForm');

  if (select2.length) {
    var $this = select2;
    $this.wrap('<div class="position-relative"></div>').select2({
      placeholder: 'Sélectionner',
      dropdownParent: $this.parent()
    });
  }

  // DataTable avec données AJAX
  if (dt_stations_table.length) {
    var dt_stations = dt_stations_table.DataTable({
      processing: true,
      serverSide: true,
      ajax: {
        url: "{{ route('voting-stations.index') }}",
        data: function (d) {
          d.status = $('#StationStatus').val();
          d.country = $('#StationCountry').val();
        }
      },
      columns: [
        { data: '' },
        { data: 'code' },
        { data: 'name' },
        { data: 'location' },
        { data: 'capacity' },
        { data: 'registered_voters' },
        { data: 'status' },
        { data: 'actions' }
      ],
      columnDefs: [
        {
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
          targets: 1,
          render: function (data, type, full, meta) {
            return '<span class="badge bg-label-primary">' + data + '</span>';
          }
        },
        {
          targets: 3,
          render: function (data, type, full, meta) {
            return '<div class="d-flex flex-column">' +
              '<span class="fw-semibold">' + full.city + '</span>' +
              '<small class="text-muted">' + full.country + '</small>' +
              '</div>';
          }
        },
        {
          targets: 4,
          render: function (data, type, full, meta) {
            return '<span class="badge bg-label-info">' + data + ' électeurs</span>';
          }
        },
        {
          targets: 5,
          render: function (data, type, full, meta) {
            var percentage = full.capacity > 0 ? Math.round((data / full.capacity) * 100) : 0;
            var colorClass = percentage > 80 ? 'danger' : percentage > 60 ? 'warning' : 'success';
            return '<div class="d-flex flex-column">' +
              '<span class="fw-semibold">' + data + '</span>' +
              '<div class="progress mt-1" style="height: 6px;">' +
              '<div class="progress-bar bg-' + colorClass + '" style="width: ' + percentage + '%"></div>' +
              '</div>' +
              '</div>';
          }
        },
        {
          targets: 6,
          render: function (data, type, full, meta) {
            var $status_number = full.status;
            var $status = {
              'active': { title: 'Actif', class: 'bg-label-success' },
              'inactive': { title: 'Inactif', class: 'bg-label-secondary' },
              'maintenance': { title: 'Maintenance', class: 'bg-label-warning' }
            };
            if (typeof $status[$status_number] === 'undefined') {
              return data;
            }
            return '<span class="badge ' + $status[$status_number].class + '">' + $status[$status_number].title + '</span>';
          }
        },
        {
          targets: -1,
          title: 'Actions',
          searchable: false,
          orderable: false,
          render: function (data, type, full, meta) {
            return (
              '<div class="d-inline-block text-nowrap">' +
              '<button class="btn btn-sm btn-icon btn-label-primary me-2" data-bs-toggle="tooltip" title="Voir détails">' +
              '<i class="mdi mdi-eye-outline"></i>' +
              '</button>' +
              '<button class="btn btn-sm btn-icon btn-label-info me-2" data-bs-toggle="tooltip" title="Localiser">' +
              '<i class="mdi mdi-map-marker"></i>' +
              '</button>' +
              '<div class="dropdown d-inline-block">' +
              '<button class="btn btn-sm btn-icon btn-label-secondary" data-bs-toggle="dropdown">' +
              '<i class="mdi mdi-dots-vertical"></i>' +
              '</button>' +
              '<ul class="dropdown-menu dropdown-menu-end m-0">' +
              '<li><a href="javascript:;" class="dropdown-item">Modifier</a></li>' +
              '<li><a href="javascript:;" class="dropdown-item">Activer/Désactiver</a></li>' +
              '<li><hr class="dropdown-divider"></li>' +
              '<li><a href="javascript:;" class="dropdown-item text-danger">Supprimer</a></li>' +
              '</ul>' +
              '</div>' +
              '</div>'
            );
          }
        }
      ],
      order: [[1, 'desc']],
      dom: '<"row mx-2"<"col-md-2"<"me-3"l>><"col-md-10"<"dt-action-buttons text-xl-end text-lg-start text-md-end text-start d-flex align-items-center justify-content-end flex-md-row flex-column mb-3 mb-md-0"fB>>>t<"row mx-2"<"col-sm-12 col-md-6"i><"col-sm-12 col-md-6"p>>',
      language: {
        sLengthMenu: '_MENU_',
        search: '',
        searchPlaceholder: 'Rechercher..'
      },
      buttons: [
        {
          extend: 'collection',
          className: 'btn btn-label-secondary dropdown-toggle mx-3',
          text: '<i class="mdi mdi-export me-1"></i>Export',
          buttons: [
            {
              extend: 'print',
              text: '<i class="mdi mdi-printer-outline me-1" ></i>Print',
              className: 'dropdown-item',
              exportOptions: {
                columns: [1, 2, 3, 4, 5, 6],
                format: {
                  body: function (inner, coldex, rowdex) {
                    if (inner.length <= 0) return inner;
                    var el = $.parseHTML(inner);
                    var result = '';
                    $.each(el, function (index, item) {
                      if (item.classList !== undefined && item.classList.contains('station-name')) {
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
                  .css('color', '#000')
                  .css('border-color', '#007bff')
                  .css('background-color', '#fff');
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
                columns: [1, 2, 3, 4, 5, 6],
                format: {
                  body: function (inner, coldex, rowdex) {
                    if (inner.length <= 0) return inner;
                    var el = $.parseHTML(inner);
                    var result = '';
                    $.each(el, function (index, item) {
                      if (item.classList !== undefined && item.classList.contains('station-name')) {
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
                columns: [1, 2, 3, 4, 5, 6],
                format: {
                  body: function (inner, coldex, rowdex) {
                    if (inner.length <= 0) return inner;
                    var el = $.parseHTML(inner);
                    var result = '';
                    $.each(el, function (index, item) {
                      if (item.classList !== undefined && item.classList.contains('station-name')) {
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
                columns: [1, 2, 3, 4, 5, 6],
                format: {
                  body: function (inner, coldex, rowdex) {
                    if (inner.length <= 0) return inner;
                    var el = $.parseHTML(inner);
                    var result = '';
                    $.each(el, function (index, item) {
                      if (item.classList !== undefined && item.classList.contains('station-name')) {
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
              text: '<i class="mdi mdi-content-copy me-1"></i>Copy',
              className: 'dropdown-item',
              exportOptions: {
                columns: [1, 2, 3, 4, 5, 6],
                format: {
                  body: function (inner, coldex, rowdex) {
                    if (inner.length <= 0) return inner;
                    var el = $.parseHTML(inner);
                    var result = '';
                    $.each(el, function (index, item) {
                      if (item.classList !== undefined && item.classList.contains('station-name')) {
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
        }
      ],
      responsive: {
        details: {
          display: $.fn.dataTable.Responsive.display.modal({
            header: function (row) {
              var data = row.data();
              return 'Détails du Bureau: ' + data['name'];
            }
          }),
          type: 'column',
          renderer: function (api, rowIdx, columns) {
            var data = $.map(columns, function (col, i) {
              return col.title !== ''
                ? '<tr data-dt-row="' +
                    col.rowIndex +
                    '" data-dt-column="' +
                    col.columnIndex +
                    '">' +
                    '<td>' +
                    col.title +
                    ':</td> ' +
                    '<td>' +
                    col.data +
                    '</td>' +
                    '</tr>'
                : '';
            }).join('');

            return data ? $('<table class="table"/><tbody />').append(data) : false;
          }
        }
      }
    });
  }

  // Filtres
  $('#StationStatus, #StationCountry').on('change', function () {
    dt_stations.draw();
  });

  // Form validation
  if (stationForm.length) {
    const fv = FormValidation.formValidation(stationForm[0], {
      fields: {
        code: {
          validators: {
            notEmpty: {
              message: 'Le code du bureau est requis'
            }
          }
        },
        name: {
          validators: {
            notEmpty: {
              message: 'Le nom du bureau est requis'
            }
          }
        },
        address: {
          validators: {
            notEmpty: {
              message: 'L\'adresse est requise'
            }
          }
        },
        city: {
          validators: {
            notEmpty: {
              message: 'La ville est requise'
            }
          }
        },
        country: {
          validators: {
            notEmpty: {
              message: 'Le pays est requis'
            }
          }
        },
        capacity: {
          validators: {
            notEmpty: {
              message: 'La capacité est requise'
            },
            integer: {
              message: 'La capacité doit être un nombre entier'
            },
            greaterThan: {
              message: 'La capacité doit être supérieure à 0',
              min: 1
            }
          }
        }
      },
      plugins: {
        trigger: new FormValidation.plugins.Trigger(),
        bootstrap5: new FormValidation.plugins.Bootstrap5({
          eleValidClass: '',
          rowSelector: '.mb-3'
        }),
        submitButton: new FormValidation.plugins.SubmitButton(),
        autoFocus: new FormValidation.plugins.AutoFocus()
      }
    }).on('core.form.valid', function () {
      // Soumission AJAX du formulaire
      var formData = new FormData(stationForm[0]);
      
      $.ajax({
        url: "{{ route('voting-stations.store') }}",
        method: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        headers: {
          'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        success: function(response) {
          $('#addStationModal').modal('hide');
          dt_stations.ajax.reload();
          
          Swal.fire({
            icon: 'success',
            title: 'Succès!',
            text: 'Bureau de vote créé avec succès',
            customClass: {
              confirmButton: 'btn btn-success'
            }
          });
          
          stationForm[0].reset();
        },
        error: function(xhr) {
          var errors = xhr.responseJSON?.errors || {};
          var errorMessage = 'Une erreur est survenue';
          
          if (Object.keys(errors).length > 0) {
            errorMessage = Object.values(errors)[0][0];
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
    });
  }

  // Reset form when modal is closed
  $('#addStationModal').on('hidden.bs.modal', function () {
    stationForm[0].reset();
    fv.resetForm();
  });
});
</script>
@endsection
