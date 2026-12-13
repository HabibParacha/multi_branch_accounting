@extends('layouts.app')
@section('title', $title ?? 'Party Details')
@section('content')

@php
    // $sensitivity = \App\Enums\Sensitivity::tryFrom($party->sensitivity);

    $display = function ($value) {
        return filled($value) ? $value : '-';
    };
@endphp

<div class="row mb-3 align-items-center">
    <div class="col-md-6">
        <h4 class="mb-0">Party Details</h4>
    </div>
    <div class="col-md-6 d-flex justify-content-end gap-2">
        @can('parties.update')
            <a href="{{ route('parties.edit', $party) }}" class="btn btn-primary">
                <span class="icon-base bx bx-edit-alt me-1"></span> Edit
            </a>
        @endcan
        <a href="{{ route('parties.index') }}" class="btn btn-secondary">
            <span class="icon-base bx bx-arrow-back me-1"></span> Back
        </a>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card mb-3">
            <div class="card-body">
                <div class="d-flex flex-wrap justify-content-between gap-3">
                    <div>
                        <h5 class="mb-1">{{ $party->full_name }}</h5>
                        <div class="text-muted">Code: {{ $party->code }}</div>
                    </div>

                    <div class="d-flex flex-wrap align-items-start gap-2">
                        <span class="badge bg-info">
                            {{ ucwords(str_replace('_', ' ', $party->type)) }}
                        </span>

                        @if ($party->is_active)
                            <span class="badge bg-success">Active</span>
                        @else
                            <span class="badge bg-danger">Inactive</span>
                        @endif

                        {{-- @if ($sensitivity)
                            <span class="badge {{ $sensitivity->badge() }}">
                                {{ $sensitivity->label() }}
                            </span>
                        @endif --}}
                    </div>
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
                                <th width="35%">First Name</th>
                                <td>{{ $display($party->first_name) }}</td>
                            </tr>
                            <tr>
                                <th>Last Name</th>
                                <td>{{ $display($party->last_name) }}</td>
                            </tr>
                            <tr>
                                <th>Full Name</th>
                                <td>{{ $display($party->full_name) }}</td>
                            </tr>
                            <tr>
                                <th>Type</th>
                                <td>{{ ucwords(str_replace('_', ' ', $party->type)) }}</td>
                            </tr>
                            <tr>
                                <th>City</th>
                                <td>{{ $display($party->city?->name) }}</td>
                            </tr>
                            <tr>
                                <th>Country</th>
                                <td>{{ $display($party->country) }}</td>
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
                Contact Information
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered mb-0">
                        <tbody>
                            <tr>
                                <th width="35%">Phone</th>
                                <td>{{ $display($party->phone) }}</td>
                            </tr>
                            <tr>
                                <th>WhatsApp</th>
                                <td>{{ $display($party->whatsapp) }}</td>
                            </tr>
                            <tr>
                                <th>Email</th>
                                <td>
                                    @if ($party->email)
                                        <a href="mailto:{{ $party->email }}">{{ $party->email }}</a>
                                    @else
                                        -
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <th>Address</th>
                                <td>{{ $display($party->address) }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-6">
        <div class="card mb-3">
            <div class="card-header bg-skote">
                Financial Information
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered mb-0">
                        <tbody>
                            <tr>
                                <th width="35%">Credit Limit</th>
                                <td>{{ number_format((float) $party->credit_limit, 2) }}</td>
                            </tr>
                            <tr>
                                <th>Opening Balance</th>
                                <td>{{ number_format((float) $party->opening_balance, 2) }}</td>
                            </tr>
                            <tr>
                                <th>Opening Balance Type</th>
                                <td>{{ $party->opening_balance_type ? ucfirst($party->opening_balance_type) : '-' }}</td>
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
                Other Information
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered mb-0">
                        <tbody>
                            <tr>
                                <th width="35%">Created At</th>
                                <td>{{ $party->created_at?->format('d M Y h:i A') ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th>Updated At</th>
                                <td>{{ $party->updated_at?->format('d M Y h:i A') ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th>Notes</th>
                                <td>{{ $display($party->notes) }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
