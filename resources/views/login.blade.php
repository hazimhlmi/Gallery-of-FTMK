<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In - Gallery of FTMK</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Special+Elite&display=swap"
        rel="stylesheet">
    <style>
        .font-special {
            font-family: 'Special Elite', cursive;
        }

        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>

<body class="bg-gray-900 min-h-screen flex items-center justify-center relative overflow-hidden">

    <!-- Background Image & Overlay -->
    <div class="absolute inset-0 z-0">
        <img src="{{ asset('images/product/gallery_ftmk_carousel.png') }}"
            alt="Background" class="w-full h-full object-cover text-gray-400 opacity-40">
        <div class="absolute inset-0 bg-gradient-to-t from-gray-900 via-gray-900/60 to-gray-900/40"></div>
    </div>

    <!-- Login Container -->
    <div class="relative z-10 w-full max-w-md px-6">

        <!-- Logo / Branding -->
        <div class="text-center mb-8">
            <h1 class="text-3xl md:text-4xl font-bold text-white mb-2 font-special tracking-wider">
                Gallery of <span class="text-[#c1bda4]">FTMK</span>
            </h1>
            <p class="text-gray-400 text-sm tracking-wide uppercase">Staff Access Portal</p>
        </div>

        <!-- Glass Card -->
        <div class="bg-white/5 backdrop-blur-xl border border-white/10 rounded-2xl p-8 shadow-2xl">
            
            @if(session('success'))
            <div id="success-alert" class="bg-green-500/10 border border-green-500/20 text-green-400 p-3 rounded-lg text-sm mb-6 flex items-center transition-opacity duration-1000">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                {{ session('success') }}
            </div>
            <script>
                setTimeout(function () {
                    var element = document.getElementById('success-alert');
                    if (element) {
                        element.style.opacity = '0';
                        setTimeout(function () {
                            element.remove();
                        }, 1000);
                    }
                }, 5000);
            </script>
            @endif

            @if(session('error'))
            <div id="error-alert" class="bg-red-500/10 border border-red-500/20 text-red-400 p-3 rounded-lg text-sm mb-6 flex items-center transition-opacity duration-1000">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                {{ session('error') }}
            </div>
            <script>
                setTimeout(function () {
                    var element = document.getElementById('error-alert');
                    if (element) {
                        element.style.opacity = '0';
                        setTimeout(function () {
                            element.remove();
                        }, 1000);
                    }
                }, 5000);
            </script>
            @endif
            <form id="loginForm" action="{{ route('login.action') }}" method="POST" class="space-y-6">
                @csrf

                <!-- Identity Input -->
                <div class="space-y-2">
                    <label for="identity" class="block text-sm font-medium text-gray-300">Staff ID or Email</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                        </div>
                        <input type="text" id="identity" name="identity"
                            class="block w-full pl-10 pr-3 py-3 bg-gray-800/50 border border-gray-600 rounded-lg text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-[#c1bda4] focus:border-transparent transition-all duration-300"
                            placeholder="Enter your ID or Email" required>
                    </div>
                    <p id="error-identity" class="text-red-400 text-xs hidden flex items-center mt-1">
                        <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        Required field
                    </p>
                </div>

                <!-- Password Input -->
                <div class="space-y-2">
                    <label for="log_password" class="block text-sm font-medium text-gray-300">Password</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                            </svg>
                        </div>
                        <input type="password" id="log_password" name="password"
                            class="block w-full pl-10 pr-3 py-3 bg-gray-800/50 border border-gray-600 rounded-lg text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-[#c1bda4] focus:border-transparent transition-all duration-300"
                            placeholder="••••••••" required>
                    </div>
                    <p id="error-log-password" class="text-red-400 text-xs hidden flex items-center mt-1">
                        <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        Password is required
                    </p>
                </div>

                <!-- Remember Me & Forgot Password -->
                <div class="flex items-center justify-between text-sm">
                    <label class="flex items-center text-gray-400 cursor-pointer hover:text-gray-300 transition">
                        <input type="checkbox" name="remember"
                            class="w-4 h-4 rounded border-gray-600 bg-gray-700 text-[#c1bda4] focus:ring-[#c1bda4] focus:ring-offset-gray-900">
                        <span class="ml-2">Remember me</span>
                    </label>
                    <a href="{{ route('password.request') }}"
                        class="text-[#c1bda4] hover:text-[#d4cfb4] transition font-medium">Forgot Password?</a>
                </div>

                <!-- Submit Button -->
                <button type="submit"
                    class="w-full py-3 px-4 bg-[#c1bda4] hover:bg-[#d4cfb4] text-gray-900 font-bold rounded-lg shadow-lg shadow-[#c1bda4]/20 hover:shadow-[#c1bda4]/40 transform hover:-translate-y-0.5 transition-all duration-300">
                    Sign In to Dashboard
                </button>

                <!-- Sign Up Link -->
                <p class="text-center text-gray-400 text-sm mt-6">
                    Not a staff member yet?
                    <a href="{{ route('register') }}"
                        class="text-[#c1bda4] hover:text-white font-semibold transition ml-1">
                        Apply for Access
                    </a>
                </p>
            </form>
        </div>

        <!-- Footer -->
        <p class="text-center text-gray-600 text-xs mt-8">
            &copy; 2025 FTMK, Universiti Teknikal Malaysia Melaka
        </p>
    </div>

    <script>
        document.getElementById('loginForm').addEventListener('submit', function (e) {
            let isValid = true;
            const identity = document.getElementById('identity');
            const password = document.getElementById('log_password');

            // Reset errors
            document.querySelectorAll('[id^="error-"]').forEach(el => el.classList.add('hidden'));
            identity.classList.remove('border-red-500');
            password.classList.remove('border-red-500');

            if (!identity.value.trim()) {
                document.getElementById('error-identity').classList.remove('hidden');
                identity.classList.add('border-red-500');
                isValid = false;
            }
            if (!password.value) {
                document.getElementById('error-log-password').classList.remove('hidden');
                password.classList.add('border-red-500');
                isValid = false;
            }

            if (!isValid) e.preventDefault();
        });
    </script>
</body>

</html>