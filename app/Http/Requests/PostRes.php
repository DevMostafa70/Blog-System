<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PostRes extends FormRequest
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

            'title'=>'required','unique',
            'content'=>'required',
            'author'=>'required'
        ];
    }

    public function messages()
    {
         return [
            'title.required'=>'The title field is required.',
             'content.required'=>'The content field is required.',
              'author.required'=>'The author field is required.'
        ];
    }
}
