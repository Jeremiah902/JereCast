
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
<title>{{ config('app.name', 'JereCast') }}  - Your Ultimate Streaming Experience</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');
        
        body {
            font-family: 'Poppins', sans-serif;
            overflow-x: hidden;
        }
        
        .gradient-bg {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 25%, #f093fb 50%, #f5576c 75%, #ff7e5f 100%);
            background-size: 400% 400%;
            animation: gradientShift 15s ease infinite;
        }
        
        .glass-card {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
        }
        
        .glow-effect {
            position: relative;
            overflow: hidden;
        }
        
        .glow-effect::before {
            content: '';
            position: absolute;
            top: -2px;
            left: -2px;
            right: -2px;
            bottom: -2px;
            background: linear-gradient(45deg, #ff7e5f, #f093fb, #667eea, #764ba2);
            z-index: -1;
            filter: blur(20px);
            opacity: 0;
            transition: opacity 0.5s ease;
        }
        
        .glow-effect:hover::before {
            opacity: 0.8;
        }
        
        .floating-element {
            animation: float 6s ease-in-out infinite;
        }
        
        .floating-element-2 {
            animation: float 8s ease-in-out infinite 1s;
        }
        
        .floating-element-3 {
            animation: float 7s ease-in-out infinite 2s;
        }
        
        .text-gradient {
            background: linear-gradient(45deg, #ff7e5f, #f093fb, #667eea);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .btn-gradient {
            background: linear-gradient(45deg, #667eea, #764ba2);
            transition: all 0.3s ease;
        }
        
        .btn-gradient:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.4);
        }
        
        .btn-gradient-2 {
            background: linear-gradient(45deg, #f093fb, #f5576c);
            transition: all 0.3s ease;
        }
        
        .btn-gradient-2:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(245, 87, 108, 0.4);
        }
        
        .pulse-animation {
            animation: pulse 2s infinite;
        }
        
        @keyframes gradientShift {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }
        
        @keyframes float {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
            100% { transform: translateY(0px); }
        }
        
        @keyframes pulse {
            0% { box-shadow: 0 0 0 0 rgba(102, 126, 234, 0.7); }
            70% { box-shadow: 0 0 0 20px rgba(102, 126, 234, 0); }
            100% { box-shadow: 0 0 0 0 rgba(102, 126, 234, 0); }
        }
        
        .feature-icon {
            transition: all 0.4s ease;
        }
        
        .feature-card:hover .feature-icon {
            transform: scale(1.2) rotate(5deg);
        }
        
        .particle {
            position: absolute;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.3);
            pointer-events: none;
        }
        
        .logo-text {
            font-weight: 800;
            letter-spacing: -1px;
        }
    </style>
</head>
<body class="gradient-bg min-h-screen flex items-center justify-center relative overflow-hidden">
    <!-- Floating Background Elements -->
    <div class="absolute inset-0 overflow-hidden">
        <div class="absolute top-1/4 left-10 w-72 h-72 bg-purple-300 rounded-full mix-blend-multiply filter blur-3xl opacity-20 floating-element"></div>
        <div class="absolute top-3/4 right-10 w-72 h-72 bg-blue-300 rounded-full mix-blend-multiply filter blur-3xl opacity-20 floating-element-2"></div>
        <div class="absolute top-1/2 left-1/3 w-72 h-72 bg-pink-300 rounded-full mix-blend-multiply filter blur-3xl opacity-20 floating-element-3"></div>
    </div>
    
    <!-- Main Content -->
    <div class="container mx-auto px-4 relative z-10">
        <div class="max-w-5xl mx-auto">
            <div class="flex flex-col lg:flex-row items-center justify-between gap-12">
                
                <!-- Left Column - Hero Content -->
                <div class="lg:w-1/2 text-center lg:text-left">
                    <div class="mb-8">
                        <h1 class="text-5xl lg:text-7xl font-bold mb-6">
                            <span class="text-white">Stream</span>
                            <span class="text-gradient logo-text">JereCast</span>
                        </h1>
                        <p class="text-2xl lg:text-3xl font-semibold text-white mb-4">
                            Your Ultimate Streaming Experience
                        </p>
                        <p class="text-lg text-white/80 mb-8">
                            Join millions of creators and viewers in a revolutionary platform designed for the future of entertainment.
                        </p>
                    </div>
                    
                    <!-- Features -->
                    <div class="grid grid-cols-2 gap-4 mb-10">
                        <div class="feature-card bg-white/10 backdrop-blur-sm rounded-2xl p-4 border border-white/20">
                            <div class="flex items-center space-x-3">
                                <div class="feature-icon text-2xl text-white">
                                    <i class="fas fa-broadcast-tower"></i>
                                </div>
                                <div>
                                    <h3 class="font-semibold text-white">Live Streaming</h3>
                                    <p class="text-sm text-white/70">HD Quality</p>
                                </div>
                            </div>
                        </div>
                        <div class="feature-card bg-white/10 backdrop-blur-sm rounded-2xl p-4 border border-white/20">
                            <div class="flex items-center space-x-3">
                                <div class="feature-icon text-2xl text-white">
                                    <i class="fas fa-users"></i>
                                </div>
                                <div>
                                    <h3 class="font-semibold text-white">Community</h3>
                                    <p class="text-sm text-white/70">5M+ Users</p>
                                </div>
                            </div>
                        </div>
                        <div class="feature-card bg-white/10 backdrop-blur-sm rounded-2xl p-4 border border-white/20">
                            <div class="flex items-center space-x-3">
                                <div class="feature-icon text-2xl text-white">
                                    <i class="fas fa-video"></i>
                                </div>
                                <div>
                                    <h3 class="font-semibold text-white">10K+</h3>
                                    <p class="text-sm text-white/70">Content Library</p>
                                </div>
                            </div>
                        </div>
                        <div class="feature-card bg-white/10 backdrop-blur-sm rounded-2xl p-4 border border-white/20">
                            <div class="flex items-center space-x-3">
                                <div class="feature-icon text-2xl text-white">
                                    <i class="fas fa-cloud-upload-alt"></i>
                                </div>
                                <div>
                                    <h3 class="font-semibold text-white">Upload</h3>
                                    <p class="text-sm text-white/70">Unlimited Storage</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Right Column - Auth Card -->
                <div class="lg:w-1/2">
                    <div class="glass-card rounded-3xl p-8 lg:p-12 glow-effect">
                        <div class="text-center mb-10">
                            <div class="inline-flex items-center justify-center w-20 h-20 rounded-full bg-gradient-to-br from-blue-500 to-purple-600 mb-6 pulse-animation">
                                <i class="fas fa-play-circle text-3xl text-white"></i>
                            </div>
                            <h2 class="text-3xl font-bold text-white mb-2">Welcome Back</h2>
                            <p class="text-white/70">Sign in to continue your streaming journey</p>
                        </div>
                        
                        <div class="space-y-6">
                            @auth
                                <div class="text-center">
                                    <div class="mb-6">
                                        <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-gradient-to-br from-green-400 to-blue-500 mb-4">
                                            <i class="fas fa-user text-xl text-white"></i>
                                        </div>
                                        <h3 class="text-xl font-semibold text-white">Welcome, {{ Auth::user()->name }}!</h3>
                                    </div>
                                    <a href="{{ route('dashboard') }}" 
                                       class="block w-full btn-gradient text-white font-bold py-4 px-6 rounded-xl text-lg transition-all duration-300 transform hover:scale-105">
                                        <i class="fas fa-tachometer-alt mr-2"></i>
                                        Go to Dashboard
                                    </a>
                                </div>
                            @else
                                <div class="space-y-6">
                                    <a href="{{ route('login') }}" 
                                       class="flex items-center justify-center w-full btn-gradient text-white font-bold py-4 px-6 rounded-xl text-lg transition-all duration-300 transform hover:scale-105">
                                        <i class="fas fa-sign-in-alt mr-3"></i>
                                        Login to Your Account
                                    </a>
                                    
                                    <div class="relative flex items-center justify-center my-6">
                                        <div class="flex-grow border-t border-white/30"></div>
                                        <span class="flex-shrink mx-4 text-white/60">or</span>
                                        <div class="flex-grow border-t border-white/30"></div>
                                    </div>
                                    
                                    <a href="{{ route('register') }}" 
                                       class="flex items-center justify-center w-full btn-gradient-2 text-white font-bold py-4 px-6 rounded-xl text-lg transition-all duration-300 transform hover:scale-105">
                                        <i class="fas fa-user-plus mr-3"></i>
                                        Create New Account
                                    </a>
                                </div>
                                
                                <div class="pt-6 border-t border-white/20">
                                    <p class="text-center text-white/70 text-sm mb-4">Continue with social account</p>
                                    <div class="grid grid-cols-3 gap-3">
                                        <button class="bg-white/10 hover:bg-white/20 text-white py-3 rounded-xl transition duration-200">
                                            <i class="fab fa-google"></i>
                                        </button>
                                        <button class="bg-white/10 hover:bg-white/20 text-white py-3 rounded-xl transition duration-200">
                                            <i class="fab fa-twitter"></i>
                                        </button>
                                        <button class="bg-white/10 hover:bg-white/20 text-white py-3 rounded-xl transition duration-200">
                                            <i class="fab fa-github"></i>
                                        </button>
                                    </div>
                                </div>
                            @endauth
                        </div>
                        
                        <div class="mt-10 text-center">
                            <p class="text-white/50 text-sm">
                                By continuing, you agree to our 
                                <a href="#" class="text-white hover:underline">Terms</a> and 
                                <a href="#" class="text-white hover:underline">Privacy Policy</a>
                            </p>
                        </div>
                    </div>
                    
                    <!-- Stats -->
                    <div class="grid grid-cols-3 gap-4 mt-8">
                        <div class="text-center">
                            <div class="text-2xl font-bold text-white">5M+</div>
                            <div class="text-sm text-white/70">Users</div>
                        </div>
                        <div class="text-center">
                            <div class="text-2xl font-bold text-white">50K+</div>
                            <div class="text-sm text-white/70">Creators</div>
                        </div>
                        <div class="text-center">
                            <div class="text-2xl font-bold text-white">24/7</div>
                            <div class="text-sm text-white/70">Streaming</div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Footer -->
            <div class="mt-16 text-center">
                <p class="text-white/60">
<i class="fas fa-heart text-red-400 mr-2"></i>
                    JereCast - Where creators meet viewers
                    <i class="fas fa-heart text-red-400 ml-2"></i>
                </p>
                <div class="flex justify-center space-x-6 mt-4">
                    <a href="#" class="text-white/70 hover:text-white transition"><i class="fab fa-twitter"></i></a>
                    <a href="#" class="text-white/70 hover:text-white transition"><i class="fab fa-facebook"></i></a>
                    <a href="#" class="text-white/70 hover:text-white transition"><i class="fab fa-instagram"></i></a>
                    <a href="#" class="text-white/70 hover:text-white transition"><i class="fab fa-youtube"></i></a>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Particle Animation Script -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Create particles
            const colors = ['rgba(255, 255, 255, 0.3)', 'rgba(102, 126, 234, 0.3)', 'rgba(245, 87, 108, 0.3)', 'rgba(146, 83, 228, 0.3)'];
            
            for (let i = 0; i < 50; i++) {
                createParticle();
            }
            
            function createParticle() {
                const particle = document.createElement('div');
                particle.classList.add('particle');
                
                const size = Math.random() * 10 + 5;
                const color = colors[Math.floor(Math.random() * colors.length)];
                
                particle.style.width = `${size}px`;
                particle.style.height = `${size}px`;
                particle.style.background = color;
                particle.style.left = `${Math.random() * 100}vw`;
                particle.style.top = `${Math.random() * 100}vh`;
                particle.style.opacity = Math.random() * 0.5 + 0.2;
                
                document.body.appendChild(particle);
                
                // Animate particle
                animateParticle(particle);
            }
            
            function animateParticle(element) {
                let x = parseFloat(element.style.left);
                let y = parseFloat(element.style.top);
                let xSpeed = (Math.random() - 0.5) * 0.5;
                let ySpeed = (Math.random() - 0.5) * 0.5;
                
                function move() {
                    x += xSpeed;
                    y += ySpeed;
                    
                    // Bounce off edges
                    if (x <= 0 || x >= 100) xSpeed *= -1;
                    if (y <= 0 || y >= 100) ySpeed *= -1;
                    
                    element.style.left = `${x}vw`;
                    element.style.top = `${y}vh`;
                    
                    requestAnimationFrame(move);
                }
                
                move();
            }
            
            // Add hover effect to buttons
            const buttons = document.querySelectorAll('a[href*="login"], a[href*="register"], a[href*="dashboard"]');
            buttons.forEach(button => {
                button.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateY(-3px)';
                });
                
                button.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateY(0)';
                });
            });
        });
    </script>
</body>
</html>