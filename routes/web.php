<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AlbumController;

Route::get('/', function () {
    return view('index');
});

Route::get('/album', [AlbumController::class, 'getAlbum']);