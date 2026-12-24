<?php

namespace App\Http\Controllers\Storefront\Auth;

use App\Enums\Area;
use App\Http\Controllers\Auth\ForgotPasswordController as BaseController;

class ForgotPasswordController extends BaseController
{
    protected Area $area = Area::Storefront;
}
