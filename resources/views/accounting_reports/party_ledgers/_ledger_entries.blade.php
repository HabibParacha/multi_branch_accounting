        @if ($data)
            {{-- Table Card --}}
            <div class="card shadow-sm">
                <div class="card-header bg-skote d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 text-white fw-bold">
                        {{ $party1->full_name }} Ledger Report
                    </h5>

                    <h5 class="mb-0 text-white fw-bold">
                        {{ $party1->company_name }}
                    </h5>
                </div>

                <div class="card-body">
                    {{-- Report Header --}}
                    <div class="row">

                        <!-- Party Information -->
                        <div class="col-lg-8">
                            <table class="table table-borderless table-sm mb-0">
                                <tbody>
                                    <tr>
                                        <td width="150"><strong>Report Period</strong></td>
                                        <td>
                                            {{ $startDate ? date('d M, Y', strtotime($startDate)) : '-' }}
                                            <span class="mx-2 text-muted">—</span>
                                            {{ $endDate ? date('d M, Y', strtotime($endDate)) : '-' }}
                                        </td>
                                    </tr>

                                    <tr>
                                        <td><strong>Phone</strong></td>
                                        <td>{{ $party1->phone ?? '-' }}</td>
                                    </tr>

                                    <tr>
                                        <td><strong>WhatsApp</strong></td>
                                        <td>{{ $party1->whatsapp ?? '-' }}</td>
                                    </tr>

                                    <tr>
                                        <td><strong>Address</strong></td>
                                        <td>{{ $party1->address ?? '-' }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <!-- QR Code -->
                        <div class="col-lg-4 text-lg-end text-center mb-2">

                            <div class="d-inline-block border rounded-3 bg-white p-3 shadow-sm">

                                @if (!empty($qrCode))
                                    {!! $qrCode !!}
                                @else
                                    <div class="d-flex align-items-center justify-content-center border rounded"
                                        style="width:160px;height:160px;">
                                        <small class="text-muted">QR Code</small>
                                    </div>
                                @endif

                            </div>

                            <a href="{{ $url }}" class="d-block text-decoration-none mt-2 text-success">
                                <i class="mdi mdi-download me-1"></i>
                                Click Here to Download PDF
                            </a>

                        </div>

                    </div>

                    {{-- Ledger Table --}}
                    <div class="table-responsive">
                        <table id="party-ledger-table" class="table table-bordered align-middle table-sm">
                            <thead class="table-light">
                                <tr>
                                    <th>#</th>
                                    <th>Date</th>
                                    <th>Narration</th>
                                    <th class="text-end">Credit</th>
                                    <th class="text-end">Debit</th>
                                    <th class="text-end">Balance</th>
                                    <th class="text-center">Files</th>
                                </tr>
                            </thead>

                            <tbody>

                                {{-- Opening Balance --}}
                                <tr class="fw-bold">
                                    <td></td>
                                    <td></td>
                                    <td>Previous Balance</td>
                                    <td></td>
                                    <td></td>
                                    <td class="text-end">
                                        {{ number_format($openingBalance, 2) }}
                                    </td>
                                    <td></td>
                                </tr>

                                @php
                                    $balance = $openingBalance;
                                @endphp

                                @foreach ($data as $row)
                                    @php
                                        $balance += $row->credit - $row->debit;
                                    @endphp

                                    <tr class="{{ $row->is_approved ? '' : 'table-danger' }}">
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ date('d-m-Y', strtotime($row->date)) }}</td>
                                        <td>{{ $row->narration }}</td>
                                        <td class="text-end">
                                            {{ number_format($row->credit, 2) }}
                                        </td>
                                        <td class="text-end">
                                            {{ number_format($row->debit, 2) }}
                                        </td>

                                        <td class="text-end fw-semibold">
                                            {{ number_format($balance, 2) }}
                                        </td>

                                        {{-- Attachments --}}
                                        <td class="text-center">
                                            @if ($row->media->isNotEmpty())
                                                <button type="button"
                                                    class="btn btn-sm btn-outline-primary view-attachments-btn"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#attachmentModal"
                                                    data-entry-id="{{ $row->id }}"
                                                    data-narration="{{ $row->narration }}"
                                                    data-media='@json($row->media->map(fn($m) => ["url" => $m->getFullUrl(), "name" => $m->file_name, "mime" => $m->mime_type]))'>
                                                    <i class="mdi mdi-paperclip"></i>
                                                    {{ $row->media->count() }}
                                                </button>
                                            @else
                                                <span class="text-muted">—</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach

                                {{-- Closing Balance --}}
                                <tr class="table-light fw-bold">
                                    <td></td>
                                    <td></td>
                                    <td>Closing Balance</td>
                                    <td></td>
                                    <td></td>
                                    <td class="text-end">
                                        {{ number_format($balance, 2) }}
                                    </td>
                                    <td></td>
                                </tr>

                            </tbody>

                        </table>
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
        @endif

        @push('scripts')
            <script>
                $(document).ready(function() {
                    if (!$.fn.DataTable.isDataTable('#party-ledger-table')) {
                        $('#party-ledger-table').DataTable({
                            lengthChange: false,
                            paging: false,
                            info: false,
                            sort: false, // Prevents sorting from messing up the opening/closing balance rows
                            dom: '<"table-toolbar d-flex align-items-center justify-content-between mb-3"' +
                                '<"dt-length"l>' +
                                '<"dt-buttons-center"B>' +
                                '<"dt-search"f>' +
                                '>' +
                                'rt' +
                                '<"d-flex justify-content-between align-items-center mt-3"ip>',
                            buttons: [{
                                    extend: 'copy',
                                    text: 'Copy',
                                    className: 'btn-dark'
                                },
                                {
                                    extend: 'excel',
                                    text: 'Excel',
                                    className: 'btn-success',
                                    title: '{{ $fileName }}'
                                },
                                {
                                    extend: 'pdf',
                                    text: 'PDF',
                                    className: 'btn-danger',
                                    title: '{{ $fileName }}'
                                },
                                {
                                    extend: 'print',
                                    text: 'Print',
                                    className: 'btn-info',
                                    title: "{{ $fileName }}"
                                }
                            ]
                        });
                    }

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
