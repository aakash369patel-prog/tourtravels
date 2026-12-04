@php
    $initialBookingTab = (old('inquiry_type') === 'train' || session('open_booking_tab') === 'train') ? 'train' : 'tours';
@endphp
<section class="booking-widget" id="booking" aria-label="Book tours or trains" data-initial-tab="{{ $initialBookingTab }}">
    <div class="booking-widget-inner">
        <div class="booking-tabs" role="tablist" aria-label="Booking type">
            <button type="button" class="booking-tab @if ($initialBookingTab === 'tours') is-active @endif" role="tab" id="tab-tours" aria-selected="{{ $initialBookingTab === 'tours' ? 'true' : 'false' }}" aria-controls="panel-tours" data-booking-tab="tours">
                <span class="booking-tab-icon" aria-hidden="true">🗺️</span>
                Tour Packages
            </button>
            <button type="button" class="booking-tab @if ($initialBookingTab === 'train') is-active @endif" role="tab" id="tab-train" aria-selected="{{ $initialBookingTab === 'train' ? 'true' : 'false' }}" aria-controls="panel-train" data-booking-tab="train">
                <span class="booking-tab-icon" aria-hidden="true">🚆</span>
                Train Booking
            </button>
        </div>

        <div class="booking-panels">
            <div class="booking-panel @if ($initialBookingTab === 'tours') is-active @endif" role="tabpanel" id="panel-tours" aria-labelledby="tab-tours" data-booking-panel="tours" @if ($initialBookingTab !== 'tours') hidden @endif>
                <p class="booking-panel-lead">Find curated holiday packages across India.</p>
                <form class="booking-form booking-form--tours" method="get" action="{{ route('packages.index') }}">
                    <label class="booking-field">
                        <span class="booking-label">Search destination or package</span>
                        <input type="text" name="q" class="form-control" placeholder="e.g. Manali, Kerala, Golden Triangle" autocomplete="off">
                    </label>
                    <label class="booking-field">
                        <span class="booking-label">Category</span>
                        <select name="category" class="form-control">
                            <option value="">All destinations</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->slug }}">{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </label>
                    <label class="booking-field">
                        <span class="booking-label">Trip type</span>
                        <select name="section" class="form-control">
                            <option value="">Any</option>
                            <option value="honeymoon">Honeymoon</option>
                            <option value="family">Family</option>
                        </select>
                    </label>
                    <div class="booking-form-action">
                        <button type="submit" class="btn btn-primary">Search packages</button>
                    </div>
                </form>
            </div>

            <div class="booking-panel @if ($initialBookingTab === 'train') is-active @endif" role="tabpanel" id="panel-train" aria-labelledby="tab-train" data-booking-panel="train" @if ($initialBookingTab !== 'train') hidden @endif>
                <p class="booking-panel-lead">Search live IRCTC trains — availability, fare &amp; PNR (MakeMyTrip style).</p>
                @include('partials.train-search-form', [
                    'search' => [
                        'from_code' => old('from_code', ''),
                        'to_code' => old('to_code', ''),
                        'from_label' => old('from_label', ''),
                        'to_label' => old('to_label', ''),
                        'journey_date' => old('journey_date', old('travel_date', '')),
                        'quota' => old('quota', 'GN'),
                        'train_class' => old('train_class', ''),
                    ],
                    'quotas' => app(\App\Services\QrailApiService::class)->quotaOptions(),
                    'classOptions' => app(\App\Services\QrailApiService::class)->commonTravelClasses(),
                    'compact' => true,
                ])
                <p class="booking-panel-foot">
                    <a href="{{ route('trains.pnr') }}">Check PNR</a>
                    · Need help? <a href="{{ route('trains.index') }}">Full train booking</a>
                </p>
            </div>
        </div>
    </div>
</section>