<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password - Gallery of FTMK</title>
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
        <img src="https://images.unsplash.com/photo-1517245386807-bb43f82c33c4?q=80&w=2070&auto=format&fit=crop"
            alt="Background" class="w-full h-full object-cover text-gray-400 opacity-40">
        <div class="absolute inset-0 bg-gradient-to-t from-gray-900 via-gray-900/60 to-gray-900/40"></div>
    </div>

    <!-- Container -->
    <div class="relative z-10 w-full max-w-md px-6">

        <!-- Logo / Branding -->
        <div class="text-center mb-8">
            <h1 class="text-3xl md:text-4xl font-bold text-white mb-2 font-special tracking-wider">
                Gallery of <span class="text-[#c1bda4]">FTMK</span>
            </h1>
            <p class="text-gray-400 text-sm tracking-wide uppercase">Password Reset</p>
        </div>

        <!-- Glass Card -->
        <div class="bg-white/5 backdrop-blur-xl border border-white/10 rounded-2xl p-8 shadow-2xl">

            @if(session('error'))
                <div id="error-alert"
                    class="bg-red-500/10 border border-red-500/20 text-red-400 p-3 rounded-lg text-sm mb-6 flex items-center transition-opacity duration-1000">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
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

            <form action="{{ route('password.update') }}" method="POST" class="space-y-6">
                @csrf

                <!-- Staff ID -->
                <div class="space-y-2">
                    <label for="staff_id" class="block text-sm font-medium text-gray-300">Staff ID</label>
                    <input type="text" id="staff_id" name="staff_id" value="{{ old('staff_id') }}"
                        class="block w-full px-4 py-3 bg-gray-800/50 border border-gray-600 rounded-lg text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-[#c1bda4] focus:border-transparent transition-all duration-300"
                        placeholder="e.g. S12345" required>
                    @error('staff_id') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <!-- Email -->
                <div class="space-y-2">
                    <label for="email" class="block text-sm font-medium text-gray-300">Registered Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}"
                        class="block w-full px-4 py-3 bg-gray-800/50 border border-gray-600 rounded-lg text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-[#c1bda4] focus:border-transparent transition-all duration-300"
                        placeholder="example@utem.edu.my" required>
                    @error('email') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <!-- New Password -->
                <div class="space-y-2">
                    <label for="password" class="block text-sm font-medium text-gray-300">New Password</label>
                    <input type="password" id="password" name="password"
                        class="block w-full px-4 py-3 bg-gray-800/50 border border-gray-600 rounded-lg text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-[#c1bda4] focus:border-transparent transition-all duration-300"
                        placeholder="Min. 6 characters" required>
                    @error('password') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <!-- Confirm Password -->
                <div class="space-y-2">
                    <label for="password_confirmation" class="block text-sm font-medium text-gray-300">Confirm
                        Password</label>
                    <input type="password" id="password_confirmation" name="password_confirmation"
                        class="block w-full px-4 py-3 bg-gray-800/50 border border-gray-600 rounded-lg text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-[#c1bda4] focus:border-transparent transition-all duration-300"
                        placeholder="Re-enter password" required>
                </div>

                <!-- Submit Button -->
                <button type="submit"
                    class="w-full py-3 px-4 bg-[#c1bda4] hover:bg-[#d4cfb4] text-gray-900 font-bold rounded-lg shadow-lg shadow-[#c1bda4]/20 hover:shadow-[#c1bda4]/40 transform hover:-translate-y-0.5 transition-all duration-300">
                    Reset Password
                </button>

                <!-- Back to Login -->
                <p class="text-center text-gray-400 text-sm mt-6">
                    <a href="{{ route('login') }}"
                        class="text-[#c1bda4] hover:text-white font-semibold transition flex items-center justify-center">
                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                        </svg>
                        Back to Login
                    </a>
                </p>
            </form>
        </div>

    </div>

</body>

</html>