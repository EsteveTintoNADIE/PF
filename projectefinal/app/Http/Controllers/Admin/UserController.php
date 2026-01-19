<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\User;

use Illuminate\Http\Request;
class UserController extends Controller
{
    // Mostra la llista de tots els usuaris
    public function index()
    {
        // Agafem tots els usuaris de la base de dades
        $users = User::all();

        // Retornem la vista admin.users i li passem els usuaris
        return view('admin.users', compact('users'));
    }

    // Canvia el rol d’un usuari (admin a user)
    public function updateRole(User $user)
    {
        // Si és admin passa a user, si és user passa a admin
        $user->role = $user->role === 'admin' ? 'user' : 'admin';
        $user->save();
        return redirect()->back();
    }
}
