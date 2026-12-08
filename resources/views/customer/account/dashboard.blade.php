@extends('layouts.app')

@section('content')
    <section class="section account-dashboard">
        <div class="container">
            <div class="section-head">
                <div>
                    <h1>My account</h1>
                    <p class="meta">Optional login — track enquiries, wishlist, and payments in one place.</p>
                </div>
                <form method="post" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-ghost">Logout</button>
                </form>
            </div>

            @if ($customerAccountsEnabled ?? true)
            <div id="profile" class="account-panel">
                <h2>Profile</h2>
                <form method="post" action="{{ route('account.profile.update') }}" class="account-profile-form">
                    @csrf
                    @method('PUT')
                    <div class="calc-grid">
                        <div class="form-group">
                            <label>Name</label>
                            <input class="form-control" name="name" value="{{ old('name', auth()->user()->name) }}" required>
                        </div>
                        <div class="form-group">
                            <label>Phone</label>
                            <input class="form-control" name="phone" value="{{ old('phone', auth()->user()->phone) }}">
                        </div>
                    </div>
                    <p class="meta">Email: {{ auth()->user()->email }} (used to link past enquiries)</p>
                    <details style="margin:0.75rem 0;">
                        <summary class="meta" style="cursor:pointer;">Change password</summary>
                        <div class="calc-grid" style="margin-top:0.5rem;">
                            <input class="form-control" type="password" name="password" placeholder="New password">
                            <input class="form-control" type="password" name="password_confirmation" placeholder="Confirm password">
                        </div>
                    </details>
                    <button type="submit" class="btn btn-primary">Save profile</button>
                </form>
            </div>
            @endif

            @if ($customerAccountsEnabled ?? true)
            <div id="enquiries" class="account-panel">
                <h2>My enquiries</h2>
                <p class="meta">Status updates from our team. Submit new requests anytime — login optional.</p>
                @forelse ($inquiries as $inquiry)
                    <article class="account-inquiry-row">
                        <div>
                            <strong>
                                @if ($inquiry->inquiry_type === 'trip_wizard')
                                    Custom trip: {{ $inquiry->from_station ?: 'Hotel plan' }}
                                @elseif ($inquiry->inquiry_type === 'train')
                                    Train: {{ $inquiry->from_station }} → {{ $inquiry->to_station }}
                                @elseif ($inquiry->inquiry_type === 'transfer')
                                    Transfer: {{ $inquiry->from_station }} → {{ $inquiry->to_station }}
                                @else
                                    {{ $inquiry->tourPackage?->title ?? 'Tour enquiry' }}
                                @endif
                            </strong>
                            <p class="meta">#{{ $inquiry->id }} · {{ $inquiry->created_at?->format('d M Y') }}
                                @if ($inquiry->travel_date) · Travel {{ $inquiry->travel_date->format('d M Y') }} @endif
                            </p>
                        </div>
                        <div style="display:flex;align-items:center;gap:0.5rem;flex-wrap:wrap;">
                            @include('partials.inquiry-status-badge', ['status' => $inquiry->status])
                            <a href="{{ route('account.inquiries.show', $inquiry) }}" class="btn btn-ghost" style="padding:0.35rem 0.65rem;">Details</a>
                        </div>
                    </article>
                @empty
                    <p class="meta">No enquiries linked yet. Book a tour or submit the homepage form — use the same email when registering to see history.</p>
                @endforelse
            </div>

            <div id="wishlist" class="account-panel">
                <h2>Wishlist</h2>
                @if ($wishlist->isEmpty())
                    <p class="meta">Save packages with the heart icon on any package page.</p>
                @else
                    <div class="package-grid">
                        @foreach ($wishlist as $package)
                            @include('partials.package-card', ['package' => $package])
                        @endforeach
                    </div>
                @endif
            </div>
            @endif

            <div id="payments" class="account-panel">
                <h2>Advance payments</h2>
                <table class="table account-table">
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
            </div>
        </div>
    </section>
@endsection