<x-guest-layout>
    <div class="register-container">
        <div class="register-card">
            <div class="register-header">
                <h1 class="register-title">Create Account</h1>
                <p class="register-subtitle">Join our community today</p>
            </div>

            <form method="POST" action="{{ route('register') }}" class="register-form">
                @csrf

                <!-- Name -->
                <div class="form-group">
                    <label for="name" class="form-label">Full Name</label>
                    <div class="input-group">
                        <div class="input-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                <circle cx="12" cy="7" r="4"></circle>
                            </svg>
                        </div>
                        <input 
                            id="name" 
                            class="form-input" 
                            type="text" 
                            name="name" 
                            :value="old('name')" 
                            required 
                            autofocus 
                            autocomplete="name" 
                            placeholder="Enter your full name"
                        />
                    </div>
                    <div class="error-container">
                        <x-input-error :messages="$errors->get('name')" class="error-message" />
                    </div>
                </div>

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
                            autocomplete="new-password" 
                            placeholder="Create a secure password"
                        />
                    </div>
                    <div class="error-container">
                        <x-input-error :messages="$errors->get('password')" class="error-message" />
                    </div>
                </div>

                <!-- Confirm Password -->
                <div class="form-group">
                    <label for="password_confirmation" class="form-label">Confirm Password</label>
                    <div class="input-group">
                        <div class="input-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                                <polyline points="22 4 12 14.01 9 11.01"></polyline>
                            </svg>
                        </div>
                        <input 
                            id="password_confirmation" 
                            class="form-input"
                            type="password"
                            name="password_confirmation" 
                            required 
                            autocomplete="new-password" 
                            placeholder="Confirm your password"
                        />
                    </div>
                    <div class="error-container">
                        <x-input-error :messages="$errors->get('password_confirmation')" class="error-message" />
                    </div>
                </div>

                <!-- Role Selection -->
                <div class="form-group">
                    <label for="role" class="form-label">Join As</label>
                    <div class="select-group">
                        <div class="select-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                                <circle cx="9" cy="7" r="4"></circle>
                                <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                                <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                            </svg>
                        </div>
                        <select id="role" name="role" class="role-select" required>
                            <option value="">Select your role...</option>
                            <option value="user">🎬 Viewer (Watch videos)</option>
                            <option value="creator">🎥 Content Creator (Upload videos)</option>
                        </select>
                    </div>
                    <div class="error-container">
                        <x-input-error :messages="$errors->get('role')" class="error-message" />
                    </div>
                    <p class="role-hint">
                        * Admin accounts can only be created by existing administrators
                    </p>
                </div>

                <div class="form-actions">
                    <a class="login-link" href="{{ route('login') }}">
                        {{ __('Already registered?') }}
                    </a>

                    <button type="submit" class="register-button">
                        {{ __('Create Account') }}
                        <svg class="button-icon" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                            <circle cx="8.5" cy="7" r="4"></circle>
                            <line x1="20" y1="8" x2="20" y2="14"></line>
                            <line x1="23" y1="11" x2="17" y2="11"></line>
                        </svg>
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-guest-layout>

<style>
    /* Base Styles */
    .register-container {
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 20px;
        background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        position: relative;
    }

    .register-container::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: 
            radial-gradient(circle at 20% 30%, rgba(255, 255, 255, 0.1) 0%, transparent 50%),
            radial-gradient(circle at 80% 70%, rgba(255, 255, 255, 0.1) 0%, transparent 50%);
    }

    .register-card {
        background: white;
        border-radius: 24px;
        padding: 48px 40px;
        width: 100%;
        max-width: 480px;
        box-shadow: 0 25px 80px rgba(0, 0, 0, 0.15);
        position: relative;
        z-index: 1;
        border: 1px solid rgba(255, 255, 255, 0.5);
        backdrop-filter: blur(10px);
        transform: translateY(0);
        transition: transform 0.4s cubic-bezier(0.4, 0, 0.2, 1), 
                    box-shadow 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .register-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 30px 100px rgba(0, 0, 0, 0.2);
    }

    /* Header Styles */
    .register-header {
        text-align: center;
        margin-bottom: 40px;
    }

    .register-title {
        font-size: 36px;
        font-weight: 800;
        color: #1a1a1a;
        margin-bottom: 8px;
        letter-spacing: -0.5px;
        background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .register-subtitle {
        font-size: 16px;
        color: #666;
        margin: 0;
        font-weight: 500;
    }

    /* Form Styles */
    .register-form {
        margin-top: 40px;
    }

    .form-group {
        margin-bottom: 28px;
    }

    .form-label {
        display: block;
        font-size: 14px;
        font-weight: 600;
        color: #333;
        margin-bottom: 10px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .input-group {
        position: relative;
        background: #f8f9fa;
        border: 2px solid #e9ecef;
        border-radius: 14px;
        padding: 16px 20px 16px 56px;
        transition: all 0.3s ease;
    }

    .input-group:focus-within {
        border-color: #f5576c;
        background: white;
        box-shadow: 0 0 0 4px rgba(245, 87, 108, 0.1);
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
        color: #f5576c;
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

    /* Role Select Styles */
    .select-group {
        position: relative;
        background: #f8f9fa;
        border: 2px solid #e9ecef;
        border-radius: 14px;
        padding: 0 20px 0 56px;
        transition: all 0.3s ease;
    }

    .select-group:focus-within {
        border-color: #f5576c;
        background: white;
        box-shadow: 0 0 0 4px rgba(245, 87, 108, 0.1);
        transform: translateY(-1px);
    }

    .select-icon {
        position: absolute;
        left: 20px;
        top: 50%;
        transform: translateY(-50%);
        color: #6c757d;
        transition: color 0.3s ease;
    }

    .select-group:focus-within .select-icon {
        color: #f5576c;
    }

    .role-select {
        width: 100%;
        height: 56px;
        border: none;
        outline: none;
        font-size: 16px;
        color: #1a1a1a;
        background: transparent;
        font-weight: 500;
        cursor: pointer;
        -webkit-appearance: none;
        -moz-appearance: none;
        appearance: none;
        padding-right: 40px;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='24' height='24' viewBox='0 0 24 24' fill='none' stroke='%236c757d' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 16px center;
        background-size: 16px;
    }

    .role-select:focus {
        outline: none;
    }

    .role-select option {
        background: white;
        color: #1a1a1a;
        padding: 12px;
    }

    .role-hint {
        font-size: 13px;
        color: #6c757d;
        margin-top: 8px;
        font-style: italic;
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

    /* Form Actions */
    .form-actions {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-top: 40px;
        padding-top: 24px;
        border-top: 1px solid #e9ecef;
    }

    .login-link {
        font-size: 15px;
        color: #f5576c;
        text-decoration: none;
        font-weight: 600;
        transition: all 0.3s ease;
        padding: 8px 0;
        position: relative;
    }

    .login-link::after {
        content: '';
        position: absolute;
        bottom: 4px;
        left: 0;
        width: 0;
        height: 2px;
        background: #f5576c;
        transition: width 0.3s ease;
    }

    .login-link:hover {
        color: #f093fb;
    }

    .login-link:hover::after {
        width: 100%;
    }

    /* Register Button */
    .register-button {
        background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        color: white;
        border: none;
        border-radius: 14px;
        padding: 16px 32px;
        font-size: 16px;
        font-weight: 700;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 12px;
        transition: all 0.3s ease;
        box-shadow: 0 8px 25px rgba(245, 87, 108, 0.3);
        position: relative;
        overflow: hidden;
    }

    .register-button::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
        transition: left 0.6s ease;
    }

    .register-button:hover::before {
        left: 100%;
    }

    .register-button:hover {
        transform: translateY(-2px);
        box-shadow: 0 12px 35px rgba(245, 87, 108, 0.4);
    }

    .button-icon {
        transition: transform 0.3s ease;
    }

    .register-button:hover .button-icon {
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

    .register-card {
        animation: fadeInUp 0.6s ease-out;
    }

    /* Responsive Design */
    @media (max-width: 640px) {
        .register-card {
            padding: 32px 24px;
            margin: 0 16px;
        }

        .register-title {
            font-size: 30px;
        }

        .form-actions {
            flex-direction: column;
            gap: 20px;
            align-items: stretch;
        }

        .register-button {
            width: 100%;
            justify-content: center;
        }

        .login-link {
            text-align: center;
        }
    }

    @media (max-width: 480px) {
        .register-title {
            font-size: 26px;
        }

        .register-subtitle {
            font-size: 14px;
        }

        .input-group,
        .select-group {
            padding: 14px 16px 14px 52px;
        }

        .input-icon,
        .select-icon {
            left: 16px;
        }
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Add focus states to inputs
        const inputs = document.querySelectorAll('.form-input, .role-select');
        inputs.forEach(input => {
            input.addEventListener('focus', function() {
                if (this.classList.contains('form-input')) {
                    this.parentElement.classList.add('focused');
                } else {
                    this.parentElement.parentElement.classList.add('focused');
                }
            });
            
            input.addEventListener('blur', function() {
                if (this.classList.contains('form-input')) {
                    this.parentElement.classList.remove('focused');
                } else {
                    this.parentElement.parentElement.classList.remove('focused');
                }
            });
        });

        // Form submission loading state
        const form = document.querySelector('.register-form');
        const submitButton = document.querySelector('.register-button');
        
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

        // Password strength indicator (visual only)
        const passwordInput = document.getElementById('password');
        passwordInput.addEventListener('input', function() {
            const value = this.value;
            if (value.length > 0) {
                this.parentElement.style.borderColor = value.length >= 8 ? '#28a745' : '#dc3545';
            }
        });
    });
</script>