
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $video->title }} - JereCast</title>
    <link href="https://vjs.zencdn.net/8.0.4/video-js.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #E50914;
            --primary-glow: rgba(229, 9, 20, 0.5);
            --dark-bg: #000000;
            --dark-card: #0A0A0A;
            --darker-card: #050505;
            --text-primary: #FFFFFF;
            --text-secondary: #AAAAAA;
            --text-muted: #666666;
            --accent-gold: #FFD700;
            --border-color: #222222;
            --shadow-heavy: 0 40px 80px rgba(0, 0, 0, 0.8);
            --shadow-medium: 0 20px 40px rgba(0, 0, 0, 0.6);
            --shadow-light: 0 10px 30px rgba(0, 0, 0, 0.4);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: var(--dark-bg);
            color: var(--text-primary);
            font-family: 'Netflix Sans', 'Helvetica Neue', Helvetica, Arial, sans-serif;
            min-height: 100vh;
            position: relative;
            overflow-x: hidden;
        }

        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: 
                radial-gradient(circle at 20% 30%, rgba(229, 9, 20, 0.1) 0%, transparent 50%),
                radial-gradient(circle at 80% 70%, rgba(229, 9, 20, 0.05) 0%, transparent 50%);
            pointer-events: none;
            z-index: -1;
        }

        .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 30px;
        }

        /* Video Container */
        .video-container {
            position: relative;
            margin-bottom: 40px;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: var(--shadow-heavy);
            background: #000;
            height: 75vh;
            min-height: 600px;
        }

        .video-container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(to bottom, transparent 60%, rgba(0, 0, 0, 0.8));
            pointer-events: none;
            z-index: 2;
        }

        .video-js {
            width: 100% !important;
            height: 100% !important;
            background: #000;
        }

        .vjs-poster {
            background-size: cover !important;
        }

        .video-overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(45deg, rgba(0,0,0,0.4), rgba(0,0,0,0.2));
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 0;
            transition: opacity 0.3s ease;
            z-index: 3;
            pointer-events: none;
        }

        .video-container:hover .video-overlay {
            opacity: 1;
        }

        .play-icon {
            width: 100px;
            height: 100px;
            background: rgba(229, 9, 20, 0.9);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 40px;
            color: var(--text-primary);
            transform: scale(0.8);
            transition: transform 0.3s ease;
        }

        .video-container:hover .play-icon {
            transform: scale(1);
        }

        /* Video Info */
        .video-info {
            padding: 40px;
            background: linear-gradient(145deg, var(--dark-card), var(--darker-card));
            border-radius: 25px;
            border: 1px solid var(--border-color);
            box-shadow: var(--shadow-medium);
            position: relative;
            overflow: hidden;
        }

        .video-info::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--primary), transparent);
            border-radius: 2px 2px 0 0;
        }

        /* Video Header */
        .video-header {
            margin-bottom: 30px;
            position: relative;
        }

        .video-title {
            font-size: 3rem;
            font-weight: 900;
            line-height: 1.2;
            margin-bottom: 20px;
            background: linear-gradient(45deg, var(--text-primary), var(--text-secondary));
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            text-shadow: 0 2px 20px rgba(255, 255, 255, 0.1);
        }

        .video-stats {
            display: flex;
            gap: 30px;
            color: var(--text-secondary);
            font-size: 1.1rem;
            font-weight: 500;
            margin-bottom: 30px;
            padding-bottom: 30px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .video-stats i {
            color: var(--primary);
            margin-right: 10px;
        }

        /* Action Buttons */
        .action-buttons {
            display: flex;
            gap: 20px;
            margin: 40px 0;
            flex-wrap: wrap;
        }

        .btn {
            padding: 18px 35px;
            border: none;
            border-radius: 15px;
            font-weight: 700;
            font-size: 1.1rem;
            cursor: pointer;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 15px;
            min-width: 160px;
            position: relative;
            overflow: hidden;
        }

        .btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.6s ease;
        }

        .btn:hover::before {
            left: 100%;
        }

        .btn:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-light);
        }

        .like-btn {
            background: linear-gradient(135deg, rgba(52, 152, 219, 0.2), rgba(52, 152, 219, 0.1));
            color: #3498db;
            border: 2px solid rgba(52, 152, 219, 0.3);
        }

        .like-btn:hover {
            background: linear-gradient(135deg, rgba(52, 152, 219, 0.3), rgba(52, 152, 219, 0.2));
            box-shadow: 0 15px 35px rgba(52, 152, 219, 0.2);
        }

        .like-btn.liked {
            background: linear-gradient(135deg, #3498db, #2980b9);
            color: var(--text-primary);
            border-color: #3498db;
        }

        .subscribe-btn {
            background: linear-gradient(135deg, rgba(204, 0, 0, 0.2), rgba(204, 0, 0, 0.1));
            color: #cc0000;
            border: 2px solid rgba(204, 0, 0, 0.3);
        }

        .subscribe-btn:hover {
            background: linear-gradient(135deg, rgba(204, 0, 0, 0.3), rgba(204, 0, 0, 0.2));
            box-shadow: 0 15px 35px rgba(204, 0, 0, 0.2);
        }

        .subscribe-btn.subscribed {
            background: linear-gradient(135deg, #666, #555);
            color: var(--text-primary);
            border-color: #666;
        }

        .share-btn {
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.1), rgba(255, 255, 255, 0.05));
            color: var(--text-primary);
            border: 2px solid rgba(255, 255, 255, 0.2);
        }

        .share-btn:hover {
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.2), rgba(255, 255, 255, 0.1));
            box-shadow: 0 15px 35px rgba(255, 255, 255, 0.1);
        }

        /* Creator Info */
        .creator-info {
            display: flex;
            align-items: center;
            gap: 25px;
            padding: 30px;
            background: rgba(255, 255, 255, 0.03);
            border-radius: 20px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            margin: 40px 0;
            transition: all 0.3s ease;
        }

        .creator-info:hover {
            background: rgba(255, 255, 255, 0.05);
            border-color: rgba(229, 9, 20, 0.3);
            transform: translateY(-5px);
        }

        .creator-avatar {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, var(--primary), #ff4757);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2.5rem;
            font-weight: 900;
            color: var(--text-primary);
            box-shadow: 0 10px 30px rgba(229, 9, 20, 0.3);
            position: relative;
            overflow: hidden;
        }

        .creator-avatar::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: linear-gradient(
                transparent,
                rgba(255, 255, 255, 0.1),
                transparent
            );
            transform: rotate(30deg);
        }

        .creator-details {
            flex: 1;
        }

        .creator-details h3 {
            font-size: 1.8rem;
            font-weight: 800;
            margin-bottom: 10px;
        }

        .creator-details h3 a {
            color: var(--text-primary);
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .creator-details h3 a:hover {
            color: var(--primary);
        }

        .creator-stats {
            display: flex;
            gap: 25px;
            color: var(--text-secondary);
            font-size: 1.1rem;
            font-weight: 500;
        }

        .creator-stats i {
            color: var(--primary);
            margin-right: 10px;
        }

        /* Video Description */
        .video-description {
            background: rgba(255, 255, 255, 0.02);
            border-left: 4px solid var(--primary);
            padding: 35px;
            border-radius: 15px;
            margin-top: 40px;
            position: relative;
            overflow: hidden;
        }

        .video-description::before {
            content: 'DESCRIPTION';
            position: absolute;
            top: 20px;
            left: 35px;
            font-size: 0.9rem;
            font-weight: 700;
            color: var(--primary);
            text-transform: uppercase;
            letter-spacing: 2px;
        }

        .video-description p {
            font-size: 1.2rem;
            line-height: 1.8;
            color: var(--text-secondary);
            margin-top: 30px;
            padding-left: 10px;
        }

        /* Loading Animation */
        .loading {
            display: inline-block;
            width: 24px;
            height: 24px;
            border: 3px solid rgba(255, 255, 255, 0.1);
            border-top: 3px solid var(--primary);
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        /* Toast Notification */
        .toast {
            position: fixed;
            bottom: 40px;
            right: 40px;
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: var(--text-primary);
            padding: 20px 35px;
            border-radius: 15px;
            font-weight: 600;
            font-size: 1.1rem;
            box-shadow: var(--shadow-heavy);
            transform: translateX(100px);
            opacity: 0;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            z-index: 9999;
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .toast.show {
            transform: translateX(0);
            opacity: 1;
        }

        /* Responsive Design */
        @media (max-width: 1200px) {
            .container {
                padding: 20px;
            }
            
            .video-container {
                height: 65vh;
                min-height: 500px;
            }
            
            .video-title {
                font-size: 2.5rem;
            }
        }

        @media (max-width: 768px) {
            .video-container {
                height: 50vh;
                min-height: 400px;
                border-radius: 15px;
            }
            
            .video-info {
                padding: 25px;
            }
            
            .video-title {
                font-size: 2rem;
            }
            
            .action-buttons {
                flex-direction: column;
            }
            
            .btn {
                width: 100%;
                justify-content: center;
            }
            
            .creator-info {
                flex-direction: column;
                text-align: center;
                padding: 25px;
            }
            
            .creator-stats {
                justify-content: center;
                flex-wrap: wrap;
            }
        }

        @media (max-width: 480px) {
            .video-container {
                height: 40vh;
                min-height: 300px;
            }
            
            .video-title {
                font-size: 1.6rem;
            }
            
            .video-stats {
                flex-direction: column;
                gap: 15px;
            }
            
            .creator-avatar {
                width: 70px;
                height: 70px;
                font-size: 2rem;
            }
            
            .creator-details h3 {
                font-size: 1.4rem;
            }
            
            .video-description {
                padding: 25px;
            }
            
            .toast {
                bottom: 20px;
                right: 20px;
                left: 20px;
                text-align: center;
            }
        }

        /* Video Player Customization */
        .video-js .vjs-big-play-button {
            background: rgba(229, 9, 20, 0.9) !important;
            border: 2px solid rgba(255, 255, 255, 0.3) !important;
            width: 100px !important;
            height: 100px !important;
            border-radius: 50% !important;
            line-height: 100px !important;
            font-size: 50px !important;
            top: 50% !important;
            left: 50% !important;
            transform: translate(-50%, -50%) !important;
            transition: all 0.3s ease !important;
        }

        .video-js:hover .vjs-big-play-button {
            background: rgba(229, 9, 20, 1) !important;
            transform: translate(-50%, -50%) scale(1.1) !important;
            box-shadow: 0 0 50px rgba(229, 9, 20, 0.5) !important;
        }

        .video-js .vjs-control-bar {
            background: linear-gradient(transparent, rgba(0, 0, 0, 0.9)) !important;
            height: 60px !important;
            padding: 0 20px !important;
        }

        .video-js .vjs-progress-control .vjs-progress-holder {
            height: 6px !important;
            background: rgba(255, 255, 255, 0.2) !important;
        }

        .video-js .vjs-play-progress {
            background: var(--primary) !important;
        }

        .video-js .vjs-slider {
            background: rgba(255, 255, 255, 0.2) !important;
        }

        .video-js .vjs-volume-level {
            background: var(--primary) !important;
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Video Player -->
        <div class="video-container">
            <video id="my-video" class="video-js vjs-default-skin" controls preload="auto"
                   poster="{{ $video->thumbnail_path ? asset('storage/' . $video->thumbnail_path) : '' }}"
                   data-setup='{"fluid": true, "aspectRatio": "16:9"}'>
                <source src="{{ asset('storage/' . $video->file_path) }}" type="video/mp4">
                <p class="vjs-no-js">Please enable JavaScript to watch this video.</p>
            </video>
            
            <div class="video-overlay">
                <div class="play-icon">
                    <i class="fas fa-play"></i>
                </div>
            </div>
        </div>

        <!-- Video Information -->
        <div class="video-info">
            <div class="video-header">
                <h1 class="video-title">{{ $video->title }}</h1>
                
                <div class="video-stats">
                    <span><i class="fas fa-eye"></i> {{ number_format($video->views_count) }} views</span>
                    <span><i class="fas fa-heart"></i> <span id="likeCount">{{ $video->likes_count }}</span> likes</span>
                    <span><i class="far fa-calendar"></i> {{ $video->created_at->format('M d, Y') }}</span>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="action-buttons">
                <!-- Like Button -->
                @auth
                    <button class="btn like-btn {{ isset($video->is_liked) && $video->is_liked ? 'liked' : '' }}" 
                            id="likeButton"
                            onclick="toggleLike({{ $video->id }})"
                            title="{{ isset($video->is_liked) && $video->is_liked ? 'Unlike this video' : 'Like this video' }}">
                        <i class="fas fa-thumbs-up"></i>
                        <span id="likeText">{{ isset($video->is_liked) && $video->is_liked ? 'Liked' : 'Like' }}</span>
                        <span id="likeCountBtn">{{ $video->likes_count }}</span>
                    </button>
                @else
                    <a href="{{ route('login') }}" class="btn like-btn">
                        <i class="fas fa-thumbs-up"></i>
                        <span>Like</span>
                        <span>{{ $video->likes_count }}</span>
                    </a>
                @endauth

                <!-- Subscribe Button -->
                @auth
                    @if(auth()->id() !== $video->user_id)
                        <button class="btn subscribe-btn {{ isset($video->is_subscribed) && $video->is_subscribed ? 'subscribed' : '' }}" 
                                id="subscribeButton"
                                onclick="toggleSubscribe({{ $video->user_id }})"
                                title="{{ isset($video->is_subscribed) && $video->is_subscribed ? 'Unsubscribe from channel' : 'Subscribe to channel' }}">
                            <i class="fas fa-bell"></i>
                            <span id="subscribeText">{{ isset($video->is_subscribed) && $video->is_subscribed ? 'Subscribed' : 'Subscribe' }}</span>
                            <span id="subscriberCount">{{ $video->user->subscribers_count ?? 0 }}</span>
                        </button>
                    @endif
                @else
                    <a href="{{ route('login') }}" class="btn subscribe-btn">
                        <i class="fas fa-bell"></i>
                        <span>Subscribe</span>
                        <span>{{ $video->user->subscribers_count ?? 0 }}</span>
                    </a>
                @endauth

                <!-- Share Button -->
                <button class="btn share-btn" onclick="shareVideo()" title="Share this video">
                    <i class="fas fa-share-alt"></i>
                    <span>Share</span>
                </button>
            </div>

            <!-- Creator Information -->
            <div class="creator-info">
                <div class="creator-avatar">
                    {{ substr($video->user->name, 0, 1) }}
                </div>
                <div class="creator-details">
                    <h3>
                        <a href="{{ route('channel.show', $video->user_id) }}">
                            {{ $video->user->channel_name ?? $video->user->name }}
                        </a>
                    </h3>
                    <div class="creator-stats">
                        <span><i class="fas fa-users"></i> <span id="channelSubscriberCount">{{ $video->user->subscribers_count ?? 0 }}</span> subscribers</span>
                        <span><i class="fas fa-video"></i> {{ $video->user->videos()->where('status', 'approved')->count() }} videos</span>
                    </div>
                </div>
            </div>

            <!-- Video Description -->
            <div class="video-description">
                <p>{{ $video->description }}</p>
            </div>
        </div>
    </div>

    <!-- Toast Notification -->
    <div class="toast" id="toast"></div>

    <script src="https://vjs.zencdn.net/8.0.4/video.min.js"></script>
    <script>
        // Initialize Video.js player
        const player = videojs('my-video');
        
        // Show toast notification
        function showToast(message, type = 'success') {
            const toast = document.getElementById('toast');
            toast.textContent = message;
            toast.className = 'toast';
            
            // Set color based on type
            if (type === 'success') {
                toast.style.background = 'linear-gradient(135deg, var(--primary), #B00710)';
            } else if (type === 'error') {
                toast.style.background = 'linear-gradient(135deg, #cc0000, #990000)';
            } else {
                toast.style.background = 'linear-gradient(135deg, #666, #555)';
            }
            
            // Show toast
            setTimeout(() => {
                toast.classList.add('show');
            }, 10);
            
            // Hide after 3 seconds
            setTimeout(() => {
                toast.classList.remove('show');
            }, 3000);
        }
        
        // Like function
        function toggleLike(videoId) {
            const likeBtn = document.getElementById('likeButton');
            const likeText = document.getElementById('likeText');
            const likeCount = document.getElementById('likeCount');
            const likeCountBtn = document.getElementById('likeCountBtn');
            
            // Show loading
            const originalHTML = likeBtn.innerHTML;
            likeBtn.innerHTML = '<div class="loading"></div>';
            likeBtn.disabled = true;
            
            // Simulate API call
            setTimeout(() => {
                const isLiked = likeBtn.classList.contains('liked');
                let count = parseInt(likeCount.textContent) || 0;
                
                if (isLiked) {
                    // Unlike
                    likeBtn.classList.remove('liked');
                    likeText.textContent = 'Like';
                    likeBtn.title = 'Like this video';
                    count = Math.max(0, count - 1);
                    showToast('Like removed', 'info');
                } else {
                    // Like
                    likeBtn.classList.add('liked');
                    likeText.textContent = 'Liked';
                    likeBtn.title = 'Unlike this video';
                    count += 1;
                    showToast('Video liked!', 'success');
                    
                    // Animation
                    likeBtn.style.transform = 'scale(0.95)';
                    setTimeout(() => {
                        likeBtn.style.transform = 'scale(1)';
                    }, 150);
                }
                
                // Update counts
                likeCount.textContent = count;
                likeCountBtn.textContent = count;
                
                // Restore button
                likeBtn.disabled = false;
                likeBtn.innerHTML = originalHTML;
            }, 800);
        }
        
        // Subscribe function
        function toggleSubscribe(channelId) {
            const subscribeBtn = document.getElementById('subscribeButton');
            const subscribeText = document.getElementById('subscribeText');
            const subscriberCount = document.getElementById('subscriberCount');
            const channelSubscriberCount = document.getElementById('channelSubscriberCount');
            
            // Show loading
            const originalHTML = subscribeBtn.innerHTML;
            subscribeBtn.innerHTML = '<div class="loading"></div>';
            subscribeBtn.disabled = true;
            
            // Simulate API call
            setTimeout(() => {
                const isSubscribed = subscribeBtn.classList.contains('subscribed');
                let count = parseInt(subscriberCount.textContent) || 0;
                let channelCount = parseInt(channelSubscriberCount.textContent) || 0;
                
                if (isSubscribed) {
                    // Unsubscribe
                    subscribeBtn.classList.remove('subscribed');
                    subscribeText.textContent = 'Subscribe';
                    subscribeBtn.title = 'Subscribe to channel';
                    count = Math.max(0, count - 1);
                    channelCount = Math.max(0, channelCount - 1);
                    showToast('Unsubscribed from channel', 'info');
                } else {
                    // Subscribe
                    subscribeBtn.classList.add('subscribed');
                    subscribeText.textContent = 'Subscribed';
                    subscribeBtn.title = 'Unsubscribe from channel';
                    count += 1;
                    channelCount += 1;
                    showToast('Subscribed to channel!', 'success');
                    
                    // Animation
                    subscribeBtn.style.transform = 'scale(0.95)';
                    setTimeout(() => {
                        subscribeBtn.style.transform = 'scale(1)';
                    }, 150);
                }
                
                // Update counts
                subscriberCount.textContent = count;
                channelSubscriberCount.textContent = channelCount;
                
                // Restore button
                subscribeBtn.disabled = false;
                subscribeBtn.innerHTML = originalHTML;
            }, 800);
        }
        
        // Share function
        function shareVideo() {
            const videoUrl = window.location.href;
            const videoTitle = '{{ $video->title }}';
            
            if (navigator.share) {
                navigator.share({
                    title: videoTitle,
                    text: 'Watch this amazing video on JereCast!',
                    url: videoUrl,
                })
                .then(() => showToast('Video shared successfully!', 'success'))
                .catch(error => {
                    console.error('Error sharing:', error);
                    copyToClipboard(videoUrl);
                });
            } else {
                copyToClipboard(videoUrl);
            }
        }
        
        // Copy to clipboard function
        function copyToClipboard(text) {
            navigator.clipboard.writeText(text)
                .then(() => showToast('Link copied to clipboard!', 'success'))
                .catch(err => {
                    console.error('Failed to copy: ', err);
                    // Fallback
                    const textArea = document.createElement('textarea');
                    textArea.value = text;
                    document.body.appendChild(textArea);
                    textArea.select();
                    document.execCommand('copy');
                    document.body.removeChild(textArea);
                    showToast('Link copied to clipboard!', 'success');
                });
        }
        
        // Initialize video player
        player.ready(function() {
            console.log('JereCast player is ready');
            
            // Auto-play when scrolled into view (optional)
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        // Optional: Play video when in view
                    } else {
                        // Optional: Pause video when out of view
                        // player.pause();
                    }
                });
            }, { threshold: 0.5 });
            
            observer.observe(document.querySelector('.video-container'));
        });
        
        // Video view tracking (simulated)
        setTimeout(() => {
            console.log('View tracked for video: {{ $video->title }}');
        }, 3000);
    </script>
</body>
</html>