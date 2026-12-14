<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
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
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [

            'title'=>['required','string','max:30','unique:books'],
            'category'=>['required','string'],
            'author'=>['required','string'],
            'image'=>['required','image'],
            'price'=>['required','numeric'],
            'description'=>['nullable','string'],
            'total_copies'=>['required','integer']
        ];
    }
}
