<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class CreateAdminUser extends Command
{
    protected $signature = 'users:create-admin';

    protected $description = 'Create the initial Admin account and require email verification';

    public function handle(): int
    {
        if (! $this->input->isInteractive()) {
            $this->error('This command requires an interactive trusted console.');

            return self::FAILURE;
        }

        if (User::where('role', User::ROLE_ADMIN)->exists()) {
            $this->error('An Admin account already exists. Use users:assign-role for later role changes.');

            return self::FAILURE;
        }

        $input = [
            'name' => $this->ask('Full name'),
            'campus_id' => $this->ask('Campus ID'),
            'department' => $this->ask('Department (optional)'),
            'email' => $this->ask('Email'),
            'phone' => $this->ask('Phone (optional)'),
            'password' => $this->secret('Password'),
            'password_confirmation' => $this->secret('Confirm password'),
        ];

        foreach (['name', 'campus_id', 'department', 'phone'] as $field) {
            if (is_string($input[$field])) {
                $input[$field] = trim($input[$field]);
            }
        }

        if (is_string($input['email'])) {
            $input['email'] = Str::lower(trim($input['email']));
        }
        $input['department'] = $input['department'] === '' ? null : $input['department'];
        $input['phone'] = $input['phone'] === '' ? null : $input['phone'];

        $validator = Validator::make($input, [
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
            'password_confirmation' => ['required', 'string'],
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $error) {
                $this->error($error);
            }

            return self::FAILURE;
        }

        $validated = $validator->validated();
        $email = $validated['email'];

        if (! $this->confirm("Create the initial Admin account for {$email}?")) {
            $this->warn('Admin account creation cancelled.');

            return self::FAILURE;
        }

        $admin = DB::transaction(function () use ($validated, $email): User {
            $user = new User([
                'name' => $validated['name'],
                'campus_id' => $validated['campus_id'],
                'department' => $validated['department'] ?? null,
                'email' => $email,
                'phone' => $validated['phone'] ?? null,
                'password' => $validated['password'],
            ]);
            $user->forceFill([
                'role' => User::ROLE_ADMIN,
                'email_verification_required' => true,
            ])->save();

            return $user;
        });

        $admin->sendEmailVerificationNotification();

        $this->info("Created the Admin account for {$admin->email}.");
        $this->line('A verification link was sent. With MAIL_MAILER=log, check the application log for the link.');

        return self::SUCCESS;
    }
}
