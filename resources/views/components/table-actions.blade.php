@props([
    'viewRoute' => null,
    'editRoute' => null,
    'deleteRoute' => null,
    'pdfRoute' => null,
    'name' => 'this record',
])

<td class="text-end">
    <div class="dropdown" x-data="{ open: false }">
        <button type="button" class="btn btn-sm btn-light border-0" @click="open = !open" role="button"
                aria-label="Actions for {{ $name }}" title="Actions" :aria-expanded="open">
            <i class="icofont-navigation-menu" aria-hidden="true"></i>
        </button>
        <ul class="dropdown-menu dropdown-menu-end" x-show="open" @click.outside="open = false" x-cloak>
            @if ($viewRoute)
                <li>
                    <a class="dropdown-item" href="{{ $viewRoute }}"><i class="icofont-eye me-2" aria-hidden="true"></i>View</a>
                </li>
            @endif
            @if ($editRoute)
                <li>
                    <a class="dropdown-item" href="{{ $editRoute }}"><i class="icofont-edit me-2" aria-hidden="true"></i>Edit</a>
                </li>
            @endif
            @if ($pdfRoute)
                <li>
                    <a class="dropdown-item" href="{{ $pdfRoute }}"><i class="icofont-file-pdf me-2 text-danger" aria-hidden="true"></i>Download PDF</a>
                </li>
            @endif
            @if ($deleteRoute)
                <li><hr class="dropdown-divider"></li>
                <li>
                    <button type="button" class="dropdown-item text-danger"
                            @click="open = false; $dispatch('open-delete-modal', { url: @js($deleteRoute), name: @js($name) })">
                        <i class="icofont-trash me-2" aria-hidden="true"></i>Delete
                    </button>
                </li>
            @endif
        </ul>
    </div>
</td>
