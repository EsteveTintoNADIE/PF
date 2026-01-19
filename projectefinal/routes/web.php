<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Http\Controllers\Admin\UserController;

/* PÀGINA INICIAL */
Route::get('/', function () {
    return view('welcome');
});

/* LOGIN (WEB / BLADE) */
// Mostra el formulari de login
Route::get('/login', function () {
    return view('login');
})->name('login');

// Processa el login
Route::post('/login', function (Request $request) {

    // Agafem email i password
    $credentials = $request->only('email', 'password');

    // Comprovem si són correctes
    if (Auth::attempt($credentials)) {
        $request->session()->regenerate();
        return redirect('/admin/users');
    }

    // Si falla, tornem enrere
    return back();
});

/* RUTES ADMIN */
// Només pot entrar un usuari loguejat i que sigui admin
Route::middleware(['auth', 'is_admin'])->group(function () {
    
    // Veure tots els usuaris
    Route::get('/admin/users', [UserController::class, 'index']);

    // Canviar el rol d’un usuari
    Route::put('/admin/users/{user}/role', [UserController::class, 'updateRole']);
});
