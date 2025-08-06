@extends('layouts.authLayout')

@section('title', 'SIGESC - Vérification email')

@section('content')
    <!-- Verify Email -->
    <h4 class="mb-2">Vérifiez votre email 📧</h4>
    <p class="mb-4">Merci de vous être inscrit ! Avant de commencer, pourriez-vous vérifier votre adresse email en cliquant
        sur le lien que nous venons de vous envoyer ? Si vous n'avez pas reçu l'email, nous vous en enverrons volontiers un
        autre.</p>

    @if (session('status') == 'verification-link-sent')
        <div class="alert alert-success alert-dismissible" role="alert">
            Un nouveau lien de vérification a été envoyé à l'adresse email que vous avez fournie lors de l'inscription.
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="d-flex justify-content-between align-items-center">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <button class="btn btn-primary" type="submit">Renvoyer l'email de vérification</button>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn btn-outline-secondary">Se déconnecter</button>
        </form>
    </div>
@endsection
