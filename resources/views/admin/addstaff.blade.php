@extends('layout.app')

@section('content')
    <div class="container mt-5">
        <div class="card shadow-sm border-0 p-4 mx-auto" style="max-width: 650px;">
            <h4 class="fw-bold text-center text-dark mb-4">Add New Staff Member</h4>
            @if(session('success'))
                <div class="alert alert-success">{!! session('success') !!}</div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif
            <form action="{{ route('staff.store') }}" method="POST">
                @csrf

                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="firstname" class="form-label small text-muted mb-1">First Name</label>
                        <input type="text" class="form-control form-control-sm rounded-3" id="firstname" name="firstname"
                            required>
                    </div>
                     <div class="col-md-6">
                        <label for="lastname" class="form-label small text-muted mb-1">Last Name</label>
                        <input type="text" class="form-control form-control-sm rounded-3" id="lastname" name="lastname"
                            required>
                    </div>


                </div>

                <div class="row g-3 mt-1">
                    <div class="col-md-6">
                        <label for="email" class="form-label small text-muted mb-1">Email Address</label>
                        <input type="email" class="form-control form-control-sm rounded-3" id="email" name="email" required>
                    </div>
                    <div class="col-md-6">
                        <label for="phone" class="form-label small text-muted mb-1">Phone Number</label>
                        <input type="tel" class="form-control form-control-sm rounded-3" id="phone" name="phone"
                            placeholder="e.g. 09XXXXXXXXX" pattern="[0-9]{11}" required>
                    </div>
                </div>

                <div class="mt-3">
                    <label for="role" class="form-label small text-muted mb-1">Role</label>
                    <select class="form-select form-select-sm rounded-3" id="role" name="role" required>
                        <option value="staff">Staff</option>

                    </select>
                </div>

                <div class="mt-3">
                    <label for="password" class="form-label small text-muted mb-1">Password</label>
                    <div class="input-group input-group-sm">
                        <input type="text" class="form-control rounded-start-3" id="password" name="password" required>
                        <button type="button" class="btn btn-outline-secondary rounded-end-3"
                            id="generatePassword">Generate</button>
                    </div>
                </div>

                <div class="d-flex justify-content-end mt-4">
                    <a href="{{ route('users.index') }}" class="btn btn-light border me-2 px-3 py-1 rounded-3">Cancel</a>
                    <button type="submit" class="btn btn-primary px-3 py-1 rounded-3">Create</button>
                </div>
            </form>
        </div>
    </div>

    <script>

        // Generate a random password (8–10 chars)
        document.getElementById('generatePassword').addEventListener('click', function () {
            const charset = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789@#$!';
            let password = '';
            for (let i = 0; i < 10; i++) {
                password += charset.charAt(Math.floor(Math.random() * charset.length));
            }
            document.getElementById('password').value = password;
        });
    </script>

@endsection
