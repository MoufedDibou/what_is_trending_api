<?php

namespace Modules\Auth\Http\Controllers\Admin;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Modules\Auth\Http\Resources\AdminUserResource;

class AdminUserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::query()->with('roles');

        if ($request->filled('search')) {
            $s = $request->string('search')->toString();
            $query->where(fn($q) => $q
                ->where('name', 'like', "%{$s}%")
                ->orWhere('email', 'like', "%{$s}%")
            );
        }

        if ($request->filled('role')) {
            $query->role($request->string('role')->toString());
        }

        $perPage = min((int) $request->query('per_page', 20), 100);

        return AdminUserResource::collection($query->latest()->paginate($perPage));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'phone' => ['nullable', 'string', 'max:20'],
            'locale' => ['nullable', 'in:ar,en'],
            'role' => ['required', Rule::in(['admin', 'editor'])],
            'is_active' => ['boolean'],
        ]);

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'phone' => $data['phone'] ?? null,
            'locale' => $data['locale'] ?? 'ar',
            'is_active' => $data['is_active'] ?? true,
        ]);

        $user->assignRole($data['role']);

        return (new AdminUserResource($user->load('roles')))->response()->setStatusCode(201);
    }

    public function show(User $user)
    {
        return new AdminUserResource($user->load('roles'));
    }

    public function update(Request $request, User $user)
    {
        $data = $request->validate([
            'name' => ['sometimes', 'string', 'max:255'],
            'email' => ['sometimes', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
            'phone' => ['nullable', 'string', 'max:20'],
            'locale' => ['nullable', 'in:ar,en'],
            'is_active' => ['sometimes', 'boolean'],
        ]);

        if (!empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        $user->update($data);

        return new AdminUserResource($user->fresh()->load('roles'));
    }

    public function updateRole(Request $request, User $user)
    {
        $data = $request->validate(['role' => ['required', Rule::in(['admin', 'editor'])]]);

        $user->syncRoles([$data['role']]);
        $user->tokens()->delete();

        return new AdminUserResource($user->fresh()->load('roles'));
    }

    public function destroy(Request $request, User $user)
    {
        if ($request->user()->id === $user->id) {
            return response()->json(['message' => __('You cannot delete your own account.')], 422);
        }

        $user->tokens()->delete();
        $user->delete();

        return response()->noContent();
    }
}