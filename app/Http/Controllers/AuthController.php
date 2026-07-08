<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;


//validaciones
class AuthController extends Controller
{
    public function showLogin() { return view('auth.login'); }
    public function showRegister() { return view('auth.register'); }

    public function register(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:100',
            'apellido' => 'required|string|max:100',
            'edad' => 'nullable|integer|min:0|max:120',
            'correo' => 'required|email|unique:pacientes,correo',
            'contrasena' => 'required|min:8|confirmed',
        ]);

        $user = User::create([
            'nombre' => $request->nombre,
            'apellido' => $request->apellido,
            'edad' => $request->edad,
            'correo' => $request->correo,
            'contrasena' => Hash::make($request->contrasena),
            'telefono' => $request->telefono,
            'direccion' => $request->direccion,
            'rol' => 'paciente',
        ]);

        Auth::login($user);
        if ($user->isDoctor()) return redirect()->route('doctor.dashboard');
        if ($user->isAdmin()) return redirect()->route('admin.dashboard');
        return redirect()->route('dashboard')->with('success', 'Bienvenido a MEDIBOT AI');
    }

    public function login(Request $request)
    {
        $request->validate([
            'correo' => 'required|email',
            'contrasena' => 'required',
        ]);

        $user = User::where('correo', $request->correo)->first();

        if ($user && Hash::check($request->contrasena, $user->contrasena)) {
            Auth::login($user);
            $redirect = $user->isDoctor()
                ? route('doctor.dashboard')
                : ($user->isAdmin() ? route('admin.dashboard') : route('dashboard'));

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Sesion iniciada correctamente.',
                    'rol' => $user->rol,
                    'redirect' => $redirect,
                ]);
            }

            return redirect()->to($redirect);
        }

        return $this->validationResponse($request, ['correo' => 'Credenciales incorrectas']);
    }

    public function logout()
    {
        Auth::logout();
        return redirect()->route('login');
    }

    private function validationResponse(Request $request, array $errors)
    {
        if ($request->expectsJson()) {
            return response()->json([
                'success' => false,
                'message' => collect($errors)->flatten()->first(),
                'errors' => $errors,
            ], 422);
        }

        return back()->withErrors($errors)->withInput($request->except('contrasena'));
    }
}
