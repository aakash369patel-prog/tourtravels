<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Agent') - {{ config('app.name') }}</title>
    <link rel="icon" href="{{ asset('images/logo-mark.svg') }}" type="image/svg+xml">
    <link rel="stylesheet" href="{{ asset('css/site.css') }}">
</head>
<body>
    <div class="admin-shell agent-shell">
        <aside class="admin-sidebar agent-sidebar">
            <a href="{{ route('home') }}" class="logo" style="margin-bottom:1rem;">
                <img src="{{ asset('images/jp-tours-logo-light.svg') }}" alt="{{ config('app.name') }}" width="200" height="38" class="logo-img" style="max-height:38px;">
            </a>
            <div style="font-weight:700;font-size:0.85rem;opacity:0.85;margin-bottom:0.35rem;">B2B Agent Portal</div>
            @auth
                <p style="font-size:0.8rem;opacity:0.75;margin:0 0 1rem;">{{ auth()->user()->agency_name ?: auth()->user()->name }}</p>
            @endauth
            <a href="{{ route('agent.dashboard') }}" class="{{ request()->routeIs('agent.dashboard') ? 'active' : '' }}">Dashboard</a>
            <a href="{{ route('agent.packages.index') }}" class="{{ request()->routeIs('agent.packages.*') ? 'active' : '' }}">Net rates</a>
            <a href="{{ route('agent.bulk.create') }}" class="{{ request()->routeIs('agent.bulk.*') ? 'active' : '' }}">Bulk enquiry</a>
            <a href="{{ route('home') }}">Public website</a>
            <form method="post" action="{{ route('agent.logout') }}" style="margin-top:1rem;">
                @csrf
                <button class="btn btn-outline" type="submit" style="width:100%;color:#fff;border-color:#fff;">Logout</button>
            </form>
        </aside>
        <main class="admin-main">
            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="alert alert-error">{{ session('error') }}</div>
            @endif
            @yield('content')
        </main>
    </div>
</body>
</html>