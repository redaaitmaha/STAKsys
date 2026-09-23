@props([])

<div class="table-responsive">
    <table {{ $attributes->class(['table', 'table-hover', 'align-middle', 'mb-0']) }}>
        <thead class="table-light">
            <tr>{{ $head }}</tr>
        </thead>
        <tbody>
            {{ $body }}
        </tbody>
    </table>
</div>
