<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Temporary frontend-only preview routes (remove when backend controllers are integrated)
require __DIR__.'/frontend_preview.php';
