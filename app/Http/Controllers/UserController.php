<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        $users = \App\Models\User::all();
        return view('user.index', compact('users'));
    }

    public function create()
    {
        return view('user.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama'     => 'required',
            'email'    => 'required|email|unique:users,email',
            'username' => 'required|unique:users,username',
            'password' => 'required|min:6',
        ]);
        $user = new \App\Models\User;
        $user->name     = $request->nama;
        $user->username = $request->username;
        $user->email    = $request->email;
        $user->password = \Hash::make($request->password);
        $user->level    = json_encode($request->level ?? []);
        $user->status   = 'ACTIVE';
        $user->save();
        return redirect()->route('users.index')->with('status', 'User baru berhasil ditambahkan!');
    }

    public function show($id) {}

    public function edit($id)
    {
        $user = \App\Models\User::findOrFail($id);
        return view('user.edit', compact('user'));
    }

    public function update(Request $request, $id)
    {
        $user = \App\Models\User::findOrFail($id);
        $request->validate([
            'nama'     => 'required',
            'email'    => 'required|email|unique:users,email,'.$id,
            'username' => 'required|unique:users,username,'.$id,
        ]);
        $user->name     = $request->nama;
        $user->username = $request->username;
        $user->email    = $request->email;
        $user->level    = json_encode($request->level ?? []);
        if ($request->filled('password')) {
            $user->password = \Hash::make($request->password);
        }
        $user->save();
        return redirect()->route('users.index')->with('status', 'User berhasil diubah!');
    }

    public function destroy($id)
    {
        $user = \App\Models\User::findOrFail($id);
        $user->delete();
        return redirect()->route('users.index')->with('status', 'User berhasil dihapus!');
    }
}