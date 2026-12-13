<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PurchaseDetailRequest extends FormRequest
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
            'purchase_id' => ['required', 'exists:purchases,id'],
            'company' => ['nullable', 'string', 'max:100'],
            'lot_no' => ['required', 'string', 'max:50'],
            'garden_name' => ['nullable', 'string', 'max:50'],
            'purchased_qty' => ['required', 'numeric', 'gt:0'],
            'wgt_per_unit' => ['required', 'numeric', 'gt:0'],
            'shortage_wgt' => ['required', 'numeric', 'gte:0'],
            'rate' => ['required', 'numeric', 'gt:0'],
        ];
    }
    
    protected function withValidator($validator) {
        $validator->after(function ($validator) {
            $shortageWgt = $this->input('shortage_wgt') ?? 0;
            $purchasedQty = $this->input('purchased_qty') ?? 0;
            $wgtPerUnit = $this->input('wgt_per_unit') ?? 0;

            $totalWeight = $purchasedQty * $wgtPerUnit;
            $finalWeight = $totalWeight - $shortageWgt;

            if ($shortageWgt > $totalWeight) {
                $validator->errors()->add('shortage_wgt', 'Shortage weight cannot be greater than total weight.');
            }
        });
    }
}