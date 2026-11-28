<?php

return [

    /*
    |--------------------------------------------------------------------------
    | ETA and Delay Configuration
    |--------------------------------------------------------------------------
    */

    'delay_thresholds' => [

        // Keterlambatan sampai dengan 6 jam.
        'low_max_hours' => env('CARGOTRACE_DELAY_LOW_MAX', 6),

        // Keterlambatan lebih dari 6 sampai dengan 24 jam.
        'medium_max_hours' => env('CARGOTRACE_DELAY_MEDIUM_MAX', 24),

    ],

];