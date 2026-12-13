<?php

use App\Http\Controllers\AlbumController;
use App\Http\Controllers\PhotoController;
use Illuminate\Support\Facades\Route;

Route::get('/', [AlbumController::class, 'getAlbum']);
Route::get('/{id}', [PhotoController::class, 'getPhotobyAlbum']);
Route::post('/photos', [PhotoController::class, 'store']);
Route::delete('/photos/{id}', [PhotoController::class, 'destroy']);
