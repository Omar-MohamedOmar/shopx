<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Services\AlertService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Spatie\Permission\Models\Role;

class RoleUserController extends Controller implements HasMiddleware
{
    public static function Middleware() : array
    {
        return [
            new Middleware('permission:Role User Management')
        ];
    }

    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $admins = Admin::all();
        return view('admin.role-user.index', compact('admins'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        $roles = Role::all();
        return view('admin.role-user.create', compact('roles'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:admins,email',
            'password' => 'required|confirmed|min:8',
            'role' => 'required'
        ]);

        $role = Role::findOrFail($request->role);

        if ($role->name == 'Super Admin') {
            AlertService::error('You can not create Super Admin user.');
            return to_route('admin.role-users.index');
        }

        $role_user = Admin::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password)
        ]);

        $role_user->assignRole($role);

        AlertService::created(null, 'Role user has been created.');

        return to_route('admin.role-users.index');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Admin $role_user)
    {
        $roles = Role::all();
        return view('admin.role-user.edit', compact('role_user', 'roles'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Admin $role_user)
    {
        if ($role_user->hasRole('Super Admin')) {
            AlertService::error('You can not update Super Admin user.');
            return to_route('admin.role-users.index');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:admins,email,' . $role_user->id,
            'role' => 'required'
        ]);

        $role = Role::findOrFail($request->role);

        if ($role->name == 'Super Admin') {
            AlertService::error('You can not update Super Admin user.');
            return to_route('admin.role-users.index');
        }

        $data = [
            'name' => $request->name,
            'email' => $request->email
        ];

        if ($request->filled('password')) {
            $request->validate([
                'password' => 'required|confirmed|min:8'
            ]);
            $data['password'] = Hash::make($request->password);
        }

        $role_user->update($data);

        $role_user->assignRole($role);

        AlertService::updated(null, 'Role user has been updated.');

        return to_route('admin.role-users.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Admin $role_user): JsonResponse
    {
        if ($role_user->hasRole('Super Admin')) {
            AlertService::error('You can not delete Super Admin user.');
            return response()->json(['status' => 'error', 'message' => 'You can not delete Super Admin user.']);
        }

        try {
            foreach ($role_user->getRoleNames() as $role) {
                $role_user->removeRole($role);
            }

            $role_user->delete();

            AlertService::deleted(null, 'Role user has been deleted.');

            return response()->json(['status' => 'success', 'message' => 'Deleted Successfully.']);
        } catch (\Throwable $th) {
            Log::error("Role Delete Error: ", $th);
            return response()->json(['status' => 'error', 'message' => $th->getMessage()]);
        }
    }
}
