<?php

namespace App\Enums;

enum AdminRole: string
{
    case SuperAdmin = 'super-admin';
    case Manager = 'manager';
    case Support = 'support';

    /**
     * Super-admins hold no explicit permissions: Gate::before grants them everything.
     *
     * @return list<AdminPermission>
     */
    public function permissions(): array
    {
        return match ($this) {
            self::SuperAdmin => [],
            self::Manager => AdminPermission::cases(),
            self::Support => [AdminPermission::ViewDashboard],
        };
    }
}
