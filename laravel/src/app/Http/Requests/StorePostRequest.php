<?php
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePostRequest extends FormRequest
{
    public function authorize(): bool
    {
        // allow authenticated users
        return true;
    }

    public function rules(): array
    {
        $rules= [
            'title'          => 'required|string|max:255',
            'content'        => 'required|string',
            'category_id'    => 'required|exists:categories,id', // must exist in categories
        ];
        return $rules;
    }

    public function messages(): array
    {
        $msg= [
            'title.required'       => 'Title is required',
            'content.required'     => 'Content is required',
            'category_id.required' => 'Category is required',
            'category_id.exists'   => 'Selected category does not exist',
        ];
        return $msg;
    }
}
