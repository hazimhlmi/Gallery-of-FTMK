<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $achievement->title }} - Gallery Details</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link
        href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&family=Special+Elite&display=swap"
        rel="stylesheet">
    <style>
        .font-special {
            font-family: 'Special Elite', cursive;
        }

        body {
            font-family: 'Outfit', sans-serif;
            background-color: #fafafa;
        }
    </style>
</head>

<body class="min-h-screen flex flex-col selection:bg-[#c1bda4] selection:text-white">

    <!-- Navbar -->
    @if(request()->query('source') === 'staff')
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
                            class="text-[#c1bda4] relative after:content-[''] after:absolute after:-bottom-1 after:left-0 after:w-full after:h-0.5 after:bg-[#c1bda4]">Achievements</a>
                    </li>
                    <li><a href="{{ route('staff_view.product') }}"
                            class="text-gray-300 hover:text-[#c1bda4] transition-colors duration-300">Products</a></li>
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
                            class="text-[#c1bda4] relative after:content-[''] after:absolute after:-bottom-1 after:left-0 after:w-full after:h-0.5 after:bg-[#c1bda4]">Achievements</a>
                    </li>
                    <li><a href="{{ route('user_view.product') }}"
                            class="text-gray-300 hover:text-[#c1bda4] transition-colors duration-300">Products</a></li>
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

            @if(request()->query('source') === 'staff')
                <ul class="space-y-6 flex-grow">
                    <li><a href="{{ route('staff_view.homestaff') }}" class="block text-lg font-medium text-gray-300 hover:text-[#c1bda4] transition-colors duration-300">Home</a></li>
                    <li><a href="{{ route('staff_view.achievement') }}" class="block text-lg font-medium text-[#c1bda4] transition-colors duration-300">Achievements</a></li>
                    <li><a href="{{ route('staff_view.product') }}" class="block text-lg font-medium text-gray-300 hover:text-[#c1bda4] transition-colors duration-300">Products</a></li>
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
                    <li><a href="{{ route('user_view.achievement') }}" class="block px-4 py-3 rounded-lg text-[#c1bda4] bg-gray-800 transition">Achievements</a></li>
                    <li><a href="{{ route('user_view.product') }}" class="block px-4 py-3 rounded-lg text-gray-300 hover:bg-gray-800 transition">Products</a></li>
                    <li><a href="{{ route('user_view.contact') }}" class="block px-4 py-3 rounded-lg text-gray-300 hover:bg-gray-800 transition">Contact Us</a></li>
                    <li><a href="{{ route('user_view.report') }}" class="block px-4 py-3 rounded-lg text-gray-300 hover:bg-gray-800 transition">Reports</a></li>
                </ul>
                <div class="border-t border-gray-700 pt-6 mt-4">
                    <a href="{{ route('login') }}" class="block w-full text-center py-3 rounded-lg bg-[#c1bda4]/10 text-[#c1bda4] border border-[#c1bda4]/50 hover:bg-[#c1bda4] hover:text-[#0f172a] transition font-semibold">Login</a>
                </div>
            @endif
        </div>
    </div>


    <!-- Main Content -->
    <main class="flex-grow container mx-auto px-4 py-8 md:py-16 max-w-6xl">
        <!-- Breadcrumb / Back -->
        <div class="mb-10">
            @php
                $source = request()->query('source');

                // 1. Defaults based on Auth
                $backRoute = auth('staff')->check() ? route('staff_view.achievement') : route('user_view.achievement');

                // 2. Strict Overrides based on Source
                if ($source === 'user') {
                    $backRoute = route('user_view.achievement');
                } elseif ($source === 'user_home') {
                    $backRoute = route('user_view.hometest');
                } elseif ($source === 'staff') {
                    $backRoute = route('staff_view.achievement');
                } elseif ($source === 'staff_home') {
                    $backRoute = route('staff_view.homestaff');
                }
            @endphp
            <a href="{{ $backRoute }}"
                class="group inline-flex items-center text-gray-400 hover:text-gray-900 font-medium transition-all duration-300 text-sm">
                <span
                    class="w-8 h-8 rounded-full bg-white border border-gray-200 flex items-center justify-center mr-3 group-hover:border-gray-400 transition-colors shadow-sm">
                    <svg class="w-4 h-4 text-gray-500 group-hover:text-gray-900" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7">
                        </path>
                    </svg>
                </span>
                Back
            </a>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-start">

            <!-- Left Column: Title & Logic -->
            <div class="lg:col-span-7 space-y-8">
                <!-- Header -->
                <div>
                    <span
                        class="inline-block py-1 px-3 rounded-full bg-[#c1bda4]/10 text-[#a39f88] text-xs font-bold uppercase tracking-widest mb-4 border border-[#c1bda4]/20">
                        Achievement
                    </span>
                    <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold text-gray-900 leading-tight mb-6">
                        {{ $achievement->title }}
                    </h1>
                    <div class="flex items-center text-gray-500 text-sm">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z">
                            </path>
                        </svg>
                        {{ \Carbon\Carbon::parse($achievement->date)->format('F d, Y') }}
                    </div>
                </div>

                <!-- Main Image -->
                <div
                    class="relative w-full aspect-[4/3] md:aspect-[16/9] rounded-2xl overflow-hidden shadow-2xl shadow-gray-200 group">
                    @if($achievement->image)
                        <img src="{{ asset($achievement->image) }}" alt="{{ $achievement->title }}"
                            class="w-full h-full object-contain bg-gray-100 transform md:group-hover:scale-105 transition-transform duration-700 ease-out">
                    @else
                        <div class="w-full h-full bg-gray-100 flex items-center justify-center text-gray-400">No Image
                            Available</div>
                    @endif
                </div>

                <!-- Content -->
                <div class="prose prose-xl prose-gray max-w-none text-gray-800">
                    <h3 class="text-2xl font-bold text-gray-900 mb-4">About this Achievement</h3>
                    <p class="text-gray-700 leading-relaxed text-lg text-justify">
                        {{ $achievement->description }}
                    </p>

                    @if($achievement->full_description)
                        <div
                            class="mt-10 p-8 bg-white rounded-2xl border border-gray-100 shadow-md relative overflow-hidden">
                            <div class="absolute top-0 left-0 w-1.5 h-full bg-[#c1bda4]"></div>
                            <h4 class="text-xl font-bold text-gray-900 mb-4">Detailed Impact & Context</h4>
                            <p class="text-gray-700 leading-relaxed text-lg text-justify">
                                {{ $achievement->full_description }}
                            </p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Right Column: Sidebar Info -->
            <div class="lg:col-span-5 space-y-8 sticky top-32">
                <div
                    class="bg-white p-8 rounded-3xl shadow-[0_20px_40px_-15px_rgba(0,0,0,0.05)] border border-gray-100">
                    <h3 class="text-xl font-bold text-gray-900 mb-6">Achievement Data</h3>

                    <div class="space-y-6">
                        @php
                            $isResearch = false;
                            $cat = strtolower($achievement->product->category ?? '');
                            if ($achievement->product && Str::contains($cat, 'research')) {
                                $isResearch = true;
                            }
                            $isPSMorWorkshopII = Str::contains($cat, 'fyp') || Str::contains($cat, 'final year') || Str::contains($cat, 'psm') || Str::contains($cat, 'workshop ii') || Str::contains($cat, 'workshop 2');
                        @endphp

                        @if(!$isResearch && $achievement->product && $achievement->product->researcher)
                             <div class="flex items-start">
                                <div class="flex-shrink-0 w-12 h-12 rounded-full bg-indigo-50 flex items-center justify-center text-indigo-500">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path d="M12 14l9-5-9-5-9 5 9 5z"></path>
                                        <path d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"></path>
                                    </svg>
                                </div>
                                <div class="ml-4">
                                    <p class="text-sm font-bold text-gray-500 uppercase tracking-wider mb-1">Student Name</p>
                                    <p class="text-lg font-semibold text-gray-900">{{ $achievement->product->researcher }}</p>
                                </div>
                            </div>
                        @endif

                        @if(!$isResearch && $achievement->product && $achievement->product->matrix_number)
                             <div class="flex items-start">
                                <div class="flex-shrink-0 w-12 h-12 rounded-full bg-indigo-50 flex items-center justify-center text-indigo-500">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2"></path>
                                    </svg>
                                </div>
                                <div class="ml-4">
                                    <p class="text-sm font-bold text-gray-500 uppercase tracking-wider mb-1">Matrix Number</p>
                                    <p class="text-lg font-semibold text-gray-900">{{ $achievement->product->matrix_number }}</p>
                                </div>
                            </div>
                        @endif

                        @if($achievement->supervisor)
                            <div class="flex items-start">
                                <div
                                    class="flex-shrink-0 w-12 h-12 rounded-full bg-[#c1bda4]/20 flex items-center justify-center text-[#9c9883]">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                    </svg>
                                </div>
                                <div class="ml-4">
                                    <p class="text-sm font-bold text-gray-500 uppercase tracking-wider mb-1">
                                        {{ $isResearch ? 'Co-Researcher' : 'Supervisor' }}
                                    </p>
                                    <p class="text-lg font-semibold text-gray-900">{{ $achievement->supervisor }}</p>
                                </div>
                            </div>
                        @endif
                        @php
                            $course = $achievement->course ?? ($achievement->product->course ?? null);
                        @endphp

                        @if($isPSMorWorkshopII && $course)
                            <div class="flex items-start">
                                <div
                                    class="flex-shrink-0 w-12 h-12 rounded-full bg-blue-50 flex items-center justify-center text-blue-400">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253">
                                        </path>
                                    </svg>
                                </div>
                                <div class="ml-4">
                                    <p class="text-sm font-bold text-gray-500 uppercase tracking-wider mb-1">
                                        Course</p>
                                    <p class="text-lg font-semibold text-gray-900">{{ $course }}</p>
                                </div>
                            </div>
                        @endif

                        @if($achievement->product && $achievement->product->contributors)
                            <div class="flex items-start">
                                <div class="flex-shrink-0 w-12 h-12 rounded-full bg-green-50 flex items-center justify-center text-green-600">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                                    </svg>
                                </div>
                                <div class="ml-4">
                                    <p class="text-sm font-bold text-gray-500 uppercase tracking-wider mb-2">{{ $isResearch ? 'Co-Researcher' : 'Team Members' }}</p>
                                    <ul class="space-y-1">
                                        @foreach(explode(',', trim(preg_replace(['/^\d*\s*Team Members:\s*/i'], '', $achievement->product->contributors))) as $member)
                                            @if(trim($member))
                                                <li class="flex items-center text-lg font-semibold text-gray-900">
                                                    <span class="w-1.5 h-1.5 rounded-full bg-[#c1bda4] mr-2"></span>
                                                    {{ trim($member) }}
                                                </li>
                                            @endif
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                        @endif

                        @if($achievement->level)
                            <div class="flex items-start">
                                <div
                                    class="flex-shrink-0 w-12 h-12 rounded-full bg-yellow-50 flex items-center justify-center text-yellow-500">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M11.48 3.499a.562.562 0 011.04 0l2.125 5.111a.563.563 0 00.475.345l5.518.442c.499.04.701.663.321.988l-4.204 3.602a.563.563 0 00-.182.557l1.285 5.385a.562.562 0 01-.84.61l-4.725-2.885a.563.563 0 00-.586 0L6.982 20.54a.562.562 0 01-.84-.61l1.285-5.386a.562.562 0 00-.182-.557l-4.204-3.602a.563.563 0 01.321-.988l5.518-.442a.563.563 0 00.475-.345L11.48 3.5z">
                                        </path>
                                    </svg>
                                </div>
                                <div class="ml-4">
                                    <p class="text-sm font-bold text-gray-500 uppercase tracking-wider mb-1">
                                        Achievement Level</p>
                                    <p class="text-lg font-semibold text-gray-900">{{ $achievement->level }}</p>
                                </div>
                            </div>
                        @endif

                        @if($achievement->course)
                            <div class="flex items-start">
                                <div
                                    class="flex-shrink-0 w-12 h-12 rounded-full bg-blue-50 flex items-center justify-center text-blue-400">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253">
                                        </path>
                                    </svg>
                                </div>
                                <div class="ml-4">
                                    <p class="text-sm font-bold text-gray-500 uppercase tracking-wider mb-1">
                                        Course</p>
                                    <p class="text-lg font-semibold text-gray-900">{{ $achievement->course }}</p>
                                </div>
                            </div>
                        @endif

                        <div class="flex items-start">
                            <div
                                class="flex-shrink-0 w-12 h-12 rounded-full bg-purple-50 flex items-center justify-center text-purple-400">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z">
                                    </path>
                                </svg>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm font-bold text-gray-500 uppercase tracking-wider mb-1">Date
                                </p>
                                <p class="text-lg font-semibold text-gray-900">
                                    {{ \Carbon\Carbon::parse($achievement->date)->format('F d, Y') }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Share / Action (Optional) -->
               
            </div>

        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-[#0f172a] border-t border-gray-800 pt-16 pb-8 text-gray-300 mt-16">
        <div class="max-w-[1600px] mx-auto px-4 sm:px-6 lg:px-8">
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