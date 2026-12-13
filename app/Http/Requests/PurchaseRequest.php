<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PurchaseRequest extends FormRequest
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
            'marka_id' => ['required','exists:markas,id'],
            'purchase_date' => ['required','date'],
            'consignee_name' => ['nullable','string','max:255'],
            'bill_no' => ['nullable','string','max:100'],
            'invoice_no' => ['nullable','string','max:100'],
            'vessel' => ['nullable','string','max:255'],
            'warehouse' => ['nullable','string','max:255'],
            'status_id' => ['nullable','exists:statuses,id'],
            'remarks' => ['nullable','string'],
            'attachments' => ['nullable', 'array'],
            'attachments.*' => [
                'file',
                'mimes:pdf,jpg,jpeg,png,webp',
                'max:10240',
            ],
        ];
    }

    public function messages()
    {
        return [
            'attachments.*.max' => 'The selected file must not be larger than 2MB.',
        ];
    }
}
