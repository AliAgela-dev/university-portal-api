<?php

/*
|--------------------------------------------------------------------------
| Cross-Origin Resource Sharing (CORS)
|--------------------------------------------------------------------------
| This API is meant to be called from student front-ends (React, Vue,
| Angular, plain fetch, ...) running on a different origin. Allowing all
| origins keeps it friction-free for a teaching API.
|
| If you deploy this for real and want to lock it down, replace
| 'allowed_origins' => ['*'] with the specific origins you trust.
*/

return [
    'paths' => ['api/*'],
    'allowed_methods' => ['*'],
    'allowed_origins' => ['*'],
    'allowed_origins_patterns' => [],
    'allowed_headers' => ['*'],
    'exposed_headers' => [],
    'max_age' => 0,
    'supports_credentials' => false,
];
