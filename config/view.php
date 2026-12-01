<?php

return [

    'view' => [
        'compiled' => env('VIEW_COMPILED_PATH', realpath(storage_path('framework/views'))),
    ],

    'icons' => [
        'cache' => [
            'enabled' => false,
            'path' => storage_path('framework/consolidated-v1-0'),
        ],
    ],

];
