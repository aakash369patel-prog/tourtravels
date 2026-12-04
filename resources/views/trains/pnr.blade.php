@extends('layouts.app')

@section('title', 'PNR Status — '.config('app.name'))

@section('content')
    <section class="section section--train-hero">
        <div class="container">
            <div class="section-head reveal is-visible">
                <div>
                    <p class="section-label">PNR enquiry</p>
                    <h1>Check PNR status</h1>
                    <p>Enter your 10-digit PNR number from your train ticket.</p>
                </div>
                <a href="{{ route('trains.index') }}" class="link-arrow">Search trains</a>
            </div>
            @if (! $apiConfigured)
                <div class="alert alert-warning">Add <code>RAPIDAPI_KEY</code> in your <code>.env</code> file.</div>
            @endif
            <form class="train-pnr-form reveal is-visible" method="get" action="{{ route('trains.pnr') }}">
                <label class="booking-field booking-field--wide">
                    <span class="booking-label">PNR number</span>
                    <input type="text" name="pnr" class="form-control" inputmode="numeric" pattern="\d{10}" maxlength="10" placeholder="10-digit PNR" value="{{ $pnr }}" required>
                </label>
                <button type="submit" class="btn btn-primary">Check status</button>
            </form>
        </div>
    </section>

    @if ($apiError)
        <section class="section">
            <div class="container">
                <div class="alert alert-warning">{{ $apiError }}</div>
            </div>
        </section>
    @endif

    @if ($result)
        <section class="section section--alt">
            <div class="container">
                <h2>PNR {{ $pnr }}</h2>
                <pre class="train-json-preview">{{ json_encode($result['data'] ?? $result, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
            </div>
        </section>
    @endif
@endsection