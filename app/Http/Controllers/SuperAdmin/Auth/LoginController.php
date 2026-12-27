<?php

namespace App\Http\Controllers\SuperAdmin\Auth;

use App\Enums\Area;
use App\Http\Controllers\Auth\LoginController as BaseController;

class LoginController extends BaseController
{
    protected Area $area = Area::Admin;
}
