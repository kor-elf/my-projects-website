<?php
return [
    /**
     * Max limit of the hour.
     */
    'login_max_request' => (int) env('LOGIN_MAX_REQUEST', 50),
    'login_max_email_request' => (int) env('LOGIN_MAX_EMAIL_REQUEST', 10),
];
