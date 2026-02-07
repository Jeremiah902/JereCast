<?php

namespace App\Http\Controllers;

use App\Models\Video;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class VideoController extends Controller
{
    public function index(Request $request)
    {
        $query = Video::with(['user', 'category', 'likes']);
        
        // Search filter
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', '%' . $search . '%')
                  ->orWhere('description', 'like', '%' . $search . '%');
            });
        }
        
        // Category filter
        if ($request->has('category')) {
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
            default:
                $query->orderBy('created_at', 'desc');
        }
        
        // Only show approved and public videos
        $videos = $query->where('status', 'approved')
                       ->where('visibility', 'public')
                       ->paginate(12);
        
        // Add like status for authenticated users
        if (Auth::check()) {
            foreach ($videos as $video) {
                $video->is_liked = $video->isLikedBy(Auth::user());
            }
        }
        
        // FIXED: Changed from active()->ordered() to all()
        $categories = Category::all();
        
        return view('videos.index', compact('videos', 'categories'));
    }

    public function show($slug)
    {
        $video = Video::with(['user', 'category', 'likes.user'])
                     ->where('slug', $slug)
                     ->where('status', 'approved')
                     ->where('visibility', 'public')
                     ->firstOrFail();
        
        // Increment view count
        $video->increment('views_count');
        
        // Check if user liked this video
        if (Auth::check()) {
            $video->is_liked = $video->isLikedBy(Auth::user());
            $video->is_subscribed = Auth::user()->isSubscribedTo($video->user);
        }
        
        // Get related videos
        $relatedVideos = Video::with('user')
                            ->where('category_id', $video->category_id)
                            ->where('id', '!=', $video->id)
                            ->where('status', 'approved')
                            ->where('visibility', 'public')
                            ->orderBy('likes_count', 'desc')
                            ->limit(6)
                            ->get();
        
        // Add like status for related videos
        if (Auth::check()) {
            foreach ($relatedVideos as $relatedVideo) {
                $relatedVideo->is_liked = $relatedVideo->isLikedBy(Auth::user());
            }
        }
        
        return view('videos.show', compact('video', 'relatedVideos'));
    }

    public function watch($slug)
    {
        $video = Video::with(['user', 'category', 'likes'])
                     ->where('slug', $slug)
                     ->where('status', 'approved')
                     ->firstOrFail();
        
        // Increment view count
        $video->increment('views_count');
        
        // Check if user liked this video
        if (Auth::check()) {
            $video->is_liked = $video->isLikedBy(Auth::user());
            $video->is_subscribed = Auth::user()->isSubscribedTo($video->user);
        }
        
        return view('videos.watch', compact('video'));
    }

    public function category($slug)
    {
        $category = Category::where('slug', $slug)->firstOrFail();
        
        $videos = Video::with(['user', 'likes'])
                      ->where('category_id', $category->id)
                      ->where('status', 'approved')
                      ->where('visibility', 'public')
                      ->orderBy('created_at', 'desc')
                      ->paginate(12);
        
        // Add like status for authenticated users
        if (Auth::check()) {
            foreach ($videos as $video) {
                $video->is_liked = $video->isLikedBy(Auth::user());
            }
        }
        
        return view('videos.category', compact('category', 'videos'));
    }
    
    /**
     * Get popular videos (by likes)
     */
    public function popular(Request $request)
    {
        $videos = Video::with(['user', 'category', 'likes'])
                      ->where('status', 'approved')
                      ->where('visibility', 'public')
                      ->orderBy('likes_count', 'desc')
                      ->paginate(12);
        
        // Add like status for authenticated users
        if (Auth::check()) {
            foreach ($videos as $video) {
                $video->is_liked = $video->isLikedBy(Auth::user());
            }
        }
        
        // FIXED: Changed from active()->ordered() to all()
        $categories = Category::all();
        
        return view('videos.index', compact('videos', 'categories'))
            ->with('sort', 'trending');
    }
    
    /**
     * Get user's liked videos
     */
    public function likedVideos(Request $request)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }
        
        $user = Auth::user();
        $likedVideos = $user->likedVideos()
                          ->with(['user', 'category'])
                          ->where('status', 'approved')
                          ->where('visibility', 'public')
                          ->orderBy('likes.created_at', 'desc')
                          ->paginate(12);
        
        // FIXED: Changed from active()->ordered() to all()
        $categories = Category::all();
        
        return view('videos.index', compact('likedVideos', 'categories'))
            ->with('title', 'My Liked Videos');
    }
    
    /**
     * Get videos from subscribed channels
     */
    public function subscribedVideos(Request $request)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }
        
        $user = Auth::user();
        $subscriptionIds = $user->subscriptions()->pluck('channel_id');
        
        $videos = Video::with(['user', 'category'])
                      ->whereIn('user_id', $subscriptionIds)
                      ->where('status', 'approved')
                      ->where('visibility', 'public')
                      ->orderBy('created_at', 'desc')
                      ->paginate(12);
        
        // Add like status
        foreach ($videos as $video) {
            $video->is_liked = $video->isLikedBy($user);
        }
        
        // FIXED: Changed from active()->ordered() to all()
        $categories = Category::all();
        
        return view('videos.index', compact('videos', 'categories'))
            ->with('title', 'Videos from Subscribed Channels');
    }
}
