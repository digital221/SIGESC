@extends('layouts/contentNavbarLayout')

@section('title', 'Nouveau - État Civil')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
  
  <!-- Header -->
  <div class="row">
    <div class="col-12">
      <div class="card mb-4" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;">
        <div class="card-body">
          <div class="d-flex align-items-center">
            <i class="mdi mdi-file-document-plus-outline me-3" style="font-size: 2.5rem;"></i>
            <div>
              <h4 class="mb-1 text-white">Nouvel Acte d'État Civil</h4>
              <p class="mb-0 text-white-50">Sélectionnez le type d'acte que vous souhaitez créer</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Type Selection Cards -->
  <div class="row">
    @foreach($types as $key => $type)
    <div class="col-md-6 col-lg-3 mb-4">
      <div class="card h-100 card-hover" style="cursor: pointer; transition: all 0.3s ease;" onclick="window.location.href='{{ route($type['route']) }}'">
        <div class="card-body text-center p-4">
          <!-- Icon -->
          <div class="mb-3">
            <div class="avatar avatar-xl mx-auto">
              <div class="avatar-initial bg-label-{{ $type['color'] }} rounded-circle">
                <i class="{{ $type['icon'] }}" style="font-size: 2rem;"></i>
              </div>
            </div>
          </div>
          
          <!-- Title -->
          <h5 class="card-title mb-2">{{ $type['name'] }}</h5>
          
          <!-- Description -->
          <p class="card-text text-muted mb-3">{{ $type['description'] }}</p>
          
          <!-- Action Button -->
          <a href="{{ route($type['route']) }}" class="btn btn-{{ $type['color'] }} btn-sm">
            <i class="mdi mdi-plus me-1"></i>
            Créer
          </a>
        </div>
        
        <!-- Hover Effect -->
        <div class="card-footer bg-transparent border-0 pt-0">
          <div class="d-flex justify-content-center">
            <small class="text-muted">
              <i class="mdi mdi-arrow-right me-1"></i>
              Cliquez pour continuer
            </small>
          </div>
        </div>
      </div>
    </div>
    @endforeach
  </div>

  <!-- Quick Actions -->
  <div class="row mt-4">
    <div class="col-12">
      <div class="card">
        <div class="card-header">
          <h5 class="card-title mb-0">
            <i class="mdi mdi-lightning-bolt me-2"></i>
            Actions Rapides
          </h5>
        </div>
        <div class="card-body">
          <div class="row">
            <div class="col-md-3 mb-3">
              <a href="{{ route('civil-status.dashboard') }}" class="btn btn-outline-primary w-100">
                <i class="mdi mdi-view-dashboard me-2"></i>
                Dashboard
              </a>
            </div>
            <div class="col-md-3 mb-3">
              <a href="{{ route('civil-status.index') }}" class="btn btn-outline-secondary w-100">
                <i class="mdi mdi-format-list-bulleted me-2"></i>
                Tous les actes
              </a>
            </div>
            <div class="col-md-3 mb-3">
              <a href="{{ route('civil-status.births.index') }}" class="btn btn-outline-success w-100">
                <i class="mdi mdi-baby-face me-2"></i>
                Naissances
              </a>
            </div>
            <div class="col-md-3 mb-3">
              <a href="{{ route('civil-status.marriages.index') }}" class="btn btn-outline-danger w-100">
                <i class="mdi mdi-heart me-2"></i>
                Mariages
              </a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

</div>

<style>
.card-hover:hover {
  transform: translateY(-5px);
  box-shadow: 0 8px 25px rgba(0,0,0,0.15);
}

.avatar-xl {
  width: 4rem;
  height: 4rem;
}

.avatar-xl .avatar-initial {
  width: 100%;
  height: 100%;
  display: flex;
  align-items: center;
  justify-content: center;
}
</style>
@endsection
