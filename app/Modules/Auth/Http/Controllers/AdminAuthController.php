<?php

namespace Modules\Auth\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Modules\Auth\Http\Requests\LoginRequest;
use Modules\Auth\Http\Resources\AdminUserResource;

class AdminAuthController extends Controller
{
    public function login(LoginRequest $request)
    {
        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            throw ValidationException::withMessages([
                'email' => [__('Invalid email or password.')],
            ]);
        }

        if (!$user->is_active) {
            throw ValidationException::withMessages(['email' => [__('Account is disabled.')]]);
        }

        if (!$user->hasAnyRole(['admin', 'editor'])) {
            throw ValidationException::withMessages([
                'email' => [__('You do not have access to the admin panel.')],
            ]);
        }

        if ($request->device_name) {
            $user->tokens()->where('name', $request->device_name)->delete();
        }

        $token = $user->createToken(
            name: $request->device_name ?? 'dashboard',
            expiresAt: now()->addHours(12),
        )->plainTextToken;

        return response()->json([
            'token' => $token,
            'user' => new AdminUserResource($user->load('roles', 'permissions')),
        ]);
    }

    public function me(Request $request)
    {
        return new AdminUserResource($request->user()->load('roles', 'permissions'));
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();
        return response()->noContent();
    }
}