<?php

use Illuminate\Support\Facades\Route;

// Catch-all route for SPA (must be last)
Route::get('/{any}', function () {
    return view('spa'); // use resources/views/spa.blade.php as SPA entry
})->where('any', '.*');

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

// Route::get('/welcome', function () {
//     return view('welcome');
// });
