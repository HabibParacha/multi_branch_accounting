@extends('layouts.app')
@section('title', 'Edit Purchase')
@section('content')

    <div class="row mb-3 align-items-center">
        <div class="col-md-6">
            <h4 class="mb-0">Edit Purchase</h4>
        </div>
        <div class="col-md-6 d-flex justify-content-end">
            <a href="{{ route('purchases.index') }}" class="btn btn-secondary">
                <span class="icon-base bx bx-arrow-back me-1"></span> Back
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8">
            <form action="{{ route('purchases.update', $purchase->id) }}" method="POST" enctype="multipart/form-data">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">

                            @csrf
                            @method('PUT')

                            @include('purchases._form')

                        </div>
                    </div>
                    <div class="d-flex gap-2 mt-2 justify-content-end">
                        <button type="submit" class="btn btn-primary btn-sm">
                            <i class="bx bx-save"></i> Update
                        </button>
                        <a href="{{ route('purchases.index') }}" class="btn btn-secondary btn-sm"
                            onclick="return confirm('Are you sure you want to cancel? All unsaved data will be lost.')">
                            Cancel
                        </a>
                    </div>
                </div>
            </form>
        </div>
        @can(auth()->user()->can('purchases.media_view'))
        <div class="col-md-4">
            <x-attachments :attachments="$attachments" :canDelete="auth()->user()->can('purchases.media_delete')"  />
        </div>
        @endcan
    </div>

    <div class="row mt-4">
         <!-- Timelines Card -->
            <div class="card mt-3">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Timelines</h5>
                    <button type="button" class="btn btn-primary btn-sm" id="btn-add-timeline">
                        <i class="bx bx-plus"></i> Add
                    </button>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped" id="timelines-table" style="width:100%">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Description</th>
                                    <th>Created By</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                        </table>
                    </div>
                </div>
            </div>
    </div>

    <!-- Timeline Modal -->
    <div id="timeline-modal" class="modal fade" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="timeline-modal-title">Add Timeline</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="timeline-modal-form">
                        <input type="hidden" name="id" id="timeline_id">
                        <input type="hidden" name="purchase_id" value="{{ $purchase->id }}">
                        
                        <div class="mb-3">
                            <label class="form-label">Date <span class="text-danger">*</span></label>
                            <input type="date" name="date" value="{{ date('Y-m-d') }}" id="timeline_date" class="form-control" required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Description</label>
                            <textarea name="description" id="timeline_description" class="form-control" rows="3"></textarea>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" id="submit-timeline-modal-btn" class="btn btn-primary">Save</button>
                </div>
            </div>
        </div>
    </div>

@endsection

@push('scripts')
<script>
$(document).ready(function() {

    let timelinesTable = $('#timelines-table').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: "{{ route('purchase-timelines.index') }}",
            data: function (d) {
                d.purchase_id = "{{ $purchase->id }}";
            }
        },
        columns: [
            { data: 'date', name: 'date' },
            { data: 'description', name: 'description' },
            { data: 'created_by', name: 'created_by', orderable: false, searchable: false },
            { data: 'actions', name: 'actions', orderable: false, searchable: false }
        ]
    });

    $('#btn-add-timeline').click(function() {
        $('#timeline-modal-form')[0].reset();
        $('#timeline_id').val('');
        $('#timeline-modal-title').text('Add Timeline');
        $('#timeline-modal').modal('show');
    });

    $('#submit-timeline-modal-btn').click(function() {
        let formData = new FormData($('#timeline-modal-form')[0]);
        let btn = $(this);
        btn.prop('disabled', true).text('Saving...');
        
        $.ajax({
            url: "{{ route('purchase-timelines.store') }}",
            type: "POST",
            data: formData,
            processData: false,
            contentType: false,
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                $('#timeline-modal').modal('hide');
                // timelinesTable.ajax.reload(null, false); // Reload without resetting pagination
                btn.prop('disabled', false).text('Save');
                window.location.href = "{{ route('purchases.edit', $purchase->id) }}";
            },
            error: function(xhr) {
                btn.prop('disabled', false).text('Save');
                if(xhr.status === 422) {
                    alert('Please fill all required fields.');
                } else {
                    alert('An error occurred.');
                }
            }
        });
    });

    $(document).on('click', '.btn-edit-timeline', function() {
        let id = $(this).data('id');
        let url = "{{ route('purchase-timelines.edit', ':id') }}".replace(':id', id);
        
        $.ajax({
            url: url,
            type: "GET",
            success: function(response) {
                $('#timeline_id').val(response.id);
                $('#purchase_id').val(response.purchase_id);
                $('#timeline_date').val(response.date);
                $('#timeline_description').val(response.description);
                $('#timeline-modal-title').text('Edit Timeline');
            },
            error: function() {
                alert('Failed to fetch data.');
            }
        }); 
       $('#timeline-modal').modal('show');
    });

    $(document).on('click', '.btn-delete-timeline', function() {
        if(confirm('Are you sure you want to delete this timeline?')) {
            let id = $(this).data('id');
            let url = "{{ route('purchase-timelines.destroy', ':id') }}".replace(':id', id);
            
            $.ajax({
                url: url,
                type: "DELETE",
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function(response) {
                    timelinesTable.ajax.reload(null, false); // Reload without resetting pagination
                }
            });
        }
    });
});
</script>
@endpush
