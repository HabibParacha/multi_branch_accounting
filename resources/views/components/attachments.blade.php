<div class="card border shadow-sm">
    <div class="card-header border-bottom">
        <h5 class="mb-0">Attachments</h5>
    </div>

    <div class="card-body p-0">

        @if ($attachments->isEmpty())
            <p class="text-muted small mb-0 p-2">
                No attachments found.
            </p>
        @else
            <table class="table table-bordered mb-0">
                <thead class="table-light">
                    <tr>
                        <th style="width:110px">Preview</th>
                        <th>File</th>
                        <th style="width:120px">Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($attachments as $file)
                        @php
                            $isImage = str_starts_with($file->mime_type ?? '', 'image/');
                        @endphp

                        <tr id="attachment-row-{{ $file->id }}">

                            <td class="text-center align-middle p-1">

                                @if ($isImage)
                                    <img src="{{ $file->getFullUrl() }}" alt="{{ $file->file_name }}"
                                        style="width:100px;height:100px;object-fit:cover;border-radius:4px;cursor:pointer;"
                                        onclick="openFileModal(
                                        '{{ $file->getFullUrl() }}',
                                        '{{ $file->mime_type }}',
                                        '{{ $file->file_name }}'
                                    )">
                                @else
                                    <div class="d-flex align-items-center justify-content-center bg-light border rounded"
                                        style="width:100px;height:100px;cursor:pointer;"
                                        onclick="openFileModal(
                                        '{{ $file->getFullUrl() }}',
                                        '{{ $file->mime_type }}',
                                        '{{ $file->file_name }}'
                                    )">
                                        <span class="fw-bold small">
                                            {{ strtoupper($file->extension) }}
                                        </span>
                                    </div>
                                @endif

                            </td>

                            <td class="align-middle">
                                <div class="fw-semibold">
                                    {{ $file->file_name }}
                                </div>

                                <small class="text-muted">
                                    {{ number_format($file->size / 1024, 1) }} KB
                                </small>
                            </td>

                            <td class="align-middle text-center">

                                <button class="btn btn-sm btn-outline-primary mb-1"
                                    onclick="openFileModal(
                                        '{{ $file->getFullUrl() }}',
                                        '{{ $file->mime_type }}',
                                        '{{ $file->file_name }}'
                                    )">
                                    Open
                                </button>

                                @if ($canDelete)
                                    <button type="button" class="btn btn-sm btn-outline-danger mb-1"
                                        onclick="confirmDelete('{{ route('media.destroy', $file->id) }}')">
                                        <i class="bx bx-trash"></i>
                                    </button>
                                @endif



                            </td>

                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif

    </div>
</div>


{{-- FILE PREVIEW MODAL --}}
{{-- ===== File Preview Modal ===== --}}
<div class="modal fade" id="filePreviewModal" tabindex="-1" aria-labelledby="filePreviewLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">

            <div class="modal-header py-2">
                <h6 class="modal-title text-truncate" id="filePreviewLabel" style="max-width:80%;"></h6>
                <div class="ms-auto d-flex align-items-center gap-2">
                    <a id="modalDownloadBtn" href="#" download class="btn btn-sm btn-outline-secondary">
                        Download
                    </a>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
            </div>

            <div class="modal-body p-0 bg-secondary bg-opacity-10" style="min-height: 500px;">

                {{-- Image viewer --}}
                <div id="modalImageWrap" class="d-none h-100 d-flex align-items-center justify-content-center p-3">
                    <img id="modalImage" src="" alt="" class="img-fluid rounded"
                        style="max-height:75vh; object-fit:contain;">
                </div>

                {{-- PDF viewer --}}
                <div id="modalPdfWrap" class="d-none" style="height:75vh;">
                    <iframe id="modalPdf" src="" style="width:100%; height:100%; border:none;"></iframe>
                </div>

                {{-- Fallback for unsupported types --}}
                <div id="modalFallbackWrap" class="d-none d-flex flex-column align-items-center justify-content-center"
                    style="min-height:300px;">
                    <i class="bi bi-file-earmark fs-1 text-muted mb-3"></i>
                    <p class="text-muted mb-3">This file type cannot be previewed in the browser.</p>
                    <a id="modalFallbackDownload" href="#" download class="btn btn-primary">Download File</a>
                </div>

            </div>

        </div>
    </div>
</div>


{{-- DELETE MODAL --}}
<div class="modal fade" id="deleteAttachmentModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">Delete Attachment</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                Are you sure you want to delete this attachment?
            </div>

            <div class="modal-footer">
                <button class="btn btn-secondary" data-bs-dismiss="modal">
                    Cancel
                </button>

                <button class="btn btn-danger" id="deleteAttachmentBtn">
                    Delete
                </button>


            </div>

        </div>
    </div>
</div>
