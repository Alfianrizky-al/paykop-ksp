<x-guest-layout>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Outfit:wght@600;700;800&display=swap');

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html, body {
            font-family: 'Inter', sans-serif;
            color: #1a1a1a;
            background: linear-gradient(135deg, #f5f7fa 0%, #f0f2f7 100%);
            min-height: 100vh;
        }

        /* ============================================
           LAYOUT CONTAINER
           ============================================ */

        .login-container {
            display: flex;
            min-height: 100vh;
            align-items: stretch;
        }

        /* Left Panel - Desktop Only */
        .login-left-panel {
            flex: 1;
            background: linear-gradient(135deg, #2d3748 0%, #1a202c 100%);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 60px 60px;
            color: white;
            position: relative;
            overflow: hidden;
        }

        .login-left-panel::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -20%;
            width: 500px;
            height: 500px;
            background: radial-gradient(circle, rgba(99, 179, 237, 0.1) 0%, transparent 70%);
            border-radius: 50%;
        }

        .login-left-panel::after {
            content: '';
            position: absolute;
            bottom: -30%;
            left: -10%;
            width: 400px;
            height: 400px;
            background: radial-gradient(circle, rgba(99, 179, 237, 0.08) 0%, transparent 70%);
            border-radius: 50%;
        }

        .login-left-content {
            position: relative;
            z-index: 1;
        }

        .login-logo {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 60px;
            font-size: 24px;
            font-weight: 700;
            font-family: 'Outfit', sans-serif;
            letter-spacing: -0.5px;
        }

        .login-logo-icon {
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, #63b3ed 0%, #4299e1 100%);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
        }

        .login-left-title {
            font-size: 42px;
            font-weight: 800;
            line-height: 1.2;
            margin-bottom: 20px;
            font-family: 'Outfit', sans-serif;
            letter-spacing: -1px;
        }

        .login-left-subtitle {
            font-size: 18px;
            color: rgba(255, 255, 255, 0.7);
            line-height: 1.6;
            margin-bottom: 0;
        }

        .login-left-footer {
            position: relative;
            z-index: 1;
            font-size: 12px;
            color: rgba(255, 255, 255, 0.5);
        }

        /* ============================================
           RIGHT PANEL - LOGIN FORM
           ============================================ */

        .login-right-panel {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 20px;
            background: white;
        }

        .login-form-container {
            width: 100%;
            max-width: 400px;
        }

        /* ============================================
           FORM ELEMENTS
           ============================================ */

        .form-header {
            margin-bottom: 36px;
            text-align: center;
        }

        .form-header-title {
            font-size: 28px;
            font-weight: 700;
            font-family: 'Outfit', sans-serif;
            color: #1a1a1a;
            margin-bottom: 8px;
            letter-spacing: -0.5px;
        }

        .form-header-subtitle {
            font-size: 14px;
            color: #6b7280;
            font-weight: 500;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: #1f2937;
            margin-bottom: 8px;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }

        .form-input-wrapper {
            position: relative;
            display: flex;
            align-items: center;
        }

        .form-input-icon {
            position: absolute;
            left: 14px;
            width: 20px;
            height: 20px;
            color: #9ca3af;
            pointer-events: none;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .form-input {
            width: 100%;
            padding: 12px 14px 12px 44px;
            border: 1.5px solid #e5e7eb;
            border-radius: 10px;
            font-size: 14px;
            color: #1f2937;
            background: #fafbfc;
            transition: all 0.25s ease;
            font-family: 'Inter', sans-serif;
            font-weight: 500;
        }

        .form-input::placeholder {
            color: #d1d5db;
            font-weight: 400;
        }

        .form-input:focus {
            outline: none;
            border-color: #63b3ed;
            background: white;
            box-shadow: 0 0 0 3px rgba(99, 179, 237, 0.08), inset 0 1px 0 rgba(0, 0, 0, 0.03);
        }

        .form-input.error {
            border-color: #ef4444;
            background: #fef2f2;
        }

        .form-input.error:focus {
            box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.08), inset 0 1px 0 rgba(0, 0, 0, 0.03);
        }

        .form-error-message {
            font-size: 12px;
            color: #dc2626;
            margin-top: 6px;
            display: flex;
            align-items: center;
            gap: 4px;
            animation: slideDown 0.25s ease;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-8px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .toggle-password-btn {
            position: absolute;
            right: 12px;
            background: none;
            border: none;
            cursor: pointer;
            color: #9ca3af;
            transition: color 0.25s ease;
            padding: 6px;
            display: flex;
            align-items: center;
            justify-content: center;
            width: 32px;
            height: 32px;
        }

        .toggle-password-btn:hover {
            color: #63b3ed;
        }

        .toggle-password-btn svg {
            width: 18px;
            height: 18px;
        }

        /* ============================================
           FORM FOOTER (Remember & Forgot)
           ============================================ */

        .form-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 24px;
            gap: 12px;
        }

        .form-footer-left {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .form-checkbox {
            width: 18px;
            height: 18px;
            cursor: pointer;
            accent-color: #63b3ed;
        }

        .form-checkbox-label {
            font-size: 13px;
            color: #6b7280;
            font-weight: 500;
            cursor: pointer;
            user-select: none;
        }

        .form-footer-right {
            margin-left: auto;
        }

        .form-forgot-link {
            font-size: 13px;
            color: #63b3ed;
            text-decoration: none;
            font-weight: 600;
            transition: color 0.25s ease;
        }

        .form-forgot-link:hover {
            color: #4299e1;
        }

        /* ============================================
           BUTTONS
           ============================================ */

        .form-submit-btn {
            width: 100%;
            padding: 14px 20px;
            background: linear-gradient(135deg, #63b3ed 0%, #4299e1 100%);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 700;
            font-family: 'Inter', sans-serif;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 12px rgba(99, 179, 237, 0.3);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            letter-spacing: 0.3px;
        }

        .form-submit-btn:hover:not(:disabled) {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(99, 179, 237, 0.4);
        }

        .form-submit-btn:active:not(:disabled) {
            transform: translateY(0);
        }

        .form-submit-btn:disabled {
            opacity: 0.6;
            cursor: not-allowed;
        }

        .spinner {
            width: 16px;
            height: 16px;
            border: 2px solid rgba(255, 255, 255, 0.3);
            border-top-color: white;
            border-radius: 50%;
            animation: spin 0.8s linear infinite;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        /* ============================================
           ALERTS & MESSAGES
           ============================================ */

        .form-alert {
            padding: 12px 16px;
            border-radius: 8px;
            font-size: 13px;
            margin-bottom: 20px;
            display: flex;
            align-items: flex-start;
            gap: 10px;
            animation: slideDown 0.3s ease;
        }

        .form-alert-success {
            background: #ecfdf5;
            border: 1px solid #d1fae5;
            color: #065f46;
        }

        .form-alert-error {
            background: #fef2f2;
            border: 1px solid #fee2e2;
            color: #991b1b;
        }

        .form-alert svg {
            width: 18px;
            height: 18px;
            flex-shrink: 0;
            margin-top: 1px;
        }

        /* ============================================
           RESPONSIVE DESIGN
           ============================================ */

        @media (max-width: 768px) {
            .login-container {
                flex-direction: column;
            }

            .login-left-panel {
                display: none;
            }

            .login-right-panel {
                min-height: 100vh;
                padding: 40px 20px;
            }

            .login-form-container {
                width: 100%;
                max-width: 100%;
            }

            .form-header-title {
                font-size: 24px;
            }

            .form-submit-btn {
                padding: 12px 20px;
                font-size: 13px;
            }
        }

        @media (max-width: 480px) {
            .login-right-panel {
                padding: 30px 16px;
            }

            .form-header {
                margin-bottom: 28px;
            }

            .form-header-title {
                font-size: 22px;
            }

            .form-group {
                margin-bottom: 18px;
            }

            .form-input {
                padding: 11px 12px 11px 40px;
                font-size: 16px; /* Prevent zoom on iOS */
            }

            .form-footer {
                flex-direction: column;
                align-items: flex-start;
                gap: 12px;
            }

            .form-footer-right {
                margin-left: 0;
            }

            .form-input-icon {
                left: 12px;
            }

            .toggle-password-btn {
                right: 8px;
            }
        }

        /* ============================================
           ANIMATIONS
           ============================================ */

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

        .fade-in-up {
            animation: fadeInUp 0.5s ease-out forwards;
            opacity: 0;
        }

        .delay-1 { animation-delay: 0.1s; }
        .delay-2 { animation-delay: 0.2s; }
        .delay-3 { animation-delay: 0.3s; }
        .delay-4 { animation-delay: 0.4s; }
        .delay-5 { animation-delay: 0.5s; }

        /* ============================================
           ACCESSIBILITY
           ============================================ */

        @media (prefers-reduced-motion: reduce) {
            * {
                animation-duration: 0.01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: 0.01ms !important;
            }
        }

        :focus-visible {
            outline: 2px solid #63b3ed;
            outline-offset: 2px;
        }
    </style>

    <div class="login-container">
        <!-- Left Panel -->
        <div class="login-left-panel">
            <div class="login-left-content fade-in-up">
                <div class="login-logo">
                    <div class="login-logo-icon">💳</div>
                    <span>Koperasi</span>
                </div>
                <h1 class="login-left-title">Kelola Penggajian dengan Mudah</h1>
                <p class="login-left-subtitle">Sistem manajemen penggajian & bonus berbasis target nasabah. Transparan, akurat, dan terpercaya untuk koperasi modern.</p>
            </div>
            <div class="login-left-footer">
                &copy; 2024 Sistem Penggajian Koperasi. Semua hak dilindungi.
            </div>
        </div>

        <!-- Right Panel -->
        <div class="login-right-panel">
            <div class="login-form-container fade-in-up delay-2" x-data="loginForm()">
                <!-- Form Header -->
                <div class="form-header">
                    <h2 class="form-header-title">Masuk Akun</h2>
                    <p class="form-header-subtitle">Gunakan email atau username untuk masuk</p>
                </div>

                <!-- Status Alert -->
                @if ($status = session('status'))
                    <div class="form-alert form-alert-success fade-in-up delay-1">
                        <svg fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                        </svg>
                        <span>{{ $status }}</span>
                    </div>
                @endif

                <!-- Login Form -->
                <form method="POST" action="{{ route('login') }}" @submit.prevent="handleSubmit">
                    @csrf

                    <!-- Email Field -->
                    <div class="form-group fade-in-up delay-1">
                        <label for="email" class="form-label">Email atau Username</label>
                        <div class="form-input-wrapper">
                            <span class="form-input-icon">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                </svg>
                            </span>
                            <input 
                                type="email" 
                                id="email" 
                                name="email" 
                                value="{{ old('email') }}"
                                required 
                                autofocus 
                                autocomplete="email"
                                placeholder="user@example.com"
                                class="form-input @error('email') error @enderror"
                                @input="clearError('email')"
                            >
                        </div>
                        @error('email')
                            <div class="form-error-message">
                                <svg fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M18.101 12.93a1 1 0 00-1.414-1.414L10 14.586 7.313 11.9a1 1 0 00-1.414 1.414l3.5 3.5a1 1 0 001.414 0l8.2-8.2z" clip-rule="evenodd"></path>
                                </svg>
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <!-- Password Field -->
                    <div class="form-group fade-in-up delay-2">
                        <label for="password" class="form-label">Password</label>
                        <div class="form-input-wrapper">
                            <span class="form-input-icon">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                                </svg>
                            </span>
                            <input 
                                type="password" 
                                id="password" 
                                name="password" 
                                required 
                                autocomplete="current-password"
                                placeholder="••••••••"
                                class="form-input @error('password') error @enderror"
                                :type="showPassword ? 'text' : 'password'"
                                x-ref="passwordInput"
                                @input="clearError('password')"
                            >
                            <button 
                                type="button" 
                                @click="togglePassword()"
                                class="toggle-password-btn"
                                tabindex="-1"
                                aria-label="Toggle password visibility"
                            >
                                <svg x-show="!showPassword" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                </svg>
                                <svg x-show="showPassword" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-4.803m5.596-3.856a3.375 3.375 0 11-4.753 4.753m4.753-4.753L3.596 3.596"></path>
                                </svg>
                            </button>
                        </div>
                        @error('password')
                            <div class="form-error-message">
                                <svg fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M18.101 12.93a1 1 0 00-1.414-1.414L10 14.586 7.313 11.9a1 1 0 00-1.414 1.414l3.5 3.5a1 1 0 001.414 0l8.2-8.2z" clip-rule="evenodd"></path>
                                </svg>
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <!-- Remember & Forgot -->
                    <div class="form-footer fade-in-up delay-3">
                        <label class="form-footer-left">
                            <input 
                                type="checkbox" 
                                name="remember" 
                                id="remember"
                                class="form-checkbox"
                            >
                            <span class="form-checkbox-label">Ingat saya</span>
                        </label>
                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}" class="form-forgot-link">
                                Lupa password?
                            </a>
                        @endif
                    </div>

                    <!-- Submit Button -->
                    <button 
                        type="submit" 
                        :disabled="loading"
                        class="form-submit-btn fade-in-up delay-4"
                    >
                        <span x-show="!loading" class="flex items-center gap-2">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                            </svg>
                            Masuk Sekarang
                        </span>
                        <span x-show="loading" class="flex items-center gap-2">
                            <div class="spinner"></div>
                            Memproses...
                        </span>
                    </button>
                </form>

                <!-- Demo Credentials -->
                <div class="form-alert form-alert-success fade-in-up delay-5" style="margin-top: 24px; margin-bottom: 0; font-size: 12px;">
                    <svg fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd"></path>
                    </svg>
                    <div>
                        <div style="font-weight: 600; margin-bottom: 4px;">Demo: admin@koperasi.com / password123</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function loginForm() {
            return {
                showPassword: false,
                loading: false,
                errors: {},

                togglePassword() {
                    this.showPassword = !this.showPassword;
                },

                clearError(field) {
                    delete this.errors[field];
                },

                async handleSubmit() {
                    this.loading = true;
                    // Simulasi delay untuk UX feedback
                    await new Promise(resolve => setTimeout(resolve, 300));
                    this.$el.submit();
                }
            }
        }
    </script>
</x-guest-layout>