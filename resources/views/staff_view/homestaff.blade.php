<!DOCTYPE html>
<html lang="en" class="scroll-smooth">


<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <title>Gallery of FTMK - Staff Portal</title>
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

<body class="min-h-[2000px] bg-gray-900 text-white ">

    <!-- Navbar -->
    <nav
        class="w-full flex justify-between items-center px-6 md:px-16 py-5 bg-[#0f172a]/90 backdrop-blur-md border-b border-white/5 sticky top-0 z-50 transition-all duration-300">
        <div class="flex flex-col xl:flex-row xl:items-center gap-2 xl:gap-4">
            <a href="{{ route('staff_view.homestaff') }}"
                class="text-xl md:text-2xl font-bold font-special text-white tracking-wider">
                Gallery <span class="text-[#c1bda4]">Of</span> Ftmk <span
                    class="text-sm text-gray-500 font-sans ml-2">(Staff)</span>
            </a>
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

            <ul class="flex-grow space-y-4">
                <li><a href="{{ route('staff_view.homestaff') }}"
                        class="block px-4 py-3 rounded-lg hover:bg-gray-800 transition {{ request()->routeIs('staff_view.homestaff') ? 'text-[#c1bda4] bg-gray-800' : 'text-gray-300' }}">Home</a>
                </li>
                <li><a href="{{ route('staff_view.achievement') }}"
                        class="block px-4 py-3 rounded-lg hover:bg-gray-800 transition {{ request()->routeIs('staff_view.achievement') ? 'text-[#c1bda4] bg-gray-800' : 'text-gray-300' }}">Achievements</a>
                </li>
                <li><a href="{{ route('staff_view.product') }}"
                        class="block px-4 py-3 rounded-lg hover:bg-gray-800 transition {{ request()->routeIs('staff_view.product') ? 'text-[#c1bda4] bg-gray-800' : 'text-gray-300' }}">Products</a>
                </li>
                <li><a href="{{ route('staff_view.contact') }}"
                        class="block px-4 py-3 rounded-lg hover:bg-gray-800 transition {{ request()->routeIs('staff_view.contact') ? 'text-[#c1bda4] bg-gray-800' : 'text-gray-300' }}">Contact</a>
                </li>
                <li><a href="{{ route('staff_view.report') }}"
                        class="block px-4 py-3 rounded-lg hover:bg-gray-800 transition {{ request()->routeIs('staff_view.report') ? 'text-[#c1bda4] bg-gray-800' : 'text-gray-300' }}">Report</a>
                </li>
                <li><a href="{{ route('staff.archives') }}"
                        class="block px-4 py-3 rounded-lg hover:bg-gray-800 transition {{ request()->routeIs('staff.archives') ? 'text-[#c1bda4] bg-gray-800' : 'text-gray-300' }}">View
                        Archives</a></li>
            </ul>

            <div class="border-t border-gray-700 pt-6 mt-4">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit"
                        class="w-full py-3 rounded-lg bg-red-600/10 text-red-500 border border-red-500/50 hover:bg-red-600 hover:text-white transition font-semibold">
                        Logout
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Success Message -->
    @if(session('success'))
        <div id="success-alert" class="bg-green-500 text-white p-4 text-center transition-opacity duration-1000">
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

    @if($errors->any())
        <div class="bg-red-500 text-white p-4 text-center">
            <ul class="list-none">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Pending Achievements Reminder (Global Partial) -->
    @include('staff_view.partials.reminder')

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
                Welcome, {{ Auth::guard('staff')->user()->username ?? 'Staff' }}
                <button onclick="document.getElementById('profile-modal').style.display='flex'"
                    class="ml-3 px-2 py-0.5 text-[9px] uppercase tracking-widest font-bold bg-white/10 text-white border border-white/20 rounded-md hover:bg-white hover:text-gray-900 transition-all duration-300 flex items-center gap-1">
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                    </svg>
                    Profile
                </button>
            </div>

            <h1 class="text-5xl md:text-7xl font-bold text-white mb-8 tracking-tight leading-tight animate-fade-in-up"
                style="animation-delay: 0.2s">
                Staff Management <span
                    class="text-transparent bg-clip-text bg-gradient-to-r from-blue-400 to-cyan-400">Portal</span>
            </h1>

            <p class="text-lg md:text-xl text-gray-300 mb-12 leading-relaxed max-w-3xl mx-auto font-light animate-fade-in-up"
                style="animation-delay: 0.4s">
                Manage achievements and products. Keep the gallery up to date with the latest innovations.
            </p>

            <div class="flex flex-col sm:flex-row gap-5 justify-center items-center animate-fade-in-up"
                style="animation-delay: 0.6s">
                <a href="#carousel"
                    class="group relative px-8 py-4 bg-white text-gray-900 rounded-full font-semibold transition-all duration-300 shadow-[0_0_20px_rgba(255,255,255,0.2)] hover:shadow-[0_0_30px_rgba(255,255,255,0.4)] hover:-translate-y-1">
                    Manage Content
                    <span
                        class="absolute inset-0 rounded-full border-2 border-white opacity-0 group-hover:opacity-100 group-hover:scale-105 transition-all duration-300"></span>
                </a>
            </div>
        </div>
    </section>

    <!-- Section Divider -->
    <div class="w-full bg-gray-900 py-4 flex justify-center items-center">
        <div class="h-px w-32 bg-gradient-to-r from-transparent via-blue-500/50 to-transparent"></div>
        <div class="w-2 h-2 rounded-full border border-blue-500/30 mx-4"></div>
        <div class="h-px w-32 bg-gradient-to-r from-transparent via-blue-500/50 to-transparent"></div>
    </div>


    <div>
        <!-- Carousel Section -->
        <section id="carousel" class="relative z-10 w-full bg-white pt-12 pb-24 reveal-on-scroll overflow-hidden">
            <div
                class="relative max-w-full mx-auto md:px-8 rounded-3xl shadow-2xl overflow-hidden h-[300px] md:h-[600px]">
                <div class="carousel-container flex transition-transform duration-700 ease-in-out h-full"
                    id="carousel-inner">
                    @forelse ($slides as $index => $slide)
                        <div class="carousel-slide min-w-full h-full relative group overflow-hidden">
                            <!-- Main Image (Full Cover) -->
                            <img src="{{ asset($slide->image) }}" alt="Carousel Slide"
                                class="w-full h-full object-cover shadow-2xl transition-transform duration-700 group-hover:scale-105">
                        </div>
                    @empty
                        <div class="carousel-slide min-w-full h-full relative flex items-center justify-center bg-gray-100">
                            <p class="text-gray-500 font-medium">No slides available. Contact admin to add images!</p>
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
                    <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">My Recent Achievements</h2>
                </div>

                <!-- Achievements Grid -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-12" id="achievements-container">
                    <!-- Achievements will be loaded by JavaScript -->
                </div>

                <!-- View All Button -->
                <div class="text-center">
                    <a href="{{ route('staff_view.achievement') }}"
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
                        <h2 class="text-3xl md:text-4xl font-bold text-white mb-2">My Latest Products</h2>
                        <p class="text-gray-300 text-lg">Manage your innovations and research achievements</p>
                    </div>
                </div>

                <!-- Projects Grid -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8" id="projects-container">
                    <!-- Projects will be loaded by JavaScript -->
                </div>

                <!-- View More Button -->
                <div class="mt-12 text-center">
                    <a href="{{ route('staff_view.product') }}"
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
                        <p class="text-gray-300 font-medium tracking-wide">My Achievements</p>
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
                        <p class="text-gray-300 font-medium tracking-wide">My Products</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Project View/Detail Modal -->
        <div id="project-modal"
            class="fixed inset-0 bg-black bg-opacity-75 flex items-center justify-center z-50 hidden">
            <div class="bg-gray-800 rounded-xl max-w-4xl w-full mx-4 max-h-[90vh] overflow-y-auto">
                <div class="relative">
                    <button id="close-modal"
                        class="absolute top-4 right-4 text-white bg-gray-900 rounded-full p-2 hover:bg-gray-700 transition z-10">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                    <div id="modal-content" class="p-6"></div>
                </div>
            </div>
        </div>


        <!-- Profile Modal -->
        <div id="profile-modal" class="modal">
            <div
                class="modal-content text-gray-800 max-w-md bg-white border-0 shadow-2xl rounded-2xl overflow-hidden p-0">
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
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12"></path>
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
                            <button type="button"
                                onclick="document.getElementById('profile-modal').style.display='none'"
                                class="w-full py-3 bg-white text-gray-500 border border-gray-200 rounded-xl hover:bg-gray-50 hover:text-gray-700 font-semibold transition text-sm">
                                Cancel
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Add Product Modal -->
        <div id="add-product-modal" class="modal">
            <div
                class="modal-content text-gray-800 max-w-2xl bg-white/95 backdrop-blur shadow-2xl border border-gray-200">
                <span class="close-btn hover:text-red-500 transition"
                    onclick="document.getElementById('add-product-modal').style.display='none'">&times;</span>
                <h2 class="text-2xl font-bold mb-6 text-gray-900 border-b pb-2">Add New Product</h2>
                <form action="{{ route('staff.store_product') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="grid grid-cols-2 gap-6">
                        <div class="mb-4">
                            <label class="block text-sm font-bold mb-2 text-gray-700">Product Title</label>
                            <input type="text" name="title"
                                class="w-full bg-gray-50 border border-gray-300 p-2.5 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                required>
                        </div>
                        <div class="mb-4">
                            <label class="block text-sm font-bold mb-2 text-gray-700">Category</label>
                            <select name="category"
                                class="w-full bg-gray-50 border border-gray-300 p-2.5 rounded-lg focus:ring-2 focus:ring-blue-500"
                                required>
                                <option value="">Select Category</option>
                                @if(isset($productCategories))
                                    @foreach($productCategories as $cat)
                                        <option value="{{ $cat }}">{{ $cat }}</option>
                                    @endforeach
                                @endif
                            </select>
                        </div>
                        <div class="mb-4">
                            <label class="block text-sm font-bold mb-2 text-gray-700">Date</label>
                            <input type="date" name="date"
                                class="w-full bg-gray-100 border border-gray-300 p-2.5 rounded-lg focus:ring-2 focus:ring-blue-500 cursor-not-allowed"
                                value="{{ date('Y-m-d') }}" readonly required>
                        </div>
                        <div class="mb-4">
                            <label class="block text-sm font-bold mb-2 text-gray-700">Upload Image</label>
                            <input type="file" name="image"
                                class="w-full bg-gray-50 border border-gray-300 p-2.5 rounded-lg text-sm"
                                accept="image/*" required>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-bold mb-2 text-gray-700">Short Description</label>
                        <textarea name="description"
                            class="w-full bg-gray-50 border border-gray-300 p-2.5 rounded-lg focus:ring-2 focus:ring-blue-500"
                            rows="2" required></textarea>
                    </div>
                    <div class="mb-4">
                        <label class="block text-sm font-bold mb-2 text-gray-700">Full Description</label>
                        <textarea name="full_description"
                            class="w-full bg-gray-50 border border-gray-300 p-2.5 rounded-lg focus:ring-2 focus:ring-blue-500"
                            rows="3" required></textarea>
                    </div>

                    <!-- DYNAMIC FIELDS FOR ADD -->

                    <!-- Course -->
                    <div id="add_course_div" class="mb-4">
                        <label class="block text-sm font-bold mb-1 text-gray-700">Course</label>
                        <select name="course"
                            class="w-full bg-gray-50 border border-gray-300 p-2.5 rounded-lg focus:ring-2 focus:ring-blue-500">
                            <option value="">Select Course</option>
                            @if(isset($courseCategories))
                                @foreach($courseCategories as $course)
                                    <option value="{{ $course }}">{{ $course }}</option>
                                @endforeach
                            @endif
                        </select>
                    </div>

                    <!-- Researcher/Student/Leader -->
                    <div class="mb-4">
                        <label class="block text-sm font-bold mb-2 text-gray-700" id="add_researcher_label">Student
                            Name</label>
                        <input type="text" name="researcher"
                            class="w-full bg-gray-50 border border-gray-300 p-2.5 rounded-lg focus:ring-2 focus:ring-blue-500"
                            required>
                    </div>

                    <div class="mb-4" id="add_matrix_div">
                        <label class="block text-sm font-bold mb-2 text-gray-700">No. Matrik</label>
                        <input type="text" name="matrix_number"
                            class="w-full bg-gray-50 border border-gray-300 p-2.5 rounded-lg focus:ring-2 focus:ring-blue-500"
                            placeholder="e.g. B032110000">
                    </div>

                    <div class="mb-4 hidden" id="add_semester_div">
                        <label class="block text-sm font-bold mb-2 text-gray-700">Semester</label>
                        <input type="text" name="semester"
                            class="w-full bg-gray-50 border border-gray-300 p-2.5 rounded-lg focus:ring-2 focus:ring-blue-500"
                            placeholder="e.g. Semester I, Session 2025/2026">
                    </div>

                    <!-- Supervisor (FYP Only) -->
                    <div id="add_supervisor_div" class="hidden mb-4">
                        <label class="block text-sm font-bold mb-1 text-gray-700">Supervisor Name</label>
                        <input type="text" name="supervisor"
                            class="w-full bg-gray-100 text-gray-700 border border-gray-300 p-2.5 rounded-lg focus:outline-none cursor-not-allowed"
                            value="{{ Auth::guard('staff')->user()->name }}" readonly>
                    </div>

                    <!-- Department (Research/Lecturer) -->
                    <div id="add_department_div" class="hidden mb-4">
                        <label class="block text-sm font-bold mb-1 text-gray-700">Department</label>
                        <select name="department"
                            class="w-full bg-gray-50 border border-gray-300 p-2.5 rounded-lg focus:ring-2 focus:ring-blue-500">
                            <option value="">Select Department</option>
                            @if(isset($departmentCategories))
                                @foreach($departmentCategories as $dept)
                                    <option value="{{ $dept }}">{{ $dept }}</option>
                                @endforeach
                            @endif
                        </select>
                    </div>

                    <!-- Team Members (Dynamic) -->
                    <div class="mb-4">
                        <label class="block text-sm font-bold mb-2 text-gray-700">Team Members</label>
                        <div id="add_team_members_container" class="space-y-2 mb-3">
                            <!-- Dynamic inputs -->
                        </div>
                        <button type="button" onclick="addTeamMember('add')"
                            class="inline-flex items-center text-sm font-bold text-blue-600 hover:text-blue-800 transition-colors">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 4v16m8-8H4"></path>
                            </svg>
                            Add Team Member
                        </button>
                        <input type="hidden" name="contributors" id="add_contributors_hidden">
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-bold mb-2 text-gray-700">Technologies (Optional)</label>
                        <input type="text" name="technologies"
                            class="w-full bg-gray-50 border border-gray-300 p-2.5 rounded-lg font-mono text-sm"
                            value='["Tech1"]'>
                    </div>

                    <div class="grid grid-cols-2 gap-6 mb-4">
                        <div>
                            <label class="block text-sm font-bold mb-2 text-gray-700">Status</label>
                            <select name="status"
                                class="w-full bg-gray-50 border border-gray-300 p-2.5 rounded-lg focus:ring-2 focus:ring-blue-500"
                                required>
                                <option value="Completed">Completed</option>
                                <option value="Ongoing">Ongoing</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-bold mb-2 text-gray-700">Demo Video (Optional)</label>
                            <input type="file" name="demo_link"
                                class="w-full bg-gray-50 border border-gray-300 p-2.5 rounded-lg text-sm"
                                accept="video/*">
                        </div>
                    </div>

                    <!-- Grant Type (Research Only) -->
                    <div id="add_grant_div" class="hidden mb-4">
                        <label class="block text-sm font-bold mb-1 text-gray-700">Grant Status</label>
                        <select name="grant_type" onchange="toggleGrantNumber('add', this.value)"
                            class="w-full bg-gray-50 border border-gray-300 p-2.5 rounded-lg focus:ring-2 focus:ring-blue-500">
                            <option value="No Grant">No Grant</option>
                            <option value="Grant">Under Grant</option>
                        </select>
                    </div>

                    <div id="add_grant_number_div" class="hidden mb-4 ml-4 border-l-2 border-blue-500 pl-4">
                        <label class="block text-sm font-bold mb-1 text-gray-700">Grant No.</label>
                        <input type="text" name="grant_number"
                            class="w-full bg-gray-50 border border-gray-300 p-2.5 rounded-lg focus:ring-2 focus:ring-blue-500"
                            placeholder="e.g. FRGS/1/2023/TK0/UTeM/02/1">
                    </div>

                    <!-- Reference (Research/Lecturer) -->
                    <div id="add_reference_div" class="hidden mb-4">
                        <label class="block text-sm font-bold mb-1 text-gray-700">Reference / External Link</label>
                        <textarea name="reference" placeholder="Link to website, paper, book, etc."
                            class="w-full bg-gray-50 border border-gray-300 p-2.5 rounded-lg focus:ring-2 focus:ring-blue-500"></textarea>
                    </div>

                    <!-- Related Research (Lecturer Only - Internal) -->
                    <div id="add_related_research_div" class="hidden mb-4">
                        <label class="block text-sm font-bold mb-1 text-gray-700">Related Internal Research
                            (Optional)</label>
                        <select name="related_research_id"
                            class="w-full bg-gray-50 border border-gray-300 p-2.5 rounded-lg">
                            <option value="">None</option>
                            @foreach($achievements as $ach)
                                <option value="{{ $ach['id'] }}">{{ $ach['title'] }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div id="add_github_div" class="mb-4">
                        <label class="block text-sm font-bold mb-2 text-gray-700">GitHub Link</label>
                        <input type="text" name="github_link"
                            class="w-full bg-gray-50 border border-gray-300 p-2.5 rounded-lg">
                    </div>

                    <div class="flex justify-end space-x-3 mt-4 border-t pt-4">
                        <button type="button"
                            onclick="document.getElementById('add-product-modal').style.display='none'"
                            class="px-5 py-2.5 bg-white text-gray-700 border border-gray-300 rounded-lg hover:bg-gray-50 font-medium transition">Cancel</button>
                        <button type="submit"
                            class="px-5 py-2.5 bg-gray-900 text-white rounded-lg hover:bg-black font-bold shadow-lg transition transform hover:-translate-y-0.5">Create
                            Product</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Edit Product Modal -->
        <div id="edit-product-modal" class="modal">
            <div
                class="modal-content text-gray-800 max-w-2xl bg-white/95 backdrop-blur shadow-2xl border border-gray-200">
                <span class="close-btn hover:text-red-500 transition"
                    onclick="document.getElementById('edit-product-modal').style.display='none'">&times;</span>
                <h2 class="text-2xl font-bold mb-6 text-gray-900 border-b pb-2">Edit Product</h2>
                <form id="edit-product-form" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="grid grid-cols-2 gap-6">
                        <div class="mb-4">
                            <label class="block text-sm font-bold mb-2 text-gray-700">Product Title</label>
                            <input type="text" name="title"
                                class="w-full bg-gray-50 border border-gray-300 p-2.5 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                required>
                        </div>
                        <div class="mb-4">
                            <label class="block text-sm font-bold mb-2 text-gray-700">Category</label>
                            <select name="category"
                                class="w-full bg-gray-50 border border-gray-300 p-2.5 rounded-lg focus:ring-2 focus:ring-blue-500"
                                required>
                                <option value="Final Year Project">Final Year Project</option>
                                <option value="Workshop I/II">Workshop I/II</option>
                                <option value="Workshop II/II">Workshop II/II</option>
                                <option value="Research">Research</option>
                                <option value="Subject Product">Subject Product</option>
                            </select>
                        </div>
                        <div class="mb-4">
                            <label class="block text-sm font-bold mb-2 text-gray-700">Date</label>
                            <input type="date" name="date"
                                class="w-full bg-gray-50 border border-gray-300 p-2.5 rounded-lg focus:ring-2 focus:ring-blue-500"
                                required>
                        </div>
                        <div class="mb-4">
                            <label class="block text-sm font-bold mb-2 text-gray-700">Change Image (Optional)</label>
                            <input type="file" name="image"
                                class="w-full bg-gray-50 border border-gray-300 p-2.5 rounded-lg text-sm"
                                accept="image/*">
                            <div id="edit-product-image-preview-container" class="mt-2 hidden">
                                <p class="text-xs text-gray-500 mb-1">Current Image:</p>
                                <img id="edit-product-image-preview" src="" alt="Current Image"
                                    class="w-20 h-20 object-cover rounded-lg border">
                            </div>
                        </div>
                        <div class="mb-4">
                            <label class="block text-sm font-bold mb-2 text-gray-700">Change Video (Optional)</label>
                            <input type="file" name="demo_link"
                                class="w-full bg-gray-50 border border-gray-300 p-2.5 rounded-lg text-sm"
                                accept="video/*">
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-bold mb-2 text-gray-700">Short Description</label>
                        <textarea name="description"
                            class="w-full bg-gray-50 border border-gray-300 p-2.5 rounded-lg focus:ring-2 focus:ring-blue-500"
                            required></textarea>
                    </div>
                    <div class="mb-4">
                        <label class="block text-sm font-bold mb-2 text-gray-700">Full Description</label>
                        <textarea name="full_description"
                            class="w-full bg-gray-50 border border-gray-300 p-2.5 rounded-lg focus:ring-2 focus:ring-blue-500"
                            rows="3" required></textarea>
                    </div>

                    <div class="grid grid-cols-2 gap-6">
                        <div class="mb-4">
                            <label class="block text-sm font-bold mb-2 text-gray-700">Researcher Name</label>
                            <input type="text" name="researcher"
                                class="w-full bg-gray-50 border border-gray-300 p-2.5 rounded-lg focus:ring-2 focus:ring-blue-500"
                                required>
                        </div>
                    </div>

                    <div class="mb-4" id="edit_matrix_div">
                        <label class="block text-sm font-bold mb-2 text-gray-700">No. Matrik</label>
                        <input type="text" name="matrix_number"
                            class="w-full bg-gray-50 border border-gray-300 p-2.5 rounded-lg focus:ring-2 focus:ring-blue-500"
                            placeholder="e.g. B032110000">
                    </div>

                    <div class="mb-4 hidden" id="edit_semester_div">
                        <label class="block text-sm font-bold mb-2 text-gray-700">Semester</label>
                        <input type="text" name="semester"
                            class="w-full bg-gray-50 border border-gray-300 p-2.5 rounded-lg focus:ring-2 focus:ring-blue-500"
                            placeholder="e.g. Semester I, Session 2025/2026">
                    </div>

                    <!-- Dynamic Fields (Edit) -->
                    <div id="edit_course_div" class="mb-4 hidden">
                        <label class="block text-sm font-bold mb-1 text-gray-700">Course</label>
                        <select name="course"
                            class="w-full bg-gray-50 border border-gray-300 p-2.5 rounded-lg focus:ring-2 focus:ring-blue-500">
                            <option value="">Select Course</option>
                            @if(isset($courseCategories))
                                @foreach($courseCategories as $course)
                                    <option value="{{ $course }}">{{ $course }}</option>
                                @endforeach
                            @endif
                        </select>
                    </div>

                    <div id="edit_supervisor_div" class="mb-4 hidden">
                        <label class="block text-sm font-bold mb-1 text-gray-700">Supervisor Name</label>
                        <input type="text" name="supervisor"
                            class="w-full bg-gray-100 text-gray-700 border border-gray-300 p-2.5 rounded-lg focus:outline-none cursor-not-allowed"
                            value="{{ Auth::guard('staff')->user()->name }}" readonly>
                    </div>

                    <div id="edit_department_div" class="mb-4 hidden">
                        <label class="block text-sm font-bold mb-1 text-gray-700">Department</label>
                        <select name="department"
                            class="w-full bg-gray-50 border border-gray-300 p-2.5 rounded-lg focus:ring-2 focus:ring-blue-500">
                            <option value="">Select Department</option>
                            @if(isset($departmentCategories))
                                @foreach($departmentCategories as $dept)
                                    <option value="{{ $dept }}">{{ $dept }}</option>
                                @endforeach
                            @endif
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-bold mb-2 text-gray-700">Technologies (Optional)</label>
                        <input type="text" name="technologies"
                            class="w-full bg-gray-50 border border-gray-300 p-2.5 rounded-lg font-mono text-sm">
                    </div>

                    <div class="grid grid-cols-2 gap-6">
                        <div class="mb-4">
                            <label class="block text-sm font-bold mb-2 text-gray-700">Status</label>
                            <select name="status"
                                class="w-full bg-gray-50 border border-gray-300 p-2.5 rounded-lg focus:ring-2 focus:ring-blue-500"
                                required>
                                <option value="Completed">Completed</option>
                                <option value="Ongoing">Ongoing</option>
                                <option value="Pending">Pending</option>
                            </select>
                        </div>
                        <div class="mb-4">
                            <label class="block text-sm font-bold mb-2 text-gray-700">Change Video (Optional)</label>
                            <input type="file" name="demo_link"
                                class="w-full bg-gray-50 border border-gray-300 p-2.5 rounded-lg text-sm"
                                accept="video/*">
                        </div>

                        <!-- Research Specific Fields (Edit) -->
                        <!-- Grant Type -->
                        <div id="edit_grant_div" class="mb-4 hidden">
                            <label class="block text-sm font-bold mb-1 text-gray-700">Grant Status</label>
                            <select name="grant_type" onchange="toggleGrantNumber('edit', this.value)"
                                class="w-full bg-white border border-gray-300 p-2.5 rounded-lg">
                                <option value="">-- Select Status --</option>
                                <option value="Grant">Under Grant</option>
                                <option value="No Grant">No Grant</option>
                            </select>
                        </div>

                        <div id="edit_grant_number_div" class="hidden mb-4 ml-4 border-l-2 border-blue-500 pl-4">
                            <label class="block text-sm font-bold mb-1 text-gray-700">Grant No.</label>
                            <input type="text" name="grant_number"
                                class="w-full bg-white border border-gray-300 p-2.5 rounded-lg"
                                placeholder="e.g. FRGS/1/2023/TK0/UTeM/02/1">
                        </div>

                        <!-- Team Members (Dynamic) -->
                        <div class="mb-4">
                            <label class="block text-sm font-bold mb-2 text-gray-700">Team Members</label>
                            <div id="edit_team_members_container" class="space-y-2 mb-3">
                                <!-- Dynamic inputs -->
                            </div>
                            <button type="button" onclick="addTeamMember('edit')"
                                class="inline-flex items-center text-sm font-bold text-blue-600 hover:text-blue-800 transition-colors">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 4v16m8-8H4"></path>
                                </svg>
                                Add Team Member
                            </button>
                            <input type="hidden" name="contributors" id="edit_contributors_hidden">
                        </div>

                        <!-- Project Leader -->
                        <div class="mb-4">
                            <label class="block text-sm font-bold mb-2 text-gray-700">Project Leader Name</label>
                            <input type="text" name="leader_name"
                                class="w-full bg-white border border-gray-300 p-2.5 rounded-lg">
                        </div>

                        <!-- Reference -->
                        <div id="edit_reference_div" class="mb-4 hidden">
                            <label class="block text-sm font-bold mb-1 text-gray-700">Reference / External Link</label>
                            <textarea name="reference" placeholder="Link to website, paper, book, etc."
                                class="w-full bg-gray-50 border border-gray-300 p-2.5 rounded-lg focus:ring-2 focus:ring-blue-500"></textarea>
                        </div>
                        <div id="edit_related_research_div" class="mb-4 hidden">
                            <label class="block text-sm font-bold mb-2 text-gray-700">Related Research
                                (Optional)</label>
                            <div class="flex gap-4 mb-2 text-sm">
                                <label class="inline-flex items-center">
                                    <input type="radio" name="edit_research_type" value="internal"
                                        onchange="toggleResearchInput(this, 'edit')">
                                    <span class="ml-2">Select Existing</span>
                                </label>
                                <label class="inline-flex items-center">
                                    <input type="radio" name="edit_research_type" value="external"
                                        onchange="toggleResearchInput(this, 'edit')">
                                    <span class="ml-2">External/Other</span>
                                </label>
                            </div>

                            <div id="edit_research_internal">
                                <select name="related_research_id"
                                    class="w-full bg-gray-50 border border-gray-300 p-2.5 rounded-lg">
                                    <option value="">-- No Related Research --</option>
                                    @foreach($achievements as $ach)
                                        <option value="{{ $ach['id'] }}">
                                            {{ \Illuminate\Support\Str::limit($ach['title'], 50) }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div id="edit_research_external" class="hidden">
                                <input type="text" name="related_research_external"
                                    placeholder="Enter external research title..."
                                    class="w-full bg-gray-50 border border-gray-300 p-2.5 rounded-lg">
                            </div>
                        </div>
                        <div id="edit_github_div" class="mb-4">
                            <label class="block text-sm font-bold mb-2 text-gray-700">GitHub Link</label>
                            <input type="text" name="github_link"
                                class="w-full bg-gray-50 border border-gray-300 p-2.5 rounded-lg">
                        </div>
                    </div>

                    <div class="flex justify-end space-x-3 mt-4 border-t pt-4">
                        <button type="button"
                            onclick="document.getElementById('edit-product-modal').style.display='none'"
                            class="px-5 py-2.5 bg-white text-gray-700 border border-gray-300 rounded-lg hover:bg-gray-50 font-medium transition">Cancel</button>
                        <button type="submit"
                            class="px-5 py-2.5 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-bold shadow-lg transition transform hover:-translate-y-0.5">Update
                            Product</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Add Achievement Modal -->
        <div id="add-achievement-modal"
            class="modal fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50 backdrop-blur-sm hidden">
            <div
                class="bg-white rounded-2xl shadow-2xl w-full max-w-2xl max-h-[90vh] overflow-y-auto transform transition-all scale-100 p-8 relative">
                <button type="button" class="absolute top-4 right-4 text-gray-400 hover:text-gray-600 transition-colors"
                    onclick="document.getElementById('add-achievement-modal').style.display='none'">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12">
                        </path>
                    </svg>
                </button>

                <h2 class="text-3xl font-bold text-gray-900 mb-6 border-b pb-4">Add Achievement</h2>

                <form action="{{ route('staff.store_achievement') }}" method="POST" class="space-y-6"
                    enctype="multipart/form-data">
                    @csrf
                    <!-- Title & Date -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="group">
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Title of Achievement</label>
                            <input type="text" name="title"
                                class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all bg-gray-50 hover:bg-white"
                                placeholder="e.g. Best Research Paper" required>
                        </div>
                        <div class="group">
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Date</label>
                            <input type="date" name="date"
                                class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all bg-gray-100 cursor-not-allowed"
                                value="{{ date('Y-m-d') }}" readonly required>
                        </div>
                    </div>

                    <!-- Image -->
                    <div class="group">
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Upload Image</label>
                        <input type="file" name="image"
                            class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all bg-gray-50 hover:bg-white"
                            accept="image/*" required>
                        <div id="edit-achievement-image-preview-container" class="mt-2 hidden">
                            <p class="text-xs text-gray-500 mb-1">Current Image:</p>
                            <img id="edit-achievement-image-preview" src="" alt="Current Image"
                                class="w-20 h-20 object-cover rounded-lg border">
                        </div>
                    </div>

                    <!-- Descriptions -->
                    <div class="space-y-6">
                        <div class="group">
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Short Description</label>
                            <textarea name="description" rows="2"
                                class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all bg-gray-50 hover:bg-white"
                                required></textarea>
                        </div>
                        <div class="group">
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Full Description</label>
                            <textarea name="full_description" rows="4"
                                class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all bg-gray-50 hover:bg-white"
                                required></textarea>
                        </div>
                    </div>

                    <!-- Recipients -->
                    <div class="group">
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Recipients (JSON Format)</label>
                        <div class="relative">
                            <input type="text" name="recipients"
                                class="w-full px-4 py-3 pl-10 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all bg-gray-50 hover:bg-white font-mono text-sm"
                                value='["Recipient Name"]' required>
                            <div class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-400">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z">
                                    </path>
                                </svg>
                            </div>
                        </div>
                        <p class="mt-1 text-xs text-gray-500">Example: ["Dr. Sarah", "Prof. Mike"]</p>
                    </div>

                    <!-- Page URL -->
                    <div class="group">
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Page URL (Optional)</label>
                        <input type="text" name="page_url"
                            class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all bg-gray-50 hover:bg-white">
                    </div>

                    <div class="flex justify-end pt-6 border-t">
                        <button type="button"
                            class="px-6 py-2 rounded-lg text-gray-600 hover:bg-gray-100 font-medium mr-3 transition-colors"
                            onclick="document.getElementById('add-achievement-modal').style.display='none'">Cancel</button>
                        <button type="submit"
                            class="px-8 py-3 rounded-lg bg-gray-900 text-white font-bold hover:bg-gray-800 shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-200">Save
                            Achievement</button>
                    </div>
                </form>
            </div>
        </div>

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
                        &copy; 2025 Faculty of Information and Communication Technology (FTMK), UTeM.
                        All rights
                        reserved.
                    </p>
                    <div class="flex space-x-6">
                        <a href="#" class="hover:text-[#c1bda4] transition">Privacy Policy</a>
                        <a href="#" class="hover:text-[#c1bda4] transition">Terms of Use</a>
                    </div>
                </div>
            </div>
        </footer>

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
                    if (carouselInner) {
                        carouselInner.style.transform = `translateX(-${currentSlide * 100}%)`;
                    }
                };

                const nextSlide = () => {
                    currentSlide = (currentSlide + 1) % slides.length;
                    updateSlides();
                };

                const prevSlide = () => {
                    currentSlide = (currentSlide - 1 + slides.length) % slides.length;
                    updateSlides();
                };

                if (nextButton) nextButton.addEventListener('click', nextSlide);
                if (prevButton) prevButton.addEventListener('click', prevSlide);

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

                startAutoSlide();
            });

            // Base URL for assets (Must be defined first)
            const baseUrl = "{{ asset('') }}";

            // Pass PHP data to JS
            const rawProducts = @json($products);
            const achievements = @json($achievements);

            // Routes for Admin Actions
            const showRouteTemplate = "{{ route('staff.show_product', ':id') }}";
            const archiveRouteTemplate = "{{ route('staff.archive_product', ':id') }}";
            const destroyRouteTemplate = "{{ route('staff.destroy_product', ':id') }}";
            const csrfToken = "{{ csrf_token() }}";

            // Enhance data with type and normalized year (Match Product Page Logic)
            const products = rawProducts.map(p => {
                let type = 'fyp';
                const cat = p.category ? p.category.toLowerCase() : '';
                if (cat.includes('research') || cat.includes('award')) type = 'research';
                else if (cat.includes('lecturer') || cat.includes('teach')) type = 'lecturer';
                else if (cat.includes('workshop i/ii') || cat.includes('workshop 1')) type = 'workshop1';
                else if (cat.includes('workshop ii/ii') || cat.includes('workshop 2')) type = 'workshop2';
                else if (cat.includes('workshop')) type = 'workshop1';
                else type = 'fyp';

                return {
                    ...p,
                    type: type,
                    year: new Date(p.date).getFullYear(),
                    thumbnail: getImageUrl(p.image),
                    showUrl: showRouteTemplate.replace(':id', p.id) + '?source=staff_home',
                    archiveUrl: archiveRouteTemplate.replace(':id', p.id),
                    destroyUrl: destroyRouteTemplate.replace(':id', p.id)
                };
            });

            // Map for safe access by ID
            const productsMap = {};
            products.forEach(p => {
                productsMap[p.id] = p;
            });

            // Configuration
            // Configuration
            const categoryColors = {
                'AI & Machine Learning': { bg: 'bg-blue-900', text: 'text-blue-200' },
                'Education Technology': { bg: 'bg-green-900', text: 'text-green-200' },
                'Internet of Things': { bg: 'bg-purple-900', text: 'text-purple-200' },
                // New Categories
                'Final Year Project': { bg: 'bg-blue-900', text: 'text-blue-200' },
                'Research': { bg: 'bg-purple-900', text: 'text-purple-200' },
                'Subject Product': { bg: 'bg-emerald-900', text: 'text-emerald-200' },
                'Workshop I/II': { bg: 'bg-orange-900', text: 'text-orange-200' },
                'Workshop II/II': { bg: 'bg-red-900', text: 'text-red-200' },
                // Legacy support
                ai: { bg: 'bg-blue-900', text: 'text-blue-200' },
                mobile: { bg: 'bg-green-900', text: 'text-green-200' },
                blockchain: { bg: 'bg-purple-900', text: 'text-purple-200' },
                iot: { bg: 'bg-orange-900', text: 'text-orange-200' },
                // Default fallback
                default: { bg: 'bg-gray-900', text: 'text-gray-200' }
            };

            const categoryLabels = {
                'AI & Machine Learning': "AI & Machine Learning",
                'Education Technology': "Education Technology",
                'Internet of Things': "Internet of Things",
                // New Categories
                'Final Year Project': "Final Year Project",
                'Research': "Research",
                'Subject Product': "Subject Product",
                'Workshop I/II': "Workshop I/II",
                'Workshop II/II': "Workshop II/II",
                // Legacy support
                ai: "AI & Machine Learning",
                mobile: "Mobile Development",
                blockchain: "Blockchain",
                iot: "IoT & Robotics"
            };

            // DOM Elements
            const projectsContainer = document.getElementById('projects-container');
            const projectModal = document.getElementById('project-modal');
            const modalContent = document.getElementById('modal-content');
            const closeModalBtn = document.getElementById('close-modal');

            // Initialize projects
            function initProjects() {
                renderProjects(products);
                setupEventListeners();
            }

            // Render projects to the grid
            function renderProjects(projectsToRender) {
                projectsContainer.innerHTML = '';

                if (projectsToRender.length === 0) {
                    projectsContainer.innerHTML = `
                    <div class="col-span-full text-center py-12">
                        <div class="text-gray-400 text-lg">No projects found in this category</div>
                        <p class="text-gray-500 mt-2">Try selecting a different filter</p>
                    </div>
                `;
                    return;
                }

                projectsToRender.forEach((project, index) => {
                    try {
                        const projectCard = createProjectCard(project);
                        projectCard.classList.add('stagger-item');
                        projectCard.style.animationDelay = `${index * 0.1}s`;
                        projectsContainer.appendChild(projectCard);

                        // Force a reflow or use a timeout to trigger animation
                        setTimeout(() => projectCard.classList.add('loaded'), 10);
                    } catch (e) {
                        console.error('Error rendering project card:', e, project);
                    }
                });
            }



            const currentStaffName = "{{ Auth::guard('staff')->user()->name ?? '' }}";

            // Helper to get correct image URL
            function getImageUrl(path) {
                if (!path) return '';
                if (path.startsWith('http') || path.startsWith('/')) {
                    return path;
                }
                return baseUrl + path;
            }



            // Setup event listeners
            function setupEventListeners() {
                // Filter buttons
                const filterButtons = document.querySelectorAll('.filter-btn');
                filterButtons.forEach(button => {
                    button.addEventListener('click', handleFilterClick);
                });

                // View details buttons (event delegation)
                document.addEventListener('click', handleDetailsClick);

                // Close modal events
                closeModalBtn.addEventListener('click', closeModal);
                projectModal.addEventListener('click', handleModalClick);
                document.addEventListener('keydown', handleEscapeKey);
            }

            // Event Handlers
            function handleFilterClick(e) {
                const button = e.target;
                const filter = button.getAttribute('data-filter');

                // Update active button
                updateActiveFilterButton(button);

                // Filter projects
                filterProjects(filter);
            }

            function handleDetailsClick(e) {
                if (e.target.classList.contains('view-details-btn')) {
                    const projectId = parseInt(e.target.getAttribute('data-id'));
                    const project = products.find(p => p.id === projectId);
                    if (project) {
                        openProjectModal(project);
                    }
                }
            }

            function handleModalClick(e) {
                if (e.target === projectModal) {
                    closeModal();
                }
            }

            function handleEscapeKey(e) {
                if (e.key === 'Escape') {
                    closeModal();
                }
            }

            function updateActiveFilterButton(activeButton) {
                const filterButtons = document.querySelectorAll('.filter-btn');
                filterButtons.forEach(btn => {
                    btn.classList.remove('bg-[#c1bda4]', 'text-gray-900');
                    btn.classList.add('bg-gray-700', 'text-white');
                });
                activeButton.classList.remove('bg-gray-700', 'text-white');
                activeButton.classList.add('bg-[#c1bda4]', 'text-gray-900');
            }

            function filterProjects(filter) {
                if (filter === 'all') {
                    renderProjects(products);
                } else {
                    const filteredProjects = products.filter(project => project.category === filter);
                    renderProjects(filteredProjects);
                }
            }

            function openProjectModal(project) {
                modalContent.innerHTML = createModalContent(project);
                projectModal.classList.remove('hidden');
                document.body.style.overflow = 'hidden';
            }

            function createModalContent(project) {
                const techList = Array.isArray(project.technologies) ? project.technologies : JSON.parse(project.technologies || "[]");
                const catColor = categoryColors[project.category] || { bg: 'bg-gray-700', text: 'text-gray-200' };

                return `
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                    <div>
                        <img src="${project.image}" alt="${project.title}" class="w-full h-64 lg:h-80 object-cover rounded-lg">
                        <div class="mt-4">
                            <h4 class="text-lg font-semibold text-white mb-2">Technologies Used</h4>
                            <div class="flex flex-wrap gap-2">
                                ${techList.map(tech =>
                    `<span class="bg-gray-700 text-gray-300 text-xs px-3 py-1 rounded-full">${tech}</span>`
                ).join('')}
                            </div>
                        </div>
                    </div>
                    <div>
                        <div class="flex justify-between items-start mb-4">
                            <div>
                                <span class="${catColor.bg} ${catColor.text} text-xs font-semibold px-3 py-1 rounded-full">
                                    ${categoryLabels[project.category] || project.category}
                                </span>
                                <span class="ml-2 text-gray-400 text-sm">${project.date}</span>
                            </div>
                            <span class="bg-gray-700 text-gray-300 text-xs px-3 py-1 rounded-full">${project.status}</span>
                        </div>
                        <h3 class="text-2xl font-bold text-white mb-4">${project.title}</h3>
                        <p class="text-gray-300 mb-6 leading-relaxed">${project.full_description}</p>
                        
                        <div class="mb-6">
                            <h4 class="text-lg font-semibold text-white mb-2">Researcher</h4>
                            <div class="flex items-center mb-2">
                                <div class="w-10 h-10 bg-gray-700 rounded-full flex items-center justify-center mr-3">
                                    <span class="text-sm font-bold">${project.researcher_initials || '?'}</span>
                                </div>
                                <div>
                                    <span class="text-gray-300 block">${project.researcher}</span>
                                    ${project.matrix_number ? `<span class="text-xs text-gray-500">Matrik: ${project.matrix_number}</span>` : ''}
                                </div>
                            </div>
                            
                            ${project.grant_number ? `
                                <div class="mt-4 p-3 bg-blue-900/20 border-l-4 border-blue-500 rounded-r-lg">
                                    <p class="text-xs text-blue-400 font-bold uppercase tracking-wider mb-1">Grant Number</p>
                                    <p class="text-white font-medium">${project.grant_number}</p>
                                </div>
                            ` : ''}
                        </div>
                        
                        <div class="flex space-x-4">
                            <a href="${project.demo_link || '#'}" class="flex-1 bg-[#c1bda4] text-gray-900 text-center font-semibold py-3 rounded-md hover:bg-[#b3ac8e] transition">
                                View Demo
                            </a>
                            <a href="${project.github_link || '#'}" class="flex-1 bg-gray-700 text-white text-center font-semibold py-3 rounded-md hover:bg-gray-600 transition">
                                GitHub
                            </a>
                        </div>
                    </div>
                </div>
            `;
            }

            function closeModal() {
                projectModal.classList.add('hidden');
                document.body.style.overflow = 'auto';
            }

            function formatDate(dateString) {
                const options = { year: 'numeric', month: 'long', day: 'numeric' };
                return new Date(dateString).toLocaleDateString('en-US', options);
            }

            // Achievements Logic
            const achievementsContainer = document.getElementById('achievements-container');

            function initAchievements() {
                renderAchievements();
            }

            function renderAchievements() {
                achievementsContainer.innerHTML = '';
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

            function createAchievementCard(achievement) {
                const card = document.createElement('div');
                card.className = 'group w-full h-auto mb-6'; // Auto height to fit title

                card.innerHTML = `
                <!-- Flip Container (Fixed Height) -->
                <div class="perspective-1000 h-80 w-full relative z-10 transition-all duration-300 transform hover:-translate-y-2">
                    <div class="flip-card-inner relative w-full h-full text-center transition-transform duration-500 transform-style-3d group-hover:rotate-y-180 rounded-xl shadow-lg bg-white">
                        
                        <!-- Front Face (Image with Blurred BG) -->
                        <div class="absolute w-full h-full backface-hidden rounded-xl overflow-hidden group-hover:pointer-events-none bg-gray-100">
                             <!-- Blurred Background Layer -->
                             <div class="absolute inset-0 bg-cover bg-center blur-md opacity-40 scale-110"
                                 style="background-image: url('${getImageUrl(achievement.image)}');"></div>
                             
                             <!-- Main Image (Contains full certificate) -->
                             <img src="${getImageUrl(achievement.image)}" alt="${achievement.title}" 
                                  class="relative w-full h-full object-contain z-10 drop-shadow-md">
                             
                             <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-all duration-300 flex items-center justify-center backdrop-blur-[1px] z-20">
                                <span class="text-white font-bold tracking-wider">Hover for Details</span>
                            </div>
                        </div>

                        <!-- Back Face (Details) -->
                        <div class="absolute w-full h-full bg-gray-900 text-white rounded-xl backface-hidden rotate-y-180 flex flex-col justify-center items-center p-6 border border-gray-700 z-10">
                            <p class="text-sm text-[#c1bda4] mb-2 font-semibold">${formatDate(achievement.date)}</p>
                            <p class="text-gray-300 mb-4 line-clamp-3 text-sm text-center">${achievement.description}</p>
                            

                        </div>
                    </div>
                </div>

                <!-- Title Below Card (Matched with achievement.blade.php) -->
                <div class="mt-6 text-center h-auto min-h-[3rem] px-2">
                    <h3 class="text-lg font-bold text-gray-900 group-hover:text-blue-600 transition-colors leading-tight">
                        ${achievement.title}
                    </h3>
                    
                    <!-- Admin Actions (Outside Card) -->
                    <div class="flex justify-center flex-wrap gap-2 mt-3 text-center">
                        <a href="${achievement.url || '#'}" class="bg-blue-900 text-white hover:bg-blue-800 px-3 py-1.5 rounded-md text-xs font-bold transition shadow-sm inline-block border border-blue-900">
                            View
                        </a>

                        ${(String(achievement.staff_id) === String(window.currentStaffId)) ? `
                        <button onclick="editAchievementById(${achievement.id})"
                            class="bg-gray-900 text-white hover:bg-black px-3 py-1.5 rounded-md text-xs font-bold transition shadow-sm inline-block border border-gray-900">
                            Edit
                        </button>

                        <form action="/staff/achievement/${achievement.id}" method="POST" onsubmit="return confirm('Archive this achievement?')" class="inline-block m-0">
                            <input type="hidden" name="_token" value="{{ csrf_token() }}">
                            <input type="hidden" name="_method" value="DELETE">
                            <button type="submit" class="bg-yellow-700 text-white hover:bg-yellow-800 px-3 py-1.5 rounded-md text-xs font-bold transition shadow-sm border border-yellow-700">
                                Arch
                            </button>
                        </form>

                        <form action="/staff/achievement/${achievement.id}/force" method="POST" onsubmit="return confirm('PERMANENTLY DELETE?')" class="inline-block m-0">
                            <input type="hidden" name="_token" value="{{ csrf_token() }}">
                            <input type="hidden" name="_method" value="DELETE">
                            <button type="submit" class="bg-red-800 text-white hover:bg-red-900 px-3 py-1.5 rounded-md text-xs font-bold transition shadow-sm border border-red-800">
                                Del
                            </button>
                        </form>
                        ` : ''}
                    </div>
                </div>
                `;
                return card;
            }

            // Initialize when DOM is loaded
            document.addEventListener('DOMContentLoaded', () => {
                window.currentStaffId = {{ Auth::guard('staff')->id() ?? 'null' }};
                initProjects();
                initAchievements();
            });

            // Edit Modal Functions


            function editAchievementById(id) {
                const achievement = achievements.find(a => a.id === id);
                if (achievement) {
                    openEditAchievementModal(achievement);
                } else {
                    console.error('Achievement not found:', id);
                }
            }

            function openEditAchievementModal(achievement) {
                // Populate modal with achievement data
                document.querySelector('#add-achievement-modal h2').innerText = 'Edit Achievement';
                document.querySelector('#add-achievement-modal form').action = `/staff/achievement/${achievement.id}`;
                document.querySelector('#add-achievement-modal form').insertAdjacentHTML('beforeend', '<input type="hidden" name="_method" value="PUT">');

                const form = document.querySelector('#add-achievement-modal form');
                form.querySelector('[name="title"]').value = achievement.title;
                form.querySelector('[name="date"]').value = achievement.date;
                // form.querySelector('[name="image"]').value = achievement.image; // Cannot value file input
                const imageInput = form.querySelector('[name="image"]');
                imageInput.removeAttribute('required'); // Not required on edit
                form.querySelector('[name="description"]').value = achievement.description;
                form.querySelector('[name="full_description"]').value = achievement.full_description;

                // Show current image preview
                const imagePreview = document.getElementById('edit-achievement-image-preview');
                const imagePreviewContainer = document.getElementById('edit-achievement-image-preview-container');
                if (achievement.image) {
                    imagePreview.src = getImageUrl(achievement.image);
                    imagePreviewContainer.classList.remove('hidden');
                } else {
                    imagePreviewContainer.classList.add('hidden');
                }

                // Handle JSON for recipients
                let recipients = achievement.recipients;
                if (typeof recipients === 'string') recipients = JSON.parse(recipients);
                form.querySelector('[name="recipients"]').value = JSON.stringify(recipients);

                form.querySelector('[name="page_url"]').value = achievement.page_url || '';

                document.getElementById('add-achievement-modal').style.display = 'flex';
            }




            // --- NEW PRODUCT LOGIC (From product.blade.php) ---

            function createProjectCard(project) {
                const card = document.createElement('div');
                card.className = 'bg-gray-900 rounded-xl overflow-hidden shadow-lg hover:shadow-xl transition-all duration-300 product-card hover-glow group'; // Added hover-glow and group

                // Determine Badge
                let badgeColor = '';
                let badgeText = '';

                switch (project.type) {
                    case 'fyp':
                        badgeColor = 'bg-blue-900 text-blue-200';
                        badgeText = 'Final Year Project';
                        break;
                    case 'research':
                        badgeColor = 'bg-green-900 text-green-200';
                        badgeText = 'Research Project';
                        break;
                    case 'lecturer':
                        badgeColor = 'bg-purple-900 text-purple-200';
                        badgeText = 'Subject Product';
                        break;
                    case 'workshop1': // Fallback or specific
                        badgeColor = 'bg-orange-900 text-orange-200';
                        badgeText = 'Workshop I/II';
                        break;
                    case 'workshop2':
                        badgeColor = 'bg-red-900 text-red-200';
                        badgeText = 'Workshop II/II';
                        break;
                }

                card.innerHTML = `
                <div class="h-48 overflow-hidden">
                    <a href="${project.showUrl}" class="block w-full h-full">
                        <img src="${project.thumbnail}" alt="${project.title}"
                             class="w-full h-full object-cover transform transition-transform duration-500 group-hover:scale-110">
                    </a>
                </div>

                <div class="p-6">
                    <div class="flex justify-between items-center mb-3">
                        <span class="${badgeColor} text-xs font-semibold px-3 py-1 rounded-full">
                            ${badgeText}
                        </span>
                        <span class="text-gray-400 text-sm">${project.date}</span>
                    </div>

                    <a href="${project.showUrl}" class="block">
                        <h3 class="text-xl font-bold text-white mb-3 group-hover:text-[#c1bda4] transition-colors duration-300">
                            ${project.title}
                        </h3>
                    </a>

                    <div class="text-gray-300 text-sm mb-4 line-clamp-2">
                        ${project.description}
                    </div>

                    <div class="flex items-center justify-between mt-4">
                        <div class="flex items-center">
                            <div class="w-8 h-8 rounded-full bg-gray-700 flex items-center justify-center mr-2 text-xs font-bold text-white">
                                ${project.researcher_initials || '?'}
                            </div>
                            <span class="text-gray-400 text-sm truncate w-24">${project.researcher}</span>
                        </div>
                        <div class="flex space-x-2">
                            ${(String(project.staff_id) === String(window.currentStaffId)) ? `
                            <button onclick="openEditProductModal(${project.id})"
                                class="p-2 text-sm bg-blue-600 text-white rounded hover:bg-blue-700 transition"
                                title="Edit">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path>
                                </svg>
                            </button>

                            <form action="${project.archiveUrl}" method="POST"
                                onsubmit="return confirm('Archive this product?')" class="inline-block m-0">
                                <input type="hidden" name="_token" value="${csrfToken}">
                                <input type="hidden" name="_method" value="DELETE">
                                <button type="submit"
                                    class="p-2 text-sm bg-yellow-600 text-white rounded hover:bg-yellow-700 transition"
                                    title="Archive">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"></path>
                                    </svg>
                                </button>
                            </form>

                            <form action="${project.destroyUrl}" method="POST"
                                onsubmit="return confirm('Permanently delete this product?')" class="inline-block m-0">
                                <input type="hidden" name="_token" value="${csrfToken}">
                                <input type="hidden" name="_method" value="DELETE">
                                <button type="submit"
                                    class="p-2 text-sm bg-red-600 text-white rounded hover:bg-red-700 transition"
                                    title="Delete Permanently">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                    </svg>
                                </button>
                            </form>
                            ` : `<span class="text-xs text-gray-500 italic px-2">View Only</span>`}
                        </div>
                    </div>
                </div>
            `;
                return card;
            }

            // Dynamic Team Members Logic
            function addTeamMember(mode, value = '') {
                const container = document.getElementById(mode + '_team_members_container');
                const div = document.createElement('div');
                div.className = 'flex items-center gap-2 mb-2';
                div.innerHTML = `
                        <input type="text" class="team-member-input w-full bg-gray-50 border border-gray-300 p-2.5 rounded-lg focus:ring-2 focus:ring-blue-500 text-sm" 
                            placeholder="Member Name" value="${value}" oninput="updateHiddenContributors('${mode}')">
                        <button type="button" onclick="removeTeamMember(this, '${mode}')" class="text-red-500 hover:text-red-700 p-2 transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                        </button>
                    `;
                container.appendChild(div);
                updateHiddenContributors(mode);
            }

            function removeTeamMember(btn, mode) {
                btn.parentElement.remove();
                updateHiddenContributors(mode);
            }

            function updateHiddenContributors(mode) {
                const container = document.getElementById(mode + '_team_members_container');
                const inputs = container.querySelectorAll('.team-member-input');
                const values = Array.from(inputs).map(input => input.value.trim()).filter(v => v !== '');
                document.getElementById(mode + '_contributors_hidden').value = values.join(', ');
            }

            function openEditProductModal(productId) {
                try {
                    const project = productsMap[productId];
                    if (!project) {
                        console.error("Product not found map for ID: " + productId);
                        return;
                    }

                    const form = document.getElementById('edit-product-form');
                    const baseUrl = "{{ route('staff.update_product', ':id') }}";
                    form.action = baseUrl.replace(':id', project.id);

                    form.querySelector('[name="title"]').value = project.title;
                    form.querySelector('[name="category"]').value = project.category;
                    form.querySelector('[name="date"]').value = project.date;
                    form.querySelector('[name="description"]').value = project.description;
                    form.querySelector('[name="full_description"]').value = project.full_description;
                    form.querySelector('[name="researcher"]').value = project.researcher;
                    form.querySelector('[name="matrix_number"]').value = project.matrix_number || '';
                    form.querySelector('[name="semester"]').value = project.semester || '';

                    let techs = project.technologies;
                    try { techs = typeof techs === 'string' ? techs : JSON.stringify(techs); } catch (e) { }
                    form.querySelector('[name="technologies"]').value = techs;


                    form.querySelector('[name="status"]').value = project.status;
                    form.querySelector('[name="github_link"]').value = project.github_link || '';

                    // Show current image preview
                    const imagePreview = document.getElementById('edit-product-image-preview');
                    const imagePreviewContainer = document.getElementById('edit-product-image-preview-container');
                    if (project.thumbnail) {
                        imagePreview.src = project.thumbnail;
                        imagePreviewContainer.classList.remove('hidden');
                    } else {
                        imagePreviewContainer.classList.add('hidden');
                    }

                    // Populate New Research Fields
                    if (form.querySelector('[name="grant_type"]')) {
                        form.querySelector('[name="grant_type"]').value = project.grant_type || '';
                        toggleGrantNumber('edit', project.grant_type || '');
                    }
                    if (form.querySelector('[name="grant_number"]')) form.querySelector('[name="grant_number"]').value = project.grant_number || '';
                    if (form.querySelector('[name="leader_name"]')) form.querySelector('[name="leader_name"]').value = project.leader_name || '';

                    // Populate Dynamic Team Members
                    const container = document.getElementById('edit_team_members_container');
                    if (container) {
                        container.innerHTML = ''; // Clear previous
                        let contributors = project.contributors || '';
                        // Remove prefix
                        contributors = contributors.replace(/^\d+\s*(Contributors|Team Members):\s*/i, '');
                        if (contributors) {
                            const members = contributors.split(',').map(s => s.trim());
                            members.forEach(member => addTeamMember('edit', member));
                        } else {
                            // optional: addTeamMember('edit');
                        }
                        updateHiddenContributors('edit');
                    }
                    if (form.querySelector('[name="supervisor"]')) form.querySelector('[name="supervisor"]').value = project.supervisor || '';
                    if (form.querySelector('[name="department"]')) form.querySelector('[name="department"]').value = project.department || '';
                    if (form.querySelector('[name="course"]')) form.querySelector('[name="course"]').value = project.course || '';
                    if (form.querySelector('[name="reference"]')) form.querySelector('[name="reference"]').value = project.reference || '';
                    if (form.querySelector('[name="related_research_id"]')) form.querySelector('[name="related_research_id"]').value = project.related_research_id || '';

                    // Toggle visibility based on category
                    toggleCategoryFields('edit', project.category);

                    // Handle Related Research Population
                    const internalDiv = document.getElementById('edit_research_internal');
                    const externalDiv = document.getElementById('edit_research_external');
                    const internalRadio = form.querySelector('input[name="edit_research_type"][value="internal"]');
                    const externalRadio = form.querySelector('input[name="edit_research_type"][value="external"]');
                    const internalSelect = form.querySelector('[name="related_research_id"]');
                    const externalInput = form.querySelector('[name="related_research_external"]');

                    if (internalDiv && externalDiv) {
                        if (project.related_research_external) {
                            // External
                            if (externalRadio) externalRadio.checked = true;
                            if (externalInput) externalInput.value = project.related_research_external;
                            internalDiv.classList.add('hidden');
                            externalDiv.classList.remove('hidden');
                        } else {
                            // Internal or None (default to internal view)
                            if (internalRadio) internalRadio.checked = true;
                            if (internalSelect) internalSelect.value = project.related_research_id || "";
                            internalDiv.classList.remove('hidden');
                            externalDiv.classList.add('hidden');
                        }
                    }

                    document.getElementById('edit-product-modal').style.display = 'flex';
                } catch (error) {
                    console.error("Error opening edit modal:", error);
                    alert("An error occurred while opening the edit modal: " + error.message);
                }
            }

            function toggleResearchInput(radio, mode) {
                const internalDiv = document.getElementById(mode + '_research_internal');
                const externalDiv = document.getElementById(mode + '_research_external');

                if (radio.value === 'internal') {
                    internalDiv.classList.remove('hidden');
                    externalDiv.classList.add('hidden');
                    document.querySelector(`#${mode}_research_external input`).value = '';
                } else {
                    internalDiv.classList.add('hidden');
                    externalDiv.classList.remove('hidden');
                    document.querySelector(`#${mode}_research_internal select`).value = '';
                }
            }

            // Expose function globally
            window.toggleGrantNumber = function (mode, value) {
                const div = document.getElementById(mode + '_grant_number_div');
                if (div) {
                    if (value === 'Grant') {
                        div.classList.remove('hidden');
                    } else {
                        div.classList.add('hidden');
                    }
                }
            };

            window.toggleCategoryFields = function (modalType, category) {
                const prefix = modalType + '_'; // 'add_' or 'edit_'

                // Elements
                const courseDiv = document.getElementById(prefix + 'course_div');
                const supervisorDiv = document.getElementById(prefix + 'supervisor_div');
                const departmentDiv = document.getElementById(prefix + 'department_div');
                const grantDiv = document.getElementById(prefix + 'grant_div');
                const referenceDiv = document.getElementById(prefix + 'reference_div');
                const relatedResearchDiv = document.getElementById(prefix + 'related_research_div');
                const researcherLabel = document.getElementById(prefix + 'researcher_label');
                const githubDiv = document.getElementById(prefix + 'github_div');
                const matrixDiv = document.getElementById(prefix + 'matrix_div');
                const semesterDiv = document.getElementById(prefix + 'semester_div');
                const grantNumberDiv = document.getElementById(prefix + 'grant_number_div');

                // Reset all first
                if (courseDiv) courseDiv.classList.add('hidden');
                if (supervisorDiv) supervisorDiv.classList.add('hidden');
                if (departmentDiv) departmentDiv.classList.add('hidden');
                if (grantDiv) grantDiv.classList.add('hidden');
                if (grantNumberDiv) grantNumberDiv.classList.add('hidden');
                if (referenceDiv) referenceDiv.classList.add('hidden');
                if (relatedResearchDiv) relatedResearchDiv.classList.remove('hidden'); // Always show
                if (githubDiv) githubDiv.classList.remove('hidden'); // Default show
                if (matrixDiv) matrixDiv.classList.add('hidden');
                if (semesterDiv) semesterDiv.classList.add('hidden');

                const catLower = category.toLowerCase();

                if (catLower.includes('fyp') || catLower.includes('final year') || catLower.includes('workshop') || catLower.includes('diploma') || catLower.includes('pd') || catLower.includes('sarjana') || catLower.includes('psm') || catLower.includes('subject') || catLower.includes('lecturer')) {
                    // Group 1: Student / Subject Product
                    if (courseDiv) courseDiv.classList.remove('hidden');
                    if (supervisorDiv) supervisorDiv.classList.remove('hidden');
                    if (researcherLabel) researcherLabel.textContent = "Student Name";
                    if (matrixDiv) matrixDiv.classList.remove('hidden');
                    if (semesterDiv) semesterDiv.classList.remove('hidden');

                    // Reset Researcher Input (Editable for Student by default, clear static constraints)
                    const researcherInput = document.querySelector(`#${modalType}-product-modal input[name="researcher"]`);
                    if (researcherInput) {
                        researcherInput.removeAttribute('readonly');
                        researcherInput.classList.remove('bg-gray-100', 'cursor-not-allowed', 'text-gray-500');
                        researcherInput.classList.add('bg-gray-50');
                    }
                } else if (catLower.includes('research')) {
                    // Group 2: Research
                    if (departmentDiv) departmentDiv.classList.remove('hidden');
                    if (grantDiv) {
                        grantDiv.classList.remove('hidden');
                        // Check logic for grant number vis
                        const grantSelect = document.querySelector(`#${modalType}-product-modal select[name="grant_type"]`);
                        const grantSelectAlt = document.querySelector(`#${modalType}_product_modal select[name="grant_type"]`);
                        const currentGrantSelect = grantSelect || grantSelectAlt;

                        if (currentGrantSelect && currentGrantSelect.value === 'Grant') {
                            if (grantNumberDiv) grantNumberDiv.classList.remove('hidden');
                        }
                    }
                    if (referenceDiv) referenceDiv.classList.remove('hidden'); // Show Reference
                    if (researcherLabel) researcherLabel.textContent = "Leader Name";
                    if (githubDiv) githubDiv.classList.add('hidden'); // Hide GitHub for Research

                    // Make Leader Name Static (Like Supervisor)
                    const researcherInput = document.querySelector(`#${modalType}-product-modal input[name="researcher"]`);
                    if (researcherInput) {
                        researcherInput.value = currentStaffName;
                        researcherInput.setAttribute('readonly', true);
                        researcherInput.classList.add('bg-gray-100', 'cursor-not-allowed', 'text-gray-500');
                        researcherInput.classList.remove('bg-gray-50');
                    }
                }
            };

            // Initialize Event Listener for Add Modal Category
            document.addEventListener('DOMContentLoaded', () => {
                const addCat = document.querySelector('#add-product-modal select[name="category"]');
                if (addCat) {
                    addCat.addEventListener('change', function () {
                        toggleCategoryFields('add', this.value);
                    });
                }
                const editCat = document.querySelector('#edit-product-modal select[name="category"]');
                if (editCat) {
                    editCat.addEventListener('change', function () {
                        toggleCategoryFields('edit', this.value);
                    });
                }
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
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            // Counter Animation
            const counters = document.querySelectorAll('.counter');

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
                            counter.innerText = Math.floor(currentCount);
                            setTimeout(updateCount, frameDuration);
                        } else {
                            counter.innerText = target;
                        }
                    };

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
            }, { threshold: 0.2 });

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

            // Init Add Product Form
            const addCatSelect = document.querySelector('#add-product-modal select[name="category"]');
            if (addCatSelect) {
                toggleCategoryFields('add', addCatSelect.value);
            }
        });
    </script>

</body>

</html>