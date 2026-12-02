<!DOCTYPE html>
<html lang="en" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <title>FTMK Products Gallery (Staff)</title>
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
            animation: fadeIn 0.4s ease-out forwards;
        }

        /* Tag Input Styles */
        .tag-container {
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem;
            padding: 0.5rem;
            min-height: 2.5rem;
            background-color: #f9fafb;
            border: 1px solid #d1d5db;
            border-radius: 0.5rem;
            transition: all 0.2s;
        }

        .tag-container:focus-within {
            border-color: #3b82f6;
            ring: 2px;
            ring-color: #bfdbfe;
        }

        .tag-pill {
            display: inline-flex;
            align-items: center;
            background-color: #c1bda4;
            color: #111827;
            padding: 0.25rem 0.75rem;
            border-radius: 9999px;
            font-size: 0.875rem;
            font-weight: 600;
        }

        .tag-pill .remove-tag {
            margin-left: 0.5rem;
            cursor: pointer;
            color: #4b5563;
        }

        .tag-pill .remove-tag:hover {
            color: #ef4444;
        }

        .tag-input {
            border: none !important;
            outline: none !important;
            background: transparent !important;
            padding: 0 !important;
            flex-grow: 1;
            min-width: 120px;
            font-size: 0.875rem;
        }
    </style>
</head>

<body class="min-h-screen bg-gray-900 text-white">

    <!-- Success/Error Messages -->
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

    <!-- Hero Section (Identical to User View) -->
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
                FTMK Innovation Hub (Staff Mode)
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
                    class="text-transparent bg-clip-text bg-gradient-to-r from-emerald-400 to-cyan-400">Products</span>
                Gallery
            </h1>

            <p class="text-lg md:text-xl text-gray-300 mb-12 leading-relaxed max-w-3xl mx-auto font-light">
                Add, edit, and curate the student and faculty projects displayed to the public.
            </p>

            <div class="flex flex-col sm:flex-row gap-5 justify-center items-center">
                <button
                    onclick="document.getElementById('add-product-modal').style.display='flex'; toggleCategoryFields('add', 'Projek Diploma (PD)')"
                    class="group relative px-8 py-4 bg-white text-gray-900 rounded-full font-semibold transition-all duration-300 shadow-[0_0_20px_rgba(255,255,255,0.2)] hover:shadow-[0_0_30px_rgba(255,255,255,0.4)] hover:-translate-y-1">
                    + Add New Product
                    <span
                        class="absolute inset-0 rounded-full border-2 border-white opacity-0 group-hover:opacity-100 group-hover:scale-105 transition-all duration-300"></span>
                </button>
            </div>
        </div>
    </section>

    <!-- Search and Filter Section -->
    <section id="products-section" class="w-full bg-gray-800 py-8 px-4 md:px-8">
        <div class="max-w-[1600px] mx-auto fade-in-section">
            <!-- Success Message -->
            @if(session('success'))
                <div
                    class="mb-8 p-4 bg-green-500/10 border border-green-500 text-green-500 rounded-lg text-center animate-pulse">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Search Bar and Sort -->
            <!-- Search Bar Centered -->
            <div class="mb-8">
                <div class="relative w-full md:w-2/3 mx-auto">
                    <input type="text" id="search-input"
                        placeholder="Search products by title, description, student or supervisor..."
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
                <div class="text-4xl font-bold text-gray-300">
                    My Products: <span id="product-count" class="text-[#c1bda4] ml-1">{{ $products->count() }}</span>
                </div>

                <!-- Sort By -->
                <div class="flex items-center space-x-3">
                    <span class="text-gray-300">Sort by:</span>
                    <select id="year-sort" onchange="sortProducts()"
                        class="px-4 py-2 bg-gray-800 text-white rounded-lg border border-gray-700 focus:ring-2 focus:ring-[#c1bda4] focus:outline-none">
                        <option value="newest">Newest First</option>
                        <option value="oldest">Oldest First</option>
                        <option value="year2026plus">2026 & Above</option>
                    </select>
                </div>
            </div>

            <!-- Filter Options -->
            <div class="flex flex-col md:flex-row justify-between items-center mb-8 space-y-4 md:space-y-0">
                <div class="flex flex-wrap gap-3" id="category-filters">
                    <button onclick="filterProducts('all')"
                        class="category-filter px-4 py-2 rounded-full bg-[#c1bda4] text-gray-900 font-semibold transition hover:bg-[#b3ac8e]"
                        data-category="all">All Products</button>

                    <!-- Main Core Categories (Hardcoded Order) -->
                    <button onclick="filterProducts('Projek Diploma (PD)')"
                        class="category-filter px-4 py-2 rounded-full bg-gray-700 text-white border border-gray-600 font-semibold transition hover:bg-gray-600"
                        data-category="Projek Diploma (PD)">Projek Diploma (PD)</button>
                    <button onclick="filterProducts('Projek Sarjana Muda (PSM)')"
                        class="category-filter px-4 py-2 rounded-full bg-gray-700 text-white border border-gray-600 font-semibold transition hover:bg-gray-600"
                        data-category="Projek Sarjana Muda (PSM)">Projek Sarjana Muda (PSM)</button>

                    <button onclick="filterProducts('Research')"
                        class="category-filter px-4 py-2 rounded-full bg-gray-700 text-white border border-gray-600 font-semibold transition hover:bg-gray-600"
                        data-category="Research">Research Projects</button>
                    <button onclick="filterProducts('Subject Product')"
                        class="category-filter px-4 py-2 rounded-full bg-gray-700 text-white border border-gray-600 font-semibold transition hover:bg-gray-600"
                        data-category="Subject Product">Subject Product</button>
                    <button onclick="filterProducts('Workshop I')"
                        class="category-filter px-4 py-2 rounded-full bg-gray-700 text-white border border-gray-600 font-semibold transition hover:bg-gray-600"
                        data-category="Workshop I">Workshop I</button>
                    <button onclick="filterProducts('Workshop II')"
                        class="category-filter px-4 py-2 rounded-full bg-gray-700 text-white border border-gray-600 font-semibold transition hover:bg-gray-600"
                        data-category="Workshop II">Workshop II</button>

                    <!-- Dynamic Additional Categories -->
                    @foreach($productCategories as $cat)
                        <!-- Avoid duplicating standard ones if they exist in DB -->
                        @if(!in_array($cat, ['Final Year Project', 'Research', 'Subject Product', 'Subject Product', 'Workshop I', 'Workshop II', 'Workshop I/II', 'Workshop II/II', 'Projek Diploma (PD)', 'Projek Sarjana Muda (PSM)']))
                            <button onclick="filterProducts('{{ $cat }}')"
                                class="category-filter px-4 py-2 rounded-full bg-gray-700 text-white border border-gray-600 font-semibold transition hover:bg-gray-600"
                                data-category="{{ $cat }}">{{ $cat }}</button>
                        @endif
                    @endforeach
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
            <!-- Products Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8" id="products-container">
                <!-- Products will be loaded by JavaScript -->
            </div>

            <!-- Pagination Controls (Slide Buttons) -->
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

    <!-- Add Product Modal -->
    <div id="add-product-modal" class="modal">
        <div class="modal-content text-gray-800 max-w-2xl bg-white/95 backdrop-blur shadow-2xl border border-gray-200">
            <span class="close-btn hover:text-red-500 transition"
                onclick="document.getElementById('add-product-modal').style.display='none'">&times;</span>
            <h2 class="text-2xl font-bold mb-6 text-gray-900 border-b pb-2">Add New Product</h2>
            <form action="{{ route('staff.store_product') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="grid grid-cols-2 gap-6">
                    <div class="mb-4">
                        <label class="block text-base font-bold mb-2 text-gray-700">Product Title</label>
                        <input type="text" name="title"
                            class="w-full bg-gray-50 border border-gray-300 p-2.5 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                            required>
                    </div>
                    <div class="mb-4">
                        <label class="block text-base font-bold mb-2 text-gray-700">Category</label>
                        <select name="category" onchange="toggleCategoryFields('add', this.value)"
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
                        <label class="block text-base font-bold mb-2 text-gray-700">Date</label>
                        <input type="date" name="date"
                            class="w-full bg-gray-100 border border-gray-300 p-2.5 rounded-lg focus:ring-2 focus:ring-blue-500 cursor-not-allowed"
                            value="{{ date('Y-m-d') }}" readonly required>
                    </div>
                    <div class="mb-4">
                        <label class="block text-base font-bold mb-2 text-gray-700">Thumbnail Image</label>
                        <input type="file" name="image"
                            class="w-full bg-gray-50 border border-gray-300 p-2.5 rounded-lg text-sm" accept="image/*"
                            required>
                    </div>
                    <div class="mb-4">
                        <label class="block text-base font-bold mb-2 text-gray-700">Demo Video (Optional)</label>
                        <input type="file" name="demo_link" onchange="validateVideo(this)"
                            class="w-full bg-gray-50 border border-gray-300 p-2.5 rounded-lg text-sm" accept="video/*">
                        <p class="text-xs text-gray-500 mt-1">Max size: 50MB. Max duration: 1 minute.</p>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="block text-base font-bold mb-2 text-gray-700">Short Description</label>
                    <textarea name="description"
                        class="w-full bg-gray-50 border border-gray-300 p-2.5 rounded-lg focus:ring-2 focus:ring-blue-500"
                        rows="2" required></textarea>
                </div>
                <div class="mb-4">
                    <label class="block text-base font-bold mb-2 text-gray-700">Full Description</label>
                    <textarea name="full_description"
                        class="w-full bg-gray-50 border border-gray-300 p-2.5 rounded-lg focus:ring-2 focus:ring-blue-500"
                        rows="3" required></textarea>
                </div>

                <!-- DYNAMIC FIELDS FOR ADD -->

                <!-- Course -->
                <div id="add_course_div" class="mb-4">
                    <label class="block text-base font-bold mb-1 text-gray-700">Course</label>
                    <select name="course" id="add_course_select"
                        class="w-full bg-gray-50 border border-gray-300 p-2.5 rounded-lg focus:ring-2 focus:ring-blue-500">
                        <option value="">Select Course</option>
                        @if(isset($courseCategories))
                            @foreach($courseCategories as $course)
                                <option value="{{ $course }}">{{ $course }}</option>
                            @endforeach
                        @endif
                    </select>
                    <!-- Static Input for PD -->
                    <input type="text" id="add_course_static" value="DCS" readonly disabled
                        class="hidden w-full bg-gray-100 border border-gray-300 p-2.5 rounded-lg text-gray-500 cursor-not-allowed">
                </div>

                <!-- Researcher/Student/Leader -->
                <div class="mb-4">
                    <label class="block text-base font-bold mb-2 text-gray-700" id="add_researcher_label">Student
                        Name</label>
                    <input type="text" name="researcher"
                        class="w-full bg-gray-50 border border-gray-300 p-2.5 rounded-lg focus:ring-2 focus:ring-blue-500"
                        required>
                </div>

                <div class="mb-4" id="add_matrix_div">
                    <label class="block text-base font-bold mb-2 text-gray-700">No. Matrik</label>
                    <input type="text" name="matrix_number"
                        class="w-full bg-gray-50 border border-gray-300 p-2.5 rounded-lg">
                </div>

                <div class="mb-4 hidden" id="add_semester_div">
                    <label class="block text-base font-bold mb-2 text-gray-700">Semester</label>
                    <select name="semester"
                        class="w-full bg-gray-50 border border-gray-300 p-2.5 rounded-lg focus:ring-2 focus:ring-blue-500">
                        <option value="">Select Semester/Session</option>
                        @foreach($semesterOptions as $option)
                            <option value="{{ $option }}">{{ $option }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Supervisor (FYP Only) -->
                <div id="add_supervisor_div" class="hidden mb-4">
                    <label class="block text-base font-bold mb-1 text-gray-700">Supervisor Name</label>
                    <input type="text" name="supervisor"
                        class="w-full bg-gray-100 text-gray-700 border border-gray-300 p-2.5 rounded-lg focus:outline-none cursor-not-allowed"
                        value="{{ Auth::guard('staff')->user()->name }}" readonly>
                </div>

                <!-- Department (Research/Lecturer) -->
                <div id="add_department_div" class="hidden mb-4">
                    <label class="block text-base font-bold mb-1 text-gray-700">Department</label>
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

                <!-- Contributors -->
                <!-- Team Members (Dynamic) -->
                <div class="mb-4">
                    <label class="block text-base font-bold mb-2 text-gray-700" id="add_contributors_label">Team
                        Members</label>
                    <div id="add_team_members_container" class="space-y-2 mb-3">
                        <!-- Dynamic inputs will be added here -->
                    </div>
                    <button type="button" onclick="addTeamMember('add')"
                        class="inline-flex items-center text-sm font-bold text-blue-600 hover:text-blue-800 transition-colors">
                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4">
                            </path>
                        </svg>
                        <span id="add_members_btn_text">Add Team Member</span>
                    </button>
                    <input type="hidden" name="contributors" id="add_contributors_hidden">
                    <p class="text-xs text-gray-500 mt-2">Add members individually. System will auto-format.</p>
                </div>

                <div class="mb-4">
                    <label class="block text-base font-bold mb-2 text-gray-700">Technologies Used(Optional)</label>
                    <div id="add-tag-container" class="tag-container"
                        onclick="document.getElementById('add-tag-input').focus()">
                        <!-- Tags will be injected here -->
                        <input type="text" id="add-tag-input" class="tag-input" placeholder="Type and press Enter...">
                    </div>
                    <input type="hidden" name="technologies" id="add-technologies-hidden">
                    <p class="text-[10px] text-gray-500 mt-1 italic">Type a technology name and press <b>Enter</b> or
                        <b>Comma</b> to add.
                    </p>
                </div>

                <div class="grid grid-cols-2 gap-6 mb-4">
                    <div>
                        <label class="block text-base font-bold mb-2 text-gray-700">Status</label>
                        <select name="status"
                            class="w-full bg-gray-50 border border-gray-300 p-2.5 rounded-lg focus:ring-2 focus:ring-blue-500"
                            required>
                            <option value="Completed">Completed</option>
                            <option value="Ongoing">Ongoing</option>
                        </select>
                    </div>

                </div>

                <!-- Grant Type (Research Only) -->
                <div id="add_grant_div" class="hidden mb-4">
                    <label class="block text-base font-bold mb-1 text-gray-700">Grant Status</label>
                    <select name="grant_type" onchange="toggleGrantNumber('add', this.value)"
                        class="w-full bg-gray-50 border border-gray-300 p-2.5 rounded-lg focus:ring-2 focus:ring-blue-500">
                        <option value="No Grant">No Grant</option>
                        <option value="Grant">Under Grant</option>
                    </select>
                </div>

                <div id="add_grant_number_div" class="hidden mb-4 ml-4 border-l-2 border-blue-500 pl-4">
                    <label class="block text-base font-bold mb-1 text-gray-700">Grant No.</label>
                    <input type="text" name="grant_number"
                        class="w-full bg-gray-50 border border-gray-300 p-2.5 rounded-lg">
                </div>

                <!-- Reference (Research/Lecturer) -->
                <div id="add_reference_div" class="hidden mb-4">
                    <label class="block text-base font-bold mb-1 text-gray-700">Reference / External Link
                        (Optional)</label>
                    <textarea name="reference" placeholder="Link to website, paper, book, etc."
                        class="w-full bg-gray-50 border border-gray-300 p-2.5 rounded-lg focus:ring-2 focus:ring-blue-500"></textarea>
                </div>

                <!-- Related Research (Lecturer Only - Internal) -->
                <div id="add_related_research_div" class="hidden mb-4">
                    <label class="block text-base font-bold mb-1 text-gray-700">Related Internal Research
                        (Optional)</label>
                    <select name="related_research_id"
                        class="w-full bg-gray-50 border border-gray-300 p-2.5 rounded-lg">
                        <option value="">None</option>
                        @foreach($achievements as $ach)
                            <option value="{{ $ach->id }}">{{ $ach->title }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-4">
                    <label class="block text-base font-bold mb-2 text-gray-700">Source Link (Optional)</label>
                    <input type="text" name="link" class="w-full bg-gray-50 border border-gray-300 p-2.5 rounded-lg">
                </div>

                <div id="add_github_div" class="mb-4">
                    <label class="block text-base font-bold mb-2 text-gray-700">GitHub Link (Optional)</label>
                    <input type="text" name="github_link"
                        class="w-full bg-gray-50 border border-gray-300 p-2.5 rounded-lg">
                </div>

                <div class="flex justify-end space-x-3 mt-4 border-t pt-4">
                    <button type="button" onclick="document.getElementById('add-product-modal').style.display='none'"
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
        <div class="modal-content text-gray-800 max-w-2xl bg-white/95 backdrop-blur shadow-2xl border border-gray-200">
            <span class="close-btn hover:text-red-500 transition"
                onclick="document.getElementById('edit-product-modal').style.display='none'">&times;</span>
            <h2 class="text-2xl font-bold mb-6 text-gray-900 border-b pb-2">Edit Product</h2>
            <form id="edit-product-form" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <!-- Vertical Stack (Matching Add Form) -->
                <div class="mb-4">
                    <label class="block text-base font-bold mb-2 text-gray-700">Product Title</label>
                    <input type="text" name="title"
                        class="w-full bg-gray-50 border border-gray-300 p-2.5 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                        required>
                </div>

                <div class="mb-4">
                    <label class="block text-base font-bold mb-2 text-gray-700">Category</label>
                    <select name="category" onchange="toggleCategoryFields('edit', this.value)"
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
                    <label class="block text-base font-bold mb-2 text-gray-700">Date</label>
                    <input type="date" name="date"
                        class="w-full bg-gray-100 border border-gray-300 p-2.5 rounded-lg text-gray-500 cursor-not-allowed"
                        readonly required>
                </div>

                <div class="mb-4">
                    <label class="block text-base font-bold mb-2 text-gray-700">Change Image (Optional)</label>
                    <input type="file" name="image"
                        class="w-full bg-gray-50 border border-gray-300 p-2.5 rounded-lg text-sm" accept="image/*">
                    <div id="edit-product-image-preview-container" class="mt-2 hidden">
                        <p class="text-xs text-gray-500 mb-1">Current Image:</p>
                        <img id="edit-product-image-preview" src="" alt="Current Image"
                            class="w-20 h-20 object-cover rounded-lg border">
                    </div>
                </div>

                <!-- Moved Demo Video Here -->
                <div class="mb-4">
                    <label class="block text-base font-bold mb-2 text-gray-700">Change Video (Optional)</label>
                    <input type="file" name="demo_link" onchange="validateVideo(this)"
                        class="w-full bg-gray-50 border border-gray-300 p-2.5 rounded-lg text-sm" accept="video/*">
                    <p class="text-xs text-gray-500 mt-1">Max size: 50MB. Max duration: 1 minute.</p>

                    <div id="edit_video_remove_div" class="hidden mt-2 flex items-center">
                        <input type="checkbox" name="remove_video" id="edit_remove_video" value="1"
                            class="w-4 h-4 text-red-600 bg-gray-100 border-gray-300 rounded focus:ring-red-500">
                        <label for="edit_remove_video" class="ml-2 text-sm font-medium text-red-600">Remove current
                            video</label>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="block text-base font-bold mb-2 text-gray-700">Short Description</label>
                    <textarea name="description"
                        class="w-full bg-gray-50 border border-gray-300 p-2.5 rounded-lg focus:ring-2 focus:ring-blue-500"
                        required></textarea>
                </div>
                <div class="mb-4">
                    <label class="block text-base font-bold mb-2 text-gray-700">Full Description</label>
                    <textarea name="full_description"
                        class="w-full bg-gray-50 border border-gray-300 p-2.5 rounded-lg focus:ring-2 focus:ring-blue-500"
                        rows="3" required></textarea>
                </div>

                <!-- Dynamic Fields (Edit) -->
                <!-- Course -->
                <div id="edit_course_div" class="mb-4 hidden">
                    <label class="block text-base font-bold mb-1 text-gray-700">Course</label>
                    <select name="course" id="edit_course_select"
                        class="w-full bg-gray-50 border border-gray-300 p-2.5 rounded-lg focus:ring-2 focus:ring-blue-500">
                        <option value="">Select Course</option>
                        @if(isset($courseCategories))
                            @foreach($courseCategories as $course)
                                <option value="{{ $course }}">{{ $course }}</option>
                            @endforeach
                        @endif
                    </select>
                    <!-- Static Input for PD -->
                    <input type="text" id="edit_course_static" value="DCS" readonly disabled
                        class="hidden w-full bg-gray-100 border border-gray-300 p-2.5 rounded-lg text-gray-500 cursor-not-allowed">
                </div>

                <!-- Researcher/Student/Leader -->
                <div class="mb-4">
                    <label class="block text-base font-bold mb-2 text-gray-700" id="edit_researcher_label">Researcher
                        Name</label>
                    <input type="text" name="researcher"
                        class="w-full bg-gray-50 border border-gray-300 p-2.5 rounded-lg focus:ring-2 focus:ring-blue-500"
                        required>
                </div>

                <div class="mb-4" id="edit_matrix_div">
                    <label class="block text-base font-bold mb-2 text-gray-700">No. Matrik</label>
                    <input type="text" name="matrix_number"
                        class="w-full bg-gray-50 border border-gray-300 p-2.5 rounded-lg focus:ring-2 focus:ring-blue-500"
                        placeholder="e.g. B032110000">
                </div>

                <div class="mb-4 hidden" id="edit_semester_div">
                    <label class="block text-base font-bold mb-2 text-gray-700">Semester</label>
                    <select name="semester"
                        class="w-full bg-gray-50 border border-gray-300 p-2.5 rounded-lg focus:ring-2 focus:ring-blue-500">
                        <option value="">Select Semester/Session</option>
                        @foreach($semesterOptions as $option)
                            <option value="{{ $option }}">{{ $option }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Supervisor (FYP Only) -->
                <div id="edit_supervisor_div" class="mb-4 hidden">
                    <label class="block text-base font-bold mb-1 text-gray-700">Supervisor Name</label>
                    <input type="text" name="supervisor"
                        class="w-full bg-gray-100 text-gray-700 border border-gray-300 p-2.5 rounded-lg focus:outline-none cursor-not-allowed"
                        value="{{ Auth::guard('staff')->user()->name }}" readonly>
                </div>

                <!-- Department (Research/Lecturer) -->
                <div id="edit_department_div" class="mb-4 hidden">
                    <label class="block text-base font-bold mb-1 text-gray-700">Department</label>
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

                <!-- Contributors -->
                <div class="mb-4">
                    <label class="block text-base font-bold mb-2 text-gray-700" id="edit_contributors_label">Team
                        Members</label>
                    <div id="edit_team_members_container" class="space-y-2 mb-3">
                        <!-- Dynamic inputs added here -->
                    </div>
                    <button type="button" onclick="addTeamMember('edit')"
                        class="inline-flex items-center text-sm font-bold text-blue-600 hover:text-blue-800 transition-colors">
                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4">
                            </path>
                        </svg>
                        <span id="edit_members_btn_text">Add Team Member</span>
                    </button>
                    <input type="hidden" name="contributors" id="edit_contributors_hidden">
                </div>

                <div class="mb-4">
                    <label class="block text-base font-bold mb-2 text-gray-700">Technologies Used(Optional)</label>
                    <div id="edit-tag-container" class="tag-container"
                        onclick="document.getElementById('edit-tag-input').focus()">
                        <!-- Tags will be injected here -->
                        <input type="text" id="edit-tag-input" class="tag-input" placeholder="Type and press Enter...">
                    </div>
                    <input type="hidden" name="technologies" id="edit-technologies-hidden">
                    <p class="text-[10px] text-gray-500 mt-1 italic">Type a technology name and press <b>Enter</b> or
                        <b>Comma</b> to add.
                    </p>
                </div>

                <div class="grid grid-cols-2 gap-6 mb-4">
                    <div>
                        <label class="block text-base font-bold mb-2 text-gray-700">Status</label>
                        <select name="status"
                            class="w-full bg-gray-50 border border-gray-300 p-2.5 rounded-lg focus:ring-2 focus:ring-blue-500"
                            required>
                            <option value="Completed">Completed</option>
                            <option value="Ongoing">Ongoing</option>
                            <option value="Pending">Pending</option>
                        </select>
                    </div>

                </div>

                <!-- Grant Type -->
                <div id="edit_grant_div" class="mb-4 hidden">
                    <label class="block text-base font-bold mb-1 text-gray-700">Grant Status</label>
                    <select name="grant_type" onchange="toggleGrantNumber('edit', this.value)"
                        class="w-full bg-white border border-gray-300 p-2.5 rounded-lg">
                        <option value="">-- Select Status --</option>
                        <option value="Grant">Under Grant</option>
                        <option value="No Grant">No Grant</option>
                    </select>
                </div>

                <div id="edit_grant_number_div" class="hidden mb-4 ml-4 border-l-2 border-blue-500 pl-4">
                    <label class="block text-base font-bold mb-1 text-gray-700">Grant No.</label>
                    <input type="text" name="grant_number"
                        class="w-full bg-white border border-gray-300 p-2.5 rounded-lg">
                </div>

                <!-- Reference -->
                <div id="edit_reference_div" class="mb-4 hidden">
                    <label class="block text-base font-bold mb-1 text-gray-700">Reference / External Link</label>
                    <textarea name="reference" placeholder="Link to website, paper, book, etc."
                        class="w-full bg-gray-50 border border-gray-300 p-2.5 rounded-lg focus:ring-2 focus:ring-blue-500"></textarea>
                </div>

                <div id="edit_related_research_div" class="mb-4 hidden">
                    <label class="block text-base font-bold mb-2 text-gray-700">Related Research (Optional)</label>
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
                                <option value="{{ $ach->id }}">{{ \Illuminate\Support\Str::limit($ach->title, 50) }}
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

                <div class="mb-4">
                    <label class="block text-base font-bold mb-2 text-gray-700">Source Link (Optional)</label>
                    <input type="text" name="link"
                        class="w-full bg-gray-50 border border-gray-300 p-2.5 rounded-lg focus:ring-2 focus:ring-blue-500">
                </div>

                <div id="edit_github_div" class="mb-4">
                    <label class="block text-base font-bold mb-2 text-gray-700">GitHub Link (Optional)</label>
                    <input type="text" name="github_link"
                        class="w-full bg-gray-50 border border-gray-300 p-2.5 rounded-lg">
                </div>

                <div class="flex justify-end space-x-3 mt-4 border-t pt-4">
                    <button type="button" onclick="document.getElementById('edit-product-modal').style.display='none'"
                        class="px-5 py-2.5 bg-white text-gray-700 border border-gray-300 rounded-lg hover:bg-gray-50 font-medium transition">Cancel</button>
                    <button type="submit"
                        class="px-5 py-2.5 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-bold shadow-lg transition transform hover:-translate-y-0.5">Update
                        Product</button>
                </div>
            </form>
        </div>
    </div>


    <script>
        // Helper to get correct image URL
        const baseUrl = "{{ asset('') }}";
        const currentStaffId = "{{ Auth::guard('staff')->id() }}";
        const currentStaffName = "{{ Auth::guard('staff')->user()->name ?? '' }}";

        function getImageUrl(path) {
            if (!path) return '';
            if (path.startsWith('http') || path.startsWith('/')) {
                return path;
            }
            return baseUrl + path;
        }

        // Routes for Admin Actions
        const showRouteTemplate = "{{ route('staff.show_product', ':id') }}";
        const archiveRouteTemplate = "{{ route('staff.archive_product', ':id') }}";
        const destroyRouteTemplate = "{{ route('staff.destroy_product', ':id') }}";
        const csrfToken = "{{ csrf_token() }}";

        // Raw Data
        const rawProducts = @json($products);
        console.log('Raw Products:', rawProducts); // Debug check

        // Debug: Show raw count on screen if container is empty
        // Must redefine container here since it might be used before main definition
        const debugContainer = document.getElementById('products-container');
        if (!rawProducts || rawProducts.length === 0) {
            debugContainer.innerHTML = '<div class="col-span-3 text-center text-white p-4 bg-red-500/20 rounded">Debug: No Data Received from Server (json output is empty)</div>';
        }

        // Enhance data with type and normalized year
        let products = [];
        try {
            products = rawProducts.map(p => {
                // Normalize Category
                const cat = p.category ? p.category : 'General';

                // Determine display type/badge based on category name (Flexible)
                // We will use the category name itself as the match key now

                return {
                    ...p,
                    category: cat, // Ensure it's set
                    year: new Date(p.date).getFullYear(),
                    thumbnail: getImageUrl(p.image),
                    showUrl: showRouteTemplate.replace(':id', p.id),
                    archiveUrl: archiveRouteTemplate.replace(':id', p.id),
                    destroyUrl: destroyRouteTemplate.replace(':id', p.id)
                };
            });
        } catch (e) {
            console.error("Mapping Error:", e);
            debugContainer.innerHTML = `<div class="col-span-3 text-center text-red-500">JS Error: ${e.message}</div>`;
        }

        // State
        let currentPage = 1;
        const itemsPerPage = 9;
        let currentFilter = 'all';
        let currentSort = 'newest';
        let currentGrantFilter = 'all';
        let currentDepartmentFilter = 'all'; // New
        let currentCourseFilter = 'all';
        let filteredProductsCache = [];
        const productsMap = {}; // Map for safe access by ID

        // Populate Map
        products.forEach(p => {
            productsMap[p.id] = p;
        });

        // DOM Elements.
        // Note: products-container is already correct ID.
        // We need searchInput and resultsCount
        const productsContainer = document.getElementById('products-container');
        const paginationContainer = document.getElementById('pagination-container');
        const searchInput = document.getElementById('search-input');
        const noResultsDiv = document.getElementById('no-results');

        // Init
        document.addEventListener('DOMContentLoaded', () => {
            try {
                if (searchInput) {
                    filterProducts('all');
                } else {
                    console.warn("Search input not found, filtering skipped");
                }
            } catch (err) {
                console.error("Render Error:", err);
                const c = document.getElementById('products-container');
                if (c) c.innerHTML += `<div class="col-span-3 text-red-400">Render Error: ${err.message}</div>`;
            }
        });

        // Search Listener
        searchInput.addEventListener('keyup', function () {
            applyFilters();
        });

        // Apply Filters (Search + Category + Year)
        function applyFilters() {
            const searchTerm = searchInput.value.toLowerCase();

            const filtered = products.filter(p => {
                // Category Match
                let categoryMatch = true; // Start with true, then filter out
                if (currentFilter !== 'all') {
                    // Fuzzy match for legacy reasons or exact match
                    // Use includes() for flexibility if strict match fails, or keep strict if DB is clean.
                    // Let's use strict for now but ensure casing matches.
                    // If filter is 'Research', it should match 'Research' or 'Research Project' if we are loose.
                    // But we used exact names in buttons.
                    // Special Case: Support renaming "Lecturer Product" -> "Subject Product"
                    if (currentFilter === 'Subject Product') {
                        if (p.category !== 'Subject Product' && p.category !== 'Lecturer Product') categoryMatch = false;
                    }
                    // Special Case: Support "Research Projects" label matching "Research" or "Research Project" DB
                    else if (currentFilter === 'Research' && (p.category !== 'Research' && p.category !== 'Research Project')) {
                        categoryMatch = false;
                    }
                    // Special Case: Alias Workshop I -> Workshop I/II
                    else if (currentFilter === 'Workshop I' && (p.category !== 'Workshop I' && p.category !== 'Workshop I/II')) {
                        categoryMatch = false;
                    }
                    // Special Case: Alias Workshop II -> Workshop II/II + PSM (as per request)
                    else if (currentFilter === 'Workshop II') {
                        const c = p.category.toLowerCase();
                        const isWorkshop2 = (p.category === 'Workshop II' || p.category === 'Workshop II/II');
                        const isPSM = (c.includes('psm') || c.includes('sarjana muda') || c.includes('fyp') || c.includes('final year'));

                        if (!isWorkshop2 && !isPSM) {
                            categoryMatch = false;
                        }
                    }
                    else if (p.category !== currentFilter) {
                        categoryMatch = false;
                    }
                }

                // Check Search
                const titleMatch = p.title.toLowerCase().includes(searchTerm);
                const descMatch = p.description ? p.description.toLowerCase().includes(searchTerm) : false;
                const researcherMatch = p.researcher ? p.researcher.toLowerCase().includes(searchTerm) : false;
                const supervisorMatch = p.supervisor ? p.supervisor.toLowerCase().includes(searchTerm) : false;
                const contributorsMatch = p.contributors ? p.contributors.toLowerCase().includes(searchTerm) : false;

                const searchMatch = titleMatch || descMatch || researcherMatch || supervisorMatch || contributorsMatch;

                // Year Filter
                let yearMatch = true;
                if (currentSort === 'year2026plus') {
                    if (p.year < 2026) yearMatch = false;
                } else if (currentSort.startsWith('year')) {
                    const targetYear = parseInt(currentSort.replace('year', ''));
                    if (p.year !== targetYear) yearMatch = false;
                }

                // Grant Filter (Only applies if current category is Research)
                let grantMatch = true;
                if (currentFilter === 'Research' && currentGrantFilter !== 'all') {
                    // Note: Ensure strictly matching 'Research' with capital R if that's what's in DB
                    if (currentGrantFilter === 'Grant' && p.grant_type !== 'Grant') grantMatch = false;
                    if (currentGrantFilter === 'No Grant' && p.grant_type !== 'No Grant') grantMatch = false;
                }

                // Department Filter (Only applies if current category is Research)
                let deptMatch = true;
                if (currentFilter === 'Research' && currentDepartmentFilter !== 'all') {
                    if (p.department !== currentDepartmentFilter) deptMatch = false;
                }

                // Course Filter (Only applies if current category is PD or PSM)
                let courseMatch = true;
                if ((currentFilter.includes('Diploma') || currentFilter.includes('Sarjana Muda') || currentFilter.includes('PD') || currentFilter.includes('PSM') || currentFilter.includes('Workshop II')) && currentCourseFilter !== 'all') {
                    // Fuzzy or Exact match depending on data quality. Using exact for now.
                    if (p.course !== currentCourseFilter) courseMatch = false;
                }

                return categoryMatch && searchMatch && yearMatch && grantMatch && deptMatch && courseMatch;
            });

            // Apply Sort (Only for Newest/Oldest, year filter is already done)
            if (currentSort === 'newest') {
                filtered.sort((a, b) => new Date(b.date) - new Date(a.date));
            } else if (currentSort === 'oldest') {
                filtered.sort((a, b) => new Date(a.date) - new Date(b.date));
            } else if (currentSort === 'year2026plus') {
                filtered.sort((a, b) => new Date(b.date) - new Date(a.date));
            }

            filteredProductsCache = filtered;
            currentPage = 1;

            // Update product count display
            const productCountElement = document.getElementById('product-count');
            if (productCountElement) {
                productCountElement.textContent = filtered.length;
            }

            renderPage();
        }

        // Sort Data Function
        function sortData(data) {
            return data.sort((a, b) => {
                const dateA = new Date(a.date);
                const dateB = new Date(b.date);
                const yearA = dateA.getFullYear();
                const yearB = dateB.getFullYear();

                if (currentSort === 'newest') return dateB - dateA;
                if (currentSort === 'oldest') return dateA - dateB;

                // For specific years, we filter in applyFilters (implied expectation) 
                // BUT User View implementation actually FILTERS by year in the sort logic?
                // Looking at user view: <option value="year2025">2025</option>
                // Ah, the user view sortProducts() likely filters AND sorts, or the dropdown acts as a filter.
                // Let's check the request. "Sort by year". 
                // If I implement strictly as sort, 'year2025' doesn't make sense as a SORT order. 
                // It acts as a filter.
                // Let's adjust applyFilters to handle 'yearXXXX' as a filter condition too if needed, 
                // OR handle it here if mimicking user view exact behavior.

                // Wait, let's look at user code again in my mind... 
                // User view logic probably handles this in filter or separate function. 
                // Let's implement robust logic here.
                return 0;
            });
        }

        function sortProducts() {
            const sortValue = document.getElementById('year-sort').value;
            currentSort = sortValue;
            applyFilters();
        }

        // Filter Function (called by buttons)
        function filterProducts(category) {
            currentFilter = category;

            // Update UI Buttons
            document.querySelectorAll('.category-filter').forEach(btn => {
                btn.classList.remove('bg-[#c1bda4]', 'text-gray-900');
                btn.classList.add('bg-gray-700', 'text-white', 'border', 'border-gray-600');
            });
            // Highlight clicked button
            if (window.event && window.event.target && window.event.target.classList && window.event.target.classList.contains('category-filter')) {
                window.event.target.classList.remove('bg-gray-700', 'text-white', 'border', 'border-gray-600');
                window.event.target.classList.add('bg-[#c1bda4]', 'text-gray-900');
            } else {
                document.querySelectorAll('.category-filter').forEach(btn => {
                    if (btn.dataset && btn.dataset.category === category) {
                        btn.classList.remove('bg-gray-700', 'text-white', 'border', 'border-gray-600');
                        btn.classList.add('bg-[#c1bda4]', 'text-gray-900');
                    }
                });
            }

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

            if (category === 'Research') {
                showSecondary = true;
                grantContainer.classList.remove('hidden');
                departmentContainer.classList.remove('hidden');
                renderDepartmentFilter();
            } else if (category.includes('Sarjana Muda') || category.includes('PSM') || category.includes('Workshop II')) {
                showSecondary = true;
                courseContainer.classList.remove('hidden');
                renderCourseFilter(category);
            }

            if (showSecondary) {
                secondaryFilters.classList.remove('hidden');
                secondaryFilters.classList.add('flex');
            }

            applyFilters();
        }

        // Filter Grant
        function filterGrant(status) {
            currentGrantFilter = status;
            applyFilters();
        }

        // Department Filter Logic
        function renderDepartmentFilter() {
            const select = document.getElementById('department-select');
            // Keep first option (All), remove others
            while (select.options.length > 1) {
                select.remove(1);
            }

            // Get unique departments for Research category
            const resProducts = products.filter(p => p.category === 'Research');
            let existingDepts = resProducts.map(p => p.department).filter(d => d && typeof d === 'string');

            // Standard List (FTMK Departments - from user request)
            const standardDepts = [
                'Computer Networking',
                'Database Management',
                'Game Technology',
                'Interactive Media',
                'Software Development',
                'Cloud Computing and Application'
            ];

            // Merge and Unique
            const depts = [...new Set([...existingDepts, ...standardDepts])].sort();

            depts.forEach(dept => {
                const option = document.createElement('option');
                option.value = dept;
                option.textContent = dept;
                select.appendChild(option);
            });
        }

        function filterDepartment(dept) {
            currentDepartmentFilter = dept;
            applyFilters();
        }

        function renderCourseFilter(category) {
            const select = document.getElementById('course-select');
            // Keep first option (All), remove others
            while (select.options.length > 1) {
                select.remove(1);
            }

            // Get unique courses for this category
            // Get unique courses for this category (Modified to include PSM items for Workshop II)
            const catProducts = products.filter(p => {
                if (category === 'Workshop II') {
                    const c = p.category.toLowerCase();
                    return (p.category === 'Workshop II' || p.category === 'Workshop II/II' || c.includes('psm') || c.includes('sarjana') || c.includes('fyp'));
                }
                return p.category === category;
            });
            let existingCourses = catProducts.map(p => p.course).filter(c => c && typeof c === 'string');

            // Standard List
            const standardCourses = ['BITS', 'BITD', 'BITC', 'BITM', 'BITA', 'BITE']; // Removed DCS

            // Merge and Unique
            const courses = [...new Set([...existingCourses, ...standardCourses])].sort();

            courses.forEach(course => {
                const option = document.createElement('option');
                option.value = course;
                option.textContent = course;
                select.appendChild(option);
            });
        }

        function filterCourse(course) {
            currentCourseFilter = course;
            applyFilters();
        }

        function renderPage() {
            // Check empty
            if (filteredProductsCache.length === 0) {
                noResultsDiv.classList.remove('hidden');
                productsContainer.innerHTML = '';
                paginationContainer.classList.add('hidden');
                return;
            } else {
                noResultsDiv.classList.add('hidden');
            }

            // Slice data
            const startIndex = (currentPage - 1) * itemsPerPage;
            const endIndex = startIndex + itemsPerPage;
            const items = filteredProductsCache.slice(startIndex, endIndex);

            // Render Items
            productsContainer.innerHTML = '';
            items.forEach((product, index) => {
                const card = createProductCard(product);
                card.classList.add('fade-in');
                card.style.animationDelay = `${index * 0.1}s`;
                productsContainer.appendChild(card);
            });

            // Render Pagination
            renderPagination(filteredProductsCache.length);
        }

        function createProductCard(product) {
            const card = document.createElement('div');
            card.className = 'bg-gray-800 rounded-xl overflow-hidden shadow-lg hover:shadow-xl transition-all duration-300 group product-card';

            // Determine Badge
            // Determine Badge Color dynamically
            let badgeColor = 'bg-gray-900 text-gray-200'; // Default
            let badgeText = product.category;

            const catLower = product.category.toLowerCase();
            if (catLower.includes('final year project')) {
                // Map legacy FYP to PSM color if needed, or keep blue
                badgeColor = 'bg-indigo-900 text-indigo-200'; // PSM style
                badgeText = 'Project Sarjana Muda'; // Override text if it says FYP? Or keep original?
                // Better to map to new types if possible
            } else if (catLower.includes('project diploma')) {
                badgeColor = 'bg-blue-900 text-blue-200';
            } else if (catLower.includes('project sarjana muda')) {
                badgeColor = 'bg-indigo-900 text-indigo-200';
            } else if (catLower.includes('research')) {
                badgeColor = 'bg-green-900 text-green-200';
            } else if (catLower.includes('lecturer')) {
                badgeColor = 'bg-purple-900 text-purple-200';
            } else if (catLower.includes('workshop')) {
                badgeColor = 'bg-orange-900 text-orange-200';
            } else {
                // Random-ish but consistent assignment based on char code, or just a nice default
                badgeColor = 'bg-indigo-900 text-indigo-200';
            }

            // Safe JSON for onclick
            const productJson = JSON.stringify(product).replace(/"/g, '&quot;');

            card.innerHTML = `
                <div class="h-48 overflow-hidden">
                    <a href="${product.showUrl}" class="block w-full h-full">
                        <img src="${product.thumbnail}" alt="${product.title}"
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

                    <a href="${product.showUrl}" class="block">
                        <h3 class="text-xl font-bold text-white mb-3 group-hover:text-[#c1bda4] transition-colors duration-300">
                            ${product.title}
                        </h3>
                    </a>

                    <div class="text-gray-300 text-sm mb-4 line-clamp-2">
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
                             ${(String(product.staff_id) === String(currentStaffId)) ? `
                            <button onclick="openEditProductModal(${product.id})"
                                class="p-2 text-sm bg-blue-600 text-white rounded hover:bg-blue-700 transition"
                                title="Edit">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path>
                                </svg>
                            </button>

                            <form action="${product.archiveUrl}" method="POST"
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

                            <form action="${product.destroyUrl}" method="POST"
                                onsubmit="return confirm('Permanently delete this product?')" class="inline-block m-0">
                                <input type="hidden" name="_token" value="${csrfToken}">
                                <input type="hidden" name="_method" value="DELETE">
                                <button type="submit"
                                    class="p-2 text-sm bg-red-600 text-white rounded hover:bg-red-700 transition"
                                    title="Delete Permanently">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"></path>
                                    </svg>
                                </button>
                            </form>
                            ` : ''}
                        </div>
                    </div>
                </div>
            `;
            return card;
        }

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

        function changePage(page) {
            const totalPages = Math.ceil(filteredProductsCache.length / itemsPerPage);
            if (page < 1 || page > totalPages) return;

            currentPage = page;
            renderPage();

            // Scroll to top of list
            const section = document.getElementById('products-container');
            if (section) {
                const yOffset = -200;
                const y = section.getBoundingClientRect().top + window.pageYOffset + yOffset;
                window.scrollTo({ top: y, behavior: 'smooth' });
            }
        }

        // Dynamic Team Members Logic
        function addTeamMember(mode, value = '', idValue = '') { // Added idValue param
            const container = document.getElementById(mode + '_team_members_container');
            const categorySelect = document.querySelector(`#${mode}-product-modal select[name="category"]`);
            const isResearch = categorySelect && categorySelect.value.toLowerCase().includes('research');

            const placeholderName = isResearch ? "Co-Researcher Name" : "Member Name";
            const placeholderID = isResearch ? "Staff No." : "Matrix No.";

            // Parse existing "Name (ID)" format if value provided
            if (value && !idValue && value.includes('(') && value.includes(')')) {
                const parts = value.match(/^(.*)\s\((.*)\)$/);
                if (parts && parts.length === 3) {
                    value = parts[1];
                    idValue = parts[2];
                }
            }

            const div = document.createElement('div');
            div.className = 'flex items-center gap-2 mb-2';
            div.innerHTML = `
                <div class="flex-grow grid grid-cols-2 gap-2">
                    <input type="text" class="team-member-name w-full bg-gray-50 border border-gray-300 p-2.5 rounded-lg focus:ring-2 focus:ring-blue-500 text-sm" 
                        placeholder="${placeholderName}" value="${value}" oninput="updateHiddenContributors('${mode}')">
                    <input type="text" class="team-member-id w-full bg-gray-50 border border-gray-300 p-2.5 rounded-lg focus:ring-2 focus:ring-blue-500 text-sm" 
                        placeholder="${placeholderID}" value="${idValue}" oninput="updateHiddenContributors('${mode}')">
                </div>
                <button type="button" onclick="removeTeamMember(this, '${mode}')" class="text-red-500 hover:text-red-700 p-2 transition flex-shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                </button>
            `;
            container.appendChild(div);
            updateHiddenContributors(mode);
        }

        function removeTeamMember(btn, mode) {
            btn.closest('.flex').remove(); // Use closest to safely remove parent
            updateHiddenContributors(mode);
        }

        function updateHiddenContributors(mode) {
            const container = document.getElementById(mode + '_team_members_container');
            const rows = container.children;
            const values = [];

            for (let row of rows) {
                const nameInput = row.querySelector('.team-member-name');
                const idInput = row.querySelector('.team-member-id');

                if (nameInput && nameInput.value.trim() !== '') {
                    let entry = nameInput.value.trim();
                    if (idInput && idInput.value.trim() !== '') {
                        entry += ` (${idInput.value.trim()})`;
                    }
                    values.push(entry);
                }
            }
            document.getElementById(mode + '_contributors_hidden').value = values.join(', ');
        }

        // Tag Input Logic
        class TagInput {
            constructor(containerId, hiddenInputId, inputId) {
                this.container = document.getElementById(containerId);
                this.hiddenInput = document.getElementById(hiddenInputId);
                this.input = document.getElementById(inputId);
                this.tags = [];

                this.input.addEventListener('keydown', (e) => {
                    if (e.key === 'Enter' || e.key === ',') {
                        e.preventDefault();
                        const val = this.input.value.trim().replace(/,/g, '');
                        if (val && !this.tags.includes(val)) {
                            this.addTag(val);
                        }
                        this.input.value = '';
                    } else if (e.key === 'Backspace' && !this.input.value && this.tags.length > 0) {
                        this.removeTag(this.tags.length - 1);
                    }
                });
            }

            addTag(tag) {
                this.tags.push(tag);
                this.render();
                this.updateHidden();
            }

            removeTag(index) {
                this.tags.splice(index, 1);
                this.render();
                this.updateHidden();
            }

            setTags(tagArray) {
                this.tags = Array.isArray(tagArray) ? tagArray : [];
                this.render();
                this.updateHidden();
            }

            render() {
                // Remove all current pills
                const pills = this.container.querySelectorAll('.tag-pill');
                pills.forEach(p => p.remove());

                // Add new pills before the input
                this.tags.forEach((tag, index) => {
                    const pill = document.createElement('span');
                    pill.className = 'tag-pill';
                    pill.innerHTML = `${tag} <span class="remove-tag" onclick="event.stopPropagation(); window.${this.hiddenInput.id.replace(/-/g, '_')}_instance.removeTag(${index})">&times;</span>`;
                    this.container.insertBefore(pill, this.input);
                });
            }

            updateHidden() {
                this.hiddenInput.value = JSON.stringify(this.tags);
            }
        }

        // Initialize instances globally so they are accessible from onclick
        document.addEventListener('DOMContentLoaded', () => {
            window.add_technologies_hidden_instance = new TagInput('add-tag-container', 'add-technologies-hidden', 'add-tag-input');
            window.edit_technologies_hidden_instance = new TagInput('edit-tag-container', 'edit-technologies-hidden', 'edit-tag-input');
        });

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
                form.querySelector('[name="researcher"]').value = project.researcher || project.leader_name || '';
                form.querySelector('[name="researcher"]').value = project.researcher || project.leader_name || '';
                form.querySelector('[name="matrix_number"]').value = project.matrix_number || '';
                form.querySelector('[name="semester"]').value = project.semester || '';

                let techs = project.technologies;
                let techArray = [];
                try {
                    if (typeof techs === 'string') {
                        techArray = JSON.parse(techs);
                    } else if (Array.isArray(techs)) {
                        techArray = techs;
                    }
                } catch (e) {
                    console.warn("Error parsing technologies:", e);
                    if (typeof techs === 'string' && techs.trim() !== '') {
                        techArray = techs.split(',').map(t => t.trim());
                    }
                }

                if (window.edit_technologies_hidden_instance) {
                    window.edit_technologies_hidden_instance.setTags(techArray);
                }


                form.querySelector('[name="status"]').value = project.status;
                form.querySelector('[name="link"]').value = project.link || '';
                form.querySelector('[name="github_link"]').value = project.github_link || '';

                // Handle Video Removal logic
                const removeVideoDiv = document.getElementById('edit_video_remove_div');
                const removeVideoCheckbox = document.getElementById('edit_remove_video');
                if (removeVideoDiv) {
                    if (project.demo_link) {
                        removeVideoDiv.classList.remove('hidden');
                        removeVideoCheckbox.checked = false; // Reset
                    } else {
                        removeVideoDiv.classList.add('hidden');
                        removeVideoCheckbox.checked = false;
                    }
                }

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
                container.innerHTML = ''; // Clear previous
                let contributors = project.contributors || '';
                // Remove prefix if exists
                contributors = contributors.replace(/^\d+\s*(Contributors|Team Members):\s*/i, '');
                if (contributors) {
                    const members = contributors.split(',').map(s => s.trim());
                    members.forEach(member => addTeamMember('edit', member));
                } else {
                    // Ensure logic handles empty state if needed
                }
                updateHiddenContributors('edit'); // Sync hidden input

                form.querySelector('[name="supervisor"]').value = project.supervisor || '';
                form.querySelector('[name="department"]').value = project.department || '';
                form.querySelector('[name="course"]').value = project.course || '';
                form.querySelector('[name="reference"]').value = project.reference || '';
                form.querySelector('[name="related_research_id"]').value = project.related_research_id || '';

                // Toggle visibility based on category
                toggleCategoryFields('edit', project.category);

                // Handle Related Research Population
                const internalDiv = document.getElementById('edit_research_internal');
                const externalDiv = document.getElementById('edit_research_external');
                const internalRadio = form.querySelector('input[name="edit_research_type"][value="internal"]');
                const externalRadio = form.querySelector('input[name="edit_research_type"][value="external"]');
                const internalSelect = form.querySelector('[name="related_research_id"]');
                const externalInput = form.querySelector('[name="related_research_external"]');

                if (project.related_research_external) {
                    // External
                    externalRadio.checked = true;
                    externalInput.value = project.related_research_external;
                    internalSelect.value = ""; // clear internal
                    internalDiv.classList.add('hidden');
                    externalDiv.classList.remove('hidden');
                } else {
                    // Internal or None (default to internal view)
                    internalRadio.checked = true;
                    internalSelect.value = project.related_research_id || "";
                    externalInput.value = "";
                    internalDiv.classList.remove('hidden');
                    externalDiv.classList.add('hidden');
                }

                document.getElementById('edit-product-modal').style.display = 'flex';
            } catch (error) {
                console.error("Error opening edit modal:", error);
                alert("An error occurred while opening the edit modal: " + error.message);
            }
        }

        // Close modal on outside click
        window.onclick = function (event) {
            if (event.target.classList.contains('modal')) {
                event.target.style.display = "none";
            }
        }

        // Scroll Animation
        document.addEventListener('DOMContentLoaded', () => {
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

        function toggleResearchInput(radio, mode) {
            const internalDiv = document.getElementById(mode + '_research_internal');
            const externalDiv = document.getElementById(mode + '_research_external');

            if (radio.value === 'internal') {
                internalDiv.classList.remove('hidden');
                externalDiv.classList.add('hidden');
                // Optional: clear external input?
                document.querySelector(`#${mode}_research_external input`).value = '';
            } else {
                internalDiv.classList.add('hidden');
                externalDiv.classList.remove('hidden');
                document.querySelector(`#${mode}_research_internal select`).value = '';
            }
        }

        function toggleResearchFields(mode, category) {
            const container = document.getElementById(mode + '_research_fields');
            // Basic normalization just in case
            if (category && category.toLowerCase().includes('research')) {
                container.classList.remove('hidden');
            } else {
                container.classList.add('hidden');
            }
        }

        // Attach listeners to category selects
        // Initialize fields on load for Edit Modal if it's open (usually handled by openEdit)
        // Add event listeners
        // Initial Render & Listeners
        document.addEventListener('DOMContentLoaded', () => {
            // Add modal listener here safely
            const catSelect = document.querySelector('#add-product-modal select[name="category"]');
            if (catSelect) {
                catSelect.addEventListener('change', function () {
                    toggleCategoryFields('add', this.value);
                });
            }

            applyFilters();

            // Safety Failsafe: Force visibility after 1s if JS crashed elsewhere
            setTimeout(() => {
                document.querySelectorAll('.fade-in-section').forEach(el => {
                    if (getComputedStyle(el).opacity === '0') {
                        el.style.opacity = '1';
                        el.style.transform = 'translateY(0)';
                    }
                });
            }, 1000);
        });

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

            // Contributors Redesign
            const contributorsLabel = document.getElementById(prefix + 'contributors_label');
            const membersBtnText = document.getElementById(prefix + 'members_btn_text');

            // Reset all first
            if (courseDiv) courseDiv.classList.add('hidden');
            if (supervisorDiv) supervisorDiv.classList.add('hidden');
            if (departmentDiv) departmentDiv.classList.add('hidden');
            if (grantDiv) grantDiv.classList.add('hidden');
            if (referenceDiv) referenceDiv.classList.add('hidden');
            if (relatedResearchDiv) relatedResearchDiv.classList.remove('hidden'); // Always show
            if (githubDiv) githubDiv.classList.remove('hidden'); // Default show
            if (matrixDiv) matrixDiv.classList.add('hidden');
            if (semesterDiv) semesterDiv.classList.add('hidden');
            const grantNumberDiv = document.getElementById(prefix + 'grant_number_div');
            if (grantNumberDiv) grantNumberDiv.classList.add('hidden'); // Default hide

            const catLower = category.toLowerCase();

            if (catLower.includes('fyp') || catLower.includes('final year') || catLower.includes('workshop') || catLower.includes('diploma') || catLower.includes('pd') || catLower.includes('sarjana') || catLower.includes('psm') || catLower.includes('subject')) {
                // Group 1: Student / Subject Product
                if (courseDiv) courseDiv.classList.remove('hidden');
                if (supervisorDiv) supervisorDiv.classList.remove('hidden');
                if (researcherLabel) researcherLabel.textContent = "Student Name (Leader)";
                if (matrixDiv) matrixDiv.classList.remove('hidden');
                if (semesterDiv) semesterDiv.classList.remove('hidden');

                if (contributorsLabel) contributorsLabel.textContent = "Team Members";
                if (membersBtnText) membersBtnText.textContent = "Add Team Member";

                // Course Logic for PD vs PSM
                const courseSelect = document.getElementById(prefix + 'course_select');
                const courseStatic = document.getElementById(prefix + 'course_static');

                if (courseDiv) {
                    // Reset accessibility
                    if (courseSelect) {
                        courseSelect.removeAttribute('disabled'); // Allow selection

                        // Reset options visibility (show all)
                        Array.from(courseSelect.options).forEach(opt => opt.style.display = 'block');
                    }
                    if (courseStatic) {
                        courseStatic.setAttribute('disabled', true); // Don't submit by default
                        courseStatic.classList.add('hidden');
                        courseSelect.classList.remove('hidden');
                    }

                    if (catLower.includes('diploma') || catLower.includes('pd')) {
                        // Static DCS - SWITCH TO STATIC INPUT
                        if (courseSelect) {
                            courseSelect.classList.add('hidden');
                            courseSelect.setAttribute('disabled', true); // Disable select so it's not submitted
                        }
                        if (courseStatic) {
                            courseStatic.classList.remove('hidden');
                            courseStatic.removeAttribute('disabled'); // Enable static so "DCS" is submitted
                            courseStatic.name = 'course'; // Ensure name is correct
                        }
                    } else if (catLower.includes('psm') || catLower.includes('sarjana') || catLower.includes('workshop ii')) {
                        // Dropdown Logic: Remove DCS
                        if (courseSelect) {
                            Array.from(courseSelect.options).forEach(opt => {
                                if (opt.value === 'DCS') opt.style.display = 'none';
                            });
                            // If previously selected DCS, reset
                            if (courseSelect.value === 'DCS') courseSelect.value = '';
                        }
                    } else {
                        // Default behavior (show all, maybe hide DCS if strict?)
                        // Assuming we keep DCS hidden for Degree if needed, but request only specified PSM/Workshop II removal.
                        // But logic says "buang course DCS dalam dropdown PSM". 
                        // It doesn't strictly say for Workshop I. keeping default.
                    }
                }

                // Reset Researcher Input (Editable for Student)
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
                if (researcherLabel) researcherLabel.textContent = "Principal Researcher";
                if (githubDiv) githubDiv.classList.add('hidden'); // Hide GitHub for Research

                // Make Leader Name Static (Like Supervisor)
                const researcherInput = document.querySelector(`#${modalType}-product-modal input[name="researcher"]`);
                if (researcherInput) {
                    researcherInput.value = currentStaffName;
                    researcherInput.setAttribute('readonly', true);
                    researcherInput.classList.add('bg-gray-100', 'cursor-not-allowed', 'text-gray-500');
                    researcherInput.classList.remove('bg-gray-50');
                }

                // Rename contributors to Co-Researcher
                if (contributorsLabel) contributorsLabel.textContent = "Co-Researcher";
                if (membersBtnText) membersBtnText.textContent = "Add Co-Researcher";
            } else {
                // Fallback
                if (researcherLabel) researcherLabel.textContent = "Researcher Name";
                if (contributorsLabel) contributorsLabel.textContent = "Team Members";
                if (membersBtnText) membersBtnText.textContent = "Add Team Member";

                // Reset for Fallback
                const researcherInput = document.querySelector(`#${modalType}-product-modal input[name="researcher"]`);
                if (researcherInput) {
                    researcherInput.removeAttribute('readonly');
                    researcherInput.classList.remove('bg-gray-100', 'cursor-not-allowed', 'text-gray-500');
                    researcherInput.classList.add('bg-gray-50');
                }
            }
        };

        // Grant Filter Logic
        function filterGrant(status) {
            currentGrantFilter = status;
            // Update UI Buttons
            document.querySelectorAll('.grant-filter').forEach(btn => {
                btn.classList.remove('bg-blue-600', 'bg-gray-700');
                if ((status === 'all' && btn.textContent === 'All') || (btn.textContent === (status === 'Grant' ? 'Under Grant' : 'No Grant'))) {
                    btn.classList.add('bg-blue-600');
                    btn.classList.remove('bg-gray-700', 'border', 'border-gray-600');
                } else {
                    btn.classList.add('bg-gray-700', 'border', 'border-gray-600');
                }
            });
            applyFilters();
        }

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

        // Video Validation Logic
        function validateVideo(input) {
            const file = input.files[0];
            if (!file) return;

            // 1. Size Validation (50MB)
            const maxSize = 50 * 1024 * 1024; // 50MB in bytes
            if (file.size > maxSize) {
                alert("File is too large! Maximum video size is 50MB.");
                input.value = ""; // Clear input
                return;
            }

            // 2. Duration Validation (1 Minute)
            const video = document.createElement('video');
            video.preload = 'metadata';
            video.onloadedmetadata = function () {
                window.URL.revokeObjectURL(video.src);
                const duration = video.duration;
                if (duration > 61) { // Allow slight buffer (61s)
                    alert("Video is too long! Maximum duration is 1 minute.");
                    input.value = ""; // Clear input
                }
            };
            video.onerror = function () {
                // If it fails to load (e.g. format issue), maybe warn or let backend handle
                console.warn("Could not check video duration.");
            };
            video.src = URL.createObjectURL(file);
        }

        document.addEventListener('DOMContentLoaded', () => {
            window.currentStaffId = "{{ Auth::guard('staff')->id() }}";
            const addCatSelect = document.querySelector('#add-product-modal select[name="category"]');
            if (addCatSelect) {
                toggleCategoryFields('add', addCatSelect.value);
            }
        });
    </script>
</body>

</html>