<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\View; // 1. IMPORT THE VIEW FACADE
use Kreait\Firebase\Contract\Database; // 2. IMPORT FIREBASE DATABASE
use Carbon\Carbon; // 3. IMPORT CARBON FOR TIME
use Cloudinary\Cloudinary;

class AppServiceProvider extends ServiceProvider
{
    public function register()
    {
        $this->app->singleton(Cloudinary::class, function () {
            return new Cloudinary();
        });
    }

    public function boot(Database $database) // 4. INJECT THE DATABASE
    {
        // Disable all DB-related configs (for Firebase apps, etc.)
        Config::set('database.default', null);
        Config::set('session.driver', 'file');
        Config::set('cache.default', 'array');
        Config::set('queue.default', 'sync');

        // ===================================================================
        // == START: NEW NOTIFICATION LOGIC                                 ==
        // ===================================================================

        // Use a View Composer to share data with all views (*).
        View::composer('*', function ($view) use ($database) {
            $transactions = collect($database->getReference('transactions')->getValue() ?? []);

            // Filter for transactions that are 'pending' or have no status set.
            $pendingNotifications = $transactions->filter(function ($txn) {
                if (!is_array($txn)) return false;
                $status = strtolower(trim($txn['status'] ?? ''));
                return $status === 'pending' || $status === '';
            })
            ->sortByDesc('timestamp') // Show the newest first
            ->map(function ($notification) {
                // IMPORTANT: Pass the raw, ISO-formatted timestamp to the view
                $notification['timestamp'] = isset($notification['timestamp'])
                    ? Carbon::parse($notification['timestamp'])->toIso8601String()
                    : now()->toIso8601String();

                // Standardize the name field
                $notification['fullName'] = $notification['fullname'] ?? 'N/A';
                
                return $notification;
            });

            // Share the prepared notifications and their count with the view.
            $view->with('pendingNotifications', $pendingNotifications);
            $view->with('notificationCount', $pendingNotifications->count());
        });

        // ===================================================================
        // == END: NEW NOTIFICATION LOGIC                                   ==
        // ===================================================================
    }
}