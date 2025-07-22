@extends('layouts/contentNavbarLayout')

@section('title', 'Créer un template de notification')

@section('content')
    <div class="row">
        <div class="col-12 col-lg-8 mx-auto">
            <div class="card mb-4">
                <div class="card-header">
                    <h4 class="mb-0">Nouveau template de notification</h4>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('notification-templates.store') }}">
                        @csrf
                        <div class="mb-3">
                            <label for="channel" class="form-label">Canal *</label>
                            <select name="channel" id="channel" class="form-select" required>
                                <option value="email">Email</option>
                                <option value="whatsapp">WhatsApp</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="type" class="form-label">Type *</label>
                            <input type="text" name="type" id="type" class="form-control" required
                                placeholder="ex: user_created, card_expiry...">
                        </div>
                        <div class="mb-3">
                            <label for="name" class="form-label">Nom *</label>
                            <input type="text" name="name" id="name" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label for="subject" class="form-label">Sujet (pour email)</label>
                            <input type="text" name="subject" id="subject" class="form-control">
                        </div>
                        <div class="mb-3">
                            <label for="content" class="form-label">Contenu *</label>
                            <textarea name="content" id="content" class="form-control" rows="8" required></textarea>
                            <div class="form-text">Utilisez les variables disponibles pour personnaliser le message.</div>
                        </div>
                        <div class="mb-3">
                            <label for="variables" class="form-label">Variables disponibles (JSON, optionnel)</label>
                            <input type="text" name="variables" id="variables" class="form-control"
                                placeholder='{"nom":"Nom de l\' utilisateur"}'>
                        </div>
                        <div class="form-check mb-3">
                            <input class="form-check-input" type="checkbox" name="enabled" id="enabled" value="1" checked>
                            <label class="form-check-label" for="enabled">Activer ce template</label>
                        </div>
                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('notification-templates.index') }}"
                                class="btn btn-outline-secondary">Annuler</a>
                            <button type="submit" class="btn btn-primary">Créer</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
