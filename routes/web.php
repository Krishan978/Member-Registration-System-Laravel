<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;

Route::get('/', [HomeController::class, 'index']);
Route::post('/submit', [HomeController::class, 'submit'])->name('submit');
// Edit
Route::get('/members/{id}/edit', [HomeController::class, 'edit'])->name('members.edit');
Route::put('/members/{id}', [HomeController::class, 'update'])->name('members.update');

// Delete
Route::delete('/members/{id}', [HomeController::class, 'destroy'])->name('members.destroy');

// Print
Route::get('/members/print', [HomeController::class, 'printMembers'])->name('members.print');