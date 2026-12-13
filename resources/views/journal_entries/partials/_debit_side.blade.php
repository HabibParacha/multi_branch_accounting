<div class="card">
    <div class="card-body d-flex flex-column">

        {{-- Header --}}
        <div class="mb-4">
            <h5 class="mb-1">
                <i class="mdi mdi-arrow-down-bold-circle-outline text-danger me-1"></i>
                Debit Entry
            </h5>
            <p class="text-muted mb-0">
                Record an outgoing payment
            </p>
        </div>

        {{-- Debit Form --}}
        <form id="debit-entry-form" method="POST" enctype="multipart/form-data" class="mb-4">
            @csrf
            <div class="row">

                <div class="col-md-8 mb-3">
                    {{-- <label class="form-label">Party</label> --}}
                    <select name="party_id" id="debit_party_id" class="form-select party-select select2" style="width:100%">
                        <option value="">Select party</option>

                        @foreach ($parties as $party)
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
                <textarea name="narration" id="debit_narration" rows="2" class="form-control" placeholder="Brief description..."></textarea>
            </div>

            <div class="mb-3">
                <div class="input-group">
                    <span class="input-group-text">Rs</span>
                    <input type="number" name="debit" id="debit" class="form-control" placeholder="0.00" step="0.01"
                        min="0">
                </div>

            </div>

            <div class="mb-3 d-none">
                <x-sensitivity-selector name="sensitivity" value="low" />

            </div>

            @can('journal_entries.media_upload')

                <div class="mb-4">
                    <label class="form-label">Attachments</label>

                    <input type="file" name="attachments[]" id="debitFiles" class="form-control" multiple
                        accept=".pdf,.jpg,.jpeg,.png,.doc,.docx">

                    <div id="debitFileList" class="mt-2"></div>
                </div>

            @endcan

            <button type="button" id="submit-debit-entry" class="btn btn-danger w-100">
                Post Debit
            </button>
        </form>
    </div>

</div>
{{-- Recent Entries --}}
<div class="card">
    <div class="card-body d-flex flex-column">
        <h4 class="mb-3">Debit Entries</h4>

        <table id="debit-entries-table" class="table table-bordered dt-responsive table-sm" width="100%">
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
        var debitEntriesTable = '';

        $(document).ready(function() {

            debitEntriesTable = $('#debit-entries-table').DataTable({
                processing: true,
                serverSide: true,
                paging: false,
                // searching: false,
                ordering: false,
                // info: false, 
                ajax: {
                    url: "{{ route('journal-entries.index') }}",
                    data: function(d) {
                        d.date = $('#date').val();
                        d.type = 'debit';
                    }
                },
                columns: [{
                        data: 'party.full_name',
                        name: 'party.full_name'
                    },
                    {
                        data: 'narration',
                        name: 'narration'
                    },
                    {
                        data: 'debit',
                        name: 'debit',
                        className: 'text-end'
                    },

                    {
                        data: 'action',
                        name: 'action',
                        orderable: false,
                        searchable: false
                    }
                ]
            });

            // =========================
            // File Preview
            // =========================
            $('#debitFiles').on('change', function() {

                $('#debitFileList').html('');

                Array.from(this.files).forEach(file => {

                    $('#debitFileList').append(`
                    <div class="small text-muted mb-1">
                        ${file.name} (${(file.size / 1024).toFixed(1)} KB)
                    </div>
                `);
                });
            });

            // =========================
            // AJAX Store
            // =========================
            let isSubmittingDebit = false;

            $('#submit-debit-entry').on('click', function(e) {
                e.preventDefault();

                if (isSubmittingDebit) return;

                isSubmittingDebit = true;

                const $btn = $(this);
                const $form = $('#debit-entry-form');

                let formData = new FormData($form[0]);
                formData.append('type', 'debit');
                formData.append('date', $('#date').val());

                $btn.prop('disabled', true)
                    .html('<i class="fa fa-spinner fa-spin"></i> Saving...');

                $.ajax({
                    url: '{{ route('journal-entries.store') }}',
                    method: 'POST',
                    data: formData,
                    contentType: false,
                    processData: false,

                    success: function(response) {
                        debitEntriesTable.ajax.reload(null, false);
                        resetDebitEntryForm();
                        focusDebitPartySelect2();
                        // toastr.success(response.message || 'Debit entry saved successfully.');
                    },

                    error: function(xhr) {
                    let errors = xhr.responseJSON.errors;
                        $.each(errors, function(key, value) {
                            toastr.error(value[0]);  // Display the first validation error
                        });
                    },

                    complete: function() {
                        isSubmittingDebit = false;

                        $btn.prop('disabled', false)
                            .html('Post Debit');
                    }
                });
            });

            function resetDebitEntryForm() {
                $('#debit-entry-form')[0].reset();
                $('#debitFileList').html('');
                $('#debit-entry-form .select2').val(null).trigger('change');
            }

            function focusDebitPartySelect2() {

                $('#debit_party_id')
                    .next('.select2')
                    .find('.select2-selection')
                    .focus();
            }
        });
    </script>
@endpush
