<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up - Gallery of FTMK</title>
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

        /* CustomScrollbar */
        ::-webkit-scrollbar {
            width: 8px;
        }

        ::-webkit-scrollbar-track {
            background: #111827;
        }

        ::-webkit-scrollbar-thumb {
            background: #374151;
            border-radius: 4px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #4b5563;
        }
    </style>
</head>

<body class="bg-gray-900 min-h-screen flex items-center justify-center relative overflow-y-auto py-10">

    <!-- Background Image & Overlay -->
    <div class="fixed inset-0 z-0">
        <img src="https://images.unsplash.com/photo-1517245386807-bb43f82c33c4?q=80&w=2070&auto=format&fit=crop"
            alt="Background" class="w-full h-full object-cover text-gray-400 opacity-30">
        <div class="absolute inset-0 bg-gradient-to-br from-gray-900 via-gray-900/80 to-gray-900/90"></div>
    </div>

    <!-- Register Container -->
    <div class="relative z-10 w-full max-w-2xl px-6">

        <!-- Header -->
        <div class="text-center mb-8">
            <h1 class="text-3xl md:text-4xl font-bold text-white mb-2 font-special tracking-wider">
                Staff <span class="text-[#c1bda4]">Registration</span>
            </h1>
            <p class="text-gray-400 text-sm">Strictly for FTMK Staff Members</p>
        </div>

        <!-- Glass Card -->
        <div
            class="bg-white/5 backdrop-blur-xl border border-white/10 rounded-2xl p-8 shadow-2xl relative overflow-hidden">

            <!-- Decorative Line -->
            <div
                class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-transparent via-[#c1bda4] to-transparent opacity-50">
            </div>

            <form id="registerForm" action="{{ route('register.action') }}" method="POST" class="space-y-6">
                @csrf
                <input type="hidden" name="register_as_staff" value="1">

                <!-- Staff ID Verification Section -->
                <div class="bg-blue-900/20 border border-blue-500/20 rounded-xl p-5 mb-6">
                    <label for="staff_id" class="block text-sm font-semibold text-blue-200 mb-2">Step 1: Verify Staff
                        ID</label>
                    <div class="flex gap-2">
                        <div class="relative flex-1">
                            <input type="text" id="staff_id" name="staff_id" placeholder="e.g. S12345"
                                class="block w-full pl-4 pr-3 py-3 bg-gray-900/80 border border-blue-500/30 rounded-lg text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-blue-500 transition-all duration-300"
                                required>
                        </div>
                        <button type="button" id="btn-verify"
                            class="px-6 py-3 bg-blue-600 hover:bg-blue-500 text-white font-bold rounded-lg shadow-lg shadow-blue-600/20 transition-all duration-300 flex items-center">
                            Verify
                        </button>
                    </div>

                    <!-- Feedback Messages -->
                    <p id="error-staff-id" class="text-red-400 text-xs mt-2 hidden flex items-center">
                        <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        Staff ID is required
                    </p>
                    <div id="staff-check-loading" class="hidden mt-2 flex items-center text-sm text-blue-300">
                        <svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-blue-400" xmlns="http://www.w3.org/2000/svg"
                            fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4">
                            </circle>
                            <path class="opacity-75" fill="currentColor"
                                d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                            </path>
                        </svg>
                        Verifying against staff records...
                    </div>
                    <p id="staff-status-msg" class="text-sm mt-2 font-medium hidden"></p>
                </div>

                <!-- Auto-Filled Details -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Full Name -->
                    <div class="space-y-1">
                        <label class="block text-xs uppercase tracking-wider text-gray-500 font-bold">Full Name</label>
                        <input type="text" id="reg_name" name="name"
                            class="block w-full px-4 py-3 bg-gray-800/50 border border-gray-700 rounded-lg text-gray-400 cursor-not-allowed focus:outline-none"
                            placeholder="Auto-filled after verification" readonly required>
                    </div>

                    <!-- Email -->
                    <div class="space-y-1">
                        <label class="block text-xs uppercase tracking-wider text-gray-500 font-bold">Email
                            Address</label>
                        <input type="email" id="reg_email" name="email"
                            class="block w-full px-4 py-3 bg-gray-800/50 border border-gray-700 rounded-lg text-gray-400 cursor-not-allowed focus:outline-none"
                            placeholder="Auto-filled after verification" readonly required>
                    </div>
                </div>

                <!-- Editable Fields -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Username -->
                    <div class="space-y-1">
                        <label class="block text-xs uppercase tracking-wider text-[#c1bda4] font-bold">Username</label>
                        <input type="text" id="reg_username" name="username"
                            class="block w-full px-4 py-3 bg-gray-800/50 border border-gray-700 rounded-lg text-white placeholder-gray-600 focus:outline-none focus:ring-2 focus:ring-[#c1bda4] focus:border-transparent transition-all"
                            placeholder="Auto-generated (Editable)" readonly required>
                    </div>

                    <!-- Password -->
                    <div class="space-y-1">
                        <label class="block text-xs uppercase tracking-wider text-[#c1bda4] font-bold">Create
                            Password</label>
                        <input type="password" id="reg_password" name="password"
                            class="block w-full px-4 py-3 bg-gray-900/50 border border-gray-600 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-[#c1bda4] focus:border-transparent transition-all"
                            placeholder="Min. 6 characters" required>
                        <p id="error-password" class="text-red-400 text-xs hidden mt-1">Min. 6 chars required</p>
                    </div>
                </div>

                <!-- Terms -->
                <div class="flex items-center pt-2">
                    <input type="checkbox" id="agree_terms" name="agree_terms"
                        class="w-4 h-4 rounded border-gray-600 bg-gray-700 text-[#c1bda4] focus:ring-[#c1bda4] focus:ring-offset-gray-900 cursor-pointer">
                    <label for="agree_terms" class="ml-2 text-sm text-gray-400 select-none cursor-pointer">
                        I agree to the <a href="#" class="text-[#c1bda4] hover:text-white underline">Terms & Policy</a>
                    </label>
                </div>

                <!-- Submit Button -->
                <button type="submit" id="btn-submit" disabled
                    class="w-full py-4 px-6 bg-gradient-to-r from-gray-700 to-gray-600 text-gray-400 font-bold rounded-lg transition-all duration-300 cursor-not-allowed
                    disabled:opacity-50 disabled:shadow-none
                    enabled:bg-gradient-to-r enabled:from-[#c1bda4] enabled:to-[#a39f88] enabled:text-gray-900 enabled:cursor-pointer enabled:shadow-lg enabled:hover:shadow-[#c1bda4]/30 enabled:hover:-translate-y-0.5">
                    Complete Registration
                </button>

                <!-- Login Link -->
                <p class="text-center text-gray-400 text-sm mt-4">
                    Already registered?
                    <a href="{{ route('login') }}"
                        class="text-[#c1bda4] hover:text-white font-semibold transition ml-1">Sign In</a>
                </p>
            </form>
        </div>
    </div>

    <script>
        const staffIdInput = document.getElementById('staff_id');
        const nameInput = document.getElementById('reg_name');
        const usernameInput = document.getElementById('reg_username');
        const emailInput = document.getElementById('reg_email');
        const statusMsg = document.getElementById('staff-status-msg');
        const loadingSpinner = document.getElementById('staff-check-loading');
        const submitBtn = document.getElementById('btn-submit');
        const verifyBtn = document.getElementById('btn-verify');

        // Verify Button Logic
        verifyBtn.addEventListener('click', function () {
            const staffId = staffIdInput.value.trim();

            if (staffId.length === 0) {
                document.getElementById('error-staff-id').classList.remove('hidden');
                staffIdInput.classList.add('border-red-500');
                return;
            } else {
                document.getElementById('error-staff-id').classList.add('hidden');
                staffIdInput.classList.remove('border-red-500');
            }

            // UI Loading State
            loadingSpinner.classList.remove('hidden');
            statusMsg.classList.add('hidden');
            verifyBtn.disabled = true;
            verifyBtn.classList.add('opacity-75', 'cursor-not-allowed');
            verifyBtn.textContent = 'Checking...';

            fetch(`/check-staff/${staffId}`)
                .then(response => response.json())
                .then(data => {
                    loadingSpinner.classList.add('hidden');
                    statusMsg.classList.remove('hidden');
                    verifyBtn.disabled = false;
                    verifyBtn.classList.remove('opacity-75', 'cursor-not-allowed');
                    verifyBtn.textContent = 'Verify';

                    if (data.status === 'found') {
                        statusMsg.textContent = '✓ Verification Successful';
                        statusMsg.className = 'text-sm mt-2 font-bold text-green-400';

                        // Auto-fill & Unlock
                        nameInput.value = data.data.name;
                        emailInput.value = data.data.email;

                        // Style Update for Filled Fields
                        nameInput.classList.remove('text-gray-400');
                        nameInput.classList.add('text-white', 'bg-gray-800');
                        emailInput.classList.remove('text-gray-400');
                        emailInput.classList.add('text-white', 'bg-gray-800');

                        // Unlock Username
                        usernameInput.value = staffId;
                        usernameInput.removeAttribute('readonly');
                        usernameInput.classList.remove('bg-gray-800/50', 'text-gray-400');
                        usernameInput.classList.add('bg-gray-900', 'text-white', 'border-gray-500');

                        submitBtn.disabled = false;

                    } else if (data.status === 'registered') {
                        statusMsg.textContent = '⚠ ' + data.message;
                        statusMsg.className = 'text-sm mt-2 font-bold text-yellow-400';
                        clearFields();
                        submitBtn.disabled = true;
                    } else {
                        statusMsg.textContent = '✕ ' + data.message;
                        statusMsg.className = 'text-sm mt-2 font-bold text-red-400';
                        clearFields();
                        submitBtn.disabled = true;
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    loadingSpinner.classList.add('hidden');
                    verifyBtn.disabled = false;
                    verifyBtn.textContent = 'Verify';
                    statusMsg.textContent = 'Server Error. Please try again.';
                    statusMsg.className = 'text-sm mt-2 font-bold text-red-400';
                    statusMsg.classList.remove('hidden');
                });
        });

        function clearFields() {
            nameInput.value = '';
            usernameInput.value = '';
            emailInput.value = '';

            // Reset Styles
            usernameInput.setAttribute('readonly', true);
            usernameInput.className = 'block w-full px-4 py-3 bg-gray-800/50 border border-gray-700 rounded-lg text-gray-400 cursor-not-allowed focus:outline-none';
        }

        // Form Validation
        document.getElementById('registerForm').addEventListener('submit', function (event) {
            let isValid = true;
            const staffId = staffIdInput.value;
            const email = emailInput.value;
            const password = document.getElementById('reg_password').value;
            const terms = document.getElementById('agree_terms').checked;

            // Password length check
            if (password.length < 6) {
                document.getElementById('error-password').classList.remove('hidden');
                document.getElementById('error-password').textContent = 'Password must be at least 6 characters.';
                isValid = false;
            } else {
                document.getElementById('error-password').classList.add('hidden');
            }

            // Email format check
            if (!email.toLowerCase().endsWith('@utem.edu.my')) {
                alert('Email must be a valid @utem.edu.my address.');
                isValid = false;
            }

            if (!terms) {
                alert('Please accept the Terms & Policy to register.');
                isValid = false;
            }

            if (!isValid) event.preventDefault();
        });
    </script>
</body>

</html>