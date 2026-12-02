<!DOCTYPE html>
<html lang="en" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <title>FTMK Products Gallery</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Special+Elite&display=swap');

        .font-special {
            font-family: 'Special Elite', cursive;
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
                        class="text-gray-300 hover:text-[#c1bda4] transition-colors duration-300">Achievements</a></li>
                <li><a href="{{ route('user_view.product') }}"
                        class="text-[#c1bda4] relative after:content-[''] after:absolute after:-bottom-1 after:left-0 after:w-full after:h-0.5 after:bg-[#c1bda4] transition-all duration-300">Products</a>
                </li>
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
            <img src="https://images.unsplash.com/photo-1550751827-4bd374c3f58b?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80"
                alt="FTMK Product Showcase" class="w-full h-full object-cover opacity-50">
            <!-- Modern Gradient Overlay -->
            <div class="absolute inset-0 bg-gradient-to-t from-gray-900 via-gray-900/40 to-transparent"></div>
            <div class="absolute inset-0 bg-gradient-to-r from-gray-900/80 via-transparent to-gray-900/80"></div>
        </div>

        <!-- Content -->
        <div class="relative z-10 text-center px-6 max-w-[1600px] mx-auto fade-in-section">
            <div
                class="inline-flex items-center px-4 py-2 rounded-full bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 text-sm font-medium mb-8 backdrop-blur-sm">
                <span class="w-2 h-2 rounded-full bg-emerald-500 mr-2 animate-pulse"></span>
                FTMK Innovation Hub
            </div>

            <h1 class="text-5xl md:text-7xl font-bold text-white mb-8 tracking-tight leading-tight">
                FTMK <span
                    class="text-transparent bg-clip-text bg-gradient-to-r from-emerald-400 to-cyan-400">Products</span>
                Gallery
            </h1>

            <p class="text-lg md:text-xl text-gray-300 mb-12 leading-relaxed max-w-3xl mx-auto font-light">
                Explore the innovative final year projects, cutting-edge research, and real-world solutions developed by
                our talented community.
            </p>

            <div class="flex flex-col sm:flex-row gap-5 justify-center items-center">
                <a href="#products-section"
                    class="group relative px-8 py-4 bg-white text-gray-900 rounded-full font-semibold transition-all duration-300 shadow-[0_0_20px_rgba(255,255,255,0.2)] hover:shadow-[0_0_30px_rgba(255,255,255,0.4)] hover:-translate-y-1">
                    Browse Collection
                    <span
                        class="absolute inset-0 rounded-full border-2 border-white opacity-0 group-hover:opacity-100 group-hover:scale-105 transition-all duration-300"></span>
                </a>
            </div>
        </div>
    </section>

    <!-- Search and Filter Section -->
    <section id="products-section" class="w-full bg-gray-800 py-8 px-4 md:px-8">
        <div class="max-w-[1600px] mx-auto fade-in-section">
            <!-- Search Bar Centered -->
            <div class="mb-8">
                <div class="relative w-full md:w-2/3 mx-auto">
                    <input type="text" id="search-input"
                        placeholder="Search products by title, description, student or supervisor..."
                        onkeyup="searchProducts()"
                        class="w-full bg-gray-800 text-white border border-gray-700 rounded-full py-4 px-8 pl-14 text-lg focus:outline-none focus:ring-2 focus:ring-[#c1bda4] shadow-lg transition-all">
                    <svg class="w-6 h-6 text-gray-400 absolute left-5 top-4" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                </div>
            </div>

            <!-- Total and Sort Row -->
            <div class="flex flex-col md:flex-row justify-between items-end mb-10 space-y-4 md:space-y-0 px-4">
                <!-- Total Count -->
                <div class="text-4xl font-bold text-gray-300">
                    Total Products: <span id="count" class="text-[#c1bda4] ml-1">{{ count($products) }}</span>
                </div>

                <!-- Sort By -->
                <div class="flex items-center space-x-3">
                    <span class="text-gray-300">Sort by:</span>
                    <select id="year-sort" onchange="sortProducts()"
                        class="px-4 py-2 bg-gray-700 text-white rounded-lg focus:ring-2 focus:ring-[#c1bda4] focus:outline-none">
                        <option value="newest">Newest First</option>
                        <option value="oldest">Oldest First</option>
                        <option value="year2026plus">2026 & Above</option>
                    </select>
                </div>
            </div>

            <!-- Filter Options -->
            <div class="flex flex-col md:flex-row justify-between items-center mb-8 space-y-4 md:space-y-0">
                <!-- Category Filter -->
                <div class="flex flex-wrap gap-3">
                    <button onclick="filterProducts('all')"
                        class="category-filter px-4 py-2 rounded-full bg-[#c1bda4] text-gray-900 font-semibold transition hover:bg-[#b3ac8e]">
                        All Products
                    </button>
                    <button onclick="filterProducts('fyp')" class="hidden"></button> <!-- Legacy Hidden -->
                    <button onclick="filterProducts('pd')"
                        class="category-filter px-4 py-2 rounded-full bg-gray-700 text-white font-semibold transition hover:bg-gray-600">
                        Projek Diploma (PD)
                    </button>
                    <button onclick="filterProducts('psm')"
                        class="category-filter px-4 py-2 rounded-full bg-gray-700 text-white font-semibold transition hover:bg-gray-600">
                        Projek Sarjana Muda (PSM)
                    </button>
                    <button onclick="filterProducts('research')"
                        class="category-filter px-4 py-2 rounded-full bg-gray-700 text-white font-semibold transition hover:bg-gray-600">
                        Research Projects
                    </button>
                    <button onclick="filterProducts('subject')"
                        class="category-filter px-4 py-2 rounded-full bg-gray-700 text-white font-semibold transition hover:bg-gray-600">
                        Subject Products
                    </button>
                    <button onclick="filterProducts('workshop1')"
                        class="category-filter px-4 py-2 rounded-full bg-gray-700 text-white font-semibold transition hover:bg-gray-600">
                        Workshop I
                    </button>
                    <button onclick="filterProducts('workshop2')"
                        class="category-filter px-4 py-2 rounded-full bg-gray-700 text-white font-semibold transition hover:bg-gray-600">
                        Workshop II
                    </button>
                </div>

                <!-- Secondary Filters Row (Hidden by default, shown via JS) -->
                <div id="secondary-filters"
                    class="w-full hidden flex-wrap gap-4 mt-6 p-4 bg-gray-700/50 rounded-lg border border-gray-600">
                    <div class="flex items-center space-x-2">
                        <svg class="w-5 h-5 text-[#c1bda4]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
                        </svg>
                        <span class="text-white font-semibold flex-shrink-0">Refine Results:</span>
                    </div>

                    <!-- Grant Filter Dropdown -->
                    <div id="grant-filter-container" class="hidden">
                        <select id="grant-select" onchange="filterGrant(this.value)"
                            class="bg-gray-800 text-white border border-gray-600 text-sm rounded-lg focus:ring-[#c1bda4] focus:border-[#c1bda4] block w-full p-2.5">
                            <option value="all">All Grant Status</option>
                            <option value="Grant">Under Grant</option>
                            <option value="No Grant">No Grant</option>
                        </select>
                    </div>

                    <!-- Department Filter Dropdown -->
                    <div id="department-filter-container" class="hidden">
                        <select id="department-select" onchange="filterDepartment(this.value)"
                            class="bg-gray-800 text-white border border-gray-600 text-sm rounded-lg focus:ring-[#c1bda4] focus:border-[#c1bda4] block w-full p-2.5 min-w-[200px]">
                            <option value="all">All Departments</option>
                            <!-- Options injected via JS -->
                        </select>
                    </div>

                    <!-- Course Filter Dropdown -->
                    <div id="course-filter-container" class="hidden">
                        <select id="course-select" onchange="filterCourse(this.value)"
                            class="bg-gray-800 text-white border border-gray-600 text-sm rounded-lg focus:ring-[#c1bda4] focus:border-[#c1bda4] block w-full p-2.5 min-w-[200px]">
                            <option value="all">All Courses</option>
                            <!-- Options injected via JS -->
                        </select>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Products Grid -->
    <section class="w-full bg-gray-900 py-12 px-4 md:px-8">
        <div class="max-w-[1600px] mx-auto">
            <!-- Products will be loaded here -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8" id="products-container">
                <!-- Products will be loaded by JavaScript -->
            </div>

            <!-- Pagination Controls -->
            <div id="pagination-container" class="mt-12 flex justify-center items-center space-x-2 hidden">
                <!-- Pagination will be injected here -->
            </div>

            <!-- No Results Message -->
            <div id="no-results" class="text-center py-12 hidden">
                <div class="text-gray-400 text-xl mb-4">Product not found</div>
                <p class="text-gray-500">Try a different search term or filter</p>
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

    <!-- JavaScript -->
    <script>
        // Products Data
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

        // Raw Data from Controller
        const rawProducts = @json($products);
        // Synced Categories from DB
        const dbProductCats = @json($productCategories ?? []);
        const dbCourses = @json($courseCategories ?? []);
        const dbDepartments = @json($departmentCategories ?? []);

        // Map DB data to View structure
        const products = rawProducts.map(p => {
            // Determine type based on category (simple heuristic)
            // Determine type based on category
            let type = 'psm'; // Default to PSM for 'fyp' legacy
            const cat = p.category ? p.category.toLowerCase() : '';

            if (cat.includes('research') || cat.includes('award')) type = 'research';
            else if (cat.includes('lecturer') || cat.includes('teach') || cat.includes('subject')) type = 'subject';
            else if (cat.includes('lecturer') || cat.includes('teach') || cat.includes('subject')) type = 'subject';
            else if (cat.includes('workshop i') || cat.includes('workshop i/ii') || cat.includes('workshop 1')) type = 'workshop1';
            else if (cat.includes('workshop ii') || cat.includes('workshop ii/ii') || cat.includes('workshop 2')) type = 'workshop2';
            else if (cat.includes('workshop')) type = 'workshop1';
            else if (cat.includes('pd') || cat.includes('diploma')) type = 'pd';
            else if (cat.includes('psm') || cat.includes('degree') || cat.includes('sarjana')) type = 'psm';
            else if (cat.includes('fyp') || cat.includes('student') || cat.includes('final')) type = 'psm'; // Map legacy FYP to PSM
            else type = 'psm';

            return {
                id: p.id,
                type: type,
                name: p.title,
                thumbnail: getImageUrl(p.image),
                date: p.date,
                year: new Date(p.date || Date.now()).getFullYear(),
                supervisor: p.supervisor || '',
                researcher: p.researcher || '',
                lecturer: p.researcher || '',
                student: (p.researcher || '') + ' ' + (p.researcher_initials || ''),
                description: p.description,
                fullDescription: p.full_description,
                technologies: p.technologies || [],
                category: p.category,
                grant_type: p.grant_type,
                department: p.department,
                course: p.course || '', // New Course Field
                status: p.status,
                contributors: p.contributors || '',
                link: p.url,
                demoLink: p.demo_link ? getImageUrl(p.demo_link) : null
            };
        });

        // DOM Elements
        const productsContainer = document.getElementById('products-container');

        const countSpan = document.getElementById('count');
        const noResultsDiv = document.getElementById('no-results');
        const searchInput = document.getElementById('search-input');
        const yearSort = document.getElementById('year-sort');
        const paginationContainer = document.getElementById('pagination-container');

        // Current filter state
        let currentFilter = 'all';
        let currentCourseFilter = 'all';
        let currentGrantFilter = 'all';
        let currentDepartmentFilter = 'all';
        let currentSearch = '';
        let currentSort = 'newest';

        // Pagination state
        let currentPage = 1;
        const itemsPerPage = 9;
        let filteredProductsCache = [];

        // DOM
        const courseFilterContainer = document.getElementById('course-filter-container');

        // Initialize products
        function initProducts() {
            renderProducts();
        }

        // Render products based on filter and search
        function renderProducts() {
            let filteredProducts = [...products];

            // Apply category filter
            if (currentFilter !== 'all') {
                // Special Case: Workshop II should include both workshop2 AND psm items (matching staff view)
                if (currentFilter === 'workshop2') {
                    filteredProducts = filteredProducts.filter(product =>
                        product.type === 'workshop2' || product.type === 'psm'
                    );
                } else {
                    filteredProducts = filteredProducts.filter(product => product.type === currentFilter);
                }
            }

            // Apply Grant Filter (Only if active and category is research)
            if (currentFilter === 'research' && currentGrantFilter !== 'all') {
                if (currentGrantFilter === 'Grant' && filteredProducts.grant_type !== 'Grant') {
                    // Wait, I need a proper filter closure here
                }
                filteredProducts = filteredProducts.filter(p => {
                    if (currentGrantFilter === 'Grant') return p.grant_type === 'Grant';
                    if (currentGrantFilter === 'No Grant') return p.grant_type === 'No Grant';
                    return true;
                });
            }

            // Apply Department Filter (Only if active and category is research)
            if (currentFilter === 'research' && currentDepartmentFilter !== 'all') {
                filteredProducts = filteredProducts.filter(p => p.department === currentDepartmentFilter);
            }

            // Apply Course Filter (Only if active for PD, PSM, or Workshop II)
            if (currentCourseFilter !== 'all' && (currentFilter === 'pd' || currentFilter === 'psm' || currentFilter === 'workshop2')) {
                filteredProducts = filteredProducts.filter(product => product.course === currentCourseFilter);
            }

            // Apply search
            if (currentSearch) {
                const searchTerm = currentSearch.toLowerCase();
                filteredProducts = filteredProducts.filter(product =>
                    product.name.toLowerCase().includes(searchTerm) ||
                    (product.description && product.description.toLowerCase().includes(searchTerm)) ||
                    (product.supervisor && product.supervisor.toLowerCase().includes(searchTerm)) ||
                    (product.student && product.student.toLowerCase().includes(searchTerm)) ||
                    (product.researcher && product.researcher.toLowerCase().includes(searchTerm)) ||
                    (product.lecturer && product.lecturer.toLowerCase().includes(searchTerm)) ||
                    (product.contributors && product.contributors.toLowerCase().includes(searchTerm))
                );
            }

            // Apply sort
            filteredProducts.sort((a, b) => {
                if (currentSort === 'newest') {
                    return b.year - a.year || new Date(b.date) - new Date(a.date);
                } else if (currentSort === 'oldest') {
                    return a.year - b.year || new Date(a.date) - new Date(b.date);
                } else if (currentSort === 'course_asc') {
                    return (a.course || '').localeCompare(b.course || '');
                } else if (currentSort === 'course_desc') {
                    return (b.course || '').localeCompare(a.course || '');
                } else if (currentSort === 'year2026plus') {
                    if (a.year >= 2026 && b.year < 2026) return -1;
                    if (b.year >= 2026 && a.year < 2026) return 1;
                    return b.year - a.year;
                } else if (currentSort.startsWith('year')) {
                    const year = parseInt(currentSort.replace('year', ''));
                    if (a.year === year && b.year !== year) return -1;
                    if (b.year === year && a.year !== year) return 1;
                    return b.year - a.year;
                }
                return 0;
            });

            // Store filtered results for pagination
            filteredProductsCache = filteredProducts;

            // Update count
            countSpan.textContent = filteredProducts.length;

            // Show/hide no results message
            if (filteredProducts.length === 0) {
                noResultsDiv.classList.remove('hidden');
                productsContainer.innerHTML = '';
                paginationContainer.classList.add('hidden');
            } else {
                noResultsDiv.classList.add('hidden');

                // Calculate pagination
                const startIndex = (currentPage - 1) * itemsPerPage;
                const endIndex = startIndex + itemsPerPage;
                const paginatedItems = filteredProducts.slice(startIndex, endIndex);

                displayProducts(paginatedItems);
                renderPagination(filteredProducts.length);
            }
        }

        // Render Pagination Controls
        function renderPagination(totalItems) {
            paginationContainer.innerHTML = '';
            const totalPages = Math.ceil(totalItems / itemsPerPage);

            if (totalPages <= 1) {
                paginationContainer.classList.add('hidden');
                return;
            }
            paginationContainer.classList.remove('hidden');

            // Previous Button
            const prevBtn = document.createElement('button');
            prevBtn.innerHTML = `<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>`;
            prevBtn.className = `w-10 h-10 flex items-center justify-center rounded-full border border-gray-700 transition-colors ${currentPage === 1 ? 'text-gray-600 cursor-not-allowed' : 'text-gray-400 hover:bg-gray-800 hover:text-white'}`;
            prevBtn.disabled = currentPage === 1;
            prevBtn.onclick = () => changePage(currentPage - 1);
            paginationContainer.appendChild(prevBtn);

            // Page Numbers
            for (let i = 1; i <= totalPages; i++) {
                const pageBtn = document.createElement('button');
                pageBtn.textContent = i;
                if (i === currentPage) {
                    pageBtn.className = 'w-10 h-10 flex items-center justify-center rounded-full bg-[#c1bda4] text-gray-900 font-bold shadow-lg';
                } else {
                    pageBtn.className = 'w-10 h-10 flex items-center justify-center rounded-full text-gray-400 hover:bg-gray-800 hover:text-white transition-colors';
                }
                pageBtn.onclick = () => changePage(i);
                paginationContainer.appendChild(pageBtn);
            }

            // Next Button
            const nextBtn = document.createElement('button');
            nextBtn.innerHTML = `<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>`;
            nextBtn.className = `w-10 h-10 flex items-center justify-center rounded-full border border-gray-700 transition-colors ${currentPage === totalPages ? 'text-gray-600 cursor-not-allowed' : 'text-gray-400 hover:bg-gray-800 hover:text-white'}`;
            nextBtn.disabled = currentPage === totalPages;
            nextBtn.onclick = () => changePage(currentPage + 1);
            paginationContainer.appendChild(nextBtn);
        }

        // Change page
        function changePage(page) {
            const totalPages = Math.ceil(filteredProductsCache.length / itemsPerPage);
            if (page < 1 || page > totalPages) return;

            currentPage = page;

            // Re-render current page slice without re-filtering
            const startIndex = (currentPage - 1) * itemsPerPage;
            const endIndex = startIndex + itemsPerPage;
            const paginatedItems = filteredProductsCache.slice(startIndex, endIndex);

            displayProducts(paginatedItems);
            renderPagination(filteredProductsCache.length);

            // Scroll to top of list
            document.getElementById('products-section').scrollIntoView({ behavior: 'smooth' });
        }

        // Display products in grid
        function displayProducts(productsToDisplay) {
            productsContainer.innerHTML = '';

            productsToDisplay.forEach((product, index) => {
                const productCard = createProductCard(product);

                // Add staggered animation classes
                productCard.classList.add('stagger-item');
                productCard.style.animationDelay = `${index * 0.1}s`;

                productsContainer.appendChild(productCard);

                // Trigger animation
                setTimeout(() => {
                    productCard.classList.add('loaded');
                }, 50);
            });
        }

        // Create product card
        function createProductCard(product) {
            const card = document.createElement('div');
            card.className = 'bg-gray-800 rounded-xl overflow-hidden shadow-lg hover:shadow-xl transition-all duration-300 group hover-glow';

            // Determine badge color based on type
            let badgeColor = '';
            let badgeText = '';

            switch (product.type) {
                case 'pd':
                    badgeColor = 'bg-blue-900 text-blue-200';
                    badgeText = 'Projek Diploma (PD)';
                    break;
                case 'psm':
                    badgeColor = 'bg-indigo-900 text-indigo-200';
                    badgeText = 'Projek Sarjana Muda (PSM)';
                    break;
                case 'research':
                    badgeColor = 'bg-green-900 text-green-200';
                    badgeText = 'Research Project';
                    break;
                case 'subject':
                case 'lecturer': // Fallback
                    badgeColor = 'bg-purple-900 text-purple-200';
                    badgeText = 'Subject Product';
                    break;
                case 'workshop':
                case 'workshop1': // Fallback or specific
                    badgeColor = 'bg-orange-900 text-orange-200';
                    badgeText = 'Workshop I';
                    break;
                case 'workshop2':
                    badgeColor = 'bg-red-900 text-red-200'; // Different color for distinction
                    badgeText = 'Workshop II';
                    break;
            }

            card.innerHTML = `
                <div class="h-48 overflow-hidden">
                    <a href="${product.link}" class="block w-full h-full">
                        <img src="${product.thumbnail}" alt="${product.name}" 
                             class="w-full h-full object-cover transform transition-transform duration-500 group-hover:scale-110">
                    </a>
                </div>
                <div class="p-6">
                    <div class="flex justify-between items-center mb-3">
                        <span class="${badgeColor} text-xs font-semibold px-3 py-1 rounded-full">
                            ${badgeText}
                        </span>
                        <span class="text-gray-400 text-sm">${product.date}</span>
                    </div>
                    <a href="${product.link}" class="block">
                        <h3 class="text-xl font-bold text-white mb-3 group-hover:text-[#c1bda4] transition-colors duration-300">
                            ${product.name}
                        </h3>
                    </a>
                    <div class="text-gray-300 text-sm mb-4 line-clamp-2 text-justify">
                        ${product.description}
                    </div>
                    <div class="flex items-center justify-between mt-4">
                        <div class="flex items-center">
                            <svg class="w-4 h-4 text-gray-400 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <span class="text-gray-400 text-sm">${product.year}</span>
                        </div>
                        <div class="flex space-x-2">
                            ${product.demoLink ? `
                             <button onclick="openVideoModal('${product.demoLink}')" class="px-3 py-1 text-sm bg-blue-600 text-white rounded hover:bg-blue-700 transition flex items-center">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                     <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"></path>
                                     <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                Demo
                             </button>
                            ` : ''}
                             <a href="${product.link}" class="px-3 py-1 text-sm bg-gray-700 text-white rounded hover:bg-gray-600 transition">
                                 View Details
                             </a>
                        </div>
                    </div>
                </div>
            `;

            return card;
        }

        // Filter products by category
        function filterProducts(category) {
            currentFilter = category;
            currentPage = 1; // Reset page on filter change

            // Update UI Buttons
            document.querySelectorAll('.category-filter').forEach(btn => {
                btn.classList.remove('bg-[#c1bda4]', 'text-gray-900');
                btn.classList.add('bg-gray-700', 'text-white');
            });

            // Highlight clicked button
            document.querySelectorAll('.category-filter').forEach(btn => {
                if (btn.getAttribute('onclick') && btn.getAttribute('onclick').includes(`'${category}'`)) {
                    btn.classList.remove('bg-gray-700', 'text-white');
                    btn.classList.add('bg-[#c1bda4]', 'text-gray-900');
                }
            });

            // Toggle Secondary Filters visibility
            const secondaryFilters = document.getElementById('secondary-filters');
            const grantContainer = document.getElementById('grant-filter-container');
            const departmentContainer = document.getElementById('department-filter-container');
            const courseContainer = document.getElementById('course-filter-container');

            // Reset Selects
            document.getElementById('grant-select').value = 'all';
            document.getElementById('department-select').value = 'all';
            document.getElementById('course-select').value = 'all';
            currentGrantFilter = 'all';
            currentDepartmentFilter = 'all';
            currentCourseFilter = 'all';

            // Hide all sub-filters initially
            secondaryFilters.classList.add('hidden');
            secondaryFilters.classList.remove('flex');
            grantContainer.classList.add('hidden');
            departmentContainer.classList.add('hidden');
            courseContainer.classList.add('hidden');

            let showSecondary = false;

            if (category === 'research') {
                showSecondary = true;
                grantContainer.classList.remove('hidden');
                departmentContainer.classList.remove('hidden');
                renderDepartmentFilter();
            } else if (category === 'psm' || category === 'workshop2') {
                showSecondary = true;
                courseContainer.classList.remove('hidden');
                renderCourseFilter(category);
            }

            if (showSecondary) {
                secondaryFilters.classList.remove('hidden');
                secondaryFilters.classList.add('flex');
            }

            renderProducts();
        }

        // Filter Grant
        function filterGrant(status) {
            currentGrantFilter = status;
            renderProducts();
        }

        // Department Filter Logic
        function renderDepartmentFilter() {
            const select = document.getElementById('department-select');
            // Keep first option (All), remove others
            while (select.options.length > 1) {
                select.remove(1);
            }

            // Get unique departments for Research category
            const resProducts = products.filter(p => p.type === 'research');
            let existingDepts = resProducts.map(p => p.department).filter(d => d && typeof d === 'string');

            // Standard List (Synced from DB)
            const standardDepts = dbDepartments.length > 0 ? dbDepartments : [
                'Cloud Computing and Application',
                'Computer Networking',
                'Database Management',
                'Game Technology',
                'Interactive Media',
                'Software Development'
            ];

            // Merge and Unique (Prioritize DB list order if possible, but Set messes order)
            // But dbDepartments should already be sorted from Controller? 
            // Actually Controller sorted them custom. Arrays passed to JS are sorted.
            // So we should just use dbDepartments if available.

            let depts = [];
            if (dbDepartments.length > 0) {
                depts = dbDepartments;
            } else {
                depts = [...new Set([...existingDepts, ...standardDepts])].sort();
            }

            depts.forEach(dept => {
                const option = document.createElement('option');
                option.value = dept;
                option.textContent = dept;
                select.appendChild(option);
            });
        }

        function filterDepartment(dept) {
            currentDepartmentFilter = dept;
            renderProducts();
        }

        function renderCourseFilter(type) {
            const select = document.getElementById('course-select');
            // Keep first option (All), remove others
            while (select.options.length > 1) {
                select.remove(1);
            }

            // Get unique courses for this type
            // Special: Workshop II should include courses from both workshop2 AND psm items
            let typeProducts;
            if (type === 'workshop2') {
                typeProducts = products.filter(p => p.type === 'workshop2' || p.type === 'psm');
            } else {
                typeProducts = products.filter(p => p.type === type);
            }
            let existingCourses = typeProducts.map(p => p.course).filter(c => c && typeof c === 'string');

            // Standard List (Synced from DB)
            const standardCourses = dbCourses.length > 0 ? dbCourses : ['BITS', 'BITD', 'BITC', 'BITM', 'BITA', 'BITE']; // Removed DCS

            let courses = [];
            if (dbCourses.length > 0) {
                courses = dbCourses;
            } else {
                courses = [...new Set([...existingCourses, ...standardCourses])].sort();
            }

            courses.forEach(course => {
                const option = document.createElement('option');
                option.value = course;
                option.textContent = course;
                select.appendChild(option);
            });
        }

        function filterCourse(course) {
            currentCourseFilter = course;
            renderProducts();
        }

        // Search products
        function searchProducts() {
            currentSearch = searchInput.value.trim();
            currentPage = 1; // Reset page on search
            renderProducts();
        }

        // Sort products
        function sortProducts() {
            currentSort = yearSort.value;
            currentPage = 1; // Reset page on sort
            renderProducts();
        }

        // Add Enter key support for search
        searchInput.addEventListener('keypress', function (e) {
            if (e.key === 'Enter') {
                searchProducts();
            }
        });

        // Initialize when DOM is loaded
        document.addEventListener('DOMContentLoaded', () => {
            initProducts();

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
        });
    </script>
    <!-- Video Modal -->
    <div id="videoModal" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="modal-title" role="dialog"
        aria-modal="true">
        <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
            <div class="fixed inset-0 transition-opacity bg-gray-500 bg-opacity-75" aria-hidden="true"
                onclick="closeVideoModal()"></div>
            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
            <div
                class="inline-block overflow-hidden text-left align-bottom transition-all transform bg-white rounded-lg shadow-xl sm:my-8 sm:align-middle sm:max-w-4xl sm:w-full">
                <div class="relative bg-black rounded-lg">
                    <button type="button"
                        class="absolute top-4 right-4 text-white hover:text-gray-300 focus:outline-none z-10"
                        onclick="closeVideoModal()">
                        <span class="sr-only">Close</span>
                        <svg class="w-8 h-8 drop-shadow-lg" xmlns="http://www.w3.org/2000/svg" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                    <div class="aspect-w-16 aspect-h-9">
                        <video id="videoPlayer" class="w-full h-full rounded-lg" controls>
                            <source src="" type="video/mp4">
                            Your browser does not support the video tag.
                        </video>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function openVideoModal(videoUrl) {
            const modal = document.getElementById('videoModal');
            const videoPlayer = document.getElementById('videoPlayer');
            if (videoUrl && videoUrl !== '' && videoUrl !== baseUrl) {
                videoPlayer.src = videoUrl;
                modal.classList.remove('hidden');
                videoPlayer.load();
                videoPlayer.play().catch(e => console.log("Play failed:", e));
            } else {
                alert("No demo video available.");
            }
        }

        function closeVideoModal() {
            const modal = document.getElementById('videoModal');
            const videoPlayer = document.getElementById('videoPlayer');
            videoPlayer.pause();
            videoPlayer.src = '';
            modal.classList.add('hidden');
        }

        // Close modal on escape key
        document.addEventListener('keydown', function (event) {
            if (event.key === "Escape") {
                closeVideoModal();
            }
        });
    </script>
    @include('partials.fade_animation')
</body>

</html>