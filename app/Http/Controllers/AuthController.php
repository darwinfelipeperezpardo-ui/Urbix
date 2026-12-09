<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Models\Rol;
use App\Models\Usuario;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function login(LoginRequest $request): RedirectResponse
    {
        $role = $request->string('role')->toString();
        $email = $request->string('email')->trim()->lower()->toString();
        $password = $request->string('password')->toString();

        $usuario = Usuario::query()
            ->with('roles')
            ->where('correo', $email)
            ->where('estado', true)
            ->whereHas('roles', fn ($query) => $query->where('nombre', $role))
            ->first();

        if (! $usuario || ! Hash::check($password, $usuario->contrasena)) {
            return redirect()->route('home')
                ->with('error', 'Correo o contraseña incorrectos.');
        }

        Auth::login($usuario);
        $request->session()->regenerate();

        return redirect()->route($usuario->dashboardRouteName())
            ->with('success', 'Bienvenido a Urbix, '.$usuario->nombreCompleto().'.');
    }

    public function register(RegisterRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $accountType = $validated['account_type'];

        $usuario = DB::transaction(function () use ($validated, $accountType): Usuario {
            $roleDescription = $accountType === 'Administrador'
                ? 'Gestor operativo y administrador Urbix'
                : 'Usuario comprador o arrendatario';

            $rol = Rol::firstOrCreate(
                ['nombre' => $accountType],
                ['descripcion' => $roleDescription, 'estado' => true]
            );

            $usuario = Usuario::create([
                'nombre' => trim($validated['nombres']),
                'apellido' => trim($validated['apellidos']),
                'razon_social' => null,
                'correo' => strtolower(trim($validated['email'])),
                'contrasena' => $validated['password'],
                'telefono' => trim($validated['telefono']),
                'fecha_registro' => now(),
                'estado' => true,
                'n_documento' => trim($validated['n_doc']),
                'tipo_documento' => $validated['tipo_doc'],
            ]);

            $usuario->roles()->attach($rol->id_rol, ['fecha_asignacion' => now()]);
            $usuario->load('roles');

            return $usuario;
        });

        Auth::login($usuario);
        $request->session()->regenerate();

        return redirect()->route($usuario->dashboardRouteName())
            ->with('success', 'Cuenta registrada correctamente en Urbix.');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')
            ->with('success', 'Sesión cerrada.');
    }
}
