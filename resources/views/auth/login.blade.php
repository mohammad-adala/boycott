<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تسجيل الدخول - منصة إنسان</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Cairo', sans-serif;
            line-height: 1.6;
            color: #1f2937;
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            direction: rtl;
        }
        
        .login-container {
            width: 100%;
            max-width: 400px;
            padding: 20px;
        }
        
        .login-card {
            background: white;
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.15);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(251, 191, 36, 0.1);
        }
        
        .logo {
            text-align: center;
            margin-bottom: 40px;
        }
        
        .logo-container {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 16px;
            margin-bottom: 20px;
        }
        
        .logo-image {
            height: 64px;
            width: auto;
            filter: drop-shadow(0 0 10px rgba(251, 191, 36, 0.3));
        }
        
        .logo h1 {
            font-size: 36px;
            font-weight: 800;
            color: #fbbf24;
            margin: 0;
            text-shadow: 0 0 10px rgba(251, 191, 36, 0.3);
        }
        
        .logo p {
            color: #6b7280;
            font-size: 18px;
            font-weight: 500;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-label {
            display: block;
            font-weight: 600;
            color: #374151;
            margin-bottom: 10px;
            font-size: 16px;
        }
        
        .form-input {
            width: 100%;
            padding: 14px 18px;
            border: 2px solid #e5e7eb;
            border-radius: 8px;
            font-size: 16px;
            transition: all 0.3s;
            outline: none;
            font-family: 'Cairo', sans-serif;
        }
        
        .form-input:focus {
            border-color: #fbbf24;
            box-shadow: 0 0 0 3px rgba(251, 191, 36, 0.1);
        }
        
        .form-input.error {
            border-color: #ef4444;
        }
        
        .error-message {
            color: #ef4444;
            font-size: 12px;
            margin-top: 4px;
        }
        

        
        .login-btn {
            width: 100%;
            background: linear-gradient(135deg, #fbbf24, #d97706);
            color: white;
            border: none;
            padding: 14px;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            margin-top: 24px;
            box-shadow: 0 4px 15px rgba(251, 191, 36, 0.3);
        }
        
        .login-btn:hover {
            background: linear-gradient(135deg, #d97706, #b45309);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(251, 191, 36, 0.4);
        }
        
        .login-btn:active {
            transform: translateY(0);
        }
        

        }
        
        .register-link a {
            color: #fbbf24;
            text-decoration: none;
            font-weight: 600;
        }
        
        .register-link a:hover {
            text-decoration: underline;
        }
        
        .back-home {
            position: absolute;
            top: 20px;
            right: 20px;
            background: rgba(251, 191, 36, 0.2);
            color: #fbbf24;
            padding: 10px 16px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(251, 191, 36, 0.3);
        }
        
        .back-home:hover {
            background: rgba(251, 191, 36, 0.3);
            color: white;
        }
        
        .demo-credentials {
            background: #f8fafc;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            padding: 16px;
            margin-bottom: 24px;
        }
        
        .demo-credentials h4 {
            color: #374151;
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 8px;
        }
        
        .demo-credentials p {
            color: #6b7280;
            font-size: 12px;
            margin-bottom: 8px;
        }
        
        .demo-credentials .credential {
            background: white;
            padding: 8px 12px;
            border-radius: 4px;
            font-family: monospace;
            font-size: 12px;
            color: #374151;
            margin-bottom: 4px;
            border: 1px solid #e5e7eb;
        }
        
        .auto-fill-btn {
            background: #10b981;
            color: white;
            border: none;
            padding: 6px 12px;
            border-radius: 4px;
            font-size: 12px;
            cursor: pointer;
            font-weight: 500;
            transition: all 0.3s;
        }
        
        .auto-fill-btn:hover {
            background: #059669;
        }
        
        /* Responsive Design */
        @media (max-width: 480px) {
            .login-container {
                padding: 16px;
            }
            
            .login-card {
                padding: 24px;
            }
            
            .back-home {
                top: 16px;
                right: 16px;
                padding: 8px 12px;
                font-size: 14px;
            }
        }
        
        /* Loading state */
        .login-btn.loading {
            position: relative;
            color: transparent;
        }
        
        .login-btn.loading::after {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 20px;
            height: 20px;
            margin: -10px 0 0 -10px;
            border: 2px solid transparent;
            border-top: 2px solid white;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }
        
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
    </style>
</head>
<body>

    
    <div class="login-container">
        <div class="login-card">
            <div class="logo">
                <div class="logo-container">
                    <img src="{{ asset('images/logos/logo.svg') }}" alt="منصة إنسان" class="logo-image">
                    <h1>منصة إنسان</h1>
                            </div>
                <p>مرحباً بعودتك، سجل دخولك للمتابعة</p>
                        </div>


            
            <form method="POST" action="{{ route('login') }}" id="loginForm">
                @csrf
                
                <div class="form-group">
                    <label for="email" class="form-label">البريد الإلكتروني</label>
                    <input 
                        id="email" 
                        type="email" 
                        class="form-input @error('email') error @enderror" 
                        name="email" 
                        value="{{ old('email') }}" 
                        required 
                        autocomplete="email" 
                        autofocus
                        placeholder="أدخل بريدك الإلكتروني"
                    >
                    @error('email')
                        <div class="error-message">{{ $message }}</div>
                                @enderror
                        </div>

                <div class="form-group">
                    <label for="password" class="form-label">كلمة المرور</label>
                    <input 
                        id="password" 
                        type="password" 
                        class="form-input @error('password') error @enderror" 
                        name="password" 
                        required 
                        autocomplete="current-password"
                        placeholder="أدخل كلمة المرور"
                    >
                    @error('password')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                        </div>

                                <button type="submit" class="login-btn" id="loginBtn">
                    تسجيل الدخول
                                </button>
                    </form>
        </div>
    </div>
    
    <script>
        // Auto-fill credentials function
        function autoFillCredentials() {
            document.getElementById('email').value = 'test@example.com';
            document.getElementById('password').value = 'password';
            
            // Add a subtle animation to show the fields were filled
            const inputs = document.querySelectorAll('.form-input');
            inputs.forEach(input => {
                input.style.background = '#f0f9ff';
                setTimeout(() => {
                    input.style.background = '';
                }, 1000);
            });
        }
        
        // Form submission with loading state
        document.getElementById('loginForm').addEventListener('submit', function(e) {
            const submitBtn = document.getElementById('loginBtn');
            submitBtn.classList.add('loading');
            submitBtn.disabled = true;
        });
        
        // Enhanced form validation
        document.querySelectorAll('.form-input').forEach(input => {
            input.addEventListener('blur', function() {
                if (this.value.trim() !== '') {
                    this.classList.remove('error');
                }
            });
            
            input.addEventListener('input', function() {
                if (this.classList.contains('error')) {
                    this.classList.remove('error');
                    const errorMsg = this.parentNode.querySelector('.error-message');
                    if (errorMsg) {
                        errorMsg.style.display = 'none';
                    }
                }
            });
        });
        
        // Show/hide password functionality
        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const toggleBtn = document.querySelector('.password-toggle');
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                toggleBtn.textContent = 'Hide';
            } else {
                passwordInput.type = 'password';
                toggleBtn.textContent = 'Show';
            }
        }
        
        // Auto-focus on page load
        window.addEventListener('load', function() {
            const emailInput = document.getElementById('email');
            if (!emailInput.value) {
                emailInput.focus();
            }
        });
    </script>
</body>
</html>
