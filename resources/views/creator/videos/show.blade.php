<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $video->title }} - Creator View</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; padding: 20px; background: #f5f5f5; }
        .container { max-width: 1000px; margin: 0 auto; }
        .video-card { background: white; padding: 25px; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
        .video-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
        .video-title { font-size: 28px; font-weight: bold; color: #2c3e50; margin: 0; }
        .status-badge { padding: 8px 16px; border-radius: 20px; font-weight: 600; }
        .status-pending { background: #f39c12; color: white; }
        .status-approved { background: #2ecc71; color: white; }
        .status-rejected { background: #e74c3c; color: white; }
        .rejection-box { background: #ffeaa7; border: 2px solid #e74c3c; padding: 15px; border-radius: 8px; margin: 20px 0; }
        .video-info { margin: 20px 0; }
        .info-row { margin: 10px 0; }
        .info-label { font-weight: bold; color: #7f8c8d; }
        .action-buttons { display: flex; gap: 10px; margin-top: 20px; }
        .btn { padding: 10px 20px; border: none; border-radius: 6px; text-decoration: none; display: inline-block; }
        .btn-edit { background: #3498db; color: white; }
        .btn-delete { background: #e74c3c; color: white; }
        .btn-back { background: #95a5a6; color: white; }
    </style>
</head>
<body>
    <div class="container">
        <div class="video-card">
            <div class="video-header">
                <h1 class="video-title">{{ $video->title }}</h1>
                <span class="status-badge status-{{ $video->status }}">
                    {{ ucfirst($video->status) }}
                </span>
            </div>
            
            @if($video->status == 'rejected' && $video->rejection_reason)
                <div class="rejection-box">
                    <h3 style="margin: 0 0 10px 0; color: #c0392b;">🚫 Video Rejected</h3>
                    <p style="margin: 0; color: #d35400;">
                        <strong>Admin Feedback:</strong> {{ $video->rejection_reason }}
                    </p>
                </div>
            @endif
            
            @if($video->status == 'pending')
                <div style="background: #d6eaf8; padding: 15px; border-radius: 8px; margin: 20px 0;">
                    <p style="margin: 0; color: #2c3e50;">
                        ⏳ Your video is under review by our team.
                    </p>
                </div>
            @endif
            
            <div class="video-info">
                <div class="info-row">
                    <span class="info-label">Description:</span> {{ $video->description ?? 'No description' }}
                </div>
                <div class="info-row">
                    <span class="info-label">Uploaded:</span> {{ $video->created_at->format('M d, Y') }}
                </div>
                <div class="info-row">
                    <span class="info-label">Views:</span> {{ number_format($video->views_count) }}
                </div>
                <div class="info-row">
                    <span class="info-label">Visibility:</span> {{ ucfirst($video->visibility) }}
                </div>
            </div>
            
            <div class="action-buttons">
                <a href="{{ route('creator.videos.edit', $video) }}" class="btn btn-edit">✏️ Edit Video</a>
                <a href="{{ route('creator.videos.index') }}" class="btn btn-back">← Back to Videos</a>
                <form action="{{ route('creator.videos.destroy', $video) }}" method="POST" style="display: inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-delete" 
                            onclick="return confirm('Delete this video?')">
                        🗑️ Delete
                    </button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>