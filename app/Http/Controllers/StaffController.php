<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class StaffController extends Controller
{
    /**
     * Show the staff registration form.
     */
    public function create()
    {
        // Matches your folder structure: resources/views/admin/register_staff.blade.php
        return view('admin.register_staff');
    }

    /**
     * Store a new staff member in the database.
     */
    public function store(Request $request)
    {
        // 1. Validate the input data
        $request->validate([
            'name' => 'required|string|max:255',
            'login_id' => 'required|string|unique:users,login_id',
            'role_id' => 'required|integer', // Changed to integer for easier setup
            'password' => 'required|string|min:6|confirmed', // Must be at least 6 chars
        ]);

        // 2. Save to 'users' table using your custom columns
        User::create([
            'name' => $request->name,
            'login_id' => $request->login_id,
            'role_id' => $request->role_id,
            'password' => Hash::make($request->password),
        ]);

        // 3. Return to form with a success message
        return redirect()->route('admin.register-staff')->with('success', 'New staff member registered successfully!');
    }


    /**
 * Display a listing of all staff members.
 * Use: Shows the 'Staff Management' table.
 */
public function index(Request $request) {
    $query = User::with('role'); // Eager load roles to prevent extra queries

    if ($request->filled('search')) {
        $searchTerm = $request->search;
        $query->where(function($q) use ($searchTerm) {
            $q->where('name', 'like', '%' . $searchTerm . '%')
              ->orWhere('login_id', 'like', '%' . $searchTerm . '%');
        });
    }

    $staffMembers = $query->latest()->paginate(10);
    return view('admin.staff_index', compact('staffMembers'));
}

/**
 * Remove the specified staff member from the database.
 */
public function destroy($id)
{
    // Prevent the admin from accidentally deleting themselves
    if (auth()->id() == $id) {
        return redirect()->back()->with('error', 'You cannot delete your own account!');
    }

    $user = User::findOrFail($id);
    $user->delete();

    return redirect()->route('admin.staff.index')->with('success', 'Staff member removed successfully.');
}

public function edit($id)
{
    $staff = User::findOrFail($id);
    return view('admin.staff_edit', compact('staff'));
}

public function update(Request $request, $id)
{
    $user = User::findOrFail($id);
    
    $request->validate([
        'name' => 'required|string|max:255',
        'role_id' => 'required|integer',
        'password' => 'nullable|string|min:6|confirmed', // Nullable so it's only required if changing
    ]);

    $user->name = $request->name;
    $user->role_id = $request->role_id;

    if ($request->filled('password')) {
        $user->password = Hash::make($request->password);
    }

    $user->save();

    return redirect()->route('admin.staff.index')->with('success', 'Staff information updated!');
}
}