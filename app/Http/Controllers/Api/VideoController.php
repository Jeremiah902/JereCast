<?php

namespace App\Http\Controllers\Api;

use App\Models\Video;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class VideoController extends \App\Http\Controllers\Controller
{
    /**
     * List videos with filters
     * GET /api/v1/videos
     */
    public function index(Request $request)
    {
        try {
            $query = Video::with(['user:id,name,channel_name,avatar', 'category:id,name,slug'])
                        ->where('status', 'approved')
                        ->where('visibility', 'public');

            // Search filter
            if ($request->has('search') && !empty($request->search)) {
                $search = $request->search;
                $query->where(function($q) use ($search) {
                    $q->where('title', 'like', '%' . $search . '%')
                      ->orWhere('description', 'like', '%' . $search . '%');
                });
            }

            // Category filter
            if ($request->has('category') && !empty($request->category)) {
                $query->whereHas('category', function($q) use ($request) {
                    $q->where('slug', $request->category);
                });
            }

            // Sort options
            $sort = $request->get('sort', 'latest');
            switch ($sort) {
                case 'popular':
                    $query->orderBy('views_count', 'desc');
                    break;
                case 'trending':
                    $query->orderBy('likes_count', 'desc');
                    break;
                case 'oldest':
                    $query->orderBy('created_at', 'asc');
                    break;
                default:
                    $query->orderBy('created_at', 'desc');
            }

            // Pagination
            $perPage = $request->get('per_page', 12);
            $videos = $query->paginate($perPage);

            // Add like status for authenticated users
            if (Auth::check()) {
                foreach ($videos as $video) {
                    $video->is_liked = $video->isLikedBy(Auth::user());
                }
            }

            // Transform response
            $videos->getCollection()->transform(function ($video) {
                return [
                    'id' => $video->id,
                    'title' => $video->title,
                    'slug' => $video->slug,
                    'description' => $video->description,
                    'thumbnail' => $video->thumbnail_path ? asset('storage/' . $video->thumbnail_path) : null,
                    'video_path' => $video->file_path ? asset('storage/' . $video->file_path) : null,
                    'duration' => $video->duration,
                    'views_count' => $video->views_count,
                    'likes_count' => $video->likes_count,
                    'is_liked' => $video->is_liked ?? false,
                    'status' => $video->status,
                    'visibility' => $video->visibility,
                    'published_at' => $video->published_at->toIso8601String(),
                    'category' => $video->category ? [
                        'id' => $video->category->id,
                        'name' => $video->category->name,
                        'slug' => $video->category->slug,
                    ] : null,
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
     * GET /api/v1/videos/{id}
     */
    public function show($id)
    {
        try {
            $video = Video::with(['user:id,name,channel_name,avatar,bio', 'category:id,name,slug'])
                        ->withCount(['likes'])
                        ->where('status', 'approved')
                        ->where('visibility', 'public')
                        ->findOrFail($id);

            // Increment view count
            $video->increment('views_count');

            // Check if user liked and subscribed
            $isLiked = false;
            $isSubscribed = false;
            if (Auth::check()) {
                $isLiked = $video->isLikedBy(Auth::user());
                $isSubscribed = Auth::user()->isSubscribedTo($video->user);
            }

            return response()->json([
                'success' => true,
                'data' => [
                    'id' => $video->id,
                    'title' => $video->title,
                    'slug' => $video->slug,
                    'description' => $video->description,
                    'thumbnail' => $video->thumbnail_path ? asset('storage/' . $video->thumbnail_path) : null,
                    'video_path' => $video->file_path ? asset('storage/' . $video->file_path) : null,
                    'duration' => $video->duration,
                    'views_count' => $video->views_count,
                    'likes_count' => $video->likes_count,
                    'is_liked' => $isLiked,
                    'is_subscribed' => $isSubscribed,
                    'status' => $video->status,
                    'visibility' => $video->visibility,
                    'published_at' => $video->published_at->toIso8601String(),
                    'created_at' => $video->created_at->toIso8601String(),
                    'updated_at' => $video->updated_at->toIso8601String(),
                    'category' => $video->category ? [
                        'id' => $video->category->id,
                        'name' => $video->category->name,
                        'slug' => $video->category->slug,
                    ] : null,
                    'creator' => [
                        'id' => $video->user->id,
                        'name' => $video->user->name,
                        'channel_name' => $video->user->channel_name,
                        'avatar' => $video->user->avatar ? asset('storage/' . $video->user->avatar) : null,
                        'bio' => $video->user->bio,
                        'subscribers_count' => $video->user->subscribers_count,
                    ],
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
     * Get related videos
     * GET /api/v1/videos/{id}/related
     */
    public function related($id)
    {
        try {
            $video = Video::findOrFail($id);

            $relatedVideos = Video::with(['user:id,name,channel_name'])
                                ->where('category_id', $video->category_id)
                                ->where('id', '!=', $video->id)
                                ->where('status', 'approved')
                                ->where('visibility', 'public')
                                ->orderBy('likes_count', 'desc')
                                ->limit(6)
                                ->get();

            // Add like status
            if (Auth::check()) {
                foreach ($relatedVideos as $relatedVideo) {
                    $relatedVideo->is_liked = $relatedVideo->isLikedBy(Auth::user());
                }
            }

            $relatedVideos->transform(function ($video) {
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
                    'creator' => [
                        'id' => $video->user->id,
                        'name' => $video->user->name,
                        'channel_name' => $video->user->channel_name,
                    ],
                ];
            });

            return response()->json([
                'success' => true,
                'data' => $relatedVideos,
                'message' => 'Related videos retrieved successfully'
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
     * GET /api/v1/videos/popular
     */
    public function popular(Request $request)
    {
        try {
            $perPage = $request->get('per_page', 12);

            $videos = Video::with(['user:id,name,channel_name', 'category:id,name,slug'])
                          ->where('status', 'approved')
                          ->where('visibility', 'public')
                          ->orderBy('views_count', 'desc')
                          ->paginate($perPage);

            if (Auth::check()) {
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
                    'creator' => [
                        'id' => $video->user->id,
                        'name' => $video->user->name,
                        'channel_name' => $video->user->channel_name,
                    ],
                ];
            });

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
     * Get trending videos
     * GET /api/v1/videos/trending
     */
    public function trending(Request $request)
    {
        try {
            $perPage = $request->get('per_page', 12);

            $videos = Video::with(['user:id,name,channel_name', 'category:id,name,slug'])
                          ->where('status', 'approved')
                          ->where('visibility', 'public')
                          ->orderBy('likes_count', 'desc')
                          ->orderBy('views_count', 'desc')
                          ->paginate($perPage);

            if (Auth::check()) {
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
                    'creator' => [
                        'id' => $video->user->id,
                        'name' => $video->user->name,
                        'channel_name' => $video->user->channel_name,
                    ],
                ];
            });

            return response()->json([
                'success' => true,
                'data' => $videos,
                'message' => 'Trending videos retrieved successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get videos by category
     * GET /api/v1/videos/category/{slug}
     */
    public function byCategory(Request $request, $slug)
    {
        try {
            $category = Category::where('slug', $slug)->firstOrFail();

            $perPage = $request->get('per_page', 12);

            $videos = Video::with(['user:id,name,channel_name', 'category:id,name,slug'])
                          ->where('category_id', $category->id)
                          ->where('status', 'approved')
                          ->where('visibility', 'public')
                          ->orderBy('created_at', 'desc')
                          ->paginate($perPage);

            if (Auth::check()) {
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
                    'creator' => [
                        'id' => $video->user->id,
                        'name' => $video->user->name,
                        'channel_name' => $video->user->channel_name,
                    ],
                ];
            });

            return response()->json([
                'success' => true,
                'data' => [
                    'category' => [
                        'id' => $category->id,
                        'name' => $category->name,
                        'slug' => $category->slug,
                    ],
                    'videos' => $videos,
                ],
                'message' => 'Videos retrieved successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Category not found'
            ], 404);
        }
    }
}

