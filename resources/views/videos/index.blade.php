<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Browse Videos - JereCast</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Updated Cosmic Color Scheme to match previous files */
        :root {
            --space-black: #0a0e17;
            --deep-space: #13182d;
            --nebula-purple: #7b2cbf;
            --cosmic-blue: #4361ee;
            --quantum-teal: #06d6a0;
            --starlight-yellow: #ffd166;
            --nova-pink: #ef476f;
            --glass-bg: rgba(255, 255, 255, 0.05);
            --glass-border: rgba(255, 255, 255, 0.1);
            --glow-purple: 0 0 15px rgba(123, 44, 191, 0.5);
            --glow-blue: 0 0 15px rgba(67, 97, 238, 0.5);
            --text-primary: #FFFFFF;
            --text-secondary: #B3B3B3;
            --text-muted: #666666;
            --shadow-heavy: 0 20px 50px rgba(0, 0, 0, 0.6);
            --shadow-medium: 0 10px 30px rgba(0, 0, 0, 0.4);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, var(--space-black) 0%, var(--deep-space) 100%);
            color: var(--text-primary);
            line-height: 1.6;
            min-height: 100vh;
            padding: 20px;
            position: relative;
            overflow-x: hidden;
        }

        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: 
                radial-gradient(circle at 20% 30%, rgba(123, 44, 191, 0.1) 0%, transparent 50%),
                radial-gradient(circle at 80% 70%, rgba(67, 97, 238, 0.1) 0%, transparent 50%);
            z-index: -1;
        }

        .container {
            max-width: 1400px;
            margin: 0 auto;
        }

        /* Header */
        .header {
            text-align: center;
            margin-bottom: 50px;
            padding: 40px 0;
            position: relative;
        }

        .header::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 100px;
            height: 4px;
            background: linear-gradient(90deg, var(--cosmic-blue), var(--nebula-purple));
            border-radius: 2px;
        }

        .header h1 {
            font-size: 3.5rem;
            font-weight: 900;
            margin-bottom: 15px;
            letter-spacing: -0.5px;
            background: linear-gradient(45deg, #fff, var(--quantum-teal));
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        .header p {
            font-size: 1.2rem;
            color: var(--text-secondary);
            max-width: 500px;
            margin: 0 auto;
        }

        /* Search Bar */
        .search-bar {
            display: flex;
            justify-content: center;
            margin-bottom: 40px;
        }

        .search-bar form {
            display: flex;
            background: rgba(19, 24, 45, 0.7);
            border-radius: 50px;
            overflow: hidden;
            border: 1px solid var(--glass-border);
            transition: all 0.3s ease;
            max-width: 600px;
            width: 100%;
            backdrop-filter: blur(10px);
        }

        .search-bar form:focus-within {
            border-color: var(--cosmic-blue);
            box-shadow: var(--glow-blue);
        }

        .search-bar input {
            flex: 1;
            padding: 18px 25px;
            background: transparent;
            border: none;
            color: var(--text-primary);
            font-size: 1rem;
            outline: none;
        }

        .search-bar input::placeholder {
            color: var(--text-muted);
        }

        .search-bar button {
            padding: 0 35px;
            background: linear-gradient(135deg, var(--cosmic-blue), var(--nebula-purple));
            color: white;
            border: none;
            font-weight: 600;
            font-size: 1rem;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .search-bar button:hover {
            background: linear-gradient(135deg, var(--nebula-purple), var(--cosmic-blue));
            padding-right: 40px;
            box-shadow: var(--glow-purple);
        }

        /* Categories */
        .categories {
            display: flex;
            gap: 15px;
            justify-content: center;
            flex-wrap: wrap;
            margin-bottom: 50px;
        }

        .category-tag {
            padding: 12px 28px;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 25px;
            text-decoration: none;
            color: var(--text-secondary);
            font-weight: 600;
            font-size: 0.95rem;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            border: 1px solid var(--glass-border);
            position: relative;
            overflow: hidden;
            backdrop-filter: blur(10px);
        }

        .category-tag::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.1), transparent);
            transition: left 0.5s ease;
        }

        .category-tag:hover::before {
            left: 100%;
        }

        .category-tag:hover {
            background: linear-gradient(135deg, var(--cosmic-blue), var(--nebula-purple));
            color: white;
            transform: translateY(-3px);
            box-shadow: var(--glow-blue);
            border-color: transparent;
        }

        /* Video Grid */
        .video-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 30px;
            margin-bottom: 50px;
        }

        /* Video Card */
        .video-card {
            background: rgba(19, 24, 45, 0.7);
            border-radius: 20px;
            overflow: hidden;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            opacity: 0;
            animation: fadeIn 0.6s ease forwards;
            border: 1px solid var(--glass-border);
            backdrop-filter: blur(10px);
        }

        @keyframes fadeIn {
            to {
                opacity: 1;
            }
        }

        .video-card:hover {
            transform: translateY(-10px);
            box-shadow: var(--shadow-heavy);
            border-color: var(--cosmic-blue);
        }

        .video-thumbnail {
            position: relative;
            height: 200px;
            overflow: hidden;
            background: linear-gradient(45deg, var(--deep-space), var(--space-black));
        }

        .video-thumbnail img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        .video-card:hover .video-thumbnail img {
            transform: scale(1.1);
        }

        .video-thumbnail::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(to bottom, transparent 60%, rgba(10, 14, 23, 0.9));
        }

        .play-overlay {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 60px;
            height: 60px;
            background: rgba(67, 97, 238, 0.9);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.5rem;
            opacity: 0;
            transition: all 0.3s ease;
            z-index: 2;
            border: 2px solid rgba(255, 255, 255, 0.3);
        }

        .video-card:hover .play-overlay {
            opacity: 1;
            transform: translate(-50%, -50%) scale(1.1);
        }

        .video-info {
            padding: 25px;
        }

        .video-title {
            font-weight: 700;
            font-size: 1.3rem;
            margin-bottom: 15px;
            line-height: 1.4;
            color: var(--text-primary);
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .video-meta {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
            padding-bottom: 15px;
            border-bottom: 1px solid var(--glass-border);
        }

        .video-creator {
            color: var(--text-secondary);
            font-size: 0.95rem;
        }

        .video-creator a {
            color: var(--text-secondary);
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .video-creator a:hover {
            color: var(--text-primary);
        }

        .status-badge {
            padding: 6px 15px;
            border-radius: 15px;
            font-size: 0.8rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .status-pending {
            background: rgba(255, 209, 102, 0.15);
            color: var(--starlight-yellow);
            border: 1px solid rgba(255, 209, 102, 0.3);
        }

        .status-rejected {
            background: rgba(239, 71, 111, 0.15);
            color: var(--nova-pink);
            border: 1px solid rgba(239, 71, 111, 0.3);
        }

        .video-stats {
            display: flex;
            gap: 25px;
            color: var(--text-secondary);
            font-size: 0.95rem;
            margin-bottom: 20px;
        }

        .video-stats i {
            margin-right: 8px;
            color: var(--quantum-teal);
        }

        /* Action Buttons */
        .video-actions {
            display: flex;
            gap: 12px;
            margin-top: 20px;
        }

        .like-btn, .subscribe-btn, .watch-link {
            padding: 12px 20px;
            border: none;
            border-radius: 10px;
            font-weight: 600;
            font-size: 0.9rem;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            text-decoration: none;
            flex: 1;
            min-width: 110px;
        }

        .like-btn {
            background: rgba(67, 97, 238, 0.15);
            color: var(--cosmic-blue);
            border: 1px solid rgba(67, 97, 238, 0.3);
        }

        .like-btn:hover {
            background: rgba(67, 97, 238, 0.25);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(67, 97, 238, 0.2);
        }

        .like-btn.liked {
            background: var(--cosmic-blue);
            color: white;
            border-color: var(--cosmic-blue);
        }

        .subscribe-btn {
            background: rgba(123, 44, 191, 0.15);
            color: var(--nebula-purple);
            border: 1px solid rgba(123, 44, 191, 0.3);
        }

        .subscribe-btn:hover {
            background: rgba(123, 44, 191, 0.25);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(123, 44, 191, 0.2);
        }

        .subscribe-btn.subscribed {
            background: var(--nebula-purple);
            color: white;
            border-color: var(--nebula-purple);
        }

        .watch-link {
            background: linear-gradient(135deg, var(--cosmic-blue), var(--nebula-purple));
            color: white;
            border: 1px solid var(--cosmic-blue);
        }

        .watch-link:hover {
            background: linear-gradient(135deg, var(--nebula-purple), var(--cosmic-blue));
            transform: translateY(-2px);
            box-shadow: var(--glow-blue);
        }

        /* Pagination */
        .pagination {
            margin-top: 60px;
            text-align: center;
        }

        .pagination-links {
            display: inline-flex;
            gap: 10px;
            background: rgba(19, 24, 45, 0.7);
            padding: 15px;
            border-radius: 15px;
            border: 1px solid var(--glass-border);
            backdrop-filter: blur(10px);
        }

        .pagination a, .pagination span {
            padding: 10px 18px;
            background: rgba(255, 255, 255, 0.05);
            color: var(--text-secondary);
            border-radius: 10px;
            font-weight: 600;
            transition: all 0.3s ease;
            text-decoration: none;
            border: 1px solid var(--glass-border);
        }

        .pagination a:hover {
            background: linear-gradient(135deg, var(--cosmic-blue), var(--nebula-purple));
            color: white;
            transform: translateY(-2px);
            border-color: transparent;
            box-shadow: var(--glow-blue);
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 80px 40px;
            background: rgba(19, 24, 45, 0.7);
            border-radius: 25px;
            border: 2px solid var(--glass-border);
            margin: 40px 0;
            transition: all 0.3s ease;
            backdrop-filter: blur(10px);
        }

        .empty-state:hover {
            border-color: var(--cosmic-blue);
            transform: translateY(-5px);
            box-shadow: var(--shadow-heavy);
        }

        .empty-state h3 {
            font-size: 2.2rem;
            margin-bottom: 20px;
            color: var(--text-primary);
            font-weight: 700;
        }

        .empty-state p {
            color: var(--text-secondary);
            font-size: 1.1rem;
            margin-bottom: 30px;
            max-width: 500px;
            margin-left: auto;
            margin-right: auto;
        }

        /* Loading Animation */
        .loading {
            display: inline-block;
            width: 20px;
            height: 20px;
            border: 3px solid rgba(255, 255, 255, 0.1);
            border-top: 3px solid var(--cosmic-blue);
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        /* Card Animation Delays */
        .video-card:nth-child(1) { animation-delay: 0.1s; }
        .video-card:nth-child(2) { animation-delay: 0.2s; }
        .video-card:nth-child(3) { animation-delay: 0.3s; }
        .video-card:nth-child(4) { animation-delay: 0.4s; }
        .video-card:nth-child(5) { animation-delay: 0.5s; }
        .video-card:nth-child(6) { animation-delay: 0.6s; }

        /* Responsive Design */
        @media (max-width: 1200px) {
            .video-grid {
                grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
            }
        }

        @media (max-width: 768px) {
            .header h1 {
                font-size: 2.8rem;
            }
            
            .search-bar form {
                flex-direction: column;
                border-radius: 20px;
                overflow: hidden;
            }
            
            .search-bar input {
                padding: 20px;
            }
            
            .search-bar button {
                width: 100%;
                padding: 20px;
                justify-content: center;
            }
            
            .video-grid {
                grid-template-columns: 1fr;
            }
            
            .video-actions {
                flex-direction: column;
            }
            
            .like-btn, .subscribe-btn, .watch-link {
                min-width: 100%;
                padding: 15px;
            }
        }

        @media (max-width: 480px) {
            .header h1 {
                font-size: 2.2rem;
            }
            
            .header p {
                font-size: 1rem;
            }
            
            .categories {
                justify-content: flex-start;
                overflow-x: auto;
                padding-bottom: 10px;
                -webkit-overflow-scrolling: touch;
            }
            
            .category-tag {
                white-space: nowrap;
            }
            
            .video-thumbnail {
                height: 180px;
            }
            
            .empty-state {
                padding: 50px 20px;
            }
            
            .empty-state h3 {
                font-size: 1.8rem;
            }
        }

        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 10px;
        }

        ::-webkit-scrollbar-track {
            background: var(--deep-space);
            border-radius: 5px;
        }

        ::-webkit-scrollbar-thumb {
            background: linear-gradient(var(--cosmic-blue), var(--nebula-purple));
            border-radius: 5px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: linear-gradient(var(--nebula-purple), var(--cosmic-blue));
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <div class="header">
            <h1>Browse Videos</h1>
            <p>Discover premium content from creators worldwide</p>
        </div>

        <!-- Search Bar -->
        <div class="search-bar">
            <form action="{{ route('videos.index') }}" method="GET">
                <input type="text" name="search" placeholder="Search videos, creators, or categories..." value="{{ request('search') }}">
                <button type="submit">
                    <i class="fas fa-search"></i>
                    <span>Search</span>
                </button>
            </form>
        </div>

        <!-- Categories -->
        <div class="categories">
            <a href="{{ route('videos.index') }}" class="category-tag">All Videos</a>
            @foreach($categories as $category)
                <a href="{{ route('videos.category', $category->slug) }}" class="category-tag">
                    <i class="{{ $category->icon }}"></i>
                    {{ $category->name }}
                </a>
            @endforeach
        </div>

        @if($videos->count() > 0)
            <!-- Video Grid -->
            <div class="video-grid">
                @foreach($videos as $video)
                    <div class="video-card" data-video-id="{{ $video->id }}">
                        <a href="{{ route('videos.watch', $video->slug) }}" class="video-thumbnail">
                            @if($video->thumbnail_path)
                                <img src="{{ asset('storage/' . $video->thumbnail_path) }}" alt="{{ $video->title }}">
                            @else
                                <div style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); font-size: 48px; color: var(--text-primary);">🎬</div>
                            @endif
                            <div class="play-overlay">
                                <i class="fas fa-play"></i>
                            </div>
                        </a>
                        <div class="video-info">
                            <div class="video-title">{{ $video->title }}</div>
                            
                            <div class="video-meta">
                                <div class="video-creator">
                                    <a href="{{ route('channel.show', $video->user_id) }}">
                                        <i class="fas fa-user-circle"></i>
                                        {{ $video->user->name }}
                                    </a>
                                </div>
                                @if($video->status === 'pending')
                                    <span class="status-badge status-pending">Pending</span>
                                @elseif($video->status === 'rejected')
                                    <span class="status-badge status-rejected">Rejected</span>
                                @endif
                            </div>
                            
                            <div class="video-stats">
                                <span>
                                    <i class="fas fa-eye"></i>
                                    {{ number_format($video->views_count) }} views
                                </span>
                                <span>
                                    <i class="fas fa-heart"></i>
                                    <span class="like-count">{{ $video->likes_count }}</span> likes
                                </span>
                            </div>
                            
                            <!-- Action Buttons -->
                            <div class="video-actions">
                                @auth
                                    <button class="like-btn {{ isset($video->is_liked) && $video->is_liked ? 'liked' : '' }}" 
                                            data-video-id="{{ $video->id }}"
                                            onclick="toggleLike({{ $video->id }})"
                                            title="{{ (isset($video->is_liked) && $video->is_liked) ? 'Unlike this video' : 'Like this video' }}">
                                        <i class="fas fa-thumbs-up"></i>
                                        <span>{{ (isset($video->is_liked) && $video->is_liked) ? 'Liked' : 'Like' }}</span>
                                    </button>
                                @else
                                    <a href="{{ route('login') }}" class="like-btn" style="text-decoration: none;">
                                        <i class="fas fa-thumbs-up"></i>
                                        <span>Like</span>
                                    </a>
                                @endauth
                                
                                @auth
                                    @if($video->user_id != auth()->id())
                                        <button class="subscribe-btn {{ isset($video->is_subscribed) && $video->is_subscribed ? 'subscribed' : '' }}"
                                                data-channel-id="{{ $video->user_id }}"
                                                onclick="toggleSubscribe({{ $video->user_id }})"
                                                title="{{ (isset($video->is_subscribed) && $video->is_subscribed) ? 'Unsubscribe from channel' : 'Subscribe to channel' }}">
                                            <i class="fas fa-bell"></i>
                                            <span>{{ (isset($video->is_subscribed) && $video->is_subscribed) ? 'Subscribed' : 'Subscribe' }}</span>
                                        </button>
                                    @endif
                                @else
                                    <a href="{{ route('login') }}" class="subscribe-btn" style="text-decoration: none;">
                                        <i class="fas fa-bell"></i>
                                        <span>Subscribe</span>
                                    </a>
                                @endauth
                                
                                <a href="{{ route('videos.watch', $video->slug) }}" class="watch-link">
                                    <i class="fas fa-play-circle"></i>
                                    <span>Watch</span>
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="pagination">
                {{ $videos->links() }}
            </div>
        @else
            <!-- Empty State -->
            <div class="empty-state">
                <div style="font-size: 4rem; margin-bottom: 20px; color: var(--cosmic-blue); opacity: 0.8;">
                    <i class="fas fa-film"></i>
                </div>
                <h3>No Videos Found</h3>
                <p>
                    @if(request('search') || request('category'))
                        Try adjusting your search or explore different categories
                    @else
                        Be the first to share exceptional content with our community
                    @endif
                </p>
                @auth
                    <a href="{{ route('creator.videos.create') }}" class="watch-link" style="max-width: 250px; margin: 0 auto;">
                        <i class="fas fa-cloud-upload-alt"></i>
                        <span>Upload Video</span>
                    </a>
                @endauth
            </div>
        @endif
    </div>

    <!-- JavaScript -->
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        // Initialize card animations
        const cards = document.querySelectorAll('.video-card');
        cards.forEach((card, index) => {
            card.style.animationDelay = `${index * 0.1}s`;
        });
        
        // Hover effect for cards
        cards.forEach(card => {
            card.addEventListener('mouseenter', () => {
                card.style.zIndex = '10';
            });
            
            card.addEventListener('mouseleave', () => {
                card.style.zIndex = '1';
            });
        });
    });

    function toggleLike(videoId) {
        const card = document.querySelector(`[data-video-id="${videoId}"]`);
        if (!card) return;

        const btn = card.querySelector('.like-btn');
        const countEl = card.querySelector('.like-count');
        
        // Show loading
        const originalHTML = btn.innerHTML;
        btn.innerHTML = '<div class="loading"></div>';
        btn.disabled = true;
        
        // Simulate API call
        setTimeout(() => {
            const isLiked = btn.classList.contains('liked');
            let count = parseInt(countEl.textContent) || 0;
            
            if (isLiked) {
                btn.classList.remove('liked');
                btn.innerHTML = '<i class="fas fa-thumbs-up"></i> <span>Like</span>';
                btn.title = 'Like this video';
                countEl.textContent = count - 1;
                showNotification('Like removed', 'info');
            } else {
                btn.classList.add('liked');
                btn.innerHTML = '<i class="fas fa-heart"></i> <span>Liked</span>';
                btn.title = 'Unlike this video';
                countEl.textContent = count + 1;
                showNotification('Video liked!', 'success');
                
                // Add like animation
                btn.style.transform = 'scale(0.95)';
                setTimeout(() => {
                    btn.style.transform = 'scale(1)';
                }, 150);
            }
            
            btn.disabled = false;
        }, 800);
    }
    
    function toggleSubscribe(channelId) {
        const btn = document.querySelector(`[data-channel-id="${channelId}"]`);
        if (!btn) return;
        
        // Show loading
        const originalHTML = btn.innerHTML;
        btn.innerHTML = '<div class="loading"></div>';
        btn.disabled = true;
        
        // Simulate API call
        setTimeout(() => {
            const isSubscribed = btn.classList.contains('subscribed');
            
            if (isSubscribed) {
                btn.classList.remove('subscribed');
                btn.innerHTML = '<i class="fas fa-bell"></i> <span>Subscribe</span>';
                btn.title = 'Subscribe to channel';
                showNotification('Unsubscribed from channel', 'info');
            } else {
                btn.classList.add('subscribed');
                btn.innerHTML = '<i class="fas fa-bell"></i> <span>Subscribed</span>';
                btn.title = 'Unsubscribe from channel';
                showNotification('Subscribed to channel!', 'success');
                
                // Add subscribe animation
                btn.style.transform = 'scale(0.95)';
                setTimeout(() => {
                    btn.style.transform = 'scale(1)';
                }, 150);
            }
            
            btn.disabled = false;
        }, 800);
    }
    
    function showNotification(message, type) {
        // Create notification element
        const notification = document.createElement('div');
        notification.style.position = 'fixed';
        notification.style.top = '20px';
        notification.style.right = '20px';
        notification.style.background = type === 'success' ? 
            'linear-gradient(135deg, var(--cosmic-blue), var(--nebula-purple))' : 
            'rgba(255, 255, 255, 0.1)';
        notification.style.color = 'var(--text-primary)';
        notification.style.padding = '15px 25px';
        notification.style.borderRadius = '10px';
        notification.style.boxShadow = 'var(--shadow-medium)';
        notification.style.backdropFilter = 'blur(10px)';
        notification.style.border = '1px solid var(--glass-border)';
        notification.style.zIndex = '1000';
        notification.style.fontWeight = '600';
        notification.style.fontSize = '0.95rem';
        notification.style.transition = 'all 0.3s ease';
        notification.style.opacity = '0';
        notification.style.transform = 'translateX(100px)';
        notification.textContent = message;
        
        document.body.appendChild(notification);
        
        // Animate in
        setTimeout(() => {
            notification.style.opacity = '1';
            notification.style.transform = 'translateX(0)';
        }, 10);
        
        // Remove notification after 3 seconds
        setTimeout(() => {
            notification.style.opacity = '0';
            notification.style.transform = 'translateX(100px)';
            setTimeout(() => {
                if (notification.parentNode) {
                    document.body.removeChild(notification);
                }
            }, 300);
        }, 3000);
    }
    </script>
</body>
</html>