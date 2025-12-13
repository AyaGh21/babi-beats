<?php

use App\Http\Controllers\PlaylistController;
use App\Http\Controllers\TrackController;
use App\Http\Controllers\AlbumController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\ListeningHistoryController;

Route::apiResource('playlists', PlaylistController::class);
Route::apiResource('tracks', TrackController::class);
Route::apiResource('albums', AlbumController::class);
Route::apiResource('favorites', FavoriteController::class);
Route::apiResource('listening-histories', ListeningHistoryController::class);

