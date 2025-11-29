<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Kreait\Firebase\Contract\Database;
use Carbon\Carbon;

class InventoryController extends Controller
{
    protected $database;
    protected $tableName = 'inventory';

    public function __construct(Database $database)
    {
        $this->database = $database;
    }

    public function index()
    {
        return view('admin.inventory');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'item_name' => 'required|string|max:255',
            'category'  => 'required|string|max:255',
            'quantity'  => 'required|integer|min:0',
            'length'    => 'nullable|numeric|min:0',
            'width'     => 'nullable|numeric|min:0',
            'unit'      => 'nullable|string|max:50',
        ]);

        $validated['status'] = (int)$validated['quantity'] <= 10 ? 'Low Stock' : 'In Stock';
        $validated['created_at'] = Carbon::now()->toDateTimeString();
        $validated['updated_at'] = $validated['created_at'];

        $newItemRef = $this->database->getReference($this->tableName)->push($validated);

        return response()->json(['message' => 'Inventory item added successfully.', 'id' => $newItemRef->getKey()]);
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'item_name' => 'required|string|max:255',
            'category'  => 'required|string|max:255',
            'quantity'  => 'required|integer|min:0',
            'length'    => 'nullable|numeric|min:0',
            'width'     => 'nullable|numeric|min:0',
            'unit'      => 'nullable|string|max:50',
            'adjustment_reason' => 'nullable|string|max:500',
            'adjustment_note'   => 'nullable|string|max:2000',
            'user_name'         => 'nullable|string|max:255',
        ]);

        $itemRef = $this->database->getReference($this->tableName . '/' . $id);
        $current = $itemRef->getValue() ?? [];

        $oldQty = isset($current['quantity']) ? (int)$current['quantity'] : null;
        $newQty = (int)$validated['quantity'];

        $updatePayload = [
            'item_name'  => $validated['item_name'],
            'category'   => $validated['category'],
            'length'     => isset($validated['length']) ? (float)$validated['length'] : ($current['length'] ?? null),
            'width'      => isset($validated['width']) ? (float)$validated['width'] : ($current['width'] ?? null),
            'unit'       => $validated['unit'] ?? ($current['unit'] ?? null),
            'quantity'   => $newQty,
            'status'     => $newQty <= 10 ? 'Low Stock' : 'In Stock',
            'updated_at' => Carbon::now()->toDateTimeString(),
        ];

        $itemRef->update($updatePayload);

        if ($oldQty !== null && $newQty < $oldQty) {
            $reason = $validated['adjustment_reason'] ?? 'Unspecified';
            $note = $validated['adjustment_note'] ?? '';
            $user = $validated['user_name'] ?? ($request->user()?->name ?? 'system');
            $createdAt = Carbon::now()->toDateTimeString();
            $difference = $oldQty - $newQty;

            $adjustmentPayload = [
                'inventory_id' => $id,
                'old_quantity' => $oldQty,
                'new_quantity' => $newQty,
                'difference'   => $difference,
                'reason'       => $reason,
                'note'         => $note,
                'user'         => $user,
                'created_at'   => $createdAt,
            ];

            $this->database->getReference('inventory_adjustments/' . $id)->push($adjustmentPayload);

            $itemRef->update([
                'last_adjustment' => [
                    'reason'       => $reason,
                    'note'         => $note,
                    'difference'   => $difference,
                    'old_quantity' => $oldQty,
                    'new_quantity' => $newQty,
                    'user'         => $user,
                    'created_at'   => $createdAt,
                ]
            ]);
        }

        return response()->json(['message' => 'Inventory item updated successfully.']);
    }

    public function archive(Request $request, $id)
    {
        $itemRef = $this->database->getReference($this->tableName . '/' . $id);
        $current = $itemRef->getValue() ?? null;

        if (! $current) {
            return response()->json(['message' => 'Item not found.'], 404);
        }

        $archivedBy = $request->user()?->name ?? $request->input('user_name') ?? 'system';
        $archivedAt = Carbon::now()->toDateTimeString();

        $itemRef->update([
            'archived'     => true,
            'archived_by'  => $archivedBy,
            'archived_at'  => $archivedAt,
            'updated_at'   => $archivedAt,
        ]);

        return response()->json(['message' => 'Item archived. It will be permanently removed after 30 days.']);
    }

    public function destroy($id)
    {
        $this->database->getReference($this->tableName . '/' . $id)->remove();
        $this->database->getReference('inventory_adjustments/' . $id)->remove();

        return response()->json(['message' => 'Inventory item deleted successfully.']);
    }

    public function search(Request $request)
    {
        $searchQuery = $request->query('search', '');
        $categoryFilter = $request->query('category', 'All');

        $inventorySnapshot = $this->database->getReference($this->tableName)->getValue();

        $results = [];
        if ($inventorySnapshot && is_array($inventorySnapshot)) {
            foreach ($inventorySnapshot as $key => $item) {
                if (!is_array($item) || !isset($item['item_name'])) {
                    continue;
                }

                // SKIP archived items in the active list
                if (isset($item['archived']) && $item['archived']) {
                    continue;
                }

                $categoryMatch = ($categoryFilter === 'All') || (isset($item['category']) && strcasecmp($item['category'], $categoryFilter) === 0);
                $searchMatch = empty($searchQuery) || (stripos($item['item_name'], $searchQuery) !== false) || (isset($item['category']) && stripos($item['category'], $searchQuery) !== false);

                if ($categoryMatch && $searchMatch) {
                    $normalized = [
                        'id'       => $key,
                        'item_name'=> $item['item_name'] ?? '',
                        'category' => $item['category'] ?? '',
                        'quantity' => isset($item['quantity']) ? (int)$item['quantity'] : 0,
                        'length'   => isset($item['length']) ? $item['length'] : '',
                        'width'    => isset($item['width']) ? $item['width'] : '',
                        'unit'     => $item['unit'] ?? '',
                        'status'   => $item['status'] ?? ((isset($item['quantity']) && (int)$item['quantity'] <= 10) ? 'Low Stock' : 'In Stock'),
                        'last_adjustment' => $item['last_adjustment'] ?? null,
                        'created_at' => $item['created_at'] ?? null,
                        'updated_at' => $item['updated_at'] ?? null,
                    ];

                    $results[] = $normalized;
                }
            }
        }

        usort($results, fn($a, $b) => strcasecmp($a['item_name'], $b['item_name']));

        return response()->json($results);
    }

    public function adjustments($id)
    {
        $ref = $this->database->getReference('inventory_adjustments/' . $id);
        $vals = $ref->getValue() ?? [];

        $result = [];
        if (is_array($vals)) {
            foreach ($vals as $key => $row) {
                if (!is_array($row)) continue;
                $row['_key'] = $key;
                $result[] = $row;
            }

            usort($result, function ($a, $b) {
                $ta = $a['created_at'] ?? '';
                $tb = $b['created_at'] ?? '';
                return strcmp($tb, $ta);
            });
        }

        return response()->json($result);
    }

 public function archivedIndex(Request $request)
{
    $searchQuery = $request->query('search', '');
    $categoryFilter = $request->query('category', 'All');

    $inventorySnapshot = $this->database->getReference($this->tableName)->getValue();

    $results = [];
    if ($inventorySnapshot && is_array($inventorySnapshot)) {
        foreach ($inventorySnapshot as $key => $item) {
            if (!is_array($item)) continue;
            if (!isset($item['archived']) || !$item['archived']) continue;

            $categoryMatch = ($categoryFilter === 'All') ||
                             (isset($item['category']) && strcasecmp($item['category'], $categoryFilter) === 0);

            $searchMatch = empty($searchQuery) ||
                           stripos($item['item_name'], $searchQuery) !== false;

            if ($categoryMatch && $searchMatch) {
                $item['id'] = $key;
                $results[] = $item;
            }
        }
    }

    usort($results, fn($a, $b) => strcasecmp($a['item_name'], $b['item_name']));
    return response()->json($results);
}
public function restore($id)
{
    $itemRef = $this->database->getReference($this->tableName . '/' . $id);
    $current = $itemRef->getValue();

    if (!$current || !isset($current['archived']) || !$current['archived']) {
        return response()->json(['message' => 'Item not archived or does not exist'], 404);
    }

    $itemRef->update([
        'archived' => false,
        'archived_by' => null,
        'archived_at' => null,
        'updated_at' => Carbon::now()->toDateTimeString(),
    ]);

    return response()->json(['message' => 'Item restored successfully']);
}

}
