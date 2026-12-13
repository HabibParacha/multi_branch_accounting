@extends('layouts.app')

@section('title', 'Journal Entry Details')

@section('content')

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h5 class="mb-0">Journal Entry #{{ $entry->id }}</h5>
            <small class="text-muted">Complete details and attachments</small>
        </div>
        <div>
            <a href="{{ route('journal-entries.create', ['date' => $entry->date]) }}"
                class="btn btn-sm btn-outline-secondary me-1">Back</a>
            <a href="{{ route('journal-entries.index') }}" class="btn btn-sm btn-primary">All Entries</a>
        </div>
    </div>

    <div class="row g-3">

        {{-- Left: Entry Details --}}
        <div class="col-md-6">
            <div class="card">
                <div class="card-body d-flex flex-column">

                    {{-- Header --}}
                    <div class="mb-4">
                        <h5 class="mb-1">
                            <i
                                class="mdi {{ $entry->type === 'debit'
                                    ? 'mdi-arrow-down-bold-circle-outline text-danger'
                                    : 'mdi-arrow-up-bold-circle-outline text-success' }} me-1"></i>

                            {{ ucfirst($entry->type) }} Entry
                        </h5>
                    </div>
                    <form id="update-entry-form" method="POST" enctype="multipart/form-data" class="mb-4">
                        @csrf
                        @method('PUT')

                        <input type="hidden" name="type" value="{{ $entry->type }}">
                        <div class="row">

                            <div class="col-md-8 mb-3">
                                {{-- <label class="form-label">Party</label> --}}
                                <select name="party_id" class="form-select party-select select2" style="width:100%">
                                    <option value="">Select party</option>

                                    @foreach ($parties as $party)
                                        <option @selected($entry->party_id === $party->id) value="{{ $party->id }}">
                                            {{ $party->full_name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-4 mb-3">
                                <input type="date" name="date" class="form-control" value="{{ $entry->date }}">
                            </div>

                        </div>

                        <div class="mb-3">
                            <textarea name="narration" rows="2" class="form-control" placeholder="Brief description...">{{ $entry->narration }}</textarea>
                        </div>
                        @if ($entry->type === 'debit')
                            <div class="mb-3">
                                <div class="input-group">
                                    <span class="input-group-text">Rs</span>
                                    <input type="number" name="debit" class="form-control" placeholder="0.00"
                                        step="0.01" min="0" value="{{ $entry->debit }}">
                                </div>
                            </div>
                        @else
                            <div class="mb-3">
                                <div class="input-group">
                                    <span class="input-group-text">Rs</span>
                                    <input type="number" name="credit" class="form-control" placeholder="0.00"
                                        step="0.01" min="0" value="{{ $entry->credit }}">
                                </div>
                            </div>
                        @endif

                        <div class="mb-3 d-none">
                            <label class="form-label">Sensitivity</label>

                            <x-sensitivity-selector name="sensitivity" value="{{ $entry->sensitivity }}" />

                        </div>

                        <div class="mb-4">
                            <label class="form-label">Attachments</label>

                            <input type="file" name="attachments[]" id="files" class="form-control" multiple
                                accept=".pdf,.jpg,.jpeg,.png,.doc,.docx">

                            <div id="FileList" class="mt-2"></div>
                        </div>

                        <button type="button" id="update-entry"
                            class="btn {{ $entry->type === 'debit' ? 'btn-danger' : 'btn-success' }} w-100">
                            Post
                        </button>

                        @if (auth()->user()->can('unapproved_journal_entries.approve') && $entry->is_approved == '0')
                            <input type="hidden" name="is_approved" value="1">
                            <button type="button" id="approve-entry" class="btn btn-success w-100 mt-1">
                                Post and Approve
                            </button>
                        @endif
                    </form>
                </div>
            </div>
        </div>

        {{-- Right: Attachments --}}
        <div class="col-md-6">
            <x-attachments :attachments="$attachments" :canDelete="auth()->user()->can('journal_entries.media_delete')" />
        </div>

    </div>



@endsection

@push('scripts')
    <script>
        // =========================
        // AJAX Store
        // =========================
        $('#update-entry, #approve-entry').on('click', function(e) {
            e.preventDefault();

            $('button').prop('disabled', true); //disable all buttons


            let formData = new FormData($('#update-entry-form')[0]);
            let id = @json($entry->id);

            $.ajax({
                url: '{{ route('journal-entries.update', ':id') }}'.replace(':id', id),
                type: 'POST',
                data: formData,
                contentType: false,
                processData: false,
                success: function(response) {

                    // toastr.success(response.message);

                    setTimeout(() => {
                        location.reload();
                    }, 500); // reload after 2 seconds

                },
                error: function(xhr) {
                    let errors = xhr.responseJSON.errors;
                    $.each(errors, function(key, value) {
                        toastr.error(value[0]); // Display the first validation error
                    });
                }
            });
        });


        // =========================
        // File Preview
        // =========================
        $('#files').on('change', function() {

            $('#FileList').html('');

            Array.from(this.files).forEach(file => {

                $('#FileList').append(`
                    <div class="small text-muted mb-1">
                        ${file.name} (${(file.size / 1024).toFixed(1)} KB)
                    </div>
                `);
            });
        });
    </script>
@endpush
