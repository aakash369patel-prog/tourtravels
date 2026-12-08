@php
    use App\Support\TourTrainCombo;
    $trainSearchUrl = TourTrainCombo::buildSearchUrl($trainCombo);
@endphp
<section class="tour-train-combo" aria-labelledby="tour-train-combo-title">
    <div class="tour-train-combo-icon" aria-hidden="true">🚆</div>
    <div class="tour-train-combo-body">
        <p class="tour-train-combo-kicker">Tour + train combo</p>
        <h3 id="tour-train-combo-title">{{ $trainCombo['title'] }}</h3>
        <p class="meta">
            <strong>{{ $trainCombo['from_label'] }}</strong>
            ({{ $trainCombo['from_code'] }})
            →
            <strong>{{ $trainCombo['to_label'] }}</strong>
            ({{ $trainCombo['to_code'] }})
        </p>
        @if (! empty($trainCombo['transfer_note']))
            <p class="tour-train-combo-note">{{ $trainCombo['transfer_note'] }}</p>
        @endif
        <div class="tour-train-combo-actions">
            <a href="{{ $trainSearchUrl }}" class="btn btn-primary">Search trains for this tour</a>
            <a href="#package-enquiry" class="btn btn-ghost">Tour enquiry only</a>
        </div>
    </div>
</section>