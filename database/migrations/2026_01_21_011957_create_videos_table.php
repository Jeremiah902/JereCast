<?php
// database/migrations/xxxx_create_videos_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('videos', function (Blueprint $table) {
            $table->id();
            
            // Basic Info
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            
            // File Info
            $table->string('file_path'); // Where video is stored
            $table->string('thumbnail_path')->nullable();
            $table->string('file_name');
            $table->string('file_size')->nullable(); // In bytes
            $table->string('duration')->nullable(); // In seconds
            $table->string('format')->nullable(); // mp4, mov, etc.
            $table->string('resolution')->nullable(); // 720p, 1080p, etc.
            
            // Status & Visibility
            $table->enum('status', ['draft', 'pending', 'approved', 'rejected', 'processing', 'ready'])->default('draft');
            $table->enum('visibility', ['public', 'private', 'unlisted'])->default('public');
            $table->boolean('is_featured')->default(false);
            
            // Relationships
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('category_id')->nullable()->constrained()->onDelete('set null');
            
            // Stats
            $table->unsignedBigInteger('views_count')->default(0);
            $table->unsignedBigInteger('likes_count')->default(0);
            $table->unsignedBigInteger('comments_count')->default(0);
            $table->unsignedBigInteger('shares_count')->default(0);
            
            // SEO
            $table->json('tags')->nullable();
            $table->string('meta_title')->nullable();
            $table->text('meta_description')->nullable();
            
            // Timestamps
            $table->timestamp('published_at')->nullable();
            $table->timestamps();
            $table->softDeletes();
            
            // Indexes
            $table->index('status');
            $table->index('visibility');
            $table->index('user_id');
            $table->index('category_id');
            $table->index('published_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('videos');
    }
};