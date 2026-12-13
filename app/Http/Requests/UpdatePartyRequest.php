<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePartyRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $partyId = $this->route('party')?->id;

        return [
            'code'                 => ['required', 'integer', 'min:0', 'unique:parties,code,' . $partyId],
            // 'type'                 => ['required', 'in:customer,supplier,both'],
            'first_name'           => ['required', 'string', 'max:255'],
            'last_name'            => ['nullable', 'string', 'max:255'],
            'phone'                => ['nullable', 'string', 'max:30'],
            'company_name'         => ['nullable', 'string', 'max:255'],
            'whatsapp'             => ['nullable', 'string', 'max:30'],
            'email'                => ['nullable', 'email', 'max:255','unique:parties,email,' . $partyId],
            'address'              => ['nullable', 'string', 'max:255'],
            'city_id'              => ['nullable'],
            'country'              => ['nullable', 'string', 'max:255'],
            'credit_limit'         => ['nullable', 'numeric', 'min:0'],
            'opening_balance'      => ['required', 'numeric', 'min:0'],
            'opening_balance_type' => 'required_with:opening_balance|in:debit,credit',
            'notes'                => ['nullable', 'string'],
            // 'sensitivity'          => ['required', 'string', 'max:20'],
            'is_active'            => ['required', 'boolean'],
            // branch_id is never taken from the request - a party keeps its branch
        ];
    }

    public function messages(): array
    {
        return [
            'code.unique'                 => 'This party code already exists.',
            'type.in'                     => 'Party type must be customer, supplier, or both.',
            'opening_balance_type.in'     => 'Opening balance type must be debit or credit.',
        ];
    }
}

