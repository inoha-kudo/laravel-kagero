<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;

Route::get('/kagero/manifest.json', function () {
    abort_unless(config('kagero.enabled'), 404);

    abort_if(request()->hasHeader('X-Kagero-Host'), 404);

    return response()->file(resource_path('js/kagero/root-view.json'));
});
