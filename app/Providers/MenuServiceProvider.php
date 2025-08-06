<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\ConsularCard;
use App\Models\Notification;

class MenuServiceProvider extends ServiceProvider
{
  /**
   * Register services.
   */
  public function register(): void
  {
    //
  }

  /**
   * Bootstrap services.
   */
  public function boot(): void
  {
    try {
      $verticalMenuJson = file_get_contents(base_path('resources/menu/verticalMenu.json'));
      $verticalMenuData = json_decode($verticalMenuJson);

      // Check for JSON decode errors
      if (json_last_error() !== JSON_ERROR_NONE) {
        \Log::error('Menu JSON decode error: ' . json_last_error_msg());
        $verticalMenuData = $this->getDefaultMenuData();
      }

      // Update dynamic badges with real counts
      if ($verticalMenuData && isset($verticalMenuData->menu)) {
        $this->updateDynamicBadges($verticalMenuData->menu);
      }

      // Share menu data to views with filtering applied at view level
      \View::composer('*', function ($view) use ($verticalMenuData) {
        if ($verticalMenuData && isset($verticalMenuData->menu)) {
          try {
            $filteredMenu = $this->filterMenuByPermissions($verticalMenuData->menu);
            $verticalMenuData->menu = $filteredMenu;
          } catch (\Exception $e) {
            \Log::warning('Menu filtering error: ' . $e->getMessage());
            // Keep original menu if filtering fails
          }
        }
        $view->with('menuData', [$verticalMenuData]);
      });
      
    } catch (\Exception $e) {
      \Log::error('Menu loading error: ' . $e->getMessage());
      // Fallback to default menu data
      \View::share('menuData', [$this->getDefaultMenuData()]);
    }
  }

  /**
   * Filter menu items based on user permissions
   */
  private function filterMenuByPermissions($menuItems)
  {
    // Return all menu items if user is not authenticated or if auth system is not ready
    try {
      if (!auth()->check() || !auth()->user()) {
        return $menuItems; // Show all menu items for non-authenticated users
      }
    } catch (\Exception $e) {
      \Log::warning('Auth check failed in menu filtering: ' . $e->getMessage());
      return $menuItems; // Fallback to showing all menu items
    }

    $user = auth()->user();
    $filteredMenu = [];

    foreach ($menuItems as $menuItem) {
      // Skip menu headers (they don't need permissions)
      if (isset($menuItem->menuHeader)) {
        $filteredMenu[] = $menuItem;
        continue;
      }

      // Check if user has permission for this menu item
      if ($this->userHasMenuPermission($user, $menuItem)) {
        // Clone the menu item to avoid modifying the original
        $filteredMenuItem = clone $menuItem;
        
        // Filter submenu items if they exist
        if (isset($menuItem->submenu)) {
          $filteredSubmenu = [];
          foreach ($menuItem->submenu as $submenuItem) {
            if ($this->userHasMenuPermission($user, $submenuItem)) {
              $filteredSubmenu[] = $submenuItem;
            }
          }
          
          // Only include parent menu if it has accessible submenu items or is directly accessible
          if (!empty($filteredSubmenu) || isset($menuItem->url)) {
            $filteredMenuItem->submenu = $filteredSubmenu;
            $filteredMenu[] = $filteredMenuItem;
          }
        } else {
          // Menu item without submenu
          $filteredMenu[] = $filteredMenuItem;
        }
      }
    }

    return $filteredMenu;
  }

  /**
   * Check if user has permission for a specific menu item
   */
  private function userHasMenuPermission($user, $menuItem)
  {
    // Safety check
    if (!$user || !$menuItem) {
      return false;
    }

    // Super admin can see everything
    if (isset($user->role) && ($user->role === 'super_admin' || $user->role === 'admin')) {
      return true;
    }

    // For now, show all menu items to authenticated users (less restrictive)
    // TODO: Implement granular permissions later when all permissions are properly set up
    return true;

    // Map menu slugs to required permissions
    $menuPermissions = [
      // Dashboard - accessible to all authenticated users
      'dashboard' => null,
      
      // Citizens management
      'citizens' => 'view citizens',
      'citizens.index' => 'view citizens',
      'citizens.create' => 'create citizens',
      'citizens.expired-passports' => 'view citizens',
      
      // Consular Cards
      'consular-cards' => 'view consular-cards',
      'consular-cards.index' => 'view consular-cards',
      'consular-cards.dashboard' => 'view consular-cards',
      'consular-cards.create' => 'create consular-cards',
      'consular-cards.pending' => 'view consular-cards',
      'card-templates.index' => 'manage templates',
      
      // Passports & ID Cards
      'passports' => 'view passports',
      'passports.index' => 'view passports',
      'passports.create' => 'create passports',
      'passports.dashboard' => 'view passports',
      'passports.passport' => 'view passports',
      'passports.national_id' => 'view passports',
      
      // Civil Status
      'civil-status' => 'view civil-status',
      'civil-status.dashboard' => 'view civil-status',
      'civil-status.births' => 'view civil-status',
      'civil-status.marriages' => 'view civil-status',
      'civil-status.deaths' => 'view civil-status',
      'civil-status.recognitions' => 'view civil-status',
      'civil-status.corrections' => 'view civil-status',
      'civil-status.late-declarations' => 'view civil-status',
      'civil-status.transcriptions' => 'view civil-status',
      'civil-status.extracts' => 'view civil-status',
      
      // Visas
      'visas' => 'view visas',
      'visas.index' => 'view visas',
      'visas.dashboard' => 'view visas',
      'visas.create' => 'create visas',
      'visas.pending' => 'view visas',
      
      // Legalization
      'legalization' => 'view legalizations',
      'legalizations.index' => 'view legalizations',
      'legalizations.dashboard' => 'view legalizations',
      'legalizations.create' => 'create legalizations',
      'notarial-acts.index' => 'view legalizations',
      
      // Consular Certificates
      'consular-certificates' => 'view consular-certificates',
      'consular-certificates.index' => 'view consular-certificates',
      'consular-certificates.dashboard' => 'view consular-certificates',
      'consular-certificates.create' => 'create consular-certificates',
      'consular-certificates.residence' => 'view consular-certificates',
      'consular-certificates.life' => 'view consular-certificates',
      'consular-certificates.celibacy' => 'view consular-certificates',
      'consular-certificates.nationality' => 'view consular-certificates',
      'consular-certificates.custom' => 'view consular-certificates',
      
      // Elections
      'elections' => 'view elections',
      'elections.index' => 'view elections',
      'elections.dashboard' => 'view elections',
      'elections.voters' => 'view elections',
      'elections.stations' => 'view elections',
      'elections.candidates' => 'view elections',
      'elections.results' => 'view elections',
      'elections.observers' => 'view elections',
      
      // Social Affairs
      'social-affairs' => 'view social-cases',
      'social-affairs.index' => 'view social-cases',
      'social-affairs.dashboard' => 'view social-cases',
      'social-affairs.create' => 'create social-cases',
      
      // Appointments
      'appointments' => 'view appointments',
      'appointments.index' => 'view appointments',
      'appointments.dashboard' => 'view appointments',
      'appointments.create' => 'create appointments',
      
      // Document Management (GED)
      'document-management' => 'view documents',
      'document-management.index' => 'view documents',
      'document-management.dashboard' => 'view documents',
      'document-management.upload' => 'create documents',
      'document-management.categories' => 'manage documents',
      'document-management.archives' => 'view documents',
      'document-management.shared' => 'view documents',
      
      // Reports
      'reports' => 'view reports',
      'reports.index' => 'view reports',
      'reports.dashboard' => 'view reports',
      'reports.citizens' => 'view reports',
      'reports.cards' => 'view reports',
      
      // Notifications
      'notifications' => null, // All users can see notifications
      'notifications.index' => null,
      'notifications.dashboard' => null,
      
      // Printing
      'printing' => 'manage printing',
      'printing.jobs' => 'manage printing',
      'printing.printers' => 'manage printing',
      
      // Administration
      'users' => 'manage users',
      'users.index' => 'manage users',
      'users.create' => 'manage users',
      'settings.index' => 'manage settings',
      
      // Profile - accessible to all
      'profile' => null,
      'profile.edit' => null,
      
      // Support & Documentation - accessible to all
      'support' => null,
      'documentation' => null,
    ];

    // Get required permission for this menu item
    $requiredPermission = null;
    if (isset($menuItem->slug) && isset($menuPermissions[$menuItem->slug])) {
      $requiredPermission = $menuPermissions[$menuItem->slug];
    }

    // If no specific permission required, allow access
    if ($requiredPermission === null) {
      return true;
    }

    // Check if user has the required permission
    try {
      return $user->can($requiredPermission);
    } catch (\Exception $e) {
      \Log::warning('Permission check failed for user ' . $user->id . ' and permission ' . $requiredPermission . ': ' . $e->getMessage());
      return false; // Deny access if permission check fails
    }
  }

  /**
   * Update dynamic badges with real database counts
   */
  private function updateDynamicBadges($menuItems)
  {
    foreach ($menuItems as $menuItem) {
      // Update badges for main menu items
      if (isset($menuItem->slug)) {
        switch ($menuItem->slug) {
          case 'notifications.index':
            $count = Notification::whereNull('read_at')->count();
            if (isset($menuItem->badge)) {
              $menuItem->badge[1] = $count > 0 ? (string) $count : '';
            }
            break;
        }
      }

      // Update badges for submenu items
      if (isset($menuItem->submenu)) {
        foreach ($menuItem->submenu as $submenuItem) {
          if (isset($submenuItem->slug)) {
            switch ($submenuItem->slug) {
              case 'consular-cards.pending':
                $count = ConsularCard::where('status', 'pending')->count();
                if (isset($submenuItem->badge)) {
                  $submenuItem->badge[1] = $count > 0 ? (string) $count : '';
                }
                break;
            }
          }
        }
      }
    }
  }

  /**
   * Get default menu data as fallback
   */
  private function getDefaultMenuData()
  {
    return (object) [
      'menu' => [
        (object) [
          'url' => '/dashboard',
          'name' => 'Tableau de bord',
          'icon' => 'menu-icon tf-icons mdi mdi-view-dashboard-outline',
          'slug' => 'dashboard'
        ],
        (object) [
          'menuHeader' => 'Gestion'
        ],
        (object) [
          'url' => '/citizens',
          'name' => 'Citoyens',
          'icon' => 'menu-icon tf-icons mdi mdi-account-group-outline',
          'slug' => 'citizens.index'
        ],
        (object) [
          'url' => '/consular-cards',
          'name' => 'Cartes Consulaires',
          'icon' => 'menu-icon tf-icons mdi mdi-credit-card-outline',
          'slug' => 'consular-cards.index'
        ]
      ]
    ];
  }
}
