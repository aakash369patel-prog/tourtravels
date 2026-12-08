@extends('layouts.admin')

@section('title', 'Site Settings')

@section('content')
    <h1>Site Settings</h1>
    <form method="post" enctype="multipart/form-data" action="{{ route('admin.settings.update') }}" style="display:grid;gap:1rem;max-width:900px;">
        @csrf
        @method('PUT')

        <div style="background:#fff;border:1px solid var(--border);padding:1rem;border-radius:0.75rem;display:grid;gap:0.75rem;">
            <h2 style="margin:0;">Contact & Branding</h2>
            @foreach ($settings as $key => $value)
                <div>
                    <label>{{ str_replace('_', ' ', ucfirst($key)) }}</label>
                    @if ($key === 'payments_enabled')
                        <select class="form-control" style="width:100%;max-width:240px;" name="settings[{{ $key }}]">
                            <option value="" @selected($value === '' || $value === null)>Use .env default</option>
                            <option value="1" @selected($value === '1')>Enabled</option>
                            <option value="0" @selected($value === '0')>Disabled</option>
                        </select>
                        <p style="margin:0.35rem 0 0;font-size:0.85rem;color:#64748b;">Customer login required. Needs Razorpay keys when enabled.</p>
                    @elseif ($key === 'trip_wizard_enabled')
                        <select class="form-control" style="width:100%;max-width:240px;" name="settings[{{ $key }}]">
                            <option value="" @selected($value === '' || $value === null)>Use .env default</option>
                            <option value="1" @selected($value === '1')>Enabled</option>
                            <option value="0" @selected($value === '0')>Disabled</option>
                        </select>
                        <p style="margin:0.35rem 0 0;font-size:0.85rem;color:#64748b;">Hotel-only trip builder at <code>/build-your-trip</code>. Rates under Admin → Trip wizard.</p>
                    @elseif ($key === 'transfers_enabled')
                        <select class="form-control" style="width:100%;max-width:240px;" name="settings[{{ $key }}]">
                            <option value="" @selected($value === '' || $value === null)>Use .env default</option>
                            <option value="1" @selected($value === '1')>Enabled</option>
                            <option value="0" @selected($value === '0')>Disabled</option>
                        </select>
                        <p style="margin:0.35rem 0 0;font-size:0.85rem;color:#64748b;">Cab/tempo/airport transfers at <code>/transfers</code>. Manage routes under Admin → Transfers.</p>
                    @elseif ($key === 'agent_portal_enabled')
                        <select class="form-control" style="width:100%;max-width:240px;" name="settings[{{ $key }}]">
                            <option value="" @selected($value === '' || $value === null)>Use .env default</option>
                            <option value="1" @selected($value === '1')>Enabled</option>
                            <option value="0" @selected($value === '0')>Disabled</option>
                        </select>
                        <p style="margin:0.35rem 0 0;font-size:0.85rem;color:#64748b;">Separate login for travel agents at <code>/agent/login</code>. Manage accounts under B2B Agents.</p>
                    @elseif ($key === 'coupons_enabled')
                        <select class="form-control" style="width:100%;max-width:240px;" name="settings[{{ $key }}]">
                            <option value="" @selected($value === '' || $value === null)>Use .env default</option>
                            <option value="1" @selected($value === '1')>Enabled</option>
                            <option value="0" @selected($value === '0')>Disabled</option>
                        </select>
                        <p style="margin:0.35rem 0 0;font-size:0.85rem;color:#64748b;">Promo codes on package pages; manage codes under Admin → Coupons.</p>
                    @elseif ($key === 'customer_accounts_enabled')
                        <select class="form-control" style="width:100%;max-width:240px;" name="settings[{{ $key }}]">
                            <option value="" @selected($value === '' || $value === null)>Use .env default</option>
                            <option value="1" @selected($value === '1')>Enabled</option>
                            <option value="0" @selected($value === '0')>Disabled</option>
                        </select>
                        <p style="margin:0.35rem 0 0;font-size:0.85rem;color:#64748b;">Optional customer login for enquiry history, wishlist, and profile. Login/register routes stay available when online payments are enabled.</p>
                    @elseif ($key === 'booking_notify_email')
                        <input class="form-control" style="width:100%;" name="settings[{{ $key }}]" value="{{ $value }}" placeholder="sales@yourcompany.com, manager@yourcompany.com">
                        <p style="margin:0.35rem 0 0;font-size:0.85rem;color:#64748b;">Comma-separated inboxes for new tour &amp; train enquiry emails. Leave empty to use <code>BOOKING_NOTIFY_ADMIN_EMAILS</code> in .env or the admin user email.</p>
                    @else
                        <input class="form-control" style="width:100%;" name="settings[{{ $key }}]" value="{{ $value }}">
                    @endif
                </div>
            @endforeach
        </div>

        <div style="background:#fff;border:1px solid var(--border);padding:1rem;border-radius:0.75rem;">
            <h2 style="margin:0 0 0.75rem;">Homepage Banners</h2>
            @foreach ($banners as $banner)
                <div style="border:1px solid var(--border);padding:0.75rem;border-radius:0.5rem;margin-bottom:0.75rem;">
                    <input class="form-control" name="banners[{{ $banner->id }}][title]" value="{{ $banner->title }}" placeholder="Banner title">
                    <div style="display:grid;gap:0.5rem;margin-top:0.5rem;">
                        <input class="form-control" name="banners[{{ $banner->id }}][subtitle]" value="{{ $banner->subtitle }}" placeholder="Subtitle">
                        <input class="form-control" name="banners[{{ $banner->id }}][badge_text]" value="{{ $banner->badge_text }}" placeholder="Badge">
                        <input class="form-control" name="banners[{{ $banner->id }}][link_url]" value="{{ $banner->link_url }}" placeholder="Link URL">
                        <label style="margin-top:0.35rem;">Linked promo (flash sale)</label>
                        <select class="form-control" name="banners[{{ $banner->id }}][coupon_id]">
                            <option value="">— None —</option>
                            @foreach ($activeCoupons ?? [] as $c)
                                <option value="{{ $c->id }}" @selected((string) $banner->coupon_id === (string) $c->id)>{{ $c->code }} — {{ $c->title }}</option>
                            @endforeach
                        </select>
                        <input class="form-control" type="number" name="banners[{{ $banner->id }}][sort_order]" value="{{ $banner->sort_order }}">
                        <label><input type="checkbox" name="banners[{{ $banner->id }}][is_active]" @checked($banner->is_active)> Active</label>
                        <input type="file" name="banner_images[{{ $banner->id }}]" accept="image/*">
                    </div>
                </div>
            @endforeach

            <h3>Add Banner</h3>
            <input class="form-control" name="new_banner_title" placeholder="Banner title">
            <input class="form-control" name="new_banner_subtitle" placeholder="Subtitle">
            <input class="form-control" name="new_banner_badge" placeholder="Badge text">
            <input class="form-control" name="new_banner_link" placeholder="Link URL">
            <input class="form-control" type="number" name="new_banner_sort" value="0">
            <input type="file" name="new_banner_image" accept="image/*">
        </div>

        <button class="btn btn-primary" type="submit">Save Settings</button>
    </form>
@endsection