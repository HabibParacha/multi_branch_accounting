<div class="d-flex justify-content-center gap-2">
    @can('journal_entries.update')
        <a href="{{ route('journal-entries.edit', $entry->id) }}" type="button" class="btn btn-sm btn-outline-warning">
            <i class="bx bx-edit-alt"></i>
        </a>

        <button type="button"
            class="btn btn-sm btn-outline-success approve-entry"
            data-url="{{ route('journal-entries.approve', $entry->id) }}">
            <i class="bx bx-check"></i>
        </button>
    @endcan
</div>
