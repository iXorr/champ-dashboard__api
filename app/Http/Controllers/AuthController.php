<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\User;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $data = $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        $user = User::where('email', $data['email'])->first();

        if (!$user || $user->password !== $data['password'])
            return response()->json([
                'errors' => [
                    'email' => [
                        'Your data is wrong.'
                    ]
                ]
            ], 422);

        return response()->json([
            'token' => $user->createToken('token-name')->plainTextToken
        ]);
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'password' => 'required|min:8'
        ]);

        $user = User::create($data);

        return response()->json([
            'message' => 'success'
        ], 201);
    }
}
