<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <title>Archived Items - Staff Portal</title>
    <link href="https://fonts.googleapis.com/css2?family=Special+Elite&display=swap" rel="stylesheet">
    <style>
        .font-special {
            font-family: 'Special Elite', cursive;
        }
    </style>
</head>

<body class="bg-gray-900 text-white min-h-screen">

    <!-- Navbar -->
    <nav
        class="w-full flex justify-between items-center px-6 md:px-16 py-5 bg-[#0f172a]/90 backdrop-blur-md border-b border-white/5 sticky top-0 z-50 transition-all duration-300">
        <div class="flex flex-col xl:flex-row xl:items-center gap-2 xl:gap-4">
            <h1 class="text-lg xl:text-xl font-bold font-special">Gallery Of Ftmk (Staff)</h1>
            <span class="hidden xl:inline text-gray-500">|</span>
            <span class="text-base xl:text-lg font-special text-white tracking-wider flex items-center">
                Welcome, {{ Auth::guard('staff')->user()->username ?? 'Staff' }}!
                <button onclick="document.getElementById('profile-modal').style.display='flex'"
                    class="ml-3 px-3 py-1 text-[10px] uppercase tracking-tighter font-bold bg-[#c1bda4]/10 text-[#c1bda4] border border-[#c1bda4]/20 rounded-full hover:bg-[#c1bda4] hover:text-[#0f172a] transition-all duration-300 flex items-center gap-1.5 group/btn">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z">
                        </path>
                    </svg>
                    Edit Profile
                </button>
            </span>
        </div>

        <!-- Desktop Menu -->
        <div class="hidden xl:flex items-center space-x-8">
            <ul class="flex space-x-8 text-lg font-special tracking-wide">
                <li><a href="{{ route('staff_view.homestaff') }}"
                        class="transition-colors duration-300 {{ request()->routeIs('staff_view.homestaff') ? 'text-[#c1bda4]' : 'text-gray-300 hover:text-[#c1bda4]' }}">Home</a>
                </li>
                <li><a href="{{ route('staff_view.achievement') }}"
                        class="transition-colors duration-300 {{ request()->routeIs('staff_view.achievement') ? 'text-[#c1bda4]' : 'text-gray-300 hover:text-[#c1bda4]' }}">Achievements</a>
                </li>
                <li><a href="{{ route('staff_view.product') }}"
                        class="transition-colors duration-300 {{ request()->routeIs('staff_view.product') ? 'text-[#c1bda4]' : 'text-gray-300 hover:text-[#c1bda4]' }}">Products</a>
                </li>
                <li><a href="{{ route('staff_view.contact') }}"
                        class="transition-colors duration-300 {{ request()->routeIs('staff_view.contact') ? 'text-[#c1bda4]' : 'text-gray-300 hover:text-[#c1bda4]' }}">Contact</a>
                </li>
                <li><a href="{{ route('staff_view.report') }}"
                        class="transition-colors duration-300 {{ request()->routeIs('staff_view.report') ? 'text-[#c1bda4]' : 'text-gray-300 hover:text-[#c1bda4]' }}">Report</a>
                </li>
                <li><a href="{{ route('staff.archives') }}"
                        class="transition-colors duration-300 {{ request()->routeIs('staff.archives') ? 'text-[#c1bda4]' : 'text-gray-300 hover:text-[#c1bda4]' }}">View
                        Archives</a></li>
            </ul>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit"
                    class="px-5 py-2 rounded-full border border-red-500 text-red-500 text-base font-semibold hover:bg-red-500 hover:text-white transition-all duration-300 shadow-lg hover:shadow-red-500/30">
                    Logout
                </button>
            </form>
        </div>

        <!-- Mobile Menu Button (Hamburger) -->
        <div class="xl:hidden flex items-center">
            <button id="mobile-menu-btn"
                class="text-white focus:outline-none p-2 rounded-md hover:bg-gray-800 transition">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16">
                    </path>
                </svg>
            </button>
        </div>
    </nav>

    <!-- Mobile Sidebar Overlay -->
    <div id="mobile-sidebar-overlay"
        class="fixed inset-0 bg-black/50 z-[60] hidden transition-opacity duration-300 opacity-0"
        onclick="toggleMobileMenu()"></div>

    <!-- Mobile Sidebar -->
    <div id="mobile-sidebar"
        class="fixed inset-y-0 right-0 w-64 bg-[#0f172a] shadow-2xl z-[70] transform translate-x-full transition-transform duration-300 ease-in-out">
        <div class="p-6 flex flex-col h-full">
            <div class="flex justify-between items-center mb-8 border-b border-gray-700 pb-4">
                <h2 class="text-xl font-bold text-[#c1bda4] font-special">Menu</h2>
                <button onclick="toggleMobileMenu()"
                    class="text-gray-400 hover:text-white transition transform hover:rotate-90">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12">
                        </path>
                    </svg>
                </button>
            </div>
            <ul class="space-y-6 flex-grow">
                <li><a href="{{ route('staff_view.homestaff') }}"
                        class="block text-lg font-medium transition-colors duration-300 {{ request()->routeIs('staff_view.homestaff') ? 'text-[#c1bda4]' : 'text-gray-300 hover:text-[#c1bda4]' }}">Home</a>
                </li>
                <li><a href="{{ route('staff_view.achievement') }}"
                        class="block text-lg font-medium transition-colors duration-300 {{ request()->routeIs('staff_view.achievement') ? 'text-[#c1bda4]' : 'text-gray-300 hover:text-[#c1bda4]' }}">Achievements</a>
                </li>
                <li><a href="{{ route('staff_view.product') }}"
                        class="block text-lg font-medium transition-colors duration-300 {{ request()->routeIs('staff_view.product') ? 'text-[#c1bda4]' : 'text-gray-300 hover:text-[#c1bda4]' }}">Products</a>
                </li>
                <li><a href="{{ route('staff_view.contact') }}"
                        class="block text-lg font-medium transition-colors duration-300 {{ request()->routeIs('staff_view.contact') ? 'text-[#c1bda4]' : 'text-gray-300 hover:text-[#c1bda4]' }}">Contact</a>
                </li>
                <li><a href="{{ route('staff_view.report') }}"
                        class="block text-lg font-medium transition-colors duration-300 {{ request()->routeIs('staff_view.report') ? 'text-[#c1bda4]' : 'text-gray-300 hover:text-[#c1bda4]' }}">Report</a>
                </li>
                <li><a href="{{ route('staff.archives') }}"
                        class="block text-lg font-medium transition-colors duration-300 {{ request()->routeIs('staff.archives') ? 'text-[#c1bda4]' : 'text-gray-300 hover:text-[#c1bda4]' }}">View
                        Archives</a></li>
            </ul>
            <div class="mt-auto border-t border-gray-700 pt-6">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit"
                        class="w-full py-3 rounded-xl border border-red-500 text-red-500 text-lg font-semibold hover:bg-red-500 hover:text-white transition-all duration-300 shadow-lg">
                        Logout
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Success Message -->
    @if(session('success'))
        <div id="success-alert" class="bg-green-600 text-white p-4 text-center transition-opacity duration-1000">
            {{ session('success') }}
        </div>
        <script>
            setTimeout(function () {
                var element = document.getElementById('success-alert');
                if (element) {
                    element.style.opacity = '0';
                    setTimeout(function () {
                        element.remove();
                    }, 1000); // Wait for fade out
                }
            }, 5000); // 5 seconds
        </script>
    @endif

    <div class="max-w-7xl mx-auto px-4 py-12">
        <h1 class="text-3xl font-bold mb-8">Archived Items</h1>

        <!-- Products Section -->
        <div class="mb-12">
            <h2 class="text-2xl font-bold mb-6 text-[#c1bda4]">Archived Products</h2>
            @if($archivedProducts->isEmpty())
                <p class="text-gray-500 italic">No archived products found.</p>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($archivedProducts as $product)
                        <div
                            class="bg-gray-800 rounded-lg overflow-hidden shadow-lg border border-gray-700 opacity-75 hover:opacity-100 transition">
                            <img src="{{ \Illuminate\Support\Str::startsWith($product->image, ['http', '/']) ? $product->image : asset($product->image) }}"
                                alt="{{ $product->title }}" class="w-full h-40 object-cover grayscale">
                            <div class="p-4">
                                <h3 class="font-bold text-lg mb-2">{{ $product->title }}</h3>
                                <p class="text-sm text-gray-400 mb-4 truncate">{{ $product->category }}</p>

                                <div class="flex space-x-2">
                                    <form action="{{ route('staff.restore_product', $product->id) }}" method="POST"
                                        class="flex-1">
                                        @csrf
                                        <button type="submit"
                                            class="w-full bg-green-600 hover:bg-green-700 text-white text-sm font-bold py-2 rounded transition">
                                            Restore
                                        </button>
                                    </form>
                                    <form action="{{ route('staff.destroy_product', $product->id) }}" method="POST"
                                        class="flex-1" onsubmit="return confirm('PERMANENTLY DELETE? This cannot be undone.');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="w-full bg-red-600 hover:bg-red-700 text-white text-sm font-bold py-2 rounded transition">
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <!-- Achievements Section -->
        <div>
            <h2 class="text-2xl font-bold mb-6 text-[#c1bda4]">Archived Achievements</h2>
            @if($archivedAchievements->isEmpty())
                <p class="text-gray-500 italic">No archived achievements found.</p>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($archivedAchievements as $achievement)
                        <div
                            class="bg-gray-800 rounded-lg overflow-hidden shadow-lg border border-gray-700 opacity-75 hover:opacity-100 transition">
                            <img src="{{ \Illuminate\Support\Str::startsWith($achievement->image, ['http', '/']) ? $achievement->image : asset($achievement->image) }}"
                                alt="{{ $achievement->title }}" class="w-full h-40 object-cover grayscale">
                            <div class="p-4">
                                <h3 class="font-bold text-lg mb-2">{{ $achievement->title }}</h3>
                                <p class="text-sm text-gray-400 mb-4">{{ $achievement->date }}</p>

                                <div class="flex space-x-2">
                                    <form action="{{ route('staff.restore_achievement', $achievement->id) }}" method="POST"
                                        class="flex-1">
                                        @csrf
                                        <button type="submit"
                                            class="w-full bg-green-600 hover:bg-green-700 text-white text-sm font-bold py-2 rounded transition">
                                            Restore
                                        </button>
                                    </form>
                                    <form action="{{ route('staff.destroy_achievement', $achievement->id) }}" method="POST"
                                        class="flex-1" onsubmit="return confirm('PERMANENTLY DELETE? This cannot be undone.');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="w-full bg-red-600 hover:bg-red-700 text-white text-sm font-bold py-2 rounded transition">
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>


    </div>

    <!-- Footer -->
    <footer class="bg-[#0f172a] border-t border-gray-800 pt-16 pb-8 text-gray-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12 mb-12">
                <!-- Brand Section -->
                <div class="space-y-6">
                    <div class="flex items-center space-x-3">
                        <h2 class="text-2xl font-bold font-special text-white tracking-widest">
                            Gallery <span class="text-[#c1bda4]">Of</span> FTMK
                        </h2>
                    </div>
                    <p class="text-sm leading-relaxed text-gray-400">
                        Showcasing excellence in innovation, research, and creativity from the Faculty of Information
                        and Communication Technology.
                    </p>
                    <!-- Socials -->
                    <div class="flex space-x-4 pt-2">
                        <!-- Facebook -->
                        <a href="https://www.facebook.com/myftmk/" target="_blank"
                            class="w-10 h-10 rounded-full bg-gray-800 flex items-center justify-center hover:bg-[#c1bda4] hover:text-[#0f172a] transition-all duration-300 group">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path
                                    d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.469h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z" />
                            </svg>
                        </a>
                        <!-- Instagram -->
                        <a href="https://www.instagram.com/myftmk/" target="_blank"
                            class="w-10 h-10 rounded-full bg-gray-800 flex items-center justify-center hover:bg-[#c1bda4] hover:text-[#0f172a] transition-all duration-300 group">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path
                                    d="M12 0C8.74 0 8.333.015 7.053.072 5.775.132 4.905.333 4.14.63c-.789.306-1.459.717-2.126 1.384S.935 3.35.63 4.14C.333 4.905.131 5.775.072 7.053.012 8.333 0 8.74 0 12s.012 3.667.072 4.947c.06 1.277.261 2.148.558 2.913.306.788.717 1.459 1.384 2.126.667.666 1.336 1.079 2.126 1.384.766.296 1.636.499 2.913.558C8.333 23.988 8.74 24 12 24s3.667-.012 4.947-.072c1.277-.06 2.148-.262 2.913-.558.788-.306 1.459-.718 2.126-1.384.666-.667 1.079-1.335 1.384-2.126.296-.765.499-1.636.558-2.913.06-1.28.072-1.687.072-4.947s-.012-3.667-.072-4.947c-.06-1.277-.262-2.149-.558-2.913-.306-.789-.718-1.459-1.384-2.126C21.319 1.347 20.651.935 19.86.63c-.765-.297-1.636-.499-2.913-.558C15.667.012 15.26 0 12 0zm0 2.16c3.203 0 3.585.016 4.85.071 1.17.055 1.805.249 2.227.415.562.217.96.477 1.382.896.419.42.679.819.896 1.381.164.422.36 1.057.413 2.227.057 1.266.07 1.646.07 4.85s-.015 3.584-.071 4.85c-.055 1.17-.249 1.805-.415 2.227-.217.562-.477.96-.896 1.382-.42.419-.819.679-1.381.896-.422.164-1.056.36-2.227.413-1.266.057-1.646.07-4.85.07s-3.584-.015-4.85-.071c-1.17-.055-1.805-.249-2.227-.415-.562-.217-.96-.477-1.382-.896-.419-.42-.679-.819-.896-1.381-.164-.422-.36-1.057-.413-2.227-.057-1.266-.07-1.646-.07-4.85s.015-3.584.071-4.85c.055-1.17.249-1.805.415-2.227.217-.562.477-.96.896-1.382.42-.419.819-.679 1.381-.896.422-.164 1.057-.36 2.227-.413 1.266-.057 1.646-.07 4.85-.07zM12 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z" />
                            </svg>
                        </a>
                        <!-- FTMK Website -->
                        <a href="https://ftmk.utem.edu.my/web/" target="_blank"
                            class="w-10 h-10 rounded-full bg-gray-800 flex items-center justify-center hover:bg-[#c1bda4] hover:text-[#0f172a] transition-all duration-300 group">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9" />
                            </svg>
                        </a>
                    </div>
                </div>

                <!-- Quick Links -->
                <div>
                    <h3
                        class="text-white font-bold text-lg mb-6 relative inline-block after:content-[''] after:absolute after:-bottom-2 after:left-0 after:w-12 after:h-1 after:bg-[#c1bda4]">
                        Quick Links
                    </h3>
                    <ul class="space-y-3 text-sm">
                        <li><a href="{{ route('staff_view.homestaff') }}"
                                class="hover:text-[#c1bda4] hover:pl-2 transition-all duration-300 flex items-center"><span
                                    class="mr-2">›</span> Home</a></li>
                        <li><a href="{{ route('staff_view.achievement') }}"
                                class="hover:text-[#c1bda4] hover:pl-2 transition-all duration-300 flex items-center"><span
                                    class="mr-2">›</span> Achievements</a></li>
                        <li><a href="{{ route('staff_view.product') }}"
                                class="hover:text-[#c1bda4] hover:pl-2 transition-all duration-300 flex items-center"><span
                                    class="mr-2">›</span> Products</a></li>
                        <li><a href="{{ route('staff_view.report') }}"
                                class="hover:text-[#c1bda4] hover:pl-2 transition-all duration-300 flex items-center"><span
                                    class="mr-2">›</span> Reports</a></li>
                        <li><a href="{{ route('staff.archives') }}"
                                class="hover:text-[#c1bda4] hover:pl-2 transition-all duration-300 flex items-center"><span
                                    class="mr-2">›</span> Archives</a></li>
                        <li><a href="{{ route('staff_view.contact') }}"
                                class="hover:text-[#c1bda4] hover:pl-2 transition-all duration-300 flex items-center"><span
                                    class="mr-2">›</span> Contact</a></li>
                    </ul>
                </div>

                <!-- Contact Info -->
                <div>
                    <h3
                        class="text-white font-bold text-lg mb-6 relative inline-block after:content-[''] after:absolute after:-bottom-2 after:left-0 after:w-12 after:h-1 after:bg-[#c1bda4]">
                        Contact Us
                    </h3>
                    <div class="space-y-4 text-sm">
                        <div class="flex items-start">
                            <svg class="w-5 h-5 text-[#c1bda4] mt-0.5 mr-3 flex-shrink-0" fill="none"
                                stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            <span>Faculty of Information and Communication Technology,<br>Universiti Teknikal Malaysia
                                Melaka,<br>Hang Tuah Jaya, 76100 Gen, Melaka.</span>
                        </div>
                        <div class="flex items-center">
                            <svg class="w-5 h-5 text-[#c1bda4] mr-3 flex-shrink-0" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                            </svg>
                            <span>+606 270 1020</span>
                        </div>
                        <div class="flex items-center">
                            <svg class="w-5 h-5 text-[#c1bda4] mr-3 flex-shrink-0" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                            <span>ftmk@utem.edu.my</span>
                        </div>
                    </div>
                </div>

                <!-- Map -->
                <div>
                    <h3
                        class="text-white font-bold text-lg mb-6 relative inline-block after:content-[''] after:absolute after:-bottom-2 after:left-0 after:w-12 after:h-1 after:bg-[#c1bda4]">
                        Our Location
                    </h3>
                    <div class="w-full h-48 bg-gray-800 rounded-lg overflow-hidden shadow-lg border border-gray-700">
                        <iframe
                            src="https://maps.google.com/maps?q=FTMK+UTeM&amp;t=&amp;z=15&amp;ie=UTF8&amp;iwloc=&amp;output=embed"
                            width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
                    </div>
                </div>
            </div>

            <!-- Copyright -->
            <div
                class="border-t border-gray-800 pt-8 mt-8 flex flex-col md:flex-row justify-between items-center text-xs text-gray-500">
                <p class="mb-4 md:mb-0">
                    &copy; 2025 Faculty of Information and Communication Technology (FTMK), UTeM. All rights reserved.
                </p>
                <div class="flex space-x-6">
                    <a href="#" class="hover:text-[#c1bda4] transition">Privacy Policy</a>
                    <a href="#" class="hover:text-[#c1bda4] transition">Terms of Use</a>
                </div>
            </div>
        </div>
    </footer>

    <script>
        // Mobile Sidebar Logic
        const mobileMenuBtn = document.getElementById('mobile-menu-btn');
        const mobileSidebar = document.getElementById('mobile-sidebar');
        const mobileSidebarOverlay = document.getElementById('mobile-sidebar-overlay');

        function toggleMobileMenu() {
            const isHidden = mobileSidebar.classList.contains('translate-x-full');

            if (isHidden) {
                // Open
                mobileSidebar.classList.remove('translate-x-full');
                mobileSidebarOverlay.classList.remove('hidden');
                setTimeout(() => {
                    mobileSidebarOverlay.classList.remove('opacity-0');
                }, 10);
            } else {
                // Close
                mobileSidebar.classList.add('translate-x-full');
                mobileSidebarOverlay.classList.add('opacity-0');
                setTimeout(() => {
                    mobileSidebarOverlay.classList.add('hidden');
                }, 300);
            }
        }

        if (mobileMenuBtn) {
            mobileMenuBtn.addEventListener('click', toggleMobileMenu);
        }
    </script>
    <!-- Profile Modal -->
    <div id="profile-modal" class="modal fixed inset-0 bg-black/50 z-[100] hidden items-center justify-center">
        <div
            class="modal-content text-gray-800 max-w-md bg-white border-0 shadow-2xl rounded-2xl overflow-hidden p-0 relative">
            <div class="bg-gray-900 px-6 py-6 text-white relative">
                <h2 class="text-xl font-bold flex items-center gap-2">
                    <svg class="w-6 h-6 text-[#c1bda4]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                    </svg>
                    Account Settings
                </h2>
                <p class="text-gray-400 text-xs mt-1">Manage your profile information</p>
                <button onclick="document.getElementById('profile-modal').style.display='none'"
                    class="absolute top-6 right-6 text-gray-400 hover:text-white transition-colors">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12">
                        </path>
                    </svg>
                </button>
            </div>

            <div class="p-8">
                <form action="{{ route('staff.update_profile') }}" method="POST" class="space-y-6">
                    @csrf
                    @method('PUT')

                    <div>
                        <label
                            class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-2">Username</label>
                        <div class="relative group">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                                <svg class="h-4 w-4 text-gray-400 group-focus-within:text-[#c1bda4] transition-colors"
                                    fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                </svg>
                            </div>
                            <input type="text" name="username" value="{{ Auth::guard('staff')->user()->username }}"
                                class="w-full pl-10 bg-gray-50 border border-gray-200 p-3 rounded-xl focus:ring-2 focus:ring-[#c1bda4]/20 focus:border-[#c1bda4] transition-all outline-none text-sm font-medium"
                                required>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-2">Email
                            Address</label>
                        <div class="relative group">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                                <svg class="h-4 w-4 text-gray-400 group-focus-within:text-[#c1bda4] transition-colors"
                                    fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                </svg>
                            </div>
                            <input type="email" name="email" value="{{ Auth::guard('staff')->user()->email }}"
                                class="w-full pl-10 bg-gray-50 border border-gray-200 p-3 rounded-xl focus:ring-2 focus:ring-[#c1bda4]/20 focus:border-[#c1bda4] transition-all outline-none text-sm font-medium"
                                required>
                        </div>
                    </div>

                    <div class="flex flex-col gap-3 pt-4">
                        <button type="submit"
                            class="w-full py-3.5 bg-gray-900 text-white rounded-xl hover:bg-black font-bold shadow-lg shadow-gray-200 transition transform hover:-translate-y-0.5 active:scale-[0.98] flex justify-center items-center gap-2">
                            <span>Update Profile</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M5 13l4 4L19 7"></path>
                            </svg>
                        </button>
                        <button type="button" onclick="document.getElementById('profile-modal').style.display='none'"
                            class="w-full py-3 bg-white text-gray-500 border border-gray-200 rounded-xl hover:bg-gray-50 hover:text-gray-700 font-semibold transition text-sm">
                            Cancel
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>

</html>