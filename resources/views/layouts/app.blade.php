<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @include('partials.seo-head', ['seo' => $seo ?? null])
    <link rel="icon" href="{{ asset('images/logo-mark.svg') }}" type="image/svg+xml">
    <link rel="apple-touch-icon" href="{{ asset('images/logo-mark.svg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,400;0,500;0,600;0,700;0,800;1,500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/site.css') }}">
</head>
<body data-stations-url="{{ route('trains.api.stations') }}">
    <header class="site-header">
        <div class="container header-inner">
            <a href="{{ route('home') }}" class="logo" aria-label="{{ config('app.name') }} — Home">
                <img src="{{ asset('images/jp-tours-logo.svg') }}" alt="{{ config('app.name') }}" width="220" height="41" class="logo-img">
            </a>
            <button type="button" class="nav-toggle" aria-label="Open menu" aria-expanded="false" aria-controls="site-nav">
                <span></span><span></span><span></span>
            </button>
            <nav class="nav" id="site-nav">
                <a href="{{ route('home') }}">Home</a>
                <a href="{{ route('packages.index') }}">Packages</a>
                <a href="{{ route('destinations.index') }}">Destinations</a>
                <a href="{{ route('trains.index') }}">Train Booking</a>
                @if (\App\Support\TransferSettings::enabled())
                    <a href="{{ route('transfers.index') }}">Transfers</a>
                @endif
                @if (\App\Support\TripWizardSettings::enabled())
                    <a href="{{ route('trip-wizard.index') }}">Build trip</a>
                @endif
                <a href="{{ route('packages.index', ['section' => 'honeymoon']) }}">Honeymoon</a>
                <a href="{{ route('packages.index', ['section' => 'family']) }}">Family</a>
                @php
                    $customerLoginEnabled = \App\Support\CustomerAccountSettings::enabled()
                        || \App\Support\PaymentSettings::isOperational();
                @endphp
                @if ($customerLoginEnabled)
                    @auth
                        @if (! auth()->user()->is_admin)
                            <a href="{{ route('account.dashboard') }}">My account</a>
                        @endif
                    @else
                        <a href="{{ route('login') }}">Login</a>
                        @if (\App\Support\CustomerAccountSettings::enabled())
                            <a href="{{ route('register') }}">Register</a>
                        @endif
                    @endauth
                @endif
                <a href="tel:{{ preg_replace('/\D/', '', $contactPhone ?? '+917876468424') }}" class="btn btn-primary">Call Now</a>
            </nav>
        </div>
    </header>

    <main>
        @if (session('success'))
            <div class="container" style="padding-top:1rem;">
                <div class="alert alert-success">{{ session('success') }}</div>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="site-footer">
        <div class="container footer-grid">
            <div>
                <h4>{{ config('app.name') }}</h4>
                <p>{{ $footerTagline ?? "Fully customized tour packages across India." }}</p>
            </div>
            <div>
                <h4>Contact</h4>
                <p>Tour Enquiry: {{ $contactPhone ?? '+91 7876468424' }}</p>
                <p>Hours: {{ $businessHours ?? '10 AM - 07 PM' }}</p>
            </div>
            <div>
                <h4>Offices</h4>
                <p>{{ $addressManali ?? 'Manali, Himachal Pradesh' }}</p>
                <p>{{ $addressDharamshala ?? 'Dharamshala, Himachal Pradesh' }}</p>
            </div>
        </div>
        <div class="container footer-bottom">
            &copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.
            @if (\App\Support\AgentPortalSettings::enabled())
                · <a href="{{ route('agent.login') }}" style="color:inherit;">Agent / B2B login</a>
            @endif
        </div>
    </footer>
    <script src="{{ asset('js/site.js') }}" defer></script>
    <script src="{{ asset('js/offer-countdown.js') }}" defer></script>
    <script src="{{ asset('js/train-booking.js') }}" defer></script>
    @stack('scripts')
</body>
</html>