<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PartyRequest extends FormRequest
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
        $partyId = $this->input('id');

        $rules = [
            'type' => ['required', Rule::in(['customer', 'supplier', 'both'])], 
            'first_name' => ['required', 'string', 'max:255'], 
            'last_name' => ['nullable', 'string', 'max:255'], 
            'full_name' => ['nullable', 'string', 'max:255'], 
            'phone' => ['nullable', 'string', 'max:30'], 
            'whatsapp' => ['nullable', 'string', 'max:30'], 
            'email' => ['nullable', 'email', 'max:255'], 
            'address' => ['nullable', 'string', 'max:255'], 
            'city' => ['nullable', 'string', 'max:255'], 
            'country' => ['nullable', 'string', 'max:255'], 
            'credit_limit' => ['nullable', 'numeric', 'min:0'], 
            'opening_balance' => ['required', 'numeric'], 
            'opening_balance_type' => ['required',Rule::in(['debit', 'credit'])], 
            'notes' => ['nullable', 'string'], 
            'sensitivity' => ['nullable', 'string', 'max:255'],
            'is_active' => ['required', 'boolean'],
            'code' => ['required', 'numeric', Rule::unique('parties', 'code')->ignore($partyId)],
        ];

        return $rules;
    }
}
