@props([
    'id' => 'dataTable',
    'title' => '',
    'subtitle' => '',
    'headers' => [],
    'data' => [],
    'actions' => true,
    'responsive' => true,
    'searchable' => true,
    'sortable' => true,
    'pageLength' => 10,
    'lengthMenu' => [[10, 25, 50, 100, -1], [10, 25, 50, 100, "Tout"]],
    'order' => [0, 'asc'],
    'language' => 'fr',
    'exportButtons' => false,
    'customClass' => ''
])

<div class="card {{ $customClass }}">
    @if($title || $subtitle)
        <div class="card-header d-flex justify-content-between align-items-center">
            <div>
                @if($title)
                    <h5 class="mb-0">{{ $title }}</h5>
                @endif
                @if($subtitle)
                    <small class="text-muted">{{ $subtitle }}</small>
                @endif
            </div>
            <div>
                {{ $headerActions ?? '' }}
            </div>
        </div>
    @endif

    <div class="card-body">
        <div class="table-responsive">
            <table id="{{ $id }}" class="table table-hover">
                <thead class="table-light">
                    <tr>
                        @foreach($headers as $header)
                            <th>{{ $header }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    {{ $slot }}
                </tbody>
            </table>
        </div>
    </div>
</div>

@push('scripts')
<script>
$(document).ready(function() {
    const table = $('#{{ $id }}').DataTable({
        responsive: {{ $responsive ? 'true' : 'false' }},
        searching: {{ $searchable ? 'true' : 'false' }},
        ordering: {{ $sortable ? 'true' : 'false' }},
        pageLength: {{ $pageLength }},
        lengthMenu: {!! json_encode($lengthMenu) !!},
        order: {!! json_encode($order) !!},
        @if($language === 'fr')
        language: {
                            url: '{{ asset("assets/vendor/libs/datatables-bs5/i18n/fr-FR.json") }}'
        },
        @endif
        @if($exportButtons)
        dom: 'Bfrtip',
        buttons: [
            {
                extend: 'excel',
                text: '<i class="mdi mdi-file-excel me-1"></i>Excel',
                className: 'btn btn-success btn-sm'
            },
            {
                extend: 'pdf',
                text: '<i class="mdi mdi-file-pdf me-1"></i>PDF',
                className: 'btn btn-danger btn-sm'
            },
            {
                extend: 'print',
                text: '<i class="mdi mdi-printer me-1"></i>Imprimer',
                className: 'btn btn-info btn-sm'
            }
        ],
        @else
        dom: '<"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>>t<"row"<"col-sm-12 col-md-5"i><"col-sm-12 col-md-7"p>>',
        @endif
        drawCallback: function(settings) {
            // Réinitialiser les tooltips après chaque redraw
            $('[data-bs-toggle="tooltip"]').tooltip();
        }
    });

    // Custom search functionality
    window.{{ $id }}Table = table;
});
</script>
@endpush
