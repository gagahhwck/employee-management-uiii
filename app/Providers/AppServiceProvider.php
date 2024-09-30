<?php

namespace App\Providers;

use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Blade;

class AppServiceProvider extends ServiceProvider
{
  /**
   * Register any application services.
   *
   * @return void
   */
  public function register()
  {
    //
  }

  /**
   * Bootstrap any application services.
   *
   * @return void
   */
  public function boot()
  {
    if ($this->app->environment('production')) {
      \URL::forceScheme('https');
    }

    Blade::if('permission', function ($permission) {
      $explode = explode('|', $permission);
      if (count($explode) > 1) {
        foreach ($explode as $value) {
          if (in_array($value, session('user')->permission_names)) {
            return true;
          }
        }
        return false;
      } else {
        return in_array($permission, session('user')->permission_names);
      }
    });

    Blade::if('role', function ($role) {
      $explode = explode('|', $role);
      if (count($explode) > 1) {
        foreach ($explode as $value) {
          if (in_array($value, session('user')->role_names)) {
            return true;
          }
        }
        return false;
      } else {
        return in_array($role, session('user')->role_names);
      }
    });

    // Custom Blade directive for Rupiah format
    Blade::directive('rupiah', function ($nominal) {
      return "<?php echo 'Rp ' . number_format($nominal ?? 0, 0, ',', '.'); ?>";
    });

    Blade::directive('rupiah1', function ($nominal) {
      return "<?php echo number_format($nominal ?? 0, 0, ',', '.'); ?>";
    });
  }
}
