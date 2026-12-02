<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | FTMK Gallery</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }

        .hover-lift {
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .hover-lift:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
        }

        .fade-out {
            opacity: 0;
            pointer-events: none;
        }

        /* Toast Container */
        #toast-container {
            position: fixed;
            top: 24px;
            right: 24px;
            z-index: 9999;
            display: flex;
            flex-direction: column;
            gap: 12px;
            pointer-events: none;
        }

        .toast-item {
            min-width: 380px;
            max-width: 500px;
            background: white;
            border-radius: 14px;
            padding: 20px;
            box-shadow: 0 15px 35px -5px rgba(0, 0, 0, 0.15), 0 10px 15px -6px rgba(0, 0, 0, 0.1);
            display: flex;
            align-items: center;
            gap: 16px;
            pointer-events: auto;
            border: 1px solid rgba(0,0,0,0.05);
            animation: toast-in 0.4s cubic-bezier(0.16, 1, 0.3, 1);
            transition: all 0.3s ease;
        }

        @keyframes toast-in {
            from { transform: translateX(100%); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }

        .toast-item.exit {
            transform: translateX(100%);
            opacity: 0;
        }

        .toast-success { border-left: 4px solid #10b981; }
        .toast-error { border-left: 4px solid #ef4444; }
    </style>
</head>

<body class="bg-gray-50 text-gray-900">

    <!-- Navbar -->
    <nav class="bg-white border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <h1 class="text-xl font-bold text-gray-900">Admin Dashboard</h1>
                </div>
                <div class="flex items-center">
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit"
                            class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-lg text-white bg-red-600 hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 transition-all shadow-sm">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                            </svg>
                            Logout
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <!-- Toast Container -->
    <div id="toast-container"></div>

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

        <script>
            function showToast(message, type = 'success') {
                const container = document.getElementById('toast-container');
                const toast = document.createElement('div');
                toast.className = `toast-item toast-${type}`;
                
                const icon = type === 'success' 
                    ? '<svg class="w-6 h-6 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>'
                    : '<svg class="w-6 h-6 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>';

                toast.innerHTML = `
                    <div class="flex-shrink-0">${icon.replace('w-6 h-6', 'w-8 h-8')}</div>
                    <div class="flex-grow">
                        <p class="text-base font-bold text-gray-900">${type.charAt(0).toUpperCase() + type.slice(1)}</p>
                        <p class="text-sm text-gray-600 mt-1">${message}</p>
                    </div>
                    <button onclick="this.parentElement.classList.add('exit'); setTimeout(() => this.parentElement.remove(), 300)" class="text-gray-400 hover:text-gray-600 ml-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                `;

                container.appendChild(toast);

                setTimeout(() => {
                    toast.classList.add('exit');
                    setTimeout(() => toast.remove(), 300);
                }, 5000);
            }

            // Trigger PHP Session Toasts
            @if(session('success')) showToast("{{ session('success') }}", 'success'); @endif
            @if(session('error')) showToast("{{ session('error') }}", 'error'); @endif
            @if($errors->any()) 
                @foreach($errors->all() as $error)
                    showToast("{{ $error }}", 'error');
                @endforeach
            @endif
        </script>

        <!-- 1. Statistics Section -->
        <h2 class="text-lg font-semibold text-gray-800 mb-6">Visitor Analytics</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-6 mb-12">
            <!-- Today -->
            <div
                class="bg-white p-6 rounded-xl shadow-sm border border-gray-200 hover-lift flex flex-col justify-between h-full">
                <div>
                    <p class="text-sm font-medium text-gray-500 mb-1">Visitors Today</p>
                    <p class="text-3xl font-bold text-gray-900 tracking-tight">{{ $today }}</p>
                </div>
                <div class="mt-4 flex items-center text-xs text-green-600 font-medium">
                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                    </svg>
                    <span>Tracked by session</span>
                </div>
            </div>
            <!-- Week -->
            <div
                class="bg-white p-6 rounded-xl shadow-sm border border-gray-200 hover-lift flex flex-col justify-between h-full">
                <div>
                    <p class="text-sm font-medium text-gray-500 mb-1">This Week</p>
                    <p class="text-3xl font-bold text-gray-900 tracking-tight">{{ $week }}</p>
                </div>
            </div>
            <!-- Month -->
            <div
                class="bg-white p-6 rounded-xl shadow-sm border border-gray-200 hover-lift flex flex-col justify-between h-full">
                <div>
                    <p class="text-sm font-medium text-gray-500 mb-1">This Month</p>
                    <p class="text-3xl font-bold text-gray-900 tracking-tight">{{ $month }}</p>
                </div>
            </div>
            <!-- Year -->
            <div
                class="bg-white p-6 rounded-xl shadow-sm border border-gray-200 hover-lift flex flex-col justify-between h-full">
                <div>
                    <p class="text-sm font-medium text-gray-500 mb-1">This Year</p>
                    <p class="text-3xl font-bold text-gray-900 tracking-tight">{{ $year }}</p>
                </div>
            </div>
            <!-- Total Active Staff -->
            <!-- Total Active Staff -->
            <div onclick="document.getElementById('staffModal').classList.remove('hidden')"
                class="bg-gray-900 p-6 rounded-xl shadow-sm border border-gray-800 cursor-pointer hover:bg-gray-800 transition-colors group relative">
                <p class="text-sm text-gray-400 mb-1 group-hover:text-gray-300">Active Staff</p>
                <p class="text-3xl font-bold text-white">{{ $activeStaff }}</p>
                <div class="absolute top-6 right-6 text-gray-600 group-hover:text-gray-400">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                    </svg>
                </div>
            </div>
        </div>

        <!-- 1.5 Visitor Analytics Chart -->
        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200 mb-12">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-lg font-semibold text-gray-800" id="chartTitle">Registration Trend (Last 30 Days)</h2>
                <div class="flex space-x-2 bg-gray-100 p-1 rounded-lg">
                    <button onclick="updateChart('day')" id="btn-day"
                        class="px-3 py-1.5 text-xs font-medium rounded-md shadow-sm bg-white text-gray-900 transition-all">Daily</button>
                    <button onclick="updateChart('week')" id="btn-week"
                        class="px-3 py-1.5 text-xs font-medium rounded-md text-gray-500 hover:text-gray-900 transition-all">Weekly</button>
                    <button onclick="updateChart('year')" id="btn-year"
                        class="px-3 py-1.5 text-xs font-medium rounded-md text-gray-500 hover:text-gray-900 transition-all">Monthly</button>
                </div>
            </div>
            <div class="relative w-full h-80">
                <canvas id="visitorChart"></canvas>
            </div>
        </div>

        <script>
            // Data from Controller
            const dataDay = {
                labels: {!! json_encode($chartLabels) !!},
                data: {!! json_encode($chartData) !!}
            };
            const dataWeek = {
                labels: {!! json_encode($chartLabelsWeek) !!},
                data: {!! json_encode($chartDataWeek) !!}
            };
            const dataYear = {
                labels: {!! json_encode($chartLabelsYear) !!},
                data: {!! json_encode($chartDataYear) !!}
            };

            const ctx = document.getElementById('visitorChart').getContext('2d');
            let currentChartConfig = {
                labels: dataDay.labels,
                data: dataDay.data
            };

            const visitorChart = new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: currentChartConfig.labels,
                    datasets: [{
                        label: 'New Visitors',
                        data: currentChartConfig.data,
                        backgroundColor: 'rgba(79, 70, 229, 0.2)',
                        borderColor: 'rgba(79, 70, 229, 1)',
                        borderWidth: 1,
                        borderRadius: 4,
                        barThickness: 'flex',
                        maxBarThickness: 30
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: {
                        y: { beginAtZero: true, grid: { color: 'rgba(0, 0, 0, 0.15)', lineWidth: 1.5 }, border: { display: true, color: '#111827', width: 2 }, ticks: { precision: 0, font: { size: 14 } } },
                        x: { grid: { display: true, color: 'rgba(0, 0, 0, 0.05)', lineWidth: 1 }, border: { display: true, color: '#111827', width: 2 }, ticks: { font: { size: 14 } } }
                    }
                }
            });

            function updateChart(mode) {
                // Update Buttons
                ['day', 'week', 'year'].forEach(m => {
                    const btn = document.getElementById(`btn-${m}`);
                    if (m === mode) {
                        btn.classList.add('bg-white', 'text-gray-900', 'shadow-sm');
                        btn.classList.remove('text-gray-500');
                    } else {
                        btn.classList.remove('bg-white', 'text-gray-900', 'shadow-sm');
                        btn.classList.add('text-gray-500');
                    }
                });

                // Update Title
                const titles = {
                    'day': 'Registration Trend (Last 30 Days)',
                    'week': 'Registration Trend (Last 12 Weeks)',
                    'year': 'Registration Trend (Last 12 Months)'
                };
                document.getElementById('chartTitle').textContent = titles[mode];

                // Update Chart Data
                if (mode === 'day') {
                    visitorChart.data.labels = dataDay.labels;
                    visitorChart.data.datasets[0].data = dataDay.data;
                } else if (mode === 'week') {
                    visitorChart.data.labels = dataWeek.labels;
                    visitorChart.data.datasets[0].data = dataWeek.data;
                } else if (mode === 'year') {
                    visitorChart.data.labels = dataYear.labels;
                    visitorChart.data.datasets[0].data = dataYear.data;
                } visitorChart.update();
            }
        </script>

        <!-- 2. Operational Insights (Admin specific) -->
        <div class="mb-12">
            <h2 class="text-xl font-bold text-gray-900 mb-8 flex items-center">
                <span class="w-2 h-8 bg-indigo-600 rounded-full mr-3"></span>
                Operational Insights
            </h2>

            <!-- Operational Summary Cards -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 hover-lift group">
                    <div class="flex items-center justify-between mb-4">
                        <div
                            class="p-3 bg-blue-50 rounded-xl text-blue-600 group-hover:bg-blue-600 group-hover:text-white transition-all">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10">
                                </path>
                            </svg>
                        </div>
                        <span class="text-xs font-bold text-blue-600 bg-blue-50 px-2 py-1 rounded-full">Total
                            Content</span>
                    </div>
                    <p class="text-gray-500 text-sm font-medium">All Products</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $totalProductsCount }}</p>
                </div>
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 hover-lift group">
                    <div class="flex items-center justify-between mb-4">
                        <div
                            class="p-3 bg-indigo-50 rounded-xl text-indigo-600 group-hover:bg-indigo-600 group-hover:text-white transition-all">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z">
                                </path>
                            </svg>
                        </div>
                        <span
                            class="text-xs font-bold text-indigo-600 bg-indigo-50 px-2 py-1 rounded-full">Recognition</span>
                    </div>
                    <p class="text-gray-500 text-sm font-medium">Achievements</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $totalAchievementsCount }}</p>
                </div>
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 hover-lift group cursor-pointer"
                    onclick="showTab('products'); window.scrollTo(0, document.body.scrollHeight);">
                    <div class="flex items-center justify-between mb-4">
                        <div
                            class="p-3 bg-red-50 rounded-xl text-red-600 group-hover:bg-red-600 group-hover:text-white transition-all">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                                </path>
                            </svg>
                        </div>
                        <span class="text-xs font-bold text-red-600 bg-red-50 px-2 py-1 rounded-full">System
                            Health</span>
                    </div>
                    <p class="text-gray-500 text-sm font-medium">Archived Items (Soft Deleted)</p>
                    <p class="text-2xl font-bold text-gray-900">
                        {{ count($archivedProducts) + count($archivedAchievements) }}
                    </p>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-8">
                <!-- Content Growth Chart -->
                <div class="lg:col-span-2 bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="font-bold text-gray-900">Content Growth Activity</h3>
                        <div class="flex items-center space-x-4">
                            <div class="flex items-center text-xs text-gray-500">
                                <span class="w-3 h-3 bg-indigo-500 rounded-full mr-1.5"></span> Products
                            </div>
                            <div class="flex items-center text-xs text-gray-500">
                                <span class="w-3 h-3 bg-emerald-500 rounded-full mr-1.5"></span> Achievements
                            </div>
                        </div>
                    </div>
                    <div class="h-80 w-full">
                        <canvas id="growthChart"></canvas>
                    </div>
                </div>

                <!-- Portfolio Mix -->
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex flex-col items-center">
                    <h3 class="font-bold text-gray-900 w-full mb-6">Content Portfolio Mix</h3>
                    <div class="h-64 w-full relative">
                        <canvas id="contentMixChart"></canvas>
                    </div>
                    <div class="mt-4 text-center">
                        <p class="text-sm font-semibold text-gray-700">Products vs Achievements</p>
                    </div>
                </div>
            </div>

            <!-- Top Contributors Bar Chart -->
            <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100">
                <div class="flex items-center justify-between mb-8">
                    <div>
                        <h3 class="text-xl font-bold text-gray-900">Staff Contribution Performance</h3>
                        <p class="text-sm text-gray-500 mt-1">Measuring activity by upload volume per staff member</p>
                    </div>
                </div>
                <div class="h-80 w-full">
                    <canvas id="staffActivityChart"></canvas>
                </div>
            </div>
        </div>

        <!-- NEW: Carousel Management Section (Admin) -->
        <div class="mb-12">
            <h2 class="text-xl font-bold text-gray-900 mb-6 flex items-center">
                <span class="w-2 h-8 bg-blue-600 rounded-full mr-3"></span>
                Carousel Management
            </h2>

            <!-- Banner -->
            <div
                class="bg-gray-100 py-6 px-8 rounded-2xl border border-gray-200 mb-8 flex flex-col md:flex-row justify-between items-center gap-4">
                <div>
                    <h3 class="text-lg font-bold text-gray-900">Homepage Banner Control</h3>
                    <p class="text-sm text-gray-500">Add or edit images displayed in the main website carousel</p>
                </div>
                <button onclick="openAddSlideModal()"
                    class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-8 rounded-lg shadow-lg transition transform hover:scale-105 flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    Add New Slide
                </button>
            </div>

            <!-- Dynamic Slider with Admin Controls -->
            <div
                class="relative w-full bg-white rounded-3xl shadow-xl overflow-hidden h-[300px] md:h-[450px] border border-gray-100">
                <div class="carousel-container flex transition-transform duration-700 ease-in-out h-full"
                    id="carousel-inner">
                    @forelse ($slides as $index => $slide)
                        <div class="carousel-slide min-w-full h-full relative group overflow-hidden">
                            <!-- Main Image (Full Cover) -->
                            <img src="{{ asset($slide->image) }}" alt="Carousel Slide"
                                class="w-full h-full object-cover shadow-2xl transition-transform duration-700 group-hover:scale-105">

                            <!-- Slide Management Overlay -->
                            <div
                                class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-all duration-300 flex items-center justify-center gap-4 backdrop-blur-[2px] z-20">
                                <button onclick="openEditSlideModal({{ json_encode($slide) }})"
                                    class="p-4 bg-blue-600 hover:bg-blue-700 text-white rounded-full shadow-lg transform translate-y-4 group-hover:translate-y-0 transition-all duration-300">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                                    </svg>
                                </button>

                                <form action="{{ route('admin.archive_slide', $slide->id) }}" method="POST"
                                    onsubmit="return confirm('Archive this slide?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="p-4 bg-yellow-600 hover:bg-yellow-700 text-white rounded-full shadow-lg transform translate-y-4 group-hover:translate-y-0 transition-all duration-300 delay-75">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4" />
                                        </svg>
                                    </button>
                                </form>

                                <form action="{{ route('admin.destroy_slide', $slide->id) }}" method="POST"
                                    onsubmit="return confirm('PERMANENTLY DELETE this slide?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="p-4 bg-red-600 hover:bg-red-700 text-white rounded-full shadow-lg transform translate-y-4 group-hover:translate-y-0 transition-all duration-300 delay-150">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                    </button>
                                </form>
                            </div>
                        </div>
                    @empty
                        <div
                            class="carousel-slide min-w-full h-full relative flex items-center justify-center bg-gray-50 text-gray-400 font-medium">
                            <p>No active slides. Click "Add New Slide" to begin.</p>
                        </div>
                    @endforelse
                </div>

                <!-- Navigation -->
                @if(count($slides) > 1)
                    <button id="admin-prev-button"
                        class="absolute top-1/2 left-6 -translate-y-1/2 p-3 bg-white/90 hover:bg-white rounded-full shadow-lg z-20 transition text-gray-800">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                        </svg>
                    </button>
                    <button id="admin-next-button"
                        class="absolute top-1/2 right-6 -translate-y-1/2 p-3 bg-white/90 hover:bg-white rounded-full shadow-lg z-20 transition text-gray-800">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                    </button>
                @endif
            </div>
        </div>

        <script>
            // Initialize Operational Charts
            document.addEventListener('DOMContentLoaded', function () {
                // Shared Options (High Legibility for Light Theme)
                const commonChartOptions = {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: {
                                color: 'rgba(0, 0, 0, 0.2)', // Darker grid lines
                                lineWidth: 2 // Solid width
                            },
                            border: { display: true, color: '#111827', width: 2 },
                            ticks: {
                                precision: 0,
                                color: '#111827', // Darker text (Slate 900)
                                font: { size: 14, weight: '700' } // Bolder font
                            }
                        },
                        x: {
                            grid: { display: true, color: 'rgba(0, 0, 0, 0.1)', lineWidth: 1 },
                            border: { display: true, color: '#111827', width: 2 },
                            ticks: {
                                color: '#111827', // Darker text
                                font: { size: 14, weight: '700' }
                            }
                        }
                    }
                };

                // 1. Content Growth Area Chart
                const growthCtx = document.getElementById('growthChart').getContext('2d');
                new Chart(growthCtx, {
                    type: 'line',
                    data: {
                        labels: {!! json_encode($chartLabels) !!},
                        datasets: [
                            {
                                label: 'Products',
                                data: {!! json_encode($productTrend) !!},
                                borderColor: '#4f46e5', // Indigo
                                backgroundColor: 'rgba(79, 70, 229, 0.15)',
                                fill: true, tension: 0.4, borderWidth: 6, pointRadius: 4, pointHoverRadius: 10
                            },
                            {
                                label: 'Achievements',
                                data: {!! json_encode($achievementTrend) !!},
                                borderColor: '#10b981', // Emerald
                                backgroundColor: 'rgba(16, 185, 129, 0.15)',
                                fill: true, tension: 0.4, borderWidth: 6, pointRadius: 4, pointHoverRadius: 10
                            }
                        ]
                    },
                    options: {
                        ...commonChartOptions,
                        scales: {
                            ...commonChartOptions.scales,
                            y: {
                                ...commonChartOptions.scales.y,
                                grid: {
                                    ...commonChartOptions.scales.y.grid,
                                    display: true
                                }
                            }
                        }
                    }
                });

                // 2. Staff Activity Chart (Top Contributors)
                const staffCtx = document.getElementById('staffActivityChart').getContext('2d');
                const staffData = {!! json_encode($topContributors) !!};

                if (staffData.length > 0 && staffData.some(s => s.total > 0)) {
                    new Chart(staffCtx, {
                        type: 'bar',
                        data: {
                            labels: staffData.map(s => s.name),
                            datasets: [{
                                label: 'Total Contributions',
                                data: staffData.map(s => s.total),
                                backgroundColor: [
                                    '#4f46e5', '#10b981', '#f59e0b', '#ef4444', '#8b5cf6'
                                ],
                                borderColor: 'rgba(255,255,255,0.2)',
                                borderWidth: 1,
                                borderRadius: 8,
                                barThickness: 32
                            }]
                        },
                        options: {
                            ...commonChartOptions,
                            indexAxis: 'y',
                            plugins: {
                                ...commonChartOptions.plugins,
                                tooltip: {
                                    backgroundColor: '#1f2937',
                                    titleFont: { size: 16, weight: 'bold' },
                                    bodyFont: { size: 14 },
                                    padding: 12,
                                    borderRadius: 8
                                }
                            },
                            scales: {
                                x: {
                                    beginAtZero: true,
                                    grid: {
                                        color: 'rgba(0, 0, 0, 0.2)',
                                        lineWidth: 2
                                    },
                                    border: { display: true, color: '#111827', width: 2 },
                                    ticks: {
                                        precision: 0,
                                        color: '#111827',
                                        font: { size: 13, weight: '700' }
                                    }
                                },
                                y: {
                                    grid: { display: false },
                                    border: { display: true, color: '#111827', width: 2 },
                                    ticks: {
                                        color: '#111827',
                                        font: { weight: '700', size: 14 }
                                    }
                                }
                            }
                        }
                    });
                } else {
                    staffCtx.font = "14px Inter";
                    staffCtx.fillStyle = "#9ca3af";
                    staffCtx.textAlign = "center";
                    staffCtx.fillText("No contribution data yet", staffCtx.canvas.width / 2, staffCtx.canvas.height / 2);
                }

                // 3. Content Mix (Doughnut)
                const mixCtx = document.getElementById('contentMixChart').getContext('2d');
                new Chart(mixCtx, {
                    type: 'doughnut',
                    data: {
                        labels: ['Products', 'Achievements'],
                        datasets: [{
                            data: [{{ $totalProductsCount }}, {{ $totalAchievementsCount }}],
                            backgroundColor: ['#4f46e5', '#10b981'],
                            hoverOffset: 15,
                            borderWidth: 0
                        }]
                    },
                    options: {
                        cutout: '75%',
                        plugins: { legend: { display: false } }
                    }
                });
            });
        </script>

        <!-- Management Section: Categories, Courses, Departments -->
        <div class="mb-12">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-lg font-semibold text-gray-800">System Configuration</h2>
                <button onclick="openAddCategoryModal()"
                    class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-lg hover:bg-indigo-700 transition shadow-sm">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    New Entry
                </button>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Product Categories -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 flex flex-col h-full overflow-hidden">
                    <div class="p-4 border-b border-gray-100 bg-gray-50 flex justify-between items-center">
                        <h3 class="font-bold text-gray-900 text-sm flex items-center">
                            <span class="w-2 h-2 rounded-full bg-blue-500 mr-2"></span>
                            Product Categories
                        </h3>
                        <span
                            class="text-xs font-semibold text-gray-500 bg-gray-200 px-2 py-0.5 rounded-full">{{ count($productCategories) }}</span>
                    </div>
                    <div class="p-2 overflow-y-auto max-h-[350px] custom-scrollbar flex-grow">
                        @forelse($productCategories as $cat)
                            <div
                                class="flex items-center justify-between p-3 rounded-lg hover:bg-gray-50 transition-colors group border-b border-gray-50 last:border-0">
                                <span class="text-sm text-gray-700 font-medium">{{ $cat->name }}</span>
                                <div class="flex space-x-1 opacity-0 group-hover:opacity-100 transition-opacity">
                                    <button
                                        onclick="openEditCategoryModal('{{ $cat->id }}', '{{ $cat->name }}', '{{ $cat->type }}')"
                                        class="p-1.5 text-gray-400 hover:text-blue-600 hover:bg-blue-50 rounded-md transition-all">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none"
                                            viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                        </svg>
                                    </button>
                                    <button
                                        onclick="confirmDelete('{{ route('admin.destroy_category', $cat->id) }}', '{{ $cat->name }}')"
                                        class="p-1.5 text-gray-400 hover:text-red-600 hover:bg-red-50 rounded-md transition-all">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none"
                                            viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                    </button>
                                </div>
                            </div>
                        @empty
                            <p class="text-xs text-gray-400 text-center py-8">No categories found</p>
                        @endforelse
                    </div>
                </div>

                <!-- Courses -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 flex flex-col h-full overflow-hidden">
                    <div class="p-4 border-b border-gray-100 bg-gray-50 flex justify-between items-center">
                        <h3 class="font-bold text-gray-900 text-sm flex items-center">
                            <span class="w-2 h-2 rounded-full bg-indigo-500 mr-2"></span>
                            Academic Courses
                        </h3>
                        <span
                            class="text-xs font-semibold text-gray-500 bg-gray-200 px-2 py-0.5 rounded-full">{{ count($courseCategories) }}</span>
                    </div>
                    <div class="p-2 overflow-y-auto max-h-[350px] custom-scrollbar flex-grow">
                        @forelse($courseCategories as $cat)
                            <div
                                class="flex items-center justify-between p-3 rounded-lg hover:bg-gray-50 transition-colors group border-b border-gray-50 last:border-0">
                                <span class="text-sm text-gray-700 font-medium">{{ $cat->name }}</span>
                                <div class="flex space-x-1 opacity-0 group-hover:opacity-100 transition-opacity">
                                    <button
                                        onclick="openEditCategoryModal('{{ $cat->id }}', '{{ $cat->name }}', '{{ $cat->type }}')"
                                        class="p-1.5 text-gray-400 hover:text-blue-600 hover:bg-blue-50 rounded-md transition-all">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none"
                                            viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                        </svg>
                                    </button>
                                    <button
                                        onclick="confirmDelete('{{ route('admin.destroy_category', $cat->id) }}', '{{ $cat->name }}')"
                                        class="p-1.5 text-gray-400 hover:text-red-600 hover:bg-red-50 rounded-md transition-all">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none"
                                            viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                    </button>
                                </div>
                            </div>
                        @empty
                            <p class="text-xs text-gray-400 text-center py-8">No courses found</p>
                        @endforelse
                    </div>
                </div>

                <!-- Departments -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 flex flex-col h-full overflow-hidden">
                    <div class="p-4 border-b border-gray-100 bg-gray-50 flex justify-between items-center">
                        <h3 class="font-bold text-gray-900 text-sm flex items-center">
                            <span class="w-2 h-2 rounded-full bg-teal-500 mr-2"></span>
                            Departments
                        </h3>
                        <span
                            class="text-xs font-semibold text-gray-500 bg-gray-200 px-2 py-0.5 rounded-full">{{ count($departmentCategories) }}</span>
                    </div>
                    <div class="p-2 overflow-y-auto max-h-[350px] custom-scrollbar flex-grow">
                        @forelse($departmentCategories as $cat)
                            <div
                                class="flex items-center justify-between p-3 rounded-lg hover:bg-gray-50 transition-colors group border-b border-gray-50 last:border-0">
                                <span class="text-sm text-gray-700 font-medium">{{ $cat->name }}</span>
                                <div class="flex space-x-1 opacity-0 group-hover:opacity-100 transition-opacity">
                                    <button
                                        onclick="openEditCategoryModal('{{ $cat->id }}', '{{ $cat->name }}', '{{ $cat->type }}')"
                                        class="p-1.5 text-gray-400 hover:text-blue-600 hover:bg-blue-50 rounded-md transition-all">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none"
                                            viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                        </svg>
                                    </button>
                                    <button
                                        onclick="confirmDelete('{{ route('admin.destroy_category', $cat->id) }}', '{{ $cat->name }}')"
                                        class="p-1.5 text-gray-400 hover:text-red-600 hover:bg-red-50 rounded-md transition-all">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none"
                                            viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                    </button>
                                </div>
                            </div>
                        @empty
                            <p class="text-xs text-gray-400 text-center py-8">No departments found</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        <!-- 3. Register Staff -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-8 mb-12 relative overflow-hidden">
            <!-- Subtle Background Element -->
            <div class="absolute -right-12 -top-12 w-48 h-48 bg-gray-50 rounded-full border border-gray-100"></div>

            <div class="relative flex flex-col md:flex-row md:items-start gap-8">
                <div class="md:w-1/3">
                    <h2 class="text-2xl font-bold text-gray-900 mb-3">Register New User</h2>

                    <!-- Search Card -->
                    <div class="bg-indigo-50 rounded-xl p-4 border border-indigo-100 mb-6 shadow-sm">
                        <label
                            class="block text-xs font-bold text-indigo-900 mb-2 uppercase tracking-wide flex items-center">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                            Find Whitelisted Staff
                        </label>
                        <div class="relative">
                            <input type="text" id="whitelistSearchInput" onkeyup="filterWhitelist()"
                                placeholder="Search by Name, ID or Email..."
                                class="w-full py-2.5 px-4 rounded-lg border-indigo-200 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-200 transition-all text-sm outline-none shadow-sm"
                                autocomplete="off">

                            <!-- Dropdown Results -->
                            <div id="whitelistDropdown"
                                class="hidden absolute top-full left-0 w-full bg-white border border-gray-100 rounded-lg shadow-xl mt-1 max-h-60 overflow-y-auto custom-scrollbar z-50">
                                <ul id="whitelistResults" class="divide-y divide-gray-50">
                                    <!-- Results populated by JS -->
                                </ul>
                            </div>
                        </div>
                        <p class="text-xs text-indigo-600 mt-2">Click a result to auto-fill the form.</p>
                    </div>

                    <p class="text-gray-500 text-sm leading-relaxed mb-6">Whitelisting a new staff member to the system.
                        This allows them to create an account using their official Staff ID and IC number.</p>

                    <div class="flex items-center p-4 bg-gray-50 rounded-xl border border-gray-200">
                        <div
                            class="w-10 h-10 rounded-full bg-indigo-500 flex items-center justify-center text-white mr-4 flex-shrink-0 animate-pulse">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 9v3m0 0v3m0-3h3m-3 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-xs font-bold text-indigo-900 uppercase tracking-wider">Quick Note</p>
                            <p class="text-xs text-indigo-700">Ensure all ID info matches HR records.</p>
                        </div>
                    </div>
                </div>

                <div class="md:w-2/3">
                    <form action="{{ route('admin.store_staff') }}" method="POST"
                        class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        @csrf
                        <input type="hidden" name="is_edit" id="is_edit" value="0">
                        <div class="col-span-2">
                            <label class="block text-xs font-bold text-gray-700 mb-1.5 uppercase tracking-wide">Full
                                Name</label>
                            <input type="text" name="name" id="regName" required placeholder="Full Name as per IC"
                                value="{{ old('name') }}"
                                class="w-full rounded-xl border-gray-200 shadow-sm focus:border-indigo-500 focus:ring-4 focus:ring-indigo-50 transition-all border p-3.5 text-base">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-1.5 uppercase tracking-wide">Staff
                                ID</label>
                            <input type="text" name="staff_number" id="regStaffNumber" required placeholder="e.g. 05432"
                                value="{{ preg_replace('/[^a-zA-Z0-9]/', '', old('staff_number', '')) }}"
                                oninput="this.value = this.value.replace(/[^a-zA-Z0-9]/g, '')"
                                class="w-full rounded-xl border-gray-200 shadow-sm focus:border-indigo-500 focus:ring-4 focus:ring-indigo-50 transition-all border p-3.5 text-base">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-1.5 uppercase tracking-wide">IC
                                Number</label>
                            <input type="text" name="ic_number" id="regIcNumber" required
                                placeholder="e.g. 981020045432" value="{{ old('ic_number', '') }}"
                                class="w-full rounded-xl border-gray-200 shadow-sm focus:border-indigo-500 focus:ring-4 focus:ring-indigo-50 transition-all border p-3.5 text-base">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-1.5 uppercase tracking-wide">Phone
                                Number</label>
                            <input type="text" name="phone_number" id="regPhoneNumber" required
                                placeholder="e.g. 012-3456789" value="{{ old('phone_number', '') }}"
                                class="w-full rounded-xl border-gray-200 shadow-sm focus:border-indigo-500 focus:ring-4 focus:ring-indigo-50 transition-all border p-3.5 text-base">
                        </div>
                        <div>
                            <label
                                class="block text-xs font-bold text-gray-700 mb-1.5 uppercase tracking-wide">Email</label>
                            <input type="email" name="email" id="regEmail" required placeholder="official@utem.edu.my"
                                value="{{ old('email') }}" pattern=".+@utem\.edu\.my"
                                title="Please use an official @utem.edu.my email address"
                                class="w-full rounded-xl border-gray-200 shadow-sm focus:border-indigo-500 focus:ring-4 focus:ring-indigo-50 transition-all border p-3.5 text-base">
                        </div>
                        <div class="col-span-2 flex justify-end mt-2 gap-3">
                            <button type="button" id="regResetBtn" onclick="resetStaffForm()"
                                class="hidden px-6 py-3 bg-gray-100 text-gray-600 font-bold rounded-xl hover:bg-gray-200 transition-all active:scale-95">
                                Cancel Edit
                            </button>
                            <button type="submit" id="regSubmitBtn"
                                class="px-8 py-3.5 bg-gray-900 text-white font-bold rounded-xl hover:bg-black transition-all shadow-lg hover:shadow-indigo-200/50 transform hover:-translate-y-0.5 active:scale-95">
                                Add User    
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- 3.5 Contact Information Settings -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-8 mb-12 relative overflow-hidden">
            <div class="flex justify-between items-center mb-6">
                <div>
                    <h2 class="text-xl font-bold text-gray-900">Contact Page Settings</h2>
                    <p class="text-sm text-gray-500 mt-1">Manage public facing contact information for Admin and
                        Developer.</p>
                </div>
            </div>

            <form action="{{ route('admin.update_contact') }}" method="POST">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <!-- Admin Column -->
                    <div class="bg-gray-50 p-6 rounded-xl border border-gray-100">
                        <h3 class="font-bold text-gray-900 mb-4 flex items-center">
                            <span class="w-2 h-6 bg-blue-500 rounded-full mr-2"></span>
                            Admin Contact
                        </h3>
                        <div class="space-y-4">
                            <div>
                                <label class="block text-xs font-bold text-gray-700 mb-1 uppercase">Name</label>
                                <input type="text" name="admin_name"
                                    value="{{ $settings['admin_name'] ?? 'Rosmiza Wahida' }}"
                                    class="w-full rounded-xl border-gray-300 text-base p-3.5 focus:ring-blue-500 focus:border-blue-500 border shadow-sm transition-all">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-700 mb-1 uppercase">Phone</label>
                                <input type="text" name="admin_phone" value="{{ $settings['admin_phone'] ?? '' }}"
                                    placeholder="+60 13-954 1403"
                                    class="w-full rounded-xl border-gray-300 text-base p-3.5 focus:ring-blue-500 focus:border-blue-500 border shadow-sm transition-all">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-700 mb-1 uppercase">Email</label>
                                <input type="email" name="admin_email"
                                    value="{{ $settings['admin_email'] ?? 'rosmiza@utem.edu.my' }}"
                                    pattern=".+@utem\.edu\.my" title="Please use an official @utem.edu.my email address"
                                    class="w-full rounded-xl border-gray-300 text-base p-3.5 focus:ring-blue-500 focus:border-blue-500 border shadow-sm transition-all">
                            </div>
                        </div>
                    </div>

                    <!-- Developer Column -->
                    <div class="bg-gray-50 p-6 rounded-xl border border-gray-100">
                        <h3 class="font-bold text-gray-900 mb-4 flex items-center">
                            <span class="w-2 h-6 bg-indigo-500 rounded-full mr-2"></span>
                            Developer Contact
                        </h3>
                        <div class="space-y-4">
                            <div>
                                <label class="block text-xs font-bold text-gray-700 mb-1 uppercase">Name</label>
                                <input type="text" name="dev_name" value="{{ $settings['dev_name'] ?? 'Hazim Hilmi' }}"
                                    class="w-full rounded-xl border-gray-300 text-base p-3.5 focus:ring-indigo-500 focus:border-indigo-500 border shadow-sm transition-all">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-700 mb-1 uppercase">Phone</label>
                                <input type="text" name="dev_phone" value="{{ $settings['dev_phone'] ?? '' }}"
                                    placeholder="+60 13-954 1403"
                                    class="w-full rounded-xl border-gray-300 text-base p-3.5 focus:ring-indigo-500 focus:border-indigo-500 border shadow-sm transition-all">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-700 mb-1 uppercase">Email</label>
                                <input type="email" name="dev_email"
                                    value="{{ $settings['dev_email'] ?? 'hilmihazim47@gmail.com' }}"
                                    class="w-full rounded-xl border-gray-300 text-base p-3.5 focus:ring-indigo-500 focus:border-indigo-500 border shadow-sm transition-all">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-6 flex justify-end">
                    <button type="submit"
                        class="px-8 py-3.5 bg-gray-900 text-white font-bold rounded-xl hover:bg-black transition-all shadow-lg hover:shadow-indigo-200/50 transform hover:-translate-y-0.5 active:scale-95">
                        Save Contact Settings
                    </button>
                </div>
            </form>
        </div>

        <!-- 4. Archive Management -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <h2 class="text-lg font-semibold text-gray-800 mb-6">Archives & Trash</h2>

            <div class="border-b border-gray-200 mb-6">
                <nav class="-mb-px flex space-x-8" aria-label="Tabs">
                    <button onclick="showTab('products')"
                        class="tab-btn border-indigo-500 text-indigo-600 whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm"
                        data-tab="products">
                        Products ({{ count($archivedProducts) }})
                    </button>
                    <button onclick="showTab('achievements')"
                        class="tab-btn border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm"
                        data-tab="achievements">
                        Achievements ({{ count($archivedAchievements) }})
                    </button>
                    <button onclick="showTab('carousel')"
                        class="tab-btn border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm"
                        data-tab="carousel">
                        Carousel Slides ({{ count($archivedSlides) }})
                    </button>
                </nav>
            </div>

            <!-- Products Tab -->
            <div id="tab-products" class="tab-content block">
                @if($archivedProducts->isEmpty())
                    <p class="text-gray-500 text-sm">No archived products.</p>
                @else
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th scope="col"
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Name</th>
                                    <th scope="col"
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Deleted At</th>
                                    <th scope="col"
                                        class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Actions</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @foreach($archivedProducts as $item)
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                            <div class="flex items-center">
                                                @if($item->image)
                                                    <img src="{{ asset($item->image) }}" alt=""
                                                        class="h-10 w-10 object-cover rounded-md mr-3 border border-gray-200 shadow-sm">
                                                @else
                                                    <div
                                                        class="h-10 w-10 bg-gray-100 rounded-md mr-3 flex items-center justify-center text-gray-400 text-xs border border-gray-200">
                                                        No</div>
                                                @endif
                                                <span>{{ $item->title }}</span>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            {{ $item->deleted_at->format('d M Y, H:i') }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium space-x-2">
                                            <form
                                                action="{{ route('admin.restore_archive', ['type' => 'product', 'id' => $item->id]) }}"
                                                method="POST" class="inline">
                                                @csrf
                                                <button type="submit"
                                                    class="inline-flex items-center px-3 py-1.5 border border-transparent text-xs font-medium rounded-md text-indigo-700 bg-indigo-100 hover:bg-indigo-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-colors">
                                                    Restore
                                                </button>
                                            </form>
                                            <form
                                                action="{{ route('admin.destroy_archive', ['type' => 'product', 'id' => $item->id]) }}"
                                                method="POST" class="inline" onsubmit="return confirm('Permanently delete?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                    class="inline-flex items-center px-3 py-1.5 border border-transparent text-xs font-medium rounded-md text-red-700 bg-red-100 hover:bg-red-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 transition-colors">
                                                    Delete
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>

            <!-- Achievements Tab -->
            <div id="tab-achievements" class="tab-content hidden">
                @if($archivedAchievements->isEmpty())
                    <p class="text-gray-500 text-sm">No archived achievements.</p>
                @else
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th scope="col"
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Title</th>
                                    <th scope="col"
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Deleted At</th>
                                    <th scope="col"
                                        class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Actions</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @foreach($archivedAchievements as $item)
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                            <div class="flex items-center">
                                                @if($item->image)
                                                    <img src="{{ asset($item->image) }}" alt=""
                                                        class="h-10 w-10 object-cover rounded-md mr-3 border border-gray-200 shadow-sm">
                                                @else
                                                    <div
                                                        class="h-10 w-10 bg-gray-100 rounded-md mr-3 flex items-center justify-center text-gray-400 text-xs border border-gray-200">
                                                        No</div>
                                                @endif
                                                <span>{{ $item->title }}</span>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            {{ $item->deleted_at->format('d M Y, H:i') }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium space-x-2">
                                            <form
                                                action="{{ route('admin.restore_archive', ['type' => 'achievement', 'id' => $item->id]) }}"
                                                method="POST" class="inline">
                                                @csrf
                                                <button type="submit"
                                                    class="inline-flex items-center px-3 py-1.5 border border-transparent text-xs font-medium rounded-md text-indigo-700 bg-indigo-100 hover:bg-indigo-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-colors">
                                                    Restore
                                                </button>
                                            </form>
                                            <form
                                                action="{{ route('admin.destroy_archive', ['type' => 'achievement', 'id' => $item->id]) }}"
                                                method="POST" class="inline" onsubmit="return confirm('Permanently delete?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                    class="inline-flex items-center px-3 py-1.5 border border-transparent text-xs font-medium rounded-md text-red-700 bg-red-100 hover:bg-red-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 transition-colors">
                                                    Delete
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>

            <!-- Carousel Tab -->
            <div id="tab-carousel" class="tab-content hidden">
                @if($archivedSlides->isEmpty())
                    <p class="text-gray-500 text-sm">No archived carousel slides.</p>
                @else
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th scope="col"
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Title</th>
                                    <th scope="col"
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Deleted At</th>
                                    <th scope="col"
                                        class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Actions</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @foreach($archivedSlides as $item)
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                            <div class="flex items-center">
                                                @if($item->image)
                                                    <img src="{{ asset($item->image) }}" alt=""
                                                        class="h-10 w-10 object-cover rounded-md mr-3 border border-gray-200 shadow-sm">
                                                @else
                                                    <div
                                                        class="h-10 w-10 bg-gray-100 rounded-md mr-3 flex items-center justify-center text-gray-400 text-xs border border-gray-200">
                                                        No</div>
                                                @endif
                                                <span>{{ $item->title }}</span>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            {{ $item->deleted_at->format('d M Y, H:i') }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium space-x-2">
                                            <form
                                                action="{{ route('admin.restore_archive', ['type' => 'carousel', 'id' => $item->id]) }}"
                                                method="POST" class="inline">
                                                @csrf
                                                <button type="submit"
                                                    class="inline-flex items-center px-3 py-1.5 border border-transparent text-xs font-medium rounded-md text-indigo-700 bg-indigo-100 hover:bg-indigo-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-colors">
                                                    Restore
                                                </button>
                                            </form>
                                            <form
                                                action="{{ route('admin.destroy_archive', ['type' => 'carousel', 'id' => $item->id]) }}"
                                                method="POST" class="inline" onsubmit="return confirm('Permanently delete?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                    class="inline-flex items-center px-3 py-1.5 border border-transparent text-xs font-medium rounded-md text-red-700 bg-red-100 hover:bg-red-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 transition-colors">
                                                    Delete
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>


        </div>
        <!-- Staff List Modal -->
        <div id="staffModal" class="hidden fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title"
            role="dialog" aria-modal="true">
            <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                <!-- Background overlay with blur -->
                <div onclick="document.getElementById('staffModal').classList.add('hidden')"
                    class="fixed inset-0 bg-gray-900 bg-opacity-50 backdrop-blur-sm transition-opacity"
                    aria-hidden="true"></div>

                <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

                <div
                    class="inline-block align-bottom bg-white rounded-2xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-xl sm:w-full border border-gray-100">
                    <div class="bg-white px-6 pt-6 pb-4">
                        <div class="sm:flex sm:items-start">
                            <div class="mt-3 text-center sm:mt-0 sm:text-left w-full">
                                <div class="flex justify-between items-center border-b border-gray-100 pb-4 mb-4">
                                    <h3 class="text-xl leading-6 font-bold text-gray-900" id="modal-title">
                                        Active Staff List
                                    </h3>
                                    <div class="bg-green-100 text-green-800 text-xs px-2 py-1 rounded-full font-medium">
                                        {{ $activeStaff }} Active
                                    </div>
                                </div>

                                <!-- Search Bar -->
                                <div class="mb-4 relative">
                                    <span class="absolute inset-y-0 left-0 flex items-center pl-3">
                                        <svg class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24"
                                            stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                        </svg>
                                    </span>
                                    <input type="text" id="staffSearchInput" onkeyup="filterStaff()"
                                        placeholder="Search by name or Staff ID..."
                                        class="w-full py-2.5 pl-10 pr-4 rounded-lg border border-gray-200 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none transition-all text-sm">
                                </div>

                                <div class="max-h-[400px] overflow-y-auto pr-2 custom-scrollbar">
                                    <table class="min-w-full divide-y divide-gray-100">
                                        <thead class="bg-gray-50 sticky top-0 z-10">
                                            <tr>
                                                <th scope="col"
                                                    class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider rounded-l-lg">
                                                    Staff ID</th>
                                                <th scope="col"
                                                    class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">
                                                    Name</th>
                                                <th scope="col"
                                                    class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">
                                                    Status</th>
                                                <th scope="col"
                                                    class="px-4 py-3 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider rounded-r-lg">
                                                    Action</th>
                                            </tr>
                                        </thead>
                                        <tbody class="bg-white divide-y divide-gray-50">
                                            @foreach($staffMembers as $staff)
                                                <tr class="hover:bg-gray-50 transition-colors">
                                                    <td
                                                        class="px-4 py-3 whitespace-nowrap text-sm font-medium text-gray-900 font-mono">
                                                        {{ $staff->staff_id }}
                                                    </td>
                                                    <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-600">
                                                        <div class="flex items-center">
                                                            <div
                                                                class="h-8 w-8 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-700 font-bold text-xs mr-3">
                                                                {{ substr($staff->username, 0, 1) }}
                                                            </div>
                                                            {{ $staff->username }}
                                                        </div>
                                                    </td>
                                                    <td class="px-4 py-3 whitespace-nowrap">
                                                        @if($staff->status === 'active')
                                                            <span
                                                                class="px-2.5 py-1 text-[11px] font-bold bg-green-100 text-green-700 rounded-full uppercase tracking-wider">Active</span>
                                                        @else
                                                            <span
                                                                class="px-2.5 py-1 text-[11px] font-bold bg-gray-100 text-gray-500 rounded-full uppercase tracking-wider">Archived</span>
                                                        @endif
                                                    </td>
                                                    <td class="px-4 py-3 whitespace-nowrap text-right text-sm font-medium space-x-2">
                                                        <button onclick="editStaffFromModal('{{ $staff->staff_id }}')" 
                                                            class="text-indigo-600 hover:text-indigo-900 font-bold transition-colors">Edit</button>
                                                        
                                                        @if($staff->status === 'active')
                                                            <form action="{{ route('admin.archive_staff', $staff->id) }}"
                                                                method="POST"
                                                                onsubmit="return confirm('Archive this staff account? They will no longer be able to login.')"
                                                                class="inline">
                                                                @csrf
                                                                @method('PUT')
                                                                <button type="submit"
                                                                    class="text-amber-600 hover:text-amber-900 font-bold transition-colors">Archive</button>
                                                            </form>
                                                        @else
                                                            <form action="{{ route('admin.restore_staff', $staff->id) }}"
                                                                method="POST" class="inline">
                                                                @csrf
                                                                @method('PUT')
                                                                <button type="submit"
                                                                    class="text-indigo-600 hover:text-indigo-900 font-bold transition-colors">Restore</button>
                                                            </form>
                                                        @endif
                                                    </td>
                                                </tr>
                                            @endforeach
                                            @if($staffMembers->isEmpty())
                                                <tr>
                                                    <td colspan="2" class="px-6 py-8 text-center text-sm text-gray-500">
                                                        <div class="flex flex-col items-center">
                                                            <svg class="h-8 w-8 text-gray-300 mb-2" fill="none"
                                                                viewBox="0 0 24 24" stroke="currentColor">
                                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                                    stroke-width="2"
                                                                    d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                                                            </svg>
                                                            No active staff found.
                                                        </div>
                                                    </td>
                                                </tr>
                                            @endif
                                        </tbody>
                                        </tbody>
                                    </table>
                                    <div id="noStaffFound" class="hidden px-6 py-8 text-center text-sm text-gray-500">
                                        <div class="flex flex-col items-center">
                                            <svg class="h-8 w-8 text-gray-300 mb-2" fill="none" viewBox="0 0 24 24"
                                                stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                            </svg>
                                            No matching staff found.
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="bg-gray-50 px-6 py-4 sm:flex sm:flex-row-reverse border-t border-gray-100">
                        <button type="button" onclick="document.getElementById('staffModal').classList.add('hidden')"
                            class="w-full inline-flex justify-center rounded-xl border border-transparent shadow-sm px-5 py-2.5 bg-gray-900 text-base font-medium text-white hover:bg-gray-800 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-900 sm:w-auto sm:text-sm transition-all transform hover:scale-105">
                            Close
                        </button>
                    </div>
                </div>
            </div>
        </div>

    </main>

    <script>
        function showTab(tabName) {
            // Hide all tabs
            document.querySelectorAll('.tab-content').forEach(el => el.classList.add('hidden'));
            document.querySelectorAll('.tab-content').forEach(el => el.classList.remove('block'));

            // Show selected
            document.getElementById('tab-' + tabName).classList.remove('hidden');
            document.getElementById('tab-' + tabName).classList.add('block');

            // Update styling
            document.querySelectorAll('.tab-btn').forEach(el => {
                el.classList.remove('border-indigo-500', 'text-indigo-600');
                el.classList.add('border-transparent', 'text-gray-500');
            });

            const activeBtn = document.querySelector(`.tab-btn[data-tab="${tabName}"]`);
            activeBtn.classList.remove('border-transparent', 'text-gray-500');
            activeBtn.classList.add('border-indigo-500', 'text-indigo-600');
        }

        function filterStaff() {
            const input = document.getElementById('staffSearchInput');
            const filter = input.value.toUpperCase();
            const table = document.querySelector("#staffModal table");
            const tr = table.getElementsByTagName("tr");
            let hasVisibleRows = false;

            // Start from 1 to skip header
            for (let i = 1; i < tr.length; i++) {
                // Get Staff ID (col 0) and Name (col 1)
                const tdId = tr[i].getElementsByTagName("td")[0];
                const tdName = tr[i].getElementsByTagName("td")[1];

                if (tdId && tdName) {
                    const txtId = tdId.textContent || tdId.innerText;
                    const txtName = tdName.textContent || tdName.innerText;

                    if (txtId.toUpperCase().indexOf(filter) > -1 || txtName.toUpperCase().indexOf(filter) > -1) {
                        tr[i].style.display = "";
                        hasVisibleRows = true;
                    } else {
                        tr[i].style.display = "none";
                    }
                }
            }

            // Show/Hide "No matching staff" message
            const noMsg = document.getElementById('noStaffFound');
            if (noMsg) {
                if (!hasVisibleRows && tr.length > 1) { // >1 because header row exists
                    noMsg.classList.remove('hidden');
                } else {
                    noMsg.classList.add('hidden');
                }
            }
        }

        // Whitelist Search Logic
        // Used pre-encoded generic JSON from Controller to avoid Blade parser issues
        const whitelistedStaff = {!! $whitelistedStaffJson !!};
        console.log("Loaded Whitelisted Staff:", whitelistedStaff); // Debugging line

        function filterWhitelist() {
            const input = document.getElementById('whitelistSearchInput');
            const filter = input.value.toUpperCase();
            const resultsContainer = document.getElementById('whitelistResults');
            const dropdown = document.getElementById('whitelistDropdown');

            resultsContainer.innerHTML = ''; // Clear previous

            if (filter.length < 1) {
                dropdown.classList.add('hidden');
                return;
            }

            const matches = whitelistedStaff.filter(staff => {
                const sName = (staff.name || '').toUpperCase();
                const sId = (staff.staff_number || '').toUpperCase();
                const sEmail = (staff.email || '').toUpperCase();
                return sName.includes(filter) || sId.includes(filter) || sEmail.includes(filter);
            });

            if (matches.length > 0) {
                dropdown.classList.remove('hidden');
                matches.slice(0, 10).forEach(match => { // Limit to 10
                    const li = document.createElement('li');
                    li.className = "px-4 py-3 hover:bg-indigo-50 cursor-pointer flex justify-between items-center group transition-colors";
                    li.innerHTML = `
                        <div>
                            <p class="text-sm font-bold text-gray-800 group-hover:text-indigo-700">${match.name}</p>
                            <p class="text-xs text-gray-500">${match.staff_number} • ${match.email}</p>
                        </div>
                        <svg class="w-4 h-4 text-gray-300 group-hover:text-indigo-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                    `;
                    li.onclick = () => fillRegisterForm(match);
                    resultsContainer.appendChild(li);
                });
            } else {
                dropdown.classList.add('hidden');
            }
        }

        function fillRegisterForm(staff) {
            document.getElementById('regName').value = staff.name;
            document.getElementById('regStaffNumber').value = (staff.staff_number || staff.staff_id || '').replace(/[^a-zA-Z0-9]/g, '');
            document.getElementById('regIcNumber').value = staff.ic_number || '';
            document.getElementById('regPhoneNumber').value = staff.phone_number || staff.phone || '';
            document.getElementById('regEmail').value = staff.email;

            // Ensure we are in "Add" mode
            document.getElementById('is_edit').value = '0';
            document.getElementById('regSubmitBtn').innerText = 'Add User';
            document.getElementById('regResetBtn').classList.add('hidden');
            
            // Highlight the form
            const formSection = document.getElementById('regName').closest('form').parentElement.parentElement;
            formSection.scrollIntoView({ behavior: 'smooth', block: 'center' });
            formSection.classList.add('ring-2', 'ring-indigo-500', 'ring-offset-8');
            setTimeout(() => formSection.classList.remove('ring-2', 'ring-indigo-500', 'ring-offset-8'), 2000);

            // Hide dropdown
            document.getElementById('whitelistDropdown').classList.add('hidden');
            document.getElementById('whitelistSearchInput').value = ''; 
        }

        function resetStaffForm() {
            document.getElementById('regName').value = '';
            document.getElementById('regStaffNumber').value = '';
            document.getElementById('regIcNumber').value = '';
            document.getElementById('regPhoneNumber').value = '';
            document.getElementById('regEmail').value = '';
            
            document.getElementById('is_edit').value = '0';
            document.getElementById('regSubmitBtn').innerText = 'Add User';
            document.getElementById('regResetBtn').classList.add('hidden');
        }

        function editStaffFromModal(staffId) {
            // Find in whitelist data to get original details
            const match = whitelistedStaff.find(s => String(s.staff_number) === String(staffId));
            if (match) {
                fillRegisterForm(match);
                // Switch to Edit mode
                document.getElementById('is_edit').value = '1';
                document.getElementById('regSubmitBtn').innerText = 'Update User Info';
                document.getElementById('regResetBtn').classList.remove('hidden');
            } else {
                console.warn("Staff not found in whitelist:", staffId);
            }
            document.getElementById('staffModal').classList.add('hidden');
        }

        // Close dropdown when clicking outside
        document.addEventListener('click', function (e) {
            const dropdown = document.getElementById('whitelistDropdown');
            const searchInput = document.getElementById('whitelistSearchInput');
            if (!dropdown.contains(e.target) && e.target !== searchInput) {
                dropdown.classList.add('hidden');
            }
        }    );

    </script>
    <!-- Add Category Modal -->
    <div id="addCategoryModal" class="hidden fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title"
        role="dialog" aria-modal="true">
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <div onclick="document.getElementById('addCategoryModal').classList.add('hidden')"
                class="fixed inset-0 bg-gray-900 bg-opacity-50 backdrop-blur-sm transition-opacity" aria-hidden="true">
            </div>
            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
            <div
                class="inline-block align-bottom bg-white rounded-xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full border border-gray-100">
                <form action="{{ route('admin.store_category') }}" method="POST">
                    @csrf
                    <div class="bg-white px-6 pt-6 pb-4">
                        <h3 class="text-lg leading-6 font-bold text-gray-900 mb-4">Add New Entry</h3>
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Entry Name</label>
                                <input type="text" name="name" required placeholder="e.g. Computer Science, DCS, etc."
                                    class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm border p-2">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Type</label>
                                <select name="type"
                                    class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm border p-2">
                                    <option value="Product">Product Category</option>
                                    <option value="Course">Academic Course</option>
                                    <option value="Department">Department</option>
                                    <option value="Achievement">Achievement Category</option>
                                    <option value="Other">Other</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="bg-gray-50 px-6 py-3 sm:flex sm:flex-row-reverse border-t border-gray-100">
                        <button type="submit"
                            class="w-full inline-flex justify-center rounded-lg border border-transparent shadow-sm px-4 py-2 bg-indigo-600 text-base font-medium text-white hover:bg-indigo-700 focus:outline-none sm:ml-3 sm:w-auto sm:text-sm">
                            Save Entry
                        </button>
                        <button type="button"
                            onclick="document.getElementById('addCategoryModal').classList.add('hidden')"
                            class="mt-3 w-full inline-flex justify-center rounded-lg border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">
                            Cancel
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Edit Category Modal -->
    <div id="editCategoryModal" class="hidden fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title"
        role="dialog" aria-modal="true">
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <div onclick="document.getElementById('editCategoryModal').classList.add('hidden')"
                class="fixed inset-0 bg-gray-900 bg-opacity-50 backdrop-blur-sm transition-opacity" aria-hidden="true">
            </div>
            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
            <div
                class="inline-block align-bottom bg-white rounded-xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full border border-gray-100">
                <form id="editCategoryForm" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="bg-white px-6 pt-6 pb-4">
                        <h3 class="text-lg leading-6 font-bold text-gray-900 mb-4">Edit Entry</h3>
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Entry Name</label>
                                <input type="text" name="name" id="editCategoryName" required
                                    class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm border p-2">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Type</label>
                                <select name="type" id="editCategoryType"
                                    class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm border p-2">
                                    <option value="Product">Product Category</option>
                                    <option value="Course">Academic Course</option>
                                    <option value="Department">Department</option>
                                    <option value="Achievement">Achievement Category</option>
                                    <option value="Other">Other</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="bg-gray-50 px-6 py-3 sm:flex sm:flex-row-reverse border-t border-gray-100">
                        <button type="submit"
                            class="w-full inline-flex justify-center rounded-lg border border-transparent shadow-sm px-4 py-2 bg-indigo-600 text-base font-medium text-white hover:bg-indigo-700 focus:outline-none sm:ml-3 sm:w-auto sm:text-sm">
                            Update
                        </button>
                        <button type="button"
                            onclick="document.getElementById('editCategoryModal').classList.add('hidden')"
                            class="mt-3 w-full inline-flex justify-center rounded-lg border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">
                            Cancel
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Delete Confirmation Modal (Double Confirmation) -->
    <div id="deleteConfirmModal" class="hidden fixed inset-0 z-[100] overflow-y-auto" aria-labelledby="modal-title"
        role="dialog" aria-modal="true">
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <div onclick="closeDeleteModal()"
                class="fixed inset-0 bg-gray-900 bg-opacity-60 backdrop-blur-sm transition-opacity" aria-hidden="true">
            </div>
            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
            <div
                class="inline-block align-bottom bg-white rounded-2xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-md sm:w-full border border-red-100">
                <div class="bg-white px-6 pt-8 pb-6 text-center">
                    <div class="mx-auto flex items-center justify-center h-16 w-16 rounded-full bg-red-100 mb-6">
                        <svg class="h-8 w-8 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                        </svg>
                    </div>
                    <h3 class="text-xl leading-6 font-bold text-gray-900 mb-2">Double Confirmation</h3>
                    <p class="text-sm text-gray-500 mb-1">Are you sure you want to delete <span id="deleteItemName"
                            class="font-bold text-gray-900"></span>?</p>
                    <p class="text-xs text-red-500 font-medium">This action cannot be undone and may affect associated
                        items.</p>
                </div>
                <div class="bg-gray-50 px-6 py-4 flex flex-col sm:flex-row-reverse gap-3 border-t border-gray-100">
                    <form id="deleteConfirmForm" method="POST" class="w-full">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                            class="w-full inline-flex justify-center rounded-xl border border-transparent shadow-sm px-5 py-2.5 bg-red-600 text-base font-bold text-white hover:bg-red-700 focus:outline-none transition-all sm:text-sm">
                            Yes, Delete Permanently
                        </button>
                    </form>
                    <button type="button" onclick="closeDeleteModal()"
                        class="w-full inline-flex justify-center rounded-xl border border-gray-300 shadow-sm px-5 py-2.5 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none transition-all sm:text-sm">
                        No, Keep it
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        function openAddCategoryModal() {
            document.getElementById('addCategoryModal').classList.remove('hidden');
        }

        function openEditCategoryModal(id, name, type) {
            const modal = document.getElementById('editCategoryModal');
            const form = document.getElementById('editCategoryForm');
            const nameInput = document.getElementById('editCategoryName');
            const typeInput = document.getElementById('editCategoryType');

            form.action = `/admin/category/${id}`;
            nameInput.value = name;
            typeInput.value = type;
            modal.classList.remove('hidden');
        }

        function confirmDelete(url, name) {
            const modal = document.getElementById('deleteConfirmModal');
            const form = document.getElementById('deleteConfirmForm');
            const nameSpan = document.getElementById('deleteItemName');

            form.action = url;
            nameSpan.textContent = name;
            modal.classList.remove('hidden');
        }

        function closeDeleteModal() {
            document.getElementById('deleteConfirmModal').classList.add('hidden');
        }
        // --- Admin Carousel Logic ---
        function openAddSlideModal() {
            const modal = document.getElementById('add-slide-modal');
            const form = document.getElementById('slide-form');
            const title = document.getElementById('modal-title');
            const methodField = document.getElementById('method-field');

            form.reset();
            form.action = "{{ route('admin.store_slide') }}";
            methodField.innerHTML = '';
            title.innerText = 'Add New Slide';
            modal.classList.remove('hidden');
        }

        function openEditSlideModal(slide) {
            const modal = document.getElementById('add-slide-modal');
            const form = document.getElementById('slide-form');
            const title = document.getElementById('modal-title');
            const methodField = document.getElementById('method-field');

            form.action = `/admin/slide/${slide.id}`;
            methodField.innerHTML = '@method("PUT")';
            title.innerText = 'Edit Slide';

            modal.classList.remove('hidden');
        }

        function closeSlideModal() {
            document.getElementById('add-slide-modal').classList.add('hidden');
        }

        // Slider Navigation
        document.addEventListener('DOMContentLoaded', () => {
            const inner = document.getElementById('carousel-inner');
            const next = document.getElementById('admin-next-button');
            const prev = document.getElementById('admin-prev-button');
            const slides = document.querySelectorAll('.carousel-slide');
            let current = 0;

            if (inner && slides.length > 1) {
                const update = () => inner.style.transform = `translateX(-${current * 100}%)`;

                next.addEventListener('click', () => {
                    current = (current + 1) % slides.length;
                    update();
                });

                prev.addEventListener('click', () => {
                    current = (current - 1 + slides.length) % slides.length;
                    update();
                });
            }
        });
    </script>
    <!-- Carousel Add/Edit Modal (Admin) -->
    <div id="add-slide-modal"
        class="fixed inset-0 bg-black/60 backdrop-blur-sm z-[100] hidden flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-lg overflow-hidden transform transition-all">
            <div class="bg-blue-600 px-6 py-4 flex justify-between items-center text-white">
                <h2 id="modal-title" class="text-xl font-bold">Add New Slide</h2>
                <button onclick="closeSlideModal()" class="hover:text-gray-200 transition">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
            <form id="slide-form" action="{{ route('admin.store_slide') }}" method="POST" enctype="multipart/form-data"
                class="p-6">
                @csrf
                <div id="method-field"></div>
                <div class="space-y-4">
                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1.5 uppercase tracking-wide">Slide
                            Image</label>
                        <div class="mt-1 flex items-center gap-4">
                            <input type="file" name="image" accept="image/*"
                                class="text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 transition shadow-sm">
                        </div>
                        <p class="text-[10px] text-gray-400 mt-2 italic">Landscape aspect ratio (16:9) recommended for
                            best display.</p>
                    </div>

                    <div class="mt-8 flex justify-end gap-3">
                        <button type="button" onclick="closeSlideModal()"
                            class="px-6 py-2.5 text-sm font-semibold text-gray-600 hover:bg-gray-50 rounded-lg transition">Cancel</button>
                        <button type="submit"
                            class="px-8 py-2.5 bg-blue-600 text-white text-sm font-bold rounded-lg hover:bg-blue-700 shadow-lg transition transform active:scale-95">Save
                            Slide</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Auto-hide success alert after 5 seconds
        document.addEventListener('DOMContentLoaded', function () {
            const successAlert = document.getElementById('success-alert');
            if (successAlert) {
                setTimeout(function () {
                    successAlert.classList.add('fade-out');
                    setTimeout(function () {
                        successAlert.remove();
                    }, 500); // Wait for transition to finish
                }, 5000); // 5 seconds
            }
        });

        // Phone Number Auto-Formatting Logic
        function formatPhoneInput(input) {
            let value = input.value.replace(/\D/g, '');
            if (!value) return;

            // Normalize to 60...
            if (value.startsWith('01')) {
                value = '60' + value.substring(1);
            } else if (!value.startsWith('60')) {
                value = '60' + value;
            }

            let formatted = '';
            if (value.length >= 11) {
                // Determine if it's a 10-digit number (60 + 9 digits) or 11-digit number (60 + 10 digits)
                // Malaysian mobiles are usually 01x (9 digits total including 0) or 011 (10 digits total)
                // So 601x... is 11 digits total, 6011... is 12 digits total.
                
                const prefix = '+' + value.substring(0, 2); // +60
                const code = value.substring(2, 4); // 13 or 11
                
                if (value.length === 11) { // +60 13-954 1403
                    formatted = `${prefix} ${code}-${value.substring(4, 7)} ${value.substring(7)}`;
                } else { // +60 11-XXXX XXXX
                    formatted = `${prefix} ${code}-${value.substring(4, 8)} ${value.substring(8)}`;
                }
                input.value = formatted;
            }
        }

        document.addEventListener('DOMContentLoaded', function() {
            const adminPhone = document.querySelector('input[name="admin_phone"]');
            const devPhone = document.querySelector('input[name="dev_phone"]');

            if (adminPhone) adminPhone.addEventListener('blur', function() { formatPhoneInput(this); });
            if (devPhone) devPhone.addEventListener('blur', function() { formatPhoneInput(this); });
        });
    </script>
</body>

</html>