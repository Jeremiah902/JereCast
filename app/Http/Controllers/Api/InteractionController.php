<?php

namespace App\Http\Controllers\Api;

use App\Models\Video;
use App\Models\Like;
use App\Models\Subscription;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class InteractionController extends \App\Http\Controllers\Controller
{
    /**
     * Toggle like on a video
     * POST /api/v1/videos/{id}/like
     */
    public function toggleLike(Request $request, $videoId)
    {
        try {
            $request->validate([
                'action' => 'sometimes|in:like,unlike'
            ]);

            $video = Video::where('status', 'approved')->findOrFail($videoId);
            $user = Auth::user();

            $like = Like::where('user_id', $user->id)
                        ->where('video_id', $videoId)
                        ->first();

            $action = $request->get('action');

            if ($like) {
                // Unlike
                if ($action === 'like') {
                    return response()->json([
                        'success' => false,
                        'message' => 'Already liked this video'
                    ], 400);
                }

                $like->delete();
                $video->decrement('likes_count');
                $liked = false;
                $message = 'Video unliked';
            } else {
                // Like
                if ($action === 'unlike') {
                    return response()->json([
                        'success' => false,
                        'message' => 'You have not liked this video'
                    ], 400);
                }

                Like::create([
                    'user_id' => $user->id,
                    'video_id' => $videoId
                ]);
                $video->increment('likes_count');
                $liked = true;
                $message = 'Video liked';
            }

            // Refresh video to get updated count
            $video->refresh();

            return response()->json([
                'success' => true,
                'liked' => $liked,
                'likes_count' => $video->likes_count,
                'message' => $message
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 422);
        }
    }

    /**
     * Check if user liked a video
     * GET /api/v1/videos/{id}/like/status
     */
    public function checkLike($videoId)
    {
        try {
            $user = Auth::user();
            $video = Video::findOrFail($videoId);

            $liked = $video->isLikedBy($user);

            return response()->json([
                'success' => true,
                'liked' => $liked,
                'likes_count' => $video->likes_count,
                'message' => 'Like status retrieved successfully'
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
     * GET /api/v1/users/me/likes
     */
    public function myLikes(Request $request)
    {
        try {
            $user = Auth::user();

            $perPage = $request->get('per_page', 20);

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
     * Toggle subscription to a channel
     * POST /api/v1/channels/{id}/subscribe
     */
    public function toggleSubscribe(Request $request, $channelId)
    {
        try {
            $request->validate([
                'action' => 'sometimes|in:subscribe,unsubscribe'
            ]);

            $channel = User::findOrFail($channelId);
            $user = Auth::user();

            // Prevent self-subscription
            if ($user->id == $channelId) {
                return response()->json([
                    'success' => false,
                    'message' => 'Cannot subscribe to yourself'
                ], 400);
            }

            $subscription = Subscription::where('subscriber_id', $user->id)
                                       ->where('channel_id', $channelId)
                                       ->first();

            $action = $request->get('action');

            if ($subscription) {
                // Unsubscribe
                if ($action === 'subscribe') {
                    return response()->json([
                        'success' => false,
                        'message' => 'Already subscribed to this channel'
                    ], 400);
                }

                $subscription->delete();
                $channel->decrement('subscribers_count');
                $subscribed = false;
                $message = 'Unsubscribed from channel';
            } else {
                // Subscribe
                if ($action === 'unsubscribe') {
                    return response()->json([
                        'success' => false,
                        'message' => 'You are not subscribed to this channel'
                    ], 400);
                }

                Subscription::create([
                    'subscriber_id' => $user->id,
                    'channel_id' => $channelId
                ]);
                $channel->increment('subscribers_count');
                $subscribed = true;
                $message = 'Subscribed to channel';
            }

            // Refresh channel to get updated count
            $channel->refresh();

            return response()->json([
                'success' => true,
                'subscribed' => $subscribed,
                'subscribers_count' => $channel->subscribers_count,
                'message' => $message
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 422);
        }
    }

    /**
     * Check if user is subscribed to a channel
     * GET /api/v1/channels/{id}/subscribe/status
     */
    public function checkSubscribe($channelId)
    {
        try {
            $user = Auth::user();
            $channel = User::findOrFail($channelId);

            $subscribed = $user->isSubscribedTo($channel);

            return response()->json([
                'success' => true,
                'subscribed' => $subscribed,
                'subscribers_count' => $channel->subscribers_count,
                'message' => 'Subscription status retrieved successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 422);
        }
    }

    /**
     * Get user's subscriptions
     * GET /api/v1/users/me/subscriptions
     */
    public function mySubscriptions(Request $request)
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
     * Get subscribers of a channel
     * GET /api/v1/channels/{id}/subscribers
     */
    public function channelSubscribers(Request $request, $channelId)
    {
        try {
            $channel = User::findOrFail($channelId);
            $user = Auth::user();

            // Only channel owner or admin can view subscribers
            if ($user->id !== $channel->id && !$user->isAdmin()) {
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
     * Bulk check like status for multiple videos
     * POST /api/v1/videos/likes/status
     */
    public function bulkCheckLikes(Request $request)
    {
        try {
            $request->validate([
                'video_ids' => 'required|array',
                'video_ids.*' => 'integer|exists:videos,id'
            ]);

            $user = Auth::user();
            $videoIds = $request->video_ids;

            $likedVideos = Like::where('user_id', $user->id)
                ->whereIn('video_id', $videoIds)
                ->pluck('video_id')
                ->toArray();

            return response()->json([
                'success' => true,
                'data' => [
                    'liked_video_ids' => $likedVideos
                ],
                'message' => 'Like status retrieved successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 422);
        }
    }

    /**
     * Bulk check subscription status for multiple channels
     * POST /api/v1/channels/subscribe/status
     */
    public function bulkCheckSubscribes(Request $request)
    {
        try {
            $request->validate([
                'channel_ids' => 'required|array',
                'channel_ids.*' => 'integer|exists:users,id'
            ]);

            $user = Auth::user();
            $channelIds = $request->channel_ids;

            $subscribedChannels = Subscription::where('subscriber_id', $user->id)
                ->whereIn('channel_id', $channelIds)
                ->pluck('channel_id')
                ->toArray();

            return response()->json([
                'success' => true,
                'data' => [
                    'subscribed_channel_ids' => $subscribedChannels
                ],
                'message' => 'Subscription status retrieved successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 422);
        }
    }
}

