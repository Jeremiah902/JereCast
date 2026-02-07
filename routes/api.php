<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\VideoController;
use App\Http\Controllers\Api\ChannelController;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\InteractionController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\AdminController;
use App\Http\Controllers\Api\CreatorController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| These routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. The API routes are prefixed
| with /api for mobile app development.
|
*/

// ============================================
// ============================================
// AUTHENTICATION ROUTES (Public)
// ============================================
Route::post('register', [AuthController::class, 'register']);
Route::post('login', [AuthController::class, 'login']);
Route::post('check-channel', [AuthController::class, 'checkChannel']);

// ============================================
// PUBLIC VIDEO ROUTES
// ============================================
Route::get('videos', [VideoController::class, 'index']);
Route::get('videos/popular', [VideoController::class, 'popular']);
Route::get('videos/trending', [VideoController::class, 'trending']);
Route::get('videos/category/{slug}', [VideoController::class, 'byCategory']);
Route::get('videos/{id}', [VideoController::class, 'show']);
Route::get('videos/{id}/related', [VideoController::class, 'related']);

// ============================================
// PUBLIC CHANNEL ROUTES
// ============================================
Route::get('channels/search', [ChannelController::class, 'search']);
Route::get('channels/featured', [ChannelController::class, 'featured']);
Route::get('channels/{id}', [ChannelController::class, 'show']);
Route::get('channels/{id}/videos', [ChannelController::class, 'videos']);
Route::get('channels/{id}/subscribers', [ChannelController::class, 'subscribers']);

// ============================================
// PUBLIC CATEGORY ROUTES
// ============================================
Route::get('categories', [CategoryController::class, 'index']);
Route::get('categories/featured', [CategoryController::class, 'featured']);
Route::get('categories/{id}', [CategoryController::class, 'show']);
Route::get('categories/slug/{slug}', [CategoryController::class, 'showBySlug']);
Route::get('categories/{id}/videos', [CategoryController::class, 'videos']);
Route::get('categories/slug/{slug}/videos', [CategoryController::class, 'videosBySlug']);

// ========================================
// PROTECTED ROUTES (Require Authentication)
// ========================================
Route::middleware('auth:sanctum')->group(function () {

    // ----------------------------------------
    // Authentication
    // ----------------------------------------
    Route::post('logout', [AuthController::class, 'logout']);
    Route::get('user', function () {
        $user = auth()->user();
        return response()->json([
            'success' => true,
            'data' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role,
                'channel_name' => $user->channel_name,
            ],
            'message' => 'User retrieved successfully'
        ]);
    });

    // ----------------------------------------
    // User Profile
    // ----------------------------------------
    Route::get('users/me', [UserController::class, 'me']);
    Route::put('users/me', [UserController::class, 'update']);
    Route::post('users/me/password', [UserController::class, 'changePassword']);
    Route::delete('users/me', [UserController::class, 'destroy']);
    Route::get('users/me/liked-videos', [UserController::class, 'likedVideos']);
    Route::get('users/me/subscriptions', [UserController::class, 'subscriptions']);
    Route::get('users/me/history', [UserController::class, 'history']);

    // Get other user profiles
    Route::get('users/{id}', [UserController::class, 'show']);

    // ----------------------------------------
    // Video Interactions
    // ----------------------------------------
    Route::post('videos/{id}/like', [InteractionController::class, 'toggleLike']);
    Route::get('videos/{id}/like/status', [InteractionController::class, 'checkLike']);
    Route::post('videos/likes/status', [InteractionController::class, 'bulkCheckLikes']);
    Route::get('users/me/likes', [InteractionController::class, 'myLikes']);

    // ----------------------------------------
    // Channel Subscriptions
    // ----------------------------------------
    Route::post('channels/{id}/subscribe', [InteractionController::class, 'toggleSubscribe']);
    Route::get('channels/{id}/subscribe/status', [InteractionController::class, 'checkSubscribe']);
    Route::post('channels/subscribe/status', [InteractionController::class, 'bulkCheckSubscribes']);
    Route::get('users/me/subscriptions', [InteractionController::class, 'mySubscriptions']);
    Route::get('channels/{id}/subscribers', [InteractionController::class, 'channelSubscribers']);

    // ----------------------------------------
    // User Role Management
    // ----------------------------------------
    Route::post('become-creator', function () {
        $user = auth()->user();

        // Check if user is already a creator
        if ($user->role === 'creator') {
            return response()->json([
                'success' => false,
                'message' => 'You are already a creator'
            ], 400);
        }

        $user->update(['role' => 'creator']);

        return response()->json([
            'success' => true,
            'data' => [
                'role' => $user->role,
            ],
            'message' => 'Congratulations! You are now a creator.'
        ]);
    });
});

// ============================================
// ADMIN ROUTES (Require Admin Role)
// ============================================
Route::middleware(['auth:sanctum', 'role:admin'])->prefix('admin')->group(function () {

    // Dashboard
    Route::get('dashboard', [AdminController::class, 'dashboard']);

    // User Management
    Route::get('users', [AdminController::class, 'users']);
    Route::get('users/{id}', [AdminController::class, 'showUser']);
    Route::put('users/{id}', [AdminController::class, 'updateUser']);
    Route::delete('users/{id}', [AdminController::class, 'deleteUser']);

    // Video Management
    Route::get('videos', [AdminController::class, 'videos']);
    Route::get('videos/{id}', [AdminController::class, 'showVideo']);
    Route::post('videos/{id}/approve', [AdminController::class, 'approveVideo']);
    Route::post('videos/{id}/reject', [AdminController::class, 'rejectVideo']);
    Route::delete('videos/{id}', [AdminController::class, 'deleteVideo']);

    // Category Management
    Route::get('categories', [AdminController::class, 'categories']);
    Route::post('categories', [AdminController::class, 'createCategory']);
    Route::put('categories/{id}', [AdminController::class, 'updateCategory']);
    Route::delete('categories/{id}', [AdminController::class, 'deleteCategory']);
});

// ============================================
// CREATOR ROUTES (Require Creator Role)
// ============================================
Route::middleware(['auth:sanctum', 'role:creator'])->prefix('creator')->group(function () {

    // Dashboard
    Route::get('dashboard', [CreatorController::class, 'dashboard']);

    // Video Management
    Route::get('videos', [CreatorController::class, 'videos']);
    Route::get('videos/{id}', [CreatorController::class, 'showVideo']);
    Route::post('videos', [CreatorController::class, 'storeVideo']);
    Route::put('videos/{id}', [CreatorController::class, 'updateVideo']);
    Route::delete('videos/{id}', [CreatorController::class, 'destroyVideo']);
    Route::get('videos/popular', [CreatorController::class, 'popularVideos']);
    Route::get('videos/liked', [CreatorController::class, 'likedVideos']);

    // Analytics
    Route::get('analytics', [CreatorController::class, 'analytics']);

    // Settings
    Route::get('settings', [CreatorController::class, 'settings']);
    Route::put('settings', [CreatorController::class, 'updateSettings']);

    // Subscribers
    Route::get('subscribers', [CreatorController::class, 'subscribers']);

    // Feed
    Route::get('feed', [CreatorController::class, 'feed']);
});
// TEST: This should show up in route:list with /api prefix
Route::get('test-api-route', function() { return 'test'; });
