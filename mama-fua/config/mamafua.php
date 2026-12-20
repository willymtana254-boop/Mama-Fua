<?php
return[
    //EDIT:the estates/areas clients can pick from
    'estates' => ['Mnarani','Kilifi Town', 'Other'],

    //EDIT:extra fee (KES) when the mama fua brings soap and supplies
    'supplies_fee'=> 0,

    'sms'=> [
        'username' => env('AT_USERNAME', 'sandbox'),
        'key'      => env('AT_API_KEY'),
        'sandbox'  => env('AT_SANDBOX', true),
    ],
];