<?php

// Each area only receives its own route names, so the storefront does not advertise admin URLs.
return [
    'groups' => [
        'storefront' => ['!admin.*', '!ignition.*', '!storage.*'],
        'admin' => ['admin.*', 'home'],
    ],
];
