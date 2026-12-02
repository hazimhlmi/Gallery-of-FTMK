<!DOCTYPE html>
<html lang="en" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <title>Gallery of FTMK</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Special+Elite&display=swap');

        /* Premium Animation Utilities */
        .reveal-on-scroll {
            opacity: 0;
            transform: translateY(30px);
            transition: all 0.8s cubic-bezier(0.22, 1, 0.36, 1);
            visibility: hidden;
        }

        .reveal-on-scroll.active {
            opacity: 1;
            transform: translateY(0);
            visibility: visible;
        }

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

        .animate-fade-in-up {
            animation: fadeInUp 0.6s ease-out forwards;
        }

        /* Staggered Loading Classes */
        .stagger-item {
            opacity: 0;
        }

        .stagger-item.loaded {
            animation: fadeInUp 0.6s ease-out forwards;
        }

        /* Hover Glow Effect */
        .hover-glow {
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            position: relative;
        }

        .hover-glow:hover {
            transform: translateY(-8px) scale(1.02);
            box-shadow: 0 20px 40px rgba(193, 189, 164, 0.15);
        }

        .hover-glow::after {
            content: '';
            position: absolute;
            inset: -1px;
            background: linear-gradient(45deg, transparent, rgba(193, 189, 164, 0.3), transparent);
            border-radius: inherit;
            z-index: -1;
            opacity: 0;
            transition: opacity 0.4s;
        }

        .hover-glow:hover::after {
            opacity: 1;
        }

        .font-special {
            font-family: 'Special Elite', cursive;
        }

        .award-card {
            transition: all 0.3s ease;
            border-left: 4px solid transparent;
        }

        .award-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
            border-left-color: #c1bda4;
        }

        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            z-index: 1000;
            justify-content: center;
            align-items: center;
        }

        .modal-content {
            background-color: white;
            padding: 2rem;
            border-radius: 8px;
            max-width: 600px;
            width: 90%;
            max-height: 80vh;
            overflow-y: auto;
        }

        .close-btn {
            position: absolute;
            top: 10px;
            right: 15px;
            font-size: 1.5rem;
            cursor: pointer;
        }

        /* New Flip Card Utilities */
        .perspective-1000 {
            perspective: 1000px;
        }

        .transform-style-3d {
            transform-style: preserve-3d;
        }

        .backface-hidden {
            backface-visibility: hidden;
        }

        .rotate-y-180 {
            transform: rotateY(180deg);
        }

        .flip-card-inner {
            transition: transform 0.6s;
        }

        .group:hover .flip-card-inner {
            transform: rotateY(180deg);
        }
    </style>
</head>

<body class="min-h-[3000px] bg-gray-900 text-white ">

    <!-- Navbar -->
    <!-- Navbar -->
    <nav
        class="w-full flex justify-between items-center px-6 xl:px-16 py-5 bg-[#0f172a]/90 backdrop-blur-md border-b border-white/5 sticky top-0 z-50 transition-all duration-300">
        <a href="{{ route('user_view.hometest') }}"
            class="text-xl xl:text-2xl font-bold font-special text-white tracking-wider">
            Gallery <span class="text-[#c1bda4]">Of</span> Ftmk
        </a>

        <!-- Desktop Menu -->
        <div class="hidden xl:flex items-center space-x-8">
            <ul class="flex space-x-8 text-lg font-special tracking-wide">
                <li><a href="{{ route('user_view.hometest') }}"
                        class="text-[#c1bda4] relative after:content-[''] after:absolute after:-bottom-1 after:left-0 after:w-full after:h-0.5 after:bg-[#c1bda4] transition-all duration-300">Home</a>
                </li>
                <li><a href="{{ route('user_view.achievement') }}"
                        class="text-gray-300 hover:text-[#c1bda4] transition-colors duration-300">Achievements</a></li>
                <li><a href="{{ route('user_view.product') }}"
                        class="text-gray-300 hover:text-[#c1bda4] transition-colors duration-300">Products</a></li>
                <li><a href="{{ route('user_view.contact') }}"
                        class="text-gray-300 hover:text-[#c1bda4] transition-colors duration-300">Contact Us</a></li>
                <li><a href="{{ route('user_view.report') }}"
                        class="text-gray-300 hover:text-[#c1bda4] transition-colors duration-300">Report</a></li>
            </ul>
            <a href="{{ route('login') }}"
                class="px-5 py-2 rounded-full border border-[#c1bda4] text-[#c1bda4] text-base font-semibold hover:bg-[#c1bda4] hover:text-[#0f172a] transition-all duration-300 shadow-lg hover:shadow-[#c1bda4]/20">
                Login
            </a>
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

            <ul class="flex-grow space-y-4">
                <li><a href="{{ route('user_view.hometest') }}"
                        class="block px-4 py-3 rounded-lg hover:bg-gray-800 transition {{ request()->routeIs('user_view.hometest') ? 'text-[#c1bda4] bg-gray-800' : 'text-gray-300' }}">Home</a>
                </li>
                <li><a href="{{ route('user_view.achievement') }}"
                        class="block px-4 py-3 rounded-lg hover:bg-gray-800 transition {{ request()->routeIs('user_view.achievement') ? 'text-[#c1bda4] bg-gray-800' : 'text-gray-300' }}">Achievements</a>
                </li>
                <li><a href="{{ route('user_view.product') }}"
                        class="block px-4 py-3 rounded-lg hover:bg-gray-800 transition {{ request()->routeIs('user_view.product') ? 'text-[#c1bda4] bg-gray-800' : 'text-gray-300' }}">Products</a>
                </li>
                <li><a href="{{ route('user_view.contact') }}"
                        class="block px-4 py-3 rounded-lg hover:bg-gray-800 transition {{ request()->routeIs('user_view.contact') ? 'text-[#c1bda4] bg-gray-800' : 'text-gray-300' }}">Contact
                        Us</a></li>
                <li><a href="{{ route('user_view.report') }}"
                        class="block px-4 py-3 rounded-lg hover:bg-gray-800 transition {{ request()->routeIs('user_view.report') ? 'text-[#c1bda4] bg-gray-800' : 'text-gray-300' }}">Report</a>
                </li>
            </ul>

            <div class="border-t border-gray-700 pt-6 mt-4">
                <a href="{{ route('login') }}"
                    class="block w-full text-center py-3 rounded-lg bg-[#c1bda4]/10 text-[#c1bda4] border border-[#c1bda4]/50 hover:bg-[#c1bda4] hover:text-[#0f172a] transition font-semibold">
                    Login
                </a>
            </div>
        </div>
    </div>

    <!-- Hero Section -->
    <section class="relative h-[85vh] flex items-center justify-center overflow-hidden bg-gray-900">
        <!-- Background Image -->
        <div class="absolute inset-0 z-0">
            <img src="{{ asset('images/mainPicUTeM.jpg') }}" alt="FTMK Main Building"
                class="w-full h-full object-cover opacity-90">
            <!-- Modern Gradient Overlay -->
            <div class="absolute inset-0 bg-gradient-to-t from-gray-900 via-gray-900/40 to-transparent"></div>
            <div class="absolute inset-0 bg-gradient-to-r from-gray-900/80 via-transparent to-gray-900/80"></div>
        </div>

        <!-- Content -->
        <div class="relative z-10 text-center px-6 max-w-[1600px] mx-auto reveal-on-scroll">
            <div
                class="inline-flex items-center px-4 py-2 rounded-full bg-yellow-500/10 border border-yellow-500/20 text-yellow-400 text-sm font-medium mb-8 backdrop-blur-sm animate-fade-in-up">
                <span class="w-2 h-2 rounded-full bg-yellow-500 mr-2 animate-pulse"></span>
                Welcome to FTMK Gallery
            </div>
            <h1 class="text-5xl md:text-7xl font-extrabold text-white mb-6 tracking-tight leading-tight animate-fade-in-up"
                style="animation-delay: 0.2s">
                Innovating the <span
                    class="text-transparent bg-clip-text bg-gradient-to-r from-[#c1bda4] to-white">Future</span>
            </h1>
            <p class="text-lg md:text-xl text-gray-300 mb-10 max-w-2xl mx-auto leading-relaxed animate-fade-in-up"
                style="animation-delay: 0.4s">
                Explore the pinnacle of academic achievements and innovative research at the Faculty of Information and
                Communication Technology.
            </p>
            <div class="flex flex-col sm:flex-row items-center justify-center gap-4 animate-fade-in-up"
                style="animation-delay: 0.6s">
                <a href="{{ route('user_view.product') }}"
                    class="w-full sm:w-auto px-8 py-4 bg-[#c1bda4] text-[#0f172a] font-bold rounded-full hover:bg-white transition-all duration-300 transform hover:scale-105 shadow-xl shadow-[#c1bda4]/10">
                    Explore Products
                </a>
                <a href="#carousel"
                    class="w-full sm:w-auto px-8 py-4 bg-white/5 text-white font-bold rounded-full hover:bg-white/10 border border-white/10 transition-all duration-300 backdrop-blur-md">
                    Learn More
                </a>
            </div>
        </div>
    </section>


    <!-- Section Divider -->
    <div class="w-full bg-gray-900 py-4 flex justify-center items-center">
        <div class="h-px w-32 bg-gradient-to-r from-transparent via-[#c1bda4]/50 to-transparent"></div>
        <div class="w-2 h-2 rounded-full border border-[#c1bda4]/30 mx-4"></div>
        <div class="h-px w-32 bg-gradient-to-r from-transparent via-[#c1bda4]/50 to-transparent"></div>
    </div>


    <div>
        <!-- Carousel Section -->
        <section id="carousel" class="relative z-10 w-full bg-white pt-12 pb-24 reveal-on-scroll overflow-hidden">
            <div
                class="relative max-w-full mx-auto md:px-8 rounded-3xl shadow-2xl overflow-hidden h-[300px] md:h-[600px]">
                <div class="carousel-container flex transition-transform duration-700 ease-in-out h-full"
                    id="carousel-inner">
                    @forelse ($slides as $index => $slide)
                        <div class="carousel-slide min-w-full h-full relative overflow-hidden">
                            <!-- Main Image (Full Cover) -->
                            <img src="{{ asset($slide->image) }}" alt="Carousel Slide"
                                class="w-full h-full object-cover shadow-2xl transition-transform duration-700 hover:scale-105">

                            <!-- Optional Overlay for better text readability if added later -->
                            <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent"></div>
                        </div>
                    @empty
                        <div class="carousel-slide min-w-full h-full relative overflow-hidden">
                            <img src="{{ asset('images/carousel-1.png') }}" alt="FTMK Exhibition"
                                class="w-full h-full object-cover shadow-2xl">
                        </div>
                    @endforelse
                </div>

                <!-- Navigation Buttons -->
                <button id="prev-button"
                    class="absolute top-1/2 left-5 -translate-y-1/2 p-3 bg-white/80 hover:bg-white rounded-full shadow-lg z-20 transition backdrop-blur-sm">
                    <svg class="w-6 h-6 text-gray-800" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                    </svg>
                </button>

                <button id="next-button"
                    class="absolute top-1/2 right-5 -translate-y-1/2 p-3 bg-white/80 hover:bg-white rounded-full shadow-lg z-20 transition backdrop-blur-sm">
                    <svg class="w-6 h-6 text-gray-800" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                    </svg>
                </button>
            </div>

            <!-- SVG Curved Divider (Transition to Light Achievements) -->
            <div class="absolute bottom-0 left-0 w-full overflow-hidden line-height-0">
                <svg viewBox="0 0 1200 120" preserveAspectRatio="none"
                    class="relative block w-[calc(100%+1.3px)] h-[80px] fill-current text-gray-50">
                    <path
                        d="M321.39,56.44c58-10.79,114.16-30.13,172-41.86,82.39-16.72,168.19-17.73,250.45-.39C823.78,31,906.67,72,985.66,92.83c70.05,18.48,146.53,26.09,214.34,3V120H0V95.8C58.47,113.16,145.68,118.84,191,104,242.43,87.05,263.4,70.82,321.39,56.44Z">
                    </path>
                </svg>
            </div>
        </section>

        <!-- Section Barrier Badge -->
        <div class="relative z-30 -mt-6 flex justify-center">
            <div
                class="px-8 py-2.5 bg-white rounded-full shadow-[0_10px_30px_rgba(0,0,0,0.08)] border border-gray-100 flex items-center gap-4 transition-transform hover:scale-105 duration-300">
                <div class="w-1.5 h-1.5 rounded-full bg-[#c1bda4]"></div>
                <span class="text-[11px] font-black tracking-[0.4em] text-gray-400 uppercase">Gallery Highlights</span>
                <div class="w-1.5 h-1.5 rounded-full bg-[#c1bda4]"></div>
            </div>
        </div>

        <!-- Recent Achievements Section -->
        <section class="w-full bg-gray-50 py-16 px-4 md:px-8 relative reveal-on-scroll">
            <div class="max-w-[1600px] mx-auto">
                <!-- Section Header -->
                <div class="text-center mb-12">
                    <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">Recent Achievements</h2>
                    <p class="text-gray-600 text-lg max-w-2xl mx-auto">
                        Stay updated with the latest accomplishments of FTMK lecturers and staff, showcasing their
                        dedication and contributions to the field.
                    </p>
                </div>

                <!-- Achievements Grid -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-12" id="achievements-container">
                    <!-- Achievements will be loaded by JavaScript -->
                </div>

                <!-- View All Button -->
                <div class="text-center">
                    <a href="{{ route('user_view.achievement') }}"
                        class="inline-block px-8 py-3 bg-[#c1bda4] text-gray-900 font-bold rounded-lg hover:bg-[#d4cfb4] transform hover:-translate-y-0.5 transition-all duration-300 shadow-lg hover:shadow-[#c1bda4]/20">
                        View All Achievements
                    </a>
                </div>
            </div>

            <!-- SVG Curved Divider (Transition to Dark Products) -->
            <div class="absolute bottom-0 left-0 w-full overflow-hidden line-height-0 translate-y-[100%] z-20">
                <svg viewBox="0 0 1200 120" preserveAspectRatio="none"
                    class="relative block w-[calc(100%+1.3px)] h-[80px] fill-current text-gray-800">
                    <path
                        d="M321.39,56.44c58-10.79,114.16-30.13,172-41.86,82.39-16.72,168.19-17.73,250.45-.39C823.78,31,906.67,72,985.66,92.83c70.05,18.48,146.53,26.09,214.34,3V120H0V95.8C58.47,113.16,145.68,118.84,191,104,242.43,87.05,263.4,70.82,321.39,56.44Z">
                    </path>
                </svg>
            </div>
        </section>

        <!-- Featured Projects Section -->
        <section class="w-full bg-gray-800 pt-32 pb-16 px-4 md:px-8 reveal-on-scroll">
            <div class="max-w-[1600px] mx-auto">
                <!-- Section Header -->
                <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-12">
                    <div>
                        <h2 class="text-3xl md:text-4xl font-bold text-white mb-2">Latest Products</h2>
                        <p class="text-gray-300 text-lg">Discover our latest products and research </p>
                    </div>
                </div>

                <!-- Filter Buttons Removed -->

                <!-- Projects Grid -->
                <!-- Projects Grid -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8" id="products-grid-container">
                    <!-- Projects will be loaded by JavaScript -->
                </div>

                <!-- View More Button -->
                <div class="mt-12 text-center">
                    <a href="{{ route('user_view.product') }}"
                        class="inline-block px-8 py-3 rounded-full border-2 border-[#c1bda4] text-[#c1bda4] font-semibold hover:bg-[#c1bda4] hover:text-gray-900 transition-all duration-300">
                        View More Products
                    </a>
                </div>
            </div>
        </section>

        <!-- Statistics Section -->
        <section id="stats-section"
            class="w-full bg-[#0f172a] py-20 px-4 md:px-8 border-t border-gray-800 reveal-on-scroll">
            <div class="max-w-[1600px] mx-auto">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8 text-center">
                    <!-- Total Visitors -->
                    <div
                        class="p-8 rounded-2xl bg-gray-900/50 shadow-lg border border-gray-800 transform hover:scale-105 transition duration-300">
                        <div
                            class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-[#c1bda4]/10 text-[#c1bda4] mb-4">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z">
                                </path>
                            </svg>
                        </div>
                        <h3 class="text-4xl font-bold text-white mb-2 counter" data-target="{{ $totalVisitors }}">0</h3>
                        <p class="text-gray-300 font-medium tracking-wide">Total Visitors for Today</p>
                    </div>

                    <!-- Total Achievements -->
                    <div
                        class="p-8 rounded-2xl bg-gray-900/50 shadow-lg border border-gray-800 transform hover:scale-105 transition duration-300">
                        <div
                            class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-[#c1bda4]/10 text-[#c1bda4] mb-4">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z">
                                </path>
                            </svg>
                        </div>
                        <h3 class="text-4xl font-bold text-white mb-2 counter" data-target="{{ $totalAchievements }}">0
                        </h3>
                        <p class="text-gray-300 font-medium tracking-wide">Total Achievements</p>
                    </div>

                    <!-- Total Products -->
                    <div
                        class="p-8 rounded-2xl bg-gray-900/50 shadow-lg border border-gray-800 transform hover:scale-105 transition duration-300">
                        <div
                            class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-[#c1bda4]/10 text-[#c1bda4] mb-4">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19.428 15.428a2 2 0 00-1.022-.547l-2.384-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z">
                                </path>
                            </svg>
                        </div>
                        <h3 class="text-4xl font-bold text-white mb-2 counter" data-target="{{ $totalProducts }}">0</h3>
                        <p class="text-gray-300 font-medium tracking-wide">Total Products</p>
                    </div>
                </div>
            </div>
        </section>


        <!-- Footer -->
        <footer class="bg-[#0f172a] border-t border-gray-800 pt-16 pb-8 text-gray-300">
            <div class="max-w-[1600px] mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12 mb-12">
                    <!-- Brand Section -->
                    <div class="space-y-6">
                        <div class="flex items-center space-x-3">
                            <h2 class="text-2xl font-bold font-special text-white tracking-widest">
                                Gallery <span class="text-[#c1bda4]">Of</span> FTMK
                            </h2>
                        </div>
                        <p class="text-sm leading-relaxed text-gray-400">
                            Showcasing excellence in innovation, research, and creativity from the Faculty of
                            Information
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
                            <li><a href="{{ route('user_view.hometest') }}"
                                    class="hover:text-[#c1bda4] hover:pl-2 transition-all duration-300 flex items-center"><span
                                        class="mr-2">›</span> Home</a></li>
                            <li><a href="{{ route('user_view.achievement') }}"
                                    class="hover:text-[#c1bda4] hover:pl-2 transition-all duration-300 flex items-center"><span
                                        class="mr-2">›</span> Achievements</a></li>
                            <li><a href="{{ route('user_view.product') }}"
                                    class="hover:text-[#c1bda4] hover:pl-2 transition-all duration-300 flex items-center"><span
                                        class="mr-2">›</span> Products</a></li>
                            <li><a href="{{ route('user_view.report') }}"
                                    class="hover:text-[#c1bda4] hover:pl-2 transition-all duration-300 flex items-center"><span
                                        class="mr-2">›</span> Report</a></li>
                            <li><a href="{{ route('user_view.contact') }}"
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
                                <span>Faculty of Information and Communication Technology,<br>Universiti Teknikal
                                    Malaysia Melaka,<br>Hang Tuah Jaya, 76100 Gen, Melaka.</span>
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
                        <div
                            class="w-full h-48 bg-gray-800 rounded-lg overflow-hidden shadow-lg border border-gray-700">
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
                        &copy; 2025 Faculty of Information and Communication Technology (FTMK), UTeM. All rights
                        reserved.
                    </p>
                    <div class="flex space-x-6">
                        <a href="#" class="hover:text-[#c1bda4] transition">Privacy Policy</a>
                        <a href="#" class="hover:text-[#c1bda4] transition">Terms of Use</a>
                    </div>
                </div>
            </div>
        </footer>

        <!-- Achievement Modal -->
        <div id="achievement-modal" class="modal">
            <div class="modal-content relative">
                <span class="close-btn" id="close-achievement-modal">&times;</span>
                <div id="achievement-modal-content">
                    <!-- Modal content will be loaded here -->
                </div>
            </div>
        </div>

        <!-- Carousel Script -->
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                const carouselInner = document.getElementById('carousel-inner');
                const slides = document.querySelectorAll('.carousel-slide');
                const prevButton = document.getElementById('prev-button');
                const nextButton = document.getElementById('next-button');
                let currentSlide = 0;
                let autoSlideInterval;

                const updateSlides = () => {
                    carouselInner.style.transform = `translateX(-${currentSlide * 100}%)`;
                };

                const nextSlide = () => {
                    currentSlide = (currentSlide + 1) % slides.length;
                    updateSlides();
                };

                const prevSlide = () => {
                    currentSlide = (currentSlide - 1 + slides.length) % slides.length;
                    updateSlides();
                };

                nextButton.addEventListener('click', nextSlide);
                prevButton.addEventListener('click', prevSlide);

                // Auto slide
                const startAutoSlide = () => {
                    autoSlideInterval = setInterval(nextSlide, 4000);
                };

                const stopAutoSlide = () => clearInterval(autoSlideInterval);

                const carousel = document.getElementById('carousel');
                if (carousel) {
                    carousel.addEventListener('mouseenter', stopAutoSlide);
                    carousel.addEventListener('mouseleave', startAutoSlide);
                }

                // Initialize carousel
                updateSlides();
                startAutoSlide();
            });

            // Projects Data (Synced with Product Page)
            const products = @json($products);

            // Base URL for assets
            const baseUrl = "{{ asset('') }}";

            // Helper to get correct image URL
            function getImageUrl(path) {
                if (!path) return '';
                if (path.startsWith('http') || path.startsWith('/')) {
                    return path;
                }
                return baseUrl + path;
            }

            // Configuration - Updated to match actual database categories
            const categoryColors = {
                'AI & Machine Learning': { bg: 'bg-blue-900', text: 'text-blue-200' },
                'Education Technology': { bg: 'bg-green-900', text: 'text-green-200' },
                'Internet of Things': { bg: 'bg-purple-900', text: 'text-purple-200' },
                // Legacy support
                fyp: { bg: 'bg-blue-900', text: 'text-blue-200' },
                research: { bg: 'bg-green-900', text: 'text-green-200' },
                lecturer: { bg: 'bg-purple-900', text: 'text-purple-200' },
                // Default fallback
                default: { bg: 'bg-gray-900', text: 'text-gray-200' }
            };

            const categoryLabels = {
                'AI & Machine Learning': "AI & Machine Learning",
                'Education Technology': "Education Technology",
                'Internet of Things': "Internet of Things",
                // Legacy support
                fyp: "Final Year Project",
                research: "Research Project",
                lecturer: "Subject Product",
            };

            // DOM Elements (assigned inside DOMContentLoaded)
            let productsContainer, achievementsContainer, projectModal, modalContent, closeModalBtn;
            let achievementModal, achievementModalContent, closeAchievementModalBtn;

            // Initialize products
            function initProducts() {
                renderProducts(products);
            }

            // Render products to the grid
            function renderProducts(productsToRender) {
                if (!productsContainer) {
                    console.error('products-grid-container not found!');
                    return;
                }

                productsContainer.innerHTML = '';

                if (!productsToRender || productsToRender.length === 0) {
                    console.log('No products to render');
                    productsContainer.innerHTML = `
                <div class="col-span-full text-center py-12">
                    <div class="text-gray-400 text-lg">No products found</div>
                    <p class="text-gray-500 mt-2">Check back later for new updates</p>
                </div>
            `;
                    return;
                }

                console.log('Rendering', productsToRender.length, 'products');
                productsToRender.forEach((product, index) => {
                    try {
                        const productCard = createProductCard(product);
                        productCard.classList.add('stagger-item');
                        productCard.style.animationDelay = `${index * 0.1}s`;
                        productsContainer.appendChild(productCard);

                        // Force a reflow or use a timeout to trigger animation
                        setTimeout(() => productCard.classList.add('loaded'), 10);
                    } catch (e) {
                        console.error('Error rendering product card:', e, product);
                    }
                });
            }

            // Create individual product card
            function createProductCard(product) {
                const card = document.createElement('div');
                card.className = 'bg-gray-900 rounded-xl overflow-hidden shadow-lg hover:shadow-xl transition-all duration-300 product-card';
                // Data-category attribute kept for compatibility but not used for filtering anymore
                card.setAttribute('data-category', product.category);

                // Get category colors with fallback for unknown categories
                const colors = categoryColors[product.category] || categoryColors.default;
                const label = categoryLabels[product.category] || product.category;

                card.innerHTML = `
            <div class="h-48 overflow-hidden">
                <img src="${getImageUrl(product.image)}" alt="${product.title}" class="w-full h-full object-cover transform transition-transform duration-500 hover:scale-110">
            </div>
            <div class="p-6">
                <div class="flex justify-between items-center mb-4">
                    <span class="${colors.bg} ${colors.text} text-xs font-semibold px-3 py-1 rounded-full">
                        ${label}
                    </span>
                    <span class="text-gray-400 text-sm">${product.date}</span>
                </div>
                <h3 class="text-xl font-bold text-white mb-3">${product.title}</h3>
                <p class="text-gray-300 mb-6 line-clamp-3 text-justify">${product.description}</p>
                <div class="flex justify-between items-center">
                    <div class="flex items-center">
                        <div class="w-8 h-8 bg-gray-700 rounded-full flex items-center justify-center mr-2">
                            <span class="text-xs font-bold">${product.researcher_initials || 'RP'}</span>
                        </div>
                        <span class="text-gray-300 text-sm">${product.researcher || 'Researcher'}</span>
                    </div>
                    <a href="${product.url}" class="px-4 py-2 text-sm font-semibold bg-[#c1bda4] text-gray-900 rounded-md hover:bg-[#b3ac8e] transition">
                        Details
                    </a>
                </div>
            </div>
        `;

                return card;
            }





            // Recent Achievements Data
            const achievements = @json($achievements);

            // Achievements logic will use the top-level let variables

            // Initialize achievements
            function initAchievements() {
                renderAchievements();
                setupAchievementEventListeners();
            }

            // Render achievements to the grid - Design similar to Lecturer Honors
            function renderAchievements() {
                if (!achievementsContainer) {
                    console.error('achievements-container not found!');
                    return;
                }

                achievementsContainer.innerHTML = '';

                if (!achievements || achievements.length === 0) {
                    console.log('No achievements to render');
                    achievementsContainer.innerHTML = '<div class="col-span-full text-center py-12 text-gray-500">No achievements found</div>';
                    return;
                }

                console.log('Rendering', achievements.length, 'achievements');
                achievements.forEach((achievement, index) => {
                    try {
                        const achievementCard = createAchievementCard(achievement);
                        achievementCard.classList.add('stagger-item');
                        achievementCard.style.animationDelay = `${index * 0.1}s`;
                        achievementsContainer.appendChild(achievementCard);

                        // Force a reflow or use a timeout to trigger animation
                        setTimeout(() => achievementCard.classList.add('loaded'), 10);
                    } catch (e) {
                        console.error('Error rendering achievement card:', e, achievement);
                    }
                });
            }

            // Create individual achievement card - Design similar to Lecturer Honors
            function createAchievementCard(achievement) {
                const card = document.createElement('div');
                card.className = 'group w-full h-auto mb-6 hover-glow'; // Added hover-glow

                card.innerHTML = `
                <!-- Flip Container (Fixed Height) -->
                <div class="perspective-1000 h-80 w-full relative z-10 cursor-pointer">
                    <div class="flip-card-inner relative w-full h-full text-center transition-transform duration-500 transform-style-3d group-hover:rotate-y-180 rounded-xl shadow-lg">
                        <!-- Front Face (Image with Blurred BG) -->
                        <div class="absolute w-full h-full backface-hidden rounded-xl overflow-hidden bg-gray-100">
                             <!-- Blurred Background Layer -->
                             <div class="absolute inset-0 bg-cover bg-center blur-md opacity-40 scale-110"
                                 style="background-image: url('${getImageUrl(achievement.image)}');"></div>
                             
                             <!-- Main Image (Contains full certificate) -->
                             <img src="${getImageUrl(achievement.image)}" alt="${achievement.title}" 
                                  class="relative w-full h-full object-contain z-10 drop-shadow-md">
                        </div>
                        <!-- Back Face (Details) -->
                        <div class="absolute w-full h-full bg-gray-900 text-white rounded-xl backface-hidden rotate-y-180 flex flex-col justify-center items-center p-6 border border-gray-700">
                             <p class="text-sm text-[#c1bda4] mb-4 font-semibold">${achievement.date}</p>
                             <p class="text-gray-300 mb-6 line-clamp-4 text-sm text-justify">${achievement.description}</p>
                             <a href="${achievement.url}" class="px-6 py-2 bg-[#c1bda4] text-gray-900 rounded-full font-bold hover:bg-white transition-colors duration-300">
                                View Details
                             </a>
                        </div>
                    </div>
                </div>
                <!-- Title Below Card -->
                <div class="mt-6 text-center px-2 h-auto min-h-[3rem]">
                    <h3 class="text-lg font-bold text-gray-900 group-hover:text-[#c1bda4] transition-colors leading-tight">${achievement.title}</h3>
                </div>
                `;
                return card;
            }

            // Setup achievement event listeners
            function setupAchievementEventListeners() {
                // Close modal events
                closeAchievementModalBtn.addEventListener('click', closeAchievementModal);
                achievementModal.addEventListener('click', handleAchievementModalClick);
                document.addEventListener('keydown', handleAchievementEscapeKey);
            }

            function handleAchievementModalClick(e) {
                if (e.target === achievementModal) {
                    closeAchievementModal();
                }
            }

            function handleAchievementEscapeKey(e) {
                if (e.key === 'Escape') {
                    closeAchievementModal();
                }
            }

            function closeAchievementModal() {
                achievementModal.style.display = 'none';
            }

            // Initialize when DOM is loaded
            document.addEventListener('DOMContentLoaded', () => {
                // Assign DOM Elements
                productsContainer = document.getElementById('products-grid-container');
                projectModal = document.getElementById('project-modal');
                modalContent = document.getElementById('modal-content');
                closeModalBtn = document.getElementById('close-modal');

                achievementsContainer = document.getElementById('achievements-container');
                achievementModal = document.getElementById('achievement-modal');
                achievementModalContent = document.getElementById('achievement-modal-content');
                closeAchievementModalBtn = document.getElementById('close-achievement-modal');

                console.log('DOM Content Loaded - initializing components...');
                try {
                    console.log('Initializing products...');
                    initProducts();
                } catch (e) {
                    console.error('Error initializing products:', e);
                }

                try {
                    console.log('Initializing achievements...');
                    initAchievements();
                } catch (e) {
                    console.error('Error initializing achievements:', e);
                }

                // Counter Animation - Improved
                const counters = document.querySelectorAll('.counter');
                const animationDuration = 1500; // 1.5 seconds
                const frameDuration = 20; // 20ms per frame
                const totalFrames = animationDuration / frameDuration;

                const animateCounters = () => {

                    counters.forEach(counter => {
                        const target = +counter.getAttribute('data-target');

                        // Dynamic duration: fast for small numbers (0.5s), scaling up to 1.5s
                        const duration = Math.min(1500, Math.max(500, target * 100));
                        const frameDuration = 20;
                        const totalFrames = duration / frameDuration;
                        const increment = target / totalFrames;

                        let currentCount = 0;
                        let frame = 0;

                        const updateCount = () => {
                            frame++;
                            currentCount += increment;

                            if (frame < totalFrames) {
                                counter.innerText = Math.floor(currentCount); // Show integer
                                setTimeout(updateCount, frameDuration);
                            } else {
                                counter.innerText = target; // Ensure exact match at end
                            }
                        };

                        // Reset to 0 before starting
                        counter.innerText = '0';
                        updateCount();
                    });
                };

                const counterObserver = new IntersectionObserver((entries, observer) => {
                    entries.forEach(entry => {

                        if (entry.isIntersecting) {
                            animateCounters();
                            observer.disconnect(); // Run once
                        }
                    });
                }, { threshold: 0.2 }); // Trigger when 20% visible

                const statsSection = document.getElementById('stats-section');
                if (statsSection) {
                    counterObserver.observe(statsSection);
                }

                // Global Reveal on Scroll Observer
                const revealObserver = new IntersectionObserver((entries) => {
                    entries.forEach(entry => {
                        if (entry.isIntersecting) {
                            entry.target.classList.add('active');
                        }
                    });
                }, { threshold: 0.1 });

                document.querySelectorAll('.reveal-on-scroll').forEach(el => revealObserver.observe(el));
            });
        </script>
    </div>

    @include('partials.fade_animation')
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
</body>

</html>