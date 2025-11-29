<?php

namespace App\Http\View\Composers;

use Illuminate\View\View;
use Kreait\Firebase\Factory; // Import Firebase Factory
use Carbon\Carbon;              // Import Carbon for time formatting

class NotificationComposer
{
    protected $database;
    protected $tableName = 'transactions';

    /**
     * Initialize the composer with a database connection.
     */
    public function __construct()
    {
        // Establish Firebase connection, just like in your controller
        $factory = (new Factory)
            ->withServiceAccount(config('firebase.credentials.file'))
            ->withDatabaseUri(config('firebase.database_url'));

        $this->database = $factory->createDatabase();
    }

    /**
     * Bind data to the view.
     *
     * @param  \Illuminate\View\View  $view
     * @return void
     */
    public function compose(View $view)
    {
        // Fetch all transactions from Firebase
        $allTransactions = $this->database->getReference($this->tableName)->getValue() ?? [];

        // Filter for only 'pending' transactions
        $pendingTransactions = collect($allTransactions)->filter(function ($txn) {
            // Check for status, case-insensitively
            $status = isset($txn['status']) ? strtolower(trim($txn['status'])) : 'pending';
            return $status === 'pending';
        });

        // Format the notifications for the dropdown
        $formattedNotifications = $pendingTransactions->map(function ($txn) {
            // Ensure timestamp exists and is in the expected format
            $timestamp = $txn['timestamp']['_seconds'] ?? time();
            return [
                'fullName' => $txn['fullname'] ?? 'N/A',
                'time_ago' => Carbon::createFromTimestamp($timestamp)->diffForHumans(),
            ];
        })->sortByDesc(function ($txn, $key) use ($pendingTransactions) {
            // Sort by the original timestamp to show newest first
            return $pendingTransactions[$key]['timestamp']['_seconds'] ?? 0;
        });

        // Share the count and the formatted list with any view this composer is attached to
        $view->with('notificationCount', $formattedNotifications->count());
        $view->with('pendingNotifications', $formattedNotifications);
    }
}