@extends('layouts.app')

@section('title', 'Journal Entries')

@section('content')
    <style>
        /* All inputs, textareas, selects */
        input:focus,
        textarea:focus,
        select:focus,
        .form-control:focus,
        .form-select:focus {
            border-color: #000080 !important;
            /* Navy Blue */
            box-shadow: 0 0 0 .25rem rgba(0, 0, 128, .25) !important;
            outline: none;
        }

        /* Select2 */
        .select2-container--default.select2-container--focus .select2-selection--single,
        .select2-container--default.select2-container--open .select2-selection--single {
            border-color: #000080 !important;
            box-shadow: 0 0 0 .25rem rgba(0, 0, 128, .25) !important;
        }

        /* Images (when focused, e.g. clickable images) */
        img:focus {
            border: 2px solid #000080 !important;
            box-shadow: 0 0 0 .25rem rgba(0, 0, 128, .25) !important;
            outline: none;
        }
    </style>

    <div class="row mb-3 align-items-center">

        <!-- Left Side -->
        <div class="col-md-6">
            <div class="page-title-box">
                <h4 class="mb-0">Journal Entry</h4>
            </div>
        </div>

        <!-- Right Side -->
        <div class="col-md-6">
            <div class="d-flex justify-content-md-end align-items-center gap-3 flex-wrap">

                <div class="btn-group" role="group">
                    <button type="button" id="creditBtn" class="btn btn-success active">
                        Credit
                    </button>

                    <button type="button" id="debitBtn" class="btn btn-outline-danger">
                        Debit
                    </button>
                </div>

                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#changeDateModal">
                    Change Date
                </button>

            </div>
        </div>

    </div>

    <div class="row">
        <div class="col-6">
            @include('journal_entries.partials._credit_side')
        </div>
        <div class="col-6">
            @include('journal_entries.partials._debit_side')
        </div>
    </div>


    <!-- Modal -->
    <div class="modal fade" id="changeDateModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title">Change Journal Date</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <label class="form-label">Select New Date</label>
                    <input type="date" id="date" value="{{ $date }}" class="form-control">
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        Cancel
                    </button>

                    <button type="button" class="btn btn-success" id="btnChangeDate">
                        Change
                    </button>
                </div>

            </div>
        </div>
    </div>

@endsection

@push('scripts')
    <script>
        $(document).ready(function() {

            let activeSide = 'credit';

            function updateSide(side) {

                activeSide = side;

                if (side === 'credit') {

                    // Button styles
                    $('#creditBtn')
                        .removeClass('btn-outline-success')
                        .addClass('btn-success active');

                    $('#debitBtn')
                        .removeClass('btn-danger active')
                        .addClass('btn-outline-danger');

                    // Enable / Disable fields
                    $('#credit').prop('disabled', false);
                    $('#debit').prop('disabled', true);

                    $('#credit_narration').prop('disabled', false);
                    $('#debit_narration').prop('disabled', true);

                    $('#credit_party_id').prop('disabled', false);
                    $('#debit_party_id').prop('disabled', true);

                    // Focus Credit Select2
                    $('#credit_party_id').select2('focus');

                } else {

                    // Button styles
                    $('#debitBtn')
                        .removeClass('btn-outline-danger')
                        .addClass('btn-danger active');

                    $('#creditBtn')
                        .removeClass('btn-success active')
                        .addClass('btn-outline-success');

                    // Enable / Disable fields
                    $('#debit').prop('disabled', false);
                    $('#credit').prop('disabled', true);

                    $('#debit_narration').prop('disabled', false);
                    $('#credit_narration').prop('disabled', true);

                    $('#debit_party_id').prop('disabled', false);
                    $('#credit_party_id').prop('disabled', true);

                    // Focus Debit Select2
                    $('#debit_party_id').select2('focus');
                }
            }

            function focusActiveParty() {

                if (activeSide === 'credit') {

                    $('#credit_party_id')
                        .next('.select2')
                        .find('.select2-selection')
                        .focus();

                } else {

                    $('#debit_party_id')
                        .next('.select2')
                        .find('.select2-selection')
                        .focus();

                }
            }


            // Default
            updateSide('credit');

            // Button Clicks
            $('#creditBtn').on('click', function() {
                updateSide('credit');
            });

            $('#debitBtn').on('click', function() {
                updateSide('debit');
            });

            // Submit on Enter only from active amount field
            $('#credit, #debit').on('keydown', function(e) {

                if (e.key !== 'Enter') {
                    return;
                }

                e.preventDefault();

                if (activeSide === 'credit' && this.id === 'credit') {
                    $('#submit-credit-entry').trigger('click');
                }

                if (activeSide === 'debit' && this.id === 'debit') {
                    $('#submit-debit-entry').trigger('click');
                }
            });

            // Change Date
            $('#btnChangeDate').on('click', function() {

                let date = $('#date').val();

                window.location.href = "{{ route('journal-entries.create') }}" + '?date=' + date;

            });

        });
    </script>
@endpush
