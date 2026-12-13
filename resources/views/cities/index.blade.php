@extends('layouts.app')
@section('title', $title ?? env('APP_NAME'))
@section('content')

@php
    $oldCityId = old('city_id');
    $isEditing = filled($oldCityId);
    $formAction = $isEditing ? route('cities.update', $oldCityId) : route('cities.store');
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
                <form id="city-form" action="{{ $formAction }}" method="POST">
                    @csrf
                    <input type="hidden" id="city-id" name="city_id" value="{{ old('city_id') }}">
                    <input type="hidden" id="form-method" @if($isEditing) name="_method" value="PUT" @endif>

                    <div class="row align-items-end">
                        <div class="col-md-5 mb-3">
                            <label for="name" class="form-label">City Name</label>
                            <input
                                type="text"
                                class="form-control @error('name') is-invalid @enderror"
                                id="name"
                                name="name"
                                value="{{ old('name') }}"
                                placeholder="Enter city name"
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
                <table id="cities-table" class="table table-bordered dt-responsive" width="100%">
                    <thead>
                        <tr class="table-dark">
                            <th>#</th>
                            <th>Name</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($cities as $city)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $city->name }}</td>
                                <td>
                                    @if ($city->is_active)
                                        <span class="badge bg-success">Active</span>
                                    @else
                                        <span class="badge bg-danger">Inactive</span>
                                    @endif
                                </td>
                                <td>
                                    @can('cities.update')
                                        <button
                                            type="button"
                                            class="btn btn-sm btn-primary edit-city-btn"
                                            data-id="{{ $city->id }}"
                                            data-name="{{ $city->name }}"
                                            data-is-active="{{ (int) $city->is_active }}"
                                        >
                                            Edit
                                        </button>
                                    @endcan
                                    @can('cities.delete')
                                        <form action="{{ route('cities.destroy', $city) }}" method="POST" class="d-inline delete-city-form">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"  @disabled($city->parties()->exists()) class="btn btn-sm btn-danger">
                                                Delete
                                            </button>
                                        </form>
                                    @endcan
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td  class="text-center"></td>
                                <td  class="text-center">No cities found.</td>
                                <td  class="text-center"></td>
                                <td  class="text-center"></td>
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
    const storeUrl = "{{ route('cities.store') }}";
    const updateUrlTemplate = "{{ route('cities.update', '__CITY_ID__') }}";

    function setCreateMode() {
        $('#city-form').attr('action', storeUrl);
        $('#city-id').val('');
        $('#form-method').removeAttr('name').val('');
        $('#name').val('');
        $('#is_active').val('1');
        $('#submit-btn').text('Create');
        $('#name').focus();
    }

    function setEditMode(id, name, isActive) {
        $('#city-form').attr('action', updateUrlTemplate.replace('__CITY_ID__', id));
        $('#city-id').val(id);
        $('#form-method').attr('name', '_method').val('PUT');
        $('#name').val(name);
        $('#is_active').val(isActive);
        $('#submit-btn').text('Update');
        $('#name').focus();
    }

    $(document).ready(function () {
        $('#cities-table').DataTable();

        @if (session('success'))
            toastr.success(@json(session('success')));
        @endif

        $('.edit-city-btn').on('click', function () {
            setEditMode(
                $(this).data('id'),
                $(this).data('name'),
                $(this).data('is-active').toString()
            );
        });

        $('#reset-btn').on('click', function () {
            setCreateMode();
        });

        $('.delete-city-form').on('submit', function (event) {
            if (!confirm('Are you sure you want to delete this city?')) {
                event.preventDefault();
            }
        });
    });
</script>
@endpush
@endsection
