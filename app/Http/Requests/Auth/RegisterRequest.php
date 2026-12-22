<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class RegisterRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        $email = $this->input('email');

        if (is_string($email)) {
            $this->merge(['email' => Str::lower(trim($email))]);
        }
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'campus_id' => ['required', 'string', 'max:50', 'unique:users,campus_id'],
            'department' => [
                'nullable',
                'string',
                Rule::in([
                    'Computer Science',
                    'Electrical Engineering',
                    'Business Administration',
                    'Mathematics',
                    'Campus Staff / Faculty',
                ]),
            ],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'max:30'],
            'password' => ['required', 'string', Password::min(8), 'confirmed'],
            'terms' => ['accepted'],
            'role' => ['missing'],
            'role_id' => ['missing'],
            'roles' => ['missing'],
            'is_admin' => ['missing'],
            'is_staff' => ['missing'],
            'isAdmin' => ['missing'],
            'isStaff' => ['missing'],
            'admin' => ['missing'],
            'permissions' => ['missing'],
        ];
    }
}
