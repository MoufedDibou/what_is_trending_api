<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Database\Eloquent\Relations\Relation;
use App\Models\User;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton(\Modules\Geography\Services\GeographyService::class);
        $this->app->singleton(\Modules\Geography\Services\GeographyResolver::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // تحويل أسماء الفئات في polymorphic إلى أسماء مختصرة آمنة
    // يمنع حقن أسماء فئات عشوائية في قاعدة البيانات
    Relation::enforceMorphMap([
        'user' => User::class,
        'country' => \Modules\Geography\Models\Country::class,
        'governorate' => \Modules\Geography\Models\Governorate::class,
        'city' => \Modules\Geography\Models\City::class,
        'village' => \Modules\Geography\Models\Village::class,
    ]);
    }
}
