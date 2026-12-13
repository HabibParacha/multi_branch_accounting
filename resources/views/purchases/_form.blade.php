<div class="row g-3">

    {{-- Consignee --}}
    <div class="col-md-3">
        <label class="form-label">Consignee Name</label>
        <input type="text" class="form-control" name="consignee_name" placeholder="Consignee Name"
            value="{{ old('consignee_name', $purchase->consignee_name) }}">
    </div>


    {{-- Marka --}}
    <div class="col-md-3">
        <label class="form-label">Marka <span class="text-danger">*</span></label>
        <div class="input-group">
            <select class="form-control" id="marka_id" name="marka_id" style="width: calc(100% - 42px);">
                @if (old('marka_id', $purchase->marka_id) && $purchase->marka)
                    <option value="{{ $purchase->marka->id }}" selected>{{ $purchase->marka->name }}</option>
                @endif
            </select>
            <button type="button" class="btn btn-outline-secondary" data-bs-toggle="modal"
                data-bs-target="#addMarkaModal" title="Add New Marka">
                <i class="bx bx-plus"></i>
            </button>
        </div>
    </div>

    {{-- Purchase Date --}}
    <div class="col-md-3">
        <label class="form-label">Purchase Date</label>
        <input type="date" class="form-control" name="purchase_date"
            value="{{ old('purchase_date', optional($purchase->purchase_date)->format('Y-m-d') ?? $purchase->purchase_date) }}">
    </div>

    {{-- Status --}}
    <div class="col-md-3 d-none">
        <label class="form-label">Status</label>
        <select class="form-select" name="status_id">
            <option value="">Select Status</option>
            @foreach ($statuses as $status)
                <option value="{{ $status->id }}" @selected(old('status_id', $purchase->status_id) == $status->id)>
                    {{ $status->name }}
                </option>
            @endforeach
        </select>
    </div>


    {{-- Bill No --}}
    <div class="col-md-3">
        <label class="form-label">BL NO</label>
        <input type="text" class="form-control" name="bill_no" placeholder="Bill No"
            value="{{ old('bill_no', $purchase->bill_no) }}">
    </div>

    {{-- Invoice No --}}
    <div class="col-md-3">
        <label class="form-label">Invoice No</label>
        <input type="text" class="form-control" name="invoice_no" placeholder="Invoice No"
            value="{{ old('invoice_no', $purchase->invoice_no) }}">
    </div>

    {{-- Vessel --}}
    <div class="col-md-3">
        <label class="form-label">Vessel</label>
        <input type="text" class="form-control" name="vessel" placeholder="Vessel Name"
            value="{{ old('vessel', $purchase->vessel) }}">
    </div>

    {{-- Warehouse --}}
    <div class="col-md-3">
        <label class="form-label">Warehouse</label>
        <input type="text" class="form-control" name="warehouse" placeholder="Warehouse"
            value="{{ old('warehouse', $purchase->warehouse) }}">
    </div>

    {{-- Remarks --}}
    <div class="col-md-12">
        <label class="form-label">Remarks</label>
        <textarea class="form-control" name="remarks" rows="3" placeholder="Remarks">{{ old('remarks', $purchase->remarks) }}</textarea>
    </div>

    @can('purchases.media_upload')
        {{-- File Upload --}}
        <div class="col-12 mt-3">
            <label class="form-label">Attachments</label>

            <input type="file" name="attachments[]" id="fileFiles" class="form-control" multiple
                accept=".pdf,.jpg,.jpeg,.png,.doc,.docx">

            <div id="fileList" class="mt-2"></div>
        </div>
    @endcan


</div>

{{-- Add Marka Modal --}}
<div class="modal fade" id="addMarkaModal" tabindex="-1" aria-labelledby="addMarkaModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addMarkaModalLabel">Add New Marka</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label">Marka Name <span class="text-danger">*</span></label>
                    <input type="text" id="new_marka_name" class="form-control" placeholder="Enter marka name">
                    <div id="marka_name_error" class="text-danger small mt-1 d-none"></div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" id="save_marka_btn" class="btn btn-primary">
                    <i class="bx bx-save me-1"></i> Save
                </button>
            </div>
        </div>
    </div>
</div>

@push('scripts')
    <script>
        // -------------------------------------------------------
        // Select2 AJAX for Marka
        // -------------------------------------------------------
        $('#marka_id').select2({
            dropdownParent: $('body'),
            placeholder: 'Search Marka...',
            allowClear: true,
            minimumInputLength: 0,
            ajax: {
                url: "{{ route('api.markas.index') }}",
                dataType: 'json',
                delay: 300,
                xhrFields: {
                    withCredentials: true // send session cookie with AJAX
                },
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                    'Accept': 'application/json',
                },
                data: function(params) {
                    return {
                        q: params.term ?? ''
                    };
                },
                processResults: function(data) {
                    console.log(data);
                    return {
                        results: data.results ?? []
                    };
                },
                cache: true,
                error: function(xhr) {
                    if (xhr.status === 401) {
                        toastr.error('Session expired. Please refresh the page.');
                    }
                }
            }
        });

        // -------------------------------------------------------
        // Reset modal state when it opens
        // -------------------------------------------------------
        $('#addMarkaModal').on('show.bs.modal', function() {
            $('#new_marka_name').val('');
            $('#marka_name_error').addClass('d-none').text('');
            $('#save_marka_btn').prop('disabled', false).html('<i class="bx bx-save me-1"></i> Save');
        });

        // Focus the input when modal opens
        $('#addMarkaModal').on('shown.bs.modal', function() {
            $('#new_marka_name').trigger('focus');
        });

        // Allow pressing Enter to submit
        $('#new_marka_name').on('keydown', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                $('#save_marka_btn').trigger('click');
            }
        });

        // -------------------------------------------------------
        // Save new Marka
        // -------------------------------------------------------
        $('#save_marka_btn').on('click', function() {
            const name = $('#new_marka_name').val().trim();

            // Client-side validation
            if (!name) {
                $('#marka_name_error').removeClass('d-none').text('Marka name is required.');
                $('#new_marka_name').trigger('focus');
                return;
            }
            $('#marka_name_error').addClass('d-none').text('');

            const $btn = $(this);
            $btn.prop('disabled', true).html('<i class="bx bx-loader-alt bx-spin me-1"></i> Saving...');

            $.ajax({
                url: "{{ route('api.markas.store') }}",
                type: 'POST',
                dataType: 'json',
                xhrFields: {
                    withCredentials: true // send session cookie with AJAX
                },
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                    'Accept': 'application/json',
                },
                data: {
                    name: name
                },

                success: function(response) {
                    if (response.success) {
                        // Append the new marka as a selected option in Select2
                        const newOption = new Option(response.marka.text, response.marka.id, true,
                            true);
                        $('#marka_id').append(newOption).trigger('change');

                        bootstrap.Modal.getInstance(document.getElementById('addMarkaModal')).hide();
                        toastr.success('Marka "' + response.marka.text + '" added successfully!');
                    }
                },

                error: function(xhr) {
                    const json = xhr.responseJSON;
                    if (xhr.status === 422 && json?.errors?.name) {
                        // Show validation error inline
                        $('#marka_name_error').removeClass('d-none').text(json.errors.name[0]);
                        $('#new_marka_name').trigger('focus');
                    } else if (xhr.status === 401) {
                        toastr.error('Session expired. Please refresh the page and try again.');
                    } else {
                        toastr.error(json?.message ?? 'Something went wrong. Please try again.');
                    }
                },

                complete: function() {
                    $btn.prop('disabled', false).html('<i class="bx bx-save me-1"></i> Save');
                }
            });
        });

        // -------------------------------------------------------
        // File upload preview
        // -------------------------------------------------------
        $('#fileFiles').on('change', function() {
            $('#fileList').html('');
            Array.from(this.files).forEach(file => {
                $('#fileList').append(`
                    <div class="small text-muted mb-1">
                        <i class="bx bx-file me-1"></i>${file.name} (${(file.size / 1024).toFixed(1)} KB)
                    </div>
                `);
            });
        });
    </script>
@endpush
