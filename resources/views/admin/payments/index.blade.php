@extends('layouts.admin')

@section('title', 'Payments')

@section('content')
    <h1>Advance payments</h1>
    <table class="table">
        <thead>
            <tr>
                <th>Receipt</th>
                <th>Customer</th>
                <th>Package</th>
                <th>Advance</th>
                <th>Est. total</th>
                <th>Status</th>
                <th>Paid at</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($payments as $payment)
                <tr>
                    <td>{{ $payment->receipt_number }}</td>
                    <td>{{ $payment->user?->name }}<br><span class="meta">{{ $payment->user?->email }}</span></td>
                    <td>{{ $payment->tourPackage?->title }}</td>
                    <td>₹{{ number_format((float) $payment->advance_amount, 2) }}</td>
                    <td>₹{{ number_format((float) $payment->estimated_total, 2) }}</td>
                    <td>{{ ucfirst($payment->status) }}</td>
                    <td>{{ $payment->paid_at?->format('d M Y H:i') ?? '—' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
    {{ $payments->links() }}
@endsection