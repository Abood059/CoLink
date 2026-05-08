<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ChatController;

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
Route::get('/test', function() {
    return 'Hello from route';
});
Route::get('/', function () {
    return view('welcome');
});

Route::middleware('auth')->group(function() {
    Route::get('/inbox', [ChatController::class, 'inbox'])->name('inbox');
    Route::get('/chat/{user}', [ChatController::class, 'conversation'])->name('chat');
    Route::post('/chat/{user}', [ChatController::class, 'sendMessage']);
});

// مسار سريع لتسجيل الدخول للتجربة فقط
Route::get('/login-as/{id}', function($id) {
    auth()->loginUsingId($id);
    return redirect('/inbox');
});