<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Http\Controllers\Controller; // Make sure to include this line

class Admin_UserController extends Controller
{


    public function index()
{
    $user = User::latest()->paginate(5);
    return view('admin_user', compact('user'));
}

public function show()
    {
        $user = User::all();
        return view('admin_user', ['user' => $user]);
    }

    public function addUser(Request $request)
    {
        // Validate the form data
        $request->validate([
            'name' => 'required|string',
            'email' => 'required|string',
            'password' => 'required|string',

        ]);

        // Create a new recipe in the database
        $user = new User();
        $user->name = $request->input('name');
        $user->email = $request->input('email');
        $user->password = $request->input('password');
        $user->save();

        // Redirect back to the admin panel or wherever you want
        return redirect()->route('admin_user')->with('success', 'User added successfully');
    }
    public function deleteUser($id)
    {
        $user = User::find($id);

        if (!$user) {
            return redirect()->route('admin_user')->with('error', 'User not found');
        }

        $user->delete();

        return redirect()->route('admin_user')->with('success', 'User deleted successfully');
    }
    public function editUser($id)
    {
        $user= User::find($id);

        if (!$user) {
            return redirect()->route('admin_user')->with('error', 'User not found');
        }

        return view('edit_user', compact('user'));
    }
    public function updateUser(Request $request, $id)
    {
        $user= User::find($id);

        if (!$user) {
            return redirect()->route('admin_user')->with('error', 'User not found');
        }

        // Validate the form data
        $request->validate([
            'name' => 'required|string',
            'email' => 'required|string',
        ]);

        // Update the recipe in the database
        $user->name = $request->input('name');
        $user->email = $request->input('email');
        $user->save();

        return redirect()->route('admin_user')->with('success', 'User updated successfully');
    }
    public function search(Request $request)
    {
        $query = $request->input('query');

        // Perform the search query on your users table
        $users = User::where('name', 'like', '%' . $query . '%')->get();

        return view('admin_user', ['user' => $users]);
    }
    public function reset(Request $request)
{
    // Check if there is a search query
    if ($request->has('query')) {
        $query = $request->input('query');

        // Perform the search query on your users table
        $users = User::where('name', 'like', '%' . $query . '%')->get();

        return view('admin_user', ['user' => $users, 'query' => $query]);
    }
    // If no search query, show all data
    $users = User::latest()->paginate(5);
    return view('admin_user', ['user' => $users]);

}
}
