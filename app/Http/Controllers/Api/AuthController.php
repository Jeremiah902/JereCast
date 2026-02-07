<?php

namespace App\Http\Controllers\Api;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AuthController extends \App\Http\Controllers\Controller
{
    public function register(Request $request)
    {
        try {
            $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|string|email|max:255|unique:users',
                'password' => 'required|string|min:6|confirmed',
                'role' => 'required|string|in:user,creator',
                'channel_name' => 'nullable|string|max:100',
                'agree_terms' => 'required|accepted',
            ]);

            $channelName = null;
            if ($request->role === 'creator') {
                if (empty($request->channel_name)) {
                    $channelName = Str::slug($request->name) . '-' . rand(100, 999);
                } else {
                    $channelName = $request->channel_name;
                }
            }

            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'role' => $request->role,
                'channel_name' => $channelName,
                'status' => 'active',
                'email_verified_at' => now(),
            ]);

            $token = $user->createToken('jerecast-mobile')->plainTextToken;

            return response()->json([
                'success' => true,
                'message' => 'Registration successful',
                'data' => [
                    'user' => [
                        'id' => $user->id,
                        'name' => $user->name,
                        'email' => $user->email,
                        'role' => $user->role,
                        'channel_name' => $user->channel_name,
                    ],
                    'token' => $token,
                    'token_type' => 'Bearer'
                ]
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 422);
        }
    }

    public function checkChannel(Request $request)
    {
        try {
            $request->validate([
                'channel_name' => 'required|string|max:100',
            ]);

            $exists = User::where('channel_name', $request->channel_name)->exists();

            return response()->json([
                'success' => true,
                'data' => [
                    'available' => !$exists,
                    'channel_name' => $request->channel_name,
                    'suggestions' => $exists ? [
                        $request->channel_name . '-1',
                        $request->channel_name . '-2',
                        $request->channel_name . '-official'
                    ] : []
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 422);
        }
    }

    public function login(Request $request)
    {
        try {
            $request->validate([
                'email' => 'required|email',
                'password' => 'required',
            ]);

            $user = User::where('email', $request->email)->first();

            if (!$user || !Hash::check($request->password, $user->password)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid credentials'
                ], 401);
            }

            $token = $user->createToken('jerecast-mobile')->plainTextToken;

            return response()->json([
                'success' => true,
                'message' => 'Login successful',
                'data' => [
                    'user' => [
                        'id' => $user->id,
                        'name' => $user->name,
                        'email' => $user->email,
                        'role' => $user->role,
                        'channel_name' => $user->channel_name,
                    ],
                    'token' => $token,
                    'token_type' => 'Bearer'
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 422);
        }
    }
}
