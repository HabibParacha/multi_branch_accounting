<!-- JAVASCRIPT -->
<script src="{{ asset('assets/libs/jquery/jquery.min.js') }}"></script>
<script src="{{ asset('assets/libs/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('assets/libs/metismenu/metisMenu.min.js') }}"></script>
<script src="{{ asset('assets/libs/simplebar/simplebar.min.js') }}"></script>
<script src="{{ asset('assets/libs/node-waves/waves.min.js') }}"></script>

<script src="{{ asset('assets/libs/select2/js/select2.min.js') }}"></script>
<script src="{{ asset('assets/libs/bootstrap-datepicker/js/bootstrap-datepicker.min.js') }}"></script>
<script src="{{ asset('assets/libs/spectrum-colorpicker2/spectrum.min.js') }}"></script>
<script src="{{ asset('assets/libs/bootstrap-timepicker/js/bootstrap-timepicker.min.js') }}"></script>
<script src="{{ asset('assets/libs/bootstrap-touchspin/jquery.bootstrap-touchspin.min.js') }}"></script>
<script src="{{ asset('assets/libs/bootstrap-maxlength/bootstrap-maxlength.min.js') }}"></script>
<script src="{{ asset('assets/libs/@chenfengyuan/datepicker/datepicker.min.js') }}"></script>

<!-- form advanced init -->
<script src="{{ asset('assets/js/pages/form-advanced.init.js') }}"></script>
<script src="{{ asset('assets/js/app.js') }}"></script>

<!-- Required datatable js -->
<script src="{{ asset('assets/libs/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('assets/libs/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>

<!-- DataTables Buttons -->
<script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.bootstrap4.min.js"></script>

<!-- Excel -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>

<!-- PDF -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>

<!-- Export Buttons -->
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.print.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.colVis.min.js"></script>
<!-- Toastr JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

<script>
    toastr.options = {
        "closeButton": true,
        "progressBar": true,
        "positionClass": "toast-top-right",
        "timeOut": "3000"
    };

    $('.modal').on('shown.bs.modal', function() {
        $(this).find('.select2').select2({
            dropdownParent: $(this) // Ensures dropdown appears inside the correct modal
        });
    });
</script>


<script>
    function openFileModal(url, mimeType, fileName) {

        // Reset all panels
        $('#modalImageWrap').addClass('d-none');
        $('#modalPdfWrap').addClass('d-none');
        $('#modalFallbackWrap').addClass('d-none');

        // Clear previous src
        $('#modalImage').attr('src', '');
        $('#modalPdf').attr('src', '');

        // Set title & download links
        $('#filePreviewLabel').text(fileName);
        $('#modalDownloadBtn').attr('href', url);
        $('#modalFallbackDownload').attr('href', url);

        // Show correct preview type
        if (mimeType.startsWith('image/')) {

            $('#modalImage').attr('src', url);
            $('#modalImageWrap').removeClass('d-none');

        } else if (mimeType === 'application/pdf') {

            $('#modalPdf').attr('src', url + '#toolbar=1&navpanes=0');
            $('#modalPdfWrap').removeClass('d-none');

        } else {

            $('#modalFallbackWrap').removeClass('d-none');
        }

        // Open Bootstrap modal
        const modal = new bootstrap.Modal($('#filePreviewModal')[0]);
        modal.show();

        // Clean up on close (avoid stale content / memory usage)
        $('#filePreviewModal').one('hidden.bs.modal', function() {
            $('#modalPdf').attr('src', '');
            $('#modalImage').attr('src', '');
        });
    }
</script>


@stack('scripts')
