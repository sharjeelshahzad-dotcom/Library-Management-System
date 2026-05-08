@extends('layouts.app')

@section('content')
<div class="login-shell">
    <div class="login-card">
        <div class="mb-4">
            <div class="text-uppercase small text-muted fw-semibold">Library Management System</div>
            <h1 class="h3 mb-1">Sign in</h1>
            <p class="text-muted mb-0">Use seeded admin, librarian, or member account.</p>
        </div>

        <form action="{{ route('login.store') }}" method="POST" class="vstack gap-3">
            @csrf
            <div>
                <label class="form-label">Email</label>
                <input type="email" name="email" value="{{ old('email', 'admin@library.test') }}" class="form-control" required autofocus>
            </div>
            <div>
                <label class="form-label">Password</label>
                <input type="password" name="password" value="password" class="form-control" required>
            </div>
            <div class="form-check">
                <input class="form-check-input" type="checkbox" name="remember" id="remember">
                <label class="form-check-label" for="remember">Remember me</label>
            </div>
            <button type="submit" class="btn btn-primary w-100"><i class="bi bi-box-arrow-in-right"></i> Login</button>
        </form>

        <div class="seed-box mt-4">
            <div><strong>Admin:</strong> admin@library.test</div>
            <div><strong>Librarian:</strong> librarian@library.test</div>
            <div><strong>Member:</strong> member@library.test</div>
            <div><strong>Password:</strong> password</div>
        </div>
    </div>
</div>
@endsection
