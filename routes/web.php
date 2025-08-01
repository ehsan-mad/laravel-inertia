<?php

use App\Http\Controllers\WelcomeController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Welcome');
})->name('home');

Route::get('dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

require __DIR__.'/settings.php';
require __DIR__.'/auth.php';

Route::get('/welcome',function (){
    return Inertia::render('WelcomePage',[
        'name' => 'Sobuj',
        'message' => 'Welcome to the Inertia.js application! from route'
    ]);
});

Route::get('/welcome2',[WelcomeController::class,'index']);
