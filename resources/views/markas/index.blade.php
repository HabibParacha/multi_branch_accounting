@extends('layouts.app')
@section('title', $title ?? env('APP_NAME'))

@section('content')

    @php
        $oldId = old('markas_id');
        $isEditing = filled($oldId);
        $formAction = $isEditing ? route('markas.update', $oldId) : route('markas.store');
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

                    <form id="markas-form" action="{{ $formAction }}" method="POST">
                        @csrf

                        <input type="hidden" id="markas-id" name="markas_id" value="{{ old('markas_id') }}">
                        <input type="hidden" id="form-method"
                            @if ($isEditing) name="_method" value="PUT" @endif>

                        <div class="row">

                            <div class="col-md-4 mb-3">
                                <label>Name</label>
                                <input type="text" name="name" id="name"
                                    class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}"
                                    required>

                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-3 mb-3">
                                <label>Start Date</label>

                                <input type="date" name="start_date" id="start_date"
                                    class="form-control @error('start_date') is-invalid @enderror"
                                    value="{{ old('start_date') }}">

                                @error('start_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-3 mb-3">
                                <label>End Date</label>

                                <input type="date" name="end_date" id="end_date"
                                    class="form-control @error('end_date') is-invalid @enderror"
                                    value="{{ old('end_date') }}">

                                @error('end_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-2 mb-3">
                                <label>Status</label>

                                <select name="is_active" id="is_active"
                                    class="form-select @error('is_active') is-invalid @enderror">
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

                    <table class="table table-bordered" id="markas-table">

                        <thead>

                            <tr class="table-dark">

                                <th>#</th>
                                <th>Name</th>
                                <th>Start Date</th>
                                <th>End Date</th>
                                <th>Status</th>
                                <th>Action</th>

                            </tr>

                        </thead>

                        <tbody>

                            @foreach($markas as $item)
                                <tr>

                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $item->name }}</td>
                                    <td>{{ $item->start_date }}</td>
                                    <td>{{ $item->end_date }}</td>
                                    <td>
                                        @if ($item->is_active)
                                            <span class="badge bg-success">Active</span>
                                        @else
                                            <span class="badge bg-danger">Inactive</span>
                                        @endif
                                    </td>

                                    <td>

                                        <button class="btn btn-sm btn-primary edit-btn" data-id="{{ $item->id }}"
                                            data-name="{{ $item->name }}" data-start="{{ $item->start_date }}"
                                            data-end="{{ $item->end_date }}" data-status="{{ $item->is_active }}">
                                            Edit
                                        </button>

                                        <form action="{{ route('markas.destroy', $item->id) }}" method="POST"
                                            class="d-inline delete-form">
                                            @csrf
                                            @method('DELETE')

                                            <button class="btn btn-sm btn-danger"
                                                @if ($item->purchases_count > 0)
                                                    disabled
                                                @endif>
                                                Delete
                                            </button>

                                        </form>

                                    </td>
                                </tr>
                            @endforeach

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

    </div>

    @push('scripts')
        <script>
            const storeUrl = "{{ route('markas.store') }}";
            const updateUrl = "{{ route('markas.update', '__ID__') }}";

            function createMode() {

                $('#markas-form').attr('action', storeUrl);

                $('#markas-id').val('');

                $('#form-method').removeAttr('name').val('');

                $('#name').val('');

                $('#start_date').val('');

                $('#end_date').val('');

                $('#is_active').val(1);

                $('#submit-btn').text('Create');

            }

            function editMode(id, name, start, end, status) {

                $('#markas-form').attr('action', updateUrl.replace('__ID__', id));

                $('#markas-id').val(id);

                $('#form-method').attr('name', '_method').val('PUT');

                $('#name').val(name);

                $('#start_date').val(start);

                $('#end_date').val(end);

                $('#is_active').val(status);

                $('#submit-btn').text('Update');

            }

            $(function() {

                $('#markas-table').DataTable();

                $('.edit-btn').click(function() {

                    editMode(

                        $(this).data('id'),

                        $(this).data('name'),

                        $(this).data('start'),

                        $(this).data('end'),

                        $(this).data('status').toString()

                    );

                });

                $('#reset-btn').click(function() {

                    createMode();

                });

                $('.delete-form').submit(function(e) {

                    if (!confirm('Are you sure?')) {

                        e.preventDefault();

                    }

                });

            });
        </script>
    @endpush

@endsection
