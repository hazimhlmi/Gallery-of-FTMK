<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Research Detail | Gallery of FTMK</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
    </style>
</head>

<body class="bg-white text-gray-900 antialiased">
    @php
        $source = request()->query('source');
        
        // 1. Defaults based on Auth
        $backLink = Auth::guard('staff')->check() ? route('staff_view.homestaff') . '#carousel' : route('user_view.hometest') . '#carousel';

        // 2. Strict Overrides
        if ($source === 'user') {
            $backLink = route('user_view.hometest') . '#carousel';
        } elseif ($source === 'staff_home' || $source === 'staff') {
            $backLink = route('staff_view.homestaff') . '#carousel';
        }
    @endphp

    <!-- Navbar (Simplified) -->
    <nav class="fixed w-full z-50 bg-white/80 backdrop-blur-md border-b border-gray-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-20">
                <div class="flex items-center">
                    <a href="{!! $backLink !!}"
                        class="group flex items-center gap-3 px-5 py-2.5 rounded-full bg-gray-100/50 hover:bg-gray-200/50 border border-gray-200 hover:border-gray-300 transition-all duration-300 backdrop-blur-sm">
                        <div
                            class="text-gray-500 group-hover:text-gray-900 group-hover:-translate-x-1 transition-all duration-300">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                            </svg>
                        </div>
                        <span
                            class="text-sm font-medium tracking-wide text-gray-600 group-hover:text-gray-900 transition-colors duration-300">Back</span>
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="pt-32 pb-20 px-4 sm:px-6 lg:px-8" id="main-content">
        <!-- Content will be injected by JS -->
    </main>

    <!-- Footer -->
    <footer class="bg-gray-50 border-t border-gray-100 py-12">
        <div class="max-w-7xl mx-auto px-4 text-center">
            <p class="text-gray-500 text-sm">© 2025 FTMK Gallery. Promoting Excellence in Research.</p>
        </div>
    </footer>

    <script>
        // Dummy Data - Must match the IDs in hometest.blade.php
        const researchData = [
            {
                id: 1,
                title: 'Pioneering AI Research',
                category: 'Artificial Intelligence',
                date: 'October 12, 2024',
                image: 'images/carousel/AI.jpg',
                subtitle: 'Revolutionizing industries through advanced predictive analytics and machine learning.',
                content: `
                    <p class="text-lg leading-relaxed text-gray-600 mb-6">
                        In the rapidly evolving landscape of technology, FTMK stands at the forefront of Artificial Intelligence innovation. 
                        Our research teams are developing proprietary algorithms that analyze complex datasets to predict trends and optimize decision-making processes across various sectors.
                    </p>
                    <p class="text-lg leading-relaxed text-gray-600 mb-6">
                        One of our flagship projects involves deep learning models for medical diagnosis, achieving prediction accuracies of over 94% in early trials. 
                        We are also exploring ethical AI to ensure that these powerful tools are used responsibly and equitably.
                    </p>
                    <div class="my-10 p-8 bg-gray-50 rounded-2xl border border-gray-100">
                        <h3 class="text-xl font-bold text-gray-900 mb-4">Focus Areas</h3>
                        <ul class="list-disc list-inside space-y-2 text-gray-600">
                            <li>Computer Vision & Image Recognition.</li>
                            <li>Natural Language Processing (NLP) for local languages.</li>
                            <li>Predictive Maintenance for Industry 4.0.</li>
                        </ul>
                    </div>
                `
            },
            {
                id: 2,
                title: 'Smart Agriculture Solutions',
                category: 'IoT & Sustainability',
                date: 'November 05, 2024',
                image: 'images/product/Smart_agriculture.jpg',
                subtitle: 'Empowering farmers with IoT-driven insights for sustainable crop management.',
                content: `
                    <p class="text-lg leading-relaxed text-gray-600 mb-6">
                        Food security is a global priority. Our "Smart Farm" initiative integrates Internet of Things (IoT) sensors with automated drone technology to monitor crop health and soil conditions in real-time.
                    </p>
                    <p class="text-lg leading-relaxed text-gray-600 mb-6">
                        These systems allow farmers to visualize their fields data on a mobile dashboard, enabling precise irrigation and fertilization. 
                        This data-driven approach has been shown to reduce water usage by 30% while increasing yield quality.
                    </p>
                     <div class="my-10 p-8 bg-gray-50 rounded-2xl border border-gray-100">
                        <h3 class="text-xl font-bold text-gray-900 mb-4">Key Technologies</h3>
                        <ul class="list-disc list-inside space-y-2 text-gray-600">
                            <li>Soil moisture and nutrient sensors.</li>
                            <li>Autonomous drones for crop spraying.</li>
                            <li>AI-powered pest detection systems.</li>
                        </ul>
                    </div>
                `
            },
            {
                id: 3,
                title: 'Smart Campus Technologies',
                category: 'Smart City & EdTech',
                date: 'September 28, 2024',
                image: 'images/carousel/smart_attandance_using_ai.jpg',
                subtitle: 'Creating a seamless, secure, and intelligent environment for students and staff.',
                content: `
                    <p class="text-lg leading-relaxed text-gray-600 mb-6">
                        The campus of the future is here. FTMK is leading the implementation of "Smart Campus" technologies that enhance security and convenience. 
                        Our AI-powered attendance system utilizes facial recognition to streamline class entry, removing the need for manual signing.
                    </p>
                    <p class="text-lg leading-relaxed text-gray-600 mb-6">
                        Beyond attendance, we are integrating smart energy management systems to reduce the carbon footprint of our buildings. 
                        This holistic approach serves as a living lab for our students to learn and experiment with smart city technologies.
                    </p>
                    <div class="my-10 p-8 bg-gray-50 rounded-2xl border border-gray-100">
                        <h3 class="text-xl font-bold text-gray-900 mb-4">Impact</h3>
                        <ul class="list-disc list-inside space-y-2 text-gray-600">
                            <li>Contactless, efficient attendance tracking.</li>
                            <li>Enhanced campus security through smart monitoring.</li>
                            <li>Living lab for IoT researchers.</li>
                        </ul>
                    </div>
                `
            }
        ];

        // Get ID from Blade (Server-side)
        const currentId = {{ $id }};

        // Find matching data
        const item = researchData.find(d => d.id === currentId);
        const mainContent = document.getElementById('main-content');

        if (item) {
            // Helper to handle image paths
            const imageSrc = item.image.startsWith('http') ? item.image : `/${item.image}`;

            // Render Content
            mainContent.innerHTML = `
                <div class="max-w-4xl mx-auto">
                    <!-- Header -->
                    <div class="mb-12 text-center">
                        <span class="inline-block py-1 px-3 rounded-full bg-gray-100 text-gray-600 text-xs font-semibold tracking-wide uppercase mb-4">${item.category}</span>
                        <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold tracking-tight text-gray-900 mb-6">${item.title}</h1>
                        <p class="text-xl text-gray-500 max-w-2xl mx-auto">${item.subtitle}</p>
                    </div>

                    <!-- Hero Image -->
                    <div class="relative w-full aspect-video rounded-3xl overflow-hidden shadow-2xl mb-16 group">
                        <img src="${imageSrc}" alt="${item.title}" class="w-full h-full object-cover transition duration-700 group-hover:scale-105">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent"></div>
                    </div>

                    <!-- Article Body -->
                    <div class="max-w-2xl mx-auto">
                         <div class="flex items-center justify-between border-b border-gray-100 pb-8 mb-8">
                            <div class="flex items-center space-x-4">
                                <div class="w-12 h-12 rounded-full bg-gray-200 flex items-center justify-center text-gray-500 font-bold">
                                    FTMK
                                </div>
                                <div>
                                    <p class="text-sm font-bold text-gray-900">Research Team</p>
                                    <p class="text-sm text-gray-500">${item.date}</p>
                                </div>
                            </div>
                            <div class="flex space-x-2">
                                <button class="p-2 rounded-full hover:bg-gray-100 text-gray-400 hover:text-gray-900 transition">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z"></path></svg>
                                </button>
                            </div>
                        </div>

                        <article class="prose prose-lg prose-gray">
                            ${item.content}
                        </article>
                    </div>
                </div>
            `;
        } else {
            mainContent.innerHTML = `
                <div class="text-center py-20">
                    <h1 class="text-3xl font-bold text-gray-900 mb-4">Research Not Found</h1>
                    <p class="text-gray-500 mb-8">The research project you are looking for does not exist.</p>
                    <a href="{!! $backLink !!}" class="text-indigo-600 font-semibold hover:text-indigo-500">Go Back Home</a>
                </div>
            `;
        }
    </script>
</body>

</html>