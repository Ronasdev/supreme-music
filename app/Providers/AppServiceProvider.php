<?php

namespace App\Providers;

use App\Models\Song;
use App\Models\Album;
use App\Helpers\CartHelper;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\Database\Eloquent\Relations\Relation;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // la pagination
        Paginator::useBootstrap();
        
        // Configuration pour les URL de Media Library
        // Aucune configuration supplémentaire nécessaire ici
        // Laravel storage:link devrait suffir

        // Définit la map des modèles pour les relations polymorphiques
        // Résout l'erreur "Class album not found"
        Relation::morphMap([
            'album' => Album::class,
            'song' => Song::class,
        ]);

        // Partage la fonction isInCart avec toutes les vues
        View::composer('*', function ($view) {
            $view->with('isInCart', function ($id, $type) {
                return CartHelper::isInCart($id, $type);
            });
        });
    }
}
