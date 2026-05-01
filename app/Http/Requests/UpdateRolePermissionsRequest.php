<?php

namespace App\Http\Requests;

use App\Data\RolePermissionsData;
use App\Support\ManageableRoutes;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class UpdateRolePermissionsRequest extends FormRequest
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
            'routes' => ['nullable', 'array'],
            'routes.*' => ['string', Rule::in(ManageableRoutes::names())],
        ];
    }

    public function after(): array
    {
        return [
            function (Validator $validator): void {
                if ($this->route('role')?->slug === 'admin') {
                    $validator->errors()->add('role', 'The Admin role always has full access.');
                }
            },
        ];
    }

    public function toDto(): RolePermissionsData
    {
        return RolePermissionsData::fromValidated($this->validated());
    }
}
