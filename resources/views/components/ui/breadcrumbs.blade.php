@props(['items' => []])

<nav aria-label="breadcrumb" class="mb-1">
    <ol class="breadcrumb fs-13 mb-0">
        @foreach ($items as $item)
            @if ($loop->last || blank($item['url'] ?? null))
                <li class="breadcrumb-item active" aria-current="page">{{ $item['label'] }}</li>
            @else
                <li class="breadcrumb-item">
                    <a href="{{ $item['url'] }}" class="text-decoration-none">{{ $item['label'] }}</a>
                </li>
            @endif
        @endforeach
    </ol>
</nav>
