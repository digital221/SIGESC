@php
  $width = $width ?? '32';
  $height = $height ?? '32';
@endphp

<span class="d-flex align-items-center">
  <img src="{{ asset('assets/img/branding/logo-senegal.png') }}" 
       alt="Logo SIGESC" 
       width="{{ $width }}" 
       height="{{ $height }}"
       class="img-fluid">
</span>
