@extends('layouts.app')

@section('title', 'Journal Entry Details')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h5 class="mb-0">Journal Entry #{{ $entry->id }}</h5>
            <small class="text-muted">Complete details and attachments</small>
        </div>
        <div>
            <a href="{{ url()->previous() }}" class="btn btn-sm btn-outline-secondary me-1">Back</a>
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
                            @if ($entry->type === 'debit')
                                <i class="mdi mdi-arrow-down-bold-circle-outline text-danger me-1"></i>
                            @else
                                <i class="mdi mdi-arrow-up-bold-circle-outline text-success me-1"></i>
                            @endif
                            {{ ucfirst($entry->type) }} Entry
                        </h5>
                    </div>

                    <div class="row">

                        <div class="col-md-8 mb-3">
                            <label class="form-label">Party</label>
                            <input class="form-control" value="{{ $entry->party->full_name }}" disabled>

                        </div>

                        <div class="col-md-4 mb-3">
                            <label class="form-label">Date</label>
                            <input class="form-control text-end" value="{{ $entry->date }}" disabled>
                        </div>

                    </div>

                    <div class="mb-3">
                        <label class="form-label">Narration</label>
                        <textarea rows="2" class="form-control" placeholder="Brief description..." disabled>{{ $entry->narration }}</textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">{{ ucfirst($entry->type) }}</label>

                        <div class="input-group">
                            <span class="input-group-text">Rs</span>
                            <input class="form-control"
                                value="{{ $entry->type === 'debit' ? $entry->debit : $entry->credit }}" disabled>
                        </div>

                    </div>

                </div>

            </div>
        </div>

        {{-- Right: Attachments --}}
        <div class="offset-md-1 col-md-5">

            <x-attachments :attachments="$attachments" :canDelete="false" />

        </div>

    </div>



@endsection
