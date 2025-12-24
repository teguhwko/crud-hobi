<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Hobby;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        $users = User::with('hobbies')->get();
        return view('users.index', compact('users'));
    }

    public function create()
    {
        return view('users.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,email',
            'hobbies' => 'required|array'
        ]);

        $user = User::create($request->only('name', 'email'));

        foreach ($request->hobbies as $hobby) {
            $user->hobbies()->create(['hobby' => $hobby]);
        }

        return redirect()->route('users.index')
            ->with('success', 'User berhasil ditambahkan!');
    }

    public function edit(User $user)
    {
        return view('users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'hobbies' => 'required|array'
        ]);

        $user->update($request->only('name', 'email'));

        //Update Hobby
        $user->hobbies()->delete(); //Gunanya untuk Hapus terlebih dahulu untuk semua hobby yang ada
        foreach ($request->hobbies as $hobby) {
            $user->hobbies()->create(['hobby' => $hobby]);
        }

        return redirect()->route('users.index')
            ->with('success', 'User berhasil diupdate!');
    }

    public function destroy(User $user)
    {
        $user->delete();
        return redirect()->route('users.index')
            ->with('success', 'User berhasil dihapus!');
    }
}
