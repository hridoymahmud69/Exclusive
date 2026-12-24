<?php

namespace App\Models;

use App\Enums\AdminRole;
use App\Enums\UserType;
use App\Notifications\AdminResetPassword;
use Database\Factories\UserFactory;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

/**
 * Both customers and administrators. `type` and `is_active` are deliberately not
 * fillable: they decide which guard an account can use, so set them explicitly.
 */
#[Fillable(['name', 'email', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable implements MustVerifyEmail
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, HasRoles, Notifiable;

    /** @var array<string, mixed> */
    protected $attributes = [
        'type' => UserType::Customer->value,
        'is_active' => true,
    ];

    /**
     * Roles and permissions exist only for the admin guard.
     */
    public function guardName(): string
    {
        return 'admin';
    }

    public function isAdmin(): bool
    {
        return $this->type === UserType::Admin;
    }

    public function isActiveSuperAdmin(): bool
    {
        return $this->isAdmin() && $this->is_active && $this->hasRole(AdminRole::SuperAdmin->value);
    }

    /**
     * @param  Builder<User>  $query
     */
    public function scopeAdmins(Builder $query): void
    {
        $query->where('type', UserType::Admin);
    }

    /**
     * @param  Builder<User>  $query
     */
    public function scopeActiveSuperAdmins(Builder $query): void
    {
        $query->where('type', UserType::Admin)
            ->where('is_active', true)
            ->whereHas('roles', fn (Builder $roles) => $roles
                ->where('name', AdminRole::SuperAdmin->value)
                ->where('guard_name', 'admin'));
    }

    public function sendPasswordResetNotification(#[\SensitiveParameter] $token): void
    {
        if ($this->isAdmin()) {
            $this->notify(new AdminResetPassword($token));

            return;
        }

        parent::sendPasswordResetNotification($token);
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'type' => UserType::class,
            'is_active' => 'boolean',
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
}
