@php
    $color = $color ?? 'primary';
@endphp

<div class="card shadow-sm border-start border-{{ $color }} border-4">
    <div class="card-body">
        <h6 class="text-muted mb-1">{{ $title }}</h6>
        <h3 class="mb-0 text-{{ $color }}">{{ $value }}</h3>
    </div>
</div>
