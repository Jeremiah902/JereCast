{{-- This is the Subscribe button component --}}
@php
    $isSubscribed = auth()->check() ? auth()->user()->isSubscribedTo($channel) : false;
@endphp

<div class="subscribe-section" data-channel-id="{{ $channel->id }}">
    @if(auth()->check())
        <button class="btn subscribe-btn {{ $isSubscribed ? 'btn-secondary' : 'btn-danger' }}"
                onclick="toggleSubscribe({{ $channel->id }})">
            <i class="fas fa-bell"></i>
            {{ $isSubscribed ? 'Subscribed' : 'Subscribe' }}
            <span class="subscriber-count">{{ $channel->subscribers_count }}</span>
        </button>
        
        <script>
        function toggleSubscribe(channelId) {
            const btn = document.querySelector(`[data-channel-id="${channelId}"] .subscribe-btn`);

            // Show loading
            const originalHTML = btn.innerHTML;
            btn.innerHTML = '<div class="loading"></div>';
            btn.disabled = true;

            fetch(`/creators/${channelId}/subscribe`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    const count = document.querySelector(`[data-channel-id="${channelId}"] .subscriber-count`);

                    if (data.subscribed) {
                        btn.classList.remove('btn-danger');
                        btn.classList.add('btn-secondary');
                        btn.innerHTML = `<i class="fas fa-bell"></i> Subscribed <span class="subscriber-count">${data.subscribers_count}</span>`;
                    } else {
                        btn.classList.remove('btn-secondary');
                        btn.classList.add('btn-danger');
                        btn.innerHTML = `<i class="fas fa-bell"></i> Subscribe <span class="subscriber-count">${data.subscribers_count}</span>`;
                    }

                    count.textContent = data.subscribers_count;
                    showToast(data.message, 'success');
                } else {
                    showToast(data.message || 'An error occurred', 'error');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showToast('An error occurred. Please try again.', 'error');
            })
            .finally(() => {
                btn.disabled = false;
                btn.innerHTML = originalHTML;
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
        .subscribe-btn {
            display: flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s;
        }
        .subscribe-btn:hover {
            transform: translateY(-2px);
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
        <a href="{{ route('login') }}" class="btn btn-danger">
            <i class="fas fa-bell"></i>
            Subscribe
            <span class="subscriber-count">{{ $channel->subscribers_count }}</span>
        </a>
    @endif
</div>