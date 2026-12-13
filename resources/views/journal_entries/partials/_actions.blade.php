<div class="d-flex justify-content-center gap-2">
    @can('journal_entries.view') 
        <a href="{{ route('journal-entries.show', $id) }}" type="button" class="btn btn-sm btn-outline-primary">
            <i class="bx bx-show-alt"></i>
        </a>
    @endcan
    @can('journal_entries.update') 
        <a href="{{ route('journal-entries.edit', $id) }}" type="button" class="btn btn-sm btn-outline-warning">
            <i class="bx bx-edit-alt"></i>
        </a>
    @endcan

    @can('journal_entries.delete') 
        <button type="button"
            class="btn btn-sm btn-outline-danger"
            onclick="confirmDelete('{{ route('journal-entries.destroy', $id) }}')">
        <i class="bx bx-trash"></i>
    @endcan
</div>