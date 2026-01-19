<?php
namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use App\Models\User;

class AuthController extends Controller
{
    // LOGIN
    public function login(Request $request)
    {
        // Validem que arribin les dades
        $request->validate([
            'login' => 'required',
            'password' => 'required'
        ]);

        // Intentem autenticar l'usuari amb email i password
        if (!auth()->attempt([
            'email' => $request->login,
            'password' => $request->password
        ])) {
            // Si falla el login, retornem error 401
            return response()->json(['message' => 'Invalid credentials'], 401);
        }

        // Si el login és correcte, obtenim l'usuari
        $user = auth()->user();

        // Creem un token per a l’API (Sanctum)
        $token = $user->createToken('api')->plainTextToken;

        // Retornem l’usuari i el token
        return response()->json([
            'user' => $user,
            'token' => $token
        ]);
    }

    // REGISTRE
    public function register(Request $request)
    {
        // Validem les dades del formulari
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'password' => 'required'
        ]);

        // Creem el nou usuari a la base de dades
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            // Encriptem la contrasenya
            'password' => bcrypt($request->password),
        ]);

        // Generem el token per l’usuari registrat
        $token = $user->createToken('api')->plainTextToken;

        // Retornem l’usuari i el token
        return response()->json([
            'user' => $user,
            'token' => $token
        ]);
    }
}
