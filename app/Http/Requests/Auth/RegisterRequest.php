<?php

namespace App\Http\Requests\Auth;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\Rule;

class RegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:120'],
            'username' => ['nullable', 'string', 'max:40', 'alpha_dash', 'unique:users,username'],
            'email' => ['required', 'string', 'email', 'max:190', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::min(8)->letters()->mixedCase()->numbers()],
            'role' => ['required', Rule::in([User::ROLE_STUDENT, User::ROLE_INSTRUCTOR, User::ROLE_EMPLOYER])],
            'phone' => ['nullable', 'string', 'max:32'],
            'organization_name' => ['required_if:role,'.User::ROLE_EMPLOYER, 'nullable', 'string', 'max:160'],
            'terms' => ['accepted'],
        ];
    }

    public function messages(): array
    {
        return [
            'organization_name.required_if' => 'Employer accounts need a company or organisation name.',
            'terms.accepted' => 'Please accept the terms to create an account.',
            'password.min' => 'The password must be at least 8 characters.',
        ];
    }
}