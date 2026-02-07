<?php

namespace App\Http\Controllers;

use App\Models\Video;
use App\Models\Like;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LikeController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
    
    /**
     * Toggle like on a video
     */
    public function toggle(Request $request, $videoId)
    {
        $request->validate([
            'action' => 'sometimes|in:like,unlike'
        ]);
        
        $video = Video::findOrFail($videoId);
        $user = Auth::user();
        
        // Check if video is approved
        if ($video->status !== 'approved') {
            return response()->json([
                'success' => false,
                'message' => 'Video is not available'
            ], 403);
        }
        
        $like = Like::where('user_id', $user->id)
                    ->where('video_id', $videoId)
                    ->first();
        
        if ($like) {
            // Unlike
            $like->delete();
            $video->decrement('likes_count');
            $liked = false;
            $message = 'Video unliked';
        } else {
            // Like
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
    }
    
    /**
     * Check if user liked a video
     */
    public function check($videoId)
    {
        $user = Auth::user();
        $video = Video::findOrFail($videoId);
        
        return response()->json([
            'liked' => $video->isLikedBy($user),
            'likes_count' => $video->likes_count
        ]);
    }
    
    /**
     * Get user's liked videos
     */
    public function myLikes()
    {
        $user = Auth::user();
        $likedVideos = $user->likedVideos()
            ->with('creator')
            ->paginate(20);
        
        return view('likes.index', compact('likedVideos'));
    }
}