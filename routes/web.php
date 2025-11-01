<?php

use App\Http\Controllers\AdvancedMongoController;
use App\Http\Controllers\MongoCRUDController;
use App\Models\Post;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/add-post', [MongoCRUDController::class, 'postCreate']);
Route::get('/find-post', [MongoCRUDController::class, 'postFind']);
Route::get('/find-post/{id}', [MongoCRUDController::class, 'findPostById']);
Route::get('/update-post/{id}', [MongoCRUDController::class, 'updatePost']);
Route::get('/delete-post/{id}', [MongoCRUDController::class, 'deletePost']);

Route::prefix('advanced-posts')->group(function () {
    Route::get('/', [AdvancedMongoController::class, 'index']);             // List posts with filtering, pagination
    Route::get('/{id}/comments', [AdvancedMongoController::class, 'showWithComments']); // Post with comments
    Route::put('/bulk-update', [AdvancedMongoController::class, 'bulkUpdate']); // Update multiple posts
    Route::delete('/delete-older', [AdvancedMongoController::class, 'deleteOlder']); // Delete older posts
});