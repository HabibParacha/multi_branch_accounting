@extends('layouts.app')
@section('title', $title ?? env('APP_NAME'))
@section('content')

@php
    $display = function ($value) {
        return filled($value) ? $value : '-';
    };
@endphp

<div class="row mb-3 align-items-center">
    <div class="col-md-6">
        <h4 class="mb-0">{{ $title }}</h4>
    </div>
    <div class="col-md-6 d-flex justify-content-end gap-2">
        @can('company.update')
            <a href="{{ route('company.edit') }}" class="btn btn-primary">
                <span class="icon-base bx bx-edit-alt me-1"></span> Edit
            </a>
        @endcan
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card mb-3">
            <div class="card-body">
                <div class="d-flex flex-wrap justify-content-between align-items-start gap-3">
                    <div class="d-flex flex-wrap align-items-center gap-3">
                        @if ($company->logo)
                            <img
                                src="{{ asset('storage/' . $company->logo) }}"
                                alt="{{ $company->name }}"
                                height="70"
                                class="rounded border"
                            >
                        @endif

                        <div>
                            <h5 class="mb-1">{{ $display($company->name) }}</h5>
                            <div class="text-muted">{{ $display($company->email) }}</div>
                        </div>
                    </div>

                    @if ($company->is_active)
                        <span class="badge bg-success">Active</span>
                    @else
                        <span class="badge bg-danger">Inactive</span>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-6">
        <div class="card mb-3">
            <div class="card-header bg-skote">
                Basic Information
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered mb-0">
                        <tbody>
                            <tr>
                                <th width="35%">Company Name</th>
                                <td>{{ $display($company->name) }}</td>
                            </tr>
                            <tr>
                                <th>Email</th>
                                <td>
                                    @if ($company->email)
                                        <a href="mailto:{{ $company->email }}">{{ $company->email }}</a>
                                    @else
                                        -
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <th>Phone</th>
                                <td>{{ $display($company->phone) }}</td>
                            </tr>
                            <tr>
                                <th>Status</th>
                                <td>
                                    @if ($company->is_active)
                                        <span class="badge bg-success">Active</span>
                                    @else
                                        <span class="badge bg-danger">Inactive</span>
                                    @endif
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card mb-3">
            <div class="card-header bg-skote">
                Registration Information
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered mb-0">
                        <tbody>
                            <tr>
                                <th width="35%">Tax Number</th>
                                <td>{{ $display($company->tax_number) }}</td>
                            </tr>
                            <tr>
                                <th>Registration Number</th>
                                <td>{{ $display($company->registration_number) }}</td>
                            </tr>
                            <tr>
                                <th>Created At</th>
                                <td>{{ $company->created_at?->format('d M Y h:i A') ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th>Updated At</th>
                                <td>{{ $company->updated_at?->format('d M Y h:i A') ?? '-' }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card mb-3">
            <div class="card-header bg-skote">
                Address
            </div>
            <div class="card-body">
                {{ $display($company->address) }}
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
