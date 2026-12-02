<!DOCTYPE html>
<html lang="en" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FTMK Achievement</title>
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

        .project-card {
            transition: all 0.3s ease;
        }

        .project-card:hover {
            transform: translateY(-5px);
        }

        .filter-btn.active {
            background-color: #3b82f6;
            color: white;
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

        /* Scroll Animation CSS */
        .fade-in-section {
            opacity: 0;
            transform: translateY(30px);
            transition: opacity 0.8s ease-out, transform 0.8s ease-out;
            will-change: opacity, transform;
        }

        .fade-in-section.is-visible {
            opacity: 1;
            transform: translateY(0);
        }
    </style>
    @include('partials.animation_styles')
</head>

<body class="min-h-screen bg-gray-900 text-white">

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
                        class="text-gray-300 hover:text-[#c1bda4] transition-colors duration-300">Home</a></li>
                <li><a href="{{ route('user_view.achievement') }}"
                        class="text-[#c1bda4] relative after:content-[''] after:absolute after:-bottom-1 after:left-0 after:w-full after:h-0.5 after:bg-[#c1bda4] transition-all duration-300">Achievements</a>
                </li>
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
        <div class="relative z-10 text-center px-6 max-w-[1600px] mx-auto fade-in-section">
            <div
                class="inline-flex items-center px-4 py-2 rounded-full bg-blue-500/10 border border-blue-500/20 text-blue-400 text-sm font-medium mb-8 backdrop-blur-sm">
                <span class="w-2 h-2 rounded-full bg-blue-500 mr-2 animate-pulse"></span>
                Excellence in Technology & Innovation
            </div>

            <h1 class="text-5xl md:text-7xl font-bold text-white mb-8 tracking-tight leading-tight">
                Celebrating <span
                    class="text-transparent bg-clip-text bg-gradient-to-r from-blue-400 to-emerald-400">FTMK</span>
                Achievements
            </h1>

            <p class="text-lg md:text-xl text-gray-300 mb-12 leading-relaxed max-w-3xl mx-auto font-light">
                Discover the groundbreaking research, prestigious awards, and innovative products developed by our
                talented lecturers and students.
            </p>

            <div class="flex flex-col sm:flex-row gap-5 justify-center items-center">

                {{-- Join Our Community button removed --}}
            </div>
        </div>
    </section>

    <!-- Achievements Listing -->
    <section id="lecturer-honors" class="min-h-screen bg-gray-50 py-12">
        <div class="max-w-[1600px] mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Header Section -->
            <div class="text-center mb-16 fade-in-section">
                <h1 class="text-5xl font-bold text-gray-900 mb-4">All Achievements</h1>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                    Recognizing the outstanding contributions of our lecturers.
                </p>
                <div class="mt-6 text-2xl text-gray-800 font-bold">Total Achievements: <span id="achievement-count">{{ $achievements->count() }}</span></div>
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
                            placeholder="Search achievements by title, description, or supervisor...">
                    </div>
                </div>

                <!-- Category Filter Pills -->
                <div class="flex flex-wrap justify-center gap-3" id="achievementCourseFilters">
                    <!-- Course filter buttons will be generated by JavaScript -->
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8" id="awardsContainer">
                @foreach($achievements as $achievement)
                    <div class="group h-auto mb-6 achievement-item stagger-item" data-course="{{ $achievement->course }}"
                        data-category="{{ $achievement->product && stripos($achievement->product->category, 'research') !== false ? 'Research' : '' }}"
                        data-title="{{ strtolower($achievement->title) }}"
                        data-description="{{ strtolower($achievement->description . ' ' . $achievement->full_description) }}"
                        data-title="{{ strtolower($achievement->title) }}"
                        data-description="{{ strtolower($achievement->description . ' ' . $achievement->full_description) }}"
                        data-supervisor="{{ strtolower($achievement->supervisor ?? '') }}"
                        data-contributors="{{ $achievement->product ? strtolower($achievement->product->contributors . ' ' . $achievement->product->researcher) : '' }}">
                        
                        <div class="bg-white rounded-2xl shadow-md hover:shadow-2xl transition-all duration-300 overflow-hidden border border-gray-100 hover:-translate-y-2 h-full flex flex-col">
                            <!-- Flip Container for Image/Details -->
                            <div class="perspective-1000 h-64 w-full relative z-10 bg-gray-50">
                                <div class="flip-card-inner relative w-full h-full text-center transition-transform duration-500 transform-style-3d group-hover:rotate-y-180">

                                    <!-- Front Face (Image with Blurred BG) -->
                                    <div class="absolute w-full h-full backface-hidden overflow-hidden">
                                        @if($achievement->image)
                                            <!-- Blurred Background Layer -->
                                            <div class="absolute inset-0 bg-cover bg-center blur-md opacity-40 scale-110 transition-transform duration-700 group-hover:scale-125"
                                                style="background-image: url('{{ asset($achievement->image) }}');"></div>
                                            
                                            <!-- Main Image -->
                                            <img src="{{ asset($achievement->image) }}" alt="{{ $achievement->title }}"
                                                class="relative w-full h-full object-contain z-10 drop-shadow-sm transition-transform duration-500 group-hover:scale-105">
                                        @else
                                            <div class="w-full h-full bg-gray-200 flex items-center justify-center text-gray-500">
                                                <svg class="w-12 h-12 mb-2 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                            </div>
                                        @endif
                                        
                                        <!-- Hover Overlay Hint -->
                                        <div class="absolute inset-0 bg-black/10 z-20 opacity-0 group-hover:opacity-100 transition-opacity duration-300 pointer-events-none"></div>
                                    </div>

                                    <!-- Back Face (Details) -->
                                    <div class="absolute w-full h-full bg-slate-900 text-white backface-hidden rotate-y-180 flex flex-col justify-center items-center p-6 border border-slate-700 z-30">
                                        <p class="text-xs text-[#c1bda4] mb-1 font-bold uppercase tracking-widest">
                                            {{ \Carbon\Carbon::parse($achievement->date)->format('M Y') }}
                                        </p>
                                        <p class="text-gray-300 mb-3 line-clamp-4 text-sm leading-snug text-center">
                                            {{ $achievement->description }}
                                        </p>
                                        <a href="{{ $achievement->url ?? '#' }}"
                                           data-slug="{{ $achievement->slug }}"
                                            class="auth-link relative z-50 inline-flex items-center space-x-2 bg-[#c1bda4] text-slate-900 hover:bg-white px-5 py-2 rounded-full text-xs font-bold transition-all transform hover:scale-105 shadow-lg pointer-events-auto">
                                            <span>Read More</span>
                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                                        </a>
                                    </div>
                                </div>
                            </div>

                            <!-- Bottom Content (Static) -->
                            <div class="p-5 bg-white flex flex-col flex-grow justify-between relative z-20">
                                <div>
                                    <!-- Badge -->
                                    <div class="mb-3">
                                        <span class="inline-block px-2.5 py-1 rounded-md bg-blue-50 text-blue-600 text-[10px] font-bold uppercase tracking-wider border border-blue-100">
                                            {{ $achievement->course ?? 'General' }}
                                        </span>
                                    </div>
                                    
                                    <!-- Title -->
                                    <h3 class="text-lg font-bold text-slate-800 leading-tight group-hover:text-blue-700 transition-colors line-clamp-2 min-h-[3rem]">
                                        {{ $achievement->title }}
                                    </h3>
                                </div>
                                
                                <!-- Supervisor (Optional) -->
                                @if($achievement->supervisor)
                                @php
                                    $isRes = $achievement->product && Str::contains(strtolower($achievement->product->category), 'research');
                                @endphp
                                <div class="mt-4 pt-4 border-t border-gray-100 flex items-center text-xs text-gray-500">
                                    <svg class="w-3.5 h-3.5 mr-2 text-[#c1bda4]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                                    <span class="truncate font-medium"><span class="text-gray-400">{{ $isRes ? 'Co-Researcher:' : 'Supervisor:' }}</span> {{ $achievement->supervisor }}</span>
                                </div>
                                @endif

                                @if($achievement->product && $achievement->product->researcher && !Str::contains(strtolower($achievement->product->category), 'research'))
                                <div class="mt-2 flex items-center text-xs text-gray-500">
                                    <svg class="w-3.5 h-3.5 mr-2 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M12 14l9-5-9-5-9 5 9 5z"></path><path d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"></path></svg>
                                    <span class="truncate font-medium">
                                        <span class="text-gray-400">Student:</span> {{ $achievement->product->researcher }}
                                        @if($achievement->product->matrix_number)
                                            <span class="text-gray-400">({{ $achievement->product->matrix_number }})</span>
                                        @endif
                                    </span>
                                </div>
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

            <!-- Modal (Preserved but likely replaced by detail page link, keeping structure if needed) -->
            <div id="awardModal" class="modal">
                <div class="modal-content relative">
                    <span class="close-btn" id="closeModal">&times;</span>
                    <div id="modalContent"></div>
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
                        Showcasing excellence in innovation, research, and creativity from the Faculty of Information
                        and Communication Technology.
                    </p>
                    <!-- Socials -->
                    <div class="flex space-x-4 pt-2">
                        <!-- Facebook -->
                        <a href="https://www.facebook.com/myftmk/" target="_blank"
                            class="w-10 h-10 rounded-full bg-gray-800 flex items-center justify-center hover:bg-[#c1bda4] hover:text-[#0f172a] transition-all duration-300 group">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.469h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                            </svg>
                        </a>
                        <!-- Instagram -->
                        <a href="https://www.instagram.com/myftmk/" target="_blank"
                            class="w-10 h-10 rounded-full bg-gray-800 flex items-center justify-center hover:bg-[#c1bda4] hover:text-[#0f172a] transition-all duration-300 group">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 0C8.74 0 8.333.015 7.053.072 5.775.132 4.905.333 4.14.63c-.789.306-1.459.717-2.126 1.384S.935 3.35.63 4.14C.333 4.905.131 5.775.072 7.053.012 8.333 0 8.74 0 12s.012 3.667.072 4.947c.06 1.277.261 2.148.558 2.913.306.788.717 1.459 1.384 2.126.667.666 1.336 1.079 2.126 1.384.766.296 1.636.499 2.913.558C8.333 23.988 8.74 24 12 24s3.667-.012 4.947-.072c1.277-.06 2.148-.262 2.913-.558.788-.306 1.459-.718 2.126-1.384.666-.667 1.079-1.335 1.384-2.126.296-.765.499-1.636.558-2.913.06-1.28.072-1.687.072-4.947s-.012-3.667-.072-4.947c-.06-1.277-.262-2.149-.558-2.913-.306-.789-.718-1.459-1.384-2.126C21.319 1.347 20.651.935 19.86.63c-.765-.297-1.636-.499-2.913-.558C15.667.012 15.26 0 12 0zm0 2.16c3.203 0 3.585.016 4.85.071 1.17.055 1.805.249 2.227.415.562.217.96.477 1.382.896.419.42.679.819.896 1.381.164.422.36 1.057.413 2.227.057 1.266.07 1.646.07 4.85s-.015 3.584-.071 4.85c-.055 1.17-.249 1.805-.415 2.227-.217.562-.477.96-.896 1.382-.42.419-.819.679-1.381.896-.422.164-1.056.36-2.227.413-1.266.057-1.646.07-4.85.07s-3.584-.015-4.85-.071c-1.17-.055-1.805-.249-2.227-.415-.562-.217-.96-.477-1.382-.896-.419-.42-.679-.819-.896-1.381-.164-.422-.36-1.057-.413-2.227-.057-1.266-.07-1.646-.07-4.85s.015-3.584.071-4.85c.055-1.17.249-1.805.415-2.227.217-.562.477-.96.896-1.382.42-.419.819-.679 1.381-.896.422-.164 1.057-.36 2.227-.413 1.266-.057 1.646-.07 4.85-.07zM12 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z"/>
                            </svg>
                        </a>
                        <!-- FTMK Website -->
                        <a href="https://ftmk.utem.edu.my/web/" target="_blank"
                            class="w-10 h-10 rounded-full bg-gray-800 flex items-center justify-center hover:bg-[#c1bda4] hover:text-[#0f172a] transition-all duration-300 group">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9" />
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
        // ==================== LECTURER ACHIEVEMENTS SECTION ====================
        // Achievement Filter & Pagination Logic
        let currentAchievementFilter = 'all';
        let currentAchievementPage = 1;
        const achievementsPerPage = 9;

        // Standard Courses Definition
        const standardCourses = [
            { code: 'Research', label: 'Research' },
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

                const val = c === 'All' ? 'all' : c;
                btn.dataset.value = val; // Store true value

                btn.onclick = () => {
                    currentAchievementFilter = val;
                    currentAchievementPage = 1; // Reset to page 1 on filter change
                    filterAchievements();
                    updateAchievementFilterButtons();
                };
                // Initial State Styling
                const isActive = val === currentAchievementFilter;
                btn.className = `px-4 py-2 rounded-full text-sm font-medium transition-all duration-300 ${isActive ? 'bg-[#c1bda4] text-gray-900 shadow-[0_0_15px_rgba(193,189,164,0.4)]' : 'bg-white text-gray-500 border border-gray-200 hover:bg-gray-100'}`;
                container.appendChild(btn);
            });
        }

        function updateAchievementFilterButtons() {
            const container = document.getElementById('achievementCourseFilters');
            if (!container) return;
            const buttons = container.querySelectorAll('button');
            buttons.forEach(btn => {
                const val = btn.dataset.value;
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
                const category = item.getAttribute('data-category');
                const title = item.getAttribute('data-title');
                const desc = item.getAttribute('data-description');
                const supervisor = item.getAttribute('data-supervisor');
                const contributors = item.getAttribute('data-contributors') || '';

                const matchSearch = title.includes(searchText) || desc.includes(searchText) || supervisor.includes(searchText) || contributors.includes(searchText);
                const matchFilter = currentAchievementFilter === 'all' || 
                                    course === currentAchievementFilter || 
                                    category === currentAchievementFilter;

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
            // 3. Show/Hide Items
            items.forEach(item => {
                item.classList.add('hidden');
                item.classList.remove('loaded');
                item.style.animationDelay = '0s';
            });

            const itemsToShow = filteredItems.slice(startIndex, endIndex);
            itemsToShow.forEach((item, index) => {
                item.classList.remove('hidden');
                // Stagger Animation
                item.style.animationDelay = `${index * 0.1}s`;
                setTimeout(() => {
                    item.classList.add('loaded');
                }, 50);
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



        // Initialize the page
        function initPage() {
            // Render awards
            generateAchievementFilters();
            filterAchievements();

            // Scroll Animation Observer
            const observerOptions = {
                root: null,
                rootMargin: '0px',
                threshold: 0.1
            };

            const observer = new IntersectionObserver((entries, observer) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                        observer.unobserve(entry.target); // Only animate once
                    }
                });
            }, observerOptions);

            const sections = document.querySelectorAll('.fade-in-section');
            sections.forEach(section => {
                observer.observe(section);
            });
        }



        // Initialize the page when DOM is loaded
        document.addEventListener('DOMContentLoaded', initPage);
    </script>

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