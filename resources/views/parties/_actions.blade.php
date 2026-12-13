<div class="d-flex justify-content-center gap-2">
    @can('parties.view')
        <a href="{{ route('parties.show', $id) }}"
           class="btn btn-sm btn-outline-info">
            <i class="bx bx-show"></i>
        </a>
    @endcan

    @can('parties.update')
        <a href="{{ route('parties.edit', $id) }}"
           class="btn btn-sm btn-outline-primary">
            <i class="bx bx-edit-alt"></i>
        </a>
    @endcan

    @can('parties.delete')
        <button type="button"
                class="btn btn-sm btn-outline-danger"
                onclick="confirmDelete('{{ route('parties.destroy', $id) }}')">
            <i class="bx bx-trash"></i>
        </button>
    @endcan
</div>
