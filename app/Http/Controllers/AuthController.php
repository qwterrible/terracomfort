<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class AuthController extends Controller
{
    // Показ формы логина
    public function showLoginForm()
    {
        return view('auth.auth');
    }

    // Обработка логина
    public function login(Request $request)
    {
        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {
            return redirect()->intended('/');
        }

        return back()->withErrors(['email' => 'Неверный логин или пароль'])->with('form', 'login');
    }
    public function logout()
    {
        Auth::logout(); // Выполняем logout
        return redirect('/'); // Перенаправляем на главную страницу
    }
    // Показ формы регистрации
    public function showRegisterForm()
    {
        return view('auth.auth');
    }

    // Обработка регистрации
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|unique:users',
            'password' => 'required|string|min:6|confirmed',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
        ]);

        return redirect()->route('login');
    }
}
