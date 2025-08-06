<!DOCTYPE html>

<html class="light-style layout-menu-fixed layout-menu-expanded" data-theme="theme-default" data-assets-path="{{ asset('/assets') . '/' }}"
  data-base-url="{{url('/')}}" data-framework="laravel" data-template="vertical-menu-laravel-template-free">

<head>
  <meta charset="utf-8" />
  <meta name="viewport"
    content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />

  <title>@yield('title') | SIGESC - Système Intégré de Gestion des Services Consulaires</title>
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

  <!-- Menu Expansion Fix -->
  <script>
    // Force menu to be expanded and fix collapsed state issue
    document.addEventListener('DOMContentLoaded', function() {
      // Remove any collapsed classes from body and html
      document.body.classList.remove('layout-menu-collapsed');
      document.documentElement.classList.remove('layout-menu-collapsed');
      
      // Add expanded class to ensure menu is visible
      document.body.classList.add('layout-menu-expanded');
      document.documentElement.classList.add('layout-menu-expanded');
      
      // Find the layout menu element
      const layoutMenu = document.getElementById('layout-menu');
      if (layoutMenu) {
        layoutMenu.classList.remove('menu-collapsed');
        layoutMenu.classList.add('menu-expanded');
      }
      
      // Override any localStorage settings that might collapse the menu
      try {
        localStorage.removeItem('templateCustomizer-vertical-menu-laravel-template-free--LayoutCollapsed');
        localStorage.setItem('templateCustomizer-vertical-menu-laravel-template-free--LayoutCollapsed', 'false');
      } catch (e) {
        console.log('LocalStorage not available');
      }
      
      // Force menu text to be visible
      const menuTexts = document.querySelectorAll('.menu-text');
      menuTexts.forEach(function(text) {
        text.style.display = 'inline-block';
        text.style.opacity = '1';
      });
      
      console.log('✅ Menu expansion fix applied');
    });
  </script>

  <!-- Menu Dropdown Behavior Fix -->
  <script>
    // Force dropdown behavior for menu items with submenus
    document.addEventListener('DOMContentLoaded', function() {
      // Find all menu items and check if they have submenus
      const allMenuItems = document.querySelectorAll('.menu-item');
      let fixedCount = 0;
      
      allMenuItems.forEach(function(menuItem) {
        const menuSub = menuItem.querySelector('.menu-sub');
        const menuLink = menuItem.querySelector('.menu-link');
        
        // If this menu item has a submenu
        if (menuSub && menuLink) {
          // Ensure it has the menu-toggle class
          if (!menuLink.classList.contains('menu-toggle')) {
            menuLink.classList.add('menu-toggle');
          }
          
          // Force href to javascript:void(0) for dropdown behavior
          if (menuLink.href && !menuLink.href.includes('javascript:void(0)')) {
            menuLink.href = 'javascript:void(0);';
          }
          
          // Remove any existing click listeners and add new one
          menuLink.removeEventListener('click', handleMenuClick);
          menuLink.addEventListener('click', handleMenuClick);
          
          fixedCount++;
        }
      });
      
      function handleMenuClick(e) {
        e.preventDefault();
        e.stopPropagation();
        
        const menuItem = e.target.closest('.menu-item');
        if (!menuItem) return;
        
        // Toggle the open class on parent menu item
        if (menuItem.classList.contains('open')) {
          menuItem.classList.remove('open');
        } else {
          // Close other open menu items (accordion behavior)
          const openMenuItems = document.querySelectorAll('.menu-item.open');
          openMenuItems.forEach(function(openItem) {
            if (openItem !== menuItem && !menuItem.contains(openItem)) {
              openItem.classList.remove('open');
            }
          });
          
          // Open this menu item
          menuItem.classList.add('open');
        }
      }
      
      console.log('✅ Menu dropdown behavior fix applied to', fixedCount, 'menu items');
    });
  </script>

  <!-- Global Accessibility Fixes -->
  <script>
    // Fix aria-hidden issues with Bootstrap modals and Select2
    (function () {
      let isInitialized = false;
      
      // Initialize only once when DOM is ready
      document.addEventListener('DOMContentLoaded', function() {
        if (isInitialized) return;
        isInitialized = true;
        
        // Fix Select2 accessibility
        $(document).on('select2:open', function (e) {
          // Remove aria-hidden from Select2 dropdown
          setTimeout(function () {
            $('.select2-container--open').removeAttr('aria-hidden');
            $('.select2-dropdown').removeAttr('aria-hidden');
            $('.select2-search__field').attr('aria-label', 'Rechercher');
          }, 50);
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
        
        // Hide any modal that might be showing on page load
        $('.modal.show').removeClass('show').hide();
        $('.modal-backdrop').remove();
        $('body').removeClass('modal-open');
        
        console.log('✅ Accessibility fixes initialized');
      });
    })();
  </script>

</body>

</html>
