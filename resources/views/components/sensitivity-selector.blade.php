
@if($user->hasRole(App\Enums\UserRole::SUPER_ADMIN))

<label class="form-label d-block">Sensitivity <span class="text-danger">*</span></label>

<div class="mb-3">

    <input type="hidden"
           name="{{ $name }}"
           value="{{ $value }}"
           class="sensitivity-input">

    <div class="btn-group w-100">

        <button type="button"
                class="btn btn-outline-primary sensitivity-btn {{ $value == 'low' ? 'active' : '' }}"
                data-value="low">
            Low
        </button>

        <button type="button"
                class="btn btn-outline-warning sensitivity-btn {{ $value == 'medium' ? 'active' : '' }}"
                data-value="medium">
            Medium
        </button>

        <button type="button"
                class="btn btn-outline-danger sensitivity-btn {{ $value == 'high' ? 'active' : '' }}"
                data-value="high">
            High
        </button>

    </div>

</div>

@else
<input type="hidden"
           name="sensitivity"
           value="medium">
@endif

@push('scripts')
<script>
    $(document).on('click', '.sensitivity-btn', function () {

        let wrapper = $(this).closest('.mb-3');

        wrapper.find('.sensitivity-btn').removeClass('active');

        $(this).addClass('active');

        wrapper.find('.sensitivity-input').val($(this).data('value'));
    });
</script>
    
@endpush
