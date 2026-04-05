<?php

namespace App\Http\Controllers;

use App\Models\Usuario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    
    public function showLogin()
    {
        return view('auth.login');
    }

    
    public function login(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email'],
            'senha' => ['required'],
        ]);

        $usuario = Usuario::where('email', $request->email)->first();

        if (!$usuario || !Hash::check($request->senha, $usuario->senha)) {
            return back()->withErrors(['email' => 'Email ou senha incorretos.']);
        }

        Auth::login($usuario);
        return redirect()->route('tarefas.index');
    }

    
    public function showCadastro()
    {
        return view('auth.cadastro');
    }

    
    public function cadastro(Request $request)
    {
        $request->validate([
            'nome'  => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:usuario,email'],
            'senha' => ['required', 'min:6', 'confirmed'],
        ]);

        $usuario = Usuario::create([
            'nome'  => $request->nome,
            'email' => $request->email,
            'senha' => Hash::make($request->senha),
        ]);

        Auth::login($usuario);
        return redirect()->route('tarefas.index');
    }

    
    public function logout()
    {
        Auth::logout();
        return redirect()->route('login');
    }
}