<?php

use Illuminate\Support\Facades\Route;

/*
| This project is a JSON API — all the useful endpoints live under /api
| (see routes/api.php). Hitting the web root just points callers there.
*/

Route::get('/', fn () => response()->json([
    'message' => 'University Portal API. The resources live under /api.',
    'api' => url('/api'),
]));
