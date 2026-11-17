<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AlbumController;
use App\Http\Controllers\PhotoController;

// Route::get('/', function () {
//    return view('index');
// });

Route::get('/', [AlbumController::class, 'getAlbum']);
Route::get('/{id}', [PhotoController::class, 'getPhotobyAlbum']);
Route::post('/photos', [PhotoController::class, 'store']);