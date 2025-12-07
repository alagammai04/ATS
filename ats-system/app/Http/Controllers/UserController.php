<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Role;

class UserController extends Controller
{
    /**
     * Display a listing of all users for admin management.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        // Eager load the 'roles' relationship to prevent N+1 query issues.
        $users = User::with('roles')->get();
        // Fetch all roles to pass to the view for the dropdown or display
        $roles = Role::all();
        // Pass both 'users' and 'roles' to the view
        return view('users.index', compact('users', 'roles'));
    }

    /**
     * Display a listing of all roles.
     *
     * @return \Illuminate\View\View
     */
    public function listRoles()
    {
        $roles = Role::all();
        return view('roles.index', compact('roles'));
    }

    public function create()
    {
        $roles = Role::all();
        return view('users.create', compact('roles'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
            'role_id' => 'required|exists:ats_cfg_roles,id',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'is_admin' => ($request->role_id == 1) ? 1 : 0, // Assuming role_id 1 is Superadmin
        ]);

        // Attach the role to the user
        $user->roles()->attach($request->role_id);

        return redirect()->route('users.index')->with('success', 'User created successfully.');
    }

    /**
     * Show the form for assigning roles to a specific user.
     *
     * @param  \App\Models\User  $user
     * @return \Illuminate\View\View
     */
    public function showAssignRolesForm(User $user)
    {
        $roles = Role::all();
        // Get the first role of the user, if it exists
        $userRole = $user->roles()->first();
        return view('users.assign-roles', compact('user', 'roles', 'userRole'));
    }

    /**
     * Assign a new role to a user.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\User  $user
     * @return \Illuminate\Http\RedirectResponse
     */
    public function assignRole(Request $request, User $user)
    {
        $request->validate([
            'role_id' => 'required|exists:ats_cfg_roles,id',
        ]);

        // Detach all existing roles and attach the new one
        $user->roles()->sync($request->role_id);

        return redirect()->back()->with('success', 'Role assigned successfully.');
    }
}
