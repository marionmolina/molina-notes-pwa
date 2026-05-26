<?php

use App\Http\Controllers\NotesListController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('notes_list.index');
});

Route::middleware(['auth'])->group(function () {
    Route::resource('notes_list', NotesListController::class);
});
Route::view('/offline', 'offline');
require __DIR__.'/auth.php';