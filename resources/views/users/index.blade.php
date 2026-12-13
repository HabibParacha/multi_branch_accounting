@extends('layouts.app')
@section('title', $title ?? env('APP_NAME'))
@section('content')

<div class="row">
    <div class="col-12 d-flex justify-content-between align-items-center">
        <h4>{{ $title }} List</h4>
        <div>
            @can('users.create')
                <button id="add-user-btn" type="button" class="btn btn-primary mb-2">
                    <span class="icon-base bx bx-list-plus me-1"></span> Add
                </button>
            @endcan
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <table id="user-table" class="table table-bordered dt-responsive" width="100%">
                    <thead>
                        <tr class="table-dark">
                            <th>Name</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Branch</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div id="user-modal" class="modal fade" tabindex="-1" aria-labelledby="userModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modal-title">Create User</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="user-modal-form" method="POST">
                    @csrf
                    <input type="hidden" name="id" id="user-id">

                    <div class="mb-3">
                        <label class="form-label">Name</label>
                        <input type="text" class="form-control" id="name" name="name" placeholder="Enter Name">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" class="form-control" id="email" name="email" placeholder="Enter Email">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Role</label>
                        <select class="form-select" id="role" name="role">
                            <option value="">Select Role</option>
                            @foreach($roles as $role)
                                <option value="{{ $role->name }}">{{ ucwords(str_replace('-', ' ', $role->name)) }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        {{-- Only super admin chooses the branch; branch admins always add to their own --}}
                        <x-branch-select id="branch_id" :visible="auth()->user()->isSuperAdmin()" />
                    </div>

                    <x-is-active-switch
                        id="is_active"
                        name="is_active"
                        wrapper-class="mb-3"
                    />

                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" class="form-control" id="password" name="password" placeholder="Enter Password">
                        <small class="text-muted">Required for new user, optional during edit.</small>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" id="submit-user-modal-form-btn" class="btn btn-primary">Save</button>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    let table = '';

    $(document).ready(function() {
        table = $('#user-table').DataTable({
            processing: true,
            serverSide: true,
            ajax: "{{ route('users.index') }}",
            columns: [
                { data: 'name', name: 'name' },
                { data: 'email', name: 'email' },
                { data: 'role', name: 'role', orderable: false, searchable: false },
                { data: 'branch_name', name: 'branch_name', orderable: false, searchable: false },
                { data: 'is_active', name: 'is_active' },
                { data: 'action', name: 'action', orderable: false, searchable: false }
            ]
        });
    });

    $('#add-user-btn').on('click', function() {
        $('#user-modal-form')[0].reset();
        $('#user-id').val('');
        setActiveSwitch(true);
        $('#modal-title').text('Create User');
        $('#submit-user-modal-form-btn').text('Create');
        $('#user-modal').modal('show');
    });

    $('#submit-user-modal-form-btn').on('click', function() {
        let formData = new FormData($('#user-modal-form')[0]);

        $.ajax({
            url: '{{ route("users.store") }}',
            type: 'POST',
            data: formData,
            contentType: false,
            processData: false,
            success: function(response) {
                $('#user-modal').modal('hide');
                $('#user-modal-form')[0].reset();
                table.ajax.reload();
                toastr.success(response.message);
            },
            error: function(xhr) {
                if (xhr.responseJSON && xhr.responseJSON.errors) {
                    $.each(xhr.responseJSON.errors, function(key, value) {
                        toastr.error(value[0]);
                    });
                    return;
                }

                toastr.error(xhr.responseJSON?.message ?? 'Something went wrong.');
            }
        });
    });

    function editUser(id) {
        const url = "{{ route('users.edit', ':id') }}".replace(':id', id);

        $.get(url, function(response) {
            $('#user-id').val(response.id);
            $('#name').val(response.name);
            $('#email').val(response.email);
            $('#role').val(response.role);
            $('#branch_id').val(response.branch_id);
            setActiveSwitch(response.is_active);
            $('#password').val('');

            $('#modal-title').text('Edit User');
            $('#submit-user-modal-form-btn').text('Update');
            $('#user-modal').modal('show');
        }).fail(function(xhr) {
            toastr.error(xhr.responseJSON?.message ?? 'Failed to fetch user.');
        });
    }

    function deleteUser(id) {
        if (!confirm('Are you sure you want to delete this user?')) {
            return;
        }

        const url = "{{ route('users.destroy', ':id') }}".replace(':id', id);

        $.ajax({
            url: url,
            type: 'DELETE',
            data: {
                _token: '{{ csrf_token() }}'
            },
            success: function(response) {
                table.ajax.reload();
                toastr.success(response.message);
            },
            error: function(xhr) {
                toastr.error(xhr.responseJSON?.message ?? 'Failed to delete user.');
            }
        });
    }

    function setActiveSwitch(isActive) {
        $('#is_active').prop('checked', Boolean(isActive));
        $('label[for="is_active"]').text(Boolean(isActive) ? 'Active' : 'Inactive');
    }

    $('#is_active').on('change', function() {
        setActiveSwitch($(this).is(':checked'));
    });
</script>
@endpush
@endsection
