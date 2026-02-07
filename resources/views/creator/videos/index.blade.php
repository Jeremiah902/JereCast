<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Videos - JereCast</title>
    <style>
        :root {
            --primary: #E50914;
            --primary-dark: #B00710;
            --dark-bg: #141414;
            --dark-card: #1F1F1F;
            --darker-card: #181818;
            --text-primary: #FFFFFF;
            --text-secondary: #B3B3B3;
            --text-muted: #808080;
            --accent-green: #46D369;
            --accent-yellow: #FFD700;
            --accent-red: #E50914;
            --border-color: #333333;
            --shadow-color: rgba(0, 0, 0, 0.5);
        }

        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: var(--dark-bg);
            color: var(--text-primary);
            min-height: 100vh;
        }

        .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 30px;
        }

        /* Header Styles */
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 40px;
            padding-bottom: 20px;
            border-bottom: 1px solid var(--border-color);
        }

        .header h1 {
            margin: 0;
            font-size: 2.8rem;
            font-weight: 800;
            letter-spacing: -0.5px;
            position: relative;
            padding-left: 20px;
        }

        .header h1::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            bottom: 0;
            width: 4px;
            background: var(--primary);
            border-radius: 2px;
        }

        .btn {
            background: var(--primary);
            color: var(--text-primary);
            padding: 14px 32px;
            border: none;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            font-size: 1rem;
            letter-spacing: 0.5px;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
            cursor: pointer;
        }

        .btn:hover {
            background: var(--primary-dark);
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(229, 9, 20, 0.3);
        }

        .btn::after {
            content: '→';
            margin-left: 10px;
            font-weight: bold;
        }

        /* Status Tabs */
        .status-tabs {
            display: flex;
            gap: 12px;
            margin-bottom: 40px;
            padding: 20px;
            background: var(--dark-card);
            border-radius: 12px;
            border: 1px solid var(--border-color);
            box-shadow: 0 8px 25px var(--shadow-color);
        }

        .status-tab {
            padding: 14px 28px;
            background: transparent;
            border: 2px solid var(--border-color);
            border-radius: 8px;
            text-decoration: none;
            color: var(--text-secondary);
            font-weight: 600;
            font-size: 0.95rem;
            transition: all 0.3s ease;
            text-align: center;
            min-width: 120px;
        }

        .status-tab:hover {
            border-color: var(--primary);
            color: var(--text-primary);
            transform: translateY(-2px);
        }

        .status-tab.active {
            background: var(--primary);
            border-color: var(--primary);
            color: var(--text-primary);
            box-shadow: 0 4px 15px rgba(229, 9, 20, 0.2);
        }

        /* Video Grid */
        .video-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 25px;
            margin-bottom: 40px;
        }

        /* Updated Video Card Styles */
        .video-card {
            background: linear-gradient(145deg, var(--dark-card), var(--darker-card));
            border-radius: 16px;
            overflow: hidden;
            border: 1px solid var(--border-color);
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            box-shadow: 0 10px 30px var(--shadow-color);
        }

        .video-card:hover {
            transform: translateY(-8px);
            border-color: var(--primary);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.7);
        }

        .video-thumbnail {
            width: 100%;
            height: 220px;
            background: linear-gradient(45deg, #000000, var(--dark-card));
            position: relative;
            overflow: hidden;
        }

        .video-thumbnail img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.6s ease;
        }

        .video-card:hover .video-thumbnail img {
            transform: scale(1.08);
        }

        .video-thumbnail::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 100px;
            background: linear-gradient(to top, var(--darker-card), transparent);
        }

        .video-info {
            padding: 25px;
        }

        .video-title {
            font-weight: 700;
            margin: 0 0 12px 0;
            font-size: 1.3rem;
            line-height: 1.4;
            color: var(--text-primary);
            display: -webkit-box;
            -webkit-line-clamp: 2;
            line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .video-stats {
            color: var(--text-secondary);
            font-size: 0.9rem;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .video-stats::before {
            content: '👁️';
            margin-right: 5px;
        }

        .video-status {
            display: inline-flex;
            align-items: center;
            padding: 8px 20px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 700;
            margin-bottom: 20px;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            position: relative;
            overflow: hidden;
        }

        .video-status::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(255, 255, 255, 0.1);
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .video-status:hover::before {
            opacity: 1;
        }

        .status-pending {
            background: rgba(255, 215, 0, 0.15);
            color: var(--accent-yellow);
            border: 1px solid rgba(255, 215, 0, 0.3);
        }

        .status-approved {
            background: rgba(70, 211, 105, 0.15);
            color: var(--accent-green);
            border: 1px solid rgba(70, 211, 105, 0.3);
        }

        .status-rejected {
            background: rgba(229, 9, 20, 0.15);
            color: var(--accent-red);
            border: 1px solid rgba(229, 9, 20, 0.3);
        }

        .rejection-reason {
            background: rgba(229, 9, 20, 0.08);
            border-left: 3px solid var(--accent-red);
            padding: 15px;
            margin: 20px 0;
            border-radius: 8px;
            font-size: 0.9rem;
            color: var(--text-secondary);
            transition: all 0.3s ease;
        }

        .rejection-reason:hover {
            background: rgba(229, 9, 20, 0.12);
        }

        .rejection-reason strong {
            display: block;
            margin-bottom: 8px;
            color: var(--text-primary);
            font-weight: 600;
        }

        .video-actions {
            display: flex;
            gap: 10px;
            margin-top: 20px;
        }

        .action-btn {
            padding: 12px 24px;
            border: none;
            border-radius: 8px;
            text-decoration: none;
            font-size: 0.9rem;
            font-weight: 600;
            transition: all 0.3s ease;
            cursor: pointer;
            flex: 1;
            text-align: center;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            letter-spacing: 0.5px;
        }

        .action-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
        }

        .action-edit {
            background: rgba(52, 152, 219, 0.15);
            color: #3498db;
            border: 1px solid rgba(52, 152, 219, 0.3);
        }

        .action-edit:hover {
            background: rgba(52, 152, 219, 0.25);
        }

        .action-delete {
            background: rgba(231, 76, 60, 0.15);
            color: var(--accent-red);
            border: 1px solid rgba(231, 76, 60, 0.3);
        }

        .action-delete:hover {
            background: rgba(231, 76, 60, 0.25);
        }

        .action-resubmit {
            background: rgba(70, 211, 105, 0.15);
            color: var(--accent-green);
            border: 1px solid rgba(70, 211, 105, 0.3);
        }

        .action-resubmit:hover {
            background: rgba(70, 211, 105, 0.25);
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 80px 40px;
            background: var(--dark-card);
            border-radius: 20px;
            border: 2px dashed var(--border-color);
            margin: 40px 0;
            transition: all 0.3s ease;
        }

        .empty-state:hover {
            border-color: var(--primary);
            transform: translateY(-5px);
            box-shadow: 0 20px 40px var(--shadow-color);
        }

        .empty-state h3 {
            font-size: 2.2rem;
            margin: 0 0 20px 0;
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
            line-height: 1.6;
        }

        /* Pagination */
        .pagination {
            margin-top: 50px;
            text-align: center;
            padding: 25px;
            background: var(--dark-card);
            border-radius: 12px;
            border: 1px solid var(--border-color);
            box-shadow: 0 8px 25px var(--shadow-color);
        }

        /* Animations */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .video-card {
            animation: fadeInUp 0.6s ease forwards;
            animation-delay: calc(var(--i, 0) * 0.1s);
            opacity: 0;
        }

        /* Responsive Design */
        @media (max-width: 1024px) {
            .video-grid {
                grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            }
        }

        @media (max-width: 768px) {
            .container {
                padding: 20px;
            }
            
            .header {
                flex-direction: column;
                align-items: flex-start;
                gap: 20px;
            }
            
            .header h1 {
                font-size: 2.2rem;
            }
            
            .status-tabs {
                overflow-x: auto;
                padding: 15px;
                scrollbar-width: none;
            }
            
            .status-tabs::-webkit-scrollbar {
                display: none;
            }
            
            .status-tab {
                min-width: 100px;
                padding: 12px 20px;
                font-size: 0.9rem;
            }
            
            .video-grid {
                grid-template-columns: 1fr;
            }
            
            .video-actions {
                flex-direction: column;
            }
            
            .action-btn {
                padding: 14px 20px;
            }
        }

        @media (max-width: 480px) {
            .header h1 {
                font-size: 1.8rem;
            }
            
            .btn {
                width: 100%;
                justify-content: center;
            }
            
            .video-thumbnail {
                height: 180px;
            }
            
            .empty-state {
                padding: 40px 20px;
            }
            
            .empty-state h3 {
                font-size: 1.8rem;
            }
        }

        /* Form styles */
        form {
            margin: 0;
            padding: 0;
        }

        form button {
            font-family: inherit;
            font-size: inherit;
            cursor: pointer;
        }

        /* Custom scrollbar */
        ::-webkit-scrollbar {
            width: 10px;
            height: 10px;
        }

        ::-webkit-scrollbar-track {
            background: var(--dark-card);
            border-radius: 5px;
        }

        ::-webkit-scrollbar-thumb {
            background: var(--primary);
            border-radius: 5px;
            transition: background 0.3s ease;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: var(--primary-dark);
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>My Videos</h1>
            <a href="{{ route('creator.videos.create') }}" class="btn">Upload New Video</a>
        </div>

        <!-- Status Tabs -->
        <div class="status-tabs">
            <a href="{{ route('creator.videos.index') }}" class="status-tab {{ !request('status') ? 'active' : '' }}">
                All Videos
            </a>
            <a href="{{ route('creator.videos.index') }}?status=pending" class="status-tab {{ request('status') == 'pending' ? 'active' : '' }}">
                Pending
            </a>
            <a href="{{ route('creator.videos.index') }}?status=approved" class="status-tab {{ request('status') == 'approved' ? 'active' : '' }}">
                Approved
            </a>
            <a href="{{ route('creator.videos.index') }}?status=rejected" class="status-tab {{ request('status') == 'rejected' ? 'active' : '' }}">
                Rejected
            </a>
        </div>

        @if($videos->count() > 0)
            <div class="video-grid">
                @foreach($videos as $video)
                    <div class="video-card" style="--i: {{ $loop->index % 6 }}">
                        <div class="video-thumbnail">
                            @if($video->thumbnail_path)
                                <img src="{{ asset('storage/' . $video->thumbnail_path) }}" alt="{{ $video->title }}" style="width: 100%; height: 100%; object-fit: cover;">
                            @else
                                <div style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); font-size: 48px;">🎬</div>
                            @endif
                        </div>
                        <div class="video-info">
                            <div class="video-title">{{ $video->title }}</div>
                            <div class="video-stats">
                                {{ number_format($video->views_count) }} views • 
                                {{ $video->created_at->format('M d, Y') }}
                            </div>
                            <div class="video-status status-{{ $video->status }}">
                                {{ ucfirst($video->status) }}
                            </div>
                            
                            <!-- Rejection Reason (Only show for rejected videos) -->
                            @if($video->status == 'rejected' && $video->rejection_reason)
                                <div class="rejection-reason">
                                    <strong>Reason:</strong> {{ Str::limit($video->rejection_reason, 60) }}
                                </div>
                            @endif
                            
                            <div class="video-actions">
                                <a href="{{ route('creator.videos.show', $video) }}" class="action-btn">👁️ View</a>
                                
                                @if($video->status == 'rejected')
                                    <!-- Resubmit Form for Rejected Videos -->
                                    <form action="{{ route('creator.videos.update', $video) }}" method="POST" style="display: inline; flex: 1;">
                                        @csrf
                                        @method('PUT')
                                        <input type="hidden" name="resubmit" value="1">
                                        <button type="submit" class="action-btn action-resubmit" onclick="return confirm('Resubmit this video for approval?')">
                                            🔄 Resubmit
                                        </button>
                                    </form>
                                @else
                                    <!-- Edit Button for non-rejected videos -->
                                    <a href="{{ route('creator.videos.edit', $video) }}" class="action-btn action-edit">✏️ Edit</a>
                                @endif
                                
                                <!-- Delete Button -->
                                <form action="{{ route('creator.videos.destroy', $video) }}" method="POST" style="display: inline; flex: 1;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="action-btn action-delete" onclick="return confirm('Delete this video?')">
                                        🗑️ Delete
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="pagination">
                {{ $videos->links() }}
            </div>
        @else
            <div class="empty-state">
                <h3>No videos found</h3>
                <p>
                    @if(request('status'))
                        No {{ request('status') }} videos.
                    @else
                        Upload your first video to get started!
                    @endif
                </p>
                <a href="{{ route('creator.videos.create') }}" class="btn">Upload Video</a>
            </div>
        @endif
    </div>

    <script>
        // Interactive functionality
        document.addEventListener('DOMContentLoaded', function() {
            // Tab switching
            const tabs = document.querySelectorAll('.status-tab');
            tabs.forEach(tab => {
                tab.addEventListener('click', function(e) {
                    if (!this.classList.contains('active')) {
                        tabs.forEach(t => t.classList.remove('active'));
                        this.classList.add('active');
                        
                        // Show loading animation
                        const videoGrid = document.querySelector('.video-grid');
                        if (videoGrid) {
                            videoGrid.style.opacity = '0.5';
                            setTimeout(() => {
                                videoGrid.style.opacity = '1';
                            }, 300);
                        }
                    }
                });
            });

            // Delete button animation
            const deleteButtons = document.querySelectorAll('.action-delete');
            deleteButtons.forEach(button => {
                button.addEventListener('click', function(e) {
                    e.preventDefault();
                    const card = this.closest('.video-card');
                    
                    if (confirm('Are you sure you want to delete this video?')) {
                        card.style.transform = 'scale(0.95)';
                        card.style.opacity = '0.5';
                        
                        setTimeout(() => {
                            card.style.display = 'none';
                        }, 300);
                    }
                });
            });

            // Resubmit button animation
            const resubmitButtons = document.querySelectorAll('.action-resubmit');
            resubmitButtons.forEach(button => {
                button.addEventListener('click', function(e) {
                    e.preventDefault();
                    const card = this.closest('.video-card');
                    const statusBadge = card.querySelector('.video-status');
                    const reasonBox = card.querySelector('.rejection-reason');
                    
                    if (confirm('Resubmit this video for approval?')) {
                        // Animate status change
                        statusBadge.style.transform = 'scale(1.1)';
                        setTimeout(() => {
                            statusBadge.className = 'video-status status-pending';
                            statusBadge.textContent = 'Pending';
                            statusBadge.style.transform = 'scale(1)';
                        }, 300);
                        
                        // Animate removal of rejection reason
                        if (reasonBox) {
                            reasonBox.style.opacity = '0';
                            reasonBox.style.height = '0';
                            reasonBox.style.margin = '0';
                            reasonBox.style.padding = '0';
                            
                            setTimeout(() => {
                                reasonBox.remove();
                            }, 300);
                        }
                        
                        // Show success message
                        const successMsg = document.createElement('div');
                        successMsg.className = 'rejection-reason';
                        successMsg.style.background = 'rgba(70, 211, 105, 0.15)';
                        successMsg.style.borderLeft = '3px solid var(--accent-green)';
                        successMsg.style.color = 'var(--accent-green)';
                        successMsg.innerHTML = '<strong>✓ Resubmitted!</strong> Video sent for review';
                        
                        card.querySelector('.video-info').insertBefore(successMsg, card.querySelector('.video-actions'));
                        
                        setTimeout(() => {
                            successMsg.style.opacity = '0';
                            successMsg.style.height = '0';
                            successMsg.style.margin = '0';
                            successMsg.style.padding = '0';
                            
                            setTimeout(() => {
                                successMsg.remove();
                            }, 300);
                        }, 3000);
                    }
                });
            });
        });
    </script>
</body>
</html>