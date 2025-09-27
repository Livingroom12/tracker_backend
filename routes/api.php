<?php

use App\Http\Controllers\LoginController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SessionController;
use App\Http\Controllers\ScreenshortsController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::post('login',[LoginController::class,'login']);

Route::post('timelog/start', [SessionController::class, 'start']);
Route::post('timelog/pause', [SessionController::class, 'pause']);
Route::post('timelog/stop', [SessionController::class, 'stop']);

Route::post('/screenshots', [ScreenshortsController::class, 'storeScreenshot']);
Route::get('/getScreenshots', [ScreenshortsController::class, 'allScreenshorts']);
Route::get('/getAllUserSessions', [SessionController::class, 'getAllUserSessions']);

Route::post('timelog/check', [SessionController::class, 'check']);