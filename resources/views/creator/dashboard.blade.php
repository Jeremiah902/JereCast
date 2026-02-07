<!DOCTYPE html>
<html>
<head>
    <title>Creator Dashboard - JereCast</title>
    <style>
        :root {
            --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            --secondary-gradient: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            --success-gradient: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
            --warning-gradient: linear-gradient(135deg, #fa709a 0%, #fee140 100%);
            --dark-bg: #0f172a;
            --card-bg: rgba(30, 41, 59, 0.7);
            --glass-bg: rgba(255, 255, 255, 0.1);
            --text-light: #f8fafc;
            --text-muted: #94a3b8;
            --shadow-glow: 0 20px 40px rgba(0, 0, 0, 0.3);
            --shadow-light: 0 10px 25px rgba(0, 0, 0, 0.1);
        }

        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap');

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: var(--dark-bg);
            color: var(--text-light);
            min-height: 100vh;
            padding: 20px;
            position: relative;
            overflow-x: hidden;
        }

        /* Animated Gradient Background */
        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: 
                radial-gradient(circle at 20% 50%, rgba(102, 126, 234, 0.15) 0%, transparent 50%),
                radial-gradient(circle at 80% 20%, rgba(118, 75, 162, 0.1) 0%, transparent 50%),
                radial-gradient(circle at 40% 80%, rgba(240, 147, 251, 0.05) 0%, transparent 50%);
            z-index: -1;
        }

        /* Floating Elements */
        .floating-shape {
            position: fixed;
            border-radius: 50%;
            background: linear-gradient(135deg, rgba(102, 126, 234, 0.1), rgba(118, 75, 162, 0.1));
            filter: blur(40px);
            z-index: -1;
            animation: float 20s infinite linear;
        }

        .shape-1 { width: 300px; height: 300px; top: 10%; left: 5%; animation-delay: 0s; }
        .shape-2 { width: 200px; height: 200px; bottom: 20%; right: 10%; animation-delay: 5s; }
        .shape-3 { width: 150px; height: 150px; top: 50%; left: 80%; animation-delay: 10s; }

        @keyframes float {
            0%, 100% { transform: translateY(0) rotate(0deg); }
            33% { transform: translateY(-30px) rotate(120deg); }
            66% { transform: translateY(30px) rotate(240deg); }
        }

        .dashboard {
            max-width: 1200px;
            margin: 0 auto;
            position: relative;
            z-index: 1;
        }

        /* Creator Header */
        .creator-header {
            background: var(--card-bg);
            backdrop-filter: blur(20px);
            border-radius: 24px;
            padding: 40px;
            margin-bottom: 40px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            box-shadow: var(--shadow-glow);
            position: relative;
            overflow: hidden;
        }

        .creator-header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 6px;
            background: var(--primary-gradient);
        }

        .header-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 30px;
        }

        .header-text h1 {
            font-size: 3.5rem;
            font-weight: 800;
            margin-bottom: 10px;
            background: linear-gradient(135deg, #667eea, #f093fb);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            line-height: 1.2;
        }

        .header-text p {
            color: var(--text-muted);
            font-size: 1.2rem;
            margin: 5px 0;
        }

        .channel-badge {
            display: inline-block;
            padding: 8px 20px;
            background: rgba(102, 126, 234, 0.2);
            border: 2px solid rgba(102, 126, 234, 0.3);
            border-radius: 50px;
            font-weight: 600;
            color: #667eea;
            margin-top: 15px;
            backdrop-filter: blur(10px);
            transition: all 0.3s ease;
        }

        .channel-badge:hover {
            background: rgba(102, 126, 234, 0.3);
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.2);
        }

        .creator-avatar {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            background: var(--primary-gradient);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 3rem;
            font-weight: bold;
            color: white;
            box-shadow: 0 20px 40px rgba(102, 126, 234, 0.4);
            border: 4px solid rgba(255, 255, 255, 0.2);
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
                to bottom right,
                rgba(255, 255, 255, 0) 0%,
                rgba(255, 255, 255, 0.1) 50%,
                rgba(255, 255, 255, 0) 100%
            );
            transform: rotate(45deg);
            animation: shine 3s infinite;
        }

        @keyframes shine {
            0% { transform: translateX(-100%) translateY(-100%) rotate(45deg); }
            100% { transform: translateX(100%) translateY(100%) rotate(45deg); }
        }

        /* Stats Grid */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 25px;
            margin: 40px 0;
        }

        .stat-card {
            background: var(--card-bg);
            backdrop-filter: blur(20px);
            border-radius: 20px;
            padding: 30px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            box-shadow: var(--shadow-light);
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
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .stat-card:nth-child(1)::before { background: var(--primary-gradient); }
        .stat-card:nth-child(2)::before { background: var(--success-gradient); }
        .stat-card:nth-child(3)::before { background: var(--secondary-gradient); }
        .stat-card:nth-child(4)::before { background: var(--warning-gradient); }

        .stat-card:hover::before {
            opacity: 1;
        }

        .stat-card:hover {
            transform: translateY(-10px) scale(1.02);
            box-shadow: var(--shadow-glow);
            border-color: rgba(255, 255, 255, 0.2);
        }

        .stat-icon {
            font-size: 2.5rem;
            margin-bottom: 20px;
            display: inline-block;
            transition: transform 0.3s ease;
        }

        .stat-card:hover .stat-icon {
            transform: scale(1.2) rotate(5deg);
        }

        .stat-value {
            font-size: 3rem;
            font-weight: 800;
            margin: 10px 0;
            background: linear-gradient(135deg, var(--text-light), #cbd5e1);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            line-height: 1;
        }

        .stat-label {
            color: var(--text-muted);
            font-size: 1rem;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        /* Navigation */
        .creator-tools {
            background: var(--card-bg);
            backdrop-filter: blur(20px);
            border-radius: 24px;
            padding: 40px;
            margin: 40px 0;
            border: 1px solid rgba(255, 255, 255, 0.1);
            box-shadow: var(--shadow-glow);
        }

        .creator-tools h3 {
            font-size: 1.8rem;
            margin-bottom: 30px;
            color: var(--text-light);
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .creator-tools h3::before {
            content: '⚡';
            font-size: 2rem;
        }

        .tools-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
        }

        .tool-btn {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 30px 20px;
            background: var(--glass-bg);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 20px;
            color: var(--text-light);
            text-decoration: none;
            text-align: center;
            transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            position: relative;
            overflow: hidden;
        }

        .tool-btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.1), transparent);
            transition: 0.5s;
        }

        .tool-btn:hover::before {
            left: 100%;
        }

        .tool-btn:hover {
            transform: translateY(-8px) scale(1.05);
            box-shadow: var(--shadow-glow);
            border-color: rgba(255, 255, 255, 0.3);
        }

        .tool-icon {
            font-size: 2.5rem;
            margin-bottom: 15px;
            transition: transform 0.3s ease;
        }

        .tool-btn:hover .tool-icon {
            transform: scale(1.2) rotate(10deg);
        }

        .tool-label {
            font-weight: 600;
            font-size: 1.1rem;
        }

        .upload-btn { background: rgba(16, 185, 129, 0.1); border-color: rgba(16, 185, 129, 0.3); }
        .videos-btn { background: rgba(139, 92, 246, 0.1); border-color: rgba(139, 92, 246, 0.3); }
        .analytics-btn { background: rgba(59, 130, 246, 0.1); border-color: rgba(59, 130, 246, 0.3); }
        .view-btn { background: rgba(251, 191, 36, 0.1); border-color: rgba(251, 191, 36, 0.3); }
        .logout-btn { background: rgba(220, 38, 38, 0.1); border-color: rgba(220, 38, 38, 0.3); }

        /* Getting Started */
        .getting-started {
            background: var(--card-bg);
            backdrop-filter: blur(20px);
            border-radius: 24px;
            padding: 40px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            box-shadow: var(--shadow-glow);
            margin-top: 40px;
        }

        .getting-started h3 {
            font-size: 2rem;
            margin-bottom: 30px;
            background: linear-gradient(135deg, #fa709a, #fee140);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .getting-started h3::before {
            content: '🚀';
            font-size: 2.2rem;
        }

        .steps-list {
            list-style: none;
            counter-reset: step-counter;
            margin-bottom: 40px;
        }

        .steps-list li {
            counter-increment: step-counter;
            margin-bottom: 25px;
            padding-left: 70px;
            position: relative;
            line-height: 1.6;
        }

        .steps-list li::before {
            content: counter(step-counter);
            position: absolute;
            left: 0;
            top: 0;
            width: 50px;
            height: 50px;
            background: var(--primary-gradient);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            color: white;
            font-size: 1.2rem;
            box-shadow: 0 10px 20px rgba(102, 126, 234, 0.3);
            transition: transform 0.3s ease;
        }

        .steps-list li:hover::before {
            transform: scale(1.1);
        }

        .steps-list strong {
            color: var(--text-light);
            font-size: 1.1rem;
            display: block;
            margin-bottom: 5px;
        }

        .steps-list p {
            color: var(--text-muted);
            font-size: 0.95rem;
        }

        .cta-button {
            display: inline-flex;
            align-items: center;
            gap: 15px;
            padding: 18px 40px;
            background: linear-gradient(135deg, #10b981, #059669);
            color: white;
            text-decoration: none;
            border-radius: 15px;
            font-weight: 600;
            font-size: 1.1rem;
            border: none;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            box-shadow: 0 10px 30px rgba(16, 185, 129, 0.3);
            margin-top: 20px;
        }

        .cta-button:hover {
            transform: translateY(-5px) scale(1.05);
            box-shadow: 0 20px 40px rgba(16, 185, 129, 0.4);
        }

        .cta-button::after {
            content: '→';
            font-size: 1.5rem;
            transition: transform 0.3s ease;
        }

        .cta-button:hover::after {
            transform: translateX(5px);
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .dashboard {
                padding: 10px;
            }
            
            .creator-header {
                padding: 30px 20px;
            }
            
            .header-content {
                flex-direction: column;
                text-align: center;
            }
            
            .header-text h1 {
                font-size: 2.5rem;
            }
            
            .stats-grid {
                grid-template-columns: 1fr;
            }
            
            .tools-grid {
                grid-template-columns: 1fr;
            }
            
            .stat-value {
                font-size: 2.5rem;
            }
            
            .creator-avatar {
                width: 100px;
                height: 100px;
                font-size: 2.5rem;
            }
        }

        @media (max-width: 480px) {
            body {
                padding: 10px;
            }
            
            .creator-header,
            .creator-tools,
            .getting-started {
                padding: 25px 20px;
            }
            
            .header-text h1 {
                font-size: 2rem;
            }
            
            .steps-list li {
                padding-left: 60px;
            }
            
            .steps-list li::before {
                width: 40px;
                height: 40px;
                font-size: 1rem;
            }
            
            .cta-button {
                width: 100%;
                justify-content: center;
            }
        }

        /* Animation for cards */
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

        .creator-header,
        .stat-card,
        .tool-btn,
        .getting-started {
            animation: fadeInUp 0.6s ease forwards;
        }

        .stat-card:nth-child(2) { animation-delay: 0.1s; }
        .stat-card:nth-child(3) { animation-delay: 0.2s; }
        .stat-card:nth-child(4) { animation-delay: 0.3s; }
        .tool-btn:nth-child(2) { animation-delay: 0.1s; }
        .tool-btn:nth-child(3) { animation-delay: 0.2s; }
        .tool-btn:nth-child(4) { animation-delay: 0.3s; }
        .tool-btn:nth-child(5) { animation-delay: 0.4s; }
    </style>
</head>
<body>
    <!-- Floating Background Shapes -->
    <div class="floating-shape shape-1"></div>
    <div class="floating-shape shape-2"></div>
    <div class="floating-shape shape-3"></div>

    <div class="dashboard">
        <!-- Creator Header -->
        <div class="creator-header">
            <div class="header-content">
                <div class="header-text">
                    <h1>🎬 CREATOR STUDIO</h1>
                    <p>Welcome back, {{ auth()->user()->name }}!</p>
                    <p>Channel Status:</p>
                    <span class="channel-badge">
                        {{ auth()->user()->channel_name ?? 'Set up your channel name' }}
                    </span>
                </div>
                <div class="creator-avatar">
                    {{ substr(auth()->user()->name, 0, 1) }}
                </div>
            </div>
        </div>

        <!-- Stats Grid -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon">📤</div>
                <div class="stat-value">0</div>
                <div class="stat-label">Videos Uploaded</div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon">👁️</div>
                <div class="stat-value">0</div>
                <div class="stat-label">Total Views</div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon">⭐</div>
                <div class="stat-value">0</div>
                <div class="stat-label">Subscribers</div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon">📈</div>
                <div class="stat-value">$0</div>
                <div class="stat-label">Total Revenue</div>
            </div>
        </div>

        <!-- Creator Tools -->
        <div class="creator-tools">
            <h3>CREATOR TOOLKIT</h3>
            <div class="tools-grid">
                <a href="/creator/videos/create" class="tool-btn upload-btn">
                    <div class="tool-icon">📤</div>
                    <div class="tool-label">Upload Video</div>
                </a>
                
                <a href="/creator/videos" class="tool-btn videos-btn">
                    <div class="tool-icon">🎬</div>
                    <div class="tool-label">My Videos</div>
                </a>
                
                <a href="/creator/analytics" class="tool-btn analytics-btn">
                    <div class="tool-icon">📊</div>
                    <div class="tool-label">Analytics</div>
                </a>
                
                <a href="/" class="tool-btn view-btn">
                    <div class="tool-icon">🏠</div>
                    <div class="tool-label">View Platform</div>
                </a>
                
                <a href="#" class="tool-btn logout-btn" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                    <div class="tool-icon">🚪</div>
                    <div class="tool-label">Logout</div>
                </a>
            </div>
        </div>

        <!-- Getting Started -->
        <div class="getting-started">
            <h3>LAUNCH YOUR CREATOR JOURNEY</h3>
            <ul class="steps-list">
                <li>
                    <strong>Set up your channel</strong>
                    <p>Customize your channel name, description, and branding</p>
                </li>
                <li>
                    <strong>Upload your first video</strong>
                    <p>Share your unique content with a global audience</p>
                </li>
                <li>
                    <strong>Engage with viewers</strong>
                    <p>Build your community through comments and interactions</p>
                </li>
                <li>
                    <strong>Monetize your content</strong>
                    <p>Enable ads, subscriptions, and premium features</p>
                </li>
                <li>
                    <strong>Track your growth</strong>
                    <p>Use advanced analytics to optimize your content strategy</p>
                </li>
            </ul>
            <a href="/creator/upload" class="cta-button">
                Start Your Creator Journey
            </a>
        </div>
    </div>

    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
        @csrf
    </form>

    <script>
        // Add interactive effects
        document.addEventListener('DOMContentLoaded', function() {
            // Animate stat numbers
            const statValues = document.querySelectorAll('.stat-value');
            statValues.forEach(value => {
                const originalText = value.textContent;
                let current = 0;
                const target = parseInt(originalText.replace(/\D/g, '')) || 0;
                const duration = 2000;
                const increment = target / (duration / 16);
                
                const updateCounter = () => {
                    if (current < target) {
                        current += increment;
                        if (current > target) current = target;
                        
                        if (originalText.includes('$')) {
                            value.textContent = '$' + Math.floor(current).toLocaleString();
                        } else {
                            value.textContent = Math.floor(current).toLocaleString();
                        }
                        
                        requestAnimationFrame(updateCounter);
                    }
                };
                
                // Start counter when element is in viewport
                const observer = new IntersectionObserver((entries) => {
                    entries.forEach(entry => {
                        if (entry.isIntersecting) {
                            updateCounter();
                            observer.unobserve(entry.target);
                        }
                    });
                }, { threshold: 0.5 });
                
                observer.observe(value);
            });

            // Add hover effects to tool buttons
            const toolButtons = document.querySelectorAll('.tool-btn');
            toolButtons.forEach(button => {
                button.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateY(-8px) scale(1.05)';
                });
                
                button.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateY(0) scale(1)';
                });
                
                // Add click animation
                button.addEventListener('click', function(e) {
                    if (this.classList.contains('logout-btn')) return;
                    
                    this.style.animation = 'none';
                    void this.offsetWidth;
                    this.style.animation = 'fadeInUp 0.3s ease';
                });
            });

            // Add pulse animation to CTA button
            const ctaButton = document.querySelector('.cta-button');
            setInterval(() => {
                ctaButton.style.boxShadow = '0 10px 30px rgba(16, 185, 129, 0.3)';
                setTimeout(() => {
                    ctaButton.style.boxShadow = '0 15px 35px rgba(16, 185, 129, 0.4)';
                }, 500);
            }, 2000);

            // Add floating animation to avatar
            const avatar = document.querySelector('.creator-avatar');
            setInterval(() => {
                avatar.style.transform = 'translateY(-10px)';
                setTimeout(() => {
                    avatar.style.transform = 'translateY(0)';
                }, 1000);
            }, 3000);

            // Add typing effect to channel badge if empty
            const channelBadge = document.querySelector('.channel-badge');
            if (channelBadge.textContent.includes('Set up')) {
                const text = 'Set up your channel name';
                let i = 0;
                
                function typeWriter() {
                    if (i < text.length) {
                        channelBadge.textContent = text.substring(0, i + 1) + '▋';
                        i++;
                        setTimeout(typeWriter, 100);
                    } else {
                        channelBadge.textContent = text;
                    }
                }
                
                setTimeout(typeWriter, 1000);
            }
        });
    </script>
</body>
</html>