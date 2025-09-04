<?php

use App\Http\Controllers\AttendeeController;
use App\Http\Controllers\EventController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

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

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// Event Management Routes
Route::prefix('events')->group(function () {
    // GET /events - List all upcoming events
    Route::get('/', [EventController::class, 'index']);
    
    // POST /events - Create a new event
    Route::post('/', [EventController::class, 'store']);
    
    // GET /events/{id} - Get specific event details
    Route::get('/{id}', [EventController::class, 'show']);
    
    // POST /events/{id}/register - Register an attendee for an event
    Route::post('/{id}/register', [EventController::class, 'register']);
    
    // GET /events/{id}/attendees - Get attendees for an event
    Route::get('/{id}/attendees', [EventController::class, 'attendees']);
});

// Alternative attendee routes (for RESTful approach)
Route::prefix('events/{eventId}/attendees')->group(function () {
    // GET /events/{eventId}/attendees - Get attendees for an event
    Route::get('/', [AttendeeController::class, 'index']);
    
    // POST /events/{eventId}/attendees - Register an attendee for an event
    Route::post('/', [AttendeeController::class, 'store']);
});
