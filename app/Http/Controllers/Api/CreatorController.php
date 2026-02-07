<?php

namespace App\Http\Controllers\Api;

use App\Models\Video;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CreatorController extends \App\Http\Controllers\Controller
{
    /**
     * Check if user is creator
     */
    private function checkCreator()
    {
        if (!Auth::check() || !Auth::user()->isCreator()) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized. Creator access required.'
            ], 403);
        }
        return null;
    }

    /**
     * Get creator dashboard stats
     * GET /api/v1/creator/dashboard
     */
    public function dashboard()
    {
        $response = $this->checkCreator();
        if ($response) return $response;

        try {
            $user = Auth::user();

            $stats = [
                'channel' => [
                    'name' => $user->channel_name,
                    'subscriber_count' => $user->subscribers_count,
                ],
                'videos' => [
                    'total' => Video::where('user_id', $user->id)->count(),
                    'approved' => Video::where('user_id', $user->id)->where('status', 'approved')->count(),
                    'pending' => Video::where('user_id', $user->id)->where('status', 'pending')->count(),
                    'rejected' => Video::where('user_id', $user->id)->where('status', 'rejected')->count(),
                ],
                'analytics' => [
                    'total_views' => Video::where('user_id', $user->id)->sum('views_count'),
                    'total_likes' => Video::where('user_id', $user->id)->sum('likes_count'),
                ],
            ];

            return response()->json([
                'success' => true,
                'data' => $stats,
                'message' => 'Dashboard stats retrieved successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    // ============================================
    // VIDEO MANAGEMENT
    // ============================================

    /**
     * List creator's videos
     * GET /api/v1/creator/videos
     */
    public function videos(Request $request)
    {
        $response = $this->checkCreator();
        if ($response) return $response;

        try {
            $user = Auth::user();
            $perPage = $request->get('per_page', 20);
            $status = $request->get('status');

            $query = Video::where('user_id', $user->id)->with('category');

            if ($status && in_array($status, ['pending', 'approved', 'rejected', 'draft'])) {
                $query->where('status', $status);
            }

            $videos = $query->orderBy('created_at', 'desc')->paginate($perPage);

            $videos->getCollection()->transform(function ($video) {
                return [
                    'id' => $video->id,
                    'title' => $video->title,
                    'slug' => $video->slug,
                    'status' => $video->status,
                    'visibility' => $video->visibility,
                    'thumbnail' => $video->thumbnail_path ? asset('storage/' . $video->thumbnail_path) : null,
                    'views_count' => $video->views_count,
                    'likes_count' => $video->likes_count,
                    'duration' => $video->duration,
                    'rejection_reason' => $video->rejection_reason,
                    'created_at' => $video->created_at->toIso8601String(),
                    'published_at' => $video->published_at?->toIso8601String(),
                    'category' => $video->category ? [
                        'id' => $video->category->id,
                        'name' => $video->category->name,
                    ] : null,
                ];
            });

            return response()->json([
                'success' => true,
                'data' => $videos,
                'message' => 'Videos retrieved successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get video details
     * GET /api/v1/creator/videos/{id}
     */
    public function showVideo($id)
    {
        $response = $this->checkCreator();
        if ($response) return $response;

        try {
            $user = Auth::user();
            $video = Video::with('category')->where('user_id', $user->id)->findOrFail($id);

            return response()->json([
                'success' => true,
                'data' => [
                    'id' => $video->id,
                    'title' => $video->title,
                    'slug' => $video->slug,
                    'description' => $video->description,
                    'status' => $video->status,
                    'visibility' => $video->visibility,
                    'thumbnail' => $video->thumbnail_path ? asset('storage/' . $video->thumbnail_path) : null,
                    'video_path' => $video->file_path ? asset('storage/' . $video->file_path) : null,
                    'file_name' => $video->file_name,
                    'file_size' => $video->file_size,
                    'format' => $video->format,
                    'duration' => $video->duration,
                    'views_count' => $video->views_count,
                    'likes_count' => $video->likes_count,
                    'tags' => $video->tags ? json_decode($video->tags) : [],
                    'rejection_reason' => $video->rejection_reason,
                    'created_at' => $video->created_at->toIso8601String(),
                    'published_at' => $video->published_at?->toIso8601String(),
                    'category' => $video->category ? [
                        'id' => $video->category->id,
                        'name' => $video->category->name,
                        'slug' => $video->category->slug,
                    ] : null,
                ],
                'message' => 'Video retrieved successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Video not found'
            ], 404);
        }
    }

    /**
     * Create new video
     * POST /api/v1/creator/videos
     */
    public function storeVideo(Request $request)
    {
        $response = $this->checkCreator();
        if ($response) return $response;

        try {
            $validated = $request->validate([
                'title' => 'required|string|max:255',
                'description' => 'nullable|string',
                'video' => 'required|file|mimes:mp4,mov,avi,mkv|max:512000',
                'thumbnail' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
                'category_id' => 'nullable|exists:categories,id',
                'visibility' => 'required|in:public,private,unlisted',
                'tags' => 'nullable|string',
            ]);

            // Handle video upload
            $videoFile = $request->file('video');
            $videoPath = $videoFile->store('videos', 'public');

            $fileSize = $videoFile->getSize();
            $fileName = $videoFile->getClientOriginalName();
            $fileExtension = $videoFile->getClientOriginalExtension();

            // Handle thumbnail upload
            $thumbnailPath = null;
            if ($request->hasFile('thumbnail')) {
                $thumbnailPath = $request->file('thumbnail')->store('thumbnails', 'public');
            }

            $video = Video::create([
                'title' => $validated['title'],
                'slug' => Str::slug($validated['title']) . '-' . Str::random(6),
                'description' => $validated['description'] ?? null,
                'file_path' => $videoPath,
                'thumbnail_path' => $thumbnailPath,
                'file_name' => $fileName,
                'file_size' => $fileSize,
                'format' => $fileExtension,
                'duration' => null,
                'status' => 'pending',
                'visibility' => $validated['visibility'],
                'user_id' => Auth::id(),
                'category_id' => $validated['category_id'] ?? null,
                'tags' => $validated['tags'] ? json_encode(explode(',', str_replace(' ', '', $validated['tags']))) : null,
                'published_at' => now(),
            ]);

            return response()->json([
                'success' => true,
                'data' => [
                    'id' => $video->id,
                    'title' => $video->title,
                    'slug' => $video->slug,
                    'status' => $video->status,
                    'thumbnail' => $video->thumbnail_path ? asset('storage/' . $video->thumbnail_path) : null,
                ],
                'message' => 'Video uploaded successfully! It will be available after approval.'
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 422);
        }
    }

    /**
     * Update video
     * PUT /api/v1/creator/videos/{id}
     */
    public function updateVideo(Request $request, $id)
    {
        $response = $this->checkCreator();
        if ($response) return $response;

        try {
            $user = Auth::user();
            $video = Video::where('user_id', $user->id)->findOrFail($id);

            $validated = $request->validate([
                'title' => 'sometimes|string|max:255',
                'description' => 'nullable|string',
                'thumbnail' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
                'category_id' => 'nullable|exists:categories,id',
                'visibility' => 'sometimes|in:public,private,unlisted',
                'tags' => 'nullable|string',
            ]);

            // Handle thumbnail update
            if ($request->hasFile('thumbnail')) {
                if ($video->thumbnail_path) {
                    Storage::disk('public')->delete($video->thumbnail_path);
                }
                $validated['thumbnail_path'] = $request->file('thumbnail')->store('thumbnails', 'public');
            }

            // Update tags
            if (isset($validated['tags'])) {
                $validated['tags'] = json_encode(explode(',', str_replace(' ', '', $validated['tags'])));
            }

            // Update slug if title changed
            if (isset($validated['title']) && $video->title !== $validated['title']) {
                $validated['slug'] = Str::slug($validated['title']) . '-' . Str::random(6);
            }

            $video->update($validated);

            return response()->json([
                'success' => true,
                'data' => [
                    'id' => $video->id,
                    'title' => $video->title,
                    'slug' => $video->slug,
                    'status' => $video->status,
                ],
                'message' => 'Video updated successfully!'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 422);
        }
    }

    /**
     * Delete video
     * DELETE /api/v1/creator/videos/{id}
     */
    public function destroyVideo($id)
    {
        $response = $this->checkCreator();
        if ($response) return $response;

        try {
            $user = Auth::user();
            $video = Video::where('user_id', $user->id)->findOrFail($id);

            // Delete files
            if ($video->file_path) {
                Storage::disk('public')->delete($video->file_path);
            }
            if ($video->thumbnail_path) {
                Storage::disk('public')->delete($video->thumbnail_path);
            }

            $video->delete();

            return response()->json([
                'success' => true,
                'message' => 'Video deleted successfully!'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    // ============================================
    // ANALYTICS
    // ============================================

    /**
     * Get channel analytics
     * GET /api/v1/creator/analytics
     */
    public function analytics(Request $request)
    {
        $response = $this->checkCreator();
        if ($response) return $response;

        try {
            $user = Auth::user();
            $limit = $request->get('limit', 10);

            $videos = Video::where('user_id', $user->id)
                ->orderBy('views_count', 'desc')
                ->limit($limit)
                ->get();

            $totalViews = Video::where('user_id', $user->id)->sum('views_count');
            $totalLikes = Video::where('user_id', $user->id)->sum('likes_count');
            $totalVideos = Video::where('user_id', $user->id)->count();

            $videos->transform(function ($video) {
                return [
                    'id' => $video->id,
                    'title' => $video->title,
                    'slug' => $video->slug,
                    'thumbnail' => $video->thumbnail_path ? asset('storage/' . $video->thumbnail_path) : null,
                    'views_count' => $video->views_count,
                    'likes_count' => $video->likes_count,
                ];
            });

            return response()->json([
                'success' => true,
                'data' => [
                    'summary' => [
                        'total_videos' => $totalVideos,
                        'total_views' => $totalViews,
                        'total_likes' => $totalLikes,
                        'subscriber_count' => $user->subscribers_count,
                    ],
                    'top_videos' => $videos,
                ],
                'message' => 'Analytics retrieved successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    // ============================================
    // CHANNEL SETTINGS
    // ============================================

    /**
     * Get channel settings
     * GET /api/v1/creator/settings
     */
    public function settings()
    {
        $response = $this->checkCreator();
        if ($response) return $response;

        try {
            $user = Auth::user();

            return response()->json([
                'success' => true,
                'data' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'channel_name' => $user->channel_name,
                    'bio' => $user->bio,
                    'avatar' => $user->avatar ? asset('storage/' . $user->avatar) : null,
                    'cover_image' => $user->cover_image ? asset('storage/' . $user->cover_image) : null,
                ],
                'message' => 'Settings retrieved successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update channel settings
     * PUT /api/v1/creator/settings
     */
    public function updateSettings(Request $request)
    {
        $response = $this->checkCreator();
        if ($response) return $response;

        try {
            $user = Auth::user();

            $validated = $request->validate([
                'name' => 'sometimes|string|max:255',
                'bio' => 'nullable|string|max:500',
                'channel_name' => 'nullable|string|max:100|unique:users,channel_name,' . $user->id,
                'avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
                'cover_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            ]);

            // Handle avatar upload
            if ($request->hasFile('avatar')) {
                if ($user->avatar) {
                    Storage::disk('public')->delete($user->avatar);
                }
                $user->avatar = $request->file('avatar')->store('avatars', 'public');
            }

            // Handle cover image upload
            if ($request->hasFile('cover_image')) {
                if ($user->cover_image) {
                    Storage::disk('public')->delete($user->cover_image);
                }
                $user->cover_image = $request->file('cover_image')->store('covers', 'public');
            }

            if (isset($validated['name'])) {
                $user->name = $validated['name'];
            }
            if (isset($validated['bio'])) {
                $user->bio = $validated['bio'];
            }
            if (isset($validated['channel_name'])) {
                $user->channel_name = $validated['channel_name'];
            }

            $user->save();

            return response()->json([
                'success' => true,
                'data' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'channel_name' => $user->channel_name,
                    'bio' => $user->bio,
                    'avatar' => $user->avatar ? asset('storage/' . $user->avatar) : null,
                    'cover_image' => $user->cover_image ? asset('storage/' . $user->cover_image) : null,
                ],
                'message' => 'Settings updated successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 422);
        }
    }

    // ============================================
    // SUBSCRIBERS
    // ============================================

    /**
     * Get channel subscribers
     * GET /api/v1/creator/subscribers
     */
    public function subscribers(Request $request)
    {
        $response = $this->checkCreator();
        if ($response) return $response;

        try {
            $user = Auth::user();
            $perPage = $request->get('per_page', 20);

            $subscribers = $user->subscribers()
                ->with(['subscriber:id,name,channel_name,avatar'])
                ->orderBy('created_at', 'desc')
                ->paginate($perPage);

            $subscribers->getCollection()->transform(function ($sub) {
                return [
                    'id' => $sub->subscriber->id,
                    'name' => $sub->subscriber->name,
                    'channel_name' => $sub->subscriber->channel_name,
                    'avatar' => $sub->subscriber->avatar ? asset('storage/' . $sub->subscriber->avatar) : null,
                    'subscribed_at' => $sub->created_at->toIso8601String(),
                ];
            });

            return response()->json([
                'success' => true,
                'data' => [
                    'total' => $user->subscribers_count,
                    'subscribers' => $subscribers,
                ],
                'message' => 'Subscribers retrieved successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    // ============================================
    // FEED (Videos from subscribed channels)
    // ============================================

    /**
     * Get feed videos from subscribed channels
     * GET /api/v1/creator/feed
     */
    public function feed(Request $request)
    {
        $response = $this->checkCreator();
        if ($response) return $response;

        try {
            $user = Auth::user();
            $perPage = $request->get('per_page', 12);

            $subscriptionIds = $user->subscriptions()->pluck('channel_id');

            $videos = Video::with(['user:id,name,channel_name,avatar', 'category:id,name,slug'])
                ->whereIn('user_id', $subscriptionIds)
                ->where('status', 'approved')
                ->where('visibility', 'public')
                ->orderBy('created_at', 'desc')
                ->paginate($perPage);

            // Add like status
            foreach ($videos as $video) {
                $video->is_liked = $video->isLikedBy($user);
            }

            $videos->getCollection()->transform(function ($video) {
                return [
                    'id' => $video->id,
                    'title' => $video->title,
                    'slug' => $video->slug,
                    'thumbnail' => $video->thumbnail_path ? asset('storage/' . $video->thumbnail_path) : null,
                    'duration' => $video->duration,
                    'views_count' => $video->views_count,
                    'likes_count' => $video->likes_count,
                    'is_liked' => $video->is_liked,
                    'published_at' => $video->published_at->toIso8601String(),
                    'creator' => [
                        'id' => $video->user->id,
                        'name' => $video->user->name,
                        'channel_name' => $video->user->channel_name,
                        'avatar' => $video->user->avatar ? asset('storage/' . $video->user->avatar) : null,
                    ],
                ];
            });

            return response()->json([
                'success' => true,
                'data' => $videos,
                'message' => 'Feed retrieved successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get popular videos
     *1/creator/videos/popular GET /api/v
     */
    public function popularVideos(Request $request)
    {
        $response = $this->checkCreator();
        if ($response) return $response;

        try {
            $user = Auth::user();
            $perPage = $request->get('per_page', 12);

            $videos = Video::where('user_id', $user->id)
                ->where('status', 'approved')
                ->where('visibility', 'public')
                ->orderBy('likes_count', 'desc')
                ->paginate($perPage);

            return response()->json([
                'success' => true,
                'data' => $videos,
                'message' => 'Popular videos retrieved successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get liked videos
     * GET /api/v1/creator/videos/liked
     */
    public function likedVideos(Request $request)
    {
        $response = $this->checkCreator();
        if ($response) return $response;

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
                    'published_at' => $video->published_at->toIso8601String(),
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
}
