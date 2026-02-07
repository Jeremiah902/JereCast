{{-- This is the Like button component --}}
<div class="like-section" data-video-id="{{ $video->id }}">
    @if(auth()->check())
        <button class="btn like-btn {{ $video->isLikedBy(auth()->user()) ? 'liked' : '' }}"
                id="likeButton"
                onclick="toggleLike({{ $video->id }})"
                title="{{ $video->isLikedBy(auth()->user()) ? 'Unlike this video' : 'Like this video' }}">
            <i class="fas fa-thumbs-up"></i>
            <span id="likeText">{{ $video->isLikedBy(auth()->user()) ? 'Liked' : 'Like' }}</span>
            <span id="likeCountBtn">{{ $video->likes_count }}</span>
        </button>

        <script>
        function toggleLike(videoId) {
            const likeBtn = document.getElementById('likeButton');
            const likeText = document.getElementById('likeText');
            const likeCount = document.getElementById('likeCountBtn');

            // Show loading
            const originalHTML = likeBtn.innerHTML;
            likeBtn.innerHTML = '<div class="loading"></div>';
            likeBtn.disabled = true;

            fetch(`/video/${videoId}/like/toggle`, {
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
                    if (data.liked) {
                        likeBtn.classList.add('liked');
                        likeText.textContent = 'Liked';
                        likeBtn.title = 'Unlike this video';
                    } else {
                        likeBtn.classList.remove('liked');
                        likeText.textContent = 'Like';
                        likeBtn.title = 'Like this video';
                    }

                    // Update like count
                    likeCount.textContent = data.likes_count;

                    // Show notification
                    showToast(data.message, 'success');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showToast('An error occurred. Please try again.', 'error');
            })
            .finally(() => {
                likeBtn.disabled = false;
                likeBtn.innerHTML = originalHTML;
            });
        }

        // Toast notification function
        function showToast(message, type = 'info') {
            // Create toast element if it doesn't exist
            let toast = document.getElementById('toast');
            if (!toast) {
                toast = document.createElement('div');
                toast.id = 'toast';
                toast.style.cssText = `
                    position: fixed;
                    bottom: 20px;
                    right: 20px;
                    background: #065fd4;
                    color: white;
                    padding: 12px 20px;
                    border-radius: 8px;
                    display: none;
                    z-index: 1000;
                `;
                document.body.appendChild(toast);
            }

            toast.textContent = message;
            toast.style.display = 'block';
            toast.style.background = type === 'success' ? '#065fd4' : type === 'error' ? '#cc0000' : '#065fd4';

            setTimeout(() => {
                toast.style.display = 'none';
            }, 3000);
        }
        </script>

        <style>
        .like-btn {
            display: flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s;
        }
        .like-btn:hover {
            transform: translateY(-2px);
        }
        .like-btn.liked {
            background: #065fd4 !important;
            color: white;
        }
        .loading {
            display: inline-block;
            width: 16px;
            height: 16px;
            border: 2px solid #f3f3f3;
            border-top: 2px solid #3498db;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        </style>
    @else
        {{-- Show for guests (not logged in) --}}
        <button class="btn" onclick="window.location.href='{{ route('login') }}'">
            <i class="fas fa-thumbs-up"></i>
            <span>Like</span>
            <span>{{ $video->likes_count }}</span>
        </button>
    @endif
</div>
