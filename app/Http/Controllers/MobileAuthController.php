<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class MobileAuthController extends Controller
{
    public function login(Request $request)
    {
        $request->validate([
            'identifier' => 'required|string',
            'password'   => 'required|string',
        ]);

        $user = User::where('email', $request->identifier)->first();

        if (! $user || ! Hash::check($request->password, $user->password)) {
            return response()->json([
                'success' => false,
                'message' => 'Identifiants incorrects.',
            ], 401);
        }

        // Revoke old tokens, issue fresh one
        $user->tokens()->delete();
        $token = $user->createToken('flutter-app')->plainTextToken;

        // Load profile + latest enrollment
        $profile = $user->studentProfile()->with(['activeApplication'])->first();

        return response()->json([
            'success' => true,
            'token'   => $token,
            'user'    => [
                'id'              => $user->id,
                'name'            => $user->name,
                'email'           => $user->email,
                'role'            => $user->role,
                'student_profile' => $profile,
            ],
        ]);
    }

    public function me(Request $request)
    {
        $user = $request->user()->load('studentProfile.activeApplication');

        return response()->json([
            'success' => true,
            'user'    => $user,
        ]);
    }
}