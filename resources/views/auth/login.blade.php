<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Login | Denmark Martinez Funeral Homes</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
   <link rel="icon" type="image/png" href="{{ asset('assets/weblogo.png') }}">
    
    <link rel="apple-touch-icon" href="{{ asset('assets/weblogo.png') }}">

  <style>
    @keyframes fadeInUp {
      from { opacity: 0; transform: translateY(40px); }
      to { opacity: 1; transform: translateY(0); }
    }

    body, html {
      height: 100%;
      margin: 0;
      padding: 0;
    }

    .bg-image {
      background: url('https://res.cloudinary.com/dshwndijw/image/upload/v1752328146/loginlogo_v9zfny.jpg') no-repeat center center;
      background-size: cover;
      position: absolute;
      top: 0; left: 0;
      width: 100%; height: 100%;
      z-index: -1;
    }

    .overlay {
      background-color: rgba(0, 0, 0, 0.5);
      position: absolute;
      top: 0; left: 0;
      width: 100%; height: 100%;
      z-index: 0;
    }

    .auth-card {
      z-index: 1;
      background: white;
      padding: 2rem;
      border-radius: 12px;
      box-shadow: 0 0 20px rgba(0,0,0,0.3);
      width: 100%;
      max-width: 400px;
      animation: fadeInUp 0.6s ease-out;
    }

    .auth-logo {
      text-align: center;
      margin-bottom: 1rem;
    }

    .auth-logo img {
      height: 70px;
    }

    .auth-logo .brand-text {
      font-weight: bold;
      font-size: 1.2rem;
      margin-top: 0.5rem;
      line-height: 1.3;
    }

    .extra-links {
      font-size: 0.875rem;
      text-align: center;
      margin-top: 1rem;
    }

    .extra-links a {
      color: #0d6efd;
      text-decoration: none;
    }

    .extra-links a:hover {
      text-decoration: underline;
    }

    .toggle-password {
      position: absolute;
      top: 73%;
      right: 10px;
      transform: translateY(-50%);
      cursor: pointer;
      color: #666;
    }

    .position-relative .form-control {
      padding-right: 2.5rem;
    }
  </style>
</head>
<body>

  <div class="bg-image"></div>
  <div class="overlay"></div>

  <div class="d-flex justify-content-center align-items-center vh-100">
    <div class="auth-card">
      <div class="auth-logo">
        <img src="https://res.cloudinary.com/dshwndijw/image/upload/v1752327927/denmarklogo_jjh0bn.png" alt="Logo">
        <div class="brand-text">Denmark Martinez<br>Funeral Homes</div>
      </div>

      <h3 class="text-center mb-4">Login</h3>

      @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
      @endif

      @if ($errors->has('firebase'))
        <div class="alert alert-danger">{{ $errors->first('firebase') }}</div>
      @endif

      <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="mb-3">
          <label for="email" class="form-label">Email address</label>
          <input id="email" type="email" class="form-control" name="email" required autofocus>
        </div>

        <div class="mb-3 position-relative">
          <label for="password" class="form-label">Password</label>
          <input id="password" type="password" class="form-control" name="password" required>
          <i class="fas fa-eye toggle-password" onclick="togglePassword()"></i>
        </div>

        <button type="submit" class="btn btn-primary w-100">Login</button>
      </form>

      <div class="extra-links">
        
        <div class="mt-2"><a href="{{ route('password.request') }}">Forgot Password?</a></div>
      </div>
    </div>
  </div>

  <script>
    function togglePassword() {
      const password = document.getElementById("password");
      const icon = document.querySelector(".toggle-password");
      const isHidden = password.type === "password";

      password.type = isHidden ? "text" : "password";
      icon.classList.toggle("fa-eye");
      icon.classList.toggle("fa-eye-slash");
    }
  </script>
</body>
</html>
