<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\BlogApiController;
use App\Http\Controllers\Api\JobApiController;
use App\Http\Controllers\Admin\SettingsController;
/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

// Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
//     return $request->user();
// });
Route::middleware('auth:sanctum')->group(function () {

   

});

// Notification routes are handled in web.php via NotificationsController
    Route::get('/blogs', [BlogApiController::class, 'index']);
    Route::post('/blogs', [BlogApiController::class, 'store']);
    Route::get('/blogs/{id}', [BlogApiController::class, 'show']);
    Route::put('/blogs/{id}', [BlogApiController::class, 'update']);
    Route::delete('/blogs/{id}', [BlogApiController::class, 'destroy']);
    
    // for jobs

    Route::get('/jobs', [JobApiController::class, 'index']);
    Route::get('/jobs/{id}', [JobApiController::class, 'show']);
    Route::post('/jobs', [JobApiController::class, 'store']);
    Route::put('/jobs/{id}', [JobApiController::class, 'update']);
    Route::delete('/jobs/{id}', [JobApiController::class, 'destroy']);

     // Job application submit
    Route::post('/jobs/apply/{id}', [JobApiController::class, 'apply']);

    Route::middleware(['auth', 'verified', 'role:admin'])->group(function () {
        Route::get('/admin/settings', [SettingsController::class, 'index'])->name('admin.settings.index');
        Route::post('/admin/settings', [SettingsController::class, 'update'])->name('admin.settings.update');
    });