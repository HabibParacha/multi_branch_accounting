<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class JournalEntryRequest extends FormRequest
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
            'date' => 'required',
            // exists: bypasses the branch scope, so limit it to the current branch
            'party_id' => [
                'required',
                Rule::exists('parties', 'id')->when(
                    $this->user()->currentBranchId(),
                    fn ($rule, $branchId) => $rule->where('branch_id', $branchId)
                ),
            ],
            'narration' => 'required|string|max:255',
            'type' => 'required|in:debit,credit',
            // 'sensitivity' => 'required|in:low,medium,high',

            'debit' => 'nullable|numeric|min:0|required_if:type,debit',
            'credit' => 'nullable|numeric|min:0|required_if:type,credit',

            'attachments' => ['nullable', 'array'],
            'attachments.*' => [
                'file',
                'mimes:pdf,jpg,jpeg,png,webp',
                'max:10240',
            ],
            'is_approved' => 'sometimes|boolean',
        ];
    }

    public function messages(): array
    {
        return [
            'party_id.required' => 'Please select a party.',
            'party_id.exists' => 'The selected party is invalid.',

            'narration.required' => 'Please enter a narration.',
            'narration.string' => 'Narration must be a valid text.',
            'narration.max' => 'Narration cannot exceed 255 characters.',

            'debit.required_if' => 'Debit amount is required',
            'debit.numeric' => 'Debit amount must be a number.',
            'debit.min' => 'Debit amount cannot be less than 0.',

            'credit.required_if' => 'Credit amount is required',
            'credit.numeric' => 'Credit amount must be a number.',
            'credit.min' => 'Credit amount cannot be less than 0.',
        ];
    }
}
