<div class="d-flex justify-content-center gap-2">
    @can('users.update')
        <button type="button"
                class="btn btn-sm btn-outline-primary"
                onclick="editUser({{ $id }})">
            <i class="bx bx-edit-alt"></i>
        </button>
    @endcan

    @can('users.delete')
        <button type="button"
                class="btn btn-sm btn-outline-danger"
                onclick="deleteUser({{ $id }})">
            <i class="bx bx-trash"></i>
        </button>
    @endcan
</div>
