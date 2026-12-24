<?php

namespace App\Http\Controllers\Storefront\Auth;

use App\Enums\Area;
use App\Http\Controllers\Auth\ResetPasswordController as BaseController;

class ResetPasswordController extends BaseController
{
    protected Area $area = Area::Storefront;
}
