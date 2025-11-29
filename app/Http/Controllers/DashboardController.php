<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Kreait\Firebase\Contract\Database;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;

class DashboardController extends Controller
{
    protected $database;

    public function __construct(Database $database)
    {
        $this->database = $database;
    }

    public function index(Request $request)
    {
        // ===== Firebase Data =====
        $transactions = collect($this->database->getReference('transactions')->getValue() ?? [])
            ->map(function ($txn) {
                if (!is_array($txn)) {
                    return null;
                }

                // Normalize status
                $statusValue = $txn['status'] ?? $txn['Status'] ?? '';
                $txn['status_clean'] = trim(strtolower($statusValue));

                // Normalize timestamp (if stored with _seconds)
                if (isset($txn['timestamp']) && is_array($txn['timestamp']) && isset($txn['timestamp']['_seconds'])) {
                    $txn['timestamp'] = Carbon::createFromTimestamp($txn['timestamp']['_seconds'])->toDateTimeString();
                }

                return $txn;
            })
            ->filter();

        $services = collect($this->database->getReference('services')->getValue() ?? []);
        $packages = collect($this->database->getReference('packages')->getValue() ?? []);
        $users = collect($this->database->getReference('users')->getValue() ?? []);

        $admins = collect($this->database->getReference('admins')->getValue() ?? []);
        $totalStaff = $admins->filter(fn($a) => isset($a['role']) && strtolower($a['role']) === 'staff')->count();

        // ===== Transactions Card =====
        $totalTransactions = $transactions->count();
        $pendingCount = $transactions->filter(function ($txn) {
            $statusValue = strtolower(trim($txn['status'] ?? $txn['Status'] ?? ''));
            return $statusValue === '' || $statusValue === 'pending';
        })->count();
        $approvedCount = $transactions->where('status_clean', 'approved')->count();
        $completedCount = $transactions->where('status_clean', 'completed')->count();
        $declinedCount = $transactions->where('status_clean', 'declined')->count();

        // ===== Services Card =====
        $visibleServices = $services->filter(function ($s) {
            return isset($s['status']) && strtolower($s['status']) !== 'deleted';
        });
        $totalServices = $visibleServices->count();
        $activeServices = $visibleServices->filter(fn($s) => strtolower($s['status']) === 'active')->count();
        $inactiveServices = $visibleServices->filter(fn($s) => strtolower($s['status']) === 'inactive')->count();

        // ===== Packages Card =====
        $visiblePackages = $packages->filter(function ($p) {
            return isset($p['status']) && strtolower($p['status']) !== 'deleted';
        });
        $totalPackages = $visiblePackages->count();
        $activePackages = $visiblePackages->filter(fn($p) => strtolower($p['status']) === 'active')->count();
        $inactivePackages = $visiblePackages->filter(fn($p) => strtolower($p['status']) === 'inactive')->count();

        // ===== Users Card =====
        $totalUsers = $users->count();

        // Completed transactions collection (unfiltered)
        $completedTransactions = $transactions->where('status_clean', 'completed');

        // ===== Top 3 Packages =====
        $topPackages = $completedTransactions
            ->where('type', 'package')
            ->countBy('packageName')
            ->sortByDesc(fn($count) => $count)
            ->take(3)
            ->map(fn($count, $name) => ['name' => $name, 'count' => $count])
            ->values();

        // ===== Top Services (including customization aggregated) =====
        $serviceCounts = $completedTransactions
            ->where('type', 'service')
            ->countBy('serviceName');

        $customizationCount = $completedTransactions
            ->where('type', 'customization')
            ->count();

        if ($customizationCount > 0) {
            $serviceCounts->put('Customized Casket', $customizationCount);
        }

        $topServices = $serviceCounts
            ->sortByDesc(fn($count) => $count)
            ->take(3)
            ->map(fn($count, $name) => ['name' => $name, 'count' => $count])
            ->values();

        // ===== Table / Filters setup =====
        $transactions_rev = collect($this->database->getReference('transactions')->getValue() ?? [])
            ->map(function ($txn, $id) {
                $txn['id'] = $id;
                return $txn;
            })
            ->whereIn('status', ['completed', 'declined']);

        $statusFilter = $request->input('status');
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');

        $dateFilteredTransactions = $transactions_rev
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

        // Completed transactions for chart & totals (respecting filters)
        $completedTransactionsForChart = $dateFilteredTransactions->where('status', 'completed');

        // ===== Revenue totals (net only, existing) =====
        $totalRevenue = $completedTransactionsForChart->sum(fn($tx) => (float) ($tx['price'] ?? 0));

        // ===== Revenue Breakdown (by package/service/customization) =====
        $revenueBreakdown = $completedTransactionsForChart
            ->groupBy(function ($item) {
                $type = $item['type'] ?? '';
                if ($type === 'package') {
                    return $item['packageName'] ?? 'Unknown Package';
                }
                if ($type === 'service') {
                    return $item['serviceName'] ?? 'Unknown Service';
                }
                if ($type === 'customization') {
                    return 'Customized Casket';
                }
                return 'Other';
            })
            ->map(fn($group) => $group->sum('price'))
            ->sortDesc()
            ->toArray();

        // ===== Helper for timestamp -> Carbon (handles Firebase _seconds and strings) =====
        $txnToCarbon = function ($txn) {
            $timestamp = $txn['timestamp'] ?? null;
            if (is_array($timestamp) && isset($timestamp['_seconds'])) {
                return Carbon::createFromTimestamp($timestamp['_seconds']);
            }
            if ($timestamp) {
                try {
                    return Carbon::parse($timestamp);
                } catch (\Exception $e) {
                    return null;
                }
            }
            return null;
        };

        // ===== Monthly revenue (labels & values) - using filtered completed transactions =====
        $monthlyRevenue = $completedTransactionsForChart
            ->groupBy(function ($txn) use ($txnToCarbon) {
                $d = $txnToCarbon($txn);
                return $d ? $d->format('Y-m M') : 'Unknown Date';
            })
            ->map(fn($group) => $group->sum(fn($tx) => (float) ($tx['price'] ?? 0)))
            ->sortKeys();

        $monthlyRevenueKeys = $monthlyRevenue->keys()->all();
        $monthlyRevenueVals = $monthlyRevenue->values()->all();

        // ===== Quarterly revenue =====
        $quarterlyRevenue = $completedTransactionsForChart
            ->groupBy(function ($txn) use ($txnToCarbon) {
                $d = $txnToCarbon($txn);
                if (! $d) return 'Unknown Date';
                $quarter = (int) ceil($d->month / 3);
                return $d->format('Y') . ' Q' . $quarter;
            })
            ->map(fn($group) => $group->sum(fn($tx) => (float) ($tx['price'] ?? 0)))
            ->sortKeys();

        $quarterlyRevenueKeys = $quarterlyRevenue->keys()->all();
        $quarterlyRevenueVals = $quarterlyRevenue->values()->all();

        // ===== Yearly revenue =====
        $yearlyRevenue = $completedTransactionsForChart
            ->groupBy(function ($txn) use ($txnToCarbon) {
                $d = $txnToCarbon($txn);
                return $d ? $d->format('Y') : 'Unknown Date';
            })
            ->map(fn($group) => $group->sum(fn($tx) => (float) ($tx['price'] ?? 0)))
            ->sortKeys();

        $yearlyRevenueKeys = $yearlyRevenue->keys()->all();
        $yearlyRevenueVals = $yearlyRevenue->values()->all();

        // ===== NEW: Compute gross / discounts / net and monthly gross values =====
        $grossRevenue = 0.0;
        $netRevenue = 0.0;
        $discountsTotal = 0.0;

        $monthlyGrossMap = [];
        $monthlyNetMap = [];

        $toFloat = fn($v) => is_numeric($v) ? (float) $v : 0.0;

        foreach ($completedTransactionsForChart as $txn) {
            $net = $toFloat($txn['price'] ?? 0);
            $discount = $toFloat($txn['discount_amount'] ?? 0);

            if (isset($txn['original_price']) && is_numeric($txn['original_price'])) {
                $original = $toFloat($txn['original_price']);
            } else {
                // reconstruct original if not present
                $original = $net + $discount;
            }

            $grossRevenue += $original;
            $netRevenue += $net;
            $discountsTotal += max(0, $original - $net);

            // monthly key same format as monthlyRevenue keys: Y-m M
            $d = null;
            $ts = $txn['timestamp'] ?? null;
            if (is_array($ts) && isset($ts['_seconds'])) {
                $d = Carbon::createFromTimestamp($ts['_seconds']);
            } elseif ($ts) {
                try {
                    $d = Carbon::parse($ts);
                } catch (\Exception $e) {
                    $d = null;
                }
            }

            $monthKey = $d ? $d->format('Y-m M') : 'Unknown Date';
            $monthlyGrossMap[$monthKey] = ($monthlyGrossMap[$monthKey] ?? 0) + $original;
            $monthlyNetMap[$monthKey] = ($monthlyNetMap[$monthKey] ?? 0) + $net;
        }

        ksort($monthlyGrossMap);
        ksort($monthlyNetMap);

        // Align monthlyGrossVals with monthlyRevenueKeys so chart labels match
        $monthlyGrossVals = [];
        if (!empty($monthlyRevenueKeys)) {
            foreach ($monthlyRevenueKeys as $k) {
                $monthlyGrossVals[] = isset($monthlyGrossMap[$k]) ? round($monthlyGrossMap[$k], 2) : 0;
            }
        } else {
            // fallback
            $monthlyGrossVals = array_values($monthlyGrossMap);
        }

        $grossRevenue = round($grossRevenue, 2);
        $netRevenue = round($netRevenue, 2);
        $discountsTotal = round($discountsTotal, 2);

        // ===== Return view with all variables (including quarterly/yearly to avoid undefined variable errors) =====
        return view('admin.dashboard', compact(
            'totalTransactions',
            'pendingCount',
            'approvedCount',
            'completedCount',
            'declinedCount',
            'totalServices',
            'activeServices',
            'inactiveServices',
            'totalPackages',
            'activePackages',
            'inactivePackages',
            'totalUsers',
            'totalStaff',
            'totalRevenue',
            'grossRevenue',
            'discountsTotal',
            'netRevenue',
            'monthlyRevenueKeys',
            'monthlyRevenueVals',
            'monthlyGrossVals',
            'quarterlyRevenueKeys',
            'quarterlyRevenueVals',
            'yearlyRevenueKeys',
            'yearlyRevenueVals',
            'topPackages',
            'topServices',
            'revenueBreakdown',
            'transactionsForTable'
        ));
    }
    public function exportTopSalesPdf(Request $request)
{
    $type = $request->input('type'); // services or packages
    $month = $request->input('month');
    $year = $request->input('year');

    $transactions = collect($this->database->getReference('transactions')->getValue() ?? [])
        ->filter(fn($tx) => isset($tx['status']) && strtolower($tx['status']) === 'completed')
        ->filter(function($tx) use ($month, $year) {
            if (!isset($tx['timestamp'])) return false;

            $date = is_array($tx['timestamp']) && isset($tx['timestamp']['_seconds'])
                ? Carbon::createFromTimestamp($tx['timestamp']['_seconds'])
                : Carbon::parse($tx['timestamp']);

            return $date->month == $month && $date->year == $year;
        });

    // COUNTING LOGIC
    if ($type === 'services') {
        $counts = $transactions
            ->where('type', 'service')
            ->countBy('serviceName');

        $customCount = $transactions->where('type', 'customization')->count();
        if ($customCount > 0) {
            $counts->put('Customized Casket', $customCount);
        }
    } else {
        $counts = $transactions
            ->where('type', 'package')
            ->countBy('packageName');
    }

    $top10 = $counts->sortDesc()
        ->take(10)
        ->map(fn($count, $name) => ['name' => $name, 'count' => $count])
        ->values();

    $data = [
        'top10' => $top10,
        'month' => $month,
        'year' => $year,
        'title' => $type === 'services' ? "Top 10 Services" : "Top 10 Packages"
    ];

    $pdf = Pdf::loadView('top10reportpdf', $data);
    return $pdf->download("top10_{$type}_{$year}_{$month}.pdf");
}


    public function exportPdf(Request $request)
    {
        $transactions = $this->getFilteredTransactions($request);
        $totalRevenue = $transactions->where('status', 'completed')->sum('price');
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');
        $generatedBy = $request->input('user_name');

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

    // Helper to get filtered transactions (used by exportPdf)
    private function getFilteredTransactions(Request $request)
    {
        $transactions = collect($this->database->getReference('transactions')->getValue() ?? [])
            ->map(function ($txn, $id) {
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
