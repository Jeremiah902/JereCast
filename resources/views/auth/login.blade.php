<x-guest-layout>
    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <div class="login-container">
        <div class="login-card">
            <div class="login-header">
                <h1 class="login-title">Welcome Back</h1>
                <p class="login-subtitle">Sign in to continue to your account</p>
            </div>

            <form method="POST" action="{{ route('login') }}" class="login-form">
                @csrf

                <!-- Email Address -->
                <div class="form-group">
                    <label for="email" class="form-label">Email Address</label>
                    <div class="input-group">
                        <div class="input-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path>
                                <polyline points="22,6 12,13 2,6"></polyline>
                            </svg>
                        </div>
                        <input 
                            id="email" 
                            class="form-input" 
                            type="email" 
                            name="email" 
                            :value="old('email')" 
                            required 
                            autofocus 
                            autocomplete="username" 
                            placeholder="Enter your email address"
                        />
                    </div>
                    <div class="error-container">
                        <x-input-error :messages="$errors->get('email')" class="error-message" />
                    </div>
                </div>

                <!-- Password -->
                <div class="form-group">
                    <label for="password" class="form-label">Password</label>
                    <div class="input-group">
                        <div class="input-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                                <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                            </svg>
                        </div>
                        <input 
                            id="password" 
                            class="form-input"
                            type="password"
                            name="password"
                            required 
                            autocomplete="current-password" 
                            placeholder="Enter your password"
                        />
                    </div>
                    <div class="error-container">
                        <x-input-error :messages="$errors->get('password')" class="error-message" />
                    </div>
                </div>

                <!-- Remember Me -->
                <div class="remember-container">
                    <label for="remember_me" class="remember-label">
                        <input 
                            id="remember_me" 
                            type="checkbox" 
                            class="remember-checkbox" 
                            name="remember"
                        />
                        <span class="remember-checkmark"></span>
                        <span class="remember-text">{{ __('Remember me') }}</span>
                    </label>
                </div>

                <div class="form-actions">
                    @if (Route::has('password.request'))
                        <a class="forgot-password" href="{{ route('password.request') }}">
                            {{ __('Forgot your password?') }}
                        </a>
                    @endif

                    <button type="submit" class="login-button">
                        {{ __('Log in') }}
                        <svg class="button-icon" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="5" y1="12" x2="19" y2="12"></line>
                            <polyline points="12 5 19 12 12 19"></polyline>
                        </svg>
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-guest-layout>

<style>
    /* Base Styles */
    .login-container {
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 20px;
        background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
        position: relative;
    }

    .login-container::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: 
            radial-gradient(circle at 10% 20%, rgba(120, 119, 198, 0.1) 0%, transparent 20%),
            radial-gradient(circle at 90% 80%, rgba(255, 255, 255, 0.2) 0%, transparent 20%);
    }

    .login-card {
        background: white;
        border-radius: 24px;
        padding: 48px 40px;
        width: 100%;
        max-width: 440px;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.08);
        position: relative;
        z-index: 1;
        border: 1px solid rgba(255, 255, 255, 0.5);
        backdrop-filter: blur(10px);
        transform: translateY(0);
        transition: transform 0.4s cubic-bezier(0.4, 0, 0.2, 1), 
                    box-shadow 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .login-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 25px 80px rgba(0, 0, 0, 0.12);
    }

    /* Header Styles */
    .login-header {
        text-align: center;
        margin-bottom: 40px;
    }

    .login-title {
        font-size: 32px;
        font-weight: 800;
        color: #1a1a1a;
        margin-bottom: 8px;
        letter-spacing: -0.5px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .login-subtitle {
        font-size: 16px;
        color: #666;
        margin: 0;
        font-weight: 500;
    }

    /* Form Styles */
    .login-form {
        margin-top: 40px;
    }

    .form-group {
        margin-bottom: 24px;
    }

    .form-label {
        display: block;
        font-size: 14px;
        font-weight: 600;
        color: #333;
        margin-bottom: 8px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .input-group {
        position: relative;
        background: #f8f9fa;
        border: 2px solid #e9ecef;
        border-radius: 12px;
        padding: 16px 20px 16px 52px;
        transition: all 0.3s ease;
    }

    .input-group:focus-within {
        border-color: #667eea;
        background: white;
        box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
        transform: translateY(-1px);
    }

    .input-icon {
        position: absolute;
        left: 20px;
        top: 50%;
        transform: translateY(-50%);
        color: #6c757d;
        transition: color 0.3s ease;
    }

    .input-group:focus-within .input-icon {
        color: #667eea;
    }

    .form-input {
        width: 100%;
        border: none;
        outline: none;
        font-size: 16px;
        color: #1a1a1a;
        background: transparent;
        font-weight: 500;
        padding: 0;
    }

    .form-input::placeholder {
        color: #999;
        font-weight: 400;
    }

    /* Error Styles */
    .error-container {
        min-height: 24px;
        margin-top: 6px;
    }

    .error-message {
        font-size: 14px;
        color: #dc3545;
        font-weight: 500;
        display: block;
        padding: 4px 0;
    }

    /* Remember Me */
    .remember-container {
        margin: 32px 0;
    }

    .remember-label {
        display: inline-flex;
        align-items: center;
        cursor: pointer;
        user-select: none;
        position: relative;
        padding-left: 36px;
    }

    .remember-checkbox {
        position: absolute;
        opacity: 0;
        cursor: pointer;
        height: 0;
        width: 0;
    }

    .remember-checkmark {
        position: absolute;
        left: 0;
        height: 22px;
        width: 22px;
        background: #f8f9fa;
        border: 2px solid #dee2e6;
        border-radius: 6px;
        transition: all 0.3s ease;
    }

    .remember-label:hover .remember-checkmark {
        border-color: #667eea;
        background: white;
    }

    .remember-checkbox:checked ~ .remember-checkmark {
        background: #667eea;
        border-color: #667eea;
    }

    .remember-checkbox:checked ~ .remember-checkmark::after {
        content: "";
        position: absolute;
        left: 7px;
        top: 3px;
        width: 6px;
        height: 10px;
        border: solid white;
        border-width: 0 2px 2px 0;
        transform: rotate(45deg);
    }

    .remember-text {
        font-size: 15px;
        color: #495057;
        font-weight: 500;
    }

    /* Form Actions */
    .form-actions {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-top: 40px;
        padding-top: 24px;
        border-top: 1px solid #e9ecef;
    }

    .forgot-password {
        font-size: 15px;
        color: #667eea;
        text-decoration: none;
        font-weight: 600;
        transition: all 0.3s ease;
        padding: 8px 0;
        position: relative;
    }

    .forgot-password::after {
        content: '';
        position: absolute;
        bottom: 4px;
        left: 0;
        width: 0;
        height: 2px;
        background: #667eea;
        transition: width 0.3s ease;
    }

    .forgot-password:hover {
        color: #764ba2;
    }

    .forgot-password:hover::after {
        width: 100%;
    }

    /* Login Button */
    .login-button {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border: none;
        border-radius: 12px;
        padding: 16px 32px;
        font-size: 16px;
        font-weight: 700;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 12px;
        transition: all 0.3s ease;
        box-shadow: 0 8px 25px rgba(102, 126, 234, 0.3);
        position: relative;
        overflow: hidden;
    }

    .login-button::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
        transition: left 0.6s ease;
    }

    .login-button:hover::before {
        left: 100%;
    }

    .login-button:hover {
        transform: translateY(-2px);
        box-shadow: 0 12px 35px rgba(102, 126, 234, 0.4);
    }

    .button-icon {
        transition: transform 0.3s ease;
    }

    .login-button:hover .button-icon {
        transform: translateX(4px);
    }

    /* Animations */
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .login-card {
        animation: fadeInUp 0.6s ease-out;
    }

    /* Responsive Design */
    @media (max-width: 640px) {
        .login-card {
            padding: 32px 24px;
            margin: 0 16px;
        }

        .login-title {
            font-size: 28px;
        }

        .form-actions {
            flex-direction: column;
            gap: 20px;
            align-items: stretch;
        }

        .login-button {
            width: 100%;
            justify-content: center;
        }

        .forgot-password {
            text-align: center;
        }
    }

    @media (max-width: 480px) {
        .login-title {
            font-size: 24px;
        }

        .login-subtitle {
            font-size: 14px;
        }

        .input-group {
            padding: 14px 16px 14px 48px;
        }

        .input-icon {
            left: 16px;
        }
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Add focus states to inputs
        const inputs = document.querySelectorAll('.form-input');
        inputs.forEach(input => {
            input.addEventListener('focus', function() {
                this.parentElement.classList.add('focused');
            });
            
            input.addEventListener('blur', function() {
                this.parentElement.classList.remove('focused');
            });
        });

        // Checkbox animation
        const checkboxes = document.querySelectorAll('.remember-checkbox');
        checkboxes.forEach(checkbox => {
            checkbox.addEventListener('change', function() {
                if (this.checked) {
                    this.nextElementSibling.style.transform = 'scale(1.1)';
                    setTimeout(() => {
                        this.nextElementSibling.style.transform = 'scale(1)';
                    }, 200);
                }
            });
        });

        // Form submission loading state
        const form = document.querySelector('.login-form');
        const submitButton = document.querySelector('.login-button');
        
        form.addEventListener('submit', function() {
            const originalContent = submitButton.innerHTML;
            submitButton.innerHTML = `
                <svg class="loading-spinner" width="20" height="20" viewBox="0 0 50 50">
                    <circle cx="25" cy="25" r="20" fill="none" stroke="white" stroke-width="4" stroke-linecap="round">
                        <animateTransform attributeName="transform" type="rotate" from="0 25 25" to="360 25 25" dur="1s" repeatCount="indefinite"/>
                    </circle>
                </svg>
            `;
            submitButton.disabled = true;
            submitButton.style.opacity = '0.8';
        });
    });
</script>