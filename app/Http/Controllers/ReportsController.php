<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Kreait\Firebase\Factory;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth;

class ReportsController extends Controller
{
    protected $database;

    public function __construct()
    {
        $factory = (new Factory)
            ->withServiceAccount(config('firebase.credentials.file'))
            ->withDatabaseUri(config('firebase.database_url'));

        $this->database = $factory->createDatabase();
    }

    public function index(Request $request)
    {
        // All this initial filtering logic is correct and remains unchanged.
        $transactions = collect($this->database->getReference('transactions')->getValue() ?? [])->map(function ($txn, $id) {
            $txn['id'] = $id;
            return $txn;
        })
            ->whereIn('status', ['completed', 'declined']);

        $statusFilter = $request->input('status');
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');


        $dateFilteredTransactions = $transactions
            ->when($startDate && $endDate, function ($query) use ($startDate, $endDate) {
                $start = Carbon::parse($startDate)->startOfDay();
                $end = Carbon::parse($endDate)->endOfDay();
                return $query->filter(function ($txn) use ($start, $end) {
                    return !empty($txn['timestamp']) && Carbon::parse($txn['timestamp'])->between($start, $end);
                });
            });


        $transactionsForTable = $dateFilteredTransactions
            ->when($statusFilter, function ($query, $status) {
                return $query->where('status', $status);
            });


        $completedTransactionsForChart = $dateFilteredTransactions->where('status', 'completed');

        $totalRevenue = $completedTransactionsForChart->sum('price');

        // ===================================================================
        // == START: MODIFIED LOGIC FOR REVENUE BREAKDOWN (THE FIX)         ==
        // ===================================================================

        // This is a cleaner way to group and sum, handling all types correctly.
        $revenueBreakdown = $completedTransactionsForChart
            ->groupBy(function ($item) {
                // Check the 'type' of the transaction first
                $type = $item['type'] ?? '';

                if ($type === 'package') {
                    return $item['packageName'] ?? 'Unknown Package';
                }
                if ($type === 'service') {
                    return $item['serviceName'] ?? 'Unknown Service';
                }
                if ($type === 'customization') {
                    return 'Customized Casket'; // Assign our custom name
                }

                // Fallback for any records that might be missing a 'type'
                return 'Other';
            })
            ->map(function ($group) {
                // For each group, sum the 'price'
                return $group->sum('price');
            })
            ->sortDesc() // Sort the final totals in descending order
            ->toArray();

        // ===================================================================
        // == END: MODIFIED LOGIC                                           ==
        // ===================================================================

        return view('admin.reports', [
            'transactions' => $transactionsForTable,
            'totalRevenue' => $totalRevenue,
            'revenueBreakdown' => $revenueBreakdown,
        ]);
    }

    public function exportPdf(Request $request)
    {
        // This function is correct and does not need any changes.
        $transactions = $this->getFilteredTransactions($request);
        $totalRevenue = $transactions->where('status', 'completed')->sum('price');
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');

        $generatedBy = 'System';

        if (Auth::check()) {
            $uid = Auth::id();
            $userData = $this->database->getReference('admins/' . $uid)->getValue();
            if ($userData && !empty($userData['fullname'])) {
                $generatedBy = $userData['fullname'];
            } else {
                $generatedBy = Auth::user()->email;
            }
        }

        $data = [
            'transactions' => $transactions,
            'totalRevenue' => $totalRevenue,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'generatedBy' => $generatedBy,
        ];

        $pdf = Pdf::loadView('reportpdf', $data);
        return $pdf->download('report-' . now()->format('Y-m-d') . '.pdf');
    }

    // This helper method is correct and does not need any changes.
    private function getFilteredTransactions(Request $request)
    {
        $transactions = collect($this->database->getReference('transactions')->getValue() ?? [])->map(function ($txn, $id) {
            $txn['id'] = $id;
            return $txn;
        })
            ->whereIn('status', ['completed', 'declined']);

        $statusFilter = $request->input('status');
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');

        $dateFilteredTransactions = $transactions->when($startDate && $endDate, function ($query) use ($startDate, $endDate) {
            $start = Carbon::parse($startDate)->startOfDay();
            $end = Carbon::parse($endDate)->endOfDay();
            return $query->filter(function ($txn) use ($start, $end) {
                return !empty($txn['timestamp']) && Carbon::parse($txn['timestamp'])->between($start, $end);
            });
        });

        return $dateFilteredTransactions->when($statusFilter, function ($query, $status) {
            return $query->where('status', $status);
        });
    }
}
