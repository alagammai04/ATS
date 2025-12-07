<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Role; // Assuming you have a Role model

class RoleController extends Controller
{
    public function index()
    {
        // Eager load the 'roles' relationship to prevent N+1 query issues.
        // Fetch all roles to pass to the view for the dropdown or display
        $roles = Role::all();
        // Pass both 'users' and 'roles' to the view
        return view('roles.index', compact( 'roles'));
    }

    /**
     * Show the form for creating a new role.
     *
     * @return \Illuminate\View\View
     */
    public function create()
    {
        return view('roles.create');
    }

    /**
     * Store a newly created role in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:ats_cfg_roles,name',
        ]);

        Role::create(['name' => $request->name]);

        return redirect()->route('roles.index')->with('success', 'Role created successfully.');
    }
}
