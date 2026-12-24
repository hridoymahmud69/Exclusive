<?php

namespace App\Http\Controllers\Storefront\Auth;

use App\Enums\Area;
use App\Http\Controllers\Auth\LoginController as BaseController;

class LoginController extends BaseController
{
    protected Area $area = Area::Storefront;
}
