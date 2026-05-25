<?php

namespace App\Http\Controllers;

use App\Models\Career;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function create()
    {
        $careers = Career::all();
        return view('register', compact('careers'));
    }

    public function store(Request $request)
    {
        // VALIDACIÓN
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:8|confirmed',
            'career_id' => 'required|exists:careers,id',
            'terms_accepted' => 'accepted',
        ]);

        // CREAR USUARIO
        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
            'career_id' => $request->career_id,
            'terms_accepted' => 1,
        ]);

        // REDIRECCIÓN CON MENSAJE
        return redirect()
            ->route('register')
            ->with('success', 'Usuario registrado exitosamente');
    }
}