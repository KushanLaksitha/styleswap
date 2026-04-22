<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login – StyleSwap</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=DM+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root { --green-dark:#1b4332; --green-mid:#2d6a4f; --green-light:#52b788; }
        body { font-family:'DM Sans',sans-serif; background:var(--green-dark); min-height:100vh; display:flex; align-items:center; justify-content:center; }
        .auth-card { background:#fff; border-radius:20px; padding:40px; width:100%; max-width:420px; box-shadow:0 20px 60px rgba(0,0,0,.3); }
        .brand { font-family:'Playfair Display',serif; font-size:1.8rem; font-weight:700; color:var(--green-dark); }
        .brand span { color:var(--green-light); }
        .btn-primary { background:var(--green-mid)!important; border-color:var(--green-mid)!important; font-weight:600; padding:10px; }
        .btn-primary:hover { background:var(--green-dark)!important; }
        .form-control:focus { border-color:var(--green-mid); box-shadow:0 0 0 .2rem rgba(45,106,79,.15); }
        .eco-badge { background:rgba(82,183,136,.15); color:var(--green-light); border:1px solid rgba(82,183,136,.3); padding:3px 10px; border-radius:20px; font-size:.75rem; font-weight:600; }
    </style>
</head>
<body>
<div class="auth-card">
    <div class="text-center mb-4">
        <div class="brand mb-1">Style<span>Swap</span></div>
        <span class="eco-badge"><i class="bi bi-leaf-fill me-1"></i>Sustainable Fashion</span>
        <p class="text-muted small mt-2 mb-0">Sign in to your account</p>
    </div>

    @if($errors->any())
    <div class="alert alert-danger alert-sm py-2 small">
        @foreach($errors->all() as $error)
            <div>{{ $error }}</div>
        @endforeach
    </div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf
        <div class="mb-3">
            <label class="form-label small fw-600">Email Address</label>
            <input type="email" name="email" class="form-control" value="{{ old('email') }}"
                   placeholder="you@example.com" required autofocus>
        </div>
        <div class="mb-3">
            <label class="form-label small fw-600">Password</label>
            <input type="password" name="password" class="form-control" placeholder="••••••••" required>
        </div>
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div class="form-check">
                <input type="checkbox" class="form-check-input" name="remember" id="remember">
                <label class="form-check-label small" for="remember">Remember me</label>
            </div>
            @if(Route::has('password.request'))
                <a href="{{ route('password.request') }}" class="small text-decoration-none" style="color:var(--green-mid)">Forgot password?</a>
            @endif
        </div>
        <button type="submit" class="btn btn-primary w-100">Sign In</button>
    </form>

    <div class="text-center mt-4 small text-muted">
        Don't have an account?
        <a href="{{ route('register') }}" class="text-decoration-none fw-600" style="color:var(--green-mid)">Register free</a>
    </div>

    <hr class="my-4">
    <div class="small text-muted text-center">
        <strong>Demo Accounts:</strong><br>
        Admin: admin@styleswap.com / password<br>
        User: user@styleswap.com / password
    </div>

    <div class="text-center mt-3">
        <a href="{{ route('home') }}" class="small text-muted text-decoration-none">
            <i class="bi bi-arrow-left me-1"></i>Back to shop
        </a>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
