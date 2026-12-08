@extends('emails.layout')

@section('heading')
    New {{ $inquiry->inquiry_type === 'train' ? 'train' : 'tour' }} enquiry
@endsection

@section('content')
    @php
        $adminUrl = url('/admin/inquiries');
        $typeLabel = $inquiry->inquiry_type === 'train' ? 'Train booking request' : 'Tour package enquiry';
    @endphp
    <p style="margin:0 0 16px;">You have a new <strong>{{ $typeLabel }}</strong> (reference <strong>#{{ $inquiry->id }}</strong>).
        @if ($inquiry->channel === 'agent')
            <br><strong style="color:#0d9488;">Submitted via B2B agent portal</strong>
            @if ($inquiry->agent)
                — {{ $inquiry->agent->agency_name }} ({{ $inquiry->agent->agent_code }})
            @endif
            @if ($inquiry->estimated_net_total)
                <br>Est. retail ₹{{ number_format((float) $inquiry->estimated_retail_total, 0) }} · net ₹{{ number_format((float) $inquiry->estimated_net_total, 0) }} · agent commission ₹{{ number_format((float) $inquiry->estimated_commission, 0) }}
            @endif
        @endif
    </p>

    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="border:1px solid #e5e8ec;border-radius:8px;font-size:14px;">
        <tr><td style="padding:10px 14px;border-bottom:1px solid #e5e8ec;background:#f8fafc;width:140px;"><strong>Guest</strong></td><td style="padding:10px 14px;border-bottom:1px solid #e5e8ec;">{{ $inquiry->name }}</td></tr>
        <tr><td style="padding:10px 14px;border-bottom:1px solid #e5e8ec;background:#f8fafc;"><strong>Phone</strong></td><td style="padding:10px 14px;border-bottom:1px solid #e5e8ec;"><a href="tel:{{ preg_replace('/\D/', '', $inquiry->phone) }}">{{ $inquiry->phone }}</a></td></tr>
        <tr><td style="padding:10px 14px;border-bottom:1px solid #e5e8ec;background:#f8fafc;"><strong>Email</strong></td><td style="padding:10px 14px;border-bottom:1px solid #e5e8ec;"><a href="mailto:{{ $inquiry->email }}">{{ $inquiry->email }}</a></td></tr>
        <tr><td style="padding:10px 14px;border-bottom:1px solid #e5e8ec;background:#f8fafc;"><strong>Travelers</strong></td><td style="padding:10px 14px;border-bottom:1px solid #e5e8ec;">{{ $inquiry->travelers_count }}</td></tr>
        @if ($inquiry->travel_date)
            <tr><td style="padding:10px 14px;border-bottom:1px solid #e5e8ec;background:#f8fafc;"><strong>Travel date</strong></td><td style="padding:10px 14px;border-bottom:1px solid #e5e8ec;">{{ $inquiry->travel_date->format('d M Y') }}</td></tr>
        @endif
        @if ($inquiry->tourPackage)
            <tr><td style="padding:10px 14px;border-bottom:1px solid #e5e8ec;background:#f8fafc;"><strong>Package</strong></td><td style="padding:10px 14px;border-bottom:1px solid #e5e8ec;">{{ $inquiry->tourPackage->title }}</td></tr>
        @endif
        @if ($inquiry->inquiry_type === 'train')
            <tr><td style="padding:10px 14px;border-bottom:1px solid #e5e8ec;background:#f8fafc;"><strong>Route</strong></td><td style="padding:10px 14px;border-bottom:1px solid #e5e8ec;">{{ $inquiry->from_station }} → {{ $inquiry->to_station }}</td></tr>
            @if ($inquiry->train_class)
                <tr><td style="padding:10px 14px;border-bottom:1px solid #e5e8ec;background:#f8fafc;"><strong>Class</strong></td><td style="padding:10px 14px;border-bottom:1px solid #e5e8ec;">{{ $inquiry->train_class }}</td></tr>
            @endif
        @endif
        @if ($inquiry->message)
            <tr><td style="padding:10px 14px;background:#f8fafc;vertical-align:top;"><strong>Message</strong></td><td style="padding:10px 14px;">{{ $inquiry->message }}</td></tr>
        @endif
    </table>

    <p style="margin:20px 0 0;">
        <a href="{{ $adminUrl }}" style="display:inline-block;background:#0d9488;color:#fff;text-decoration:none;padding:10px 18px;border-radius:8px;font-weight:600;">Open admin inquiries</a>
    </p>
@endsection