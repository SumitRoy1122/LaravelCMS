<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('auth.login');
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
Route::get('/form-maker', [App\Http\Controllers\FormsController::class, 'index'])->name('formmaker');
Route::get('/pages/add-a-page', [App\Http\Controllers\PagesController::class, 'addapage'])->name('addapage');
Route::post('/metas/add-meta-fields', [App\Http\Controllers\MetasController::class, 'addmetafield'])->name('addmetafield');
