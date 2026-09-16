@props(['status' => ''])

@php
    $label = ucwords(str_replace('_', ' ', $status));
    $color = match ($status) {
        'paid' => 'success',
        'active' => 'success',
        'sent' => 'primary',
        'completed' => 'primary',
        'partial' => 'info',
        'paused' => 'warning',
        'overdue' => 'danger',
        'disputed' => 'warning',
        'written_off' => 'secondary',
        'draft' => 'secondary',
        'archived' => 'secondary',
        default => 'secondary',
    };
@endphp

<span class="badge bg-{{ $color }}-subtle text-{{ $color }}">{{ $label }}</span>