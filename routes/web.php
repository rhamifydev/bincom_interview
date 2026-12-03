<?php

use App\Http\Controllers\ElectionController;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/', [ElectionController::class, 'showPollingUnitResult'])->name('question1');
Route::get('/lga-results', [ElectionController::class, 'showLgaResult'])->name('question2');
Route::get('/new-result', [ElectionController::class, 'createNewPollingUnit'])->name('question3.create');
Route::post('/new-result', [ElectionController::class, 'storeNewPollingUnit'])->name('question3.store');
