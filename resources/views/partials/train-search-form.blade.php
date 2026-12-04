@php
    $search = $search ?? [
        'from_code' => '',
        'to_code' => '',
        'from_label' => '',
        'to_label' => '',
        'journey_date' => '',
        'quota' => 'GN',
        'train_class' => '',
    ];
    $quotas = $quotas ?? ['GN' => 'General', 'TQ' => 'Tatkal', 'PT' => 'Premium Tatkal', 'LD' => 'Ladies'];
    $classOptions = $classOptions ?? ['' => 'All classes', 'SL' => 'Sleeper (SL)', '3A' => 'AC 3 Tier', '2A' => 'AC 2 Tier', '1A' => 'AC First', 'CC' => 'Chair Car'];
    $compact = $compact ?? false;
@endphp
<form class="train-search-form @if ($compact) train-search-form--compact @endif" method="get" action="{{ route('trains.index') }}" data-train-search-form>
    <div class="train-search-form__stations">
        <div class="booking-field train-station-field">
            <span class="booking-label">From</span>
            <input type="text" name="from_label" class="form-control" placeholder="City or station" value="{{ $search['from_label'] }}" autocomplete="off" data-station-input data-station-role="from" required>
            <input type="hidden" name="from_code" value="{{ $search['from_code'] }}" data-station-code="from">
            @error('from_code') <span class="booking-field-error">{{ $message }}</span> @enderror
        </div>
        <a href="#" class="train-swap-stations" data-train-swap aria-label="Swap stations" title="Swap">⇄</a>
        <div class="booking-field train-station-field">
            <span class="booking-label">To</span>
            <input type="text" name="to_label" class="form-control" placeholder="City or station" value="{{ $search['to_label'] }}" autocomplete="off" data-station-input data-station-role="to" required>
            <input type="hidden" name="to_code" value="{{ $search['to_code'] }}" data-station-code="to">
            @error('to_code') <span class="booking-field-error">{{ $message }}</span> @enderror
        </div>
    </div>
    <div class="train-search-form__meta">
        <label class="booking-field">
            <span class="booking-label">Journey date</span>
            <input type="date" name="journey_date" class="form-control" value="{{ $search['journey_date'] ?: old('travel_date') }}" min="{{ date('Y-m-d') }}" required>
        </label>
        <label class="booking-field">
            <span class="booking-label">Quota</span>
            <select name="quota" class="form-control">
                @foreach ($quotas as $code => $label)
                    <option value="{{ $code }}" @selected(($search['quota'] ?? 'GN') === $code)>{{ $label }}</option>
                @endforeach
            </select>
        </label>
        <label class="booking-field">
            <span class="booking-label">Class</span>
            <select name="train_class" class="form-control">
                <option value="">All classes</option>
                @foreach (collect($classOptions)->except('') as $code => $label)
                    <option value="{{ $code }}" @selected(($search['train_class'] ?? '') === $code)>{{ $label }}</option>
                @endforeach
            </select>
        </label>
    </div>
    <div class="train-search-form__submit">
        <button type="submit" class="btn btn-primary btn-search-trains">Search trains</button>
    </div>
</form>