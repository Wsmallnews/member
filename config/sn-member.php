<?php

use Wsmallnews\Member\Models;

return [

    /*
    |--------------------------------------------------------------------------
    | Member Model
    |--------------------------------------------------------------------------
    |
    | The model class to use for members. The package only ships a base member
    | model (identity/tenant/status). Define your own model extending it when
    | you need comment, preference or address capabilities, then point this
    | config at your model.
    |
    */
    'models' => [
        'member' => Models\Member::class,
    ],
];
