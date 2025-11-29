@extends('layout.app')

@section('content')
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>Inventory | Denmark Martinez Funeral Homes</title>

<style>
    .dropdown-item.active {
        background-color: #0d6efd;
        color: white;
    }

    .truncated-preview {
        max-width: 220px;
        display: inline-block;
        vertical-align: middle;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .table td .action-group {
        display: flex;
        width: 100%;
        justify-content: center;
        align-items: center;
        gap: 10px;
        box-sizing: border-box;
    }

    .action-group {
        display:flex;
        gap:6px;
        flex-wrap:wrap;
        align-items:center;
    }

    .small-note {
        max-width:260px;
        display:inline-block;
        vertical-align:middle;
        white-space:nowrap;
        overflow:hidden;
        text-overflow:ellipsis;
    }
    .btn-archive-gray {
    background-color: #a8a8a8 !important; /* your custom gray */
    color: black !important;
    border: none !important;
    }

    .btn-archive-gray:hover {
        background-color: #8f8f8f !important; /* darker hover */
        color: white !important;
    }


    @media (max-width:768px) {
        tr .hide {
            display: none !important;
        }
    }
</style>

<div class="container mt-5">

    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <h2 class="mb-0 fw-bold text-dark">Inventory</h2>

        <div class="d-flex align-items-center gap-2 flex-wrap">

            <!-- Category Filter -->
            <div class="dropdown">
                <button class="btn btn-outline-secondary dropdown-toggle"
                        type="button"
                        id="categoryDropdownButton"
                        data-bs-toggle="dropdown">
                    All Categories
                </button>

                <ul class="dropdown-menu" id="categoryDropdownMenu">
                    <li><a class="dropdown-item category-item active" href="#" data-category="All">All</a></li>
                    <li><a class="dropdown-item category-item" href="#" data-category="Casket">Caskets</a></li>
                </ul>
            </div>

            <!-- Search -->
            <input type="text" id="searchInventory" class="form-control"
                   placeholder="Search inventory..." style="width: 300px;">

            <!-- Add Item -->
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addInventoryModal">
                Add Item
            </button>

            <!-- Archived Toggle -->
            <div class="form-check form-switch ms-2">
                <input class="form-check-input" type="checkbox" id="showArchivedToggle">
                <label class="form-check-label" id="showArchivedLabel" for="showArchivedToggle">
                    Show archived
                </label>
            </div>

        </div>
    </div>

    <!-- MAIN TABLE -->
    <table class="table table-bordered text-center shadow-sm bg-white">
        <thead class="table-dark">
            <tr>
                <th class="hide">Item No.</th>
                <th>Item Name</th>
                <th>Category</th>
                <th>Quantity</th>
                <th class="hide">Size</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody id="inventoryTableBody">
            <tr>
                <td colspan="7" class="text-center text-muted">Loading inventory...</td>
            </tr>
        </tbody>
    </table>
</div>




<!-- ======================= MODALS ======================= -->

<!-- ADD MODAL -->
<div class="modal fade" id="addInventoryModal" tabindex="-1">
    <div class="modal-dialog">
        <form id="addInventoryForm" class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">Add Inventory</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <div class="mb-3"><label class="form-label">Item Name</label>
                    <input type="text" id="addItemName" class="form-control" name="item_name" required>
                </div>

                <div class="mb-3"><label class="form-label">Category</label>
                    <input type="text" id="addCategory" class="form-control" name="category" required>
                </div>

                <div class="mb-3"><label class="form-label">Quantity</label>
                    <input type="number" id="addQuantity" class="form-control" name="quantity" min="0" required>
                </div>

                <div class="mb-3"><label class="form-label">Length</label>
                    <input type="number" id="addLength" class="form-control" name="length" min="0">
                </div>

                <div class="mb-3"><label class="form-label">Width</label>
                    <input type="number" id="addWidth" class="form-control" name="width" min="0">
                </div>

                <div class="mb-3">
                    <label class="form-label">Unit</label>
                    <select id="unit" class="form-select" name="unit">
                        <option value="inches">Inches</option>
                        <option value="feet">Feet</option>
                        <option value="yards">Yards</option>
                        <option value="centimeters">Centimeters</option>
                        <option value="meters">Meters</option>
                    </select>
                </div>
            </div>

            <div class="modal-footer">
                <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-success">Save</button>
            </div>

        </form>
    </div>
</div>




<!-- EDIT MODAL -->
<div class="modal fade" id="editInventoryModal" tabindex="-1">
    <div class="modal-dialog">
        <form id="editInventoryForm" class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">Edit Inventory</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">

                <input type="hidden" id="editItemId" name="id">
                <input type="hidden" id="editOriginalQuantity" name="original_quantity">

                <div class="mb-3">
                    <label class="form-label">Item Name</label>
                    <input type="text" id="editItemName" name="item_name" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Category</label>
                    <input type="text" id="editCategory" name="category" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Length</label>
                    <input type="number" id="editLength" name="length" class="form-control" min="0">
                </div>

                <div class="mb-3">
                    <label class="form-label">Width</label>
                    <input type="number" id="editWidth" name="width" class="form-control" min="0">
                </div>

                <div class="mb-3">
                    <label class="form-label">Unit</label>
                    <select id="editUnit" name="unit" class="form-select">
                        <option value="inches">Inches</option>
                        <option value="feet">Feet</option>
                        <option value="yards">Yards</option>
                        <option value="centimeters">Centimeters</option>
                        <option value="meters">Meters</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Quantity</label>
                    <input type="number" id="editQuantity" name="quantity" class="form-control" min="0" required>
                </div>

            </div>

            <div class="modal-footer">
                <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-warning">Update</button>
            </div>

        </form>
    </div>
</div>




<!-- ARCHIVE CONFIRM MODAL -->
<div class="modal fade" id="confirmDeleteModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header border-0">
                <h5 class="modal-title text-warning">
                    <i class="fas fa-archive"></i> Confirm Archive
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <p>
                    Are you sure you want to archive this item?
                    <strong>Archived items are hidden from active inventory and will be permanently deleted after 30 days.</strong>
                </p>

                <p id="itemToDeleteText" class="text-muted mb-0"></p>
            </div>

            <div class="modal-footer border-0">
                <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button id="confirmDeleteBtn" class="btn btn-warning">Archive</button>
            </div>

        </div>
    </div>
</div>




<!-- QUANTITY ADJUSTMENT MODAL -->
<div class="modal fade" id="reasonModal" tabindex="-1">
    <div class="modal-dialog">

        <form id="reasonForm" class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title text-danger">Quantity Adjustment</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">

                <p>The new quantity is lower. Please provide a reason:</p>

                <div class="mb-3">
                    <label class="form-label">Reason</label>

                    <select id="adjustReason" name="adjustment_reason"
                            class="form-select" required>
                        <option value="">-- Select reason --</option>
                        <option value="Sample">Sample</option>
                        <option value="Damaged Goods">Damaged Goods</option>
                        <option value="Sold">Sold</option>
                        <option value="Other">Other</option>
                    </select>
                </div>

                <div class="mb-3" id="adjustNoteWrapper" style="display:none;">
                    <label class="form-label">Note (optional)</label>
                    <textarea id="adjustNote" name="adjustment_note" class="form-control" rows="3"></textarea>
                </div>

            </div>

            <div class="modal-footer">
                <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button id="confirmAdjustmentBtn" class="btn btn-danger">Confirm & Update</button>
            </div>

        </form>
    </div>
</div>




<!-- ADJUSTMENT HISTORY MODAL -->
<div class="modal fade" id="adjustmentsHistoryModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">Adjustment History</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <div id="adjustmentsHistoryContainer">
                    <p class="text-muted">Loading adjustments...</p>
                </div>
            </div>

            <div class="modal-footer">
                <button class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>

        </div>
    </div>
</div>
@push('scripts')
<script>
document.addEventListener("DOMContentLoaded", () => {

    const csrf = document.querySelector('meta[name="csrf-token"]').content;
    const tbody = document.getElementById("inventoryTableBody");
    const searchInput = document.getElementById("searchInventory");
    const showArchivedToggle = document.getElementById("showArchivedToggle");
    const showArchivedLabel = document.getElementById("showArchivedLabel");
    const categoryDropdownMenu = document.getElementById("categoryDropdownMenu");
    const categoryDropdownButton = document.getElementById("categoryDropdownButton");

    // Modals
    const addInventoryModal = new bootstrap.Modal("#addInventoryModal");
    const editInventoryModal = new bootstrap.Modal("#editInventoryModal");
    const confirmDeleteModal = new bootstrap.Modal("#confirmDeleteModal");
    const reasonModal = new bootstrap.Modal("#reasonModal");
    const adjustmentsHistoryModal = new bootstrap.Modal("#adjustmentsHistoryModal");

    let currentCategory = "All";
    let showingArchived = false;
    let pendingUpdate = null;

    /* Utility: prevent XSS for table rendering */
    function escapeHtml(str) {
        return String(str)
            .replace(/&/g, "&amp;")
            .replace(/"/g, "&quot;")
            .replace(/</g, "&lt;")
            .replace(/>/g, "&gt;");
    }

    /* Debounce helper */
    function debounce(fn, delay = 300) {
        let timer;
        return (...args) => {
            clearTimeout(timer);
            timer = setTimeout(() => fn.apply(this, args), delay);
        };
    }

    /* MAIN FETCH + RENDER FUNCTION */
    function fetchAndRenderInventory(search = "", category = "All") {
        const url = showingArchived
            ? `/inventory/archived?search=${encodeURIComponent(search)}&category=${encodeURIComponent(category)}`
            : `/inventory/search?search=${encodeURIComponent(search)}&category=${encodeURIComponent(category)}`;

        fetch(url)
            .then(res => res.json())
            .then(data => {
                tbody.innerHTML = "";

                if (!Array.isArray(data) || data.length === 0) {
                    tbody.innerHTML = `
                        <tr>
                            <td colspan="7" class="text-center text-muted">No results found.</td>
                        </tr>
                    `;
                    return;
                }

                data.forEach((item, index) => {
                    const statusClass = (item.status || "").toLowerCase().includes("low")
                        ? "text-danger"
                        : "text-success";

                    const length = item.length ?? "";
                    const width = item.width ?? "";
                    const unit = item.unit ?? "";
                    const qty = item.quantity ?? 0;

                    // Buttons differ if archived or active
                    let actionButtons = "";

                    if (showingArchived) {
                        actionButtons = `
                            <button class="btn btn-success btn-sm restoreBtn" data-id="${item.id}">
                                <i class="fas fa-undo"></i> Restore
                            </button>


                        `;
                    } else {
                        actionButtons = `
                            <button class="btn btn-info btn-sm viewAdjustBtn" data-id="${item.id}">
                                History
                            </button>

                            <button class="btn btn-warning btn-sm text-black editBtn"
                                data-id="${item.id}"
                                data-name="${escapeHtml(item.item_name)}"
                                data-category="${escapeHtml(item.category)}"
                                data-quantity="${qty}"
                                data-length="${escapeHtml(length)}"
                                data-width="${escapeHtml(width)}"
                                data-unit="${escapeHtml(unit)}">
                                <i class="fas fa-edit"></i> Edit
                            </button>

                   <button class="btn btn-archive-gray btn-sm archiveBtn" data-id="${item.id}">
                        <i class="fas fa-archive"></i> Archive
                    </button>


                        `;
                    }

                    tbody.innerHTML += `
                        <tr data-id="${item.id}" data-name="${escapeHtml(item.item_name)}">
                            <td class="hide">${index + 1}</td>
                            <td>${escapeHtml(item.item_name)}</td>
                            <td>${escapeHtml(item.category)}</td>
                            <td>${qty}</td>
                            <td class="hide">${escapeHtml(length)} by ${escapeHtml(width)} ${escapeHtml(unit)}</td>
                            <td><span class="fw-bold ${statusClass}">${escapeHtml(item.status)}</span></td>
                            <td><div class="action-group">${actionButtons}</div></td>
                        </tr>
                    `;
                });
            })
            .catch(err => {
                console.error(err);
                tbody.innerHTML = `
                    <tr>
                        <td colspan="7" class="text-center text-danger">Failed to load data.</td>
                    </tr>`;
            });
    }

    // Initial load
    fetchAndRenderInventory();



    /* ==========================
       CATEGORY FILTER
    ========================== */
    categoryDropdownMenu.addEventListener("click", e => {
        if (!e.target.classList.contains("category-item")) return;
        e.preventDefault();

        currentCategory = e.target.dataset.category;

        categoryDropdownButton.textContent =
            currentCategory === "All" ? "All Categories" : currentCategory;

        document.querySelectorAll(".category-item").forEach(a => a.classList.remove("active"));
        e.target.classList.add("active");

        fetchAndRenderInventory(searchInput.value.trim(), currentCategory);
    });



    /* ==========================
       SEARCH
    ========================== */
    searchInput.addEventListener("input", debounce(() => {
        fetchAndRenderInventory(searchInput.value.trim(), currentCategory);
    }));



    /* ==========================
       ARCHIVED TOGGLE
    ========================== */
    showArchivedToggle.addEventListener("change", () => {
        showingArchived = showArchivedToggle.checked;

        showArchivedLabel.textContent = showingArchived
            ? "Showing archived"
            : "Show archived";

        fetchAndRenderInventory(searchInput.value.trim(), currentCategory);
    });



    /* ==========================
       ADD ITEM
    ========================== */
    document.getElementById("addInventoryForm").addEventListener("submit", e => {
        e.preventDefault();
        const formData = new FormData(e.target);

        fetch("/inventory", {
            method: "POST",
            headers: { "X-CSRF-TOKEN": csrf },
            body: formData
        })
        .then(res => res.json())
        .then(() => {
            addInventoryModal.hide();
            e.target.reset();
            fetchAndRenderInventory(searchInput.value.trim(), currentCategory);
        })
        .catch(() => alert("Error adding item"));
    });



    /* ==========================
       TABLE ACTION BUTTONS
    ========================== */
    tbody.addEventListener("click", e => {

        const editBtn = e.target.closest(".editBtn");
        const archiveBtn = e.target.closest(".archiveBtn");
        const restoreBtn = e.target.closest(".restoreBtn");
        const viewBtn = e.target.closest(".viewAdjustBtn");

        // OPEN EDIT MODAL
        if (editBtn) {
            document.getElementById("editItemId").value = editBtn.dataset.id;
            document.getElementById("editItemName").value = editBtn.dataset.name;
            document.getElementById("editCategory").value = editBtn.dataset.category;
            document.getElementById("editQuantity").value = editBtn.dataset.quantity;
            document.getElementById("editOriginalQuantity").value = editBtn.dataset.quantity;
            document.getElementById("editLength").value = editBtn.dataset.length;
            document.getElementById("editWidth").value = editBtn.dataset.width;
            document.getElementById("editUnit").value = editBtn.dataset.unit;

            editInventoryModal.show();
            return;
        }

        // ARCHIVE
        if (archiveBtn) {
            const id = archiveBtn.dataset.id;
            const name = archiveBtn.closest("tr").dataset.name;

            document.getElementById("itemToDeleteText").innerHTML =
                `<strong>${escapeHtml(name)}</strong>`;
            document.getElementById("confirmDeleteBtn").dataset.id = id;

            confirmDeleteModal.show();
            return;
        }

        // RESTORE
        if (restoreBtn) {
            const id = restoreBtn.dataset.id;

            fetch(`/inventory/${id}/restore`, {
                method: "POST",
                headers: {
                    "X-CSRF-TOKEN": csrf,
                    "Accept": "application/json"
                }
            })
            .then(res => res.json())
            .then(() => fetchAndRenderInventory(searchInput.value.trim(), currentCategory))
            .catch(() => alert("Restore failed"));
            return;
        }

        // VIEW HISTORY
        if (viewBtn) {
            const id = viewBtn.dataset.id;
            const container = document.getElementById("adjustmentsHistoryContainer");

            container.innerHTML = `<p class="text-muted">Loading...</p>`;
            adjustmentsHistoryModal.show();

            fetch(`/inventory/${id}/adjustments`)
                .then(res => res.json())
                .then(history => {
                    if (!history.length) {
                        container.innerHTML = `<p class="text-muted">No adjustments recorded.</p>`;
                        return;
                    }

                    let html = `<div class="list-group">`;

                    history.forEach(h => {
                        html += `
                            <div class="list-group-item">
                                <strong>${escapeHtml(h.reason)}</strong>
                                <div class="small text-muted">${escapeHtml(h.created_at)}</div>
                                <div class="small mt-1">
                                    Change: ${h.old_quantity} → ${h.new_quantity}
                                </div>
                            </div>`;
                    });

                    html += `</div>`;
                    container.innerHTML = html;
                });
        }
    });



    /* ==========================
       CONFIRM ARCHIVE
    ========================== */
    document.getElementById("confirmDeleteBtn").addEventListener("click", e => {
        const id = e.target.dataset.id;

        fetch(`/inventory/${id}/archive`, {
            method: "POST",
            headers: {
                "X-CSRF-TOKEN": csrf,
                "Content-Type": "application/json"
            },
            body: JSON.stringify({})
        })
        .then(res => res.json())
        .then(() => {
            confirmDeleteModal.hide();
            fetchAndRenderInventory(searchInput.value.trim(), currentCategory);
        })
        .catch(() => alert("Failed to archive item"));
    });



    /* ==========================
       UPDATE ITEM
    ========================== */
    document.getElementById("editInventoryForm").addEventListener("submit", e => {
        e.preventDefault();

        const form = e.target;
        const formData = new FormData(form);
        const id = formData.get("id");
        const originalQty = Number(formData.get("original_quantity"));
        const newQty = Number(formData.get("quantity"));

        const encoded = new URLSearchParams(formData).toString();

        // If reduced → open reason modal
        if (newQty < originalQty) {
            pendingUpdate = {
                id,
                payload: encoded
            };
            reasonModal.show();
            return;
        }

        // Normal update
        fetch(`/inventory/${id}`, {
            method: "PUT",
            headers: {
                "X-CSRF-TOKEN": csrf,
                "Content-Type": "application/x-www-form-urlencoded"
            },
            body: encoded
        })
        .then(res => res.json())
        .then(() => {
            editInventoryModal.hide();
            fetchAndRenderInventory(searchInput.value.trim(), currentCategory);
        })
        .catch(() => alert("Update failed"));
    });



    /* ==========================
       REASON MODAL SUBMIT
    ========================== */
    document.getElementById("adjustReason").addEventListener("change", e => {
        document.getElementById("adjustNoteWrapper").style.display =
            e.target.value === "Other" ? "block" : "none";
    });

    document.getElementById("reasonForm").addEventListener("submit", e => {
        e.preventDefault();
        if (!pendingUpdate) return;

        const reason = document.getElementById("adjustReason").value;
        const note = document.getElementById("adjustNote").value;

        if (!reason) {
            alert("Please select a reason.");
            return;
        }

        const extra = new URLSearchParams({
            adjustment_reason: reason,
            adjustment_note: note
        }).toString();

        const finalPayload = pendingUpdate.payload + "&" + extra;

        fetch(`/inventory/${pendingUpdate.id}`, {
            method: "PUT",
            headers: {
                "X-CSRF-TOKEN": csrf,
                "Content-Type": "application/x-www-form-urlencoded"
            },
            body: finalPayload
        })
        .then(res => res.json())
        .then(() => {
            pendingUpdate = null;
            reasonModal.hide();
            editInventoryModal.hide();
            fetchAndRenderInventory(searchInput.value.trim(), currentCategory);

            document.getElementById("adjustReason").value = "";
            document.getElementById("adjustNote").value = "";
            document.getElementById("adjustNoteWrapper").style.display = "none";
        })
        .catch(() => alert("Adjustment update failed"));
    });

});
</script>
@endpush
@endsection
