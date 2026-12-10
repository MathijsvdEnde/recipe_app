<?php

namespace App\Providers;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate;
use App\Models\User;
use App\Models\Recipe;
use App\Models\Review;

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
        Model::preventLazyLoading();

        Gate::define('edit-recipe', function (User $user, Recipe $recipe) {
            return $recipe->user->is($user);
        });

        Gate::define('edit-review', function (User $user, Review $review) {
            return $review->user->is($user);
        });

        Gate::define('write-review', function (User $user, Recipe $recipe, Review $review) {
            return $recipe->user->isNot($user);

            //TODO: user should not be able to write multiple reviews
        });

        Gate::define('authenticate', function (User $user) {
            return $user->isNot(auth()->user());
        });
    }
}
