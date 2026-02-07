<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard - JereCast</title>
    <style>
        :root {
            --primary: #dc2626;
            --primary-dark: #b91c1c;
            --secondary: #1e293b;
            --secondary-dark: #0f172a;
            --accent: #3b82f6;
            --success: #10b981;
            --warning: #f59e0b;
            --danger: #ef4444;
            --text: #f8fafc;
            --text-muted: #cbd5e1;
            --sidebar-width: 280px;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 100%);
            color: var(--text);
            min-height: 100vh;
            display: flex;
        }
        
        /* Sidebar */
        .sidebar {
            width: var(--sidebar-width);
            background: rgba(15, 23, 42, 0.95);
            backdrop-filter: blur(10px);
            border-right: 1px solid rgba(255, 255, 255, 0.1);
            padding: 30px 0;
            position: fixed;
            height: 100vh;
            overflow-y: auto;
            z-index: 100;
        }
        
        .logo {
            padding: 0 30px 40px 30px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            margin-bottom: 30px;
        }
        
        .logo h1 {
            color: var(--primary);
            font-size: 28px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .logo h1::before {
            content: "🎬";
            font-size: 32px;
        }
        
        .user-info {
            padding: 0 30px 30px 30px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            margin-bottom: 30px;
        }
        
        .user-info .avatar {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, var(--primary), var(--accent));
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            margin-bottom: 15px;
            border: 3px solid rgba(255, 255, 255, 0.2);
        }
        
        .user-info h2 {
            font-size: 18px;
            margin-bottom: 5px;
        }
        
        .user-info .role {
            background: rgba(220, 38, 38, 0.2);
            color: var(--primary);
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            display: inline-block;
            border: 1px solid rgba(220, 38, 38, 0.3);
        }
        
        /* Navigation */
        .nav-section {
            padding: 0 30px;
            margin-bottom: 30px;
        }
        
        .nav-section h3 {
            color: var(--text-muted);
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 15px;
            font-weight: 600;
        }
        
        .nav-links {
            list-style: none;
        }
        
        .nav-links li {
            margin-bottom: 8px;
        }
        
        .nav-links a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 14px 20px;
            color: var(--text-muted);
            text-decoration: none;
            border-radius: 12px;
            transition: all 0.3s ease;
            font-weight: 500;
        }
        
        .nav-links a:hover {
            background: rgba(255, 255, 255, 0.05);
            color: var(--text);
            transform: translateX(5px);
        }
        
        .nav-links a.active {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: white;
            box-shadow: 0 4px 15px rgba(220, 38, 38, 0.3);
        }
        
        .nav-links a i {
            font-size: 20px;
            width: 24px;
            text-align: center;
        }
        
        /* Main Content */
        .main-content {
            flex: 1;
            margin-left: var(--sidebar-width);
            padding: 40px;
            max-width: calc(100% - var(--sidebar-width));
        }
        
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 40px;
            padding-bottom: 20px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        .header h1 {
            font-size: 32px;
            background: linear-gradient(135deg, var(--text), var(--text-muted));
            background-clip: text;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            font-weight: 700;
        }
        
        .date-time {
            text-align: right;
        }
        
        .date-time .date {
            font-size: 18px;
            font-weight: 600;
            color: var(--text);
        }
        
        .date-time .time {
            font-size: 32px;
            font-weight: 700;
            background: linear-gradient(135deg, var(--primary), var(--accent));
            background-clip: text;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        
        /* Stats Grid */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 25px;
            margin-bottom: 40px;
        }
        
        .stat-card {
            background: linear-gradient(135deg, rgba(30, 41, 59, 0.8), rgba(15, 23, 42, 0.8));
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 30px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            transition: all 0.3s ease;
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
            background: linear-gradient(90deg, var(--primary), var(--accent));
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
            border-color: rgba(255, 255, 255, 0.2);
        }
        
        .stat-card h3 {
            color: var(--text-muted);
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 15px;
            font-weight: 600;
        }
        
        .stat-card .value {
            font-size: 42px;
            font-weight: 800;
            margin-bottom: 10px;
            background: linear-gradient(135deg, var(--text), var(--text-muted));
            background-clip: text;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        
        .stat-card .icon {
            position: absolute;
            top: 30px;
            right: 30px;
            font-size: 40px;
            opacity: 0.2;
        }
        
        /* Quick Actions */
        .quick-actions {
            background: linear-gradient(135deg, rgba(30, 41, 59, 0.8), rgba(15, 23, 42, 0.8));
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 30px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            margin-bottom: 40px;
        }
        
        .quick-actions h3 {
            font-size: 20px;
            margin-bottom: 25px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .quick-actions h3::before {
            content: "⚡";
            font-size: 24px;
        }
        
        .action-buttons {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
        }
        
        .action-btn {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            color: var(--text);
            padding: 18px 24px;
            border-radius: 12px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 12px;
        }
        
        .action-btn:hover {
            background: rgba(255, 255, 255, 0.1);
            transform: translateY(-2px);
            border-color: rgba(255, 255, 255, 0.2);
        }
        
        .action-btn i {
            font-size: 20px;
        }
        
        .action-btn.report { color: var(--warning); }
        .action-btn.settings { color: var(--accent); }
        .action-btn.backup { color: var(--success); }
        
        /* Admin Notice */
        .admin-notice {
            background: linear-gradient(135deg, rgba(220, 38, 38, 0.1), rgba(15, 23, 42, 0.8));
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 30px;
            border: 1px solid rgba(220, 38, 38, 0.3);
            position: relative;
            overflow: hidden;
        }
        
        .admin-notice::before {
            content: '⚠️';
            position: absolute;
            top: 20px;
            right: 20px;
            font-size: 40px;
            opacity: 0.2;
        }
        
        .admin-notice h3 {
            color: var(--primary);
            font-size: 20px;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        /* Responsive */
        @media (max-width: 1024px) {
            .sidebar {
                transform: translateX(-100%);
                transition: transform 0.3s ease;
            }
            
            .sidebar.active {
                transform: translateX(0);
            }
            
            .main-content {
                margin-left: 0;
                max-width: 100%;
            }
            
            .menu-toggle {
                display: block;
                position: fixed;
                top: 20px;
                left: 20px;
                z-index: 1000;
                background: var(--primary);
                color: white;
                border: none;
                padding: 10px;
                border-radius: 8px;
                cursor: pointer;
            }
        }
        
        /* Animations */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .stat-card, .quick-actions, .admin-notice {
            animation: fadeIn 0.6s ease forwards;
        }
        
        .stat-card:nth-child(2) { animation-delay: 0.1s; }
        .stat-card:nth-child(3) { animation-delay: 0.2s; }
        .quick-actions { animation-delay: 0.3s; }
        .admin-notice { animation-delay: 0.4s; }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <nav class="sidebar">
        <div class="logo">
            <h1>JereCast</h1>
        </div>
        
        <div class="user-info">
            <div class="avatar">👑</div>
            <h2>{{ auth()->user()->name }}</h2>
            <span class="role">Super Administrator</span>
        </div>
        
        <div class="nav-section">
            <h3>Dashboard</h3>
            <ul class="nav-links">
                <li><a href="#" class="active"><i>📊</i> Analytics Overview</a></li>
                <li><a href="#"><i>📈</i> Performance Metrics</a></li>
                <li><a href="#"><i>🔔</i> Notifications <span style="background: var(--primary); color: white; padding: 2px 8px; border-radius: 10px; font-size: 12px; margin-left: auto;">3</span></a></li>
            </ul>
        </div>
        
        <div class="nav-section">
            <h3>Management</h3>
            <ul class="nav-links">
                <li><a href="/admin/users"><i>👥</i> User Management</a></li>
                <li><a href="/admin/videos"><i>🎬</i> Content Moderation</a></li>
                <li><a href="#"><i>💳</i> Subscription Plans</a></li>
                <li><a href="#"><i>🏷️</i> Categories & Tags</a></li>
            </ul>
        </div>
        
        <div class="nav-section">
            <h3>System</h3>
            <ul class="nav-links">
                <li><a href="#"><i>⚙️</i> System Settings</a></li>
                <li><a href="#"><i>🛡️</i> Security & Logs</a></li>
                <li><a href="#"><i>💾</i> Database Management</a></li>
                <li><a href="#"><i>📋</i> API Management</a></li>
            </ul>
        </div>
        
        <div class="nav-section">
            <ul class="nav-links">
                <li><a href="/" style="color: var(--accent);"><i>🏠</i> View Live Site</a></li>
                <li><a href="/logout" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" style="color: var(--danger);"><i>🚪</i> Logout</a></li>
            </ul>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="main-content">
        <div class="header">
            <h1>Admin Dashboard</h1>
            <div class="date-time">
                <div class="date">{{ date('F d, Y') }}</div>
                <div class="time">{{ date('h:i A') }}</div>
            </div>
        </div>
        
        <!-- Stats Grid -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="icon">👥</div>
                <h3>Total Users</h3>
                <div class="value">{{ \App\Models\User::count() }}</div>
                <a href="/admin/users" style="color: var(--accent); text-decoration: none; font-weight: 600;">View Details →</a>
            </div>
            
            <div class="stat-card">
                <div class="icon">📊</div>
                <h3>System Status</h3>
                <div class="value" style="color: var(--success);">🟢</div>
                <p style="color: var(--success); font-weight: 600;">All Systems Operational</p>
            </div>
            
            <div class="stat-card">
                <div class="icon">🚀</div>
                <h3>Server Load</h3>
                <div class="value">24%</div>
                <div style="background: rgba(255,255,255,0.1); height: 6px; border-radius: 3px; margin-top: 10px;">
                    <div style="width: 24%; height: 100%; background: linear-gradient(90deg, var(--success), #22c55e); border-radius: 3px;"></div>
                </div>
            </div>
        </div>
        
        <!-- Quick Actions -->
        <div class="quick-actions">
            <h3>Quick Actions</h3>
            <div class="action-buttons">
                <button class="action-btn report">
                    <i>📋</i>
                    View Reports
                </button>
                <button class="action-btn settings">
                    <i>⚙️</i>
                    System Settings
                </button>
                <button class="action-btn backup">
                    <i>💾</i>
                    Backup Database
                </button>
                <button class="action-btn">
                    <i>📧</i>
                    Broadcast Message
                </button>
            </div>
        </div>
        
        <!-- Admin Notice -->
        <div class="admin-notice">
            <h3>Administrator Notice</h3>
            <p>You have full system access with elevated privileges. All actions are logged and monitored. Please exercise caution and responsibility when making system changes.</p>
            <p style="margin-top: 10px; font-size: 14px; color: var(--text-muted);">
                Last login: Today at {{ date('h:i A') }} from {{ request()->ip() }}
            </p>
        </div>
    </main>

    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
        @csrf
    </form>

    <script>
        // Update time every minute
        function updateTime() {
            const now = new Date();
            const timeElement = document.querySelector('.time');
            const dateElement = document.querySelector('.date');
            
            timeElement.textContent = now.toLocaleTimeString('en-US', { 
                hour: '2-digit', 
                minute: '2-digit',
                hour12: true 
            });
            
            dateElement.textContent = now.toLocaleDateString('en-US', { 
                weekday: 'long',
                year: 'numeric',
                month: 'long',
                day: 'numeric'
            });
        }
        
        setInterval(updateTime, 60000);
        
        // Add hover effects
        document.querySelectorAll('.action-btn').forEach(btn => {
            btn.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-2px)';
            });
            
            btn.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0)';
            });
        });
        
        // Responsive menu toggle
        if (window.innerWidth <= 1024) {
            const toggle = document.createElement('button');
            toggle.className = 'menu-toggle';
            toggle.innerHTML = '☰';
            document.body.appendChild(toggle);
            
            toggle.addEventListener('click', () => {
                document.querySelector('.sidebar').classList.toggle('active');
            });
        }
    </script>
</body>
</html>