<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Notifications\UserCreated;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $query = User::query();

        // Apply search filters using SearchService
        $config = \App\Services\SearchService::getUsersConfig();
        $query = \App\Services\SearchService::applyFilters($query, $request, $config);

        $users = $query->orderBy('created_at', 'desc')->paginate(10);

        // Preserve query parameters in pagination links
        $users->appends($request->query());

        return view('users.index', compact('users'));
    }

    public function create(): View
    {
        return view('users.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'role' => ['required', 'in:super_admin,admin,agent'],
            'phone' => ['nullable', 'string', 'max:20'],
            'position' => ['nullable', 'string', 'max:255'],
            'is_active' => ['boolean'],
            'email_verified' => ['boolean'],
        ]);

        $userData = [
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'phone' => $request->phone ?? null,
            'position' => $request->position ?? null,
            'is_active' => $request->boolean('is_active', true),
            'email_verified_at' => $request->boolean('email_verified', false) ? now() : null,
        ];

        $user = User::create($userData);

        // Notifier l'utilisateur de la création de son compte
        $user->notify(new UserCreated($user, $request->password));

        return redirect()->route('users.index')->with('success', 'Utilisateur créé avec succès.');
    }

    public function show(User $user): View
    {
        return view('users.show', compact('user'));
    }

    public function edit(User $user): View
    {
        return view('users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email,' . $user->id],
            'role' => ['required', 'in:super_admin,admin,agent'],
            'phone' => ['nullable', 'string', 'max:20'],
            'position' => ['nullable', 'string', 'max:255'],
            'is_active' => ['boolean'],
            'password' => ['nullable', 'confirmed', Rules\Password::defaults()],
        ]);

        $updateData = [
            'name' => $request->name,
            'email' => $request->email,
            'role' => $request->role,
            'phone' => $request->phone ?? null,
            'position' => $request->position ?? null,
            'is_active' => $request->boolean('is_active', false),
        ];

        // Only update password if provided
        if (!empty($request->password)) {
            $updateData['password'] = Hash::make($request->password);
        }

        $user->update($updateData);

        return redirect()->route('users.index')->with('success', 'Utilisateur mis à jour avec succès.');
    }

    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return redirect()->route('users.index')->with('error', 'Vous ne pouvez pas supprimer votre propre compte.');
        }

        $user->delete();
        return redirect()->route('users.index')->with('success', 'Utilisateur supprimé avec succès.');
    }

    /**
     * Toggle user status (active/inactive)
     */
    public function toggleStatus(Request $request, User $user)
    {
        if ($user->id === auth()->id()) {
            return response()->json([
                'success' => false,
                'message' => 'Vous ne pouvez pas modifier votre propre statut.'
            ], 400);
        }

        $request->validate([
            'is_active' => ['required', 'boolean']
        ]);

        $isActive = $request->boolean('is_active');
        $user->update(['is_active' => $isActive]);

        $status = $isActive ? 'activé' : 'désactivé';

        return response()->json([
            'success' => true,
            'message' => "Utilisateur {$status} avec succès."
        ]);
    }

    /**
     * Affiche la page de gestion des rôles
     */
    public function roles()
    {
        $roles = Role::with('permissions')->get();
        $permissions = Permission::all();
        return view('users.roles', compact('roles', 'permissions'));
    }

    /**
     * Crée un nouveau rôle
     */
    public function storeRole(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:roles,name',
            'permissions' => 'array'
        ]);

        $role = Role::create(['name' => $request->name]);

        if ($request->has('permissions')) {
            $role->syncPermissions($request->permissions);
        }

        return redirect()->route('users.roles')
            ->with('success', 'Rôle créé avec succès.');
    }

    /**
     * Met à jour un rôle existant
     */
    public function updateRole(Request $request, Role $role)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:roles,name,' . $role->id,
            'permissions' => 'array'
        ]);

        $role->update(['name' => $request->name]);

        if ($request->has('permissions')) {
            $role->syncPermissions($request->permissions);
        }

        return redirect()->route('users.roles')
            ->with('success', 'Rôle mis à jour avec succès.');
    }

    /**
     * Supprime un rôle
     */
    public function destroyRole(Role $role)
    {
        if ($role->users()->count() > 0) {
            return redirect()->route('users.roles')
                ->with('error', 'Impossible de supprimer ce rôle car il est attribué à des utilisateurs.');
        }

        $role->delete();
        return redirect()->route('users.roles')
            ->with('success', 'Rôle supprimé avec succès.');
    }

    /**
     * Attribue un rôle à un utilisateur
     */
    public function assignRole(Request $request, User $user)
    {
        $request->validate([
            'role' => 'required|exists:roles,name'
        ]);

        $user->assignRole($request->role);
        return redirect()->back()
            ->with('success', 'Rôle attribué avec succès.');
    }

    /**
     * Attribue une permission à un utilisateur
     */
    public function assignPermission(Request $request, User $user)
    {
        $request->validate([
            'permission' => 'required|exists:permissions,name'
        ]);

        $user->givePermissionTo($request->permission);
        return redirect()->back()
            ->with('success', 'Permission attribuée avec succès.');
    }
}
