@extends('layouts.app')

@section('content')
    <section class="section">
        <div class="container" style="max-width:440px;">
            <h1>Create account</h1>
            <form method="post" action="{{ route('register.submit') }}" class="booking-panel" style="margin-top:1rem;">
                @csrf
                <div class="form-group">
                    <label>Name</label>
                    <input class="form-control" type="text" name="name" value="{{ old('name') }}" required>
                    @error('name') <div class="meta" style="color:#b91c1c;">{{ $message }}</div> @enderror
                </div>
                <div class="form-group">
                    <label>Email</label>
                    <input class="form-control" type="email" name="email" value="{{ old('email') }}" required>
                    @error('email') <div class="meta" style="color:#b91c1c;">{{ $message }}</div> @enderror
                </div>
                <div class="form-group">
                    <label>Phone (optional)</label>
                    <input class="form-control" type="text" name="phone" value="{{ old('phone') }}">
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <input class="form-control" type="password" name="password" required>
                </div>
                <div class="form-group">
                    <label>Confirm password</label>
                    <input class="form-control" type="password" name="password_confirmation" required>
                    @error('password') <div class="meta" style="color:#b91c1c;">{{ $message }}</div> @enderror
                </div>
                <button class="btn btn-primary" type="submit" style="width:100%;">Register</button>
            </form>
            <p class="meta" style="margin-top:1rem;">Already registered? <a href="{{ route('login') }}">Login</a></p>
        </div>
    </section>
@endsection