@extends('emails.layout')

@section('heading')
    New advance payment
@endsection

@section('content')
    <p>A customer completed an online advance payment.</p>
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="border:1px solid #e5e8ec;font-size:14px;">
        <tr><td style="padding:8px;background:#f8fafc;width:140px;"><strong>Receipt</strong></td><td style="padding:8px;">{{ $payment->receipt_number }}</td></tr>
        <tr><td style="padding:8px;background:#f8fafc;"><strong>Customer</strong></td><td style="padding:8px;">{{ $payment->user->name }} &lt;{{ $payment->user->email }}&gt;</td></tr>
        <tr><td style="padding:8px;background:#f8fafc;"><strong>Package</strong></td><td style="padding:8px;">{{ $payment->tourPackage->title }}</td></tr>
        <tr><td style="padding:8px;background:#f8fafc;"><strong>Advance</strong></td><td style="padding:8px;">₹{{ number_format((float) $payment->advance_amount, 2) }}</td></tr>
        <tr><td style="padding:8px;background:#f8fafc;"><strong>Est. total</strong></td><td style="padding:8px;">₹{{ number_format((float) $payment->estimated_total, 2) }}</td></tr>
        <tr><td style="padding:8px;background:#f8fafc;"><strong>Payment ID</strong></td><td style="padding:8px;">{{ $payment->gateway_payment_id }}</td></tr>
    </table>
@endsection