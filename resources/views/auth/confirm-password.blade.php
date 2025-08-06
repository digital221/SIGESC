@extends('layouts.authLayout')

@section('title', 'SIGESC - Confirmer le mot de passe')

@section('content')
    <!-- Confirm Password -->
    <h4 class="mb-2">Confirmer le mot de passe 🔐</h4>
    <p class="mb-4">Ceci est une zone sécurisée de l'application. Veuillez confirmer votre mot de passe avant de continuer.
    </p>

    <form id="formAuthentication" class="mb-3" action="{{ route('password.confirm') }}" method="POST">
        @csrf

        <div class="mb-3 form-password-toggle">
            <label class="form-label" for="password">Mot de passe</label>
            <div class="input-group input-group-merge">
                <input type="password" id="password" class="form-control @error('password') is-invalid @enderror"
                    name="password" placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;"
                    required autocomplete="current-password" />
                <span class="input-group-text cursor-pointer"><i class="bx bx-hide"></i></span>
            </div>
            @error('password')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <button class="btn btn-primary d-grid w-100" type="submit">Confirmer</button>
        </div>
    </form>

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
