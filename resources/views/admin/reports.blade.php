@extends('layout.app')

@section('content')
<title>Reports | Denmark Martinez Funeral Homes</title>
<style>
    /* Your existing styles are good, we'll add a few more for the new layout */
    .dashboard-card {
        background: #fff;
        border: 1px solid #ddd;
        border-radius: 12px;
        padding: 20px;
        box-shadow: 0 2px 5px rgba(0,0,0,0.05);
        text-align: center;
        height: 100%;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }

    .filter-card {
        background-color: #f8f9fa;
        border: 1px solid #e9ecef;
        border-radius: 0.75rem;
        padding: 1.5rem;
        margin-bottom: 2rem;
        box-shadow: 0 4px 6px rgba(0,0,0,0.05);
    }
    .filter-card .form-label {
        font-weight: 500;
        margin-bottom: 0.5rem;
    }

    .status-completed { color: green; font-weight: bold; }
    .status-declined { color: red; font-weight: bold; }
    .status-pending { color: blue; font-weight: bold; }
    .status-approved { color: orange; font-weight: bold; }
</style>

<div class="container-lg">
    <h2 class = "mb-4 fw-bold text-dark">Reports Generation</h2>
    <a href="{{ route('report.pdf') }}" id="exportPdfBtn" class="btn btn-primary">
    Save to PDF

</a>

    {{-- Filter Layout with a "Clear" button --}}
    <div class="card filter-card">
        <form id="filterForm" class="row g-3 align-items-end" method="GET" action="{{ route('reports') }}">
            <div class="col-lg-3 col-md-6">
                <label for="status" class="form-label">Filter by Status</label>
                <select name="status" id="status" class="form-select">
                    <option value="">All (Completed & Declined)</option>
                    <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completed</option>
                    <option value="declined" {{ request('status') == 'declined' ? 'selected' : '' }}>Declined</option>
                </select>
            </div>
            <div class="col-lg-3 col-md-6">
                <label for="start_date" class="form-label">Start Date</label>
                <input type="date" name="start_date" id="start_date" value="{{ request('start_date') }}" class="form-control">
            </div>
            <div class="col-lg-3 col-md-6">
                <label for="end_date" class="form-label">End Date</label>
                <input type="date" name="end_date" id="end_date" value="{{ request('end_date') }}" class="form-control">
            </div>
            <div class="col-lg-3 col-md-6">
                <a href="{{ route('reports') }}" class="btn btn-outline-secondary w-100">
                    Clear Filter
                </a>
            </div>
        </form>
    </div>

    <h5 class="fw-bold mb-3">Total Revenue from Completed Transactions: ₱{{ number_format($totalRevenue, 2) }}</h5>

    <table class="table table-bordered table-hover">
        <thead class="table-dark">
            <tr>
                <th>Transaction ID</th>
                <th>Customer Name</th>
                <th>Package/Service</th>
                <th>Amount</th>
                <th>Status</th>
                <th>Date</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($transactions as $txn)
                <tr>
                    <td>{{ $txn['id'] ?? 'N/A' }}</td>
                    <td>{{ $txn['fullname'] ?? 'N/A' }}</td>

                    {{-- ======================================================= --}}
                    {{-- == START: MODIFIED LOGIC FOR PACKAGE/SERVICE COLUMN   == --}}
                    {{-- ======================================================= --}}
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
                    {{-- ======================================================= --}}
                    {{-- == END: MODIFIED LOGIC                                == --}}
                    {{-- ======================================================= --}}

                    <td>₱{{ number_format($txn['price'] ?? 0, 2) }}</td>
                    <td>
                        <span class="status-{{ strtolower($txn['status'] ?? '') }}">
                            {{ ucfirst($txn['status'] ?? 'N/A') }}
                        </span>
                    </td>
                    <td>{{ isset($txn['timestamp']) ? \Carbon\Carbon::parse($txn['timestamp'])->format('Y-m-d') : 'N/A' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center">No records found matching your criteria.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="bg-white rounded p-4 shadow-sm mt-5">
        <h4 class="mb-4">Revenue Breakdown by Item (from Completed Transactions)</h4>
        <div style="max-width: 400px; margin: auto;">
            <canvas id="revenueChart"></canvas>
        </div>
    </div>
</div>

{{-- All scripts below this line are unchanged --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const chartLabels = {!! json_encode(array_keys($revenueBreakdown)) !!};
    const chartData = {!! json_encode(array_values($revenueBreakdown)) !!};

    if (chartLabels.length > 0) {
        const ctx = document.getElementById('revenueChart').getContext('2d');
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
        const chartContainer = document.getElementById('revenueChart').parentElement;
        chartContainer.innerHTML = '<p class="text-center text-muted">No completed transactions to display in chart for the selected period.</p>';
    }
</script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const filterForm = document.getElementById('filterForm');
        const statusSelect = document.getElementById('status');
        const startDateInput = document.getElementById('start_date');
        const endDateInput = document.getElementById('end_date');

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
document.addEventListener('DOMContentLoaded', function() {
    const startDateInput = document.getElementById('start_date');
    const endDateInput = document.getElementById('end_date');
    const statusFilter = document.getElementById('status');
    const exportBtn = document.getElementById('exportPdfBtn');

    const baseUrl = '{{ route('report.pdf') }}';

    function updateExportLink() {
        const params = new URLSearchParams();
        const startDate = startDateInput.value;
        const endDate = endDateInput.value;
        const status = statusFilter.value;

        if (startDate) params.append('start_date', startDate);
        if (endDate) params.append('end_date', endDate);
        if (status) params.append('status', status);

        exportBtn.href = `${baseUrl}?${params.toString()}`;
    }

    startDateInput.addEventListener('change', updateExportLink);
    endDateInput.addEventListener('change', updateExportLink);
    statusFilter.addEventListener('change', updateExportLink);

    updateExportLink();
});
</script>
@endpush
@endsection
