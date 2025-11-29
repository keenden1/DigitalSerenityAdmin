<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Kreait\Firebase\Contract\Database;

class OrderController extends Controller
{
    protected $database;

    public function __construct(Database $database)
    {
        $this->database = $database;
    }

    /**
     * This is an EXAMPLE method where you would update an order's status.
     * The inventory deduction logic is placed here.
     *
     * @param Request $request
     * @param string $orderId The unique ID of the order to update.
     * @return \Illuminate\Http\JsonResponse
     */
    public function updateOrderStatus(Request $request, $orderId)
    {
        $newStatus = $request->input('status');

        // Your logic to update the order's status in Firebase would go here...
        // For example:
        // $this->database->getReference('orders/' . $orderId)->update(['status' => $newStatus]);

        // =================================================================
        // == START: AUTOMATIC INVENTORY DEDUCTION LOGIC
        // =================================================================

        // 1. Only run this logic if the order is being marked as "Completed"
        if ($newStatus === 'Completed') {
            // 2. Get the details of the order being completed
            $orderRef = $this->database->getReference('orders/' . $orderId);
            $order = $orderRef->getValue();

            // Ensure the order and its item details exist
            if ($order && isset($order['category']) && isset($order['item_name'])) {

                // 3. Only deduct stock for items in the "Casket" category
                if ($order['category'] === 'Casket') {
                    $casketNameToDeduct = $order['item_name'];

                    // 4. Find the matching casket in the inventory
                    $inventoryRef = $this->database->getReference('inventory');
                    $inventoryItemQuery = $inventoryRef->orderByChild('item_name')->equalTo($casketNameToDeduct)->limitToFirst(1);
                    $inventoryItemSnapshot = $inventoryItemQuery->getValue();
                    
                    if (!empty($inventoryItemSnapshot)) {
                        // Firebase returns an associative array, so we get the key (ID) and data
                        $inventoryItemId = array_key_first($inventoryItemSnapshot);
                        $inventoryItem = $inventoryItemSnapshot[$inventoryItemId];

                        // 5. Calculate new quantity and status
                        $currentQuantity = (int)$inventoryItem['quantity'];
                        $newQuantity = $currentQuantity - 1;
                        $newStatus = $newQuantity <= 10 ? 'Low Stock' : 'In Stock';
                        
                        // 6. Update the inventory item with the new quantity and status
                        $itemToUpdateRef = $this->database->getReference('inventory/' . $inventoryItemId);
                        $itemToUpdateRef->update([
                            'quantity' => $newQuantity,
                            'status' => $newStatus
                        ]);
                    }
                }
            }
        }

        // =================================================================
        // == END: AUTOMATIC INVENTORY DEDUCTION LOGIC
        // =================================================================

        return response()->json(['message' => 'Order status updated successfully. Inventory adjusted if applicable.']);
    }
}