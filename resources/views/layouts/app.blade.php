<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />

    <title>{{ $title ?? env('APP_NAME') }}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <meta content="Premium Multipurpose Admin & Dashboard Template" name="description" />
    <meta content="Themesbrand" name="author" />
    <!-- App favicon -->
    <link rel="shortcut icon" href="{{ asset('assets/images/favicon.ico') }}">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@700&display=swap" rel="stylesheet">

    @include('layouts.partials.head')
    <style>
        .bg-skote {
            background-color: #2a3042;
            color: #e9ecef;
        }

        .unapproved-entry {
            background-color: #fff3cd;
        }
    </style>

    @stack('styles')

</head>

<body data-sidebar="dark">

    <!-- <body data-layout="horizontal" data-topbar="dark"> -->

    <div id="layout-wrapper">

        @include('layouts.partials.header')

        @include('layouts.partials.sidebar')

        <!-- ============================================================== -->
        <!-- Start right Content here -->
        <!-- ============================================================== -->
        <div class="main-content">

            <div class="page-content">
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif
                @if ($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        @foreach ($errors->all() as $error)
                            <div>{{ $error }}</div>
                        @endforeach
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif





                <div class="container-fluid">



                    <!-- start page title -->
                    @yield('content')
                    <!-- end page title -->

                </div> <!-- container-fluid -->
            </div>
            <!-- End Page-content -->


            <footer class="footer">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-sm-6">
                            {{ date('Y') }} © Tijarat ERP.
                        </div>
                        <div class="col-sm-6">
                            <div class="text-sm-end d-none d-sm-block">
                                Powered by <a href="https://tijaraterp.com" target="_blank"
                                    rel="noopener noreferrer">Tijarat ERP</a>
                            </div>
                        </div>
                    </div>
                </div>
            </footer>
        </div>
    </div>

    @include('layouts.partials.footer')

</body>





{{-- Global Delete Confirmation Modal --}}
<div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header border-bottom">
                <div class="d-flex align-items-center gap-2">
                    <div class="rounded-circle bg-danger bg-opacity-10 d-flex align-items-center justify-content-center"
                        style="width:36px; height:36px;">
                        <i class="ti ti-trash text-danger fs-5"></i>
                    </div>
                    <h5 class="modal-title mb-0" id="deleteModalLabel">Confirm Delete</h5>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body">
                <p id="deleteModalMessage" class="mb-0 text-muted">
                    Are you sure you want to delete this record? This action cannot be undone.
                </p>
            </div>

            <div class="modal-footer border-top">
                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-danger btn-sm" id="deleteConfirmBtn">
                    <i class="ti ti-trash me-1"></i> Yes, Delete
                </button>
            </div>

        </div>
    </div>
</div>

<script>
    let _deleteUrl = null;

    function confirmDelete(url, message) {
        _deleteUrl = url;
        document.getElementById('deleteModalMessage').textContent =
            message || 'Are you sure you want to delete this record? This action cannot be undone.';
        new bootstrap.Modal(document.getElementById('deleteModal')).show();
    }

    document.getElementById('deleteConfirmBtn').addEventListener('click', function() {
        if (!_deleteUrl) return;

        $.ajax({
            url: _deleteUrl,
            type: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: () => location.reload(),
            error: function(xhr) {
                let message = xhr.responseJSON?.message || 'Something went wrong.';
                toastr.error(message);
            }
        });
    });
</script>

<script>
    $(document).ready(function() {
        $('.branch-switch-link').on('click', function(e) {
            e.preventDefault();

            const $link = $(this);
            const url = $link.data('url');
            const $menu = $('#branch-switcher-menu');
            const $label = $('#current-branch-label');

            $.ajax({
                    url: url,
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                    },
                    dataType: 'json',
                    beforeSend: function() {
                        $link.addClass('disabled');
                        $label.text('Switching...');
                    },
                })
                .done(function(data) {
                    if (!data.success) return;

                    // Update label
                    $label.text(data.branch ? data.branch.name : 'All Branches');

                    // Update active state
                    $menu.find('.branch-switch-link').removeClass('active');
                    $link.addClass('active');

                    // Let branch-scoped pages react, otherwise fall back to reload
                    if (typeof window.onBranchSwitched === 'function') {
                        window.onBranchSwitched(data.branch);
                    } else {
                        window.location.reload();
                    }
                })
                .fail(function() {
                    alert('Failed to switch branch. Please try again.');
                })
                .always(function() {
                    $link.removeClass('disabled');
                });
        });
    });
</script>

</html>
