<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        @php($isAdmin = \App\Enums\Area::fromRequest(request()) === \App\Enums\Area::Admin)
        @routes($isAdmin ? 'admin' : 'storefront')
        @fonts($isAdmin ? ['instrument-sans'] : ['poppins', 'inter'])
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        @inertiaHead
    </head>
    {{-- The class turns on the shop's colours and fonts in app.css, including for menus rendered outside the layout. --}}
    <body @class(['storefront' => ! $isAdmin])>
        @inertia
    </body>
</html>
