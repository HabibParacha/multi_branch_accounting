<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <title>Login | Tijarat ERP</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Login to Tijarat ERP - Simple Accounting Software">
    
    <!-- Favicon -->
    <link rel="shortcut icon" href="assets/images/favicon.ico">

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        gold: {
                            400: '#f0c14b',
                            500: '#d4a017',
                            600: '#b8860b'
                        },
                        dark: {
                            900: '#0a0a0a',
                            800: '#111111',
                            700: '#1a1a1a',
                            600: '#222222'
                        }
                    }
                }
            }
        }
    </script>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap');
        
        body {
            font-family: 'Inter', system-ui, sans-serif;
            background: #0a0a0a;
        }

        .gradient-gold {
            background: linear-gradient(135deg, #f0c14b 0%, #d4a017 50%, #b8860b 100%);
        }

        .text-gradient-gold {
            background: linear-gradient(135deg, #f0c14b, #ffd700, #d4a017);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .glow-gold {
            box-shadow: 0 0 40px rgba(212, 160, 23, 0.25);
        }

        .card-glow {
            box-shadow: 0 0 60px rgba(212, 160, 23, 0.15),
                        0 25px 50px -12px rgba(0, 0, 0, 0.6);
        }

        .input-focus:focus {
            border-color: #d4a017;
            box-shadow: 0 0 0 3px rgba(212, 160, 23, 0.15);
        }

        /* Subtle animated background */
        .bg-pattern {
            background-image: 
                radial-gradient(circle at 20% 30%, rgba(212, 160, 23, 0.08) 0%, transparent 40%),
                radial-gradient(circle at 80% 70%, rgba(212, 160, 23, 0.06) 0%, transparent 40%);
        }

        /* Password toggle */
        .password-toggle {
            transition: color 0.2s ease;
        }
        .password-toggle:hover {
            color: #f0c14b;
        }
    </style>
</head>

<body class="bg-dark-900 min-h-screen flex items-center justify-center bg-pattern relative">

    <!-- Decorative background elements -->
    <div class="absolute top-0 left-0 w-full h-full overflow-hidden pointer-events-none">
        <div class="absolute -top-40 -left-40 w-96 h-96 bg-gold-500/10 rounded-full blur-3xl"></div>
        <div class="absolute -bottom-40 -right-40 w-96 h-96 bg-gold-500/10 rounded-full blur-3xl"></div>
    </div>

    <div class="container relative z-10 px-4 py-8">
        <div class="max-w-md mx-auto">

            <!-- Logo Section -->
            <div class="text-center mb-8">
                <a href="/" class="inline-block">
                    <!-- Replace with your actual logo if available -->
                    <div class="flex items-center justify-center gap-3 mb-3">
                        <div class="w-14 h-14 rounded-full bg-dark-800 flex items-center justify-center glow-gold">
                            <span class="text-2xl font-bold text-gradient-gold">
                                <img src="{{ asset('assets/images/icon.png') }}" alt="">
                            </span>
                        </div>
                        <div class="text-left">
                            <h1 class="text-2xl font-bold text-white tracking-tight">
                                <span class="text-gradient-gold">Tijarat</span> 
                                <span class="text-white">ERP</span>
                            </h1>
                            <p class="text-xs text-gray-400 tracking-wider uppercase">Accounting Software</p>
                        </div>
                    </div>
                </a>
            </div>

            <!-- Login Card -->
            <div class="bg-dark-800/80 backdrop-blur-xl border border-gold-500/20 rounded-2xl overflow-hidden card-glow">
                
                <!-- Gold accent top bar -->
                <div class="h-1.5 gradient-gold"></div>

                <div class="p-8">
                    <!-- Header -->
                    <div class="text-center mb-8">
                        <h2 class="text-2xl font-bold text-white mb-2">Welcome Back</h2>
                        <p class="text-gray-400 text-sm">Sign in to continue to Tijarat ERP</p>
                    </div>

                    <!-- Session Status -->
                    @if (session('status'))
                        <div class="mb-6 p-3 rounded-lg bg-green-500/10 border border-green-500/30 text-green-400 text-sm text-center">
                            {{ session('status') }}
                        </div>
                    @endif

                    <!-- Login Form -->
                    <form method="POST" action="{{ route('login') }}" class="space-y-5">
                        @csrf

                        <!-- Email -->
                        <div>
                            <label for="email" class="block text-sm font-medium text-gray-300 mb-2">
                                Email Address
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                                    <svg class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                    </svg>
                                </div>
                                <input 
                                    type="email" 
                                    name="email" 
                                    id="email"
                                    value="{{ old('email') }}"
                                    required
                                    autofocus
                                    autocomplete="username"
                                    placeholder="Enter your email"
                                    class="w-full pl-11 pr-4 py-3 bg-dark-900/80 border border-gray-700 rounded-xl text-white placeholder-gray-500 focus:outline-none input-focus transition-all duration-200"
                                >
                            </div>
                            @error('email')
                                <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Password -->
                        <div>
                            <div class="flex items-center justify-between mb-2">
                                <label for="password" class="block text-sm font-medium text-gray-300">
                                    Password
                                </label>
                                @if (Route::has('password.request'))
                                    <a href="{{ route('password.request') }}" class="text-xs text-gold-400 hover:text-gold-300 transition-colors">
                                        Forgot password?
                                    </a>
                                @endif
                            </div>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                                    <svg class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                                    </svg>
                                </div>
                                <input 
                                    type="password" 
                                    name="password" 
                                    id="password"
                                    required
                                    autocomplete="current-password"
                                    placeholder="Enter your password"
                                    class="w-full pl-11 pr-12 py-3 bg-dark-900/80 border border-gray-700 rounded-xl text-white placeholder-gray-500 focus:outline-none input-focus transition-all duration-200"
                                >
                                <button 
                                    type="button" 
                                    id="togglePassword"
                                    class="absolute inset-y-0 right-0 pr-3.5 flex items-center password-toggle text-gray-500"
                                >
                                    <svg id="eyeIcon" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                    </svg>
                                </button>
                            </div>
                            @error('password')
                                <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Remember Me -->
                        <div class="flex items-center">
                            <input 
                                type="checkbox" 
                                name="remember" 
                                id="remember_me"
                                class="w-4 h-4 rounded border-gray-600 bg-dark-900 text-gold-500 focus:ring-gold-500 focus:ring-offset-dark-800"
                            >
                            <label for="remember_me" class="ml-2.5 text-sm text-gray-400 cursor-pointer select-none">
                                Remember me
                            </label>
                        </div>

                        <!-- Submit Button -->
                        <button 
                            type="submit"
                            class="w-full py-3.5 px-4 gradient-gold text-dark-900 font-semibold rounded-xl hover:opacity-90 focus:outline-none focus:ring-2 focus:ring-gold-400 focus:ring-offset-2 focus:ring-offset-dark-800 transition-all duration-200 transform hover:scale-[1.02] active:scale-[0.98] shadow-lg shadow-gold-500/20"
                        >
                            Log In
                        </button>
                    </form>

                    {{-- Demo Accounts (only when DEMO_LOGIN=true) --}}
                    @if ($demoUsers->isNotEmpty())
                        <div class="mt-6 pt-6 border-t border-gray-700">
                            <div class="flex items-center justify-between mb-3">
                                <p class="text-sm font-medium text-gray-300">Demo Accounts</p>
                                <p class="text-xs text-gray-400">Password: <span class="font-semibold text-gold-400">{{ $demoPassword }}</span></p>
                            </div>

                            <div class="space-y-2">
                                @foreach ($demoUsers as $demoUser)
                                    <button
                                        type="button"
                                        data-email="{{ $demoUser->email }}"
                                        class="demo-login w-full flex items-center justify-between px-4 py-2.5 bg-dark-900/80 border border-gray-700 rounded-xl text-left hover:border-gold-500 focus:outline-none input-focus transition-all duration-200"
                                    >
                                        <span>
                                            <span class="block text-sm font-medium text-white">{{ $demoUser->branch?->name ?? 'Super Admin' }}</span>
                                            <span class="block text-xs text-gray-400">{{ $demoUser->email }}</span>
                                        </span>
                                        <span class="text-xs font-semibold text-gold-400">Log In</span>
                                    </button>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Footer -->
            <div class="mt-8 text-center">
                <p class="text-gray-500 text-sm">
                    © <span id="year"></span> Tijarat ERP. 
                    <span class="text-gray-400">Developed by Habib Ahmad Paracha</span>
                </p>
            </div>
        </div>
    </div>

    <script>
        // Set current year
        document.getElementById('year').textContent = new Date().getFullYear();

        // Password visibility toggle
        const togglePassword = document.getElementById('togglePassword');
        const passwordInput = document.getElementById('password');
        const eyeIcon = document.getElementById('eyeIcon');

        togglePassword.addEventListener('click', function () {
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            
            if (type === 'text') {
                eyeIcon.innerHTML = `
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>
                `;
            } else {
                eyeIcon.innerHTML = `
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                `;
            }
        });

        @if ($demoUsers->isNotEmpty())
        // Demo accounts: fill the form and log in
        document.querySelectorAll('.demo-login').forEach(function (button) {
            button.addEventListener('click', function () {
                document.getElementById('email').value = button.dataset.email;
                passwordInput.value = @json($demoPassword);
                passwordInput.form.submit();
            });
        });
        @endif
    </script>
</body>
</html>