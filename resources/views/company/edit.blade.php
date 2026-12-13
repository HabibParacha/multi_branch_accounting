@extends('layouts.app')
@section('title', $title ?? env('APP_NAME'))
@section('content')

<div class="row">
    <div class="col-12">
        <h4>{{ $title }}</h4>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <form action="{{ route('company.update') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="name" class="form-label">Company Name</label>
                            <input
                                type="text"
                                class="form-control @error('name') is-invalid @enderror"
                                id="name"
                                name="name"
                                value="{{ old('name', $company->name) }}"
                                placeholder="Enter company name"
                            >
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input
                                type="email"
                                class="form-control @error('email') is-invalid @enderror"
                                id="email"
                                name="email"
                                value="{{ old('email', $company->email) }}"
                                placeholder="Enter email"
                            >
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="phone" class="form-label">Phone</label>
                            <input
                                type="text"
                                class="form-control @error('phone') is-invalid @enderror"
                                id="phone"
                                name="phone"
                                value="{{ old('phone', $company->phone) }}"
                                placeholder="Enter phone"
                            >
                            @error('phone')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="is_active" class="form-label">Status</label>
                            <select
                                class="form-select @error('is_active') is-invalid @enderror"
                                id="is_active"
                                name="is_active"
                                required
                            >
                                <option value="1" @selected(old('is_active', (string) (int) $company->is_active) == '1')>Active</option>
                                <option value="0" @selected(old('is_active', (string) (int) $company->is_active) == '0')>Inactive</option>
                            </select>
                            @error('is_active')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="tax_number" class="form-label">Tax Number</label>
                            <input
                                type="text"
                                class="form-control @error('tax_number') is-invalid @enderror"
                                id="tax_number"
                                name="tax_number"
                                value="{{ old('tax_number', $company->tax_number) }}"
                                placeholder="Enter tax number"
                            >
                            @error('tax_number')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="registration_number" class="form-label">Registration Number</label>
                            <input
                                type="text"
                                class="form-control @error('registration_number') is-invalid @enderror"
                                id="registration_number"
                                name="registration_number"
                                value="{{ old('registration_number', $company->registration_number) }}"
                                placeholder="Enter registration number"
                            >
                            @error('registration_number')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="logo" class="form-label">Logo</label>
                            <input
                                type="file"
                                class="form-control @error('logo') is-invalid @enderror"
                                id="logo"
                                name="logo"
                                accept="image/*"
                            >
                            @error('logo')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror

                            @if ($company->logo)
                                <div class="mt-3">
                                    <img src="{{ asset('storage/' . $company->logo) }}" alt="{{ $company->name }}" height="70">
                                </div>
                            @endif
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="address" class="form-label">Address</label>
                            <textarea
                                class="form-control @error('address') is-invalid @enderror"
                                id="address"
                                name="address"
                                rows="4"
                                placeholder="Enter address"
                            >{{ old('address', $company->address) }}</textarea>
                            @error('address')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary">
                        Update
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    $(document).ready(function () {
        @if (session('success'))
            toastr.success(@json(session('success')));
        @endif
    });
</script>
@endpush
@endsection
