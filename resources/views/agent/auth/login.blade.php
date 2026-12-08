@extends('layouts.app')

@section('content')
    <section class="section">
        <div class="container" style="max-width:440px;">
            <h1>Agent login</h1>
            <p class="meta">B2B partners — net rates, commission tracking, and bulk enquiries for Manali, Dharamshala &amp; pan-India tours.</p>
            <form method="post" action="{{ route('agent.login.submit') }}" class="booking-panel" style="margin-top:1rem;">
                @csrf
                <div class="form-group">
                    <label>Email</label>
                    <input class="form-control" type="email" name="email" value="{{ old('email') }}" required autofocus>
                    @error('email') <div class="meta" style="color:#b91c1c;">{{ $message }}</div> @enderror
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <input class="form-control" type="password" name="password" required>
                </div>
                <label class="filter-check"><input type="checkbox" name="remember" value="1"> Remember me</label>
                <button class="btn btn-primary" type="submit" style="width:100%;margin-top:0.75rem;">Sign in</button>
            </form>
            <p class="meta" style="margin-top:1rem;">Need access? Contact {{ config('app.name') }} sales. Customer bookings use <a href="{{ route('login') }}">customer login</a>.</p>
        </div>
    </section>
@endsection