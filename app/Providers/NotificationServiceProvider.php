<?php

namespace App\Providers;

use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Request;
use Kreait\Firebase\Contract\Database;
use Carbon\Carbon;

class NotificationServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        View::composer('layout.app', function ($view) {
            try {
                // ✅ Only show notifications if on /transactions or a sub-route
                if (!Request::is('transactions') && !Request::is('transactions/*')) {
                    $view->with('notificationCount', 0)
                         ->with('pendingNotifications', collect());
                    return;
                }

                // ✅ Connect to Firebase
                $database = app(Database::class);
                $transactions = $database->getReference('transactions')->getValue() ?? [];

                // ✅ Convert to collection
                $transactions = collect($transactions);

                // ✅ Filter "pending" transactions
                $pendingNotifications = $transactions->filter(function ($txn) {
                    $status = strtolower(trim($txn['status'] ?? $txn['Status'] ?? ''));
                    return $status === 'pending';
                })->map(function ($txn) {
                    $timestamp = $txn['timestamp'] ?? null;

                    // ✅ Convert to "time ago"
                    try {
                        if (is_array($timestamp) && isset($timestamp['_seconds'])) {
                            $txn['time_ago'] = Carbon::createFromTimestamp($timestamp['_seconds'])->diffForHumans();
                        } elseif (is_string($timestamp) && !empty($timestamp)) {
                            $txn['time_ago'] = Carbon::parse($timestamp)->diffForHumans();
                        } else {
                            $txn['time_ago'] = 'Just now';
                        }
                    } catch (\Exception $e) {
                        $txn['time_ago'] = 'Just now';
                    }

                    return $txn;
                })->sortByDesc('timestamp');

                // ✅ Count pending
                $notificationCount = $pendingNotifications->count();

                // ✅ Pass to Blade
                $view->with('notificationCount', $notificationCount)
                     ->with('pendingNotifications', $pendingNotifications);

            } catch (\Exception $e) {
                // Prevent crash if Firebase fails
                $view->with('notificationCount', 0)
                     ->with('pendingNotifications', collect());
            }
        });
    }
}
