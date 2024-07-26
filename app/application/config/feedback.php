<?php

return [
    /**
     * Enable new review alerts.
     */
    'mail_notifications' => (bool) env('FEEDBACK_MAIL_NOTIFICATIONS', false),
    'mail_to' => env('FEEDBACK_MAIL_TO', null),
];
