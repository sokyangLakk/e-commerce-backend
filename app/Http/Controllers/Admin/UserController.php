<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller {
    public function index() {
        $users = User::select('id', 'name', 'email', 'is_admin', 'created_at')->get();
        return view('admin.users.index', compact('users'));
    }

    public function update(Request $request, User $user) {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'is_admin' => 'boolean'
        ]);

        $user->update($request->only('name', 'email', 'is_admin'));
        return redirect()->route('admin.users.index')->with('success', 'User updated');
    }

    public function destroy(User $user) {
        if ($user->is_admin) {
            return back()->with('error', 'Cannot delete admin users');
        }
        $user->delete();
        return redirect()->route('admin.users.index')->with('success', 'User deleted');
    }
}