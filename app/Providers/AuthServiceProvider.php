<?php

namespace App\Providers;

use App\Models\Article;
use App\Models\Avis;
use App\Policies\ArticlePolicy;
use App\Policies\AvisPolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The model to policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        Article::class => ArticlePolicy::class,
        Avis::class => AvisPolicy::class,
        // User::class => UserPolicy::class,
    ];

    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
    {
        $this->registerPolicies();

        // Si un jour tu veux des Gates globales, tu pourras les définir ici, ex :
        // Gate::define('something', function ($user) { ... });
    }
}
