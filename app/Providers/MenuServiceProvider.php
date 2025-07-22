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

      // Share all menuData to all the views
      \View::share('menuData', [$verticalMenuData]);
    } catch (\Exception $e) {
      \Log::error('Menu loading error: ' . $e->getMessage());
      // Fallback to default menu data
      \View::share('menuData', [$this->getDefaultMenuData()]);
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
