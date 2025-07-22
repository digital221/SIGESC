<!DOCTYPE html>

<html class="light-style layout-menu-fixed" data-theme="theme-default" data-assets-path="{{ asset('/assets') . '/' }}"
  data-base-url="{{url('/')}}" data-framework="laravel" data-template="vertical-menu-laravel-template-free">

<head>
  <meta charset="utf-8" />
  <meta name="viewport"
    content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />

  <title>@yield('title') | SENID - Système d'Enregistrement National d'Identité Digitale</title>
  <meta name="description"
    content="{{ config('variables.templateDescription') ? config('variables.templateDescription') : '' }}" />
  <meta name="keywords" content="{{ config('variables.templateKeyword') ? config('variables.templateKeyword') : '' }}">
  <!-- laravel CRUD token -->
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <!-- Canonical SEO -->
  <link rel="canonical" href="{{ config('variables.productPage') ? config('variables.productPage') : '' }}">
  <!-- Favicon -->
  <link rel="icon" type="image/x-icon" href="{{ asset('assets/img/favicon/favicon.ico') }}" />



  <!-- Include Styles -->
  @include('layouts/sections/styles')

  <!-- Include Scripts for customizer, helper, analytics, config -->
  @include('layouts/sections/scriptsIncludes')
</head>

<body>


  <!-- Layout Content -->
  @yield('layoutContent')
  <!--/ Layout Content -->



  <!-- Include Scripts -->
  @include('layouts/sections/scripts')

  <!-- Global Accessibility Fixes -->
  <script>
    // Fix aria-hidden issues with Bootstrap modals and Select2
    (function () {
      // Override setAttribute to prevent aria-hidden on visible elements
      const originalSetAttribute = Element.prototype.setAttribute;
      Element.prototype.setAttribute = function (name, value) {
        // Prevent setting aria-hidden="true" on visible modals
        if (name === 'aria-hidden' && value === 'true') {
          if (this.classList && this.classList.contains('modal') &&
            (this.style.display === 'block' || this.classList.contains('show'))) {
            console.log('🚫 Blocked aria-hidden="true" on visible modal');
            return;
          }
          // Prevent aria-hidden on Select2 containers with focus
          if (this.classList && this.classList.contains('select2-container') &&
            this.querySelector(':focus')) {
            console.log('🚫 Blocked aria-hidden="true" on Select2 with focus');
            return;
          }
        }
        return originalSetAttribute.call(this, name, value);
      };

      // Fix Select2 accessibility
      $(document).on('select2:open', function (e) {
        // Remove aria-hidden from Select2 dropdown
        setTimeout(function () {
          $('.select2-container--open').removeAttr('aria-hidden');
          $('.select2-dropdown').removeAttr('aria-hidden');
          $('.select2-search__field').attr('aria-label', 'Rechercher');
        }, 0);
      });

      // Fix Bootstrap modal accessibility
      $(document).on('shown.bs.modal', '.modal', function () {
        $(this).removeAttr('aria-hidden');
        // Ensure focus management
        const focusableElements = $(this).find('button, [href], input, select, textarea, [tabindex]:not([tabindex="-1"])');
        if (focusableElements.length) {
          focusableElements.first().focus();
        }
      });

      // Periodic check for stubborn cases
      setInterval(function () {
        // Check visible modals
        $('.modal.show, .modal[style*="display: block"]').each(function () {
          if ($(this).attr('aria-hidden') === 'true') {
            $(this).removeAttr('aria-hidden');
            console.log('🔧 Fixed aria-hidden on visible modal');
          }
        });

        // Check Select2 with focus
        $('.select2-container').each(function () {
          if ($(this).find(':focus').length && $(this).attr('aria-hidden') === 'true') {
            $(this).removeAttr('aria-hidden');
            console.log('🔧 Fixed aria-hidden on Select2 with focus');
          }
        });
      }, 100);
    })();
  </script>

</body>

</html>
