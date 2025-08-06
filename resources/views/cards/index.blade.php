@extends('layouts/contentNavbarLayout')

@section('title', 'SIGESC - Cartes Consulaires')

@section('vendor-style')
    <link rel="stylesheet" href="{{asset('assets/vendor/libs/select2/select2.css')}}" />
    <link rel="stylesheet" href="{{asset('assets/vendor/libs/@form-validation/form-validation.css')}}" />
@endsection

@section('vendor-script')
    <script src="{{asset('assets/vendor/libs/select2/select2.js')}}"></script>
    <script src="{{asset('assets/vendor/libs/@form-validation/popular.js')}}"></script>
    <script src="{{asset('assets/vendor/libs/@form-validation/bootstrap5.js')}}"></script>
    <script src="{{asset('assets/vendor/libs/@form-validation/auto-focus.js')}}"></script>
@endsection

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card mb-4">
            <div class="card-header d-flex align-items-center justify-content-between">
                <div>
                    <h4 class="card-title mb-1">Cartes Consulaires</h4>
                    <p class="text-muted mb-0">Liste des cartes consulaires enregistrées</p>
                </div>
                <a href="{{ route('consular-cards.create') }}" class="btn btn-primary">
                    <i class="mdi mdi-plus me-1"></i> Nouvelle carte
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Filtres -->
<div class="card mb-4">
    <div class="card-body">
        <form action="{{ route('consular-cards.index') }}" method="GET" class="row g-3 align-items-end">
            <div class="col-md-4">
                <label for="status" class="form-label">Statut</label>
                <select name="status" id="status" class="form-select">
                    <option value="">Tous les statuts</option>
                    <option value="draft" {{ request('status') === 'draft' ? 'selected' : '' }}>Brouillon</option>
                    <option value="submitted" {{ request('status') === 'submitted' ? 'selected' : '' }}>Soumis</option>
                    <option value="supervisor_validated" {{ request('status') === 'supervisor_validated' ? 'selected' : '' }}>Validé</option>
                    <option value="admin_approved" {{ request('status') === 'admin_approved' ? 'selected' : '' }}>Approuvé</option>
                    <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>Rejeté</option>
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-outline-primary w-100">
                    <i class="mdi mdi-filter"></i> Filtrer
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Liste des cartes -->
<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Numéro</th>
                        <th>Citoyen</th>
                        <th>Consulat</th>
                        <th>Statut</th>
                        <th>Date d'expiration</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($cards as $card)
                        <tr>
                            <td>{{ $card->card_number }}</td>
                            <td>{{ $card->citizen->first_name }} {{ $card->citizen->last_name }}</td>
                            <td>{{ $card->consulate?->name ?? '—' }}</td>
                            <td>
                                <span class="px-2 py-1 text-xs rounded-full
                                    @switch($card->status)
                                        @case('draft') bg-gray-100 text-gray-800 @break
                                        @case('submitted') bg-blue-100 text-blue-800 @break
                                        @case('supervisor_validated') bg-yellow-100 text-yellow-800 @break
                                        @case('admin_approved') bg-green-100 text-green-800 @break
                                        @case('rejected') bg-red-100 text-red-800 @break
                                    @endswitch
                                ">
                                    {{ ucfirst($card->status) }}
                                </span>
                            </td>
                            <td>{{ $card->expiry_date->format('d/m/Y') }}</td>
                            <td class="text-end">
                                <a href="{{ route('consular-cards.show', $card) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="mdi mdi-eye"></i> Voir
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-4">
            {{ $cards->links() }}
        </div>
    </div>
</div>
@endsection
