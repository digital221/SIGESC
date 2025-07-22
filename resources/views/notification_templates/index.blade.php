@extends('layouts.contentLayoutMaster')

@section('title', 'Templates de notification')

@section('vendor-style')
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/datatables-bs5/datatables.bootstrap5.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/datatables-buttons-bs5/buttons.bootstrap5.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/select2/select2.css') }}">
@endsection

@section('vendor-script')
    <script src="{{ asset('assets/vendor/libs/datatables-bs5/datatables-bootstrap5.js') }}"></script>
    <script src="{{ asset('assets/vendor/libs/select2/select2.js') }}"></script>
@endsection

@section('page-script')
    <script src="{{ asset('assets/js/notification-templates.js') }}"></script>
@endsection

@section('content')
    <div class="card">
        <div class="card-header border-bottom">
            <h5 class="card-title mb-3">Templates de notification</h5>
            <div class="d-flex justify-content-between align-items-center row pb-2 gap-3 gap-md-0">
                <div class="col-md-4">
                    <div class="d-flex align-items-center">
                        <i class="ti ti-search me-2"></i>
                        <input type="text" class="form-control" placeholder="Rechercher..." id="searchInput">
                    </div>
                </div>
                <div class="col-md-4">
                    <select class="form-select" id="channelFilter">
                        <option value="">Tous les canaux</option>
                        <option value="email">Email</option>
                        <option value="whatsapp">WhatsApp</option>
                        <option value="sms">SMS</option>
                    </select>
                </div>
                <div class="col-md-4 text-end">
                    <a href="{{ route('notification-templates.create') }}" class="btn btn-primary">
                        <i class="ti ti-plus me-1"></i>
                        <span>Nouveau template</span>
                    </a>
                </div>
            </div>
        </div>
        <div class="card-datatable table-responsive">
            <table class="datatables-notification-templates table border-top">
                <thead>
                    <tr>
                        <th>Nom</th>
                        <th>Canal</th>
                        <th>Type</th>
                        <th>Statut</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($templates as $template)
                        <tr>
                            <td>{{ $template->name }}</td>
                            <td>
                                <span class="badge bg-label-{{ $template->channel === 'email' ? 'primary' : ($template->channel === 'whatsapp' ? 'success' : 'info') }}">
                                    {{ ucfirst($template->channel) }}
                                </span>
                            </td>
                            <td>{{ $template->type }}</td>
                            <td>
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox"
                                           data-id="{{ $template->id }}"
                                           {{ $template->enabled ? 'checked' : '' }}>
                                </div>
                            </td>
                            <td>
                                <div class="d-inline-block">
                                    <a href="{{ route('notification-templates.edit', $template) }}"
                                       class="btn btn-sm btn-icon">
                                        <i class="ti ti-edit"></i>
                                    </a>
                                    <button type="button"
                                            class="btn btn-sm btn-icon delete-record"
                                            data-id="{{ $template->id }}">
                                        <i class="ti ti-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
