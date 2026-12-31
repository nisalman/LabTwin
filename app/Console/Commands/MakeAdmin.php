<?php

namespace App\Console\Commands;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('user:make-admin {email : Email address of an existing account}')]
#[Description('Give an existing user the admin role')]
class MakeAdmin extends Command
{
    public function handle(): int
    {
        $user = User::firstWhere('email', $this->argument('email'));

        if (! $user) {
            $this->components->error('No account uses this email address.');

            return self::FAILURE;
        }

        $user->type = UserRole::Admin;
        $user->save();

        $this->components->info("{$user->fullName()} is now an admin.");

        return self::SUCCESS;
    }
}
