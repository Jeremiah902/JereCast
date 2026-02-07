<?php

namespace App\Http\Controllers\Api;

use App\Models\User;
use App\Models\Video;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ChannelController extends \App\Http\Controllers\Controller
{
    /**
     * Get channel details
     * GET /api/v1/channels/{id}
     */
    public function show($id)
    {
        try {
            $channel = User::with(['videos' => function($query) {
                    $query->where('status', 'approved')
                          ->where('visibility', 'public')
                          ->orderBy('created_at', 'desc')
                          ->limit(10);
                }])
                ->withCount(['videos' => function($query) {
                    $query->where('status', 'approved');
                }])
                ->findOrFail($id);

            // Check if user is subscribed
            $isSubscribed = false;
            if (Auth::check()) {
                $isSubscribed = Auth::user()->isSubscribedTo($channel);
            }

            return response()->json([
                'success' => true,
                'data' => [
                    'id' => $channel->id,
                    'name' => $channel->name,
                    'channel_name' => $channel->channel_name,
                    'bio' => $channel->bio,
                    'avatar' => $channel->avatar ? asset('storage/' . $channel->avatar) : null,
                    'cover_image' => $channel->cover_image ? asset('storage/' . $channel->cover_image) : null,
                    'role' => $channel->role,
                    'subscribers_count' => $channel->subscribers_count,
                    'videos_count' => $channel->videos_count,
                    'total_views' => $channel->videos()->where('status', 'approved')->sum('views_count'),
                    'is_subscribed' => $isSubscribed,
                    'created_at' => $channel->created_at->toIso8601String(),
                ],
                'message' => 'Channel retrieved successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Channel not found'
            ], 404);
        }
    }

    /**
     * Get channel videos
     * GET /api/v1/channels/{id}/videos
     */
    public function videos(Request $request, $id)
    {
        try {
            $channel = User::findOrFail($id);

            $perPage = $request->get('per_page', 12);

            $videos = Video::with(['user:id,name,channel_name', 'category:id,name,slug'])
                          ->where('user_id', $channel->id)
                          ->where('status', 'approved')
                          ->where('visibility', 'public')
                          ->orderBy('created_at', 'desc')
                          ->paginate($perPage);

            // Check if subscribed
            $isSubscribed = false;
            if (Auth::check()) {
                $isSubscribed = Auth::user()->isSubscribedTo($channel);
                foreach ($videos as $video) {
                    $video->is_liked = $video->isLikedBy(Auth::user());
                }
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
                    'is_liked' => $video->is_liked ?? false,
                    'published_at' => $video->published_at->toIso8601String(),
                ];
            });

            return response()->json([
                'success' => true,
                'data' => [
                    'channel' => [
                        'id' => $channel->id,
                        'name' => $channel->name,
                        'channel_name' => $channel->channel_name,
                        'avatar' => $channel->avatar ? asset('storage/' . $channel->avatar) : null,
                        'subscribers_count' => $channel->subscribers_count,
                        'is_subscribed' => $isSubscribed,
                    ],
                    'videos' => $videos,
                ],
                'message' => 'Channel videos retrieved successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get channel subscribers list
     * GET /api/v1/channels/{id}/subscribers
     */
    public function subscribers(Request $request, $id)
    {
        try {
            $channel = User::findOrFail($id);

            // Only channel owner or admin can view subscribers
            if (Auth::check() && Auth::id() !== $channel->id && !Auth::user()->isAdmin()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized to view subscribers'
                ], 403);
            }

            $perPage = $request->get('per_page', 20);

            $subscribers = $channel->subscribers()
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
                    'channel' => [
                        'id' => $channel->id,
                        'name' => $channel->name,
                        'subscribers_count' => $channel->subscribers_count,
                    ],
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

    /**
     * Search channels/creators
     * GET /api/v1/channels/search
     */
    public function search(Request $request)
    {
        try {
            $request->validate([
                'q' => 'required|string|min:2'
            ]);

            $query = $request->q;

            $channels = User::where('role', 'creator')
                ->where(function($q) use ($query) {
                    $q->where('name', 'like', '%' . $query . '%')
                      ->orWhere('channel_name', 'like', '%' . $query . '%');
                })
                ->withCount(['videos' => function($query) {
                    $query->where('status', 'approved');
                }])
                ->orderBy('subscribers_count', 'desc')
                ->paginate(20);

            $channels->getCollection()->transform(function ($channel) {
                return [
                    'id' => $channel->id,
                    'name' => $channel->name,
                    'channel_name' => $channel->channel_name,
                    'avatar' => $channel->avatar ? asset('storage/' . $channel->avatar) : null,
                    'bio' => $channel->bio,
                    'subscribers_count' => $channel->subscribers_count,
                    'videos_count' => $channel->videos_count,
                ];
            });

            return response()->json([
                'success' => true,
                'data' => $channels,
                'message' => 'Channels retrieved successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get featured/popular creators
     * GET /api/v1/channels/featured
     */
    public function featured(Request $request)
    {
        try {
            $perPage = $request->get('per_page', 10);

            $channels = User::where('role', 'creator')
                ->withCount(['videos' => function($query) {
                    $query->where('status', 'approved');
                }])
                ->orderBy('subscribers_count', 'desc')
                ->limit($perPage)
                ->get();

            $channels->transform(function ($channel) {
                return [
                    'id' => $channel->id,
                    'name' => $channel->name,
                    'channel_name' => $channel->channel_name,
                    'avatar' => $channel->avatar ? asset('storage/' . $channel->avatar) : null,
                    'bio' => $channel->bio,
                    'subscribers_count' => $channel->subscribers_count,
                    'videos_count' => $channel->videos_count,
                ];
            });

            return response()->json([
                'success' => true,
                'data' => $channels,
                'message' => 'Featured creators retrieved successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }
}

