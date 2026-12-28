<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Cross-Origin Resource Sharing (CORS) Configuration
    |--------------------------------------------------------------------------
    |
    | Here you may configure your settings for cross-origin resource sharing
    | or "CORS". This determines what cross-origin operations may execute
    | in web browsers. You are free to adjust these settings as needed.
    |
    | To learn more: https://developer.mozilla.org/en-US/docs/Web/HTTP/CORS
    |
    */

    'paths' => ['api/*', 'sanctum/csrf-cookie'],
    //By default, browsers block a React app from talking to a Laravel backend.
   //This setting unlocks the door, but only for your data URLs (api/*)
  //and the login security URL (sanctum/csrf-cookie). Everything else stays locked.

    'allowed_methods' => ['*'],
    //Allows GET, POST, PUT, DELETE, etc.

    'allowed_origins' => ['http://localhost:5173'],
    //Allows the React frontend to communicate with Laravel.

    'allowed_origins_patterns' => [],

    'allowed_headers' => ['*'],
    //Allows the required request headers.
    //The Request Headers are the details written on the outside of the envelope (who sent it, what format it's in, and any security passes).

    'exposed_headers' => [],

    'max_age' => 0,

    'supports_credentials' => true,
    //Allows the browser to send and receive authentication cookies.
];
