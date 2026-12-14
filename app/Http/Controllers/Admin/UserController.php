<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;

use App\Models\Site;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::with(['roles', 'site']);

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(fn ($q) => $q->where('name', 'like', "%{$s}%")
                ->orWhere('email', 'like', "%{$s}%")
                ->orWhere('matricule', 'like', "%{$s}%"));
        }

        if ($request->filled('role')) {
            $query->role($request->role);
        }

        if ($request->filled('site_id')) {
            $query->where('site_id', $request->site_id);
        }

        $users = $query->orderBy('name')->paginate(12)->withQueryString();
        $roles = Role::all();
        $sites = Site::all();

        $stats = [
            'total' => User::count(),
            'actifs' => User::where('actif', true)->count(),
            'valideurs' => User::where('plafond_validation_achat', '>', 0)->count(),
        ];

        return view('users.index', compact('users', 'roles', 'sites', 'stats'));
    }

    public function create()
    {
        $roles = Role::all();
        $sites = Site::all();
        return view('users.create', compact('roles', 'sites'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'matricule' => 'required|string|max:30|unique:users,matricule',
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
            'poste' => 'nullable|string|max:120',
            'site_id' => 'nullable|exists:sites,id',
            'plafond_validation_achat' => 'required|numeric|min:0',
            'role' => 'required|exists:roles,name',
            'actif' => 'boolean',
        ]);

        $user = User::create([
            'matricule' => strtoupper($data['matricule']),
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'poste' => $data['poste'] ?? null,
            'site_id' => $data['site_id'] ?? null,
            'plafond_validation_achat' => $data['plafond_validation_achat'],
            'actif' => $request->boolean('actif', true),
        ]);

        $user->syncRoles([$data['role']]);

        return redirect()->route('users.index')->with('success', "Collaborateur {$user->name} créé avec le rôle {$data['role']}.");
    }

    public function edit(User $user)
    {
        $roles = Role::all();
        $sites = Site::all();
        return view('users.edit', compact('user', 'roles', 'sites'));
    }

    public function update(Request $request, User $user)
    {
        $data = $request->validate([
            'matricule' => ['required', 'string', 'max:30', Rule::unique('users', 'matricule')->ignore($user->id)],
            'name' => 'required|string|max:255',
            'email' => ['required', 'email', Rule::unique('users', 'email')->ignore($user->id)],
            'password' => 'nullable|string|min:8|confirmed',
            'poste' => 'nullable|string|max:120',
            'site_id' => 'nullable|exists:sites,id',
            'plafond_validation_achat' => 'required|numeric|min:0',
            'role' => 'required|exists:roles,name',
        ]);

        $payload = [
            'matricule' => strtoupper($data['matricule']),
            'name' => $data['name'],
            'email' => $data['email'],
            'poste' => $data['poste'] ?? null,
            'site_id' => $data['site_id'] ?? null,
            'plafond_validation_achat' => $data['plafond_validation_achat'],
            'actif' => $request->boolean('actif'),
        ];

        if (!empty($data['password'])) {
            $payload['password'] = Hash::make($data['password']);
        }

        $user->update($payload);
        $user->syncRoles([$data['role']]);

        return redirect()->route('users.index')->with('success', "Profil de {$user->name} mis à jour.");
    }

    public function toggleActif(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Vous ne pouvez pas désactiver votre propre compte.');
        }

        $user->update(['actif' => !$user->actif]);
        $etat = $user->actif ? 'réactivé' : 'suspendu';

        return back()->with('success', "Le compte de {$user->name} a été {$etat}.");
    }
}
