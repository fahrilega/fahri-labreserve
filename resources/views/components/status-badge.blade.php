@props(['status'])

{{-- Blade Component: <x-status-badge :status="$p->status" /> --}}
@php
    $color = match ($status) {
        'Disetujui' => 'success',
        'Ditolak'   => 'danger',
        default     => 'warning',
    };
@endphp
<span class="badge badge-{{ $color }}">{{ $status }}</span>
