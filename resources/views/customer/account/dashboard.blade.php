@extends('layouts.app')

@section('content')
    <section class="section">
        <div class="container">
            <div class="section-head">
                <div>
                    <h1>My account</h1>
                    <p class="meta">Signed in as {{ auth()->user()->name }} ({{ auth()->user()->email }})</p>
                </div>
                <form method="post" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-ghost">Logout</button>
                </form>
            </div>

            <h2>Payment history</h2>
            <table class="table" style="width:100%;background:#fff;border:1px solid var(--border);border-radius:0.75rem;">
                <thead>
                    <tr>
                        <th>Receipt</th>
                        <th>Package</th>
                        <th>Advance</th>
                        <th>Status</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($payments as $payment)
                        <tr>
                            <td><a href="{{ route('account.receipt', $payment->receipt_number) }}">{{ $payment->receipt_number }}</a></td>
                            <td>{{ $payment->tourPackage?->title }}</td>
                            <td>₹{{ number_format((float) $payment->advance_amount, 2) }}</td>
                            <td>{{ ucfirst($payment->status) }}</td>
                            <td>{{ $payment->created_at?->format('d M Y') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5">No payments yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
            {{ $payments->links() }}
        </div>
    </section>
@endsection