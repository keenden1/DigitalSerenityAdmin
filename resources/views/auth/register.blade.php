<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register | Denmark Martinez Funeral Homes</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
     <link rel="icon" type="image/png" href="{{ asset('assets/weblogo.png') }}">
    
    <link rel="apple-touch-icon" href="{{ asset('assets/weblogo.png') }}">

    <style>
          @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(40px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .fade-in-up {
        animation: fadeInUp 0.6s ease-out;
    }
        body, html {
            height: 100%;
            margin: 0;
            padding: 0;
        }
        body, html {
            height: 100%;
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
        }

        .bg-image {
            background: url('https://res.cloudinary.com/dshwndijw/image/upload/v1752328146/loginlogo_v9zfny.jpg') no-repeat center center;
            background-size: cover;
            filter: brightness(0.5);
            position: absolute;
            top: 0; left: 0;
            width: 100%; height: 100%;
            z-index: -1;
        }

        .register-container {
            z-index: 1;
            width: 100%;
            max-width: 450px;
            background: rgba(255, 255, 255, 0.95);
            padding: 40px;
            border-radius: 16px;
            box-shadow: 0 0 30px rgba(0,0,0,0.2);
        }

        .brand-logo {
            height: 70px;
        }

        .brand-name {
            font-size: 1.5rem;
            font-weight: bold;
            color: #212529;
            line-height: 1.2;
        }

        .brand-sub {
            font-size: 0.9rem;
            color: #6c757d;
        }

        .form-label {
            font-weight: 500;
        }

        .form-control {
            border-radius: 8px;
        }

        .btn-primary {
            border-radius: 8px;
            padding: 10px;
            font-weight: 600;
        }

        a {
            color: #0d6efd;
            text-decoration: none;
        }

        a:hover {
            text-decoration: underline;
        }

        @media (max-width: 576px) {
            .register-container {
                padding: 30px 20px;
            }
        }
    </style>
</head>
<body>

    <div class="bg-image"></div>

    <div class="d-flex justify-content-center align-items-center vh-100">
        <div class="register-container text-center auth-card fade-in-up">
            <div class="mb-4">
                <img src="{{ asset('assets/denmarklogo.png') }}" class="brand-logo mb-2" alt="Logo">
                <div class="brand-name">Denmark Martinez</div>
                <div class="brand-sub">Funeral Homes</div>
            </div>
            
                 <h4 class="mb-4">Register</h4>
            
            <form method="POST" action="{{ route('register') }}">
                @csrf

                <div class="mb-3 text-start">
                    <label for="name" class="form-label">Full Name</label>
                    <input id="name" type="text" class="form-control" name="name" required>
                </div>

                <div class="mb-3 text-start">
                    <label for="email" class="form-label">Email Address</label>
                    <input id="email" type="email" class="form-control" name="email" required autofocus>
                </div>

                <div class="mb-3 text-start">
                    <label for="password" class="form-label">Password</label>
                    <input id="password" type="password" class="form-control" name="password" required>
                </div>

                <div class="mb-3 text-start">
                    <label for="password_confirmation" class="form-label">Confirm Password</label>
                    <input id="password_confirmation" type="password" class="form-control" name="password_confirmation" required>
                </div>

                <button type="submit" class="btn btn-primary w-100 mt-2">Register</button>

                <div class="mt-3">
                    <small>Already have an account? <a href="{{ route('login') }}">Login here</a></small>
                </div>
            </form>
        </div>
    </div>

</body>
</html>
