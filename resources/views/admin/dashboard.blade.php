@extends('layout.app')

@section('content')

    <style>
        body {
            background: #f5f6fa;
        }

        .dashboard-wrapper {
            padding: 20px 0;
        }

        /* ==== Cards ==== */
        .dashboard-card {
            background: #fff;
            border-radius: 20px;
            padding: 40px 25px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.06);
            display: flex;
            flex-direction: column;
            scroll-snap-type: x mandatory;
            align-items: center;
            justify-content: space-between;
            height: auto;
            text-align: center;
            transition: transform 0.2s ease;
        }

        .dashboard-card-revenue {
            background: #fff;
            border-radius: 20px;
            padding: 40px 25px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.06);
            display: flex;
            align-items: center;
            scroll-snap-type: x mandatory;
            justify-content: space-evenly;
            text-align: center;
            transition: transform 0.2s ease;
        }



        .dashboard-card:hover {
            transform: translateY(-4px);
        }

        .dashboard-icon {
            font-size: 42px;
            color: #4a4a4a;
            margin-bottom: 5px;
            margin-top: -40px;
        }

        .dashboard-title {
            font-size: 20px;
            font-weight: 700;
            margin-bottom: 5px;
            color: #2c3e50;
        }

        .dashboard-value {
            font-size: 46px;
            font-weight: 800;
            color: #2c3e50;
            margin-top: -20px;
        }

        .dashboard-subtext {
            font-size: 16px;
            font-weight: 600;
            color: #555;
            margin: 3px 0;
        }

        .btn-view {
            font-size: 16px;
            padding: 10px 0;
            width: 60%;
            border-radius: 10px;
            margin-top: 0 !important;
        }

        #revenueChart {
            max-height: 280px;
        }

        /* ==== Tables ==== */
        .top-tables-wrapper {
            margin-top: 50px;
        }

        .top-card {
            background: #fff;
            border-radius: 16px;
            padding: 25px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.06);
        }

        .top-card h4 {
            font-weight: 700;
            color: #2c3e50;
            margin-bottom: 20px;
        }

        .table th {
            background-color: #f7f7f7;
            color: #333;
            font-weight: 600;
        }

        #transactionTable thead th {
            background-color: black !important;
            color: white !important;
        }

        .value-group {
            display: flex;
            flex-direction: column;
            /* Makes each row stack vertically */
            gap: 10px;
            /* Adds space between the rows */
        }

        .value-item {
            display: flex;
            justify-content: space-between;
            /* Aligns the values to the left and right */

        }

        .dashboard-subtext {
            font-size: 14px;
            font-weight: 600;
            color: #555;
            padding-right: 10px;
        }

        #revenueChart {
            max-width: 600px;
            margin-top: 20px;
        }

        #revenueChartpie {
            max-height: 300px;
        }

        #revenueChart {
            max-width: 600px;
        }

        .filter-card {
            background-color: #f8f9fa;
            border: 1px solid #e9ecef;
            border-radius: 0.75rem;
            padding: 1.5rem;
            margin-bottom: 2rem;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
        }

        .filter-card .form-label {
            font-weight: 500;
            margin-bottom: 0.5rem;
        }

        .status-completed {
            color: green;
            font-weight: bold;
        }

        .status-declined {
            color: red;
            font-weight: bold;
        }

        .status-pending {
            color: blue;
            font-weight: bold;
        }

        .status-approved {
            color: orange;
            font-weight: bold;
        }

        .dashboard-card-table {
            background: #fff;
            border: 1px solid #ddd;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
            text-align: center;
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        #paginationControls {
            text-align: center;
            margin-top: 20px;
        }

        #paginationControls button {
            padding: 10px 20px;
            margin: 0 10px;
            cursor: pointer;
            background-color: #007bff;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            transition: background-color 0.3s ease;
        }

        #paginationControls button:disabled {
            background-color: #ddd;
            cursor: not-allowed;
        }

        #paginationControls #pageNumber {
            font-size: 18px;
            font-weight: bold;
            margin: 0 10px;
        }


        @media (max-width:1000px) {
            #revenue-cards-slot {
                display: flex;
                flex-direction: column;
                align-items: center;
                justify-content: space-between;
            }

            #revenueChartpie {
                max-width: 600px !important;
            }

            .revenue-right {
                padding-top: 30px;
            }

        }

        @media (max-width:1100px) {

            tr .hide {
                display: none !important;
            }

            .dashboard-card-table {
                max-width: 800px;
            }

        }

        @media (max-width:1000px) {

            #card-snapper {
                max-width: 700px !important;
            }

        }

        @media (max-width:768px) {

            .dashboard-card,
            .dashboard-card-revenue {
                width: 750px;
            }

        }

        @media (max-width:668px) {

            .dashboard-card,
            .dashboard-card-revenue {
                width: 550px;
            }
        }

        @media (max-width:568px) {

            .dashboard-card,
            .dashboard-card-revenue {
                width: 450px;

            }

            .dashboard-card {
                margin-left: -15px !important;
            }
        }
    </style>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <title>Dashboard | Denmark Martinez Funeral Homes</title>
    <div class="container-lg dashboard-wrapper"style=" margin-top: -40px !important;">
        <h2 class="mb-4 fw-bold text-dark">Dashboard</h2>

        <div class="row g-4" id="card-snapper">
            <!-- Transactions -->
            <div class="col-xl-3 col-lg-4 col-md-6">
                <div class="dashboard-card">
                    <div>
                        <div class="dashboard-icon"><i class="bi bi-journal-text"></i></div>
                        <div class="dashboard-title">Transactions</div>
                        <div class="dashboard-value">{{ $totalTransactions }}</div>
                        <div class="value-group">
                            <div class="value-item">
                                <span class="dashboard-subtext">Pending: &nbsp;&nbsp;&nbsp; {{ $pendingCount }}</span>
                                <span class="dashboard-subtext">Approved: {{ $approvedCount }}</span>
                            </div>
                            <div class="value-item">
                                <span class="dashboard-subtext">Completed: &nbsp;{{ $completedCount }}</span>
                                <span class="dashboard-subtext">Declined: {{ $declinedCount }}</span>
                            </div>
                        </div>
                    </div>
                    <a href="{{ route('transactions.index') }}" class="btn btn-primary btn-view mt-3">View</a>
                </div>
            </div>

            <!-- Services -->
            <div class="col-xl-3 col-lg-4 col-md-6">
                <div class="dashboard-card">
                    <div>
                        <div class="dashboard-icon"><i class="bi bi-briefcase-fill"></i></div>
                        <div class="dashboard-title">Services</div>
                        <div class="dashboard-value">{{ $totalServices }}</div>
                        <div class="dashboard-subtext">Active: {{ $activeServices }}</div>
                        <div class="dashboard-subtext">Inactive: {{ $inactiveServices }}</div>
                    </div>
                    <a href="{{ route('services.index') }}" class="btn btn-primary btn-view mt-3">View</a>
                </div>
            </div>

            <!-- Packages -->
            <div class="col-xl-3 col-lg-4 col-md-6">
                <div class="dashboard-card">
                    <div>
                        <div class="dashboard-icon"><i class="bi bi-box-fill"></i></div>
                        <div class="dashboard-title">Packages</div>
                        <div class="dashboard-value">{{ $totalPackages }}</div>
                        <div class="dashboard-subtext">Active: {{ $activePackages }}</div>
                        <div class="dashboard-subtext">Inactive: {{ $inactivePackages }}</div>
                    </div>
                    <a href="{{ route('packages.index') }}" class="btn btn-primary btn-view mt-3">View</a>
                </div>
            </div>


            <!-- Users (Visible only for Admins) -->
            <!-- Users (Visible only for Admins) -->
            @if(session('user_role') === 'admin')
                <div class="col-xl-3 col-lg-4 col-md-6">
                    <div class="dashboard-card">
                        <div>
                            <div class="dashboard-icon"><i class="bi bi-people-fill"></i></div>
                            <div class="dashboard-title">Users</div>
                            <div class="dashboard-value">{{ $totalUsers + $totalStaff }}</div>
                            <div class="dashboard-subtext">App Users: {{ $totalUsers }}</div>
                            <div class="dashboard-subtext">Staff: {{ $totalStaff }}</div>
                        </div>
                        <a href="{{ route('users.index') }}" class="btn btn-primary btn-view mt-3">View</a>
                    </div>
                </div>
            @endif
            <div class="dashboard-card-revenue" id="revenue-cards-slot"
                style="display:flex; align-items:center; justify-content:space-around;">

                <!-- Left Side: Revenue Section -->
                <div class="revenue-left">
                    <div class="dashboard-title">Revenue</div>

                    <div class="dashboard-value">₱{{ number_format($netRevenue ?? $totalRevenue ?? 0, 2) }}</div>

                    <div class="value-group" style="margin-top:10px; text-align:left;">
                        <div class="value-item"><span class="dashboard-subtext">Gross
                                (Original):</span><strong>₱{{ number_format($grossRevenue ?? 0, 2) }}</strong></div>
                        <div class="value-item"><span class="dashboard-subtext">Total Discounts:</span><strong
                                class="text-danger">₱{{ number_format($discountsTotal ?? 0, 2) }}</strong></div>
                        <div class="value-item"><span class="dashboard-subtext">Net
                                (Collected):</span><strong>₱{{ number_format($netRevenue ?? 0, 2) }}</strong></div>
                    </div>



                    <!-- Add this where you want the range selector (e.g., above the canvas) -->
                    <div class="mb-2" id="revenueRangeWrapper"
                        style="display:flex; gap:8px; align-items:center; justify-content:center;">
                        <div class="btn-group" role="group" aria-label="Revenue range">
                            <button type="button" class="btn btn-sm btn-outline-primary active" data-range="monthly">Per
                                Month</button>
                            <button type="button" class="btn btn-sm btn-outline-primary"
                                data-range="quarterly">Quarterly</button>
                            <button type="button" class="btn btn-sm btn-outline-primary" data-range="yearly">Per
                                Year</button>
                        </div>
                    </div>

                    <canvas id="revenueChart"></canvas>

                </div>

                <!-- Right Side: Revenue Breakdown Section -->
                <div class="revenue-right">
                    <h4 class="mb-4">Revenue Breakdown by Item <br> (from Completed Transactions)</h4>
                    <canvas id="revenueChartpie"></canvas>
                </div>

            </div>

            <div class="dashboard-card-table">
                <div>

                    <div class="container-lg" style="text-align:left;">
                        <h2 class="mb-4 fw-bold text-dark">Reports Generation</h2>
                        {{-- Filter Layout with a "Clear" button --}}
                        <div class="card filter-card">
                            <form id="filterForm" class="row g-3 align-items-end" method="GET"
                                action="{{ route('admin.dashboard') }}">
                                <div class="col-lg-3 col-md-6">

                                    <label for="status" class="form-label">Filter by Status</label>
                                    <select name="status" id="status" class="form-select">
                                        <option value="">All (Completed & Declined)</option>
                                        <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>
                                            Completed</option>
                                        <option value="declined" {{ request('status') == 'declined' ? 'selected' : '' }}>
                                            Declined</option>
                                    </select>
                                </div>
                                <div class="col-lg-3 col-md-6">
                                    <label for="start_date" class="form-label">Start Date </label>
                                    <input type="date" name="start_date" id="start_date" value="{{ request('start_date') }}"
                                        class="form-control">
                                </div>
                                <div class="col-lg-3 col-md-6">
                                    <label for="end_date" class="form-label">End Date</label>
                                    <input type="date" name="end_date" id="end_date" value="{{ request('end_date') }}"
                                        class="form-control">
                                </div>
                                <input type="hidden" value="{{ session('user_name') }}" id="user_name" name="user_name">
                                <div class="col-lg-3 col-md-6">

                                    <a href="{{ route('report.pdf') }}" id="exportPdfBtn" class="btn btn-primary w-100"
                                        style="margin-bottom:20px;">
                                        Save to PDF
                                    </a>
                                    <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary w-100">
                                        Clear Filter
                                    </a>
                                </div>
                            </form>
                        </div>

                        <h5 class="fw-bold mb-3" style="text-align:left;">Total Revenue from Completed Transactions:
                            ₱{{ number_format($totalRevenue, 2) }}</h5>

                        <table class="table table-bordered table-hover" id="transactionTable">
                            <thead>
                                <tr>
                                    <th class="hide">Transaction ID</th>
                                    <th>Customer Name</th>
                                    <th>Package / Service</th>
                                    <th class="hide">Amount</th>
                                    <th>Status</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody id="transactionBody">
                                <!-- Rows will be populated dynamically by your server-side code -->

                                @forelse ($transactionsForTable as $txn)
                                    <tr class="table-row">
                                        <td class="hide">{{ $txn['id'] ?? 'N/A' }}</td>
                                        <td>{{ $txn['fullname'] ?? 'N/A' }}</td>
                                        <td>
                                            @php
                                                $itemName = 'N/A'; // Default value
                                                $type = $txn['type'] ?? '';
                                                if ($type === 'package') {
                                                    $itemName = $txn['packageName'] ?? 'Package';
                                                } elseif ($type === 'service') {
                                                    $itemName = $txn['serviceName'] ?? 'Service';
                                                } elseif ($type === 'customization') {
                                                    $itemName = 'Customized Casket'; // Display our custom name
                                                }
                                            @endphp
                                            {{ $itemName }}
                                        </td>
                                        <td class="hide">₱{{ number_format($txn['price'] ?? 0, 2) }}</td>
                                        <td>
                                            <span class="status-{{ strtolower($txn['status'] ?? '') }}">
                                                {{ ucfirst($txn['status'] ?? 'N/A') }}
                                            </span>
                                        </td>
                                        <td>{{ isset($txn['timestamp']) ? \Carbon\Carbon::parse($txn['timestamp'])->format('Y-m-d') : 'N/A' }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center">No records found matching your criteria.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>

                        <div id="paginationControls" style="text-align: center; margin-top: 20px; text-align:left; ">
                            <button id="prevBtn" onclick="navigatePage(-1)" disabled>Previous</button>
                            <span id="pageNumber">1</span>
                            <button id="nextBtn" onclick="navigatePage(1)">Next</button>
                        </div>
                    </div>


                </div>
            </div>

        </div>

        <div class="card p-4 mt-4" style="margin-bottom: -45px !important;">
            <div class="row g-4">

                <!-- LEFT SIDE -->
                <div class="col-12 col-lg-6">
                    <h4 class="fw-bold mb-3">Generate Report – Top 10 Sales</h4>

                    <div class="d-flex gap-2 mb-3">
                        <button id="btnTopServices" type="button" class="btn btn-outline-primary active-report-btn">
                            Services (Top 10)
                        </button>

                        <button id="btnTopPackages" type="button" class="btn btn-outline-primary">
                            Packages (Top 10)
                        </button>
                    </div>

                    <p class="fw-semibold" id="selectedReportLabel">Selected: Services (Top 10)</p>

                    <input type="hidden" name="type" id="reportType" value="services">
                </div>

                <!-- RIGHT SIDE -->
                <div class="col-12 col-lg-6">
                    <form id="topSalesForm" class="row g-3">

                        <div class="col-12 col-md-6">
                            <label class="form-label fw-semibold">Month</label>
                            <select name="month" class="form-select">
                                <option value="">Select Month</option>
                                @foreach(range(1, 12) as $m)
                                    <option value="{{ $m }}">{{ date('F', mktime(0, 0, 0, $m, 1)) }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-12 col-md-6">
                            <label class="form-label fw-semibold">Year</label>
                            <select name="year" class="form-select">
                                <option value="">Select Year</option>
                                @foreach(range(date('Y'), 2020) as $y)
                                    <option value="{{ $y }}">{{ $y }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Filter button full width on right side -->
                        <div class="col-12">
                            <button type="submit" class="btn btn-success w-100">Filter</button>
                        </div>

                    </form>

                    <!-- PDF BUTTON BELOW FILTER -->
                    <div class="mt-2" id="pdfSection" style="display: none;">
                        <a href="#" id="downloadPdfBtn" class="btn btn-danger w-100">Download PDF</a>
                    </div>
                </div>

            </div>
        </div>



        <!-- ✅ Top 3 Packages & Services (Static) -->
        <div class="row g-4 top-tables-wrapper">
            <div class="col-lg-6">
                <div class="top-card">
                    <h4><i class="bi bi-box-seam me-2"></i>Top 3 Packages</h4>
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th scope="col">Rank</th>
                                <th scope="col">Package Name</th>
                                <th scope="col">Orders</th>
                            </tr>
                        </thead>
                        <tbody>

                            @forelse($topPackages as $index => $pkg)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $pkg['name'] }}</td>
                                    <td>{{ $pkg['count'] }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center text-muted">No completed orders yet</td>
                                </tr>
                            @endforelse
                        </tbody>

                    </table>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="top-card">
                    <h4><i class="bi bi-briefcase me-2"></i>Top 3 Services</h4>
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th scope="col">Rank </th>
                                <th scope="col">Service Name</th>
                                <th scope="col">Orders</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($topServices as $index => $svc)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $svc['name'] }}</td>
                                    <td>{{ $svc['count'] }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center text-muted">No completed orders yet</td>
                                </tr>
                            @endforelse
                        </tbody>

                    </table>
                </div>
            </div>
        </div>

        <footer class="text-center py-4 mt-5">
            <small class="text-muted">&copy; {{ date('Y') }} Team Prod-Tech. All rights reserved.</small>
        </footer>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
   

   <script>
    const btnServices = document.getElementById('btnTopServices');
    const btnPackages = document.getElementById('btnTopPackages');
    const reportTypeInput = document.getElementById('reportType');
    const label = document.getElementById('selectedReportLabel');

    // Function to activate button styling
    function setActive(btn) {
        btnServices.classList.remove("btn-primary", "text-white");
        btnPackages.classList.remove("btn-primary", "text-white");
        btnServices.classList.add("btn-outline-primary");
        btnPackages.classList.add("btn-outline-primary");

        btn.classList.remove("btn-outline-primary");
        btn.classList.add("btn-primary", "text-white");
    }

    // Services button
    btnServices.onclick = function () {
        reportTypeInput.value = "services";
        label.textContent = "Selected: Services (Top 10)";
        setActive(btnServices);
    };

    // Packages button
    btnPackages.onclick = function () {
        reportTypeInput.value = "packages";
        label.textContent = "Selected: Packages (Top 10)";
        setActive(btnPackages);
    };

    // After filter is applied → show PDF button
    document.getElementById('topSalesForm').onsubmit = function (e) {
        e.preventDefault();

        let form = new FormData(this);
        let params = new URLSearchParams(form).toString();

        document.getElementById('pdfSection').style.display = 'block';
        document.getElementById('downloadPdfBtn').href = "/admin/top-sales-pdf?" + params;
    };

    // ✅ Clear filters after clicking download button
   document.getElementById('downloadPdfBtn').addEventListener('click', function () {

    // Delay clearing UI so PDF download starts first
    setTimeout(() => {

        // Clear hidden input
        reportTypeInput.value = "";

        // Reset label
        label.textContent = "Selected: None";

        // Reset button styles
        btnServices.classList.remove("btn-primary", "text-white");
        btnPackages.classList.remove("btn-primary", "text-white");

        btnServices.classList.add("btn-outline-primary");
        btnPackages.classList.add("btn-outline-primary");

        // Hide PDF section again
        document.getElementById('pdfSection').style.display = 'none';

    }, 3000); // 800ms delay — adjust as needed
});
</script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // server-provided arrays (monthly are required)
            const monthlyLabelsRaw = @json($monthlyRevenueKeys ?? []);
            const monthlyNetRaw = @json($monthlyRevenueVals ?? []); // net (what you had before)
            const monthlyGrossRaw = @json($monthlyGrossVals ?? []);   // gross (new)

            // optional: precomputed quarterly/yearly net from server (may be undefined/null)
            const quarterlyLabelsServer = @json($quarterlyRevenueKeys ?? null);
            const quarterlyNetServer = @json($quarterlyRevenueVals ?? null);
            const yearlyLabelsServer = @json($yearlyRevenueKeys ?? null);
            const yearlyNetServer = @json($yearlyRevenueVals ?? null);

            // optional: if you compute quarterly/yearly gross on server, set them here.
            // If not provided we'll aggregate from monthlyGrossRaw.
            const quarterlyGrossServer = null; // supply like @json($quarterlyGrossVals ?? null) if available
            const yearlyGrossServer = null; // supply like @json($yearlyGrossVals ?? null) if available

            // --- Helpers to parse label -> Date (robust to "YYYY-MM", "YYYY/MM", "MMM YYYY", "Month YYYY", etc.) ---
            function parseLabelToDate(label) {
                if (!label) return null;
                // Try ISO-like first
                let d = new Date(label);
                if (!isNaN(d)) return d;

                // Try "YYYY-MM" or "YYYY/MM"
                let m = label.match(/^(\d{4})[-\/](\d{1,2})$/);
                if (m) {
                    return new Date(parseInt(m[1]), parseInt(m[2]) - 1, 1);
                }

                // Try formats like "Jan 2025" or "January 2025"
                d = new Date('1 ' + label); // "1 Jan 2025" -> parseable
                if (!isNaN(d)) return d;

                // fallback: try extracting numbers
                m = label.match(/(\d{4})/);
                if (m) return new Date(parseInt(m[1]), 0, 1);

                return null;
            }

            // --- Aggregation (from monthly -> quarterly/yearly) for a single pair of arrays ---
            function aggregateToQuarterly(labels, data) {
                const map = {}; // key -> sum
                for (let i = 0; i < labels.length; i++) {
                    const label = labels[i];
                    const val = Number(data[i] || 0);
                    const date = parseLabelToDate(label);
                    if (!date) continue;
                    const year = date.getFullYear();
                    const quarter = Math.floor(date.getMonth() / 3) + 1;
                    const key = `${year} Q${quarter}`;
                    map[key] = (map[key] || 0) + val;
                }
                // preserve chronological order: sort by year then quarter
                const keys = Object.keys(map).sort((a, b) => {
                    const [ya, qa] = a.split(' Q').map(Number);
                    const [yb, qb] = b.split(' Q').map(Number);
                    return ya === yb ? qa - qb : ya - yb;
                });
                return { labels: keys, data: keys.map(k => map[k]) };
            }

            function aggregateToYearly(labels, data) {
                const map = {};
                for (let i = 0; i < labels.length; i++) {
                    const label = labels[i];
                    const val = Number(data[i] || 0);
                    const date = parseLabelToDate(label);
                    const year = date ? date.getFullYear() : null;
                    if (!year) continue;
                    map[year] = (map[year] || 0) + val;
                }
                const keys = Object.keys(map).sort((a, b) => Number(a) - Number(b));
                return { labels: keys, data: keys.map(k => map[k]) };
            }

            // --- Build range data for both Net and Gross series ---
            function getRangeDataPair(range) {
                // Net series
                if (range === 'monthly') {
                    return {
                        labels: monthlyLabelsRaw || [],
                        net: monthlyNetRaw || [],
                        gross: monthlyGrossRaw || [],
                        title: 'Revenue — Per Month'
                    };
                }

                if (range === 'quarterly') {
                    // Net
                    if (quarterlyLabelsServer && quarterlyNetServer) {
                        const net = quarterlyNetServer;
                        const labels = quarterlyLabelsServer;
                        // Gross: prefer server, else aggregate from monthlyGrossRaw using monthlyLabelsRaw
                        if (quarterlyGrossServer) {
                            return { labels, net, gross: quarterlyGrossServer, title: 'Revenue — Quarterly' };
                        }
                        // aggregate
                        const aggNet = { labels, data: net }; // already provided
                        const aggregatedGross = aggregateToQuarterly(monthlyLabelsRaw, monthlyGrossRaw);
                        return { labels: aggNet.labels, net: aggNet.data, gross: aggregatedGross.data, title: 'Revenue — Quarterly' };
                    } else {
                        // Aggregate both from monthly arrays
                        const aggNet = aggregateToQuarterly(monthlyLabelsRaw, monthlyNetRaw || []);
                        const aggGross = aggregateToQuarterly(monthlyLabelsRaw, monthlyGrossRaw || []);
                        return { labels: aggNet.labels, net: aggNet.data, gross: aggGross.data, title: 'Revenue — Quarterly' };
                    }
                }

                if (range === 'yearly') {
                    if (yearlyLabelsServer && yearlyNetServer) {
                        const net = yearlyNetServer;
                        const labels = yearlyLabelsServer;
                        if (yearlyGrossServer) {
                            return { labels, net, gross: yearlyGrossServer, title: 'Revenue — Per Year' };
                        }
                        const aggGross = aggregateToYearly(monthlyLabelsRaw, monthlyGrossRaw || []);
                        return { labels, net, gross: aggGross.data, title: 'Revenue — Per Year' };
                    } else {
                        const aggNet = aggregateToYearly(monthlyLabelsRaw, monthlyNetRaw || []);
                        const aggGross = aggregateToYearly(monthlyLabelsRaw, monthlyGrossRaw || []);
                        return { labels: aggNet.labels, net: aggNet.data, gross: aggGross.data, title: 'Revenue — Per Year' };
                    }
                }

                // fallback
                return { labels: monthlyLabelsRaw || [], net: monthlyNetRaw || [], gross: monthlyGrossRaw || [], title: 'Revenue' };
            }

            // --- Create Chart.js chart with initial monthly data (two lines: Net & Gross) ---
            const ctx = document.getElementById('revenueChart').getContext('2d');

            // initial range (monthly)
            const initialPair = getRangeDataPair('monthly');

            const chartConfig = {
                type: 'line',
                data: {
                    labels: initialPair.labels,
                    datasets: [
                        {
                            label: 'Net Revenue',
                            data: initialPair.net,
                            borderColor: 'rgba(54, 162, 235, 1)',
                            backgroundColor: 'rgba(54, 162, 235, 0.12)',
                            fill: true,
                            tension: 0.3,
                            pointRadius: 3,
                            pointHoverRadius: 5
                        },
                        {
                            label: 'Gross Revenue',
                            data: initialPair.gross,
                            borderColor: 'rgba(255, 99, 132, 1)',
                            backgroundColor: 'rgba(255, 99, 132, 0.08)',
                            fill: true,
                            tension: 0.3,
                            pointRadius: 3,
                            pointHoverRadius: 5
                        }
                    ]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: { display: true, position: 'top' },
                        title: { display: true, text: initialPair.title }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                callback: function (value) {
                                    // format ticks as currency (simple)
                                    return '₱' + Number(value).toLocaleString('en-US', { maximumFractionDigits: 0 });
                                }
                            }
                        }
                    },
                    interaction: { mode: 'index', intersect: false },
                }
            };

            const revenueChart = new Chart(ctx, chartConfig);

            // --- Range switching logic (updates both Net & Gross series) ---
            const btnGroup = document.querySelector('#revenueRangeWrapper .btn-group');
            if (btnGroup) {
                btnGroup.addEventListener('click', function (e) {
                    const btn = e.target.closest('button[data-range]');
                    if (!btn) return;
                    // UI active class toggle
                    btnGroup.querySelectorAll('button').forEach(b => b.classList.remove('active'));
                    btn.classList.add('active');

                    // update chart pair
                    const range = btn.getAttribute('data-range');
                    const pair = getRangeDataPair(range);

                    revenueChart.data.labels = pair.labels;
                    // ensure dataset existence
                    if (revenueChart.data.datasets.length < 2) {
                        // recreate datasets if not present (unlikely)
                        revenueChart.data.datasets = [
                            { label: 'Net Revenue', data: pair.net },
                            { label: 'Gross Revenue', data: pair.gross }
                        ];
                    } else {
                        revenueChart.data.datasets[0].data = pair.net;
                        revenueChart.data.datasets[1].data = pair.gross;
                    }

                    revenueChart.options.plugins.title.text = pair.title;
                    revenueChart.update();
                });
            }

            // optional: expose function if you want to switch programmatically
            window.setRevenueRange = function (range) {
                if (!btnGroup) return;
                const btn = btnGroup.querySelector(`button[data-range="${range}"]`);
                if (btn) btn.click();
            };
        });
    </script>

    <script>
        let currentPage = 1;
        const rowsPerPage = 5;

        function displayRows() {
            const rows = document.querySelectorAll('.table-row');
            const totalRows = rows.length;
            const totalPages = Math.ceil(totalRows / rowsPerPage);

            // Hide all rows
            rows.forEach(row => row.style.display = 'none');

            // Calculate start and end indices for current page
            const start = (currentPage - 1) * rowsPerPage;
            const end = start + rowsPerPage;

            // Show rows for current page
            for (let i = start; i < end && i < totalRows; i++) {
                rows[i].style.display = 'table-row';
            }

            // Update the page number display
            document.getElementById('pageNumber').textContent = currentPage;

            // Show/hide pagination buttons based on the current page
            document.getElementById('prevBtn').disabled = currentPage === 1;
            document.getElementById('nextBtn').disabled = currentPage === totalPages;

            // Hide pagination controls if total rows are fewer than 6
            const paginationControls = document.getElementById('paginationControls');
            if (totalRows < 6) {
                paginationControls.style.display = 'none';
            } else {
                paginationControls.style.display = 'block';
            }
        }

        // Navigate through pages
        function navigatePage(direction) {
            const rows = document.querySelectorAll('.table-row');
            const totalRows = rows.length;
            const totalPages = Math.ceil(totalRows / rowsPerPage);

            // Change current page based on direction
            if (direction === 1 && currentPage < totalPages) {
                currentPage++;
            } else if (direction === -1 && currentPage > 1) {
                currentPage--;
            }

            displayRows();
        }

        // Initialize pagination after the page loads and content is rendered
        document.addEventListener('DOMContentLoaded', function () {
            displayRows();
        });

    </script>
    <script>
        const chartLabels = {!! json_encode(array_keys($revenueBreakdown)) !!};
        const chartData = {!! json_encode(array_values($revenueBreakdown)) !!};

        if (chartLabels.length > 0) {
            const ctx = document.getElementById('revenueChartpie').getContext('2d');
            new Chart(ctx, {
                type: 'pie',
                data: {
                    labels: chartLabels,
                    datasets: [{
                        label: 'Revenue',
                        data: chartData,
                        backgroundColor: [
                            'rgba(54, 162, 235, 0.8)', 'rgba(255, 99, 132, 0.8)',
                            'rgba(255, 206, 86, 0.8)', 'rgba(75, 192, 192, 0.8)',
                            'rgba(153, 102, 255, 0.8)', 'rgba(255, 159, 64, 0.8)'
                        ],
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    plugins: { legend: { position: 'right' } }
                }
            });
        } else {
            const chartContainer = document.getElementById('revenueChartpie').parentElement;
            chartContainer.innerHTML = '<p class="text-center text-muted">No completed transactions to display in chart for the selected period.</p>';
        }
    </script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const filterForm = document.getElementById('filterForm');
            const statusSelect = document.getElementById('status');
            const startDateInput = document.getElementById('start_date');
            const endDateInput = document.getElementById('end_date');
            const usernameinput = document.getElementById('user_name');


            function handleFilterChange() {
                const isDateRangeComplete = startDateInput.value && endDateInput.value;
                if (this.id === 'status' || isDateRangeComplete) {
                    filterForm.submit();
                }
            }

            statusSelect.addEventListener('change', handleFilterChange);
            startDateInput.addEventListener('change', handleFilterChange);
            endDateInput.addEventListener('change', handleFilterChange);
        });
    </script>
    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                setTimeout(function () {
                    const startDateInput = document.getElementById('start_date');
                    const endDateInput = document.getElementById('end_date');
                    const statusFilter = document.getElementById('status');
                    const exportBtn = document.getElementById('exportPdfBtn');
                    const usernameinput = document.getElementById('user_name');

                    const baseUrl = '{{ route('report.pdf') }}';

                    function updateExportLink() {
                        const params = new URLSearchParams();
                        const startDate = startDateInput.value;
                        const endDate = endDateInput.value;
                        const status = statusFilter.value;
                        const user_name = usernameinput.value;

                        if (startDate) params.append('start_date', startDate);
                        if (endDate) params.append('end_date', endDate);
                        if (status) params.append('status', status);
                        if (user_name) params.append('user_name', user_name);

                        exportBtn.href = `${baseUrl}?${params.toString()}`;
                    }

                    startDateInput.addEventListener('change', updateExportLink);
                    endDateInput.addEventListener('change', updateExportLink);
                    statusFilter.addEventListener('change', updateExportLink);

                    updateExportLink();
                }, 100); // Adding a small delay
            });
        </script>
    @endpush
@endsection
