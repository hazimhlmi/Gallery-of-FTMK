<!DOCTYPE html>
<html lang="en" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FTMK Reports (Staff View)</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Special+Elite&display=swap"
        rel="stylesheet">
    <style>
        .font-special {
            font-family: 'Special Elite', cursive;
        }

        .report-card {
            transition: all 0.2s ease-in-out;
        }

        .report-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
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
            background-color: #1e293b;
            padding: 2rem;
            border-radius: 12px;
            max-width: 600px;
            width: 95%;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
    </style>
</head>

<body
    class="min-h-screen bg-[#0f172a] text-gray-300 flex flex-col font-sans selection:bg-[#c1bda4] selection:text-[#0f172a]">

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
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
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

    <!-- Main Content -->
    <main class="flex-grow container mx-auto px-4 py-16 max-w-6xl relative">
        <!-- Background Decor -->
        <div class="absolute top-0 right-0 w-96 h-96 bg-[#c1bda4]/5 rounded-full blur-3xl pointer-events-none -z-10">
        </div>
        <div class="absolute bottom-0 left-0 w-64 h-64 bg-blue-500/5 rounded-full blur-3xl pointer-events-none -z-10">
        </div>

        <!-- Hero Section -->
        <div class="mb-16 text-center fade-in-section">
            <span
                class="inline-block py-1 px-3 rounded-full bg-[#c1bda4]/10 border border-[#c1bda4]/20 text-[#c1bda4] text-xs font-bold tracking-widest uppercase mb-4">
                Staff Access
            </span>
            <h1 class="text-4xl md:text-5xl font-bold text-white mb-6 font-special tracking-tight">Financial <span
                    class="text-gray-600">&</span> Performance Reports</h1>
            <p class="text-gray-400 text-lg max-w-2xl mx-auto leading-relaxed">
                Access internal documentation, upload new reports, and review archival data.
            </p>
        </div>

        <!-- =========================
             SECTION I: CUSTOM ANALYTICS (MY STATS)
             ========================= -->
        <div class="mb-16 fade-in-section">
            <h2 class="text-2xl font-bold text-white mb-8 border-l-4 border-[#c1bda4] pl-4">My Analytics</h2>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                <!-- My Summary Card: Products -->
                <div
                    class="bg-[#1e293b]/60 p-8 rounded-2xl border border-white/5 shadow-lg backdrop-blur-md flex flex-col justify-center items-center text-center hover:border-[#c1bda4]/30 transition-all">
                    <div class="p-4 bg-[#c1bda4]/10 rounded-full text-[#c1bda4] mb-4">
                        <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                        </svg>
                    </div>
                    <p class="text-4xl font-bold text-white mb-2">{{ $myTotalProducts }}</p>
                    <p class="text-gray-300 font-medium tracking-wide">My Registered Products</p>
                </div>

                <!-- My Summary Card: Achievements -->
                <div
                    class="bg-[#1e293b]/60 p-8 rounded-2xl border border-white/5 shadow-lg backdrop-blur-md flex flex-col justify-center items-center text-center hover:border-purple-500/30 transition-all">
                    <div class="p-4 bg-purple-500/10 rounded-full text-purple-400 mb-4">
                        <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z">
                            </path>
                        </svg>
                    </div>
                    <p class="text-4xl font-bold text-white mb-2">{{ $myTotalAchievements }}</p>
                    <p class="text-gray-300 font-medium tracking-wide">My Achievements</p>
                </div>

                <!-- My Category Chart -->
                <div class="bg-[#1e293b]/50 p-6 rounded-2xl border border-white/5 backdrop-blur-sm lg:col-span-2">
                    <h3 class="text-lg font-bold text-white mb-4">My Products by Category</h3>
                    <div class="relative h-64">
                        <canvas id="myCategoryChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- =========================
             SECTION II: GLOBAL OVERVIEW
             ========================= -->
        <div class="fade-in-section">
            <h2 class="text-2xl font-bold text-white mb-8 border-l-4 border-blue-500 pl-4">Overview</h2>

            <!-- Global Summary Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-12">
                <div class="p-6 rounded-2xl bg-[#1e293b]/60 border border-white/5 shadow-lg backdrop-blur-md">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-gray-300 font-medium tracking-wide">Total Products</h3>
                        <div class="p-2 bg-blue-500/10 rounded-lg text-blue-400">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                            </svg>
                        </div>
                    </div>
                    <p class="text-3xl font-bold text-white">{{ $totalProducts }}</p>
                    <p class="text-sm text-gray-400 mt-1">All Products</p>
                </div>
                <div class="p-6 rounded-2xl bg-[#1e293b]/60 border border-white/5 shadow-lg backdrop-blur-md">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-gray-300 font-medium tracking-wide">Total Achievements</h3>
                        <div class="p-2 bg-purple-500/10 rounded-lg text-purple-400">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z">
                                </path>
                            </svg>
                        </div>
                    </div>
                    <p class="text-3xl font-bold text-white">{{ $totalAchievements }}</p>
                    <p class="text-sm text-gray-400 mt-1">All Achievements</p>
                </div>

            </div>

            <!-- Global Charts Grid -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-12">
                <!-- Global Category -->
                <div class="bg-[#1e293b]/50 p-6 rounded-2xl border border-white/5 backdrop-blur-sm">
                    <h3 class="text-lg font-bold text-white mb-4">All Products by Category</h3>
                    <div class="relative h-64">
                        <canvas id="globalCategoryChart"></canvas>
                    </div>
                </div>

                <!-- Global Grant -->
                <div class="bg-[#1e293b]/50 p-6 rounded-2xl border border-white/5 backdrop-blur-sm">
                    <h3 class="text-lg font-bold text-white mb-4">All Grant Status</h3>
                    <div class="relative h-64 flex justify-center">
                        <canvas id="grantChart"></canvas>
                    </div>
                </div>

                <!-- Global Dept -->
                <div class="bg-[#1e293b]/50 p-6 rounded-2xl border border-white/5 backdrop-blur-sm lg:col-span-2">
                    <h3 class="text-lg font-bold text-white mb-4">All Department Distribution</h3>
                    <div class="relative h-72">
                        <canvas id="deptChart"></canvas>
                    </div>
                </div>
            </div>

            <!-- =========================
                 SECTION III: COURSE ANALYTICS
                 ========================= -->
            <div class="fade-in-section mt-16">
                <h2 class="text-2xl font-bold text-white mb-8 border-l-4 border-emerald-500 pl-4">Course Analytics</h2>

                <!-- Combined Course Analytics -->
                <div class="bg-[#1e293b]/50 p-6 rounded-2xl border border-white/5 backdrop-blur-sm lg:col-span-2">
                    <h3 class="text-lg font-bold text-white mb-4">Course Comparison: Products vs Achievements</h3>
                    <div class="relative h-96">
                        <canvas id="combinedCourseChart"></canvas>
                    </div>
                </div>

                <!-- Course Summary Table -->
                <div class="bg-[#1e293b]/50 p-8 rounded-2xl border border-white/5 backdrop-blur-sm overflow-hidden">
                    <h3 class="text-xl font-bold text-white mb-6 flex items-center">
                        <svg class="w-6 h-6 mr-2 text-emerald-400" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
                        </svg>
                        Course Summary: Total Products
                    </h3>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="border-b border-white/10">
                                    <th
                                        class="py-4 px-4 text-emerald-400 font-semibold uppercase text-xs tracking-wider">
                                        Course Name</th>
                                    <th
                                        class="py-4 px-4 text-emerald-400 font-semibold uppercase text-xs tracking-wider text-center">
                                        Total Products</th>
                                    <th
                                        class="py-4 px-4 text-emerald-400 font-semibold uppercase text-xs tracking-wider text-right">
                                        Progress</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-white/5">
                                @foreach($prodByCourse as $course)
                                    <tr class="hover:bg-white/5 transition-colors group">
                                        <td class="py-4 px-4 text-white font-medium">{{ $course->course }}</td>
                                        <td class="py-4 px-4 text-center">
                                            <span
                                                class="inline-flex items-center justify-center px-3 py-1 rounded-full bg-emerald-500/10 text-emerald-400 font-bold">
                                                {{ $course->total }}
                                            </span>
                                        </td>
                                        <td class="py-4 px-4">
                                            <div class="w-full bg-gray-700 rounded-full h-2">
                                                @php
                                                    $percentage = ($totalProducts > 0) ? ($course->total / $totalProducts) * 100 : 0;
                                                @endphp
                                                <div class="bg-emerald-500 h-2 rounded-full"
                                                    style="width: {{ $percentage }}%"></div>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script>
            // Axis Tick Styling (High Contrast)
            const axisStyles = {
                ticks: {
                    color: '#f8fafc',
                    font: { size: 14, weight: '600', family: 'Inter' },
                    padding: 8
                },
                grid: {
                    color: 'rgba(255, 255, 255, 0.45)', // Brighter grid
                    lineWidth: 3, // Thicker lines
                    borderColor: '#ffffff' // White axis border
                },
                border: {
                    color: '#ffffff' // White axis line
                }
            };

            // Common Base Options
            const baseOptions = {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        labels: {
                            color: '#f8fafc',
                            font: { family: 'Inter', size: 15, weight: '700' },
                            padding: 20
                        }
                    }
                }
            };

            // === PERSONAL CHARTS ===

            // My Category
            const myCatCtx = document.getElementById('myCategoryChart').getContext('2d');
            const myCatData = @json($myProdByCategory);
            new Chart(myCatCtx, {
                type: 'bar',
                data: {
                    labels: myCatData.map(d => d.category),
                    datasets: [{
                        label: 'My Products',
                        data: myCatData.map(d => d.total),
                        backgroundColor: '#c1bda4', // Theme color (Solid)
                        borderColor: '#d4d1bc',
                        borderWidth: 2,
                        borderRadius: 6
                    }]
                },
                options: {
                    ...baseOptions,
                    indexAxis: 'y', // Horizontal
                    scales: {
                        x: { ...axisStyles, beginAtZero: true, ticks: { ...axisStyles.ticks, stepSize: 1 } },
                        y: { grid: { display: false }, ticks: axisStyles.ticks }
                    },
                    barPercentage: 0.8,
                    categoryPercentage: 0.9
                }
            });

            // === GLOBAL CHARTS ===

            // Global Category
            const globalCatCtx = document.getElementById('globalCategoryChart').getContext('2d');
            const globalCatData = @json($prodByCategory);
            new Chart(globalCatCtx, {
                type: 'bar',
                data: {
                    labels: globalCatData.map(d => d.category),
                    datasets: [{
                        label: 'Total Products',
                        data: globalCatData.map(d => d.total),
                        backgroundColor: '#3b82f6', // Solid Blue
                        borderColor: '#60a5fa',
                        borderWidth: 2,
                        borderRadius: 6
                    }]
                },
                options: {
                    ...baseOptions,
                    indexAxis: 'y', // Horizontal
                    scales: {
                        x: { ...axisStyles, beginAtZero: true, ticks: { ...axisStyles.ticks, stepSize: 1 } },
                        y: { grid: { display: false }, ticks: axisStyles.ticks }
                    },
                    barPercentage: 0.8,
                    categoryPercentage: 0.9
                }
            });

            // Grant Chart
            const grantCtx = document.getElementById('grantChart').getContext('2d');
            new Chart(grantCtx, {
                type: 'doughnut',
                data: {
                    labels: ['Under Grant', 'No Grant'],
                    datasets: [{
                        data: [{{ $withGrant }}, {{ $noGrant }}],
                        backgroundColor: ['#10b981', '#ef4444'], // Solid Green, Red
                        borderColor: 'rgba(255,255,255,0.1)',
                        borderWidth: 3
                    }]
                },
                options: {
                    ...baseOptions,
                    plugins: {
                        ...baseOptions.plugins,
                        legend: { position: 'right', labels: { color: '#f8fafc', font: { size: 15, weight: '600' } } }
                    },
                    cutout: '70%'
                }
            });

            // Dept Chart
            const deptCtx = document.getElementById('deptChart').getContext('2d');
            const deptData = @json($prodByDept);
            new Chart(deptCtx, {
                type: 'bar',
                data: {
                    labels: deptData.map(d => d.department),
                    datasets: [{
                        label: 'Total Products',
                        data: deptData.map(d => d.total),
                        backgroundColor: '#8b5cf6', // Solid Purple
                        borderColor: '#a78bfa',
                        borderWidth: 2,
                        borderRadius: 6
                    }]
                },
                options: {
                    ...baseOptions,
                    indexAxis: 'y',
                    scales: {
                        x: { ...axisStyles, beginAtZero: true, ticks: { ...axisStyles.ticks, stepSize: 1 } },
                        y: { grid: { display: false }, ticks: axisStyles.ticks }
                    },
                    barPercentage: 0.8,
                    categoryPercentage: 0.9
                }
            });

            // === COURSE ANALYTICS CHARTS ===

            // Combined Course Analytics
            const combinedCourseCtx = document.getElementById('combinedCourseChart').getContext('2d');
            const prodCourseData = @json($prodByCourse);
            const achCourseData = @json($achByCourse);

            new Chart(combinedCourseCtx, {
                type: 'bar',
                data: {
                    labels: prodCourseData.map(d => d.course),
                    datasets: [
                        {
                            label: 'Total Products',
                            data: prodCourseData.map(d => d.total),
                            backgroundColor: '#10b981', // Solid Emerald
                            borderColor: '#34d399',
                            borderWidth: 2,
                            borderRadius: 6
                        },
                        {
                            label: 'Total Achievements',
                            data: achCourseData.map(d => d.total),
                            backgroundColor: '#6366f1', // Solid Indigo
                            borderColor: '#818cf8',
                            borderWidth: 2,
                            borderRadius: 6
                        }
                    ]
                },
                options: {
                    ...baseOptions,
                    indexAxis: 'y', // Horizontal
                    scales: {
                        x: { ...axisStyles, beginAtZero: true, ticks: { ...axisStyles.ticks, stepSize: 1 } },
                        y: { grid: { display: false }, ticks: axisStyles.ticks }
                    },
                    barPercentage: 0.8,
                    categoryPercentage: 0.8
                }
            });
        </script>
    </main>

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

    <!-- Upload Modal (Minimalist) -->
    <div id="upload-modal" class="modal">
        <div class="modal-content relative">
            <span class="absolute top-4 right-4 text-gray-400 hover:text-white cursor-pointer"
                onclick="document.getElementById('upload-modal').style.display='none'">&times;</span>
            <h2 class="text-2xl font-bold text-white mb-6">Upload New Report</h2>

            <form class="space-y-4">
                <div>
                    <label class="block text-sm text-gray-400 mb-1">Report Title</label>
                    <input type="text"
                        class="w-full bg-[#0f172a] border border-gray-600 rounded p-2 text-white focus:border-[#c1bda4] focus:outline-none">
                </div>
                <div>
                    <label class="block text-sm text-gray-400 mb-1">Category</label>
                    <select
                        class="w-full bg-[#0f172a] border border-gray-600 rounded p-2 text-white focus:border-[#c1bda4] focus:outline-none">
                        <option>Financial</option>
                        <option>Annual</option>
                        <option>Student Performance</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm text-gray-400 mb-1">File</label>
                    <input type="file"
                        class="w-full bg-[#0f172a] border border-gray-600 rounded p-2 text-sm text-gray-300">
                </div>
                <div class="pt-4 flex justify-end gap-3">
                    <button type="button" onclick="document.getElementById('upload-modal').style.display='none'"
                        class="px-4 py-2 text-gray-400 hover:text-white">Cancel</button>
                    <button type="button"
                        class="px-4 py-2 bg-[#c1bda4] text-[#0f172a] font-bold rounded hover:bg-[#b3ac8e]">Upload</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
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

        // Close modal when clicking outside
        window.onclick = function (event) {
            if (event.target.classList.contains('modal')) {
                event.target.style.display = "none";
            }
        }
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
    <!-- Profile Modal -->
    <div id="profile-modal" class="modal">
        <div class="modal-content text-gray-800 max-w-md bg-white border-0 shadow-2xl rounded-2xl overflow-hidden p-0">
            <div class="bg-gray-900 px-6 py-6 text-white relative">
                <h2 class="text-xl font-bold flex items-center gap-2">
                    <svg class="w-6 h-6 text-[#c1bda4]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                    </svg>
                    Account Settings
                </h2>
                <p class="text-gray-400 text-xs mt-1">Manage your profile information</p>
                <button onclick="document.getElementById('profile-modal').style.display='none'" 
                    class="absolute top-6 right-6 text-gray-400 hover:text-white transition-colors">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
            
            <div class="p-8">
                <form action="{{ route('staff.update_profile') }}" method="POST" class="space-y-6">
                    @csrf
                    @method('PUT')
                    
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-2">Username</label>
                        <div class="relative group">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                                <svg class="h-4 w-4 text-gray-400 group-focus-within:text-[#c1bda4] transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                </svg>
                            </div>
                            <input type="text" name="username" value="{{ Auth::guard('staff')->user()->username }}"
                                class="w-full pl-10 bg-gray-50 border border-gray-200 p-3 rounded-xl focus:ring-2 focus:ring-[#c1bda4]/20 focus:border-[#c1bda4] transition-all outline-none text-sm font-medium"
                                required>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-2">Email Address</label>
                        <div class="relative group">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                                <svg class="h-4 w-4 text-gray-400 group-focus-within:text-[#c1bda4] transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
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
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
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