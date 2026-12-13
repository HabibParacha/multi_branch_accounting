@extends('layouts.app')
@section('title', $title ?? env('APP_NAME'))
@section('content')

@php
    $oldBranchId = old('branch_id');
    $isEditing = filled($oldBranchId);
    $formAction = $isEditing ? route('branches.update', $oldBranchId) : route('branches.store');
@endphp

<div class="row">
    <div class="col-12">
        <h4>{{ $title }}</h4>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <form id="branch-form" action="{{ $formAction }}" method="POST">
                    @csrf
                    <input type="hidden" id="branch-id" name="branch_id" value="{{ old('branch_id') }}">
                    <input type="hidden" id="form-method" @if($isEditing) name="_method" value="PUT" @endif>

                    <div class="row align-items-end">
                        <div class="col-md-5 mb-3">
                            <label for="name" class="form-label">Branch Name</label>
                            <input
                                type="text"
                                class="form-control @error('name') is-invalid @enderror"
                                id="name"
                                name="name"
                                value="{{ old('name') }}"
                                placeholder="Enter branch name"
                                required
                            >
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-3 mb-3">
                            <label for="is_active" class="form-label">Status</label>
                            <select
                                class="form-select @error('is_active') is-invalid @enderror"
                                id="is_active"
                                name="is_active"
                                required
                            >
                                <option value="1" @selected(old('is_active', '1') == '1')>Active</option>
                                <option value="0" @selected(old('is_active') == '0')>Inactive</option>
                            </select>
                            @error('is_active')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4 mb-3">
                            <button type="submit" id="submit-btn" class="btn btn-primary">
                                {{ $isEditing ? 'Update' : 'Create' }}
                            </button>
                            <button type="button" id="reset-btn" class="btn btn-secondary">
                                Reset
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <table id="branches-table" class="table table-bordered dt-responsive" width="100%">
                    <thead>
                        <tr class="table-dark">
                            <th>#</th>
                            <th>Name</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($branches as $branch)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $branch->name }}</td>
                                <td>
                                    @if ($branch->is_active)
                                        <span class="badge bg-success">Active</span>
                                    @else
                                        <span class="badge bg-danger">Inactive</span>
                                    @endif
                                </td>
                                <td>
                                    @can('branches.update')
                                        <button
                                            type="button"
                                            class="btn btn-sm btn-primary edit-branch-btn"
                                            data-id="{{ $branch->id }}"
                                            data-name="{{ $branch->name }}"
                                            data-is-active="{{ (int) $branch->is_active }}"
                                        >
                                            Edit
                                        </button>
                                    @endcan
                                    @can('branches.delete')
                                        <form action="{{ route('branches.destroy', $branch) }}" method="POST" class="d-inline delete-branch-form">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger">
                                                Delete
                                            </button>
                                        </form>
                                    @endcan
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td class="text-center"></td>
                                <td class="text-center">No branches found.</td>
                                <td class="text-center"></td>
                                <td class="text-center"></td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    const storeUrl = "{{ route('branches.store') }}";
    const updateUrlTemplate = "{{ route('branches.update', '__BRANCH_ID__') }}";

    function setCreateMode() {
        $('#branch-form').attr('action', storeUrl);
        $('#branch-id').val('');
        $('#form-method').removeAttr('name').val('');
        $('#name').val('');
        $('#is_active').val('1');
        $('#submit-btn').text('Create');
        $('#name').focus();
    }

    function setEditMode(id, name, isActive) {
        $('#branch-form').attr('action', updateUrlTemplate.replace('__BRANCH_ID__', id));
        $('#branch-id').val(id);
        $('#form-method').attr('name', '_method').val('PUT');
        $('#name').val(name);
        $('#is_active').val(isActive);
        $('#submit-btn').text('Update');
        $('#name').focus();
    }

    $(document).ready(function () {
        $('#branches-table').DataTable();

        @if (session('success'))
            toastr.success(@json(session('success')));
        @endif

        $('.edit-branch-btn').on('click', function () {
            setEditMode(
                $(this).data('id'),
                $(this).data('name'),
                $(this).data('is-active').toString()
            );
        });

        $('#reset-btn').on('click', function () {
            setCreateMode();
        });

        $('.delete-branch-form').on('submit', function (event) {
            if (!confirm('Are you sure you want to delete this branch?')) {
                event.preventDefault();
            }
        });
    });
</script>
@endpush
@endsection
