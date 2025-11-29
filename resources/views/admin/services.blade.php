@extends('layout.app')

@section('content')

    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta charset="UTF-8">
    <title>Services | Denmark Martinez Funeral Homes</title>

    <!-- HIGHLIGHT: These styles are perfect for displaying the casket image previews with delete buttons in the modal. -->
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

        #existingImagesContainer {
            display: flex;
            flex-wrap: wrap;
            gap: 1rem;
            margin-top: 1rem;
            padding-top: 1rem;
            border-top: 1px solid #dee2e6;
        }
        .img-preview-wrapper {
            position: relative;
            width: 80px;
            height: 80px;
        }
        .img-preview-wrapper img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 0.25rem;
            border: 1px solid #ccc;
        }
        .delete-img-btn {
            position: absolute;
            top: -8px;
            right: -8px;
            width: 22px;
            height: 22px;
            border-radius: 50%;
            background-color: rgba(220, 53, 69, 0.9);
            color: white;
            border: none;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.7rem;
            cursor: pointer;
            line-height: 1;
        }
          @media (max-width:1100px) {
                tr .hide {
                    display: none !important;
                }
            }
    </style>

<div class="container mt-5">
    <div class="row mb-4 align-items-center">
        <div class="col-md-4">
            <h2 class="mb-0 fw-bold text-dark">Services</h2>
        </div>
        <div class="col-md-8">
            <div class="d-flex justify-content-end align-items-center gap-2">
                <div class="w-auto">
                    <select class="form-select" id="statusFilter" aria-label="Filter by status">
                        <option value="all" selected>All Status</option>
                        <option value="Active">Active</option>
                        <option value="Inactive">Inactive</option>
                    </select>
                </div>
                <div class="input-group w-auto">
                    <input id="searchService" class="form-control" type="search" placeholder="Search services..." aria-label="Search">
                    <button class="btn btn-outline-secondary" type="button" id="searchButton">
                        <i class="fas fa-search"></i>
                    </button>
                </div>
                <button class="btn btn-primary text-nowrap" data-bs-toggle="modal" data-bs-target="#addServiceModal">Add Service</button>
            </div>
        </div>
    </div>

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th class="hide">ID</th>
                <th>Image</th>
                <th>Service</th>
                <th>Price</th>
                <th class="hide">Description</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody id="serviceTableBody">
            <tr>
                <td colspan="7" class="text-center text-muted">Loading services...</td>
            </tr>
        </tbody>
    </table>
</div>

<!-- Add/Edit Modal -->
<div class="modal fade" id="addServiceModal" tabindex="-1" aria-labelledby="addServiceLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content p-4">
            <div class="modal-header border-0">
                <h5 class="modal-title fw-bold" id="addServiceLabel">Service Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="addServiceForm" enctype="multipart/form-data">
                <input type="hidden" id="editServiceId" name="service_id">
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="serviceName" class="form-label">Service Name</label>
                        <input type="text" class="form-control" id="serviceName" name="name" required>
                    </div>
                    <div class="mb-3">
                        <label for="servicePrice" class="form-label">Price</label>
                        <input type="number" class="form-control" id="servicePrice" name="price" step="0.01" required>
                    </div>
                    <div class="mb-3">
                        <label for="serviceDescription" class="form-label">Description</label>
                        <textarea class="form-control" id="serviceDescription" name="description" rows="3" placeholder="Provide a short summary of this service..."></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="status" id="active" value="Active" checked>
                            <label class="form-check-label" for="active">Active</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="status" id="inactive" value="Inactive">
                            <label class="form-check-label" for="inactive">Inactive</label>
                        </div>
                    </div>
                    <!-- HIGHLIGHT: This is the container for the single image upload. It will be hidden for Caskets. -->
                    <div class="mb-3" id="singleImageUpload">
                        <label for="serviceImage" class="form-label">Service Image</label>
                        <input type="file" class="form-control" id="serviceImage" name="image" accept="image/*">
                    </div>
                    <!-- HIGHLIGHT: This is the container for multiple image uploads. It will be shown ONLY for Caskets. -->
                    <div class="mb-3 d-none" id="casketImageUpload">
                        <label for="casketImages" class="form-label fw-bold">Casket Images</label>
                        <input type="file" class="form-control" id="casketImages" name="images[]" accept="image/*" multiple>
                        <small class="form-text text-muted">You can select multiple files for Caskets.</small>
                        <div id="existingImagesContainer"></div>
                    </div>
                </div>
                <div class="modal-footer border-0 d-flex justify-content-between">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" id="saveServiceBtn" class="btn btn-success">Save</button>
                </div>
            </form>
        </div>
    </div>
</div>
<!-- Confirmation Modal -->
<div class="modal fade" id="confirmEditModal" tabindex="-1" aria-labelledby="confirmEditLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="confirmEditLabel">Confirm Edit</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                Are you sure you want to edit this service?
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">No</button>
                <button type="button" id="confirmEditBtn" class="btn btn-primary">Yes</button>
            </div>
        </div>
    </div>
</div>


<!-- Other Modals and Toasts -->
<div class="modal fade custom-confirm" id="confirmDeleteModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header"><h5 class="modal-title" id="confirmDeleteLabel">Confirm Deletion</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
      <div class="modal-body">Are you sure you want to delete this service? This action cannot be undone.</div>
      <div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button><button type="button" id="confirmDeleteBtn" class="btn btn-danger">Delete</button></div>
    </div>
  </div>
</div>
<div class="toast-container"></div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    const addServiceModalEl = document.getElementById('addServiceModal');
    const addServiceModal = new bootstrap.Modal(addServiceModalEl);
    const confirmDeleteModalEl = document.getElementById('confirmDeleteModal');
    const confirmDeleteModal = new bootstrap.Modal(confirmDeleteModalEl);
    const addServiceForm = document.getElementById('addServiceForm');
    const editServiceIdInput = document.getElementById('editServiceId');
    const serviceNameInput = document.getElementById('serviceName');
    const singleImageUploadDiv = document.getElementById('singleImageUpload');
    const casketImageUploadDiv = document.getElementById('casketImageUpload');
    const existingImagesContainer = document.getElementById('existingImagesContainer');
    const casketImagesInput = document.getElementById('casketImages');
    const singleImageInput = document.getElementById('serviceImage');
    const searchInput = document.getElementById('searchService');
    const searchButton = document.getElementById('searchButton');
    const statusFilter = document.getElementById('statusFilter');
    const serviceTableBody = document.getElementById('serviceTableBody');
    const confirmEditModalEl = document.getElementById('confirmEditModal');
    const confirmEditModal = new bootstrap.Modal(confirmEditModalEl);
    const confirmEditBtn = document.getElementById('confirmEditBtn');
    let serviceToEdit = null;



    performSearchAndFilter();

    serviceTableBody.addEventListener('click', function (e) {
    const target = e.target.closest('button');
    if (!target) return;

    const id = target.dataset.id;
    if (target.classList.contains('btn-edit')) {
        // Show confirmation modal
        serviceToEdit = id;
        confirmEditModal.show();
    }
});

// If the user confirms, proceed with loading the service details
confirmEditBtn.addEventListener('click', function () {
    if (serviceToEdit) {
        fetch(`/services/${serviceToEdit}`)
            .then(response => response.json())
            .then(service => {
                // Fill in the form with service data for editing
                document.getElementById('addServiceLabel').textContent = 'Edit Service';
                document.getElementById('editServiceId').value = service.id;
                document.getElementById('serviceName').value = service.name;
                document.getElementById('servicePrice').value = service.price;
                document.getElementById('serviceDescription').value = service.description ?? '';
                document.querySelector(`input[name="status"][value="${service.status}"]`).checked = true;

                toggleImageView(service.name);
                existingImagesContainer.innerHTML = '';

                // Handle images for services like casket
                if (service.name.toLowerCase() === 'casket' && service.images && Array.isArray(service.images)) {
                    service.images.forEach(image => {
                        const safeId = image.id.replace(/[^a-zA-Z0-9_-]/g, '_');
                        const imgHtml = `
                            <div class="img-preview-wrapper" id="wrapper-${safeId}">
                                <img src="${image.url}" alt="Casket Image">
                                <button type="button" class="delete-img-btn" data-service-id="${service.id}" data-image-id="${image.id}">&times;</button>
                            </div>`;
                        existingImagesContainer.insertAdjacentHTML('beforeend', imgHtml);
                    });
                }

                // Show the service modal with data for editing
                addServiceModal.show();
            })
            .catch(err => {
                console.error("Edit fetch error:", err);
                showToast("Could not load service data.", "danger");
            });
    }
    confirmEditModal.hide(); // Close the confirmation modal after the user confirms
});



    function showToast(message, type = 'success') {
        const toastId = 'toast-' + Date.now();
        const toastHTML = `
            <div id="${toastId}" class="toast align-items-center text-white bg-${type} border-0" role="alert" aria-live="assertive" aria-atomic="true">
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

    function performSearchAndFilter() {
        const query = searchInput.value.trim();
        const status = statusFilter.value;
        const url = new URL("{{ route('services.index') }}");
        url.searchParams.append('search', query);
        url.searchParams.append('status', status);

        fetch(url, { headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' } })
        .then(res => { if (!res.ok) throw new Error('Network response was not ok.'); return res.json(); })
        .then(services => {
            serviceTableBody.innerHTML = '';
            if (!services || services.length === 0) {
                serviceTableBody.innerHTML = `<tr><td colspan="7" class="text-center text-muted">No services found.</td></tr>`;
                return;
            }
            services.forEach(service => { serviceTableBody.insertAdjacentHTML('beforeend', createServiceRowHtml(service)); });
        })
        .catch((err) => {
            console.error('Search/Filter failed:', err);
            showToast('Failed to load services.', 'danger');
            serviceTableBody.innerHTML = `<tr><td colspan="7" class="text-center text-danger">Error loading data.</td></tr>`;
        });
    }

    function createServiceRowHtml(service) {
        const price = service.price ? parseFloat(service.price).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) : '0.00';
        let imageUrl = 'https://via.placeholder.com/70x70?text=No+Image';

        // UPDATED: Logic to read the new image structure
        if (service.images && service.images.length > 0 && service.images[0].url) {
            imageUrl = service.images[0].url; // Get URL from the first image object
        } else if (service.image) {
            imageUrl = service.image;
        }

        const uniqueId = `spinner-row-${service.id || Date.now()}`;
        const imageBlock = `
            <div style="width: 70px; height: 70px;" class="position-relative rounded border overflow-hidden bg-light">
                <div class="position-absolute top-50 start-50 translate-middle" id="${uniqueId}"><div class="spinner-border spinner-border-sm text-secondary" role="status"></div></div>
                <img src="${imageUrl}" alt="Service Image" class="w-100 h-100" style="object-fit: cover; display: none;"
                     onload="this.style.display = 'block'; document.getElementById('${uniqueId}').style.display = 'none';"
                     onerror="this.onerror=null; this.src='https://via.placeholder.com/70x70?text=No+Image'; this.style.display = 'block'; document.getElementById('${uniqueId}').style.display = 'none';">
            </div>`;

        return `
            <tr data-id="${service.id}">
                <td class="hide">${service.id}</td>
                <td>${imageBlock}</td>
                <td>${service.name || '-'}</td>
                <td>₱${price}</td>
                <td style="white-space: pre-wrap; max-width: 250px;" class="hide">${service.description || '—'}</td>
                <td>${service.status || '-'}</td>
                <td>
                    <button class="btn btn-sm btn-warning btn-edit" data-id="${service.id}">Edit</button>
                    <button class="btn btn-sm btn-danger btn-delete" data-id="${service.id}">Delete</button>
                </td>
            </tr>`;
    }

   // In your services.blade.php <script> tag

function toggleImageView(serviceName) {
    // MODIFIED LINE: Use startsWith() for a flexible check
    const isCasket = serviceName.trim().toLowerCase().startsWith('casket');

    if (isCasket) {
        singleImageUploadDiv.classList.add('d-none');
        casketImageUploadDiv.classList.remove('d-none');
    } else {
        singleImageUploadDiv.classList.remove('d-none');
        casketImageUploadDiv.classList.add('d-none');
    }
}

    serviceNameInput.addEventListener('input', () => toggleImageView(serviceNameInput.value));
    searchButton.addEventListener('click', performSearchAndFilter);
    searchInput.addEventListener('keypress', e => e.key === 'Enter' && (e.preventDefault(), performSearchAndFilter()));
    statusFilter.addEventListener('change', performSearchAndFilter);

    addServiceForm.addEventListener('submit', function (e) {
        e.preventDefault();
        const submitBtn = document.getElementById('saveServiceBtn');
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Saving...';

        const serviceId = editServiceIdInput.value;
        const isEditing = !!serviceId;
        const url = isEditing ? `/services/${serviceId}` : "{{ route('services.store') }}";
        const formData = new FormData(this);
        if (isEditing) formData.append('_method', 'PUT');

        fetch(url, { method: 'POST', headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' }, body: formData })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showToast(data.message || 'Operation successful.');
                addServiceModal.hide();
                performSearchAndFilter();
            } else {
                showToast(data.message || 'An unknown error occurred.', 'danger');
            }
        })
        .catch(error => { console.error('Submission Error:', error); showToast('A network error occurred.', 'danger'); })
        .finally(() => { submitBtn.disabled = false; submitBtn.textContent = 'Save'; });
    });

    serviceTableBody.addEventListener('click', function (e) {
    const target = e.target.closest('button');
    if (!target) return;

    const id = target.dataset.id;
    if (target.classList.contains('btn-edit')) {
        // Show the confirmation modal
        serviceToEdit = id;
        confirmEditModal.show();
    } else if (target.classList.contains('btn-delete')) {
        document.getElementById('confirmDeleteBtn').dataset.id = id;
        confirmDeleteModal.show();
    }
});


    existingImagesContainer.addEventListener('click', function(e) {
        if (!e.target.classList.contains('delete-img-btn')) return;

        const serviceId = e.target.dataset.serviceId;
        const imageId = e.target.dataset.imageId;
        if (!confirm('Are you sure you want to permanently delete this image?')) return;

        const encodedImageId = encodeURIComponent(imageId);
        const safeId = imageId.replace(/[^a-zA-Z0-9_-]/g, '_');

        fetch(`/services/${serviceId}/images/${encodedImageId}`, { method: 'DELETE', headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' } })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Remove the parent wrapper div from the DOM
                document.getElementById(`wrapper-${safeId}`).remove();
                showToast(data.message, 'success');
            } else {
                showToast(data.message || 'Failed to delete image.', 'danger');
            }
        })
        .catch(err => { console.error('Image delete error:', err); showToast('An error occurred.', 'danger'); });
    });

    document.getElementById('confirmDeleteBtn').addEventListener('click', function () {
        const id = this.dataset.id;
        if (!id) return;

        fetch(`/services/${id}`, { method: 'DELETE', headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' } })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                showToast(data.message || 'Service deleted successfully.');
                performSearchAndFilter();
            } else { showToast(data.message || 'Failed to delete service.', 'danger'); }
        })
        .catch(error => { console.error('Delete Error:', error); showToast('Something went wrong.', 'danger'); })
        .finally(() => { confirmDeleteModal.hide(); });
    });

    addServiceModalEl.addEventListener('hidden.bs.modal', function () {
        document.getElementById('addServiceLabel').textContent = 'Service Details';
        addServiceForm.reset();
        editServiceIdInput.value = '';
        document.getElementById('active').checked = true;
        existingImagesContainer.innerHTML = '';
        casketImagesInput.value = '';
        singleImageInput.value = '';
        toggleImageView('');
    });
});
</script>
@endpush
