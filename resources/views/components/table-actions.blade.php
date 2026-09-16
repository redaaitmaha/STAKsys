@props([
    'viewRoute' => null,
    'editRoute' => null,
    'deleteRoute' => null,
    'pdfRoute' => null,
    'name' => 'this record',
])

<td class="text-end">
    <div class="dropdown">
        <button type="button" class="btn btn-sm btn-light border-0" data-bs-toggle="dropdown" role="button"
                aria-label="Actions for {{ $name }}" title="Actions">
            <i class="icofont-navigation-menu"></i>
        </button>
        <ul class="dropdown-menu dropdown-menu-end">
            @if ($viewRoute)
                <li>
                    <a class="dropdown-item" href="{{ $viewRoute }}"><i class="icofont-eye me-2"></i>View</a>
                </li>
            @endif
            @if ($editRoute)
                <li>
                    <a class="dropdown-item" href="{{ $editRoute }}"><i class="icofont-edit me-2"></i>Edit</a>
                </li>
            @endif
            @if ($pdfRoute)
                <li>
                    <a class="dropdown-item" href="{{ $pdfRoute }}"><i class="icofont-file-pdf me-2 text-danger"></i>Download PDF</a>
                </li>
            @endif
            @if ($deleteRoute)
                <li><hr class="dropdown-divider"></li>
                <li>
                    <form method="POST" action="{{ $deleteRoute }}" class="d-inline"
                          onsubmit="return confirm('Delete {{ addslashes($name) }}? This action cannot be undone.');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="dropdown-item text-danger">
                            <i class="icofont-trash me-2"></i>Delete
                        </button>
                    </form>
                </li>
            @endif
        </ul>
    </div>
</td>
