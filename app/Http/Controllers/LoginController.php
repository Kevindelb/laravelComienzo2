<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    /**
     * Mostrar el formulario de login
     */
    public function showLoginForm()
    {
        return view('auth.login');
    }
    
    /**
     * Procesar el login
     */
    public function login(Request $request)
    {
        // Validar los datos
        $credentials = $request->validate([
            'login' => 'required',
            'password' => 'required',
        ]);
        
        // Intentar autenticar
        if (Auth::attempt($credentials)) {
            // Regenerar la sesión para prevenir ataques
            $request->session()->regenerate();
            
            // Redirigir al listado de posts
            return redirect()->intended(route('posts.index'));
        }
        
        // Si falla, volver al formulario con error
        return back()->withErrors([
            'login' => 'Las credenciales no coinciden con nuestros registros.',
        ])->onlyInput('login');
    }
    
    /**
     * Cerrar sesión
     */
    public function logout(Request $request)
    {
        Auth::logout();
        
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        return redirect()->route('login');
    }
}