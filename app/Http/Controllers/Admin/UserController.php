<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $users = User::with(['country', 'province', 'city', 'roles'])
            ->orderBy('name')
            ->paginate(15);

        return view('admin.user.index', compact('users'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(User $user)
    {
        $user->load([
            'country',
            'province',
            'city',
            'roles',
            'genres',
        ]);

        return view('admin.user.show', compact('user'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(User $user)
    {
        $user->load('roles');
        $roles = \Spatie\Permission\Models\Role::orderBy('name')->get();

        return view('admin.user.edit', compact('user', 'roles'));
    }
    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'roles' => ['nullable', 'array'],
            'roles.*' => ['exists:roles,name'],
        ]);

        $user->update(['name' => $validated['name']]);
        $user->syncRoles($validated['roles'] ?? []);

        return redirect()
            ->route('admin.users.index')
            ->with('status', 'Usuario actualizado correctamente.');
    }
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

        public function suspend(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'No puedes suspenderte a ti mismo.');
        }

        $user->suspend();

        return back()->with('status', "Usuario {$user->name} suspendido correctamente.");
    }

    public function reinstate(User $user)
    {
        $user->reinstate();

        return back()->with('status', "Usuario {$user->name} reactivado correctamente.");
    }
}
