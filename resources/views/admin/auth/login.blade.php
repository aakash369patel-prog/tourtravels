<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - {{ config('app.name') }}</title>
    <link rel="icon" href="{{ asset('images/logo-mark.svg') }}" type="image/svg+xml">
    <link rel="stylesheet" href="{{ asset('css/site.css') }}">
</head>
<body style="display:grid;place-items:center;min-height:100vh;">
    <form method="post" action="{{ route('admin.login.submit') }}" style="background:#fff;border:1px solid var(--border);padding:1.5rem;border-radius:1rem;width:min(420px,92%);">
        @csrf
        <div style="text-align:center;margin-bottom:1rem;">
            <img src="{{ asset('images/jp-tours-logo.svg') }}" alt="{{ config('app.name') }}" width="200" height="38" class="logo-img" style="margin:0 auto;">
        </div>
        <h1 style="margin-top:0;font-size:1.25rem;text-align:center;">Admin Login</h1>
        @if ($errors->any())
            <div class="alert alert-error">{{ $errors->first() }}</div>
        @endif
        <div class="form-group" style="margin-bottom:0.8rem;">
            <label>Email</label>
            <input class="form-control" style="width:100%;" type="email" name="email" value="{{ old('email') }}" required>
        </div>
        <div class="form-group" style="margin-bottom:0.8rem;">
            <label>Password</label>
            <input class="form-control" style="width:100%;" type="password" name="password" required>
        </div>
        <label style="display:flex;gap:0.4rem;align-items:center;margin-bottom:1rem;">
            <input type="checkbox" name="remember"> Remember me
        </label>
        <button class="btn btn-primary" type="submit" style="width:100%;">Login</button>
    </form>
</body>
</html>