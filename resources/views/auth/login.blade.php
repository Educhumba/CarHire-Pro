<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Login - {{ config('app.name', 'CarHire Pro') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-gray-50 dark:bg-gray-900 text-gray-900 dark:text-gray-100 min-h-screen flex selection:bg-indigo-500 selection:text-white">

    <!-- Split Layout Container -->
    <div class="flex w-full min-h-screen">

        <!-- Left Side: Hero Panel (Hidden on smaller screens, shown on lg and up) -->
        <div class="relative hidden lg:flex lg:w-1/2 flex-col justify-between overflow-hidden bg-gradient-to-br from-slate-900 via-indigo-950 to-purple-950">
            <!-- Animated Background Gradient Circles -->
            <div class="absolute top-0 left-0 w-full h-full overflow-hidden opacity-30 pointer-events-none">
                <div class="absolute top-[-10%] left-[-10%] w-96 h-96 bg-indigo-600 rounded-full mix-blend-multiply filter blur-3xl opacity-70 animate-blob"></div>
                <div class="absolute top-[20%] right-[-10%] w-96 h-96 bg-purple-600 rounded-full mix-blend-multiply filter blur-3xl opacity-70 animate-blob animation-delay-2000"></div>
                <div class="absolute bottom-[-20%] left-[20%] w-96 h-96 bg-blue-600 rounded-full mix-blend-multiply filter blur-3xl opacity-70 animate-blob animation-delay-4000"></div>
            </div>

            <!-- Background Image Overlay (Car related) -->
            <div class="absolute inset-0 bg-[url('https://images.unsplash.com/photo-1503376713554-159e13b825dd?q=80&w=2070&auto=format&fit=crop')] bg-cover bg-center opacity-20 mix-blend-overlay"></div>

            <!-- Content Container -->
            <div class="relative z-10 flex flex-col h-full justify-between p-12 lg:p-16 xl:p-24 text-white">
                
                <!-- Logo & Brand -->
                <div class="flex items-center space-x-3">
                    <div class="bg-gradient-to-r from-blue-500 to-purple-600 p-2 rounded-xl shadow-lg">
                        <!-- Car Icon -->
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h8M4 11h16M4 11l1-4h14l1 4M4 11v6a2 2 0 002 2h2a2 2 0 002-2v-3h4v3a2 2 0 002 2h2a2 2 0 002-2v-6M8 15h.01M16 15h.01"></path>
                        </svg>
                    </div>
                    <span class="text-2xl font-bold tracking-tight">CarHire <span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-400 to-purple-400">Pro</span></span>
                </div>

                <!-- Main Text -->
                <div class="my-auto">
                    <h1 class="text-5xl lg:text-6xl font-extrabold tracking-tight mb-6 leading-tight">
                        Welcome <br/> <span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-400 to-purple-400">Back</span>
                    </h1>
                    <p class="text-lg lg:text-xl text-indigo-100/80 max-w-md font-light leading-relaxed mb-10">
                        Sign in to manage bookings, customers, and your fleet with our premium dashboard.
                    </p>

                    <!-- Feature Bullets -->
                    <ul class="space-y-4">
                        <li class="flex items-center space-x-3 text-indigo-50 text-md font-medium bg-white/5 backdrop-blur-md py-2 px-4 rounded-xl border border-white/10 w-fit transition-all hover:bg-white/10 hover:-translate-y-1">
                            <svg class="w-5 h-5 text-blue-400 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                            <span>Easy Booking Management</span>
                        </li>
                        <li class="flex items-center space-x-3 text-indigo-50 text-md font-medium bg-white/5 backdrop-blur-md py-2 px-4 rounded-xl border border-white/10 w-fit transition-all hover:bg-white/10 hover:-translate-y-1">
                            <svg class="w-5 h-5 text-purple-400 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                            <span>Secure Dashboard Access</span>
                        </li>
                        <li class="flex items-center space-x-3 text-indigo-50 text-md font-medium bg-white/5 backdrop-blur-md py-2 px-4 rounded-xl border border-white/10 w-fit transition-all hover:bg-white/10 hover:-translate-y-1">
                            <svg class="w-5 h-5 text-blue-400 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                            <span>Manage Cars & Customers</span>
                        </li>
                    </ul>
                </div>

                <!-- Footer Links on Hero -->
                <div class="flex items-center space-x-6 text-sm text-indigo-200/60 mt-8">
                    <a href="/" class="hover:text-white transition-colors flex items-center space-x-1">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                        <span>Back to Home</span>
                    </a>
                    <span>&copy; {{ date('Y') }} CarHire Pro.</span>
                </div>
            </div>
        </div>

        <!-- Right Side: Login Form -->
        <div class="w-full lg:w-1/2 flex items-center justify-center p-6 sm:p-12 lg:p-24 bg-gray-50 dark:bg-[#0B1120] relative overflow-hidden">
            
            <!-- Mobile Background Details (Hidden on lg) -->
            <div class="absolute top-[-10%] right-[-5%] w-72 h-72 bg-blue-500 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-blob lg:hidden pointer-events-none"></div>
            <div class="absolute bottom-[-10%] left-[-5%] w-72 h-72 bg-purple-500 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-blob lg:hidden animation-delay-2000 pointer-events-none"></div>

            <div class="w-full max-w-[450px] relative z-10">
                <!-- Mobile Logo Header -->
                <div class="flex lg:hidden items-center justify-center space-x-3 mb-10">
                    <div class="bg-gradient-to-r from-blue-500 to-purple-600 p-2 rounded-xl shadow-lg">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h8M4 11h16M4 11l1-4h14l1 4M4 11v6a2 2 0 002 2h2a2 2 0 002-2v-3h4v3a2 2 0 002 2h2a2 2 0 002-2v-6M8 15h.01M16 15h.01"></path>
                        </svg>
                    </div>
                    <span class="text-2xl font-bold tracking-tight text-gray-900 dark:text-white">CarHire <span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-500 to-purple-500">Pro</span></span>
                </div>

                <!-- Login Card -->
                <div class="bg-white/80 dark:bg-gray-800/80 backdrop-blur-xl rounded-3xl shadow-2xl border border-gray-100 dark:border-gray-700/50 p-8 sm:p-10 transition-all duration-300 hover:shadow-blue-500/10">
                    
                    <div class="text-center mb-8">
                        <h2 class="text-3xl font-bold text-gray-900 dark:text-white mb-2">Login to your account</h2>
                        <p class="text-gray-500 dark:text-gray-400 text-sm">Enter your credentials to access the dashboard</p>
                    </div>

                    <!-- Session Status -->
                    @if (session('status'))
                        <div class="mb-6 p-4 rounded-xl bg-green-50 border border-green-200 text-sm text-green-600 flex items-center space-x-3">
                            <svg class="w-5 h-5 text-green-500 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                            <span>{{ session('status') }}</span>
                        </div>
                    @endif

                    <!-- Validation Errors Overview -->
                    @if ($errors->any())
                        <div class="mb-6 p-4 rounded-xl bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800/30 text-sm text-red-600 dark:text-red-400 flex items-start space-x-3 animate-fade-in">
                            <svg class="w-5 h-5 text-red-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            <div>
                                <span class="font-medium block mb-1">Whoops! Something went wrong.</span>
                                <ul class="list-disc pl-4 space-y-1 text-xs">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('login') }}" class="space-y-6" x-data="{ showPassword: false, loading: false }" @submit="loading = true">
                        @csrf

                        <!-- Email Address -->
                        <div>
                            <label for="email" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Email Address</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                    <svg class="h-5 w-5 text-gray-400 @error('email') text-red-400 @enderror" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                        <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z" />
                                        <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z" />
                                    </svg>
                                </div>
                                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                                    class="block w-full pl-11 pr-4 py-3 bg-gray-50 dark:bg-gray-900/50 border @error('email') border-red-300 dark:border-red-500/50 focus:ring-red-500 focus:border-red-500 @else border-gray-200 dark:border-gray-700 focus:ring-blue-500 focus:border-blue-500 @enderror rounded-xl text-gray-900 dark:text-white placeholder-gray-400 focus:outline-none focus:ring-2 transition-shadow duration-200 sm:text-sm"
                                    placeholder="admin@carhirepro.com">
                            </div>
                        </div>

                        <!-- Password -->
                        <div>
                            <div class="flex items-center justify-between mb-1.5">
                                <label for="password" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Password</label>
                                @if (Route::has('password.request'))
                                    <a href="{{ route('password.request') }}" tabindex="-1" class="text-sm font-medium text-blue-600 hover:text-blue-500 dark:text-blue-400 dark:hover:text-blue-300 transition-colors">
                                        Forgot password?
                                    </a>
                                @endif
                            </div>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                    <svg class="h-5 w-5 text-gray-400 @error('password') text-red-400 @enderror" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                        <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd" />
                                    </svg>
                                </div>
                                <input id="password" :type="showPassword ? 'text' : 'password'" name="password" required autocomplete="current-password"
                                    class="block w-full pl-11 pr-12 py-3 bg-gray-50 dark:bg-gray-900/50 border @error('password') border-red-300 dark:border-red-500/50 focus:ring-red-500 focus:border-red-500 @else border-gray-200 dark:border-gray-700 focus:ring-blue-500 focus:border-blue-500 @enderror rounded-xl text-gray-900 dark:text-white placeholder-gray-400 focus:outline-none focus:ring-2 transition-shadow duration-200 sm:text-sm"
                                    placeholder="••••••••">
                                
                                <!-- Show/Hide Password Toggle -->
                                <button type="button" tabindex="-1" @click="showPassword = !showPassword" class="absolute inset-y-0 right-0 pr-4 flex items-center text-gray-400 hover:text-gray-600 dark:hover:text-gray-300 focus:outline-none">
                                    <svg x-show="!showPassword" class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                    <svg x-cloak x-show="showPassword" class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"></path></svg>
                                </button>
                            </div>
                        </div>

                        <!-- Remember Me -->
                        <div class="flex items-center">
                            <input id="remember_me" type="checkbox" name="remember" class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 dark:border-gray-600 rounded bg-gray-50 dark:bg-gray-900/50 cursor-pointer transition-colors">
                            <label for="remember_me" class="ml-2 block text-sm text-gray-600 dark:text-gray-400 cursor-pointer select-none">
                                Keep me signed in
                            </label>
                        </div>

                        <!-- Submit Button -->
                        <button type="submit" :disabled="loading" class="group relative w-full flex justify-center py-3.5 px-4 border border-transparent text-sm font-semibold rounded-xl text-white bg-gradient-to-r from-blue-600 to-purple-600 hover:from-blue-500 hover:to-purple-500 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 dark:focus:ring-offset-gray-900 shadow-lg shadow-blue-500/30 hover:shadow-blue-500/50 transition-all duration-300 disabled:opacity-70 disabled:cursor-not-allowed overflow-hidden">
                            <!-- Background shine effect on hover -->
                            <div class="absolute inset-0 w-full h-full bg-gradient-to-r from-transparent via-white/20 to-transparent -translate-x-full group-hover:animate-shine"></div>
                            
                            <!-- Loading Spinner -->
                            <svg x-show="loading" x-cloak class="animate-spin -ml-1 mr-3 h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            
                            <span x-show="!loading">Sign In</span>
                            <span x-show="loading" x-cloak>Signing in...</span>
                        </button>
                    </form>

                </div>

                <!-- Footer / Help Link -->
                <div class="mt-8 text-center text-sm text-gray-500 dark:text-gray-400">
                    <p>Having trouble signing in? <a href="#" class="font-medium text-blue-600 hover:text-blue-500 dark:text-blue-400 dark:hover:text-blue-300 transition-colors">Contact Support</a></p>
                </div>
            </div>
        </div>
    </div>

    <style>
        /* Custom Animations */
        @keyframes blob {
            0% { transform: translate(0px, 0px) scale(1); }
            33% { transform: translate(30px, -50px) scale(1.1); }
            66% { transform: translate(-20px, 20px) scale(0.9); }
            100% { transform: translate(0px, 0px) scale(1); }
        }
        .animate-blob {
            animation: blob 7s infinite;
        }
        .animation-delay-2000 {
            animation-delay: 2s;
        }
        .animation-delay-4000 {
            animation-delay: 4s;
        }
        @keyframes shine {
            100% { transform: translateX(100%); }
        }
        .animate-shine {
            animation: shine 1.5s ease-in-out infinite;
        }
        @keyframes fade-in {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-fade-in {
            animation: fade-in 0.4s ease-out forwards;
        }
        [x-cloak] { display: none !important; }
    </style>
</body>
</html>
