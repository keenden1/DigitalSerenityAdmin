<!-- START OF COMPLETE FILE -->
@extends('layout.app')

@section('content')
    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta charset="UTF-8">
        <title>Packages | Denmark Martinez Funeral Homes</title>

        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
        <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

        <style>
            .toast-container {
                position: fixed;
                top: 1.5rem;
                left: 50%;
                transform: translateX(-50%);
                z-index: 1060;
                display: flex;
                flex-direction: column;
                align-items: center;
                gap: 0.5rem;
            }

            .modal.custom-confirm .modal-dialog {
                position: fixed;
                top: 50% !important;
                left: 50% !important;
                transform: translate(-50%, -50%) !important;
                margin: 0 !important;
            }

            @media (max-width:1100px) {
                tr .hide {
                    display: none !important;
                }
            }
        </style>
    </head>

    <body>

        <div class="container mt-5">
            {{-- ================= UPDATED HEADER ROW WITH FILTER STARTS HERE ================= --}}
            <div class="row mb-4 align-items-center">
                <div class="col-md-4">
                    <h2 class="mb-0 fw-bold text-dark">Packages</h2>
                </div>
                <div class="col-md-8">
                    <div class="d-flex justify-content-end align-items-center gap-2">
                        <!-- Status Filter Dropdown -->
                        <div class="w-auto">
                            <select class="form-select" id="statusFilter" aria-label="Filter by status">
                                <option value="all" selected>All Status</option>
                                <option value="Active">Active</option>
                                <option value="Inactive">Inactive</option>
                            </select>
                        </div>

                        <!-- Manual Search Form -->
                        <div class="input-group w-auto">
                            <input id="searchPackage" class="form-control" type="search" placeholder="Search packages..."
                                aria-label="Search">
                            <button class="btn btn-outline-secondary" type="button" id="searchButton">
                                <i class="fas fa-search"></i>
                            </button>
                        </div>

                        <!-- Add Package Button -->
                        <button class="btn btn-primary text-nowrap" data-bs-toggle="modal"
                            data-bs-target="#addPackageModal">Add Package</button>
                    </div>
                </div>
            </div>
            {{-- ================= UPDATED HEADER ROW ENDS HERE ================= --}}

            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr>
                        <th class="hide">ID</th>
                        <th>Image</th>
                        <th>Package Name</th>
                        <th class="hide">Price</th>
                        <th>Status</th>
                        <th>Description</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody id="packageTableBody">
                    @forelse ($packages as $index => $package)
                        <tr data-id="{{ $package['id'] }}">
                            <td class="hide">{{ $package['id'] }}</td>
                            <td>
                                @if(!empty($package['image']))
                                    <div style="width: 70px; height: 70px;"
                                        class="position-relative rounded border overflow-hidden bg-light">
                                        <div class="position-absolute top-50 start-50 translate-middle" id="spinner-{{ $index }}">
                                            <div class="spinner-border spinner-border-sm text-secondary" role="status"></div>
                                        </div>
                                        <img src="{{ $package['image'] }}" alt="Package Image" class="w-100 h-100"
                                            style="object-fit: cover; display: none;" id="image-{{ $index }}" loading="eager"
                                            onload="document.getElementById('spinner-{{ $index }}').style.display = 'none'; this.style.display = 'block';"
                                            onerror="this.onerror=null; this.src='https://via.placeholder.com/70x70?text=No+Image'; document.getElementById('spinner-{{ $index }}').style.display = 'none'; this.style.display = 'block';">
                                    </div>
                                @else
                                    <div class="text-muted text-center fst-italic small">No Image</div>
                                @endif
                            </td>
                            <td>{{ $package['name'] }}</td>
                            <td class="hide">₱{{ number_format($package['price'], 2) }}</td>
                            <td>{{ $package['status'] }}</td>
                            <td style="white-space: pre-wrap; max-width: 250px;">{{ $package['description'] ?? '—' }}</td>
                            <td>
                                <button class="btn btn-sm btn-warning btn-edit" data-id="{{ $package['id'] }}">Edit</button>
                                <button class="btn btn-sm btn-danger btn-delete" data-id="{{ $package['id'] }}">Delete</button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted">No packages found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- MODALS (Add/Edit, Delete Confirm) are unchanged --}}
        <div class="modal fade" id="addPackageModal" tabindex="-1" aria-labelledby="addPackageLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content p-4">
                    <div class="modal-header border-0">
                        <h5 class="modal-title fw-bold" id="addPackageLabel">Add / Edit Package</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>

                    <form id="addPackageForm" enctype="multipart/form-data">
                        <input type="hidden" id="editPackageId" name="id">

                        <div class="modal-body">
                            <div class="row mb-3">
                                <label for="packageName" class="col-sm-3 col-form-label">Package Name:</label>
                                <div class="col-sm-9">
                                    <input type="text" class="form-control" id="packageName" name="name" required>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="packageImage" class="col-sm-3 col-form-label">Image:</label>
                                <div class="col-sm-9">
                                    <input type="file" class="form-control" id="packageImage" name="image" accept="image/*">
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="packagePrice" class="col-sm-3 col-form-label">Price (₱):</label>
                                <div class="col-sm-9">
                                    <input type="number" class="form-control" id="packagePrice" name="price" step="0.01"
                                        required>
                                </div>
                            </div>

                            {{-- ++ MODIFICATION STARTS HERE ++ --}}
                            <div class="mb-3">
                                <label class="form-label fw-bold">Included Services:</label>
                                <div class="row">
                                    @if(isset($availableServices) && $availableServices->isNotEmpty())
                                        {{-- This code automatically splits the services into two balanced columns --}}
                                        @php
                                            $chunkSize = ceil($availableServices->count() / 2);
                                            $chunkedServices = $availableServices->chunk($chunkSize);
                                        @endphp

                                        @foreach ($chunkedServices as $chunk)
                                            <div class="col-md-6">
                                                @foreach ($chunk as $service)
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="checkbox" name="services[]"
                                                            value="{{ $service }}" id="{{ Str::slug($service) }}">
                                                        <label class="form-check-label"
                                                            for="{{ Str::slug($service) }}">{{ $service }}</label>
                                                    </div>
                                                @endforeach
                                            </div>
                                        @endforeach
                                    @else
                                        <div class="col-12">
                                            <p class="text-muted">No active services found. Please add services in the
                                                'Services' section first.</p>
                                        </div>
                                    @endif
                                </div>
                            </div>
                            {{-- ++ MODIFICATION ENDS HERE ++ --}}

                            <div class="mb-3">
                                <label for="packageDescription" class="form-label">Description:</label>
                                <textarea class="form-control" id="packageDescription" name="description" rows="3"
                                    placeholder="Short summary about this package..."></textarea>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Status:</label>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="status" id="active" value="Active"
                                        checked>
                                    <label class="form-check-label" for="active">Active</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="status" id="inactive"
                                        value="Inactive">
                                    <label class="form-check-label" for="inactive">Inactive</label>
                                </div>
                            </div>
                        </div>

                        <div class="modal-footer border-0 d-flex justify-content-between">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" id="savePackageBtn" class="btn btn-success">Save</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>


        <div class="modal fade custom-confirm" id="confirmDeleteModal">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="confirmDeleteLabel">Confirm Deletion</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        Are you sure you want to delete this package?
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="button" id="confirmDeleteBtn" class="btn btn-danger">Delete</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="toast-container"></div>

        @push('scripts')
            <script>
                // Main script for Add/Edit/Delete
                function showToast(message, type = 'success') {
                    const toastId = 'toast-' + Date.now();
                    const toastHTML = `
                        <div id="${toastId}" class="toast align-items-center text-white bg-${type} border-0 mb-2" role="alert" aria-live="assertive" aria-atomic="true">
                            <div class="d-flex">
                                <div class="toast-body">${message}</div>
                                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
                            </div>
                        </div>`;
                    document.querySelector('.toast-container').insertAdjacentHTML('beforeend', toastHTML);
                    const toastEl = document.getElementById(toastId);
                    const toast = new bootstrap.Toast(toastEl);
                    toast.show();
                    toastEl.addEventListener('hidden.bs.toast', e => e.target.remove());
                }

                document.addEventListener('DOMContentLoaded', function () {
                    const addPackageForm = document.getElementById('addPackageForm');
                    const addPackageModalEl = document.getElementById('addPackageModal');
                    const addPackageModal = new bootstrap.Modal(addPackageModalEl);

                    addPackageForm.addEventListener('submit', function (e) {
                        e.preventDefault();
                        const submitBtn = document.getElementById('savePackageBtn');
                        submitBtn.disabled = true;
                        submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Saving...';

                        const id = document.getElementById('editPackageId').value;
                        const formData = new FormData(this);
                        const url = id ? `/packages/${id}` : `{{ route('packages.store') }}`;
                        if (id) formData.append('_method', 'PUT');

                        fetch(url, {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                                'Accept': 'application/json',
                            },
                            body: formData
                        })
                            .then(response => response.json())
                            .then(data => {
                                if (data.success) {
                                    showToast(data.message || (id ? 'Package updated successfully!' : 'Package added successfully!'));
                                    addPackageModal.hide();
                                    // We will trigger the search function to refresh the table with current filters
                                    document.getElementById('searchButton').click();
                                } else {
                                    showToast(data.message || 'An error occurred.', 'danger');
                                }
                            })
                            .catch(error => {
                                console.error('Save Error:', error);
                                showToast('Failed to save package. Check the console for details.', 'danger');
                            })
                            .finally(() => {
                                submitBtn.disabled = false;
                                submitBtn.textContent = 'Save';
                            });
                    });

                    addPackageModalEl.addEventListener('hidden.bs.modal', function () {
                        addPackageForm.reset();
                        document.getElementById('editPackageId').value = '';
                        document.getElementById('active').checked = true;
                    });

                    // Edit and Delete logic
                    document.getElementById('packageTableBody').addEventListener('click', function (e) {
                        const target = e.target.closest('button');
                        if (!target) return;

                        const id = target.dataset.id;
                        if (target.classList.contains('btn-edit')) {
                            fetch(`/packages/${id}`)
                                .then(response => response.json())
                                .then(packageData => {
                                    document.getElementById('editPackageId').value = packageData.id;
                                    document.getElementById('packageName').value = packageData.name;
                                    document.getElementById('packagePrice').value = packageData.price;
                                    document.getElementById('packageDescription').value = packageData.description ?? '';
                                    document.querySelector(`input[name="status"][value="${packageData.status}"]`).checked = true;
                                    // Reset and check services
                                    document.querySelectorAll('input[name="services[]"]').forEach(chk => chk.checked = false);
                                    if (packageData.services && Array.isArray(packageData.services)) {
                                        packageData.services.forEach(serviceName => {
                                            const serviceCheckbox = document.querySelector(`input[value="${serviceName}"]`);
                                            if (serviceCheckbox) serviceCheckbox.checked = true;
                                        });
                                    }
                                    addPackageModal.show();
                                })
                                .catch(err => {
                                    console.error('Fetch for Edit Error:', err);
                                    showToast('Could not fetch package details.', 'danger');
                                });
                        } else if (target.classList.contains('btn-delete')) {
                            const confirmDeleteModal = new bootstrap.Modal(document.getElementById('confirmDeleteModal'));
                            document.getElementById('confirmDeleteBtn').dataset.id = id;
                            confirmDeleteModal.show();
                        }
                    });

                    document.getElementById('confirmDeleteBtn').addEventListener('click', function () {
                        const id = this.dataset.id;
                        fetch(`/packages/${id}`, {
                            method: 'DELETE',
                            headers: {
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                                'Accept': 'application/json',
                            }
                        })
                            .then(response => response.json())
                            .then(data => {
                                if (data.success) {
                                    document.querySelector(`tr[data-id='${id}']`)?.remove();
                                    showToast(data.message || 'Package deleted successfully!');
                                } else {
                                    showToast(data.message || 'Failed to delete package.', 'danger');
                                }
                            })
                            .catch(error => {
                                console.error('Delete Error:', error);
                                showToast('An error occurred during deletion.', 'danger');
                            })
                            .finally(() => {
                                bootstrap.Modal.getInstance(document.getElementById('confirmDeleteModal')).hide();
                            });
                    });
                });
            </script>

            {{-- ================= UPDATED SEARCH & FILTER SCRIPT STARTS HERE ================= --}}
            <script>
                document.addEventListener('DOMContentLoaded', function () {
                    const searchInput = document.getElementById('searchPackage');
                    const searchButton = document.getElementById('searchButton');
                    const statusFilter = document.getElementById('statusFilter');
                    const tableBody = document.getElementById('packageTableBody');

                    function performSearch() {
                        const query = searchInput.value.trim();
                        const status = statusFilter.value;

                        // Construct the URL with both search and status parameters
                        const url = new URL("{{ route('packages.index') }}");
                        url.searchParams.append('search', query);
                        url.searchParams.append('status', status);

                        fetch(url, {
                            headers: {
                                'X-Requested-With': 'XMLHttpRequest', // Important for request->ajax() check
                                'Accept': 'application/json',
                            }
                        })
                            .then(res => {
                                if (!res.ok) throw new Error('Network response was not ok');
                                return res.json();
                            })
                            .then(data => {
                                tableBody.innerHTML = ''; // Clear the table

                                if (!data || data.length === 0) {
                                    tableBody.innerHTML = `<tr><td colspan="7" class="text-center text-muted">No packages found matching your criteria.</td></tr>`;
                                    return;
                                }

                                data.forEach((pkg, index) => {
                                    const imageHtml = pkg.image ? `
                                    <div style="width: 70px; height: 70px;" class="position-relative rounded border overflow-hidden bg-light">
                                        <div class="position-absolute top-50 start-50 translate-middle" id="spinner-${index}">
                                            <div class="spinner-border spinner-border-sm text-secondary" role="status"></div>
                                        </div>
                                        <img
                                            src="${pkg.image}" alt="Package Image" class="w-100 h-100"
                                            style="object-fit: cover; display: none;" id="image-${index}"
                                            onload="this.style.display = 'block'; document.getElementById('spinner-${index}').style.display = 'none';"
                                            onerror="this.onerror=null; this.src='https://via.placeholder.com/70x70?text=No+Image'; this.style.display = 'block'; document.getElementById('spinner-${index}').style.display = 'none';"
                                        >
                                    </div>` : `<div class="text-muted text-center fst-italic small">No Image</div>`;

                                    const priceFormatted = parseFloat(pkg.price).toLocaleString('en-US', {
                                        minimumFractionDigits: 2,
                                        maximumFractionDigits: 2
                                    });

                                    const row = `
                                    <tr data-id="${pkg.id}">
                                        <td class="hide">${pkg.id}</td>
                                        <td>${imageHtml}</td>
                                        <td>${pkg.name || '—'}</td>
                                        <td class="hide">₱${priceFormatted}</td>
                                        <td>${pkg.status || '—'}</td>
                                        <td style="white-space: pre-wrap; max-width: 250px;">${pkg.description || '—'}</td>
                                        <td>
                                            <button class="btn btn-sm btn-warning btn-edit" data-id="${pkg.id}">Edit</button>
                                            <button class="btn btn-sm btn-danger btn-delete" data-id="${pkg.id}">Delete</button>
                                        </td>
                                    </tr>`;
                                    tableBody.insertAdjacentHTML('beforeend', row);
                                });
                            })
                            .catch((error) => {
                                console.error('Search/Filter failed:', error);
                                showToast('The search could not be completed.', 'danger');
                                tableBody.innerHTML = `<tr><td colspan="7" class="text-center text-danger">Error loading data.</td></tr>`;
                            });
                    }

                    // Initial load
                    performSearch();

                    // --- Event Listeners for Search and Filter ---
                    searchButton.addEventListener('click', performSearch);
                    searchInput.addEventListener('keypress', function (event) {
                        if (event.key === 'Enter') {
                            event.preventDefault();
                            performSearch();
                        }
                    });
                    // Add event listener for the status filter dropdown
                    statusFilter.addEventListener('change', performSearch);
                });
            </script>
        @endpush
        {{-- ================= UPDATED SEARCH & FILTER SCRIPT ENDS HERE ================= --}}

    </body>

    </html>
@endsection
<!-- END OF COMPLETE FILE -->
