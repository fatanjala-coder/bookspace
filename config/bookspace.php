<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Administrator emails
    |--------------------------------------------------------------------------
    |
    | Comma-separated list of emails allowed to manage the shared genre catalog.
    | Leave empty to disable genre administration.
    |
    */
    'admin_emails' => array_values(array_filter(array_map(
        'trim',
        explode(',', (string) env('ADMIN_EMAILS', '')),
    ))),
];
