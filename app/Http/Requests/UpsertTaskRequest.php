<?php

namespace App\Http\Requests;

use App\Data\TaskData;
use Illuminate\Foundation\Http\FormRequest;

class UpsertTaskRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
            'is_completed' => ['nullable', 'boolean'],
            'user_id' => [$this->user()->isAdmin() ? 'required' : 'prohibited', 'integer', 'exists:users,id'],
        ];
    }

    public function toDto(): TaskData
    {
        return TaskData::fromValidated(
            validated: $this->validated(),
            isCompleted: $this->boolean('is_completed'),
        );
    }
}
