<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;



class SingupRequest extends FormRequest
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
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name'=>['required','max:40','string'],
            'email'=>['required','email','unique:users'],
            'phone'=>['required','size:10','starts_with:09','string','unique:users'],
            'password'=>['required','confirmed',Password::min(8)]
        ];
    }


    public function messages():array{
        return [
            'phone.size:10'=>'phone number must be 10 numbers',
            'phone.starts_with:09'=>'phone number must starts with 09',



        ];
    }
}
