<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class AdminController extends Controller
{
    public function users()
    {
        $users = User::where('role', 'user')->get();  // Only non-admins
        return view('admin.users', compact('users'));
    }

    public function updateStatus(Request $request, $id)
    {
        $user = User::findOrFail($id);
        $user->status = $request->status;  // active, deactivated, pending
        $user->save();
        return redirect()->back()->with('success', 'User status updated!');
    }
}