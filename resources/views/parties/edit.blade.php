@extends('layouts.app')
@section('title', 'Edit Party')
@section('content')

    <div class="row mb-3 align-items-center">
        <div class="col-md-6">
            <h4 class="mb-0">Edit Party</h4>
        </div>
        <div class="col-md-6 d-flex justify-content-end">
            <a href="{{ route('parties.index') }}" class="btn btn-secondary">
                <span class="icon-base bx bx-arrow-back me-1"></span> Back
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <form action="{{ route('parties.update', $party->id) }}" method="POST">
                @csrf
                @method('PUT')

                @include('parties._form')

                <div class="d-flex gap-2 mt-3">
                    <button type="submit" class="btn btn-primary">
                        <span class="icon-base bx bx-save me-1"></span> Update
                    </button>
                    <a href="{{ route('parties.index') }}" class="btn btn-secondary">Cancel</a>
                </div>

            </form>
        </div>
    </div>

@endsection

@push('scripts')
    <script>
        $(document).ready(function() {

            $('#btn-generate-party-code').on('click', function() {
                $.ajax({
                    url: '{{ route('parties.first-available-code') }}',
                    type: 'GET',
                    success: function(res) {
                        if (res.status === 'success') {
                            $('#code').val(res.code);
                        }
                    },
                    error: function() {
                        alert('Failed to generate code');
                    }
                });
            });

        });
    </script>
@endpush
