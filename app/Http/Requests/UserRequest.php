<?php

namespace App\Http\Requests;

use App\Enums\UserRole;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UserRequest extends FormRequest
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
        $userId = $this->input('id');
        $passwordRules = ['nullable', 'string', 'min:8'];

        if (empty($userId)) {
            $passwordRules = ['required', 'string', 'min:8'];
        }

        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($userId)],
            'password' => $passwordRules,
            // Only super admin can assign the super-admin role
            'role' => [
                'required', 'string', 'exists:roles,name',
                Rule::when(! $this->user()->isSuperAdmin(), [Rule::notIn([UserRole::SUPER_ADMIN->value])]),
            ],
            // Super admin picks the branch (super admins have none);
            // for branch users the controller forces their own branch
            'branch_id' => [
                Rule::requiredIf(fn () => $this->user()->isSuperAdmin() && $this->input('role') !== UserRole::SUPER_ADMIN->value),
                'nullable', 'integer', Rule::exists('branches', 'id'),
            ],
            'is_active' => ['required', 'boolean'],
        ];
    }
}
