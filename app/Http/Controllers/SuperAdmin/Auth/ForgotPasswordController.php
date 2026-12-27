<?php

namespace App\Http\Controllers\SuperAdmin\Auth;

use App\Enums\Area;
use App\Http\Controllers\Auth\ForgotPasswordController as BaseController;

class ForgotPasswordController extends BaseController
{
    protected Area $area = Area::Admin;
}
