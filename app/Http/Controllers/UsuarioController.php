<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UsuarioController extends Controller
{
    public function registrar(Request $req)
    {
        $req->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,email',
            'password'  => 'required|min:6'
        ]);

        $usuario = User::create([
            'name'     => $req->name,  //cambie por nombre
            'email'    => $req->email,  //cambie por correo
            'password' => Hash::make($req->password)  //cambie clave por password
        ]);

        return ['mensaje' => 'Usuario creado', 'usuario' => $usuario];
    }

    public function ingresar(Request $req)
    {
        $usuario = User::where('email', $req->email)->first();  //cambie correo por email

        if(!$usuario || !Hash::check($req->password, $usuario->password)){  //cambie clave por password
            return response()->json(['error' => 'Datos incorrectos'], 401);
        }

        $token = $usuario->createToken("token_app")->plainTextToken;

        return ['token' => $token];
    }

    public function salir(Request $req)
    {
        $req->user()->tokens()->delete();
        return ['mensaje' => 'Sesión cerrada'];
    }
}
