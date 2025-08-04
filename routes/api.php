<?php

use App\Http\Controllers\EventsController;
use App\Http\Controllers\ShowsController;
use Illuminate\Support\Facades\Route;

Route::get('shows', [ShowsController::class, 'showsList']);
Route::get('shows/{id}/events', [ShowsController::class, 'showCurrent']);

Route::get('events/{id}/places', [EventsController::class, 'eventCurrent']);
Route::post('events/{id}/reserve', [EventsController::class, 'eventReserve']);
