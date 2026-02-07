<?php

namespace App\Http\Controllers\Api;

use App\Models\User;
use App\Models\Video;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class UserController extends \App\Http\Controllers\Controller
{
    /**
     * Get current user profile
     * GET /api/v1/users/me
     */
    public function me()
    {
        try {
            $user = Auth::user();

            return response()->json([
                'success' => true,
                'data' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'role' => $user->role,
                    'channel_name' => $user->channel_name,
                    'bio' => $user->bio,
                    'avatar' => $user->avatar ? asset('storage/' . $user->avatar) : null,
                    'cover_image' => $user->cover_image ? asset('storage/' . $user->cover_image) : null,
                    'status' => $user->status,
                    'subscribers_count' => $user->subscribers_count,
                    'subscribed_channels_count' => $user->subscriptions()->count(),
                    'liked_videos_count' => $user->likedVideos()->count(),
                    'videos_count' => $user->videos()->where('status', 'approved')->count(),
                    'created_at' => $user->created_at->toIso8601String(),
                ],
                'message' => 'User profile retrieved successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update current user profile
     * PUT /api/v1/users/me
     */
    public function update(Request $request)
    {
        try {
            $user = Auth::user();

            $validated = $request->validate([
                'name' => 'sometimes|string|max:255',
                'bio' => 'nullable|string|max:500',
                'channel_name' => 'nullable|string|max:100|unique:users,channel_name,' . $user->id,
                'avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
                'cover_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            ]);

            // Update name
            if (isset($validated['name'])) {
                $user->name = $validated['name'];
            }

            // Update bio
            if (isset($validated['bio'])) {
                $user->bio = $validated['bio'];
            }

            // Update channel name
            if (isset($validated['channel_name'])) {
                $user->channel_name = $validated['channel_name'];
            }

            // Handle avatar upload
            if ($request->hasFile('avatar')) {
                // Delete old avatar
                if ($user->avatar) {
                    Storage::disk('public')->delete($user->avatar);
                }
                $user->avatar = $request->file('avatar')->store('avatars', 'public');
            }

            // Handle cover image upload
            if ($request->hasFile('cover_image')) {
                // Delete old cover
                if ($user->cover_image) {
                    Storage::disk('public')->delete($user->cover_image);
                }
                $user->cover_image = $request->file('cover_image')->store('covers', 'public');
            }

            $user->save();

            return response()->json([
                'success' => true,
                'data' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'role' => $user->role,
                    'channel_name' => $user->channel_name,
                    'bio' => $user->bio,
                    'avatar' => $user->avatar ? asset('storage/' . $user->avatar) : null,
                    'cover_image' => $user->cover_image ? asset('storage/' . $user->cover_image) : null,
                ],
                'message' => 'Profile updated successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 422);
        }
    }

    /**
     * Change password
     * POST /api/v1/users/me/password
     */
    public function changePassword(Request $request)
    {
        try {
            $request->validate([
                'current_password' => 'required',
                'password' => 'required|string|min:6|confirmed',
            ]);

            $user = Auth::user();

            // Verify current password
            if (!Hash::check($request->current_password, $user->password)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Current password is incorrect'
                ], 400);
            }

            $user->update([
                'password' => Hash::make($request->password)
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Password changed successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 422);
        }
    }

    /**
     * Get user's liked videos
     * GET /api/v1/users/me/liked-videos
     */
    public function likedVideos(Request $request)
    {
        try {
            $user = Auth::user();

            $perPage = $request->get('per_page', 12);

            $likedVideos = $user->likedVideos()
                ->with(['user:id,name,channel_name', 'category:id,name,slug'])
                ->where('status', 'approved')
                ->where('visibility', 'public')
                ->orderBy('likes.created_at', 'desc')
                ->paginate($perPage);

            $likedVideos->getCollection()->transform(function ($video) {
                return [
                    'id' => $video->id,
                    'title' => $video->title,
                    'slug' => $video->slug,
                    'thumbnail' => $video->thumbnail_path ? asset('storage/' . $video->thumbnail_path) : null,
                    'duration' => $video->duration,
                    'views_count' => $video->views_count,
                    'likes_count' => $video->likes_count,
                    'is_liked' => true,
                    'published_at' => $video->published_at->toIso8601String(),
                    'liked_at' => $video->pivot->created_at->toIso8601String(),
                    'creator' => [
                        'id' => $video->user->id,
                        'name' => $video->user->name,
                        'channel_name' => $video->user->channel_name,
                    ],
                ];
            });

            return response()->json([
                'success' => true,
                'data' => $likedVideos,
                'message' => 'Liked videos retrieved successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get user's subscriptions
     * GET /api/v1/users/me/subscriptions
     */
    public function subscriptions(Request $request)
    {
        try {
            $user = Auth::user();

            $perPage = $request->get('per_page', 20);

            $subscriptions = $user->subscriptions()
                ->with(['channel' => function($query) {
                    $query->withCount(['videos' => function($q) {
                        $q->where('status', 'approved');
                    }]);
                }])
                ->orderBy('created_at', 'desc')
                ->paginate($perPage);

            $subscriptions->getCollection()->transform(function ($sub) {
                $channel = $sub->channel;
                return [
                    'id' => $channel->id,
                    'name' => $channel->name,
                    'channel_name' => $channel->channel_name,
                    'avatar' => $channel->avatar ? asset('storage/' . $channel->avatar) : null,
                    'bio' => $channel->bio,
                    'subscribers_count' => $channel->subscribers_count,
                    'videos_count' => $channel->videos_count,
                    'subscribed_at' => $sub->created_at->toIso8601String(),
                ];
            });

            return response()->json([
                'success' => true,
                'data' => $subscriptions,
                'message' => 'Subscriptions retrieved successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get user's watch history
     * GET /api/v1/users/me/history
     */
    public function history(Request $request)
    {
        try {
            $user = Auth::user();

            // Note: You need to add a watch_history table for this feature
            // For now, returning empty
            return response()->json([
                'success' => true,
                'data' => [
                    'videos' => [],
                    'message' => 'Watch history feature coming soon'
                ],
                'message' => 'Watch history retrieved successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get other user profile
     * GET /api/v1/users/{id}
     */
    public function show($id)
    {
        try {
            $profileUser = User::withCount(['videos' => function($query) {
                    $query->where('status', 'approved');
                }])
                ->findOrFail($id);

            // Check if current user is subscribed
            $isSubscribed = false;
            if (Auth::check()) {
                $isSubscribed = Auth::user()->isSubscribedTo($profileUser);
            }

            return response()->json([
                'success' => true,
                'data' => [
                    'id' => $profileUser->id,
                    'name' => $profileUser->name,
                    'channel_name' => $profileUser->channel_name,
                    'bio' => $profileUser->bio,
                    'avatar' => $profileUser->avatar ? asset('storage/' . $profileUser->avatar) : null,
                    'role' => $profileUser->role,
                    'subscribers_count' => $profileUser->subscribers_count,
                    'videos_count' => $profileUser->videos_count,
                    'is_subscribed' => $isSubscribed,
                    'created_at' => $profileUser->created_at->toIso8601String(),
                ],
                'message' => 'User profile retrieved successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'User not found'
            ], 404);
        }
    }

    /**
     * Delete account
     * DELETE /api/v1/users/me
     */
    public function destroy(Request $request)
    {
        try {
            $request->validate([
                'password' => 'required',
            ]);

            $user = Auth::user();

            // Verify password
            if (!Hash::check($request->password, $user->password)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Password is incorrect'
                ], 400);
            }

            // Logout user
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            // Delete user
            $user->delete();

            return response()->json([
                'success' => true,
                'message' => 'Account deleted successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 422);
        }
    }
}

