@extends('layouts.app')
@section('title', 'Create Invoice')
@section('content')

    <div class="row mb-3 align-items-center">
        <div class="col-md-6">
            <h4 class="mb-0">Create Invoice</h4>
        </div>
        <div class="col-md-6 d-flex justify-content-end">
            <a href="{{ route('invoices.index') }}" class="btn btn-secondary">
                <span class="icon-base bx bx-arrow-back me-1"></span> Back
            </a>
        </div>
    </div>

    <form action="{{ route('invoices.store') }}" method="POST" id="invoice-form">
        @csrf

        <!-- Master Section -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-white border-bottom-0 pt-4 pb-0">
                        <h6 class="mb-0 text-primary fw-bold">Invoice Details (Master)</h6>
                    </div>
                    <div class="card-body">
                        @include('invoices._form_master')
                    </div>
                </div>
            </div>
        </div>

        <!-- Details Section -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center py-2">
                        <h6 class="mb-0 text-dark fw-bold">Invoice Details</h6>
                        <button type="button" class="btn btn-sm btn-primary" id="add-detail-row">
                            <i class="bx bx-plus"></i> Add Row
                        </button>
                    </div>
                    <div class="card-body p-0">
                        @include('invoices._form_details')
                    </div>
                </div>
            </div>
        </div>

        <!-- Summary Section -->
        <div class="row mb-4 justify-content-end">
            <div class="col-md-5">
                <div class="card shadow-sm border-0">
                    <div class="card-header">
                        <h6 class="text-dark fw-bold text-end">Invoice Summary</h6>
                    </div>
                    <div class="card-body p-0">
                        @include('invoices._form_summary')
                    </div>
                </div>
            </div>
        </div>

        <!-- Submit Actions -->
        <div class="row">
            <div class="col-12">
                <div class="d-flex gap-2 justify-content-end">
                    <button type="submit" class="btn btn-primary" id="btn-save-invoice">
                        <i class="bx bx-save"></i> Save Invoice
                    </button>
                    <a href="{{ route('invoices.index') }}" class="btn btn-secondary"
                        onclick="return confirm('Are you sure you want to cancel? All unsaved data will be lost.')">
                        Cancel
                    </a>
                </div>
            </div>
        </div>
    </form>

@endsection

@push('scripts')
    <script>
        $(document).ready(function() {
            $('#btn-save-invoice').on('click', function(e) {
                e.preventDefault();

                let form = $('#invoice-form');
                let submitBtn = $(this);
                let originalText = submitBtn.html();

                // Disable button and show loading state
                submitBtn.prop('disabled', true).html('<i class="bx bx-loader-alt bx-spin"></i> Saving...');

                // Clear previous errors
                form.find('.is-invalid').removeClass('is-invalid');
                form.find('.invalid-feedback').remove();

                $.ajax({
                    url: form.attr('action'),
                    type: 'POST',
                    data: new FormData(form[0]),
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        toastr.success(response.message);
                        window.location.href = "{{ route('invoices.index') }}";
                    },
                    error: function(xhr) {
                        let response = xhr.responseJSON;
                        if (response) {
                            if (response.errors) {
                                // Laravel validation errors → show the first one
                                let firstError = Object.values(response.errors)[0][0];
                                toastr.error(firstError);
                            } else if (response.message) {
                                // Business logic / server errors (e.g. insufficient stock)
                                toastr.error(response.message);
                            }
                        }
                    },
                    complete: function() {
                        submitBtn.prop('disabled', false).html(originalText);
                    }
                });
            });
        });
    </script>
@endpush
