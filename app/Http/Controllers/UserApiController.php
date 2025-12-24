<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Hobby;
use Illuminate\Http\Request;
use Tymon\JWTAuth\Facades\JWTAuth;

class UserApiController extends Controller
{
    public function __construct()
    {
        // $this->middleware('jwt.auth');
    }

    public function index()
    {
        return response()->json(User::with('hobbies')->get());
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

        return response()->json($user, 201);
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'hobbies' => 'required|array'
        ]);

        $user->update($request->only('name', 'email'));
        $user->hobbies()->delete(); //Untuk menghapus semua hobby lama
        foreach ($request->hobbies as $hobby) {
            $user->hobbies()->create(['hobby' => $hobby]);
        }

        return response()->json($user);
    }

    public function destroy(User $user)
    {
        $user->delete();
        return response()->json(['message' => 'User deleted successfully']);
    }
}
