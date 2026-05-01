<?php

namespace App\Http\Requests;

use App\Data\AssignUserRoleData;
use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class AssignUserRoleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'role' => ['required', 'string', Rule::exists('roles', 'slug')],
        ];
    }

    public function after(): array
    {
        return [
            function (Validator $validator): void {
                $targetUser = $this->route('user');
                $adminCount = User::query()->where('role', 'admin')->count();

                if ($targetUser?->role === 'admin' && $this->string('role')->toString() !== 'admin' && $adminCount <= 1) {
                    $validator->errors()->add('role', 'At least one admin account is required.');
                }
            },
        ];
    }

    public function toDto(): AssignUserRoleData
    {
        return AssignUserRoleData::fromValidated($this->validated());
    }
}
