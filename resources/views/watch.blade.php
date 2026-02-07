<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $video->title }} - JereCast</title>
    <link href="https://vjs.zencdn.net/8.0.4/video-js.css" rel="stylesheet" />
    <style>
        :root {
            --neon-purple: #9d4edd;
            --neon-blue: #4361ee;
            --neon-cyan: #4cc9f0;
            --neon-pink: #f72585;
            --neon-green: #38b000;
            --dark-space: #0a0a0f;
            --space-blue: #0f1b2d;
            --cosmic-purple: #1a0b2e;
            --stellar-blue: #1c2541;
            --nebula-pink: #2d00aa;
            --star-white: #f8f9fa;
            --moon-gray: #adb5bd;
            --comet-tail: rgba(157, 78, 221, 0.1);
            --supernova: rgba(76, 201, 240, 0.2);
        }

        @import url('https://fonts.googleapis.com/css2?family=Orbitron:wght@400;500;700;900&family=Exo+2:wght@300;400;500;600&display=swap');

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: linear-gradient(135deg, var(--dark-space) 0%, var(--cosmic-purple) 50%, var(--space-blue) 100%);
            color: var(--star-white);
            font-family: 'Exo 2', sans-serif;
            min-height: 100vh;
            overflow-x: hidden;
            position: relative;
        }

        /* Cosmic Background */
        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: 
                radial-gradient(circle at 20% 30%, var(--comet-tail) 0%, transparent 50%),
                radial-gradient(circle at 80% 70%, var(--supernova) 0%, transparent 50%),
                radial-gradient(circle at 40% 80%, rgba(247, 37, 133, 0.05) 0%, transparent 50%);
            z-index: -1;
            animation: nebulaFloat 30s infinite alternate;
        }

        /* Floating Stars */
        .star {
            position: fixed;
            background: white;
            border-radius: 50%;
            animation: twinkle 3s infinite;
            z-index: -1;
        }

        @keyframes nebulaFloat {
            0%, 100% { transform: translate(0, 0) scale(1); }
            25% { transform: translate(-10px, 10px) scale(1.02); }
            50% { transform: translate(10px, -10px) scale(1); }
            75% { transform: translate(-5px, -5px) scale(1.01); }
        }

        @keyframes twinkle {
            0%, 100% { opacity: 0.3; transform: scale(1); }
            50% { opacity: 1; transform: scale(1.1); }
        }

        @keyframes glowPulse {
            0%, 100% { box-shadow: 0 0 20px var(--neon-purple), 0 0 40px var(--neon-purple); }
            50% { box-shadow: 0 0 30px var(--neon-cyan), 0 0 60px var(--neon-purple); }
        }

        @keyframes scanline {
            0% { transform: translateY(-100%); }
            100% { transform: translateY(100vh); }
        }

        .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 30px;
            position: relative;
            z-index: 1;
        }

        /* Video Player Container */
        .video-hero {
            position: relative;
            margin-bottom: 40px;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 
                0 0 50px rgba(157, 78, 221, 0.3),
                0 20px 60px rgba(0, 0, 0, 0.5),
                inset 0 1px 0 rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(157, 78, 221, 0.3);
            animation: glowPulse 4s infinite alternate;
            background: linear-gradient(135deg, rgba(26, 11, 46, 0.9), rgba(28, 37, 65, 0.9));
        }

        .video-hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, 
                var(--neon-pink), 
                var(--neon-purple), 
                var(--neon-blue), 
                var(--neon-cyan));
            z-index: 2;
        }

        .video-hero::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(45deg, 
                transparent 0%, 
                rgba(157, 78, 221, 0.05) 50%, 
                transparent 100%);
            pointer-events: none;
        }

        /* Custom Video.js */
        .video-js {
            width: 100% !important;
            height: 700px !important;
            background: #000 !important;
        }

        .vjs-big-play-button {
            background: rgba(157, 78, 221, 0.8) !important;
            border: 2px solid var(--neon-cyan) !important;
            border-radius: 50% !important;
            width: 100px !important;
            height: 100px !important;
            line-height: 100px !important;
            font-size: 50px !important;
            box-shadow: 0 0 30px rgba(157, 78, 221, 0.5) !important;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275) !important;
        }

        .vjs-big-play-button:hover {
            background: rgba(157, 78, 221, 0.95) !important;
            transform: scale(1.15) rotate(10deg) !important;
            box-shadow: 0 0 50px rgba(157, 78, 221, 0.8) !important;
        }

        .video-meta {
            display: grid;
            grid-template-columns: 1fr auto;
            gap: 40px;
            margin-bottom: 40px;
        }

        .video-content {
            background: rgba(26, 11, 46, 0.7);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 40px;
            border: 1px solid rgba(157, 78, 221, 0.2);
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.3);
            position: relative;
            overflow: hidden;
        }

        .video-content::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 1px;
            background: linear-gradient(90deg, 
                transparent, 
                var(--neon-purple), 
                transparent);
        }

        .video-title {
            font-family: 'Orbitron', sans-serif;
            font-size: 3.2rem;
            font-weight: 900;
            margin-bottom: 20px;
            background: linear-gradient(135deg, var(--star-white), var(--neon-cyan));
            background-clip: text;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            line-height: 1.2;
            text-shadow: 0 0 30px rgba(76, 201, 240, 0.3);
            letter-spacing: -0.5px;
        }

        .video-stats {
            display: flex;
            gap: 30px;
            margin-bottom: 30px;
            flex-wrap: wrap;
        }

        .stat-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 12px 24px;
            background: rgba(28, 37, 65, 0.5);
            border-radius: 15px;
            border: 1px solid rgba(157, 78, 221, 0.2);
            transition: all 0.3s ease;
        }

        .stat-item:hover {
            border-color: var(--neon-cyan);
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(76, 201, 240, 0.2);
        }

        .stat-icon {
            font-size: 1.5rem;
            color: var(--neon-cyan);
        }

        .stat-text {
            font-family: 'Orbitron', sans-serif;
            font-weight: 500;
            color: var(--star-white);
        }

        .video-description {
            background: rgba(10, 10, 15, 0.6);
            padding: 30px;
            border-radius: 15px;
            margin-top: 30px;
            border: 1px solid rgba(157, 78, 221, 0.1);
            line-height: 1.8;
            font-size: 1.1rem;
            position: relative;
        }

        .video-description::before {
            content: '📝';
            position: absolute;
            top: -15px;
            left: 30px;
            background: var(--cosmic-purple);
            padding: 0 15px;
            font-size: 1.5rem;
        }

        .creator-section {
            background: linear-gradient(135deg, rgba(28, 37, 65, 0.8), rgba(26, 11, 46, 0.8));
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 30px;
            border: 1px solid rgba(157, 78, 221, 0.3);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.4);
            width: 400px;
        }

        .creator-header {
            display: flex;
            align-items: center;
            gap: 20px;
            margin-bottom: 25px;
            padding-bottom: 25px;
            border-bottom: 1px solid rgba(157, 78, 221, 0.2);
        }

        .creator-avatar {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, var(--neon-purple), var(--neon-blue));
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Orbitron', sans-serif;
            font-size: 2rem;
            font-weight: bold;
            color: white;
            box-shadow: 0 0 30px rgba(157, 78, 221, 0.5);
            border: 2px solid var(--neon-cyan);
            position: relative;
            overflow: hidden;
        }

        .creator-avatar::after {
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
            transform: rotate(45deg);
        }

        .creator-info h3 {
            font-family: 'Orbitron', sans-serif;
            font-size: 1.5rem;
            margin-bottom: 5px;
            background: linear-gradient(135deg, var(--neon-cyan), var(--neon-purple));
            background-clip: text;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .creator-stats {
            font-size: 0.9rem;
            color: var(--moon-gray);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .action-panel {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
            margin-top: 20px;
        }

        .action-btn {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            padding: 15px;
            background: rgba(28, 37, 65, 0.6);
            border: 1px solid rgba(157, 78, 221, 0.3);
            border-radius: 12px;
            color: var(--star-white);
            font-family: 'Orbitron', sans-serif;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 0.9rem;
            position: relative;
            overflow: hidden;
        }

        .action-btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(157, 78, 221, 0.2), transparent);
            transition: 0.5s;
        }

        .action-btn:hover::before {
            left: 100%;
        }

        .action-btn:hover {
            border-color: var(--neon-cyan);
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(76, 201, 240, 0.2);
        }

        .action-btn.like:hover { background: rgba(56, 176, 0, 0.1); border-color: var(--neon-green); }
        .action-btn.share:hover { background: rgba(247, 37, 133, 0.1); border-color: var(--neon-pink); }
        .action-btn.subscribe:hover { background: rgba(67, 97, 238, 0.1); border-color: var(--neon-blue); }

        .tags-container {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 25px;
        }

        .tag {
            padding: 8px 18px;
            background: rgba(157, 78, 221, 0.1);
            border: 1px solid rgba(157, 78, 221, 0.3);
            border-radius: 25px;
            font-size: 0.85rem;
            color: var(--neon-cyan);
            font-family: 'Orbitron', sans-serif;
            font-weight: 500;
            transition: all 0.3s ease;
            cursor: pointer;
            position: relative;
            overflow: hidden;
        }

        .tag:hover {
            background: rgba(157, 78, 221, 0.2);
            border-color: var(--neon-cyan);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(76, 201, 240, 0.2);
            padding-right: 30px;
        }

        .tag:hover::after {
            content: '→';
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
        }

        /* Scanline Effect */
        .scanline {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 2px;
            background: linear-gradient(90deg, transparent, var(--neon-cyan), transparent);
            box-shadow: 0 0 20px var(--neon-cyan);
            animation: scanline 4s linear infinite;
            pointer-events: none;
            z-index: 1000;
        }

        @media (max-width: 1200px) {
            .video-meta {
                grid-template-columns: 1fr;
            }
            
            .creator-section {
                width: 100%;
            }
            
            .video-js {
                height: 500px !important;
            }
            
            .video-title {
                font-size: 2.5rem;
            }
        }

        @media (max-width: 768px) {
            .container {
                padding: 15px;
            }
            
            .video-js {
                height: 300px !important;
            }
            
            .video-title {
                font-size: 2rem;
            }
            
            .stat-item {
                padding: 8px 16px;
            }
            
            .video-content,
            .creator-section {
                padding: 20px;
            }
            
            .action-panel {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <!-- Scanline Effect -->
    <div class="scanline"></div>

    <!-- Stars Background -->
    <div id="stars"></div>

    <div class="container">
        <!-- Video Player -->
        <div class="video-hero">
            <video 
                id="my-video" 
                class="video-js vjs-default-skin vjs-big-play-centered"
                controls 
                preload="auto"
                poster="{{ $video->thumbnail_url }}"
                data-setup='{}'
            >
                <source src="{{ $video->video_url }}" type="video/mp4" />
                <p class="vjs-no-js">
                    To view this video please enable JavaScript, and consider upgrading to a
                    web browser that <a href="https://videojs.com/html5-video-support/" target="_blank">supports HTML5 video</a>
                </p>
            </video>
        </div>

        <!-- Video Content & Creator Sidebar -->
        <div class="video-meta">
            <!-- Main Content -->
            <div class="video-content">
                <h1 class="video-title">{{ $video->title }}</h1>
                
                <div class="video-stats">
                    <div class="stat-item">
                        <span class="stat-icon">👁️</span>
                        <span class="stat-text">{{ number_format($video->views_count) }} VIEWS</span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-icon">📅</span>
                        <span class="stat-text">{{ $video->published_at->format('M d, Y') }}</span>
                    </div>
                    @if($video->duration)
                    <div class="stat-item">
                        <span class="stat-icon">⏱️</span>
                        <span class="stat-text">{{ gmdate('H:i:s', $video->duration) }}</span>
                    </div>
                    @endif
                </div>

                <!-- Tags -->
                @if($video->tags)
                <div class="tags-container">
                    @foreach(json_decode($video->tags) as $tag)
                    <span class="tag">{{ trim($tag) }}</span>
                    @endforeach
                </div>
                @endif

                <!-- Description -->
                <div class="video-description">
                    <p>{{ $video->description }}</p>
                </div>
            </div>

            <!-- Creator Sidebar -->
            <div class="creator-section">
                <div class="creator-header">
                    <div class="creator-avatar">
                        {{ substr($video->user->name, 0, 1) }}
                    </div>
                    <div class="creator-info">
                        <h3>{{ $video->user->channel_name ?? $video->user->name }}</h3>
                        <div class="creator-stats">
                            <span>⭐ {{ number_format($video->user->subscriber_count) }} SUBSCRIBERS</span>
                            <span>🎬 {{ number_format($video->user->videos_count) }} VIDEOS</span>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="action-panel">
                    <button class="action-btn like" onclick="toggleLike()">
                        <span>⚡</span> LIKE <span id="like-count">{{ $video->likes_count }}</span>
                    </button>
                    <button class="action-btn share" onclick="shareVideo()">
                        <span>🚀</span> SHARE
                    </button>
                    @auth
                    @if(auth()->id() !== $video->user_id)
                    <button class="action-btn subscribe" onclick="toggleSubscribe()" id="subscribe-btn">
                        <span>🎯</span> <span id="subscribe-text">SUBSCRIBE</span>
                    </button>
                    @endif
                    @endauth
                    <button class="action-btn" onclick="addToPlaylist()">
                        <span>➕</span> PLAYLIST
                    </button>
                </div>

                <!-- Creator Bio -->
                <div style="margin-top: 25px; padding-top: 25px; border-top: 1px solid rgba(157, 78, 221, 0.2);">
                    <h4 style="color: var(--neon-cyan); margin-bottom: 10px; font-family: 'Orbitron', sans-serif;">ABOUT CREATOR</h4>
                    <p style="color: var(--moon-gray); line-height: 1.6; font-size: 0.9rem;">
                        {{ $video->user->bio ?? 'Passionate content creator sharing amazing videos with the community.' }}
                    </p>
                </div>
            </div>
        </div>
    </div>

    <script src="https://vjs.zencdn.net/8.0.4/video.min.js"></script>
    <script>
        // Create stars
        function createStars() {
            const starsContainer = document.getElementById('stars');
            for (let i = 0; i < 100; i++) {
                const star = document.createElement('div');
                star.className = 'star';
                star.style.width = `${Math.random() * 3 + 1}px`;
                star.style.height = star.style.width;
                star.style.left = `${Math.random() * 100}vw`;
                star.style.top = `${Math.random() * 100}vh`;
                star.style.animationDelay = `${Math.random() * 3}s`;
                star.style.animationDuration = `${Math.random() * 2 + 1}s`;
                starsContainer.appendChild(star);
            }
        }

        // Initialize stars
        createStars();

        // Initialize video player
        const player = videojs('my-video');
        
        // Add keyboard shortcuts
        document.addEventListener('keydown', (e) => {
            if (e.target.tagName === 'INPUT' || e.target.tagName === 'TEXTAREA') return;
            
            switch(e.key) {
                case ' ':
                case 'k':
                    e.preventDefault();
                    if (player.paused()) player.play();
                    else player.pause();
                    break;
                case 'f':
                    if (player.isFullscreen()) player.exitFullscreen();
                    else player.requestFullscreen();
                    break;
                case 'm':
                    player.muted(!player.muted());
                    break;
                case 'ArrowRight':
                    player.currentTime(player.currentTime() + 10);
                    break;
                case 'ArrowLeft':
                    player.currentTime(player.currentTime() - 10);
                    break;
            }
        });

        // Watch time tracking
        let watchStart = Date.now();
        let totalWatchTime = 0;
        
        player.on('pause', () => {
            totalWatchTime += Math.floor((Date.now() - watchStart) / 1000);
            console.log('Total watch time:', totalWatchTime, 'seconds');
        });
        
        player.on('play', () => {
            watchStart = Date.now();
        });

        // Like functionality with visual feedback
        async function toggleLike() {
            const btn = document.querySelector('.action-btn.like');
            btn.style.animation = 'none';
            void btn.offsetWidth; // Trigger reflow
            btn.style.animation = 'glowPulse 0.5s ease';
            
            const response = await fetch(`/videos/{{ $video->id }}/like`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            });
            
            const data = await response.json();
            const likeCount = document.getElementById('like-count');
            
            // Animate number change
            likeCount.style.transform = 'scale(1.5)';
            likeCount.style.color = data.liked ? 'var(--neon-green)' : 'var(--star-white)';
            setTimeout(() => {
                likeCount.textContent = data.likes_count;
                likeCount.style.transform = 'scale(1)';
            }, 300);
            
            // Update button state
            if (data.liked) {
                btn.style.borderColor = 'var(--neon-green)';
                btn.style.boxShadow = '0 0 20px var(--neon-green)';
                btn.innerHTML = '<span>⚡</span> LIKED <span id="like-count">' + data.likes_count + '</span>';
            } else {
                btn.style.borderColor = 'rgba(157, 78, 221, 0.3)';
                btn.style.boxShadow = 'none';
                btn.innerHTML = '<span>⚡</span> LIKE <span id="like-count">' + data.likes_count + '</span>';
            }
        }

        // Subscribe functionality
        async function toggleSubscribe() {
            const btn = document.getElementById('subscribe-btn');
            const text = document.getElementById('subscribe-text');
            
            btn.style.animation = 'none';
            void btn.offsetWidth;
            btn.style.animation = 'glowPulse 0.5s ease';
            
            const response = await fetch(`/creators/{{ $video->user_id }}/subscribe`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            });
            
            const data = await response.json();
            
            if (data.subscribed) {
                btn.style.borderColor = 'var(--neon-blue)';
                btn.style.boxShadow = '0 0 20px var(--neon-blue)';
                text.textContent = 'SUBSCRIBED';
                btn.innerHTML = '<span>🎯</span> <span id="subscribe-text">SUBSCRIBED</span>';
            } else {
                btn.style.borderColor = 'rgba(157, 78, 221, 0.3)';
                btn.style.boxShadow = 'none';
                text.textContent = 'SUBSCRIBE';
                btn.innerHTML = '<span>🎯</span> <span id="subscribe-text">SUBSCRIBE</span>';
            }
        }

        // Share functionality
        async function shareVideo() {
            const btn = document.querySelector('.action-btn.share');
            btn.style.animation = 'none';
            void btn.offsetWidth;
            btn.style.animation = 'glowPulse 0.5s ease';
            
            if (navigator.share) {
                try {
                    await navigator.share({
                        title: '{{ $video->title }}',
                        text: '🚀 Check out this epic video on JereCast!',
                        url: window.location.href
                    });
                } catch (err) {
                    console.log('Share cancelled:', err);
                }
            } else {
                // Fallback
                navigator.clipboard.writeText(window.location.href);
                btn.innerHTML = '<span>✅</span> COPIED!';
                setTimeout(() => {
                    btn.innerHTML = '<span>🚀</span> SHARE';
                }, 2000);
            }
        }

        // Playlist function
        function addToPlaylist() {
            const btn = document.querySelector('.action-btn:nth-child(4)');
            btn.style.animation = 'none';
            void btn.offsetWidth;
            btn.style.animation = 'glowPulse 0.5s ease';
            
            btn.innerHTML = '<span>✅</span> ADDED!';
            setTimeout(() => {
                btn.innerHTML = '<span>➕</span> PLAYLIST';
            }, 2000);
        }

        // Interactive hover effects
        document.addEventListener('DOMContentLoaded', function() {
            const interactiveElements = document.querySelectorAll('.stat-item, .tag, .action-btn');
            
            interactiveElements.forEach(el => {
                el.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateY(-3px) scale(1.02)';
                });
                
                el.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateY(0) scale(1)';
                });
            });

            // Auto-play preview on hover for desktop
            const videoContainer = document.querySelector('.video-hero');
            videoContainer.addEventListener('mouseenter', () => {
                if (window.innerWidth > 768 && player.paused()) {
                    player.play();
                    setTimeout(() => player.pause(), 3000);
                }
            });
        });
    </script>
</body>
</html>