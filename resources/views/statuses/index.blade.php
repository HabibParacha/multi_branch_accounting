@extends('layouts.app')
@section('title', $title ?? env('APP_NAME'))

@section('content')

    @php
        $oldId = old('status_id');
        $isEditing = filled($oldId);
        $formAction = $isEditing ? route('statuses.update', $oldId) : route('statuses.store');
    @endphp

    <div class="row mb-3">
        <div class="col-12 d-flex justify-content-between align-items-center">
            <h4>{{ $title }}</h4>
            <div class="d-flex align-items-center">
                <label class="me-2 text-muted mb-0">Filter by Type:</label>
                <select id="type-filter" class="form-select w-auto">
                    <option value="">All Types</option>
                    @foreach($types as $enumType)
                        <option value="{{ $enumType->value }}" @selected($type == $enumType->value)>{{ $enumType->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">

                    <form id="status-form" action="{{ $formAction }}" method="POST">
                        @csrf
                        <input type="hidden" id="status-id" name="status_id" value="{{ old('status_id') }}">
                        <input type="hidden" id="form-method" @if ($isEditing) name="_method" value="PUT" @endif>

                        <div class="row">
                            <div class="col-md-2 mb-3">
                                <label>Type <span class="text-danger">*</span></label>
                                <select name="type" id="type" class="form-select @error('type') is-invalid @enderror" required>
                                    <option value="">Select Type</option>
                                    @foreach($types as $enumType)
                                        <option value="{{ $enumType->value }}" @selected(old('type', $type) == $enumType->value)>{{ $enumType->name }}</option>
                                    @endforeach
                                </select>
                                @error('type')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-3 mb-3">
                                <label>Name <span class="text-danger">*</span></label>
                                <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-3 mb-3">
                                <label>Color Code</label>
                                <input type="color" name="color" id="color" class="form-control form-control-color w-100 @error('color') is-invalid @enderror" value="{{ old('color', '#000000') }}" title="Choose your color">
                                @error('color')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-2 mb-3">
                                <label>Sort Order</label>
                                <input type="number" name="sort_order" id="sort_order" class="form-control @error('sort_order') is-invalid @enderror" value="{{ old('sort_order', 0) }}">
                                @error('sort_order')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-2 mb-3">
                                <label>Status</label>
                                <select name="is_active" id="is_active" class="form-select @error('is_active') is-invalid @enderror">
                                    <option value="1" @selected(old('is_active', 1) == 1)>Active</option>
                                    <option value="0" @selected(old('is_active') === '0')>Inactive</option>
                                </select>
                                @error('is_active')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <button class="btn btn-primary" id="submit-btn">
                            {{ $isEditing ? 'Update' : 'Create' }}
                        </button>
                        <button type="button" class="btn btn-secondary" id="reset-btn">
                            Reset
                        </button>
                    </form>

                </div>
            </div>
        </div>
    </div>

    <div class="row mt-3">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <table class="table table-bordered w-100" id="statuses-table">
                        <thead>
                            <tr class="table-dark">
                                <th>#</th>
                                <th>Type</th>
                                <th>Name</th>
                                <th>Color</th>
                                <th>Sort</th>
                                <th>Active</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            const storeUrl = "{{ route('statuses.store') }}";
            const updateUrl = "{{ route('statuses.update', '__ID__') }}";
            const indexUrl = "{{ route('statuses.index') }}";

            function createMode() {
                $('#status-form').attr('action', storeUrl);
                $('#status-id').val('');
                $('#form-method').removeAttr('name').val('');
                $('#name').val('');
                $('#color').val('#000000');
                $('#sort_order').val('0');
                $('#is_active').val(1);
                $('#submit-btn').text('Create');
            }

            function editMode(id, type, name, color, sort, status) {
                $('#status-form').attr('action', updateUrl.replace('__ID__', id));
                $('#status-id').val(id);
                $('#form-method').attr('name', '_method').val('PUT');
                $('#type').val(type);
                $('#name').val(name);
                $('#color').val(color || '#000000');
                $('#sort_order').val(sort);
                $('#is_active').val(status);
                $('#submit-btn').text('Update');
                window.scrollTo({ top: 0, behavior: 'smooth' });
            }

            $(function() {
                var table = $('#statuses-table').DataTable({
                    processing: true,
                    serverSide: true,
                    ajax: {
                        url: indexUrl,
                        data: function (d) {
                            d.type = $('#type-filter').val();
                        }
                    },
                    columns: [
                        {data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false},
                        {data: 'type_label', name: 'type'},
                        {data: 'name', name: 'name'},
                        {
                            data: 'color', 
                            name: 'color',
                            render: function(data, type, row) {
                                if(data) {
                                    return `<span class="badge" style="background-color: ${data}; border: 1px solid #ddd;">${data}</span>`;
                                }
                                return '-';
                            }
                        },
                        {data: 'sort_order', name: 'sort_order'},
                        {
                            data: 'is_active', 
                            name: 'is_active',
                            render: function(data) {
                                return data == 1 ? '<span class="badge bg-success">Active</span>' : '<span class="badge bg-danger">Inactive</span>';
                            }
                        },
                        {data: 'action', name: 'action', orderable: false, searchable: false},
                    ],
                    order: [[4, 'asc']]
                });

                $('#type-filter').change(function() {
                    let typeVal = $(this).val();
                    let newUrl = indexUrl;
                    if(typeVal) {
                        newUrl += "?type=" + typeVal;
                        // Also auto select type in the form
                        $('#type').val(typeVal);
                    }
                    window.history.pushState({path: newUrl}, '', newUrl);
                    table.ajax.url(newUrl).load();
                });

                // Handle edit button click
                $('body').on('click', '.edit-btn', function() {
                    editMode(
                        $(this).data('id'),
                        $(this).data('type'),
                        $(this).data('name'),
                        $(this).data('color'),
                        $(this).data('sort'),
                        $(this).data('status').toString()
                    );
                });

                $('#reset-btn').click(function() {
                    createMode();
                });

                $('body').on('submit', '.delete-form', function(e) {
                    if (!confirm('Are you sure you want to delete this status?')) {
                        e.preventDefault();
                    }
                });
            });
        </script>
    @endpush
@endsection
