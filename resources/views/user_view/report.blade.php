<!DOCTYPE html>
<html lang="en" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FTMK Report</title>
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
    </style>
</head>

<body
    class="min-h-screen bg-[#0f172a] text-gray-300 flex flex-col font-sans selection:bg-[#c1bda4] selection:text-[#0f172a]">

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
                        class="text-gray-300 hover:text-[#c1bda4] transition-colors duration-300">Products</a></li>
                <li><a href="{{ route('user_view.contact') }}"
                        class="text-gray-300 hover:text-[#c1bda4] transition-colors duration-300">Contact Us</a></li>
                <li><a href="{{ route('user_view.report') }}"
                        class="text-[#c1bda4] relative after:content-[''] after:absolute after:-bottom-1 after:left-0 after:w-full after:h-0.5 after:bg-[#c1bda4] transition-all duration-300">Report</a>
                </li>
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
                Documentation
            </span>
            <h1 class="text-4xl md:text-5xl font-bold text-white mb-6 font-special tracking-tight">Report <span
                    class="text-gray-600">&</span> Analytics</h1>
            <p class="text-gray-400 text-lg max-w-2xl mx-auto leading-relaxed">
                Comprehensive insights into faculty achievements, financial breakdowns, and project milestones.
            </p>
        </div>



        <!-- Reports Grid -->
        <!-- Summary Cards Row -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-12 fade-in-section">
            <div class="p-6 rounded-2xl bg-[#1e293b]/60 border border-white/5 shadow-lg backdrop-blur-md">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-gray-300 font-medium tracking-wide">Total Products</h3>
                    <div class="p-2 bg-blue-500/10 rounded-lg text-blue-400">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10">
                            </path>
                        </svg>
                    </div>
                </div>
                <p class="text-3xl font-bold text-white">{{ $totalProducts }}</p>
                <p class="text-sm text-gray-400 mt-1">Listed in Gallery</p>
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
                <p class="text-sm text-gray-400 mt-1">
                    All Achievements
                </p>
            </div>


        </div>

        <!-- Charts Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-12 fade-in-section">

            <!-- Category Distribution -->
            <div class="bg-[#1e293b]/50 p-6 rounded-2xl border border-white/5 backdrop-blur-sm">
                <h3 class="text-xl font-bold text-white mb-6 flex items-center">
                    <span class="w-2 h-6 bg-blue-500 rounded-full mr-3"></span>
                    Products by Category
                </h3>
                <div class="relative h-72">
                    <canvas id="categoryChart"></canvas>
                </div>
            </div>

            <!-- Grant vs No Grant -->
            <div class="bg-[#1e293b]/50 p-6 rounded-2xl border border-white/5 backdrop-blur-sm">
                <h3 class="text-xl font-bold text-white mb-6 flex items-center">
                    <span class="w-2 h-6 bg-green-500 rounded-full mr-3"></span>
                    Grant Funding Status
                </h3>
                <div class="relative h-72 flex justify-center">
                    <canvas id="grantChart"></canvas>
                </div>
            </div>

            <!-- Department Distribution -->
            <div class="bg-[#1e293b]/50 p-6 rounded-2xl border border-white/5 backdrop-blur-sm lg:col-span-2">
                <h3 class="text-xl font-bold text-white mb-6 flex items-center">
                    <span class="w-2 h-6 bg-purple-500 rounded-full mr-3"></span>
                    Distribution by Department
                </h3>
                <div class="relative h-80">
                    <canvas id="deptChart"></canvas>
                </div>
            </div>

            <!-- Course Distribution -->
            <div class="bg-[#1e293b]/50 p-6 rounded-2xl border border-white/5 backdrop-blur-sm lg:col-span-2">
                <h3 class="text-xl font-bold text-white mb-6 flex items-center">
                    <span class="w-2 h-6 bg-orange-500 rounded-full mr-3"></span>
                    Distribution by Course
                </h3>
                <div class="relative h-96">
                    <canvas id="courseChart"></canvas>
                </div>
            </div>

        </div>

        <!-- JS for Charts -->
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script>
            // Common Base Options
            const baseOptions = {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        labels: {
                            color: '#f8fafc', // Bright white-blue
                            font: { family: 'Inter', size: 15, weight: '700' },
                            padding: 20
                        }
                    }
                }
            };

            // Axis Tick Styling (High Contrast)
            const axisStyles = {
                ticks: {
                    color: '#f8fafc',
                    font: { size: 14, weight: '600' },
                    padding: 10
                },
                grid: {
                    color: 'rgba(255, 255, 255, 0.45)', // Increased from 0.25 to 0.45 for brightness
                    lineWidth: 3, // Increased from 2 to 3 for clarity
                    borderColor: '#ffffff' // White axis border
                },
                border: {
                    color: '#ffffff' // White axis line
                }
            };

            // 1. Category Chart (Horizontal Bar)
            const catCtx = document.getElementById('categoryChart').getContext('2d');
            const catData = @json($prodByCategory);
            new Chart(catCtx, {
                type: 'bar',
                data: {
                    labels: catData.map(d => d.category || 'Unknown'),
                    datasets: [{
                        label: 'Products',
                        data: catData.map(d => Number(d.total)),
                        backgroundColor: '#3b82f6', // Solid Blue
                        borderColor: '#60a5fa',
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

            // 2. Grant Chart (Doughnut)
            const grantCtx = document.getElementById('grantChart').getContext('2d');
            new Chart(grantCtx, {
                type: 'doughnut',
                data: {
                    labels: ['Under Grant', 'No Grant'],
                    datasets: [{
                        data: [{{ $withGrant }}, {{ $noGrant }}],
                        backgroundColor: ['#10b981', '#ef4444'],
                        borderColor: 'rgba(255,255,255,0.1)',
                        borderWidth: 3
                    }]
                },
                options: {
                    ...baseOptions,
                    plugins: {
                        ...baseOptions.plugins,
                        legend: { position: 'bottom', labels: { color: '#eee', font: { size: 14 } } }
                    },
                    cutout: '70%'
                }
            });

            // 3. Department Chart (Vertical Bar)
            const deptCtx = document.getElementById('deptChart').getContext('2d');
            const deptData = @json($prodByDept);
            new Chart(deptCtx, {
                type: 'bar',
                data: {
                    labels: deptData.map(d => d.department || 'Unknown'),
                    datasets: [{
                        label: 'Products',
                        data: deptData.map(d => Number(d.total)),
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

            // 4. Course Chart (Horizontal Bar)
            const courseCtx = document.getElementById('courseChart').getContext('2d');
            const courseData = @json($prodByCourse);
            new Chart(courseCtx, {
                type: 'bar',
                data: {
                    labels: courseData.map(d => d.course || 'Unknown'),
                    datasets: [{
                        label: 'Products',
                        data: courseData.map(d => Number(d.total)),
                        backgroundColor: '#f97316', // Solid Orange
                        borderColor: '#fb923c',
                        borderWidth: 2,
                        borderRadius: 4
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
        </script>
    </main>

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