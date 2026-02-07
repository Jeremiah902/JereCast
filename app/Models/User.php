<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, HasApiTokens;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'avatar',
        'bio',
        'channel_name',
        'channel_banner',
        'social_links',
        'status',
        'last_login_at',
        'subscribers_count', // Add this for subscription system
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'last_login_at' => 'datetime',
            'social_links' => 'array',
            'subscribers_count' => 'integer', // Add this
        ];
    }

    // ====================
    // RELATIONSHIPS
    // ====================

    /**
     * Get all videos uploaded by this user
     */
    public function videos()
    {
        return $this->hasMany(Video::class);
    }

    /**
     * Get all subscriptions where this user is the subscriber
     */
    public function subscriptions()
    {
        return $this->hasMany(Subscription::class, 'subscriber_id');
    }

    /**
     * Get all subscribers (users who subscribed to this channel)
     */
    public function subscribers()
    {
        return $this->hasMany(Subscription::class, 'channel_id');
    }

    /**
     * Get all videos liked by this user
     */
    public function likedVideos()
    {
        return $this->belongsToMany(Video::class, 'likes', 'user_id', 'video_id')
                    ->withTimestamps()
                    ->withPivot('created_at');
    }

    // ====================
    // HELPER METHODS
    // ====================

    /**
     * Check if this user is subscribed to a channel
     */
    public function isSubscribedTo(User $channel): bool
    {
        if (!$this->id || !$channel->id) {
            return false;
        }

        return $this->subscriptions()
            ->where('channel_id', $channel->id)
            ->exists();
    }

    /**
     * Check if this user has liked a video
     */
    public function hasLiked(Video $video): bool
    {
        if (!$this->id || !$video->id) {
            return false;
        }

        return $this->likedVideos()
            ->where('video_id', $video->id)
            ->exists();
    }

    /**
     * Get the channel URL
     */
    public function getChannelUrlAttribute(): string
    {
        // Return a placeholder URL since channel.show route doesn't exist
        return '#'; // TODO: Implement channel pages
    }

    /**
     * Check if user is a content creator
     */
    public function getIsCreatorAttribute(): bool
    {
        return !empty($this->channel_name) || $this->videos()->count() > 0;
    }

    /**
     * Get approved videos count
     */
    public function getApprovedVideosCountAttribute(): int
    {
        return $this->videos()->where('status', 'approved')->count();
    }

    /**
     * Get total likes received on all videos
     */
    public function getTotalLikesReceivedAttribute(): int
    {
        return $this->videos()->sum('likes_count');
    }

    /**
     * Get total views received on all videos
     */
    public function getTotalViewsReceivedAttribute(): int
    {
        return $this->videos()->sum('views_count');
    }

    /**
     * Get subscribed channels with eager loading
     */
    public function subscribedChannels()
    {
        return $this->belongsToMany(User::class, 'subscriptions', 'subscriber_id', 'channel_id')
                    ->withTimestamps()
                    ->withPivot('created_at');
    }

    /**
     * Get subscribers with user details
     */
    public function subscriberUsers()
    {
        return $this->belongsToMany(User::class, 'subscriptions', 'channel_id', 'subscriber_id')
                    ->withTimestamps()
                    ->withPivot('created_at');
    }

    /**
     * Scope for creators only
     */
    public function scopeCreators($query)
    {
        return $query->where(function ($q) {
            $q->whereNotNull('channel_name')
              ->orHas('videos');
        });
    }

    /**
     * Scope for popular creators (by subscribers)
     */
    public function scopePopular($query)
    {
        return $query->orderBy('subscribers_count', 'desc');
    }

    /**
     * Get user's activity feed (videos from subscribed channels)
     */
    public function feedVideos($limit = 20)
    {
        $channelIds = $this->subscriptions()->pluck('channel_id');
        
        return Video::whereIn('user_id', $channelIds)
            ->where('status', 'approved')
            ->orderBy('created_at', 'desc')
            ->limit($limit)
            ->get();
    }
}