<?php

namespace App\Enums;

/**
 * Every permission in the admin panel. RolesAndPermissionsSeeder syncs these to the database.
 */
enum AdminPermission: string
{
    case ViewDashboard = 'dashboard.view';
    case ViewAdmins = 'admins.view';
    case CreateAdmins = 'admins.create';
    case UpdateAdmins = 'admins.update';
}
