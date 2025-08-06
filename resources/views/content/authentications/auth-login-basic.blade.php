@extends('layouts/blankLayout')

@section('title', 'Login Basic - Pages')

@section('page-style')
  <!-- Page -->
  <link rel="stylesheet" href="{{asset('assets/vendor/css/pages/page-auth.css')}}">
@endsection

@section('content')
  <div class="position-relative">
    <div class="authentication-wrapper authentication-basic container-p-y">
    <div class="authentication-inner py-4">

      <!-- Login -->
      <div class="card p-2">
      <!-- Logo -->
      <div class="app-brand justify-content-center mt-5">
        <a href="{{url('/')}}" class="app-brand-link gap-2">
        <span class="app-brand-logo demo">
          <img src="{{ asset('assets/img/logosn.png') }}" alt="Logo SIGESC" width="25" height="25">
        </span>
        <span class="app-brand-text demo text-heading fw-semibold">{{config('variables.templateName')}}</span>
        </a>
      </div>
      <!-- /Logo -->

      <div class="card-body mt-2">
        <h4 class="mb-2">Bienvenue sur {{config('variables.templateName')}}! 👋</h4>
        <p class="mb-4">Veuillez vous connecter à votre compte pour commencer</p>

        <form id="formAuthentication" class="mb-3" action="{{url('/')}}" method="GET">
        <div class="form-floating form-floating-outline mb-3">
          <input type="text" class="form-control" id="email" name="email-username"
          placeholder="Entrez votre email ou nom d'utilisateur" autofocus>
          <label for="email">Email ou Nom d'utilisateur</label>
        </div>
        <div class="mb-3">
          <div class="form-password-toggle">
          <div class="input-group input-group-merge">
            <div class="form-floating form-floating-outline">
            <input type="password" id="password" class="form-control" name="password"
              placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;"
              aria-describedby="password" />
            <label for="password">Mot de passe</label>
            </div>
            <span class="input-group-text cursor-pointer"><i class="mdi mdi-eye-off-outline"></i></span>
          </div>
          </div>
        </div>
        <div class="mb-3 d-flex justify-content-between">
          <div class="form-check">
          <input class="form-check-input" type="checkbox" id="remember-me">
          <label class="form-check-label" for="remember-me">
            Se souvenir de moi
          </label>
          </div>
          <a href="{{url('auth/forgot-password-basic')}}" class="float-end mb-1">
          <span>Mot de passe oublié ?</span>
          </a>
        </div>
        <div class="mb-3">
          <button class="btn btn-primary d-grid w-100" type="submit">Se connecter</button>
        </div>
        </form>

        <p class="text-center">
        <span>Nouveau sur notre plateforme ?</span>
        <a href="{{url('auth/register-basic')}}">
          <span>Créer un compte</span>
        </a>
        </p>
      </div>
      </div>
      <!-- /Login -->
      <img src="{{asset('assets/img/illustrations/tree-3.png')}}" alt="auth-tree"
      class="authentication-image-object-left d-none d-lg-block">
      <img src="{{asset('assets/img/illustrations/auth-basic-mask-light.png')}}"
      class="authentication-image d-none d-lg-block" alt="triangle-bg">
      <img src="{{asset('assets/img/illustrations/tree.png')}}" alt="auth-tree"
      class="authentication-image-object-right d-none d-lg-block">
    </div>
    </div>
  </div>
@endsection
