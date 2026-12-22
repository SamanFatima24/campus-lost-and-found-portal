<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class UpdateProfileRequest extends FormRequest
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
        $userId = $this->user()->getKey();

        return [
            'name' => ['required', 'string', 'max:255'],
            'campus_id' => [
                'required',
                'string',
                'max:50',
                Rule::unique('users', 'campus_id')->ignore($userId),
            ],
            'department' => ['nullable', 'string', 'max:255'],
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($userId),
            ],
            'phone' => ['nullable', 'string', 'max:30'],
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
