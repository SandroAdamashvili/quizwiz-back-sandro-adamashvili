<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            // , 'unique:users,username'
            'username' => ['required', 'min:3', 'max:50'],
            'email'    => ['required', 'email:dns', 'unique:users,email', 'max:255'],
            'password' => ['required', Password::min(3), 'confirmed', 'max:100'],
        ];
    }
}
