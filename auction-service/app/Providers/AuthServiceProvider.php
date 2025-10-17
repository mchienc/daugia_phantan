<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;
use Laravel\Sanctum\Sanctum; // <-- Thêm dòng này
use App\Models\Sanctum\PersonalAccessToken; // <-- Thêm dòng này

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The model to policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        // 'App\Models\Model' => 'App\Policies\ModelPolicy',
    ];

    /**
     * Register any authentication / authorization services.
     *
     * @return void
     */
    public function boot()
    {
        $this->registerPolicies();

        // Bảo với Sanctum hãy dùng model tùy chỉnh của chúng ta
        Sanctum::usePersonalAccessTokenModel(PersonalAccessToken::class);
    }
}