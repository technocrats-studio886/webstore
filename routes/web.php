<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\User;

// Route::get('/', function () {
//     return view('welcome');
// })->name('home');

Route::get('/login', fn () => abort(404));
Route::post('/login', fn () => abort(404));

Route::get('/register', fn () => abort(404));
Route::post('/register', fn () => abort(404));

Route::get('/auth/magic/{user}', function(Request $request, User $user){
    // Validasi signature
    if (!$request->hasValidSignature()) {
        abort(401, 'Invalid or expired magic link.');
    }
    
    Auth::login($user);
    
    $intendedUrl = $request->query('intended');
    
    if ($intendedUrl) {
        return redirect($intendedUrl);
    }
    
    // Fallback: redirect berdasarkan role
    return redirect($user->hasRole('owner') ? route('dashboard') : route('home'));
})->name('magic.login')->middleware('signed');

Route::livewire('/auth/login', 'pages::auth.login')->name('login');
Route::livewire('/auth/register', 'pages::auth.register')->name('register');
Route::livewire('/auth/check-email', 'pages::auth.check-email')->name('auth.check-email');
Route::prefix('owner')->group(function () {
    Route::livewire('/orders', 'pages::owner.order')->middleware(['auth', 'role:owner'])->name('orders');
    Route::view('/dashboard', 'dashboard')->middleware([ 'auth', 'role:owner'])->name('dashboard');
    Route::livewire('/admins', 'pages::admin.index')->middleware(['auth', 'role:owner'])->name('admin.index');
    Route::livewire('/templates', 'pages::owner.item')->middleware(['auth', 'role:owner'])->name('items');
    Route::livewire('/roles', 'pages::role')->middleware(['auth', 'role:owner'])->name('roles');
    
});
Route::livewire('/my-template', 'pages::user.my-template')->middleware(['auth', 'role:user'])->name('user.my-template');
Route::livewire('/', 'pages::home')->name('home');
Route::livewire('/templates', 'pages::template.index')->name('template');
Route::livewire('/templates/{id}', 'pages::template.show')->name('template.show');

Route::get('/auth/google/redirect',[AuthController::class, 'redirectToGoogle'])->name('auth.google.redirect');
Route::get('/auth/google/callback',[AuthController::class, 'handleGoogleCallback'])->name('auth.google.callback');

require __DIR__.'/settings.php';
