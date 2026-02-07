<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\VideoController;
use App\Http\Controllers\LikeController;
use App\Http\Controllers\SubscriptionController;
use App\Http\Controllers\Creator\VideoController as CreatorVideoController;
use App\Http\Controllers\Admin\VideoController as AdminVideoController;
use Illuminate\Support\Facades\Route;

// Public welcome page
Route::get('/', function () {
    return view('welcome');
});

// Authentication routes (from Breeze)
require __DIR__.'/auth.php';

// ============================================
// ROLE-BASED ROUTES
// ============================================

// Test routes for role middleware (for debugging)
Route::middleware(['auth'])->group(function () {
    // Test role-specific access
    Route::get('/test-admin', function () {
        return '<div style="padding: 20px; background: #10B981; color: white; border-radius: 10px;">
                <h1>✅ Admin Access Granted!</h1>
                <p>Welcome, Admin! You have full system access.</p>
                <p><a href="/dashboard" style="color: white; text-decoration: underline;">Go to Dashboard</a></p>
            </div>';
    })->middleware(['role:admin'])->name('test.admin');
    
    Route::get('/test-creator', function () {
        return '<div style="padding: 20px; background: #3B82F6; color: white; border-radius: 10px;">
                <h1>✅ Creator Access Granted!</h1>
                <p>Welcome, Creator! You can upload and manage your content.</p>
                <p><a href="/dashboard" style="color: white; text-decoration: underline;">Go to Dashboard</a></p>
            </div>';
    })->middleware(['role:creator'])->name('test.creator');
    
    Route::get('/test-user', function () {
        return '<div style="padding: 20px; background: #8B5CF6; color: white; border-radius: 10px;">
                <h1>✅ User Access Granted!</h1>
                <p>Welcome, User! Enjoy watching videos on JereCast.</p>
                <p><a href="/dashboard" style="color: white; text-decoration: underline;">Go to Dashboard</a></p>
            </div>';
    })->middleware(['role:user'])->name('test.user');
});

// Main dashboard that redirects based on role
Route::get('/dashboard', function () {
    $user = auth()->user();
    
    if ($user->role === 'admin') {
        return redirect()->route('admin.dashboard');
    } elseif ($user->role === 'creator') {
        return redirect()->route('creator.dashboard');
    } else {
        return view('dashboard');
    }
})->middleware(['auth', 'verified'])->name('dashboard');

// ============================================
// PUBLIC VIDEO ROUTES (All users can access)
// ============================================
Route::get('/videos', [VideoController::class, 'index'])->name('videos.index');
Route::get('/videos/{slug}', [VideoController::class, 'show'])->name('videos.show');
Route::get('/videos/{slug}/watch', [VideoController::class, 'watch'])->name('videos.watch');
Route::get('/category/{slug}', [VideoController::class, 'category'])->name('videos.category');

// ============================================
// CHANNEL ROUTES (Public channel pages) - ADDED THIS
// ============================================
Route::get('/channel/{user}', function($user) {
    // Find user by ID or channel name
    if (is_numeric($user)) {
        $channel = \App\Models\User::findOrFail($user);
    } else {
        $channel = \App\Models\User::where('channel_name', $user)->firstOrFail();
    }

    $videos = $channel->videos()
        ->where('status', 'approved')
        ->where('visibility', 'public')
        ->orderBy('created_at', 'desc')
        ->paginate(12);

    // Check if authenticated user is subscribed to this channel
    $isSubscribed = auth()->check() ? auth()->user()->isSubscribedTo($channel) : false;
    $channel->is_subscribed = $isSubscribed;

    return view('channels.show', compact('channel', 'videos'));
})->name('channel.show');

// ============================================
// ADMIN ROUTES (Only accessible by admin role)
// ============================================
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', function () {
        return view('admin.dashboard', [
            'title' => 'Admin Dashboard',
            'userCount' => \App\Models\User::count(),
            'videoCount' => \App\Models\Video::count(),
            'pendingVideosCount' => \App\Models\Video::where('status', 'pending')->count(),
            'adminName' => auth()->user()->name,
        ]);
    })->name('dashboard');
    
    Route::get('/users', function () {
        $users = \App\Models\User::orderBy('created_at', 'desc')->get();
        return view('admin.users', [
            'users' => $users,
            'title' => 'User Management'
        ]);
    })->name('users');
    
    Route::get('/analytics', function () {
        return view('admin.analytics', [
            'title' => 'Analytics Dashboard'
        ]);
    })->name('analytics');
    
    // ============================================
    // ADMIN VIDEO MANAGEMENT
    // ============================================
    
    // Video management using controller
    Route::get('/videos', [AdminVideoController::class, 'index'])->name('videos.index');
    Route::get('/videos/{video}', [AdminVideoController::class, 'show'])->name('videos.show');
    Route::post('/videos/{video}/approve', [AdminVideoController::class, 'approve'])->name('videos.approve');
    Route::post('/videos/{video}/reject', [AdminVideoController::class, 'reject'])->name('videos.reject');
    Route::delete('/videos/{video}', [AdminVideoController::class, 'destroy'])->name('videos.destroy');
});

// ============================================
// CREATOR ROUTES (Only accessible by creator role)
// ============================================
Route::middleware(['auth', 'role:creator'])->prefix('creator')->name('creator.')->group(function () {
    // Dashboard
    Route::get('/dashboard', function () {
        $user = auth()->user();
        $videoCount = \App\Models\Video::where('user_id', $user->id)->count();
        $pendingCount = \App\Models\Video::where('user_id', $user->id)->where('status', 'pending')->count();
        
        return view('creator.dashboard', [
            'title' => 'Creator Dashboard',
            'channelName' => $user->channel_name ?? 'Your Channel',
            'creatorName' => $user->name,
            'subscriberCount' => $user->subscriber_count,
            'videoCount' => $videoCount,
            'pendingCount' => $pendingCount,
            'totalViews' => \App\Models\Video::where('user_id', $user->id)->sum('views_count'),
        ]);
    })->name('dashboard');
    
    // VIDEO MANAGEMENT ROUTES
    Route::get('/videos', [CreatorVideoController::class, 'index'])->name('videos.index');
    Route::get('/videos/create', [CreatorVideoController::class, 'create'])->name('videos.create');
    Route::post('/videos', [CreatorVideoController::class, 'store'])->name('videos.store');
    Route::get('/videos/{video}', [CreatorVideoController::class, 'show'])->name('videos.show');
    Route::get('/videos/{video}/edit', [CreatorVideoController::class, 'edit'])->name('videos.edit');
    Route::put('/videos/{video}', [CreatorVideoController::class, 'update'])->name('videos.update');
    Route::delete('/videos/{video}', [CreatorVideoController::class, 'destroy'])->name('videos.destroy');
    
    // Additional video features
    Route::get('/videos/popular', [VideoController::class, 'popular'])->name('videos.popular');
    Route::get('/videos/liked', [VideoController::class, 'likedVideos'])->name('videos.liked');
    Route::get('/videos/subscribed', [VideoController::class, 'subscribedVideos'])->name('videos.subscribed');
    
    // Analytics
    Route::get('/analytics', function () {
        $user = auth()->user();
        $videos = \App\Models\Video::where('user_id', $user->id)
                    ->orderBy('views_count', 'desc')
                    ->limit(10)
                    ->get();
        
        return view('creator.analytics', [
            'title' => 'Channel Analytics',
            'videos' => $videos,
            'totalViews' => \App\Models\Video::where('user_id', $user->id)->sum('views_count'),
            'totalLikes' => \App\Models\Video::where('user_id', $user->id)->sum('likes_count'),
        ]);
    })->name('analytics');
    
    // Channel settings
    Route::get('/settings', function () {
        $user = auth()->user();
        return view('creator.settings', [
            'title' => 'Channel Settings',
            'user' => $user
        ]);
    })->name('settings');
});

// ============================================
// USER PROFILE ROUTES (All authenticated users)
// ============================================
Route::middleware('auth')->group(function () {
    // Profile routes
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
    // User-specific routes
    Route::get('/watch-history', function () {
        return view('user.history', [
            'title' => 'Watch History',
            'videos' => []
        ]);
    })->name('history');
    
    Route::get('/subscriptions', function () {
        return view('user.subscriptions', [
            'title' => 'My Subscriptions',
            'creators' => []
        ]);
    })->name('subscriptions');
    
    Route::get('/playlists', function () {
        return view('user.playlists', [
            'title' => 'My Playlists',
            'playlists' => []
        ]);
    })->name('playlists');
    
    // Video interaction routes
    Route::post('/videos/{videoId}/like', [LikeController::class, 'toggle'])->name('videos.like');
    
    Route::post('/creators/{channelId}/subscribe', [SubscriptionController::class, 'toggle'])->name('creators.subscribe');
});

// ============================================
// LIKE/SUBSCRIBE AJAX ROUTES - ADDED THESE
// ============================================
Route::middleware(['auth'])->group(function () {
    // Like routes
    Route::post('/video/{videoId}/like/toggle', [LikeController::class, 'toggle'])->name('video.like.toggle');
    Route::get('/video/{videoId}/like/check', [LikeController::class, 'check'])->name('video.like.check');
    
    // Subscription routes
    Route::post('/channel/{channel}/subscribe/toggle', [SubscriptionController::class, 'toggle'])->name('channel.subscribe.toggle');
    Route::get('/channel/{channel}/subscribe/check', [SubscriptionController::class, 'check'])->name('channel.subscribe.check');
    
    // User pages
    Route::get('/subscriptions', [SubscriptionController::class, 'mySubscriptions'])->name('subscriptions');
    Route::get('/likes', [LikeController::class, 'myLikes'])->name('likes');
});

// ============================================
// AUTHENTICATION MIDDLEWARE CHECK
// ============================================
Route::middleware(['auth'])->group(function () {
    // Route to upgrade to creator
    Route::post('/become-creator', function () {
        $user = auth()->user();
        $user->update(['role' => 'creator']);
        
        return redirect()->route('creator.dashboard')
            ->with('success', 'Congratulations! You are now a creator.');
    })->name('become.creator');
});

// ============================================
// FALLBACK ROUTE (Keep this at the bottom)
// ============================================
Route::fallback(function () {
    return view('errors.404');
});