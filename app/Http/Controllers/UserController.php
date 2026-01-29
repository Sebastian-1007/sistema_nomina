<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Coordinacion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;

class UserController extends Controller
{
    /**
     * Mostrar la lista de usuarios.
     */
    public function index()
    {
        $users = User::with('coordinacion')->get();
        $coordinaciones = Coordinacion::where('activo', true)->get();

        // Estadísticas simples
        $totalUsers = $users->count();
        $activeUsers = $users->count(); // si tienes campo "activo", aquí podrías filtrar
        $inactiveUsers = 0;
        $adminUsers = $users->where('role', 'admin')->count();
        $profesorUsers = $users->where('role', 'profesor')->count();
        $coordinacionUsers = $users->where('role', 'coordinacion')->count();

        return view('crud.index', compact(
            'users',
            'coordinaciones',
            'totalUsers',
            'activeUsers',
            'inactiveUsers',
            'adminUsers',
            'profesorUsers',
            'coordinacionUsers'
        ));
    }

    /**
     * Mostrar formulario para crear un nuevo usuario.
     */
    public function create()
    {
        $coordinaciones = Coordinacion::where('activo', true)->get();
        return view('crud.create', compact('coordinaciones'));
    }

    /**
     * Guardar un nuevo usuario.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'role' => 'required|in:admin,profesor,coordinacion',
            'coordinaciones_id' => 'nullable|exists:coordinaciones,id'
        ]);

        if ($request->role === 'coordinacion' && empty($request->coordinacion_id)) {
            return back()->withErrors([
                'coordinaciones_id' => 'Debe seleccionar una coordinación para este rol.'
            ])->withInput();
        }

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'coordinaciones_id' => $request->role === 'coordinacion' ? $request->coordinacion_id : null,
        ]);

        return redirect()->route('users.index')->with('success', 'Usuario creado exitosamente.');
    }

    /**
     * Mostrar formulario de edición de usuario.
     */
    public function edit(User $user)
    {
        $coordinaciones = Coordinacion::where('activo', true)->get();
        return view('crud.edit', compact('user', 'coordinaciones'));
    }

    /**
     * Actualizar un usuario existente.
     */
    public function update(Request $request, User $user)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'role' => 'required|in:admin,profesor,coordinacion',
            'coordinaciones_id' => 'nullable|exists:coordinaciones,id',
            'password' => 'nullable|confirmed|min:8'
        ]);

        if ($request->role === 'coordinacion' && empty($request->coordinacion_id)) {
            return back()->withErrors([
                'coordinaciones_id' => 'Debe seleccionar una coordinación para este rol.'
            ])->withInput();
        }

        $updateData = [
            'name' => $request->name,
            'email' => $request->email,
            'role' => $request->role,
            'coordinaciones_id' => $request->role === 'coordinacion' ? $request->coordinacion_id : null,
        ];

        if ($request->filled('password')) {
            $updateData['password'] = Hash::make($request->password);
        }

        $user->update($updateData);

        return redirect()->route('users.index')->with('success', 'Usuario actualizado exitosamente.');
    }

    /**
     * Eliminar un usuario.
     */
    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return redirect()->route('crud.index')->with('error', 'No puedes eliminar tu propio usuario.');
        }

        $user->delete();

        return redirect()->route('users.index')->with('success', 'Usuario eliminado exitosamente.');
    }
}