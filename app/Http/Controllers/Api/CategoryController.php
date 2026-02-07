<?php

namespace App\Http\Controllers\Api;

use App\Models\Category;
use App\Models\Video;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CategoryController extends \App\Http\Controllers\Controller
{
    /**
     * List all categories
     * GET /api/v1/categories
     */
    public function index()
    {
        try {
            $categories = Category::withCount(['videos' => function($query) {
                    $query->where('status', 'approved')
                          ->where('visibility', 'public');
                }])
                ->orderBy('name', 'asc')
                ->get();

            $categories->transform(function ($category) {
                return [
                    'id' => $category->id,
                    'name' => $category->name,
                    'slug' => $category->slug,
                    'description' => $category->description,
                    'icon' => $category->icon,
                    'color' => $category->color,
                    'videos_count' => $category->videos_count,
                ];
            });

            return response()->json([
                'success' => true,
                'data' => $categories,
                'message' => 'Categories retrieved successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get category details
     * GET /api/v1/categories/{id}
     */
    public function show($id)
    {
        try {
            $category = Category::withCount(['videos' => function($query) {
                    $query->where('status', 'approved')
                          ->where('visibility', 'public');
                }])
                ->findOrFail($id);

            return response()->json([
                'success' => true,
                'data' => [
                    'id' => $category->id,
                    'name' => $category->name,
                    'slug' => $category->slug,
                    'description' => $category->description,
                    'icon' => $category->icon,
                    'color' => $category->color,
                    'videos_count' => $category->videos_count,
                    'created_at' => $category->created_at->toIso8601String(),
                ],
                'message' => 'Category retrieved successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Category not found'
            ], 404);
        }
    }

    /**
     * Get category details by slug
     * GET /api/v1/categories/slug/{slug}
     */
    public function showBySlug($slug)
    {
        try {
            $category = Category::withCount(['videos' => function($query) {
                    $query->where('status', 'approved')
                          ->where('visibility', 'public');
                }])
                ->where('slug', $slug)
                ->firstOrFail();

            return response()->json([
                'success' => true,
                'data' => [
                    'id' => $category->id,
                    'name' => $category->name,
                    'slug' => $category->slug,
                    'description' => $category->description,
                    'icon' => $category->icon,
                    'color' => $category->color,
                    'videos_count' => $category->videos_count,
                    'created_at' => $category->created_at->toIso8601String(),
                ],
                'message' => 'Category retrieved successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Category not found'
            ], 404);
        }
    }

    /**
     * Get videos in a category
     * GET /api/v1/categories/{id}/videos
     */
    public function videos(Request $request, $id)
    {
        try {
            $category = Category::findOrFail($id);

            $perPage = $request->get('per_page', 12);
            $sort = $request->get('sort', 'latest');

            $query = Video::with(['user:id,name,channel_name,avatar', 'category:id,name,slug'])
                         ->where('category_id', $id)
                         ->where('status', 'approved')
                         ->where('visibility', 'public');

            // Sort options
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

            $videos = $query->paginate($perPage);

            // Add like status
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
                    'description' => $video->description,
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
                        'avatar' => $video->user->avatar ? asset('storage/' . $video->user->avatar) : null,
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
                        'description' => $category->description,
                        'videos_count' => $category->videos()->where('status', 'approved')->count(),
                    ],
                    'videos' => $videos,
                ],
                'message' => 'Category videos retrieved successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get videos in a category by slug
     * GET /api/v1/categories/slug/{slug}/videos
     */
    public function videosBySlug(Request $request, $slug)
    {
        try {
            $category = Category::where('slug', $slug)->firstOrFail();

            $perPage = $request->get('per_page', 12);
            $sort = $request->get('sort', 'latest');

            $query = Video::with(['user:id,name,channel_name,avatar', 'category:id,name,slug'])
                         ->where('category_id', $category->id)
                         ->where('status', 'approved')
                         ->where('visibility', 'public');

            // Sort options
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

            $videos = $query->paginate($perPage);

            // Add like status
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
                    'description' => $video->description,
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
                        'avatar' => $video->user->avatar ? asset('storage/' . $video->user->avatar) : null,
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
                        'description' => $category->description,
                        'videos_count' => $category->videos()->where('status', 'approved')->count(),
                    ],
                    'videos' => $videos,
                ],
                'message' => 'Category videos retrieved successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Category not found'
            ], 404);
        }
    }

    /**
     * Get featured categories with sample videos
     * GET /api/v1/categories/featured
     */
    public function featured()
    {
        try {
            $categories = Category::with(['videos' => function($query) {
                    $query->where('status', 'approved')
                          ->where('visibility', 'public')
                          ->orderBy('likes_count', 'desc')
                          ->limit(4);
                }])
                ->withCount(['videos' => function($query) {
                    $query->where('status', 'approved')
                          ->where('visibility', 'public');
                }])
                ->orderBy('videos_count', 'desc')
                ->limit(6)
                ->get();

            $categories->transform(function ($category) {
                $category->videos->transform(function ($video) {
                    return [
                        'id' => $video->id,
                        'title' => $video->title,
                        'slug' => $video->slug,
                        'thumbnail' => $video->thumbnail_path ? asset('storage/' . $video->thumbnail_path) : null,
                        'duration' => $video->duration,
                        'views_count' => $video->views_count,
                        'likes_count' => $video->likes_count,
                    ];
                });

                return [
                    'id' => $category->id,
                    'name' => $category->name,
                    'slug' => $category->slug,
                    'description' => $category->description,
                    'icon' => $category->icon,
                    'color' => $category->color,
                    'videos_count' => $category->videos_count,
                    'sample_videos' => $category->videos,
                ];
            });

            return response()->json([
                'success' => true,
                'data' => $categories,
                'message' => 'Featured categories retrieved successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }
}

