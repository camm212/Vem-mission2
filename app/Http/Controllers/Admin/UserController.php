<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    /**
     * Liste des utilisateurs.
     */
    public function index()
    {
        $users = User::with('roles')
            ->latest()
            ->paginate(10);

        return view('admin.users.index', compact('users'));
    }

    /**
     * Formulaire de création.
     */
    public function create()
    {
        $roles = Role::where('guard_name', 'web')
            ->orderBy('name')
            ->get();

        return view('admin.users.create', compact('roles'));
    }

    /**
     * Enregistrer un nouvel utilisateur.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'role' => [
                'required',
                Rule::exists('roles', 'name')
                    ->where('guard_name', 'web'),
            ],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => $validated['password'],
        ]);

        $user->assignRole($validated['role']);

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Utilisateur créé avec succès.');
    }

    /**
     * Afficher un utilisateur.
     */
    public function show(string $id)
    {
        $user = User::findOrFail($id);

        return redirect()->route('admin.users.edit', $user);
    }

    /**
     * Formulaire de modification.
     */
    public function edit(string $id)
    {
        $user = User::with('roles')->findOrFail($id);

        $roles = Role::where('guard_name', 'web')
            ->orderBy('name')
            ->get();

        return view('admin.users.edit', compact('user', 'roles'));
    }

    /**
     * Mettre à jour un utilisateur.
     */
    public function update(Request $request, string $id)
    {
        $user = User::findOrFail($id);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
            'role' => [
                'required',
                Rule::exists('roles', 'name')
                    ->where('guard_name', 'web'),
            ],
        ]);

        // Empêcher un administrateur de retirer son propre rôle.
        if (
            $user->id === auth()->id()
            && $validated['role'] !== 'Administrateur'
        ) {
            return back()
                ->withErrors([
                    'role' => 'Vous ne pouvez pas retirer votre propre rôle Administrateur.',
                ])
                ->withInput();
        }

        // Ne pas laisser le système sans administrateur.
        if (
            $user->hasRole('Administrateur')
            && $validated['role'] !== 'Administrateur'
            && User::role('Administrateur')->where('id', '!=', $user->id)->count() === 0
        ) {
            return back()
                ->withErrors([
                    'role' => 'Impossible de retirer le dernier administrateur.',
                ])
                ->withInput();
        }

        $user->name = $validated['name'];
        $user->email = $validated['email'];

        if (!empty($validated['password'])) {
            $user->password = $validated['password'];
        }

        $user->save();

        $user->syncRoles([$validated['role']]);

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Utilisateur modifié avec succès.');
    }

    /**
     * Supprimer un utilisateur.
     */
    public function destroy(string $id)
    {
        $user = User::findOrFail($id);

        // Empêcher la suppression de son propre compte.
        if ($user->id === auth()->id()) {
            return back()->with(
                'error',
                'Vous ne pouvez pas supprimer votre propre compte.'
            );
        }

        // Protéger le dernier administrateur.
        if (
            $user->hasRole('Administrateur')
            && User::role('Administrateur')->where('id', '!=', $user->id)->count() === 0
        ) {
            return back()->with(
                'error',
                'Impossible de supprimer le dernier administrateur.'
            );
        }

        $user->delete();

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Utilisateur supprimé avec succès.');
    }
}
