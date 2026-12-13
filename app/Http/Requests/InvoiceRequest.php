<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class InvoiceRequest extends FormRequest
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
        return [
            //master
            'party_id' => 'required|exists:parties,id',
            'invoice_date' => 'required|date',
            'due_date' => 'required|date',
            'due_days' => 'required|integer|min:0',
            'broker_name' => 'nullable|string|max:255',
            'adda_name' => 'nullable|string|max:255',
            'delivery_point' => 'nullable|string|max:255',
            'brokerage' => 'nullable|numeric|min:0',
            'cartage' => 'nullable|numeric|min:0',
            'weighing_charges' => 'nullable|numeric|min:0',
            'plus_description' => 'nullable|string|max:255',
            'plus_amount' => 'nullable|numeric|min:0',
            'minus_description' => 'nullable|string|max:255',
            'minus_amount' => 'nullable|numeric|min:0',
            'remarks' => 'nullable|string|max:255',

            //details
            'details.*.purchase_detail_id' => 'required|exists:purchase_details,id',
            'details.*.sold_qty' => 'required|numeric|min:0',
            'details.*.wgt_per_unit' => 'required|numeric|min:0',
            'details.*.rate' => 'required|numeric|min:0',
            'details.*.shortage_wgt' => 'required|numeric|min:0',
        ];
    }

    public function messages(): array
    {
        return [
            'party_id.required' => 'Party is required',
            'invoice_date.required' => 'Invoice date is required',
            'due_date.required' => 'Due date is required',
            'due_days.required' => 'Due days is required',
            'brokerage.required' => 'Brokerage is required',
            'cartage.required' => 'Cartage is required',
            'weighing_charges.required' => 'Weighing charges is required',

            'details.*.purchase_detail_id.required' => 'Please Select Lot No',
            'details.*.sold_qty.required' => 'Sold quantity is required',
            'details.*.wgt_per_unit.required' => 'Weight per unit is required',
            'details.*.rate.required' => 'Rate is required',
            'details.*.shortage_wgt.required' => 'Shortage weight is required',

        ];
    }
}
