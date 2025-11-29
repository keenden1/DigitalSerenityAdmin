@extends('layout.app')

@section('content')

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transactions | Denmark Martinez Funeral Homes</title>

    <style>
        .status-badge {
            display: inline-block;
            min-width: 90px;
            text-align: center;
            text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.2);
        }

        .filter-select {
            max-width: 180px;
            height: 38px;
            font-size: 0.9rem;
        }

        .filter-input {
            height: 38px;
            font-size: 0.9rem;
        }

        .modal-body .img-fluid {
            max-height: 400px;
            width: 100%;
            object-fit: cover;
        }

        .addon-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0.35rem 0;
            border-bottom: 1px solid #f0f0f0;
        }

        .addon-item:last-child {
            border-bottom: none;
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

        #discount-input {
            margin-top: 10px;
            display: flex;
            gap: 5px;
        }

        @media (max-width:1100px) {

            .table-row .hide {
                display: none !important;
            }

            tr .hide {
                display: none !important;
            }

            #header-search {
                display: flex;
                flex-direction: column;
            }

        }
    </style>

    <div class="container mt-5">
        <div class="d-flex justify-content-between align-items-center mb-4" id="header-search">
            <h2 class="mb-4 fw-bold text-dark">Transactions</h2>

            <!-- Filters Row -->
            <div class="d-flex gap-2 flex-wrap">
                <div class="input-group">
                    <input type="text" id="searchInput" class="form-control filter-input"
                        placeholder="Search by ID or Name">
                    <button class="btn btn-primary" type="button" id="searchButton">Search</button>
                </div>
                <select id="filterSelect" class="form-select filter-select">
                    <option value="">All Types</option>
                    <option value="service">Service</option>
                    <option value="package">Package</option>
                    <option value="customization">Customization</option>
                </select>
                <select id="statusSelect" class="form-select filter-select">
                    <option value="">All Status</option>
                    <option value="pending">Pending</option>
                    <option value="approved">Approved</option>
                    <option value="completed">Completed</option>
                    <option value="declined">Declined</option>
                </select>
                <select id="discountedSelect" class="form-select filter-select">
                    <option value="all" selected>All (Discount)</option>
                    <option value="discounted">Discounted</option>
                    <option value="not_discounted">Not Discounted</option>
                </select>
            </div>
        </div>

        <table class="table table-bordered table-striped align-middle">
            <thead class="table-dark">
                <tr>
                    <th class="hide">Transaction ID</th>
                    <th>Client Name</th>
                    <th>Type</th>
                    <th class="hide">Date</th>
                    <th>Price</th>
                    <th class="hide">Phone</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody id="transactionsTableBody">
                <tr>
                    <td colspan="8" class="text-center">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                    </td>
                </tr>
            </tbody>
        </table>
        <div id="paginationControls" style="text-align: center; margin-top: 20px; text-align:left; "> <button id="prevBtn"
                onclick="navigatePage(-1)" disabled>Previous</button> <span id="pageNumber">1</span> <button id="nextBtn"
                onclick="navigatePage(1)">Next</button> </div>
    </div>

    <!-- Main Transaction Details Modal -->
    <div class="modal fade" id="viewModal" tabindex="-1" aria-labelledby="viewModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-dark text-white">
                    <h5 class="modal-title">Transaction Details</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div id="modalContentArea">
                        {{-- JavaScript will build and inject the content here --}}
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Decline Reason Modal -->
    <div class="modal fade" id="declineReasonModal" tabindex="-1" aria-labelledby="declineReasonModalLabel"
        aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="declineReasonModalLabel">Reason for Declining</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="declineForm" method="POST" action="">
                    @csrf
                    <input type="hidden" name="status" value="declined">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="decline_subject" class="form-label">Subject</label>
                            <input type="text" class="form-control" id="decline_subject" name="decline_subject"
                                placeholder="e.g., Payment Issue" required>
                        </div>
                        <div class="mb-3">
                            <label for="decline_message" class="form-label">Message</label>
                            <textarea class="form-control" id="decline_message" name="decline_message" rows="4"
                                placeholder="Explain why the transaction is being declined..." required></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-danger">Confirm Decline</button>
                    </div>
                </form>
            </div>
        </div>
    </div>


    <!-- Discount Reason Modal -->
    <!-- Discount Modal (pesos) -->
    <div class="modal fade" id="discountModal" tabindex="-1" aria-labelledby="discountModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <form id="discountForm" method="POST" action="">
                @csrf
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="discountModalLabel">Apply Discount (₱)</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <p class="small text-muted">Enter the discount amount in Philippine pesos. The original price will
                            be preserved and shown in the transaction details.</p>

                        <div class="mb-3">
                            <label for="discount" class="form-label">Discount Amount (₱)</label>
                            <input type="number" id="discount" name="discount" class="form-control"
                                placeholder="Enter discount amount (in pesos)" step="0.01" min="0">
                        </div>

                        <div class="form-text text-muted">If you want to remove discount later, enter 0 and submit.</div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Apply Discount</button>
                    </div>
                </div>
            </form>
        </div>
    </div>



    <script>
        let currentPage = 1;
        const rowsPerPage = 10;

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

        $(document).ready(function () {
            function fetchData() {
                $.ajax({
                    url: "{{ route('transactions.index') }}",
                    method: 'GET',
                   data: {
                        search: $('#searchInput').val(),
                        filter: $('#filterSelect').val(),
                        status: $('#statusSelect').val().trim().toLowerCase(),
                        discounted: $('#discountedSelect').val() || 'all'
                    },

                    dataType: 'json',
                    success: function (data) {
                        renderTable(data);

                    },
                    error: function (xhr, status, error) {
                        console.error("AJAX Error:", status, error);
                        $('#transactionsTableBody').html('<tr><td colspan="8" class="text-center text-danger">Failed to load transactions.</td></tr>');
                    }
                });
            }

            function renderTable(data) {

                let html = '';
                if (data.length > 0) {
                    data.forEach(function (txn) {
                        let type = 'Unknown';
                        if (txn.type === 'package') type = `Package - ${txn.packageName || 'N/A'}`;
                        else if (txn.type === 'service') type = `Service - ${txn.serviceName || 'N/A'}`;
                        else if (txn.type === 'customization') type = 'Customization';

                        let status = txn.status_clean || (txn.status ? txn.status.toLowerCase() : 'pending');
                        let statusColors = { 'pending': 'bg-warning', 'approved': 'bg-info', 'completed': 'bg-success', 'declined': 'bg-danger' };
                        let badgeClass = statusColors[status] || 'bg-secondary';
                        let statusText = status.charAt(0).toUpperCase() + status.slice(1);
                        let price = txn.price ? '₱' + parseFloat(txn.price).toLocaleString('en-US', { minimumFractionDigits: 2 }) : '₱0.00';
                        let formattedDate = formatTimestamp(txn.timestamp);
                        let txnData = JSON.stringify(txn).replace(/"/g, '&quot;');
                        let displayTxId = txn.transactionId || txn.id || '';

                        html += `<tr class="table-row">
                                        <td class="hide">${displayTxId}</td>
                                        <td>${txn.fullname || ''}</td>
                                        <td>${type}</td>
                                        <td class="hide">${formattedDate}</td>
                                        <td>${price}</td>
                                        <td class="hide">${txn.phone || ''}</td>
                                        <td><span class="badge rounded-pill ${badgeClass} status-badge">${statusText}</span></td>
                                        <td><button type="button" class="btn btn-sm btn-primary view-btn"
                                                data-bs-toggle="modal" data-bs-target="#viewModal"
                                                data-txn='${txnData}'>View</button></td>
                                    </tr>`;
                    });
                } else {
                    html = '<tr><td colspan="8" class="text-center">No transactions found matching your criteria.</td></tr>';
                }
                $('#transactionsTableBody').html(html);

                // Now call the displayRows function to handle pagination
                displayRows();
            }

            fetchData();

            $('#searchButton').on('click', fetchData);
            $('#searchInput').on('keypress', e => { if (e.which === 13) fetchData(); });
            $('#searchInput').on('keyup', () => { if ($('#searchInput').val().trim() === '') fetchData(); });
            $('#filterSelect, #statusSelect, #discountedSelect').on('change', fetchData);
        });

    </script>

    @push('scripts')
        <script>

            function formatTimestamp(timestamp) {
                if (!timestamp) return 'N/A';
                try {
                    let date = new Date(timestamp);
                    if (isNaN(date.getTime())) return 'Invalid Date';
                    return date.toLocaleString('en-US', {
                        month: 'short', day: 'numeric', year: 'numeric',
                        hour: 'numeric', minute: '2-digit', hour12: true
                    });
                } catch (e) {
                    console.error("Error formatting timestamp:", e);
                    return 'N/A';
                }
            }

            $(document).ready(function () {

                function fetchData() {
                    $.ajax({
                        url: "{{ route('transactions.index') }}",
                        method: 'GET',
                        data: {
                            search: $('#searchInput').val(),
                            filter: $('#filterSelect').val(),
                            status: $('#statusSelect').val().trim().toLowerCase(),
                            discounted: $('#discountedSelect').val() || 'all'
                        },

                        dataType: 'json',
                        success: function (data) {
                            renderTable(data);
                        },
                        error: function (xhr, status, error) {
                            console.error("AJAX Error:", status, error);
                            $('#transactionsTableBody').html('<tr><td colspan="8" class="text-center text-danger">Failed to load transactions.</td></tr>');
                        }
                    });
                }

                function renderTable(data) {
                    let html = '';

                    // Ensure there is data to render
                    if (Array.isArray(data) && data.length > 0) {
                        data.forEach(function (txn) {
                            // Set default values or empty strings if property is missing
                            let type = 'Unknown';
                            if (txn.type === 'package') type = `Package - ${txn.packageName || 'N/A'}`;
                            else if (txn.type === 'service') type = `Service - ${txn.serviceName || 'N/A'}`;
                            else if (txn.type === 'customization') type = 'Customization';

                            let status = txn.status_clean || (txn.status ? txn.status.toLowerCase() : 'pending');
                            let statusColors = { 'pending': 'bg-warning', 'approved': 'bg-info', 'completed': 'bg-success', 'declined': 'bg-danger' };
                            let badgeClass = statusColors[status] || 'bg-secondary';
                            let statusText = status.charAt(0).toUpperCase() + status.slice(1);

                            // Ensure price exists and format it
                            let price = txn.price ? '₱' + parseFloat(txn.price).toLocaleString('en-US',) : '₱0';
                            let formattedDate = formatTimestamp(txn.timestamp);
                            let txnData = JSON.stringify(txn).replace(/"/g, '&quot;');
                            let displayTxId = txn.transactionId || txn.id || 'N/A'; // Fallback to 'N/A' if no txId or id

                            // Construct table row
                            html += `<tr class="table-row">
                                                        <td class="hide">${displayTxId}</td>
                                                        <td>${txn.fullname || 'N/A'}</td>
                                                        <td>${type}</td>
                                                        <td class="hide">${formattedDate}</td>
                                                        <td>${price}</td>
                                                        <td class="hide">${txn.phone || 'N/A'}</td>
                                                        <td><span class="badge rounded-pill ${badgeClass} status-badge">${statusText}</span></td>
                                                        <td><button type="button" class="btn btn-sm btn-primary view-btn"
                                                                    data-bs-toggle="modal" data-bs-target="#viewModal"
                                                                    data-txn='${txnData}'>View</button></td>
                                                    </tr>`;
                        });
                    } else {
                        html = '<tr><td colspan="8" class="text-center">No transactions found matching your criteria.</td></tr>';
                    }

                    // Update the table body with the new rows
                    $('#transactionsTableBody').html(html);

                    // Now call the displayRows function to handle pagination
                    displayRows();
                }

                fetchData();

                $('#searchButton').on('click', fetchData);
                $('#searchInput').on('keypress', e => { if (e.which === 13) fetchData(); });
                $('#searchInput').on('keyup', () => { if ($('#searchInput').val().trim() === '') fetchData(); });
                $('#filterSelect, #statusSelect, #discountedSelect').on('change', fetchData);

                function renderModal(txn) {
                    let status = txn.status_clean || (txn.status ? txn.status.toLowerCase() : 'pending');
                    let price = txn.price ? '₱' + parseFloat(txn.price).toLocaleString('en-US', { minimumFractionDigits: 2 }) : '₱0.00';
                    let date = formatTimestamp(txn.timestamp);
                    let type = 'Unknown';
                    if (txn.type === 'package') type = `Package - ${txn.packageName || 'N/A'}`;
                    else if (txn.type === 'service') type = `Service - ${txn.serviceName || 'N/A'}`;
                    else if (txn.type === 'customization') type = 'Customization';
                    let displayTxId = txn.transactionId || txn.id || 'N/A';

                    // compute display strings
                    let originalPriceValue = txn.original_price ? parseFloat(txn.original_price) : null;
                    let discountValue = txn.discount_amount ? parseFloat(txn.discount_amount) : 0;
                    let finalPriceValue = txn.price ? parseFloat(txn.price) : (originalPriceValue !== null ? originalPriceValue - discountValue : 0);

                    let priceHtml = '';
                    if (originalPriceValue !== null && discountValue > 0) {
                        priceHtml = `
                        <div class="col-md-6"><strong>Original Price:</strong> ₱${originalPriceValue.toLocaleString('en-US', { minimumFractionDigits: 2 })}</div>
                        <div class="col-md-6"><strong>Discount:</strong> ₱${discountValue.toLocaleString('en-US', { minimumFractionDigits: 2 })}</div>
                        <div class="col-md-6"><strong>Final Price:</strong> ₱${finalPriceValue.toLocaleString('en-US', { minimumFractionDigits: 2 })}</div>
                    `;
                    } else if (originalPriceValue !== null && discountValue === 0) {
                        priceHtml = `<div class="col-md-6"><strong>Price:</strong> ₱${originalPriceValue.toLocaleString('en-US', { minimumFractionDigits: 2 })}</div>`;
                    } else {
                        priceHtml = `<div class="col-md-6"><strong>Price:</strong> ${price}</div>`;
                    }

                    // then include priceHtml inside baseDetails


                    const baseDetails = `
                                                    <div class="row g-3">
                                                        <div class="col-md-6"><strong>Transaction ID:</strong> ${displayTxId}</div>
                                                        <div class="col-md-6"><strong>Date:</strong> ${date}</div>
                                                        <div class="col-md-6"><strong>Full Name:</strong> ${txn.fullname || 'N/A'}</div>
                                                        <div class="col-md-6"><strong>Phone:</strong> ${txn.phone || 'N/A'}</div>
                                                        <div class="col-md-6"><strong>Address:</strong> ${txn.address || 'N/A'}</div>
                                                        <div class="col-md-6"><strong>Type:</strong> ${type}</div>
                                                           ${priceHtml}
                                                        <div class="col-md-6"><strong>Status:</strong> ${status.charAt(0).toUpperCase() + status.slice(1)}</div>
                                                    </div>`;

                    const pendingActions = `
                                                    <div class="d-flex gap-2 justify-content-end mt-4">
                                                        <form method="POST" action="/transactions/update/${txn.id}">
                                                            @csrf
                                                            <input type="hidden" name="status" value="approved">
                                                            <button type="submit" class="btn btn-success">Approve</button>
                                                        </form>

                                                            <button type="button" class="btn btn-warning open-discount-modal"
                                                                data-txn-id="${txn.id}" data-bs-toggle="modal"
                                                                data-bs-target="#discountModal" style="color:white;">Apply Discount</button>

                                                        <button type="button" class="btn btn-danger open-decline-modal"
                                                                data-txn-id="${txn.id}" data-bs-toggle="modal"
                                                                data-bs-target="#declineReasonModal">Decline</button>
                                                    </div>`;

                    const approvedActions = `
                                                    <div  class="d-flex gap-2 justify-content-end mt-4">
                                                        <button type="button" class="btn btn-primary open-discount-modal"
                                                                data-txn-id="${txn.id}" data-bs-toggle="modal"
                                                                data-bs-target="#discountModal" style="color:white;">Apply Discount</button>

                                                        <form method="POST" action="/transactions/update/${txn.id}">
                                                            @csrf
                                                            <input type="hidden" name="status" value="completed">
                                                            <button type="submit" class="btn btn-success">Complete Order</button>
                                                        </form>


                                                    </div>`;

                    const declinedInfo = `
                                                    <div class="alert alert-danger mt-4">
                                                        <h6 class="alert-heading">Decline Reason</h6>
                                                        <p><strong>Subject:</strong> ${txn.decline_subject || 'N/A'}</p>
                                                        <hr class="my-2">
                                                        <p class="mb-0"><strong>Message:</strong> ${txn.decline_message || 'N/A'}</p>
                                                    </div>`;

                    // --- MODIFICATION: Initialize all sections as empty strings ---
                    let casketDetailsHtml = '';
                    let addonsHtml = '';
                    let imagesHtml = '';

                    // Only build these sections if the transaction type is 'customization'
                    if (txn.type === 'customization') {

                        // --- 1. Build Casket Details Section ---
                        casketDetailsHtml = `
                                                        <hr class="my-4">
                                                        <h5 class="mb-3">Casket Customization Details</h5>
                                                        <div class="row g-3">
                                                            <div class="col-md-6"><strong>Body Material:</strong> ${txn.bodyMaterial || 'N/A'}</div>
                                                            <div class="col-md-6"><strong>Body Color:</strong> ${txn.bodyColor || 'N/A'}</div>
                                                            <div class="col-md-6"><strong>Side Color:</strong> ${txn.sideColor || 'N/A'}</div>
                                                            <div class="col-md-6"><strong>Model:</strong> ${txn.sideDesign || 'N/A'}</div>
                                                            <div class="col-md-6"><strong>Payment Method:</strong> ${txn.paymentMethod || 'N/A'}</div>
                                                        </div>`;

                        // --- 2. Build Add-ons Section (if they exist) ---
                        const hasPackages = txn.addonsPackages && Array.isArray(txn.addonsPackages) && txn.addonsPackages.length > 0;
                        const hasServices = txn.addonsServices && Array.isArray(txn.addonsServices) && txn.addonsServices.length > 0;

                        if (hasPackages || hasServices) {
                            addonsHtml += `<hr class="my-4"><h5 class="mb-3">Order Add-ons</h5>`;
                            if (hasPackages) {
                                addonsHtml += `<h6>Packages</h6>`;
                                txn.addonsPackages.forEach(pkg => {
                                    const unitPrice = parseFloat(pkg.unitPrice || 0).toLocaleString('en-US', { minimumFractionDigits: 2 });
                                    const totalPrice = parseFloat(pkg.totalPrice || 0).toLocaleString('en-US', { minimumFractionDigits: 2 });
                                    addonsHtml += `<div class="addon-item"><span>- ${pkg.name || 'N/A'} (${pkg.quantity || 0} x ₱${unitPrice})</span><strong>₱${totalPrice}</strong></div>`;
                                });
                            }
                            if (hasServices) {
                                addonsHtml += `<h6 class="mt-3">Services</h6>`;
                                txn.addonsServices.forEach(svc => {
                                    const unitPrice = parseFloat(svc.unitPrice || 0).toLocaleString('en-US', { minimumFractionDigits: 2 });
                                    const totalPrice = parseFloat(svc.totalPrice || 0).toLocaleString('en-US', { minimumFractionDigits: 2 });
                                    addonsHtml += `<div class="addon-item"><span>- ${svc.name || 'N/A'} (${svc.quantity || 0} x ₱${unitPrice})</span><strong>₱${totalPrice}</strong></div>`;
                                });
                            }
                        }

                        // --- 3. Build Images Section ---
                        imagesHtml = `
                                                        <h5 class="mt-4 mb-3">Client's Uploaded Images</h5>
                                                        <div class="row g-3 text-center">
                                                            <div class="col-md-6">
                                                                <p class="mb-1"><strong>Top View Image:</strong></p>
                                                                ${txn.camera1ImageUrl ? `<a href="${txn.camera1ImageUrl}" target="_blank" title="View full image"><img src="${txn.camera1ImageUrl}" class="img-fluid rounded border" alt="Top View"></a>` : '<p>No image provided.</p>'}
                                                            </div>
                                                            <div class="col-md-6">
                                                                <p class="mb-1"><strong>Side View Image:</strong></p>
                                                                ${txn.camera2ImageUrl ? `<a href="${txn.camera2ImageUrl}" target="_blank" title="View full image"><img src="${txn.camera2ImageUrl}" class="img-fluid rounded border" alt="Side View"></a>` : '<p>No image provided.</p>'}
                                                            </div>
                                                        </div>`;
                    }

                    // --- ASSEMBLE THE FINAL MODAL HTML IN THE CORRECT ORDER ---
                    let modalHtml = baseDetails;

                    // Append customization sections in the desired order
                    modalHtml += casketDetailsHtml; // Add Casket Details (will be empty if not customization)
                    modalHtml += addonsHtml;        // Add Add-ons (will be empty if not customization)
                    modalHtml += imagesHtml;        // Add Images (will be empty if not customization)

                    // Add action buttons at the very end
                    switch (status) {
                        case 'pending': modalHtml += pendingActions; break;
                        case 'approved': modalHtml += approvedActions; break;
                        case 'declined': modalHtml += declinedInfo; break;
                    }

                    $('#modalContentArea').html(modalHtml);
                }

                $(document).on('click', '.view-btn', function () {
                    const txn = $(this).data('txn');
                    renderModal(txn);
                });

                $(document).on('click', '.open-decline-modal', function () {
                    let transactionId = $(this).data('txn-id');
                    $('#declineForm').attr('action', `/transactions/update/${transactionId}`);
                });
                $(document).on('click', '.open-discount-modal', function () {
                    let transactionId = $(this).data('txn-id');
                    $('#discountForm').attr('action', `/transactions/discount/${transactionId}`);

                    // Try to prefill discount amount by fetching the txn details
                    fetch(`/transactions/${transactionId}`)
                        .then(res => {
                            if (!res.ok) throw new Error('Failed to fetch transaction');
                            return res.json();
                        })
                        .then(txn => {
                            // if txn.discount_amount exists, prefill; else clear
                            if (txn && txn.discount_amount) {
                                $('#discount').val(parseFloat(txn.discount_amount));
                            } else {
                                $('#discount').val('');
                            }
                        })
                        .catch(err => {
                            // Not critical — just clear on error
                            $('#discount').val('');
                            console.warn('Prefill discount failed:', err);
                        });
                });



            });
        </script>
    @endpush
@endsection
