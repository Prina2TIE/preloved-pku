<?php

namespace App\Providers;

use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Paginator::useBootstrapFive();

        // Pemakaian di Blade: @rp($angka)  => Rp125.000
        Blade::directive('rp', fn ($expr) => "<?php echo 'Rp'.number_format((int) ($expr), 0, ',', '.'); ?>");
    }
}
