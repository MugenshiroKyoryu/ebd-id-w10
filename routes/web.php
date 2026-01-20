<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TagController;
use App\Http\Controllers\GalleryImageController;
use App\Http\Controllers\activitiesController;
use App\Http\Controllers\CommunityController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\StaffController;
use App\Http\Controllers\SpotifyStreamsController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/bio', function () {
    return view('bio');
});

Route::get('/ebd', function () {
    return view('ebd');
});

Route::resource('/tag', TagController::class);
Route::resource('/community', CommunityController::class);
Route::resource('/staff', StaffController::class);
Route::resource('Gallery', GalleryController::class);
Route::get('/gallery_image', [GalleryImageController::class,'index']);
Route::get('/activities', [activitiesController::class,'index']);
Route::get('/spotify_most_streamed_2024',[SpotifyStreamsController::class,'index']);

