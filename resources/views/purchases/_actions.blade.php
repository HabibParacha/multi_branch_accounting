<div class="d-flex align-items-center w-100">

    {{-- Stock - Left --}}
    <div class="me-auto">
        @can('purchases.create')
            <a href="{{ route('purchase-details.index', ['purchase_id' => $id]) }}" class="btn btn-sm btn-success">
                <i class="bx bx-plus-circle"></i> Stock
            </a>
        @endcan
    </div>

    {{-- Actions - Center --}}
    <div class="d-flex justify-content-center gap-2">
        @can('purchases.view')
            <a href="{{ route('purchases.show', $id) }}" class="btn btn-sm btn-outline-info" title="View">
                <i class="bx bx-show"></i>
            </a>
        @endcan

        @can('purchases.update')
            <a href="{{ route('purchases.edit', $id) }}" class="btn btn-sm btn-outline-primary" title="Edit">
                <i class="bx bx-edit-alt"></i>
            </a>
        @endcan

        @can('purchases.delete')
            <button type="button" class="btn btn-sm btn-outline-danger" title="Delete"
                onclick="confirmDelete('{{ route('purchases.destroy', $id) }}')">
                <i class="bx bx-trash"></i>
            </button>
        @endcan
    </div>

</div>
