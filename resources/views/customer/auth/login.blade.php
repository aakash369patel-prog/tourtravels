@extends('layouts.app')

@section('content')
    <section class="section">
        <div class="container" style="max-width:440px;">
            <h1>Customer login</h1>
            <p class="meta">Sign in to pay package advance online (when enabled).</p>
            <form method="post" action="{{ route('login.submit') }}" class="booking-panel" style="margin-top:1rem;">
                @csrf
                @if ($redirect)
                    <input type="hidden" name="redirect" value="{{ $redirect }}">
                @endif
                <div class="form-group">
                    <label>Email</label>
                    <input class="form-control" type="email" name="email" value="{{ old('email') }}" required>
                    @error('email') <div class="meta" style="color:#b91c1c;">{{ $message }}</div> @enderror
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <input class="form-control" type="password" name="password" required>
                </div>
                <label style="display:flex;gap:0.4rem;margin-bottom:0.75rem;"><input type="checkbox" name="remember"> Remember me</label>
                <button class="btn btn-primary" type="submit" style="width:100%;">Login</button>
            </form>
            <p class="meta" style="margin-top:1rem;">No account? <a href="{{ route('register') }}">Register</a></p>
        </div>
    </section>
@endsection