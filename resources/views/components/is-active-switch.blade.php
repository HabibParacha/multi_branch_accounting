<div class="{{ $wrapperClass }}">
    
    <label class="form-label">{{ $label }}</label>

    <div class="form-check form-switch form-switch-md" dir="ltr">

        {{-- Hidden field for unchecked value --}}
        <input type="hidden" name="{{ $name }}" value="0">

        <input
            class="form-check-input"
            type="checkbox"
            role="switch"
            id="{{ $id }}"
            name="{{ $name }}"
            value="1"
            {{ $checked ? 'checked' : '' }}
        >

        <label class="form-check-label" for="{{ $id }}">
            {{ $checked ? 'Active' : 'Inactive' }}
        </label>

    </div>

</div>

