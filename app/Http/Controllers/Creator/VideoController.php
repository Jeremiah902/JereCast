<?php

namespace App\Http\Controllers\Creator;

use App\Http\Controllers\Controller;
use App\Models\Video;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class VideoController extends Controller
{
    public function index()
    {
        $videos = Video::where('user_id', Auth::id())
                      ->with('category')
                      ->orderBy('created_at', 'desc')
                      ->paginate(10);
        
        return view('creator.videos.index', compact('videos'));
    }

    public function create()
    {
        // FIXED: Changed from active()->ordered() to all()
        $categories = Category::all();
        return view('creator.videos.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'video' => 'required|file|mimes:mp4,mov,avi,mkv|max:512000', // 500MB max
            'thumbnail' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'category_id' => 'nullable|exists:categories,id',
            'visibility' => 'required|in:public,private,unlisted',
            'tags' => 'nullable|string'
        ]);

        // Handle video upload
        $videoFile = $request->file('video');
        $videoPath = $videoFile->store('videos', 'public');
        
        $fileSize = $videoFile->getSize();
        $fileName = $videoFile->getClientOriginalName();
        $fileExtension = $videoFile->getClientOriginalExtension();

        // Handle thumbnail upload
        $thumbnailPath = null;
        if ($request->hasFile('thumbnail')) {
            $thumbnailPath = $request->file('thumbnail')->store('thumbnails', 'public');
        }

        // Create video record
        $video = Video::create([
            'title' => $validated['title'],
            'slug' => Str::slug($validated['title']) . '-' . Str::random(6),
            'description' => $validated['description'],
            'file_path' => $videoPath,
            'thumbnail_path' => $thumbnailPath,
            'file_name' => $fileName,
            'file_size' => $fileSize,
            'format' => $fileExtension,
            'duration' => null, // Can be extracted with FFmpeg later
            'status' => 'pending',
            'visibility' => $validated['visibility'],
            'user_id' => Auth::id(),
            'category_id' => $validated['category_id'],
            'tags' => $validated['tags'] ? json_encode(explode(',', $validated['tags'])) : null,
            'published_at' => now(),
        ]);

        return redirect()->route('creator.videos.index')
                        ->with('success', 'Video uploaded successfully! It will be available after approval.');
    }

    public function show(Video $video)
    {
        // Check if user owns the video
        if ($video->user_id !== Auth::id()) {
            abort(403, 'Unauthorized access.');
        }
        
        return view('creator.videos.show', compact('video'));
    }

    public function edit(Video $video)
    {
        // Check if user owns the video
        if ($video->user_id !== Auth::id()) {
            abort(403, 'Unauthorized access.');
        }
        
        // FIXED: Changed from active()->ordered() to all()
        $categories = Category::all();
        return view('creator.videos.edit', compact('video', 'categories'));
    }

    public function update(Request $request, Video $video)
    {
        // Check if user owns the video
        if ($video->user_id !== Auth::id()) {
            abort(403, 'Unauthorized access.');
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'thumbnail' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'category_id' => 'nullable|exists:categories,id',
            'visibility' => 'required|in:public,private,unlisted',
            'tags' => 'nullable|string'
        ]);

        // Handle thumbnail update
        if ($request->hasFile('thumbnail')) {
            // Delete old thumbnail if exists
            if ($video->thumbnail_path) {
                Storage::disk('public')->delete($video->thumbnail_path);
            }
            $thumbnailPath = $request->file('thumbnail')->store('thumbnails', 'public');
            $validated['thumbnail_path'] = $thumbnailPath;
        }

        // Update tags if provided
        if ($request->has('tags')) {
            $validated['tags'] = json_encode(explode(',', $validated['tags']));
        }

        // Update slug if title changed
        if ($video->title !== $validated['title']) {
            $validated['slug'] = Str::slug($validated['title']) . '-' . Str::random(6);
        }

        $video->update($validated);

        return redirect()->route('creator.videos.show', $video->id)
                        ->with('success', 'Video updated successfully!');
    }

    public function destroy(Video $video)
    {
        // Check if user owns the video or is admin
        if ($video->user_id !== Auth::id() && !Auth::user()->isAdmin()) {
            abort(403, 'Unauthorized access.');
        }

        // Delete files from storage
        Storage::disk('public')->delete($video->file_path);
        if ($video->thumbnail_path) {
            Storage::disk('public')->delete($video->thumbnail_path);
        }

        $video->delete();

        return redirect()->route('creator.videos.index')
                        ->with('success', 'Video deleted successfully!');
    }
}