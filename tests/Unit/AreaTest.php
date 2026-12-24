<?php

use App\Enums\Area;
use Illuminate\Http\Request;

it('works out the area from the path', function (string $path, Area $area) {
    expect(Area::fromRequest(Request::create($path)))->toBe($area);
})->with([
    ['/', Area::Storefront],
    ['/login', Area::Storefront],
    ['/administrator', Area::Storefront],
    ['/admin', Area::Admin],
    ['/admin/login', Area::Admin],
]);
