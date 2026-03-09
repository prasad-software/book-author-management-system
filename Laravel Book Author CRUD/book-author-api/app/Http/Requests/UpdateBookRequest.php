<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateBookRequest extends FormRequest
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
            'title' => 'sometimes|required|string|max:255',
            'author_id' => 'sometimes|required|integer|exists:authors,id',
            'published_year' => 'sometimes|required|integer|min:1000|max:' . (date('Y') + 1),
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'title.required' => 'The book title is required.',
            'title.max' => 'The book title cannot exceed 255 characters.',
            'author_id.required' => 'The author is required.',
            'author_id.exists' => 'The selected author does not exist.',
            'published_year.required' => 'The published year is required.',
            'published_year.min' => 'The published year must be at least 1000.',
            'published_year.max' => 'The published year cannot be in the future.',
        ];
    }
}
