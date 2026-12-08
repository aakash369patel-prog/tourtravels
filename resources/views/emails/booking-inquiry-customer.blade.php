@extends('emails.layout')

@section('heading')
    Thank you for your enquiry
@endsection

@section('content')
    @php
        $phone = \App\Models\SiteSetting::getValue('tour_phone', '+91 7876468424');
        $hours = \App\Models\SiteSetting::getValue('business_hours', '10 AM - 07 PM');
        $isTrain = $inquiry->inquiry_type === 'train';
    @endphp

    <p style="margin:0 0 12px;">Hi {{ $inquiry->name }},</p>
    <p style="margin:0 0 16px;">
        We have received your {{ $isTrain ? 'train booking request' : 'tour enquiry' }} at <strong>{{ config('app.name') }}</strong>.
        Our travel team will call or email you shortly to confirm details and share the best quote.
    </p>

    <p style="margin:0 0 8px;font-size:14px;color:#64748b;">Your reference number</p>
    <p style="margin:0 0 20px;font-size:22px;font-weight:700;color:#0d9488;">#{{ $inquiry->id }}</p>

    @if ($inquiry->tourPackage)
        <p style="margin:0 0 16px;"><strong>Package:</strong> {{ $inquiry->tourPackage->title }}</p>
    @endif

    @if ($inquiry->travel_date)
        <p style="margin:0 0 16px;"><strong>Preferred travel date:</strong> {{ $inquiry->travel_date->format('d M Y') }}</p>
    @endif

    @if ($isTrain && $inquiry->from_station)
        <p style="margin:0 0 16px;"><strong>Route:</strong> {{ $inquiry->from_station }} → {{ $inquiry->to_station }}</p>
    @endif

    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#f0fdfa;border:1px solid #99f6e4;border-radius:8px;margin-top:8px;">
        <tr>
            <td style="padding:16px;font-size:14px;">
                <strong>Need help sooner?</strong><br>
                Call us at <a href="tel:{{ preg_replace('/\D/', '', $phone) }}" style="color:#0d9488;">{{ $phone }}</a><br>
                Office hours: {{ $hours }}
            </td>
        </tr>
    </table>
@endsection

@section('footer')
    {{ config('app.name') }} · This is an automated confirmation of your enquiry.
@endsection