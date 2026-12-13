@extends('layouts.app')
@section('title', 'Create Purchase')
@section('content')

    <div class="row mb-3 align-items-center">
        <div class="col-md-6">
            <h4 class="mb-0">Create Purchase</h4>
        </div>
        <div class="col-md-6 d-flex justify-content-end">
            <a href="{{ route('purchases.index') }}" class="btn btn-secondary">
                <span class="icon-base bx bx-arrow-back me-1"></span> Back
            </a>
        </div>
    </div>

    <div class="row">
        <form action="{{ route('purchases.store') }}" method="POST" enctype="multipart/form-data">
            <div class="row">
                <div class="card">
                    <div class="card-body">

                        @csrf

                        @include('purchases._form')

                    </div>
                </div>
                <div class="d-flex gap-2 mt-2 justify-content-end">
                    <button type="submit" class="btn btn-primary btn-sm">
                        <i class="bx bx-save"></i> Save
                    </button>
                    <a href="{{ route('purchases.index') }}" class="btn btn-secondary btn-sm"
                        onclick="return confirm('Are you sure you want to cancel? All unsaved data will be lost.')">
                        Cancel
                    </a>
                </div>
            </div>

        </form>
    </div>

@endsection
