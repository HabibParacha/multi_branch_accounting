<div class="card">
    <div class="card-body d-flex flex-column">

        {{-- Header --}}
        <div class="mb-4">
            <h5 class="mb-1">
                <i class="mdi mdi-arrow-up-bold-circle-outline text-success me-1"></i>
                Credit Entry
            </h5>
            <p class="text-muted mb-0">
                Record an outgoing payment
            </p>
        </div>

        {{-- Credit Form --}}
        <form id="credit-entry-form" method="POST" enctype="multipart/form-data" class="mb-4" >
            @csrf
            <div class="row">
    
                <div class="col-md-8 mb-3">
                    {{-- <label class="form-label">Party</label> --}}
                    <select name="party_id" id="credit_party_id" class="form-select party-select select2" style="width:100%">
                        <option value="">Select party</option>

                        @foreach($parties as $party)
                            <option value="{{ $party->id }}">
                                {{ $party->code }} - {{ $party->full_name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-4 mb-3">
                    <input type="date" class="form-control text-end" value="{{ $date }}" disabled>
                </div>

            </div>

            <div class="mb-3">
                <textarea name="narration" id="credit_narration" rows="2" class="form-control" placeholder="Brief description..."></textarea>
            </div>

            <div class="mb-3">
                <div class="input-group">
                    <span class="input-group-text">Rs</span>
                    <input type="number" name="credit" id="credit" class="form-control" placeholder="0.00" step="0.01" min="0">
                </div>

            </div>

            <div class="mb-3 d-none">
                <label class="form-label">Sensitivity</label>

                <x-sensitivity-selector name="sensitivity" value="low" />

            </div>

            @can('journal_entries.media_upload')

                <div class="mb-4">
                    <label class="form-label">Attachments</label>

                    <input
                        type="file"
                        name="attachments[]"
                        id="creditFiles"
                        class="form-control"
                        multiple
                        accept=".pdf,.jpg,.jpeg,.png,.doc,.docx"
                    >

                    <div id="creditFileList" class="mt-2"></div>
                </div>

            @endcan

            <button type="button" id="submit-credit-entry" class="btn btn-success w-100">
                Post Credit
            </button>
        </form>
    </div>
    
</div>
{{-- Recent Entries --}}
<div class="card ">
    <div class="card-body d-flex flex-column">
        <h4 class="mb-3">Credit Entries</h4>

        <table id="credit-entries-table" class="table table-bordered dt-responsive table-sm" width="100%">
            <thead>
                <tr>
                    <th style="width: 20%">Party</th>
                    <th style="width: 45%">Narration</th>
                    <th style="width: 20%">Debit</th>
                    <th style="width: 15%">Actions</th>
                </tr>
            </thead>
            <tbody></tbody>
        </table>
    </div>
</div>


@push('scripts')
<script>

    var creditEntriesTable = '';

    $(document).ready(function () {

        creditEntriesTable = $('#credit-entries-table').DataTable({
            processing: true,
            serverSide: true,
            paging: false,
            // searching: false,
            ordering: false,
            // info: false, 
            ajax: {
                url: "{{ route('journal-entries.index') }}",
                data: function (d) {
                    d.date = $('#date').val();
                    d.type = 'credit';
                }
            },
            columns: [
                { data: 'party.full_name', name: 'party.full_name' },
                { data: 'narration', name: 'narration' },
                { data: 'credit', name: 'credit', className:'text-end' },
                
                { data: 'action', name: 'action', orderable: false, searchable: false }
            ]
        });

        // =========================
        // File Preview
        // =========================
        $('#creditFiles').on('change', function () {

            $('#creditFileList').html('');

            Array.from(this.files).forEach(file => {

                $('#creditFileList').append(`
                    <div class="small text-muted mb-1">
                        ${file.name} (${(file.size / 1024).toFixed(1)} KB)
                    </div>
                `);
            });
        });

        // =========================
        // AJAX Store
        // =========================
        let isSubmittingCredit = false;
        $('#submit-credit-entry').on('click', function(e) {
            e.preventDefault();

            if (isSubmittingCredit) return;

            isSubmittingCredit = true;

            const $btn = $(this);
            const $form = $('#credit-entry-form');
            $btn.prop('disabled', true)
                .html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Posting...');
            
            let formData = new FormData($form[0]);
            formData.append('type', 'credit');
            formData.append('date', $('#date').val());

            $.ajax({
                url: '{{ route("journal-entries.store") }}', 
                type: 'POST',
                data: formData,
                contentType: false,       
                processData: false,       
                success: function(response) {
                
                    creditEntriesTable.ajax.reload();
                    resetCreditEntryForm();
                    focusCreditPartySelect2();
                    // toastr.success(response.message || 'Credit entry saved successfully.');                    
                },
                error: function(xhr) {
                    let errors = xhr.responseJSON.errors;
                    $.each(errors, function(key, value) {
                        toastr.error(value[0]);  // Display the first validation error
                    });
                },  
                complete: function() {
                    isSubmittingCredit = false;
                    $btn.prop('disabled', false)
                            .html('Post Credit');
                }
            });
        });

        function resetCreditEntryForm() {
            $('#credit-entry-form')[0].reset();
            $('#creditFileList').html('');
            $('#credit-entry-form .select2').val(null).trigger('change');
        }

        function focusCreditPartySelect2() {  
            $('#credit_party_id')
                .next('.select2')
                .find('.select2-selection')
                .focus();
        }
    });
</script>
@endpush