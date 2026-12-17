<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // One gate for tasks, labels and attachments: you can only manage your own records.
        Gate::define('manage', fn (User $user, Model $model): bool => $model->user_id === $user->id);
    }
}
