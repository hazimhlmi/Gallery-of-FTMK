<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $product->title }} | Staff View</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Special+Elite&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        .font-special {
            font-family: 'Special Elite', cursive;
        }
    </style>
</head>

<body class="bg-gray-900 text-white antialiased">
    <!-- Navbar -->
    @if(Str::startsWith(request()->query('source'), 'staff'))
        <!-- STAFF NAVBAR -->
        <nav
            class="w-full flex justify-between items-center px-6 md:px-16 py-5 bg-[#0f172a]/90 backdrop-blur-md border-b border-white/5 sticky top-0 z-50 transition-all duration-300">
            <div class="flex flex-col xl:flex-row xl:items-center gap-2 xl:gap-4">
                <a href="{{ route('staff_view.homestaff') }}" class="text-lg xl:text-xl font-bold font-special text-white tracking-wider">Gallery Of Ftmk (Staff)</a>
                <span class="hidden xl:inline text-gray-500">|</span>
                <span class="text-base xl:text-lg font-special text-white tracking-wider">
                    Welcome, {{ Auth::guard('staff')->user()->username ?? 'Staff' }}!
                </span>
            </div>

            <!-- Desktop Menu -->
            <div class="hidden xl:flex items-center space-x-8">
                <ul class="flex space-x-8 text-lg font-special tracking-wide">
                    <li><a href="{{ route('staff_view.homestaff') }}"
                            class="text-gray-300 hover:text-[#c1bda4] transition-colors duration-300">Home</a></li>
                    <li><a href="{{ route('staff_view.achievement') }}"
                            class="text-gray-300 hover:text-[#c1bda4] transition-colors duration-300">Achievements</a>
                    </li>
                    <li><a href="{{ route('staff_view.product') }}"
                            class="text-[#c1bda4] relative after:content-[''] after:absolute after:-bottom-1 after:left-0 after:w-full after:h-0.5 after:bg-[#c1bda4]">Products</a></li>
                    <li><a href="{{ route('staff_view.contact') }}"
                            class="text-gray-300 hover:text-[#c1bda4] transition-colors duration-300">Contact</a></li>
                    <li><a href="{{ route('staff_view.report') }}"
                            class="text-gray-300 hover:text-[#c1bda4] transition-colors duration-300">Report</a></li>
                    <li><a href="{{ route('staff.archives') }}"
                            class="text-gray-300 hover:text-[#c1bda4] transition-colors duration-300">Archives</a></li>
                </ul>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit"
                        class="px-5 py-2 rounded-full border border-red-500 text-red-500 text-base font-semibold hover:bg-red-500 hover:text-white transition-all duration-300 shadow-lg hover:shadow-red-500/30">
                        Logout
                    </button>
                </form>
            </div>

            <!-- Mobile Menu Button -->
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
    @else
        <!-- USER NAVBAR -->
        <nav
            class="w-full flex justify-between items-center px-6 md:px-16 py-5 bg-[#0f172a]/90 backdrop-blur-md border-b border-white/5 sticky top-0 z-50 transition-all duration-300">
            <a href="{{ route('user_view.hometest') }}"
                class="text-xl md:text-2xl font-bold font-special text-white tracking-wider">
                Gallery <span class="text-[#c1bda4]">Of</span> Ftmk
            </a>

            <!-- Desktop Menu -->
            <div class="hidden md:flex items-center space-x-8">
                <ul class="flex space-x-8 text-lg font-special tracking-wide">
                    <li><a href="{{ route('user_view.hometest') }}"
                            class="text-gray-300 hover:text-[#c1bda4] transition-colors duration-300">Home</a></li>
                    <li><a href="{{ route('user_view.achievement') }}"
                            class="text-gray-300 hover:text-[#c1bda4] transition-colors duration-300">Achievements</a>
                    </li>
                    <li><a href="{{ route('user_view.product') }}"
                            class="text-[#c1bda4] relative after:content-[''] after:absolute after:-bottom-1 after:left-0 after:w-full after:h-0.5 after:bg-[#c1bda4]">Products</a></li>
                    <li><a href="{{ route('user_view.contact') }}"
                            class="text-gray-300 hover:text-[#c1bda4] transition-colors duration-300">Contact Us</a></li>
                    <li><a href="{{ route('user_view.report') }}"
                            class="text-gray-300 hover:text-[#c1bda4] transition-colors duration-300">Reports</a></li>
                </ul>
                <a href="{{ route('login') }}"
                    class="px-5 py-2 rounded-full border border-[#c1bda4] text-[#c1bda4] text-base font-semibold hover:bg-[#c1bda4] hover:text-[#0f172a] transition-all duration-300 shadow-lg hover:shadow-[#c1bda4]/20">
                    Login
                </a>
            </div>

            <!-- Mobile Menu Button -->
            <div class="md:hidden flex items-center">
                <button id="mobile-menu-btn"
                    class="text-white focus:outline-none p-2 rounded-md hover:bg-gray-800 transition">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16">
                        </path>
                    </svg>
                </button>
            </div>
        </nav>
    @endif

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

            @if(Str::startsWith(request()->query('source'), 'staff'))
                <ul class="space-y-6 flex-grow">
                    <li><a href="{{ route('staff_view.homestaff') }}" class="block text-lg font-medium text-gray-300 hover:text-[#c1bda4] transition-colors duration-300">Home</a></li>
                    <li><a href="{{ route('staff_view.achievement') }}" class="block text-lg font-medium text-gray-300 hover:text-[#c1bda4] transition-colors duration-300">Achievements</a></li>
                    <li><a href="{{ route('staff_view.product') }}" class="block text-lg font-medium text-[#c1bda4] transition-colors duration-300">Products</a></li>
                    <li><a href="{{ route('staff_view.contact') }}" class="block text-lg font-medium text-gray-300 hover:text-[#c1bda4] transition-colors duration-300">Contact</a></li>
                    <li><a href="{{ route('staff_view.report') }}" class="block text-lg font-medium text-gray-300 hover:text-[#c1bda4] transition-colors duration-300">Report</a></li>
                    <li><a href="{{ route('staff.archives') }}" class="block text-lg font-medium text-gray-300 hover:text-[#c1bda4] transition-colors duration-300">Archives</a></li>
                </ul>
                <div class="mt-auto border-t border-gray-700 pt-6">
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="w-full py-3 rounded-xl border border-red-500 text-red-500 text-lg font-semibold hover:bg-red-500 hover:text-white transition-all duration-300 shadow-lg">Logout</button>
                    </form>
                </div>
            @else
                <ul class="flex-grow space-y-4">
                    <li><a href="{{ route('user_view.hometest') }}" class="block px-4 py-3 rounded-lg text-gray-300 hover:bg-gray-800 transition">Home</a></li>
                    <li><a href="{{ route('user_view.achievement') }}" class="block px-4 py-3 rounded-lg text-gray-300 hover:bg-gray-800 transition">Achievements</a></li>
                    <li><a href="{{ route('user_view.product') }}" class="block px-4 py-3 rounded-lg text-[#c1bda4] bg-gray-800 transition">Products</a></li>
                    <li><a href="{{ route('user_view.contact') }}" class="block px-4 py-3 rounded-lg text-gray-300 hover:bg-gray-800 transition">Contact Us</a></li>
                    <li><a href="{{ route('user_view.report') }}" class="block px-4 py-3 rounded-lg text-gray-300 hover:bg-gray-800 transition">Reports</a></li>
                </ul>
                <div class="border-t border-gray-700 pt-6 mt-4">
                    <a href="{{ route('login') }}" class="block w-full text-center py-3 rounded-lg bg-[#c1bda4]/10 text-[#c1bda4] border border-[#c1bda4]/50 hover:bg-[#c1bda4] hover:text-[#0f172a] transition font-semibold">Login</a>
                </div>
            @endif
        </div>
    </div>


    <!-- Success Message -->
    @if(session('success'))
        <div id="success-alert" class="max-w-7xl mx-auto mt-6 px-4 transition-opacity duration-1000">
            <div class="p-4 bg-green-500/10 border border-green-500 text-green-500 rounded-lg text-center animate-pulse">
                {{ session('success') }}
            </div>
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

    <main class="pt-12 pb-20 px-4 sm:px-6 lg:px-8">
        <div class="max-w-7xl mx-auto space-y-6">
            <!-- Back Button -->
            <div>
                @php
                    $source = request()->query('source');

                    // 1. Default Defaults
                    if (auth('staff')->check()) {
                         $backRoute = route('staff_view.product');
                         $backLabel = 'Back';
                    } else {
                         $backRoute = route('user_view.product');
                         $backLabel = 'Back';
                    }

                    // 2. Strict Overrides based on Source
                    if ($source === 'user') {
                        $backRoute = route('user_view.product');
                        $backLabel = 'Back to Products';
                    } elseif ($source === 'user_home') {
                        $backRoute = route('user_view.hometest');
                        $backLabel = 'Back to Home';
                    } elseif ($source === 'staff_home') {
                        $backRoute = route('staff_view.homestaff');
                        $backLabel = 'Back to Home';
                    } elseif ($source === 'staff_products' || $source === 'staff') {
                        $backRoute = route('staff_view.product');
                        $backLabel = 'Back to Products';
                    }
                @endphp

                <a href="{{ $backRoute }}"
                    class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-gray-800 hover:bg-gray-700 text-gray-300 transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    {{ $backLabel }}
                </a>
            </div>

            <div class="max-w-5xl mx-auto">
                <div class="flex justify-between items-start mb-6">
                    <div>
                        @php
                            $badgeColor = '';
                            $badgeText = $product->category;
                            $cat = strtolower($product->category);

                            if (Str::contains($cat, 'final year') || Str::contains($cat, 'fyp')) {
                                $badgeColor = 'bg-blue-900 text-blue-200';
                                $badgeText = 'Final Year Project';
                            } elseif (Str::contains($cat, 'research') || Str::contains($cat, 'award')) {
                                $badgeColor = 'bg-green-900 text-green-200';
                                $badgeText = 'Research Project';
                            } elseif (Str::contains($cat, 'lecturer') || Str::contains($cat, 'teach')) {
                                $badgeColor = 'bg-purple-900 text-purple-200';
                                $badgeText = 'Subject Product';
                            } else {
                                $badgeColor = 'bg-blue-900 text-blue-200';
                                $badgeText = 'Final Year Project';
                            }
                        @endphp
                        <span class="{{ $badgeColor }} text-xs font-semibold px-3 py-1 rounded-full">
                            {{ $badgeText }}
                        </span>
                        <span class="ml-2 text-gray-400">{{ $product->date }}</span>
                    </div>
                    <span
                        class="{{ $product->status == 'Completed' ? 'text-green-400 border-green-400' : 'text-yellow-400 border-yellow-400' }} border px-3 py-1 rounded-full text-xs uppercase tracking-wider">
                        {{ $product->status }}
                    </span>
                </div>

                <h1 class="text-4xl md:text-5xl font-bold text-white mb-8">{{ $product->title }}</h1>

                <!-- Image -->
                <div class="rounded-2xl overflow-hidden shadow-2xl mb-12 aspect-video relative bg-gray-800">
                    @if($product->image)
                        <img src="{{ asset($product->image) }}" alt="{{ $product->title }}"
                            class="w-full h-full object-cover">
                    @else
                        <div class="flex items-center justify-center h-full text-gray-500">No Image Available</div>
                    @endif
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">
                    <!-- Main Content -->
                    <div class="lg:col-span-2 space-y-12">
                        <!-- Description Section -->
                        <div class="bg-gray-800/40 p-8 rounded-3xl border border-gray-700/50 shadow-sm relative overflow-hidden group">
                            <!-- Decorative blur -->
                            <div class="absolute -top-10 -right-10 w-32 h-32 bg-blue-500/10 rounded-full blur-3xl group-hover:bg-blue-500/20 transition-all duration-700"></div>
                            
                            <h3 class="text-2xl font-bold text-white mb-6 flex items-center">
                                <svg class="w-6 h-6 mr-3 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                </svg>
                                Project Description
                            </h3>
                            <div class="prose prose-lg prose-invert max-w-none">
                                <p class="text-gray-200 leading-relaxed text-justify whitespace-pre-line text-lg md:text-xl">
                                    {{ $product->full_description ?? $product->description }}
                                </p>
                            </div>
                        </div>

                        <!-- Technologies Section -->
                        <div class="bg-gray-800/40 p-8 rounded-3xl border border-gray-700/50 shadow-sm">
                            <h3 class="text-2xl font-bold text-white mb-6 flex items-center">
                                <svg class="w-6 h-6 mr-3 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"></path>
                                </svg>
                                Technologies Used
                            </h3>
                            <div class="flex flex-wrap gap-3">
                                @php
                                    $allTechs = [];
                                    $rawTechs = $product->technologies;

                                    if(is_array($rawTechs)) {
                                        foreach($rawTechs as $t) {
                                            if (is_string($t)) {
                                                 if (str_contains($t, ',')) {
                                                     foreach(explode(',', $t) as $s) $allTechs[] = trim($s);
                                                 } else {
                                                     $allTechs[] = trim($t);
                                                 }
                                            }
                                        }
                                    } elseif (is_string($rawTechs)) {
                                         foreach(explode(',', $rawTechs) as $s) $allTechs[] = trim($s);
                                    }
                                    
                                    $allTechs = array_unique(array_filter($allTechs));
                                @endphp

                                @if(count($allTechs) > 0)
                                    @foreach($allTechs as $tech)
                                        <div class="px-4 py-2 rounded-xl bg-gradient-to-br from-gray-700 to-gray-800 border border-gray-600/50 text-gray-200 text-sm font-semibold shadow-sm hover:scale-105 hover:border-gray-500 transition-all duration-300 cursor-default flex items-center">
                                            <span class="w-2 h-2 rounded-full bg-blue-400 mr-2 shadow-[0_0_8px_rgba(96,165,250,0.5)]"></span>
                                            {{ $tech }}
                                        </div>
                                    @endforeach
                                @else
                                    <span class="text-gray-500 italic">No technologies listed</span>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Sidebar -->
                    <div class="space-y-6">
                        <!-- Admin Actions -->
                        @if(request()->query('source') === 'staff')
                            <div class="bg-gray-800/80 p-6 rounded-2xl border border-gray-600 shadow-lg">
                                <h4
                                    class="text-sm font-bold text-white uppercase tracking-wider mb-4 border-b border-gray-600 pb-2">
                                    Staff Actions</h4>
                                <div class="space-y-3">
                                    <button onclick="document.getElementById('edit-product-modal').style.display='flex'"
                                        class="w-full bg-white text-gray-900 hover:bg-gray-200 font-bold py-3 px-4 rounded-xl transition-all duration-300 flex items-center justify-center gap-2 shadow-md">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z">
                                            </path>
                                        </svg>
                                        Edit Product
                                    </button>
                                    <form action="{{ route('staff.archive_product', $product->id) }}" method="POST"
                                        onsubmit="return confirm('Archive {{ $product->title }}?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="w-full bg-red-500/10 border border-red-500 text-red-400 hover:bg-red-500 hover:text-white font-bold py-3 px-4 rounded-xl transition-all duration-300 flex items-center justify-center gap-2">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4">
                                                </path>
                                            </svg>
                                            Archive Product
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @else
                            <!-- USER-ONLY Actions (Maybe nothing here, or a 'Share' button) -->
                        @endif

                        @if($product->demo_link)
                            <div class="bg-gray-800/50 p-6 rounded-2xl border border-gray-700">
                                <h3 class="text-xl font-bold text-white mb-6 flex items-center">
                                    <svg class="w-6 h-6 mr-3 text-pink-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"></path>
                                    </svg>
                                    Media
                                </h3>
                                <button onclick="openVideoModal('{{ asset($product->demo_link) }}')"
                                    class="w-full bg-blue-600 hover:bg-blue-700 text-white font-medium py-3 px-4 rounded-xl transition-all duration-300 flex items-center justify-center gap-2 group shadow-lg shadow-blue-900/20">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                                        stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    View Project Demo
                                </button>
                            </div>
                        @endif

                        <div class="bg-gray-800/50 p-6 rounded-2xl border border-gray-700">
                            <h3 class="text-xl font-bold text-white mb-6 flex items-center">
                                <svg class="w-6 h-6 mr-3 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                </svg>
                                Project Details
                            </h3>

                            <!-- Dynamic Researcher/Leader/Student -->
                            <div class="mb-4">
                                @php
                                    $researcherLabel = 'Researcher';
                                    $cat = strtolower($product->category ?? '');
                                    
                                    // Define Exclusive Group: PSM (FYP), PD (Diploma) and Workshop II
                                    $isPSMorWorkshopII = Str::contains($cat, 'fyp') || Str::contains($cat, 'final year') || Str::contains($cat, 'psm') || Str::contains($cat, 'diploma') || Str::contains($cat, 'workshop ii') || Str::contains($cat, 'workshop 2') || Str::contains($cat, 'pd');

                                    if (Str::contains($cat, 'fyp') || Str::contains($cat, 'workshop') || Str::contains($cat, 'psm') || Str::contains($cat, 'diploma') || Str::contains($cat, 'pd')) {
                                        $researcherLabel = 'Student';
                                    } elseif (Str::contains($cat, 'research')) {
                                        $researcherLabel = 'Project Leader';
                                    } elseif (Str::contains($cat, 'lecturer')) {
                                        $researcherLabel = 'Lecturer';
                                    }
                                @endphp
                                <p class="text-sm font-semibold text-gray-500 mb-2">{{ $researcherLabel }}</p>
                                <div class="flex items-center">
                                    <div
                                        class="w-10 h-10 bg-gray-700 rounded-full flex items-center justify-center mr-3 font-bold text-sm text-white">
                                        {{ $product->researcher_initials ?? substr($product->researcher, 0, 2) }}
                                    </div>
                                    <span class="text-white font-bold text-lg">{{ $product->researcher }}</span>
                                </div>
                            </div>

                            <!-- Matrix Number (Restricted) -->
                            @if($isPSMorWorkshopII && $product->matrix_number)
                                <div class="mb-4">
                                    <p class="text-sm font-semibold text-gray-500 mb-1">No. Matrik</p>
                                    <span class="text-white font-medium text-lg">{{ $product->matrix_number }}</span>
                                </div>
                            @endif

                            <!-- Semester (Restricted) -->
                            @if($isPSMorWorkshopII && $product->semester)
                                <div class="mb-4">
                                    <p class="text-sm font-semibold text-gray-500 mb-1">Semester</p>
                                    <span class="text-white font-medium text-lg">{{ $product->semester }}</span>
                                </div>
                            @endif

                            <!-- Supervisor (Restricted) -->
                            @if($isPSMorWorkshopII && $product->supervisor)
                                <div class="mb-4">
                                    <p class="text-sm font-semibold text-gray-500 mb-1">Supervisor</p>
                                    <span class="text-white font-medium text-lg">{{ $product->supervisor }}</span>
                                </div>
                            @endif

                            <!-- Department -->
                            @if($product->department)
                                <div class="mb-5">
                                    <p class="text-sm font-semibold text-gray-500 mb-1">Department</p>
                                    <span class="text-white font-medium text-lg">{{ $product->department }}</span>
                                </div>
                            @endif

                            <!-- Course (Restricted) -->
                            @if($isPSMorWorkshopII && $product->course)
                                <div class="mb-4">
                                    <p class="text-sm font-semibold text-gray-500 mb-1">Course</p>
                                    <span class="text-white font-medium text-lg">{{ $product->course }}</span>
                                </div>
                            @endif

                            <!-- Grant -->
                            @if(Str::contains(strtolower($product->category ?? ''), 'research'))
                                <div class="mb-4">
                                    <p class="text-sm font-semibold text-gray-500 mb-2">Grant Status</p>
                                    @if(($product->grant_type ?? 'No Grant') === 'Grant')
                                        <span class="text-green-400 border border-green-400 px-3 py-1 rounded text-sm font-medium">Funded Grant</span>
                                    @else
                                        <span class="text-gray-400 border border-gray-400 px-3 py-1 rounded text-sm font-medium">No Grant</span>
                                    @endif
                                </div>

                                @if(($product->grant_type ?? '') === 'Grant' && ($product->grant_number ?? ''))
                                    <div class="mb-4">
                                        <p class="text-sm font-semibold text-gray-500 mb-1">Grant No.</p>
                                        <span class="text-white font-medium text-lg">{{ $product->grant_number }}</span>
                                    </div>
                                @endif
                            @endif

                            <!-- Team Members -->
                            @if($product->contributors)
                                <div class="mb-6">
                                    <p class="text-sm font-semibold text-gray-500 mb-2">Team Members</p>
                                    <ul class="space-y-1">
                                        @foreach(explode(',', preg_replace('/^\d+\s*(Contributors|Team Members):\s*/i', '', $product->contributors)) as $member)
                                            @if(trim($member))
                                                <li class="flex items-center text-gray-300 text-base">
                                                    <span class="w-1.5 h-1.5 rounded-full bg-[#c1bda4] mr-2"></span>
                                                    {{ trim($member) }}
                                                </li>
                                            @endif
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            <!-- Reference/Link -->
                            @if($product->reference)
                                <div class="mb-4">
                                    <p class="text-sm font-semibold text-gray-500 mb-1">Reference</p>
                                    <a href="{{ $product->reference }}" target="_blank"
                                        class="text-blue-400 hover:underline text-base break-all">{{ $product->reference }}</a>
                                </div>
                            @endif

                            <!-- Related External Research -->
                            @if($product->related_research_external)
                                <div class="mb-4">
                                    <p class="text-sm font-semibold text-gray-500 mb-1">Related Research</p>
                                    <span class="text-gray-300 text-base">{{ $product->related_research_external }}</span>
                                </div>
                            @endif
                            
                            <!-- Source Link -->
                            @if($product->link)
                                <div class="mb-4">
                                    <p class="text-sm font-semibold text-gray-500 mb-1">Source Link</p>
                                    <a href="{{ $product->link }}" target="_blank"
                                        class="text-blue-400 hover:underline text-base break-all">{{ $product->link }}</a>
                                </div>
                            @endif

                            @if($product->github_link)
                                <div class="mt-4 pt-4 border-t border-gray-700">
                                    <a href="{{ $product->github_link }}" target="_blank"
                                        class="flex items-center text-sm text-blue-400 hover:text-blue-300 transition">
                                        <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 24 24">
                                            <path
                                                d="M12 0c-6.626 0-12 5.373-12 12 0 5.302 3.438 9.8 8.207 11.387.599.111.793-.261.793-.577v-2.234c-3.338.726-4.033-1.416-4.033-1.416-.546-1.387-1.333-1.756-1.333-1.756-1.089-.745.083-.729.083-.729 1.205.084 1.839 1.237 1.839 1.237 1.07 1.834 2.807 1.304 3.492.997.107-.775.418-1.305.762-1.604-2.665-.305-5.467-1.334-5.467-5.931 0-1.311.469-2.381 1.236-3.221-.124-.303-.535-1.524.117-3.176 0 0 1.008-.322 3.301 1.23.957-.266 1.983-.399 3.003-.404 1.02.005 2.047.138 3.006.404 2.291-1.552 3.297-1.23 3.297-1.23.653 1.653.242 2.874.118 3.176.77.84 1.235 1.911 1.235 3.221 0 4.609-2.807 5.624-5.479 5.921.43.372.823 1.102.823 2.222v3.293c0 .319.192.694.801.576 4.765-1.589 8.199-6.086 8.199-11.386 0-6.627-5.373-12-12-12z" />
                                        </svg>
                                        View on GitHub
                                    </a>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-[#0f172a] border-t border-gray-800 pt-16 pb-8 text-gray-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12 mb-12">
                <!-- Brand Section -->
                <div class="space-y-6">
                    <div class="flex items-center space-x-3">
                        <h2 class="text-2xl font-bold font-special text-white tracking-widest">
                            Gallery <span class="text-[#c1bda4]">Of</span> Ftmk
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
                                    class="mr-2">›</span> Reports</a></li>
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
                    <div class="w-full text-center">
                        <video id="videoPlayer" class="w-full max-h-[80vh] rounded-lg mx-auto" controls>
                            Your browser does not support the video tag.
                        </video>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Edit Product Modal (Copied from product.blade.php but pointing to this ID) -->
    <div id="edit-product-modal"
        class="modal fixed inset-0 z-50 hidden overflow-y-auto justify-center items-center backdrop-blur-sm bg-black/50">
        <div
            class="modal-content text-gray-800 max-w-2xl bg-white/95 backdrop-blur shadow-2xl border border-gray-200 rounded-xl p-8 w-full m-4">
            <div class="flex justify-between items-center mb-6 border-b pb-2">
                <h2 class="text-2xl font-bold text-gray-900">Edit Product</h2>
                <span class="cursor-pointer text-gray-500 hover:text-red-500 text-2xl transition"
                    onclick="document.getElementById('edit-product-modal').style.display='none'">&times;</span>
            </div>

            <form action="{{ route('staff.update_product', $product->id) }}" method="POST" enctype="multipart/form-data"
                class="space-y-4">
                @csrf
                @method('PUT')

                <!-- Category -->
                <div class="mb-4">
                    <label class="block text-sm font-bold mb-2 text-gray-700">Category</label>
                    <select name="category" id="edit_category" onchange="toggleCategoryFields('edit', this.value)"
                        class="w-full bg-gray-50 border border-gray-300 p-2.5 rounded-lg focus:ring-2 focus:ring-blue-500"
                        required>
                        <option value="Final Year Project" {{ $product->category == 'Final Year Project' ? 'selected' : '' }}>Final Year Project</option>
                        <option value="Workshop I/II" {{ $product->category == 'Workshop I/II' ? 'selected' : '' }}>
                            Workshop I/II</option>
                        <option value="Workshop II/II" {{ $product->category == 'Workshop II/II' ? 'selected' : '' }}>
                            Workshop II/II</option>
                        <option value="Research" {{ $product->category == 'Research' ? 'selected' : '' }}>Research Project
                        </option>
                        <option value="Subject Product" {{ $product->category == 'Subject Product' ? 'selected' : '' }}>
                            Subject Product</option>
                    </select>
                </div>

                <!-- Title -->
                <div>
                    <label class="block text-sm font-bold mb-1 text-gray-700">Title</label>
                    <input type="text" name="title" value="{{ $product->title }}"
                        class="w-full bg-gray-50 border border-gray-300 p-2.5 rounded-lg focus:ring-2 focus:ring-blue-500"
                        required>
                </div>

                <!-- Date -->
                <div>
                    <label class="block text-sm font-bold mb-1 text-gray-700">Date</label>
                    <input type="date" name="date" value="{{ $product->date }}"
                        class="w-full bg-gray-50 border border-gray-300 p-2.5 rounded-lg focus:ring-2 focus:ring-blue-500"
                        required>
                </div>

                <!-- Image & Video -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-bold mb-1 text-gray-700">Change Image (Optional)</label>
                        <input type="file" name="image"
                            class="w-full bg-gray-50 border border-gray-300 p-2.5 rounded-lg text-sm" accept="image/*">
                    </div>
                    <div>
                        <label class="block text-sm font-bold mb-1 text-gray-700">Change Video (Optional)</label>
                        <input type="file" name="demo_link"
                            class="w-full bg-gray-50 border border-gray-300 p-2.5 rounded-lg text-sm" accept="video/*">
                    </div>
                </div>

                <!-- Description -->
                <div>
                    <label class="block text-sm font-bold mb-1 text-gray-700">Short Description</label>
                    <textarea name="description"
                        class="w-full bg-gray-50 border border-gray-300 p-2.5 rounded-lg focus:ring-2 focus:ring-blue-500"
                        required>{{ $product->description }}</textarea>
                </div>

                <!-- Full Description -->
                <div>
                    <label class="block text-sm font-bold mb-1 text-gray-700">Full Description</label>
                    <textarea name="full_description"
                        class="w-full bg-gray-50 border border-gray-300 p-2.5 rounded-lg focus:ring-2 focus:ring-blue-500"
                        rows="3" required>{{ $product->full_description }}</textarea>
                </div>

                <!-- DYNAMIC FIELDS -->

                <!-- Course -->
                <div id="edit_course_div">
                    <label class="block text-sm font-bold mb-1 text-gray-700">Course</label>
                    <select name="course"
                        class="w-full bg-gray-50 border border-gray-300 p-2.5 rounded-lg focus:ring-2 focus:ring-blue-500">
                        <option value="">Select Course</option>

                        <option value="BITS" {{ $product->course == 'BITS' ? 'selected' : '' }}>BITS - Software
                            Engineering</option>
                        <option value="BITD" {{ $product->course == 'BITD' ? 'selected' : '' }}>BITD - Database Management
                        </option>
                        <option value="BITC" {{ $product->course == 'BITC' ? 'selected' : '' }}>BITC - Computer Networking
                        </option>
                        <option value="BITM" {{ $product->course == 'BITM' ? 'selected' : '' }}>BITM - Interactive Media
                        </option>
                        <option value="BITA" {{ $product->course == 'BITA' ? 'selected' : '' }}>BITA - Cloud Computing
                        </option>
                        <option value="BITE" {{ $product->course == 'BITE' ? 'selected' : '' }}>BITE - Game Technology
                        </option>
                        <option value="DCS" {{ $product->course == 'DCS' ? 'selected' : '' }}>DCS - Computer Science (Diploma)
                        </option>
                    </select>
                </div>

                <!-- Researcher/Lead/Lecturer -->
                <div>
                    <label class="block text-sm font-bold mb-1 text-gray-700" id="edit_researcher_label">Researcher
                        Name</label>
                    <input type="text" name="researcher" value="{{ $product->researcher }}"
                        class="w-full bg-gray-50 border border-gray-300 p-2.5 rounded-lg focus:ring-2 focus:ring-blue-500"
                        required>
                </div>

                <div class="mt-4" id="edit_matrix_div">
                    <label class="block text-sm font-bold mb-1 text-gray-700">No. Matrik</label>
                    <input type="text" name="matrix_number" value="{{ $product->matrix_number ?? '' }}"
                        class="w-full bg-gray-50 border border-gray-300 p-2.5 rounded-lg focus:ring-2 focus:ring-blue-500"
                        placeholder="e.g. B032110000">
                </div>

                <!-- Initials removed -->

                <!-- Supervisor -->
                <div id="edit_supervisor_div" class="hidden">
                    <label class="block text-sm font-bold mb-1 text-gray-700">Supervisor Name</label>
                    <input type="text" name="supervisor" value="{{ $product->supervisor }}"
                        class="w-full bg-gray-50 border border-gray-300 p-2.5 rounded-lg focus:ring-2 focus:ring-blue-500">
                </div>

                <!-- Department -->
                <div id="edit_department_div" class="hidden">
                    <label class="block text-sm font-bold mb-1 text-gray-700">Department</label>
                    <select name="department"
                        class="w-full bg-gray-50 border border-gray-300 p-2.5 rounded-lg focus:ring-2 focus:ring-blue-500">
                        <option value="">Select Department</option>
                        @foreach([
                                'Computer Networking',
                                'Database Management',
                                'Game Technology',
                                'Interactive Media',
                                'Software Development',
                                'Cloud Computing and Application'
                            ] as $dept)
                                        <option value="{{ $dept }}" {{ $product->department == $dept ? 'selected' : '' }}>{{ $dept }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Team Members (Dynamic) -->
                <div class="mb-4">
                    <label class="block text-sm font-bold mb-2 text-gray-700">Team Members</label>
                    <div id="detail_edit_team_members_container" class="space-y-2 mb-3">
                         <!-- Dynamic inputs populated via JS -->
                    </div>
                    <button type="button" onclick="addTeamMember('detail_edit')" 
                        class="inline-flex items-center text-sm font-bold text-blue-600 hover:text-blue-800 transition-colors">
                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                         Add Team Member
                    </button>
                    <input type="hidden" name="contributors" id="detail_edit_contributors_hidden" value="{{ $product->contributors }}">
                </div>

                <!-- Technologies -->
                <div>
                    <label class="block text-sm font-bold mb-1 text-gray-700">Technologies Used (JSON)</label>
                    <input type="text" name="technologies" value="{{ json_encode($product->technologies) }}"
                        class="w-full bg-gray-50 border border-gray-300 p-2.5 rounded-lg font-mono text-sm" required>
                </div>

                <!-- Status -->
                <div>
                    <label class="block text-sm font-bold mb-1 text-gray-700">Status</label>
                    <select name="status"
                        class="w-full bg-gray-50 border border-gray-300 p-2.5 rounded-lg focus:ring-2 focus:ring-blue-500">
                        <option value="Completed" {{ $product->status == 'Completed' ? 'selected' : '' }}>Completed
                        </option>
                        <option value="Ongoing" {{ $product->status == 'Ongoing' ? 'selected' : '' }}>Ongoing</option>
                    </select>
                </div>

                <!-- Video -->
                <div>
                    <label class="block text-sm font-bold mb-1 text-gray-700">Change Video (Optional)</label>
                    <input type="file" name="demo_link"
                        class="w-full bg-gray-50 border border-gray-300 p-2.5 rounded-lg text-sm" accept="video/*">
                    @if($product->demo_link)
                        <div class="mt-2 flex items-center">
                            <input type="checkbox" name="remove_video" id="detail_remove_video" value="1" class="w-4 h-4 text-red-600 bg-gray-100 border-gray-300 rounded focus:ring-red-500">
                            <label for="detail_remove_video" class="ml-2 text-sm font-medium text-red-600">Remove current video</label>
                        </div>
                    @endif
                </div>

                <!-- Github -->
                <div id="edit_github_div">
                    <label class="block text-sm font-bold mb-1 text-gray-700">GitHub Link (Optional)</label>
                    <input type="text" name="github_link" value="{{ $product->github_link }}"
                        class="w-full bg-gray-50 border border-gray-300 p-2.5 rounded-lg">
                </div>

                <!-- Grant -->
                <div id="edit_grant_div" class="hidden">
                    <label class="block text-sm font-bold mb-1 text-gray-700">Grant Status</label>
                    <select name="grant_type" onchange="toggleGrantNumber('edit', this.value)"
                        class="w-full bg-gray-50 border border-gray-300 p-2.5 rounded-lg focus:ring-2 focus:ring-blue-500">
                        <option value="No Grant" {{ $product->grant_type == 'No Grant' ? 'selected' : '' }}>No Grant
                        </option>
                        <option value="Grant" {{ $product->grant_type == 'Grant' ? 'selected' : '' }}>Under Grant</option>
                </select>
        </div>

        <div id="edit_grant_number_div" class="hidden mt-4 ml-4 border-l-2 border-blue-500 pl-4">
             <label class="block text-sm font-bold mb-1 text-gray-700">Grant No.</label>
             <input type="text" name="grant_number" value="{{ $product->grant_number ?? '' }}" class="w-full bg-gray-50 border border-gray-300 p-2.5 rounded-lg focus:ring-2 focus:ring-blue-500" placeholder="e.g. FRGS/1/2023/TK0/UTeM/02/1">
        </div>
        <!-- Reference -->
                <div id="edit_reference_div" class="hidden">
                    <label class="block text-sm font-bold mb-1 text-gray-700">Reference (Link/Paper)</label>
                    <textarea name="reference" placeholder="Link to website, paper, book, etc."
                                    class="w-full bg-gray-50 border border-gray-300 p-2.5 rounded-lg focus:ring-2 focus:ring-blue-500">{{ $product->reference }}</textarea>
                                        </div>
                        
                                        <!-- Related Research -->
                <div id="edit_related_research_div" class="hidden">
                    <label class="block text-sm font-bold mb-1 text-gray-700">Related Internal Research
                        (Optional)</label>
        <select name="related_research_id"
class="w-full bg-gray-50 border border-gray-300 p-2.5 rounded-lg">
<option value="">None</option>
<!-- Assuming we can pass $achievements to this view. If not, this might break. 
                  However, StaffHomeController::showProduct calls this view. 
                              I must update StaffHomeController::showProduct to pass $achievements! -->
                        @if(isset($achievements))
                            @foreach($achievements as $ach)
                                <option value="{{ $ach->id }}" {{ $product->related_research_id == $ach->id ? 'selected' : '' }}>
                                    {{ $ach->title }}
                                </option>
                            @endforeach
                        @endif
                    </select>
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

        // Ensure same logic as Staff Product Page
        // Toggle External/Internal Research Input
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

        window.toggleGrantNumber = function(mode, value) {
            const div = document.getElementById(mode + '_grant_number_div');
            if(div) {
                if(value === 'Grant') {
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

            const catLower = category.toLowerCase();

            if (catLower.includes('fyp') || catLower.includes('final year') || catLower.includes('workshop') || catLower.includes('diploma') || catLower.includes('pd') || catLower.includes('sarjana') || catLower.includes('psm') || catLower.includes('subject') || catLower.includes('lecturer')) {
                // Group 1: Student / Subject Product
                if (courseDiv) courseDiv.classList.remove('hidden');
                if (supervisorDiv) supervisorDiv.classList.remove('hidden');
                if (researcherLabel) researcherLabel.textContent = "Student Name";
                if (matrixDiv) matrixDiv.classList.remove('hidden');
            } else if (catLower.includes('research')) {
                // Group 2: Research
                if (departmentDiv) departmentDiv.classList.remove('hidden');
                if (grantDiv) {
                     grantDiv.classList.remove('hidden');
                     // Check logic for grant number vis
                     const grantSelect = document.querySelector(`select[name="grant_type"]`); // specific to detail page form structure
                     if(grantSelect && grantSelect.value === 'Grant') {
                        if (grantNumberDiv) grantNumberDiv.classList.remove('hidden');
                     }
                }
                if (referenceDiv) referenceDiv.classList.remove('hidden');
                if (researcherLabel) researcherLabel.textContent = "Leader Name"; // Or Project Leader
                if (githubDiv) githubDiv.classList.add('hidden'); // Hide GitHub for Research
            } else {
                // Fallback
                if (researcherLabel) researcherLabel.textContent = "Researcher Name";
            }
        };

        function openVideoModal(videoUrl) {
            const modal = document.getElementById('videoModal');
            const videoPlayer = document.getElementById('videoPlayer');
            if (videoUrl && videoUrl !== '' && videoUrl !== '{{ asset("") }}') {
                // Clear any existing source
                videoPlayer.innerHTML = '';
                videoPlayer.src = videoUrl;
                modal.classList.remove('hidden');
                modal.style.display = 'block'; // Force display if hidden class fails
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
            videoPlayer.removeAttribute('src'); // Clean up
            modal.classList.add('hidden');
            modal.style.display = 'none';
        }

        // Close modal on escape key
        document.addEventListener('keydown', function (event) {
            if (event.key === "Escape") {
                closeVideoModal();
                const editModal = document.getElementById('edit-product-modal');
                if (editModal && editModal.style.display !== 'none') {
                    editModal.style.display = 'none';
                }
            }
        });

        window.onclick = function (event) {
            if (event.target.classList.contains('modal')) {
                event.target.style.display = "none";
            }
        }

        // Initialize On Load for Detail Page
        document.addEventListener('DOMContentLoaded', function () {
            const editCat = document.getElementById('edit_category');
            if (editCat) {
                toggleCategoryFields('edit', editCat.value);
            }
            
            // Initialize Dynamic Team Members
            const initialContributors = document.getElementById('detail_edit_contributors_hidden');
            if(initialContributors && initialContributors.value) {
                let val = initialContributors.value;
                 // Remove prefix
                val = val.replace(/^\d+\s*(Contributors|Team Members):\s*/i, '');
                if(val.trim()) {
                    const members = val.split(',').map(s => s.trim());
                    members.forEach(m => addTeamMember('detail_edit', m));
                } else {
                     // optional: addTeamMember('detail_edit');
                }
            } else {
                // Initial empty state
                // addTeamMember('detail_edit');
            }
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