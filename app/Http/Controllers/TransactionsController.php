<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Kreait\Firebase\Factory;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;
use Kreait\Firebase\Messaging\CloudMessage;   // 1. IMPORT CLOUD MESSAGE
use Kreait\Firebase\Messaging\Notification;   // 2. IMPORT NOTIFICATION

class TransactionsController extends Controller
{
    protected $database;
    protected $tableName = 'transactions';
    protected $messaging; // 3. ADD A PROPERTY FOR MESSAGING

    public function __construct()
    {
        $factory = (new Factory)
            ->withServiceAccount(config('firebase.credentials.file'))
            ->withDatabaseUri(config('firebase.database_url'));

        $this->database = $factory->createDatabase();
        $this->messaging = $factory->createMessaging(); // 4. INITIALIZE MESSAGING
    }

    /**
     * UNIFIED INDEX METHOD
     * (This method is correct and remains unchanged)
     */
    public function index(Request $request)
    {
        // ... your existing, correct index method code ...
        $transactionsCollection = collect($this->database->getReference($this->tableName)->getValue() ?? []);
        $preparedTransactions = $transactionsCollection->map(function ($txn, $id) {
            if (!is_array($txn)) return null;
            $txn['id'] = $id;
            $statusValue = $txn['status'] ?? $txn['Status'] ?? null;
            $txn['status_clean'] = $statusValue ? trim(strtolower($statusValue)) : 'pending';
            if (isset($txn['timestamp']) && is_array($txn['timestamp']) && isset($txn['timestamp']['_seconds'])) {
                $txn['timestamp'] = Carbon::createFromTimestamp($txn['timestamp']['_seconds'])->toDateTimeString();
            }
            return $txn;
        })->filter();
        $searchQuery = $request->input('search');
        $statusQuery = $request->input('status');
        $typeQuery   = $request->input('filter');
        $statusFiltered = $preparedTransactions->when($statusQuery, function ($collection) use ($statusQuery) {
            $statusQueryClean = trim(strtolower($statusQuery));
            return $collection->filter(function ($txn) use ($statusQueryClean) {
                return $txn['status_clean'] === $statusQueryClean;
            });
        });
        $typeFiltered = $statusFiltered->when($typeQuery, function ($collection) use ($typeQuery) {
            return $collection->filter(function ($txn) use ($typeQuery) {
                return strtolower($txn['type'] ?? '') === strtolower($typeQuery);
            });
        });
        $finalFiltered = $typeFiltered->when($searchQuery, function ($collection) use ($searchQuery) {
            $lowerSearchQuery = strtolower($searchQuery);
            return $collection->filter(function ($txn) use ($lowerSearchQuery) {
                $nameMatches = isset($txn['fullname']) && stripos($txn['fullname'], $lowerSearchQuery) !== false;
                $idMatches = isset($txn['id']) && stripos((string) $txn['id'], $lowerSearchQuery) !== false;
                $emailMatches = isset($txn['email']) && stripos($txn['email'], $lowerSearchQuery) !== false;
                $serviceMatches = isset($txn['serviceName']) && stripos($txn['serviceName'], $lowerSearchQuery) !== false;
                $packageMatches = isset($txn['packageName']) && stripos($txn['packageName'], $lowerSearchQuery) !== false;
                return $nameMatches || $idMatches || $emailMatches || $serviceMatches || $packageMatches;
            });
        });

        $discountedQuery = $request->input('discounted'); // expected values: 'all' (default), 'discounted', 'not_discounted'

$finalFiltered = $typeFiltered->when($searchQuery, function ($collection) use ($searchQuery) {
    $lowerSearchQuery = strtolower($searchQuery);
    return $collection->filter(function ($txn) use ($lowerSearchQuery) {
        // same existing logic...
        $nameMatches = isset($txn['fullname']) && stripos($txn['fullname'], $lowerSearchQuery) !== false;
        $idMatches = isset($txn['id']) && stripos((string) $txn['id'], $lowerSearchQuery) !== false;
        $emailMatches = isset($txn['email']) && stripos($txn['email'], $lowerSearchQuery) !== false;
        $serviceMatches = isset($txn['serviceName']) && stripos($txn['serviceName'], $lowerSearchQuery) !== false;
        $packageMatches = isset($txn['packageName']) && stripos($txn['packageName'], $lowerSearchQuery) !== false;
        return $nameMatches || $idMatches || $emailMatches || $serviceMatches || $packageMatches;
    });
    });

    // NEW: filter by discounted flag
    if ($discountedQuery && $discountedQuery !== 'all') {
        $finalFiltered = $finalFiltered->filter(function ($txn) use ($discountedQuery) {
            $hasDiscount = isset($txn['discount_amount']) && floatval($txn['discount_amount']) > 0;
            if ($discountedQuery === 'discounted') return $hasDiscount;
            if ($discountedQuery === 'not_discounted') return !$hasDiscount;
            return true;
        })->values();
    } else {
        $finalFiltered = $finalFiltered->values();
    }

        if ($request->ajax()) {
            return response()->json($finalFiltered->values());
        }
        return view('admin.transactions', ['transactions' => $finalFiltered]);
    }


    /**
     * MODIFIED UPDATE STATUS METHOD
     * This now includes the push notification logic.
     */
    public function updateStatus(Request $request, $id)
    {
        $newStatus = strtolower($request->input('status'));

        if (!$newStatus) {
            return redirect()->back()->with('error', 'Status not provided.');
        }

        $txnRef = $this->database->getReference("transactions/{$id}");
        $snapshot = $txnRef->getSnapshot();

        if ($snapshot->exists()) {
            $transaction = $snapshot->getValue();

            // --- START: FIREBASE INVENTORY DEDUCTION LOGIC (UNCHANGED) ---
            if ($newStatus === 'completed' && isset($transaction['type']) && $transaction['type'] === 'customization') {
                if (!empty($transaction['sideDesign'])) {
                    $modelName = $transaction['sideDesign'];
                    $inventoryRef = $this->database->getReference('inventory');
                    $inventoryItems = $inventoryRef->getValue();
                    $itemKey = null;
                    $itemData = null;
                    if ($inventoryItems) {
                        foreach ($inventoryItems as $key => $item) {
                            if (isset($item['item_name']) && strcasecmp(trim($item['item_name']), trim($modelName)) === 0) {
                                $itemKey = $key;
                                $itemData = $item;
                                break;
                            }
                        }
                    }
                    if ($itemKey && isset($itemData['quantity']) && $itemData['quantity'] > 0) {
                        $this->database
                             ->getReference('inventory/' . $itemKey . '/quantity')
                             ->set($itemData['quantity'] - 1);
                    } else {
                        Log::warning("Inventory item not found or out of stock for model '{$modelName}' from transaction {$id}.");
                    }
                }
            }


            $updateData = ['status' => $newStatus];
            if ($newStatus === 'declined') {
                $updateData['decline_subject'] = $request->input('decline_subject', 'No Subject');
                $updateData['decline_message'] = $request->input('decline_message', 'No reason provided.');
            }
            $txnRef->update($updateData);


            if (in_array($newStatus, ['approved', 'completed', 'declined'])) {
                // We pass the original transaction data and the new status to our sender function
                $this->sendTransactionStatusNotification($transaction, $newStatus);
            }


            return redirect()->back()->with('success', "Transaction marked as '{$newStatus}'.");
        }

        return redirect()->back()->with('error', 'Transaction not found.');
    }


 public function discountStatus(Request $request, $id)
{
    // amount in pesos
    $discountAmount = $request->input('discount');
    // sanitize / numeric
    $discountAmount = is_numeric($discountAmount) ? floatval($discountAmount) : 0;

    $txnRef = $this->database->getReference("{$this->tableName}/{$id}");
    $snapshot = $txnRef->getSnapshot();

    if (!$snapshot->exists()) {
        // If form was normal POST, redirect back with error
        if ($request->wantsJson()) {
            return response()->json(['success' => false, 'message' => 'Transaction not found.'], 404);
        }
        return redirect()->back()->with('error', 'Transaction not found.');
    }

    $txn = $snapshot->getValue();

    // Ensure numeric original price
    $currentPrice = isset($txn['price']) ? floatval($txn['price']) : 0.0;

    // If original_price not set, store current price as original
    $originalPrice = isset($txn['original_price']) ? floatval($txn['original_price']) : $currentPrice;

    // New discount must not exceed originalPrice
    $discountAmount = max(0, min($discountAmount, $originalPrice));

    // Calculate new price
    $newPrice = max(0, $originalPrice - $discountAmount);

    // Update fields
    $updateData = [
        'original_price'  => $originalPrice,        // keep original
        'discount_amount' => $discountAmount,       // pesos
        'price'           => $newPrice,             // the price staff/customer should pay
        'discounted_by'   => auth()->user()->id ?? null, // optional: who applied discount
        'discounted_at'   => now()->toDateTimeString()
    ];

    try {
        $txnRef->update($updateData);

        if ($request->wantsJson()) {
            return response()->json(['success' => true, 'message' => 'Discount applied.', 'data' => $updateData]);
        }
        return redirect()->back()->with('success', 'Discount applied successfully.');
    } catch (\Exception $e) {
        Log::error("Failed applying discount on transaction {$id}: " . $e->getMessage());
        if ($request->wantsJson()) {
            return response()->json(['success' => false, 'message' => 'Failed to apply discount.'], 500);
        }
        return redirect()->back()->with('error', 'Failed to apply discount: ' . $e->getMessage());
    }
}


    /**
     * ===================================================================
     * == NEW HELPER METHOD TO SEND PUSH NOTIFICATIONS                  ==
     * ===================================================================
     */
    private function sendTransactionStatusNotification($transaction, $status)
    {
        $userId = $transaction['userId'] ?? null;
        if (!$userId) {
            Log::info("Notification not sent: Transaction is missing a userId.");
            return;
        }

        $fcmToken = $this->database->getReference('users/' . $userId . '/fcmToken')->getValue();
        if (!$fcmToken) {
            Log::info("Notification not sent: User {$userId} does not have an FCM token.");
            return;
        }

        $title = 'Transaction Update';
        $body = 'There is an update on your transaction.';

        switch ($status) {
            case 'approved':
                $title = 'Your Order is Approved!';
                $body = 'Your order has been approved and is being processed.';
                break;
            case 'completed':
                $title = 'Your Order is Completed!';
                $body = 'Thank you for your trust. Your order has been successfully completed.';
                break;
            case 'declined':
                $title = 'Your Order was Declined';
                $body = 'We are sorry, but your transaction has been declined. Please check the app for details.';
                break;
        }

        $message = CloudMessage::withTarget('token', $fcmToken)
            ->withNotification(Notification::create($title, $body));

        try {
            $this->messaging->send($message);
            Log::info("Push notification sent successfully to user {$userId}.");
        } catch (\Exception $e) {
            Log::error("Failed to send push notification to user {$userId}: " . $e->getMessage());
        }
    }
}
