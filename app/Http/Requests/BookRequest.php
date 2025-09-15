<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class BookRequest extends FormRequest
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
        $book_id = $this->book_id;
        return [
            'title'=>['required', 'max:255', 'unique:books,title,'.$book_id, ],
            'description'=>['nullable'],
            'author'=>['required', 'max:255'],
            'image'=>[$book_id ? "nullable" : "required", "file", "max:1024", "mimes:png,jpg,jpeg"]
        ];
    }
}
