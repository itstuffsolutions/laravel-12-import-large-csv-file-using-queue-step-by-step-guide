<?php
 
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
 
Route::controller(UserController::class)->group(function(){
    Route::get('users', 'index')->name('users.index');
    Route::post('users/import', 'import')->name('users.import');
   // Route::post('users/store', 'store')->name('users.store');
    //Route::get('users/export/', 'exportCsv')->name('users.export.csv');
    
});