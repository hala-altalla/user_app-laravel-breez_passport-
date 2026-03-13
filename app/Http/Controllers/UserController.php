<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Database\Seeder;

class UserController extends Controller
{
    public function index()
    {

        $users = User::all();
        return view('user', compact('users'));
    }

    public function edit(User $user)
    {
        return view('useredit', compact('user'));

    }

    public function update(Request $request, User $user)
    {
        $user->update($request->all());
        return redirect()->route('users.index')
            ->with('success', 'User updated successfully.');
    }
}
