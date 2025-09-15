<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\JsonResponse;

class RegistrationRequest extends FormRequest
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
            'email'=>['required', 'email', 'max:255', 'unique:users'],
            'password'=>['required', 'confirmed'],
            'username'=>['nullable', 'max:255', 'unique:users']
        ];
    }
    protected function failedValidation(Validator $validator) : void{
       if($this->expectsJson()){
        throw new HttpResponseException(
            new JsonResponse([
                'errors'=>$validator->errors(),
                'failure_msg'=>"Registration failed"
            ], 422)
        );
       }else{
        throw new HttpResponseException(
           redirect()->route('register')->withErrors($validator->errors())
            ->with('failure_msg', "Registration failed") 
        );
       } 
    }
}
