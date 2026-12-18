<?php

namespace App\Http\Controllers;

use App\Models\Staff;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    public function index()
    {
        $users = User::with('staff')->paginate(20);

        return view('users.index', compact('users'));
    }

    public function create()
    {
        $roles = Role::all();
        $staff = Staff::orderBy('username')->get();

        return view('users.create', compact('roles', 'staff'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
            'roles'    => 'array',
            'roles.*'  => 'exists:roles,id',
            'staff_id' => 'nullable|exists:staff,id|unique:users,staff_id',
        ]);

        $user = User::create([
            'name'     => $validated['name'],
            'email'    => $validated['email'],
            'password' => Hash::make($validated['password']),
            'staff_id' => $validated['staff_id'] ?? null,
        ]);

        if (!empty($validated['roles'])) {
            $user->syncRoles(Role::whereIn('id', $validated['roles'])->get());
        }

        return redirect()->route('users.index')
                         ->with('success', 'Usuario creado exitosamente.');
    }

    public function show(User $user)
    {
        $user->load('staff');

        return view('users.show', compact('user'));
    }

    public function edit(User $user)
    {
        $roles = Role::all();
        $staff = Staff::orderBy('username')->get();

        return view('users.edit', compact('user', 'roles', 'staff'));
    }

    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email,' . $user->id,
            'password' => 'nullable|string|min:8|confirmed',
            'roles'    => 'array',
            'roles.*'  => 'exists:roles,id',
            'staff_id' => 'nullable|exists:staff,id|unique:users,staff_id,' . $user->id,
        ]);

        $user->update([
            'name'     => $validated['name'],
            'email'    => $validated['email'],
            'staff_id' => $validated['staff_id'] ?? null,
        ]);

        if (!empty($validated['password'])) {
            $user->update(['password' => Hash::make($validated['password'])]);
        }

        if (isset($validated['roles'])) {
            $user->syncRoles(Role::whereIn('id', $validated['roles'])->get());
        }

        return redirect()->route('users.index')
                         ->with('success', 'Usuario actualizado.');
    }

    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'No puedes eliminar tu propio usuario.');
        }

        $user->delete();

        return redirect()->route('users.index')
                         ->with('success', 'Usuario eliminado.');
    }

    public function editPermissions(User $user)
    {
        $permissions = Permission::all();
        $userPermissions = $user->getAllPermissions()->pluck('name')->toArray();

        return view('users.permissions', compact('user', 'permissions', 'userPermissions'));
    }

    public function updatePermissions(Request $request, User $user)
    {
        $validated = $request->validate([
            'permissions'   => 'array',
            'permissions.*' => 'exists:permissions,id',
        ]);

        $user->syncPermissions(
            Permission::whereIn('id', $validated['permissions'] ?? [])->get()
        );

        return redirect()->route('users.index')
                         ->with('success', 'Permisos actualizados.');
    }
}
