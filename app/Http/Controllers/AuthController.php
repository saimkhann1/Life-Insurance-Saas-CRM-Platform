<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Tenant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Laravel\Sanctum\PersonalAccessToken;
use App\Http\Requests\Api\LoginRequest;
use App\Http\Requests\Api\RegisterRequest;

class AuthController extends Controller
{
    public function reguster(RegisterRequest $request)
    {
        $data = $request->validated();

        $tenant = Tenant::create([
            'name' => $data['tenant_name'],
            'email' => $data['email'],
            'subdomain' => null,
        ]);
        $user = User::create([
            'tenant_id' => $tenant->id,
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role' => 'account-admin',
        ]);
        $token = $user->createToken('auth_token')->plainTextToken;
        return response()->json([
            'user' => $user,
            'token' => $token,
            'tenant' => $tenant,
        ]);
    }
    public function login(LoginRequest $request) // 4. Yahan bhi custom request lagayi
    {
        $data = $request->validated();

        $user = User::firstWhere('email', $data['email']);

        if(!$user || !Hash::check($data['password'], $user->password))
        {
            throw ValidationException::withMessages([
              'email' => ['The provided credentials are incorrect.'],
            ]);
        }
        $user->tokens()->delete();
        $token = $user->createToken('auth_token', [$user->role ])->plainTextToken;
        return response()->json([
            'user' => $user,
            'token' => $token,
            'tenant' => $user->tenant,
            'role' => $user->role,
        ]);
        }
        public function logout(Request $request)
    {
        // Isme standard Request hi rahegi kyunke isme koi data validate nahi ho raha
        $request->user()->currentAccessToken()->delete();
        return response()->json(['message' => 'Logged out']);
    }

    public function user(Request $request)
    {
        // Isme bhi standard Request hi rahegi
        return response()->json($request->user()->load('tenant'));
    }
}
