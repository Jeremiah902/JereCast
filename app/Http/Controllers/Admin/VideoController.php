<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Video;
use Illuminate\Http\Request;

class VideoController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->get('status', 'pending');
        $search = $request->get('search');
        
        $query = Video::with(['user', 'category'])
                    ->orderBy('created_at', 'desc');
        
        // Filter by status
        if (in_array($status, ['pending', 'approved', 'rejected', 'draft'])) {
            $query->where('status', $status);
        }
        
        // Search filter
        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', '%' . $search . '%')
                  ->orWhere('description', 'like', '%' . $search . '%')
                  ->orWhereHas('user', function($q) use ($search) {
                      $q->where('name', 'like', '%' . $search . '%')
                        ->orWhere('email', 'like', '%' . $search . '%');
                  });
            });
        }
        
        $videos = $query->paginate(15);
        $pendingCount = Video::where('status', 'pending')->count();
        $approvedCount = Video::where('status', 'approved')->count();
        $rejectedCount = Video::where('status', 'rejected')->count();
        
        return view('admin.videos.index', compact(
            'videos', 
            'status',
            'pendingCount',
            'approvedCount',
            'rejectedCount',
            'search'
        ));
    }
    
    public function show(Video $video)
    {
        return view('admin.videos.show', compact('video'));
    }
    
    public function approve(Video $video)
    {
        $video->update(['status' => 'approved']);
        
        return redirect()->route('admin.videos.index')
            ->with('success', 'Video approved successfully!');
    }
    
    public function reject(Request $request, Video $video)
    {
        $request->validate([
            'reason' => 'nullable|string|max:500'
        ]);
        
        $video->update([
            'status' => 'rejected',
            'rejection_reason' => $request->reason
        ]);
        
        return redirect()->route('admin.videos.index')
            ->with('success', 'Video rejected!');
    }
    
    public function destroy(Video $video)
    {
        // Delete associated files
        if ($video->file_path) {
            \Storage::disk('public')->delete($video->file_path);
        }
        if ($video->thumbnail_path) {
            \Storage::disk('public')->delete($video->thumbnail_path);
        }
        
        $video->delete();
        
        return redirect()->route('admin.videos.index')
            ->with('success', 'Video deleted permanently!');
    }
}