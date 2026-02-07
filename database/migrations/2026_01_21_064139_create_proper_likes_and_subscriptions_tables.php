<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // Create likes table
        if (!Schema::hasTable('likes')) {
            Schema::create('likes', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained()->onDelete('cascade');
                $table->foreignId('video_id')->constrained()->onDelete('cascade');
                $table->timestamps();
                
                $table->unique(['user_id', 'video_id']);
                
                // Add indexes for performance
                $table->index('video_id');
                $table->index('user_id');
                $table->index(['user_id', 'created_at']);
            });
        }

        // Create subscriptions table
        if (!Schema::hasTable('subscriptions')) {
            Schema::create('subscriptions', function (Blueprint $table) {
                $table->id();
                $table->foreignId('subscriber_id')->constrained('users')->onDelete('cascade');
                $table->foreignId('channel_id')->constrained('users')->onDelete('cascade');
                $table->timestamps();
                
                $table->unique(['subscriber_id', 'channel_id']);
                
                // Add indexes for performance
                $table->index('channel_id');
                $table->index('subscriber_id');
                $table->index(['subscriber_id', 'created_at']);
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('subscriptions');
        Schema::dropIfExists('likes');
    }
};