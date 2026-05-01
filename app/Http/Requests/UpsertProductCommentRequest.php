<?php

namespace App\Http\Requests;

use App\Data\ProductCommentData;
use Illuminate\Foundation\Http\FormRequest;

class UpsertProductCommentRequest extends FormRequest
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
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'body' => ['required', 'string', 'max:2000'],
        ];
    }

    public function toDto(): ProductCommentData
    {
        return ProductCommentData::fromValidated($this->validated());
    }
}
