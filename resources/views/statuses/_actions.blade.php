<button class="btn btn-sm btn-primary edit-btn" 
    data-id="{{ $row->id }}"
    data-type="{{ $row->type }}"
    data-name="{{ $row->name }}"
    data-color="{{ $row->color }}"
    data-sort="{{ $row->sort_order }}"
    data-status="{{ $row->is_active }}">
    Edit
</button>

<form action="{{ route('statuses.destroy', $row->id) }}" method="POST" class="d-inline delete-form">
    @csrf
    @method('DELETE')
    <button class="btn btn-sm btn-danger">Delete</button>
</form>
