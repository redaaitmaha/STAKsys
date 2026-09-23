@props([
    'value',
    'label' => null,
    'help' => null,
    'buttonLabel' => 'Copy',
])

@if ($label)
    <p class="text-muted fs-13 mb-1">{{ $label }}</p>
@endif

<div class="input-group">
    <input type="text" class="form-control" value="{{ $value }}" readonly onclick="this.select()">
    <button type="button" class="btn btn-light border" data-copy="{{ $value }}" title="Copy to clipboard">
        <i class="icofont-copy"></i>
        <span class="d-none d-sm-inline ms-1">{{ $buttonLabel }}</span>
    </button>
</div>

@if ($help)
    <p class="text-muted fs-12 mb-0 mt-1">{{ $help }}</p>
@endif
