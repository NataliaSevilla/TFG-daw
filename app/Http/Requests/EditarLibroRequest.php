<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class EditarLibroRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules()
    {
        return [
            'ISBN' => 'required|digits:13|numeric|unique:libros,isbn',
        ];
    }
}
