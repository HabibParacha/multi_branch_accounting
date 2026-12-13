<div>
    <select name="city_id" class="form-control select2">
        <option value="">Select City</option>

        @foreach ($cities as $city)
            <option value="{{ $city->id }}" @selected($city->id === $value)>
                {{ $city->name }}
            </option>
        @endforeach
    </select>
</div>
