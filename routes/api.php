<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\StudyNoteController;

Route::apiResource('study-notes', StudyNoteController::class);
