<div>
    <label class="form-label fw-semibold">
        {{ $label }}
    </label>

    <select name="{{ $name }}" class="form-select">
        <option value="">Default</option>

        <option value="asc" @selected($value === 'asc')>
            ↑ Ascending
        </option>

        <option value="desc" @selected($value === 'desc')>
            ↓ Descending
        </option>
    </select>
</div>