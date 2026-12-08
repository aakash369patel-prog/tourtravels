@extends('layouts.agent')

@section('title', 'Bulk enquiry')

@section('content')
    <h1>Bulk enquiry</h1>
    <p class="meta">One client, multiple packages — each line becomes an enquiry with net rate and commission estimates for your dashboard.</p>

    <form method="post" action="{{ route('agent.bulk.store') }}" class="booking-panel" style="margin-top:1rem;max-width:920px;">
        @csrf
        <h2 style="margin-top:0;">Client details</h2>
        <div class="calc-grid">
            <div class="form-group">
                <label>Guest name</label>
                <input class="form-control" name="client_name" value="{{ old('client_name') }}" required>
            </div>
            <div class="form-group">
                <label>Email</label>
                <input class="form-control" type="email" name="client_email" value="{{ old('client_email') }}" required>
            </div>
            <div class="form-group">
                <label>Phone</label>
                <input class="form-control" name="client_phone" value="{{ old('client_phone') }}" required>
            </div>
        </div>

        <h2>Package lines</h2>
        <div id="bulk-lines" data-bulk-lines>
            @php $oldLines = old('lines', [['tour_package_id' => '', 'adults' => 2, 'children' => 0, 'travel_date' => '']]); @endphp
            @foreach ($oldLines as $i => $line)
                <div class="bulk-line-row" data-bulk-line>
                    <select class="form-control" name="lines[{{ $i }}][tour_package_id]" required>
                        <option value="">Select package</option>
                        @foreach ($packages as $pkg)
                            <option value="{{ $pkg->id }}" @selected((string) ($line['tour_package_id'] ?? '') === (string) $pkg->id)>{{ $pkg->title }} @if ($pkg->departure_city)(ex-{{ $pkg->departure_city }})@endif</option>
                        @endforeach
                    </select>
                    <input class="form-control" type="number" name="lines[{{ $i }}][adults]" min="1" max="20" value="{{ $line['adults'] ?? 2 }}" placeholder="Adults">
                    <input class="form-control" type="number" name="lines[{{ $i }}][children]" min="0" max="20" value="{{ $line['children'] ?? 0 }}" placeholder="Children">
                    <input class="form-control" type="date" name="lines[{{ $i }}][travel_date]" value="{{ $line['travel_date'] ?? '' }}">
                    <button type="button" class="btn btn-ghost" data-remove-line @if ($loop->first && count($oldLines) === 1) hidden @endif>Remove</button>
                </div>
            @endforeach
        </div>
        <button type="button" class="btn btn-outline" data-add-line style="margin:0.5rem 0 1rem;">+ Add package line</button>

        <div class="form-group">
            <label>Notes for JP Tours team</label>
            <textarea class="form-control" name="notes" rows="3">{{ old('notes') }}</textarea>
        </div>

        <button type="submit" class="btn btn-primary">Submit bulk enquiry</button>
    </form>

    <template id="bulk-line-template">
        <div class="bulk-line-row" data-bulk-line>
            <select class="form-control" name="lines[__INDEX__][tour_package_id]" required>
                <option value="">Select package</option>
                @foreach ($packages as $pkg)
                    <option value="{{ $pkg->id }}">{{ $pkg->title }}</option>
                @endforeach
            </select>
            <input class="form-control" type="number" name="lines[__INDEX__][adults]" min="1" max="20" value="2" placeholder="Adults">
            <input class="form-control" type="number" name="lines[__INDEX__][children]" min="0" max="20" value="0" placeholder="Children">
            <input class="form-control" type="date" name="lines[__INDEX__][travel_date]">
            <button type="button" class="btn btn-ghost" data-remove-line>Remove</button>
        </div>
    </template>

    <script>
        (function () {
            var container = document.querySelector('[data-bulk-lines]');
            var tpl = document.getElementById('bulk-line-template');
            var addBtn = document.querySelector('[data-add-line]');
            if (!container || !tpl || !addBtn) return;

            function reindex() {
                container.querySelectorAll('[data-bulk-line]').forEach(function (row, idx) {
                    row.querySelectorAll('[name]').forEach(function (el) {
                        el.name = el.name.replace(/lines\[\d+\]/, 'lines[' + idx + ']');
                    });
                    var removeBtn = row.querySelector('[data-remove-line]');
                    if (removeBtn) {
                        removeBtn.hidden = idx === 0 && container.querySelectorAll('[data-bulk-line]').length === 1;
                    }
                });
            }

            addBtn.addEventListener('click', function () {
                var index = container.querySelectorAll('[data-bulk-line]').length;
                var html = tpl.innerHTML.replace(/__INDEX__/g, String(index));
                container.insertAdjacentHTML('beforeend', html);
                reindex();
            });

            container.addEventListener('click', function (e) {
                if (e.target.matches('[data-remove-line]')) {
                    e.target.closest('[data-bulk-line]').remove();
                    reindex();
                }
            });
        })();
    </script>
@endsection