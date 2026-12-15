<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Rol;
use App\Models\Usuario;
use App\Services\AuditoriaService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class UsuarioController extends Controller
{
    public function __construct(public AuditoriaService $auditoriaService) {}

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'rol' => ['required', 'string', 'in:Cliente,Administrador'],
            'razon_social' => ['nullable', 'string', 'max:150'],
            'nombre' => ['required', 'string', 'min:2', 'max:100'],
            'apellido' => ['required', 'string', 'min:2', 'max:100'],
            'tipo_documento' => ['required', 'string', 'in:CC,CE,PAS,NIT'],
            'n_documento' => ['required', 'string', 'min:4', 'max:45', Rule::unique('usuario', 'n_documento')],
            'telefono' => ['required', 'string', 'min:7', 'max:20'],
            'correo' => ['required', 'email', 'max:150', Rule::unique('usuario', 'correo')],
            'password' => ['required', 'string', 'min:6', 'max:100'],
        ]);

        DB::transaction(function () use ($validated, $request): void {
            $rol = Rol::where('nombre', $validated['rol'])->firstOrFail();

            $usuario = Usuario::create([
                'nombre' => trim($validated['nombre']),
                'apellido' => trim($validated['apellido']),
                'razon_social' => null,
                'correo' => strtolower(trim($validated['correo'])),
                'contrasena' => $validated['password'],
                'telefono' => trim($validated['telefono']),
                'fecha_registro' => now(),
                'estado' => true,
                'n_documento' => trim($validated['n_documento']),
                'tipo_documento' => $validated['tipo_documento'],
            ]);

            $usuario->roles()->attach($rol->id_rol, ['fecha_asignacion' => now()]);
            $this->auditoriaService->log($request->user(), 'Crear Cuenta', 'Usuario', $usuario->id_usuario, "{$usuario->correo} ({$validated['rol']})");
        });

        return back()->with('success', 'Usuario creado correctamente.');
    }

    public function updateRoleAndStatus(Request $request, Usuario $usuario): RedirectResponse
    {
        $validated = $request->validate([
            'rol' => ['required', 'string', 'in:Cliente,Administrador'],
            'estado' => ['required', 'boolean'],
        ]);

        if ((int) $usuario->id_usuario === (int) $request->user()->id_usuario && ! $validated['estado']) {
            return back()->with('error', 'No puedes desactivar tu propia cuenta mientras estás conectado.');
        }

        $rol = Rol::where('nombre', $validated['rol'])->firstOrFail();

        DB::transaction(function () use ($usuario, $rol, $validated, $request): void {
            $usuario->update(['estado' => (bool) $validated['estado']]);
            $usuario->roles()->sync([$rol->id_rol => ['fecha_asignacion' => now()]]);
            $this->auditoriaService->log($request->user(), 'Actualizar Usuario/Rol', 'Usuario', $usuario->id_usuario, "{$usuario->correo} -> {$validated['rol']} (".($validated['estado'] ? 'Activo' : 'Inactivo').')');
        });

        return back()->with('success', 'Usuario actualizado correctamente.');
    }
}
