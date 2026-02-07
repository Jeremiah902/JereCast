<?php
// app/Models/Video.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Video extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'title',
        'slug',
        'description',
        'file_path',
        'thumbnail_path',
        'file_name',
        'file_size',
        'duration',
        'format',
        'resolution',
        'status',
        'visibility',
        'is_featured',
        'user_id',
        'category_id',
        'views_count',
        'likes_count',
        'comments_count',
        'shares_count',
        'tags',
        'meta_title',
        'meta_description',
        'published_at',
        'rejection_reason',
    ];

    protected $casts = [
        'tags' => 'array',
        'is_featured' => 'boolean',
        'published_at' => 'datetime',
        'file_size' => 'integer',
        'likes_count' => 'integer', // Add this
        'views_count' => 'integer', // Add this
        'comments_count' => 'integer', // Add this
    ];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function comments()
    {
        return $this->hasMany(Comment::class);
    }

    public function likes()
    {
        return $this->hasMany(Like::class);
    }

    // ====================
    // LIKE SYSTEM METHODS
    // ====================

    /**
     * Check if a user has liked this video
     */
    public function isLikedBy(User $user = null)
    {
        if (!$user) {
            return false;
        }
        
        return $this->likes()
            ->where('user_id', $user->id)
            ->exists();
    }

    /**
     * Get users who liked this video
     */
    public function likedByUsers()
    {
        return $this->belongsToMany(User::class, 'likes', 'video_id', 'user_id')
                    ->withTimestamps()
                    ->withPivot('created_at');
    }

    /**
     * Get the creator (alias for user relationship)
     */
    public function creator()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Get total likes with fallback
     */
    public function getLikesCountAttribute($value)
    {
        return $value ?? 0;
    }

    /**
     * Get total views with fallback
     */
    public function getViewsCountAttribute($value)
    {
        return $value ?? 0;
    }

    // ====================
    // SCOPES
    // ====================

    public function scopePublished($query)
    {
        return $query->where('status', 'approved')
                    ->where('visibility', 'public')
                    ->whereNotNull('published_at')
                    ->where('published_at', '<=', now());
    }

    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    public function scopePublic($query)
    {
        return $query->where('visibility', 'public');
    }

    public function scopeByCreator($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    /**
     * Scope for popular videos (by likes)
     */
    public function scopePopular($query)
    {
        return $query->orderBy('likes_count', 'desc');
    }

    /**
     * Scope for trending videos (popular in last 7 days)
     */
    public function scopeTrending($query)
    {
        return $query->where('created_at', '>=', now()->subDays(7))
                    ->orderBy('likes_count', 'desc');
    }

    /**
     * Scope for most viewed videos
     */
    public function scopeMostViewed($query)
    {
        return $query->orderBy('views_count', 'desc');
    }

    // ====================
    // HELPER METHODS
    // ====================

    public function getThumbnailUrlAttribute()
    {
        if ($this->thumbnail_path) {
            return asset('storage/' . $this->thumbnail_path);
        }
        return asset('images/default-thumbnail.jpg');
    }

    public function getVideoUrlAttribute()
    {
        if ($this->file_path) {
            return asset('storage/' . $this->file_path);
        }
        return null;
    }

    public function isReady()
    {
        return $this->status === 'approved';
    }

    public function isPublic()
    {
        return $this->visibility === 'public' && $this->isReady();
    }

    /**
     * Check if video can be watched by user
     */
    public function canWatch(User $user = null)
    {
        if ($this->status !== 'approved') {
            return false;
        }

        if ($this->visibility === 'public') {
            return true;
        }

        if ($this->visibility === 'private' && $user && $user->id === $this->user_id) {
            return true;
        }

        return false;
    }

    /**
     * Get duration in readable format
     */
    public function getDurationFormattedAttribute()
    {
        if (!$this->duration) {
            return '0:00';
        }

        $hours = floor($this->duration / 3600);
        $minutes = floor(($this->duration % 3600) / 60);
        $seconds = $this->duration % 60;

        if ($hours > 0) {
            return sprintf('%d:%02d:%02d', $hours, $minutes, $seconds);
        }

        return sprintf('%d:%02d', $minutes, $seconds);
    }

    /**
     * Get file size in readable format
     */
    public function getFileSizeFormattedAttribute()
    {
        $size = $this->file_size;
        if (!$size) return '0 KB';

        $units = ['B', 'KB', 'MB', 'GB'];
        $i = 0;

        while ($size >= 1024 && $i < count($units) - 1) {
            $size /= 1024;
            $i++;
        }

        return round($size, 2) . ' ' . $units[$i];
    }

    /**
     * Increment likes count safely
     */
    public function incrementLikes()
    {
        $this->increment('likes_count');
    }

    /**
     * Decrement likes count safely
     */
    public function decrementLikes()
    {
        if ($this->likes_count > 0) {
            $this->decrement('likes_count');
        }
    }

    /**
     * Get related videos (same category)
     */
    public function getRelatedVideos($limit = 6)
    {
        return self::where('category_id', $this->category_id)
            ->where('id', '!=', $this->id)
            ->where('status', 'approved')
            ->where('visibility', 'public')
            ->with('user')
            ->orderBy('likes_count', 'desc')
            ->limit($limit)
            ->get();
    }
}