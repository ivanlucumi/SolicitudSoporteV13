<?php

return [
    'disable' => env('CAPTCHA_DISABLE', false),
    'characters' => ['2', '3', '4', '6', '7', '8', '9', 'a', 'b', 'c', 'd', 'e', 'f', 'g', 'h', 'j', 'm', 'n', 'p', 'q', 'r', 't', 'u', 'v', 'w', 'x', 'y', 'z', 'A', 'B', 'C', 'D', 'E', 'F', 'G', 'H', 'J', 'K', 'M', 'N', 'P', 'Q', 'R', 'T', 'U', 'V', 'W', 'X', 'Y', 'Z'],
    'default' => [
        'length' => 5,
        'width' => 160,
        'height' => 44,
        'quality' => 90,
        'math' => false,
        'expire' => 180,
        'encrypt' => false,
        'sensitive' => false,
    ],
    'flat' => [
        'length' => 5,
        'width' => 160,
        'height' => 44,
        'quality' => 90,
        'math' => false,
        'expire' => 180,
        'sensitive' => false,
    ],
    'mini' => [
        'length' => 4,
        'width' => 100,
        'height' => 38,
        'sensitive' => false,
    ],
];
