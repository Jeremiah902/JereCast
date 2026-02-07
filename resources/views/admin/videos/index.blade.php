<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Video Management - Admin</title>
    <style>
        :root {
            --cyber-blue: #00f3ff;
            --cyber-purple: #9d00ff;
            --cyber-pink: #ff00ff;
            --cyber-green: #00ff9d;
            --dark-bg: #0a0a12;
            --darker-bg: #050508;
            --card-bg: rgba(20, 20, 30, 0.8);
            --glass-bg: rgba(255, 255, 255, 0.05);
            --text-primary: #ffffff;
            --text-secondary: #b0b0d0;
            --text-muted: #8080a0;
            --border-glow: rgba(0, 243, 255, 0.3);
            --shadow-glow: 0 0 30px rgba(0, 243, 255, 0.2);
            --danger-glow: 0 0 30px rgba(255, 0, 255, 0.2);
            --success-glow: 0 0 30px rgba(0, 255, 157, 0.2);
            --warning-glow: 0 0 30px rgba(255, 165, 0, 0.2);
        }

        @import url('https://fonts.googleapis.com/css2?family=Orbitron:wght@400;500;600;700;800&family=Roboto+Mono:wght@300;400;500&display=swap');

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Roboto Mono', monospace;
            background: var(--dark-bg);
            color: var(--text-primary);
            min-height: 100vh;
            padding: 20px;
            position: relative;
            overflow-x: hidden;
        }

        /* Cyber Grid Background */
        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: 
                linear-gradient(90deg, var(--dark-bg) 21px, transparent 1%) center,
                linear-gradient(var(--dark-bg) 21px, transparent 1%) center,
                rgba(0, 243, 255, 0.05);
            background-size: 22px 22px;
            z-index: -1;
        }

        /* Scanning Line */
        .scan-line {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 2px;
            background: linear-gradient(90deg, transparent, var(--cyber-blue), transparent);
            box-shadow: 0 0 20px var(--cyber-blue);
            animation: scan 4s linear infinite;
            z-index: 1000;
            pointer-events: none;
        }

        @keyframes scan {
            0% { top: 0; }
            100% { top: 100%; }
        }

        .container {
            max-width: 1800px;
            margin: 0 auto;
            position: relative;
            z-index: 1;
        }

        /* Header */
        .header {
            margin-bottom: 40px;
            padding: 30px;
            background: var(--card-bg);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            border: 1px solid var(--border-glow);
            box-shadow: var(--shadow-glow);
            position: relative;
            overflow: hidden;
        }

        .header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--cyber-pink), var(--cyber-purple), var(--cyber-blue));
        }

        .header h1 {
            font-family: 'Orbitron', sans-serif;
            font-size: 3.5rem;
            font-weight: 800;
            margin: 0 0 10px 0;
            background: linear-gradient(45deg, var(--cyber-blue), var(--cyber-purple));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            text-shadow: 0 0 50px rgba(0, 243, 255, 0.3);
            letter-spacing: -1px;
        }

        .header p {
            color: var(--text-secondary);
            font-size: 1.2rem;
            margin: 0;
            font-weight: 300;
        }

        /* Stats Cards */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 25px;
            margin-bottom: 40px;
        }

        .stat-card {
            background: linear-gradient(135deg, var(--card-bg), rgba(30, 30, 45, 0.8));
            backdrop-filter: blur(10px);
            padding: 30px;
            border-radius: 16px;
            border: 1px solid rgba(0, 243, 255, 0.2);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            position: relative;
            overflow: hidden;
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--cyber-blue), var(--cyber-green));
        }

        .stat-card:hover {
            transform: translateY(-10px) scale(1.02);
            box-shadow: 
                var(--shadow-glow),
                0 20px 60px rgba(0, 0, 0, 0.4);
            border-color: var(--cyber-blue);
        }

        .stat-number {
            font-family: 'Orbitron', sans-serif;
            font-size: 3.5rem;
            font-weight: 700;
            margin-bottom: 10px;
            background: linear-gradient(45deg, var(--text-primary), var(--cyber-blue));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            line-height: 1;
        }

        .stat-label {
            color: var(--text-secondary);
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 2px;
            font-weight: 500;
        }

        /* Filter Tabs */
        .filter-nav {
            display: flex;
            gap: 15px;
            margin-bottom: 40px;
            flex-wrap: wrap;
        }

        .filter-tab {
            padding: 14px 28px;
            background: var(--glass-bg);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(0, 243, 255, 0.2);
            border-radius: 50px;
            color: var(--text-secondary);
            text-decoration: none;
            font-family: 'Orbitron', sans-serif;
            font-weight: 600;
            font-size: 0.9rem;
            letter-spacing: 1px;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .filter-tab::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(0, 243, 255, 0.1), transparent);
            transition: 0.5s;
        }

        .filter-tab:hover {
            color: var(--cyber-blue);
            border-color: var(--cyber-blue);
            transform: translateY(-3px);
            box-shadow: var(--shadow-glow);
        }

        .filter-tab:hover::before {
            left: 100%;
        }

        .filter-tab.active {
            background: linear-gradient(45deg, var(--cyber-purple), var(--cyber-blue));
            color: var(--text-primary);
            border-color: transparent;
            box-shadow: var(--shadow-glow);
        }

        .filter-tab.active::before {
            display: none;
        }

        /* Search Panel */
        .search-panel {
            background: var(--card-bg);
            backdrop-filter: blur(10px);
            padding: 25px;
            border-radius: 16px;
            border: 1px solid var(--border-glow);
            margin-bottom: 40px;
            box-shadow: var(--shadow-glow);
        }

        .search-form {
            display: flex;
            gap: 15px;
            align-items: center;
        }

        .search-input {
            flex: 1;
            padding: 16px 24px;
            background: rgba(10, 10, 20, 0.8);
            border: 1px solid rgba(0, 243, 255, 0.3);
            border-radius: 12px;
            color: var(--text-primary);
            font-family: 'Roboto Mono', monospace;
            font-size: 1rem;
            transition: all 0.3s ease;
        }

        .search-input:focus {
            outline: none;
            border-color: var(--cyber-blue);
            box-shadow: 0 0 20px rgba(0, 243, 255, 0.3);
        }

        .search-input::placeholder {
            color: var(--text-muted);
        }

        .search-button {
            padding: 16px 32px;
            background: linear-gradient(45deg, var(--cyber-purple), var(--cyber-blue));
            border: none;
            border-radius: 12px;
            color: var(--text-primary);
            font-family: 'Orbitron', sans-serif;
            font-weight: 600;
            font-size: 0.9rem;
            letter-spacing: 1px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .search-button:hover {
            transform: translateY(-3px);
            box-shadow: var(--shadow-glow);
        }

        .clear-search {
            color: var(--text-secondary);
            text-decoration: none;
            padding: 10px 20px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 8px;
            transition: all 0.3s ease;
        }

        .clear-search:hover {
            color: var(--cyber-pink);
            border-color: var(--cyber-pink);
        }

        /* Videos Container */
        .videos-container {
            background: var(--card-bg);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            border: 1px solid var(--border-glow);
            box-shadow: var(--shadow-glow);
            overflow: hidden;
            margin-bottom: 40px;
        }

        .table-header {
            display: grid;
            grid-template-columns: 3fr 1.5fr 1fr 1fr 1fr 2fr;
            gap: 20px;
            padding: 20px 30px;
            background: rgba(0, 0, 0, 0.3);
            border-bottom: 1px solid rgba(0, 243, 255, 0.2);
            font-family: 'Orbitron', sans-serif;
            font-weight: 600;
            font-size: 0.9rem;
            letter-spacing: 1px;
            text-transform: uppercase;
            color: var(--cyber-blue);
        }

        .video-row {
            display: grid;
            grid-template-columns: 3fr 1.5fr 1fr 1fr 1fr 2fr;
            gap: 20px;
            padding: 25px 30px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
            transition: all 0.3s ease;
            align-items: center;
        }

        .video-row:hover {
            background: rgba(0, 243, 255, 0.05);
            transform: scale(1.002);
        }

        .video-info {
            display: flex;
            gap: 20px;
            align-items: center;
        }

        .video-thumb {
            width: 100px;
            height: 60px;
            border-radius: 10px;
            overflow: hidden;
            background: linear-gradient(45deg, var(--cyber-purple), var(--cyber-blue));
            position: relative;
            flex-shrink: 0;
        }

        .video-thumb img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .video-thumb::before {
            content: '▶';
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            font-size: 20px;
            color: white;
            opacity: 0.7;
        }

        .video-details h4 {
            font-family: 'Orbitron', sans-serif;
            font-size: 1.1rem;
            font-weight: 600;
            margin-bottom: 8px;
            color: var(--text-primary);
            line-height: 1.3;
        }

        .video-details p {
            color: var(--text-secondary);
            font-size: 0.9rem;
            line-height: 1.5;
            margin: 0;
        }

        .creator-info {
            line-height: 1.5;
        }

        .creator-info strong {
            display: block;
            color: var(--text-primary);
            font-family: 'Orbitron', sans-serif;
            font-weight: 600;
            margin-bottom: 5px;
        }

        .creator-info small {
            color: var(--text-muted);
            font-size: 0.85rem;
        }

        /* Status Badges */
        .status-badge {
            display: inline-block;
            padding: 8px 16px;
            border-radius: 20px;
            font-family: 'Orbitron', sans-serif;
            font-weight: 600;
            font-size: 0.8rem;
            letter-spacing: 1px;
            text-transform: uppercase;
            position: relative;
            overflow: hidden;
        }

        .status-badge::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: currentColor;
            opacity: 0.1;
        }

        .status-pending {
            color: #ff9900;
            border: 1px solid rgba(255, 153, 0, 0.3);
            box-shadow: 0 0 15px rgba(255, 153, 0, 0.2);
        }

        .status-approved {
            color: var(--cyber-green);
            border: 1px solid rgba(0, 255, 157, 0.3);
            box-shadow: 0 0 15px rgba(0, 255, 157, 0.2);
        }

        .status-rejected {
            color: var(--cyber-pink);
            border: 1px solid rgba(255, 0, 255, 0.3);
            box-shadow: 0 0 15px rgba(255, 0, 255, 0.2);
        }

        /* Action Buttons */
        .action-grid {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .action-btn {
            padding: 10px 18px;
            border: none;
            border-radius: 10px;
            font-family: 'Orbitron', sans-serif;
            font-weight: 600;
            font-size: 0.8rem;
            letter-spacing: 1px;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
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
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.1), transparent);
            transition: 0.5s;
        }

        .action-btn:hover::before {
            left: 100%;
        }

        .btn-view {
            background: rgba(0, 243, 255, 0.1);
            color: var(--cyber-blue);
            border: 1px solid rgba(0, 243, 255, 0.3);
        }

        .btn-view:hover {
            background: rgba(0, 243, 255, 0.2);
            transform: translateY(-3px);
            box-shadow: 0 0 15px rgba(0, 243, 255, 0.2);
        }

        .btn-approve {
            background: rgba(0, 255, 157, 0.1);
            color: var(--cyber-green);
            border: 1px solid rgba(0, 255, 157, 0.3);
        }

        .btn-approve:hover {
            background: rgba(0, 255, 157, 0.2);
            transform: translateY(-3px);
            box-shadow: 0 0 15px rgba(0, 255, 157, 0.2);
        }

        .btn-reject {
            background: rgba(255, 0, 255, 0.1);
            color: var(--cyber-pink);
            border: 1px solid rgba(255, 0, 255, 0.3);
        }

        .btn-reject:hover {
            background: rgba(255, 0, 255, 0.2);
            transform: translateY(-3px);
            box-shadow: 0 0 15px rgba(255, 0, 255, 0.2);
        }

        .btn-delete {
            background: rgba(128, 128, 160, 0.1);
            color: var(--text-secondary);
            border: 1px solid rgba(128, 128, 160, 0.3);
        }

        .btn-delete:hover {
            background: rgba(128, 128, 160, 0.2);
            transform: translateY(-3px);
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 80px 40px;
        }

        .empty-state h3 {
            font-family: 'Orbitron', sans-serif;
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 20px;
            color: var(--cyber-blue);
            text-shadow: 0 0 20px rgba(0, 243, 255, 0.5);
        }

        .empty-state p {
            color: var(--text-secondary);
            font-size: 1.1rem;
            max-width: 500px;
            margin: 0 auto 30px;
        }

        /* Pagination */
        .pagination {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin-top: 40px;
        }

        .page-btn {
            padding: 12px 20px;
            background: var(--glass-bg);
            border: 1px solid rgba(0, 243, 255, 0.2);
            border-radius: 10px;
            color: var(--text-secondary);
            text-decoration: none;
            font-family: 'Orbitron', sans-serif;
            font-weight: 600;
            font-size: 0.9rem;
            transition: all 0.3s ease;
        }

        .page-btn:hover {
            color: var(--cyber-blue);
            border-color: var(--cyber-blue);
            transform: translateY(-3px);
            box-shadow: 0 0 15px rgba(0, 243, 255, 0.2);
        }

        .page-btn.active {
            background: linear-gradient(45deg, var(--cyber-purple), var(--cyber-blue));
            color: var(--text-primary);
            border-color: transparent;
            box-shadow: 0 0 20px rgba(0, 243, 255, 0.3);
        }

        /* Reject Modal */
        .modal-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(5, 5, 8, 0.95);
            backdrop-filter: blur(10px);
            z-index: 2000;
            align-items: center;
            justify-content: center;
            animation: fadeIn 0.3s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        .modal-content {
            background: var(--card-bg);
            border: 1px solid var(--border-glow);
            border-radius: 20px;
            padding: 40px;
            width: 90%;
            max-width: 500px;
            box-shadow: 
                var(--shadow-glow),
                0 20px 60px rgba(0, 0, 0, 0.4);
            animation: slideUp 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }

        @keyframes slideUp {
            from { transform: translateY(50px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }

        .modal-content h3 {
            font-family: 'Orbitron', sans-serif;
            font-size: 1.8rem;
            font-weight: 700;
            margin-bottom: 25px;
            color: var(--cyber-blue);
        }

        .modal-textarea {
            width: 100%;
            padding: 16px;
            background: rgba(10, 10, 20, 0.8);
            border: 1px solid rgba(255, 0, 255, 0.3);
            border-radius: 12px;
            color: var(--text-primary);
            font-family: 'Roboto Mono', monospace;
            font-size: 1rem;
            margin-bottom: 30px;
            resize: vertical;
            min-height: 120px;
            transition: all 0.3s ease;
        }

        .modal-textarea:focus {
            outline: none;
            border-color: var(--cyber-pink);
            box-shadow: 0 0 20px rgba(255, 0, 255, 0.3);
        }

        .modal-actions {
            display: flex;
            gap: 15px;
            justify-content: flex-end;
        }

        .modal-btn {
            padding: 12px 28px;
            border: none;
            border-radius: 10px;
            font-family: 'Orbitron', sans-serif;
            font-weight: 600;
            font-size: 0.9rem;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .modal-btn.cancel {
            background: rgba(128, 128, 160, 0.1);
            color: var(--text-secondary);
            border: 1px solid rgba(128, 128, 160, 0.3);
        }

        .modal-btn.cancel:hover {
            background: rgba(128, 128, 160, 0.2);
            transform: translateY(-2px);
            box-shadow: 0 0 10px rgba(128, 128, 160, 0.2);
        }

        .modal-btn.confirm {
            background: linear-gradient(45deg, var(--cyber-pink), #ff00a0);
            color: var(--text-primary);
            border: none;
        }

        .modal-btn.confirm:hover {
            transform: translateY(-2px);
            box-shadow: 0 0 20px rgba(255, 0, 255, 0.3);
        }

        /* Responsive Design */
        @media (max-width: 1200px) {
            .table-header,
            .video-row {
                grid-template-columns: 2fr 1fr 1fr 1fr 1fr 1.5fr;
                gap: 15px;
            }
        }

        @media (max-width: 900px) {
            .table-header {
                display: none;
            }
            
            .video-row {
                grid-template-columns: 1fr;
                gap: 20px;
                padding: 25px;
            }
            
            .video-info {
                flex-direction: column;
                text-align: center;
            }
            
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            
            .header h1 {
                font-size: 2.5rem;
            }
            
            .stat-number {
                font-size: 2.8rem;
            }
        }

        @media (max-width: 600px) {
            body {
                padding: 15px;
            }
            
            .stats-grid {
                grid-template-columns: 1fr;
            }
            
            .filter-nav {
                flex-direction: column;
                gap: 10px;
            }
            
            .search-form {
                flex-direction: column;
                gap: 10px;
            }
            
            .search-button {
                width: 100%;
            }
            
            .action-grid {
                justify-content: center;
            }
            
            .header {
                padding: 20px;
            }
            
            .header h1 {
                font-size: 2rem;
            }
            
            .header p {
                font-size: 1rem;
            }
        }

        /* Fallback for backdrop-filter */
        @supports not (backdrop-filter: blur(10px)) {
            .header,
            .stat-card,
            .search-panel,
            .videos-container,
            .modal-content {
                background: rgba(20, 20, 30, 0.95);
            }
            
            .filter-tab,
            .page-btn {
                background: rgba(30, 30, 45, 0.9);
            }
        }
    </style>
</head>
<body>
    <!-- Scanning Line -->
    <div class="scan-line"></div>

    <div class="container">
        <!-- Header -->
        <div class="header">
            <h1>VIDEO CONTROL CENTER</h1>
            <p>Manage and moderate all uploaded content with cyber precision</p>
        </div>

        <!-- Stats -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-number">{{ $pendingCount }}</div>
                <div class="stat-label">Awaiting Review</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">{{ $approvedCount }}</div>
                <div class="stat-label">Cleared for Launch</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">{{ $rejectedCount }}</div>
                <div class="stat-label">Terminated</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">{{ $pendingCount + $approvedCount + $rejectedCount }}</div>
                <div class="stat-label">Total Assets</div>
            </div>
        </div>

        <!-- Filters -->
        <div class="filter-nav">
            <a href="{{ route('admin.videos.index') }}?status=pending" 
               class="filter-tab {{ $status == 'pending' ? 'active' : '' }}">
               PENDING ({{ $pendingCount }})
            </a>
            <a href="{{ route('admin.videos.index') }}?status=approved" 
               class="filter-tab {{ $status == 'approved' ? 'active' : '' }}">
               APPROVED ({{ $approvedCount }})
            </a>
            <a href="{{ route('admin.videos.index') }}?status=rejected" 
               class="filter-tab {{ $status == 'rejected' ? 'active' : '' }}">
               REJECTED ({{ $rejectedCount }})
            </a>
            <a href="{{ route('admin.videos.index') }}" 
               class="filter-tab {{ !$status ? 'active' : '' }}">
               ALL ASSETS
            </a>
        </div>

        <!-- Search -->
        <div class="search-panel">
            <form action="{{ route('admin.videos.index') }}" method="GET" class="search-form">
                <input type="hidden" name="status" value="{{ $status }}">
                <input type="text" 
                       name="search" 
                       class="search-input"
                       placeholder="Scan for titles, descriptions, or creators..."
                       value="{{ $search }}">
                <button type="submit" class="search-button">
                    INITIATE SCAN
                </button>
                @if($search)
                    <a href="{{ route('admin.videos.index') }}?status={{ $status }}" 
                       class="clear-search">
                        RESET FILTERS
                    </a>
                @endif
            </form>
        </div>

        <!-- Videos Container -->
        <div class="videos-container">
            @if($videos->count() > 0)
                <div class="table-header">
                    <div>VIDEO ASSET</div>
                    <div>CREATOR</div>
                    <div>UPLOAD DATE</div>
                    <div>STATUS</div>
                    <div>VIEWS</div>
                    <div>CONTROL ACTIONS</div>
                </div>
                
                @foreach($videos as $video)
                <div class="video-row">
                    <div>
                        <div class="video-info">
                            <div class="video-thumb">
                                @if($video->thumbnail_path)
                                    <img src="{{ asset('storage/' . $video->thumbnail_path) }}" 
                                         alt="{{ $video->title }}"
                                         onerror="this.style.display='none'; this.parentElement.innerHTML='🎬';">
                                @else
                                    🎬
                                @endif
                            </div>
                            <div class="video-details">
                                <h4>{{ $video->title }}</h4>
                                <p>{{ Str::limit($video->description, 80) }}</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="creator-info">
                        <strong>{{ $video->user->name ?? 'Unknown' }}</strong>
                        <small>{{ $video->user->email ?? 'No email' }}</small>
                    </div>
                    
                    <div style="font-family: 'Orbitron', sans-serif; color: var(--text-secondary);">
                        {{ $video->created_at->format('d/m/y') }}
                    </div>
                    
                    <div>
                        <span class="status-badge status-{{ $video->status }}">
                            {{ strtoupper($video->status) }}
                        </span>
                    </div>
                    
                    <div style="font-family: 'Orbitron', sans-serif; color: var(--cyber-blue); font-weight: 600;">
                        {{ number_format($video->views_count) }}
                    </div>
                    
                    <div>
                        <div class="action-grid">
                            <a href="{{ route('admin.videos.show', $video) }}" 
                               class="action-btn btn-view">
                                INSPECT
                            </a>
                            
                            @if($video->status == 'pending')
                                <form action="{{ route('admin.videos.approve', $video) }}" 
                                      method="POST" style="display: inline;">
                                    @csrf
                                    <button type="submit" 
                                            class="action-btn btn-approve"
                                            onclick="return confirm('Clear this asset for launch?')">
                                        APPROVE
                                    </button>
                                </form>
                                
                                <button class="action-btn btn-reject reject-btn"
                                        type="button"
                                        data-video-id="{{ $video->id }}">
                                    REJECT
                                </button>
                            @endif
                            
                            <form action="{{ route('admin.videos.destroy', $video) }}" 
                                  method="POST" style="display: inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" 
                                        class="action-btn btn-delete"
                                        onclick="return confirm('Permanently terminate this asset?')">
                                    DELETE
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
                @endforeach
            @else
                <div class="empty-state">
                    <h3>NO ASSETS DETECTED</h3>
                    <p>{{ $search ? 'Adjust your scan parameters and try again' : 'No content matches your current filter configuration' }}</p>
                </div>
            @endif
        </div>

        <!-- Pagination -->
        @if($videos->count() > 0 && $videos->hasPages())
            <div class="pagination">
                @if($videos->onFirstPage())
                    <span class="page-btn disabled">← PREV</span>
                @else
                    <a href="{{ $videos->previousPageUrl() }}?status={{ $status }}&search={{ $search }}" class="page-btn">← PREV</a>
                @endif
                
                @for($i = 1; $i <= $videos->lastPage(); $i++)
                    @if($i == $videos->currentPage())
                        <span class="page-btn active">{{ $i }}</span>
                    @else
                        <a href="{{ $videos->url($i) }}?status={{ $status }}&search={{ $search }}" class="page-btn">{{ $i }}</a>
                    @endif
                @endfor
                
                @if($videos->hasMorePages())
                    <a href="{{ $videos->nextPageUrl() }}?status={{ $status }}&search={{ $search }}" class="page-btn">NEXT →</a>
                @else
                    <span class="page-btn disabled">NEXT →</span>
                @endif
            </div>
        @endif
    </div>

    <!-- Reject Modal -->
    <div id="rejectModal" class="modal-overlay">
        <div class="modal-content">
            <h3>TERMINATE ASSET</h3>
            <form id="rejectForm" method="POST">
                @csrf
                <textarea name="reason" 
                          class="modal-textarea"
                          placeholder="Enter termination protocol (optional)..."></textarea>
                <div class="modal-actions">
                    <button type="button" 
                            onclick="hideRejectModal()"
                            class="modal-btn cancel">
                        ABORT
                    </button>
                    <button type="submit" 
                            class="modal-btn confirm">
                        CONFIRM TERMINATION
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        let currentVideoId = null;
        
        function showRejectModal(videoId) {
            currentVideoId = videoId;
            document.getElementById('rejectForm').action = `/admin/videos/${videoId}/reject`;
            document.getElementById('rejectModal').style.display = 'flex';
            document.body.style.overflow = 'hidden';
        }
        
        // Handle reject button clicks
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.reject-btn').forEach(btn => {
                btn.addEventListener('click', function() {
                    showRejectModal(this.getAttribute('data-video-id'));
                });
            });
        });
        
        function hideRejectModal() {
            document.getElementById('rejectModal').style.display = 'none';
            currentVideoId = null;
            document.body.style.overflow = 'auto';
        }
        
        // Close modal when clicking outside
        document.getElementById('rejectModal').addEventListener('click', function(e) {
            if (e.target.id === 'rejectModal') {
                hideRejectModal();
            }
        });
        
        // Close modal with Escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                hideRejectModal();
            }
        });
        
        // Add interactive effects
        document.addEventListener('DOMContentLoaded', function() {
            const cards = document.querySelectorAll('.stat-card');
            const buttons = document.querySelectorAll('.action-btn');
            
            cards.forEach(card => {
                card.addEventListener('mouseenter', () => {
                    card.style.transform = 'translateY(-10px) scale(1.02)';
                });
                
                card.addEventListener('mouseleave', () => {
                    card.style.transform = 'translateY(0) scale(1)';
                });
            });
            
            buttons.forEach(btn => {
                btn.addEventListener('mouseenter', function() {
                    if (!this.disabled) {
                        this.style.transform = 'translateY(-3px)';
                    }
                });
                
                btn.addEventListener('mouseleave', function() {
                    if (!this.disabled) {
                        this.style.transform = 'translateY(0)';
                    }
                });
            });
            
            // Image error handling
            document.querySelectorAll('.video-thumb img').forEach(img => {
                img.addEventListener('error', function() {
                    this.style.display = 'none';
                    this.parentElement.innerHTML = '🎬';
                    this.parentElement.style.display = 'flex';
                    this.parentElement.style.alignItems = 'center';
                    this.parentElement.style.justifyContent = 'center';
                    this.parentElement.style.fontSize = '24px';
                });
            });
            
            // Add safe null checks for confirmation dialogs
            document.querySelectorAll('form').forEach(form => {
                form.addEventListener('submit', function(e) {
                    if (this.querySelector('[onclick*="confirm"]')) {
                        const confirmText = this.querySelector('[onclick*="confirm"]').getAttribute('onclick');
                        const message = confirmText.match(/confirm\('([^']+)'/)[1];
                        if (!confirm(message)) {
                            e.preventDefault();
                            return false;
                        }
                    }
                });
            });
        });
    </script>
</body>
</html>