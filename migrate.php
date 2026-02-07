<?php

// Simple migration script to create likes and subscriptions tables
require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

// Create likes table
if (!Schema::hasTable('likes')) {
    Schema::create('likes', function ($table) {
        $table->id();
        $table->foreignId('user_id')->constrained()->onDelete('cascade');
        $table->foreignId('video_id')->constrained()->onDelete('cascade');
        $table->timestamps();
        $table->unique(['user_id', 'video_id']);
    });
    echo "Created likes table\n";
} else {
    echo "Likes table already exists\n";
}

// Create subscriptions table
if (!Schema::hasTable('subscriptions')) {
    Schema::create('subscriptions', function ($table) {
        $table->id();
        $table->foreignId('subscriber_id')->constrained('users')->onDelete('cascade');
        $table->foreignId('channel_id')->constrained('users')->onDelete('cascade');
        $table->timestamps();
        $table->unique(['subscriber_id', 'channel_id']);
    });
    echo "Created subscriptions table\n";
} else {
    echo "Subscriptions table already exists\n";
}

// Check if subscribers_count column exists in users table
if (!Schema::hasColumn('users', 'subscribers_count')) {
    Schema::table('users', function ($table) {
        $table->integer('subscribers_count')->default(0);
    });
    echo "Added subscribers_count column to users table\n";
} else {
    echo "subscribers_count column already exists\n";
}

// Check if likes_count column exists in videos table
if (!Schema::hasColumn('videos', 'likes_count')) {
    Schema::table('videos', function ($table) {
        $table->integer('likes_count')->default(0);
    });
    echo "Added likes_count column to videos table\n";
} else {
    echo "likes_count column already exists\n";
}

echo "Migration completed!\n";
