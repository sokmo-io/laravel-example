<?php

use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

// Without the `web` middleware: the page needs no session, so it also opens when the database is away.
Route::get('/', HomeController::class)->withoutMiddleware('web');

Route::view('/try', 'try')->withoutMiddleware('web');
