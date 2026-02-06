<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'email' => 'required|string',
            'password' => 'required|string',
        ]);

        $user = User::create([
            'name' => $request->nomeUsuario,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        return response([], 201);
    }//Fim da Register

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|string',
            'password' => 'required|string',
        ]);

        if (!Auth::attempt($request->only(['email', 'password']))) {
            return response()->json(status: 401);
        }

        $user = User::where('email', $request->email)->first();
        $token = $user->createToken('aess token');

        return ['token' => $token->plainTextToken];
    }//Fim da Login
}
