<?php

namespace App\Http\Requests;

use App\Data\StoreRoleData;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Validator;

class StoreRoleRequest extends FormRequest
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
            'name' => ['required', 'string', 'max:255', 'unique:roles,name'],
        ];
    }

    public function after(): array
    {
        return [
            function (Validator $validator): void {
                if (in_array($this->slug(), ['admin', 'user'], true)) {
                    $validator->errors()->add('name', 'That role name is reserved.');
                }
            },
        ];
    }

    public function slug(): string
    {
        return Str::slug($this->string('name')->toString());
    }

    public function toDto(): StoreRoleData
    {
        return StoreRoleData::fromValidated(
            validated: $this->validated(),
            slug: $this->slug(),
        );
    }
}
