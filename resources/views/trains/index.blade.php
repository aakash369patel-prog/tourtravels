@extends('layouts.app')

@section('title', 'Train Booking — '.config('app.name'))

@section('content')
    <section class="section section--train-hero">
        <div class="container">
            <div class="section-head reveal is-visible">
                <div>
                    <p class="section-label">Live railway data</p>
                    <h1>Book train tickets</h1>
                    <p>Search trains between stations — powered by Qrail.</p>
                </div>
                <a href="{{ route('trains.pnr') }}" class="link-arrow">Check PNR status</a>
            </div>
            @if (! $apiConfigured)
                <div class="alert alert-warning">Add <code>QRAIL_API_KEY</code> in your <code>.env</code> file to enable train search.</div>
            @endif
            @if ($linkedPackage && $trainCombo)
                <div class="tour-train-combo tour-train-combo--inline reveal is-visible">
                    <div class="tour-train-combo-body">
                        <p class="tour-train-combo-kicker">Combo booking</p>
                        <h2 style="margin:0;font-size:1.15rem;">Train for: {{ $linkedPackage->title }}</h2>
                        <p class="meta" style="margin:0.35rem 0 0;">{{ $trainCombo['title'] }} — choose a journey date below, then search.</p>
                        <a href="{{ route('packages.show', $linkedPackage->slug) }}" class="link-arrow" style="margin-top:0.5rem;display:inline-block;">Back to tour package</a>
                    </div>
                </div>
            @endif
            <div class="train-search-card reveal is-visible">
                @include('partials.train-search-form', [
                    'search' => $search,
                    'quotas' => $quotas,
                    'classOptions' => $classOptions,
                ])
            </div>
        </div>
    </section>

    @if ($apiError)
        <section class="section">
            <div class="container">
                <div class="alert alert-warning">{{ $apiError }}</div>
            </div>
        </section>
    @endif

    @if ($search['from_code'] && $search['to_code'] && $search['journey_date'] && ! $apiError)
        <section class="section section--alt">
            <div class="container">
                <div class="section-head reveal is-visible">
                    <div>
                        <h2>{{ $search['from_label'] ?: $search['from_code'] }} → {{ $search['to_label'] ?: $search['to_code'] }}</h2>
                        <p>{{ \Carbon\Carbon::parse($search['journey_date'])->format('D, d M Y') }} · Quota: {{ $quotas[$search['quota']] ?? $search['quota'] }}</p>
                    </div>
                </div>

                @if ($trains === [])
                    <div class="train-empty-state">
                        <p>No trains found for this route and date. Try another date or nearby stations.</p>
                    </div>
                @else
                    <div class="train-results-list" aria-label="Available trains">
                        @foreach ($trains as $train)
                            @if ($train['train_number'] === '')
                                @continue
                            @endif
                            <article class="train-result-card">
                                <div class="train-result-main">
                                    <h3 class="train-result-name">
                                        <span class="train-result-number">{{ $train['train_number'] }}</span>
                                        {{ $train['train_name'] }}
                                    </h3>
                                    @if ($train['train_type'] !== '')
                                        <span class="train-result-type">{{ $train['train_type'] }}</span>
                                    @endif
                                </div>
                                <div class="train-result-timing">
                                    <div>
                                        <strong>{{ $train['from_time'] ?: '—' }}</strong>
                                        <span>{{ $search['from_code'] }}</span>
                                    </div>
                                    <div class="train-result-duration">
                                        <span class="train-duration-line" aria-hidden="true"></span>
                                        <span>{{ $train['duration'] ?: '—' }}</span>
                                    </div>
                                    <div>
                                        <strong>{{ $train['to_time'] ?: '—' }}</strong>
                                        <span>{{ $search['to_code'] }}</span>
                                    </div>
                                </div>
                                @if (! empty($train['classes']))
                                    <div class="train-result-classes">
                                        @foreach ($train['classes'] as $classCode)
                                            <span class="train-class-chip">{{ $classCode }}</span>
                                        @endforeach
                                    </div>
                                @endif
                                <a class="btn btn-primary btn-sm" href="{{ route('trains.show', ['trainNo' => $train['train_number']] + array_filter([
                                    'from_code' => $search['from_code'],
                                    'to_code' => $search['to_code'],
                                    'from_label' => $search['from_label'],
                                    'to_label' => $search['to_label'],
                                    'journey_date' => $search['journey_date'],
                                    'quota' => $search['quota'],
                                ])) }}">Check seats &amp; fare</a>
                            </article>
                        @endforeach
                    </div>
                @endif
            </div>
        </section>
    @endif
@endsection