<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View; // <-- IMPORTANT: Import this
use App\Http\View\Composers\NotificationComposer; // <-- Import your manually created class

class ViewServiceProvider extends ServiceProvider
{
    // ... (register method)

    public function boot(): void
    {
        // Use the NotificationComposer for all views.
        View::composer('*', NotificationComposer::class);
    }
}