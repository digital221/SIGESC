@extends('layouts.contentLayoutMaster')

@section('title', isset($template) ? 'Modifier le template' : 'Nouveau template')

@section('vendor-style')
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/select2/select2.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/flatpickr/flatpickr.css') }}">
@endsection

@section('vendor-script')
    <script src="{{ asset('assets/vendor/libs/select2/select2.js') }}"></script>
    <script src="{{ asset('assets/vendor/libs/flatpickr/flatpickr.js') }}"></script>
@endsection

@section('page-script')
    <script src="{{ asset('assets/js/notification-templates-form.js') }}"></script>
@endsection

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">{{ isset($template) ? 'Modifier le template' : 'Nouveau template' }}</h4>
                </div>
                <div class="card-body">
                    <form action="{{ isset($template) ? route('notification-templates.update', $template) : route('notification-templates.store') }}"
                          method="POST"
                          class="row g-3">
                        @csrf
                        @if(isset($template))
                            @method('PUT')
                        @endif

                        <div class="col-md-6">
                            <label class="form-label" for="channel">Canal</label>
                            <select class="form-select @error('channel') is-invalid @enderror"
                                    id="channel"
                                    name="channel"
                                    {{ isset($template) ? 'disabled' : '' }}>
                                <option value="">Sélectionner un canal</option>
                                <option value="email" {{ (old('channel', $template->channel ?? '') == 'email') ? 'selected' : '' }}>Email</option>
                                <option value="whatsapp" {{ (old('channel', $template->channel ?? '') == 'whatsapp') ? 'selected' : '' }}>WhatsApp</option>
                                <option value="sms" {{ (old('channel', $template->channel ?? '') == 'sms') ? 'selected' : '' }}>SMS</option>
                            </select>
                            @error('channel')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label" for="type">Type</label>
                            <select class="form-select @error('type') is-invalid @enderror"
                                    id="type"
                                    name="type"
                                    {{ isset($template) ? 'disabled' : '' }}>
                                <option value="">Sélectionner un type</option>
                                <option value="citizen_created" {{ (old('type', $template->type ?? '') == 'citizen_created') ? 'selected' : '' }}>Création citoyen</option>
                                <option value="citizen_updated" {{ (old('type', $template->type ?? '') == 'citizen_updated') ? 'selected' : '' }}>Modification citoyen</option>
                                <option value="citizen_deleted" {{ (old('type', $template->type ?? '') == 'citizen_deleted') ? 'selected' : '' }}>Suppression citoyen</option>
                                <option value="card_expiry_reminder" {{ (old('type', $template->type ?? '') == 'card_expiry_reminder') ? 'selected' : '' }}>Rappel expiration carte</option>
                                <option value="consulate_created" {{ (old('type', $template->type ?? '') == 'consulate_created') ? 'selected' : '' }}>Création consulat</option>
                                <option value="consulate_updated" {{ (old('type', $template->type ?? '') == 'consulate_updated') ? 'selected' : '' }}>Modification consulat</option>
                                <option value="consulate_deleted" {{ (old('type', $template->type ?? '') == 'consulate_deleted') ? 'selected' : '' }}>Suppression consulat</option>
                            </select>
                            @error('type')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12">
                            <label class="form-label" for="name">Nom</label>
                            <input type="text"
                                   class="form-control @error('name') is-invalid @enderror"
                                   id="name"
                                   name="name"
                                   value="{{ old('name', $template->name ?? '') }}"
                                   placeholder="Nom du template">
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12">
                            <label class="form-label" for="subject">Sujet</label>
                            <input type="text"
                                   class="form-control @error('subject') is-invalid @enderror"
                                   id="subject"
                                   name="subject"
                                   value="{{ old('subject', $template->subject ?? '') }}"
                                   placeholder="Sujet du message">
                            @error('subject')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12">
                            <label class="form-label" for="content">Contenu</label>
                            <textarea class="form-control @error('content') is-invalid @enderror"
                                      id="content"
                                      name="content"
                                      rows="10"
                                      placeholder="Contenu du message">{{ old('content', $template->content ?? '') }}</textarea>
                            <div class="form-text">
                                Variables disponibles :
                                <code>{{ '{nom}' }}</code>,
                                <code>{{ '{email}' }}</code>,
                                <code>{{ '{first_name}' }}</code>,
                                <code>{{ '{last_name}' }}</code>,
                                <code>{{ '{citizen_code}' }}</code>,
                                <code>{{ '{consulate}' }}</code>,
                                <code>{{ '{card_number}' }}</code>,
                                <code>{{ '{expiry_date}' }}</code>,
                                <code>{{ '{days_until_expiry}' }}</code>
                            </div>
                            @error('content')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12">
                            <div class="form-check form-switch">
                                <input class="form-check-input"
                                       type="checkbox"
                                       id="enabled"
                                       name="enabled"
                                       value="1"
                                       {{ old('enabled', $template->enabled ?? true) ? 'checked' : '' }}>
                                <label class="form-check-label" for="enabled">Activer ce template</label>
                            </div>
                        </div>

                        <div class="col-12 text-end">
                            <a href="{{ route('notification-templates.index') }}" class="btn btn-outline-secondary me-1">Annuler</a>
                            <button type="submit" class="btn btn-primary">
                                {{ isset($template) ? 'Mettre à jour' : 'Créer' }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
