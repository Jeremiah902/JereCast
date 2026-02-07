<!DOCTYPE html>
<html>
<head>
    <title>{{ $channel->channel_name ?? $channel->name }} - JereCast</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: Arial, sans-serif; margin: 0; padding: 20px; background: #f5f5f5; }
        .container { max-width: 1200px; margin: 0 auto; }
        .channel-header { background: white; padding: 30px; border-radius: 10px; margin-bottom: 30px; }
        .channel-info { display: flex; align-items: center; gap: 20px; }
        .channel-avatar { width: 100px; height: 100px; border-radius: 50%; background: #e0e0e0; object-fit: cover; }
        .channel-details h1 { margin: 0; }
        .channel-stats { display: flex; gap: 20px; margin-top: 10px; }
        .subscribe-btn { padding: 10px 20px; border: none; border-radius: 20px; background: #cc0000; color: white; cursor: pointer; font-weight: bold; }
        .subscribe-btn:hover { background: #aa0000; }
        .subscribe-btn.subscribed { background: #666; }
        .subscribe-btn.subscribed:hover { background: #555; }
        .video-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 20px; }
        .video-card { background: white; border-radius: 8px; overflow: hidden; }
        .video-thumbnail { width: 100%; height: 180px; background: #333; }
        .video-thumbnail img { width: 100%; height: 100%; object-fit: cover; }
        .video-info { padding: 15px; }
        .video-title { font-weight: bold; margin-bottom: 5px; }
        .video-stats { color: #666; font-size: 14px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="channel-header">
            <div class="channel-info">
                <img src="{{ $channel->avatar ?? 'https://via.placeholder.com/100' }}" 
                     class="channel-avatar" 
                     alt="{{ $channel->name }}">
                <div class="channel-details">
                    <h1>{{ $channel->channel_name ?? $channel->name }}</h1>
                    <p>{{ $channel->bio ?? 'No bio yet' }}</p>
                    <div class="channel-stats">
                        <span><i class="fas fa-users"></i> <span id="subscriberCount">{{ $channel->subscribers_count ?? 0 }}</span> subscribers</span>
                        <span><i class="fas fa-video"></i> {{ $videos->total() }} videos</span>
                    </div>
                    @auth
                        @if(auth()->id() !== $channel->id)
                            <button class="subscribe-btn {{ isset($channel->is_subscribed) && $channel->is_subscribed ? 'subscribed' : '' }}"
                                    id="subscribeButton"
                                    onclick="toggleSubscribe({{ $channel->id }})"
                                    title="{{ isset($channel->is_subscribed) && $channel->is_subscribed ? 'Unsubscribe from channel' : 'Subscribe to channel' }}">
                                <i class="fas fa-bell"></i>
                                <span id="subscribeText">{{ isset($channel->is_subscribed) && $channel->is_subscribed ? 'Subscribed' : 'Subscribe' }}</span>
                            </button>
                        @endif
                    @else
                        <a href="{{ route('login') }}" class="subscribe-btn">
                            <i class="fas fa-bell"></i>
                            <span>Subscribe</span>
                        </a>
                    @endauth
                </div>
            </div>
        </div>

        <h2>Uploads</h2>
        
        @if($videos->count() > 0)
            <div class="video-grid">
                @foreach($videos as $video)
                    <div class="video-card">
                        <a href="{{ route('videos.watch', $video->slug) }}" class="video-thumbnail">
                            @if($video->thumbnail_path)
                                <img src="{{ asset('storage/' . $video->thumbnail_path) }}" alt="{{ $video->title }}">
                            @else
                                <div style="display: flex; align-items: center; justify-content: center; height: 100%; color: white;">
                                    <i class="fas fa-play-circle" style="font-size: 48px;"></i>
                                </div>
                            @endif
                        </a>
                        <div class="video-info">
                            <div class="video-title">{{ $video->title }}</div>
                            <div class="video-stats">
                                {{ number_format($video->views_count) }} views • {{ $video->created_at->diffForHumans() }}
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div style="margin-top: 30px; text-align: center;">
                {{ $videos->links() }}
            </div>
        @else
            <div style="text-align: center; padding: 50px; background: white; border-radius: 10px;">
                <i class="fas fa-video-slash" style="font-size: 48px; color: #ccc; margin-bottom: 20px;"></i>
                <h3>No videos yet</h3>
                <p>This channel hasn't uploaded any videos.</p>
            </div>
        @endif
    </div>

    <script>
        // Subscribe function
        function toggleSubscribe(channelId) {
            const subscribeBtn = document.getElementById('subscribeButton');
            const subscribeText = document.getElementById('subscribeText');
            const subscriberCount = document.getElementById('subscriberCount');

            // Show loading
            const originalHTML = subscribeBtn.innerHTML;
            subscribeBtn.innerHTML = '<div style="display: inline-block; width: 16px; height: 16px; border: 2px solid #f3f3f3; border-top: 2px solid #3498db; border-radius: 50%; animation: spin 1s linear infinite;"></div>';
            subscribeBtn.disabled = true;

            fetch(`/channel/${channelId}/subscribe/toggle`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Update button appearance
                    if (data.subscribed) {
                        subscribeBtn.classList.remove('subscribe-red');
                        subscribeBtn.classList.add('subscribed');
                        subscribeText.textContent = 'Subscribed';
                        subscribeBtn.title = 'Unsubscribe from channel';
                    } else {
                        subscribeBtn.classList.remove('subscribed');
                        subscribeBtn.classList.add('subscribe-red');
                        subscribeText.textContent = 'Subscribe';
                        subscribeBtn.title = 'Subscribe to channel';
                    }

                    // Update subscriber count
                    subscriberCount.textContent = data.subscribers_count;

                    // Show notification
                    showToast(data.message, 'success');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showToast('An error occurred. Please try again.', 'error');
            })
            .finally(() => {
                subscribeBtn.disabled = false;
                subscribeBtn.innerHTML = originalHTML;
            });
        }

        // Toast notification function
        function showToast(message, type = 'info') {
            // Create toast element if it doesn't exist
            let toast = document.getElementById('toast');
            if (!toast) {
                toast = document.createElement('div');
                toast.id = 'toast';
                toast.style.cssText = 'position: fixed; bottom: 20px; right: 20px; background: #065fd4; color: white; padding: 12px 20px; border-radius: 8px; display: none; z-index: 1000;';
                document.body.appendChild(toast);
            }

            toast.textContent = message;
            toast.style.display = 'block';
            toast.style.background = type === 'success' ? '#065fd4' : type === 'error' ? '#cc0000' : '#065fd4';

            setTimeout(() => {
                toast.style.display = 'none';
            }, 3000);
        }

        // Add CSS animation for loading spinner
        const style = document.createElement('style');
        style.textContent = '@keyframes spin { 0% { transform: rotate(0deg); } 100% { transform: rotate(360deg); } }';
        document.head.appendChild(style);
    </script>
</body>
</html>
