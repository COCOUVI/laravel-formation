<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PostRequest extends FormRequest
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
            //
            "titre" => "required|min:3",
            "description" => "required",
            "photo_url" => "nullable|mimes:jpeg,jpg,png",
        ];
    }
    public function messages(): array{
         return [
             "titre.required" => "Le titre est obligatoire",
             "description.required" => "La description est obligatoire",
             "photo_url.mimes" => "Le photo doit etre de format jpeg, jpg ou png",
             "titre.min" => "Le titre doit etre au moins de 3 caracteres ",
         ];
    }
}
