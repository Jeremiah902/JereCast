<!DOCTYPE html>
<html>
<head>
<title>User Dashboard - JereCast</title>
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
            --star-white: #f8f9fa;
            --moon-gray: #adb5bd;
            --comet-tail: rgba(157, 78, 221, 0.1);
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
            padding: 20px;
            position: relative;
            overflow-x: hidden;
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
                radial-gradient(circle at 80% 70%, rgba(76, 201, 240, 0.05) 0%, transparent 50%);
            z-index: -1;
        }

        /* Star Animation */
        .star {
            position: fixed;
            background: white;
            border-radius: 50%;
            animation: twinkle 3s infinite;
            z-index: -1;
        }

        @keyframes twinkle {
            0%, 100% { opacity: 0.3; transform: scale(1); }
            50% { opacity: 1; transform: scale(1.1); }
        }

        @keyframes glowPulse {
            0%, 100% { box-shadow: 0 0 20px var(--neon-purple), 0 0 40px var(--neon-purple); }
            50% { box-shadow: 0 0 30px var(--neon-cyan), 0 0 60px var(--neon-purple); }
        }

        @keyframes floatIn {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .dashboard {
            max-width: 1200px;
            margin: 0 auto;
            animation: floatIn 0.8s ease-out;
        }

        /* Header */
        .dashboard-header {
            background: rgba(26, 11, 46, 0.7);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 40px;
            margin-bottom: 30px;
            border: 1px solid rgba(157, 78, 221, 0.3);
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.3);
            position: relative;
            overflow: hidden;
        }

        .dashboard-header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--neon-pink), var(--neon-purple), var(--neon-blue));
        }

        .dashboard-header h1 {
            font-family: 'Orbitron', sans-serif;
            font-size: 3rem;
            font-weight: 900;
            margin-bottom: 10px;
            background: linear-gradient(135deg, var(--neon-cyan), var(--neon-purple));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            text-shadow: 0 0 30px rgba(76, 201, 240, 0.3);
        }

        .dashboard-header p {
            color: var(--moon-gray);
            font-size: 1.2rem;
            margin-bottom: 30px;
        }

        /* User Info Card */
        .user-info {
            background: rgba(28, 37, 65, 0.8);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 40px;
            border: 1px solid rgba(157, 78, 221, 0.2);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
            margin-bottom: 30px;
            position: relative;
            overflow: hidden;
        }

        .user-info::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 1px;
            background: linear-gradient(90deg, transparent, var(--neon-purple), transparent);
        }

        .user-info h2 {
            font-family: 'Orbitron', sans-serif;
            font-size: 1.8rem;
            margin-bottom: 30px;
            color: var(--neon-cyan);
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .user-info h2::before {
            content: '👤';
            font-size: 2rem;
        }

        .user-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 25px;
        }

        .info-item {
            background: rgba(10, 10, 15, 0.6);
            padding: 20px;
            border-radius: 15px;
            border: 1px solid rgba(157, 78, 221, 0.1);
            transition: all 0.3s ease;
        }

        .info-item:hover {
            border-color: var(--neon-cyan);
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(76, 201, 240, 0.2);
        }

        .info-item .label {
            font-size: 0.9rem;
            color: var(--moon-gray);
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 8px;
            font-weight: 600;
        }

        .info-item .value {
            font-size: 1.3rem;
            font-weight: 600;
            color: var(--star-white);
            font-family: 'Orbitron', sans-serif;
            word-break: break-all;
            overflow-wrap: break-word;
        }

        /* Navigation */
        .nav-section {
            background: rgba(26, 11, 46, 0.7);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 40px;
            border: 1px solid rgba(157, 78, 221, 0.3);
            margin-bottom: 30px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
        }

        .nav-section h3 {
            font-family: 'Orbitron', sans-serif;
            font-size: 1.8rem;
            margin-bottom: 30px;
            color: var(--neon-cyan);
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .nav-section h3::before {
            content: '🚀';
            font-size: 2rem;
        }

        .nav-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
        }

        .nav-btn {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 20px;
            background: rgba(28, 37, 65, 0.6);
            border: 1px solid rgba(157, 78, 221, 0.3);
            border-radius: 15px;
            color: var(--star-white);
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            position: relative;
            overflow: hidden;
        }

        .nav-btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(157, 78, 221, 0.2), transparent);
            transition: 0.5s;
        }

        .nav-btn:hover::before {
            left: 100%;
        }

        .nav-btn:hover {
            border-color: var(--neon-cyan);
            transform: translateY(-5px) scale(1.02);
            box-shadow: 0 10px 30px rgba(76, 201, 240, 0.3);
        }

        .nav-btn .icon {
            font-size: 1.8rem;
            transition: transform 0.3s ease;
        }

        .nav-btn:hover .icon {
            transform: scale(1.2) rotate(5deg);
        }

        .nav-btn.logout {
            background: rgba(239, 68, 68, 0.1);
            border-color: rgba(239, 68, 68, 0.3);
            color: #f87171;
        }

        .nav-btn.logout:hover {
            border-color: #ef4444;
            box-shadow: 0 10px 30px rgba(239, 68, 68, 0.3);
        }

        /* Getting Started Card */
        .getting-started {
            background: rgba(28, 37, 65, 0.8);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 40px;
            border: 1px solid rgba(157, 78, 221, 0.2);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
            position: relative;
            overflow: hidden;
        }

        .getting-started::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 1px;
            background: linear-gradient(90deg, transparent, var(--neon-pink), transparent);
        }

        .getting-started h3 {
            font-family: 'Orbitron', sans-serif;
            font-size: 1.8rem;
            margin-bottom: 25px;
            color: var(--neon-pink);
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .getting-started h3::before {
            content: '🎉';
            font-size: 2rem;
        }

        .getting-started p {
            color: var(--moon-gray);
            margin-bottom: 25px;
            font-size: 1.1rem;
            line-height: 1.6;
        }

        .features-list {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
        }

        .feature-item {
            background: rgba(10, 10, 15, 0.6);
            padding: 20px;
            border-radius: 15px;
            border: 1px solid rgba(157, 78, 221, 0.1);
            transition: all 0.3s ease;
        }

        .feature-item:hover {
            border-color: var(--neon-green);
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(56, 176, 0, 0.2);
        }

        .feature-item .feature-icon {
            font-size: 1.8rem;
            margin-bottom: 15px;
            display: inline-block;
        }

        .feature-item h4 {
            font-family: 'Orbitron', sans-serif;
            font-size: 1.2rem;
            margin-bottom: 10px;
            color: var(--star-white);
        }

        .feature-item p {
            color: var(--moon-gray);
            font-size: 0.9rem;
            margin: 0;
        }

        /* Floating Animation */
        .floating {
            animation: float 6s ease-in-out infinite;
        }

        .floating-2 {
            animation: float 8s ease-in-out infinite 1s;
        }

        @keyframes float {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
            100% { transform: translateY(0px); }
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .dashboard {
                padding: 10px;
            }
            
            .dashboard-header {
                padding: 30px 20px;
            }
            
            .dashboard-header h1 {
                font-size: 2.2rem;
            }
            
            .user-info,
            .nav-section,
            .getting-started {
                padding: 30px 20px;
            }
            
            .nav-grid {
                grid-template-columns: 1fr;
            }
            
            .user-grid,
            .features-list {
                grid-template-columns: 1fr;
            }
            
            .info-item .value {
                font-size: 1.1rem;
            }
        }
    </style>
</head>
<body>
    <!-- Star Background -->
    <div id="stars"></div>

    <div class="dashboard">
        <!-- Header -->
        <div class="dashboard-header">
            <h1>🎬 WELCOME TO JERECAST!</h1>
            <p>Your ultimate cosmic streaming experience begins here</p>
        </div>

        <!-- User Info -->
        <div class="user-info floating">
            <h2>STELLAR PROFILE</h2>
            <div class="user-grid">
                <div class="info-item">
                    <div class="label">COSMIC IDENTITY</div>
                    <div class="value">{{ auth()->user()->name }}</div>
                </div>
                <div class="info-item">
                    <div class="label">STAR TRANSMISSION</div>
                    <div class="value">{{ auth()->user()->email }}</div>
                </div>
                <div class="info-item">
                    <div class="label">GALACTIC RANK</div>
                    <div class="value">{{ ucfirst(auth()->user()->role) }}</div>
                </div>
                <div class="info-item">
                    <div class="label">JOINED THE FLEET</div>
                    <div class="value">{{ auth()->user()->created_at->format('M d, Y') }}</div>
                </div>
            </div>
        </div>

        <!-- Navigation -->
        <div class="nav-section floating-2">
            <h3>NAVIGATION COMMANDS</h3>
            <div class="nav-grid">
                <a href="/" class="nav-btn">
                    <span class="icon">🏠</span>
                    <span>HOME BASE</span>
                </a>
                <a href="/videos" class="nav-btn">
                    <span class="icon">🎬</span>
                    <span>BROWSE GALAXY</span>
                </a>
                <a href="/profile" class="nav-btn">
                    <span class="icon">👤</span>
                    <span>PROFILE MODULE</span>
                </a>
                <a href="#" class="nav-btn logout" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                    <span class="icon">🚪</span>
                    <span>EJECT SEQUENCE</span>
                </a>
            </div>
        </div>

        <!-- Getting Started -->
        <div class="getting-started">
            <h3>LAUNCH SEQUENCE</h3>
            <p>Initiate your cosmic journey through the JereCast universe:</p>
            <div class="features-list">
                <div class="feature-item">
                    <div class="feature-icon">🌌</div>
                    <h4>Explore Nebulas</h4>
                    <p>Browse videos across interstellar categories and discover new worlds</p>
                </div>
                <div class="feature-item">
                    <div class="feature-icon">🚀</div>
                    <h4>Join Fleets</h4>
                    <p>Subscribe to legendary creators and build your star fleet</p>
                </div>
                <div class="feature-item">
                    <div class="feature-icon">🛸</div>
                    <h4>Chart Courses</h4>
                    <p>Create playlists of your favorite cosmic adventures</p>
                </div>
                <div class="feature-item">
                    <div class="feature-icon">📡</div>
                    <h4>Send Signals</h4>
                    <p>Rate and communicate across the streaming galaxy</p>
                </div>
            </div>
        </div>
    </div>

    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
        @csrf
    </form>

    <script>
        // Create star background
        function createStars() {
            const starsContainer = document.getElementById('stars');
            for (let i = 0; i < 50; i++) {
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

        // Add interactive hover effects
        document.addEventListener('DOMContentLoaded', function() {
            const navBtns = document.querySelectorAll('.nav-btn');
            const infoItems = document.querySelectorAll('.info-item');
            
            // Navigation button effects
            navBtns.forEach(btn => {
                btn.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateY(-5px) scale(1.02)';
                });
                
                btn.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateY(0) scale(1)';
                });
                
                // Add click animation only to links
                btn.addEventListener('click', function(e) {
                    if (this.classList.contains('logout')) return;
                    
                    this.style.animation = 'none';
                    void this.offsetWidth;
                    this.style.animation = 'glowPulse 0.5s ease';
                });
            });
            
            // Info item effects
            infoItems.forEach(item => {
                item.addEventListener('mouseenter', function() {
                    const value = this.querySelector('.value');
                    value.style.color = 'var(--neon-cyan)';
                    value.style.transition = 'color 0.3s ease';
                });
                
                item.addEventListener('mouseleave', function() {
                    const value = this.querySelector('.value');
                    value.style.color = 'var(--star-white)';
                });
            });

            // Add floating animation to cards
            const cards = document.querySelectorAll('.user-info, .nav-section, .getting-started');
            cards.forEach((card, index) => {
                card.style.animationDelay = `${index * 0.2}s`;
            });
        });
    </script>
</body>
</html>