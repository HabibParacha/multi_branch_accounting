@extends('layouts.app')

@section('content')
    <div class="container-fluid">
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Filter Form --}}
        <form action="{{ route('accounting-reports.day-book.index') }}" method="GET">
            <div class=" mb-3">
                <div class="row g-3 align-items-end">

                    <div class="col-md-8">
                        <div class="row g-3 align-items-end">

                            <div class="col-md-3">
                                <label class="form-label">Start Date</label>
                                <input type="date" name="start_date" id="start_date"
                                    class="form-control @error('start_date') is-invalid @enderror"
                                    value="{{ request('start_date', date('Y-m-d')) }}">
                            </div>

                            <div class="col-md-3" id="endDateWrapper" style="display: none;">
                                <label class="form-label">End Date</label>
                                <input type="date" name="end_date" id="end_date"
                                    class="form-control @error('end_date') is-invalid @enderror"
                                    value="{{ request('end_date', '') }}">
                            </div>

                            <div class="col-md-3">
                                <label class="form-label">
                                    <input type="checkbox" name="multiple_dates" id="multiple_dates" value="1"
                                        {{ request('multiple_dates') ? 'checked' : '' }}>
                                    Multiple Dates
                                </label>
                            </div>

                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="col-md-4">
                        <div class="d-flex gap-2 justify-content-end">
                            <button type="submit" class="btn btn-primary px-4">
                                <i class="mdi mdi-magnify"></i>
                                Search
                            </button>
                            @if ($debitJournalEntries->isNotEmpty() || $creditJournalEntries->isNotEmpty())
                                <a href="{{ route('accounting-reports.day-book.pdf', request()->query()) }}"
                                    class="btn btn-success px-4">
                                    <i class="mdi mdi-download"></i>
                                    Download
                                </a>
                            @endif
                        </div>
                    </div>

                </div>
            </div>
        </form>

        <div class="card shadow-sm">
            <div class="col-md-12">

                <div class="table-responsive">
                    <table class="table table-bordered align-middle">
                        <thead>
                            <tr class="table-light">
                                <th style="width:10%">Date</th>
                                <th style="width:15%">Party</th>
                                <th style="width:46%">Narration</th>
                                <th style="width:10%" class="text-end">Credit</th>
                                <th style="width:10%" class="text-end">Debit</th>
                                <th style="width:4%" class="text-center">Files</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($creditJournalEntries as $entry)
                                <tr class="{{ $entry->is_approved ? '' : 'table-danger' }}">
                                    <td style="color:#006039">{{ date('d-m-Y', strtotime($entry->date)) }}</td>
                                    <td style="color:#006039">{{ $entry->party->full_name ?? '' }}</td>
                                    <td style="color:#006039">{{ $entry->narration }}</td>
                                    <td class="text-end" style="color:#006039">{{ number_format($entry->credit, 2) }}</td>
                                    <td class="text-end" style="color:#006039"></td>
                                    <td class="text-center">
                                        @if ($entry->media->isNotEmpty())
                                            <button type="button"
                                                class="btn btn-sm btn-outline-primary view-attachments-btn"
                                                data-bs-toggle="modal"
                                                data-bs-target="#attachmentModal"
                                                data-narration="{{ $entry->narration }}"
                                                data-media='@json($entry->media->map(fn($m) => ["url" => $m->getFullUrl(), "name" => $m->file_name, "mime" => $m->mime_type]))'>
                                                <i class="mdi mdi-paperclip"></i>
                                                {{ $entry->media->count() }}
                                            </button>
                                        @else
                                            <span class="text-muted">—</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach

                            @foreach ($debitJournalEntries as $entry)
                                <tr class="{{ $entry->is_approved ? '' : 'table-danger' }}">
                                    <td style="color:#db1010ff">{{ date('d-m-Y', strtotime($entry->date)) }}</td>
                                    <td style="color:#db1010ff">{{ $entry->party->full_name ?? '' }}</td>
                                    <td style="color:#db1010ff">{{ $entry->narration }}</td>
                                    <td class="text-end" style="color:#db1010ff"></td>
                                    <td class="text-end" style="color:#db1010ff">{{ number_format($entry->debit, 2) }}</td>
                                    <td class="text-center">
                                        @if ($entry->media->isNotEmpty())
                                            <button type="button"
                                                class="btn btn-sm btn-outline-primary view-attachments-btn"
                                                data-bs-toggle="modal"
                                                data-bs-target="#attachmentModal"
                                                data-narration="{{ $entry->narration }}"
                                                data-media='@json($entry->media->map(fn($m) => ["url" => $m->getFullUrl(), "name" => $m->file_name, "mime" => $m->mime_type]))'>
                                                <i class="mdi mdi-paperclip"></i>
                                                {{ $entry->media->count() }}
                                            </button>
                                        @else
                                            <span class="text-muted">—</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- ==================== SUMMARY FOOTER ==================== -->
            <div class="card-footer bg-light">
                <div class="row text-center">
                    <div class="col-md-3">
                        <strong>Previous Balance</strong><br>
                        <span class="fs-5">{{ number_format($openingBalance ?? 0, 2) }}</span>
                    </div>
                    <div class="col-md-3">
                        <strong>Total Credit</strong><br>
                        <span class="fs-5 text-success">{{ number_format($totalCredit ?? 0, 2) }}</span>
                    </div>
                    <div class="col-md-3">
                        <strong>Total Debit</strong><br>
                        <span class="fs-5 text-danger">{{ number_format($totalDebit ?? 0, 2) }}</span>
                    </div>
                    <div class="col-md-3">
                        <strong>New Balance</strong><br>
                        <span class="fs-5 fw-bold">{{ number_format($newBalance ?? 0, 2) }}</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Attachment Viewer Modal --}}
        <div class="modal fade" id="attachmentModal" tabindex="-1" aria-labelledby="attachmentModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="attachmentModalLabel">
                            <i class="mdi mdi-paperclip me-1"></i>
                            Attachments
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <p class="text-muted mb-3" id="attachmentModalNarration"></p>
                        <div id="attachmentModalBody" class="row g-3">
                            {{-- Populated by JS --}}
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>

    </div>
@endsection
@push('scripts')
    <script>
        $(document).ready(function() {

            function toggleEndDate() {
                if ($('#multiple_dates').is(':checked')) {
                    $('#endDateWrapper').show();
                } else {
                    $('#endDateWrapper').hide();
                    $('#end_date').val('');
                }
            }

            // Run on page load
            toggleEndDate();

            // Run when checkbox changes
            $('#multiple_dates').on('change', function() {
                toggleEndDate();
            });

            // Attachment Modal: populate on open
            $(document).on('click', '.view-attachments-btn', function () {
                var narration = $(this).data('narration');
                var media    = $(this).data('media');

                $('#attachmentModalNarration').text('Narration: ' + narration);

                var $body = $('#attachmentModalBody').empty();

                if (!media || media.length === 0) {
                    $body.html('<p class="text-muted">No attachments found.</p>');
                    return;
                }

                $.each(media, function (i, file) {
                    var isImage = file.mime && file.mime.startsWith('image/');
                    var isPdf   = file.mime === 'application/pdf';
                    var col = $('<div class="col-md-4 col-sm-6"></div>');

                    if (isImage) {
                        col.html(
                            '<div class="card h-100 shadow-sm">' +
                                '<a href="' + file.url + '" target="_blank">' +
                                    '<img src="' + file.url + '" class="card-img-top" ' +
                                        'style="max-height:250px;object-fit:contain;background:#f8f9fa;padding:4px;" ' +
                                        'alt="' + file.name + '">' +
                                '</a>' +
                                '<div class="card-body py-2 px-3">' +
                                    '<p class="card-text small text-truncate mb-1" title="' + file.name + '">' + file.name + '</p>' +
                                    '<a href="' + file.url + '" target="_blank" class="btn btn-sm btn-outline-primary w-100">' +
                                        '<i class="mdi mdi-open-in-new me-1"></i>Open Full Size' +
                                    '</a>' +
                                '</div>' +
                            '</div>'
                        );
                    } else if (isPdf) {
                        col.html(
                            '<div class="card h-100 shadow-sm">' +
                                '<div class="card-body d-flex flex-column align-items-center justify-content-center py-4">' +
                                    '<i class="mdi mdi-file-pdf-box text-danger" style="font-size:60px;"></i>' +
                                    '<p class="small text-truncate mt-2 mb-3 w-100 text-center" title="' + file.name + '">' + file.name + '</p>' +
                                    '<a href="' + file.url + '" target="_blank" class="btn btn-sm btn-outline-danger">' +
                                        '<i class="mdi mdi-open-in-new me-1"></i>Open PDF' +
                                    '</a>' +
                                '</div>' +
                            '</div>'
                        );
                    } else {
                        col.html(
                            '<div class="card h-100 shadow-sm">' +
                                '<div class="card-body d-flex flex-column align-items-center justify-content-center py-4">' +
                                    '<i class="mdi mdi-file-document-outline text-secondary" style="font-size:60px;"></i>' +
                                    '<p class="small text-truncate mt-2 mb-3 w-100 text-center" title="' + file.name + '">' + file.name + '</p>' +
                                    '<a href="' + file.url + '" target="_blank" download class="btn btn-sm btn-outline-secondary">' +
                                        '<i class="mdi mdi-download me-1"></i>Download' +
                                    '</a>' +
                                '</div>' +
                            '</div>'
                        );
                    }

                    $body.append(col);
                });
            });

        });
    </script>
@endpush
