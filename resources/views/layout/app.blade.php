<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <!-- Bootstrap & Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="icon" type="image/png" href="{{ asset('assets/weblogo.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('assets/weblogo.png') }}">

    <style>
        body { background-color: #f8f9fa; }
        .sidebar-brand { font-size: 1.3rem; line-height: 1.4; margin-left: 0.5rem; }
        .brand-name { font-size: 1.4rem; font-weight: 700; }
        .brand-sub  { font-size: 1.1rem; color: #6c757d; }

        .sidebar { width: 280px; position: sticky; top: 0; background-color: #fff; border-right: 1px solid #ddd; padding: 1.5rem; height: 100vh; overflow-y: auto; transition: transform 0.3s ease; }
        .sidebar.collapsed { transform: translateX(-100%); }
        .sidebar a.nav-link { font-size: 1.1rem; padding: 0.75rem 1rem; transition: all 0.2s ease-in-out; }
        .sidebar i { font-size: 1.3rem; }
        .sidebar a.nav-link:hover { background-color: #0d6efd; color: white !important; border-radius: 8px; }
        .sidebar a.nav-link.active { background-color: #0d6efd; color: white !important; box-shadow: 0 4px 12px rgba(13, 110, 253, 0.3); }
        .sidebar a.nav-link.active i { color: white !important; }

        .main-wrapper { width: calc(100% - 280px); }
        .topbar { display: flex; justify-content: flex-end; align-items: center; gap: 1rem; padding: 10px 20px; background-color: #fff; border-bottom: 1px solid #ddd; position: sticky; top: 0; z-index: 1020; }
        .toast-container { z-index: 1090; }

        /* Notification Styles */
        .notification-dropdown { width: 350px; max-height: 400px; overflow-y: auto; }
        .notification-item { display: flex; align-items: center; padding: 0.75rem 1rem; border-bottom: 1px solid #f0f0f0; }
        .notification-item:last-child { border-bottom: none; }
        .notification-item .icon { font-size: 1.2rem; margin-right: 1rem; color: #0d6efd; }
        .notification-item .content { flex-grow: 1; }
        .notification-item .time { font-size: 0.8rem; color: #6c757d; }

        @keyframes flash-bg { 0% { background-color: #d1e7dd; } 100% { background-color: transparent; } }
        .new-notification-animate { animation: flash-bg 3s ease-out; }

        .profile-modal-header { background-color: #f7f7f9; padding: 2rem; text-align: center; border-bottom: 1px solid #ddd; }
        .profile-avatar { width: 90px; height: 90px; background-color: #0d6efd; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-size: 2.5rem; font-weight: 600; margin: 0 auto 1rem; border: 4px solid #fff; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
        .profile-name  { font-size: 1.5rem; font-weight: 600; color: #333; }
        .profile-email { color: #6c757d; }
        #profileModal .modal-content { border-radius: 0.75rem; overflow: hidden; }
        #profileModal .form-section  { padding: 2rem; }
        #profileModal .modal-footer  { background-color: #f7f7f9; border-top: 1px solid #ddd; }

        /* Hamburger Button Styles */
        #hamburgerButton { display: none; }
        @media (max-width: 768px) {
            #hamburgerButton { display: inline-block; }
            .sidebar { position: fixed; z-index: 1050; height: 100%; }
            .main-wrapper { width: 100%;
        margin-left: 0; }
        }
        .sidebar {
            transform: translateX(0);
        }

        /* Mobile view */
        @media (max-width: 768px) {
            .sidebar {
                position: fixed;
                z-index: 1050;
                height: 100%;
                transform: translateX(-100%); /* hidden by default */
            }
            .sidebar.show {
                transform: translateX(0); /* slide in */
            }
        }
    </style>
</head>
<body class="bg-light">

<!-- AUDIO ELEMENT -->
<audio id="notificationSound" src="{{ asset('assets/notification.mp3') }}" preload="auto"></audio>

<!-- TOAST CONTAINER -->
<div class="toast-container position-fixed top-0 end-0 p-3">
    <div id="successToast" class="toast align-items-center text-white bg-success border-0" role="alert">
        <div class="d-flex"><div class="toast-body">Success!</div><button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button></div>
    </div>
</div>

<div class="d-flex">
    <!-- SIDEBAR -->
    <div class="sidebar p-3">
        <div class="d-flex align-items-center mb-3">
            <img src="{{ asset('assets/denmarklogo.png') }}" style="height:70px;width:70px;" class="me-3">
            <div class="sidebar-brand">
                <strong class="brand-name">Denmark<br>Martinez</strong><br>
                <small class="brand-sub text-muted">Funeral Homes</small>
            </div>
        </div>
        <hr>
        <nav class="nav flex-column">
            <a href="{{ url('/dashboard') }}" class="nav-link text-dark d-flex align-items-center gap-2 mb-2 {{ request()->is('dashboard') ? 'active' : '' }}"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
            <a href="{{ url('/transactions') }}" class="nav-link text-dark d-flex align-items-center gap-2 mb-2 {{ request()->is('transactions*') ? 'active' : '' }}"><i class="fas fa-file-invoice-dollar"></i> Transactions</a>
            <a href="{{ url('services') }}" class="nav-link text-dark d-flex align-items-center gap-2 mb-2 {{ request()->is('services*') ? 'active' : '' }}"><i class="fas fa-concierge-bell"></i> Services</a>
            <a href="{{ url('/packages') }}" class="nav-link text-dark d-flex align-items-center gap-2 mb-2 {{ request()->is('packages*') ? 'active' : '' }}"><i class="fas fa-box-open"></i> Packages</a>
            <a href="{{ url('/inventory') }}" class="nav-link text-dark d-flex align-items-center gap-2 mb-2 {{ request()->is('inventory*') ? 'active' : '' }}"><i class="fas fa-warehouse"></i> Inventory</a>
            @if(session('user_role') === 'admin')
            <a href="{{ route('users.index') }}" class="nav-link text-dark d-flex align-items-center gap-2 mb-2 {{ request()->is('users*') ? 'active' : '' }}"><i class="bi bi-people-fill"></i> User</a>
            @endif
            <a href="{{ url('/reports') }}" class="nav-link text-dark d-flex align-items-center gap-2 {{ request()->is('reports*') ? 'active' : '' }}"><i class="fas fa-chart-line"></i> Reports</a>
        </nav>
    </div>

    <!-- MAIN CONTENT -->
    <div class="flex-grow-1 d-flex flex-column">
        <div class="topbar">
    <!-- Hamburger Menu Button -->


            <!-- Notification Dropdown -->
            <div class="dropdown">
                <button class="btn btn-outline-secondary position-relative" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="fas fa-bell"></i>
                    <span id="notificationBadge" class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="{{ (isset($notificationCount) && $notificationCount > 0) ? '' : 'display:none;' }}">
                        {{ $notificationCount ?? 0 }}
                    </span>
                </button>
                <ul class="dropdown-menu dropdown-menu-end notification-dropdown">
                    <li class="p-2 border-bottom"><h6 class="dropdown-header">New Notifications</h6></li>
                    <div id="notificationItemsContainer">
                        @forelse($pendingNotifications ?? [] as $notification)
                            <li>
                                <a class="dropdown-item notification-item" href="{{ route('transactions.index') }}">
                                    <div class="icon"><i class="fas fa-file-invoice"></i></div>
                                    <div class="content">
                                        <div><strong>New Order</strong> from {{ $notification['fullName'] ?? 'N/A' }}</div>
                                        <div class="time notification-time-ago" data-timestamp="{{ $notification['timestamp'] }}"></div>
                                    </div>
                                </a>
                            </li>
                        @empty
                            <li id="noNotificationsMsg"><div class="text-center text-muted p-3">No new notifications</div></li>
                        @endforelse
                    </div>
                     <li><hr class="dropdown-divider"></li>
                     <li><a class="dropdown-item text-center" href="{{ route('transactions.index') }}">View All Transactions</a></li>
                </ul>
            </div>
              <button class="btn btn-outline-secondary d-md-none" id="hamburgerButton">
        <i class="fas fa-bars"></i>
    </button>

            <!-- Profile Dropdown -->
            <div class="dropdown">
                <button class="btn btn-outline-primary dropdown-toggle" id="profileDropdown" data-bs-toggle="dropdown">
                    <i class="fas fa-user-circle"></i> Profile
                </button>
                <ul class="dropdown-menu dropdown-menu-end">
                     <li><a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#profileModal">My Profile</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">@csrf</form>
                        <a class="dropdown-item" href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Logout</a>
                    </li>
                </ul>
            </div>
        </div>

        <main class="p-4">
            @yield('content')
        </main>
    </div>
</div>

<!-- PROFILE MODAL -->
<div class="modal fade" id="profileModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-body p-0">
                <div class="profile-modal-header">
                    <div id="profileAvatar" class="profile-avatar"><span id="profileInitials"></span></div>
                    <h4 id="profileName" class="profile-name">Loading...</h4>
                    <p id="profileEmail" class="profile-email">loading...</p>
                </div>
                <div class="d-flex flex-column flex-md-row">
                    <div class="form-section border-end-md flex-fill">
                        <h5 class="mb-3">Edit Profile Details</h5>
                        <form id="profileForm" method="POST" action="{{ route('profile.update') }}">
                            @csrf
                            <div class="mb-3">
                                <label for="adminFullName" class="form-label">Full Name</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-user"></i></span>
                                    <input type="text" id="adminFullName" name="fullname" class="form-control" required>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label for="adminEmail" class="form-label">Email Address</label>
                                <input type="email" id="adminEmail" name="email" class="form-control" required>
                            </div>
                            <button type="submit" class="btn btn-primary w-100">Save Profile Changes</button>
                        </form>
                    </div>
                    <div class="form-section flex-fill">
                        <h5 class="mb-3">Change Password</h5>
                        <form id="passwordForm" method="POST" action="{{ route('profile.updatePassword') }}">
                            @csrf
                            <div class="mb-3">
                                <label for="new_password" class="form-label">New Password</label>
                                <input type="password" id="new_password" name="new_password" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label for="new_password_confirmation" class="form-label">Confirm New Password</label>
                                <input type="password" id="new_password_confirmation" name="new_password_confirmation" class="form-control" required>
                            </div>
                            <button type="submit" class="btn btn-outline-danger w-100">Change Password</button>
                        </form>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const hamburgerButton = document.getElementById('hamburgerButton');
    const sidebar = document.querySelector('.sidebar');

    hamburgerButton.addEventListener('click', function () {
        sidebar.classList.toggle('show');
    });
});
</script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    console.log("--- System Ready ---");

    // 1. Setup "Silent Unlock" for Audio
    // This makes the audio ready the moment the user clicks ANYWHERE on the page
    function unlockAudio() {
        const audio = document.getElementById('notificationSound');
        if(audio) {
            // Play briefly and pause to "whitelist" the audio in the browser
            audio.play().then(() => {
                audio.pause();
                audio.currentTime = 0;
            }).catch(() => {});
            // Remove listener so we don't do this on every single click
            document.removeEventListener('click', unlockAudio);
        }
    }
    document.addEventListener('click', unlockAudio);


    // 2. Firebase Configuration
    const firebaseConfig = {
        apiKey: "AIzaSyB4jyXDSov0seAvWOHIqRQ0E5y0opow2nU",
        databaseURL: "https://digitalserenityadmin-default-rtdb.asia-southeast1.firebasedatabase.app/",
    };

    try { firebase.initializeApp(firebaseConfig); } catch (e) { console.error(e); }

    const db = firebase.database();
    const transactionsRef = db.ref('transactions');
    let isFirstRun = true;

    // 3. Listen for New Data
    transactionsRef.limitToLast(1).on('child_added', (snapshot) => {
        const data = snapshot.val();

        if (isFirstRun) {
            // Ignore the first item (it's the old one already in the database)
            isFirstRun = false;
            return;
        }

        // New Data Found!
        triggerNotificationUI(data);

    });

    function triggerNotificationUI(data) {
        const fullName = data.fullname || data.fullName || 'Customer';

        // Play Sound
        const audio = document.getElementById('notificationSound');
        if(audio) {
            audio.play().catch(err => {
                // If sound is still blocked, just log it. The Toast will still show.
                console.log("Sound blocked (User hasn't clicked yet):", err);
            });
        }

        // Update UI Badge
        const badge = document.getElementById('notificationBadge');
        if(badge) {
            let count = parseInt(badge.innerText) || 0;
            badge.innerText = count + 1;
            badge.style.display = 'inline-block';
        }

        // Update Dropdown
        const container = document.getElementById('notificationItemsContainer');
        const noMsg = document.getElementById('noNotificationsMsg');
        if(noMsg) noMsg.remove();

        const newHtml = `

            <li>
                <a class="dropdown-item notification-item new-notification-animate" href="{{ route('transactions.index') }}">
                    <div class="icon"><i class="fas fa-file-invoice text-primary"></i></div>
                    <div class="content">
                        <div><strong>New Order</strong> from ${fullName}</div>
                        <div class="time text-muted" style="font-size:0.8rem;">just now</div>
                    </div>
                </a>
            </li>
        `;
        if(container) container.insertAdjacentHTML('afterbegin', newHtml);

        // Show Toast Popup
        const toastHTML = `
            <div class="toast align-items-center text-white bg-primary border-0 show" role="alert" style="position: fixed; bottom: 20px; right: 20px; z-index: 9999;">
                <div class="d-flex">
                    <div class="toast-body">
                        <i class="fas fa-bell me-2"></i> New order from ${fullName}!
                    </div>
                    <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" onclick="this.parentElement.parentElement.remove()"></button>
                </div>
            </div>`;
        document.body.insertAdjacentHTML('afterbegin', newHtml);

        // Show Toast Popup
        const toastHTML = `
            <div class="toast align-items-center text-white bg-primary border-0 show" role="alert" style="position: fixed; bottom: 20px; right: 20px; z-index: 9999;">
                <div class="d-flex">
                    <div class="toast-body">
                        <i class="fas fa-bell me-2"></i> New order from ${fullName}!
                    </div>
                    <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" onclick="this.parentElement.parentElement.remove()"></button>
                </div>
            </div>`;
        document.body.insertAdjacentHTML('beforeend', toastHTML);
    }
});
</script>

<!-- PROFILE & TIME HELPERS (Unchanged) -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const profileModalEl = document.getElementById('profileModal');
    if (!profileModalEl) return;
    const profileModal = new bootstrap.Modal(profileModalEl);
    const successToastEl = document.getElementById('successToast');
    function showDynamicToast(message, type = 'success') {
        const bgClass = type === 'success' ? 'bg-success' : 'bg-danger';
        const toastId = 'toast-' + Date.now();
        const toastHTML = `<div id="${toastId}" class="toast align-items-center text-white ${bgClass} border-0"><div class="d-flex"><div class="toast-body">${message}</div><button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button></div></div>`;
        document.querySelector('.toast-container').insertAdjacentHTML('beforeend', toastHTML);
        new bootstrap.Toast(document.getElementById(toastId)).show();
    }
    profileModalEl.addEventListener('show.bs.modal', function () {
        fetch("{{ route('profile.show') }}").then(r=>r.json()).then(d => {
            const n = d.fullname || d.name || '';
            document.getElementById('profileName').textContent = n;
            document.getElementById('profileInitials').textContent = n.split(' ').map(w=>w[0]).join('').substring(0,2).toUpperCase();
            document.getElementById('profileEmail').textContent = d.email;
            document.getElementById('adminFullName').value = n;
            document.getElementById('adminEmail').value = d.email;
        });
    });
    document.getElementById('profileForm').addEventListener('submit', function(e) {
        e.preventDefault(); const fd = new FormData(this);
        fetch("{{ route('profile.update') }}", {method:'POST', body:fd, headers:{'X-CSRF-TOKEN':fd.get('_token'),'Accept':'application/json'}})
        .then(r=>r.json()).then(d=>{if(d.success){showDynamicToast(d.success);profileModal.hide();}else{showDynamicToast(d.error,'danger');}});
    });
    document.getElementById('passwordForm').addEventListener('submit', function(e) {
        e.preventDefault(); const fd = new FormData(this);
        if(fd.get('new_password')!==fd.get('new_password_confirmation')) return showDynamicToast('Mismatch','danger');
        fetch("{{ route('profile.updatePassword') }}", {method:'POST', body:fd, headers:{'X-CSRF-TOKEN':fd.get('_token'),'Accept':'application/json'}})
        .then(r=>r.json()).then(d=>{if(d.success){showDynamicToast(d.success);profileModal.hide();this.reset();}else{showDynamicToast(d.error,'danger');}});
    });
});
</script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    function timeAgo(dateString) {
        if (!dateString) return ''; const date = new Date(dateString); const now = new Date(); const s = Math.round((now - date) / 1000);
        if (s < 60) return `${s}s ago`; const m = Math.round(s / 60); if (m < 60) return `${m}m ago`; const h = Math.round(m / 60); return `${h}h ago`;
    }
    function updateNotificationTimes() {
        document.querySelectorAll('.notification-time-ago').forEach(e => { const t = e.dataset.timestamp; if (t) e.textContent = timeAgo(t); });
    }
    setInterval(updateNotificationTimes, 30000); updateNotificationTimes();
});
</script>

@stack('scripts')

</body>
</html>
