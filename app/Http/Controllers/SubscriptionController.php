<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Subscription;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SubscriptionController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
    
    /**
     * Toggle subscription to a channel
     */
    public function toggle(Request $request, $channelId)
    {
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
        
        if ($subscription) {
            // Unsubscribe
            $subscription->delete();
            $channel->decrement('subscribers_count');
            $subscribed = false;
            $message = 'Unsubscribed from channel';
        } else {
            // Subscribe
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
    }
    
    /**
     * Check if user is subscribed to a channel
     */
    public function check($channelId)
    {
        $user = Auth::user();
        $channel = User::findOrFail($channelId);
        
        return response()->json([
            'subscribed' => $user->isSubscribedTo($channel),
            'subscribers_count' => $channel->subscribers_count
        ]);
    }
    
    /**
     * Get user's subscriptions
     */
    public function mySubscriptions()
    {
        $user = Auth::user();
        $subscriptions = $user->subscriptions()
            ->with(['channel' => function($query) {
                $query->withCount(['videos' => function($query) {
                    $query->where('status', 'approved');
                }]);
            }])
            ->paginate(20);
        
        return view('subscriptions.index', compact('subscriptions'));
    }
    
    /**
     * Get channel subscribers (for channel owners)
     */
    public function channelSubscribers($channelId)
    {
        $channel = User::findOrFail($channelId);
        $user = Auth::user();

        // Check if user can view subscribers
        if ($user->id !== $channel->id && $user->role !== 'admin') {
            abort(403, 'Unauthorized');
        }

        $subscribers = $channel->subscribers()
            ->with('subscriber')
            ->paginate(50);

        return view('channels.subscribers', compact('channel', 'subscribers'));
    }
}