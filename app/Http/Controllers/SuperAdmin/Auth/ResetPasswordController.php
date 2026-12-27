<?php

namespace App\Http\Controllers\SuperAdmin\Auth;

use App\Enums\Area;
use App\Http\Controllers\Auth\ResetPasswordController as BaseController;

class ResetPasswordController extends BaseController
{
    protected Area $area = Area::Admin;
}
