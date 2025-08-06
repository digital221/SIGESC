@extends('layouts.authLayout')

@section('title', 'SIGESC - Connexion')

@section('content')
    <!-- Login -->
    <h4 class="mb-2">Bienvenue sur SIGESC! 👋</h4>
    <p class="mb-4">Connectez-vous à votre compte pour gérer les cartes consulaires</p>

    <!-- Session Status -->
    @if (session('status'))
        <div class="alert alert-success alert-dismissible" role="alert">
            {{ session('status') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <form id="formAuthentication" class="mb-3" action="{{ route('login') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email"
                placeholder="Entrez votre email" value="{{ old('email') }}" autofocus autocomplete="email" />
            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3 form-password-toggle">
            <div class="d-flex justify-content-between">
                <label class="form-label" for="password">Mot de passe</label>
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}">
                        <small>Mot de passe oublié?</small>
                    </a>
                @endif
            </div>
            <div class="input-group input-group-merge">
                <input type="password" id="password" class="form-control @error('password') is-invalid @enderror"
                    name="password" placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;"
                    aria-describedby="password" autocomplete="current-password" required />
                    <span class="input-group-text cursor-pointer"><i class="bx bx-hide"></i></span>
                </div>
                @error('password')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="remember-me" name="remember" />
                    <label class="form-check-label" for="remember-me"> Se souvenir de moi </label>
                </div>
            </div>

            <div class="mb-3">
                <button class="btn btn-primary d-grid w-100" type="submit">Se connecter</button>
            </div>
        </form>

        @if (Route::has('register'))
            <p class="text-center">
                <span>Nouveau sur SIGESC?</span>
                <a href="{{ route('register') }}">
                    <span>Créer un compte</span>
                </a>
            </p>
        @endif

        <div class="divider my-4">
            <div class="divider-text">Informations</div>
        </div>

        <div class="alert alert-info">
            <h6 class="alert-heading">Compte de démonstration</h6>
            <p class="mb-0">
                <strong>Email:</strong> admin@senid.local<br>
                <strong>Mot de passe:</strong> password123
            </p>
            <div class="mt-2">
                <button type="button" class="btn btn-sm btn-outline-primary" onclick="document.getElementById('email').value='admin@senid.local';document.getElementById('password').value='password123';">
                    <i class="bx bx-log-in me-1"></i>Connexion rapide
                </button>
            </div>
        </div>

        @push('scripts')
            <script>
                document.addEventListener('DOMContentLoaded', function () {
                    // Toggle password visibility
                    const passwordToggle = document.querySelector('.form-password-toggle .input-group-text');
                    const passwordInput = document.querySelector('#password');

                    if (passwordToggle && passwordInput) {
                        passwordToggle.addEventListener('click', function () {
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
                    }
                });
            </script>
        @endpush
@endsection
