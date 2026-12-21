@props(['placeholder' => 'Cari...', 'statuses' => null])

{{-- Blade Component: form Search + Filter (GET) --}}
<form method="GET" class="form-inline mb-3">
    <input type="text" name="search" value="{{ request('search') }}" class="form-control form-control-sm mr-2" placeholder="{{ $placeholder }}">
    @if($statuses)
        <select name="status" class="form-control form-control-sm mr-2">
            <option value="">Semua Status</option>
            @foreach($statuses as $st)
                <option value="{{ $st }}" {{ request('status') == $st ? 'selected' : '' }}>{{ $st }}</option>
            @endforeach
        </select>
    @endif
    <button class="btn btn-sm btn-primary mr-1"><i class="fas fa-search"></i> Cari</button>
    <a href="{{ url()->current() }}" class="btn btn-sm btn-light">Reset</a>
</form>
