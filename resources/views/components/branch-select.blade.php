@php
    // Check if there is only one branch
    $hasMultipleBranches = $branches->count() > 1;

    // Auto-select the only branch or keep old selection
    $selectedBranch = !$hasMultipleBranches ? $branches->first()->id : old('branch_id', $selected);
@endphp

<div class="{{ $visible ? '' : 'd-none' }}">
    <label class="form-label" for="branch_id">Branch</label>
    <select name="branch_id" {{ $attributes->merge(['class' => 'form-select']) }}>
        @if($hasMultipleBranches)
            <option value="">Select Branch</option>
        @endif

        @foreach($branches as $branch)
            <option value="{{ $branch->id }}"
                @selected($selectedBranch == $branch->id)>
                {{ $branch->name }}
            </option>
        @endforeach
    </select>
</div>