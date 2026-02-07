<?php

namespace App\Http\Controllers\Api;

use App\Models\User;
use App\Models\Video;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AdminController extends \App\Http\Controllers\Controller
{
    /**
     * Check if user is admin
     */
    private function checkAdmin()
    {
        if (!Auth::check() || !Auth::user()->isAdmin()) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized. Admin access required.'
            ], 403);
        }
        return null;
    }

    /**
     * Get admin dashboard stats
     * GET /api/v1/admin/dashboard
     */
    public function dashboard()
    {
        $response = $this->checkAdmin();
        if ($response) return $response;

        try {
            $stats = [
                'users' => [
                    'total' => User::count(),
                    'admins' => User::where('role', 'admin')->count(),
                    'creators' => User::where('role', 'creator')->count(),
                    'users' => User::where('role', 'user')->count(),
                ],
                'videos' => [
                    'total' => Video::count(),
                    'pending' => Video::where('status', 'pending')->count(),
                    'approved' => Video::where('status', 'approved')->count(),
                    'rejected' => Video::where('status', 'rejected')->count(),
                ],
                'categories' => Category::count(),
                'recent_users' => User::orderBy('created_at', 'desc')->limit(5)->get(['id', 'name', 'email', 'role', 'created_at']),
                'recent_videos' => Video::with('user:id,name')->orderBy('created_at', 'desc')->limit(5)->get(['id', 'title', 'status', 'user_id', 'created_at']),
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
    // USER MANAGEMENT
    // ============================================

    /**
     * List all users
     * GET /api/v1/admin/users
     */
    public function users(Request $request)
    {
        $response = $this->checkAdmin();
        if ($response) return $response;

        try {
            $perPage = $request->get('per_page', 20);
            $search = $request->get('search');
            $role = $request->get('role');

            $query = User::query();

            if ($search) {
                $query->where(function($q) use ($search) {
                    $q->where('name', 'like', '%' . $search . '%')
                      ->orWhere('email', 'like', '%' . $search . '%')
                      ->orWhere('channel_name', 'like', '%' . $search . '%');
                });
            }

            if ($role && in_array($role, ['admin', 'creator', 'user'])) {
                $query->where('role', $role);
            }

            $users = $query->orderBy('created_at', 'desc')->paginate($perPage);

            $users->getCollection()->transform(function ($user) {
                return [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'role' => $user->role,
                    'channel_name' => $user->channel_name,
                    'status' => $user->status,
                    'subscribers_count' => $user->subscribers_count,
                    'videos_count' => $user->videos()->count(),
                    'created_at' => $user->created_at->toIso8601String(),
                ];
            });

            return response()->json([
                'success' => true,
                'data' => $users,
                'message' => 'Users retrieved successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get user details
     * GET /api/v1/admin/users/{id}
     */
    public function showUser($id)
    {
        $response = $this->checkAdmin();
        if ($response) return $response;

        try {
            $user = User::withCount(['videos', 'subscribers', 'subscriptions'])->findOrFail($id);

            return response()->json([
                'success' => true,
                'data' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'role' => $user->role,
                    'channel_name' => $user->channel_name,
                    'bio' => $user->bio,
                    'status' => $user->status,
                    'avatar' => $user->avatar ? asset('storage/' . $user->avatar) : null,
                    'subscribers_count' => $user->subscribers_count,
                    'videos_count' => $user->videos_count,
                    'subscriptions_count' => $user->subscriptions_count,
                    'total_views' => $user->videos()->sum('views_count'),
                    'created_at' => $user->created_at->toIso8601String(),
                ],
                'message' => 'User retrieved successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'User not found'
            ], 404);
        }
    }

    /**
     * Update user
     * PUT /api/v1/admin/users/{id}
     */
    public function updateUser(Request $request, $id)
    {
        $response = $this->checkAdmin();
        if ($response) return $response;

        try {
            $user = User::findOrFail($id);

            $validated = $request->validate([
                'name' => 'sometimes|string|max:255',
                'email' => 'sometimes|email|unique:users,email,' . $id,
                'role' => 'sometimes|in:admin,creator,user',
                'status' => 'sometimes|in:active,inactive',
            ]);

            $user->update($validated);

            return response()->json([
                'success' => true,
                'data' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'role' => $user->role,
                    'status' => $user->status,
                ],
                'message' => 'User updated successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 422);
        }
    }

    /**
     * Delete user
     * DELETE /api/v1/admin/users/{id}
     */
    public function deleteUser($id)
    {
        $response = $this->checkAdmin();
        if ($response) return $response;

        try {
            $user = User::findOrFail($id);

            // Prevent self-deletion
            if ($user->id === Auth::id()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Cannot delete your own account'
                ], 400);
            }

            $user->delete();

            return response()->json([
                'success' => true,
                'message' => 'User deleted successfully'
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
     * List all videos with filters
     * GET /api/v1/admin/videos
     */
    public function videos(Request $request)
    {
        $response = $this->checkAdmin();
        if ($response) return $response;

        try {
            $perPage = $request->get('per_page', 20);
            $status = $request->get('status', 'pending');
            $search = $request->get('search');

            $query = Video::with(['user:id,name,channel_name', 'category:id,name,slug']);

            if (in_array($status, ['pending', 'approved', 'rejected', 'draft'])) {
                $query->where('status', $status);
            }

            if ($search) {
                $query->where(function($q) use ($search) {
                    $q->where('title', 'like', '%' . $search . '%')
                      ->orWhereHas('user', function($q) use ($search) {
                          $q->where('name', 'like', '%' . $search . '%');
                      });
                });
            }

            $videos = $query->orderBy('created_at', 'desc')->paginate($perPage);

            $videos->getCollection()->transform(function ($video) {
                return [
                    'id' => $video->id,
                    'title' => $video->title,
                    'slug' => $video->slug,
                    'status' => $video->status,
                    'visibility' => $video->visibility,
                    'views_count' => $video->views_count,
                    'likes_count' => $video->likes_count,
                    'thumbnail' => $video->thumbnail_path ? asset('storage/' . $video->thumbnail_path) : null,
                    'created_at' => $video->created_at->toIso8601String(),
                    'user' => [
                        'id' => $video->user->id,
                        'name' => $video->user->name,
                        'channel_name' => $video->user->channel_name,
                    ],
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
     * GET /api/v1/admin/videos/{id}
     */
    public function showVideo($id)
    {
        $response = $this->checkAdmin();
        if ($response) return $response;

        try {
            $video = Video::with(['user:id,name,email,channel_name', 'category:id,name,slug'])
                        ->findOrFail($id);

            return response()->json([
                'success' => true,
                'data' => [
                    'id' => $video->id,
                    'title' => $video->title,
                    'slug' => $video->slug,
                    'description' => $video->description,
                    'status' => $video->status,
                    'visibility' => $video->visibility,
                    'views_count' => $video->views_count,
                    'likes_count' => $video->likes_count,
                    'rejection_reason' => $video->rejection_reason,
                    'thumbnail' => $video->thumbnail_path ? asset('storage/' . $video->thumbnail_path) : null,
                    'video_path' => $video->file_path ? asset('storage/' . $video->file_path) : null,
                    'duration' => $video->duration,
                    'created_at' => $video->created_at->toIso8601String(),
                    'published_at' => $video->published_at->toIso8601String(),
                    'user' => [
                        'id' => $video->user->id,
                        'name' => $video->user->name,
                        'email' => $video->user->email,
                        'channel_name' => $video->user->channel_name,
                    ],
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
     * Approve video
     * POST /api/v1/admin/videos/{id}/approve
     */
    public function approveVideo($id)
    {
        $response = $this->checkAdmin();
        if ($response) return $response;

        try {
            $video = Video::findOrFail($id);

            $video->update([
                'status' => 'approved',
                'rejection_reason' => null
            ]);

            return response()->json([
                'success' => true,
                'data' => [
                    'id' => $video->id,
                    'status' => $video->status,
                ],
                'message' => 'Video approved successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Reject video
     * POST /api/v1/admin/videos/{id}/reject
     */
    public function rejectVideo(Request $request, $id)
    {
        $response = $this->checkAdmin();
        if ($response) return $response;

        try {
            $request->validate([
                'reason' => 'nullable|string|max:500'
            ]);

            $video = Video::findOrFail($id);

            $video->update([
                'status' => 'rejected',
                'rejection_reason' => $request->reason
            ]);

            return response()->json([
                'success' => true,
                'data' => [
                    'id' => $video->id,
                    'status' => $video->status,
                    'rejection_reason' => $video->rejection_reason,
                ],
                'message' => 'Video rejected successfully'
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
     * DELETE /api/v1/admin/videos/{id}
     */
    public function deleteVideo($id)
    {
        $response = $this->checkAdmin();
        if ($response) return $response;

        try {
            $video = Video::findOrFail($id);

            // Delete files
            if ($video->file_path) {
                \Storage::disk('public')->delete($video->file_path);
            }
            if ($video->thumbnail_path) {
                \Storage::disk('public')->delete($video->thumbnail_path);
            }

            $video->delete();

            return response()->json([
                'success' => true,
                'message' => 'Video deleted successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    // ============================================
    // CATEGORY MANAGEMENT
    // ============================================

    /**
     * List all categories
     * GET /api/v1/admin/categories
     */
    public function categories()
    {
        $response = $this->checkAdmin();
        if ($response) return $response;

        try {
            $categories = Category::withCount(['videos'])->orderBy('name', 'asc')->get();

            $categories->transform(function ($category) {
                return [
                    'id' => $category->id,
                    'name' => $category->name,
                    'slug' => $category->slug,
                    'description' => $category->description,
                    'icon' => $category->icon,
                    'color' => $category->color,
                    'videos_count' => $category->videos_count,
                    'created_at' => $category->created_at->toIso8601String(),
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
     * Create category
     * POST /api/v1/admin/categories
     */
    public function createCategory(Request $request)
    {
        $response = $this->checkAdmin();
        if ($response) return $response;

        try {
            $validated = $request->validate([
                'name' => 'required|string|max:100|unique:categories',
                'slug' => 'nullable|string|max:100|unique:categories',
                'description' => 'nullable|string|max:500',
                'icon' => 'nullable|string',
                'color' => 'nullable|string',
            ]);

            if (empty($validated['slug'])) {
                $validated['slug'] = \Illuminate\Support\Str::slug($validated['name']);
            }

            $category = Category::create($validated);

            return response()->json([
                'success' => true,
                'data' => [
                    'id' => $category->id,
                    'name' => $category->name,
                    'slug' => $category->slug,
                ],
                'message' => 'Category created successfully'
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 422);
        }
    }

    /**
     * Update category
     * PUT /api/v1/admin/categories/{id}
     */
    public function updateCategory(Request $request, $id)
    {
        $response = $this->checkAdmin();
        if ($response) return $response;

        try {
            $category = Category::findOrFail($id);

            $validated = $request->validate([
                'name' => 'sometimes|string|max:100|unique:categories,name,' . $id,
                'slug' => 'sometimes|string|max:100|unique:categories,slug,' . $id,
                'description' => 'nullable|string|max:500',
                'icon' => 'nullable|string',
                'color' => 'nullable|string',
            ]);

            $category->update($validated);

            return response()->json([
                'success' => true,
                'data' => [
                    'id' => $category->id,
                    'name' => $category->name,
                    'slug' => $category->slug,
                ],
                'message' => 'Category updated successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 422);
        }
    }

    /**
     * Delete category
     * DELETE /api/v1/admin/categories/{id}
     */
    public function deleteCategory($id)
    {
        $response = $this->checkAdmin();
        if ($response) return $response;

        try {
            $category = Category::findOrFail($id);

            // Move videos to uncategorized
            Video::where('category_id', $id)->update(['category_id' => null]);

            $category->delete();

            return response()->json([
                'success' => true,
                'message' => 'Category deleted successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }
}

