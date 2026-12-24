<?php

namespace App\Actions\Admin;

use App\Enums\UserType;
use App\Models\User;
use App\Notifications\AdminInvitation;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;

class CreateAdmin
{
    /**
     * The account gets an unusable random password; its owner sets a real one from the emailed link.
     */
    public function handle(string $name, string $email, string $role): User
    {
        $admin = DB::transaction(function () use ($name, $email, $role) {
            $admin = new User(['name' => $name, 'email' => $email, 'password' => Str::random(64)]);
            $admin->type = UserType::Admin;
            $admin->save();
            $admin->assignRole($role);

            return $admin;
        });

        $admin->notify(new AdminInvitation(Password::broker('admins')->createToken($admin)));

        return $admin;
    }
}
