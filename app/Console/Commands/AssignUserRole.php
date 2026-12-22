<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

class AssignUserRole extends Command
{
    protected $signature = 'users:assign-role {user : The user ID} {role : student, staff, or admin}';

    protected $description = 'Assign a user role from the trusted console';

    public function handle(): int
    {
        $role = $this->argument('role');
        $roles = [
            User::ROLE_STUDENT,
            User::ROLE_STAFF,
            User::ROLE_ADMIN,
        ];

        if (! in_array($role, $roles, true)) {
            $this->error('The role must be student, staff, or admin.');

            return self::INVALID;
        }

        $user = User::find($this->argument('user'));

        if (! $user) {
            $this->error('The requested user does not exist.');

            return self::FAILURE;
        }

        if (! $this->confirm("Assign the {$role} role to {$user->email}?")) {
            $this->warn('Role assignment cancelled.');

            return self::FAILURE;
        }

        $user->forceFill(['role' => $role])->save();

        $this->info("Assigned the {$role} role to {$user->email}.");

        return self::SUCCESS;
    }
}
