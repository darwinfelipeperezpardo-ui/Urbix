<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateProfileRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    public function update(UpdateProfileRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $user = $request->user();

        $user->update([
            'nombre' => trim($validated['nombre']),
            'apellido' => trim($validated['apellido']),
            'razon_social' => isset($validated['razon_social']) ? trim((string) $validated['razon_social']) : $user->razon_social,
            'telefono' => trim($validated['telefono']),
            'tipo_documento' => $validated['tipo_documento'],
            'n_documento' => trim($validated['n_documento']),
        ]);

        return back()->with('success', 'Perfil actualizado correctamente.');
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'current_password' => ['required', 'string'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ], [
            'password.confirmed' => 'La confirmación de la nueva contraseña no coincide.',
            'password.min' => 'La nueva contraseña debe tener al menos 6 caracteres.',
        ]);

        $user = $request->user();

        if (! Hash::check($validated['current_password'], $user->contrasena)) {
            return back()->with('error', 'La contraseña actual no es correcta.');
        }

        $user->update([
            'contrasena' => $validated['password'],
        ]);

        return back()->with('success', 'Contraseña actualizada correctamente.');
    }
}
