@php
    use App\Support\CustomerAccountSettings;
    $label = CustomerAccountSettings::inquiryStatusLabel($status);
    $class = match ($status) {
        'booked' => 'inquiry-status--booked',
        'quoted' => 'inquiry-status--quoted',
        'contacted' => 'inquiry-status--contacted',
        'closed' => 'inquiry-status--closed',
        default => 'inquiry-status--new',
    };
@endphp
<span class="inquiry-status {{ $class }}">{{ $label }}</span>