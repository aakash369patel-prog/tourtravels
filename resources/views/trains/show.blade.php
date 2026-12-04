@extends('layouts.app')

@section('title', 'Train '.$trainNo.' — '.config('app.name'))

@section('content')
    <section class="section section--train-hero">
        <div class="container">
            <p class="section-label"><a href="{{ route('trains.index', array_filter([
                'from_code' => $context['from_code'],
                'to_code' => $context['to_code'],
                'from_label' => $context['from_label'] ?? '',
                'to_label' => $context['to_label'] ?? '',
                'journey_date' => $context['journey_date'],
                'quota' => $quota,
            ])) }}" class="link-arrow">← Back to results</a></p>
            <h1>Train {{ $trainNo }}</h1>
            <p>{{ ($context['from_label'] ?? $context['from_code']).' → '.($context['to_label'] ?? $context['to_code']) }}
                · {{ \Carbon\Carbon::parse($context['journey_date'])->format('D, d M Y') }}
                · {{ $quota }} quota</p>
        </div>
    </section>

    @if ($apiError)
        <section class="section">
            <div class="container">
                <div class="alert alert-warning">{{ $apiError }}</div>
            </div>
        </section>
    @endif

    <section class="section section--alt">
        <div class="container train-detail-grid">
            <aside class="train-detail-booking">
                <h2>Book with {{ config('app.name') }}</h2>
                <p>We’ll confirm availability and assist with IRCTC / Tatkal booking on call.</p>
                <form class="booking-form booking-form--train" method="post" action="{{ route('bookings.store') }}">
                    @csrf
                    <input type="hidden" name="inquiry_type" value="train">
                    <input type="hidden" name="from_station" value="{{ trim(($context['from_label'] ?? '').' ('.$context['from_code'].')', ' ()') }}">
                    <input type="hidden" name="to_station" value="{{ trim(($context['to_label'] ?? '').' ('.$context['to_code'].')', ' ()') }}">
                    <input type="hidden" name="travel_date" value="{{ $context['journey_date'] }}">
                    <input type="hidden" name="message" value="Train {{ $trainNo }} · Quota {{ $quota }}">
                    <label class="booking-field">
                        <span class="booking-label">Class preference</span>
                        <select name="train_class" class="form-control">
                            <option value="">Any class</option>
                            @foreach ($classLabels as $code => $label)
                                <option value="{{ $label }}">{{ $label }}</option>
                            @endforeach
                        </select>
                    </label>
                    <label class="booking-field">
                        <span class="booking-label">Passengers</span>
                        <input type="number" name="travelers_count" class="form-control" min="1" max="50" value="1" required>
                    </label>
                    <label class="booking-field">
                        <span class="booking-label">Your name</span>
                        <input type="text" name="name" class="form-control" required>
                    </label>
                    <label class="booking-field">
                        <span class="booking-label">Phone</span>
                        <input type="text" name="phone" class="form-control" required>
                    </label>
                    <label class="booking-field booking-field--wide">
                        <span class="booking-label">Email</span>
                        <input type="email" name="email" class="form-control" required>
                    </label>
                    <div class="booking-form-action booking-form-action--wide">
                        <button type="submit" class="btn btn-primary">Request booking</button>
                    </div>
                </form>
            </aside>

            <div class="train-detail-data">
                <h2>Class availability</h2>
                <div class="train-availability-table-wrap">
                    <table class="train-availability-table">
                        <thead>
                            <tr>
                                <th>Class</th>
                                <th>Status</th>
                                <th>Fare (approx.)</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($availability as $classCode => $payload)
                                @php
                                    $status = data_get($payload, 'data.availabilityType')
                                        ?? data_get($payload, 'data.availability')
                                        ?? data_get($payload, 'error', '—');
                                    $fare = data_get($fares[$classCode] ?? [], 'data.totalFare')
                                        ?? data_get($fares[$classCode] ?? [], 'data.fare');
                                @endphp
                                <tr>
                                    <td>{{ $classLabels[$classCode] ?? $classCode }}</td>
                                    <td>{{ is_string($status) ? $status : json_encode($status) }}</td>
                                    <td>{{ $fare ? '₹'.number_format((float) $fare) : '—' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3">Availability will appear when the API returns data.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if ($schedule)
                    <details class="train-schedule-block">
                        <summary>Full route schedule</summary>
                        <pre class="train-json-preview">{{ json_encode($schedule['data'] ?? $schedule, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
                    </details>
                @endif

                @if ($liveStatus)
                    <details class="train-schedule-block">
                        <summary>Live running status</summary>
                        <pre class="train-json-preview">{{ json_encode($liveStatus['data'] ?? $liveStatus, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
                    </details>
                @endif
            </div>
        </div>
    </section>
@endsection