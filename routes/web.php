<?php

use App\Http\Controllers\ExhibitController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ExhibitController::class, 'index'])->name('exhibits.index');
Route::get('/exhibits/{id}', [ExhibitController::class, 'show'])
    ->whereNumber('id')
    ->name('exhibits.show');
