<div class="row">

    {{-- Left Side --}}
    <div class="col-md-8">
        <div class="card shadow-sm border">
            <div class="card-header bg-light">
                <h6 class="mb-0">Party Information</h6>
            </div>

            <div class="card-body">
                <div class="row">

                    {{-- Code --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Code <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <input type="text"
                                   class="form-control @error('code') is-invalid @enderror"
                                   id="code"
                                   name="code"
                                   value="{{ old('code', $party->code) }}"
                                   placeholder="Enter Code">
                            <button class="btn btn-outline-primary" type="button" id="btn-generate-party-code">
                                <i class="mdi mdi-refresh"></i>
                            </button>
                            @error('code')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    {{-- First Name --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Company Name</label>
                        <input type="text"
                               class="form-control @error('company_name') is-invalid @enderror"
                               id="company_name"
                               name="company_name"
                               value="{{ old('company_name', $party->company_name) }}"
                               placeholder="Enter Company Name">
                        @error('company_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- First Name --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label">First Name <span class="text-danger">*</span></label>
                        <input type="text"
                               class="form-control @error('first_name') is-invalid @enderror"
                               id="first_name"
                               name="first_name"
                               value="{{ old('first_name', $party->first_name) }}"
                               placeholder="Enter First Name">
                        @error('first_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Last Name --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Last Name</label>
                        <input type="text"
                               class="form-control @error('last_name') is-invalid @enderror"
                               id="last_name"
                               name="last_name"
                               value="{{ old('last_name', $party->last_name) }}"
                               placeholder="Enter Last Name">
                        @error('last_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Email --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Email</label>
                        <input type="email"
                               class="form-control @error('email') is-invalid @enderror"
                               id="email"
                               name="email"
                               value="{{ old('email', $party->email) }}"
                               placeholder="Enter Email">
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Phone --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Phone</label>
                        <input type="text"
                               class="form-control @error('phone') is-invalid @enderror"
                               id="phone"
                               name="phone"
                               value="{{ old('phone', $party->phone) }}"
                               placeholder="Enter Phone Number">
                        @error('phone')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- WhatsApp --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label">WhatsApp</label>
                        <input type="text"
                               class="form-control @error('whatsapp') is-invalid @enderror"
                               id="whatsapp"
                               name="whatsapp"
                               value="{{ old('whatsapp', $party->whatsapp) }}"
                               placeholder="Enter WhatsApp Number">
                        @error('whatsapp')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                     <div class="col-md-6 mb-3">
                     </div>   

                    {{-- City --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label">City</label>
                        <select name="city_id" id="city_id" class="form-select @error('city_id') is-invalid @enderror">
                            <option value="">Select City</option>
                            @if(old('city_id', $party->city_id ?? null))
                                @php
                                    $selectedCity = \App\Models\City::find(old('city_id', $party->city_id ?? null));
                                @endphp
                                @if($selectedCity)
                                    <option value="{{ $selectedCity->id }}" selected>
                                        {{ $selectedCity->name }}
                                    </option>
                                @endif
                            @endif
                        </select>
                        @error('city_id')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Country --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Country</label>
                        <input type="text"
                               class="form-control @error('country') is-invalid @enderror"
                               id="country"
                               name="country"
                               value="{{ old('country', $party->country) }}"
                               placeholder="Enter Country">
                        @error('country')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Opening Balance Type --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Opening Balance Type<span class="text-danger">*</span></label>
                        <select class="form-select @error('opening_balance_type') is-invalid @enderror"
                                name="opening_balance_type">
                            <option value="">Select Type</option>
                            <option value="debit" {{ old('opening_balance_type', $party->opening_balance_type) == 'debit' ? 'selected' : '' }}>Debit</option>
                            <option value="credit" {{ old('opening_balance_type', $party->opening_balance_type) == 'credit' ? 'selected' : '' }}>Credit</option>
                        </select>
                    </div>

                    {{-- Opening Balance --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Opening Balance<span class="text-danger">*</span></label>
                        <input type="number"
                               step="0.01"
                               class="form-control @error('opening_balance') is-invalid @enderror"
                               id="opening_balance"
                               name="opening_balance"
                               value="{{ old('opening_balance', $party->opening_balance) }}">
                        @error('opening_balance')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Credit Limit --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Credit Limit</label>
                        <input type="number"
                               step="0.01"
                               class="form-control @error('credit_limit') is-invalid @enderror"
                               id="credit_limit"
                               name="credit_limit"
                               value="{{ old('credit_limit', $party->credit_limit) }}"
                               placeholder="Enter Credit Limit">
                        @error('credit_limit')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    

                    {{-- Address --}}
                    <div class="col-12 mb-3">
                        <label class="form-label">Address</label>
                        <textarea class="form-control @error('address') is-invalid @enderror"
                                  name="address"
                                  rows="3">{{ old('address', $party->address) }}</textarea>
                    </div>

                    {{-- Notes --}}
                    <div class="col-12">
                        <label class="form-label">Notes</label>
                        <textarea class="form-control @error('notes') is-invalid @enderror"
                                  name="notes"
                                  rows="3">{{ old('notes', $party->notes) }}</textarea>
                    </div>

                </div>
            </div>
        </div>
    </div>

    {{-- Right Side --}}
    <div class="col-md-4">
        <div class="card shadow-sm border">
            <div class="card-header bg-light">
                <h6 class="mb-0">Settings</h6>
            </div>

            <div class="card-body">

                <div class="mb-4">
                    <x-is-active-switch :checked="old('is_active', $party->is_active)" />
                </div>

                {{-- <hr>

                <div>
                    <x-sensitivity-selector
                        name="sensitivity"
                        :value="old('sensitivity', $party->sensitivity)" />

                    @error('sensitivity')
                        <div class="text-danger small mt-2">
                            {{ $message }}
                        </div>
                    @enderror
                </div> --}}

            </div>
        </div>
    </div>

</div>

@push('scripts')
<script>
$(document).ready(function() {
    $('#city_id').select2({
        ajax: {
            url: "{{ route('api.cities.index') }}",
            dataType: 'json',
            delay: 250,
            data: function (params) {
                return {
                    q: params.term, // search term
                };
            },
            processResults: function (data) {
                return {
                    results: data.results
                };
            },
            cache: true
        },
        tags: true,
        createTag: function (params) {
            var term = $.trim(params.term);

            if (term === '') {
                return null;
            }

            // Return a dummy object for the new tag
            return {
                id: 'new:' + term,
                text: '+ Add "' + term + '"',
                newTag: true,
                term: term
            };
        },
        templateResult: function(data) {
            return data.text;
        }
    }).on('select2:selecting', function(e) {
        var data = e.params.args.data;

        if (data.newTag) {
            e.preventDefault(); // Stop default selection
            
            var select = $(this);
            select.select2('close');

            $.ajax({
                url: "{{ route('api.cities.store') }}",
                type: "POST",
                data: {
                    name: data.term,
                    _token: "{{ csrf_token() }}"
                },
                success: function(response) {
                    if (response.success) {
                        var newOption = new Option(response.city.name, response.city.id, true, true);
                        select.append(newOption).trigger('change');
                    }
                },
                error: function(xhr) {
                    var msg = "Failed to add city.";
                    if(xhr.responseJSON && xhr.responseJSON.errors && xhr.responseJSON.errors.name) {
                        msg = xhr.responseJSON.errors.name[0];
                    }
                    alert(msg);
                }
            });
        }
    });
});
</script>
@endpush