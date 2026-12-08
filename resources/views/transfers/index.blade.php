@extends('layouts.app')

@section('content')
    @if (session('success'))
        <div class="container" style="padding-top:1rem;">
            <div class="alert alert-success">{{ session('success') }}</div>
        </div>
    @endif

    <section class="section section--train-hero">
        <div class="container">
            <p class="section-label">Hill stations &amp; airports</p>
            <h1>Cab, Innova &amp; Tempo transfers</h1>
            <p class="hero-lead" style="max-width:640px;">Instant indicative quotes for popular routes — Chandigarh/Delhi/Pathankot to Manali, Dharamshala, Shimla and more. Submit an enquiry to confirm availability.</p>
        </div>
    </section>

    <section class="section">
        <div class="container transfer-page">
            <div class="transfer-layout">
                <div class="transfer-quote-panel booking-panel" data-transfer-quote
                    data-quote-url="{{ route('transfers.quote') }}">
                    <h2 style="margin-top:0;">Get instant quote</h2>
                    <div class="form-group">
                        <label>Route</label>
                        <select class="form-control" data-transfer-route required>
                            <option value="">Select route</option>
                            @foreach ($routes as $r)
                                <option value="{{ $r->id }}" @selected($selectedRouteId === $r->id)
                                    data-from="{{ $r->from_place }}" data-to="{{ $r->to_place }}">
                                    {{ $r->routeLabel() }}
                                    @if ($r->is_airport_route) (Airport) @endif
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Trip</label>
                        <select class="form-control" data-transfer-trip>
                            <option value="one_way">One way</option>
                            <option value="round_trip">Round trip</option>
                        </select>
                    </div>
                    <div class="transfer-vehicle-grid" data-transfer-vehicles>
                        @foreach ($vehicleTypes as $key => $meta)
                            <label class="transfer-vehicle-card">
                                <input type="radio" name="vehicle_ui" value="{{ $key }}" data-transfer-vehicle @if ($loop->first) checked @endif>
                                <span class="transfer-vehicle-icon">{{ $meta['icon'] }}</span>
                                <strong>{{ $meta['label'] }}</strong>
                                <span class="meta">{{ $meta['seats'] }} pax</span>
                            </label>
                        @endforeach
                    </div>
                    <p class="calc-total transfer-quote-amount" data-transfer-amount>₹—</p>
                    <p class="meta" data-transfer-quote-msg>Select route and vehicle for a quote.</p>

                    <h3>Book / enquire</h3>
                    <form method="post" action="{{ route('bookings.store') }}" data-transfer-enquiry-form>
                        @csrf
                        <input type="hidden" name="inquiry_type" value="transfer">
                        <input type="hidden" name="transfer_route_id" value="" data-transfer-route-id>
                        <input type="hidden" name="vehicle_type" value="" data-transfer-vehicle-hidden>
                        <input type="hidden" name="transfer_trip_type" value="one_way" data-transfer-trip-hidden>
                        <input type="hidden" name="quoted_fare" value="" data-transfer-quoted-fare>
                        <input type="hidden" name="travelers_count" value="2" data-transfer-pax>
                        <div class="form-group">
                            <label>Pickup date</label>
                            <input class="form-control" type="date" name="travel_date" required>
                        </div>
                        <div class="calc-grid">
                            <div class="form-group">
                                <label>Passengers</label>
                                <input class="form-control" type="number" min="1" max="20" value="2" data-transfer-pax-input>
                            </div>
                            <div class="form-group">
                                <label>Your name</label>
                                <input class="form-control" name="name" value="{{ old('name', auth()->user()?->name) }}" required>
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Email</label>
                            <input class="form-control" type="email" name="email" value="{{ old('email', auth()->user()?->email) }}" required>
                        </div>
                        <div class="form-group">
                            <label>Phone</label>
                            <input class="form-control" name="phone" value="{{ old('phone', auth()->user()?->phone) }}" required>
                        </div>
                        <div class="form-group">
                            <label>Pickup / flight details (optional)</label>
                            <textarea class="form-control" name="message" rows="3" placeholder="Flight number, hotel name, special requests"></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary" style="width:100%;" data-transfer-submit disabled>Request transfer</button>
                    </form>
                </div>

                <div class="transfer-routes-list">
                    <h2>Popular routes</h2>
                    @if ($regions->isNotEmpty())
                        <p class="meta">Regions: {{ $regions->join(' · ') }}</p>
                    @endif
                    <div class="transfer-route-cards">
                        @foreach ($routes as $r)
                            <article class="transfer-route-card">
                                <h3>{{ $r->routeLabel() }}</h3>
                                @if ($r->duration_hint || $r->distance_km)
                                    <p class="meta">
                                        @if ($r->distance_km) {{ $r->distance_km }} km @endif
                                        @if ($r->duration_hint) · {{ $r->duration_hint }} @endif
                                    </p>
                                @endif
                                @if ($r->is_airport_route)
                                    <span class="badge badge-combo">Airport transfer</span>
                                @endif
                                <ul class="transfer-fare-list">
                                    @foreach ($r->fares as $fare)
                                        <li>
                                            {{ $vehicleTypes[$fare->vehicle_type]['label'] ?? $fare->vehicle_type }}:
                                            ₹{{ number_format((float) $fare->price_one_way, 0) }}
                                            @if ($fare->price_round_trip)
                                                <span class="meta">· RT ₹{{ number_format((float) $fare->price_round_trip, 0) }}</span>
                                            @endif
                                        </li>
                                    @endforeach
                                </ul>
                                <button type="button" class="btn btn-outline" style="margin-top:0.5rem;" data-pick-route="{{ $r->id }}">Quote this route</button>
                            </article>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
    <script src="{{ asset('js/transfer-quote.js') }}" defer></script>
@endpush