@extends('layouts/commonMaster')

@php
  /* Display elements */
  $contentNavbar = true;
  $containerNav = ($containerNav ?? 'container-xxl');
  $isNavbar = ($isNavbar ?? true);
  $isMenu = ($isMenu ?? true);
  $isFlex = ($isFlex ?? false);
  $isFooter = ($isFooter ?? true);

  /* HTML Classes */
  $navbarDetached = 'navbar-detached';

  /* Content classes */
  $container = ($container ?? 'container-xxl');

@endphp

@section('layoutContent')
  <div class="layout-wrapper layout-content-navbar {{ $isMenu ? '' : 'layout-without-menu' }}">
    <div class="layout-container">

    @if ($isMenu)
    @include('layouts/sections/menu/verticalMenu')
    @endif


    <!-- Layout page -->
    <div class="layout-page">
      <!-- BEGIN: Navbar-->
      @if ($isNavbar)
      @include('layouts/sections/navbar/navbar')
    @endif
      <!-- END: Navbar-->


      <!-- Content wrapper -->
      <div class="content-wrapper">

      <!-- Content -->
      @if ($isFlex)
      <div class="{{$container}} d-flex align-items-stretch flex-grow-1 p-0">
      @else
      <div class="{{$container}} flex-grow-1 container-p-y">
    @endif

        @yield('content')

        </div>
        <!-- / Content -->

        <!-- Footer -->
        @if ($isFooter)
      @include('layouts/sections/footer/footer')
      @endif
        <!-- / Footer -->
        <div class="content-backdrop fade"></div>
      </div>
      <!--/ Content wrapper -->
      </div>
      <!-- / Layout page -->
    </div>

    @if ($isMenu)
    <!-- Overlay -->
    <div class="layout-overlay layout-menu-toggle"></div>
    @endif
    <!-- Drag Target Area To SlideIn Menu On Small Screens -->
    <div class="drag-target"></div>
    </div>
    <!-- / Layout wrapper -->



    <!-- Custom Pagination Styles -->
    <style>
    /* Materio Pagination Styles */
    .pagination-rounded .page-link {
      border-radius: 50px !important;
      margin: 0 2px;
      border: 1px solid #d9dee3;
      color: #697a8d;
      padding: 0.5rem 0.75rem;
      font-size: 0.875rem;
      line-height: 1.25;
      transition: all 0.2s ease-in-out;
    }

    .pagination-rounded .page-link:hover {
      background-color: #f8f9fa;
      border-color: #696cff;
      color: #696cff;
      transform: translateY(-1px);
      box-shadow: 0 2px 4px rgba(105, 108, 255, 0.1);
    }

    .pagination-rounded .page-item.active .page-link {
      background-color: #696cff;
      border-color: #696cff;
      color: #fff;
      box-shadow: 0 2px 4px rgba(105, 108, 255, 0.3);
    }

    .pagination-rounded .page-item.disabled .page-link {
      background-color: #f8f9fa;
      border-color: #e7eaf3;
      color: #a7acb2;
      cursor: not-allowed;
    }

    .pagination-rounded .page-item.disabled .page-link:hover {
      transform: none;
      box-shadow: none;
    }

    /* Pagination container */
    .pagination {
      margin-bottom: 0;
      justify-content: center;
    }

    /* Responsive pagination */
    @media (max-width: 576px) {
      .pagination-rounded .page-link {
      padding: 0.375rem 0.5rem;
      font-size: 0.8125rem;
      margin: 0 1px;
      }
    }

    /* Pagination info text */
    .pagination-info {
      color: #697a8d;
      font-size: 0.875rem;
      text-align: center;
      margin-top: 0.5rem;
    }
    </style>
  @endsection
