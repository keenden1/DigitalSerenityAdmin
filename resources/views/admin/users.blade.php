@extends('layout.app')

@section('content')
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Users & Staff Management | Denmark Martinez Funeral Homes</title>

<style>
    .status-badge {
        display: inline-block;
        min-width: 90px;
        text-align: center;
        font-weight: 600;
        text-shadow: 1px 1px 1px rgba(0,0,0,0.1);
    }
    .action-btn {
        min-width: 90px;
    }
    .admin-row {
        background-color: #fff8e1 !important;
    }

     @media (max-width:1100px) {
            tr .hide {
                display: none !important;
            }
        }
</style>

<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-4 fw-bold text-dark">Manage Costumers</h2>
    </div>

    @if(session('success') || session('error'))
    <div class="position-fixed bottom-0 end-0 p-3" style="z-index: 9999">
        <div id="statusToast" class="toast align-items-center text-white {{ session('success') ? 'bg-success' : 'bg-danger' }} border-0" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="d-flex">
                <div class="toast-body">
                    {!! session('success') ?? session('error') !!}
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
        </div>
    </div>
    <script>
        const toastEl = document.getElementById('statusToast');
        const toast = new bootstrap.Toast(toastEl, { delay: 3000 });
        toast.show();
    </script>
    @endif

    {{-- Users Table --}}
    <div class="card shadow-sm mb-2">
        <div class="card-body">
            <table class="table table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>Full Name</th>
                        <th class="hide">Email</th>
                        <th>Phone</th>
                        <th class="hide">Address</th>
                        <th class="hide">Date Joined</th>
                        <th>Status</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($usersPaginator->items() as $user)
                        @php
                            $status = strtolower($user['status'] ?? 'active');
                            $isBlocked = $status === 'blocked';
                        @endphp
                        <tr>
                            <td>{{ $user['firstname'] ?? '' }} {{ $user['lastname'] ?? '' }}</td>
                            <td class="hide">{{ $user['email'] ?? 'N/A' }}</td>
                            <td>{{ $user['phonenumber'] ?? 'N/A' }}</td>
                            <td class="hide">{{ $user['address'] ?? 'N/A' }}</td>
                            <td class="hide">{{ isset($user['created_at']) ? \Carbon\Carbon::parse($user['created_at'])->format('M d, Y') : 'N/A' }}</td>
                            <td>
                                <span class="badge rounded-pill status-badge {{ $isBlocked ? 'bg-danger' : 'bg-success' }}">
                                    {{ ucfirst($status) }}
                                </span>
                            </td>
                            <td class="text-center">
                                <form action="{{ route('users.updateStatus', $user['id']) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-sm action-btn {{ $isBlocked ? 'btn-success' : 'btn-danger' }}">
                                        {{ $isBlocked ? 'Unblock' : 'Block' }}
                                    </button>
                                </form>
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted">No users found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            {{-- Users pagination --}}
            <div class="d-flex justify-content-center">
                {{-- Use bootstrap-5 links if you have the pagination views published --}}
                {!! $usersPaginator->links('pagination::bootstrap-5') !!}
            </div>
        </div>
    </div>

    {{-- Staff Management --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold text-dark">Manage Staff</h2>
        <a href="{{ route('staff.create') }}" class="btn btn-primary">Add New Staff</a>
    </div>

    <div class="card shadow-sm mb-5">
        <div class="card-body">
            <table class="table table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>Staff Name</th>
                        <th class="hide">Email</th>
                        <th>Role</th>
                        <th class="hide">Date Joined</th>
                        <th>Status</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        // filter role 'staff' on the current page items
                        $staffItems = collect($staffPaginator->items())->filter(function($m){ return strtolower($m['role'] ?? 'staff') === 'staff'; })->values();
                    @endphp

                    @forelse ($staffItems as $member)
                        @php
                            $status = strtolower($member['status'] ?? 'active');
                            $isInactive = $status === 'inactive';
                            $role = ucfirst($member['role'] ?? 'Staff');
                        @endphp
                        <tr>
                            <td>{{ $member['firstname'] ?? 'N/A' }} {{ $member['lastname'] ?? 'N/A' }}</td>
                            <td class="hide">{{ $member['email'] ?? 'N/A' }}</td>
                            <td>{{ $role }}</td>
                            <td  class="hide">{{ isset($member['created_at']) ? \Carbon\Carbon::parse($member['created_at'])->format('M d, Y') : 'N/A' }}</td>
                            <td>
                                <span class="badge rounded-pill status-badge {{ $isInactive ? 'bg-secondary' : 'bg-success' }}">
                                    {{ ucfirst($status) }}
                                </span>
                            </td>
                            <td class="text-center">
                                <div class="d-flex justify-content-center gap-2">
                                    <form action="{{ route('staff.updateStatus', $member['id']) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="btn btn-sm action-btn {{ $isInactive ? 'btn-success' : 'btn-danger' }}">
                                            {{ $isInactive ? 'Activate' : 'Deactivate' }}
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted">No staff members found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            {{-- Staff pagination --}}
            <div class="d-flex justify-content-center">
                {!! $staffPaginator->links('pagination::bootstrap-5') !!}
            </div>
        </div>
    </div>
</div>
@endsection
