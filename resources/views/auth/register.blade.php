@extends('layouts.authLayout')

@section('title', 'SIGESC - Inscription')

@section('content')
    <!-- Register -->
    <h4 class="mb-2">Créer un compte SIGESC 🚀</h4>
    <p class="mb-4">Rejoignez le système de gestion des cartes consulaires</p>

    <form id="formAuthentication" class="mb-3" action="{{ route('register') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label for="name" class="form-label">Nom complet</label>
            <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name"
                placeholder="Entrez votre nom complet" value="{{ old('name') }}" autofocus autocomplete="name" />
            @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email"
                placeholder="Entrez votre email" value="{{ old('email') }}" autocomplete="email" />
            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3 form-password-toggle">
            <label class="form-label" for="password">Mot de passe</label>
            <div class="input-group input-group-merge">
                <input type="password" id="password" class="form-control @error('password') is-invalid @enderror"
                    name="password" placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;"
                    aria-describedby="password" autocomplete="new-password" required />
                <span class="input-group-text cursor-pointer"><i class="bx bx-hide"></i></span>
            </div>
            @error('password')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3 form-password-toggle">
            <label class="form-label" for="password_confirmation">Confirmer le mot de passe</label>
            <div class="input-group input-group-merge">
                <input type="password" id="password_confirmation"
                    class="form-control @error('password_confirmation') is-invalid @enderror" name="password_confirmation"
                    placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;"
                    aria-describedby="password_confirmation" autocomplete="new-password" required />
                <span class="input-group-text cursor-pointer"><i class="bx bx-hide"></i></span>
            </div>
            @error('password_confirmation')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <div class="form-check">
                <input class="form-check-input" type="checkbox" id="terms-conditions" name="terms" required />
                <label class="form-check-label" for="terms-conditions">
                    J'accepte les
                    <a href="javascript:void(0);">conditions d'utilisation et la politique de confidentialité</a>
                </label>
            </div>
        </div>

        <button class="btn btn-primary d-grid w-100">S'inscrire</button>
    </form>

    <p class="text-center">
        <span>Vous avez déjà un compte?</span>
        <a href="{{ route('login') }}">
            <span>Se connecter</span>
        </a>
    </p>

    <div class="divider my-4">
        <div class="divider-text">Informations</div>
    </div>

    <div class="alert alert-warning">
        <h6 class="alert-heading">Accès restreint</h6>
        <p class="mb-0">
            L'inscription est réservée au personnel autorisé des consulats sénégalais.
            Contactez votre administrateur pour obtenir un accès.
        </p>
    </div>

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                // Toggle password visibility for both password fields
                const passwordToggles = document.querySelectorAll('.form-password-toggle .input-group-text');

                passwordToggles.forEach(function (toggle) {
                    toggle.addEventListener('click', function () {
                        const passwordInput = this.parentElement.querySelector('input[type="password"], input[type="text"]');
                        const icon = this.querySelector('i');

                        if (passwordInput.type === 'password') {
                            passwordInput.type = 'text';
                            icon.classList.remove('bx-hide');
                            icon.classList.add('bx-show');
                        } else {
                            passwordInput.type = 'password';
                            icon.classList.remove('bx-show');
                            icon.classList.add('bx-hide');
                        }
                    });
                });
            });
        </script>
    @endpush
@endsection
