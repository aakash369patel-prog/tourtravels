@extends('layouts.app')

@section('content')
    @if ($errors->has('wizard'))
        <div class="container" style="padding-top:1rem;">
            <div class="alert alert-error">{{ $errors->first('wizard') }}</div>
        </div>
    @endif
    @if (session('success'))
        <div class="container" style="padding-top:1rem;">
            <div class="alert alert-success">{{ session('success') }}</div>
        </div>
    @endif

    <section class="section section--train-hero">
        <div class="container">
            <p class="section-label">Custom holidays</p>
            <h1>Build your trip</h1>
            <p class="hero-lead" style="max-width:680px;">Hotel-focused itineraries for hill stations — pick destinations, nights, and hotel category. Get an instant estimate and send it to our Manali/Dharamshala team to finalize.</p>
        </div>
    </section>

    <section class="section">
        <div class="container" style="max-width:880px;">
            <div class="wizard-steps" data-wizard-steps>
                <span class="wizard-step is-active" data-step-indicator="1">1. Destinations</span>
                <span class="wizard-step" data-step-indicator="2">2. Hotel &amp; guests</span>
                <span class="wizard-step" data-step-indicator="3">3. Quote &amp; send</span>
            </div>

            <div class="booking-panel trip-wizard-panel" data-trip-wizard data-quote-url="{{ route('trip-wizard.quote') }}">
                <div data-wizard-panel="1">
                    <h2 style="margin-top:0;">Where do you want to stay?</h2>
                    <p class="meta">Add one or more stops (order = suggested route). Indicative hotel-only rates per room per night.</p>
                    <div data-wizard-stops></div>
                    <button type="button" class="btn btn-outline" data-add-stop>+ Add destination</button>
                    <div style="margin-top:1rem;display:flex;justify-content:flex-end;">
                        <button type="button" class="btn btn-primary" data-wizard-next>Next: hotel category</button>
                    </div>
                </div>

                <div data-wizard-panel="2" hidden>
                    <h2 style="margin-top:0;">Hotel category &amp; travelers</h2>
                    <div class="transfer-vehicle-grid" style="grid-template-columns:repeat(3,1fr);">
                        @foreach ($hotelStars as $star => $meta)
                            <label class="transfer-vehicle-card">
                                <input type="radio" name="hotel_star_ui" value="{{ $star }}" data-hotel-star @if ($star === 4) checked @endif>
                                <strong>{{ $meta['label'] }}</strong>
                                <span class="meta">{{ $meta['hint'] }}</span>
                            </label>
                        @endforeach
                    </div>
                    <div class="calc-grid" style="margin-top:1rem;">
                        <div class="form-group">
                            <label>Travelers</label>
                            <input class="form-control" type="number" min="1" max="20" value="2" data-travelers-count>
                            <p class="meta">Quoted per room (double occupancy).</p>
                        </div>
                        <div class="form-group">
                            <label>Preferred start date</label>
                            <input class="form-control" type="date" data-travel-date>
                        </div>
                    </div>
                    <div style="margin-top:1rem;display:flex;justify-content:space-between;">
                        <button type="button" class="btn btn-ghost" data-wizard-prev>Back</button>
                        <button type="button" class="btn btn-primary" data-wizard-quote>Get estimate</button>
                    </div>
                </div>

                <div data-wizard-panel="3" hidden>
                    <h2 style="margin-top:0;">Your estimated trip</h2>
                    <p class="calc-total" data-quote-total>₹—</p>
                    <ul class="transfer-fare-list" data-quote-lines></ul>
                    <p class="meta" data-quote-note></p>

                    <h3>Send to JP Tours</h3>
                    <form method="post" action="{{ route('bookings.store') }}" data-wizard-submit-form>
                        @csrf
                        <input type="hidden" name="inquiry_type" value="trip_wizard">
                        <input type="hidden" name="hotel_star" value="4" data-hotel-star-hidden>
                        <input type="hidden" name="travelers_count" value="2" data-travelers-hidden>
                        <input type="hidden" name="quoted_fare" value="" data-quoted-fare-hidden>
                        <input type="hidden" name="travel_date" value="" data-travel-date-hidden>
                        <div id="wizard-stops-hidden-container"></div>
                        <div class="form-group">
                            <label>Your name</label>
                            <input class="form-control" name="name" value="{{ old('name', auth()->user()?->name) }}" required>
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
                            <label>Special requests</label>
                            <textarea class="form-control" name="message" rows="3" placeholder="Honeymoon, cab between cities, meals plan…"></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary" style="width:100%;" disabled data-wizard-submit>Request custom quote</button>
                    </form>
                    <div style="margin-top:1rem;">
                        <button type="button" class="btn btn-ghost" data-wizard-prev>Back</button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <template id="wizard-stop-row-template">
        <div class="bulk-line-row wizard-stop-row" data-stop-row>
            <select class="form-control" data-stop-dest required>
                <option value="">Destination</option>
                @foreach ($destinations as $d)
                    <option value="{{ $d->id }}" data-default-nights="{{ $d->default_nights }}" data-min-nights="{{ $d->min_nights }}">{{ $d->name }} ({{ $d->region }})</option>
                @endforeach
            </select>
            <input class="form-control" type="number" min="1" max="30" value="2" data-stop-nights placeholder="Nights">
            <button type="button" class="btn btn-ghost" data-remove-stop>Remove</button>
        </div>
    </template>
@endsection

@push('scripts')
    <script src="{{ asset('js/trip-wizard.js') }}" defer></script>
@endpush