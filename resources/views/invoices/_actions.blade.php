<div class="d-flex justify-content-center gap-2">

    @can('invoices.view')
        <a href="{{ route('invoices.show', $id) }}"
           class="btn btn-sm btn-outline-info">
            <i class="bx bx-show"></i>
        </a>
    @endcan

    @can('invoices.update')
        <a href="{{ route('invoices.edit', $id) }}"
           class="btn btn-sm btn-outline-primary" title="Edit">
            <i class="bx bx-edit-alt"></i>
        </a>
    @endcan
    
    @can('invoices.delete')
        <button type="button"
                class="btn btn-sm btn-outline-danger"
                onclick="confirmDelete('{{ route('invoices.destroy', $id) }}')">
            <i class="bx bx-trash"></i>
        </button>
    @endcan
</div>
