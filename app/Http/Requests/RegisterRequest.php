<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class RegisterRequest extends FormRequest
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
            "name" => "required|max:25|min:1",
            "firstname" => "required|max:25|min:1",
            "email" => "required|email:rfc,dns|max:255|unique:users,email",
            "password" => ["required", "string", "min:6", "confirmed"]
        ];
    }

        public function messages(): array {
        return [
           "name.required" => "Le nom est obligatoire",
           "name.max" => "Le nom doit faire moins de 25 caractères",
           "name.min" => "Le nom doit faire plus de 1 caractère",
           "firstname.required" => "Le prenom est obligatoire",
           "firstname.max" => "Le prenom doit faire moins de 25 caractères",
           "firstname.min" => "Le prenom doit faire plus de 1 caractère",
           "email.required" => "L'email est obligatoire",
           "email.email" => "L'adresse email est invalide ou son domaine n'existe pas",
           "email.unique" => "L'email est déjà utilisé",
           "password.required" => "Le mot de passe est obligatoire",
           "password.confirmed" => "Le mot de passe et le mot de passe de confirmation ne correspondent pas",
        ];
    }
}
