<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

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
            'author'=>[$book_id ? 'nullable' : 'required', 'max:255'],
            'image'=>[$book_id ? "nullable" : "required", "file", "max:1024", "mimes:png,jpg,jpeg"],
        ];
    }
    protected function failedValidation(Validator $validator) : void {
       if($this->expectsJson()){
        /* you implement json related code */
       }else{
        $book_id = $this->book_id;
        throw new HttpResponseException(
          $book_id ? redirect()->route('books.edit', ['book_id'=>$book_id])
           ->with('failure_msg', 'Book updated failed')->withErrors($validator->errors())
            : redirect()->route('new-book')->with('failure_msg', 'Book creation failed')
             ->withErrors($validator->errors())  
        );
       } 
    }
}
