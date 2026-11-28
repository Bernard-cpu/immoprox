<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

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
            'nom'=>['required', 'string', 'max:255'],
            'prenom'=>['required', 'string', 'max:255'],
            'tel'=>['required', 'regex:/^\+?[0-9\s]{8,15}$/'],
            'email'=>['required', 'email', 'unique:users,email'],
            'password'=>['required', 'min:8', 'confirmed'],
            'role'=>['required', Rule::in(['bailleur', 'locataire'])],
        ];
    }
}
