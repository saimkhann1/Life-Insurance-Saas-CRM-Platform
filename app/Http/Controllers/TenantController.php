<?php

namespace App\Http\Controllers;

use App\Models\Tenant;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use App\Http\Requests\Api\StoreTenantRequest;
use App\Http\Requests\Api\UpdateTenantRequest;

class TenantController extends Controller
{
    public function __construct()
    {
        $this->middleware('role:super-admin');
    }

    public function index()
    {
        $tenants = Tenant::withCount('users', 'leads')->get();

        return response()->json($tenants);
    }

    public function store(StoreTenantRequest $request)
    {
        $validated = $request->validated();

        $tenant = Tenant::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
        ]);

        if ($request->has('admin_email')) {
            User::create([
                'tenant_id' => $tenant->id,
                'name' => $request->admin_name ?? 'Admin',
                'email' => $request->admin_email,
                'password' => Hash::make($request->admin_password ?? 'Password123!'),
                'role' => 'account-admin',
            ]);
        }

        return response()->json($tenant, 201);
    }

    public function show(Tenant $tenant)
    {
        $tenant->load(['users' => fn($q) => $q->withCount('leads')]);
        return response()->json($tenant);
    }

    public function update(UpdateTenantRequest $request, Tenant $tenant)
    {
        // Ab aapka update completely validated aur secure hai
        $tenant->update($request->validated());

        return response()->json($tenant);
    }
    public function destroy(Tenant $tenant)
    {
        Tenant::destroy($tenant->id);

        return response()->noContent();
    }

    public function stats(Tenant $tenant)
    {
        return response()->json([
            'leads_count' => $tenant->leads()->count(),
            'users_count' => $tenant->users()->count(),
            'active_agents' => $tenant->users()->where('role', 'agent')->count(),
        ]);
}
}