@extends('emails.layout')

@section('heading')
    Payment receipt
@endsection

@section('content')
    <p>Hi {{ $payment->user->name }},</p>
    <p>Thank you for your advance payment for <strong>{{ $payment->tourPackage->title }}</strong>.</p>
    <p><strong>Receipt #:</strong> {{ $payment->receipt_number }}<br>
    <strong>Paid on:</strong> {{ $payment->paid_at?->format('d M Y, h:i A') }}<br>
    <strong>Transaction ID:</strong> {{ $payment->gateway_payment_id }}</p>

    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="border:1px solid #e5e8ec;border-collapse:collapse;font-size:14px;margin:12px 0;">
        <tr style="background:#f8fafc;"><th style="padding:8px;text-align:left;">Description</th><th style="padding:8px;">Qty</th><th style="padding:8px;text-align:right;">Amount</th></tr>
        @foreach ($payment->line_items as $line)
            <tr>
                <td style="padding:8px;border-top:1px solid #e5e8ec;">{{ $line['label'] ?? '' }}</td>
                <td style="padding:8px;border-top:1px solid #e5e8ec;text-align:center;">{{ $line['qty'] ?? 1 }}</td>
                <td style="padding:8px;border-top:1px solid #e5e8ec;text-align:right;">₹{{ number_format((float) ($line['total'] ?? 0), 2) }}</td>
            </tr>
        @endforeach
        <tr><td colspan="2" style="padding:8px;border-top:1px solid #e5e8ec;text-align:right;"><strong>Estimated tour total</strong></td><td style="padding:8px;border-top:1px solid #e5e8ec;text-align:right;">₹{{ number_format((float) $payment->estimated_total, 2) }}</td></tr>
        <tr><td colspan="2" style="padding:8px;border-top:1px solid #e5e8ec;text-align:right;color:#0d9488;"><strong>Advance paid now</strong></td><td style="padding:8px;border-top:1px solid #e5e8ec;text-align:right;color:#0d9488;"><strong>₹{{ number_format((float) $payment->advance_amount, 2) }}</strong></td></tr>
        <tr><td colspan="2" style="padding:8px;border-top:1px solid #e5e8ec;text-align:right;">Balance due (approx.)</td><td style="padding:8px;border-top:1px solid #e5e8ec;text-align:right;">₹{{ number_format((float) $payment->balance_due, 2) }}</td></tr>
    </table>

    <p style="font-size:13px;color:#64748b;">Balance is indicative from your selected travelers and add-ons. Our team will confirm final quotation before departure.</p>
@endsection