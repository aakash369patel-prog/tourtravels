@extends('layouts.app')

@section('content')
    <section class="section">
        <div class="container receipt-page">
            <h1>Payment receipt</h1>
            <p class="meta">Receipt <strong>{{ $payment->receipt_number }}</strong> · {{ ucfirst($payment->status) }}</p>

            <div class="booking-panel" style="max-width:720px;margin-top:1rem;">
                <p><strong>{{ $payment->tourPackage->title }}</strong></p>
                <p class="meta">Guest: {{ $payment->user->name }} · {{ $payment->user->email }}</p>
                @if ($payment->paid_at)
                    <p class="meta">Paid: {{ $payment->paid_at->format('d M Y, h:i A') }}</p>
                @endif

                <table class="table" style="width:100%;margin:1rem 0;">
                    <thead><tr><th>Item</th><th>Qty</th><th align="right">Amount</th></tr></thead>
                    <tbody>
                        @foreach ($payment->line_items as $line)
                            <tr>
                                <td>{{ $line['label'] }}</td>
                                <td>{{ $line['qty'] }}</td>
                                <td style="text-align:right;">₹{{ number_format((float) $line['total'], 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr><td colspan="2" style="text-align:right;">Estimated tour total</td><td style="text-align:right;">₹{{ number_format((float) $payment->estimated_total, 2) }}</td></tr>
                        <tr><td colspan="2" style="text-align:right;color:#0d9488;"><strong>Advance paid</strong></td><td style="text-align:right;color:#0d9488;"><strong>₹{{ number_format((float) $payment->advance_amount, 2) }}</strong></td></tr>
                        <tr><td colspan="2" style="text-align:right;">Balance due (approx.)</td><td style="text-align:right;">₹{{ number_format((float) $payment->balance_due, 2) }}</td></tr>
                    </tfoot>
                </table>

                @if ($payment->gateway_payment_id)
                    <p class="meta">Payment reference: {{ $payment->gateway_payment_id }}</p>
                @endif
                <a href="{{ route('account.dashboard') }}" class="btn btn-primary">Back to account</a>
            </div>
        </div>
    </section>
@endsection