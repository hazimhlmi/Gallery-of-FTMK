<!DOCTYPE html>
<html lang="en" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FTMK Achievements (Staff)</title>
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

        .award-card {
            transition: all 0.3s ease;
            border-left: 4px solid transparent;
        }

        .award-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
            border-left-color: #3b82f6;
        }

        /* Flip Card Utilities */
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

        /* Flip transition */
        .flip-card-inner {
            transition: transform 0.6s;
        }

        .group:hover .flip-card-inner {
            transform: rotateY(180deg);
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
            border-radius: 12px;
            max-width: 800px;
            width: 95%;
            max-height: 90vh;
            overflow-y: auto;
        }

        .close-btn {
            position: absolute;
            top: 15px;
            right: 20px;
            font-size: 1.5rem;
            cursor: pointer;
            color: #666;
        }

        /* Fade Animation */
        /* Fade Animation */
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translate3d(0, 20px, 0);
            }

            to {
                opacity: 1;
                transform: translate3d(0, 0, 0);
            }
        }

        .fade-in {
            animation: fadeIn 0.6s cubic-bezier(0.4, 0, 0.2, 1) forwards;
            opacity: 0;
            will-change: opacity, transform;
        }

        /* Scroll Animation CSS */
        .fade-in-section {
            opacity: 0;
            transform: translate3d(0, 30px, 0);
            transition: opacity 0.8s ease-out, transform 0.8s ease-out;
            will-change: opacity, transform;
        }

        .fade-in-section.is-visible {
            opacity: 1;
            transform: translate3d(0, 0, 0);
        }
    </style>
</head>

<body class="min-h-screen bg-gray-900 text-white">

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


    <!-- Pending Achievements Reminder (Global Partial) -->
    @include('staff_view.partials.reminder')

    <!-- Hero Section -->
    <section class="relative h-[85vh] flex items-center justify-center overflow-hidden bg-gray-900">
        <!-- Background Image -->
        <div class="absolute inset-0 z-0">
            <img src="https://images.unsplash.com/photo-1517245386807-bb43f82c33c4?q=80&w=2070&auto=format&fit=crop"
                alt="FTMK Innovation" class="w-full h-full object-cover opacity-60">
            <!-- Modern Gradient Overlay -->
            <div class="absolute inset-0 bg-gradient-to-t from-gray-900 via-gray-900/40 to-transparent"></div>
            <div class="absolute inset-0 bg-gradient-to-r from-gray-900/80 via-transparent to-gray-900/80"></div>
        </div>

        <!-- Content -->
        <div class="relative z-10 text-center px-6 max-w-[1600px] mx-auto">
            <div
                class="inline-flex items-center px-4 py-2 rounded-full bg-blue-500/10 border border-blue-500/20 text-blue-400 text-sm font-medium mb-8 backdrop-blur-sm">
                <span class="w-2 h-2 rounded-full bg-blue-500 mr-2 animate-pulse"></span>
                FTMK Research Excellence (Staff Mode)
                <button onclick="document.getElementById('profile-modal').style.display='flex'"
                    class="ml-3 px-2 py-0.5 text-[9px] uppercase tracking-widest font-bold bg-white/10 text-white border border-white/20 rounded-md hover:bg-white hover:text-gray-900 transition-all duration-300 flex items-center gap-1">
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                    </svg>
                    Profile
                </button>
            </div>

            <h1 class="text-5xl md:text-7xl font-bold text-white mb-8 tracking-tight leading-tight">
                Manage <span
                    class="text-transparent bg-clip-text bg-gradient-to-r from-blue-400 to-emerald-400">FTMK</span>
                Achievements
            </h1>

            <p class="text-lg md:text-xl text-gray-300 mb-12 leading-relaxed max-w-3xl mx-auto font-light">
                Update records of groundbreaking research, prestigious awards, and innovations.
            </p>

            @if($ownedProducts->isEmpty())
                <div
                    class="mb-8 p-4 bg-red-100 border-l-4 border-red-500 text-red-700 max-w-2xl mx-auto text-left shadow-lg rounded-r-lg">
                    <p class="font-bold flex items-center">
                        <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z">
                            </path>
                        </svg>
                        Action Required: Add Product First
                    </p>
                    <p class="mt-2 text-sm">
                        You cannot create an achievement because you have not added any products yet. Achievements must
                        be linked to a specific product (project/research).
                    </p>
                    <a href="{{ route('staff_view.product') }}"
                        class="mt-3 inline-block font-bold underline hover:text-red-900">
                        &rarr; Go to My Products Page
                    </a>
                </div>
            @endif

            <div class="flex flex-col sm:flex-row gap-5 justify-center items-center">
                <button
                    onclick="{{ $ownedProducts->isNotEmpty() ? "document.getElementById('add-achievement-modal').style.display='flex'" : "alert('CRITICAL: You must add a Product first!'); window.location.href='" . route('staff_view.product') . "'" }}"
                    class="group relative px-8 py-4 {{ $ownedProducts->isNotEmpty() ? 'bg-white text-gray-900' : 'bg-gray-400 text-gray-800 cursor-not-allowed' }} rounded-full font-semibold transition-all duration-300 shadow-[0_0_20px_rgba(255,255,255,0.2)] hover:shadow-[0_0_30px_rgba(255,255,255,0.4)] hover:-translate-y-1">
                    + Add Achievement
                    <span
                        class="absolute inset-0 rounded-full border-2 border-white opacity-0 group-hover:opacity-100 group-hover:scale-105 transition-all duration-300"></span>
                </button>
            </div>
        </div>
        </div>
    </section>

    <!-- Achievements Listing -->
    <section id="lecturer-honors" class="min-h-screen bg-gray-50 py-12 fade-in-section">
        <div class="max-w-[1600px] mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Header Section -->
            <div class="text-center mb-16">
                @if(session('success'))
                    <div id="success-alert"
                        class="mb-8 p-4 bg-green-100 border border-green-500 text-green-700 rounded-lg text-center shadow animate-pulse transition-opacity duration-1000">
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
                <h1 class="text-5xl font-bold text-gray-900 mb-4">My Achievements</h1>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                    Manage your outstanding contributions.
                </p>
                <div class="mt-8 text-2xl text-gray-800 font-bold">My Achievements: <span
                        id="achievement-count">{{ $achievements->count() }}</span></div>
            </div>

            <!-- Achievement Filter Section -->
            <div class="mb-12 space-y-8">
                <!-- Search Bar -->
                <div class="max-w-2xl mx-auto">
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-gray-400 group-focus-within:text-blue-500 transition-colors"
                                fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </div>
                        <input type="text" id="achievementSearch" onkeyup="filterAchievements()"
                            class="block w-full pl-12 pr-4 py-4 bg-white border border-gray-200 rounded-full leading-5 text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-300 shadow-sm hover:shadow-md"
                            placeholder="Search achievements by name, description, or supervisor...">
                    </div>
                </div>

                <!-- Category Filter Pills -->
                <div class="flex flex-wrap justify-center gap-3" id="achievementCourseFilters">
                    <!-- Course filter buttons will be generated by JavaScript -->
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8" id="awardsContainer">
                @foreach($achievements as $achievement)
                    <div class="group h-auto mb-6 achievement-item fade-in"
                        style="animation-delay: {{ $loop->index * 0.1 }}s" data-course="{{ $achievement->course }}"
                        data-category="{{ $achievement->product && $achievement->product->category ? strtolower($achievement->product->category) : '' }}"
                        data-title="{{ strtolower($achievement->title) }}"
                        data-description="{{ strtolower($achievement->description . ' ' . $achievement->full_description) }}"
                        data-supervisor="{{ strtolower($achievement->supervisor ?? '') }}"
                        data-contributors="{{ $achievement->product ? strtolower($achievement->product->contributors . ' ' . $achievement->product->researcher) : '' }}">
                        <!-- Flip Container (Fixed Height) -->
                        <div class="perspective-1000 h-80 w-full relative z-10">
                            <div
                                class="flip-card-inner relative w-full h-full text-center transition-transform duration-500 transform-style-3d group-hover:rotate-y-180 rounded-xl shadow-lg bg-white">

                                <!-- Front Face (Image with Blurred BG) -->
                                <div
                                    class="absolute w-full h-full backface-hidden rounded-xl overflow-hidden group-hover:pointer-events-none bg-gray-50">
                                    @if($achievement->image)
                                        <!-- Blurred Background Layer -->
                                        <div class="absolute inset-0 bg-cover bg-center blur-md opacity-40 scale-110 transition-transform duration-700 group-hover:scale-125"
                                            style="background-image: url('{{ asset($achievement->image) }}');"></div>

                                        <!-- Main Image -->
                                        <img src="{{ asset($achievement->image) }}" alt="{{ $achievement->title }}"
                                            class="relative w-full h-full object-contain z-10 drop-shadow-sm transition-transform duration-500 group-hover:scale-105">
                                    @else
                                        <div class="w-full h-full bg-gray-200 flex items-center justify-center text-gray-500">No
                                            Image</div>
                                    @endif
                                    <!-- Edit Overlay (Front) -->
                                    <div
                                        class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-all duration-300 flex items-center justify-center backdrop-blur-[1px] z-20">
                                        <span class="text-white font-bold tracking-wider">Hover for Details</span>
                                    </div>
                                </div>

                                <!-- Back Face (Details) -->
                                <div
                                    class="absolute w-full h-full bg-gray-900 text-white rounded-xl backface-hidden rotate-y-180 flex flex-col justify-center items-center p-6 border border-gray-700 pointer-events-none group-hover:pointer-events-auto z-20">
                                    <p class="text-sm text-[#c1bda4] mb-2 font-semibold">
                                        {{ \Carbon\Carbon::parse($achievement->date)->format('F d, Y') }}
                                    </p>
                                    <p class="text-gray-300 mb-2 line-clamp-3 text-sm text-center italic">
                                        {{ $achievement->description }}
                                    </p>

                                    @php
                                        $isRes = $achievement->product && Str::contains(strtolower($achievement->product->category), 'research');
                                    @endphp

                                    @if($achievement->supervisor)
                                        <div class="mt-2 text-center">
                                            <p class="text-[10px] text-gray-400 uppercase font-bold tracking-widest">
                                                {{ $isRes ? 'Co-Researcher' : 'Supervisor' }}
                                            </p>
                                            <p class="text-sm font-semibold text-[#c1bda4]">{{ $achievement->supervisor }}</p>
                                        </div>
                                    @endif

                                    @if($achievement->product && $achievement->product->researcher && !Str::contains(strtolower($achievement->product->category), 'research'))
                                        <div class="mt-2 text-center">
                                            <p class="text-[10px] text-gray-400 uppercase font-bold tracking-widest">Student</p>
                                            <p class="text-sm font-semibold text-[#c1bda4]">
                                                {{ $achievement->product->researcher }}
                                            </p>
                                            @if($achievement->product->matrix_number)
                                                <p class="text-xs text-gray-400">({{ $achievement->product->matrix_number }})</p>
                                            @endif
                                        </div>
                                    @endif


                                </div>
                            </div>
                        </div>

                        <!-- Title Below Card -->
                        <div class="mt-6 text-center h-auto min-h-[3rem] px-2">
                            <h3
                                class="text-lg font-bold text-gray-900 group-hover:text-blue-600 transition-colors leading-tight">
                                {{ $achievement->title }}
                            </h3>

                            <!-- Admin Actions (Outside Card) -->
                            <div class="flex justify-center flex-wrap gap-2 mt-3">
                                <a href="{{ $achievement->slug ? route('achievement_product.detail', ['slug' => $achievement->slug, 'source' => 'staff']) : '#' }}"
                                    class="bg-blue-900 text-white hover:bg-blue-800 px-3 py-1.5 rounded-md text-xs font-bold transition shadow-sm border border-blue-900">
                                    View
                                </a>

                                @if($achievement->staff_id == Auth::guard('staff')->id())
                                    <button onclick="editAchievementById({{ $achievement->id }})"
                                        class="bg-gray-900 text-white hover:bg-black px-3 py-1.5 rounded-md text-xs font-bold transition shadow-sm border border-gray-900">
                                        Edit
                                    </button>

                                    <form action="{{ route('staff.archive_achievement', $achievement->id) }}" method="POST"
                                        onsubmit="return confirm('Archive {{ $achievement->title }}?');" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="bg-yellow-700 text-white hover:bg-yellow-800 px-3 py-1.5 rounded-md text-xs font-bold transition shadow-sm border border-yellow-700">
                                            Arch
                                        </button>
                                    </form>

                                    <form action="{{ route('staff.destroy_achievement', $achievement->id) }}" method="POST"
                                        onsubmit="return confirm('Delete {{ $achievement->title }}?');" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="bg-red-800 text-white hover:bg-red-900 px-3 py-1.5 rounded-md text-xs font-bold transition shadow-sm border border-red-800">
                                            Delete
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- No Results Message -->
            <div id="no-results" class="text-center py-12 hidden">
                <div class="text-gray-400 text-xl mb-4">Achievement not found</div>
                <p class="text-gray-500">Try a different search term or filter</p>
            </div>

            <!-- Pagination Container -->
            <div id="achievementPaginationContainer" class="mt-12 flex justify-center items-center space-x-2">
                <!-- Pagination buttons generated by JS -->
            </div>
        </div>
    </section>






    <!-- Profile Modal -->
    <div id="profile-modal" class="modal">
        <div class="modal-content text-gray-800 max-w-md bg-white border-0 shadow-2xl rounded-2xl overflow-hidden p-0">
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

    <!-- Add Achievement Modal -->
    <div id="add-achievement-modal" class="modal">
        <div class="modal-content text-gray-800 max-w-2xl bg-white/95 backdrop-blur shadow-2xl border border-gray-200">
            <span class="close-btn hover:text-red-500 transition"
                onclick="document.getElementById('add-achievement-modal').style.display='none'">&times;</span>
            <h2 class="text-2xl font-bold mb-6 text-gray-900 border-b pb-2">Add New Achievement</h2>

            <form action="{{ route('staff.store_achievement') }}" method="POST" class="space-y-6"
                enctype="multipart/form-data" onsubmit="return validateAddAchievementForm(event)">
                @csrf
                <div class="space-y-6">
                    <div class="group">
                        <label class="block text-base font-bold text-gray-700 mb-2">Select Linked Product</label>
                        <select name="product_id" id="addAchievementProductSelect"
                            class="w-full bg-gray-50 border border-gray-300 p-2.5 rounded-lg focus:ring-2 focus:ring-blue-500">
                            <option value="" disabled selected>Select a Product</option>
                            @foreach($ownedProducts as $prod)
                                <option value="{{ $prod->id }}">{{ $prod->title }}</option>
                            @endforeach
                        </select>
                        <p class="text-xs text-gray-500 mt-1">Achievements must be linked to an existing product.</p>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="group">
                            <label class="block text-base font-bold text-gray-700 mb-2">Achievement Name</label>
                            <input type="text" name="title"
                                class="w-full bg-gray-50 border border-gray-300 p-2.5 rounded-lg focus:ring-2 focus:ring-blue-500"
                                required>
                        </div>
                        <div class="group">
                            <label class="block text-base font-bold text-gray-700 mb-2">Achievement Level</label>
                            <input type="text" name="level"
                                class="w-full bg-gray-50 border border-gray-300 p-2.5 rounded-lg focus:ring-2 focus:ring-blue-500"
                                placeholder="e.g. Gold, Silver, Consolation">
                        </div>
                        <div class="group">
                            <label class="block text-base font-bold text-gray-700 mb-2">Date</label>
                            <input type="date" name="date"
                                class="w-full bg-gray-100 border border-gray-300 p-2.5 rounded-lg focus:ring-2 focus:ring-blue-500 cursor-not-allowed"
                                value="{{ date('Y-m-d') }}" readonly required>
                        </div>
                    </div>

                    <div class="group">
                        <label class="block text-base font-bold text-gray-700 mb-2">Upload Certificate</label>
                        <input type="file" name="image"
                            class="w-full bg-gray-50 border border-gray-300 p-2.5 rounded-lg text-sm" accept="image/*"
                            required>
                    </div>

                    <div class="space-y-4">
                        <div class="group">
                            <label class="block text-base font-bold text-gray-700 mb-2">Short Description</label>
                            <textarea name="description" rows="2"
                                class="w-full bg-gray-50 border border-gray-300 p-2.5 rounded-lg focus:ring-2 focus:ring-blue-500"
                                required></textarea>
                        </div>
                        <div class="group">
                            <label class="block text-base font-bold text-gray-700 mb-2">Full Description</label>
                            <textarea name="full_description" rows="4"
                                class="w-full bg-gray-50 border border-gray-300 p-2.5 rounded-lg focus:ring-2 focus:ring-blue-500"
                                required></textarea>
                        </div>
                    </div>

                    <div class="group">
                        <label class="block text-base font-bold text-gray-700 mb-2">Course</label>
                        <select name="course" id="addAchievementCourseSelect"
                            class="w-full bg-gray-50 border border-gray-300 p-2.5 rounded-lg focus:ring-2 focus:ring-blue-500"
                            required>
                            <option value="" disabled selected>Select Course</option>
                            <!-- Options populated by JS to match filters -->
                        </select>
                    </div>

                    <div class="group">
                        <label class="block text-base font-bold text-gray-700 mb-2">Supervisor</label>
                        <input type="text" name="supervisor"
                            class="w-full bg-gray-100 border border-gray-300 p-2.5 rounded-lg text-gray-500 cursor-not-allowed"
                            value="{{ Auth::guard('staff')->user()->name }}" readonly>
                    </div>

                    <div class="flex justify-end pt-4 border-t space-x-3">
                        <button type="button"
                            onclick="document.getElementById('add-achievement-modal').style.display='none'"
                            class="px-5 py-2.5 bg-white text-gray-700 border border-gray-300 rounded-lg hover:bg-gray-50 font-medium transition">Cancel</button>
                        <button type="submit"
                            class="px-5 py-2.5 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-bold shadow-lg transition transform hover:-translate-y-0.5">Create
                            Achievement</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Footer -->
    <footer id="contact" class="bg-[#0f172a] border-t border-gray-800 pt-16 pb-8 text-gray-300">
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
        function validateAddAchievementForm(event) {
            const productSelect = document.querySelector('#addAchievementProductSelect');
            if (!productSelect || !productSelect.value) {
                event.preventDefault(); // Stop submission
                alert('⚠️ ERROR: NO PRODUCT SELECTED!\n\nYou MUST select a Linked Product to create an achievement.\n\nIf the list is empty, please go to the Products page and create a product first.');
                return false;
            }
            return true;
        }

        // Helper to get correct image URL
        const baseUrl = "{{ asset('') }}";
        function getImageUrl(path) {
            if (!path) return '';
            if (path.startsWith('http') || path.startsWith('/')) {
                return path;
            }
            return baseUrl + path;
        }

        // Global Maps
        // Global Maps
        const achievementsMap = {};

        // Data from Controller
        const rawAchievements = @json($achievements);
        rawAchievements.forEach(ach => achievementsMap[ach.id] = ach);

        function editAchievementById(id) {
            console.log('=== editAchievementById called ===');
            console.log('ID:', id);

            const ach = achievementsMap[id];
            if (!ach) {
                alert('Error: Achievement data not found!');
                return;
            }


            const form = document.getElementById('edit-achievement-form');
            if (form) {
                form.action = `/staff/achievement/${id}`;
                form.querySelector('[name="title"]').value = ach.title;
                form.querySelector('[name="level"]').value = ach.level || '';
                form.querySelector('[name="date"]').value = ach.date;
                form.querySelector('[name="description"]').value = ach.description;
                form.querySelector('[name="full_description"]').value = ach.full_description;
                form.querySelector('[name="full_description"]').value = ach.full_description;
                if (form.querySelector('[name="product_id"]')) {
                    const prodSelect = form.querySelector('[name="product_id"]');
                    prodSelect.value = ach.product_id || '';
                    // Trigger manual change to run auto-link logic
                    prodSelect.dispatchEvent(new Event('change'));
                }
            }
            // Update Select Value directly
            const editSelect = form.querySelector('[name="course"]');
            if (editSelect) {
                editSelect.value = ach.course;
                // If value doesn't exist in options (rare edge case), force add it?
                // For now assume generateAchievementFilters ran and populated it.
            }
            form.querySelector('[name="supervisor"]').value = ach.supervisor || '';

            // Show Current Image
            const currentImageDiv = document.getElementById('current-achievement-image');
            if (currentImageDiv) {
                if (ach.image) {
                    const img = currentImageDiv.querySelector('img');
                    const span = currentImageDiv.querySelector('span');
                    const imgSrc = typeof getImageUrl === 'function' ? getImageUrl(ach.image) : `{{ asset('') }}${ach.image}`;
                    img.src = imgSrc;
                    span.textContent = 'Current: ' + ach.image.split('/').pop();
                    currentImageDiv.classList.remove('hidden');
                } else {
                    currentImageDiv.classList.add('hidden');
                }
            }
            console.log('Form fields populated');

            // Show Modal using inline style (Robust method)
            const modal = document.getElementById('edit-achievement-modal');
            console.log('Modal element:', modal);

            if (modal) {
                // MOVE TO ROOT to prevent stacking context issues
                if (modal.parentNode !== document.body) {
                    document.body.appendChild(modal);
                }

                // AGGRESSIVE FORCE SHOW
                modal.style.display = 'flex';
                modal.style.setProperty('display', 'flex', 'important');
                modal.style.visibility = 'visible';
                modal.style.opacity = '1';
                modal.style.zIndex = '2147483647'; // Max Z-Index
                modal.classList.remove('hidden');

                console.log('FORCE SHOW MODAL EXECUTED - Moved to Body & Aggressive Styles Applied');
            } else {
                console.error('Modal element not found!');
            }
        }



        window.editAchievementById = editAchievementById;
        console.log('editAchievementById exposed to window:', typeof window.editAchievementById);



        // Duplicate/Disabled function removed.



    </script>
    <!-- Edit Achievement Modal (Moved to End of Body) -->
    <div id="edit-achievement-modal"
        class="fixed inset-0 w-full h-full bg-black/80 items-center justify-center overflow-y-auto z-[100000]"
        style="display: none;">
        <div
            class="bg-white shadow-2xl border-4 border-red-500 rounded-2xl p-6 m-auto max-w-2xl w-full mx-4 relative text-gray-800">
            <span class="absolute top-4 right-4 text-2xl cursor-pointer hover:text-red-500 transition"
                onclick="document.getElementById('edit-achievement-modal').style.display='none'">&times;</span>
            <h2 class="text-2xl font-bold mb-6 text-gray-900 border-b pb-2">Edit Achievement</h2>

            <form id="edit-achievement-form" method="POST" class="space-y-6" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="space-y-6">
                    <div class="group">
                        <label class="block text-base font-bold text-gray-700 mb-2">Linked Product</label>
                        <select name="product_id" id="editAchievementProductSelect"
                            class="w-full bg-gray-50 border border-gray-300 p-2.5 rounded-lg focus:ring-2 focus:ring-blue-500"
                            required>
                            <option value="" disabled selected>Select a Product</option>
                            @foreach($ownedProducts as $prod)
                                <option value="{{ $prod->id }}">{{ $prod->title }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="group">
                            <label class="block text-base font-bold text-gray-700 mb-2">Achievement Name</label>
                            <input type="text" name="title"
                                class="w-full bg-gray-50 border border-gray-300 p-2.5 rounded-lg focus:ring-2 focus:ring-blue-500"
                                required>
                        </div>
                        <div class="group">
                            <label class="block text-base font-bold text-gray-700 mb-2">Achievement Level</label>
                            <input type="text" name="level"
                                class="w-full bg-gray-50 border border-gray-300 p-2.5 rounded-lg focus:ring-2 focus:ring-blue-500"
                                placeholder="e.g. Gold, Silver, Consolation">
                        </div>
                        <div class="group">
                            <label class="block text-base font-bold text-gray-700 mb-2">Date</label>
                            <input type="date" name="date"
                                class="w-full bg-gray-100 border border-gray-300 p-2.5 rounded-lg text-gray-500 cursor-not-allowed"
                                readonly required>
                        </div>
                    </div>

                    <div class="group">
                        <label class="block text-base font-bold text-gray-700 mb-2">Change Image (Optional)</label>

                        <!-- Current Image Display -->
                        <div id="current-achievement-image"
                            class="mb-2 hidden flex items-center space-x-3 p-2 bg-gray-100 rounded-lg border border-gray-200">
                            <img src="" alt="Current Image" class="w-12 h-12 object-cover rounded-md border shadow-sm">
                            <span class="text-xs text-gray-500 truncate max-w-[200px]"></span>
                        </div>

                        <input type="file" name="image"
                            class="w-full bg-gray-50 border border-gray-300 p-2.5 rounded-lg text-sm" accept="image/*">
                    </div>

                    <div class="space-y-4">
                        <div class="group">
                            <label class="block text-base font-bold text-gray-700 mb-2">Short
                                Description</label>
                            <textarea name="description" rows="2"
                                class="w-full bg-gray-50 border border-gray-300 p-2.5 rounded-lg focus:ring-2 focus:ring-blue-500"
                                required></textarea>
                        </div>
                        <div class="group">
                            <label class="block text-base font-bold text-gray-700 mb-2">Full
                                Description</label>
                            <textarea name="full_description" rows="4"
                                class="w-full bg-gray-50 border border-gray-300 p-2.5 rounded-lg focus:ring-2 focus:ring-blue-500"
                                required></textarea>
                        </div>
                    </div>

                    <div class="group">
                        <label class="block text-base font-bold text-gray-700 mb-2">Course</label>
                        <select name="course" id="editAchievementCourseSelect"
                            class="w-full bg-gray-50 border border-gray-300 p-2.5 rounded-lg focus:ring-2 focus:ring-blue-500"
                            required>
                            <option value="" disabled selected>Select Course</option>
                            <!-- Options populated by JS -->
                        </select>
                    </div>

                    <div class="group">
                        <label class="block text-base font-bold text-gray-700 mb-2">Supervisor</label>
                        <input type="text" name="supervisor"
                            class="w-full bg-gray-100 border border-gray-300 p-2.5 rounded-lg text-gray-500 cursor-not-allowed"
                            readonly>
                    </div>

                    <div class="flex justify-end pt-4 border-t space-x-3">
                        <button type="button"
                            onclick="document.getElementById('edit-achievement-modal').style.display='none'"
                            class="px-5 py-2.5 bg-white text-gray-700 border border-gray-300 rounded-lg hover:bg-gray-50 font-medium transition">Cancel</button>
                        <button type="submit"
                            class="px-5 py-2.5 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-bold shadow-lg transition transform hover:-translate-y-0.5">Update
                            Achievement</button>
                    </div>
            </form>
            @php
                $productDetailsData = $ownedProducts->map(function ($p) {
                    return [
                        'id' => $p->id,
                        'course' => $p->course,
                        'department' => $p->department ?? $p->course, // Use actual department column, fallback to course
                        'category' => $p->category
                    ];
                })->values();
            @endphp
            <script>
                // Inject Data safely from Backend
                const productDetailsArray = @json($productDetailsData);

                const availableDepartments = @json($departments->values());

                // === ACHIEVEMENT FILTER & PAGINATION LOGIC ===
                let currentAchievementFilter = 'all';
                let currentAchievementPage = 1;
                const achievementsPerPage = 9;

                const standardCourses = [
                    { code: 'BITS', label: 'BITS - Software Engineering' },
                    { code: 'BITD', label: 'BITD - Database Management' },
                    { code: 'BITC', label: 'BITC - Computer Networking' },
                    { code: 'BITM', label: 'BITM - Interactive Media' },
                    { code: 'BITA', label: 'BITA - Cloud Computing' },
                    { code: 'BITE', label: 'BITE - Game Technology' },
                    { code: 'DCS', label: 'DCS - Computer Science (Diploma)' }
                ];

                function generateAchievementFilters() {
                    const container = document.getElementById('achievementCourseFilters');
                    if (!container) return;

                    // Use Standard Courses + 'All'
                    const courses = ['All', ...standardCourses.map(c => c.code)];

                    container.innerHTML = '';

                    courses.forEach(c => {
                        const btn = document.createElement('button');
                        // Find label if not All
                        const courseObj = standardCourses.find(sc => sc.code === c);
                        btn.textContent = courseObj ? courseObj.label : c;

                        // Use code as value
                        const val = c === 'All' ? 'all' : c;

                        btn.onclick = () => {
                            currentAchievementFilter = val;
                            currentAchievementPage = 1; // Reset to page 1 on filter change
                            filterAchievements();
                            updateAchievementFilterButtons();
                        };
                        // Initial State Styling
                        btn.className = `px-4 py-2 rounded-full text-sm font-medium transition-all duration-300 ${val === currentAchievementFilter ? 'bg-[#c1bda4] text-gray-900 shadow-[0_0_15px_rgba(193,189,164,0.4)]' : 'bg-white text-gray-500 border border-gray-200 hover:bg-gray-100'}`;
                        container.appendChild(btn);
                    });

                    // Add Manual 'Research' Button
                    const resBtn = document.createElement('button');
                    resBtn.textContent = 'Research';
                    resBtn.onclick = () => {
                        currentAchievementFilter = 'research';
                        currentAchievementPage = 1;
                        filterAchievements();
                        updateAchievementFilterButtons();
                    };
                    resBtn.className = `px-4 py-2 rounded-full text-sm font-medium transition-all duration-300 ${currentAchievementFilter === 'research' ? 'bg-[#c1bda4] text-gray-900 shadow-[0_0_15px_rgba(193,189,164,0.4)]' : 'bg-white text-gray-500 border border-gray-200 hover:bg-gray-100'}`;
                    container.appendChild(resBtn);

                    // ALSO POPULATE DROPDOWN SELECTS HERE TO MATCH
                    populateCourseSelects(standardCourses);
                }

                // Helper to populate select(s)
                function populateCourseSelects(courses, specificSelect = null) {
                    const targets = specificSelect ? [specificSelect] : [
                        document.getElementById('addAchievementCourseSelect'),
                        document.getElementById('editAchievementCourseSelect')
                    ];

                    targets.forEach(select => {
                        if (select) {
                            // Keep first option (Select Course)
                            const first = select.firstElementChild;
                            select.innerHTML = '';
                            if (first)
                                select.appendChild(first);
                            else
                                select.innerHTML = '<option value="" disabled selected>Select Course</option>';

                            // Add Standard Options
                            courses.forEach(c => {
                                const opt = document.createElement('option');
                                opt.value = c.code; // Store the short code
                                opt.textContent = c.label; // Display full label
                                select.appendChild(opt);
                            });
                        }
                    });
                }

                function updateAchievementFilterButtons() {
                    const container = document.getElementById('achievementCourseFilters');
                    if (!container) return;
                    const buttons = container.querySelectorAll('button');
                    buttons.forEach(btn => {
                        const val = btn.textContent === 'All' ? 'all' : btn.textContent;
                        if (val === currentAchievementFilter) {
                            btn.className = 'px-4 py-2 rounded-full text-sm font-medium transition-all duration-300 bg-[#c1bda4] text-gray-900 shadow-[0_0_15px_rgba(193,189,164,0.4)]';
                        } else {
                            btn.className = 'px-4 py-2 rounded-full text-sm font-medium transition-all duration-300 bg-white text-gray-500 border border-gray-200 hover:bg-gray-100';
                        }
                    });
                }



                function filterAchievements() {
                    const searchInput = document.getElementById('achievementSearch');
                    const searchText = searchInput ? searchInput.value.toLowerCase() : '';
                    const items = Array.from(document.querySelectorAll('.achievement-item'));
                    const paginationContainer = document.getElementById('achievementPaginationContainer');

                    // 1. Filter Items
                    const filteredItems = items.filter(item => {
                        const course = item.getAttribute('data-course');
                        const title = item.getAttribute('data-title');
                        const desc = item.getAttribute('data-description');
                        const supervisor = item.getAttribute('data-supervisor');
                        const contributors = item.getAttribute('data-contributors') || '';

                        const category = item.getAttribute('data-category');

                        // Find full course label for search
                        const courseObj = standardCourses.find(sc => sc.code === course);
                        const courseLabel = courseObj ? courseObj.label.toLowerCase() : course.toLowerCase();

                        const matchSearch = title.includes(searchText) ||
                            desc.includes(searchText) ||
                            supervisor.includes(searchText) ||
                            contributors.includes(searchText) ||
                            courseLabel.includes(searchText);

                        let matchFilter = false;
                        if (currentAchievementFilter === 'all') {
                            matchFilter = true;
                        } else if (currentAchievementFilter === 'research') {
                            matchFilter = category.includes('research') || course.toLowerCase().includes('research');
                        } else {
                            matchFilter = course === currentAchievementFilter;
                        }

                        return matchSearch && matchFilter;
                    });

                    // 2. Paginate Logic
                    const totalItems = filteredItems.length;
                    const totalPages = Math.ceil(totalItems / achievementsPerPage);

                    // Update achievement count display
                    const achievementCountElement = document.getElementById('achievement-count');
                    if (achievementCountElement) {
                        achievementCountElement.textContent = totalItems;
                    }

                    // Show/Hide "No Results" message
                    const noResults = document.getElementById('no-results');
                    if (noResults) {
                        if (totalItems === 0) {
                            noResults.classList.remove('hidden');
                        } else {
                            noResults.classList.add('hidden');
                        }
                    }

                    if (currentAchievementPage > totalPages) currentAchievementPage = 1;

                    const startIndex = (currentAchievementPage - 1) * achievementsPerPage;
                    const endIndex = startIndex + achievementsPerPage;

                    // 3. Show/Hide Items
                    items.forEach(item => item.classList.add('hidden')); // Hide All First

                    filteredItems.slice(startIndex, endIndex).forEach(item => {
                        item.classList.remove('hidden');
                    });

                    // 4. Render Pagination Controls
                    if (paginationContainer) {
                        paginationContainer.innerHTML = '';

                        if (totalPages > 1) {
                            // Prev Button
                            const prevBtn = document.createElement('button');
                            prevBtn.type = 'button';
                            prevBtn.innerHTML = `<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>`;
                            prevBtn.className = `w-10 h-10 flex items-center justify-center rounded-full border border-gray-300 transition-colors ${currentAchievementPage === 1 ? 'text-gray-400 cursor-not-allowed' : 'text-gray-600 hover:bg-gray-200'}`;
                            prevBtn.disabled = currentAchievementPage === 1;
                            prevBtn.onclick = () => {
                                if (currentAchievementPage > 1) {
                                    currentAchievementPage--;
                                    filterAchievements();
                                    const section = document.getElementById('lecturer-honors');
                                    const y = section.getBoundingClientRect().top + window.pageYOffset - 100; // Offset for navbar
                                    window.scrollTo({ top: y, behavior: 'smooth' });
                                }
                            };
                            paginationContainer.appendChild(prevBtn);

                            // Page Numbers
                            for (let i = 1; i <= totalPages; i++) {
                                const pageBtn = document.createElement('button');
                                pageBtn.type = 'button';
                                pageBtn.textContent = i;
                                pageBtn.className = i === currentAchievementPage
                                    ? 'w-10 h-10 flex items-center justify-center rounded-full bg-[#c1bda4] text-gray-900 font-bold shadow-md'
                                    : 'w-10 h-10 flex items-center justify-center rounded-full text-gray-600 hover:bg-gray-100 transition-colors';
                                pageBtn.onclick = () => {
                                    currentAchievementPage = i;
                                    filterAchievements();
                                    const section = document.getElementById('lecturer-honors');
                                    const y = section.getBoundingClientRect().top + window.pageYOffset - 100; // Offset for navbar
                                    window.scrollTo({ top: y, behavior: 'smooth' });
                                };
                                paginationContainer.appendChild(pageBtn);
                            }

                            // Next Button
                            const nextBtn = document.createElement('button');
                            nextBtn.type = 'button';
                            nextBtn.innerHTML = `<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>`;
                            nextBtn.className = `w-10 h-10 flex items-center justify-center rounded-full border border-gray-300 transition-colors ${currentAchievementPage === totalPages ? 'text-gray-400 cursor-not-allowed' : 'text-gray-600 hover:bg-gray-200'}`;
                            nextBtn.disabled = currentAchievementPage === totalPages;
                            nextBtn.onclick = () => {
                                if (currentAchievementPage < totalPages) {
                                    currentAchievementPage++;
                                    filterAchievements();
                                    const section = document.getElementById('lecturer-honors');
                                    const y = section.getBoundingClientRect().top + window.pageYOffset - 100; // Offset for navbar
                                    window.scrollTo({ top: y, behavior: 'smooth' });
                                }
                            };
                            paginationContainer.appendChild(nextBtn);
                        }
                    }
                }

                // Auto-Link Course Logic
                function setupProductCourseLinking() {
                    const pairs = [
                        { prod: 'addAchievementProductSelect', course: 'addAchievementCourseSelect' },
                        { prod: 'editAchievementProductSelect', course: 'editAchievementCourseSelect' }
                    ];

                    pairs.forEach(pair => {
                        const prodSelect = document.getElementById(pair.prod);
                        const courseSelect = document.getElementById(pair.course);

                        // Find the label associated with the course select
                        const courseLabel = courseSelect.closest('.group').querySelector('label');

                        if (prodSelect && courseSelect) {
                            prodSelect.addEventListener('change', function () {
                                const selectedProductId = this.value;

                                // Safe lookup using find
                                const details = productDetailsArray.find(p => p.id == selectedProductId);

                                // DEBUGGING (Optional, remove alert later)
                                // if (details) {
                                //     alert('Product Category: ' + details.category);
                                // } else {
                                //     console.error('Details not found for ' + selectedProductId);
                                // }

                                console.log('Selected Product ID:', selectedProductId);
                                console.log('Details found:', details);

                                if (!details) return;

                                const isResearch = (details.category && details.category.toLowerCase().includes('research'));
                                console.log('Is Research?', isResearch);



                                // 1. Update Label and Options
                                if (isResearch) {
                                    if (courseLabel) courseLabel.textContent = 'Department';
                                    // Repopulate with Departments
                                    courseSelect.innerHTML = '<option value="" disabled selected>Select Department</option>';
                                    console.log('Available Depts:', availableDepartments);

                                    if (availableDepartments.length === 0) {
                                        console.warn('No departments found in variable availableDepartments');
                                        // Fallback to standard courses if no departments defined?
                                        // populateCourseSelects(standardCourses, courseSelect);
                                    }

                                    availableDepartments.forEach(dept => {
                                        const opt = document.createElement('option');
                                        opt.value = dept.name;
                                        opt.textContent = dept.name;
                                        courseSelect.appendChild(opt);
                                    });
                                } else {
                                    if (courseLabel) courseLabel.textContent = 'Course';
                                    // Repopulate with Standard Courses
                                    populateCourseSelects(standardCourses, courseSelect);
                                }

                                // 2. Set Value
                                const targetValue = isResearch ? details.department : details.course;

                                if (targetValue) {
                                    let matchIndex = -1;
                                    // Try exact match first
                                    for (let i = 0; i < courseSelect.options.length; i++) {
                                        if (courseSelect.options[i].value === targetValue) {
                                            matchIndex = i;
                                            break;
                                        }
                                    }
                                    // Try loose match
                                    if (matchIndex === -1) {
                                        for (let i = 0; i < courseSelect.options.length; i++) {
                                            if (targetValue.includes(courseSelect.options[i].value) || courseSelect.options[i].text.includes(targetValue)) {
                                                matchIndex = i;
                                                break;
                                            }
                                        }
                                    }

                                    // Force Add Option if Valid but Missing (Critical for custom departments)
                                    if (matchIndex === -1 && targetValue.trim() !== "") {
                                        console.log('Target value not found in options, adding it:', targetValue);
                                        const newOpt = document.createElement('option');
                                        newOpt.value = targetValue;
                                        newOpt.textContent = targetValue;
                                        // Highlight that it came from Product
                                        // newOpt.textContent = targetValue + " (From Product)"; 
                                        courseSelect.appendChild(newOpt);
                                        matchIndex = courseSelect.options.length - 1;
                                    }

                                    if (matchIndex !== -1) {
                                        courseSelect.selectedIndex = matchIndex;
                                        // Lock
                                        courseSelect.classList.add('pointer-events-none', 'bg-gray-200', 'text-gray-500');
                                        courseSelect.setAttribute('tabindex', '-1');
                                    } else {
                                        // Unlock if no match
                                        courseSelect.classList.remove('pointer-events-none', 'bg-gray-200', 'text-gray-500');
                                        courseSelect.removeAttribute('tabindex');
                                    }
                                } else {
                                    // Unlock if value is empty
                                    courseSelect.classList.remove('pointer-events-none', 'bg-gray-200', 'text-gray-500');
                                    courseSelect.removeAttribute('tabindex');
                                }
                            });
                        }
                    });
                }

                // Helper to populate specific select
                function populateCourseSelects(courses, specificSelect = null) {
                    const targets = specificSelect ? [specificSelect] : [
                        document.getElementById('addAchievementCourseSelect'),
                        document.getElementById('editAchievementCourseSelect')
                    ];

                    targets.forEach(select => {
                        if (select) {
                            select.innerHTML = '<option value="" disabled selected>Select Course</option>';
                            courses.forEach(c => {
                                const opt = document.createElement('option');
                                opt.value = c.code;
                                opt.textContent = c.label;
                                select.appendChild(opt);
                            });
                        }
                    });
                }

                // Initialize Achievement Filters
                document.addEventListener('DOMContentLoaded', () => {
                    generateAchievementFilters();
                    setupProductCourseLinking(); // <--- Initialize Auto Linking
                    filterAchievements(); // <--- Run initial pagination

                    // Scroll Animation Observer for Static Sections
                    const observer = new IntersectionObserver((entries) => {
                        entries.forEach(entry => {
                            if (entry.isIntersecting) {
                                entry.target.classList.add('is-visible');
                                observer.unobserve(entry.target);
                            }
                        });
                    }, { threshold: 0.1 });

                    document.querySelectorAll('.fade-in-section').forEach(section => {
                        observer.observe(section);
                    });
                });
            </script>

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