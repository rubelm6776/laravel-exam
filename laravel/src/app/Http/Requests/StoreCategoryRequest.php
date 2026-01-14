<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        // Only allow authenticated users (or customize for roles)
        return auth()->check();
    }

    public function rules(): array
    {
        // $this->category is used during update to ignore current record
        $categoryId = $this->category?->id ?? null;

        return [
            'name' => 'required|string|max:255|unique:categories,name,' . $categoryId,
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Category name is required',
            'name.unique'   => 'This category already exists',
            'name.max'      => 'Category name must not exceed 255 characters',
        ];
    }
}
